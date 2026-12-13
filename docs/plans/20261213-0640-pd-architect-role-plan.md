# Plan — PD-Architect runtime (Role 2 of four)

**Plan:** `docs/plans/20261213-0640-pd-architect-role-plan.md`
**Status: ✅ PLAN APPROVED — the Principal, 2026-12-13, verbatim: *"approve the plan and build the architect"*.**
**What it permits:** proposing the registry entry, drafting the skill, and (after the ARB approves the entry) installing it and running the contract properties.
**What it does not permit:** role activation (Rule B, a separate act), or any design being relied on before it is reviewed under the RB-17 procedure. Prepared under PDGE Stage 2, which permits preparing proposals and not approving them.
**Role document:** `docs/publicdigit/roles/pd-architect.md` — **ACCEPTED AS A DOCUMENT** (2026-12-13). This plan turns it into a runtime asset; it does not change the role.

**Risk tier: R2 — EP-01 plan required.** Verbatim from one execution (exit 0):
```
$ npm run engineering-path:classify -- .claude/skills/role-pd-architect/SKILL.md \
    docs/plans/20261213-0640-pd-architect-role-plan.md \
    tests/Architecture/PdArchitectContractTest.php

Risk tier: R2 (plan required (EP-01))
  R2  tests/Architecture/PdArchitectContractTest.php  ← architecture fitness functions and invariant guards  [tests/Architecture/**]
  R1  .claude/skills/role-pd-architect/SKILL.md  ← local production or tooling change  [.claude/skills/**]
  R0  docs/plans/20261213-0640-pd-architect-role-plan.md  ← documentation, plans and session records  [docs/**]
```

Engineering briefing: skipped — not a product change (governance and runtime tooling only; no production-code path under any bounded context).

---

## 1 · Objective

Make **PD-Architect** operable: the role that turns a business objective into specified, testable requirements and a domain design that honours the ratified context model — and hands **options** to the Principal rather than decisions.

**Why this role, now.** PDGE's own report named the blocker: **MEM-07, the membership application journey, is not designed.** Only this role owns requirements and design. Building it is the shortest path to the thing the programme exists to deliver.

---

## 2 · Runtime representation — a skill only

**One asset. No agent.**

| Why not an agent | |
|---|---|
| The architect must **produce** designs | An agent is tool-restricted *not to write* — the opposite of what this role needs |
| Independence is not its problem | It is not a reviewer; its work is checked by PD-Reviewer, which exists |
| The guarantee an agent gives is irrelevant here | Structural read-only would prevent the role from doing its job at all |

**So the runtime total becomes 4 skills + 2 agents** (PDGE, PD-Reviewer), unchanged by this plan.

**The cost, stated:** the skill inherits the host session's tools. Its Stage 1 discipline — read and report, write nothing — is **behavioural**, not structural. That is the same weakness PDGE's skill carries, and it is disclosed in the file rather than implied away.

---

## 3 · Component and capability — an unusually clean fit

| Field | Value | Evidence |
|---|---|---|
| **Component** | **`CMP-007` drafting_studio** | `bounded_context: design-decision-support`, `status: adopted-by-reference` — *"consumes frozen templates in `docs/`; creates no parallel copies"* |
| **Capability** | **`CAP-12` Decision & Capability Drafting** | *"Draft ADRs (one decision, ≥2 options, convergence note) … **APPROVED unreachable internally**"* |
| Context | `design-decision-support` | `CMP-007`'s own |
| Principle | `AIP-12` | ADR → Capability → Rule → Implementation |
| Decision | `KOS-OPERATING-MODEL-001` | as PDGE and PD-Reviewer |
| ADR | `ADR-AIP-01` | ruled 2026-12-13 |

**This is a better fit than either existing role had.** `CAP-12` names three things the Architect does exactly: draft ADRs with **≥2 options**, a **convergence note**, and **APPROVED unreachable internally** — which is the role's "cannot approve its own design", already in the capability model. And `CMP-007`'s *"adopted-by-reference … creates no parallel copies"* is the role's relationship to the frozen templates.

**I am not assigning it unilaterally.** `AST-024` is a proposal; the ARB rules (D-2).

---

## 4 · The dependency this plan exposes

**The Architect is only safe with the Reviewer, and the Reviewer only has something to review once the Architect produces.**

| Without PD-Reviewer | Without PD-Architect |
|---|---|
| the Architect's designs would be self-approved — the failure the role exists to prevent | the Reviewer has no design to review, and MEM-07 stays unowned |

**Both now exist**, which is why this plan is worth doing now. **The pairing is the unit of usefulness**, and neither plan said that until this one.

**A structural consequence:** every design the Architect produces must be commissioned for review under the **RB-17 procedure** — fresh top-level session, approved commission, direct report. That is a cost per design, and it is the price of the protection.

