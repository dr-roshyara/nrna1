<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-5 (PBDIGIT-433; parent plan §10, which names this file; plan Rev 2.3 §G "Architecture": "no S-5 caller outside
 * Organisation"; review finding F41-6, D-474; D-455: in-process, test-proven, no production entry point):
 * no file in `app/`, `routes/` or `config/` OUTSIDE `app/Contexts/Organisation` names an S-5 import type — anything in
 * Organisation's `Domain\Import`, `Application\Import` or `Infrastructure\Import` namespaces.
 *
 * Scope, deliberately narrow: this is the CONTEXT boundary only. Callers inside Organisation (the provider's bindings,
 * S-5's own classes) are not this test's concern. A deliberate, authorised entry point (S-5 has none: no route, command,
 * job or controller) is added here by name when it is decided.
 *
 * Verifies: fully-qualified and `use` names, including group `use` (`use App\Contexts\Organisation\{Application\Import\X}`,
 * `use App\Contexts\Organisation\Application\{Import\X}`), comments stripped. Does NOT verify: names built in strings,
 * reflection, or container resolution by string id; test code (tests/ may use S-5 freely).
 */
final class OrganisationImportCallerTest extends TestCase
{
    /** an S-5 import namespace, written in full or reached through a group `use` */
    private const IMPORT_NAME = '/Contexts\\\\Organisation\\\\(?:(?:Domain|Application|Infrastructure)\\\\Import\b'
        . '|\{[^}]*\b(?:Domain|Application|Infrastructure)\\\\Import\b)'
        . '|Contexts\\\\Organisation\\\\(?:Domain|Application|Infrastructure)\\\\\{[^}]*\bImport\\\\/';

    /** @return list<array{string, bool}> sample code → must the pattern flag it? (the pattern's own self-test) */
    public static function samples(): array
    {
        return [
            ['use App\Contexts\Organisation\Application\Import\SubmitRegisterPackageHandler;', true],
            ['use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;', true],
            ['use App\Contexts\Organisation\Domain\Import\RegisterPackage;', true],
            ['use App\Contexts\Organisation\Infrastructure\Import\RoutedImportStore;', true],
            ['$h = app(\App\Contexts\Organisation\Application\Import\ImportRunLifecycle::class);', true],
            ['use App\Contexts\Organisation\{Application\Import\SubmitRegisterPackage, Domain\Calendar\CalendarDate};', true],
            ['use App\Contexts\Organisation\Application\{Import\SubmitRegisterPackage, Calendar\EstablishTimeZone};', true],
            ['use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;', false],
            ['use App\Contexts\Organisation\Application\People\RecordPersonHandler;', false],
            ['use App\Contexts\Organisation\Infrastructure\OrganisationServiceProvider;', false],
            ['use App\Contexts\Membership\Application\Import\Something;', false],
            ['use App\Contexts\Organisation\Application\Importer\X;', false],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('samples')]
    public function test_the_pattern_flags_what_it_must_and_nothing_else(string $code, bool $flagged): void
    {
        $this->assertSame($flagged, preg_match(self::IMPORT_NAME, $code) === 1, $code);
    }

    public function test_nothing_outside_organisation_names_an_s5_import_type(): void
    {
        $root = dirname(__DIR__, 2);
        $callers = [];
        foreach (['app', 'routes', 'config'] as $top) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$top", \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                $path = substr($file->getPathname(), strlen($root) + 1);
                if (str_starts_with($path, 'app/Contexts/Organisation/')) {
                    continue;
                }
                $code = '';
                foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                    $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
                }
                if (preg_match(self::IMPORT_NAME, $code) === 1) {
                    $callers[] = $path;
                }
            }
        }
        $this->assertSame([], $callers, 'an S-5 import type is named outside Organisation (D-455: no entry point; plan §G)');
    }

    /**
     * S-5 Step 5, slice 5.3 (D-500; plan Rev 1.4.1 §H, D-489 S5G-6; closes R52-1): the recorder port has ONE consumer,
     * the executor, which sends only intents frozen with the pre-check's `today` (S5G-2 (c)). Besides it, only the port
     * itself, its adapter and the provider binding may name `AttestedMembershipRecorder` anywhere in `app/`.
     */
    public function test_the_recorder_port_has_one_consumer_the_executor(): void
    {
        $root = dirname(__DIR__, 2);
        $allowed = [
            'app/Contexts/Organisation/Application/Import/Ports/AttestedMembershipRecorder.php',
            'app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php',
            'app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php',
            'app/Contexts/Organisation/Application/Import/ImportRowExecutor.php',
        ];
        $users = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            if (preg_match('/\bAttestedMembershipRecorder\b/', $code) === 1) {
                $users[] = substr($file->getPathname(), strlen($root) + 1);
            }
        }
        sort($users);
        $expected = $allowed;
        sort($expected);

        $this->assertSame($expected, $users, 'S5G-6: the executor is the recorder port\'s only consumer');
    }

    /** S-5 Steps 6–8 plan Rev 2.1 §C.1 item 1 (G-INT; D-513, D-514; parent §6.6; D-455): the names no Organisation entry point may use. */
    private const ENTRY_NAMES = '/\b(SubmitRegisterPackage|SubmitRegisterPackageHandler|ExecuteAttestedImport|ExecuteAttestedImportHandler|ImportRunLifecycle|ImportReport|PackageImportReport)\b/';

    /** @return list<array{string, bool}> */
    public static function entrySamples(): array
    {
        return [
            ['$h = app(ExecuteAttestedImportHandler::class);', true],
            ['new SubmitRegisterPackage($o, $p);', true],
            ['use App\Contexts\Organisation\Application\Import\ImportReport;', true],
            ['fn (PackageImportReport $r) => $r;', true],
            ['$l = app(ImportRunLifecycle::class);', true],
            ['new ImportReportRow();', false],
            ['ExecuteAttestedImportPostgresTest', false],
            ['SubmitRegisterPackageReceipt', false],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('entrySamples')]
    public function test_the_entry_name_pattern_flags_what_it_must_and_nothing_else(string $code, bool $flagged): void
    {
        $this->assertSame($flagged, preg_match(self::ENTRY_NAMES, $code) === 1, $code);
    }

    /**
     * G-INT: inside Organisation, no production file outside `Application/Import` names the import commands, their
     * handlers, the run lifecycle or the report. No exemption, not even the provider: it is where an entry point (a
     * route, command or job) would be registered. The `routes/` and `config/` side is the test above. Does NOT verify
     * names built in strings, reflection or container resolution by string id.
     */
    public function test_no_organisation_file_outside_the_import_application_names_an_import_entry(): void
    {
        $root = dirname(__DIR__, 2);
        $offenders = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation", \FilesystemIterator::SKIP_DOTS)) as $file) {
            $path = substr($file->getPathname(), strlen($root) + 1);
            if ($file->getExtension() !== 'php' || str_starts_with($path, 'app/Contexts/Organisation/Application/Import/')) {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            if (preg_match(self::ENTRY_NAMES, $code) === 1) {
                $offenders[] = $path;
            }
        }

        $this->assertSame([], $offenders, 'D-455: S-5 has no production entry point inside Organisation either');
    }
}
