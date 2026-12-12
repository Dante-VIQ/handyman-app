@extends('layouts.app')

@section('title', 'GB Handyman Solutions – Professional Home Repairs & Remodeling in Kent, WA')
@section('meta_title', 'Best Handyman in Kent, WA | Home Repair & Remodeling Services')
@section('meta_description',
    '🏠 Family-owned handyman serving Kent, Auburn, Seattle & beyond. Bathroom remodeling,
    flooring, drywall, plumbing, electrical. Free estimates! Call 202-460-1753.')
@section('meta_keywords',
    'handyman Kent WA, home remodeling Auburn, bathroom renovation Seattle, flooring Tacoma,
    drywall repair Olympia, plumbing Lacey, electrical Bellevue')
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
