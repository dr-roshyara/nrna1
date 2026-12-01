C166 STEP 1: BLIND INVENTORY

Window C166, S0614–S0619. Reviewer W (Opus), transition review, step 1. Process independence only: I wrote none of the draft and have not seen it. That is not independence of judgement from the Professor's model family.

## Starting-context disclosure (D-T1)
- **Instruction files given to me:** a user-global CLAUDE.md (Anthropic SDK notes), the project CLAUDE.md (PublicDigit voting platform) and the project .claude/CLAUDE.md (engineering process, EKS, the methodology freeze, the end-of-commission checklist). **Not used.** They concern product engineering, not this review. Their session-log, CONTEXT and commit duties do not apply to a read-only reviewer, and I wrote nothing.
- **Agent system prompt:** the independent-reviewer role, read-only, report all files and commands. **Used** throughout as a binding constraint.
- **Repository state shown (git status, branch election-flow-updated):** a list of modified and untracked files, including `06-theory/manuscript/review/C166-S0614-S0619/STAGE-EVENTS.tsv` (modified) and `tmp/corpus-reading/START-TIMES.tsv`. **Not used.** I opened neither file.
- **Recent commit subjects shown:** these included "b9f709621 … window C166 draft (S0614–S0619, §8.160), committed before step 1". **Not used** for content. It tells me only that a draft exists and was reportedly committed before this step. I did not inspect the commit.
- **Other injected text:** the MCP server instructions (artifacts, docs, meetings, data). **Not used.**

## Files and structure
- All six files were read whole, in one read each. The line counts match the brief (144, 162, 148, 144, 76, 71).
- Each file holds **one reply** (one finding document) beginning at L1. None holds several replies.
- **[I] What kind of sources these are:**
  - S0614–S0617 are Session-1 extraction findings *about* model-generated brainstorming documents.
  - Three of those documents are reported as composites: S0615 L15, S0616 L17 and S0617 L15 each mark where a "project response" or critique part begins inside the underlying document.
  - S0618–S0619 are Session-2 critiques of Session-1 findings.
  - The underlying brainstorming documents, v1.1, the W:C-* items, KCON-016 and the S2-00/S2-F008/S2-F011 records were **not opened** (not allowed). Everything the sources say about them is reported, not checked.
- **Depth:** all six **full**. Each carries theory (formulations, distinctions, contradictions, critiques of counts and lineage). None is purely operational.

---

### S0614 — S1-F011, Kernel as transformation boundary; 16-item exclusion set (full)
1. **Selected hypothesis.** The underlying document self-labels "Kernel as Transformation Boundary (Candidate → Knowledge)" as best supported. Its stated reasons: it covers the lifecycle, makes `KnowledgeCreated` the culmination of the transformation, and makes the Kernel "a boundary … not a 'thing'". (L29–33)
2. **Four boundary candidates tested before the selection:** consistency, decision, admission and transformation (the §6 table). (L36–43)
3. **The Kernel protects "epistemic coherence invariants".** This is a new term, not defined in the document. (L34, L114–115, L139)
4. **Exclusion set of 16 items**, each excluded with the same reason, "is a mechanism … not a domain responsibility". The items run from NL interpretation to Evidence Acquisition, and include Projection. (L59–63)
5. **Governing principle:** the domain is "representation-agnostic" and "mechanism-independent". (L65)
6. **Preserve/perform asymmetry.** The domain "determines … does not perform reasoning", "admits evidence, but does not acquire it" and "preserves … does not retrieve". Its Int reading: this is a reusable exclusion test, with passive verbs for the domain and active verbs for the mechanism. (L66–75)
7. **Size comparison [source Int]:** it calls this the largest reasoned exclusion set (vs KCON-016 with 5, the external review with 6, v1.1 §17 with 11 rows). It is consistent with v1.1 §17 "in direction" and finer-grained. (L70–71, L80–83)
8. **Projection** is excluded a second time, without argument beyond the mechanism label. (L77–78)
9. **Lineage claim.** It is structurally near-identical to `110950` (S1-F009): "two models answering one shared prompt". Their convergence is weak evidence, not independent corroboration. (L20–23, L124–125)
10. **"Which boundary?" is open.** The corpus is said to hold four boundary formulations; "boundary not component" is shared. (L45–49)
11. **Relation to F010 [Int]:** transformation is nearer to F010's "admission is the first transition of a lifecycle" than to F009's admission as core act. None of the three documents cites the others. (L51–53)
12. **Ten open questions.** Boundary or core; Kernel boundary vs aggregate boundary; admission as core act or as boundary-crossing event; the smallest responsibility set; how to avoid a God Aggregate; Kernel vs port. Questions 6–10 ask whether SNF, epistemic state, evidence, justification and history are domain or mechanism concepts. (L89–99)
13. **Tension with F008.** Questions 7–10 reopen what F008's nine-capability map called "existing law". This is recorded as a tension between documents "12 minutes apart", unresolved. (L101–104)
14. **`KnowledgeCreated`** is "culmination of transformation" here and "completion of admission" in F009: same event, different scope claim. (L117–118)
15. **Confidence and status.** Medium-low evidential weight: model-generated, zero external URLs (verified, L16), F-1…F-5 known only second-hand. OPEN; no formulation preferred. (L137–144)
- [I] The "four formulations" in L47–48 count candidates that one document itself tested and set aside (consistency, decision). S0618 later contests this.
- [I] "12 minutes apart" (L104) cannot be checked: F008's source time is not given here.

