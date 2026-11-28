<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;

/**
 * S-2a-2 (plan docs/plans/20261126-2255-…, rev 6): shared fixtures for the G-4 read side, the lookup (C-1) and the
 * `record-attested-membership` authority answer (C-2).
 *
 * Fixture: organisation A's committee "board" decided resolution "res-1" on day 40 at sitting "sitting-1" (minutes
 * "evidence:minutes-1", recorder P-registrar), with attest part "p-att" in effect from day 41.
 */
abstract class AttestationReadSideTestCase extends TestCase
{
    protected const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';
    protected const OTHER = 'bbbbbbbb-2222-4222-8222-222222222222';
    protected const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';
    protected const PACKAGE = 'pkg-001';
    protected const PACKAGE_FP = 'sha256:aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
    protected const SNAPSHOT = 'snap-001';
    protected const SNAPSHOT_FP = 'sha256:bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';
    protected const RULE_FP = 'sha256:cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc';

    protected InMemoryGovernanceStore $store;
    protected int $knowledgeCalls = 0;
    protected int $resolutionReads = 0;
    protected bool $closed = true;
    protected int $boundaryStep = 0;

    protected function setUp(): void
    {
        $this->store = new InMemoryGovernanceStore();
    }

    protected static function t(string $org = self::ORG): TenantId
    {
        return TenantId::fromString($org);
    }

