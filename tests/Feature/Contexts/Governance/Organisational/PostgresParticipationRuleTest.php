<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\FunctionalOfficeAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\NewsletterParticipationRule;
use App\Contexts\Governance\Application\Organisational\ParticipationRuleAsAt;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationVerdict;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S3-1d-4 on PostgreSQL, through the PRODUCTION wiring (the routed organisation's own database): K-7 answers the
 * labelled platform default (D-161, D-168) at a closed boundary; GQ-2: a busy boundary is REFUSED, never the default;
 * AuthorityCheck and K-7 read one per-organisation head (both fail closed while it is held; boundaries seen in order
 * never go backwards) — they do NOT report one shared boundary when asked one after the other (D-357, D-366; corrected
 * by PBDIGIT-447 G-1b, D-368 F2); another organisation is refused.
 * PBDIGIT-447 G-1b (D-368 F5): the answer's verdict is explicit and a refusal keeps the day asked — **declared inverted
 * behaviour: a refusal's `day` was null before G-1b**; the Newsletter entry `NewsletterParticipationRule` answers the
 * same through the production wiring.
 */
final class PostgresParticipationRuleTest extends GovernancePostgresTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[self::A]);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    private function rule(string $organisation = self::A): ParticipationRuleAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(ParticipationRuleAsAt::class)->forOrganisation(TenantId::fromString($organisation), Day::of(25));
    }

    public function test_k7_answers_the_labelled_platform_default_at_a_closed_boundary(): void
    {
        $a = $this->rule();

        $this->assertTrue($a->isAnswered());
        $this->assertSame(['platform-default-d161', 'platform default (D-161)'], [$a->source, $a->label]);
        $this->assertSame(['in-force-and-not-suspended', 'in-force-and-not-suspended', 'belonging'], [$a->toReceiveNewsletters, $a->toPost, $a->toRead]);
        $this->assertSame(25, $a->day);
        $this->assertNotNull($a->closedThrough);
    }

    public function test_gq2_a_busy_boundary_is_refused_never_the_default(): void
    {
        $this->rule();   // a first committed boundary

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $a = $this->rule();
            $this->assertFalse($a->isAnswered());
            $this->assertSame('boundary-not-closed', $a->reason);
            $this->assertNull($a->source, 'GQ-2: no rule is reported from incomplete knowledge');
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    private function authority(): \App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(FunctionalOfficeAuthorityCheck::class)->check(TenantId::fromString(self::A),
            PersonRef::fromString('P-nobody'), FunctionalAct::sendNewsletter('bulletin', UnitRef::of(self::A, self::ROOT_A)), Day::of(25));
    }

    /**
     * **What this test proves is an S3-1d-1 property (one head per organisation), not GQ-3** (PBDIGIT-447 G-1b, D-368 F3;
     * the name is kept so the by-name suite comparison stays valid). The ordered-boundaries assertion below cannot tell a
     * shared τ from two moments; it shows only that the boundaries never go backwards.
     * GQ-3 ("the same per-organisation governanceClosedThrough"), as far as it is provable under D-357: every query
     * answers "as known now", so two questions asked one after the other close to two different moments and report
     * different values (a first RED of this test asserted equal values and failed: 1795697279284533 vs …294887).
     * What holds, and is proven here: (1) both read ONE head, so holding it makes both fail closed (GQ-1, GQ-2);
     * (2) questions asked in order see non-decreasing boundaries. Answering several questions at ONE shared τ would need
     * a shared-boundary API: a design question for Newsletter R1 (one send, one τ), reported, not decided here.
     */
    public function test_gq3_authority_check_and_k7_read_one_per_organisation_boundary(): void
    {
        $first = $this->rule();
        $middle = $this->authority();
        $last = $this->rule();
        $this->assertTrue($first->closedThrough <= $middle->closedThrough && $middle->closedThrough <= $last->closedThrough,
            'S3-1d-1 property (one head per organisation): boundaries seen in order never go backwards — not proof of one shared boundary (D-368 F3)');

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $this->assertSame('boundary-not-closed', $this->authority()->reason, 'AuthorityCheck waits on the same head (GQ-1)');
            $this->assertSame('boundary-not-closed', $this->rule()->reason, 'K-7 waits on the same head (GQ-2)');
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    public function test_another_organisation_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->rule(self::B);
    }

    private function newsletterRule(string $organisation, int $day): ParticipationRuleAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(NewsletterParticipationRule::class)->forDay(TenantId::fromString($organisation), $day);
    }

    /** PBDIGIT-447 G-1b, G-T3 end to end: the Newsletter entry answers K-7's rule, verdict `answered`, for the day asked. */
    public function test_g1b_the_newsletter_entry_answers_k7s_rule_with_an_explicit_verdict(): void
    {
        $a = $this->newsletterRule(self::A, 25);

        $this->assertSame(ParticipationVerdict::Answered, $a->verdict);
        $this->assertSame(25, $a->day);
        $this->assertSame('in-force-and-not-suspended', $a->toReceiveNewsletters);
        $this->assertNotNull($a->closedThrough);
    }

    /** PBDIGIT-447 G-1b, G-T3 (F5) end to end: a busy boundary is refused with the verdict and the day asked (declared inversion: the day was null). */
    public function test_g1b_a_busy_boundary_is_refused_with_its_verdict_and_the_day_asked(): void
    {
        $this->rule();

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            foreach ([$this->rule(), $this->newsletterRule(self::A, 25)] as $refused) {
                $this->assertSame(ParticipationVerdict::Refused, $refused->verdict);
                $this->assertSame('boundary-not-closed', $refused->reason);
                $this->assertSame(25, $refused->day, 'F5: the day asked is kept in a refusal');
                $this->assertNull($refused->toReceiveNewsletters);
            }
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    /** PBDIGIT-447 G-1b, G-T6 end to end: the Newsletter entry for another organisation is refused by routing (it propagates). */
    public function test_g1b_the_newsletter_entry_for_another_organisation_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->newsletterRule(self::B, 25);
    }
}
