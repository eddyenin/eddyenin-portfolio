<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
|
| Everything on the site except journal posts comes from this file. Anything
| left as null or [] stays off the site, including its navigation link.
| Run `php artisan portfolio:check` to list what is still missing.
|
*/

return [

    'name' => 'Eddy',
    'role' => 'Backend developer',
    'headline' => ['Eddy builds', 'the part you', 'don’t see'],
    'intro' => 'I’m a backend developer working in Laravel and PHP. I design the APIs, permissions, payments and integrations behind products in pensions, travel, HR and social platforms, and I look after them once they’re live.',
    'location' => null,       // e.g. 'Lagos, Nigeria'
    'availability' => null,   // e.g. 'Open to remote roles'

    'email' => null,          // e.g. 'you@example.com'
    'links' => [
        'GitHub' => null,     // e.g. 'https://github.com/username'
        'LinkedIn' => null,
        'X' => null,
    ],

    // Client names are left out on purpose. Add one with 'client' => '...'
    // once you know you may name them publicly.
    'projects' => [
        [
            'slug' => 'relationship-platform',
            'title' => 'Relationship and counselling platform',
            'sector' => 'Social',
            'client' => null,
            'url' => null,
            'summary' => 'One API for dating, counselling and marriage readiness, serving web, mobile and admin apps.',
            'work' => [
                'Counsellor onboarding with one-off and recurring schedules, and payouts through Paystack transfers.',
                'The full subscription lifecycle: start, verify, upgrade, downgrade and cancel, with features gated by plan.',
                'A discovery service that detects mutual matches.',
                'A readiness assessment that scores each section and derives a persona from the result.',
                'Webinars through Zoom, behind an interface that lets the video provider be swapped.',
            ],
            'stack' => ['Laravel', 'Sanctum', 'Paystack', 'QoreID', 'Zoom', 'Termii'],
        ],
        [
            'slug' => 'pension-administration',
            'title' => 'Pension administration',
            'sector' => 'Pensions',
            'client' => null,
            'url' => null,
            'summary' => 'An admin portal for pension staff and the backend for account holders’ mobile app.',
            'work' => [
                'Separate staff and customer accounts, with role-based permissions on their own guard.',
                'Fund prices and contributions read from the administrator’s external API.',
                'Benefit applications and supporting documents, with configurable approval workflows.',
                'Audit logs for staff actions, and push notifications to the mobile app.',
            ],
            'stack' => ['Laravel', 'Spatie Permission', 'Firebase Cloud Messaging', 'Cloudinary'],
        ],
        [
            'slug' => 'corporate-travel',
            'title' => 'Corporate travel booking',
            'sector' => 'Travel',
            'client' => null,
            'url' => null,
            'summary' => 'Flight booking for companies that pay from a shared wallet, with staff appraisals alongside.',
            'work' => [
                'Company wallets with thresholds, extended credit limits and low-balance alerts to the right admins.',
                'Booking imports from Excel that create employee records as they go.',
                'A performance module where HR opens appraisal cycles, and employees submit objectives to their line manager for approval.',
            ],
            'stack' => ['Laravel', 'Excel imports', 'Role-based notifications'],
        ],
        [
            'slug' => 'membership-community',
            'title' => 'Membership community',
            'sector' => 'Community',
            'client' => null,
            'url' => null,
            'summary' => 'Dues, donations, elections and events for a members’ association.',
            'work' => [
                'Modules for donations, dues, elections, events, messaging and support tickets.',
                'Encrypted tokens so approvers can act straight from an email without signing in.',
                'Financial statistics across dues and donations.',
            ],
            'stack' => ['Laravel', 'Service and repository layers'],
        ],
        [
            'slug' => 'attendance',
            'title' => 'Multi-tenant attendance',
            'sector' => 'HR',
            'client' => null,
            'url' => null,
            'summary' => 'Attendance tracking for many organisations from one codebase.',
            'work' => [
                'Tenant management through a central landlord database connection.',
                'Roles and permissions, with media stored on Cloudinary.',
            ],
            'stack' => ['Laravel', 'Multi-tenancy', 'Spatie Permission', 'Cloudinary'],
        ],
        [
            'slug' => 'worker-verification',
            'title' => 'Worker verification API',
            'sector' => 'Identity',
            'client' => null,
            'url' => null,
            'summary' => 'Identity and reference checks for workers.',
            'work' => [
                'Worker identity verification and stakeholder reference management.',
                'Sign-in flows based on one-time passcodes.',
            ],
            'stack' => ['Laravel', 'OTP authentication'],
        ],
    ],

    'experience' => [
        [
            'company' => 'SBSC (Software Business Solutions Consulting)',
            'role' => 'Backend developer',
            'start' => null,  // e.g. '2023'
            'end' => null,    // leave null for a current job
            'summary' => 'I work across several client projects at once, starting some platforms from scratch and extending others that are already running.',
        ],
    ],

    'skills' => [
        'Core' => ['PHP', 'Laravel', 'REST APIs', 'Sanctum'],
        'Architecture' => ['Service and repository layers', 'Multi-tenancy', 'Role-based access', 'Audit logging'],
        'Payments and identity' => ['Paystack', 'QoreID', 'AWS Rekognition', 'OTP flows'],
        'Messaging and media' => ['Pusher', 'Firebase Cloud Messaging', 'Termii', 'Twilio', 'Zoom', 'Cloudinary'],
        'Learning now' => ['Python'],
    ],

    // e.g. ['title' => 'Certificate name', 'issuer' => 'Issuer', 'year' => '2026', 'url' => null]
    'achievements' => [],

];
