<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Application;

use App\Contexts\Organisation\Application\Calendar\AlreadyRecorded;
use App\Contexts\Organisation\Application\Calendar\ConcurrentChange;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;

/**
 * The repository ports' write-conflict contracts (plan v4.1 §4.3, §13 #15; F-1), run against the P1 doubles so the
 * handler tests rely on doubles that behave as the ports promise. P2's PostgreSQL adapters must meet the same contract.
 */
final class RepositoryContractTest extends TestCase
{
    private static function timeZone(string $zone = 'Test/Plus00'): OrganisationTimeZone
    {
        return OrganisationTimeZone::establish(F::orgA(), ZoneId::fromString($zone), F::registrar(), F::at('2026-01-10T12:00:00Z'));
    }

    private static function existence(int $year): EstablishedExistence
    {
        return EstablishedExistence::record(F::orgA(), CalendarDate::of($year, 1, 1), EstablishmentBasis::ExistenceEstablished, [EvidenceRef::fromString("doc-$year")], ConflictDeclaration::noneKnown(), F::registrar(), F::at('2026-01-10T12:00:00Z'));
    }

    public function test_time_zone_create_then_versioned_update_increments_the_version(): void
    {
        $repo = new InMemoryOrganisationTimeZoneRepository();
        $repo->save(self::timeZone(), null);
        $this->assertSame(1, $repo->find(F::orgA())?->version);

        $changed = self::timeZone()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T00:00:00Z'), 'reason', F::registrar(), F::at('2026-02-01T00:00:00Z'));
        $repo->save($changed, 1);
        $this->assertSame(2, $repo->find(F::orgA())?->version);
        $this->assertCount(2, $repo->find(F::orgA())?->timeZone->settings() ?? []);
    }

    public function test_time_zone_create_when_one_exists_is_a_concurrent_change(): void
    {
        $repo = new InMemoryOrganisationTimeZoneRepository();
        $repo->save(self::timeZone('Test/Plus00'), null);

        $this->expectException(ConcurrentChange::class);
        $repo->save(self::timeZone('Test/Plus02'), null);
    }

    public function test_time_zone_save_with_a_stale_version_is_a_concurrent_change_and_keeps_the_stored_history(): void
    {
        $repo = new InMemoryOrganisationTimeZoneRepository();
        $repo->save(self::timeZone(), null);
        $changed = self::timeZone()->change(ZoneId::fromString('Test/Plus02'), F::at('2026-03-01T00:00:00Z'), 'reason', F::registrar(), F::at('2026-02-01T00:00:00Z'));
        $repo->save($changed, 1);

        try {
            $repo->save($changed, 1);
            $this->fail('a stale version must be refused');
        } catch (ConcurrentChange) {
            $this->assertSame(2, $repo->find(F::orgA())?->version);
        }
    }

    public function test_existence_add_when_a_record_exists_is_already_recorded_and_never_overwrites(): void
    {
        $repo = new InMemoryEstablishedExistenceRepository();
        $first = self::existence(2001);
        $repo->add($first);

        try {
            $repo->add(self::existence(1990));
            $this->fail('a second add must be refused');
        } catch (AlreadyRecorded) {
            $this->assertSame($first, $repo->find(F::orgA()));
        }
    }
}
