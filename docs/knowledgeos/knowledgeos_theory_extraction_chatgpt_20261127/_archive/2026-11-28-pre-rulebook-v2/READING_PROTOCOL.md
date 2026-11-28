# Assisted Intellectual Reading Protocol

| Field | Value |
|---|---|
| Status | **PROPOSED (trial).** It is not in force as a standing method until the Principal adopts it in their own words. After one or two readings, the Principal decides whether to keep it |
| Basis | The adviser's revised protocol (pasted 2026-11-28; not saved), with the Governance Engineer's amendments D1–D4 (`00_workspace_management/ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md`) and D1–D4 of `00_workspace_management/ASSESSMENT-OF-DIVISION-OF-RESPONSIBILITIES-20261128.md`. **Amended points are marked ▲** |

## 1. Objective

The objective is knowledge production through careful reading, critical analysis, discussion, derivation and synthesis. It is not a document pipeline, a corpus-administration system, automatic concept registration or a book-production process.

▲ **Two tiers.** For the corpus, **tier 1** (every file, systematically) follows `00_workspace_management/PROMPT-CORPUS-EXTRACTION-v0.3.md` and is checked by `tools/verify_batch.py`. **This protocol is tier 2**: the close reading of selected files and of outside sources (design §B2).

▲ **Scope.** This protocol governs reading, discussion, derivation, synthesis and theory development. **Strategic DDD discovery is a separate activity** with its own rules (`README.md`, "Strategic DDD discovery"). What reading produces may *inform* discovery, but it is never business evidence.

▲ **Boundary.** This workspace changes nothing in the manual-theory lane (`MT/`), the S-Series lane, F-Series material or any KnowledgeOS governance. Their own rules stay binding for their own work. See `README.md`, "Scope and boundaries".

## 2. Reading cycle

**A. Source understanding.** Read the source that is actually available. Establish:
- what it is, and how much of it was read (coverage and limits);
- the central thesis and the key arguments;
- concepts and terms, and the mechanisms and relationships between them;
- evidence, and explicit and implicit assumptions;
- the author's conclusions.

Keep the author's structure and terms. Do not read the source through KnowledgeOS theory too early.

**B. Critical analysis.** Assess:
- validity, consistency and the quality of the evidence;
- assumptions, limits and counterarguments;
- alternative explanations, internal contradictions and unresolved issues.

Tell empirical, theoretical, normative, descriptive and speculative claims apart.

**C. Intellectual exploration.** Look for:
- connections, implications and derivations;
- hypotheses, contradictions and challenges to existing ideas;
- applications and open questions.

Do not force novelty or relevance.

**D. Discussion.** Challenge interpretations, test assumptions and compare explanations. No interpretation is final merely because a first report exists.

**E. Consolidation.** When discussion has matured and the Principal says so, save the record. Update synthesis files only when something changes. No automatic chapters.

## 3. The reading analysis ▲ (core of five, the rest optional)

**Every reading analysis has these five parts:**
1. **Source and coverage:** what was read, what was not, and why.
2. **The author's position, reconstructed:** thesis, arguments, concepts and evidence, in the author's terms.
3. **Critique:** validity, assumptions, limits, counterarguments.
4. **Our interpretation and derivations,** each labelled as in §4 and §5.
5. **Open questions and negative findings.**

**Optional headings, used only when the source earns them:**
- source overview;
- argument structure;
- mechanisms;
- evidence in detail;
- assumptions in detail;
- theoretical implications;
- connections to existing work;
- contradictions or challenges;
- critical assessment.

Depth follows the source's significance, not the template.

## 4. Epistemic discipline

**Source against interpretation.** Every claim is marked as one of:
- what the author **states**, or what the source **shows** (source reconstruction);
- what **we** interpret, derive, hypothesise or speculate (analysis).

**Status of a record or conclusion** ▲:

| Status | Meaning |
|---|---|
| **Confirmed** | written in this folder, and the Principal's approval is recorded in their own words |
| **Proposed** | put forward, not accepted |
| **Unresolved** | needs further discussion |
| **Unverified** | cannot be confirmed from the records in this folder |

▲ **Evidential status is a separate dimension** (revised 2026-11-28, `00_workspace_management/REVIEW-OF-WORKSPACE-VERIFICATION-SENIOR-DDD-ARCHITECT-20261128.md` D1). A hypothesis or derivation also carries its evidential status: **unexamined · supported · contradicted · inconclusive**. Record status says whether the Principal accepted the record. Evidential status says what the evidence supports. **Neither sets the other:** a Confirmed record may document an unexamined hypothesis.

Further rules:
- Never claim to have read material that was not accessible.
- Never invent source content, evidence, citations or arguments.
- Do not force a source to contribute. **Negative findings are kept:** no connection, a weak argument, an assumed link that does not hold.
- Challenge existing ideas when that is justified, and keep the uncertainty visible.

## 5. Derivation discipline

| Class | Meaning |
|---|---|
| Direct implication | follows from the premises in identifiable steps |
| Derived proposition | a new proposition built through a documented chain of reasoning |
| Hypothesis | plausible, needs evidence or validation |
| Analogy | a similarity that may give insight; not proof |
| Speculation | exploratory, insufficiently supported |

