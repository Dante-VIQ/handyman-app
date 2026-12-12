@extends('layouts.app')

@section('title', 'GB Handyman Solutions – Professional Home Repairs & Remodeling in Kent, WA')
@section('meta_title', 'Best Handyman in Kent, WA | Home Repair & Remodeling Services')
@section('meta_description',
    '🏠 Family-owned handyman serving Kent, Auburn, Seattle & beyond. Bathroom remodeling,
    flooring, drywall, plumbing, electrical. Free estimates! Call 202-460-1753.')
@section('meta_keywords',
    'handyman Kent WA, home remodeling Auburn, bathroom renovation Seattle, flooring Tacoma,
    drywall repair Olympia, plumbing Lacey, electrical Bellevue')
    {{-- @section('canonical', route('home')) --}}
@section('robots', 'noindex, nofollow')


@section('content')
    @include('new')
@endsection