### S0615 — S1-F012, Kernel as epistemic accountability core (full)
1. **Method discipline.** The document separates "Fact from Existing Law / DDD Interpretation / Speculative Hypothesis" and labels every claim. The finding calls this a "method convergence" with the extraction's own registers: easier to weigh, not more likely true. (L23–31)
2. **Fifth formulation, "Hypothesis D".** Purpose: "self-contained units of epistemic accountability". The owned object is the accountable epistemic object (identity, state, confidence, justification, evidence links, history). (L37–46)
3. **Conjunctive invariant.** All six components must be "co-consistent and recoverab[le]". The finding [Int] calls this a different kind of invariant from a gate condition. (L44, L60–62, L133)
4. **Core act: "epistemic ratification".** This is the domain's assertion that a candidate occupies a state. Its aggregate purpose is auditability. (L49–52, L134)
5. **Comparative reasons.** A (admission) "misses the state"; B (decision core) "risks inviting reasoning"; C (consistency) "is clos[e]". (L54–56)
6. **Rejects "Kernel as a machine"** (it reifies a workflow component). The Kernel is "the domain space within which the epistemic transition is [made]". This is the same error class as F007's metaphor-as-concept. (L68–74)
7. **Declines F011's transformation framing:** "The domain performs status assignment, not content transform[ation]". Recorded as a disagreement 7 minutes later, unresolved. (L75–79, L142–143)
8. **Equilibrium bounded by the completeness of the act**, "from intake through history recording", and explicitly "not minima[lism]". F009 bounds by invariant protection. [source Int] The two equilibria can disagree: a complete act may include steps no invariant requires. (L85–91)
9. **Self-stated weakness:** "Accountability" is not a DDD term and may reduce to "invariant protection". (L47, L159)
10. **Four open questions:** justification vs evidence; enumeration of the valid states; supersession (destroyed, retracted or marked superseded); the meaning of confidence. (L97–104)
11. **Q2 vs v1.1 §9.** Q2 claims the law "does not enumerate states", which conflicts with v1.1 §9 (seven states, "no eighth"). Flagged as an unverified claim about the law, not as a gap. (L106–109, L158)
12. **Gaṇeśa lens.** Part 2 (from ~L346 of the underlying document) critiques part 1: "history isn't just an audit log". This is a self-critique that re-reaches F007's conflation 6. (L15, L117–124)
13. **DDD reading.** The Kernel is the minimal core *inside* the aggregate: "the Kernel is the epistemic commitment itself, and the aggregate is the accountability structure that surrounds it". (L130–131)
14. **Projection** is excluded a third time, again without argument. (L46, L135–136)
- [I] Item 13 places the Kernel inside the aggregate. S0617's §13 equates the Kernel boundary with the KnowledgeAggregate. This is a cross-source difference on the Kernel–aggregate relation (S0614's question 1).
- [I] The A/B/C labels here (admission, decision core, consistency) are a second document's candidate list. The consistency and decision candidates therefore recur across documents.

