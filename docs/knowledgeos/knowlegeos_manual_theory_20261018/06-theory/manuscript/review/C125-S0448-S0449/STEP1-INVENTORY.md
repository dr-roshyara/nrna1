C125 STEP 1: BLIND INVENTORY

**Starting-context disclosure (D-T1)**
- **Instruction files I was given.** The user's global `~/.claude/CLAUDE.md` (Anthropic SDK notes), the project `CLAUDE.md` (an overview of the voting platform) and the project `.claude/CLAUDE.md` (EP-01 process, frozen methodology, DDD discipline, End-of-Commission checklist, Session Completion Report). I used none of them, apart from the general habit of keeping facts, interpretations and recommendations apart. That habit is also in REVIEWER-INSTRUCTIONS, and I applied it from there.
- **Repository state shown to me.** The branch is `election-flow-updated`. The status listed modified files (including `.../tmp/corpus-reading/START-TIMES.tsv`) and untracked files. Not used.
- **Recent commit subjects shown to me.** Five subjects: theory turn 3, §9.23.5–9.23.6, the C124 settlement, "C125 draft reworked (W9)", and the Question G/U3 decision records. I did not use them, and I did not open the files they name.
- **Other injected text.** My agent system prompt as an independent reviewer (read-only; open only the listed files), the commission message, attribution and git-commit guidance, and MCP server instructions. I used the system prompt and the commission. I did not use the rest.

**Allowed-list check.** S0448 is on CORPUS-ALLOWED.tsv line 110 and S0449 on line 111, both with status "match". `wc -l`: S0448 has 2676 lines and S0449 has 1052, which agrees with the brief. Both were read whole, in consecutive parts.

**Depth.** S0448: full. S0449: full. Neither is purely operational. Both are argument and synthesis with diagrams, so I did not skim either.

---

## S0448: pattern recognition, "twelve KnowledgeOS statistical techniques"

The file holds **two replies**:
- **Reply 1** runs from line 1 to line 1423. It extracts techniques "KOS-NN" from a statistical pattern-recognition textbook (Wiley; DOI cited at l.2675).
- **Reply 2** starts at **line 1425**, after a stray `### ` at l.1424, and runs to l.2676. It says "more rigorously". It applies a "Zero Lens" plus eight further lenses, scores the methods and revises Reply 1.

Both replies call an earlier analysis of a statistical-models and causal-inference book "the previous extraction" (l.84, 1229, 1351, 1375). Following the outside-authors rule, I refer to that book's author by role only.

1. **Statistical results are analytical evidence; KnowledgeOS assigns their epistemic status** (l.1163–1183, 2540–2542). The knowledge domain stays independent of the statistical engine. `StatisticalAnalysis` is the anti-corruption boundary (l.1187–1223), and stochasticity stays inside a reproducible analysis boundary, outside the semantic core (l.2146–2148). *Boundary or domain rule.*
2. **Reject/abstain is a valid outcome.** This rests on the book's Bayes reject option (l.48–90). Graded outcomes replace TRUE/FALSE: SUPPORTED, WEAKLY_SUPPORTED, INCONCLUSIVE, INSUFFICIENT_EVIDENCE, CONTRADICTED, OUT_OF_SCOPE (l.75–82). "Invariant A" is worded as "may abstain" (l.1353–1355). *Concept and rule.*
   - [I] Deontically, Invariant A is a permission, not an obligation. A system that always abstains satisfies it, so this is the trivial-solution case. No "must accept when …" counterpart is given.
3. **Reliability ≠ accuracy (discriminability vs calibration)**, as "Invariant B" (l.192–217, 785–822, 1359–1363). Accuracy, reliability, calibration and uncertainty are separate dimensions. There is also a per-agent reliability record, `AgentReliability` (l.811–820). *Distinction.*
4. **Stability under perturbation is an epistemic property** (l.357–409, 1365–1369). The perturbations are documents, evidence subset, time window, model and reasoning path. There is a worked example, "stability = 0.80" (l.396).
   - [I] The heading "Never treat stability as optional" is stronger than its body, which says only "epistemically weaker".
   - [I] The 0.80 is a modal-agreement fraction, and no definition is given.
