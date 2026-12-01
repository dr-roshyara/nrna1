# Consolidation S0571–S0596: settlement proposal, part 2: §8.151–§8.153 (for the Principal's review; nothing applied)

*2026-12-01. The Professor, drafting part 2 of the settlement proposal on the Principal's instruction of 2026-12-01 (items 1, 2, 7).*

*Inputs, with sha256 files in `06-theory/manuscript/review/CONSOLIDATION-S0571-S0596/`:*
- *REPORT-C (`SHA256-REPORT-C.txt`, 6424c871…) and REPORT-C2 (`SHA256-REPORT-C2.txt`, ff2d5889…);*
- *REPORT-D and REPORT-D2, for D-14 and D2-18 only (68df22b0…, c30da764…);*
- *INTEGRATION-REPORT (`SHA256-INTEGRATION.txt`, d3134250…; `06deaa0b9`), accepted by the Principal as the basis.*

*Line numbers are the working book's. The working book equals the frozen copy (diff -rq of manuscript/ and THEORY-MAP.md: no difference), so they are also the copy's.*

*Marks:*
- *"checked" = I read the book line and, where cited, the source line myself.*
- *"acc." = accepted on the reviewer's quoted evidence.*

*Every dated 08.99 row is annotated, never rewritten (ES-004.3). Each changed file gets one dated settlement row, with no gate counts (HANDOVER §2).*

**Project-rule influence (D-T1):** none. No disposition rests on the project's CLAUDE.md files or on the methodology freeze.

**Coordination with the other parts.** Block 11's lines for §8.151–§8.153, and its preface, are proposed here. D-14 (part 3's finding) is handled here only for its parts (a) and (b) and for the §8.151–§8.153 share of part (c). Part 3 keeps D-14 for §8.154–§8.155 and must not edit these bullets a second time.

## 1. Confirmed corrections

Each item is anchored by its finding ID. When several IDs edit the same text, they form one block (integration §6).

### §8.151

#### C-02 + C-03 = F-06 (normal; integration C/C; REPORT-C §2 C-02, C-03; REPORT-C2 §2 F-06)
- **Location:**
  - §8.151 C1 header (L53);
  - the status-set bullet (L54);
  - restatements in title L1, .1 item 1 (L9), index L166, map L325, and block 11 §8.151 bullet 1 (08.SUMMARY L304).
- **Current text (L54, two sentences and a pointer):**
  - "VALID with value 0 ("zero measured evidence", S0572 L84) and UNKNOWN, meaningful but not known (L95), both fall under the book's "not attested" (§9.18 L70): no evidence entry is live in either case."
  - "UNKNOWN agrees in form with U (§9.18 L70) only where the alternatives are named; S0572's UNKNOWN is an unmeasured value, not g1's undetermined class (§8.143 C2)."
  - "… which is not versioned (§9.20 L64; T10-11)."
  - Closing verdict: "*VALID-0 and UNKNOWN in "not attested", their split open (T9-15); …*"
  - Header L53: "VALID-0 and UNKNOWN both "not attested" in D, their split T9-15's open question, UNKNOWN in form with U only where the alternatives are named;"
- **Proposed text:**
  - L54, first sentence: "VALID with value 0 ("zero measured evidence", S0572 L84), and UNKNOWN, meaningful but not known (L95), where no alternatives are named, fall under the book's "not attested" (§9.18 L69): no evidence entry is live in either case."
  - L54, second sentence: "UNKNOWN agrees in form with U (§9.18 L70) only where the alternatives are named; a U is never shown as "not attested" (§9.18 L144), so the two cases of UNKNOWN are exclusive. S0572's UNKNOWN is an unmeasured value, not g1's undetermined class (§8.143 C2)."
  - Pointer: "(§9.20 L65; T10-11)".
  - Closing verdict: "*VALID-0, and UNKNOWN without named alternatives, in "not attested", their split open (T9-15); UNKNOWN with named alternatives in form with U; …*" (the rest unchanged).
  - Header L53: "VALID-0, and UNKNOWN where no alternatives are named, "not attested" in D, their split T9-15's open question; UNKNOWN with named alternatives in form with U;"
  - Title L1, index L166, map L325, block 11 bullet 1: "VALID-0 and UNKNOWN both "not attested"" → "VALID-0 and UNKNOWN without named alternatives both "not attested"".
  - .1 item 1 (L9): "a zero value and "unknown" both fall under its "not attested"" → "a zero value, and "unknown" where no alternatives are named, fall under its "not attested"".
- **Evidence and reasoning (checked):**
  - §9.18 L69 is the "not attested" row, L70 the U row, and L144 says "U is never shown as "not attested" (CON-0221)".
  - §9.20 L64 is blank; L65 holds "Covers and the identity link: inputs, with an open tension".
  - The current text maps UNKNOWN to both classes without a condition in the first sentence. D keeps the two classes exclusive, so the case split must appear wherever both mappings stand.
  - The Src content (S0572 L84, L95) is unchanged. Only the Int mapping is split.
- **R3 (integration §4 and my own check):**
  - Title L1, .1 item 1, index L166, map L325, block 11 bullet 1: same change.
  - §8.152 C2 UNKNOWN bullet (L65): see F-10, its own change.
  - Claim citations of §8.151 C1 (08.152:54, :76; 08.153:56, :57, :76; 08.154:48; 08.155:43): none restates the status split; no change.
  - 08.99 rows L246, L249: history; no change.
- **Origin:** settlement text (W-03, W-07, W-13).
- **Change-log row:** yes (08.99, the consolidation row).

#### C-16 = F-01 (DOWNGRADED: normal, from C2's high; integration M; REPORT-C §2 C-16; REPORT-C2 §2 F-01)
- **Location:**
  - §8.151.2, S0573 bullet "Contribution" (L35) and S0574 bullet "Corrections to v0.2" (L46);
  - §8.151 C1 status-set bullet (L54);
  - §8.151.4 second bullet (L92).
- **Current text:**
  - L35 ends "… "**preserves the relevant empirical relations and operations**" (L25)."
  - L46 begins "*Corrections to v0.2:* the base measure explicit (L367–379); …"
  - L54 has no sentence on S0573's or S0574's NOT_APPLICABLE.
  - L92: "T9-15 receives S0572's split of VALID-0 from UNKNOWN as input; T10-11 the not-computable case at a past cut; …"
