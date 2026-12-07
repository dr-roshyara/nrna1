# PBDIGIT-433 S-5, step 5, slice 5.4 (the handover and result): independent review

- **Commissioned by:** Session A, after the Principal's GO (D-504), 2026-12-07.
- **Reviewer:** an independent, read-only subagent that did not write the code.
- **Object:** commit `337cbb7f9` on `organisation/s5-thin-import-coordinator`; baseline `6e2fcaa1a`; evidence 34.
- **Report:** saved below unchanged in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
No BLOCKER and no MAJOR. The conditions are test-only. Three cheap mutants survive the handler unit test (R54-1, R54-2, R54-3).

## Facts checked
**Scope** (`git diff --stat 6e2fcaa1a 337cbb7f9`): the commit touches 9 files.
- Production, 3 files, all in §H 5.4:
  - new `Application/Import/ImportExecutionResult.php`;
  - edited `ExecuteAttestedImportHandler.php` and `PreCheckResult.php`.
- `OrganisationServiceProvider` is unchanged. The executor's dependencies are already bound (`OrganisationServiceProvider.php:90-94`; `ImportLock` at :88).
- No Membership, Governance or Identity production file is touched.
- The other 6 files are the two tests, guide 12 and `00_index.md`, evidence 34 and `SHA256SUMS`. The `34-` line of `SHA256SUMS` verifies OK.

**Test bodies:** every `test_*` method body was compared token by token against `6e2fcaa1a`.
- **Unit:** 19 → 23 tests.
  - 17 bodies are identical: the 16 that end before a pass, plus `test_stale_runs_are_marked_first_and_reported`.
  - One test is renamed and rewritten (`…opens_no_run` → `…opens_one_running_run_before_the_executor`).
  - One is changed (`test_r42_5_the_date_check_…`).
  - 4 are new.
- **PostgreSQL:** 13 → 15 tests.
  - 9 bodies are identical.
  - `test_a_busy_knowledge_boundary…` and `test_a_concurrent_attempt…` differ only in the closure return type (`:175`, `:249` now; `:159`, `:233` at baseline).
  - `test_a_stale_running_run…` is changed, as allowed.
  - One test is renamed (`…passes_and_runs_to_completion`), and two are new.

**Handover (§C.1)**, `ExecuteAttestedImportHandler.php:58-84`:
- There is one `underLock`, and the closure is `preCheckThenExecute`.
- A non-pass returns `fromPreCheck($pre)`.
- A pass reads `stored`, `attested` and `today` from the pass. There is no second `find` (`find` appears only at :89).
- `open(Running)` goes through `protect` (`ImportRunLifecycle.php:66`) before `execute`.
- The executor gets `$lease, $run, $stored, $attested, $command->inputs->importer, $today`.
- `underLock`'s `finally` releases the lock on every path (`ImportRunLifecycle.php:48-53`).
- The lock instances are stateless per lease (`PostgresSessionImportLock.php:40-127`), so two autowired lifecycle instances are consistent.

**`ImportExecutionResult`:**
- The accessors and `retryable()` match `PreCheckResult`'s.
- There are no counts.
- `release` is set only in `withLock`.
- `fromPreCheck` throws for a pass or for run-in-progress (`ImportExecutionResult.php:51-58`).

**The E2E package classification**, run offline through `RegisterValidation::validate`, matches evidence 34:
- r-001 and r-002: Importable;
- r-003: ImportableProjectedLapsed;
- r-004: Held (`member-number-missing`);
- r-005: Refused (`start-after-reference-date`).

## Findings
| Id | Severity | Finding | Proposed condition |
|---|---|---|---|
| R54-1 | MINOR | A lost end compare-and-set (`ended: false`) is never exercised through the handler (`ExecuteAttestedImportHandler.php:83`). M4 (`ended` hard-coded `true`) survives, because `Step4RunStore::end` always returns `true`. | A handler test in which `end` returns `false`, asserting `ended === false`. |
| R54-2 | MINOR | The "pass's `today`" test cannot tell the pass's `today` from a constant equal to the fixture's clock (`:78`). M2 (`CalendarDate::of(2026, 11, 25)`) survives. | Vary the clock date in one test, or assert against a second fixture date. |
| R54-3 | MINOR | `release` and `interrupted` on non-executed outcomes are not asserted (`ImportExecutionResult.php:67-70`). M10 (release only for `executed`) survives. | Assert `release` on a refused or package-unknown result. |
| R54-4 | OBSERVATION | R42-5 "very instance" is not observable, as disclosed. M5, a rebuilt part with 2099 days, survives. The test name still claims "that very instance". The disclosure in evidence 34 §B item 5 is honest. | Optional: rename the test. |
| R54-5 | OBSERVATION | M9 survives the unit test: `open` is called, but a hard-coded `'run-1'` is passed to the executor. The fake always returns `'run-1'`. On PostgreSQL it would most likely fail; not run by the reviewer. | — |
| R54-6 | MINOR (wording) | Evidence 34 §B item 3 (`Step4Lock::releaseAnswer`) is attributed to G-2 but does not follow from it: it is a test-strength edit for S5G-3 and H1. Also undisclosed: the extra `use` imports and the new private helpers in the PostgreSQL file, which support the authorised new tests. | An append-only correction note. |
| R54-7 | OBSERVATION | Dead code is left in `PreCheckResult`: `runInProgress()` (:43), `withInterrupted()` (:63) and the `interrupted` field and docblock (:23, :38) have no caller. They are harmless. | — |
| R54-8 | OBSERVATION | The E2E counts `org_memberships` for the whole organisation (3), not per row. This is acceptable, because only three persons carry R. | — |
| R54-9 | OBSERVATION | There is no handler-level test for an exception from the executor. §G does not require one; the executor tests cover it. | — |

