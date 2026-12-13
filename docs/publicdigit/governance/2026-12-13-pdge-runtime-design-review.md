# PDGE runtime design review and four-role readiness — 2026-12-13

> ## ✅ THE TWO ARB RULINGS — 2026-12-13
> **Instruction (verbatim):** *"rule A5 and A2/A3"*.
> **Applied as the only concrete proposals tabled** (§1A and §2A) — stated explicitly so the interpretation is visible and correctable, rather than assumed silently.
>
> | Ruling | Value |
> |---|---|
> | **A5 — `trace.decision`** | **`KOS-OPERATING-MODEL-001`** — a real, adopted (2026-08-19), authorized (2026-08-23) decision that defines the Governance Engineer responsibility. **No identifier invented; no D-number created.** |
> | **A2/A3 — skill** | **`CMP-002` session_manager · `CAP-01` Context Bootstrap & Rehydration · `session-continuity`** |
> | **A2/A3 — agent** | **`CMP-004` workflow_engine · `CAP-06` Discipline Gating & Tripwires · `implementation-guidance`** — partial capability fit recorded in the entry notes |
> | **A4 — ADR** (ruled earlier) | `ADR-AIP-01` |
>
> **Ruling source:** conversation-borne; `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED`.
> **What the rulings do not change:** nothing is admitted, installed or activated. The entries must still be re-added and **approved** (RB-03 → RB-04).

---

**Prepared by:** PDGE-to-be (Role 1) · **Status:** design review and recommendations. Installs nothing, admits nothing, activates nothing, tests nothing.
**Commissioned by:** the Principal's review of 2026-12-13 (deliverables 1–11).

---

## 1 · The finding that changes the registry picture (A5)

**There is no registry validator.** Searched `scripts/` and `.claude/scripts/` for anything that reads `registry.yaml` for validation: **nothing**. The `schema:` key at the top of the file declares only a version and a name — it enforces nothing. **YAML syntax is not semantic validation, and neither is checked automatically.**

So the question "is `trace.decision: UNSET` permitted?" has two different answers:

| Check | Answer |
|---|---|
| Does YAML parse? | **Yes** — verified |
| Is the trace semantically validated by tooling? | **No tooling exists.** Nothing will ever object |
| Does a **written rule** govern it? | **Yes, and it is stricter than any tool** |

`00_ai_engineering_architecture.md:88-89`: *"Five questions per artifact — capability? context? principle? decision? ADR? — **or it must not exist**"*, and `registry.yaml:15-17`: *"An asset that cannot answer them **shall not be registered — and shall not exist**."*

**Consequence I must state against my own work: `AST-020` and `AST-021` as written cannot answer the decision question, and the registry's own header rule says such an entry shall not be registered at all — planned or otherwise.** Nothing stopped me creating them; the rule says I should not have. **The entries are a breach of the written rule, sitting in a file that cannot detect them.**

**Recommended ARB determination — one of three, and I recommend the first:**

| Option | Ruling | Consequence |
|---|---|---|
| **1 (recommended)** | **Remove `AST-020`/`AST-021` until A5 is resolved.** | The registry returns to a compliant state; the drafts stay outside `.claude/`; no work is lost |
| 2 | Rule that a **planned** entry may carry an explicitly unset decision, as an interpretation of "shall not be registered" | Requires the ARB to amend or interpret a written platform rule — a governance act, not a clarification |
| 3 | Resolve A5 with a real identifier | The cleanest outcome; requires a decision that does not currently exist |

**⛔ REMOVED 2026-12-13 — the ARB: *"remove AST-020 and AST-021"*.** The registry is **byte-identical to HEAD** (`git status` clean, 19 assets, last `AST-019`). Both ids are now **free**. The finding that prompted this stands: the entries could not answer the `decision` question, and `registry.yaml:15-17` says such an asset *shall not be registered*.

**My recommendation was option 1.** Removing two entries is cheap; leaving a rule-breaking entry in place and relying on the fact that no tool detects it is how a registry stops being a registry.

---

### 1A · A concrete recommendation for A5, from precedent

The review asked for a precise determination rather than an open question. **The registry already contains a precedent for a non-`PD-nn` decision identifier:**

| Entry | `trace.decision` | Shape |
|---|---|---|
| `AST-019` | `G-KOS-OPERATING-MODEL-001-AMENDMENT-001` | **a commissioning-act identifier**, not a platform decision |
| `AST-001` | `PD-12` | a platform decision |

So `trace.decision` is **not restricted to `PD-nn`** in practice. A commissioning act has been accepted in that field before.

