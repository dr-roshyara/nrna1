# C209 (S0779–S0783): settlement

*2026-12-07 (UTC). The Professor: session nrna1-12, the session that drafted §8.203. It was resumed by the Principal's decision (addendum 2026-12-07T13:31:24Z, recorded by the GE in `c9d9c86eb`; the GE's check `27d3face2`). Rulebook v1.7; X-7 continued; the consolidation interval 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The GE: session nrna1-ba. Draft: `c9c407401`, the hash the GE read from HEAD (§7). Input: `REVIEW-REPORT-W1.md` (sha256 `dc398b4a8b03977c55845bb9fd8a6343063c66459a8a31f4dd3132a2829f30ce`, in `SHA256-REVIEW-W1.txt`; saved verbatim by `save_handback.py` from W1's transcript at 13:38:36Z). The step-1 inventory is `STEP1-INVENTORY-W1.md` (sha256 `d512632590143910fa13b0e01e0a3feb330604a81648281116d8b8e71c0b1269`).*

**Status: settled** (W1-01–W1-19; verified by V1 (`VERIFIER-REPORT-V1.md`, sha256 `bcd1bac230754cecbbdf3eea410335871f8f87dc4dc667cb8a69972a9875ca52`, one verifier under Rulebook v1.7 §6.5; commission the GE's, `d64ce9f93`; report and the GE's checks `7a8ec7ca2`): 42 rows, 33 faithful, 9 faithful in part, 0 not faithful. V1's required exact fixes F1a, F1b, F2, F3, F4, F5, F5b, F5c, F5d, F6 and F12 applied in its wording, with the optional F7 (three places), F8, F9, F10, F11 and F13 (§9). The GE's checks `check_c209_v1_fixes.py` and `check_c209_settled_status.py` are run before the commit (§9). Working practice (1) applies (issued by 2026-12-03T19:04:20Z, an upper bound).)

**Git reliance (question 11; the Principal's decision 2026-12-04T18:03:40Z).** W1 confirmed, with evidence, that §8.203 relies on nothing from git (REVIEW-REPORT-W1 §4):
- no hash appears in §8.203;
- "commit" occurs only within "commitment";
- the dates come from the filenames;
- the two `diff`s were run on disk, and W1 re-ran them with the same results.

The draft hash `c9c407401` in this file and in the change-log row was read from HEAD by the GE, not by the Professor (§7).

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context and used none of it for content. It used one commit subject, the draft's, once and only as a fact, in W1-19.

**Files changed by this settlement.** Before and after are in `SETTLEMENT-DIFF.txt`, the `diff -u` of before-copies taken at 13:38:51Z, before the first edit, in the scratchpad; no git history was used.
- `chapter_08/08.203-…md`: §8.203, with the title restated and the filename kept; status line L5.
- `chapter_08/08.00-index.md`: only the index row of §8.203, file line 218.
- `THEORY-MAP.md`: only line 377, the C209 window line.
- `chapter_08/08.99-change-log.md`: the C209 row appended, L500.
- `chapter_08/TODO.md`: unchanged (before-copy taken; the diff is empty).
- `review/C209-S0779-S0783/STAGE-EVENTS.tsv`: rows appended.
- `review/C209-S0779-S0783/WINDOW-NOTES.md`: one paragraph appended, the settlement.

**New in the window folder:**
- this file;
- `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`;
- `EXTRA-QUESTIONS-STEP2.txt`;
- `BRIEF-W1-STEP1.md`, `BRIEF-W1-STEP2.md`, `COPY-LIST-STEP2.txt`;
- `STEP1-INVENTORY-W1.md`, `SHA256-STEP1-W1.txt`;
- `REVIEW-REPORT-W1.md`, `SHA256-REVIEW-W1.txt`.

`CHECK-REPORT.md` is the draft's run and was not overwritten.

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool): an exact-match replacement whose old string occurs once. No script, regex, pattern or sweep edited the book. The change-log row was added by one editor edit after the last row. STAGE-EVENTS was appended to by `printf >>` with the literal path.

## 1. Dispositions

Before acceptance, each finding was checked against the lines and homes it names.

Homes:
- §8.189 C4 L56, L61: "a conflict between two non-rule items is neither recorded nor reported".
- §8.151 C1 L57: "no recorded state for conflicts between items". W1 gave it as L30; the phrase is at L57.
- §8.136 C1: L61 "by a recorded act (§9.10 Q1)"; L63 "Agreement in form, for identity and D's fields". The header has "agreeing in the link only, supersession required and not admitted". I-7 occurs 4 times and T9-21 3 times in the file, by fixed-string count.
- §8.137 C2: L86 "items, not propositions, and takes their identity as an assumption on inputs (§9.10 L93)"; L89, the Times bullet: "the recording time with its reason is I2, D-05's open field. *Two times in form*".
- §8.202 C2 L38: "no home for candidate propositions: input".
- TODO L22, T8-12.

Sources:
- S0779: L5–9, L283–290, L358–362, L408–418, L703–707, L759, L777–796.
- S0781: L130, L166–173, L459, L1254.
- S0783: L70, L91–98, L194, L243, L256, L483–486.
- S0782: L148–160.

| W-nn | Sev | Class (reviewer's) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | title; .1 item 2; C1 header and *Zero and conflict*; C3 header and *The conflict as a relation*; .6 (new item); index; map 377 (E-01, E-04, E-12, E-15, E-22, E-27, E-36, I-1, M-1) |
| W1-02 | high | missed home | accepted | title; C2 header and *Preservation*; index; map 377 (E-01, E-17, E-18, I-1, M-1) |
| W1-03 | high | other | accepted | C2 header and *The invariants*; .4 challenge; .6; index; map 377 (E-17, E-20, E-35, E-37, I-1, M-1) |
| W1-04 | high | dropped qualifier | accepted | title; .1 item 5; C4 header and *Operations and invariants*; .6; index; map 377 (E-01, E-05, E-28, E-30, E-38, I-1, M-1) |
| W1-05 | high | home misapplied or source narrowed | accepted, "in part" form | C4 header and *Candidates and storage*; index; map 377 (E-28, E-32, I-1, M-1) |
| W1-06 | high | missed home | accepted | C3 header and *History preserved*; index; map 377 (E-22, E-25, I-1, M-1) |
| W1-07 | normal | missed home | accepted | title; .1 item 1; C1 header and *Two levels*; C3 header; index; map 377 (E-01, E-03, E-11, E-13, E-22, I-1, M-1) |
| W1-08 | normal | home misapplied | accepted | .2 S0779; C1 header and *Compatibility and challenge*; index (E-07, E-12, E-16, I-1) |
| W1-09 | normal | other (omission) | accepted | .2 S0779; C1 header and *Compatibility and challenge*; index (E-07, E-12, E-16, I-1) |
| W1-10 | normal | other (omission) | accepted; home worded by the Professor | .2 S0779; C1 header and new bullet *The knowledge state proposed*; index (E-08, E-12, E-16, I-1). W1 proposed "the record holding every polarity and the classes contested and U (§8.136 C2)". The Professor cites only what was read: not-knowledge not falsity (§8.136 C2) and the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4's header) |
| W1-11 | normal | missed home | accepted | title; .1 item 4; C2 header and *The Arjuna updates*; C3 header and *Two histories*; .4; index; map 377 with the fork noted (E-01, E-06, E-17, E-21, E-22, E-23, E-34, I-1, M-1) |
| W1-12 | normal | missed home | accepted | C4 *The system state*; .4 T8-12 entry; index; map 377 (E-33, E-34, I-1, M-1) |
| W1-13 | normal | home misapplied | accepted, with a changed home citation | title; C3 header and *Revocable, not linear*; index; map 377 (E-01, E-22, E-24, I-1, M-1). W1 named §9.18 L111, which §8.137 C2 L89 gives as an act's act time. For class change by evidence the Professor cites the contested class for conflicting evidence on one item (§9.18 L67), as §8.189 C4's header gives it. §9.18 itself was not opened (§7) |
| W1-14 | normal | home misapplied or source narrowed | accepted | title; C2 header and *The Arjuna updates*, with S0781's closure added so that .6 cites C2 rightly; C4 header and *The Arjuna evolution*; .4 challenge; .6; index; map 377 (E-01, E-17, E-21, E-28, E-31, E-35, E-38, I-1, M-1) |
| W1-15 | normal | dropped qualifier | accepted | each "outside" sentence of W1's appendix A: C1 *Two levels* (CON-0219 "in direction"), C1 *Zero and conflict* ("in direction with"), C2 *Preservation* ("in the link only"), C2 *Update and standing* (conditional), C3 *Knowledge in time* ("not adopted") (E-13, E-15, E-18, E-19, E-26). WINDOW-NOTES' QC disposition is corrected in the settlement paragraph appended there |
| W1-16 | normal | other | accepted | title; .1 item 5; C1 header and *Kinds of conflict* (an Int step); C4 header and *The knowledge state* (ZF with Foundation, the Kuratowski premise named); .4 challenge (the anti-foundation rival); .6; index; map 377 (E-01, E-05, E-12, E-14, E-28, E-29, E-35, E-36, E-38, I-1, M-1) |
| W1-17 | normal | overstated lineage | accepted | .2 Across (E-10) |
| W1-18 | normal | other (extraction: tensions) | accepted | .2 tensions (ix)–(xii) (E-09); C2 *The invariants* points to (ix) (E-20) |
| W1-19 | normal | other (records) | accepted, in the window's records | STAGE-EVENTS rows written at 13:29Z (after save1) as recording times; the draft-event evidence is recorded here and in WINDOW-NOTES. The draft commit `c9c407401` is dated 2026-12-07T13:24:49Z by the GE's reading from HEAD, before the BRIEF-W1-STEP1 generation and before save1 at 13:28:35Z. The Professor did not read it from git (§7) |

**Unnumbered points accepted:**
- The R_2 rival, "Compatible" read as "Consistent — Compatible Values." (S0783 L93), is recorded in .4 (E-35).
- W1's C2 verdict "standing divergences VALIDATED" and the C4 verdicts are taken as W1's grades; they change no text.

## 2. Change record (§6.5 (1))

Tags: E-nn for §8.203; I-n for the index row of §8.203 (file line 218); M-n for THEORY-MAP line 377; N-n for other files. Origin is "W1" where W1's correction is followed in substance and wording, "W1 (substance); Professor (wording)" where the wording is the Professor's, and "Professor" where the edit is the Professor's own.

| Tag | Finding | What and where | Origin | Qualifier carried |
|---|---|---|---|---|
| E-01 | W1-01, 02, 04, 07, 11, 13, 14, 16 | title (L1): §8.137 C2 "in form" with items, not propositions, §8.202 C2; Int step; Zero "for not deciding falsity only", no counterpart in D; the link "in the link only", supersession required and not admitted; CON-0156 "for the world half", I2; supported/contested by evidence, the contested class; ZF with Foundation; four operations; Z_1 closed with no act, the conflict kept | W1 (substance); Professor (wording) | in form; in direction … only; in the link only; for the world half; where read as standing |
| E-02 | — | status line L5: "drafted; reviewed W1; settlement edits applied, awaiting verifier V1", working practice (1) with its time | Professor | — |
| E-03 | W1-07 | .1 item 1: "in form; it holds items rather than propositions" | W1 (substance); Professor (wording) | in form |
| E-04 | W1-01 | .1 item 2: no conflict between two ordinary items recorded in the book; reporting or storing one has no counterpart | W1 (substance); Professor (wording) | — |
| E-05 | W1-04, W1-16 | .1 item 5: "In ordinary (well-founded) set theory"; "Four of its own operations" | W1 | well-founded |
| E-06 | W1-11 | .1 item 4: "for the world's history"; recording time an open question | W1 (substance); Professor (wording) | for the world's history |
| E-07 | W1-08, W1-09 | .2 S0779: Comparison ≠ Challenge (L703, L5–9, L358–386); the five reasons (L412–416) | W1 | — |
| E-08 | W1-10 | .2 S0779: "yes" (L777) and the proposal (L783–792) | W1 | — |
| E-09 | W1-18 | .2 tensions (ix) L130/L459; (x) Identical ⊇ Equivalent, Contradictory/Logical Contradiction, S0779 L15–60; (xi) A_i twice (L70, L194); (xii) S0782 L148–160 against the five components | W1 | — |
| E-10 | W1-17 | .2 Across: "answers the Question 6 that both replies pose (S0779 L759–775, as S0781 L1254–1270; S0782 L727–737)"; "the replies reviewing the documents and the documents answering the questions the replies pose" | W1 | presumption of shared lineage kept |
| E-11 | W1-07 | C1 header: "in form … items, not propositions … (§8.137 C2), a restatement within the line of Proposition ≠ Assertion (§8.202 C2), and in direction with … (CON-0219)" | W1 | in form; in direction |
| E-12 | W1-16, 01, 09, 08, 10 | C1 header: "[Ded …, with an Int step]"; Zero "for not deciding falsity only", no counterpart in D (§8.189 C4; §8.151 C1); Comparison ≠ Challenge, restatement, not adopted (§8.202 C4); five reasons, "in direction with §8.202 C4", dependent evidence (§8.136 C3; §8.151 C4); the knowledge state (§8.136 C2; §9.18 L67) | W1 (substance); Professor (wording) | in direction … only; not adopted |
| E-13 | W1-07, W1-15 | C1 *Two levels*: "in form"; items, not propositions; restatement of §8.202 C2; CON-0219 "in direction" | W1 | in form; in direction |
| E-14 | W1-16 | C1 *Kinds of conflict*: the reading of "the model says" an interpretation [Int] | W1 | Int step |
| E-15 | W1-01, W1-15 | C1 *Zero and conflict*: "in direction with"; "the operator detecting, never deciding" (§8.189 C4) for not deciding falsity only; Zero's report (L283–290) no counterpart in D (§8.189 C4, narrowing §8.35 C4 (i-a); §8.151 C1) | W1 (substance); Professor (wording) | in direction … only |
| E-16 | W1-08, 09, 10 | C1 *Compatibility and challenge*: five reasons; "in direction with §8.202 C4"; Comparison ≠ Challenge; new bullet *The knowledge state proposed* | W1 (substance); Professor (wording) | in direction; not adopted |
| E-17 | W1-02, 03, 11, 14 | C2 header: link "in the link only", supersession required and not admitted (§8.136 C1; I-7; T9-21); invariant true by indexing (L172); times (§8.137 C2, I2); S0781's closure with no act (L349–364; §8.189 C4) | W1 (substance); Professor (wording) | in the link only |
| E-18 | W1-02, W1-15 | C2 *Preservation*: "in the link only"; supersession required, not admitted; CON-0206 as "a later act is not automatically a supersession" | W1 (substance); Professor (wording) | in the link only |
| E-19 | W1-15 | C2 *Update and standing*: "where ACCEPTED … confers standing with no act, it is a divergence" | W1 | where it confers standing |
| E-20 | W1-03, W1-18 | C2 *The invariants*: L168, L172 quoted; "true by definition, and empty as a constraint"; the tension moved to (ix) | W1 | — |
| E-21 | W1-11, W1-14 | C2 *The Arjuna updates*: §8.137 C2 Times; L349, L360–364 closure with no act | W1 | — |
| E-22 | W1-01, 06, 07, 11, 13 | C3 header: "in form" (§8.137 C2); "for the world half", I2; supported/contested by evidence (§9.18 L67), revocation by an act read as standing (§8.136 C1); link only; "agreed in form, for identity and D's fields"; DecisionConflict "for not deciding falsity only", no counterpart | W1 (substance); Professor (wording), W1-13 citation changed (§1) | in form; for the world half; for not deciding falsity only |
| E-23 | W1-11 | C3 *Two histories*: the world half only; two times in form; I2 | W1 | world half |
| E-24 | W1-13 | C3 *Revocable, not linear*: moves by evidence; the contested class (§9.18 L67, through §8.189 C4); §8.136 C1's revocation by a recorded act (§9.10 Q1), the divergence of C2 | W1 (substance); Professor (citation) | read as standing |
| E-25 | W1-06 | C3 *History preserved*: "in form, for identity and D's fields"; "in the link only" | W1 | in form |
| E-26 | W1-15 | C3 *Knowledge in time*: "not adopted" | W1 | not adopted |
| E-27 | W1-01 | C3 *The conflict as a relation*: "the operator detecting, never deciding" for not deciding falsity only; no counterpart in D | W1 | for not deciding falsity only |
| E-28 | W1-04, 05, 14, 16 | C4 header: ZF with Foundation; "the four operations", ℋ_{t+1} (L120); AddEvidence and UpdateAssertion unstated (L243, L256); A_4 (L483–486); Lord candidates "in part", no home for four kinds (§8.202 C2) | W1 | in part |
| E-29 | W1-16 | C4 *The knowledge state*: the Kuratowski premise; ZF with Foundation; the anti-foundation reading satisfiable | W1 | in ZF |
| E-30 | W1-04 | C4 *Operations and invariants*: four named operations; L120's ℋ_{t+1}; L243, L256 | W1 | — |
| E-31 | W1-14 | C4 *The Arjuna evolution*: A_4 kept; Z_1 closed with no act | W1 | — |
| E-32 | W1-05 | C4 *Candidates and storage*: five kinds (L156–160), "in part" | W1 | in part |
| E-33 | W1-12 | C4 *The system state*: I_t input to T8-12 | W1 | input |
| E-34 | W1-11, W1-12 | .4: world/epistemic histories entry with §8.137 C2 Times and I2; new T8-12 entry | W1 (substance); Professor (wording) | input |
| E-35 | W1-03, 14, 16; R_2 | .4 challenges: C2 inadequate as drafted, restated; C4 ℋ_t anti-foundation rival; C4 R_2 rival (L93); C4 Z_1 with A_4 | W1 | — |
| E-36 | W1-16, W1-01 | .6 first item "with an Int step"; new item, a conflict between two non-rule assertions with no counterpart in D | W1 | — |
| E-37 | W1-03 | .6 the invariant "constrains anything; … true by definition" | W1 | — |
| E-38 | W1-04, 16, 14 | .6 "in ZF with Foundation", the four operations, ℋ_{t+1}; the conflict closed with no act, kept as A_4 | W1 | — |
| E-39 | — | C2 header quotation given in the source's form "a version of the assertion at time $\tau_i$" (L172), after the section quote check | Professor | — |
| I-1 | all | index row 218 restated with E-01–E-38's qualifiers; status | W1 (substance); Professor (wording) | as in E-tags |
| M-1 | all | map line 377 restated; fork noted: valid time against recording time, whether D-05's I2 | W1 (substance); Professor (wording) | as in E-tags |
| N-1 | all | change-log row L500 | Professor | — |

Counts: 39 E-tags, 1 I-tag, 1 M-tag, 1 N-tag.

## 3. Non-edit dispositions

- **W1's Limits.** W1 ran no tool on scratch copies: the copy list has 389 files, and a literal `cp` per file was impractical. R3 was done by grep, and the quote check by hand for about 35 of 95 strings. The Professor's own runs of `window_checks.py`, `section_quote_check.py` and `inbound_citations.py` on the settled text are in §4 and §5.
- **W1 read RULEBOOK-v1.7 L1–191 only** and took the class codes from the brief. Recorded; not a finding against the draft.
- **Source defects named by W1** (S0779's "three major corrections", L11; "contradictory"/"incompatible" drift, L74/L593): not added to the section. The drift supports C1's [Ded] and is noted here.
- **TODO:** unchanged. W1 requires no unhomed item beyond W1-11, which is recorded as input to D-05's I2 at .4 and as a fork at the map.

## 4. R3 (`inbound_citations.py`, "§8.203 C1"–"C4" and "§8.203"; output `R3-SETTLEMENT.txt`, 13:46:35Z)

- No claim-level citation of §8.203 exists outside the window's own sites. The concept-level lines (29 for CON-0219, 104 for CON-0156) cite the concept IDs, not §8.203.
- The section-only hits are the map line 377 and the change-log row L500, both restated in this settlement.
- One fuzzy hit at map line 420 is §8.10's own line (CON-0156's home), not a citation of §8.203.

## 5. Checks on the settled text (`CHECK-REPORT-SETTLEMENT.md`, a new --out, final run 2026-12-07T13:46Z after E-39; `CHECK-REPORT.md`, the draft's run, kept)

- **Summary:** R1 0; R2 tier A/B/C 0, tier D 52; Q 0; M 124 resolved / 0 unresolved (1 other address form counted, not checked); T 0.
- **L (10 flags):** each a pairing false alarm. The quotation's own bare line reference is paired by the tool with another S-ID's range, or with §9.18 L67, on the same line. The six of the draft run stand as recorded in WINDOW-NOTES. The four new ones were checked by `sed -n` on the source:
  - "Question 5 — How do we update and preserve Assertions?" twice (Across, file line 25, paired once with S0779 L759–775 and once with S0781 L1254–1270; its own reference is S0778 L906, checked in WINDOW-NOTES);
  - "Accepted" (C3 header, S0782 L287, paired with §9.18 L67);
  - "can become challenged **without becoming false**" (C3, S0782 L331, paired with §9.18 L67).
- **QC (14 flags), all H:** each claim's qualifiers are in its header and carried in its body bullets, as W1's appendix A now finds after E-13, E-15, E-18, E-19 and E-26. No closing verdict line exists. There is no R flag.
- **CC (63, advisory):** dispositioned by kind as in WINDOW-NOTES. The .1 items now carry their qualifiers (E-03–E-06); .5 lines are devices; .6 lines carry their claim's tags; index and map carry the qualifiers of the segments they restate. The Principal's answer on the CC form is not prejudged.
- **Section quote check** (`section_quote_check.py --section 08.203 --sources S0779,S0780,S0781,S0782,S0783,S0776,S0777`: 114 strings; candidates before E-39, 24 distinct). On inspection they are:
  - spans between quotations;
  - formulas in plain text;
  - their ellipsis form;
  - "the reply";
  - the L172 quotation, made source-form by E-39.

  No source quotation is unmatched.

## 6. Measures

- **Findings:** 19, all accepted (W1-05 and W1-10 in the Professor's wording; W1-13 with a changed home citation); R 4, N 15; role-tag findings 0.
- **Edits:** 39 E-tags, plus I-1, M-1 and N-1.
- **Draft-to-review interval:**
  - draft commit 13:24:49Z (the GE's reading);
  - step 1 saved 13:28:35Z;
  - step 2 saved 13:38:36Z;
  - before-copies 13:38:51Z;
  - final settlement check 13:46Z.

## 7. Deviations

Deviations are reported to the GE. The Professor does not rule on them.

1. **The break (the Principal's decision, addendum 2026-12-07T13:31:24Z, `c9d9c86eb`; recorded here as instructed).** The Professor's session stopped after the checks of 2026-12-06T10:03:46Z, with no draft commit, no window notes and no handover. It was resumed on 2026-12-07; the GE found it stopped. The Principal decided that nrna1-12 resumes, as one case; no fresh Professor is commissioned. A later stop without a handover comes to the Principal. The 100-source count continues in this session (21 of 100 after C209).
2. **The lost hash.** The draft commit's output was cut with `tail`, dropping the line with its hash. The access rule bars reading it from git, so the GE read `c9c407401` from HEAD for the Professor.
3. **A glob in a helper command** (`chapter_08/08.151-*.md`, in a `grep`). The classifier denied it and it did not run; it was redone with the filename taken from the index row by fixed-string search.
4. **A loop variable used as a pattern** (`for f in 8.137 8.189 8.199`, a fixed-string grep against the literal index path). The GE's reading: the access rules bar loop variables without exception, so this is a deviation, not allowed.
5. **The draft's first form** carried line errors and an overstatement about §8.199 C4. The Professor's own checks found them, and they were fixed before the draft commit (WINDOW-NOTES).
6. **W1-13's citation changed.** W1's home §9.18 L111 was replaced by §9.18 L67 as given in §8.189 C4's header. §9.18 itself was not opened in this settlement, so the citation is second-hand through §8.189 C4. Recorded for V1.
7. **STAGE-EVENTS recording times (W1-19).** The draft, brief1, dispatch1, brief2 and dispatch2 rows were written at 13:29Z as recording times, after save1. The order "draft before step 1" rests on the commit time the GE read from HEAD and on W1's own disclosure that its starting context showed the draft commit's subject before dispatch.
8. **Tool observation, the brief's copy example.** `window_briefs.py` writes a `while read f` loop into the step-2 brief's copy-list example, against the access rule (question 12). The Professor told W1 to copy by literal `cp` or not run the tool; W1 did not run it (§3).
9. **Session log (the GE's deviation, noted only).** The GE's blob method replaced the working `.claude/sessions/2026-12-07.md`, dropping the Professor's uncommitted lines. The GE reported it as its own deviation. The Professor re-added one line and reverted nothing.
10. **The piped first commit attempt (the Professor's deviation, after this file was first written).** The first `git commit` of this settlement was run in a pipe to `head -n 3`; the pre-commit banner filled those lines and the commit did not complete, most likely because the pipe broke. The Professor could not see from the output whether it had committed and may not read git, so the same commit was re-run with its output saved to a scratch file; that run committed `95d3a6be7`. The GE confirmed that only one settlement commit exists.
11. **V1's own deviations (from V1's report §8; the Professor does not rule on them).** V1 reports that one command began with `cd /tmp`; three commands carried a shell loop or variable that did nothing (`for x in 1; do :; done` twice, and one variable assignment); the first filename lookups in `08.00-index.md` and `09.00-index.md` used `grep -E` with a regex, not a fixed-string search, and found filenames only. V1 also read beyond the minimum: §9.18 L64–69 and L110–111; §8.189 L56 and L61–74; lines of §8.202 C1 and C3 printed by term searches; S0760 searched whole for "CandidateDimension" (one hit, L575, inside the cited L555–579). No git; nothing edited.
12. **No before-copies for V1's fixes (the Professor's deviation).** The Professor took no before-copies before applying V1's fixes and the settled status lines, against the lesson carried from C208 ("a before-copy of every file before its first settlement edit"), so no `SETTLEMENT-DIFF-V1.txt` is written. Each fix's exact old and new strings are in V1's report §6, every old string occurred once, and `check_c209_v1_fixes.py` tests each new string; the before state is `95d3a6be7`, which the GE can diff against the fix commit.

## 8. For the GE

- **Scope check:** `check_settlement_scope.py C209-S0779-S0783 8.203 W1-01,W1-02,W1-03,W1-04,W1-05,W1-06,W1-07,W1-08,W1-09,W1-10,W1-11,W1-12,W1-13,W1-14,W1-15,W1-16,W1-17,W1-18,W1-19`.
- **For V1:**
  - §7 item 6 (the §9.18 L67 citation, second-hand);
  - W1-10's home wording;
  - W1-05's "in part" form;
  - the new map fork (valid time against recording time, whether D-05's I2).
- **Gate:** 27 of 30 after this window; the consolidation is close.
- **The 100-source count:** 21 of 100 in this session.

## 9. Verifier V1 and its fixes

- **V1:** commissioned by the GE (`d64ce9f93`); report `VERIFIER-REPORT-V1.md` (sha256 `bcd1bac230754cecbbdf3eea410335871f8f87dc4dc667cb8a69972a9875ca52`, `SHA256-VERIFIER-V1.txt`), extracted verbatim from V1's transcript by the GE and committed with the GE's checks (`7a8ec7ca2`). The GE's scope check at `95d3a6be7` was 3 of 5; the GE attributes both failures (S2 reading "I-7" as an index tag; S6 matching the lower-case phrase in row E-02) to the tool's patterns, as tool observations for the Principal.
- **Figures:** 42 rows (E-01–E-39, I-1, M-1, N-1); 33 faithful; 9 faithful in part (E-09, E-10, E-15, E-20, E-28, E-32, E-36, I-1, N-1); 0 not faithful.
- **Required fixes applied, each in V1's exact wording, each a single editor edit:** F1a and F1b (C2 *The invariants*; S0781 L401, L435, L439 read before the edit); F2 (C1 *Zero and conflict*); F3 (.2 tension (x)); F4 (.2 Across); F5 (C4 header); F5b (C4 *Candidates and storage*); F5c and F6 (index row 218); F5d (change-log row L500); F12 (.6).
- **Optional fixes:** F7 applied (three places: C2 header, C2 *The Arjuna updates*, index row); F8 applied (C3 *Revocable, not linear*; it restores W1's §9.18 L111 beside §9.18 L67, which V1 read at L110–111); F9 applied (map L377); F10 applied (C4 *The knowledge state*); F11 applied (C1 *The knowledge state proposed*; §8.137 C3); F13 applied (§4 above).
- **F12, for the Principal (the GE's report, not ruled on):** V1 writes that whether C4 should carry the "no counterpart in D" verdict is for the Professor and the Principal. F12 as given removes C4 from the .6 item, and it is applied as given. The Professor's view, offered and not ruled: C4 records Z_1 as a Zero finding about a pair, a recorded conflict between two non-rule assertions, so the verdict could apply to C4 as well; the C4 header currently states the verdict against §8.189 C4 only for the closure with no act. A question for the Principal through the GE.
- **V1's observations without a fix (recorded; the Professor does not rule on them):** (a) observation: §5's "final run 13:46Z after E-39" is not shown from the files V1 had (the report's own stamp gives the minute only); (b) observation: §7 item 7 omits the "similarity" row, which was also written at 13:29Z as a recording time; (c) observation: the reason given at §1 for replacing §9.18 L111 is one-sided, since V1 read L110–111 and found the class change by evidence entries there (F8 now cites both lines); (d) observation: map L411 (§8.15's own line) is a fuzzy R3 hit not mentioned in §4.
- **V1's own deviations:** §7 item 11.
- **Checks:** `check_c209_v1_fixes.py` and `check_c209_settled_status.py` (the GE's, `7a8ec7ca2`) run on the settled text before the commit; results in the commit message's report to the GE.
