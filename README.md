# Gilbey Carpentry website

Laravel 13 (PHP 8.3+) site for Gilbey Carpentry LLC: public marketing pages, portfolio and a secure project-inquiry planner. Built for Hostinger Business shared hosting (MariaDB, cron, no persistent workers).

## Status

Milestone M1 feature-complete pending staging deploy and owner content review.

- Public site: pages, portfolio with real photos, project planner with private photo uploads, consent records, duplicate protection, rate limiting, queued emails, sitemap, LocalBusiness schema.
- Owner admin (`/admin`, Filament 5, 2FA required): inquiry inbox with tabs, fit scores, outside-area flags, overdue flags, private photos, status changes with reasons, notes, score override; portfolio projects with photo upload (auto-resized, metadata stripped), drag reorder, before/after pairs, consent lock; services with price publish switch; FAQ; service areas with ZIP lists; business info; dashboard with cron/email health.
- 45 automated tests.

## Local development

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan gilbey:create-owner you@example.com   # admin account; set up 2FA at first sign-in
php artisan serve                                  # site: /, admin: /admin
php artisan test
```

Emails go to the log in development (`MAIL_MAILER=log`).

## Key places

| What | Where |
| --- | --- |
| Business facts (email, phone, tagline) | `config/gilbey.php` + `.env` |
| Launch content (services, FAQ, areas, portfolio) | `database/seeders/ContentSeeder.php` |
| Inquiry pipeline | `app/Services/LeadIntake.php` |
| Photo metadata stripping | `app/Services/ImageSanitizer.php` |
| Lead pipeline states | `app/Support/LeadStatus.php` |
| Cron / queue | `routes/console.php` |
| Deployment | `docs/deployment.md` |
| Decisions | `docs/decisions.md` |

## Rules this code enforces

- Portfolio projects show only when published **and** either the owner's own work or backed by customer consent.
- Starting prices stay hidden until `price_published` is set.
- No street address is rendered anywhere; schema uses city only.
- Uploaded photos are re-encoded (EXIF/GPS removed), renamed randomly and stored outside the web root.
- Marketing consent is opt-in and separate from permission to reply. Consent and audit rows are append-only.

Logo files and how to rebuild them: `docs/brand.md`.
