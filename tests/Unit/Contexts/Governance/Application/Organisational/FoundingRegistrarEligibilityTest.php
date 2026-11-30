<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\FoundingRegistrarEligibility;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;

/**
 * S-6e (PBDIGIT-419; D-452 D-S1 (A); plan Rev 2.1 §5.2): the founding-registrar eligibility rule shared by the internal
 * recording authority (with its own office check) and the published FoundingRegistrarQuery (without it). It owns
 * holder, commencement and filed documents — never the office, never a bootstrap binding (D-391 (5)).
 */
final class FoundingRegistrarEligibilityTest extends TestCase
{
    private const ORG_A = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const ORG_B = 'bbbbbbbb-2222-4222-8222-222222222222';

    private InMemoryFiledDocuments $filed;

    /** @var list<string> */
    private array $reads = [];

    protected function setUp(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_A), 'statutes-2019');
        $this->filed->file(TenantId::fromString(self::ORG_A), 'naming-decision-2026');
    }

    private function eligibility(): FoundingRegistrarEligibility
    {
        $registrars = new class implements FoundingRegistrarRepository {
            public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
            {
                return $organisation->value() === 'aaaaaaaa-1111-4111-8111-111111111111'
                    ? FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('registrar-office'), PersonRef::fromString('P-registrar'), Day::of(100), 'statutes-2019', 'naming-decision-2026')
                    : null;
            }
        };
        $reads = &$this->reads;
        $filed = new class ($this->filed, $reads) implements FiledDocuments {
            /** @param list<string> $reads */
            public function __construct(private InMemoryFiledDocuments $inner, private array &$reads)
            {
            }

            public function isFiled(TenantId $organisation, string $documentRef): bool
            {
                $this->reads[] = $documentRef;

                return $this->inner->isFiled($organisation, $documentRef);
            }
        };

        return new FoundingRegistrarEligibility($registrars, $filed);
    }

    private static function a(): TenantId
    {
        return TenantId::fromString(self::ORG_A);
    }

    public function test_the_registrar_of_the_organisation_is_found_and_none_for_another(): void
    {
        $this->assertSame('P-registrar', $this->eligibility()->registrarOf(self::a())?->holder->value());
        $this->assertNull($this->eligibility()->registrarOf(TenantId::fromString(self::ORG_B)));
    }

    public function test_holder_and_commencement_are_pure_and_read_no_documents(): void
    {
        $e = $this->eligibility();
        $r = $e->registrarOf(self::a());
        self::assertNotNull($r);

        $this->assertTrue($e->isHolder($r, PersonRef::fromString('P-registrar')));
        $this->assertFalse($e->isHolder($r, PersonRef::fromString('P-other')));
        $this->assertTrue($e->hasCommenced($r, Day::of(100)), 'the commencement day itself counts');
        $this->assertTrue($e->hasCommenced($r, Day::of(250)));
        $this->assertFalse($e->hasCommenced($r, Day::of(99)));
        $this->assertSame([], $this->reads);
    }

    public function test_the_first_unfiled_document_statutes_first_stopping_at_the_first(): void
    {
        $e = $this->eligibility();
        $r = $e->registrarOf(self::a());
        self::assertNotNull($r);
        $this->assertNull($e->firstUnfiledDocument(self::a(), $r));
        $this->assertSame(['statutes-2019', 'naming-decision-2026'], $this->reads);

        $this->reads = [];
        $this->filed = new InMemoryFiledDocuments();
        $e = $this->eligibility();
        $this->assertSame('statutes-2019', $e->firstUnfiledDocument(self::a(), $r));
        $this->assertSame(['statutes-2019'], $this->reads, 'the naming decision is not read once the statutes are missing');

        $this->filed->file(self::a(), 'statutes-2019');
        $this->assertSame('naming-decision-2026', $this->eligibility()->firstUnfiledDocument(self::a(), $r));
    }

    public function test_documents_filed_for_another_organisation_do_not_count(): void
    {
        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(TenantId::fromString(self::ORG_B), 'statutes-2019');
        $this->filed->file(TenantId::fromString(self::ORG_B), 'naming-decision-2026');
        $e = $this->eligibility();
        $r = $e->registrarOf(self::a());
        self::assertNotNull($r);

        $this->assertSame('statutes-2019', $e->firstUnfiledDocument(self::a(), $r));
    }

    public function test_is_eligible_needs_registrar_holder_commencement_and_both_documents(): void
    {
        $this->assertTrue($this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-registrar'), Day::of(100)));
        $this->assertFalse($this->eligibility()->isEligible(TenantId::fromString(self::ORG_B), PersonRef::fromString('P-registrar'), Day::of(100)));
        $this->assertFalse($this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-other'), Day::of(100)));
        $this->assertFalse($this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-registrar'), Day::of(99)));

        $this->filed = new InMemoryFiledDocuments();
        $this->filed->file(self::a(), 'statutes-2019');
        $this->assertFalse($this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-registrar'), Day::of(100)));
    }

    public function test_is_eligible_reads_documents_only_after_holder_and_commencement_pass(): void
    {
        $this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-other'), Day::of(100));
        $this->eligibility()->isEligible(self::a(), PersonRef::fromString('P-registrar'), Day::of(99));
        $this->assertSame([], $this->reads);
    }
}