- **Proposed text:**
  - L35, append: "; where the representation conditions fail, "MeasurementStatus = NOT_APPLICABLE", "a **boundary condition**, not an implementation error" (L46–62), and combining two ordinal values without a conjoint model gives NOT_APPLICABLE (L1150–1163)".
  - L46, after "the base measure explicit (L367–379)", insert: ", with density "NOT_APPLICABLE" where absolute continuity fails or λ is not specified (L142; L379)".
  - L54, after the sentence ending "(§8.12 C6).", insert: "S0573 and S0574 use NOT_APPLICABLE in a second sense: the outcome of a failed representability or base-measure check on a measure under a regime (S0573 L46–62, L1150–1163; S0574 L142, L379), not a property of the subject's kind (§2.8.6 L171). This is a second divergence in part, input to T9-15 and T10-11."
  - L92: "T9-15 receives S0572's split of VALID-0 from UNKNOWN, and S0573–S0574's NOT_APPLICABLE as a check's outcome, as input; T10-11 the not-computable case at a past cut and that outcome; …"
- **Evidence and reasoning (checked):**
  - S0573 L46–62 has "MeasurementStatus = NOT_APPLICABLE" after "Does the empirical relation … even admit a numerical representation? If not:", with "a **boundary condition**, not an implementation error".
  - S0573 L1150–1163 has combine(relevanceOrdinal, confidenceOrdinal) → NOT_APPLICABLE "unless an explicit conjoint measurement model exists".
  - S0574 L142: "If absolute continuity fails, knowledge density is **NOT_APPLICABLE**"; L379: "If `λ` is not specified, density is **NOT_APPLICABLE**".
  - The header's "NOT_APPLICABLE in form, a divergence in part" stays true, so no result changes. Hence normal (integration §2).
  - C2's further reading, that this sense "covers what S0572 would call NOT_COMPUTABLE", is not adopted: S0572 does not gloss NOT_COMPUTABLE (§8.151.2 L26), and the integration's correction omits it.
- **R3:**
  - Header L53, index L166, map L325: stay true ("in part").
  - §8.151.4 L92: same change (above).
  - 08.152:54, 08.153:57, :76, 08.154, 08.155 claim citations: they do not restate the NOT_APPLICABLE ground; no change.
- **Origin:** draft text (Rec + Cl omission).
- **Change-log row:** yes.

#### C-01 (DOWNGRADED: normal, from C's high; integration M; REPORT-C §2 C-01)
- **Location:** §8.151 C1 header (L53); the non-redundant work test bullet (L59).
- **Current text:**
  - L59: "… As removal, it agrees in form with the book's reading of removal as necessity relative to a requirement set only (§8.139 C2) and with removal over real episodes (§8.143 C1; §8.142 C1). As "cannot be reconstructed from the other preserved structures", it is non-derivability, … The test restates S0511's and S0526's in one line (§8.143). *In form, as recorded, in both readings.*"
  - Header L53: "the non-redundant work test in form as removal and as non-derivability;"
- **Proposed text:**
  - L59, last two sentences: "The test restates S0511's principle (§8.139 C2) and S0526's (§8.143 C1) in one line. S0572 uses it as "the gate" for making a Kernel primitive (L1006) and states no requirement set; placement by removal is a divergence (§8.139 C2). *In form, as recorded, in both readings; its use as a placement gate a divergence (§8.139 C2).*"
  - Header L53: "the non-redundant work test in form as removal and as non-derivability, its use as a placement gate a divergence;"
- **Evidence and reasoning (checked):**
  - S0572 L1002–1006: "The key criterion remains our **Non-Redundant Work Test** … That should be the gate."
  - §8.139 C2 header: "the removal test, agreed for necessity relative to a requirement set only, placement by removal a divergence, with the trivial case". Its body holds S0511's "Non-Redundant Work Principle" (S0511 L648–650).
  - §8.143 names S0526 and S0527, not S0511, so the pointer "(§8.143)" for S0511 is wrong.
  - Severity: no result rests on the test, so normal (integration §2).
  - S0526's home as §8.143 C1 is acc. (C and the integration). §8.143's header is not re-read for the test.
- **R3:**
  - 08.152:54, :76; 08.153:56, :57, :76; 08.154:48; 08.155:43 (claim level): none concerns the test; not affected.
  - Index L166, map L325: they do not restate the test; not affected.
  - The "(§8.143)" pointer in §8.151.2 L49 is deleted under C-07.
- **Origin:** settlement text (W-15).
- **Change-log row:** yes.

#### C-07 = F-05, §8.151 part (normal; integration M, F-05's administration point R; REPORT-C §2 C-07; REPORT-C2 §2 F-05)
- **Location:** §8.151.2 "Across the four" (L49).
- **Current text:** "S0572's non-redundant work test restates a principle earlier in the line (S0511, S0526; §8.143), and its transitions continue S0528's line (§8.144) *(added at review, W-15)*."
- **Proposed text:** "S0572's non-redundant work test restates a principle earlier in the line (S0511, S0526), and its transitions continue S0528's line *(added at review, W-15; book homes moved to C1 at the consolidation S0571–S0596)*."
- **Evidence and reasoning (checked):**
  - L17: "No book home is used in this subsection."
  - C1 already carries both homes: L59 with C-01's correction, and L58 "§8.144 C1, from S0528's material".
  - The source-level lineage statement stays in .2. Only the homes move.
- **R3:** no inbound line cites .2 (C2, the integration).
- **Origin:** settlement text (W-15).
- **Change-log row:** yes.
- The §8.153 part is under §8.153 below.

#### F-02 + C-19 (+ INT-02, see block 11) (normal; integration C/C; REPORT-C2 §2 F-02; REPORT-C §2 C-19)
- **Location:** §8.151.2 S0574 bullet heading (L43); "Across the four" (L49), first sentence.
- **Current text:**
  - L43: "(a different voice and format; quotations from the book are not checked against it)".
  - L49: "S0572 and S0573 are one voice, in one conversation, and S0573 builds on S0572's measurement result (S0573 L251–257)."
- **Proposed text:**
  - L43: "(a different format and style; quotations from the book are not checked against it)".
  - L49: "S0572 and S0573 are not shown independent: one day, under six minutes apart, a shared vocabulary, a presumption of shared lineage. S0573's "We previously had … MeasurementResult Value Status" (L251–257) is the model v0.2 introduced (S0572 L44–47), so its relation to S0572's reply is not shown."
  - The next sentence stays: "S0574 answers v0.2's notation, not S0572's corrections; all three descend from v0.2 and count, where they agree, as one line, continuing S0565–S0569."
- **Evidence and reasoning (checked):**
  - S0573 L251–257 reads "This is one place where our previous model should change / We previously had: MeasurementResult Value Status", without naming S0572.
  - S0572 L44–47: "The document introduces: MeasurementResult=(Value,Status)", which is v0.2's model.
  - The filename times are 18:36:52 and 18:42:34.
  - §8.06 C1's sense note: "one voice" is the lineage unit; "voice" as a style does not count. The settled lineage form is §8.06 C1 and C3.
