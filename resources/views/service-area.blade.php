@extends('layouts.app')

@section('title', 'Handyman Service Area | Kent, Seattle, Tacoma & Western WA')
@section('meta_description', 'Handyman and home repair in Kent, Auburn, Seattle, Tacoma, Renton, Bellevue, Federal Way and across King and Pierce County, WA. Book a free estimate.')

@section('canonical', route('service-area'))
@push('schema')
    @include('partials.schema-breadcrumb', ['crumbs' => ['Home' => url('/'), 'Service area' => route('service-area')]])
@endpush

@section('content')
    @include('service')
@endsection