    /**
     * The knowledge boundary: closed (1_005 ≥ 1_000) unless $this->closed is false; counts every close-then-read. With
     * $this->boundaryStep > 0, every further close moves closedThrough on by that step (GB4-2: later questions, later boundaries).
     */
    protected function knowledge(): KnowledgeBoundaryQuery
    {
        $calls = &$this->knowledgeCalls;
        $closed = &$this->closed;
        $step = &$this->boundaryStep;

        return new KnowledgeBoundaryQuery(new class ($calls, $closed, $step) implements GovernanceKnowledge {
            public function __construct(private int &$calls, private bool &$closed, private int &$step)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->calls++;
                $through = 1_005 + ($this->calls - 1) * $this->step;

                return new BoundaryReading(1_000, $this->closed ? $through : 999);
            }
        });
    }

    /** The store's resolutions, counting every read. */
    protected function resolutions(): ResolutionRepository
    {
        $reads = &$this->resolutionReads;

        return new class ($this->store, $reads) implements ResolutionRepository {
            public function __construct(private readonly ResolutionRepository $inner, private int &$reads)
            {
            }

            public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
            {
                $this->reads++;

                return $this->inner->findResolution($organisation, $id);
            }

            public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array
            {
                $this->reads++;

                return $this->inner->findResolutionsAttestingPackage($organisation, $package);
            }
        };
    }

    /**
     * GB-4 (PBDIGIT-425): records a further resolution with one attest part, through the domain's own recording rules.
     *
     * @param array<string, mixed> $override fields replacing the six attested fields (D-398); GB4-1 tests store a non-string package
     */
    protected function recordAttestation(string $resolution, string $part = 'p-att', array $override = [], int $decisionDay = 40, int $effectiveOn = 41,
        string $org = self::ORG, ?CompetenceEvaluation $evaluation = null): void
    {
        $organ = $this->organ($org);
        $recorded = Resolution::record(ResolutionId::fromString($resolution), self::t($org), $organ->id(), self::sitting($decisionDay), Day::of($decisionDay),
            ['evidence:procedure-1'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), PartType::AttestRegisterPackage, array_replace(self::attestation(), $override), Day::of($effectiveOn), $evaluation ?? self::workedOut())], $organ);
        $this->commit($org, organs: [$organ], resolutions: [$recorded]);
    }

    protected function organ(string $org = self::ORG): Organ
    {
        $root = UnitRef::of($org, self::ROOT);

        return Organ::establish(OrganId::fromString('board'), self::t($org), [$root], Day::of(10), Basis::registrarRecord('evidence:founding'),
            ActiveUnits::asAt(self::t($org), Day::of(10), $root));
    }

    /** @return array<string, string> the six attested fields (D-398) */
    protected static function attestation(string $referenceDate = '2026-11-01'): array
    {
        return [
            'package' => self::PACKAGE,
            'packageFingerprint' => self::PACKAGE_FP,
            'referenceDate' => $referenceDate,
            'snapshot' => self::SNAPSHOT,
            'snapshotFingerprint' => self::SNAPSHOT_FP,
            'validationVersion' => 'v1',
        ];
    }

    protected static function sitting(int $decisionDay = 40): SittingRef
    {
        return SittingRef::of('sitting-1', Day::of($decisionDay), 'evidence:minutes-1');
    }

    protected static function workedOut(): CompetenceEvaluation
    {
        return CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']);
    }

    protected static function asserted(int $decisionDay = 40, string $org = self::ORG): CompetenceEvaluation
    {
        return CompetenceEvaluation::asserted(RuleCitation::of('art. 12', 'statutes-v4', self::RULE_FP), self::sitting($decisionDay),
            PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'), UnitRef::of($org, self::ROOT));
    }

    /** Records resolution "res-1" with one part, through the domain's own recording rules. */
    /** @param int|null $sittingDay the sitting's own date; defaults to the decision day (IR-2: tests may make them differ) */
    protected function record(?CompetenceEvaluation $evaluation = null, PartType $type = PartType::AttestRegisterPackage, ?array $content = null,
        int $decisionDay = 40, int $effectiveOn = 41, string $org = self::ORG, ?int $sittingDay = null): void
    {
        $organ = $this->organ($org);
        $resolution = Resolution::record(ResolutionId::fromString('res-1'), self::t($org), $organ->id(), self::sitting($sittingDay ?? $decisionDay), Day::of($decisionDay),
            ['evidence:procedure-1'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString('p-att'), $type, $content ?? self::attestation(), Day::of($effectiveOn), $evaluation ?? self::workedOut())], $organ);
        $this->commit($org, organs: [$organ], resolutions: [$resolution]);
    }

    /** Stores an attest part whose content no longer reads as a RegisterAttestation (rebuilt as stored; never re-checked). */
    protected function storeMalformedAttestation(): void
    {
        $organ = $this->organ();
        $content = self::attestation();
        unset($content['snapshotFingerprint']);
        $resolution = Resolution::reconstitute(ResolutionId::fromString('res-1'), self::t(), $organ->id(), self::sitting(), Day::of(40),
            ['evidence:procedure-1'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString('p-att'), PartType::AttestRegisterPackage, $content, Day::of(41), self::workedOut())]);
        $this->commit(self::ORG, organs: [$organ], resolutions: [$resolution]);
    }

    /** @param list<Organ> $organs @param list<Resolution> $resolutions */
    protected function commit(string $org, array $organs = [], array $resolutions = []): void
    {
        $this->store->commit(self::t($org), IdempotencyKey::fromString('k-' . bin2hex(random_bytes(4))), 'f',
            new Changes(organs: $organs, resolutions: $resolutions), null);
    }

    /**
     * D-407 / I-9: no value of a published answer may carry the recorder, the recording authority, procedure evidence,
     * the sitting's minutes or the sitting's date.
     */
    protected function assertNothingWithheldIsExposed(object $answer): void
    {
        $forbidden = ['P-registrar', 'registrar', 'evidence:procedure-1', 'evidence:minutes-1'];
        foreach (get_object_vars($answer) as $name => $value) {
            $text = is_scalar($value) ? (string) $value : (is_object($value) && property_exists($value, 'value') ? (string) $value->value : '');
            foreach ($forbidden as $withheld) {
                $this->assertNotSame($withheld, $text, "D-407: {$name} must not expose {$withheld}");
            }
            foreach (['recorder', 'recordingAuthority', 'procedureEvidence', 'evidenceRef', 'sittingDate', 'minutes'] as $field) {
                $this->assertNotSame($field, $name, "D-407: the answer has no {$field} field");
            }
        }
    }
}
