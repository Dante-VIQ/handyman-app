@php
    use Carbon\Carbon;

    $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    $window = (int) config('booking.window_minutes', 120);
    $hours = [];
    foreach ((array) config('booking.slots', []) as $iso => $starts) {
        if (! $starts) { continue; }
        $hours[] = [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $days[$iso],
            'opens' => $starts[0],
            'closes' => Carbon::createFromFormat('H:i', end($starts))->addMinutes($window)->format('H:i'),
        ];
    }

    $services = [];
    foreach (config('services_catalog', []) as $slug => $svc) {
        $services[] = [
            '@type' => 'Offer',
            'itemOffered' => ['@type' => 'Service', 'name' => $svc['name'], 'url' => route('seo.service', $slug)],
        ];
    }

    $areas = collect(config('seo.cities', []))->map(fn ($c) => ['@type' => 'City', 'name' => $c['name'] . ', WA'])->values()->all();

    $serviceNodes = [];
    foreach (config('services_catalog', []) as $slug => $svc) {
        $serviceNodes[] = [
            '@type' => 'Service',
            '@id' => route('seo.service', $slug) . '#service',
            'name' => $svc['name'],
            'description' => $svc['description'],
            'url' => route('seo.service', $slug),
            'provider' => ['@id' => rtrim(url('/'), '/') . '/#business'],
            'areaServed' => $areas,
        ];
    }

    $id = rtrim(url('/'), '/') . '/#business';
    $graph = [
        [
            '@type' => ['HomeAndConstructionBusiness', 'LocalBusiness'],
            '@id' => $id,
            'name' => config('business.name'),
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'image' => asset('images/logo.png'),
            'description' => config('business.description'),
            'telephone' => config('business.phone_e164'),
            'email' => config('business.email') ?: null,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => config('business.city'),
                'addressRegion' => config('business.region'),
                'postalCode' => config('business.postal_code'),
                'addressCountry' => 'US',
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('business.latitude'), 'longitude' => config('business.longitude')],
            'areaServed' => $areas,
            'openingHoursSpecification' => $hours,
            'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Services', 'itemListElement' => $services],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => config('business.phone_e164'),
                'areaServed' => 'US-WA',
                'availableLanguage' => 'English',
            ],
            'sameAs' => config('business.same_as') ?: null,
        ],
        [
            '@type' => 'WebSite',
            '@id' => rtrim(url('/'), '/') . '/#website',
            'url' => url('/'),
            'name' => config('business.name'),
            'publisher' => ['@id' => $id],
        ],
    ];
    $graph = array_merge($graph, $serviceNodes);
    $graph[0] = array_filter($graph[0], fn ($v) => $v !== null && $v !== []);
@endphp
@foreach ($graph as $node)
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org'] + $node, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endforeach
