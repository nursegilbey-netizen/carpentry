# Changelog

## 2026-12-10 (home banner)
- The home page banner photo is chosen in the admin: any portfolio photo's row has "Use as home banner", and a house icon marks the current one. Falls back to the original kitchen shot if the chosen photo's project is unpublished.

## 2026-12-10 (photos, header)
- Every photo in the website gallery folder is now on the site: 40 more kitchen photos (process and finished), stair before/railing/finished shots, and new projects for the white oak floors, bathroom, French doors, garden bed and laundry room. `GalleryPhotosSeeder` adds them; re-running adds only what's missing and never recreates a deleted project.
- Stair project: the "before" was a mid-project photo; the original staircase is now the before.
- The farmhouse table photos live in the headboard project in the seeder too, matching the owner's merge.
- Header logo: five sizes up to 192 px (default 160 px), and the descriptor (or tagline, or nothing) under the logo, chosen in Business info.

## 2026-12-10 (logo options)
- Admin > Business info has a Logo section: header logo with or without the tagline, size (standard, large, extra large), the tagline as readable text beside the header logo, and the footer logo version.
- Header logo is larger by default (large), with the site tagline beside it on wide screens.

## 2026-12-10 (logo)
- New logo (refresh of the original: chisel cutting into the "e", walnut frame, site colours) in the header, footer, admin panel and email header.
- Logo files in `public/images/brand/`: full colour, reversed, black and white, with and without tagline, as SVG and PNG; G mark for icons.
- New favicon set (SVG, ICO, Apple touch icon, 192/512 icons, `site.webmanifest`), default social-share image, logo in structured data.
- `tools/brand/` regenerates everything; see `docs/brand.md`.

## 2026-12-10 (service areas)
- "First priority" and "Selectively" merged into one list of communities.
- Added Hampton, Jonesboro & Lake Spivey, Jackson & Lake Jackson, Decatur & Druid Hills, intown Atlanta, Buckhead and Brookhaven (about 45 minutes from McDonough).
- Service-area FAQ answer updated if it hadn't been edited.

## 2026-12-09 (admin)
- Portfolio photos can be moved to another project, one at a time or several at once (keeps files, captions and roles; a moved cover becomes a detail if the other project already has a cover).

## 2026-12-09 (portfolio)
- Seven more projects from the craftsman examples: commercial millwork, front entry door, deck and stairs, reclaimed farmhouse table, reclaimed headboard and bed, basement finish, hallway flooring.
- `php artisan db:seed --class=MorePortfolioSeeder --force` adds them to a running site without touching existing projects.

## 2026-12-09 (planner, round 3)
- "Cabinet Transformations" is now "Kitchen Transformations" (old page address redirects; title only renamed if it hadn't been edited).
- Kitchen: rough count of cabinets, doors and drawers, plus optional countertop sections (length × depth).
- Fireplace: measures the fireplace itself as well as each side (up to two).
- Built-ins: each one is labelled Wall 1, Wall 2, and so on.
- Measuring step supports several parts per project; diagram letters moved clear of the lines.
- Photo step shows a tip for which photos help most for the chosen project.

## [Unreleased] - M1
### Changed (planner measurements)
- Measuring step now follows the project: rooms ask length × width × ceiling height; builds ask width × height × depth with project-specific wording (e.g. "Countertop to ceiling"). Builds with several parts (built-ins, fireplace sides, office walls, trim rooms) get "Add another"; fireplace capped at two sides. Stored as `measurements.items[]`.
- Admin > Portfolio > Planner sample photos: tick and drag-order the photos shown in the planner's "Any of these feel right?" step (automatic set when none ticked). 4 new tests (59 total).

### Added (planner upgrade)
- Visual project picker: photo cards per service (card photo chosen in admin > Services).
- Guided, illustrated options per service from `config/planner.php`, validated server-side; stored as `leads.answers`.
- Measuring guide with service-specific diagrams, feet + inches inputs and an "I'm not sure" option; stored as `leads.measurements`.
- In-browser photo shrinking (faster phone uploads), finger/mouse markup on photos, per-photo notes; `attachments.note` and `marked_up`.
- "Any of these feel right?" portfolio picks; stored as `leads.liked_asset_ids` (public photos only).
- Six-step flow with progress bar, sticky phone buttons, auto-advance after picking a project type.
- Admin inquiry view and owner email show choices, measurements, photo notes/markup and liked photos. 8 new tests (55 total).

### Added (admin)
- Filament 5 owner panel at /admin with required authenticator-app 2FA, recovery codes, owner-only access, local initials avatars.
- Inquiry inbox: Open/New/On hold/Closed tabs, fit score (service, area, budget, timing, photos), outside-service-area flag from ZIP lists, overdue flag (2 business days), private photo grid, status changes with required reasons, mark replied, score override with reason, private notes, history.
- Portfolio admin: photo upload with automatic WebP sizes and metadata stripping, drag reorder, roles (cover/before/after/detail/in progress), before/after pairs with same-angle slider switch, consent lock on customer projects.
- Content admin: services (with price publish switch), FAQ, service areas with ZIPs, business info settings that override config.
- Dashboard: new inquiries, overdue replies, pipeline count, cron heartbeat and failed-email health.
- `gilbey:create-owner` command. 11 admin tests (45 total).

### Added (public site)
- Laravel 13 project, brand theme (forest, oak, linen, walnut, charcoal), system font stacks.
- Public pages: home, services (+ detail), portfolio (+ filter, detail), process, about, service areas, FAQ (+ FAQPage schema), contact, privacy (draft), terms (draft), sitemap, robots.
- Portfolio seeded with six owner projects; founder kitchen as the lead case study.
- Project planner: four-step progressive form, local text-only draft, private photo upload with metadata stripping, reference numbers, duplicate detection, honeypot, rate limits.
- Customers, contacts, append-only consent history, leads, lead events, attachments, audit events.
- Queued acknowledgement and owner-notification emails; cron-drained database queue with heartbeat.
- 34 automated tests (pages, privacy rules, intake, uploads, duplicates, rate limits, state machine).
