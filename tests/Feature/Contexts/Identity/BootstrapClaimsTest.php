<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Identity;

use App\Contexts\Identity\Application\ClaimOutcome;
use App\Contexts\Identity\Application\IssueBootstrapClaim;
use App\Contexts\Identity\Application\IssueBootstrapClaimCommand;
use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\RedeemClaim;
use App\Contexts\Identity\Application\RedeemClaimCommand;
use App\Contexts\Identity\Application\RedemptionOutcome;
use App\Contexts\Identity\Application\RedemptionRefusal;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\PostgresRedemptionThrottle;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;

/**
 * PBDIGIT-419 S-6a on PostgreSQL (I-6; I-TDD-02 §4 INV-CLM-2 … -6, §5 BootstrapSlot, §6.2 bootstrap rows, §9.3, §14;
 * D-196, D-199, D-427, D-428, D-429): the founding registrar's bootstrap claim for the registrar's reference R of O.
 * - issue: BootstrapSlot (O) → ClaimSlot (O, R) → every `issued` bootstrap row of O → idempotency on bootstrapOpId →
 *   one t_check → BootstrapSlot.redeemedAt null → R unbound → no active ordinary claim → revoke every locked bootstrap
 *   row → create; all in one transaction;
 * - redemption of a bootstrap code: BootstrapSlot (O) first, and on success the permanent marker is set;
 * - the generic Replace / Revoke never touch a bootstrap claim;
 * - the database itself keeps the marker permanent and at most one bootstrap row `issued` per O.
 * The "O is in provisioning" precondition is the provisioning caller's (S-6c), not Identity's.
 */
final class BootstrapClaimsTest extends MembershipPostgresTestCase
{
    private TenantId $o;
    private OrganisationPersonRef $r;

