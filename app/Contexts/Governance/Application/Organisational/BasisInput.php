<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\BasisKind;

/**
 * What a caller may give as the basis of a recorded fact (S3-1b, D-297): **recorded from evidence** (D-148, D-159) or
 * **a part of a recorded Resolution**. A rule effect (e.g. D-66, D-145) cannot be claimed by a caller: only the domain
 * applies it.
 */
final readonly class BasisInput
{
    private function __construct(public BasisKind $kind, public ?string $evidenceRef, public ?string $resolutionId, public ?string $partId)
    {
    }

    public static function registrarRecord(string $evidenceRef): self
    {
        if (trim($evidenceRef) === '') {
            throw new \InvalidArgumentException('A record from evidence names its evidence.');
        }

        return new self(BasisKind::RegistrarRecord, $evidenceRef, null, null);
    }

    public static function resolutionPart(string $resolutionId, string $partId): self
    {
        if (trim($resolutionId) === '' || trim($partId) === '') {
            throw new \InvalidArgumentException('A resolution basis names the resolution and the part.');
        }

        return new self(BasisKind::ResolutionPart, null, $resolutionId, $partId);
    }
}
