# 31: Step 5, slice 5.3 — the import row executor

## Scope and authority
- **D-500** (the Principal, 2026-12-04): **slice 5.3 ONLY**, test-first within plan Rev 1.4.1 §C.2, §G and §H, and D-498.
  - The Principal first confirmed the GO against a stale pasted text that said otherwise ("GO stands (D-500)").
- **D-498:**
  - P1: a run-failing S-4 refusal keeps the intent;
  - P2: the recorder fingerprint is computed from a provisional intent;
  - P3: seeded property-based tests.
- **Carried and met here:** R51-5, R51-6, R51-9, R52-1, R52-4, R52-6.
- **Not built (not authorised):**
  - 5.4: the handover, `ImportExecutionResult`, the PostgreSQL end to end;
  - 5.5 and 5.6.

  No merge, push or production use.
- **Baseline:** worktree at `271bbcc2c` (slice 5.2 closed, D-497), clean.
- **EKS:** briefing `88b9c414b8cc49629f3a01f48af443ee` REFUSED (`MISSING_PACKAGE`; recorded in the plan). No EKS input.

## A. Files (full SHA-256)
| File | Kind | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | new (§H) | `c4efd6413757adfe4286d904dd4d73a651f2242860f9a4bbdd59ac72adad0f59` |
| `app/Contexts/Organisation/Application/Import/ImportRunEndFailed.php` | new (§H) | `68226929560855be2169ad485b40cc3ea84edcdbaa8c4f66edaf1cdfe91c7496` |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | new (§H; 58 tests incl. 20 seeded runs) | `91cce064f9c25d2ce61db15b2e03a4b8d6d1336b15399796332b730f3f0ee1bf` |
| `tests/Architecture/OrganisationPersonRecordCallerTest.php` | edited (§H): the executor may name only `RecordPersonHandler` and `IssuePersonReferenceHandler` | `51ce51a39828a729f0703f509fddfdeeb97049262d980f98cc727c014e9986e5` |
| `tests/Architecture/OrganisationImportCallerTest.php` | edited (§H): + the S5G-6 one-consumer tripwire (closes R52-1) | `5aeb833a08a375eff3879bff16e64c8ac99f323768cbd7f4c0e21f74e9c6c53b` |
| `tests/Architecture/OrganisationImportBoundaryTest.php` | edited (§H): + the executor names no Identity, Membership or Governance type | `fc264a3b421bba92945d755dc9cb42b681c01796e7fcef6e482a18f8e4716643` |
| `developer_guide/organisation/12_…md`, `00_index.md` | guide 12 part 3, index | — |

- **No provider change:** the executor autowires.
- **No migration.**
- **No Membership, Governance or Identity production file.**
- **No file outside §H.**

## B. Design as built (§C.2; parent §6.2; D-498)
- **The class:** `ImportRowExecutor::execute(ImportLease, run, StoredSubmission, AttestedPart, ActorId importer, CalendarDate today)`.
  - It names S-3 and the recorder port, the only class that does (S5G-6).
  - It returns `array{state: RunState, ended: bool}`. **Disclosed:** §C.5's `ImportExecutionResult` is a 5.4 file, so 5.3 returns this array shape and the handover wraps it at 5.4.
- **Re-validation, once per run:**
  - holdings read once;
  - a non-final row of V that is no longer Importable → final `changed-since-attestation`, with the current validation reason (e.g. `number-already-held`), no intent and no E;
  - except a row with a kept intent (S5R-3), which is never reclassified;
  - a final row is never re-judged.
- **The tables `STEP_A` (6), `STEP_B` (7), `S4_DOMAIN` (8) and `S4_APPLICATION` (9 keys, with authority sub-tables of 6 and 3):**
  - every string is literal (R52-4);
  - `decision()` returns `fail:unlisted-answer` for anything not listed;
  - all 9 `ApplicationRefusal` values are keyed;
  - the S-3 tables use only steps a and b's outcomes.
- **Release (D-498 (1)):**
  - a refusal whose decision is `final:` or `wait:` releases the intent **together with** its result (`releaseWithResult`, one `protect`);
  - a `fail:` decision keeps the intent and writes no row result;
  - appended → `recorded`, not released;
  - a transient exception → `membership-unavailable`, not released.
