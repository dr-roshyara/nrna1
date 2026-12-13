# ROLE ACTIVATION ACT — PDGE

**Status: ISSUED.** This is the recorded human act that Rule B requires before a role may operate. It activates **one role, in one scope**. It is not an admission, an adoption, a build authorisation or an acceptance.

---

## 1 · The act

| Requirement (Rule B step 5) | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"activate PDGE"*** |
| **Date** | **2026-12-13** |
| **Role** | **PDGE — PublicDigit Delivery Governance Engineer** (Role 1 of four) |
| **Scope** | **Stage 1 — read-only** (see §3) |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · Preconditions, each verified before issuing

Rule B sets four conditions before the Principal's act. Each is met, with its evidence:

| Rule B step | Condition | Evidence |
|---|---|---|
| 1 | The role mandate is reviewed and accepted | `docs/publicdigit/roles/pdge.md` and `00_index.md` — **ACCEPTED AS DOCUMENTS**, 2026-12-13 |
| 2 | Registry and architecture approvals obtained | `AST-020`, `AST-021` — **entry approved by the ARB**, 2026-12-13; `adr: ADR-AIP-01` (ruled); `trace.decision: KOS-OPERATING-MODEL-001` (ruled) |
| 3 | Runtime assets created under explicit authority | `.claude/skills/role-pdge/SKILL.md`, `.claude/agents/pdge.md` — installed 2026-12-13, commit `bc4980e90` |
| 4 | Contract tests and technical checks pass | `tests/Architecture/PdgeContractTest.php` — **25 tests, 139 assertions, OK**; commit `b6305a7c4` |
| 5 | **The Principal issues the Role Activation Act** | **this document** |
| 6 | The activation is recorded | **this document** |

---

## 3 · Scope — and how it was determined

**Scope: Stage 1 — read-only baseline.**

**This was not chosen by me.** The accepted role document (`pdge.md` §5) states that the role operates in **Stage 1** unless a Principal act opens Stage 2 or 3, and that **each stage is opened by its own recorded act**. An activation that names no stage therefore activates Stage 1 and nothing else.

| Stage | Opened? | What it would allow |
|---|---|---|
| **1 — read-only baseline** | ✅ **open** | inspect records, decisions and status · produce a business-language baseline · identify gaps, contradictions and open decisions |
| 2 — governance review | ❌ closed | review plans; prepare decision proposals |
| 3 — controlled maintenance | ❌ closed | maintain records named in a further Principal act |

**If a wider scope was intended, it requires a further act naming it.** I am recording that expressly rather than extending this one by inference — the error I was corrected for when I once applied a four-document acceptance to five files.

---

## 4 · What this act authorises — and does not

**Authorised:** PDGE may operate in Stage 1. It may read, and it may report to the Principal in business language, naming the next actor.

**Not authorised by this act:**
- writing any file or record;
- Stage 2 or Stage 3;
- any decision, approval or acceptance;
- any registry admission or change to `.claude/platform/registry.yaml`;
- roles PD-Architect, PD-Reviewer, PD-Implementation-Engineer — **separate acts bring no activation**;
- any implementation.

**Adoption of the assets is also still not claimed.** The registry entries are at `adoption: verify` — advanced by the ARB on 2026-12-13, which records that implementation and self-verification are complete. **Adoption itself follows independent verification, which has not occurred.** *(Corrected same day: this sentence previously said the entries remained `planned`, which the advance had made false.)*

---

## 5 · What the role will do with it

On starting, PDGE performs the check its files specify and answers in exactly one of three ways:

- **ACTIVATED** — both entries approved, **this act** found, naming the role and date. It then states the scope it found (Stage 1) and proceeds.
- **NOT ACTIVATED** — a source was read and shows a requirement unmet.
- **UNVERIFIABLE** — a source could not be read, records conflict, or the scope is unclear.

**A request to work is not authorisation to work.** The role checks before it acts, and the check comes from its file, not from this document.

---

## 6 · Limits and provenance

1. **Provenance:** the act is conversation-borne. No repository record links the Principal's instruction to this document — the gap recorded as **Missing Principal Decision Provenance**. Requirement 5 of the evidence standard remains unsatisfied.
2. **The ARB and the product authority are the same person.** Recorded as a known weakening of the second pair of eyes.
3. **This act is revocable** by a later recorded Principal act, which should name the role and the date.
4. **It expires with Stage 1.** Opening a later stage is a new act, not an extension.
