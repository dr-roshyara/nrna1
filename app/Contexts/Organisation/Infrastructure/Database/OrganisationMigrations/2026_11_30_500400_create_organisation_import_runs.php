<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (S-5 Step 3.3, PBDIGIT-433; D-460 (a): a NEW migration, the accepted 3.2 migration is
 * unchanged — a disclosed deviation from plan Rev 2.1 §10's one-file list): the run history of a submitted package
 * (plan §6.2 "Run states"), in the organisation's OWN database. History, not the guard (the guard is the session lock).
 *
 * - org_import_runs: one row per run of a stored package (FK to org_import_packages, so only for this organisation's own
 *   packages). Opened as `running` or `refused` (D-460 (b): an attempt without the lock writes nothing). The importer
 *   and the cited part are added in Step 4 (D-460 (c)).
 * - At most ONE `running` run per package (partial unique index).
 * - Only `running` moves, and only to completed / completed-with-waiting / failed / interrupted; a run's identity never
 *   changes; never deleted or truncated.
 * - `refused` and `failed` carry a reason, no other state does; `ended_at` is set exactly when the run is no longer
 *   `running`.
 * - Development and test only: production is locked (D-288). NOT in the approval manifest. Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_import_runs (
              organisation_id uuid NOT NULL,
              run_id uuid NOT NULL DEFAULT gen_random_uuid(),
              package text NOT NULL,
              state text NOT NULL,
              reason text NULL,
              started_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              ended_at timestamptz(6) NULL,
              CONSTRAINT org_import_runs_pk PRIMARY KEY (organisation_id, run_id),
              CONSTRAINT org_import_runs_package_fk FOREIGN KEY (organisation_id, package) REFERENCES org_import_packages (organisation_id, package),
              CONSTRAINT org_import_runs_state CHECK (state IN ('refused', 'running', 'completed', 'completed-with-waiting', 'failed', 'interrupted')),
              CONSTRAINT org_import_runs_reason CHECK ((state IN ('refused', 'failed')) = (reason IS NOT NULL)
                AND (reason IS NULL OR reason ~ '^[a-z][a-z0-9-]{0,63}$')),
              CONSTRAINT org_import_runs_ended CHECK ((state = 'running') = (ended_at IS NULL))
            )
            SQL);
        DB::statement("CREATE UNIQUE INDEX org_import_runs_one_running ON org_import_runs (organisation_id, package) WHERE state = 'running'");

        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_run_rules() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              IF TG_OP = 'INSERT' THEN
                IF NEW.state NOT IN ('running', 'refused') THEN
                  RAISE EXCEPTION 'org_import_runs: a run opens only as running or refused (not %)', NEW.state;
                END IF;
                RETURN NEW;
              END IF;
              IF TG_OP = 'UPDATE' THEN
                IF NEW.organisation_id <> OLD.organisation_id OR NEW.run_id <> OLD.run_id OR NEW.package <> OLD.package
                   OR NEW.started_at <> OLD.started_at THEN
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
        DB::statement('CREATE TRIGGER org_import_runs_rules BEFORE INSERT OR UPDATE OR DELETE ON org_import_runs FOR EACH ROW EXECUTE FUNCTION org_import_run_rules()');
        DB::statement('CREATE TRIGGER org_import_runs_no_truncate BEFORE TRUNCATE ON org_import_runs FOR EACH STATEMENT EXECUTE FUNCTION org_import_run_rules()');
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation import-run migration is forward-only: run history is never dropped (S-5).');
    }
};
