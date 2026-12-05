<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use Psr\Log\LoggerInterface;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, §6 A; D-239, D-375, R2-3): the time-zone rules from PHP's installed IANA tzdb.
 *
 * - A zone is known when its identifier is one the installed tzdb lists (exact text; deprecated links included) AND
 *   `\DateTimeZone` constructs it (PBDIGIT-430, D-499: listed non-zone entries such as `leapseconds` are not zones).
 *   Offset texts ("+02:00") and made-up names are not zones. No default zone, no UTC substitute. Note (review P2-10 b):
 *   the tzdb itself lists some fixed-offset zones (e.g. `Etc/GMT+2`, `EST`); they are valid IANA identifiers and are
 *   accepted as such — choosing one is the recorder's decision, not a default.
 * - `localDateOf` throws `ZoneRulesUnusable` (and writes ONE operator warning, here in Infrastructure) when the zone is
 *   no longer in the installed tzdb (e.g. removed by an upgrade) or the local year falls outside 1 … 9999.
 *   `isKnown` never warns: a mistyped id at the establish step is an ordinary refusal, not an operational fault.
 * - The tzdb version is the one PHP ships (`timezone_version_get()`); it is recorded in the slice evidence.
 */
final class PhpIanaZoneRules implements ZoneRules
{
    /** @var array<string, true>|null */
    private ?array $known = null;

    public function __construct(private readonly LoggerInterface $log)
    {
    }

    public function isKnown(ZoneId $zone): bool
    {
        $this->known ??= array_fill_keys(array_filter(\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC), self::constructs(...)), true);

        return isset($this->known[$zone->value()]);
    }

    /** PBDIGIT-430: the listing can name tzdb files that are not zones (e.g. `leapseconds`, `tzdata.zi`); they are not known. */
    private static function constructs(string $id): bool
    {
        try {
            new \DateTimeZone($id);

            return true;
        } catch (\DateInvalidTimeZoneException) {
            return false;
        }
    }

    public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate
    {
        if (!$this->isKnown($zone)) {
            $this->unusable($zone, 'the zone is not in the installed tzdb');
        }

        $micros = $instant->epochMicros();
        $seconds = intdiv($micros, 1_000_000) - ($micros % 1_000_000 < 0 ? 1 : 0);   // floor, also before 1970
        $local = (new \DateTimeImmutable('@' . $seconds))->setTimezone(new \DateTimeZone($zone->value()));
        $year = (int) $local->format('Y');
        if ($year < 1 || $year > 9999) {
            $this->unusable($zone, "the local year {$year} is outside 1 … 9999");
        }

        return CalendarDate::of($year, (int) $local->format('n'), (int) $local->format('j'));
    }

    private function unusable(ZoneId $zone, string $reason): never
    {
        $this->log->warning('organisation.calendar.zone_rules_unusable', ['zone_id' => $zone->value(), 'reason' => $reason, 'tzdb' => timezone_version_get()]);

        throw new ZoneRulesUnusable("Zone {$zone->value()}: {$reason}.");
    }
}
