<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\PersonRecordNumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Application\Import\SubmissionOutcome;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackage;
use App\Contexts\Organisation\Application\Import\SubmitRegisterPackageHandler;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Infrastructure\People\PostgresPersonRecordRepository;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use Tests\Feature\Contexts\Organisation\People\PeoplePostgresTestCase;

/**
 * S-5 Step 3.4 (PBDIGIT-433; D-465; plan `20261201-2042-s5-step3-4-…` T3, T5, T9, T12, T13) on the throwaway cluster
 * only: the holdings read Organisation's OWN person records (S-3) in the routed organisation's own database — through
 * the container binding — and drive the real submission. Synthetic `.test` data only.
 */
final class PostgresNumberHoldingsTest extends PeoplePostgresTestCase
{
    private static function package(string $id, PackageRow ...$rows): RegisterPackage
    {
        return RegisterPackage::submit($id, '2026-11-01', ...$rows);
    }

    private static function row(string $row, ?string $number): PackageRow
    {
        return new PackageRow($row, $number, null, '2020-01-01', '2027-01-01', null);
    }

    public function test_t3_t5_holdings_come_from_the_organisations_own_person_records_through_the_binding(): void
    {
        $this->route(self::A);
        $records = app(PersonRecordRepository::class);
        $records->save(self::person(self::A, 'person:1', 'key-1', 'M-OWN', null, 'pkg-1', 'r-2'), null);
        $records->save(self::person(self::A, 'person:2', 'key-2', 'M-OTHER', null, 'pkg-0', 'r-1'), null);

        $holdings = app(NumberHoldings::class);
        self::assertInstanceOf(PersonRecordNumberHoldings::class, $holdings);
        self::assertSame(
            ['M-OTHER' => NumberHolding::OtherRecord, 'M-OWN' => NumberHolding::OwnRecord],
            $holdings->of(self::org(self::A), self::package('pkg-1', self::row('r-1', 'M-OTHER'), self::row('r-2', 'M-OWN'), self::row('r-3', 'M-FREE'))),
        );
    }

    public function test_t12_holdings_are_isolated_by_organisation_and_routing(): void
    {
        $this->route(self::B);
        app(PersonRecordRepository::class)->save(self::person(self::B, 'person:1', 'key-1', 'M-1', null, 'pkg-0', 'r-1'), null);

        $this->route(self::A);
        self::assertSame([], app(NumberHoldings::class)->of(self::org(self::A), self::package('pkg-1', self::row('r-1', 'M-1'))),
            "B's record is invisible to A");
        try {
            app(NumberHoldings::class)->of(self::org(self::B), self::package('pkg-1', self::row('r-1', 'M-1')));
            self::fail('holdings were read for an organisation that is not routed');
        } catch (NotTheRoutedOrganisation) {
        }
    }

    public function test_t9_an_unreachable_person_store_propagates_and_is_never_held_by_nobody(): void
    {
        $holdings = new PersonRecordNumberHoldings(new PostgresPersonRecordRepository($this->unreachable('s5_holdings_unreachable')));
        try {
            $holdings->of(self::org(self::A), self::package('pkg-1', self::row('r-1', 'M-1')));
            self::fail('an unreachable person store answered');
        } catch (PersonStoreUnavailable $e) {
            self::assertNotNull($e->getPrevious());
        }
    }

    public function test_t13_the_real_submission_holds_a_number_of_another_record_and_imports_its_own(): void
    {
        $this->route(self::A);
        $records = app(PersonRecordRepository::class);
        $records->save(self::person(self::A, 'person:1', 'key-1', 'M-OTHER', null, 'pkg-0', 'r-1'), null);
        $records->save(self::person(self::A, 'person:2', 'key-2', 'M-OWN', null, 'pkg-1', 'r-2'), null);

        $handler = new SubmitRegisterPackageHandler(app(ImportStore::class), app(NumberHoldings::class), app(PackageFingerprint::class));
        $receipt = $handler->handle(new SubmitRegisterPackage(self::org(self::A), 'pkg-1', '2026-11-01', 'snap-1',
            self::row('r-1', 'M-OTHER'), self::row('r-2', 'M-OWN'), self::row('r-3', 'M-FREE')));
        self::assertSame(SubmissionOutcome::Submitted, $receipt->outcome);

        $outcomes = [];
        foreach (app(ImportStore::class)->find(self::org(self::A), 'pkg-1')->snapshot->outcomes() as $o) {
            /** @var RowOutcome $o */
            $outcomes[$o->row] = [$o->kind->value, $o->reason];
        }
        self::assertSame(['held', 'number-already-held'], $outcomes['r-1'], 'rule 6: held by a record not created from (pkg-1, r-1)');
        self::assertSame(['importable', null], $outcomes['r-2'], 'rule 7: its own record');
        self::assertSame(['importable', null], $outcomes['r-3'], 'held by nobody');
    }
}
