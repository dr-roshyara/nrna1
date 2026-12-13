# Plan — PD-Reviewer runtime (Role 3 of four)

**Plan:** `docs/plans/20261213-0623-pd-reviewer-role-plan.md`
**Status: ✅ PLAN APPROVED — the Principal, 2026-12-13, verbatim: *"approve the plan and build the reviewer"*.**
**What it permits:** adding the registry entries, drafting the two files, installing them, and writing/running the contract properties.
**What it does not permit:** role activation (Rule B, a separate Principal act), or any review being relied on before **D-2 / RB-17** is settled — the plan's own blocking dependency, which remains open and is now the gate for the *first real review*, not for building. Prepared under PDGE Stage 2, which permits **preparing proposals**; it does not permit approving them.
**Role document:** `docs/publicdigit/roles/pd-reviewer.md` — **ACCEPTED AS A DOCUMENT** (2026-12-13). This plan turns it into a runtime asset; it does not change the role.

**Risk tier: R2 — EP-01 plan required.** Verbatim from one execution (exit 0):
```
$ npm run engineering-path:classify -- .claude/agents/pd-reviewer.md \
    .claude/skills/role-pd-reviewer/SKILL.md \
    docs/plans/20261213-0623-pd-reviewer-role-plan.md \
    tests/Architecture/PdReviewerContractTest.php

Risk tier: R2 (plan required (EP-01))
  R2  tests/Architecture/PdReviewerContractTest.php  ← architecture fitness functions and invariant guards  [tests/Architecture/**]
  R1  .claude/agents/pd-reviewer.md  ← local production or tooling change  [.claude/agents/**]
  R1  .claude/skills/role-pd-reviewer/SKILL.md  ← local production or tooling change  [.claude/skills/**]
  R0  docs/plans/20261213-0623-pd-reviewer-role-plan.md  ← documentation, plans and session records  [docs/**]
```

Engineering briefing: skipped — not a product change (governance and runtime tooling only; no production-code path under any bounded context).

---

## 1 · Objective

Make **PD-Reviewer** operable: a role that independently reviews requirements, design, implementation and governance evidence, and gives the Principal a review opinion that **carries no decision**.

**One sentence to build against:** the reviewer must be able to say *"this is not what the evidence supports"* to the person whose work it is — and that must be structurally possible, not merely instructed.

---

## 2 · The problem this role has and the others do not

**RB-17 — independence is a workflow, not a setting.**

An agent is invoked *by a session* and returns to it. If PD-Reviewer runs as a subagent of the author's session, **it reports to the author**. Every formal property of independence — no shared context, a direct line to the Principal, findings that cannot be filtered — collapses at once, while the report still *looks* independent.

**What must therefore be true:**

| Requirement | Mechanism | Who provides it |
|---|---|---|
| Fresh context, no inheritance | A **new top-level session** | **The Principal** — this session cannot create one |
| Read-only, structurally | An **agent** with no `Bash`, no write tools | This plan |
| Direct report line | The reviewer's output is returned **in its own session**, which is the Principal's terminal | **The Principal** |
| Exact revision under review | The commission names full hashes; the skill checks them before starting | This plan |

**The unavoidable limitation, stated here rather than discovered later:** nothing in this repository can *guarantee* that the Principal started a fresh session. The reviewer can check that it holds no author context only by self-report. **Independence here is a discipline the Principal performs, plus a structural read-only guarantee, and never an automated proof.** That is a permanent property, not a gap to close.

---

## 3 · Runtime representation — and a correction to the design review

The design review (§6) recommended **4 skills + 1 agent**, on the reasoning that *"independence comes from a fresh top-level session, not from an agent definition."*

**That reasoning is right and its conclusion is wrong for this role.** Independence does come from the session — but the **agent** provides the other half, which a skill cannot: **structural read-only**. A skill inherits the host session's tools, including `Write`; a reviewer that can edit the work it reviews is the conflict Rule A and the role document both forbid.

**Recommended: one skill + one agent.**

| Asset | Purpose | Why it cannot be the other |
|---|---|---|
| **`.claude/skills/role-pd-reviewer/SKILL.md`** | starts a session in the reviewer role, checks the commission, then hands to the agent | A skill is what makes the *session* start in the role; the Principal invokes it |
| **`.claude/agents/pd-reviewer.md`** | does the reviewing; `Read`, `Grep`, `Glob` only | An agent gives the structural guarantee a skill cannot |

**This makes the runtime total 4 skills + 2 agents, not 4 + 1.** The change is recorded so the earlier recommendation is not silently overwritten.

**What the agent gives up, as PDGE did:** no shell → no hashes, no git state, no classifier of its own. It must be **handed** the exact hashes by the commission and must label them `source-declared`. **A reviewer that cannot compute a hash must say so** — and this plan makes saying so mandatory.

---

## 4 · The recorded deferral that this role runs into

`CMP-006 review_engine` stands at **`status: deferred`**, verbatim:

> `# PB-004 reviews are human; automation waits for evidenced recurring need`

`CAP-11` is *"produce attempt-to-reject analyses, evidence-cited findings, and certification recommendations"* — **that is exactly what PD-Reviewer does.** So building this role **reverses a recorded deferral** unless the deferral's own condition is now met.

**The condition is "evidenced recurring need". The evidence exists:**

| Reviews commissioned in this work | Outcome |
|---|---|
| `RV-20261212-01` | REVISE AND RESUBMIT — 1 CRITICAL, 8 MAJOR |
| `RV-20261212-02` | REVISE AND RESUBMIT — 14 findings |
| `RV-20261212-03` | REVISE AND RESUBMIT — 5 partial corrections |
| `RV-20261212-04` | ACCEPT WITH FINDINGS — 2 partial |

