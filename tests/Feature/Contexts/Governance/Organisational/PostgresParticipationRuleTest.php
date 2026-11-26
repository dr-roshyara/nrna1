<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\FunctionalOfficeAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\ParticipationRuleAsAt;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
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
 * GQ-3 (as far as S3-1d-4 can prove it, T-1 being S3-1d-3, not authorised): AuthorityCheck and K-7 asked together at
 * one moment report the same boundary; another organisation is refused.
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
            'one head: boundaries seen in order never go backwards');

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
}
