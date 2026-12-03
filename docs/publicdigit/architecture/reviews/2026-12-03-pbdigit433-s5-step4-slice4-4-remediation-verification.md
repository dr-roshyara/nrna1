> Fresh, independent, read-only verification of the Slice 4.4 remediation (D-483), commissioned by the Principal; returned as text and saved by Session A without changes below this note, except that local scratchpad paths are shortened to `<session scratchpad>/` (personal paths are never recorded). It accepts and authorises nothing.

# Independent verification: PBDIGIT-433 S-5 Step 4, Slice 4.4 remediation (D-483)

## 1 Executive verdict
**ACCEPT.** This verdict covers the remediation `930cfc2d2..3a86e4116` only. F-1 and F-2 meet D-483 as written, and O-6 and O-7 are fixed. Every authorised rerun matches the evidence: PostgreSQL file 13/90, Organisation PostgreSQL 198/757, unit 19/103. I found no BLOCKER, MAJOR or MINOR, and two OBSERVATIONs.

## 2 Scope and commits; worktree and index state
- **Commits (VERIFIED):** worktree HEAD is `3a86e4116`, and its parent is `930cfc2d2`.
- **Files changed by the diff (VERIFIED):** only four.
  - `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php` (+76/−6)
  - `developer_guide/organisation/11_s5_step4_attestation_prechecks.md` (+5/−1)
  - `evidence/.../25-step4-slice4-4-review-conditions.md` (new)
  - `SHA256SUMS` (+1)
- **Production code (VERIFIED):** nothing under app/, database/, routes/ or config/ changed. The production hashes equal evidence 24's reference hashes: `ExecuteAttestedImport.php` is `f2bdfa9f…`, `ExecuteAttestedImportHandler.php` is `f534dfde…`.
- **Evidence 24 (VERIFIED):** byte-identical between the two commits.
- **No Slice 4.5 or Step 5 work in the diff (VERIFIED).**
- **Before my runs (VERIFIED):** `git status --porcelain` was empty and the index was empty.
- **After my runs (VERIFIED):** only ` M bootstrap/cache/services.php`, which the test runs rewrote (sha `1c041d04…` → `85c854d7…`). I did not restore it, as instructed. The index is still empty and HEAD is unchanged.

## 3 F-1: three PostgreSQL refusals (VERIFIED)
- **Production wiring:** all three tests call `execute()`, which runs `app(ExecuteAttestedImportHandler::class)->handle(new ExecuteAttestedImport(...))` after `route(A)`. That is the container-bound production wiring on the harness cluster.
- **Staging matches Governance's own tests:**
  - `whileTheBoundaryIsBusy` (test file lines ~70–85 after the diff) is a line-for-line copy of `GovernanceAttestationReadsPostgresTest::whileTheBoundaryIsBusy` (lines 67–81). It holds `gov_decision_log_heads FOR UPDATE` on a second connection and cleans up in `finally`.
  - The unreadable staging (`jsonb_set(parts,'{0,content}', … - 'snapshotFingerprint')` into a copy `res-bad`) is identical to that file's `damagedCopyOf` (lines 84–90).
  - In the future-date test, `ImportPreChecks::dates` (line 91) checks `referenceDate` before the effective and decision days. So `2099-01-01` gives `ReferenceDateInFuture` whatever today is. The attestation `res-f` carries `pkg-future`'s six fields, computed with the same fingerprinter, so C-1 and GB-4 pass first.
- **Persisted row:** each test uses `assertOneRefusedRun`. It asserts the result's reason and that the table has exactly one row. It then checks that row's state, reason, importer, `resolution_ref` and `part_ref` (`res-bad` and `res-f` are passed in) against expected values, and that `ended_at` is set. Each test also checks `retryable()` against `PreCheckRefusal::retryable` (lines 30–31).
- **Helper changes:** the new resolution parameters on `execute()` and `assertOneRefusedRun()` are optional, are appended last, and default to `'res-a'`, the old literal. No existing assertion or call changed.
- **"GREEN at once" is honest:** the handler and pre-checks are unchanged, so no RED was possible without changing production code. The tests still discriminate, by reasoning: if the boundary were not held, the run would pass and the refusal assertion fails; a swapped mapping fails `assertSame($reason…)` and the row's reason; a missing row fails `assertCount(1)`.
  - NOT VERIFIED by execution: I did no mutation runs, because injecting faults is outside my boundary.

## 4 F-2: evidence 25 §B, K1–K10
I checked each stated change against the committed code and against the counts in evidence 24 §E, by reasoning.
- **K1:** removing the check fails the 7 data sets of `test_a_malformed_package_id_is_not_a_command`; the other provider test calls `isPackageId` directly and is unaffected. The handler's `'pkg/1'` case is then handled, and `$this->fail` fires. 7 and 1 are consistent.
- **K2:** the inserted check sits inside `preCheck`, which runs within `underLock`, so `acquired` becomes 1. Handler count 1 is consistent. See OBS-1 below.
- **K3:** consistent, and reconciled correctly. `setUp` arranges both `partAnswer` and `listAnswer`, so an extra eager `ofPackage` raises no LogicException. The tests that assert exact call lists are at lines 215, 236, 280 and 387:
  - C-1 refusal: `['C-1','GB-4']` against an expected `['C-1']`;
  - GB-4 refusal, pass, and outside-`protect`: `['C-1','GB-4','GB-4']` against an expected `['C-1','GB-4']`.
  - Those four fail. No other test asserts the call list: lines 171, 182, 193 and 203 never reach C-1, and the propagation, order, lock-lost and rejected-write tests are unaffected. That gives exactly 4.
  - Under the review's "moved" form, only line 215 would fail, as evidence 25 says. Evidence 24 §E's "caught by" list names exactly these four tests.
