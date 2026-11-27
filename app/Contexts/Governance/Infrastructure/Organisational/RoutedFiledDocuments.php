<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocumentsRecorder;
use App\Contexts\Governance\Application\Organisational\Ports\FilingResult;
use App\Contexts\Governance\Domain\Organisational\FoundingDocument;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-420 GB-1 (D-431 G-3; D-233, D-101): both filed-document ports in production, on the ROUTED organisation's own
 * database only, through Platform's published RoutedOrganisationConnection — asked on EVERY call, so another
 * organisation, or a call outside a routed operation, is NotTheRoutedOrganisation and nothing is read or written.
 * The connection is the one the routed Governance store uses, so `isFiled` inside the decision lock reads in the
 * lock's own transaction (D-340).
 */
final class RoutedFiledDocuments implements FiledDocuments, FiledDocumentsRecorder
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function isFiled(TenantId $organisation, string $documentRef): bool
    {
        return (new PostgresFiledDocuments($this->connections->connectionFor($organisation)))->isFiled($organisation, $documentRef);
    }

    public function file(FoundingDocument $document): FilingResult
    {
        return (new PostgresFiledDocuments($this->connections->connectionFor($document->organisation)))->file($document);
    }
}