5. **Multidimensional assessment instead of one confidence number** (l.413–434, 856–881). `KnowledgeAssessment` (l.417–426) and `KnowledgeQuality` (l.869–879) list overlapping but **different** dimension sets.
   - [I] Two schemas for one concept, a homonym risk.
6. **Independent validation: construction evidence must not automatically also be validation evidence** (l.223–252). It is called "a critical architectural invariant". Resampling is generalised to `RobustnessByResampling` and "Evidence Perturbation Validation" (l.258–297, 1683–1707). *Invariant.*
7. **Drift: knowledge valid at T1 may stop generalising** (l.438–505). The proposed record is `Validity{valid_from, valid_until, observed_environment, applicability_conditions, drift_status}`, with the signal KNOWLEDGE_REVALIDATION_REQUIRED. *Temporal concept.*
8. **Discovery produces candidates, not knowledge** (l.2267–2269). Discovered structure is DISCOVERED_STRUCTURE until validated (l.638–648). Community ≠ bounded context; "community detection discovers structure; it does not establish ontology" (l.1004–1020, 1905–1907). Link prediction yields only CANDIDATE_RELATIONSHIP, never FACT (l.1049–1053, 1930–1940). *Invariant or boundary.*
9. **Anomaly ≠ error** (l.509–547). Outliers may be errors, contamination or new structure, and ANOMALY_DETECTED triggers INVESTIGATE. Missing data and evidence completeness are covered by `EvidenceCoverage{required, available, missing, assumed, inferred}` (l.551–592). The "62% → cannot safely elevate" example has no threshold rule (l.583–590).
10. **Risk-based decision** (l.94–140, 826–852). A loss matrix with false-positive and false-negative costs sets the threshold (the ROC tie-in). **Competing explanations** H1–H5 are compared rather than one being confirmed (l.301–353). There is a complexity penalty (MDL): "complexity must be justified", not "simplest wins" (l.915–943).
11. **Evidence fusion must not blindly average.** Independence, authority, provenance, freshness and correlation all have to be modelled (l.725–781). There is also an evidence or feature selection idea, "minimal sufficient evidence", with Markov-blanket `ContextBoundarySelection` (l.652–721, 1628–1648). This is tagged for a research spike.
12. **Reply 2: KnowledgeOS is "not primarily a classifier" but an "epistemic evidence-analysis and knowledge-maintenance system"** (l.1484–1520). The Zero Lens problem table appears at l.1462–1478.
13. **Three statistical jobs (Assessment, Discovery and Structure engines), not one generic StatisticalEngine** (l.2184–2302). The heading says "four different statistical jobs" (l.2184) but the body shows three. *Source defect.*
14. **Method ladder, levels 0–5**, from deterministic statistics up to complex predictive models, used in that order (l.2407–2491). **There is no universally best method**, so method selection is a policy, not a hard-coded algorithm (l.2607–2671). *Rule.*
15. **The uncertainty model is not necessarily Bayesian** (l.2372–2403). This explicitly corrects the earlier high Bayesian placement. *Change over time inside the source.*
16. **Contradictions and changes between Reply 1 and Reply 2:**
    - Reply 1 has 12 P0/P1 techniques (l.15–28).
    - Reply 2 has a new list of 13 P0 items (l.2550–2564). Rule induction, bootstrap and missing-data awareness are added. Classification and evidence classification drop out of P0.
    - Bayesian inference is "implementation option, not core" at l.32, rated 5/5 at l.1550, and placed in P1/P2 by l.2589–2603.
    - Reply 1 sets the drift and anomaly lists in Layer 1 (l.1061–1076), against a different Phase K1 list (l.1301–1312).
17. **Source defect: KOS numbering drift.** The table has KOS-01 to KOS-12, with KOS-11 Cluster and KOS-12 Graph (l.27–28). The body numbers KOS-11 as Missing Data (l.551), KOS-12 as Cluster (l.596), and continues up to **KOS-20** (l.947), though the title says "twelve".
18. **Source defect: the score table "Overall" (l.2156–2176) is not the unweighted mean of the seven lens columns** in 12 of 19 rows, and no weighting is stated.
    - Examples: logistic regression has a mean of 3.43 against a stated 4.0; cross-validation 3.29 against 4.0; stability 3.86 against 4.6; feature selection 4.14 against 4.6.
    - Computed locally (command listed below). The source labels these scores as its own assessment, not the book's (l.2178).
    - The table's seven columns omit the Zero and Determinism lenses.
