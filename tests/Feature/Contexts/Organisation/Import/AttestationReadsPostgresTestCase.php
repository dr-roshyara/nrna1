<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterAttestationLookup;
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
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Infrastructure\Organisational\PostgresGovernanceStore;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryUnitsAsAt;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\StubRecordingAuthority;

/**
 * S-5 Step 4 (PBDIGIT-433; plan Rev 2.3 §G "Fixture approach"; **gate G6 = option (a), D-473**): the Step 4 test base.
 *
 * **A disclosed, TEST-ONLY use of Governance persistence** (a deviation from parent plan §8's "record through
 * Governance's commands", accepted by G6):
 * - attestations are seeded **exactly as `GovernancePostgresTestCase::seedAttestation` does**: a Governance Domain
 *   `Resolution::record(...)` committed through Governance's Infrastructure store; the organ through Governance's own
 *   `EstablishOrganHandler`;
 * - that handler needs the same Governance test doubles `GovernancePostgresTestCase` uses, and only those:
 *   `InMemoryUnitsAsAt` and `StubRecordingAuthority`;
 * - **every seeded attestation is confirmed through the REAL published C-1** before a test relies on it
 *   (`seedAttestation` ends with `confirmThroughC1`), so this helper cannot drift silently from what Governance publishes;
 * - confined to `tests/`; production code uses only Governance's published reads (C-1, GB-4);
 * - **decided again at Step 5** (C-2 depends on how the competence evaluation was produced).
 */
abstract class AttestationReadsPostgresTestCase extends ImportPostgresTestCase
{
    protected const ROOT_A = '0b9e7a52-0000-5000-8000-000000000001';
    protected const ROOT_B = '1c8f6b41-0000-5000-8000-000000000001';
    protected const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

    protected InMemoryUnitsAsAt $units;
    protected StubRecordingAuthority $authority;
    private int $key = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->units = new InMemoryUnitsAsAt();
        $this->units->activate(UnitRef::of(self::A, self::ROOT_A), 0);
        $this->units->activate(UnitRef::of(self::B, self::ROOT_B), 0);
        $this->authority = new StubRecordingAuthority(RecordingAnswer::authorised('authority:registrar'));
    }

    /** A FRESH Governance store on the organisation's own connection (as GovernancePostgresTestCase::store). */
    private function governanceStore(string $organisation): PostgresGovernanceStore
    {
        return new PostgresGovernanceStore($this->db($organisation));
    }

    /** The organ "cc" of $organisation, through Governance's own command (as GovernancePostgresTestCase does). */
    protected function establishOrgan(string $organisation = self::A): void
    {
        $root = $organisation === self::A ? self::ROOT_A : self::ROOT_B;
        $s = $this->governanceStore($organisation);
        $outcome = (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan($organisation, 'cc', [$root], 10, BasisInput::registrarRecord('evidence:minutes-congress'), 'P-registrar', 'registrar', 200, 'k-' . ++$this->key));
        self::assertSame(OutcomeKind::Recorded, $outcome->kind, 'organ not established: ' . ($outcome->violation?->value ?? $outcome->refusal?->value ?? (string) $outcome->detail));
    }

    /** @return array<string, string> the six attested fields */
    protected static function content(string $package, string $packageFingerprint, string $snapshot = 'snap-001', string $referenceDate = '2026-11-01', string $version = 'v1'): array
    {
        return ['package' => $package, 'packageFingerprint' => $packageFingerprint, 'referenceDate' => $referenceDate, 'snapshot' => $snapshot,
            'snapshotFingerprint' => self::FP_V, 'validationVersion' => $version];
    }

    /**
     * One register-attestation part, recorded EXACTLY as `GovernancePostgresTestCase::seedAttestation` (worked-out
     * evaluation). Day ordinals are always derived with `GovernanceDays::dayOf` by the caller (S4P-17).
     *
     * @param array<string, string> $content the six attested fields
     */
    protected function seedAttestation(string $organisation, string $resolution, string $part, int $decisionDay, int $effectiveOn, array $content): void
    {
        $organ = $this->organ($organisation);
        $sitting = SittingRef::of('sitting-' . $resolution, Day::of($decisionDay), 'evidence:minutes-' . $resolution);
        $recorded = Resolution::record(ResolutionId::fromString($resolution), TenantId::fromString($organisation), $organ->id(), $sitting, Day::of($decisionDay),
            ['evidence:procedure-' . $resolution], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), PartType::AttestRegisterPackage, $content, Day::of($effectiveOn),
                CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']))], $organ);
        $this->governanceStore($organisation)->commit(TenantId::fromString($organisation), IdempotencyKey::fromString('seed-' . $resolution), 'seed',
            new Changes(resolutions: [$recorded]), null);
        $this->confirmThroughC1($organisation, $resolution, $part, $decisionDay, $effectiveOn, $content);
    }

    /**
     * G6 restriction: the seeded attestation must be what Governance's REAL published C-1 answers — Found, with the
     * same six fields and days. Leaves $organisation routed (C-1 requires the routed organisation); a test that needs
     * another routing routes again afterwards.
     *
     * @param array<string, string> $content
     */
    private function confirmThroughC1(string $organisation, string $resolution, string $part, int $decisionDay, int $effectiveOn, array $content): void
    {
        $this->route($organisation);
        $answer = $this->app->make(RegisterAttestationLookup::class)->find(TenantId::fromString($organisation), $resolution, $part);

        self::assertSame(RegisterAttestationOutcome::Found, $answer->outcome, "the seeded {$resolution}/{$part} is not Found through the real C-1 ({$answer->reason})");
        self::assertSame([$content['package'], $content['packageFingerprint'], $content['referenceDate'], $content['snapshot'], $content['snapshotFingerprint'],
            $content['validationVersion'], $decisionDay, $effectiveOn],
            [$answer->package, $answer->packageFingerprint, $answer->referenceDate, $answer->snapshot, $answer->snapshotFingerprint,
                $answer->validationVersion, $answer->decisionDay, $answer->effectiveDay], 'the seed drifted from what C-1 publishes');
    }

    private function organ(string $organisation): Organ
    {
        return $this->governanceStore($organisation)->findOrgan(TenantId::fromString($organisation), OrganId::fromString('cc'))
            ?? throw new \LogicException('no organ cc: call establishOrgan first');
    }
}
