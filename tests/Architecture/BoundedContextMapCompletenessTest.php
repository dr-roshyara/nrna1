<?php

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * PBDIGIT-434 — the product context map stays complete (architecture fitness function).
 *
 * The product context map `docs/knowledge/schema/bounded-contexts.yaml` is PublicDigit's
 * controlled vocabulary of bounded contexts (PKS; R-101). knowledge-lint validates documents
 * against it, and the EKS briefing resolves task paths through it.
 *
 * Invariant:
 *  - every folder directly under `app/Contexts/` is some entry's `code_path`, or is listed in
 *    PENDING with the open decision that keeps it unmapped;
 *  - a PENDING folder still exists and is not mapped (no stale exception);
 *  - every non-null `code_path` is an existing directory.
 *
 * This test DETECTS drift; it decides nothing. PENDING grants no status: it names the open
 * decision only. When that decision is taken and the folder is mapped, this test fails until
 * the PENDING entry is removed.
 *
 * Plan: docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md (D-2, T-1 … T-5).
 * No database, no Laravel boot: plain YAML and directory reads.
 */
final class BoundedContextMapCompletenessTest extends TestCase
{
    private const SCHEMA = 'docs/knowledge/schema/bounded-contexts.yaml';

    /** Unmapped on purpose, each with its open decision. Grants no status. */
    private const PENDING = [
        'Election' => 'ARB question, EKS-102 proposal §3.7 '
            . '(docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md); not yet answered',
    ];

    /** @var list<string> */
    private array $fixtures = [];

    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    /**
     * The invariant, over any repository root (so planted faults never touch the real tree).
     *
     * @param  array<string, string>  $pending
     * @return list<string>
     */
    public static function problems(string $root, string $schemaFile, array $pending): array
    {
        $schema = Yaml::parseFile($root . '/' . $schemaFile);
        $contexts = is_array($schema['contexts'] ?? null) ? $schema['contexts'] : [];

        $mapped = [];
        $problems = [];
        foreach ($contexts as $key => $spec) {
            $path = is_array($spec) ? ($spec['code_path'] ?? null) : null;
            if ($path === null) {
                continue;
            }
            $path = rtrim((string) $path, '/');
            $mapped[$path] = (string) $key;
            if (! is_dir($root . '/' . $path)) {
                $problems[] = "code_path of '{$key}' does not exist: {$path}";
            }
        }

        $folders = [];
        foreach (glob($root . '/app/Contexts/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $folders[] = basename($dir);
        }
        sort($folders);

        foreach ($folders as $folder) {
            if (! isset($mapped["app/Contexts/{$folder}"]) && ! array_key_exists($folder, $pending)) {
                $problems[] = "unmapped: app/Contexts/{$folder} (map it, or list it as PENDING with its open decision)";
            }
        }

        foreach ($pending as $folder => $decision) {
            if (trim((string) $decision) === '') {
                $problems[] = "PENDING app/Contexts/{$folder} names no open decision";
            }
            if (! in_array($folder, $folders, true)) {
                $problems[] = "stale PENDING: app/Contexts/{$folder} no longer exists";
            } elseif (isset($mapped["app/Contexts/{$folder}"])) {
                $problems[] = "stale PENDING: app/Contexts/{$folder} is now mapped as '{$mapped["app/Contexts/{$folder}"]}'";
            }
        }

        return $problems;
    }

    // --- the real product -----------------------------------------------------------------

    public function test_every_context_folder_is_mapped_or_pending_with_its_open_decision(): void
    {
        $this->assertSame([], self::problems($this->root(), self::SCHEMA, self::PENDING));
    }

    // --- the check itself, on planted faults in temporary fixtures (never the real tree) ---

    public function test_a_new_unmapped_context_folder_is_reported(): void
    {
        $root = $this->fixture(['Alpha', 'Xyz'], ['alpha' => 'app/Contexts/Alpha']);
        $this->assertSame(
            ['unmapped: app/Contexts/Xyz (map it, or list it as PENDING with its open decision)'],
            self::problems($root, 'schema.yaml', []),
        );
    }

    public function test_a_pending_folder_that_is_now_mapped_is_a_stale_exception(): void
    {
        $root = $this->fixture(['Alpha'], ['alpha' => 'app/Contexts/Alpha']);
        $this->assertSame(
            ["stale PENDING: app/Contexts/Alpha is now mapped as 'alpha'"],
            self::problems($root, 'schema.yaml', ['Alpha' => 'some open decision']),
        );
    }

    public function test_a_pending_folder_that_no_longer_exists_is_a_stale_exception(): void
    {
        $root = $this->fixture(['Alpha'], ['alpha' => 'app/Contexts/Alpha']);
        $this->assertSame(
            ['stale PENDING: app/Contexts/Gone no longer exists'],
            self::problems($root, 'schema.yaml', ['Gone' => 'some open decision']),
        );
    }

    public function test_a_pending_entry_without_its_open_decision_is_reported(): void
    {
        $root = $this->fixture(['Alpha', 'Beta'], ['alpha' => 'app/Contexts/Alpha']);
        $this->assertSame(
            ['PENDING app/Contexts/Beta names no open decision'],
            self::problems($root, 'schema.yaml', ['Beta' => ' ']),
        );
    }

    public function test_a_code_path_to_a_missing_directory_is_reported(): void
    {
        $root = $this->fixture(['Alpha'], ['alpha' => 'app/Contexts/Alpha', 'ghost' => 'app/Contexts/Ghost']);
        $this->assertSame(
            ["code_path of 'ghost' does not exist: app/Contexts/Ghost"],
            self::problems($root, 'schema.yaml', []),
        );
    }

    public function test_a_null_code_path_and_a_path_outside_app_contexts_are_accepted(): void
    {
        $root = $this->fixture(['Alpha'], ['global' => null, 'alpha' => 'app/Contexts/Alpha/', 'legacy' => 'app/Domain/Legacy']);
        mkdir($root . '/app/Domain/Legacy', 0777, true);
        $this->assertSame([], self::problems($root, 'schema.yaml', []));
    }

    // --- fixtures ----------------------------------------------------------------------------

    /**
     * @param  list<string>  $folders
     * @param  array<string, string|null>  $codePaths
     */
    private function fixture(array $folders, array $codePaths): string
    {
        $root = sys_get_temp_dir() . '/pbdigit434-' . bin2hex(random_bytes(6));
        mkdir($root . '/app/Contexts', 0777, true);
        foreach ($folders as $folder) {
            mkdir($root . '/app/Contexts/' . $folder);
        }
        $contexts = [];
        foreach ($codePaths as $key => $path) {
            $contexts[$key] = ['code_path' => $path, 'description' => 'fixture'];
        }
        file_put_contents($root . '/schema.yaml', Yaml::dump(['version' => 1, 'contexts' => $contexts], 4));
        $this->fixtures[] = $root;

        return $root;
    }

    protected function tearDown(): void
    {
        foreach ($this->fixtures as $root) {
            $this->removeTree($root);
        }
        $this->fixtures = [];
        parent::tearDown();
    }

    private function removeTree(string $dir): void
    {
        if (! str_starts_with($dir, sys_get_temp_dir() . '/pbdigit434-')) {
            return; // only ever this test's own fixtures
        }
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($dir);
    }
}