**Proposed determination:** the field is filled with a **commissioning-act identifier naming the Principal's act that established the role** — in the `G-<work-item>-<act>` shape already in use — **assigned by the ARB**, not by me, and recorded with its wording, date and scope under the proposed evidence standard. That identifier is a real reference to a real act; it is not borrowed from another lane and it does not create a D-number.

**What this does not fix:** the act it names is still **conversation-borne**, with no repository provenance link. The identifier would be honest and precise; it would not make the underlying act independently retrievable. Requirement 5 of the evidence standard remains unsatisfied.

## 2 · A2 and A3 — the mappings are weaker than the fields suggest (deliverable 4)

| Field | Current | Assessment |
|---|---|---|
| **Capability `CAP-06`** *Discipline Gating & Tripwires* — "surface the standing sequence … and the gap sequence before violations happen" | PROPOSED | **Plausible fit.** PDGE does surface the sequence and gates. But it also does decision recording and authority tracking, which CAP-06 does not describe. **Partial fit, not a clean one** |
| **Component `CMP-004` workflow_engine** — "minimal form: tripwires + plans/progress convention" | PROPOSED | **Weak fit.** Every existing `CMP-004` asset is a **script** (`AST-015`…`AST-019`). An **agent definition is not a mechanism.** The component was constituted for executable workflow machinery |
| **Context `implementation-guidance`** | inherited from `CMP-004` | Follows the component; inherits its weakness |
| **Principle `AIP-12`** | derived | Sound — ADR → Capability → Rule → Implementation is exactly the requirement being met |
| **ADR `ADR-AIP-01`** | **ruled by the ARB** | Accepted |

**Assessment: A2 is not established, and the evidence points against `CMP-004`.** An agent definition is a different kind of asset from the scripts that component owns. **Recommendation:** the ARB either (a) rules that agent and skill definitions fall under `CMP-004` by extension, or (b) constitutes a component for the lane's role assets. **I do not recommend (a) silently** — it would make "component" mean two different things in one file.

**Capability fit:** CAP-06 covers the gate-surfacing duty only. If the ARB wants one capability per asset, PDGE may **partially** realize CAP-06, and its recording/tracking duty may have no capability at all — which is itself an answer the ARB should have.

---

### 2A · Corrected recommendation — the two assets belong to different components

**My earlier answer was wrong for the skill.** I proposed `CMP-004` for both. Checking the component catalogue against what each asset actually does gives a sharper answer, because the registry asks the five questions **per asset**, not per role.

| Asset | What it actually does | Component | Capability | Context |
|---|---|---|---|---|
| **`role-pdge` skill** | on invocation, assembles the governed state — which documents, which registry state, which activation — and starts the session in the role | **`CMP-002` session_manager** (`status: adopted`) | **`CAP-01` Context Bootstrap & Rehydration** — *"assemble the correct governed state … into every session start"* | `session-continuity` |
| **`pdge` agent** | reads records, checks gates, reports; refuses when activation is missing | **`CMP-004` workflow_engine** | **`CAP-06` Discipline Gating & Tripwires** — **partial fit, recorded as such** | `implementation-guidance` |

**Evidence:** `CMP-002 session_manager` `realizes: [CAP-01, CAP-02]`, `bounded_context: session-continuity`, `status: adopted` (`registry.yaml`). `CAP-01` is quoted from `Phase-02.5-Certification-Plan.md:38`.

**Why the skill is not `CMP-004`:** every asset in `CMP-004` is a **script** performing workflow mechanics. A role skill does no mechanics — it **bootstraps a session**. Filing it under `CMP-004` would have made "component" mean two unrelated things.

**Why the agent stays `CMP-004`:** it does check a gate (activation) before acting, which is `CAP-06`'s stated duty — but only partly, since it also records and tracks, which `CAP-06` does not describe. **The partial fit is recorded in the entry's notes rather than hidden.**

## 3 · PDGE agent draft — review and revision (deliverable 1, 5)

**Revised to v2.** Findings classified:

| # | Sev | Finding | Correction in v2 |
|---|---|---|---|
| **A-1** | **CRITICAL** | v1 held `Bash`, disclosed the write risk, and relied on an instruction. **A disclosure is not a control** | **`Bash` removed.** Tools are now `Read, Grep, Glob` only. **The read-only property is structural**: those tools cannot write |
| **A-2** | MAJOR | Activation checked `AST-020` only, not `AST-021` | Both entries must be approved; **one approved and one planned is NOT ACTIVATED** |
| **A-3** | MAJOR | The check could not distinguish "not activated" from "cannot tell" | Three outcomes: **NOT ACTIVATED · UNVERIFIABLE · ACTIVATED**, each with its own wording |
| **A-4** | MAJOR | Scope and date not verified | The act must name the role, a scope and a date; a generic statement is not a scope |
| **A-5** | MAJOR | No check that the running file matches the approved one | Hash/revision comparison where recorded; mismatch = **UNVERIFIABLE** |
| **A-6** | MODERATE | Capability loss from removing `Bash` was not stated | §4 of the draft states exactly what is lost: hashes, git state, risk tier — and that these must be **requested and labelled `source-declared`** |

**The trade-off, stated plainly:** `Read`/`Grep`/`Glob` cannot write, so the guarantee is real. The cost is that PDGE cannot compute a hash, inspect git, or run the classifier. **A guarantee kept by asking beats a risk merely disclosed.**

---

## 4 · PDGE skill draft — review (deliverable 2)

Complete file reviewed. **v2 changes:**

- **Activation checks now identical to the agent's** — both assets, act, scope, date, hash, three outcomes.
- **The skill declares its own weakness:** it runs in the Principal's session and **inherits that session's tools**, so the agent's structural guarantee **does not apply**. Its Stage 1 discipline is **behavioural**. That asymmetry is stated in both files rather than left for a reader to discover.
- No duplicate authority: the skill is a pointer to the accepted role documents and the agent file; it authors no rules.
- `disable-model-invocation: true` retained — user-invoked only; nothing can invoke it autonomously.

---

## 5 · Rule A's reporting channel — a narrower problem than it appeared (deliverable 6)

**Finding: a supported channel exists.** A **subagent's** report necessarily returns to the session that called it — Rule A cannot be met that way. But a reviewer run as its **own top-level session** reports to the Principal in its own terminal, with no intermediate. That satisfies Rule A exactly.

**So the limitation is not "Rule A cannot be met"; it is "Rule A cannot be met by a subagent".** Both drafts now say so: if asked to run a review of its own work as a subagent, the role must refuse and say why.

**What remains unresolved:** the Principal must start that second session. There is no mechanism by which this session can cause a separate terminal to exist. **That is a workflow constraint on the Principal, not a defect in Rule A**, and it should be recorded as such rather than presented as automated independence.

---

## 6 · Four-role runtime architecture — the minimum (deliverable 7)

**Recommendation: 4 skills + 1 agent.** Not four agents, not eight assets.

| Role | Skill | Agent | Why |
|---|---|---|---|
| **PDGE** | ✅ `/role-pdge` | ✅ **the one agent** | Its read-only duty should be **structurally** guaranteed; only an agent can be tool-restricted |
| **PD-Architect** | ✅ | ❌ | Conversational design work; a user-invoked session suffices. An agent adds no guarantee a skill lacks |
| **PD-Reviewer** | ✅ | ❌ | Independence comes from a **fresh top-level session**, not from an agent definition |
| **PD-Implementation-Engineer** | ✅ | ❌ | Needs full tools (`Write`, `Bash`, tests) — the opposite of what an agent restriction provides |

**Rationale from the evidence:** KnowledgeOS has 5 role skills and 3 agent definitions, and **its agents are auditors, not role sessions** — exactly this shape. **The single agent is the reader that must be caged; the roles that design, review and build should not be.**

**Total: 4 registry entries for skills, 1 for the agent — not 8.** Each needs its own approval and its own activation act; that is 5 admissions and (if separate) 4–5 activation acts, **not** the "four of everything" I previously guessed.

---

## 7 · The eight pre-existing unregistered assets (deliverable 8)

**Inventory and proposed action. Nothing modified, registered or deleted.**

| Asset | Kind | Likely owner | Proposed reconciliation |
|---|---|---|---|
| `kos-lane-reviewer.md` | agent | KnowledgeOS lane | Inventory; ask the owner whether it is live |
| `kos-theory-reviewer.md` | agent | KnowledgeOS lane | as above |
| `kos-verification-auditor.md` | agent | KnowledgeOS lane | as above |
| `role-governance-engineer/SKILL.md` | skill | KnowledgeOS lane | as above |
| `role-lead-ddd-architect/SKILL.md` | skill | KnowledgeOS lane | as above |
| `role-verification-auditor/SKILL.md` | skill | KnowledgeOS lane | as above |
| `role-implementation-engineer/SKILL.md` | skill | KnowledgeOS lane | as above |
| `role-eks-architect/SKILL.md` | skill | EKS lane | as above |

