<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Identity;

use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\BindingState;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\RedeemClaim;
use App\Contexts\Identity\Application\RedeemClaimCommand;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\PostgresOrganisationBindings;
use App\Contexts\Identity\Infrastructure\PostgresRedemptionThrottle;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;

/**
 * PBDIGIT-349 I-4 step 4 on PostgreSQL (I-TDD-02 §7, §18, PI-4; D-363 (2)). Bindings are created ONLY through the real
 * I-3 redemption. The reader returns O's references of the Person and of every Person merged into it, only O's,
 * and never writes. Merges are not a feature yet (P-I3): tests set `identity_persons.merged_into` directly as data.
 * The merge chain bound is the existing one (16 hops, PostgresAccountDirectory): deeper → IdentityUnavailable.
 */
final class PostgresOrganisationBindingsTest extends MembershipPostgresTestCase
{
    private static function reader(): PostgresOrganisationBindings
    {
        return new PostgresOrganisationBindings(DB::connection());
    }

    private static function account(): AccountId
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 'i4', 'slug' => 'i4-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $id = (string) Str::uuid();
        DB::table('users')->insert(['id' => $id, 'organisation_id' => $org, 'name' => 'I4 user', 'region' => 'x', 'email' => "i4-{$id}@example.test",
            'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);

        return AccountId::fromString($id);
    }

    private static function personOf(AccountId $account): PersonId
    {
        return (new PostgresAccountDirectory(DB::connection()))->activePersonOf($account);
    }

    /** Issues R in O for a fresh local entry and has the account redeem it (the real I-3 path). */
    private static function bind(AccountId $account, TenantId $o): OrganisationPersonRef
    {
        $r = (new PostgresIssuedReferences(DB::connection()))->issue($o, LocalEntryRef::fromString('entry-' . Str::random(8)));
        $code = (new RandomClaimCodes())->generate();
        $store = new PostgresClaims(DB::connection());
        $store->issue($o, $r, 'iss-' . Str::uuid(), $code, ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $signedIn = new class ($account) implements CurrentAccount {
            public function __construct(private readonly AccountId $a)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->a;
            }
        };
        $throttle = new PostgresRedemptionThrottle(DB::connection(), perCode: 5, perClient: 10, windowSeconds: 900, clientKeySecret: 'i4-test-secret-0123456789abcdef');
        $out = (new RedeemClaim($signedIn, new PostgresAccountDirectory(DB::connection()), $store, $throttle))->redeem(new RedeemClaimCommand($code->value(), 'client-' . Str::random(6)));
        self::assertSame('bound', $out->status);

        return $r;
    }

    private static function merge(PersonId $merged, PersonId $into): void
    {
        DB::update('UPDATE identity_persons SET merged_into = ? WHERE id = ?', [$into->value(), $merged->value()]);
    }

    /** @param list<OrganisationPersonRef> $refs @return list<string> */
    private static function values(array $refs): array
    {
        $v = array_map(static fn (OrganisationPersonRef $r): string => $r->value(), $refs);
        sort($v);

        return $v;
    }

    private static function o(): TenantId
    {
        return TenantId::fromString((string) Str::uuid());
    }

    public function test_a_binding_from_a_real_redemption_is_found_and_only_os(): void
    {
        $account = self::account();
        [$o, $other] = [self::o(), self::o()];
        $r = self::bind($account, $o);
        $rOther = self::bind($account, $other);
        $person = self::personOf($account);

        $this->assertSame([$r->value()], self::values(self::reader()->refsOf($person, $o)));
        $this->assertSame([$rOther->value()], self::values(self::reader()->refsOf($person, $other)), 'PI-4: never another organisation\'s R');
        $this->assertSame([], self::reader()->refsOf($person, self::o()), 'no binding in a third organisation');
    }

    public function test_a_person_without_bindings_gets_nothing_and_the_reader_writes_nothing(): void
    {
        $person = self::personOf(self::account());
        $before = DB::selectOne('SELECT (SELECT count(*) FROM identity_bindings) AS b, (SELECT count(*) FROM identity_issued_references) AS r, (SELECT count(*) FROM identity_persons) AS p');

        $this->assertSame([], self::reader()->refsOf($person, self::o()));
        $this->assertSame([], self::reader()->organisationsOf($person));
        $after = DB::selectOne('SELECT (SELECT count(*) FROM identity_bindings) AS b, (SELECT count(*) FROM identity_issued_references) AS r, (SELECT count(*) FROM identity_persons) AS p');
        $this->assertEquals($before, $after, 'DD-1: read only');
    }

    public function test_d363_2_a_predecessors_binding_resolves_to_the_survivor(): void
    {
        $o = self::o();
        $survivorAccount = self::account();
        $predecessorAccount = self::account();
        $survivor = self::personOf($survivorAccount);
        $predecessor = self::personOf($predecessorAccount);
        $r = self::bind($predecessorAccount, $o);
        self::merge($predecessor, $survivor);

        $this->assertSame([$r->value()], self::values(self::reader()->refsOf($survivor, $o)), 'I-TDD-02 §18: bindings resolve to the survivor');
        $this->assertSame([$o->value()], array_map(static fn (TenantId $t): string => $t->value(), self::reader()->organisationsOf($survivor)));
    }

    public function test_d363_2_survivor_and_predecessor_bound_in_o_give_two_references_and_ambiguous(): void
    {
        $o = self::o();
        [$a1, $a2, $a3] = [self::account(), self::account(), self::account()];
        $rSurvivor = self::bind($a1, $o);
        $rPredecessor = self::bind($a2, $o);
        $rSecondPredecessor = self::bind($a3, $o);
        $survivor = self::personOf($a1);
        self::merge(self::personOf($a2), $survivor);
        self::merge(self::personOf($a3), self::personOf($a2));   // a chain: a3 → a2 → a1

        $refs = self::reader()->refsOf($survivor, $o);

        $expected = [$rSurvivor->value(), $rPredecessor->value(), $rSecondPredecessor->value()];
        sort($expected);
        $this->assertSame($expected, self::values($refs), 'the whole chain, never one silently dropped');
        $this->assertSame(BindingState::Ambiguous, (new BindingResolution(self::reader()))->forPerson($survivor, $o)->state);
    }

    public function test_a_merge_chain_beyond_the_existing_bound_is_unavailable(): void
    {
        $root = self::personOf(self::account());
        $previous = $root;
        for ($i = 0; $i < 16; $i++) {          // 16 predecessors: the deepest is 16 hops from the root
            $p = PersonId::fromString((string) Str::uuid());
            DB::insert('INSERT INTO identity_persons (id, merged_into) VALUES (?, ?)', [$p->value(), $previous->value()]);
            $previous = $p;
        }

        $this->expectException(IdentityUnavailable::class);
        self::reader()->refsOf($root, self::o());
    }

    public function test_a_merge_chain_within_the_bound_is_read(): void
    {
        $o = self::o();
        $root = self::personOf(self::account());
        $deepAccount = self::account();
        $deep = self::personOf($deepAccount);
        $r = self::bind($deepAccount, $o);
        $previous = $root;
        for ($i = 0; $i < 14; $i++) {          // 14 intermediate predecessors, then the bound one at 15 hops
            $p = PersonId::fromString((string) Str::uuid());
            DB::insert('INSERT INTO identity_persons (id, merged_into) VALUES (?, ?)', [$p->value(), $previous->value()]);
            $previous = $p;
        }
        self::merge($deep, $previous);

        $this->assertSame([$r->value()], self::values(self::reader()->refsOf($root, $o)));
        $this->assertTrue(self::personOf($deepAccount)->equals($root), 'the same bound as the forward walk: 15 hops still reach the survivor');
    }

    public function test_the_backward_bound_matches_the_forward_walk_at_16_hops(): void
    {
        $root = self::personOf(self::account());
        $deepAccount = self::account();
        $previous = $root;
        for ($i = 0; $i < 15; $i++) {
            $p = PersonId::fromString((string) Str::uuid());
            DB::insert('INSERT INTO identity_persons (id, merged_into) VALUES (?, ?)', [$p->value(), $previous->value()]);
            $previous = $p;
        }
        self::merge(self::personOf($deepAccount), $previous);   // 16 hops from the root

        try {
            self::personOf($deepAccount);
            $this->fail('the forward walk accepted 16 hops');
        } catch (IdentityUnavailable) {
        }
        $this->expectException(IdentityUnavailable::class);
        self::reader()->refsOf($root, self::o());
    }

    public function test_a_person_that_is_itself_merged_is_refused_not_answered_partly(): void
    {
        $survivor = self::personOf(self::account());
        $predecessorAccount = self::account();
        $predecessor = self::personOf($predecessorAccount);
        self::bind($predecessorAccount, self::o());
        self::merge($predecessor, $survivor);

        $this->expectException(IdentityUnavailable::class);   // the port takes the canonical Person only
        self::reader()->refsOf($predecessor, self::o());
    }
}
