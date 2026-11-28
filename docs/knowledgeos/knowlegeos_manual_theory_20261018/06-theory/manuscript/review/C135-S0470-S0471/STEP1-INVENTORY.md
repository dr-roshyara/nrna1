C135 STEP 1: BLIND INVENTORY

Window reviewer W (Opus), transition review, step 1 only. Rulebook v1.4. Process independence: I did not write the Professor's drafts and did not see them, but I run under the same harness and model family as the lane. This is independence of process, not of person.

## 0. Starting-context disclosure (D-T1)

| Context item | Content (short) | Used? |
|---|---|---|
| User global CLAUDE.md (`~/.claude/CLAUDE.md`) | Anthropic SDK, model IDs, prompt-caching notes | Not used |
| Project `CLAUDE.md` (election platform overview) and `.claude/CLAUDE.md` (EP-01, DDD discipline, methodology freeze, documentation rules, session and commit rules) | PublicDigit product and process rules | Not used for the inventory. It did not affect any item. I followed none of its write, plan or session-log duties, because this commission is read-only. |
| Agent system prompt (independent reviewer, read-only, list every file and command) | Role and fixed limits | Used throughout. It set access, read-only working and the file/command list at the end. |
| Git status snapshot (branch `election-flow-updated`; modified, deleted and untracked files, including a KnowledgeOS `START-TIMES.tsv` and a `knowledgeos_theory_extraction_chatgpt_20261127/` folder) | Repository state | Not used. I opened none of those files and ran no git command. |
| Recent commit subjects (C134 settled with §8.128 v2; C135 draft with §8.129 (S0470, S0471) and step-1 brief; C133; EKS-102) | Commit history summary | Not used. I note that the subject lines name §8.129 as the Professor's section for these sources. I did not open it. |
| Commit-attribution reminder; MCP server instructions (Claude Data, Docs, Meetings, easel) | Harness text | Not used. |
| Caller message (open the brief, step 1 only) | Commission | Used. |

## 1. Sources and reading

| S-ID | Lines (wc) | Read | Replies | Depth judgement |
|---|---|---|---|---|
| S0470 | 1658 (matches brief); ends with a newline | whole, in 3 consecutive parts (1–600, 600–1159, 1160–1658) | one reply, beginning at L1 ("Yes. If we apply only the Zero lens and the Leonardo da Vinci lens…") | **full**: argued theory prose with formal definitions, not an operational source |
| S0471 | 2041 (matches brief); ends with a newline | whole, in 3 consecutive parts (1–699, 700–1399, 1400–2041) | one reply, beginning at L1 ("Yes. I read the uploaded 476-page Chinese edition…") | **full**: argued theory prose, formulas and principles |

Both sources are on CORPUS-ALLOWED.tsv (rows 127 and 128, status `match`).

Notes on form:
- Both files show converted chat output. Display maths is set off with bare `[ … ]`, and some lines carry `===` rendering artefacts (S0470 L619, L866, L1222, L1511, L1531; S0471 L260, L273, L412, L444, L465, L587).
- Citation markers were stripped, leaving trailing blanks (for example S0470 L24, L67, L149, L735; S0471 L7, L89, L173). Every claim about "the corpus" or "the book" is therefore **reported, not shown** in these files.

## 2. S0470: "Zero and Leonardo lenses on the adaptive inference kernel" (2026-08-24 14:06)

The reply applies two KnowledgeOS lenses to a technique "we just proposed" in an earlier turn: request, kernel, problem reduction, inference router, cheapest adequate model, verification (L1, L30–44). Items are ranked, most important first.

1. **Epistemic Readiness, proposed as a new kernel primitive** (L940–965): ER = f(PrerequisitePresence, ContextCompleteness). The states listed at L958–965 are NOT_READY, BASIS_MISSING, CONTEXT_INCOMPLETE, READY, READY_WITH_BOUNDARY and BLOCKED.
   - The candidate **Epistemic Readiness Principle** (L1636–1638) keeps four things apart: absence of constitutive prerequisites, incomplete context, contextual conflict and genuine unresolved uncertainty. Expensive inference is withheld until the prerequisites and the decision-relevant bounded context are established.
   - Closing claim (L1658): the lenses should be part of the kernel's execution control, not only validation lenses.
