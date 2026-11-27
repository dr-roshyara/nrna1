# EKS DEC-1: architectural consolidation and controlled delivery decision (proposal, revision 3)

| Field | Value |
|---|---|
| **Status** | **APPROVED WITH AMENDMENTS A–E by the Principal, 2026-11-27**, by accepting the Principal DDD Architect's recommendation ("adopt DEC-1 with the amendments above, authorise S0 only"). The Principal's words: *"I accept the recommendations written in the document"*, then *"continue"*. **Authorised now: S0 only.** S1 and S2 need separate authorisation after review (§14, §16) |
| **Revision** | **3** (2026-11-27): incorporates DeepSeek's review of revision 2 (three amendments, two conditions; see §19). Revision 2: restructured per the DEC-1 commission. Revision 1 = commit `6c358259e`. **Revisions 2–3 are not committed**; commit on ratification |
| **Prepared by** | Claude Code (Opus 5.5): analyst, not decision-maker; **not independent** of the EKS work |
| **Placement** | PENDING (as for this folder). "DEC-1" is this proposal's label, not a D-nn of the PublicDigit decision record |

## 1. Executive summary

- **Diagnosis** (evidence in §4): **the architecture is ahead of its operational integration.**
  - The accepted platform model (ADR-AIP-01 / Phase-02) is coherent.
  - Its knowledge-delivery, verification and evidence paths are not operating end to end.
  - Mechanisms were built beside it rather than from its contracts.
- **Proposed direction:**
  - keep Phase-02 as the working baseline (amend, not re-baseline);
  - EKS = a product-independent engineering capability;
  - PKS = each product's authoritative knowledge;
  - KnowledgeOS stays open;
  - the target capability is the **Engineering Briefing**: the agent formulates the task, and EKS validates and enriches it deterministically against PKS;
  - knowledge upkeep goes into the existing EP-02 report;
  - enforcement stays at guidance (L1) only.
- **Proposed authorisation:** three small, document-only slices: S0 branch review, S1 baseline, S2 PKS structure review plus contract v1. **No code. No push.**

## 2. Decision status

- This is a **proposal**. Nothing in it is ratified.
- It grants **no implementation authorisation**. Existing authority (e.g. EKS-77 instruction text already in force) is unchanged.
- Recommendations are labelled as such; evidence carries a label: [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT].

## 3. Evidence and source register

| Source | Status | Use here |
|---|---|---|
| `engineering/architecture/adr/ADR-AIP-01-…` + `engineering/architecture/baseline/Phase-02-Domain-Model.md` | **Accepted / frozen** [VERIFIED] | the architectural baseline |
| `…/ADR-AIP-02-Product-Primacy.md` ("exists solely to improve delivery of PublicDigit") | **Accepted** [VERIFIED] | conflicts with SR-1 |
| `…/ADR-AIP-03-…` (BC-7) | **Accepted** [VERIFIED] | — |
| `engineering/architecture/baseline/Phase-01-Discovery.md` §10 (success criteria SC-1…7) | **Frozen** [VERIFIED] | measures |
| `docs/knowledgeos/IMPLEMENTATION-TRACK-DECISION-RECORD.md` I-003 (4), I-013 D1–D3 | decided / **confirmed direction, not adopted** [VERIFIED] | KnowledgeOS position |
| `ADR-AIP-LOG-Platform-Rulings.md` R-37, R-38, R-101 | in force; R-101 accepted [SOURCE-DECLARED] | freezes; EKS/PKS input boundary |
| `docs/implementation/Implementation_Process_v1.1_Draft.md` EP-01/02/03 | **DRAFT** (v1.0 frozen remains authoritative) [VERIFIED] | lifecycle placement |
| [1800] `…/20261127-1800-eks-pks-knowledgeos-requirements-and-ddd-validation.md` | investigation (A/B) | SR/FR/NFR/MS |
| [1830] `…/20261127-1830-eks-implementation-reality-and-refactoring-feasibility.md` | investigation (C/D) | RC-1…6, trace, inventory |
| [1730], [1700] foundational discoveries; EKS-76 operational-gap investigation | investigations | context map; execution evidence |
| EKS-73 run 1 and variance reports | closed experiment | MS-1 history |
| EKS-75 (`58c5502cd`), EKS-77 (`4872c441d`) | DONE | classifier correctness; L1 instruction |
| `20261127_1624_eks_architecture_review.md`, the Principal DDD Architect's reviews (analysis of DeepSeek; final review) | review material, **not decisions** | refinements adopted below |

