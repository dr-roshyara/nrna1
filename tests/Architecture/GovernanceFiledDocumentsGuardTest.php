<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1 … G-3; D-340; D-101): the shape of the filed-documents capability.
 *
 * Verifies:
 * 1. the read port `FiledDocuments` stays read-only (`isFiled` only): the readers inside the decision lock never gain a
 *    write method (read / write separation);
 * 2. the adapters import only Governance, Shared, Platform's PUBLISHED routing and Laravel's database layer, and do no
 *    HTTP, file-system, process or network I/O, and reach no second connection inline (no `DB::`, `PDO`, `app(`,
 *    `resolve(`, `->connection(`; review GB1-4) (D-340: no external I/O inside the decision lock; no central or
 *    external document storage);
 * 3. the new Domain and Application files import no framework code;
 * 4. `FiledDocuments::class`, `FiledDocumentsRecorder::class` and `RecordingAuthorityPort::class` are bound exactly once,
 *    in GovernanceOrganisationalServiceProvider (no second, bypassing binding).
 * Does NOT verify: indirect references (a class name built in a string), or what the database server itself does.
 * Text scans with comments stripped, like the other architecture guards.
 */
final class GovernanceFiledDocumentsGuardTest extends TestCase
{
    private const ADAPTERS = [
        'app/Contexts/Governance/Infrastructure/Organisational/PostgresFiledDocuments.php',
        'app/Contexts/Governance/Infrastructure/Organisational/RoutedFiledDocuments.php',
    ];
    private const PURE = [
        'app/Contexts/Governance/Domain/Organisational/FoundingDocument.php',
        'app/Contexts/Governance/Domain/Organisational/DocumentFingerprint.php',
        'app/Contexts/Governance/Application/Organisational/FileFoundingDocument.php',
        'app/Contexts/Governance/Application/Organisational/FileFoundingDocumentHandler.php',
        'app/Contexts/Governance/Application/Organisational/Ports/FiledDocumentsRecorder.php',
        'app/Contexts/Governance/Application/Organisational/Ports/FilingResult.php',
    ];
    private const PROVIDER = 'app/Contexts/Governance/Infrastructure/Organisational/GovernanceOrganisationalServiceProvider.php';

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function code(string $relative): string
    {
        $out = '';
        foreach (token_get_all((string) file_get_contents(self::root() . '/' . $relative)) as $t) {
            $out .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        return $out;
    }

    /** @return list<string> */
    private static function imports(string $relative): array
    {
        preg_match_all('/^use\s+([^;]+);/m', self::code($relative), $m);

        return $m[1];
    }

    public function test_the_read_port_stays_read_only(): void
    {
        $methods = array_map(static fn (\ReflectionMethod $m): string => $m->getName(), (new \ReflectionClass(FiledDocuments::class))->getMethods());

        $this->assertSame(['isFiled'], $methods);
    }

    public function test_the_adapters_use_only_the_organisation_database_and_no_external_io(): void
    {
        $allowed = '/^(App\\\\Contexts\\\\Governance\\\\|App\\\\Contexts\\\\Shared\\\\|App\\\\Contexts\\\\Platform\\\\Infrastructure\\\\Published\\\\|Illuminate\\\\Database\\\\)/';
        // review GB1-4: also no inline facade, container or second-connection access (DB::, PDO, app(), resolve(), ->connection())
        $forbidden = '/\b(Http|Storage|File|Process|Cache|Log|DB)::|\bPDO\b|\b(app|resolve)\s*\(|->\s*connection\s*\(|\b(file_get_contents|file_put_contents|fopen|fsockopen|curl_\w+|stream_socket_client|exec|shell_exec|proc_open)\s*\(|Guzzle/';
        foreach (self::ADAPTERS as $adapter) {
            $this->assertFileExists(self::root() . '/' . $adapter);
            foreach (self::imports($adapter) as $import) {
                $this->assertMatchesRegularExpression($allowed, $import, "{$adapter} imports {$import}");
            }
            $this->assertDoesNotMatchRegularExpression($forbidden, self::code($adapter), "{$adapter}: external I/O");
        }
    }

    public function test_the_new_domain_and_application_files_are_framework_free(): void
    {
        foreach (self::PURE as $file) {
            $this->assertFileExists(self::root() . '/' . $file);
            foreach (self::imports($file) as $import) {
                $this->assertStringStartsNotWith('Illuminate\\', $import, "{$file} imports {$import}");
            }
            $this->assertDoesNotMatchRegularExpression('/\\\\?Illuminate\\\\|\bDB::|\bapp\(/', self::code($file), $file);
        }
    }

    public function test_each_port_is_bound_exactly_once_in_the_governance_provider(): void
    {
        $found = [];
        foreach (['app', 'config', 'routes', 'bootstrap'] as $top) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::root() . "/{$top}", \FilesystemIterator::SKIP_DOTS)) as $file) {
                $relative = substr($file->getPathname(), strlen(self::root()) + 1);
                if (!str_ends_with($relative, '.php') || str_starts_with($relative, 'bootstrap/cache/')) {
                    continue;
                }
                foreach (['FiledDocuments', 'FiledDocumentsRecorder', 'RecordingAuthorityPort'] as $port) {
                    $n = preg_match_all('/\b' . $port . '::class\b/', self::code($relative));
                    if ($n > 0) {
                        $found[] = "{$port}: {$relative} ({$n})";
                    }
                }
            }
        }
        sort($found);

        $this->assertSame([
            'FiledDocuments: ' . self::PROVIDER . ' (1)',
            'FiledDocumentsRecorder: ' . self::PROVIDER . ' (1)',
            'RecordingAuthorityPort: ' . self::PROVIDER . ' (1)',
        ], $found);
    }
}
