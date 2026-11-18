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
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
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
}
