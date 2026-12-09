<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\Published\ContactAnswer;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use PHPUnit\Framework\TestCase;

/**
 * S-3 (PBDIGIT-427; D-101, D-354, D-75, D-392 (10), D-433 Q-5, D-446) structural guarantees:
 * - Organisation reaches Identity ONLY through the PersonReferences adapter, and only for IssueReference (Q-S3-5);
 * - Organisation's People code never touches accounts or login addresses (D-102, D-179);
 * - the People Domain imports nothing but its own Domain and Shared (pure PHP);
 * - the published contact answer exposes only its status and the address (D-354, D-101);
 * - no port finds a person by name or by contact (D-75, D-388, D-392 (10): no matching mechanism);
 * - Organisation's registrar entry equals Platform's (D-433 Q-5, Q-S3-6), pinned without a cross-context import.
 */
final class OrganisationPersonRecordBoundaryTest extends TestCase
{
    private const ORG = 'app/Contexts/Organisation/';

    private const ADAPTER = 'app/Contexts/Organisation/Infrastructure/People/IdentityPersonReferences.php';

    private const IDENTITY_ALLOWED = [
        'App\\Contexts\\Identity\\Application\\IssueReference',
        'App\\Contexts\\Identity\\Application\\IdentityUnavailable',
        'App\\Contexts\\Identity\\Domain\\LocalEntryRef',
    ];

    /** @return array<string, list<string>> path => imported class names */
    private static function imports(string $dir): array
    {
        $root = dirname(__DIR__, 2);
        $out = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$dir", \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            preg_match_all('/^use\s+([^;\s]+)\s*;/m', (string) file_get_contents($file->getPathname()), $m);
            $out[substr($file->getPathname(), strlen($root) + 1)] = $m[1];
        }

        return $out;
    }

    public function test_organisation_reaches_identity_only_through_the_adapter_and_only_for_issuing_references(): void
    {
        $found = [];
        foreach (self::imports(self::ORG) as $path => $uses) {
            foreach ($uses as $use) {
                if (str_starts_with($use, 'App\\Contexts\\Identity\\')) {
                    $found[] = "$path → $use";
                }
            }
        }
        $expected = array_map(static fn (string $c): string => self::ADAPTER . " → $c", self::IDENTITY_ALLOWED);
        sort($found);
        sort($expected);
        $this->assertSame($expected, $found);
    }

    public function test_the_people_code_never_touches_accounts_or_login_addresses(): void
    {
        $root = dirname(__DIR__, 2);
        foreach (['Domain/People', 'Application/People', 'Infrastructure/People'] as $dir) {
            foreach (array_keys(self::imports(self::ORG . $dir)) as $path) {
                $code = (string) file_get_contents("$root/$path");
                foreach (['Account', 'login', 'Login', 'users', 'App\\Models'] as $forbidden) {
                    $this->assertStringNotContainsString($forbidden, preg_replace('#/\*.*?\*/|//[^\n]*#s', '', $code) ?? '', "$path names $forbidden");
                }
            }
        }
    }

    public function test_the_people_domain_is_pure(): void
    {
        foreach (self::imports(self::ORG . 'Domain/People') as $path => $uses) {
            foreach ($uses as $use) {
                $this->assertTrue(str_starts_with($use, 'App\\Contexts\\Organisation\\Domain\\People\\') || $use === 'App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId',
                    "$path imports $use");
            }
        }
    }

    public function test_the_published_contact_answer_exposes_only_status_and_address(): void
    {
        $fields = array_map(static fn (\ReflectionProperty $p): string => $p->getName(), (new \ReflectionClass(ContactAnswer::class))->getProperties());

        $this->assertSame(['status', 'address'], $fields);
    }

    public function test_no_port_finds_a_person_by_name_or_contact_d75_d392(): void
    {
        $methods = array_map(static fn (\ReflectionMethod $m): string => $m->getName(), (new \ReflectionClass(PersonRecordRepository::class))->getMethods());
        sort($methods);

        // PBDIGIT-445 K-4a.1 (D-536 Q-B): `referencesCarried` lists the R a record carries; it finds no one by name or
        // contact, so it is not a matching mechanism under D-75 / D-392 (10). The regex below still applies to it.
        $this->assertSame(['find', 'findByImportOrigin', 'findByMemberNumber', 'findByRecordingKey', 'findByReference', 'referencesCarried', 'save'], $methods);
        foreach ($methods as $method) {
            $this->assertDoesNotMatchRegularExpression('/name|contact|email/i', $method);
        }
    }

    public function test_the_registrar_entry_equals_platforms_without_a_cross_context_import_q_s3_6(): void
    {
        $platform = (new \ReflectionClassConstant('App\\Contexts\\Platform\\Application\\WriteFoundingRecords', 'REGISTRAR_ENTRY'))->getValue();

        $this->assertSame($platform, PersonEntry::FOUNDING_REGISTRAR);
    }
}
