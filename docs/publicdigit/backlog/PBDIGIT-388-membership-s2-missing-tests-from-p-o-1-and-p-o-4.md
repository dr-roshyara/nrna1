# PBDIGIT-388: Membership S2: tests missing for implemented rules (found by P-O-1 and P-O-4)

**Status:** OPEN (created 2026-11-18) · not yet authorised (test-only work; **no new decision needed**) · **Context:** Membership · **Kind:** test gaps for implemented behaviour
**Found by:**
- the P-O-1 traceability (`docs/publicdigit/membership/reviews/2026-11-18-p-o-1-d177-section12-traceability.md` §1);
- the P-O-4 mutation run (same document §4; evidence `docs/publicdigit/membership/evidence/2026-11-18-pbdigit385-p-o-4-mutation/`).

## Gaps

| # | Rule (already implemented) | Where | Found by |
|---|---|---|---|
| T-1 | a renewal group naming the same person twice is refused (`item-n:duplicate-person`) | `ApplyPushedPart::renew` | P-O-4 |
| T-2 | an annulment group naming the same member twice is refused (`target-n`) | `ApplyPushedPart` | P-O-4 |
| T-3 | a group of exactly the maximum is applied, at unit level | `ApplyPushedPart` (`>` vs `>=`) | P-O-4 |
| T-4 | a stored log out of seq order 1..n, or with decreasing `recordedAt`, is refused | `Member::__construct` | P-O-4 |
| T-5 | a stored Correct of a Suspend is refused (D-241) | `Member` stored-log checks | P-O-4 |
| T-6 | the kernel refuses infinite effective or decision dates itself | `Member::requireFiniteDates` (4 sites) | P-O-4 |
| T-7 | adjacency in both directions | `Interval::isAdjacentTo` | P-O-4 |
| T-8 | a missing or failing authority answer records nothing | handlers + `AuthorityCheckPort` | P-O-1 10b |
| T-9 | `evaluatedFor` ≠ `checkedAt` on a recorded fact | `AuthorityContractTest` | P-O-1 10c |
| T-10 | `Payment` is forbidden vocabulary in the kernel and application | `MembershipSlice1aBoundaryTest` | P-O-1 12b |
| T-11 | rename the row-20 test; move the admission-term test to an `AdmitMemberHandler` test | test files only | P-O-1 5b, 7 |

## Acceptance

- Each new test shows **RED first**: against a deliberate mutant of the named line, reverted afterwards. The behaviour already exists, so no production change is expected.
- **Any production change found necessary is stopped and reported**, not made.
- The re-run mutation scope kills the named mutants.
- Guide 43 is updated.

**Traceability:** D-177 §12 · D-241 · D-287 · PBDIGIT-354 · PBDIGIT-385.