19. **Open questions in the source:** Markov-blanket context selection (a spike, l.1648), and agent-specific epistemic trust "eventually" (l.822).
    - [I] There are no thresholds for abstain/accept, and no owner for any of the invariants.
    - [I] The book claims are all reported, not quoted. The citations end in `utm_source=chatgpt.com` (l.2675–2676), so the text is a generated synthesis of a textbook, and its claims about the book are second-hand.

## S0449: *Causal Inference: What If*, association versus intervention

The file holds **one reply** (l.1–1052). It continues the S0448 conversation and calls S0448's book "the first book" (l.3, 743, 993).

1. **Association ≠ causation.** Causal comparison is the same population under different interventions; association compares subsets selected by what actually happened (l.25–42). Observational and causal knowledge "must **never** have the same epistemic status" (l.48–85). *Central distinction, with a strong quantifier.*
2. **Four epistemic result types that must not collapse: Descriptive, Associational, Causal, Counterfactual** (l.776–806). The formal contrast is P(defect|review) against E[Y|do(review)] and the individual-level Y(review) ≠ Y(no review). Counterfactual is "generally much harder to identify than" causal (l.806).
   - [I] The notation mixes P and E, and the individual-level line states that an effect exists, not its direction.
   - [I] This extends S0448 l.179, which had three classes (descriptive/associative/causal).
3. **Identification before estimation** (l.197–250). An effect is identifiable when the assumptions imply a single value compatible with the data. If it is not identified, ABSTAIN. The ordering is IDENTIFIABILITY → ESTIMATION → UNCERTAINTY → ROBUSTNESS → EPISTEMIC STATUS.
   - [I] The branch is binary. Partial identification (bounds) is an intermediate outcome the source does not mention.
4. **Proposed constitutional principle 1** (l.979–981): SHALL NOT promote associational → causal without five things: a causal question, an identified intervention and comparator, declared assumptions, an identifiability assessment, and an uncertainty/sensitivity assessment.
   - [I] These are necessary conditions, not sufficient ones, and no enforcing operation or owner is named.
   - **Principle 2:** preserve predictive validity ≠ causal validity (l.983–987). Prediction ≠ causal inference, because predictive variable selection is not causal selection (l.725–737).
5. **The causal question as a schema:** population, intervention, comparator, outcome, time horizon, estimand (l.89–141). It is "an epistemic schema", not merely a method.
6. **Causal claims are counterfactual claims, with at most one potential outcome observed per unit** (l.145–193). A claim carries observed evidence, a counterfactual estimand and identifying assumptions.
7. **Assumptions are first-class objects with provenance and status:** exchangeability, positivity, consistency (l.254–286). Data alone are insufficient for observational causal inference.
8. **Semantic vs causal relations.** A `CausalGraph` has explicit edge semantics; do not merely add `causes` to the knowledge graph (l.290–330).
9. **Bias lenses:**
   - confounding produces CAUSAL CLAIM REVIEW → ABSTAIN when exchangeability is not established (l.334–378);
   - selection bias asks "why are these observations present in the evidence set?" It holds even after randomization, as reported from the book (l.382–415);
   - measurement bias makes the observation mechanism part of the evidence model (l.419–441).
10. **Positivity read as evidence coverage/generalisability** (l.445–479), with a "POSITIVITY / GENERALISABILITY WARNING".
    - [I] This merges two meanings. Positivity is overlap within the target population; transportability to an unsampled population is a different condition. Homonym risk.