- **K4:** only the R42-5 GB-4 test fails. In the pass test the listed part equals the cited part; in the R42-5 date test the six fields are equal. That gives 1.
- **K5:** only the R42-5 date test fails. That gives 1.
- **K6:** the pass test sees `clock->calls` 2; the date-refusal path returns earlier. That gives 1.
- **K7:** consistent with the one-shot fake (evidence 24 line 97). That gives 1.
- **K8:** only the pass test asserts `opened === []`. That gives 1.
- **K9:** the package-unknown test asserts `opened []`. That gives 1.
- **K10:** the unparseable-date test expects a recorded `package-integrity` and no C-1 read. That gives 1.
- **The handler file imports everything K7 and K10 need:** `ImportStoreIntegrityFailure`, `RunState` and `CalendarDate`.
- **NOT VERIFIED:** that these are the exact edits that were actually planted. The faults were not repeated, per D-483 and my boundary.

## 5 O-6 and O-7
- **O-6 (VERIFIED):**
  - Guide 11's snippet now binds `$organisation = TenantId::fromString('<synthetic uuid>')`.
  - `TenantId::fromString` and `ActorId::fromString` exist.
  - The command's argument order matches.
  - `isRefused`, `refusal`, `retryable()`, `isPassed` and `attested` all exist on `PreCheckResult`.
  - The testing and status lines are updated.
- **O-7 (VERIFIED):** commit `ff0026e88` removes "→ slices 4.3–4.5 →" from DEVELOPMENT-STATUS (row 80). It no longer appears in the file except at line 55, which quotes the commit subject inside another session's uncommitted §0 HEAD block; that block is out of scope.
- **Status records (VERIFIED):** story PBDIGIT-433, plan Progress, the roadmap FWJ-S5 row and TODO all say the same thing: accepted with conditions (D-483), conditions addressed (`3a86e4116`, evidence 25), closure awaits the Principal, 4.5 not authorised. The story's Traceability now includes D-483. I found no contradictory status.

## 6 Reruns (VERIFIED)
All PostgreSQL runs used the isolated harness. Image `docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`, server `15.19 (Debian 15.19-1.pgdg13+2)`, commit `3a86e4116`.

| Run | Exit | Tests | Assertions | Passed | Failed | Errors | Skipped | Not run | Deprecations |
|---|---|---|---|---|---|---|---|---|---|
| `ExecuteAttestedImportPostgresTest.php` (harness) | 0 | 13 | 90 | 13 | 0 | 0 | 0 | 0 | 1 |
| `tests/Feature/Contexts/Organisation` (harness, 7m10s) | 0 | 198 | 757 | 198 | 0 | 0 | 0 | 0 | 1 |
| `ExecuteAttestedImportHandlerTest.php` (`phpunit --no-configuration`) | — | 19 | 103 | 19 | 0 | 0 | 0 | 0 | — |

- The harness output lists no failure blocks.
- Harness evidence (`run.txt`, `suite.txt`, `suite.exit`, `SHA256SUMS`) is in `<session scratchpad>/verify44r/pg-file/` and `<session scratchpad>/verify44r/pg-org/`.

## 7 Evidence 25 accuracy
- **§Scope (VERIFIED):** the review is committed in `c66b80f4b`; no production change; evidence 24 unchanged; D-483's wording matches. NOT VERIFIED: the "Baseline clean" claim, which was historical.
- **§A (VERIFIED):** the staging techniques, assertions, helper description, 13/90 and server 15.19 all reproduce. The GREEN-at-once declaration is accurate.
- **§B (VERIFIED by reasoning, as in section 4):** the reported counts match evidence 24 §E. The description of the review's K3 reasoning ("a single moved read") matches review line 186.
- **§C (VERIFIED):** O-6 and O-7 are as described.
- **§D (VERIFIED):** 13/90 and 198/757 reproduce, and 198 = 195 + 3. Not rerunning unit and Architecture is justified, since no production or unit-test file changed. I additionally reran the handler unit test: 19/103.
- **SHA256SUMS (VERIFIED):** `sha256sum -c` gives OK for all 25 entries, including 25 (`a8a71faf…`) and 24.

## 8 Findings
- **BLOCKER / MAJOR / MINOR:** none.
- **OBSERVATION OBS-1 (K2's reported count may be incomplete):** K2 removes the check from the command constructor, so `ExecuteAttestedImportTest`'s 7 malformed-id data sets would also fail, as under K1. Evidence 24 §E (line 105) and evidence 25 §B (line 41) report only "handler Failures: 1". Evidence 25 faithfully reflects what evidence 24 recorded, so this is not an error in 25. Most likely the command test simply was not run, or not reported, for K2. NOT VERIFIED, because there was no replant.
- **OBSERVATION OBS-2 (redundant wording):** the new DEVELOPMENT-STATUS text reads "…4.5 not authorised → slice 4.5 (close-out) → Step 5…". It is redundant but not contradictory. Cosmetic.

## 9 Decisions left to the Principal
- Whether to close F-1 and F-2, and with them slice 4.4.
- Any authorisation of slice 4.5 or Step 5. None is delegated to me, and I started nothing.
- Whether OBS-1 and OBS-2 need any record.

No EKS instruction, briefing or hook input was received in this session. I made no edits, commits or staging and wrote no report file; my only changes are the scratchpad files above and the services.php rewrite from the test runs.
