<?php

/*
 | Agro Harvest – site-wide content & settings.
 | NOTE: contact details, figures and people below are clearly-marked DEMO
 | placeholders. Replace with verified company information before launch.
 */
return [
    'name' => 'Agro Harvest',
    'tagline' => 'Growing a Better Tomorrow',
    'description' => 'Agro Harvest is an agribusiness focused on quality seeds, crop solutions, farming technology and sustainable agriculture.',

    'contact' => [
        'email' => env('AH_EMAIL', 'agroharvest20.com'),
        'phone' => env('AH_PHONE', ''),
        'whatsapp' => env('AH_WHATSAPP', ''), // empty = use the phone number
        'registered_address' => env('AH_REGISTERED_ADDRESS', 'Boyrakulghat, Pogaldigha (2055), Shorishabari, Jamalpur, Moymenshing.'),
        'address' => env('AH_ADDRESS', 'Arshi Nogar, Moddher char, Mohhampur, Dhaka.'), // corporate address
        'map_url' => env('AH_MAP_URL', ''),
        'hours' => 'Sun – Thu, 9:00 – 17:00',
    ],

    'brand' => [
        'logo' => 'logo-transparent.png',    // website logo (public/images or an upload)
        'favicon' => 'logo.png', // browser tab icon
    ],

    'social' => [
        'Facebook' => '#',
        'LinkedIn' => '#',
        'Instagram' => '#',
        'YouTube' => '#',
    ],

    'mission' => 'To empower farmers with quality inputs, practical knowledge and technology so every harvest is more productive, profitable and kind to the land.',
    'vision' => 'A resilient agricultural future where thriving farms, healthy soil and strong communities grow together.',

    'values' => [
        ['title' => 'Farmers First', 'text' => 'Every decision starts with the farmer’s field, family and livelihood.'],
        ['title' => 'Quality Without Compromise', 'text' => 'Rigorous standards from seed selection to the final delivery.'],
        ['title' => 'Care for the Land', 'text' => 'We farm as though future generations are watching — because they are.'],
        ['title' => 'Honest Partnership', 'text' => 'Transparent advice, fair dealing and long-term relationships.'],
        ['title' => 'Curious by Nature', 'text' => 'We test, learn and bring proven innovation to the field.'],
    ],

    // Illustrative demo figures – replace with verified data.
    'stats' => [
        ['value' => 25, 'suffix' => '+', 'label' => 'Crop varieties in our demo catalogue'],
        ['value' => 6, 'suffix' => '', 'label' => 'Product & service categories'],
        ['value' => 12, 'suffix' => '', 'label' => 'Demonstration plots (sample)'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Commitment to farmer training'],
    ],

    'team' => [
        ['name' => 'Leadership Name', 'role' => 'Chief Executive Officer', 'image' => 'farmer-planting'],
        ['name' => 'Leadership Name', 'role' => 'Head of Agronomy', 'image' => 'woman-planting'],
        ['name' => 'Leadership Name', 'role' => 'Director, Sustainability', 'image' => 'soil-hands'],
        ['name' => 'Leadership Name', 'role' => 'Head of Operations', 'image' => 'tractor-field'],
    ],

    'sustainability' => [
        'pillars' => [
            ['key' => 'soil', 'title' => 'Soil Health', 'image' => 'soil-scoop', 'text' => 'Cover crops, reduced tillage and organic matter programmes that rebuild living soil and lock carbon in the ground.'],
            ['key' => 'water', 'title' => 'Water Conservation', 'image' => 'rice-paddy', 'text' => 'Precision irrigation, moisture sensing and drought-tolerant varieties that make every drop count.'],
            ['key' => 'climate', 'title' => 'Climate-Smart Agriculture', 'image' => 'solar-farm', 'text' => 'Renewable energy, resilient crop planning and lower-input practices that adapt to a changing climate.'],
            ['key' => 'biodiversity', 'title' => 'Biodiversity', 'image' => 'forest-river', 'text' => 'Field margins, pollinator habitats and crop rotations that keep ecosystems working alongside farms.'],
        ],
        'goals' => [
            ['title' => 'Regenerate', 'text' => 'Promote soil-building practices across partner farms.'],
            ['title' => 'Conserve', 'text' => 'Reduce water use per harvest through precision tools.'],
            ['title' => 'Reduce', 'text' => 'Cut packaging waste and shift toward recyclable materials.'],
            ['title' => 'Educate', 'text' => 'Train farmers in sustainable practice every season.'],
        ],
    ],

    'culture' => [
        ['title' => 'Learning & Growth', 'text' => 'Mentorship, field training and clear paths to advance.'],
        ['title' => 'Health & Wellbeing', 'text' => 'Health cover and a flexible approach to work-life balance.'],
        ['title' => 'Purpose-Driven Work', 'text' => 'Contribute to food security and healthier land.'],
        ['title' => 'Collaborative Teams', 'text' => 'Agronomists, engineers and field teams working side by side.'],
        ['title' => 'Fair Rewards', 'text' => 'Competitive pay, performance recognition and festival bonuses.'],
        ['title' => 'Time to Recharge', 'text' => 'Paid leave and respect for rest and family time.'],
    ],

    'product_categories' => [
        'seeds' => 'Seeds & Planting',
        'crop-solutions' => 'Crop Solutions',
        'soil-nutrition' => 'Soil & Nutrition',
        'farming-technology' => 'Farming Technology',
        'advisory-services' => 'Advisory Services',
    ],

    'story_categories' => [
        'featured' => 'Featured',
        'farmer-success' => 'Farmer Success',
        'innovation' => 'Innovation',
    ],

    'news_categories' => [
        'press-release' => 'Press Releases',
        'announcement' => 'Announcements',
        'event' => 'Events',
        'update' => 'Company Updates',
    ],


    'seo' => ['verification' => '', 'analytics_id' => ''],
];