**Repository facts re-verified for this revision** [VERIFIED]:
- the hooks are Husky: `pre-commit` always exits 0; `post-commit` runs the observers; `pre-push` runs `scripts/verify.sh`;
- the last push was 2026-11-16, with 318 local commits since;
- 2 Knowledge Package manifests, last changed 2026-06-27; no reader;
- 3 LCOM4 implementations;
- `commit_rule` and the PHP capability layer have no runtime caller;
- 54 architecture tests;
- 8 CI workflows;
- MEMORY + CONTEXT + CONTEXT-publicdigit ≈ 930 KB;
- `docs/publicdigit/` has 20 per-area folders;
- EP-02 has 5 report items.

## 4. Consolidated diagnosis

The **documented** RC-1…RC-6 ([1830] §4) are kept with their identifiers. The commission's themes map onto them as follows:

| Commission theme | Documented root cause(s) | Evidence | Label |
|---|---|---|---|
| Mechanisms without a dependable end-to-end capability | **RC-1** mechanisms built from capability ideas, not from the owning context's contract | LCOM4 ×3; two components without callers; classifier unwired before EKS-77 | VERIFIED |
| Product knowledge not operationalised | **RC-2** no practical owner of knowledge delivery | packages unchanged since 2026-06-27; no resolver; bootstrap dump | VERIFIED |
| Verification and workflow reliability | **RC-3** gates depend on an operational act that stopped (push) | CI and `pre-push` idle for 318 commits | VERIFIED |
| Context and knowledge lifecycle | **RC-4** session memory grows append-only | ≈930 KB; about 2 KB delivered at session start | VERIFIED |
| Task-time discovery and delivery | **RC-5** the design assumes the task is known at session start; it arrives later | tasks arrive mid-session; BC-2's task feed has no source | VERIFIED / INFERRED |
| Evidence, learning, feedback | **RC-6** measures (Phase-01 SC) exist but were never tracked; activity replaced outcome | SC-2, SC-5 violated; 1 outcome recorded | VERIFIED |

**What the diagnosis does *not* establish:**
- that Phase-02 is still the right design in every detail;
- that the Engineering Briefing will improve outcomes;
- the purpose of the two uncalled components [UNKNOWN].

## 5. Requirements baseline

The working baseline proposed is [1800] §4–§6 with **identifiers preserved**:

| Group | Proposal | Amendments / conflicts / limits |
|---|---|---|
| SR-1 (EKS usable for any project) | accept as direction | **[CONFLICT] ADR-AIP-02**: effective only via an amendment ADR (§6) |
| SR-2 (PKS first, then development) | accept | realised via gap exposure (§7.4) and EP-02 upkeep (§9); no forced documentation |
| SR-3 (EKS and PKS instruct the agent) | accept | = FR-1…FR-4 through the Engineering Briefing |
| SR-4 (measurements usable, e.g. LCOM4) | accept | = FR-10; delivery held until after S2 |
| SR-5 (mandatory path) | accept as **levels** | L1 only now (§10) |
| SR-6 (Python) | accept **with interpretation** | §11 |
| SR-7…SR-9 (TDD; guides and administrator notes; stories and commits) | accept | process requirements |
| FR-1…FR-13 | accept as working requirements | FR-6 (step order): L1/L2 only, no executable gate authorised. FR-11/FR-12: not modelled in Phase-02 ([1800] §9) |
| NFR-1…NFR-7 | accept | NFR-2 (single implementation) and NFR-3 (≤3 documents) currently **violated** [VERIFIED] |
| MS-1…MS-5 | accept **as amended in §12** | — |

**Open:** whether FR-12 (learning) needs anything beyond BC-4 evidence. Provisionally it stays in BC-4; no new context.

## 6. Strategic architecture (proposal)

| | Historical decision / evidence | Verified reality | Proposed position |
|---|---|---|---|
| **EKS** | AIP-02 binds the platform to PublicDigit; R-101: "EKS remains product-independent"; I-013 D1 (confirmed direction): "EKS is one capability of KnowledgeOS" | the engineering-path engine is product-independent (guard tests); other EKS code is PublicDigit-bound; six or more meanings of "EKS" in sources | **a product-independent engineering capability** (process, classification, briefing, verification guidance, evidence, authority boundaries). **No new bounded contexts per responsibility**; it realises Phase-02's platform contexts |
| **PKS** | PKS-ADR-001 PROPOSED; R-101 product inputs; three referents | decision record (446 KB, 427 rows); 2 packages; `pks/engineering-path/`; 20 `docs/publicdigit/` area folders; no context → decisions index | **each product's authoritative knowledge.** EKS reads it and **never becomes its authority** |
| **KnowledgeOS** | I-003 (4): EKS is "a supporting tool, not the starting point of the kernel"; kernel stage 1 not authorised | research theory (S0); a code namespace hosting the EKS engine | **open.** No merge, no retirement, no new context, no final separation in DEC-1 |

