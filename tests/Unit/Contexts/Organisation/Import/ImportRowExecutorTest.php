<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Organisation\Application\Import\ImportRowExecutor;
use App\Contexts\Organisation\Application\Import\ImportRunEndFailed;
use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Application\Import\Ports\RowResultRecord;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Application\People\IssuePersonReferenceHandler;
use App\Contexts\Organisation\Application\People\PersonCommandOutcome;
use App\Contexts\Organisation\Application\People\PersonCommandResult;
use App\Contexts\Organisation\Infrastructure\Import\MembershipAttestedMembershipRecorder;
use Illuminate\Container\Container;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunFailureReason;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\SqlStateFailureClassifier;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\SequencePersonEntryGenerator;

/**
 * S-5 Step 5, slice 5.3 (PBDIGIT-433; plan Rev 1.4.1 §C.2, §C.7, §G "Executor", "Crash windows"; parent §6.2; D-498;
 * D-500): the import row executor, with S-3 REAL over the People test doubles and every port faked. The fakes refuse a
 * write outside `ImportLock::protect` (R51-5) and keep at most one kept intent per row.
 * - The mapping tables are pinned literally with their counts (R52-4); an unlisted answer fails the run.
 * - D-498 (1): a run-failing S-4 refusal KEEPS the intent; (2): the recorder fingerprint comes from a provisional intent;
 *   (3): seeded property-based state-machine runs.
 * Synthetic data only.
 */
final class ImportRowExecutorTest extends TestCase
{
    private const ORG = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const PKG = 'pkg-1';
    private const RUN = 'run-1';
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

    private ExecLock $lock;
    private ExecRunStore $runStore;
    private ExecRowStore $rows;
    private ExecRecorder $recorder;
    private ExecHoldings $holdings;
    private InMemoryPersonRecordRepository $people;
    private FakePersonReferences $references;
    private SequencePersonEntryGenerator $entries;
    /** When set, S-3's RecordPersonHandler reads through it instead of `$people` (D-503 follow-up, M9b). */
    private ?ExecThrowingPeople $s3People = null;

    protected function setUp(): void
    {
        $this->lock = new ExecLock();
        $this->runStore = new ExecRunStore();
        $this->rows = new ExecRowStore($this->lock);
        $this->recorder = new ExecRecorder();
        foreach (['r-001', 'r-002', 'r-003'] as $row) {
            $this->recorder->rowByMember[ImportIdentifiers::for(self::org(), self::PKG, $row)->memberIdIfNew()] = $row;
        }
        $this->holdings = new ExecHoldings();
        $this->people = new InMemoryPersonRecordRepository();
        $this->references = new FakePersonReferences();
        $this->entries = new SequencePersonEntryGenerator();
        // C2 (R51-5, mutants M6/M12): S-3, Identity and S-4 are never called inside ImportLock::protect
        $lock = $this->lock;
        $this->people->beforeSave = static function () use ($lock): void {
            if ($lock->inside) {
                throw new \LogicException('S-3 was called inside ImportLock::protect (R51-5)');
            }
        };
        $this->references->onCall = static function () use ($lock): void {
            if ($lock->inside) {
                throw new \LogicException('Identity was called inside ImportLock::protect (R51-5)');
            }
        };
        $this->recorder->lock = $lock;
    }

    private static function org(): TenantId
    {
        return TenantId::fromString(self::ORG);
    }

    private static function lease(string $package = self::PKG): ImportLease
    {
        return new ImportLease(self::org(), $package);
    }

