<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1b (D-297; D-148; GTS §5): the founding registrar, recorded FROM EVIDENCE when an organisation joins:
 * the filed statutes and the decision of its competent body naming the registrar. The evidence stays with the record so
 * that it can be challenged through the organisation's own processes. **Recording it creates no authority** (D-1a): the
 * registrar's authority to record is answered by AuthorityCheck (S3-1d); recording is not deciding (G-6).
 */
final readonly class FoundingRegistrar
{
    private function __construct(
        public TenantId $organisation,
        public PositionId $office,
        public PersonRef $holder,
        public Day $from,
        public string $statutesRef,
        public string $namingDecisionRef,
    ) {
        if (trim($statutesRef) === '' || trim($namingDecisionRef) === '') {
            throw new \InvalidArgumentException('A founding registrar is recorded from the statutes and the naming decision.');
        }
    }

    public static function recordFromEvidence(TenantId $organisation, PositionId $office, PersonRef $holder, Day $from, string $statutesRef, string $namingDecisionRef): self
    {
        return new self($organisation, $office, $holder, $from, $statutesRef, $namingDecisionRef);
    }

    /** S3-1c, D-332: rebuild from the stored record. **Only the persistence decoder calls this** (architecture guard). */
    public static function reconstitute(TenantId $organisation, PositionId $office, PersonRef $holder, Day $from, string $statutesRef, string $namingDecisionRef): self
    {
        try {
            return new self($organisation, $office, $holder, $from, $statutesRef, $namingDecisionRef);
        } catch (\InvalidArgumentException $e) {
            throw new InconsistentStoredRecord('founding registrar', $e->getMessage());
        }
    }

    public function recordedEvent(): FoundingRegistrarRecorded
    {
        return new FoundingRegistrarRecorded($this->organisation, $this->office, $this->holder, $this->from, $this->statutesRef, $this->namingDecisionRef);
    }
}
