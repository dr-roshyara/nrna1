# S0651 coding test: the item list

*2026-12-03, the Governance Engineer, under the Principal's decision 2026-12-03T10:47:44Z (Q-A1: all items less the excluded). Drawn after the settlement was committed (`27ac035ba`) and checked (`983150686`). The test is **not authorised** (Q-A6 open). Checks: `../checks/check_s0651_item_list.py` I1–I8, committed RED first (`f4597934c`).*

## How it was drawn [V]

- **Source:** the settlement's `TRACEABILITY.tsv` (sha256 `7122d0d4…2b2dda9a`, unchanged since `45aa7e4f9`).
- **Tool:** `draw_item_list.py`, deterministic. One item per finding; a merged pair (for example "E-01 = E2 F8(a, part)") is one item; a finding split over two rows keeps its part mark and gives two items (E2 F8 (a) and (b,c); E2 F13 (i) and (ii)–(v)).
- **Order:** items are numbered in a random order drawn with **seed 20261203** (Python `random.Random(20261203).shuffle` over the eligible lines in TRACEABILITY order), so the numbers carry neither the reviewer, the section nor the integration's grouping.
- **Hash:** `SHA256-ITEM-LIST.txt`. The list is not changed after a coder starts.

## Counts [V]

| | Lines |
|---|---|
| Findings covered (by base ID; proposal §13: A 26, B 22, C 23, D 21, D2 24, E 15, E2 18, G 4, H 3; integration 1) | 157 |
| Lines in the list | 144 |
| **Numbered items** | **138** (135, plus the 3 in question below) |
| Excluded under the planted-gap protocol: A-03; B-05 = H-01; E's coverage row on S0674 item 7 | 3 |
| Rejected at the settlement, outside the population: D2 F22, F23, F24 | 3 |
| Items whose integration reference codes are **unavailable** (an E/E2 ID listed in proposal §6.3, decision 2026-12-03T09:34:38Z) | 17 |

## In question: three items the Principal confirms at Q-A6 [I]

The population is the **confirmed** findings (commission §3). Three findings were neither rejected nor corrected, so whether they are "confirmed" is a reading, not a fact. They are numbered now so that excluding them later only leaves their numbers unused:

| Item | Finding | Settlement outcome | GE recommendation |
|---|---|---|---|
| 1 | D2 F20 | recorded, no edit (08.99 is history) | exclude: the settlement found no defect to correct |
| 39 | C-23 | a question, answered by the Q2 ruling; no edit | exclude: a question, not a finding of defect |
| 95 | H-03 | a recommendation, not a correction (the reviewer's own label) | exclude: the reviewer says it is not a defect |

C-16 (carried to §8.158's rotation), D2 F15 and E2 F13 (iii)–(v) (recorded as coverage rows) are **included**: each is a confirmed defect whose correction was deferred or recorded, not denied.

## Change logs for S and O (Q-A4: granted by name, now that the list exists)

Records the GE proposes for the Principal to grant **by name** at Q-A6 (without a grant, S and O are untestable):
1. the change logs of the chapters in scope: `06-theory/manuscript/chapter_06/06.99-change-log.md` and `chapter_08/08.99-change-log.md`;
2. the window settlements of the span: `review/C186-S0651-S0653/SETTLEMENT.md` to `review/C193-S0683-S0684/SETTLEMENT.md` (8 files);
3. the earlier consolidation settlements whose record names a section in scope (Ch. 6, §8.00–§8.30, §8.154, §8.166, §8.176) [V: a text search of each `review/CONSOLIDATION-*/SETTLEMENT.md`; I: a mention, not proof that an edit touched an item's line]: `CONSOLIDATION-20261019`, `-S0036-S0065`, `-S0101-S0130`, `-S0131-S0150`, `-S0151-S0181`, `-S0182-S0200`, `-S0201-S0225`, `-S0253-S0277`, `-S0328-S0352`, `-S0378-S0402`, `-S0403-S0427`, `-S0478-S0502`, `-S0503-S0527`, `-S0571-S0596`, `-S0597-S0621`, `-S0622-S0647` (16 files, each `SETTLEMENT.md`).

The window settlements of earlier spans that drafted §8.154, §8.166 and §8.176 are not listed separately; the GE names them if the Principal wants them in the grant.

## The stripped items (`ITEMS.tsv`) [V]

- **Built by** `build_items.py` from the reviewers' own reports (`REPORT-A` … `REPORT-H`) and the stage-2 records (`STAGE2-PART-1..3.md`). It copies only these columns, by their header names: the site, the finding, the evidence and the proposed correction; from the stage-2 records, the site and the edit made. Left out: severity; class and checklist class; X-3 tags; role; R3; the window, source, settlement and location columns; the integration's basis and verdict wording; the reviewer's name and report; in the G and H reports, the heading's grade and class and the R3 and note-text bullets (the note text names the finding's ID).
- **Merged pairs** give two accounts of one item ("account 1", "account 2"). **A part of a split finding** says which part it concerns. **The integration's hand-found line** (item 65) is its own report text (L226 and L176), without its remark on the tool's scope.
- **Settlement:** each item states the outcome ("applied", "applied with a modification", "carried to a later rotation", and so on) and the edit made. Items 39 (C-23), 48 (C-16) and 95 (H-03) have no edit, because none was made.
- **Leak check** (`coding_leak_check.py`): 4 hits, plus 1 label and 1 attribution match under the item check. **None was stripped:** every one is book text quoted as the defect (a window-record citation "(C188 X-2)", a similarity note "Low textual overlap", a header's tallies of other findings "4 high", a register column "role:", a window-review file name). Each is kept with its reason in `LEAK-DISPOSITIONS.tsv`.
- **Hash:** `SHA256-ITEMS.txt`. No item text changes after a coder starts.
- **Checks:** `../checks/check_s0651_items.py` T1–T7, committed RED first (`598fc3849`). Corrected before green: T3 and T4 had no route for the finding's own wording, which readiness §3 step 3 allows, and T5 rejected the merged-pair labels.
- **Extraction defects found by spot-check and fixed before the hash:** cells holding an escaped pipe were cut; the integration's line was copied as "with S31"; the G/H blocks carried R3 and note-text bullets.

## Limits of the stripping [I]

- **Finding IDs in the reviewers' own words:** 20 items mention an ID. Most are book IDs (F13, F22, F24, F32; a Principal decision "D-4"; an earlier consolidation's A-21 or A-03/I-03). Some are cross-references between this consolidation's findings ("D-21 weakens D-11"; "as in G-1"; "Evidence: as D-04"; "marker D-02"). They are not codes and were kept, because removing them would change the finding's evidence. They can hint at which reviewer raised an item. "Detected by" and the first detector are not tested, so this does not touch a tested field. **Principal decides** whether to have them replaced.
- **Style:** the reviewers' writing styles differ and are not normalised.
- **One model family** codes text written by the same family.

## Next

1. The Principal: **Q-A6**, which authorises the test; the three items in question; and the change-log grants above.
2. The GE commissions coders C1 and C2 (one on each model, fresh contexts, blind) with the baseline §10, A6, the severity definitions, `ITEMS.tsv` and the empty coding sheet.
