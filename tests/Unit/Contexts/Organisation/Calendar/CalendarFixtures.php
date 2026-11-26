<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Shared test data (named as test data; never evidence). */
final class CalendarFixtures
{
    public const ORG_A = 'aaaaaaaa-1111-4111-8111-111111111111';
    public const ORG_B = 'bbbbbbbb-2222-4222-8222-222222222222';

    public static function orgA(): TenantId
    {
        return TenantId::fromString(self::ORG_A);
    }

    public static function orgB(): TenantId
    {
        return TenantId::fromString(self::ORG_B);
    }

    public static function registrar(): ActorId
    {
        return ActorId::fromString('test-actor-registrar');
    }

    /** An instant from an ISO-8601 UTC text (test convenience only). */
    public static function at(string $isoUtc): Instant
    {
        return Instant::fromEpochMicros(self::micros($isoUtc));
    }

    public static function micros(string $isoUtc): int
    {
        return (new \DateTimeImmutable($isoUtc, new \DateTimeZone('UTC')))->getTimestamp() * 1_000_000;
    }
}
