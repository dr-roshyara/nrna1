C171 STEP 1: BLIND INVENTORY

*One reply, beginning here. Reviewer W. Independence is process independence, not personal.*

## Starting-context disclosure (D-T1)

| Item given to me | Used? |
|---|---|
| Global user CLAUDE.md (model IDs, SDK notes) | Not used |
| Project CLAUDE.md (voting platform) | Not used for content |
| `.claude/CLAUDE.md` (engineering process, plan and session rules) | Not used for content. Its session bootstrap and session-log steps were not run: read-only commission |
| Reviewer role prompt (read-only, files as commissioned) | Used, as working limits |
| Git status snapshot (modified and untracked paths, truncated) | Not used |
| Five recent commit subjects. They name C171 "§8.165 (S0625–S0628)", C170, C169 "§8.163 v2" | Not used. They disclose a section number and that a draft exists; no draft content was shown or sought |
| Attribution and MCP-server instructions (artifacts, docs, data, meetings), environment text, system reminders | Not used |
| Dispatch message | Used: it pointed to the brief |

"S2-Fnnn" and "S1-Fnnn" are the sources' own finding IDs. Items not marked [I] are what the source says or reports. The documents it discusses were not opened.

---

## S0625 (S1-F015; 151 lines, read whole). Depth: **full**

