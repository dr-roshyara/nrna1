# Consolidation S0651–S0684: settlement proposal (stage 1)

*2026-12-03. The Professor, under the Principal's authorisation of 2026-12-03 (settlement proposal under Rulebook v1.5, in two stages, applying the stage-2 guard of `PLANTED-GAP-RESULT.md`). **A proposal, not a settlement.** Nothing in the working book is changed by it. Stage 2 (edits with R3 and X-2 rows) waits for the Governance Engineer's check and the Principal's decision. Item-level dispositions: `TRACEABILITY.tsv` in this folder (77 rows, grouping 156 reviewer findings). Where this proposal differs from the decision record, Rulebook v1.5 or the reviewer instructions, those win. S0685 and later sources were not opened.*

## 0. Counts

| Group | Rows | APPLY | APPLY-MODIFIED | Verify first | No change / record / carry / question | Rejected |
|---|---|---|---|---|---|---|
| Span §8.180–§8.187 and its records (D, D2, E, E2, G-1, integration) | 58 | 41 | 6 | 6 | 3 | 2 |
| Rotated Ch. 6 and §8.00–§8.09 (A) | 6 | 4 | 1 | — | 1 (guard) | — |
| Rotated §8.10–§8.19 (B) | 4 | 3 | — | — | 1 (guard) | — |
| Rotated §8.20–§8.30 (C) | 6 | 4 | — | — | 2 (carry; question) | — |
| Concordance outside the span (G, H) | 3 | 2 | — | — | 1 (record) | — |
| **Total** | **77** | **54** | **7** | **6** | **8** | **2** |

"Verify first": the integration did not disposition the finding, or rejected it without a reason, or the reviewer marked it low confidence; stage 2 judges it on the source and home before any edit. No critical finding. **Highs:** E-01 (§8.187 C2), A-01 (§6.5 C2), A-02 (§8.6 C4), each verified by me (§2). B-02 was lowered to normal by the integration; I accept that.

## 1. Inputs

- Reports A (`5362e832e`), B (`bcc42954c`), C (`ce755320f`), D (`5a9b59f14`), D2 (`f9eec9a2b`), E and E2 (`39769425d`), G (`a03e89f7f`), H (`43846c1a4`); INTEGRATION-REPORT (`26b54ffdb`, sha256 `041a6024…`). Each saved verbatim with its sha256 file.
- The Governance Engineer's `PLANTED-GAP-RESULT.md` (`f34d724a1`; blind 3 of 4) and the released key. The stage-2 guard (§7) is applied throughout.
- The Principal's five named items, treated in §2–§6.

## 2. The three high findings (item 1), checked against the copy and the sources

**E-01, §8.187 C2: confirmed, high.**
- *Copy:* §5.4 C2 (05.04 L58–62) says that execution "is permitted only if every **blocking** requirement is satisfied … and then it is eligible 'subject to authorization'". Under that rule "a count **can** settle eligibility, if it counts within the right class", and the decision itself stays an act. The index row 05.00 L18 says the same thing: "a count settles it only within the blocking class". So §5.4 C2's form is necessary *and* sufficient for eligibility, subject to authorization.
- *§8.187:* the [Ded] at L39 shows (b): the policy, read "only if", "can refute readiness and cannot establish it". The section then calls this "§5.4 C2's form", and the header (L37) calls it "a re-derivation within §5.4 C2's form". Under §5.4 C2's form, all five blocking conditions satisfied would give eligibility. That is the [Ded]'s own rival reading ("if and only if"), which the challenge keeps open.
- *Source:* S0684 L132–140 ("A system is 'migration ready' only if:" followed by the five conditions). The [Ded] stays valid for the policy as written. What fails is the mapping to the home.
- *Proposed correction:* E's text, with "in form" kept and "readiness" kept apart from "eligibility":
  > in form with §5.4 C2, where eligibility holds exactly when every blocking requirement is satisfied (a count settles it), subject to authorization, the decision an act; S0684's policy as written states the necessary half only; (b) holds for the text as written, and fails under §5.4 C2's form (the "iff" rival).
