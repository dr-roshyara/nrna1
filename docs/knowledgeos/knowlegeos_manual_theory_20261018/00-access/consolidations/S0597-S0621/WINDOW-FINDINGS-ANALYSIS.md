# Consolidation S0597–S0621: analysis of the window-review findings (the Professor; before the settlement proposal)

*2026-12-02. Asked by the Principal's direction of 2026-12-02 (decision record): "prepare the analysis of the span's 169 window-review findings by type, severity, confirmation, source location and theoretical consequence, compared with C157–C161's 100 and accounting for source composition and review scope". Placed in `00-access/`, which no reviewer of this consolidation may open; it is input to the settlement proposal, not to the reviews. Extended under the Principal's later instruction of the same day, which added responsibility, six aspects, source length and reviewer arrangements, and an integration-review check of a sample of the coding: "Raw counts are not quality scores." Counts only: no causal claim, no rule or experiment change proposed. The coded rows are in `FINDINGS-CODED.tsv` beside this file.*

## 1. Data and method

- **Population.** Every row of the disposition table of each window's `SETTLEMENT.md`, grouped IDs expanded (for example "W-12–W-14" is three rows). **A** = C157–C161 (§8.151–§8.155): 100. **B** = C162–C168 (§8.156–§8.162): 169. Both totals match the counts on record.
- **Duplicates.** At C161, C164 and C167 two window reviewers read the same section. Ten B rows and one A row are settled as the same defect as another reviewer's row ("As W1-05", "(with W2-03)", "annotated as W1-15"); each pair is counted once in the **unique** counts. A: 99 unique. B: 159 unique (C164 2, C167 8). The rows themselves are kept, marked, in the TSV.
- **Confirmation.** This is confirmation **at window settlement** only. A: 99 accepted, 1 "Answered" (C160 W-16, the order stated was right; it is counted as a finding, not a defect). B: 167 accepted, 2 "accepted in part" (C163 W-06, C167 W2-13). Consolidation confirmation for B is this consolidation's integration review, so it is pending. For A, the last integration found residual defects in settled text. That fact is recorded there; it is not joined here, row by row.
- **Type.**
  - B's type is the §10 class the settlement recorded, normalised: MH missed home · HM home misapplied or source narrowed · DQ dropped qualifier · OL overstated lineage · OT other theory. ADM (record, form or administration) and ROLE (role tag) were split out of "other".
  - A recorded no class. **A's types are my hand coding after the fact [I],** from the finding text and its disposition, using the same definitions.
- **Location.** Where in the section the defect sat, coded by hand:
  - claims;
  - reconstruction/coverage;
  - restatements only (summary, index row, map line);
  - tail (.4–.6);
  - anchors/quotations;
  - records;
  - role tags.
- **Theoretical consequence.** What settling the finding changed, coded by hand:
  - verdict changed;
  - scope or qualifier;
  - lineage or standing;
  - home added or corrected;
  - content added;
  - fidelity only (wording, anchor; no theory change);
  - none (record or tag).

  The first five are called **theory-changing** below.
- **Responsibility.** Where the defect arose, coded by hand:
  - **D:** the window's draft text;
  - **R:** the Professor's window records (WINDOW-NOTES, W10-DEPENDENCY, STAGE-EVENTS, TODO rows, header pointers);
  - **S:** an earlier settlement's edit or its X-2 row;
  - **O:** draft text that was right when written but outdated by a settlement made during drafting (W9 overlap);
  - **P:** a reading or tool process (the concatenated reads that offset anchors).

  This is the origin of the defect, not the person to blame. Every row's author is the Professor, except P, where the cause is a process.
- **Aspects.** Several are coded where several apply:
  - **SU:** source understanding and extraction;
  - **RA:** reconstruction of arguments and relationships;
  - **DR:** derivation and reasoning;
  - **PI:** placement and integration (homes, mapping, roles, open-question routing);
  - **EV:** epistemic verification (qualifiers, status, standing, lineage evidence, quotation and anchor fidelity);
  - **AE:** administrative execution.

  The coding starts from a default per type (MH → PI; HM → PI and SU; DQ, OL → EV; ROLE → PI; ADM → AE). Every "other" row (74) and 21 rows of the other types were coded from the finding text.
- **The coding and its limit.**
  - I fixed the scheme before coding. A rule coder was tried first and checked against a blind hand sample of 40 rows. It agreed on 26 of 40 locations and 32 of 40 consequences, so it was rejected, and all 269 rows were coded by hand.
  - There is a single coder and no second-coder agreement figure. Location and consequence are therefore judgements [I]; type is a record for B and a judgement for A.
