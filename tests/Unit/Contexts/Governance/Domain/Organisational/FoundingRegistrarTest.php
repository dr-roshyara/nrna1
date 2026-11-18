<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrarRecorded;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S3-1b (D-297; D-148; GTS §5): the founding registrar is recorded FROM EVIDENCE (the filed statutes and the competent
 * body's decision naming the registrar), so it can be challenged. Recording it creates no authority.
 */
final class FoundingRegistrarTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';

    private static function make(string $statutes = 'doc:statutes-v3', string $naming = 'doc:minutes-congress-2026'): FoundingRegistrar
    {
        return FoundingRegistrar::recordFromEvidence(TenantId::fromString(self::ORG), PositionId::fromString('registrar'),
            PersonRef::fromString('P-7'), Day::of(100), $statutes, $naming);
    }

    public function test_it_keeps_who_which_office_from_when_and_both_pieces_of_evidence(): void
    {
        $r = self::make();

        $this->assertSame(['registrar', 'P-7', 100, 'doc:statutes-v3', 'doc:minutes-congress-2026'],
            [$r->office->value(), $r->holder->value(), $r->from->ordinal(), $r->statutesRef, $r->namingDecisionRef]);
        $this->assertTrue($r->organisation->equals(TenantId::fromString(self::ORG)));
    }

    public function test_it_cannot_exist_without_its_evidence(): void
    {
        foreach ([[' ', 'doc:minutes'], ['doc:statutes', ' ']] as [$statutes, $naming]) {
            try {
                self::make($statutes, $naming);
                $this->fail('a founding registrar without evidence was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_its_event_carries_the_evidence_so_it_can_be_challenged(): void
    {
        $event = self::make()->recordedEvent();

        $this->assertInstanceOf(FoundingRegistrarRecorded::class, $event);
        $this->assertSame(['registrar', 'P-7', 100, 'doc:statutes-v3', 'doc:minutes-congress-2026'],
            [$event->office->value(), $event->holder->value(), $event->from->ordinal(), $event->statutesRef, $event->namingDecisionRef]);
    }
}