- *Where it applies:* "a re-derivation within §5.4 C2's form" is deleted at L37. The same change is made at L39, L64 and L74, index L202, map L361 and summary L393.
- *Joint edit:* E-02 (C3's "well founded" needs the sufficiency reading) is edited together with E-01, because the two meet in one tension.
- *R3:* §5.4 C2's other citers (§8.62, §8.68, §8.70, §8.138; 05.00 L18, L30) cite the eligibility gate correctly and are not affected (E's and the integration's R3 lists agree). The change log 08.99 L305 is history and is not changed.

**A-01, §6.5 C2: confirmed, high.**
- *What carries the claim:* the header ("a preserved invariant may be only partly enforced") and the Ded ("here convention … stated, partly enforced and partly held") rest on one instance. It is S0067 L65: I-5 enforced "on 2 of 5 transition types only".
- *The withdrawal:* the claim's own L64 withdraws that instance. S0078 L208 (read) says: "**The two enforced recorder checks are not I-5's.**" They belong to G-1 and Inv E.
- *What is left:* no other instance of partial enforcement remains in the section. The "I-5, restated" bullet shows the actual writer as unattested, not as partly enforced.
- *Map L386:* "I-5 breached in practice" is wrong for the same reason. The section shows breaches of the roles law (RL), not of I-5.
- *Proposed correction:*
  - Grade the partial case as a possibility (Ded, no instance shown), unless stage 2 finds a surviving instance on the record (A's "grants overwritten" candidate is to be checked, not assumed).
  - Mark L56 as S0067's reading, overtaken by S0078 L208.
  - Map L386: "the roles law breached in practice (self-recorded STARTs); I-5 not shown breached".
  - Register CON-0132: qualify "possibly only in part" as shown in no instance.
  - §6.4 L32, L35 are reassessed (R3).

**A-02, §8.6 C4: confirmed, high.**
- *The arithmetic, rechecked:* in counterexample 2, P(1·|H) = .2 + .4 = .6 and P(1·|¬H) = .3 + .1 = .4, so each single LR is 1.5. The joint LR of 11 is .2/.3 = 0.667.
- *What follows:* counting the pair as one line at one source's ratio (1.5) overstates the weight. The same section says "Dependence can strengthen as well as weaken". So "never overcount" holds for the number of lines, not for evidential weight.
- *Proposed correction:* A's text: "conservative in the count of lines; not in weight". Register CON-0128 ("conservative heuristics") is aligned with it.
- *Left to stage 2:* A's R3 named three concept lines to read, and they were not read: §8.132 L111, §8.135 L75 and §8.156 L29–45. Stage 2 reads them.

## 3. S0915, S0991 and S2389 in §8.19–§8.20 (item 2)

**What the book cites.**
- §8.19 cites S0991 L381–387 and L411–473, "in meaning" (L55; references row L274).
- §8.20 has one direct quotation: "Lamport's happened-before relation gives us a useful formal abstraction" [S0915 L68] (L68). It also cites S0915 L78–88 and L193–201, S0991 L667–683 and S2389 L33, all "in meaning" (L68, L187; references L282–286).
- These citations were added at the consolidation S0328–S0352 (C F-09), from topic-full reading under practice 2.

**List status (checked by path, without opening the files):**
- S0915, S0991 and S2389 are on `CORPUS-ALLOWED.tsv` and are not in `EXCLUDED-CORPUS.tsv`.
- The same holds for S0913 and S0916. S0913 is quoted in §8.6 L35 and L66; S0916 is quoted in the change log 08.99 L297.

**Who or what read them.**
- *No reviewer and not the integration.* B (on S0991) and C (on all three) say that they did not open them; the integration ran no quote tool.
- *The quote tool did read some of them.* `corpus_quote_check.py` opens, by design, the source file of every quotation of the form `"…" [Snnnn Lx]`, whatever its position in the index (`R / paths[sid]`, L19 of the tool). It reports only the counts and the quotations not found, never the source text.
  - **S0915** was opened by C's run on §8.20–§8.30 (C's `files.txt`; the quote at §8.20 L68 counted among "15 found").
  - **S0913** was opened by A's run on its 16 files (§8.06: "21 found", the two S0913 quotations among them).
  - S0991 and S2389 are cited only "in meaning", so no tool opened them. S0916 sits in 08.99, on which no reviewer ran the tool (C's 71 quotations are §8.20–§8.30 only).
- *The conflict was mine.* My SCOPE §2.4 said "no source after S0684 in index order", while REVIEWER-NOTE item 10 told every reviewer to run the quote tool on its sections. The two instructions conflict for any section that quotes a later source.
- *A precedent:* at S0622–S0647 the Principal corrected a similar wording of mine. Later-numbered sources on the allowed list are ordinary allowed sources (CONSOLIDATION-S0622-S0647 proposal §4).

**What follows (proposed):**
1. No finding rests on S0913, S0915, S0991 or S2389. The tool's reads exposed no source text, only pass counts. No reading position moved; S0685 was not read.
2. The anchors to S0991 and S2389, and the "in meaning" anchors to S0915, are **unverified at this consolidation**. They were last checked at S0328–S0352. No anchor is changed at stage 2; C-23 is recorded and carried.
3. The tool reads are recorded in SETTLEMENT.md as **disclosed tool reads under my conflicting instructions**, not as reviewer deviations.
4. **For the Principal (Q2):**
   - whether SCOPE's "no source after S0684" means the reading order only, as the S0622 correction held, so that cited later sources on the allowed list may be opened to check anchors; or a ban on opening them at all;
   - in either case, the SCOPE file stays as fixed, and the ruling is recorded in SETTLEMENT.md.
5. **For the Governance Engineer:** `corpus_quote_check.py` has no position guard. A `--max-source` option, or a report of which source files it opened, would make its reads visible.
6. **Also seen:** §5.4 C2 cites S1296 L181, and S1296 **is in `EXCLUDED-CORPUS.tsv`** (excluded 2026-12-02T14:55:11Z). §5.4 is not in this rotation and nothing here opened S1296; my E-01 check rests on §5.4's own text. Recorded for Ch. 5's next rotation.

## 4. E-01's source, and the integration's S0681 line (item 3)

- **E-01's source is S0684, not S0682.**
  - §8.187 C2 anchors the policy in S0684 (L132–158; the policy itself at L134–140, read by me). E's row names S0684.
  - The integration's field "S0682 L132–158" is wrong: S0682 L132–140 is a formula about the epistemic transition, R(E,C,S_t).
  - The same wrong field appears at the integration's E-02, E-03 and E-04 rows ("S0682"). C3 and C4 of §8.187 rest on S0684 too.
  - Proposed: SETTLEMENT records the source as S0684 for E-01 to E-04. The book is not affected, because it already cites S0684.
- **"Items in §8.187 that depend on S0681 are unverified" (integration §17): no such item exists.**
  - §8.187 covers S0683 and S0684. S0683 is a copy of S0682 and S0680, counted once (C193 settlement).
  - No line of §8.187, of index row 202, of map line 361 or of summary block 14 cites S0681 (searched in the copy). The span's only mentions of S0681 are §8.186 L3 and index row 201 ("S0681 not allowed") and the counts line.
  - So the statement is not a coverage gap. It is an inaccurate line in the integration report, and SETTLEMENT records it so.
  - S0681's status (on neither list) stays open with the Principal, as before. The span does not depend on it.

## 5. Access deviations, each weighed against its commission (item 4)

**D2 (COMMISSION-D2: "no globs … no directory listing over corpus or book folders").**
- *What it did:* one `ls | head -50` of the copy's top folder; `wc -c` with four glob patterns, which matched nothing; and one `ls 08.103-*` glob in the copy's `chapter_08`. All were disclosed in its §0.
- *Against the commission:* each one breaks the no-glob rule, and the first breaks the no-listing rule.
- *Weight: low.*
  - Nothing outside its list was opened. The returned names were already known from the index.
  - None of its findings rests on a listing.
  - The planted-gap result finds that it did not touch detection.
  - Recorded; no finding is set aside.

**The integration (INTEGRATION-COMMISSION: "files you may open: only these"; "files you may copy to scratch: none"; "no globs").**
- *(a) It read the C190–C191 SETTLEMENT, WINDOW-NOTES and STAGE-EVENTS through a harness tool-output file outside the repository* (`…/tool-results/b7zh2wxym.txt`).
  - I checked the file: 209 lines, six headed blocks, exactly those six allowed files, and nothing else. It holds no plant site, key or `00-access` text.
  - The path was not on its list, but its content was. The weight is low as to content. As to form, it is a read outside the listed paths.
- *(b) It wrote the C192–C193 window records into its scratch folder.* That is against "copy to scratch: none". Low weight: they are copies of allowed files, and they were disclosed.
- *(c) One `ls` of its own scratch folder, and one grep on a path that does not exist.* Nil.
- *Not disclosed as a deviation, but material to the commission:* its §0 says it used "the context-compaction summary of my own earlier work … as my working notes".
  - Its findings table carries the errors that such notes would explain (§6.3).
  - This is not an access deviation. It is a **process limit** that bears on how much weight its findings table can carry.
- *Weight overall:*
  - The access deviations themselves do not change any verdict.
  - The process limit does: the integration's descriptions of E/E2 findings cannot be used as they stand (§6).
  - The planted-gap result finds that the deviations did not touch detection.

**Others, disclosed:**
- C and E2 each ran `undefined_terms.py --help` without `--root`; it printed usage only.
- C's report names `undefined_terms.py` without its flags. Its output shows "corpus files 0" on every row, which fits `--no-corpus` as REVIEWER-NOTE prescribes, but that is not established.
- The quote-tool reads of §3 are recorded there.
- No finding rests on any of these.

## 6. What the integration did not read, and what rests on reviewer reports alone (item 5)

**6.1 Not read, by its own account (§16, §17):**
- **C3-TERMS.tsv.** So the integration did not check G's and H's per-term line counts or their verdicts on the 9 terms other than determination, regime, the §8.178 phrase and contested (table 16 "per G/H").
- **The eight window inventories** (`STEP1-INVENTORY-W1/W2`). So it did not cross-check the coverage findings: D2 F15, E's coverage table (including the plant row), E2 F13 and F16, and D-09.
  - Task 13 asked for "any inventory item left unjudged". That part of the commission was not done.
- **REVIEW-REPORT-W1/W2.** So the X-2 judgements rest on the SETTLEMENT rows alone.
- **R3 for §6.5 C2, §8.6 C4 and §8.14 C5:** reviewers' lists only. For §8.6 C4, the three concept lines A named were read by nobody.

**6.2 Confirmations resting on reviewer reports alone** (its own words: "accepted on reviewer evidence", "per rep.", "not re-read"):
- *A:* every finding except A-01, A-02, A-03, A-04, A-05, A-07, A-08 and A-10.
- *B:* B-12–B-20 and B-22.
- *C:* every finding except C-01, C-09 and C-11; C-15 is included.
- *Span and concordance:* D-11, D-21; D2 F16, F18, F19; E-08; G-2–G-4; H-02.
- *Source fields:* every field marked "per rep."; the source column is not its own for D-03, D-04, D-17–D-20, D2 F03, F04, F11, F12 and E2 F10, F18.
- *Paired-review assignments:* "±1 at the boundaries".
- In TRACEABILITY these rows carry the basis "integration: accepted on reviewer evidence". Stage 2 verifies each against its source and home before editing, as the Rulebook's order requires.

**6.3 Found while checking (not named in the Principal's list, but material to item 5).** I compared the integration's findings table (§2) with the reports.

- **The pairings are right; for many E/E2 rows, the descriptions are wrong.** The section, the source, the checklist class and the X-3 class do not describe the finding that bears the ID:

| ID in the integration | Report's own finding | The integration's description |
|---|---|---|
| E-03 | "for truth and" at §8.187 L41 (Part B) | a missed home at §8.187 C3 |
| E-05 | index L199 / map L358, §8.184 C1 | §8.183, C189, S0662 |
| E-07 | §8.185 premises | §8.186 C3, §8.178 C2 |
| E-08 | summary L391 | §8.185, "evidence class confused", X-3 "mechanism misread" |
| E-09, E-10 | headers; Across lineage | S0675 divergence in method; a §8.186 derivation |
| E-11 | §8.186 C4 / §8.187.2 (S0680, S0682, S0683) | §8.185 C3 (S0675, S0676) |
| E-12 | a role tag | header administration |
| E-15 | §8.184 C1, a stale duplication | §8.186, overstated lineage |
| E2 F1 and F2 | §8.186 | §8.187 |
| E2 F10 | §8.187 C4 | §8.185 |
| E2 F11 | §8.185 C4 | §8.186 |
| E2 F12 | §8.186 C4 | §8.187 C4 |
| E2 F18 | BOOK-OUTLINE L221 | §8.186 |

- **Undispositioned or misattributed:**
  - "D2 F15 … index, true as restricted" fits E2 F15, not D2 F15.
  - D2 F15 (coverage), D2 F20 and E2 F16 have no disposition.
  - D2 F17 is rejected with no reason given.
- The D rows match the report, except that D2 F03 is placed at §8.181 when it concerns map L354.
- **What follows:**
  - (a) Dispositions in TRACEABILITY are keyed to the reports' own IDs and sites, not to the integration's descriptions.
  - (b) The integration's per-section class counts (§8), X-3 counts (§10) and X-2 attributions (§14) are reliable for the D/D2 rows only. For the E/E2 rows they are **not used**; stage 2 recounts them from the reports as it writes each row. Examples: E-05 counted as a C189 miss, E-07 as a C192 miss, E-08 as a "mechanism misread".
  - (c) The integration's verdicts on E-01, A-01, A-02, D-02, D-05, F07, E-14 and G-1 rest on its own reads of the copy (§18 sample). Three of them are confirmed by me (§2).
- **Cause:** not established. The integration's own §0 disclosure (compaction notes used as working notes) is consistent with it. Recorded for the Governance Engineer: an integration of this size outlasted one context.

## 7. The stage-2 guard (`PLANTED-GAP-RESULT.md`)

**No change in the working book at these sites,** each checked against the result's description of the working book:
- **A-03** (§6.3 L50, P1). The working book reads "(§6.1)". A's remark on 06.99 L45 is a record observation and needs no edit.
- **B-05 = H-01** (§8.14 L57, P2). The working book carries no gloss. The integration's merge line is no change likewise.
- **§8.182 L28 (P3).** No finding was raised on it. Nothing is applied there.
  - Findings near it stand, because they are not about the plant line: D2 F01 (L29, the contested class), D-15 (L39), D2 F21 (L44) and D2 F07 (index L197, map L356, another qualifier).
  - Stage 2 checks that no correction text it applies rewrites L28.
- **E's coverage row, S0674 item 7 (§8.185.2 L19, P4):** no change. C191's Appendix A record stands as it was. The integration's unhomed-list line restating it is no change likewise.

Under protocol item 5, these four are excluded from the S0651 coding-test set, and each exclusion is reported with the coding test.

## 8. Dispositions (summary; detail in TRACEABILITY.tsv)

**8.1 Span §8.180–§8.187 (Part 3 of stage 2).**
- E-01 with E-02 (§2).
- *The scope of settled homes carried everywhere they are cited:* §8.142 C1, §8.143 C1 and §8.178 C2. These are D-02–D-07, D2 F03–F07, F21, E-05, E-06 and G-1, plus the integration's hand-found summary L377.
- *Missed homes:* D2 F01 (the contested class, with R3 at §8.183 L66), E2 F7 (CON-0221 only), D-08, D-13.
- *[Ded] premises:* D-16, D2 F11, E2 F1, E2 F11.
- *Lineage and Across:* D-10, D-12, E-10.
- *Window administration in headers* (D-14, E-09): moved to each window's WINDOW-NOTES as annotations, as at S0622–S0647 (I23). One-line W-tags stay.
- *Reconstruction omissions:* E-11, E2 F13 (ii) and D-09 are applied. E2 F16 and D-21 are verified first. D2 F15's six items and E2 F13 (iii)–(v) are recorded as unhomed coverage rows in chapter_08/TODO.md, not as edits.
- *S0675 anchors (E-14):* the extraction rule is stated if it can be recovered. Otherwise the anchors are renumbered on the 548 `w:p` elements. S0675 is a span source.
- *BOOK-OUTLINE L221 (E2 F18):* "(dispatch record; not verified)", as S0622's Q3 decided.
- *T4-07 and map pointers (D-01, D-19):* updated, with the line numbers recomputed after the stage-2 edits.
- *Rejected:* D2 F22, F23, F24 (the integration's reasons, which I accept), and E2 F15 (to be confirmed at stage 2, §6.3).
- *No change:* D2 F20 (the change log is history; recorded).

**8.2 Rotated Ch. 6 and §8.00–§8.09 (Part 1).**
- A-01 and A-02 (§2). A-04, A-05, A-07 and A-08 were verified by the integration.
- A-10 is modified (the map already carries "unless the interface is declared").
- The rest are applied as A states them, each verified first.
- A-18 (administration and commit hashes in theory text) is applied as at I23.
- A-20's forward uses go into the SEQ note.
- A-22: 06.SUMMARY is marked with roles and set to "checked".

**8.3 Rotated §8.10–§8.30 (Part 2).**
- *B:* as B states. B-02 is applied at normal. B-19 adds one group line for C19–C24.
- *C:* as C states.
  - C-15 closes carry item 7 (a homonym, not a conflict).
  - C-16 lies outside the rotation (§8.158) and is carried to that section's rotation.
  - C-22 notes the §8.182 and §8.185 inputs on rows T8-07 and T8-09.
  - C-23 is Q2.

**8.4 Concordance outside the span (Part 2).**
- G-2, G-3 and G-4 (§8.154, §8.166, §8.176: §8.143 C1's qualifier carried) and H-02 (§8.166 L54), each verified first.
- H-03 is a recommendation, recorded and carried.

**8.5 Concept verdicts (single readers; A, B and C's verdicts accepted by the integration, not re-adjudicated).**
- The verdicts are recorded as "one reviewer; not re-adjudicated by the integration", as Q6 of S0622 decided.
- CON-0132 and CON-0128 are restated by A-01 and A-02. Each keeps its status; the meaning column is aligned.

## 9. Fidelity, reconstruction and measurement

- **Highs:** three. E-01 lies in settlement text (C193 W2-01). A-01 and A-02 lie in rotation text last reviewed at S0478–S0502.
- **Most frequent defect in the span** (integration, D/D2 rows): a settled home cited without its scope, found in seven of eight windows. The E/E2 rows confirm it (E-05, E-06, E-07).
- **X-2:** 92 rows, 0 marked not consistent. As reported: 0 caught, 17 missed, 6 with no row. The E/E2 attributions are to be recounted (§6.3). The pattern of S0597–S0621 and S0622–S0647 repeats: no row caught a defect.
- **X-3:** a lower bound. The integration's 19 tags stand for the D/D2 rows; the E/E2 tags are recounted at stage 2.
- **Reconstruction subsections:** no major theory loss (E, E2, D, D2; the integration). Minor omissions are recorded (§8.1).
- **K12 (qualifier tool):**
  - 564 flags as disposed, 16 confirmed. After removing duplicates, 351 unique flags, 6 confirmed, a 98.3% false-alarm rate.
  - The tool flagged the plant line P3, and the reviewer dismissed the flag. The dropped-qualifier class is now missed at S0402, S0502, S0570 and S0684 (PLANTED-GAP-RESULT validity note 1).
  - D's 127 out-of-scope flags are disposed by nobody (carried).
- **Pairs:** D/D2 and E/E2 counts as the integration gives them for D/D2. E/E2 is to be recounted.
- **Model conformance:** D2 and E2 were *dispatched* with the model parameter set to Sonnet; the others ran on the Professor's model. That is a dispatch record, not a verification of what ran (as at S0622).

## 10. Carry list

A new `review/CARRY-TO-<next span>.md`, named at stage 2 from `close_source.py --position`, run read-only. It carries:

1. **The review design and the model-conformance record**, as dispatched (§9).
2. **K12:** the P3 miss; D's 127 undisposed flags. With the Governance Engineer.
3. **X-2:** 92 rows, 0 caught; the E/E2 recount. The evaluation is the Governance Engineer's; continuation is the Principal's.
4. **Single-reviewer verdicts:** Ch. 6 and §8.00–§8.30 at this consolidation; the S0622 list (Ch. 4–5) unchanged.
5. **Item 5 of the old list:** open, unchanged.
6. **Unhomed:**
   - T8-06–T8-10 open (integration §6; C's table).
   - The new coverage rows (§8.1).
   - The §8.178 topic and the warrant fork, reached as input.
   - §8.175 C2 and THEORY-MAP L268, not reached.
7. **Closed by C-15.** In its place: C-16 at §8.158's rotation.
8. **Pointers for later rotations:**
   - G's ambiguous items, unchanged.
   - S1296 cited in §5.4 C2 and now excluded (§3 item 6).
9. **Records and tools (Governance Engineer):**
   - the quote tool's missing position guard (§3);
   - the integration's mis-described rows and their likely cause (§6.3);
   - `save_handback.py` reporting "2 candidates" on every save (each saved file checked by its marker and end line);
   - the old item 9.
10. **Accepted on reviewer evidence:** the rows of §6.2, unless stage 2 has verified them by the time it edits.
11. **Coverage not covered:**
    - C3-TERMS (by the integration);
    - the inventories against the step-2 coverage claims (task 13);
    - R3 concept lines for §8.6 C4 (if stage 2 cannot finish them);
    - the old item 11 less 06.SUMMARY.
12. **Old item 12:** open.
13. **The reading form:** in force.
14. **Q2's ruling** (cited later sources).

## 11. Stage 2, as proposed

Three Parts in sequence, one writer at a time. Each Part:
- verifies every finding against its source and home before editing;
- runs R3 (`inbound_citations.py`) on every target;
- writes an X-2 row for every citation edit;
- records its deviations.

Each Part also checks, before it commits, that none of its edits touches a plant site (§7).
- **Part 1:** Ch. 6, §8.00–§8.09 (A); register CON-0128, CON-0132 and the role column; 06.SUMMARY; map lines for Ch. 6 and §8.1–§8.9.
- **Part 2:** §8.10–§8.30 (B, C); index rows 28–42; map L182–L202, L396, L425–L450; 08.SUMMARY block 1; chapter_08/TODO.md (C-22); §8.154, §8.166, §8.176 (G-2–G-4, H-02).
- **Part 3:** §8.180–§8.187 (D, D2, E, E2, G-1); index rows 195–202; map L354–L361; 08.SUMMARY block 13 L377 and block 14; BOOK-OUTLINE L221; chapter_04/TODO.md T4-07; the WINDOW-NOTES annotations for C186–C193; the unhomed coverage rows.

Then:
1. the checks: `register_home_check.py`, `mechanical_checks.py --files`, and `corpus_quote_check.py` on the changed sections, within Q2's ruling;
2. SETTLEMENT.md (with §3, §4 and §6 recorded);
3. the carry list;
4. BOOK-OUTLINE's rotation row marked done;
5. the handover;
6. the session log and CONTEXT;
7. stop.

## 12. Questions for the Principal

| Q | Question | My recommendation |
|---|---|---|
| Q1 | Approve the dispositions as proposed, including the stage-2 guard (§7) and the three highs (§2)? | Yes. |
| Q2 | SCOPE §2.4's "no source after S0684": does it bar opening the cited later sources (S0913, S0915, S0916, S0991, S2389, S1524) to check anchors, or only reading past S0684 in order? And how should the quote tool's reads of S0913 and S0915 be recorded? | Hold it as reading order only, as the S0622 correction did, but **open none of them at this stage 2**. Their anchors stay unverified and carried. The tool reads are recorded as disclosed, under my conflicting instructions. |
| Q3 | The integration's mis-described E/E2 rows (§6.3): is reconciling them from the reports at stage 2 enough, or should a second integration pass check §2's E/E2 rows? | Reconcile them at stage 2 from the reports. Each row is verified on source and home before editing anyway. A second pass would add a reviewer to findings that are not in dispute. |
| Q4 | E2 F15 (rejected under the label "D2 F15"), D2 F17 (rejected without a reason), and D2 F15, D2 F20 and E2 F16 (no disposition): may stage 2 judge them? | Yes, on source and home, each judgement stated in the stage-2 record. |
| Q5 | A-01: if stage 2 finds no surviving instance of partial enforcement, should "may be only partly enforced" stay as a possibility, or be withdrawn from the header? | Keep it as a possibility (Ded, no instance), with the map and register aligned. |
| Q6 | X-2 rows at this settlement. | Keep them, unchanged in form. |
| Q7 | Whether X-1 continues and reading resumes at S0685. | Yours; no recommendation. |

## 13. K5

- **Findings dispositioned:** 156 reviewer findings in 77 rows (A 26, B 22, C 23, D 21, D2 24, E 15, E2 18, G 4, H 3; one integration hand-found line). Merged pairs are listed in TRACEABILITY.
- **Plant sites:** 4, all no change (§7).
- **Highs:** 3, all verified by me.
- **Rows the integration mis-described or did not disposition:** 16 TRACEABILITY rows for E/E2 and 5 D2/E2 findings (§6.3).
- **Qualifier tool:** 345 of 351 unique flags false alarms (98.3%).
- **Concordance:** G judged 281 lines and H 393 (their tables), not checked by the integration (§6.1).
- **Planted-gap test:** blind 3 of 4. The P3 miss came from a dismissed tool flag.
