C136 STEP 1: BLIND INVENTORY

Window reviewer W (Opus), transition review, step 1 only. Independence here means process independence: I have not seen the Professor's draft, the book, the map or the register. It does not mean personal independence.

## Starting-context disclosure (D-T1)
| Item | Used? |
|---|---|
| The user's global CLAUDE.md (notes on the Anthropic SDK and models) | Not used. |
| The project CLAUDE.md (the PublicDigit voting platform) | Not used. |
| The project's .claude/CLAUDE.md (Engineering Process "EP-01/EP-02/EP-03", DDD discipline, rules on facts versus conclusions) | **Used once:** it is where I knew that "EP-01" is also an engineering-process identifier, for the [I] homonym note at S0472 item 18. Nothing else. |
| The git status snapshot (branch, modified and untracked files) | Not used. |
| Recent commit subjects (C135/C136, "§8.130 draft (S0472, S0473)") | Not used. They name the window only, and I took the window from the brief. |
| The reviewer system prompt (kos lane reviewer role), environment block and attribution reminder | The role prompt was followed as binding. The others were not used. |
| The commission message and the BRIEF-W-STEP1 brief | Followed. |

## Integrity check
- Both sources are on CORPUS-ALLOWED.tsv: S0472 at row 129 and S0473 at row 130, both with status "match".
- The sha256 on disk equals the listed hash for both:
  - S0472: 2091472248dfb687…a0599d
  - S0473: 6f2e0a5aed25c3d0…7e855
- Line counts: S0472 has 2245 lines and S0473 has 1696, as the brief says. S0473 has no final newline; the Read tool shows 1697 lines.
- Each source was read whole to its last line, in consecutive parts.

## Depth judgements
- **S0472: FULL.** It is analytic prose with diagrams, not a purely operational source.
- **S0473: FULL.** It is a prompt and handover document carrying rules, distinctions and candidate principles. It is not a log or a listing.

## Source-wide note (both files)
[I] Many sentences that report what the statistics book (*The Elements of Statistical Learning*) says end with a trailing space and are followed by a blank line. Examples: S0472 L212–213, 341, 442, 752; S0473 L504, 734, 957. This looks like stripped citation markers. Every "the book says X" item below is therefore **what the session reports about the book**. It is not verified here, because the book is not in the window.

---

## S0472: `20260824-141924-elements-of-statistical-learning-source-versus-interpretation.md`

**Shape:** one assistant reply, beginning at L1 ("Yes. I think we should not jump…") and ending at L2245. It has 66 numbered sections plus a closing section "The key DDD insight".

Ranked items, most important first:

1. **Thesis (L1–9; L2160–2164).** The book's value for KnowledgeOS is "not machine learning algorithms". It is a vocabulary for "how should an intelligent system choose, constrain, test, compare, stabilize, and govern inference".
   - Reported source fact: the book says it is not a catalogue and stresses the concepts by which one judges a learning method (L9).
   - Key DDD insight (L2216): inference should become "a governed domain capability, not an implementation detail of an AI agent". Agents become clients of that capability (L2241).
2. **Evidence Separation Principle (L742–764).**
   - Three roles are distinguished: Construction ≠ Selection ≠ Independent Evaluation Evidence.
   - Proposed as a "candidate architectural invariant" (L764).
   - Supported by a reported book example (L752): feature selection done before cross-validation gave about 3% CV error against a 50% true error.
   - The general rule (L718): do not evaluate a method on the evidence used to optimise it.
   - Later widened to five roles (L1738–1752): Source, Training, Selection, Validation and Test Evidence, under the heading "InferenceEvidence".
   - [I] The role count changes from 3 to 5 inside the source.
3. **The epistemic hierarchy (L1642–1664)** runs Observation → Representation → Pattern → Inference → Prediction → Decision → Knowledge Claim. "Each transition has different epistemic rules." It is introduced as "I would now distinguish", so it is new at this point.
   - Non-collapse rules (L1668–1730): Embedding ≠ Observation; Cluster ≠ Domain; Prediction ≠ Fact; High-confidence inference ≠ Validated knowledge; Model agreement ≠ Truth.
