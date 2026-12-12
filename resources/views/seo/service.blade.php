@extends('layouts.app')

@php
    $pageUrl = route('seo.service', $slug);
    $faqs = $service['faqs'];
@endphp

@section('title', $service['title'])
@section('meta_title', $service['title'])
@section('meta_description', $service['description'])
@section('canonical', $pageUrl)
@section('og_title', $service['title'])
@section('og_description', $service['description'])
@section('og_url', $pageUrl)

@push('schema')
    @include('partials.schema-breadcrumb', ['crumbs' => [
        'Home' => url('/'),
        'Services' => route('all-services'),
        $service['name'] => $pageUrl,
    ]])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service['name'],
        'description' => $service['description'],
        'url' => $pageUrl,
        'provider' => ['@id' => rtrim(url('/'), '/') . '/#business'],
        'areaServed' => collect(config('seo.cities'))->map(fn ($c) => ['@type' => 'City', 'name' => $c['name'] . ', WA'])->values(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
    <main class="max-w-4xl mx-auto px-4 py-12">
        <nav class="text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:underline">Home</a> /
            <a href="{{ route('all-services') }}" class="hover:underline">Services</a> /
            <span>{{ $service['name'] }}</span>
        </nav>

        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">{{ $service['name'] }} in Kent, WA and Western Washington</h1>
        <p class="mt-2 text-lg text-gray-600">{{ $service['headline'] }}</p>

        @foreach ($service['intro'] as $p)
            <p class="mt-4 text-gray-700 leading-relaxed">{{ $p }}</p>
        @endforeach

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('booking.index', ['service' => 'estimate']) }}"
                class="bg-[#166b8a] text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">Book a free estimate</a>
            <a href="tel:{{ config('business.phone_e164') }}"
                class="border border-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50">Call {{ config('business.phone') }}</a>
        </div>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">What this includes</h2>
        <ul class="mt-4 list-disc pl-6 space-y-2 text-gray-700">
            @foreach ($service['includes'] as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">How it works</h2>
        <ol class="mt-4 list-decimal pl-6 space-y-2 text-gray-700">
            <li>Book online and describe the job. Photos help.</li>
            <li>Pick an arrival window that suits you. We confirm it by email.</li>
            <li>We look at the work and agree the scope with you before starting.</li>
        </ol>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">Questions</h2>
        <dl class="mt-4 space-y-5">
            @foreach ($faqs as $f)
                <div>
                    <dt class="font-semibold text-gray-900">{{ $f[0] }}</dt>
                    <dd class="mt-1 text-gray-700">{{ $f[1] }}</dd>
                </div>
            @endforeach
        </dl>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">Where we work</h2>
        <p class="mt-4 text-gray-700">
            Based in {{ config('business.city') }}, {{ config('business.region') }}. See the full
            <a href="{{ route('service-area') }}" class="text-[#166b8a] underline">service area</a>.
        </p>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">Other services</h2>
        <ul class="mt-4 grid sm:grid-cols-2 gap-2 text-[#166b8a]">
            @foreach (config('services_catalog') as $s => $other)
                @continue($s === $slug)
                <li><a class="underline" href="{{ route('seo.service', $s) }}">{{ $other['name'] }}</a></li>
            @endforeach
        </ul>
    </main>
@endsection
