<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-354 S2-6b-1 (D-246, D-259, D-270 ... D-272) (ORGANISATION migration set; applied only by provisioning, PBDIGIT-345): future Governance exclusions HELD outside the ledger, and the
 * receipts' new outcomes.
 * - `org_membership_held_parts`: insert-only, one row per (organisation, part); Membership's own reading of the part.
 * - receipts: `held` (non-final; exclusion; names the member), `cancelled` (FINAL; exclusion; reason = the cancelling
 *   part); `applied` may name no fact ONLY for an annulment (D-272). `cancelled` joins the one-final-outcome index,
 *   which is the compare-and-swap between a cancelling annulment and the executor.
 * Parity: the same SQL as database/migrations/2026_11_16_410000_hold_future_governance_parts.php, except F-13's target (`organisation_identity`).
 *
 * RELEASE GATE: development and test only; production needs the signed approval of PBDIGIT-359. down(): refuses while
 * any held part or S2-6b outcome exists.
 */

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_membership_held_parts (
              organisation_id uuid NOT NULL,
              part_id text NOT NULL,
              member_id text NOT NULL,
              effective_date date NOT NULL,
              payload jsonb NOT NULL,
              held_at timestamptz(6) NOT NULL DEFAULT now(),
              CONSTRAINT org_membership_held_parts_pkey PRIMARY KEY (organisation_id, part_id),
              CONSTRAINT org_membership_held_parts_organisation_identity_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_membership_held_parts_membership_fk FOREIGN KEY (organisation_id, member_id) REFERENCES org_memberships (organisation_id, id),
              CONSTRAINT org_membership_held_parts_text_check CHECK (btrim(part_id) <> '' AND btrim(member_id) <> '' AND jsonb_typeof(payload) = 'object')
            )
            SQL);
        DB::statement('CREATE INDEX org_membership_held_parts_due ON org_membership_held_parts (organisation_id, effective_date)');
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_membership_held_parts_insert_only() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                RAISE EXCEPTION 'org_membership_held_parts is insert-only (PBDIGIT-354 S2-6b, D-246): a held part ends by its final outcome, never by a change';
            END
            $$;
            CREATE TRIGGER org_membership_held_parts_no_change BEFORE UPDATE OR DELETE ON org_membership_held_parts
                FOR EACH ROW EXECUTE FUNCTION org_membership_held_parts_insert_only();
            CREATE TRIGGER org_membership_held_parts_no_truncate BEFORE TRUNCATE ON org_membership_held_parts
                FOR EACH STATEMENT EXECUTE FUNCTION org_membership_held_parts_insert_only();
            SQL);
        DB::statement('ALTER TABLE org_membership_push_receipts DROP CONSTRAINT org_membership_push_receipts_status_check');
        DB::statement(<<<'SQL'
            ALTER TABLE org_membership_push_receipts ADD CONSTRAINT org_membership_push_receipts_status_check CHECK (
              (status = 'applied' AND reason IS NULL AND membership_id IS NOT NULL AND jsonb_typeof(fact_ids) = 'array'
                AND (jsonb_array_length(fact_ids) > 0 OR kind = 'annulment'))
              OR (status = 'inapplicable' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'conflicting-duplicate' AND reason IS NULL AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'held' AND kind = 'exclusion' AND reason IS NULL AND membership_id IS NOT NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'cancelled' AND kind = 'exclusion' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NOT NULL AND fact_ids = '[]'::jsonb))
            SQL);
        DB::statement('DROP INDEX org_membership_push_receipts_one_final');
        DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX org_membership_push_receipts_one_final ON org_membership_push_receipts (organisation_id, part_id)
              WHERE status IN ('applied', 'cancelled') OR (status = 'inapplicable' AND reason <> 'target-not-yet-applied')
            SQL);
    }

    public function down(): void
    {
        if (DB::selectOne("SELECT EXISTS (SELECT 1 FROM org_membership_held_parts) OR EXISTS (SELECT 1 FROM org_membership_push_receipts
                WHERE status IN ('held', 'cancelled') OR (status = 'applied' AND jsonb_array_length(fact_ids) = 0)) AS e")->e) {
            throw new \RuntimeException('Held parts or S2-6b outcomes exist; refusing to roll back.');
        }
        DB::statement('DROP INDEX org_membership_push_receipts_one_final');
        DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX org_membership_push_receipts_one_final ON org_membership_push_receipts (organisation_id, part_id)
              WHERE status = 'applied' OR (status = 'inapplicable' AND reason <> 'target-not-yet-applied')
            SQL);
        DB::statement('ALTER TABLE org_membership_push_receipts DROP CONSTRAINT org_membership_push_receipts_status_check');
        DB::statement(<<<'SQL'
            ALTER TABLE org_membership_push_receipts ADD CONSTRAINT org_membership_push_receipts_status_check CHECK (
              (status = 'applied' AND reason IS NULL AND membership_id IS NOT NULL AND jsonb_typeof(fact_ids) = 'array' AND jsonb_array_length(fact_ids) > 0)
              OR (status = 'inapplicable' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'conflicting-duplicate' AND reason IS NULL AND membership_id IS NULL AND fact_ids = '[]'::jsonb))
            SQL);
        DB::statement('DROP TABLE org_membership_held_parts');
        DB::statement('DROP FUNCTION IF EXISTS org_membership_held_parts_insert_only()');
    }
};
