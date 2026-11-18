<?php

declare(strict_types=1);

namespace Tests\Feature\Organisation;

use App\Jobs\DispatchNewsletterBatchJob;
use App\Jobs\SendNewsletterBatchJob;
use App\Models\Member;
use App\Models\NewsletterRecipient;
use App\Models\Organisation;
use App\Models\OrganisationNewsletter;
use App\Models\OrganisationUser;
use App\Models\User;
use App\Models\UserOrganisationRole;
use App\Services\LegacyNewsletterFreeze;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * D-310 / D-312 (COM-04): the legacy Newsletter sends NO new publication while frozen, and campaigns already queued
 * or in progress stop. The freeze is ON by default: a missing setting means frozen. Nothing is deleted or rewritten:
 * the draft stays a draft, unsent recipients stay `pending`, and no campaign is marked failed.
 */
class NewsletterSendingFreezeTest extends TestCase
{
    use RefreshDatabase;

    private Organisation $organisation;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organisation = Organisation::factory()->create();
        $this->admin        = User::factory()->create();

        UserOrganisationRole::create([
            'organisation_id' => $this->organisation->id,
            'user_id'         => $this->admin->id,
            'role'            => 'admin',
        ]);
    }

    private function newsletter(string $status): OrganisationNewsletter
    {
        return OrganisationNewsletter::create([
            'organisation_id' => $this->organisation->id,
            'created_by'      => $this->admin->id,
            'subject'         => 'Frozen Newsletter',
            'html_content'    => '<p>Hello members!</p>',
            'status'          => $status,
        ]);
    }

    private function pendingRecipient(OrganisationNewsletter $newsletter): NewsletterRecipient
    {
        $user    = User::factory()->create();
        $orgUser = OrganisationUser::create([
            'organisation_id' => $this->organisation->id,
            'user_id'         => $user->id,
            'role'            => 'member',
            'status'          => 'active',
            'joined_at'       => now(),
        ]);
        $member = Member::create([
            'organisation_id'      => $this->organisation->id,
            'organisation_user_id' => $orgUser->id,
            'membership_number'    => 'M' . uniqid(),
            'status'               => 'active',
            'fees_status'          => 'unpaid',
        ]);

        return NewsletterRecipient::create([
            'organisation_newsletter_id' => $newsletter->id,
            'member_id'                  => $member->id,
            'email'                      => $user->email,
            'name'                       => $user->name,
            'status'                     => 'pending',
        ]);
    }

    public function test_the_freeze_is_on_by_default_and_a_missing_setting_means_frozen(): void
    {
        $this->assertTrue(config('newsletter.legacy_sending_frozen'));
        $this->assertTrue(LegacyNewsletterFreeze::isActive());

        config(['newsletter' => []]);
        $this->assertTrue(LegacyNewsletterFreeze::isActive(), 'fail closed');
    }

    public function test_sending_a_draft_is_refused_while_frozen_and_nothing_is_queued_or_deleted(): void
    {
        Queue::fake();
        $newsletter = $this->newsletter('draft');

        $this->actingAs($this->admin)
             ->patch(route('organisations.membership.newsletters.send', [$this->organisation->slug, $newsletter->id]))
             ->assertStatus(422)
             ->assertJsonFragment(['error' => LegacyNewsletterFreeze::MESSAGE]);

        $newsletter->refresh();
        $this->assertSame('draft', $newsletter->status, 'the draft is kept');
        $this->assertNull($newsletter->queued_at);
        $this->assertSame(0, NewsletterRecipient::where('organisation_newsletter_id', $newsletter->id)->count());
        Queue::assertNothingPushed();
        $this->assertDatabaseHas('newsletter_audit_logs', [
            'organisation_newsletter_id' => $newsletter->id,
            'action'                     => 'blocked_by_freeze',
        ]);
    }

    public function test_a_campaign_already_queued_does_not_start_while_frozen(): void
    {
        Queue::fake();
        $newsletter = $this->newsletter('queued');
        $recipient  = $this->pendingRecipient($newsletter);

        (new DispatchNewsletterBatchJob($newsletter->id))->handle();

        $this->assertSame('queued', $newsletter->refresh()->status);
        $this->assertSame('pending', $recipient->refresh()->status);
        Queue::assertNotPushed(SendNewsletterBatchJob::class);
        $this->assertDatabaseHas('newsletter_audit_logs', [
            'organisation_newsletter_id' => $newsletter->id,
            'action'                     => 'held_by_freeze',
        ]);
    }

    public function test_a_batch_in_progress_sends_nothing_while_frozen_and_the_campaign_is_not_marked_failed(): void
    {
        Mail::fake();
        $newsletter = $this->newsletter('processing');
        $recipient  = $this->pendingRecipient($newsletter);

        (new SendNewsletterBatchJob($newsletter->id, [$recipient->id]))->handle();

        Mail::assertNothingSent();
        $this->assertSame('pending', $recipient->refresh()->status, 'documents what was not sent');
        $this->assertSame('processing', $newsletter->refresh()->status);
    }

    public function test_an_explicitly_frozen_setting_blocks_sending_too(): void
    {
        config(['newsletter.legacy_sending_frozen' => true]);
        Queue::fake();
        $newsletter = $this->newsletter('draft');

        $this->actingAs($this->admin)
             ->patch(route('organisations.membership.newsletters.send', [$this->organisation->slug, $newsletter->id]))
             ->assertStatus(422);

        $this->assertSame('draft', $newsletter->refresh()->status);
        Queue::assertNothingPushed();
    }

    /** D-310: essential transactional and service email is not covered by the freeze. */
    public function test_transactional_email_is_not_affected_by_the_freeze(): void
    {
        Mail::fake();
        $this->assertTrue(LegacyNewsletterFreeze::isActive());

        Mail::to('someone@example.invalid')->send(new \App\Mail\VerifyEmailMail($this->admin, 'https://example.invalid/verify'));

        Mail::assertSent(\App\Mail\VerifyEmailMail::class);
    }

    public function test_when_the_freeze_is_lifted_sending_works_as_before(): void
    {
        config(['newsletter.legacy_sending_frozen' => false]);
        Queue::fake();
        $newsletter = $this->newsletter('draft');

        $this->actingAs($this->admin)
             ->patch(route('organisations.membership.newsletters.send', [$this->organisation->slug, $newsletter->id]))
             ->assertRedirect();

        $this->assertSame('queued', $newsletter->refresh()->status);
        Queue::assertPushed(DispatchNewsletterBatchJob::class);
    }
}
