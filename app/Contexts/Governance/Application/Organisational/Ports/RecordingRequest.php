<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * "May this person, under this recording office, record this act on this day?" Recording happens on `recordedOn`;
 * the fact recorded may be older (e.g. from the last congress minutes, D-148).
 */
final readonly class RecordingRequest
{
    public function __construct(
        public TenantId $organisation,
        public PersonRef $recorder,
        public PositionId $recordingAuthority,
        public Day $recordedOn,
        public RecordingAct $act,
        public IdempotencyKey $idempotencyKey,
    ) {
    }
}