### S0616 — S1-F013, all eight investigated layers UNRESOLVED; the classification blocker (full)
1. **The research question:** the "smallest consistency boundary" that preserves the constitutional integrity of a claim across its lifecycle. (L16)
2. **Systematic negative result.** Five layers (concepts, relationships, events, invariants, boundaries) plus three focused investigations give eight findings, all UNRESOLVED. (L24–36)
3. **Explicit freeze refusal:** "No architecture freeze … until UNRESOLVED questions are resolved", ending with "STOP". (L38–40)
4. **Weight claim [source Int].** This is called "the single most important corpus-level finding". Given the mutually disagreeing F009, F011 and F012, the negative result is "the more defensible position". (L42–46)
5. **The named blocker: state vs relationship vs event (vs assessment)** for SUPERSEDED, CONTESTED, RECONCILED and INSUFFICIENT_EVIDENCE. The project response praises the "refusal to prematurely decide". It is a prior question to every member list, since one word denotes several DDD categories with different ownership. (L52–59)
6. **What the blocker explains.** It accounts for F010's WITHDRAWN being state, event and history at once. It unifies W:C-15, W:C-14 and W:C-7 as instances; noted, not adjudicated. (L60–65)
7. **Model A, "Constitutional Distinction-Preservation System".** Six owned concepts, five of them declared immutable, with History as the record of transitions. Six invariants, including the new **history completeness**. Self-stated weaknesses: too abstract; risks "thing" rather than boundary. (L71–78, L117)
8. **[Int] Immutability reading.** Mutation would be accretion, not update ("change recorded not applied"). The document itself does not draw this consequence. (L89–93, L118–119)
9. **Model B "Epistemic Coherence Boundary" and Model C "Traceable Relationship System"** are named only. (L80–81)
10. **Count claim.** "Eight distinct Kernel formulations"; six of them within about 13 minutes from one prompt lineage. Recorded as a fact about the corpus, not as eight independent arrivals. (L83–87)
11. **Framing hypothesis.** KnowledgeOS may be "a constitutional system for preservi[ng]…", not a storage or transformation system. Rated "strong enough to investigate", "not yet" architecture. (L99–102)
12. **Demotes transformation-as-core**, the second document in a row to do so. (L104–106)
13. **Relations.** It undercuts F009, F011 and F012 without naming them. It is the third document in tension with F008's "existing law". Model A is the closest material yet to F001's temporal gap, but it concerns claim validity, not authority validity. (L125–134)
14. **Open questions.** The classification itself; whether one aggregate boundary suffices for the six components; the immutability reading. Status OPEN. (L144–148)
- [I] **Source defect.** L42–43 says "Five documents in thirteen minutes (`110950` → `113410`)". The filename timestamps give **24 min 20 s** (computed below). Thirteen minutes fits 112155→113410 (12 min 15 s), not the span named.
- [I] **Unclear count.** L86 says six of the eight came within ~13 min. Excluding admission (F009, 11:09), the formulations from 112155–113410 are **seven**: consistency, decision, transformation, accountability, A, B, C. Unless admission is counted as from 112155 too. The source does not show the count.
- [I] **Internal tension.** L105–106 calls the two rejections "independent-of-each-other" and in the same sentence says both share F011's prompt lineage.

