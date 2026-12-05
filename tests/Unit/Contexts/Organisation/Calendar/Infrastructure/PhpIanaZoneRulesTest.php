<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Infrastructure;

use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\SpyLogger;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, §6 A, §7 P2-1, P2-7; D-239, R2-3): the real IANA zone rules, from PHP's installed tzdb.
 * No default zone and no UTC substitute; an unusable zone or date is a named failure (ZoneRulesUnusable) with one
 * operator warning written here, in Infrastructure; `isKnown` never warns.
 */
final class PhpIanaZoneRulesTest extends TestCase
{
    private SpyLogger $log;
    private PhpIanaZoneRules $rules;

    protected function setUp(): void
    {
        $this->log = new SpyLogger();
        $this->rules = new PhpIanaZoneRules($this->log);
    }

    private function localDate(string $zone, string $isoUtc): string
    {
        $d = $this->rules->localDateOf(ZoneId::fromString($zone), F::at($isoUtc));

        return sprintf('%04d-%02d-%02d', $d->year(), $d->month(), $d->day());
    }

    public function test_a_tzdb_identifier_is_known_and_a_made_up_or_offset_text_is_not(): void
    {
        self::assertTrue($this->rules->isKnown(ZoneId::fromString('Europe/Berlin')));
        self::assertTrue($this->rules->isKnown(ZoneId::fromString('Asia/Kathmandu')));
        self::assertFalse($this->rules->isKnown(ZoneId::fromString('Europe/Atlantis')));
        self::assertFalse($this->rules->isKnown(ZoneId::fromString('+02:00')));
        self::assertFalse($this->rules->isKnown(ZoneId::fromString('europe/berlin')), 'identifiers are exact (no case folding)');
        self::assertSame([], $this->log->records, 'isKnown never writes a warning (R2-3)');
    }

    /**
     * PBDIGIT-430 (D-471, D-499): the tzdb listing can contain entries that are not zones. On PHP 8.5.11 with the
     * system tzdb 2026.3 these are `leapseconds` and `tzdata.zi`, which `\DateTimeZone` refuses. They are not known zones.
     */
    public function test_a_listed_tzdb_entry_that_is_not_a_zone_is_not_known(): void
    {
        $listed = \DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC);
        $known = array_values(array_filter($listed, fn (string $id): bool => $this->rules->isKnown(ZoneId::fromString($id))));
        $notConstructible = array_values(array_filter($known, static function (string $id): bool {
            try {
                new \DateTimeZone($id);

                return false;
            } catch (\Exception) {
                return true;
            }
        }));

        self::assertSame([], $notConstructible, 'every known id must be a zone \DateTimeZone constructs');
        foreach (['leapseconds', 'tzdata.zi'] as $entry) {
            self::assertFalse($this->rules->isKnown(ZoneId::fromString($entry)), $entry);
        }
        self::assertTrue($this->rules->isKnown(ZoneId::fromString('Etc/GMT+12')), 'D-452 Q-E2: the authority-day zone stays known');
        self::assertTrue($this->rules->isKnown(ZoneId::fromString('US/Pacific')), 'deprecated links stay known');
        self::assertSame([], $this->log->records, 'isKnown never writes a warning (R2-3)');
    }

    public function test_a_listed_entry_that_is_not_a_zone_is_unusable_by_name_with_one_operator_warning(): void
    {
        try {
            $this->rules->localDateOf(ZoneId::fromString('leapseconds'), F::at('2026-01-14T12:00:00Z'));
            self::fail('expected ZoneRulesUnusable');
        } catch (ZoneRulesUnusable) {
        }

        self::assertCount(1, $this->log->records);
        self::assertSame('leapseconds', $this->log->records[0][2]['zone_id'] ?? null);
    }

    public function test_the_local_date_follows_the_zone_not_utc(): void
    {
        self::assertSame('2026-01-15', $this->localDate('Asia/Kathmandu', '2026-01-14T18:15:00Z'));   // UTC+05:45 → next day
        self::assertSame('2026-01-14', $this->localDate('Asia/Kathmandu', '2026-01-14T18:14:00Z'));
        self::assertSame('2026-01-14', $this->localDate('America/New_York', '2026-01-15T04:59:00Z'));   // UTC-05:00 → previous day
    }

    public function test_daylight_saving_changes_the_local_midnight(): void
    {
        // Europe/Berlin: UTC+1 in winter, UTC+2 in summer (2026-03-29 … 2026-10-25)
        self::assertSame('2026-07-01', $this->localDate('Europe/Berlin', '2026-06-30T22:00:00Z'));   // 00:00 CEST
        self::assertSame('2026-06-30', $this->localDate('Europe/Berlin', '2026-06-30T21:59:00Z'));
        self::assertSame('2026-01-01', $this->localDate('Europe/Berlin', '2025-12-31T23:00:00Z'));   // 00:00 CET
        self::assertSame('2025-12-31', $this->localDate('Europe/Berlin', '2025-12-31T22:59:00Z'));
    }

    public function test_the_date_line_gives_different_dates_for_the_same_instant(): void
    {
        self::assertSame('2026-06-02', $this->localDate('Pacific/Kiritimati', '2026-06-01T12:00:00Z'));   // UTC+14
        self::assertSame('2026-06-01', $this->localDate('Pacific/Pago_Pago', '2026-06-01T12:00:00Z'));    // UTC-11
    }

    public function test_microseconds_before_the_epoch_are_floored_not_truncated(): void
    {
        $d = $this->rules->localDateOf(ZoneId::fromString('UTC'), Instant::fromEpochMicros(-1));

        self::assertSame([1969, 12, 31], [$d->year(), $d->month(), $d->day()]);
    }

    public function test_a_zone_no_longer_in_the_installed_tzdb_is_unusable_with_one_operator_warning(): void
    {
        try {
            $this->rules->localDateOf(ZoneId::fromString('Europe/Atlantis'), F::at('2026-01-14T12:00:00Z'));
            self::fail('expected ZoneRulesUnusable');
        } catch (ZoneRulesUnusable) {
        }

        self::assertCount(1, $this->log->records);
        self::assertSame('warning', $this->log->records[0][0]);
        self::assertSame('Europe/Atlantis', $this->log->records[0][2]['zone_id'] ?? null);
    }

    public function test_a_local_year_outside_1_to_9999_is_unusable_with_one_operator_warning(): void
    {
        $this->expectException(ZoneRulesUnusable::class);
        try {
            $this->rules->localDateOf(ZoneId::fromString('UTC'), Instant::fromEpochMicros(253_402_300_800 * 1_000_000));   // 10000-01-01
        } finally {
            self::assertCount(1, $this->log->records);
        }
    }
}
