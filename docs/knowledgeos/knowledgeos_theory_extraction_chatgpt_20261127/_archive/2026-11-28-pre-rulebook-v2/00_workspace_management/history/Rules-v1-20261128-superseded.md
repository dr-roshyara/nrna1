# KnowledgeOS Corpus Study Protocol
## Working Research Method — Rules 1–13

**Status:** Proposed consolidated working protocol, based on Rules 1–13 discussed with the Principal.

**Purpose:** Establish a controlled, iterative and evidence-based research process for studying the KnowledgeOS corpus, developing understanding, documenting findings and progressively building a combined research corpus.

---

## 1. Batch Creation and Source Packaging

### Rule 1 — Claude Code CLI creates batch files

Claude Code CLI is responsible for preparing batch files for the study.

- Each batch should normally contain approximately 2,000–3,000 lines.
- Batch files serve as transport and packaging units, not as research or analysis units.
- Sources must retain their original identity, source ID, filename, path, ordering and line references.
- The batch must preserve the source material accurately and must not silently modify the original content.

### Special rule for oversized documents

If a single source document exceeds 3,000 lines:

- The entire document is treated as one batch.
- It must not be artificially split merely to meet the normal batch size.
- Its source identity and line structure must remain intact.

**Principle:** Batch size determines packaging, not the depth or granularity of research.

---

## 2. Deep Reading and Analysis

### Rule 2 — ChatGPT acts as Principal DDD Architect and research analyst

ChatGPT studies one source/document at a time, sequentially, in the original batch order.

The unit of study is the individual source document, not the entire batch.

ChatGPT must complete the deep reading and analysis of the current source before proceeding to the next source.

The analysis must reconstruct the document's intellectual contribution rather than merely summarise or extract isolated sentences.

### 2.1 Analysis dimensions

ChatGPT investigates the following dimensions where relevant and supported by the source.

#### A. Problem and context
- What problem is being addressed?
- Why does the problem matter?
- What circumstances, context or domain are involved?
- What current situation or limitation is described?

#### B. Actors and needs
- Which actors, stakeholders, roles or systems are involved?
- What needs, goals or responsibilities are identified?
- What interactions or dependencies exist?

#### C. Concepts and definitions
- What concepts are introduced, used or developed?
- How are terms defined?
- What conceptual distinctions are important?
- How do concepts relate to one another?

#### D. Claims, principles and propositions
- What does the author assert, propose, reject or question?
- What principles are introduced?
- What propositions or law candidates are developed?

#### E. Reasoning and derivation
- How does the author arrive at conclusions?
- What arguments and reasoning structures are used?
- What assumptions are required?
- What derivations connect the problem, concepts and conclusions?

#### F. Relationships
- How are concepts, actors, problems, principles, components and processes related?
- What dependencies or interactions are described?
- What relationships are explicit and which are inferred?

#### G. Constraints, assumptions and trade-offs
- What limitations or constraints exist?
- What assumptions are made?
- What trade-offs are acknowledged?
- What dependencies or conditions affect the proposed approach?

#### H. Theory and explanatory models
- What theory, framework, mechanism or explanatory model is developed?
- What does it explain?
- What are its boundaries?
- What is its reasoning structure?

#### I. Architecture
Where architectural content exists, investigate:

- Capabilities
- Bounded contexts
- Context relationships
- Aggregates
- Entities
- Value objects
- Domain events
- Ports and adapters
- Layers
- Components
- Invariants
- Architecture decisions
- Responsibilities and boundaries

#### J. Evidence
- What evidence supports the claims?
- What examples, observations, experiments, experiences or arguments are presented?
- What evidence is missing or weak?

#### K. Evolution, contradictions and uncertainty
- Does the author change or revise a position?
- Are contradictions present?
- Are alternative approaches considered?
- Are unresolved questions identified?
- Is the material incomplete or dependent on other sources?

#### L. Open research
- What remains unexplained?
- What needs further investigation?
- What evidence is missing?
- What dependencies on other documents or research exist?

#### M. Potential KnowledgeOS relevance
- What may be relevant to KnowledgeOS?
- What potential implications exist for its theory, domain, architecture or research?
- What possible recommendations emerge?

Relevance does not automatically mean adoption.

---

## 3. Incomplete Sources and Research Continuity

### Rule 2 — Additional reading principle

