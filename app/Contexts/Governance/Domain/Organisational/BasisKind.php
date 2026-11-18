<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Why a Governance fact holds (D-157 GTS §6.1; D-148 registrar records; D-145 rule effects). */
enum BasisKind: string
{
    case ResolutionPart = 'resolution-part';
    case RuleEffect = 'rule-effect';
    case RegistrarRecord = 'registrar-record';
}
