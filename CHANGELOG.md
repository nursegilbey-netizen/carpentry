# Changelog

## [Unreleased] - M1
### Added
- Laravel 13 project, brand theme (forest, oak, linen, walnut, charcoal), system font stacks.
- Public pages: home, services (+ detail), portfolio (+ filter, detail), process, about, service areas, FAQ (+ FAQPage schema), contact, privacy (draft), terms (draft), sitemap, robots.
- Portfolio seeded with six owner projects; founder kitchen as the lead case study.
- Project planner: four-step progressive form, local text-only draft, private photo upload with metadata stripping, reference numbers, duplicate detection, honeypot, rate limits.
- Customers, contacts, append-only consent history, leads, lead events, attachments, audit events.
- Queued acknowledgement and owner-notification emails; cron-drained database queue with heartbeat.
- 34 automated tests (pages, privacy rules, intake, uploads, duplicates, rate limits, state machine).
