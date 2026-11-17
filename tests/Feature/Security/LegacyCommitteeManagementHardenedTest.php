<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Contexts\Membership\Infrastructure\Models\CommitteeModel;
use App\Models\Member;
use App\Models\Organisation;
use App\Models\User;
use App\Models\UserOrganisationRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * PBDIGIT-383 S-13 (D-284): the legacy committee-management and member geography / search routes are HARDENED, not
 * retired. Owner/admin stays legacy SCREEN access only (D-104), never Governance authority (D-167).
 * - every route of the group carries `ensure.organisation` (the account belongs to the URL's organisation) and
 *   `organisation.bound` (every bound route model belongs to the URL's organisation);
 * - THE DUAL-ADMIN CASE: an account administering A and B, with the session on A and the URL on B, must not read or
 *   change A's committee or member through B's URL (the policy authorises B; the model was bound under A).
 */
final class LegacyCommitteeManagementHardenedTest extends TestCase
{
    use RefreshDatabase;

    private const GROUP_ACTIONS = [
        'CommitteeManagementController@index', 'CommitteeManagementController@create', 'CommitteeManagementController@store',
        'CommitteeManagementController@edit', 'CommitteeManagementController@update', 'CommitteeManagementController@cascaderConfig',
        'CommitteeManagementController@checkCodeExists', 'CommitteeManagementController@checkSlugExists',
        'MemberSearchController@index', 'MemberGeographyController@show', 'MemberGeographyController@update',
        'MemberGeographyController@nearbyCommittees',
    ];

    private Organisation $a;
    private Organisation $b;
    private User $dualAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->a = Organisation::factory()->create();
        $this->b = Organisation::factory()->create();
        $this->dualAdmin = User::factory()->create();
        foreach ([$this->a, $this->b] as $org) {
            UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $org->id, 'user_id' => $this->dualAdmin->id, 'role' => 'admin']);
        }
    }

    private function committee(Organisation $org, string $name = 'Original'): CommitteeModel
    {
        return CommitteeModel::withoutGlobalScopes()->create(CommitteeModel::factory()->raw([
            'organisation_id' => $org->id, 'type' => 'central', 'geo_unit_id' => null, 'name' => $name,
        ]));
    }

    private function member(Organisation $org): Member
    {
        return Member::withoutGlobalScopes()->create(Member::factory()->raw(['organisation_id' => $org->id]));
    }

    private function geoUnit(): int
    {
        DB::table('countries')->insertOrIgnore(['code' => 'NP', 'code_alpha3' => 'NPL', 'code_numeric' => '524', 'name_en' => 'Nepal',
            'name_local' => json_encode(['np' => 'नेपाल']), 'admin_levels' => json_encode(['1' => ['name' => 'Province']])]);

        return (int) DB::table('geo_administrative_units')->insertGetId(['country_code' => 'NP', 'admin_level' => 1, 'admin_type' => 'province',
            'code' => 'NP-P1-' . random_int(1, 999999), 'name_local' => json_encode(['np' => 'कोशी'])]);
    }

    private function asDualAdminInSessionOf(Organisation $org): static
    {
        return $this->actingAs($this->dualAdmin)->withSession(['current_organisation_id' => $org->id]);
    }

    public function test_every_route_of_the_group_carries_the_organisation_guard_and_the_bound_model_check(): void
    {
        $missing = [];
        foreach (Route::getRoutes() as $route) {
            $action = class_basename($route->getActionName());
            if (in_array($action, self::GROUP_ACTIONS, true)) {
                $mw = $route->gatherMiddleware();
                foreach (['ensure.organisation', 'organisation.bound'] as $required) {
                    if (!in_array($required, $mw, true)) {
                        $missing[] = "{$route->uri()} lacks {$required}";
                    }
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_dual_admin_cannot_read_a_committee_of_the_session_organisation_through_another_organisations_url(): void
    {
        $committeeOfA = $this->committee($this->a);

        $response = $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/committees/{$committeeOfA->slug}/edit");

        $this->assertFalse($response->isSuccessful(), "A's committee must not be served under B's URL");
    }

    public function test_dual_admin_cannot_change_a_committee_of_the_session_organisation_through_another_organisations_url(): void
    {
        $committeeOfA = $this->committee($this->a);

        $this->asDualAdminInSessionOf($this->a)->patch("/organisations/{$this->b->slug}/committees/{$committeeOfA->slug}", ['name' => 'Renamed via B']);

        $this->assertSame('Original', CommitteeModel::withoutGlobalScopes()->find($committeeOfA->id)->name);
    }

    public function test_dual_admin_cannot_read_or_change_a_member_of_the_session_organisation_through_another_organisations_url(): void
    {
        $memberOfA = $this->member($this->a);
        $geo = $this->geoUnit();

        $read = $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/members/{$memberOfA->id}/geography");
        $this->asDualAdminInSessionOf($this->a)->put("/organisations/{$this->b->slug}/members/{$memberOfA->id}/geography", ['geo_unit_id' => $geo]);

        $this->assertFalse($read->isSuccessful(), "A's member must not be served under B's URL");
        $this->assertNull(DB::table('members')->where('id', $memberOfA->id)->value('residence_geo_unit_id'), "A's member is unchanged");
    }

    public function test_a_mismatched_request_does_not_switch_the_session_organisation(): void
    {
        $committeeOfA = $this->committee($this->a);

        $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/committees/{$committeeOfA->slug}/edit");

        $this->assertSame($this->a->id, session('current_organisation_id'));
    }

    public function test_a_stranger_and_a_plain_member_are_refused_and_a_guest_is_sent_to_login(): void
    {
        $stranger = User::factory()->create();
        $plain = User::factory()->create();
        UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => $this->b->id, 'user_id' => $plain->id, 'role' => 'member']);

        $this->assertFalse($this->actingAs($stranger)->get("/organisations/{$this->b->slug}/committees")->isSuccessful());
        $this->assertFalse($this->actingAs($plain)->get("/organisations/{$this->b->slug}/committees")->isSuccessful());
        $this->app['auth']->forgetGuards();
        $this->get("/organisations/{$this->b->slug}/committees")->assertRedirect();
    }

    /** D-285 scenario 2: the URL decides. Session A, URL B, B's OWN committee: bound within B, served, session switched to B. */
    public function test_d285_dual_admin_opens_bs_committee_through_bs_url_from_a_session_on_a(): void
    {
        $committeeOfB = $this->committee($this->b);

        $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}/edit")->assertOk();
        $this->assertSame($this->b->id, session('current_organisation_id'), 'ensure.organisation switches to the URL organisation');

        $this->asDualAdminInSessionOf($this->a)->patch("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}", ['name' => 'Renamed in B']);
        $this->assertSame('Renamed in B', CommitteeModel::withoutGlobalScopes()->find($committeeOfB->id)->name);
    }

    /**
     * D-285 for {member}: session A, URL B binds B's member within B (no 404) and behaves exactly as with session B.
     * Not asserted 200: MemberGeographyController::show has a PRE-EXISTING TypeError (wrong MemberId class passed to the
     * repository; PBDIGIT-384), so the screen fails for every caller once the member is bound.
     */
    public function test_d285_dual_admin_binds_bs_member_through_bs_url_from_a_session_on_a(): void
    {
        $memberOfB = $this->member($this->b);
        $url = "/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography";

        $fromA = $this->asDualAdminInSessionOf($this->a)->get($url);
        $fromB = $this->asDualAdminInSessionOf($this->b)->get($url);

        $this->assertNotSame(404, $fromA->getStatusCode(), "B's member is bound within B's URL");
        $this->assertSame($fromB->getStatusCode(), $fromA->getStatusCode(), 'the URL decides: the same as from a session on B');
    }

    /** D-285: binding is within the URL organisation, so a stranger never gets the resource (refused by ensure.organisation). */
    public function test_d285_a_stranger_resolving_bs_committee_gets_nothing_of_it(): void
    {
        $committeeOfB = $this->committee($this->b, 'Secret');
        $stranger = User::factory()->create();

        $response = $this->actingAs($stranger)->get("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}/edit");

        $this->assertFalse($response->isSuccessful());
        $this->assertStringNotContainsString('Secret', (string) $response->getContent());
    }

    /** D-286: creating a committee redirects to the committee list (it redirected to the retired committee.dashboard and crashed). */
    public function test_d286_creating_a_committee_redirects_to_the_committee_list(): void
    {
        $response = $this->asDualAdminInSessionOf($this->b)->post("/organisations/{$this->b->slug}/committees", [
            'name' => 'New Committee', 'code' => 'NEWC' . random_int(100, 999), 'type' => 'central', 'governanceLevel' => 0, 'geoUnitId' => $this->geoUnit(),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('committees.index', ['organisation' => $this->b]));
    }

    public function test_the_admin_still_uses_the_legacy_screens_of_the_organisation_in_the_url(): void
    {
        $committeeOfB = $this->committee($this->b);

        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/committees")->assertOk();
        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}/edit")->assertOk();
    }
}
