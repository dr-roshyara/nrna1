# Consolidation S0597–S0621: settlement proposal, part 2: §8.156–§8.159 (for the Principal's review; nothing applied)

*2026-12-02. The Professor, drafting part 2 of the settlement proposal on the Principal's instruction of 2026-12-02: apply the stage-2 guard; use the Governance Engineer's reconciliation for the open accounting points; report on two dimensions.*

*Inputs, all in `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/` and committed in `ef39c5e7d`:*
- *REPORT-C (sha256 `372f7c74…f3ab`) and REPORT-C2 (`59bff45a…5041`);*
- *REPORT-G, for its rows on these sections, coordinated in §0 (`455130be…7d8b`);*
- *INTEGRATION-REPORT (`41ed413d…a1ac`).*

*Released by the Governance Engineer (`74923c3b9`): `PLANTED-GAP-RESULT.md` (with its stage-2 guard) and `00-access/consolidations/S0597-S0621/GE-RECONCILIATION.md`.*

*Line numbers are the working book's. A comparison of the copy's manuscript, THEORY-MAP and CONCEPT-REGISTER with the working book finds four files that differ, each by one line: §2.4 L53, §8.158 L45, §8.159 L28 and §8.160 L21, the plant sites. Every other line number is the copy's too. "Current text" is quoted from the working book; long lines are quoted only in the part a correction touches, marked "…".*

*Marks:*
- *"checked" = I read the working-book line and, where cited, the source line myself in this pass;*
- *"acc." = accepted on the reviewer's quoted evidence, as the integration confirmed it, without re-reading.*

*Sources checked in this pass, all located through CORPUS-ALLOWED.tsv:*
- *S0202 L506, L510–512, L581–589, L611–628;*
- *S0361 L70–74;*
- *S0598 L38–48;*
- *S0599 L19–21, L45;*
- *S0600 L11, L18, L35–40;*
- *S0601 L11, L25;*
- *S0602 L26–33, L46–50, L150–154;*
- *S0604 L15, L47, L73;*
- *S0605 L39;*
- *S0606 L1, L3, L9, L13, L30;*
- *S0607 L22–24, L83;*
- *S0608 L44–50, L93–94;*
- *S0609 L50–54;*
- *S0610 L31–43;*
- *S0611 L76–87;*
- *S0613 L21, L23, L64–70.*

*Book homes checked:*
- *§8.06 L26–27;*
- *§8.31 C4 L85–93;*
- *§8.32 C5 L91;*
- *§8.91 C6 L86–92;*
- *§8.112.3 L79;*
- *§8.154 L36, L40, L52;*
- *§8.160 L41;*
- *§1.16 L41;*
- *register rows CON-0016, CON-0017, CON-0148, CON-0260.*

*Changes to the change log. A dated 08.99 row is annotated, never rewritten (ES-004.3). Each changed section file gets one dated settlement row in 08.99 at stage 2, which also names that section's TODO changes. Index, map and summary lines carry no log row of their own.*

**Project-rule influence (D-T1):** none. No disposition rests on the project's CLAUDE.md files, the methodology freeze or the EP/EKS rules.

## 0. Coordination and the stage-2 guard

**Stage-2 guard (`PLANTED-GAP-RESULT.md`), applied:**
- **§8.158 L45 (plant P2).** The working book has no likelihood gloss: L45 reads "…If a gap is no more probable when X is needed, LR ≤ 1: the derivable bound is…". So the **definition part of F7 = C2-17, and G's row 08.158:45, are NO-CHANGE**. The **derivation part** (C2-17; F7 (a): "the bound LR ≤ 1" restates its own antecedent) is a real finding and stands (§1 below).
- **§8.159 L28 (plant P3).** The working book reads "…restates S0581's relational core under structure-adding regimes, agreed in direction for a discrete record and relational answers [Int] (§8.153 C1)…". **Nothing is applied.** C and C2 judged the copy's line "inside" from the bullet's closing verdict. On the working book the body sentence carries the qualifier as well. No other finding touches L28.
- No other plant site lies in §8.156–§8.159.

**Coordination with the other parts:**
- **F3 = C2-14 = D-12 = D2-17** (the stale pointer in §8.158 L3, L52, L100) is edited **here**. Part 3 does not edit §8.158 for D-12 or D2-17.
- **F16 = C2-22 = D-10(a) = D2-20** (administration in status lines): §8.156–§8.159 are here; §8.160 L5 is Part 3's. One house style for both (§1, F16).
- **D2-14's restatement at §8.159 L43** (check 15) is **Part 3's edit**, made with D2-14's other restatements. This part does not edit L43.
- **G's rows on these sections:**
  - 08.157:68, 08.158:1, 08.158:42, 08.158:61, 08.159:36 and THEORY-MAP 330 (the "one voice" wording) are Part 1's, as G is.
  - Where a G row touches a line edited here, the combined text is given here, and Part 1 cites it: **map 330** (F1, F2 and G's wording; see F1) and **08.158:1** (G's title alignment with F7 and F6; see §1, the §8.158 title).
- **Block 12 of 08.SUMMARY**, the lines for §8.156–§8.159 (L329–342), is proposed here. Its preface (L325) is Part 3's or the main proposal's.

## 1. Confirmed corrections

Each block is anchored by its finding ID. Where several IDs edit the same text, they form one block.

### §8.156

#### F1 = C2-01 (high; integration C; REPORT-C F1, REPORT-C2 C2-01) — checked (S0202 L506, L510–512, L581–589, L611–628)
- **Location:** §8.156 title L1; .1 item 3 L11; C2 L38, L39, L41; index L171; THEORY-MAP L330; block 12 L331. Change-log L260 is annotated only.
- **Evidence:**
  - S0202 L611 is the heading "27. Evidence Matrix".
  - L624 is the row "Deterministic assurance · Validation literature · High · High · High · Integrity". The columns are Principle, Research Evidence, Strength, Academic Consensus, Industry Evidence and Architectural Implication. The row is rated High in the **three rating columns**, not "every column".
  - The matrix also rates rows S0202 does not take into its core (DDD "Context dependent", event sourcing "Not universally required", AI/RAG "Retrieval, not authority").
  - S0202's core is §25 "Smallest Trustworthy Core" (L510). Its candidates run from "Candidate 1: Persistent Identity" (L512) to "Candidate 8: Integrity Constraints" (L581), per C2's list (acc. for candidates 2–7).
  - "Deterministic assurance" is not a core candidate. The book's verdict against S0601's conditional reading still holds on L37 and L443–452.