    protected function setUp(): void
    {
        parent::setUp();
        $this->o = TenantId::fromString((string) Str::uuid());
        $this->r = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('registrar-' . Str::random(8)));
    }

    private static function store(?\Closure $afterDecision = null): PostgresClaims
    {
        return new PostgresClaims(DB::connection(), $afterDecision);
    }

    private static function permitted(): BootstrapClaimsPermitted
    {
        return new class implements BootstrapClaimsPermitted {
            public function permitted(): bool
            {
                return true;
            }
        };
    }

    private function bootstrap(string $opId, ?PostgresClaims $store = null, ?OrganisationPersonRef $r = null): ClaimOutcome
    {
        return (new IssueBootstrapClaim(self::permitted(), $store ?? self::store(), new RandomClaimCodes()))
            ->issue(new IssueBootstrapClaimCommand($this->o, $r ?? $this->r, 'founding-decision-1', $opId));
    }

    /** An active legacy users row = an Account (as in RedeemClaimTest). */
    private static function account(): AccountId
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's6a', 'slug' => 's6a-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $id = (string) Str::uuid();
        DB::table('users')->insert(['id' => $id, 'organisation_id' => $org, 'name' => 'Synthetic registrar', 'region' => 'x', 'email' => "s6a-{$id}@example.test",
            'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        (new PostgresAccountDirectory(DB::connection()))->activePersonOf(AccountId::fromString($id));

        return AccountId::fromString($id);
    }

    private function redeem(AccountId $account, ClaimCode $code, ?PostgresClaims $store = null): RedemptionOutcome
    {
        $current = new class ($account) implements CurrentAccount {
            public function __construct(private readonly AccountId $account)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->account;
            }
        };
        $throttle = new PostgresRedemptionThrottle(DB::connection(), perCode: 5, perClient: 10, windowSeconds: 900, clientKeySecret: 'test-throttle-secret-0123456789abcdef');

        return (new RedeemClaim($current, new PostgresAccountDirectory(DB::connection()), $store ?? self::store(), $throttle))
            ->redeem(new RedeemClaimCommand($code->value(), 'client-' . Str::random(6)));
    }

    private function slot(): ?object
    {
        return DB::selectOne('SELECT redeemed_at, redeemed_claim_id FROM identity_bootstrap_slots WHERE organisation_id = ?', [$this->o->value()]);
    }

    /** @return list<object> */
    private function bootstrapRows(): array
    {
        return DB::select("SELECT claim_id, state FROM identity_claims WHERE organisation_id = ? AND kind = 'bootstrap' ORDER BY issued_at", [$this->o->value()]);
    }

    // ---- issuance (INV-CLM-4, -5; D-196, D-199) ----

    public function test_the_first_bootstrap_issuance_creates_one_claim_with_the_platform_default_window_and_no_governance_evidence(): void
    {
        $out = $this->bootstrap('op-1');

        $this->assertSame('issued', $out->status);
        $this->assertNotNull($out->code);
        $row = DB::selectOne('SELECT * FROM identity_claims WHERE claim_id = ?', [$out->claimId]);
        $this->assertSame(['bootstrap', 'issued', 14, 'platform-default', 'op-1', 'founding-decision-1'],
            [$row->kind, $row->state, (int) $row->window_days, $row->window_source, $row->issuance_id, $row->founding_decision_ref]);
        $this->assertNull($row->authority_request_id, 'D-196: a bootstrap claim is not checked with manage-claims, so no authority request is consumed');
        $this->assertSame($out->code->hash(), $row->code_hash, 'INV-ID-7: only the hash is stored');
        $this->assertSame(0, DB::table('identity_consumed_authority_requests')->where('claim_id', $out->claimId)->count());
        $slot = $this->slot();
        $this->assertNotNull($slot, 'BootstrapSlot (O) created if absent');
        $this->assertNull($slot->redeemed_at);
        $this->assertSame(1, DB::table('identity_claim_audit')->where('claim_id', $out->claimId)->where('event', 'bootstrap-claim-issued')->count());
    }

    public function test_a_retry_with_the_same_operation_id_returns_already_issued_without_a_code(): void
    {
        $first = $this->bootstrap('op-1');
        $retry = $this->bootstrap('op-1');

        $this->assertSame('already-issued', $retry->status);
        $this->assertSame($first->claimId, $retry->claimId);
        $this->assertNull($retry->code, 'INV-CLM-5: a retry never returns a code');
        $this->assertCount(1, $this->bootstrapRows());
    }

    public function test_a_deliberate_reissue_revokes_the_issued_claim_and_the_old_code_no_longer_redeems(): void
    {
        $first = $this->bootstrap('op-1');
        $second = $this->bootstrap('op-2');

        $this->assertSame('issued', $second->status);
        $this->assertSame(['revoked', 'issued'], array_map(static fn (object $r): string => $r->state, $this->bootstrapRows()), 'INV-CLM-4');
        $this->assertSame(RedemptionRefusal::NotRedeemable, $this->redeem(self::account(), $first->code)->refusal);
        $this->assertSame('bound', $this->redeem(self::account(), $second->code)->status);
    }

    public function test_a_reissue_also_revokes_an_expired_but_issued_bootstrap_claim(): void
    {
        $first = $this->bootstrap('op-1');
        DB::update("UPDATE identity_claims SET issued_at = clock_timestamp() - interval '15 days', expires_at = clock_timestamp() - interval '1 second' WHERE claim_id = ?", [$first->claimId]);

        $this->bootstrap('op-2');

        $this->assertSame('revoked', DB::selectOne('SELECT state FROM identity_claims WHERE claim_id = ?', [$first->claimId])->state, 'I-TDD-02 rev 10 (2): active or expired');
        $this->assertSame(1, DB::table('identity_claims')->where('organisation_id', $this->o->value())->where('kind', 'bootstrap')->where('state', 'issued')->count());
    }

    // ---- redemption and the permanent marker (INV-CLM-2, -3) ----

    public function test_redeeming_the_bootstrap_code_binds_r_sets_the_permanent_marker_and_reports_to_the_organisation(): void
    {
        $out = $this->bootstrap('op-1');
        $account = self::account();

        $redeemed = $this->redeem($account, $out->code);

        $this->assertSame('bound', $redeemed->status);
        $slot = $this->slot();
        $this->assertNotNull($slot->redeemed_at);
        $this->assertSame($out->claimId, $slot->redeemed_claim_id);
        $this->assertSame(1, DB::table('identity_bindings')->where('organisation_id', $this->o->value())->where('person_ref', $this->r->value())->count());
        $this->assertSame(1, DB::table('identity_outbox_events')->where('organisation_id', $this->o->value())->where('event_type', 'ClaimRedeemed')->count());
    }

    public function test_after_the_bootstrap_redemption_no_further_bootstrap_claim_is_ever_issued_even_once_claim_rows_are_cleaned_up(): void
    {
        $out = $this->bootstrap('op-1');
        $this->redeem(self::account(), $out->code);

        $this->assertSame('bootstrap-redeemed', $this->bootstrap('op-2')->refusal?->value);

        DB::delete("DELETE FROM identity_claims WHERE organisation_id = ? AND kind = 'bootstrap'", [$this->o->value()]);   // §15 cleanup
        $other = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('someone-' . Str::random(8)));
        $this->assertSame('bootstrap-redeemed', $this->bootstrap('op-3', null, $other)->refusal?->value, 'INV-CLM-2 rests on BootstrapSlot.redeemedAt, not on claim rows');
        $this->assertSame(0, DB::table('identity_claims')->where('organisation_id', $this->o->value())->where('kind', 'bootstrap')->count());
    }

    // ---- refusals ----

    public function test_a_bound_reference_gets_no_bootstrap_claim(): void
    {
        $code = (new RandomClaimCodes())->generate();
        self::store()->issue($this->o, $this->r, 'iss-' . Str::uuid(), $code, ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $this->redeem(self::account(), $code);

        $this->assertSame('reference-bound', $this->bootstrap('op-1')->refusal?->value, 'INV-ID-6');
        $this->assertCount(0, $this->bootstrapRows());
    }

    public function test_an_active_ordinary_claim_blocks_the_bootstrap_and_nothing_is_revoked(): void
    {
        $first = $this->bootstrap('op-1');
        self::store()->issue($this->o, $this->r, 'iss-' . Str::uuid(), (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        // the ordinary claim above is refused (the bootstrap one is active); make an ordinary one active directly
        DB::update("UPDATE identity_claims SET state = 'revoked', ended_at = clock_timestamp() WHERE claim_id = ?", [$first->claimId]);
        $ordinary = self::store()->issue($this->o, $this->r, 'iss-' . Str::uuid(), (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $this->assertSame('issued', $ordinary->status);

        $this->assertSame('active-claim-exists', $this->bootstrap('op-2')->refusal?->value, 'INV-CLM-1');
        $this->assertSame('issued', DB::selectOne('SELECT state FROM identity_claims WHERE claim_id = ?', [$ordinary->claimId])->state);
    }

    public function test_a_refused_reissue_leaves_the_existing_issued_bootstrap_claim_untouched(): void
    {
        // review S6a-5: an expired-but-issued bootstrap claim, then an active ordinary claim for R (reachable: the expired
        // bootstrap claim is not active), then a reissue → refused, and the earlier bootstrap row must stay `issued`
        $first = $this->bootstrap('op-1');
        DB::update("UPDATE identity_claims SET issued_at = clock_timestamp() - interval '15 days', expires_at = clock_timestamp() - interval '1 second' WHERE claim_id = ?", [$first->claimId]);
        $ordinary = self::store()->issue($this->o, $this->r, 'iss-' . Str::uuid(), (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $this->assertSame('issued', $ordinary->status);

        $this->assertSame('active-claim-exists', $this->bootstrap('op-2')->refusal?->value);
        $this->assertSame('issued', DB::selectOne('SELECT state FROM identity_claims WHERE claim_id = ?', [$first->claimId])->state, 'nothing was revoked by the refused reissue');
        $this->assertCount(1, $this->bootstrapRows());
    }

    public function test_a_reference_of_another_organisation_is_refused(): void
    {
        $foreign = (new PostgresIssuedReferences(DB::connection()))->issue(TenantId::fromString((string) Str::uuid()), LocalEntryRef::fromString('x-' . Str::random(8)));

        $this->assertSame('unknown-reference', $this->bootstrap('op-1', null, $foreign)->refusal?->value, 'INV-REF-1');
        $this->assertNull($this->slot());
    }

    public function test_an_operation_id_already_used_by_an_ordinary_claim_is_refused_not_answered_as_a_retry(): void
    {
        $other = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('member-' . Str::random(8)));
        self::store()->issue($this->o, $other, 'shared-op', (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());

        $this->assertSame('operation-id-reused', $this->bootstrap('shared-op')->refusal?->value);
    }

    public function test_the_generic_replace_and_revoke_refuse_a_bootstrap_claim(): void
    {
        $out = $this->bootstrap('op-1');

        $replace = self::store()->replace($this->o, $out->claimId, 'iss-' . Str::uuid(), (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $revoke = self::store()->revoke($this->o, $out->claimId, 'req-' . Str::uuid());

        $this->assertSame(['refused', 'refused'], [$replace->status, $revoke->status], 'I-TDD-02 rev 10 (3)');
        $this->assertSame('issued', DB::selectOne('SELECT state FROM identity_claims WHERE claim_id = ?', [$out->claimId])->state);
    }

    // ---- the database as backstop ----

    public function test_the_marker_is_permanent_and_the_slot_cannot_be_deleted_or_truncated(): void
    {
        $out = $this->bootstrap('op-1');
        $this->redeem(self::account(), $out->code);
        foreach ([
            'clear' => fn () => DB::update('UPDATE identity_bootstrap_slots SET redeemed_at = NULL, redeemed_claim_id = NULL WHERE organisation_id = ?', [$this->o->value()]),
            'move' => fn () => DB::update('UPDATE identity_bootstrap_slots SET redeemed_at = redeemed_at + interval \'1 day\' WHERE organisation_id = ?', [$this->o->value()]),
            'delete' => fn () => DB::delete('DELETE FROM identity_bootstrap_slots WHERE organisation_id = ?', [$this->o->value()]),
            'truncate' => fn () => DB::statement('TRUNCATE identity_bootstrap_slots'),
        ] as $what => $attempt) {
            try {
                DB::transaction($attempt);
                $this->fail("{$what} succeeded");
            } catch (QueryException $e) {
                $this->assertSame('P0001', $e->getCode(), "{$what}: refused by the trigger, not by something else");
            }
        }
        $this->assertNotNull($this->slot()->redeemed_at);
    }

    public function test_the_schema_admits_only_well_formed_bootstrap_rows_and_at_most_one_issued_per_organisation(): void
    {
        $this->bootstrap('op-1');
        $insert = fn (array $over): mixed => DB::transaction(fn () => DB::table('identity_claims')->insert($over + [
            'claim_id' => (string) Str::uuid(), 'organisation_id' => $this->o->value(), 'person_ref' => $this->r->value(), 'kind' => 'bootstrap',
            'code_hash' => hash('sha256', Str::random()), 'issued_at' => now(), 'expires_at' => now()->addDays(14), 'window_days' => 14,
            'window_source' => 'platform-default', 'window_capped' => false, 'state' => 'revoked', 'ended_at' => now(),
            'issuance_id' => 'op-' . Str::random(6), 'authority_request_id' => null, 'founding_decision_ref' => 'd',
        ]));
        $cases = [
            'second issued bootstrap' => [['state' => 'issued', 'ended_at' => null], '23505'],
            'unknown kind' => [['kind' => 'other'], '23514'],
            'bootstrap with authority request' => [['authority_request_id' => 'req-1'], '23514'],
            'bootstrap without decision reference' => [['founding_decision_ref' => null], '23514'],
            'bootstrap with a rules window' => [['window_source' => 'rules'], '23514'],
            // review S6a-9: D-199's 14 days, never capped, replacing nothing
            'bootstrap with another window length' => [['window_days' => 20, 'expires_at' => now()->addDays(20)], '23514'],
            'bootstrap with a capped window' => [['window_capped' => true], '23514'],
            'bootstrap replacing a claim' => [['replaces_claim_id' => (string) Str::uuid()], '23514'],
            'ordinary with decision reference' => [['kind' => 'ordinary', 'authority_request_id' => 'req-2'], '23514'],
        ];
        foreach ($cases as $what => [$over, $sqlstate]) {
            try {
                $insert($over);
                $this->fail("{$what} was accepted");
            } catch (QueryException $e) {
                $this->assertSame($sqlstate, $e->getCode(), $what);
            }
        }
        $insert([]);   // a well-formed revoked bootstrap row is accepted (the helper's data is valid)
        $this->assertCount(2, $this->bootstrapRows());
    }

    // ---- races (forked holder; the pattern of RedeemClaimTest) ----

    public function test_a_reissue_waiting_behind_the_bootstrap_redemption_sees_the_marker_and_is_refused(): void
    {
        $out = $this->bootstrap('op-1');
        $account = self::account();

        [$reissue, $waited] = $this->whileHolding(
            fn (string $dir) => $this->redeem($account, $out->code, self::holdingStore($dir, 800)),
            fn (): ClaimOutcome => $this->bootstrap('op-2'),
        );

        $this->assertGreaterThan(400, $waited, 'the reissue waited on BootstrapSlot (O)');
        $this->assertSame('bootstrap-redeemed', $reissue->refusal?->value, 'INV-CLM-2 under READ COMMITTED');
    }

    public function test_a_redemption_waiting_behind_a_reissue_finds_its_code_revoked(): void
    {
        $out = $this->bootstrap('op-1');
        $account = self::account();

        [$late, $waited] = $this->whileHolding(
            function (string $dir): void {
                $this->bootstrap('op-2', self::holdingStore($dir, 800));
            },
            fn (): RedemptionOutcome => $this->redeem($account, $out->code),
        );

        $this->assertGreaterThan(400, $waited, 'the redemption waited on BootstrapSlot (O)');
        $this->assertSame(RedemptionRefusal::NotRedeemable, $late->refusal);
        $this->assertNull($this->slot()->redeemed_at);
    }

    public function test_two_concurrent_reissues_leave_exactly_one_issued_bootstrap_claim(): void
    {
        $this->bootstrap('op-1');

        [$second, $waited] = $this->whileHolding(
            function (string $dir): void {
                $this->bootstrap('op-2', self::holdingStore($dir, 800));
            },
            fn (): ClaimOutcome => $this->bootstrap('op-3'),
        );

        $this->assertGreaterThan(400, $waited, 'review S6a-2: the second reissue waited');
        $this->assertSame('issued', $second->status);
        $this->assertSame(1, DB::table('identity_claims')->where('organisation_id', $this->o->value())->where('kind', 'bootstrap')->where('state', 'issued')->count(), 'INV-CLM-4');
        $this->assertCount(3, $this->bootstrapRows());
    }

    // Review S6a-2: holder and contender use DIFFERENT references (R1 ≠ R2), so ClaimSlot (O, R) cannot serialise them:
    // only BootstrapSlot (O) can. Without it, a reissue for R2 would read a null marker, wait on R1's claim row, skip it
    // once redeemed, and create a second bootstrap claim (INV-CLM-2 broken).

    public function test_a_reissue_for_another_reference_waits_behind_the_bootstrap_redemption_and_is_refused(): void
    {
        $out = $this->bootstrap('op-1');
        $account = self::account();
        $r2 = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('registrar-2-' . Str::random(8)));

        [$reissue, $waited] = $this->whileHolding(
            fn (string $dir) => $this->redeem($account, $out->code, self::holdingStore($dir, 800)),
            fn (): ClaimOutcome => $this->bootstrap('op-2', null, $r2),
        );

        $this->assertGreaterThan(400, $waited, 'the reissue for R2 waited on BootstrapSlot (O)');
        $this->assertSame('bootstrap-redeemed', $reissue->refusal?->value, 'INV-CLM-2 across references');
        $this->assertSame(0, DB::table('identity_claims')->where('organisation_id', $this->o->value())->where('kind', 'bootstrap')->where('state', 'issued')->count());
    }

    public function test_a_redemption_waits_behind_a_reissue_for_another_reference_and_finds_its_code_revoked(): void
    {
        $out = $this->bootstrap('op-1');
        $account = self::account();
        $r2 = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('registrar-2-' . Str::random(8)));

        [$late, $waited] = $this->whileHolding(
            function (string $dir) use ($r2): void {
                $this->bootstrap('op-2', self::holdingStore($dir, 800), $r2);
            },
            fn (): RedemptionOutcome => $this->redeem($account, $out->code),
        );

        $this->assertGreaterThan(400, $waited, 'the redemption of R1\'s code waited on BootstrapSlot (O)');
        $this->assertSame(RedemptionRefusal::NotRedeemable, $late->refusal);
        $this->assertNull($this->slot()->redeemed_at);
        $this->assertSame(0, DB::table('identity_bindings')->where('organisation_id', $this->o->value())->count());
    }

    public function test_a_reissue_for_another_reference_arriving_while_a_redemption_holds_only_its_locks_waits_and_is_refused(): void
    {
        // review S6a-2, the window BootstrapSlot protects on the REDEMPTION side: the redemption holds its locks but has
        // not yet written the marker. Without BootstrapSlot in the redemption, the reissue would take it, read a null
        // marker, wait on R1's claim row, and the redemption's marker write would then wait on the reissue: a deadlock.
        $out = $this->bootstrap('op-1');
        $account = self::account();
        $r2 = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('registrar-2-' . Str::random(8)));

        [$reissue, $waited] = $this->whileHolding(
            function (string $dir) use ($account, $out): void {
                $redeemed = $this->redeem($account, $out->code, self::holdingAfterLocks($dir, 800));
                if ($redeemed->status !== 'bound') {
                    throw new \RuntimeException('the holder did not redeem: ' . $redeemed->refusal?->name);
                }
            },
            fn (): ClaimOutcome => $this->bootstrap('op-2', null, $r2),
        );

        $this->assertGreaterThan(400, $waited, 'the reissue waited on BootstrapSlot (O), taken first by the redemption');
        $this->assertSame('bootstrap-redeemed', $reissue->refusal?->value);
        $this->assertNotNull($this->slot()->redeemed_at);
    }

    /** A store that pauses right after its locks are taken, before any decision (the `$afterLocks` seam). */
    private static function holdingAfterLocks(string $dir, int $ms): PostgresClaims
    {
        return new PostgresClaims(DB::connection(), null, static function () use ($dir, $ms): void {
            touch("$dir/holding");
            usleep($ms * 1000);
        });
    }

    /** @return array{0: mixed, 1: int} */
    private function whileHolding(\Closure $holder, \Closure $contender): array
    {
        $dir = sys_get_temp_dir() . '/pbdigit419-s6a-' . Str::random(10);
        mkdir($dir);
        DB::disconnect();
        $pid = pcntl_fork();
        if ($pid === 0) {
            DB::purge();
            try {
                $holder($dir);
            } catch (\Throwable $e) {
                file_put_contents("$dir/holder-error", $e::class . ': ' . $e->getMessage());
            } finally {
                touch("$dir/holding");
                DB::disconnect();
                posix_kill(posix_getpid(), SIGKILL);
            }
        }
        DB::reconnect();
        $deadline = hrtime(true) + 60_000_000_000;
        while (!file_exists("$dir/holding")) {
            if (hrtime(true) > $deadline) {
                posix_kill($pid, SIGKILL);
                pcntl_waitpid($pid, $status);
                throw new \RuntimeException('the holder never took the lock within 60 s');
            }
            usleep(1000);
        }
        usleep(200_000);
        $start = hrtime(true);
        $result = $contender();
        $waited = (int) ((hrtime(true) - $start) / 1_000_000);
        pcntl_waitpid($pid, $status);
        if (file_exists("$dir/holder-error")) {
            throw new \RuntimeException('the holder failed: ' . file_get_contents("$dir/holder-error"));
        }

        return [$result, $waited];
    }

    private static function holdingStore(string $dir, int $ms): PostgresClaims
    {
        return self::store(static function () use ($dir, $ms): void {
            touch("$dir/holding");
            usleep($ms * 1000);
        });
    }
}
