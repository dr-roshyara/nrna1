<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Identity;

use App\Contexts\Identity\Application\ActingRef;
use App\Contexts\Identity\Application\ActingRefRefusal;
use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\BindingState;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\ContextPersonRefs;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\IssuedReferences;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 2 (I-TDD-02 §7 R-1; plan DD-1 … DD-8): `ActingRef(session, O) → R | NotBound | Ambiguous |
 * Unavailable`, with NotSignedIn and AccountNotActive as refusals of the session itself. The chain is
 * session → active Account → Person → BindingResolution: no e-mail, no users.id as R, no request parameter (DD-2);
 * only O's R (DD-3); it reads, never mints (DD-1).
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity
 */
final class ActingRefTest extends TestCase
{
    private const ACCOUNT = '5f0c3a9e-1d2b-4c6e-8a7f-9b1e2d3c4a5b';
    private const PERSON = '7a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
    private const O = '11111111-1111-4111-8111-111111111111';
    private const R1 = '0123456789abcdef0123456789abcdef';
    private const R2 = 'fedcba9876543210fedcba9876543210';

    private static function current(?string $account): CurrentAccount
    {
        return new class ($account) implements CurrentAccount {
            public function __construct(private ?string $a)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->a === null ? null : AccountId::fromString($this->a);
            }
        };
    }

    private static function accounts(?string $person, bool $down = false): AccountDirectory
    {
        return new class ($person, $down) implements AccountDirectory {
            public function __construct(private ?string $p, private bool $down)
            {
            }

            public function activePersonOf(AccountId $account): ?PersonId
            {
                if ($this->down) {
                    throw new IdentityUnavailable('directory down');
                }

                return $this->p === null ? null : PersonId::fromString($this->p);
            }
        };
    }

    /** @param list<string> $refs */
    private static function bindings(array $refs, bool $down = false): OrganisationBindings
    {
        return new class ($refs, $down) implements OrganisationBindings {
            /** @var list<array{string, string}> */
            public array $asked = [];

            /** @param list<string> $refs */
            public function __construct(private array $refs, private bool $down)
            {
            }

            public function refsOf(PersonId $person, TenantId $organisation): array
            {
                if ($this->down) {
                    throw new IdentityUnavailable('bindings down');
                }
                $this->asked[] = [$person->value(), $organisation->value()];

                return array_map(static fn (string $r): OrganisationPersonRef => OrganisationPersonRef::fromString($r), $this->refs);
            }

            public function organisationsOf(PersonId $person): array
            {
                return [];
            }
        };
    }

    private static function actingRef(CurrentAccount $current, AccountDirectory $accounts, OrganisationBindings $bindings): ActingRef
    {
        return new ActingRef($current, $accounts, new BindingResolution($bindings));
    }

    public function test_a_bound_signed_in_person_gets_organisation_os_own_reference(): void
    {
        $bindings = self::bindings([self::R1]);

        $answer = self::actingRef(self::current(self::ACCOUNT), self::accounts(self::PERSON), $bindings)->for(TenantId::fromString(self::O));

        $this->assertTrue($answer->isBound());
        $this->assertNull($answer->refusal);
        $this->assertSame(BindingState::Bound, $answer->binding);
        $this->assertSame(self::R1, $answer->ref()->value());
        $this->assertSame([[self::PERSON, self::O]], $bindings->asked, 'DD-3: the Person of the session, in O only');
    }

    public function test_nobody_signed_in_is_refused_and_no_binding_is_read(): void
    {
        $bindings = self::bindings([self::R1]);

        $answer = self::actingRef(self::current(null), self::accounts(self::PERSON), $bindings)->for(TenantId::fromString(self::O));

        $this->assertSame(ActingRefRefusal::NotSignedIn, $answer->refusal);
        $this->assertNull($answer->binding);
        $this->assertFalse($answer->isBound());
        $this->assertSame([], $bindings->asked);
    }

    public function test_an_inactive_account_is_refused_and_its_binding_is_untouched(): void
    {
        $bindings = self::bindings([self::R1]);

        $answer = self::actingRef(self::current(self::ACCOUNT), self::accounts(null), $bindings)->for(TenantId::fromString(self::O));

        $this->assertSame(ActingRefRefusal::AccountNotActive, $answer->refusal, 'DD-7: no valid session; the binding stays');
        $this->assertFalse($answer->isBound());
        $this->assertSame([], $bindings->asked);
    }

    public function test_not_bound_ambiguous_and_unavailable_are_answers_without_a_reference(): void
    {
        $o = TenantId::fromString(self::O);
        $cases = [
            'not bound' => [self::accounts(self::PERSON), self::bindings([]), BindingState::NotBound],
            'ambiguous' => [self::accounts(self::PERSON), self::bindings([self::R1, self::R2]), BindingState::Ambiguous],
            'bindings unreadable' => [self::accounts(self::PERSON), self::bindings([], down: true), BindingState::Unavailable],
            'directory unreadable' => [self::accounts(self::PERSON, down: true), self::bindings([self::R1]), BindingState::Unavailable],
        ];
        foreach ($cases as $name => [$accounts, $bindings, $state]) {
            $answer = self::actingRef(self::current(self::ACCOUNT), $accounts, $bindings)->for($o);
            $this->assertSame($state, $answer->binding, $name);
            $this->assertNull($answer->refusal, $name);
            $this->assertFalse($answer->isBound(), $name);
        }
        $this->expectException(\LogicException::class);
        self::actingRef(self::current(self::ACCOUNT), self::accounts(self::PERSON), self::bindings([]))->for($o)->ref();
    }

    /** DD-1, DD-2: R-1 cannot mint (no minting port is reachable) and takes no identity from the request. */
    public function test_r1_has_no_minting_port_and_no_caller_supplied_identity(): void
    {
        $constructor = new \ReflectionMethod(ActingRef::class, '__construct');
        $types = array_map(static fn (\ReflectionParameter $p): string => (string) $p->getType(), $constructor->getParameters());
        foreach ([ContextPersonRefs::class, IssuedReferences::class] as $minting) {
            $this->assertNotContains($minting, $types, "R-1 must not depend on {$minting}");
        }
        $for = new \ReflectionMethod(ActingRef::class, 'for');
        $this->assertSame([TenantId::class], array_map(static fn (\ReflectionParameter $p): string => (string) $p->getType(), $for->getParameters()),
            'the only input is the organisation: the person comes from the session');
    }
}
