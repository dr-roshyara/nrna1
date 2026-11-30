<?php

namespace Tests\Feature\Membership;

use App\Domain\Shared\ValueObjects\Money;
use App\Events\MembershipFeePaid;
use App\Models\Member;
use App\Models\MembershipFee;
use App\Models\Organisation;
use App\Models\User;
use App\Services\MembershipPaymentService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * PBDIGIT-209 — business-state verification of recording a membership fee payment.
 *
 * Asserts the business outcome of POST …/fees/{fee}/pay, not only the redirect:
 * the payment row (method, reference, amount, currency, recorder), the fee state,
 * the MembershipFeePaid event, and tenant isolation. Also asserts that
 * `recorded_by` can never hold a non-user id.
 */
class MembershipFeePaymentBusinessStateTest extends TestCase
{
    use RefreshDatabase;

    private Organisation $organisation;
    private User $admin;
    private Member $member;
    private MembershipFee $fee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organisation = Organisation::factory()->create(['uses_full_membership' => true]);

        $this->admin = User::factory()->create();
        $this->admin->organisationRoles()->create([
            'organisation_id' => $this->organisation->id,
            'role' => 'admin',
        ]);

        $this->member = Member::factory()->create(['organisation_id' => $this->organisation->id]);
        $this->fee = MembershipFee::factory()->create([
            'member_id' => $this->member->id,
            'organisation_id' => $this->organisation->id,
            'status' => 'pending',
            'amount' => 100.00,
        ]);
    }

    public function test_paying_a_fee_records_the_payment_marks_the_fee_paid_and_fires_the_event(): void
    {
        // Another organisation's pending fee must stay untouched (tenant isolation).
        $otherOrganisation = Organisation::factory()->create(['uses_full_membership' => true]);
        $otherMember = Member::factory()->create(['organisation_id' => $otherOrganisation->id]);
        $otherFee = MembershipFee::factory()->create([
            'member_id' => $otherMember->id,
            'organisation_id' => $otherOrganisation->id,
            'status' => 'pending',
            'amount' => 100.00,
        ]);

        $dispatched = [];
        Event::listen(MembershipFeePaid::class, function (MembershipFeePaid $event) use (&$dispatched) {
            $dispatched[] = $event;
        });

        $this->actingAs($this->admin);
        session(['current_organisation_id' => $this->organisation->id]);

        $response = $this->post(
            route('organisations.members.fees.pay', [
                'organisation' => $this->organisation->slug,
                'member' => $this->member->id,
                'fee' => $this->fee->id,
            ]),
            [
                'payment_method' => 'cash',
                'payment_reference' => 'REF-209',
                'amount' => 100.00,
            ]
        );

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        // 1. The payment row carries method, reference, amount, currency and a user as recorder.
        $this->assertDatabaseCount('membership_payments', 1);
        $this->assertDatabaseHas('membership_payments', [
            'member_id' => $this->member->id,
            'fee_id' => $this->fee->id,
            'organisation_id' => $this->organisation->id,
            'amount' => 100.00,
            'currency' => 'EUR',
            'payment_method' => 'cash',
            'payment_reference' => 'REF-209',
            'status' => 'completed',
            'recorded_by' => $this->admin->id,
        ]);

        // 2. The fee is paid, with paid_at set.
        $this->fee->refresh();
        $this->assertSame('paid', $this->fee->status);
        $this->assertNotNull($this->fee->paid_at);

        // 3. MembershipFeePaid was dispatched once, for this fee.
        $this->assertCount(1, $dispatched);
        $this->assertSame($this->fee->id, $dispatched[0]->fee->id);

        // 4. Tenant isolation: the other organisation's fee is unchanged.
        $otherFee->refresh();
        $this->assertSame('pending', $otherFee->status);
        $this->assertNull($otherFee->paid_at);
    }

    public function test_recording_a_payment_without_an_authenticated_user_is_refused_and_writes_nothing(): void
    {
        Auth::logout();
        $this->assertNull(auth()->id());

        try {
            app(MembershipPaymentService::class)->recordPayment(
                $this->member,
                $this->fee,
                new Money(100.00, 'EUR'),
                'bank_transfer',
                'REF-NOUSER'
            );
            $this->fail('recordPayment must refuse when no user can be recorded as recorder.');
        } catch (AuthenticationException $e) {
            // expected: fail closed
        }

        $this->assertDatabaseCount('membership_payments', 0);
        $this->assertDatabaseMissing('membership_payments', ['recorded_by' => $this->organisation->id]);
        $this->fee->refresh();
        $this->assertSame('pending', $this->fee->status);
    }
}
