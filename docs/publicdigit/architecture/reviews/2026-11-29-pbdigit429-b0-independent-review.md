# PBDIGIT-429 B0 — independent read-only review

| | |
|---|---|
| **Story** | PBDIGIT-429 (GB-5 / MEM-12 B0): characterisation tests over the existing Membership C2 `CoverageKnownAt` for S-4 attested memberships |
| **Under review** | branch `membership/pbdigit429-b0-c2-attested-evidence` (worktree `nrna1-pbdigit429`), base `9a04e0cf9`, commits `68ffd42f4`, `a7c75a1eb`, `7e3827e18` (HEAD) |
| **Plan / decisions** | plan Rev 3 `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md`; D-450 (B-1, B-2); D-451 |
| **Reviewer** | independent read-only reviewer (did not write any of the work); commissioned 2026-11-29, with the Principal's amendment (outcome labels, evidence classification, gate judgement, fault reversion, explicit listing) |
| **Date** | 2026-11-29 |

## Verdict (recommendation only — the Principal decides acceptance and merge)

**APPROVE WITH CHANGES.**

No BLOCKER and no MAJOR finding. No scope violation. No database-safety concern. No unresolved test defect: all six tests pass in my own isolated run, and T-6 passes unchanged. The requested changes are documentation corrections plus two evidence gaps. None of them requires a change to the tests' assertions or to any production code.

Finding counts: **BLOCKER 0 · MAJOR 0 · MINOR 3 · NIT 2** (plus observations, which are not findings).

**Explicit listing (amendment item 5):**
- MAJOR findings: **none**.
- Scope violations: **none**.
- Safety concerns: **none**.
- Unresolved test defects: **none**.

## Findings register

| ID | Sev. | Where | Evidence | Correction |
|---|---|---|---|---|
| **F-1** | MINOR | `developer_guide/membership/46_mem12_b0_c2_over_attested_memberships.md:59` (F-T3 row); `AttestedMembershipStandingThroughC2Test.php:144-157` | Guide 46 describes F-T3 as "an import appends over a recorded membership (`attestedCorrespondence` returns null)". The run in `ev-fault-t3/suite.txt` shows that **no append happened**. The handler fell through to a different refusal, `OverlappingMembershipPeriods`, and the test failed at `:150`, the refusal-reason assertion. So the plan's named fault ("a handler that appends on 'already recorded'", plan §6 T-3) was **not exercised**. The C2-equality assertion `:156` was never shown to fail. By construction, a real append would make the scripted clock throw (`record()` sets `readings = []` for the refused rows), so the test would still fail. It would fail through the clock harness, though, not through C2. | Reword the F-T3 row to say what was observed: the planted fault produced `overlapping_membership_periods` and was caught at the refusal-reason assertion. State that a true append is caught by the empty scripted readings, not by the C2 comparison. Optionally, in a later authorised slice, plant an append-forcing fault to show it. |
| **F-2** | MINOR | `AttestedMembershipStandingThroughC2Test.php:159-174` vs plan Rev 3 §6 T-7 | The plan says to count facts and `MembershipCoverageResolved` outbox rows "before and after the C2 calls of **T-1…T-4**". T-7 is a stand-alone test with three **non-routed** C2 calls: τ now, τ before recording, and an unknown holder. The routed production-binding C2 path used in T-4/T-5 is not covered by a read-only count. This is a narrowing of the approved assertion. It is not recorded as a deviation in guide 46 or the story. | Record it as a deviation from plan §6 T-7 for the Principal. Alternatively, in a later authorised slice, add the same before/after counts around the routed C2 calls in T-4. |
| **F-3** | MINOR | guide 46:60-61 (F-T4, F-T5) vs plan §6 T-4/T-5 "fault" column | The plan names "a repository bound to one fixed connection" as T-4's fault. The planted F-T4 removes the organisation check in `CoverageKnownAt::answer`. It was caught, but as `SOURCE_NOT_LEDGER` instead of `CROSS_ORGANISATION` (`ev-fault-t4/suite.txt`), because a second layer refused. The repository-binding property (own facts from own database) was **not** fault-demonstrated. By reasoning, the own-term assertion (`MembershipThroughRoutingTest.php:653`, different terms per organisation) would catch it. T-5's third branch (an unreadable registry raises) also has no planted fault. Here too the code reading is sound: a swallowed error yields a refusal or a completed answer, and either reaches `$this->fail`. | State in guide 46 that F-T4 targets the organisation check and not the plan's named fixed-connection fault, and that T-4's data-isolation half and T-5's "raises" half rest on reasoning, not on a planted fault. |
| **F-4** | NIT | guide 46:113 | "See the PBDIGIT-429 completion report". No such path exists on the branch. The run evidence lives in `docs/eks/evaluation/20261129-eks-108-pbdigit429-b0-evidence/`, on the main line (`37d52acf6`). | Cite the evidence folder path. Note that its placement is PENDING, per its README. |
| **F-5** | NIT | guide 46:117-118; `ev-baseline` vs `ev-regression` | The regression made **18 285** assertions over 428 tests. The baseline made **18 288** over 422 tests. The 6 new tests add 63, so the pre-existing tests made about 66 fewer assertions on the B0 run. The failure set is identical, and the most plausible cause is the timing/outage failures aborting at different points. The guide does not mention this. | Add one sentence noting that assertion counts vary with the pre-existing timing failures, and that the comparison rests on the identical failure set. |

