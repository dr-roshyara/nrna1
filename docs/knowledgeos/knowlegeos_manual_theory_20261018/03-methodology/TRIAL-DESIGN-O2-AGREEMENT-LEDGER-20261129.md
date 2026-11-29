# O-2: agreement-ledger trial (design, for the Principal's decision)

| Field | Value |
|---|---|
| Status | **Proposed by the Governance Engineer.** Candidate O-2 of `PROPOSAL-RULE-OPTIMIZATION-REVIEW-20261129.md`. **Nothing changes until the Principal decides.** Rulebook v1.4 unchanged; the trial is a bounded working instruction, reversible |
| Principle | **The ledger compresses recording, not judgement.** Every source idea is still read, judged against the book and reviewed |
| Baseline | C140, C141 (normal windows, suspend excluded); findings C138–C141 (20, 15, 19, 17; high 4, 2, 3, 1) |

## 1. What a ledger row is, and what it is not

A section already has a one-line form for supporting devices and records of the estate (W8). The trial adds one table, **"Agreement ledger"**, after the claims:

| Column | Content |
|---|---|
| Source | S-ID and line(s) |
| Idea | one line, in the source's terms |
| Book home | § and claim, with line, **read before the row is written** |
| Agreement | one of the book's existing forms: *agreed* · *agreed in form only* · *agreed in direction only* · *agreed for X only* (X named) |
| Qualification | what the source adds, limits or assumes; **"none" written out**, never left blank |

**Not a row (stays a prose claim):** any divergence; any idea that changes a home's scope, condition or strength; a new idea; a source idea that maps onto an open question (W10 list) or a pending Principal decision; a qualification that needs more than one line. **When in doubt, prose.**

## 2. How refinements and qualifications are kept

- The *Agreement* column carries the scope restriction (the class the planted-gap tests show is easiest to lose); "agreed" alone means no restriction applies, which the reviewer checks.
- The *Qualification* column records what the source adds; a source qualifier missing from both columns is a finding.
- Rows cite a home the drafter has read; a row whose home does not say what the row claims is a finding (the recurring "home cited for what it does not say").

## 3. How the blind inventory catches omissions

- **Step 1 is unchanged:** W's blind inventory of each source, made without the draft.
- **Step 2 adds one mapping:** every inventory item is matched to a claim or a ledger row. An item with neither is an omission finding. An item whose reading differs from its row's *Agreement* or *Qualification* is a finding.
- The next consolidation (S0503–S0527, which contains the trial windows) checks the trial sections against the inventories; that check is carried already (carry list S0503–S0527, item 1).

## 4. Measures

Per trial window, against the baseline: section length (lines); drafting, step-2 and settlement time (suspend periods excluded by the GE from the system journal); findings by kind (wrong home, qualification lost, omission, other), with severity; ledger rows and prose claims counted; inventory items matched to rows.

## 5. What counts as failure (the trial stops or is rejected)

- **Stop at once:** a critical finding caused by a ledger row.
- **Rejected:** in two or more windows, a high finding of the kind "qualification lost" or "omission" in a ledger row; or omissions above the baseline rate; or no reduction of at least 20% in step-2 plus settlement time across the five windows; or a reviewer reports that rows cannot be checked.
- **Success** needs all of: no stop, none of the rejection conditions, and the consolidation's check finds no ledger-row defect missed at the window reviews more often than for prose claims.

## 6. How it is reverted

- Ledger rows are ordinary section text, reviewed and settled like any claim. Stopping means the next window drafts in prose again; nothing is migrated.
- Settled trial sections stay valid. If the evaluation finds a defect pattern, the consolidation rewrites the affected rows as prose under R3.
- No register, kind, concept status or review step changes, apart from the step-2 mapping in §3.

## 7. Scope and timing

- **Five consecutive windows** from the first window after the Principal's decision (C142 runs under the current rules).
- The Professor drafts; W reviews; the GE evaluates from the records and reports with the next consolidation's results. No other trial runs alongside (O-3 is a test design, decided separately).

## 8. Decision

> "O-2 trial approved as designed in `TRIAL-DESIGN-O2-AGREEMENT-LEDGER-20261129.md`: five windows from the next window after this decision; stop and failure rules as §5; evaluated by the Governance Engineer with the S0503–S0527 consolidation."

Alternatives: (b) approve with changes; (c) not now.

## 9. The Governance Engineer's classification under §5 (2026-11-29T08:43:47Z)

Checked in the review reports of the first three trial windows:

| Window | Finding | Kind under §5 | Counts |
|---|---|---|---|
| C143 (S0507) | W-03, high: rows L4 and L10 map ideas onto **open forks** (F24, F6) as agreement; §1 requires prose for anything touching an open question | omission / should have been prose (an open fork shown as agreed) | yes |
| C144 (S0508) | W-01, high: row L6 "agreed, qualification none" drops the source's regime-relative strength; its home does not say what the row claims | qualification lost | yes |
| C145 (S0509–S0513) | W-01, high: row L4 "agreed in form" for a test the book says decides necessity, not placement | qualification lost / should have been prose | yes |

**The rejection condition of §5 is met: three of three windows** (two needed). No critical finding, so the stop-at-once rule did not fire. Findings also rose against the baseline (C143 26 with 3 high, C144 24 with 2 high, against 15–20 in C138–C141); the ledger rows carried most of them (wrong homes, qualifiers missing, "agreed" where a restriction applies).

**Ruling: O-2 is rejected.** Windows return to prose from C146. Ledger rows already settled in C143–C145 stay as settled text and are checked by the S0503–S0527 consolidation (§6); the full evaluation, with times, is reported with it.
