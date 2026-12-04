# Independent Principal Review: S-5 Step 5, Slice 5.3 (the import row executor)

*Commissioned by Session A on the Principal's instruction (2026-12-04: "yes, commission the slice 5.3 review"). Fresh-context, read-only review agent; the report was returned as text. Saved verbatim below; not committed; no finding acted on.*

---

Reviewer: independent, read-only. No repository file was edited, written or committed. Everything I built (fault copies, mutants, probe tests, logs) is under `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/1956815c-03b4-4dfa-880c-cf3ab6fd45f1/scratchpad/review53/`.

## 1. Scope and commit
- Worktree `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5`, branch `organisation/s5-thin-import-coordinator`, HEAD `fb9854db1511ac36c33a7bf4ebbde531110b2603`. Its parent is `271bbcc2c` (checked with `git worktree list` and `git log`).
- `git status --short` was empty before the review.
- The test runs regenerated `bootstrap/cache/services.php`. I restored exactly that file with `git -C <worktree> checkout -- bootstrap/cache/services.php`. `git status --short` was empty after the restore and HEAD is unchanged.

## 2. Sources
I read all the governing sources listed in the commission: the plan (Rev 1.4.1) §C.2–C.7, §E–§I, Progress and the "Slice 5.3 preparation" notes; parent §6.2 and §7; D-489, D-497, D-498 and D-500; the commit; evidence 31 and `SHA256SUMS`; guide 12 part 3; the collaborators; and the Membership `RefusalReason` and `ApplicationRefusal` enums. Nothing is missing.

I found two tensions in the sources. I report them and do not resolve them:
- **S-1 (plan, internal):** §C.2 item 1 says a kept-intent row "proceeds straight to step c". §C.2 item 6 (F12-1/F13-5) says steps a and b still run for every non-final row before c. The code follows F12-1 and parent §6.2 (a and b run, then the kept intent is resent). Evidence 31 does not mention the tension.
- **S-2 (plan, Progress):** two unticked lines remain, "Slices 5.4–5.6: NOT authorised" and the stale "Slices 5.3–5.6: NOT authorised". The second line contradicts the D-500 GO. It is in the main tree, outside this commit, and is documentation only.

## 3. File-by-file scope (commit `fb9854db1`, 10 paths)

| Path | Change | Covered by |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` | new | §H 5.3 |
| `app/Contexts/Organisation/Application/Import/ImportRunEndFailed.php` | new | §H 5.3 |
| `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | new | §H 5.3 |
| `tests/Architecture/OrganisationPersonRecordCallerTest.php` | edited | §H 5.3 |
| `tests/Architecture/OrganisationImportCallerTest.php` | edited | §H 5.3 |
| `tests/Architecture/OrganisationImportBoundaryTest.php` | edited | §H 5.3 |
| evidence 31 and `SHA256SUMS` | new / edited | §I |
| guide 12 and `00_index.md` | edited | §L and the Definition of Done |

There is no out-of-scope change: no provider, migration, Membership, Governance or Identity file.

## 4. Mapping tables, row by row
- **STEP_A (6 rows):** matches parent step a. The case "`already-recorded` with R null → b" is handled by the override at `ImportRowExecutor.php:262-264`. "`recorded` with no R → integrity" is an addition, disclosed as reading 1.
- **STEP_B (7 rows):** the parent's 5 rows plus `invalid-input → fail:integrity` (S5R-13). `store-unavailable` maps to `person-store-unavailable` and `concurrent-change` to `person-concurrent-change`; both are the §C.7 relabelings.
- **S4_DOMAIN (8 rows):** `membership_already_recorded → final:already-recorded`, `membership_held_different_facts → final:held`, and the six "unreachable" refusals → `fail:integrity`. All 8 strings exist in `RefusalReason`.
- **S4_APPLICATION (9 keys, all 9 `ApplicationRefusal` values):**
  - `not_authorised` has 6 sub-rows: `part-not-yet-in-effect` and `before-decision` → `wait:authority-date`; `conflicting-attestations` → `fail:conflicting-attestations`; the other three → `fail:attestation-contradicts-pre-check`.
  - `authority_undetermined` has 3 sub-rows: `boundary-not-closed` → `wait:authority-boundary`; the other two → `final:refused-authority-*`.
  - `concurrent_modification` and `record_time_unavailable` → `wait:membership-*`.
  - `idempotency_key_conflict` → `fail:idempotency-key-conflict` (S5P-1 relabeling).
  - The four "unreachable" refusals → `fail:integrity` (§C.7 relabeling).
- **Every authority string** exists in the Membership or Governance source.
- **`decision()`:** anything unlisted, including a missing or unknown authority reason, becomes `fail:unlisted-answer`. This is tested.
- **Closed sets:** every token names a value of `RowResult`, `RowWaitingReason` or `RunFailureReason`. This is tested.
- **Result: faithful, all rows.** No treatment (fail, wait or final) changes.

