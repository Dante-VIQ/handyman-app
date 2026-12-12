<?php

/*
 | Single source of truth for business details used in emails, booking pages
 | and the calendar. Override in .env; never hardcode these in views.
 */
return [
    'name' => env('BUSINESS_NAME', 'GB Handyman Solutions LLC'),
    'short_name' => env('BUSINESS_SHORT_NAME', 'GB Handyman'),
    'phone' => env('BUSINESS_PHONE', '202-460-1753'),
    'phone_e164' => env('BUSINESS_PHONE_E164', '+12024601753'),
    'email' => env('BUSINESS_EMAIL', env('MAIL_FROM_ADDRESS')),
    'city' => env('BUSINESS_CITY', 'Kent'),
    'region' => env('BUSINESS_REGION', 'WA'),
];
