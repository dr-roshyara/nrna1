<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Audience;

use App\Contexts\Membership\Application\Organisational\CoverageKnownAt;
use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Application\Organisational\Ports\LedgerBoundaryPort;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipSourceOfTruthPort;
use App\Contexts\Membership\Application\Organisational\Ports\WorkingOrganisationPort;
use App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageInterval;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant as MembershipInstant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Organisation\Application\Audience\Ports\CoverageSpan;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageReading;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoverageRefusal;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Infrastructure\Audience\MembershipCoverageAdapter;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Doubles\InMemoryMemberRepository;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5 "The adapter"; D-536 Q-3, Q-A; D-539): Organisation's single adapter onto
 * Membership's published C2 `CoverageKnownAt`. The REAL C2 runs over Membership's in-memory doubles, so the mapping is
 * checked against what C2 itself states:
 * - C2's answer becomes Organisation's own types; no Membership type crosses the port;
 * - the Instant translation is the identity (both are epoch microseconds), pinned at the boundary τ = closedThrough;
 * - all three C2 refusals map one to one; a refusal is never an empty list (K-5);
 * - anything C2 throws propagates unconverted. Synthetic data only.
 */
final class MembershipCoverageAdapterTest extends TestCase
{
    private const ORG = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const ADA = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
    private const NOBODY = 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';

    private ?int $closed = 5_000;
    private bool $ledger = true;
    private ?string $working = self::ORG;
    private ?\Throwable $boundaryThrows = null;
    /** @var list<int> */
    private array $readings = [];
    private InMemoryMemberRepository $members;

    protected function setUp(): void
    {
        $this->members = new InMemoryMemberRepository(fn (): int => array_shift($this->readings) ?? throw new \LogicException('unexpected reading'));
        $t = TenantId::fromString(self::ORG);
        // Ada: admitted effective day 20 000 (2024-10-04) with a term to day 20 365; suspended days 20 100 … 20 120. Recorded at 100 and 200.
        $m = $this->members->create($t, MemberId::fromString('M-ADA'), PersonRef::fromString(self::ADA))->member();
        $this->readings = [100];
        $this->members->append($t, $m->id(), $m->decideAdmit(FactId::fromString('A1'), TimePoint::of(20_000), TimePoint::of(20_000), TimePoint::of(20_365),
            Provenance::decision('registrar', null, 'decl-fixture')), IdempotencyKey::fromString('k1'), 'fp1');
        $m = $this->members->load($t, $m->id());
        $this->readings = [200];
        $this->members->append($t, $m->id(), $m->decideSuspend(FactId::fromString('S1'), TimePoint::of(20_100), TimePoint::of(20_100), TimePoint::of(20_120),
            Provenance::decision('registrar')), IdempotencyKey::fromString('k2'), 'fp2');
    }

    private function c2(): CoverageKnownAt
    {
        $test = $this;

        return new CoverageKnownAt(
            $this->members,
            new class ($test) implements LedgerBoundaryPort {
                public function __construct(private MembershipCoverageAdapterTest $test) {}
                public function closeOrRead(TenantId $organisation): ?MembershipInstant { return $this->test->boundary(); }
            },
            new class ($test) implements MembershipSourceOfTruthPort {
                public function __construct(private MembershipCoverageAdapterTest $test) {}
                public function isLedger(TenantId $organisation): bool { return $this->test->ledger(); }
            },
            new class ($test) implements WorkingOrganisationPort {
                public function __construct(private MembershipCoverageAdapterTest $test) {}
                public function current(): ?TenantId { return $this->test->working(); }
            },
        );
    }

    public function boundary(): ?MembershipInstant
    {
        if ($this->boundaryThrows !== null) {
            throw $this->boundaryThrows;
        }

        return $this->closed === null ? null : MembershipInstant::of($this->closed);
    }

    public function ledger(): bool { return $this->ledger; }
    public function working(): ?TenantId { return $this->working === null ? null : TenantId::fromString($this->working); }

    private function adapter(): MembershipCoveragePort
    {
        return new MembershipCoverageAdapter($this->c2());
    }

    /** @param list<string> $refs */
    private function read(array $refs, int $tau): MembershipCoverageReading
    {
        return $this->adapter()->byPersonRefs(TenantId::fromString(self::ORG), array_map(static fn (string $r): IssuedPersonRef => IssuedPersonRef::fromString($r), $refs), Instant::fromEpochMicros($tau));
    }

    /** @param list<CoverageSpan> $spans @return list<array{string, ?string}> */
    private static function spans(array $spans): array
    {
        return array_map(static fn (CoverageSpan $s): array => [$s->from, $s->to], $spans);
    }

    /** @param list<CoverageInterval> $intervals @return list<array{string, ?string}> */
    private static function intervals(array $intervals): array
    {
        return array_map(static fn (CoverageInterval $i): array => [$i->from, $i->to], $intervals);
    }

    public function test_k4a1_the_adapter_is_organisations_membership_coverage_port(): void
    {
        $this->assertInstanceOf(MembershipCoveragePort::class, $this->adapter());
    }

