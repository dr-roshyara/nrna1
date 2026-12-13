# ROLE ACTIVATION ACT — PD-Reviewer

**Status: ISSUED.** The recorded human act Rule B requires. It activates **one role, in one scope**.

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"advance both to verify and activate PD-Reviewer"*** |
| **Date** | **2026-12-13** |
| **Role** | **PD-Reviewer — Senior Independent Reviewer** (Role 3 of four) |
| **Scope** | **Stage 1 — independent review** (read-only; see §3) |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · Preconditions

| Rule B step | Condition | Evidence |
|---|---|---|
| 1 | Mandate reviewed and accepted | `docs/publicdigit/roles/pd-reviewer.md` — ACCEPTED AS A DOCUMENT, 2026-12-13 |
| 2 | Registry and architecture approvals | `AST-022`/`AST-023` — entries **approved** 2026-12-13; component `CMP-006` (deferral lifted), capability `CAP-11`, `ADR-AIP-01` |
| 3 | Runtime assets created | `.claude/skills/role-pd-reviewer/SKILL.md`, `.claude/agents/pd-reviewer.md` — installed |
| 4 | Contract tests pass | `tests/Architecture/PdReviewerContractTest.php` — **8 tests, 49 assertions, OK** |
| 5 | **The Principal issues the act** | **this document** |
| 6 | Recorded | **this document** |

**State advance, same act:** both entries `adoption: planned` → **`verify`** — implementation and self-verification complete; **adoption still not claimed**, because independent verification has not occurred. For this role that is not a formality: **the reviewer cannot verify itself.**

---

## 3 · Scope — and the condition attached to it

**Scope: Stage 1 — independent review.** The role may be commissioned to review requirements, design, implementation and governance evidence, and to return a verdict.

**Condition, recorded in the act itself and not negotiable by the role:** ⚠ **no report produced under this act may be RELIED ON until RB-17 is settled.**

> **UPDATE 2026-12-13 — CONDITION SATISFIED.** RB-17 is settled: `docs/publicdigit/governance/2026-12-13-review-independence-procedure.md`. Reports may now be relied on **when that procedure's steps 1–5 were followed and the reviewer's independence declaration is present**. The condition is annotated, not deleted; the act's text is unchanged.

**Why:** RB-17 asks how a genuinely fresh session comes into being. Nothing in this repository can enforce it; the reviewer can only self-report. **A working `/role-pd-reviewer` is not evidence that independence exists.** This act authorises the role to operate; it does not certify its independence.

---

## 4 · What this act authorises — and does not

**Authorised:** commission-based review; a verdict of `ACCEPT` · `ACCEPT WITH FINDINGS` · `REVISE AND RESUBMIT` · `NO VERDICT`; the five correction dispositions.

**Not authorised:**
- repairing, editing or deciding anything;
- reviewing work it authored;
- selecting artefacts, setting scope, or choosing itself;
- relying on its own report before RB-17;
- any implementation, admission or adoption;
- any authority of the Principal or the ARB.

---

## 5 · Provenance and limits

1. **Conversation-borne**; no repository record links the instruction to this document — Missing Principal Decision Provenance (RB-26) is unchanged.
2. **The ARB and the product authority are the same person** — a known weakening; for *this* role it is sharper than for PDGE, because the reviewer is meant to check decisions the same person makes.
3. **Revocable** by a later recorded Principal act naming the role and the date.
4. **It does not extend PDGE's activation**, and PDGE's does not extend this one.
