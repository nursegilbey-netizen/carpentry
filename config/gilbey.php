<?php

/*
 | Business facts shown on the public site. Anything left null is simply not rendered.
 | Never fill these with unverified claims (licences, insurance, reviews, guarantees).
 | Moves into the admin Settings screen when the owner panel ships.
 */
return [
    'name' => 'Gilbey Carpentry',
    'legal_name' => 'Gilbey Carpentry LLC',
    'descriptor' => 'Custom Cabinetry & Architectural Woodwork',
    'tagline' => 'Designed with purpose. Crafted with character.',

    // Header logo (editable in admin > Business info)
    'header_logo' => 'wordmark',      // wordmark (no tagline) | full (with the logo's tagline)
    'header_logo_size' => '2xl',      // standard | large | xl | 2xl | 3xl
    'header_subtext' => 'descriptor', // text under the header logo: none | descriptor | tagline
    'footer_logo' => 'wordmark',      // wordmark | full
    'home_hero_asset_id' => null,     // portfolio photo behind the home page headline (admin: photo row > Use as home banner)
    'owner_first_name' => env('GILBEY_OWNER_FIRST_NAME', 'Jeremy'),
    'email' => env('GILBEY_PUBLIC_EMAIL'),          // e.g. hello@gilbeycarpentry.com, once the mailbox exists
    'phone' => env('GILBEY_PUBLIC_PHONE'),          // business line only; never a personal cell without approval
    'owner_notify_email' => env('GILBEY_OWNER_NOTIFY_EMAIL'),
    'locality' => 'McDonough',                      // city only: no street address is ever published
    'region' => 'GA',
    'timezone' => 'America/New_York',
    'hours_note' => 'Consultations by appointment, evenings and Saturdays.',
    'response_note' => 'Every inquiry is read personally. Expect a reply within two business days.',
    'insurance_statement' => env('GILBEY_INSURANCE_STATEMENT'), // owner-verified wording only
    'staging_basic_auth' => env('STAGING_BASIC_AUTH'), // "user:password"; ignored in production
    'privacy_wording_version' => '2026-12-v1',
    'upload' => [
        'max_files' => 8,
        'max_kb' => 10240,
        'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
    ],
];
