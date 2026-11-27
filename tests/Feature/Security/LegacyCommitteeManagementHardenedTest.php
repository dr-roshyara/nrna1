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
     * The model actually bound for {member} by the last request (the router keeps the dispatched route and its
     * resolved parameters), or null when binding did not produce a model. This proves IDENTITY independently of the
     * screen (written while MemberGeographyController failed with a TypeError for every caller; fixed by PBDIGIT-384,
     * whose own tests now assert the screen's success).
     */
    private function boundMember(): ?\App\Contexts\Membership\Infrastructure\Models\MemberContextModel
    {
        $bound = $this->app['router']->current()?->parameter('member');

        return $bound instanceof \App\Contexts\Membership\Infrastructure\Models\MemberContextModel ? $bound : null;
    }

    /** D-285 scenario A: session A, URL B, B's member → B's member is the bound model; the session switches to B. */
    public function test_d285_scenario_a_session_a_url_b_binds_exactly_bs_member_and_switches_to_b(): void
    {
        $memberOfB = $this->member($this->b);

        $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography");

        $this->assertSame([$memberOfB->id, $this->b->id], [$this->boundMember()?->id, $this->boundMember()?->organisation_id]);
        $this->assertSame($this->b->id, session('current_organisation_id'), 'switched to B after membership of B was verified');
    }

    /** D-285 scenario B: session A, URL B, A's member → no model bound (404 at binding); the session stays on A. */
    public function test_d285_scenario_b_session_a_url_b_with_as_member_binds_nothing(): void
    {
        $memberOfA = $this->member($this->a);

        $response = $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/members/{$memberOfA->id}/geography");

        $response->assertNotFound();
        $this->assertNull($this->boundMember(), 'A member of A is never bound under B');
        $this->assertSame($this->a->id, session('current_organisation_id'));
    }

    /** D-285 scenario C: a stranger gets no member data and is refused membership of B. */
    public function test_d285_scenario_c_a_stranger_gets_no_member_data(): void
    {
        $memberOfB = $this->member($this->b);
        $stranger = User::factory()->create();

        $response = $this->actingAs($stranger)->get("/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography");

        $this->assertFalse($response->isSuccessful());
        $this->assertStringNotContainsString((string) $memberOfB->membership_number, (string) $response->getContent());
        $this->assertNotSame($this->b->id, session('current_organisation_id'), 'membership of B refused: no switch');
    }

    /** D-285 scenario D: session B, URL B binds the very same model as scenario A. */
    public function test_d285_scenario_d_session_b_url_b_binds_the_same_member(): void
    {
        $memberOfB = $this->member($this->b);

        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography");

        $this->assertSame([$memberOfB->id, $this->b->id], [$this->boundMember()?->id, $this->boundMember()?->organisation_id]);
    }

    /** The URL-scoped relations drop ONLY the session `tenant` scope: soft deletion still applies (nothing deleted is bound). */
    public function test_d285_the_relations_keep_the_soft_delete_scope(): void
    {
        $deletedCommittee = $this->committee($this->b);
        $deletedCommittee->delete();
        $deletedMember = $this->member($this->b);
        \App\Contexts\Membership\Infrastructure\Models\MemberContextModel::withoutGlobalScopes()->find($deletedMember->id)->delete();

        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/committees/{$deletedCommittee->slug}/edit")->assertNotFound();
        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/members/{$deletedMember->id}/geography")->assertNotFound();
        $this->assertSame(0, $this->b->committees()->whereKey($deletedCommittee->id)->count());
    }

    /** D-285 for {committee}: the bound committee is B's, through Organisation::committees() (scopeBindings). */
    public function test_d285_committee_binding_resolves_bs_committee_through_the_organisation_relation(): void
    {
        $committeeOfB = $this->committee($this->b);
        $route = collect(Route::getRoutes())->first(fn ($r) => $r->getName() === 'committees.edit');

        $this->asDualAdminInSessionOf($this->a)->get("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}/edit")->assertOk();

        $bound = $this->app['router']->current()?->parameter('committee');
        $this->assertSame([(string) $committeeOfB->id, $this->b->id], [(string) $bound?->id, $bound?->organisation_id]);
        $this->assertTrue($route->enforcesScopedBindings(), 'committees.edit binds through scopeBindings()');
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
        $response->assertSessionHas('success', 'Committee created successfully.');
        $this->assertSame(1, CommitteeModel::withoutGlobalScopes()->where('organisation_id', $this->b->id)->where('name', 'New Committee')->count(), 'persisted in B');
    }

    public function test_d286_invalid_input_returns_errors_and_never_reports_success(): void
    {
        $response = $this->asDualAdminInSessionOf($this->b)->post("/organisations/{$this->b->slug}/committees", ['name' => '']);

        $response->assertSessionHasErrors(['name', 'code', 'type']);
        $response->assertSessionMissing('success');
        $this->assertSame(0, CommitteeModel::withoutGlobalScopes()->where('organisation_id', $this->b->id)->count());
    }

    public function test_the_admin_still_uses_the_legacy_screens_of_the_organisation_in_the_url(): void
    {
        $committeeOfB = $this->committee($this->b);

        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/committees")->assertOk();
        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/committees/{$committeeOfB->slug}/edit")->assertOk();
    }

    /**
     * PBDIGIT-384: the member geography screen serves the admin of the URL's organisation. It used to fail for EVERY
     * caller: (1) the controller passed Domain\ValueObjects\MemberId where MemberRepositoryInterface::find requires
     * Domain\Member\MemberId; (2) behind that, a legacy member without personal_info cannot be reconstituted as a
     * domain Member. READS therefore use the bound, organisation-checked record (Rule 5: Eloquent for reads); the
     * WRITE stays on the repository (Rule 5: repository for writes). A legacy member here has no personal_info.
     */
    public function test_pbdigit_384_the_admin_opens_the_member_geography_screen_of_a_legacy_member(): void
    {
        $geo = $this->geoUnit();
        $memberOfB = $this->member($this->b);
        DB::table('members')->where('id', $memberOfB->id)->update(['residence_geo_unit_id' => $geo]);

        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography")
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('residenceGeo.geo_unit_id', $geo));
    }

    public function test_pbdigit_384_the_admin_sets_the_residence_geography_of_a_member_with_valid_personal_info(): void
    {
        // a DOMAIN-VALID member: personal_info and a membership type (the domain requires both to reconstitute)
        $memberOfB = $this->member($this->b);
        $type = \App\Models\MembershipType::factory()->for($this->b)->create();
        DB::table('members')->where('id', $memberOfB->id)->update([
            'personal_info' => json_encode(['fullName' => 'Ada Lovelace', 'email' => 'ada@example.org']),
            'membership_type_id' => $type->id,
        ]);
        $geo = $this->geoUnit();

        $this->asDualAdminInSessionOf($this->b)->put("/organisations/{$this->b->slug}/members/{$memberOfB->id}/geography", ['geo_unit_id' => $geo])
            ->assertRedirect()            // a 500 has no session errors either, so assert the success path itself
            ->assertSessionHasNoErrors();

        $this->assertSame($geo, (int) DB::table('members')->where('id', $memberOfB->id)->value('residence_geo_unit_id'));
    }

    public function test_pbdigit_384_the_admin_queries_nearby_committees_of_a_legacy_member(): void
    {
        $geo = $this->geoUnit();
        DB::table('geo_administrative_units')->where('id', $geo)->update(['path' => "{$geo}"]);  // "nearby" = path prefix
        $memberOfB = $this->member($this->b);
        DB::table('members')->where('id', $memberOfB->id)->update(['residence_geo_unit_id' => $geo]);
        $committeeOfB = $this->committee($this->b, 'Koshi Committee');
        DB::table('committees')->where('id', $committeeOfB->id)->update(['geo_unit_id' => $geo]);

        // proves the member's geography was actually read: an empty list would also satisfy a mere structure check
        $this->asDualAdminInSessionOf($this->b)->get("/organisations/{$this->b->slug}/members/{$memberOfB->id}/nearby-committees")
            ->assertOk()
            ->assertJsonPath('committees.0.name', 'Koshi Committee');
    }
}
