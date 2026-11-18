<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrarHandler;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrarRecorded;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore;

/**
 * S3-1b (D-297; D-148; GTS §5): when an organisation joins, the founding registrar named in its competent body's decision
 * is recorded from evidence. **The platform only checks that the documents are filed; it creates no authority**, and
 * this claim is not checked with the registrar's recording act kind (GTS §5, D-178, D-195). Once per organisation; later
 * changes of registrar are decisions of the organisation.
 */
final class BootstrapFoundingRegistrarTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';

    private InMemoryGovernanceStore $store;
    private InMemoryFiledDocuments $documents;

    protected function setUp(): void
    {
        $this->store = new InMemoryGovernanceStore();
        $this->documents = new InMemoryFiledDocuments();
        $this->documents->file(TenantId::fromString(self::ORG), 'doc:statutes-v3');
        $this->documents->file(TenantId::fromString(self::ORG), 'doc:minutes-congress-2026');
    }

    private function bootstrap(string $key = 'k-1', string $person = 'P-7', string $naming = 'doc:minutes-congress-2026', string $org = self::ORG): \App\Contexts\Governance\Application\Organisational\GovernanceOutcome
    {
        return (new BootstrapFoundingRegistrarHandler($this->store, $this->documents, $this->store))
            ->handle(new BootstrapFoundingRegistrar($org, 'registrar', $person, 100, 'doc:statutes-v3', $naming, $key));
    }

    public function test_the_founding_registrar_is_recorded_from_its_filed_evidence(): void
    {
        $outcome = $this->bootstrap();

        $this->assertSame(OutcomeKind::Recorded, $outcome->kind);
        $this->assertInstanceOf(FoundingRegistrarRecorded::class, $outcome->events[0]);
        $registrar = $this->store->findFoundingRegistrar(TenantId::fromString(self::ORG));
        $this->assertSame(['P-7', 'registrar', 'doc:minutes-congress-2026'], [$registrar?->holder->value(), $registrar?->office->value(), $registrar?->namingDecisionRef]);
        $this->assertNull($this->store->lastEvidence, 'the bootstrap claim is not checked with the recording act kind');
    }

    public function test_evidence_that_is_not_filed_is_refused(): void
    {
        $outcome = $this->bootstrap(naming: 'doc:never-filed');

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::DocumentNotFiled, 'doc:never-filed'], [$outcome->kind, $outcome->refusal, $outcome->detail]);
        $this->assertSame(0, $this->store->commits);
    }

    public function test_the_statutes_must_be_filed_too(): void
    {
        $documents = new InMemoryFiledDocuments();
        $documents->file(TenantId::fromString(self::ORG), 'doc:minutes-congress-2026');
        $outcome = (new BootstrapFoundingRegistrarHandler($this->store, $documents, $this->store))
            ->handle(new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 100, 'doc:statutes-v3', 'doc:minutes-congress-2026', 'k'));

        $this->assertSame([ApplicationRefusal::DocumentNotFiled, 'doc:statutes-v3'], [$outcome->refusal, $outcome->detail]);
    }

    public function test_there_is_only_one_founding_registrar_per_organisation(): void
    {
        $this->bootstrap();
        $outcome = $this->bootstrap(key: 'k-2', person: 'P-8');

        $this->assertSame([OutcomeKind::Refused, ApplicationRefusal::FoundingRegistrarAlreadyRecorded], [$outcome->kind, $outcome->refusal]);
        $this->assertSame('P-7', $this->store->findFoundingRegistrar(TenantId::fromString(self::ORG))?->holder->value());
    }

    public function test_a_retry_with_the_same_key_is_a_replay(): void
    {
        $this->bootstrap();

        $this->assertSame([OutcomeKind::Replayed, 1], [$this->bootstrap()->kind, $this->store->commits]);
    }

    public function test_another_organisations_documents_do_not_count(): void
    {
        $other = 'bbbbbbbb-2222-4222-8222-222222222222';

        $this->assertSame(ApplicationRefusal::DocumentNotFiled, $this->bootstrap(org: $other)->refusal);
        $this->assertNull($this->store->findFoundingRegistrar(TenantId::fromString($other)));
    }

    public function test_the_fingerprint_covers_every_field_except_the_key(): void
    {
        $a = new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 100, 'doc:s', 'doc:n', 'k-1');

        $this->assertSame($a->fingerprint(), (new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 100, 'doc:s', 'doc:n', 'k-2'))->fingerprint());
        foreach ([
            new BootstrapFoundingRegistrar('bbbbbbbb-2222-4222-8222-222222222222', 'registrar', 'P-7', 100, 'doc:s', 'doc:n', 'k-1'),
            new BootstrapFoundingRegistrar(self::ORG, 'secretary', 'P-7', 100, 'doc:s', 'doc:n', 'k-1'),
            new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-8', 100, 'doc:s', 'doc:n', 'k-1'),
            new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 101, 'doc:s', 'doc:n', 'k-1'),
            new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 100, 'doc:t', 'doc:n', 'k-1'),
            new BootstrapFoundingRegistrar(self::ORG, 'registrar', 'P-7', 100, 'doc:s', 'doc:m', 'k-1'),
        ] as $other) {
            $this->assertNotSame($a->fingerprint(), $other->fingerprint());
        }
    }
}
