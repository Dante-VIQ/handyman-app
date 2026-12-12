@extends('layouts.app')

@php
    $pageUrl = route('seo.city', $slug);
    $title = 'Handyman in ' . $city['name'] . ', WA | ' . config('business.short_name');
    $desc = 'Handyman and home repair in ' . $city['name'] . ', WA: general repair, bathroom, flooring, drywall and painting. Book a free estimate online.';
@endphp

@section('title', $title)
@section('meta_title', $title)
@section('meta_description', $desc)
@section('canonical', $pageUrl)
@section('og_title', $title)
@section('og_description', $desc)
@section('og_url', $pageUrl)
{{-- Thin templated city pages are doorway pages: keep them out of the index until real local notes exist (config/seo.php) --}}
@unless ($indexable)
    @section('robots', 'noindex, follow')
@endunless

@push('schema')
    @include('partials.schema-breadcrumb', ['crumbs' => [
        'Home' => url('/'),
        'Service area' => route('service-area'),
        $city['name'] => $pageUrl,
    ]])
@endpush

@section('content')
    <main class="max-w-4xl mx-auto px-4 py-12">
        <nav class="text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:underline">Home</a> /
            <a href="{{ route('service-area') }}" class="hover:underline">Service area</a> /
            <span>{{ $city['name'] }}</span>
        </nav>

        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">Handyman services in {{ $city['name'] }}, WA</h1>
        <p class="mt-4 text-gray-700 leading-relaxed">
            {{ config('business.name') }} serves {{ $city['name'] }} and the surrounding area from {{ config('business.city') }}, {{ config('business.region') }}.
            Book online, choose an arrival window and we confirm by email.
        </p>

        @foreach ($city['notes'] as $note)
            <p class="mt-4 text-gray-700 leading-relaxed">{{ $note }}</p>
        @endforeach

        <div class="mt-8">
            <a href="{{ route('booking.index', ['service' => 'estimate']) }}"
                class="inline-block bg-[#166b8a] text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">Book a free estimate</a>
        </div>

        <h2 class="mt-12 text-2xl font-semibold text-gray-900">Services</h2>
        <ul class="mt-4 grid sm:grid-cols-2 gap-2 text-[#166b8a]">
            @foreach ($services as $s => $svc)
                <li><a class="underline" href="{{ route('seo.service', $s) }}">{{ $svc['name'] }}</a></li>
            @endforeach
        </ul>
    </main>
@endsection