    private static function package(string $id = self::PKG): RegisterPackage
    {
        return RegisterPackage::submit($id, '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', 'M-0002', 'Bob Example', '2021-06-01', null, null),
            new PackageRow('r-003', null, null, '2021-06-01', null, null),
        );
    }

    private static function stored(string $id = self::PKG): StoredSubmission
    {
        $p = self::package($id);

        return new StoredSubmission($p, self::FP_P, ValidationSnapshot::of('snap-001', $p, self::FP_P, RegisterValidation::validate($p, [])), self::FP_V);
    }

    private static function cited(string $resolution = 'res-a'): AttestedPart
    {
        return AttestedPart::of($resolution, 'p-att', self::PKG, self::FP_P, 'snap-001', self::FP_V, '2026-11-01', RegisterValidation::VERSION,
            CalendarDate::of(2026, 11, 20), CalendarDate::of(2026, 11, 21));
    }

    private function executor(): ImportRowExecutor
    {
        return new ImportRowExecutor($this->rows, $this->recorder,
            new RecordPersonHandler($this->s3People ?? $this->people, $this->references, $this->entries),
            new IssuePersonReferenceHandler($this->people, $this->references),
            $this->holdings, $this->lock, new ImportRunLifecycle($this->lock, $this->runStore), new SqlStateFailureClassifier());
    }

    /** @return array{state: RunState, ended: bool} */
    private function exec(?CalendarDate $today = null, string $run = self::RUN, ?StoredSubmission $stored = null, string $package = self::PKG,
        ?AttestedPart $cited = null): array
    {
        return $this->executor()->execute(self::lease($package), $run, $stored ?? self::stored(), $cited ?? self::cited(),
            ActorId::fromString('importer-1'), $today ?? CalendarDate::of(2026, 12, 3));
    }

    /** @return array<string, array{0: string, 1: ?string}> row → [latest result value, reason] */
    private function latest(): array
    {
        $out = [];
        foreach ($this->rows->latestResults(self::org(), self::PKG) as $r) {
            $out[$r->row] = [$r->result->value, $r->reason];
        }

        return $out;
    }

    private static function transient(string $state = '40001'): \PDOException
    {
        $e = new \PDOException("transient {$state}");
        $e->errorInfo = [$state];

        return $e;
    }

    // ---- the mapping tables, literal, with count pins (R52-4) ---------------------------------------------------------

    public function test_the_step_a_table_is_exactly_the_parent_table(): void
    {
        self::assertSame([
            'recorded' => 'continue',
            'recorded-reference-pending' => 'issue-reference',
            'already-recorded' => 'continue',
            'member-number-held-by-another-record' => 'final:changed-since-attestation',
            'invalid-input' => 'fail:integrity',
            'store-unavailable' => 'wait:person-store-unavailable',
        ], ImportRowExecutor::STEP_A);
    }

    public function test_the_step_b_table_is_exactly_the_parent_table_plus_s5r13(): void
    {
        self::assertSame([
            'issued' => 'continue',
            'already-issued' => 'continue',
            'identity-unavailable' => 'wait:reference-pending',
            'store-unavailable' => 'wait:person-store-unavailable',
            'concurrent-change' => 'wait:person-concurrent-change',
            'no-such-record' => 'fail:integrity',
            'invalid-input' => 'fail:integrity',
        ], ImportRowExecutor::STEP_B);
    }

    public function test_the_s4_domain_table_is_exactly_the_parent_table(): void
    {
        self::assertSame([
            'membership_already_recorded' => 'final:already-recorded',
            'membership_held_different_facts' => 'final:held',
            'open_ended_term_needs_determination' => 'fail:integrity',
            'effective_date_after_register_reference_date' => 'fail:integrity',
            'invalid_initial_term' => 'fail:integrity',
            'duplicate_fact_id' => 'fail:integrity',
            'admission_basis_missing' => 'fail:integrity',
            'effective_date_after_decision_date' => 'fail:integrity',
        ], ImportRowExecutor::S4_DOMAIN);
    }

    public function test_the_s4_application_table_is_exactly_the_parent_table(): void
    {
        self::assertSame([
            'not_authorised' => [
                'part-not-yet-in-effect' => 'wait:authority-date',
                'before-decision' => 'wait:authority-date',
                'conflicting-attestations' => 'fail:conflicting-attestations',
                'no-such-attestation' => 'fail:attestation-contradicts-pre-check',
                'attestation-does-not-match' => 'fail:attestation-contradicts-pre-check',
                'competence-not-established' => 'fail:attestation-contradicts-pre-check',
            ],
            'authority_undetermined' => [
                'boundary-not-closed' => 'wait:authority-boundary',
                'basis-not-established' => 'final:refused-authority-basis-not-established',
                'competence-undetermined' => 'final:refused-authority-competence-undetermined',
            ],
            'concurrent_modification' => 'wait:membership-concurrent-modification',
            'record_time_unavailable' => 'wait:membership-record-time-unavailable',
            'idempotency_key_conflict' => 'fail:idempotency-key-conflict',
            'member_not_found' => 'fail:integrity',
            'valid_time_not_storable' => 'fail:integrity',
            'own_act_not_applicable' => 'fail:integrity',
            'declaration_not_found' => 'fail:integrity',
        ], ImportRowExecutor::S4_APPLICATION);
    }

    public function test_every_table_decision_names_a_value_of_the_closed_sets(): void
    {
        $tokens = [...array_values(ImportRowExecutor::STEP_A), ...array_values(ImportRowExecutor::STEP_B), ...array_values(ImportRowExecutor::S4_DOMAIN)];
        foreach (ImportRowExecutor::S4_APPLICATION as $entry) {
            $tokens = [...$tokens, ...(is_array($entry) ? array_values($entry) : [$entry])];
        }
        foreach ($tokens as $token) {
            [$kind, $value] = array_pad(explode(':', $token, 2), 2, null);
            match ($kind) {
                'continue', 'issue-reference' => self::assertNull($value),
                'final' => self::assertNotNull(RowResult::tryFrom((string) $value), $token),
                'wait' => self::assertNotNull(RowWaitingReason::tryFrom((string) $value), $token),
                'fail' => self::assertNotNull(RunFailureReason::tryFrom((string) $value), $token),
            };
        }
    }

    public function test_an_unlisted_answer_is_an_unlisted_answer(): void
    {
        $listedA = 0;
        foreach (PersonCommandOutcome::cases() as $o) {
            $decision = ImportRowExecutor::decision(ImportRowExecutor::STEP_A, $o->value);
            isset(ImportRowExecutor::STEP_A[$o->value]) ? $listedA++ : self::assertSame('fail:unlisted-answer', $decision, $o->value);
        }
        self::assertSame(6, $listedA);
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::STEP_B, 'set'));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::S4_DOMAIN, 'period_already_ended'));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, 'not_authorised', 'competence-kind-not-recognised'));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, 'not_authorised', null));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, 'authority_undetermined', 'no-reason-given'));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, 'something_new'));
        self::assertSame('wait:authority-date', ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, 'not_authorised', 'before-decision'));
    }

    // ---- the pass ---------------------------------------------------------------------------------------------------

    public function test_every_importable_row_is_recorded_once_and_the_run_completes(): void
    {
        $result = $this->exec();

        self::assertSame([RunState::Completed, true], [$result['state'], $result['ended']]);
        self::assertSame(['r-001' => ['recorded', null], 'r-002' => ['recorded', null]], $this->latest(), 'the held row r-003 is never executed');
        self::assertSame([[self::RUN, 'completed', null]], $this->runStore->ends);
        foreach ($this->rows->latestResults(self::org(), self::PKG) as $r) {
            self::assertNotNull($r->intent, 'a result at step c cites its intent');
            self::assertFalse($r->intent->released, 'an appended intent stays frozen for good');
            self::assertMatchesRegularExpression('/^person:[0-9a-z-]+$/', (string) $r->entry, 'E is the S-3 person entry');
        }
        self::assertSame(['r-001' => 1, 'r-002' => 1], $this->recorder->appends);
    }

    public function test_the_frozen_intent_carries_the_row_the_citation_the_day_and_s4s_fingerprint(): void
    {
        $this->exec(CalendarDate::of(2026, 12, 3));

        $intent = $this->rows->keptIntent(self::org(), self::PKG, 'r-001')?->intent ?? self::fail('a kept intent');
        self::assertEquals([CalendarDate::of(2020, 1, 15), CalendarDate::of(2027, 1, 14), CalendarDate::of(2026, 12, 3)],
            [$intent->effectiveAt, $intent->initialTermUntil, $intent->recordingDate]);
        self::assertSame(['res-a', 'p-att', self::PKG, self::FP_P, 'snap-001', self::FP_V, '2026-11-01', 'importer-1'],
            [$intent->resolutionRef, $intent->partRef, $intent->package, $intent->packageFingerprint, $intent->snapshot,
                $intent->snapshotFingerprint, $intent->referenceDate, $intent->importer]);
        self::assertSame($this->recorder->fingerprintOf(self::org(), $intent), $intent->recorderFingerprint, 'R52-6 / D-498 (2)');
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-002')?->intent->initialTermUntil, 'no term recorded');
    }

    public function test_a_re_run_skips_final_rows(): void
    {
        $this->exec();
        $calls = $this->recorder->calls;

        $result = $this->exec(run: 'run-2');

        self::assertSame(RunState::Completed, $result['state']);
        self::assertSame($calls, $this->recorder->calls, 'no S-4 call for a final row');
    }

    // ---- re-validation (§C.2 step 1) -----------------------------------------------------------------------------

    public function test_a_row_no_longer_importable_is_changed_since_attestation_and_not_executed(): void
    {
        $this->holdings->holdings = ['M-0002' => NumberHolding::OtherRecord];

        $this->exec();

        self::assertSame(['changed-since-attestation', 'number-already-held'], $this->latest()['r-002']);
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-002'));
        self::assertArrayNotHasKey('r-002', $this->recorder->appends);
    }

    public function test_a_row_with_a_kept_intent_is_never_reclassified_s5r3(): void
    {
        $this->exec();                                            // r-001, r-002 recorded …
        $this->rows->forgetResult('r-002');                      // … then a crash before the result (window d)
        $this->holdings->holdings = ['M-0002' => NumberHolding::OtherRecord];

        $this->exec(run: 'run-2');

        self::assertSame('recorded', $this->latest()['r-002'][0], 'the kept intent is resent, not reclassified');
        self::assertSame(1, $this->recorder->appends['r-002'], 'S-4 returned the original append');
    }

    public function test_a_final_row_is_not_re_judged_by_re_validation(): void
    {
        $this->exec();
        $this->holdings->holdings = ['M-0001' => NumberHolding::OtherRecord];

        $this->exec(run: 'run-2');

        self::assertSame('recorded', $this->latest()['r-001'][0]);
    }

    // ---- steps a and b ------------------------------------------------------------------------------------------------

    public function test_a_person_store_outage_makes_the_row_wait_and_a_re_run_completes_it(): void
    {
        $this->people->unavailable = true;

        $first = $this->exec();

        self::assertSame([RunState::CompletedWithWaiting, true], [$first['state'], $first['ended']]);
        self::assertSame(['person-store-unavailable', 'store-unavailable'], $this->latest()['r-001']);
        self::assertNull($this->rows->latestResults(self::org(), self::PKG)[0]->intent, 'a step-a result carries no intent');
        $this->people->unavailable = false;

        self::assertSame(RunState::Completed, $this->exec(run: 'run-2')['state']);
    }

    public function test_identity_unavailable_waits_with_e_and_a_re_run_issues_the_reference(): void
    {
        $this->references->unavailable = true;

        $this->exec();

        [$result, $reason] = $this->latest()['r-001'];
        self::assertSame(['reference-pending', 'identity-unavailable'], [$result, $reason]);
        self::assertStringStartsWith('person:', (string) $this->rows->latestResults(self::org(), self::PKG)[0]->entry, 'E where one exists');
        $this->references->unavailable = false;

        self::assertSame(RunState::Completed, $this->exec(run: 'run-2')['state']);
        self::assertSame('recorded', $this->latest()['r-001'][0]);
    }

    public function test_a_number_taken_mid_run_is_changed_since_attestation(): void
    {
        (new RecordPersonHandler($this->people, $this->references, $this->entries))
            ->handle(new RecordPerson(self::org(), 'another-package-key', 'Eve Example', 'M-0002', null, 'pkg-other', 'r-9'));

        $this->exec();

        self::assertSame(['changed-since-attestation', 'member-number-held-by-another-record'], $this->latest()['r-002']);
    }

    /** @return iterable<string, array{0: PackageRow, 1: string}> D-525 R5X-5: each shape refusal, and the reason as stored */
    public static function invalidShapes(): iterable
    {
        yield 'startDate' => [new PackageRow('r-001', 'M-0001', 'Ada Example', '15.01.2020', '2027-01-14', null), 'invalid-shape-start-date'];
        yield 'termEnd' => [new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-13-01', null), 'invalid-shape-term-end'];
        yield 'name' => [new PackageRow('r-001', 'M-0001', str_repeat('n', 201), '2020-01-15', '2027-01-14', null), 'invalid-shape-name'];
        yield 'contactEmail' => [new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'not-an-address'), 'invalid-shape-contact-email'];
    }

    /**
     * R5X-5 (D-525; plan §C.3 item 2): a stored snapshot declares r-001 Importable, but re-validation refuses it with
     * `invalid-shape:<field>`. The `changed-since-attestation` result must be STORABLE (the results CHECK, enforced by the
     * double as PostgreSQL does) with the mapped reason, and the run must complete, not fail `own-store-failure`.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('invalidShapes')]
    public function test_a_shape_refusal_on_re_validation_is_stored_with_a_check_safe_reason_r5x_5(PackageRow $row, string $stored): void
    {
        $package = RegisterPackage::submit(self::PKG, '2026-11-01', $row);
        $snapshot = ValidationSnapshot::of('snap-001', $package, self::FP_P, [RowOutcome::of('r-001', OutcomeKind::Importable, null)]);
        self::assertSame(OutcomeKind::Refused, RegisterValidation::validate($package, [])[0]->kind, 'the staging: re-validation refuses r-001');

        $result = $this->exec(stored: new StoredSubmission($package, self::FP_P, $snapshot, self::FP_V));

        self::assertSame(RunState::Completed, $result['state']);
        self::assertSame(['r-001' => ['changed-since-attestation', $stored]], $this->latest());
        self::assertSame([], $this->recorder->calls, 'the row was not executed');
    }

    /**
     * R5X-5 guard (D-525): EVERY reason `RegisterValidation` can produce (its `$refuse(...)`/`$hold(...)` literals, pinned
     * with their count so a new reason is noticed) is CHECK-safe once mapped, and the CHECK-safe ones pass unchanged.
     */
    public function test_every_validation_reason_is_check_safe_once_mapped_r5x_5(): void
    {
        $source = (string) file_get_contents((new \ReflectionClass(RegisterValidation::class))->getFileName());
        preg_match_all('/\$(?:refuse|hold)\(\'([^\']+)\'\)/', $source, $m);
        // D-526 R82-4: every `$refuse(`/`$hold(` call has a single-quoted literal (none escapes the extraction), and every
        // other `RowOutcome::of(` passes `null` (the two closures pass their `$reason` parameter)
        self::assertSame(preg_match_all('/\$(?:refuse|hold)\(/', $source), count($m[1]), 'every reason call site is a literal');
        self::assertSame(2, preg_match_all('/RowOutcome::of\([^\n]*,\s*\$reason\)/', $source), 'the two closures');
        self::assertSame(substr_count($source, 'RowOutcome::of('),
            2 + preg_match_all('/RowOutcome::of\([^\n]*,\s*null\)/', $source), 'no other RowOutcome carries a reason');
        $reasons = array_values(array_unique($m[1]));
        sort($reasons);

        self::assertSame(['contradictory-term', 'invalid-shape:contactEmail', 'invalid-shape:name', 'invalid-shape:startDate',
            'invalid-shape:termEnd', 'member-number-duplicated', 'member-number-invalid', 'member-number-missing',
            'number-already-held', 'start-after-reference-date', 'start-date-unavailable'], $reasons, 'the pinned reason set');
        foreach ($reasons as $reason) {
            $mapped = ImportRowExecutor::storableReason($reason);
            self::assertMatchesRegularExpression(ExecRowStore::REASON_CHECK, (string) $mapped, $reason);
            if (preg_match(ExecRowStore::REASON_CHECK, $reason) === 1) {
                self::assertSame($reason, $mapped, 'a CHECK-safe reason passes unchanged');
            }
        }
        self::assertSame(['invalid-shape-start-date', 'invalid-shape-term-end', 'invalid-shape-name', 'invalid-shape-contact-email'],
            array_map(ImportRowExecutor::storableReason(...), ['invalid-shape:startDate', 'invalid-shape:termEnd', 'invalid-shape:name',
                'invalid-shape:contactEmail']), 'the plan §C.3 item 2 table');
        self::assertNull(ImportRowExecutor::storableReason(null));
        foreach (['a', 'membership_already_recorded', 'x9_y-z', 'number-already-held'] as $safe) {    // the CHECK's whole alphabet
            self::assertSame($safe, ImportRowExecutor::storableReason($safe), "the rule: a CHECK-safe reason passes unchanged ({$safe})");
        }
        // D-526 R82-2: EACH capital, not just the first, and not a run of capitals as one
        self::assertSame(['a-b-c', 'x-y-zw', 'invalid-shape-a-b-cd'],
            array_map(ImportRowExecutor::storableReason(...), ['aBC', 'x:yZw', 'invalid-shape:aBCd']), 'the rule: each capital');
    }

    // ---- step c: S-4's answers --------------------------------------------------------------------------------------

    public function test_an_authority_date_refusal_waits_and_releases_and_a_later_day_freezes_a_fresh_intent(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('not_authorised', 'part-not-yet-in-effect')]];

        $this->exec(CalendarDate::of(2026, 12, 3));

        $r = $this->rows->latestResults(self::org(), self::PKG)[0];
        self::assertSame(['authority-date', 'part-not-yet-in-effect'], [$r->result->value, $r->reason]);
        self::assertTrue($r->intent?->released, 'released together with its result');
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'));

        $this->exec(CalendarDate::of(2026, 12, 4), 'run-2');

        $intent = $this->rows->keptIntent(self::org(), self::PKG, 'r-001')?->intent ?? self::fail('a fresh kept intent');
        self::assertEquals(CalendarDate::of(2026, 12, 4), $intent->recordingDate, 'the later run freezes its own day');
        self::assertSame('recorded', $this->latest()['r-001'][0]);
    }

    public function test_a_permanent_authority_refusal_is_final_and_released(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('authority_undetermined', 'basis-not-established')]];

        $this->exec();

        self::assertSame(['refused-authority-basis-not-established', 'basis-not-established'], $this->latest()['r-001']);
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'));
    }

    public function test_already_recorded_and_held_are_final(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refusedByDomain('membership_already_recorded')],
            'r-002' => [RecorderAnswer::refusedByDomain('membership_held_different_facts')]];

        $this->exec();

        self::assertSame(['r-001' => ['already-recorded', 'membership_already_recorded'], 'r-002' => ['held', 'membership_held_different_facts']], $this->latest());
    }

    /** D-498 (1): a run-failing S-4 refusal keeps the intent; no row result; the run stops. */
    public function test_a_run_failing_refusal_keeps_the_intent_writes_no_result_and_stops_the_run(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('idempotency_key_conflict', null)]];

        $result = $this->exec();

        self::assertSame([RunState::Failed, true], [$result['state'], $result['ended']]);
        self::assertSame([[self::RUN, 'failed', 'idempotency-key-conflict']], $this->runStore->ends);
        self::assertNotNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'the intent is kept');
        self::assertSame([], $this->latest(), 'no row result, and r-002 was not executed');
    }

    public function test_an_unlisted_s4_string_fails_the_run_as_an_unlisted_answer(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('not_authorised', 'competence-kind-not-recognised')]];

        $this->exec();

        self::assertSame([[self::RUN, 'failed', 'unlisted-answer']], $this->runStore->ends);
    }

    public function test_the_fingerprint_is_asserted_before_every_send(): void
    {
        $this->exec();
        $this->rows->forgetResult('r-001');
        $this->recorder->salt = 'the-adapter-changed';         // the stored fingerprint no longer matches the rebuilt command
        $calls = count($this->recorder->calls);

        $this->exec(run: 'run-2');

        self::assertSame([['run-2', 'failed', 'integrity']], array_slice($this->runStore->ends, 1));
        self::assertCount($calls, $this->recorder->calls, 'nothing is sent after a mismatch');
    }

    // ---- exceptions ------------------------------------------------------------------------------------------------

    public function test_a_transient_error_at_s4_waits_keeps_the_intent_reproves_the_lock_and_continues(): void
    {
        $this->recorder->script = ['r-001' => [self::transient('08006')]];

        $result = $this->exec();

        self::assertSame(RunState::CompletedWithWaiting, $result['state']);
        $r = $this->rows->latestResults(self::org(), self::PKG)[0];
        self::assertSame(['membership-unavailable', null], [$r->result->value, $r->reason]);
        self::assertFalse($r->intent?->released, 'an exception never releases an intent');
        self::assertSame('recorded', $this->latest()['r-002'][0], 'the run continues');
        self::assertContains('proof', $this->lock->log, 'the lock is proven again after a transient error');
    }

    public function test_a_failed_lock_proof_after_a_transient_error_stops_every_further_call(): void
    {
        $this->recorder->script = ['r-001' => [self::transient('08006')]];
        $this->lock->loseOnProof = true;

        try {
            $this->exec();
            self::fail('ImportLockLost must propagate');
        } catch (ImportLockLost) {
        }

        self::assertSame(['r-001'], $this->recorder->calls, 'no S-4 call after the lost proof');
        self::assertSame([], $this->runStore->ends, 'no transition after a lost lock');
    }

    /**
     * R53-7 (D-513 J-1, D-515): a lost lock WRAPPED in another exception is still a lost lock. `external()` classifies
     * by the chain and rethrows it; the outer catch must classify by the chain too, so no `end` is attempted and the
     * exception propagates unchanged.
     */
    public function test_a_wrapped_lost_lock_propagates_unchanged_and_attempts_no_end_r53_7(): void
    {
        $wrapped = new \RuntimeException('a driver wrapped the lost lock', 0, new ImportLockLost('lost under the driver (test double)'));
        $this->recorder->script = ['r-001' => [$wrapped]];

        try {
            $this->exec();
            self::fail('the wrapped lost lock must propagate');
        } catch (\Throwable $e) {
            self::assertSame($wrapped, $e, 'propagated unchanged, never wrapped into a run failure');
        }

        self::assertSame([], $this->runStore->ends, 'the lock-loss rule: no transition after a lost lock');
    }

    public function test_a_non_transient_exception_fails_the_run_keeps_the_intent_and_propagates(): void
    {
        $crash = new \RuntimeException('S-4 blew up');
        $this->recorder->script = ['r-001' => [$crash]];

        try {
            $this->exec();
            self::fail('the exception must propagate');
        } catch (\RuntimeException $e) {
            self::assertSame($crash, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'unexpected-exception']], $this->runStore->ends);
        self::assertNotNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'));
    }

    public function test_an_end_failed_that_throws_otherwise_is_import_run_end_failed_with_both(): void
    {
        $crash = new \RuntimeException('S-4 blew up');
        $secondary = new \RuntimeException('run row unwritable');
        $this->recorder->script = ['r-001' => [$crash]];
        $this->runStore->throwOnEnd = [$secondary];

        try {
            $this->exec();
            self::fail('ImportRunEndFailed expected');
        } catch (ImportRunEndFailed $e) {
            self::assertSame($crash, $e->getPrevious());
            self::assertSame($secondary, $e->endFailure);
        }
    }

    public function test_an_end_failed_that_loses_the_lock_is_a_new_import_lock_lost_with_the_original(): void
    {
        $crash = new \RuntimeException('S-4 blew up');
        $this->recorder->script = ['r-001' => [$crash]];
        $this->lock->loseOnEnd = true;

        try {
            $this->exec();
            self::fail('ImportLockLost expected');
        } catch (ImportLockLost $e) {
            self::assertSame($crash, $e->getPrevious());
            self::assertStringContainsString('lost while ending', $e->getMessage(), 'the secondary message is carried');
        }
    }

    public function test_an_own_store_write_failure_fails_the_run_even_when_transient(): void
    {
        $this->rows->failAppend = self::transient('40001');

        try {
            $this->exec();
            self::fail('the own-store failure must propagate');
        } catch (\PDOException) {
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
    }

    public function test_an_own_store_read_failure_fails_the_run(): void
    {
        $this->rows->failRead = new \RuntimeException('cannot read the results');

        try {
            $this->exec();
            self::fail('the own-store failure must propagate');
        } catch (\RuntimeException) {
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
    }

    public function test_the_final_end_losing_the_lock_propagates_with_no_further_transition(): void
    {
        $this->lock->loseOnEnd = true;

        try {
            $this->exec();
            self::fail('ImportLockLost expected');
        } catch (ImportLockLost) {
        }

        self::assertSame([], $this->runStore->ends);
    }

    public function test_the_final_end_throwing_otherwise_records_one_own_store_failure_and_propagates_the_original(): void
    {
        $original = new \RuntimeException('run row unwritable');
        $this->runStore->throwOnEnd = [$original];

        try {
            $this->exec();
            self::fail('the original must propagate');
        } catch (\RuntimeException $e) {
            self::assertSame($original, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
    }

    // ---- slice 8.1 (D-522): the unit gaps R5X-1, R5X-2, R53-5, R5X-6, R6-4 -----------------------------------------

    /**
     * R5X-1: a once-only lock loss at the store, on the final `end`. The test above loses the lock on EVERY protect of the
     * lifecycle, so a second `end` attempt would be refused as well and stay invisible; here the second attempt would
     * succeed, so it is counted.
     */
    public function test_a_once_only_lock_loss_on_the_final_end_makes_exactly_one_end_call_and_propagates_that_loss_r5x_1(): void
    {
        $lost = new ImportLockLost('lost once on the final end (test double)');
        $this->runStore->throwOnEnd = [$lost];

        try {
            $this->exec();
            self::fail('the lock loss must propagate');
        } catch (\Throwable $e) {
            self::assertSame($lost, $e, 'the very lock-loss instance, never wrapped');
        }

        self::assertSame(1, $this->runStore->endCalls, 'exactly one end call: no transition after a lost lock');
        self::assertSame([], $this->runStore->ends);
    }

    /** R5X-2: a kept-intents read failure fails the run `own-store-failure` before any row is executed. */
    public function test_a_kept_intents_read_failure_fails_the_run_own_store_failure_r5x_2(): void
    {
        $failure = new \RuntimeException('cannot read the kept intents (test double)');
        $this->rows->failKeptIntents = $failure;

        try {
            $this->exec();
            self::fail('the own-store failure must propagate');
        } catch (\Throwable $e) {
            self::assertSame($failure, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
        self::assertSame([], $this->recorder->calls, 'no row was executed');
    }

    /** R5X-2: a holdings read failure fails the run `own-store-failure` before any row is executed. */
    public function test_a_holdings_read_failure_fails_the_run_own_store_failure_r5x_2(): void
    {
        $failure = new \RuntimeException('cannot read the holdings (test double)');
        $this->holdings->failOf = $failure;

        try {
            $this->exec();
            self::fail('the own-store failure must propagate');
        } catch (\Throwable $e) {
            self::assertSame($failure, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
        self::assertSame([], $this->recorder->calls, 'no row was executed');
    }

    /** R5X-2: a `freeze` failure, even a transient one, fails the run `own-store-failure`, and nothing is sent to S-4. */
    public function test_a_freeze_failure_fails_the_run_own_store_failure_even_when_transient_r5x_2(): void
    {
        $failure = self::transient('40001');
        $this->rows->failFreeze = $failure;

        try {
            $this->exec();
            self::fail('the own-store failure must propagate');
        } catch (\Throwable $e) {
            self::assertSame($failure, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends);
        self::assertSame([], $this->recorder->calls, 'no intent was frozen, so nothing was sent');
    }

    /**
     * R53-5 (S5V-3): a re-run that cites ANOTHER agreeing part (another resolution and part) and names ANOTHER importer
     * resends the kept intent unchanged, and builds no fresh one (a fresh one would be swallowed by "first writer wins" in
     * the double, so the redundant-freeze counter is the discriminating assertion).
     */
    public function test_a_kept_intent_governs_a_re_run_citing_another_part_and_naming_another_importer_r53_5(): void
    {
        $this->assertTheKeptIntentGovernsARerun(self::otherPart(), 'importer-2');
    }

    /** D-523 R81-3: another agreeing part alone (the same importer). */
    public function test_a_kept_intent_governs_a_re_run_citing_only_another_part_r53_5(): void
    {
        $this->assertTheKeptIntentGovernsARerun(self::otherPart(), 'importer-1');
    }

    /** D-523 R81-3: another importer alone (the same part). */
    public function test_a_kept_intent_governs_a_re_run_naming_only_another_importer_r53_5(): void
    {
        $this->assertTheKeptIntentGovernsARerun(self::cited(), 'importer-2');
    }

    private static function otherPart(): AttestedPart
    {
        return AttestedPart::of('res-b', 'p-att-2', self::PKG, self::FP_P, 'snap-001', self::FP_V, '2026-11-01',
            RegisterValidation::VERSION, CalendarDate::of(2026, 11, 20), CalendarDate::of(2026, 11, 21));
    }

    private function assertTheKeptIntentGovernsARerun(AttestedPart $cited, string $importer): void
    {
        $this->recorder->script = ['r-001' => [self::transient('08006')]];
        $this->exec();                                                     // r-001 waits; its intent is kept
        $kept = $this->rows->keptIntent(self::org(), self::PKG, 'r-001') ?? self::fail('a kept intent');
        $this->recorder->sent = [];

        $this->executor()->execute(self::lease(), 'run-2', self::stored(), $cited, ActorId::fromString($importer),
            CalendarDate::of(2026, 12, 3));

        $sent = array_values(array_filter($this->recorder->sent, static fn (array $s): bool => $s[0] === 'r-001'));
        self::assertSame([['r-001', $kept->intent]], $sent, 'exactly the kept intent was sent, once');
        self::assertSame(['res-a', 'p-att', 'importer-1'], [$sent[0][1]->resolutionRef, $sent[0][1]->partRef, $sent[0][1]->importer]);
        self::assertSame(0, $this->rows->redundantFreezes, 'no fresh intent was built for a row with a kept intent');
        self::assertSame('recorded', $this->latest()['r-001'][0]);
    }

    /**
     * R5X-6 (J-5 (a), D-513; plan §C.3 item 3): PINNED KNOWN LIMITATION. A table-driven run failure (here S-4's
     * `idempotency_key_conflict`) ends the run through `finish`; when that `end(failed, idempotency-key-conflict)` throws,
     * `finish` makes ONE `end(failed, own-store-failure)`, which succeeds, and the first end's exception propagates. The
     * table reason is then recorded nowhere: not on the run, not in the exception. A re-run reproduces the table failure.
     */
    public function test_a_table_failure_whose_end_throws_loses_the_table_reason_pinned_r5x_6(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('idempotency_key_conflict', null)]];
        $first = new \RuntimeException('run row unwritable (test double)');
        $this->runStore->throwOnEnd = [$first];

        try {
            $this->exec();
            self::fail('the first end\'s exception must propagate');
        } catch (\Throwable $e) {
            self::assertSame($first, $e);
            self::assertNull($e->getPrevious());
            self::assertStringNotContainsString('idempotency', $e->getMessage(), 'the table reason is not in the exception');
        }

        self::assertSame(2, $this->runStore->endCalls);
        self::assertSame([[self::RUN, 'failed', 'idempotency-key-conflict'], [self::RUN, 'failed', 'own-store-failure']],
            $this->runStore->attempts, 'D-523 R81-1: the end that threw carried the table reason; the one retry did not');
        self::assertSame([[self::RUN, 'failed', 'own-store-failure']], $this->runStore->ends, 'the table reason is not on the run');
        self::assertNotNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'the intent is kept for the re-run');
    }

    /**
     * D-523 R81-2: the PRE-SEND `fingerprintOf` (the stored fingerprint asserted before every send) is outside `external()`
     * too. A transient failure there fails the run `unexpected-exception`, never `integrity` and never a wait, and nothing
     * is sent. D-524: the throwing call is identified by its input: it carried the KEPT intent's stored fingerprint, not
     * `PROVISIONAL_FINGERPRINT` (which `newIntent`'s call would carry if the executor wrongly built a new intent).
     */
    public function test_a_transient_exception_at_the_pre_send_fingerprint_check_fails_the_run_unexpected_exception_r81_2(): void
    {
        $this->recorder->script = ['r-001' => [self::transient('08006')]];
        $this->exec();                                                     // r-001 waits; its intent is kept
        $kept = $this->rows->keptIntent(self::org(), self::PKG, 'r-001') ?? self::fail('a kept intent');
        $failure = self::transient('40001');
        $this->recorder->failFingerprint = $failure;
        $this->recorder->sent = [];
        $this->recorder->fingerprinted = [];

        try {
            $this->exec(run: 'run-2');
            self::fail('the exception must propagate');
        } catch (\Throwable $e) {
            self::assertSame($failure, $e);
        }

        self::assertSame([['run-2', 'failed', 'unexpected-exception']], array_slice($this->runStore->ends, 1));
        self::assertSame([], $this->recorder->sent, 'nothing was sent');
        self::assertSame([$kept->intent->recorderFingerprint], $this->recorder->fingerprinted,
            'D-524: the one fingerprint call of run 2, the one that threw, was the pre-send check of the kept intent');
        self::assertNotSame(ImportRowExecutor::PROVISIONAL_FINGERPRINT, $kept->intent->recorderFingerprint);
    }

    /**
     * R6-4 (D-516 (3)): a TRANSIENT exception that reaches the outer catch unwrapped fails the run `unexpected-exception`;
     * only a lost lock skips the end. Here the throwing call is `newIntent`'s `fingerprintOf` (no kept intent yet); the
     * pre-send call is pinned by the R81-2 test above.
     */
    public function test_a_transient_exception_reaching_the_outer_catch_fails_the_run_unexpected_exception_r6_4(): void
    {
        $failure = self::transient('40001');
        $this->recorder->failFingerprint = $failure;

        try {
            $this->exec();
            self::fail('the exception must propagate');
        } catch (\Throwable $e) {
            self::assertSame($failure, $e);
        }

        self::assertSame([[self::RUN, 'failed', 'unexpected-exception']], $this->runStore->ends);
    }

    public function test_a_lost_cas_on_the_final_end_is_reported_not_thrown(): void
    {
        $this->runStore->cas = false;

        self::assertSame([RunState::Completed, false], array_values($this->exec()));
    }

    public function test_an_exception_in_the_executors_own_code_is_unexpected(): void
    {
        $bad = new StoredSubmission(RegisterPackage::submit(self::PKG, '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test')),
            self::FP_P, self::stored()->snapshot, self::FP_V);            // a snapshot whose row r-002 is not in the package

        try {
            $this->exec(stored: $bad);
            self::fail('an exception must propagate');
        } catch (\Throwable $e) {
            self::assertNotInstanceOf(ImportLockLost::class, $e);
        }

        self::assertSame('unexpected-exception', $this->runStore->ends[0][2] ?? null);
    }

    // ---- R51-5, R51-6 ------------------------------------------------------------------------------------------------

    public function test_every_own_store_write_is_inside_protect_r51_5(): void
    {
        $this->exec();

        self::assertSame(0, $this->rows->writesOutsideProtect);
        self::assertGreaterThan(0, $this->rows->writes);
    }

    public function test_the_run_the_intents_and_the_results_name_the_leases_package_r51_6(): void
    {
        try {
            $this->exec(stored: self::stored('pkg-2'));
            self::fail('a package other than the lease\'s must be refused');
        } catch (\Throwable) {
        }

        self::assertSame([], $this->recorder->calls);
        self::assertSame('unexpected-exception', $this->runStore->ends[0][2] ?? null);
    }

    // ---- crash windows (a)–(d) (parent §6.2) ------------------------------------------------------------------------

    public function test_crash_window_a_after_s3_committed_the_record(): void
    {
        $crashed = false;
        $this->references->onCall = function () use (&$crashed): void {   // S-3 asks Identity AFTER its commit
            if (!$crashed) {
                $crashed = true;
                throw new \RuntimeException('crash after step a committed');
            }
        };
        try {
            $this->exec();
            self::fail('the crash must propagate');
        } catch (\RuntimeException) {
        }
        self::assertSame(1, $this->people->count(), 'the record was committed before the crash');

        $this->exec(run: 'run-2');

        self::assertSame(['recorded', 'recorded'], [$this->latest()['r-001'][0], $this->latest()['r-002'][0]]);
        self::assertSame(2, $this->people->count(), 'S-3 replayed its own record: no duplicate');
        self::assertSame(['r-001' => 1, 'r-002' => 1], $this->recorder->appends);
    }

    public function test_crash_window_b_after_the_reference_was_issued_before_the_intent(): void
    {
        $this->recorder->failFingerprint = new \RuntimeException('crash after step b, before c0');
        try {
            $this->exec();
            self::fail('the crash must propagate');
        } catch (\RuntimeException) {
        }
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'no intent was frozen');
        self::assertSame('unexpected-exception', $this->runStore->ends[0][2] ?? null, 'R53-1: not an own-store failure');

        $this->exec(run: 'run-2');

        self::assertSame('recorded', $this->latest()['r-001'][0]);
        self::assertSame(1, $this->recorder->appends['r-001']);
    }

    public function test_crash_window_c_after_the_append_with_a_later_day_is_recorded_with_the_original_day(): void
    {
        $this->recorder->crashAfterAppend = ['r-001'];
        try {
            $this->exec(CalendarDate::of(2026, 12, 3));
        } catch (\RuntimeException) {
        }

        $this->exec(CalendarDate::of(2026, 12, 5), 'run-2');

        self::assertSame('recorded', $this->latest()['r-001'][0]);
        self::assertSame(1, $this->recorder->appends['r-001'], 'the resend returned the original append');
        self::assertEquals(CalendarDate::of(2026, 12, 3), $this->rows->keptIntent(self::org(), self::PKG, 'r-001')?->intent->recordingDate);
    }

    public function test_crash_window_d_the_result_write_fails_after_the_append(): void
    {
        $this->rows->failAppend = new \RuntimeException('result write failed');
        try {
            $this->exec();
        } catch (\RuntimeException) {
        }
        $this->rows->failAppend = null;

        $this->exec(run: 'run-2');

        self::assertSame('recorded', $this->latest()['r-001'][0]);
        self::assertSame(1, $this->recorder->appends['r-001']);
    }

    // ---- D-501 follow-up: C1 (R53-1) and C2 (R53-2) -----------------------------------------------------------------

    /** C1: a Domain refusal while the intent is built (here a padded citation) is the executor's own code, not the store. */
    public function test_a_failure_building_the_intent_is_unexpected_not_own_store_c1(): void
    {
        try {
            $this->exec(cited: self::cited('res-a '));
            self::fail('the RowIntent refusal must propagate');
        } catch (\InvalidArgumentException) {
        }

        self::assertSame([[self::RUN, 'failed', 'unexpected-exception']], $this->runStore->ends);
        self::assertNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'nothing was frozen');
    }

    /** M1 / S5R-13 family: an S-3 `invalid-input` at step a fails the run `integrity` (a kept intent bypasses re-validation). */
    public function test_an_s3_invalid_input_at_step_a_fails_the_run_integrity_m1(): void
    {
        $this->exec();
        $this->rows->forgetResult('r-001');                     // a kept intent, no result (window d)
        $p = RegisterPackage::submit(self::PKG, '2026-11-01',
            new PackageRow('r-001', 'M 0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', 'M-0002', 'Bob Example', '2021-06-01', null, null),
            new PackageRow('r-003', null, null, '2021-06-01', null, null));
        $tampered = new StoredSubmission($p, self::FP_P, self::stored()->snapshot, self::FP_V);   // a member number S-3 refuses

        $result = $this->exec(run: 'run-2', stored: $tampered);

        self::assertSame(RunState::Failed, $result['state']);
        self::assertSame(['run-2', 'failed', 'integrity'], $this->runStore->ends[1]);
    }

    /** M2 / M10 (disclosed reading 1): the person-answer contract checks, through the extracted decision. */
    public function test_a_person_answer_without_e_or_r_is_integrity_m2_m10(): void
    {
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_A, PersonCommandResult::of(PersonCommandOutcome::Recorded), true),
            '`recorded` with no E and no R');
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_A, PersonCommandResult::of(PersonCommandOutcome::RecordedReferencePending), true),
            'a recorded person with no E');
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_A, PersonCommandResult::of(PersonCommandOutcome::AlreadyRecorded), true),
            '`already-recorded` with no E');
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_B, PersonCommandResult::of(PersonCommandOutcome::Issued), false),
            '`issued` with no R');
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_B, PersonCommandResult::of(PersonCommandOutcome::AlreadyIssued), false),
            '`already-issued` with no R');
        self::assertSame('wait:person-store-unavailable', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_A, PersonCommandResult::of(PersonCommandOutcome::StoreUnavailable), true));
        self::assertSame('fail:integrity', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_B, PersonCommandResult::of(PersonCommandOutcome::NoSuchRecord), false));
        self::assertSame('fail:unlisted-answer', ImportRowExecutor::personDecision(ImportRowExecutor::STEP_A, PersonCommandResult::of(PersonCommandOutcome::Set), true));
    }

    /** M3: a lost compare-and-set on the release fails the run `integrity`, and nothing is written. */
    public function test_a_lost_release_cas_fails_the_run_integrity_m3(): void
    {
        $this->recorder->script = ['r-001' => [RecorderAnswer::refused('not_authorised', 'part-not-yet-in-effect')]];
        $this->rows->releaseCas = false;

        $this->exec();

        self::assertSame([[self::RUN, 'failed', 'integrity']], $this->runStore->ends);
        self::assertSame([], $this->latest());
    }

    /** M9 (F12-1): a waiting result at step a carries no intent, even while the row has a kept intent. */
    public function test_a_step_a_result_carries_no_intent_even_with_a_kept_intent_m9(): void
    {
        $this->exec();
        $this->rows->forgetResult('r-001');
        $this->people->unavailable = true;

        $this->exec(run: 'run-2');

        $r = $this->rows->latestByRow()['r-001'];
        self::assertSame('person-store-unavailable', $r->result->value);
        self::assertNull($r->intent, 'no intent_id at step a (F12-1)');
        self::assertNotNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'the kept intent stays');
    }

    /**
     * M9b (the slice 5.3 follow-up verification): a TRANSIENT error escaping S-3 at step a waits with no intent, even
     * while the row has a kept intent — the other step-a waiting site, not the S-3 `store-unavailable` answer above.
     */
    public function test_a_transient_error_at_step_a_waits_with_no_intent_even_with_a_kept_intent_m9b(): void
    {
        $this->exec();
        $this->rows->forgetResult('r-001');
        $this->s3People = new ExecThrowingPeople($this->people, self::transient('40001'));

        $this->exec(run: 'run-2');

        self::assertTrue($this->s3People->thrown, 'the transient error was raised inside S-3');
        $r = $this->rows->latestByRow()['r-001'];
        self::assertSame(['person-store-unavailable', null], [$r->result->value, $r->reason], 'the transient-error wait, not an S-3 answer');
        self::assertNull($r->intent, 'no intent_id at step a (F12-1)');
        self::assertNotNull($this->rows->keptIntent(self::org(), self::PKG, 'r-001'), 'the kept intent stays');
    }

    /** M13 (F12-6 (a)): an `end(failed)` that loses its compare-and-set → the ORIGINAL propagates. */
    public function test_an_end_failed_losing_its_cas_propagates_the_original_m13(): void
    {
        $crash = new \RuntimeException('S-4 blew up');
        $this->recorder->script = ['r-001' => [$crash]];
        $this->runStore->cas = false;

        try {
            $this->exec();
            self::fail('the original must propagate');
        } catch (\RuntimeException $e) {
            self::assertSame($crash, $e);
        }
    }

    /** F11-6 (F14-1): the final end throws otherwise, and the ONE `end(failed, own-store-failure)` then loses its CAS. */
    public function test_the_final_end_failing_then_the_second_end_losing_its_cas_propagates_the_original(): void
    {
        $original = new \RuntimeException('run row unwritable');
        $this->runStore->throwOnEnd = [$original];
        $this->runStore->cas = false;

        try {
            $this->exec();
            self::fail('the original must propagate');
        } catch (\RuntimeException $e) {
            self::assertSame($original, $e);
        }
        self::assertSame(2, $this->runStore->endCalls, 'exactly one second attempt');
    }

    /** F11-6 (F14-1): the final end throws otherwise, and the second end loses the lock → a new ImportLockLost. */
    public function test_the_final_end_failing_then_the_second_end_losing_the_lock_is_a_new_import_lock_lost(): void
    {
        $original = new \RuntimeException('run row unwritable');
        $this->runStore->throwOnEnd = [$original, new ImportLockLost('lost on the second end (test double)')];

        try {
            $this->exec();
            self::fail('ImportLockLost expected');
        } catch (ImportLockLost $e) {
            self::assertSame($original, $e->getPrevious());
            self::assertStringContainsString('lost on the second end', $e->getMessage());
        }
    }

    /** F11-6 (F14-1): the final end throws otherwise, and the second end throws otherwise → ImportRunEndFailed with both. */
    public function test_the_final_end_failing_then_the_second_end_failing_is_import_run_end_failed(): void
    {
        $original = new \RuntimeException('run row unwritable');
        $secondary = new \RuntimeException('still unwritable');
        $this->runStore->throwOnEnd = [$original, $secondary];

        try {
            $this->exec();
            self::fail('ImportRunEndFailed expected');
        } catch (ImportRunEndFailed $e) {
            self::assertSame($original, $e->getPrevious());
            self::assertSame($secondary, $e->endFailure);
        }
    }

    /** R53-4: the REAL adapter's fingerprint of the provisional intent equals that of the frozen one (D-498 (2)). */
    public function test_the_real_adapters_fingerprint_ignores_the_recorder_fingerprint_r53_4(): void
    {
        $this->exec();
        $frozen = $this->rows->keptIntent(self::org(), self::PKG, 'r-001')?->intent ?? self::fail('a kept intent');
        $fields = get_object_vars($frozen);
        $fields['recorderFingerprint'] = ImportRowExecutor::PROVISIONAL_FINGERPRINT;
        $provisional = RowIntent::of(...array_values($fields));
        $real = new MembershipAttestedMembershipRecorder(new Container());

        self::assertSame($real->fingerprintOf(self::org(), $provisional), $real->fingerprintOf(self::org(), $frozen));
    }

    // ---- D-498 (3): seeded property-based state-machine runs ---------------------------------------------------------

    /** @return iterable<string, array{int}> */
    public static function seeds(): iterable
    {
        foreach ([11, 23, 37, 41, 59, 61, 73, 89, 97, 101, 211, 307, 401, 503, 601, 701, 809, 907, 1009, 2027] as $seed) {
            yield "seed {$seed}" => [$seed];
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('seeds')]
    public function test_random_runs_keep_every_invariant(int $seed): void
    {
        mt_srand($seed);
        $answers = static fn (): mixed => match (mt_rand(0, 11)) {
            0 => RecorderAnswer::refused('not_authorised', 'part-not-yet-in-effect'),
            1 => RecorderAnswer::refused('authority_undetermined', 'boundary-not-closed'),
            2 => RecorderAnswer::refused('concurrent_modification', null),
            3 => self::transient('40P01'),
            4 => new \RuntimeException('crash'),
            5 => 'crash-after-append',
            6 => RecorderAnswer::refused('idempotency_key_conflict', null),     // a run-failing (`fail:`) answer
            default => null,                                   // S-4's own behaviour
        };
        // C3 (R53-3): the first three runs FORCE each fault family, so each invariant is exercised on every seed
        $exercised = ['lock-lost' => 0, 'fail-answer' => 0, 'store-fault' => 0];
        for ($runNo = 1; $runNo <= 8; $runNo++) {
            $mode = [1 => 'store-fault', 2 => 'fail-answer', 3 => 'lose-lock'][$runNo] ?? 'random';
            $this->people->unavailable = $mode === 'random' && mt_rand(0, 9) === 0;
            $this->references->unavailable = $mode === 'random' && mt_rand(0, 9) === 0;
            $this->recorder->script = ['r-001' => [$answers()], 'r-002' => [$answers()]];
            if ($mode === 'store-fault') {
                $this->recorder->script = [];                      // S-4's own behaviour, so a result write is reached and fails
            }
            if ($mode === 'fail-answer') {
                $this->recorder->script = ['r-001' => [RecorderAnswer::refused('idempotency_key_conflict', null)], 'r-002' => [RecorderAnswer::refused('idempotency_key_conflict', null)]];
            }
            $this->rows->failAppend = $mode === 'store-fault' || ($mode === 'random' && mt_rand(0, 19) === 0) ? new \RuntimeException('result write failed') : null;
            $this->lock->loseOnNthProtect = $mode === 'lose-lock' ? 1 : ($mode === 'random' && mt_rand(0, 9) === 0 ? mt_rand(1, 4) : 0);
            $this->lock->protects = 0;
            $endsBefore = count($this->runStore->ends);
            $finalBefore = array_filter($this->rows->latestByRow(), static fn (RowResultRecord $r) => $r->isFinal());
            $keptBefore = $this->rows->keptIntents(self::org(), self::PKG);
            $resultsBefore = count($this->rows->results);
            $this->rows->releasedRows = [];
            $this->rows->redundantFreezes = 0;
            $this->recorder->releasingRefusals = [];
            $this->recorder->failingAnswers = 0;
            $this->recorder->callsByRow = [];
            $faultsBefore = $this->rows->appendFaults;
            $lockLost = false;
            try {
                $this->exec(CalendarDate::of(2026, 12, 2 + $runNo), "run-{$runNo}");
            } catch (ImportLockLost) {
                $lockLost = true;
            } catch (\Throwable) {
            }
            $exercised['lock-lost'] += $lockLost ? 1 : 0;
            $exercised['fail-answer'] += $this->recorder->failingAnswers;
            $exercised['store-fault'] += $this->rows->appendFaults - $faultsBefore;
            $where = "seed {$seed} run {$runNo} ({$mode})";

            // the executor never freezes over a kept intent (a kept intent governs, S5V-3) — the double would hide it
            self::assertSame(0, $this->rows->redundantFreezes, "{$where}: froze over a kept intent");
            // a kept intent from before the run is resent unchanged: it is still kept, or released together with a result
            foreach ($keptBefore as $kept) {
                $now = $this->rows->keptIntent(self::org(), self::PKG, $kept->row);
                self::assertTrue($now === null || $now->intentId === $kept->intentId, "{$where}: kept intent of {$kept->row} replaced");
            }
            // a final row is never re-judged, and S-4 is never called for it
            foreach ($finalBefore as $row => $record) {
                self::assertSame($record->seq, $this->rows->latestByRow()[$row]->seq, "{$where}: final row {$row} re-judged");
                self::assertArrayNotHasKey($row, $this->recorder->callsByRow, "{$where}: S-4 called for final row {$row}");
            }
            // only a row-result S-4 refusal of THIS run releases (never an exception, never a `fail:` answer)
            foreach ($this->rows->releasedRows as $row) {
                self::assertContains($row, $this->recorder->releasingRefusals, "{$where}: {$row} released without a releasing refusal");
            }
            // a lost lock never ends a run; otherwise exactly one end, in an allowed state
            $newEnds = array_slice($this->runStore->ends, $endsBefore);
            if ($lockLost) {
                self::assertSame([], $newEnds, "{$where}: no end after a lost lock");
            } else {
                self::assertCount(1, $newEnds, "{$where}: exactly one end");
                self::assertContains($newEnds[0][1], ['completed', 'completed-with-waiting', 'failed'], $where);
            }
            self::assertGreaterThanOrEqual($resultsBefore, count($this->rows->results), "{$where}: results are append-only");
            // structural sanity (guaranteed by the doubles themselves, disclosed in evidence 32 — not executor evidence)
            foreach (['r-001', 'r-002'] as $row) {
                self::assertLessThanOrEqual(1, $this->rows->keptCount($row));
                self::assertLessThanOrEqual(1, $this->recorder->appends[$row] ?? 0);
            }
        }
        $this->rows->failAppend = null;
        $this->lock->loseOnNthProtect = 0;
        foreach ($exercised as $family => $count) {
            self::assertGreaterThan(0, $count, "seed {$seed}: the {$family} path was never exercised");
        }
        // a final eventual run with every fault off completes
        $this->people->unavailable = $this->references->unavailable = false;
        $this->recorder->script = [];
        $this->recorder->crashAfterAppend = [];
        self::assertSame(RunState::Completed, $this->exec(CalendarDate::of(2026, 12, 20), 'run-final')['state'], "seed {$seed}: converges");
        $appends = $this->recorder->appends;
        ksort($appends, SORT_STRING);                          // the order rows were appended in is not the invariant
        self::assertSame(['r-001' => 1, 'r-002' => 1], $appends, "seed {$seed}: one fact per row");
    }
}

