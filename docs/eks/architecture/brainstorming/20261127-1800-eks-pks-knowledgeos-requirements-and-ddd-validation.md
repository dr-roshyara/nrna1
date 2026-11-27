# EKS / PKS / KnowledgeOS: requirements and foundational DDD validation

| Field | Value |
|---|---|
| **Kind** | Read-only requirements and architecture validation. **Decides nothing; approves nothing; creates no story or roadmap.** Proposed requirements are *proposals for the Principal's approval* |
| **Commission** | The Principal DDD Architect's *"EKS / PKS / KnowledgeOS — Requirements and Foundational DDD Validation"* (2026-11-27) |
| **Builds on** | [1700] `20261127-1700-eks-foundational-architecture-discovery.md`; [1730] `20261127-1730-eks-pks-knowledgeos-foundational-ddd-discovery.md`. Their verified facts are reused, not re-derived, except where load-bearing here |
| **Author** | Claude Code (Opus 5.5); **not independent** of the EKS work |
| **Placement** | PENDING (as for this folder). Per the commission, **no CONTEXT or session-log update** accompanies this report |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT] |

## 0. Disagreements (stated first)

1. **This should be the last discovery before a decision.** It is the third foundational report in about an hour. It ends in a **decision gate** (§25–§26), not another investigation.
2. **The primary requirements source was under-used: the Principal.** In every instruction on 2026-11-27 the Principal stated the same requirements. Earlier reports filed them as "conversation only". Here they are **stakeholder requirements SR-1…SR-9**, quoted, marked *requires Principal approval*.
3. **Correction to [1730] §5.** "Success: not stated as a measure anywhere" was **wrong**. The frozen Phase-01 §10 defines measurable success criteria SC-1…SC-7 (§8).
4. **Records:** only this report is committed. No CONTEXT or session log is written, as commissioned. This deviates from the repository's standing "update at end of session" rule, deliberately.

## 1. Executive summary

- **The problem is not missing mechanisms.** An AI agent engineering a product does not reliably receive, at the moment of decision, the governing product knowledge and the applicable method. Its work is not checked by gates it cannot bypass. **So the human Principal has become the integration layer** (letters, corrections, re-supplied context).
- **The requirements:**
  - **The Principal's 9 stakeholder requirements**, plus the frozen platform's own commitments (mission, Tier-1 gates, Phase-01 success criteria), yield **13 functional and 7 non-functional requirements** (§5–§6).
  - **Of the 13 functional requirements, 2 are operational, 5 partial, 6 not met** (§19).
- **The Phase-02 domain model is largely adequate:** it designs answers to 10 of the 13 functional requirements. It needs **amendment, not re-baselining**, in three places:
  1. product independence (conflicts with AIP-02);
  2. the per-product knowledge lifecycle ("PKS first");
  3. learning from outcomes.
- **The names:**
  - "EKS" is best understood as **the platform system itself** (an implementation grouping of BC-1…BC-7).
  - "PKS" as **a product's own knowledge, upstream of the platform**: per product, not a platform context.
  - "KnowledgeOS" as **a separate research domain not required by any requirement here.**
  - These are *options derived from requirements*, not adopted definitions (§9, §11).
- **The highest-value unmet requirement is FR-2/FR-4:** governing product knowledge delivered at plan time, with its authority and freshness. Its designed answer (BC-1 Knowledge Package → BC-2 bootstrap) is unbuilt. Before building, **the package contract must be specified** (§15.3). The Principal rightly asked for that.
- **Decision gate:**
  - **DEC-1:** approve or amend the requirements in §5–§8. This is the missing foundation.
  - **DEC-2:** product independence (AIP-02).
  - **DEC-3:** which requirement the first slice serves.
  - Operationally, separately: the push/CI question, after checking branch state.

## 2. Mission and problem-space definition

**Mission (accepted, Phase-02 §1)** [SOURCE-DECLARED]: *"owns the production, preservation, and verification of engineering evidence — never engineering authority"*, for PublicDigit (AIP-02).

**Problem statement** [INFERRED from the evidence below]:

> An AI agent engineering a product works without reliable, task-relevant access to the product's governing knowledge and the engineering method at decision time. Its process and verification depend on its own discipline. As a result it rediscovers, misses governing decisions, self-assesses unchallenged, and skips steps. The human authority compensates by hand.

