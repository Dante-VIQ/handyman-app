<?php

/*
 | Public service pages (/services/{slug}). Copy here is deliberately
 | conservative: no prices, years, licence numbers or guarantees are stated.
 | OWNER REVIEW REQUIRED before publishing: confirm the plumbing and
 | electrical scope matches what you are licensed to do in Washington
 | (Department of Labor & Industries rules), and edit anything inaccurate.
 | Keys match config/booking.php services so "Book this" preselects the job.
 */
return [
    'general-repair' => [
        'name' => 'Handyman and general home repair',
        'title' => 'Handyman and Home Repair in Kent, WA and Western Washington',
        'description' => 'Door, cabinet, trim, mounting and small repair work around the home. Free estimates and online booking across Kent, Auburn, Seattle and Western Washington.',
        'headline' => 'Small repairs, done properly',
        'intro' => [
            'A sticking door, a loose cabinet hinge, a shelf that needs mounting: the little jobs that pile up are what we handle every week. Tell us what needs doing, add photos if you can, and we will confirm a time.',
            'Several small jobs at one address can usually be done in a single visit, so list everything when you book.',
        ],
        'includes' => [
            'Door and hardware repair, adjustment and replacement (see door installation and repair)',
            'Cabinet, drawer and hinge repair',
            'Trim, baseboard and molding repair and installation',
            'Shelf, curtain rod, mirror and TV mounting',
            'Caulking and weatherstripping',
            'Furniture and fixture assembly',
        ],
        'faqs' => [
            ['Can you do several small jobs in one visit?', 'Yes. Put every item in the job description when you book and we will plan the visit around them.'],
            ['Do I need to be home?', 'Please make sure someone is available during the arrival window so we can walk through the work and get access.'],
        ],
    ],
    'bathroom' => [
        'name' => 'Bathroom remodeling and repair',
        'title' => 'Bathroom Remodeling and Repair in Kent, WA and Western Washington',
        'description' => 'Vanity installs, tile and grout repair, fixture swaps and bathroom updates. Book a free estimate online in Kent, Auburn, Seattle and Western Washington.',
        'headline' => 'Bathroom updates and repairs',
        'intro' => [
            'From a worn-out vanity to cracked tile and failing caulk, bathrooms take more wear than any other room. We repair and update them, and walk you through the options before work starts.',
            'For larger remodels we start with a free estimate visit so the scope is agreed before any work begins.',
        ],
        'includes' => [
            'Vanity and sink installation',
            'Tile repair, re-grouting and re-caulking',
            'Toilet, faucet and showerhead replacement',
            'Mirror, towel bar and accessory installation',
            'Shower and tub surround repair',
            'Updating finishes: paint, trim and flooring',
        ],
        'faqs' => [
            ['How do I start a bathroom project?', 'Book a free estimate visit. We look at the space, discuss what you want and give you a clear scope for the work.'],
            ['Can you repair only part of a bathroom?', 'Yes. Many jobs are targeted repairs such as grout, caulk, a vanity or a fixture swap.'],
        ],
    ],
    'flooring' => [
        'name' => 'Flooring installation and repair',
        'title' => 'Flooring Installation and Repair in Kent, WA and Western Washington',
        'description' => 'Laminate and vinyl plank installation, board and transition repair, baseboards and floor prep. Free estimates and online booking in Western Washington.',
        'headline' => 'Floors installed and repaired',
        'intro' => [
            'New floors change a room, and repairs stop small damage from spreading. We install and repair common residential flooring and finish the edges so it looks complete.',
            'Send photos and rough room sizes when you book so we can plan materials and time.',
        ],
        'includes' => [
            'Laminate and luxury vinyl plank installation',
            'Replacing damaged boards and planks',
            'Baseboard, quarter-round and transition strips',
            'Removing old flooring and preparing the surface',
            'Squeaky floor and minor subfloor repairs',
        ],
        'faqs' => [
            ['Do you supply the flooring?', 'Tell us in the booking whether you have the material or want help choosing it, and we will cover it at the estimate.'],
            ['How long does an installation take?', 'It depends on room size and prep. We give a time estimate after we see the space.'],
        ],
    ],
    'drywall-painting' => [
        'name' => 'Drywall repair and painting',
        'title' => 'Drywall Repair and Interior Painting in Kent, WA and Western Washington',
        'description' => 'Hole and crack patching, texture matching and interior painting. Free estimates and online booking in Kent, Auburn, Seattle and Western Washington.',
        'headline' => 'Smooth walls and clean paint lines',
        'intro' => [
            'Dents, anchor holes, water marks and cracks are straightforward to fix, but the finish is what you notice. We patch, sand, prime and paint so the repair disappears.',
            'We can also repaint a room or refresh trim, doors and cabinets once the walls are ready.',
        ],
        'includes' => [
            'Patching holes, dents and cracks',
            'Taping, mudding, sanding and texture matching',
            'Interior wall, ceiling and trim painting',
            'Priming and stain-blocking water marks',
            'Door and cabinet painting',
        ],
        'faqs' => [
            ['Can you match my existing wall texture?', 'We match common textures. Send a photo and we will tell you what to expect.'],
            ['Who buys the paint?', 'Either of us can. Say which you prefer in the booking and we will confirm at the estimate.'],
        ],
    ],
    'plumbing' => [
        'name' => 'Minor plumbing repairs',
        'title' => 'Minor Plumbing Repairs in Kent, WA and Western Washington',
        'description' => 'Faucet, toilet and fixture repairs and replacements. Ask for a free estimate online in Kent, Auburn, Seattle and Western Washington.',
        'headline' => 'Fixing leaks and swapping fixtures',
        'intro' => [
            'Dripping faucets, running toilets and worn supply lines are common and fixable. Tell us what is happening and we will confirm whether it is a job we can do.',
            'Work that falls outside what we are authorised to do is not something we take on; we will say so at the estimate.',
        ],
        'includes' => [
            'Faucet repair and replacement, showerhead replacement',
            'Toilet repair and replacement: flapper, fill valve, seat and full replacement',
            'Replacing worn supply lines and shut-off valves',
            'Sink, drain trap and garbage disposal replacement',
        ],
        'faqs' => [
            ['Can you do any plumbing job?', 'No. We handle minor repairs and fixture replacements. We will tell you at the estimate if your job needs a different trade.'],
            ['I have an active leak. What should I do?', 'Turn off the water at the fixture or the main valve first, then call us on ' . '202-460-1753' . ' so we can talk through it.'],
        ],
    ],
    'electrical' => [
        'name' => 'Minor electrical fixture work',
        'title' => 'Light Fixture, Switch and Outlet Replacement in Kent, WA',
        'description' => 'Replacing light fixtures, switches, outlets and ceiling fans on existing wiring. Free estimates and online booking in Western Washington.',
        'headline' => 'Fixtures, switches and outlets',
        'intro' => [
            'We replace worn or outdated fixtures, switches and outlets on existing wiring, and install ceiling fans and similar fixtures where the wiring is already in place.',
            'New circuits, panel work and anything that needs a licensed electrician is outside what we do, and we will tell you so at the estimate.',
        ],
        'includes' => [
            'Light fixture replacement',
            'Switch and outlet replacement',
            'Ceiling fan installation and replacement on existing wiring',
            'Doorbell and basic fixture hardware',
        ],
        'faqs' => [
            ['Can you add a new circuit or change my panel?', 'No. That work needs a licensed electrician.'],
            ['Can you tell me if my wiring is safe?', 'We are not an inspection service. If something looks unsafe we will say so and recommend you contact a licensed electrician.'],
        ],
    ],
    'door-repair' => [
        'name' => 'Door installation and repair',
        'title' => 'Door Repair and Installation in Kent, WA and Western Washington',
        'description' => 'Interior door installation, sticking or sagging door repair, locks, hinges and door hardware. Free estimates and online booking in Kent and Western Washington.',
        'headline' => 'Doors that open, close and latch properly',
        'intro' => [
            'A door that sticks, rubs, will not latch or has a broken knob is one of the most common home repairs we are asked to fix. We adjust, repair or replace interior doors and hardware so they work smoothly.',
            'Looking for a local door repairman in Kent or nearby? Describe the problem when you book, add a photo if you can, and we will confirm an arrival window by email.',
        ],
        'includes' => [
            'Interior door installation and replacement',
            'Fixing sticking, rubbing and sagging doors',
            'Hinge, strike plate and latch adjustment',
            'Doorknob, handle and deadbolt replacement',
            'Weatherstripping and door sweeps',
            'Trim and casing repair around doors',
        ],
        'faqs' => [
            ['Can you fix a door that will not latch?', 'Usually, yes. This is most often a strike plate or hinge adjustment and can often be done in one visit.'],
            ['Do you install new interior doors?', 'Yes. Tell us the size and whether it is a pre-hung door when you book, and we will confirm at the estimate.'],
        ],
    ],
    'tv-mounting' => [
        'name' => 'TV mounting, shelving and assembly',
        'title' => 'TV Mounting, Shelf Installation and Assembly in Kent, WA',
        'description' => 'Wall-mounted TVs, floating shelves, curtain rods, mirrors and furniture assembly. Free estimates and online booking in Kent and Western Washington.',
        'headline' => 'Mounted level, anchored properly',
        'intro' => [
            'TVs, shelves, mirrors and curtain rods look best when they are level and anchored into studs or the right wall fasteners. We handle the measuring, drilling and mounting so it is done safely.',
            'We also assemble ready-to-assemble furniture, from bookcases to wardrobes, and can take care of several items in a single visit.',
        ],
        'includes' => [
            'TV wall mounting',
            'Floating shelf and shelving installation',
            'Picture, mirror and artwork hanging',
            'Curtain rod and blind installation',
            'Ready-to-assemble furniture assembly',
            'Cable concealment on the wall where practical',
        ],
        'faqs' => [
            ['Do I need to supply the TV mount?', 'You can supply it or ask us to recommend one. Tell us your TV size and wall type when you book.'],
            ['Can you mount a TV on any wall?', 'We check the wall type at the visit and use the right fasteners. If a wall is not suitable we will explain the options.'],
        ],
    ],
];