## Mutation table (against `ExecuteAttestedImportHandlerTest.php`, through a scratch bootstrap)
| Id | File | Exact change | SHA-256 | Result |
|---|---|---|---|---|
| H0 | Handler | unmodified copy | `483e823db77a0ad49d22f5e67f8d97fb626fd839014a7cc978a663bc27ea3af2` | OK 23/122 |
| H1 (replay) | Handler | `withLock($locked->interrupted, $locked->release)` → `withLock($locked->interrupted, \…\LockRelease::Released)` | `8738f9e4cfe6322d822faf14736d95be8a63b9417178d8314b1df3455ed596f1` | KILLED |
| H2 (replay) | Handler | `$run = $this->lifecycle->open(...)` → `$run = 'run-1';` | `83b8f818384db49ce4a81d27f75eb6cae79e35bdbc4f5af8f3d0b08de26f0ef0` | KILLED |
| H4 (replay) | Handler | `withLock($locked->interrupted, …)` → `withLock(0, …)` | `9878ee8e51a888af1170bfdd5fd674fb8ebe34bb8af7aadb806812b1a0f2c8ff` | KILLED |
| M2 | Handler | `$today = $pre->today ?? throw` → `$today = CalendarDate::of(2026, 11, 25); $unused = $pre->today ?? throw` | `29d65ab10f3ccebb4ab845d1b4c75cc592ace607eb65ce77a34fedb8f7a4a98a` | **SURVIVED** |
| M3 | Handler | `$command->inputs->importer` → `ActorId::fromString('importer-x')` | `a844e6390f499eec86ed70c05af56d1e1eb4fd90bf302eeeb78429d82d1fb296` | KILLED |
| M4 | Handler | `executed($run, $ended['state'], $ended['ended'])` → `executed($run, $ended['state'], true)` | `f97d983e2cc8a9538723ceb6a52fc5d38df590820c4a7ef79beca102c778f312` | **SURVIVED** |
| M5 | Handler | `$attested` → a rebuilt `AttestedPart::of(...)` with the same citation fields, days 2099-01-01 | `6ce1d610fa9526d84922deb120fea760a182d99a2580eedf2ac3d0d94a73b601` | **SURVIVED** (disclosed limit) |
| M8 | Handler | `executed($run, $ended['state'], …)` → `executed($run, RunState::Completed, …)` | `12538b51fe0e47f1011184849024eb8748887222e88055c69be8d7f59efcffb0` | KILLED |
| M9 | Handler | `$run = $this->lifecycle->open(...)` → `$this->lifecycle->open(...); $run = "run-1";` | `4e15dbb1e704b54ff834f036a2f3556b77c0aba6fa2213045b2ed420d705aa49` | **SURVIVED** |
| R0 | Result | unmodified copy | `37a992fe16542fe372b7a25128abf750f60711abdbfc52624468de38865bbca2` | OK 23/122 |
| M1 | Result | `fromPreCheck`: refused → package-unknown | `6ef446399a8ed3071827e084c1e415e2fca3ccff9f075a8d56f3b99942b6509c` | KILLED (8 tests) |
| M6 | Result | `retryable`: `RUN_IN_PROGRESS => true` → `false` | `178bd9d12cb6718ad68786b54a4937b0c09e9774da379df6c79a191a33dc26c5` | KILLED |
| M7 | Result | `fromPreCheck`: refused carries `run` → `null` | `f31afd60ea23d99b768c216f20f8158ea340c7caaaeb419187c96019669bbb18` | KILLED (7 tests) |
| M10 | Result | `withLock`: `release` → `$this->outcome === self::EXECUTED ? $release : null` | `d51f9f603cb2806af4dcf0dc5464653a859c1b7e228e16477e57a878ec4b367a` | **SURVIVED** |

- The H1, H2 and H4 hashes and their killing tests match evidence 34 §D. H3 was not replayed.
- After all runs, the repository files are unchanged.

## Test counts and hashes (the reviewer's runs)
- **Handler unit test:** `OK (23 tests, 122 assertions)`.
- **Organisation unit directory:** `OK (690 tests, 4221 assertions)`.
- **File hashes:** all seven §A hashes match. The worktree equals `337cbb7f9`.
- **`bootstrap/cache/services.php`:** unchanged across the runs.

## Overclaims in evidence 34
1. **§E (and the commit subject):** "690 tests, 4219 assertions". The committed tree gives **4221**. The likely cause: the run predates the two extra NotHeld assertions.
2. **§B "the executor uses the pass's `today`":** this is stronger than the test proves (M2 survives).
3. **§B item 3:** it is attributed to G-2, but it does not follow from G-2 (R54-6).
4. **Not re-run by the reviewer:**
   - the PostgreSQL handler test 15/113;
   - the Organisation PostgreSQL directory 231/949;
   - the Architecture result;
   - the RED runs;
   - H3;
   - the risk tier;
   - the EKS briefing.

   The PostgreSQL RED limit is disclosed honestly.

## Matters for the Principal
- **Interpretation:** the handover meets §C.1 and §C.5 as written, with D-504 G-1 and G-2 applied. The test weak points are fixture coincidences: a constant run id, a fixed clock date, and an end compare-and-set that always wins. They are not production defects.
- **Recommendation:** accept with three test-only conditions:
  - kill M4 (R54-1);
  - kill M2 (R54-2);
  - kill M10 (R54-3);
  - plus an append-only note that corrects 4219 → 4221 and the item 3 attribution (R54-6).
- **Optional:**
  - rename the R42-5 test (R54-4);
  - remove `PreCheckResult`'s dead members in a later authorised slice (R54-7; not a condition).
- **Not checked:** whether M9 and R54-2 are killed on PostgreSQL.
