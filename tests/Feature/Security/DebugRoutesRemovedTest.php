<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Models\Organisation;
use App\Models\User;
use App\Models\UserOrganisationRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * PBDIGIT-368 S-8 and S-9 (D-279).
 * - S-8: debug routes were live in two loaded route files (`routes/governance-api.php`, `routes/api_v1.php`); one
 *   returned the session id to JavaScript, another listed all the user's organisations and roles. None may exist.
 * - S-9: `tenant.api` runs before `auth` and dereferenced a null user: an anonymous API call answered 500. It must be
 *   answered as unauthenticated (401) without the tenant check ever running on a null user.
 */
final class DebugRoutesRemovedTest extends TestCase
{
    use RefreshDatabase;

    public function test_s8_no_debug_route_is_registered(): void
    {
        $debug = [];
        foreach (Route::getRoutes() as $route) {
            if (preg_match('~(^|/)(test-auth|test-membership|test-post-debug|test-debug)(/|$)~', $route->uri())) {
                $debug[] = $route->uri();
            }
        }

        $this->assertSame([], $debug);
    }

    /**
     * PBDIGIT-383 S-10, S-11 (D-281): the Election test / debug routes. `test/generate-slug` let any signed-in account
     * create a voter slug outside the code and eligibility flow (and deactivate its other slugs); `v/{vslug}/test` and
     * `elections/{slug}/debug-tenant` returned voter / election diagnostics. No route may be named `test.*` or `*debug*`.
     */
    /**
     * EXPLICIT list (no naming heuristic, so a legitimate route containing "test" is never forbidden). What this proves:
     * none of these known diagnostic endpoints, nor a duplicate of one, is registered under any route set. What it
     * does NOT prove: that no other diagnostic route exists anywhere; that needs review, not a name scan.
     */
    private const FORBIDDEN_URIS = [
        'api/v1/test-auth', 'api/v1/test-post-debug',                                           // S-8
        'organisations/{organisation}/api/governance/test-auth',                                  // S-8
        'organisations/{organisation}/api/governance/test-membership',                            // S-8
        'organisations/{organisation}/api/governance/test-post-debug',                            // S-8
        'test/generate-slug',                                                                     // S-10 (D-281)
        'v/{vslug}/test',                                                                         // S-10 companion (awaits ratification)
        'elections/{election}/debug-tenant',                                                      // S-11 (D-281)
        'elections/{election}/auth-test',                                                         // S-11b (awaits ratification)
    ];

    private const FORBIDDEN_NAMES = [
        'api.v1.test-auth', 'api.v1.test-post-debug', 'api.governance.test-auth', 'api.governance.test-membership',
        'api.governance.test-post-debug', 'test.generate-slug', 'test.voter.page', 'election.debug-tenant', 'election.auth-test',
    ];

    public function test_s10_s11_no_known_diagnostic_route_is_registered_by_path_or_name(): void
    {
        $found = [];
        foreach (Route::getRoutes() as $route) {
            if (in_array($route->uri(), self::FORBIDDEN_URIS, true) || in_array((string) $route->getName(), self::FORBIDDEN_NAMES, true)) {
                $found[] = $route->uri() . ' (' . $route->getName() . ')';
            }
        }

        $this->assertSame([], $found);
    }

    public function test_s8_the_session_id_endpoint_answers_not_found_for_a_signed_in_member(): void
    {
        $organisation = Organisation::factory()->create();
        $user = User::factory()->create();
        UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $organisation->id, 'user_id' => $user->id, 'role' => 'member']);

        $headers = ['X-Organisation-ID' => $organisation->id];
        $response = $this->actingAs($user)->getJson('/api/v1/test-auth', $headers);
        $neverExisted = $this->actingAs($user)->getJson('/api/v1/no-such-route-pbdigit368', $headers);

        $this->assertNotSame(200, $response->getStatusCode(), 'the endpoint no longer answers');
        $this->assertSame($neverExisted->getStatusCode(), $response->getStatusCode(), 'it behaves exactly as a path that never existed');
        $this->assertStringNotContainsString('session_id', (string) $response->getContent());
    }

    /**
     * S-9 at the middleware itself: `tenant.api` runs before `auth`. Without a user it must hand the request on (to
     * `auth`, which answers 401) and never dereference the null user. Tested on the middleware because, after the
     * S-3 / S-4 retirement (D-279), no route uses `tenant.api` any more; its HTTP form was RED in this slice's S-8/S-9
     * evidence (500).
     */
    public function test_s9_tenant_api_hands_an_anonymous_request_on_without_touching_the_user(): void
    {
        $organisation = Organisation::factory()->create();
        $request = \Illuminate\Http\Request::create('/api/v1/anything', 'GET', server: ['HTTP_X_ORGANISATION_ID' => $organisation->id]);
        $request->setUserResolver(static fn () => null);
        $handedOn = false;

        $response = (new \App\Http\Middleware\IdentifyTenantFromHeader())->handle($request, function () use (&$handedOn) {
            $handedOn = true;

            return response('next');
        });

        $this->assertTrue($handedOn, 'handed on to the next middleware (auth)');
        $this->assertSame('next', $response->getContent());
    }

    public function test_s9_a_member_with_a_header_still_passes_and_a_stranger_is_refused(): void
    {
        $organisation = Organisation::factory()->create();
        $member = User::factory()->create();
        UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $organisation->id, 'user_id' => $member->id, 'role' => 'member']);
        $member->organisations()->syncWithoutDetaching([$organisation->id]);
        $stranger = User::factory()->create();
        $run = static function (User $user) use ($organisation): int {
            $request = \Illuminate\Http\Request::create('/api/v1/anything', 'GET', server: ['HTTP_X_ORGANISATION_ID' => $organisation->id]);
            $request->setUserResolver(static fn () => $user);

            return (new \App\Http\Middleware\IdentifyTenantFromHeader())->handle($request, static fn () => response('next'))->getStatusCode();
        };

        $this->assertSame(200, $run($member), 'the membership check is unchanged for a member');
        $this->assertSame(403, $run($stranger), 'and still refuses a stranger');
    }
}
