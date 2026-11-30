<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\Ports\AnswerKind;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingRequest;
use App\Contexts\Governance\Application\Organisational\RecordingPipeline;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Infrastructure\Organisational\FoundingRegistrarRecordingAuthority;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;

/**
 * First-working-journey S-1 (D-393; technical contract TC-7; D-148, D-391): G-1, the recording-authority adapter.
 * The founding registrar may record a Governance act when the request names the registrar's own office and holder,
 * on or after the registrar's commencement day, for the same organisation, and the statutes and the naming decision
 * the registrar was recorded from are filed. Nothing else is consulted: in particular no bootstrap claim (D-391 (5)).
 */
final class FoundingRegistrarRecordingAuthorityTest extends TestCase
{
    private const ORG_A = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const ORG_B = 'bbbbbbbb-2222-4222-8222-222222222222';
    private const ORG_C = 'cccccccc-3333-4333-8333-333333333333';

    private InMemoryFiledDocuments $filed;

    /** @var list<string> organisation ids the repository was asked about */
    private array $asked = [];

    protected function setUp(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'statutes-2019');
        $this->filed->file(TenantId::fromString(self::ORG_A), 'naming-decision-2026');
    }

    private function registrars(): FoundingRegistrarRepository
    {
        $asked = &$this->asked;

        return new class ($asked) implements FoundingRegistrarRepository {
            /** @param list<string> $asked */
            public function __construct(private array &$asked)
            {
            }

            public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
            {
                $this->asked[] = $organisation->value();

                return match ($organisation->value()) {
                    'aaaaaaaa-1111-4111-8111-111111111111' => FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('registrar-office'), PersonRef::fromString('P-registrar'), Day::of(100), 'statutes-2019', 'naming-decision-2026'),
                    // organisation C has its own, different founding registrar
                    'cccccccc-3333-4333-8333-333333333333' => FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('registrar-office'), PersonRef::fromString('P-c-registrar'), Day::of(100), 'statutes-c', 'naming-decision-c'),
                    default => null,
                };
            }
        };
    }

    private function adapter(): FoundingRegistrarRecordingAuthority
    {
        return new FoundingRegistrarRecordingAuthority($this->registrars(), $this->filed);
    }

    private static function request(string $org = self::ORG_A, string $person = 'P-registrar', string $office = 'registrar-office', int $day = 100, RecordingAct $act = RecordingAct::EstablishOrgan): RecordingRequest
    {
        return new RecordingRequest(TenantId::fromString($org), PersonRef::fromString($person), PositionId::fromString($office), Day::of($day), $act, IdempotencyKey::fromString('k-1'));
    }

    public function test_the_founding_registrar_may_record_on_the_commencement_day_and_the_evidence_names_the_basis(): void
    {
        $answer = $this->adapter()->check(self::request(day: 100));

        $this->assertSame(AnswerKind::Authorised, $answer->kind);
        foreach (['founding-registrar', 'registrar-office', 'P-registrar', '100', 'statutes-2019', 'naming-decision-2026'] as $part) {
            $this->assertStringContainsString($part, $answer->detail);
        }
    }

    public function test_the_founding_registrar_may_record_after_the_commencement_day(): void
    {
        $this->assertSame(AnswerKind::Authorised, $this->adapter()->check(self::request(day: 250))->kind);
    }

    /** @return iterable<string, array{RecordingAct}> */
    public static function everyRecordingAct(): iterable
    {
        foreach (RecordingAct::cases() as $act) {
            yield $act->value => [$act];
        }
    }

    #[DataProvider('everyRecordingAct')]
    public function test_every_recording_act_is_answered_by_the_same_registrar_rule(RecordingAct $act): void
    {
        $this->assertSame(AnswerKind::Authorised, $this->adapter()->check(self::request(act: $act))->kind);
        $this->assertSame(AnswerKind::Refused, $this->adapter()->check(self::request(person: 'P-other', act: $act))->kind);
    }

    public function test_a_day_before_the_commencement_day_is_refused(): void
    {
        $answer = $this->adapter()->check(self::request(day: 99));

        $this->assertSame(AnswerKind::Refused, $answer->kind);
        $this->assertStringContainsString('before', $answer->detail);
    }

    public function test_another_person_is_refused(): void
    {
        $this->assertSame(AnswerKind::Refused, $this->adapter()->check(self::request(person: 'P-other'))->kind);
    }

    public function test_another_office_is_refused(): void
    {
        $this->assertSame(AnswerKind::Refused, $this->adapter()->check(self::request(office: 'treasurer-office'))->kind);
    }

    public function test_an_organisation_without_a_founding_registrar_is_undetermined_and_only_that_organisation_is_asked(): void
    {
        $answer = $this->adapter()->check(self::request(org: self::ORG_B));

        $this->assertSame(AnswerKind::Undetermined, $answer->kind);
        $this->assertSame([self::ORG_B], $this->asked, 'the registrar of another organisation is never consulted');
    }

    public function test_the_registrar_of_one_organisation_is_refused_for_another_organisation(): void
    {
        $orgC = TenantId::fromString(self::ORG_C);
        $this->filed->file($orgC, 'statutes-c');
        $this->filed->file($orgC, 'naming-decision-c');

        $answer = $this->adapter()->check(self::request(org: self::ORG_C));   // A's registrar asks to record for C

        $this->assertSame(AnswerKind::Refused, $answer->kind);
        $this->assertSame([self::ORG_C], $this->asked, 'only organisation C is consulted');
        $this->assertSame(AnswerKind::Authorised, $this->adapter()->check(self::request(org: self::ORG_C, person: 'P-c-registrar'))->kind, "C's own registrar may record for C");
    }

    public function test_unfiled_statutes_make_the_answer_undetermined(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'naming-decision-2026');

        $answer = $this->adapter()->check(self::request());

        $this->assertSame(AnswerKind::Undetermined, $answer->kind);
        $this->assertStringContainsString('statutes-2019', $answer->detail);
    }

    public function test_an_unfiled_naming_decision_makes_the_answer_undetermined(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'statutes-2019');

        $answer = $this->adapter()->check(self::request());

        $this->assertSame(AnswerKind::Undetermined, $answer->kind);
        $this->assertStringContainsString('naming-decision-2026', $answer->detail);
    }

    public function test_documents_filed_for_another_organisation_do_not_count(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_B), 'statutes-2019');
        $this->filed->file(TenantId::fromString(self::ORG_B), 'naming-decision-2026');

        $this->assertSame(AnswerKind::Undetermined, $this->adapter()->check(self::request())->kind);
    }

    public function test_through_the_recording_pipeline_authorised_records_refused_records_nothing_and_undetermined_waits(): void
    {
        $store = new InMemoryGovernanceStore();
        $pipeline = new RecordingPipeline($store, $this->adapter());
        $org = TenantId::fromString(self::ORG_A);
        $run = static fn (RecordingRequest $request, string $key) => $pipeline->run($org, IdempotencyKey::fromString($key), 'fp-' . $key, $request,
            static fn (): Changes => new Changes(events: [new \stdClass()]));

        $this->assertSame(OutcomeKind::Recorded, $run(self::request(), 'k-ok')->kind);
        $this->assertSame(OutcomeKind::Refused, $run(self::request(person: 'P-other'), 'k-no')->kind);

        $this->filed = new InMemoryFiledDocuments();
        $waiting = (new RecordingPipeline($store, $this->adapter()))->run($org, IdempotencyKey::fromString('k-wait'), 'fp-wait', self::request(),
            static fn (): Changes => new Changes(events: [new \stdClass()]));
        $this->assertSame(OutcomeKind::Waiting, $waiting->kind);
    }

    // ---- S-6e characterisation (D-452 D-S1 (A); plan Rev 2.1 §5.2, §7.1): pinned BEFORE the eligibility rule is extracted.
    //      Exact kinds, exact reasons, the exact Authorised evidence, office precedence and the read sequence must not change.

    /** @var list<string> document refs isFiled() was asked about, in order */
    private array $filedReads = [];

    private function spyingAdapter(): FoundingRegistrarRecordingAuthority
    {
        $reads = &$this->filedReads;
        $inner = $this->filed;
        $filed = new class ($inner, $reads) implements \App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments {
            /** @param list<string> $reads */
            public function __construct(private InMemoryFiledDocuments $inner, private array &$reads)
            {
            }

            public function isFiled(TenantId $organisation, string $documentRef): bool
            {
                $this->reads[] = $documentRef;

                return $this->inner->isFiled($organisation, $documentRef);
            }
        };

        return new FoundingRegistrarRecordingAuthority($this->registrars(), $filed);
    }

    /** @return iterable<string, array{string, string, string, int, AnswerKind, string, list<string>}> */
    public static function pinnedAnswers(): iterable
    {
        yield 'no registrar' => [self::ORG_B, 'P-registrar', 'registrar-office', 100, AnswerKind::Undetermined,
            'no founding registrar is recorded for this organisation (D-148, D-167)', []];
        yield 'another person' => [self::ORG_A, 'P-other', 'registrar-office', 100, AnswerKind::Refused,
            'the recorder is not the founding registrar', []];
        yield 'another office' => [self::ORG_A, 'P-registrar', 'treasurer-office', 100, AnswerKind::Refused,
            'the recording office is not the founding registrar\'s office', []];
        yield 'another office AND a day before commencement: the office refusal wins' => [self::ORG_A, 'P-registrar', 'treasurer-office', 99, AnswerKind::Refused,
            'the recording office is not the founding registrar\'s office', []];
        yield 'a day before commencement' => [self::ORG_A, 'P-registrar', 'registrar-office', 99, AnswerKind::Refused,
            'the recording day is before the founding registrar\'s commencement day', []];
        yield 'authorised' => [self::ORG_A, 'P-registrar', 'registrar-office', 100, AnswerKind::Authorised,
            'founding-registrar: office registrar-office held by P-registrar from day 100; recorded from statutes statutes-2019 and naming decision naming-decision-2026 (filed); recording, not deciding (D-148)',
            ['statutes-2019', 'naming-decision-2026']];
    }

    /** @param list<string> $expectedReads */
    #[DataProvider('pinnedAnswers')]
    public function test_s6e_characterisation_exact_answer_and_read_sequence(string $org, string $person, string $office, int $day, AnswerKind $kind, string $detail, array $expectedReads): void
    {
        $answer = $this->spyingAdapter()->check(self::request(org: $org, person: $person, office: $office, day: $day));

        $this->assertSame($kind, $answer->kind);
        $this->assertSame($detail, $answer->detail);
        $this->assertSame($expectedReads, $this->filedReads, 'the documents are read only after holder, office and day pass, statutes first');
    }

    public function test_s6e_characterisation_unfiled_statutes_exact_reason_and_the_naming_decision_is_not_read(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'naming-decision-2026');

        $answer = $this->spyingAdapter()->check(self::request());

        $this->assertSame(AnswerKind::Undetermined, $answer->kind);
        $this->assertSame('the founding document statutes-2019 is not filed for this organisation', $answer->detail);
        $this->assertSame(['statutes-2019'], $this->filedReads);
    }

    public function test_s6e_characterisation_unfiled_naming_decision_exact_reason(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'statutes-2019');

        $answer = $this->spyingAdapter()->check(self::request());

        $this->assertSame(AnswerKind::Undetermined, $answer->kind);
        $this->assertSame('the founding document naming-decision-2026 is not filed for this organisation', $answer->detail);
        $this->assertSame(['statutes-2019', 'naming-decision-2026'], $this->filedReads);
    }
}