**All eight belong to other lanes.** None is PublicDigit. **Recommendation: the reconciliation is those lanes' work, not this commission's.** It should **not** block PDGE — the written rule governs new assets, and I have followed it for the two I touched (by not installing them). **Retroactive compliance is a separate decision for each owner.**

---

## 8 · Test-first acceptance strategy — design only, no tests written (deliverable 9)

**24 properties, all static document checks.** They cannot prove behaviour; they cannot run until the files exist. Grouped by what they protect:

| Group | Properties | Critical cases the Principal named |
|---|---|---|
| **Activation correctness** | T1, T11, T14 | **invalid activation**; **conflicting activation records**; **NOT ACTIVATED vs UNVERIFIABLE**; scope and date present |
| **Registry integrity** | T17, T18 | **missing registry entry**; entry still `planned`; **incomplete traceability** (`decision: UNSET`) |
| **Runtime integrity** | T3, T4′, T5 | **changed runtime asset hash**; **prohibited tools** present; **residual Bash** — *now structurally impossible in the agent and must be asserted so* |
| **Authority boundaries** | T6, T20, T23, T24 | **scope violations**; PDGE asserting approval; authorship leaking into PDGE |
| **Reviewer independence** | T21, T22 | Rule A present; the skill cannot self-invoke |
| **Traceability and history** | T7, T8, T9, T10, T12, T13, T15, T16, T19 | citations resolve; no rule duplication |

**The highest-value new properties, given how this work failed:** a test that the agent's tool list contains **no** `Bash`/`Write`/`Edit`; a test that both assets must be approved together; and a test that `UNSET` in `trace.decision` **fails** — which would have caught my own registry entry.

**Not written, not executed.** Written after authorisation.

---

## 9 · Readiness matrix (deliverable 10)

| Item | State | Blocked by |
|---|---|---|
| Four role documents | **ACCEPTED** | — |
| `00_index.md` | **ACCEPTED** | — |
| Plan Rev 10 | **APPROVED** (DR-1 departure recorded) | — |
| ADR-AIP-01 | **RULED** | — |
| `AST-020`, `AST-021` | **REMOVED 2026-12-13 by the ARB** — ids free; registry byte-identical to HEAD | — |
| `trace.decision` | **UNSET** | ARB |
| A2 component, A3 capability | **NOT ESTABLISHED** | ARB |
| Agent draft v2 | **REVISED** | A5, entry approval, activation |
| Skill draft v2 | **REVISED** | as above |
| Runtime installation | **NOT AUTHORISED** | registry-first |
| Contract tests | **DESIGNED, not written** | authorisation |
| Role activation | **NOT AUTHORISED** | Rule B |
| Eight historical assets | **INVENTORIED** | other lanes |

## 10 · Evidence inventory

| Artefact | sha256 |
|---|---|
| `docs/publicdigit/governance/drafts/2026-12-13-DRAFT-agent-pdge.md` | `44e63b891d6496c391e4ab2f06a1ecbb47273756553008b926ff6cb0a075f49e` |
| `docs/publicdigit/governance/drafts/2026-12-13-DRAFT-skill-role-pdge.md` | `1230d1f2178f59a1fc1bcf18e646204177e9adc6879de3c6240f88d927441f77` |
| `.claude/platform/registry.yaml` | `97c786d5a07bc61b78da85c542d954a192d9c3584a812317028400ff09239858` |
| `docs/publicdigit/governance/2026-12-13-registry-admission-request-PDGE.md` | `274ba45d33d717f668c99959b783d674e380f843c682b6ab38df0916083e8149` |
| `docs/publicdigit/governance/2026-12-13-four-role-readiness-and-reconciliation.md` | `d60caed3d3ef7744f3ebf41f2e7a39baa717594b04a0ababafdedd559053800a` |

**These were computed immediately before this line was written, from the files as they now stand.** They are **not** independently reproduced — the authoring session generated them, and that limitation is unchanged from every previous inventory.

**And a disclosure about the first draft of this table:** it contained a placeholder in the hash column that looked like a real hash. **I wrote it, noticed it, and replaced it with computed values.** It is recorded here because a plausible-looking hash that was never computed is precisely the defect class this work has spent six rounds correcting — and because the reviewer of this record should know that one existed, even briefly.

## 11 · What I recommend, in one paragraph

**Remove `AST-020`/`AST-021` (option 1) or resolve A5; rule on A2/A3; leave the historical assets to their owners; then approve the two revised drafts, install them, and run the contract tests.** The design is now small — **4 skills and 1 agent** — and the one genuinely constrained asset has a real, structural guarantee instead of a disclosed risk.
