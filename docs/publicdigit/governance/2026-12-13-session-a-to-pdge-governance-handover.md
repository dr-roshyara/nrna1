# Handover — governance responsibility from Session A to PDGE (2026-12-13)

**From:** Session A. Until now it worked "all in one": it planned, recorded decisions, commissioned reviews, directed the build and reported to the Principal.
**To:** PDGE (PublicDigit Delivery Governance Engineer).
**Basis:** the Principal's rulings of 2026-12-13 (verbatim in `.claude/sessions/2026-12-13.md`, entry "Principal review of Session A's role review"):
- F-2 "Yes, implementer only";
- "Open PDGE Stage 3";
- F-3/F-4/F-5 "Accept, tier-scaled";
- F-1 and F-6 … F-8 "Yes, one amendment".

The Principal then instructed: *"now you should handover the responsobility of governence (what to do what) to PDGE."*

**What this document is:** a handover note by the outgoing session.
- It records nothing as a decision and grants no authority.
- **Every claim here is `source-declared` by Session A.** PDGE must verify each claim against its source before relying on it.
- **PDGE cannot maintain records until the Principal opens Stage 3** by a recorded act. Until then, PDGE works in Stages 1 and 2 (read and recommend).

---

## 1 · What moves to PDGE, and what Session A keeps

