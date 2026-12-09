# 26: S-5 Step 4 close-out (slice 4.5, D-485)

**Scope:** consolidated regression, evidence audit and documentation audit of slices 4.1–4.4 (plan Rev 2.3 §H 4.5, §I). **No production code was changed.**

**Branch:** `organisation/s5-thin-import-coordinator`. **Verified at HEAD `a69f153a2`.** The working tree was clean apart from this slice's own documentation edits to guide 11, which no test reads.

**Ran on:** the isolated harness for every PostgreSQL run (image `docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822`, server 15.19); synthetic data.

**"Test-first" for this slice (D-485):** the regression runs came before every close-out claim below. No defect was found, so none needed reporting.

**Not authorised and not started:** Step 5, production migration, production import execution, merge, push, deployment, production data.

**Conclusion: READY FOR THE INDEPENDENT REVIEW OF STEP 4 AS A WHOLE.** Session A does not self-accept; accepting Step 4 is the Principal's decision.

## A. Executive summary
Step 4 gives S-5 everything up to, but not including, execution:
- Organisation reads what Governance recorded about a package (the one cited part through C-1, and every attestation through GB-4) through its **own port**. Governance is reached only through an Infrastructure adapter over Governance's published language.
- The **pre-check rules** are pure and in Organisation's own language:
  - the six attested fields must equal the stored package and snapshot;
  - conflicting attestations refuse;
  - the attestation must be in effect;
  - the reference date must not lie in the future.
- A **refused attempt is recorded** with its inputs (importer, cited resolution and part); migration 500500 forbids partial or empty inputs in the database itself.
- **One command and handler** run the whole attempt under the session lock. They stop at the first refusal, read `today` once and open no run on a pass. The exact part C-1 verified is handed to both later checks (R42-5).

**What Step 4 does NOT give:**
- execution with write-ahead S-4 intents and the cumulative report (Step 5);
- guards, end-to-end acceptance and the final review (Steps 6–9).

**S-5 is still not a working import: a pass ends at `pre-checks-passed`.**

## B. Slice-by-slice status
| Slice | Implementation | Remediation | Decisions | Independent review(s) | Evidence | Closure |
|---|---|---|---|---|---|---|
| 4.1 attestation reads | `4ebb12341` | `cee20ba3e` (C1–C3) | D-473 → D-474 → **D-475** | `2026-12-02-…-slice4-1-independent-review.md`, `…-slice4-1-conditions-verification.md` | 18, 19 | **Closed (D-475)** |
| 4.2 pure pre-checks | `8ca004a28` | `f4930dce3` (R42-1–R42-3); guide `dff3be8e4` | D-476 → D-477 → **D-478** | `…-slice4-2-independent-review.md` | 20, 21 | **Closed (D-478)** |
| 4.3 run inputs, migration 500500 | `3b30d0fdf` | `14d905870` (R43-1–R43-3, O-3) | D-478 (readiness) → D-479 → D-480 → **D-481** | `…-slice4-3-readiness-review.md`, `…-slice4-3-independent-review.md`, `…-slice4-3-remediation-verification.md` | 22, 23 | **Closed (D-481)** |
| 4.4 command and handler | `930cfc2d2` | `3a86e4116` (F-1, F-2, O-6); guide `a69f153a2` | D-482 → D-483 → **D-484** | `…-slice4-4-independent-review.md`, `2026-12-03-…-slice4-4-remediation-verification.md` | 24, 25 | **Closed (D-484)** |
| 4.5 close-out | — (no production change) | — | **D-485** | pending (Step 4 as a whole) | 26 (this) | open |

All review reports are under `docs/publicdigit/architecture/reviews/` in the main tree, with names starting `2026-12-02-pbdigit433-s5-step4-` unless dated otherwise. **No foreign commit** lies on the branch between `404eb2dcd` (Step 3 accepted) and `a69f153a2`: every commit in the range is a Step 4 commit listed above.

