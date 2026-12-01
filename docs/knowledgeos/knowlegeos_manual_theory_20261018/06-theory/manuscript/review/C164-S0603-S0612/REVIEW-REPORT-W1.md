C164 W1 REVIEW REPORT

Reviewer W (Opus), window C164, commission W1, step 2. Scope: C1's S0603 bullet, C2 as a whole, the .4–.6 items for S0603–S0607, and X-2 rows W-01 to W-08. I read the whole section. Independence here means the process was independent (my step-1 inventory was saved before I saw the draft). It does not mean I am independent as a person.

## 0. Starting context (D-T1)
- **Injected instruction files:** the user-global CLAUDE.md, the project CLAUDE.md and the project `.claude/CLAUDE.md`. **Not used.** They cover product engineering. I am read-only, so I wrote no session log, plan or commit.
- **Repository state shown:** a git status snapshot on branch `election-flow-updated`, listing modified C164 `STAGE-EVENTS.tsv` and `START-TIMES.tsv`. **Not used.** I opened neither file except `STAGE-EVENTS.tsv`, which this brief allows.
- **Recent commit subjects shown:** five, including "window C164 draft … committed before step 1". **Used only** as an indication of the K8 order of work.
- **Other injected text:** the agent role prompt, the MCP server text and the attribution reminder. **Not used.**
- I re-read my saved inventory (`STEP1-INVENTORY-W1.md`) first. I ran no git commands.

## 1. Findings table

