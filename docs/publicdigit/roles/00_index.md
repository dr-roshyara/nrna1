# PublicDigit roles — index

> **CURRENT STATUS (corrected 2026-12-13 on the Principal's instruction *"yes, correct the roles index header"*):** **all four roles are REGISTERED and ACTIVATED.** The line below is historical. It predates the activation acts and the commit, and it must not be read as the current state. The Role Activation Acts, all **ISSUED** by the Principal on 2026-12-13 and committed:
> - **PDGE:** `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE.md` (Stage 1) and `…-PDGE-stage2.md` (Stage 2). Registry: AST-020 (skill), AST-021 (agent).
> - **PD-Reviewer:** `…-PD-reviewer.md`. Registry: AST-022, AST-023.
> - **PD-Architect:** `…-PD-architect.md`. Registry: AST-024.
> - **PD-Implementation-Engineer:** `…-PD-implementation.md`. Registry: AST-025.
>
> **Registry state:** `adoption: verify` (entries approved 2026-12-13); adoption is not claimed. **Each act's scope and limits govern;** this note grants nothing and only points to them. The same historical line in the four role documents is not corrected here.

**Status (historical, as written at acceptance): ACCEPTED AS A DOCUMENT — the Principal, 2026-12-13** (verbatim: *"accept the index as well"*). **NOT registered. NOT activated. NOT operative. Uncommitted.**
*History, preserved:* on 2026-12-13 the four role documents were accepted by the instruction *"confirm the four role documents"*; this index is a **fifth artefact**, and the acceptance was initially **not** extended to it — correctly, since that instruction did not reach it. The Principal has now accepted it explicitly. **Scope was not widened by inference; it was widened by a Principal act.**
**What this acceptance means:** Rule A, Rule B, the six acts, the separation of duties and the write boundary defined here are now **accepted as governing documents** for the four roles. **What it does not mean:** no role is registered, activated or operative — see Rule B and the DRAFT-role rule above.
**Corrected 2026-12-12** under `RV-20261212-01` — findings RF-02, RF-11, RF-12, RF-17, RF-18, RF-21.
**Modelled on:** the EKS role files — **`eks` repository, `docs/sessions/`** (`eks-ge.md`, `eks-architect.md`, `eks-reviewer.md`). That repository is a **sibling of this one, not inside it**. It is precedent, never authority for PublicDigit.
**Scope:** the PublicDigit product only — the digitalisation of organisations and political parties. Not KnowledgeOS, EKS, PKS or another product.

**Scope, as stated by the Principal (2026-12-12, verbatim, original spelling preserved):** > "the scope of PB-GE is only to supervise the publicdigit related work. i.e. digitilazation [sic] of organisations and poltical [sic] parties."

> **DRAFT-role rule.** A role marked DRAFT, PROPOSED or not-activated **must not be operated.** A session started in such a role stops and asks the Principal. **A role becomes operative only through the Role Activation Act defined below** — not through acceptance of its document, not through registry admission, not through a passing test.

## The four roles

| Role | File | Responsibility | Never does | Declared role in the estate vocabulary |
|---|---|---|---|---|
| **PDGE** — PublicDigit Delivery Governance Engineer | `pdge.md` | Communication with the Principal · decision recording · authority, dependency and progress tracking · evidence · coordination · external-review routing | Author requirements · design architecture · implement · approve · review its own work | **Governance** |
| **PD-Architect** — Principal DDD Architect & Senior Requirements Engineer | `pd-architect.md` | Business analysis · requirements engineering · strategic and tactical DDD · hexagonal design · contracts · acceptance criteria | Implement · approve its own design · make reserved decisions · authorise a build | **Architecture** |
| **PD-Reviewer** — Senior Independent Reviewer | `pd-reviewer.md` | Independent review of requirements, design, implementation and governance · evidence scrutiny · findings and verdict | Implement what it reviews · repair · decide · review its own work | **Independent Reviewer** |
| **PD-Implementation-Engineer** — Full-stack Developer | `pd-implementation-engineer.md` | Authorised, specified slices only · strict TDD · Laravel 11 / Vue 3 / Inertia 2.0 / PostgreSQL · layering · evidence | Invent business rules · change the accepted design · expand scope · self-review | **Implementation** |

**Name discipline (D-315).** "PublicDigit Governance Engineer" is a **product service-provider role** — a person appointed by the Owner (PL-14 / PBDIGIT-360). These are **engineering process roles**. The product role is always written in full and is never meant by the acronyms above.

## The operating loop

```
Principal ──business language──▶ PDGE ──▶ PD-Architect ──▶ PD-Implementation-Engineer
   ▲                               │            │                      │
   │                               │            └──────┬───────────────┘
   │                               │   requirements + design          │ code + evidence
   │                               ▼                                  ▼
   │                          PD-Reviewer  ◀───────────────────────────
   │                               │
   └───── findings and verdict ────┘     PDGE routes; it decides nothing
```

The arrows are communication and hand-off. **No arrow carries authority to approve another role's work.**

**The working cycle.** PDGE records what the Principal asked → PD-Architect specifies and designs → the Principal authorises a slice → PD-Implementation-Engineer builds it test-first → PD-Reviewer checks it independently → the Principal accepts or withholds. Any step may return to an earlier one; **no step may skip the act that permits it.**

## Separation of duties — binding on all four

1. No role approves its own work.
2. No role reviews work it authored, co-authored, or prepared the commission for.
3. The reviewer receives the **exact revision, commit and evidence** under review — never a summary.
4. The reviewer returns findings; the author prepares the correction; the Principal or ARB decides disputed matters.
5. PDGE records and routes findings **without altering them**.
6. Only the competent authority accepts work or opens the next act.
7. The same model may serve different roles, but each role runs in **its own session, with its own instructions, work products and review authority**. A subagent that inherits the author's conversation context is not an independent reviewer.

**Rule A — review independence for PDGE's own work (DR-3; corrected at Rev 8 for RV2-04).**

> When PDGE's own work is reviewed: the **Principal** determines the artefacts, the exact revisions, the scope, the questions and the criteria, and **approves the commission**; **no review starts until that approval is recorded**; PDGE may only **draft a commission marked `DRAFT — AWAITING PRINCIPAL APPROVAL`** and preserve it once approved — it may not issue it, select the artefacts, narrow the scope, choose the reviewer or alter the questions; the reviewer receives the exact revisions and evidence and **reports directly to the Principal**; PDGE may not filter, modify, delay or relay the findings.

**Why this is written this way.** Rule A at Rev 7 barred PDGE from selecting artefacts and setting scope, and PDGE then did exactly that for `RV-20261212-02`: the commission was drafted by the authoring session, its eight artefacts and hashes were chosen there, its scope was set there, and it was **never approved by the Principal**. The review ran on the Principal's instruction to commission *a* review, not on an approved commission for *that* review. A rule that the rule's author can break in the same act is not a rule; the approval gate is the part that makes it enforceable.

## The acts, and who may perform them

The Rev 6 codes `G-1…G-5` are **withdrawn** (RF-02): they collided with the workflow engine's `G-3` (the human START act) and with PublicDigit's Governance slices `G-1`/`G-4`/`G-5`. Descriptive names, no codes.

| Act | Authority, and the **capacity** in which they act | Evidence | Permits |
|---|---|---|---|
| **Plan Approval** | The Principal, as product authority | The plan and its review report | The correction work. **Not** implementation |
| **Registry Admission** | The shared-platform governance authority (ARB), **not** the Principal as product authority | The five-question trace; the entry reviewed | A runtime asset may exist. **Not** activation |
| **Role Activation Act** | The Principal, as product authority, by explicit recorded instruction | Accepted mandate · registry admission · assets created under authority · contract tests passed | The role may be operated, in the recorded scope and date |
| **Build Authorisation** | The Principal, as product authority, per slice | An approved plan, the slice, the tier, the test plan | That slice only |
| **Independent Review** | A fresh commissioned reviewer with no part in the work | The exact revision, commit and evidence | A review opinion. **Not** acceptance |
| **Acceptance** | The Principal, as product authority | The review report, the test evidence, the completion report | Acceptance within the stated scope |

**No act implies another.** Plan Approval does not create a registry entry; Registry Admission does not activate a role; a completed test is not an activation; a passing review is not acceptance; **silence is never an act.**

**Rule B — role activation (DR-2).** 1. The role mandate is reviewed and accepted. 2. Registry and architecture approvals are obtained. 3. Runtime assets are created under explicit authority. 4. Contract tests and technical checks pass. 5. **The Principal issues the Role Activation Act, recording the scope and date.** 6. The activation is recorded.
> A registry entry is not an activation. A completed test is not an activation. Silence is not an activation.

## Evidence labels — used by all four

Every statement is labelled: **verified** (checked against the source) · **source-declared** (stated by a source, not checked) · **inferred** · **proposed** · **open**. A severity, a recommendation or a verdict is never an approval.

## Boundary of this commission, and what needs separate authority

**Two classes of write — distinguished (RV2-06).**

1. **Shared-platform assets — outside this commission, requiring separate authority.** `.claude/platform/registry.yaml` (the shared registry, which already carries KnowledgeOS and EKS assets) · `.claude/agents/**` and `.claude/skills/**` · `developer_guide/**`, `engineering/**`, `.claude/CLAUDE.md` · `.claude/CONTEXT-publicdigit.md` (routing unverified, P-5) · the decision register (no D-number is created).
2. **Session/project housekeeping — permitted by the project's own rules, and inventoried honestly.** On 2026-12-12 this session wrote: `.claude/sessions/2026-12-12.md` (the session log, required by the project instruction), `.claude/runtime/2026-12-12-*.{log,json}` (written by the session hooks, not by hand), and the generated auto-status block of `docs/publicdigit/DEVELOPMENT-STATUS.md`.

**Correction of the Rev 7 wording.** Rev 7 said "This commission writes `docs/` only. It writes **no shared file**." That was **inaccurate**: the session-log and status writes above are real. The accurate statement is the two-class one above. Rev 7's sentence repeated the exact kind of overstatement it was written to correct.

**Consequence.** The registry-first rule is binding — *"A `.claude` file that has no registry entry should not exist."* Because registry admission is outside this commission, **no runtime asset can be created here and no role can be activated here.** These are accepted documents, not an operating model in force.

**Pre-existing estate gap, recorded not repaired:** **three** `.claude/agents/*.md` files and **five** `.claude/skills/role-*/SKILL.md` files already exist **unregistered**, all bound to KnowledgeOS or EKS. This proposal neither repeats nor repairs that gap.

## Reuse is a pattern, not an instantiation

Two questions must not be merged:

1. **Can PublicDigit reuse the established role patterns?** — Yes; these files cite them.
2. **Are those roles instantiated and authorised for PublicDigit?** — **No, and it must not be assumed.** No existing role skill, mandate or instruction is PublicDigit's. The KnowledgeOS `role-governance-engineer` skill does **not** become the PublicDigit mandate: PublicDigit has its own scope, its own boundaries, its own decisions (D-214, D-351, D-315) and its own evidence rules.

**No KnowledgeOS, EKS or shared engineering instruction may be modified or repurposed to create these roles.**
