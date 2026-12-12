@extends('layouts.app')

@section('title', 'Book a Handyman in Kent, WA | GB Handyman Solutions')
@section('meta_title', 'Book a Handyman | Free Estimates in Kent, Auburn, Seattle & Western Washington')
@section('meta_description', 'Book a free estimate or repair visit online. Pick a date and arrival window, tell us about the job and add photos. Serving Kent, Auburn, Seattle, Tacoma and Western Washington.')
@section('canonical', route('booking.index'))

@section('content')
@php
    $field = 'w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200';
@endphp
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-3xl px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Book a handyman visit</h1>
        <p class="text-gray-600 mb-8">
            Tell us about the job and choose an arrival window. We confirm within one business day.
            Prefer to talk? Call <a class="text-blue-700 font-semibold" href="tel:{{ config('business.phone_e164') }}">{{ config('business.phone') }}</a>.
        </p>

        @if (session('status'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3" role="alert">
                <p class="font-semibold mb-1">Please fix the following:</p>
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="booking-form" method="POST" action="{{ route('booking.submit') }}" enctype="multipart/form-data"
            class="space-y-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8" novalidate>
            @csrf

            {{-- Honeypot: real visitors never see or fill this --}}
            <div style="position:absolute;left:-9999px" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <fieldset>
                <legend class="text-xl font-semibold text-gray-900 mb-4">1. What do you need done?</legend>
                <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                <select id="service" name="service" required class="{{ $field }}">
                    <option value="">Choose a service</option>
                    @foreach ($services as $key => $service)
                        <option value="{{ $key }}" @selected(old('service', request('service')) === $key)>{{ $service['label'] }}</option>
                    @endforeach
                </select>

                <label for="job_description" class="block text-sm font-medium text-gray-700 mt-4 mb-1">Describe the job</label>
                <textarea id="job_description" name="job_description" rows="4" required minlength="10" maxlength="2000"
                    placeholder="What needs fixing or installing? Rooms, sizes, materials, anything we should know."
                    class="{{ $field }}">{{ old('job_description') }}</textarea>

                <label for="photos" class="block text-sm font-medium text-gray-700 mt-4 mb-1">
                    Photos (optional, up to {{ $maxPhotos }}, JPG/PNG/WebP, 5 MB each)
                </label>
                <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                    class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-blue-700">
                <p class="text-xs text-gray-500 mt-1">Photos help us quote accurately. Only our team can see them.</p>
            </fieldset>

            <fieldset>
                <legend class="text-xl font-semibold text-gray-900 mb-4">2. Where is the job?</legend>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Street address</label>
                <input id="address" name="address" type="text" required maxlength="150" autocomplete="street-address"
                    value="{{ old('address') }}" class="{{ $field }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input id="city" name="city" type="text" required maxlength="100" autocomplete="address-level2"
                            value="{{ old('city') }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">ZIP code (WA)</label>
                        <input id="zip" name="zip" type="text" inputmode="numeric" pattern="\d{5}" maxlength="5" required
                            autocomplete="postal-code" value="{{ old('zip') }}" class="{{ $field }}">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend class="text-xl font-semibold text-gray-900 mb-4">3. When should we arrive?</legend>
                <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input id="appointment_date" name="appointment_date" type="date" required
                    min="{{ $minDate }}" max="{{ $maxDate }}" value="{{ old('appointment_date') }}" class="{{ $field }}">
                <p class="text-xs text-gray-500 mt-1">Monday to Saturday. Same-day and next-morning slots may be full.</p>

                <div id="slots-status" class="text-sm text-gray-600 mt-4" aria-live="polite"></div>
                <div id="slots" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-2" role="radiogroup" aria-label="Arrival windows"></div>
            </fieldset>

            <fieldset>
                <legend class="text-xl font-semibold text-gray-900 mb-4">4. How do we reach you?</legend>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First name</label>
                        <input id="first_name" name="first_name" type="text" required maxlength="50" autocomplete="given-name"
                            value="{{ old('first_name') }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last name</label>
                        <input id="last_name" name="last_name" type="text" required maxlength="50" autocomplete="family-name"
                            value="{{ old('last_name') }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input id="email" name="email" type="email" required maxlength="100" autocomplete="email"
                            value="{{ old('email') }}" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input id="phone" name="phone" type="tel" required autocomplete="tel"
                            value="{{ old('phone') }}" class="{{ $field }}">
                    </div>
                </div>
            </fieldset>

            <button type="submit" id="submit-btn"
                class="w-full rounded-lg bg-orange-600 px-6 py-4 text-lg font-semibold text-white hover:bg-orange-700 focus:outline-none focus:ring-4 focus:ring-orange-200">
                Request this booking
            </button>
            <p class="text-xs text-gray-500 text-center">
                We use your details only to schedule and carry out this job.
            </p>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var dateInput = document.getElementById('appointment_date');
    var slotsBox = document.getElementById('slots');
    var status = document.getElementById('slots-status');
    var form = document.getElementById('booking-form');
    var submitBtn = document.getElementById('submit-btn');
    var checked = @json(old('appointment_time'));

    function clearSlots(message) {
        slotsBox.innerHTML = '';
        status.textContent = message || '';
    }

    function loadSlots() {
        var date = dateInput.value;
        if (!date) { clearSlots('Pick a date to see open arrival windows.'); return; }

        clearSlots('Checking availability...');

        fetch(@json(route('booking.checkAvailability')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value
            },
            body: JSON.stringify({ date: date })
        })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
        .then(function (res) {
            if (!res.ok) { clearSlots('Please pick a valid date.'); return; }
            var slots = res.body.available_slots || [];
            if (!slots.length) {
                clearSlots('No open windows on ' + res.body.formatted_date + '. Please try another day.');
                return;
            }
            status.textContent = 'Open windows on ' + res.body.formatted_date + ':';
            slots.forEach(function (slot) {
                var label = document.createElement('label');
                label.className = 'cursor-pointer rounded-lg border border-gray-300 px-3 py-3 text-center text-sm hover:border-blue-600 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:font-semibold';
                var input = document.createElement('input');
                input.type = 'radio';
                input.name = 'appointment_time';
                input.value = slot.time;
                input.required = true;
                input.className = 'sr-only';
                if (checked === slot.time) { input.checked = true; }
                label.appendChild(input);
                label.appendChild(document.createTextNode(slot.display));
                slotsBox.appendChild(label);
            });
        })
        .catch(function () { clearSlots('Could not load times. Please refresh or call us.'); });
    }

    dateInput.addEventListener('change', function () { checked = null; loadSlots(); });
    if (dateInput.value) { loadSlots(); }

    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
    });
})();
</script>
@endpush