| ID | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| W1-01 | **high** | N | other (anchors) | 8.158.2, C2, C3 and .5 line references for S0604, S0606 and S0607 | They are offset by whole files (see note 1 below). The quote check cannot catch this, because it checks only anchored quotes (Q: 0). | Renumber, then verify each anchor against the source. Also recheck W2's anchors (note 2). | none outside §8.158 |
| W1-02 | **high** | N | home misapplied | C2 S0607: "S0594's 'fourth arrival' is already not shown independent (§8.155 C2)" | See note 3 below. | Give S0603 L114–115 its own verdict, "not shown independent", built on note 3's typed items, and add it to .6. | map L332; index L173 |
| W1-03 | normal | N | dropped qualifier | C2 S0607 verdicts | The closing verdict "*Agreed; the book's need for validity over time from D's design.*" drops "in a likelihood frame only, on condition". The body's condition, "not independently established", differs from the header's "not itself the premise". | Use one condition, and carry it in both verdicts. | map L332; index L173 |
| W1-04 | normal | N | other (logic) | C2 S0607 [Int] likelihood reading | Neutrality needs P(gap\|need) = P(gap\|no need). If a gap is more probable when X is not needed, the gap counts weakly *against* X; that matches §8.156 C1's "sign not fixed". S0607 L24 says "no better than", which means at most neutral. The draft states the condition as a premise question, not as a likelihood equality. | State the equal-likelihood condition. "Neutral" is an assumption; LR ≤ 1 is the derivable bound. | as W1-03 |
| W1-05 | normal | R | dropped qualifier | C1 S0603: "agreed in direction for a discrete record (§8.153 C1)" | §8.153 C1 L47–48 reads "for a discrete record and relational answers [Int]". | Carry "and relational answers [Int]". | — |
| W1-06 | normal | R | missed home | C1 S0603, L3, L93: §8.157 "draft" | §8.157 v2 is settled. Its C1 (L38) already rules on KCON-023, which is S0603's separation rule: "in direction (§8.153 C1); '~4 days' … not shown independent". The draft's KCON-025 and KCON-024 citations still hold. | Cite §8.157 C1 as settled, for KCON-023, -024 and -025. Align the "same verdict" verdict with it. | — |
| W1-07 | normal | N | source narrowed | C2 S0606 "[Ded] … could not grow, agreed" | S0606's own claim is in its heading ("could not have shrunk") and at L30–32: "could barely have changed", "near-guaranteed", generic terms "survive … nearly any list". That is an empirical claim, and the draft leaves it unassessed. Its heading and body also disagree: "could not have shrunk" against "can only shrink". The book has a better reason C contains both terms: shared programme and vocabulary (§8.32 lineage; §8.155 C2), not genericness. | Agree the [Ded]. Record S0606's empirical claim as not shown, with the lineage reason. Record the heading/body slip. | map L332 |
| W1-08 | normal | N | source narrowed | C2 S0606 Part 2, "not adopted, as S0596's typing" | Two things are missing. First, S0606 adds a datum: B's four members are absent from **C** as well as from A. Second, its drift test treats A→B→C as successive states of one vocabulary. But C is S0205, another chat line (§8.32), while A and B are one line (§8.155 C2). So presence–absence–presence across two lines is not a drift test [Int]. | Add both points. Keep "not adopted". | — |
| W1-09 | normal | N | other (unhomed not recorded) | S0604 (c): `Invariant`, a constraint, inside a list of things | It appears in 8.158.2 only. WINDOW-NOTES reports "book_search --meaning … no home", yet records "Unhomed: none". It is absent from the claims and from the Ch. 8 TODO. | Home it as input to T0-03b together with list C, or record it as unhomed in the TODO. | — |
| W1-10 | normal | N | missed home | C2 S0605 | S0605 L27 maps itself to S2-F005 mechanism 2, undeclared descent of a stance. The book's home is §8.156 C1, "Undeclared descent" with framing inheritance. It is not cited, and L27 is missing from 8.158.2. Also missing is what survives: S0605 L47 (the observation "dates the commitment") and S0607 L81 (an early, dated instance of Time as a primitive). | Cite §8.156 C1's two mechanisms. Record the dated-commitment facts. | — |
| W1-11 | normal | N | other (extraction, §2.1a) | 8.158.2 and .5 | See note 4 below. | Add each item, one line where it is a record. | — |
| W1-12 | normal | N | other (fidelity) | .6 "That Phase 2's agreement is shown to 'corroborate nothing' (S0605 L33)" | S0605 L33 is conditional: "may descend …, in which case". It never says "shown". The .6 item refutes a claim the source does not make. | Reword: "that descent, if shown, removes all weight in every dependence model". | — |
| W1-13 | normal | R | dropped qualifier | .1 item 2; .1 item 3 | "one position held throughout is not two arrivals" reads as accepting persistence, which C2 leaves not shown. "not evidence … unless one already assumes" drops "in a likelihood frame". Item 3, "Nothing … new", overstates, given C3's [Ded] and W1-09. | Qualify all three. | — |
| W1-14 | normal | N | other (homonym) | "persistence" | §8.155's title uses "persistence" for storage records. §8.158's filename uses it for a held position. | Write "persistence (of a position)". | THEORY-MAP L332 |
| W1-15 | normal | N | other (administration) | W10 and STAGE-EVENTS | See note 5 below. | Annotate both points. | — |
| W1-16 | normal | N | other (TODO, §2.7) | .4 T8-06 and T0-03b | Neither the Ch. 8 TODO row for T8-06 (L16) nor the Ch. 0 TODO row for T0-03b (L28) names §8.158, S0604, S0607 or list C (searched). | Add the inputs to both rows. | — |
| W1-17 | normal | R | other (status) | C1: §8.32 C5 "VALIDATED there" | VALIDATED is a register verdict (§2.3). §8.32 C5 has no register row (`book_location` searched). The section's text says "VALIDATED by the reviewer" (L92). | Write "validated at the C39 review (§8.32 C5)". | — |
| W1-18 | normal | N | other (Ded scope) | C2 S0604 [Ded], "longer list … sublists" | A is not a sublist of C, since Lifecycle is not in C. S0604 compares hit-*rates*, both 100%, and rates do not reward length; counts do. S0604's real point is that no measure exists ("unstated", L47). | Restrict the [Ded] to counts, and state that equal rates over unequal lengths leave the ranking undefined. | map L332 |
| W1-19 | normal | — (X-2) | other | C163 X-2: W-06 has no row | W-06 added §8.06 C3 and §8.24 C10 to §8.157 C1 "Arrivals". Both read and consistent (§8.24 L108–110; §8.06 L56). Rows are per item, not per citation. Unrowed citation edits: W-01 (§8.23, §8.149 C3, §8.137 C3); W-03 (§2.8 L51, consistent; §8.137); W-04 (§8.31 C6, consistent: "supersession … a gap since §9.13"). | Add a W-06 row. Recommend one row per citation. | — |
| W1-20 | normal | — (X-2) | other | X-2 rows W-01 and W-05 | The W-01 row cites "§8.21 L151", but the phrase is at **L150**; L151 is "DDD defects in the source". The W-01 row cites "THEORY-MAP L443", but R_K is now at **L444**; L443 is "Time-varying mechanisms", probably shifted by later lines. The W-05 row cites "§8.155 C2 L45–46", but the corrected .5 line's two-list intersection is at **L43**. Substance consistent. | Correct the locations. | — |

