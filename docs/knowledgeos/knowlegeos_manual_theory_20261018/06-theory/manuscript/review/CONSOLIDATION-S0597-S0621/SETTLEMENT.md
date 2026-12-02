# Consolidation S0597–S0621: settlement

*2026-12-02. The Professor.*

**Inputs:**
- Reports REPORT-A, -B, -C, -C2, -D, -D2, -G, -H and INTEGRATION-REPORT (`ef39c5e7d`; sha256 re-verified at receipt, nine of nine match); CHECK20-SECOND-PART-REPORT (`56bdc734c`).
- PLANTED-GAP-RESULT.md with its stage-2 guard, and the Governance Engineer's reconciliation `00-access/consolidations/S0597-S0621/GE-RECONCILIATION.md` (`74923c3b9`).
- The settlement proposal `00-access/consolidations/S0597-S0621/SETTLEMENT-PROPOSAL.md` (sha256 `d4881d2a…3873`, `d8ffe6716`), SP-PART-1–3 and TRACEABILITY.tsv.
- The stage-2 records `00-access/consolidations/S0597-S0621/STAGE2-PART-1.md`, `-2.md`, `-3.md` (one row per applied correction, R3 output and dispositions, deviations, X-2 rows).

**The Principal, 2026-12-02:** "Settlement proposal S0597–S0621 (SETTLEMENT-PROPOSAL.md sha256 d4881d2a…3873, commit d8ffe6716) approved as proposed, with the Professor's recommendations on Q1–Q9. Stage 2 authorised on the working book: R3 on every accepted correction; the two §8.160 L21 edits (D2-07a, D2-06 (b)) in one change; X-2 rows kept at this settlement. Then the settlement record, the carry list and the handover (pointing to my clarification of 2026-12-02), and stop." After a pause to confirm the authorisation: "Confirmed, continue stage 2. D-4 accepted as applied. D-5: correct §8.160 L33's closing verdict in Part 3 under G-09, with R3 and an X-2 row. Q4 stays open and is carried."

