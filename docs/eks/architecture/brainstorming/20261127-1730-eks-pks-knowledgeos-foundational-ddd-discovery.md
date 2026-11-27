# EKS / PKS / KnowledgeOS: foundational DDD architecture discovery (ecosystem)

| Field | Value |
|---|---|
| **Kind** | Read-only architectural discovery. **Decides nothing, changes nothing, creates no ticket, no roadmap.** |
| **Commission** | The Principal DDD Architect's *"EKS / PKS / KnowledgeOS — Foundational DDD Architecture Discovery"* (2026-11-27) |
| **Relation** | **Extends and, for the ecosystem question, supersedes** `20261127-1700-eks-foundational-architecture-discovery.md` (`c6a37e751`). That report's verified evidence is reused and cited as [1700 §n] |
| **Author** | Claude Code (Opus 5.5). It wrote much of the recent EKS work, so it is **not independent** |
| **Placement** | PENDING (`doc-placement.php` exit 2; as for this folder) |
| **Labels** | **[VERIFIED]** · **[SOURCE-DECLARED]** · **[INFERRED]** · **[UNKNOWN]** · **[CONFLICT]** |

## 0. Disagreements (stated first)

1. **Not a re-run.** About 70 % of this commission was delivered at 17:00. This report adds what that one lacked:
   - PKS and KnowledgeOS as first-class subjects;
   - ubiquitous language;
   - the cross-system context map with declared / implemented / operational status per relationship;
   - the end-to-end agent flow;
   - an integrity assessment;
   - a review of the gap reports.
2. **The hypothesis "mechanisms without a consolidated strategic architecture" is half right.**
   - A consolidated, genuinely DDD strategic architecture **exists for the platform**: Phase-02, frozen and accepted.
   - What is missing is (a) a consolidated architecture for the **ecosystem of names** (EKS, PKS, KnowledgeOS) and (b) **implementation that follows the platform model**.
   - The evidence for both is in §17–§18.
3. **The report is committed;** nothing else changes.

## 1. Executive summary

1. **There is one coherent, decided DDD architecture in this estate for engineering work: the AI Engineering Platform (AIP).**
   - It is ADR-AIP-01 Baseline v1.0 = `engineering/architecture/baseline/Phase-02-Domain-Model.md`, plus ADR-AIP-02 and ADR-AIP-03.
   - It has a mission, a core domain, seven bounded contexts, two external domains, a context map, domain events as the integration mechanism, a three-tier governance model and an AI responsibility matrix **[VERIFIED]**.
2. **EKS, PKS and KnowledgeOS are not anchored in that architecture** **[CONFLICT]**.
   - None is a domain, subdomain or bounded context in any accepted model.
   - Each has several competing meanings (§6–§8).
   - No accepted record maps them onto the AIP model.
   - **This is the root architectural problem of the ecosystem:** a ubiquitous-language failure at the level of system names, not a missing strategic model.
3. **The implementation grew beside the platform model, not from it** **[VERIFIED]**:
   - **designed but not built:** domain events, the ImplementationPlan aggregate, the GateVerdict ledger, package assembly into the session;
   - **built but not in the model:** the risk classifier, the 97-lesson registry, the observation runtime, the capability layer.
4. **The knowledge-to-agent flow the model designs (BC-1 packages → BC-2 bootstrap) is the one that would make "EKS and PKS instruct the agent".** It is not operational:
   - the two packages exist but were last updated **2026-06-27**;
   - no resolver exists;
   - the bootstrap is a 936 KB dump of which about 2 KB arrives **[VERIFIED]**.
5. **The Principal's goal (product-independent EKS; PKS first) conflicts with ADR-AIP-02** ("solely PublicDigit") **[CONFLICT]**. R-101 partly moved towards it without an amendment.
6. **Decisions before building:**
   - anchor the three names onto the AIP model (D-1);
   - decide product independence (D-2);
   - confirm Phase-02 as the target model, or re-baseline it (D-3).

## 2. Research methodology

- **Read first:**
  - the accepted foundational sources: ADR-AIP-01/02/03; Phase-02 §1–§7, read directly;
  - the decision records I-003, I-013, I-014, read directly;
  - the rulings R-37, R-38, R-101.
