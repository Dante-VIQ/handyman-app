@extends('layouts.app')

@php $name = config('business.name'); @endphp
@section('title', 'Privacy Policy | ' . config('business.short_name'))
@section('meta_description', 'What personal information ' . $name . ' collects when you book a visit, and how it is used.')
@section('canonical', route('legal.privacy'))

@section('content')
    <main class="max-w-3xl mx-auto px-4 py-12 text-gray-700 leading-relaxed">
        <h1 class="text-3xl font-bold text-gray-900">Privacy Policy</h1>
        <p class="mt-2 text-sm text-gray-500">Last updated {{ gmdate('F j, Y', filemtime(resource_path('views/seo/privacy.blade.php'))) }}</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">What we collect</h2>
        <p class="mt-2">When you book a visit: your name, email, phone number, the job address, a description of the job, your preferred date and time, and any photos you choose to upload.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">How we use it</h2>
        <p class="mt-2">To schedule and carry out the visit, send you confirmation, reminder and cancellation emails, and contact you about the job. We do not sell your information.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Who sees it</h2>
        <p class="mt-2">Our staff who handle bookings, and service providers that host the site and send email on our behalf. Photos are only visible to signed-in staff. We may disclose information if the law requires it.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Cookies</h2>
        <p class="mt-2">The site uses cookies needed to make forms and sign-in work securely.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Keeping and deleting your data</h2>
        <p class="mt-2">We keep booking records for as long as needed to run the business and meet legal obligations. To ask what we hold or to have it deleted, contact us@if (config('business.email')) at {{ config('business.email') }}@endif or {{ config('business.phone') }}.</p>

        <h2 class="mt-8 text-xl font-semibold text-gray-900">Contact</h2>
        <p class="mt-2">{{ $name }}, {{ config('business.city') }}, {{ config('business.region') }}.</p>
        <p class="mt-6 text-sm"><a class="text-[#166b8a] underline" href="{{ route('legal.terms') }}">Terms of service</a></p>
    </main>
@endsection