4. **EP-00 "Method Is Not Authority" (L2085–2089).** A method produces a derived result and "does not itself confer epistemic authority". It is offered as a meta-principle.
5. **Canonical Knowledge versus Derived Analytics (L1405–1448).**
   - Canonical: observation, evidence, decision. Derived: embedding, cluster, PCA, similarity, ranking.
   - Rule: "The second must never silently overwrite the first". This is called an anti-corruption boundary (L1425).
   - DerivedStructure = Representation + Method + Parameters + EvidenceSnapshot, so it carries provenance (L1440–1446).
   - PCA output stays "derived representation, never the canonical evidence" (L1401).
6. **Zero lens: "What must exist before inference is legitimate?" (L190–192).**
   - Principle Z-SL-01 (L218): "An inference problem must be constituted before a learning method can be selected."
   - Domain concept InferenceProblem (L238–252): question, target, observations, representation, objective, loss, constraints, evaluation protocol. It is "Not necessarily a software class."
   - Gates G0–G9 (L1597–1610): Problem Constitution through Governance Admissibility. "The first four are particularly important." (L1610)
7. **Leonardo lens and the Representation Principle (L258–333).**
   - Representation is "part of the inference problem", not preprocessing (L281).
   - Representation Principle (L331): a representation is a deliberate transformation for a defined inference purpose, and "must not silently become the observation itself".
   - Observation ≠ Feature (L319–323). Example: one observation under three representations (L301–313).
   - Leonardo questions before inference (L1616–1636), ending "Could the apparent pattern be an artifact of representation?"
8. **Loss and the decision objective (L337–397).**
   - Reported fact: the Bayes classifier minimises expected loss, and under 0–1 loss it picks the most probable class (L341).
   - Pipeline: Question → Candidate actions → Loss model → Expected loss → Decision.
   - Principle (L395): "Model selection is subordinate to the decision objective."
9. **Assessment is separate from inference (L1830–1855).**
   - "The inference engine should not be its own judge."
   - An Assessment Context produces an AssuranceResult. Governance sits above assessment (L1859–1881).
10. **Regularization, sparsity and the complexity budget (L434–590).**
    - Pattern: "Constrain inference complexity instead of allowing unrestricted fitting" (L448). It is "Not mathematically identical—but architecturally the same pattern" (L493).
    - InferenceComplexityBudget is a candidate concept (L497–521).
    - Evidence Sparsification aims at a "Minimal sufficient evidence set" (L573). It carries the caveat "Sparse does not mean minimal at all costs" (L586).
    - [I] There is a tension between "minimal sufficient" (L573) and "not minimal at all costs" (L586). S0473 resolves it as "Sparse must not mean insufficient".
11. **One-standard-error rule (L594–641).**
    - Reported fact: choose the most parsimonious model within one SE of the CV minimum (L600).
    - Transfer: "Choose the simplest strategy whose assurance falls within the accepted uncertainty band" (L637).
    - Numerical example at L618–630: 97.1/97.0/96.8% against 17/9/5 steps.
    - [I] The example gives no SE or band, so "within the band" cannot be checked.
12. **Bias–variance (L645–704).**
    - Reported fact: more complexity typically lowers bias and raises variance (L647).
    - Transfer, stated without hedging: constrained reasoning has more bias and less variance; flexible reasoning has less bias and more variance (L651–661). Deterministic workflow and generative inference "should coexist" (L675).
    - Router by acceptable error profile (L690–702).
13. **Stability is not confidence (L768–850).**
    - Bootstrap pattern: perturb, re-infer, observe the distribution, and measure decision stability (L774–797).
    - "LLM says 93% confident" ≠ "93% of admissible evidence samples produce the same decision" (L801–818).
    - Bagging (L826–850): "Agreement across sufficiently independent inference paths is evidence of stability", not "Three agents agreed, therefore it is true" (L846–850).
    - Random forests and out-of-bag evaluation: diversify → infer independently → aggregate (L865–873). Each inference should have observations it did not use (L885).
14. **Boosting as bounded residual-driven refinement (L891–972).**
    - The loop must STOP; it must not run until the "agent… likes the answer" (L957–960).
    - It needs iteration, evidence, loss and assurance budgets/thresholds (L966–969).
    - Stochastic boosting reportedly cuts computation and can improve accuracy. Transfer: "Full-context processing at every iteration is not necessarily optimal" (L976–1000).