- **Fingerprint:**
  - c0 computes it from a provisional intent carrying `PROVISIONAL_FINGERPRINT` = `record-attested:` + 64 zeros, then freezes the real intent (D-498 (2); R52-6);
  - c asserts `fingerprintOf(O, stored) === stored.recorderFingerprint` before every send.
- **E (R51-9):** written only as `PersonEntry::fromString($result->entry)->value()`.
- **Exceptions:**
  - external transient (the existing `FailureClassifier`) → the row waits, then the lock is proven (`protect(static fn () => null)`) before the next external call;
  - own-store failure → `own-store-failure`, even when transient;
  - anything else, including the executor's own code → `unexpected-exception`;
  - a lost lock propagates with no transition.
- **Failure recording (`$fail`):**
  - `end(failed, reason)` → the original propagates (also on a lost CAS);
  - the end loses the lock → a new `ImportLockLost` carrying the secondary's message, with the original as previous;
  - the end throws otherwise → `ImportRunEndFailed` (previous = original, `endFailure` = the secondary).
- **The final end (§C.2 item 6):**
  - a lost lock propagates;
  - any other failure → one `end(failed, own-store-failure)` attempt, then the original propagates;
  - a lost CAS → `ended: false`.
- **R51-5:** every own-store write goes through `protect`; S-3, Identity and S-4 are called outside it.
- **R51-6:** the package, its snapshot and the cited part must all be the lease's package, or the run fails `unexpected-exception` before any call.

### Disclosed readings (no new business rule; each fails closed)
1. **Contract violations treated as integrity:**
   - S-3 `recorded` with no R;
   - `issued`/`already-issued` with no R;
   - a person answer with no E;
   - a lost CAS on `releaseWithResult`.

   Each → `integrity`. The tables imply a well-formed answer.
2. **A blank row name is passed to S-3 as absent** (Q-S5-5: "a blank name is ABSENT").
3. **The stored reason string** is the authority's reason if S-4 gave one, else the application refusal, else the domain refusal. S-3 reasons are the S-3 outcome value. Transient exceptions store no reason.

