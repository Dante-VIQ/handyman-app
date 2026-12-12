<?php

/*
 | Single source of truth for business details used in emails, booking pages,
 | structured data and the llms.txt file. Override in .env; never hardcode
 | these in views.
 */
return [
    'name' => env('BUSINESS_NAME', 'GB Handyman Solutions LLC'),
    'short_name' => env('BUSINESS_SHORT_NAME', 'GB Handyman'),
    'phone' => env('BUSINESS_PHONE', '202-460-1753'),
    'phone_e164' => env('BUSINESS_PHONE_E164', '+12024601753'),
    'email' => env('BUSINESS_EMAIL', env('MAIL_FROM_ADDRESS')),
    'city' => env('BUSINESS_CITY', 'Kent'),
    'region' => env('BUSINESS_REGION', 'WA'),
    'postal_code' => env('BUSINESS_POSTAL_CODE', '98032'),

    // Used for LocalBusiness geo data. A street address is deliberately not
    // published: this is a service-area business that works at customers' homes.
    'latitude' => (float) env('BUSINESS_LATITUDE', 47.3809),
    'longitude' => (float) env('BUSINESS_LONGITUDE', -122.2348),

    'description' => env(
        'BUSINESS_DESCRIPTION',
        'Handyman, remodeling and home repair services in Kent and across Western Washington. Free estimates, bookable online.'
    ),

    // Verified profile URLs (Google Business Profile, Facebook, Yelp...), comma separated.
    // Only list pages that really exist: wrong sameAs links hurt entity matching.
    'same_as' => array_values(array_filter(array_map('trim', explode(',', env('BUSINESS_SAME_AS', ''))), fn ($u) => str_starts_with($u, 'https://'))),
];
