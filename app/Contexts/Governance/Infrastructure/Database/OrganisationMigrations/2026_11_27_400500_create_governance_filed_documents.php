<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PBDIGIT-420 GB-1; D-431 G-1, G-2; D-101, D-148): the founding documents filed in an
 * organisation's OWN database — the statutes and the competent body's decision naming the registrar. No central copy.
 *
 * gov_filed_documents, one row per (organisation, reference):
 * - organisation_id references organisation_identity (this database's ONE organisation; ISO, as the Governance record);
 * - content: the document's bytes (bytea), 1 byte to 5 MB (the synthetic-pilot limit, D-431 G-1);
 * - byte_length equals octet_length(content), and the fingerprint (D-398 TD-1: `sha256:` + 64 lowercase hex) equals
 *   'sha256:' || encode(sha256(content), 'hex') — the database itself guarantees both are those of the STORED bytes;
 * - media_type: a lowercase `type/subtype` (shape only);
 * - filed once and never changed, deleted or truncated (gov_recorded_once(), from 400100; TRUNCATE at statement level).
 *
 * Development and test only: production is locked (D-288, PL-06). On a protected target the approval gate refuses it:
 * the repository's manifest is unsigned (MA-SIGNATURE), and it does not list this migration either (MA-UNLISTED)
 * (tests/Architecture/GovernanceFiledDocumentsProductionLockTest.php). Listing and signing are the Human Arb Chief's
 * acts alone (PBDIGIT-414). Forward-only: down() refuses.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE gov_filed_documents (
              organisation_id uuid NOT NULL REFERENCES organisation_identity (id),
              document_ref text NOT NULL CHECK (document_ref ~ '^\S{1,128}$'),
              media_type text NOT NULL CHECK (media_type ~ '^[a-z0-9][a-z0-9!#$&^_.+-]{0,126}/[a-z0-9][a-z0-9!#$&^_.+-]{0,126}$'),
              content bytea NOT NULL,
              byte_length integer NOT NULL CHECK (byte_length BETWEEN 1 AND 5242880 AND byte_length = octet_length(content)),
              fingerprint text NOT NULL CHECK (fingerprint = 'sha256:' || encode(sha256(content), 'hex')),
              filed_at timestamptz(6) NOT NULL DEFAULT clock_timestamp(),
              PRIMARY KEY (organisation_id, document_ref)
            )
            SQL);
        DB::statement('CREATE TRIGGER gov_filed_documents_recorded_once BEFORE UPDATE OR DELETE ON gov_filed_documents FOR EACH ROW EXECUTE FUNCTION gov_recorded_once()');
        DB::statement('CREATE TRIGGER gov_filed_documents_no_truncate BEFORE TRUNCATE ON gov_filed_documents FOR EACH STATEMENT EXECUTE FUNCTION gov_recorded_once()');
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only: filed founding documents are never dropped (PBDIGIT-420 GB-1, D-148).');
    }
};
