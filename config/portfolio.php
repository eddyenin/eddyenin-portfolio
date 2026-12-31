<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
|
| Everything on the site comes from this file. Anything
| left as null or [] stays off the site, including its navigation link.
| Run `php artisan portfolio:check` to list what is still missing.
|
*/

return [

    'name' => 'Edidiong Daniel',
    'brand' => 'Eddyenin', // Shown as the logo
    'role' => 'Software Engineer',
    'tagline' => 'Software Engineer',
    'statement' => 'I build the part you don’t see.',
    'intro' => 'I design, build and maintain software applications, working across APIs, business logic, permissions, payments and third-party integrations. My experience spans products in fintech, pensions, travel, HR and social platforms, from development through deployment and ongoing maintenance.',
    'photo' => 'images/edidiong-daniel.webp', // In the public folder. Portrait shape, 4 by 5.
    'desk_photo' => 'images/keyboard.webp',
    'location' => 'Lagos, Nigeria',
    'availability' => 'Open to remote roles',

    'email' => 'eddyenin6@gmail.com',
    'links' => [
        'GitHub' => 'https://github.com/eddyenin',
        'LinkedIn' => 'https://www.linkedin.com/in/edidiong-daniel/',
        'X' => 'https://x.com/eddy_rexy',
    ],

    // Save your résumé in the public folder under this name. The link appears
    // once the file is there.
    'resume' => 'resume.pdf',

    // 'url' adds a live site button. For a picture, save a screenshot in
    // public/images/projects named after the slug, such as attendance.png.
    'projects' => [
        [
            'slug' => 'relationship-platform',
            'icon' => 'heart',
            'title' => 'Relationship and counselling platform',
            'sector' => 'Social',
            'client' => null,
            'url' => 'https://joinlovenest.com',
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
            'slug' => 'attendance',
            'icon' => 'clock',
            'title' => 'Multi-tenant attendance',
            'sector' => 'HR',
            'client' => null,
            'url' => 'https://clocksurewise.com',
            'summary' => 'Attendance tracking for many organisations from one codebase.',
            'work' => [
                'Tenant management through a central landlord database connection.',
                'Roles and permissions, with media stored on Cloudinary.',
            ],
            'stack' => ['Laravel', 'Multi-tenancy', 'Spatie Permission', 'Cloudinary'],
        ],
        [
            'slug' => 'pension-administration',
            'icon' => 'coins',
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
            'icon' => 'plane',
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
            'icon' => 'people',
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
            'slug' => 'worker-verification',
            'icon' => 'badge',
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

    // Left empty because the résumé covers it. To bring the section back, add jobs like
    // ['company' => '', 'role' => '', 'start' => 'Jan 2025', 'end' => null, 'summary' => '']
    'experience' => [],

    // Empty, so the skills page and its menu link stay hidden. To bring them
    // back, add entries like ['name' => 'Laravel', 'icon' => 'layers', 'text' => '…'].
    'skills' => [],

    'achievements' => [],

];
