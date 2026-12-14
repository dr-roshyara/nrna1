<?php

declare(strict_types=1);

namespace Tests\Unit\Tooling;

use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-456: the post-commit hook must not leave tracked changes behind
 * (plan `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md`, Rev 2.1, accepted D-644 (2)).
 *
 * The test-presence stream moves from the tracked `engineering/verification/observations/test-presence.jsonl`
 * to the never-tracked, ignored `engineering/verification/observations/local/test-presence.jsonl` (option (b2)).
 * The observer's write failures become visible, and the hook wrapper reports them without blocking the commit.
 *
 * Hermetic: every test builds its own temporary git repository with a copy of `.husky/post-commit`,
 * `scripts/observations/` and `.gitignore` from this checkout, a tracked seed stream at the old path,
 * fixed author and committer dates, and `core.hooksPath` pointing at a shim outside the repository that runs
 * `.husky/post-commit` the way husky's `h` does (`sh -e`). The real repository is never written.
 *
 * Planted faults (plan §5): set `PB456_FAULT=PF-n` to apply one fault to the FIXTURE'S COPY only.
 * Each mutation asserts that its target text exists, so a fault can never silently be a no-op.
 */
final class PostCommitHookTest extends TestCase
{
    private const OLD = 'engineering/verification/observations/test-presence.jsonl';
    private const NEW = 'engineering/verification/observations/local/test-presence.jsonl';
    private const HOOK = 'scripts/observations/git-hooks/post-commit';
    private const OBSERVER = 'scripts/observations/test-presence-observer.php';
    private const RENDERER = 'scripts/observations/dashboard-renderer.php';
    private const DATE = '2001-02-03T04:05:06+00:00';

    private string $repoRoot;
    private string $dir;
    private string $hooks;
    private string $fault;
    private int $n = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repoRoot = \dirname(__DIR__, 3);
        $this->fault = (string) getenv('PB456_FAULT');
        $base = sys_get_temp_dir() . '/pb456-' . bin2hex(random_bytes(6));
        $this->dir = $base . '/repo';
        $this->hooks = $base . '/hooks';
        mkdir($this->dir, 0777, true);
        mkdir($this->hooks, 0777, true);

        $this->git('init -q -b main');
        $this->git('config user.email test@example.invalid');
        $this->git('config user.name Test');
        $this->git('config commit.gpgsign false');

        $this->copy('.husky/post-commit');
        $this->copy('.gitignore');
        foreach (['git-hooks/post-commit', 'test-presence-observer.php', 'TestPresenceCollector.php',
                  'dashboard-renderer.php', 'EvidenceDashboardRenderer.php'] as $f) {
            $this->copy('scripts/observations/' . $f);
        }
        $this->write(self::OLD, $this->lines('seed', 3));
        $this->applyFault();
        $this->git('add -A');
        $this->git('commit -q -m seed');

        file_put_contents($this->hooks . '/post-commit', "#!/bin/sh\nsh -e .husky/post-commit\n");
        chmod($this->hooks . '/post-commit', 0755);
        $this->git('config core.hooksPath ' . escapeshellarg($this->hooks));

