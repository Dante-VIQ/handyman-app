{{-- WebMCP: exposes read-only tools to in-browser agents. Booking itself stays a human action. --}}
@php
    $webmcpBusiness = [
        'name' => config('business.name'),
        'phone' => config('business.phone'),
        'email' => config('business.email'),
        'city' => config('business.city'),
        'region' => config('business.region'),
        'booking_url' => route('booking.index'),
    ];

    $webmcpServices = collect(config('services_catalog'))->map(function ($service, $slug) {
        return [
            'id' => $slug,
            'name' => $service['name'],
            'summary' => $service['description'],
            'url' => route('seo.service', $slug),
        ];
    })->values();
@endphp
<script>
    (function () {
        if (!('modelContext' in navigator) || typeof navigator.modelContext.registerTool !== 'function') {
            return;
        }

        var business = @json($webmcpBusiness);
        var services = @json($webmcpServices);
        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

        function text(obj) {
            return { content: [{ type: 'text', text: JSON.stringify(obj) }] };
        }

        function register(tool) {
            try {
                navigator.modelContext.registerTool(tool);
            } catch (e) {
                // Registration is optional and may be unsupported by the browser.
            }
        }

        register({
            name: 'get_business_info',
            description: 'Name, phone, email, location and booking link of this handyman business.',
            inputSchema: { type: 'object', properties: {} },
            execute: async function () { return text(business); }
        });

        register({
            name: 'list_services',
            description: 'Services offered, with a link to the page for each.',
            inputSchema: { type: 'object', properties: {} },
            execute: async function () { return text(services); }
        });

        register({
            name: 'check_availability',
            description: 'List open arrival windows for a date (YYYY-MM-DD). Does not create a booking; to book, send the user to the booking page.',
            inputSchema: {
                type: 'object',
                properties: { date: { type: 'string', description: 'Date as YYYY-MM-DD' } },
                required: ['date']
            },
            execute: async function (args) {
                var res = await fetch(@json(route('booking.checkAvailability')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ date: args.date })
                });
                return text(await res.json());
            }
        });
    })();
</script>