| Consequence for | Evidence |
|---|---|
| Engineering | a backfill recommended against D-331/D-160 (PBDIGIT-415 history; [1730] §20); classifier never used in product work before EKS-77 (EKS-76) [VERIFIED] |
| Product quality | the voting path under-classified (EKS-59) until an independent reviewer found it [VERIFIED] |
| The Principal | about 15 review rounds on 2026-11-27 for EKS work; context re-supplied in letters [VERIFIED in this session] |
| The AI agent | about 2 KB of 936 KB of bootstrap delivered; 446 KB decision record unselectable [VERIFIED] |
| Verification | CI has not run since the last push, 2026-11-16 [VERIFIED] |

**Boundary:**
- **Inside:** the engineering of product changes by AI agents under human authority.
- **Outside:** the product's business decisions; certification; the agent's model itself.

## 3. Stakeholders and actors

| Actor | Responsibilities / authority | Needs | Evidence |
|---|---|---|---|
| **The Principal** (PO + ARB chief + Chief Architect, **one person**, D-94) | every decision, approval, freeze; acceptance | not to be the integration layer; decisions surfaced, not re-derived; trustworthy evidence | ADR-AIP log; decision records [VERIFIED] |
| **AI engineering agent(s)**, several concurrent sessions | decides derived facts; recommends judgments (Phase-02 §7) | the right knowledge at plan time; clear process; gates that tell it when it is wrong | Phase-02 §7 [SOURCE-DECLARED]; EKS-76 [VERIFIED] |
| **Independent reviewers** (fresh subagents; the external Principal DDD Architect) | challenge; no authority | published artefacts; evidence | today's practice [VERIFIED] |
| **Knowledge maintainers** | BC-1 owns packages ("the platform") | — | **none in practice**: packages unchanged since 2026-06-27 [VERIFIED] |
| **Product stakeholders** (organisations, voters) | none in engineering | integrity, anonymity, tenant isolation preserved | CLAUDE.md invariants [SOURCE-DECLARED] |
| *(prospective)* other products' teams | — | — | only if SR-1 is approved [INFERRED] |

## 4. Stakeholder needs: the Principal's stated requirements (SR)

Quoted from the Principal's standing instructions, 2026-11-27 [VERIFIED in this conversation]. **Status: discovered, requires Principal approval as requirements.**

| ID | Statement (verbatim fragment) | Conflicts / notes |
|---|---|---|
| SR-1 | "EKS should be usable to any project" | **[CONFLICT] ADR-AIP-02** ("solely … PublicDigit") |
| SR-2 | "PKS should be produced while developing the project. first pks and then development" | a lifecycle not modelled in Phase-02; `pks/engineering-path/README` describes it, not ratified |
| SR-3 | "eks and pks should instruct what architecture to ai agent" | = FR-2, FR-3 |
| SR-4 | "i have implemented lcom4. but it is not usable. The system does not provide the measurement" | = FR-10 |
| SR-5 | "make it mandatary for software development" | levels: instruction → advisory → blocking (EKS-57) |
| SR-6 | "We need to use python for further development" | an NFR on implementation |
| SR-7 | "Implementation is allowed only with the strict TDD first approach" | process |
| SR-8 | "write developer guide at end of each step … implementation instructions for administrator" | documentation |
| SR-9 | "write stories first … commit at end of each step … mark the stories as done" | delivery discipline |

## 5. Functional requirements (proposed; trace in §19)

