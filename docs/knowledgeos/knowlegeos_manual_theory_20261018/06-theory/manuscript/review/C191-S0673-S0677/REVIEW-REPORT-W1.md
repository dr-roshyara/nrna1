C191 REVIEW REPORT

(One reply. Parts: 0 starting context; 1–6 the report; Appendix A–F; files and commands at the end. The main report is somewhat over 1,200 words because there are 19 findings and the table needs the room; the detail is in the appendix.)

## 0. Starting context (D-T1)
- **What I was given and whether I used it:**
  - The agent system prompt (independent-reviewer role): used as the frame.
  - The global user CLAUDE.md: not used.
  - The project CLAUDE.md and .claude/CLAUDE.md (PublicDigit engineering process): not used.
  - The git status snapshot and recent commit subjects (including "window C191 read … §8.185 drafted"): not used.
  - Environment and MCP instructions: not used.
  - My own step-1 work in this session: used as the inventory. Its sha256 cdd672b2… matches SHA256-STEP1-W1.txt.
  - The coordinator's message: followed.
- **Project-rule influence on the draft (K10):** none found.
- **Deviations I disclose:**
  - I printed `SHA256-STEP1-W1.txt`, which is not on the step-2 allowed list. No finding rests on it.
  - I read S0652 beyond the cited L128–129 (L120–135, and a fixed-string grep that showed L190 and L631). W-09 stands on L128–129 alone; L190 only confirms it.
  - I used the date column of CORPUS-ALLOWED.tsv for S0633, S0636 and S0672–S0677 (W-03).
  - I read the docProps/meta XML inside my scratch copies of S0675/S0676.
  - I re-read only the first 20 lines of the saved inventory. The rest was checked by hash against my own hand-back.
- Independence here is independence of process only.

## 1. Assessment
- C1's and C4's [Ded] results hold. C4's needs a premise amendment (W-09).
- The window's largest risks are three readings stated past their evidence: C2's [Ded] on "K̂_t < K_t^*" (W-01); C3's "no divergence in method" (W-02), which misses §8.181 C2; and C3's "regression" on factivity (W-03), which ignores the source's own working-hypothesis grade.
- Several recurring defects come back after their settlements: C189 lesson (b) (W-05), C189 W-08 (W-10), C190 W-13 (W-07), C187 W-02 (W-06).

