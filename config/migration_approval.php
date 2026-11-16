<?php

/*
 * PBDIGIT-359: the migration-approval control (D-251 … D-256; design
 * docs/publicdigit/architecture/reviews/2026-11-16-platform-migration-approval-control-design.md).
 *
 * The manifest and its signature live in the repository; the PUBLIC verification key is deployed with the
 * environment and never committed. The PRIVATE signing key exists only with the Human Arb Chief (D-251, D-252).
 * With no valid public key, every migration on a protected database is refused (fail closed).
 */
return [
    'manifest' => base_path('database/migration-approvals/manifest.json'),
    'signature' => base_path('database/migration-approvals/manifest.json.sig'),
    'public_key' => env('MIGRATION_APPROVAL_PUBLIC_KEY'),
];