- **Then:**
  - EKS reconstructions;
  - PKS sources (validation report, PKS-ADR-001, `pks/README`);
  - the KnowledgeOS theory chapters 0, 6 and 10 (settled files only; restricted folders not opened).
- **Sub-readers:** three read-only sub-readers extracted claims by line (EKS architecture; authority; PKS/KnowledgeOS context) [1700 §2]. Load-bearing claims were re-verified directly.
- **Reality evidence:**
  - code searches for designed aggregates and events;
  - CI wiring and push state;
  - package contents and history;
  - transcript analysis of 39 sessions (EKS-76).
- **Coding:** relationships are coded **declared / implemented / operational** separately (§14).

## 3. Source authority and hierarchy

As defined by the records **[SOURCE-DECLARED]**, from highest to lowest:
1. recorded human acts (the ADR-AIP log, decision records);
2. accepted ADRs and frozen baselines;
3. PROPOSED standards (ES-001..006: called "truth", all **PROPOSED** [CONFLICT]);
4. the DRAFT Decision Model;
5. AI-generated proposals (no authority).

| Subject | Highest authoritative source | Status |
|---|---|---|
| Engineering platform architecture | ADR-AIP-01 + Phase-02 (frozen) | **Accepted** [VERIFIED] |
| Platform purpose | ADR-AIP-02 "exists solely to improve delivery of PublicDigit" | **Accepted** [VERIFIED] |
| BC-7 | ADR-AIP-03 | **Accepted** [VERIFIED] |
| EKS/PKS input boundary | R-101 | **Accepted** 2026-11-27 [SOURCE-DECLARED] |
| What EKS is | I-013 D1 "EKS is one capability of KnowledgeOS" | **confirmed direction, not adopted** [VERIFIED] |
| EKS for planning | I-003 (4) "a supporting tool, not the starting point of the kernel" | decided [VERIFIED] |
| "Retire EKS" | v3 §1 / R-9 / D-E | **never decided; OPEN** [SOURCE-DECLARED] |
| PKS architecture | PKS-ADR-001 | **PROPOSED**, disposition pending [SOURCE-DECLARED] |
| KnowledgeOS strategic design | theory ch. 10 | **S0, unversioned, partly conditional**; "no EKS file was opened" [SOURCE-DECLARED] |
| KnowledgeOS mission | T0-02 | **not adopted** [SOURCE-DECLARED] |

**Missing foundational documents:**
- no accepted definition of EKS;
- no accepted definition of PKS's extent (OQ-PKS-7 open);
- no accepted relation between KnowledgeOS and AIP (SD1-05 pending; ADR-C4 undecided).

## 4. Foundational problem definition

The only accepted statement is Phase-02 §1 **[SOURCE-DECLARED, frozen]**:

> *"The AI Engineering Platform owns the production, preservation, and verification of engineering evidence — never engineering authority."*

- It is applied under separation of duties: *"discover ≠ decide ≠ check ≠ entrench"*.
- It is scoped to PublicDigit by AIP-02.

## 5. Overall ecosystem problem space

| Element | Content | Label |
|---|---|---|
| Problem | an AI actor engineers a product. Without governed evidence, separation of duties and the right knowledge at the right moment, it drifts, overclaims, skips steps, invents authority and repeats rediscovery | SOURCE-DECLARED (Phase-02 §1, §6) |
| Actors | the AI actor (decides derived facts; recommends judgments); human engineers; Human Authority (today the Principal) | SOURCE-DECLARED (Phase-02 §7) |
| Consumers | the AI actor; humans reading evidence; the ARB | SOURCE-DECLARED |
| Outcomes | evidence-bearing work products; verdicts with provenance; preserved audit trail; decisions only by humans | SOURCE-DECLARED |
| In scope | the platform's seven contexts | SOURCE-DECLARED |
| Out of scope | decisions, certification, merge; the product's governance; the agent itself as a context | SOURCE-DECLARED (Phase-02; ch. 10 R17) |
| Constraints | AIP-02 (PublicDigit only); R-37/R-38 freezes; ER-01 (stop on drift); CI-1..5 | SOURCE-DECLARED |
| Success | not stated as a measure anywhere **[UNKNOWN]**. The nearest is the Tier-1 gates and the DoD | — |
| **The Principal's goal (2026-11-27)** | EKS for any project; PKS produced during development; EKS and PKS instruct the agent; a mandatory path | **conversation only; [CONFLICT] with AIP-02** |