## 2. Findings (all have R3 below the table)
| W | Sev | Type | R/N | §10 class | Claim | Evidence | Correction |
|---|---|---|---|---|---|---|---|
| 01 | high | theory defect | N | other (premise is a reading; challenge inadequate) | C2 [Ded] "K̂_t < K_t^* not the order of incompleteness"; .6 item 2 | S0674 L433 writes "<" between the states K_t, with no (p). "We could know more, but haven't extracted it" (L431) reads as an order of information. The line's own precedent is K̂_t ⊆ K_t^* (S0662 L1150; §8.183 C2). The challenge's dismissal ("the source writes it between values") is false at L433. | Restate as ambiguous as written. As a pointwise order of values it is false [Ded]. As an order of information it is in form with a filtration (§8.151 C3) and carries §8.183 C2's [Int]. Narrow the title, .1 item 2, index, map and .6. Optionally strengthen the counterexample (App. B). |
| 02 | high | theory defect | N | missed home (settled qualification) | C3 "the kernel … no divergence in method" | §8.181 C2 already holds that S0655's "minimal sufficient substrate" was "derived from the characteristics of knowledge, a divergence in method". S0675 L17 has the same shape: the smallest substrate needed "to reconstruct knowledge-bearing activity". Its target is fixed by the definition of knowledge (L7: "epistemic states and knowledge attributions can be reconstructed"). The core sorts P, T, B, I, E, K (L105–116) are L10's components. Knowledge Attribution is "Semantic relation being modelled" (L420). The carry compared L17 with L10 only. | Cite §8.181 C2. Record at least "a divergence in method, in part", or give the reason S0675 differs. Correct the header, index and map. |
| 03 | high | theory defect | N | home misapplied / source narrowed | C3 [Int] factivity "a regression … without the downgrade"; title; .1 item 3 | S0675 grades its own definition and core: "currently treated" (L10); "not … the final Kernel specification" (L4); "Treat the candidate Core as a working hypothesis, not immutable law" (L467). The challenge met only a weaker rival (C189 lesson d). The "later" order rests on no cited evidence: the allowed list records S0675 at 21:52:10Z (23:52 at the folder's offset), after S0633, but that is file time, not composition time. | Restate as: factivity kept as a core invariant under a working-hypothesis grade, "in part" against §8.171 C1. State the order with its evidence, or as "not shown". |
| 04 | normal | theory defect | N | home misapplied | C2, two observers "in direction with … under one measure (§8.152 C1)" | §8.152 C1 covers one measure with different information. §8.152.6 refutes "necessarily different" on that axis, and the analogue holds here: two models can agree on P(p\|E,C). L317 says "may"; L329–335's arrow overstates it. | Home it at §8.151 C3. Add the analogue of §8.152.6. |
| 05 | normal | theory defect | N | home misapplied (recurs C189 b) | C2 conditional determination "in direction with … (§9.20 Th1)" | Th1 says the record is sufficient for Req's core. It says nothing about content determination, which the draft itself places outside D. | Restate as no counterpart in D for content. D's answers are relative to the record (§8.152 C1). Mark the homonym. |
| 06 | normal | theory defect | N | dropped qualifier | index row 200, map L359 | Kernel item: "for sufficiency (relative to Req and stated inputs)" dropped (C187 W-02 X-2). Reliability item: "in part" dropped. S0674 item: "content conditionality outside D" dropped. The C3 header lacks "relative to Req and stated inputs". | Carry all three. |
| 07 | normal | theory defect | N | other (homonym; recurs C190 W-13) | title, C1, .1 item 1, index, map | "the probability on the determination" uses S0673's sense (L109), unmarked. | Mark it "(S0673's sense, a homonym, §8.93 C3, C4)". |
| 08 | normal | theory defect | N | other (beyond the source) | .6 items 1 and 3 | S0673 says "not automatically … P(B)=0.9. Additional assumptions may be required" (L230–236), which is true as stated. S0677's candidate is "Possibly" (L468), inside a Research Hypothesis (L353), and the source itself asks "What assumptions must be made for them to agree?" (L489). | Withdraw item 1. Give item 3 its hedged form. |
| 09 | normal | theory defect | N | other (premise incomplete) | C4 [Ded], premise (2) | S0652 L128–129 only name β_q and η_q as "Parameters estimated from data". The claim r(R,K)>0 for all R and K needs the product form (local independence) and 0<β_q,η_q<1: if either equals 1, a factor vanishes. | Cite the product form. State (0,1). Add the boundary β or η = 1 to the challenge. |
| 10 | normal | theory defect | R | dropped qualifier (recurs C189 W-08) | C3 L59, "contradictory content coexisting (§8.35 C4 (i-a))" | The C43 narrowing is dropped: "a conflict between two non-rule items is neither recorded nor reported". | Carry the narrowing. S0675's classification of tensions (L381) has no counterpart in D. |
| 11 | normal | theory omission | N | missed home | C3, F_t^A (L289) | §8.181 C2 reads S0655's 𝓕_t^A as "a participant's filtration [Int], bearing on T8-09 (a)". S0675's definition supports that reading (one line, not independent). | Cite §8.181 C2. |
| 12 | normal | theory omission | N | missed home (open fork) | C3, provenance and UNRESOLVED | S0675 L463: "Every unresolved claim records evidence class and reasoning base". L398: "reasoning basis". This is one more line on the warrant fork (§8.106 C2; T9-20), as C190 W-02 recorded for S0672. | Add one line as input; the choice is the Principal's. Add a W10 addendum. |
| 13 | normal | theory omission | N | other (relationship missed) | 8.185.2 Tensions/Across | Cross-source contradictions are missing: S0677 L412 gives observations a "confidence", against S0675 L377. S0677 L452 "raw evidence" against S0675 L147–162. S0677 L454 "temporal ordering" against S0675 L379. S0674's graded K*_t(p)=0.73 against S0675's factivity contract (L142–144). S0673's own L25 against L99–106. The cross-source symbol homonyms E, R, K, Θ are not recorded. | Add these to Tensions and Across. |
| 14 | normal | theory omission | N | other (table knowledge) | C4 | S0677's own table (L426–435) gives a different "Invariant" for each mechanism, which is evidence against a common invariant. Its two candidate lists differ (L345–349 against L441–445). | Add both to the reconstruction and to C4. |
| 15 | normal | theory defect | N | other (fidelity) | .1 item 2, "an hour earlier" | By the filenames, S0673 is at 23:47:27 and S0674 at 23:51:05 (S0672 at 23:45:46). That is minutes, not an hour. | Correct to "minutes later". |
| 16 | normal | theory defect | N | dropped qualifier | .1 item 4 "already shown"; C4 L69 "under a minimality condition" | §8.180 C1 is a [Ded] from the extraction's own lines, "which holds not shown", with the textbook not opened. Its premise is granular spaces; minimality appears only in its rival. | Carry the home's qualifier and wording. |
| 17 | normal | theory defect | R | other (overgeneralisation) | C3 header "its items restatements of settled homes"; .1 item 3 "every item … already read" | C3's own body records items that are not restatements: a further sense of the Zero Lens; in part (reliability, Unresolved honesty, provenance); no counterpart (anti-corruption); reported (context isolation); a regression. The document's inputs include an unread "uploaded critical analysis" (L540). | Restate as "mapped item by item; restatements except where marked". |
| 18 | normal | theory defect (role) | N | other (role) | .5 against the C3 header | The matrix and gate criteria are tagged record in .5 and application in the C3 header. The vocabulary and the regime model are design candidates. | Tag the matrix, gate criteria, vocabulary and regime model as application. The Phase 1 plan and the instructions stay record. |
| 19 | normal | theory omission | N | other (record) | W10 record, WINDOW-NOTES W10 check, .4 | The draft reaches F36 ("input to F36 through OQ-1", C3) and F13a and touches T9-04 and T10-11; the W10 check lists none of them, and .4 omits F36. The warrant fork was not checked (W-12). The carry list does not record C190 W-06 (R3 to §8.185 L33, L41). | Add a W10 addendum and add the items to .4. |

