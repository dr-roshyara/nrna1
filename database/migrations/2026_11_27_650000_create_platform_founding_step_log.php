<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.3, R8-02; D-166; D-433), CENTRAL database: provisioning's own step log of founding
 * step 6's bootstrap operations. Each operation id is recorded — and committed — BEFORE Identity is called, so a retry
 * reuses it and a deliberate reissue starts a new one (seq + 1). The current operation is the latest.
 *
 * Identifiers and times ONLY: no address, no code, no document (D-166). organisation_id is the registry id (not a
 * foreign key, like platform_technical_operations). Append-only: an operation is never deleted or truncated, and its
 * delivery mark is set once and never cleared or changed (a trigger refuses anything else).
 *
 * CENTRAL migration. Development and test only: production is locked (D-288); forward-only, down() refuses.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE platform_founding_step_log (
              organisation_id uuid NOT NULL,
              seq integer NOT NULL CHECK (seq >= 1),
              op_id uuid NOT NULL UNIQUE,
              kind text NOT NULL CHECK (kind = 'bootstrap-claim'),
              started_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              delivered_at timestamptz(6) NULL,
              PRIMARY KEY (organisation_id, seq)
            )
            SQL);
        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION platform_founding_step_log_append_only() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              IF TG_OP = 'UPDATE' AND OLD.delivered_at IS NULL AND NEW.delivered_at IS NOT NULL
                 AND NEW.organisation_id = OLD.organisation_id AND NEW.seq = OLD.seq AND NEW.op_id = OLD.op_id
                 AND NEW.kind = OLD.kind AND NEW.started_at = OLD.started_at THEN
                RETURN NEW;
              END IF;
              RAISE EXCEPTION 'platform_founding_step_log: a founding step is recorded once; only its delivery is marked, once (I-TDD-02 §9.3)';
            END
            $$
            SQL);
        DB::statement('CREATE TRIGGER platform_founding_step_log_append_only BEFORE UPDATE OR DELETE ON platform_founding_step_log FOR EACH ROW EXECUTE FUNCTION platform_founding_step_log_append_only()');
        DB::statement('CREATE TRIGGER platform_founding_step_log_no_truncate BEFORE TRUNCATE ON platform_founding_step_log FOR EACH STATEMENT EXECUTE FUNCTION platform_founding_step_log_append_only()');
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only: the founding step log is never dropped (PBDIGIT-419 S-6c-1).');
    }
};