## 6. EKS: problem and responsibility

| Definition | Source | Status |
|---|---|---|
| a governed workflow and knowledge environment producing durable records | research definition (09-29) | investigation |
| an engineering knowledge and assurance ecosystem | baseline 08-01 | reconstruction |
| a governed YAML/Markdown corpus, "historically called PKS / EKS" | baseline 08-21 | reconstruction |
| two unconnected code systems (capability layer; observation runtime) | research definition | OBSERVED there |
| a product-independent engine: generic mechanisms, methodology, schemas, tooling, validation | **R-101** | **Accepted** |
| one capability of KnowledgeOS | I-013 D1 | confirmed direction |

**[CONFLICT]** No two definitions coincide.

**[INFERRED]** The only accepted one (R-101) is a **boundary**, not a definition. Read against Phase-02, R-101's "EKS" denotes **the platform's mechanisms**: the code that BC-1 … BC-7 would execute.

## 7. PKS: problem and responsibility

| Referent | Source | Status |
|---|---|---|
| (A) **Product Knowledge System**, a DDD *domain* containing CBC-1 Assessment and CBC-2 Projection | validation report; PKS-ADR-001 | PROPOSED / generated |
| (B) **product-owned inputs** to EKS (`pks/engineering-path/`: rules, calibration, registry), "filled as real changes need it" | R-101; `pks/engineering-path/README.md` | **Accepted** boundary; lifecycle *described, not ratified* |
| (C) a **per-product knowledge space**, an instance of a platform type (T3) | theory ch. 0, ch. 6 | relayed ruling not located; CON-0086 invalid |
| "PKSM" = *Project* Knowledge Strategic Model | ch. 0 index | frozen 07-11 |

**[CONFLICT]**
- (A) places generic assessment *inside* PKS.
- (B) places generic mechanisms in EKS.
- OQ-PKS-7 (one corpus or three) and T0-03b (PKS and EKS: one system or two) are **open**.

**[INFERRED]** On the Phase-02 map, product knowledge (product decisions, ADRs, rules) belongs to **External Domain A, Project Governance**: upstream, OHS/PL, with the platform Conformist. (B) is the machine-readable part of it.

## 8. KnowledgeOS: problem and responsibility

| Meaning | Source | Status |
|---|---|---|
| the future **kernel** for organisational/engineering knowledge (standing, well-foundedness) | `RESEARCH-PURPOSE.md`; ch. 10 | research; S0; stage 1 **not authorised** |
| "the current name for the evolving engineering knowledge/observation platform emerging from EKS" | baseline 08-01 | reconstruction |
| a potential product built "on, never into" the platform | C4 reference model (descriptive) | non-authoritative |
| a **code namespace**: `scripts/knowledgeos/governance/{commit_rule,engineering_path}` **hosts the EKS engine** | repository [VERIFIED] | implementation fact |

**[CONFLICT]**
- EKS is said to be a capability *of* KnowledgeOS (D1).
- KnowledgeOS's strategic design deliberately **excludes** EKS ("no EKS file was opened").
- The EKS engine's code lives in the `knowledgeos` namespace.
- Its class in the estate is "not decided" (§10.1).

## 9. Domain model

**[SOURCE-DECLARED for the platform; INFERRED for the placement of the three names.]**