## 5. Release, fingerprint and re-validation
- **Release (D-498 (1)):**
  - `final:` and `wait:` S-4 refusals call `releaseWithResult` inside a single `protect` (`:317`).
  - `fail:` decisions return the reason before any write (`:312-313`): the intent is kept and no row result is written.
  - Appended maps to `recorded` with no release.
  - The S-4 transient → `membership-unavailable` (with `intent_id`, not released).
  - No exception path releases.
  - Conforms.
- **Fingerprint (D-498 (2), R52-6):**
  - A provisional intent is built with `record-attested:` + 64 zeros (`:329-333`).
  - `fingerprintOf(O, stored) === stored.recorderFingerprint` is asserted before every send, kept intents included (`:296-298`). A mismatch → `integrity` and nothing is sent.
  - The real adapter's `command()` omits `recorderFingerprint`, so the provisional and frozen fingerprints are equal in production too, by construction (`MembershipAttestedMembershipRecorder.php:56-77`).
  - The required pin of that equality is tested only against the test double (R53-4).
- **Re-validation:**
  - It runs once per run: one holdings read, one `latestResults` read and one `keptIntents` read.
  - Final rows are skipped (F11-9).
  - A kept intent is never reclassified (S5R-3).
  - `changed-since-attestation` is written with no intent and no E.
  - Only V's Importable rows are iterated, in V's order.
  - Conforms.

## 6. Exceptions, lock and end rules
- **External calls:** transient → the row waits and `needsProof` is set; LockLost → propagates; anything else → `unexpected-exception`.
- **Own-store reads and writes:** go through `own()` and map to `own-store-failure`, even when transient.
- **Lock proof:** a no-op `protect(static fn () => null)` runs before the next external call.
- **`$fail` closure:**
  - `end(failed)` succeeds or loses its CAS → the original propagates;
  - it throws something classified LockLost → a new `ImportLockLost(msg incl. secondary, 0, original)`;
  - it throws anything else → `ImportRunEndFailed(original, secondary)`.
- **`finish()`:** LockLost propagates; any other failure makes one `end(failed, own-store-failure)` attempt; a lost CAS returns `ended: false`.
- **`ImportRunEndFailed`:** `previous` is the original and `readonly endFailure` is the secondary.
- **Deviation:** exceptions raised while the new intent is built at c0 are recorded as `own-store-failure`, not `unexpected-exception` (R53-1).

## 7. Carried findings
| Finding | Status |
|---|---|
| R51-5 (writes inside `protect`) | Met |
| R51-5 (S-3, Identity and S-4 never inside `protect`) | Met by inspection, never tested (R53-2). `fingerprintOf`, the adapter's pure command build, does run inside `protect` (R53-6) |
| R51-6 | Met (`:193-195`, tested) |
| R51-9 | Met (`PersonEntry::fromString`, `:359-362`) |
| R52-1 | Met (tripwire passes) |
| R52-4 | Met |
| R52-6 | Met in code; its test pin is weak (R53-4) |

## 8. DDD boundaries
- The executor names no Identity, Membership or Governance type. I checked by inspection and the boundary test passes.
- Organisation only maps the answers; it decides no authority.
- No transaction wraps an external call.
- No general framework is introduced.
- Conforms.

## 9. The disclosed readings (evidence 31 §B)
1. **Contract violations → `integrity`:** fail-closed and inside the "unlisted fails the run" spirit of S5V-6. This is a reading, not a new business rule. None of the four cases is tested (R53-2).
2. **Blank name → absent:** faithful. Parent §5.1 line 141 says so explicitly.
3. **Reason-string precedence (authority, then application, then domain):** a storage choice with no treatment effect. It is tested for the authority and domain cases.
4. **Array return instead of `ImportExecutionResult`:** faithful to §H, because that type is a 5.4 file.

Undisclosed readings:
- **(a)** A `fail:` table outcome that is not an exception ends the run `failed` with no exception propagated. The final-end rule (one `end(failed, own-store-failure)` attempt) is also applied when an `end(failed, <table reason>)` throws. The plan states this rule only for `end(completed…)`. It is a reasonable extension but undisclosed. Observation.
- **(b)** The behaviour in R53-1.

## 10. Tests, test doubles and the property test
**Tests:** 39 methods, 38 named plus a data provider of 20 seeds, for 58 tests.

**ExecLock's reflection-based proof detection:**
- It treats a static closure with no captured variables as the proof.
- For the current code this cannot hide a defect: a changed proof shape would give a false RED, not a false GREEN.
- It is brittle and tied to how the code is written.

**ExecRowStore and ExecRecorder:**
- ExecRowStore refuses writes outside `protect`.
- Neither double checks that S-3, Identity or S-4 run outside `protect`. That leaves half of R51-5 unverified.

