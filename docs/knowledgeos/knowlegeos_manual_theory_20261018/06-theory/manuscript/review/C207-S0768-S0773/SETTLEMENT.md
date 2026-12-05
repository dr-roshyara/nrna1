# C207 (S0768–S0773): settlement

*2026-12-05 (UTC). The Professor: session nrna1-12, a fresh session continuing from `06-theory/HANDOVER-S0768.md`. Rulebook v1.7; X-7 continued with a series break at C206 (20:00:22Z); the consolidation interval 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The GE: session nrna1-ba. Input: `REVIEW-W1.md` (sha256 `4b894841ad1c3962df809ca1cc1554167f9133bf3d19c5dbc30bd2b12332c3cb`, `SHA256-REVIEW-W1.txt`; saved verbatim by `save_handback.py` from W1's transcript, not retyped), after W1's blind inventory `STEP1-INVENTORY-W1.md` (sha256 `b73f7c2a28186e26c2bec6240ff35ca1a805b06e609859fa3fa624f0e6a36ed1`). Draft: `a3a598d75` (hash from the commit's own output).*

**Status: drafted; settlement edits applied; awaiting the verifier V1.** No settled status line is written until the GE has saved V1's report and committed its checks RED, V1's fixes are applied, and the GE has confirmed every check against HEAD.

**Git reliance (question 11 of the step-2 brief; the Principal's decision 2026-12-04T18:03:40Z).** W1 confirmed, with evidence, that §8.201 relies on nothing from git (REVIEW-W1, Appendix C): a grep of §8.201 for git, commit, hashes and dates matched only "Gita", the L3 date and the L25 stamps; the L3 date traced to W10 L3 and WINDOW-NOTES L3; the L3 line counts to `wc` on disk (S0768 1,110 newlines, 1,111 lines by the reading tool's numbering, its last line without a newline); the L25 stamps to the filenames on `CORPUS-ALLOWED.tsv`; "settled" to index rows 212–215 and the settlement status lines; the repeat (L20) to WINDOW-NOTES L9; the STAGE-EVENTS hash underlies nothing in §8.201. The settlement adds no git-derived content: the change-log row names the draft by the hash taken from the commit's own output.

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context (its role text; the CLAUDE.md files; a git-status snapshot and five commit subjects, including the draft's, which carries no outcome; MCP instructions and the attribution reminder; the dispatch; its step-1 inventory) and used none of it for content.

**Files changed by this settlement** (before and after: `SETTLEMENT-DIFF.txt`, `diff -u` of before-copies taken before the first edit, §7; no git history used):
- `chapter_08/08.201-…md` (§8.201; title restated, filename kept; status line L5);
- `chapter_08/08.00-index.md` (the index row of §8.201 only, file line 216);
- `THEORY-MAP.md` (line 375, the window line, and line 599, the C207 annotation of the open-fork line only);
- `chapter_08/08.99-change-log.md` (C207 row appended, L498);
- `review/C207-S0768-S0773/W10-DEPENDENCY.md` (one appended note) and `WINDOW-NOTES.md` (one sentence corrected on the CC disposition of .1 item 4; three paragraphs added: the settlement deviation, W1's access, the times);
- `review/C207-S0768-S0773/STAGE-EVENTS.tsv` (rows appended).

New in the window folder: this file, `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`, `EXTRA-QUESTIONS-STEP2.txt`, `BRIEF-W1-STEP1.md`, `BRIEF-W1-STEP2.md`, `COPY-LIST-STEP2.txt`, `STEP1-INVENTORY-W1.md`, `SHA256-STEP1-W1.txt`, `REVIEW-W1.md`, `SHA256-REVIEW-W1.txt`. `CHECK-REPORT.md` was overwritten by a settlement run (§7). `chapter_08/TODO.md` unchanged (a before-copy was taken; not edited: the dimension hierarchy is recorded as an open question in §8.201.4, not as a T8 entry).

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool), an exact-match replacement whose old string occurs once, applied one by one. No script, regex, pattern or sweep edited the book. The window records and the change log were appended to by `printf >>` with the literal path; WINDOW-NOTES by two editor edits.

## 1. Dispositions

All 15 findings accepted, each checked before acceptance against the lines it names: S0768 L400–421 (L418 "but can itself **be expressed by statements**"), L1039–1050, L1001–1005, L1057–1059; S0769 L216–232, L789–792, L954–958, L1365–1377; S0770 L434–437; S0771 L125–130, L248–253, L353–363, L373–383; S0772 L255–259; S0773 L1–8, L380–390; the homes §8.192 C2 (L38, "consistent with the composition, not derived from it"; the phrase "motivated, not derived" W1 also gives is not in §8.192 and is not used), §8.198 (no "reading discipline" in the file: the draft's phrase was unsupported), §8.200 C4 (L65: M_t withdrawn, "the candidates moved to Lord").

| W-nn | Sev | Class (reviewer's) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | C3 header and *Termination and Zero*; title; .6 (new item); index; map 375 |
| W1-02 | high | other | accepted | C1 header and *Relationship*; title; .1 item 1; .4 challenge C1; .6 item 1; index; map 375 |
| W1-03 | high | other | accepted | C2 header and *Lord and the chain of sets*; .2 (v) withdrawn; title; .4 challenge C2; index; map 375 |
| W1-04 | high | home misapplied or source narrowed | accepted | C4 header and *Ownership and replaceability*; .1 item 4; .4 fork entry and challenge C4; .6 item 5; title; index; map 375, 599 |
| W1-05 | high | dropped qualifier | accepted | C4 header and body; .1 item 4; title; index; map 375, 599; WINDOW-NOTES CC disposition |
| W1-06 | normal | home misapplied or source narrowed | accepted | C3 header and *Parsing produces no knowledge* (S0771 L363 cited, not L355, where the line stands); title; index; map 375 (with §8.65 C2's qualification restored) |
| W1-07 | normal | missed home | accepted, wording narrowed | C1 header and *Dimension, value, statement*; title; index; map 375 (§8.192 C2's own words only) |
| W1-08 | normal | other | accepted | index row; title (the definition a refinement of §8.192 C1) |
| W1-09 | normal | other | accepted | .2 (xvii)–(xix); Across; C3 *Termination and Zero*, *Kinds kept apart* |
| W1-10 | normal | other | accepted | C1 header and *Origin of dimensions* (rival reading; contribution); .4 new entry; index; map 375 |
| W1-11 | normal | other | accepted | .4 S-18 entry; index; map 375 |
| W1-12 | normal | other (role tag) | accepted | C4 role tags; .5 split into two lines |
| W1-13 | normal | home misapplied or source narrowed | accepted | C2 header and *A capability; the Sārathi* (§8.191 C3) |
| W1-14 | normal | overstated lineage | accepted | C3 *Lineage*; .2 Across |
| W1-15 | normal | other (record) | accepted | W10 appended note |

## 2. Edits (sites in the settled text)

- **E-01 (W1-02, W1-07, W1-08, W1-03, W1-06, W1-01, W1-04, W1-05) title L1:** "a semantic axis" a refinement (§8.192 C1), Dimension ≠ Statement ≠ Value asserted, not derived; the check "not instantiated by its own example, its formula not expressing its requirement"; the chain "asserted, not derived, holding if the known dimensions are the adopted ones and observation expands the candidates"; Parsing ≠ Observation ≠ Knowledge a refinement; S0771's Zero against S0767's; ownership "a design candidate, not adopted", the capability "a core KnowledgeOS responsibility" against S0310 (§8.65 C5), the parser with §8.70 C5.
- **E-02 status L5:** "reviewed W1; settlement edits applied, awaiting verifier V1".
- **E-03 (W1-07, W1-02) .1 item 1:** "where it is stated, not derived"; the formula "does not say what the check requires".
- **E-04 (W1-04, W1-05) .1 item 4:** "a proposal, not adopted"; the core responsibility against an earlier file; the question open.
- **E-05 (W1-03) .2 (v):** withdrawn at settlement, L1369 quoted.
- **E-06 (W1-09) .2 (xvii)–(xix)** added; **E-07 (W1-14, W1-09) .2 Across:** S0771's unnamed analysis "S0770's by content"; the differing assignments.
- **E-08 (W1-07, W1-02, W1-10) C1 header:** asserted, not derived (§8.192 C2's words); the [Ded] restated; the verdict compatible on the file's own distinction (L404–421) [Int]; the rival reading of the hierarchy and the open question.
- **E-09 (W1-07) C1 *Dimension, value, statement*;** **E-10 (W1-10) C1 *Origin of dimensions*** (rival reading; L1001, L1005, L1059; recorded in .4); **E-11 (W1-02) C1 *Relationship*.**
- **E-12 (W1-03) C2 header;** **E-13 (W1-13) C2 header** (§8.191 C3); **E-14 (W1-03) C2 *Lord and the chain of sets*;** **E-15 (W1-13) C2 *A capability*;** **E-16 (W1 Appendix E, first point) C2 *Part 2*:** "a relationship whose value the Knower already held".
- **E-17 (W1-06) C3 header;** **E-18 (W1-01) C3 header termination;** **E-19 (W1-01) C3 header Zero tension;** **E-20 (W1-06) C3 *Parsing produces no knowledge*;** **E-21 (W1-01) C3 *Termination and Zero*** (two edits); **E-22 (W1-09) C3 *Kinds kept apart*;** **E-23 (W1-14) C3 *Lineage*.**
- **E-24 (W1-04, W1-05) C4 header;** **E-25 (W1-12) C4 role tags;** **E-26 (W1-05) and E-27 (W1-04) C4 *Ownership and replaceability*;** **E-28, E-29:** "native KnowledgeOS capabilities" given verbatim for S0772 L259 at both sites.
- **E-30 (W1-04) .4 fork entry;** **E-31 (W1-10) .4 dimension hierarchies;** **E-32 (W1-11) .4 S-18;** **E-33 (W1-02, W1-03) .4 challenges C1, C2;** **E-34 (W1-04; W1's 𝓜 note) .4 challenge C4 and 𝓜.**
- **E-35 (W1-12) .5** split; **E-36 (W1-02) .6 item 1;** **E-37 (W1-04, W1-05) .6 item 5;** **E-38 (W1-01) .6 new item 7.**
- **I-1–I-4 index row:** status; C1 (W1-08, W1-07, W1-02, W1-10); C2 chain (W1-03); C3 refinement (W1-06), Zero tension (W1-01); C4 (W1-04, W1-05); S-18 (W1-11).
- **M-1 map 375** (all of the above, with §8.65 C2's qualification restored); **M-2 map 599** (W1-04, W1-05).
- **N-1 W10** appended note (W1-15); **N-2 WINDOW-NOTES** (W1-05's Part B note on .1 item 4; the deviation; W1's access; the times); **N-3 change log** L498; **N-4 STAGE-EVENTS** rows before, settle-edits, r3, check-settlement (and the tool's own "check" rows).

## 3. Non-edit dispositions

- **W1's concept verdicts** recorded as its verdicts: no new concept; C1's contradiction half INVALID as stated, repaired by E-01, E-03, E-08, E-11, E-36; C2's chain-of-sets tension INVALID as stated, repaired by E-05, E-12, E-14, E-33; C3's Invariant 4 mapping incomplete and its restatement call, repaired by E-17–E-21; C4's fork mapping INVALID as stated, repaired by E-24, E-26, E-27, E-30, E-34, E-37, M-2; the Invariant 3 and 𝓜 [Ded] and the statement-as-output tension VALIDATED.
- **W1's coverage** (§4): 85 items, 66 COVERED; MISSING 6: S0768 #10 (E-10, E-31), S0771 #3 (E-06 (xix)), S0771 #13 (E-19, E-21); S0768 #11 (L932, a statement about another's status), #14 (the order L729–745) and S0769 #12 (the Zero heuristic "conflict → incomplete dimension") recorded here, not added: the first is input to σ (§8.199 C4), already the home of the statement's status in C1; the second restates S0763's order (§8.200 C1); the third is a heuristic of Part 2, recorded with its siblings as a design candidate in C2 *Part 2*. DISTORTED 4, repaired (S0768 #12 by W1-02's edits; S0769 #8 by W1-03's; S0772 #7 by W1-04's; S0771 #1 by W1-06's).
- **W1's Appendix E**, second and third points: S0768's Q_0 → O_0 → D_new → Q_1 stays in .2 (in direction with Lord's candidates, already C1); S0771 L204's "me / I" is the merged referent .2 (vii) records. No edit.
- **W1's QC and CC observations** (Appendix A): QC sees one qualified claim (C3) of four, as at C205 and C206; the CC flags name C3's qualifiers at sites that are C4's; the tool found none of the hand-found drops. A tool observation; recorded, not ruled on.
- **W1's R2 judgement** (59 tier-D at the draft, none needing a definition): recorded; the settled text's tier D is 70 (§5).
- **W1's Limits**, recorded and not acted on: RULEBOOK-v1.7 read L1–191 at step 1 and L1–281 at step 2; homes by header or excerpt; `SUMMARIES/08.SUMMARY.md`, READ-LOG and START-TIMES not on its list; no lane tool run (sources not on the copy list); quotations checked by its own scratch script.
- **No question for the Principal** from W1.

## 4. R3 (`inbound_citations.py`, per claim "§8.201 C1"–"C4"; output `R3-SETTLEMENT.txt`)

Run 2026-12-05T23:06:07Z, after the change-log row. Claim citations: C1–C3 none; C4 one, the map's open-fork line (L599), updated by hand (M-2). Section-only: map line 375 (M-1) and the change-log row L498 (N-3). The index row of §8.201 is updated by hand (I-1–I-4). The remaining hits are rows of the concepts the claims cite, not citations of §8.201.

## 5. Checks on the settled text (`CHECK-REPORT-SETTLEMENT.md`, run 2026-12-05T23:06:45Z after the last edit to §8.201)

R1 0; R2 tier A/B/C 0, tier D 70; Q 0; M 186 resolved / 0 unresolved; T 0.
- **QC:** 1 qualified claim (C3), 6 flags: H C3 "only" (header; the condition on S0767's Zero, a pointer); V C3 "not shown" (L64, the lineage verdict); R C3 "only" at map 375, twice (the map line restates neither the termination reading nor the Zero segment with "only": it names the tension and S0767's Zero, the condition carried by "against S0767's (§8.200 C4)"); R C3 "in direction" and "only" at map 599 (C4's annotation of the open fork, not C3).
- **L:** 11 flags, every one a pairing false alarm or a span: the nine of the draft (WINDOW-NOTES) and two new from the settlement in .2: "suitable for a long-running KnowledgeOS service" (its own L424 directly after) and "effectively **semantic dimensions of an event or statement**" (its own S0770 L436 directly after).
- **CC (16 flags)**, dispositioned flag by flag: status L5 (the status line); .1 L9–L12 (items on C1, C2 and C4 carry their own qualifiers after E-03, E-04; item 3 on C3 carries "not adopted"; none restates the termination or Zero segment); .5 L94, L96, L97, L99 (device lines, no claim restated); .6 L105–L109 (each restates a C3 or C4 segment with its own qualifier or none needed: L109, the termination, carries "only with S0767's"); map 375 and 599 (as QC). Advisory; Part B stays the verifier's.
- **Section quote check** (`section_quote_check.py --section 08.201 --sources …`): on inspection, spans between two quotations and quotations of the book, among them "consistent with the composition, not derived from it" (§8.192 C2, new with E-08, E-09). No source quotation unmatched.

## 6. Measures

Findings 15 (high 5, normal 10, critical 0; R 3, N 12; role-tag findings 1); accepted 15 (W1-07 narrowed to the home's own words; W1-06's line given as L363). Edits E 38, I 4, M 2, N 4. Under X-7: six sources, 5,840 lines, read and settled in one Professor session (nrna1-12), the first after the series break.

## 7. Deviations

**Before-copies.** Taken before the first settlement edit, at 2026-12-05T22:59:14Z, by literal full path into the session scratchpad (`c207-before/`), with sha256: §8.201 `7d12f7d81699…`, index `1ae975020b5f…`, map `beb34f5059bf…`, change log `0a5a40588594…`, TODO `d75ff4f0bb6e…`, W10 `7e1bb718edda…`, WINDOW-NOTES `3826b90d1265…`, STAGE-EVENTS `aaa83d606171…`. `SETTLEMENT-DIFF.txt` is an ordinary comparison of those copies with the files after the edits (TODO unchanged, no hunk).

**The Professor's deviations in this settlement (nrna1-12).**
1. One command named §8.192's file with a glob (`chapter_08/08.192-*.md`), while checking W1-07. The harness's permission classifier refused it; it did not run and nothing was read. The filename was then taken from the index by fixed-string search and named in full. Reported to the GE.
2. The first check run after the edits (23:05:21Z) wrote to `CHECK-REPORT.md`, the draft's report, committed with the draft; it now holds that settlement run. The draft's report as it stood is in the draft commit, which this settlement does not read; the settled run is `CHECK-REPORT-SETTLEMENT.md` (23:06:45Z). C206 kept the two apart; this did not. Reported to the GE.
3. The settle-edits row carries its recording time, with the event's bounds stated in the row.
No git command except the draft commit; no `cd`; no path in a shell or loop variable; no listing of a folder; `02-FILES.jsonl` and `EXCLUDED-CORPUS.tsv` not opened.

**Before W10** (recorded there and in WINDOW-NOTES): one `sed` naming `CORPUS-ALLOWED.tsv` at a wrong path, nothing read.

**W1's access**, as W1 reports it (REVIEW-W1 Appendix F; WINDOW-NOTES): an unused `S=/dev/null;` (a path in a shell variable, unused) and two no-op assignments or loops; a grep of `COPY-LIST-STEP2.txt` (named in the brief, not under "Allowed"); S0711 L30–34 and S0766 L349–352 read, earlier sources at lines §8.201 cites, as the brief allows. For the GE; not ruled on here.

**Tool observations.** (a) `window_briefs.py`'s step-2 brief gives a copy example with a loop variable and `$SCR`, a path held in a shell variable, against the full-path rule the dispatch states. (b) `window_briefs.py` reads git (commit times of settlements) to list the changed theory, as at C206. (c) `window_checks.py` appends a "check" row to STAGE-EVENTS at each run, its text naming `CHECK-REPORT` whatever `--out` names. (d) `save_handback.py` found two candidates for each hand-back (the dispatch's quotation of the marker and the report) and kept the longer, the report.

**Times (W1's observation D).** The stamps in START-TIMES and READ-LOG are the tools' own recordings at each start and close; W1's step 1 ran 22:43:24Z–22:46:13Z as recorded. They are measured, not estimated. For the GE; not ruled on here.

## 8. For the GE

The settlement is ready for V1. The before-copies, `SETTLEMENT-DIFF.txt` and this file name every change. No question for the Principal arises from W1's report; the deviations and tool observations in §7 are reported for the GE's records.
