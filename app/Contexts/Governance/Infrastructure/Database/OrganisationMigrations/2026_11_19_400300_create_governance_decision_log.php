<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PBDIGIT-389 S3-1c step 4; D-216 (1), GD-11, GD-12; D-335): the per-organisation
 * DecisionLog. One head row per organisation (created by the first commit or close) holds the order (last_seq), the
 * last recording time and `closed_through`; every successful commit appends exactly one entry, in its own
 * transaction, after taking the head FOR UPDATE (one lock order for every commit: head first). Entries are never
 * changed or deleted. Not the Governance Profile decision history discussed in PBDIGIT-395.
 * Development and test only (D-288). Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE gov_decision_log_heads (
              organisation_id uuid NOT NULL PRIMARY KEY REFERENCES organisation_identity (id),
              last_seq bigint NOT NULL DEFAULT 0 CHECK (last_seq >= 0),
              last_recorded_at timestamptz(6) NULL,
              closed_through timestamptz(6) NULL
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_decision_log (
              organisation_id uuid NOT NULL,
              seq bigint NOT NULL CHECK (seq >= 1),
              idempotency_key text NOT NULL,
              recorded_at timestamptz(6) NOT NULL,
              PRIMARY KEY (organisation_id, seq),
              UNIQUE (organisation_id, idempotency_key),
              FOREIGN KEY (organisation_id) REFERENCES gov_decision_log_heads (organisation_id),
              FOREIGN KEY (organisation_id, idempotency_key) REFERENCES gov_recordings (organisation_id, idempotency_key)
            )
            SQL);
        DB::statement('CREATE TRIGGER gov_decision_log_recorded_once BEFORE UPDATE OR DELETE ON gov_decision_log FOR EACH ROW EXECUTE FUNCTION gov_recorded_once()');
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only (S3-1c, D-335).');
    }
};
