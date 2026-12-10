# Deployment runbook (Hostinger Business)

Confirmed 2026-12-08: PHP 8.3.37 (web), MariaDB 10.5, SSH on, cron every minute, web root `public_html`.

**Important:** the SSH command line defaults to PHP 8.1. Always call PHP 8.3 explicitly:
`/opt/alt/php83/usr/bin/php` (and Composer as `/opt/alt/php83/usr/bin/php /usr/local/bin/composer`).
`crontab` is not available over SSH; add cron jobs in hPanel.

## Staging (live since 2026-12-08)

| Item | Value |
| --- | --- |
| URL | https://staging.gilbeycarpentry.com (browser password: `preview` + owner-chosen password) |
| App folder | `~/gilbey-staging` (git checkout of `main`) |
| Web folder | `~/domains/gilbeycarpentry.com/public_html/staging` → symlink to `~/gilbey-staging/public` |
| Database | `u369442653_gilbey_staging` |
| Mail | `MAIL_MAILER=log` (nothing is sent from staging) |
| Cron (hPanel, every minute) | `/opt/alt/php83/usr/bin/php /home/u369442653/gilbey-staging/artisan schedule:run >> /dev/null 2>&1` |

Update staging:
```
cd ~/gilbey-staging && git pull && /opt/alt/php83/usr/bin/php /usr/local/bin/composer install --no-dev -o --no-interaction && /opt/alt/php83/usr/bin/php artisan migrate --force && /opt/alt/php83/usr/bin/php artisan optimize && /opt/alt/php83/usr/bin/php artisan filament:optimize
```

**Production note:** the staging web folder lives inside the main `public_html`. Production must not replace `public_html` with a symlink (that would remove the staging folder); instead, point production at its own app with an `.htaccess` rewrite or per-file links that leave `public_html/staging` in place.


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


## Production (live since 2026-12-09)

| | |
|---|---|
| App folder | `~/gilbey-production` (own database and `.env`; mail via hello@gilbeycarpentry.com on smtp.hostinger.com:465) |
| Web folder | `~/domains/gilbeycarpentry.com/public_html` stays a real folder. Each item in `public/` is symlinked into it; `.htaccess` is copied. The `staging` symlink inside it is left alone. |
| Old default page | moved to `~/public_html-backup/` |

Deploy:

```
cd ~/gilbey-production && P=/opt/alt/php83/usr/bin/php && git pull -q && $P /usr/local/bin/composer install --no-dev -o --no-interaction && $P artisan migrate --force && $P artisan optimize && $P artisan filament:optimize
W=~/domains/gilbeycarpentry.com/public_html; for f in $(ls -A public); do [ "$f" = .htaccess ] && continue; [ -e "$W/$f" ] || ln -s ~/gilbey-production/public/$f $W/$f; done; cp public/.htaccess $W/.htaccess
```

The second line only matters when a new top-level file or folder appears in `public/`, or `.htaccess` changes.