        if ($this->fault === 'PF-1') {
            // PF-1: restore the tracking (the stream is committed again)
            $this->write(self::NEW, $this->lines('pf1', 1));
            $this->git('add -f -- ' . self::NEW);
            $this->git('commit -q -m pf1');
        }
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg(\dirname($this->dir)));
        parent::tearDown();
    }

    // ---------------------------------------------------------------- T1 … T7

    /** T1: a clean tree stays clean after a commit (RED on base: ` M <old path>`). */
    public function test_t1_a_clean_tree_stays_clean_after_a_commit(): void
    {
        $this->assertSame('', $this->porcelain(), 'precondition: clean before');

        [$code] = $this->commit();

        $this->assertSame(0, $code);
        $this->assertSame('', $this->porcelain(), 'the hook left a change behind');
    }

    /** T2: the observation is still recorded, one more line at the (new) stream path. */
    public function test_t2_the_observation_is_recorded_at_the_new_path(): void
    {
        $before = $this->countLines(self::NEW);

        $this->commit();

        $this->assertSame($before + 1, $this->countLines(self::NEW));
    }

    /** T3 (in-scope part): the new path is ignored and was never tracked. */
    public function test_t3_the_new_path_is_ignored_and_never_tracked(): void
    {
        $this->commit();

        exec(sprintf('cd %s && git check-ignore -q -- %s', escapeshellarg($this->dir), self::NEW), $o, $ignored);
        $this->assertSame(0, $ignored, 'the new path is not ignored by .gitignore');
        $this->assertSame('', $this->git('log --all --format=%h -- ' . self::NEW), 'the new path was tracked');
    }

    /** T4: the real failure is visible: the stream path is a directory, so the write fails. */
    public function test_t4_a_write_failure_is_visible(): void
    {
        mkdir($this->dir . '/' . self::NEW, 0777, true);
        $this->assertSame('', $this->porcelain(), 'precondition');

        [$code, $err] = $this->commit();

        $this->assertSame(0, $code);
        $this->assertStringContainsString(
            'post-commit observation FAILED (exit 1): test-presence observation FAILED: cannot write ' . self::NEW,
            $err
        );
        $this->assertStringNotContainsString('observation appended', $err);
    }

    /** T4 (observer level): the observer exits 1 and names the path on stderr. */
    public function test_t4_the_observer_exits_non_zero_on_a_failed_write(): void
    {
        $this->commit();
        mkdir($this->dir . '/' . self::NEW . '.d', 0777, true);
        exec('rm -f ' . escapeshellarg($this->dir . '/' . self::NEW));
        rename($this->dir . '/' . self::NEW . '.d', $this->dir . '/' . self::NEW);

        [$code, $out, $err] = $this->sh('php ' . self::OBSERVER . ' HEAD~1..HEAD');

        $this->assertSame(1, $code);
        $this->assertSame('test-presence observation FAILED: cannot write ' . self::NEW, trim($err));
        $this->assertStringNotContainsString('observation appended', $out);
    }

    /** T5: a failure never aborts or undoes the commit (a control). */
    public function test_t5_a_failure_never_aborts_the_commit(): void
    {
        mkdir($this->dir . '/' . self::NEW, 0777, true);
        $head = $this->git('rev-parse HEAD');

        [$code] = $this->commit();

        $this->assertSame(0, $code);
        $this->assertNotSame($head, $this->git('rev-parse HEAD'));
        $this->assertSame($head, $this->git('rev-parse HEAD~1'));
    }

    /** T6: the reader tolerates a missing stream (a fresh clone); a control. */
    public function test_t6_the_reader_tolerates_a_missing_stream(): void
    {
        $this->assertFileDoesNotExist($this->dir . '/' . self::NEW);

        [$code] = $this->sh('php ' . self::RENDERER);

        $this->assertSame(0, $code);
    }

    /** T6 (regression, plan §5): the dashboard renders from the new path. */
    public function test_t6_the_dashboard_reads_the_new_path(): void
    {
        $this->write(self::NEW, $this->lines('new', 7, true));

        [$code] = $this->sh('php ' . self::RENDERER);

        $this->assertSame(0, $code);
        $this->assertStringContainsString(
            '- **Test presence:** 7 observations · production-without-tests events: 7',
            (string) file_get_contents($this->dir . '/engineering/verification/observations/DASHBOARD.md')
        );
    }

    /** T7 (negative): the hook stages nothing and creates no commit; a control. */
    public function test_t7_the_hook_stages_nothing_and_creates_no_commit(): void
    {
        $count = (int) $this->git('rev-list --count HEAD');

        $this->commit();

        $this->assertSame('', $this->git('diff --cached --name-only'));
        $this->assertSame($count + 1, (int) $this->git('rev-list --count HEAD'));
    }

    // ---------------------------------------------------------------- T8, T9, T12: the layout under checkout and merge

    /** T8 (F-08): checkout of a commit from before the untracking, and back, leaves the stream byte-for-byte unchanged. */
    public function test_t8_checkout_of_an_old_commit_and_back_keeps_the_stream(): void
    {
        $seed = $this->git('rev-parse HEAD');
        $this->untrack();
        $this->commit();
        $this->commit();
        $stream = $this->stream();
        $before = (string) file_get_contents($this->dir . '/' . $stream);
        $this->assertNotSame('', $before);

        $this->git('checkout -q ' . $seed);
        $this->git('checkout -q main');

        $this->assertFileExists($this->dir . '/' . $stream);
        $this->assertSame($before, (string) file_get_contents($this->dir . '/' . $stream), 'local lines lost');
    }

    /** T9 (F-08): a worktree created before the untracking, with no local lines, merges it. */
    public function test_t9_a_second_worktree_merges_the_untracking(): void
    {
        $seed = $this->git('rev-parse HEAD');
        $wt = \dirname($this->dir) . '/wt';
        $this->git('worktree add -q -b other ' . escapeshellarg($wt) . ' ' . $seed);
        $this->untrack();
        $this->commit();
        $mainStream = (string) file_get_contents($this->dir . '/' . $this->stream());

        [$code] = $this->shIn($wt, 'git merge -q --no-edit main');

        $this->assertSame(0, $code, 'the merge was refused');
        $this->assertFileDoesNotExist($wt . '/' . self::OLD);
        $this->assertSame('', $this->gitIn($wt, 'ls-files -- ' . self::OLD), 'the old path is still tracked');
        $this->assertSame($this->lines('seed', 3), $this->git('show ' . $seed . ':' . self::OLD) . "\n");
        $this->assertSame($mainStream, (string) file_get_contents($this->dir . '/' . $this->stream()), 'the main stream changed');
    }

    /** T12 (N-13): a worktree with local old-path lines: the merge is refused; after the procedure every line is kept. */
    public function test_t12_a_refused_merge_then_the_procedure(): void
    {
        $seed = $this->git('rev-parse HEAD');
        $wt = \dirname($this->dir) . '/wt';
        $this->git('worktree add -q -b other ' . escapeshellarg($wt) . ' ' . $seed);
        file_put_contents($wt . '/' . self::OLD, $this->lines('local', 2), FILE_APPEND);
        $this->untrack();

        [$refused] = $this->shIn($wt, 'git merge -q --no-edit main');
        $this->assertNotSame(0, $refused, 'the merge should be refused while the old path is modified');

        // the documented procedure (guide 12): append the old-path lines beyond history to the new path,
        // discard the old-path change, then merge
        $tracked = $this->gitIn($wt, 'show HEAD:' . self::OLD) . "\n";
        $local = substr((string) file_get_contents($wt . '/' . self::OLD), \strlen($tracked));
        @mkdir(\dirname($wt . '/' . self::NEW), 0777, true);
        file_put_contents($wt . '/' . self::NEW, $local, FILE_APPEND);
        $this->gitIn($wt, 'checkout -- ' . self::OLD);
        [$merged] = $this->shIn($wt, 'git merge -q --no-edit main');

        $this->assertSame(0, $merged);
        $this->assertSame($this->lines('local', 2), (string) file_get_contents($wt . '/' . self::NEW));
        $this->assertFileDoesNotExist($wt . '/' . self::OLD);
    }

    // ---------------------------------------------------------------- T15: the commit is taken from the range's end

    /**
     * T15 (D-636 (2)): the observation names the range's right end, also when HEAD moved past it.
     * Written through the observer's OBS_DIR seam, so that only the `commit` field is under test (not the path).
     */
    public function test_t15_the_commit_field_is_the_ranges_right_end(): void
    {
        $this->git('config core.hooksPath /dev/null');
        $this->commit();
        $a = $this->git('rev-parse HEAD');
        $this->commit();
        $c2 = $this->git('rev-parse --short HEAD');
        $this->commit();
        $this->assertNotSame($c2, $this->git('rev-parse --short HEAD'));
        $obs = \dirname($this->dir) . '/obs';

        [$code] = $this->sh('php ' . self::OBSERVER . ' ' . $a . '..' . $c2, ['OBS_DIR' => $obs]);

        $this->assertSame(0, $code);
        $this->assertSame($c2, $this->lastLineOf($obs . '/test-presence.jsonl')['commit']);
    }

    /** T15: the hook's default range still names HEAD (a control; OBS_DIR as above). */
    public function test_t15_the_default_range_names_head(): void
    {
        $obs = \dirname($this->dir) . '/obs';
        $this->n++;
        $this->write('f' . $this->n . '.txt', "change\n");
        $this->git('add -- f' . $this->n . '.txt');
        [$code] = $this->sh('git commit -q -m t15', ['OBS_DIR' => $obs]);

        $this->assertSame(0, $code);
        $line = $this->lastLineOf($obs . '/test-presence.jsonl');
        $this->assertSame($this->git('rev-parse --short HEAD'), $line['commit']);
        $this->assertSame('HEAD~1..HEAD', $line['range']);
    }

    // ---------------------------------------------------------------- fixture helpers

    /** The fixture's untracking commit (C2's effect on the stream): the old path leaves the index; its lines move. */
    private function untrack(): void
    {
        if ($this->fault === 'PF-5') {
            // PF-5: option (b): untrack at the OLD path and ignore it there, in the same commit; the file stays
            file_put_contents($this->dir . '/.gitignore', '/' . self::OLD . "\n", FILE_APPEND);
            $this->git('rm -q --cached -- ' . self::OLD);
            $this->git('add -- .gitignore');
            $this->git('commit -q --no-verify -m untrack');
            return;
        }
        $old = (string) file_get_contents($this->dir . '/' . self::OLD);
        @mkdir(\dirname($this->dir . '/' . self::NEW), 0777, true);
        file_put_contents($this->dir . '/' . self::NEW, $old, FILE_APPEND);
        $this->git('rm -q --cached -- ' . self::OLD);
        unlink($this->dir . '/' . self::OLD);
        $hooks = $this->git('config core.hooksPath');
        $this->git('config core.hooksPath /dev/null');   // C2 is made by commit-tree: no hook, no line (plan §3 step 2)
        $this->git('commit -q -m untrack');
        $this->git('config core.hooksPath ' . escapeshellarg($hooks));
    }

    /** Where this fixture's stream lives (the old path only under PF-5). */
    private function stream(): string
    {
        return $this->fault === 'PF-5' ? self::OLD : self::NEW;
    }

    private function applyFault(): void
    {
        $f = $this->fault;
        if ($f === '' || $f === 'PF-1') {
            return;
        }
        match ($f) {
            // PF-2: restore `2>/dev/null || true` in the wrapper
            'PF-2' => $this->mutate(self::HOOK, '/^err=.*$/m', 'php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>/dev/null || true; rc=0; err=""'),
            // PF-3: the hook stages the stream (option (c) by accident)
            'PF-3' => $this->mutate(self::HOOK, '/^exit 0$/m', 'git add -f -- ' . self::NEW . "\nexit 0"),
            // PF-4: the hook exits non-zero
            'PF-4' => $this->mutate(self::HOOK, '/^exit 0$/m', 'exit 3'),
            // PF-5: option (b): the stream stays at the old path, which is ignored after the untracking
            'PF-5' => $this->pf5(),
            // PF-6: the observer ignores the result of its write again
            'PF-6' => $this->mutate(self::OBSERVER, '/ !== false\) \{/', ' !== null) {'),
            // PF-13: the observer takes `commit` from HEAD, not from the range's end
            'PF-13' => $this->mutate(self::OBSERVER, "/rev-parse --short %s', escapeshellarg\(\\\$end\)/", "rev-parse --short %s', escapeshellarg('HEAD')"),
            default => $this->fail('unknown or not-yet-built planted fault ' . $f),
        };
    }

    private function pf5(): void
    {
        $this->mutate(self::OBSERVER, '#/observations/local#', '/observations');
        // the fault's ignore of the old path is added by the untracking commit (see untrack())
    }

    private function mutate(string $file, string $pattern, string $replacement): void
    {
        $path = $this->dir . '/' . $file;
        $src = (string) file_get_contents($path);
        $out = preg_replace($pattern, $replacement, $src, -1, $count);
        $this->assertGreaterThan(0, $count, "planted fault {$this->fault}: pattern {$pattern} not found in {$file}");
        file_put_contents($path, $out);
    }

    /** @return array{int, string} exit code and stderr of a commit through the real hook */
    private function commit(): array
    {
        $this->n++;
        $this->write('f' . $this->n . '.txt', "change {$this->n}\n");
        $this->git('add -- f' . $this->n . '.txt');
        [$code, , $err] = $this->sh('git commit -q -m ' . escapeshellarg('c' . $this->n));
        return [$code, $err];
    }

    private function porcelain(): string
    {
        return $this->git('status --porcelain');
    }

    private function lines(string $tag, int $count, bool $without = false): string
    {
        $s = '';
        for ($i = 1; $i <= $count; $i++) {
            $s .= json_encode(['ts' => self::DATE, 'range' => "{$tag}{$i}", 'commit' => 'abc' . $i, 'production_changed' => 0,
                'tests_changed' => 0, 'production_without_tests' => $without, 'production_files' => [], 'test_files' => []]) . "\n";
        }
        return $s;
    }

    private function countLines(string $file): int
    {
        $p = $this->dir . '/' . $file;
        return is_file($p) ? substr_count((string) file_get_contents($p), "\n") : 0;
    }

    /** @return array<string, mixed> */
    private function lastLineOf(string $p): array
    {
        $this->assertFileExists($p);
        $lines = array_filter(explode("\n", (string) file_get_contents($p)));
        return json_decode((string) end($lines), true);
    }

    private function copy(string $rel): void
    {
        $this->write($rel, (string) file_get_contents($this->repoRoot . '/' . $rel));
    }

    private function write(string $rel, string $content): void
    {
        @mkdir(\dirname($this->dir . '/' . $rel), 0777, true);
        file_put_contents($this->dir . '/' . $rel, $content);
    }

    private function git(string $args): string
    {
        return $this->gitIn($this->dir, $args);
    }

    private function gitIn(string $dir, string $args): string
    {
        [$code, $out, $err] = $this->shIn($dir, 'git ' . $args);
        $this->assertSame(0, $code, "git {$args} failed: {$err}");
        return trim($out);
    }

    /**
     * @param array<string, string> $extraEnv
     * @return array{int, string, string}
     */
    private function sh(string $cmd, array $extraEnv = []): array
    {
        return $this->shIn($this->dir, $cmd, $extraEnv);
    }

    /**
     * @param array<string, string> $extraEnv
     * @return array{int, string, string}
     */
    private function shIn(string $dir, string $cmd, array $extraEnv = []): array
    {
        $env = ['GIT_AUTHOR_DATE' => self::DATE, 'GIT_COMMITTER_DATE' => self::DATE, 'HOME' => \dirname($this->dir),
            'GIT_CONFIG_NOSYSTEM' => '1', 'PATH' => (string) getenv('PATH'), 'HUSKY' => ''] + $extraEnv;
        $p = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $dir, $env);
        $out = (string) stream_get_contents($pipes[1]);
        $err = (string) stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        return [proc_close($p), $out, $err];
    }
}
