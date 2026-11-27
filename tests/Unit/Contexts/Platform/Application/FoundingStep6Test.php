<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Application;

use App\Contexts\Platform\Application\FoundingRefused;
use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Platform\Application\Ports\BootstrapClaims;
use App\Contexts\Platform\Application\Ports\BootstrapIssue;
use App\Contexts\Platform\Application\Ports\FounderDocuments;
use App\Contexts\Platform\Application\Ports\FoundingRecordsProvisioner;
use App\Contexts\Platform\Application\Ports\FoundingRegistrars;
use App\Contexts\Platform\Application\Ports\FoundingStepLog;
use App\Contexts\Platform\Application\Ports\RegistrarCodeDelivery;
use App\Contexts\Platform\Application\Ports\RegistrarReferences;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\Ports\SyntheticPilots;
use App\Contexts\Platform\Application\RecordFoundingRecords;
use App\Contexts\Platform\Application\WriteFoundingRecords;
use App\Contexts\Platform\Domain\CounterpartyVerification;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Domain\FoundingApplication;
use App\Contexts\Platform\Domain\ServedOrganisation;
use App\Contexts\Platform\Domain\ServiceOperationGrant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-4 … Q-8; I-TDD-02 §9.2–9.4; Platform design F-02/F-03): founding step 6, with fakes.
 *
 * RecordFoundingRecords (the administrator's side): the organisation must be `provisioning` with a locator and a
 * current schema, and a synthetic pilot (Q-8: environment + allow-list, behind SyntheticPilots); only then is the
 * submission handed to the dedicated provisioning process (FoundingRecordsProvisioner).
 *
 * WriteFoundingRecords (inside the dedicated process, routed to its one organisation, Q-4), in this order:
 * 1. file both founding documents (GB-1); 2. the registrar's reference R for the entry `founding:registrar` (Q-5);
 * 3. the founding registrar recorded with person = R (Q-6); 4. the bootstrap operation id recorded in the step log
 * BEFORE the claim (§9.3); 5. the bootstrap claim; 6. the code delivered once to the `.test` address; 7. the operation
 * marked delivered. A crash between issue and delivery is repaired by a DELIBERATE REISSUE under a new op id.
 * Every refusal stops the sequence; nothing later runs.
 */
final class FoundingStep6Test extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    public const R = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';
    private const STATUTES = "%PDF synthetic statutes\0";
    private const NAMING = "%PDF synthetic naming decision";

    /** @var list<string> */
    private array $journal = [];

    private static function submission(?string $address = 'registrar@synthetic-pilot.test'): FoundingSubmission
    {
        return FoundingSubmission::of(
            [
                ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => self::STATUTES, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::STATUTES)],
                ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => self::NAMING, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::NAMING)],
            ],
            statutesRef: 'doc:statutes', namingDecisionRef: 'doc:naming', registrarOffice: 'registrar', registrarFrom: '2026-11-27',
            registrarAddress: $address,
        );
    }

    private static function provisioningEntry(bool $schemaCurrent = true, bool $provisioning = true): ServedOrganisation
    {
        $o = ServedOrganisation::register(TenantId::fromString(self::O),
            new FoundingApplication('founding-evidence:test', '11111111-1111-4111-8111-111111111111', ['22222222-2222-4222-8222-222222222222']));
        if (!$provisioning) {
            return $o;
        }
        $o->recordCounterpartyVerified(new CounterpartyVerification('agreement:' . self::O));
        $o->recordServiceOperationGrant(new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-27T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $o->startProvisioning();
        $o->assignLocator(new DatabaseLocator('test-cluster', 'org_synthetic', 'env:ORG_TEST'));
        if ($schemaCurrent) {
            $o->markSchemaCurrent();
        }

        return $o;
    }

    private static function registry(?ServedOrganisation $entry): ServedOrganisationRepository
    {
        return new class ($entry) implements ServedOrganisationRepository {
            public function __construct(private readonly ?ServedOrganisation $entry)
            {
            }

            public function find(TenantId $id): ?ServedOrganisation
            {
                return $this->entry;
            }

            public function add(ServedOrganisation $organisation): void
            {
                throw new \LogicException('step 6 never adds a registry entry');
            }

            public function save(ServedOrganisation $organisation): void
            {
                throw new \LogicException('step 6 never writes the registry');
            }
        };
    }

    private function pilots(bool $permits = true): SyntheticPilots
    {
        return new class ($permits) implements SyntheticPilots {
            public function __construct(private readonly bool $permits)
            {
            }

            public function permits(TenantId $organisation): bool
            {
                return $this->permits;
            }
        };
    }

    /** @param array<string, string> $refuse port method => reason */
    private function writer(array $refuse = [], ?array $current = null, array $issueAnswers = ['issued']): WriteFoundingRecords
    {
        $j = &$this->journal;
        $documents = new class ($j, $refuse) implements FounderDocuments {
            public function __construct(private array &$j, private readonly array $refuse)
            {
            }

            public function file(TenantId $organisation, string $ref, string $mediaType, string $bytes, string $expectedFingerprint): void
            {
                $this->j[] = "file:{$ref}";
                if (isset($this->refuse['file'])) {
                    throw new FoundingStepRefused($this->refuse['file']);
                }
            }
        };
        $references = new class ($j) implements RegistrarReferences {
            public function __construct(private array &$j)
            {
            }

            public function referenceFor(TenantId $organisation, string $entry): string
            {
                $this->j[] = "reference:{$entry}";

                return FoundingStep6Test::R;
            }
        };
        $registrars = new class ($j, $refuse) implements FoundingRegistrars {
            public function __construct(private array &$j, private readonly array $refuse)
            {
            }

            public function record(TenantId $organisation, string $office, string $person, string $fromDate, string $statutesRef, string $namingDecisionRef): void
            {
                $this->j[] = "registrar:{$office}:{$person}:{$fromDate}:{$statutesRef}:{$namingDecisionRef}";
                if (isset($this->refuse['registrar'])) {
                    throw new FoundingStepRefused($this->refuse['registrar']);
                }
            }
        };
        $log = new class ($j, $current, isset($refuse['supersede'])) implements FoundingStepLog {
            private int $n = 0;
            private int $reads = 0;

            public function __construct(private array &$j, private ?array $current, private readonly bool $supersede)
            {
            }

            public function currentBootstrapOperation(TenantId $organisation): ?array
            {
                // review S6c1-1: a concurrent founding run started a newer operation after this run's first read
                if ($this->supersede && $this->reads++ >= 1) {
                    return ['opId' => 'op-concurrent', 'delivered' => false];
                }

                return $this->current;
            }

            public function startBootstrapOperation(TenantId $organisation): string
            {
                $op = 'op-new-' . ++$this->n;
                $this->j[] = "log-start:{$op}";
                $this->current = ['opId' => $op, 'delivered' => false];

                return $op;
            }

            public function markDelivered(TenantId $organisation, string $opId): void
            {
                $this->j[] = "log-delivered:{$opId}";
            }
        };
        $claims = new class ($j, $refuse, $issueAnswers) implements BootstrapClaims {
            public function __construct(private array &$j, private readonly array $refuse, private array $answers)
            {
            }

            public function issue(TenantId $organisation, string $person, string $foundingDecisionRef, string $bootstrapOpId): BootstrapIssue
            {
                $this->j[] = "claim:{$person}:{$foundingDecisionRef}:{$bootstrapOpId}";
                if (isset($this->refuse['claim'])) {
                    throw new FoundingStepRefused($this->refuse['claim']);
                }

                return match (array_shift($this->answers)) {
                    'issued' => BootstrapIssue::issued('CODE-' . $bootstrapOpId),
                    'redeemed' => BootstrapIssue::alreadyRedeemed(),
                    default => BootstrapIssue::alreadyIssued(),
                };
            }
        };
        $delivery = new class ($j, $refuse) implements RegistrarCodeDelivery {
            public function __construct(private array &$j, private readonly array $refuse)
            {
            }

            public function accepts(string $address): bool
            {
                $this->j[] = "accepts:{$address}";

                return !isset($this->refuse['accepts']);
            }

            public function deliver(TenantId $organisation, string $address, string $code): void
            {
                $this->j[] = "deliver:{$address}:{$code}";
                if (isset($this->refuse['deliver'])) {
                    throw new FoundingStepRefused($this->refuse['deliver']);
                }
            }
        };

        return new WriteFoundingRecords(self::registry(self::provisioningEntry()), $this->pilots(), $documents, $references, $registrars, $log, $claims, $delivery);
    }

    // ---- WriteFoundingRecords ----

    public function test_the_first_run_files_records_logs_issues_delivers_and_marks_delivered_in_that_order(): void
    {
        $this->writer()->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame([
            'file:doc:statutes', 'file:doc:naming',
            'reference:founding:registrar',
            'registrar:registrar:' . self::R . ':2026-11-27:doc:statutes:doc:naming',
            'accepts:registrar@synthetic-pilot.test',
            'log-start:op-new-1',
            'claim:' . self::R . ':doc:naming:op-new-1',
            'deliver:registrar@synthetic-pilot.test:CODE-op-new-1',
            'log-delivered:op-new-1',
        ], $this->journal, 'deliverability is checked before Identity is asked (S6c1-8); the op id is logged before the claim (I-TDD-02 §9.3); R is the registrar\'s person (D-433 Q-6)');
    }

    /** @return list<string> the journal without the idempotent earlier steps */
    private function codeSteps(): array
    {
        return array_values(array_filter($this->journal, static fn (string $e): bool => !str_starts_with($e, 'file:') && !str_starts_with($e, 'reference:')
            && !str_starts_with($e, 'registrar:') && !str_starts_with($e, 'accepts:')));
    }

    public function test_no_code_is_requested_when_it_could_not_be_delivered(): void
    {
        // review S6c1-8: with no delivery for this address, Identity is never asked (no issue / revoke / reissue churn)
        try {
            $this->writer(['accepts' => 'no'])->write(TenantId::fromString(self::O), self::submission());
            $this->fail('a code was requested without a delivery');
        } catch (FoundingStepRefused $e) {
            $this->assertStringNotContainsString('registrar@synthetic-pilot.test', $e->getMessage());
        }
        $this->assertSame([], $this->codeSteps(), 'no op id, no claim, no delivery');
    }

    public function test_a_crash_after_delivery_then_redemption_settles_the_step_instead_of_refusing_for_ever(): void
    {
        // review S6c1-2: op-1's code was delivered, the run crashed before markDelivered, the registrar redeemed it.
        // Identity answers op-1 "already issued" and the reissue "already redeemed": nothing is left to deliver.
        $this->writer(current: ['opId' => 'op-1', 'delivered' => false], issueAnswers: ['already-issued', 'redeemed'])
            ->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame([
            'claim:' . self::R . ':doc:naming:op-1',
            'log-start:op-new-1',
            'claim:' . self::R . ':doc:naming:op-new-1',
            'log-delivered:op-new-1',
        ], $this->codeSteps(), 'settled: the latest operation is marked, so the next repeat returns at once');
    }

    public function test_a_redeemed_bootstrap_on_the_first_answer_also_settles_the_step(): void
    {
        $this->writer(current: ['opId' => 'op-1', 'delivered' => false], issueAnswers: ['redeemed'])
            ->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame(['claim:' . self::R . ':doc:naming:op-1', 'log-delivered:op-1'], $this->codeSteps());
    }

    public function test_a_crash_between_the_log_and_the_claim_is_resumed_on_the_same_op(): void
    {
        // review S6c1-9: op-1 was recorded but Identity never answered; the retry of op-1 issues it now
        $this->writer(current: ['opId' => 'op-1', 'delivered' => false], issueAnswers: ['issued'])
            ->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame([
            'claim:' . self::R . ':doc:naming:op-1',
            'deliver:registrar@synthetic-pilot.test:CODE-op-1',
            'log-delivered:op-1',
        ], $this->codeSteps());
    }

    public function test_already_issued_twice_is_refused_and_nothing_is_delivered(): void
    {
        try {
            $this->writer(current: ['opId' => 'op-1', 'delivered' => false], issueAnswers: ['already-issued', 'already-issued'])
                ->write(TenantId::fromString(self::O), self::submission());
            $this->fail('no refusal');
        } catch (FoundingStepRefused) {
            $this->addToAssertionCount(1);
        }
        $this->assertSame([], array_values(array_filter($this->codeSteps(), static fn (string $e): bool => str_starts_with($e, 'deliver:'))));
    }

    public function test_a_concurrent_run_that_started_a_newer_operation_stops_this_one_before_delivery(): void
    {
        // review S6c1-1 (defence in depth behind the per-organisation lock): this run's op is no longer the latest, so its
        // code was (or will be) revoked by the newer one; delivering it would overwrite the valid code
        try {
            $this->writer(['supersede' => 'yes'])->write(TenantId::fromString(self::O), self::submission());
            $this->fail('delivered a superseded code');
        } catch (FoundingStepRefused $e) {
            $this->assertStringContainsString('concurrent', $e->getMessage());
        }
        $this->assertSame([], array_values(array_filter($this->codeSteps(), static fn (string $e): bool => str_starts_with($e, 'deliver:') || str_starts_with($e, 'log-delivered:'))));
    }

    public function test_a_repeat_after_a_delivered_code_issues_and_delivers_nothing_new(): void
    {
        $this->writer(current: ['opId' => 'op-1', 'delivered' => true])->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame([], array_values(array_filter($this->journal, static fn (string $e): bool => str_starts_with($e, 'claim:') || str_starts_with($e, 'deliver:') || str_starts_with($e, 'log-'))),
            'the code was delivered once; a repeat (the earlier steps are idempotent) sends nothing');
    }

    public function test_a_crash_between_issue_and_delivery_is_repaired_by_a_deliberate_reissue_under_a_new_op_id(): void
    {
        $this->writer(current: ['opId' => 'op-1', 'delivered' => false], issueAnswers: ['already-issued', 'issued'])
            ->write(TenantId::fromString(self::O), self::submission());

        $this->assertSame([
            'claim:' . self::R . ':doc:naming:op-1',
            'log-start:op-new-1',
            'claim:' . self::R . ':doc:naming:op-new-1',
            'deliver:registrar@synthetic-pilot.test:CODE-op-new-1',
            'log-delivered:op-new-1',
        ], $this->codeSteps(),
            'the retry of op-1 returns no code (INV-CLM-5), so delivery is uncertain: a new op id revokes and reissues (§9.3)');
    }

    public function test_each_refusal_stops_the_sequence_and_nothing_later_runs(): void
    {
        $cases = [
            'file' => 'file:doc:statutes',
            'registrar' => 'registrar:',
            'claim' => 'claim:',
            'deliver' => 'deliver:',
        ];
        foreach ($cases as $port => $lastPrefix) {
            $this->journal = [];
            try {
                $this->writer([$port => "{$port} refused"])->write(TenantId::fromString(self::O), self::submission());
                $this->fail("{$port}: no refusal");
            } catch (FoundingStepRefused $e) {
                $this->assertSame("{$port} refused", $e->getMessage());
            }
            $this->assertStringStartsWith($lastPrefix, end($this->journal), "{$port}: the refused call is the last one");
            if ($port === 'deliver') {
                $this->assertNotContains('log-delivered:op-new-1', $this->journal, 'an undelivered code is never marked delivered (the next run reissues)');
            }
        }
    }

    public function test_the_writer_itself_refuses_a_non_synthetic_or_non_provisioning_organisation_before_anything(): void
    {
        $noop = fn (WriteFoundingRecords $w) => $w->write(TenantId::fromString(self::O), self::submission());
        $base = $this->writer();
        $ports = (new \ReflectionClass($base))->getConstructor()->getParameters();
        $this->assertCount(8, $ports);

        foreach ([
            'not a synthetic pilot' => [self::registry(self::provisioningEntry()), $this->pilots(false)],
            'not provisioning' => [self::registry(self::provisioningEntry(provisioning: false)), $this->pilots()],
            'not in the registry' => [self::registry(null), $this->pilots()],
        ] as $what => [$registry, $pilots]) {
            $this->journal = [];
            $w = (new \ReflectionClass(WriteFoundingRecords::class))->newInstanceArgs([$registry, $pilots, ...array_slice($this->portsOf($base), 2)]);
            try {
                $noop($w);
                $this->fail("{$what}: accepted");
            } catch (FoundingRefused) {
                $this->assertSame([], $this->journal, "{$what}: nothing was called");
            }
        }
    }

    /** @return list<object> the writer's constructor arguments, in order */
    private function portsOf(WriteFoundingRecords $w): array
    {
        $out = [];
        foreach ((new \ReflectionClass($w))->getConstructor()->getParameters() as $p) {
            $prop = new \ReflectionProperty($w, $p->getName());
            $out[] = $prop->getValue($w);
        }

        return $out;
    }

    // ---- RecordFoundingRecords (the administrator's side) ----

    private function provisioner(): FoundingRecordsProvisioner
    {
        $j = &$this->journal;

        return new class ($j) implements FoundingRecordsProvisioner {
            public function __construct(private array &$j)
            {
            }

            public function record(TenantId $organisation, FoundingSubmission $submission): void
            {
                $this->j[] = 'provisioner:' . $organisation->value();
            }
        };
    }

    public function test_step_6_is_handed_to_the_dedicated_process_only_for_a_provisioned_synthetic_pilot(): void
    {
        (new RecordFoundingRecords(self::registry(self::provisioningEntry()), $this->pilots(), $this->provisioner()))->record(TenantId::fromString(self::O), self::submission());
        $this->assertSame(['provisioner:' . self::O], $this->journal);

        foreach ([
            'not a synthetic pilot (D-427, Q-8)' => [self::provisioningEntry(), false],
            'not provisioning (Q-8)' => [self::provisioningEntry(provisioning: false), true],
            'schema not current (step 3 not done)' => [self::provisioningEntry(schemaCurrent: false), true],
            'not in the registry' => [null, true],
        ] as $what => [$entry, $permits]) {
            $this->journal = [];
            try {
                (new RecordFoundingRecords(self::registry($entry), $this->pilots($permits), $this->provisioner()))->record(TenantId::fromString(self::O), self::submission());
                $this->fail("{$what}: accepted");
            } catch (FoundingRefused) {
                $this->assertSame([], $this->journal, "{$what}: the dedicated process is never started");
            }
        }
    }

    // ---- FoundingSubmission ----

    public function test_a_submission_names_both_founding_documents_and_carries_them_in_memory_only(): void
    {
        $s = self::submission();
        $this->assertSame(['doc:statutes', 'doc:naming'], array_map(static fn (array $d): string => $d['ref'], $s->documents()));
        $this->assertSame(self::STATUTES, $s->documents()[0]['bytes']);
        $this->assertSame('registrar@synthetic-pilot.test', $s->registrarAddress());

        $bad = [
            'statutes not among the documents' => fn () => FoundingSubmission::of([['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => 'x', 'expectedFingerprint' => 'sha256:' . hash('sha256', 'x')]],
                'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', 'r@x.test'),
            'duplicate reference' => fn () => FoundingSubmission::of([
                ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => 'x', 'expectedFingerprint' => 'sha256:' . hash('sha256', 'x')],
                ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => 'y', 'expectedFingerprint' => 'sha256:' . hash('sha256', 'y')],
                ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => 'z', 'expectedFingerprint' => 'sha256:' . hash('sha256', 'z')]],
                'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', 'r@x.test'),
            'invalid date' => fn () => FoundingSubmission::of(self::submission()->documents(), 'doc:statutes', 'doc:naming', 'registrar', '2026-02-30', 'r@x.test'),
            'empty office' => fn () => FoundingSubmission::of(self::submission()->documents(), 'doc:statutes', 'doc:naming', ' ', '2026-11-27', 'r@x.test'),
            'not an address' => fn () => FoundingSubmission::of(self::submission()->documents(), 'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', 'not-an-address'),
            // review S6c1-10: Governance's Day starts at 0001-01-01 (D-412); year 0 must be refused here, not after the documents are filed
            'year 0' => fn () => FoundingSubmission::of(self::submission()->documents(), 'doc:statutes', 'doc:naming', 'registrar', '0000-01-01', 'r@x.test'),
        ];
        foreach ($bad as $what => $make) {
            try {
                $make();
                $this->fail("{$what}: accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_a_submission_never_shows_its_bytes_or_address_when_printed(): void
    {
        // review S6c1-3: not only print_r / json_encode — var_export, an array cast and get_object_vars ignore __debugInfo
        $s = self::submission();
        ob_start();
        var_dump($s);
        $dump = print_r($s, true) . json_encode($s) . var_export($s, true) . print_r((array) $s, true) . print_r(get_object_vars($s), true) . (string) ob_get_clean();

        $this->assertStringNotContainsString('synthetic statutes', $dump);
        $this->assertStringNotContainsString(bin2hex('synthetic statutes'), $dump);
        $this->assertStringNotContainsString('registrar@synthetic-pilot.test', $dump, 'D-166 / §9.3: no address in logs or dumps');
    }

    public function test_a_submission_cannot_be_serialised(): void
    {
        $this->expectException(\LogicException::class);
        serialize(self::submission());
    }
}