1. **Content mutability.** May a claim's content change under a persisting identity, or is that a new claim? Two horns: *immutable* (content change = new claim, supersession replaces) or *mutable* (amendment is a lifecycle transition, identity persists). Source-marked "UNRESOLVED and requires governance policy": a policy question, not a derivable one (L65–74).
2. **Conditional on that answer:** mutable content means history records *amendments*; immutable content means history records *supersession* (L75–76, L123–124). [I] What history is depends on the answer. "Identity NEVER changes" fits both horns, so identity immutability does not decide the question; what individuates a claim does.
3. **Change/invariance table:** Identity never changes. State changes (via events), as do confidence, evidence references and justification; history grows; content "?" (L44–54). History preserves the *sequence* of changes, not just current state (L56). Stated drivers: evidence admission/invalidation/restoration, reasoning updates, governance reassessment, historical stability (L49–53).
4. **Contradiction with F013 Model A,** where Evidence, Justification, State and Confidence are immutable and History alone carries change. Left unresolved (L58–61, L130). [I] "Four of those five" lists only four names; the fifth is not stated. [I] Possibly a different question: immutable values replaced by events versus a member's value changing over time. The source does not test this.
5. **Four lifecycle relations with guards and events** (L95–106). Supersession: a relationship; ADMITTED→SUPERSEDED and PROPOSED→ADMITTED; guard "superseder must be admitted; superseded ADMITTED or CONTESTED"; two events; the relationship persists.
6. **Withdrawal is a property of the claim, not a relationship;** voluntary, by an authorised claimant (L101–103). The other three are relational. This disagrees with F014 (all four relational), unresolved (L108–111, L131).
7. **Contestation:** a relationship that persists until resolution; event, but no guard quoted (L104–105). **Reconciliation:** named only "per the section title", nothing specified (L106). [I] So the heading "four … specified, with guards" (L95) is supported for two, and "three are relationships" (L109) has no quoted support for reconciliation.
8. **[I] Flaws in the supersession specification:** if "superseder must be admitted" is a precondition, it conflicts with PROPOSED→ADMITTED in the same act; and the guard admits CONTESTED while the transition covers only ADMITTED (L97–99).
9. **Amendment** as a new candidate transition, absent from F010's states and all member lists (L83–84, L121). Open: is it distinct, or a form of supersession (L149)?
10. **The twelve-question discovery sequence** (L25–30): commitment, owner, identity, evidence, sufficiency, epistemic state, confidence, change, invariance, the four relations, DDD kinds, smallest consistency boundary. The project calls it the "correct discovery sequence" (L32).
11. **Method claim (Session 1 inference):** the boundary question comes *twelfth*. Earlier formulations answered it first; the sequence "would have prevented" eight competing formulations (L34–38, L136–137). [I] A counterfactual, not shown; that an order is listed does not show dependence.
12. **v1.1 comparison:** §9 (forward-only, revision retains the prior state) governs *state* succession; content amendment under a stable KnowledgeId is "NOT ADDRESSED as far as this comparison reaches". Not a gap claim, not adjudicated; adjacent to C-4 and C-15 (L86–91).
13. **Boundary:** the table concerns claim mutability, not *authority validity over time* (F001's gap untouched) (L134–135).
14. **DDD candidates only:** Identity = immutable value object; three relationships; withdrawal a property; content of undetermined mutability; history a record (L117–124).
15. **Evidence limits:** model-generated, no external URLs; the questions are answered twice in one file, and agreement between passes is not corroboration; weight medium-low (L15–19, L145–146). [I] "Partially settles F013's blocker" (L108) sits badly with "recorded, unresolved" (L111).

## S0626 (S2-F023, review of F008; 143 lines, read whole). Depth: **full**

1. **Contradiction test: the "too large / too small" opposition dissolves (DIFFERENT QUESTION).** No item F008 keeps is on F007's exclusion list: F007 removes *mechanisms*, F008 retains *domain responsibilities*. One principle on two disjoint sets: mechanisms out, domain responsibilities in (L37–49, L75).
2. **Narrow residual:** F007 row 4 (Adjudication ≠ Execution) against F008's map, which holds both. "Genuine same-altitude disagreement" (L51), but classed POSSIBLE CONTRADICTION, *untested*; it needs the source's account of who executes (L76, L94). [I] The status strengths disagree within the file; L76 also writes "F008 row 4" for F007 row 4.
3. **The anti-minimalist warning, "the real deliverable":** the Kernel cannot simply be a generic rule evaluator. Too small a boundary moves *identity assignment* into a mechanism, which INV-KOS-IDENTITY-001 and INV-KOS-AGENCY-001 forbid (L112).
4. **Standing boundary question:** "does anything the domain must own now happen somewhere else?" Said to be invisible to conformance testing, since each rule passes (L135). [I] Tension: two invariants are said to forbid it, so a test of those could see it.
5. **Law-conformance argument:** if the nine are already law, nothing to implement; if not, a design without warrant; either way no work item (L106, L110, L129). [I] Hidden premises: law implies realised; and a design without this warrant has no other need.
6. **Provenance chain:** law → F-1…F-5 act → source → F008 → review; three unverifiable links, "fourth hand" (L15–31). Rule: no ownership rule is implemented from a report of a report (L124).
7. **Level separation:** fidelity / analytic validity / cross-artifact significance; analysis never implies fidelity was verified (L13, L33).
8. **Coverage defect:** six of nine items mapped (1, 3, 5, 6, 8, 9), conclusion drawn for nine; 2 (contract conformance), 4 (evidence admission) and 7 (representation-agnostic intake) unmapped, though plausibly mappable: incomplete showing, not error (L55–59).
9. **JustificationPath ownership split:** domain owns the admitted path and its sufficiency; mechanism owns production. Core + Port; NEEDS FURTHER EVIDENCE (L116, L124).
10. **Unmentioned ≠ excluded (Zero lens):** Authority's absence from the list is a fact; it may live unnamed in items 1–2 (L67–69).
11. **md5 shows no byte-identical twin,** narrower than "not a duplicate" (L61–65).
12. **F011 Q7–10 (are these domain concepts at all?)** questions category, not size: still the strongest untested candidate contradiction, unaffected by item 1 (L77).
13. **Consequence for F009:** its equilibrium criterion resolves a smaller problem than claimed, if the opposition is a framing artifact (L53, L98).
14. **Reach:** if the god-object critique hits lists A/B/C by form, it hits this map by the same form (L80). [I] This pulls against item 1: the critique by *form* (capability enumeration) is not dissolved by disjoint contents.
15. **Verdicts:** map TRUE-IF-VERIFIED + REDUNDANT + DO NOT IMPLEMENT; warning UNVERIFIED-BUT-VALUABLE + PRESERVE; "the weaker half can be the half worth keeping"; not adjudicated (L122–125, L143). [I] The disjointness test compares labels, not propositions: rule engine / evidence weighting against justification sufficiency / confidence assignment is not examined. [I] Item numbers cannot be reconciled: history is item 6 (L51), yet the listed order puts it ninth (L43), and item 9 is tied to confidence (L100).

## S0627 (S2-F022, review of F007; 140 lines, read whole). Depth: **full**

1. **Type error: rows are not distinctions.** Six rows; row 2 states two (one three-way), row 6 a three-way plus ownership. *Stated* distinctions exceed six, *independent* ones plausibly fewer (L19–33). A three-way split asserts pairwise distinctness (L29). [I] Pairwise count: 4 + 1 + 3 + 3 = 11, plus ownership.
2. **Distinct ≠ separately owned:** two concepts can be distinct yet co-owned (L29).
3. **Addressed by inclusion:** "NOT ADDRESSED" is wrong for Adjudication ≠ Execution, since §16 lists both sides in one locus; relabel CANDIDATE DISTINCTION AGAINST AN EXISTING INCLUSION. Not a verdict that law is right (L35–43). [I] By item 2 co-location does not settle distinctness, so "addressed" is stronger than shown; the sorting of the four verbs is the reviewer's own, against F007's "adjudication-side", with neither term defined.
4. **History ≠ Provenance ≠ Audit Log (row 6):** different retention, immutability and access needs; merged, the store is built to one requirement and the others fail silently (the audit log is purged, history must not be). Loss: reconstructibility, irreversible (L129–136). Homes: history core, audit log infrastructure, provenance port (L132).
5. **Mechanism Confidence ≠ Epistemic Confidence ≠ Evidence (row 2):** all may arrive through one port into one field; protected by *placement* only (R-1), which fails silently when one field carries two meanings. Loss: "who assigned this number?", unrecoverable (L114–121). Minimal remedy: different names at the port (L121).
6. **Triggers instead of building:** row 2, first persisted mechanism score; row 6, first retention/deletion/access rule (L118, L133). Row 4 is an ownership question; its gap is hypothetical (L125–127). [I] The summary's "each with a named trigger" (L140) has no explicit trigger for row 4, which also lacks sub-answers 2, 4, 6.
7. **Useful ≠ accepted:** the project refused the definition and called the result useful; its stance on the diagnosis is *not recorded*. The "more corpus weight" ranking falls with it (L47–55).
8. **Independence of rows:** 1, 3, 5 restate one principle (mechanism/quality attribute ≠ domain responsibility); three families (L31–33). [I] These omit row 4, a fourth. [I] "Are RESTATEMENT" (L31) against "untestable without the source's own framing" (L83).
9. **Convergence needs the same proposition:** different altitudes cannot converge; a shared error-pattern (boundary justified by relatedness rather than by what it protects) is resemblance. KCON-012 = POSSIBLE INDEPENDENT ARRIVAL, untested, perhaps the corpus's strongest (L57–63, L95).
10. **Critique extends by form to lists A/B/C,** a sound and marked inference, hence also to F008's map, which "sharpens" the F007↔F008 tension (L65–69). Contrast S0626, which dissolves it.
11. **Composite provenance:** the diagnosis is model-generated, the project's contribution is the refusal (L13–17).
12. **Already-protected rule:** rows 1, 3, 5 are DO NOT IMPLEMENT; a second statement creates two places to change (L105–112).
13. **Row 4 "only genuine F007↔F008 disagreement"** cited from S2-F023 (L125). [I] Stronger than S0626's "untested".
14. **Limits:** access to v1.1 unknown; fidelity and selection unknowable; sufficiency test withheld (L81–83, L91).
15. **Summary:** 3 DO NOT IMPLEMENT, 3 NEEDS EVIDENCE, 0 IMPLEMENT; a guard against a future merge (L140). [I] Rows 4 and 6 are the "two genuine contributions" (L95), yet row 2 is "the sharpest of the six" (L116): two unstated criteria.

## S0628 (S2-F021, review of F006; 173 lines, read whole). Depth: **full**

1. **H_sem(K|𝒦) is two-place;** use as a one-place property of an expression is a *type error* (L23–25).
2. **Type correction, not nullification:** "no absolute epistemic weight" holds only if absolute = independent of 𝒦; under a fixed declared 𝒦 it is well defined and can carry weight relative to it (L25–27).
3. **Knowledge-base-relative only:** 𝒦's referent is undetermined; knowledge base, participant, organisational, corpus and context are five referents. "Participant/context-relative" contradicts F006's own open question (L33–41).
4. **Two-session scope limit:** Session 2 tests reasoning, classification and consistency, never fidelity or selection completeness; "reviewed" ≠ verified against the source (L15–19). Absence in a selection is not absence in the source (L98).
5. **Measure ≠ estimator ≠ implementation:** H_sem/NSID quantity; LLM estimation/normaliser mechanism; URDNA2015 and Gödel fingerprints implementation. A quantity could be domain-relevant while its estimator is outside; merging them decides by classification (L49–57). [I] "Quantity" is not on the altitude list it invokes (semantics · mechanism · implementation).
6. **Silence ≠ agreement:** proposing no kernel role is absence of a rival claim; *compatible / not applicable*, never convergent (L82–84). Independence must not be manufactured from silence.
7. **Compatibility with a rule is not evidence the rule is correct** (L75). Non-contradiction ≠ support: the C-1 handling is the model (L80).
8. **Low entropy ≠ Certainty has a prior reason:** dispersion and warrant are different quantities, so it would hold even for an absolute measure; KB-relativity is an *additional* reason. Independent arrival UNKNOWN: v1.1 precedes by about 2h17m (L79).
9. **Engineering risk:** a stored entropy is a number that looks like certainty, unstable across readers (L161); bare scalars cannot be reproduced, compared or falsified (L141).
10. **Guard:** any recorded metric carries its 𝒦, no bare scalar (L141, L171); status "already protected" by r4/R-1 (L157, L167). [I] Inconsistent: r4/R-1 forbid the certainty reading, not storage without 𝒦; and L167 makes loss depend on implementing "without the guard", implying it is not already there.
11. **Classification by law-conformance is inherited, not derived** (L47).
12. **Ordering ≠ conceptual priority:** "earliest document" rests on unshown enumeration and assigned save timestamps; restated as earliest *filename timestamp* processed so far (L59–71).
13. **H_sem as candidate value object** is Session 1's interpretation and self-cancelling under r4 (port vocabulary, never an aggregate member); "no entity, no aggregate, no invariant" governs (L86–92). [I] Non-membership in an aggregate does not by itself exclude a value object elsewhere.
14. **Kernel: no** (refuses no transition, assigns no identity, determines no state, retains no history) (L152). [I] Serves as a four-part kernel test, as S0627's §16 list. Admission implication consistent but unverified (L96–98).
15. **Verdict separation:** true / externally supported / analytically useful / do not implement are separate judgements (L173). Shared applicability of one's own principle is not a relation between documents (L81). Framing inheritance inside one artifact (L39, L120). [I] Header counts 3 challenges (L8); at least .2, .3, .5, .7 are headed CHALLENGE, plus one row of .6.

## Cross-source table

| Topic | Relation |
|---|---|
| F007↔F008 tension | S0626 dissolves it except row 4, and that untested. S0627.6 says the extension by form *sharpens* it, and L125 calls row 4 "the only genuine" disagreement. [I] Unreconciled: contents versus form |
| Adjudication/Execution | S0627: both in §16's kernel. S0626: both in F008's map. [I] So the law's inclusion sides with F008's inclusion; neither file defines the pair or states this |
| Confidence | S0625 makes it mutable via evidence and governance. S0627 separates mechanism, domain and evidence. S0628: a measure must not look like confidence |
| History | S0625: its contents depend on content mutability. S0627: must be kept apart from provenance and audit log |
| Absence | S0625 "not addressed as far as reached"; S0626 unmentioned ≠ excluded; S0627 included ≠ unaddressed; S0628 silence ≠ agreement |
| "Strongest independence" | S0628: F005/F006 "best so far". S0627: KCON-012 "may be the strongest so far" |
| Implementation | S0626–S0628 recommend zero implementation; minimal forms are a question, a naming, one field |
| Session 2 criteria against S0625 | [I] Its ordering statements by minutes, "first", "sharpest", and "agree" for reconciliation (L131) are the kinds of claim S0628.5–.6 challenge |

## Lineage note

- S0626–S0628 are one voice (Session 2): shared template, vocabulary and reciprocal citations (S0627 cites S2-F023; S0626 cites S2-F022 and S2-F017). Count as one line.
- S0625 is Session 1, resting on one model-generated, project-edited composite. Session 2's objects are Session 1 artifacts; S0625 itself is not reviewed here. Session 2 cannot see the corpus, so it adds no independent evidence about what the sources say. Independence of the two sessions: not shown.
- Index order reverses the finding order (F023, F022, F021).

## Files opened and commands run

**Opened (Read, whole):** `03-methodology/REVIEWER-INSTRUCTIONS.md`; `03-methodology/RULEBOOK-v1.5.md`; `BRIEF-W1-STEP1.md` (C171); and the four sources S0625–S0628 at the brief's paths.
**Command (one Bash call):** for each of the four paths, `grep -Fc <path>` on `CORPUS-ALLOWED.tsv` (1 match each), and `wc -l` on the source (151, 143, 140, 173; all match the brief).
No git history, globs, recursive search, scratch files or edits. No refusals. Figures and counts marked [I] were worked out by hand from the cited lines; no script was run.
