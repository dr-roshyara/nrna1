<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (S-3, PBDIGIT-427; D-101, D-354, D-392, D-413, D-446; plan Rev 2 §5.5): Organisation's own
 * person records, in the organisation's OWN database (no central copy; Identity keeps only (O, E) → R centrally).
 *
 * - org_person_records: one row per person; organisation_id references organisation_identity (another organisation's
 *   rows cannot exist here, GB4-4 pattern). Unique per entry, per caller recording key (S3P-5), per import origin, per
 *   issued reference. The origin is both-or-neither (S3P-4). The registrar's record carries no contact (Q-S3-11).
 *   **Never deleted or truncated; its identity (organisation, entry, key, origin) never changes; R is set once; the
 *   version moves forward by exactly one** (S3P-7). The contact is replaced in place with a change marker (by which
 *   command, when) — the old address is not kept (Q-S3-7a).
 * - org_member_numbers: **a number belongs to at most one record for all time** (primary key; D-413); at most one
 *   number per record, and only for an existing record (S3P-4); **append-only: never updated, deleted or truncated**.
 * - **Disclosed (S3P-8, D-446 Q-S3-7b):** these append-only rows foreclose a plain delete; any later erasure design must
 *   work with them. Synthetic data only until a retention and erasure decision exists.
 * - Development and test only: production is locked (D-288). NOT in the approval manifest (PBDIGIT-414, as P2).
 * - Forward-only: down() refuses.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_person_records (
              organisation_id uuid NOT NULL,
              entry text NOT NULL,
              recording_key text NOT NULL,
              name text NULL,
              contact_email text NULL,
              contact_set_by text NULL,
              contact_set_at timestamptz(6) NULL,
              import_package text NULL,
              import_row text NULL,
              person_ref text NULL,
              version integer NOT NULL,
              recorded_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              CONSTRAINT org_person_records_pk PRIMARY KEY (organisation_id, entry),
              CONSTRAINT org_person_records_organisation_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_person_records_key_unique UNIQUE (organisation_id, recording_key),
              CONSTRAINT org_person_records_origin_unique UNIQUE (organisation_id, import_package, import_row),
              CONSTRAINT org_person_records_ref_unique UNIQUE (organisation_id, person_ref),
              CONSTRAINT org_person_records_entry_shape CHECK (entry ~ '^\S{1,128}$'),
              CONSTRAINT org_person_records_key_shape CHECK (recording_key ~ '^[!-~]{1,128}$'),
              CONSTRAINT org_person_records_name_shape CHECK (name IS NULL OR (btrim(name) = name AND name <> '' AND char_length(name) <= 200)),
              CONSTRAINT org_person_records_contact_marker CHECK ((contact_email IS NULL) = (contact_set_by IS NULL)
                AND (contact_set_by IS NULL OR contact_set_by IN ('record-person', 'set-contact-email'))),
              CONSTRAINT org_person_records_origin_pair CHECK ((import_package IS NULL) = (import_row IS NULL)),
              CONSTRAINT org_person_records_person_ref_shape CHECK (person_ref IS NULL OR person_ref ~ '^[0-9a-f]{32}$'),
              CONSTRAINT org_person_records_registrar_no_contact CHECK (entry <> 'founding:registrar' OR contact_email IS NULL),
              CONSTRAINT org_person_records_version CHECK (version >= 1)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE org_member_numbers (
              organisation_id uuid NOT NULL,
              member_number text NOT NULL,
              entry text NOT NULL,
              assigned_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              CONSTRAINT org_member_numbers_number_pk PRIMARY KEY (organisation_id, member_number),
              CONSTRAINT org_member_numbers_one_per_record UNIQUE (organisation_id, entry),
              CONSTRAINT org_member_numbers_record_fk FOREIGN KEY (organisation_id, entry) REFERENCES org_person_records (organisation_id, entry),
              CONSTRAINT org_member_numbers_shape CHECK (member_number ~ '^[!-~]{1,64}$')
            )
            SQL);

        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_people_member_number_kept() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION '%: a member number is never changed or removed (D-413)', TG_TABLE_NAME;
            END $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_people_record_kept() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION '%: a person record is never deleted (S-3)', TG_TABLE_NAME;
            END $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_people_record_update() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              -- (coalesce comparisons, not "IS DISTINCT FROM": OrganisationMigrationSetTest reads "FROM <word>" as a table)
              IF NEW.organisation_id <> OLD.organisation_id OR NEW.entry <> OLD.entry OR NEW.recording_key <> OLD.recording_key
                 OR coalesce(NEW.import_package, '') <> coalesce(OLD.import_package, '')
                 OR coalesce(NEW.import_row, '') <> coalesce(OLD.import_row, '') THEN
                RAISE EXCEPTION 'org_person_records: a record''s identity never changes';
              END IF;
              IF OLD.person_ref IS NOT NULL AND (NEW.person_ref IS NULL OR NEW.person_ref <> OLD.person_ref) THEN
                RAISE EXCEPTION 'org_person_records: the issued reference is set once';
              END IF;
              IF NEW.version <> OLD.version + 1 THEN
                RAISE EXCEPTION 'org_person_records: the version moves forward by exactly one';
              END IF;
              RETURN NEW;
            END $$
            SQL);

        // TRUNCATE bypasses row triggers, so each table refuses it at statement level (P2 review P2-1; S3P-7).
        DB::statement('CREATE TRIGGER org_member_numbers_no_truncate BEFORE TRUNCATE ON org_member_numbers FOR EACH STATEMENT EXECUTE FUNCTION org_people_member_number_kept()');
        DB::statement('CREATE TRIGGER org_member_numbers_kept BEFORE UPDATE OR DELETE ON org_member_numbers FOR EACH ROW EXECUTE FUNCTION org_people_member_number_kept()');
        DB::statement('CREATE TRIGGER org_person_records_no_truncate BEFORE TRUNCATE ON org_person_records FOR EACH STATEMENT EXECUTE FUNCTION org_people_record_kept()');
        DB::statement('CREATE TRIGGER org_person_records_no_delete BEFORE DELETE ON org_person_records FOR EACH ROW EXECUTE FUNCTION org_people_record_kept()');
        DB::statement('CREATE TRIGGER org_person_records_update BEFORE UPDATE ON org_person_records FOR EACH ROW EXECUTE FUNCTION org_people_record_update()');
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation person-record migration is forward-only: person records and member numbers are never dropped (S-3).');
    }
};