// ---- test doubles -------------------------------------------------------------------------------------------------------

final class ExecLock implements ImportLock
{
    public bool $inside = false;
    public bool $loseOnProof = false;
    public bool $loseOnEnd = false;
    /** C3: lose the lock on the Nth protect of a run (0 = never); `protects` is reset by the test per run */
    public int $loseOnNthProtect = 0;
    public int $protects = 0;
    /** @var list<string> */
    public array $log = [];

    public function acquire(TenantId $organisation, string $package): ?ImportLease
    {
        return new ImportLease($organisation, $package);
    }

    public function protect(ImportLease $lease, \Closure $operation): mixed
    {
        if ($this->inside) {
            throw new \LogicException('protect never nests');
        }
        if ($this->loseOnNthProtect > 0 && ++$this->protects === $this->loseOnNthProtect) {
            throw new ImportLockLost("lost on protect #{$this->protects} (test double)");
        }
        $f = new \ReflectionFunction($operation);
        if ($f->getClosureThis() === null && $f->getStaticVariables() === []) {         // the executor's no-op lock proof
            $this->log[] = 'proof';
            if ($this->loseOnProof) {
                throw new ImportLockLost('lost on the proof (test double)');
            }
        }
        if ($this->loseOnEnd && $f->getClosureThis() instanceof ImportRunLifecycle) {
            throw new ImportLockLost('the lock was lost while ending (test double)');
        }
        $this->inside = true;
        try {
            return $operation();
        } finally {
            $this->inside = false;
        }
    }

