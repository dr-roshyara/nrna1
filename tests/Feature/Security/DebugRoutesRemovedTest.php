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

    public function test_s9_an_anonymous_api_call_is_unauthenticated_not_a_server_error(): void
    {
        $organisation = Organisation::factory()->create();

        $this->getJson('/api/v1/governance/committees/' . '01J0000000000000000000000' . '/members', ['X-Organisation-ID' => $organisation->id])
            ->assertUnauthorized();
    }
}