11. **Consistency read as a well-defined intervention** (l.483–513). This relies on the book's "multiple versions of treatment", and the source ties it to ubiquitous language and precise concepts.
12. **Target trial → "Target Experiment / Target Decision"** (l.559–614). Its parts are eligibility, treatment, comparator, assignment, time zero, follow-up, outcome, estimand and analysis plan. The open question is whether historical evidence can emulate it.
13. **Time-varying knowledge** (l.618–673). Earlier decisions affect later evidence, and treatment-confounder feedback biases traditional adjustment.
14. **Sensitivity and triangulation** (l.677–721). Several methods, assumptions and graphs are run; the result is ROBUST or SENSITIVE TO ASSUMPTIONS. The intervention loop is OBSERVE → HYPOTHESIZE → INTERVENE → … → UPDATE, which the source calls "organizational learning" (l.517–555).
15. **Concepts over estimators.** The star ranking is at l.810–841. There are 21 proposed layer primitives (l.851–878), and the pipeline is at l.884–931. Causal reasoning sits inside the evidence → assurance → knowledge transition, not in a separate subsystem (l.935–973).
16. **Open question, stated as the next research step:** "a formal taxonomy of claim types and corresponding inference obligations" (l.1052). The combined decision hierarchy is QUESTION → claim kind → … → EPISTEMIC STATUS (l.1001–1040).
    - [I] Its "ABSTAIN" means not identified. S0448's abstain means insufficient evidence, reliability or risk. The same word has two triggers, and they need reconciling.

## Cross-source table

| Theme | S0448 | S0449 | Relation [I] |
|---|---|---|---|
| Abstain | reject option on risk or evidence (l.48–90, 1353) | not identified → ABSTAIN (l.226, 919) | same term, different trigger |
| Claim kinds | descriptive/associative/causal classes (l.179) | four types incl. counterfactual (l.778–787) | refined; claim-type taxonomy opened as research (l.1052) |
| Robustness | stability/perturbation, resampling (l.357, 1707) | sensitivity across assumptions and graphs (l.677–721) | parallel: data perturbation vs assumption perturbation |
| Coverage | `EvidenceCoverage`, completeness (l.569–590) | positivity as coverage (l.445–479) | overlapping; S0449 merges positivity with generalisability |
| Selection | evidence/feature selection for prediction (l.652–721) | predictive selection ≠ causal selection (l.725–737) | S0449 restricts S0448's evidence-selection idea |
| Graph | relational knowledge graph, communities, links (l.947–1053) | causal graph with explicit edge semantics (l.290–330) | S0449 separates semantic and causal edges |
| Boundary | statistics produce evidence; KOS assigns status (l.2542) | causal inside the evidence → assurance → knowledge path (l.971–973) | consistent |
| Method choice | no best method; method policy (l.2613–2617) | question and identifiability before method (l.997–999) | S0449 puts a gate before S0448's policy |

## Lineage note
- Both files are one conversation, in order: earlier causal-models book (not in this window) → S0448 → S0449. Both are generated syntheses of published textbooks; S0448's citations carry chatgpt utm tags.
- They share vocabulary and structure: the "Zero Lens" plus numbered lenses, ratings, "constitutional principle/invariant", and ACCEPT/ABSTAIN pipelines. S0449 explicitly reuses S0448's method ("the same Zero Lens + multiple architectural lenses", l.11).
- They are therefore **one line of support, not independent confirmation**. Each one's agreement with the earlier book's analysis is self-referential.
- Inside S0448, Reply 2 revises Reply 1 (Bayesian placement, the P0 list). The later reply should be read as superseding where they conflict, but the source itself says so only for Bayesian inference (l.2372–2376).
- I did not check the claims attributed to the textbooks: the books are not on the allowed path for this commission.

Independence is process independence, not personal independence.

## Files opened
1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C125-S0448-S0449/BRIEF-W-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-032208-pattern-recognition-twelve-knowledgeos-statistical-techniques.md` (Read in four parts: 1–700, 700–1399, 1400–2099, 2100–end)
5. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-032635-causal-inference-what-if-association-versus-intervention.md` (Read in two parts: 1–550, 550–end)
6. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (targeted grep only, for the two paths)

## Commands run
1. `grep -n -e "<S0448 filename>" -e "<S0449 filename>" .../corpus-access/CORPUS-ALLOWED.tsv; wc -l <S0448 full path> <S0449 full path>` (each file named by full path)
2. `sed -n '2158,2176p' <S0448 full path> | python3 -c "<recompute the mean of the 7 lens columns per row, compare with Overall>"`

No scratch files were written, no globs, recursive searches, directory listings or git commands were used, and nothing in the repository was edited.
