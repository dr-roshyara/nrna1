<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 aggregate (plan v4.1 §4.1; D-369, D-374, D-377, D-379): an organisation's time-zone history.
 *
 * - The first setting is effective from its establishment instant, which the application takes from its clock
 *   (never from a caller): no answer exists before it (D-374).
 * - A later setting (domain method only; EP-01 has NO change command, D-377) takes effect no earlier than its
 *   recording instant, strictly after the last setting, and carries a reason (D-379). Nothing is rewritten.
 * - Independent of `EstablishedExistence`: no rule spans the two (C-2).
 *
 * Immutable: `change` returns a new history.
 */
final readonly class OrganisationTimeZone
{
    /** @param non-empty-list<TimeZoneSetting> $settings ordered by strictly increasing effectiveFrom */
    private function __construct(private TenantId $organisation, private array $settings)
    {
    }

    public static function establish(TenantId $organisation, ZoneId $zone, ActorId $actor, Instant $at): self
    {
        return new self($organisation, [new TimeZoneSetting($zone, $at, null, $actor, $at)]);
    }

    public function change(ZoneId $zone, Instant $effectiveFrom, string $reason, ActorId $actor, Instant $at): self
    {
        if (trim($reason) === '') {
            throw new TimeZoneChangeRefused('A time-zone change carries a reason (D-379).');
        }
        if ($effectiveFrom->isBefore($at)) {
            throw new TimeZoneChangeRefused('A time-zone change takes effect no earlier than it is recorded (D-379).');
        }
        $last = $this->settings[array_key_last($this->settings)];
        if (!$last->effectiveFrom->isBefore($effectiveFrom)) {
            throw new TimeZoneChangeRefused('A time-zone change takes effect strictly after the last setting (D-379).');
        }

        return new self($this->organisation, [...$this->settings, new TimeZoneSetting($zone, $effectiveFrom, trim($reason), $actor, $at)]);
    }

    /** The setting in force at $t (the latest effectiveFrom ≤ t), or null before the first setting (D-374). */
    public function settingAt(Instant $t): ?TimeZoneSetting
    {
        $found = null;
        foreach ($this->settings as $setting) {
            if ($t->isBefore($setting->effectiveFrom)) {
                break;
            }
            $found = $setting;
        }

        return $found;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    /** @return non-empty-list<TimeZoneSetting> */
    public function settings(): array
    {
        return $this->settings;
    }
}
