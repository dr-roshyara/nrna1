# 16: S-5 Step 3 close-out (Step 3.5, D-468)

**Scope:** consolidated verification, evidence and documentation audit of Steps 3.0–3.4. **No production code was changed.**

**Branch:** `organisation/s5-thin-import-coordinator`. **Verified at HEAD `3a8d6aa11`**, clean worktree, on plan base `331270ee6`.

**Ran on:** the isolated harness for every PostgreSQL run (the PBDIGIT-324 guard line was printed in each); synthetic data.

**Not authorised and not started:** Step 4, Step 5, merge (including an interim merge), push, production migration or entry point.

**Conclusion: READY FOR INDEPENDENT REVIEW.** Session A does not self-accept.

## A. Executive summary
Step 3 gives S-5 its foundation inside Organisation:
- a package can be **submitted** (Organisation computes both fingerprints);
- the package and its one snapshot are **stored immutably** in the organisation's own database and re-verified on every read;
- a run can take an **exclusive, session-proven lock**, and only the proven transaction commits;
- a minimum **run history** exists;
- **member-number holdings** are read from Organisation's own person records.

**What Step 3 does NOT give:** attestation reads and pre-checks (plan Step 4), execution with write-ahead S-4 intents and the cumulative report (Step 5), guards, end-to-end tests and the final review (Steps 6–9). **S-5 is not yet a working import capability.**

## B. Step-by-step status
| Step | Implementation commit(s) | Decision | Independent review | Evidence / guide | Closure |
|---|---|---|---|---|---|
| 3.0 lock/session premise | `48dd1dbb0` (tests only) | D-459 (caveat A) | none (premise) | 08, 08b / guide 08 | Accepted within Step 3; it showed a silent reconnect loses the lock |
| 3.1 submission | `25d15283e` | D-459 | none separately | 09 / guide 08 | Accepted within Step 3 |
| 3.2 store and migration | `f3077531d` | D-459 → **D-460** | Principal review | 10 / guide 08 | Accepted (D-460) |
| 3.3 run lock and lifecycle | `494fd4fcd`, follow-ups `5df4cc501`, `1b8601344`, carry-over `53a666a8c` | D-460 → D-461, D-462, D-463 → **D-464** | `887bfe139`, `c645ce619`, `59dd2198d` | 11, 12, 13 / guide 09 | **Closed (D-464)** |
| 3.4 holdings | `e9757402b`, C1 `3a8d6aa11` | D-465 → D-466 → **D-467** | `99973100d` | 14, 15 / guide 10 | **Closed (D-467)** |

**Concurrent change on this branch, NOT part of S-5:** `e97f3612d`, "chore(platform): propagate the accepted EKS-119 SessionStart hook repair into this worktree branch".
- **Committed by another session** between `e9757402b` and `3a8d6aa11`.
- **Touches only** `.claude/scripts/inject-context.sh` and its tests; no `app/`, test, evidence or S-5 file.
- **Source:** `eccfbb8aa`, which is already in `election-flow-updated`. Marked "Principal Option B; no story applies".
- **Recorded, not reverted.**

## C. Consolidated verification (Step 3.5 runs, at `3a8d6aa11`)
| Run | Command | Result |
|---|---|---|
| Organisation unit | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | `OK (425 tests, 849 assertions)`: 0 failures, 0 errors, 0 skips |
| Import unit (subset) | `… tests/Unit/Contexts/Organisation/Import` | `OK (263 tests, 385 assertions)` |
| Import PostgreSQL | harness `tests/Feature/Contexts/Organisation/Import` | `OK, but there were issues! Tests: 79, Assertions: 242, Deprecations: 1`: 0 failures, 0 errors, 0 skips |
| Organisation PostgreSQL | harness `tests/Feature/Contexts/Organisation` | `OK, but there were issues! Tests: 144, Assertions: 483, Deprecations: 1`: 0 failures, 0 errors, 0 skips |
| Architecture | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** Per error block, **72 of 72 carry SQLSTATE[08006]**: database-backed architecture tests that could NOT connect (no PostgreSQL outside the harness). **They did not pass; they did not run.** The 1 skip and the deprecations were counted, not itemised. |
| **Full default PostgreSQL** (one run) | harness, no path | `FAILURES! Tests: 815, Assertions: 20208, Failures: 15, Deprecations: 1`. **0 errors, 0 skips.** |