2. **Distinction: a prerequisite condition is not an epistemic condition** (L73–115, L147–149). UNKNOWN is distinguished from NO_BASIS, NOT_APPLICABLE and CONTRADICTORY.
   - "Absence of a constitutive prerequisite is not an epistemic state" is attributed to the corpus (L149, reported).
   - Missing inputs must not be read as low confidence (L69). A worked example sits at L119–145.
3. **Z-KOS Computational Gate** (L199–239): if Prerequisites(M,Q) = R and R ⊄ AvailableKnowledge, then Inference(M,Q) = ⊥, meaning NoBasis, which is neither False nor UnknownState.
   - Rule: "fail before inference."
   - The source presents Zero as an epistemic safeguard, an architectural invariant and a computational optimisation at once (L189–193).
4. **Presence and completeness are different questions** (L271–336). Zero asks whether the prerequisite is present; Leonardo asks whether the context is complete enough. The source takes this as a two-dimensional gate (L340–370).
   - [I] The 2×2 diagram at L344–360 is internally unclear. Only one row is labelled ("ZERO ABSENCE"), yet that row contains a "PARTIAL BASIS" cell. That conflicts with item 5: if any B_i = 0, the result is NO BASIS whatever the completeness.
5. **Two scores, not one confidence** (L374–406): B ∈ [0,1] is basis completeness and C ∈ [0,1] is context completeness. Neither is generic confidence.
   - "Zero is partly binary" (L410–438): B_i ∈ {0,1}, and ∏B_i = 0 gives NO_BASIS "even if every statistical model is extremely confident". The source calls this an anti-hallucination mechanism; it gives no evidence for that.
   - [I] The source does not reconcile B ∈ [0,1] with a binary product, and "partly" is left undefined.
6. **Context completeness as coverage** (L444–480): a ratio of relevant dimensions covered to dimensions required, then a vector (c_1…c_n).
   - The vector shows *where* the gap lies, which enables targeted evidence acquisition (L484–514).
   - The **Evidence Acquisition Planner** is proposed as a kernel capability (L518–550).
7. **Evidence selection as constrained optimisation** (L586–681): E* = argmin Cost(E) subject to Prerequisites(E) = 1, ContextCompleteness(E) ≥ τ and, "eventually", Assurance(E) ≥ A_required. The goal is the intersection of "sufficiently complete" and "minimal relevant context" (L572–582).
   - [I] The threshold is named C_required (L605) and τ (L629) for the same thing.
   - [I] Assurance is undefined.
   - [I] Monotonicity of completeness in E is assumed but not stated.
   - [I] Hardness and cost of the optimisation are not discussed (it is set-cover-like in general).
8. **Execution gate and readiness as formulas, with drift between versions:**
   - L993–1019: ExecuteInference ⟺ B = 1 ∧ C ≥ C_min ∧ RiskCompatible; otherwise AcquireMoreEvidence, ABSTAIN or ESCALATE.
   - L1509–1518: Ready(Q,E) = B(E) ∧ C(E,Q) ≥ τ_C ∧ K(E) = 1.
   - Model choice follows only if Ready: M* = argmin [Compute(M) + ExpectedLoss(M)] subject to Assurance(M) ≥ A_Q (L1528–1542).
   - [I] RiskCompatible appears in the first gate and K in the second. Neither formula contains both.
   - [I] The "iff" claims necessity and sufficiency, but L1418 weakens it ("Only READY should *normally* enter").
9. **State vocabulary changes within the reply (change over time):**
   - L1348–1376: NO_BASIS (Zero failure), INSUFFICIENT_CONTEXT (Leonardo failure), UNKNOWN (context established but the inference is unresolved), and "perhaps a fourth" CONTEXT_CONFLICT (L1368–1390).
   - The table at L1394–1418 uses R = (B, C, K) with outcomes NO_BASIS, INCOMPLETE_CONTEXT, CONFLICTED_CONTEXT and READY.
   - [I] So three state vocabularies exist (item 1, L1352–1370, L1411–1416). UNKNOWN is missing from the final table. NOT_APPLICABLE (L96) and READY_WITH_BOUNDARY, BLOCKED and NOT_READY (L959–964) are never defined or used again. INSUFFICIENT_CONTEXT and INCOMPLETE_CONTEXT are synonyms.
