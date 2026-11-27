<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\ConcurrentChange;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\TimeZoneSetting;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, §6 A; I-3, I-5; the P1 port contract): an organisation's time-zone history in ITS OWN
 * database (`org_calendar_time_zones`, `org_calendar_time_zone_settings`), on the connection it is given.
 *
 * - `save($tz, null)` creates (version 1); a history that already exists → ConcurrentChange (primary key).
 * - `save($tz, $v)` advances the version from $v to $v+1 by compare-and-set; a stale $v → ConcurrentChange. Only the
 *   settings beyond the stored ones are inserted, and only when the stored ones are exactly the aggregate's first ones;
 *   otherwise ConcurrentChange and nothing is written (nothing is ever rewritten; the database refuses it too).
 * - `find` rebuilds the aggregate by replaying its own factories (`establish`, then `change` per later setting), so the
 *   domain's rules re-check every stored row; a stored history they reject is reported as `CalendarStoreUnavailable`
 *   (fail closed), never repaired or defaulted.
 * - Any other database failure → `CalendarStoreUnavailable`; a write runs in one transaction, so nothing partial stays.
 */
final class PostgresOrganisationTimeZoneRepository implements OrganisationTimeZoneRepository
{
    public function __construct(private readonly Connection $db)
    {
    }

    public function find(TenantId $organisation): ?VersionedTimeZone
    {
        try {
            $head = $this->db->selectOne('SELECT version FROM org_calendar_time_zones WHERE organisation_id = ?', [$organisation->value()]);
            if ($head === null) {
                return null;
            }
            $rows = $this->settingRows($organisation);
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The time-zone store cannot be read.', 0, $e);
        }

        return new VersionedTimeZone($this->rebuild($organisation, $rows), (int) $head->version);
    }

    public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
    {
        try {
            $this->db->transaction(function () use ($timeZone, $expectedVersion): void {
                $organisation = $timeZone->organisation()->value();
                if ($expectedVersion === null) {
                    $this->db->insert('INSERT INTO org_calendar_time_zones (organisation_id, version) VALUES (?, 1)', [$organisation]);
                    $this->insertSettings($organisation, $timeZone->settings(), 0);

                    return;
                }
                $advanced = $this->db->update(
                    'UPDATE org_calendar_time_zones SET version = version + 1 WHERE organisation_id = ? AND version = ?',
                    [$organisation, $expectedVersion],
                );
                if ($advanced !== 1) {
                    throw new ConcurrentChange('stale version: the time-zone history changed since it was read');
                }
                $stored = $this->settingRows($timeZone->organisation());
                $settings = $timeZone->settings();
                if (count($stored) > count($settings)) {
                    throw new ConcurrentChange('the stored history is longer than the one being saved');
                }
                foreach ($stored as $i => $row) {
                    if (!self::sameSetting($row, $settings[$i])) {
                        throw new ConcurrentChange('the stored history differs from the one being saved; nothing is rewritten');
                    }
                }
                $this->insertSettings($organisation, $settings, count($stored));
            });
        } catch (ConcurrentChange $e) {
            throw $e;
        } catch (QueryException $e) {
            if (self::state($e) === '23505') {
                throw new ConcurrentChange('a time-zone history already exists for this organisation', 0, $e);
            }
            throw new CalendarStoreUnavailable('The time-zone store cannot be written.', 0, $e);
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The time-zone store cannot be written.', 0, $e);
        }
    }

    /** @return list<object> */
    private function settingRows(TenantId $organisation): array
    {
        return $this->db->select(
            'SELECT seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us FROM org_calendar_time_zone_settings WHERE organisation_id = ? ORDER BY seq',
            [$organisation->value()],
        );
    }

    /** @param list<TimeZoneSetting> $settings */
    private function insertSettings(string $organisation, array $settings, int $from): void
    {
        foreach (array_slice($settings, $from) as $offset => $s) {
            $this->db->insert(
                'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$organisation, $from + $offset + 1, $s->zoneId->value(), $s->effectiveFrom->epochMicros(), $s->reason, $s->recordedBy->value(), $s->recordedAt->epochMicros()],
            );
        }
    }

    /** @param list<object> $rows */
    private function rebuild(TenantId $organisation, array $rows): OrganisationTimeZone
    {
        try {
            if ($rows === []) {
                throw new \UnexpectedValueException('a time-zone history without settings');
            }
            $first = array_shift($rows);
            if ((int) $first->seq !== 1 || $first->reason !== null || (int) $first->effective_from_us !== (int) $first->recorded_at_us) {
                throw new \UnexpectedValueException('the first stored setting is not an establishment');
            }
            $tz = OrganisationTimeZone::establish($organisation, ZoneId::fromString($first->zone_id), ActorId::fromString($first->recorded_by), Instant::fromEpochMicros((int) $first->recorded_at_us));
            foreach ($rows as $row) {
                $tz = $tz->change(
                    ZoneId::fromString($row->zone_id),
                    Instant::fromEpochMicros((int) $row->effective_from_us),
                    (string) $row->reason,
                    ActorId::fromString($row->recorded_by),
                    Instant::fromEpochMicros((int) $row->recorded_at_us),
                );
            }

            return $tz;
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The stored time-zone history does not satisfy the calendar rules.', 0, $e);
        }
    }

    private static function sameSetting(object $row, TimeZoneSetting $s): bool
    {
        return $row->zone_id === $s->zoneId->value()
            && (int) $row->effective_from_us === $s->effectiveFrom->epochMicros()
            && $row->reason === $s->reason
            && $row->recorded_by === $s->recordedBy->value()
            && (int) $row->recorded_at_us === $s->recordedAt->epochMicros();
    }

    private static function state(QueryException $e): string
    {
        return (string) ($e->errorInfo[0] ?? $e->getCode());
    }
}