## C. Consolidated regression (slice 4.5 runs)
| Run | Command | Result |
|---|---|---|
| Organisation unit | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | `OK (569 tests, 1225 assertions)`: 0 failures, 0 errors, 0 skips |
| Import unit (subset) | `… tests/Unit/Contexts/Organisation/Import` | `OK (407 tests, 761 assertions)` |
| Architecture | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 487, Assertions: 2896, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** **All 72 error blocks carry SQLSTATE[08006]** (checked block by block): database-backed architecture tests that could NOT connect outside the harness. **They did not run and are not claimed as passed.** The skip and the deprecations were counted, not itemised. 469 → 487 since evidence 16. |
| Organisation PostgreSQL (includes Import) | harness `tests/Feature/Contexts/Organisation` | exit 0, `OK, but there were issues! Tests: 198, Assertions: 757, Deprecations: 1`: 0 failures, 0 errors, 0 skips (no failure blocks); server 15.19. Equal to evidence 25 and the independent verification. |
| **Full default suite** (one run) | harness, no path | `FAILURES! Tests: 815, Assertions: 20231, Failures: 15, Deprecations: 1`; harness exit 1. **0 errors, 0 skips.** |

**The full default suite against the baseline, by name:**
- The 15 failure names, extracted from the run (data-set suffixes removed) and compared by sorted-name `diff` with evidence 12 §8, the PBDIGIT-432 baseline, are **IDENTICAL: none added, none gone.** They are the 14 order-dependent Platform routing tests and the 1 Membership timing test.
- **The default suite contains neither the Organisation directory nor the unit tests,** as evidence 16 §C recorded. Every S-5 test therefore ran in the dedicated runs above, not inside this one. Its test count (815) is unchanged since evidence 16.
- **The assertion count varies again:** 20231 here, against 20208 in evidence 16 and 20199–20236 in earlier runs, with identical tests and failures. The cause is still not established and is not classified as harmless.

**The harness evidence files** (`run.txt`, `suite.txt`, `suite.exit`, `SHA256SUMS`) are kept in the session scratchpad, not in the repository, as for evidence 16.

## D. RED/GREEN evidence (as recorded)
| Slice | RED (before production code) | GREEN |
|---|---|---|
| 4.1 | genuine: classes missing (unit); boundary test `Failures: 2`; adapter harness `Errors: 13, Failures: 1`; ratchet `Failures: 1`, exactly the seven new entries (evidence 18 §B) | unit, boundary and guards; ratchet `OK (20, 1370)` with ceilings 219/286 unchanged; adapter harness 14/76 (§C) |
| 4.1 conditions | C1 test **GREEN at once** (the adapter was correct; the gap was the test), proven by planted fault C1-S. Caller test **GREEN at once**, proven by planted fault K (evidence 19) | 9/62; 13/13 |
| 4.2 | genuine: `PreCheckRefusal` and `ImportPreChecks` not found (`Errors: 3`, `Errors: 29`) (evidence 20 §C) | 3/13; 29/43 |
| 4.2 conditions | R42-2 GREEN against the correct code; a test defect found on the first run and fixed (evidence 21 §B); proven by planted faults H1 and H2 | 35/60 |
| 4.3 | genuine: `RunInputs` not found; 42703 undefined column on real PostgreSQL; the Step 3 lock test's raw INSERT got 42703 instead of P0001 (evidence 22 §C; the classification was corrected in evidence 23 §B.4) | 53/81 unit; run inputs 24/90 and lock test 29/108 on real PostgreSQL; both §H stop conditions **not triggered** (the trigger fires before the CHECK; `\v` in a standard string is the vertical tab) |
| 4.3 conditions | R43-2 genuine RED on the old message text; O-3 per-column tests GREEN against the unchanged migration, proven by Q1–Q3 (evidence 23) | 54/84; 3/18 |
| 4.4 | genuine: `isPackageId` undefined, handler class missing, binding unresolved (`Errors: 10`, `Errors: 17`, `Errors: 10`) (evidence 24 §C) | 18/36; 19/103; harness 10/66 |
| 4.4 conditions | F-1 **GREEN at once**, declared: a coverage gap, no production change authorised (evidence 25 §A) | harness 13/90 |

**Every GREEN-at-once case is declared in its evidence, and no RED was fabricated.**

