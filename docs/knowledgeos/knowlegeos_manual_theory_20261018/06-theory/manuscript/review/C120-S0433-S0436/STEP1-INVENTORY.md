C120 STEP 1: BLIND INVENTORY

Window S0433, S0435, S0436, in index order. Reviewer W, transition review, Rulebook v1.4. Process independence only: I did not write this work, and I have not seen the Professor's draft, the book, the map or the register.

**Reading record (checked).** I read every source whole, to its last line, in consecutive parts.
- `wc -l` gives 1633, 107 and 1755 lines. These match the brief.
- `tail -c 1` shows that all three files end with a newline.
- Depth judgement: **full** for all three. S0435 is a governance record, not a diagram, log or listing, so it does not qualify for skim under v1.4 §3.

**Access notes.**
- (a) S0434 is not in this window, because the brief does not list it. I did not look for it.
- (b) The brief allows a targeted check of the three paths against CORPUS-ALLOWED.tsv. The harness's permission classifier refused it twice (a fixed-string `grep -nF` for the three paths, and then for one path). I did not try any other way. Allowed-list membership therefore rests on the brief's statement and was **not verified by me**.
- (c) Rule W8 asks for role tags, but its vocabulary is in ROLE-CLASSIFICATION-PROPOSAL.md, which I may not open. I did not assign role tags. Supporting devices are marked "(device)" informally.
- (d) Outside-authors rule: each book's author is named by role ("the author"; in S0436, "the S0433 author" means the earlier book's author). Item IDs are cited by item number.

---

## S0433. Research extraction of a philosophy-of-mind book ("protocol rerun"), 1633 lines

Ranked, most important first.

1. **Central rule** (L1627, L1631): realization, functional organization, observation and semantic claim may be rigorously related without being identical. The agent rule is "never promote an observation into a semantic claim without making the evidential bridge explicit." The source labels this a researcher formulation, not the author's (L1625).
2. **Bridging principle / epistemic lever** (item 7, L353–418; item 8, L426–458). Evidence → interpretation rule → claim, with a candidate entity BridgingPrinciple (evidence, target claim, rule, assumptions, scope, limitations; L401–414). The invariant is "no high-value architectural claim without an identifiable evidential bridge" (L454). Status shift: item 8 is typed SOURCE BOUNDARY but has the status RESEARCH HYPOTHESIS.
3. **Determination ≠ identity** (§21–22, L1003–1102), from nonreductive functionalism: natural sufficiency, not reduction (L1015–1029). The source gives a relation vocabulary of graded strength: determines, constrains, realizes, implements, supports, evidences, explains, identifies (L1092–1099).
4. **Distinction families.**
   - Meaning ≠ function ≠ implementation (item 1, L51–57).
   - Explication ≠ explanation (item 2, L83–91; note the typo "EXPICATION" at L84).
   - Behavioural understanding must not be promoted to semantic understanding (item 3, L167). This is typed SOURCE ARGUMENT but given the status RESEARCHER INFERENCE (L171).
5. **Logical ≠ natural possibility** (item 6, L271–345). The source maps it to architecture: permitted / required / implemented / observed are not interchangeable. "Can call" does not imply "must call"; "currently does" does not imply "requires" (L321–341).
6. **Epistemic states** (item 5, L231–250): UNKNOWN / OBSERVED BUT UNEXPLAINED / MODELED BUT NOT VERIFIED / EXPLAINED. Also "do not force unknown → known because an explanation was generated" (L255–261).
   - [I] A second, unreconciled ladder appears at L779–781 (PROPOSED / OBSERVED / REALIZED-VERIFIED).
   - [I] A third appears at L1544–1546 (IMPLEMENTATION OBSERVED / DOMAIN SEMANTICS UNRESOLVED).
