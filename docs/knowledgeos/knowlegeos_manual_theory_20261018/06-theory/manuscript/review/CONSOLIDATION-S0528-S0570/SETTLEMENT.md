# Consolidation S0528–S0570: settlement

*2026-12-01. The Professor. Inputs: REPORT-A, -B, -C, -C2, -D, -D2, -G, -H and INTEGRATION-REPORT (sha256 in this folder); PLANTED-GAP-RESULT.md (the Governance Engineer, `a57582e7c`); the settlement proposal `00-access/consolidations/S0528-S0570/SETTLEMENT-PROPOSAL.md` (`2040481bf`). **The Principal, 2026-12-01:** "Settlement proposal S0528–S0570 (2040481bf) approved, with the stage-2 guard as written", with conditions (1) the pilot labels removed from the section headers of §8.146–§8.150, not explained; (2) C2-05: the stale marker deleted, no review-history note; (3) the integration's five rejections listed here as no change; D-1 apply; D-2 last rotation's practice; D-3 recorded by the Governance Engineer (`98bca7f21`); D-4 the Governance Engineer designs a qualifier check; D-5 evidence for Rulebook v1.5, L-3 (b) unchanged. Stage 2 applied at `e112c4387`.*

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

- **Ch. 10 (rotation, the third cycle):** A-01 (high; CON-0221 split, its status form a row C invariant; §10.5 L185 aligned), A-02 (carry item 7), A-03, A-04, A-06–A-12 (T10-19 closed; 10.99 row for S0503–S0527); B-01 (high; D_S), B-02 (high; §9.21 and Question O (c) in PL-6, PL-8, PL-9, PL-13, the prior-work and traceability rows), B-03–B-10 (the area "D" renamed "Del"; "§10.3.3 row X" qualified; R6 counted apart, 22 in force, 11 conditional; A, W → N listed as excluded; 10.SUMMARY role marks and the PL split); I-01 (CON-0191 shown VALIDATED in §10.5); the unlabelled forward use at §10.3 L343.
- **Ch. 8 §8.144–§8.150:** every correction of the proposal's §1 table, including the coordinated high C2-02 with G-C3 and C-05 (§8.145 C3 and §8.146 C1: agreed with A1; no grant named, so in part against Q1's authorization; a strict ladder adds a condition CE*'s sufficiency lacks, consistent with A1); D-11 split (S0568's candidate formal architecture, application); §8.35 C1 (b) restored at §8.148 C2 (open point 3); the lineage readings moved from the reconstructions to the claims (§8.147, §8.148, §8.149). **Condition (1):** "(the efficiency pilot, S-1)" and "(pilot E-2)" removed from §8.146–§8.150; the drafting-history sentences (§8.147–§8.149) and the gate count (§8.150) removed. **Condition (2):** "; to be reviewed" deleted at §8.144 L111, no note.
- **Ch. 8 other sections and carried items:** H item 2 (index rows 8.126, 8.127, 8.130, 8.131, 8.134, 8.135, 8.136); H item 3 (a) (§8.132 L87, §8.134 L24) and (b) (role splits at §8.132 C1, C2, §8.133 C1, C2, C3, §8.134 C2); H item 4 with D-1 (T07 §8.124 L86; T10 §8.128 L70, L107, §8.130 L116; T06 residue §8.130 L82; "security" §8.126 L34, index L141, 08.SUMMARY L179, THEORY-MAP L300; "warrant" THEORY-MAP L526).
- **Ch. 9:** G-C2 (§9.8 L79); H item 10 (§9.23 title, L14, L59; 09.00 row 9.23; 09.SUMMARY block 4; THEORY-MAP turn-3 line; CON-0276's meaning).
- **Register:** CON-0276 meaning, reviewed and history columns. No status change; no row homed in scope.
- **Map, outline, summaries:** THEORY-MAP L318, L320, L321, L496, L497, L499 (position: settled; gate 0 of 25; next S0571), L300, L513, L526; BOOK-OUTLINE L217 done; 08.SUMMARY block 10 and L179; 10.SUMMARY.
- **Dated rows:** 08.99, 09.99, 10.99 (two rows in 10.99, A-12's and this settlement's).

## 2. No change

- **Plants (the stage-2 guard):** A-05 (§10.2 L50 reads "§10.1"), G-C1 (§10.5 L291 reads "withdrawals and restorations counted only from holders"), D-01 = D2-01 (§8.148 L52 of the copy, now L54, reads "stays open"); nothing applied for §8.144 L96 (P3, "exist only for Q1's values", unchanged). Integration lines restating them: no change.
- **The integration's five rejections (condition 3):**
  1. C2-17 (b), §8.146 L30: recording S0557's internal tension on its own terms is within the reconstruction's remit;
  2. C2-07 for §8.146 L3: a pointer to the window folder and the book-wide status line, not administration beyond the permitted set;
  3. C2-11 (d): a reviewer judgement about the source, not a book defect;
  4. C-11, the L92 part (§8.145 L92): a fictional example placeholder, not a person;
  5. G's "drift" at 10.99 L23 against §10.5 L291: the renames are scoped by sense; the class vocabulary is unaffected.
- **Index rows 8.128, 8.133, 8.137, 8.139** (H item 2, "items left out"): an index row may abridge; no qualifier altered.

## 3. Checks (on the working book, after the changes)

- `register_home_check.py`: 254 rows with a section home, **0 flags**.
- `undefined_terms.py --no-corpus` on 08.124, 08.126, 08.128, 08.130, 08.132–08.134, 08.144–08.150, 09.08, 09.23, 10.01–10.05: tier A/B/C 39, identical to the frozen copy; new tier D only "exclude", "social-reality", "whole-entry" (ordinary or §9.21's own term).
- `mechanical_checks.py --files` on the 27 changed chapter files: **0 unresolved** (the copy: 1, the plant "§10.11"); duplicate section numbers 0.
- `corpus_quote_check.py` on §8.144–§8.150: 28, 30, 20, 15, 14 found, 0 not found (§8.144, §8.145 use the "(Lnn)" form; carried, item 3).
- The read-log tag check (`close_source.py`'s logic, via `window_checks.py`): no problem.
- **Line shifts:** lines inserted in §8.144 (from L99), §8.146 (L57), §8.147 (L38), §8.148 (L32), §8.149 (L70), §8.150 (L39), §10.3 (L125). Pointers past them were searched across the book: the live ones (my own new notes in §10.2, §10.3 and TODO, and 08.99's guard row) were corrected; the rest are dated change-log rows, history, kept. §10.4 was edited without a line shift.

## 4. The five open points (answered in the proposal, approved)

1. Untraced W-numbers: administrative or deletion dispositions in each window's SETTLEMENT.md; no finding lost; no change.
2. S0568's role: split (applied).
3. §8.35: the citation restored at §8.148 C2 (applied).
4. Ch. 10's text: not re-tagged; summary marked (D-2).
5. §8.132–§8.135 role re-tags: applied for the objects H named; no sweep (carried, item 4).

## 5. K5

- **§8.144–§8.150:** window reviews found 132 (27, 20, 13, 20, 20, 19, 13); the consolidation about 55 confirmed (plants excluded), none also raised at a window review. Paired review (L-3 (b)), confirmed findings both/first/second: §8.144 4/2/4, §8.145 1/2/2, §8.146 2/4/1, §8.147 4/2/4, §8.148 7/2/2, §8.149 5/1/1, §8.150 4/5/3, span 0/2/2. Recorded as evidence for Rulebook v1.5 (D-5).
- **Rotated chapter (Ch. 10):** A 11, B 10, the integration 2, all at the consolidation; plus G-C2 (Ch. 9) and H's carried items.
- **Planted-gap test:** blind 3 of 4; tools 2 of 2; judgement 1 of 2 (P3 missed by both paired readers and the integration).

## 6. Carried

`review/CARRY-TO-S0571-S0595.md` (items 1–6). Reading resumes at S0571 in a fresh session, on the Principal's approval.
