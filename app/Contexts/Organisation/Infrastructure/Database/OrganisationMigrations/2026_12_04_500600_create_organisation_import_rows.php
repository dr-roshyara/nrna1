<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (S-5 Step 5, slice 5.1, PBDIGIT-433; plan Rev 1.4.1 §D; D-491): the write-ahead intents and
 * the row results of a package's execution, in the organisation's OWN database. A NEW migration; 500300–500500 unchanged.
 *
 * - org_import_row_intents: one row per frozen intent (the full S-4 command of plan §C.3, carried byte for byte), the run
 *   that froze it, `frozen_at` and `released_at` (null while kept). At most ONE kept intent per row (partial unique
 *   index), so freezing is first-writer-wins. Every column is immutable; only `released_at` goes once from null to a
 *   value (an S-4 refusal). Never deleted or truncated.
 * - org_import_row_results: append-only. The latest result of a row is its highest `seq`; a result may cite only an
 *   intent of the SAME organisation, package and row. Never changed, deleted or truncated.
 * - Both belong to a stored package row and an existing run of this organisation (composite foreign keys).
 * - Disclosed reading of §D (slice 5.1 evidence): the `^sha256:` CHECK applies to the two CITATION fingerprints; the
 *   recorder fingerprint is S-4's own command fingerprint (`<label>:<64 hex>`, e.g. `record-attested:…`) and has a CHECK
 *   of that form.
 * - Development and test only: production is locked (D-288). NOT in the approval manifest. Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_import_row_intents (
              organisation_id uuid NOT NULL,
              intent_id uuid NOT NULL DEFAULT gen_random_uuid(),
              package text NOT NULL,
              row_id text NOT NULL,
              run_id uuid NOT NULL,
              person_ref text NOT NULL,
              member_id_if_new text NOT NULL,
              fact_id text NOT NULL,
              effective_at date NOT NULL,
              initial_term_until date NULL,
              recording_date date NOT NULL,
              initial_term_unlimited boolean NOT NULL,
              resolution_ref text NOT NULL,
              part_ref text NOT NULL,
              cited_package text NOT NULL,
              package_fingerprint text NOT NULL,
              snapshot text NOT NULL,
              snapshot_fingerprint text NOT NULL,
              reference_date date NOT NULL,
              importer text NOT NULL,
              idempotency_key text NOT NULL,
              recorder_fingerprint text NOT NULL,
              frozen_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              released_at timestamptz(6) NULL,
              CONSTRAINT org_import_row_intents_pk PRIMARY KEY (organisation_id, intent_id),
              CONSTRAINT org_import_row_intents_row_intent_unique UNIQUE (organisation_id, package, row_id, intent_id),
              CONSTRAINT org_import_row_intents_row_fk FOREIGN KEY (organisation_id, package, row_id) REFERENCES org_import_package_rows (organisation_id, package, row_id),
              CONSTRAINT org_import_row_intents_run_fk FOREIGN KEY (organisation_id, run_id) REFERENCES org_import_runs (organisation_id, run_id),
              CONSTRAINT org_import_row_intents_fingerprints CHECK (package_fingerprint ~ '^sha256:[0-9a-f]{64}$'
                AND snapshot_fingerprint ~ '^sha256:[0-9a-f]{64}$'),
              CONSTRAINT org_import_row_intents_recorder_fingerprint CHECK (recorder_fingerprint ~ '^[a-z][a-z-]*:[0-9a-f]{64}$'),
              CONSTRAINT org_import_row_intents_term_unlimited CHECK (initial_term_unlimited = false),
              CONSTRAINT org_import_row_intents_released_after_frozen CHECK (released_at IS NULL OR released_at >= frozen_at)
            )
            SQL);
        DB::statement('CREATE UNIQUE INDEX org_import_row_intents_one_kept ON org_import_row_intents (organisation_id, package, row_id) WHERE released_at IS NULL');

        DB::statement(<<<'SQL'
            CREATE TABLE org_import_row_results (
              organisation_id uuid NOT NULL,
              package text NOT NULL,
              row_id text NOT NULL,
              seq integer NOT NULL,
              run_id uuid NOT NULL,
              kind text NOT NULL,
              result text NOT NULL,
              reason text NULL,
              entry text NULL,
              intent_id uuid NULL,
              recorded_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              CONSTRAINT org_import_row_results_pk PRIMARY KEY (organisation_id, package, row_id, seq),
              CONSTRAINT org_import_row_results_row_fk FOREIGN KEY (organisation_id, package, row_id) REFERENCES org_import_package_rows (organisation_id, package, row_id),
              CONSTRAINT org_import_row_results_run_fk FOREIGN KEY (organisation_id, run_id) REFERENCES org_import_runs (organisation_id, run_id),
              CONSTRAINT org_import_row_results_intent_fk FOREIGN KEY (organisation_id, package, row_id, intent_id)
                REFERENCES org_import_row_intents (organisation_id, package, row_id, intent_id),
              CONSTRAINT org_import_row_results_seq CHECK (seq >= 1),
              CONSTRAINT org_import_row_results_kind_result CHECK (
                (kind = 'final' AND result IN ('recorded', 'already-recorded', 'held', 'refused-authority-basis-not-established',
                  'refused-authority-competence-undetermined', 'changed-since-attestation'))
                OR (kind = 'waiting' AND result IN ('person-store-unavailable', 'reference-pending', 'person-concurrent-change',
                  'authority-date', 'authority-boundary', 'membership-concurrent-modification', 'membership-record-time-unavailable',
                  'membership-unavailable'))),
              CONSTRAINT org_import_row_results_reason CHECK (reason IS NULL OR reason ~ '^[a-z][a-z0-9_-]{0,63}$')
            )
            SQL);

        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_row_intent_rules() RETURNS trigger LANGUAGE plpgsql AS $$
            DECLARE
              kept org_import_row_intents;
            BEGIN
              IF TG_OP = 'UPDATE' THEN
                -- every column but released_at must be unchanged: a composite comparison (two NULL fields compare equal);
                -- worded without the distinct-predicate keyword, which OrganisationMigrationSetTest would read as a table
                kept := NEW;
                kept.released_at := OLD.released_at;
                IF OLD.released_at IS NOT NULL OR NEW.released_at IS NULL OR kept <> OLD THEN
                  RAISE EXCEPTION 'org_import_row_intents: an intent is never changed, only released once';
                END IF;
                RETURN NEW;
              END IF;
              RAISE EXCEPTION 'org_import_row_intents: an intent is never removed (%)', TG_OP;
            END $$
            SQL);
        DB::statement('CREATE TRIGGER org_import_row_intents_rules BEFORE UPDATE OR DELETE ON org_import_row_intents FOR EACH ROW EXECUTE FUNCTION org_import_row_intent_rules()');
        DB::statement('CREATE TRIGGER org_import_row_intents_no_truncate BEFORE TRUNCATE ON org_import_row_intents FOR EACH STATEMENT EXECUTE FUNCTION org_import_row_intent_rules()');

        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_row_result_rules() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION 'org_import_row_results: a row result is never changed or removed (%)', TG_OP;
            END $$
            SQL);
        DB::statement('CREATE TRIGGER org_import_row_results_rules BEFORE UPDATE OR DELETE ON org_import_row_results FOR EACH ROW EXECUTE FUNCTION org_import_row_result_rules()');
        DB::statement('CREATE TRIGGER org_import_row_results_no_truncate BEFORE TRUNCATE ON org_import_row_results FOR EACH STATEMENT EXECUTE FUNCTION org_import_row_result_rules()');
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation import-rows migration is forward-only: import history is never dropped (S-5).');
    }
};
