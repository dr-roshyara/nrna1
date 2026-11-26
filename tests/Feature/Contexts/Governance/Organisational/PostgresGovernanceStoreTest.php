<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrarHandler;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\DetachUnit;
use App\Contexts\Governance\Application\Organisational\DetachUnitHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1c step 2 (D-335; plan §4 items 1–3, §5 tasks 2–4): the PostgreSQL store on an organisation's own database.
 * - every aggregate round-trips exactly (D-332 rebuild through the decoder);
 * - one command = ONE transaction: aggregates, the recording (idempotency key, fingerprint, authority evidence) and
 *   the outbox rows commit together or not at all (a failure injected after each write leaves nothing);
 * - a replay is recognised and writes nothing;
 * - the organisation boundary is enforced by the database itself (organisation_identity).
 */
final class PostgresGovernanceStoreTest extends GovernancePostgresTestCase
{
    private function establish(string $org, array $units, ?string $key = null, ?\Closure $afterWrite = null): GovernanceOutcome
    {
        $s = $this->store($org, $afterWrite);

        return (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan($org, 'cc', $units, 10, self::evidence(), 'P-registrar', 'registrar', 200, $key ?? $this->key()));
    }

    /** S-2a-1 (D-400): an attest-register-package part is stored in the existing parts column and rebuilt exactly; no migration. */
    public function test_s2a1_an_attestation_part_round_trips_unchanged_through_postgresql(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A]));
        $content = [
            'package' => 'pkg-001',
            'packageFingerprint' => 'sha256:' . str_repeat('ab', 32),
            'referenceDate' => '2026-11-01',
            'snapshot' => 'snap-001',
            'snapshotFingerprint' => 'sha256:' . str_repeat('cd', 32),
            'validationVersion' => 'v1',
        ];
        $recorded = $this->seedResolution(self::A, $this->organ(self::A), 'r-att', 'p-att', PartType::AttestRegisterPackage, 40, $content);

        $fresh = $this->store(self::A)->findResolution(TenantId::fromString(self::A), ResolutionId::fromString('r-att'));
        $this->assertEquals($recorded, $fresh, 'stored and rebuilt exactly');
        $part = $fresh?->part(\App\Contexts\Governance\Domain\Organisational\PartId::fromString('p-att'));
        $this->assertSame(PartType::AttestRegisterPackage, $part?->type);
        // jsonb stores object keys in its own order (as for every part); the fields and values are unchanged
        $stored = $part?->content ?? [];
        ksort($stored);
        $expected = $content;
        ksort($expected);
        $this->assertSame($expected, $stored);
        $this->assertNotNull(\App\Contexts\Governance\Domain\Organisational\RegisterAttestation::fromPart($part));
        $this->assertNull($this->store(self::B)->findResolution(TenantId::fromString(self::B), ResolutionId::fromString('r-att')), 'organisation isolation');
    }

    private function withChair(string $org): void
    {
        $s = $this->store($org);
        self::assertRecorded((new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition($org, 'chair', 'cc', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $s = $this->store($org);
        self::assertRecorded((new StartTenureHandler($s, $s, $s, $s, $this->authority))
            ->handle(new StartTenure($org, 'chair', 't1', 'P-1', 11, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    public function test_a_committee_its_office_and_term_round_trip_and_the_committee_ends_with_its_only_unit(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A]));
        $this->withChair(self::A);
        $resolution = $this->seedResolution(self::A, $this->organ(self::A), 'r1', 'p1', PartType::EndTerm, 40);

        $fresh = $this->store(self::A);
        $t = TenantId::fromString(self::A);
        $this->assertEquals([UnitRef::of(self::A, self::ROOT_A)], $fresh->findOrgan($t, OrganId::fromString('cc'))?->attachmentsAt(Day::of(20)));
        $this->assertSame('P-1', $fresh->findPosition($t, PositionId::fromString('chair'))?->holdersAt(Day::of(20))[0]->value());
        $this->assertCount(1, $fresh->positionsOfOrgan($t, OrganId::fromString('cc')));
        $this->assertEquals($resolution, $fresh->findResolution($t, ResolutionId::fromString('r1')), 'a resolution is stored and rebuilt exactly');

        $s = $this->store(self::A);
        self::assertRecorded((new DetachUnitHandler($s, $s, $s, $s, $this->authority))
            ->handle(new DetachUnit(self::A, 'cc', self::ROOT_A, 50, BasisInput::resolutionPart('r1', 'p1'), 'P-registrar', 'registrar', 200, $this->key())));

        $fresh = $this->store(self::A);
        $this->assertSame(50, $fresh->findOrgan($t, OrganId::fromString('cc'))?->endedOn()?->ordinal(), 'round 7, stored');
        $chair = $fresh->findPosition($t, PositionId::fromString('chair'));
        $this->assertSame([], $chair?->holdersAt(Day::of(60)), 'D-145, stored');
        $this->assertTrue($chair?->isAbolishedAt(Day::of(50)));
    }

    public function test_the_founding_registrar_round_trips_and_no_authority_evidence_is_stored_for_it(): void
    {
        $this->documents->file(TenantId::fromString(self::A), 'doc:statutes');
        $this->documents->file(TenantId::fromString(self::A), 'doc:naming');
        $s = $this->store(self::A);
        self::assertRecorded((new BootstrapFoundingRegistrarHandler($s, $this->documents, $s))
            ->handle(new BootstrapFoundingRegistrar(self::A, 'registrar', 'P-founder', 1, 'doc:statutes', 'doc:naming', 'boot-1')));

        $registrar = $this->store(self::A)->findFoundingRegistrar(TenantId::fromString(self::A));
        $this->assertSame('P-founder', $registrar?->holder->value());
        $this->assertSame('doc:statutes', $registrar?->statutesRef);
        $this->assertNull($this->db(self::A)->selectOne("SELECT recording_evidence FROM gov_recordings WHERE idempotency_key = 'boot-1'")->recording_evidence, 'D-148: the bootstrap asks no authority');
    }

    public function test_the_authority_evidence_and_fingerprint_are_stored_with_the_recording(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A], 'est-1'));

        $row = $this->db(self::A)->selectOne("SELECT fingerprint, recording_evidence FROM gov_recordings WHERE idempotency_key = 'est-1'");
        $this->assertSame('authority:registrar', $row->recording_evidence);
        $this->assertSame($row->fingerprint, $this->store(self::A)->recall(TenantId::fromString(self::A), IdempotencyKey::fromString('est-1')));
    }

    public function test_a_replay_is_recognised_and_writes_nothing(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A], 'est-1'));
        $before = $this->counts(self::A);

        $this->assertSame(OutcomeKind::Replayed, $this->establish(self::A, [self::ROOT_A], 'est-1')->kind);
        $this->assertSame($before, $this->counts(self::A));
    }

    /** @return array<string, array{string}> */
    public static function writeStages(): array
    {
        return ['after the aggregates' => ['aggregates'], 'after the recording' => ['recording'], 'after the outbox' => ['outbox']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('writeStages')]
    public function test_a_failure_after_any_write_leaves_nothing_recorded(string $stage): void
    {
        $before = $this->counts(self::A);
        $boom = static function (string $done) use ($stage): void {
            if ($done === $stage) {
                throw new \RuntimeException("injected failure after {$stage}");
            }
        };

        try {
            $this->establish(self::A, [self::ROOT_A], 'est-1', $boom);
            $this->fail('the injected failure must surface');
        } catch (\RuntimeException $e) {
            $this->assertSame("injected failure after {$stage}", $e->getMessage());
        }

        $this->assertSame($before, $this->counts(self::A), 'nothing of the command remains');
        $this->assertNull($this->store(self::A)->recall(TenantId::fromString(self::A), IdempotencyKey::fromString('est-1')));
        self::assertRecorded($this->establish(self::A, [self::ROOT_A], 'est-1'));
    }

    public function test_every_event_of_the_command_is_written_to_the_outbox_in_its_organisation(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A]));
        $this->withChair(self::A);

        $rows = $this->db(self::A)->select("SELECT organisation_id, aggregate_type, event_type, payload, status FROM outbox_events ORDER BY created_at, event_type");
        $this->assertSame(['OrganEstablished', 'PositionCreated', 'TenureStarted'], array_values(array_unique(array_map(static fn ($r) => $r->event_type, $rows))));
        foreach ($rows as $r) {
            $this->assertSame(self::A, $r->organisation_id);
            $this->assertSame('Governance', $r->aggregate_type);
            $this->assertSame('pending', $r->status);
            $this->assertSame(self::A, json_decode($r->payload, true)['organisationId']);
        }
        $this->assertSame('cc', json_decode($rows[0]->payload, true)['organ']);
    }

    public function test_the_database_refuses_another_organisations_record_and_nothing_crosses_over(): void
    {
        self::assertRecorded($this->establish(self::A, [self::ROOT_A], 'est-1'));
        $organOfA = $this->organ(self::A);
        $before = $this->counts(self::B);

        try {
            // A's committee committed through B's database: organisation_identity there is B, so the database refuses.
            $this->store(self::B)->commit(TenantId::fromString(self::A), IdempotencyKey::fromString('cross'), 'f', new Changes(organs: [$organOfA]), null);
            $this->fail('another organisation must be refused');
        } catch (\Illuminate\Database\QueryException) {
            $this->assertTrue(true);
        }

        $this->assertSame($before, $this->counts(self::B));
        $this->assertNull($this->store(self::B)->findOrgan(TenantId::fromString(self::B), OrganId::fromString('cc')));
        $this->assertNull($this->store(self::B)->recall(TenantId::fromString(self::B), IdempotencyKey::fromString('est-1')));
    }
}