**Observations (not findings):**
- O-1: Under the default `phpunit.xml`, the `Feature` suite includes `AttestedMembershipStandingThroughC2Test`. With no `MEMBERSHIP_PG_TEST_DB`, `MembershipPgIsolatedDatabase::confinedConnections` returns null (`tests/Support/MembershipPgIsolatedDatabase.php:48-50`), so the test would run on `nrna_test`. That database is pinned by `tests/bootstrap-test-database.php` and checked by `TestDatabaseSafety`. It is **not** the development database. The T-4/T-5 tests skip there (`MembershipThroughRoutingTest.php:89-91`). This posture is pre-existing for every Membership PostgreSQL test and was not introduced by B0. Guide 46:66 correctly says never to use the default configuration.
- O-2: `MembershipThroughRoutingTest::test_t7_…` and `test_t12_…`, in the same file as T-4/T-5, fail at base and on B0 alike ("nothing written centrally for A", `:215`). These failures are pre-existing and outside B0, but they sit in the harness that B0 extends.
- O-3: The guide index jumps from row 43 to row 46. Rows 44 and 45 are missing, as is guide 45, which exists on disk. This is pre-existing and noted in the story's §Risks item 2. B0 correctly added row 46 only.
- O-4: The `ev-regression` run is on `68ffd42f4`, not HEAD. The two later commits are documentation-only. My own run is on HEAD `7e3827e18`.
- O-5: Every run reports one deprecation, including the baseline. It is not B0-related.

## Per-item results

