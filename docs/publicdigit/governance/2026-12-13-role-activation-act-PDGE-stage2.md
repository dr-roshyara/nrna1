# ROLE ACTIVATION ACT — PDGE, STAGE 2

**Status: ISSUED.** A second recorded act, because the first one states that *each stage is opened by its own recorded act*. This opens **Stage 2** and does not reopen anything else.

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"open stage 2 for PDGE"*** |
| **Date** | **2026-12-13** |
| **Role** | **PDGE — PublicDigit Delivery Governance Engineer** |
| **Scope** | **Stage 2 — governance review** |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

**Precondition:** Stage 1 is open (`2026-12-13-role-activation-act-PDGE.md`). Stage 2 adds to it; it does not replace it.

---

## 2 · What Stage 2 permits — and what it does not

From the accepted role document (`pdge.md` §5):

| Stage 2 **may** | Stage 2 **may not** |
|---|---|
| review plans, decisions, dependencies and reports | **decide** anything |
| **recommend** corrections | maintain records (Stage 3) |
| **prepare** decision proposals for the Principal | approve or accept |
| continue everything Stage 1 permits | write into the repository (see §3) |

**Stage 3 remains closed.** Maintaining records still needs its own act.

---

## 3 · A structural limit this act does not remove

**The `pdge` agent has no write tools and no shell.** It cannot produce a file. So "prepare decision proposals" has two possible realisations:

1. **Returned as text** to the Principal, from the agent — this is what the installed agent can do.
2. **Prepared in the host session** through the `role-pdge` skill, which inherits that session's tools — with the skill's **behavioural** (not structural) write discipline, as its own file states.

**The act does not choose between them, and neither do I.** What it does establish: Stage 2 review work is authorised; a proposal that needs to become a file is drafted under the skill's weaker guarantee, and that difference must be stated whenever it happens.

---

## 4 · What this act does not touch

- **Stages 3** — still closed.
- **Adoption** of `AST-020`/`AST-021` — still not claimed; independent verification has not occurred.
- **The other three roles** — their documents are accepted; they have no plan, asset, admission or activation.
- **Any decision** reserved to the Principal or the ARB.
- **Any implementation.**

---

## 5 · Why this matters for the backlog

Stage 2 is what unblocks **RB-08, RB-14 and RB-20** — the three plans for PD-Architect, PD-Reviewer and PD-Implementation-Engineer. Under Stage 1, drafting them was outside PDGE's scope, and PDGE said so in its report. Under Stage 2 it may **prepare** them **as proposals for the Principal**, which is exactly what an EP-01 plan is.

**They remain proposals.** A plan is approved by the Principal, not by the role that drafted it.

---

## 6 · Limits and provenance

1. **Conversation-borne**; no repository record links the instruction to this document — Missing Principal Decision Provenance (RB-26) is unchanged.
2. **The ARB and the product authority are the same person** — a known weakening, recorded in the first act.
3. **Revocable** by a later recorded Principal act naming the role and the date.
4. **It does not expire with the first act**; it extends it.