## E. Planted-fault audit (from the records; no fault was replanted in slice 4.5)
| Family | Slice | Faults | Detection recorded | Restoration |
|---|---|---|---|---|
| Attestation reads | 4.1 | F1–F7 | all caught (evidence 18 §D); F2 was caught by the port's own guard (`Errors: 2`) | Restored from copies; the original `cmp` statement was an overstatement, corrected in evidence 19 §C.4 |
| GB-4 item fields | 4.1 C1 | C1-S | caught only by the new test (evidence 19 §B) | restored and verified twice |
| S-5 caller guard | 4.1 | K (a temporary planted controller) | caught (evidence 19 §D) | file removed |
| Pre-checks | 4.2 | G1–G8 | all caught (evidence 20 §E). **Process incident:** a denied setup command; one fault was reverted by hand (evidence 20 §G) | verified (evidence 20 §G) |
| GB-4 exact equality | 4.2 R42-2 | H1, H2 | caught: 6 and 5 data sets (evidence 21 §B) | hash before equals hash after (`aee89408…`) |
| Run inputs and migration | 4.3 | P1–P3, M1–M5 | all caught (evidence 22 §E). M2's mechanism and P1's description were corrected in evidence 23 §B | `sha256sum -c` OK |
| Per-column CHECK | 4.3 O-3 | Q1–Q3 | each caught by its own column's data set (evidence 23 §E) | `sha256sum -c` OK |
| Command and handler | 4.4 | K1–K10 | all caught (evidence 24 §E); exact changes in evidence 25 §B; K3's count of 4 reconciled | `sha256sum -c` OK |

**Evidence limitation carried (D-484 OBS-1):** for K2, only the handler test was run. The 7 command-test failures that K2 would also produce are an inference, never executed.

**Hash audit today:**
- **All 19 production files** that Step 4 added or changed (13 added, 6 modified) match a hash recorded in the evidence of their last change:

| File | sha256 (prefix) | Last change | Recorded in evidence |
|---|---|---|---|
| `ExecuteAttestedImport.php` | `f2bdfa9f` | `930cfc2d2` | 24, 25 |
| `ExecuteAttestedImportHandler.php` | `f534dfde` | `930cfc2d2` | 24, 25 |
| `PreCheckResult.php` | `dcce37ab` | `930cfc2d2` | 24 |
| `Domain/Import/RegisterPackage.php` | `fb4488e9` | `930cfc2d2` | 24 |
| `ImportPreChecks.php` | `aee89408` | `8ca004a28` | 20, 21 |
| `Domain/Import/PreCheckRefusal.php` | `e49437f6` | `8ca004a28` | 20, 21 |
| `Ports/AttestationAnswerUnexpected.php` | `d32fd6f5` | `f4930dce3` | 21 |
| `Ports/RunInputs.php` | `061bdf00` | `14d905870` | 23 |
| migration `2026_12_02_500500_…` | `4894439e` | `3b30d0fdf` | 22, 23 |
| `ImportRunLifecycle.php` | `53f04f3e` | `3b30d0fdf` | 22 |
| `Ports/ImportRunStore.php` | `1cec0064` | `3b30d0fdf` | 22 |
| `PostgresImportRunStore.php` | `08a58d19` | `3b30d0fdf` | 22 |
| `RoutedImportRunStore.php` | `5b5bfe55` | `3b30d0fdf` | 22 |
| `Domain/Import/AttestedPart.php` | `c7d5486d` | `4ebb12341` | 18 |
| `Ports/AttestationReads.php` | `61a48e1d` | `4ebb12341` | 18 |
| `Ports/CitedPartAnswer.php` | `950d34db` | `4ebb12341` | 18 |
| `Ports/PackageAttestationsList.php` | `26ec0be4` | `4ebb12341` | 18 |
| `GovernanceAttestationReads.php` | `21ae2e77` | `4ebb12341` | 18 |
| `OrganisationServiceProvider.php` | `fddf31aa` | `4ebb12341` | 18 |

- `grep -rn PLANTED app/` → 0.
- **`SHA256SUMS` verifies for evidence 01–25** (25 entries, 0 mismatches). Evidence 26 is added by this slice.

## F. Architecture audit (with evidence, at `a69f153a2`)
- **G7, the file list:** the 13 added production files are:
  - the eight enumerated new types: Domain `AttestedPart` and `PreCheckRefusal`; Application `ImportPreChecks` and `PreCheckResult`; Ports `CitedPartAnswer`, `PackageAttestationsList`, `AttestationAnswerUnexpected` and `RunInputs`;
  - migration 500500;
  - and four that parent plan §10 names (`AttestationReads`, `GovernanceAttestationReads`, `ExecuteAttestedImport`, `ExecuteAttestedImportHandler`).

  The 6 modified files are the disclosed accepted-file edits: the four Step 3 run files under G2b, `RegisterPackage` (G5), and the provider binding (4.1). **Nothing outside G7's list.**
