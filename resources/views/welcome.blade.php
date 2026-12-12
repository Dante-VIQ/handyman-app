@extends('layouts.app')

@section('title', 'Handyman in Kent, WA | Home Repair & Remodeling | GB Handyman')
@section('meta_description', 'Local Kent, WA handyman for home repair, drywall repair, bathroom remodeling, flooring and painting across King and Pierce County. Free estimates – book online.')

{{-- @section('canonical', route('')) --}}


@section('content')
    @include('new')
@endsection

@push('styles')
    <style>
        /* Additional responsive styles */
        @media (max-width: 640px) {
            .timeline-dot {
                width: 32px;
                height: 32px;
                border-width: 3px;
            }

            .hover-lift:hover {
                transform: translateY(-2px);
            }
        }

        @media (min-width: 641px) and (max-width: 768px) {
            .hover-lift:hover {
                transform: translateY(-3px);
            }
        }

        /* Ensure text doesn't overflow on small screens */
        .break-all {
            word-break: break-word;
        }
    </style>
@endpush