- **Current → proposed:**
  - **L1:** "…S0601's conditional reading of S0202's structure not holding against S0202, which rates deterministic assurance in its core;" → "…S0601's conditional reading of S0202's structure not holding against S0202 (L37, L443–452);"
  - **L11:** "…(S0202 L37, L443–452, L499–505, L620–626), the external review does not set one against the other, and it rates "deterministic assurance" inside its trustworthy core (L624); the adjacency is the first session's." → "…(S0202 L37, L443–452, L499–506, L620–626), the external review does not set one against the other, and its evidence matrix rates "deterministic assurance" High (L624; §27, not its core, §25); the adjacency is the first session's."
  - **L38:** "…S0202 rates "Deterministic assurance" High in every column of its core table (L624), relayed, its literature not opened *(W-03)*." → "…S0202's evidence matrix (§27, L611–628) rates "Deterministic assurance" High for strength, consensus and industry evidence, with the implication "Integrity" (L624); it is not among the eight candidates of S0202's smallest trustworthy core (§25, L510–589), the nearest being candidate 8, "Integrity Constraints", in direction only [Int]; relayed, its literature not opened *(W-03; consolidation S0597–S0621, F1 = C2-01)*."
  - **L39:** "…"Deterministic assurance" in the smallest-trustworthy-core table, with the role "Integrity" (L624), and … "No universal winner exists." (L501–505)…" → "…"Deterministic assurance" in the evidence matrix (§27), with the implication "Integrity" (L624), and … "No universal winner exists." (L501–506)…"
  - **L41:** "S0202 also places "Deterministic assurance" inside its core (L624), against any reading that sets determinism against the core *(W-03)*." → "S0202's evidence matrix also rates "Deterministic assurance" High (L624), against any reading that sets determinism against the core; it does not place it in the core (§25) *(W-03; consolidation S0597–S0621, F1)*."
  - **Index L171:** "…S0601's conditional reading of S0202 not holding (S0202 L37, L624)…" → "…S0601's conditional reading of S0202 not holding (S0202 L37, L443–452; its evidence matrix rating deterministic assurance High, L624, not a core candidate)…"
  - **Map L330**, combined with F2 and with G's row (Part 1):
    - "assurance, S0202 L624" → "assurance, S0202's evidence matrix L624";
    - "a consistency choice, L501–505" → "a consistency choice, L501–506";
    - G's "(not shown independent of each other; one voice)" → "(one reviewer's readings, citing one another, one voice, §8.156.2 Across; §8.155 C2)".
  - **Block 12 L331:** "S0601's conditional reading of S0202 not holding" stays true. No change.
- **Verdict effect:** none. "*Agreed; the conditional reading not holding*" stands.
- **R3:**
  - §8.157 L38 and L71 cite C2 for mood, not L624: stay true.
  - Change-log 260 "L624": annotated, not rewritten.
  - Index L172 and change-log 261/264: stay true.
  - The two §8.160 lines citing §8.156 C2 (not on L624, per C2): stay true (acc.).
- **X-2:** settlement-edited text (C162 W-03). Its X-2 row W-03 was marked "consistent" (integration §15). It is one of the seven misses.

#### F2 = C2-07 (normal; integration C) — checked (S0202 L506)
- **Location:** §8.156 L3 ("L499–505"), L11, L39, References L80 ("L499–505"); map L330.
- **Proposed:** "L499–505" → "L499–506" at L3, L11 and L80; at L39 "(L501–505)" → "(L501–506)". Map: in F1's combined text.
- **R3:** change-log 260 annotated. Check 15 (§8.156 references) is closed by this edit.

#### C2-04 (normal; integration C) — acc. (S0602 L260, L278–279; S0597 L21)
- **Location:** §8.156 C2 "Mood" [Ded] (the bullet reading A and B as not contradictory); header; index L171; map L330; §8.157 L38, L71.
- **Proposed:** in the Mood bullet, after "So A and B are not contradictory, as S0598 holds", insert "given two premises: that A is a proposal, not an assertion that the kernel has the property (S0597 L21 calls A "a project definition"; S0602 L260 classes it DEFINITION) [Int], and that the kernel lies outside B's population, which S0602 L278–279 (S0187: the kernel "should probably grow out of the existing EKS governance/evidence mechanisms") leaves open [Int]; the [Ded] holds given those premises *(consolidation S0597–S0621, C2-04)*".
- **Restatements:** in the header, index L171 and map L330, "not contradictory [Ded]" → "not contradictory [Ded, given A a proposal and the kernel outside B's population, Int]". §8.157 L38 and L71: see C2-12.
- **X-3:** limitation omitted.

#### C2-05 (normal; integration C) — checked (§8.06 L26–27)
- **Location:** §8.156 C1 "Framing inheritance" L31.
- **Current:** "…a recorded shared factor **refutes** independence (§8.06 C3, under R ⊆ F)…"
- **Proposed:** "…a recorded shared factor **refutes** independence in §8.06's factor sense (iii), factor-independence (§8.06.2; §8.06 C3, under R ⊆ F); the bridge to evidential dependence or overlapping blind sets is a hypothesis (§8.06.2) *(consolidation S0597–S0621, C2-05)*…"
- **R3:**
  - Index L171 "a foregrounding brief refuting independence…": combined with C2-13 below.
  - Map L330 "would refute independence": add "(factor sense)".

#### C2-13 (normal; integration C) — checked (index L171; §8.156 header)
- **Location:** index L171.
- **Proposed:** "a foregrounding brief refuting independence and an empty record not establishing it [Int]" → "a foregrounding brief, if it foregrounded time, would refute independence (factor sense, §8.06.2 (iii)), and an empty record would not establish it [Int]; the brief not read".
- **R3:** map L330 already says "would". No other line.

#### C2-06 (normal; integration C) — checked (§8.31 C4 L85–93)
- **Location:** §8.156 C1, the bullet giving S0599's remedy.
- **Proposed:** add at the end of C1's remedy bullet: "In direction with §8.31 C4: independence of support needs a stated difference in lineage, and the corpus asserts independence for one pair and denies it for another, neither examined; S0599's asymmetry (the test applied where descent is declared, omitted where it is plausible) is that home's case *(consolidation S0597–S0621, C2-06)*."
- **R3:** none. Index L171 says "S0599's remedy in direction" and stays true.

#### F12 (normal; integration C) — checked (S0600 L11, L18; S0601 L11)
- **Location:** §8.156.2 (the S0600 and S0601 bullets); C1 (framing inheritance); C3 (the instances).
- **Proposed:**
  - **.2, S0600 bullet:** add "It answers a "Commissioned question" (L11), "has Session 1 conflated Kernel membership, boundary, mechanism, and semantics?", with "Yes — and systematically" (L18)."
  - **.2, S0601 bullet:** add "It answers a "Commissioned question" (L11), whether the contradiction is "genuinely at the same architectural altitude"."
  - **C3, the instances bullet, at the end:** "S0600's diagnosis answers a commissioned question that names the four types it finds; framing inheritance (C1) is not excluded for it [Int] *(consolidation S0597–S0621, F12)*."
