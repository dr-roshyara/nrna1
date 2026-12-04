# Consolidation S0685–S0723: the Governance Engineer's check of the briefs (G1–G8)

*2026-12-04, the GE (nrna1-b0). Briefs: commit `00b11f64f` (the Professor, nrna1-e6). Check: `check_briefs_g.py` in this folder (`c4e5a5809`), written by the GE before this judgement, independently of the Professor's own pre-check. Rulebook v1.6 governs (v1.7 approved 12:26:51Z, not in force).*

| # | Result | Evidence and judgement |
|---|---|---|
| G1 | **pass** | all 9 commissions carry a "Files you may open" list with the `00-access/` ban; the note bans the working book [V] |
| G2 | **pass** | no test, key, plant, comparison or seeded wording in the folder [V]; no planted-gap test at this consolidation (decision 11:43:59Z) |
| G3 | **pass** | 50 concepts first-homed in Ch. 9 in the register, 50 in SCOPE §2.2, sets equal [V]; none first-homed in §8.188–§8.194 [V]. Scope: Ch. 9 rotated in full (decision 11:30:19Z); the span's sections, rows, map lines; T8-12; the C200 R3 "reassess" lines. [V] since `39e6bfa89` the book outside §8.188–§8.194 changed only in the index rows, change-log rows, `chapter_08/TODO.md` (one row) and THEORY-MAP lines, as SCOPE §2.1 says |
| G4 | **pass** | 14 `../` paths exist; the seven inventories on D's, D2's and the integration's lists; every integration input exists in all seven window folders; role criteria, carry list and handover exist; no file named in a task is missing from its list [V] |
| G5 | **pass, on reading** | the script failed on "S0713": a parser error of the GE's check, reading "S0713's second file" as S0713. [V] S0713 has one allowed file, so its second file is not allowed and rightly never opened. Never-list = S0651–S0684's list + the span's non-allowed S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722 [V]; the span's excluded S0694, S0697–S0700, S0704 equal `EXCLUDED-CORPUS.tsv` [V]; S0913 and S0916 (cited by Ch. 9) are allowed [V] |
| G6 | **pass** | R2 with `--scope`; the D3 check (note item 7) [V] |
| G7 | **pass, on reading** | the note's items 2, 4, 6, 10, 11, 12 differ from S0651–S0684's. Judged: 2 names v1.6 (required); 4 adds R3's one-claim-per-argument (the tool's behaviour, C200); 6 adds numbered reads for line numbers (C200 W1-16); 10 puts Part B before the GE's Part A flags, consistent with v1.6 (Part B authoritative, flags advisory) and keeping the hand check independent of the tool; 11 is the span's checklist (changes per span by practice); 12 states v1.6's Report item 2. None weakens a safeguard |
| G8 | **pass** | D and D2 identical apart from the names; "different model" stated [V]; the model actually used is recorded at dispatch (not verified, as before) |

**The Professor's seven points:** (1) the GE produces `QUALIFIER-PART-A.txt` in the folder, from the frozen copy, before dispatch; (2) confirmed [V], as G3; (3), (4), (5), (6) agreed; (7) `08.SUMMARY.md` row 14's "unchecked until reviewed" is out of scope here; it is not edited before the freeze and goes to this consolidation's settlement as a records item (the integration's carry list, task 14).

**Next:** the frozen copy `BOOK-UNDER-REVIEW/`, equal to the working book at the freeze, built and verified file by file with a sha256 manifest; then Part A. Until then the working book is not edited and nothing is dispatched.

## Freeze, copy and Part A (added after the check)

- **Frozen copy** `BOOK-UNDER-REVIEW/`: 339 files written from the freeze commit `00b11f64f` (`git show`, not the working tree); `check_frozen_copy.py` (`2c1e73fab`, written before the copy) F1–F6 all pass: the exact file set, every file byte-equal to the freeze commit, the working book equal to it, `COPY-MANIFEST.txt` with one sha256 per file. Committed in `e716e66f0`.
- **Qualifier check Part A** `QUALIFIER-PART-A.txt`: the copy's `qualifier_check.py` over the 30 sections in scope (§9.01–§9.23, §8.188–§8.194), on the copy; 27 qualified claims, 559 flags (candidates); provenance in its header.
- **G2 rerun after the freeze:** the script now finds 30 hits, all in `COPY-MANIFEST.txt` (book file names, e.g. "boundary-test", "comparison", "key") and `QUALIFIER-PART-A.txt` (the tool's word "key" and quotations of book text). [V] Each hit is book text or tool vocabulary; none is a test, key or plant signal (no planted-gap test runs). G2 stays a pass, on reading.

## Reports received (added 2026-12-04, after the Professor's commit `1c2386280`)

*Check: `check_reports_received.py` (`b8912446d`), written before this section. This section decides no finding: every finding goes to the integration.*

- **The eight reports** A, B, C, D, D2, E, G, H: each matches its `SHA256-REPORT-*.txt` and opens with its marker [V]; the frozen copy still passes F1–F6 [V]. Models as the dispatch record states (D2 on Sonnet, the rest on the session default); the model actually used is not verified by the GE, as before.
- **Part A's coverage limit (the GE's miss).** `QUALIFIER-PART-A.txt` holds sections for 8 of the 30 sections in scope, and 1 of the 23 Ch. 9 sections (§9.03, 0 flags) [V]. The copy's `qualifier_check.py` parses only C-numbered claims; Ch. 9's results are R-, B-, T- and Q-numbered, so they were not parsed. My record above ("over the 30 sections … 27 qualified claims") stated the run, not this limit; it should have. Consequence: for Ch. 9 the readers' hand Part B is the only qualifier check, which v1.6 already makes authoritative; nothing in v1.6 is broken, but the advisory aid was absent there. Tool fix: added to the open tool fixes (with the row-209 labels and `restatement_search --file`); `inbound_citations.py` likewise refuses R-/B-numbered claims, T-ids and §-subsections (readers fell back to section and concept targets).
- **Access deviations** (as the readers disclosed them; reported, audited at settlement): directory listings of copy folders (B, D, D2, H); one single-match glob (B); a denied wildcard listing (D2); `undefined_terms.py --help` without `--root` (A, D, E); two tool outputs saved by the harness outside D's scratch; D2 read Part A before its Part B. No reader reports opening an item-5 file, `00-access/` or git history. None reached a file outside the readers' lists; the D2 ordering weakens the independence of D2's Part B from the tool, not from D.
- **Findings on records the Professor wrote** (D2-11, D2-12, G-04, F-H1 high) go to the integration; `08.SUMMARY` row 14 untouched, still the settlement's records item.

### Correction (added 2026-12-04, after the integration was dispatched; the text above is not rewritten)

My sentence above, "Ch. 9's results are R-, B-, T- and Q-numbered, so they were not parsed", is inexact; the count and the consequence stand. [V] on the frozen copy: the copy's `qualifier_check.py` parses only "**Cn." claim headers. In Ch. 9 that form holds the claims of §9.01–§9.05, which were parsed; only §9.03 has a qualified header (0 flags). The other 18 of the 23 sections hold their results in other forms: M, O, Q, R, G, E, N, T prefixes, "Result B1" and the like, or headings and tables; none of these was parsed. So the consequence is unchanged: for 18 Ch. 9 sections the readers' hand Part B is the only qualifier check. The integration received my earlier sentence in its dispatch text; the Professor is told of this correction.