15. **Discovery governance.**
    - p≫N warning (L1101–1133).
    - FDR: when many patterns are searched, some are chance findings, so correct for this (L1137–1173).
    - Candidate DiscoveryClaim with search scope, selection procedure and false-discovery risk (L1177–1192).
    - Clusters (L1196–1260): "A discovered cluster is an observation about representation—not automatically an ontological truth" (L1232). Hierarchical clustering should "discover candidate structure, not dictate canonical domain structure" (L1258).
    - PageRank: "centrality ≠ truth" (L1307–1311; a LaTeX remnant "[ centrality \neq truth ]").
    - Latent factors: "hypothesis ≠ observation" (L1345–1377).
    - Graphical models: dependencies become first-class structure, e.g. depends on, conflicts with, explains, conditionally independent given (L1315–1341).
16. **Decision margin (L1060–1097).** It comes from the SVM margin. An ACCEPT close to the boundary should not be treated like an ACCEPT far from it.
17. **Inference Flexibility Ladder (L1042–1056).** The levels run from deterministic rule (0) to generative/LLM (4). It is explicitly "not mathematically equivalent", only a "vocabulary for controlled increases in inference flexibility". It is derived from MARS and GAM (L1004–1038).
18. **Method catalogue and selection.**
    - InferenceMethod metadata (L1479–1489). Concrete algorithms are implementation details (L1518).
    - Method vocabulary (L1522–1558): bias, variance, complexity, regularization, interpretability, cost, generalization, stability.
    - Candidate domain service MethodSelector, returning CandidateMethods + Rationale + Tradeoffs (L1784–1826).
    - Technique catalogue EP-01 to EP-16 (L2013–2079).
    - [I] The identifier "EP-nn" here is a homonym of other "EP-nn" identifiers. This judgement rests on starting context (see the disclosure).
19. **Exclusion (L1891–1911).** Do not make KnowledgeOS implement regression, classifiers, SVM, neural networks, RF, PCA, MARS, k-means, PageRank or graphical models. "The domain should not become an ML framework."
    - The algorithm → technique → domain pattern mapping is at L1915–2009, e.g. Lasso → sparsity → minimal sufficient evidence, and FDR → multiple-discovery control → pattern-discovery governance.
20. **Status disclaimers.**
    - Six subdomains (Representation, Inference, Model Control, Assessment, Aggregation, Structure Discovery) are "candidate domain boundaries… Not architecture decisions yet" (L77–184).
    - The final DDD sketch is "not a target architecture yet" (L2152).
    - The whole file is "Book Extraction Round 1" (L2245).
    - Next step (L2245): test the 16 techniques one by one through Zero → Leonardo → DDD → applicability, classified **Adopt / Adapt / Research / Reject**.

**Internal contradictions and inconsistencies [I]:**
- **a. The order of InferenceProblem and Representation is inconsistent.**
  - InferenceProblem comes before Representation at L405–417 and L1864–1870.
  - Representation comes before InferenceProblem at L2104–2111.
  - InferenceProblem *contains* representation at L243.
  - So "constitute the problem first" (Z-SL-01) and "representation is part of the problem" leave the order between them undefined.
- **b. The ranking table (L1566–1582) and the catalogue disagree.**
  - The table has 15 items. It omits Decision Margin and FDR/multiple-discovery control, both of which are in the EP catalogue.
  - L2179 then places multiple-discovery control in the "highest priority" group.
  - Ensemble is rank 8 in the table but sits in "second priority" at L2187.
- **c. "Not architecture decisions yet" sits beside contexts and services.** The source still names DDD contexts ("Inference Context", "Assessment Context", L1835–1841) and a domain service (MethodSelector).
- **d. Status of reported prior work.** The source reports that the work rests on existing KnowledgeOS facts: an "existing observation/evidence discipline" (L333) and a "deterministic assurance architecture we already have" (L754, L1780). These are reported, not shown.

---

## S0473: `20260824-142630-session-handover-package-for-book-extraction-and-ddd-analysis.md`