**Notes to the table**

1. **W1-01, the anchor offsets in my share.** The offset for each source equals the length of the file or files read before it in a batch. The draft's lines map to the sources' lines as follows:
   - **S0604, −125:** L136→11, L155–164→30–39, L168–172→43–47, L176–178→51–53, L182–184→57–59, L192→67, L198→73, L142–144→17–19.
   - **S0606, −57:** L87→30, L89→32, L109→52, L113–115→56–58, L117→60, L119→62, L123→66, L137→80, L143→86.
   - **S0607, −147:** L167→20, L169→22, L171→24, L181–185→34–38, L187→40, L191→44, L193→46, L201→54, L205→58, L209→62, L217–226→70–79, L230→83.
   - Every corrected line was checked against the source, and the meaning matches.
   - The draft's own References table gives S0604 as L1–77, S0606 as L1–90 and S0607 as L1–87. These anchors lie outside those ranges.
2. **W1-01, W2's share (outside my share).** These are inferred only from the References ranges; I did not open these sources. S0609 L161–217 against L1–119; S0610 L235–346 against L1–129; S0612 L156–285 against L1–145. These suggest offsets of 98, 217 and 140, matching the same batching pattern.
3. **W1-02, why the wrong "fourth arrival" is cited.** The recurrence in S0607 (L66–83) addresses **S0603 L114–115**: Time as a "fourth arrival at the temporal dimension". The "fourth arrival" that §8.155 C2 rules on is S0594's **Unix-analogy** one (L98; §8.155.2 L22; C2 L45). So S0603's temporal count has no verdict anywhere. The typed items for the correction:
   - S0588's census, §8.155 C1;
   - S0202's EP-01 lineage;
   - the Phase 2 thread, one voice (§8.154 C1);
   - S0205's one line (§8.32).
4. **W1-11, the extraction items missing from 8.158.2 and .5:**
   - S0603's ranked mathematical roles (L96–98; their home is §8.32 L141);
   - "formal semantic operating system", a third W:C-2 position (L45, L111–112);
   - the `130932` possible-worlds parallel (L33–34);
   - S0603's "four days" (L36) against "three days" (L104). The draft writes "three days later" and cites L29–39, which say four;
   - S0607's self-justifying loop, the mechanism of harm (L50);
   - S1-F001's "Not a defect claim" set against S1-F004's count, a tension within Session 1 (S0607 L29);
   - S0606's "ill-typed regardless of stability" (L36);
   - S0606's tension between L60 and L86.
5. **W1-15, the two administration points.**
   - The W10 record lists §8.157 as "independent; input only", yet C1 relies on the draft of §8.157 C1. It was harmless in the event, since C163 left those citations unchanged.
   - STAGE-EVENTS puts reading of all ten sources between 23:18:55 and 23:19:43, which is 48 s for 1,067 lines. WINDOW-NOTES says each source was "read whole", and also that the window was read during C162 and C163. The W10 record says it was made "before S0603 was opened" (23:18:52). These three statements are not consistent as written.

**Counts:** 20 findings. 2 high, 18 normal. **R 4, N 14**, and 2 X-2 findings. **Role-tag findings: 0.**

**By §10 class:**

| Class | Findings | Count |
|---|---|---|
| missed home | 06, 10 | 2 |
| home misapplied or source narrowed | 02, 07, 08 | 3 |
| dropped qualifier | 03, 05, 13 | 3 |
| overstated lineage | — | 0 |
| other | 01, 04, 09, 11, 12, 14–20 | 12 |

**Rate:** 20 findings over 436 lines is about 45.9 per 1,000 lines.

## 2. Verdicts, claims in my share

| Claim | Verdict | Reason and scope |
|---|---|---|
| C1, S0603 bullet | **VALIDATED** within its scope, subject to W1-05, W1-06 and W1-17 | "Agreed in direction, in part" is right. S0205 says the kernel is "not a mathematical engine" (S0603 L21). S0581 makes relational and logical structure the mathematical core (§8.153 L48). They agree on regimes, and differ on whether the core is mathematical. |
| C2, S0604 | **VALIDATED** with W1-18 | No measure is defined, and the audit cannot be checked against v1.1. |
| C2, S0605 | **VALIDATED** with W1-10 and W1-12 | "Not shown independent" and "'one author' not shown" both stay within the evidence (§8.32 lineage; §8.153 L43; §8.154 L44). |
| C2, S0606 | **PROVISIONAL** | The [Ded] is right. The source's own claim is restated as a different one (W1-07). Part 2 is not assessed against C's lineage (W1-08). |
| C2, S0607 | **PROVISIONAL** | Wrong home (W1-02); the condition is inconsistent and mis-stated (W1-03, W1-04). |
| C2, pointer to §8.156 C3 | **VALIDATED** | It stays within W9: §8.156 is cited, not edited. "In part" holds, because S0607's positive-against-negative split matches S0600 L50's "purpose evidence with a deficiency measurement". |