7. **Equivalence needs a stated relation and granularity** (items 11, 12 and 16; L566–652; L796–820; §31 L1469–1497). Same output ≠ same behaviour ≠ same functional organization ≠ same architecture (L568–575). The lookup-table counterexample is the failure case (L798). Candidate EquivalenceClaim fields: subject_a/b, relation, granularity, preserved, excluded, evidence (L640–648).
8. **Typed dependency** (item 4, L181–211). Replace the generic `depends_on` with seven types (L193–201). This is posed as an open research question (L211).
9. **Coherence ≠ identity; coherence as an epistemic lever** (items 9, 10, 18; L466–554; L873–903). Evidence quality is structural coherence, not quantity (L548–550). Challenge B: coherent ≠ complete (L1383–1393). Candidate: CoherenceAssessment.
10. **Realization model** (item 14, L699–746): FunctionalModel and Realization (mapping, verification). Item 15: simulation / generated description ≠ realization (L760–781). Challenge C: implementation vs realization needs evidence (L1399–1409).
11. **Invariance under substitution** (item 13, L662–689; §32, L1505–1527). State invariants independently of their current realization (the atomicity example at L1517–1521). Challenge D: surviving a substitution does not make every preserved property an invariant; governance criteria are needed (L1413–1417).
12. **Constraint ≠ complete theory** (item 19, L909–959). Promotion ladder: Observation → Pattern → Candidate principle → Constraint → Governance review → Accepted invariant (L931–943).
13. **Kernel boundary** (§24–25, L1168–1251). Proposed Kernel set: Identity, Relation, Claim, Evidence, Provenance, Scope, State, Transition, Validity, plus Invariant if it is established independently (L1214–1232). The epistemic-layer candidates are held "until cross-book convergence supports promotion" (L1251). "Already justified" (L1212) is reported, not shown.
14. **Provenance discipline** (L3; §26, L1255–1289). AUTHOR SAYS vs RESEARCHER INFERENCE. "Functionalism is true" and "AI systems are conscious" are not source facts. Cross-lens links are researcher inferences (L1359). "Do not yet declare convergence" (L1297). "Do not change KnowledgeOS architecture yet" (L1586).
15. **Open questions:**
    - multiple legitimate models without collapse (L65);
    - a typed dependency ontology (L211);
    - can an abstraction determine behaviour without constituting meaning? ("likely yes", but kept open; L1375–1379).

[I] Source defects (list only):
- Type labels and status labels disagree in items 3, 8, 10 and 15.
- The summary table (L1560–1580) covers items 1–19 only. It omits item 20 and the five hypotheses in §29–33. It re-labels CH-002 as "Source distinction" (the body says SOURCE ARGUMENT). It labels the inference CH-003 "Source argument".
- The method's own status classes at L3 (source fact / lens observation / hypothesis / unresolved) are not the status vocabulary used in the items.
- The trailing spaces after many claims (for example L27, L139) look like stripped citation markers. Claims about the book are therefore reported, not checkable here.
- L1 shows this is a rerun that corrects an earlier thematic answer, which is not in this window.

## S0435. Governance record: re-verifier appointment (`be8aecec`), 107 lines

1. **No status advanced** (L7). The subject remains "IMPLEMENTED · NOT VERIFIED · NOT ADOPTED · NOT AUTHORIZED". The record decides nothing: VERIFIED ≠ ADOPTED ≠ AUTHORIZED (L79).
2. **Split authority** (L13–15). The human act delegates the acceptance *judgement* to Governance. The *appointment* authority stays with the human.
3. **Limit disclosed before the conclusion** (L17–30). The candidate's self-declaration was unavailable and not assessed. Four self-disclosed facts are absent from the record (L23–28), and acceptance rests on the identity criteria plus the PO/ARB direction (L30).
4. **Independence test = identity collision** against four barred sessions (L36–43). It works because a subagent reports its parent's session ID (L36).
   - [I] A distinct ID excludes being one of the barred sessions or one of their subagents. It does not exclude prior *reading*, which only the missing declaration covers (L25). The record states this gap itself.
5. **"Zero footprint"** from four searches (L45). [I] This is absence inferred from search misses, which the review rule cautions against. It supports, but does not prove, non-participation.
6. **Eligibility recorded "by the mechanism"** (`--exclude`), not by an author's judgement (L47).
7. **Prior reading is disclosable, not automatically disqualifying** (the D-i precedent). Its disposition belongs to the PO/ARB (L32). The obligation on the lane: record the declaration verbatim as its first act (L32, L97).
8. **Appointment and activation are one act** (O-6; L59). The lane chain is attributed by predecessor (L63–67), and attributability is proven by AST-017 (L69).
9. **Conditional closure:** "F-2 closes only if F-1 AND F-3 are both genuinely fixed" (L73). A test must be shown to "have failed on pre-repair code" (L73). [I] A passing test is not evidence of a repair unless it is shown to discriminate.
10. **Verifier boundary:** read-only, report and never repair, never self-accept (L75, L79). The out-of-scope list must not be "documented away" (L77).
11. **Capability ≠ authorization** (L102–104): the session can continue = false and is authorized to act = false. Human decision required (§38).
12. **Open items:** the declaration is unrecorded; F-5, ASD-001, O-4, O-6, Q-1, Q-2 and §22 are open (L92–93).

