<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FilingResult;
use App\Contexts\Governance\Domain\Organisational\DocumentFingerprint;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1 … G-3; D-148): files a founding document. Order: the document's shape (reference, media
 * type, 1 byte to 5 MB) and the expected fingerprint's format → the fingerprint COMPUTED from the bytes equals the
 * expected one → the store (append-only; identical again = replayed; other content under the reference = refused).
 *
 * Filing records that a document exists; it creates no authority (D-148) and publishes no event (no consumer).
 * It is not a Governance decision, so it does not run in the decision log; the founding registrar is recorded
 * afterwards by BootstrapFoundingRegistrar, which checks `isFiled` inside the decision lock.
 */
final readonly class FileFoundingDocumentHandler
{
    public function __construct(private FiledDocumentsRecorder $recorder)
    {
    }

    public function handle(FileFoundingDocument $command): GovernanceOutcome
    {
        // review GB1-9: the organisation id is not part of the document; a malformed one throws, as in every handler
        $organisation = TenantId::fromString($command->tenantId);
        try {
            $document = FoundingDocument::of($organisation, $command->documentRef, $command->mediaType, $command->bytes);
            $expected = DocumentFingerprint::fromString($command->expectedFingerprint);
        } catch (\InvalidArgumentException $e) {
            return GovernanceOutcome::refused(ApplicationRefusal::InvalidDocument, $e->getMessage());
        }
        if (!$document->fingerprint->equals($expected)) {
            return GovernanceOutcome::refused(ApplicationRefusal::FingerprintMismatch, $document->ref);
        }

        return match ($this->recorder->file($document)) {
            FilingResult::Filed => GovernanceOutcome::recorded([]),
            FilingResult::AlreadyFiled => GovernanceOutcome::replayed(),
            FilingResult::ConflictingContent => GovernanceOutcome::refused(ApplicationRefusal::DocumentConflict, $document->ref),
        };
    }
}