**Reviewer mutants** (scratch copies of `ImportRowExecutor.php`, loaded through a scratch bootstrap; the 6 planted faults were caught through the same mechanism, which shows it works). **All of these survive (58/58 green):**

| Mutant | Change |
|---|---|
| M1 | The step-a/b `fail:` branch (`tableResult` default) returns null, so S-3 `invalid-input`, `no-such-record` and unlisted outcomes silently skip the row |
| M2 | "a person answer with no E → integrity" check removed |
| M3 | A lost CAS on `releaseWithResult` is ignored |
| M6 | S-4 `record` wrapped in `protect` |
| M12 | S-3 `RecordPerson` wrapped in `protect` |
| M9 | Step-a/b waiting results carry the kept `intent_id` (against F12-1) |
| M10 | "issued with no R → integrity" check removed |
| M11 | The kept intent is ignored and freeze is always called; this is masked by the store double's first-writer-wins, so it is not a defect |
| M13 | When `end(failed)` loses its CAS, something other than the original propagates (F12-6 (a)) |

**Property test** (I instrumented a scratch copy):
- 120 runs: 65 `completed`, 39 `completed-with-waiting`, 16 `failed(unexpected-exception)`; 34 releases.
- **A lost lock occurred in 0 of 120 runs.** The proof only happens after a transient error followed by another external call in the same run. So the invariant "a lost lock never ends a run" was never exercised.
- "At most one kept intent" and "S-4 appends at most once" are guaranteed by the doubles themselves (freeze returns the kept intent; the recorder refuses a second key). They cannot fail whatever the executor does.
- No `fail:` S-4 answers and no own-store faults are ever generated.
- Not vacuous: "exception never releases", "final never re-judged", "exactly one end in an allowed state", and convergence.

## 11. Reproducibility

| Command | Exit | Tests | Assertions | Notes |
|---|---|---|---|---|
| executor unit test | 0 | 58 | 1876 | matches evidence |
| Organisation unit directory | 0 | 675 | 3330 | matches evidence |
| `--testsuite Architecture` | 2 | 489 | 2905 | 72 errors, all `SQLSTATE[08006]` (counted: 72 of 72), **not run, not passed**; 0 failures; 1 skipped; 4 deprecations and 5 PHPUnit deprecations (not in evidence, immaterial) |
| the three edited architecture tests (filtered) | 0 | 3 | 4 | pass |
| PostgreSQL harness, `tests/Feature/Contexts/Organisation` (pinned postgres:15 digest, server 15.19, `commit: fb9854db1`) | 0 | 229 | 926 | 1 deprecation; matches evidence; evidence dir `.../review53/pg1` |

RED (58 tests: 36 errors, 22 failures) is accepted from the evidence, not reproduced.

## 12. Fault and hash verification
- **Hashes:** `sha256sum` of all 6 files matches evidence §A exactly. `sha256sum -c SHA256SUMS` reports every entry OK.
- **Faults F1–F6:** I applied each recorded diff to a scratch copy outside the repository.
  - All six SHA-256 values match evidence §D exactly. **Reproduced.**
  - I ran the unit test against each fault through a scratch bootstrap:
    - F1 → the fingerprint test;
    - F2 → the two own-store tests;
    - F3 → the S5R-3 test;
    - F4 → the two lock-proof tests;
    - F5 → the D-498 (1) test;
    - F6 → the final-end test.
  - Each fault is caught by exactly the tests evidence 31 names. **Reproduced.**
  - The unmodified scratch copy passes 58/58.

## 13. Findings

**R53-1 MAJOR — exceptions while the intent is built are recorded as `own-store-failure`, against F12-4 and §C.7**
- **Where:** `ImportRowExecutor.php:292-293`. `newIntent()` is evaluated inside the closure passed to `write()` → `own()` (`:402-411`).
- **Requirement:** §C.7 says `unexpected-exception` covers "one raised inside the import executor's own code, e.g. a Domain `RowIntent` constructor refusing a value (F12-4)". §F says the same, and D-498 (4) restates F12-4.
- **Evidence:**
  - Scratch probe: a citation with a padded reference makes `RowIntent` throw `InvalidArgumentException`. The run ends `failed, own-store-failure`.
  - An exception from the adapter's `fingerprintOf` also ends `own-store-failure`. The crash-window-b test does not assert the reason.
  - Evidence 31 §B claims "anything else, including the executor's own code → unexpected-exception". That claim is inaccurate for this path.
- **Consequence:** the run still fails closed, the exception propagates and no intent is frozen. Only the persisted run reason is wrong, which misleads diagnosis.
- **Blocks?** Not acceptance with a condition.
- **Disposition:** a small authorised fix plus a test: build the intent and its fingerprint before `write()`, outside `own()`.

