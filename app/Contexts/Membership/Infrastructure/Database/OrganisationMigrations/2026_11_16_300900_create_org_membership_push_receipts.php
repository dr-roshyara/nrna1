<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PBDIGIT-354 S2-6a (ORGANISATION migration set; D-248; D-257): the outcomes of pushed Governance parts, in the
 * organisation's own database. Append-only. The same SQL as the central
 * database/migrations/2026_11_16_390000_create_org_membership_push_receipts.php, except F-13's target: here
 * organisation_id references `organisation_identity`, so another organisation's receipt cannot be written here at all
 * (parity compared by OrganisationMigrationsTest).
 *
 * Applied only by the provisioning process (PBDIGIT-345); never by the central `php artisan migrate`. Development and
 * test only; production needs the signed approval of PBDIGIT-359. down(): refuses while any receipt exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_membership_push_receipts (
              organisation_id uuid NOT NULL,
              seq bigint GENERATED ALWAYS AS IDENTITY,
              part_id text NOT NULL,
              content_fingerprint text NOT NULL,
              kind text NOT NULL,
              status text NOT NULL,
              reason text NULL,
              membership_id text NULL,
              fact_ids jsonb NOT NULL DEFAULT '[]'::jsonb,
              recorded_at timestamptz(6) NOT NULL DEFAULT now(),
              CONSTRAINT org_membership_push_receipts_pkey PRIMARY KEY (organisation_id, seq),
              CONSTRAINT org_membership_push_receipts_organisation_identity_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_membership_push_receipts_membership_fk FOREIGN KEY (organisation_id, membership_id)
                REFERENCES org_memberships (organisation_id, id),
              CONSTRAINT org_membership_push_receipts_kind_check CHECK (kind IN ('exclusion', 'annulment', 'renewal')),
              CONSTRAINT org_membership_push_receipts_text_check CHECK (btrim(part_id) <> '' AND btrim(content_fingerprint) <> ''),
              CONSTRAINT org_membership_push_receipts_status_check CHECK (
                (status = 'applied' AND reason IS NULL AND membership_id IS NOT NULL AND jsonb_typeof(fact_ids) = 'array' AND jsonb_array_length(fact_ids) > 0)
                OR (status = 'inapplicable' AND reason IS NOT NULL AND btrim(reason) <> '' AND membership_id IS NULL AND fact_ids = '[]'::jsonb)
                OR (status = 'conflicting-duplicate' AND reason IS NULL AND membership_id IS NULL AND fact_ids = '[]'::jsonb))
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX org_membership_push_receipts_one_final ON org_membership_push_receipts (organisation_id, part_id)
              WHERE status = 'applied' OR (status = 'inapplicable' AND reason <> 'target-not-yet-applied')
            SQL);
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_membership_push_receipts_append_only() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                RAISE EXCEPTION 'org_membership_push_receipts is append-only (PBDIGIT-354 S2-6, D-248)';
            END
            $$;
            CREATE TRIGGER org_membership_push_receipts_no_change BEFORE UPDATE OR DELETE ON org_membership_push_receipts
                FOR EACH ROW EXECUTE FUNCTION org_membership_push_receipts_append_only();
            CREATE TRIGGER org_membership_push_receipts_no_truncate BEFORE TRUNCATE ON org_membership_push_receipts
                FOR EACH STATEMENT EXECUTE FUNCTION org_membership_push_receipts_append_only();
            SQL);
    }

    public function down(): void
    {
        if (DB::selectOne('SELECT EXISTS (SELECT 1 FROM org_membership_push_receipts) AS e')->e) {
            throw new \RuntimeException('org_membership_push_receipts holds outcomes; refusing to drop it.');
        }
        DB::statement('DROP TABLE org_membership_push_receipts');
        DB::statement('DROP FUNCTION IF EXISTS org_membership_push_receipts_append_only()');
    }
};