**R3** (`inbound_citations.py` on a scratch copy):
- §8.185 C1: §8.186 L39, L42.
- §8.185 C2: §8.186 L27, L28, L39, L41, and change-log L301 (a row, unaffected).
- §8.185 C3: §8.186 L34, L51, L57.
- §8.185 C4: index L201, §8.186 L1, L27, L29, L31, L43, L51, L58, THEORY-MAP L360.

All of these are C192 draft lines, outside my scope, to be reassessed at C192's carry. §8.186 L31 ("'consistent' regime-relative, agreed (§8.185 C4)") is affected by W-08 and W-09.

**Counts:** 19 findings, 3 high; R 2, N 17; one role-tag finding (W-18). By class: missed home 3; home misapplied or source narrowed 3; dropped qualifier 3; overstated lineage 0 (W-03 touches order); other 10.

## 3. Concept verdicts
No new concept.
- **C1:** **VALIDATED**. The [Ded] is correct for a certain rule, and its q-bound is correct; mappings hold. Scope: P(B) at the source's example. Open items: W-07, W-08.
- **C2:** **PROVISIONAL**.
  - The conditional ideal [Int]: **VALIDATED**, consistent with §8.183 C2 as settled.
  - The order [Ded]: **PROVISIONAL**. It is right for the value reading and not shown for the source's state-level statement (W-01).
