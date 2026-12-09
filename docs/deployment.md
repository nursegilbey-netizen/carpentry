# Deployment runbook (Hostinger Business)

Confirmed 2026-12-08: PHP 8.3.37, MariaDB 10.5, SSH on, cron every minute, web root `public_html`.

## One-time setup

1. hPanel → Databases: create database + user for **staging** and, separately, **production**. Least privilege, strong passwords.
2. SSH in. Put the app **beside** the web root, never inside it:
   ```
   ~/domains/gilbeycarpentry.com/
       gilbey-app/        <- git checkout (code, .env, storage)
       public_html/       <- becomes a symlink to gilbey-app/public
   ```
3. `git clone <repo> gilbey-app && cd gilbey-app`
4. `composer install --no-dev --optimize-autoloader`
5. Build assets locally (`npm run build`) and upload `public/build/`, or commit it on the deploy branch (Hostinger shared plans have no guaranteed Node build step for PHP sites).
6. `cp .env.example .env`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://gilbeycarpentry.com`, `DB_CONNECTION=mariadb` + credentials, mail SMTP settings, `GILBEY_*` values. `php artisan key:generate`.
7. Back up any existing `public_html` content, then: `mv public_html public_html.bak && ln -s gilbey-app/public public_html`.
   If Hostinger refuses the symlink, point the domain's document root at `gilbey-app/public` in hPanel instead.
8. `php artisan migrate --force && php artisan db:seed --force` (first deploy only), `php artisan storage:link` is **not** needed (uploads are private).
9. `chmod -R 775 storage bootstrap/cache`
10. hPanel → Cron Jobs, every minute:
    `cd ~/domains/gilbeycarpentry.com/gilbey-app && /usr/bin/php artisan schedule:run >> /dev/null 2>&1`
11. `php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan filament:optimize`
12a. `php artisan gilbey:create-owner your-email@example.com` (prompts for a password of 12+ characters). Sign in at `/admin` and scan the QR code with an authenticator app (Google Authenticator, Microsoft Authenticator, 1Password). Save the recovery codes somewhere safe.
12. Mail: add SPF, DKIM and DMARC records for the sending domain before going live.

## Photos uploaded in the admin

They live in `gilbey-app/public/images/portfolio/uploads/`, which is not in git. `git pull` leaves them alone; include this folder in backups.

## Each release

1. hPanel backup (database + files) or `mysqldump`.
2. `git pull && composer install --no-dev -o && php artisan migrate --force && php artisan optimize`.
3. Smoke test: home, portfolio, planner submission on staging, confirmation email received.
4. Rollback: `git checkout <previous tag> && composer install --no-dev -o && php artisan optimize`; restore the database backup only if a migration changed data.

## Before production launch (owner sign-off)

- [ ] Privacy and terms reviewed
- [ ] Every public claim, About page sentence and caption approved
- [ ] Business email + phone set; owner notification address set
- [ ] Insurance / licensing wording verified (or left blank)
- [ ] Backups confirmed restorable
