# Changelog

## [Unreleased] - M1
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