10. **Compression must preserve epistemic readiness** (L1172–1227), offered as a new invariant: ER(Raw) = ER(Compressed) for the intended decision, "or at least a formally accepted bound on the difference".
    - Zero and Leonardo act as optimisation safety constraints (L1204).
    - Escher ("what invariant survives transformation") is foreseen as a third member of a "safe compression triad" (L1231–1263).
11. **Context is part of knowledge identity** (L723–805): KnowledgeKey = (Context, Concept, Meaning, Version). Example: "approved" means different things in ArchitectureGovernance and in Security.
    - Attributed to the corpus: local truth ≠ context-free truth, and no concept import across contexts without translation (L725–735, reported).
    - The source also claims an efficiency gain: smaller search space and prompt, higher precision (L809–841).
12. **Bounded, not universal, completeness** (L845–890): completeness means completeness within the bounded context (Completeness_bounded context), not Completeness_universe. The target is DecisionRelevantBoundedContext.
    - DDD sets the boundary and Leonardo tests completeness inside it (L894–936).
13. **Two failure classes and actionable unknowns** (L1267–1344): a Zero failure means "cannot meaningfully start"; a Leonardo failure means "can start, but do not yet understand enough".
    - Proposed telemetry is shown at L1287–1305.
    - Unknown becomes ActionableUnknown: listing what is missing lets an agent act on it (L1336–1342).
14. **When not to retrieve, and when not to stop:**
    - Epistemic sufficiency can make retrieval and the LLM unnecessary. The example uses a known authoritative state, "state = VOTING" (L1068–1106).
    - "Enough documents" ≠ "enough context" (L1110–1138).
    - Completeness is multidimensional: f(Identity, Authority, Temporal, Semantic, Dependency, Operational, Governance, Risk), depending on the context (L1142–1166).
15. **Router cascade and kernel composition:**
    - Rule cascade (L1424–1459): basis missing, then context incomplete, then conflict, then a deterministic answer, then a simple model, then HSMM, then deeper inference, otherwise escalate.
    - The central optimisation question is "whether an LLM is needed at all" (L1548–1558).
    - Proposed components are listed at L1590–1608. The LLM sits **outside** the kernel, downstream of PrerequisiteGate, ContextCompleteness, EvidenceQualification and InferenceRouter (L1610–1628).
    - [I] EvidenceQualification (L1625) is not in the component list.
16. **Unsupported claims [I]:**
    - The O(1) gate cost and "enormous" savings (L243–267) assume a prerequisite specification Prerequisites(M,Q) already exists. Who defines it, and at what cost, is not addressed.
    - L985 merges two different controls: "do not execute" (before inference) and "do not admit the result" (after inference).
    - L1656 is reported only: the corpus says Zero "must be applied to every future kernel capability".
17. **Open questions** (my reading [I]):
    - How are prerequisite sets and the required context dimensions specified, and by whom?
    - How are τ / C_min and A_Q calibrated?
    - Kernel or application: is the Evidence Acquisition Planner kernel? The source simply asserts it is.
    - Is K binary or graded?

## 3. S0471: "PRML: adaptive inference fabric beyond the HMM/HSMM hybrid" (2026-08-24 14:12)

The reply reports reading an uploaded 476-page Chinese edition of *Pattern Recognition and Machine Learning* (PRML) and analysing it "against the same KnowledgeOS lenses we used for the previous book" (L1). Every statement about what the book says is **reported, not shown**. The book's author is named in the prose; I refer to that person as "the book".

1. **Central thesis: from a hybrid to an adaptive inference fabric** (L5, L1947–1995). EG-HTI (Evidence-Gated Hybrid Temporal Inference) ⊂ EGAIF (Evidence-Gated Adaptive Inference Fabric). EGAIF combines deterministic, probabilistic, temporal, graphical, approximate, sampling and model-combination methods, with a Risk/Cost/Assurance Router between the epistemic layer and the models.
   - Change over time: the earlier chain (deterministic, then HMM, then HSMM, then deep inference) is "too narrow" (L11–25), and EG-HTI is explicitly *not* frozen as the final architecture (L1949).
