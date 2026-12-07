# Gobinda Majumder — Portfolio

A premium, fully responsive personal portfolio website for an interior designer / project coordinator. Built with Laravel, Blade, Bootstrap 5, Swiper.js and a custom editorial design system.

The layout follows the supplied reference (`../desing.jpeg`) but develops it into a more refined, contemporary portfolio: warm ivory, soft sage/sand/mist/blush section backgrounds, deep navy panels, muted brass accents, modern all-sans typography, asymmetric project layouts, subtle reveal animations and a considered mobile experience.

## Stack

- Laravel 13 + Blade components and layouts
- Bootstrap 5.3 for the grid, offcanvas menu and form foundations
- Swiper 14 for the client carousel and project gallery
- Vite 8 for asset bundling
- **Outfit** (display) + **Manrope** (body), self-hosted through Fontsource
- SQLite by default (works with MySQL/PostgreSQL too)
- PHPUnit feature tests

## Features

- Sticky header with desktop navigation and an accessible mobile offcanvas menu
- Editorial hero with portrait, rotating badge, availability card and animated stats
- Services, selected work, capabilities, references and client carousel driven by the database
- Project archive with server-side category filtering
- Project detail pages with facts, scope, narrative, Swiper gallery, related work and previous/next navigation
- Contact form with server-side validation, honeypot, rate limiting and database persistence
- Downloadable PDF CV served privately through a Laravel route
- SEO metadata, Open Graph card, JSON-LD (Person, WebSite, ProfessionalService, CreativeWork), sitemap and robots.txt
- Reveal-on-scroll, counters, scrollspy, progress bars, focus styles and reduced-motion support

## Getting started

```bash
cd ai

composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

php artisan migrate --seed
npm install
npm run build

php artisan serve
```

Open the URL printed by `php artisan serve` (typically `http://127.0.0.1:8000`).

For local frontend development:

```bash
npm run dev
php artisan serve
```

## Managing content

| What | Where |
| --- | --- |
| Name, role, contact details, socials, hero copy, stats | `config/portfolio.php` |
| Services, projects, skills, references, clients | `database/seeders/PortfolioSeeder.php` |
| Project imagery | `public/images/projects/` (full) and `public/images/projects/thumbs/` |
| Gallery details | `public/images/details/` |
| Client logos | `public/images/clients/` |
| CV PDF | `storage/app/private/cv/gobinda-majumder-cv.pdf` |
| Contact submissions | `contact_messages` table |

The seeded records are idempotent, so you can re-run `php artisan db:seed` after editing the seeder. To replace the CV, overwrite the PDF at the path above (or update `DownloadCvController`). Social URLs in `config/portfolio.php` are placeholders and should be pointed at the real profiles before launch.

### Contact submissions

Contact messages are stored in `contact_messages` with the sender's IP address and a `read_at` timestamp. There is intentionally no public admin panel; inspect messages with:

```bash
php artisan tinker --execute="dump(App\Models\ContactMessage::latest()->get()->toArray());"
```

### Images

Project and portrait photography is realistic Unsplash placeholder imagery, downloaded and resized locally so the site does not depend on a third-party CDN. Replace the files with final project photography while keeping the same paths, or update the database `cover_image` / `gallery` values.

### Notes

- Set `APP_URL` to the production domain before deploying. `route()` and the sitemap use it.
- The CV is stored outside `public/` and streamed through `/download-cv`.
- Social profile URLs, client names and reference details are placeholders for the design demo.

## Routes

| Method | URI | Name |
| --- | --- | --- |
| GET | `/` | `home` |
| GET | `/projects` | `projects.index` |
| GET | `/projects/{slug}` | `projects.show` |
| POST | `/contact` | `contact.store` |
| GET | `/download-cv` | `cv.download` |
| GET | `/sitemap.xml` | `sitemap` |
| GET | `/robots.txt` | `robots` |

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

The feature suite covers the home page, project archive/filter/detail, contact validation and persistence, CV download, sitemap/robots and the custom 404 page.

## Project structure

```
app/Http/Controllers/        Home, projects, contact, CV, sitemap
app/Http/Requests/           Contact form validation
app/Models/                  Service, Project, Skill, Reference, Client, ContactMessage
database/migrations/         Portfolio schema
database/seeders/            PortfolioSeeder (all demo content)
resources/css/theme/         tokens, base, layout, components, pages, responsive
resources/js/modules/        header, reveal, counters, scrollspy, sliders, forms, to-top
resources/views/components/  icon, brand, section heading, cards, fields
resources/views/partials/    hero, about, services, projects, skills, references, clients, contact
resources/views/projects/    archive + detail
```