**Consequence:** if DEC-1 is approved, an **AIP-02 amendment ADR is drafted** (product independence; per-product knowledge) for separate approval. DEC-1 itself amends no accepted ADR.

**Amendment A (approved):** EKS is designed as a product-independent engineering capability. This decision does **not** authorise:
- onboarding another product;
- a cross-product rollout;
- changes to the operational architecture beyond the separately authorised slices.

PublicDigit remains the first validation environment.

## 7. Engineering Briefing capability

### 7.1 Objective

Prepare an AI agent for an authorised task with reliable, relevant, authoritative product knowledge, applicable constraints, required process, verification expectations and authority boundaries.

**Judged by agent behaviour and outcome, never by a command succeeding.**

### 7.2 Responsibility boundary

| Engineering agent | EKS Engineering Briefing (deterministic) |
|---|---|
| understands the task; writes the task description; names candidate scope and contexts; supplies known stories, decision IDs, paths | validates the supplied scope against PKS; retrieves authoritative knowledge; shows authority and status; flags superseded items, conflicts and missing knowledge; lists constraints, verification requirements and evidence; states its own limitations |

**Not in EKS:** NLP, semantic search, embeddings, graph traversal, a knowledge assembler. **Not assumed:** that the tool infers every relevant context on its own.

### 7.3 Input contract (conceptual)

| Input | Status |
|---|---|
| Task description (from the agent) | **primary** |
| Product identifier | required where not otherwise unambiguous |
| Candidate bounded contexts | optional |
| Story / issue references | optional |
| Decision references | optional |
| Known paths | optional |

The contract **must not require** the agent to know all contexts or paths before planning.

