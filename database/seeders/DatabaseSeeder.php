<?php

namespace Database\Seeders;

use App\Models\ContentItem;
use App\Models\JobOpening;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Stat;
use App\Models\Story;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * DEMO CONTENT ONLY. All names, stories and announcements are illustrative
 * placeholders and must be replaced with verified company content.
 */
class DatabaseSeeder extends Seeder
{
    private function body(array $paras): string
    {
        return collect($paras)->map(fn ($p) => str_starts_with($p, '#') ? '<h2>'.ltrim($p, '# ').'</h2>' : "<p>{$p}</p>")->implode("\n");
    }

    public function run(): void
    {
        $filler = [
            'Agriculture has always rewarded patience, observation and good partnerships. This demo article illustrates how Agro Harvest tells stories from the field — placeholder text to be replaced with real reporting.',
            '# What we learned',
            'Small, consistent improvements compound over a season: better seed placement, timely nutrition, and decisions guided by what the soil is actually telling us. The same approach applies to every crop and every farm size.',
            'Looking ahead, the focus is on sharing practical knowledge so that more farmers can benefit — in the field, in the classroom and across the community.',
        ];

        foreach ([
            ['from-seed-to-skyline-a-farm-reborn', 'From Seed to Skyline: A Farm Reborn', 'featured', 'How a family farm rebuilt tired soil and found a new rhythm of growth, one season at a time.', 'sunset-wheat', 'Editorial Team', '6 min read', true, '2026-11-20'],
            ['the-farmer-who-listens-to-the-soil', 'The Farmer Who Listens to the Soil', 'farmer-success', 'A sample story about a grower who swapped guesswork for soil data and never looked back.', 'soil-hands', 'Editorial Team', '5 min read', true, '2026-11-02'],
            ['drones-above-the-rice-paddies', 'Drones Above the Paddies', 'innovation', 'Aerial imaging is helping growers spot crop stress days before it is visible from the ground.', 'drone', 'Technology Desk', '4 min read', false, '2026-10-18'],
            ['her-first-harvest-her-own-land', 'Her First Harvest, Her Own Land', 'farmer-success', 'A young grower’s journey from first seedlings to a confident, thriving market garden.', 'woman-planting', 'Editorial Team', '7 min read', false, '2026-10-05'],
            ['smarter-water-for-thirsty-fields', 'Smarter Water for Thirsty Fields', 'innovation', 'Moisture sensing and drip systems are changing how farms think about every litre.', 'rice-paddy', 'Technology Desk', '5 min read', false, '2026-09-22'],
            ['the-quiet-power-of-cover-crops', 'The Quiet Power of Cover Crops', 'featured', 'Why the crop you never harvest may be the most valuable one on the farm.', 'young-crop-rows', 'Agronomy Team', '6 min read', false, '2026-09-08'],
        ] as [$slug, $title, $cat, $excerpt, $img, $author, $rt, $feat, $date]) {
            Story::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'category' => $cat, 'excerpt' => $excerpt, 'image' => $img, 'author' => $author,
                'read_time' => $rt, 'is_featured' => $feat, 'published_at' => $date, 'body' => $this->body([$excerpt, ...$filler]),
            ]);
        }

        foreach ([
            ['agro-harvest-unveils-new-brand-identity', 'Agro Harvest Unveils a New Brand Identity', 'press-release', 'A fresh look that reflects our commitment to farmers, quality and sustainable growth.', 'green-hills', '2026-12-01'],
            ['field-day-open-to-growers', 'Field Day: Open Invitation to Growers', 'event', 'Join our agronomists for a hands-on day of demonstrations, soil clinics and Q&A. Date and venue to be confirmed.', 'tractor-field', '2026-11-25'],
            ['new-farmer-training-programme', 'New Farmer Training Programme Announced', 'announcement', 'A seasonal programme covering crop planning, soil health and safe input use.', 'nursery-hands', '2026-11-12'],
            ['sustainability-roadmap-published', 'Sustainability Roadmap Published', 'press-release', 'Our priorities on soil, water, climate and biodiversity are now outlined in a public roadmap.', 'solar-farm', '2026-10-28'],
            ['harvest-season-operations-update', 'Harvest Season Operations Update', 'update', 'What growers and partners can expect from logistics and support teams this season.', 'field-workers', '2026-10-10'],
            ['agri-innovation-expo-participation', 'Agro Harvest at the Agri-Innovation Expo', 'event', 'Meet the team and explore our crop solutions and farming technology demonstrations.', 'wheat-handshake', '2026-09-30'],
        ] as [$slug, $title, $cat, $excerpt, $img, $date]) {
            NewsArticle::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'category' => $cat, 'excerpt' => $excerpt, 'image' => $img, 'published_at' => $date,
                'body' => $this->body([$excerpt, 'This is a demo announcement. Replace this text with the full, verified press release or update.', '# About Agro Harvest', config('agroharvest.description')]),
            ]);
        }

        $features = ['Quality-tested and traceable', 'Backed by agronomist guidance', 'Suited to local growing conditions', 'Supplied with clear usage instructions'];
        foreach ([
            ['premium-hybrid-seeds', 'Premium Hybrid Seeds', 'seeds', 'High-vigour seed selected for strong germination, uniform stands and dependable yield.', 'corn-seedlings', true],
            ['vegetable-seed-collection', 'Vegetable Seed Collection', 'seeds', 'A curated range of vegetable varieties for market growers and home gardens.', 'seedling-pots', false],
            ['integrated-crop-protection', 'Integrated Crop Protection', 'crop-solutions', 'Programmes that protect yield while respecting beneficial insects and the wider environment.', 'crop-rows', true],
            ['crop-nutrition-programmes', 'Crop Nutrition Programmes', 'crop-solutions', 'Balanced nutrition plans matched to crop stage, soil type and yield goals.', 'green-fields-dusk', false],
            ['organic-soil-conditioners', 'Organic Soil Conditioners', 'soil-nutrition', 'Compost-based conditioners that rebuild structure, water retention and soil life.', 'soil-scoop', true],
            ['soil-testing-service', 'Soil Testing & Analysis', 'soil-nutrition', 'Laboratory-style analysis with a clear, practical recommendation report.', 'gloved-seedling', false],
            ['precision-irrigation-systems', 'Precision Irrigation Systems', 'farming-technology', 'Drip and sensor-guided irrigation that saves water and improves uniformity.', 'rice-paddy', true],
            ['drone-crop-monitoring', 'Drone Crop Monitoring', 'farming-technology', 'Aerial imagery and field maps to detect stress early and target interventions.', 'drone', false],
            ['agronomy-advisory', 'Agronomy Advisory', 'advisory-services', 'On-farm advice from agronomists, from planning to harvest and storage.', 'farmer-planting', false],
            ['farmer-training-academy', 'Farmer Training Academy', 'advisory-services', 'Practical workshops on modern, sustainable and profitable farming.', 'woman-planting', false],
        ] as $i => [$slug, $name, $cat, $summary, $img, $feat]) {
            Product::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'category' => $cat, 'summary' => $summary, 'image' => $img, 'is_featured' => $feat, 'sort' => $i,
                'features' => $features,
                'description' => $this->body([$summary, 'Product details shown here are demonstration content. Specifications, availability and usage guidance should be confirmed with Agro Harvest before purchase.', 'Our team can help you select the right option for your crop, soil and goals.']),
            ]);
        }

        foreach ([
            ['agronomist', 'Field Agronomist', 'Agronomy', 'Regional field office', 'Full-time', 'Advise growers on crop planning, nutrition and protection.'],
            ['sustainability-officer', 'Sustainability Programme Officer', 'Sustainability', 'Head office', 'Full-time', 'Lead soil, water and climate-smart farming initiatives with partner farms.'],
            ['farm-technology-specialist', 'Farm Technology Specialist', 'Technology', 'Hybrid', 'Full-time', 'Deploy and support irrigation, sensing and drone solutions.'],
            ['marketing-communications-executive', 'Marketing & Communications Executive', 'Marketing', 'Head office', 'Full-time', 'Tell the Agro Harvest story across digital, print and field events.'],
            ['supply-chain-coordinator', 'Supply Chain Coordinator', 'Operations', 'Warehouse & logistics', 'Full-time', 'Keep seed and input supply moving reliably to farmers.'],
            ['agri-internship', 'Agribusiness Intern', 'Internship', 'Head office', 'Internship', 'Learn across agronomy, sales and operations in a 3-month programme.'],
        ] as [$slug, $title, $dept, $loc, $type, $summary]) {
            JobOpening::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'department' => $dept, 'location' => $loc, 'type' => $type, 'summary' => $summary,
                'responsibilities' => ['Support Agro Harvest’s mission and farmer partners', 'Collaborate with cross-functional teams', 'Maintain accurate records and reports', 'Represent the company professionally'],
                'requirements' => ['Relevant education or equivalent experience', 'Strong communication skills', 'Passion for agriculture and sustainability', 'Willingness to travel to field sites when required'],
                'is_open' => true, 'posted_at' => now()->subDays(Str::length($slug) % 20 + 3),
            ]);
        }

        $this->seedSiteContent();
        $this->seedAdmin();
    }

    /** Only fills empty tables, so admin edits are never overwritten. */
    private function seedSiteContent(): void
    {
        if (! Slide::exists()) {
            foreach ([['slider/slider1-lg.jpg', 'A farmer holding a basin of golden corn cobs, seen from above'], ['slider/slider2-lg.jpg', 'A woman tossing corn cobs from a huge harvest pile under a blue sky'], ['slider/slider3-lg.jpg', 'A farmer inspecting tall green maize in his field']] as $i => [$img, $alt]) {
                Slide::create(['image' => $img, 'alt' => $alt, 'sort' => $i, 'is_active' => true]);
            }
        }
        if (! Stat::exists()) {
            foreach (config('agroharvest.stats') as $i => $s) {
                Stat::create(['value' => $s['value'], 'suffix' => $s['suffix'], 'label' => $s['label'], 'sort' => $i]);
            }
        }
        if (! TeamMember::exists()) {
            foreach (config('agroharvest.team') as $i => $m) {
                TeamMember::create($m + ['sort' => $i]);
            }
        }
        if (! ContentItem::exists()) {
            foreach (config('agroharvest.values') as $i => $v) {
                ContentItem::create(['group' => 'value', 'sort' => $i] + $v);
            }
            foreach (config('agroharvest.culture') as $i => $v) {
                ContentItem::create(['group' => 'culture', 'sort' => $i] + $v);
            }
            foreach (config('agroharvest.sustainability.pillars') as $i => $v) {
                ContentItem::create(['group' => 'pillar', 'sort' => $i, 'title' => $v['title'], 'text' => $v['text'], 'image' => $v['image']]);
            }
            foreach (config('agroharvest.sustainability.goals') as $i => $v) {
                ContentItem::create(['group' => 'goal', 'sort' => $i] + $v);
            }
        }
    }

    /** Admin login comes from .env (ADMIN_EMAIL / ADMIN_PASSWORD) — never hard-code credentials. */
    private function seedAccess(): void
    {
        // dropdown lists (editable in the admin) start from the defaults in config
        foreach (\App\Models\Option::GROUPS as $group => [$configKey]) {
            if (! \App\Models\Option::where('group', $group)->exists()) {
                $i = 0;
                foreach (config("agroharvest.{$configKey}") as $key => $label) {
                    \App\Models\Option::create(['group' => $group, 'key' => $key, 'label' => $label, 'sort' => $i++, 'is_active' => true]);
                }
            }
        }

        \App\Models\Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator', 'description' => 'Full access to everything, including users and roles.']);
        $content = ['stories', 'news', 'products', 'jobs', 'slides', 'stats', 'team', 'values', 'pillars', 'goals', 'culture'];
        \App\Models\Role::firstOrCreate(['slug' => 'editor'], [
            'name' => 'Content editor',
            'description' => 'Writes and edits website content. Cannot manage users, settings or delete messages.',
            'permissions' => collect($content)->mapWithKeys(fn ($k) => [$k => ['view', 'create', 'edit', 'delete']])->all()
                + ['messages' => ['view'], 'applications' => ['view']],
        ]);
    }

    private function seedAdmin(): void
    {
        $this->seedAccess();
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if ($email && $password) {
            User::updateOrCreate(['email' => $email], ['name' => 'Administrator', 'password' => Hash::make($password), 'role_id' => \App\Models\Role::where('slug', 'admin')->value('id'), 'is_active' => true]);
        }
    }
}