- **R3:**
  - Map L325 ("S0572–S0574 descend from v0.2 … one voice where they agree"): stays (F-04 rejected, §2 below).
  - Block 11 preface: a different change (INT-02, below).
  - No claim or index row cites the sentence.
- **Origin:** draft text (Rec).
- **Change-log row:** yes.

#### C-18 (normal; integration C; REPORT-C §2 C-18)
- **Location:** §8.151.2 S0572 "Distinctions" (L30).
- **Current text:** "transitions with (from, to, type, reason, agent, time) and types EXPAND, REVISE, CONTRACT, SUPERSEDE, CHALLENGE, REINSTATE (L407–427), with …"
- **Proposed text:** "v0.2's transition model ("v0.2 defines", L405), with (from, to, type, reason, agent, time) and types EXPAND, REVISE, CONTRACT, SUPERSEDE, CHALLENGE, REINSTATE (L407–427), endorsed by S0572 ("I strongly support this", L432), with …"
- **Evidence (checked):** S0572 L405 "v0.2 defines:"; L432 "I strongly support this."
- **R3:** none. C1's transitions bullet (L58) maps S0572's statement L437, which stays S0572's.
- **Origin:** draft text (Rec, attribution).
- **Change-log row:** yes.

#### C-04 (normal; integration C; REPORT-C §2 C-04)
- **Location:**
  - §8.151 C2 header (L63) and the invariant bullet (L65);
  - .1 item 3 (L11), .6 L111, title L1, index L166, map L325, block 11 §8.151 bullet 3 (08.SUMMARY L306).
- **Current text:**
  - L65 premise: "D's only comparisons are of order, CE* ordering acts by act time and cuts being positional (§9.20 Th4). Order comparisons are admissible on an ordinal scale, and D performs no arithmetic or aggregation on them."
  - L65 verdict: "*Met by D's admissible order comparisons; a constraint mainly on regimes.*"
  - Header L63: "the meaningfulness invariant met by D, whose only comparisons are orders of act time and position, admissible on an ordinal scale [Ded],"
  - L11: "D compares only the order of act times and positions, which an ordinal scale permits, so the rule is met there;"
  - .6 L111: "D compares orders, admissibly (C2)".
  - Title, index, map, block 11: "the meaningfulness invariant met by D's admissible order comparisons".
- **Proposed text:**
  - L65 premise: "D's comparisons are equality of identifiers (§9.10 L36), inclusion of scopes ("above the issuer's scope", §9.13 L45), counts of uses ("at most one use counts", §9.13 L40), and orders of act time and position, CE* ordering acts by act time and cuts being positional (§9.20 Th4). Each is admissible on its scale (equality on a nominal scale, inclusion on sets, a count on an absolute scale, order on an ordinal scale), and D performs no other arithmetic or aggregation."
  - L65 verdict: "*Met by D's admissible comparisons; a constraint mainly on regimes.*"
  - Header L63: "the meaningfulness invariant met by D, whose comparisons (equality of identifiers, inclusion of scopes, counts of uses, orders of act time and position) are each admissible on their scale [Ded],"
  - L11: "D compares identifiers for equality, scopes by inclusion, uses by count, and act times and positions by order, each as its scale permits, so the rule is met there;"
  - .6 L111: "D compares, and each comparison is admissible on its scale (C2)".
  - Title L1, index L166, map L325 ("(Th4)" → "(§9.10 L36; §9.13 L40, L45; Th4)"), block 11 bullet 3: "met by D's admissible comparisons".
- **Evidence and reasoning (checked):**
  - §9.10 L36: "two calls are the same iff (k, x, t, s, u) are equal".
  - §9.13 L40: "at most one use counts (R4a v8)".
  - §9.13 L45: ""above the issuer's scope" is read against the scope of the basis".
  - The premise "only order" is false. The conclusion survives with the extended premise. The label stays [Ded].
- **R3:**
  - Same change: .1 item 3, header, .6 L111, title L1, index L166, map L325, block 11 bullet 3.
  - 08.153:48, :56, :83 and 08.154:48 cite §8.151 C2 for "no metric or measure needed" or the measurement gate; they stay true.
  - 08.99 L246 ("met vacuously"): history; no change.
- **Origin:** settlement text (W-11).
- **Change-log row:** yes.

