# PL-13 EP-01: Principal decisions recorded and plan v3 reconciliation (report)

**Date:** 2026-11-26 · **Author:** Session A

**Authority:** the Principal's decisions on D1 … D4 of the final semantic/temporal challenge, given by accepting the recommendations in §4 of the Principal DDD Architect's review ("I accept the recommendations written in the document").

**Kind:** decision recording and plan reconciliation only. No code, tests, migrations, configuration or status changes.

## 1. Decisions recorded
| Principal's decision | Recorded as | Summary |
|---|---|---|
| D1: "Yes — allow established existence" | **D-371** | the boundary is the **established existence** (date + basis: founding established / existence established); never shown as founding unless founding is established; **refines D-370** |
| D2: "Record with declared conflict" | **D-372** | a defensible determination with a **required conflict declaration**, or nothing; no adjudication |
| D3: "No automatic date from a period" | **D-373** | a period is never turned into a date; the software never derives a date |
| D4: "Timezone only from its establishment instant" | **D-374** | answers only from the first establishment instant; **withdraws PQ-3**; A-6 removed |

**Reading of the authority:** the prompt contained placeholders for D1 … D4. I filled them from the Principal's acceptance of the review's §4 values. This is the same form of authority used for D-366 … D-370. If that reading is wrong, D-371 … D-374 should be reverted before anything relies on them; they are uncommitted.

## 2. Decision numbers and traceability
- **Register:** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, new §11.202. The next free number is now **D-375**.
- **D-370:**
  - its text is unchanged;
  - an annotation points to its refinement by D-371;
  - its other content (joining is separate; the boundary never redefines history) stands.
- **Links:**
  - D-371 → D-148, D-336, D-370;
  - D-372 → D-148, D-371;
  - D-373 → D-371;
  - D-374 → D-369 (unchanged), PQ-3 (withdrawn).

## 3. Changes from plan v2 to v3
**Plan v2 is kept unchanged.** v3 is a new file.

| Change | Source |
|---|---|
| "founding date" → **established existence** with two bases; `foundedOn` → `establishedExistence`; Governance's boundary port and refusal names | D-371; proposal A-3 |
| evidence rules replaced; the "latest candidate" rule deleted; the naming decision is evidence of existence only | D-371 … D-373; A-4 |
| a **required conflict declaration** field | D-372 |
| **A-6 removed**; the first setting is effective from its establishment instant; `BeforeCalendar` before it | D-374 |
| two commands only; the forward-only change is a domain method | U-2; A-5 |
| `CalendarAuthority`: consumer-owned, opaque actor, no `app/` implementation, not wired | U-1; A-2 |
| recorded once; a second recording refused; correction is a production gate | U-3; A-7 |
| the operator instruction for development databases deleted; the fail-closed description corrected | A-8, A-9 |
| fixed-offset zone double in P1; real zone data in P2 | A-10 |
| guards proportionate: reuse the existing ratchet before adding an import guard | A-11 (reduced per the prompt's Task 3) |
| D-276 preserved; one new refusal in the interim adapter | A-12 |
| gates A … F; stop conditions; "what P1 does not authorise" | A-13, A-14 |

## 4. Plan v3 scope
- **P1:** Organisation Domain + Application, in memory.
- **P2:** persistence, real zone rules, migration (development and test).
- **P3:** Governance integration, extending the interim adapter.
- **P4:** UI, later.
- **MEM-06:** separate.

## 5. Remaining unresolved matters
- **Approvals still unrecorded:** PQ-1, PQ-2, PQ-4, PQ-6, U-1 … U-3 and the gate model, all approved on 2026-11-26 but outside this task's authorised scope ("Do not introduce additional decisions").
  - **They are needed before the P1 go**, because plan v3 depends on them.
  - **Recommendation:** a one-step recording authorisation, D-375 onward.
- **An ASSUMPTION** that the naming decision carries a date. No rule depends on it.

## 6. Deferred requirements
- the administrator office and any time-zone change command;
- the correction and challenge procedure;
- the production authority mechanism and I-6;
- historical calendar answers (D-374);
- an interpretation rule for period evidence (D-373);
- the S4 unit store and the interim adapter's retirement;
- MEM-06;
- P4.

## 7. Production-readiness gates (plan v3 §11)
1. correction or challenge of established existence;
2. the production authority mechanism;
3. the administrator office before any change;
4. the production migration authorisation (D-288).

## 8. Discrepancies found
| # | Discrepancy | Handling |
|---|---|---|
| X-1 | the prompt's D1 … D4 were placeholders | filled from the accepted §4 values (§1); flagged |
| X-2 | plan v3 depends on approvals that have no decision number yet (§5) | marked "APPROVED, UNRECORDED" in v3 §1; listed as a P1-go precondition |
| X-3 | `docs/publicdigit/DEVELOPMENT-STATUS.md` shows "Next free decision number: D-371" in **another session's uncommitted change** | not touched (status updates not authorised); it is now stale (D-375) |
| X-4 | the standing instruction asks for a commit at the end of each step; this task authorises none | not committed |

## 9. Files
| File | Change |
|---|---|
| `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | **modified:** §11.202 (D-371 … D-374); the D-370 annotation; next free number D-375 |
| `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v3-candidate.md` | **created** |
| `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-principal-decisions-and-plan-v3-reconciliation-report.md` | **created** (this report) |

**Not changed:**
- plan v2 and the other PL-13 documents;
- code, tests and configuration;
- status, CONTEXT and session logs.

**Nothing staged or committed.**

## 10. Statement
**Plan v3 is a CANDIDATE awaiting the Principal's acceptance.** It does not authorise implementation, a commit, push, merge, migration or production use.
