# PL-13 EP-01: P1 prerequisite decisions recorded (reconciliation report)

**Date:** 2026-11-26 · **Author:** Session A

**Authority:** the Principal accepted plan v4.1, acknowledged PD-1, and authorised recording U-1, U-2, U-3, PQ-4, the gate model and PQ-1.

**Kind:** documentation only.

## 1. Decisions recorded
In the decision register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, new **§11.203**. The next free number is now **D-382**.

| # | Approval | Plan v4.1 basis |
|---|---|---|
| D-375 | PD-1: years 1 … 9999 are a representation bound | §3 |
| D-376 | U-1: `CalendarAuthority` port, no production implementation; fails closed; opaque `ActorId`; no Organisation → Governance dependency; production mechanism decided later, with I-6 | §5, §8 |
| D-377 | U-2: no time-zone change command; domain method only; administrator office before production; the registrar's initial entry counts as the organisation setting it (D-369) | §4.1, §5 |
| D-378 | U-3: record-once as an EP-01 restriction, guaranteed by the port's atomic refusal; correction or challenge is a production gate | §4.2, §4.3 |
| D-379 | PQ-4: forward-only, strictly after the last setting, reason required, never rewritten | §4.1 |
| D-380 | gates A … F, none implying the next | §14 |
| D-381 | PQ-1: the founding registrar is the authority basis for the initial facts; the administrator office is deferred | §5, §12 |

## 2. Consistency with plan v4.1
| Check | Result |
|---|---|
| each decision's text matches the cited v4.1 section | yes: the wording is taken from v4.1, with no added rule |
| v4.1 §12 lists exactly these approvals as needed before the P1 go | yes. All are now recorded; PQ-2 and PQ-6 stay unrecorded, as v4.1 places them at P3 and MEM-06 |
| D-369 … D-374 unchanged; PQ-3 withdrawn, PQ-5 replaced | yes |
| no administrator office, production authority or correction workflow defined | yes (D-376, D-377, D-378, D-381 say so explicitly) |

**Known textual lag (not an inconsistency of meaning):**
- v4.1 still labels these items "APPROVED, UNRECORDED" (§1, §12, §14). This task forbids modifying v4.1, so the register is now the authority and v4.1's labels are historical.
- The file name of the accepted plan still says `candidate`. Its acceptance is recorded in the source line of §11.203.

## 3. Remaining matters
| # | Matter | Note |
|---|---|---|
| R-1 | **Plan acceptance has no decision number of its own.** EP-01 plan approvals are normally recorded as a decision (for example D-278, "The Governance S3-1 plan is APPROVED"). Here it appears only in §11.203's source line, because this task authorised recording seven named decisions | recommend: record "PL-13 EP-01 plan v4.1 ACCEPTED" as D-382 with the P1 go, if wanted |
| R-2 | `docs/publicdigit/DEVELOPMENT-STATUS.md` shows "Next free decision number: D-375" (in another session's uncommitted change) | not touched (out of scope); now stale (D-382) |
| R-3 | the six PL-13 review files and v4 / v4.1 are uncommitted; base `9cfd8d857` does not contain them | commit them before creating the P1 worktree, if the worktree should carry them |

**No blocker to a P1 go.**

## 4. Files changed
| File | Change |
|---|---|
| the decision register (path above) | **modified:** §11.203 (D-375 … D-381); next free number D-382 |
| `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-p1-prerequisite-decisions-recording-report.md` | **created** (this report) |

**Not changed:**
- plans v2, v3, v4 and v4.1;
- the other reviews;
- code, tests, configuration, guides;
- status, CONTEXT, session logs.

**No worktree or branch; nothing staged or committed.**

**P1 implementation stays unauthorised until a separate, explicit Principal go.**
