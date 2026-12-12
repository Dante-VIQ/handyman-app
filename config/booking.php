<?php

return [
    // Business time zone. The app itself stays on UTC; "today", opening hours
    // and notice periods are evaluated in this zone.
    'timezone' => env('BOOKING_TIMEZONE', 'America/Los_Angeles'),

    // Jobs a customer can book. key => label + typical on-site time (minutes)
    'services' => [
        'estimate' => ['label' => 'Free estimate visit', 'duration' => 60],
        'general-repair' => ['label' => 'General home repair', 'duration' => 120],
        'bathroom' => ['label' => 'Bathroom remodeling', 'duration' => 120],
        'flooring' => ['label' => 'Flooring installation or repair', 'duration' => 120],
        'drywall-painting' => ['label' => 'Drywall and painting', 'duration' => 120],
        'door-repair' => ['label' => 'Door installation or repair', 'duration' => 120],
        'tv-mounting' => ['label' => 'TV mounting, shelving and assembly', 'duration' => 120],
        'plumbing' => ['label' => 'Plumbing', 'duration' => 120],
        'electrical' => ['label' => 'Electrical', 'duration' => 120],
    ],

    // Arrival windows by ISO day of week (1 = Monday ... 7 = Sunday).
    // A missing day means closed. Each window is `window_minutes` long.
    'window_minutes' => 120,
    'slots' => [
        1 => ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00'],
        2 => ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00'],
        3 => ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00'],
        4 => ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00'],
        5 => ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00'],
        6 => ['08:00', '10:00', '12:00', '14:00'],
    ],

    // Jobs that can start in the same window (crew capacity)
    'capacity_per_slot' => (int) env('BOOKING_CAPACITY_PER_SLOT', 2),

    'limits' => [
        'min_hours_advance' => 12,
        'max_days_advance' => 60,
        'max_photos' => 5,
    ],

    // First three digits of the ZIP codes served (Western Washington)
    'service_area_zip_prefixes' => ['980', '981', '982', '983', '984', '985'],

    // Booking notification recipients. No hardcoded business addresses:
    // set these in .env. They fall back to MAIL_FROM_ADDRESS.
    'email' => [
        'admin' => env('BOOKING_ADMIN_EMAIL', env('MAIL_FROM_ADDRESS')),
        'info' => env('BOOKING_INFO_EMAIL', env('MAIL_FROM_ADDRESS')),
        'bcc' => env('BOOKING_BCC_EMAIL', null),
    ],

    // Calendar integration
    'calendar' => [
        'enabled' => env('CALENDAR_ENABLED', false),
        'provider' => env('CALENDAR_PROVIDER', 'google'),
        'calendar_id' => env('CALENDAR_ID'),
    ],

    'reminder' => [
        'enabled' => true,
        'hours_before' => 24,
    ],
];