| # | Check | Result |
|---|---|---|
| 1 | Diff boundary | **VERIFIED.** `git diff --name-status 9a04e0cf9..7e3827e18` shows exactly four files: A `AttestedMembershipStandingThroughC2Test.php` (175+), M `MembershipThroughRoutingTest.php` (85+, **0 deletions**: additions only), A guide 46 (123+), M `00_index.md` (1+, row 46 only). `git diff --quiet 9a04e0cf9 HEAD -- app database routes config tests/Architecture` is clean. `MembershipLedgerIsolationTest` is unchanged. There is no C1/C2 contract change and no read model, store or projection. |
| 2 | Tests vs plan | **VERIFIED WITH OBSERVATIONS** (F-1, F-2, F-3). T-1: personRef, `membershipId` null, `seq 1`, coverage `[[e,null)]`, inForce `[[e,u)]`, suspended `[]`, plus τ₀ < recording gives `seq 0` with empty lists. This matches plan §6. T-2: inForce `[]` for a null term, grounded in `Admit.php:10-11` (verified), so R-1 did not trigger. T-3: both refusal reasons are asserted, plus `assertEquals` on the whole item (F-1). T-4: two **really routed** organisations, A and B, each set up through `routedTo` against `platform_pg_org_a` / `_b`, with different terms so origin is visible. Foreign holder gives an empty item and the other organisation gives `CROSS_ORGANISATION`, in both directions. T-5: routed → answered; `markMigrationFailed` → `SOURCE_NOT_LEDGER`; registry table renamed → `QueryException` raised, otherwise `$this->fail`. This covers routed → refusal → raises, never "not a member". The rename is undone by `PlatformPgIsolatedDatabases::reset()` (DROP/CREATE schema) in each `setUp`, the same pattern as the existing `:286`. T-7: read-only counts `[1,1]` before and after (F-2). Planted faults F-T1, F-T2(b), F-T4, F-T5 and F-T7 each target the property their test claims, and each fails at the named assertion in its evidence file. F-T3 does not do what the guide says (F-1). The assertions are meaningful: exact readings, exact enums, exact interval lists. |
| 3 | Database isolation | **VERIFIED.** `scripts/testing/membership-pg.sh` refuses an unpinned image, a cached config and `APP_CONFIG_CACHE`. It starts a podman container on 127.0.0.1 at a random port with a random password, captures `system_identifier`, creates only `platform_pg_*` alongside `membership_pg_isolated`, exports `MEMBERSHIP_PG_*` itself (overwriting any caller value), and removes the container on exit. `tests/bootstrap-membership-pg.php:26-35` refuses unless the name is exactly `membership_pg_isolated`, the credentials come only from `MEMBERSHIP_PG_DB_*`, no config is cached, and a raw PDO connection matches both `system_identifier` and `current_database()`. Only then does it pin (`:38`). `MembershipPostgresTestCase::setUpTraits` drops unconfined pgsql connections and re-verifies, before `RefreshDatabase`. `phpunit.membership-pg.xml` sets no `DB_*`. I observed the refusal path myself (exit 1, `REFUSED [missing] MEMBERSHIP_PG_TEST_DB is not set`). On the harness path the B0 tests can reach only the throwaway cluster. See O-1 for the default-config path, which reaches `nrna_test` and never the development database. |
| 4 | Independent re-run | **VERIFIED.** See "Own runs". |
| 5 | Evidence integrity | **VERIFIED.** `sha256sum -c SHA256SUMS` returns OK for all 10 `ev-*` folders. The baseline is on commit `9a04e0cf9` (422 tests, 15 failures, exit 1). The regression is on `68ffd42f4` (428 tests, 15 failures, exit 1). The sorted failure-name lists are **identical** (`diff` empty). The 15 are listed in my scratch file `/tmp/pbdigit429-review/ev-baseline.fails`, and none is a B0 test. `t6.txt` shows 2 tests OK. `arch-dbfree.list` lists 56 files. Caveat: the checksums were produced by the same harness run as the content, so they prove the files have not changed since, not that the files are authentic (see classification). |
| 6 | B-2 boundary and documentation | **VERIFIED WITH OBSERVATIONS** (F-1, F-3, F-4, F-5). The test docblocks (`AttestedMembershipStandingThroughC2Test.php` header; T-4 docblock "B-2: Membership-side evidence only") and guide 46:17 say B0 "does not satisfy A-9". No text claims that A-9 is satisfied. The direction rule is respected: the tests live in the Membership and Platform test namespaces, there is no Communication or Deliberation code, and guide 46:6-11 and 109 restate CR-02:37 / D-210. Guide 46 is accurate on purpose, test table, isolation gate (cited line numbers checked), how to run, and pitfalls, including R-2 at :110. Traceability is present. The citations `CoverageKnownAt.php:72-73` and `Admit.php:10-11` were checked against the code. The index change is row 46 only. |
| 7 | Scope | **VERIFIED.** The diff contains no K-4, `MembersOfScopeAsAt`, `MembershipCoveragePort`, M-S1, S-2b, S-5, S-6e, S-7 or Newsletter code. These names appear only as out-of-scope statements in guide 46. |

