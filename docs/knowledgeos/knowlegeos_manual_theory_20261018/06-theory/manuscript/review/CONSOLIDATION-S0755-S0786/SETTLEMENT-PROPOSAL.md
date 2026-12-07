# Consolidation S0755–S0786: settlement proposal

*2026-12-07, from 17:19Z. Written by the Professor, session nrna1-0d, who took over the settlement from nrna1-67 (handover `a58d32721`) under decision 2026-12-05T20:12:41Z (b).*

*Authority:*
- *the Principal's decisions of 2026-12-07T15:32:19Z (Q1–Q4) and 16:29:53Z (supplementary read);*
- *the Governance Engineer's authorisation of the settlement, given after its I1–I5 check (`c75861271`).*

*Rulebook v1.7 is in force. This is its second consolidation.*

***This is a proposal, not a settlement.*** *Nothing in the working book changes because of it.*
- *Stage-2 edits wait until this proposal is approved.*
- *The edits are then made on the working book in five Parts (§0), one writer at a time.*
- *For each Part, the Governance Engineer writes the RED string and settled-status checks first. It then commissions one independent verifier, on Sonnet. The Part is committed only after the verifier's judgements are resolved.*
- *Where this proposal differs from the decision record, Rulebook v1.7 or the reviewer instructions, those win.*
- *No source was opened for this proposal. No source after S0786 is read at any stage.*

## 0. The Parts

All five Parts edit the working book. They run in this order, one writer at a time. §8 gives each Part's content.

| Part | Scope | Findings (IDs as in the integration) |
|---|---|---|
| **1** | Ch. 0 (all files) and Ch. 1 §1.1–§1.12, with their records: `chapter_00/TODO.md`, the register's CON-0018 basis cell, and the role column for the concepts homed in Ch. 0 and Ch. 1 | A-01–A-21 |
| **2** | Ch. 1 §1.13–§1.17, `01.99-change-log.md` and `chapter_01/TODO.md`, with their copies outside Ch. 1: map L34, L37 and L141; BOOK-OUTLINE L119; the register's CON-0266 location | B-01–B-24 |
| **3** | §8.199–§8.201, their index rows L214–216, map L373–375 and summary L429–431; the C205–C207 window records that receive moved administration; new change-log rows | D, D2 (§8.199–§8.201); INT-01 |
| **4** | §8.202–§8.204, their index rows L217–219, the index note L220 and the index preamble, map L376–378 and summary L432–434; `chapter_08/TODO.md` (T8-16, plus new rows); the C208–C210 window records; new change-log rows | E, E2; G-01–G-06, G-08; E-05 = H = S F2/F2b; INT-02–INT-05 |
| **5** | Lines outside the span and outside Ch. 0–1: the concordance findings, and the R3 copies of Part 1's corrections; then the closing lines (BOOK-OUTLINE L224 marked done; 08.SUMMARY row 17's status; map L603 if a Part 3 or 4 correction reaches it) | H (§8.190 C3; map L391; map L363 and summary L405); S F1, F3, F4, F5; R3 copies of A-01, A-03 and A-07 (Q3) |

**Why five Parts:**
- The previous consolidation used four. This one has 45 rotated-chapter findings against 32 then, and 73 paired-span findings against 37.
- The rotated chapters split by reader, A and B.
- The span splits at the pair boundary, the D/D2 half and the E/E2 half.
- The lines outside the span get their own Part. That keeps each Part's verifier commission to one reviewer's ground, plus the copies of its corrections.

## 1. Counts (from the integration, `940783f25`, sha256 63c3e19e…f221)

