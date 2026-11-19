<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PBDIGIT-389 S3-1c step 2; D-335): the Governance record in an organisation's own
 * database. There is no central copy (D-160, D-233: release 1 serves registry-routed organisations only; nothing
 * central or legacy), so no parity migration applies.
 *
 * - Every row carries organisation_id referencing organisation_identity (this database's ONE organisation): another
 *   organisation's record cannot be written here (ISO, as outbox_events).
 * - Days are the domain's `Day` ordinals.
 * - Resolutions, the founding registrar and recordings are recorded once and never changed or deleted (GD-1, D-148).
 * - Development and test only: production is locked (D-288, PL-06); the manifest approval is the Principal's act.
 * - Forward-only: down() refuses (history is never dropped).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE gov_organs (
              organisation_id uuid NOT NULL REFERENCES organisation_identity (id),
              id text NOT NULL,
              established_on integer NOT NULL CHECK (established_on >= 0),
              ended_on integer NULL,
              PRIMARY KEY (organisation_id, id),
              CHECK (ended_on IS NULL OR ended_on >= established_on)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_organ_attachments (
              organisation_id uuid NOT NULL,
              organ_id text NOT NULL,
              seq integer NOT NULL CHECK (seq >= 1),
              unit_organisation uuid NOT NULL,
              unit_id uuid NOT NULL,
              from_day integer NOT NULL,
              until_day integer NULL,
              PRIMARY KEY (organisation_id, organ_id, seq),
              FOREIGN KEY (organisation_id, organ_id) REFERENCES gov_organs (organisation_id, id),
              CHECK (unit_organisation = organisation_id),
              CHECK (until_day IS NULL OR until_day > from_day)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_positions (
              organisation_id uuid NOT NULL,
              id text NOT NULL,
              organ_id text NOT NULL,
              kind jsonb NOT NULL,
              exclusive boolean NOT NULL,
              created_on integer NOT NULL,
              abolished_on integer NULL,
              PRIMARY KEY (organisation_id, id),
              FOREIGN KEY (organisation_id, organ_id) REFERENCES gov_organs (organisation_id, id),
              CHECK (abolished_on IS NULL OR abolished_on >= created_on)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_tenures (
              organisation_id uuid NOT NULL,
              position_id text NOT NULL,
              seq integer NOT NULL CHECK (seq >= 1),
              tenure_id text NOT NULL,
              holder text NOT NULL,
              from_day integer NOT NULL,
              until_day integer NULL,
              ended_on integer NULL,
              PRIMARY KEY (organisation_id, position_id, seq),
              UNIQUE (organisation_id, position_id, tenure_id),
              FOREIGN KEY (organisation_id, position_id) REFERENCES gov_positions (organisation_id, id),
              CHECK (until_day IS NULL OR until_day > from_day),
              CHECK (ended_on IS NULL OR ended_on > from_day)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_resolutions (
              organisation_id uuid NOT NULL,
              id text NOT NULL,
              decider text NOT NULL,
              sitting jsonb NOT NULL,
              decision_day integer NOT NULL,
              procedure_evidence jsonb NOT NULL,
              recorder text NOT NULL,
              recording_authority text NOT NULL,
              parts jsonb NOT NULL CHECK (jsonb_typeof(parts) = 'array' AND jsonb_array_length(parts) >= 1),
              PRIMARY KEY (organisation_id, id),
              FOREIGN KEY (organisation_id, decider) REFERENCES gov_organs (organisation_id, id)
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_founding_registrars (
              organisation_id uuid NOT NULL PRIMARY KEY REFERENCES organisation_identity (id),
              office text NOT NULL,
              holder text NOT NULL,
              from_day integer NOT NULL,
              statutes_ref text NOT NULL CHECK (btrim(statutes_ref) <> ''),
              naming_decision_ref text NOT NULL CHECK (btrim(naming_decision_ref) <> '')
            )
            SQL);
        DB::statement(<<<'SQL'
            CREATE TABLE gov_recordings (
              organisation_id uuid NOT NULL REFERENCES organisation_identity (id),
              idempotency_key text NOT NULL,
              fingerprint text NOT NULL,
              recording_evidence text NULL,
              recorded_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              PRIMARY KEY (organisation_id, idempotency_key)
            )
            SQL);
        // OR REPLACE: migrate:fresh drops tables but not functions.
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION gov_recorded_once() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
              RAISE EXCEPTION '%: a recorded Governance fact is never changed or deleted', TG_TABLE_NAME;
            END $$
            SQL);
        foreach (['gov_resolutions', 'gov_founding_registrars', 'gov_recordings'] as $table) {
            DB::statement("CREATE TRIGGER {$table}_recorded_once BEFORE UPDATE OR DELETE ON {$table} FOR EACH ROW EXECUTE FUNCTION gov_recorded_once()");
        }
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only: the Governance record is never dropped (S3-1c, D-335).');
    }
};
