# Consolidation S0622–S0647: settlement

*2026-12-02. The Professor.*

**Inputs:**
- Reports REPORT-A, -B, -C, -C2, -D, -D2, -G, -H, INTEGRATION-REPORT (`d16e3472e`) and INTEGRATION-REPORT-ADDENDUM (`42f3f8f22`), each with its sha256 file in this folder.
- The settlement proposal `SETTLEMENT-PROPOSAL.md` with `TRACEABILITY.tsv` (sha256 in `SHA256-SETTLEMENT-PROPOSAL.txt`; proposal `1cf3c610…5c284e`; commit `0567d6547`).
- The stage-2 records `STAGE2-PART-1.md`, `-2.md`, `-3.md` in this folder (one row per applied correction, R3 output and dispositions, deviations, X-2 rows).
- **Inputs added by the Principal's decision:** the spot-check findings B5, B7, C1, C4 and B4 (opening instruction item 4), verified by the Professor against source and home (proposal §3), not given to the reviewers.

**The Principal, 2026-12-02:** "I approve the settlement proposal for S0622–S0647 (0567d6547) as written. Proceed with stage 2, Parts 1–3 in sequence, as in your §11." With answers:

| Q | Answer (the Principal) | Applied |
|---|---|---|
| Q1 A-23 | no rule change now; recorded for the Governance Engineer and carried | carry item 9 |
| Q2 D2-09 | filenames of §8.172 and §8.175 kept; the point recorded | Part 3 §6 |
| Q3 OUT-1 | BOOK-OUTLINE L220: "the second dispatched on a different model (dispatch record; not verified)" | Part 1 |
| Q4 I37 | 146 and 133, recounted at stage 2 | Part 3: recount 146 (S0640, 158 lines, 12 "-duplicate") and 133 (S0639, 144, 11), without `cmp`; one rule throughout |
| Q5 | finding 10 carried to the consolidation whose scope holds §8.104–§8.105; not settled unreviewed | carry item 12 |
| Q6 | Ch. 4–5 concept verdicts recorded "one reviewer; not re-adjudicated by the integration" and carried | Part 1 (33 register rows); carry item 4 |
| Q7 | one Ch. 4 TODO row for map L488, L501, L503 as open pointers | Part 1: T4-07 |
| Q8 | X-2 rows kept, unchanged in form | §6 |
| Q9 | X-1 continues: the next span in a fresh session; reading resumes at S0651 only after this settlement is complete and committed and the handover written | §7 |

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

Three Parts in sequence, one writer at a time. Each finding verified against its source and home before editing; none failed verification. Each changed site carries "*(consolidation S0622–S0647, ID)*" or is named in its file's dated change-log row.

| Part | Commit | Scope | Applied | R3 | X-2 rows |
|---|---|---|---|---|---|
| 1 | `c2885029c` | Ch. 4 (A-01–A-22), Ch. 5 (B-01–B-16), §1.8 L27, register, 04/05.SUMMARY, map Ch. 4–5 lines, BOOK-OUTLINE L39–40 and L220 wording, Ch. 4–5 TODO (T4-06, T4-07, T5-16) | 38 findings + Q3, Q6, Q7 | 20 targets, 163 claim and concept lines (10 corrected, rest unaffected, 0 reassess); 730 section-only lines as a class | 30 |
| 2 | `3f86bb2e8` | §8.163–§8.171 (I1–I22, I24–I31, C-13, F8-168), the I26 group in full (17 lines + 3 reassess, all corrected), I27 at §8.171 L30 and §8.176 L32, index/map/summary rows, spot-check B5, B7, C1, C4, B4, T8-09 | 34 rows + 5 spot-check | 13 targets, 159 claim lines (36 edited, 123 unaffected or true, 0 reassess); 152 concept lines as a class | 31 |
| 3 | `6f6f604ba` | §8.172–§8.179 (I32–I50), I23 across §8.169–§8.179 (history moved to WINDOW-NOTES of C175–C185), index 187–194 and L196, map L346–353, summary rows, G/H outside rows (§8.88, §8.105, §8.106, §8.126, §8.162, index 108/177, map L267, L336), T8-10 | 19 + I23 + 6 outside + TODO | 14 targets, 226 claim, 16 concept, 344 section-only lines; 0 reassess | 34 |

