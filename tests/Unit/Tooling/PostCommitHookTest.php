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
    private const MOVE = 'scripts/observations/move-test-presence-stream.sh';
    private const DATE = '2001-02-03T04:05:06+00:00';
    /** The authorised base of the build (D-644 (5)): the hook, observer, reader and .gitignore before this slice. */
    private const BASE = '8fb968dc8';
    /** The fixture's allowlist: the same kinds of paths as §4 (changed scripts, the move script, an added guide). */
    private const FIXTURE_ALLOW = ['.gitignore', 'docs/guide12.md', self::RENDERER, self::HOOK, self::MOVE, self::OBSERVER];
    private const MOVE_FAULTS = ['PF-7', 'PF-8', 'PF-9', 'PF-10', 'PF-11', 'PF-12', 'PF-14', 'PF-15', 'PF-16', 'PF-17'];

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

    // ---------------------------------------------------------------- T16: the second reader (D-645 (4))

    /** T16: with the stream at the new path, recommendation-observer.php assembles the test_presence fact. */
    public function test_t16_the_recommendation_observer_reads_the_new_path(): void
    {
        foreach (['recommendation-observer.php', 'RecommendationEngine.php', 'recommendation-rules.yaml'] as $f) {
            $this->copy('scripts/observations/' . $f);
        }
        symlink($this->repoRoot . '/vendor', $this->dir . '/vendor');
        $this->write(self::NEW, $this->lines('t16-', 2, true));

        [$code, $out] = $this->sh('php scripts/observations/recommendation-observer.php');

        $this->assertSame(0, $code);
        $this->assertStringContainsString('[R2] t16-2', $out, 'the test_presence fact was not assembled from the new path');
    }

    // ---------------------------------------------------------------- the move (§3 steps 1–7, 3b, R; D-645 (1))

    /** T3, T10, T11: the move from today's state; afterwards the old path is untracked and every line is kept once. */
    public function test_t11_the_move_from_todays_state_keeps_every_line_once(): void
    {
        $this->moveFixture();
        $prefix = (string) file_get_contents($this->dir . '/' . self::OLD);
        $late = $this->late('t11');

        [$code, , $err] = $this->move([
            'STEP3_AFTER' => $this->oneShot('a', "printf '%s\\n' " . escapeshellarg($late) . ' >> ' . self::OLD),
            'STEP4C_AFTER' => $this->oneShot('b', $this->commitCmd()),
        ]);
        $this->commit();

        $this->assertSame(0, $code, $err);
        $this->assertFileDoesNotExist($this->dir . '/' . self::OLD);
        $this->assertSame('', $this->git('ls-files -- ' . self::OLD), 'T3: the old path is still tracked at HEAD');
        $this->assertStringStartsWith($prefix, (string) file_get_contents($this->dir . '/' . self::NEW), 'the prefix');
        $this->assertSame(1, $this->countC2Lines(), 'exactly one line names C2');
        $this->assertEveryLineOnce(self::NEW, [$late]);
        $this->assertSame('', $this->porcelain());
    }

    /** T10: the commit-once's history is intact and the new path begins with it byte for byte. */
    public function test_t10_the_new_path_begins_with_the_commit_once(): void
    {
        $this->moveFixture();

        [$code, , $err] = $this->move();

        $this->assertSame(0, $code, $err);
        $once = $this->git('show ' . $this->once . ':' . self::OLD) . "\n";
        $this->assertSame($this->lines('seed', 3), $once);
        $this->assertStringStartsWith($once, (string) file_get_contents($this->dir . '/' . self::NEW));
    }

    /** T13 (i), (iv): commits before and after publication, a late hook write after the copy: every line once. */
    public function test_t13_i_iv_concurrent_commits_and_a_late_write(): void
    {
        $this->moveFixture();
        $late = $this->late('t13iv');

        $b = escapeshellarg(\dirname($this->dir) . '/shot-b');
        [$code, , $err] = $this->move([
            // (ii) on the attempt that publishes: only after (i)'s commit refused the first attempt
            'STEP3_AFTER' => "if [ -e {$b} ]; then " . $this->oneShot('a', "printf '%s\\n' " . escapeshellarg($late) . ' >> ' . self::OLD) . '; fi',
            'STEP3B_AFTER' => $this->oneShot('b', $this->commitCmd()),
            'STEP4C_AFTER' => $this->oneShot('c', $this->commitCmd()),
        ]);

        $this->assertSame(0, $code, $err);
        $this->assertStringContainsString('step 4 (b): the branch moved', $err, '(i): the compare-and-swap was not refused');        $this->assertEveryLineOnce(self::NEW, [$late]);
    }

    /** T13 (ii): a hook writes the old path after step 3 (a commit already in H1): step 5 appends that line. */
    public function test_t13_ii_a_late_hook_write_is_reconciled(): void
    {
        $this->moveFixture();
        $late = $this->late('t13ii');

        [$code, , $err] = $this->move(['STEP3_AFTER' => $this->oneShot('a', "printf '%s\\n' " . escapeshellarg($late) . ' >> ' . self::OLD)]);

        $this->assertSame(0, $code, $err);
        $this->assertEveryLineOnce(self::NEW, [$late]);
    }

    /** T13 (iii): another session's staged file and `git commit -a`: C2 holds exactly its allowlist; the file stays theirs. */
    public function test_t13_iii_a_foreign_staged_file_and_commit_a(): void
    {
        $this->moveFixture();
        $this->write('foreign.txt', "foreign\n");
        $this->git('add -- foreign.txt');

        [$code, , $err] = $this->move(['STEP4C_AFTER' => $this->oneShot('a', 'git commit -q -a -m foreign')]);

        $c2 = $this->c2();
        $this->assertSame('', $this->git('ls-tree --name-only ' . $c2 . ' -- foreign.txt'), 'C2 swept the foreign staged file');
        $this->assertSame(0, $code, $err);
        $expected = array_merge(self::FIXTURE_ALLOW, [self::OLD]);
        $actual = explode("\n", $this->git('diff --name-only ' . $c2 . '~1 ' . $c2));
        sort($expected);
        sort($actual);
        $this->assertSame($expected, $actual, 'C2 is not exactly its allowlist plus the old path');
        $this->assertSame('foreign.txt', $this->git('diff --name-only ' . $c2 . ' HEAD'), 'the other commit carries C2 files');
    }

    /** T13 (v): uncommitted, staged or untracked work on a C2 path before step 3b: stop; nothing overwritten. */
    public function test_t13_v_step_3b_stops_on_an_uncommitted_edit(): void
    {
        $this->assertStepThreeBStops("printf '# foreign\\n' >> .gitignore", '.gitignore', "# foreign\n");
    }

    public function test_t13_v_step_3b_stops_on_a_staged_edit(): void
    {
        $this->assertStepThreeBStops("printf '# foreign\\n' >> .gitignore && git add -- .gitignore", '.gitignore', "# foreign\n");
    }

    public function test_t13_v_step_3b_stops_on_an_untracked_file_at_an_added_path(): void
    {
        $this->assertStepThreeBStops("mkdir -p docs && printf 'theirs\\n' > docs/guide12.md", 'docs/guide12.md', "theirs\n");
    }

    /** T13 (vi): the same edit after step 3b: git refuses at 4 (c); the ref is back at H1; their work is intact. */
    public function test_t13_vi_step_4c_refuses_and_rolls_back(): void
    {
        $this->moveFixture();
        $head = $this->git('rev-parse HEAD');
        $before = (string) file_get_contents($this->dir . '/' . self::OLD);
        $this->write('foreign.txt', "foreign\n");
        $this->git('add -- foreign.txt');

        [$code, , $err] = $this->move(['STEP3B_AFTER' => $this->oneShot('a', "printf '# foreign\\n' >> .gitignore")]);

        $this->assertStringEndsWith("# foreign\n", (string) file_get_contents($this->dir . '/.gitignore'), 'their edit was overwritten');
        $this->assertSame(3, $code, $err);
        $this->assertStringContainsString('step 4 (c) refused', $err);
        $this->assertSame($head, $this->git('rev-parse HEAD'), 'the ref is not back at H1');
        $this->assertSame('foreign.txt', $this->git('diff --cached --name-only'), 'their staged file');
        $this->assertSame($before, (string) file_get_contents($this->dir . '/' . self::OLD));
        $this->assertFileDoesNotExist($this->dir . '/' . self::NEW);
    }

    /** T13 (vii): a hook re-creates the old path between 4 (a) and 4 (c): refused, stop; recovery R keeps every line. */
    public function test_t13_vii_a_recreated_old_path_before_4c(): void
    {
        $this->moveFixture();
        $head = $this->git('rev-parse HEAD');
        $late = $this->late('t13vii');

        [$code, , $err] = $this->move(['STEP4B_AFTER' => $this->oneShot('a', "printf '%s\\n' " . escapeshellarg($late) . ' >> ' . self::OLD)]);

        $this->assertSame(3, $code, $err);
        $this->assertSame($head, $this->git('rev-parse HEAD'));
        $this->assertFileDoesNotExist($this->dir . '/engineering/verification/observations/local/old-path-aside.jsonl');
        $this->assertEveryLineOnce(self::OLD, [$late]);
    }

    /** T13 (viii) (D-640 (1)): a commit between 4 (a) and 4 (b) re-creates the old path; R folds it in. */
    public function test_t13_viii_a_commit_in_the_4a_4b_window(): void
    {
        $this->moveFixture();

        [$code, , $err] = $this->move(['STEP4A_AFTER' => $this->oneShot('a', $this->commitCmd())]);

        $this->assertSame(0, $code, $err);
        $this->assertEveryLineOnce(self::NEW, []);
        $this->assertStringContainsString('running recovery R', $err);
    }

    /** T13 (viii-b) (D-643 (1)): plus a second commit during R and a late write into the renamed file. */
    public function test_t13_viii_b_a_second_commit_during_r_and_a_late_write(): void
    {
        $this->moveFixture();
        $late = $this->late('t13viiib');

        [$code, , $err] = $this->move([
            'STEP4A_AFTER' => $this->oneShot('a', $this->commitCmd()),
            'R3_AFTER' => $this->oneShot('b', "printf '%s\\n' " . escapeshellarg($late) . ' >> "$rn"'),
            'R4_AFTER' => $this->oneShot('c', $this->commitCmd()),
        ]);

        $this->assertSame(0, $code, $err);
        $this->assertEveryLineOnce(self::NEW, [$late]);
        $this->assertStringContainsString('repeating from R1', $err);
        $this->assertStringContainsString('R6:', $err);
    }

    /** T13 (viii-c): R interrupted after R3, and separately in the middle of R3's append, then resumed. */
    public function test_t13_viii_c_r_interrupted_after_r3_and_resumed(): void
    {
        $this->assertResumes(['R3_AFTER' => $this->oneShot('b', 'exit 99')]);
    }

    public function test_t13_viii_c_r_interrupted_mid_append_and_resumed(): void
    {
        $this->assertResumes(['R3_BEFORE_APPEND' => $this->oneShot('b', 'head -c 4 "$rn" >> "$ASIDE"; exit 99')]);
    }

    /** T14: the ignore precedes the copy: `git add -A` between 3 and 4 stages no new path; afterwards no old path. */
    public function test_t14_the_ignore_precedes_the_copy(): void
    {
        $this->moveFixture();
        $staged = \dirname($this->dir) . '/staged.txt';

        [$code, , $err] = $this->move(['STEP3_AFTER' => $this->oneShot('a',
            'git add -A && git diff --cached --name-only > ' . escapeshellarg($staged) . ' && git reset -q')]);

        $this->assertSame(0, $code, $err);
        $this->assertStringNotContainsString(self::NEW, (string) file_get_contents($staged), 'git add -A staged the new path');
        $this->git('add -A');
        $this->assertSame('', $this->git('diff --cached --name-only'), 'git add -A staged something after the move');
    }

    /** T15 (step 7): C2's line names C2 exactly once, also when another commit moved HEAD after C2. */
    public function test_t15_step_7_names_c2_after_head_moved(): void
    {
        $this->moveFixture();

        [$code, , $err] = $this->move(['STEP6_AFTER' => $this->oneShot('a', $this->commitCmd())]);

        $this->assertSame(0, $code, $err);
        $this->assertNotSame($this->c2(), $this->git('rev-parse HEAD'));
        $this->assertSame(1, $this->countC2Lines());
        $this->assertEveryLineOnce(self::NEW, []);
    }

    // ---------------------------------------------------------------- move fixture

    private string $once = '';
    private string $build = '';
    private string $moveScript = '';

    /**
     * Today's state in miniature: the four scripts and .gitignore at the authorised base (BASE), committed with the
     * seed log (the commit-once); two commits through the real hook append interim lines to the tracked old path;
     * B (the build) carries this checkout's versions plus the move script and an added guide, built off-branch.
     */
    private function moveFixture(): void
    {
        $shim = $this->git('config core.hooksPath');
        $this->git('config core.hooksPath /dev/null');
        foreach (['.gitignore', self::HOOK, self::OBSERVER, self::RENDERER] as $p) {
            $this->write($p, $this->gitIn($this->repoRoot, 'show ' . self::BASE . ':' . $p) . "\n");
        }
        $this->git('add -A');
        $this->git('commit -q -m once');
        $this->once = $this->git('rev-parse HEAD');
        $this->git('config core.hooksPath ' . escapeshellarg($shim));
        $this->commit();
        $this->commit();
        $this->assertSame(5, $this->countLines(self::OLD), 'precondition: seed + two interim lines at the old path');

        $base = \dirname($this->dir);
        $this->moveScript = $base . '/move.sh';
        file_put_contents($this->moveScript, (string) file_get_contents($this->repoRoot . '/' . self::MOVE));
        $this->applyMoveFault();
        file_put_contents($base . '/allow.txt', implode("\n", self::FIXTURE_ALLOW) . "\n");

        $idx = ['GIT_INDEX_FILE' => $base . '/b.index'];
        $this->sh('git read-tree HEAD', $idx);
        foreach (self::FIXTURE_ALLOW as $p) {
            $src = $p === 'docs/guide12.md' ? "guide 12\n" : (string) file_get_contents($this->repoRoot . '/' . $p);
            file_put_contents($base . '/blob', $src);
            $blob = trim($this->sh('git hash-object -w ' . escapeshellarg($base . '/blob'))[1]);
            $this->assertSame(0, $this->sh("git update-index --add --cacheinfo 100644,{$blob}," . escapeshellarg($p), $idx)[0]);
        }
        $tree = trim($this->sh('git write-tree', $idx)[1]);
        $this->build = trim($this->sh("git commit-tree {$tree} -p HEAD -m build")[1]);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{40}$/', $this->build);
    }

    /**
     * @param array<string, string> $inject injection point => shell command (evaluated by the script)
     * @return array{int, string, string}
     */
    private function move(array $inject = []): array
    {
        $env = ['PB456_TEST_INJECTION' => '1'];
        foreach ($inject as $point => $cmd) {
            $env['PB456_INJECT_' . $point] = $cmd;
        }
        $base = \dirname($this->dir);
        return $this->sh(sprintf('bash %s --branch main --build %s --once %s --allowlist %s',
            escapeshellarg($this->moveScript), $this->build, $this->once, escapeshellarg($base . '/allow.txt')), $env);
    }

    private function oneShot(string $tag, string $cmd): string
    {
        $flag = escapeshellarg(\dirname($this->dir) . '/shot-' . $tag);
        return "if [ ! -e {$flag} ]; then : > {$flag}; {$cmd}; fi";
    }

    private function commitCmd(): string
    {
        $c = escapeshellarg(\dirname($this->dir) . '/count');
        return "k=\$(( \$(cat {$c} 2>/dev/null || echo 0) + 1 )); echo \$k > {$c}; echo x\$k > fx\$k.txt; "
            . 'git add -- fx$k.txt && git commit -q -m fx$k';
    }

    private function late(string $tag): string
    {
        return rtrim($this->lines($tag . '-late', 1), "\n");
    }

    /** @param array<string, string> $interrupt */
    private function assertResumes(array $interrupt): void
    {
        $this->moveFixture();
        $first = ['STEP4A_AFTER' => $this->oneShot('a', $this->commitCmd())] + $interrupt;

        [$code] = $this->move($first);
        $this->assertSame(99, $code, 'the interruption did not happen');
        [$code, , $err] = $this->move();

        $this->assertSame(0, $code, $err);
        $this->assertStringContainsString('resuming it', $err);
        $this->assertEveryLineOnce(self::NEW, []);
    }

    private function assertStepThreeBStops(string $edit, string $path, string $tail): void
    {
        $this->moveFixture();
        $head = $this->git('rev-parse HEAD');
        $before = (string) file_get_contents($this->dir . '/' . self::OLD);

        [$code, , $err] = $this->move(['STEP3_AFTER' => $this->oneShot('a', $edit)]);

        $this->assertSame(3, $code, $err);
        $this->assertStringContainsString('step 3b:', $err);
        $this->assertSame($head, $this->git('rev-parse HEAD'), 'the branch moved');
        $this->assertStringEndsWith($tail, (string) file_get_contents($this->dir . '/' . $path), 'their work was overwritten');
        $this->assertSame($before, (string) file_get_contents($this->dir . '/' . self::OLD));
        $this->assertFileDoesNotExist($this->dir . '/' . self::NEW);
    }

    /**
     * Every line exactly once: the seed lines, the given synthetic lines, and one line per commit after the
     * commit-once on HEAD's history (C2's own line from step 7 included); nothing else.
     *
     * @param list<string> $extra
     */
    private function assertEveryLineOnce(string $file, array $extra): void
    {
        $lines = array_values(array_filter(explode("\n", (string) file_get_contents($this->dir . '/' . $file))));
        $this->assertSame($lines, array_values(array_unique($lines)), 'a line is duplicated');
        foreach (array_merge(explode("\n", rtrim($this->lines('seed', 3), "\n")), $extra) as $l) {
            $this->assertContains($l, $lines, 'a line was lost');
        }
        $commits = array_filter(explode("\n", $this->git('rev-list ' . $this->once . '..HEAD')));
        foreach ($commits as $x) {
            $short = $this->git('rev-parse --short ' . $x);
            $hits = array_filter($lines, fn (string $l) => str_contains($l, '"commit":"' . $short . '"'));
            $this->assertCount(1, $hits, "commit {$short}: not exactly one line");
        }
        $this->assertCount(3 + \count($extra) + \count($commits), $lines, 'unexpected extra lines');
    }

    private function c2(): string
    {
        return $this->git('log --format=%H --grep=PBDIGIT-456 -1');
    }

    private function countC2Lines(): int
    {
        $short = $this->git('rev-parse --short ' . $this->c2());
        return substr_count((string) file_get_contents($this->dir . '/' . self::NEW), '"commit":"' . $short . '"');
    }

    private function applyMoveFault(): void
    {
        $m = fn (string $pattern, string $replacement) => $this->mutateFile($this->moveScript, $pattern, $replacement);
        match ($this->fault) {
            // PF-7: the aside file removed before step 5's reconciliation
            'PF-7' => $m('/^  reconcile$/m', '  rm -f -- "$ASIDE"; reconcile'),
            // PF-8: step 5 skips the reconciliation and removes the old (aside) file at once
            'PF-8' => $m('/^  reconcile$/m', '  rm -f -- "$ASIDE"'),
            // PF-9: the Rev 1.7 restart: the new path is overwritten with a fresh copy
            'PF-9' => $m('/^  reconcile$/m', '  cp -- "$ASIDE" "$NEW"; rm -f -- "$ASIDE"'),
            // PF-10: C2 built from the shared index (whatever another session has staged there) instead of H1
            'PF-10' => $m('/^  GIT_INDEX_FILE=\$pidx git read-tree "\$H1" \|\| stop "step 2: read-tree"$/m', '  cp -- "$(git rev-parse --git-path index)" "$pidx"'),
            // PF-11: no ignore in .git/info/exclude at step 1 (the ignore would come with C2's .gitignore at step 4)
            'PF-11' => [$m('/^  for e in .*$/m', '  :'), $m('/^  git check-ignore .*$/m', '  :')],
            // PF-12: Rev 1.8's path-limited reset and checkout instead of git's refusing two-tree update
            'PF-12' => $m('/git read-tree -m -u "\$H1" "\$C2"/', '{ git reset -q -- "${ALLOWED[@]}" "$OLD"; git checkout -q "$C2" -- "${ALLOWED[@]}"; }'),
            // PF-14: 4 (b)'s refusal moves the aside file back unconditionally
            'PF-14' => $m('/^    put_back$/m', '    mv -f -- "$ASIDE" "$OLD"'),
            // PF-15: R's put-back overwrites (mv) instead of a non-overwriting link
            'PF-15' => $m('/^    if ln "\$ASIDE" "\$OLD" 2>\/dev\/null; then$/m', '    if mv -f -- "$ASIDE" "$OLD"; then'),
            // PF-16: resume re-runs R3 without the journal check
            'PF-16' => [$m('/^    if \[ "\$\(size "\$ASIDE"\)" -eq \$\(\(s0 \+ sz\)\) \] && .*; then$/m', '    if false; then'),
                        $m('/^      truncate -s "\$s0" "\$ASIDE"$/m', '      :')],
            // PF-17: R omits R6
            'PF-17' => $m('/^      r6_late$/m', '      :'),
            default => null,
        };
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
        if ($f === '' || $f === 'PF-1' || \in_array($f, self::MOVE_FAULTS, true)) {
            return;   // PF-1 is applied after the seed commit; the move faults by moveFixture()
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
        $this->mutateFile($this->dir . '/' . $file, $pattern, $replacement);
    }

    private function mutateFile(string $path, string $pattern, string $replacement): void
    {
        $src = (string) file_get_contents($path);
        $out = preg_replace($pattern, $replacement, $src, -1, $count);
        $this->assertGreaterThan(0, $count, "planted fault {$this->fault}: pattern {$pattern} not found in {$path}");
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