- **C3:** **PROVISIONAL** (W-02, W-17). The factivity [Int] as stated ("without the downgrade") is **INVALID**: L467 and L10 contradict it, and it is restatable "in part" (W-03).
- **C4:** **VALIDATED**.
  - The [Int] holds for closed elements (W-16 is wording only).
  - The [Ded] is **VALIDATED** with premise (2) amended: β_q, η_q ∈ (0,1) under local independence.
- **8.185.2 reconstruction:**
  - S0673: VALIDATED; it omits its own tension L25/L99.
  - S0674: VALIDATED.
  - S0675/S0676: VALIDATED; the comparison as one text is confirmed.
  - S0677: VALIDATED; it omits its table's invariant column (W-14).
  - Across: **PROVISIONAL** (W-13).

## 4. Coverage
The table against my inventory is in App. A. Gaps, ranked:
1. W-01, W-02 and W-03 (distorted).
2. Cross-source contradictions (W-13).
3. The invariant column of S0677's table (W-14).
4. The warrant-fork line (W-12).
5. Minor items (App. A).

No new topic or fork beyond W-12's input to an existing fork. No unhomed contribution missed. No source defect counted.

## 5. Next steps (in dependency order)
1. W-02: compare C3 with §8.181 C2. Done when C3's kernel bullet states a divergence, in part or with a reason, and the header, index and map match.
2. W-03: done when factivity carries "working hypothesis (L4, L10, L467)" and the order is stated with its evidence.
3. W-01: done when C2's [Ded], .6 item 2, the title, the index and the map name the value reading and grant the inclusion reading.
4. W-04, W-05, W-09, W-16: re-home or amend the premises.
5. W-06, W-07, W-10: carry the dropped qualifiers.
6. W-12 to W-14 and W-19: additions and records.
7. W-18 and W-15: corrections of form.
8. Then the R3 lines at C192's carry.

## 6. Limits
- §8.186 was not opened (out of scope); the flags pointing into it are not assessed.
- I did not read the outside textbook or S0655.
- The quote check ran on a scratch checker, not the tool's anchor form (the draft has no anchors).
- Other homes were read by their claim headers and the lines cited.
- I did not re-verify every R2 word against its home's definition; they were judged against the book's usage.

## Appendix

**A. Coverage against the inventory.** C = covered; M = missing; D = distorted; JE = justifiably excluded.
- **S0673:**
  - 1–5: C.
  - 6, the time-dependence at L123–141: M, minor.
  - 7: C (but .6 is D, W-08).
  - 8: C. 9: C. 10: C in part. 11: C.
  - 12, the own tension at L25/L99: M.
  - 13: C.
- **S0674:**
  - 1–6: C.
  - 7, overlapping states and identifiability: M, minor (home §8.133 C2).
  - 8: D (W-04).
  - 9, 10: C.
  - 11: D (W-01).
  - 12–14: C.
  - 15: M (W-13).
- **S0675:**
  - 1–7: C (2 and 3 C; kernel D under W-02).
  - 8: C; the polarity of the reconstruction test (L233, "can it be derived?") is M, minor (non-derivability, §8.151 C1).
  - 9: C (role, W-18). 10: C.
  - 11: C in part; L2 epistemic distance (L301–310) and conditional expectation as projection are M, minor (§8.136 C2; §8.151 C3).
  - 12, 13: C (Unresolved honesty C).
  - 14: C in part; "productive tension" (L381) and abstraction levels (L533) are M, minor.
  - 15: the lens table, JE.
  - 16: plans and records JE; L505, "Knowledge Boundary" against "Bounded Context", M, minor.
