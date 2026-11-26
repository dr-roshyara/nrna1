<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 command (plan v4.1 §4.2, §5; D-371, D-372, D-373): the founding registrar's determination of established
 * existence. It carries NO instant, and no field for a period, a year alone or a joining date.
 *
 * - `basis`: 'founding-established' | 'existence-established' (null or anything else → InvalidShape).
 * - `conflictDeclaration`: 'none-known' | 'known' (required; 'known' needs at least one conflicting reference).
 */
final readonly class RecordEstablishedExistence
{
    /**
     * @param list<string> $supportingRefs
     * @param list<string> $conflictingRefs
     */
    public function __construct(
        public TenantId $organisation,
        public ActorId $actor,
        public int $year,
        public int $month,
        public int $day,
        public ?string $basis,
        public array $supportingRefs,
        public ?string $conflictDeclaration,
        public array $conflictingRefs,
    ) {
    }
}