## Own runs (isolated only)

| Run | Command | Result |
|---|---|---|
| R-1 | In `nrna1-pbdigit429` at HEAD `7e3827e18`: `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 MEMBERSHIP_PG_EVIDENCE_DIR=/tmp/pbdigit429-review/run-b0 bash scripts/testing/membership-pg.sh --filter 'AttestedMembershipStandingThroughC2Test\|pbdigit429'`. The digest is the one recorded 274 times in existing `docs/publicdigit` evidence. | **exit 0**. Guard line: "cluster system_identifier and current_database() = 'membership_pg_isolated' confirmed"; system_identifier 7713698978490667042; server 15.19; **Tests: 6, Assertions: 63, Deprecations: 1**. This matches the implementer's `ev-green1` count. My own SHA256SUMS check: OK. |
| R-2 | `vendor/bin/phpunit -c phpunit.xml tests/Architecture/MembershipLedgerIsolationTest.php` (database-free) | **exit 0**, OK (2 tests, 3 assertions), including the planted-dependency self-test. |
| R-3 | `env -u MEMBERSHIP_PG_TEST_DB vendor/bin/phpunit -c phpunit.membership-pg.xml --filter AttestedMembershipStandingThroughC2Test` (refusal path; the bootstrap exits before Laravel loads) | **exit 1**, `REFUSED [missing] MEMBERSHIP_PG_TEST_DB is not set`, no test ran. |

After the runs, the regenerated `bootstrap/cache/services.php` was restored with `git checkout -- bootstrap/cache/services.php`. The worktree is clean (`git status --short` is empty), and no harness container remains. Nothing ran on `nrna_test`, no full suite ran, and no migrate or db command was issued by me.

## Fault reversion and the invalid run (amendment item 4)

- **Faults reverted: VERIFIED.** The branch diff touches no file under `app/`, so no fault code was ever committed. The B0 worktree has no tracked modifications. My green run on HEAD (R-1) passes, which it would not do with any of F-T1, F-T2, F-T4, F-T5 or F-T7 present.
- **`ev-fault-t2` (invalid) and `ev-fault-t2b` (valid): preserved as described.** `ev-fault-t2` shows exit 0 with 1 test and 9 assertions, which is consistent with "the planted edit did not apply, so the test passed". The README labels it INVALID, kept for honesty. `ev-fault-t2b` shows exit 1, failing T-2 at `:138` with `inForce = [[2024-10-04, null)]`, which is exactly the "null term read as open-ended" fault. Both folders verify against their SHA256SUMS.

## Database-safety judgement on the accepted gate deviation (amendment item 3)

The Principal has accepted the deviation. My view is recorded here and does not re-decide it.

**In my judgement the deviation was technically justified.** The harness itself creates the `MEMBERSHIP_PG_*` variables (`membership-pg.sh:106-111`) and overwrites any value the caller has set. So a stop condition requiring them in the caller's shell tests the wrong thing: their absence beforehand is the expected state.

The safety property D-450 requires is "positively verify that the harness connects to an isolated test database". That property is enforced in code at three points, independent of the caller's shell:
- the bootstrap's name, system_identifier and current_database checks;
- the test case's confinement;
- the container being throwaway.

It is also observable in every run's guard line, which appears in all ten `ev-*` suite files and in my R-1. The refusal path is demonstrable (R-3). The Principal's recorded lesson, "test the safety property, not shell variables", matches what the code supports.