**Shape:** one reply, beginning at L1 ("Yes. Since this session has become too long…"). It holds two embedded artefacts:
- Part 1, "PROMPT INSTRUCTIONS", L12–685. Its numbering restarts: "# 1. PROMPT…" is followed by "# 1. PRIMARY OBJECTIVE" at L35.
- Part 2, "KNOWLEDGE TRANSFER DOCUMENT", L689–1696. It has its own §1–§34, and §34 uses a "##" heading.

The book is named with its three authors (bibliographic citation, L28–29 and L731–732).

Ranked items:

1. **Ordering rule (L8; L1692–1696).** "Extract first. Interpret second. Transfer third. Architect last."
   - The book enriches the knowledge base *before* it influences architecture. The chain is evidence → interpretation → governed knowledge → architectural decision.
   - Stop condition (L644–664): no move from book analysis to architecture redesign "without an explicit later assignment". The output "is not an architecture decision."
2. **Source discipline: four categories that "must not be conflated" (L69–102).** They are SOURCE FACT / SOURCE INTERPRETATION / KNOWLEDGEOS TRANSFER / ARCHITECTURAL HYPOTHESIS. "Do not present an architectural hypothesis as if it came from the book."
   - The book is the "primary source of truth for this session" (L31).
   - [I] This is a change from S0472, whose title promises "source versus interpretation" but whose text does not tag claims by category.
3. **The boundary "Do NOT" list (L106–125).** The new session must not:
   - redesign KnowledgeOS;
   - invent bounded contexts prematurely;
   - introduce implementation classes, APIs, schemas or technologies;
   - declare a technique an architectural decision;
   - treat ML as automatically applicable to agents;
   - assume mathematical equivalence where there is only analogy.

   Anything else is recorded as a "Candidate / hypothesis requiring later architectural investigation."
   - [I] This tightens S0472, which named contexts (Inference and Assessment Context), a domain service (MethodSelector) and CamelCase domain objects.
4. **Governance and sovereignty principle (L367–382).** "A method may produce evidence for a decision without becoming the authority that owns the decision." It has eight questions, e.g. "Can the method silently become authoritative?" and "What happens when methods disagree?"
   - It restates S0472's EP-00 as Candidate Principle P-06 (L1514–1516) and widens it from "epistemic authority" to "epistemic or governance authority".
5. **Nine lenses (L179–426).**
   - DDD (L187–203): do not force concepts into Aggregates.
   - Zero (L207–226): widened from S0472. It is now "before this inference, **decision, or knowledge claim** is legitimate", and the list adds invalid starting states and hidden prerequisites.
   - Leonardo (L230–261): widened from "adequacy" to "represented, transformed, simplified, visualised, understood", with Reality/Observation ≠ Representation ≠ Pattern ≠ Inference.
   - Epistemic (L265–301).
   - Evidence & Provenance (L305–322).
   - Deterministic Assurance (L326–363): a four-way distinction, deterministic ≠ stable ≠ statistically supported ≠ governed/assured result. This is new.
   - Governance (L367–382).
   - Architecture (L386–401): "Do not decide this prematurely."
   - AI Engineering (L405–426): applied only after the source concept is understood; "Explicitly mark analogies as analogies".
6. **Critical distinctions, 13 of them (L554–584).** New against S0472: Inference ≠ Prediction, Similarity ≠ Identity, Correlation ≠ Causation, Confidence ≠ Assurance, Statistical ≠ Practical Significance, Algorithm ≠ Domain Capability, Method ≠ Authority.
   - The second list in the Knowledge Transfer Document (L815–831) adds Representation ≠ truth and Decision ≠ truth.
7. **The epistemic chain is presented as "established" (L793–833).** It is the seven-stage chain, now called "A central KnowledgeOS distinction".
   - [I] It first appears in S0472 L1644 as a fresh proposal ("I would now distinguish"), so its status is promoted within about seven minutes. The claim that "many of its methods make these distinctions explicit" (L833) is a transfer claim, not a source fact.
8. **Candidate principles P-01 to P-08 (L1490–1526).** They are Constituted Inference, Evidence Separation, Complexity Control, Sufficient Evidence, Stability Matters, Method Is Not Authority, Derived Structures Remain Derived, and Simpler When Equivalent. They are "should **not yet be promoted** to KnowledgeOS constitutional principles."
   - P-01 (L1496) puts representation, evidence scope and assessment criterion inside constitution "before method selection".
   - [I] This is a sharper version of Z-SL-01. In S0472 the constitution was a precondition of the learning method.