**Role tags:** correct under rule (A). The findings are records. The [Ded] and [Int] steps and the mappings are supporting/viewpoint (removal test: no settled result changes). The .5 tables are records.

**Q4/Q5 homes, checked in their own words:**
- §8.32 C5 L92: matches.
- §8.153 C1 L47–48: matches, except W1-05.
- §8.154 C1 L44: "one adviser voice": matches.
- §8.155 C1 L37 (two kinds of zero): matches.
- §8.155 C2 L43–45: matches, except W1-02.
- §8.06 C1, C3, C4: match.
- §8.156 C1 L33 (copy model): matches.
- §8.31 C6 via §8.155 L44: matches.
- §9.13 L29–30: matches.
- §8.151 C1 via T8-06: matches.
- The §8.157 citations at L3, L33 and L93 hold against the settled text, but are mislabelled "draft" (W1-06).
- Nothing depends on or contradicts D-05.
- T0-03b and T8-06 are reached, but their TODO rows are not updated (W1-16).

## 3. Qualifier check, Part B (index row and map line checked by hand first)
- **Index L173 and map L332:** the C2 qualifiers are carried ("agreed in a likelihood frame only, on condition…", "in the copy model only", "a reading, not adopted", "in part"). S0603's "in direction, in part" is carried. No drop is found by hand in either.
- **C1, S0603 bullet, sentence by sentence:**
  - "agreed in direction for a discrete record (§8.153 C1)": inside the C1 qualifier, but the home's own qualifier is dropped (W1-05);
  - "That the two are 'the same verdict' holds in direction, in part": inside;
  - "*agreed in direction, in part*": inside.
- **C2, sentence by sentence:**
  - S0604, "S0604's (b) holds": inside ("agreed");
  - S0605, "'corroborates nothing' … holds in the copy model; under partial dependence the sign is not fixed": inside;
  - S0606, "*The [Ded] agreed; the typing a reading, not adopted*": inside;
  - S0607, first verdict: inside, but its condition differs from the header's (W1-03);
  - S0607, "*Agreed; the book's need for validity over time from D's design.*": **outside** (W1-03);
  - pointer, "supports … in part": inside;
  - .1 item 2: **outside** (W1-13).
- **QC tool:** 0 flags. That result is mechanically right, because a header qualifier appearing in *one* verdict satisfies H. The tool found none of the three hand-found drops (W1-03, W1-05, W1-13).

## 4. Coverage against my inventory (W1 sources)

| Source | COVERED | MISSING (finding) | DISTORTED (finding) |
|---|---|---|---|
| S0603 | 1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 13 | 10 and 12 (W1-11); 14 (W1-11) | the "fourth arrival" (W1-02) |
| S0604 | 1, 2, 3, 5, 6, 7, 9, 10 | (c) not homed (W1-09) | — |
| S0605 | 1, 2, 4, 6, 7, 8, 11 | 5 (W1-10) | .6 item (W1-12) |
| S0606 | 1, 2, 3, 7, 8, 11, 12, 13 | 6 and 14 (W1-11) | 15, the heading (W1-07) |
| S0607 | 1, 2, 4, 5, 7, 9, 10, 12 | 3 (part) and 6 (W1-11); 11 (W1-10) | 14, the double count, not noted (minor) |

**R2, tier D in scope:**
- "closeness", "arrival", "intersection", "likelihood" and "refutation" are explained, being the source's terms or §8.06 C4's frame. "arrival" would benefit from the gloss "(the estate's 'independent arrival')".
- "persistence" is not flagged by R2 but is a homonym (W1-14).

**8.158.2 is free of book homes**, as required.