#### F-13 (normal; integration C, settlement text per the integration, not draft as C2 said; REPORT-C2 §2 F-13)
- **Location:** §8.151 C2 invariant bullet (L65), after "… which is where the source's own Scale-Safety Principle sits (L1142–1163)."
- **Current text:** (no sentence on the invariant's owner).
- **Proposed text, insert:** "In D the invariant holds by the definition of the answers (Th1, Th4), not through an operation that checks it; for a regime outside D no owner is identified (§10.3)."
- **Evidence and reasoning:**
  - S0573 L171 calls it a Kernel invariant (acc.); scale determination is left to regimes (L1309–1312, acc.).
  - §10.3: an invariant has an owner, the operation that guarantees it. §8.153 C1 L50 asks the same question for factivity (checked).
  - Int; it adds no result.
- **R3:** 08.152:53, 08.153:48, :56, :83, map L325 do not restate the "holds" sentence; no change.
- **Origin:** settlement text (W-11).
- **Change-log row:** yes.

#### C-05 (normal; integration C; REPORT-C §2 C-05)
- **Location:** §8.151 C2 table corrections (L72) (a); .6 L110.
- **Current text:**
  - L72: "(for a metric with one non-zero value, min(d, 1) on ℝ serves as the witness instead)".
  - .6 L110: "That the metric axioms make a distance a ratio scale (C2)."
- **Proposed text:**
  - L72: "(for a metric with only one non-zero value the correction fails: every relabelling that keeps it a metric is then a positive multiple of d; the general claim is witnessed on ℝ by d′ = min(d, 1))".
  - .6 L110: "That the metric axioms in general make a distance a ratio scale (C2)."
- **Evidence and reasoning (checked by derivation):**
  - For d with one non-zero value a, any increasing f with f(0) = 0 keeps the metric axioms, and f(a) = (f(a)/a)·a, so every admissible relabelling is a positive multiple of d.
  - On ℝ with the usual metric, min(d, 1) is a metric and not a positive multiple of d.
  - The header's boundary ("two distinct non-zero values") is right and stays.
- **R3:** none outside the section (the integration, my own check).
- **Origin:** settlement text (W-12).
- **Change-log row:** yes.

#### INT-01 (normal; new at the integration; integration §2, §13 14c (b))
- **Location:** §8.151 C2 table corrections (L72) (b).
- **Current text:** "With the connectives as relations, the only automorphism of {F, T} preserving ∧ is the identity (the swap maps ∧ to ∨), so the absolute label is defensible there."
- **Proposed text:** "With the connectives as relations, the only automorphism of {F, T} preserving ∧ is the identity (the swap maps ∧ to ∨). Whether this makes the scale absolute depends on the numerical representation chosen: with ∧ read as the product on {0, 1}, the identity is the only admissible relabelling, an absolute scale; with ∧ read as min on ℝ, every increasing relabelling preserves it, an ordinal scale. So the absolute label is defensible for a representation that fixes the values, not by the rigidity of ∧ alone."
- **Unchanged:** the closing verdict "*(a) holds with its boundary; (b) holds for bare labels; S0573's point that labels alone do not suffice stands.*" and the header's "the truth correction holds for bare labels only [Ded]".
- **Evidence and reasoning (checked by derivation):**
  - Product on {0, 1}: an injective φ with φ(xy) = φ(x)φ(y) needs φ(1) = φ(1)², so φ(1) ∈ {0, 1}, and φ(0) = φ(0)φ(x); injectivity then forces φ(0) = 0 and φ(1) = 1.
  - Min on ℝ: any strictly increasing φ preserves min.
  - Rigidity of {F, T} under ∧ is a property of the relational system. Uniqueness in representational measurement depends on the numerical system the values are mapped into.
  - The hedge stays ("defensible", "for a representation"). Nothing is widened: the [Ded] still rests on the scale definitions as S0573 reports them (the existing last sentence of (b)).
- **R3:** .6 has no truth line. Index L166, map L325 and block 11 do not restate the truth correction. 08.99 L249 (W-08): history. No change elsewhere.
- **Origin:** settlement text (W-08).
- **Change-log row:** yes.

#### C-06 (normal; integration C; REPORT-C §2 C-06)
- **Location:** §8.151 C4 header (L84).
- **Current text:** "precision not fabricated, agreed (Src; Int; …"
- **Proposed text:** "precision not fabricated, agreed in direction (Src; Int; …"
- **Evidence (checked):** body L87 closes "*Agreed in direction.*"
- **R3:** 08.153:81 cites §8.151 C4 for the lens definitions only; not affected.
- **Origin:** draft text.
- **Change-log row:** yes.

#### F-12 (normal; integration M: draft text, not settlement as C2 said; REPORT-C2 §2 F-12)
- **Location:** §8.151 C3 "Internal defects" (L80).
- **Current text:** "Λ_A "a positive martingale" (L336) and "Λ_A = 0 on some B" (L342);"
- **Proposed text:** "Λ_A "a positive martingale" (L336) and "Λ_A = 0 on some B" (L342), inconsistent if "positive" is strict;"
- **Evidence (checked):** S0574 L336–342 as quoted. A non-negative density process may vanish on a set where the measures are not equivalent. The source does not say which reading it means.
- **R3:** none. The defects are source defects that nothing rests on.
- **Origin:** draft text. The integration corrected C2's field: W-18 added other defects, but this item stood in the draft.
- **Change-log row:** yes.

#### C-14 = F-17, §8.151 part (normal; integration M; F-17's retag to "application" R; REPORT-C §2 C-14; REPORT-C2 §2 F-17)
- **Location:** role parentheses of §8.151 C2 (L63) and C3 (L75).
- **Current text:**
  - L63: "… the measurement studies, the estate's research plan (record); other mappings, supporting/viewpoint)."
  - L75: "… its framework, supporting/viewpoint; other mappings, supporting/viewpoint)."
- **Proposed text:**
  - L63: "… the measurement studies, the estate's research plan (record); the [Ded] results (the invariant in D, the two table corrections, the coherence example), supporting (no sub-type fits; see the open question in §3); other mappings, supporting/viewpoint)."
  - L75: "… its framework, supporting/viewpoint; the [Ded] result on change of measure, supporting (no sub-type fits); other mappings, supporting/viewpoint)."
- **Evidence and reasoning:**
  - ROLE-CLASSIFICATION-PROPOSAL §2 row 3 defines a viewpoint as a reading that "produced no new result" (acc., C and C2). These results appear in .6.
  - "Supporting" is right. The sub-type is not. See §3 for the criteria question.
- **R3:** roles are not cited by inbound lines. Block 11 role marks: see the block 11 item.
- **Origin:** settlement text (W-14 retags).
- **Change-log row:** yes.

### §8.152

#### C-14, the Ded label (normal; integration M; REPORT-C §2 C-14)
- **Location:** §8.152 C1 header label (L43).
- **Current text:** "(Src; Int, within D; roles: …"
- **Proposed text:** "(Src; Ded; Int, within D; roles: …", and in the role parenthesis, before "other mappings, supporting/viewpoint", add: "the [Ded] countermodel on participants' estimates, supporting (no sub-type fits);".
- **Evidence (checked):** L46 carries "[Ded]" (E[X | ℱ^A] = E[X | ℱ^B] = E[X] under independence).
- **R3:** none.
- **Origin:** settlement text (W-09).
- **Change-log row:** yes.

#### C-10 (normal; integration C; REPORT-C §2 C-10)
- **Location:** §8.152 C1 "Participants" (L46).
- **Current text:** "the sources' "consequently" (S0575 L369) and "Therefore" (S0576 L808–814) overstate it:"
- **Proposed text:** "the source's "consequently" (S0575 L369) overstates it; S0576's "Therefore … is completely normal" (L808–816) claims only that the estimates may differ, which holds:"
- **Evidence (checked):**
  - S0575 L365–371: "ℱ_t^A ≠ ℱ_t^B and consequently: …".
  - S0576 L808–816: "Therefore: X̂_t^A ≠ X̂_t^B is completely normal."
- **R3:** .6 L84 ("That two participants … necessarily have different estimates") stays true.
- **Origin:** settlement text (W-01, W-09).
- **Change-log row:** yes.

#### C-09 (normal; integration C; REPORT-C §2 C-09)
- **Location:**
  - §8.152 C1 reconstruction bullet (L50), its closing verdict and the header (L43);
  - title L1, index L167, map L326.
- **Current text:**
  - L50: "Recomputing answers from what was recorded by a time agrees in form with re-deriving Req's answers at a past cut, given inputs accepted by a recorded step (§8.143 C1; T10-11)."
  - Verdict: "*In form for D's answers at a cut; …*"
  - Header: "reconstruction from available information, in form for D's answers at a cut,"
  - Title: "reconstruction from what a participant could see, in form for answers at a cut"
  - Index L167: "reconstruction at a cut in form"
  - Map L326: "the Information-History Principle in form for answers at a cut (T10-11)"
- **Proposed text:**
  - L50: "… given inputs accepted by a recorded step, except after a recorded loss, when the answer rests on what the loss entry keeps or is U with the loss named (§8.143 C1; §8.144 C2; §8.148 C2; §9.10 L37; T10-11)."
  - Verdict: "*In form for D's answers at a cut, except after a recorded loss; …*"
  - Header, title, index L167, map L326: add ", except after a recorded loss" after "at a cut".
- **Evidence (checked):**
  - §8.144 C2 header: "… agreed in form for Req's core, given recorded versions, except after a recorded loss …".
  - §8.148 C2 header: "a reconstructible snapshot in form, given recorded versions, except after a recorded loss (T10-11)".
  - §9.10 L37: "… unless a recorded loss … has since removed an entry the answer rests on".
- **R3:**
  - Index L167 and map L326 (integration §4): same change.
  - Header L43 and title L1 (my check): same change.
  - .1 item 3 ("given its inputs"): stays true.
  - 08.153:47, :52, :58: stay true (pointers and homonyms).
- **Origin:** settlement text (W-02).
- **Change-log row:** yes.

#### C-08 = F-07 (normal; integration C; REPORT-C §2 C-08; REPORT-C2 §2 F-07; the one tool flag confirmed by both)
- **Location:** §8.152 C1 "Further corrections" (L54), last sentence.
- **Current text:** "…, with the divergences for the class and standing (§8.143 C1), as §8.151 C1 maps S0572's."
- **Proposed text:** "…, with the divergence for the class and, conditionally on CE's placement, for standing (§8.143 C1), as §8.151 C1 maps S0572's."
- **Evidence (checked):** §8.151 L61; §8.152 L48 "and conditionally for standing, on CE's placement (§8.143 C1)".
- **R3:** inbound lines to §8.152 C1 (08.153 ×3, 08.154, 08.155, map L326, index L167) do not repeat this clause; no change.
- **Origin:** settlement text (W-12).
- **Change-log row:** yes.

#### F-10 (normal; integration M; REPORT-C2 §2 F-10)
- **Location:** §8.152 C2 "UNKNOWN" (L65).
- **Current text:** "Whether UNKNOWN is a state of an identified object or an absence (L279–284) meets U as an answer about an item, kept apart from absence (§8.148 C1; §9.20 Th1), input to T9-15. *In form; input to T9-15.*"
- **Proposed text:** "Whether UNKNOWN is a state of an identified object or an absence (L279–284) meets U as an answer about an item, kept apart from absence, only where the alternatives are named, and "not attested" otherwise (§8.148 C1's pairing of "alternatives remain" with U and "not represented" with "not attested"; §8.151 C1's limit; §9.20 Th1), input to T9-15. *In form where the alternatives are named; input to T9-15.*"
- **Evidence (checked):** §8.148 C1 header: ""alternatives remain" with U, "not represented" with "not attested""; §8.151 L54. S0577 L279–284 acc.
- **Coordination:** D-01 = D2-01 (part 3) re-homes §8.155 C1's use of §8.148 C1. This item cites §8.148 C1 in its own sense and is consistent with that re-homing.
- **R3:** inbound lines to §8.152 C2 (08.153 ×3, 08.154 ×4, 08.155 ×3, map L326) do not repeat the UNKNOWN mapping; no change.
- **Origin:** settlement text.
- **Change-log row:** yes.

#### C-11 = F-03, S0575–S0576 part (+ G's drift item) (normal; integration C; REPORT-C §2 C-11; REPORT-C2 §2 F-03)
- **Location:** §8.152.2 "Across the three" (L39), first sentence; map L326.
- **Current text:**
  - L39: "S0575 and S0576 are one voice with S0572–S0573 (S0576's highest text overlap is with S0575, 7.7%) and correct S0574; where they agree with each other they are one line, continuing S0565–S0574."
  - Map L326: "S0575 and S0576 (one voice with S0572–S0573) correct S0574's filtering framework:"
- **Proposed text:**
  - L39: "S0575 and S0576 were written 99 seconds apart on the same uploaded synthesis, with a shared section order and shared examples; with S0572–S0573 they share one day and one vocabulary. They are not shown independent of each other or of S0572–S0573: a presumption of shared lineage. They correct S0574; where they agree they count as one line, continuing S0565–S0574."
  - Map L326: "S0575 and S0576 (not shown independent of S0572–S0573; a presumption of shared lineage) correct S0574's filtering framework:"
- **Evidence and reasoning:**
  - Filename times 18:46:16 and 18:47:55 (checked).
  - S0576 L1–8 reviews "this latest synthesis" (checked). S0575 L5 corrects "The synthesis" (checked).
  - The C158 inventory L185 records the shared section order and examples (checked).
  - The 7.7% is a K9 window measurement between S0576 and S0575 only. It is administration and says nothing about S0572–S0573, so it is dropped.
  - Settled form: §8.06 C1, C3.
- **R3:**
  - Map L326: same change.
  - 08.154:44 rests on the .2 readings; stays true.
  - Block 11 preface: a different change (INT-02).
- **Origin:** draft text (Rec).
- **Change-log row:** yes.

### §8.153

#### C-07 = F-05, §8.153 part (normal; integration M; F-05's administration point R)
- **Location:** §8.153.2 "Across the five" (L43), last clause.
- **Current text:** "S0580's one document is the baseline the book read as S0189."
- **Proposed text:** "S0580's one document is an EKS architecture baseline (S0189)."
- **Evidence (checked):** L16 "No book home is used in this subsection." "The book read as" is a book reading. C3 L65 carries the mapping (§8.28).
- **Kept:** "(a line-by-line comparison shows no difference)". The integration rejected F-05's administration point: it is evidence.
- **R3:** none.
- **Origin:** draft text.
- **Change-log row:** yes.

#### F-03, S0578 and S0581 part (normal; integration M: the evidence exists but is not cited; REPORT-C2 §2 F-03)
- **Location:** §8.153.2 "Across the five" (L43), first sentence.
- **Current text:** "S0578's reply and S0581 are the adviser line of S0565–S0576, one voice; S0578's reply restates S0575–S0576."
- **Proposed text:** "S0578's reply and S0581 are the adviser line of S0565–S0576, one voice: S0578's reply restates S0575–S0576, and S0581 revises "my previous position" (S0581 L1–9)."
- **Evidence (checked):** S0581 L1–9: "I would **change my previous position slightly**. My earlier conclusion — "keep the semantic/epistemic model and use mathematics only as external regimes" …".
- **R3:** map L327 ("the same adviser line") stays true with the evidence now in the section. 08.154:44: stays true.
- **Origin:** draft text.
- **Change-log row:** yes.

#### C-12 (normal; integration C; REPORT-C §2 C-12)
- **Location:** §8.153 C1 header (L47).
- **Current text:** "anti-corruption between regimes in direction, none identified in the book;"
- **Proposed text:** "anti-corruption between regimes with no counterpart, none identified in the book;"
- **Evidence (checked):** body L54 closes "*No counterpart.*" and cites §8.138 C3.
- **R3:** 08.154:48–57: not affected.
- **Origin:** settlement text (W-03).
- **Change-log row:** yes.

#### C-13 (normal; integration C; REPORT-C §2 C-13)
- **Location:** §8.153 C1 "Restated material" (L56).
- **Current text:** "History not rewritten when an assessment changes (L1170–1180): withdrawal without rewriting inputs (§8.148 C2)."
- **Proposed text:** "History not rewritten when an assessment changes (L1170–1180): withdrawal without rewriting inputs, agreed for entries and D's fields, content kept until a recorded removal, the class open (§8.148 C2; T9-13)."
- **Evidence (checked):** §8.148 C2 header as quoted.
- **R3:** 08.154:48: not affected.
- **Origin:** settlement text (W-10).
- **Change-log row:** yes.

#### F-16 (normal; integration M, the "for every X" point R; REPORT-C2 §2 F-16)
- **Location:** §8.153 C1 "The removal test" (L51).
- **Current text:** "History's test ("Can we reconstruct evolving epistemic states?", L278–284) does not name History and is not circular *(extended at review, W-01)*."
- **Proposed text:** "History's test ("Can we reconstruct evolving epistemic states?", L278–284) does not name History, so it is not circular in the naming sense; "evolving epistemic states" presupposes a recorded history, so its non-circularity is not shown *(extended at review, W-01; qualified at the consolidation S0571–S0596)*."
- **Evidence (checked):** S0581 L278–284: "Remove it. Can we reconstruct evolving epistemic states? Much of the system collapses. Therefore: likely core."
- **R3:** index L168, map L327, .6 L88, block 11: they state circularity for Knowledge Attribution and Participant only; they stay true.
- **Origin:** settlement text (W-01).
- **Change-log row:** yes.

#### C-14 = F-17, §8.153 part (normal; integration M)
- **Location:** §8.153 C1 role parenthesis (L47).
- **Current text:** "… the convergence notions and lens roles, supporting/viewpoint; other mappings, supporting/viewpoint)."
- **Proposed text:** "… the convergence notions and lens roles, supporting/viewpoint; factivity as an invariant D cannot own [Ded], supporting/example (an instance of §8.105 C2); the removal-test result [Ded], supporting (no sub-type fits); other mappings, supporting/viewpoint)."
- **Evidence:** integration §2 C-14 (factivity an instance of §8.105 C2). L50 already says "This is the point the book made against factive knowledge (§8.105 C2)" (checked).
- **R3:** none.
- **Origin:** settlement text (W-05).
- **Change-log row:** yes.

#### C-15 = F-15 (DOWNGRADED: normal, from C's high; integration M; REPORT-C §2 C-15; REPORT-C2 §2 F-15)
- **Location:** §8.153 C1, a new bullet after "Bounded contexts" (after L55).
- **Current text:** none. The classes are reported in .2 (L36, "core, context-sensitive and regime concepts (L197–238)") and not mapped.
- **Proposed text (new bullet):** "- *S0581's three classes* (L197–238). Core: Participant, Context, Content Reference, Observation/Input, Knowledge Attribution, History, Transition, Provenance; "possibly domain concepts, but context-sensitive": Assertion, Commitment, Evidence, Question, Argument, Authority, Institutional Status; regime constructs. Against D: Authority as grants (A1; §8.31 C6); Evidence as entries (§9.18), with the class computed in D (U2); Commitment split into acts and evidence (§8.147 C2); Institutional Status in form with acts under grants (§8.145 C1); Knowledge Attribution with no kind (F13a). Placing Authority and Evidence outside the core diverges from D, which records grants and evidence entries and computes the class and, conditionally on CE's placement, standing (§8.143 C1). *A divergence for Authority and Evidence; input to F13 and D-05* *(added at the consolidation S0571–S0596, C-15)*."
- **Header (L47), same change:** after "the kernel criterion in part with §8.28 C1, the kernel as a bounded context with no counterpart;" insert "S0581's context-sensitive class, holding Authority and Evidence, a divergence;".
- **Evidence and reasoning:**
  - S0581 L197–238 (checked; the lists quoted above).
  - Severity normal: the divergence type is already settled (§8.143 C1; §8.153 C1 "results as assessments") and no result changes (integration §2).
  - §8.31 C6 exists ("The estate's kernel candidates against the book's kernel", checked). That it carries the grants mapping is acc. (the integration).
- **R3:**
  - Map L327: an optional clause, not proposed. The map line restates no class mapping, so it stays true.
  - Index L168; 08.154:48, :52, :56, :57: not affected.
- **Origin:** draft text (omission).
- **Change-log row:** yes.

#### C-22 (normal; integration C; REPORT-C §2 C-22)
- **Location:** §8.153 C2 (L61); C3 "The first step" (L65).
- **Current text:**
  - L61: "… It adds nothing to §8.152 C2 and gives no second line of support. *Counted once.*"
  - L65: "S0580 is therefore a second reading of one source, not a second line."
- **Proposed text:**
  - L61: "… It adds nothing to §8.152 C2 and gives no second line of support: corroboration is counted in independent information, the copy case valid (§8.06 C4). *Counted once.*"
  - L65: "S0580 is therefore a second reading of one source, not a second line (§8.06 C4)."
- **Evidence (checked):** §8.06 C4 header "(product rule and copy case valid; …)".
- **R3:** none.
- **Origin:** draft text.
- **Change-log row:** yes.

#### F-14 (normal; integration C; REPORT-C2 §2 F-14)
- **Location:** §8.153.2 S0580 "Meta-finding" (L32); C3 "The first step" (L65); C3 "What persists" (L69).
- **Current text:**
  - L32 ends "… "never a competing authority" (L148–151)."
  - L65 (no exclusion sentence).
  - L69: "… meets items across versions, open (§8.121 C3; T9-14), and history as the record (§8.131 C1). *Homes; not an answer to the estate.*"
- **Proposed text:**
  - L32, append: "; the baseline itself "excludes" "future KnowledgeOS kernel concepts" from current EKS and holds historical EKS and the target architecture "not interchangeable" (DOC-1 §61, §44; L154–157)". The reconstruction must carry the source fact the claim cites (E-2).
  - L65, after the S0189 quotations: "S0580 also records that the baseline excludes future KnowledgeOS kernel concepts from current EKS (DOC-1 §61, §44; S0580 L154–157), which bears on reading the estate's knowledge back into that baseline."
  - L69, before the verdict: ""Durable" has two senses at §8.28 C8 (persisted; version-controlled); S0580's "durable understanding" (S0189 L379) and S0582's "durable is not yet a temporal model" (L107) use a third, understanding that lasts."
- **Evidence:**
  - S0580 L154–157 (checked): "DOC-1 §61 also **excludes** "future KnowledgeOS kernel concepts" … §44 … "not interchangeable"".
  - §8.28 C8 (checked): "Two senses of "durable"".
- **R3:** 08.155:42, :45 and map L327 do not restate the first step's content or "what persists"; no change.
- **Origin:** draft text.
- **Change-log row:** yes.

### Restatements: index, map, block 11, 08.99

#### F-08 (+ D2-18, its block 11 part) (normal; integration C; REPORT-C2 §2 F-08; REPORT-D2 §2 D2-18)
- **Location:** title L1, index L166, map L325, block 11 §8.151 bullet 3 (08.SUMMARY L306).
- **Current text:** "measurement equivalence kept from identity for items, a divergence for entries" (the same words in all four).
- **Proposed text:** "measurement equivalence kept from identity in direction for items, a divergence for entries".
- **Evidence (checked):** §8.151 C2 header L63 "agreed in direction for items"; L67 "*In direction for items; a divergence for entries*".
- **R3:** these four lines are the whole restatement set (the integration; my grep of the named files). C-04 edits the same lines (one edit).
- **Origin:** settlement text (W-04).
- **Change-log row:** yes.

#### F-09a (normal; integration M; REPORT-C2 §2 F-09; REPORT-C §5)
- **Location:** map L326.
- **Current text:** "and, for access, with read visibility (§1.7; §1.17.5), conditional on OQ-25;"
- **Proposed text:** "and, for access, in form with read visibility (§1.7; §1.17.5), conditional on OQ-25;"
- **Evidence (checked):**
  - §8.152 C1 header L43: "for access in form with read visibility (Q6, §1.7), conditional on a read rule (OQ-25)".
  - Title L1 keeps it ("for access, in form with read visibility").
  - Index L167 keeps it ("access in form with read visibility").
- **R3:** none further.
- **Origin:** settlement text.
- **Change-log row:** yes (THEORY-MAP).

#### Block 11, §8.151–§8.153 (INT-02; D-14 (a), (b), (c) for these sections; with C-02, C-04, F-08, C-11 above) (normal; integration §2 INT-02, D-14)
- **Location:** 08.SUMMARY L299 (preface) and L303–313 (§8.151–§8.153 bullets).
- **Current text, preface:** "Lineage: one adviser line runs through S0572–S0576, S0578 (its reply) and S0581, continuing S0565–S0569 (one voice);"
- **Proposed text, preface:** "Lineage: one adviser line runs through S0572–S0573, S0575–S0576, S0578 (its reply) and S0581, continuing S0565–S0569. It is one voice where the record shows it (S0578's reply restating S0575–S0576; S0581 revising its "previous position") and elsewhere not shown independent, a presumption of shared lineage. S0574, a review in another format answering v0.2's notation, counts with S0572–S0573, where they agree, as one line;" (the rest unchanged).
- **Current text, bullets:**
  - §8.151 bullet 1: "VALID-0 and UNKNOWN both "not attested"".
  - §8.151 bullet 2: no role mark.
  - §8.151 bullet 3: "Scale types and meaningfulness in direction; the meaningfulness invariant met by D's admissible order comparisons [Ded]; measurement equivalence kept from identity for items, a divergence for entries; …" with no role mark.
  - §8.152 bullet 1: no role mark.
  - §8.153 bullet 1: ""no silent redefinition" the homonym discipline, input to F36 through OQ-1 (C1)" with no role mark.
- **Proposed text, bullets:**
  - §8.151 bullet 1: as C-02 ("VALID-0 and UNKNOWN without named alternatives both "not attested"").
  - §8.151 bullet 2: append the role mark "(C1, C3, supporting/viewpoint)".
  - §8.151 bullet 3: "Scale types and meaningfulness in direction for measures outside D; the meaningfulness invariant met by D's admissible comparisons [Ded]; measurement equivalence kept from identity in direction for items, a divergence for entries; …" with the role mark "(C2, C3; application, to the adviser's design candidates; the [Ded] results, supporting)".
  - §8.152 bullet 1: role mark "(C1; record, application, supporting)".
  - §8.153 bullet 1: ""no silent redefinition" the homonym discipline for meaning, input to F36 through OQ-1" with the role mark "(C1; application, to the adviser's design candidates; supporting)".
- **Evidence (checked):**
  - §8.151.2 L43 and L49 (S0574 answers v0.2's notation, not S0572's corrections, in another format).
  - The §8.06 C1 sense note; C-11 and F-03 above.
  - §8.151 C2 header "agreed in direction for measures outside D" (L63).
  - §8.153 C1 L52 "concerns the meaning of core terms … *Agreed with the homonym discipline*".
  - W8 requires roles on every summary statement (REPORT-D §2 D-14, acc.; block 10 carries them).
  - The role marks are taken from the section headers' role parentheses (L53, L63, L75; §8.152 L43; §8.153 L47). They add no new role.
- **R3:** block 11 restates only these sections; the map and index are handled in the items above.
- **Origin:** settlement-time summary text (written before the freeze).
- **Change-log row:** none; the summary has no NN.99. THEORY-MAP and 08.99 rows note it.

#### C-17 (normal; integration C; REPORT-C §2 C-17)
- **Location:** 08.99 L249 (the §8.151 settled row).
- **Current text:** "… omissions and defects added (W-18); reached items (W-19) | review C157 | settled |"
- **Proposed text (an annotation, ES-004.3; the row is not rewritten):** append inside the row's description "*(annotation, consolidation S0571–S0596, C-17: the row omits W-09 (transitions), W-15 (non-redundant test, lineage), W-16 (S0574's kernel list), W-17 (homes in .5) and W-21 (truth re-homed), all applied in §8.151)*".
- **Evidence (checked):** markers W-09 at L53 and L58, W-15 at L49 and L59, W-16 at L79, W-17 at L97, W-21 at L55.
- **R3:** none.
- **Origin:** settlement record.
- **Change-log row:** this annotation is the change.

