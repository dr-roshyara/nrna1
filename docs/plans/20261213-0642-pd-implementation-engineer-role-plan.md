# Plan — PD-Implementation-Engineer runtime (Role 4 of four)

**Plan:** `docs/plans/20261213-0642-pd-implementation-engineer-role-plan.md`
**Status: ✅ PLAN APPROVED — the Principal, 2026-12-13, verbatim: *"approve the implementation plan and rule AST-025"*.**
**What it permits:** proposing `AST-025`, drafting the skill, and — after the ARB entry approval, which was given in the same act — installing it and running the contract properties.
**What it does not permit:** role activation (Rule B, a separate act), or **any implementation**. Build Authorisation for a named slice remains a separate Principal act. Prepared under PDGE Stage 2, which permits preparing proposals.
**Role document:** `docs/publicdigit/roles/pd-implementation-engineer.md` — **ACCEPTED AS A DOCUMENT** (2026-12-13).

**Risk tier: R2 — EP-01 plan required.** Verbatim from one execution (exit 0):
```
$ npm run engineering-path:classify -- .claude/skills/role-pd-implementation/SKILL.md \
    docs/plans/20261213-0642-pd-implementation-engineer-role-plan.md \
    tests/Architecture/PdImplementationContractTest.php

Risk tier: R2 (plan required (EP-01))
  R2  tests/Architecture/PdImplementationContractTest.php  ← architecture fitness functions and invariant guards  [tests/Architecture/**]
  R1  .claude/skills/role-pd-implementation/SKILL.md  ← local production or tooling change  [.claude/skills/**]
  R0  docs/plans/20261213-0642-pd-implementation-engineer-role-plan.md  ← documentation, plans and session records  [docs/**]
```

