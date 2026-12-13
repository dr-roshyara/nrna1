# ROLE ACTIVATION ACT — PD-Architect

**Status: ISSUED.** The recorded human act Rule B requires.

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"advance AST-024 and activate PD-Architect"*** |
| **Date** | **2026-12-13** |
| **Role** | **PD-Architect — Senior DDD Architect and Requirements Engineer** (Role 2 of four) |
| **Scope** | **analysis, specification and design** — see §3 |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · Preconditions

| Rule B step | Condition | Evidence |
|---|---|---|
| 1 | Mandate reviewed and accepted | `docs/publicdigit/roles/pd-architect.md` — ACCEPTED AS A DOCUMENT, 2026-12-13 |
| 2 | Registry and architecture approvals | `AST-024` — entry approved; `CMP-007` drafting_studio / `CAP-12` Decision & Capability Drafting / `ADR-AIP-01` |
| 3 | Runtime asset created | `.claude/skills/role-pd-architect/SKILL.md` — installed |
| 4 | Contract tests pass | `tests/Architecture/PdArchitectContractTest.php` — A1–A9, **9 tests, 37 assertions, OK** |
| 5 | **The Principal issues the act** | **this document** |
| 6 | Recorded | **this document** |

**State advance, same act:** `AST-024` `adoption: planned` → **`verify`** — implementation and self-verification complete; **adoption not claimed**.

---

## 3 · Scope — the role document's authority, not a stage model

**The role may: investigate · analyse · specify · design · document · recommend.**

**A correction recorded openly.** An earlier version of the architect's skill imported **PDGE's Stage 1 / Stage 2 model**. The Architect's role document **defines no stages** — and that import would have forbidden the role from **designing**, the one thing it exists to do. **The stage model is PDGE's**, where each stage is opened by a separate act; it was never a general PublicDigit mechanism. **The import has been removed** and this act grants the authority the role document actually gives.

**This is the fifth build-time defect found by running or comparing, and the first found by reading the role document against its own skill.**

---

## 4 · What this act authorises — and does not

**Authorised:** requirements elicitation and analysis; domain and design work; written designs, options and recommendations; the essential/optional readiness assessment.

**Not authorised:**
- **implementation** — no `app/**` change, no migration, no test execution beyond reading;
- **approving or accepting its own design** (`CAP-12`: *APPROVED unreachable internally*);
- **inventing a bounded context**;
- **making a reserved Principal decision** — it hands over **options with a recommendation**;
- acting on the other three roles' authority;
- relying on any design before it is reviewed under RB-17.

---

## 5 · The pairing condition

**A design produced under this act is a draft until it is reviewed.** Every design must name its own review requirement — artefacts, questions, what a reviewer should challenge — so the Principal can commission a review under the **RB-17 procedure**.

**An unreviewed design has no owner and no standing.** That is not a formality: this role is the one that can invent a context, and the reviewer is the check on exactly that.

---

## 6 · Limits and provenance

1. **Conversation-borne**; no repository record links the instruction to this document — RB-26 unchanged.
2. **The ARB and the product authority are the same person** — a known weakening.
3. **Revocable** by a later recorded Principal act naming the role and the date.
4. **It does not extend** PDGE's or PD-Reviewer's activation, and neither extends this one.
