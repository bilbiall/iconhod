<?php

/*
|--------------------------------------------------------------------------
| ICONHOD site settings (temporary)
|--------------------------------------------------------------------------
| These defaults drive the public site until the admin Settings pages
| (spatie/laravel-settings) are built. Values marked [EDIT] are
| placeholders: replace them with ICONHOD's real details.
*/

return [

    'general' => [
        'site_name' => 'ICONHOD',
        'legal_name' => 'Iconic House of Designs',
        'tagline' => 'House of Designs',
    ],

    'contact' => [
        'whatsapp_number' => env('ICONHOD_WHATSAPP', '254700000000'), // [EDIT] international format, no + or spaces
        'phone' => env('ICONHOD_PHONE', '+254 700 000 000'),          // [EDIT]
        'email' => env('ICONHOD_EMAIL', 'info@iconhod.co.ke'),        // [EDIT]
        'address' => 'Nairobi, Kenya',                                // [EDIT] full street address
        'map_query' => 'Nairobi, Kenya',                              // [EDIT] used for the Google Map embed
        'working_hours' => [
            ['days' => 'Monday – Friday', 'hours' => '8:00am – 6:00pm'],
            ['days' => 'Saturday', 'hours' => '9:00am – 2:00pm'],
            ['days' => 'Sunday', 'hours' => 'By appointment'],
        ],
    ],

    // [EDIT] Leave a URL empty to hide that icon.
    'social' => [
        'instagram' => env('ICONHOD_INSTAGRAM', '#'),
        'tiktok' => env('ICONHOD_TIKTOK', '#'),
        'youtube' => env('ICONHOD_YOUTUBE', '#'),
        'facebook' => env('ICONHOD_FACEBOOK', '#'),
        'linkedin' => env('ICONHOD_LINKEDIN', ''),
        'instagram_handle' => '@iconhod', // [EDIT]
    ],

    'home' => [
        'eyebrow' => 'Construction · Architecture · Interiors',
        'headline' => 'We Design & Build Spaces That Become Icons.',
        'subtext' => 'Design, construction and interiors. One team, from the entrance to the finish.',
        'hero_image' => 'hero-dusk-residence',
        'hero_video' => null,
        // Only real numbers. While this is empty the stats row stays hidden.
        'stats' => [
            // ['value' => 120, 'suffix' => '+', 'label' => 'Projects delivered'],
        ],
    ],

    'leads' => [
        'budget_ranges' => [
            'under-1m' => 'Under KES 1M',
            '1m-3m' => 'KES 1M – 3M',
            '3m-7m' => 'KES 3M – 7M',
            '7m-15m' => 'KES 7M – 15M',
            '15m-plus' => 'KES 15M+',
            'not-sure' => 'Not sure yet',
        ],
        'timelines' => [
            'asap' => 'As soon as possible',
            '1-3-months' => 'In 1 – 3 months',
            '3-6-months' => 'In 3 – 6 months',
            'later' => 'Later / just planning',
        ],
        'exit_intent' => true,
    ],
];