| ID | Requirement | Source | Acceptance criterion (proposed) |
|---|---|---|---|
| **FR-1** | Identify the product and the bounded context(s) a task touches, before planning | SR-3; Phase-02 BC-2 snapshot | the plan names the contexts; the classifier's paths agree |
| **FR-2** | **Deliver the governing product knowledge** (decisions, freezes, constraints) for those contexts **at plan time** | SR-3; Phase-02 §1 "Coordinates … right knowledge into the right working session" | on a replay task with a known governing decision, the plan cites it (EKS-73 measure: 3/3 with delivery vs 0/3 without) |
| **FR-3** | Deliver the applicable engineering method knowledge at plan time | SR-3 | the plan names the applicable method rules (layer rules, DDD principles) and how they constrain it |
| **FR-4** | Delivered knowledge carries **authority and freshness**; stale or conflicting knowledge is detectable | Phase-02 BC-1 (status × authority; `KnowledgeSuperseded`) | a package referencing a superseded item is flagged before use |
| **FR-5** | Select the engineering process by risk; respect approval boundaries | SR-5; REQ-03; EP-01 | tier recorded; R3 waits for approval (EKS-77 measure) |
| **FR-6** | Enforce step order (no GREEN without RED; no Done without evidence) | SR-5, SR-7; Phase-02 Tier 1 #3 | a GREEN without a recorded RED is refused (level depends on SR-5's approved level) |
| **FR-7** | Record verification verdicts with executable provenance | Phase-02 Honesty Invariant; Phase-01 SC-4 | every reported verdict traces to a run |
| **FR-8** | Run the gates on every change | Phase-02 Tier 1 | CI or local gate run per commit, recorded |
| **FR-9** | Independent challenge in proportion to risk | Phase-02 BC-5; ER-02 | R2/R3 plans reviewed by a fresh, non-producing reviewer |
| **FR-10** | **Deliver measurements as advisories with their grounds, before design choices** | **SR-4**; Phase-02 Tier 3 (ER-05), `ConvergenceAssessed` | a touched class's LCOM4 (with trend) appears at plan time with the reason it matters |
| **FR-11** | **Create and grow a product's knowledge as the product is developed** (empty at start; captured with each change) | **SR-2** | after a change, its decisions are in the product's knowledge and reachable by FR-2 |
| **FR-12** | Learn from outcomes | Phase-02 §1 "Preserves"; EKS baselines | an outcome changes a later recommendation |
| **FR-13** | Stop and ask where authority is required | Phase-02 §7; CLAUDE.md | approvals never bypassed |

## 6. Non-functional requirements (proposed)

| ID | Requirement | Source | Current |
|---|---|---|---|
| NFR-1 Honesty | no verdict, score or claim without executable provenance | Phase-01 SC-4; Phase-02 | partially met (EKS-71/72 truthful output) |
| NFR-2 Single implementation | one implementation per capability | **Phase-01 SC-2** | **violated:** LCOM4 ×3 (`…/Cohesion/Domain/Lcom4.php`, `scripts/observations/Lcom4Collector.php`, `scripts/observations/lcom4_collector.py`) [VERIFIED] |
| NFR-3 Context efficiency | a new architect operational from ≤3 documents in one session | **Phase-01 SC-5** | **violated:** MEMORY 230 KB + CONTEXT 584 KB + CONTEXT-publicdigit 113 KB + CLAUDE.md files 54 KB [VERIFIED] |
| NFR-4 Small, owned platform | ≤ ~80–100 governed files, each traceable to one capability | Phase-01 SC-1 | **exceeded on any reading** (`.claude/` 265 tracked, `engineering/` 183) [VERIFIED counts; "governed file" undefined] |
| NFR-5 Separation of authority | the platform never decides | Phase-02 §1, §7 | met in practice |
| NFR-6 Product independence | the engine depends on no product | **SR-1**; R-101 | met for the engineering-path engine (EKS-71 guard tests) [VERIFIED]; **[CONFLICT] AIP-02** |
| NFR-7 Implementation language | Python for new development; deterministic; test-first | SR-6, SR-7 | met by the engineering-path package |

## 7. Acceptance criteria

See §5 (per functional requirement) and §6. All are **proposed**; none is approved.

## 8. Success measures and rationale

**Already accepted (Phase-01 §10, frozen)** [SOURCE-DECLARED]:
- SC-1 ≤80–100 governed files;
- SC-2 zero duplicate implementations;
- SC-3 zero external runtimes;
- SC-4 the honesty invariant;
- SC-5 operational from ≤3 documents;
- SC-6 no model-specific tricks;
- SC-7 every capability owned and declared.

**Minimum outcome measures proposed** (the fewest that show the system *works*, not that it is busy):

