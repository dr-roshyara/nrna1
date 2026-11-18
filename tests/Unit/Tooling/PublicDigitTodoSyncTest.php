<?php

declare(strict_types=1);

namespace Tests\Unit\Tooling;

use PHPUnit\Framework\TestCase;

/**
 * The PublicDigit TODO list (Principal, 2026-11-18: "make a list and create a script which update the list
 * automatically for publicdigit. This should be done only when we are working in publicdigit").
 *
 * `.claude/scripts/publicdigit-todo-sync.php` GENERATES `docs/publicdigit/TODO.md` from the two sources of truth: the
 * implementation register (`docs/publicdigit/implementation-roadmap.md`) and the backlog stories
 * (`docs/publicdigit/backlog/PBDIGIT-*.md`). It decides nothing: the list changes only when a source changes.
 * It runs only when PublicDigit work happened (a change today under a PublicDigit path), or with `--force`.
 *
 * Hermetic: every test builds its own temporary git repository; the real repository is never touched.
 */
final class PublicDigitTodoSyncTest extends TestCase
{
    private const SCRIPT = '.claude/scripts/publicdigit-todo-sync.php';
    private const TODO = 'docs/publicdigit/TODO.md';

    private string $repoRoot;
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repoRoot = \dirname(__DIR__, 3);
        $this->dir = sys_get_temp_dir() . '/pd-todo-' . bin2hex(random_bytes(6));
        mkdir($this->dir . '/docs/publicdigit/backlog', 0777, true);
        mkdir($this->dir . '/docs/knowledgeos', 0777, true);
        $this->git('init -q -b main');
        $this->git('config user.email test@example.invalid');
        $this->git('config user.name Test');
        file_put_contents($this->dir . '/docs/publicdigit/implementation-roadmap.md', implode("\n", [
            '# Register',
            '',
            '| Status | Meaning |',
            '|---|---|',
            '| `NEEDS_BUSINESS_DECISION` | a Principal decision is missing |',
            '',
            '| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |',
            '|---|---|---|---|---|---|---|---|---|---|',
            '| GOV-02 | S3-1b application: commands | Governance | GOV-01 | D-297 | PBDIGIT-389 | `TESTED_AWAITING_REVIEW` (done) | yes | review | guides |',
            '| GOV-03 | S3-1c persistence<br>DecisionLog | Governance | GOV-02 | D-278 | — | `READY_FOR_AUTHORISATION` | **no** | — | — |',
            '| MEM-09 | Application journey | Membership | GOV-04 | — | — | `NEEDS_BUSINESS_DECISION` (A-1, B-1) | no | — | — |',
            '| ORG-04 | Organisation S4 units | Organisation | GOV-05 | D-267 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |',
            '| FOR-01 | Forum tactical model | Forum | ORG-07 | D-158 | — | `NEEDS_TACTICAL_DESIGN` | no | — | — |',
            '| GOV-01 | S3-1a domain | Governance | — | D-295 | PBDIGIT-389 | `ACCEPTED` (D-295) | yes | — | — |',
            '| MEM-02 | S2-x lifecycle | Membership | — | D-287 | PBDIGIT-354 | `IN_PROGRESS` | yes | — | — |',
            '| OLD-01 | a dropped idea | Platform | — | — | — | `CANCELLED_OR_SUPERSEDED` | — | — | — |',
            '',
        ]));
        $this->story(389, 'Governance S3-1: organs and offices', '**Status:** IN PROGRESS (created 2026-11-18). S3-1a accepted');
        $this->story(354, 'Membership S2 lifecycle', '| **Status** | **`DONE`** |');
        $this->story(380, 'Voted filter blocks pre-push', '**Status:** OPEN');
        file_put_contents($this->dir . '/docs/knowledgeos/notes.md', "kos\n");
        $this->git('add -A');
        $this->git('commit -q -m "first" --date="2000-01-01T00:00:00"');
        // the setup commit must not count as today's work: back-date its committer date too
        $this->git('commit -q --amend --no-edit --date="2000-01-01T00:00:00"', 'GIT_COMMITTER_DATE="2000-01-01T00:00:00"');
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->dir));
        parent::tearDown();
    }

    public function test_without_publicdigit_work_it_writes_nothing(): void
    {
        file_put_contents($this->dir . '/docs/knowledgeos/notes.md', "kos changed\n");

        [$code, $out] = $this->sync();

        $this->assertSame(0, $code);
        $this->assertFileDoesNotExist($this->dir . '/' . self::TODO);
        $this->assertStringContainsString('no PublicDigit work', $out);
    }

    public function test_an_uncommitted_change_under_app_is_publicdigit_work(): void
    {
        mkdir($this->dir . '/app', 0777, true);
        file_put_contents($this->dir . '/app/Thing.php', "<?php\n");

        $this->sync();

        $this->assertFileExists($this->dir . '/' . self::TODO);
    }

    public function test_a_commit_today_under_docs_publicdigit_is_publicdigit_work(): void
    {
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-380-x.md', "# PBDIGIT-380 — Voted filter blocks pre-push\n\n**Status:** OPEN (edited)\n");
        $this->git('commit -q -am "today"');

        $this->sync();

        $this->assertFileExists($this->dir . '/' . self::TODO);
    }

    public function test_its_own_list_and_the_generated_status_file_do_not_count_as_work(): void
    {
        $this->sync(force: true);
        file_put_contents($this->dir . '/docs/publicdigit/DEVELOPMENT-STATUS.md', "regenerated\n");
        file_put_contents($this->dir . '/' . self::TODO, "edited by hand\n");

        $this->sync();

        $this->assertSame("edited by hand\n", file_get_contents($this->dir . '/' . self::TODO));
    }

    /**
     * D-303 (2): KnowledgeOS and engineering work under the broad roots is NOT PublicDigit work. Verified on the
     * repository on 2026-11-18: developer_guide/knowledgeos/, developer_guide/engineering_observations/, and the tests
     * of the engineering tooling (they load scripts/observations/ or EngineeringKnowledge\, e.g. tests/Unit/Cohesion/).
     */
    public function test_knowledgeos_and_engineering_work_under_the_broad_roots_is_not_publicdigit_work(): void
    {
        foreach ([
            'developer_guide/knowledgeos/04_session_bootstrap.md' => "# guide\n",
            'developer_guide/engineering_observations/02_test_presence_collector.md' => "# guide\n",
            // re-checked 2026-11-18 (second pass): the cohesion capability (EngineeringKnowledge) and the AI engineering process
            'developer_guide/cohesion/01_track1_php_adapter.md' => "# guide\n",
            'developer_guide/ai_platform/01_registry_first_workflow.md' => "# guide\n",
            // D-307: the repository's CI merge gate is shared infrastructure
            'developer_guide/merge_gate/02_ci_workflows.md' => "# guide\n",
            'tests/Unit/Cohesion/CohesionPipelineTest.php' => "<?php\nuse EngineeringKnowledge\\Cohesion\\Pipeline;\n",
            'tests/Unit/Lcom4CollectorTest.php' => "<?php\nrequire_once dirname(__DIR__, 2) . '/scripts/observations/Lcom4Collector.php';\n",
        ] as $path => $content) {
            @mkdir(\dirname($this->dir . '/' . $path), 0777, true);
            file_put_contents($this->dir . '/' . $path, $content);
        }

        [$code, $out] = $this->sync();

        $this->assertSame(0, $code);
        $this->assertFileDoesNotExist($this->dir . '/' . self::TODO);
        $this->assertStringContainsString('no PublicDigit work', $out);
    }

    public function test_a_product_test_and_a_product_guide_are_publicdigit_work(): void
    {
        foreach (['tests/Unit/Contexts/Governance/OrganTest.php' => "<?php\nuse App\\Contexts\\Governance\\Organ;\n", 'developer_guide/governance/07_fix.md' => "# guide\n"] as $path => $content) {
            mkdir(\dirname($this->dir . '/' . $path), 0777, true);
            file_put_contents($this->dir . '/' . $path, $content);
            $this->sync();
            $this->assertFileExists($this->dir . '/' . self::TODO, $path);
            unlink($this->dir . '/' . self::TODO);
            unlink($this->dir . '/' . $path);
        }
    }

    /** D-303 (1): a failing generation is reported visibly by the hook wrapper (non-blocking), never swallowed. */
    public function test_the_hook_wrapper_reports_a_failure_visibly(): void
    {
        mkdir($this->dir . '/app', 0777, true);
        file_put_contents($this->dir . '/app/Thing.php', "<?php\n");
        unlink($this->dir . '/docs/publicdigit/implementation-roadmap.md');

        [$code, $stdout, $stderr] = $this->wrapper();

        $this->assertSame(1, $code, 'a non-blocking hook error');
        $this->assertStringContainsString('publicdigit-todo-sync FAILED (exit 2)', $stderr);
        $this->assertStringContainsString('docs/publicdigit/TODO.md may be stale', $stderr);
        $this->assertStringContainsString('not found', $stdout . $stderr, 'the script\'s own reason is not hidden');
    }

    public function test_the_hook_wrapper_is_silent_on_success(): void
    {
        mkdir($this->dir . '/app', 0777, true);
        file_put_contents($this->dir . '/app/Thing.php', "<?php\n");

        [$code, , $stderr] = $this->wrapper();

        $this->assertSame([0, ''], [$code, $stderr]);
        $this->assertFileExists($this->dir . '/' . self::TODO);
    }

    public function test_force_runs_without_publicdigit_work(): void
    {
        [$code] = $this->sync(force: true);

        $this->assertSame(0, $code);
        $this->assertFileExists($this->dir . '/' . self::TODO);
    }

    public function test_rows_are_grouped_by_who_must_act_and_finished_rows_are_only_counted(): void
    {
        $this->sync(force: true);
        $todo = (string) file_get_contents($this->dir . '/' . self::TODO);

        $waiting = $this->section($todo, '## 1.');
        $this->assertStringContainsString('GOV-02', $waiting);
        $this->assertStringContainsString('GOV-03', $waiting);
        $this->assertStringContainsString('MEM-09', $waiting);
        $this->assertStringContainsString('`TESTED_AWAITING_REVIEW`', $waiting);
        $this->assertStringContainsString('MEM-02', $this->section($todo, '## 2.'));
        $blocked = $this->section($todo, '## 3.');
        $this->assertStringContainsString('ORG-04', $blocked);
        $this->assertStringContainsString('FOR-01', $blocked);
        $this->assertDoesNotMatchRegularExpression('/^\| GOV-01 \|/m', $todo, 'accepted rows are not to-dos (GOV-01 may still appear as a dependency)');
        $this->assertStringNotContainsString('OLD-01', $todo, 'cancelled rows are not to-dos');
        $this->assertStringNotContainsString('| `NEEDS_BUSINESS_DECISION` | a Principal', $todo, 'the vocabulary table is not a row');
        $this->assertStringContainsString('8 rows: 6 open · 2 finished', $todo);
    }

    public function test_the_capability_is_one_clean_line(): void
    {
        $this->sync(force: true);

        $this->assertStringContainsString('| GOV-03 | S3-1c persistence DecisionLog |', (string) file_get_contents($this->dir . '/' . self::TODO));
    }

    public function test_open_backlog_stories_are_listed_with_title_and_status_and_done_ones_are_not(): void
    {
        $this->sync(force: true);
        $stories = $this->section((string) file_get_contents($this->dir . '/' . self::TODO), '## 4.');

        $this->assertStringContainsString('| PBDIGIT-389 | Governance S3-1: organs and offices | IN PROGRESS (created 2026-11-18) |', $stories);
        $this->assertStringContainsString('| PBDIGIT-380 | Voted filter blocks pre-push | OPEN |', $stories);
        $this->assertStringNotContainsString('PBDIGIT-354', $stories);
    }

    public function test_the_list_only_changes_when_a_source_changes(): void
    {
        $this->sync(force: true);
        $first = file_get_contents($this->dir . '/' . self::TODO);
        $this->sync(force: true);

        $this->assertSame($first, file_get_contents($this->dir . '/' . self::TODO));
        $this->assertSame(0, $this->sync(force: true, check: true)[0]);
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-380-x.md', "# PBDIGIT-380 — Voted filter blocks pre-push\n\n**Status:** DONE\n");
        $this->assertSame(1, $this->sync(force: true, check: true)[0], '--check reports a stale list and writes nothing');
        $this->assertSame($first, file_get_contents($this->dir . '/' . self::TODO));
    }

    public function test_the_list_says_it_is_generated_and_names_its_sources(): void
    {
        $this->sync(force: true);
        $todo = (string) file_get_contents($this->dir . '/' . self::TODO);

        $this->assertStringContainsString('do not edit by hand', $todo);
        $this->assertStringContainsString('implementation-roadmap.md', $todo);
        $this->assertStringContainsString('docs/publicdigit/backlog/', $todo);
    }

    public function test_a_missing_register_writes_nothing(): void
    {
        unlink($this->dir . '/docs/publicdigit/implementation-roadmap.md');

        $this->assertSame(2, $this->sync(force: true)[0]);
        $this->assertFileDoesNotExist($this->dir . '/' . self::TODO);
    }

    private function story(int $n, string $title, string $statusLine): void
    {
        file_put_contents($this->dir . "/docs/publicdigit/backlog/PBDIGIT-{$n}-x.md", "# PBDIGIT-{$n} — {$title}\n\n{$statusLine}\n");
    }

    private function section(string $todo, string $heading): string
    {
        $start = strpos($todo, $heading);
        $this->assertNotFalse($start, "missing section {$heading}");
        $next = strpos($todo, "\n## ", $start + 1);

        return substr($todo, $start, $next === false ? null : $next - $start);
    }

    /** @return array{int, string} */
    private function sync(bool $force = false, bool $check = false): array
    {
        $cmd = 'php ' . escapeshellarg($this->repoRoot . '/' . self::SCRIPT) . ' --root=' . escapeshellarg($this->dir)
            . ($force ? ' --force' : '') . ($check ? ' --check' : '') . ' 2>&1';
        exec($cmd, $out, $code);

        return [$code, implode("\n", $out)];
    }

    /** @return array{int, string, string} exit code, stdout, stderr of the Stop-hook wrapper, pointed at the temporary repository */
    private function wrapper(): array
    {
        $process = proc_open(['bash', $this->repoRoot . '/.claude/scripts/publicdigit-todo-sync.sh'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes,
            null, ['PUBLICDIGIT_TODO_ROOT' => $this->dir, 'PATH' => (string) getenv('PATH')]);
        $stdout = (string) stream_get_contents($pipes[1]);
        $stderr = (string) stream_get_contents($pipes[2]);

        return [proc_close($process), $stdout, $stderr];
    }

    private function git(string $args, string $env = ''): string
    {
        return (string) shell_exec(($env !== '' ? $env . ' ' : '') . 'git -C ' . escapeshellarg($this->dir) . ' ' . $args . ' 2>&1');
    }
}
