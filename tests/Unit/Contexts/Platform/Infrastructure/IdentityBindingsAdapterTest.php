<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure;

use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Platform\Application\Ports\BindingsUnavailable;
use App\Contexts\Platform\Infrastructure\IdentityBindingsAdapter;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 5 (D-363 (3), (4); C-2, C-3; DD-8): Platform's `IdentityBindings::isBound(accountId, O)`,
 * answered in PLATFORM Infrastructure by Identity's AccountDirectory and the one binding rule. The question is about
 * the given ACCOUNT, not the session. One reference → true; none, two or more, unknown or inactive account → false;
 * Identity unavailable or a malformed account id → BindingsUnavailable (fail closed, as IdentityContactAccounts).
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Platform
 */
final class IdentityBindingsAdapterTest extends TestCase
{
    private const ACCOUNT = '5f0c3a9e-1d2b-4c6e-8a7f-9b1e2d3c4a5b';
    private const PERSON = '7a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
    private const O = '11111111-1111-4111-8111-111111111111';
    private const R1 = '0123456789abcdef0123456789abcdef';
    private const R2 = 'fedcba9876543210fedcba9876543210';

    /** @param list<string> $refs */
    private static function adapter(?string $person, array $refs, bool $directoryDown = false, bool $bindingsDown = false): IdentityBindingsAdapter
    {
        $accounts = new class ($person, $directoryDown) implements AccountDirectory {
            /** @var list<string> */
            public array $asked = [];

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
        $bindings = new class ($refs, $bindingsDown) implements OrganisationBindings {
            /** @param list<string> $refs */
            public function __construct(private array $refs, private bool $down)
            {
            }

            public function refsOf(PersonId $person, TenantId $organisation): array
            {
                if ($this->down) {
                    throw new IdentityUnavailable('bindings down');
                }

                return array_map(static fn (string $r): OrganisationPersonRef => OrganisationPersonRef::fromString($r), $this->refs);
            }

            public function organisationsOf(PersonId $person): array
            {
                return [];
            }
        };

        return new IdentityBindingsAdapter($accounts, new BindingResolution($bindings));
    }

    private static function o(): TenantId
    {
        return TenantId::fromString(self::O);
    }

    public function test_an_account_with_exactly_one_binding_in_o_is_bound(): void
    {
        $this->assertTrue(self::adapter(self::PERSON, [self::R1])->isBound(self::ACCOUNT, self::o()));
    }

    public function test_no_binding_two_references_and_an_unknown_or_inactive_account_are_not_bound(): void
    {
        $this->assertFalse(self::adapter(self::PERSON, [])->isBound(self::ACCOUNT, self::o()), 'no binding');
        $this->assertFalse(self::adapter(self::PERSON, [self::R1, self::R2])->isBound(self::ACCOUNT, self::o()), 'ambiguous → false (DD-8)');
        $this->assertFalse(self::adapter(null, [self::R1])->isBound(self::ACCOUNT, self::o()), 'unknown or inactive account');
    }

    public function test_unavailable_bindings_refuse_the_request(): void
    {
        $this->expectException(BindingsUnavailable::class);
        self::adapter(self::PERSON, [], bindingsDown: true)->isBound(self::ACCOUNT, self::o());
    }

    public function test_an_unavailable_account_directory_refuses_the_request(): void
    {
        $this->expectException(BindingsUnavailable::class);
        self::adapter(self::PERSON, [self::R1], directoryDown: true)->isBound(self::ACCOUNT, self::o());
    }

    public function test_a_malformed_account_id_refuses_the_request_like_identity_contact_accounts(): void
    {
        $this->expectException(BindingsUnavailable::class);
        self::adapter(self::PERSON, [self::R1])->isBound('not-an-account-id', self::o());
    }
}
