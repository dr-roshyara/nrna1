<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-419 S-6a, I-6 (I-TDD-02 rev 12 §4 INV-CLM-2 … -6, §5 BootstrapSlot and Claim, §6.2; D-196, D-199, D-427 …
 * D-429), CENTRAL database:
 *
 * 1. identity_bootstrap_slots: one row per organisation O, created by the first bootstrap operation. It serialises
 *    every bootstrap operation for O and carries the PERMANENT marker of INV-CLM-2: redeemed_at / redeemed_claim_id,
 *    written once by the bootstrap redemption and never cleared, changed or deleted while O exists (a trigger refuses
 *    UPDATE except null → set, DELETE and TRUNCATE). No code, address, person, document or other data (§5).
 *    redeemed_claim_id is a plain provenance identifier, not a foreign key: claim rows may be cleaned up (§15).
 *    A slot row is created by the FIRST bootstrap operation for O, even one that is then refused (review S6a-4), so a
 *    slot may exist without any bootstrap claim; it carries no data. KNOWN FOLLOW-UP (review S6a-8): I-TDD-02 §5 ends
 *    the marker only with O's closure process (a later release); that process will need its own migration to change
 *    this trigger. Until then no path deletes a slot.
 * 2. identity_claims admits kind 'bootstrap':
 *    - a bootstrap row consumes no Governance authority request (D-196) and carries the founding decision reference
 *      instead; its window is the platform default of exactly 14 days (D-199), never capped; it replaces nothing
 *      (reissue revokes);
 *    - an ordinary row keeps its authority request and has no founding decision reference;
 *    - at most one bootstrap row per O is `issued` (INV-CLM-4), by a partial unique index.
 *
 * FORWARD-ONLY: down() refuses. Dropping identity_bootstrap_slots would erase INV-CLM-2's only durable evidence.
 * PostgreSQL only. RELEASE GATE: development and test only (D-244 (4), D-428 (6)); production migrations stay gated.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE identity_bootstrap_slots (
              organisation_id uuid PRIMARY KEY,
              created_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              redeemed_at timestamptz(6) NULL,
              redeemed_claim_id uuid NULL,
              CHECK ((redeemed_at IS NULL) = (redeemed_claim_id IS NULL))
            )
            SQL);
        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION identity_bootstrap_slot_marker_permanent() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              IF TG_OP = 'UPDATE' AND OLD.redeemed_at IS NULL AND NEW.redeemed_at IS NOT NULL
                 AND NEW.organisation_id = OLD.organisation_id AND NEW.created_at = OLD.created_at THEN
                RETURN NEW;
              END IF;
              RAISE EXCEPTION 'identity_bootstrap_slots: the bootstrap redemption marker is permanent; it is set once and never cleared, changed or deleted (I-TDD-02 INV-CLM-2)';
            END
            $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE TRIGGER identity_bootstrap_slots_marker_permanent
              BEFORE UPDATE OR DELETE ON identity_bootstrap_slots
              FOR EACH ROW EXECUTE FUNCTION identity_bootstrap_slot_marker_permanent()
            SQL);
        DB::statement(<<<'SQL'
            CREATE TRIGGER identity_bootstrap_slots_no_truncate
              BEFORE TRUNCATE ON identity_bootstrap_slots
              FOR EACH STATEMENT EXECUTE FUNCTION identity_bootstrap_slot_marker_permanent()
            SQL);

        DB::statement('ALTER TABLE identity_claims DROP CONSTRAINT identity_claims_kind_check');
        DB::statement("ALTER TABLE identity_claims ADD CONSTRAINT identity_claims_kind_check CHECK (kind IN ('ordinary', 'bootstrap'))");
        DB::statement('ALTER TABLE identity_claims ALTER COLUMN authority_request_id DROP NOT NULL');
        DB::statement("ALTER TABLE identity_claims ADD COLUMN founding_decision_ref text NULL CHECK (founding_decision_ref ~ '^\\S{1,128}$')");
        DB::statement(<<<'SQL'
            ALTER TABLE identity_claims ADD CONSTRAINT identity_claims_kind_basis CHECK (
              (kind = 'ordinary' AND authority_request_id IS NOT NULL AND founding_decision_ref IS NULL)
              OR (kind = 'bootstrap' AND authority_request_id IS NULL AND founding_decision_ref IS NOT NULL
                  AND window_days = 14 AND window_source = 'platform-default' AND NOT window_capped AND replaces_claim_id IS NULL)
            )
            SQL);
        DB::statement("CREATE UNIQUE INDEX identity_claims_one_issued_bootstrap ON identity_claims (organisation_id) WHERE kind = 'bootstrap' AND state = 'issued'");
    }

    /** Forward-only: changes nothing and refuses. See the header for why. */
    public function down(): void
    {
        throw new \RuntimeException(
            'Migration 2026_11_27_640000 is forward-only: rolling it back would erase the permanent bootstrap redemption '
            . 'markers (INV-CLM-2). Nothing was changed.'
        );
    }
};
