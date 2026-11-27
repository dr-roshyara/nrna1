<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Identity\Application\IssueBootstrapClaim;
use App\Contexts\Identity\Application\IssueReference;
use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\RedeemClaim;
use App\Contexts\Identity\Application\RedeemClaimCommand;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\PostgresRedemptionThrottle;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Infrastructure\IdentityFoundingRegistrar;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;

/**
 * PBDIGIT-419 S-6c-1 (review S6c1-2): Platform's founding adapter over IDENTITY's real services on PostgreSQL.
 * Once the registrar has redeemed (INV-CLM-2) or R is bound (INV-ID-6), a new founding operation is answered
 * "already redeemed" — nothing is left to deliver, so step 6 can settle instead of refusing for ever. Every other
 * refusal still stops step 6.
 */
final class IdentityFoundingRegistrarTest extends MembershipPostgresTestCase
{
    private TenantId $o;
    private string $r;

    protected function setUp(): void
    {
        parent::setUp();
        $this->o = TenantId::fromString((string) Str::uuid());
        $this->r = self::adapter()->referenceFor($this->o, 'founding:registrar');
    }

    private static function adapter(): IdentityFoundingRegistrar
    {
        $permitted = new class implements BootstrapClaimsPermitted {
            public function permitted(): bool
            {
                return true;
            }
        };

        return new IdentityFoundingRegistrar(new IssueReference(new PostgresIssuedReferences(DB::connection())),
            new IssueBootstrapClaim($permitted, new PostgresClaims(DB::connection()), new RandomClaimCodes()));
    }

    /** An active legacy users row = an Account (as in Identity's BootstrapClaimsTest). */
    private static function redeem(ClaimCode $code): void
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's6c1', 'slug' => 's6c1-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $id = (string) Str::uuid();
        DB::table('users')->insert(['id' => $id, 'organisation_id' => $org, 'name' => 'Synthetic registrar', 'region' => 'x', 'email' => "s6c1-{$id}@example.test",
            'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $account = AccountId::fromString($id);
        (new PostgresAccountDirectory(DB::connection()))->activePersonOf($account);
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
        $out = (new RedeemClaim($current, new PostgresAccountDirectory(DB::connection()), new PostgresClaims(DB::connection()), $throttle))
            ->redeem(new RedeemClaimCommand($code->value(), 'client-' . Str::random(6)));
        self::assertSame('bound', $out->status);
    }

    public function test_an_issued_code_then_the_same_operation_answers_already_issued(): void
    {
        $first = self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-1');
        $this->assertTrue($first->isNew());
        $this->assertNotNull($first->code);

        $again = self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-1');
        $this->assertFalse($again->isNew());
        $this->assertFalse($again->isRedeemed());
    }

    public function test_after_the_registrar_redeemed_a_new_operation_is_answered_already_redeemed_not_refused(): void
    {
        $first = self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-1');
        self::redeem(ClaimCode::fromString((string) $first->code));

        $after = self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-2');

        $this->assertTrue($after->isRedeemed(), 'INV-CLM-2 bootstrap-redeemed: nothing left to deliver');
        $this->assertFalse($after->isNew());
        $this->assertNull($after->code);
        $this->assertSame(1, DB::table('identity_claims')->where('organisation_id', $this->o->value())->where('kind', 'bootstrap')->count(), 'nothing new issued');
    }

    public function test_a_bound_reference_is_answered_already_redeemed(): void
    {
        $code = (new RandomClaimCodes())->generate();
        (new PostgresClaims(DB::connection()))->issue($this->o, \App\Contexts\Identity\Domain\OrganisationPersonRef::fromString($this->r), 'iss-' . Str::uuid(), $code, ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        self::redeem($code);

        $this->assertTrue(self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-1')->isRedeemed(), 'INV-ID-6 reference-bound');
    }

    public function test_any_other_refusal_still_stops_step_6(): void
    {
        // an active ordinary claim for R blocks the bootstrap (S-6a): that is not "redeemed"
        (new PostgresClaims(DB::connection()))->issue($this->o, \App\Contexts\Identity\Domain\OrganisationPersonRef::fromString($this->r), 'iss-' . Str::uuid(), (new RandomClaimCodes())->generate(), ClaimWindow::fromRules(null), 'req-' . Str::uuid());

        $this->expectException(FoundingStepRefused::class);
        self::adapter()->issue($this->o, $this->r, 'doc:naming', 'op-1');
    }
}
