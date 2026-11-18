# P-O-1: D-177 §12 rule-to-test traceability (Membership S2), 2026-11-18

**Obligation:** P-O-1 in PBDIGIT-385 ("map D-177 §12 row by row to named tests; today mapped by file only").
**Source of the rules:** `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md` §12 (accepted, D-177). The row numbers quoted are that design's decision-table rows.
**Prepared by:** Claude (Session A). **This is evidence, not acceptance.**

**Verification status:**
- **all unit tests named below passed on 2026-11-18:** the Membership Organisational unit suite, 628 tests;
- **the PostgreSQL tests passed** in the isolated cluster on 2026-11-18 (629 tests);
- the strengthened `PostgresGroupSizeBoundTest` was run again separately (210 assertions OK).

## 1. The table

| # | §12 property (business meaning) | Implementation | Named tests | Status |
|---|---|---|---|---|
| 1 | **Renew, Suspend and Restore never change `coverage`** (INV-COV, row 23): they change when a member is in force or restricted, never the span of membership | `Member::decideRenew`, `decideSuspend`, `decideRestore`; resolution in the kernel | `RenewTest::test_row23_a_renewal_never_changes_coverage`; `SuspendRestoreTest::test_row23_suspension_and_restoration_change_neither_coverage_nor_the_time_in_force`; `PostgresRenewTest::test_c1_carries_the_changed_in_force_and_the_unchanged_coverage` | **proven** |
| 2 | **`inForce = ⋃ term segments ∩ lifetime`; `IsMember` ≡ in force at t** (§2) | kernel resolution | `CoverageAndStandingIntervalsTest::test_coverage_and_in_force_agree_with_the_point_predicates_everywhere`, `…test_in_force_is_always_within_coverage`, `…test_a_lapsed_period_stays_inside_coverage_but_not_in_force` | **proven** |
| 3 | **A late renewal keeps the gap; an expressly back-dated one closes it** (rows 3, 4; INV-12) | `decideRenew` | `RenewTest::test_row3_a_late_renewal_keeps_the_lapsed_gap`, `…test_row4_an_expressly_back_dated_renewal_closes_the_gap` | **proven** |
| 4 | **A renewal after an End is refused, and accepted again after the End is annulled** (rows 5, 21) | `decideRenew`, `decideAnnul` | `RenewTest::test_row5_a_renewal_after_a_formal_end_is_refused`, `…test_row21_after_the_end_is_annulled_a_renewal_is_accepted_again` | **proven** |
| 5a | **Open-ended and finite terms** (§3) | `decideAdmit`, `decideRenew` | `AdmissionTest::test_term_case_a_finite_initial_term`, `…test_term_case_b_unlimited_initial_term`; `RenewTest::test_an_open_ended_renewal_is_in_force_until_ended`; `PostgresRenewTest::test_an_open_ended_renewal_round_trips` | **proven** |
| 5b | **A release-1 admission without a term is refused** (§3) | `AdmitMemberHandler` (refuses before asking anyone) | `MembershipCommandHandlersTest::test_d177_3_a_release_1_admission_must_state_its_term` (**moved there, unchanged, by PBDIGIT-388 T-11**) | **proven** |
| 5c | **An attested import without a term is allowed and starts lapsed** (§3) | kernel only: `decideAdmit` with attested provenance | `AdmissionTest::test_term_case_c_admission_without_an_initial_term_is_lapsed`, `…test_rule_and_attested_provenance_exist`; `RenewTest::test_a_period_admitted_without_a_term_becomes_in_force_from_its_renewal` | **kernel proven; no import use case exists in S2** (none is in scope). Gap to carry into any future import story |
| 6 | **Suspension rows 9 … 16** (§5): open-ended and fixed suspensions, restore, one live restore, no suspension of a lapsed or ended membership | `decideSuspend`, `decideRestore` | `SuspendRestoreTest::test_row9_…`, `test_row10_…`, `test_row11_…`, `test_row12_…`, `test_row13_…`, `test_row14_…`, `test_row15_…`, `test_row15b_…`, `test_row16_…`; also row 8 `test_row8_a_renewal_while_suspended_is_accepted_and_the_term_runs` | **proven**, one named test per row |
| 7 | **Annul and Correct rows 17 … 20** (§11) | `decideAnnul`, `decideVoid`, `decideCorrect` | row 17 `RenewTest::test_row17_annulling_a_renewal_removes_its_segment_from_then_on`; row 18 `SuspendRestoreTest::test_row18_annulling_a_suspension_removes_the_restriction_and_orphans_its_restore`; row 19 `SuspendRestoreTest::test_row19_annulling_a_restore_lets_the_suspension_run_again`; row 20 `RenewTest::test_row20_correcting_a_renewal_changes_its_until_d237` (**renamed by PBDIGIT-388 T-11**) | **proven** |
| 8 | **`knownAt(τ)` before the record time hides the fact** (row 22) | kernel `knownAt` | `RenewTest::test_row22_a_renewal_is_not_visible_before_its_record_time`; `SuspendRestoreTest::test_row22_neither_fact_is_visible_before_its_record_time`; `CoverageAndStandingIntervalsTest::test_coverage_as_known_at_tau_uses_only_facts_recorded_by_tau`; `PostgresSuspendRestoreTest::test_the_reloaded_member_knows_what_was_known_when` | **proven** |
| 9 | **Grouped resolution: one refusal → none applied; ungrouped: per-member outcomes** (§7) | `ApplyPushedPart::renew`, `PostgresGroupAppend` | `PostgresGroupedRenewalTest::test_c3_a_record_time_failure_of_the_last_member_leaves_nothing_for_anyone`, `…test_c3_a_group_renews_every_member_and_its_receipt_names_every_pair`, `…test_an_ungrouped_renewal_is_appended_with_its_receipt_in_one_transaction`; `ApplyPushedPartTest::test_s2_6c_an_ungrouped_renewal_extends_the_named_period`; **the real 200 cap:** `PostgresGroupSizeBoundTest::test_c3_a_group_at_the_bound_applies_within_the_budget_and_one_more_is_refused` | **proven** (see §2 on the 200 cap) |
| 10a | **Authority: NotAuthorised and Undetermined are refused and record nothing** (§8) | handlers through `AuthorityCheckPort` | `AuthorityContractTest::test_undetermined_is_not_not_authorised_and_records_nothing`; `MembershipCommandHandlersTest::test_an_unauthorised_admission_creates_nothing`; `CorrectAndVoidMembershipRecordTest::test_not_authorised_and_undetermined_change_nothing_and_come_before_not_found` | **proven** |
| 10b | **Authority: a *missing* answer is refused** (§8) | the port cannot return "nothing" (`check(): AuthorityDecision`); a failing adapter throws | `AuthorityContractTest::test_pbdigit388_t8_a_failing_authority_check_records_nothing_and_surfaces` (PBDIGIT-388 T-8; RED against a mutant that swallowed the failure) | **proven** (was GAP) |
| 10c | **Evidence is stored with `evaluatedFor` ≠ `checkedAt`** (§8) | `AuthorityEvidence` (`checkedAt`), `AuthorityBasis` (`evaluatedFor`) | `AuthorityContractTest::test_the_basis_is_recorded_on_the_fact`, now asserting both on one recorded fact and that they differ (PBDIGIT-388 T-9; RED against a mutant conflating them) | **proven** (was PARTIAL) |
| 11 | **C1 is emitted with changed `inForce` / `suspended` and unchanged `coverage`** (§10) | `PostgresMemberRepository` C1 outbox | `PostgresRenewTest::test_c1_carries_the_changed_in_force_and_the_unchanged_coverage`, `…test_a_renewal_inside_the_existing_term_writes_no_c1`; `PostgresSuspendRestoreTest::test_c1_carries_the_changed_suspended_intervals_and_nothing_else`, `…test_a_restriction_that_changes_nothing_writes_no_c1` | **proven** |
| 12a | **Architecture: the kernel is pure** (§6) | — | `MembershipSemanticKernelPurityTest` (5 tests: imports, no framework, persistence, HTTP, clock or randomness, no other context's vocabulary) | **proven** |
| 12b | **Architecture: no payment types** (§6) | — | `MembershipSlice1aBoundaryTest::test_no_governance_election_or_finance_vocabulary_in_membership` (pattern now includes `Payment`) + `…::test_pbdigit388_t10_the_vocabulary_guard_forbids_payment_words` (PBDIGIT-388 T-10; RED before `Payment` was added) | **proven** (was PARTIAL) |
| 12c | **Consumers (Deliberation, Communication) compute `InForceUnrestricted`; Organisation never does** (§10, F-01) | consumers do not exist | — | **OPEN: P-O-2** (needs S5 / S6) |

**Update after PBDIGIT-388 (2026-11-18):** 10b, 10c and 12b are now proven, and 5b and 7 are fixed. **17 of 18 sub-rows are proven:**
- 5c is kernel-only (no import use case exists in S2);
- 12c is open by design (P-O-2).

## 2. The 200-member cap (D-287): correction of an earlier statement

- **Earlier claim, wrong:** on 2026-11-18 I wrote, and the architect repeated, that the cap's refusal was "tested only with an injected bound of 1". It appears in guide 43 and the session log, and was quoted in reviews.
- **What is true:** `PostgresGroupSizeBoundTest` already ran against the **real** `ApplyPushedPart::MAX_GROUP_SIZE`:
  - 201 members are refused as `group-too-large`;
  - 200 members are applied in one transaction (1.273 s, budget 2.0 s);
  - it ran in today's default cluster.

  The injected bound of 1 is a *second*, unit-level test (`ApplyPushedPartTest::test_c3_a_group_above_the_size_bound_is_refused_never_split`).
- **What was missing and is now added (Work B):** the test now also asserts that the refused 201-group **wrote nothing**:
  - no renewal fact for any of the 201 members;
  - no group marker;
  - exactly one final `inapplicable / group-too-large` outcome with no facts. That single outcome is by design: the push contract records one final outcome per part (D-248).

  It also asserts that the constant is 200. GREEN, 210 assertions.
- **Honest RED note:** these are characterisation assertions of behaviour that was already correct. No RED could be produced without breaking production code.

## 3. Result for P-O-1

All 12 §12 properties are mapped to named tests, in 18 sub-rows:

| Result | Count | Rows |
|---|---|---|
| Proven | 13 | of which 2 have naming weaknesses (5b, 7) |
| Kernel-only | 1 | 5c (no import use case exists in S2) |
| Partial | 2 | 10c, 12b |
| Gap | 1 | 10b, the missing authority answer |
| Open by design | 1 | 12c (P-O-2) |

**P-O-1 status: the mapping is DONE; the proof is NOT complete.** The three small test-first fixes (10b, 10c, 12b) and two renames are proposed. They are not done here: closing them changes test files only, and each needs a RED first.

**Traceability:** D-177 §12 · D-287 · PBDIGIT-354 · PBDIGIT-385.

## 4. P-O-4: full mutation run (run 2 complete)

**Scope.**
- **Source:** `app/Contexts/Membership/{Domain,Application}/Organisational/`.
- **Tests:** the database-free Membership Organisational unit tests (628 tests, 662,802 assertions).
- **Not included:** the PostgreSQL tests (races, C1 outbox, the real 200 cap). Infrastructure mutants are therefore out of scope.
- **Tooling:** Infection 0.29.14 with pcov coverage and a scratch-only configuration; the repository's `infection.json5` was not changed. 8 threads.

**Run 1 (timeout 60 s per mutant): NOT complete.** 74 s.

| Result | Count |
|---|---|
| Mutants generated | 1,958 |
| Killed | 1,073 |
| Escaped | 171 |
| Not covered | 66 |
| Errored | 1 |
| Timed out | 0 |
| Ignored | 0 |
| **Skipped** (their covering tests take longer than 60 s) | **647** |

- MSI 81 %, covered-code MSI 86 %.
- **The 647 skipped mutants are in the core kernel:** `Member.php` 235, `Resolution.php` 129, `StorableValidTime` 36, `IntervalSet` 36, `InvariantSet` 32, `Interval` 30, and others.
- **Run 1's numbers are not a full measurement.**

**Escaped mutants that point to missing tests for implemented rules (run 1):**
- **`ApplyPushedPart`: a person named twice in one renewal group is refused (`item-n:duplicate-person`).** No test exists anywhere.
- **The annulment equivalent (`target-n` duplicate member):** no test.
- **The exact boundary:** a group of exactly the maximum is applied. Only the PostgreSQL test proves it (`>` → `>=` escapes at unit level).
- The retry-loop bounds (`GROUP_ATTEMPTS`): proven only by the PostgreSQL race tests.

Most other escapes are message-text mutations (`Concat`, `UnwrapTrim`, `CastString`). They are probably equivalent or harmless; this is to be confirmed one by one.

**Run 2 (timeout 400 s): COMPLETE.** 762 s. Evidence: `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`.

| Result | Count |
|---|---|
| Mutants generated | 1,958 |
| Killed | 1,683 |
| Escaped | 206 |
| Not covered | 66 |
| Errored | 3 |
| Timed out | 0 |
| **Skipped** | **0** |

MSI **86 %**, mutation code coverage 96 %, covered-code MSI 89 %.

**Escaped mutants, classified.** The highest-risk ones were read one by one. **The rest are classified by mutator kind, not individually confirmed.**

| Class | Examples | Meaning |
|---|---|---|
| **Missing test for an implemented rule** (real gaps) | `ApplyPushedPart` duplicate person in a renewal group (`item-n:duplicate-person`) and duplicate target in an annulment group: **no test at all** · `Member::__construct` stored-log checks (seq order 1..n; `recordedAt` never decreasing), mutant `Foreach_` line 26 · stored-log guard "a Correct may not correct a Suspend" (D-241), line 92 · the kernel's own finite-date guard `requireFiniteDates` (4 call sites); only the command boundary is tested · `Interval::isAdjacentTo`, both directions · the exact group boundary (`>` → `>=`) at unit level | tests to add, test-first: **PBDIGIT-388** |
| **Probably equivalent** | `TrueValue` on maps read only with `isset()` (Member line 102; Resolution lines 200, 222, 260); `Throw_` / `MatchArmRemoval` on unreachable `default` arms (Resolution lines 162–167, 326–329); `UnwrapArrayValues` where order or keys are re-normalised | no behaviour difference expected; confirm while doing PBDIGIT-388 |
| **Message and string mutations** | `Concat`, `ConcatOperandRemoval`, `UnwrapTrim`, `CastString` (≈ 92) | refusal-reason texts and keys are mostly not asserted character by character; decide per case whether the text is part of the contract (e.g. push outcome reasons are published language) |
| **Covered only by PostgreSQL tests** | retry-loop bounds (`GROUP_ATTEMPTS`), the real 200 cap | killed by the PostgreSQL suites, which are outside this run's scope |

**Run 3 (after PBDIGIT-388, 2026-11-18):**
- Same scope and configuration: 1,958 mutants · **1,695 killed** · 197 escaped · 63 not covered · 3 errored · 0 skipped; 962 s.
- **All targeted mutants are killed** except two equivalent `TrueValue` mutants (an `isset()`-only map).
- 0 newly escaped.
- Evidence: `docs/publicdigit/membership/evidence/2026-11-18-pbdigit388-mutation-rerun/`.

**P-O-4 status: the full run is DONE for its declared scope** (Domain and Application, database-free tests). **Closing the obligation is the Principal's acceptance;** the follow-up tests are in PBDIGIT-388.
