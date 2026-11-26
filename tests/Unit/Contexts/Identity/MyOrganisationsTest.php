<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Identity;

use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\MyOrganisations;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 7 (plan §3; D-178 L-10): the organisations the signed-in person may pick, from Identity's own
 * bindings. Ids only: names belong to Platform. Listed = an organisation where the ONE binding rule answers Bound,
 * so the list never offers an organisation the entry would refuse (an Ambiguous one, D-363 (2)).
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity
 */
final class MyOrganisationsTest extends TestCase
{
    private const ACCOUNT = '5f0c3a9e-1d2b-4c6e-8a7f-9b1e2d3c4a5b';
    private const PERSON = '7a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
    private const A = '11111111-1111-4111-8111-111111111111';
    private const B = '22222222-2222-4222-8222-222222222222';
    private const R1 = '0123456789abcdef0123456789abcdef';
    private const R2 = 'fedcba9876543210fedcba9876543210';

    /** @param array<string, list<string>> $refsByOrganisation */
    private static function query(?string $account, ?string $person, array $refsByOrganisation, bool $down = false): MyOrganisations
    {
        $current = new class ($account) implements CurrentAccount {
            public function __construct(private ?string $a)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->a === null ? null : AccountId::fromString($this->a);
            }
        };
        $accounts = new class ($person) implements AccountDirectory {
            /** @var list<string> */
            public array $asked = [];

            public function __construct(private ?string $p)
            {
            }

            public function activePersonOf(AccountId $account): ?PersonId
            {
                $this->asked[] = $account->value();

                return $this->p === null ? null : PersonId::fromString($this->p);
            }
        };
        $bindings = new class ($refsByOrganisation, $down) implements OrganisationBindings {
            /** @param array<string, list<string>> $by */
            public function __construct(private array $by, private bool $down)
            {
            }

            public function refsOf(PersonId $person, TenantId $organisation): array
            {
                return array_map(static fn (string $r): OrganisationPersonRef => OrganisationPersonRef::fromString($r), $this->by[$organisation->value()] ?? []);
            }

            public function organisationsOf(PersonId $person): array
            {
                if ($this->down) {
                    throw new IdentityUnavailable('bindings down');
                }

                return array_map(static fn (string $o): TenantId => TenantId::fromString($o), array_keys($this->by));
            }
        };

        return new MyOrganisations($current, $accounts, $bindings, new BindingResolution($bindings));
    }

    /** @param list<TenantId> $ids @return list<string> */
    private static function values(array $ids): array
    {
        return array_map(static fn (TenantId $t): string => $t->value(), $ids);
    }

    public function test_the_organisations_where_the_person_is_bound_are_listed_as_ids(): void
    {
        $this->assertSame([self::A, self::B], self::values(self::query(self::ACCOUNT, self::PERSON, [self::A => [self::R1], self::B => [self::R2]])->forSession()));
    }

    public function test_an_ambiguous_organisation_is_not_offered(): void
    {
        $this->assertSame([self::B], self::values(self::query(self::ACCOUNT, self::PERSON, [self::A => [self::R1, self::R2], self::B => [self::R2]])->forSession()),
            'the entry would refuse it (Ambiguous), so the list does not offer it');
    }

    public function test_nobody_signed_in_or_an_inactive_account_gets_an_empty_list(): void
    {
        $this->assertSame([], self::query(null, self::PERSON, [self::A => [self::R1]])->forSession());
        $this->assertSame([], self::query(self::ACCOUNT, null, [self::A => [self::R1]])->forSession());
    }

    public function test_unreadable_bindings_refuse_instead_of_an_empty_list(): void
    {
        $this->expectException(IdentityUnavailable::class);
        self::query(self::ACCOUNT, self::PERSON, [], down: true)->forSession();
    }

    public function test_the_only_input_is_the_session(): void
    {
        $this->assertSame([], (new \ReflectionMethod(MyOrganisations::class, 'forSession'))->getParameters(), 'no caller can ask for another person\'s organisations');
    }
}
