<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (D-388; plan Rev 2.1 §5.1): a row's validation outcome. "Already recorded" is not a validation outcome: S-4 decides
 * it at execution (D-440 (1)). The string values are fingerprinted in the snapshot — never rename them.
 */
enum OutcomeKind: string
{
    case Importable = 'importable';
    case ImportableProjectedLapsed = 'importable-projected-lapsed';
    case Held = 'held';
    case Refused = 'refused';

    public function isImportable(): bool
    {
        return $this === self::Importable || $this === self::ImportableProjectedLapsed;
    }
}
