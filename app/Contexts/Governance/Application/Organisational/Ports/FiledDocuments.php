<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b (D-148: "the platform only checks that the documents exist"): is this document filed for this organisation?
 * READ ONLY (PBDIGIT-420 GB-1, D-431 G-3): BootstrapFoundingRegistrarHandler and RecordResolutionHandler call it INSIDE
 * the decision lock; FoundingRegistrarRecordingAuthority calls it before the lock (RecordingPipeline asks the authority
 * outside it; review GB1-6). Filing is the separate `FiledDocumentsRecorder`. Production adapter: RoutedFiledDocuments
 * (the organisation's own database; D-340).
 */
interface FiledDocuments
{
    public function isFiled(TenantId $organisation, string $documentRef): bool;
}