| Group | Confirmed | Of which modified | Rejected or not confirmed | Highs |
|---|---|---|---|---|
| Paired span §8.199–§8.204 (D, D2, E, E2) | 73 | E-02 (high → normal), E-17 | D F18, D2-05 rejected; D2-15, D2-16 not confirmed; D F12 not decided | 3 |
| Concordance (G, H, S) | 14 (7 on the span's rows and lines, 7 outside the span) | G-04 | — | 0 |
| Rotated chapters, Ch. 0 and Ch. 1 (A, B) | 45 | B-02, B-03, B-04, B-05 (high → normal each) | — | 3 |
| Integration's own coverage findings | INT-01–INT-05 | — | — | 0 |
| Coverage marks | 65 (58 MISSING, 7 DISTORTED) | — | 14 justifiably excluded | — |

- **Line numbers.** For every file in scope, the working book equals the frozen copy: Ch. 0, Ch. 1, Ch. 2, Ch. 8 and Ch. 9; THEORY-MAP; BOOK-OUTLINE; `08.SUMMARY.md`; the register. I checked this today with `diff -q` and `diff -rq`. The only difference is each chapter's `review/` folder, which the copy leaves out. So the reports' line numbers hold for the working book. Stage 2 re-reads every line before it edits it.
- No finding is critical.

## 2. The six high findings, checked by me on the copy

**D F1, §8.199 C3 against C4: confirmed, high.**
- *C3 (L57 header; L60 body):* "K = K_D + K_V (L265) **in direction with** §8.190 C2's two orders".
- *C4 (L69 header; L72 body):* "K_t = (D^K_t, V^K_t) … **a restatement within the line** of §8.190 C2's two orders … **and of C3's K = K_D + K_V**".
- So one pair structure gets two verdicts against one home. Settling the finding changes a verdict at C3 or at C4. The text is settlement text, which C205's V1 judged faithful (E-06, M-5).
- *Proposed:* one verdict for the pair, with the separating reading named if two are kept. Carry §8.190 C2's "under stated readings". Align the title, index L214, map L373 and summary L429.
- *Not decided here:* which of the two verdicts governs. Stage 2 decides it after reading §8.190 C2's body.

**E E-01, §8.204 C2: confirmed, high.**
- *§8.204 C2 (L38 header; L43 body):* "Knowledge State ≠ Conflict Free State (L1624) **in direction with the contested class** for conflicting evidence on one item".
- *The same bullet (L43):* "the normative conflict is derived 'without changing either factual assertion' (L1618)". So the assertions are compatible.
- *§8.203 (L1, L29, L33, L47, L54):* a conflict between two non-rule assertions, recorded or reported, "has no counterpart in D".
- This is a contradiction between sections.
- *Proposed:* E's wording: "a normative conflict … derived from compatible assertions; its recording has no counterpart in D (§8.203 C1, C3; §8.189 C4)".
- *Same shape elsewhere:* index L219's C5 segment, "coherence … in direction with … the contested class". It is checked in Part 4 against §8.203 C1 and C3 (integration §15).
- *A second "in direction with the contested class" in the same C2 header:* K_t not only accepted assertions (L1361–1410). That is a different item, conflicting evidence on one item, and E-01 does not reach it. Stage 2 confirms that.

**E2 E2-01, §8.202 C2, "the reverse inclusion": confirmed, high.**
- *L38:* "as sets of items the knowledge items lie among the assertions, the reverse inclusion [Ded, from the file's own terms]".
- *The integration verified the source (S0775 L642, L696–702, L832):* "not every Assertion is Knowledge" gives the item inclusion only if "is" is read as prose. On the tuples, K = (A, J, True), neither inclusion follows. The label therefore needs an Int step.
- *Proposed:* "[Ded, from the file's own terms, with an Int step]", with the reading named. Carry it to the copies: §8.204 L1, L48, L50 and L108; index L219; map L378.

**A A-01, §1.9 L51: confirmed, high.**
- *L39:* "(It is a sufficient criterion; …)".
- *L51:* "My criterion answers: **only if** an outcome changes standing … **Ded.**"
- "Only if" states a necessary condition, which the criterion as stated does not give.
- *Proposed:* "if" (sufficient), with A's wording. Its inbound line §2.11 L29 needs a different change (Q3).

**A A-06, §1.11 L11 and L27–31: confirmed, high.**
- *L11:* Method includes "the assessment pipeline", which executes.
- *L27–31:* "a method is a claim of *Constraint* nature … evidence is *Measurement/Observation* nature. No new dimension is needed … **Ded.**"
- Problems:
  - The mapping makes an executing method a knowledge claim.
  - "Observation" is not a nature value (§0.3 L5).
  - The Ded goes beyond its steps.
- Settling it changes the scope of the claim.
- *Proposed:* A's correction: Int, with the executing part named outside the mapping. The exact wording is checked at stage 2 against §0.3 L5.

**B B-01, §1.14 L257: confirmed, high.**
- *L257:* "These checks do not prove the model correct: they show it is **well-defined** and keeps the reserved questions open."
- This contradicts 1.14.1-7 (the operator is sketched), the status box at L210, and §9.7 result 2 ("not yet a function for any setting").
- *Proposed:* B's wording: "they show defined answers for the cases checked", not "well-defined".

## 3. The integration's verdicts I accept, and the reasons I checked

| Finding | Integration | I accept because |
|---|---|---|
| E-02 | modified: high → normal; the reading is S0778 L772's Σ_3, not S0783's | C5's verdict and its home (§8.189 C4) stand; only the record it points to moves (§8.203 C4 → §8.202 C4). The integration verified the S0778 line; I read no source. |
| E-17 | modified: the defect is §8.202.2's omission of KA_5, not T8-16 | the integration's `grep -c` gives 0 hits for KA_5 in §8.202 |
| G-04 | modified: restore E-02's corrected reading | it follows from E-02 |
| B-02 | high → normal | the refusal and verdict hold with E2 added ("follows from none of them alone") |
| B-03 | high → normal | the limit stands at L497 in the same item |
| B-04 | high → normal | the label covers a restriction, and CON-0015 stays INVALID |
| B-05 | high → normal | the counting consequence is the same |
| D F18 | rejected | carried items named by record ID are not homes |
| D2-05 | rejected | E10's status and licence travel with it (H, T19) |
| D2-15, D2-16 | not confirmed; development agenda | D2 did not read §8.137, and neither did the integration. They go to the agenda as home questions (§10). |
| D F12 | not decided; carried | Q2 |

**Conflicts between reviewers:** I accept all eleven resolutions (integration §6). For the role tags this means:
- D2's view is applied for "(no sub-type fits)": re-tag as application, by the criteria order;
- D's view is applied for the Rust sketches: application, not example.

## 4. Verify-first (accepted by the integration on reader evidence)

The integration names many confirmations "on report" (§2, §2c). It verified only A-01, A-06, B-01, B-02, B-03 and B-05 in the rotated chapters, plus the span items it marks "verified". **Every on-report finding is verify-first:** its Part reads the cited copy line, home and (where named) source line before any edit. If the reading does not support the finding, the Part records a non-edit disposition with its reason, and the verifier judges it.

This applies in particular to:
- E-02's "E's wording" and G-04;
- the E-05 group's S F2b quotation;
- D2-07 (S0771 L808, source not re-read);
- the Ch. 0 and Ch. 1 findings A-02–A-05, A-07–A-21, B-04 and B-06–B-24.

## 5. Coverage dispositions (integration §11)

I accept the 65 dispositions: 51 lead to findings and 14 are justifiably excluded.
- **INT-01** (S0766: the fixed ladder against emergent depth) → §8.200 .2 as a source tension (Part 3).
- **INT-02** (S0775's three truth criteria, L651–665, against "cannot access Truth") → §8.202 .2 (Part 4).
- **INT-03** (S0777 single- against multi-valued dimensions, the case overlap, "Unrelated"; S0783 L444's cross-dimension "Consistent") → §8.202 .2, or a C4 bullet where it bears on the claim (Part 4).
- **INT-04** (S0781 version 3, L207–227, which S0782 corrects) → §8.203 C3 (Part 4). The relationship is missed in a claim.
- **INT-05** (minor coverage items) → one new coverage row in `chapter_08/TODO.md`, "Coverage items of S0755–S0786", in the T8-15 form (Part 4).
- **Candidate propositions, unhomed** (E2-05, E-06 C2) → a body bullet at §8.202 C2 and a new TODO row (Part 4).

Stage 2 reads the named source lines (all S0755–S0786, all on the allowed list) for INT-01–INT-04 before writing. The 14 JE rows each rest on a reason the integration states; none cites a settlement record.

## 6. Window administration in sections (D F10 = D2-12; E-13/E-15 = E2-12; D F16; E-14)

Percentages, "(by `diff`)", "withdrawn at settlement (W1-nn)", V1 row counts, K9 figures and back-references move out of §8.199.2–§8.204.2 and the claims. They go to each window's `WINDOW-NOTES.md`, as a marked annotation dated this settlement. Lineage readings in .2 move to Lineage bullets in the claims. This is counted once per section and applied in Parts 3 and 4.

## 7. Access deviations, weighed

- **Readers and integration:** as disclosed (integration §21–§22; handover §3). None involved git history, `00-access/` or a never-list file. The integration checked a sample of four source-based findings and found none resting on a deviation. **Recorded; no finding is set aside.**
- **The previous Professor (nrna1-67):** the seven items of handover §3 are carried as recorded.
- **This Professor (nrna1-0d), up to this proposal:**
  1. Paths were held in shell variables (`C=`, `D=`, `F=`, `W=`), each set to a literal absolute path and used in the same command.
  2. Line contexts were read with `awk index()`.
  3. I compared copy and working book with `diff -q` and `diff -rq` on named folders and files, and filtered the `-rq` output with `grep -v -F`. The pipe was not before `&&`.
  4. `grep -n -E` was used on REPORT-A and REPORT-B to list finding rows.
- **Weight: low.** The Principal receives all deviations in one list from the GE.

## 8. Dispositions by Part

Corrections that touch the same text are applied together at their site (integration §4, §6).

**Part 1: Ch. 0 and Ch. 1 §1.1–§1.12 (A).**
- APPLY:
  - A-01 (high) and A-06 (high);
  - A-02–A-05, A-07–A-10, A-13–A-16 and A-18–A-21, each verify-first;
  - A-10 as relabelled (Src → the file's own test);
  - A-11, the register's CON-0018 basis cell;
  - A-17, `chapter_00/TODO.md` T0-14–T0-16 and T0-18;
  - CON-0186's stale "one reviewer" note (integration §7).
- **Roles (A-12, merged with B's tables 2 and 3):** tag in the register the 16 untagged concepts homed in Ch. 0 and Ch. 1, by the criteria (`ROLE-CLASSIFICATION-PROPOSAL.md`). Each tag gets its reason; the verifier judges each.
- Concept verdicts (integration §7) are recorded in SETTLEMENT.md as reached. No register status changes.

**Part 2: Ch. 1 §1.13–§1.17, change log, TODO (B).**
- APPLY:
  - B-01 (high);
  - B-02–B-05 (normal);
  - B-06–B-24, each verify-first;
  - B-12 (register CON-0266 location);
  - B-16 (map L34, L37, L141);
  - B-22 (TODO T1-51 header);
  - BOOK-OUTLINE L119, CON-0054 "INVALID" (integration §15).
- B-20 moves revision and process tags out of §1.16–§1.17, as in §6.
- B-24 rests on the copy (an unreferenced premise at L123). The correction adds a reference to the book's own record of the model-integrity test, or marks the premise Int. It cites nothing from a starting context.

**Part 3: §8.199–§8.201 (D, D2).**
- APPLY:
  - §8.199: D F1 (high), D F14 = D2-10, D F20 = D2-14, D F9 = D2-18, D F15(a), D F10, D F8, D2-08, D2-09, D2-13, D2-17(b);
  - §8.200: D F11 = D2-03, D F15(b, c), D F2, D F3, D F7, D2-08, D2-11, D2-17(a), INT-01;
  - §8.201: D F5 = D2-01, D F10, D F4, D F6, D F13, D F16, D F19, D2-02, D2-06, D2-07 (verify-first), D2-08.
- Rows and lines: index L214–216; map L373–375; summary L429–431. Block 17's header L423–427 then holds (integration §6). New change-log rows go after L501.
- Window records: C205–C207 `WINDOW-NOTES.md` (§6).
- **D F7's direction** (align the bullet down, or keep it and explain) decides whether §8.204 L28 and L30 need a change (integration §4). Part 3 records the choice, and Part 4 acts on it.

**Part 4: §8.202–§8.204 (E, E2, G), T8-16, new TODO rows.**
- APPLY:
  - §8.202: E2-01 (high), E-04 = E2-02(b), E-06 (C2) = E2-05, E-10 (e3), E-13/E-15, E-03, E-05 group, E-06 (C4), E-09 (L376), E-14, E-17 (as modified), E2-02(a), E2-03, E2-04, E2-06, E2-07, E2-09a, E2-10 (L376), G-01, INT-02, INT-03;
  - §8.203: .6 e5, L377 (E-09 = E2-10), E-13, E-06, E-09 (title; "versions"), E-14, E2-07, E2-09b, G-06, G-08 = S F6, INT-04;
  - §8.204: E-01 (high), E-02 (as modified, with G-04), E-07 = G-03, E-08 (a, b, c), E-11, E-12, E-14, E-16, E-13/E-15, E-10 (.1 item 2), E2-07, E2-08, E2-11(a), G-02, G-05.
- Combined wordings per citation, as integration §6 gives them:
  - "§8.203 C1's [Ded, from the file's own terms, with an Int step]";
  - "§8.203 C4's [Ded, from the file's own terms]";
  - "§8.202 C2's [Ded, from the file's own terms, with an Int step]".
- **D F17 = E2-13:** extend the index note L220 and the preamble to the forward uses of Ch. 9 and Ch. 10.
- Index L219's C5 coherence segment: checked against §8.203 C1 and C3 (E-01's shape). It is changed only if the check finds the same defect.
- TODO: T8-15's misdescription corrected in the three .4 subsections (E2-07); component independence becomes a separate open question. New rows: candidate propositions; INT-05 coverage items. T8-16 gets KA_5's input once §8.202.2 records it.
- Rows and lines: index L217–220; map L376–378; summary L432–434. New change-log rows.
- Window records: C208–C210 `WINDOW-NOTES.md` (§6).

**Part 5: lines outside the span and Ch. 0–1; closing lines.**
- APPLY (verify-first each):
  - H §8.190 C3 (L50, L54), adding CON-0083's provisional status;
  - H map L391, the candidates' status;
  - H map L363 and summary L405, CON-0080's status;
  - S F1 (§8.159 C2 L37), S F3 (§8.107 C1 L50), S F4 (§8.144 .1 item 3), S F5 (§8.22 C9).
- R3 copies of Part 1's corrections, as Q3 decides:
  - A-03 at §8.06 L13 and L82, §8.36 L44, §8.37 L42, §8.41 L72, §8.42 L50, §9.06 L66 and BOOK-OUTLINE L28;
  - A-07 at §9.08 L18;
  - A-01 at §2.11 L29 (a different change, A's wording).
- Closing lines:
  - BOOK-OUTLINE L224, the rotation row, marked done;
  - 08.SUMMARY row 17's status ("reviewed at this consolidation");
  - map L603 (the open-fork line), only if a Part 3 or Part 4 correction reaches it. The integration found D F5's change does not.

**Not applied (any Part):**
- D F18 and D2-05 are rejected.
- D2-15 and D2-16 go to the agenda.
- D F12 waits for Q2.
- G-07 was already repaired (`6b3816d61`).
- B-03's inbound lines at §8.145 and §8.147 are carried, because no one read them.
- §10.2 L30 and L90 (ARCH-INV-1 without "relayed (V3)") are carried to Ch. 10's rotation.

## 9. The qualifier check (integration §8)

| Item | Result |
|---|---|
| Part A | 408 flags, all in the span's sections, rows and lines |
| Confirmed | 5 (map L375 "only"; Part A L248, L326, L415, L423); 403 false alarms |
| Undisposed flags | none |
| Files not parsed | all of Ch. 0 and Ch. 1, including 00.00, 01.00, the two TODO files and 01.99. The tool reads only "**Cn." headers. |
| Hand-found drops | at copies, almost none flagged by the tool (integration §8 list) |

Tool fixes are the Governance Engineer's (carry item 9).

## 10. Settlement verification, developments and the carry list

- **Settlement verification (v1.7 §10):** a lower bound of **11** confirmed defects lies in text that V1 judged faithful: C205 2, C206 1, C207 4, C208 3, C209 1, C210 0. **Two defects were introduced by V1's own exact wording**: C205 .1(6), "S0755 defines Ω", corrected by D F14; and C210 F14, "the earlier version is S0783's", corrected by E-02. Both are reported to the Principal by the GE.
- **Developments:** contested in part (integration §14).
  - Three [Ded]s are corrected: E2-01, D2-06 and E-04.
  - Two home mappings are contested: E-01 and E-02.
  - No new concept.
- **Development agenda**, for the Principal's priorities:
  - T8-12, T8-13 (e), T8-15 and T8-16;
  - C204 §10 point 1, and C209's F12;
  - kernel minimality without a requirement set;
  - D2-15 (Proposition ≠ Assertion for a statement; §8.137 C2 a candidate home);
  - D2-16 (epistemic plurality against §8.190 C4);
  - Zero and Lord as operations, with no home (§8.204 C2);
  - kinds of gap (S0784);
  - the "no counterpart in D" question.
- **Carry list:** a new `review/CARRY-TO-S0787-ONWARD.md`, written after stage 2, with its position from `close_source.py --position`, run read-only. It carries:
  - the integration's §15 rows, as amended by the Parts;
  - the items of §8's "Not applied";
  - the W9 recheck evidence and C208's draft commit (the GE's);
  - the single-reviewer "on report" confirmations that stage 2 did not verify by the time it edited.

## 11. Stage 2, as proposed

**Each Part:**
1. Before the first edit:
   - writes its commission (`STAGE2-PART-n.md`: its findings, its sites and its non-edit dispositions);
   - takes before-copies of every file it will edit, in this session's scratchpad, with sha256;
   - sends both to the GE. The GE writes the RED string and settled-status checks, then commissions the verifier.
2. Verifies each verify-first finding against copy, home and source before editing.
3. Runs R3 (`inbound_citations.py`, with `--root` the **working** book's `06-theory`) on every accepted correction, and gives every output line a disposition. The integration's §4 is the starting list. Where the tool refuses, it falls back to section and concept targets.
4. Writes the change record for every edit (before and after, with the home or source lines read) and every non-edit disposition with its reason.
5. Runs `mechanical_checks.py --files`, `register_home_check.py`, `corpus_quote_check.py` and `claim_copies_check.py` on the changed files.
6. Commits only after the verifier's judgements are resolved and the GE's checks pass against the Part's result.

**Then:**
- SETTLEMENT.md;
- the M1–M6 check (the GE, written first);
- the measurement sheet, with X-7 decided there (Q4);
- the carry list;
- the development agenda;
- the handover;
- the session log;
- stop.

## 12. Questions for the Principal

| Q | Question | My recommendation |
|---|---|---|
| Q1 | Approve the dispositions as proposed: the six highs (§2); the accepted modifications and rejections (§3); verify-first for every on-report finding (§4); the coverage dispositions, INT-01–INT-05 included (§5); the move of administration out of sections (§6); the five Parts (§0, §8)? | Yes. |
| Q2 | D F12: does the W8 approval include `ROLE-CLASSIFICATION-PROPOSAL.md` §3 item 3 (summaries mark roles)? (i) yes: role marks are added to 08.SUMMARY block 17 in Parts 3 and 4; (ii) no: nothing is added, and the item stays carried. | Yours, as a reading of your own approval. If no ruling is given before Part 3, (ii). |
| Q3 | The R3 copies of Part 1's corrections outside the scope: A-03's eight A1 sites (§8.06, §8.36, §8.37, §8.41, §8.42, §9.06, BOOK-OUTLINE L28), A-07's §9.08 L18 and A-01's §2.11 L29. (i) apply in Part 5, verify-first, as R3 copies; (ii) carry to each chapter's rotation. | (i). Rulebook v1.7 §4 brings every copy into line with its corrected home, and leaving them would keep the dropped "recognized" that A-03 and S F3 confirm. §2.11 L29 needs a different change, and Part 5 reads its home first. |
| Q4 | X-7 (and X-1), decided at settlement on the measurement sheet, as decided at 15:32:19Z. C210's 13/28 (46 %) is recorded there. | Yours; no recommendation. The sheet comes after stage 2. |
| Q5 | E-01 (§8.204 C2) states "no counterpart in D" for the recording of a conflict between compatible assertions. C209's F12, which stays open, asks whether §8.203 C4 carries the same. Can E-01 be applied without ruling on F12? | Yes. E-01 rests on §8.203 C1 and C3, which already carry the phrase; it changes nothing at §8.203 C4. |

## 13. K5

- **Findings dispositioned:** 73 paired-span findings, 14 concordance findings, 45 rotated-chapter findings, INT-01–INT-05, and 65 coverage marks.
- **Highs:** six, each checked by me on the copy (§2).
- **Severity lowered:** E-02, B-02, B-03, B-04 and B-05.
- **Rejected:** D F18 and D2-05. **Not confirmed:** D2-15 and D2-16. **Not decided:** D F12 (Q2).
- **Verify-first:** every finding the integration confirmed on report (§4).
- **Qualifier tool:** 5 of 408 flags confirmed; Ch. 0 and Ch. 1 not parsed.
- **Settlement verification:** at least 11 defects in text V1 judged faithful; two defects introduced by V1's own wording.
- **Sources opened for this proposal:** none. 100-source count: 0.
