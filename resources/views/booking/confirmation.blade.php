@extends('layouts.app')

@section('title', 'Your booking | GB Handyman Solutions')
@section('robots', 'noindex, nofollow')

@section('content')
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-2xl px-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
            @if ($booking->status === 'cancelled')
                <h1 class="text-2xl font-bold text-gray-900 mb-2">This booking was cancelled</h1>
                <p class="text-gray-600 mb-6">You can request a new time whenever you are ready.</p>
            @else
                <h1 class="text-2xl font-bold text-gray-900 mb-2">
                    {{ $booking->status === 'confirmed' ? 'Your booking is confirmed' : 'We received your request' }}
                </h1>
                <p class="text-gray-600 mb-6">
                    {{ $booking->status === 'confirmed'
                        ? 'Please make sure someone is home during the arrival window.'
                        : 'We will review it and confirm within one business day. A copy is on its way to ' . $booking->email . '.' }}
                </p>
            @endif

            <dl class="divide-y divide-gray-200 text-sm">
                @foreach ([
                    'Booking number' => $booking->booking_number,
                    'Service' => $booking->type_label,
                    'Date' => $booking->formatted_date,
                    'Arrival window' => $booking->formatted_time,
                    'Address' => $booking->full_address,
                    'Status' => ucfirst($booking->status),
                ] as $label => $value)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="text-gray-900 text-right">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            @if (session('error'))
                <p class="mt-6 text-red-600" role="alert">{{ session('error') }}</p>
            @endif

            @if ($booking->isUpcoming())
                <div id="cancel" class="mt-8 pt-8 border-t border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">Need to cancel?</h2>
                    <form method="POST" action="{{ route('booking.cancel', $booking) }}"
                        onsubmit="return confirm('Cancel this booking?');">
                        @csrf
                        <label for="cancel-reason" class="block text-sm text-gray-600 mb-1">Reason (optional)</label>
                        <textarea id="cancel-reason" name="reason" maxlength="500" rows="2"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-3"></textarea>
                        <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Cancel booking
                        </button>
                    </form>
                    <p class="text-sm text-gray-500 mt-4">To change the date or time, call us.</p>
                </div>
            @endif

            <p class="mt-8 text-gray-600">
                Questions? Call <a class="text-blue-700 font-semibold" href="tel:{{ config('business.phone_e164') }}">{{ config('business.phone') }}</a>.
            </p>
            <p class="mt-4"><a href="{{ route('booking.index') }}" class="text-blue-700 underline">Book another job</a></p>
        </div>
    </div>
</section>
@endsection