| MS | Measure | Measures requirement | How, without new tooling |
|---|---|---|---|
| MS-1 | **Governing-decision coverage at plan time** | FR-2 | plan vs the decisions a reviewer says govern; replay or real task |
| MS-2 | **Process conformity** (tier recorded and respected) | FR-5 | plan and transcript (EKS-77 measure) |
| MS-3 | **Gates executed per change** | FR-8 | CI history / local run record |
| MS-4 | **Principal correction rounds per change** | the problem statement | count in session logs |
| MS-5 | **Phase-01 SC-2 and SC-5** | NFR-2, NFR-3 | counts above |

## 9. Domain and subdomain model (validated against the requirements)

```
DOMAIN  AI-assisted engineering of products                         (Phase-02 scope; SR-1 would widen "of PublicDigit" to "of products")
 ├─ CORE  Architecture Governance (BC-6 + governance model) ......... FR-13, FR-9 (with BC-5)            ✓ fits
 ├─ SUPP  Knowledge Governance (BC-1) ............................... FR-2, FR-3, FR-4, (FR-11 capture)   ✓ fits; lifecycle per product missing
 ├─ SUPP  Session Continuity (BC-2) ................................. FR-1, FR-2 delivery                 ✓ fits
 ├─ SUPP  Implementation Guidance (BC-3) ............................ FR-5, FR-6                          ✓ fits (risk tier not modelled, belongs here)
 ├─ SUPP  Verification & Evidence (BC-4) ............................ FR-7, FR-8, FR-10 (ER-05 evidence)  ✓ fits
 ├─ SUPP  Adversarial Review Support (BC-5) ......................... FR-9                                ✓ fits
 ├─ SUPP  Governed Session Orchestration (BC-7) ..................... concurrency of sessions             ✓ fits; unused for product work
 ├─ (gap) Learning from outcomes .................................... FR-12                               ✗ not modelled
 └─ (gap) Product binding: one platform, many products' knowledge ... SR-1, FR-11                         ✗ not modelled (AIP-02)
UPSTREAM  Project Governance per product (≈ "PKS")  ·  Human Authority
SEPARATE  Knowledge standing (KnowledgeOS kernel research) ........... no requirement here depends on it
```

**Verdict** [INFERRED from the trace]:
- Phase-02's decomposition holds for 10 of 13 functional requirements.
- **Amend**: product binding (SR-1), per-product knowledge lifecycle (SR-2/FR-11), learning (FR-12).
- **Do not re-baseline:** divergence came from implementation, not from wrong boundaries ([1730] §18).

## 10. Domain classification and rationale

- **Core = Architecture Governance** (ARB R-3) remains justified. The Principal's pain is governance and decision-making load (§2).
- **If SR-1 is approved**, the platform becomes a product of its own whose core is Architecture Governance. The "supporting subdomain of PublicDigit" classification (AIP-02) must then change [CONFLICT, §25 DEC-2].

## 11. Ubiquitous language (glossary; derived from the validated model)

| Term | Proposed meaning | Status |
|---|---|---|
| **AI Engineering Platform** | the system of BC-1…BC-7 | accepted |
| **EKS** | *option:* the name of that platform system (its product-independent implementation) | **proposal**; the name is not retired or adopted without the Principal |
| **PKS** | *option:* a **product's** own knowledge (decisions, ADRs, rules, inputs such as `pks/<product>/`), owned by the product, **upstream** of the platform | **proposal** |
| **KnowledgeOS** | *option:* the knowledge-standing kernel research, a separate domain | **proposal** |
| **Knowledge Package** | a BC-1 manifest of `knowledge_id`s plus `code_refs`/`test_refs` for a kind of task (verified format) | accepted concept; contract to specify (§15.3) |
| **Governance tier (1–3)** vs **risk tier (R0–R3)** | different concepts | keep both; never shorten to "tier" |
| **Decision** | the human act recorded in the decision record or ADR (authoritative) | others are "recommendation responses", not decisions |
| **Context** | always say *bounded context*, *task context* or *knowledge package*; avoid "context card" | proposal |

## 12. Bounded context definitions (validated)

- The seven contexts stand as defined [1700 §7] [SOURCE-DECLARED].
- Additions **justified by requirements**, not by folders:
  - **Learning** (FR-12): **not** a new context yet. **Recommend:** a responsibility of BC-4 (outcomes are evidence) until evidence shows otherwise.
  - **Product binding** (SR-1, FR-11): **not** a context. It is a relationship: each product's Project Governance knowledge is an upstream source (§13).
