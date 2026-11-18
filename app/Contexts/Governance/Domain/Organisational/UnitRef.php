<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * Governance S3-1a (D-276, D-280): a reference to one of ORGANISATION's units, the organisation's id plus the unit's
 * UUID. Governance stores and compares it; it never creates or derives one (the root unit's id is derived by
 * Organisation's published language).
 */
final readonly class UnitRef
{
    private const UUID = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/';

    private function __construct(private string $organisationId, private string $unitId)
    {
        if (!preg_match(self::UUID, $organisationId) || !preg_match(self::UUID, $unitId)) {
            throw new \InvalidArgumentException('A UnitRef is an organisation UUID and a unit UUID.');
        }
    }

    public static function of(string $organisationId, string $unitId): self
    {
        return new self(strtolower($organisationId), strtolower($unitId));
    }

    public function organisationId(): string
    {
        return $this->organisationId;
    }

    public function unitId(): string
    {
        return $this->unitId;
    }

    public function equals(self $other): bool
    {
        return $this->organisationId === $other->organisationId && $this->unitId === $other->unitId;
    }
}