[I] This is an estate record, not theory. Its theory content is items 1–5 and 9–11: independence, the evidence-vs-testimony limit, and status separation.

## S0436. Research extraction of a modal-metaphysics book (published 2013), 1755 lines

1. **Logic / the Kernel is not a neutral referee** (item 1, L25–73). Logic can be the structural core of a theory and can be disputed. The Kernel may be "minimal structural theory", not neutral infrastructure (L49–53). "Neutral" abstractions can encode commitments (L69).
2. **Weakness is not a virtue; the Kernel should be "strong enough"** (item 18, L779–813; §39, L1694–1708). The guiding question is "the smallest set of principles strong enough to support the strongest generalizations justified by our evidence" (L1704). [I] This is in tension with minimality-first Kernel framing (compare S0433 L1210–1232). The source itself separates simplicity from minimality (L1627).
3. **Develop rival theories systematically, then compare them** (item 2, L77–121; P1 at L1644–1648). Rivals must not be straw men (L117).
4. **Theoretical virtues** (item 3, L125–178): strength, simplicity, compatibility, and so on (list at L151–161). Candidate: TheoryEvaluation. Item 4 (L182–216): simplicity of *principles* ≠ entity count. Removing a concept may move complexity elsewhere (L199–212). Item 4 is typed SOURCE ARGUMENT, with the status RESEARCHER INFERENCE.
5. **Levels.**
   - A higher-level theory is not replaced by reduction (item 5, L220–264).
   - Constraints are **bidirectional** (item 6, L268–312; P2 at L1650–1654).
   - Bridge laws may be uncertain (item 7, L316–367).
   - Candidate KnowledgeBridge (source/target level, relation, assumptions, evidence, confidence, validity scope; L355–363). "Bridges are first-class epistemic objects" (L348).
   - [I] Homonym or merger: the S0433 *bridging principle* runs observation → claim, an epistemic inference. The S0436 *bridge law* runs between theory levels, a reduction relation. The source merges them into one object (L346–350; P3 at L1656–1660), and §32 relabels it "EVIDENTIAL BRIDGE" (L1433).
