# ROLE ACTIVATION ACT — PDGE, STAGE 3 (controlled maintenance, standing surface)

**Status: ISSUED.** A fourth recorded act. The first Stage 3 act (`2026-12-13-role-activation-act-PDGE-stage3.md`) covered one decision (D-576) and was used up when that decision was committed (`952f11c83`). This act opens Stage 3 on a **standing, enumerated record surface**.

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Text issued** | The Principal's reviewer's *"Principal Instruction — PDGE Stage 3 and Governance Correction"* (dated 13.12.2026), §1–§6, pasted by the Principal in the PDGE session |
| **Exact wording of issue (verbatim)** | Asked *"Do you issue the reviewer's §9 'Principal Instruction …' as your own act?"*, the Principal chose: ***"Yes, with PDGE's amendments (Recommended)"*** |
| **Earlier ruling it implements** | Session A, 2026-12-13, verbatim *"Open PDGE Stage 3"* (`.claude/sessions/2026-12-13.md` line 757; registered as D-578) |
| **Date** | **2026-12-13** |
| **Role** | **PDGE — PublicDigit Delivery Governance Engineer** |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · Record surface (enumerated; nothing else)

| Record | Purpose |
|---|---|
| `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (decision register) | record the Principal's decisions verbatim, with source, date and scope; maintain traceability |
| `docs/publicdigit/DEVELOPMENT-STATUS.md` | delivery status |
| `.claude/CONTEXT-publicdigit.md` | working state, coordination and routing |
| `.claude/sessions/*.md` | session records |
| **Amendment 1:** **one** new file under `docs/plans/` | the bounded role-correction plan (§3 of the instruction), PROPOSED |
| The act files themselves (`docs/publicdigit/governance/…role-activation-act-PDGE*.md`) | Rule B step 6 requires the act to be recorded |

**Amendment 2:** records and the plan are **committed by explicit paths**. Before every commit, PDGE inspects the staged diff line by line for ownership. **Never pushed.** (This replaces the instruction's "do not commit": uncommitted registers in a shared worktree can be swept into another session's commit, which is the risk §4 of the review names.)

## 3 · Purposes and limits (from the instruction)

**Permitted:** record decisions faithfully; maintain traceability; update delivery status; maintain session and coordination records; record external-review routing and outcomes.

**Not permitted:** create decisions; turn a recommendation into a decision; approve designs; authorise implementation; change architecture (D-214, D-351, the accepted DDD model); modify application code, role documents, skills, agents or the registry; commission or perform its own independent review; push.

## 4 · The write guarantee: stated, not hidden

PDGE runs in the Principal's host session. The surface above is enforced by PDGE's own discipline, not by the tools. The `pdge` agent (AST-021) has no write tools.

## 5 · Limits

1. Conversation-borne (RB-26 unchanged). 2. The ARB and the product authority are the same person. 3. **Standing** until revoked by a recorded Principal act naming the role and the date. 4. A wider surface needs a further act.