## 5. Summary (10 lines)
1. The theory in C1 and C2 is mostly sound. The largest risks are traceability (W1-01) and one misapplied home (W1-02).
2. Every line anchor for S0604, S0606 and S0607 is offset by whole files, and the same pattern is visible for W2's sources.
3. The quote check could not catch this, because it checks only anchored quotes.
4. S0607 targets S0603's temporal "fourth arrival"; the draft cites §8.155 C2's Unix-analogy count instead, so S0603's count is unassessed.
5. The S0607 likelihood reading needs one, correctly stated condition, carried in both verdicts.
6. S0606's actual claim is empirical, "near-guaranteed". The [Ded] is right, but it is not S0606's claim.
7. Qualifiers in the index and map are carried. Three body and plain-language drops were found by hand; QC 0 is right only mechanically.
8. X-2 rows W-01 to W-08 are substantively consistent. W-06 has no row, and three row locations are stale or off by one.
9. No role-tag findings. No dependence on, or conflict with, D-05. T0-03b and T8-06 are reached, but their TODO rows are not updated.
10. Project rules had no influence (D-T1).

## 6. Limits
- I did not open S0205, S0594, S0596 or S0600. §8.158 names no line of them in my share; S0594 L98 comes from §8.155.2 as settled.
- S0599 was not needed.
- I did not open W2's sources. W2's anchor problem is inferred from the References ranges only.
- I did not read ROLE-CLASSIFICATION-PROPOSAL.md; I used the brief's statement of the criteria.
- R3 ran on the copy-list files only. §8.159 and §8.160 are section files that are not on the copy list, so citations inside them may be missed. Index L174–175 show §8.159 citing §8.158 C2.
- I could not check READ-LOG or START-TIMES, as they are not allowed.

## Files opened
1. `…/06-theory/manuscript/review/C164-S0603-S0612/BRIEF-W1-STEP2.md`
2. `…/C164-S0603-S0612/STEP1-INVENTORY-W1.md`, plus `head -c 400` and `wc -l`
3. `W10-DEPENDENCY.md`, `WINDOW-NOTES.md`, `CHECK-REPORT.md`, `STAGE-EVENTS.tsv`, `COPY-LIST-STEP2.txt` (same folder)
4. `…/06-theory/manuscript/chapter_08/08.158-…persistence-not-shown.md`
5. `…/review/C163-S0602/SETTLEMENT.md`
6. Chapter 8 sections: `08.157-…`, `08.155-…`, `08.156-…` in full. By grep or line only: `08.32-…`, `08.153-…`, `08.154-…`, `08.06-…`, `08.31-…`, `08.151-…`, `08.21-…`, `08.139-…`, `08.27-…`, `08.25-…`, `08.24-…`, `08.23-…`, `08.137-…`
7. Other chapters: `chapter_09/09.13-the-evaluator.md` (L29–30, L52, L85); `chapter_02/02.02-the-rule-as-a-formal.md` (grep); `chapter_02/02.08-…` (grep)
8. TODO files: `chapter_08/TODO.md`, `chapter_00/TODO.md` (grep)
9. `08.00-index.md`, `THEORY-MAP.md`, `CONCEPT-REGISTER.tsv` (grep)
10. Sources:
    - S0603, S0604, S0605, S0606 and S0607, read during step 1 and re-searched by script;
    - S0602, `brainstorming/synthesis/EXTRACTION-LEDGER.md`, lines L48–50, L105, L239 and L312 only;
    - `CORPUS-ALLOWED.tsv`, one grep per S-ID for S0205, S0594, S0596, S0600, S0602 and S0599.
11. The methodology files (`REVIEWER-INSTRUCTIONS.md`, `RULEBOOK-v1.5.md`) were read in step 1, in this same session. I did not re-open them.

## Commands run
- `wc -l` on the window's administration files and on the home sections.
- `grep -nE` on `COPY-LIST-STEP2.txt` to obtain the home file paths.
- `grep -nP "\t<S-ID>\t"` on `CORPUS-ALLOWED.tsv` for the six S-IDs.
- `grep` and `sed -n` on the home files listed above, for specific lines.
- `grep -nF "8.158"` on the theory map, the index, both TODO files, the register, the outline and THEMES.
- `awk` over the register's `book_location` column.
- The scratch script `c164-w1-quotes.py`, run with `python3 -I`. It locates the draft's quotations in S0603–S0607 and writes `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/c164-w1-quotes.txt`. It found every quoted phrase in my share in the sources, except paraphrases and phrases that span a line break.
- Copied the files on `COPY-LIST-STEP2.txt`, one by one, to `…/scratchpad/c164-w1-copy/`, using the brief's loop.
- Ran `python3 -I tmp/tools/inbound_citations.py "§8.158 C1" "§8.158 C2" "§8.158"` on that copy.

No git commands, globs, recursive searches or directory listings. No edits.
