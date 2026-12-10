# EKS business strategy and product model: Rev 2 (PROPOSED strategy record)

**Date:** 2026-12-10 · **Status:** PROPOSED, **not adopted, not recorded**. Adoption is the Principal's act. The S-1 ARB act (§8) is needed before this record governs anything.
**Supersedes:** Rev 1 (session working copy, not in the repository; kept for history). Rev 2 applies the Principal Reviewer's review of Rev 1 (2026-12-10: "accept as a strategic direction, subject to corrections") and the verified disagreements in §12.
**Prepared by:** EKS session, Lane 2.

**Placement and write authority.**
- **Written here on the Principal's explicit instruction** (2026-12-10 13:30: "yes, write it to docs/eks/business_strategy").
- **Recorded deviations:**
  - `session-bootstrap.php` still returned **UNRESOLVED** (no lane registration; Governance is the responsible actor);
  - `php scripts/doc-placement.php` gives **PENDING** for cross-product research, because `docs/eks` is not a registered documentation root (cross-product qualified gives `engineering/`) [V].
- So the placement is **PENDING: escalated to Governance**. The file may move when Governance rules on placement.
- Not committed. No other file was changed.
- The folder already holds one earlier strategy note (§7.1).

**Labels:** [V] verified in a repository · [TX] transcript · [REL] relayed ruling · [INF] inference · [TARGET] intended future state.

Engineering briefing: skipped — not a product change; a strategy record whose paths lie under no bounded context (EKS-85 item 1).

> **Core principle.** EKS knows how to engineer software. PKS tells EKS what the particular software product is. The AI agent connects the two. Humans retain decision authority.

---

## 1. Product definition: identity, current state, target (AR-01)

| Aspect | Statement |
|---|---|
| **Strategic identity** | EKS (Engineering Knowledge System) is a **product-independent, API-based Engineering Enablement Platform**. It provides reusable engineering capabilities, methods, governance and knowledge-processing mechanisms. With them, AI development agents can understand, analyse, design, validate and evolve software products using structured product knowledge |
| **Current implementation** [V] | a **locally run** Python engine inside nrna1 (`scripts/knowledgeos/governance/engineering_path/`, 46 files) with three capabilities: classifier, principle validator, briefing. Reached through a CLI and the local MCP adapter EKS-Bridge (`870cb1f`). No API, no hosting, no customers |
| **Target commercial architecture** [TARGET] | a private API platform, delivered only through the gated roadmap (EKS-130 §19.3 [REL]): Stage 1 independent repository → Stage 2 local runtime plus a second product → **Stage 3 Docker, private API, authentication, tenancy** |
| **First consumer** | PublicDigit is the **first consumer and proving ground**, not the owner or boundary of EKS |

**Consistency [V]:**
- R-101 (EKS product-independent; PKS product-owned).
- R-102 (EKS supports the development and governed improvement of PKS; no automatic change of human decisions).

This record extends them; it replaces neither.

## 2. Components and ownership

| Responsibility | Owner |
|---|---|
| Generic engineering methodology | **EKS** |
| Generic engineering principles and rule knowledge | **EKS** |
| PKS specification and validation semantics | **EKS** |
| Reusable engineering capabilities | **EKS** |
| Local execution controls (checks, gates) | **Engineering harness** |
| Local workflow configuration | **Engineering harness** |
| Product-specific domain rules and knowledge | **PKS** (per product) |
| Product-specific architecture decisions | **Product governance** (humans) |
| Investigation, PKS writing, implementation | **AI development agent** |
| Final approval | **Human authority** |
| MCP transport | **EKS-Bridge** (adapter only; never business logic) |

**State today [V]:**
- **Engine:** in nrna1; extraction NO-GO (Q-34).
- **Harness:** `personal/engineering-harness`, "a configuration checker", with contracts `contracts/v0`, `contracts/v1`; **no licence, no remote**.
- **PublicDigit PKS:** `pks/` (R-101, R-105), `docs/knowledge/…`, the packages under `docs/eks/…`.
- **Bridge:** local repository.

**AR-02: one source of truth for engineering rules.**
- A rule's knowledge lives **only in EKS**. The harness **consumes a versioned distribution** of the rules it enforces.
- It never keeps its own edited copy.
- Required:
  - a versioned distribution contract (rule id, version, content hash);
  - a compatibility declaration by the harness (which rule versions it supports);
  - **drift validation** (the harness refuses or flags a rule whose hash or version differs from the EKS release it declares).
