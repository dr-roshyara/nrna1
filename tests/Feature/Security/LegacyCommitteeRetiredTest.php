<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Contexts\Membership\Infrastructure\Models\CommitteeModel;
use App\Models\Organisation;
use App\Models\User;
use App\Models\UserOrganisationRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * PBDIGIT-368 S-3, S-4, S-5 (D-279): the legacy committee dashboard and committee-member endpoints are RETIRED.
 * - S-3 / S-5: the dashboard read committee members without a membership guard, under a slug bound globally (any
 *   verified account; across organisations).
 * - S-4: committee members were assigned / removed with no Governance authority, on THREE paths: the JSON API under
 *   `organisations/{org}/api/governance`, the same under `api/v1/governance`, and the web `assign` / `remove` routes
 *   authorised by an owner/admin role (the role shortcut D-167 rejects).
 * Retired = no loaded route reaches these actions, so no read or write can succeed. Status codes are not asserted as
 * 404: unknown paths currently answer 500 (PBDIGIT-382); the tests assert absence and non-success.
 */
final class LegacyCommitteeRetiredTest extends TestCase
{
    use RefreshDatabase;

    /** controller@action pairs that no loaded route may reach */
    private const RETIRED = [
        'App\Http\Controllers\Committee\CommitteeDashboardController@show',
        'App\Http\Controllers\Api\Governance\CommitteeMemberController@index',
        'App\Http\Controllers\Api\Governance\CommitteeMemberController@store',
        'App\Http\Controllers\Api\Governance\CommitteeMemberController@destroy',
        'App\Http\Controllers\Committee\CommitteeMemberController@assign',
        'App\Http\Controllers\Committee\CommitteeMemberController@remove',
    ];

    public function test_no_loaded_route_reaches_a_retired_action_including_duplicates(): void
    {
        $reached = [];
        foreach (Route::getRoutes() as $route) {
            if (in_array($route->getActionName(), self::RETIRED, true)) {
                $reached[] = $route->methods()[0] . ' ' . $route->uri() . ' → ' . $route->getActionName();
            }
        }

        $this->assertSame([], $reached);
    }

    /** PBDIGIT-383 S-12 (D-283): the unauthenticated Governance API v1 routes are retired; S3 publishes accepted read contracts. */
    public function test_s12_no_governance_api_v1_route_is_registered(): void
    {
        // Exactly the five retired endpoints and their five legacy actions, NOT the whole controller namespace: an accepted
        // future Governance read contract (P-14) may live there.
        $retired = ['api/v1/governance/hierarchy', 'api/v1/governance/committees/{id}', 'api/v1/governance/committees/{id}/children',
            'api/v1/governance/committees/{id}/governance', 'api/v1/governance/health/projections'];
        $actions = array_map(static fn (string $a) => 'App\Contexts\Governance\API\V1\Controllers\\' . $a, [
            'GovernanceHierarchyController@hierarchy', 'GovernanceCommitteeController@show', 'GovernanceCommitteeController@children',
            'GovernanceCommitteeController@governance', 'GovernanceHealthController@projections']);
        $found = [];
        foreach (Route::getRoutes() as $route) {
            if (in_array($route->uri(), $retired, true) || in_array($route->getActionName(), $actions, true)) {
                $found[] = $route->uri() . ' → ' . $route->getActionName();
            }
        }

        $this->assertSame([], $found);
    }

    public function test_s3_s5_an_account_of_another_organisation_cannot_read_a_committee_dashboard(): void
    {
        $a = Organisation::factory()->create();
        $b = Organisation::factory()->create();
        $committee = CommitteeModel::factory()->create(['organisation_id' => $a->id, 'type' => 'central', 'geo_unit_id' => null]);
        $outsider = User::factory()->create();
        UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $b->id, 'user_id' => $outsider->id, 'role' => 'member']);

        foreach ([$a, $b] as $org) {   // the committee's own organisation's URL, and another's (global slug)
            $response = $this->actingAs($outsider)->get("/organisations/{$org->slug}/committees/{$committee->slug}/dashboard");
            $this->assertFalse($response->isSuccessful(), "{$org->slug}: dashboard must not be served");
            $this->assertStringNotContainsString('Committee/Dashboard', (string) $response->getContent());
        }
    }

    public function test_s4_a_plain_member_cannot_assign_or_remove_committee_members_on_any_legacy_path(): void
    {
        $org = Organisation::factory()->create();
        $committee = CommitteeModel::factory()->create(['organisation_id' => $org->id, 'type' => 'central', 'geo_unit_id' => null]);
        $member = User::factory()->create();
        UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $org->id, 'user_id' => $member->id, 'role' => 'member']);
        $body = ['memberId' => '01J00000000000000000000000', 'role' => 'chair', 'role_path' => 'chair', 'member_id' => '01J00000000000000000000000'];

        $attempts = [
            ['post', "/organisations/{$org->slug}/api/governance/committees/{$committee->id}/members", []],
            ['delete', "/organisations/{$org->slug}/api/governance/committees/{$committee->id}/members/01J00000000000000000000000", []],
            ['post', "/api/v1/governance/committees/{$committee->id}/members", ['X-Organisation-ID' => $org->id]],
            ['delete', "/api/v1/governance/committees/{$committee->id}/members/01J00000000000000000000000", ['X-Organisation-ID' => $org->id]],
            ['post', "/organisations/{$org->slug}/committees/{$committee->slug}/members", []],
            ['delete', "/organisations/{$org->slug}/committees/{$committee->slug}/members/a-1", []],
        ];
        foreach ($attempts as [$method, $uri, $headers]) {
            $response = $this->actingAs($member)->withHeaders($headers)->json(strtoupper($method), $uri, $body);
            $this->assertFalse($response->isSuccessful(), "{$method} {$uri} must not succeed");
            $this->assertFalse($response->isRedirection() && $response->headers->get('Location') !== null && !str_contains((string) $response->headers->get('Location'), 'login'),
                "{$method} {$uri} must not redirect as if done");
        }
    }
}
