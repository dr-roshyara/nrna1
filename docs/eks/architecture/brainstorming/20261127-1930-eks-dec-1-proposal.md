# EKS DEC-1: consolidated decision proposal (Engineering Briefing direction, requirements baseline, first slices)

| Field | Value |
|---|---|
| **Status** | **PROPOSED. Nothing in this document is decided, ratified or authorised** until the Principal records approval row by row (§7) |
| **Kind** | Decision proposal (no code, no push, no implementation) |
| **Consolidates** | requirements A/B [1800] · implementation reality C/D [1830] · the Principal DDD Architect's reviews of A/B and C/D (`20261127_1624_eks_architecture_review.md`) · DeepSeek's review (as relayed in the Principal DDD Architect's analysis of it) · Claude's critique and the Engineering Briefing proposal · the Principal DDD Architect's final review |
| **Author** | Claude Code (Opus 5.5), drafting on the Principal's instruction; **not independent** |
| **Placement** | PENDING (as for this folder). If approved, the strategic parts (§1 D-5) need an ADR; this document does not amend any accepted ADR |
| **Name note** | "DEC-1" is this proposal's label. It is **not** a D-nn of the PublicDigit decision record |

**Abbreviations:** [1800] = `20261127-1800-eks-pks-knowledgeos-requirements-and-ddd-validation.md`; [1830] = `20261127-1830-eks-implementation-reality-and-refactoring-feasibility.md`.

## 0. How to use this document

1. Each row in §1 is one proposed decision. The Principal marks **approve / amend / reject** in §7.
2. Approved rows authorise only what §3 lists for them.
3. Everything in §4 stays unauthorised whatever is approved here.

## 1. Decisions proposed for approval

| ID | Proposed decision | Basis |
|---|---|---|
| **D-1** | **Requirements baseline.** SR-1…SR-9, FR-1…FR-13 and NFR-1…NFR-7 of [1800] §4–§6 become the **working** requirements baseline, with the amendments in §2 | [1800]; all reviews |
| **D-2** | **Diagnosis accepted.** "The architecture is ahead of its operational integration." Root causes RC-1…RC-6 [1830] §4 are the current diagnosis. **Phase-02 (ADR-AIP-01) remains the working baseline: amend, do not re-baseline** | [1830]; both architect reviews |
| **D-3** | **Capability trace adopted as the diagnostic instrument:** Requirement → Domain responsibility → Bounded context → Contract → Implementation → Integration → Runtime → Agent behaviour → Outcome. Gap classes: *not required · not modelled · not contracted · not implemented · not integrated · not operational · not validated · ineffective · unknown*. **Used in reviews and slices; no registry, no tooling** | DeepSeek; architect review |
| **D-4** | **Forward engineering rule (from RC-1).** Before a new capability is built, its plan answers: (1) which approved requirement; (2) which domain responsibility owns it; (3) what contract it exposes; (4) who consumes it; (5) at what point in the engineering process; (6) how we know it works; (7) what outcome it improves | architect review of C/D |
| **D-5** | **Strategic boundaries (direction).** **EKS** = the product-independent engineering capability. **PKS** = each product's own authoritative knowledge (domain, decisions, constraints, contexts, product verification). **KnowledgeOS = open**: I-003 ("EKS is a supporting tool, not the starting point of the kernel") is evidence and a constraint, not the final position. *Because ADR-AIP-02 ("exists solely to improve delivery of PublicDigit") is accepted, D-5 authorises **drafting** an AIP-02 amendment ADR for separate approval; it does not amend AIP-02 itself* | SR-1; all reviews |
| **D-6** | **SR-6 interpretation:** new EKS capability in Python by default · working PHP retained if functional, integrated and justified · migration only when a substantial change is needed, decided on evidence · duplicates investigated and consolidated | architect review; Claude critique |
| **D-7** | **Target capability: the Engineering Briefing.** EKS prepares an agent for an authorised task with the governing knowledge, constraints, process, verification and authority points. **Judged by agent behaviour and outcome, never by a command succeeding** | all reviews |
| **D-8** | **Responsibility split.** The **agent** understands the task and formulates a structured input (task description, candidate scope, known references). **EKS** deterministically validates that scope against PKS and enriches it. **No natural-language processing, semantic search, graph traversal or knowledge assembler in EKS** | Claude refinement; final review |
| **D-9** | **Input contract (conceptual).** The **task description is primary**, formulated by the agent. Optional: known bounded contexts · story or issue references · decision IDs · known paths · product identifier (required where it cannot be resolved unambiguously). **The contract must not assume the agent already knows all affected contexts or paths** | architect analysis (rejects context-only v1) |
| **D-10** | **Briefing output, minimum v1 (conceptual).** For each affected context, with how it was identified: governing decisions as **reference + status + authority + a short operative extract for the critical ones** · superseded items with their replacement where known · conflicts **reported, never resolved** · missing knowledge reported · applicable constraints · required verification (fitness tests, checks) · available evidence with provenance and date · risk tier and required process (existing classifier) · human-authority points. **Compact; references, not a knowledge dump** | final review contract table; architect analysis |
| **D-11** | **Gap handling: the briefing exposes, the process decides.** | Claude adjustment 3 |
| | · existing authoritative decision → apply it | |
| | · existing requirement not yet implemented → plan its implementation | |
| | · missing architectural knowledge → investigate and document | |
| | · unresolved architectural question → escalate | |
| | · no decision needed → proceed with justification | |
| | · conflicting decisions → **stop and escalate** | |
| | · new decision needed → obtain the authorised decision | |
| | No documentation is created merely to satisfy the briefing | |
| **D-12** | **Knowledge lifecycle inside the existing EP-02 completion review** (no new process). One question set: does the change affect domain knowledge, a constraint or a decision? Is the affected context's knowledge still accurate? Is anything now superseded? Are references and verification requirements still valid? Update where needed | Claude refinement; final review |
| **D-13** | **Enforcement levels, defined by the property they check.** **L1 guidance:** the agent obtains and applies a briefing (extends EKS-77's planning step). **L2 advisory:** proposed checks are (a) the briefing's contexts cover the changed paths; (b) the briefing belongs to this task and plan; (c) no cited decision is superseded since. **L2 is proposed, not authorised. L3 blocking is not authorised** | final review |
| **D-14** | **Measurement refinements** (in §2). The baseline is a short document with evidence, not an evaluation framework | DeepSeek; architect analysis |
| **D-15** | **Membership pilot (in principle).** Membership is the first test context, **not the template**: the contract stays product-independent. Eight criteria: (1) knowledge recall; (2) authority distinction; (3) constraint adherence; (4) conflict detection; (5) planning; (6) scope; (7) **verification, as evidence** (required, run, passed, failed, skipped and why); (8) **Principal dependence, by correction type** (missing knowledge · architectural drift · scope violation · verification failure · misunderstood requirement · required decision · ordinary refinement) | final review |
| **D-16** | **EKS-73 disposition.** It stays a **closed historical experiment**. Its findings are evidence. Its mixed result justifies **no** further investment in hand-made cards. The Engineering Briefing is a **new hypothesis**, validated independently; the card's 3/3 says nothing about it | DeepSeek; architect analysis |

## 2. Requirements and constraints (amendments to [1800])

| Item | Amendment |
|---|---|
| SR-1 (any project) | direction approved via D-5; formal effect only through the AIP-02 amendment ADR |
| SR-6 (Python) | interpreted per D-6 |
| FR-1/FR-2 | delivered by the Engineering Briefing (D-7…D-10); the input is task-led (D-9) |
| FR-11 ("PKS first") | realised through D-11 (gaps exposed before planning) and D-12 (upkeep in EP-02); **no forced documentation** |
| FR-6 (step order) | L1/L2 only (D-13); no executable gate authorised |
| MS-1 | **redefined:** governing-decision recall *of the Engineering Briefing*, measured independently. The EKS-73 card result is context only (D-16) |
| MS-2 | **defined:** for each engineering task requiring classification, was it **recorded**, **correct** and **followed** (not invocation counts) |
| MS-3 | **split:** verification *executed* (any route) vs CI *activity* |
| MS-4 | **by correction type** (D-15 list) |
| MS-5 | **split:** MS-5a duplicate implementations (LCOM4); MS-5b session-context size and the share actually delivered |
| Baseline fields | for each measure: definition · evidence source · commit or repository state · measurement date · evidence · limitations · interpretation |

## 3. Implementation slices proposed for authorisation on approval

| Slice | Authorised by | Output | Boundaries |
|---|---|---|---|
| **S0 Operational review** | D-2 | a short note covering: current branch, remote, upstream; the exact commits a push would send, and by whom; concurrent uncommitted work; what CI would trigger (any deployment or production effect); risks | **read-only; the push itself stays a separate Principal decision** |
| **S1 Baseline** | D-1, D-14, D-16 | one concise document: MS-1…MS-5 (as amended in §2) with the baseline fields; the EKS-73 disposition; explicit gaps instead of invented numbers | documents only |
| **S2 PKS structure check + Knowledge Package contract v1** | D-5, D-7…D-12, D-15 | (a) the inventory of existing PKS structures (decision record, packages, `pks/`, per-context docs, guides): what each can and cannot provide to D-10; (b) **contract v1** per the minimum table below, with explicit v2 deferrals and open questions; (c) the proposed minimal format, **reusing existing structures**; a new file only if the inventory shows none can serve | documents only; no resolver, no schema infrastructure |

**Contract v1 minimum** (for S2; from the architect's analysis):
- package identity and product/context scope;
- authoritative references;
- authority and status;
- supersession (replacement where known);
- conflicts reported, not resolved;
- explicit scope;
- freshness: the source's evidence and date where available, **no artificial dates**;
- missing knowledge reported;
- consumer expectations;
- verification references;
- maintenance responsibility (via D-12).

**v2, deferred:** cross-context packages · an automatic freshness engine · conflict-resolution logic. **Not justified:** a new schema language or framework.

**Held** (each needs a later approval after S2 review):
- **S3:** Engineering Briefing implementation (Python, test-first, story + developer guide + administrator notes);
- **S4:** evidence integration, including LCOM4 (one implementation, delivered within the briefing);
- **L2 advisory checks;**
- **S5:** context simplification.

**Each approved slice becomes one EKS story before work starts, with one commit and a developer guide where code changes.**

## 4. Explicitly unauthorised, whatever is approved above

- Any code, CLI, resolver, schema infrastructure, hook, CI change or framework.
- The `brief` command and any interface design.
- A `contexts.yaml` or other new file format (until S2 justifies one).
- Semantic search, NLP or a knowledge assembler.
- L2 checks; L3 blocking.
- LCOM4 changes or migration.
- Archiving MEMORY/CONTEXT.
- Retiring the capability layer, `commit_rule` or any component.
- Any change to ADR-AIP-01/02/03 or Phase-02 (only drafting an amendment ADR under D-5).
- KnowledgeOS repositioning.
- Reopening EKS-73…77.
- Pushing.
- Production access or changes.
- PublicDigit product work.

## 5. Open questions (not decided by DEC-1)

1. The exact text of the AIP-02 amendment (product binding; the per-product knowledge lifecycle).
2. Who maintains PKS in practice beyond D-12 (RC-2): is the EP-02 question enough?
3. Where learning from outcomes lives (FR-12; provisionally BC-4).
4. KnowledgeOS's future position.
5. Whether the two components without callers (`commit_rule`, the capability layer) have a purpose.
6. Whether CI was paused deliberately.

## 6. What happens after approval

S0 → S1 → S2, each a story, each committed, then **stop for review**.

The S2 review decides whether S3 (the first code) is authorised. At that point the briefing is built **test-first in Python** and validated on the PBDIGIT-415 replay and two real tasks, per D-15.

## 7. Approval record (to be completed by the Principal only)

| ID | Approve | Amend (text) | Reject | Principal note |
|---|---|---|---|---|
| D-1 | | | | |
| D-2 | | | | |
| D-3 | | | | |
| D-4 | | | | |
| D-5 | | | | |
| D-6 | | | | |
| D-7 | | | | |
| D-8 | | | | |
| D-9 | | | | |
| D-10 | | | | |
| D-11 | | | | |
| D-12 | | | | |
| D-13 | | | | |
| D-14 | | | | |
| D-15 | | | | |
| D-16 | | | | |
| S0 | | | | |
| S1 | | | | |
| S2 | | | | |

*Until this table carries the Principal's marks, every statement above is a proposal.*
