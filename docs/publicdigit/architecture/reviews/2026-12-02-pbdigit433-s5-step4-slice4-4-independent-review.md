> Independent, read-only review of Slice 4.4 by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. It accepts and authorises nothing.

# Independent review: PBDIGIT-433 S-5 Step 4, Slice 4.4 (ExecuteAttestedImport, its handler, PreCheckResult, RegisterPackage::isPackageId)

Reviewer: independent, read-only, adversarial. Commissioned by the Principal. I did not write this code.

## 1. Executive verdict

**ACCEPT WITH CONDITIONS.**

- I found no BLOCKER and no MAJOR.
- The production code matches plan Rev 2.3 §C steps 1–8, D-482 and R42-5 (VERIFIED).
- Every authorised rerun passed and reproduced the evidence counts exactly (VERIFIED).
- The conditions concern evidence and test completeness, not code:
  - **F-1 (MINOR):** the PostgreSQL end-to-end set leaves out refusals that can be staged, and evidence 24 does not justify the omission.
  - **F-2 (MINOR):** evidence 24 does not describe each planted fault's code change, so K3's count of 4 can only be reconciled by assuming one particular form of the fault.
- Everything else is OBSERVATION.

## 2. Scope, branch, commits, worktree and index state

**Branch and commits:**
- Branch `organisation/s5-thin-import-coordinator`, HEAD `930cfc2d2`, parent `14d905870` (VERIFIED).
- Main-tree records: `c400c472c` (D-482) and `60d23939f` (VERIFIED, present).

**Worktree before:** clean, index empty.
**Worktree after:** only ` M bootstrap/cache/services.php`, rewritten by the test runs. I did not restore it, as instructed. Index empty.

**Main tree before:** 56 uncommitted entries, index empty, HEAD `60d23939f`.
**Main tree after:** 45 entries, index empty, HEAD `837cb7a56`, a knowledgeos commit by another session. The change came from concurrent sessions, not from me. I wrote nothing in either tree.

**Changed files in `14d905870..930cfc2d2`** (10; VERIFIED):
- Application/Import: `ExecuteAttestedImport.php`, `ExecuteAttestedImportHandler.php`, `PreCheckResult.php` (new)
- Domain/Import: `RegisterPackage.php`, which adds `isPackageId` (+10 lines) and nothing else; `submit` and `ID` are unchanged
- `developer_guide/organisation/11_s5_step4_attestation_prechecks.md`
- evidence `24-step4-slice4-4-command-and-handler.md` and `SHA256SUMS` (+1 line)
- tests: `ExecuteAttestedImportTest`, `ExecuteAttestedImportHandlerTest` (unit), `ExecuteAttestedImportPostgresTest` (feature)

**Scope checks (all VERIFIED by diff):**
- No Infrastructure, provider, migration, published-language, Governance, Membership or Identity file changed.
- No Step 5 code: no execution, intents, S-4 or Membership calls.
- Slice 4.1–4.3 classes are unchanged.
- The files match the G7 list and parent §10:
  - `ExecuteAttestedImport(+Handler)` is named in §10;
  - `PreCheckResult` is in the G7 list;
  - the `RegisterPackage` edit is the disclosed accepted-file edit.
- No production caller: `ExecuteAttestedImport` is referenced only by its own two files under `app/`, and nothing in `routes/` (D-455).

## 3. The command (VERIFIED)

- `ExecuteAttestedImport.php:34–37`: `RegisterPackage::isPackageId($package)` runs first, then `new RunInputs($importer, $resolutionRef, $partRef)`.
  - Both throw `\InvalidArgumentException` in the constructor, so a malformed command never exists and cannot reach a lock.
- `isPackageId` uses the same `self::ID` constant (`'/^[A-Za-z0-9._-]{1,64}$/D'`) as `submit`. `"pkg\n"` is refused (`/D`) and is tested as a data set.
- The agreement test with `submit` covers all 7 malformed ids.
- A well-formed, never-submitted id is a valid command (`'pkg-never'` test). In the handler it leads to `package-unknown`, unrecorded (unit and PostgreSQL) — G5.
- D-460 (c):
  - the citation is plain strings;
  - the importer is an already-built `ActorId`;
  - no Governance type is imported.
- The run-input rule is applied through `RunInputs` (its single PHP home), not re-implemented.

## 4. The handler (VERIFIED against plan §C steps 1–8)

