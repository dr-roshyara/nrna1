<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (S-5 Step 3.2, PBDIGIT-433; D-388, D-455, D-457, D-459; plan Rev 2.1 §6.1): the register
 * packages an organisation submitted and their ONE validation snapshot each, in the organisation's OWN database.
 *
 * - org_import_packages: one row per (organisation, package): the reference date, fp(P), the row count, the snapshot id
 *   (an identifier only — it is inside fp(V), never interpreted), the validation version and fp(V). organisation_id
 *   references organisation_identity, so another organisation's rows cannot exist here (GB4-4 pattern).
 * - org_import_package_rows: the package's rows in submitted order (position 0..n-1), the six submitted fields exactly
 *   as submitted, and the snapshot's outcome and reason for the row.
 * - **Immutable and append-only:** no UPDATE, DELETE or TRUNCATE on either table (D-388: a stored package never changes).
 * - **Complete at commit:** a deferred constraint trigger refuses, at commit, a package whose rows are not exactly
 *   positions 0..row_count-1 — so a package, its rows and its snapshot are stored together or not at all, and no row
 *   is ever added to a stored package.
 * - The store recomputes fp(P) and fp(V) on every read and fails closed on a difference (PostgresImportStore).
 * - **Personal data (S5P-15):** names and e-mails are kept permanently with the package; synthetic `.test` data only
 *   until the retention and erasure decision (D-446 Q-S3-7b).
 * - Development and test only: production is locked (D-288). NOT in the approval manifest.
 * - Forward-only: down() refuses.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_import_packages (
              organisation_id uuid NOT NULL,
              package text NOT NULL,
              reference_date text NOT NULL,
              package_fingerprint text NOT NULL,
              row_count integer NOT NULL,
              snapshot text NOT NULL,
              validation_version text NOT NULL,
              snapshot_fingerprint text NOT NULL,
              submitted_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              CONSTRAINT org_import_packages_pk PRIMARY KEY (organisation_id, package),
              CONSTRAINT org_import_packages_organisation_fk FOREIGN KEY (organisation_id) REFERENCES organisation_identity (id),
              CONSTRAINT org_import_packages_package_shape CHECK (package ~ '^[A-Za-z0-9._-]{1,64}$'),
              CONSTRAINT org_import_packages_snapshot_shape CHECK (snapshot ~ '^[A-Za-z0-9._-]{1,64}$'),
              CONSTRAINT org_import_packages_fingerprint_shape CHECK (package_fingerprint ~ '^sha256:[0-9a-f]{64}$'
                AND snapshot_fingerprint ~ '^sha256:[0-9a-f]{64}$'),
              CONSTRAINT org_import_packages_reference_date_shape CHECK (reference_date ~ '^[0-9]{4}-[0-9]{2}-[0-9]{2}$'),
              CONSTRAINT org_import_packages_version_shape CHECK (validation_version ~ '^[a-z][a-z-]*/v[1-9][0-9]*$'),
              CONSTRAINT org_import_packages_row_count CHECK (row_count >= 1)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE org_import_package_rows (
              organisation_id uuid NOT NULL,
              package text NOT NULL,
              position integer NOT NULL,
              row_id text NOT NULL,
              member_number text NULL,
              name text NULL,
              start_date text NULL,
              term_end text NULL,
              contact_email text NULL,
              outcome text NOT NULL,
              reason text NULL,
              CONSTRAINT org_import_package_rows_pk PRIMARY KEY (organisation_id, package, position),
              CONSTRAINT org_import_package_rows_row_unique UNIQUE (organisation_id, package, row_id),
              CONSTRAINT org_import_package_rows_package_fk FOREIGN KEY (organisation_id, package) REFERENCES org_import_packages (organisation_id, package),
              CONSTRAINT org_import_package_rows_outcome CHECK (outcome IN ('importable', 'importable-projected-lapsed', 'held', 'refused')),
              CONSTRAINT org_import_package_rows_position CHECK (position >= 0)
            )
            SQL);

        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_recorded_once() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION '%: a submitted register package is recorded once and never changed or removed (D-388)', TG_TABLE_NAME;
            END $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_import_package_complete() RETURNS trigger LANGUAGE plpgsql AS $$
            DECLARE
              expected integer;
              found integer;
              lowest integer;
              highest integer;
            BEGIN
              SELECT p.row_count INTO expected FROM org_import_packages p
               WHERE p.organisation_id = NEW.organisation_id AND p.package = NEW.package;
              SELECT count(*), min(r.position), max(r.position) INTO found, lowest, highest FROM org_import_package_rows r
               WHERE r.organisation_id = NEW.organisation_id AND r.package = NEW.package;
              IF expected IS NULL OR found <> expected OR lowest <> 0 OR highest <> expected - 1 THEN
                RAISE EXCEPTION 'org_import: register package % is incomplete (its rows must be exactly positions 0..row_count-1, stored with it)', NEW.package;
              END IF;
              RETURN NULL;
            END $$
            SQL);

        // TRUNCATE bypasses row triggers, so each table refuses it at statement level (S-3 precedent).
        DB::statement('CREATE TRIGGER org_import_packages_no_truncate BEFORE TRUNCATE ON org_import_packages FOR EACH STATEMENT EXECUTE FUNCTION org_import_recorded_once()');
        DB::statement('CREATE TRIGGER org_import_packages_kept BEFORE UPDATE OR DELETE ON org_import_packages FOR EACH ROW EXECUTE FUNCTION org_import_recorded_once()');
        DB::statement('CREATE TRIGGER org_import_package_rows_no_truncate BEFORE TRUNCATE ON org_import_package_rows FOR EACH STATEMENT EXECUTE FUNCTION org_import_recorded_once()');
        DB::statement('CREATE TRIGGER org_import_package_rows_kept BEFORE UPDATE OR DELETE ON org_import_package_rows FOR EACH ROW EXECUTE FUNCTION org_import_recorded_once()');
        DB::statement('CREATE CONSTRAINT TRIGGER org_import_packages_complete AFTER INSERT ON org_import_packages DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION org_import_package_complete()');
        DB::statement('CREATE CONSTRAINT TRIGGER org_import_package_rows_complete AFTER INSERT ON org_import_package_rows DEFERRABLE INITIALLY DEFERRED FOR EACH ROW EXECUTE FUNCTION org_import_package_complete()');
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation import migration is forward-only: submitted register packages are never dropped (S-5, D-388).');
    }
};