**Baseline comparison (by name):**
- The 15 failure names of this run, compared by sorted-name `diff` with evidence 12 §8 (the PBDIGIT-432 baseline), are **identical: none added, none gone, no errors.**
- They are the 14 test-order-dependent Platform routing tests and the 1 Membership timing test. Evidence 11 showed the 14 Platform tests pass when their files run alone.
- **The default suite does not include the Organisation directory or any unit tests.** Those ran separately (above). Every S-5 test therefore ran in isolation from the full suite, not inside it.
- **The assertion count varies between runs with identical tests and failures:** 20199 (evidence 12), 20232 (13), 20212 (14), 20223 and 20236 (review runs), 20208 (here). The cause is not established; I have not classified it as harmless. Test counts, failure names and error counts have been stable across all runs.

## D. RED/GREEN evidence (as recorded)
| Step | RED | GREEN |
|---|---|---|
| 3.0 | — (a premise proof of PostgreSQL and Laravel behaviour, before any S-5 code) | 3 tests (evidence 08) |
| 3.1 | genuine: `Interface …ImportStore not found` | 11 tests (evidence 09) |
| 3.2 | genuine: class, tables and binding missing (`39 tests: 37 errors, 2 failures`) | 46 in the directory; one real defect (NUL saved without error) found at GREEN and fixed (evidence 10) |
| 3.3 | genuine: missing ports, class, table (`19 tests, 18 errors, 1 failure`) | 19 PostgreSQL + 76→79 unit (evidence 11) |
| 3.3 follow-up | genuine for S5S3-1, -2, -4, -5 (5 failures); **S5S3-3 tests GREEN at once** (coverage of correct behaviour; proven by P3a/P3b) | evidence 12 |
| 3.3 second follow-up | genuine (2 failures; one reproduced the reconnect hazard) | evidence 13 |
| 3.3 carry-over | **GREEN at once** (pins existing behaviour; no RED fabricated) | evidence 14 Phase A |
| 3.4 | genuine (class missing; binding missing) | 13 unit + 4 PostgreSQL (evidence 14) |
| 3.4 C1 | **GREEN at once** (documentation and coverage; proven by K1) | evidence 15 |

Two errors, both recorded where they happened:
- **Pins corrected before acceptance:** evidence 11 (a Transient classification pinned without verification; actually 57P01 → Fatal) and evidence 12/13 (wording).
- **Test-side corrections disclosed:** the T14 scan was moved to code only (evidence 14), along with `count()`/`row` keyword and helper fixes (evidence 10, 11).

## E. Planted-fault audit (from the records; no fault was re-planted in Step 3.5)
| Family | Step | Faults | Detection recorded | Reverted |
|---|---|---|---|---|
| Submission | 3.1 | S1 (resubmission not compared by fingerprint), S2 (holdings failure swallowed) | caught (evidence 09) | yes |
| Store and integrity | 3.2 | F1–F8 (fp(P)/fp(V) not compared; version unchecked; no coherence check; no transaction; triggers removed; conflict mapping) | all caught (evidence 10); F3 caught only by the explicit version check | yes; store hash `d1ba24f8…` unchanged today |
| Lock and lifecycle | 3.3 | O1–O11, O7b | all caught (evidence 11). **O3 first run was inconclusive** (an unverified pin) and was re-run; **the first O11 attempt was malformed** and re-run. Both disclosed. | yes |
| Review follow-up | 3.3 | P1, P2, P2b, P3a, P3b, P4, P5 | all caught (evidence 12) | yes; run store `f76f1f74…` unchanged today |
| Second follow-up | 3.3 | Q1, Q2 | caught (evidence 13) | yes |
| Holdings | 3.4 | H1–H5 | all caught (evidence 14); H1 by unit T4 only (disclosed) | yes; holdings `62a6fd0a…` unchanged today |
| C1 | 3.4 | K1 | caught by 6 tests (evidence 15) | yes |

**Hash audit today:**
- `SqlStateFailureClassifier` (`cb97c72b…`), `PostgresImportRunStore` (`f76f1f74…`), `PersonRecordNumberHoldings` (`62a6fd0a…`) and `PostgresImportStore` (`d1ba24f8…`) match their last evidence.
- **`PostgresSessionImportLock` is now `f6e0fc31…`, not evidence 13's `ce73aa0b…`.** The difference is the Phase A docblock (`53a666a8c`): `git diff 1b8601344 HEAD` on that file shows **0 non-comment lines changed**.
- **`ImportRunLifecycle` is `be5b519b…`.** Its last change was the S5S3F-3 docblock (evidence 13).
- `grep PLANTED app/` → 0. The 14 matches under `tests/` are other teams' deliberate architecture-guard fixtures, not S-5 faults.
- **`SHA256SUMS` verifies for evidence 01–15.**

