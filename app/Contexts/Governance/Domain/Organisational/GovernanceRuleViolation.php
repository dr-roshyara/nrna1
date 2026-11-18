<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-294): an act that would break a Governance invariant. Nothing changes when it is thrown. */
final class GovernanceRuleViolation extends \DomainException
{
    public function __construct(public readonly Violation $violation, string $detail = '')
    {
        parent::__construct($violation->value . ($detail === '' ? '' : ": {$detail}"));
    }
}
