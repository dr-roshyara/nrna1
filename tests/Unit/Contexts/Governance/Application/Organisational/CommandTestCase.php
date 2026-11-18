<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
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
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryUnitsAsAt;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\StubRecordingAuthority;

/** Shared fixture for the S3-1b command tests: one organisation with two active units, an authorised registrar. */
abstract class CommandTestCase extends TestCase
{
    protected const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';
    protected const OTHER = 'bbbbbbbb-2222-4222-8222-222222222222';
    protected const ROOT = 'aaaaaaaa-0000-5000-8000-000000000001';
    protected const DISTRICT = 'aaaaaaaa-0000-5000-8000-000000000002';

    protected InMemoryGovernanceStore $store;
    protected StubRecordingAuthority $authority;
    protected InMemoryUnitsAsAt $units;
    private int $key = 0;

    protected function setUp(): void
    {
        $this->store = new InMemoryGovernanceStore();
        $this->authority = new StubRecordingAuthority(RecordingAnswer::authorised('authority:registrar'));
        $this->units = new InMemoryUnitsAsAt();
        $this->units->activate(UnitRef::of(self::ORG, self::ROOT), 0);
        $this->units->activate(UnitRef::of(self::ORG, self::DISTRICT), 0);
        $this->units->activate(UnitRef::of(self::OTHER, 'bbbbbbbb-0000-5000-8000-000000000001'), 0);
    }

    protected function key(): string
    {
        return 'k-' . ++$this->key;
    }

    protected static function evidence(string $ref = 'evidence:minutes-congress'): BasisInput
    {
        return BasisInput::registrarRecord($ref);
    }

    protected static function assertRecorded(GovernanceOutcome $outcome): void
    {
        self::assertSame(OutcomeKind::Recorded, $outcome->kind, 'refused: ' . ($outcome->violation?->value ?? $outcome->refusal?->value ?? (string) $outcome->detail));
    }

    protected static function assertRefusedBy(Violation $violation, GovernanceOutcome $outcome): void
    {
        self::assertSame([OutcomeKind::Refused, $violation], [$outcome->kind, $outcome->violation]);
    }

    /** Seeds a recorded Resolution of `$organ` (RecordResolution is S3-1b-3) with one part of the given type. */
    protected function seedResolution(Organ $organ, string $resolution, string $part, PartType $type, int $day = 40, CompetenceKind $kind = CompetenceKind::WorkedOut): void
    {
        $sitting = SittingRef::of('sitting-' . $resolution, Day::of($day), 'evidence:minutes-' . $resolution);
        $evaluation = match ($kind) {
            CompetenceKind::WorkedOut => CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []),
            CompetenceKind::Asserted => CompetenceEvaluation::asserted(RuleCitation::of('art. 12', 'statutes-v3', 'sha256:abc'), $sitting,
                PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'), $organ->attachmentsAt(Day::of($day))[0]),
            CompetenceKind::GapDeclared => CompetenceEvaluation::gapDeclared('art. 30', 'statutes-v3', 'no provision'),
            CompetenceKind::Contradiction => CompetenceEvaluation::contradiction('art. 4 / art. 7', 'statutes-v3', 'two organs competent'),
        };
        $recorded = Resolution::record(ResolutionId::fromString($resolution), TenantId::fromString(self::ORG), $organ->id(), $sitting, Day::of($day),
            ['evidence:minutes-' . $resolution], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), $type, ['decided' => 'yes'], Day::of($day), $evaluation)], $organ);
        $this->store->commit(TenantId::fromString(self::ORG), IdempotencyKey::fromString('seed-' . $resolution), 'seed', new Changes(resolutions: [$recorded]), null);
    }

    protected function organ(string $id = 'central-committee'): Organ
    {
        return $this->store->findOrgan(TenantId::fromString(self::ORG), OrganId::fromString($id)) ?? throw new \LogicException('no organ ' . $id);
    }
}