## F. Architecture audit (with evidence)
- **Organisation owns the package, snapshot and run:**
  - the tables `org_import_packages`, `org_import_package_rows` and `org_import_runs` exist only in Organisation's organisation-database migration set (`2026_11_30_500300`, `2026_11_30_500400`);
  - they have FKs to `organisation_identity` / `org_import_packages`;
  - they are reached only through the routed connection.
- **Holdings come only from Organisation's own routed person-record repository** (`PersonRecordNumberHoldings` → `PersonRecordRepository`; T12 isolation on PostgreSQL).
- **Membership and Governance stay authoritative** for membership recording and attestation. Step 3 calls neither: there are no Membership/Identity/Governance imports in `app/Contexts/Organisation/Infrastructure/Import`, and none outside Organisation's own layers in `Application/Import`.
- **Domain:** `Domain/Import` imports only Organisation Domain types (no framework).
- **Application:** `Application/Import` imports only Organisation types, the shared `TenantId` and `ramsey/uuid` (the Step 1 identifier contract, accepted with an earlier precedent; evidence 04).
- **No production caller:** no S-5 handler, lifecycle or holdings class is referenced outside `app/Contexts/Organisation/` (`grep` over `app` and `routes`). Bindings exist in `OrganisationServiceProvider` only (D-455).
- **Lock, transaction and failure semantics** are documented in guide 09 (current) and pinned by tests (evidence 11–13).

## G. Observation register (carried forward, not implemented)
| Item | Status |
|---|---|
| **S5S3-13**: one Governance harness connection error in a review run (2026-11-30) | Not recurred in any later run (evidence 12, 13, 14, the reviews, and this close-out: 0 errors). **Cause not established; not resolved.** Under observation (D-463). |
| **S5S4-3**: holdings do not re-check the record's organisation (isolation rests on the routed port; proven by T12) | Observation; not a condition |
| **S5S4-4**: T10 unit-only; H1 caught by unit T4 only | Observation; as planned |
| **S5S4-5**: the T14 forbidden-word list would not catch e.g. `\PDO` or `app()` | Observation |
| **PBDIGIT-439**: NUL refusal at the Domain boundary (today refused by the store as an integrity failure) | Open, not authorised; package contract unchanged |
| **15 PBDIGIT-432 baseline failures** | Names in evidence 12 §8; unchanged in this run |
| **Assertion-count variance** across identical runs | Cause unknown; recorded (§C) |
| **The Architecture suite's 72 database-backed tests** | Never ran outside the harness (08006); not claimed as passing |

## H. Documentation audit (corrections made in this close-out)
**Stale status text found and corrected:**
- **Guides 06–10:** each status line still said "not yet reviewed" or "awaiting …". A dated **"Current status (2026-12-01, Step 3.5 close-out audit, D-468)"** line was added under each; the original lines are kept as written.
- **Guide index row 10** ("awaiting review"): corrected to closed (D-467).
- **Parent plan §15** (main tree): Step 3.3 was still unchecked; it now records D-464, 3.4 closed (D-467) and 3.5 in progress.
- **PBDIGIT-433 story:** "Step 3.5 not authorised" → authorised (D-468), in progress.

**Verified consistent:**
- evidence 08–15 (historical, unchanged; corrections made in later evidence, e.g. evidence 12 → 13, 14 → 15);
- guides 08–10 against the code (snippets abridged and labelled);
- DEVELOPMENT-STATUS, implementation roadmap and TODO (updated with each step's records);
- decision rows D-457 … D-468;
- no record claims a merge, a production caller, or that Step 4 or 5 has started;
- the EKS claims match the records.

**Not audited in depth:** `engineering/verification/observations/test-presence.jsonl` (an advisory log appended by the commit hook).

## I. EKS contribution
- **No EKS input was received for this Step 3.5 close-out.**
- **Step 3 as a whole:**
  - S-5 plan briefings `d3463541…` (refused, `UNRESOLVED_PATH`) and `6aec3cbf…` (delivered, non-authoritative Membership pilot; nothing rested on it alone);
  - Step 3.4 briefing `5ddae63e…` (refused, `MISSING_PACKAGE`; nothing supplied) and one L1 hook reminder;
  - the EKS-117 instruction in `.claude/CLAUDE.md`.
- **No architectural answer in Step 3 came from EKS.**
- **Separately**, the concurrent commit `e97f3612d` propagated EKS-119 hook tooling into this branch. That is EKS infrastructure, not an EKS contribution to S-5.

## J. Conclusion
**READY FOR INDEPENDENT REVIEW.**
- The Step 3 implementation, verification and evidence are consistent.
- The baseline reproduces by name.
- No new failure, error or boundary violation was found.
- Stale status text was corrected transparently.
- **No blocker was found.**

Session A does not accept its own close-out. The Principal decides after an independent review.
