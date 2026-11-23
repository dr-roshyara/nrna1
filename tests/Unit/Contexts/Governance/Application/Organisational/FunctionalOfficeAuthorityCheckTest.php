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
 * S3-1d-2 (plan 20261123-0904 §3 item 2; thin slice §6.2; D-58, D-150, D-300, D-352, D-357, D-358): AuthorityCheck for
 * the functional offices. "May this person send this series / moderate this forum on day d?"
 * - Authorised only for the actor's own term, in force on d, in an office of exactly that series or forum (moderators:
 *   direct coverage only, D-357), whose organ is active on d (D-145), with a basis that is established and authorising
 *   (worked out or asserted, D-300; a registrar record from evidence, D-148). The answer explains itself (D-202).
 * - Unknown when the knowledge boundary is not closed (GQ-1) or the basis cannot be established (D-357, D-358).
 * - NotAuthorised otherwise. No software role ever authorises (D-58, D-352).
 */
final class FunctionalOfficeAuthorityCheckTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';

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

    private function check(PersonRef $actor, FunctionalAct $act, int $day, bool $closed = true): AuthorityAnswer
    {
        return (new FunctionalOfficeAuthorityCheck(new KnowledgeBoundaryQuery($this->knowledge($closed)), $this->store, $this->store, $this->store))
            ->check(self::t(), $actor, $act, Day::of($day));
    }

    private function organ(): Organ
    {
        $root = UnitRef::of(self::ORG, self::ROOT);

        return Organ::establish(OrganId::fromString('cc'), self::t(), [$root], Day::of(10), Basis::registrarRecord('evidence:founding'),
            ActiveUnits::asAt(self::t(), Day::of(10), $root));
    }

    private function resolution(Organ $organ, string $part, CompetenceEvaluation $evaluation): void
    {
        $r = Resolution::record(ResolutionId::fromString('res-12'), self::t(), $organ->id(), SittingRef::of('sitting-12', Day::of(15), 'evidence:minutes-12'),
            Day::of(15), ['evidence:minutes-12'], PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString($part), PartType::DesignateEditor, ['series' => 'bulletin'], Day::of(15), $evaluation)], $organ);
        $this->commit(resolutions: [$r]);
    }

    private function commit(array $organs = [], array $positions = [], array $resolutions = []): void
    {
        $this->store->commit(self::t(), IdempotencyKey::fromString('k-' . bin2hex(random_bytes(4))), 'f', new Changes(organs: $organs, positions: $positions, resolutions: $resolutions), null);
    }

    /** An editor office for "bulletin" in committee cc, with Asha's term from day 20 on the given basis. */
    private function editorWithTerm(Basis $basis, ?int $until = null, ?Organ $organ = null): Organ
    {
        $organ ??= $this->organ();
        $editor = Position::create(PositionId::fromString('editor'), PositionKind::newsletterEditor('bulletin', UnitRef::of(self::ORG, self::ROOT)), true, Day::of(12),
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

    public function test_the_designated_editor_is_authorised_and_the_answer_explains_itself(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $this->resolution($organ, 'p-3', CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']));

        $a = $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame('t-asha', $a->tenureRef);
        $this->assertSame('editor', $a->positionRef);
        $this->assertSame('worked-out', $a->competenceKind);
        $this->assertSame('art. 9 (statutes-v3)', $a->citation);
        $this->assertSame('res-12', $a->resolutionRef);
        $this->assertSame('p-3', $a->partRef);
        $this->assertSame(1_005, $a->closedThrough, 'the boundary the answer was read at');
    }

    public function test_someone_without_a_term_is_not_authorised(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $this->resolution($organ, 'p-3', CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []));

        $a = $this->check(PersonRef::fromString('P-admin'), FunctionalAct::sendNewsletter('bulletin'), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'an administrator without a term is refused (D-58, D-352)');
        $this->assertSame('no-valid-term', $a->reason);
        $this->assertNull($a->tenureRef);
    }

    public function test_outside_the_term_is_not_authorised(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis(), 30);
        $this->resolution($organ, 'p-3', CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []));

        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 19)->verdict, 'before');
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 30)->verdict, 'the term ended yesterday');
    }

    public function test_an_ended_committee_authorises_no_one_from_its_end(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $this->resolution($organ, 'p-3', CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []));
        $organ->end(Day::of(40), Basis::registrarRecord('evidence:dissolution'));
        $this->commit(organs: [$organ]);

        $this->assertSame(AuthorityVerdict::Authorised, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 39)->verdict);
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 40)->verdict, 'D-145');
    }

    public function test_a_basis_without_established_competence_is_not_authorised(): void
    {
        $organ = $this->editorWithTerm(self::resolutionBasis());
        $this->resolution($organ, 'p-3', CompetenceEvaluation::gapDeclared('art. 9', 'statutes-v3', 'the rules are silent'));

        $a = $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'D-300: a gap never authorises');
        $this->assertSame('competence-not-established', $a->reason);
    }

    public function test_q_s3d_4_a_term_without_a_stored_basis_is_unknown_never_authorised(): void
    {
        $organ = $this->organ();
        $editor = Position::reconstitute(PositionId::fromString('editor'), $organ->id(), self::t(), PositionKind::newsletterEditor('bulletin', UnitRef::of(self::ORG, self::ROOT)),
            true, Day::of(12), [new StoredTenure(TenureId::fromString('t-old'), self::asha(), Day::of(20), null, null, null)], null);
        $this->commit(organs: [$organ], positions: [$editor]);

        $a = $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict, 'validity cannot be established (D-357, D-358)');
        $this->assertSame('basis-not-established', $a->reason);
    }

    public function test_q_s3d_4_a_basis_citing_an_unknown_resolution_is_unknown(): void
    {
        $this->editorWithTerm(self::resolutionBasis());   // res-12 never recorded

        $this->assertSame(AuthorityVerdict::Unknown, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25)->verdict);
    }

    public function test_q_s3d_4_a_rule_effect_basis_for_a_term_is_unknown(): void
    {
        $this->editorWithTerm(Basis::ruleEffect('D-145'));

        $this->assertSame(AuthorityVerdict::Unknown, $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25)->verdict);
    }

    public function test_a_term_recorded_from_evidence_is_authorised_as_recorded_from_evidence(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $a = $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict, 'D-148, D-358');
        $this->assertSame('recorded-from-evidence', $a->competenceKind);
        $this->assertSame('evidence:congress-minutes', $a->citation);
        $this->assertNull($a->resolutionRef);
    }

    public function test_another_series_is_not_authorised(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(self::asha(), FunctionalAct::sendNewsletter('youth-letter'), 25)->verdict);
    }

    public function test_a_moderator_covers_only_their_own_forum(): void
    {
        $organ = $this->organ();
        $moderator = Position::create(PositionId::fromString('mod-central'), PositionKind::forumModerator('forum-central'), false, Day::of(12), Basis::registrarRecord('evidence:office'), $organ);
        $moderator->startTenure(TenureId::fromString('t-ravi'), PersonRef::fromString('P-ravi'), Day::of(20), Basis::registrarRecord('evidence:minutes'), null);
        $this->commit(organs: [$organ], positions: [$moderator]);

        $this->assertSame(AuthorityVerdict::Authorised, $this->check(PersonRef::fromString('P-ravi'), FunctionalAct::moderate('forum-central'), 25)->verdict);
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(PersonRef::fromString('P-ravi'), FunctionalAct::moderate('forum-youth'), 25)->verdict,
            'direct coverage only (D-357, Q-S3D-5)');
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check(PersonRef::fromString('P-ravi'), FunctionalAct::sendNewsletter('forum-central'), 25)->verdict,
            'a moderator is not an editor');
    }

    public function test_gq_1_beyond_the_boundary_the_answer_is_unknown_and_nothing_is_evaluated(): void
    {
        $this->editorWithTerm(Basis::registrarRecord('evidence:congress-minutes'));

        $a = $this->check(self::asha(), FunctionalAct::sendNewsletter('bulletin'), 25, false);

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict, 'never NotAuthorised from incomplete knowledge');
        $this->assertSame('boundary-not-closed', $a->reason);
        $this->assertNull($a->tenureRef);
        $this->assertSame(1, $this->knowledgeCalls, 'one close-then-read per question');
    }
}
