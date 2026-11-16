<?php

declare(strict_types=1);

namespace Tests\Feature\Membership;

use App\Contexts\Membership\Application\Committee\Ports\EventBusPort;
use App\Contexts\Membership\Application\Membership\Ports\CommitteeAssociationRepositoryPort;
use App\Contexts\Membership\Application\Membership\Ports\MembershipApplicationRepositoryPort;
use App\Contexts\Membership\Application\Membership\Ports\MembershipLineageRepositoryPort;
use App\Contexts\Membership\Domain\Committee\ValueObjects\CommitteeId;
use App\Contexts\Membership\Domain\Member\MemberId;
use App\Contexts\Membership\Domain\Membership\MembershipApplication;
use App\Contexts\Membership\Domain\Membership\ValueObjects\ApplicationReason;
use App\Contexts\Membership\Domain\Membership\ValueObjects\ApplicationStatus;
use App\Contexts\Membership\Domain\Membership\ValueObjects\MembershipApplicationId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use App\Models\Organisation;
use App\Models\User;
use App\Models\UserOrganisationRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Doubles\FakeEventBus;
use Tests\Doubles\InMemoryCommitteeAssociationRepository;
use Tests\Doubles\InMemoryMembershipApplicationRepository;
use Tests\Doubles\InMemoryMembershipLineageRepository;
use Tests\TestCase;

/**
 * PBDIGIT-371 S-1 (D-149): reviewing (approving or rejecting) a committee membership application needs authority.
 * Legacy model: the organisation's own owner / admin role (UserOrganisationRole), the same authority the legacy code
 * already uses for membership-application decisions (PublicMembershipApplicationController). A verified e-mail alone
 * is not authority; another organisation's admin has none here. A refusal leaves the application untouched.
 * The repositories are in-memory doubles (the handler's current signature); the HTTP route is the real one.
 */
final class CommitteeApplicationReviewAuthorisationTest extends TestCase
{
    use RefreshDatabase;

    private Organisation $organisation;
    private InMemoryMembershipApplicationRepository $applications;

    protected function setUp(): void
    {
        parent::setUp();
        $this->organisation = Organisation::factory()->create();
        $this->applications = new InMemoryMembershipApplicationRepository();
        $this->app->instance(MembershipApplicationRepositoryPort::class, $this->applications);
        $this->app->instance(CommitteeAssociationRepositoryPort::class, new InMemoryCommitteeAssociationRepository());
        $this->app->instance(MembershipLineageRepositoryPort::class, new InMemoryMembershipLineageRepository());
        $this->app->instance(EventBusPort::class, new FakeEventBus());
    }

    private function application(?Organisation $organisation = null): MembershipApplicationId
    {
        $id = MembershipApplicationId::generate();
        $this->applications->saveForTenant(MembershipApplication::submit($id, TenantId::fromString(($organisation ?? $this->organisation)->id),
            MemberId::generate(), CommitteeId::generate(), ApplicationReason::MANUAL, null, true));

        return $id;
    }

    private function userWithRole(?string $role, ?Organisation $organisation = null, bool $verified = true): User
    {
        $user = $verified ? User::factory()->create() : User::factory()->unverified()->create();
        if ($role !== null) {
            UserOrganisationRole::withoutGlobalScopes()->create(['organisation_id' => ($organisation ?? $this->organisation)->id, 'user_id' => $user->id, 'role' => $role]);
        }

        return $user;
    }

    private function review(User $user, MembershipApplicationId $id, string $action)
    {
        return $this->actingAs($user)->postJson('/organisations/' . $this->organisation->slug . '/committee/membership/review',
            ['application_id' => $id->value(), 'action' => $action]);
    }

    private function applicationStatus(MembershipApplicationId $id, ?Organisation $organisation = null): ApplicationStatus
    {
        return $this->applications->getOrFailForTenant($id, TenantId::fromString(($organisation ?? $this->organisation)->id))->status();
    }

    public function test_an_organisation_owner_or_admin_may_approve_and_reject(): void
    {
        foreach (['owner', 'admin'] as $role) {
            $reviewer = $this->userWithRole($role);
            $approve = $this->application();
            $reject = $this->application();

            $this->review($reviewer, $approve, 'APPROVE')->assertOk();
            $this->review($reviewer, $reject, 'REJECT')->assertOk();

            $this->assertSame(ApplicationStatus::APPROVED, $this->applicationStatus($approve), $role);
            $this->assertSame(ApplicationStatus::REJECTED, $this->applicationStatus($reject), $role);
        }
    }

    public function test_a_verified_user_without_a_role_can_neither_approve_nor_reject(): void
    {
        $user = $this->userWithRole(null);
        foreach (['APPROVE', 'REJECT'] as $action) {
            $id = $this->application();
            $this->review($user, $id, $action)->assertForbidden();
            $this->assertSame(ApplicationStatus::SUBMITTED, $this->applicationStatus($id), $action);
        }
    }

    public function test_a_plain_member_of_the_organisation_cannot_review(): void
    {
        $id = $this->application();

        $this->review($this->userWithRole('member'), $id, 'APPROVE')->assertForbidden();

        $this->assertSame(ApplicationStatus::SUBMITTED, $this->applicationStatus($id));
    }

    public function test_an_admin_of_another_organisation_cannot_review_here(): void
    {
        $other = Organisation::factory()->create();
        $id = $this->application();

        $this->review($this->userWithRole('admin', $other), $id, 'APPROVE')->assertForbidden();

        $this->assertSame(ApplicationStatus::SUBMITTED, $this->applicationStatus($id));
    }

    public function test_an_unverified_user_cannot_review_even_with_a_role(): void
    {
        $id = $this->application();

        $this->review($this->userWithRole('admin', verified: false), $id, 'APPROVE')->assertForbidden();

        $this->assertSame(ApplicationStatus::SUBMITTED, $this->applicationStatus($id));
    }
}