| Proposal §9 | Answer (the Professor's recommendation, approved) |
|---|---|
| Q1 B-20 | CON-0011 re-tagged *supporting (notation)* |
| Q2 | six second VALIDATED verdicts recorded "one reviewer; not re-adjudicated by the integration"; carry item 4 |
| Q3 | T8-07 kept open, restated "unhomed in part" |
| Q4 C2-28 (b) | no recommendation was made: **stays open, carried** (the Principal) |
| Q5 F15 | the bare outside surname at §8.159 L18 replaced by a role |
| Q6 | new unhomed row T8-08 in the Ch. 8 TODO (S0617 L82–84) |
| Q7 | `close_source.py --position` run read-only (state-file checksums equal before and after): position S0621, next S0622, gate 25 of 25; map L512 already matches |
| Q8 | D-02 applied at normal |
| Q9 | X-2 rows kept at this settlement (§6) |

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

Every APPLY and APPLY-MODIFIED row of `TRACEABILITY.tsv` is applied, by three Parts in sequence (one writer at a time). Each changed site carries "*(consolidation S0597–S0621, ID)*" or is named in its file's dated change-log row. Item-level detail is in the stage-2 records.

| Part | Scope | Edits | R3 run before editing | X-2 rows |
|---|---|---|---|---|
| 1 | Ch. 2–3 (A 15, B 23), G 8, H F1–F7, register (56 rows), summaries 02/03, BOOK-OUTLINE L219, carry item 8 | 55 items, 37 files | 26 targets, 650 lines (159 claim and concept lines disposed one by one: 22 corrected, 135 unaffected, 2 reassess, handed on and closed; 491 section-only lines as a class, by phrase search) | 22 |
| 2 | §8.156–§8.159, T8-06, T8-07, idx 171–173, map 330–332, block 12 §8.157–§8.158 | 60 edits (rows; some combine findings) | 355 lines (63 claim lines one by one: 6 corrected, 56 unaffected, 1 reassess, handed on and corrected; concept 64 and section-only 183 as classes) | 30 |
| 3 | §8.160–§8.162, §8.159 L44, T0-03b, T8-08, idx 175–177, map 334–336, block 12 | 62 rows | 8 targets, 83 lines (21 corrected, 14 annotated, 48 unaffected, 0 reassess) + 2 by targeted search | 38 |

**The named items:**
- **Highs:** A-01, A-02, B-01 (Part 1); F1 = C2-01, C2-02 = F21 with F5 (Part 2); D-01 = D2-02, D2-01, D-03 with D2-08 (Part 3).
- **§8.160 L21:** D2-07a and D2-06 (b) in one edit, on the working book's line; "No architecture freeze" (L38) kept.
- **D-5 (§8.160 L33, under G-09):** the closing verdict now reads "traced by the book (S0365 L1777), not by S0617", with R3 and an X-2 row.
- **Lines handed between Parts and closed:** §8.158 L46 (F6); §8.160 L31 ("T8-07, unhomed in part", R3 of C2-02); §8.160 L43 (C2-04's premises carried into the [Ded]); Ch. 0 TODO L28 ("at another level (S0604's sense)", R3 of G-06).
- **Status lines** of §8.156–§8.162 in one form: `Status: **settled** (review C16x, <W-ranges>; review/C16x-…/SETTLEMENT.md).` Anchor notes moved to the C164 WINDOW-NOTES as annotations; the C165 WINDOW-NOTES annotated for F15.
- **Records:** register reviewed and history for the Ch. 2–3 verdicts (no status changed); 02/03.SUMMARY marked checked; BOOK-OUTLINE L219; change-log rows in 01.99 (two) and 08.99 (G/H, four for Part 2, four for Part 3), with annotations on 08.99 L260–267, not rewrites; 02.99 and 03.99 closed (Ch. 2–3 edits logged inline).

**Deviations (all in the stage-2 records; none changes a disposition):**
- Part 1: D-1 (03.SUMMARY counts four statements, not five); D-2 (A-12 at L189 only); D-3 (B-13 and B-02 merged into one header edit); **D-4 (§8.154 L48 without its self-citation: accepted as applied, the Principal)**; D-5 (§8.160 L33, handed to Part 3 and applied there); D-6 (the Edit tool trimmed trailing tabs in six register rows; repaired, three rows by a short guarded script, every row 14 fields, cell diff against HEAD clean).
- Part 2: C2-05's "evidential dependence" dropped (not in §8.06.2 L27); G-11 merged once; C2-29 (c) as a list item; F17's "example" clause not applied (no item named); same-section lines contradicted by an applied correction corrected as R3 consequences (§8.156 C2 header; §8.157 L11 and C1 header; §8.158 L11 and C1 header; idx 171 and map 330); §8.158 .2's older "S0610 (L33–45)" left.
- Part 3: a .4 line pointing to T8-08 (later §8.160 lines shift by one; the pointer check found only REPORT-G.md:48, a review record left as it is, and 08.99 L267, annotated); "§8.143 C1" cited for D-15's qualifier at idx 176 (X-2 row); idx 177 aligned with the restated C1 header; §8.159's edit at L44, not L43; T8-08 states that no home was found, not that the book is silent.

## 2. No change

- **Stage-2 guard:** A-04 (§2.4 L53), G 08.158:45 and the definition part of F7 (§8.158 L45: the derivation part was applied and no likelihood gloss added), §8.159 L28, and P4 at §8.160 L21 (the sentence is in the working book). Checked by diff against HEAD.
- **Rejected:** C2-20, F20, C2-24, G 08.162:9.
- **No change:** A-16 (02.99 closed), G-13, G-16–G-18 (carried), the 14 INVALID Ch. 3 concepts (consistent as restated), D2-15 (b), D2-19 (c), block 12 §8.160 for D2-01, the out-of-scope §8.161 C1 anchor (carried).
- **Open:** Q4 (C2-28 (b)); T8-08's home; the mutability tension recorded unhomed.

## 3. Checks (working book, after the changes)

- `register_home_check.py`: 254 rows with a section home, **0 flags**; every register row has 14 fields.
- `mechanical_checks.py --files` on the 32 changed chapter files: 3,345 references resolved, **2 unresolved**, both history notes the settlement did not touch (01.99 L25 "§1.13.1 C1", as at S0571–S0596; 02.08 L247 "Numbered §2.8.5 until pilot 2"). Duplicate section and subsection numbers: 0.
- `corpus_quote_check.py` on §8.156–§8.162: §8.156 4 found, 0 not found; the others hold no quote in the anchor form. *Limit:* house-form quotes are not checked by this tool (HANDOVER-S0622 §4 item 2).
- Plant lines: by `git diff -U0` against HEAD, §2.4 L53 and §8.159 L28 unchanged; §8.158 L45 changed only by F7's derivation part; §8.160 L21 changed only by D2-07a and D2-06 (b).

## 4. The two dimensions (proposal §5–§8, as settled)

- **Fidelity and correctness:** eight highs corrected; four of the five span highs lay in text a window settlement had edited; the X-2 record caught none of the 8 defects in settlement-edited text (GE-RECONCILIATION §2; possibly more, proposal §4 item 3).
- **Reconstruction and theoretical development:** 21 distinct reconstruction misses (X-3), each corrected; coverage gaps against the inventories corrected section by section; T8-07 restated, "unhomed in part"; the kernel-against-aggregate placement recorded (§8.160.2, T0-03b); T8-08 opened. Completeness is not claimed (proposal §6.5; OQ-1 open).
- **Omission result (P4):** found by the second reader alone, in a coverage table; not carried into a finding by the integration (proposal §7).
- **Qualifier test (P3):** inconclusive; Part A 59/63 false alarms; every confirmed drop found by hand (proposal §8).

## 5. K5

- **Consolidation findings:** 158 distinct findings or partial findings dispositioned (proposal §0): APPLY 109, APPLY-MODIFIED 27, REJECTED 4, NO-CHANGE 15, OPEN 4 (one row double-listed).
- **Paired review (§8.156–§8.162):** both 18, first only 20, second only 29 (integration §4).
- **Rotated chapters (Ch. 2–3):** A 16, B 23.
- **Others:** G judged 601 lines (4 inconsistent, 14 ambiguous); H 7; integration rejected 3.
- **Planted-gap test:** blind 3 of 4 (P1, P2, P4); P3 inconclusive.

## 6. X-2 rows (kept at this settlement, Q9)

90 rows: Part 1 22, all consistent; Part 2 30, 28 consistent, F15 a ruling (no citation), **C2-02 consistent with the source and the four partial homes but only in part for §8.28 C1 / §8.31 C5** (§8.28 says the kernel owns the mechanism; S0361 puts mechanisms outside the kernel: carried); Part 3 38, all consistent, one (D-16's S0620 L408–416) accepted on reviewer evidence. The rows are in the stage-2 records, §5 (Part 1), §4 (Part 2), §5 (Part 3), each with item · cited home or source line · phrase read · judgement of whether the edited text represents the home. *What they show:* that each home was read and judged by the writer of the edit, the same check that missed 7 of 7 at the windows; they are evidence for the Governance Engineer's X-2 evaluation, not a verification.

## 7. Carried

`review/CARRY-TO-S0622-S0646.md`. Reading resumes at S0622 in a fresh session (X-1), on the Principal's approval. The handover is `06-theory/HANDOVER-S0622.md`, updated with this settlement and the Principal's clarification of 2026-12-02.
