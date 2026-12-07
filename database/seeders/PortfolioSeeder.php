<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\Reference;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedServices();
        $this->seedProjects();
        $this->seedSkills();
        $this->seedReferences();
        $this->seedClients();
    }

    private function seedServices(): void
    {
        $services = [
            [
                'title' => 'Interior Design',
                'slug' => 'interior-design',
                'icon' => 'armchair',
                'summary' => 'Considered residential and commercial interiors — from spatial planning and material palettes to bespoke joinery and final styling.',
                'deliverables' => ['Space planning', 'Material & lighting palettes', 'Custom joinery', 'Styling & handover'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Exterior Design',
                'slug' => 'exterior-design',
                'icon' => 'building',
                'summary' => 'Facades that respond to climate, light and context, balancing sculptural form with the practicalities of everyday performance.',
                'deliverables' => ['Facade concepts', 'Material & shading studies', 'Construction detailing', 'Site coordination'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Landscape Design',
                'slug' => 'landscape-design',
                'icon' => 'leaf',
                'summary' => 'Gardens and courtyards conceived as outdoor rooms — seasonal planting, softscaping and calm transitions between inside and out.',
                'deliverables' => ['Outdoor room planning', 'Planting & softscape', 'Hardscape detailing', 'Garden lighting'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Graphic Design',
                'slug' => 'graphic-design',
                'icon' => 'pen-tool',
                'summary' => 'Visual identities, presentation systems and collateral that give design-led businesses a clear, confident voice.',
                'deliverables' => ['Identity systems', 'Presentation design', 'Marketing collateral', 'Art direction'],
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'title' => 'The Courtyard Residence',
                'slug' => 'the-courtyard-residence',
                'category' => 'Interior Design',
                'location' => 'Gulshan, Dhaka',
                'year' => 2025,
                'area' => '3,200 sq ft',
                'client' => 'Private family',
                'excerpt' => 'A warm, gallery-like family home arranged around a planted internal courtyard.',
                'description' => "The brief was simple: a home that could hold three generations without ever feeling busy. We reworked the plan around a central courtyard, pulling daylight deep into the living spaces and giving every room a quiet view of green.\n\nLime-washed walls, pale oak and hand-finished plaster set a restrained base. Brass, cane and stone add warmth where it matters. Custom seating, a sculpted staircase and a carefully layered lighting scheme complete a home that feels collected rather than decorated.",
                'cover_image' => 'images/projects/the-courtyard-residence.jpg',
                'gallery' => [
                    'images/projects/the-courtyard-residence.jpg',
                    'images/details/detail-01.jpg',
                    'images/details/detail-02.jpg',
                    'images/details/detail-07.jpg',
                ],
                'scope' => ['Interior architecture', 'Space planning', 'Custom furniture', 'Lighting design', 'Styling'],
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Nordhaus Apartment',
                'slug' => 'nordhaus-apartment',
                'category' => 'Interior Design',
                'location' => 'Banani, Dhaka',
                'year' => 2024,
                'area' => '1,850 sq ft',
                'client' => 'Nordhaus Living',
                'excerpt' => 'A compact city apartment reimagined as a calm, light-filled retreat.',
                'description' => "Working within a tight footprint, we removed unnecessary partitions and let one continuous oak floor tie the apartment together. A low sofa spine defines the living area without closing it off, while a full-height mirrored wall doubles the sense of space.\n\nMuted olive joinery, linen textures and a small, deliberate art collection keep the atmosphere soft and personal. Every piece of storage was drawn to measure so that the everyday can disappear at the end of the day.",
                'cover_image' => 'images/projects/nordhaus-apartment.jpg',
                'gallery' => [
                    'images/projects/nordhaus-apartment.jpg',
                    'images/details/detail-07.jpg',
                    'images/details/detail-01.jpg',
                ],
                'scope' => ['Interior design', 'Space planning', 'Joinery', 'Lighting'],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Cedar & Stone Villa',
                'slug' => 'cedar-and-stone-villa',
                'category' => 'Exterior Design',
                'location' => 'Chattogram, Bangladesh',
                'year' => 2024,
                'area' => '6,400 sq ft',
                'client' => 'Private client',
                'excerpt' => 'A low-slung villa that settles into its hillside, framed by cedar and local stone.',
                'description' => "The house is conceived as two quiet volumes stepping down the slope, connected by a glazed bridge. Deep eaves and vertical cedar screens protect the interior from the western sun, while rough-cut stone anchors the base to the site.\n\nAt dusk, the facade dissolves into a sequence of warm, low-lit openings — a calm presence rather than a statement. Detailing was developed closely with the structural team so that the material transitions remain crisp and weather gracefully.",
                'cover_image' => 'images/projects/cedar-and-stone-villa.jpg',
                'gallery' => [
                    'images/projects/cedar-and-stone-villa.jpg',
                    'images/details/detail-03.jpg',
                    'images/details/detail-08.jpg',
                ],
                'scope' => ['Facade design', 'Material studies', 'Shading strategy', 'Site coordination'],
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'A Quiet Suite',
                'slug' => 'a-quiet-suite',
                'category' => 'Interior Design',
                'location' => 'Dhanmondi, Dhaka',
                'year' => 2023,
                'area' => '620 sq ft',
                'client' => 'Boutique residence',
                'excerpt' => 'A boutique guest suite designed as a single, restorative room.',
                'description' => "Every element in this suite was chosen to slow the pace: a low platform bed, a deep reading chair, linen curtains that filter rather than block the light. A dark olive alcove conceals storage and a small bar, keeping the main room uncluttered.\n\nThe palette is deliberately narrow — chalk, walnut, aged brass and one deep green. The result is a room that feels generous despite its size, and quiet enough to properly rest in.",
                'cover_image' => 'images/projects/a-quiet-suite.jpg',
                'gallery' => [
                    'images/projects/a-quiet-suite.jpg',
                    'images/details/detail-02.jpg',
                    'images/details/detail-07.jpg',
                ],
                'scope' => ['Interior design', 'Custom bed & joinery', 'Lighting', 'Styling'],
                'featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Secret Garden Courtyard',
                'slug' => 'secret-garden-courtyard',
                'category' => 'Landscape Design',
                'location' => 'Bashundhara, Dhaka',
                'year' => 2023,
                'area' => '2,100 sq ft',
                'client' => 'Private residence',
                'excerpt' => 'A forgotten side yard transformed into a layered, all-season garden.',
                'description' => "The garden is arranged as a series of rooms rather than one open lawn. A gravel path leads from the kitchen door through clipped hedging to a small dining terrace under an existing mango tree.\n\nPlanting is dense and seasonal, with shade-loving perennials at the edges and scented jasmine trained along the boundary wall. A simple water channel masks the sound of the street and gives the garden its own quiet rhythm.",
                'cover_image' => 'images/projects/secret-garden-courtyard.jpg',
                'gallery' => [
                    'images/projects/secret-garden-courtyard.jpg',
                    'images/details/detail-03.jpg',
                    'images/details/detail-04.jpg',
                ],
                'scope' => ['Landscape concept', 'Planting plan', 'Hardscape', 'Water feature'],
                'featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Verde Living — Brand Identity',
                'slug' => 'verde-living-identity',
                'category' => 'Graphic Design',
                'location' => 'Dhaka, Bangladesh',
                'year' => 2025,
                'area' => 'Identity system',
                'client' => 'Verde Living',
                'excerpt' => 'A tactile identity for a design-led homeware studio.',
                'description' => "Verde Living needed a visual language as considered as its objects. We built the identity around a hand-drawn leaf mark, a warm off-white palette and a flexible editorial grid.\n\nThe system spans packaging, a lookbook, stationery and digital templates — quiet enough to let the products lead, distinctive enough to be recognised across a shelf. A restrained set of typographic rules keeps every touchpoint consistent without feeling rigid.",
                'cover_image' => 'images/projects/verde-living-identity.jpg',
                'gallery' => [
                    'images/projects/verde-living-identity.jpg',
                    'images/details/detail-05.jpg',
                    'images/details/detail-06.jpg',
                ],
                'scope' => ['Visual identity', 'Packaging', 'Art direction', 'Editorial design'],
                'featured' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Atelier Nine Workspace',
                'slug' => 'atelier-nine-workspace',
                'category' => 'Interior Design',
                'location' => 'Motijheel, Dhaka',
                'year' => 2022,
                'area' => '4,200 sq ft',
                'client' => 'Atelier Nine',
                'excerpt' => 'A light-filled studio for an architecture practice, built around collaboration.',
                'description' => "An existing floor plate was opened up to create a central 'street' for conversation and pin-ups, flanked by focused work zones and two quiet rooms. Industrial glazing, exposed services and a warm timber floor keep the space honest and adaptable.\n\nFurniture was selected to be moved, repaired and lived with. The palette stays deliberately neutral so that models, drawings and material samples can bring the colour.",
                'cover_image' => 'images/projects/atelier-nine-workspace.jpg',
                'gallery' => [
                    'images/projects/atelier-nine-workspace.jpg',
                    'images/details/detail-07.jpg',
                    'images/details/detail-01.jpg',
                ],
                'scope' => ['Workplace strategy', 'Interior design', 'Furniture selection', 'Lighting'],
                'featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Maison Nine',
                'slug' => 'maison-nine',
                'category' => 'Interior Design',
                'location' => 'Gulshan, Dhaka',
                'year' => 2026,
                'area' => '3,800 sq ft',
                'client' => 'Maison Nine',
                'excerpt' => 'A restrained dining room where material and light do the talking.',
                'description' => "Designed for long lunches and late dinners, the room is deliberately simple: a solid oak table, sculptural chairs, a plaster ceiling that catches the light.\n\nA ribbon window frames the garden, and a bronze pendant lowers the scale of the room at night. Storage and service are hidden behind a seamless oak wall, leaving the space free for conversation.",
                'cover_image' => 'images/projects/maison-nine.jpg',
                'gallery' => [
                    'images/projects/maison-nine.jpg',
                    'images/details/detail-01.jpg',
                    'images/details/detail-02.jpg',
                ],
                'scope' => ['Interior design', 'Custom dining table', 'Lighting design', 'Styling'],
                'featured' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }

    private function seedSkills(): void
    {
        $skills = [
            ['name' => 'AutoCAD', 'category' => 'software', 'icon' => 'Ac', 'level' => 95, 'sort_order' => 1],
            ['name' => 'SketchUp', 'category' => 'software', 'icon' => 'Su', 'level' => 92, 'sort_order' => 2],
            ['name' => '3ds Max', 'category' => 'software', 'icon' => '3D', 'level' => 84, 'sort_order' => 3],
            ['name' => 'V-Ray', 'category' => 'software', 'icon' => 'Vr', 'level' => 86, 'sort_order' => 4],
            ['name' => 'Lumion', 'category' => 'software', 'icon' => 'Lu', 'level' => 90, 'sort_order' => 5],
            ['name' => 'Enscape', 'category' => 'software', 'icon' => 'En', 'level' => 88, 'sort_order' => 6],
            ['name' => 'Adobe Illustrator', 'category' => 'software', 'icon' => 'Ai', 'level' => 90, 'sort_order' => 7],
            ['name' => 'Adobe Photoshop', 'category' => 'software', 'icon' => 'Ps', 'level' => 84, 'sort_order' => 8],
            ['name' => 'Premiere Pro', 'category' => 'software', 'icon' => 'Pr', 'level' => 76, 'sort_order' => 9],
            ['name' => 'Quotation & BOQ Preparation', 'category' => 'professional', 'icon' => 'file-text', 'level' => 92, 'sort_order' => 10],
            ['name' => 'Project Coordination & Management', 'category' => 'professional', 'icon' => 'clipboard-check', 'level' => 96, 'sort_order' => 11],
            ['name' => 'Team Leadership & Management', 'category' => 'professional', 'icon' => 'users', 'level' => 94, 'sort_order' => 12],
            ['name' => 'Site Supervision & Execution', 'category' => 'professional', 'icon' => 'hard-hat', 'level' => 97, 'sort_order' => 13],
            ['name' => 'Client & Vendor Management', 'category' => 'professional', 'icon' => 'handshake', 'level' => 95, 'sort_order' => 14],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'category' => $skill['category']],
                $skill,
            );
        }
    }

    private function seedReferences(): void
    {
        $references = [
            [
                'name' => 'Nusrat Jahan',
                'initials' => 'NJ',
                'designation' => 'Principal Architect',
                'company' => 'Studio Terra',
                'email' => 'nusrat@studioterra.com.bd',
                'phone' => '+880 1711 204 880',
                'note' => 'Gobinda brings a rare combination of design sensitivity and on-site discipline. He is the person I trust when a project needs both care and momentum.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Tanvir Hossain',
                'initials' => 'TH',
                'designation' => 'Director — Project Delivery',
                'company' => 'Meridian Developments',
                'email' => 'tanvir@meridiandev.com',
                'phone' => '+880 1811 765 430',
                'note' => 'His drawings are clear, his BOQs are honest and his coordination keeps everyone moving in the same direction. A genuinely dependable partner.',
                'sort_order' => 2,
            ],
        ];

        foreach ($references as $reference) {
            Reference::updateOrCreate(
                ['name' => $reference['name'], 'company' => $reference['company']],
                $reference,
            );
        }
    }

    private function seedClients(): void
    {
        $clients = [
            ['name' => 'Aurum Interiors', 'logo_path' => 'images/clients/aurum.svg', 'sort_order' => 1],
            ['name' => 'Nordhaus', 'logo_path' => 'images/clients/nordhaus.svg', 'sort_order' => 2],
            ['name' => 'Verde Living', 'logo_path' => 'images/clients/verde.svg', 'sort_order' => 3],
            ['name' => 'Atelier Nine', 'logo_path' => 'images/clients/atelier-nine.svg', 'sort_order' => 4],
            ['name' => 'Lumen Studio', 'logo_path' => 'images/clients/lumen.svg', 'sort_order' => 5],
            ['name' => 'Terra & Co.', 'logo_path' => 'images/clients/terra.svg', 'sort_order' => 6],
            ['name' => 'Sora Group', 'logo_path' => 'images/clients/sora.svg', 'sort_order' => 7],
            ['name' => 'Meridian Developments', 'logo_path' => 'images/clients/meridian.svg', 'sort_order' => 8],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['name' => $client['name']], $client);
        }
    }
}