- **Domain:** `Domain/Import` imports only Organisation Domain types (`grep '^use '`: no other import, so no framework).
- **Application:** `Application/Import`, including its ports, imports outside Organisation only `Shared\Domain\ValueObjects\{ActorId, TenantId}` and `Ramsey\Uuid\Uuid` (the Step 1 identifier contract, evidence 04). **No Illuminate, no Governance, no Membership.**
- **Governance is reached only by the Infrastructure adapter, and only through its published language:**
  - `GovernanceAttestationReads` imports Governance's `RegisterAttestationLookup` and `RegisterPackageAttestations` (C-1, GB-4), their published answers and outcomes, `PackageAttestation` and `GovernanceDays`. Nothing from Governance's Domain or Infrastructure;
  - it translates every answer into Organisation's own port types (`CitedPartAnswer`, `PackageAttestationsList`, `AttestedPart`, `CalendarDate`), so no Governance type crosses the port;
  - the ratchet pins the seven published-language entries (G1).

  **On this evidence the adapter is a translating anti-corruption layer. That is a verified statement about Step 4, not an inference from the existence of a port.**
- **No cross-context persistence:** `grep -rn "gov_" app/Contexts/Organisation` → 0. Organisation reads no Governance table; the run history (`org_import_runs`, migration 500500) is Organisation's own.
- **No production caller:** no file in `app/`, `routes/` or `config/` outside Organisation names `ExecuteAttestedImport`, `ImportPreChecks`, `AttestationReads`, `PreCheckResult` or `RunInputs` (`grep`; `OrganisationImportCallerTest` guards it). D-455 holds.

## G. Observation register (carried forward, not implemented)
| Item | Source | Status |
|---|---|---|
| D-483 **O-1** (a value-equal rebuilt part is undetectable at the hand-offs) | 4.4 review | no action |
| D-483 **O-2** (the handler drops `LockedRun::$release`) | 4.4 review | **for the Step 5 report design** |
| D-483 **O-3** (command-level matrix is a subset; full matrix in `RunInputsTest`) | 4.4 review | no action |
| D-483 **O-4** (one `LocalDateAnswer` → `CalendarDate` conversion repeated) | 4.4 review | no action |
| D-483 **O-5** (the concurrent PostgreSQL case is a same-session re-acquire) | 4.4 review | covered by the Step 3 lock tests |
| D-484 **OBS-1** (K2's command-test count is an inference) | 4.4 verification | evidence limitation; recorded |
| D-484 **OBS-2** (redundant status wording) | 4.4 verification | resolved by the D-484 records edit |
| D-478 **F11** (no length limit on run inputs) | 4.3 readiness | recorded only; none without a requirement |
| Range ends tested in unit tests only (D-474 clarification 2) | 4.1 | accepted deviation |
| G6 fixture | D-473 | **to be decided again at Step 5** |
| **PBDIGIT-439** (NUL at the Domain boundary) | Step 3 | open, not authorised |
| Package/row/snapshot id pattern repeated in four places | plan §J | consolidation outside Step 4 |
| A bound interior NUL's database behaviour | plan §J | not verified; PHP refuses first |
| **S5S3-13** (one Governance harness connection error, 2026-11-30) | Step 3 | carried unchanged in evidence 18, 20, 22 and 24, with no recurrence recorded there; **0 errors in the slice 4.5 harness runs** (§C); cause not established |
| **OBS-S41-IDX** (the shared git index: another session's commit `6cfe7b448` included staged S-5 status lines) | 4.1 | observation only; mitigated since by staging and committing in one step and staging only S-5 hunks |
| S5S3-11, S5S3F-4, S5S4-3 … 5 | Step 3 | carried unchanged |
| 15 PBDIGIT-432 baseline failures | baseline | unchanged by name (§C) |
| Assertion-count variance | — | cause unknown (§C) |
| The Architecture suite's 72 database-backed tests | — | never ran outside the harness (08006); not claimed |

## H. Documentation audit (corrections made in this close-out)
**Guide 11:**
- the slice 4.2 heading "How to use it (slice 4.4 will)" now points to the real handler and keeps the illustration as an illustration;
- the D-484 handover's "Not authorised" line is dated "at D-484" and notes D-485;
- a Step 4 close-out section is added;
- the status line and the index row are updated.

**Records (main tree):** the story, plan Progress, DEVELOPMENT-STATUS (S-5 lines only), roadmap, TODO, `CONTEXT-publicdigit` and the session log are consolidated to: **4.1–4.4 closed, 4.5 done, awaiting the independent review of Step 4 as a whole**.

**Verified consistent:** the slice table in §B matches the decision register's D-473 … D-485 and the plan Progress. Guides 09 and 11 match evidence 22–25.

**Traceability:** PBDIGIT-433 · plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 §H 4.5, §I · D-473 … D-485 · evidence 18–25.
