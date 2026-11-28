C128 STEP 1: BLIND INVENTORY

Window reviewer W (Opus), transition review, step 1 only. Independence here means process independence (I saw none of the Professor's work for this window), not personal independence.

## 0. Starting-context disclosure (D-T1)

| Context item | What it was | Used? |
|---|---|---|
| Agent system prompt (independent reviewer role in the KnowledgeOS manual-theory lane) | Role, read-only limits, hand-back format | Yes. It sets the frame: binding order, read-only work, list of opened files at the end. |
| User global `~/.claude/CLAUDE.md` (Anthropic SDK and model notes) | General AI and SDK guidance | No |
| Project `CLAUDE.md` (voting platform overview) and `.claude/CLAUDE.md` (EP-01, DDD discipline, methodology freeze, documentation and session rules) | Project and product rules | No. Nothing in this inventory relies on them. |
| Git status snapshot (branch `election-flow-updated`; modified and untracked files, including `.../tmp/corpus-reading/START-TIMES.tsv`) | Repository state | No |
| Recent commit subjects (5), including "C128 draft — §8.122 (S0456) with step-1 brief" and "C127 settled — §8.121 v2 (S0453–S0455)" | Commit subjects | Not used. They show the section number of the Professor's draft but not its content. I did not open the draft. |
| MCP server instructions (Claude Data, Docs, Meetings, easel) | Tool notes | No |
| Commit-attribution reminder | Commit trailer text | No (I made no commits) |
| Commission brief `BRIEF-W-STEP1.md`, `REVIEWER-INSTRUCTIONS.md`, `WORKING-INSTRUCTIONS-IN-FORCE.md` | Binding instructions | Yes, throughout |

## Source S0456

`docs/knowledgeos/brainstorming/kernel/20260824-111102-stigler-seven-pillars-observations-into-defensible-knowledge.md`, 2417 lines.
- Allowed-list check: line 117 of CORPUS-ALLOWED.tsv, status "match".
- I read all of it, to line 2417 (L2418 is empty), in four consecutive parts.
- **Depth: full.** It is an argumentative synthesis, not an operational source.
- **Replies:** the file holds one reply. It is a single AI answer that starts at L1 ("Yes. I've worked through…"). It reads a book on seven statistical principles (by "the book's author") through the earlier "lenses" (Zero, Aggregation, Chinese philosophical, Wisdom) and compares it with an earlier Bayesian book (by "the earlier author"). There is no user turn inside the file.
- **Report status:** every statement about the book's content is reported, not shown. The citation markers are empty: trailing blanks at L9, L25, L61, L123, L154, L192 and others, and an empty bullet at L470–471 and L1126. **[I]** None of the book-content claims can be checked from this file.

### Ranked items (most important first)

1. **Central research claim (eighth pillar):** the book's unsolved modern problem is keeping calibration when computation, dimensionality, exploratory paths and multiple comparisons grow (L9, L1117–1125, L2259–2261). The source maps this onto AI agents producing conclusions through hidden search spaces (L2263–2265). Proposed research hypothesis: "Epistemic Traceability and Calibration" or "Epistemic Control" (L2285–2306). It is explicitly **not to be constitutionalised yet**, only placed in the research backlog (L2308–2310). The book is reported as saying the field lacks an accepted overarching structure (L2281).
2. **Search-path provenance and its invariant:** agent trajectory counts as evidence provenance. A fourth provenance kind, "search-path", joins source, acquisition and analytical provenance, which the source says were held "previously" (L1335–1349). Epistemic Lineage is a tree of 11 parts (L1351–1365). Invariant: "A conclusion whose selection path materially influenced its evidential status must retain the path information necessary to assess that influence" (L1423). The scope is conditional ("materially"). A stronger, unconditional phrasing appears at L1417: "Epistemic lineage is part of knowledge identity." **[I]** The quantifiers differ (conditional vs unconditional), so these are two claims, not one.
3. **Search multiplicity:** the number of hypotheses, queries and paths examined changes how the final confidence may be read (L1246–1278, L1260 `SearchMultiplicity`). Proposed AI governance principle: preserve material alternative paths when they affect interpretation or the selection of a conclusion (L1876). Claim: this "may be more important than Bayesian inference itself", because Bayesian updating assumes the evidence considered is known (L1371–1387). **[I]** That is an interpretive assumption about Bayesian updating, stated as fact.
4. **Residual as a first-class concept:** Residual = Observed − Explained (L931–937). A residual is information about model inadequacy, not error (L994–1004). Rule: "Every material explanation should have an explicit residual assessment" (L1784). Residual is "elevated immediately" (L1764), and `UnexplainedPhenomenon` is a possible first-class domain object (L1014–1027). Closing carry-forward concept: "Residual + Epistemic Path" (L2413–2415).
   - **[I]** "Elevated immediately" (L1764) sits in tension with "discovery candidates, not architecture decisions" (L1756–1760) and "not … implementation classes yet" (L1711).
   - **[I]** The 80%/20% example (L955–984) treats "explains 80% of failures" as a count of cases; a statistical residual is not a share of cases.
5. **Distinction: claim supported vs model adequate.** A claim can be supported while its model is incomplete (L1812–1838). Extension: deterministic verification should check the epistemic process, not only the final artefact (L1842–1868, six checks at L1853–1863).
6. **Loss-aware aggregation:** aggregation may destroy context, identity, provenance, outliers, subgroups and time structure (L180–190). `AggregationPolicy` has 8 attributes (L210–220). Principle: "Information may be discarded only relative to an explicitly stated epistemic purpose" (L228). Compression must stay traceable to evidence (L251–274). Retention is distinguished from understanding (L158). "More data ≠ more knowledge" (L117–123).
7. **Invariant: an aggregate is not a thing.** "An aggregate representation must never silently acquire the ontological status of the observations from which it was derived" (L312, "A pattern is not a thing" L316). It is drawn from the "average person" warning (L278–306). Distinction: statistical representation vs real-world entity (L286–296).
8. **Evidence value and economy of research:** evidence volume ≠ evidence value; returns diminish, with root-n "under particular assumptions" (L326–350). Acquisition question: the largest expected reduction in uncertainty per unit of cost (L366–368). `EvidenceValue` has 7 attributes (L381–390). Principle: reason about the marginal value of evidence (L413).
   - **[I]** The value/cost figures (0.82, 0.17, 0.91, L395–405) are illustrative, with no stated metric.
   - **[I]** The heading at L409 ("Information entropy…") introduces entropy, but the body never defines it.
9. **Inference frame and conditioning:** questions that condition on different information are different questions (L616–639). `InferenceFrame` has 7 attributes (L647–656). Claim C under F1 is not automatically equivalent to C under F2 (L660–668). Rule: "No context-free inference" (L686). **[I]** That is a universal quantifier.
10. **Probability and calibration:** probability is a measuring instrument, not a truth detector. Never allow "Probability = Truth"; the reading stays tied to hypothesis, model, data-generating assumptions and comparison class (L431–459). Inference should shape how evidence is acquired and represented (L475), giving a loop from hypothesis to information need (L488–496).
11. **Two standards, internal and external** (intercomparison): internal comparison must not replace external reality, and peer averages do not make a breach acceptable (L558–598, a "governance principle" at L600). `ReferenceComparison` is a chain of 5 steps (L524–534).
    - Separate distinction: internal vs external **validity** (L1934–1956), which leads to `KnowledgeScope` with 7 attributes, with a claim stated as "Claim + Scope" (L1966–1991).
    - **[I]** "Internal/external" carries two meanings (comparison standard vs validity or generalisation). The term needs qualifying.
12. **Boundaries:** association ≠ causation, and regression ≠ causal explanation; extra assumptions or design are needed (L731–745). Global data volume ≠ local evidence density: 4²⁰ regions against 10⁹ observations (L1137–1169). General learned knowledge vs case-specific evidence (L1190–1200).
    - **[I]** The arithmetic holds: 4²⁰ ≈ 1.1×10¹², so there are about 10⁻³ observations per region.
    - Claim: "Dataset size does not determine epistemic adequacy" (L1159).
13. **Designed evidence:** evidence can be designed, not only found (L765–787). Abstract principle: control the evidence-generation process where possible (L797). `EvidenceExperiment` has 10 attributes (L817–829). The chain is designed observation, then evidence, then deterministic assessment, then knowledge (L887–895). Design sits around the whole architecture as the entry control (L1511–1517, L1679, L2195–2201).
14. **Candidate definition of knowledge:** "Knowledge is not the accumulation of information. Knowledge is the justified, calibrated, contextual and revisable reduction of uncertainty produced through an auditable process…" (L2209), labelled "candidate".
15. **Positioning and ownership:** KnowledgeOS is epistemic infrastructure on which methods run, not "the statistics system / Bayesian engine / evidence database" (L65–81). No `KnowledgeOS::Statistics` (L2122–2134). The agent is not the permanent owner of knowledge; KnowledgeOS owns the epistemic record (L1928–1930), which refines "Agent behavior ≠ Engineering knowledge" (L1908–1926). Operating-system analogy (L1683–1705).
16. **Candidate lists, all labelled discovery candidates:** 20 domain primitives (L1711–1734); 11 domain services (L1740–1754); tiers 1 to 3 (L2040–2118). Tier 3, formal statistical engines, "should not become architecture simply because the book discusses them" (L2118). Model families and ModelAssessment (L1051–1079). The rival-hypothesis loop "generate A/B/C, then discriminate" is set against the LLM pattern of confirming A (L1083–1107).
17. **Mapping tables** (L1433–1452): seven pillars mapped to KnowledgeOS readings; modern problems mapped to responses.
    - **[I]** Three of the six "modern problem" rows (model flexibility, ML prediction, AI search) are not among the three problems reported at L1123–1125. They are the source's own additions.
    - **[I]** "Prediction ledger" (L1451) is used nowhere else and is undefined.
18. **Wisdom:** mathematical procedure must never be reduced to epistemic truth; tools need "wise and well-trained hands" (L2020–2036). Wisdom is placed before Decision in the architectures (L1505, L2189, L2389).

### Contradictions and changes within the source

- **[I]** The source gives five non-identical pipelines or architectures (L29–49, L1458–1509, L1552–1578, L2142–2193, L2344–2398) and two loops (L1650–1677, L2217–2251). They differ in:
  - where Calibration sits: before Comparison at L36, inside "Likelihood" at L1483, after the Aggregate/Information/Provenance stage at L2362;
  - whether Design is a pipeline stage (L41, L2222) or surrounds the whole architecture (L1514–1517);
  - whether Provenance is a stage at all: it appears at L1475, L2157 and L2358 but is absent at L29–49;
  - the final node: Knowledge, Decision, belief revision, Action→Reality, or New Question.
  
  None of these is marked as superseding the others.
- **[I]** L1586 says the pillars are "not seven independent modules" but a feedback loop. The architecture diagrams draw them partly as parallel boxes (L1483, L2166). This is a tension, not a contradiction.

### Open questions in the source

- Is the eighth pillar to be named or constitutionalised? Not yet (L2308).
- Which candidates become primitives? Discovery only (L1756–1760).
- Bootstrap, FDR and similar methods are left as research (L2106–2116).

## Cross-source table (one source in this window)

| Concept in S0456 | Line | Earlier work the source points to (not opened, blind) |
|---|---|---|
| Lenses (Zero, Chinese, Wisdom) | L1, L85, L278, L1391, L1995, L2016 | "the same lenses as before" |
| Bayesian belief revision | L3, L690–718, L1525–1535 | the earlier Bayesian book reading (named as by "the earlier author", L352, L1525) |
| Source, acquisition and analytical provenance | L1339–1343 | "We previously had" |
| Deterministic assurance | L869–895, L1842 | "We have already been emphasizing" |
| Agent behavior ≠ Engineering knowledge | L1908–1914 | "previous AI Engineering Platform principle" |
| Evidence Acquisition, Causal Inference, Governance, Provenance, Wisdom | L2331–2340 | "our existing KnowledgeOS work" |

## Lineage note

S0456 explicitly continues an earlier session: it restates the prior Bayesian-book extraction and its lens method, and it reuses vocabulary such as provenance kinds, deterministic assurance and Wisdom.
- **[I]** Wherever it "reinforces" earlier results (L352, L694, L1523, L2012), it is a later synthesis by the same line of work, so it counts as one line of support, not independent confirmation.
- **[I]** All statements about the book are secondary paraphrase with stripped citations.
- I checked no earlier corpus file (the review is blind).

## Files opened

1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C128-S0456/BRIEF-W-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-111102-stigler-seven-pillars-observations-into-defensible-knowledge.md`. Read in parts: L1–650, 651–1300, 1301–1900, 1901–2418.

## Commands and searches run

- `grep -n "20260824-111102-stigler" .../corpus-access/CORPUS-ALLOWED.tsv`: a targeted check of the source path against the allowed list (full path). Result: line 117, S0456, status "match".
- `wc -l <S0456 full path>`: result 2417.

No globs, no recursive search, no directory listing, no git history commands, no scratch files, no copies, nothing sent to outside services, and no edits.