**R53-2 MAJOR — required behaviour is untested, though the code is correct by inspection**
- **Evidence:** mutants M1, M2, M3, M6, M9, M10, M12 and M13 all survive.
- **Requirements:**
  - §G "S5R-13: step b `invalid-input` → failed(integrity)" is pinned only as table data; no test runs the step-a/b fail path.
  - §G F11-6 (F14-1) requires the second-attempt outcomes success, lost CAS, `ImportLockLost` and otherwise to be tested for the final end; only success is.
  - §G F12-6 requires "the second `end(failed)` losing its CAS → the original propagates"; it is untested.
  - The R51-5 "never inside `protect`" half is untested.
  - Disclosed reading 1 (all four cases) is untested.
  - F12-1 "no `intent_id` at a/b" with a kept intent is untested.
- **Consequence:** a regression on these paths would go undetected, and 5.4 will build on them.
- **Blocks?** Not acceptance with a condition.
- **Disposition:** a test-only follow-up. The doubles should fail when S-3 or S-4 is called inside `protect`.

**R53-3 MINOR — the property test's lost-lock invariant was never exercised, and two invariants are guaranteed by the doubles**
- **Requirement:** D-498 (3).
- **Evidence:** 0 lock losses in 120 runs. The two invariants are structural in `ExecRowStore::freeze` and `ExecRecorder::record`. No `fail:` answers and no own-store faults are generated. Evidence 31 presents all six invariants as checked without saying this.
- **Disposition:** make the lost-lock path actually occur (e.g. lose the lock on any `protect` with some probability), add `fail:` answers and own-store faults, and disclose what each invariant actually proves.

**R53-4 MINOR — the D-498 (2) pin is tested only against the double**
- **Where:** `test_the_frozen_intent_…` uses `ExecRecorder`, whose fingerprint excludes `recorderFingerprint` by its own definition.
- **Evidence:** the real adapter's equality holds by construction (§5), but no test pins it.
- **Disposition:** a test-only follow-up: call the real adapter's `fingerprintOf` on a provisional and a frozen intent. This needs no change to slice 5.2.

**R53-5 OBSERVATION — S5V-3 is tested only for the recording date**
- A kept intent's citation and importer governing a later run that cites another agreeing part or names another importer is not tested.
- M11 shows the store double masks the executor's own preference for the kept intent.

**R53-6 OBSERVATION — the adapter's `fingerprintOf` runs inside `protect`**
- It is pure (it builds Membership's command and hashes it; no I/O), so this is not an S-4 call in the R51-5 sense.
- It does put Membership code inside the lock-protected write, and it feeds R53-1.

**R53-7 OBSERVATION — catching by type and classifying by chain can disagree**
- `execute()` catches `ImportLockLost` by its type, while `own()`, `external()` and `finish()` classify by the exception chain.
- An exception that wraps an `ImportLockLost` would be rethrown by `own()` and then reach the generic catch, which attempts an `end`.
- I found no producer of such an exception today, so this is latent only.

**R53-8 OBSERVATION — undisclosed reading (a) in §9, and the plan tensions S-1 and S-2 in §2.**

**R53-9 OBSERVATION — evidence 31 §B states the c0 path as `unexpected-exception`** (see R53-1). The evidence omits the deprecation counts. The rest of the evidence is accurate as far as I reproduced it.

## 14. Verdict
**ACCEPT WITH CONDITIONS.**
- The mapping tables, the release, fingerprint and re-validation rules, the lock and end rules, the scope and the DDD boundaries conform.
- All the claimed evidence I reproduced matches: hashes, faults, unit, Architecture and PostgreSQL counts.
- There is one rule deviation (R53-1, the stored reason only; it still fails closed) and material test gaps (R53-2).
- I found no BLOCKER.

## 15. Conditions (for the Principal's decision; I add no business rule)
- **C1 (R53-1):** an authorised, minimal production fix so that a c0 build failure (from `RowIntent` or `fingerprintOf`) is recorded as `unexpected-exception`, with a test.
- **C2 (R53-2):** test-only additions that kill M1, M2, M3, M6, M9, M10, M12 and M13, including the F11-6 and F12-6 second-attempt cases, plus the full SHA-256 evidence.
- **C3 (R53-3, R53-4):** strengthen the property test and pin the real adapter's provisional-equals-frozen fingerprint; state truthfully in the evidence what each invariant proves.
- **Recommended timing:** C1 and C2 before slice 5.4 builds on the executor. C3 may go with them or into 5.6.
- **Not conditions:** the observations, including the plan tensions S-1 and S-2, which are for the record.

## 16. Slice 5.4 authorisation
**Slice 5.4 remains unauthorised.** This review authorises nothing. Slices 5.4–5.6, merge, push, deployment and production use remain NOT authorised under D-500. Any fix under C1–C3 also needs its own go from the Principal.
