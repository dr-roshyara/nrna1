<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\FunctionalOfficeAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;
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
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\StoredTenure;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;

/**
 * S3-1d-2, as corrected (D-360; Principal 2026-11-23: Forum Option A, F1, F2): AuthorityCheck for the NEWSLETTER EDITOR
 * of a series and unit. "May this person send this series, for this unit, on day d?"
 * - Authorised only for the actor's own term, in force on d, in the editor office of exactly that series AND unit
 *   (F1; release 1 asks about the root unit, D-114), whose organ is active on d (D-145), with an established and
 *   authorising basis (D-300; a registrar record from evidence, D-148, D-358). A resolution-part basis must be a
 *   designate-editor part (F2) in effect on d (F2). The answer explains itself (D-202).
 * - Unknown when the knowledge boundary is not closed (GQ-1) or the basis cannot be established (D-357, D-358).
 * - NotAuthorised otherwise. No software role ever authorises (D-58, D-352). Forum moderation is NOT part of this
 *   contract (deferred to the Forum phase).
 */
final class FunctionalOfficeAuthorityCheckTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';
    private const DISTRICT = '0b1c3d5e-0000-5000-8000-000000000002';

    private InMemoryGovernanceStore $store;
    private int $knowledgeCalls = 0;

    protected function setUp(): void
    {
        $this->store = new InMemoryGovernanceStore();
    }

    private static function t(): TenantId
    {
        return TenantId::fromString(self::ORG);
    }

    private static function root(): UnitRef
    {
        return UnitRef::of(self::ORG, self::ROOT);
    }

    private function knowledge(bool $closed): GovernanceKnowledge
    {
        $calls = &$this->knowledgeCalls;

        return new class ($closed, $calls) implements GovernanceKnowledge {
            public function __construct(private readonly bool $closed, private int &$calls)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->calls++;

                return new BoundaryReading(1_000, $this->closed ? 1_005 : 999);
            }
        };
    }

    private function check(PersonRef $actor, int $day, ?FunctionalAct $act = null, bool $closed = true): AuthorityAnswer
    {
        return (new FunctionalOfficeAuthorityCheck(new KnowledgeBoundaryQuery($this->knowledge($closed)), $this->store, $this->store, $this->store))
            ->check(self::t(), $actor, $act ?? FunctionalAct::sendNewsletter('bulletin', self::root()), Day::of($day));
    }

    private function organ(): Organ
    {
        $root = self::root();
        $district = UnitRef::of(self::ORG, self::DISTRICT);

        return Organ::establish(OrganId::fromString('cc'), self::t(), [$root], Day::of(10), Basis::registrarRecord('evidence:founding'),
            ActiveUnits::asAt(self::t(), Day::of(10), $root, $district));
    }

    /** D-361: by default the part designates Asha as editor of "bulletin" for the root unit. */
    private function resolution(Organ $organ, CompetenceEvaluation $evaluation, PartType $type = PartType::DesignateEditor, int $effectiveOn = 15, ?array $content = null): void
    {
        $r = Resolution::record(ResolutionId::fromString('res-12'), self::t(), $organ->id(), SittingRef::of('sitting-12', Day::of(15), 'evidence:minutes-12'),
            Day::of(15), ['evidence:minutes-12'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString('p-3'), $type, $content ?? self::designation(), Day::of($effectiveOn), $evaluation)], $organ);
        $this->commit(resolutions: [$r]);
    }

    private static function designation(string $person = 'P-asha', string $series = 'bulletin', string $unit = self::ROOT): array
    {
        return ['person' => $person, 'series' => $series, 'unit' => $unit];
    }

    private function commit(array $organs = [], array $positions = [], array $resolutions = []): void
    {
        $this->store->commit(self::t(), IdempotencyKey::fromString('k-' . bin2hex(random_bytes(4))), 'f', new Changes(organs: $organs, positions: $positions, resolutions: $resolutions), null);
    }

    /** An editor office for "bulletin" scoped to $unit (default: the root unit) in committee cc, with Asha's term from day 20. */
    private function editorWithTerm(Basis $basis, ?int $until = null, ?Organ $organ = null, ?string $unit = null): Organ
    {
        $organ ??= $this->organ();
        $editor = Position::create(PositionId::fromString('editor'), PositionKind::newsletterEditor('bulletin', UnitRef::of(self::ORG, $unit ?? self::ROOT)), true, Day::of(12),
            Basis::registrarRecord('evidence:office'), $organ);
        $editor->startTenure(TenureId::fromString('t-asha'), PersonRef::fromString('P-asha'), Day::of(20), $basis, $until === null ? null : Day::of($until));
        $this->commit(organs: [$organ], positions: [$editor]);

        return $organ;
    }

    private static function asha(): PersonRef
    {
        return PersonRef::fromString('P-asha');
    }

    private static function resolutionBasis(): Basis
    {
        return Basis::resolutionPart(ResolutionId::fromString('res-12'), PartId::fromString('p-3'));
    }

    private static function workedOut(): CompetenceEvaluation
    {
        return CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']);
    }

    public function test_the_designated_root_unit_editor_is_authorised_and_the_answer_explains_itself(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut());

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame('t-asha', $a->tenureRef);
        $this->assertSame('editor', $a->positionRef);
        $this->assertSame('worked-out', $a->competenceKind);
        $this->assertSame('art. 9 (statutes-v3)', $a->citation);
        $this->assertSame('res-12', $a->resolutionRef);
        $this->assertSame('p-3', $a->partRef);
        $this->assertSame(1_005, $a->closedThrough, 'the boundary the answer was read at');
        // S-2a-2 step 18 (D-404): the explicit basis kind; the organ-part fields stay empty on a tenure answer
        $this->assertSame(\App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind::Tenure, $a->basisKind);
        $this->assertSame([null, null, null, null, null, null, null, null],
            [$a->organRef, $a->ruleRef, $a->policyVersion, $a->ruleDocumentFingerprint, $a->sittingRef, $a->day, $a->decisionDay, $a->effectiveDay]);
    }

    public function test_someone_without_a_term_is_not_authorised(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut());

        $a = $this->check(PersonRef::fromString('P-admin'), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'an administrator without a term is refused (D-58, D-352)');
        $this->assertSame('no-valid-term', $a->reason);
        $this->assertNull($a->tenureRef);
    }

    public function test_outside_the_term_is_not_authorised(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis(), 30), self::workedOut());

        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), 19)->verdict, 'before');
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), 30)->verdict, 'the term ended yesterday');
    }

    public function test_an_ended_committee_authorises_no_one_from_its_end(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $this->resolution($organ, self::workedOut());
        $organ->end(Day::of(40), Basis::registrarRecord('evidence:dissolution'));
        $this->commit(organs: [$organ]);

        $this->assertSame(AuthorityVerdict::Authorised, $this->check(self::asha(), 39)->verdict);
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), 40)->verdict, 'D-145');
    }

    public function test_a_basis_without_established_competence_is_not_authorised(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), CompetenceEvaluation::gapDeclared('art. 9', 'statutes-v3', 'the rules are silent'));

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'D-300: a gap never authorises');
        $this->assertSame('competence-not-established', $a->reason);
    }

    public function test_q_s3d_4_a_term_without_a_stored_basis_is_unknown_never_authorised(): void
    {
        $organ = $this->organ();
        $editor = Position::reconstitute(PositionId::fromString('editor'), $organ->id(), self::t(), PositionKind::newsletterEditor('bulletin', self::root()),
            true, Day::of(12), [new StoredTenure(TenureId::fromString('t-old'), self::asha(), Day::of(20), null, null, null)], null);
        $this->commit(organs: [$organ], positions: [$editor]);

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict, 'validity cannot be established (D-357, D-358)');
        $this->assertSame('basis-not-established', $a->reason);
    }

    public function test_q_s3d_4_a_basis_citing_an_unknown_resolution_is_unknown(): void
    {
        $this->editorWithTerm(self::resolutionBasis());   // res-12 never recorded

        $this->assertSame(AuthorityVerdict::Unknown, $this->check(self::asha(), 25)->verdict);
    }

    public function test_q_s3d_4_a_basis_citing_a_part_missing_from_its_resolution_is_unknown(): void
    {
        $organ = $this->editorWithTerm(Basis::resolutionPart(ResolutionId::fromString('res-12'), PartId::fromString('p-9')));
        $this->resolution($organ, self::workedOut());   // has only p-3

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict);
        $this->assertSame('basis-not-established', $a->reason);
    }

    public function test_q_s3d_4_a_rule_effect_basis_for_a_term_is_unknown(): void
    {
        $this->editorWithTerm(Basis::ruleEffect('D-145'));

        $this->assertSame(AuthorityVerdict::Unknown, $this->check(self::asha(), 25)->verdict);
    }

    public function test_a_term_recorded_from_evidence_is_authorised_as_recorded_from_evidence(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict, 'D-148, D-358');
        $this->assertSame('recorded-from-evidence', $a->competenceKind);
        $this->assertSame('evidence:congress-minutes', $a->citation);
        $this->assertNull($a->resolutionRef);
        // S-2a-2 step 18 (D-404): a term recorded from evidence answers registrar-record, and still carries its tenureRef
        $this->assertSame(\App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind::RegistrarRecord, $a->basisKind);
        $this->assertSame('t-asha', $a->tenureRef);
        // IR-6: the organ-part fields stay empty on a registrar-record answer too
        $this->assertSame([null, null, null, null, null, null, null, null],
            [$a->organRef, $a->ruleRef, $a->policyVersion, $a->ruleDocumentFingerprint, $a->sittingRef, $a->day, $a->decisionDay, $a->effectiveDay]);
    }

    public function test_another_series_is_not_authorised(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), 25, FunctionalAct::sendNewsletter('youth-letter', self::root()))->verdict);
    }

    /** F1: the series name does not identify its unit; the editor office's unit must be the unit asked about. */
    public function test_f1_an_editor_of_another_unit_cannot_send_for_the_root_unit(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:district-minutes'), null, null, self::DISTRICT);

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'a district editor of the same series is not the root-unit editor');
        $this->assertSame('no-valid-term', $a->reason);
    }

    /** Forum Option A: moderation is outside this contract; a moderator office never authorises newsletter sending. */
    public function test_forum_a_moderator_appointment_never_authorises_newsletter_sending(): void
    {
        $organ = $this->organ();
        $moderator = Position::create(PositionId::fromString('mod'), PositionKind::forumModerator('bulletin'), false, Day::of(12), Basis::registrarRecord('evidence:office'), $organ);
        $moderator->startTenure(TenureId::fromString('t-asha'), self::asha(), Day::of(20), Basis::registrarRecord('evidence:minutes'), null);
        $this->commit(organs: [$organ], positions: [$moderator]);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), 25)->verdict);
        $this->assertFalse(method_exists(FunctionalAct::class, 'moderate'), 'no moderation act in the S3-1d-2 contract (deferred to the Forum phase)');
    }

    /** F2: the cited part must designate an editor; a competent part for another kind of act does not support the term. */
    public function test_f2_a_part_that_does_not_designate_an_editor_does_not_authorise(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut(), PartType::DesignateModerator);

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict);
        $this->assertSame('part-does-not-designate-an-editor', $a->reason);
    }

    /** F2: the cited part must be in effect on day d (inclusive, as every Governance day). */
    public function test_f2_a_part_not_yet_in_effect_does_not_authorise_and_from_its_effective_day_it_does(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut(), PartType::DesignateEditor, 30);

        $before = $this->check(self::asha(), 29);
        $this->assertSame(AuthorityVerdict::NotAuthorised, $before->verdict);
        $this->assertSame('part-not-yet-in-effect', $before->reason);
        $this->assertSame(AuthorityVerdict::Authorised, $this->check(self::asha(), 30)->verdict, 'the effective day itself counts');
    }

    /** D-361: the designate-editor part must name THIS person, series and unit; otherwise it does not support the term. */
    public function test_d361_a_part_designating_another_person_series_or_unit_does_not_authorise(): void
    {
        foreach ([
            'another person' => self::designation('P-ravi'),
            'another series' => self::designation('P-asha', 'youth-letter'),
            'another unit' => self::designation('P-asha', 'bulletin', self::DISTRICT),
        ] as $case => $content) {
            $this->store = new InMemoryGovernanceStore();
            $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut(), PartType::DesignateEditor, 15, $content);

            $a = $this->check(self::asha(), 25);

            $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, $case);
            $this->assertSame('part-designates-another-appointment', $a->reason, $case);
        }
    }

    /** D-361: a designate-editor part recorded before the rule names nothing: its support cannot be established. */
    public function test_d361_a_part_recorded_before_the_rule_without_designation_fields_is_unknown(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $legacy = Resolution::reconstitute(ResolutionId::fromString('res-12'), self::t(), $organ->id(), SittingRef::of('sitting-12', Day::of(15), 'evidence:minutes-12'),
            Day::of(15), ['evidence:minutes-12'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString('p-3'), PartType::DesignateEditor, ['decided' => 'yes'], Day::of(15), self::workedOut())]);
        $this->commit(resolutions: [$legacy]);

        $a = $this->check(self::asha(), 25);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict, 'never authorised (D-357)');
        $this->assertSame('basis-not-established', $a->reason);
    }

    /** Review note 7: an act naming another organisation's unit never matches an office of this organisation. */
    public function test_an_act_naming_another_organisations_unit_is_not_authorised(): void
    {
        $this->resolution($this->editorWithTerm(self::resolutionBasis()), self::workedOut());

        $a = $this->check(self::asha(), 25, FunctionalAct::sendNewsletter('bulletin', UnitRef::of('22222222-2222-4222-8222-222222222222', self::ROOT)));

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict);
    }

    public function test_gq_1_beyond_the_boundary_the_answer_is_unknown_and_nothing_is_evaluated(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $a = $this->check(self::asha(), 25, null, false);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict, 'never NotAuthorised from incomplete knowledge');
        $this->assertSame('boundary-not-closed', $a->reason);
        $this->assertNull($a->tenureRef);
        $this->assertSame(1, $this->knowledgeCalls, 'one close-then-read per question');
    }
}