2. **Inference ≠ decision** (L77–107; P1 at L1813–1819): Evidence → Inference → Assessment → Decision, "never collapse them".
   - Link to the Gödel lens (proof ≠ truth, inference ≠ authority): posterior ≠ decision (L111–147).
   - Prohibited move: "P(state = X) = 0.97, therefore choose X" without the cost of error, the cost of abstaining and the available action (L149–163).
3. **The reject option makes abstention a first-class outcome** (L169–237; P2 at L1823–1831). Decision = argmin_a E[L(a,θ) | evidence], with a = REJECT among the actions.
   - Proposed INFERENCE_RESULT values: ACCEPT, ACCEPT_WITH_UNCERTAINTY, ESCALATE, ABSTAIN, INSUFFICIENT_EVIDENCE (L216–222).
   - This replaces the threshold rule "confidence < 0.8 → HSMM" (L189–191).
   - The source says it is "extremely compatible with Zero and Negative Epistemology" (L237).
4. **Risk-based computation** (L241–279): ExpectedTotalCost(m) = ComputeCost(m) + ExpectedDecisionLoss(m), and m* = argmin, subject to assurance.
   - Change: this replaces an earlier "Compute + ExpectedError" (L249–253).
   - The core routing question (L1164–1174): is the extra computation worth the expected reduction in decision loss? [I] In effect this is a value-of-information criterion, though not named so.
   - Escalation is non-monotone, so a high-risk case can jump directly to an expensive method (L283–319).
5. **Model selection and model uncertainty:**
   - p(M_i|D) ∝ p(M_i) p(D|M_i), with model evidence balancing fit against complexity (L323–345).
   - HSMM activation = f(duration mismatch, predictive performance, model evidence, risk, compute) replaces a manual threshold (L349–384).
   - Bayesian model averaging: p(z|D) = Σ_m p(z|D,M_m) p(M_m|D) (L388–417).
   - **State uncertainty p(Z|D,M) is distinct from model uncertainty p(M|D)**; "Total = State + Model, conceptually" (L421–452; P6 at L1873–1885).
   - [I] The "+" is conceptual only. A genuine additive decomposition holds for variance (law of total variance) or entropy (expected entropy plus mutual information), not in general. The source hedges with "conceptually".
6. **Structural Tractability Principle** (L547–606; P3 at L1835–1843): before a more powerful algorithm, reduce complexity through valid factorisation, conditional independence, sparse structure, domain decomposition and dimensionality reduction.
   - The source says graphical models are "probably even more important than HSMM" (L547).
7. **DDD as computational reduction** (L610–644): DDD boundaries lead to a smaller dependency graph, then a sparser factor graph, local inference and lower cost.
   - [I] Unstated assumption: that bounded-context boundaries coincide with conditional independences in the joint distribution. Nothing in the source establishes this.
8. **Mixture of experts mapped to bounded contexts** (L458–543; P8 at L1905–1913): p(t|x) = Σ_k π_k(x) p(t|x,k). The gate is f(Context, Domain, EvidenceType, TemporalStructure, Risk), not merely a classifier.
   - BoundedContext ≈ InferenceExpertBoundary, "not necessarily one-to-one" (L535–543).
9. **Distinctions between query types:**
   - Sum-product (marginals) ≠ max-sum (joint MAP). The argmax of a marginal ≠ the joint argmax (L678–699).
   - The three temporal queries are distinct capabilities: filtering P(Z_t|O_1:t), smoothing P(Z_t|O_1:T) and most probable sequence (Viterbi) (L705–742).
10. **Assurance of computation:**
    - Inference correctness = mathematical correctness + numerical stability + implementation validation; scaling factors are the example (L746–768).
    - Variational inference is "controlled approximation with an explicit objective"; the lower bound is monitored for convergence and correctness (L772–830; P5 at L1859–1869).
    - EM convergence must be exposed, not an opaque `fit()` (L834–896).