- **R3:** T8-06 (TODO L16). Its evidence column cites S0600 L11. Add "(a commissioned question, §8.156 C3)". This is combined with F18 in one T8-06 edit.
- **X-3:** relationship missed.

#### C2-03 (normal; integration M) — checked (S0598 L38–48; S0601 L25)
- **Location:** §8.156.2 Across, L24.
- **Current:** "S0598 and S0601 agree that the A/B clash is not dissolved by scope or altitude, S0601 finds no relief from altitude and leaves S0598's modal objection standing (S0601 L25)."
- **Proposed (the integration's modification):** "S0601 finds no relief from altitude and leaves S0598's modal objection standing (S0601 L25); S0598 endorses Session 1's declining of the scope reconciliation (L38) and weakens the classification from a true contradiction to a tension by mood (L40–44); it says nothing on altitude."
- **Note:** this is a reconstruction edit. It stays free of book homes. **X-3:** relationship missed.

#### F19 (normal, minor; integration C) — checked (L24)
- **Location:** §8.156.2 Across, L24, the last sentence: "S0597's "two independent reasons" (L35) are the reviewer's own two arguments."
- **Proposed:** delete it from .2. Add to C1's lineage paragraph: "S0597's "two independent reasons" (L35) are the reviewer's own two arguments, not two lines of evidence [Int] *(moved from .2 at consolidation S0597–S0621, F19)*." The .2 sentence "All five are one reviewer's readings…" stays. It restates what the sources show by their own citations (S0597 L35; S0600 L54; S0601 L25), which is reconstruction.

#### F4 (normal; integration C) — checked (§8.156 L46)
- **Location:** §8.156 C3 L46.
- **Current:** "…and S2-F012 is a source not yet read in order (S0607)."
- **Proposed:** "…and S2-F012 (S0607) was read after this window, at §8.158 C2, where it supports the instance reading in part *(consolidation S0597–S0621, F4)*."

#### F18 (normal, minor; integration C) — checked (TODO L16; §8.156 L45)
- **Location:** TODO T8-06, column 5.
- **Current:** "…one standing per item, scope, time and axis…"
- **Proposed:** "…one standing per item, scope, time and axis (K5, CON-0143, provisional; that two answers disagree only on a common tuple is the book's reading [Int], §8.156 C3)…". Combined with F12's evidence-column addition in one edit.

#### F17 = C2-28 (a) (normal, minor; integration C; carry item 5) — checked (§8.158 C3 tag form)
- **Location:** role tags on the [Ded] items of §8.156 C1 and C2, and of §8.158 C2 (see §8.158).
- **Proposed:**
  - Where a [Ded] result is tagged "supporting/viewpoint", retag it "supporting (no sub-type fits)", the form §8.158 C3 already uses: §8.156 C1's copy-model [Ded] and C2's Mood [Ded].
  - Where the item is an instance of §8.06 C4's frame, tag it "example".
- **Limit:** this follows the role-sub-type gap that carry item 5 records. It fixes no criterion.

#### C2-29 (a) (normal; C2 only) — checked (S0600 L35–40)
- **Location:** §8.156.2, the S0600 bullet.
- **Proposed:** add "Its table types S1-F004's findings: F1 SEMANTICS, F2 MECHANISM, F3 PURPOSE / DOMAIN RESPONSIBILITY, F4 BOUNDARY + MECHANISM (L35–40)."
- **Note:** a reconstruction addition. C3's "The S1-F004 classification (L35–40) is new and is not used by the book" stays true.

#### C2-28 (b) — see §2 (OPEN).

#### F16 = C2-22 (normal; integration C) — checked (the status lines)
- **Location:** §8.156 L5; §8.157 L5; §8.158 L3 (part), L5; §8.159 L3 (part), L5.
- **Proposed house style** (the same for §8.160 L5 in Part 3):
  - The status line keeps "**settled** (review C16x, W-ranges; `review/C16x-…/SETTLEMENT.md`)".
  - Draft commit hashes and "committed before step 1" move to each window's WINDOW-NOTES. They are in the window records already, so this is a deletion from the section.
  - §8.158 L5's "*Anchors (W1-01, W2-01):* …offset by whole files (a concatenated read); all are restated here…" moves to `review/C164-S0603-S0612/WINDOW-NOTES.md`. It becomes an annotation, not a rewrite, if the file already records it.
- **Not moved:** the "Filename kept; the title was restated at review (…)" notes. These are R3 notes, which Rulebook v1.5 §4 keeps.

### §8.157

#### F8 (normal; integration C) — checked (S0602 L26–33, L46–50)
- **Location:** §8.157 title L1; .1 item 2 L10; C3 header and L49; index L172; map L331; block 12 L335.
- **Evidence:** "medium" is the front matter's `timestamp_confidence` of mtime-derived timestamps (`timestamp_source: filesystem-mtime`, L31–32), carried by 26 documents (L28). The ledger reports that "the corpus itself rates its own timestamps as medium confidence" (L49). The ledger does not rate filename stamps, and it does not rate them itself.
- **Current → proposed:**
  - **L1:** "…the register's dates, filename stamps of medium confidence, deciding neither…" → "…the register's dates, filename stamps, which the book does not use to order texts, deciding neither…"
  - **L10:** "…those dates are filename stamps the ledger itself rates "medium", so they decide…" → "…those dates are filename stamps, which the book does not use to order texts (the corpus's front matter rates its file times "medium", S0602 L48–50), so they decide…"
  - **L49:** "These are filename stamps; the ledger rates its own timestamps "medium" (L48–50), and the book does not order texts by filename times…" → "These are filename stamps; the "medium" rating is the corpus front matter's, for file-system times (L28–33, L48–50), not the ledger's and not for filename stamps; the book does not order texts by filename times…"
  - **C3 header:** "filename stamps of medium confidence" → "filename stamps".
  - **Index L172, map L331, block 12 L335:** "filename stamps of medium confidence" → "filename stamps".
- **X-2:** settlement-edited text (C163 W-02, W-08). Row W-08 was marked "consistent": a miss. **X-3:** mechanism misread.

#### F9 = C2-10 (normal; integration C) — checked (§8.91 C6 L86–92)
- **Location:** §8.157 C1 "Two senses of UNKNOWN" L35; title L1; index L172; map L331; block 12 L334.
- **Current (L35 close):** "…The claim sense has no counterpart in D: … *Agreed in form for applicability only, kept apart from an answer value; the claim sense with no counterpart in D.*"
- **Proposed:** "…The claim sense has a partial counterpart in D: within §9.10's scopes, "no claim" (outside both scopes) is kept apart from a claim without standing (in scope, F) and from "no longer known", by scope and Q2's entries (§8.91 C6); unknown and false are not kept apart, absent giving F by decision (§8.31 C2) *(consolidation S0597–S0621, F9 = C2-10)*. … *Agreed in form for applicability only, kept apart from an answer value; the claim sense in part (unknown ≠ absent by scope, §8.91 C6), unknown ≠ false a divergence (§8.31 C2).*"
- **Restatements:** in L1, index L172, map L331 and block 12 L334, "the claim sense with no counterpart in D" → "the claim sense met in part (§8.91 C6), unknown ≠ false a divergence".
- **R3:** 08.158:33, 08.159:27 and map 446 cite C1 for other content. They stay true (per C).
- **X-2:** settlement-edited text (C163 W-03). Not counted among the seven by the integration (a missed home, not a defect of the edit's restatement).

#### F10 = C2-09 (normal; integration C) — checked (L32)
- **Location:** §8.157 C1 "The documents" L32; .1 item 1.
- **Current:** "The ledger adds no evidence about the domain: a synthesis…"
- **Proposed:** "The ledger adds no new line of evidence about the domain, as far as its documents are identified; DOC-13 and DOC-14's content reaches the book only as the ledger's relay (S0602 L106–109, L172–178), unchecked: a synthesis…"
- **Restatements:** index L172 and map L331 already carry "as far as its documents are identified": stay true. **X-3:** home misapplied or source narrowed (per integration).

#### C2-08 (normal; integration C for the map text; S0599 L45 NV there, checked here)
- **Location:** map L331, ".1 item 2" L10.
- **Evidence (checked):**
  - S0599 L45: "KCON-013/017/018 were not read — outside this review's read scope".
  - S0599 L19–21 objects to S1-F002's table, not to the ledger's counts.
- **Proposed:**
  - **Map L331:** "(Session 1's voice; Session 2 reads it)" → "(Session 1's voice; Session 2 did not read it, S0599 L45)".
  - **L10:** "…as the second session later objected." → "…as the second session later objected for S1-F002's table (S0599 L19–21), without reading the ledger's entries (L45)."

#### C2-11 (normal, minor; integration C) — checked (L69)
- **Location:** §8.157.6 L69.
- **Proposed:** "That a "medium" timestamp confidence corroborates the chronology inversions (L48–50) (C2)." → "That a "medium" timestamp confidence corroborates any particular chronology inversion (L48–50) (C2)."

#### C2-12 (+ check 15 §8.157 L38) (normal, minor; integration C) — checked (L38, L71)
- **Location:** §8.157 L38 (C1 close), L71; index L172.
- **Proposed:**
  - **L38:**
    - "…by §8.156 C2 the A/B determinism pair is not a logical contradiction (§8.156.6) *(W-14)*" → "…by §8.156 C2 the A/B determinism pair is not a logical contradiction [Ded, given §8.156 C2's premises] (§8.156.6) *(W-14)*".
    - The closing verdict "*Homes; C-K3 not a contradiction; KCON-023 in direction; KCON-024 input.*" → "*Homes; C-K3 not a logical contradiction [Ded]; KCON-023 in direction [Int]; KCON-024 input.*"
  - **L71:** "That C-K3's determinism pair is a contradiction (L376–388)" → "That C-K3's determinism pair is a logical contradiction (L376–388)".
  - **Index L172:** "C-K3 not a contradiction (§8.156 C2)" → "C-K3 not a logical contradiction [Ded] (§8.156 C2)".
- **Check 15 (§8.157 L38's [Int]):**
  - The integration found that L38's KCON-023 verdict "agrees in direction with the relational core … for a discrete record and relational answers (§8.153 C1)" lacks §8.153 C1's "[Int]" (body and close).
  - **Proposed:** "…for a discrete record and relational answers [Int] (§8.153 C1)", as §8.158 L33 and §8.159 L28 carry it.
  - **X-2:** this is settlement-edited text (C163 W-09); row W-09 marked "consistent": a miss (integration §15).
- **Check 15 (§8.157 L39, lowercase "the book defines…"):** the integration reports a sentence-initial lowercase. **Proposed:** capitalise the first word of L39. A form fix, acc.

#### C2-29 (c) (normal; C2 only; not in the integration's table) — checked (S0602 L150–154)
- **Location:** §8.157.2, the F-2 bullet.
- **Proposed:** add "Its candidate decomposition of a KnowledgeProduct is `Decision · Method · Binding · Rule · EvidenceRecord · GovernanceCase` (L152–153)."
- **Note:** a reconstruction addition only. Whether it maps to a home is left to T0-03b's reading of member lists (input, not assessed). Single reviewer, checked by me.

### §8.158

#### C2-02 = F21 (high; integration C, merged at H; X-2 miss list: no, a settlement-introduced unhomed ruling) — checked (S0609 L50–54; S0361 L70–74; §8.112.3 L79; §1.16 L41; register CON-0016, CON-0017, CON-0148)
- **Location:** §8.158 C1 S0609 bullet L35; .4 L60; TODO T8-07 (L17); index L173; map L332; block 12 L337.
- **Evidence:**
  - S0609's row 6 quotes S0361 truncated: "…these are different concepts with different ow…" (S0609 L53).
  - S0361's body (L74): "Domain history, provenance, audit log, event sourcing, version control—these are different concepts with different owners. The Kernel should preserve domain history and provenance. The rest are mechanisms."
  - So S0361 does not keep history and provenance apart as to the kernel's scope. It puts both in the kernel, and puts the audit log (with event sourcing and version control) outside it, as mechanisms.
  - "No section keeps the three apart" judges the heading's three-way form, not the body.
  - **Partial homes, uncited:**
    - §8.112.3 L79 ("History beyond an audit trail … mapping: Q2, the history of one item's entries");
    - §1.16 L41 (an audit trail "reconstructable rather than merely stored");
    - CON-0017 (provenance, INVALID as stated) with CON-0016 (authority = provenance × standing);
    - §9.08 / CON-0148 (history as a primitive, INVALID as stated);
    - §8.28 C1 and §8.31 C5 (mechanism against domain meaning; per C2, acc.).
- **Current (L35, the History part):** "History ≠ Provenance ≠ Audit Log is recorded as S0361's own position in the source table of §9.15 (§9.15 L239), not as a distinction the book holds; the book has provenance (CON-0016) and no audit-log concept, so it is recorded as unhomed (§8.158.4)."
- **Proposed (L35):** "History ≠ Provenance ≠ Audit Log is S0609's heading for S0361's position, quoted truncated (S0609 L53); S0361's body (L74) puts domain history and provenance in the kernel and the audit log, event sourcing and version control outside it, as mechanisms. The book keeps an audit trail apart from history in part: history beyond an audit trail maps to Q2's entries (§8.112.3 L79); an audit trail reconstructable, not merely stored (§1.16 L41); provenance as a fact of origin INVALID as stated (CON-0017), the authority pair (CON-0016); history not a primitive, INVALID as stated (§9.08; CON-0148); mechanism kept apart from domain meaning (§8.28 C1; §8.31 C5). The mechanism half is homed in part; whether the book holds "history and provenance both kept by the kernel" is T8-07's restated question *(consolidation S0597–S0621, C2-02 = F21, with F5)*."
- **Closing verdict:** "*…History ≠ Provenance ≠ Audit Log unhomed.*" → "*…History ≠ Provenance ≠ Audit Log, S0361's body: homed in part (§8.112.3; §1.16; CON-0017), the kernel's keeping of both open (T8-07).*"
- **.4 L60** → "**Unhomed in part (§2 step 1b):** S0361's position (L74, read whole at consolidation S0597–S0621; S0609 L53 truncated): domain history and provenance kept by the kernel, the audit log a mechanism. Partial homes §8.112.3 L79, §1.16 L41, CON-0017, §9.08; the kernel-scope question recorded in the Ch. 8 TODO (T8-07)."
- **TODO T8-07, restated (state stays "open"):**
  - **title:** "**History and provenance kept by the kernel, the audit log a mechanism (S0361 L74); unhomed in part**";
  - **column 4:** "§8.158 C1; §9.15 L239; §8.112.3 L79; §1.16 L41; CON-0016; CON-0017; §9.08";
  - **column 5:** "S0609 (L50–54) presents S0361's Conflation 6 as a three-way distinction from a truncated quotation (L53). S0361's body (L74) puts domain history and provenance in the kernel, and audit log, event sourcing and version control outside it as mechanisms. The book keeps an audit trail apart from item history in part (§8.112.3 L79; §1.16 L41); provenance as a fact of origin is INVALID as stated (CON-0017), and history is not a primitive (§9.08, CON-0148 INVALID as stated). No section states whether D keeps history and provenance as kernel concerns in S0361's sense";
  - **column 6:** keep S0615 L117–124 (§8.160 C1) and S0620 L1347 (§8.161 C2), and add "S0361 L70–74".
- **Restatements:**
  - index L173: "History ≠ Provenance ≠ Audit Log S0361's own position, unhomed (T8-07)" → "S0361's history and provenance in the kernel, audit log a mechanism, unhomed in part (T8-07)";
  - map L332 and block 12 L337: the same change.
- **R3:** §8.160 C1 L31 and §8.161 C2 L48 re-reach T8-07 as evidence pointers. They stay true (integration §5).
- **X-2:** settlement-edited text (C164 W2-03). The integration counts this high as introduced at settlement; it is not among §15's seven. That count is the Governance Engineer's (`GE-RECONCILIATION.md` §2). **X-3:** home misapplied or source narrowed (an unhomed entry misjudged).

#### F5 (normal; integration C) — checked (register CON-0016, CON-0017)
- **Location:** §8.158 C1 L35; .4 L60; References L100; TODO T8-07 column 4.
- **Proposed:** "the book has provenance (CON-0016)" → "the book's provenance concept is CON-0017, INVALID as stated (the immutable fact of origin), a factor of the authority pair CON-0016 (PROVISIONAL as two independent questions)". This is carried into C2-02's proposed text above. In References L100, "CON-0016, CON-0214" → "CON-0016, CON-0017, CON-0214".
- **R3:** §10.03 L148 ("provenance is CON-0016") is out of scope. It goes to the carry list for Ch. 10's rotation (C's out-of-scope line).
- **X-2:** settlement-edited text (C164 W2-03, erratum row). Marked "consistent": a miss (integration §15).

#### F3 = C2-14 (= D-12 = D2-17) (normal; integration C) — checked (§8.160 L41)
- **Location:** §8.158 L3, C3 L52, References L100.
- **Current → proposed:**
  - **L3:** "…§8.151–§8.157 are cited as settled; §8.160 is cited as a draft in review." → "…§8.151–§8.157 are cited as settled; §8.160 is cited as settled (C166) *(pointer restated at consolidation S0597–S0621, F3)*."
  - **L52, the closing italic:** "…*§8.160 C1 (draft, in review) reads F009/F010 as a scope difference, "one prompt" not shown; the two readings are to be reconciled at C166's settlement (pointer only; W9).*" → "…*Reconciled at §8.160 C2 (settled): different questions, agreed in direction; "one prompt" not shown; the position change a refinement within one line [Int], not a reversal.*"
  - **L100:** "§8.160 (draft)" → "§8.160".
- **Note:** C's point that C3 calls the change "instability" stays: §8.160 C2 (iii) reads it "a refinement within one line [Int]", and the two are compatible. No verdict changes.

#### F6 (normal; integration C) — checked (§8.154 L40; §8.158 L43, L46)
- **Location:** §8.158 C2 header; L43; L46; map L332 (and its scope: integration §5); index L173.
- **Proposed:**
  - **L43:** "…the book has read as one adviser voice, one line of support (§8.154 C1)." → "…the book has read as one adviser voice [Int], one line of support (§8.154 C1)."
  - **L46:** "…the Phase 2 thread, one adviser voice (§8.154 C1)…" → "…the census's five refutations, one adviser voice [Int] (§8.154 C1)…"
  - **Index L173:** "the five refutations one voice (§8.154 C1)" → "the five refutations one voice [Int] (§8.154 C1)".
  - **Map L332:**
    - "the five refutations one voice (§8.154 C1)" → "…one voice [Int] (§8.154 C1)";
    - "S0603's "same verdict" of S0205 and S0581 agreed in direction, in part" → "…agreed in direction, in part (§8.153 C1, for a discrete record and relational answers [Int])".
  - **Block 12 L338:** carries no voice claim; no change.
- **X-2:** the integration counts F6 among the settlement-edited defects for its classification (C164 settlement header). It is **not** among §15's seven.

#### F7 = C2-17, derivation part (normal; integration C, merged) — checked (L45; S0607 L22–24). Definition part: NO-CHANGE (stage-2 guard; §0)
- **Location:** §8.158 title L1; C2 header; L45; index L173; map L332; block 12 L338.
- **Current (L45):** "…If a gap is no more probable when X is needed, LR ≤ 1: the derivable bound is that the gap is at most neutral, which is S0607's "no better than" (L24)… *Agreed in a likelihood frame only: the bound LR ≤ 1, neutrality an assumption, the need not itself the premise.*"
- **Proposed (L45):** "…LR ≤ 1 holds exactly when a gap is no more probable when X is needed than when it is not: this restates the premise, it is not derived from it; S0607's "no better than" (L24) is that premise. Whether the premise holds is not shown: if a needed X tends to be built, a gap is less probable under need and LR < 1 *(consolidation S0597–S0621, F7 = C2-17)*… *Agreed in a likelihood frame only: LR ≤ 1 on the premise that a gap is no more probable under need (S0607 L24), neutrality its equality case; both assumptions.*"
- **Restatements:** in the title L1, header, index L173, map L332 and block 12 L338, "the bound LR ≤ 1, neutrality an assumption" → "LR ≤ 1 on an assumed premise (S0607 L24), neutrality its equality case".
- **Coordination:** G's title alignment for 08.158:1 (Part 1) is applied in one edit with this text and with F6.
- **X-2:** settlement text (C164 change log: "LR ≤ 1 the bound"). Not among §15's seven.

#### F13 = C2-19 (normal; integration M) — checked (S0608 L44–50, L93–94; §8.158 L34)
- **Location:** §8.158 C1 S0608 bullet L34; index L173; map L332.
- **Current:** "*So S0608's consequence, that the quantity is context-relative and carries no absolute weight, holds for layer B's quantity as well; whether KnowledgeOS state lies in C is S0608's own open question (L93–94).*"
- **Proposed (the integration's modification):** "*So S0608's consequence holds for layer B's quantity as well in the sense S0608 uses (L44–50): a value relative to a context is no property of the expression alone; that it carries no weight at all needs the further premise that the context varies between the parties concerned [Int], which S0608 leaves open (L93–94) (consolidation S0597–S0621, F13 = C2-19).*"
- **Restatements:** in index L173 and map L332, "S0608's context-relativity holding for S0321 layer B's quantity too" → "…too, its "no absolute weight" on a premise not shown".
- **X-3:** limitation omitted.

#### F14 (normal, minor; integration C) — checked (L34)
- **Location:** L34 closing verdict.
- **Current:** "*Agreed in direction; the knowledge-base dependence layer A's by default only.*"
- **Proposed:** "*Agreed in direction; the knowledge-base dependence layer A's; layer B declines it by default only.*"

#### C2-15 (normal; integration C) — checked (S0604 L15, L73; S0606 L3)
- **Location:** §8.158.2 L17 and L28 (reconstruction).
- **Current:**
  - L17: "Session 2 … reads no corpus document (S0607 L58; S0604 L73 "Derived from S1-F005's own table plus verification of v1.1's invariant identifiers")".
  - L28: "Session 2's four read only S1-F004 and S1-F005".
- **Proposed:**
  - **L17:** "Session 2 reviews Session 1's findings; S0607 reads no corpus document (L58); S0604 also verifies v1.1's invariant identifiers (L15, L73), v1.1 not on the allowed list…"
  - **L28:** "Session 2's four read S1-F004 and S1-F005, S0606 cross-checked against S1-F003 and S1-F002 (L3), S0604 against v1.1 (L73)…"
- **X-3:** mechanism misread.

#### C2-16 (normal, minor; integration C) — checked (S0604 L47)
- **Location:** §8.158 C2 L42.
- **Proposed:** "so S0604's point is that no measure exists (L47)" → "so S0604's point is that no measure was defined (L47)".
- **X-3:** home misapplied or source narrowed.

#### C2-18 (normal; integration C) — checked (L43)
- **Location:** L43.
- **Current:** "Its "one author" (L25) states more than that: the book's record shows different advisers, linked through one principal's prompts, not one author [Int]."
- **Proposed:** "Its "one author" (L25) states more than that: the book's record shows neither one author nor several, the replies linked through one principal's prompts (THEORY-MAP L7) *(consolidation S0597–S0621, C2-18)*."

#### C2-21 (normal; integration C; register row checked here) — checked (S0611 L76–87; CON-0260)
- **Location:** §8.158 C1, the S0611 bullet.
- **Proposed:** add "S0611's note that projection is excluded "without argument" (L85–87) agrees in direction with the book's sense, a projection defined by regeneration and conferring no standing (CON-0260), whose exclusion from a kernel's own content the book does give a reason for (§8.17, as cited at §8.31) *(consolidation S0597–S0621, C2-21)*."
- **Limit:** the §8.17 pointer is C2's (acc.). **X-3:** contribution not integrated.

#### C2-26 (normal; integration C) — checked (§8.32 L91; §8.159 L27)
- **Location:** §8.158 C1 S0603 bullet L33.
- **Proposed:** "…§8.32 C5's first bullet, validated at the C39 review (§8.32 C5)…" → "…§8.32 C5's first bullet, validated at the C39 review (§8.32 C5; not a register verdict)…", as §8.159 L27 writes it.
- **X-2:** settlement-edited text (C164 W1-17). Marked "consistent": a miss (integration §15).

#### C2-27 (normal, minor; integration C) — checked (L28)
- **Location:** §8.158.2 L28, the last sentence: "Both sessions count by finding; neither states how many voices a file holds beyond S0609's two."
- **Proposed:** "Both sessions count by finding; neither states how many replies a file holds, beyond S0609's two." This uses the source's unit, not the book's "voice".

#### C2-29 (b) (normal; C2 only) — checked (S0610 L31–43)
- **Location:** §8.158.2, the S0610 bullet.
- **Proposed:** add "Its nine capabilities, each "MUST EXIST": single admission gate; contract-conformance enforcement; identity assignment; evidence admission; justification preservation with sufficiency evaluation; history recording; representation-agnostic intake; epistemic-state determination; confidence assignment inside the boundary (L31–43)." The list stays input to T0-03b (unchanged).

#### F17, §8.158 part — as §8.156 above: §8.158 C2's [Ded] items tagged "supporting/viewpoint" → "supporting (no sub-type fits)".

### §8.159

#### F11 = C2-23 (normal; integration C) — checked (§8.154 L36, L52)
- **Location:** §8.159 C1 "Lineage" L30.
- **Current:** "…the same conversation holds S0585, a critique of the adviser's judgement (§8.154.2), and S0613's warning wording…"
- **Proposed:** "…S0585 critiques the adviser's judgement; whether it is that critique saved later or a parallel one is not shown (§8.154.2; §8.154 C2 [Int]), and its file lies in another folder; S0613's warning wording…" *(consolidation S0597–S0621, F11 = C2-23)*
- **R3:**
  - Map L333 already says "its relation to S0585's critique not shown": true.
  - Change-log 263 ("the critic S0585 in the same conversation") is annotated, not rewritten.
  - 08.161:57 repeats "the critic's" (C): it stays true as a voice label.

#### C2-25 (normal; integration C) — checked (S0613 L23, L64–70; CON-0260)
- **Location:** §8.159 C2.
- **Proposed:** add one bullet: "*Projection.* S0613's precondition, that measure theory "can only be applied to" a well-defined knowledge projection, a probability space and a measurement context (L64–70; L23 "operates on projections"), is in direction with S0581's regimes operating on a projection of the core's preserved relational state (§8.153.2) and with the book's projection, defined by regeneration (CON-0260) [Int]; "only" is the source's claim, not tested *(consolidation S0597–S0621, C2-25)*."
- **X-3:** contribution not integrated.

#### F15 (normal, minor; integration M: a ruling needed) — checked (§8.159 L18)
- **Location:** §8.159.2 L18, "Complete (Rudin)".
- **Ruling proposed:** replace the surname by role, as the same subsection does for the other two outside authors. Proposed text: "the foundation "Complete ([a standard analysis textbook])"". The names rule (index L5) admits citations in the EXT-nnn form; a bare surname in a quotation is not that form.
- **Disposition:** APPLY-MODIFIED (a ruling, then the replacement). WINDOW-NOTES C165 L13's contrary note is annotated.

#### §8.159 L28 (plant P3): nothing applied (§0).

#### §8.159 L43 (check 15; D2-14): Part 3's edit (§0).

## 2. Rejected, downgraded, no change

| ID | Disposition | Reason |
|---|---|---|
| C2-20 | REJECTED | S0605 L39 and S0607 L83 both count the same two artifacts, S1-F004 and S1-F005 (checked). Nothing is double-counted. The "n = 2" point is the book's already ("agreed in direction" for a method observation only) |
| F20 | REJECTED | S0606's heading "could not have shrunk" (L1) conflicts with its body's "can only shrink" (L30) (checked). The book's slip record (L44, .5 L72) is accurate |
| C2-24 | REJECTED | L35's body says "factivity, where adopted"; the close "*Not enforceable in D*" restates it within the same bullet, and the header, index L174 and .6 keep "where adopted". The statement stays true |
| F7 (b) = C2-17 definition part; G 08.158:45 | NO-CHANGE | Stage-2 guard. The working book has no likelihood gloss at L45 (plant P2) |
| §8.159 L28 | NO-CHANGE | Stage-2 guard (plant P3) |
| C2-28 (b) | OPEN | §8.156 C3 tags the question-type field "record" while the section judges S0600's proposal ("type set not closed"). C2 reads W8's tie rule as making the judgement "application". The integration did not rule, and I have not re-read the role criteria in this pass. Open question Q2 |
| F3 for §8.160 (D-12, D2-17) | NO-CHANGE here | §8.160 C2 holds the reconciliation; Part 3 |

## 3. Open questions (not dispositions; for the Principal)

- **Q1. T8-07's state after the restatement.**
  - C2-02 shows that S0361's body puts history and provenance in the kernel. The partial homes cover the audit-log half.
  - Options:
    - (a) keep T8-07 open as restated, "unhomed in part" (proposed);
    - (b) close it as homed in part, with the kernel-scope question moved to T0-03b, the list of kernel candidates;
    - (c) make it an open question of the book.
  - (a) changes nothing that a later reading could not; (b) and (c) need a decision on where kernel scope is asked.
- **Q2. C2-28 (b):** the role tag of §8.156 C3's judgement of S0600's type set, "record" or "application" under W8's tie rule.
- **Q3. F15:** the ruling on a bare outside surname inside a quoted source table. I propose replacing it by role (§1). If the Principal prefers an EXTERNAL-SOURCES entry instead, the text keeps the name in that form.

## 4. Reconstruction and theoretical development (§8.156–§8.159)

*The second dimension for these sections. The inputs are:*
- *C and C2's coverage marks against the window inventories;*
- *the integration's §11 (form), §12 (X-3) and §14 (unhomed).*

*Marks as the reviewers gave them; where the two differ, both are shown. "Small" is the reviewer's word for the loss of theory.*

### 4.1 Coverage against the inventories

**§8.156 (C162; inventory W1):**
- **Covered:**
  - S0597 1–8, 10–13;
  - S0598 1–12;
  - S0599 1–14;
  - S0600 1–3, 5–11, 13;
  - S0601 1–9, 11–12.
- **JUSTIFIABLY EXCLUDED:** S0597 9 (a non-claim); S0599 15 (title against slug).
- **MISSING:**
  - S0598 [I] "needs no inference" is itself interpretive (slight; underlies C2-04);
  - S0600 4, its F1/F2/F4 type classification (C2-29 (a), small);
  - S0600 12, S0597 and S0600 diagnosing F1/F2 differently (slight);
  - S0601 10, its remedy at L54 (slight);
  - the commissioned questions as framing inheritance (F12; corrected above).
- **Covered in part:**
  - S0601 13, how the mood, altitude and type axes relate (slight);
  - S0599 11, whether the Verification Port was formulated with the Rule Port in view (§8.157 W-13; small).
- **DISTORTED:** C2-03 (the Across sentence on S0598; corrected).

**§8.157 (C163):**
- **Covered:** items 1, 2, 4–15.
- **MISSING:**
  - item 3, the KnowledgeProduct decomposition (C2-29 (c); corrected above);
  - the source slips C-K1 "all P1" against B's P6, and DOC-6 "P6+P2" (source defects; no loss).
- **In .2 only, unmapped:**
  - 11b, Evidence a separate bounded context;
  - 13b, "versions follow accumulated evidence" (L412);
  - 14, DOC-11–14's distinctions (homes exist: §8.31 C3 "Lineage ≠ Event sourcing"; §8.28 C1).

  All small.
- **DISTORTED:** F8 (the source of "medium"; corrected).

**§8.158 (C164; inventories W1 and W2):**
- **Covered:**
  - S0603 1–13, 15;
  - S0604 1–14;
  - S0605 1–12;
  - S0606 1–15;
  - S0607 1–2, 4–13;
  - S0608 1–11;
  - S0609 1–12;
  - S0610 1–13;
  - S0611 1–15;
  - S0612 1–15.
- **MISSING:**
  - S0603 14, four days against three (a source slip; none);
  - S0605 9 (none);
  - S0605 13, "held throughout" resting on one phrase (small);
  - S0607 3, one schema fact twenty times (slight);
  - S0607 14, the double "second" and n = 2 (slight; C2-20 rejected as a double count, the n = 2 point stands as the book's);
  - S0608 12, participant against an open 𝒦 (slight);
  - S0608 3, 11, 14 (none);
  - S0609 2, the seven-function list (small);
  - S0609 13, "accepted the diagnosis" beyond the quoted Part B (small);
  - S0609 14, the truncated quotation (C2-02; corrected);
  - S0610 2, the nine items (C2-29 (b); corrected);
  - S0610 14, "same week" understated (none);
  - S0611 16, its internal tensions: a boundary that "owns"; KnowledgeCreated against v1.1's UNKNOWN start (small);
  - S0612, Contested ≈ CONFLICTED and Superseded/Reconciled against D's supersession gap (partly, through F6 and T0-07; small).
- **DISTORTED:** S0608 13 (F13; corrected); C2-15 (Session 2's read scope; corrected).
- **Recorded, not mapped:** S0603 11, the open question of which structures preserve the invariants (small; close to §8.143 C1 and §8.153); S0611 11, the projection exclusion (C2-21; corrected).

**§8.159 (C165):**
- **Covered:** S0613 1–10, 14, and tensions (a)–(d).
- **Recorded, not tested:** S0613 2, the "can only be applied to" quantifier (C2-25; corrected).
- **Recorded, not judged:**
  - S0613 11–13: "complete (…)" is not a validated regime; the ordinal value table is not evidence; the claim to authority is rhetorical (small).
  - The book records the plan as "a plan, a record".

**Coverage limit (C):** S0602, S0608–S0612 and S0202 were not read whole by C, and C2 read S0609–S0612 by grep. So a reconstruction miss outside the inventories cannot be excluded for them.

### 4.2 X-3 reconstruction misses in these sections (integration §12; one class each)

| Class | Findings (§8.156–§8.159) |
|---|---|
| mechanism misread | F1, F8, C2-15 |
| relationship missed | F12, C2-03 |
| limitation omitted | C2-04, F13 |
| home misapplied or source narrowed | F10, C2-02, C2-16 |
| contribution not integrated | C2-21, C2-25 |
| derivation overlooked; argument fragmented | 0 |

That is 12 of the integration's 23 tags (F1 counted once). All 12 have a correction above.

### 4.3 Unhomed contributions (integration §14) in these sections

- **T8-07** (C164 W2-03): still open. Its basis is restated (C2-02), and the restated state is Q1.
- **C164 W1-09** (S0604's `Invariant`): homed (§8.151 C1; T0-03b). No entry needed.
- No other unhomed entry arises in §8.156–§8.159.

### 4.4 What these sources contribute that the book has not yet homed (after this proposal)

- **S0361 via S0609:** that the kernel keeps domain history and provenance, and that the audit log, event sourcing and version control are mechanisms. Partly homed; the kernel-scope half is open (T8-07, Q1).
- **S0600:** a closed set of question types for combining findings (membership, boundary, mechanism, semantics, purpose), with a double type in its own table. This is input to T8-06. The book states no single rule (unchanged; T8-06 open).
- **S0603 11:** the open question of which structures preserve the invariants. Recorded only; nearest §8.143 C1 and §8.153. Proposed for the carry list.
- **S0611 16 and S0612's state set:** a boundary that "owns", KnowledgeCreated against an UNKNOWN start, and Contested/Superseded/Reconciled against D's supersession gap. Partly via T0-07 and §9.13 defect 5. Proposed for the carry list.
- **S0602 11b, 13b and 14:** Evidence as its own bounded context; versions following accumulated evidence; DOC-11–14's distinctions. Homes exist (§8.31 C3; §8.28 C1) but are not cited. Proposed for the carry list as "mapping to be made at §8.31's or §8.28's rotation".
- **S0613 11–13:** recorded, not judged. No theory is lost beyond the judgement.

**What this does not show.** The coverage marks show that inventory items are present or absent in the sections. They do not show that a section's reconstruction is complete: the inventories are themselves one reader's selection (ranked, 10–15 lines per source), and three sources were not read whole by C. The Principal's direction (2026-12-02) applies: completeness is not claimed because passages were read or cited.

## 5. X-2 evidence from these sections (for the main proposal)

**Confirmed defects in settlement-edited text, with their X-2 rows (integration §15):**
- C162 W-03, F1: "consistent";
- C163 W-08, F8: "consistent";
- C163 W-09, §8.157 L38's missing [Int]: "consistent";
- C164 W2-03 erratum, F5: "consistent";
- C164 W1-17, C2-26: "consistent".

That is five of the seven misses. The other two (D-01, D2-01) and D-13 with no row are Part 3's.

**Further settlement-text defects, not among §15's seven** (I do not reclassify them; the X-2 evaluation is the Governance Engineer's):
- C2-02 (W2-03, the unhomed ruling);
- F6 (settlement header);
- F7 (settlement change: "the bound");
- C2-05, C2-09 and C2-12 (settlement text, per C2's column).

**Rows for these windows** (integration §15): C162 19, C163 24, C164 25, C165 11. None is marked "not consistent".

## 6. Change-log rows needed (08.99, one per changed file at stage 2)

- **§8.156:**
  - "consolidation S0597–S0621 settlement: F1 = C2-01 (S0202 L624 an evidence-matrix row, not the core; title, .1, C2), F2 (L499–506), C2-04 (the [Ded]'s premises), C2-05 (factor sense), C2-06 (§8.31 C4), C2-13 (index), F12 (commissioned questions), C2-03 and F19 (.2 Across), F4 (S0607 read at §8.158), F17 (role tags), F16 (status line); TODO T8-06 (F12, F18); index row 8.156, THEORY-MAP C162 line, block 12";
  - annotate row 260 for F1/F2.
- **§8.157:**
  - "…: F8 ("medium" the front matter's, file times), F9 = C2-10 (§8.91 C6, in part), F10 = C2-09, C2-08 (Session 2 did not read the ledger), C2-11, C2-12 (logical [Ded]), check 15 (L38 [Int]; L39), C2-29 (c), F16; index row 8.157, THEORY-MAP C163 line, block 12";
  - annotate row 261.
- **§8.158:**
  - "…: C2-02 = F21 (S0361 L74 read whole; partial homes; T8-07 restated), F5 (CON-0017), F3 (§8.160 settled), F6 ([Int]), F7 (LR ≤ 1 a premise), F13 = C2-19, F14, C2-15, C2-16, C2-18, C2-21, C2-26, C2-27, C2-29 (b), F17, F16; TODO T8-07; index row 8.158, THEORY-MAP C164 line, block 12";
  - annotate row 262.
- **§8.159:**
  - "…: F11 = C2-23 (S0585's relation not shown), C2-25 (projection, CON-0260), F15 (name by role), F16; plant site L28 no change";
  - annotate row 263 ("the critic S0585 in the same conversation").

## 7. Limits

- **The verification basis.**
  - The integration's verdicts and severities are the basis. Its own limits apply: it ran no lane tools, its session was compacted, and it reports access deviations (§20).
  - Where the integration marked a finding NV, I checked it here where the remedy depends on it (C2-08's S0599 L45: confirmed).
- **R3** for these sections rests on:
  - C's inbound-citation runs (`inbound_citations.py` on the copy);
  - the integration's targeted searches;
  - my greps for the corrected strings (L499–505, L624, CON-0016, §8.160 in §8.158).

  I did not run the lane tools in this pass.
- **Not re-read whole:**
  - S0202 beyond L506–628;
  - S0608–S0612 beyond the cited lines.

  C2's full candidate list for S0202's core (2–7) is accepted.
- **C2-28 and C2-29** are single-reviewer findings that the integration did not list. C2-29 (b) and (c) are checked here. C2-28 (b) is open.
- **Counts here are counts of findings, not rates.** The responsibility and X-2 counts that the Governance Engineer reconciled (`GE-RECONCILIATION.md` §1–§2) are not restated here.
