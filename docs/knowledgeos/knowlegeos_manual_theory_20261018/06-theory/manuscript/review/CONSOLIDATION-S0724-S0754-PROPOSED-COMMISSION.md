# Consolidation S0724–S0754: proposed commission (for the Principal's authorisation)

*2026-12-05 (UTC). The Governance Engineer (session nrna1-bf), in the form of `CONSOLIDATION-S0685-S0723-PROPOSED-COMMISSION.md`, under Rulebook v1.7 §12 and §13. **This is a proposal. Nothing in it is started, frozen or dispatched.** Where it differs from the rulebook, the rulebook wins. The Professor for this consolidation is session nrna1-81, named by the Principal in this GE's channel; the direct line has been tested both ways and carries routine items only. All paths are relative to `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/` unless they begin otherwise. Labels: **[V]** from the records · **[I]** the GE's reading · **[U]** not established.*

## 1. Why it is due [V]

`close_source.py --position`, as the Professor's handover `../HANDOVER-S0755.md` reports it: 25 of 25 read in order since the last settled consolidation (S0723); DUE; the next full or skim source is refused. Reading position S0754. This is the **first v1.7 consolidation**, the new baseline of every findings-based series (v1.7 §13, [P5] for the v1.7 transition). All four windows are settled under v1.7, each with one verifier (V1, Sonnet):

| Window | Sources | Section | Settled |
|---|---|---|---|
| C201 | S0724–S0730 | §8.195 | `6a8a08ff6` |
| C202 | S0731, S0733–S0736 | §8.196 | `f5a795896` |
| C203 | S0737–S0741, S0743–S0745 | §8.197 | `1d9c90d16` |
| C204 | S0746–S0749, S0754 | §8.198 | `d848edbe3` |

Not read: S0732 and S0742 (no corpus row); S0750–S0753 (on `EXCLUDED-CORPUS.tsv`, passed unopened). The GE audit of 2026-12-05 (GE-HANDOVER-20261205-C204 §4) found every allowed source with one start time and one reading-log row, and every gap explained.

## 2. Proposed scope

### 2.1 Sections
- **Rotation (for the Principal, Q1):** by `BOOK-OUTLINE.md`'s rotation table, the chapter reviewed longest ago after Ch. 9 (S0685–S0723) is **Ch. 10 in full** (`chapter_10/`, §10.00–§10.05 with its change log and TODO; about 1,337 lines), the fourth cycle, last reviewed in full at S0528–S0570. [I] The table's order is followed. The GE proposes no change to it.
- **Written in this span:** §8.195–§8.198 in full (about 458 lines); their index rows (`chapter_08/08.00-index.md` L210–213); the change-log rows C201–C204 (`chapter_08/08.99-change-log.md` L392–395); the THEORY-MAP window lines C201–C204 (`../THEORY-MAP.md` L369–372) and the counts line written for this consolidation.
- **Passages changed by the span's settlements outside §8.195–§8.198:** listed from the four settlements' R3 records and confirmed by a search before the freeze.
- **Items carried:** `CARRY-TO-S0724-ONWARD.md`, each item placed in the commission that owns it; the open points of the four settlements (C204 §10 items 1–5; HANDOVER-S0746 §2 for C203).
- **Chapter summaries** (K3): a block for this span in `SUMMARIES/08.SUMMARY.md`, written before the freeze; `SUMMARIES/10.SUMMARY.md` as it stands, with the rotation.
- **SEQ order** of Ch. 10 and of §8.195–§8.198.

### 2.2 Concepts
- Homed in Ch. 10 (by `book_location` in the frozen register): a verdict each, a second and independent one for the VALIDATED; INVALID checked as restated.
- Homed in §8.195–§8.198: listed from the frozen register before the freeze (C204 added none). Concepts cited there are checked for correct use only.

### 2.3 Coverage basis
The four windows' step-1 inventories, one each: `C201-S0724-S0730/STEP1-INVENTORY-W1.md`, `C202-S0731-S0736/STEP1-INVENTORY-W1.md`, `C203-S0737-S0745/STEP1-INVENTORY-W1.md`, `C204-S0746-S0754/STEP1-INVENTORY-W1.md` (the Professor confirms the file names in SCOPE.md). Each item is marked COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED. The integration review disposes of every row marked MISSING or DISTORTED (v1.7 §12).

### 2.4 Sources
S0724–S0754 in index order, allowed ones only. The never-open list is unchanged. No reading past S0754. The access rules of C204 hold for every reader: full paths only, no glob even in a helper command, no `cd` followed by a relative path, no path built from a shell variable, no git history.

## 3. Proposed review design (v1.7 §12)

