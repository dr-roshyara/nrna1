# GE audit of the Professor's window-findings analysis (consolidation S0597–S0621)

*2026-12-02, the Governance Engineer, on the Principal's direction (option (a): the GE audits the coding; the Professor's classifications are not overwritten). Inputs: `WINDOW-FINDINGS-ANALYSIS.md`, `FINDINGS-CODED.tsv` (commit `54a6cf207`), the windows' `SETTLEMENT.md`.*

## 1. Arithmetic [V]

Every stated total reconciles with the coded data: 269 rows (A 100, B 169); unique A 99, B 159; high A 23, B 29; theory-changing A 70, B 123; per-window counts; type counts for both spans. **No mismatch.**

## 2. Coding audit: stratified sample of span B

**Sample:** 20 unique B rows, seed 20261202, stratified HM 6, DQ 5, MH 5, OT 4; each compared with its row in the window's `SETTLEMENT.md`. Type for B is the settlement's recorded class, so type agreement is by construction; the audit tests **location** and **consequence**, the hand-coded fields.

| Row | Coded location · consequence | GE reading | Agree? |
|---|---|---|---|
| C164 W2-03 (HM, high) | claims · verdict changed | the fix records the contribution as unhomed (T8-07) and says "no book distinction": a home correction, not a verdict change | consequence: no (home added/corrected) |
| C166 W1-19 (HM) | claims · scope or qualifier | use "not adopted", content homed | yes |
| C162 W-01 (HM, high) | claims · verdict changed | "opposite" not shown, not refuted | yes |
| C167 W1-09 (HM) | claims · content added | the kernel list mapped part by part to homes | consequence: no (home added/corrected) |
| C167 W2-10 (HM) | claims · home added | | yes |
| C163 W-04 (HM) | claims · verdict changed | | yes |
| C167 W1-03 (DQ) | restatements only · scope | qualifier carried in title, **header** and map; the header is the claim's own | location: no (claims) |
| C164 W2-06 (DQ) | claims · scope | | yes |
| C167 W1-18 (DQ) | claims · scope | | yes |
| C162 W-07 (DQ) | claims · scope | carried into header, title, index, map | yes (and inconsistent with C167 W1-03, coded alike in substance) |
| C165 W1-02 (DQ, high) | restatements only · lineage or standing | "no act shown" restored in title, **.1, .6**, index, map: the section body too | location: no (claims) |
| C165 W1-06 (MH) | claims · home added | | yes |
| C166 W1-02 (MH, high) | claims · scope | "agreed" → "agreed in part": scope or verdict, borderline | yes (borderline) |
| C162 W-08 (MH) | tail · home added | T10-11 bounds C2's **body, header** and .4 | location: no (claims) |
| C168 W1-01 (MH, high) | claims · lineage | | yes |
| C164 W1-10 (MH) | claims · home added | | yes |
| C164 W1-09 (OT) | claims · home added | | yes |
| C162 W-11 (OT) | claims · fidelity only | sense note | yes |
| C167 W2-12 (OT) | tail · content added | | yes |
| C165 W1-11 (OT) | tail · content added | | yes |

**Agreement:** location 17 of 20; consequence 18 of 20. One coder against one auditor; no adjudication; a sample, not a census.

**Pattern [I]:** all three location disagreements code a finding as "restatements only" or "tail" although its correction also touched the claim's header or body. If that pattern holds, the analysis **overstates "restatements only"** (for example the 7 of 25 dropped qualifiers said to sit only in summaries, index rows or map lines) and understates "claims". The two consequence disagreements move findings from "verdict changed" / "content added" to "home added or corrected".

**Recommendation for the settlement proposal:** state the location and consequence figures as single-coder estimates with this audit's agreement (17/20, 18/20) and the direction of the observed bias; do not cite "7 restatement-only dropped qualifiers" without that caveat. The Professor's file is not changed by this audit.

## 3. Source composition

The analysis classes windows by their majority source. A source-level classification is **feasible**: the read log gives each source's path, and paths separate the estate's review records (`reviews/kernel/session*`, `classification/`, `synthesis/`) from adviser analyses (`brainstorming/kernel/`). Not done in this audit; recommended for the settlement proposal, with the window-majority figures kept beside it.

## 4. Review yield

Every window yielded 14–21 findings regardless of source length (80 to 3,734 lines). Possible readings [I]: fixed reviewer effort per commission; review scope set by the section (section length varies far less: 62–121 lines) rather than the source; a saturation in what one reviewer reports. The counts cannot separate these, nor show that long sources hold fewer defects. Section length is the better denominator candidate (the analysis reports it).