A document must not be treated as a complete representation of its subject, theory or intellectual development.

The research process must explicitly account for the possibility that a document:

- Presents only part of a larger argument.
- Explains only one stage in the development of an idea.
- Depends on earlier or later documents.
- Assumes background knowledge not included in the document.
- Introduces concepts without fully explaining them.
- Leaves questions unresolved.
- Contains ideas that are later revised or challenged.
- Reflects an interim position rather than a final position.

### 3.1 Research interpretation

ChatGPT must distinguish:

- What the source explicitly establishes.
- What the source suggests.
- What can reasonably be inferred.
- What remains unclear.
- What requires additional sources.
- What is an interpretation rather than a source statement.

Missing information must not automatically be treated as a defect.

### 3.2 Research continuity

Unresolved questions, missing dependencies and potential connections should be retained as research questions for subsequent documents.

However, findings from later documents must not be silently imported into the analysis of the earlier source.

The research process must preserve the historical contribution of each source while progressively building a broader understanding.

---

## 4. ChatGPT Research Output and Handoff

### Rule 3 — ChatGPT produces the research output; the Principal transfers it to RPA

ChatGPT acts as Principal DDD Architect and research analyst.

After studying the source, ChatGPT produces a structured research output that the Principal transfers to Claude Code CLI.

Claude Code CLI is designated the **Research Persistence Agent (RPA)**.

### Responsibility separation

**ChatGPT**
- Deep reading
- Research analysis
- Theory reconstruction
- Reasoning analysis
- Architectural interpretation
- External research
- Critique
- Recommendations
- Research output preparation

**RPA — Claude Code CLI**
- Research persistence
- Document organisation
- Provenance preservation
- Technical validation
- Independent verification
- Research indexing
- Cross-referencing
- Updating persisted research artefacts following review

**Principal**
- Research direction
- Source selection and scope
- Governance
- Approval
- Acceptance and rejection of proposals
- Authorisation of progression

ChatGPT produces the research output. The Principal transfers it to RPA.

---

## 5. RPA Persistence Responsibilities

### Rule 4 — RPA faithfully persists and technically validates the research output

RPA receives the research output produced by ChatGPT and persists it into the designated KnowledgeOS research workspace.

RPA must:

1. Persist the research output.
2. Preserve the analysis and conclusions faithfully.
3. Preserve definitions, reasoning, findings, architectural observations and recommendations.
4. Preserve uncertainty, contradictions, open questions and limitations.
5. Preserve provenance and source references.
6. Organise the content according to the agreed research structure.
7. Validate document structure, references and technical consistency.
8. Report persistence and validation results.

### RPA must not independently:

- Change research conclusions.
- Rewrite analysis in a way that alters its meaning.
- Invent missing evidence.
- Silently remove disagreements.
- Promote research findings to accepted KnowledgeOS theory.
- Make governance or architecture decisions on behalf of the Principal.

RPA may identify issues, but substantive changes to research conclusions must be traceable and transparent.

---

## 6. Independent External and AI Knowledge

### Rule 5 — ChatGPT may use independent knowledge and external research

ChatGPT is not restricted to the corpus.

Existing knowledge and external research may be used when they materially improve the analysis, understanding, validation or quality of the research.

### 6.1 Three evidence layers

Research must distinguish three layers.

**Layer A — Corpus evidence**

Information directly supported by the studied corpus.

**Layer B — ChatGPT knowledge and interpretation**

Existing model knowledge, analytical reasoning, interpretation and architectural expertise.

**Layer C — External research**

Additional information obtained from external sources, research publications, documentation, books, standards, industry evidence or other verifiable materials.

### 6.2 External research responsibilities

ChatGPT may:

- Identify missing context.
- Challenge outdated or incomplete assumptions.
- Identify better approaches.
- Compare alternative theories.
- Identify counterarguments.
- Validate or challenge claims.
- Introduce relevant established concepts.
- Identify relevant evidence.
- Recommend improvements.
- Identify potential weaknesses in the corpus.

### 6.3 Evidence integrity

External knowledge must not:

- Be presented as corpus evidence.
- Silently rewrite the original author's position.
- Automatically replace corpus theory.
- Be treated as automatically superior.
- Be presented as an accepted KnowledgeOS decision.

Substantive external claims should be supported by traceable sources when external research is used.

Recommendations remain recommendations unless accepted by the Principal.

---