- Canonical discovery: this extends the harness's existing versioned contracts (`contracts/v0`, `v1`, EKS-125-S4) and **Q-33 [REL]** (T5 l.2588: "EKS owns engineering knowledge and methodology; the harness enforces execution controls"). It is not a new mechanism.

## 3. Operating lifecycle with a product [TARGET]

1. **Product discovery:** the agent inspects code, documents, tests and configuration, working with the harness.
2. **PKS construction:** the agent writes structured knowledge against the EKS specification.
3. **PKS validation:** EKS checks structure, semantics, provenance and consistency.
4. **Engineering analysis:** EKS evaluates the **selected** knowledge against generic methods and returns findings, recommendations and evidence.
5. **Decision preparation:** the agent prepares proposals. **Humans decide.**
6. **Governed evolution:** product changes trigger proposed PKS updates. The product authority accepts them.

**Controls (mandatory in the specification):**
- **C-1 Unknown stays unknown.** No assumption becomes a fact to complete a document.
- **C-2 Provenance (AR-04).** Every important fact carries its source, a timestamp or commit, its status and its authority.
- **C-3 Kinds are distinguishable.** Fact, observation, assumption, hypothesis, recommendation, decision, rejected, open, superseded.
- **C-4 Conflicts are preserved (AR-06).** Contradicting sources (e.g. an old design document versus current code) stay recorded with both sides' evidence until the responsible human or governance process resolves them. EKS never picks one.

Canonical discovery [V]: the existing briefing engine already embodies C-1, C-2 and C-4 for decision packages:
- notices `ABSENT_IS_NOT_INAPPLICABLE`, `CRITICAL_IS_NOT_AUTHORITY`, `EXTRACT_IS_NOT_COMPLETE`, `CONFLICTS_ARE_NOT_RESOLVED` (`domain/briefing.py:42-49`);
- per-item provenance (file, line, commit) and authority;
- conflicts carried unresolved (K-1).

PKS Specification v1 should **generalise** this, not start from zero.

## 4. PKS Engineering: a capability group (AR-03, AR-05, AR-10)

- **The capabilities:**
  - specification;
  - bootstrap;
  - generation support;
  - validation;
  - evolution;
  - traceability;
  - readiness.
- **They are a capability group, not seven bounded contexts.** Boundaries are discovered later from real models, language, invariants and lifecycles (AR-10).
- **Readiness is task-specific and evidence-based (AR-03).** A PKS can be ready for dependency analysis and not for bounded-context assessment. No single global completeness percentage.
- **Evolution separates detection from approval (AR-05).** EKS or the agent detects a possible change and proposes an update. The product authority accepts it.
- **EKS defines the structure and the rules. The agent writes the content. EKS never manufactures product facts.**
- **Existing work to extend [V]:**
  - R-102;
  - EKS-130 Rev 2 §12 "EKS bootstraps PKS" (PROPOSED);
  - EKS-130 Rev 3 §13.2 knowledge-item model (PROPOSED);
  - BC-1 Knowledge Packages and BC-2 bootstrap (S-4 in the foundational discovery);
  - EKS-99 Q1;
  - R-38 (bootstrap standard **not** ratified);
  - `pks/developer_guide/conventions.yaml` (a narrow first instance).

## 5. Architectural boundaries

- **A.** Product knowledge stays with the product. EKS never absorbs product rules into generic knowledge (R-101, R-102).
- **B.** EKS owns the PKS contract; instances own their content.
- **C.** The AI is the development agent. **Humans hold authority** (R-102).
- **D.** The API is the capability boundary. MCP is one adapter (D2/Q-7 [REL]; EKS-130 Q-44 proposed).
- **E.** Product decisions stay product-owned. EKS analyses, validates and recommends only.
- **F (strengthened).** **Minimal, purpose-bound transfer.** The local agent selects only the knowledge a given capability needs. **EKS never requires unrestricted repository access.** Data ownership, access, retention and deletion are decided before any hosted operation (§7.1).
- **G.** Multi-product isolation (AR-07): no mixing of PKS data, decisions or knowledge between products. Tenant and product identity, access control and audit come before any second user (Stage 3 [REL]).

**Dependency direction** (corrected; see §12 D-7):

```
AI development agent
        │
        ▼
Inbound adapters ── MCP (EKS-Bridge) · REST API [TARGET] · CLI (current)
        │  translate requests into application commands; serialise typed results
        ▼
Application (use cases + application-OWNED ports)
   Bootstrap PKS · Validate PKS · Analyse architecture · Assess readiness
        │ uses                         ▲ implemented by
        ▼                              │
Domain (pure)                    Outbound adapters
   generic engineering rules,       persistence · schema/contract loading ·
   PKS semantics, policies          evidence storage · Git/filesystem · integrations
   (depends on nothing outward)

Composition root: wires adapters into the use cases.
```