## 2. Rejected, downgraded, no change

| ID | Disposition | Reason (with source) |
|---|---|---|
| C-01 severity | DOWNGRADED high → normal | No result rests on the test; the correction is applied (§1). Integration §2. |
| C-15 = F-15 severity | DOWNGRADED high (C) → normal | The divergence type is already settled (§8.143 C1; §8.153 C1, results as assessments); no result changes. Integration §2. |
| C-16 = F-01 severity | DOWNGRADED high (C2) → normal | The header's "in part" stays true. Integration §2. |
| C-20 | REJECTED (no change) | "VALID-0" is glossed in .1 item 1 and C1 L54. "Sort" was corrected at W-07 and is used in §8.153 C1 in its many-sorted sense. Meaning is not affected. Integration §2. |
| C-21 | REJECTED (no change) | Status lines with review counts are house style (§8.150 L5 the same). The missing closing "\|" on index rows 167–168 is cosmetic. Integration §2. The gate count (a different matter) is D-13, part 3. |
| F-04 | REJECTED (no change) | Map L325's "one voice where they agree" uses the lineage sense, which §8.151.2 supports: all three "count, where they agree, as one line". C-19 governs the style homonym instead. Integration §2. |
| F-05, the administration point | REJECTED | §8.153.2's "a line-by-line comparison shows no difference" is evidence for counting once, not administration (C's reading). Integration §2. |
| F-09b ("in part" in header, index, map) | REJECTED | "Mapped item by item" claims no agreement, so no qualifier is dropped. Integration §2. |
| F-11 (a) §8.151 C3 header lacks the Markov item | REJECTED | A header that omits an item overstates nothing; information, not a drop. Integration §2. |
| F-11 (b) §8.152 C2 header lacks UNKNOWN and the zero-lens residue | REJECTED | As (a). F-10 corrects the UNKNOWN bullet's own content. |
| F-11 (c) §8.153 C3 header lacks KCON-004, Arrivals and C-15, "What persists" | REJECTED | As (a). |
| F-11 (d) §8.151 C2 (b) beyond "holds for bare labels only" | REJECTED | The header is consistent with a defensible absolute label under the connectives. INT-01 corrects the reason, not the header. |
| F-16, "for every X" | REJECTED | In context, "for every X" already ranges over the X the requirement set names; the circularity argument holds as written. Integration §2. |
| F-17, retag to "application" | REJECTED | The results concern D or a source's statements, not a design candidate. Applied instead: C-14's "supporting" (factivity supporting/example). Integration §2. |
| C2 Part A, "V" flags confirmed by C2 (§8.151 C3 L81, §8.152 C1 L49, §8.152 C2 L65, §8.153 C1 L51) | NO CHANGE | Header omissions, not drops (integration §3, §8). §8.152 C1 L49's V flag was C2's ground for F-09b, rejected above. |
| C2 Part A, "§8.151 C1 H 'only' confirmed, low" | NO CHANGE | The verdict makes no U claim; nothing overstated (C2's own note). C-02 rewrites the bullet anyway. |
| C2 Part A, "§8.151 C2 R at map 325, confirmed in substance" | Merged into F-08 | The flag's own key ("for measures outside") is not restated in the map; the real drop is F-08's. |
| C §5, map L326 "in form" ambiguity | Merged into F-09a (applied) | C noted it without counting it. |
| C2 coverage "minor" items (S0572 "relate"; S0573 pseudometric slip; S0575 memory tension; S0577 dating; S0580 six registers and KCON items; S0582 promotion ladder and "M0" homonym) | NO CHANGE | Neither reviewer nor the integration confirmed them as findings. They are recorded in REPORT-C §3 and REPORT-C2 §3 as "minor", "none" or "justifiably excluded". Not widened here. |
| F-02's proposed sentence "All three descend from v0.2 and count, where they agree, as one line" | NO CHANGE needed | The sentence already stands at L49. |

## 3. Open questions (not dispositions; for the Principal)

1. **Role criteria (C-14, integration §2).** The W8 criteria (ROLE-CLASSIFICATION-PROPOSAL §2 row 3) have no sub-type for a [Ded] result about D or about a source's own table (the invariant in D, the table corrections, change of measure, the participants countermodel, the removal-test result). §1 tags them "supporting (no sub-type fits)". Whether the criteria need a slot is a method question for Rulebook v1.5. It is not answered here.
2. **Per-source form risk (C2 §4, integration §10, accepted as a risk, not a defect).** The per-source .2 form leaves contradictions between sources to "Across", where only lineage is treated. Example: S0574's "knowledge is a conditional expectation" (L66) against S0572 L3 and S0573 L1337, "knowledge is not a measure". No correction is proposed. It is input to the v1.5 discussion of the section form.
3. **S0526's home.** C-01 adopts "S0526's (§8.143 C1)" from C and the integration. I did not re-read §8.143 C1 for the non-redundant test itself (§8.143 names S0526 in its window line and dependency notes). If stage 2 finds the test homed elsewhere in §8.143, the pointer is "(§8.143)" with no claim number.
4. **F-14's .2 addition.** Neither reviewer asked for the sentence added to §8.153.2 L32. I propose it so that C3's new citation has its reconstruction (E-2). The Principal may drop it; C3's sentence then cites S0580 L154–157 directly.

## 4. Evidence limitations

- **Source reading.** Sources were checked at the cited lines only (S0572 L44–48, L403–438, L998–1008; S0573 L46–62, L248–258, L1150–1165; S0574 L140–143, L334–343, L376–380; S0575 L365–371; S0576 L1–8, L804–816; S0581 L1–9, L195–238, L274–284; S0580 L148–157). The rest of each source was not re-read. S0577, S0579 and S0582 were not opened here; S0577's L279–284 for F-10 is acc.
- **Homes.** Read at the claim header or the cited line: §8.139 C2, §8.144 C1–C3, §8.148 C1–C3, §8.06 C1–C4, §8.28 C1–C8, §8.31 C6 (header only), §9.10 L36–37, §9.13 L40, L45, §9.18 L69–70, L144, §9.20 L63–65. Not re-read: §8.143 C1 (see open question 3), §8.145 C1, §8.147 C2, §8.105 C2, §10.3 (cited as the reviewers and the section cite them).
- **The 99 seconds and the shared synthesis (C-11).** Derived from filenames and S0576 L1–8, with the C158 inventory L185 for the shared section order and examples. The inventory's comparison was not re-run.
- **Severity downgrades.** The integration's. I agree with all three and record no dissent.
- **Disagreement with the integration:** none on dispositions. Two additions beyond its text, both marked: the header and title edits for C-09 (found by my R3 check) and the .2 sentence for F-14 (open question 4). One clarification: C-14's tag for the removal-test result ("supporting, no sub-type") is mine. The integration named only factivity and the table corrections.
- **D-14 split.** I handle only parts (a), (b) and the §8.151–§8.153 share of (c). Part 3 must not duplicate these block 11 edits.
- **Line numbers.** They are the working book's at `dbeec0190`, equal to the frozen copy's. Earlier edits in the same file shift later lines at stage 2.