## 7. Independent AI Verification

### Rule 6 — RPA performs independent AI verification

RPA may use its own AI capabilities and independent reasoning to review the research output produced by ChatGPT.

The objective is to provide an independent verification and challenge layer.

### 7.1 RPA verification dimensions

RPA independently examines:

- Source fidelity
- Quotation accuracy
- Provenance
- Completeness
- Significant omissions
- Reasoning and logical consistency
- Unsupported claims
- Definitions and terminology
- Theory and conceptual coherence
- Architectural plausibility
- Relevant alternative interpretations
- Relevant external knowledge
- Potential counterarguments
- Unresolved issues

### 7.2 Verification report

RPA produces a separate verification report containing:

- Confirmed findings
- Potential errors
- Potential omissions
- Unsupported claims
- Reasoning concerns
- Alternative interpretations
- Additional findings
- Relevant external knowledge
- Disagreements with ChatGPT
- Unresolved questions

### 7.3 Independence

RPA must not silently modify ChatGPT's original research output.

Its verification findings must be recorded separately so that the Principal and ChatGPT can examine the disagreements.

AI agreement does not constitute acceptance or approval.

---

## 8. Research Documentation and Preservation

### Rule 7 — Preserve ChatGPT analysis and RPA verification separately

RPA documents both ChatGPT's research output and its own independent verification.

The research record must distinguish:

**A. ChatGPT research analysis**

The original research analysis produced by ChatGPT, preserved faithfully.

**B. RPA independent verification**

RPA's own independent findings, verification, objections, omissions, alternatives and reasoning.

**C. Consolidated research record**

A structured research record connecting the source, ChatGPT analysis and RPA verification while preserving their distinct origins.

**D. Source and provenance record**

Original source identity, source path, source ID, batch identity and traceability.

### 8.1 Preservation principles

- ChatGPT's original analysis must remain traceable.
- RPA must use its own wording for its independent findings.
- Findings must retain their origin.
- Disagreements must remain visible.
- New findings must be identifiable.
- The consolidated research record must not silently merge competing interpretations.
- Research history and revisions must be traceable.

The research record is not merely an extraction file. It is a traceable record of the source, analysis, independent review and evolving understanding.

---

## 9. Structured Research Documentation

### Rule 8 — RPA organises research into readable knowledge documents

RPA creates appropriate headings and subheadings based on the actual research content.

The structure must support readability, navigation, theory development and future synthesis.

The structure is flexible and content-driven.

Possible sections include:

### 9.1 Problem and context
- Problem definition
- Context
- Actors and needs
- Current situation
- Constraints
- Assumptions
- Goals

### 9.2 Concepts and definitions
- Terminology
- Definitions
- Conceptual distinctions
- Concept relationships

### 9.3 Theory and principles
- Theory propositions
- Principles
- Claims
- Law candidates
- Explanatory models

### 9.4 Reasoning and derivation
- Argument structure
- Derivation steps
- Assumptions
- Supporting evidence
- Examples
- Proof ideas

### 9.5 Architecture
- Architectural concepts
- Capabilities
- Boundaries
- Components
- Relationships
- Invariants
- Decisions
- Responsibilities

### 9.6 Validation and challenges
- Supporting evidence
- Counterarguments
- Contradictions
- Limitations
- Falsification opportunities

### 9.7 Open research
- Unanswered questions
- Missing evidence
- Dependencies
- Future research

### 9.8 KnowledgeOS implications
- Potential relevance
- Architectural implications
- Recommendations
- Unaccepted hypotheses

These headings are examples, not mandatory sections for every research artefact.

### 9.9 Definitions

Definitions should be written in precise, understandable and self-contained language.

The documentation must distinguish original author definitions from analytical or proposed definitions.

### 9.10 Theory

Theory should be documented as coherent explanatory content rather than a collection of disconnected extraction fragments.

The document should explain the theory's propositions, relationships, assumptions, scope and explanatory logic where evidence supports them.

### 9.11 Derivations and proof ideas

Derivations must show how conclusions follow from premises, assumptions or evidence.

Proof ideas must be documented as proof ideas, arguments or proposed validation methods unless they have actually been established.

Unproven arguments must not be presented as proofs.

### 9.12 Architecture

Architectural elements must be explained through responsibilities, relationships, rationale, constraints and boundaries rather than merely listed.

### 9.13 Flexible structure