Engineering briefing: skipped — not a product change (governance and runtime tooling; the role's own work, when authorised, would be a product change and would need one).

---

## 1 · Objective

Make **PD-Implementation-Engineer** operable: the role that turns an authorised, specified slice into tested production code, and stops at the boundary of what it was authorised to do.

**This is the only role whose output is product code.** The other three govern, design and review; this one changes `app/`. That makes it the most consequential of the four and the one where a wrong boundary costs most.

---

## 2 · Runtime representation — a skill, and it must have full tools

**One asset. Skill only. No agent — emphatically.**

| Why an agent would be actively harmful here | |
|---|---|
| The role must **write code, run tests and use git** | An agent with `Read, Grep, Glob` could not implement anything |
| `Bash` is required for the suite, the classifier and the migration discipline | The same restriction that protects the reviewer would paralyse the implementer |
| The risk is not "it might write" | The risk is **"it might write the wrong thing"** — a scope and design problem, not a tool problem |

**Runtime total: 4 skills + 2 agents** (PDGE, PD-Reviewer). Unchanged.

**The honest consequence, and it is the sharpest in the set:** this role has **no structural guarantee of any kind** — not read-only, not scope-bounded, not design-conforming. **Every boundary it keeps, it keeps by instruction and by review.** That is why the pairing in §4 exists.

---

## 3 · Component and capability

`CMP-004 workflow_engine` realizes **CAP-05 Implementation Planning & Progress Derivation** — *"Maintain the per-ticket plan (WBS, steps, DoD); derive all progress figures from WBS"*. The implementation role executes a slice against an approved plan and produces its progress evidence, so `CAP-05` is the nearest fit.

**Assessment: partial, and I will not overstate it.** `CAP-05` describes *planning and progress derivation*, not *writing code*. **The capability catalogue has no entry for software construction** — which is worth saying plainly rather than bending a neighbouring capability over it. Proposed as `AST-025`, `CMP-004` / `CAP-05`, context `implementation-guidance`; the ARB may rule differently, or may conclude that no capability fits and the model needs one.

**Proposal only.** This is the weakest trace of the four, and pretending otherwise would repeat the RF-01 error in a different field.

---

## 4 · The dependency: it is the only role that can be wrong in production

| The other three | This one |
|---|---|
| produce documents, reports and opinions | produces code that runs |
| a mistake is found by reading | a mistake is found by a reviewer, a test, or an incident |
| the reviewer is a convenience | **the reviewer and the plan are the only controls** |

**So this role's controls are not in its own file.** They are:

1. **An approved plan and a Build Authorisation** naming the slice — not a general permission to improve things.
2. **An accepted design** from PD-Architect — the role may not resolve an ambiguity by choosing.
3. **A review under RB-17** before anything is accepted.
4. **The contract test suite** — `php artisan test` / `vendor/bin/phpunit`, not a claim about it.

**Every one of those lives outside this asset**, which is why this plan is short and the boundaries are long.

---

## 5 · What the skill must carry

Beyond the role document, which already holds the stack, layering, TDD and database discipline:

1. **Scope is not authorisation.** An approved plan, a GO and a Build Authorisation are three different things; the role acts only on the third, for the named slice.
2. **No ambiguity resolution.** If the design does not cover a case, **stop and ask** — the implementation session may propose a criterion but **PD-Architect or the Principal confirms it**. Never the implementer.
3. **The genuine-RED rule.** A failing import, fixture, environment or syntax error is **not** a behavioural RED. Evidence must fail for the intended reason.
4. **The sacred database.** `RefreshDatabase` in tests; never `migrate:fresh`, `migrate:refresh`, `db:wipe` or seeding against development data. Destructive commands are denied by policy and are **never routed around**.
5. **Context boundaries in code.** Communication and Deliberation consume Organisation's K-4 and Governance's K-7; **they never read Membership directly**.
6. **What it may not do:** invent business rules · change the accepted design · expand scope · rewrite a test to make it pass · touch another product · review its own work.

---

## 6 · Contract properties

`tests/Architecture/PdImplementationContractTest.php`:

| # | Property | Fails when |
|---|---|---|
| I1 | The skill is user-invoked and named distinctly | model-invokable, or collision |
| I2 | It holds **full tools** — `Bash`, `Write`, `Edit` available | the role could not implement |
| I3 | Scope is not authorisation — plan, GO and Build Authorisation distinguished | any conflation |
| I4 | It may not resolve an ambiguity by choosing; the confirmer is named | no confirmer, or the implementer confirms |
| I5 | The genuine-RED rule is stated with the four false-RED examples | absent |
| I6 | Database discipline: `RefreshDatabase`; destructive commands refused | absent |
| I7 | K-4 / K-5 / K-7 ownership, and no direct Membership read | the RF-01 error |
| I8 | It may not self-review | no bar |
| I9 | Registry entry names the approved component/capability | missing or unmapped |

**I2 is the inverse of the reviewer's R1** — and the pair is the point: the reviewer must not be able to write, the implementer must. **A suite that asserted the same tools for both would be wrong in one of them.**

---

## 7 · Execution order

```
 1  This plan is approved (EP-01).                          ← Principal
 2  D-2 ruled: AST-025 mapping, or an explicit no-capability ruling.
 3  Registry entry proposed; ARB approves.                   ← PDGE / ARB
 4  Skill drafted outside .claude/; installed.               ← PDGE
 5  Contract properties written and run RED → GREEN.
 6  Role Activation Act — Stage 1 only.                      ← Principal
 7  Build Authorisation for a named slice — the first real work. ← Principal
```

**Stage 1 for this role means: it may read and report, and it may not write code.** Its productive mode needs a later act. **Do not conflate activation with permission to implement** — Rule B and the acts table keep them separate, and this is the role where that distinction does real work.

---

## 8 · Risks

| Risk | Severity | Mitigation |
|---|---|---|
| **Unauthorised scope expansion** — "while I'm here" | **High** | I3; the plan/Build Authorisation distinction; review |
| **Implementing before the design exists** | **High** | I4; PD-Architect exists |
| **A false RED** — tests pass on broken code | **High** | I5; reviewer verifies the RED reason |
| **Database destruction** — a destructive command on development data | **High** | I6; policy denial; never routed around |
| Boundary drift — reading Membership directly | **High** | I7; the reviewer's architecture check |
| Self-approval — the implementer accepts its own work | **High** | I8; PD-Reviewer |
| This role is the one with no structural guarantee at all | Medium | Disclosed in §2; the controls are external by design |

## 9 · Decisions required

| # | Decision | Owner | Blocking |
|---|---|---|---|
| **D-1** | Approve this plan (EP-01) | **Principal** | ✅ **CLOSED 2026-12-13** — *"approve the implementation plan"* |
| **D-2** | `AST-025` → `CMP-004` / `CAP-05` | **ARB** | ✅ **RULED 2026-12-13** — the nearest fit, with the trace weakness recorded in the entry rather than hidden |
| **D-3** | Confirm **Stage 1 only** at activation — activation is not permission to implement | **Principal** | Before activation |

## 10 · What this plan does not do

No file created. No registry entry added. Nothing activated. No product code touched. **And no Build Authorisation for any slice is sought or implied.**

---

## 11 · What this completes

With this plan, **all four roles have a runtime design**. Two are built and operative (PDGE, PD-Reviewer); one is proposed and awaiting an ARB ruling (PD-Architect); this one is proposed here.

**After this, the governance programme has no further unbuilt role.** The next work is not more governance — it is **MEM-07**, which needs the Architect, and then **a first authorised slice**, which needs this role. **That is the point at which the programme starts paying for itself.**
