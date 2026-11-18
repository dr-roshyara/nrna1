<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * The kinds of competence evaluation a Resolution part can carry (D-157 GTS §3; Governance completion §3.1).
 * "Not established" is not a recorded evaluation: it means nothing was recorded, so it never appears on a part.
 */
enum CompetenceKind: string
{
    case WorkedOut = 'worked-out';
    case Asserted = 'asserted';
    case GapDeclared = 'gap-declared';        // D-65
    case Contradiction = 'contradiction';     // D-70
}
