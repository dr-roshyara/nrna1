<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Domain;

use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\PersonRecordRefused;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/** S3I-2 (D-447): the registrar's recording key is reserved for adoption; recording never takes it. */
final class ReservedRecordingKeyTest extends TestCase
{
    public function test_recording_refuses_the_registrars_reserved_key(): void
    {
        $this->expectException(PersonRecordRefused::class);
        PersonRecord::record(TenantId::fromString('aaaaaaaa-1111-4111-8111-111111111111'), PersonEntry::fromString('person:1'),
            RecordingKey::fromString(PersonRecord::REGISTRAR_RECORDING_KEY), null, null, null, null);
    }
}