```
DOMAIN: AI-assisted engineering of products (Phase-02 scope)
│
├── CORE  Architecture Governance ...................... BC-6 Design & Decision Support + governance model   (ARB R-3)
├── SUPP  Verification & Evidence ...................... BC-4
├── SUPP* Knowledge Governance ......................... BC-1          (*supporting by function, not ruled)
├── SUPP* Session Continuity ........................... BC-2
├── SUPP* Implementation Guidance ...................... BC-3
├── SUPP* Adversarial Review Support ................... BC-5
├── SUPP  Governed Session Orchestration ............... BC-7          (ADR-AIP-03)
│
├── EXTERNAL A  Project Governance (upstream) ........... ERs, PGPs, process, ADRs, decision record  ◄── product knowledge (≈ PKS)
└── EXTERNAL B  Human Authority ......................... ARB · Chief Architect · Sponsor (the Principal)

Separate, prospective DOMAIN: knowledge standing (KnowledgeOS kernel, ch. 10; S0)
Estate: the platform is a SUPPORTING subdomain of PublicDigit (Election = Core)  [AV §0, RM; consistent with AIP-02]
```

**What the three names are, by evidence:**
- **EKS:** not a domain or context. **[INFERRED]** It is an *implementation grouping* of platform mechanisms.
- **PKS:** not ratified. **[INFERRED]** It is the product-side knowledge in External Domain A, plus product inputs.
- **KnowledgeOS:** a prospective separate domain (the kernel), plus a misleading code namespace.

## 10. Domain and subdomain classification

- **Core = Architecture Governance** (ARB R-3) **[VERIFIED]**.
  - Today's EKS work (classifier, registry, observation) sits mostly in **supporting** contexts (BC-3, BC-4, BC-1) **[INFERRED]**.
  - Little has gone into the core (decision drafting and governance), which works but is manual.
- **The inversion:** governance is core *inside* the platform; the platform is *supporting* inside PublicDigit **[SOURCE-DECLARED, RM:120]**. If EKS becomes product-independent (D-2), the platform becomes a product whose core is Architecture Governance, and AIP-02 must change.

## 11. Ubiquitous language

| Term | Meanings in use | Effect |
|---|---|---|
| **EKS** | six (§6) | [CONFLICT]: decisions about "EKS" have no fixed subject |
| **PKS** | four (§7, including PKSM) | [CONFLICT]: "PKS first" cannot be operationalised |
| **KnowledgeOS** | four (§8) | [CONFLICT]: research kernel vs code namespace vs platform name |
| **AI Engineering Platform / Engineering Platform** | the accepted name for the decided architecture | **the only anchored term** |
| **EKP** | the Engineering Knowledge Platform spec (`docs/knowledge/`), owned upstream; BC-1 executes it | anchored (Phase-02 BC-1) |
| **Decision** | "authorized commitment" (baseline 08-21) vs "human response to a recommendation" (08-01; ACCEPTED/IGNORED/DEFERRED) vs the decision record D-nn | [CONFLICT] |
| **Context** | bounded context vs task context vs context card vs "context injection" | ambiguous in today's reports |
| **Package** | BC-1 Knowledge Package (Phase-02) vs EKP "reusable context bundles" | consistent: **same concept** [VERIFIED by manifest] |
| **Tier** | Phase-02 governance tiers 1–3 vs classifier risk tiers R0–R3 | two different concepts, one word |

## 12. Bounded context definitions

