<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Identity;

use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\BindingState;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 1 (I-TDD-02 §7, §18; D-363 (2)): the ONE rule that turns a Person's bindings in organisation O
 * into an answer. It is shared by R-1 (the signed-in session) and Platform's account check, so the rule exists once.
 * 0 references → NotBound · 1 → Bound(R) · 2 or more → Ambiguous (refused, never one picked) · unreadable → Unavailable.
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity
 */
final class BindingResolutionTest extends TestCase
{
    private const PERSON = '7a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
    private const O = '11111111-1111-4111-8111-111111111111';
    private const R1 = '0123456789abcdef0123456789abcdef';
    private const R2 = 'fedcba9876543210fedcba9876543210';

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

    private static function resolve(OrganisationBindings $bindings): \App\Contexts\Identity\Application\BindingAnswer
    {
        return (new BindingResolution($bindings))->forPerson(PersonId::fromString(self::PERSON), TenantId::fromString(self::O));
    }

    public function test_one_reference_is_bound_with_that_reference_and_only_organisation_o_is_asked(): void
    {
        $bindings = self::bindings([self::R1]);

        $answer = self::resolve($bindings);

        $this->assertSame(BindingState::Bound, $answer->state);
        $this->assertTrue($answer->isBound());
        $this->assertSame(self::R1, $answer->ref()->value());
        $this->assertSame([[self::PERSON, self::O]], $bindings->asked, 'DD-3: only O is asked');
    }

    public function test_no_reference_is_not_bound_and_has_no_reference(): void
    {
        $answer = self::resolve(self::bindings([]));

        $this->assertSame(BindingState::NotBound, $answer->state);
        $this->assertFalse($answer->isBound());
        $this->expectException(\LogicException::class);
        $answer->ref();
    }

    public function test_two_references_are_ambiguous_and_neither_is_chosen(): void
    {
        $answer = self::resolve(self::bindings([self::R1, self::R2]));

        $this->assertSame(BindingState::Ambiguous, $answer->state, 'DD-6, D-363 (2): never pick one');
        $this->assertFalse($answer->isBound());
        $this->expectException(\LogicException::class);
        $answer->ref();
    }

    public function test_unreadable_bindings_are_unavailable_never_not_bound(): void
    {
        $answer = self::resolve(self::bindings([], down: true));

        $this->assertSame(BindingState::Unavailable, $answer->state, 'DD-5: refused, no fallback');
        $this->assertFalse($answer->isBound());
    }
}
