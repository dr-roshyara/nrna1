# PBDIGIT-433 S-5, Step 5 as a whole: independent review (gate S5G-9)

- **Commissioned by:** Session A, after slice 5.6 (D-510), 2026-12-07.
- **Reviewer:** an independent, read-only subagent that did not write any of Step 5.
- **Object:** worktree `nrna1-s5`, `674c1e241..9a7367452` (15 commits).
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
No BLOCKER and no MAJOR finding. The parts fit together:
- the handler hands over to the executor in the same lock;
- the recorder's fingerprint matches the executor's check;
- every result written at step c carries its `intent_id`, as the report's precedence assumes;
- run states and report states agree, except one case disclosed as unreachable (R5X-7).

The conditions are corrections to the records, plus test-only carry-overs that the Step 6–8 plans should name. None needs a production change now.

## Facts checked
- `674c1e241` is an ancestor of `9a7367452` (Step 4 closed, D-487).
- **Unit:** Organisation `OK (709, 4270)`; Import `OK (547, 3806)`. Both match evidence 38.
- **Checksums:** `sha256sum -c SHA256SUMS`: 38 lines OK.
- **Hashes:** the production hashes match evidence 38 §B.2 (executor `550e5949…`, `ImportIdentifiers` `aad8c236…`).
- **Worktree:** `bootstrap/cache/services.php` unchanged; the worktree is clean.
- **Not re-run by the reviewer:** PostgreSQL (234/981; 815 with 15 failures) and the Architecture suite.

**1. Scope:**
- All 24 production files are under `app/Contexts/Organisation/`; there is no Membership, Governance or Identity file and no R3 path.
- Every file is in §H or in an admitted extension:
  - `Ports/StoredRowIntent` and `Ports/RowResultRecord` (the Principal, 2026-12-03, "Add 2 record types");
  - the CASCADE edits ("Edit both to CASCADE");
  - D-495, D-501 C2, D-504 G-1 and G-2, D-507.
- The provider adds only the two bindings, and `published-language.json` adds exactly the five S5G-1 types.

**2. One import traced end to end:**
1. **Handler** (`ExecuteAttestedImportHandler.php:60-84`): a single `underLock` → `open(Running)` (:80) → `execute(…)` (:81) → `withLock` (S5G-3).
2. **Executor `run`** (:212-266):
   - it checks that the lease, stored package and cited part name one package;
   - it reads the latest results, the kept intents and the holdings once, through `own()`, then re-validates;
   - a kept intent bypasses reclassification (:240), and a final row is skipped (:237).
3. **Executor `executeRow`** (:269-339):
   - step a, then b if R is null, then c0 (a kept intent governs; otherwise build outside `protect` and freeze), then the fingerprint check before every send (:315), then c, then d;
   - `recorded` and the step-c waits carry `intentId`;
   - row-result refusals go through `releaseWithResult` (the result carries the released intent);
   - `fail:` keeps the intent and writes no result;
   - results at a and b and `changed-since-attestation` carry no intent.

   This matches §C.6 and the report's precedence 1 (`ImportReport.php:87`).
4. **The adapter's `fingerprintOf`** is S-4's `fingerprint()` of the command `record()` sends. The provisional path is pinned against the real adapter (`ImportRowExecutorTest.php:876`).
5. **The run's end states** are what the report shows from the stored runs.

## Findings
| Id | Severity | Finding | Proposed |
|---|---|---|---|
| R5X-1 | MINOR | The lock-loss rule of the final `end` rests on two property seeds. The dedicated test (`ImportRowExecutorTest.php:572-583`) cannot detect a violation: `ExecLock::$loseOnEnd` makes every later `end` lose the lock too, so the forbidden second `end` is never recorded. The replayed `finish()` mutant (`01bd6b67…`) passes that test (`OK (1, 1)`) and is killed only by seeds 23 and 701. Evidence 38 B.3's "no dedicated unit test" is inaccurate (one exists, but it is too weak); its conclusion is confirmed. | Step 8: assert one `end` call, and that the propagated exception is the very lock-loss instance. |
| R5X-2 | MINOR | Three own-store operations have no failure test: the `keptIntents` read and the holdings read (:222-223), and the `freeze` write and re-read (:311). A scratch mutant moving them out of `own()`/`write()` (`eca97270…`) gives `OK (547, 3806)`: it survives. The run still fails closed, but as `unexpected-exception`, not `own-store-failure`. | Step 8, test-only. |
| R5X-3 | MINOR (evidence overclaim) | Evidence 38 B.2 calls "step b keyed on the outcome name" an equivalent mutant and does not plant it. Its natural form, `if ($a->outcome === PersonCommandOutcome::RecordedReferencePending)` (`840ab9ac…`), is **killed**: 7 errors, among them `test_identity_unavailable_waits_with_e_and_a_re_run_issues_the_reference` and `test_crash_window_a_after_s3_committed_the_record`. The equivalence holds only for `$decision === 'issue-reference'`. | Correct the record (a corrective evidence file). |
| R5X-4 | OBSERVATION | Evidence 38 §C omits R53-5 … R53-9 (kept on record by D-501 (3)). Two are live:<br>• **R53-5:** S5V-3 is tested only for the recording date; there is no test with another citation or importer.<br>• **R53-7:** `execute()` catches `ImportLockLost` by its type (:201), while `own()`, `external()` and `finish()` classify by the exception chain. An exception wrapping an `ImportLockLost` would reach the generic catch, which attempts an `end` after a lost lock. No producer exists today. | List them in the corrective evidence; carry R53-7 to Step 6 or 8. |
| R5X-5 | OBSERVATION | The re-validation reason can violate the results' `reason` CHECK. `:241-242` writes `$now[$row]?->reason` with `changed-since-attestation`; `RegisterValidation` produces `invalid-shape:startDate` and similar, which fail `^[a-z][a-z0-9_-]{0,63}$` (migration 500600 :92). It is reachable only if a row Importable at attestation later fails a shape rule, which needs a validation-code change. The effect is fail-closed, but the package is then blocked on every re-run. Untested. | Step 8: normalise the reason, or pin the reachable reasons. |
| R5X-6 | OBSERVATION | A plan gap: when a table-driven run failure's `end(failed, <reason>)` itself throws, the second attempt is `end(failed, own-store-failure)` and the end's exception propagates, so the original reason (e.g. `integrity`) is lost. §C.2 item 6 does not define this case. Untested. | A Step 8 test and a plan note. |
| R5X-7 | OBSERVATION | The run-end predicate (every latest result final) and the report's (a kept intent unreferenced → `outcome-unknown`) diverge only if a kept-intent row gets a final result at a or b. That is unreachable per F13-5, on inspection of `RecordPersonHandler` only. | Step 7 crash-recovery tests, including a person record removed between runs. |
| R5X-8 | OBSERVATION | `ImportExecutionResult::$state` is the attempted state, also when `ended` is false. Documented. | — |
| R5X-9 | OBSERVATION | No slice owns these integration paths on PostgreSQL:<br>• the resend of a kept intent through the real adapter and S-4 (crash windows c and d);<br>• an S-4 refusal through the whole handler;<br>• a run-failing S-4 path end to end;<br>• two packages of one organisation;<br>• two-organisation isolation end to end.<br>§A puts these in parent steps 6–8. | Steps 7–8. |

