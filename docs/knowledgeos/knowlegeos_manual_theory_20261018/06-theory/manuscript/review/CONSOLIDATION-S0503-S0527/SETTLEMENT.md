# Consolidation S0503–S0527: settlement

*2026-11-30. The Professor. Inputs: REPORT-A to REPORT-H and INTEGRATION-REPORT (with their SHA256 files); the settlement proposal `00-access/consolidations/S0503-S0527/SETTLEMENT-PROPOSAL.md` (`43fc27b24`). **The Principal, 2026-11-30:** "Settlement proposal 43fc27b24 approved." Role tags by rule (A), the W8 criteria in their order; Q-1 yes; Q-2 yes (CON-0269, CON-0270, PROVISIONAL); K8: the check tools stop on --help. Applied in the order of the proposal's §6.*

## 1. Applied
- **Ch. 9 (rotation):** C-01 (high; §9.23 origin's independence open under (b), M-forge breaking AoT there, title restated, T9-26) with its restatements (09.00, §9.22, THEORY-MAP L506, §8.139 L52/L66, RESEARCH-PURPOSE); C-04 (D-5 recorded as decided 2026-11-29, not a general exception; §9.20 L48, §9.22, 09.00, TODO, RESEARCH-PURPOSE, THEORY-MAP L505); C-03 (§9.18.7 scoped to CE*'s values; T9-25 resolved; 08.117, 10.03 "no CE* value"); C-02 (§9.18 L151, L273: g1 placed in the kernel, U2; stale uses at §8.52, 08.00, 08.92, THEORY-MAP L267); C-05–C-09; C-12 (09.SUMMARY, block 4 added); A-01–A-18 and B-02–B-15 as confirmed; I-01, I-02, I-04; TODO T9-22 status, T9-27, T9-28.
- **Ch. 8 (§8.136–§8.143):** D-01–D-18 (D-01 normal, role application; D-08, D-09 as modified; D-13 as a note); the restated ledger rows (§8.137 L4, L5 split, L8, L12; §8.138 L2, L7, L15; §8.139 L5); E-01 (high) –E-13, E-14 as a note; **rule (A)**: the mappings of named design candidates retagged application at §8.137 C1 (strength), §8.140 C1, §8.141 C1, C2, §8.142 C1, C3; §8.136, §8.137 otherwise and §8.143 unchanged.
- **Carry item 4 and the concordance:** notes A1–A6, T01 (also §8.133 L85, F-04), T06, T10 (extended to §8.128 L107), "security", "warrant"; T07 no change; F-01–F-08; G's §8.110 L42 correction and its ambiguous-use notes; H's notes including §8.70 L60; A-01 at §8.128 L68 and §8.131 L132; A-14 at §8.01 L5.
- **Register:** A-02 (CON-0114, 0116, 0118 as stated/restated); Q-2: CON-0269, CON-0270 (PROVISIONAL); Q-1: CON-0271–CON-0278 with the integration's verdicts (A_T's basis split: CON-0276 PROVISIONAL with origin open; CON-0277 "witnessed by M-forge" INVALID); A-11, A-12 (a)–(c), B-04, B-14; statuses named by the integration: CON-0117, 0191, 0261 VALIDATED (home tags updated); roles for the confirmed non-INVALID Ch. 9 rows; the 13 INVALID rows blank. The new rows are tagged on their home headings (no line added).
- **Map, outline, summaries:** THEORY-MAP L492 (E-09), L310 (D-14), L304 and the warrant note; BOOK-OUTLINE L216 done; 08.SUMMARY block 9 role marks and two statements (E-08).
- **K8:** `undefined_terms.py`, `mechanical_checks.py`, `register_home_check.py`, `inbound_citations.py`, `book_search.py`, `term_concordance.py`, `corpus_quote_check.py` print their usage and exit 0 on `-h`/`--help` without running (each tested).

**Not applied:** G Part 3 (rejected by the integration). Status changes for CON-0170, 0183, 0189, 0190 (one reviewer's verdict; carried).

## 2. Checks (on the working book, after the changes)
- `mechanical_checks.py --files` (61 changed chapter files): exit 0; unresolved references 14, against 15 in the frozen copy on the same files (none added); duplicate section numbers 0.
- `register_home_check.py`: 254 rows with a section home, **0 flags** (13 flags at the first run, from the new rows and status changes; fixed by home tags).
- `undefined_terms.py --no-corpus --scope 08.136-08.143,09`: tier A unchanged against the frozen copy (SE-3, TURN8, pre-existing); one new tier-D word, "done-criteria", glossed where it is used (C-09).
- R3, `inbound_citations.py` on §8.137 C1, §8.139 C1, C2, §8.140 C1, §8.141 C1, C2, §8.142 C1, §9.23, §9.18.7: claim-level citers unaffected (as the reviewers listed); no remaining statement of origin's independence outside history rows.
- Line shifts: §8.135 (+1 from old L147), §8.137 (+1 at L74, +1 at L92), §8.139 (+1 at L123), §8.142 (+1 at L101); no pointer outside review folders cites a line past these points. Ch. 9 files keep their line counts.

## 3. Carried
`review/CARRY-TO-S0528-S0552.md` (items 1–9), including the Principal's L-3 (b) on the review design from S0528–S0552.

## 4. Correction after the settlement (2026-11-30, at C150's first close)
`close_source.py` refused to log S0528 on two settlement defects, which the settlement's checks did not cover:
- six status tags outside the home sections still read "provisional" for CON-0191 and CON-0261 (§8.51 L38; §10.1 L54 (two), L67; §10.2 L83, L84): now "validated";
- CON-0271–CON-0278 had TODO item IDs (T9-17, T9-03, …) in `idea_ids`, which the tool reads as a theory-turn review; set to `CONS-S0503-S0527`, with the TODO item moved to `follow_up`.

The tool then passed, and `register_home_check.py` still gives 0 flags. Lesson: run `close_source.py`'s tag check (or a dry run) in the settlement's checks.
