<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (§9.2 6a/6b; GB-1): files one founding document in the organisation's own records. Filing the same
 * content again is fine; a refusal (fingerprint mismatch, other content under the reference, malformed) throws.
 * Answered by Governance's filing command (GB-1), through Platform's consumer-owned port (D-433 Q-4).
 */
interface FounderDocuments
{
    /** @throws FoundingStepRefused */
    public function file(TenantId $organisation, string $ref, string $mediaType, string $bytes, string $expectedFingerprint): void;
}
