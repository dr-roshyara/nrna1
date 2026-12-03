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

The GE proposes these records for the Principal to grant by name at Q-A6 (otherwise S and O are untestable):
- `06-theory/manuscript/chapter_06/06.99*` and `chapter_08/08.99*` (the change logs of the chapters in scope);
- the `SETTLEMENT.md` of the windows C186–C193 (`06-theory/manuscript/review/C186-…` to `C193-…`).

Earlier settlements whose edits touched an item's site are **not yet listed**. They are identified when the items are stripped, and named to the Principal before the grant.

## Next

1. Strip the items (`ITEMS.tsv`, from the reviewers' own reports and the settlement rows; codes removed; `coding_leak_check.py`; hits stripped by hand; sha256 recorded).
2. The Principal: Q-A6 (authorise the test), with the three items in question and the named change-log grants.
