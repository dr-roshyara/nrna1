<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestation;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Governance\Application\Organisational\RegisterPackageAttestations;
use App\Contexts\Governance\Domain\Organisational\RegisterAttestation;
use PHPUnit\Framework\TestCase;

/**
 * GB-4 (PBDIGIT-425; D-407, D-443 §8a): the by-package read's structural guarantees.
 * - The published item carries exactly the D-407 allow-list — nothing else (no recorder, evaluation, evidence…).
 * - The internal reader never closes the knowledge boundary (it only reads within a closed one).
 * - C-2 never uses the public read (which closes its own boundary): one question, one close (D-366).
 */
final class GovernancePackageAttestationsReadTest extends TestCase
{
    private const DIR = 'app/Contexts/Governance/Application/Organisational/';

    private static function code(string $file): string
    {
        $out = '';
        foreach (token_get_all((string) file_get_contents(dirname(__DIR__, 2) . '/' . self::DIR . $file)) as $t) {
            $out .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        return $out;
    }

    public function test_the_published_item_exposes_exactly_the_d407_allow_list(): void
    {
        $fields = array_map(static fn (\ReflectionProperty $p): string => $p->getName(), (new \ReflectionClass(PackageAttestation::class))->getProperties());

        $this->assertSame(['resolutionRef', 'partRef', 'package', 'packageFingerprint', 'snapshot', 'snapshotFingerprint', 'referenceDate',
            'validationVersion', 'decisionDay', 'effectiveDay'], $fields);
    }

    /** GB4-10: the answer itself is pinned too — a recorder field added to it is caught structurally, not only by value. */
    public function test_the_published_answer_exposes_exactly_its_five_fields(): void
    {
        $fields = array_map(static fn (\ReflectionProperty $p): string => $p->getName(), (new \ReflectionClass(PackageAttestationsAnswer::class))->getProperties());

        $this->assertSame(['outcome', 'reason', 'closedThrough', 'package', 'attestations'], $fields);
    }

    /** GB4-9: the read's package-id rule is the Domain's D-401 identifier rule — the copy may never drift. */
    public function test_the_read_service_package_id_rule_equals_the_domain_identifier_rule_d401(): void
    {
        $read = (new \ReflectionClassConstant(RegisterPackageAttestations::class, 'PACKAGE_ID'))->getValue();
        $domain = (new \ReflectionClassConstant(RegisterAttestation::class, 'IDENTIFIER'))->getValue();

        $this->assertSame($domain, $read);
    }

    public function test_the_internal_reader_never_closes_the_knowledge_boundary(): void
    {
        $code = self::code('PackageAttestationReader.php');

        foreach (['KnowledgeBoundaryQuery', 'asKnownNow', 'asKnownAt', 'closeThenRead', 'GovernanceKnowledge'] as $close) {
            $this->assertStringNotContainsString($close, $code, "the reader must not close the boundary ({$close})");
        }
    }

    public function test_c2_reads_the_package_within_its_own_close_never_through_the_public_read(): void
    {
        $code = self::code('AttestedMembershipAuthorityCheck.php');

        $this->assertStringNotContainsString('RegisterPackageAttestations', $code);
        $this->assertSame(1, substr_count($code, 'new AttestationCitationReader('), 'C-2 closes through its one citation reader');
        $this->assertStringContainsString('readWithin($reading->boundary', $code, 'the package read receives the boundary C-2 already closed');
    }
}
