<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.1 (PBDIGIT-433; plan Rev 2.3 §G "Architecture"; D-473 G1, G6; D-376): Organisation reads
 * Governance's attestations ONLY through Governance's published C-1 and GB-4, in ONE Infrastructure adapter.
 * - Organisation's Domain and Application import nothing of Governance (D-376); the import port speaks Organisation
 *   language only.
 * - No file under app/Contexts/Organisation imports a Governance Domain or Infrastructure type (production code never
 *   touches Governance persistence; the G6 fixture lives in tests/ only).
 * - Only `GovernanceAttestationReads` imports the C-1 / GB-4 types, and the provider binds the port to it.
 *
 * Verifies: `use` statements and fully-qualified names in app/Contexts/Organisation (comments stripped), and the
 * provider's binding line. Does NOT verify: names built in strings, **group `use` statements** (`use App\Contexts\{…}`;
 * review observation O1), raw SQL on Governance tables, or behaviour (unit and PostgreSQL tests do). The ratchet (A-3)
 * separately pins the seven published-language entries.
 *
 * File name: the one parent plan §10 lists (`OrganisationImportBoundaryTest.php`). Slice 4.1 first added these checks
 * under a name outside §10; moved here by review finding F41-5 (D-474), checks unchanged.
 */
final class OrganisationImportBoundaryTest extends TestCase
{
    private const ADAPTER = 'app/Contexts/Organisation/Infrastructure/Import/GovernanceAttestationReads.php';
    private const PROVIDER = 'app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php';
    private const C1_GB4 = '/\\\\?App\\\\Contexts\\\\Governance\\\\Application\\\\Organisational\\\\(RegisterAttestationLookup|RegisterPackageAttestations|PublishedLanguage\\\\(RegisterAttestationAnswer|RegisterAttestationOutcome|PackageAttestationsAnswer|PackageAttestationsOutcome|PackageAttestation))\b/';

    /** @return array<string, string> path → code without comments */
    private static function organisationCode(): array
    {
        $root = dirname(__DIR__, 2);
        $out = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            $out[substr($file->getPathname(), strlen($root) + 1)] = $code;
        }

        return $out;
    }

    public function test_organisation_domain_and_application_import_nothing_of_governance(): void
    {
        $offenders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match('#^app/Contexts/Organisation/(Domain|Application)/#', $path) === 1 && preg_match('/App\\\\Contexts\\\\Governance\\\\/', $code) === 1) {
                $offenders[] = $path;
            }
        }
        $this->assertSame([], $offenders, 'D-376: Organisation Domain/Application never import Governance');
    }

    public function test_no_organisation_file_imports_a_governance_domain_or_infrastructure_type(): void
    {
        $offenders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match('/App\\\\Contexts\\\\Governance\\\\(Domain|Infrastructure)\\\\/', $code) === 1) {
                $offenders[] = $path;
            }
        }
        $this->assertSame([], $offenders, 'only Governance published language may be used (G6: persistence stays in tests/)');
    }

    public function test_only_the_attestation_adapter_uses_c1_and_gb4(): void
    {
        $users = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match(self::C1_GB4, $code) === 1) {
                $users[] = $path;
            }
        }
        $this->assertSame([self::ADAPTER], $users);
    }

    public function test_the_provider_binds_the_port_to_the_adapter(): void
    {
        $code = (string) file_get_contents(dirname(__DIR__, 2) . '/' . self::PROVIDER);
        $this->assertMatchesRegularExpression('/->bind\(\s*AttestationReads::class\s*,\s*GovernanceAttestationReads::class\s*\)/', $code);
    }

    public function test_the_pattern_recognises_the_c1_and_gb4_names(): void
    {
        foreach (['RegisterAttestationLookup', 'RegisterPackageAttestations', 'PublishedLanguage\RegisterAttestationAnswer',
            'PublishedLanguage\RegisterAttestationOutcome', 'PublishedLanguage\PackageAttestationsAnswer', 'PublishedLanguage\PackageAttestationsOutcome',
            'PublishedLanguage\PackageAttestation'] as $type) {
            $this->assertMatchesRegularExpression(self::C1_GB4, 'use App\Contexts\Governance\Application\Organisational\\' . $type . ';', $type);
        }
        $this->assertDoesNotMatchRegularExpression(self::C1_GB4, 'use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;');
    }

    /**
     * S-5 Step 5, slice 5.3 (D-500; plan Rev 1.4.1 §H): the executor reaches Identity ONLY through S-3
     * (`IssuePersonReference`); it names no Identity type, nor any Membership or Governance type (the recorder port and the
     * attestation answers are Organisation's own language).
     */
    public function test_the_executor_names_no_identity_membership_or_governance_type(): void
    {
        $code = self::organisationCode()['app/Contexts/Organisation/Application/Import/ImportRowExecutor.php'] ?? null;

        $this->assertNotNull($code, 'the executor exists');
        $this->assertDoesNotMatchRegularExpression('/App\\\\Contexts\\\\(Identity|Membership|Governance)\\\\/', $code);
    }
}
