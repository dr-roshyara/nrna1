<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Domain;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\InvalidCalendarValue;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;

/** The established-existence fact (plan v4.1 §4.2; D-371, D-372, D-373). Shape only: no evidence is judged. */
final class EstablishedExistenceTest extends TestCase
{
    public function test_it_records_the_date_basis_references_declaration_actor_and_instant_as_given(): void
    {
        $e = EstablishedExistence::record(
            F::orgA(),
            CalendarDate::of(2001, 6, 5),
            EstablishmentBasis::ExistenceEstablished,
            [EvidenceRef::fromString('minutes-2001-06-05')],
            ConflictDeclaration::known(EvidenceRef::fromString('letter-1999')),
            F::registrar(),
            F::at('2026-01-10T12:00:00Z'),
        );

        $this->assertTrue($e->organisation()->equals(F::orgA()));
        $this->assertTrue($e->date()->equals(CalendarDate::of(2001, 6, 5)));
        $this->assertSame(EstablishmentBasis::ExistenceEstablished, $e->basis());
        $this->assertSame(['minutes-2001-06-05'], array_map(static fn (EvidenceRef $r): string => $r->value(), $e->supportingRefs()));
        $this->assertSame(['letter-1999'], array_map(static fn (EvidenceRef $r): string => $r->value(), $e->conflictDeclaration()->conflictingRefs()));
        $this->assertTrue($e->recordedBy()->equals(F::registrar()));
        $this->assertTrue($e->recordedAt()->equals(F::at('2026-01-10T12:00:00Z')));
    }

    public function test_the_founding_basis_is_kept_distinct(): void
    {
        $e = EstablishedExistence::record(F::orgA(), CalendarDate::of(1998, 3, 12), EstablishmentBasis::FoundingEstablished, [EvidenceRef::fromString('founding-protocol')], ConflictDeclaration::noneKnown(), F::registrar(), F::at('2026-01-10T12:00:00Z'));

        $this->assertSame(EstablishmentBasis::FoundingEstablished, $e->basis());
        $this->assertFalse($e->conflictDeclaration()->isKnown());
    }

    public function test_without_a_supporting_reference_nothing_is_recorded(): void
    {
        $this->expectException(InvalidCalendarValue::class);
        EstablishedExistence::record(F::orgA(), CalendarDate::of(1998, 3, 12), EstablishmentBasis::FoundingEstablished, [], ConflictDeclaration::noneKnown(), F::registrar(), F::at('2026-01-10T12:00:00Z'));
    }
}