    public function release(ImportLease $lease): LockRelease
    {
        return LockRelease::Released;
    }
}

final class ExecRunStore implements ImportRunStore
{
    /** @var list<array{0: string, 1: string, 2: ?string}> */
    public array $ends = [];
    public bool $cas = true;
    /** @var list<\Throwable> */
    public array $throwOnEnd = [];

    public function interruptStale(TenantId $organisation, string $package): int
    {
        return 0;
    }

    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        return 'run-x';
    }

    public int $endCalls = 0;
    /** @var list<array{0: string, 1: string, 2: ?string}> D-523 R81-1: every ATTEMPTED end, including those that throw */
    public array $attempts = [];

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        $this->endCalls++;
        $this->attempts[] = [$run, $to->value, $reason];
        if ($this->throwOnEnd !== []) {
            throw array_shift($this->throwOnEnd);
        }
        if (!$this->cas) {
            return false;
        }
        $this->ends[] = [$run, $to->value, $reason];

        return true;
    }

    public function runs(TenantId $organisation, string $package): array
    {
        return [];
    }
}

final class ExecRowStore implements ImportRowStore
{
    /** D-525 R5X-5: the results CHECK `org_import_row_results_reason` (migration 500600), enforced on every stored reason */
    public const REASON_CHECK = '/^[a-z][a-z0-9_-]{0,63}$/D';     // D-526 R82-3: `D`, so a trailing newline is refused, as by `~`