- **Composition.** Each window's sources are classed by what they are:
  - **records**: earlier review records, settlements and census or extraction records of this project (C161, C162, C163, C164, C166, C168);
  - **analyses**: long adviser replies, extraction and census material (C157–C160, C165, C167).

  The class is per window, by its majority source.

## 2. Windows

| Window | Span | Sources (kind) | Source lines | Section lines | Reviewers | Findings | Unique | High | Per 1,000 source lines | Per 1,000 section lines | Per review | Unique theory-changing |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| C157 | A | 4 (analyses) | 3,124 | 121 | 1 | 21 | 21 | 9 | 6.7 | 174 | 21.0 | 17 |
| C158 | A | 3 (analyses) | 3,104 | 94 | 1 | 19 | 19 | 5 | 6.1 | 202 | 19.0 | 15 |
| C159 | A | 5 (analyses) | 3,734 | 103 | 1 | 15 | 15 | 0 | 4.0 | 146 | 15.0 | 7 |
| C160 | A | 3 (analyses) | 1,544 | 89 | 1 | 17 | 17 | 3 | 11.0 | 191 | 17.0 | 10 |
| C161 | A | 10 (records) | 758 | 91 | 2 | 28 | 27 | 6 | 36.9 | 308 | 14.0 | 21 |
| C162 | B | 5 (records) | 338 | 81 | 1 | 15 | 15 | 3 | 44.4 | 185 | 15.0 | 10 |
| C163 | B | 1 (records) | 412 | 80 | 1 | 17 | 17 | 3 | 41.3 | 213 | 17.0 | 15 |
| C164 | B | 10 (records) | 1,067 | 100 | 2 | 40 | 38 | 7 | 37.5 | 400 | 20.0 | 28 |
| C165 | B | 1 (analyses) | 278 | 62 | 1 | 17 | 17 | 3 | 61.2 | 274 | 17.0 | 12 |
| C166 | B | 6 (records) | 745 | 88 | 1 | 21 | 21 | 4 | 28.2 | 239 | 21.0 | 17 |
| C167 | B | 1 (analyses) | 1,776 | 91 | 2 | 42 | 34 | 7 | 23.6 | 462 | 21.0 | 27 |
| C168 | B | 1 (records) | 80 | 69 | 1 | 17 | 17 | 2 | 212.5 | 246 | 17.0 | 14 |

## 3. The two spans

| | A (C157–C161) | B (C162–C168) |
|---|---|---|
| Windows · reviews | 5 · 6 | 7 · 9 |
| Source lines · section lines | 12,264 · 498 | 4,696 · 571 |
| Findings · unique | 100 · 99 | 169 · 159 |
| High severity (unique) | 23 | 29 |
| Findings per 1,000 source lines | 8.2 | 36.0 |
| Findings per 1,000 section lines | 201 | 296 |
| Findings per review | 16.7 | 18.8 |
| High per review | 3.8 | 3.2 |
| Unique theory-changing · per window | 70 · 14.0 | 123 · 17.6 |

**Unique findings by type** (share of the span in brackets):

| Type | A | B |
|---|---|---|
| OT other theory | 29 (29%) | 41 (26%) |
| MH missed home | 24 (24%) | 30 (19%) |
| HM home misapplied or source narrowed | 15 (15%) | 33 (21%) |
| DQ dropped qualifier | 6 (6%) | 25 (16%) |
| OL overstated lineage | 5 (5%) | 7 (4%) |
| ADM record or form | 12 (12%) | 15 (9%) |
| ROLE role tag | 8 (8%) | 8 (5%) |

**High severity by type** (unique): A: MH 10, OT 5, HM 4, DQ 2, OL 2. B: HM 13, MH 7, OT 4, OL 3, DQ 2.

**Location** (unique):

| Location | A | B |
|---|---|---|
| claims | 52 | 96 |
| reconstruction/coverage | 17 | 13 |
| records | 12 | 16 |
| tail (.4–.6) | 6 | 12 |
| restatements only | 4 | 11 |
| role tags | 8 | 8 |
| anchors/quotations | 0 | 3 |

- **High severity by location:**
  - A: claims 19, reconstruction 3, tail 1.
  - B: claims 25, anchors 2, restatements 2.
- **Reconstruction and coverage findings:** A 17 (13 of them OT), B 13 (11 OT).
- **Dropped qualifiers:** 7 of B's 25 sat only in a restatement (summary, index row or map line); in A, 1 of 6 did.

**Theoretical consequence** (unique):

| Consequence | A | B |
|---|---|---|
| home added or corrected | 27 | 29 |
| scope or qualifier | 14 | 36 |
| content added | 13 | 21 |
| verdict changed | 11 | 18 |
| lineage or standing | 5 | 19 |
| fidelity only | 9 | 13 |
| none (record or tag) | 20 | 23 |

