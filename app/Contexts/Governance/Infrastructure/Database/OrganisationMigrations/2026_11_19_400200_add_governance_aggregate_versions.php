<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PBDIGIT-389 S3-1c step 3, F-1; D-335): a version per committee and per office, for the
 * store's compare-and-set (a write based on an outdated load is refused, never a lost update). Exclusive-office
 * uniqueness rides on the office's version: every appointment changes the office. Development and test only (D-288).
 * Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE gov_organs ADD COLUMN version integer NOT NULL DEFAULT 1 CHECK (version >= 1)');
        DB::statement('ALTER TABLE gov_positions ADD COLUMN version integer NOT NULL DEFAULT 1 CHECK (version >= 1)');
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only (S3-1c, D-335).');
    }
};