    /** @var list<StoredRowIntent> every frozen intent, released ones replaced in place */
    public array $intents = [];
    /** @var list<RowResultRecord> */
    public array $results = [];
    /** @var list<string> intent ids released */
    public array $releases = [];
    public int $writes = 0;
    public int $writesOutsideProtect = 0;
    public ?\Throwable $failAppend = null;
    public ?\Throwable $failRead = null;
    /** D-522 R5X-2: the kept-intents read throws this */
    public ?\Throwable $failKeptIntents = null;
    /** D-522 R5X-2: `freeze` throws this, inside `protect` */
    public ?\Throwable $failFreeze = null;
    /** C2 (M3): false → releaseWithResult loses its compare-and-set */
    public bool $releaseCas = true;
    /** C3: freezes attempted while the row already had a kept intent (the executor must use the kept one) */
    public int $redundantFreezes = 0;
    /** @var list<string> rows released (reset by the test per run) */
    public array $releasedRows = [];
    public int $appendFaults = 0;
    private int $next = 0;

    public function __construct(private readonly ExecLock $lock)
    {
    }

    private function write(): void
    {
        $this->writes++;
        if (!$this->lock->inside) {
            $this->writesOutsideProtect++;
            throw new \LogicException('an own-store write outside ImportLock::protect (R51-5)');
        }
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?StoredRowIntent
    {
        foreach ($this->intents as $i) {
            if ($i->row === $row && !$i->released) {
                return $i;
            }
        }

        return null;
    }

    public function keptCount(string $row): int
    {
        return count(array_filter($this->intents, static fn (StoredRowIntent $i) => $i->row === $row && !$i->released));
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): StoredRowIntent
    {
        $this->write();
        if ($this->failFreeze !== null) {
            throw $this->failFreeze;
        }
        $kept = $this->keptIntent($organisation, $package, $row);
        if ($kept !== null) {
            $this->redundantFreezes++;

            return $kept;
        }
        $stored = new StoredRowIntent('intent-' . ++$this->next, $row, $run, $intent, false);
        $this->intents[] = $stored;

        return $stored;
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        $this->write();
        if (!$this->releaseCas) {
            return false;
        }
        foreach ($this->intents as $k => $i) {
            if ($i->intentId === $intentId && !$i->released) {
                $before = [$this->intents, $this->results, $this->releases];
                $this->intents[$k] = new StoredRowIntent($i->intentId, $i->row, $i->runId, $i->intent, true);
                $this->releases[] = $intentId;
                try {
                    $this->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);
                } catch (\Throwable $e) {
                    [$this->intents, $this->results, $this->releases] = $before;   // both or neither
                    throw $e;
                }
                $this->releasedRows[] = $row;

                return true;
            }
        }

        return false;
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        $this->write();
        if ($this->failAppend !== null) {
            $this->appendFaults++;
            throw $this->failAppend;
        }
        if ($reason !== null && preg_match(self::REASON_CHECK, $reason) !== 1) {     // D-525 R5X-5: as PostgreSQL would refuse it
            throw new \LogicException("org_import_row_results_reason CHECK refuses '{$reason}' (test double of migration 500600)");
        }
        $seq = 1 + max([0, ...array_map(static fn (RowResultRecord $r) => $r->row === $row ? $r->seq : 0, $this->results)]);
        $intent = null;
        foreach ($this->intents as $i) {
            if ($i->intentId === $intentId) {
                $intent = $i;
            }
        }
        $this->results[] = new RowResultRecord($row, $seq, $run, $result, $reason, $entry, $intent);

        return $seq;
    }

