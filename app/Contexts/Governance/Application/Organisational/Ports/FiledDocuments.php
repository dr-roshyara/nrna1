<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b (D-148: "the platform only checks that the documents exist"): is this document filed for this organisation? */
interface FiledDocuments
{
    public function isFiled(TenantId $organisation, string $documentRef): bool;
}
