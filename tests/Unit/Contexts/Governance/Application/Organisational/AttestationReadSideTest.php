<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\RegisterAttestationLookup;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * S-2a-2 (plan rev 6 §8 steps 2, 3, 17): what both questions of the G-4 read side share.
 * - I-1 / I-10: neither class can search or write: each depends only on the knowledge boundary and the resolution read.
 * - I-12: a malformed request is a contract violation, refused before any read.
 * - I-13: both classify the same citation identically.
 */
final class AttestationReadSideTest extends AttestationReadSideTestCase
{
    /** @return iterable<string, array{class-string}> */
    public static function readSideClasses(): iterable
    {
        yield 'C-1 lookup' => [RegisterAttestationLookup::class];
        yield 'C-2 authority check' => [AttestedMembershipAuthorityCheck::class];
    }

    /** Step 2 (I-1, I-10): exactly two dependencies, both read-only; no search port, no write port. */
    #[DataProvider('readSideClasses')]
    public function test_s2a2_each_read_side_class_depends_only_on_the_knowledge_boundary_and_the_resolution_read(string $class): void
    {
        $class = new \ReflectionClass($class);
        $types = array_map(static fn (\ReflectionParameter $p): string => (string) $p->getType(), $class->getConstructor()?->getParameters() ?? []);

        $this->assertSame([KnowledgeBoundaryQuery::class, ResolutionRepository::class], $types);
        $this->assertTrue($class->isFinal());
        $this->assertTrue($class->isReadOnly());
    }

    /** @return iterable<string, array{string, string, int}> */
    public static function malformedRequests(): iterable
    {
        yield 'empty resolution ref' => ['', 'p-att', 41];
        yield 'blank resolution ref' => ['   ', 'p-att', 41];
        yield 'empty part ref' => ['res-1', '', 41];
        yield 'negative day' => ['res-1', 'p-att', -1];
    }

    /** Step 3 (I-12): a malformed request throws before any read; it is never answered "not found". */
    #[DataProvider('malformedRequests')]
    public function test_s2a2_a_malformed_request_is_refused_before_any_read(string $resolutionRef, string $partRef, int $day): void
    {
        $this->record();
        $lookup = new RegisterAttestationLookup($this->knowledge(), $this->resolutions());
        $check = new AttestedMembershipAuthorityCheck($this->knowledge(), $this->resolutions());

        if ($day >= 0) {
            try {
                $lookup->find(self::t(), $resolutionRef, $partRef);
                $this->fail('C-1 must refuse a malformed request');
            } catch (\InvalidArgumentException) {
            }
        }
        try {
            $check->check(self::t(), $resolutionRef, $partRef, self::PACKAGE, self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, $day);
            $this->fail('C-2 must refuse a malformed request');
        } catch (\InvalidArgumentException) {
        }

        $this->assertSame(0, $this->knowledgeCalls, 'no boundary was closed');
        $this->assertSame(0, $this->resolutionReads, 'no resolution was read');
    }

    /** Step 17 (I-13, PAF-7): C-1 and C-2 classify every citation identically. */
    public function test_s2a2_the_lookup_and_the_authority_check_classify_the_same_citation_identically(): void
    {
        $scenarios = [
            'a complete attestation' => fn () => $this->record(),
            'another part type' => fn () => $this->record(type: \App\Contexts\Governance\Domain\Organisational\PartType::Appoint, content: ['position' => 'chair', 'person' => 'P-1']),
            'unreadable stored content' => fn () => $this->storeMalformedAttestation(),
            'nothing recorded' => fn () => null,
        ];
        foreach ($scenarios as $case => $arrange) {
            $this->store = new Doubles\InMemoryGovernanceStore();
            $arrange();
            foreach ([['res-1', 'p-att'], ['res-404', 'p-att'], ['res-1', 'p-404']] as [$r, $p]) {
                $found = (new RegisterAttestationLookup($this->knowledge(), $this->resolutions()))->find(self::t(), $r, $p);
                $authority = (new AttestedMembershipAuthorityCheck($this->knowledge(), $this->resolutions()))
                    ->check(self::t(), $r, $p, self::PACKAGE, self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, 41);
                $label = "{$case} at ({$r}, {$p})";

                $this->assertSame($found->outcome === \App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome::NotFound,
                    $authority->reason === 'no-such-attestation', $label . ': not found in one ⇔ not found in the other');
                $this->assertSame($found->reason === 'basis-not-established', $authority->reason === 'basis-not-established', $label . ': unreadable in both');
                $this->assertSame($found->outcome === \App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome::Found,
                    $authority->verdict === \App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict::Authorised, $label . ': found ⇔ authorised (this fixture qualifies)');
            }
        }
    }
}
