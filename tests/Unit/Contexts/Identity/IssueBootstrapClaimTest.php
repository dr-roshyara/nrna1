<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Identity;

use App\Contexts\Identity\Application\ClaimOutcome;
use App\Contexts\Identity\Application\ClaimRefusal;
use App\Contexts\Identity\Application\IssueBootstrapClaim;
use App\Contexts\Identity\Application\IssueBootstrapClaimCommand;
use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\BootstrapClaimStore;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Infrastructure\EnvironmentBootstrapClaimsPermitted;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6a (I-6; I-TDD-02 §6.2, §9; D-196, D-199, D-244 (4), D-427, D-428, D-429 DD-5 (1)): the application
 * rules of the founding registrar's bootstrap claim, with a fake store.
 * - production lock: when BootstrapClaimsPermitted says no, nothing reaches the store and the refusal is audited;
 * - the window is the platform default, 14 days (D-199); the bootstrap claim has no Governance evidence (D-196);
 * - the command refuses malformed operation ids and founding-decision references.
 */
final class IssueBootstrapClaimTest extends TestCase
{
    private const O = '11111111-1111-4111-8111-111111111111';

    private static function command(string $opId = 'op-1', string $decision = 'founding-decision-1'): IssueBootstrapClaimCommand
    {
        return new IssueBootstrapClaimCommand(TenantId::fromString(self::O), OrganisationPersonRef::fromString(str_repeat('a', 32)), $decision, $opId);
    }

    /** @return BootstrapClaimStore&object{calls: list<array<string, mixed>>, refusals: list<ClaimRefusal>} */
    private static function store(): BootstrapClaimStore
    {
        return new class implements BootstrapClaimStore {
            /** @var list<array<string, mixed>> */
            public array $calls = [];
            /** @var list<ClaimRefusal> */
            public array $refusals = [];

            public function issueBootstrap(TenantId $organisation, OrganisationPersonRef $ref, string $foundingDecisionRef, string $bootstrapOpId, ClaimCode $code, ClaimWindow $window): ClaimOutcome
            {
                $this->calls[] = compact('organisation', 'ref', 'foundingDecisionRef', 'bootstrapOpId', 'code', 'window');

                return ClaimOutcome::issued('22222222-2222-4222-8222-222222222222', $code, '2026-12-11 00:00:00+00');
            }

            public function recordRefusal(TenantId $organisation, ?string $claimId, ClaimRefusal $reason): void
            {
                $this->refusals[] = $reason;
            }
        };
    }

    private static function permitted(bool $answer): BootstrapClaimsPermitted
    {
        return new class ($answer) implements BootstrapClaimsPermitted {
            public function __construct(private readonly bool $answer)
            {
            }

            public function permitted(): bool
            {
                return $this->answer;
            }
        };
    }

    public function test_when_bootstrap_claims_are_not_permitted_nothing_reaches_the_store_and_the_refusal_is_audited(): void
    {
        $store = self::store();
        $out = (new IssueBootstrapClaim(self::permitted(false), $store, new RandomClaimCodes()))->issue(self::command());

        $this->assertSame('refused', $out->status);
        $this->assertSame(ClaimRefusal::BootstrapNotPermitted, $out->refusal);
        $this->assertNull($out->code, 'a refusal never carries a code');
        $this->assertSame([], $store->calls, 'D-244 (4) / D-428 (4): no bootstrap claim is created');
        $this->assertSame([ClaimRefusal::BootstrapNotPermitted], $store->refusals);
    }

    public function test_a_permitted_issuance_uses_the_platform_default_window_and_a_fresh_code(): void
    {
        $store = self::store();
        $out = (new IssueBootstrapClaim(self::permitted(true), $store, new RandomClaimCodes()))->issue(self::command('op-7', 'decision-x'));

        $this->assertSame('issued', $out->status);
        $this->assertNotNull($out->code);
        $this->assertCount(1, $store->calls);
        $call = $store->calls[0];
        $this->assertSame(['op-7', 'decision-x'], [$call['bootstrapOpId'], $call['foundingDecisionRef']]);
        $this->assertSame([ClaimWindow::PLATFORM_DEFAULT_DAYS, 'platform-default', false], [$call['window']->days, $call['window']->source, $call['window']->capped], 'D-199: 14 days, labelled platform default');
        $this->assertSame($out->code, $call['code'], 'the code handed to the store is the one returned once to the caller');
    }

    public function test_the_command_refuses_malformed_operation_ids_and_decision_references(): void
    {
        foreach ([['', 'd'], ['op 1', 'd'], [str_repeat('x', 129), 'd'], ['op', ''], ['op', 'has space']] as [$op, $decision]) {
            try {
                self::command($op, $decision);
                $this->fail("accepted op '{$op}' / decision '{$decision}'");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_environment_lock_permits_only_local_and_testing_with_the_flag_set(): void
    {
        $cases = [
            ['production', true, false], ['production', false, false], ['staging', true, false],
            ['local', true, true], ['testing', true, true], ['local', false, false], ['testing', false, false], ['', true, false],
        ];
        foreach ($cases as [$environment, $enabled, $expected]) {
            $this->assertSame($expected, (new EnvironmentBootstrapClaimsPermitted($environment, $enabled))->permitted(), "{$environment} / " . var_export($enabled, true));
        }
    }
}