- **Rotated chapter:** Ch. 10 split between readers by size, as at S0685–S0723 (about 1,000–1,600 lines each), each part read in full by **one full reader**.
- **Span sections:** §8.195–§8.198 with their index rows, map lines and change-log rows: reader D, then reader D2, **a second reader blind to D, dispatched on a different model** (the dispatch is recorded; whether it actually ran on that model is not verified).
- **Concordance (K6):** 10–20 high-risk defined terms (`C3-TERMS.tsv`), chosen from the senses the span's windows corrected or carried; every line is judged consistent, ambiguous, inconsistent or qualified.
- **Qualifier check:** the GE runs Part A over the scope; every reader does Part B; the integration tallies the flags' dispositions.
- **Integration review:** verifies every report on the frozen copy and the sources; resolves conflicts; records the D/D2 overlap (both / D only / D2 only); dispositions every R3 line and every MISSING or DISTORTED row; reports each carry item's state; writes the carry list; lists the development agenda (v1.7 §12). It is the first coder of every confirmed finding. A second coder codes blind wherever a figure is reported (§10).
- **Briefs** follow `03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md`. The GE checks them against G1–G8 before any reader starts (as at S0685–S0723).
- **Settlement** in Parts, with one independent fidelity verifier per stage-2 Part, on Sonnet and commissioned by the GE (v1.7 §6.5; decision 2026-12-04T14:48:21Z). The GE writes and commits its string check and its settled-status check while they fail, before the Professor applies fixes or writes status lines.
- **Readers' model and roster** are fixed in the commissions after authorisation. No reader is the Professor, and none reviewed a window of this span.

## 4. Planted-gap test (for the Principal, Q3)

- **[V] The rule:** "a planted-gap test at every second consolidation" (v1.7 §12). S0651–S0684 carried one; S0685–S0723 did not (withdrawn, 2026-12-04T11:43:59Z). **By the rule, a test is due at this consolidation.**
- **If it runs:** v1.7 §12 items 1–7 apply. The GE makes 3–4 plants, aimed first at the classes missed so far, in a frozen copy of the whole book; an independent check confirms the build; the key and file list are sealed with sha256 in the access record; preparation commit subjects are neutral; scoring follows once all reports are saved; settlement runs in two stages. The protocol goes to the Principal **before anything is commissioned** (K1), and the Principal hears the build check's result before readers start. The plants are the GE's, never the Professor's.
- **[I] An effect on X-7's measures:** plants in §8.195–§8.198 would add known defects to the span sections. To keep "residual defects in X-7 windows' sections" clean, plants are either placed outside those sections, or the plant sites are subtracted from the count. The GE recommends the subtraction and records it in the score.
- **If withdrawn:** the frozen copy equals the working book, built and verified by the GE file by file.

## 5. X-7 (for the Principal, Q2 and Q4)

**Q2: does X-7 continue or stop?** v1.7 §13 (X-7, *Runs*) ends X-7 at this consolidation unless the Principal continues it. If it stops, §3's standing limits (5 sources, about 4,000 lines) apply from S0755. The decision question v1.7 sets is: tokens per source and the quality measures side by side, against the cost of the larger window. The measures below provide that table for the integration's results.

**Q4: the measures, counted as at S0685–S0723.** Each measure is counted from the same kind of record by the same rule as at the v1.6 consolidation S0685–S0723 (windows C194–C200). Where the v1.6 records lack the figure, the GE recomputes the v1.6 comparator by the same rule **before** counting the v1.7 figure, writes the rule into a check first, and labels any remaining difference. Every comparison crosses the v1.7 series break, so it shows a changed method and a changed instrument together, never a change in quality alone (v1.7 §13).