9. **Hedging changes against S0472.**
   - Bias–variance is now "potentially more bias… potentially less variance", with "should not be translated mechanically into LLM behaviour" (L1038–1054).
   - Sparsity is now "Sparse must not mean insufficient… subordinate to evidence sufficiency" (L1024–1028).
   - Zero is a "research hypothesis, not an architecture decision" (L898–900).
   - Evidence separation is a "potential KnowledgeOS invariant" (L967), down from "candidate architectural invariant".
   - Bagging carries a precondition: "multiple noisy, approximately unbiased models" (L1105).
   - The one-SE rule is widened to "simpler / cheaper / more explainable" (L1069–1070).
10. **Method-analysis template (L430–464).** It has 20 fields, from "What the book actually says" to "Transfer risk / analogy boundary" and a recommendation.
    - Classification vocabulary, five values: **ADOPT / ADAPT / INVESTIGATE / RECORD ONLY / REJECT** (L459–463, defined at L1628–1650).
    - [I] This differs from S0472 L2245 (Adopt / Adapt / Research / Reject): Research is renamed INVESTIGATE and RECORD ONLY is added.
11. **Candidate domain concepts, 18 of them (L1417–1459).** They are "not architecture decisions" and must be "validated against the broader KnowledgeOS domain before adoption".
    - New against S0472: LossModel, MethodApplicability, EvidenceSelection, PatternDiscovery, LatentFactor, KnowledgeDependency.
    - [I] These remain CamelCase domain objects, in some tension with item 3's ban on premature contexts and classes.
12. **Technique catalogue EP-01 to EP-16 with ratings (L1463–1486).**
    - EP-03 is renamed "Loss-Based **Method** Selection" and EP-13 "Graph-Based Structural Ranking" (S0472: "Graph Centrality").
    - EP-16 is rated Very High; EP-09 to EP-14 are High; EP-15 is Medium/High.
    - EP-00 is not listed as a technique; it became P-06.
    - "Research candidates, not accepted capabilities" (L1486).
13. **Reported book facts carried forward**, each with a stripped citation (see the source-wide note):
    - the book is not a catalogue (L734);
    - supervised framing of inputs and outputs (L894);
    - **new against S0472:** smoothing-spline regularization and effective degrees of freedom (L919);
    - Chapter 7 is mandatory (L941);
    - leakage before CV: only "extremely optimistic", without S0472's numbers (L957);
    - ridge and lasso (L975); one-SE (L1064); bootstrap (L1079); bagging (L1105); RF (L1135); boosting shrinkage and randomization (L1171);
    - the unsupervised chapter including spectral clustering (L1206); graphical models and hidden nodes (L1289–1294); Chapter 18 with p≫N and FDR (L1366–1379, L1397).
14. **KnowledgeOS orientation, reported state (L744–759).** Engineering knowledge must be evidence-based, governed, traceable, context-aware, distinguishable from raw observations, subject to explicit assurance, separated from agent behaviour, and protected from accidental authority transfer. Agents "should not silently become the sovereign owners of engineering knowledge".
15. **Session procedure.**
    - The fresh session should "not continue from the accumulated conversation implicitly" (L3).
    - Pipeline: SOURCE → FACT → METHOD → CONCEPTUAL ABSTRACTION → DDD → LENS → APPLICABILITY → CANDIDATE KNOWLEDGE (L45–61).
    - Output order: Parts I–XI (L590–640).
    - Final quality test: 12 questions (L668–685).
    - Document metadata (L697–702): "Research / extraction only", "No architectural decision", "Decision authority: None assigned".
16. **Graph relationships offered (L1300–1310).** "Claim depends on Evidence", "ADR supersedes ADR", "Pattern explains Observation", and others. "A cluster must not automatically become a bounded context" (L1228). "The original evidence must remain authoritative" (L1283).

