<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PL-13 P2; plan Rev 2.3 §3 P2, I-3, I-4, I-6; D-369, D-371, D-374, D-378, D-379):
 * the organisation calendar in the organisation's OWN database. No central copy (D-233), so no parity migration.
 *
 * - Every row belongs to this database's ONE organisation: organisation_id references organisation_identity
 *   (another organisation's calendar cannot be written here, as for the Membership and Governance tables).
 * - org_calendar_time_zones: one history per organisation with its optimistic version; the version only moves forward
 *   by exactly one, and a history is never deleted or truncated.
 * - org_calendar_time_zone_settings: append-only (no UPDATE, DELETE or TRUNCATE); numbered 1, 2, 3 … per organisation;
 *   each later setting takes effect strictly after the previous one, no earlier than it is recorded, with a reason; the
 *   first takes effect when it is recorded (D-374) and has no reason.
 * - **Not enforced here (review P2-3):** that the version equals the number of settings, and that a head has at least
 *   one setting. The repository keeps them in step in one transaction (version compare-and-set + appended settings),
 *   and `find()` fails closed on a history it cannot rebuild. A direct SQL write that bypasses the repository is not
 *   prevented from bumping the version alone.
 * - org_calendar_established_existence: at most one per organisation (primary key), and not changed, deleted or
 *   truncated — in EP-01, **until a correction or challenge procedure exists** (D-378: an EP-01 restriction, not a
 *   permanent invariant; D-371); at least one supporting reference (D-371); the basis is one of the two decided values.
 * - Instants are microseconds since 1970-01-01T00:00:00Z (bigint), the domain's `Instant`.
 * - Development and test only: production is locked (D-288, PL-06). This migration is NOT in the approval manifest;
 *   adding it belongs to PBDIGIT-414 or a successor, and signing to the Human Arb Chief (plan Rev 2.3 §8, N-2).
 * - Forward-only: down() refuses (history is never dropped).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE org_calendar_time_zones (
              organisation_id uuid PRIMARY KEY REFERENCES organisation_identity (id),
              version integer NOT NULL CHECK (version >= 1)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE org_calendar_time_zone_settings (
              organisation_id uuid NOT NULL REFERENCES organisation_identity (id),
              seq integer NOT NULL CHECK (seq >= 1),
              zone_id text NOT NULL CHECK (btrim(zone_id) <> ''),
              effective_from_us bigint NOT NULL,
              reason text NULL CHECK (reason IS NULL OR btrim(reason) <> ''),
              recorded_by text NOT NULL CHECK (btrim(recorded_by) <> ''),
              recorded_at_us bigint NOT NULL,
              PRIMARY KEY (organisation_id, seq),
              FOREIGN KEY (organisation_id) REFERENCES org_calendar_time_zones (organisation_id),
              CHECK ((seq = 1) = (reason IS NULL)),
              CHECK (seq > 1 OR effective_from_us = recorded_at_us),
              CHECK (effective_from_us >= recorded_at_us)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE org_calendar_established_existence (
              organisation_id uuid PRIMARY KEY REFERENCES organisation_identity (id),
              established_on date NOT NULL CHECK (established_on BETWEEN DATE '0001-01-01' AND DATE '9999-12-31'),
              basis text NOT NULL CHECK (basis IN ('founding-established', 'existence-established')),
              supporting_refs jsonb NOT NULL CHECK (jsonb_typeof(supporting_refs) = 'array' AND jsonb_array_length(supporting_refs) >= 1),
              conflicting_refs jsonb NOT NULL CHECK (jsonb_typeof(conflicting_refs) = 'array'),
              recorded_by text NOT NULL CHECK (btrim(recorded_by) <> ''),
              recorded_at_us bigint NOT NULL
            )
            SQL);

        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_calendar_recorded_once() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION '%: a recorded calendar fact is never changed or deleted', TG_TABLE_NAME;
            END $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_calendar_version_forward() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              IF NEW.organisation_id <> OLD.organisation_id OR NEW.version <> OLD.version + 1 THEN
                RAISE EXCEPTION 'org_calendar_time_zones: the version moves forward by exactly one';
              END IF;
              RETURN NEW;
            END $$
            SQL);
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION org_calendar_setting_appended() RETURNS trigger LANGUAGE plpgsql AS $$
            DECLARE
              last_seq integer;
              last_effective bigint;
            BEGIN
              SELECT seq, effective_from_us INTO last_seq, last_effective
                FROM org_calendar_time_zone_settings
               WHERE organisation_id = NEW.organisation_id
               ORDER BY seq DESC LIMIT 1;
              IF NEW.seq <> coalesce(last_seq, 0) + 1 THEN
                RAISE EXCEPTION 'org_calendar_time_zone_settings: settings are numbered 1, 2, 3 … without gaps';
              END IF;
              IF last_effective IS NOT NULL AND NEW.effective_from_us <= last_effective THEN
                RAISE EXCEPTION 'org_calendar_time_zone_settings: a setting takes effect strictly after the previous one (D-379)';
              END IF;
              RETURN NEW;
            END $$
            SQL);

        // Review P2-1: TRUNCATE bypasses row triggers, so each table also refuses it at statement level (as the Membership
        // and Platform organisation tables do).
        foreach (['org_calendar_time_zones', 'org_calendar_time_zone_settings', 'org_calendar_established_existence'] as $table) {
            DB::statement("CREATE TRIGGER {$table}_no_truncate BEFORE TRUNCATE ON {$table} FOR EACH STATEMENT EXECUTE FUNCTION org_calendar_recorded_once()");
        }
        DB::statement('CREATE TRIGGER org_calendar_time_zones_no_delete BEFORE DELETE ON org_calendar_time_zones FOR EACH ROW EXECUTE FUNCTION org_calendar_recorded_once()');
        DB::statement('CREATE TRIGGER org_calendar_time_zones_version_forward BEFORE UPDATE ON org_calendar_time_zones FOR EACH ROW EXECUTE FUNCTION org_calendar_version_forward()');
        DB::statement('CREATE TRIGGER org_calendar_time_zone_settings_appended BEFORE INSERT ON org_calendar_time_zone_settings FOR EACH ROW EXECUTE FUNCTION org_calendar_setting_appended()');
        foreach (['org_calendar_time_zone_settings', 'org_calendar_established_existence'] as $table) {
            DB::statement("CREATE TRIGGER {$table}_recorded_once BEFORE UPDATE OR DELETE ON {$table} FOR EACH ROW EXECUTE FUNCTION org_calendar_recorded_once()");
        }
    }

    public function down(): void
    {
        throw new \RuntimeException('The organisation calendar migration is forward-only: calendar history is never dropped (PL-13 P2).');
    }
};