### S0617 — S1-F014, epistemic states as derived projections; six contradictions (full)
1. **Same prompt as S0616's source,** verbatim, 2 minutes apart. Agreement between them is shared-prompt convergence; disagreement is more informative. (L17–21)
2. **Per-concept verdicts.** SUPERSEDED, RECONCILED and CONTESTED are "Relationship + State"; INSUFFICIENT_EVIDENCE is "Assessment + State" (relative to a threshold). (L29–34)
3. **Central hypothesis:** "Epistemic states are not independent properties of a claim. They are projections of relationships and assessments." (L36–37)
4. **Consequence.** The Kernel preserves relationships and assessments, and states are derived. Per the own/not-own table, the Kernel does **not** own deriving states or applying assessments. (L39–44)
5. **Opposite to S0616 on answerability** (the eight UNRESOLVED vs per-concept verdicts). Recorded as a genuine disagreement, not reconciled. (L46–50, L123)
6. **Homonym warning [Int].** "Projection" in a **fifth** sense, meaning a derived attribute. It is distinct from a CQRS read model, the epistemic projection of a Knowledge Space, participant projection and measure-theoretic projection. Do not merge. (L52–55, L130)
7. **Potential tension with v1.1 §9**, where the seven states are first-class, enumerated, distinct, with named, forward-only transitions. Derived states would not be stored or transitioned. Not a defect claim; the document never cites v1.1. (L57–61)
8. **Self-contradiction register (§11), six entries:**
   - Identity vs Epistemic State (an immutable and a mutable member in one aggregate);
   - Evidence vs Justification (outside vs inside);
   - State vs Event;
   - Relationships vs Properties;
   - Admission vs Lifecycle (with the God-Aggregate horn);
   - Confidence vs Evidence.

   (L65–76)
9. **[source Int] What the register bears on.** Admission vs Lifecycle frames the F009/F010 difference as a **dilemma, not a mistake**. Confidence vs Evidence is W:C-11. Identity vs State is incompatible with S0616's Model A treatment of mutability. (L78–84)
10. **Strongest hypothesis (§13):** the KnowledgeAggregate is the smallest consistency boundary, protecting Identity, Evidence References, Justification, Epistemic State and Confidence. (L90–93)
11. **Project refusal:** "would not accept its strongest architectural conclusion yet". This is the second instance of the pattern "diagnosis accepted, conclusion refused". (L95–98)
12. **Internal inconsistency.** §13 holds Epistemic State inside the aggregate; §7 says the Kernel need not manage states. Unresolved. (L99–101, L144)
13. **Evidence reference vs content.** References are inside, content outside, and the boundary is an open question. New to Session 1; bears on W:C-10. (L103–106, L115)
14. **Incompatible with F010's stored WITHDRAWN**, if states are derived. (L128–129)
- [I] The §13 claim, "KnowledgeAggregate is the smallest **consistency boundary**", is a consistency-boundary position actually *held* by a source. This bears on S0618 Part 1.