    /** @return array<string, RowResultRecord> */
    public function latestByRow(): array
    {
        $latest = [];
        foreach ($this->results as $r) {
            if (!isset($latest[$r->row]) || $r->seq > $latest[$r->row]->seq) {
                $latest[$r->row] = $r;
            }
        }
        ksort($latest, SORT_STRING);

        return $latest;
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        if ($this->failRead !== null) {
            throw $this->failRead;
        }
        $out = [];
        foreach ($this->latestByRow() as $r) {
            $intent = null;
            foreach ($this->intents as $i) {
                if ($r->intent !== null && $i->intentId === $r->intent->intentId) {
                    $intent = $i;
                }
            }
            $out[] = new RowResultRecord($r->row, $r->seq, $r->runId, $r->result, $r->reason, $r->entry, $intent);
        }

        return $out;
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        if ($this->failKeptIntents !== null) {
            throw $this->failKeptIntents;
        }

        return array_values(array_filter($this->intents, static fn (StoredRowIntent $i) => !$i->released));
    }

    /** Test-only: simulate a crash before the result was written (window d) by removing the row's results. */
    public function forgetResult(string $row): void
    {
        $this->results = array_values(array_filter($this->results, static fn (RowResultRecord $r) => $r->row !== $row));
    }
}

/**
 * S-4 as a test double: the fingerprint is a hash of every command field except the recorder fingerprint and the key
 * (as S-4's); `record` answers a scripted value per row, or S-4's own behaviour — an identical key returns the ORIGINAL
 * append, another key for an appended row is `membership_already_recorded`.
 */
