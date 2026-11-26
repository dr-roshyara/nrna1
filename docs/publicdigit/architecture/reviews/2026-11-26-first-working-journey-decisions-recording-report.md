# First working journey: decisions recorded (reconciliation report)

**Date:** 2026-11-26 · **Author:** Session A · **Kind:** decision recording and reconciliation only.

**Authority:** the Principal DDD Architect's review of Session C's brief (`2026-11-26-first-working-journey-principal-decision-brief.md`), accepted by the Principal ("I accept the recommendations written in the document").

**Correction annotations (2026-11-26).** These follow the independent verification `2026-11-26-first-working-journey-decisions-recording-independent-verification.md` (ACCEPTABLE WITH NON-BLOCKING FINDINGS). The original text below is kept; corrections are marked *[corr. F-n]*.
- **F-1:** the advisory review is now saved as `2026-11-26-first-working-journey-principal-architect-advisory-review-provenance.md` and cited from register §11.205.
- **F-5:** the D-383 enforcement sentence is annotated as an implementation elaboration, not a separate decision.
- **F-6:** D-386's provenance wording is corrected.
- **F-2 … F-4:** see §2 and §6.

## 1. Decisions recorded
In the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, new **§11.205**. The next free number is now **D-387**.

| # | Item | Recorded as |
|---|---|---|
| D-383 | DM-4 (a) | an organisation's own register is its starting record at joining, not a D-160 migration. **Guard:** never a route for legacy PublicDigit data (cutover, D-219 (1)) |
| D-384 | DM-1 (a) | an attested import records **existing** memberships; it is not an admission. Admission, attested recording and migration are three distinct events. No re-admission of existing members. **The import's acceptance requires standing established from evidence** (the empty-audience risk) |
| D-385 | I-6 (a), **in principle** | the accepted bootstrap design plus Platform founding step 6 (development and test, when authorised); its invariants kept; **the bootstrap is identity binding, not authority**; no Platform staff authority |
| D-386 | DM-6 (a), **in principle** | `manage-claims` is held by an office designated by a recorded resolution part; the first designation may name the founding registrar. **The bootstrap grants no `manage-claims`**; the first designation needs a non-circular authoritative basis; the exact chain is a plan contract item |

**Deliberately NOT recorded:**
- **the D-200 (4) pilot risk acceptance:** the review requires a named pilot organisation, and none is named;
- **the I-6 go:** D-244 (4) still prohibits it;
- any implementation authorisation.

## 2. Files modified
| File | Change |
|---|---|
| the decision register | §11.205 (D-383 … D-386); next free number D-387 |
| `docs/publicdigit/architecture/reviews/2026-11-26-dm-1-to-dm-8-principal-decision-brief.md` (Session A's) | one **annotation row** in the header: what has been decided since. The brief's text is unchanged |
| `docs/publicdigit/DEVELOPMENT-STATUS.md` | one line: next free number D-383 → **D-387** |
| this report | created |

*[corr. F-2]* **The status file's committed diff (in `81499b0d0`)** shows "Next free decision number" **D-369 → D-387**, because the committed baseline still said D-369.
- The intermediate values (D-375, D-382, D-383) were never committed.
- The same diff also carries **generated lines** (HEAD, commit count, uncommitted count) written by `.claude/scripts/development-status-sync.php`.
- **Session A's manual edits were only to the "Next free decision number" line.**

*[corr. F-4]* **Commit `81499b0d0` also contained the PL-13 documents** recorded in the same pass:
- D-375 … D-382 in register §11.203 and §11.204;
- the PL-13 EP-01 plans v4 and v4.1;
- the P1 readiness challenge;
- the v3 → v4 and v4 → v4.1 reconciliation reports;
- the v4 final acceptance brief;
- the P1 prerequisite-decisions recording report;
- the P1 implementation-baseline preparation report.

That is **12 files** in total; the commit message names them.

## 3. Documents reconciled and contradictions resolved
- **Session A's brief:**
  - its DM-1 fallback (c), re-admission by resolution, is marked **not adopted**, following Session C's correction and D-384;
  - DM-10 = I-6 is marked in principle only.
- **Session C's brief:** **not modified.** It is another session's committed file (`df07af749`). It already states "decides nothing", and the register now records the outcome. If wanted, Session C can add a matching status row.

## 4. Traceability
- D-383 → D-160, D-219 (1).
- D-384 → D-148, D-149, D-161, D-177 §3, D-345, D-346, D-355.
- D-385 → D-1a, D-148, D-167, D-175, D-193 R-B, D-196, D-198 … D-200, D-244 (4), INV-CLM-2.
- D-386 → D-12, D-148, D-167, D-196, D-361, INV-CLM-2.

## 5. Remaining unresolved
| Item | Before |
|---|---|
| **naming the pilot organisation and the D-200 (4) risk acceptance**; the I-6 go | I-6 implementation |
| **DM-2** (who attests), **DM-3** (duplicates and bad rows), **DM-5** (orchestration), **the D-346 statute-basis design** (per organisation) | the import plan (one focused package, per the review) |
| the `RecordingAuthorityPort` adapter; Platform step 6; the Organisation contact profile (D-354); `manage-claims` in AuthorityCheck | their own plans and goes (D-351) |
| DM-9; B-T1 / B-T2 (after Platform D-7) | later |

**Not touched:**
- roadmap and backlog statuses (PBDIGIT-401 / 402 still say `NEEDS_BUSINESS_DECISION`; a status update was not authorised);
- code, tests, plans.

## 6. Hygiene
- **Branch:** `election-flow-updated`, HEAD `df07af749` (Session C's commit, after `9cfd8d857`).
- **Concurrent uncommitted work from other sessions is untouched:** session logs, `tests/Architecture/MembershipDecisionCreationTest.php`, membership guides, backlog file PBDIGIT-355, brainstorming files.
- **The register and the status file also carry my earlier uncommitted PL-13 changes:** D-375 … D-382, and the status line. The status file additionally holds lines generated by `.claude/scripts/development-status-sync.php`.

**Nothing staged or committed. No implementation go is implied.**

*[corr. F-3]* **The two statements above describe the state before the commit.**
- **Final state:** this report, the register (D-375 … D-386), the status line, Session A's brief annotation and the PL-13 documents were **committed in `81499b0d0`** on `election-flow-updated`, by explicit path. No push.
- **Not in that commit:** other sessions' uncommitted files, and today's session log, which was updated but is shared and so was not committed.
- **Still uncommitted at the time of this correction:** the independent verification report, the provenance record and these correction annotations.

**Still no implementation go.**
