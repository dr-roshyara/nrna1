# Consolidation S0724–S0754: settlement

*2026-12-05. The Professor (session nrna1-81). Rulebook v1.7, its first consolidation; v1.7 §6.5 (settlement verification, one verifier per stage-2 Part, on Sonnet) and §10. A planted-gap test ran on a frozen copy; stage 2 was made on the working book in four Parts, one writer, each Part committed only after its verifier's judgements were resolved and the Governance Engineer's string check, written RED first, passed. No source after S0754 was opened by the Professor (§3).*

**Inputs:**
- Reports REPORT-A, -B, -D, -D2, -G, -H (commits `0e9f0d248`, `e64eedbae`, `27cc1fc65`, `6a724a354`, `da014c5d9`) and INTEGRATION-REPORT (`a69c11661`, sha256 `47ce4aa1…`), each verified by the Governance Engineer (sha256 and marker).
- The planted-gap answer key, copy manifest and result, released by the Governance Engineer (`372114765`); the Professor did not open the answer key.
- The settlement proposal `SETTLEMENT-PROPOSAL.md` (this folder).
- The stage-2 records `STAGE2-PART-1.md` to `STAGE2-PART-4.md` and the verifier reports `VERIFIER-REPORT-PART-1.md` to `VERIFIER-REPORT-PART-4.md`, with their commissions.
- The dispatch record `CONSOLIDATION-S0724-S0754-DISPATCH-RECORD.md` (models requested, times, harness usage).

