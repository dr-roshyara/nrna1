<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FilingResult;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1, G-2; D-340): the founding documents in ONE organisation's own database
 * (gov_filed_documents, migration 400500). Used through RoutedFiledDocuments, never directly by the application.
 *
 * - isFiled reads metadata only (never the bytes), on this connection: inside the decision lock it is the same session
 *   as the Governance store, so there is no second connection and no external I/O (D-340).
 * - file never runs inside a caller's transaction (review GB1-3), and a database failure never carries the bytes in its
 *   message (review GB1-1: a RuntimeException with the SQLSTATE and the reference only, not chained).
 * - file is ONE statement in its own transaction (P2's lesson: Laravel retries a lost connection outside one):
 *   `INSERT … ON CONFLICT DO NOTHING`, with the stored fingerprint and length computed BY THE DATABASE from the stored
 *   bytes (and checked by the table). A concurrent identical filing waits for the first and then compares.
 *   The fingerprint the database computed must equal the one computed in PHP, otherwise the bytes changed on the way and
 *   the transaction is rolled back (RuntimeException).
 */
final class PostgresFiledDocuments implements FiledDocuments, FiledDocumentsRecorder
{
    public function __construct(private readonly Connection $db)
    {
    }

    public function isFiled(TenantId $organisation, string $documentRef): bool
    {
        return $this->db->selectOne('SELECT 1 AS filed FROM gov_filed_documents WHERE organisation_id = ? AND document_ref = ?',
            [$organisation->value(), $documentRef]) !== null;
    }

    public function file(FoundingDocument $document): FilingResult
    {
        // review GB1-3: inside a caller's transaction "Filed" could still be rolled back by the caller (it would become a
        // savepoint). Refused, like PostgresGovernanceStore::decide (F-R2).
        if ($this->db->transactionLevel() > 0) {
            throw new \LogicException('A filing starts its own transaction; it never runs inside a caller\'s transaction.');
        }
        try {
            return $this->fileOnce($document);
        } catch (QueryException $e) {
            // review GB1-1: a QueryException's message contains every binding — here the document's bytes as hex — and it
            // would be logged whole. Report only the SQLSTATE and the reference, and do NOT chain it.
            throw new \RuntimeException(sprintf('Filing the founding document %s failed in the organisation database (SQLSTATE %s).',
                $document->ref, (string) $e->getCode()));
        }
    }

    private function fileOnce(FoundingDocument $document): FilingResult
    {
        return $this->db->transaction(function () use ($document): FilingResult {
            $o = $document->organisation->value();
            $inserted = $this->db->selectOne(
                "INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint)
                 SELECT ?, ?, ?, doc.content, octet_length(doc.content), 'sha256:' || encode(sha256(doc.content), 'hex')
                   FROM (SELECT decode(?, 'hex') AS content) AS doc
                 ON CONFLICT (organisation_id, document_ref) DO NOTHING
                 RETURNING fingerprint",
                [$o, $document->ref, $document->mediaType, bin2hex($document->bytes)],
            );
            if ($inserted !== null) {
                if (!hash_equals($document->fingerprint->value(), $inserted->fingerprint)) {
                    throw new \RuntimeException('The stored bytes do not have the document\'s fingerprint; nothing was filed.');
                }

                return FilingResult::Filed;
            }
            $existing = $this->db->selectOne('SELECT media_type, fingerprint FROM gov_filed_documents WHERE organisation_id = ? AND document_ref = ?',
                [$o, $document->ref]);

            return hash_equals($existing->fingerprint, $document->fingerprint->value()) && $existing->media_type === $document->mediaType
                ? FilingResult::AlreadyFiled
                : FilingResult::ConflictingContent;
        });
    }
}
