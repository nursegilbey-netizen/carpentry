# Gilbey Carpentry website: notes for coding agents

Laravel 13 + Filament 5 on Hostinger Business shared hosting (PHP 8.3, MariaDB 10.5, cron every minute, no persistent workers, no Redis).

## Commands
- `php artisan test`: must stay green before any commit.
- `npm run build`: Tailwind v4 + Vite. Custom classes are `@utility` blocks in `resources/css/app.css` (Tailwind v4 cannot `@apply` classes defined in `@layer components`).
- `php artisan gilbey:create-owner you@example.com`: owner admin account (2FA is required at first sign-in).

## Rules that must not regress (see the tests)
- Never render a street address, unverified credential, review or guarantee.
- Portfolio projects publish only when the owner's own work or with customer consent (model guard + form lock).
- Prices hidden unless `price_published`.
- Uploads: re-encode with GD (strips EXIF/GPS), random names, private disk; portfolio uploads go to `public/images/portfolio/uploads` (gitignored).
- Consent and audit rows are append-only. Lead status changes go through `Lead::transitionTo()`.
- Admin access: `role = owner` only (`User::canAccessPanel`); `role` is not mass-assignable.

## Filament gotcha
Closures are injected **by parameter name**: use `$state`, `$record`, `$query`, `$get`, `$set`. A closure typed `fn (Builder $q)` receives an empty new Builder, not the table query.

## Docs
`README.md`, `docs/deployment.md`, `docs/decisions.md`, `CHANGELOG.md`.