**The named items:**
- **Highs:** I48 (§8.178: "not sufficient for placement [Ded]; whether it is necessary is not shown either way", at L44, title, header, .6, index 193, map L352, summary; §8.176 L39 restated) (Part 3); B-01 (§5.4 C3, §5.1 L61 carry §1.14.1's C1 qualification), B-02 (§5.3 C2's scope premise labelled [Int]; §1.8 L27; CON-0076 marked unverified) (Part 1).
- **I43:** §8.176 L33 reads `"Knowledge time" [S0916 L85]`, read from the source (L85–87) by the Part 3 writer; the quote tool finds it.
- **Spot-check inputs (the Principal's decision):** B5 (§8.159 .2 L20, .3 L27), B7 and C1 (§8.159 .2 L22, with L19), C4 (§8.161 .3 L39), B4 (§8.156 .3 L41; C162 W-05's second site, not applied at C162 and kept at S0597–S0621).
- **I23:** eleven status lines in the house form; drafting history from 8 headers and review history from six .2 subsections appended verbatim to the windows' WINDOW-NOTES.md.
- **Role tags:** I7, I11, I17, I42 re-tagged *application*; B-14's five register tags assigned by the Professor's writer by the criteria, each tag naming its criterion.

**Deviations (all in the stage-2 records; none changes a disposition):**
- Part 1: D-1 (T1-39 L62 corrected with T1-45; A had it unaffected); D-2 (CON-0070's row does not cite §4.2 C3: nothing to correct); D-3 (register cells by a checked script; 14 fields kept, 279 of 279); D-4 (window administration in §5.5–§5.7 L3 left; carried); D-5 (B-14 tags assigned by the writer); D-6 (§4.2 C4 unchanged, already scoped); D-7 (05.SUMMARY role marks from the register); D-8 (B-01's E1-grade sentence kept apart).
- Part 2: D-1 (59 edits by a guarded script, each old string asserted unique, after a dry run); D-2 (I13: the model covers two grounds, not three: "shown for two, a sketch for the other two"); D-3 (all three I26 reassess lines corrected); D-4 (I18 also removed §8.169 L3's drafting history); **D-5 (S0613 and S0620 not reopened by the writer; the lines read by the Professor at the proposal stage were used)**; D-6 (T8-09 wording corrected before commit).
- Part 3: D-1 (guarded script; one batch refused by its guard, nothing written, split and reapplied); D-2 (settlement markers "*Withdrawn at review (W-nn)*" kept); D-3 (§8.175 C2 carries the role tag I42 corrected in C1; not named; carried); D-4 (I49 also at §8.179 .1 item 2); D-5 (I37 also at §8.178 L9, index 193, map L352: 133); D-6 (08.99 L266 history not rewritten); D-7 (D2's "circular unless invariants fixed independently" not found in S0641; T8-10 records it unverified); D-8 (S0916 read at L85–87 only).
- The Professor's own (proposal §9): the SCOPE §2.4 wording and the dispatch note (below); `cmp` in C170 and C180 (window administration).

## 2. No change

- **Rejected:** C-06, C2-F7e, C2-F12, D2-10, C2-F13 (the integration's reasons).
- **Recorded, no edit:** D2-09 (Q2); A-23 (Q1).
- **Carried, unreviewed:** the Professor's finding 10 (Q5).
- **Not opened (item 9 of the opening instruction):** the candidate fork on S0393's removal (§8.175 C2), the topic on the intersection (§8.178), the fork candidate at THEORY-MAP L268. Evidence bearing on them is in proposal §6: S0642 holds both readings (I41); I48 weakens the [Ded] bearing on the topic, and I36 makes §8.173's substrate "compatible, not neutral"; §8.165 C1's T9-14 inconsistency stays reported.

## 3. SCOPE §2.4: correction of wording (the Principal, 2026-12-02)

SCOPE §2.4 wrote the two excluded sets with the ranges "S0648–S1332" and "S1070–S2607". **Those are the spans of the excluded entries' IDs, not the exclusion.** The exclusion is only the files listed in `EXCLUDED-CORPUS.tsv` at the lane root: the unread files of `docs/knowledgeos/reviews/kernel/session1/` and `session2/`, and every file under `docs/knowledgeos/reviews/synthesis/`. Sources numbered inside those spans and not listed (among them S0651, S0889, S0916, S1524) are ordinary allowed sources. SCOPE.md is left as it was fixed before the reviewers started; this paragraph is the correction. The wording, and the dispatch note to the integration that repeated it ("do not open S0916"), were the Professor's. Consequences: reviewer D's read of S0916 L80–95 was within D's commission (not a deviation); the integration opened S0916 L77–89 after the correction and confirmed I43; the Part 3 writer read L85–87 before editing.

## 4. Checks (working book, after the changes)

- `register_home_check.py`: 254 rows with a section home, **0 flags**; 279 rows, 14 fields each.
- `mechanical_checks.py --files`: Part 1 772 references, 1 unresolved (01.99 L25, a history row, as at S0597–S0621); Part 2 2,189, 0 unresolved; Part 3 3,825, 0 unresolved. Duplicate section and subsection numbers: 0.
- `corpus_quote_check.py`: 0 not found in every section checked (§8.156, §8.159, §8.161–§8.179, §8.88, §8.105, §8.106, §8.126). *Limit:* house-form quotes are not checked by the tool; the new house-form quotes were checked by hand by the writers.
- Phrase searches for the replaced wordings (Parts 2 and 3): none left outside change-log history.
- `close_source.py --position` (read-only, before this record): position S0647; next S0651 (S0648–S0650 excluded); gate 25 of 25. With this file the gate counts from S0647.

## 5. The two dimensions

- **Fidelity and correctness:** three highs corrected (I48, B-01, B-02); 53 corrections in the span, 38 in Ch. 4–5, 6 outside the span, 5 spot-check inputs. 17 confirmed defects lay in settlement-edited text; the window X-2 rows caught none (0/11/6). Recurrent: "does not hold" stronger than its body (9), dropped qualifiers (19, none found by the tool), premise-less [Ded] (4), homonyms (3), drafting history in settled headers (I23, re-found after its removal from §8.156–§8.162).
- **Reconstruction and theoretical development:** 12 X-3 reconstruction misses (lower bound), each corrected; two losses through the form (I21, I41) carried into the claims; one book home inside .2 moved out (F8-168); four "source narrowed" cases from the spot-check (one case each; no general deficiency established); T8-07 and T8-08 open; T8-09 and T8-10 opened for reviewers' coverage items. Completeness is not claimed (OQ-1, OQ-2 open).

## 6. X-2 rows (kept at this settlement, Q8)

95 rows: Part 1 30, Part 2 31, Part 3 34; all judged consistent by their writers. They are in the stage-2 records (Part 1 §3, Part 2 §3, Part 3 §4), each with item · cited home or source line · phrase read · judgement. *What they show:* that each home was read and judged by the writer of the edit, the same check that caught 0 of 17 at the windows of this span; they are evidence for the Governance Engineer's X-2 evaluation, not a verification.

## 7. K5

- **Findings dispositioned:** 110 rows (proposal §0): APPLY 89, APPLY-MODIFIED 13, questions 3, rejected 5; all APPLY and APPLY-MODIFIED rows applied.
- **Paired review (§8.163–§8.179):** C/C2 10 both, 7 C only, 15 C2 only; D/D2 4, 10, 4; others 8 (integration §2).
- **Qualifier tool:** 112 of 115 unique flags false alarms.
- **Model conformance:** C2 and D2 dispatched on a different model (Sonnet); the others on the Professor's model; dispatch record, not verified.
- **Rotated chapters:** A 22 applied + 1 question; B 16 applied.

## 8. Carried

`review/CARRY-TO-S0651-ONWARD.md`. X-1 continues (Q9): reading resumes at S0651 in a fresh Professor session, after this settlement is committed and the handover `06-theory/HANDOVER-S0651.md` is written.
