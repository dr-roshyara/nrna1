# KnowledgeOS Corpus Study Rulebook

Working protocol — Rules 1–31 | Version 3.9 (one artefact model, stated once: Rules 9, 10, 11, 26.3, 26.7, 28.1, 28.4; three files per source, Rules 11 and 26.7; source discovery and knowledge extraction, Rules 20.0, 23.7, 26.6; the Principal saves ChatGPT's output, Rule 26.1; dependency gate, Rule 20.0; the original file, one source at a time, D-07 to D-09; Rules 1–16 of version 2 unchanged; operational Rules 17–31; Rules 20–28 and 31.2 revised in v3.1; Rules 19 and 31.8 in v3.2)

> **Document control (RPA note, not part of the rulebook text).**
> - **Version 3.9, 2026-12-02.** From ChatGPT's evaluation of v3.8 (its P0, with the RPA's additions). The Principal: "analyse what chatgpt wrote and follow prompt instructions and suggestions if you agree".
>   - **One artefact model:** Rule 11 maps each logical artefact to its file; Rules 9, 10, 26.3, 26.7, 28.1, 28.4 and Appendix A now agree with it. No new obligation except Rule 9's check that a saved file is the expected one (evidence: R0210).
>   - Sub-rules 23.6/23.7 and 26.4–26.6 put in numeric order; no text changed.
>   - **Primary objective and duties** (the Principal's second instruction, same day; D-21): knowledge extraction is stated as the primary objective of corpus study, as ChatGPT's primary duty and as the RPA's corresponding duty (Rule 9). No duty is removed.
>   - **The RPA's three responsibilities** (the Principal's third instruction, same day; D-22): researcher, independent verifier and overall reviewer (Rule 9). New field: the RPA recommendation (Rule 28.2a), a column in `index/research-index.md`.
>   - **ChatGPT's v3.8 recommendations** (fourth instruction, same day; D-23): Rule 3 role name; Rule 20.0 unstudied dependencies; Rule 25.1 items 8–9; Rule 27.5 kind of finding; Rule 27.6 blind reconstruction test; Rule 31.7 failure cases. README and the deep-study instruction use the new role name.
>   - Checked by `tools/check_rules.py`. Version 3.8 is in `index/history/`. The disposition of every point is in `index/rulebook-v3.8-review-disposition.md`. See D-20.
> - **Version 3.8, 2026-11-28.** From ChatGPT's correction prompt: a README, index or manifest is the **entry point** to its referenced artifacts, not the whole research object.
>   - The RPA locates and reads those artifacts in the repository (Rule 20.0).
>   - Knowledge extraction, not file inventory (Rule 26.6).
>   - Locators for multi-artifact sources (Rule 23.7).
>   - The C4 README (S0081) is the compliance test.
>   - Version 3.7 is in `index/history/`. See D-13.
> - **Version 3.7, 2026-11-28.** **Two files per source:** `Snnnn-chatgpt.md` (ChatGPT's analysis) and `Rnnnn.md` (the RPA's own work: verification, record details, Corpus References). **No separate verification file, and no restating of ChatGPT's analysis.** The difference is found by comparing the two files. See D-12.
> - **Version 3.6, 2026-11-28.** Rule 26.1: the RPA creates `research/Rnnnn/Snnnn-chatgpt.md`; the Principal saves ChatGPT's output in it and says "continue". The RPA no longer saves, fingerprints or mechanically re-checks that output. See D-11.
> - **Version 3.7, also:** Rules 26.1, 26.2, 26.4, 27.2, 27.4 and 28.4 and Appendix A now describe the two files per source.
> - **Version 3.5, 2026-11-28.** The new Rule 20.0 adds a source dependency gate, from ChatGPT's own failure analysis: it studied a README without the four diagrams that carry its substance. Rule 20.2 gains item 7. Version 3.4 is in `index/history/`. See D-10.
> - **Version 3.4, 2026-11-28.**
>   - The Principal (verbatim): "update all prompt and everything yourself …/batches/CORPUS-ALLOWED.tsv is the source of ids and file name", after "chatgpt has only webbased access. so we must upload the orgianl file …".
>   - **No copies:** the Principal uploads the **original file** to ChatGPT, and the RPA verifies against the original file.
>   - Rules 17.3, 18.2, 19.4, 20.1, 20.2, 20.5, 20.6, 23.1, 27.4 and Appendix A are updated accordingly; no other rule changed.
>   - Version 3.3 is kept at `index/history/Rules-v3.3-20261128.md`. See `index/decisions.md` D-08, D-09.
> - **Version 3.3, 2026-11-28.**
>   - The Principal (verbatim): "we must follow the source.", "remove BATCH001 we dont need that", "keep …/batches/CORPUS-ALLOWED.tsv ias orginal source of source id".
>   - **Packaging is one source at a time (Rule 19.4).** Rule 1's multi-source batch is not used: it is a "normally" provision, and the Principal directs otherwise.
>   - **The original source-ID list is `batches/CORPUS-ALLOWED.tsv`.**
>   - Rules 17.1, 19, 20 and 23.1 are updated accordingly; no other rule changed. Version 3.2 is kept at `index/history/Rules-v3.2-20261128.md`. See `index/decisions.md` D-07.
> - **Version 3.2, 2026-11-28.** The Principal (verbatim): "one thing we dont have  the batch file starting form S0001 but the notation is random. so R and K notation is also random  same as S." (with ChatGPT's lineage proposal).
>   - **Rule 19:** the study order follows the allowed list's own chronological order, not source-ID order.
>   - **New Rule 31.8:** the K number follows its founding lineage (S0042 → R0042 → K0042), with a cardinality rule.
>   - Version 3.1 is kept at `index/history/Rules-v3.1-20261128.md`. See `index/decisions.md` D-06.
> - **Version 3.1, 2026-11-28.**
>   - The Principal (verbatim): "read …/brainstorming/update_rules.md and update the rules". That file is ChatGPT's review of v3 and of the instruction v2.
>   - **Rules 20–28 revised; Rule 31.2 clarified.** All other rules unchanged.
>   - The disposition of the review's 27 points, and the RPA's refinements RF-1 to RF-4, are in `index/rulebook-v3.1-review-disposition.md`.
>   - Version 3 is kept at `index/history/Rules-v3-20261128.md` (sha256 `bca79fdb…`).
> - **Version 3, 2026-11-28.**
>   - The Principal (verbatim): "read analyse and update the rule book", with ChatGPT's gap analysis (round 2, G-01 to G-25).
>   - Rules 1–16 are version 2's text, **unchanged**.
>   - **Part VII (Rules 17–30, Protocol A: S → R), Part VIII (Rule 31, Protocol B: R → K) and Appendix A are new.** The RPA drafted them from the gap analysis; the disposition of every gap, and the RPA's refinements DR-1 to DR-9, are in `index/rulebook-v3-gap-disposition.md`.
>   - Version 2 is kept at `index/history/Rules-v2-20261128.md` (sha256 `c289dfcc…`).
>   - **The Principal may strike or amend any new rule.**
> - **Version 2 (the history below still applies):**
> - Revised version, provided by the Principal on 2026-11-28 with the instruction "read and update accordingly".
> - It supersedes the first version, kept unchanged at `_archive/2026-11-28-pre-rulebook-v2/00_workspace_management/history/Rules-v1-20261128-superseded.md` (sha256 `61fbfa7f…`).
> - The text below is the Principal's, persisted as given, with one exception: the Rule 16 lifecycle diagram arrived as unreadable style code, so it is reconstructed as text from the node labels it contained.
> - **Status: IN FORCE for this workspace.** The Principal, 2026-11-28 (verbatim): "yes, in force; archive old contents; follow your recommendations".
> - **One RPA change, under that instruction:** the heading read "Rules 1–14", but the text has Rules 1–16; it now reads "Rules 1–16". No rule text was changed.
> - Decisions on the open points (layout, work across sources, batches in git, missing metadata) are in `index/decisions.md`.

This rulebook defines how KnowledgeOS corpus sources are packaged, studied, researched, independently verified, challenged, persisted and progressively transformed into refined topic-oriented knowledge.

**Fundamental principle: Source preservation → Deep research → Independent verification → Adversarial review → Refined knowledge development.**

**Primary objective** *(v3.9)*. The primary objective of every corpus study is to discover, understand, reconstruct and preserve the knowledge contained in the original source. Summarisation, documentation, verification and critique serve that objective and never replace it; verification and adversarial review remain required (Rules 10, 12).

# Part I — Corpus and Research Units

## Rule 1 — Source Batch Creation and Packaging

Claude Code CLI prepares corpus batches for study.

- Normally, batches should contain approximately 2,000–3,000 lines.
- A batch is a packaging and transport unit, not a research unit.
- Preserve source identity, source ordering, original paths and content integrity.
- Source boundaries must remain identifiable.
- If an individual source/document exceeds 3,000 lines, it remains a single source and must not be split solely to satisfy the batch size.
- Batch preparation must not modify the original source content.

**A batch does not define the unit of research. An individual source/document defines the unit of research.**

## Rule 2 — Source Identity (S-Series)

Every original corpus source must have a stable source identity.

- `S0001`, `S0002`, `S0003`, etc.
- Each source identity refers to one identifiable source/document.
- Source identity must remain stable.
- Original source metadata, location, title, author, date and other available provenance must be retained.
- A source must not be silently replaced, merged or modified during research.

The S-series represents the original corpus, not derived research or refined knowledge.

# Part II — Deep Source Research

## Rule 3 — Source-by-Source Deep Study

ChatGPT acts as the **researcher and research reviewer**, with DDD architecture expertise. *(v3.9: the word "Principal" is reserved for the Principal's authority, D-23.)*

- Study one source at a time.
- Read the source in its original order.
- Deeply analyse the source before proceeding to the next source.
- Do not treat a batch as a single research object.
- Do not prematurely synthesise findings from sources that have not yet been studied.
- Retain research questions that require later sources, without silently importing later knowledge into earlier source analysis.

The study must examine relevant aspects of the source, including:

- Problem and context.
- Actors, needs and motivations.
- Concepts and terminology.
- Definitions.
- Claims and principles.
- Reasoning and derivation.
- Relationships between concepts.
- Theory and explanatory models.
- Assumptions and constraints.
- Trade-offs and limitations.
- Evidence and validation.
- Architecture and systems thinking.
- Evolution of ideas and contradictions.
- Uncertainty and incomplete information.
- Open research questions.
- Potential KnowledgeOS implications.

The analysis must adapt to the actual source. Not every source will contain every dimension.

## Rule 4 — Source Fidelity and Analytical Discipline

The research must distinguish:

1. What the source explicitly states.
2. What the source demonstrates or provides evidence for.
3. What can reasonably be derived from the source.
4. What is the researcher's interpretation.
5. What remains unclear or uncertain.
6. What requires further investigation.

Sources may be:

- Incomplete.
- Interim.
- Context-dependent.
- Superseded.
- Contradictory.
- Part of a larger intellectual or technical development.
- Dependent on other documents.

The researcher must not automatically treat the source as complete, authoritative or universally applicable.

Absence of information is not automatically a defect.

## Rule 5 — Research Analysis Dimensions

The deep study should reconstruct knowledge rather than merely summarise content.

Where relevant, research must explore:

### A. Problem reconstruction

What problem is the author attempting to solve, and why?

### B. Conceptual reconstruction

What concepts, definitions, models and relationships form the intellectual structure?

### C. Reasoning reconstruction

How does the author arrive at their claims, principles and conclusions?

### D. Theory reconstruction

What explanatory model, underlying theory, assumptions and propositions are present?

### E. Architecture reconstruction

Where applicable, reconstruct:

- Capabilities and responsibilities.
- Systems and components.
- Boundaries.
- Bounded contexts.
- Relationships.
- Aggregates, entities and value objects.
- Events.
- Ports, adapters and layers.
- Invariants.
- Architectural constraints.
- Design decisions and rationale.

Architecture must be explained, not merely enumerated.

### F. Critical reconstruction

Identify strengths, weaknesses, assumptions, limitations, alternative interpretations, contradictions and areas requiring further research.

### G. Knowledge derivation

Identify potential knowledge contributions without prematurely deciding where they belong in the K-series.

## Rule 6 — External and Independent Knowledge

ChatGPT may use knowledge outside the corpus when it materially improves the research.

This includes:

- Independent theoretical knowledge.
- Academic research.
- Standards.
- Technical documentation.
- Industry practice.
- Alternative models and theories.
- Counterarguments.
- Validation of source claims.
- Identification of outdated or questionable assumptions.
- Improved approaches and potential implications.

Three evidence layers must remain distinguishable:

| Layer | Meaning |
|---|---|
| **A — Corpus Evidence** | Evidence and claims grounded in the original corpus source |
| **B — Research Analysis** | Researcher's interpretation, reasoning, derivation, critique and hypotheses |
| **C — External Research** | Independently sourced publications, standards, documentation and external evidence |

Substantive external claims must be traceable to their sources where external research is undertaken.

External knowledge must not silently replace the source's position.

External research, analysis and recommendations are not KnowledgeOS decisions.

# Part III — Research Record (R-Series)

## Rule 7 — Research Record Identity and Purpose

Each source receives a source-specific research record.

Examples:

- `S0001` → `R0001`
- `S0002` → `R0002`
- `S0003` → `R0003`

**R0001 is the deep research record of S0001.**

The R-series represents research artefacts, not topic knowledge artefacts.

The research record must preserve the intellectual and analytical work performed on the individual source.

It is not merely:

- A short summary.
- A chapter summary.
- A collection of quotations.
- An extraction of bullet points.
- A topic document.
- A ratified theory.
- A decision record.

## Rule 8 — R-Series Research Record Creation

R0001 should be created after the source has been deeply studied and the research analysis is sufficiently developed to be documented.

The research record should be structured according to the knowledge actually found in the source.

Possible sections include:

1. Research Record Identity.
2. Source Identity and Provenance.
3. Research Overview.
4. Problem and Context.
5. Concepts and Definitions.
6. Claims and Principles.
7. Reasoning and Derivation.
8. Theory and Explanatory Models.
9. Architecture and Systems.
10. Evidence and Validation.
11. Assumptions, Constraints and Trade-offs.
12. Critical Analysis.
13. Independent Knowledge and External Research.
14. Uncertainty and Open Questions.
15. KnowledgeOS Implications.
16. Potential Knowledge Derivations.
17. Corpus References.
18. Research Conclusion.

These are logical possibilities, not mandatory sections.

R-series documents must:

- Preserve substantive research findings.
- Preserve reasoning and derivation.
- Preserve distinctions and definitions.
- Preserve evidence and provenance.
- Preserve criticism and limitations.
- Preserve uncertainty and disagreements.
- Preserve open research questions.
- Preserve potential implications and recommendations.
- Avoid inventing content to populate empty sections.
- Avoid changing the source's meaning to fit a template.

The structure may be refined or reorganised as appropriate.

## Rule 9 — Research Persistence Agent (RPA)

The user designates Claude Code CLI as the Research Persistence Agent (RPA).

### ChatGPT responsibilities

ChatGPT acts as research and analytical partner.

**Primary duty** *(v3.9)*: to study the source deeply and reconstruct its knowledge (concepts, theory, models, relationships, assumptions, boundaries, implications), keeping the author's contribution apart from its own interpretation. It produces the first comprehensive account. The duties below serve this one:

- Deep source study.
- Reconstruction of knowledge.
- Research and interpretation.
- Critical analysis.
- Theory reconstruction.
- External research where useful.
- Architectural analysis.
- Derivation and recommendations.
- Challenge reports.
- Research refinement.

### RPA responsibilities

Claude Code CLI acts as persistence and verification agent.

**Three responsibilities** *(v3.9)*. The RPA is not limited to checking ChatGPT's work:
1. **Researcher:** studies the source and its essential dependencies itself, extracts their knowledge independently and writes the improved, traceable record (Rule 26.6).
2. **Independent verifier:** compares its findings with ChatGPT's account, checks evidence and locators against the source, and names omissions, errors, unsupported claims and disagreements (Rules 10, 27).
3. **Overall reviewer:** after the review update (Rule 26.7), evaluates the whole research outcome (both accounts, the record and the review) for completeness of extraction, methodological compliance, coherence and readiness, and issues a reasoned recommendation (Rule 28.2a).

**Limits.** The overall reviewer is not the Principal: its recommendation decides nothing. The RPA cannot review its own record independently; that record is reviewed by ChatGPT (Rule 26.7), and the recommendation states this limit. The duties below serve these three:

- Provide the files in which the Principal saves ChatGPT's outputs (Rule 26.1), and confirm that each saved file is the one expected: that it concerns the right source or record.
- Preserve research fidelity.
- Maintain provenance.
- Structure research artefacts.
- Validate references and structure.
- Independently verify the research.
- Maintain revisions.
- Maintain traceability.
- Report persistence and validation.
- Evaluate research challenges.
- Update artefacts where justified.

### Principal responsibilities

The Principal (user) retains authority over:

- Research direction.
- Corpus selection.
- Priorities.
- Approval.
- Acceptance.
- Rejection.
- KnowledgeOS decisions.
- Advancement of research and knowledge development.

RPA is not the Principal.

RPA does not have authority to silently change research conclusions, invent evidence, discard disagreements, ratify theories or make KnowledgeOS decisions.

## Rule 10 — RPA Independent AI Verification

RPA must conduct independent AI-based verification of the research artefact.

Verification should examine:

- Source fidelity.
- Accuracy of quotations and references.
- Completeness of analysis.
- Missing or overlooked material.
- Logical consistency.
- Unsupported claims.
- Reasoning and derivation.
- Definitions and terminology.
- Theoretical coherence.
- Architectural plausibility.
- Alternative interpretations.
- Counterarguments.
- Relevant external context.
- Uncertainty and limitations.

RPA records its verification in the R record (`Rnnnn.md`, Rule 26.2), containing, where applicable:

- Confirmed findings.
- Errors.
- Omissions.
- Source fidelity issues.
- Reasoning concerns.
- Alternative interpretations.
- External findings.
- Disagreements.
- Unresolved questions.

**Independent verification must remain independent. RPA must not silently rewrite ChatGPT's research into its own interpretation.**

AI agreement does not constitute acceptance.

## Rule 11 — Preservation of Research, Verification and Provenance

RPA must maintain distinct artefacts and their relationships.

**Logical artefacts and their files** *(v3.9)*:

| Logical artefact | File | Written by | Lifecycle |
|---|---|---|---|
| A. ChatGPT research analysis | `research/Rnnnn/Snnnn-chatgpt.md` | ChatGPT; saved by the Principal | immutable (Rule 26.1) |
| B. RPA verification and C. consolidated record | `research/Rnnnn/Rnnnn.md` | the RPA | versioned (Rule 28.4) |
| D. Source and provenance | the source's row from `batches/CORPUS-ALLOWED.tsv` at the top of `Rnnnn.md`; `index/source-ledger.jsonl` | the RPA | fixed when the source is issued (Rule 20.1) |
| Challenge report (Rule 12) | `research/Rnnnn/Rnnnn-chatgpt-review.md` | ChatGPT; saved by the Principal | immutable (Rule 26.7) |
| Revision report (Rule 13) | the update of `Rnnnn.md`, and the record's row in `index/research-index.md` | the RPA | with the record |
| Stage, verification fields, RPA recommendation, disposition, next action (Rules 28, 30) | the record's row in `index/research-index.md` | the RPA; the disposition in the Principal's words | per row |

Artefacts are kept distinct by origin, not only by file: inside `Rnnnn.md`, the RPA's findings, contributions credited to ChatGPT and points adopted from a review stay identifiable.

### A. ChatGPT Research Analysis

The original research analysis, faithfully persisted.

### B. RPA Independent Verification Report

The separate verification analysis produced by RPA.

### C. Consolidated Research Record

The R-series research record linking the original analysis, verification and revisions.

The consolidated research record must retain the origins and distinctions of contributions.

### D. Source and Provenance Record

The original source identity, location, metadata, reference information and traceability.

The research record must remain auditable.

Disagreements must not be silently resolved through merging.

## Rule 12 — Principal-Led Adversarial Research Review

After the RPA persists the research and independent verification, the Principal initiates a second-round review by sending the persisted research artefact back to ChatGPT.

ChatGPT acts as an adversarial reviewer, not as the defender of its earlier analysis.

The challenge should examine:

- Completeness.
- Source accuracy.
- Source support.
- Reasoning.
- Definitions.
- Conceptual precision.
- Theory and coherence.
- Boundaries and scope.
- Assumptions.
- Architecture.
- Relationships and invariants.
- External research.
- Alternatives and counterarguments.
- RPA verification quality.
- Uncertainty and open questions.
- Potential knowledge derivations.

ChatGPT produces a separate challenge report containing relevant:

- Issues.
- Omissions.
- Corrections.
- Unsupported claims.
- Objections.
- Alternative interpretations.
- Additional research.
- Architecture concerns.
- Recommendations.
- Unresolved disagreements.

The challenge report must not silently overwrite the existing research record.

## Rule 13 — RPA Challenge Evaluation and Research Revision

RPA evaluates the adversarial challenge against the available source, research, evidence and verification results.

RPA must:

- Evaluate each challenge.
- Determine whether evidence supports it.
- Correct research where justified.
- Incorporate valid omissions or corrections.
- Preserve disagreements.
- Reject challenges where justified, with reasons.
- Maintain traceability from challenge to revision.
- Update the research record.
- Report the revision.

The revision report should identify:

- Changes incorporated.
- Corrections made.
- New content added.
- Challenges rejected and reasons.
- Unresolved disagreements.
- Open questions.
- Revision/version.
- Updated persistence location.

The process may iterate where necessary.

The objective is research quality, not automatic consensus.

# Part IV — Knowledge Development (K-Series)

## Rule 14 — Knowledge Domains and Refined Knowledge Documents (K-Series)

The K-series represents progressive, refined and topic-oriented KnowledgeOS knowledge.

**K-series is not a collection of source summaries. It is a structured knowledge system progressively developed through research.**

### 14.1 — Knowledge domain identity

A K identifier represents a knowledge domain or managed knowledge collection.

Examples:

- `K0001` — Strategic Domain-Driven Design
- `K0002` — Domain Modeling
- `K0003` — Architecture Governance
- `K0004` — Knowledge Engineering

These examples are illustrative. Knowledge domains and their boundaries must emerge from the research and knowledge-development process, rather than being predetermined.

### 14.2 — A knowledge domain is not necessarily one document

A knowledge domain may contain multiple independently maintained topic documents.

For example:

**K0001 — Strategic Domain-Driven Design** (knowledge domain: a managed collection of related knowledge)

Possible topic documents:

- K0001.01 — Domain Discovery
- K0001.02 — Bounded Context Identification
- K0001.03 — Context Mapping
- K0001.04 — Core Domain and Domain Complexity
- K0001.05 — Strategic Design Principles
- K0001.06 — Domain Boundaries and Alignment

This structure is illustrative. Topics, subdivisions and document identities should be established as the knowledge develops. The initial research must not be forced into a predetermined structure.

### 14.3 — Purpose of K documents

K documents are refined knowledge artefacts.

They should:

- Be organised by topic.
- Be coherent and readable.
- Present refined knowledge rather than raw research.
- Synthesise relevant contributions from multiple R records.
- Combine compatible knowledge where justified.
- Preserve distinctions where concepts differ.
- Maintain traceability to research records and original sources.
- Incorporate validated refinements over time.
- Document unresolved questions and limitations where relevant.
- Evolve as additional corpus research and external evidence contribute.

### 14.4 — K documents are not R documents

| R-Series | K-Series |
|---|---|
| Deep study of a specific source | Refined knowledge about a topic |
| Source-specific | Topic-specific |
| Research-oriented | Knowledge-oriented |
| Preserves analytical journey | Presents refined understanding |
| Includes source interpretation and critique | Synthesises relevant contributions |
| Preserves uncertainty and research findings | Maintains knowledge gaps and limitations |
| Research artefact | Evolving knowledge artefact |

### 14.5 — K-series must not be prematurely structured

The complete K-series structure must not be predetermined before the corpus has been studied.

Knowledge domains, subdivisions and document boundaries may emerge through:

- Research.
- Repeated concepts.
- Relationships between concepts.
- Theoretical development.
- Cross-source synthesis.
- Contradictions.
- Knowledge gaps.
- Research findings.
- Principal direction.

The structure may be reorganised when justified, while preserving identity, provenance and evolution.

### 14.6 — Multiple research records may contribute

A K document may receive contributions from multiple R records.

An R record may contribute to multiple K documents.

Not every R record must contribute to a K document.

Research findings must not be automatically consolidated without a justified knowledge-development process.

### 14.7 — Knowledge refinement and provenance

K documents must preserve traceability.

Where substantive knowledge is derived, it must be possible to identify, where applicable:

- Research record(s) that contributed.
- Original source(s).
- External references.
- Relevant derivations.
- Refinements.
- Significant disagreements.
- Limitations.

The K document should not become a flat document in which the origins and evidential basis of its knowledge have been lost.

### 14.8 — Knowledge domain management

A K knowledge domain may maintain supporting artefacts such as:

- Domain index or overview.
- Topic documents.
- Relationship map.
- Source and research provenance.
- Knowledge gaps.
- Evolution history.
- Research status.
- Relevant cross-domain links.

The supporting structure should be proportional to the size and complexity of the domain.

# Part V — Research and Knowledge Governance

## Rule 15 — Corpus References and Research Relationships

Each R research record must include Corpus References where relevant.

References should identify:

- Source ID.
- Source title.
- Repository path or source location.
- Relevant relationship.
- Relationship evidence or rationale, where useful.

Possible relationships include:

- Supports.
- Challenges.
- Contrasts.
- Extends.
- Depends on.
- Clarifies.
- Supersedes.
- Related context.

Relationships must be evidence-based.

References must not be invented, and sources must not be automatically merged.

K documents should maintain corresponding provenance and references to their contributing research records.

## Rule 16 — Review, Acceptance and Authority

The process has three roles.

| Role | Responsibility |
|---|---|
| **ChatGPT** | Deep research, analysis, interpretation, external research, challenge and recommendations |
| **RPA** | Persistence, independent verification, technical validation, revision and traceability |
| **Principal** | Direction, authority, review, acceptance, rejection and decisions |

### Research lifecycle

*(Reconstructed as text from the node labels of the original diagram.)*

```
S — Original Source
  → ChatGPT Deep Research
  → R — Research Record
  → RPA Independent Verification
  → Principal-led Adversarial Review
  → RPA Evaluation and Revision
  → Principal Review and Direction
  → K — Refined Knowledge Development
```

This represents the general workflow. Review or revision may repeat.

**Research verification is not acceptance. Research acceptance is not a KnowledgeOS decision. Knowledge development is not automatically ratification.**

# Part VI — The Complete KnowledgeOS Research Model

## S-Series

**Original corpus**

Source documents remain identifiable and unchanged.

## R-Series

**Source-specific research**

Deep study, reconstruction, interpretation, criticism, verification and research evolution.

## K-Series

**Progressive refined knowledge**

Topic-oriented knowledge domains containing coherent, maintainable knowledge documents, progressively developed through multiple research records.

| Series | What it represents | Example |
|---|---|---|
| S | Original source | S0001 |
| R | Deep research of a source | R0001 |
| K | Evolving knowledge domain | K0001 |
| K document | Coherent topic within a knowledge domain | K0001.01 |

## The governing principle of KnowledgeOS Corpus Study

The original corpus is preserved as source material. Each source is studied deeply and independently, producing a traceable research record. Research is independently verified and adversarially reviewed. Validated research contributions progressively develop refined, coherent, topic-oriented knowledge domains and documents. Research, interpretation, external evidence, knowledge refinement and decisions remain distinguishable, traceable and governed.

*Version 2 closed with: "Status: Revised working rulebook. It should be treated as the current consolidated proposal, pending your formal approval." The Principal then put it in force (D-02); version 3 amends it (D-03).*

---

# Part VII — Protocol A: Corpus Research (S → R) — Operational Rules (version 3)

*These rules make Rules 1–16 executable. Where a rule below is more specific than Rules 1–16, it governs how the earlier rule is carried out; it does not change the earlier rule's intent.*

**Stage map of the whole rulebook:**

| Stage | Rules |
|---|---|
| 1 Source governance | 1, 2, 17, 18, 19 |
| 2 Source study | 3–6, 20–25 |
| 3 R research record | 7–11, 26–28 |
| 4 Adversarial research review | 12, 13, 29 |
| 5 K knowledge development | 14, 31 |
| 6 Research governance | 15, 16, 30, Appendix A |

## Rule 17 — Source Access and Data Handling

1. Only sources on `batches/CORPUS-ALLOWED.tsv`, **the original source-ID list** (D-07), may be studied. Sealed, hold-out, quarantined or otherwise restricted material is never studied, issued or sent anywhere.
2. **The Principal decides** whether a source may be supplied to an external research system, such as ChatGPT, subject to confidentiality, licensing, privacy and any other applicable restriction.
3. Corpus text goes to an external system **only as the original source file, one source at a time, uploaded by the Principal with its source identification line** (Rule 19.4). It is not shared onward. *(v3.4)*
4. Before corpus text is first supplied to an external system, the Principal confirms that system's data-handling settings.
5. External research (Rule 6) never overrides a source-access restriction.
6. The manual-theory lane's book, register and file summaries (`docs/knowledgeos/knowlegeos_manual_theory_20261018/`) are not inputs to this study.

## Rule 18 — Source Identity, Versions and Edge Cases

1. An S identifier refers to **one source instance: the content whose sha256 is recorded on the allowed list.**
2. If the file on disk no longer matches its recorded sha256, the source has a **version question**:
   - it is not issued or studied until the Principal rules;
   - the ruling may be to study the current content under the same S identifier, with the change recorded, or to give it a distinct identity.
3. Multi-part, revised, assembled or multi-author sources keep the default mapping `Sxxxx → Rxxxx`. Any exception is documented in the R record and in `index/decisions.md`.
4. Source identity is never changed for research convenience.

## Rule 19 — Study Order

1. **The Principal determines the study order.** *(revised v3.2)*
   - The default is **the allowed list's own order**: chronological, by recorded date and then by source ID, as `batches/CORPUS-ALLOWED.tsv` lists it. It starts with S0042, not S0001.
   - **"We must follow the source"** (the Principal, D-07): sources are studied in that order, one at a time.
   - **Source IDs are identifiers, not a sequence.** S0001 is not the first source, and the numbers carry no order.
2. The RPA may recommend a sequence and identify dependencies. It does not change the approved sequence without the Principal's direction.
3. Study order confers no authority on a source.
4. **Issuing one source at a time: the original file, no copies** *(v3.3, revised v3.4)*.
   - **`batches/CORPUS-ALLOWED.tsv` is the single source of source IDs and file names** (D-07, D-09).
   - `tools/next_source.py` issues the next source in that list's order, or a named one. It checks the original file's sha256 against the list, records the source in `index/source-ledger.jsonl`, and prints:
     - the **original file's path**, which the Principal uploads to ChatGPT;
     - the **source identification line** `Sxxxx · path · sha256 …`, which the Principal types in the chat.
   - **On the Principal's "next"** (D-15, D-17), in this order:
     1. **Commit the last research folder first.** The RPA commits the previous `research/Rnnnn/` folder, with the index and decision files it changed, as one commit (`docs(knowledgeos): Rnnnn …`, no story applies). Only the workspace is staged; nothing else in the repository.
     2. **Then create the next.** The RPA runs the tool, which creates the empty `Snnnn-chatgpt.md`, and **shows the original corpus file name**: the path to upload.
     - If the last Rnnnn.md is not yet written, the RPA says so and writes it before committing.
   - **No copy of the source is made.** The original file is the transport unit for Rule 1. Multi-source batches are not used unless the Principal directs it.

## Rule 20 — Source Readiness and Completeness Gate *(revised v3.1)*

**20.0 Source discovery and dependency gate: before substantive study** *(new in v3.5; mandatory sequence v3.8)*

**A primary source may be an entry point:** a README, index, manifest or overview. The artifacts it identifies are part of the research object. **Reading the entry point alone is not a source study.**

**Mandatory sequence:**
- **A. Read the primary source** in full: its purpose, subject, claims, concepts, and its explicit and implicit references. No substantive analysis yet.
- **B. Discover the referenced artifacts:** files, paths, diagrams, PlantUML, models, tables, code, specifications, appendices, data, evidence.
- **C. Locate and read them.**
  - **The RPA** resolves each reference by repository inspection: it locates the file, confirms it exists, **reads its actual content**, and follows further references where they are needed to reconstruct the source.
  - **ChatGPT, which has no repository access,** lists each reference exactly as written and asks the Principal to upload it.
  - A file name or description never substitutes for the file's content.
- **D. Apply the gate (items 1–7 below).**
- **E. Reconstruct the knowledge** from the source and its essential artifacts **before** writing the analysis (Rule 26.6).


1. **Identify** every companion artifact the source refers to or plainly relies on: diagrams, PlantUML files, code, appendices, datasets, linked documents, specifications.
2. **Classify** each one, provisionally:
   - **essential:** needed to reconstruct the source's principal contribution, claims, model, architecture or evidence;
   - **supplementary:** useful context, not needed;
   - **reference-only:** mentioned, not needed.

   A dependency that matters but is not studied is recorded as an **open question**, with its reason. Discovery stops at what reconstructing the source requires; it never extends the study to every referenced work. *(v3.9)*

   Being stored separately does not make an artifact supplementary.
3. **Locate** each essential artifact:
   - **on `batches/CORPUS-ALLOWED.tsv`:** it is a corpus source with its own S identifier;
   - **not on the list:** it needs the Principal's decision before it can be supplied (Rule 17.1).
4. **If an essential artifact is missing, do not begin the substantive analysis.** Never infer its content from a file name, caption or description. Ask the Principal to supply it, and wait. Alternatively, the Principal may direct a **limited study**; the analysis then states the limit and claims nothing that depends on the missing material.
5. **Supplied essential artifacts are studied with the source.** They are cited with their own identifiers, for example `[S0083 L0012]` for a listed source. **The R record remains the record of the primary source.** A supplied corpus source keeps its own S identifier and its own later R record (Rule 7); its use here is recorded in both. An essential artifact outside the list is cited by its path.
6. **The gate applies at any point, not only at the start.** If an essential dependency is found while reading or analysing, **stop at once and ask the Principal for it.** Do not finish or deliver the analysis around the gap.
7. **Reading the primary file in full does not by itself establish readiness.** Reading coverage, dependency completeness and research completeness are three different things (Rules 20.4, 25).

**20.1 The RPA's mechanical checks, done when the source is issued:**
- the source identity;
- the path and sha256 against the allowed list;
- the line count;
- intact source boundaries;
- any content that may not reach the researcher intact, such as images, embedded binaries, or diagrams given only as code.

These are recorded in `index/source-ledger.jsonl` (Rule 19.4).

**20.2 The researcher's readiness declaration,** at the start of each analysis:
1. the source ID, path and **sha256 as given in the source identification line**: the source instance under Rule 18;
2. the source's extent, in numbered lines;
3. the lines actually read;
4. anything unreadable, missing, truncated or not rendered;
5. the three classifications in 20.4;
6. whether the researcher has seen other corpus material in the same working session (Rule 21.4);
7. **the dependency gate's result (Rule 20.0):** each dependency with its class, whether it was supplied and examined, and whether the study is full or limited. *(v3.5)*

**20.3 Coverage is actual, never inferred.**
- The declaration reflects reading actually performed in this session. It is never inferred from batch metadata, a stated length, an earlier analysis or an assumption.
- No line, section, diagram, table or other content is claimed as read unless it was examined.
- If actual coverage cannot be established reliably, the declaration says "coverage uncertain", and the source is not declared fully read.

**20.4 Three separate classifications:**

| Dimension | Values |
|---|---|
| **Reading coverage** | complete · partial · unable to establish |
| **Source completeness** | apparently complete · known to be incomplete (for example, it says parts are missing or forthcoming) · uncertain |
| **Rendering or access condition** | fully accessible · material limitation (named) · technically impaired |

The dimensions are independent. For example, a source can be fully read, known to be incomplete, and contain one unrendered image.

**20.5 Source boundaries.**
- The source is the uploaded original file, from its first line to its last.
- **Line numbers are the file's own lines,** blank lines included: line N is `LNNNN`.
- Only lines of this file are counted and cited.

**20.6 Partial study is never represented as complete study.** The RPA checks the declaration and the citations against the original file, after confirming its sha256 against the list, and reports any inconsistency. It cannot prove that a model read every line (Rule 27.2).

## Rule 21 — Sequential Study, Non-Textual Content and Source Isolation *(revised v3.1)*

**21.1 Sequential study.** A source that cannot be read in one pass is studied in this order:
1. read it sequentially, in manageable portions, in the original order;
2. develop a provisional understanding, and note emerging concepts, claims, relationships and questions;
3. revisit earlier interpretations when later material changes them;
4. reconcile the whole source before the final analysis.

**21.2 Reconciliation.** The final analysis is produced only after this source-wide reconciliation, and states what it covered. This is a protocol, not a fixed portion size.

**21.3 Non-textual content.**
- Diagrams, tables, figures, code, mathematical notation and similar elements are part of the source where they contribute to its meaning.
- They are examined and reconstructed where accessible. A diagram given as code, such as PlantUML, is read from that code.
- Their content is never inferred from a caption or file name alone.
- If they cannot be examined, the limitation and its effect on the analysis are reported.

**21.4 Source isolation.**
- The research reconstructs the selected source from the material within that source.
- Findings, interpretations or conclusions from other corpus sources, from earlier sessions, or from K documents are **not used to establish what this source means**. The exceptions are where the source itself establishes the relationship, or the Principal authorises cross-source research (an RX record).
- Prior knowledge may shape questions, but it is never silently attributed to the source. Where prior corpus knowledge materially influences the analysis, that influence is declared separately.
- **Corpus study takes place in a working session that has not been given other corpus or workspace material, or one whose exposure is declared** (Rule 20.2, item 6).

## Rule 22 — Claims, Support and Source-First Critique *(revised v3.1)*

**22.1 No upgrading.** A claim must never be upgraded in transcription: "the author argues that X causes Y" must not become "X causes Y".

**22.2 The terms describe aspects of a statement and can coexist:**

| Term | Meaning |
|---|---|
| **Claim** | what the source asserts |
| **Evidence** | what supports or demonstrates the claim, and of what kind: empirical, argument, example, anecdote, citation |
| **Inference** | what follows by reasoning |
| **Assumption** | what is presumed, not established |

They are distinguished where it matters, not tabulated for every claim.

**22.3 Support status**, used where it matters:
- supported by evidence presented in the source;
- supported by reasoning or argument;
- supported by cited evidence not examined in this study;
- evidence insufficient in the source;
- **support not established within the source**;
- contradicted by evidence examined;
- uncertain.

"Not established within the source" does not mean false, or unsupported in the wider literature.

**22.4 Evidence layers, rigorous but readable.**
- Corpus evidence [A], research analysis [B] and external research [C] are distinguished throughout.
- Explicit labels are used where needed to prevent ambiguity, above all for important claims, conclusions, interpretations, critiques and recommendations.
- A paragraph or section that is uniformly of one layer may carry one label. Mixed content is labelled explicitly.

**22.5 Reconstruct before evaluating.**
- The source's contribution is reconstructed on its own terms before it is evaluated.
- Criticism rests on the source, on stated reasoning, or on relevant external evidence.
- A source is never judged merely by whether it fits current KnowledgeOS preferences, current architectural practice, or the researcher's preferred framework.

## Rule 23 — Evidence Locators *(revised v3.1)*

**23.1 Every substantive source-derived finding carries a locator** precise enough for another researcher to check it without rereading the whole source. For corpus sources, the locator is `[Sxxxx Lnnnn]` or `[Sxxxx Lnnnn–Lnnnn]`, line N being line N of the original file.

**23.2 Locator precision.**
- Cite the **smallest practical range** that supports the statement.
- Distributed support is cited as separate ranges.
- A heading line is not cited for a claim made elsewhere.
- Locators are exact: never approximate, inferred or fabricated, and never used to imply support the cited lines do not give.

**23.3 Quotations** are verbatim and in quotation marks.

**23.4 Other sources.** Sources without line structure use the best available locator: page, section, heading, paragraph, figure or table.

**23.5 Proportion.** Locators are proportional to a claim's significance. Artificial citation density is not required.

**23.6 References to other corpus documents.**
- Only relationships the selected source itself evidences are recorded.
- A citation of, or reference to, another document establishes a **citation relationship**, not a substantive one such as "supports" or "depends on".
- Where the referenced document has not been studied, the relationship is recorded as **provisional**, based only on the selected source's description.

**23.7 Multi-artifact sources** *(v3.8)*. When several artifacts form one source set, every locator names the exact artifact and its lines, for example `[S0083 L0016]`. An artifact outside the corpus list is named by its path and lines. A README's description of an artifact is never cited as evidence of that artifact's content.

## Rule 24 — External Research Method *(revised v3.1)*

**24.1 Supplementary.** The primary objective of an R study is to reconstruct its source.
- External research is supplementary and must not displace that reconstruction.
- It is used only where it materially clarifies, validates, challenges, contextualises or extends the analysis, and it stays separately identifiable.
- It is not required for every source.

**24.2 Question-driven and proportionate.**
- External research starts from a stated question.
- Where an important claim is investigated, counterevidence and competing interpretations are considered, not only confirmation.
- No review is called exhaustive unless its scope and method justify it.
- The reliability of a source is distinguished from the content of the claim it makes.

**24.3 Record.** Where external research is undertaken, the analysis records, in proportion:
- the question;
- the sources, with **enough bibliographic or URL information to identify and independently retrieve each one, appropriate to its type** (DOI, edition and page, standard version, institution, retrieval date for web pages);
- their type and credibility;
- the findings and any conflicting evidence;
- the limits of the search, including failed searches;
- how the findings influenced the analysis.

**24.4 Integrity.**
- References, publication details, URLs, findings and citations are never invented. Missing metadata is stated as missing.
- **Where no external research is undertaken, the analysis says so** ("No external research undertaken").
- Model knowledge used without external sources is layer B, not C.

## Rule 25 — Research Completion Assessment *(revised v3.1)*

**25.1 The assessment.** Each analysis ends with a short, proportionate assessment answering:
1. Has the principal contribution been reconstructed?
2. Are the central concepts and reasoning understood?
3. Have the important claims been separated from interpretation?
4. Is the evidence preserved, with locators?
5. Are the material limits identified?
6. Are the important unresolved questions recorded?
7. Are source-access or reading limits still material?
8. *(v3.9)* Have the relationships across its parts been reconstructed: a definition that changes, a limitation that qualifies an earlier claim, a later position that departs from an earlier one?
9. *(v3.9)* Have contributions that do not fit the obvious structure (never stated as a conclusion, or spread across sections) been considered?

**25.2 Completion is not certainty.**
- Completion does not require resolving all uncertainty, validating every claim, agreeing with the source, establishing universal applicability, or doing external research.
- It requires an adequate, transparent and proportionate reconstruction, with material limits and unresolved issues identified.
- If the study is not yet adequate, the assessment says what is missing.

**25.3 No knowledge-development decisions in an R study.**
- The analysis may identify potential knowledge contributions: topics, concepts, principles, questions, relationships.
- It does **not** create, approve, ratify, consolidate or assign any contribution to a K domain or K document. That is Protocol B (Rule 31).

## Rule 26 — RPA Operations: Persistence, Adaptation, Modification *(revised v3.1)*

**26.1 Three operations:**

| Operation | What is permitted |
|---|---|
| **Faithful persistence** *(v3.6)* | The RPA creates the empty file `research/Rnnnn/Snnnn-chatgpt.md` when the source is issued. **The Principal saves ChatGPT's output in it and says "continue".** The RPA does not re-save, fingerprint or mechanically check the output. The file is **immutable** from then on: never edited, corrected or overwritten |
| **Structural adaptation** | organising and formatting the RPA's own file (`Rnnnn.md`) without changing its substantive meaning. Every material adaptation is listed in the record |
| **Intellectual modification** | changing an interpretation, reasoning, conclusion or substantive claim. **Only through an explicit revision** under Rules 13, 28 and 29, with provenance and rationale |

**26.2 Fixed sequence. No step corrects an earlier one silently.**
- **A. Original analysis:** saved by the Principal in `Snnnn-chatgpt.md`; immutable.
- **B + C. The RPA's file (`Rnnnn.md`)** *(v3.7)*: the RPA's independent verification, the record details and the Corpus References, in one file. It does not restate A. Corrections appear as findings, never as edits to A.

All three precede the adversarial review.

**26.3 The R record (`Rnnnn.md`) is the RPA's own file** *(v3.7)*. It holds the RPA's verification, the source identity and the Corpus References; the stage and the Principal's disposition are kept in `index/research-index.md` (Rule 11). **It does not restate ChatGPT's analysis**; the two files are compared for differences. It also:
- never changes ChatGPT's file;
- keeps its findings short: only those that matter;
- identifies every change between its own versions.

**26.4 Voice.** The RPA's own findings appear only in `Rnnnn.md`, in its own words (Rule 11).

**26.5 Keep it simple (KISS)** *(the Principal, 2026-11-28)*. `Rnnnn.md` is **plain and free of administration**. Its length follows the knowledge, not the procedure:
- **on top, only the source's row from `batches/CORPUS-ALLOWED.tsv`, as a two-column table** (Field | Value: date, source_id, path, sha256, disk);
- **the extracted knowledge and what the RPA found**, in plain words, the most important first;
- related corpus sources.

No method descriptions, fingerprints, rule citations or verification procedure.

**26.6 The RPA is a knowledge extractor** *(the Principal, 2026-11-28)*. The RPA reads the source **and its essential dependencies** itself, and writes in `Rnnnn.md` **the knowledge they establish**:
- theory, derivations, architecture;
- contradictions and gaps;
- answers to the open questions.

It does not merely describe where things are. Dependencies outside the corpus list are read when the Principal directs.

**Knowledge, not inventory** *(v3.8)*.
- The output answers what the source and its artifacts **communicate**. Adapted to the source, for example:
  - the problem addressed and the central concepts;
  - the model and its elements: systems, containers, components, responsibilities;
  - interactions, boundaries, dependencies, interfaces and contracts;
  - constraints, assumptions and mechanisms;
  - reasoning, trade-offs and evidence;
  - inconsistencies across artifacts;
  - **what is proposed rather than accepted;**
  - open questions.
- **Unacceptable as the substance of an analysis:** that files exist, where they are, what a README says they are, or which C4 level each one is. That is inventory. It may appear only as a short traceability section.
- **Proposal status is preserved.** A proposal is never presented as an accepted decision.

- No architectural template is forced on a non-architectural source.

**Compliance test (C4 README, S0081):**
1. read the README;
2. detect its four PlantUML files;
3. locate and read their actual source (S0083–S0086);
4. reconstruct the architecture from the diagram content, keeping the four views distinct;
5. extract the responsibilities, relationships, boundaries, flows, constraints and assumptions;
6. keep the proposal status (S0081 L0003);
7. cite exact artifact and line locators.

**Two inputs, one optimised record** *(the Principal, 2026-11-28)*.
- The RPA reads **both** ChatGPT's analysis (`Snnnn-chatgpt.md`) and the original source with its dependencies.
- It extracts the **optimised knowledge from both**: whatever is best from either, credited to its origin.
- **Where ChatGPT is wrong, or misses part or all of the extraction, the RPA warns** in a closing section of `Rnnnn.md`.
- **Safeguards** (from ChatGPT's review of R0066):
  1. both inputs are examined in full, never through summaries;
  2. dependency discovery for the original source stays mandatory (Rule 20.0);
  3. every extracted claim stays traceable to its origin;
  4. contradictions are surfaced, never silently reconciled;
  5. the record keeps apart source claims, ChatGPT's analysis, the RPA's interpretation, repository evidence and open questions.
- **The sources table classifies every dependency** (essential, supplementary or reference-only, with a reason) **and states its inspection depth:** read in full, existence only, or not read. **No conclusion goes beyond what its inspection depth supports;** an existence check proves existence, not behaviour.

**How the record is written** *(the Principal, 2026-11-28)*:
- the RPA reads the dependency documents with care and imagination, understands the theory they make up together, and **writes it as one coherent account in its own words**: the problem, the model, the laws, what follows, the architecture, the contradictions, the open questions;
- its own interpretations are marked;
- **the sources go at the end** as a numbered table (number, source, path, how much was read), cited inline only by their numbers.

**The RPA's tasks, in order:**
1. **Analyse the content** of the source and of every essential dependency: diagrams, models, code, configuration.
2. **Verify every model and diagram:** against its own notation (for example, C4 levels and element types), against the other views, and against the text.
3. **Optimise them:** write corrected or improved versions (for example, revised PlantUML), each marked **RPA proposal**. The source is never changed.
4. **Put all of it as content in `Rnnnn.md`:** the extracted theory and architecture, the verification findings, and the optimised models.

**26.7 ChatGPT's review of the record** *(the Principal, 2026-11-28; D-18)*. Each source now has three files: `Snnnn-chatgpt.md` (ChatGPT's analysis), `Rnnnn.md` (the RPA's record) and `Rnnnn-chatgpt-review.md` (ChatGPT's review of the record).
1. **After writing `Rnnnn.md`,** the RPA creates the empty `research/Rnnnn/Rnnnn-chatgpt-review.md` and shows its path.
2. The Principal has ChatGPT review `Rnnnn.md`, saves the review in that file, and writes **"review"**.
3. **On "review",** the RPA reads the review, checks each point against the sources, and updates `Rnnnn.md`:
   - an accepted point is worked into the record, in the RPA's own words;
   - a rejected point is not adopted; the RPA tells the Principal why;
   - the record is not rewritten beyond what the review requires.
4. The review file is ChatGPT's and is never edited by the RPA. The order on "next" (Rule 19.4) is unchanged: the commit follows the review update.
5. *(v3.9)* This review is the record's adversarial review under Rule 12, and the update on "review" is the evaluation and revision under Rule 13. Each point receives a disposition (Rule 29.1); the record's row in `index/research-index.md` states the outcome and names any point rejected.

## Rule 27 — Verification Independence, Target and Severity *(revised v3.1)*

**27.1 Against the source.** The RPA verifies against the source, not only against the analysis. It inspects the cited lines and the surrounding source itself, and assesses:
- whether the important claims are supported;
- whether the interpretation is defensible;
- whether material was omitted;
- whether the conclusions are warranted.

**27.2 Limits.**
- The RPA's independence is of process, not of kind: it is also a language model, and it also persists the record.
- Its verification is never described as human verification or as proof.
- The verification states what the RPA could not inspect. That always includes the fact that it **cannot prove that the researcher actually read every declared line** (Rule 20.6).

**27.3 Severity of each finding, with a reason:**

| Severity | Meaning |
|---|---|
| **Critical** | a failure of integrity, source fidelity or reasoning that affects the validity of the research |
| **Major** | a significant omission, error or weakness that needs correction or further research |
| **Moderate** | a meaningful issue that does not invalidate the research |
| **Minor** | a limited issue with small effect |
| **Observation** | an improvement, an alternative interpretation, or a note |

Severities are justified, not assigned mechanically.

**27.4 The verification in `Rnnnn.md` names its target:**
- the R identifier and the source identifier;
- the source sha256, as on `batches/CORPUS-ALLOWED.tsv`;
- the **artefact verified**: `Snnnn-chatgpt.md`, ChatGPT's analysis as saved by the Principal (no fingerprint is required, D-11);
- the date, the scope and the limits.

**27.5 Kind of finding** *(v3.9)*. Each finding names its kind, beside its severity (27.3), for example *(omission, major)*:

| Kind | Meaning |
|---|---|
| **Source-fidelity defect** | the analysis misrepresents the source |
| **Omission** | relevant source knowledge was not reconstructed |
| **Reasoning defect** | an inference or conclusion is not adequately justified |
| **Research extension** | an additional interpretation or insight not present in the source |
| **Improvement proposal** | a way to make the record clearer or more useful, including an RPA proposal (Rule 26.6) |

**Correction and extension are different operations.** An extension is never reported as a correction of the source's meaning, and a different interpretation is not by itself a defect.

**27.6 Blind reconstruction test** *(v3.9)*. For a source the Principal selects, not for every source:
1. the RPA writes its extraction (Rule 26.6) **before** opening `Snnnn-chatgpt.md`, or a second researcher in a session without the first analysis or other workspace material reconstructs the source;
2. the RPA then compares the two reconstructions: contributions only one found, differing interpretations, possible errors;
3. the record states that the test was blind and how blindness was kept;
4. the Principal decides whether further research or a change of method is warranted.

It tests whether important knowledge can be found independently, which checking an existing analysis cannot show (Rule 27.2).

## Rule 28 — R Record Lifecycle, Verification Status, Principal Disposition and Versions *(revised v3.1)*

**28.1 Stage:** where the record is in the process. It is shown in `index/research-index.md`; the record's header carries only the source's row (Rule 26.5).

| Stage | Meaning |
|---|---|
| **Study in progress** | the source is being read |
| **Analysis produced** | ChatGPT's analysis exists and is ready for persistence |
| **Persisted, verification pending** | the analysis and provenance are saved |
| **Verification complete, challenge pending** | the RPA's verification status is *complete* (28.1a); adversarial review is pending. **This says nothing about what the verification found** |
| **Challenge or revision in progress** | a challenge is being evaluated, or a revision made |
| **Revision complete** | the latest round is closed (Rule 29.3) |

A record may return to an earlier stage when new evidence or review warrants it.

**28.1a Verification status and result:** two further fields, shown beside the stage.

| Field | Values |
|---|---|
| **Verification status** (of the process) | **complete** · **incomplete** (named parts not verified) · **blocked** (required evidence inaccessible) |
| **Verification result** (what was found) | the highest severity found, with a count per severity (Rule 27.3), or "no findings" |

- An incomplete or blocked verification never produces the stage "Verification complete". It records what was verified, what was not and why, whether the record may proceed, and whether the Principal's direction is needed.

**28.2 Principal disposition:** a separate field. It is empty until the Principal decides, and its value is recorded with the Principal's words.

| Disposition | Meaning |
|---|---|
| **Accepted for research purposes** | the record is a satisfactory research artefact |
| **Further research required** | more study is needed |
| **Rejected** | the record is not accepted |
| **Deferred** | the decision is postponed |
| **Approved for knowledge-development consideration** | the record may be **considered as a potential source** of K contributions (Rule 31) |

- **"Approved for knowledge-development consideration" makes a record eligible to be considered.** It admits, approves or incorporates no finding into any K document. Each contribution is still assessed under Rule 31.2, within Principal-approved K development.
- Stage, verification fields and disposition are independent. None sets another.

**28.2a RPA recommendation** *(v3.9)*: a separate field, written by the RPA as overall reviewer (Rule 9) once the review update is done (Rule 26.7).
- It uses the disposition values of 28.2, with one line of reasons and any condition, for example: *Accepted for research purposes; condition: P-x resolved*.
- **It never sets the disposition** and is never presented as one. The Principal may decide differently without giving reasons.
- It is shown in `index/research-index.md`, beside the disposition.

**28.3 Status words carry no more certainty than the evidence.** "Verification complete" means the RPA completed verification under Rule 27, not that the research is true or free of findings.

**28.4 Versions and change control:**
- **Convention:**
  - `Rnnnn.md` **v1** is the RPA's first file, with its verification;
  - **v1.1, v1.2 …** follow a review update (Rule 26.7) that qualifies, narrows or adds to the record's findings;
  - **v2** follows the first material revision: a review point or challenge that reverses or withdraws a finding or conclusion;
  - **vN** follows later revisions.
- Every R record (`Rnnnn.md`), challenge report and revision report has a version number and, where it has changed, a revision log: date, reason, what changed, the related challenge or verification, and the outcome.
- Before a material revision, the current version is copied to `research/Rxxxx/history/Rxxxx-vN.md`.
- ChatGPT's file (`Snnnn-chatgpt.md`, Rule 26.1) is never changed. A later verification is a new version of `Rnnnn.md`, with the old one kept in `history/`.
- Reports name the version they examined. No material revision destroys an earlier state. The RPA's commit of each record (Rule 19.4, D-19) also preserves every committed state; the copy in `history/` is still made before a material revision.

## Rule 29 — Challenge Disposition and Stop Conditions

**29.1 Disposition.** Every challenge in a challenge report receives one, with its reasoning and evidence:
- **accepted**;
- **partially accepted**;
- **rejected**;
- **unresolved**;
- **deferred pending further research**.

**"Unresolved" is a legitimate research outcome.**

**29.2 Unresolved and deferred challenges** remain visible in the R record's open questions until they are settled.

**29.3 Stop conditions.** A review cycle may stop when:
- the material challenges have been evaluated;
- critical and major issues have been addressed or are explicitly retained;
- the remaining disagreements are documented;
- the research limits are understood;
- further review is not reasonably expected to improve the record materially.

**The Principal may direct further review at any time.** The aim is sufficient quality and transparent uncertainty, not AI consensus.

## Rule 30 — Continuity and Handover

1. `index/research-index.md` shows for each R record:
   - its stage, disposition and current version;
   - the open challenges;
   - the next action.
2. When a study or review is interrupted, or spans several sessions, the RPA keeps a short handover note in the record's folder (`research/Rxxxx/handover.md`). It covers:
   - reading coverage;
   - the artefacts produced and their status;
   - pending challenges and revisions;
   - open questions;
   - the Principal's directions;
   - the next action.
3. A new session starts from the index and the handover note, never from memory. **Provisional findings are never treated as final.**

---

# Part VIII — Protocol B: Knowledge Development (R → K) (version 3)

## Rule 31 — K-Series Knowledge Development

*R and K are different intellectual processes. The main risk in R is misreading a source; the main risk in K is false synthesis. This rule sets the governance of K now. The detailed synthesis method is deferred (31.7), per Rule 14.5.*

**31.1 Proposal and approval.**
- ChatGPT or the RPA may **propose** a K domain or topic document. A proposal states:
  - the evidence for the topic: the contributing R records and the repeated concepts, relationships or questions;
  - its intended boundary;
  - what it would exclude.
- **The Principal approves its creation.** Nothing is created in `knowledge/` without that approval.

**31.2 Admission of contributions.** *(clarified v3.1)*
- **Only R records with the disposition "Approved for knowledge-development consideration" may be considered as sources of contributions** (Rule 28.2). That disposition makes a record eligible; it admits no finding by itself.
- Each contribution is assessed for:
  - topic relevance;
  - strength of evidence;
  - provenance;
  - conceptual compatibility;
  - value;
  - conflicts;
  - scope;
  - **its kind: finding, interpretation, hypothesis, recommendation, or established knowledge.**
- Not every finding is admitted. The assessment is recorded.

**31.3 Contradictions and no false consensus.**
- Where material positions conflict, a K document preserves:
  - each position;
  - its evidence, context, assumptions and boundaries;
  - its implications.
- It may conclude that one position is better supported, that both hold in different contexts or at different levels, that the conflict is unresolved, or that more research is needed.
- **It never harmonises a difference away.**

**31.4 K verification.**
- Proportionate to the document's maturity and importance.
- The RPA verifies:
  - fidelity to the contributing R records, and to the sources where needed;
  - correctness of the synthesis;
  - coherence and boundaries;
  - evidence strength;
  - traceability;
  - preservation of contradictions;
  - absence of unsupported generalisation.
- A mature or consequential K document may also receive a Principal-led adversarial review (Rule 12), with dispositions under Rule 29.

**31.5 K status.** Shown at the top of every K domain and K document:
- **proposed**;
- **in development**;
- **initial synthesis**;
- **verified**;
- **Principal-reviewed**;
- **maintained**;
- **superseded**;
- **archived**.

A status never implies more certainty than the evidence.

**31.6 Evolution and change control.**
- A material change records:
  - the triggering research;
  - the contributions involved;
  - what changed, and why;
  - new evidence;
  - superseded conclusions;
  - remaining uncertainty;
  - the version.
- Earlier versions are kept, as in Rule 28.4.
- Domains and topics may be reorganised, merged or split, without losing identity or provenance.

**31.7 Deferred.** The detailed method for constructing a K document and judging synthesis quality is written when the first K proposal exists, and refined from that experience. The Principal approves it.
- *(v3.9)* **Before the first K document is created, its failure cases are written down**, and the method must handle each. They are drawn from R records, for example: one text under two source identifiers, counted once (R0217); testimony mapped to authority (R0220); "system" and "kernel" used interchangeably (R0218); an AI accommodation recorded as a ruling (R0216); agreement within one lineage presented as independent convergence (R0203).
- The minimum per contribution is already set by 31.1–31.4 (provenance, kind, scope, conflicts, the recorded reason for admission or rejection); it is not restated.

**31.8 K identity follows its founding lineage.** *(new in v3.2)*
- **The numbers are lineage keys, not sequences.** S, R and K share the number of the lineage: `S0042` → `R0042` → `K0042`.
- **A K domain takes the number of the R record that founded it.** The founding record is the one whose approved contribution (31.1, 31.2) first justified the domain. If several R records found a domain together, it takes the number of the one earliest in the study order (Rule 19), and the others are recorded as co-founding.
- **Cardinality:**
  - **An R record founds at most one K domain.** Further topics arising from the same record are topic documents within that domain: `K0042.01`, `K0042.02`, …;
  - **an R record may contribute to any number of other K domains.** Such a contribution is recorded in the receiving domain; it does not change that domain's number;
  - **not every source has an R record, and not every R record founds a K domain.** A number shared across S, R and K asserts lineage only when the record exists.
- A K domain stays topic-oriented (Rule 14). Its number records where it began, not that it is limited to one source.
- An exception, such as a domain founded by an RX cross-source record, is documented in `index/decisions.md`. Identifiers are never reassigned for convenience.

---

# Appendix A — Glossary (version 3)

| Term | Meaning |
|---|---|
| **S record** | the identity and provenance of one original source instance (Rules 2, 18) |
| **Batch** | under Rule 1, a transport package of whole sources. **Not used** (D-07): each source travels as its original file (Rule 19.4) |
| **Source identification line** | `Sxxxx · path · sha256 …`, typed with each upload; it identifies the source instance (Rules 18, 19.4) |
| **Research analysis** | ChatGPT's analysis of one source, persisted verbatim (Rules 3–6, 26) |
| **Verification** | the RPA's independent, source-based examination of ChatGPT's analysis, inside `Rnnnn.md` (Rules 10, 27) |
| **R record** | `Rnnnn.md`: the RPA's versioned file for one source (verification, record details, Corpus References); ChatGPT's analysis is the separate `Snnnn-chatgpt.md`, and ChatGPT's review the separate `Rnnnn-chatgpt-review.md` (Rules 7, 11, 26, 28) |
| **RX record** | a cross-source research record, for analysis spanning several sources; it never replaces R records (`index/decisions.md` D-02) |
| **Challenge report** | ChatGPT's adversarial review of a persisted record: `Rnnnn-chatgpt-review.md` (Rules 12, 26.7) |
| **Revision report** | the RPA's disposition of each challenge and the resulting changes: the update of `Rnnnn.md` and its index row (Rules 13, 26.7, 29) |
| **Stage** | where an R record is in the process (Rule 28.1) |
| **Verification status / result** | whether verification was complete, incomplete or blocked / the highest severity found (Rule 28.1a) |
| **Source isolation** | studying a source from its own material, with any outside influence declared (Rule 21.4) |
| **Principal disposition** | the Principal's governed decision on an R record (Rule 28.2) |
| **RPA recommendation** | the RPA's reasoned recommendation on an R record, as overall reviewer; never a disposition (Rules 9, 28.2a) |
| **Knowledge contribution** | a finding from an admitted R record, proposed for a K document (Rule 31.2) |
| **K domain / K document** | a managed knowledge collection / a topic-specific refined knowledge artefact (Rules 14, 31) |
| **Lineage key** | the shared number of S, R and K (`S0042` → `R0042` → `K0042`); an identifier, not an order (Rules 19, 31.8) |