final class ExecRecorder implements AttestedMembershipRecorder
{
    /** @var array<string, list<mixed>> row → answers to give before S-4's own behaviour */
    public array $script = [];
    /** @var list<string> rows whose first append crashes AFTER the append */
    public array $crashAfterAppend = [];
    /** @var list<string> */
    public array $calls = [];
    /** @var list<array{0: string, 1: RowIntent}> D-522 R53-5: every intent sent, with its row */
    public array $sent = [];
    /** @var list<string> D-524: the `recorderFingerprint` of every intent passed to `fingerprintOf` (incl. the one that throws) */
    public array $fingerprinted = [];
    /** @var array<string, int> row → appended facts */
    public array $appends = [];
    /** @var array<string, string> row → the key that appended */
    private array $keys = [];
    public int $refusalsAnswered = 0;
    public string $salt = '';
    /** @var array<string, string> memberIdIfNew → row (set by the test from ImportIdentifiers) */
    public array $rowByMember = [];
    public ?\Throwable $failFingerprint = null;
    /** C2 (M6): S-4 must never be called inside ImportLock::protect */
    public ?ExecLock $lock = null;
    /** @var list<string> rows answered this run with a refusal whose decision is a row result (final or waiting) */
    public array $releasingRefusals = [];
    public int $failingAnswers = 0;
    /** @var array<string, int> */
    public array $callsByRow = [];

