@extends('layouts.app')

@php $name = config('business.name'); @endphp
@section('title', 'Terms of Service | ' . config('business.short_name'))
@section('meta_description', 'Terms for booking estimates and work with ' . $name . '.')
@section('canonical', route('legal.terms'))

@section('content')
    <main class="max-w-3xl mx-auto px-4 py-12 text-gray-700 leading-relaxed">
        <h1 class="text-3xl font-bold text-gray-900">Terms of Service</h1>
        <p class="mt-2 text-sm text-gray-500">Last updated {{ gmdate('F j, Y', filemtime(resource_path('views/seo/terms.blade.php'))) }}</p>

        <p class="mt-6">These terms apply when you use this website or book a visit with {{ $name }} ("we", "us").</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Bookings and arrival windows</h2>
        <p class="mt-2">Booking online requests a visit in a two-hour arrival window. A request is not a guaranteed appointment until we confirm it by email. We may contact you to adjust a time. Please be available at the address during the window.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Cancelling and rescheduling</h2>
        <p class="mt-2">You can cancel from the link in your confirmation email, or call {{ config('business.phone') }}. Please give as much notice as you can.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Estimates and work</h2>
        <p class="mt-2">Estimate visits are free. The scope and price of any work are agreed with you before it starts. We may decline work that is outside what we are licensed or equipped to do, and will tell you so.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Using the site</h2>
        <p class="mt-2">Please provide accurate details and do not misuse the booking form. Information on this site is general and is not a substitute for an on-site assessment.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Liability</h2>
        <p class="mt-2">To the extent the law allows, we are not liable for losses caused by information on this site or by a delayed or cancelled booking. Nothing here limits rights you have under Washington or federal law.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Contact</h2>
        <p class="mt-2">{{ $name }}, {{ config('business.city') }}, {{ config('business.region') }}. Phone {{ config('business.phone') }}@if (config('business.email')), email {{ config('business.email') }}@endif.</p>
        <p class="mt-6 text-sm"><a class="text-[#166b8a] underline" href="{{ route('legal.privacy') }}">Privacy policy</a></p>
    </main>
@endsection