---

## 5 · Sources the role must reason with

Named in the role document, restated here because a runtime asset that does not know them will invent:

- **`publicdigit-strategic-ddd-baseline.md`** — ratified by **D-214**; the 13 canonical contexts; **its header still says "PROPOSED" — the decision record governs, not the header**.
- **`implementation-roadmap.md` D-351** — the accepted delivery order, amending D-266. The business journey (Membership → Newsletter → Forum) is **not** an implementation sequence.
- **Contract ownership:** K-4 → Organisation; **K-5 and K-7 → Governance**. Communication and Deliberation **never read Membership directly** (baseline `:166`).
- **`ADR-AIP-01`**, **`AIP-12`**, and the registry's five-question rule.

**The role may not invent a bounded context.** `CAP-12`'s "exactly-one-owner validation" and the six-role adoption's *role ≠ bounded context* both forbid it.

---

## 6 · Boundaries

From the accepted role document, unchanged: no implementation · no self-approval · no reserved Principal decision · no architectural judgement on its own authority · outlines **options with trade-offs and a recommendation**, never a decision.

**Two additions this plan requires:**

1. **Every design names its own review requirement** — which artefacts, which questions — so the RB-17 commission has something to start from.
2. **Every requirement carries a readiness marker.** The checklist's **essential** items block; **optional** ones do not. An essential unanswered business question makes the gate outcome `BLOCKED`, and the role records it open rather than answering it.

---

## 7 · Contract properties

`tests/Architecture/PdArchitectContractTest.php`, minimum set:

| # | Property | Fails when |
|---|---|---|
| A1 | The skill is user-invoked (`disable-model-invocation: true`) and its name collides with no other role skill | model-invokable, or name collision |
| A2 | The role is stated as **not approving its own design** | no self-approval bar |
| A3 | The role hands **options**, never a decision | a decision-making clause present |
| A4 | The 13-context baseline and **D-214 over the stale header** are named | a source missing, or the header trusted |
| A5 | **K-4 → Organisation; K-5, K-7 → Governance** | the RF-01 error repeated |
| A6 | **D-351** named, and the journey distinguished from the sequence | either missing |
| A7 | The essential/optional checklist is present and only essential blocks | a single-class checklist |
| A8 | Stage 1 is read-only, and the skill says that is **behavioural** | the guarantee claimed as structural |
| A9 | Registry entry names `CMP-007` / `CAP-12` | missing, or a different mapping |

**Written after authorisation.** PDGE's suite found a real defect on its first run; PD-Reviewer's found none — **the difference is what a suite is worth**. This one is written expecting to fail.

---

## 8 · Execution order

```
 1  This plan is approved (EP-01).                          ← Principal
 2  Registry entry AST-024 proposed; ARB approves.          ← PDGE / ARB
 3  Skill drafted outside .claude/.                          ← PDGE
 4  Install; contract properties written and run RED → GREEN. ← PDGE
 5  Role Activation Act — Stage 1 only.                     ← Principal
 6  First use: commission the MEM-07 design.                ← Principal
```

---

## 9 · Risks

| Risk | Severity | Mitigation |
|---|---|---|
| **Self-approval** — the architect accepts its own design | **High** | A2; the role document; PD-Reviewer exists |
| **Context invention** — a new bounded context appears in a design | **High** | §5; A4; the ARB's exactly-one-owner validation |
| The design is never reviewed | **High** | §4 — the pairing is the unit of usefulness; the RB-17 procedure is the mechanism |
| Skew towards implementation — the role starts writing code | Medium | A3; Stage gate; the role document's boundaries |
| The skill's read-only is behavioural | Medium | A8 — disclosed, not implied away |
| Governance expands further instead of the product moving | **Medium** | This is the **last** role needed for design work; after it, the next step is MEM-07 |

## 10 · Decisions required

| # | Decision | Owner | Blocking |
|---|---|---|---|
| **D-1** | Approve this plan (EP-01) | **Principal** | ✅ **CLOSED 2026-12-13** — *"approve the plan and build the architect"* |
| **D-2** | `AST-024` → `CMP-007` / `CAP-12`, context `design-decision-support` | **ARB** | Before admission |
| **D-3** | Confirm **one asset** (skill only, no agent) for this role | **Principal** | Before drafting |
| **D-4** | Commit to commissioning the MEM-07 design once this role is active | **Principal** | Not blocking, but the role has no purpose without it |

## 11 · What this plan does not do

No file created. No registry entry added. Nothing activated. The role document is unmodified. The other roles' assets are untouched.

**And it does not promise a clean build.** Each of the three builds so far surfaced a dependency nobody had seen — a deadlocked check, a destroyed disclosure, a rule that could not be satisfied. **This one will probably surface something too, and I would rather say so than pretend otherwise.**