| # | Measure | How it was counted at S0685–S0723 [V] | How it is counted here | Not like for like [I] |
|---|---|---|---|---|
| M1 | **Tokens per source and per 1,000 lines** | Weighted tokens of each settlement cycle from the local session records (input ×1, cache writes ×1.25, cache reads ×0.1, output ×5; `03-methodology/BASELINE-COST-QUALITY-C194-C198-20261204.md`, `WINDOW-SIZE-EVIDENCE-C194-C200-20261204.md`): C194–C199; C200 not measured | The same weights and the same records. Cycle = previous settlement commit to this window's settlement commit, summed over the Professor's and the GE's sessions and their agents. Divided by sources read and by lines read (copies counted once, as each settlement's §6 states) | v1.6 cycles overlap windows, so only span totals are exact. v1.7 runs one fresh session per window. The GE's own session was not counted at v1.6 and is reported apart here. The consolidation's own K11 table (harness usage per run, as SETTLEMENT §7 at S0685–S0723) is kept as a separate series |
| M2 | **V1 rows faithful in part and not faithful** | The V1 report's edit rows, all rows (evidence note: C194–C199) | (a) all rows, comparable to v1.6; (b) **claim rows only**, the X-7 measure. Before counting, the GE recounts the claim rows of C194–C199 by the same rule so that (b) also has a comparator | v1.6 figures are over all rows (v1.7 §13: a reference, not a baseline). v1.7 has no V2, so V2's share is not measured |
| M3 | **Step-2 findings per 1,000 lines, by class** | Each window SETTLEMENT §6: findings by the raising reviewer's class (MH, HM, DQ, OL, OT), per 1,000 lines read, and per 1,000 distinct lines where copies existed | The same rule. For C201–C204 the classes are taken from each disposition table's class column, because v1.7 settlements' §6 gives totals only. Denominator as the settlement states it (C204: 2,649, copies counted once) | A6 changed the severity boundary (high figures are a broken series). Per-window classes are the reviewer's and stay provisional until coded |
| M4 | **Reconstruction-miss codes** | The integration's coding table (INTEGRATION-REPORT §10), span findings only; the Ch. 9 codes were kept out as reader codes (Q2 option (ii), 2026-12-04T13:49:20Z). Span findings coded with an RM class: 10 (home misapplied 2; limitation omitted 2; content misstated 1; contribution not integrated 2; relationship missed 3) | The same: the integration as first coder of the span findings, a blind second coder for any figure reported, rotated-chapter codes kept apart | One count per consolidation. The codes are in force since v1.6, so the instrument is the same |
| M5 | **MISSING and DISTORTED coverage rows** | INTEGRATION-REPORT §9: 14 rows marked (MISSING 11, DISTORTED 3); dispositions: 7 findings, 7 JUSTIFIABLY EXCLUDED | The same table form, counted by reader mark and by disposition, rows counted per reader as at S0685–S0723 | Four inventories here against seven there; counts, not rates |
| M6 | **Residual defects in X-7 windows' sections** | Confirmed findings located in the span sections and their records (INTEGRATION-REPORT §1; SETTLEMENT-PROPOSAL §0, the span group), rejected findings excluded; the lower bound of defects in text a verifier had judged faithful (§11: 4, or 5 with I-04) | The same rule for §8.195–§8.198: confirmed findings after disposition, rejected excluded, plant sites subtracted if a test runs; per 1,000 section lines; with the same verifier lower bound | Fewer, larger windows and fewer section lines; with one verifier per window, its lower bound is not comparable with v1.6's V1 + V2 |

The GE delivers these as one **measurement sheet** at settlement, with each figure's record and line, before the Principal's X-7 decision. A check written first (RED) recomputes M1–M6 from the records.

## 6. X-1 (for the Principal, Q5)

X-1 runs from S0724 under v1.7. v1.7 §13 compares it only within v1.7 spans from this consolidation, the new baseline. Whether it continues is the Principal's decision at this settlement. The fresh session per window (2026-12-04T07:29:14Z) is a standing operational decision, not part of X-1.

## 7. Questions for the Principal

1. **Rotation:** Ch. 10 in full, as the table gives it? (Or another chapter.)
2. **X-7:** continue past this consolidation, or stop (back to §3's standing limits from S0755)? The GE recommends deciding this at settlement, on the measurement sheet, not now; for now the GE asks only that the measures be authorised.
3. **Planted-gap test:** run it (due by the rule), with plants kept out of the residual-defect count as in §4; or withdraw it?
4. **X-7 measures:** authorise M1–M6 as defined in §5, including the GE's recount of the v1.6 comparators (claim rows in M2; cycles in M1) before the v1.7 figures are counted?
5. **X-1:** decide at settlement (the GE's recommendation), as at S0685–S0723?
6. **Open items not ruled:** C204 SETTLEMENT §7 and §10; GE-HANDOVER-20261205-C204 §2 (including the previous GE's glob); the C203 and C202 items (GE-HANDOVER-20261204-C203 §2.1–§2.2). Are any of them to be settled inside this consolidation, or do they stay open?

## 8. Not in this commission

X-4, X-5 and X-6 (each by its own approval line); v1.8 proposals; any reading past S0754.

**Traceability:** Rulebook v1.7 §12, §13; `CONSOLIDATION-S0685-S0723-PROPOSED-COMMISSION.md` (form); `CONSOLIDATION-S0685-S0723-PREPARATION-HANDOVER.md` §3 (the GE's tasks after authorisation); `03-methodology/GE-HANDOVER-20261205-C204.md`; `../HANDOVER-S0755.md`; window settlements C201–C204; S0685–S0723 `SETTLEMENT.md`, `SETTLEMENT-PROPOSAL.md`, `INTEGRATION-REPORT.md`; `BOOK-OUTLINE.md` rotation table.