**Internal tensions [I]:**
- **a. Anchoring risk.** The book is declared the "primary source of truth" (L31), and the session is told to extract first. But the handover pre-loads its ratings, principles and catalogue (L1463–1526). The fresh session is anchored on prior interpretation, which works against the "Extract first" rule.
- **b. The ordering rules differ.** L8 gives three stages (extraction, DDD, applicability). L45–61 gives eight. L1692 gives four (extract, interpret, transfer, architect).
- **c. The pipeline puts Representation before Inference Problem (L1540–1548), but P-01 puts representation inside constitution.** The ordering ambiguity of S0472 (a) is carried over unresolved.

---

## Cross-source table

| Theme | S0472 | S0473 | Relation |
|---|---|---|---|
| Source vs interpretation | promised in the title, not tagged | four mandatory tags (L95–100) | S0473 corrects S0472 |
| Classification vocabulary | Adopt/Adapt/Research/Reject (L2245) | ADOPT/ADAPT/INVESTIGATE/RECORD ONLY/REJECT (L459–463) | changed: renamed and extended |
| Method ≠ authority | EP-00, "epistemic authority" (L2087) | P-06 "epistemic or governance authority" (L1516); governance lens (L382) | widened |
| Evidence separation | "candidate architectural invariant", 3 then 5 roles (L744–764, L1738) | "potential invariant" (L967); P-02 (L1500) | hedged; the wording is nearly identical |
| Epistemic chain (7 stages) | new proposal (L1644) | "established", "central" (L795) | status promoted within one conversation |
| Zero lens | before inference (L192) | before inference, decision or knowledge claim (L211) | widened |
| Problem / Representation order | inconsistent (L405–417 vs L2104–2111) | P-01 vs pipeline L1540–1548 | unresolved in both |
| Architecture | contexts and a domain service named, "not decisions yet" | bans premature contexts, classes, APIs (L110–121) | restricts |
| Bias–variance transfer | unhedged (L651–661) | "potentially", "not mechanically" (L1038–1054) | hedged |
| Sparsity | "minimal sufficient" plus "not minimal at all costs" | "must not mean insufficient" (L1026) | tension resolved |
| EP catalogue | 16 + EP-00, unrated, plus a 15-item star ranking | 16, rated (L1467–1484) | renamed EP-03/EP-13; ratings differ from the S0472 ranking |
| Deterministic ≠ stable ≠ statistical ≠ assured | absent | new (L341–363) | new in S0473 |

## Lineage note [I]
- S0473 is a handover summary of S0472 from the same conversation. The timestamps are 14:19:24 and 14:26:30 on 2026-08-24, and S0473 L1 says "this session has become too long".
- Both share their vocabulary and structure: the EP-01 to EP-16 identifiers, InferenceProblem, DerivedStructure, the Zero and Leonardo lenses, the seven-stage chain, and the same pipeline diagram.
- Key principles are restated almost word for word (S0472 L762 against S0473 L1500; L2087 against L1516).
- The two count as **one line of support, not two**. S0473's "established"/"central" labels for S0472 ideas are a later synthesis restating an earlier source. They are not confirmation.
- Both depend on outside material that is not in the window:
  - the statistics book, whose citations are stripped, so every book fact is reported, not verified;
  - earlier definitions of the "Zero lens" and "Leonardo lens", used as already established;
  - the reported existing KnowledgeOS assurance and evidence architecture.

## Files opened
1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C136-S0472-S0473/BRIEF-W-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-141924-elements-of-statistical-learning-source-versus-interpretation.md` (S0472; L1–600, 601–1450, 1451–2245)
5. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-142630-session-handover-package-for-book-extraction-and-ddd-analysis.md` (S0473; L1–850, 851–1696)
6. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`: searched only, with a targeted fixed-string grep for the two source paths, as the brief allows. It was not read whole.

## Commands and searches
1. `grep -n -F -e "20260824-141924-elements-of-statistical-learning-source-versus-interpretation.md" -e "20260824-142630-session-handover-package-for-book-extraction-and-ddd-analysis.md" <CORPUS-ALLOWED.tsv full path>` and `wc -l <S0472 full path> <S0473 full path>`
2. `sha256sum <S0472 full path> <S0473 full path>`

Nothing else was opened or run: no git history, no globs, no recursive searches, no directory listings. No scratch files were written, nothing was copied or edited, and nothing was sent outside. No file in the window was refused, and no "(access)" items arose.
