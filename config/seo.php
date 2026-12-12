<?php

return [
    // Search Console / Bing verification. Leave blank to omit the tag.
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', 'k5pI9JSyx2tyMJAqzBHh0iHRg1L6AjXWR5FwU6Dhe0w'),
    'bing_site_verification' => env('BING_SITE_VERIFICATION'),

    // Content-Signal (contentsignals.org) declared in robots.txt:
    // search = may be indexed for search; ai-input = may be used as live
    // input to AI answers; ai-train = may be used to train AI models.
    'content_signals' => [
        'search' => env('SEO_SIGNAL_SEARCH', true),
        'ai-input' => env('SEO_SIGNAL_AI_INPUT', true),
        'ai-train' => env('SEO_SIGNAL_AI_TRAIN', false),
    ],

    'mcp_version' => '1.0.0',

    // Allow AI assistants and AI search to read the public pages.
    // Set false to ask them not to (this does not affect Google/Bing ranking).
    'allow_ai_crawlers' => env('SEO_ALLOW_AI_CRAWLERS', true),

    /*
     | Cities served. Every city is listed in structured data and llms.txt.
     | A city also gets its own page (/areas/{slug}) but that page is only
     | indexable, and listed in the sitemap, once it has at least
     | `min_local_notes` genuine local notes. Templated pages with no local
     | substance are treated by Google as doorway pages, so they stay
     | noindex until you add real details: neighbourhoods you work in, typical
     | jobs there, project photos, customer quotes.
     */
    'min_local_notes' => 2,

    'cities' => [
        'kent' => ['name' => 'Kent', 'notes' => ['Kent, WA is where GB Handyman Solutions is based.']],
        'auburn' => ['name' => 'Auburn', 'notes' => []],
        'federal-way' => ['name' => 'Federal Way', 'notes' => []],
        'renton' => ['name' => 'Renton', 'notes' => []],
        'seattle' => ['name' => 'Seattle', 'notes' => []],
        'tacoma' => ['name' => 'Tacoma', 'notes' => []],
        'bellevue' => ['name' => 'Bellevue', 'notes' => []],
        'redmond' => ['name' => 'Redmond', 'notes' => []],
        'kirkland' => ['name' => 'Kirkland', 'notes' => []],
        'bothell' => ['name' => 'Bothell', 'notes' => []],
        'issaquah' => ['name' => 'Issaquah', 'notes' => []],
        'tukwila' => ['name' => 'Tukwila', 'notes' => []],
        'seatac' => ['name' => 'SeaTac', 'notes' => []],
        'puyallup' => ['name' => 'Puyallup', 'notes' => []],
        'everett' => ['name' => 'Everett', 'notes' => []],
        'lynnwood' => ['name' => 'Lynnwood', 'notes' => []],
        'olympia' => ['name' => 'Olympia', 'notes' => []],
        'lacey' => ['name' => 'Lacey', 'notes' => []],
        'bremerton' => ['name' => 'Bremerton', 'notes' => []],
        'gig-harbor' => ['name' => 'Gig Harbor', 'notes' => []],
        'port-orchard' => ['name' => 'Port Orchard', 'notes' => []],
        'centralia' => ['name' => 'Centralia', 'notes' => []],
        'chehalis' => ['name' => 'Chehalis', 'notes' => []],
    ],
];