6. **Abduction = ordering, unifying and generalizing data** (item 8, L371–404). Explanation by generalization, not by cause. Typed explanations: causal, structural, functional, logical, architectural (item 9, L408–434).
7. **Consequence testing** (items 10, 24, 25; L438–468; L1060–1140; P4). Candidate invariant → consequences → test → counterexample search → survival (L450–462). "What does this principle make impossible?" (L1130).
8. **Counterexamples should be generalized into repeatable recipes**, not patched (item 11, L472–510; P5). Hidden assumptions: vary the premises to find which one carries the result (item 27, L1184–1219).
9. **Evidence can be wrong** (item 12, L514–555). Candidate EvidenceStatus: observed, reproduced, independently confirmed, disputed, superseded, invalidated (L544–551).
10. **Representation ≠ meaning; model ≠ intended interpretation** (items 15, 17, 30; L662–773; L1315–1355; P6). "Never infer ontology directly from representation without establishing the intended semantic interpretation" (L756). Compositionality (item 16, L694–740). Representational scope (item 29, L1271–1311; this rests on a named rival's criterion of representational significance).
11. **Neutrality ≠ truth; mapping ≠ translation** (items 19–21, L817–949; P7). Neutral vs canonical vs truth-claiming representation (L831–845). Contexts communicate through a neutral core without vocabulary identity (L899–905). Relation types EquivalentTo … InterpretableAs (L937–945). [I] "Neutral kernel of agreement" (L867) is a second sense of "kernel".
12. **Coarse- vs fine-grained identity** (item 22, L953–1010). EquivalenceClaim is restated with scope and purpose (L1041–1050). [I] This changes S0433's fields: preserved and excluded properties are dropped, purpose and scope are added.
13. **Explicit rules are insufficient; judgment is needed** (item 14, L603–658; P8 at L1686–1690). The platform should separate Rule / Method / Judgment / Evidence / Experience / Governance (L645–652).
14. **Other items.**
    - Non-modal ≠ without modal consequences; silence ≠ no consequence (item 28, L1223–1267).
    - Negative results are knowledge (item 26, L1144–1180).
    - Methodological maturity ladder (item 13, L559–599). "Supports our existing maturity concepts" is reported, not shown.
15. **Hypotheses and caution.**
    - "A bounded context is a local theory, not merely a namespace" is marked a research hypothesis (L1488–1490).
    - "Knowledge is a structured space of competing models … justified provisional commitments" (L1751).
    - No Kernel promotion yet (L1755). The author's necessitist conclusion is set aside as secondary (L1753).

[I] Source defects:
- Items 27 and 29 lack TYPE labels.
- The final table (L1714–1735) gives 19 of 20 findings five stars, so it does not discriminate.
- Citation markers appear stripped, as in S0433.

---

## Cross-source table

| Theme | S0433 | S0436 | S0435 |
|---|---|---|---|
| Explicit bridge | bridging principle (obs → claim) L353–458 | bridge law (level ↔ level), merged as KnowledgeBridge L316–367, P3 | — |
| Equivalence scoped | relation + granularity + preserved/excluded L640–648 | relation + granularity + scope + purpose L1041–1050 | — |
| Levels not collapsed | determination ≠ identity L1033 | reduction ≠ replacement; bidirectional constraint L228–306 | VERIFIED ≠ ADOPTED ≠ AUTHORIZED L79 |
| Promotion caution | ladder L931–943; no Kernel change L1586 | no Kernel promotion L1755 | no status advanced L7 |
| Kernel stance | minimal, "already justified" set L1214 | "strong enough", not merely weak L1704 | — |
| Status ladders | three unreconciled (L231, L779, L1544) | EvidenceStatus L544; maturity L590 | IMPLEMENTED / NOT VERIFIED … L7 |
| Evidence vs testimony / search | — | evidence can be wrong L520 | declaration not assessed; search-miss footprint L19–45 |
| Tests as evidence | test → supports invariant ≠ invariant L1076–1087 | test = evidence for behaviour, not architecture L1303–1307 | test must fail on pre-repair code L73 |
| Convergence claim | "do not yet declare convergence" L1297 | "very significant convergence" L1457; CROSS-LENS CONVERGENCE L264, L367, L1010 | — |

**Changes over time and contradictions [I].**
- S0433 withholds a convergence claim (L1297). Its own sibling, written about six minutes later (timestamps 020936 → 021526), declares convergence with it (L1457).
- The EquivalenceClaim fields change between the two sources.
- The Kernel stance moves from minimal to "strong enough".

## Lineage note [I]

S0433 and S0436 come from one conversation and one extractor. They share:
- the same format (KOS-…-NNN, TYPE, STATUS, "KnowledgeOS translation");
- the same candidate entities (EquivalenceClaim, bridge);
- explicit back-references (S0436 L3, L242, L963, L1052, L1741).

S0433 is itself a rerun of an earlier answer (L1).

Their "cross-lens convergence" (bridge, equivalence, levels) is therefore **one line of support**, not two independent confirmations. The convergence was built by the extractor reading the second book through the first. Where the two books plausibly agree on separate grounds is the levels / no-reduction point, and even that is the extractor's mapping.

S0435 is unrelated in origin, an estate record from the same date. It independently instantiates status separation and test discrimination, but at the governance level, not the theory level.

---

## Files opened (Read tool)

1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C120-S0433-S0436/BRIEF-W-STEP1.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-020936-chalmers-conscious-mind-research-extraction-protocol-rerun.md` (three parts: L1–450, 451–1050, 1051–1633)
5. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/reviews/2026-08-24-KOS-OPERATING-MODEL-001-AMENDMENT-001-REPAIR-001-RE-VERIFIER-APPOINTMENT-be8aecec.md` (whole)
6. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/kernel/20260824-021526-williamson-modal-logic-as-metaphysics-extraction.md` (three parts: L1–600, 601–1200, 1201–1755)

## Commands run (Bash)

1. A loop: `grep -nF <each of the three paths> …/corpus-access/CORPUS-ALLOWED.tsv | cut -c1-300`, followed by `wc -l` and `tail -c 1 | xxd` on the three sources. **Refused by the permission classifier; nothing ran.**
2. `wc -l` on the three sources, each by its full path → 1633, 107, 1755 (3495 total).
3. `grep -nF "20260824-020936-chalmers-conscious-mind-research-extraction-protocol-rerun.md" …/CORPUS-ALLOWED.tsv | cut -c1-200`. **Refused by the permission classifier; nothing ran.** I made no further attempt.
4. `tail -c 1 <path> | od -An -c` for each of the three sources → `\n` for all three.

I wrote no scratch files and edited nothing. I read no git history and used no globs, recursive searches or directory listings.