- No context for "EKS", "PKS" or "KnowledgeOS" [INFERRED: none is justified by a requirement].

## 13. Context map (validated)

```
   HUMAN AUTHORITY (Principal) ──decisions (events, by hand)──► all platform contexts
            ▲ drafts, evidence (Supplier)
   PRODUCT P (PublicDigit; others if SR-1)
     └─ P's knowledge ("PKS-P"): decisions · ADRs · rules · pks/P inputs
            │ OHS/PL (upstream); platform is Conformist                  [declared ✓ · implemented ~ · operational ~]
            ▼
   BC-1 Knowledge Governance ──Knowledge Package (PL)──► BC-2 Session Continuity ──bootstrap──► AI AGENT (consumer)
            [declared ✓ · implemented ~ (2 manifests, 06-27, no resolver) · operational ✗]       [operational ✗: 2 KB of 936 KB]
   BC-3 Implementation Guidance ◄──verdicts── BC-4 Verification & Evidence ──advisory (ER-05)──► AI AGENT
       [risk tier: instruction ✓; step gates ✗]   [local tests ✓; CI ✗; ledger ✗]    [✗ LCOM4 not delivered]
   BC-4 ──evidence──► BC-5 Review ✓(manual)        BC-6 ◄Separate Ways► BC-5 ✓
   BC-7 Orchestration [built; product use ✗]
   KNOWLEDGE STANDING (KnowledgeOS) ······ no relationship required by any requirement here
```

## 14. Context relationship analysis

As in [1730] §14, re-checked against the requirements. **The one that carries the most requirements:**
- **BC-1 → BC-2 → agent** carries FR-2, FR-3, FR-4, SR-3.
- It is declared and partially implemented, but **not operational**.

All others: [1730] §14 holds.

## 15. Solution architecture assessment

### 15.1 Does it satisfy the requirements?

- **By design:** FR-1…FR-10 and FR-13, yes.
- **By implementation:** only FR-9 and FR-13 are operational (§19).
- **Missing by design:** FR-11 (per-product lifecycle), FR-12 (learning), SR-1 (product binding).

### 15.2 Retain, amend or re-baseline?

**Amend Phase-02 by ADR** in the three places of §9. Do not re-baseline.

**Rule to add (C-3 of [1730]):** a new mechanism starts from a context's contract.
- This would have placed the classifier in BC-3.
- It would have placed LCOM4 behind BC-4's advisory contract.
- It would have prevented three LCOM4 implementations.

### 15.3 The Knowledge Package contract, specified before any build (answers the Principal's questions)

| Question | Answer from the evidence | Status |
|---|---|---|
| What is a package? | a **selection** (manifest) of `knowledge_id`s plus code/test refs for a *kind of task*, not a copy | VERIFIED format (`implement-aggregate.yaml`) |
| Who owns its contents? | the referenced knowledge stays with its owner (product or EKP); BC-1 owns the **manifest** | SOURCE-DECLARED (Phase-02 BC-1) |
| What does it guarantee? | every id resolves; status and authority shown; no superseded item silently included | proposed (FR-4) |
| Snapshot or projection? | **projection, resolved at use time**, so freshness comes from the source, not the package | proposed |
| Relevance | by task kind and touched bounded context (FR-1) | proposed |
| Conflicts | shown, never resolved by the platform; the agent stops and asks (FR-13) | proposed |
| Freshness | `KnowledgeSuperseded` → package flagged (knowledge-lint can check that referenced ids exist) | partly existing (lint) |
| Incomplete or unavailable | the agent proceeds with discovery and **says so in the plan** | proposed |
| Effectiveness | MS-1 | proposed |

## 16. Actual engineering-agent flow

As [1730] §16 [VERIFIED]. **Failure points, mapped to requirements:**

| Stage | What happens | Requirement not met |
|---|---|---|
| Knowledge acquisition | rediscovery | FR-2, FR-3 |
| Authority and freshness | invisible | FR-4 |
| Path | instruction only, unvalidated | FR-5 |
| Step order | discipline only | FR-6 |
| Verification record | none | FR-7 |
| Gates | CI idle | FR-8 |
| Measurements | not delivered | FR-10 |
| Product knowledge growth | ad hoc | FR-11 |
| Learning | none | FR-12 |

