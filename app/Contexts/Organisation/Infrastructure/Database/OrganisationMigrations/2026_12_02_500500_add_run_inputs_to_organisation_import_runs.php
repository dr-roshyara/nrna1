<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (S-5 Step 4, slice 4.3, PBDIGIT-433; plan Rev 2.3 §D; D-460 (c), D-473 G2a, D-479): the
 * importer and the cited part on every run. A NEW migration (500400 is unchanged); disclosed in plan §H (G7).
 *
 * - Three nullable columns. NULL only for runs opened before this migration (legacy rows): a NEW run names all three
 *   (the trigger's INSERT rule), and the never-NULL CHECK `org_import_runs_inputs` admits exactly two shapes: all three
 *   NULL, or all three present, each with a character outside the six ASCII whitespace characters. The CHECK never
 *   evaluates to NULL: a NULL column makes its own `IS NOT NULL` term FALSE (S4R-1).
 * - The class `[^ \t\n\v\f\r]` is written in a STANDARD-CONFORMING string inside a PHP nowdoc: PostgreSQL's regex
 *   engine reads `\v` as the vertical tab. NEVER an E-string (there `\v` would become the letter v) and never a PHP
 *   heredoc or double-quoted string (R21-1). PHP's twin: `RunInputs::isRunInputValue`.
 * - `org_import_run_rules()` is replaced: INSERT checks the state FIRST (so the Step 3 message holds), then requires
 *   the three inputs; UPDATE adds the three inputs to the identity rule with an EXACT comparison
 *   `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x` (no coalesce: NULL never becomes '' or a value, a value
 *   never NULL; NULL → NULL passes, so stale legacy runs are still interrupted). Every other rule is unchanged.
 * - Messages and SQL comments avoid wording the migration guard reads as a table reference (R21-6).
 * - Development and test only (D-288). Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE org_import_runs
              ADD COLUMN importer text NULL,
              ADD COLUMN resolution_ref text NULL,
              ADD COLUMN part_ref text NULL,
              ADD CONSTRAINT org_import_runs_inputs CHECK (
                (importer IS NULL AND resolution_ref IS NULL AND part_ref IS NULL)
                OR (importer IS NOT NULL AND resolution_ref IS NOT NULL AND part_ref IS NOT NULL
                    AND importer ~ '[^ \t\n\v\f\r]' AND resolution_ref ~ '[^ \t\n\v\f\r]' AND part_ref ~ '[^ \t\n\v\f\r]'))
            SQL);

        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_run_rules() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              IF TG_OP = 'INSERT' THEN
                IF NEW.state NOT IN ('running', 'refused') THEN
                  RAISE EXCEPTION 'org_import_runs: a run opens only as running or refused (not %)', NEW.state;
                END IF;
                IF NEW.importer IS NULL OR NEW.resolution_ref IS NULL OR NEW.part_ref IS NULL THEN
                  RAISE EXCEPTION 'org_import_runs: a new run names its importer and cited part';
                END IF;
                RETURN NEW;
              END IF;
              IF TG_OP = 'UPDATE' THEN
                IF NEW.organisation_id <> OLD.organisation_id OR NEW.run_id <> OLD.run_id OR NEW.package <> OLD.package
                   OR NEW.started_at <> OLD.started_at
                   OR (NEW.importer IS NULL) <> (OLD.importer IS NULL) OR NEW.importer <> OLD.importer
                   OR (NEW.resolution_ref IS NULL) <> (OLD.resolution_ref IS NULL) OR NEW.resolution_ref <> OLD.resolution_ref
                   OR (NEW.part_ref IS NULL) <> (OLD.part_ref IS NULL) OR NEW.part_ref <> OLD.part_ref THEN
                  RAISE EXCEPTION 'org_import_runs: a run''s identity never changes';
                END IF;
                IF OLD.state <> 'running' OR NEW.state NOT IN ('completed', 'completed-with-waiting', 'failed', 'interrupted') THEN
                  -- (wording avoids "from <word>": OrganisationMigrationSetTest reads it as a table reference)
                  RAISE EXCEPTION 'org_import_runs: a run leaves only the running state, for completed, completed-with-waiting, failed or interrupted (% to %)', OLD.state, NEW.state;
                END IF;
                RETURN NEW;
              END IF;
              RAISE EXCEPTION 'org_import_runs: an import run is never removed (%)', TG_OP;
            END $$
            SQL);
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation import-run inputs migration is forward-only: run history is never dropped (S-5).');
    }
};