`ExecuteAttestedImportHandler.php`:
- **Step 1, lines 53–58:** `underLock`. If the lock is not acquired → `PreCheckResult::runInProgress()`, and the body never runs (nothing read or written). Stale runs are marked by `underLock` through `protect`; the count is passed on via `withInterrupted`.
- **Step 2, lines 63–71:**
  - `find` is the only call inside `try { } catch (ImportStoreIntegrityFailure)`; that catch → recorded `package-integrity`;
  - null → `packageUnknown()`, unrecorded;
  - `IsoDate::parse` null → recorded `package-integrity` before any Governance read.
- **Steps 3–5, lines 74–92:** C-1 read → `citedPart`; GB-4 read → `packageAttestations`; `calendar->today` called once → `dates`. Each read happens only after the earlier stage passed, so the early stop holds.
- **Step 6, lines 95–98:** `refuse()` → `lifecycle->open($lease, RunState::Refused, $reason->value, $command->inputs)`. `ImportRunLifecycle::open` routes it through `protect`. Only the reason string is stored.
- **Step 7, line 92:** pass → `PreCheckResult::passed($cited, today)`. No `open`, so no run (G3).
- **Step 8: propagation.**
  - No other catch exists, so every other exception propagates.
  - `underLock`'s `finally` releases the lock.
  - No retry loop.

**Transactions and Governance reads:**
- Reads run in the `underLock` body, outside any `protect`.
- The stale-marking `protect` commits before the body runs.
- No Governance read happens inside `protect`.

**No business rule duplicated:**
- All comparisons and date rules are in `ImportPreChecks`.
- The handler only re-converts `LocalDateAnswer` → `CalendarDate` for the passed result (line 92), which mirrors the conversion in `ImportPreChecks::dates`. This is minor duplication of a conversion, not a rule (O-4).

**Handover to Step 5:**
- The pass is produced inside the lock body (`preCheck` returns inside the closure).
- Step 5 can replace the `return passed(...)` with its continuation in the same body and lease, and its first `open(Running, inputs)` goes through `protect`, which proves the lock again.
- So the handover described in the plan is still possible.

## 5. R42-5 (both hand-offs)

**Code (VERIFIED):**
- Line 80: `$cited = $answer->part` straight after a passing C-1 stage.
- The same variable goes to `packageAttestations` (line 82) and `dates` (line 88), and into `passed` (line 92).
- The `?? throw` on line 80 is unreachable, because `citedPart` returns a mismatch when `part === null`.

**Do the two tests really detect substitution? Yes, verified by reasoning on the test fixtures.**
- **GB-4 hand-off** (`test_r42_5_gb4_is_given_the_c1_part…`):
  - GB-4 lists a part with the same citation but another snapshot fingerprint. Given the C-1 part, GB-4 refuses with `conflicting-attestations`.
  - A handler that takes the listed or first part, or one looked up by citation, compares that part with itself, so GB-4 passes. The dates of the listed part (effective 2026-11-21) then also pass, so the outcome changes to `passed`.
- **Date hand-off** (`test_r42_5_the_date_check…`):
  - The listed part has the same six fields but is effective 2099. Given the C-1 part, the dates pass; given the listed part, they refuse.
  - `assertSame($c1, $result->attested)` pins the instance handed on.
- **A re-read of C-1** is caught by the exact `['C-1','GB-4']` call assertions (pass test, outside-`protect` test).