## 17. Architecture-to-implementation comparison

As [1730] §18 [VERIFIED], plus:
- **three LCOM4 implementations** (NFR-2);
- **a tracked Python bytecode file** `scripts/observations/__pycache__/lcom4_collector.cpython-313.pyc` (hygiene; observation only).

## 18. Operational assessment

As [1700] §12 and EKS-76 [VERIFIED]. Unchanged since: CI idle, bootstrap truncated, packages undelivered, classifier instructed (EKS-77) but unobserved.

## 19. Requirements traceability

| Req | Context | Existing implementation | Evidence | Status |
|---|---|---|---|---|
| FR-1 | BC-2/BC-3 | classifier lists paths; no context identification | EKS-77 | **partial** |
| FR-2 | BC-1→BC-2 | packages (2, stale); `inject-context.sh` | [1730] | **not met** |
| FR-3 | BC-1/BC-2 | `CLAUDE.md`; edit-time hooks | EKS-76 | **partial** |
| FR-4 | BC-1 | knowledge-lint (ids, authority) | `package.json`, CI workflow | **partial** (not applied to delivery) |
| FR-5 | BC-3 | classifier + EKS-77 instruction | REQ-03 done | **partial** (unvalidated) |
| FR-6 | BC-3 | none | code search | **not met** |
| FR-7 | BC-4 | test output; observation JSONL | — | **not met** as designed |
| FR-8 | BC-4 | CI workflows | last push 2026-11-16 | **not met** (operationally) |
| FR-9 | BC-5 | fresh reviewers | today | **met (manual)** |
| FR-10 | BC-4/BC-6 | LCOM4 ×3, not delivered | EKS-74 | **not met** |
| FR-11 | BC-1 + product | `pks/engineering-path/` (risk rules only) | R-101 | **partial** |
| FR-12 | (BC-4) | 1 outcome | observations | **not met** |
| FR-13 | Human Authority | CLAUDE.md; practice | today | **met** |
| Earlier REQ-01…14 (harness plan) | BC-1/BC-3 | engineering-path package | plan rev 3 | mostly done; they serve FR-5 only |

## 20. Review of existing gap reports

| Earlier finding | Re-classified as | Requirement |
|---|---|---|
| EG-1 / AG-1 names | **language gap** (§11), secondary to requirements | — |
| EG-2 / AG-1 purpose | **requirements conflict** (SR-1 vs AIP-02) | SR-1 |
| EG-3 / OG-2 / AG-2 knowledge flow | **the central knowledge-flow gap** | FR-2, FR-4 |
| EG-4 divergence | **governance gap** (no "start from contract" rule) | NFR-2 |
| EG-5 / AG-4 CI | **operational gap** | FR-8 |
| OG-1 / EKS-77 | instruction-level substitute | FR-5 (unvalidated) |
| EG-8 / EKS-74 LCOM4 | **measurement gap + duplication** | FR-10, NFR-2 |
| EG-7 learning | **domain-model gap** | FR-12 |
| EKS-73 | supports FR-2's acceptance measure | FR-2 |
| EKS-75 | resolved | FR-5 correctness |
| OG-3, OG-4, AG-6, AG-7 | symptoms or decisions; no requirement depends on them now | — |

## 21. Evidence-based gap register (validated)

| ID | Gap | Requirement | Kind | Impact | Confidence |
|---|---|---|---|---|---|
| **VG-1** | product and method knowledge not delivered at plan time, with authority and freshness | FR-2, FR-3, FR-4, SR-3 | knowledge flow | rediscovery; governing decisions missed; the Principal re-supplies context | high |
| **VG-2** | product independence conflicts with AIP-02 | SR-1, NFR-6 | requirements conflict | SR-1 unattainable under the accepted ADR | high |
| **VG-3** | gates not running per change | FR-8 | operational | verification off for 11 days | high |
| **VG-4** | mandatory path only at instruction level; step order not enforceable | FR-5, FR-6, SR-5 | implementation | compliance depends on the agent | high |
| **VG-5** | measurements not delivered; LCOM4 ×3 | FR-10, NFR-2, SR-4 | measurement + duplication | the Principal's LCOM4 complaint stands | high |
| **VG-6** | per-product knowledge lifecycle undefined | FR-11, SR-2 | domain model | "PKS first" not operational | high |
| **VG-7** | session context too large | NFR-3 | operational | violates SC-5; buries the useful 2 KB | high |
| **VG-8** | no learning from outcomes | FR-12 | domain model | the system does not improve | medium |
| **VG-9** | names overloaded | — | language | decisions lack a fixed subject | high |