## §F coverage (implementation → test)
- **Covered:**
  - the fingerprint mismatch (:315 → test :455);
  - the end CAS lost (:461 → :600; handler :370);
  - a lost lock at `open` (handler :80 → :321);
  - a later lost lock → no `end` (→ :484 and the property test; :572 is weak);
  - `end(failed)` lock-loss and other failures (→ :531, :845, :515, :860);
  - the second end losing its CAS (→ :829, :814);
  - the executor's own exceptions (→ :607, :720, :633);
  - a transient external error (→ :470, :354, :798, :484);
  - a kept intent resent and not reclassified (→ :330);
  - a final row not re-judged (→ :342);
  - the final end throwing otherwise (→ :585 and others);
  - step b `invalid-input` (table pin :188).
- **Gaps:**
  - S5V-3 with another citation or importer (R53-5);
  - `freeze` returning another writer's intent (store level only);
  - the `freeze` write failure, the holdings read and the `keptIntents` read (R5X-2).

## S5G gates
| Gate | Status (the reviewer's check) |
|---|---|
| S5G-1 | Met: +5 published-language types; the ratchet not re-run |
| S5G-2 | Met: the pass's single `today` (handler :78/:81, executor :310/:348; tests at handler :356, :381 and executor :395, :687) |
| S5G-3 | Met: the release in the call result only |
| S5G-4 | Present in `MembershipAttestedMembershipRecorderPostgresTest`; not re-run |
| S5G-5 | Migration 500600 as in §D; code read, PostgreSQL not re-run |
| S5G-6 | Both tripwires present; not re-run |
| S5G-7 | Met, with the admitted extensions |
| S5G-8 | Met in evidence 38; base hashes and the `finish()` mutant reproduced |
| S5G-9 | Per-slice reviews and verifications exist for 5.1–5.5; this is the whole-step review |

## Overclaims in evidence 38
1. **B.2:** "step b keyed on the outcome name" is not equivalent in its natural form; it is killed (R5X-3).
2. **B.3:** a dedicated test exists but is too weak (R5X-1).
3. **§C:** the list of observations omits R53-5 … R53-9 (R5X-4).
4. **B.2 maps "a step wrapped in a transaction" to M6/M12:** those detect calls inside `protect`, not a plain transaction around S-4. A partial mapping.
5. **Not verified by the reviewer:**
   - the 5.4 H3/M2 mapping;
   - the remaining B.1 statuses;
   - every PostgreSQL and Architecture count;
   - the other seven B.2 mutants.

## What Steps 6–8 must cover
- **Step 6 (guards):** R53-7 (a chain-based `ImportLockLost` catch, or a guard against wrapping it); the parent tripwires.
- **Step 7 (PostgreSQL races and crash recovery):**
  - crash windows a–d on PostgreSQL, through the real adapter and S-4;
  - an S-4 refusal through the handler (authority-date, then a later day → recorded);
  - a run-failing refusal end to end;
  - the two-connection race (S5R-11);
  - two packages of one organisation;
  - two-organisation isolation;
  - R5X-7;
  - PBDIGIT-443, if wanted.
- **Step 8 (faults and regression):**
  - R5X-1, R5X-2, R5X-5, R5X-6, R53-5;
  - planting the plan faults Step 5 did not plant: a plain transaction around S-4, a contact on an existing record, the run end without CAS, the executor naming an Identity type.

## Matters for the Principal
1. **Recommended conditions:**
   - a corrective evidence file for R5X-3, R5X-4 and the B.3 wording;
   - naming R5X-1, -2, -5, -6, -7 and -9 as carry-overs in the Step 6–8 plans.
2. Whether the R5X-5 latent reason/CHECK block is accepted until Step 8.
3. Whether R5X-1 (only property seeds protect the rule) is acceptable as it stands. The reviewer recommends a dedicated test in Step 8, not now.
4. Nothing here implies anything about Steps 6–9, S-5's acceptance, merge, push or production use.