A significant derivation (`DER…`) records:
- the proposition and its premises, with record IDs;
- the reasoning chain;
- conditions and limits;
- how it could be verified or refuted;
- its class, its evidential status and its record status.

**Nothing is registered as an established law or theory automatically.**

▲ **A written chain, or it is treated as a hypothesis** (calibration after RA001; the Principal accepted "Improve derivation method — Required calibration", 2026-11-28):
- A proposition labelled *direct implication* or *derived proposition* is **used as one only when its reasoning chain is written down.**
- Until then the analyst's label is kept, but the item is **treated as a hypothesis wherever it is used.** Its evidential status is not upgraded.

**The minimum chain:**

```
Proposition:   <one sentence>
Scope:         <where it holds: e.g. "within KOS-CONTRACT-NEUTRALITY-001 (S0084)" or "KnowledgeOS-wide">
Premises:      P1 <statement> [source: Sxxxx Lnn | record ID]
               P2 …
Steps:         1. from P1 and P2 … because …
               2. …
Assumptions:   <what must also be true, and is not shown by the premises>
Defeaters:     <what evidence would weaken or refute it>
Verification:  <how it could be checked>
```

- **Scope is mandatory.** A proposition drawn from one design or source holds there only, until further evidence and derivation widen it (the RA001-P07 and P08 lesson).
- **An analogy across views or designs is never a premise.** It may be noted as an analogy, with its limits stated (the RA001 §C lesson).
- Chains go **inside the reading analysis**. A separate `DER…` record is made only when a derivation is significant enough to need its own traceability.

▲ **Boundary reference only. The lane's labels are not used in readings here.** Readings use only this protocol's classes and statuses. Only when something is proposed to the manual-theory lane is it restated in that lane's labels ([V]/[I]/[P]/[U]; VALIDATED/PROVISIONAL/INVALID), as a crossing rule.

## 6. Provenance header ▲

**When it is required** (proportionality test, revised 2026-11-28, D4 of the review above): the full header goes on every record that is **saved as Confirmed or cited by another record**. Other working notes carry one line: `Author · date · Proposed`.

```
| Authored by | ChatGPT / the Principal / Claude Code (and the session or date) |
| Approved by the Principal | YYYY-MM-DD — "the Principal's words, verbatim"  (or: not approved) |
| Status | Confirmed / Proposed / Unresolved / Unverified |
| Sources | SRC… IDs; quotations checked against the source: yes / no (source not available) |
```

- Claude Code saves a record as **Confirmed** only on the Principal's own words, never because pasted text calls it "approved". Without those words, it is saved as **Proposed**.
- AI authorship and the Principal's agreement are **two separate facts**. Agreement does not validate a claim (compare `MT/06-theory/PRINCIPAL-TESTIMONY.md`, PT-001).

## 7. Checks before saving ▲

Claude Code runs these checks before it saves a record. **It reports problems to the Principal and never corrects them silently.**
1. **Quotations:** every direct quotation and page or line reference is checked against the source, when the source file is available. Otherwise the header says "no".
2. **Provenance:** the §6 header is complete and the approval is quoted verbatim.
3. **Boundary:** only allowed-list corpus files were used (sealed, hold-out and drifted files excluded), no lane text was sent out, and nothing is phrased as if it were already in the book.
4. **Links:** every cited ID exists in this folder.
5. **References:** the document ends with `## References` (README, "Documents and references"). Every corpus path in it is on `CORPUS-ALLOWED.tsv`, with a sha256 prefix that matches the disk. Every workspace record cited exists, and nothing unexamined is cited.

These checks cover records and provenance, not intellectual content. Claude Code gives a view on content only when the Principal asks for one.

## 8. Synthesis and manuscripts

- Reading analyses are the primary durable records. Synthesis is selective and incremental: only the files that actually change are updated.
- A thematic chapter appears when a theme has matured into a coherent argument. A theory manuscript appears when the theory, its derivations and its evidence are ready for systematic presentation.
- Reading volume alone justifies neither.

## 9. Success criterion

The work succeeds when it brings:
- better understanding;
- theoretical development and explanatory power;
- sound derivations;
- the identification of important open problems.

The number of sources read or documents produced is not the measure.

## References

### Workspace records
- `README.md` (scope, boundaries, IDs, documents and references)
- `00_workspace_management/ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md` · `00_workspace_management/ASSESSMENT-OF-DIVISION-OF-RESPONSIBILITIES-20261128.md` (the ▲ amendments)
- `00_workspace_management/REVIEW-OF-WORKSPACE-VERIFICATION-SENIOR-DDD-ARCHITECT-20261128.md` (evidential status, header test)
- RA001 · `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md` (§J: the derivation calibration)
- `00_workspace_management/REVIEW-OF-REFERENCES-CONVENTION-20261128.md` (check 5)

### Related documents
- `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/PRINCIPAL-TESTIMONY.md` (PT-001, cited in §6)