11. **Two forms of reduction** (L926–959):
    - *Architectural* reduction (DDD, context, schema, SNF) narrows what is legally or semantically possible.
    - *Statistical* reduction (PCA, ARD, sparse models) keeps what is computationally useful.
    - Order: DomainReduction → FeatureReduction → Inference.
    - Representation ladder (L975–989): information loss "must be explicitly measured or accepted" (L991–999).
    - Escher reading: **compression is permitted only when the information needed by the downstream decision is preserved** (L1005–1029).
12. **The temporal layer becomes polymorphic** (L1033–1088): DiscreteMarkov | HMM | HSMM | LDS | SwitchingLDS | ParticleFilter, plus a decision matrix from cheap model to escalation (L1077–1086).
    - Hierarchy, Tiers 0–7 (L1112–1160): deterministic; closed-form; structured exact; duration-aware; approximate; sampling; model combination; human/governance.
    - [I] The ordering differs from the risk ladder at L287–313 (factor graph after HSMM there, but Tier 2 before HSMM here). The source relativises both (L315–319, L1164).
13. **A deterministic epistemic model router** (L1178–1308):
    - Inputs: problem structure, evidence (completeness, provenance, quality, conflict, freshness), uncertainty, risk costs, budgets. Outputs: strategy, approximation, escalation policy, assurance level.
    - The router is deterministic; "the AI can propose, the architecture decides" (L1280–1308).
    - The sketch (L1316–1344) returns ABSTAIN if evidence is inadmissible.
    - Selection appears both as a scalar argmin and as "the admissible Pareto frontier" (L1401–1442).
    - [I] The router is called deterministic but contains statistical estimation (model evidence, validation), so "deterministic" can only mean a reproducible procedure.
    - [I] The Pareto table numbers (L1430–1437) are illustrative, not measured.
    - [I] Scalar argmin versus Pareto selection are two different selection rules, and the source does not reconcile them.
14. **Complexity control** (L1446–1481): "Do not introduce expressiveness without a complexity-control mechanism." Reported book example: Gaussian-mixture emissions in an LDS grow exponentially with sequence length. A 16-item toolbox follows.
15. **Data and state boundaries:**
    - Raw evidence ≠ derived sufficient statistics ≠ inference state (L1523–1545); data model at L1549–1587.
    - Preserve posteriors until decision time instead of point estimates (L1591–1623; P7).
    - Bayesian updating supports revision, supersession, contestation and reconciliation (L1627–1653).
    - Moksha is recast as revising an inference without treating the earlier one as immutable truth (L1657–1675).
    - Streaming / online assessment (L1485–1519).
16. **Boundary: probability is not authority** (L1679–1735): P(H|E) does not establish Authority(E) or Admissibility(E).
    - The book's machinery is an "inference substrate, not the epistemic constitution".
    - Not adopted from the book (L2023–2031): probability as truth; model output as knowledge; statistical confidence as governance authority; automatic model selection as sovereign architecture; dimensionality reduction without information-loss accounting.
    - Adopted: 17 items (L2001–2019).
17. **Lens mappings, given twice and differing** [I]:
    - Table at L1236–1254 versus the correspondence at L1921–1941. Zero: "detect insufficient prerequisites/evidence" versus "Reject / insufficient evidence". Leonardo: "context completeness" versus "Context/model conditioning". Karaka: "relational feature extraction" versus "dependency structure". Negative Epistemology: "forbidden inference paths" versus "model limitations / rejection".
    - "Strongest correspondence so far" (L1943) is an interpretive, after-the-fact mapping, not a derivation.

## 4. Cross-source table