RPA may create, refine, reorganise and extend headings and subheadings to reflect the actual knowledge discovered.

It must not invent content to fill empty sections or distort the research.

**Principle:** Structure follows the knowledge discovered, not a rigid template.

---

## 10. Corpus Cross-References

### Rule 9 — Each research artefact includes relevant existing corpus references

At the end of each research artefact, RPA must include a section titled:

**Corpus References**

The section identifies relevant existing KnowledgeOS corpus documents.

For each reference, where available, include:

- Source or document ID
- Document title
- Repository path
- Relationship or relevance

Possible relationships may include:

- Supports
- Contrasts
- Extends
- Depends on
- Challenges
- Related context

These relationships must be evidence-based.

RPA must not invent relationships or automatically merge referenced documents.

The purpose is to progressively connect the research corpus without forcing premature synthesis.

---

## 11. Review and Acceptance

### Rule 10 — Research review responsibilities

Research review involves three roles.

**ChatGPT — Principal DDD Architect**

Responsible for initial research, deep analysis, theory reconstruction, external research, interpretation and architectural observations.

**RPA — Independent AI Reviewer and Research Persistence Agent**

Responsible for independent verification, technical integrity, source checks, challenge reports and persistence.

**Principal**

Responsible for direction, review, decisions, acceptance, rejection and authorisation of progression.

### Review sequence

1. ChatGPT studies the source and produces research output.
2. RPA persists the research and independently verifies it.
3. RPA produces its verification report.
4. ChatGPT examines RPA's verification findings and responds to the challenges.
5. The Principal reviews the research and verification results.
6. The Principal determines whether further review or research is required.

AI verification improves confidence but does not replace Principal authority.

---

## 12. Principal-Led Adversarial Review

### Rule 11 — The Principal returns the persisted research document to ChatGPT for a second review

After the research document has been persisted and independently reviewed by RPA, the Principal provides the actual persisted research document back to ChatGPT.

ChatGPT performs a separate adversarial review of the research artefact as a whole.

ChatGPT must act as an independent critical reviewer, not as the author defending its original analysis.

### 12.1 Challenge dimensions

ChatGPT challenges:

- Completeness
- Accuracy
- Source support
- Reasoning
- Definitions
- Conceptual precision
- Theory coherence
- Theory boundaries
- Assumptions
- Architecture
- Relationships
- Invariants
- External knowledge
- Alternative approaches
- Counterarguments
- RPA verification
- Uncertainty
- Unresolved questions

### 12.2 Challenge report

ChatGPT produces a separate challenge report containing:

- Identified problems
- Missing material
- Corrections
- Unsupported claims
- Reasoning objections
- Alternative interpretations
- Additional research
- Architectural concerns
- Recommendations
- Unresolved disagreements

The review must challenge the persisted artefact, not merely repeat the initial analysis.

The Principal is responsible for providing the actual persisted research document for this round.

---

## 13. Challenge Incorporation and Research Revision

### Rule 12 — RPA analyses the challenge report and updates the research document

After ChatGPT produces the challenge report, RPA analyses each challenge and updates the persisted research document where justified.

### 13.1 RPA responsibilities

RPA must:

1. Examine every challenge.
2. Evaluate the challenge against the research record and available evidence.
3. Determine which changes are supported.
4. Correct, extend or revise the research artefact where justified.
5. Preserve traceability between the challenge and the changes.
6. Preserve unresolved disagreements.
7. Avoid silently discarding competing interpretations.
8. Report the revision.

### 13.2 Revision report

RPA reports:

- Changes incorporated
- Corrections made
- New content added
- Challenges rejected and reasons, where applicable
- Unresolved disagreements
- Remaining open questions
- Updated document location
- Revision or change history

### 13.3 Research cycle

The process is iterative.

A research artefact may undergo additional rounds of challenge and revision when necessary.

The process does not require artificial closure when significant questions remain unresolved.

**Principle:** A challenge report must be actively evaluated and used to improve the research artefact where justified, while preserving the distinction between accepted changes, rejected proposals and unresolved disagreements.

---

## 14. Workspace Structure and Research Artefact Identity

### Rule 13 — Organise the research workspace for progressive corpus development

The research workspace must support progressive combination and development of knowledge rather than producing only isolated source summaries.

The original source identity and the research artefact identity must be distinct.

### 14.1 Identity convention