| Responsibility | Before | From now |
|---|---|---|
| Telling the Principal, in business language, what is next and who acts | Session A | **PDGE** |
| Recording the Principal's decisions in the register (exact wording, provenance, next free number) | Session A | **PDGE** (Stage 3) |
| Tracking authority: what is authorised, by whom, for what | Session A | **PDGE** |
| Preparing review commissions (the Principal approves; PD-Reviewer reports to the Principal directly) | Session A (via fresh subagents) | **PDGE** prepares; **the Principal** commissions |
| Routing external reviews (for example the Principal's reviewer) | Session A | **PDGE** |
| Keeping DEVELOPMENT-STATUS, CONTEXT-publicdigit and the journey progress current | Session A | **PDGE** (Stage 3) |
| Test-first slice plans, building, evidence, hand-off to review | Session A | **Session A** (as PD-Implementation-Engineer) |
| Requirements and domain design | Session A (partly) | **PD-Architect** |

---

## 2 · The decision register — conventions in use

| Item | Value |
|---|---|
| Register | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, section 11 (one `### 11.nnn` heading per decision group) |
| **Next free number** | **D-576** (the last entry is §11.360, D-570 … D-575) |
| Row format | `\| D-nnn \| decision text \| provenance \|`. Provenance reads "direct, date (the Principal's verbatim words, where given)" |
| After a new entry | Update the `**Next free: D-nnn.**` line; the DEVELOPMENT-STATUS auto block regenerates on commit |
| Rule followed | Record only what the Principal explicitly confirmed. A reviewer's recommendation is never a decision. Commit messages carry the story ID that caused the work, or say that no story applies |

---

## 3 · Decisions waiting for PDGE to record (once Stage 3 is open)

| # | What | Source |
|---|---|---|
| R-1 | The Principal's role-review rulings: F-2, Stage 3, F-3/F-4/F-5 (tier-scaled), and F-1 with F-6 … F-8 (one amendment) | `.claude/sessions/2026-12-13.md`, verbatim |
| R-2 | The Stage 3 act itself, with its enumerated record surface | to be issued by the Principal in the PDGE session |

---

## 4 · Open work and who must act (state at handover)

**Journey: Membership → Newsletter → root-level Forum (D-423).**

| # | Item | State (source-declared) | Next actor |
|---|---|---|---|
| 1 | **MEM-07 membership application** (critical path) | Part 1 reviewed **REVISE AND RESUBMIT** (RV-20261213-01, report `96b1d4648`). Referrals ruled D-570 … D-575. **Revision 2 drafted by PD-Architect, uncommitted:** `docs/publicdigit/membership/2026-12-13-mem07-tactical-design-structure-rev2.md` (untracked). The architect's commit was blocked and left for the Principal. It raises **Q-R1 … Q-R4** | **The Principal**: commit or accept the draft, rule on Q-R1 … Q-R4, then commission the re-review |
| 2 | P-2: amend D-351 to place MEM-07 in the delivery order? | open; E7 is recorded as D-568 | **The Principal** (not blocking) |
| 3 | **C-1a newsletter guard** | **Accepted** for development and test (D-561); branch `communication/pbdigit446-c1a` at `d75dbe391`; **not merged** | the merge decision (after item 6) |
| 4 | **C-1b newsletter domain** (Series, Issue, SendSnapshot, Delivery) | may be planned (D-561 (3)); no design yet | **PD-Architect** design → review → Session A slice plan → GO |
| 5 | PBDIGIT-450, who establishes a newsletter series (Q-450-1 … 7, GO-4 (i)) | open | **The Principal**; C-1b needs it |
| 6 | **PBDIGIT-452**: CI runs the Architecture suite on PHP 8.3 (8.2 in two workflows), but the C-1a pins were generated on 8.5.11 | backlog, not authorised | **The Principal**, before any C-1a merge |
| 7 | Merges of accepted branches: G-1b (`governance/pbdigit447-g1b`), O-1 (`organisation/pbdigit448-o1`), C-1a | accepted, not merged | **The Principal**: one merge decision each |
| 8 | G-1a send authority, G-1c editor designation, A-3, C-2 … C-5 | not authorised; depend on 5 and 4 | later |
| 9 | **Root-level Forum** | in the target (D-423), not started; master plan D-411 has no Forum row | **The Principal** → a Deliberation plan |
| 10 | **Role-document correction amendment** (F-1, F-3 … F-8) | ruled, not planned | **PDGE** plans it (planning only) → PD-Reviewer → an authorised implementer applies it test-first |
| 11 | The four role documents still say "NOT activated" in their headers (the index header is already corrected, `f71b8d739`) | part of item 10 | PDGE plan |

**The authoritative list of remaining work is DEVELOPMENT-STATUS** ("Minimum capability: remaining to-dos"). This table is a snapshot.

---

## 5 · Known caveats PDGE should hold

1. **Some reviews were not run by PD-Reviewer.** The C-1a-f and C-1a-g plan and implementation reviews were fresh subagents commissioned by Session A. The Principal accepted C-1a knowing this. From now on (F-5), a fresh subagent is not PD-Reviewer.
2. **One commit carries the wrong story ID.** `f71b8d739` (roles index header) is tagged PBDIGIT-446 although that story did not cause it. It was disclosed and left, because no history rewrite is allowed.
3. **Another session's lines were committed with Session A's log entry.** Commit `d0f59c345` included lines the MEM-07 PD-Architect session had appended to `.claude/sessions/2026-12-13.md`, uncommitted at the time. Nothing was lost or altered.
4. **The MEM-07 decision paper's "D-557 is next free" is stale.** The paper is a frozen review artefact, so it stays unedited; the register supersedes it.
5. **Constraints still in force:**
   - no push, merge, deployment, production migration or production data without the Principal;
   - never `migrate:fresh` or `migrate:refresh`;
   - tests never in the main tree;
   - stage explicit paths only;
   - preserve other sessions' uncommitted work.

---

## 6 · First actions recommended for PDGE

1. Verify this handover against its sources (Stage 1).
2. Ask the Principal to issue the Stage 3 act, then record R-1 and R-2 from D-576.
3. Give the Principal a business-language "what next, who acts" report built on section 4, with item 1 (MEM-07) first.
4. Prepare the role-correction plan (item 10), planning only.

**Session A from now on:** it builds only reviewed designs under a GO that names the plan revision, slice, base commit, file scope, risk tier and test plan. Until such a GO arrives, it is idle.
