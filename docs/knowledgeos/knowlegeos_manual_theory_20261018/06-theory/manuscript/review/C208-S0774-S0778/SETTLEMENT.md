# C208 (S0774–S0778): settlement

*2026-12-06 (UTC). The Professor: session nrna1-12 (the session that drafted §8.202). Rulebook v1.7; X-7 continued; the consolidation interval 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The GE: session nrna1-ba. Input: `REVIEW-REPORT-W1.md` (sha256 `ee2f5f63b827d5fed48df84ce80d936c73c3eec2996c9a17f99f32813a139dca`, `SHA256-REVIEW-W1.txt`; saved verbatim by `save_handback.py` from W1's transcript, not retyped), after W1's blind inventory `STEP1-INVENTORY-W1.md` (sha256 `96ad8380adb06a4725789eb24a4d5c73a7540e2bf1b4eab11576172a4d1804e2`, `SHA256-STEP1-W1.txt`). Briefs: `BRIEF-W1-STEP1.md` (sha256 `730bd2fb…59e0`), `BRIEF-W1-STEP2.md` (sha256 `79d245b9…26a5`), extra questions `EXTRA-QUESTIONS-STEP2.txt`. Draft: `86c95f5ed` (hash from the commit's own output).*

**Status: settled** (W1-01–W1-12; verified by V1 (`VERIFIER-REPORT-V1.md`, sha256 `4ceaea5c89bd2caff46c02215473647aba545a17720a41b46b52ef6c7fff95bb`, one verifier under Rulebook v1.7 §6.5; commission the GE's, `705ab78cc`): 34 rows, 29 faithful, 5 faithful in part, 0 not faithful; V1's required exact fixes (F1, F3–F6, F8, F9 in two places, F10, F11, F12 in three places) applied in its wording, with the optional F2, F7, F8b and F13 (§9), checked by the GE's string check `check_c208_v1_fixes.py` (committed RED `5d6435dec`), no further verification). The verifier was other than the Professor (the editor) and other than reviewer W1. Under the Principal's working practice (1) (issued by 2026-12-03T19:04:20Z, an upper bound), settled status lines are written only in the settlement commit itself: §8.202 L5, index row 217, map line 376 and change-log row 499.

**Git reliance (question 11; the Principal's decision 2026-12-04T18:03:40Z).** W1 confirmed, with evidence, that §8.202 relies on nothing from git (REVIEW-REPORT-W1, Appendix B item 11): no hash, no "commit" or "git" in §8.202 ("commitment" only); the date and stamps from the filenames and the W10/WINDOW-NOTES dates; "settled" statuses from the index rows and settlement status lines on disk; the repeats reproduced on disk. The settlement adds no git-derived content to §8.202; only the change-log row and this file name the draft by the hash taken from the commit's own output.

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context (role text, the CLAUDE.md files, a git-status snapshot, five commit subjects including the draft's, which carries no outcome, a SessionStart digest, the dispatch messages) and used none of it for content.

**Files changed by this settlement** (before and after: `SETTLEMENT-DIFF.txt`, `diff -u` of before-copies taken at 05:49Z before the first edit, for the three files below; no git history used):
- `chapter_08/08.202-…md` (§8.202; title restated, filename kept; status line L5);
- `chapter_08/08.00-index.md` (the index row of §8.202 only, file line 217);
- `THEORY-MAP.md` (line 376, the C208 window line, only);
- `chapter_08/TODO.md` (row T8-16 appended, L27; no before-copy, §7);
- `chapter_08/08.99-change-log.md` (C208 row appended, L499);
- `review/C208-S0774-S0778/STAGE-EVENTS.tsv` (rows appended) and `WINDOW-NOTES.md` (one paragraph appended, the settlement).

New in the window folder: this file, `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`, `EXTRA-QUESTIONS-STEP2.txt`, `BRIEF-W1-STEP1.md`, `BRIEF-W1-STEP2.md`, `COPY-LIST-STEP2.txt`, `STEP1-INVENTORY-W1.md`, `SHA256-STEP1-W1.txt`, `REVIEW-REPORT-W1.md`, `SHA256-REVIEW-W1.txt`. `CHECK-REPORT.md` is the draft's run and was not overwritten.

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool), an exact-match replacement whose old string occurs once. No script, regex, pattern or sweep edited the book. TODO, the change log and STAGE-EVENTS were appended to by `printf >>` with the literal path; the TODO row then corrected by one editor edit (§7).

## 1. Dispositions

Each finding checked before acceptance against the lines and homes it names: §8.136 C2 (L71, L83, L90: "The route of knowing *(not carried)*", OBSERVED, DERIVED … "which the book does not carry for content (§10.2 G7 …; §8.35 C3)"); §8.136 C3 (L94, L105: "Agreement for counting content; no counterpart within D"); §8.137 C2 (L79; L8, provenance kinds "input to the mode of knowing, not carried"); §8.129 C3 (L101, "ACCEPT → KNOWLEDGE, a divergence only if it confers standing"); §8.147 C1 (L34); §8.180 C4 (L61); §8.201 C1 (L32, "the smallest unit stays not well posed, no criterion stated (§8.180 C4)") and C3 (L62, "the core knowledge atom … one more rival within the line against a book that defines no knowledge (§8.147 C1)"); §8.200 C1 (L29) and C2 (L38, S_O ⊆ 𝒟 indexing; "S ⊂ X_t (S0765 L401) ill-typed as written … input to the consolidation's S-18"; L47, "KnowledgeExtent for K_{t+1} > K_t in direction with §8.198 C3's two orders"); §8.199 C4 (CandidateDimension ≠ KnownDimension; candidates of dimensions); §8.39 C1 (L35, more evidence); the sources S0774 L64, L85, L416, L506, L578–587; S0775 L351, L362–368, L1658; S0776 L153, L174, L190, L205–210, L305–319, L405–420; S0777 L132–150; S0778 L511–521, L592–606.

| W-nn | Sev | Class (reviewer's) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | title; .1 item 2; C2 header and *The atom*; .6 (new item); index; map 376 (E-01, E-03, E-09b, E-12, E-26, I-1, M-1) |
| W1-02 | normal | missed home | accepted | C1 header and *The reply's corrections*; .4 coverage entry; index; map 376 (E-06, E-07, E-22, I-1, M-1) |
| W1-03 | high | home misapplied | accepted | title; C3 header and *Two axes*; C4 header and *The epistemic state*; .4 components entry; index; map 376 (E-01, E-14, E-17, E-19, E-21, E-23, I-1, M-1) |
| W1-04 | high | dropped qualifier | accepted | title; .1 item 4; C3 header and *The lattice and the calculus*; index; map 376 (E-01, E-04, E-14, E-16, I-1, M-1) |
| W1-05 | normal | dropped qualifier | accepted | map 376: "in direction" for the conflicts and for support; "not of items"; "against S0771's (§8.201 C3)" (M-1) |
| W1-06 | normal | home misapplied | accepted | title; C3 *Conflict*; C4 header and *The Arjuna evolution*; index; map 376 (§8.39 C1 kept only for resolution by more evidence, C3) (E-01, E-18, E-20, E-24, I-1, M-1) |
| W1-07 | normal | other (anchor) / missed home | accepted | C1 *The reply's corrections* (§8.200 C2; S ⊂ X_t at L64, L85, input to S-18); .4 S-18 entry (E-07, E-25) |
| W1-08 | normal | dropped qualifier | accepted | title; .1 item 2; C2 header and *Acceptance*; index; map 376 (E-01, E-03, E-10, E-13, I-1, M-1) |
| W1-09 | normal | home misapplied | accepted, "in part" form | C2 header: candidates before acceptance in part, held for dimensions (§8.199 C4; §8.201 C2), no home for candidate propositions, input (E-11) |
| W1-10 | normal | dropped qualifier | accepted | C1 *The review*, *Zero*: "in direction" in the body (E-08, E-09) |
| W1-11 | normal | other (extraction: tensions) | accepted in part | .2 tensions (ix)–(xiv) added; the Arjuna E_1 item not taken (§3) (E-05) |
| W1-12 | normal | other (role tag) | accepted | C2, C3, C4 role parentheses: "and the [Ded] verdicts on them, application, to the adviser's design candidates" (E-11, E-15, E-22b) |

Unnumbered points accepted: the C1 challenge (W1 §3, "C1 has no challenge … its strongest rival is "87% is a coverage ratio""), recorded in .4 as the rival that the 87% is computed, the mean of 95, 90, 95, 85 and 70 (S0774 L582–586), granted as arithmetic, the category scores stating no measure (E-27); W1's next step 1, proposition kinds, opened as T8-16 (E-24b, N-1).

## 2. Change record (§6.5 (1))

Tags: E-nn §8.202; I-n the index row of §8.202 (file line 217); M-n THEORY-MAP line 376; N-n other files. Origin "W1" where W1's correction is followed in substance and wording; "W1 (substance); Professor (wording)" where the wording is the Professor's; "Professor" where the edit is the Professor's own. Line numbers are those of the settled text.

| Tag | Finding | What and where | Origin | Read before editing | Qualifier carried |
|---|---|---|---|---|---|
| E-01 | W1-01; W1-08; W1-04; W1-03; W1-06 | Title (L1): the knowledge atom and K = (A, J, T_A) a further rival within the line (§8.147 C1; §8.136 C3), the smallest unit not well posed (§8.180 C4; §8.201 C1) [Int]; "a divergence for standing where it confers standing"; duplicates "for counting content, with no counterpart within D (§8.136 C3)"; the mode of acquisition the route of knowing, not carried for content (§8.136 C2; §8.137 C2) [Int]; the reclassification "against conflict kept for an act (§8.189 C4)" (two edits) | W1 (substance); Professor (wording) | §8.147 L34; §8.136 L94, L105, L90; §8.129 L101; §8.201 L32, L62 | "where it confers standing"; "for counting content, with no counterpart within D"; "not carried for content"; "[Int]" |
| E-02 | status | Status line (L5): "**drafted** (window C208; reviewed W1; settlement edits applied, awaiting verifier V1)" (wording corrected after the GE's scope check S3, 05:58:48Z) | Professor | — | — |
| E-03 | W1-08; W1-01 | .1 item 2 (L10): "and that acceptance confers standing"; "The files' "knowledge atom" is one more definition of knowledge offered to a book that defines none." | W1 (substance); Professor (wording) | §8.129 L101; §8.147 L34 | "confers standing" |
| E-04 | W1-04 | .1 item 4 (L12): "The book agrees in direction where content is counted; its own classes count no evidence, so there it has no counterpart." | W1 (substance); Professor (wording) | §8.136 L105 | "where content is counted"; "no counterpart" |
| E-05 | W1-11 | .2 Tensions (ix)–(xiv) (L25): "Known" off the list (S0775 L351; L124–135); "Lord(K) → Candidate Knowledge" (S0775 L1658) against "Lord ≠ Fact Generator" (S0774 L506, L416); Unknown's two rules for direct observation (S0776 L153, L174); reliability twice (S0776 L409, L210); five criteria against four sub-functions (S0777 L132–138, L135, L144); S0778's Support with no negative level (L517–521; S0776 L190), Confirmed, Rejected and ABSENT (S0775 L124–135) with no place, Example 3 Resolved with Active (L603) | W1 (substance); Professor (wording) | the lines named | — |
| E-06 | W1-02 | C1 header (L30): "a restatement within the line of KnowledgeExtent's K_{t+1} > K_t with no ordering defined, in direction with §8.198 C3's two orders (§8.200 C2), and input to the coverage question (§8.189 C1) [Int]" | W1 (substance); Professor (wording) | §8.200 L21, L47 | "in direction"; "[Int]" |
| E-07 | W1-07; W1-02 | C1 *The reply's corrections* (L33): "(§8.200 C2)" for "(§8.200 C1)"; "The document's own O_t = (X_t, P, A, C, τ, S) with S ⊂ X_t (L64, L85) is the form §8.200 C2 holds ill-typed as written, a selection inside a state: input to S-18"; K_{t+1} ≻ K_t restating KnowledgeExtent's ordering question, and no longer listed with the phase order as "a design candidate" | W1 (substance); Professor (wording) | §8.200 L38, L47; S0774 L64, L85 | "as written"; "input" |
| E-08 | W1-10 | C1 *The review* (L32): "The gaps are in direction with those §8.201 records" | W1 | — | "in direction" |
| E-09 | W1-10 | C1 *Zero* (L34): "That is in direction with S0767's Zero (§8.200 C4), not with S0771's (§8.201 C3)" | W1 | — | "in direction" |
| E-09b | W1-01 | C2 header (L38): "the Knowledge Atom (L13, L463) and Epistemically Accepted K = (A, J, T_A) (L1454) a further rival within the line against a book that defines no knowledge (§8.147 C1), as S0771's "core knowledge atom" (§8.201 C3) and the four definitions none of which is adopted (§8.136 C3), the smallest unit not well posed without its criterion (§8.180 C4; §8.201 C1) [Int]" | W1 (substance); Professor (wording) | §8.201 L62; §8.136 L94; §8.180 L61 | "[Int]"; "a further rival" |
| E-10 | W1-08 | C2 header (L38): "where it confers standing a divergence, as for … (§8.125 C1) and ACCEPT → KNOWLEDGE, "a divergence only if it confers standing" (§8.129 C3)" | W1 | §8.129 L101 | "only if it confers standing" |
| E-11 | W1-09; W1-12 | C2 header (L38): "in direction in part with candidates before acceptance, which the book holds for dimensions (§8.199 C4; §8.201 C2), with no home for candidate propositions: input [Int]"; roles "and the [Ded] verdicts on them" | W1 (substance); Professor (wording) | §8.201 L41, L44 | "in part"; "input" |
| E-12 | W1-01 | C2 *The atom* (L40): the atom "the smallest meaningful unit of knowledge" (L13), the EQA (L1297) "our working abstraction" (L1307), a further rival (§8.147 C1), as S0771's (§8.201 C3); the smallest unit not well posed (§8.180 C4; §8.201 C1) | W1 (substance); Professor (wording) | as E-09b | — |
| E-13 | W1-08 | C2 *Acceptance* (L43): "so the divergence holds where acceptance confers standing" | W1 | §8.129 L101 | "where … confers standing" |
| E-14 | W1-04; W1-03 | C3 header (L48): "agreed for counting content, with no counterpart within D (§8.136 C3)"; "on two axes: the mode of acquisition the route of knowing, which the book does not carry for content (§8.136 C2; §8.137 C2), input to §10.2 G7; the evaluation in direction with logical state kept apart from confidence (§8.136 C2)" | W1 (substance); Professor (wording) | §8.136 L90, L105; §8.137 L8 | "for counting content"; "not carry for content"; "in direction" |
| E-15 | W1-12 | C3 roles (L48): "and the [Ded] verdicts on them" | W1 | — | — |
| E-16 | W1-04 | C3 *The lattice and the calculus* (L51): "The reply's "ten copies" agrees, for counting content, with independent redundancy against duplication; within D there is no counterpart, g1 counting no entries (§8.136 C3)" | W1 (substance); Professor (wording) | §8.136 L105 | "for counting content"; "no counterpart" |
| E-17 | W1-03 | C3 *Two axes* (L52): evaluation in direction (§8.136 C2); the mode of acquisition the route of knowing, not carried for content (§8.136 C2; §8.137 C2), input to §10.2 G7 | W1 (substance); Professor (wording) | §8.136 L90 | "not carry for content" |
| E-18 | W1-06 | C3 *Conflict* (L53): "Placing it there names its kind; it does not resolve it, and the conflict of duties remains for the Knower" | W1 (substance); Professor (wording) | S0776 L930 | — |
| E-19 | W1-03 | C4 header (L57): "its Support and Conflict in direction with logical state kept apart from confidence (§8.136 C2), its Acquisition the route of knowing, not carried for content (§8.136 C2; §8.137 C2) [Int]" | W1 (substance); Professor (wording) | §8.136 L83, L90 | "in direction"; "not carried for content" |
| E-20 | W1-06 | C4 header (L57): "against conflict kept for an act (§8.189 C4), the normative conflict, which the reply places at the Knower's decision level (S0776 L930), not resolved by naming its kind [Int]" (§8.39 C1 removed here) | W1 (substance); Professor (wording) | §8.39 L35; S0776 L930 | "[Int]" |
| E-21 | W1-03 | C4 *The epistemic state* (L61): "Support and Conflict are in direction …; Acquisition is the route of knowing, not carried for content (§8.136 C2; §8.137 C2)" | W1 (substance); Professor (wording) | §8.136 L90 | as E-19 |
| E-22 | W1-02 | .4 coverage entry (L68): "The coverage question and the order on knowledge states (§8.189 C1; §8.200 C2; §8.198 C3)"; "KnowledgeExtent's ordering question restated" | W1 (substance); Professor (wording) | §8.200 L47 | "Input" |
| E-22b | W1-12 | C4 roles (L57): "and the [Ded] verdicts on them" | W1 | — | — |
| E-23 | W1-03 | .4 components entry (L69): "and to the route of knowing, not carried for content (§8.136 C2; §10.2 G7)"; "Input to T8-15 and §10.2 G7" | W1 (substance); Professor (wording) | §8.136 L90 | "not decided" |
| E-24 | W1-06 | C4 *The Arjuna evolution* (L62): "The reply on Question 4 placed this conflict at the Knower's decision level (S0776 L930) without resolving it; S0778 marks it Resolved once it is named normative, and the conflict of duties remains"; §8.39 C1 no longer cited there | W1 (substance); Professor (wording) | S0778 L767, L775; S0776 L930 | — |
| E-24b | next step 1 | .4 proposition kinds (L70): "Unhomed: §8.151 C1 and §8.189 C4 keep conflicts apart, not kinds of proposition; recorded as T8-16" | W1 (substance); Professor (wording) | §8.151 C1, §8.189 C4 headers | — |
| E-25 | W1-07 | .4 S-18 entry (L74): "S ⊂ X_t in S0774's observation (L64, L85; C1), as §8.200 C2 records for S0765" | W1 (substance); Professor (wording) | §8.200 L38 | "Input" |
| E-26 | W1-01 | .6 new item (L90): "that the Knowledge Atom defines knowledge for the book; it is a further rival within the line, the book defining no knowledge (C2)" | W1 (substance); Professor (wording) | §8.147 L34 | "[Int]" |
| E-27 | W1 §3 | .4 challenges, C1 (L76): the 87% computed, the mean of 95, 90, 95, 85, 70 (S0774 L582–586); granted as arithmetic; the category scores state no measure | W1 (substance); Professor (wording) | S0774 L578–587 | — |
| I-1 | W1-01–W1-04, W1-06, W1-08 | Index row (L217): status "**drafted**, reviewed W1, settlement edits applied, awaiting verifier V1"; the C2 segment for the knowledge atom; "a divergence where it confers standing"; support and duplicates split, "for counting content, with no counterpart within D"; the mode of acquisition; C4's reclassification "against conflict kept for an act (§8.189 C4)"; inputs T8-16, §10.2 G7 and the order on knowledge states (§8.200 C2) (three edits) | W1 (substance); Professor (wording) | as the E tags | as the E tags |
| M-1 | W1-01–W1-06, W1-08 | Map line 376: as I-1, and W1-05's four qualifiers ("against S0771's (§8.201 C3)"; "not of items"; "in direction" for support and for the conflicts); resolution by evidence against §8.39 C1 and by reclassification against §8.189 C4 kept apart (two edits) | W1 (substance); Professor (wording) | as the E tags | as the E tags |
| N-1 | next step 1 | `chapter_08/TODO.md` L27: T8-16, kinds of proposition, unhomed (S0776 L976–996; S0775 L364–367) | W1 (substance); Professor (wording) | S0775 L362–368; S0776 L976–996 | — |
| N-2 | — | `chapter_08/08.99-change-log.md` L499: C208 row | Professor | — | — |

## 3. Non-edit dispositions

- **W1-11, the Arjuna E_1 item, not taken.** W1 reads S0776's E_1 (L316), "High Reliability" direct memory moving Unknown → Assumed (L319), as contrary to L153 (Unknown + Direct Observation → Observed). E_1's type is "Historical Knowledge" (L316), not Direct Observation, so L153 does not apply; the result agrees with L174 ("Any evidence"). The table's two rules for direct observation are kept as (xi).
- **W1's record observation (STAGE-EVENTS row 2).** Row 2 ("read") is stamped 05:25:16Z, a recording time written after the five sources were closed, not their reading time; the per-source stamps are in START-TIMES and READ-LOG. STAGE-EVENTS is append-only and not edited; noted in WINDOW-NOTES.
- **W1 Limits** (homes read by header; RULEBOOK L1–191 only; quotations spot-checked; summary lines not on W1's list): recorded, no edit.
- **W1's next steps 2–4** (the multi-component state against T8-15; the knowledge-atom rivals for the next consolidation's synthesis; consolidation agenda item 10 on "no counterpart in D"): carried in §8.202.4 (T8-15; the rival in C2) and left to the consolidation; no edit beyond E-23.

## 4. R3 (`inbound_citations.py`, per claim "§8.202 C1"–"C4"; output `R3-SETTLEMENT.txt`)

Run 2026-12-06T05:56:15Z, after the change-log row. Section-only hits for each claim: map line 376 (M-1), the change-log row L499 (N-2) and the TODO row T8-16, L27 (N-1); for C3 the T8-16 row is also a claim hit (it cites §8.202 C3). R3-SETTLEMENT.txt lists no other hit. The index row of §8.202 is updated by hand (I-1).

## 5. Checks on the settled text (`CHECK-REPORT-SETTLEMENT.md`, a new --out; `CHECK-REPORT.md`, the draft's run, kept)

Last run 2026-12-06T05:55:41Z, after the last edit to §8.202 and before this file: R1 0; R2 tier A/B/C 0, tier D 53; Q 0; M 134 resolved, 0 unresolved, 4 other address forms counted, not checked (§10.2 G7 among them); T 0. One edit after that run, "(L135, L144)" for "(L144)" at (xiii) (L flag 2 below); `section_quote_check.py` at 05:54:49Z: no source quotation unmatched (book quotations "a divergence only if it confers standing", §8.129 C3, and "core knowledge atom", §8.201 C3, added). **L (6 flags):** four as at the draft, each a pairing false alarm (WINDOW-NOTES); "No Contradictions" paired with S0775 L124–135 (the quotation is S0777's, now cited with L135, where it stands); "resolved" paired with S0776 L930 in the C4 header (the quotation belongs to S0778 L767–783 before it). **QC (28 flags):** H flags as at the draft (header qualifiers carried in the bodies, no closing verdict line); R flags at index L217 and map L376 for "only", "in part", "for dimensions" and "not adopted": "only" in C2 belongs to §8.129's quoted "only if it confers standing", carried at index and map as "where it confers standing"; "in part" and "for dimensions" belong to the candidate-propositions segment, not restated at index or map; the others as at the draft. **CC:** advisory, as at the draft.

## 6. Measures

12 findings: 12 accepted (one in part, one in "in part" form); 0 rejected. Severity: 3 high, 9 normal. Edits: 30 E-tags (E-01–E-27, E-09b, E-22b, E-24b), 1 I-tag, 1 M-tag, 2 N-tags.

## 7. Deviations

- **Before-copy for TODO.md not taken.** The before-copies (05:49Z) covered §8.202, the index and the map. `chapter_08/TODO.md` was appended to (T8-16, L27) and its row then corrected by one editor edit (the quotation made verbatim: "Killing one's grandfather is wrong.", S0775 L364) without a before-copy. The file's only change is the new last line L27; no earlier line was touched (the edit's old string lay inside L27). The change log was appended to without a before-copy, as at C207 (append only).
- **A guessed section path (the Professor; for the GE, not ruled on).** At 2026-12-06T05:49Z one `grep` named a §8.201 filename written from memory, not taken from the index; the file did not exist, the tool printed "No such file or directory", nothing was read. The filename was then taken from index row 216 by fixed-string search, as the rule requires.
- **Status wording failed the GE's scope check** (`check_settlement_scope.py C208-S0774-S0778 8.202 12`, 05:58:48Z, at `65bd29be5`): S3, "settled" used for W1's findings at §8.202 L5, index row 217, map line 376 and this file's head; S6, working practice (1) cited without its time. Corrected in the next commit to the C207 form ("settlement edits applied, awaiting verifier V1") and "(issued by 2026-12-03T19:04:20Z, an upper bound)"; the Professor's rerun of the same check passed S1–S3, S5, S6. `SETTLEMENT-DIFF.txt` regenerated from the same before-copies.
- **V1's own deviation (V1 §8; not ruled on here).** V1 reports that one command began with `cd /tmp` and set a shell variable (`B=` holding a chapter path); the permission layer denied it and nothing ran; V1 then used full literal paths only. V1 also piped single-file results through `cut`, `head`, `sort`, `uniq` or `awk`. Passed to the GE for the Principal.
- **Change-log row before R3** as at C207 (R3 after the row, so the row is among the hits).

## 8. For the GE

Settlement V1 next (Rulebook v1.7 §6.5): this file, `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`, `REVIEW-REPORT-W1.md` and the settled §8.202, index row 217, map line 376, TODO L27 and change-log L499. The settled status lines are written only in the commit that applies the verifier's result.

## 9. Verifier V1 and its fixes

V1 (`VERIFIER-REPORT-V1.md`, sha256 `4ceaea5c89bd2caff46c02215473647aba545a17720a41b46b52ef6c7fff95bb`): 34 rows, 29 faithful, 5 faithful in part (E-05, E-11, E-27, I-1, N-2), 0 not faithful. Before-copies of the five files taken 2026-12-06T06:15:47Z; before and after in `SETTLEMENT-DIFF-V1.txt`. Each fix applied as one editor edit in V1's wording, after its new line references were checked on the sources (S0775 L1640; S0774 L415; S0777 L137; S0778 L451; S0776 L316). The check-run note in §5 that put "No Contradictions" at S0777 L135 was wrong; it stands at L137 (F3).

- **Required:** F1 (§8.202 .2 (x)); F3 (.2 (xiii)); F4 (.2 (xiv)); F5 (C2 header, "the line records"); F6 (.4, the C1 challenge); F8 (index row 217); F9 (§3, two places); F10 (§6); F11 (§4); F12 (§1, three places).
- **Optional fixes:** F2 applied (.2 (xi)); F7 applied (C1 *The review*); F8b applied (change-log row 499); F13 applied (§2, row E-07).
- V1 observation, no fix: E-14 and E-17 pair the mode of acquisition against the evaluation, hedged "in direction" and [Int]; recorded, no edit.
- V1 observation, no fix: T8-15's text does not mention epistemic-state components, which §8.202.4 sends to it as input; recorded for the next consolidation, no edit.
- V1 observation, no fix: the C3 §8.39 C1 item (resolution by more evidence) is no longer in the title; the index row and map line carry it; recorded, no edit.

Checks: `check_c208_v1_fixes.py` 14/14 and `check_c208_settled_status.py` S1–S6, both the GE's (RED `5d6435dec`), run by the Professor before the settlement commit.
