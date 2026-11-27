<?php

declare(strict_types=1);

/*
 * PBDIGIT-419 S-6c-1: Platform settings for founding step 6 (D-427, D-428, D-429 DD-5 (2), D-433 Q-8).
 *
 * synthetic_pilots: the organisation ids (comma-separated UUIDs) for which founding step 6 may run. Empty by default.
 *   Honoured ONLY in the `local` and `testing` environments; anywhere else no organisation is a synthetic pilot.
 *
 * registrar_code_delivery.development_file: where the founding registrar's one-time code is written in development and
 *   test, because `.test` addresses cannot receive mail (D-428 (8)). Off by default. When off — and in every
 *   environment but `local` / `testing`, where the adapter cannot even be built — the code is NOT delivered: the default
 *   delivery refuses. The file is owner-only (0600) in an owner-only directory (0700); never in the shared log.
 */
return [
    'synthetic_pilots' => array_values(array_filter(array_map('trim', explode(',', (string) env('PLATFORM_SYNTHETIC_PILOTS', ''))))),

    'registrar_code_delivery' => [
        'development_file' => [
            'enabled' => (bool) env('PLATFORM_DEV_REGISTRAR_CODE_DELIVERY', false),
            // under /storage/app/private/, which .gitignore excludes (storage/app itself is NOT ignored in this repository)
            'directory' => env('PLATFORM_DEV_REGISTRAR_CODE_DIRECTORY', dirname(__DIR__) . '/storage/app/private/dev-registrar-codes'),
        ],
    ],
];