    public function test_k4a1_a_complete_answer_maps_every_item_raw_and_in_the_order_asked(): void
    {
        $reading = $this->read([self::NOBODY, self::ADA], 1_000);
        $c2 = $this->c2()->byPersonRefs(TenantId::fromString(self::ORG), [PersonRef::fromString(self::NOBODY), PersonRef::fromString(self::ADA)], MembershipInstant::of(1_000));

        $this->assertTrue($reading->isComplete());
        $this->assertNull($reading->refusal());
        $this->assertSame(5_000, $reading->closedThroughMicros(), 'closedThrough as C2 states it');
        [$nobody, $ada] = $reading->items();
        $this->assertCount(2, $reading->items(), 'one item per reference asked');
        $this->assertSame([self::NOBODY, self::ADA], [$nobody->personRef->value(), $ada->personRef->value()], 'in the order asked');
        $this->assertSame([[], [], []], [$nobody->coverage, $nobody->inForce, $nobody->suspended], 'no membership: the empty item');

        [, $c2Ada] = $c2->items();
        $this->assertSame(self::intervals($c2Ada->coverage), self::spans($ada->coverage), 'coverage raw, exactly as C2 states it');
        $this->assertSame(self::intervals($c2Ada->inForce), self::spans($ada->inForce), 'in force raw');
        $this->assertSame(self::intervals($c2Ada->suspended), self::spans($ada->suspended), 'suspended raw');
        // pinned: the term ends being IN FORCE, not coverage — after it the member is lapsed, inside coverage (M-TDD-01 :205)
        $this->assertSame([['2024-10-04', null]], self::spans($ada->coverage), 'pinned: coverage is open-ended');
        $this->assertSame([['2024-10-04', '2025-10-04']], self::spans($ada->inForce), 'pinned: in force for the term');
        $this->assertSame([['2025-01-12', '2025-02-01']], self::spans($ada->suspended), 'pinned: the suspension, stated separately');
        $this->assertNotSame(self::spans($ada->coverage), self::spans($ada->inForce), 'the three lists are not interchangeable here');
    }

    public function test_k4a1_tau_is_translated_as_the_identity_at_the_boundary(): void
    {
        $atBoundary = $this->read([self::ADA], 5_000);
        $afterBoundary = $this->read([self::ADA], 5_001);

        $this->assertTrue($atBoundary->isComplete(), 'τ = closedThrough is answered: the same microsecond on both sides');
        $this->assertSame(MembershipCoverageRefusal::BoundaryNotClosed, $afterBoundary->refusal(), 'one microsecond later is beyond the boundary');
        $this->assertSame(5_000, $afterBoundary->closedThroughMicros(), 'the boundary refusal carries closedThrough');
    }

    public function test_k4a1_knowledge_before_the_facts_is_the_empty_item(): void
    {
        [$ada] = $this->read([self::ADA], 50)->items();

        $this->assertSame([[], [], []], [$ada->coverage, $ada->inForce, $ada->suspended], 'τ before the recording: not yet known');
    }

    public function test_k4a1_cross_organisation_maps_one_to_one(): void
    {
        $this->working = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';

        $reading = $this->read([self::ADA], 1_000);

        $this->assertSame(MembershipCoverageRefusal::CrossOrganisation, $reading->refusal());
        $this->assertNull($reading->closedThroughMicros());
    }

    public function test_k4a1_no_working_organisation_is_cross_organisation(): void
    {
        $this->working = null;

        $this->assertSame(MembershipCoverageRefusal::CrossOrganisation, $this->read([self::ADA], 1_000)->refusal());
    }

    public function test_k4a1_source_not_ledger_maps_one_to_one(): void
    {
        $this->ledger = false;

        $reading = $this->read([self::ADA], 1_000);

        $this->assertSame(MembershipCoverageRefusal::SourceNotLedger, $reading->refusal());
        $this->assertNull($reading->closedThroughMicros());
    }

    public function test_k4a1_a_boundary_never_closed_is_refused_without_closed_through(): void
    {
        $this->closed = null;

        $reading = $this->read([self::ADA], 1_000);

        $this->assertSame(MembershipCoverageRefusal::BoundaryNotClosed, $reading->refusal());
        $this->assertNull($reading->closedThroughMicros());
    }

    public function test_k4a1_every_c2_refusal_has_exactly_one_organisation_refusal(): void
    {
        $this->assertSame(['BoundaryNotClosed', 'CrossOrganisation', 'SourceNotLedger'],
            self::sortedNames(\App\Contexts\Membership\Application\Organisational\PublishedLanguage\CoverageKnownAtRefusal::cases()));
        $this->assertSame(['BoundaryNotClosed', 'CrossOrganisation', 'SourceNotLedger'], self::sortedNames(MembershipCoverageRefusal::cases()));
    }

    /** @param list<\UnitEnum> $cases @return list<string> */
    private static function sortedNames(array $cases): array
    {
        $names = array_map(static fn (\UnitEnum $c): string => $c->name, $cases);
        sort($names);

        return $names;
    }

    public function test_k4a1_a_refused_reading_never_reads_as_no_members(): void
    {
        $this->ledger = false;
        $reading = $this->read([self::ADA], 1_000);

        $this->assertFalse($reading->isComplete());
        $this->expectException(\LogicException::class);
        $reading->items();
    }

    public function test_k4a1_no_references_is_a_complete_empty_reading(): void
    {
        $reading = $this->read([], 1_000);

        $this->assertTrue($reading->isComplete());
        $this->assertSame([], $reading->items());
    }

    public function test_k4a1_more_than_the_maximum_is_c2s_caller_error_propagated(): void
    {
        $this->assertSame(CoverageKnownAt::MAX_KEYS, MembershipCoveragePort::MAX_REFS, 'the port pages exactly as C2 does');
        $refs = array_map(static fn (int $i): string => sprintf('%032x', $i + 1), range(0, MembershipCoveragePort::MAX_REFS));

        $this->expectException(\InvalidArgumentException::class);
        $this->read($refs, 1_000);
    }

    public function test_k4a1_what_c2_throws_propagates_unconverted(): void
    {
        $failure = new \RuntimeException('the ledger cannot be closed');
        $this->boundaryThrows = $failure;

        try {
            $this->read([self::ADA], 1_000);
            $this->fail('a failure became an answer');
        } catch (\RuntimeException $e) {
            $this->assertSame($failure, $e, 'the same exception, not converted or wrapped');
        }
    }
}