    private function noteRefusal(string $row, RecorderAnswer $answer): void
    {
        $decision = $answer->domainRefusal() !== null
            ? ImportRowExecutor::decision(ImportRowExecutor::S4_DOMAIN, $answer->domainRefusal())
            : ImportRowExecutor::decision(ImportRowExecutor::S4_APPLICATION, (string) $answer->applicationRefusal(), $answer->authorityReason());
        str_starts_with($decision, 'fail:') ? $this->failingAnswers++ : $this->releasingRefusals[] = $row;
    }

    public function fingerprintOf(TenantId $organisation, RowIntent $intent): string
    {
        $this->fingerprinted[] = $intent->recorderFingerprint;
        if ($this->failFingerprint !== null) {
            $e = $this->failFingerprint;
            $this->failFingerprint = null;
            throw $e;
        }
        $fields = get_object_vars($intent);
        unset($fields['recorderFingerprint'], $fields['idempotencyKey']);

        return 'record-attested:' . hash('sha256', $this->salt . $organisation->value() . serialize($fields));
    }

    public function record(TenantId $organisation, RowIntent $intent): RecorderAnswer
    {
        if ($this->lock?->inside === true) {
            throw new \LogicException('S-4 was called inside ImportLock::protect (R51-5)');
        }
        $row = $this->rowByMember[$intent->memberIdIfNew] ?? throw new \LogicException('an intent for an unknown row (test double)');
        $this->calls[] = $row;
        $this->sent[] = [$row, $intent];
        $this->callsByRow[$row] = ($this->callsByRow[$row] ?? 0) + 1;
        $scripted = isset($this->script[$row]) && $this->script[$row] !== [] ? array_shift($this->script[$row]) : null;
        if ($scripted instanceof \Throwable) {
            throw $scripted;
        }
        if ($scripted instanceof RecorderAnswer) {
            $this->refusalsAnswered++;
            if (!$scripted->isAppended()) {
                $this->noteRefusal($row, $scripted);
            }

            return $scripted;
        }
        if (isset($this->keys[$row])) {
            if ($this->keys[$row] === $intent->idempotencyKey) {
                return RecorderAnswer::appended();                         // the ORIGINAL append (S5R-12)
            }
            $this->refusalsAnswered++;
            $answer = RecorderAnswer::refusedByDomain('membership_already_recorded');
            $this->noteRefusal($row, $answer);

            return $answer;
        }
        $this->keys[$row] = $intent->idempotencyKey;
        $this->appends[$row] = ($this->appends[$row] ?? 0) + 1;
        if ($scripted === 'crash-after-append' || in_array($row, $this->crashAfterAppend, true)) {
            $this->crashAfterAppend = array_values(array_diff($this->crashAfterAppend, [$row]));
            throw new \RuntimeException('crash after the append (window c)');
        }

        return RecorderAnswer::appended();
    }
}

final class ExecHoldings implements NumberHoldings
{
    /** @var array<string, NumberHolding> */
    public array $holdings = [];
    /** D-522 R5X-2: the holdings read throws this */
    public ?\Throwable $failOf = null;

    public function of(TenantId $organisation, RegisterPackage $package): array
    {
        if ($this->failOf !== null) {
            throw $this->failOf;
        }

        return $this->holdings;
    }
}

/** Delegates to the People double; the first `findByRecordingKey` throws `$error` once, so an exception escapes S-3. */
final class ExecThrowingPeople implements \App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository
{
    public bool $thrown = false;

    public function __construct(private readonly InMemoryPersonRecordRepository $inner, private readonly \Throwable $error)
    {
    }

    public function find(TenantId $organisation, \App\Contexts\Organisation\Domain\People\PersonEntry $entry): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord
    {
        return $this->inner->find($organisation, $entry);
    }

    public function findByRecordingKey(TenantId $organisation, \App\Contexts\Organisation\Domain\People\RecordingKey $key): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord
    {
        if (!$this->thrown) {
            $this->thrown = true;
            throw $this->error;
        }

        return $this->inner->findByRecordingKey($organisation, $key);
    }

    public function findByImportOrigin(TenantId $organisation, \App\Contexts\Organisation\Domain\People\ImportOrigin $origin): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord
    {
        return $this->inner->findByImportOrigin($organisation, $origin);
    }

    public function findByMemberNumber(TenantId $organisation, \App\Contexts\Organisation\Domain\People\MemberNumber $number): ?\App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord
    {
        return $this->inner->findByMemberNumber($organisation, $number);
    }

    public function findByReference(TenantId $organisation, \App\Contexts\Organisation\Domain\People\IssuedPersonRef $ref): ?\App\Contexts\Organisation\Domain\People\PersonRecord
    {
        return $this->inner->findByReference($organisation, $ref);
    }

    public function referencesCarried(TenantId $organisation): array
    {
        return $this->inner->referencesCarried($organisation);
    }

    public function save(\App\Contexts\Organisation\Domain\People\PersonRecord $record, ?int $expectedVersion): void
    {
        $this->inner->save($record, $expectedVersion);
    }
}
