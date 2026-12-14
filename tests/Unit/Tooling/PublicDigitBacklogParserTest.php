<?php

declare(strict_types=1);

namespace Tests\Unit\Tooling;

use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-455 slice 455-1 (plan Rev 4.8 §13; D-650, D-651): the backlog parser and its diagnoses (AC-1), and the
 * status-sync Stop-hook wrapper made visible (AC-9, wrapper part).
 *
 * AC-1: every story is classified, whether in the canonical format or a legacy variant found in the repository
 * (a bulleted `- **Status:**`, lower-case words, a status in a table cell); an unreadable story produces a NAMED
 * diagnostic, never a silent drop. Two files with one id are reported (§9: `[duplicate-id]`, `[unreadable-status]`).
 * AC-9 (wrapper): `.claude/scripts/development-status-sync.sh` never swallows a failure (D-303 (1)); it reports it on
 * stderr and exits 1, a non-blocking hook error; it never uses exit 2 (§12).
 *
 * Hermetic: every test builds its own temporary repository; the real repository is never touched.
 */
final class PublicDigitBacklogParserTest extends TestCase
{
    private const LIB = '.claude/scripts/lib/publicdigit-backlog.php';
    private const WRAPPER = '.claude/scripts/development-status-sync.sh';
    private const SCRIPT = '.claude/scripts/development-status-sync.php';
    private const BACKLOG = 'docs/publicdigit/backlog';
    private const STATUS_FILE = 'docs/publicdigit/DEVELOPMENT-STATUS.md';

    /** §12: the one warning format. */
    private const WARNING = '/^PBDIGIT-455 WARNING \[[a-z-]+\] [^:]+: .+ — .+$/u';