## C. RED → GREEN
- **RED:** `Tests: 58, Errors: 36, Failures: 22`, all because `ImportRowExecutor` did not exist. The 22 failures are tests that catch `\Throwable` (the seeded runs and two others), so the class-not-found `Error` reached their assertions.
  - **Test defects corrected before this RED and not counted:**
    - a test helper named `run()` (PHPUnit's final method; my own documented pitfall, repeated) → `exec()`;
    - `RunInputs` imported from the wrong namespace.
- **First GREEN attempt:** 23 errors and 19 failures, then 8 failures. All were test-double defects:
  - `max(0, ...[])` on an empty list;
  - two `SequencePersonEntryGenerator`s colliding on `person:0001`;
  - the property test comparing append counts in key order, fixed with `ksort` (the invariant is per row).
- **GREEN:** `OK (58 tests, 1876 assertions)`.
- **The seeded property-based runs (D-498 (3)):**
  - **Shape:** 20 seeds (11, 23, 37, 41, 59, 61, 73, 89, 97, 101, 211, 307, 401, 503, 601, 701, 809, 907, 1009, 2027) × 6 runs, plus a final fault-free run.
  - **Random inputs:**
    - S-4 answers: authority-date, boundary, concurrent modification, a transient `40P01`, a crash, a crash after the append, or S-4's own behaviour;
    - S-3 and Identity outages at 10 % each;
    - a lost lock on the proof at 5 %.
  - **Invariants checked every run:**
    - at most one kept intent per row;
    - S-4 appends at most once per row;
    - a final row's latest `seq` never changes;
    - releases equal answered refusals, so an exception never releases;
    - no end after a lost lock, otherwise exactly one end, in completed / completed-with-waiting / failed;
    - results never shrink.
  - **Convergence:** the final run completes with exactly one fact per row.

## D. Planted faults (each applied with Edit, run, reverted; afterwards all 6 slice files match §A)
| # | Exact change to `ImportRowExecutor.php` | File hash with the fault | Caught by |
|---|---|---|---|
| F1 | the three lines `if ($this->recorder->fingerprintOf($o, $intent->intent) !== $intent->intent->recorderFingerprint) {` / `return RunFailureReason::Integrity;` / `}` deleted, and the next line's `$answer = $this->external(` became `$answer =$this->external(` (the edit tool trimmed the trailing space; recorded as applied) | `3750e3fd34412336fa78cb0c6775499e0bfae4607d7f647023d6e1423e0b4f5c` | `test_the_fingerprint_is_asserted_before_every_send` |
| F2 | in `own()`: `$fail(RunFailureReason::OwnStoreFailure, $e);` → `$fail(RunFailureReason::UnexpectedException, $e);` | `d47aa3b9b911754224b3a9e6fa9f3358886c2af191b40e2c50bc10c0ba8c9add` | the own-store read and write failure tests (2) |
| F3 | `if (!isset($kept[$row]) && !($now[$row] ?? null)?->kind->isImportable()) {` → `if (!($now[$row] ?? null)?->kind->isImportable()) {` | `3ad97370812241ab5c69b7ac1132cba03e15b9182f3d700b9252c76bea37cb29` | `test_a_row_with_a_kept_intent_is_never_reclassified_s5r3` |
| F4 | in `external()`, the transient branch: `$needsProof = true;` → `$needsProof = false;` | `937ec23b4a9ee9b399dc8c9c00ce32b07631470c49bbe82a0ddf08ab90fb0316` | the two lock-proof tests |
| F5 | inside `if ($kind === 'fail') {`, before `return RunFailureReason::from($value);`, inserted: `$this->write($lease, fn (): bool => $this->rows->releaseWithResult($o, $p, $id, $run, $intent->intentId, RowWaitingReason::AuthorityDate, null, $entry), $fail);` (12-space indent) | `07a1718b16cd59126c89bbdf464e85a3ebb42a8cc849e33189abedf4eb6945ba` | `test_a_run_failing_refusal_keeps_the_intent_writes_no_result_and_stops_the_run` (D-498 (1)) |
| F6 | in `finish()`, the catch body (`if ($this->classifier->classify($e) === FailureClass::LockLost) { throw $e; }` and `$fail(RunFailureReason::OwnStoreFailure, $e);`) replaced by `throw $e;` | `6e51f1f79c60dade2f9f93f1b32fc699adaf51f08674d822baef9614aa34de4b` | `test_the_final_end_throwing_otherwise_records_one_own_store_failure_and_propagates_the_original` |

- **Disclosed process slip:** F1's revert first failed, because I searched for the original spacing. F2 was then planted on top of it, so that run was discarded. Both were restored, the clean hash re-verified (`sha256sum -c` all OK), and F2 re-run alone.
- **Planting by a replay script was refused by the permission system**, under the manual-editing rule for `app/`, so every fault was planted with the Edit tool.

## E. Architecture and regression
- **Architecture RED:** `OrganisationPersonRecordCallerTest` flagged the executor for naming `RecordPersonHandler` and `IssuePersonReferenceHandler`.
- **Architecture after:** `Tests: 489, Assertions: 2905, Errors: 72, Skipped: 1`, **0 failures**. The 72 are SQLSTATE 08006 (no connection): **not run, never "passed"**. The 2 new tests (the S5G-6 tripwire, the executor boundary) pass.
- **Organisation unit suite:** `OK (675 tests, 3330 assertions)` (617 before this slice, plus the 58 executor tests).
- **Organisation PostgreSQL directory:** `Tests: 229, Assertions: 926, Deprecations: 1` (unchanged; 5.3 adds no PostgreSQL test).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## F. Not done
- Slices 5.4–5.6:
  - 5.4: the executor is wired into `ExecuteAttestedImportHandler`, and the first PostgreSQL end-to-end pass runs;
  - 5.5: the report (R51-8).
- **R51-9 note:** a malformed E cannot be produced through the real S-3 handler, so no example test for it exists. The path is the `PersonEntry` constructor, under F12-4.
- **Slice 5.3 stops here for its independent review.**
