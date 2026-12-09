# Decision log

| Date | Decision | Why |
| --- | --- | --- |
| 2026-12-07 | Laravel 13 instead of 12 | Laravel 12 security fixes end Feb 2027; Hostinger PHP 8.3.37 meets Laravel 13's floor. |
| 2026-12-08 | Blade pages + small vanilla JS instead of React islands | The planner, slider and menu need ~120 lines of JS; React adds a build dependency and maintenance with no user benefit at this size. Revisit for the M4 customer portal. |
| 2026-12-08 | No web-font CDN; system serif/sans stacks | Speed and privacy (no third-party requests). Can self-host a licensed serif later. |
| 2026-12-08 | Before/after slider only for same-angle pairs (`aligned`) | Kitchen before/after shots were taken from different angles; a slider over mismatched frames misleads. Side-by-side until a matched pair exists. |
| 2026-12-08 | Email required, phone optional | Email carries the acknowledgement and reference number. |
| 2026-12-08 | Owner notification email omits contact details | Keeps personal data out of inboxes; details live in the admin. |