- The domain and the application depend on no MCP, REST, Laravel, Python framework, filesystem, Git, subprocess or database detail.
- EKS-Bridge stays a transport adapter.

## 6. Business and distribution model (intended; conditional)

| Layer | Distribution | Open prerequisites |
|---|---|---|
| Engineering harness | open source (intended) | **harness ownership and licence** (a separate question from Q-34); the open/closed boundary |
| EKS platform | private, commercial (intended) | **Q-34** (ownership, AI-assisted contributions, licence; composer's "MIT" is the Laravel skeleton default and is not evidence [V]); **Q-37**; **D12** (blocks commercial reuse and further commercial implementation, `docs/plans/20261208-0959-…:9` [V]); Stage 3 |
| Product environment | customer-owned | the data model (§7.1) |

**The open/closed boundary is defined at the capability and knowledge level, not by directories.** Example: the harness's generic local controls are public; advanced analysis, capability execution and services are private. **The exact boundary is a Principal decision.**

## 7. Hosting and data model: an open conflict to decide

### 7.1 Two strategy texts disagree [V]

| Point | Earlier note `docs/eks/business_strategy/That changes the architecture significan.md` (2026-12-09 19:26, untracked; pasted reviewer text, unclassified) | This record (2026-12-10) |
|---|---|---|
| Where EKS runs | "a centrally hosted cloud product … customers do not install EKS" | API platform [TARGET]; current engine local |
| **Where PKS lives** | **in the EKS cloud**: "Managed PostgreSQL: … Customer-specific PKS data" | **local, customer-owned**; minimal, purpose-bound transfer (§5 A, F) |
| Hosting options | A shared · B dedicated · C hybrid (recommends C) | not decided |
| Pricing | hypotheses (€299 / €799 / from €1,500 per month), "require market validation" | not addressed |

- **These are different data architectures**, not wording variants. A hosted PKS store makes EKS a custodian of customer domain knowledge. That changes §5 A, the security model and the commercial trust proposition.
- **Decision H (Principal):**
  - **H-1** PKS local only (EKS processes selected content per request, with no retention beyond audit metadata);
  - **H-2** a hosted copy of the PKS (EKS stores the customer PKS);
  - **H-3** customer choice per tier.
- **Recommendation: H-1 for the first offering.** It matches R-101's "PKS product-owned" and principle F, and it minimises custody risk. H-2 or H-3 only with a tenancy, retention and deletion design and the customer's consent.
- **Hosting A, B or C is a separate, later Stage 3 decision.**
- **What happens to the earlier note:** it stays as historical input. It needs classification and a clear filename, but renaming it is a write and needs a GO. **It is not superseded silently.** H decides between the two.

## 8. Governance and roadmap

- **AIP-14 / S-1 [V].**
  - ADR-AIP-02 (Accepted 2026-07-08): the platform "exists solely to improve delivery of PublicDigit".
  - The Principal (2026-12-10): AIP-14 is the **original strategic baseline, not a veto**.
  - Formally in force until the ARB records **S-1** (`docs/eks/architecture/brainstorming/20261127-1700-eks-foundational-architecture-discovery.md:227`), in ADR form (ADR-AIP-02 l.9).
  - **Recommended: O-B**, an S-1 ADR recognising the evolved mission, with AIP-14 kept for PublicDigit's own delivery iterations.
- **Roadmap (EKS-130 §19.3 [REL]):**

  | Stage | Result |
  |---|---|
  | 1 | independent EKS repository; **"Python-only independence; PHP EKS capabilities product-hosted."** |
  | 2 | local runtime; validation with a second product |
  | 3 | Docker, private API, authentication, tenancy |

- **Design work** (PKS specification, API contract, capability architecture) may proceed in parallel. It does **not** unblock Stage 1, which stays gated by S-1, Q-34, Q-37, lane registration and the recording act.

## 9. Capability maturity (AR-08)

**Rule:** a capability is never marketed, documented or treated as implemented because it appears in the target architecture. Each capability carries one status:

`Proposed → Designed → Implemented → Verified → Accepted → Commercially available` (the last requires Q-34, D12 and Stage 3).

| Capability | Status (evidence) |
|---|---|
| Classifier (risk tier) | Implemented, tested (engine suite); EKS-128: no demonstrated contribution of the tier values on S-5 |
| Principle validator | Implemented, tested |
| Briefing | Implemented, tested; accepted only as a **diagnostic foundation** (EKS-118, G-3 §11); value not demonstrated; G-3 paused |
| Capability 01 (developer guide) | **Designed** (EKS-130); S1 PKS input implemented; S2/S3 not authorised |
| PKS Engineering (specification, bootstrap, validation, readiness, evolution, traceability) | **Proposed** (partly designed in EKS-130 §12–§13.2, BC-1/BC-2) |
| Architecture analysis (DDD strategic, bounded contexts, Hexagonal, dependencies, ADR preparation, change impact) | **Proposed** |
| API platform, tenancy | **Proposed** (Stage 3) |

## 10. Acceptance criteria for the design work (AR-01 … AR-10)

These are not ten ADRs. They are criteria the design artefacts must meet:
- AR-01 identity versus implementation;
- AR-02 single source plus versioned distribution plus drift validation;
- AR-03 task-specific readiness;
- AR-04 provenance fields;
- AR-05 detection versus approval;
- AR-06 conflicts preserved;
- AR-07 tenancy before any second user;
- AR-08 maturity statuses;
- AR-09 API versioning, error, request/response and compatibility semantics before implementation;
- AR-10 bounded contexts discovered from models and invariants.

**Design acceptance is evidence-based:**
- the specification;
- ownership and lifecycle rules;
- valid and invalid examples;
- a schema and semantic validation model;
- provenance and uncertainty handling;
- traceability to decisions;
- an independent review.

No artificial code tests. Strict TDD applies only when implementation is authorised (RED = a failing behavioural assertion; never an import, fixture, syntax or runner failure).

## 11. Decisions and next steps

**Track A, strategic and governance (Principal / ARB):**
1. adopt this record (Rev 2) and its placement;
2. S-1 (O-B recommended);
3. Q-34 for EKS; harness ownership and licence; D12;
4. the open/closed boundary (capability and knowledge level);
5. **Decision H** (PKS custody; H-1 recommended), then hosting A/B/C at Stage 3;
6. keep the EKS-130 extraction gates.

**Track B, design:** the **PKS Specification v1 design commission** ("Product Knowledge Contract and Lifecycle"; the Reviewer's prompt of 2026-12-10). It is **design only**, and **awaits the Principal's approval of the commission**. Recommended as the next substantial design task.

## 12. Disagreements with the Reviewer's text (after verification)

| # | Statement | Evidence | Correction |
|---|---|---|---|
| D-7 | The dependency diagram runs "Domain model → Application-owned ports → Outbound adapters" | in Hexagonal architecture the **application** owns the ports and the **domain depends on nothing outward**. Drawn as a chain, the domain appears to depend on ports and adapters | diagram corrected in §5: ports belong to the application, adapters implement them, the domain is innermost |
| D-8 | The Reviewer reviewed only the strategy file ("Report: -no") | the existing note in `docs/eks/business_strategy/` (2026-12-09) states a **hosted PKS** model [V] | §7.1 surfaces the conflict as Decision H. Neither text overrides the other silently |
| D-9 | The commercial preconditions name Q-34, the harness equivalent and Q-37 only | **D12** (harness plan l.9 [V]) blocks commercial reuse and further commercial implementation | D12 added in §6 and §9 |
| D-10 | "Write in the proper place" (the Principal's request) | placement registry: `docs/eks` is not a root; cross-product research gives **PENDING** [V]; bootstrap **UNRESOLVED** [V] | the file stays in the scratchpad. Proposed home `docs/eks/business_strategy/`. Needs Governance (registration and placement ruling) plus a GO |

Everything else in the review is agreed and incorporated:
- identity versus implementation;
- the ownership table;
- one rule source;
- lifecycle controls;
- the capability group;
- task-specific readiness;
- strengthened F;
- capability maturity;
- AR-01 … AR-10 as criteria;
- two tracks;
- PKS Specification v1 next.

## 13. What this record does not do
- It authorises no implementation, repository, extraction, API, hosting, licence, pricing or commercial activity.
- It changes no ADR, plan or decision record.
- It closes no open question (Q-34, Q-37, S-1, D12, H).

## Traceability
- The Principal's clarifications of 2026-12-10.
- The Principal Reviewer's reviews of Rev 1 and the product model (2026-12-10).
- The earlier note `docs/eks/business_strategy/That changes the architecture significan.md` (2026-12-09).
- R-101, R-102 (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md` l.87–88).
- ADR-AIP-02.
- S-1.
- EKS-130 §12, §13.2, §19.2–§19.3.
- `docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md` l.9 (D12).
- `engineering-harness/README.md`, `contracts/`.
- `scripts/knowledgeos/governance/engineering_path/domain/briefing.py:42-49`.
- Lane 2 review Parts 1–6.
