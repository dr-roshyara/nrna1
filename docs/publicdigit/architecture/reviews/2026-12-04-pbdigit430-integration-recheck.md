# PBDIGIT-430: integration re-check (read-only)

- **Date:** 2026-12-04
- **Branch / tip:** `organisation/pbdigit430-iana-zone-known` at `83b788bc6`; base `e7249a6a4`; previously reviewed commit `4fde98759`.
- **Launched by:** the EKS session (the curator of a knowledge package; it did not implement or review PBDIGIT-430), on the Principal's instruction.
- **Reviewer's position:** a fresh agent. It did not implement PBDIGIT-430 and had not reviewed it. It changed nothing on the branch, did not merge, push or deploy, and did not touch the development database. Its only write is this report.
- **Inputs:** the branch diff; the existing review `docs/publicdigit/architecture/reviews/2026-12-04-pbdigit430-independent-implementation-review.md` (on the branch; ACCEPT of `4fde98759`, launched by the implementer); the story `docs/publicdigit/backlog/PBDIGIT-430-iana-zone-rules-iskown-accepts-non-zone-tzdb-entries.md` (on the branch); D-471 and D-499 in `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (§11.268, line 2922; §11.296, lines 3090–3092).

## Verdict: ACCEPT WITH CONDITIONS

The code change is correct, small, and meets the story. The tests are real: RED fails and the tip passes. The conditions below are about acceptance records and integration. None of them needs a code change.

---

## 1. Facts

### F1. Tip and diff (check 1)
- `e7249a6a4..83b788bc6` has 9 commits and 21 files (+1348 / −3). Only two of them are code:
  - `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php`: the docblock at lines 17–18, `isKnown` at line 38, and the new `constructs()` at lines 44–53.
  - `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/PhpIanaZoneRulesTest.php`: two new tests at lines 48–85.
- `git diff --stat 4fde98759 83b788bc6` lists only two files: the independent review and `docs/publicdigit/backlog/PBDIGIT-440-runtime-php-version-and-tzdb-source-undefined.md`. **No code or test file changed after `4fde98759`.**
- Nothing on the branch is on a remote (as the earlier review reported; this re-check did not push or fetch).

### F2. The fix meets the story (check 2)
- `PhpIanaZoneRules.php:38` builds the known set as `array_fill_keys(array_filter(listIdentifiers(ALL_WITH_BC), self::constructs(...)), true)`. An id is known only when the installed tzdb **lists** it **and** `new \DateTimeZone($id)` succeeds (`:44–53`).
- `:40` still looks up `isset($this->known[$zone->value()])`, so the exact text is kept. Case variants such as `europe/berlin` stay unknown, and the existing test that checks this is unchanged.
- No zone name is hard-coded. There is no default zone and no UTC fallback. `localDateOf` (`:55–70`) still refuses an unknown zone through `unusable()` (`:72–77`), which writes one warning and throws `ZoneRulesUnusable`.
- Measured on PHP 8.5.11 with tzdb 2026.3: 600 ids are listed. At base, all 600 are known. At the tip, 598 are known, and the only two removed are `leapseconds` and `tzdata.zi`.
- This scope matches D-499 (1): "accepts only identifiers `\DateTimeZone` can construct". The fix touches only the Infrastructure adapter. The `ZoneRules` port and its callers are unchanged.

### F3. Which test is the cross-platform guard (check 3)
I ran the test assertions without PHPUnit (`probe.php`, which loads only the adapter and `psr/log`) against the base and tip adapters, on two runtimes:

| Runtime | Adapter | Line 66: whole listing | Lines 67–69: `leapseconds`/`tzdata.zi` not known | Lines 75–85: `localDateOf('leapseconds')` |
|---|---|---|---|---|
| PHP 8.5.11, system tzdb 2026.3 (600 listed) | base `e7249a6a4` | **FAIL** (`leapseconds`, `tzdata.zi`) | **FAIL** | **FAIL** (`DateInvalidTimeZoneException` escapes) |
| PHP 8.5.11, system tzdb 2026.3 | tip `83b788bc6` | PASS | PASS | PASS (1 warning) |
| PHP 8.3.36, bundled tzdb 2026.1 (598 listed; `php:8.3-cli`, no network, mounted read-only) | base `e7249a6a4` | PASS | PASS (not listed) | PASS (1 warning) |
| PHP 8.3.36, bundled tzdb 2026.1 | tip `83b788bc6` | PASS | PASS (not listed) | PASS (1 warning) |

- On a bundled-tzdb build, `leapseconds` and `tzdata.zi` are not listed. The assertions at lines 67–69 and the whole test at lines 75–85 then **pass at the base too**, so they cannot detect the defect there.
- Line 66 (`assertSame([], $notConstructible, …)`) checks every listed id that `isKnown` accepts and names no particular id. It is the only assertion that guards any build against any listed entry that cannot be constructed. On the bundled build it also passes at the base, because that build lists no such entry: the bug does not occur there.
- Guide 06 (line 57) and the plan (line 44) already state this limit.

### F4. The narrow catch (check 4)
- `PhpIanaZoneRules.php:50` catches only `\DateInvalidTimeZoneException`. That class exists from PHP 8.3, and `composer.json` requires `^8.3`. The installed `vendor/composer/platform_check.php`, which is generated and not tracked in git, requires at least 8.4.1.
- The test oracle at line 61 deliberately catches the broader `\Exception`, so the test would also notice an unexpected exception type.
- Guide 06 (line 22) records the narrow catch as a design choice.

### F5. Test reruns (check 5)
I added temporary detached worktrees under the scratchpad and removed them afterwards. `git worktree list` shows none left, and `../nrna1-pbdigit430` was not used or modified. There was no `.env` or `.env.testing`. `tests/bootstrap-test-database.php` pins `nrna_test`, so no database was reached.

**Method note:** my first attempt symlinked `vendor`. With a symlinked vendor, Composer resolves `App\` and the `files` autoloads to the **main tree** (`…/nrna1/app/…`). The unit runs then loaded the main tree's adapter, and the Laravel run hit a fatal "Cannot redeclare `voter_log()`". I discarded those runs. The results below come from worktrees with a **copied** `vendor` (`composer.lock` is identical to the tip), and the stack trace confirms that the adapter was loaded from the worktree.

| Run | Result |
|---|---|
| RED `020291b21`, `PhpIanaZoneRulesTest` | **Fails as required:** `Tests: 9, Assertions: 22, Errors: 1, Failures: 1`. The failure is at line 66 (`leapseconds`, `tzdata.zi` are known). The error is the unnamed `DateInvalidTimeZoneException` thrown from `PhpIanaZoneRules.php:50`, reached through test line 78. |
| RED `020291b21`, Organisation unit (`tests/Unit/Contexts/Organisation`) | `Tests: 164, Assertions: 465, Errors: 1, Failures: 1`: the same two tests. |
| Tip `83b788bc6`, Organisation unit | **OK (164 tests, 472 assertions)**. |
| Tip `83b788bc6`, Architecture suite | `Tests: 476, Assertions: 2868, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`, **0 failures**. **All 72 errors are `Illuminate\Database\QueryException`** (`fe_sendauth: no password supplied`, database `nrna_test`). They are **errors, not passes**. |
| Base `e7249a6a4`, Architecture suite (for comparison) | The same counts and the **identical set of 72 erroring tests**. |
| Tip, Organisation-named Architecture tests (`--filter Organisation`) | 65 tests, 386 assertions, 1 error. The error is `GovernanceRuntime\VoterSourceStrategyCallerEnforcementTest`, a database `QueryException`. `OrganisationCalendarConversionGuardTest`: **OK (17 tests, 17 assertions)**. |
| Not rerun | The calendar PostgreSQL harness ("43 OK"). That result is still the implementer's evidence only (`14-calendar-postgres.txt`). |

- `sha256sum -c SHA256SUMS` in the evidence folder: all 10 files OK.

### F6. PBDIGIT-440 (check 6)
- Its scope is the runtime PHP version and tzdb source, and the mismatch between `^8.3` and the 8.4.1 floor. Its "Not in scope" section excludes any adapter change and says PBDIGIT-430 already handles both tzdb sources. That matches F3: the fix is correct on both runtimes. The open question is operational, not part of this story.
- **Uniqueness:**
  - `git log --all`: one commit has PBDIGIT-440 in its subject (`83b788bc6`).
  - `git ls-tree` on all 36 refs: one file, on this branch only.
  - The other content references (`0a943d8d7`, `4e7e806d6` on `election-flow-updated`) only cite this item.
  - No `PBDIGIT-44x` file is in any registered worktree's backlog except `../nrna1-pbdigit430`.
  - **The number is used by no other story.**

### F7. Stale items (check 7; reported, not fixed)
- Story line 5, on the branch, still reads `## Observation (not yet verified on the project's runtime PHP)`. The Implementation section at lines 29–31 has since verified the observation locally and corrected its consequence: the raw `DateInvalidTimeZoneException` escaped, not `ZoneRulesUnusable`. The project's production runtime is still undefined (PBDIGIT-440), so the heading is half true.
- The evidence folder is `docs/publicdigit/organisation/evidence/2026-12-03-pbdigit430/`, but every branch commit is dated 2026-12-04 (07:17 onward). D-499's authorisation is dated 2026-12-03, which may explain the name, but the name does not say this.
- **Minor discrepancy in the earlier review (fact 3):** it reports 599 known ids before the fix and 597 after. I measured 600 and 598 on the same runtime; the story and the plan also say 600 listed. The difference between before and after is the same (exactly `leapseconds` and `tzdata.zi`), so its conclusion still holds.

