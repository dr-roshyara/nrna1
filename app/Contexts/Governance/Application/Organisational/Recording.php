<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Builds the recording-authority question every recording command asks (S3-1b). */
final class Recording
{
    public static function request(TenantId $organisation, string $recorder, string $recordingAuthority, int $recordedOn, RecordingAct $act, string $key): RecordingRequest
    {
        return new RecordingRequest($organisation, PersonRef::fromString($recorder), PositionId::fromString($recordingAuthority), Day::of($recordedOn), $act,
            IdempotencyKey::fromString($key));
    }

    /** @param array<string, mixed> $fields the command's public fields */
    public static function fingerprint(string $command, array $fields): string
    {
        unset($fields['idempotencyKey']);

        return $command . ':' . hash('sha256', json_encode($fields, JSON_THROW_ON_ERROR));
    }
}