**Remaining substitution paths not detected (O-1, OBSERVATION):**
- A part rebuilt to be value-equal to the C-1 part (for example `AttestedPart::of(...)` from C-1's own fields) cannot be told apart at the GB-4 or date hand-off: `ImportPreChecks` is `final readonly` and the outcome is identical.
- On the pass path the instance check would catch a rebuilt part only if the rebuilt part reached `passed`.
- A part rebuilt from the stored package plus the citation has no source for its dates other than C-1 or GB-4, so it falls into the cases above.
- The remaining gap therefore cannot change any outcome. I judge the invariant adequately pinned.

## 6. PreCheckResult (VERIFIED)

- **Outcomes:** `run-in-progress`, `package-unknown`, `refused(reason, run)`, `pre-checks-passed(attested, today)`.
- **Fields:** `outcome`, `refusal`, `run`, `attested`, `today`, `interrupted`.
- **`retryable()`:** `run-in-progress` → true; `refused` → `PreCheckRefusal::retryable()`; otherwise false. It is derived; nothing stores it. The table is unchanged from plan §C.
- **Status:** an interim, non-published Application type. It is not in `Application/Published` and has no published-language entry, and the ratchet is unchanged (VERIFIED via `ArchitectureRatchetTest` OK).
- **O-2 (OBSERVATION):**
  - `LockedRun::$release` (the verified `LockRelease`) is dropped by the handler and not exposed in `PreCheckResult`.
  - No plan requirement asks for it, and every write is proved through `protect`, so this has no correctness effect.
  - Worth deciding before the Step 5 report (§6.8).

## 7. Test sufficiency against plan §G

**Present (VERIFIED by reading):**
- **Command-level, no lock:** malformed package and `' '` citation → `acquire` count 0, nothing written.
- **Package ids:** the 7 malformed ids, the agreement with `submit`, and the well-formed set.
- **Run-in-progress:** nothing read or written.
- **Package-unknown:** after the lock, unrecorded.
- **Package-integrity:** from `find` and from an unparseable date, with C-1 never read.
- **Early stop:** after C-1 and after GB-4.
- **Order across groups:**
  - integrity before C-1 unknown;
  - C-1 before GB-4;
  - calendar before failing dates.
  - The case "reference date in the future vs effective date in the future" is a single-stage order, pinned in `ImportPreChecksTest:240` (slice 4.2), not in the handler test (O-3).
- **`today` once:** on a pass and on a date refusal.
- **Each exception by name**, each with no run and the lock released:
  - `ImportStoreUnavailable`;
  - `NotTheRoutedOrganisation` from C-1, GB-4 and today;
  - Governance's own `\InvalidArgumentException`;
  - `AttestationAnswerUnexpected`;
  - an out-of-range day.
- **Rejected refused-run write:** `ImportStoreUnavailable` and `ImportStoreIntegrityFailure`, each propagating as the same object.
- **Lock lost before the write:** `ImportLockLost`, nothing recorded.
- **Reads outside `protect`:** only `interrupt` and `open` are protected.
- **Stale count reported.**

**The one-shot rejection in the fake run store:** legitimate and necessary.
- With a repeating rejection, a widened catch that tried to write `package-integrity` would rethrow the same object, and `assertSame` could not see the difference (K7).
- It changes only the test's power to detect, not production code.

**The reflection-built impossible `RegisterPackage`:** legitimate.
- The branch is unreachable through `submit` and the fingerprinted store. The plan requires it to be "tested with a fake store".
- Construction is confined to the test, and evidence 24 §G discloses it.

**Gaps:**
- **F-1 (MINOR):** PostgreSQL end to end covers:
  - the pass;
  - `attestation-mismatch` (×2);
  - `conflicting-attestations`;
  - `attestation-not-yet-in-effect`;
  - `no-organisation-today`;
  - tamper → `package-integrity`;
  - `package-unknown`;
  - concurrent attempt;
  - stale run.

  Not staged, and not explained in evidence 24:
  - `attestation-unavailable` and `attestation-unreadable`, which can be staged with the D-474 clarification 3 techniques already used in `GovernanceAttestationReadsPostgresTest`;
  - `reference-date-in-future`, which can be staged by submitting a package with a future reference date (`submit` only checks ISO format).

  `calendar-unavailable` is reasonably excluded.
- **O-3:** the command-level matrix exercises a subset of the [PHP] values (`' '`, `''`, `"\t"`, `"a\0b"`, `"\xFF"`; importer `"\f"`), not every value in every position. The full matrix is in `RunInputsTest` (54 tests), which the command uses directly, and "acquire never called" holds by construction for any constructor exception.
- **O-5:** the "concurrent" PostgreSQL case is a same-session re-acquire, not a second process. Evidence 24 §G discloses this, and cross-process exclusion is proved in `PostgresImportRunLockTest`.

## 8. Planted faults K1–K10 (by reasoning only; nothing replanted)

The counts and the hash claims are from the evidence. Hashes before and after: the current production hashes `f2bdfa9f8fbb47a0` and `f534dfdebfdc2dd4` match evidence §A/§E (VERIFIED). The before/after equality during planting is from the evidence only.

| Fault | Test that must fail, and why | Reported count | Assessment |
|---|---|---|---|
| K1 (package check skipped) | 7 malformed-id sets: no exception, `RunInputs` does not check the package. `never_reaches_the_lock`: `'pkg/1'` handled to a pass, so `fail()` | 7 + 1 | consistent (inferred) |
| K2 (package validation moved into the handler) | the constructor no longer throws for `'pkg/1'`; `acquire` = 1, so `[0, []]` fails | 1 | consistent (inferred) |
| K3 (eager GB-4) | 4 failures fits only if GB-4 is read **before** the C-1 read: the C-1 early-stop, GB-4 early-stop, pass and outside-`protect` tests all assert the call order exactly. A GB-4 read placed after C-1 but before its decision would fail only the C-1 early-stop test (1) | 4 | consistent only under that form; **the form is not stated** (F-2) |
| K4 (listed part to GB-4) | R42-5 GB-4 test passes instead of refusing; the date test is unaffected (GB-4 passes, dates still use C-1) | 1 | consistent (inferred) |
| K5 (listed part to dates) | R42-5 date test refuses; the GB-4 test refuses earlier, unaffected | 1 | consistent (inferred) |
| K6 (`today` twice) | pass test sees clock calls = 2; the date-refusal path returns before the second read | 1 | consistent (inferred) |
| K7 (integrity catch widened) | rejected-write test: the one-shot second `open` succeeds, giving refused `package-integrity`, so "swallowed" fails | 1 | consistent; depends on the one-shot fake (inferred) |
| K8 (pass opens `running`) | pass test sees `opened` ≠ []; the other pass tests do not assert `opened` | 1 | consistent (inferred) |
| K9 (`package-unknown` recorded) | package-unknown test sees `opened` ≠ [] | 1 | consistent (inferred) |
| K10 (default reference date) | unparseable-date test expects a refusal | 1 | consistent (inferred) |

**The two faults declared "not planted":**
- **A Governance read inside `protect`:** the reason holds (VERIFIED). The handler can reach `protect` only through `ImportRunLifecycle::open`, which takes no closure. The fake reads tag `:INSIDE-PROTECT`, and the exact call-list assertions would catch one.
- **A refused run without inputs:** unrepresentable, because `RunInputs` is a mandatory, non-nullable parameter (VERIFIED). A neighbouring fault, wrong or swapped inputs, is caught by `assertRefusedAndRecorded`'s value check and the PostgreSQL row check (inferred).

## 9. Reruns (VERIFIED, run by me)

**Environment:** PHP 8.5.11, PHPUnit 11.5.58.

**Unit** (`--no-configuration --bootstrap vendor/autoload.php`):

| Test | Result |
|---|---|
| `ExecuteAttestedImportTest` | OK (18, 36) |
| `ExecuteAttestedImportHandlerTest` | OK (19, 103) |
| `ImportPreChecksTest` | OK (35, 60) |
| `RunInputsTest` | OK (54, 84) |
| `ImportRunLifecycleTest` | OK (9, 22) |
| `tests/Unit/Contexts/Organisation` | OK (569, 1225) |

All passed; 0 failed, 0 errors, 0 skipped.

**Architecture:**

| Test | Result |
|---|---|
| `ArchitectureRatchetTest` | OK (20, 1370) |
| `OrganisationImportBoundaryTest` | OK (5, 12) |
| `OrganisationImportCallerTest` | OK (13, 13) |
| `OrganisationMigrationSetTest` | OK (4, 29) |

All passed. The full Architecture suite was not run (optional).

**PostgreSQL (isolated harness):**
- Image `docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`, server 15.19 (Debian 15.19-1.pgdg13+2), commit `930cfc2d2`, guard confirmed.
- `ExecuteAttestedImportPostgresTest`: exit 0, Tests 10, Assertions 66, Deprecations 1. Passed; 0 failed, 0 errors, 0 skipped.
- `tests/Feature/Contexts/Organisation`: exit 0, Tests 195, Assertions 733, Deprecations 1. Passed; 0 failed, 0 errors, 0 skipped.
- The deprecation is the known pre-existing one; its attribution was not re-observed by me.
- Harness output is under the review44 scratchpad (`pg-e2e/`, `pg-org/`).

**Not run:**
- the full default suite (a 4.5 requirement);
- the F3 suites (not required: no migration or Governance change).

## 10. Evidence, guide and records

**Evidence 24:**
- VERIFIED:
  - file list and kinds;
  - production hash prefixes (all 4 match);
  - `SHA256SUMS` (24 lines, all OK, including evidence 24 `e1d1e6cd…`);
  - test counts 18 and 19, and all GREEN and regression counts I reran;
  - "no provider change": autowiring works, proved by the PostgreSQL run resolving the handler from the container;
  - "no other production file";
  - the §G disclosures.
- NOT VERIFIED (historical): the RED outputs (§C), the Architecture full-suite figure (487 tests, 72 × 08006), and the K-fault outputs.
- F-2: the fault changes are named but not shown as diffs.

**Guide 11, section 4.4:**
- The "How it works" snippet is verbatim from the handler (VERIFIED); `$stored`, `$lease` and `$command` are method-scope values in the abridged excerpt.
- The "How to use" snippet uses an unbound `$organisation` (O-6, cosmetic; compare the earlier R42-1 practice).
- No invented API: `isRefused`, `refusal`, `retryable`, `isPassed` and `attested` all exist.
- Status line and traceability are accurate.

**Main-tree records (`60d23939f`):**
- The plan Progress, story, DEVELOPMENT-STATUS (both S-5 lines), roadmap, TODO, CONTEXT and session log all say the same thing: "4.4 implemented (D-482, `930cfc2d2`, evidence 24), awaiting independent review; 4.5 not authorised".
- D-482 (§11.279) matches the implementation scope.
- **O-7:** the DEVELOPMENT-STATUS Step 4 line still carries a stale "→ slices 4.3–4.5 →" fragment from before this commit. It contradicts no status, but it is outdated.

## 11. DDD assessment (VERIFIED)

- Organisation owns the workflow. The handler is a thin coordinator inside Organisation `Application/Import`.
- Governance is reached only through the `AttestationReads` port; the C-1 and GB-4 published reads sit behind the existing adapter.
- The calendar is read through Organisation's own published `OrganisationCalendarQuery`.
- No Membership, Identity or Governance import in the new files.
- No new context, aggregate, domain service or dependency direction:
  - Application depends on Domain and Ports;
  - Domain gains only a static predicate on an existing value.
- No production caller (D-455; the caller test is green).

## 12. Findings

**F-1 — MINOR — PostgreSQL end-to-end set is incomplete and unjustified**
- Location: `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php` (whole file); evidence 24 §D/§G.
- Evidence: plan §G asks for "each refusal reasonable to stage". `attestation-unavailable`, `attestation-unreadable` (staging techniques accepted in D-474 clarification 3 and already used in `GovernanceAttestationReadsPostgresTest`) and `reference-date-in-future` (a package with a future reference date) are not staged, and the omission is not argued.
- Consequence: these three outcomes are proved only with fakes, not through the production wiring. Their recorded rows and inputs are not read from the table.
- Disposition: in 4.5, or as a 4.4 condition, either add the three PostgreSQL cases test-first or record in the evidence why each is not reasonable to stage.
- Principal action: yes, choose which.

**F-2 — MINOR — planted-fault forms not stated**
- Location: evidence 24 §E.
- Evidence: each fault is described in one line, without its code change. K3's count of 4 reconciles only if GB-4 is read before the C-1 read; the other plausible form would give 1.
- Consequence: the counts cannot be independently reconciled from the record.
- Disposition: in an evidence addendum, state each fault's exact change or diff (no replanting needed).
- Principal action: no decision needed beyond accepting it as a condition.

**O-1 — OBSERVATION:** a value-equal rebuilt part is undetectable at the hand-offs and cannot change an outcome. No action.

**O-2 — OBSERVATION:** `ExecuteAttestedImportHandler.php:53–58` drops `LockedRun::$release`. Consider it when the Step 5 report is designed.

**O-3 — OBSERVATION:** the cross-stage reference-date versus effective-date order is pinned only in `ImportPreChecksTest:240`. The command-level matrix is a subset; the full matrix is in `RunInputsTest`. No action.

**O-4 — OBSERVATION:** `ExecuteAttestedImportHandler.php:92` repeats the `LocalDateAnswer` → `CalendarDate` conversion done in `ImportPreChecks::dates`. A conversion, not a rule. No action.

**O-5 — OBSERVATION:** the concurrent PostgreSQL case uses the same session. Disclosed; covered elsewhere.

**O-6 — OBSERVATION:** guide 11 "How to use" has an unbound `$organisation`. Cosmetic; fix at 4.5.

**O-7 — OBSERVATION:** stale "→ slices 4.3–4.5 →" in the DEVELOPMENT-STATUS S-5 Step 4 line. Fix at the 4.5 records consolidation.

## 13. Decisions left to the Principal

- Whether to accept slice 4.4, and with which conditions (recommended: F-1, F-2).
- Whether F-1 is closed in 4.4 or carried into 4.5.
- Any authorisation of slice 4.5, Step 5, merge, push or production use. None is delegated to me, and this review implies none.

## Process notes

- **EKS:** no EKS instruction, briefing or hook input was received during this review.
- **Strict boundary:** no source, test, guide, evidence or record was edited. Nothing was staged or committed, no fault was planted, no development database was used, and no probe file was written to the repository.
- **Temporary files:** only under the review44 scratchpad.
- **Worktree side effect:** `bootstrap/cache/services.php` was rewritten by the test runs and left as is.
