<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-354 S2-6c-1 (D-177 C-3, M-8; D-273; contract §8) (ORGANISATION migration set; applied only by provisioning, PBDIGIT-345): grouped renewals.
 * - `org_membership_push_groups`: the M-8 group marker, unique on (organisation, resolution, group), insert-only;
 *   inserted inside the group's transaction BEFORE any append.
 * - `org_membership_push_receipt_facts`: the (record, fact) pairs of a MULTI-record `applied` outcome, foreign-keyed to
 *   the records, insert-only, written in the same transaction as the facts.
 * - receipts: `applied` with `membership_id` NULL is allowed only for kind renewal or annulment, with more than one fact.
 * Parity: the same SQL as database/migrations/2026_11_17_420000_add_grouped_renewal_receipts.php, except F-13's target (`organisation_identity`).
 *
 * RELEASE GATE: development and test only; production needs the signed approval of PBDIGIT-359. down(): refuses while
 * any marker or multi-record outcome exists.
 */

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_membership_push_groups (
              organisation_id uuid NOT NULL,
              resolution_id text NOT NULL,
              group_id text NOT NULL,
              part_id text NOT NULL,
              recorded_at timestamptz(6) NOT NULL DEFAULT now(),
              CONSTRAINT org_membership_push_groups_pkey PRIMARY KEY (organisation_id, resolution_id, group_id),
              CONSTRAINT org_membership_push_groups_organisation_identity_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_membership_push_groups_text_check CHECK (btrim(resolution_id) <> '' AND btrim(group_id) <> '' AND btrim(part_id) <> '')
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE org_membership_push_receipt_facts (
              organisation_id uuid NOT NULL,
              part_id text NOT NULL,
              ordinal integer NOT NULL,
              membership_id text NOT NULL,
              fact_id text NOT NULL,
              CONSTRAINT org_membership_push_receipt_facts_pkey PRIMARY KEY (organisation_id, part_id, ordinal),
              CONSTRAINT org_membership_push_receipt_facts_organisation_identity_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_membership_push_receipt_facts_membership_fk FOREIGN KEY (organisation_id, membership_id) REFERENCES org_memberships (organisation_id, id),
              CONSTRAINT org_membership_push_receipt_facts_text_check CHECK (ordinal >= 1 AND btrim(part_id) <> '' AND btrim(fact_id) <> '')
            )
            SQL);
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_membership_push_groups_insert_only() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                RAISE EXCEPTION '% is insert-only (PBDIGIT-354 S2-6c, D-177 M-8)', TG_TABLE_NAME;
            END
            $$;
            CREATE TRIGGER org_membership_push_groups_no_change BEFORE UPDATE OR DELETE ON org_membership_push_groups
                FOR EACH ROW EXECUTE FUNCTION org_membership_push_groups_insert_only();
            CREATE TRIGGER org_membership_push_groups_no_truncate BEFORE TRUNCATE ON org_membership_push_groups
                FOR EACH STATEMENT EXECUTE FUNCTION org_membership_push_groups_insert_only();
            CREATE TRIGGER org_membership_push_receipt_facts_no_change BEFORE UPDATE OR DELETE ON org_membership_push_receipt_facts
                FOR EACH ROW EXECUTE FUNCTION org_membership_push_groups_insert_only();
            CREATE TRIGGER org_membership_push_receipt_facts_no_truncate BEFORE TRUNCATE ON org_membership_push_receipt_facts
                FOR EACH STATEMENT EXECUTE FUNCTION org_membership_push_groups_insert_only();
            SQL);
        DB::statement('ALTER TABLE org_membership_push_receipts DROP CONSTRAINT org_membership_push_receipts_status_check');
        DB::statement(<<<'SQL'
            ALTER TABLE org_membership_push_receipts ADD CONSTRAINT org_membership_push_receipts_status_check CHECK (
              (status = 'applied' AND reason IS NULL AND jsonb_typeof(fact_ids) = 'array' AND (
                  (membership_id IS NOT NULL AND (jsonb_array_length(fact_ids) > 0 OR kind = 'annulment'))
                  OR (membership_id IS NULL AND kind IN ('renewal', 'annulment') AND jsonb_array_length(fact_ids) > 1)))
              OR (status = 'inapplicable' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'conflicting-duplicate' AND reason IS NULL AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'held' AND kind = 'exclusion' AND reason IS NULL AND membership_id IS NOT NULL AND fact_ids = '[]'::jsonb)
              OR (status = 'cancelled' AND kind = 'exclusion' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NOT NULL AND fact_ids = '[]'::jsonb))
            SQL);
    }

    public function down(): void
    {
        if (DB::selectOne("SELECT EXISTS (SELECT 1 FROM org_membership_push_groups) OR EXISTS (SELECT 1 FROM org_membership_push_receipt_facts)
                OR EXISTS (SELECT 1 FROM org_membership_push_receipts WHERE status = 'applied' AND membership_id IS NULL) AS e")->e) {
            throw new \RuntimeException('Group markers or multi-record outcomes exist; refusing to roll back.');
        }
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
        DB::statement('DROP TABLE org_membership_push_receipt_facts');
        DB::statement('DROP TABLE org_membership_push_groups');
        DB::statement('DROP FUNCTION IF EXISTS org_membership_push_groups_insert_only()');
    }
};
