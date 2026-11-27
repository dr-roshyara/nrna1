# EKS foundational architecture discovery: problem space, domains, context map, and reality

| Field | Value |
|---|---|
| **Kind** | Read-only architectural discovery. **It decides nothing, changes nothing, creates no ticket.** |
| **Commission** | The Principal DDD Architect's *"EKS — Foundational Architecture Discovery"* (2026-11-27) |
| **Author** | Claude Code (Opus 5.5). It wrote much of the recent EKS work, so it is **not independent**. Source reading was split across three read-only sub-readers; their load-bearing claims were re-verified directly (§2) |
| **Placement** | PENDING (`doc-placement.php` exit 2; cross-product research; as for this folder) |
| **Labels** | **VERIFIED** (checked in the repository by this author) · **SOURCE-DECLARED** (stated by a cited source, with that source's status) · **INFERRED** · **UNKNOWN** |

## 0. Disagreements and additions (stated first)

1. **The report is committed**, as every report today. The prohibitions cover architecture documents, code and instructions, not saving the deliverable.
2. **Restricted sources were not opened:** sealed, hold-out and review folders of the KnowledgeOS research lane. Where they would decide a point, the point is UNKNOWN.
3. **The commission assumed an "EKS base architecture" exists. It does not, under that name.** The base architecture that *was* decided is the **AI Engineering Platform (AIP)**. That is the main finding (§1).

## 1. Executive summary

1. **No ratified architecture called "EKS" exists.**
   - Sources give **four definitions** of EKS: an assurance ecosystem; a governed YAML/Markdown corpus continuous with PKS; two code systems; a product-independent engine.
   - They give **five different context lists**, none ratified.
   - A proposal to **"retire EKS" (the name)** was never decided and is recorded as **OPEN**.
   - The Principal's only statement on it is a *confirmed direction, not an adopted definition*: **"EKS is one capability of KnowledgeOS"** (I-013 D1).
2. **The decided base architecture is the AI Engineering Platform:**
   - **ADR-AIP-01** (Accepted 2026-07-08) freezes `engineering/architecture/baseline/Phase-02-Domain-Model.md` as Baseline v1.0: mission, six bounded contexts, two external domains, a context map, aggregates, a three-tier governance model.
   - **ADR-AIP-02** (Accepted): *"The AI Engineering Platform exists solely to improve delivery of PublicDigit."*
   - **ADR-AIP-03** (Accepted 2026-08-17) adds **BC-7 Governed Session Orchestration**.
   - **This is the architecture EKS work should be measured against.**
3. **Reality against that architecture:**
   - The **evidence-producing contexts work** (BC-4 fitness functions, BC-5 reviews, BC-6 decision records).
   - The **contexts that should deliver knowledge to the working session do not** (BC-2's bootstrap payload is truncated; BC-1's Knowledge Packages exist but are never delivered).
   - The **Tier-1 "blocking gates" are not executable as designed**.
   - **CI, the one place several gates do execute, has not run on the last 318 commits** (the branch was last pushed 2026-11-16).
4. **Your goal ("EKS usable for any project; PKS first; EKS and PKS instruct the agent") contradicts an accepted ADR.**
   - AIP-02 binds the platform to PublicDigit alone.
   - R-101 (Accepted 2026-11-27) moved part of it towards product independence, without amending AIP-02.
   - **This is a decision, not a build** (§14, S-1).
5. **The smallest coherent response uses what the base architecture already designed:**
   - connect BC-1's Knowledge Packages to BC-2's bootstrap, instead of inventing context cards;
   - get CI gates running again;
   - validate EKS-77 before making anything executable;
   - decide AIP-02 versus product independence.

## 2. Source authority and methodology

**Source hierarchy, as the records themselves define it** (SOURCE-DECLARED):
1. Human acts recorded verbatim: the ADR-AIP log, the decision records.
2. Accepted ADRs.
3. Frozen artefacts.
4. PROPOSED standards. ES-001..006 are "constitutional truth" by name but **every header reads PROPOSED** (VERIFIED by the reader; R-38 stands).
5. The DRAFT Decision Model.
6. AI-generated PROPOSED documents, which carry **no authority** ("supersedes nothing until a recorded human act says so").

| Source | Status | Role here |
|---|---|---|
| `engineering/architecture/adr/ADR-AIP-01-AI-Engineering-Platform-Baseline-v1.0.md` | **Accepted** (Chief ARB, 2026-07-08) **[VERIFIED]** | the decision |
| `engineering/architecture/baseline/Phase-02-Domain-Model.md` | **FROZEN, Baseline v1.0**; authority "Generated", accepted by human act **[VERIFIED]** | the base architecture |
| `…/ADR-AIP-02-Product-Primacy.md` | **Accepted** **[VERIFIED]** | the purpose constraint |
| `…/ADR-AIP-03-Governed-Session-Orchestration-Context.md` | **ACCEPTED** (PO/ARB, 2026-08-17), over the accepted baseline `KOS-ARCH-BASELINE-001` Phase A v1.1 (acceptance `378f6eaa`) **[VERIFIED]** | BC-7 |
| `…/ADR-AIP-LOG-Platform-Rulings.md` R-37, R-38, R-40, R-101 | rulings in force; R-101 **ACCEPTED** 2026-11-27 **[SOURCE-DECLARED]** | boundary and freezes |
| `docs/knowledgeos/IMPLEMENTATION-TRACK-DECISION-RECORD.md` I-003, I-013, I-014 | decided / **confirmed directions, not adopted mission** **[VERIFIED quotes]** | EKS's standing |
| `engineering/architecture/c4/Engineering_Knowledge_System_Reference_Model.md` | "descriptive · living"; **not a governance artifact** **[SOURCE-DECLARED]** | an explanatory map, not authority |
| EKS "current architecture baselines" (2026-08-01, 08-21), research definition (09-29) | reconstructions / investigations **[SOURCE-DECLARED]** | evidence, not authority |
| KnowledgeOS theory, ch. 10 strategic design | settled at S0, **unversioned, partly conditional; EKS deliberately not opened** **[SOURCE-DECLARED]** | the future kernel, not current EKS |
| PKS-ADR-001; PKS validation report | **PROPOSED**, disposition PENDING; generated **[SOURCE-DECLARED]** | the PKS programme |

**Method:**
- **Reading:** sources read by three read-only sub-readers (EKS architecture; authority; PKS/KnowledgeOS context), each claim cited by line. The load-bearing claims were re-read directly: ADR-AIP-01/02/03 status lines, the I-003 and I-013 quotes, and Phase-02 §1–§3 and §6.
- **Reality evidence:**
  - EKS-76's transcript analysis (39 sessions since 2026-11-01);
  - fresh checks of CI wiring, the push state, knowledge-lint, packages and architecture tests;
  - code searches for the designed aggregates.

## 3. Foundational problem definition (SOURCE-DECLARED, Phase-02 §1, frozen)

> **"The AI Engineering Platform owns the production, preservation, and verification of engineering *evidence* — never engineering *authority*."**

| Disposition | Responsibility |
|---|---|
| **Owns** | Governed work products (decision drafts, capability models, implementation plans, review analyses, verification evidence, knowledge cards, session continuity records), all entering as `generated`/`provisional`; the guards over the platform's own rules |
| **Coordinates** | A ticket's flow through the frozen 15-step process; **"the assembly of the right knowledge into the right working session"**. Mechanism, never policy |
| **Preserves** | The audit trail: traceability, gate verdicts, session history |
| **Observes** | Authoritative artefacts: ADRs, the Implementation Process, ER-01..05, PGP-01..05, CI-1..5, certified capabilities |
| **Does NOT own** | Approval and certification; the governed artefacts themselves; architectural decisions, value judgments, merge authority (permanently outside) |

- **Principle:** "discover ≠ decide ≠ check ≠ entrench", applied to an AI actor.
- **Purpose constraint (ADR-AIP-02):** "exists solely to improve delivery of PublicDigit".

## 4. Problem space

| Element | Content | Label |
|---|---|---|
| Actors | the AI actor doing the work; human engineers; Human Authority (ARB · Chief Architect · Sponsor), today the Principal | SOURCE-DECLARED (Phase-02 §2, §7) |
| Failure modes addressed | AI output mistaken for authority; progress claimed without evidence; step skipping (GREEN without RED); architecture drift; knowledge contradictions; guard weakening; lost context between sessions | SOURCE-DECLARED (Phase-02 §6, Tier 1/2) |
| Outcomes | evidence-bearing engineering support under separation of duties; "software · decisions · evidence · learning · value" | SOURCE-DECLARED (Phase-02 §1; RM:35, non-authoritative) |
| Inside | the six (seven) platform contexts | SOURCE-DECLARED |
| Outside | decisions, certification, merge; the product's own governance; AI agents as actors | SOURCE-DECLARED |
| **The Principal's present goal (2026-11-27)** | EKS usable for any project; PKS produced while developing; EKS and PKS instruct the agent; a mandatory engineering path | **stated in conversation; not in any record; conflicts with ADR-AIP-02** |

## 5. Domain model

| Subdomain | Class | Source | Note |
|---|---|---|---|
| **Architecture Governance** (BC-6 plus the governance model) | **Core** (ARB ruling R-3, 2026-07-07) | Phase-02 §1 **[VERIFIED]** | the platform's unique value |
| Verification & Evidence (BC-4) | Supporting | Phase-02 §1 **[VERIFIED]** | "indispensable but Supporting" |
| Knowledge Governance, Session Continuity, Implementation Guidance, Adversarial Review Support | not individually classified | Phase-02 §2 | supporting by function **[INFERRED]** |
| Governed Session Orchestration (BC-7) | **Supporting Subdomain / platform capability** | ADR-AIP-03 **[VERIFIED]** | must not drift into authority |
| **The platform within the estate** | **Supporting Subdomain of PublicDigit** (Election is Core) | AV §0 (ARB-proposed views); RM:120 **[SOURCE-DECLARED]** | consistent with AIP-02 |
| KnowledgeOS (future kernel) | its own subdomains (ch. 10: Core = standing, well-foundedness, presentation) | **S0, unversioned** **[SOURCE-DECLARED]** | future, not current EKS |

## 6. Domain and subdomain classification: tensions

- **The Core/Supporting inversion** (RM:120): engineering governance is the platform's Core *within* the platform, but the platform is Supporting *within* PublicDigit. "Platform rules do not transfer unchanged" to a KnowledgeOS product **[SOURCE-DECLARED]**.
- **"EKS" is not a subdomain.** It is a name applied to different subsets of the above at different times **[INFERRED from four definitions]**.

## 7. Bounded contexts (SOURCE-DECLARED, Phase-02 §2, frozen; BC-7 per ADR-AIP-03)

| BC | Owns | Published Language |
|---|---|---|
| **BC-1 Knowledge Governance** | knowledge-card registry and graph; status × authority; **Knowledge Packages**; knowledge-lint guard | card schema, **package manifest**, graph |
| **BC-2 Session Continuity** | session records, context snapshots, **bootstrap payload assembly**; "the repo wins" | snapshot, bootstrap payload |
| **BC-3 Implementation Guidance** | per-ticket **Implementation Plan**, step tracking, derived progress, advisory coaching; coordinates the 15 steps | plan, WBS, step status |
| **BC-4 Verification & Evidence** | fitness-function catalogue (RED-first), **immutable ledger of gate verdicts**, verification matrix, traceability | Gate Verdict, Evidence Record |
| **BC-5 Adversarial Review Support** | adversarial review analyses (sees only *published* artefacts) | review analysis |
| **BC-6 Design & Decision Support** | decision **drafts** and capability **models** before approval | drafts |
| **BC-7 Governed Session Orchestration** | work items, session assignments, roles, transitions, grants, handoffs, human-act registration | (workflow records) |
| External A **Project Governance** | ERs, PGPs, the frozen process, EKP spec, CI-1..5, approved ADRs | OHS/PL upstream |
| External B **Human Authority** | ARB · Chief Architect · Sponsor; authoritative decision events | event feed |

## 8. Context map

As declared (Phase-02 §3, frozen), annotated with **today's operational status** (from §11–§12):

```
            PROJECT GOVERNANCE (External A, upstream; OHS/PL)        [ES-001..006 still PROPOSED]
     ERs · PGPs · Implementation Process · EKP spec · CI-1..5 · approved ADRs (+ decision record D-nn)
        │Conformist        │Conformist        │Conformist        │Conformist
        ▼                  ▼                  ▼                  ▼
  BC-6 Design &      BC-3 Implemen-     BC-4 Verification   BC-1 Knowledge ──OHS/PL (packages)──► BC-2 Session
  Decision Support   tation Guidance    & Evidence          Governance          ✗ not delivered    Continuity
  [works, manual]    [plans: manual;    [fitness fns ✓;     [cards ✓, lint ✓;                     [bootstrap ✗
                      Tier-1 gates ✗]    ledger ✗; CI idle]   packages exist]                        2 KB of 936 KB]
        │Supplier          ▲ gate verdicts   │ evidence                                  ▲ active ticket
        ▼                  │ (✗ not as data)  ▼                                          │ (C-S) ✗ no feed
  HUMAN AUTHORITY ◄── BC-5 Adversarial Review Support [works: fresh-subagent and letter reviews]
  (the Principal)        BC-6 ◄─ Separate Ways ─► BC-5 [honoured in practice]
        │ authoritative decision events ──► all contexts (Conformist)   [recorded by hand]
  BC-7 Governed Session Orchestration [built; used for KnowledgeOS until 2026-09-27; 0 product use]
```

Where **"EKS" and "PKS" fall on this map** (INFERRED; no source states it):
- **PKS** ≈ the product's knowledge within **Project Governance** (decisions, ADRs, rules), plus `pks/engineering-path/` as product input (R-101).
- **"EKS"** ≈ the **platform contexts BC-1…BC-7**, plus code in `scripts/` (the engineering-path package, the capability layer, the observation runtime).

## 9. Base solution architecture (SOURCE-DECLARED, Phase-02 §6)

| Tier | Mechanism | Context |
|---|---|---|
| **1 — Blocking** (executable; "cannot be argued past") | Authority Boundary · **Honesty Invariant** (no verdict without executable-output provenance) · **Step ordering** (no GREEN without RED; no PR without verdicts; no Done without 14/14 DoD) · knowledge integrity · separation of duties · constitutional halt · action-space asymmetry | BC-1, BC-3, BC-4, BC-5 |
| **2 — Reminders** (facts surfaced, work continues) | stale snapshot · pending DoD · provisional knowledge in a gate · missing developer guide · **discipline tripwire** | BC-2, BC-3 |
| **3 — Advisory** | TDD coaching · **ER-05 convergence (complexity-trend) advisories** · capability-reuse hints. *"Advice, too, must cite its grounds"* | BC-3, BC-4 |

**Where today's mechanisms belong (INFERRED from responsibilities):**
- **Risk classifier (EKS-59):** BC-3/BC-4. It decides which process and gates apply.
- **97-lesson registry:** BC-1 knowledge.
- **Observation pipeline (LCOM4, test presence):** BC-4 evidence sources, feeding **Tier-3 ER-05 advisories**.
- **Edit-time hooks:** the Tier-2 tripwire.
- **`inject-context.sh`:** BC-2 bootstrap.
- **Workflow engine:** BC-7.
- **EKS-73 "context cards":** a re-invention of **BC-1 Knowledge Packages delivered through BC-2**.

## 10. Responsibilities and ownership: what the base architecture already answers

| Question raised today | Answered by the base architecture? |
|---|---|
| Who assembles task knowledge for the agent? | **Yes: BC-2 assembles; BC-1 publishes packages** |
| Is the risk/process path advisory or blocking? | **Tier 1 for step ordering, Tier 2/3 for the rest**; the classifier itself is not in the model |
| Where do measurements like LCOM4 belong? | **BC-4 evidence feeding Tier-3 advisories, which must cite grounds** |
| Who decides? | **Human Authority only**; the platform supplies drafts and evidence |
| Is EKS product-independent? | **No: AIP-02 binds it to PublicDigit.** R-101 adds an input boundary only |

## 11. Implementation-to-architecture assessment

| BC | Implementation evidence | Status |
|---|---|---|
| **BC-1** | 132 knowledge docs under `docs/knowledge/`; `knowledge-lint` in `package.json` and `.github/workflows/knowledge-lint.yml`; **2 packages** (`docs/knowledge/portal/packages/architecture-review.yaml`, `implement-aggregate.yaml`) **[VERIFIED]** | implemented; **packages disconnected** from any session flow |
| **BC-2** | `inject-context.sh` (SessionStart); `.claude/sessions/`, `CONTEXT*.md` by hand **[VERIFIED]** | implemented but **not functioning for its core duty** (§12) |
| **BC-3** | EP-01 plans as Markdown (`docs/plans/`); **no ImplementationPlan / step-order code** (no such class in `app/` or `scripts/`) **[VERIFIED]**; discipline hook (Tier 2) **[VERIFIED]**; classifier instruction (EKS-77) **[VERIFIED]** | **partially implemented**; Tier-1 step gates enforced only by human approval and discipline |
| **BC-4** | **54** `tests/Architecture/*.php`; ratchet, deptrac, PHPStan, greenfield merge gate in CI workflows **[VERIFIED]**; **no GateVerdict ledger** (no class; verdicts are test output and JSONL observations) **[VERIFIED]**; observation runtime and capability layer are two unconnected code systems **[SOURCE-DECLARED, RD:43-56]** | fitness functions **implemented**; ledger and honesty invariant **missing** as designed |
| **BC-5** | fresh-subagent reviews; `kos-*` reviewer agents; external letter reviews; producer barred **[VERIFIED in today's practice]** | **operational (manual)** |
| **BC-6** | decision record (446 KB, 427 D-rows), ADRs, decision briefs **[VERIFIED]** | **operational (manual)**; not selectable per task |
| **BC-7** | five PHP scripts with contract tests; 22 KnowledgeOS records until 2026-09-27; 0 product executions **[VERIFIED, EKS-76]** | implemented; **disconnected from product work** |
| External A | ES-001..006 PROPOSED; Implementation Process v1.0 frozen, v1.1 Draft **[SOURCE-DECLARED]** | partially ratified |
| External B | the Principal; decisions recorded by hand | operational; **also the integration point** (letters) |

## 12. Evidence-based operational assessment

| Capability | Operational evidence | Verdict |
|---|---|---|
| BC-2 bootstrap payload | about 936 KB produced, **about 2 KB delivered**, in 38 of 39 sessions **[VERIFIED, EKS-76]** | **not functioning** |
| BC-1 packages → BC-2 | only an indirect pointer: `.claude/CLAUDE.md:39` names the portal index, which lists packages. No hook, bootstrap or instruction delivers a package for a task **[VERIFIED by search]** | **discoverable, not delivered** |
| BC-3 process selection | the classifier was never run in product work before EKS-77; EKS-77 unvalidated **[VERIFIED]** | unproven |
| BC-4 fitness functions | run locally by agents in TDD **[VERIFIED in today's pilots]**; **CI has not run on 318 commits since the last push (2026-11-16)** **[VERIFIED: `origin/election-flow-updated` at 2026-11-16]** | local: operational; **CI: idle** |
| Tier-2 reminders | 112 deliveries since 2026-11-01; once per day globally **[VERIFIED, EKS-76]** | operational, mistimed |
| Tier-3 advisories (ER-05 / LCOM4) | LCOM4 computed, not stored or delivered; 1 outcome recorded **[SOURCE-DECLARED, EKS-74]** | not functioning |
| BC-5 review | many fresh reviews today, two of which found real defects (EKS-70, EKS-73 evaluators) **[VERIFIED]** | operational |

## 13. Architectural gap analysis

| ID | Area / BC | Expected | Actual | Evidence | Impact | Kind | Root cause (confidence) |
|---|---|---|---|---|---|---|---|
| **AG-1** | Identity / purpose | one decided system with a decided purpose | "EKS" has four definitions; AIP-02 (PublicDigit only) vs R-101 and the Principal's goal (any project); "retire EKS" open; SD1-05 pending | §1, §2 | every EKS decision rests on an undefined subject; reusability is undecidable | **architectural / decision** | no ADR names the subject (high) |
| **AG-2** | BC-2 + BC-1 | the right knowledge assembled into the session per task (packages → bootstrap) | the bootstrap is truncated; packages are never delivered | §12 | rediscovery; missed governing decisions (PBDIGIT-415 history; EKS-73: 3/3 vs 0/3) | **integration** | BC-2 implemented as a whole-file dump, not as package assembly (high) |
| **AG-3** | BC-3 Tier 1 | step ordering executable ("cannot be argued past") | enforced by human approval, discipline and a Tier-2 tripwire only | §11 | depends on agent compliance; EKS-77 at instruction level | **implementation** | ImplementationPlan aggregate never built (high) |
| **AG-4** | BC-4 | gates run on every change; verdicts recorded with provenance | CI idle for 318 commits; no verdict ledger | §11, §12 | Tier-1 gates effectively off for current work; nothing records verdicts as data | **operational + implementation** | branch not pushed since 2026-11-16 (high); ledger never built (high) |
| **AG-5** | BC-4 evidence → Tier 3 | advisories citing grounds (ER-05) | LCOM4 duplicated in two code systems, not stored, not delivered | EKS-74; RD:43-56 | the Principal's "LCOM4 is not usable" | **implementation / measurement** | two unconnected code systems (medium) |
| **AG-6** | BC-7 | orchestration of governed work | used only for KnowledgeOS work, until September | EKS-76 | role/orchestration vocabulary overstates control | **operating model** | never connected to product work (high) |
| **AG-7** | External A | ratified standards as "truth" | ES-001..006 PROPOSED; Decision Model DRAFT | §2 | the authority chain's top is unratified | **governance** | R-38 consolidation never completed (medium) |
| **AG-8** | PKS | one meaning of PKS | three referents (domain programme; product inputs; per-product knowledge space); OQ-PKS-7, T0-03b open | context reader | "PKS first" cannot be operationalised without deciding which PKS | **domain model** | unresolved naming and extent (high) |

*Not every observation becomes an action.* EKS-76's OG-1…OG-8 map onto these: OG-1→AG-3; OG-2→AG-2; OG-3→Tier 2 timing; OG-4→AG-6; OG-5→AG-5; OG-6→AG-4 (no ledger, no learning); OG-7→AG-4; OG-8 corrected.

## 14. Solution space (candidate interventions; none implemented)

| # | Closes | Existing capability to reuse | Change needed? | Smallest form | Evidence of closure | Needs |
|---|---|---|---|---|---|---|
| **S-1** | AG-1 (and AG-8) | ADR-AIP-01/02, R-101, I-013 D1 | **a decision** | one ADR stating what "EKS" denotes relative to AIP, and whether AIP-02's "solely PublicDigit" is amended to "product-independent platform; PublicDigit is the first product" (with PKS = the product-side inputs) | an accepted ADR; no conflicting definitions in force | **Principal/ARB** |
| **S-2** | AG-4 (CI part) | the existing CI workflows | **operational only** | push the branch (or run the same gates locally before each commit) | the CI runs green or red on current HEAD | **the Principal** (pushing is outward-facing) |
| **S-3** | AG-3 | EKS-77 instruction | validate first | observe two product changes in a new session (EKS-77 measure) | classifier run before the plan; tier recorded and respected | the Principal (observation go) |
| **S-4** | AG-2 | **BC-1 Knowledge Packages + BC-2 bootstrap** (designed, partly built) | yes, small | replace the 936 KB dump with the BC-2 design: a short bootstrap that names the task's package(s) | the next task's session receives its package; governing decisions surface (EKS-73 measure) | Principal; follows S-1 (whose packages?) |
| **S-5** | AG-5 | one LCOM4 implementation; Tier-3 advisory design | later | store the measurement; deliver it as a Tier-3 advisory with grounds | an advisory with grounds appears before a design choice | after S-4 |
| **S-6** | AG-4 (ledger) / AG-3 (executable gates) | — | only on evidence that S-2/S-3 are insufficient | — | — | later decision |
| — | AG-6, AG-7 | — | decisions only | keep BC-7 for KnowledgeOS; complete or explicitly suspend the ES ratification | — | Principal/ARB |

**Why this differs from today's earlier proposals:** the "context cards" of EKS-73 and the "pointer page" of EKS-76 are **already designed in the frozen base architecture** as BC-1 packages assembled by BC-2. Connecting them reuses accepted architecture instead of adding a mechanism.

## 15. Dependencies and sequencing

1. **S-2** (CI running again): independent and cheapest. It restores existing Tier-1 gates.
2. **S-1** (what EKS is): it unblocks S-4 (whose packages; product-independent or not) and your reusability goal.
3. **S-3** (validate EKS-77): independent, in parallel.
4. **S-4** (packages through the bootstrap): after S-1.
5. **S-5**, then **S-6** only on evidence.

## 16. Unknowns and unresolved questions

- What "EKS" should denote (S-1). The "retire EKS" ruling's original (not located).
- Whether AIP-02 still reflects the Principal's intent, given the goal stated today.
- Which PKS is meant by "PKS first" (AG-8).
- Whether the two Knowledge Packages are current, and who maintains them **(UNKNOWN; not inspected in depth)**.
- Whether CI is intentionally paused (e.g. a push policy) **(UNKNOWN)**.
- The KnowledgeOS kernel's eventual relation to AIP (ch. 10 is S0 and never opened EKS).

## 17. What is and is not established

**Established:**
- The decided base architecture is AIP Baseline v1.0 plus BC-7.
- No ratified "EKS" architecture exists.
- BC-2 does not deliver task knowledge.
- BC-1 packages are not delivered.
- Tier-1 step gates are not executable.
- CI has not run since 2026-11-16.
- AIP-02 conflicts with the stated product-independence goal.

**Not established:**
- That S-1…S-5 will make the platform effective.
- That the frozen Phase-02 design is still the right design: it was accepted in July, before four months of evidence.
- Anything about other repositories.

**Next:** the Principal's review. No roadmap is created here.
