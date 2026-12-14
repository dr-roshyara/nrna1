# PBDIGIT-456: the test corrections, before and after (D-648 (3); RV-20261214-17 F-08)

**Method.** Every correction made after a RED commit is in the committed diff from that RED commit to its GREEN commit,
so it can be reconstructed **exactly**:
- the hook part: `74dbed4f6` → `acab41401`, in `13a-test-diff-hook-red-to-green.diff`;
- the move part: `c57b4a768` → `a56dfbd14`, in `13b-test-diff-move-red-to-green.diff`.

No test changed between `a56dfbd14` and B (`b2ed7b66b`), or after B. Changes made **before** a RED commit were never committed in
their earlier form, so they are **declared only**. Intermediate edits between a RED and its GREEN, such as an
assertion added and removed again, are not visible either; only the net change is.

"Weakening" is judged here as follows: after the correction, does the test still fail on the fault it is meant to catch, and does it
accept any outcome that it refused before?

## The hook part (`74dbed4f6` → `acab41401`, reconstructed)

| # | Test / fault | Before | After | Why | Weakening? |
|---|---|---|---|---|---|
| H-1 | `pf5()` / `untrack()` (PF-5 fixture) | `pf5()` appended the old path's ignore to `.gitignore` **before** the seed commits | `untrack()` appends the ignore and stages `.gitignore` **in the untracking commit** | with the ignore in place before the seed commit, the old path was never tracked in the fixture, so PF-5 ("option (b)") was caught for the wrong reason | No: the fixture now builds option (b) as the plan describes it; PF-5 is still caught (T8; `pf-runs/PF-5.txt`) |
| H-2 | PF-6 mutation | `if (@file_put_contents(` → `if (true \|\| @file_put_contents(` | ` !== false) {` → ` !== null) {` | the GREEN observer's write is no longer the first condition of an `if`, so the old pattern no longer expressed "the write result is ignored"; the mutation asserts its target exists | No: the fault is the same in substance (any write result counts as success); T4 catches it |
| H-3 | PF-5 mutation of the observer | two patterns (`/local/test-presence.jsonl`, `'local'`) and an ignore line | one pattern `/observations/local` → `/observations` | follows the GREEN observer's code; the ignore line moved to H-1 | No: same fault |

## The hook part before its RED commit (declared only)

| # | Correction | Evidence |
|---|---|---|
| H-0a | the helper names `status()` and `run()` collided with PHPUnit's final methods (a PHP fatal error, so no test ran); renamed to `porcelain()`, `sh()`/`shIn()` | **declared only**: that run's output was not kept |
| H-0b | T15's two tests read the stream at the new path without `OBS_DIR`, so against the base observer they failed on "file does not exist", not on the `commit` field. Both T15 tests were isolated through `OBS_DIR` | `01-red-hook-first-run-false-red.txt` (T15 ×2: "Failed asserting that file … exists", 9 failures) against `02-red-hook-74dbed4f6.txt` (T15 range-end: `'ad53697'` expected, `'3cac1f6'` actual; T15 default passes as a control; 8 failures). The test text of the `01` run is **declared only** |

## The move part (`c57b4a768` → `a56dfbd14`, reconstructed)

| # | Test / fault | Before | After | Why | Weakening? |
|---|---|---|---|---|---|
| M-1 | T13 (iv) | the late write was injected at `STEP3_AFTER` on the **first** attempt, which (i)'s commit then refused | the late write fires only once `shot-b` exists, so it lands on the attempt that publishes | on the refused attempt the late line went back with the aside file and reached the new path through the next copy, so reconciliation was never exercised; PF-8 and PF-9 passed T13 (iv) | No, it is **stronger**: PF-8 and PF-9 now fail T13 (iv) (`pf-runs/PF-8.txt`, `PF-9.txt`) |
| M-2 | T13 (iv) | — | an assertion added and removed again within the RED→GREEN window | it asserted nothing meaningful | Net change: none. **Formatting defect:** the removal left two statements on one line (`assertStringContainsString(…); $this->assertEveryLineOnce(…)`). It is cosmetic, and was not changed (no code change after B) |
| M-3 | T13 (iii) | `assertSame(0, $code)` first, then the swept-file check | the swept-file check first, then `assertSame(0, $code)` | under PF-10 the move stopped, so the exit-code assertion hid the fault's real effect | No: the same assertions, reordered |
| M-4 | T13 (v) (untracked file at an added path) | `printf 'theirs\n' > docs/guide12.md` | `mkdir -p docs && printf …` | the fixture has no `docs/` folder, so the injection failed and the scenario never happened | No: the scenario now happens |
| M-5 | T13 (vi) | the "their edit was overwritten" assertion came after the exit-code and message assertions | it comes first | under PF-12 the failure showed a step-6 message instead of the overwrite | No: the same assertions, reordered |
| M-6 | T13 (viii-a), (viii-b) | `assertEveryLineOnce` after the message assertions | it comes first | under PF-14, PF-15 and PF-17 the failure showed a message mismatch instead of the loss or duplicate | No: the same assertions, reordered |
| M-7 | PF-10 mutation | replaced `build_c2` with a shared-index commit sequence that also reset and checked out | copies the shared index into the private index instead of reading H1's tree | the old mutation's own git commands failed (pathspec errors) and left changes in the work tree, so step 3b stopped the move; the test then failed on the exit code, not on a swept file | No: the fault now expresses "C2 is built from the shared index"; T13 (iii) fails on "C2 swept the foreign staged file" |
| M-8 | PF-12 mutation | `git reset … && git checkout …` in place of `read-tree -m -u` | the same two commands grouped in `{ …; }` | a shell precedence bug: the `&&` chain was joined to the script's `if !`, so the fault did not behave as Rev 1.8's procedure did | No: T13 (vi) now fails on "their edit was overwritten" |

## The move RED (for F-03)

`05-red-move-c57b4a768.txt`: 17 failures and 3 warnings, against a no-op stub of the move script. They break down as follows:
- **15 failures are behavioural assertions**: a lost line, an exit code, or the stub's "move: not implemented" where a stop or a result was expected.
- **2 failures are git-helper errors**: T13 (iii) and T15 step 7, raised from `git()` because the stub made no C2 commit for the test to read. They follow from the missing behaviour, but are not assertions about it.
- **3 warnings**, shown by a re-run of the same commit with `--display-warnings` (`05b-red-move-c57b4a768-warnings.txt`): each test reads a file the stub never wrote. T10 and `assertEveryLineOnce` read the new path; T14 reads its `staged.txt`. (Session A's own working notes had attributed all 3 to T14, which was wrong for 2 of them; that attribution was never filed.)

The README's former "17 failing on behaviour" overstated this; corrected there.
