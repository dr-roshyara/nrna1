<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * CENTRAL migration (PBDIGIT-369, D-264): an index for "which claims have this unit as their slot SUBJECT", used by
 * GeographyReadModel::publicationsConcerning (and by the existing subjectSlots). The subject sits inside the
 * length-prefixed `slot_key` (`…|subject=36:<uuid>|…`), so the query is a LIKE with a leading wildcard. A trigram GIN
 * index serves that without scanning every claim. Exactness stays in PHP (SlotKey::subject()), so the index only
 * narrows the candidates; it changes no answer.
 *
 * Needs the PostgreSQL extension pg_trgm (a TRUSTED extension: the database owner may create it, PostgreSQL 13+).
 * Nothing is written to any refgeo table; the append-only guards are untouched.
 *
 * RELEASE GATE: development and test only. Production needs the signed approval of PBDIGIT-359 (D-251 … D-256).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
        DB::statement('CREATE INDEX IF NOT EXISTS refgeo_claims_slot_key_trgm ON refgeo_claims USING gin (slot_key gin_trgm_ops)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::statement('DROP INDEX IF EXISTS refgeo_claims_slot_key_trgm');   // the extension stays: other schemas may use it
    }
};