**High severity by consequence** (unique):
- A: verdict 9, home 5, scope 5, content 2, lineage 2.
- B: verdict 10, lineage 8, content 4, scope 3, fidelity 2, home 2.

**Type by consequence** (unique; the larger cells):
- **HM.** In B: 13 verdict changes, 7 scope, 5 lineage, 5 home. In A: 12 home, 3 verdict.
- **MH:** mostly home added in both spans (A 15, B 22).
- **DQ:** scope or qualifier in both spans (A 6, B 21).

**Responsibility** (unique):

| | A | B |
|---|---|---|
| D, draft text | 87 | 136 |
| R, window records | 11 | 6 |
| S, earlier settlement edit or X-2 row | 1 | 6 |
| O, outdated by a settlement during drafting (W9) | 0 | 9 |
| P, reading or tool process | 0 | 2 |

- **O rows:** 9, in C164, C165, C167 and C168, three of them high (C167 W2-03, W2-05, W2-06).
  - The settlement record says six of C167's seven highs repeated defects that C165 had just corrected. My coding marks three as O, because only those name the settled correction in their text.
  - The other three are coded D, so the O count is a lower bound.
- **S rows:** 6, of which 5 are window reviewers checking X-2 rows (C163 W-17, C164 W1-19, W1-20, W2-19, C165 W1-16) and one is a dropped label in an X-2 row (C168 W1-17).
- **P rows:** 2, both the anchor offsets at C164.

**Aspects** (unique; a finding counts under every aspect it has):

| Aspect | A (n=99) | B (n=159) | High, A | High, B |
|---|---|---|---|---|
| SU source understanding and extraction | 32 (32%) | 53 (33%) | 6 | 10 |
| RA reconstruction of arguments and relationships | 7 (7%) | 9 (6%) | 1 | 0 |
| DR derivation and reasoning | 10 (10%) | 10 (6%) | 3 | 4 |
| PI placement and integration | 55 (56%) | 88 (55%) | 15 | 20 |
| EV epistemic verification | 18 (18%) | 51 (32%) | 5 | 10 |
| AE administrative execution | 12 (12%) | 18 (11%) | 0 | 2 |
| more than one aspect | 35 | 69 | | |

- **Change between the spans:** the only large shift is EV, from 18% to 32%. It is carried by dropped qualifiers (25), and by the quotation, status and lineage findings among the "other" rows (13).
- **Stable shares:** PI and SU hold their share; RA and DR are small in both spans.
- **Reconstruction findings:** RA counts only findings of a connection missed or broken. Extraction omissions found against the inventory count as SU and RA together (B: 7 rows).

## 4. Composition and review scope

**Source composition.** The two spans differ in what was read, so the raw rate per source line is not comparable.

| Kind | Span | Windows | Source lines | Findings | Per 1,000 source lines | Per 1,000 section lines | Per review |
|---|---|---|---|---|---|---|---|
| records | A (C161) | 1 | 758 | 28 | 36.9 | 308 | 14.0 |
| records | B | 5 | 2,642 | 110 | 41.6 | 263 | 18.3 |
| analyses | A (C157–C160) | 4 | 11,506 | 72 | 6.3 | 177 | 18.0 |
| analyses | B (C165, C167) | 2 | 2,054 | 59 | 28.7 | 386 | 19.7 |

- **Within kind, records:** the rates of A's one records window and B's five are close (36.9 and 41.6 per 1,000 source lines).
- **Within kind, analyses:** A's rate is about a fifth of B's. A's analyses windows read 2,900 lines a window on average; B's read 1,000.
- **Per review:** findings stay within 14–21 in every window, whatever the source length (80 to 3,734 lines).

Taken together, the counts are consistent with a per-review yield that depends little on how much source was read. That is a description of the counts [I]. It does not show whether the long windows held fewer defects or had defects left unfound. This consolidation's findings on A's and B's text are the only evidence that could separate the two, and only in part.

**Source length** (both spans together, unique findings; bands by window source lines):

| Band | Windows | Source lines | Reviews | Findings | Per 1,000 source lines | Per review | EV share | PI share |
|---|---|---|---|---|---|---|---|---|
| under 500 | C162, C163, C165, C168 | 1,108 | 4 | 66 | 59.6 | 16.5 | 38% | 56% |
| 500–1,500 | C161, C164, C166 | 2,570 | 5 | 86 | 33.5 | 17.2 | 28% | 49% |
| over 1,500 | C157–C160, C167 | 13,282 | 6 | 106 | 8.0 | 17.7 | 19% | 60% |

The rate per source line falls by a factor of about seven from the short band to the long one, while findings per review hardly move (16.5 to 17.7). The long band holds all of A's analyses windows and one of B's, so length and span are not separable here.

