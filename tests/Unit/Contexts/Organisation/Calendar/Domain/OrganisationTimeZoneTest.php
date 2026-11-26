<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Domain;

use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\TimeZoneChangeRefused;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;

/** The time-zone history aggregate (plan v4.1 §4.1, §7; D-369, D-374, D-379). */
final class OrganisationTimeZoneTest extends TestCase
{
    private function established(): OrganisationTimeZone
    {
        return OrganisationTimeZone::establish(F::orgA(), ZoneId::fromString('Test/Plus00'), F::registrar(), F::at('2026-01-10T12:00:00Z'));
    }

    public function test_the_first_setting_is_effective_from_its_establishment_instant(): void
    {
        $tz = $this->established();
        $first = $tz->settings()[0];

        $this->assertTrue($first->effectiveFrom->equals(F::at('2026-01-10T12:00:00Z')));
        $this->assertTrue($first->recordedAt->equals(F::at('2026-01-10T12:00:00Z')));
        $this->assertNull($first->reason);
        $this->assertSame('Test/Plus00', $first->zoneId->value());
        $this->assertTrue($tz->organisation()->equals(F::orgA()));
    }

    public function test_no_setting_applies_before_the_establishment_instant_and_the_boundary_is_inclusive(): void
    {
        $tz = $this->established();
        $t1 = F::micros('2026-01-10T12:00:00Z');

        $this->assertNull($tz->settingAt(\App\Contexts\Organisation\Domain\Calendar\Instant::fromEpochMicros($t1 - 1)), 'D-374');
        $this->assertSame('Test/Plus00', $tz->settingAt(\App\Contexts\Organisation\Domain\Calendar\Instant::fromEpochMicros($t1))?->zoneId->value());
    }

    public function test_a_later_setting_applies_from_its_effective_instant_and_earlier_answers_keep_the_first(): void
    {
        $tz = $this->established()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T23:30:00Z'), 'moved office', F::registrar(), F::at('2026-02-01T09:00:00Z'));
        $t2 = F::micros('2026-03-01T23:30:00Z');

        $this->assertSame('Test/Plus00', $tz->settingAt(\App\Contexts\Organisation\Domain\Calendar\Instant::fromEpochMicros($t2 - 1))?->zoneId->value());
        $this->assertSame('Test/Plus02', $tz->settingAt(\App\Contexts\Organisation\Domain\Calendar\Instant::fromEpochMicros($t2))?->zoneId->value());
        $this->assertSame('Test/Plus02', $tz->settingAt(F::at('2027-01-01T00:00:00Z'))?->zoneId->value());
        $this->assertCount(2, $tz->settings());
        $this->assertSame('moved office', $tz->settings()[1]->reason);
        $this->assertTrue($tz->settings()[0]->effectiveFrom->equals(F::at('2026-01-10T12:00:00Z')), 'S1 is never rewritten');
    }

    public function test_change_returns_a_new_history_and_leaves_the_original_untouched(): void
    {
        $original = $this->established();
        $original->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T00:00:00Z'), 'reason', F::registrar(), F::at('2026-02-01T00:00:00Z'));

        $this->assertCount(1, $original->settings());
    }

    public function test_a_back_dated_change_is_refused(): void
    {
        $this->expectException(TimeZoneChangeRefused::class);
        $this->established()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-02-01T08:59:59Z'), 'reason', F::registrar(), F::at('2026-02-01T09:00:00Z'));
    }

    public function test_a_change_without_a_reason_is_refused(): void
    {
        $this->expectException(TimeZoneChangeRefused::class);
        $this->established()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T00:00:00Z'), '   ', F::registrar(), F::at('2026-02-01T09:00:00Z'));
    }

    public function test_a_change_effective_exactly_at_the_last_setting_is_refused(): void
    {
        $this->expectException(TimeZoneChangeRefused::class);
        // recorded at the same instant as the establishment, effective at exactly the last effectiveFrom (F-3 e)
        $this->established()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-01-10T12:00:00Z'), 'reason', F::registrar(), F::at('2026-01-10T12:00:00Z'));
    }

    public function test_a_change_effective_before_the_last_setting_is_refused(): void
    {
        $tz = $this->established()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-06-01T00:00:00Z'), 'scheduled', F::registrar(), F::at('2026-02-01T00:00:00Z'));

        $this->expectException(TimeZoneChangeRefused::class);
        $tz->change(ZoneId::fromString('Test/Minus05'), F::at('2026-05-01T00:00:00Z'), 'earlier', F::registrar(), F::at('2026-03-01T00:00:00Z'));
    }
}
