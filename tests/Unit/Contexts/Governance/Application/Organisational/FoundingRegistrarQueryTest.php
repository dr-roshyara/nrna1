<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\FoundingRegistrarQuery;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-6e (PBDIGIT-419; D-433 Q-1; D-452 Q-E5 (a), D-S1 (A), D-S2; plan Rev 2.1 §5.1): the published question "is this
 * PersonRef the organisation's recorded founding registrar on this day, with its documents filed?". Close, then read
 * (D-357, D-366); everything else is false (fail closed); the office is NOT checked (not a recording authority).
 */
final class FoundingRegistrarQueryTest extends TestCase
{
    private const ORG_A = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const ORG_B = 'bbbbbbbb-2222-4222-8222-222222222222';

    /** @var list<string> every port call, in order */
    private array $calls = [];

    private bool $closed = true;

    /** @var array<string, list<string>> organisation → filed document refs */
    private array $filed = [self::ORG_A => ['statutes-2019', 'naming-decision-2026']];

    private ?\Throwable $storeFailure = null;

    private function query(): FoundingRegistrarQuery
    {
        $calls = &$this->calls;
        $test = $this;
        $knowledge = new class ($calls, $test) implements GovernanceKnowledge {
            /** @param list<string> $calls */
            public function __construct(private array &$calls, private FoundingRegistrarQueryTest $test)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->calls[] = 'close:' . $organisation->value();

                return new BoundaryReading(1_000, $this->test->isClosed() ? 1_005 : 999);
            }
        };
        $registrars = new class ($calls, $test) implements FoundingRegistrarRepository {
            /** @param list<string> $calls */
            public function __construct(private array &$calls, private FoundingRegistrarQueryTest $test)
            {
            }

            public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
            {
                $this->calls[] = 'registrar:' . $organisation->value();
                $this->test->maybeFail();

                return $organisation->value() === 'aaaaaaaa-1111-4111-8111-111111111111'
                    // the office here differs from anything a caller could name: the query must not care (no office check)
                    ? FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('some-office'), PersonRef::fromString('R-registrar'), Day::of(100), 'statutes-2019', 'naming-decision-2026')
                    : null;
            }
        };
        $filed = new class ($calls, $test) implements FiledDocuments {
            /** @param list<string> $calls */
            public function __construct(private array &$calls, private FoundingRegistrarQueryTest $test)
            {
            }

            public function isFiled(TenantId $organisation, string $documentRef): bool
            {
                $this->calls[] = 'filed:' . $documentRef;

                return $this->test->isFiledFor($organisation->value(), $documentRef);
            }
        };

        return new FoundingRegistrarQuery(new KnowledgeBoundaryQuery($knowledge), $registrars, $filed);
    }

    public function isClosed(): bool
    {
        return $this->closed;
    }

    public function isFiledFor(string $organisation, string $document): bool
    {
        return in_array($document, $this->filed[$organisation] ?? [], true);
    }

    public function maybeFail(): void
    {
        if ($this->storeFailure !== null) {
            throw $this->storeFailure;
        }
    }

    private function ask(string $org = self::ORG_A, string $person = 'R-registrar', int $day = 100): bool
    {
        return $this->query()->isFoundingRegistrar(TenantId::fromString($org), $person, $day);
    }

    public function test_the_registrar_on_the_commencement_day_with_both_documents_is_true_and_the_close_comes_first(): void
    {
        $this->assertTrue($this->ask());
        $this->assertSame(['close:' . self::ORG_A, 'registrar:' . self::ORG_A, 'filed:statutes-2019', 'filed:naming-decision-2026'], $this->calls);
    }

    public function test_after_the_commencement_day_is_true(): void
    {
        $this->assertTrue($this->ask(day: 5000));
    }

    public function test_the_office_is_not_checked(): void
    {
        // the stored registrar's office is 'some-office'; nothing about an office is asked or compared
        $this->assertTrue($this->ask());
    }

    public function test_no_registrar_is_false(): void
    {
        $this->assertFalse($this->ask(org: self::ORG_B));
    }

    public function test_another_person_is_false_and_no_document_is_read(): void
    {
        $this->assertFalse($this->ask(person: 'R-other'));
        $this->assertSame(['close:' . self::ORG_A, 'registrar:' . self::ORG_A], $this->calls);
    }

    public function test_a_day_before_commencement_is_false_and_no_document_is_read(): void
    {
        $this->assertFalse($this->ask(day: 99));
        $this->assertSame(['close:' . self::ORG_A, 'registrar:' . self::ORG_A], $this->calls);
    }

    public function test_unfiled_statutes_are_false(): void
    {
        $this->filed = [self::ORG_A => ['naming-decision-2026']];
        $this->assertFalse($this->ask());
    }

    public function test_an_unfiled_naming_decision_is_false(): void
    {
        $this->filed = [self::ORG_A => ['statutes-2019']];
        $this->assertFalse($this->ask());
    }

    public function test_a_boundary_not_closed_is_false_and_nothing_is_read(): void
    {
        $this->closed = false;
        $this->assertFalse($this->ask());
        $this->assertSame(['close:' . self::ORG_A], $this->calls, 'D-357: never an answer from a boundary that is not closed');
    }

    public function test_the_registrar_of_one_organisation_is_false_for_another_and_only_that_organisation_is_read(): void
    {
        $this->filed[self::ORG_B] = ['statutes-2019', 'naming-decision-2026'];
        $this->assertFalse($this->ask(org: self::ORG_B, person: 'R-registrar'));
        $this->assertSame(['close:' . self::ORG_B, 'registrar:' . self::ORG_B], $this->calls);
    }

    public function test_an_empty_person_ref_throws_before_any_read(): void
    {
        try {
            $this->ask(person: '  ');
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->calls);
        }
    }

    public function test_a_negative_day_throws_before_any_read(): void
    {
        try {
            $this->ask(day: -1);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->calls);
        }
    }

    public function test_a_store_failure_propagates_and_never_becomes_an_answer(): void
    {
        $this->storeFailure = new \RuntimeException('store down');
        $this->expectExceptionObject($this->storeFailure);
        $this->ask();
    }
}