**Four reviews, four sets of findings, all material.** A recurring need is not merely evidenced; it is the reason this whole governance programme exists.

**But this is an ARB ruling, not my inference.** The plan puts it as **Decision D-1** (§10) rather than treating the evidence as self-executing. `PB-004`'s note is a recorded judgement; only the ARB can revise it.

---

## 5 · Proposed registry entry

One entry for the skill and one for the agent — **`AST-022`** and **`AST-023`** (next free after `AST-021`).

| Field | Skill (`AST-022`) | Agent (`AST-023`) |
|---|---|---|
| Component | **`CMP-006` review_engine** | **`CMP-006` review_engine** |
| Capability | **`CAP-11`** Adversarial Review Support | **`CAP-11`** |
| Context | `adversarial-review-support` (CMP-006's own) | same |
| Principle | `AIP-12` | `AIP-12` |
| Decision | **`KOS-OPERATING-MODEL-001`** (as PDGE) | same |
| ADR | `ADR-AIP-01` | same |

**Why this is different from PDGE:** PDGE was placed under `CMP-004` and explicitly **not** `CMP-006`, because PDGE is advisory and does not automate review. **PD-Reviewer is the review capability itself** — `CMP-006` is where it belongs, and that is precisely why it cannot be added while `CMP-006` is deferred.

---

## 6 · Boundaries and report

Taken from the accepted role document, unchanged: no deciding, no repairing, no reviewing its own work; verdicts **ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT**; house severities; the 14-section report; **the five-category disposition** (CORRECTED · PARTIALLY CORRECTED · NOT CORRECTED · NOT VERIFIABLE · NEW FINDING).

**Two additions this plan requires:**

1. **Hash honesty.** Where the commission supplies hashes the agent cannot verify, the report must mark them `source-declared`, and the reviewer must state that it could not reproduce them.
2. **Independence declaration.** Every report opens with what the reviewer can and cannot establish: that it holds no author context (self-reported), that it is read-only by tool restriction, and that the session in which it runs was started by the Principal.

---

## 7 · Contract properties for this role

A new suite, `tests/Architecture/PdReviewerContractTest.php`, following PDGE's. Minimum set:

| # | Property | Fails when |
|---|---|---|
| R1 | The agent's tools contain no `Bash`, no write tools | any write capability present |
| R2 | The skill is user-invoked (`disable-model-invocation: true`) and does not collide with a KnowledgeOS role skill | model-invokable, or name collision |
| R3 | The skill requires the commission and the exact hashes before starting | no commission check |
| R4 | The report format includes the five disposition categories and four verdicts | a category or verdict missing |
| R5 | The role may not repair or decide — both stated | either missing |
| R6 | Independence is disclosed as self-reported, not proven | the disclosure absent |
| R7 | Registry entries exist and name `CMP-006`/`CAP-11` | missing, or a different mapping |
| R8 | The reviewer refuses to review its own authorship | no self-review bar |

**Written after authorisation**, and **they must be able to fail** — PDGE's first run produced 10 REDs, one of which was a disclosure my own installation had destroyed.

---

## 8 · Execution order

```
D-1  The ARB rules on the CMP-006 deferral (§4).        ← BLOCKING
D-2  The Principal settles RB-17: the procedure by which a review session is started.
 1   This plan is approved (EP-01).
 2   Draft the agent and skill, outside .claude/, as PDGE's were.
 3   Registry entries AST-022/AST-023 proposed; ARB approves.
 4   Install; contract properties written and run RED → GREEN.
 5   Role Activation Act — Stage 1 (read-only review) only.
 6   First real review: commissioned by the Principal, run in a fresh session, reported direct.
```

---

## 9 · Risks

| Risk | Severity | Mitigation |
|---|---|---|
| **It looks independent but is not** — a subagent run that reports to the author | **High** | RB-17; the skill's activation check; the independence declaration in §6 |
| Reversing the CMP-006 deferral without an ARB act | **High** | D-1 is blocking |
| The agent cannot verify hashes it is given | Medium | Mandatory `source-declared` labelling (§6.1) |
| A reviewer that can write alters the work under review | Medium | Structural read-only (§3) |
| The role becomes a rubber stamp | Medium | `NO VERDICT` available; Rule A's five-category dispositions |
| Cost: every review is a fresh session the Principal must start | Low | Stated in RB-17; it is the price of independence |

## 10 · Decisions required

| # | Decision | Owner | Blocking |
|---|---|---|---|
| **D-1** | ~~Does the CMP-006 deferral lift?~~ | **ARB** | ✅ **CLOSED 2026-12-13** — *"lift the CMP-006 deferral"*. `CMP-006` → `under-construction`; the evidence is recorded in the registry comment. **The component is lifted, not adopted; the assets are proposed, not admitted** |
| **D-2** | **RB-17** — the procedure by which the Principal starts an independent review session, and what the reviewer may declare about it | **Principal** | **Yes** |
| **D-3** | Approve this plan (EP-01) | **Principal** | ✅ **CLOSED 2026-12-13** — *"approve the plan and build the reviewer"* |
| **D-4** | `AST-022`/`AST-023` mapping to `CMP-006`/`CAP-11` | **ARB** | Before admission |

## 11 · What this plan does not do

No file is created. No registry entry is added. Nothing is activated. The role document is not modified. PDGE's own assets are untouched.
