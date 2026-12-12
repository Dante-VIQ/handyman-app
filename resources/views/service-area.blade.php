@extends('layouts.app')

@section('title', 'Handyman Service Area | 20+ Cities Across Western Washington')
@section('meta_description',
    '📍 GB Handyman Solutions serves Kent, Auburn, Seattle, Tacoma, Olympia, Bellevue, Redmond,
    and 15+ more cities. Fully mobile and remote ready. Call today!')
@section('meta_keywords',
    'handyman service area, handyman Kent WA, handyman Auburn, handyman Seattle, handyman Tacoma,
    handyman Olympia, handyman Bellevue')
@section('canonical', route('service-area'))
@push('schema')
    @include('partials.schema-breadcrumb', ['crumbs' => ['Home' => url('/'), 'Service area' => route('service-area')]])
@endpush

@section('content')
    @include('service')
@endsection