**Ambiguity policy, v1: fail closed** (revision 3, from DeepSeek Amendment 1, refined to stay within §7.2):
- **The task description is recorded and returned, not interpreted.** In v1 the tool identifies contexts **only** from supplied contexts, from paths (via the product's path → context mapping) and from references (decision or story → context).
- **None of these resolves a context:** the briefing **refuses** and returns the product's catalogue of contexts (name plus one-line scope). The agent must choose and re-request. The refusal is itself recorded as a gap (§7.5).
- **Supplied contexts and paths disagree** (a path outside the named contexts): this is **unresolved scope**, so the briefing fails closed. It returns the named contexts **and** the contexts the stray paths belong to, as candidates. It never silently widens or narrows the scope.
- **In every fail-closed case** (revision 3.1, from the DEC-1 revision 3 commission):
  - **no authoritative briefing is issued** until the scope is resolved;
  - the response is **informative, not a bare error**: it states the ambiguity and the deterministically identifiable candidates;
  - **the agent or the Principal** resolves the scope.
  - The tool never selects a context by probabilistic inference.
- **Consequence for v1** (revision 3.2, residual concern 3.1):
  - **The effective primary input for *resolution* is the supplied contexts, paths or references.** The task description is recorded and returned; it does not drive resolution.
  - A request carrying only a task description therefore fails closed, by design, and returns the catalogue.
  - **Contract v1 (S2) names the effective primary input**, and the L1 instruction (S3) requires the agent to derive and supply candidate contexts, paths or references from its task.
  - Resolution from the task description alone is a **v2 capability**.
- **v2 candidate:** a best-guess with stated basis. It is only admissible if it stays deterministic (e.g. a product-declared keyword → context mapping); never NLP.

### 7.4 Minimum briefing v1 (conceptual)

1. the task and scope as supplied;
2. the contexts covered, and the basis of identification (supplied, derived from paths, or derived from references);
3. risk tier and required process (the existing classifier and EP-01 rules);
4. governing knowledge: **reference + status + authority**, plus **a short operative extract for critical governing decisions**;
5. constraints;
6. superseded items, with their replacement where known;
7. conflicts (**reported, not resolved**);
8. missing knowledge;
9. verification requirements;
10. relevant evidence, with provenance and date;
11. human-authority points;
12. the briefing's limitations.

It is compact and does **not** replace the source records.

**Recommendation: references plus short operative extracts for critical decisions**, not references alone.
- **Evidence for this:** in EKS-73 the governing decision surfaced 3/3 when its content was in front of the agent, and the D-331 misreading occurred despite a reference.
- **Evidence that would overturn it:** if, in the S3 validation, references alone achieve the same recall and correct interpretation, drop the extracts (less to maintain).

**Definition of "critical" (revision 3, from DeepSeek Amendment 2, made decidable without run-time judgement):**
- A decision is **critical for a context** when **both** hold:
  - (i) the product's knowledge (PKS) **marks it as a binding constraint for that context**, being one of: freeze · invariant · prohibition · ownership or authority rule;
  - (ii) its **operative clause is at most about three sentences**, so it can be quoted without distortion.
- **Extract** = the operative clause **verbatim**, plus a pointer to the full decision.
- **Why declared in PKS, not judged by the tool:** a deterministic tool cannot judge "likely to face". The marking is product knowledge, maintained through EP-02 item (6) (§9).
- **It is a package-building rule, scoped to the task through the package's context: no registry, no criticality framework.** The marking lives in the context's package and is applied when the package is built.
- **Task-scoped formulation** (revision 3.1, the commission's wording, made operational). A governing decision qualifies for an operative extract when:
  1. it constrains a choice, behaviour or implementation decision **likely to be encountered within the identified task scope**;
  2. its operative clause can be reproduced briefly and accurately, without distortion or loss of essential meaning.
- **How (1) is decided without run-time judgement:**
  - the *identified task scope* is the set of contexts resolved for the task (§7.3);
  - *likely to be encountered* is what the product's package for each such context declares as its binding constraints, the marking above.
- So the commission's rule and the PKS-declared marking are **one rule**, stated from the task's side and from the package's side.
- **The extract is never authoritative:** it is the operative clause reproduced faithfully, plus a reference to the full decision. The full decision is never duplicated.
- **Amendment E (approved):** references plus extracts are the **initial hypothesis**, not a permanent output requirement. The pilot measures correct recall and interpretation. If references alone do as well, the output is simplified.
- A binding decision whose clause is too long is shown as reference only, flagged "read in full".
- **Falsifier:** if, in S3, misreadings or misses occur on decisions *not* marked critical, the marking rule is wrong and must be revised.
- **The falsifier has two failure modes; S3 must tell them apart** (revision 3.2, residual concern 3.2):
  - **rule failure:** the decision *was* marked critical and extracted, and the miss or misreading still happened, so the extract rule is wrong;
  - **maintenance failure:** the decision *should* have been marked but was not, because the package was not kept up to date, so PKS upkeep (EP-02 item (6), §9; §18 question 2) is the problem, not the rule.
  - Only a rule failure revises the rule.

### 7.5 Gap handling: the briefing exposes; the process and the Principal decide

| Gap type | Typical response |
|---|---|
| 1 existing authoritative decision | apply it |
| 2 existing requirement not yet implemented | plan its implementation |
| 3 missing architectural knowledge | investigate / document |
| 4 unresolved architectural question | escalate |
| 5 conflict between records | **stop and escalate** |
| 6 new architectural decision required | obtain the authorised decision |
| 7 gap not material to this task | proceed, with justification in the plan |

Possible outcomes: investigation · documentation · decision · escalation · waiver · no action. **No documentation is created merely because a reference is absent.**

## 8. PKS contract v1 (minimum; to be completed in S2)

| Element | v1 proposal |
|---|---|
| Identity | a named product plus context scope |
| Product/context scope | explicit; one context per package in v1 |
| Authority | references to authoritative records (decision record, ADRs, ratified designs) |
| Status | the source's own status (accepted / proposed / superseded / unknown, or the existing equivalent) |
| Supersession | replacement identified where known |
| Conflict | reported with both references; never resolved |
| Missing knowledge | reported explicitly |
| Verification | references to relevant fitness tests and checks |
| Provenance | where each item comes from (source record, its location and its date or commit where available); no artificial dates (revision 3.1) |
| Ownership | the product owns content; maintenance via EP-02 (§9) |
| Lifecycle | the existing engineering process (§9), no new workflow |
| Consumer | agent and human: read the briefing, consult sources for critical items, record gaps in the plan |

- **Format:** none chosen. S2 first inventories the existing structures (decision record, packages, `pks/`, `docs/publicdigit/` areas, guides). A new file is proposed **only** if none can serve.
- **Hypothesis to test** (revision 3, from DeepSeek Amendment 3, softened per the Principal DDD Architect): the existing structures **may not** satisfy the contract unmodified. **S2 does not prejudge this.** The criterion is whether an existing structure can satisfy the agreed contract, not whether it looks like a package. Reuse remains the default, but must be shown fit for purpose. Observations behind the hypothesis:
  - the decision record is a **log** (446 KB, 427 rows), not a package;
  - the two manifests are **unvalidated** (unchanged since 2026-06-27, no reader);
  - `pks/engineering-path/` and the `docs/publicdigit/` areas are **not** package-shaped.

  S2 tests this expectation explicitly. If confirmed, S2 proposes a **small structure that references existing records (never copies them)**.
  - **Burden of proof stays with the new structure** (rulings R-37/R-38). The inventory is what discharges it, cheaply.
  - Any new file stays under `pks/` (R-101); no new top-level folder.
- **v2, deferred:** cross-context packages · an automatic freshness engine · conflict-resolution logic.
- **Not justified:** a new schema language, registry or framework.
- **Membership is the pilot, not the template.**

## 9. Knowledge lifecycle (EP-02)

**Minimal integration proposed:** add item **(6) knowledge impact** to the EP-02 completion report: *"Which bounded context's authoritative knowledge did this change affect; is it updated where necessary; is anything now superseded?"*
- It covers domain knowledge, decisions, constraints, superseded items, references and verification requirements.
- **Caveats:**
  - EP-02 lives in the **DRAFT** `Implementation_Process_v1.1_Draft.md`, so the addition follows that draft's own governance;
  - a resolving ID or an updated reference does **not** prove the knowledge is accurate; the question asks for judgement, not a link check.
- No new process, service, registry or workflow.
- **Amendment B (approved):** the knowledge-impact question is accepted as a **proposed** addition to EP-02. Its incorporation into the authoritative engineering process is subject to the governance of the process document. **The frozen v1.0 process remains authoritative** until that change is formally accepted.

## 10. Guidance, advisory and enforcement

| Level | Property checked | Status proposed |
|---|---|---|
| **L1 guidance** | the agent obtains and applies a briefing at planning (extends EKS-77's planning step) | the instruction text is part of S3 (held) |
| **L2 advisory** | (a) briefing scope covers the changed paths; (b) the briefing belongs to this task and plan; (c) it is not copied or stale; (d) no cited decision was superseded since; deterministic and proportionate | **candidate properties only; not authorised** |
| **L3 blocking** | — | **not authorised** |

## 11. SR-6 interpretation (proposal)

| Situation | Interpretation |
|---|---|
| New EKS development | Python by default |
| Existing functional PHP | retain if integrated and justified |
| Existing PHP needing substantial change | evaluate migration on requirements and evidence |
| Duplicate implementations | investigate and consolidate |
| Migration generally | driven by requirements, architecture and evidence, not language preference alone |

No migration is authorised (LCOM4 included).

## 12. Baseline and validation

**S1 baseline, one short document.** Each measure carries: definition · evidence source · commit or repository state · date · evidence · limitations · reproducibility · interpretation.

| MS | Definition (amended) | Known evidence | Limitation |
|---|---|---|---|
| MS-1 | governing-decision recall **of the Engineering Briefing**, measured independently | **history only:** EKS-73 case 1, D-160 cited 0/3 without delivery, 3/3 with a **hand-made card** | the card result says nothing about an automated briefing |
| MS-2 | per task requiring classification: was it recorded, correct and followed? | 0 product classifications before EKS-77 (EKS-76) | invocation counts are not success |
| MS-3 | verification executed (any route) vs CI activity, kept separate | 0 CI runs over 318 commits; local test runs in pilots | CI activity is not quality |
| MS-4 | Principal corrections **by type** (missing knowledge · drift · scope · verification · misunderstood requirement · required decision · refinement) | session logs; classification feasible only partly | type assignment needs judgement [UNKNOWN reliability] |
| MS-5a | duplicate capability implementations (LCOM4) | 3 | — |
| MS-5b | session-context size and the share actually delivered | ≈930 KB; about 2 KB delivered | delivered ≠ used |

**Membership pilot, with eight criteria:**
1. recall;
2. authority distinction;
3. constraint adherence;
4. conflict detection;
5. planning;
6. scope;
7. **verification as evidence** (required / run / passed / failed / skipped and why);
8. **Principal dependence by correction type**.

**Progression:**
1. a controlled known task (the PBDIGIT-415 replay, briefing instead of a card);
2. a real Membership task;
3. a second real task (not Membership-specific);
4. evaluation against S1.

No success is claimed in advance. Retrospective replay alone is not sufficient.

**EKS-73:**
- closed historical experiment; findings are evidence only;
- its mixed result justifies **no** further investment in hand-made cards;
- the briefing is a new hypothesis, validated independently.

## 13. Capability trace and diagnostic method

**Adopt as the diagnostic instrument** (recommended; it was used in [1830] and located every break precisely):

Requirement → Domain responsibility → Bounded context → Contract → Implementation → Integration → Runtime → Agent behaviour → Evidence → Outcome

Gap classes: not required · not modelled · not contracted · not implemented · not integrated · not operational · not validated · ineffective · unknown.

- **Use:** in reviews and in every slice's plan.
- **No registry, tracker or tooling.**
- **Forward rule (from RC-1):** a new capability's plan answers seven questions before building:
  1. requirement;
  2. owning responsibility;
  3. contract;
  4. consumer;
  5. point in the process;
  6. how we know it works;
  7. which outcome it improves.
- **Standing check on every slice** (revision 3.2, observation 4.2; **extends P-9, accepted by the Principal**): each slice's plan states whether it **reduces the gap between the architecture and its operational integration**. If it adds architecture instead, the plan says why that is necessary and which integration it enables. This turns the diagnosis of §4 into a forward rule, as RC-1 became the seven questions.
- **Recommended decision form** (revision 3.2, observation 4.1). This document's structure is the **recommended practice for future EKS decisions**:
  - evidence register with labels;
  - a diagnosis that states what it does *not* establish;
  - requirements with conflicts flagged;
  - historical / verified / proposed positions;
  - responsibility split;
  - contract with v1/v2;
  - unauthorised list;
  - decision table with alternatives and risks;
  - resolution text;
  - change record.

  **It is a practice, not a new standard**: ruling R-38 and the methodology freeze allow promotion only through ES-006.1 on repeated evidence.

## 14. Proposed implementation sequence (small slices; proposal only)

| Slice | Output | Boundary |
|---|---|---|
| **S0** operational branch review | a note: branch, remote, upstream; the commits a push would send, and by whom; concurrent uncommitted work; what CI would trigger (any deployment or production effect); risks. **Plus a recommendation to the Principal**, one of: push · don't push · push a subset · push after a local verification run, with reasons (revision 3, Condition 1) | **read-only; the push is a separate Principal decision** |
| **S1** baseline | §12 table, filled with evidence and limitations | documents only |
| **S2** PKS structure review + contract v1 | the inventory of existing structures against §8; contract v1 with v2 deferrals; a format **reusing** what exists | documents only |
| S3 Engineering Briefing | Python, test-first; story, developer guide, administrator notes; L1 instruction; validation per §12 | **held** until S2 is accepted and separately authorised |
| later | evidence/LCOM4 integration; context simplification; L2; broader validation | each separately controlled |

On approval, each of S0–S2 becomes one EKS story, delivered and committed one at a time, then **stop for review**.

**Amendment C (approved): S0 is strictly read-only.**
- **No:** push, pull or merge, fetch (if it changes remote-tracking state), rebase, reset, amend, cherry-pick, branch switch, configuration change, deliberate CI trigger, deployment, or resolving the backlog by committing or rewriting history.
- **Its output distinguishes:**
  - local unpushed commits;
  - remote commits not yet integrated;
  - uncommitted and untracked files;
  - concurrent or unfinished work;
  - what a push would trigger;
  - CI and deployment implications;
  - risks;
  - whether the branch is safe to keep working on.
- **The backlog is not assumed safe to push.**

**Amendment D (approved): sequential authorisation.**
- **S0 is authorised now.**
- **S1** starts only after S0 is reviewed and the evidence path is confirmed safe.
- **S2** starts only after S1 is reviewed.

**S2 acceptance** (revision 3, Condition 2). S2 is accepted only when:
1. contract v1 covers **all twelve §8 elements** (including provenance, revision 3.1) with v1/v2 splits;
2. the format decision is made, with reuse tested first (§8 expectation);
3. the ambiguity policy (§7.3) and the "critical" rule (§7.4) are confirmed or revised, with reasons;
4. a **Membership pilot package** is drafted against the contract and reviewed. It is a **draft validation instance prepared by the EKS investigation, not the product's authoritative PKS package**. The product's authoritative package remains a separate product artefact, owned by the product; the pilot draft is retired or handed over to the product once the contract is validated (revision 3.2, residual concern 3.3, which keeps the §6 EKS/PKS boundary) (documents only; nothing reads it yet).

**S3 is not proposed until all four are met.**

The S2 report **evaluates each criterion explicitly**. If any criterion is incomplete or unresolved, S2 is reported as **incomplete**, not accepted (revision 3.1).

**S3 gate.** S3 is not proposed until **all** of these hold:
- S2 is completed;
- the Principal has reviewed the S2 results;
- the Principal has accepted S2 against the criteria above;
- a separate decision authorises S3.

No S3 stories, plans or artefacts exist before then.

**S2 reuse rule** (revision 3.1):
- S2 assesses each existing structure against every §8 element.
- Where a structure satisfies the contract, reuse it.
- Where it does not:
  - explain the deficiency with evidence;
  - propose the smallest suitable structure, referencing authoritative records rather than copying them;
  - say why the existing structures cannot serve.

## 15. Explicitly unauthorised work

Whatever is approved here, the following stay unauthorised:

- Engineering Briefing implementation; any resolver or new CLI command.
- New infrastructure, framework or schema language; a new PKS registry or manifest (including `contexts.yaml`) without separate approval.
- LCOM4 migration or refactoring.
- Context archiving or simplification.
- Component retirement.
- L2 implementation; L3 enforcement.
- Production changes, deployment, push.
- Broad unrelated refactoring.
- A Learning bounded context.
- A final KnowledgeOS disposition.
- Re-baselining Phase-02; amending ADR-AIP-01/02/03 (only *drafting* the AIP-02 amendment after approval).
- Reopening closed investigations or decisions (EKS-73…77) without justification and authority.

## 16. Principal decisions required

| ID | Question | Recommendation | Alternatives | Consequences | Evidence | Risks | Status |
|---|---|---|---|---|---|---|---|
| **P-1** | Adopt [1800] SR/FR/NFR (identifiers kept) and MS as amended (§12) as the working baseline? | **approve** | amend rows; reject (then no measurable target) | every slice traces to a requirement | §5 | unapproved rows stay contested | **approved** |
| **P-2** | Accept the diagnosis (RC-1…6) and keep Phase-02 as baseline (amend, not re-baseline)? | **approve** | re-baseline (high cost, no evidence of wrong boundaries) | integration work, not redesign | §4; [1830] | Phase-02 details may still need amendment | **approved** |
| **P-3** | Strategic direction: EKS product-independent, PKS product-authoritative, KnowledgeOS open; draft an AIP-02 amendment ADR? | **approve** | keep AIP-02 and drop SR-1 | SR-1 becomes attainable after the ADR | §6 | scope creep to other products too early | **approved + Amendment A** |
| **P-4** | Engineering Briefing as the target capability, with the §7 responsibility split, input contract (incl. the **fail-closed ambiguity policy**), v1 output (incl. the **PKS-declared "critical" rule**) and gap handling? | **approve as concept** | context-only input (rejected: assumes the answer); references only (test in S3) | one observable capability | §7; EKS-73 | the capability may not improve behaviour (S3 tests it) | **approved + Amendment E** |
| **P-5** | PKS contract v1 minimum (§8); format decided in S2 by reuse first? | **approve** | approve a format now (premature) | no new registry before the inventory | §8 | none significant | **approved** |
| **P-6** | Lifecycle: add EP-02 item (6) "knowledge impact" via the v1.1 draft's governance? | **approve** | a separate lifecycle process (rejected) | upkeep in the existing workflow | §9 | becomes a box-tick unless reviewed | **approved + Amendment B** |
| **P-7** | Enforcement: L1 only; L2 candidate properties; L3 not authorised? | **approve** | L2 now (premature) | no new gates yet | §10 | compliance relies on instruction | **approved** |
| **P-8** | SR-6 interpretation (§11)? | **approve** | Python migration now (cost without evidence) | PHP collector stays for now | §11 | two languages persist | **approved** |
| **P-9** | Capability trace and the forward seven-question rule as the diagnostic method? | **approve** | none | consistent diagnosis | §13 | used formally, not substantively | **approved** |
| **P-10** | Membership pilot and the eight criteria; validation progression; EKS-73 disposition? | **approve** | another pilot context | Membership first, not template | §12 | Membership bias in the contract | **approved** |
| **P-11** | Authorise S0 (with a push recommendation), S1, S2 (with the §14 acceptance definition) as document-only stories? | **approve** | S0 only; none | the first controlled delivery | §14 | the S0 review may surface CI failures (useful) | **approved sequentially: S0 only now** (Amendments C, D) |

## 17. Proposed DEC-1 resolution text (for approve / amend / reject)

> **DEC-1.**
>
> The Principal adopts, as the working basis for EKS:
> - (1) the requirements of [1800] with identifiers preserved and the measurement amendments of §12;
> - (2) the diagnosis "architecture ahead of operational integration" (RC-1…RC-6), keeping Phase-02 (ADR-AIP-01) as the working baseline;
> - (3) the direction that EKS is a product-independent engineering capability and PKS each product's authoritative knowledge. KnowledgeOS's position remains open. An AIP-02 amendment ADR is to be drafted for separate approval;
> - (4) the Engineering Briefing as the target capability, with the responsibility split, input contract (fail-closed on ambiguity in v1), v1 output (operative extracts for decisions that PKS marks as binding constraints) and gap handling of §7;
> - (5) the PKS contract v1 minimum of §8, with the format decided in S2 by reuse first;
> - (6) knowledge upkeep as EP-02 item (6);
> - (7) enforcement at L1 only, with L2 as candidate properties and L3 not authorised;
> - (8) the SR-6 interpretation of §11;
> - (9) the capability trace as the diagnostic method;
> - (10) the Membership pilot and its eight criteria.
>
> The Principal authorises **S0 only** (strictly read-only, ending in a push recommendation). S1 and S2 follow **sequentially**, each authorised after review of the previous slice (Amendments C, D). S3 is not proposed until S2 meets the acceptance definition of §14.
>
> *Adopted with Amendments A (no product rollout), B (EP-02 v1.0 remains authoritative), C (S0 read-only), D (sequential authorisation) and E (extracts are a hypothesis).*
>
> Nothing else is authorised (§15).

## 18. Open questions (genuinely unresolved)

1. The AIP-02 amendment's exact scope (which products, when).
2. Whether the EP-02 question suffices as practical ownership of PKS upkeep (RC-2), or whether a named maintainer is needed.
3. The purpose of `commit_rule` and of the PHP capability layer [UNKNOWN].
4. Whether the CI pause since 2026-11-16 was deliberate [UNKNOWN].
5. KnowledgeOS's future position.
6. **To resolve before S2 begins** (revision 3.2): question 2, whether EP-02 item (6) suffices as practical ownership of PKS upkeep or a named maintainer is needed. The "critical" rule's reliability depends on it (§7.4, maintenance failure).
7. **Process observation** (revision 3.2, residual concern 3.4; not a proposal change): the revision 3 commission and the ratification ran in parallel. The claim "precision only, no P-row changed" therefore rests on the author's judgement. Future revisions should resolve outstanding commissions **before** ratification, or the ratification should note the outstanding commission explicitly.

## 19. Revision 3 change record (DeepSeek review of revision 2)

| DeepSeek item | Incorporated as | Adjustment by the author, with reason |
|---|---|---|
| Amendment 1: ambiguity policy, fail closed in v1 | §7.3 | v1 records but does **not interpret** the task description (keeps §7.2 "no NLP"). Ambiguity = no context resolvable from supplied contexts, paths or references. Mismatches are reported. v2 best-guess only if deterministic |
| Amendment 2: define "critical" | §7.4 | the proposed run-time test ("likely to face") replaced by a **PKS-declared** marking (binding constraint for the context) plus the clause-length limit. A deterministic tool cannot judge likelihood |
| Amendment 3: state the expected outcome of the S2 inventory | §8 | adopted; **the burden of proof stays with any new structure** (R-37/R-38), not reversed. The inventory discharges it |
| Condition 1: S0 ends in a recommendation | §14 S0 | adopted as written |
| Condition 2: S2 acceptance before S3 | §14 | adopted; "ten elements" corrected to the **eleven** of §8 (twelve since revision 3.1 added provenance) |
| P-1…P-11 | unchanged in substance | P-4, P-11 and §17 wording updated to reference the amendments |
| **Principal DDD Architect review of revision 2 (Amendments A–E)** | §6 (A), §9 (B), §14 (C, D), §7.4 (E) | adopted as written |
| **Principal DDD Architect commentary on DeepSeek** | §7.4 (the "critical" rule worded as a package-building rule, no registry); §8 ("unlikely" softened to a hypothesis tested by contract fitness) | adopted |
| **Commission "DEC-1 Revision 3" (received after ratification and S0)** | §7.3 (fail-closed response is informative; agent **or Principal** resolves; mismatch = unresolved scope); §7.4 (task-scoped extract rule, mapped to the PKS-declared marking; extract never authoritative); §8 (**provenance** added, twelve elements); §14 (S2 "incomplete" rule; explicit S3 gate; reuse rule) | **revision 3.1: precision only, no P-row changed.** The commission's request to keep the document "pending ratification" and not to run S0 was **not applied**: ratification (`6e775b325`) and S0 (`a8c05695a`) had already happened on the Principal's instruction |
| **Principal DDD Architect analysis of revisions 3/3.1 (four residual concerns, two observations), accepted by the Principal** | §7.3 (3.1 effective primary input); §7.4 (3.2 two failure modes); §14 (3.3 pilot = draft validation instance); §18 items 6–7 (EP-02 ownership before S2; 3.4 process observation); §13 (4.2 standing check, extends P-9; 4.1 recommended decision form) | **revision 3.2.** 4.1 recorded as **practice, not a standard** (R-38). The review's "execute S0" was already done (`a8c05695a`). No P-row changed except the stated P-9 extension |
| **Ratification** | header; §16; §17 | the Principal accepted the recommendations ("I accept the recommendations written in the document"; "continue"), 2026-11-27 |