### S0618 — S2-F017, the eight-formulation count inflated four ways (full)
1. **Target:** S1-F013's "eight distinct Kernel formulations". Four mechanisms inflate it, each evidenced from Session 1's own records. (L11)
2. **Part 1, option vs position.** Consistency and decision were candidates tested and set aside in one document's table. "Options enumerated" ≠ "positions taken". Positions taken: admission, transformation, accountability and F013's three models, **six, not eight**. (L15–19)
3. **Part 2, untested synonymy** of "consistency" and "coherence" (F011's rejected consistency boundary; F013's research question; Model B's Coherence Boundary; F011's "coherence invariants"). Model B's name nearly paraphrases what F011 says it protects. Neither merge nor distinctness is licensed; the count assumes distinctness. (L21–25)
4. **Link to S1-F002.** Ubiquitous-language instability is exactly what corrupts a count of distinct formulations, and the two findings never meet. (L27)
5. **Part 3, F011/F012 as a word dispute.** F011's "transformation" is a change of status, with content mechanisms in its own exclusion set (Normalization, Canonicalization, Reasoning, Model Inference). F012 rejects *content* transformation. On this evidence they agree in substance. Hedged: not shown to agree, only not shown to disagree. (L31–42)
6. **Part 4, Projection exclusions.** The three exclusions come from one prompt lineage, so they are one exclusion restated. S1-F011's own independence discipline was applied to the formulations but not to this tally; the two "cannot both stand as written". (L44–50)
7. **What survives Part 4:** the observation that all three exclude Projection without argument. The accumulation fails, not the observation. (L52)
8. **Why it matters [Int].** Fewer positions, with untested synonymy, points to a **vocabulary problem** (S1-F002's kind) rather than a field of irreconcilable theories. That is a different blocker with a different remedy. F013's headline is kept as "correctly" the headline. (L56–58)
9. **Recommendations to the extraction:** separate positions from options; add a synonymy column. No adjudication; formulations not compared on merit. (L66–68)
10. **Status OPEN:** "Six positions defensible against eight reported". (L76)
- [I] **Counterexample to Part 1.** S0617 §13 (L90–93) holds a *consistency-boundary* position, and S0616's research question is framed as one. So "consistency" is held by later documents, though not in S0618's eight-set as listed. S0618 does not address this. (S0617 is outside F013's count, being later.)
- [I] **Overstated lineage in Part 4.** It extends "shared prompt" to F009, F011 and F012. S0614 L20–23 establishes it only for 110950 and 112155. S0615 states only a shared "existing law" base for 112855 (L17). S0616 L86 asserts one lineage for six formulations without showing it.

### S0619 — S2-F018, F009 vs F010 is a scope difference, not a reversal (full)
1. **Target:** S1-F010's claim that it "reverses S1-F009 … opposite conclusions on the same question". (L11)
2. **Evidence from Session 1's own quotations.** F009 asks for the Kernel's core act. F010 asks for the lifecycle "independently of the Kernel", which Session 1 itself glossed as "deliberately setting the Kernel aside". (L19–22)
3. **Joint satisfiability.** "Admission is the core act of the Kernel" and "admission is the first transition of the lifecycle" can both hold: if the Kernel is the gate, the later transitions belong to the lifecycle, not the Kernel. This is close to what F009's equilibrium, bounded "during admission", predicts. (L26–31)
4. **Altitude rule:** "nothing is a contradiction until both propositions are shown to sit at the same altitude". Boundary extent vs lifecycle structure are different subjects. (L33)
5. **The coverage gap survives.** F009's criterion, scoped to admission, cannot govern post-admission transitions. That makes it *incomplete*, not reversed; coverage is what the evidence shows. (L37–41)
6. **[Int] More economical account:** one prompt, two documents, two sub-questions, division of labour, not instability. This counters the S1-F002/F003 narrative. (L45)
7. **Corpus-level result [Int].** It is the third dissolution under the same-altitude test (with S2-F008 and S2-F011 Result 2). The S2-00 tally stays at "GENUINE CONTRADICTION: 0". The Kernel material "may contain far less genuine disagreement than its surface suggests", the apparent conflict coming from scoping, untested synonymy and terminology. (L49–51)
8. **Limit stated:** three dissolutions are not proof of none. The strongest surviving candidate is S1-F008 vs S1-F011 Q7–10 (existing law vs "domain concepts at all?"), not tested and not to be assumed to dissolve. (L53)
9. **Self-provenance:** it extends the author's own prior findings, so it is "not corroborated by them". Taking no position on the Kernel's extent. (L63, L67)
10. **Recommendation:** restate F010 Finding 1 as scope/coverage; F009 unchanged. (L61)
- [I] **Lineage beyond its evidence.** L45 cites S1-F011 for "these documents share a prompt lineage". S0614's note covers 110950 and 112155, not 111647 (F010's source).
- [I] **Cross-source tension.** S0617 L79–80 says the corpus itself frames F009/F010 as a dilemma (the Admission-vs-Lifecycle contradiction with a God-Aggregate horn). S0619 says there is no disagreement. The dilemma survives S0619's joint-satisfiability move in one horn: if the Kernel is admission-only, "who owns the rest of the lifecycle?" stays open. S0619's dissolution removes the *reversal*, not the ownership question.
- [I] **S0615 also bears.** Its equilibrium ("complete admission act … through history recording") is a third bound, between F009 and F010.

---

## Cross-source table

| Topic | S0614 | S0615 | S0616 | S0617 | S0618 | S0619 |
|---|---|---|---|---|---|---|
| Kernel formulation | transformation boundary (selected) | accountability core; inside the aggregate | Models A, B, C; all UNRESOLVED | aggregate = smallest consistency boundary (§13) | 8 → 6 positions | admission-as-Kernel vs lifecycle: compatible |
| Transformation | selected | rejected (content) | demoted | — | word dispute | — |
| State classification | Q7: domain or mechanism? | Q2: states not enumerated | blocker: state/relation/event/assessment | answered: relationship/assessment primary, state derived | — | — |
| Mutability | — | recoverable history | Model A immutable except History | Identity vs State contradiction | — | — |
| Projection | excluded (2nd) | excluded (3rd) | — | 5th sense (derived attribute) | one lineage, not three | — |
| Lineage stance | shared prompt with 110950 | same law base | 6 of 8 from one lineage | shared prompt with 113410 | Projection tally one voice | F009/F010 one prompt (extended) |
| Disagreement status | F008 tension (open) | F011 rejected (open) | undercuts F009/F011/F012 | answerability vs F013 (genuine) | F011/F012 terminological | F009/F010 not a contradiction; F008/F011 untested |

## Lineage note
- **Underlying documents.** S0614–S0617 report on five model-generated brainstorming documents of 2026-08-23 (110950, 111647, 112155, 112855, 113410, 113645, of which the latter four are these sources' subjects). They span about 27 minutes (110950→113645) and all reason from F-1…F-5 second-hand.
- **Shared prompts the sources show:** 110950/112155 (S0614 L20) and 113410/113645 (an identical research question, S0617 L17).
- **Shared prompts not shown:** that 112855 or 111647 share a prompt.
- **Extraction lineage.** S0614–S0617 are one extractor's voice (Session 1), with consistent conventions (⟦C⟧/⟦I⟧/⟦L⟧, W:C-* references). Their cross-relations are that extractor's Int, not independent findings.
- **Critique lineage.** S0618–S0619 are one critic's voice (Session 2). They build only on Session-1 quotations and the critic's own prior findings, which S0619 L67 acknowledges. They are a single line of support and do not corroborate each other.
- **Not independent confirmation.** Convergences among the brainstorming documents (Projection exclusion; "boundary not component") are not shown independent. Under Rulebook §2 step 3a they are "not shown independent", one voice where a shared prompt is shown.

## Computation record (evidence for the time figures above)
`python3` over the filename timestamps gave:
- 110950→113410 = 0:24:20
- 112155→113410 = 0:12:15
- 112155→112855 = 0:07:00
- 112855→113410 = 0:05:15
- 113410→113645 = 0:02:35
- 110950→111647 = 0:06:57
- 110950→113645 = 0:26:55

## Files opened
1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C166-S0614-S0619/BRIEF-W1-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.5.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session1/S1-F011-kernel-as-transformation-boundary-and-a-sixteen-item-exclusion-set.md` (S0614)
5. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session1/S1-F012-kernel-as-epistemic-accountability-core.md` (S0615)
6. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session1/S1-F013-eight-fold-unresolved-verdict-and-the-classification-problem.md` (S0616)
7. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session1/S1-F014-epistemic-states-as-derived-projections-of-relationships-and-assessments.md` (S0617)
8. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session2/S2-F017-the-eight-formulation-count-is-inflated-four-ways.md` (S0618)
9. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/kernel/session2/S2-F018-f009-f010-is-a-scope-difference-not-a-reversal.md` (S0619)

`CORPUS-ALLOWED.tsv` was searched only, never opened in full. That search was one fixed-string grep per source path, as the brief allows. All six paths matched, with status "match", S-IDs S0614–S0619.

## Commands run
1. One Bash call:
   - `wc -l` on REVIEWER-INSTRUCTIONS.md and RULEBOOK-v1.5.md;
   - then for each of the six source paths, `grep -F -- "<path>" .../corpus-access/CORPUS-ALLOWED.tsv` and `wc -l` on the source.
2. `python3 -c` computing time differences between the filename timestamps (110950, 111647, 112155, 112855, 113410, 113645). Local only.

No globs, no recursive search, no directory listing, no git command, no scratch files, no edits, nothing sent to an outside service.
