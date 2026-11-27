<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Identity;

use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\RedemptionRefusal;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Identity\Infrastructure\Http\RequireRedemptionEntry;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use Illuminate\Support\Facades\Exceptions;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;

/**
 * PBDIGIT-419 S-6d (plan §15; D-429): the page where a signed-in person redeems a claim code — Identity's HTTP adapter
 * over the existing RedeemClaim (I-3, D-327). Every refusal gives the SAME neutral message (PI-8), whatever the reason;
 * the typed code is never kept in the session; the page is closed (404) unless development/test AND switched on.
 * Synthetic data only (`.test` addresses, random ids).
 */
final class RedeemClaimHttpTest extends MembershipPostgresTestCase
{
    private const PAGE = '/identity/claims/redeem';

    private TenantId $o;
    private OrganisationPersonRef $r;

    protected function setUp(): void
    {
        parent::setUp();
        config(['identity.redemption_entry.enabled' => true,
            'identity.redemption_throttle.client_key_secret' => 'test-throttle-secret-0123456789abcdef']);
        $this->o = TenantId::fromString((string) Str::uuid());
        $this->r = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('founding:registrar'));
    }

    /** An active, verified legacy users row = an Account (as in RedeemClaimTest). */
    private static function person(): User
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 's6d', 'slug' => 's6d-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $id = (string) Str::uuid();
        DB::table('users')->insert(['id' => $id, 'organisation_id' => $org, 'name' => 'Synthetic registrar', 'region' => 'x', 'email' => "s6d-{$id}@example.test",
            'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);

        return User::query()->findOrFail($id);
    }

    /** @return array{0: ClaimCode, 1: string} an ordinary claim for (O, R) */
    private function ordinary(?OrganisationPersonRef $r = null): array
    {
        $code = (new RandomClaimCodes())->generate();
        $out = (new PostgresClaims(DB::connection()))->issue($this->o, $r ?? $this->r, 'iss-' . Str::uuid(), $code, ClaimWindow::fromRules(null), 'req-' . Str::uuid());

        return [$code, (string) $out->claimId];
    }

    private function bootstrap(): ClaimCode
    {
        $code = (new RandomClaimCodes())->generate();
        (new PostgresClaims(DB::connection()))->issueBootstrap($this->o, $this->r, 'doc:naming', 'op-' . Str::uuid(), $code, ClaimWindow::fromRules(null));

        return $code;
    }

    /** review S6d-3: R of O is bound to THIS user's active Person (not merely to someone) */
    private function boundTo(User $user): bool
    {
        $person = (new PostgresAccountDirectory(DB::connection()))->activePersonOf(AccountId::fromString((string) $user->getKey()))?->value();

        return $person !== null && DB::table('identity_bindings')->where('organisation_id', $this->o->value())
            ->where('person_ref', $this->r->value())->where('person_id', $person)->exists();
    }

    /** R of O is bound to anyone at all */
    private function rBound(): bool
    {
        return DB::table('identity_bindings')->where('organisation_id', $this->o->value())->where('person_ref', $this->r->value())->exists();
    }

    /** review S6d-7: neither the typed form nor the normalised form of a code is anywhere in the session */
    private function assertCodeNotInSession(string $typed, string $what): void
    {
        $session = serialize(session()->all());
        $this->assertStringNotContainsString($typed, $session, "{$what}: typed form");
        $this->assertStringNotContainsString(strtoupper(str_replace([' ', '-'], '', $typed)), $session, "{$what}: normalised form");
    }

    private function redeemAs(User $user, string $code, string $ip = '203.0.113.7'): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($user)->from(self::PAGE)->withServerVariables(['REMOTE_ADDR' => $ip])->post(self::PAGE, ['code' => $code]);
    }

    // ---- access ----

    public function test_a_guest_is_sent_to_sign_in_and_nothing_is_redeemed(): void
    {
        [$code] = $this->ordinary();

        // review S6d-9: to sign-in exactly (not any redirect)
        $this->get(self::PAGE)->assertRedirect(route('login'));
        $this->post(self::PAGE, ['code' => $code->value()])->assertRedirect(route('login'));

        $this->assertSame(0, DB::table('identity_bindings')->where('organisation_id', $this->o->value())->count());
    }

    public function test_a_closed_page_is_a_404_for_guests_too_not_a_sign_in_redirect(): void
    {
        // review S6d-2: the lock comes BEFORE auth; if it moved after auth, a guest would be sent to sign-in instead
        config(['identity.redemption_entry.enabled' => false]);
        $this->get(self::PAGE)->assertNotFound();

        config(['identity.redemption_entry.enabled' => true]);
        $this->app['env'] = 'production';
        try {
            $this->get(self::PAGE)->assertNotFound();
        } finally {
            $this->app['env'] = 'testing';
        }
    }

    public function test_the_lock_runs_after_csrf_and_before_sign_in_and_verification(): void
    {
        foreach (['identity.claims.redeem', 'identity.claims.redeem.store'] as $name) {
            $order = array_map(static fn ($m): string => is_string($m) ? $m : get_class($m),
                $this->app['router']->gatherRouteMiddleware(Route::getRoutes()->getByName($name)));
            $lock = array_search(RequireRedemptionEntry::class, $order, true);
            $this->assertNotFalse($lock, "{$name}: the lock is present");
            foreach ([\Illuminate\Auth\Middleware\Authenticate::class, \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class] as $later) {
                $at = array_search($later, $order, true);
                $this->assertNotFalse($at, "{$name}: {$later}");
                $this->assertLessThan($at, $lock, "{$name}: the lock before {$later}");
            }
        }
    }

    public function test_a_signed_in_person_sees_the_redeem_page(): void
    {
        $this->actingAs(self::person())->get(self::PAGE)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Identity/RedeemClaim'));
    }

    public function test_both_routes_are_in_the_web_group_behind_sign_in_and_verification(): void
    {
        foreach (['identity.claims.redeem', 'identity.claims.redeem.store'] as $name) {
            $middleware = Route::getRoutes()->getByName($name)?->gatherMiddleware() ?? [];
            foreach (['web', 'auth', 'verified'] as $required) {
                $this->assertContains($required, $middleware, "{$name}: {$required}");
            }
        }
    }

    // ---- redemption ----

    public function test_the_founding_registrars_bootstrap_code_binds_r_and_the_page_says_so(): void
    {
        $code = $this->bootstrap();
        $registrar = self::person();

        $this->redeemAs($registrar, $code->value())->assertRedirect(self::PAGE)->assertSessionHas('success')->assertSessionHasNoErrors();

        $this->assertTrue($this->boundTo($registrar), 'R of O is bound to the registrar\'s own Person');
        $this->assertCodeNotInSession($code->value(), 'success');
        $this->assertNotNull(DB::table('identity_bootstrap_slots')->where('organisation_id', $this->o->value())->value('redeemed_at'), 'the permanent marker (INV-CLM-2)');
    }

    public function test_an_ordinary_code_binds_too(): void
    {
        [$code] = $this->ordinary();

        $person = self::person();
        $this->redeemAs($person, $code->value())->assertRedirect(self::PAGE)->assertSessionHas('success');

        $this->assertTrue($this->boundTo($person));
        $this->assertFalse($this->boundTo(self::person()), 'not bound to an unrelated account');
    }

    public function test_the_same_account_presenting_its_redeemed_code_again_gets_success_and_nothing_new(): void
    {
        // review S6d-10: `already-bound` (I-3 §14 case 3) maps to success, with no second binding
        [$code] = $this->ordinary();
        $person = self::person();
        $this->redeemAs($person, $code->value())->assertSessionHas('success');

        $this->redeemAs($person, $code->value())->assertRedirect(self::PAGE)->assertSessionHas('success')->assertSessionHasNoErrors();

        $this->assertSame(1, DB::table('identity_bindings')->where('organisation_id', $this->o->value())->count());
    }

    public function test_a_code_sent_in_the_query_string_is_ignored_and_redeems_nothing(): void
    {
        // review S6d-5: only the request BODY is read; a code in a URL would reach access logs and _previous.url
        [$code] = $this->ordinary();
        $person = self::person();

        $this->actingAs($person)->from(self::PAGE)->post(self::PAGE . '?code=' . $code->value(), [])
            ->assertRedirect(self::PAGE)->assertSessionMissing('success')
            ->assertSessionHasErrors(['code' => RedemptionRefusal::NotRedeemable->publicMessage()]);

        $this->assertFalse($this->rBound());
    }

    public function test_when_identity_cannot_answer_the_page_says_try_later_keeps_nothing_and_reports_without_content(): void
    {
        // review S6d-10 / S6d-16: IdentityUnavailable → errors.unavailable (fail closed), a content-free report
        Exceptions::fake();
        $this->app->instance(AccountDirectory::class, new class implements AccountDirectory {
            public function activePersonOf(AccountId $account): ?PersonId
            {
                throw new IdentityUnavailable('identity store down (synthetic)');
            }
        });
        [$code] = $this->ordinary();

        $this->redeemAs(self::person(), $code->value())->assertRedirect(self::PAGE)->assertSessionMissing('success')
            ->assertSessionHasErrors(['unavailable'])->assertSessionDoesntHaveErrors(['code']);

        $this->assertCodeNotInSession($code->value(), 'unavailable');
        $reported = array_map(static fn (\Throwable $e): string => get_class($e) . ': ' . $e->getMessage() . ($e->getPrevious() ? ' (with previous)' : ''),
            Exceptions::reported());
        $this->assertSame([IdentityUnavailable::class . ': Identity could not answer a claim redemption.'], $reported,
            'exactly one content-free report: a fixed message, no previous exception');
        $this->assertFalse($this->rBound());
    }

    public function test_wrong_malformed_expired_and_used_codes_get_the_same_neutral_message_and_bind_nothing(): void
    {
        [$expired, $expiredId] = $this->ordinary();
        DB::update("UPDATE identity_claims SET issued_at = clock_timestamp() - interval '15 days', expires_at = clock_timestamp() - interval '1 second' WHERE claim_id = ?", [$expiredId]);
        $otherRef = (new PostgresIssuedReferences(DB::connection()))->issue($this->o, LocalEntryRef::fromString('someone-' . Str::random(6)));
        [$used] = $this->ordinary($otherRef);
        $this->redeemAs(self::person(), $used->value(), '198.51.100.1')->assertSessionHas('success');

        $cases = [
            'wrong' => (new RandomClaimCodes())->generate()->value(),
            'malformed' => 'not a code',
            'expired' => $expired->value(),
            'already used' => $used->value(),
        ];
        $person = self::person();
        foreach ($cases as $what => $typed) {
            $response = $this->redeemAs($person, $typed, '198.51.100.2');
            $response->assertRedirect(self::PAGE)->assertSessionMissing('success');
            $response->assertSessionHasErrors(['code' => RedemptionRefusal::NotRedeemable->publicMessage()]);
            $this->assertSame([RedemptionRefusal::NotRedeemable->publicMessage()], session('errors')->get('code'), $what);
        }
        $this->assertFalse($this->rBound(), 'nothing bound for (O, R)');
    }

    public function test_after_too_many_failures_the_message_is_still_the_same_and_a_valid_code_is_not_redeemed(): void
    {
        config(['identity.redemption_throttle.per_client' => 2]);
        $person = self::person();
        for ($i = 0; $i < 2; $i++) {
            $this->redeemAs($person, (new RandomClaimCodes())->generate()->value(), '192.0.2.9');
        }
        [$valid] = $this->ordinary();

        $this->redeemAs($person, $valid->value(), '192.0.2.9')
            ->assertSessionHasErrors(['code' => RedemptionRefusal::Throttled->publicMessage()])->assertSessionMissing('success');

        $this->assertSame(RedemptionRefusal::NotRedeemable->publicMessage(), RedemptionRefusal::Throttled->publicMessage(), 'PI-8: one message');
        $this->assertFalse($this->rBound());
    }

    public function test_the_typed_code_is_never_kept_in_the_session(): void
    {
        $typed = (new RandomClaimCodes())->generate()->value();

        $response = $this->redeemAs(self::person(), $typed);

        $response->assertSessionHasErrors('code');
        $this->assertCodeNotInSession($typed, 'refusal');
    }

    // ---- the lock (I-3 is development and test only: D-244, D-327) ----

    public function test_switched_off_both_routes_answer_not_found_and_nothing_is_redeemed(): void
    {
        config(['identity.redemption_entry.enabled' => false]);
        [$code] = $this->ordinary();
        $person = self::person();

        $this->actingAs($person)->get(self::PAGE)->assertNotFound();
        $this->redeemAs($person, $code->value())->assertNotFound();
        $this->assertFalse($this->rBound());
    }

    public function test_in_production_both_routes_answer_not_found_even_when_switched_on(): void
    {
        $this->app['env'] = 'production';
        [$code] = $this->ordinary();
        $person = self::person();

        try {
            $get = $this->actingAs($person)->get(self::PAGE);
            $this->assertSame(404, $get->status(), 'GET → ' . $get->headers->get('Location'));
            // outside `testing` the CSRF check is live (it runs first, in the web group): the POST carries a valid token,
            // so it is the lock — not the missing token — that answers
            $post = $this->actingAs($person)->withSession(['_token' => 'csrf-s6d'])->from(self::PAGE)
                ->post(self::PAGE, ['_token' => 'csrf-s6d', 'code' => $code->value()]);
            $this->assertSame(404, $post->status(), 'POST → ' . $post->headers->get('Location'));
        } finally {
            $this->app['env'] = 'testing';
        }
        $this->assertFalse($this->rBound());
    }
}