- **S-series:** Original source identity, such as S0001, S0002 and S0003.
- **B-series:** Research artefact identity, such as B0001, B0002 and B0003.

Original source IDs must be preserved.

Research artefact IDs must not replace original source IDs.

A research artefact may refer to one or multiple source documents, depending on the research corpus design.

### 14.2 Research corpus

The research artefacts are progressively organised into a combined research corpus.

The research corpus is not merely a collection of isolated source extraction files. It is intended to support accumulated knowledge, connections, research development and future synthesis.

The B-series identity is intended to distinguish research artefacts from original source records.

The precise lifecycle and composition rules for B-series artefacts remain a design question to be finalised by the Principal.

### 14.3 Proposed workspace structure

```text
knowledgeos-research/
│
├── batches/
│   ├── BATCH001/
│   ├── BATCH002/
│   └── ...
│
├── research-corpus/
│   ├── B0001.md
│   ├── B0002.md
│   ├── B0003.md
│   └── ...
│
├── verification/
│
├── challenges/
│
├── cross-document-analysis/
│
├── emerging-theory/
│
├── research-index/
│
└── README.md
```

This is a proposed structure and may be refined.

### 14.4 Folder responsibilities

**batches/**

Preserves study batches, source packaging and study sequence.

**research-corpus/**

Contains the progressively developed research artefacts identified by B-series IDs.

**verification/**

Contains RPA's independent verification reports.

**challenges/**

Contains ChatGPT's challenge reports and related review records.

**cross-document-analysis/**

Contains comparative analysis across multiple sources or research artefacts.

**emerging-theory/**

Contains later theory-building work that is distinguishable from document-level research.

**research-index/**

Contains searchable indices, source mappings, research artefact mappings and navigation information.

### 14.5 Topic-oriented and chapter-oriented organisation

The original Tier-1 study should not primarily be organised into rigid topic or chapter folders.

Topics and theories evolve, and a single source may contribute to multiple topics.

The initial research should preserve source provenance and research continuity.

Topic-oriented research chapters and theory-oriented structures may be developed as separate synthesis layers once sufficient research has accumulated.

**Principle:**

- Source-oriented packaging preserves original evidence.
- Research artefacts progressively combine and develop understanding.
- Topic-oriented analysis supports comparison and synthesis.
- Theory-oriented artefacts support eventual theory development.

---

# Overall Research Governance Principles

1. **Evidence before conclusion.**
2. **Deep understanding before synthesis.**
3. **One source at a time for initial study.**
4. **Incomplete documents are treated as partial contributions.**
5. **Corpus evidence and external knowledge remain distinguishable.**
6. **ChatGPT and RPA provide independent analytical contributions.**
7. **Research output is preserved faithfully and traceably.**
8. **Definitions, theories and architecture are documented coherently.**
9. **Research artefacts are progressively connected.**
10. **Challenges are evaluated, not merely recorded.**
11. **Disagreements and uncertainty remain visible.**
12. **AI verification is not Principal approval.**
13. **The Principal retains research direction, authority and acceptance.**

---

# End-to-End Research Workflow

1. Claude Code CLI prepares a batch file.
2. ChatGPT reads one source/document at a time.
3. ChatGPT performs deep analysis as Principal DDD Architect.
4. ChatGPT may use independent knowledge and external research where justified.
5. ChatGPT produces structured research output.
6. The Principal transfers the research output to RPA.
7. RPA persists and structures the research artefact.
8. RPA performs independent AI verification.
9. RPA produces its verification report.
10. ChatGPT examines and responds to RPA's verification challenges.
11. The Principal reviews the persisted research document.
12. The Principal returns the persisted research document to ChatGPT.
13. ChatGPT performs adversarial review and produces a challenge report.
14. The Principal transfers the challenge report to RPA.
15. RPA evaluates the challenges.
16. RPA updates the research artefact where justified.
17. RPA reports the revisions, disagreements and unresolved questions.
18. Further research or challenge rounds may occur as necessary.
19. Research artefacts progressively contribute to the combined KnowledgeOS research corpus.
20. The Principal determines acceptance, progression and eventual theory or architecture decisions.

---

## Authority

This protocol defines the proposed research method.

It does not itself promote findings into accepted KnowledgeOS theory, architecture or governance.

The Principal retains authority for research direction, acceptance, decisions and progression.