## EKS-108 evidence classification (amendment item 2)

**(a) Facts I verified myself**
- The four-file diff boundary, additions only to the routing test, and no production, migration, route, config or architecture-test change (git, against base `9a04e0cf9`).
- The test code and its correspondence to plan Rev 3 §6, as assessed above. The cited code lines `CoverageKnownAt.php:69-73` and `Admit.php:10-11` were checked.
- The isolation mechanism, read in the script, bootstrap, guard, profile, test case and config, plus the refusal path observed (R-3).
- My own green run on HEAD: 6 tests, 63 assertions, exit 0 on the throwaway cluster (R-1). T-6 green (R-2).
- All ten `ev-*` SHA256SUMS verify. The baseline and regression failure sets are identical, with the counts as stated.
- The content of the fault-run outputs: each fails at the named test and assertion, and `ev-fault-t2` is the invalid run.

**(b) Implementer claims I could not verify, and why**
- **Which source edit was planted for each fault.** The evidence folders contain only test output, never the planted diff. I can confirm that each output is consistent with the described fault: F-T1, F-T2b, F-T4, F-T5 and F-T7 are consistent, and F-T3 is not consistent with the description (F-1). I cannot confirm the edit itself.
- **That the evidence files were produced by the runs they describe, and copied unchanged.** The SHA256SUMS were produced by the same harness as the content, so they show the files have not changed since the checksum, not their provenance.
- **That the isolation gate was verified "before the first test run"**, as a matter of order in time. Only the per-run guard lines are evidenced.
- **That the 56 database-free architecture files are the complete set and include `ArchitectureRatchetTest`.** I did not re-run them. `arch-dbfree.txt` reports 0 failing.
- **"Secrets scanned before copying; none found"** (README). I did not scan the files' contents for credentials beyond what the harness's own check covers.

**(c) My own reviewer findings**
- F-1 … F-5 and O-1 … O-5 above.

**(d) Limitations of this review**
- I did not re-run the planted faults, because that would modify production files in the worktree, which my write boundary forbids. I did not re-run the full isolated Membership and Platform regression, nor the full Architecture suite, which is waived and resets `nrna_test`.
- I did not audit `TestDatabaseSafety` or `PlatformPgIsolatedDatabases::register` in depth.
- This is **one review of one experiment**. It establishes nothing about the causal effectiveness of EKS (EKS-108) or of the process that produced the work. It assesses only this branch against its plan and decisions.

## Independence declaration

- **Read:** the branch diff and both test files in full where changed; guide 46 and the index diff; plan Rev 3 (sections §1-§12, targeted); story PBDIGIT-429; D-450 and D-451; the evidence README, all `ev-*` `run.txt`, `suite.txt`, `suite.exit` and `SHA256SUMS`, `t6.txt` and `arch-dbfree.*`; `scripts/testing/membership-pg.sh`; `tests/bootstrap-membership-pg.php`; `phpunit.membership-pg.xml`; `phpunit.xml` (suites and DB pinning); `tests/bootstrap-test-database.php` (head); `tests/TestCase.php` (head); `MembershipPostgresTestCase`; `MembershipPgIsolatedDatabase`; parts of `DatabaseIdentityGuard`; `CoverageKnownAt.php`; `Admit.php`; `RegistryRoutedLedgerSource.php`; and the harness section of `MembershipThroughRoutingTest.php`. I opened no `.env*`, key, credential, `storage/**`, KnowledgeOS manual-theory or `P3B-HOLDOUT` file, and printed no credential.
- **Ran:** R-1, R-2 and R-3 above, plus read-only git and checksum commands. Scratch output is in `/tmp/pbdigit429-review/`.
- **Wrote:** only this file. Apart from the permitted restore of the generated `bootstrap/cache/services.php` in the B0 worktree, I modified, staged, committed or deleted nothing in either worktree, and ran no state-changing git command.
