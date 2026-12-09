# Gilbey Carpentry website

Laravel 13 (PHP 8.3+) site for Gilbey Carpentry LLC: public marketing pages, portfolio and a secure project-inquiry planner. Built for Hostinger Business shared hosting (MariaDB, cron, no persistent workers).

## Status

Milestone M1 in progress. Done: public pages, portfolio with real photos, project planner with private photo uploads, consent records, duplicate protection, rate limiting, queued emails, sitemap, LocalBusiness schema, 34 automated tests. Next: owner admin panel (content, pricing, portfolio, leads), staging deploy.

## Local development

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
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
