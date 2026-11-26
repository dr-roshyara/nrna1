<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\EvaluationInput;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PartInput;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\RecordResolution;
use App\Contexts\Governance\Application\Organisational\RecordResolutionHandler;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Infrastructure\Organisational\FoundingRegistrarRecordingAuthority;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionRecorded;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;

/**
 * S3-1b-3 (D-297; GTS §3, §6.3): the registrar records an organ's decision, with a competence evaluation per part.
 * "Asserted" is built from THIS resolution's sitting and recorder, and its cited rules document must be on file.
 * Recording is not deciding (D-148); whether the competence suffices for an act is AuthorityCheck's (S3-1d).
 */
final class RecordResolutionTest extends CommandTestCase
{
    private InMemoryFiledDocuments $documents;

    protected function setUp(): void
    {
        parent::setUp();
        $this->documents = new InMemoryFiledDocuments();
        $this->documents->file(TenantId::fromString(self::ORG), 'statutes-v3');
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'central-committee', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private static function asserted(string $unit = self::ROOT, string $document = 'statutes-v3'): EvaluationInput
    {
        return EvaluationInput::asserted('art. 12', $document, 'sha256:abc', $unit);
    }

    /** @param list<PartInput> $parts */
    private function record(array $parts, string $id = 'r-1', int $decisionDate = 40, string $organ = 'central-committee', ?string $key = null): GovernanceOutcome
    {
        return (new RecordResolutionHandler($this->store, $this->store, $this->documents, $this->store, $this->authority))->handle(new RecordResolution(self::ORG, $id, $organ,
            'sitting-7', $decisionDate, 'evidence:minutes-7', $decisionDate, ['evidence:minutes-7', 'evidence:attendance-7'], $parts, 'P-registrar', 'registrar', 200, $key ?? $this->key()));
    }

    private static function appoint(string $id = 'p-1', ?EvaluationInput $evaluation = null): PartInput
    {
        return new PartInput($id, 'appoint', ['position' => 'chair', 'person' => 'P-1'], 41, $evaluation ?? self::asserted());
    }

    public function test_a_resolution_is_recorded_with_its_asserted_evidence_and_announced(): void
    {
        $outcome = $this->record([self::appoint()]);

        self::assertRecorded($outcome);
        $this->assertInstanceOf(ResolutionRecorded::class, $outcome->events[0]);
        $this->assertSame(RecordingAct::RecordResolution, end($this->authority->asked)->act);
        $resolution = $this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1'));
        $evaluation = $resolution?->part(PartId::fromString('p-1'))->evaluation;
        $this->assertSame([CompetenceKind::Asserted, 'art. 12', 'statutes-v3', 'sha256:abc'], [$evaluation?->kind, $evaluation?->ruleRef(), $evaluation?->policyVersion(), $evaluation?->citation?->fingerprint]);
        $this->assertTrue($evaluation?->sitting?->equals($resolution->sitting()));
        $this->assertSame(['P-registrar', 'registrar', 'evidence:minutes-7', 40], [$evaluation?->recorder?->value(), $evaluation?->recordingAuthority?->value(),
            $resolution->sitting()->evidenceRef, $resolution->decisionDate()->ordinal()]);
        $this->assertSame(['evidence:minutes-7', 'evidence:attendance-7'], $resolution->procedureEvidence());
        $this->assertSame([PartType::Appoint, 41, ['position' => 'chair', 'person' => 'P-1']], [$resolution->part(PartId::fromString('p-1'))->type,
            $resolution->part(PartId::fromString('p-1'))->effectiveOn->ordinal(), $resolution->part(PartId::fromString('p-1'))->content]);
    }

    public function test_every_evaluation_kind_is_recorded_with_its_rule_and_version(): void
    {
        $outcome = $this->record([
            self::appoint('p-1', EvaluationInput::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met'])),
            self::appoint('p-2', EvaluationInput::gapDeclared('art. 30', 'statutes-v3', 'no provision for co-option')),
            self::appoint('p-3', EvaluationInput::contradiction('art. 4 / art. 7', 'statutes-v3', 'two organs competent')),
        ]);

        self::assertRecorded($outcome);
        $r = $this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1'));
        $this->assertSame([CompetenceKind::WorkedOut, ['quorum' => 'met']], [$r?->part(PartId::fromString('p-1'))->evaluation->kind, $r?->part(PartId::fromString('p-1'))->evaluation->conditions]);
        $this->assertSame([CompetenceKind::GapDeclared, 'art. 30', 'no provision for co-option'], [$r?->part(PartId::fromString('p-2'))->evaluation->kind,
            $r?->part(PartId::fromString('p-2'))->evaluation->ruleRef(), $r?->part(PartId::fromString('p-2'))->evaluation->diagnostic]);
        $this->assertSame([CompetenceKind::Contradiction, 'statutes-v3'], [$r?->part(PartId::fromString('p-3'))->evaluation->kind, $r?->part(PartId::fromString('p-3'))->evaluation->policyVersion()]);
    }

    public function test_an_asserted_citation_needs_its_rules_document_on_file(): void
    {
        $outcome = $this->record([self::appoint('p-1', self::asserted(document: 'statutes-v9'))]);

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::DocumentNotFiled, 'statutes-v9'], [$outcome->kind, $outcome->refusal, $outcome->detail]);
        $this->assertNull($this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1')));
    }

    public function test_an_asserted_part_names_a_unit_the_organ_serves_on_the_decision_date(): void
    {
        self::assertRefusedBy(Violation::AttachmentNotCovering, $this->record([self::appoint('p-1', self::asserted(self::DISTRICT))]));
    }

    public function test_the_deciding_organ_is_known_in_this_organisation_and_active_on_the_decision_date(): void
    {
        $this->assertSame(ApplicationRefusal::UnknownOrgan, $this->record([self::appoint()], organ: 'nowhere')->refusal);
        self::assertRefusedBy(Violation::OrganNotActive, $this->record([self::appoint()], decisionDate: 5));
    }

    public function test_a_resolution_needs_a_part_and_an_unused_id(): void
    {
        self::assertRefusedBy(Violation::ResolutionNeedsAPart, $this->record([]));
        $this->record([self::appoint()]);
        $this->assertSame(ApplicationRefusal::IdAlreadyUsed, $this->record([self::appoint()])->refusal);
    }

    public function test_a_retry_with_the_same_key_records_once(): void
    {
        $this->record([self::appoint()], key: 'same');

        $this->assertSame(OutcomeKind::Replayed, $this->record([self::appoint()], key: 'same')->kind);
    }

    public function test_a_recorded_resolution_part_is_then_the_basis_of_an_appointment(): void
    {
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'chair', 'central-committee', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $this->record([self::appoint()]);

        $outcome = (new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 41, null, BasisInput::resolutionPart('r-1', 'p-1'), 'P-registrar', 'registrar', 200, $this->key()));

        self::assertRecorded($outcome);
        $this->assertSame('resolution-part:r-1/p-1', $outcome->events[0]->basis->toString());
        $this->assertSame('P-1', $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(41))[0]->value());
    }

    public function test_an_unknown_part_type_or_evaluation_is_a_programming_error(): void
    {
        $this->expectExceptionObject(new \InvalidArgumentException('Unknown part type: elect-king'));

        $this->record([new PartInput('p-1', 'elect-king', ['x' => 'y'], 41, self::asserted())]);
    }

    public function test_the_fingerprint_covers_the_parts_and_not_the_key(): void
    {
        $make = static fn (array $parts, string $key) => new RecordResolution(self::ORG, 'r-1', 'central-committee', 'sitting-7', 40, 'evidence:minutes-7', 40, ['e'], $parts, 'P-registrar', 'registrar', 200, $key);

        $this->assertSame($make([self::appoint()], 'a')->fingerprint(), $make([self::appoint()], 'b')->fingerprint());
        $this->assertNotSame($make([self::appoint()], 'a')->fingerprint(), $make([self::appoint('p-1', self::asserted(self::DISTRICT))], 'a')->fingerprint());
        $this->assertStringStartsWith('record-resolution:', $make([], 'a')->fingerprint());
    }

    /** @return array<string, string> S-2a-1 (D-398): a complete attestation's six fields */
    private static function attestation(): array
    {
        return [
            'package' => 'pkg-001',
            'packageFingerprint' => 'sha256:' . str_repeat('ab', 32),
            'referenceDate' => '2026-11-01',
            'snapshot' => 'snap-001',
            'snapshotFingerprint' => 'sha256:' . str_repeat('cd', 32),
            'validationVersion' => 'v1',
        ];
    }

    /** @param array<string, string> $content */
    private static function attestPart(array $content, string $id = 'p-att'): PartInput
    {
        return new PartInput($id, 'attest-register-package', $content, 41, self::asserted());
    }

    /** S-2a-1 (D-400): the registrar records the organ's attestation of one exact package and snapshot as a resolution part. */
    public function test_s2a1_a_complete_attestation_is_recorded_through_the_handler(): void
    {
        self::assertRecorded($this->record([self::attestPart(self::attestation())]));

        $part = $this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1'))?->part(PartId::fromString('p-att'));
        $this->assertSame(PartType::AttestRegisterPackage, $part?->type);
        $this->assertSame(self::attestation(), $part?->content);
    }

    public function test_s2a1_an_incomplete_attestation_refuses_the_resolution_and_records_nothing(): void
    {
        $content = self::attestation();
        unset($content['referenceDate']);

        self::assertRefusedBy(Violation::RegisterAttestationIncomplete, $this->record([self::appoint(), self::attestPart($content)]));
        $this->assertNull($this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1')), 'no partial resolution');
    }

    public function test_s2a1_with_g1_the_founding_registrar_records_another_person_is_refused_and_unfiled_documents_wait(): void
    {
        $registrars = new class(self::ORG) implements FoundingRegistrarRepository {
            public function __construct(private readonly string $org)
            {
            }

            public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
            {
                return $organisation->value() === $this->org
                    ? FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('registrar'), PersonRef::fromString('P-registrar'), Day::of(1), 'statutes-v3', 'naming-decision')
                    : null;
            }
        };
        $this->documents->file(TenantId::fromString(self::ORG), 'naming-decision');
        $run = fn (string $id, string $recorder, InMemoryFiledDocuments $founding) => (new RecordResolutionHandler($this->store, $this->store, $this->documents, $this->store,
            new FoundingRegistrarRecordingAuthority($registrars, $founding)))
            ->handle(new RecordResolution(self::ORG, $id, 'central-committee', 'sitting-7', 40, 'evidence:minutes-7', 40, ['evidence:minutes-7'],
                [self::attestPart(self::attestation())], $recorder, 'registrar', 200, $this->key()));

        $this->assertSame(OutcomeKind::Recorded, $run('r-ok', 'P-registrar', $this->documents)->kind, 'authorised by G-1');
        // F-3: the refusal and the wait must come from G-1's own answers, not from anywhere else in the pipeline
        $refused = $run('r-no', 'P-other', $this->documents);
        $this->assertSame(OutcomeKind::Refused, $refused->kind, 'another person is refused');
        $this->assertSame(ApplicationRefusal::RecordingNotAuthorised, $refused->refusal);
        $this->assertSame('the recorder is not the founding registrar', $refused->detail);
        $waiting = $run('r-wait', 'P-registrar', new InMemoryFiledDocuments());
        $this->assertSame(OutcomeKind::Waiting, $waiting->kind, 'unfiled founding documents: undetermined, waits');
        $this->assertSame('the founding document statutes-v3 is not filed for this organisation', $waiting->detail);
        $this->assertNull($this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-no')));
        $this->assertNull($this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-wait')));
    }

    /**
     * F-2: text PostgreSQL jsonb would reject. (Invalid UTF-8 never reaches the domain through the handler: the command
     * fingerprint's json_encode throws first, for every Governance command and field; pre-existing, PBDIGIT-413.
     * The domain rule itself refuses invalid UTF-8: RegisterAttestationTest.)
     *
     * @return iterable<string, array{string, string}>
     */
    public static function textStorageWouldReject(): iterable
    {
        yield 'NUL in the package id' => ['package', "pkg\x00001"];
        yield 'NUL in the snapshot id' => ['snapshot', "snap\x001"];
        yield 'NUL in the validation version' => ['validationVersion', "v\x001"];
    }

    /** F-2: refused by the domain rule (RegisterAttestationIncomplete), never left to fail later in JSON or PostgreSQL. */
    #[\PHPUnit\Framework\Attributes\DataProvider('textStorageWouldReject')]
    public function test_s2a1_text_storage_would_reject_is_refused_by_the_domain_rule_and_records_nothing(string $field, string $value): void
    {
        $content = self::attestation();
        $content[$field] = $value;

        self::assertRefusedBy(Violation::RegisterAttestationIncomplete, $this->record([self::attestPart($content)]));
        $this->assertNull($this->store->findResolution(TenantId::fromString(self::ORG), ResolutionId::fromString('r-1')));
    }

    public function test_s2a1_another_organisation_never_sees_the_attestation(): void
    {
        self::assertRecorded($this->record([self::attestPart(self::attestation())]));

        $this->assertNull($this->store->findResolution(TenantId::fromString(self::OTHER), ResolutionId::fromString('r-1')));
    }
}
