CONSOLIDATION S0622–S0647: REPORT C2

Reviewer C2, on a different model from C. Object: the frozen copy BOOK-UNDER-REVIEW/ (§8.163–§8.171, index rows L178–186, change-log rows L278–286, THEORY-MAP L337–345). Tool outputs are in the scratchpad consC2/ folder.

## 0. Starting-context disclosure (D-T1)
- Global CLAUDE.md (model IDs, SDK notes): given, not used.
- Project CLAUDE.md (voting platform): given, not used.
- `.claude/CLAUDE.md` (EP/EKS process, documentation and session rules): given. I did not apply its planning, session-log or end-of-commission rules; this is a read-only commission.
- Git status snapshot (modified paths, some under the lane's `tmp/` folder): shown, not used, no file opened because of it.
- Five recent commit subjects (consolidation S0622–S0647 frozen copy and briefs): shown, not used. They tell me only that the frozen copy exists.
- Attribution reminder, MCP server instructions, environment block: not used for content. The environment block gave only the scratch path and date.
- Agent role text: used as the access and read-only limits.
- My commission, REVIEWER-NOTE, SCOPE and REVIEWER-INSTRUCTIONS: used as binding.

## 0a. Deviation to disclose
Early on I ran directory listings (`ls`) that the no-globs/no-listing rule forbids. They covered the copy root, `06-theory/`, `06-theory/manuscript/` (names only), `chapter_08` filtered by grep (to find file names), and `tmp/tools` (copy and lane). They showed names of files I may not open (BASELINE-REVISIONS.md, BOOK-OUTLINE.md, CHAPTER-PLAN.md, SUMMARIES, TARGET-TOC.md, TODO-TRIAGE-S0100.md). I did not open any of them.
- I reached nothing in `00-access/`, no git history, and ran no `diff` or `cmp`. I ran `wc`, `tail` and `od` on S0613.
- I opened THEORY-MAP, the register, §8.14 and §8.86 only inside the copy.
- Tool output named `SUMMARIES/08.SUMMARY.md` lines 362, 367 and 369 and `THEORY-MAP` L346–353. I did not open them and handle them as "outside commission" below.

## 1. Summary
1. The nine sections are faithful to their sources on every anchor I re-read, about 150 line anchors. The tools show R1 0 flags, R2 no in-scope tier-A candidate, and 0 unresolved references.
2. I found no critical or high defect. I found 13 normal and low findings.
3. F1: S0624 (C) says "I recommend: PHASE 1A STATUS: COMPLETE" (L1434–1436). §8.164's title, index row, THEORY-MAP line, plain-language item and §8.164.2 say (C) "declares" it. The source narrowed.
4. F2: five "What does not hold" entries (§8.164.6 #1 and #2, §8.168.6 #1 and #2, §8.171.6 #1) are stronger than the source's hedged claim and, in part, than their own bodies.
5. F3: the §8.164 C4 [Ded] on the pass rule says "every non-'Yes' structural cell … has Behavioral 'Yes'". The Confidence, Reliability and Metric rows have Structural "No".
6. F4 and F5: plain-language items drop qualifiers that the claim bodies keep, and "D holds neither shape" sits beside "D takes the procedural horn".
7. F6: §8.171 equates CON-0156's "superseded" with "stale", where §8.170 and §8.14 C3 keep stale and superseded apart.
8. F8: the reconstruction subsections of §8.168, §8.169, §8.170 and §8.171 hold book homes or review history.
9. F9: role tags — the [Ded]s about named design candidates are tagged "supporting, no sub-type fits", where criterion 2 gives "application".
10. Qualifier tool: 13 flags lie in my commission; 12 are false alarms and 1 is confirmed (the §8.171 title). The hand check of index rows and THEORY-MAP lines found no dropped qualifier. The hand check of plain-language lists found 4 (the tool found none of these).
11. The index rows and THEORY-MAP lines C169–C177 restate their sections without adding a result or dropping a qualifier. The exceptions are the §8.171 title (confirmed flag) and a "declares" carry-over (F1).
12. Coverage against the nine inventories: no loss of theory. Minor omissions are in §5.
13. Not covered, reported rather than skimmed: S0362–S0368 fixed-string search results, S0616, S0526/S0527/S0529, S0593, S0601, and §8.173–§8.179 flags. See §10.

Process independence: independent in process only. I did not see C's report. I did see the nine window inventories (blind step-1 inventories written for the windows, not another reviewer's verdicts). Independence is not personal independence.

## 2. Findings
Per-finding fields are marked. W = window. "Settlement text" means marked "(Restated at review…)", "(W-nn)" or an R3 note; "draft" means unmarked text.

**F1. (C) "declares" Phase 1A complete; the source recommends it.** Severity: normal.
- Evidence: S0624 L1434–1436 reads "### 2.5 The 'Phase 1A Complete' Declaration Needs to Be Explicit — The author says Phase 1A is 'largely achieved' but does not declare it complete. I recommend: > PHASE 1A STATUS: COMPLETE". (B) is the one that does not declare it; (C) recommends it.
- The filename and title ("an endorsement that declares Phase 1A complete"), index row L179, THEORY-MAP L338, §8.164.1 item 5 ("declares the first phase complete"), the §8.164.2 (C) bullet and the §8.164.3 C4 last bullet all say "declares". The §8.164.2 bullet quotes "PHASE 1A STATUS: COMPLETE" without the source's "I recommend".
- Consequence: "an adviser's status, no act" still holds. The speech act is mis-stated, and the blind inventory (C170 item 14) records "C's is a recommendation".
- Correction: "recommends that Phase 1A be declared complete" in title (filename kept), index, THEORY-MAP and §8.164.1, .2 and C4.
- R3 (`inbound_citations "8.164 C4"`, scratchpad file r3_164c4.txt): THEORY-MAP L338 and index L179 restate it and need the edit. The change-log lines L278–279 are history and unchanged. §8.165 L3, §8.171 L42 and L67, §8.173 L33 and L56, and TODO T8-06 cite it for independence or "the author", so they are unaffected.
- Fields: W C170; S0624; settlement text (title and index) and draft text (claims); in both the reconstruction and the claims; class: home misapplied or source narrowed; role: record of the estate, tag right.

**F2. "What does not hold" entries stronger than their claim.** Severity: normal.
- §8.164.6 #1, "every apparent conflict can be given one type from T1–T7 (L1004)". L1004 says "explicitly typed", not "one type". The body (C2) says "not shown exclusive; T5 open; the goal trivially met by T7". If T7 meets the goal, the stated claim holds trivially.
- §8.164.6 #2, the four formulations "can be combined without first answering which are claims about ownership". The source (S0624 L498–511) says "can potentially be combined" and itself poses the ownership question at L509.
- §8.168.6 #1, "'every kernel-admissible event is reconstructible' is a substantive guarantee without a requirement on what is admissible". S0633 L160–176 says "the guarantee probably needs to be much more precise. Possibly: …". It does not assert a substantive guarantee.
- §8.168.6 #2, "a 'plausible' countermodel refutes an element (L415)". L415 is the third item of a requirement list (A, B, C, D), not a refutation rule.
- §8.171.6 #1, "transitions can be fully recovered by comparing two reconstructed states (L499–504)". S0636 L470–506 reads "Transitions are probably not primitive"; "If that is possible, then …". §8.171 C1 itself notes the conditional ("If that is possible", L504).
- Correction: restate each entry as "not shown / insufficient without X". Where the sources state a hedge, say so.
- R3 (`"8.164 C2"`, `"8.168 C1"`, `"8.171 C1"`): no inbound line quotes these entries; only the index and THEORY-MAP lines restate the claims and carry their qualifiers.
- Fields: W C170, C174 and C177; S0624, S0633 and S0636; settlement text; claims; class: other ("does not hold" stronger than claim, checklist item 11); role: record, tag right.

**F3. §8.164 C4 [Ded], quantifier on condition (1) of (C)'s pass rule.** Severity: normal.
- The book says "(1) is a disjunction: every non-'Yes' structural cell ('Relation', 'Structural', 'Structure', 'Event') has Behavioral 'Yes', so it decides nothing".
- S0624 L808–818: Confidence, Reliability and Metric have Structural "No" and Behavioral "No". They fail (1); (4) already rejects them.
- So (1) decides nothing beyond (4); it does not "decide nothing".
- Correction: "(1) fails only for the three Exclude rows, which (4) already rejects".
- Fields: W C170; S0624; settlement text [Ded]; claims; class: other (derivation, quantifier); role: the [Ded] is tagged "supporting, no sub-type fits" (see F9).
- R3: none beyond the section itself.

**F4. Plain-language items drop qualifiers that the claim bodies keep (Part B "outside").** Severity: normal. Class: dropped qualifier. Draft or settlement text in the "In plain language" lists, not in the reconstruction. Role: not applicable.
- §8.171.1 item 4: "For what the book works out, standing and the evidence grade, that holds: compare their values at two cuts." This drops premises (i)–(iii) (recorded versions, no later recorded loss, fixed or recorded inputs). It also names "the evidence grade" where the claim says "class".
- §8.171.1 item 3: "The book has some of these as fields" drops "for standing only" and "on the authority axis".
- §8.170.1 item 5: "The book has reached the same placement before" drops "in direction".
- §8.168.1 item 2: "The book agrees: it stores no derived value" drops "in direction" and the class exception (U2, §8.171 C1 "a divergence for where the class is computed").
- Correction: restore the qualifier in each plain-language line. R3: the plain-language lines have no inbound citations.

**F5. §8.169: "D holds neither shape" against "D takes the procedural horn".** Severity: normal.
- Header: "D holding neither shape … for standing". Index L184 and THEORY-MAP L343: "which holds neither shape and needs no evidence for standing, D taking the procedural horn for promotion". §8.169.1 item 1: "The book's record holds neither."
- The body says "for promotion along an evidence ladder D reads the condition from entries at a cut, which is the procedural horn: there D takes a horn and accepts its cost".
- The source's Entity horn is exactly "outside the aggregate, grounding invariant procedural, not atomic" (S0634 L29–30).
- So "holds neither shape" is true only of standing. The plain-language line is outside the qualifier; the index and THEORY-MAP place the two statements side by side without reconciling them.
- Correction: "holds neither shape for standing; takes the procedural (Entity) horn for promotion".
- R3 (`"8.169 C1"`): the inbound lines are in §8.172, §8.175, §8.176 and §8.179 (outside my commission) and cite the claim, not these words. I have not edited or judged them.
- Fields: W C175; S0634; settlement text; claims; class: dropped qualifier; role: tagged "supporting/viewpoint" for the mappings of domain concepts, right.

**F6. §8.171 C1, "t_superseded … is CON-0156's sense of superseded, 'stale' in the book (§8.14 C3)".** Severity: normal.
- §8.170 C1 says currentness is "stale, which is relational, against superseded, which is objective (§8.14 C3; CON-0214 (b))". §8.14 C3 separates superseded (about the version), stale (relational) and invalidated.
- §8.171 equates the source's "ceased to be current" with both CON-0156's superseded and the book's stale. That fuses two terms the book keeps apart. It is a homonym check (REVIEWER-NOTE item 11) that fails.
- Correction: say "currentness, 'stale' in the book (§8.14 C3), not CON-0156's superseded and not I-7's link".
- R3 (`"8.171 C1"`): inbound lines are in §8.173, §8.176 and §8.178 (outside); the index and THEORY-MAP restate "stale, relational" only.
- Fields: W C177; S0636; settlement text (W-07); claims; class: a homonym misread; role: tag right.

**F7. Slips.** Severity: low.
- (a) §8.171 L35: "The source leaves the regime under which E_t is compared unstated (.2)." appears twice.
- (b) §8.167 C1 anchors "'This was rejected.' at L544". In S0371, L542 reads "This was rejected." and L544 reads "Why?". The "falsified as a default" anchors L15 and L559 are right.
- (c) §8.169 header: "§8.167 and §8.168 … were not cited (both since settled)". The body L38 cites §8.167 and the References row lists §8.167. Stale text.
- (d) §8.169 L36: an unbalanced `*` ("a CE* mark … (CON-0211, provisional)*") breaks the italic span.
- (e) §8.171 title omits "and conditionally for standing" for regime results (see Part A). Index L186 and THEORY-MAP L345 carry it.
- Correction: delete the duplicate; change L544 to L542; reword the §8.169 header ("cited at review"); balance the span; restore the qualifier in the §8.171 title.
- R3: none for (a)–(d). For (e), titles restate nothing inbound.

**F8. Reconstruction subsections hold book homes or review history (SCOPE §2.1; Rulebook §2 step 1a).** Severity: normal.
- §8.168.2 "Across the source" cites §8.161.2 and §8.143 C1 and compares with S0527 and S0526.
- §8.169.2 contains "(a source defect; W-10)", "[Int: the Professor's reading …]" and "*(The book's reading that S0372 holds two texts is in C1; moved at review, W appendix.)*".
- §8.170.2 L22 contains "(W-08)" and "*(A tension between L330 and L348, recorded in the draft, is withdrawn at review: … W-01.)*".
- §8.171.2 L22 contains "(W-12)" and "*(A tension between L315–318 and L634, … withdrawn at review …)*".
- §8.163.2 final bullet maps to S0601, a source rather than a home, so it is acceptable; it is listed for completeness.
- Also, the Status lines carry "review C17x, W-nn–W-nn; SETTLEMENT.md". The index rows for §8.169–§8.171 carry "4 high", "2 high" and "title restated" counts. These are review administration beyond sources, date, claims and R3 notes.
- Correction: move these lines out of §8.1nn.2 or keep only the source slips.
- Fields: W C173–C177; no source; settlement text; reconstruction subsection; class: other; role: not applicable.

**F9. Role tags (W8).** Severity: normal.
- The [Ded]s about a named design candidate are tagged "supporting, no sub-type fits": §8.164 C4 (gates, matrix, pass rule), §8.168 C1 (the retention sentence and the counterexample requirement), and §8.166 C3 (the six-name removal test and the closing question).
- ROLE-CLASSIFICATION-PROPOSAL §2 orders the criteria: core, then application (the claim's truth depends on one named product, estate component or design candidate), then supporting. These deductions would be false or meaningless for another gate set or guarantee, so criterion 2 gives "application". The "supporting" class has four named sub-types (lens, viewpoint, notation, example) and none fits.
- Same kind, two tags: §8.166 C2's [Ded, in D] ("recorded is not true") is "supporting/example". §8.165 C1's [Ded, in D] is "supporting, no sub-type fits".
- The tags otherwise match the criteria, including "(C)'s status claims, record of the estate", "the Kernel answers, application", and "the plan and gates, record".
- I cannot say whether a general [Ded] about D would be "core"; none of these feeds a settled result.

**F10. §8.165 C2, "nothing to implement … does not hold as a deduction" [Ded].** Severity: normal, low confidence.
- S0626 L106 reads "If the claim is true, there is nothing here to implement … the map yields no work item". L129 and §4 say "a claim of law-conformance is a reason to change nothing", "duplicate existing protection (ES-005.4)".
- The source concerns the map as a proposal. The book's counter, that law is not realisation, supports "work could remain" but not that the map yields a work item.
- The book does grant "agreed in direction" that no new requirement follows. The entry in §8.165.6 #5 ("does not hold … whichever way its law claim turns") says more than the body shows.
- The blind inventory (C171 item 5) records the same hidden premise, so the book's reading is the inventory's. I flag only the strength of the entry.
- Class: home misapplied or source narrowed; role: record, tag right.

**F11. §8.167 C1 [Ded by definition, a sketch].** Severity: low.
- "A countermodel for each" is promised for four grounds. The one model given (two entries citing one source, traceable to it, related in meaning, no clause joining them) covers "related" and "traceable". It does not exhibit "constitutionally required" or "historically coherent".
- The sketch label covers this; I recommend naming the model for each ground or saying "for two of the four".

**F12. An outside author's surname is quoted in §8.166.2 "Tensions within the sources" (S0630 L314).** Severity: low.
- SCOPE §2.4 says outside authors are not reproduced. I do not repeat the name. The quotation is the source's own words.
- Correction: elide to "[an outside author]".

**F13. Known inconsistency carried inside a settled section.** Severity: low (a record, not a defect of this review).
- §8.165 C1: "The book is not consistent about T9-14 … reported at C171, not settled here." Whether the TODO row T9-14 concerns the item or the version an entry bears on is left open. This is for the integration.

## 3. Coverage against the window inventories
I read C169 and C170 whole, C171 L1–70, C172 L1–70 and its later [I] lines, and the [I] lines of C173–C177. In the lines I read, every ranked item is covered, no item is distorted or contradicted, and all omissions below are small.

| Inventory item | Status | Loss of theory |
|---|---|---|
| C169, S0622 items 1–15 (triad, descent, comfortable rule, F011 contradiction, lists A, B, C, slips) | covered, §8.163.2 and C1 | none |
| C169, S0623 items 1–15, and the cross-source point that S0622 update 2 rests on the doubted documents | covered, §8.163.2 "Across the two" and C2 | none |
| C170 item 4 [I]: matrix meant for "every element", Domain Object and Relations (2 of 10 tuple components) have no row | missing | none; the plan is a record |
| C170 item 12 [I]: (C) "fully" agrees yet opens with five "minor clarifications" | missing | none |
| C170 items 1–3, 5–11, 13–15 (maturity, four dimensions, conflict rule and types, gates, evidence classes, settled/not settled, WHY, verdict table) | covered | none |
| C171 S0625 items 1–14 | covered, §8.165 C1 | none |
| C171 S0625 item 15 [I]: "partially settles F013's blocker" beside "recorded, unresolved" | missing | none |
| C171 S0626: item numbers cannot be reconciled (history item 6 against ninth) | missing | none; a source slip relied on by nothing |
| C171 S0626 items 1–13, 15 | covered, C2 | none |
| C171 S0627, S0628 | covered, C2 and C3 | none |
| C172 S0629 [I] internal tensions (X as argument and knower; K as object, relation and carrier) | missing | none |
| C172 S0629, other items | covered | none |
| C172 S0630: the event log is the nearest rival to H≤t | partly covered ("not examined") | none |
| C172 S0630: Q10 operations dropped; Q13 candidates unrowed; nine against six candidates; Context no row; Π_A bypasses H≤t | covered | none |
| C173–C175 inventories, [I] lines read | covered; the pipeline merge, "ratified" non-factive, "fourth independent", the dilemma's premises, the duty argument answered in the file | none |
| C176 [I]: the Nexus example shows currentness yet is called completeness; "an empirical question" label | partly or missing | none |
| C176 [I]: monotone union presupposes no forgetting; K_t against E_t conditioning | covered (W-08) | none |
| C177 [I]: F_t^A never defined | missing | none |
| C177 [I]: Θ with trigger and rationale; t+1 presupposes order | covered | none |

## 4. The reconstruction subsections (task 3)
- Faithfulness: every quoted and anchored passage I re-read in S0622, S0623, S0624, S0625–S0628, S0630, S0632–S0636 and the quoted passages of S0187, S0191, S0361, S0371, S0372, S0364, S0369 and S0321 matches the source. The exceptions are the slips F1 (the omitted "I recommend") and F7(b).
- Free of book homes: not in §8.168.2, §8.169.2, §8.170.2 and §8.171.2; see F8. The others are free of book homes.
- Loss of theory by the form: none found. The omitted "I recommend" in §8.164.2 is the only case where the form changed what the source says (F1).

## 5. THEORY-MAP L337–345 (task 4)
Each line restates its section. None adds a result.
- L338 (C170) carries F1.
- L343 (C175) states "holds neither shape" and "D taking the procedural horn" together (F5).
- L345 (C177) retains "conditionally for standing" and "given recorded versions, no later recorded loss and fixed or recorded inputs, not for trigger or rationale". The index L186 and THEORY-MAP carry the qualifiers the §8.171 title drops.
- Index rows L178–186: no dropped qualifier found, except F1 (row L179) and F5 (row L184).
- Change-log rows L278–286: dates, window numbers and the W-nn lists agree with each section's status line. They add no result.

## 6. Qualifier check
### Part A, flags (65 in total; all `R`, `C` kinds). The tool found 19 qualified claims in §8.163–§8.171 (§8.164 C4 not counted); I add it by hand.

| Flag group (location) | Disposition | Reason |
|---|---|---|
| §8.164 C2: SUMMARY:362 ×2 | not judged | outside commission (summary block 13; D, D2) |
| §8.165 C1: §8.169:30 "in part" | false alarm | a citation of §8.165 C1 ("withdrawal disagreement not shown"); the qualifier is carried |
| §8.165 C1: §8.169:70 (C) | false alarm | cites 8.165 C1 under the qualifier "not shown" |
| §8.165 C2: TM:343 ×2 (L343 is the C175 line) | false alarm | line cites "(§8.165 C1)"; no restatement of the C2 verdicts |
| §8.165 C2: TM:348 | not judged | outside commission (C180 line) |
| §8.166 C2: §8.168:35, §8.170:33 | false alarm | both cite §8.166 C2 and carry "fork candidate not opened" / "in form, given recorded versions" |
| §8.167 C1: TM:349 | not judged | outside commission (C181 line) |
| §8.168 C1: §8.171:34 | false alarm | "in direction"; "agreed for storage, a divergence" carried |
| §8.168 C2: §8.171:1 "conditionally" | **confirmed** | the §8.171 title omits "and conditionally for standing" (F7e) |
| §8.168 C1/C2: §8.173, §8.178 (7 rows) | not judged | outside commission |
| §8.169 C1: TM:353, SUMMARY:367, §8.172:35, §8.179 ×4 (7 rows) | not judged | outside commission (C181–C185) |
| §8.170 C1: TM:345, §8.171:1, §8.171:27, §8.171:31 ×2 | false alarm | TM:345 and §8.171:1 restate different claims; :27 and :31 carry the "for standing only" and "given recorded versions … loss" qualifiers |
| §8.170 C1: TM:347, §8.173 ×6, §8.176:33 | not judged | outside commission |
| §8.171 C1: TM:347, TM:352, SUMMARY:369 ×6, §8.173 ×4, §8.176 ×5, §8.178 ×5 | not judged | outside commission |

- Count: 13 flags lie in my commission, of which 12 are false alarms and 1 is confirmed. The other 52 lie outside it (§8.172–§8.179, SUMMARIES, THEORY-MAP L346–353).
- The tool is lexical; the confirmed flag was a restatement with the key missing.
- Hand-found drops: the four plain-language drops in F4 and the §8.171 title (found also by the tool). The tool did not find the F4 drops.
- The tool's own flags did not point to F1, F5 or F6.

### Part B: claim, body sentences (quoted), inside or outside the header qualifier
Scoped by the claim headers' qualifiers; "in" means inside the qualifier. The 19 tool claims plus §8.164 C4.

| Claim | Body sentences quoted | In/out |
|---|---|---|
| 8.163 C1 | "*Agreed, given L43.*" · "So S2-F011 bears on list A only, through S0187 L683–685" · "*Agreed in direction with a method rule.*" · "*Empty for lists; not for the register* [Int]." · "*Not shown independent* (§8.06 C1, C3)." | in |
| 8.163 C2 | "*Agreed by stamps.*" · "*(a) does not hold as a deduction, on the stated premise*" · "*a record of the estate, not verified.*" · "*Neither shown nor refuted…*" · "*The hypothesis labelled Hyp, agreed in form; one of its two explanations has a rival in the book.*" · "*In direction.*" | in |
| 8.164 C1 | "*Counted once; §8.159.*" · "a second review in the line [Int], not shown independent" · "*Not shown independent.*" | in |
| 8.164 C2 | "*Agreed in direction; no act shown.*" · "*Agreed in form.*" · "*A partial candidate for T8-06 [Int]: contradiction only; the type set still open*" · "*Not shown exclusive; T5 open; the goal trivially met by T7.*" · "*In direction, as a finding vocabulary.*" · "*In direction; the examples not adopted.*" | in |
| 8.164 C3 | "*Compatible only in part: boundary and admission; the lifecycle owner opposed to F009's criterion, open*" · "*Used by the source as admission criteria; not the book's tests.*" · "*A conditional divergence for E7; the rest in direction as provenance.*" | in |
| 8.164 C4 | "*Six of eight hold of an empty core, read over Core members; a trivial case*" · "*Undecided for Time and Epistemic State; rejecting Context and Transition; condition 4 circular; admitting Information.*" · "*(C) states more than (B)… no act shown.*" | in (but F1, F2, F3) |
| 8.165 C1 | "*'Nothing else has asked' not holding, in a near form; agreed that it is open.*" · "*'Incompatible' not shown; input to T8-08, not decided.*" · "Without a version, a link or a clearing act, earlier entries are read for the item as it now is. D's admitted kinds can clear them" · "*Agreed in direction; 'would have prevented' not shown.*" | in |
| 8.165 C2 | "*The dissolution not shown on the quotations; contradicted in the file.*" · "*Agreed that both sides can lie in one place; not shown for v1.1.*" · "Six is a row count, agreed." · "*S0627's 'not recorded' holds on S0609's quotations, not in the file…*" · "*The consequence is drawn, at S0610.*" (verified against S0610 L99–103) · "*T8-07 reached, not decided…*" | in (F10 on strength) |
| 8.165 C3 | "*Agreed in form.*" · "*Named in layer A, the scope open.*" · "*Agreed on the inference; asserted in part.*" · "*In direction; 'already protected' not shown.*" | in |
| 8.166 C1 | "*Agreed that placement is asked; the merger recorded.*" · "*Counterparts for three; context in part; two none.*" · "*Not shown independent.*" | in |
| 8.166 C2 | "*Agreed for item content and world facts only; unenforced in D.*" · "*Input; not decided.*" · "*In form for Req's core.*" · "*In part; the fork not opened.*" | in |
| 8.166 C3 | "*In direction as necessity relative to a stated set; circular only on the three premises.*" · "*Argued for four of six parts; not shown for the event log, the workflow engine or the stack.*" · "*In direction as a preservation question; a conflict only if R is the evaluating theory.*" · "*In form for D's record and Req's core; a hypothesis elsewhere.*" | in |
| 8.167 C1 | "*Agreed with that scope; the summary's table stronger than its text.*" · "*Agreed on the premises.*" · "*A rival, not adopted; its act part in direction; non-factive if adopted [Int].*" · "*Not shown independent; a presumption of shared lineage*" | in (F11) |
| 8.168 C1 | "*A retention constraint; insufficient without a must-do stating what must be admitted.*" · "*In direction as a method; circular for named candidates; C showing non-necessity only if it meets the same requirements.*" | in (F2 on §8.168.6) |
| 8.168 C2 | "*Open, agreed; input to F13a.*" · "*In direction; a divergence for the class (U2) and conditionally for standing (§8.152 C1).*" · "*Not shown independent of S0630; a presumption of shared lineage…*" | in |
| 8.169 C1 | "*The dilemma does not arise for standing in D; for promotion along a ladder D takes the procedural horn; for the material, open outside D.*" · "*Agreed for a dispute as a CE mark… a divergence for a dispute as a suspension*" · "*Reported; 'undercuts' not shown*" | in; **outside** in §8.169.1 item 1: "The book's record holds neither." (F5) |
| 8.170 C1 | "*Agreed within CON-0156's premises.*" · "*Agreed in direction that the senses differ; the non-implication holds wherever the reference is time-indexed…*" · "*In part, on the authority axis, for standing only*" · "*In form for Req's core, given recorded versions, except after a recorded loss; as a kernel guarantee, met trivially without a must-do.*" | in |
| 8.170 C2 | "*Agreed in direction.*" · "*A record.*" · "*Not shown independent; a presumption of shared lineage*" | in; **outside**: §8.170.1 item 5 (F4) |
| 8.171 C1 | "*In form for standing and class at two cuts under (i)–(iii); trigger and rationale not given by the comparison.*" · "*In part, on the authority axis, for standing only (§8.144 C2): g1 has no valid time*" · "*Agreed for storage; a divergence for where the class is computed (U2), and conditionally for standing.*" · "*The argument agreed, for a time two events may share*" | in; **outside**: §8.171.1 items 3 and 4 (F4), and the title (F7e) |
| 8.171 C2 | "*Not shown independent.*" · "*(B) states more than (A).*" | in |

Outside count: 4 plain-language lines (F4) plus the §8.169.1 item 1 line (F5) plus the §8.171 title. No outside sentence in the claim bodies.

## 7. Checklist (REVIEWER-NOTE item 11)

| Item | Result |
|---|---|
| Existing homes missed or qualifier dropped | None missed. The book cites its own homes (§8.06, §8.153 C1, §8.143 C1, §8.161, §8.168 C1, §9.20 Th1–Th3, §9.8.5 M4) with qualifiers. The qualifier drops are F4 and F5. |
| Homonyms | "regime", "boundary", "projection", "mechanism" (S0601 against S0187), "amendment", "withdrawal/retraction (ewdr)", "dispute against contested", "tombstone removal" are handled, matching §8.88 C5, §8.88 C2 (iv) and §9.18.7. F6 is the one misread (superseded against stale). |
| [Ded] premises | §8.163 C1 (descent: "No new evidence" stated), C2 (dates, snapshot), §8.164 C4 (gates; F3), §8.165 C1 and C2, §8.166 C2 and C3, §8.168 C1, §8.169 C1, §8.170 C1 and §8.171 C1: premises stated. One gap: F3. One scope gap: F11. |
| "What does not hold" | F2 (five entries). |
| Lineage | §8.163 C2, §8.164 C1, §8.165 C3, §8.166 C1, §8.168 C2, §8.170 C2 and §8.171 C2 use the settled form "not shown independent; a presumption of shared lineage". No overstatement found. |
| Standing | "settled enough", "ratified", "Phase 1A complete" and "earned the right to freeze" are each kept as an adviser's argument with no act (THEORY-MAP L7). F1 concerns the mis-stated speech act, not the standing. |
| Anchors | About 150 anchors re-read; one wrong (F7b). Quote check tool: 0 not found, 5 found in 3 sections. The tool recognises only anchors in "[S0nnn Lnn]" form. |

## 8. R2 (`--scope 8.163–8.171`)
The in-scope tier-A candidate list is empty. Tier-D rows hit my sections for five words; each is judged below.

| Word | Judgement |
|---|---|
| OBS-2 (first used at §8.163 L29) | not a candidate in scope; glossed in the reconstruction as an "eighth state considered and refused" |
| accompany (§8.167 L41) | ordinary verb; no defect |
| clashe (§8.165 L10) | tool stemming artefact for "clashes"; ordinary word |
| evidence-ladder (§8.169 L49) | used with its home (§8.96 C4); acceptable |
| false-convergence (§8.163 L20) | the source's own term, quoted ("false-convergence mechanism"); defined by its quoted sentence; acceptable |
| glossing (§8.165 L1) | ordinary word; no defect |

R1 (`register_home_check`): 254 rows with a section home, 0 flags. Mechanical checks (references and duplicates): 943 resolved, 0 unresolved, 0 duplicated section or subsection numbers.

## 9. Coverage of sections
- Read in full: §8.163–§8.171 (all nine), index rows L178–186, change-log rows L278–286, THEORY-MAP L337–345.
- Re-checked against the sources: the anchors listed in §4.
- Role tags: checked against ROLE-CLASSIFICATION-PROPOSAL (§2 criteria).

## 10. What I did not cover
- Not re-run: the fixed-string search over S0361–S0368 behind "no identifier marker in S0362–S0368" (§8.163 C2). I confirmed only S0365 L597, L225, L68 and L1844, S0367 L34, S0361 L1086–1102 and L1139, and S0364 L948. The negative search is reported by the book, not shown by me.
- Not opened (allowed but outside my time budget): S0366, S0362, S0363, S0368, S0616, S0526, S0527, S0529, S0593, S0601, S0126, S0202, S0430. The anchors that depend on them are not checked.
- S0613 against S0624 L1–278 byte identity: not compared by me (the instruction forbids `diff`). I checked only that S0613 has 277 newline-terminated lines and no final newline.
- Inventories C171 and C172 beyond L70, C173–C175 and C176–C177: [I] lines only. Whole-inventory coverage is therefore partial for those.
- No source was read for the sections' outside works, and no outside authors are reproduced (F12 aside).

## 11. Files opened and commands run (REVIEWER-NOTE item 8)
All paths below are under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/` unless stated.

**Read tool:**
- `knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/` REVIEWER-NOTE.md, SCOPE.md, COMMISSION-C2.md.
- `knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`.
- The nine section files `BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/08.163-…` to `08.171-…`.
- `knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Inventories (`…/review/CNNN-…/STEP1-INVENTORY-W1.md`): C169 and C170 in full, C171 L1–70, C172 L1–70.

**Bash, reading copy files:**
- `BOOK-UNDER-REVIEW/06-theory/manuscript/chapter_08/08.00-index.md` L178–186.
- `08.99-change-log.md` L278–286.
- `THEORY-MAP.md` L337–345 (and lines 343, 347, 348, 349, 353 by `sed`; `grep -n` of "Window C1…").
- `CONCEPT-REGISTER.tsv` (grep CON-0156, CON-0210, CON-0214 and the header).
- `08.14-…` (grep `^\*\*C3`) and `08.86-…` (grep, `sed` L63–70).
- Inventories C171 and C172 beyond L70, C173–C177 (`sed` and `grep "\[I\]"`).
- `ls` listings (deviation; §0a).

**Bash, tools** (each with `python3 -I`, `--root` the copy, cwd `/tmp`):
- `register_home_check.py --root <copy>`.
- `undefined_terms.py --root <copy> --no-corpus --scope 8.163,…,8.171`.
- `mechanical_checks.py --root <copy> --files <nine section files>`.
- `corpus_quote_check.py <nine section files>`.
- `qualifier_check.py --root <copy> --section 08.163 … 08.171` (a first call with "8.163" failed on the section id and was re-run with "08.163").
- `inbound_citations.py --root <copy> "8.164 C4"`, `"8.164 C2"`, `"8.168 C1"`, `"8.169 C1"`, `"8.171 C1"`, `"8.165 C2"`, `"8.167 C1"`.
- `book_search.py "S0651"` on the copy.

**Bash, corpus reads (allowed list only):** greps of `knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` for S0622–S0630, S0632–S0636, S0187, S0191, S0361, S0366, S0371, S0372, S0321, S0620, S0613, S0609, S0610, S0601, S0593, S0617. `sed`/`grep`/`head` on:
- S0622, S0623 (`reviews/kernel/session2/…`).
- S0624, S0613 (`wc`, `tail`, `od`), S0630, S0633, S0635, S0636, S0620 (grep) (`brainstorming/phase_measure_theory/…`).
- S0625, S0609, S0610, S0617 (grep), S0632, S0634 (`reviews/kernel/session1/…`).
- S0626, S0627, S0628 (`reviews/kernel/session2/…`).
- S0187, S0191 (`brainstorming/…`).
- S0361, S0364, S0365, S0367, S0369, S0371, S0372, S0321 (`brainstorming/kernel/…`).

**Files in 00-access, git history, diffs, SUMMARIES, working chapter files or the working THEORY-MAP/register:** none reached. The working book was never opened (`--root` was the copy for every tool call; the first call of each tool carried `--root`).