**The Principal's decisions (the answers verbatim, as relayed by the Governance Engineer):**
- **2026-12-05T07:39:54Z:** the authorisation of the commission, which runs the consolidation through settlement (BOOK-OUTLINE L223).
- **2026-12-05T13:39:11Z** (record `50138fe99`): Q1 "Approve as proposed (Recommended)"; Q2 "(i) Corrections of record (Recommended)".
- **2026-12-05T16:11:59Z** (record `74fba5d82`): on STAGE2-PART-2 §8.3 item 5 (whether the A-04 insertions must also carry the home's derivation note): "Leave as is (Recommended)".
- **2026-12-05T16:57:59Z** (record `9441bc72d`): on STAGE2-PART-3 §8.3 P-1 (§8.197 L61, S-26's reassessment): "Add to Part 4 (Recommended)".
- **2026-12-05T17:32:21Z** (record `8e23f0df8`): on STAGE2-PART-4 §8.3 P-1 (the form of E20's record): "New row, keep history (Recommended)"; on R-d to R-g: "Adopt them (Recommended)".

| Q | Answer | Applied |
|---|---|---|
| Q1 | dispositions approved as proposed: the four highs, the rejections and severity changes, the plant-site no-changes, the coverage dispositions with the two corrections of support, the VERIFY-FIRST rows, the four Parts | Parts 1–4 |
| Q2 | (i): S-09 and S-10 applied as corrections of record (a new change-log row naming the fault; the old row kept as history); C204 §10 point 1 stays open on the substance | Part 4 (08.99 L483, L484) |
| Part 2 §8.3 item 5 | the A-04 insertions stand as verified, with no further edit; the derivation stays at its home, §10.3 L320 | Part 2 §8.5 |
| Part 3 P-1 | §8.197 L61 added to Part 4 as one more site under the same verifier cycle | Part 4 (E15, then W4) |
| Part 4 P-1 | E20's second segment in a new 08.99 row for §8.198 L21 and in W7; 08.99 L475 and STAGE2-PART-4 §1 E20 kept as history | Part 4 §8.5 |
| Part 4 R-d to R-g | adopted in the verifier's wording (W2, W3, W6, W10), unverified for fidelity | Part 4 §8.5 |
| Q3 | X-1, the X-7 measures at this baseline, and reading at S0755 under Rulebook v1.7: with the Principal; the Governance Engineer asks it after its measurement sheet | §10 |

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

Four Parts in sequence, one writer (the Professor), each with one verifier on Sonnet commissioned by the Governance Engineer, and a string check the Governance Engineer wrote RED before the fixes were applied. Every edit is in place within one line (no cited line moved), except the rows appended to change logs and to `chapter_08/TODO.md` (T8-15), which each record names. Changed sites carry "*(consolidation S0724–S0754, …)*" with their finding ID, or are named in their change-log rows.

| Part | Commit | Scope | Verifier (report commit) | Verifier's result | Resolved |
|---|---|---|---|---|---|
| 1 | `b0edb3e3b` | Ch. 10 §10.00–§10.03 and records (A; R-01–R-12, R-27); index row 10.2; map L131, L549, L550, L552; §0.9 L6; chapter_10/TODO | `94e0bf851` | 33 edits: 24 faithful, 9 in part, 0 not faithful | V1–V27 in the verifier's wording, with the placements its §8.1 records (V7, V13); the GE's string check PASS (`11ee0d07a`, `1efc2ac2f`) |
| 2 | `cc6ce1c1b` | Ch. 10 §10.04–§10.05, 10.SUMMARY (B; R-13–R-31); index rows L10–L11; map L553; the routed A-04 items | `f20d8f923` | 51 edits: 45 faithful, 6 in part, 0 not faithful; 13 VERIFY-FIRST defects exist | W1–W13 in the verifier's wording; item 5 answered 16:11:59Z; string check PASS (`fccf05c32`) |
| 3 | `5d3a7c074` | §8.195–§8.196; index L210; 08.SUMMARY L417; map L369; chapter_08/TODO T8-15; 08.99 rows; C201, C202 WINDOW-NOTES | `545efabb4` | 59 edits: 56 faithful, 3 in part, 0 not faithful | W1–W18 in the verifier's wording (W12–W17 by N-1 option (ii)); P-1 answered 16:57:59Z; string check PASS (`5228e2db3`) |
| 4 | `5369a271a` | §8.197–§8.198, §8.143 L49 (S-35), index L203 (S-34), L212, L213; 08.SUMMARY L26, L419, L420; map L371, L372; 08.99 L455–L495; C203, C204 WINDOW-NOTES | `eb62c7c08` | 41 edits: 33 faithful, 8 in part, 0 not faithful; 6 of 8 dispositions supported | W1–W13 in the verifier's wording; P-1 and R-d–R-g answered 17:32:21Z; string check PASS (`71cd707c2`) |

**The highs (four), all applied:** S-02 with S-02b (D-F2; Part 3), R-01 (A-01), R-03 (A-03) (Part 1), R-15 (B-03; Part 2).

**Corrections of record (Q2 (i)):** S-09 (08.99 L394 drops "possibly"; the correction row L483) and S-10 (L395 names a product order the map does not hold; the correction row L484, record only). **C204 §10 point 1** (whether §8.198 C3 should state the product-order result) stays **open** with the Principal.

**R3:** each Part ran `inbound_citations.py` on its targets and gave every claim-level output line a disposition in its record (§4 of each); concept and section-only lines were disposed of by kind (carry item 11).

## 2. No change, rejected, carried

- **The planted-gap guard (proposal §4; the Governance Engineer's "Stage-2 guard"), kept:** S-33 (H-F3, §8.193 L54): no change; R-09's "§0.11" part (§10.2 L123): no change; §8.195 L62: nothing applied; D2's coverage row C203 S0737 #14, the removed-list part: no change. Part 4's verifier judged the S-33 disposition supported on the working book.
- **Rejected (proposal §3):** D2-09, D2-10, D2-12; the label part of D-F11; the contradiction part of A-02; the index part of B-17. **Severity lowered:** S-07 (D-F7), R-02 (A-02).
- **No edit (history):** 08.99 L394, L395 (kept; corrected by L483, L484); 08.99 L475 and STAGE2-PART-4 §1 E20 (Part 4 P-1); STAGE2-PART-2 §8.3 (left as written, item 5).
- **N-1 ("unhomed", Part 3):** deleted at six sites (option (ii)); the open question keeps its anchor in "minimality not yet well posed (F16)".
- **N-2 (annotation density, form only):** not changed; several lines now carry three to five consolidation markers (§8.195 L1; §8.196 L49; §8.197 L28, L37 after Part 4's W2, W3). Rulebook §4 allows "one short annotation"; consolidating markers is a form matter for a later rotation (carry item 13).
- **BOOK-OUTLINE L223:** marked settled with this record, not in Part 4 (STAGE2-PART-4 §1.1; supported by Part 4's verifier, its disposition 5, which notes that this settlement-stage change has no Part verifier).
- Everything else carried is in `review/CARRY-TO-S0755-ONWARD.md`.

## 3. Sources and access

- **No source after S0754 opened by the Professor.** The readers' and verifiers' own opens are as each report's "files opened" section states; reader B's reads of S1040, S0633 and S0178, only to check citations its sections make, were checked by the Governance Engineer against the allowed list, the never list and EXCLUDED-CORPUS.tsv (proposal §7).
- **Not opened:** the six never-open S-IDs (S0732, S0742, S0750–S0753), the answer key `PLANTED-GAP-ANSWER-KEY.md`, `00-access/`, `02-FILES.jsonl` (opened by tools only). No git history was used.
- **The Professor's reads at stage 2:** the source lines named in each Part's "Read" column and §1.2, through `knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.
- **Access deviations** (each recorded in its Part's §7 and §8.4–§8.5, none ruled on, none changing a disposition): a denied recursive grep over this folder (it would have covered the answer key; nothing read); wrong paths tried; a search of this session's own transcript for a path; `find`, `ls`, `cd` followed by a relative tool path (nothing ran); unused shell assignments; a scratch script made by `sed` from a scratch script. The verifiers' disclosures are in their reports. The Governance Engineer reports all deviations to the Principal in one list.

## 4. Checks (working book, at settlement)

- `register_home_check.py`: 254 rows with a section home, **0 flags** (H1–H4 0), 5 untagged homes (information).
- `mechanical_checks.py --files` on §8.195–§8.198, §8.143, 08.00-index, §10.00–§10.05 and THEORY-MAP (13 files): 4,270 resolved, **0 unresolved**, 0 shared section numbers, 0 doubled subsection numbers. At Part 4: §8.197, §8.198, 08.00-index, 08.SUMMARY, 08.99: 5,228 resolved, 0 unresolved.
- `corpus_quote_check.py` on §8.195–§8.198, §8.143 and §10.00–§10.05 (11 files): 0 found, 0 not found in each. *Limit:* the tool checks only quotations in its "[Snnnn Lx]" form, which these sections do not use; their quotations were checked by hand in each Part and by `line_ref_check.py` (carry item 9).
- `line_ref_check.py` on each Part's sections, against the same run on the pre-edit copies: no flag added by any edit (Part 3: one new flag, a false alarm by pairing, explained in STAGE2-PART-3 §5; Part 4: 37 = 37).
- `close_source.py --position` (read-only, before this record): position S0754; next in order S0755; gate 25 of 25 since S0723, due. With this record the gate counts from S0754.

## 5. Settlement verification (v1.7 §10)

- **Lower bound, as the integration measured it (proposal §10):** 8 confirmed defects lie in settlement-edited text that a window verifier (V1) had judged faithful: C201 4 (S-01, S-04, S-08, S-23), C202 3 (S-14, S-19 adjacent, S-25 roles), C203 1 (S-09), C204 0. S-33 excluded (plant site).
- **Stage-2 verification:** four verifiers, 184 edits judged, 158 faithful, 26 in part, **0 not faithful**; every in-part edit corrected in the verifier's exact wording; the two dispositions not supported at Part 4 revised in the verifier's wording; what a verifier offered for the Principal went to the Principal (16:57:59Z, 17:32:21Z).

## 6. K11: tokens

Two different measures, not added together:

**(a) Verifiers**, measured by the Governance Engineer from the session records (token counts by kind):

| Part | messages | output | cache create | cache read | input |
|---|---|---|---|---|---|
| 1 | 72 | 108,327 | 347,893 | 16,238,163 | 144 |
| 2 | 54 | 99,876 | 369,425 | 11,276,448 | 108 |
| 3 | 65 | 126,094 | 388,580 | 17,602,843 | 130 |
| 4 | 70 | 111,532 | 338,710 | 15,832,972 | 140 |

**(b) Readers and the integration**, the harness figures in the dispatch record (as the harness reports them, not verified): G 250,938, H 349,392, A 236,755, B 300,772, D2 411,576, D 212,194; **readers 1,761,627**; the integration 394,677.

The harness figures (b) and the session-record figures (a) count different things; no total across them is given. **The Professor's own session: not measured.**

## 7. K5

- **Findings dispositioned:** the integration's 37 span findings (S-01–S-37, S-02b; S-32 unused) and 31 Ch. 10 IDs (R-01–R-31; R-27 the integration's); 17 coverage marks (6 as findings, 11 justifiably excluded; the C202 row disposed of at Part 3 as T8-15).
- **Highs:** 4, applied. **Rejected:** as §2. **No change at plant sites:** S-33 and the guard's other sites.
- **VERIFY-FIRST:** every row of proposal §6 items 1–4 verified before editing in its Part's §1.2.
- **Qualifier tool:** 71 flags, 3 confirmed; Ch. 10 not parsed; P3 missed by the tool.
- **Planted-gap score** (the Governance Engineer's): blind 3 of 4.
- **Model conformance:** D2 dispatched on Sonnet, the other readers on the session default, the four verifiers on Sonnet; a dispatch record, not verified.

## 8. Developments and the development agenda

**Developments:** confirmed in part: the reading-scoped [Ded] results, I_N kept from I*, Zero-3 under a reading, the two orders, the frame kept with the Knower. Contested and corrected at stage 2: S-02 (§8.195 C4's verdict), S-07 (U_t one symbol, whether one quantity or two not shown), S-18 (∩ ill-typed or trivially empty as written), S-26 (S0734's S*_t and its closing ambiguity), S-27 (I* against I*_t, a collision of symbols), S-37 (Observation ≠ Reality against Observation = State being investigated, a tension within the line).

**Agenda, for the Professor's synthesis and the Principal's priorities (proposal §11):**
1. **T8-12**, the ideal state across the line (inputs added: I_N / I*, S*, S*_t, K*(S)).
2. **T8-13** (e), the naming paradox, a third status.
3. **T8-14**, temporal scales, unhomed.
4. The product-order clause at §8.198 C3 (C204 §10 point 1, open).
5. The collisions I* / I*_t / I_t (S-27).
6. A typed universe for set operations in source formulas (S-18).
7. The specificity of §10.1 rows 2–3 (R-03; T10-02).
8. The display duty, a role with no enforcing context (R-01).
9. Role tags absent in Ch. 10.
10. Whether a "no counterpart in D" verdict is a home or an unhomed contribution (the integration's §15).

## 9. Carried

`review/CARRY-TO-S0755-ONWARD.md` (18 items, proposal §11), with S-09 and S-10 named there as corrections of record and C204 §10 point 1 as open.

## 10. Reading

**Q3** (X-1, the X-7 measures at this baseline, and reading at S0755 under Rulebook v1.7) is the Principal's; the Governance Engineer asks it after its measurement sheet. No source is read from S0755 before then. The handover is `06-theory/HANDOVER-S0755.md` §4.