| Topic | S0470 | S0471 | Relation [I] |
|---|---|---|---|
| What Zero means | Absence of a constitutive prerequisite; NO_BASIS is **not** an epistemic state; gate *before* inference (L69, L147–149, L199–239) | Mapped to "Reject / insufficient evidence" (L1925); INSUFFICIENT_EVIDENCE as an *inference result* (L222); Zero within evidence qualification (L1757) | **Tension.** S0471 folds Zero into the posterior-and-loss reject option, which is the conflation S0470 forbids (missing basis read as low confidence) |
| Outcome states | NO_BASIS / INSUFFICIENT_CONTEXT / UNKNOWN / CONTEXT_CONFLICT; READY etc.; ABSTAIN and ESCALATE as actions | ACCEPT / ACCEPT_WITH_UNCERTAINTY / ESCALATE / ABSTAIN / INSUFFICIENT_EVIDENCE | Two unreconciled vocabularies: readiness states (before inference) versus result states (after inference) |
| Selection objective | M* = argmin Compute + ExpectedLoss subject to Assurance ≥ A_Q (L1528–1542) | ExpectedTotalCost = Compute + ExpectedDecisionLoss subject to assurance (L255–277), plus a Pareto frontier | Same objective. S0471 calls its predecessor "Compute + ExpectedError", so its "earlier" is not S0470 |
| Compression | Must preserve ER, or a bound (L1210–1227); Zero + Leonardo + Escher triad | Must preserve decision-relevant information; loss measured or accepted (L991–1029) | Compatible; different invariants (readiness versus decision information) |
| Leonardo | Context completeness within the bounded context | "Context completeness" (L1245), later "Context/model conditioning" (L1931) | Meaning drifts in S0471 |
| DDD | Defines the boundary in which completeness is tested (L894–936) | Reduces variables and dependencies; experts ≈ bounded contexts (L535–543, L610–644) | Complementary. Both assume the boundary is given |
| Conflict | K = contextual consistency as a gate dimension (L1394–1418) | `evidence.conflict` as a router input (L1201) | Gate versus router input: not aligned |
| LLM / AI role | LLM outside the kernel, downstream of gates (L1610–1628) | "AI can propose, the architecture decides"; router is deterministic (L1304–1306) | Consistent |
| Authority | Authority as a prerequisite and context dimension (L131, L423, L473) | Probability does not establish authority or admissibility (L1679–1703) | Consistent |

## 5. Lineage note [I]

- **Shared origin, likely.** Both replies are dated 2026-08-24, six minutes apart (14:06, 14:12), and sit in the same `kernel/` folder. Both start with "Yes." and continue an earlier proposal: S0470's "Adaptive Inference / AI Efficiency Kernel" with inference router, HSMM and verification (L1, L30–44); S0471's HMM/HSMM hybrid "EG-HTI" from a "previous book".
- **Shared vocabulary.** InferenceRouter, EvidenceQualification, Assurance, HSMM, ESCALATE/ABSTAIN, and the Compute + ExpectedLoss objective.
- **Neither cites the other.** S0471's reference to an earlier "Compute + ExpectedError" formula (L249) does not match S0470, which already uses ExpectedLoss. So they are probably sibling continuations from one parent conversation (or parallel threads), not one source restating the other.
- **Consequence.** Count them as one line of support for shared claims (router, cost-plus-loss objective, abstention, compression invariant), not as independent confirmation.
- **Further reported material.** Both rely on material not in the window: an "existing KnowledgeOS lens corpus" (S0470) and an uploaded book plus an earlier book (S0471). Those claims are reported, not shown.

## 6. Files opened

1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C135-S0470-S0471/BRIEF-W-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-140628-zero-and-leonardo-lenses-on-the-adaptive-inference-kernel.md` (S0470; Read 1–600, 600–1159, 1160–1658)
5. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-141231-bishop-prml-adaptive-inference-fabric-beyond-hmm-hsmm-hybrid.md` (S0471; Read 1–699, 700–1399, 1400–2041)

`CORPUS-ALLOWED.tsv` was searched only by the targeted grep below, not opened in full.

## 7. Commands and searches run

One Bash call, two commands:
- `grep -n -F -e "20260824-140628-zero-and-leonardo-lenses-on-the-adaptive-inference-kernel.md" -e "20260824-141231-bishop-prml-adaptive-inference-fabric-beyond-hmm-hsmm-hybrid.md" /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`. Result: rows 127 (S0470) and 128 (S0471), both `match`.
- `wc -l` on the two source files, each named by full path. Result: 1658 and 2041.

Nothing else was run:
- no git command, glob, recursive search or directory listing;
- no scratch files and no copies;
- no tool from `tmp/tools/`;
- no file outside the allowed list opened, and no access deviations.