    private string $repoRoot;
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repoRoot = \dirname(__DIR__, 3);
        require_once $this->repoRoot . '/' . self::LIB;
        $this->dir = sys_get_temp_dir() . '/pd-backlog-' . bin2hex(random_bytes(6));
        mkdir($this->dir . '/' . self::BACKLOG, 0777, true);
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->dir));
        parent::tearDown();
    }

    // ---------------------------------------------------------------- AC-1: parsing the legacy variants

    public function test_the_canonical_status_line_is_classified(): void
    {
        $this->story('PBDIGIT-1-a', "# PBDIGIT-1 — a\n\n**Status:** IN PROGRESS (build, slice 1) · D-9\n");

        $this->assertSame('open', $this->classOf('PBDIGIT-1'));
    }

    public function test_a_bulleted_status_line_is_classified(): void
    {
        $this->story('PBDIGIT-2-a', "# PBDIGIT-2 — a\n\n- **Status:** DONE · accepted (D-9)\n");
        $this->story('PBDIGIT-3-a', "# PBDIGIT-3 — a\n\n* **Status:** PROPOSED\n");

        $this->assertSame('done', $this->classOf('PBDIGIT-2'));
        $this->assertSame('open', $this->classOf('PBDIGIT-3'));
    }

    public function test_lower_case_words_are_classified(): void
    {
        $this->story('PBDIGIT-4-a', "# PBDIGIT-4 — a\n\n**Status:** done · accepted\n");
        $this->story('PBDIGIT-5-a', "# PBDIGIT-5 — a\n\n- **status**: in progress\n");

        $this->assertSame('done', $this->classOf('PBDIGIT-4'));
        $this->assertSame('open', $this->classOf('PBDIGIT-5'));
    }

    public function test_a_status_in_a_table_cell_is_classified_with_or_without_bold(): void
    {
        $this->story('PBDIGIT-6-a', "# PBDIGIT-6 — a\n\n| Field | Value |\n|---|---|\n| **Status** | PROPOSED |\n");
        $this->story('PBDIGIT-7-a', "# PBDIGIT-7 — a\n\n| Field | Value |\n|---|---|\n| Status | DONE |\n");

        $this->assertSame('open', $this->classOf('PBDIGIT-6'));
        $this->assertSame('done', $this->classOf('PBDIGIT-7'));
    }

    public function test_the_first_status_line_wins_and_a_column_named_status_is_not_a_status_line(): void
    {
        $this->story('PBDIGIT-8-a', "# PBDIGIT-8 — a\n\n**Status:** DONE · closed\n\n- **Status:** PLAN APPROVED (older)\n\n| Claim | Status |\n|---|---|\n| x | OPEN |\n");
        $this->story('PBDIGIT-9-a', "# PBDIGIT-9 — a status report\n\n| Claim | Status |\n|---|---|\n| x | OPEN |\n");

        $this->assertSame('done', $this->classOf('PBDIGIT-8'));
        $this->assertSame('', $this->item('PBDIGIT-9')['status'], 'a table column headed "Status" is not the status field');
    }

    // ---------------------------------------------------------------- AC-1: never a silent drop; named diagnostics

    public function test_every_story_file_is_an_item_even_when_unreadable(): void
    {
        $this->story('PBDIGIT-10-a', "# PBDIGIT-10 — a\n\n**Status:** OPEN\n");
        $this->story('PBDIGIT-11-a', "# PBDIGIT-11 — a\n\nNo status here.\n");

        $ids = array_column(publicdigit_backlog_items($this->dir), 'id');

        $this->assertSame(['PBDIGIT-10', 'PBDIGIT-11'], $ids);
    }

    public function test_a_story_without_a_status_line_has_a_named_diagnostic(): void
    {
        $this->story('PBDIGIT-12-no-status', "# PBDIGIT-12 — a\n\nNo status here.\n");

        $diagnostics = $this->diagnostics();

        $this->assertCount(1, $diagnostics);
        $this->assertStringStartsWith('PBDIGIT-455 WARNING [unreadable-status] PBDIGIT-12', $diagnostics[0]);
        $this->assertStringContainsString('PBDIGIT-12-no-status.md', $diagnostics[0]);
        $this->assertStringContainsString('no status line', $diagnostics[0]);
    }

    public function test_a_status_line_with_no_known_state_has_a_named_diagnostic(): void
    {
        $this->story('PBDIGIT-13-a', "# PBDIGIT-13 — a\n\n**Status:** see the plan\n");

        $diagnostics = $this->diagnostics();

        $this->assertCount(1, $diagnostics);
        $this->assertStringStartsWith('PBDIGIT-455 WARNING [unreadable-status] PBDIGIT-13', $diagnostics[0]);
        $this->assertStringContainsString('see the plan', $diagnostics[0], 'the unreadable line is quoted');
    }

    public function test_two_files_with_one_id_are_reported(): void
    {
        $this->story('PBDIGIT-14-first', "# PBDIGIT-14 — a\n\n**Status:** OPEN\n");
        $this->story('PBDIGIT-14-second', "# PBDIGIT-14 — b\n\n**Status:** DONE\n");

        $diagnostics = $this->diagnostics();

        $this->assertCount(1, $diagnostics);
        $this->assertStringStartsWith('PBDIGIT-455 WARNING [duplicate-id] PBDIGIT-14', $diagnostics[0]);
        $this->assertStringContainsString('PBDIGIT-14-first.md', $diagnostics[0]);
        $this->assertStringContainsString('PBDIGIT-14-second.md', $diagnostics[0]);
    }

    public function test_a_readable_backlog_has_no_diagnostics_and_every_diagnostic_has_the_one_format(): void
    {
        $this->story('PBDIGIT-15-a', "# PBDIGIT-15 — a\n\n**Status:** OPEN\n");
        $this->assertSame([], $this->diagnostics());

        $this->story('PBDIGIT-16-a', "# PBDIGIT-16 — a\n\nnothing\n");
        $this->story('PBDIGIT-15-b', "# PBDIGIT-15 — b\n\n**Status:** OPEN\n");
        $this->story('PBDIGIT-17-a', "# PBDIGIT-17 — a\n\n**Status:** unclear\n");
        $diagnostics = $this->diagnostics();

        $this->assertCount(3, $diagnostics);
        foreach ($diagnostics as $line) {
            $this->assertMatchesRegularExpression(self::WARNING, $line);
        }
    }

    /** Protocol Rev 2 E-10 (plan §13.3): the real classifier on the eight sample lines; DONE (design) stays pinned as done. */
    public function test_e10_the_eight_sample_lines_keep_their_classes(): void
    {
        $expected = [
            'AUTHORISED (design)' => 'open',
            'AUTHORISED (build)' => 'open',
            'IN PROGRESS (design accepted)' => 'open',
            'IN PROGRESS (build accepted, not merged)' => 'open',
            'BLOCKED (plan)' => 'open',
            'DONE · accepted' => 'done',
            'CLOSED · superseded' => 'done',
            'DONE (design)' => 'done',
        ];
        $actual = [];
        foreach (array_keys($expected) as $state) {
            $actual[$state] = publicdigit_backlog_class('**Status:** ' . $state);
        }

        $this->assertSame($expected, $actual);
    }

    // ---------------------------------------------------------------- AC-9: the status-sync wrapper, visible failures

    public function test_the_wrapper_reports_a_failure_visibly_and_exits_1(): void
    {
        $this->installStatusSync();
        unlink($this->dir . '/' . self::STATUS_FILE);

        [$code, $stdout, $stderr] = $this->wrapper();

        $this->assertSame(1, $code, 'a non-blocking hook error, never exit 2 (§12)');
        $this->assertStringContainsString('PBDIGIT-455 WARNING [status-sync-failed]', $stderr);
        $this->assertStringContainsString('exit 2', $stderr);
        $this->assertStringContainsString('not found', $stdout . $stderr, 'the script\'s own reason is not hidden');
    }

    public function test_the_wrapper_shows_a_crash_instead_of_swallowing_it(): void
    {
        $this->installStatusSync();
        file_put_contents($this->dir . '/' . self::SCRIPT, "<?php\nthrow new RuntimeException('planted crash for the test');\n");

        [$code, , $stderr] = $this->wrapper();

        $this->assertSame(1, $code);
        $this->assertStringContainsString('planted crash for the test', $stderr, 'the crash reason is visible');
        $this->assertStringContainsString('PBDIGIT-455 WARNING [status-sync-failed]', $stderr);
    }

    public function test_the_wrapper_succeeds_quietly_and_passes_the_reminder_through(): void
    {
        $this->installStatusSync();

        [$code, $stdout, $stderr] = $this->wrapper();

        $this->assertSame([0, ''], [$code, $stderr]);
        $this->assertStringContainsString('<!-- AUTO-STATUS:BEGIN -->', (string) file_get_contents($this->dir . '/' . self::STATUS_FILE));
        $this->assertStringContainsString('has no entry for', $stdout, 'the script\'s own reminder (stdout) is not captured away');
    }

    // ---------------------------------------------------------------- helpers

    private function story(string $name, string $content): void
    {
        file_put_contents($this->dir . '/' . self::BACKLOG . '/' . $name . '.md', $content);
    }

    /** @return array{id: string, title: string, status: string, class: string} */
    private function item(string $id): array
    {
        foreach (publicdigit_backlog_items($this->dir) as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }
        $this->fail("no item {$id}");
    }

    private function classOf(string $id): string
    {
        return $this->item($id)['class'];
    }

    /** @return list<string> */
    private function diagnostics(): array
    {
        return publicdigit_backlog_diagnostics(publicdigit_backlog_items($this->dir));
    }

    /** A fixture repository with copies of the real wrapper, script and library, a commit today and no change-log entry. */
    private function installStatusSync(): void
    {
        foreach ([self::WRAPPER, self::SCRIPT, self::LIB] as $file) {
            @mkdir(\dirname($this->dir . '/' . $file), 0777, true);
            copy($this->repoRoot . '/' . $file, $this->dir . '/' . $file);
        }
        @mkdir($this->dir . '/docs/publicdigit/reviews', 0777, true);
        file_put_contents($this->dir . '/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md', "| D-7 | a | b |\n\n**Next free: D-8.**\n");
        file_put_contents($this->dir . '/' . self::STATUS_FILE, "# Status\n\n<!-- AUTO-STATUS:BEGIN -->\nold\n<!-- AUTO-STATUS:END -->\n\n## 5. Change log\n\n- **2026-01-01:** old entry\n");
        $this->story('PBDIGIT-1-a', "# PBDIGIT-1 — a\n\n**Status:** OPEN\n");
        $this->git('init -q -b main');
        $this->git('config user.email test@example.invalid');
        $this->git('config user.name Test');
        $this->git('add -A');
        $this->git('commit -q -m first');
    }

    /** @return array{0: int, 1: string, 2: string} */
    private function wrapper(): array
    {
        $process = proc_open(['bash', $this->dir . '/' . self::WRAPPER], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes,
            $this->dir, ['PATH' => (string) getenv('PATH'), 'HOME' => $this->dir]);
        $stdout = (string) stream_get_contents($pipes[1]);
        $stderr = (string) stream_get_contents($pipes[2]);

        return [proc_close($process), $stdout, $stderr];
    }

    private function git(string $args): string
    {
        return (string) shell_exec('git -C ' . escapeshellarg($this->dir) . ' ' . $args . ' 2>&1');
    }
}
