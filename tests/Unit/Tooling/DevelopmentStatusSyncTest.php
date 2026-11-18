<?php

declare(strict_types=1);

namespace Tests\Unit\Tooling;

use PHPUnit\Framework\TestCase;

/**
 * The automatic part of docs/publicdigit/DEVELOPMENT-STATUS.md (Principal, 2026-11-18: "DEVELOPMENT-STATUS.md should
 * be updated automatically").
 *
 * `.claude/scripts/development-status-sync.php` regenerates ONLY the block between the AUTO-STATUS markers, from
 * repository facts: branch, HEAD, commits ahead, the count of uncommitted changes, the next free decision number and
 * backlog counts. Judgement (status, decisions, recommendations) stays in the manual sections; the script only reminds
 * when they were not updated on a day with commits.
 *
 * Hermetic: every test builds its own temporary git repository; the real repository is never touched.
 */
final class DevelopmentStatusSyncTest extends TestCase
{
    private const SCRIPT = '.claude/scripts/development-status-sync.php';
    private const BEGIN = '<!-- AUTO-STATUS:BEGIN -->';
    private const END = '<!-- AUTO-STATUS:END -->';

    private string $repoRoot;
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repoRoot = \dirname(__DIR__, 3);
        $this->dir = sys_get_temp_dir() . '/dev-status-' . bin2hex(random_bytes(6));
        mkdir($this->dir . '/docs/publicdigit/backlog', 0777, true);
        mkdir($this->dir . '/docs/publicdigit/reviews', 0777, true);
        $this->git('init -q -b main');
        $this->git('config user.email test@example.invalid');
        $this->git('config user.name Test');
        file_put_contents($this->dir . '/docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md',
            "| D-7 | a decision | direct |\n\n**Next free: D-8.**\n");
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-1-a.md', "# PBDIGIT-1\n\n**Status:** OPEN (created)\n");
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-2-b.md', "# PBDIGIT-2\n\n| **Status** | **`DONE`** |\n");
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-3-c.md', "# PBDIGIT-3\n\n**Status:** IN PROGRESS\n");
        $this->writeStatus("# Status\n\nmanual text above\n\n" . self::BEGIN . "\nold\n" . self::END . "\n\n## 5. Change log\n\n- **2026-01-01:** old entry\n");
        $this->git('add -A');
        $this->git('commit -q -m "first commit subject"');
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->dir));
        parent::tearDown();
    }

    public function test_it_writes_branch_head_and_the_head_subject_into_the_block(): void
    {
        [$code] = $this->sync();

        $this->assertSame(0, $code);
        $block = $this->block();
        $this->assertStringContainsString('`main`', $block);
        $this->assertStringContainsString(trim($this->git('rev-parse --short HEAD')), $block);
        $this->assertStringContainsString('first commit subject', $block);
    }

    public function test_it_reports_the_next_free_decision_number_from_the_register(): void
    {
        $this->sync();

        $this->assertStringContainsString('D-8', $this->block());
    }

    public function test_it_counts_backlog_items_by_status(): void
    {
        $this->sync();

        $block = $this->block();
        $this->assertMatchesRegularExpression('/backlog items\D*3/i', $block);
        $this->assertMatchesRegularExpression('/open\D*2/i', $block, 'OPEN and IN PROGRESS are open');
        $this->assertMatchesRegularExpression('/done\D*1/i', $block);
    }

    public function test_the_status_line_is_the_status_field_not_a_title_mentioning_status_and_resolved_counts_as_done(): void
    {
        // A title containing "status" must not be read as the status; RESOLVED / FIXED / REPAIRED are done words.
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-4-d.md', "# PBDIGIT-4: a status baseline\n\n| **Status** | 🟢 **RESOLVED 2026-10-06** |\n");
        file_put_contents($this->dir . '/docs/publicdigit/backlog/PBDIGIT-5-e.md', "# PBDIGIT-5\n\n**Status:** `FIXED — BUILD GREEN`\n");

        $this->sync();

        $block = $this->block();
        $this->assertMatchesRegularExpression('/backlog items\D*5/i', $block);
        $this->assertMatchesRegularExpression('/done\D*3/i', $block);
        $this->assertMatchesRegularExpression('/other\D*0/i', $block);
    }

    public function test_it_reports_uncommitted_changes_as_a_number_never_as_file_names(): void
    {
        file_put_contents($this->dir . '/secret-name-of-a-file.txt', 'x');

        $this->sync();

        $block = $this->block();
        $this->assertMatchesRegularExpression('/uncommitted\D*1\b/i', $block);
        $this->assertStringNotContainsString('secret-name-of-a-file', $block);
    }

    public function test_text_outside_the_markers_is_left_unchanged(): void
    {
        $before = $this->statusFile();

        $this->sync();

        $after = $this->statusFile();
        $this->assertSame(strstr($before, self::BEGIN, true), strstr($after, self::BEGIN, true));
        $this->assertSame(strstr($before, self::END), strstr($after, self::END) === false ? null : strstr($after, self::END));
    }

    public function test_a_second_run_changes_nothing(): void
    {
        $this->sync();
        $first = $this->statusFile();

        $this->sync();

        $this->assertSame($first, $this->statusFile());
    }

    public function test_check_mode_reports_a_stale_block_without_writing(): void
    {
        $before = $this->statusFile();

        [$code] = $this->sync('--check');

        $this->assertSame(1, $code, 'stale');
        $this->assertSame($before, $this->statusFile(), '--check never writes');

        $this->sync();
        [$fresh] = $this->sync('--check');
        $this->assertSame(0, $fresh, 'fresh after a sync');
    }

    public function test_without_markers_it_refuses_and_leaves_the_file_unchanged(): void
    {
        $this->writeStatus("# Status\n\nno markers here\n");

        [$code, $out] = $this->sync();

        $this->assertSame(2, $code);
        $this->assertStringContainsString('AUTO-STATUS', $out);
        $this->assertSame("# Status\n\nno markers here\n", $this->statusFile());
    }

    public function test_it_reminds_when_there_are_commits_today_but_no_change_log_entry_for_today(): void
    {
        [, $out] = $this->sync();
        $this->assertStringContainsString('change log', strtolower($out), 'commit today, no entry dated today');

        $this->writeStatus(str_replace('- **2026-01-01:**', '- **' . date('Y-m-d') . ":** today\n- **2026-01-01:**", $this->statusFile()));
        [, $quiet] = $this->sync();
        $this->assertStringNotContainsString('change log', strtolower($quiet));
    }

    // ─── helpers ──────────────────────────────────────────────────────────────

    /** @return array{0:int,1:string} */
    private function sync(string $args = ''): array
    {
        exec('php ' . escapeshellarg($this->repoRoot . '/' . self::SCRIPT) . ' --root=' . escapeshellarg($this->dir) . ' ' . $args . ' 2>&1', $out, $code);

        return [$code, implode("\n", $out)];
    }

    private function git(string $args): string
    {
        return (string) shell_exec('git -C ' . escapeshellarg($this->dir) . ' ' . $args . ' 2>&1');
    }

    private function statusFile(): string
    {
        return (string) file_get_contents($this->dir . '/docs/publicdigit/DEVELOPMENT-STATUS.md');
    }

    private function writeStatus(string $content): void
    {
        file_put_contents($this->dir . '/docs/publicdigit/DEVELOPMENT-STATUS.md', $content);
    }

    private function block(): string
    {
        $s = $this->statusFile();
        $b = strpos($s, self::BEGIN);
        $e = strpos($s, self::END);
        $this->assertNotFalse($b);
        $this->assertNotFalse($e);

        return substr($s, $b, $e - $b);
    }
}