### F8. Integration readiness (check 8; not integrated)
- `e7249a6a4` is an ancestor of the current `election-flow-updated` HEAD (`d582436a4` when checked; 60 commits ahead of the base, and HEAD is still moving).
- **Files that are dirty in the main tree (`git status --porcelain`) and also changed on the branch:** `.claude/sessions/2026-12-04.md` (` M`).
- **Files changed both on HEAD since the base and on the branch:** `.claude/CONTEXT-publicdigit.md` and `.claude/sessions/2026-12-04.md`.
- `git merge-tree --write-tree HEAD organisation/pbdigit430-iana-zone-known` reports **content conflicts in exactly those two files**. The code, the tests, the guide, the plan, the story, PBDIGIT-440 and the evidence merge cleanly.

## 2. Interpretations

- **I1. Story and decisions:** the fix meets the story and D-499 (1). It keeps D-471 conditions 1 and 6, because the scope is bounded to the adapter and its tests and evidence. Integration was not performed, which respects D-499 (4).
- **I2. Regression:** there is no regression signal. The Architecture suite has the same counts and the same erroring tests at the base and at the tip. However, 72 of the suite's 476 tests did not run to an outcome, because no database was available. This evidence cannot vouch for those 72 tests either way.
- **I3. Line 66:** it is the correct cross-platform guard. The `leapseconds` assertions are useful evidence where the system tzdb is used, but they are **not sufficient** on bundled-tzdb builds, where they hold at the base as well.
- **I4. The narrow catch: I accept it as a deliberate boundary.**
  - `\DateTimeZone::__construct` signals a bad identifier with `DateInvalidTimeZoneException` on every PHP the lock file permits.
  - Any other throwable would be a fault in the runtime or the environment, not a classification of the identifier. Turning it into "not known" would hide that fault and silently shrink the known set. That would be a quiet fallback, which goes against the adapter's "no default, no substitute" stance.
  - The cost: such a fault would surface at the establish step as an unnamed exception, not as `UnknownZone`. That is the better failure mode for an operational fault.
  - The assumption depends on the runtime floor being PHP 8.3 or later. On 8.2 (the version the repository's top-level `CLAUDE.md` still names), the class does not exist and every listed id would raise a plain `Exception`. Composer forbids 8.2, so this is a PBDIGIT-440 runtime question, not a defect of this story.
- **I5. Integration risk:** low for the product code. The two conflicting files are Claude session and working-state documents that other sessions are editing right now. A plain merge would stop on conflicts there. A careless resolution could overwrite another session's uncommitted or recent log entries.

## 3. Recommendations

**Conditions for acceptance (by the Principal; this report does not accept):**
1. Record acceptance as its own act. Record that the PostgreSQL calendar harness result ("43 OK") rests on the implementer's evidence only, and that 72 Architecture tests could not run without a database at either the base or the tip.
2. When the acceptance is recorded, update or annotate the story heading at line 5 (F7). Note the date of the evidence folder (2026-12-03 for 2026-12-04 work), or leave a one-line explanation; do not rename the folder, because SHA256SUMS and references depend on the path.
3. Keep PBDIGIT-440 open as the home of the runtime question, including the 8.2 versus 8.3+ assumption behind the narrow catch (I4).

**Conditions for integration (separately authorised; D-499 (4) still forbids merge, push and deployment):**
4. Resolve `.claude/CONTEXT-publicdigit.md` and `.claude/sessions/2026-12-04.md` by hand, keeping both sides. Do this only when no other session has uncommitted changes to `.claude/sessions/2026-12-04.md` (it is dirty in the main tree right now).
5. After the merge, rerun at least `tests/Unit/Contexts/Organisation` and `OrganisationCalendarConversionGuardTest` on the merged tree. Rerun the calendar PostgreSQL harness against `nrna_test` if a test database password is available.
6. Do not re-test with a symlinked `vendor` from the main tree. It silently loads the main tree's `app/` (F5, method note).

**Traceability:** PBDIGIT-430 · D-471 · D-499 · base `e7249a6a4` · RED `020291b21` · GREEN `c15539b53` · reviewed `4fde98759` · tip `83b788bc6` · PBDIGIT-440.
