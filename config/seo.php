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

    /*
     | Keyword map (research notes, not output). Volumes are US monthly searches
     | reported by a Google Keyword Planner export published by marketkeep.com
     | (checked 2026-12); treat as relative size, not local volume.
     | The site targets "<service> + Kent/King County WA" by page:
     |  /                    handyman Kent WA, handyman services, home repair services, local handyman
     |  /services            handyman services, home repair services, home maintenance services
     |  /services/general-repair   handyman and home repair, home maintenance services
     |  /services/drywall-painting drywall repair (drywall repairman near me 22,200), handyman painting services
     |  /services/door-repair      door repair / door repairman near me (8,100)
     |  /services/tv-mounting      TV mounting, shelf installation, furniture assembly
     |  /services/bathroom         bathroom remodeling, grout repair, vanity install
     |  /services/flooring         laminate / vinyl plank flooring installation
     |  /services/plumbing         faucet repair, toilet repair (handyman plumbing service 480)
     |  /services/electrical       ceiling fan installation (390), light fixture and outlet replacement
     |  /areas/{city}              handyman {city} WA (indexed only with real local content)
     | Head terms: "handyman near me" 110,000, "handyman services" 49,500,
     | "handyman services near me" 22,200, "local handyman" 6,600.
     */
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