- **S0677:**
  - 1–3: C. 4: C (the adviser's grades not examined).
  - 5: C (W-16). 6: C.
  - 7: M in part (W-14).
  - 8, 9: C.
  - 10: M (W-14).
  - 11, 12: C.
  - 13: M (W-13).
  - 14: C.
- **Cross-source table:** E is covered within S0673; R, K and Θ are M (W-13).
- **Lineage:** C. Extra evidence: S0676's meta.xml shows LibreOffice conversion of a python-docx file, and the core.xml dates (2013) are library defaults, so there is no composition date.
- **Restatement calls (§2 step 3a, item 5):** the C3 header's call is contradicted by its own body and by my items 8 and 11 (W-17). Other calls are consistent.

**B. Proof-step tables.**
- **C1 [Ded], judged adequate:**
  1. P(A)=0.9: source L205.
  2. P(A∧¬B)=0: the stated reading of ⇒; S0674 L99–121's conditional rule is met by the q-variant.
  3. The axioms: Ext.
  4. P(B) ≥ P(A∧B) = 0.9: follows from 2 and 3.
  5. Equality needs P(¬A∧B)=0: follows from 3.
  6. P(A∧B) ≥ P(A)+q−1: the Fréchet bound, checked on 20,000 random distributions with 0 violations (scratch).
- **C2 [Ded], judged inadequate (premise missing: a reading, rival unmet):**
  1. The quote of L431–433 is exact, but the order is between states.
  2. The ideal as a conditional probability (L398–413): yes, for K*(p).
  3. K̂(p)=P(p\|𝒢) with 𝒢⊂ℱ: the draft's reading. "The source states no other reading" is false: L433 has no (p), and the line has the inclusion at S0662 L1150.
  4. The counterexample is valid, but its ℱ resolves p (K* ∈ {0,1}), the case Gap 2 sets aside. A variant: three coins, p = "at least two heads", 𝒢 = coin 1, ℱ = coins 1 and 2, ω = (H,T,·). Then P(p\|𝒢)=3/4 > P(p\|ℱ)=1/2, with an irreducible ideal (scratch).
  5. The conclusion follows only under 3.
- **C4 [Ded], judged adequate after amendment:**
  1. The candidate (L468, hedged).
  2. r>0: not given by L128–129; needs the product form and (0,1).
  3. Bayes: positive prior gives a positive posterior. Valid.
  4. A set-based mechanism excludes disagreeing states: a stated premise. L442 is a candidate invariant, not a mechanism.
  5. The sets differ. Valid.

**C. Qualifier check, Part B.** The index row and map line were checked by hand first. Hand-found drops, before the flags: W-06 (a)–(c), W-07 (the homonym marker), and the C3 header's blanket "restatements" (W-17).

Claim by claim, body sentences against the header:
- **C1** (header: in direction; agreed; Ded):
  - L28 "agreed in direction": in.
  - L29 "in direction"; "In D no probability is recorded": in.
  - L30 "a restatement … in direction … a placement, not a proof": in.
  - L31 "Conclusion reaches only…": in.
  - L33 "not shown independent": outside the header (lineage absent there), but carried in the index row and map. Information only.
  - L34 "a restatement; a refinement": in.
- **C2:**
  - L39 "in direction"; "outside D": in.
  - L40 "agreed in direction"; "in direction … (§8.152 C1)": the sentence is inside the header, but the mapping is misapplied (W-04).
  - L41 "in direction": in.
  - L42 "recorded; Neither is adopted": in.
  - L43 "Conclusion reaches only the order as written": in, but see W-01.
  - L44 "in direction … divergence … conditionally": in.
- **C3:**
  - L50 "in direction … relative to Req and stated inputs; no divergence in method": in; the substance is disputed (W-02).
  - L51 "agreed": in.
  - L52 "agreed in direction": in.
  - L53 "a restatement … no counterpart": no counterpart is outside the header (W-17).
  - L54 [Int]: in.
  - L55 "in form, relative to a stated set": outside "restatements" (W-17).
  - L56 "agreed in direction; in part": in.
  - L57 "restatements, agreed": in.
  - L58 "in form for identity and D's fields only; agreed; in part; reported; in form for Req's answers…; in part": "in part" and "reported" are outside "restatements" (W-17).
  - L59 "in direction" ×2: in, but the qualifier is dropped (W-10).
  - L60 "in part; no counterpart": outside (W-17).
  - L61–63 (input; a record; input): in.
- **C4:**
  - L67 "agreed": in.
  - L68 "in direction; not examined": in.
  - L69 "stronger … for the closed elements, agreed": in; the wording is off (W-16).
  - L70 "in part; in direction … divergence … conditionally": in.
  - L71 "Conclusion reaches only the candidate": in.
  - L72 "input … not decided; agreed": in.

Part A flags disposed:
- C1 V L33: information; the lineage is carried in the index and map.
- C2 H "conditionally" and "for the class": false alarm (carried at L44).
- C2 V "only" L43: false alarm.
- C2 R THEORY-MAP:360 ×2: false alarm (C192's own line).
- C2 R §8.186 L28, L39, L41: not assessed (out of scope).
- C3 V L55 and L58 (×5): information. They coincide with hand-found W-17; this is the only hand-found drop the tool touched.
- C3 C §8.186:34 and C3 R §8.186:57 ×2: not assessed.
- C4 H "not shown", "conditionally", "for the class": false alarm (L69, L70).
- C4 R THEORY-MAP:360: false alarm.
- C4 C §8.186:31 and C4 R §8.186:43: not assessed.

The tool flagged neither index row 200 nor map L359, so it missed W-06 (a)–(c) and W-07.

**D. R2 (42 tier D words), one by one.**
- determination: a homonym (W-07).
- ideal: the source's term; ".4: the book defines no ideal state" stands.
- incompleteness: the source's sense; typed homes §8.170 C1 and §8.149 C1.
- factivity: home §8.153 C1.
- posterior, defeasible, probabilistic, logical: standard terms (Ext), used correctly.
- falsifier: the Rulebook's term.
- textbook: the KST textbook of §8.180.
- interlocutor: defined at 8.185.2 L16.
- restatement and restate: §2 step 3a.
- device: the role criteria.
- endorsement and endorsing: ordinary (used as at §8.171 C2).
- mechanism-independent: transparent.
- replie: a stemming artefact of the tool.
- summarizing, bounding, combining, consecutive, starting, format, downgrade, certain, lower, attached, receive, determined, meant, answering, even, compute, closing, placed, beyond, probability, above, plain, still, agree: ordinary words. No disposition needed beyond this list.

**E. X-2 rows whose homes §8.185 cites.**

Consistent:
- C186 W-02 (§8.178) and W-03 (§9.18 L111).
- C187 W-04 (§8.142 C1, "for identity and D's fields only"; carried at C3 L58), T9-04, and W-05 (§8.180 C1).
- C188 W-01 (§8.143 title), W-02 (§8.143 L72/T10-11), W-06 (§8.170 C2, §8.150 C1, §8.136 C2) and W-09 (§8.38 C1). On W-09, the C188 disposition's "outside D only as the weighing of content" is not carried; minor.
- C189 W-02 (§8.142 C2 L97).
- C190 W-03 (§8.143 C1), W-10 (§8.183 C2), W-04 (homes read, but see W-02).

Not consistent:
- C187 W-02 (§8.142 C1 "only for sufficiency…"): the index and map drop it (W-06).
- C189 W-08 (§8.35 C4 (i-a)): W-10.
- C190 W-13 (§8.93 C3, C4): C1, the title, the index and the map lack the marker (W-07).

Not recorded at the carry: C190 W-06 (W-19).

**F. Minor items.**
- The C4 body says "Markov updates"; S0677 says "convex" and "multiplicative" (L28–30).
- STAGE-EVENTS shows the read and the draft stamped in the same second, and two "check" rows: batch writing recurs (C188 W-14). The order is kept: the draft event (21:30:14) precedes step-1 dispatch (21:31:06).
- WINDOW-NOTES' gate count (14 → 19) and the full depth of every source agree with mine.
- Quote check (scratch): 169 quoted strings; 126 found verbatim in a window source. The 43 misses are LaTeX or ASCII transcriptions (for example "=>" written as "⇒"), book-home phrases verified in their homes (§8.143, §8.170, §8.142, §8.171, §8.184), or the draft's own phrasing. No misquotation found.

## Files opened
- C191 review folder: BRIEF-W1-STEP2.md; STEP1-INVENTORY-W1.md (L1–20); SHA256-STEP1-W1.txt (printed; see the deviation); W10-DEPENDENCY.md; WINDOW-NOTES.md; STAGE-EVENTS.tsv; CHECK-REPORT.md; COPY-LIST-STEP2.txt.
- The settlements of C186, C187, C188, C189 and C190 (SETTLEMENT.md each).
- chapter_08: 08.185 (whole), 08.184 (whole), 08.00-index.md and TODO.md (grep).
- By claim-header grep and targeted lines: 08.136, 08.142, 08.143, 08.150, 08.151, 08.152, 08.153, 08.159, 08.161, 08.170, 08.171, 08.38, 08.93, 08.103, 08.180, 08.181, 08.182, 08.183, 08.35 (the (i-a) line).
- chapter_09: 09.18 (L69, L70, L111), 09.20 (Th1 grep).
- 06-theory/THEORY-MAP.md (L7, L268, L359–360).
- CORPUS-ALLOWED.tsv (rows for S0633, S0636, S0652, S0672–S0677).
- S0652 (L120–135 and a grep).
- Scratch: the Professor's s0675.txt (cited lines); my S0675/S0676 copies (docProps/core.xml, meta.xml); a scratch copy of the files on COPY-LIST-STEP2.txt.
- S0673, S0674 and S0677 were read whole at step 1 in this session and searched in this step.

## Commands run
1. `sha256sum` of the inventory; `cat` of SHA256-STEP1-W1.txt; `wc -l` of the review files and of 08.183, 08.184 and 08.185.
2. `cat` of W10-DEPENDENCY.md, WINDOW-NOTES.md and STAGE-EVENTS.tsv; `wc -l` of the five settlements.
3. A `grep -E` of COPY-LIST-STEP2.txt for the home paths.
4. `grep -n '^\*\*C[0-9]'` over the named home files, each by full path.
5. `grep` of §8.180 (Galois, minimality); of §8.183 C2; `sed` of §9.18 L69, L70, L111; `grep` of §9.20 Th1 and of TODO T8-09.
6. `grep` for 8.185 in 08.00-index.md and THEORY-MAP.md; `sed` of THEORY-MAP L7 and L268.
7. `sed` and `cut` of the Professor's s0675.txt at the cited lines; a python3 -I read of docProps/core.xml and meta.xml.
8. `grep -F -w S0652` and `grep -P` rows of CORPUS-ALLOWED.tsv; `date -u` on the epochs; `sed -n 120,135p` of S0652; `grep -F` of S0652 for beta_q, eta_q and local independence.
9. A python3 -I check: the three-coin counterexample and the Fréchet bound.
10. The scratch script c191-w-tools/quotes.py over §8.185 against the four window texts.
11. `grep -F` checks of book-home quotes in §8.143, §8.170, §8.142, §8.171 and §8.184; `grep` for factivity in §8.171 and §8.153.
12. `grep -F` of s0675.txt for hedges and further items; of S0677 for "markov" and "confidence".
13. `grep` of §8.35 (i-a), §8.182 (Q4) and §8.152 (one measure); `grep` of §8.181 C2.
14. A copy of the files on COPY-LIST-STEP2.txt to scratch/c191-w-copy with a while-read loop (no glob); `sed` of the inbound_citations.py header.
15. `inbound_citations.py --root <scratch copy>` for "§8.185 C1" through "C4", run twice, the second with awk to condense.

No git history, no globs, no recursive search, no outside service. Nothing in the repository was edited.