As in [1700 §7] **[SOURCE-DECLARED, Phase-02 §2; ADR-AIP-03]**: BC-1 … BC-7 with owners, published languages and policies. This report adds:
- **No accepted bounded context exists for EKS, PKS or KnowledgeOS as such.**
- The PKS programme's CBC-1/CBC-2 (PROPOSED) parallel ch. 10's candidates 2/3 ("relative to PKS"). Neither maps to AIP contexts in any record **[UNKNOWN]**.
- **Not contexts, by evidence:**
  - directories (`pks/`, `scripts/knowledgeos/`, `docs/knowledge/`);
  - the classifier;
  - the registry;
  - hooks;
  - the workflow scripts (these are BC-7's mechanism, not BC-7 itself).

## 13. Context map (ecosystem; evidence-coded)

```
                         ┌───────────── HUMAN AUTHORITY (the Principal) ─────────────┐
                         │ decision events: declared ✓  implemented ~ (by hand)  operational ✓(manual)
                         ▼                                                            ▲ drafts/evidence (Supplier)
 PRODUCT (PublicDigit) ──► PROJECT GOVERNANCE = product knowledge (≈PKS-A) ──OHS/PL──► PLATFORM CONTEXTS (≈"EKS")
   app/, tests/             ADRs · decision record · ERs · process                     BC-1 … BC-7
                            pks/engineering-path (PKS-B) ──R-101 inputs──► engineering_path engine (BC-3/4)
                                    declared ✓ implemented ✓ operational: pilots only (+EKS-77 instruction)

 BC-1 Knowledge Gov. ──PackagePublished──► BC-2 Session Continuity ──bootstrap──► AI ACTOR (consumer, outside)
     declared ✓  implemented ~ (2 packages, stale 06-27; no resolver; no events)   operational ✗ (2 KB of 936 KB)

 BC-4 Verification ──GatePassed/Failed──► BC-3 Implementation Guidance        declared ✓ implemented ~ (tests, CI; no events, no ledger)
                                                                               operational: local ✓, CI ✗ (idle since 2026-11-16)
 BC-4 ──evidence──► BC-5 Adversarial Review     declared ✓ implemented ✓(manual) operational ✓
 BC-6 ◄─Separate Ways─► BC-5                    declared ✓ honoured in practice ✓
 BC-4/BC-6 ──ConvergenceAssessed / ER-05 advisory──► AI actor     declared ✓ implemented ✗ (LCOM4 computed, not stored/delivered)
 BC-7 Governed Session Orchestration            declared ✓ implemented ✓ operational: KnowledgeOS only, until 2026-09-27

 KNOWLEDGE STANDING (KnowledgeOS kernel, ch.10, S0) ··?··► platform / EKS      declared ✗ (excluded; SD1-05 pending) [CONFLICT with D1]
 OUTCOMES ──► LEARNING                          declared: EKS baselines only (not Phase-02) · implemented ~ · operational ✗ (1 outcome)
```

## 14. Context-map relationship analysis

| # | Relationship | Authority | Contract | Declared | Implemented | Operational | Stale / conflict handling |
|---|---|---|---|---|---|---|---|
| R1 | Project Governance → platform (OHS/PL, Conformist) | upstream | published artefacts; ER-01 stop on drift | ✓ | `CLAUDE.md` pointers; repository | **✓ for process rules; ✗ for selecting product decisions** (446 KB, 427 rows) | ER-01 (declared); in practice the reviewer catches it |
| R2 | PKS-B → EKS engine (`--rules`) | PKS | YAML schema; calibration | ✓ (R-101) | ✓ | pilots; instructed since EKS-77; **unvalidated** | `rules check` calibration (74/74) |
| R3 | BC-1 → BC-2 (packages) | BC-1 | package manifest (PL); `PackagePublished` | ✓ | ~ (2 manifests; **no resolver; no event**) | **✗** | `KnowledgeSuperseded` → refresh (declared, not built) |
| R4 | BC-2 → AI actor (bootstrap) | BC-2 ("the repo wins") | bootstrap payload | ✓ | ~ (`inject-context.sh` whole-file dump) | **✗** (about 2 KB of 936 KB) | — |
| R5 | BC-4 → BC-3 (gate verdicts) | BC-4 | GateVerdict PL; Honesty Invariant | ✓ | ~ (tests, CI; no ledger/events) | local ✓, **CI ✗** | verdicts immutable (declared) |
| R6 | Human Authority → all (events) | humans | authoritative events | ✓ | by hand (records, letters) | ✓ manual | append-only records |
| R7 | BC-4 → BC-5 (evidence) | BC-4 | ER-02 | ✓ | manual reviews | ✓ | — |
| R8 | BC-4/6 → actor (ER-05 advisory) | BC-6 | "advice must cite grounds" | ✓ | ✗ | ✗ | — |
| R9 | Kernel ↔ platform | — | — | **✗ / [CONFLICT]** | ✗ | ✗ | — |
| R10 | Outcomes → learning | — | — | baselines only | ~ (JSONL) | ✗ | — |

## 15. Foundational solution architecture

As in [1700 §9] **[SOURCE-DECLARED, Phase-02 §5–§7]**. The additions that matter:
- **Domain events are the *only* integration mechanism between platform contexts:** "no context reaches into another's…". **None of the designed platform events exists in code** [VERIFIED: the only matches are product-domain events in `app/Contexts/Election`].
- **AI Responsibility Matrix:** the AI *decides* "Assemble Knowledge Package / bootstrap payload" and "Run lint, gates, fitness functions; record verdicts". The AI *recommends* drafts and reviews; humans approve.

**[INFERRED]** The two duties the AI should own outright, assembling knowledge and recording verdicts, are exactly the two that do not operate.

## 16. End-to-end engineering-agent flow

| Step | Designed (Phase-02 + Implementation Process) **[SOURCE-DECLARED]** | Actual (2026-11) **[VERIFIED]** |
|---|---|---|
| Task entry | ticket (PB-xxx) / IDD | pasted Principal letter, or a backlog item |
| Product context identification | BC-2 snapshot (active ticket + next action from BC-3) | `CONTEXT*.md` by hand; agent discovery |
| Product knowledge retrieval | **BC-1 package assembled by BC-2** | agent search; 2 KB fragment |
| Engineering knowledge delivery | package + Tier-2/3 surfacing | `CLAUDE.md` + two edit-time hooks |
| Architectural constraints | Conformist to ADRs; ER-01 | `CLAUDE.md` pointers; fitness tests |
| Path / risk | step order (Tier 1); gate classes | **classifier instruction (EKS-77), unvalidated** |
| Planning | ImplementationPlan aggregate; `PlanDrafted` | EP-01 Markdown plan |
| Approval | `IDDApproved` (Chief Architect) | the Principal's approval in chat |
| Implementation | RED → GREEN in a micro-slice (AI decides) | test-first ✓ |
| Verification | gates → GateVerdict; Honesty Invariant | local tests ✓; **CI idle**; no ledger |
| Review | BC-5 on published artefacts | fresh subagents; external letters ✓ |
| Delivery | DoD 14/14; `MergeApproved` | commit; **no push since 2026-11-16** |
| Observation / learning | `ConvergenceAssessed`; traceability | observation JSONL; 1 outcome ever |

## 17. Architectural integrity assessment

| Level | Platform (AIP / Phase-02) | Ecosystem (EKS / PKS / KnowledgeOS) |
|---|---|---|
| Problem definition | **clear** (mission, in/out, failure modes) | **unclear**: three names, no shared problem statement; the success measure is unknown |
| Domain model | **coherent**: core ruled; ownership tables | **absent**: names not mapped to the model |
| Bounded contexts | **clear**: owners, PL, policies, ubiquitous language per context | **none accepted** |
| Context map | **explicit**, with patterns and contracts | **undeclared** (R9; ADR-C4 undecided) |
| Architecture ↔ domain | **diverged in implementation** (§18) | n/a |
| Operational architecture | entry point and flow **designed**; not built where it matters (R3, R4, R5) | not defined |

**Verdict [INFERRED from the above]:**
- **The platform is a genuine DDD architecture that was not implemented as designed.**
- **The ecosystem is not a DDD architecture:** it is three overloaded names around that platform.

## 18. Implementation-to-architecture comparison

| Designed, not built **[VERIFIED by code search]** | Built, not in the model **[VERIFIED]** |
|---|---|
| platform domain events (`PackagePublished`, `GatePassed`, `PlanDrafted`, …) | risk classifier (EKS-59/75), engineering path |
| ImplementationPlan aggregate (step order, derived progress) | 97-lesson principle registry |
| GateVerdict ledger (Honesty Invariant) | observation runtime (LCOM4, test presence) |
| package resolution and assembly into the bootstrap | capability layer (`scripts/lib/EngineeringKnowledge`: Cohesion, Identifier/Reference/Vocabulary integrity) |
| ER-05 / `ConvergenceAssessed` advisory | per-day edit-time hooks (a Tier-2 form, not designed as such) |

**[INFERRED]** Every built item can be placed in a context after the fact (classifier → BC-3/4; registry → BC-1; observation → BC-4/6). None was built **from** the context's contract. That is why each works locally and none connects.

## 19. Operational evidence assessment

As in [1700 §12] and EKS-76 **[VERIFIED]**:
- operational: BC-4 local tests, BC-5, BC-6, Human Authority (all manual or local);
- not operational: R3, R4, R5 (CI), R8, R10;
- BC-7 only for KnowledgeOS.
- **New:** the packages were last changed **2026-06-27**, before the platform baseline. Their `code_refs` point at the Adjudication context as a worked example [VERIFIED].

## 20. Review of existing gap reports

| Finding | Maps to | Assessment |
|---|---|---|
| EKS-73: card surfaces D-160 (3/3 vs 0/3) | R3/R4 (packages → bootstrap) | **architecturally grounded**; the "card" re-invented the BC-1 package |
| EKS-74 LCOM4 not usable | R8 (ER-05 advisory; `ConvergenceAssessed`) | **grounded**; it has a designed home and was deferred correctly |
| EKS-75 absolute paths | engine correctness (BC-3/4 mechanism) | correctly scoped; **not architectural** |
| EKS-76 OG-1 (path not in instructions) | Tier-1 step order / R5 | **a symptom**: the designed BC-3 contract was never built; EKS-77 is an instruction-level substitute |
| OG-2 (product knowledge not delivered) | R3 + R4 | **the central architectural gap**; it was right not to treat it as a context-card problem |
| OG-3 (edit-time timing) | Tier 2 | symptom |
| OG-4 (roles / workflow) | BC-7, six-role model | operating-model decision; correctly not built |
| AG-1…AG-8 [1700] | §21 | consistent; AG-1 is deepened here into EG-1/EG-2 |

## 21. Evidence-based architectural gaps

| ID | Kind | Gap | Evidence | Impact | Root cause (confidence) |
|---|---|---|---|---|---|
| **EG-1** | **domain-model / language** | EKS, PKS, KnowledgeOS are not anchored in the accepted model | §6–§8, §11 | every decision about "EKS" has an unfixed subject; experiments and fixes cannot accumulate into one design | no ADR maps the names (high) |
| **EG-2** | **architectural (purpose)** | product independence vs AIP-02 | §3, §5 | the Principal's goal is unattainable under the accepted ADR | R-101 changed a boundary without amending AIP-02 (high) |
| **EG-3** | **knowledge flow** | R3 + R4 not built (package resolution; bootstrap assembly) | §14, §19 | the agent does not get product or engineering knowledge at decision time | BC-2 implemented as a dump; packages unmaintained (high) |
| **EG-4** | **implementation divergence** | designed mechanisms unbuilt; undesigned ones built | §18 | local successes that do not connect | building from capability ideas, not context contracts (medium-high) |
| **EG-5** | **operational** | CI idle for 318 commits | [1700 §12] | Tier-1 gates effectively off | branch not pushed (high) |
| **EG-6** | **context boundary** | KnowledgeOS kernel ↔ platform undeclared; the EKS engine sits in the `knowledgeos` namespace | §8 | confusion of research and product engineering | SD1-05 / ADR-C4 pending (high) |
| **EG-7** | **feedback** | no owner for outcome → learning in Phase-02 | §14 R10 | EKS does not learn | not modelled (medium) |
| **EG-8** | **measurement** | ER-05 advisories (LCOM4) not built | R8 | the Principal's LCOM4 complaint | deferred behind EG-3 (high) |

## 22. Solution space

| Gap | Existing capability that already addresses it | New functionality genuinely required? |
|---|---|---|
| EG-1 | Phase-02 vocabulary (the only anchored terms) | **no:** an ADR that maps the names |
| EG-2 | R-101 boundary; the EKS engine already product-independent | **no:** an ADR amending or confirming AIP-02 |
| EG-3 | **BC-1 packages (manifests exist), knowledge-lint, knowledge graph, BC-2 bootstrap hook** | **yes, small:** a resolver from package → files, and a bootstrap that names the task's package. Python, test-first, in the product-independent engine |
| EG-4 | Phase-02 contracts | **no:** a rule that new mechanisms start from a context contract (decision) |
| EG-5 | the CI workflows | **no:** push (the Principal's act) |
| EG-6 | — | **no:** a decision (SD1-05 / ADR-C4); optionally a namespace rename later |
| EG-7 | the observation JSONL records | later, on evidence |
| EG-8 | LCOM4 (one implementation), Tier-3 design | after EG-3 |

**Not the solution** (per the commission):
- enforcement for EG-1/EG-3;
- instruction changes for EG-3;
- bigger injection for EG-3 (EG-3 is assembly, not volume).

## 23. Candidate interventions (not authorised, not implemented)

- **C-1 (D-1, ADR):** anchor the names.
  - "EKS" = the AI Engineering Platform's product-independent mechanisms (BC-1…BC-7 code).
  - "PKS" = a product's knowledge in External Domain A, including `pks/<product>/` inputs.
  - "KnowledgeOS" = the knowledge-standing kernel research.
  - Retire or keep the "EKS" name explicitly.
- **C-2 (D-2, ADR):** amend AIP-02 to "product-independent platform; PublicDigit is the first product", or confirm it and drop the goal.
- **C-3 (D-3):** confirm Phase-02 as the target model, with the explicit rule that new mechanisms start from a context contract; or commission a re-baseline.
- **C-4 (operational):** push, so CI runs.
- **C-5 (after C-1/C-2):** BC-1/BC-2 knowledge flow.
  - Refresh one package (Membership or the task's context).
  - Add a small Python package resolver.
  - Make the bootstrap name the task's package.
  - Validate with the EKS-73 measure (does the governing decision surface?).
- **C-6:** EKS-77 observation (still valid; secondary).
- **C-7:** ER-05 advisory for LCOM4 (after C-5).

## 24. Dependencies and sequencing

C-4 → C-1 + C-2 + C-3 (decisions) → C-5 (first build) → C-6 / C-7.

C-4 and C-6 are independent and may run in parallel.

## 25. Unresolved questions

- Which PKS the Principal means by "PKS first" (A, B or C)?
- Is the Phase-02 model still the intended target, four months and much evidence later?
- Who maintains packages (BC-1 owner = "the platform"; in practice nobody since June)?
- Is CI paused deliberately?
- Where does learning belong (EG-7)?
- KnowledgeOS ↔ platform (SD1-05)?

## 26. Architectural conclusions

1. **Established:** a coherent DDD architecture exists for the engineering platform (accepted). The ecosystem names float above it unanchored.
2. **Established:** implementation diverged from that architecture in both directions.
3. **Established:** the flow that would let EKS and PKS instruct the agent is designed (packages → bootstrap) and not operational.
4. **Not established:**
   - that Phase-02 remains the right design;
   - that building C-5 will improve engineering decisions (EKS-73 suggests delivery works; application was mixed).
5. **The architectural root of "EKS does not guide the agent"** is EG-1 + EG-3: no fixed subject, and the designed knowledge flow never built. Missing enforcement is not the root.

## 27. Principal decisions required

1. **D-1:** what EKS, PKS and KnowledgeOS denote relative to the AI Engineering Platform model (C-1).
2. **D-2:** product independence: amend or confirm ADR-AIP-02 (C-2).
3. **D-3:** Phase-02 as the target model, and "mechanisms start from context contracts" (C-3).
4. **Operational:** push the branch so CI runs (C-4).
5. After D-1 to D-3: authorise **C-5** as the first build, test-first in Python, with a developer guide.

## Traceability

- **Accepted sources:** `engineering/architecture/adr/ADR-AIP-01-…`, `ADR-AIP-02-…`, `ADR-AIP-03-…`; `engineering/architecture/baseline/Phase-02-Domain-Model.md` §1–§7; `ADR-AIP-LOG-Platform-Rulings.md` (R-37, R-38, R-101); `docs/knowledgeos/IMPLEMENTATION-TRACK-DECISION-RECORD.md` (I-003, I-013, I-014).
- **Other sources:** EKS reconstructions (08-01, 08-21, 09-29); PKS validation report; PKS-ADR-001; `pks/engineering-path/README.md`; theory ch. 0, 6, 10 (settled files); `docs/knowledge/portal/packages/*.yaml`.
- **Evidence:** EKS-73…77; [1700]; code searches and the push state of 2026-11-27.