**Reviewer arrangements:**

| | Windows | Reviews | Findings (unique) | Per review | Per 1,000 source lines |
|---|---|---|---|---|---|
| A, one reviewer | C157–C160 | 4 | 72 | 18.0 | 6.3 |
| A, two reviewers | C161 | 2 | 27 | 13.5 | 35.6 |
| B, one reviewer | C162, C163, C165, C166, C168 | 5 | 87 | 17.4 | 47.0 |
| B, two reviewers | C164, C167 | 4 | 72 | 18.0 | 25.3 |

- **Paired windows, per reviewer:**

  | Window | W1 findings | W2 findings | W1 high | W2 high | Settled as one defect |
  |---|---|---|---|---|---|
  | C161 | 13 | 15 | 1 | 5 | 1 |
  | C164 | 20 | 20 | 2 | 5 | 2 |
  | C167 | 22 | 20 | 1 | 6 | 8 |

- **Overlap:** a second reader added almost a full second set of findings; the two sets overlapped in 1, 2 and 8 findings.
- **High severity:** in all three windows the second reader rated more findings high. The record here does not say whether this comes from the reader, the model, the half of the sources each read, or severity calibration [I].

**Review scope (what changed between A and B, all at once).**
1. **Rules.** B was read under Rulebook v1.5 (from C162 on).
2. **New duties for the window review.** These are:
   - the §10 class on every finding;
   - Part B checked by hand **before** the tool's flags;
   - the checklist of recurring defects, which names dropped qualifiers, home misapplied and overstated lineage;
   - the extraction list (§2 step 1a) and the TODO.md unhomed entries (§2 step 1b);
   - the X-2 settlement-edit rows;
   - changed theory listed in full (§2 step 9).
3. **Two reviewers.** C164 and C167 in B (and C161 in A) had two.
4. **The briefs.** Generated briefs still carried v1.4 wording, a recorded finding (HANDOVER-S0622 §4).
5. **Order of work.** Some B drafts were written while the previous window was in review (W9).

The shifts in B are exactly what the added duties point at:
- dropped qualifiers rose from 6 to 25, and those found only in restatements from 1 to 7;
- home misapplied rose from 15 to 33, 13 of them verdict changes;
- lineage or standing consequences rose from 5 to 19.

None of these shifts can be assigned to any single change. They may come from the duties, from the sources, from the reviewers, or from the instrument: B's type is the reviewer's settled class, A's is my later coding.

**Paired reviews.** In the three paired windows, duplicates were few (C161 1 of 28, C164 2 of 40, C167 8 of 42). Each reviewer of a pair found mostly what the other did not. This consolidation's paired check (integration task 2) will give the confirmed overlap.

## 5. What the settlement proposal can take from this

These are inputs to the settlement proposal, not proposals in themselves.

1. **Where the integration review should look hardest:**
   - HM findings with a changed verdict (13 of B's 29 high);
   - dropped qualifiers that sit in restatements only (7);
   - lineage or standing (19).

   The integration's check 7 (K12) and check 8 (the checklist) already ask for these classes. A recurrence there, in settled text, would be the evidence that window settlement is not catching them.
2. **The source-rate difference is not evidence of better or worse drafting.** Compare by kind, and by review; never by span.
3. **For X-3 and X-2:** this analysis tags no reconstruction misses and checks no settlement-edit rows; integration tasks 10 and 16 do. 30 findings (A 17, B 13) are reconstruction or coverage findings at window level. They are the rows to compare with the X-3 tags when those arrive.
4. **The integration reviewer's check of the coding:**
   - Integration check 20 has the integration reviewer code a random stratified sample of 40 of B's unique findings, blind (seed 20261202; C162 4, C163 4, C164 10, C165 4, C166 5, C167 8, C168 5).
   - My codes for those 40 are in `CLASSIFICATION-SAMPLE-PROFESSOR.tsv`. They are given to the integration reviewer, with `CLASSIFICATION-CHECK-FOLLOWUP.md`, only after its report is saved.
   - The agreement counts per field will qualify every table above. Until then, every code here is a single coder's judgement.
5. **Raw counts are not quality scores.** A window with more findings was not drafted worse. Its sources, its reviewers and its review duties differ.
6. **Limits:**
   - one coder;
   - A's types after the fact;
   - confirmation only at window settlement;
   - one reading of span composition, by window majority;
   - B's counts depend on the review duties, which changed with v1.5.

Traceability: SETTLEMENT.md disposition tables of C157–C168; their REVIEW-REPORT files for the finding text; window statistics from each window's source list and section file. The coded rows are in `FINDINGS-CODED.tsv`.
