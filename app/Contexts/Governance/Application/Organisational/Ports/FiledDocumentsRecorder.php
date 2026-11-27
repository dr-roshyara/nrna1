<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\FoundingDocument;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1, G-3): the WRITE side of the filed documents, kept apart from the read port
 * `FiledDocuments` (whose readers run inside the decision lock and never gain a write method). Append-only, in the
 * organisation's own database (D-101): a reference is filed once; the same content again changes nothing; other
 * content under the same reference is refused. The fingerprint stored is computed from the stored bytes.
 */
interface FiledDocumentsRecorder
{
    public function file(FoundingDocument $document): FilingResult;
}
