# PBDIGIT-388: Membership S2: tests missing for implemented rules (found by P-O-1 and P-O-4)

**Status:** **DONE 2026-11-18: all 11 items, test-only, no production change** (D-292 conditions met; Principal review pending).
- **(a) RED → GREEN:** T-1 … T-10 each RED against a deliberate, reverted mutant, then GREEN on unchanged code; T-11 is a rename and a move with assertions unchanged.
- **(c) No production change:** `git diff 16d7428fb -- app/` is empty.
- **(e) Mutation re-run:** run 3, 1,695 killed (was 1,683), 197 escaped (was 206), 0 newly escaped. All targeted mutants are killed except 2 equivalent ones. Evidence: `docs/publicdigit/membership/evidence/2026-11-18-pbdigit388-mutation-rerun/`.
- **Regression:**
  - database-free set: 1,266 tests OK;
  - Membership Organisational unit suite: 643 OK;
  - Architecture: 370 tests, **4 failures, the known Election ones (PBDIGIT-358)**.
- *History:* IN PROGRESS, 10 of 11 (commit `d72d72c8b`) · OPEN (created 2026-11-18) · not yet authorised.
**Found by:**
- the P-O-1 traceability (`docs/publicdigit/membership/reviews/2026-11-18-p-o-1-d177-section12-traceability.md` §1);
- the P-O-4 mutation run (same document §4; evidence `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`).

## Gaps

| # | Rule (already implemented) | Where | Found by |
|---|---|---|---|
| T-1 | a renewal group naming the same person twice is refused (`item-n:duplicate-person`) | `ApplyPushedPart::renew` | P-O-4 |
| T-2 | an annulment group naming the same record twice is refused (`target-n:duplicate-record`) | `ApplyPushedPart::annulGroup` (line ~203) | P-O-4 |
| T-3 | a group of exactly the maximum is applied, at unit level | `ApplyPushedPart` (`>` vs `>=`) | P-O-4 |
| T-4 | a stored log out of seq order 1..n, or with decreasing `recordedAt`, is refused | `Member::__construct` | P-O-4 |
| T-5 | a stored Correct of a Suspend is refused (D-241) | `Member` stored-log checks | P-O-4 |
| T-6 | the kernel refuses infinite effective or decision dates itself | `Member::requireFiniteDates` (4 sites) | P-O-4 |
| T-7 | adjacency in both directions, and non-adjacent is false. **Strengthen** `IntervalAlgebraTest::test_adjacent_intervals_are_disjoint_not_overlapping`, which asserts one direction only | `Interval::isAdjacentTo` | P-O-4 |
| T-8 | a missing or failing authority answer records nothing | handlers + `AuthorityCheckPort` | P-O-1 10b |
| T-9 | `evaluatedFor` ≠ `checkedAt` on a recorded fact | `AuthorityContractTest` | P-O-1 10c |
| T-10 | `Payment` is forbidden vocabulary in the kernel and application | `MembershipSlice1aBoundaryTest` | P-O-1 12b |
| T-11 | rename the row-20 test; move the admission-term test to an `AdmitMemberHandler` test | test files only | P-O-1 5b, 7 |

## Decision brief for the Principal (2026-11-18; list re-verified against the repository)

**What this is:** tests only, for rules that are **already implemented and already accepted**. No new business rule is introduced and no production behaviour changes. If one of them turns out to need a production change, the work stops at that test and asks.

| # | Why it is needed (plain language) | Rule protected | RED: the deliberate mutant (reverted after) | GREEN | Production change? |
|---|---|---|---|---|---|
| T-1 | a Governance decision listing one member twice must not renew them twice | D-177 C-3, D-273 (one outcome per member) | remove the `isset($seen[...])` check | unchanged code refuses `item-2:duplicate-person` and writes nothing | no |
| T-2 | an annulment naming one record twice must not annul twice | D-273 | remove the duplicate check | refuses `target-2:duplicate-record` | no |
| T-3 | a group of **exactly** the limit must be applied at unit level, not only in PostgreSQL | D-287 (200 cap) | `>` → `>=` | `maxGroupSize: 2` with 2 items applies | no |
| T-4 | a stored history in the wrong order must never be loaded as truth | append-only ledger, record-time order (D-206, D-209) | empty the constructor's check loop | out-of-order seq and decreasing `recordedAt` throw | no |
| T-5 | a stored "correction of a suspension" must be rejected when loading | **D-241** | `instanceof Suspend` → `false` | loading such a log throws | no |
| T-6 | the kernel itself refuses an infinite effective or decision date; it does not rely on the command layer | kernel input validity; its command-layer twin is already tested (`MembershipCommandHandlersTest::test_a_command_cannot_express_an_infinite_effective_or_decision_date`) | remove a `requireFiniteDates` call (×4) | each decide method throws | no |
| T-7 | "adjacent" must hold in both directions and be false otherwise | coverage / in-force interval algebra (D-177 §2) | negate either operand of the `||` | the reverse pair is adjacent; a gap pair is not | no |
| T-8 | when the authority service fails, nothing may be recorded | D-177 §8, D-238 | (mutant: catch and record) | an authority double that throws → no fact, no Member, the exception surfaces | no |
| T-9 | "evaluated for" (the decision date) and "checked at" (the check instant) must stay distinct | D-12, D-202 evidence fields | swap the two fields | both asserted on one recorded fact, with different values | no |
| T-10 | Membership code must not speak about payments (Finance owns them) | D-220, D-214 ownership | plant a `Payment` class in a fixture | the guard pattern includes `Payment` | no (test pattern only) |
| T-11 | readable traceability: the row-20 test name; the admission-term test in an admission test file | P-O-1 | — (rename and move; the assertions are unchanged) | same assertions pass | no |

**Estimated size:** about 11 small tests in 6 files. Plus a re-run of the mutation scope (≈ 13 min) to show the named mutants killed.

**Not covered here:** the PostgreSQL-only proofs (races, C1 outbox, the real cap). They already have their own tests, outside the mutation scope.

## Acceptance

- Each new test shows **RED first**: against a deliberate mutant of the named line, reverted afterwards. The behaviour already exists, so no production change is expected.
- **Any production change found necessary is stopped and reported**, not made.
- The re-run mutation scope kills the named mutants.
- Guide 43 is updated.

**Traceability:** D-177 §12 · D-241 · D-287 · PBDIGIT-354 · PBDIGIT-385.