## 22. Candidate solution space

| Gap | Reuse | Smallest intervention | Alternatives (rejected why) | New mechanism? | Validation |
|---|---|---|---|---|---|
| VG-1 | BC-1 packages, knowledge-lint, BC-2 bootstrap hook | specify the package contract (§15.3); refresh **one** package (Membership); a **Python package resolver** (projection, freshness flags); the bootstrap names the task's package | context cards (same concept, not designed); a bigger injection (volume ≠ assembly); instructions only (cannot carry content) | **yes, small** | MS-1 on a replay and a real task |
| VG-2 | R-101 | an ADR amending or confirming AIP-02 | — | no | an accepted ADR |
| VG-3 | CI workflows | **after checking branch, remote, pending commits and concurrent work**, the Principal pushes | local-only gates (weaker) | no | a CI run on HEAD |
| VG-4 | classifier, EKS-77 | validate EKS-77 (MS-2) **before** any advisory or blocking step | enforcement first (hides non-use) | no, for now | MS-2 |
| VG-5 | one LCOM4 implementation; Tier-3 design | choose one implementation (Python, per SR-6); deliver it as an advisory with grounds at plan time, **through the VG-1 path** | a separate hook (another channel) | small, after VG-1 | the advisory is seen at plan time |
| VG-6 | `pks/engineering-path/` pattern; BC-6 → ADR → BC-1 promotion | define the per-product knowledge lifecycle in the AIP-02 amendment ADR | — | no (decision) | a new change's decision reachable via FR-2 |
| VG-7 | `CONTEXT-ARCHIVE` precedent | archive the bulk of MEMORY/CONTEXT; keep one short current file | — | no | SC-5 met |
| VG-8 | observation records | defer | — | later | — |
| VG-9 | §11 glossary | adopt the glossary with DEC-2 | — | no | — |

## 23. Dependencies and sequencing

```
DEC-1 requirements ──► DEC-2 (AIP-02 / names / lifecycle ADR) ──► VG-1 build (package contract → resolver → bootstrap)
                                                                    └─► VG-5 (LCOM4 via the same path)
VG-3 push (after a branch check) ─ independent ─ any time
VG-4 EKS-77 validation (MS-2) ──── independent ─ next product change in a new session
VG-7 context archive ───────────── independent ─ small
```

## 24. Unresolved questions

- Does the Principal accept SR-1…SR-9 as stated, and the derived FR/NFR?
- Which products besides PublicDigit, if any, and when (SR-1)?
- Who maintains packages in practice (BC-1's owner is "the platform"; nobody since June)?
- Is the CI pause deliberate?
- Where does learning live (VG-8)?

## 25. Principal decisions required

1. **DEC-1: approve or amend the requirements** (§4–§8: SR-1…SR-9, FR-1…FR-13, NFR-1…NFR-7, MS-1…MS-5). *This is the missing foundation; everything else derives from it.*
2. **DEC-2: one ADR** that:
   - (a) amends or confirms AIP-02 (product independence);
   - (b) defines the per-product knowledge lifecycle ("PKS first");
   - (c) adopts the glossary of §11, including whether "EKS" is the platform's name;
   - (d) adds the rule "new mechanisms start from a context contract".
3. **DEC-3:** the first slice serves **FR-2** (knowledge at plan time), starting with the package contract of §15.3. Or the Principal names another requirement.
4. **Operational, separate:** check the branch state, then decide the push (VG-3).

## 26. Recommended next step

**DEC-1 only:** the Principal reviews the requirement tables (§4–§8) and approves, amends or rejects each row.
- It is a decision, not a build or another investigation.
- With approved requirements, every later slice can be stated as *which requirement it satisfies, and how MS-n will show it*. That is the "capability, not stories" management the Principal asked for.
