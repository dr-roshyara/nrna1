# Consolidation S0597–S0621: analysis of the window-review findings (the Professor; before the settlement proposal)

*2026-12-02. Asked by the Principal's direction of 2026-12-02 (decision record): "prepare the analysis of the span's 169 window-review findings by type, severity, confirmation, source location and theoretical consequence, compared with C157–C161's 100 and accounting for source composition and review scope". Placed in `00-access/`, which no reviewer of this consolidation may open; it is input to the settlement proposal, not to the reviews. Counts only: no causal claim, no rule or experiment change proposed. The coded rows are in `FINDINGS-CODED.tsv` beside this file.*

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
4. **Limits:**
   - one coder;
   - A's types after the fact;
   - confirmation only at window settlement;
   - one reading of span composition, by window majority;
   - B's counts depend on the review duties, which changed with v1.5.

Traceability: SETTLEMENT.md disposition tables of C157–C168; their REVIEW-REPORT files for the finding text; window statistics from each window's source list and section file. The coded rows are in `FINDINGS-CODED.tsv`.
