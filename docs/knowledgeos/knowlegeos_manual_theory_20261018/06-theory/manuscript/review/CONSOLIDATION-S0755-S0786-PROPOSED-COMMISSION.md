# Consolidation S0755–S0786: proposed commission (for the Principal's authorisation)

*2026-12-07 (UTC). The Governance Engineer (session nrna1-ba), in the form of `CONSOLIDATION-S0724-S0754-PROPOSED-COMMISSION.md`, under Rulebook v1.7 §12 and §13, with the recorded exception of 2026-12-05T18:22:52Z and 18:23:43Z (interval 30–50, chosen by the Professor). **This is a proposal. Nothing in it is started, frozen or dispatched.** Where it differs from the rulebook, the rulebook wins. The Professor for this consolidation is session nrna1-67 (from C210's settlement; decision 2026-12-05T20:12:41Z (b)), unless the Principal names another. Written while C210 was being settled; §1's last row and §5's C210 figure completed after the GE confirmed C210 against HEAD (2026-12-07T15:28:21Z), before the Principal is asked.*

## 1. Why it is due [V]

`close_source.py --position`, run by the GE on 2026-12-07 after C210's draft (`601034cba`): "30 of 30 read in order since the last settled consolidation (S0754; limit: the Professor's figure for the span after S0754 (CONSOLIDATION-INTERVAL.tsv)); DUE: the next full/skim source is refused". The Professor's figure for this span is 30 (`review/CONSOLIDATION-INTERVAL.tsv`, chosen 2026-12-05T18:39:57Z). Reading position S0786. This is the second v1.7 consolidation and the first after the series break at C206 (decision 2026-12-05T20:00:22Z: from C206 the windows are no longer read in a fresh session each).

| Window | Sources | Section | Settled |
|---|---|---|---|
| C205 | S0755, S0757–S0761 | §8.199 | `b3f17b04c` |
| C206 | S0763–S0767 | §8.200 | `e542f2603` |
| C207 | S0768–S0773 | §8.201 | `62d842285` |
| C208 | S0774–S0778 | §8.202 | `699cfb8a5` |
| C209 | S0779–S0783 | §8.203 | `b6cf760dd` |
| C210 | S0784–S0786 | §8.204 | `e307b3ab1` |

Not read: S0756 and S0762 (no corpus row; neither on `EXCLUDED-CORPUS.tsv`). Copies counted once, as each settlement records: S0777 L430–1099 = S0776 L496–1165 and S0778 L1–429 = S0777 L1–429 (C208); S0780 L1–479 = S0778 L430–908, across windows, and S0781 L496–1291 = S0779 L1–796 (C209).

## 2. Proposed scope

### 2.1 Sections
- **Rotation (for the Principal, Q1):** by `BOOK-OUTLINE.md`'s rotation table (L188–223), Ch. 10 was reviewed at S0700 (held at S0754); next in the table's order, the chapters reviewed longest ago are **Ch. 0 and Ch. 1** (the fifth cycle; last reviewed in full at S0575, held at S0596), about 2,531 lines together. [I] The GE proposes no change to the table's order.
- **Written in this span:** §8.199–§8.204 in full; their index rows (`chapter_08/08.00-index.md` L214–219); the change-log rows of C205–C210; the THEORY-MAP window lines C205–C210 (`../THEORY-MAP.md` L373–378) and the counts line written for this consolidation. Six sections, against four at S0724–S0754 [V].
- **Passages changed by the span's settlements outside §8.199–§8.204:** listed from the six settlements' R3 records (and C207's map line L599, the open-fork line) and confirmed by a search before the freeze.
- **Items carried:** `CARRY-TO-S0755-ONWARD.md` items 1–18, each placed in the commission that owns it; the open points of the six settlements (§6 below).
- **Chapter summaries** (K3): a block for this span in `SUMMARIES/08.SUMMARY.md`, written before the freeze; the Ch. 0 and Ch. 1 summaries as they stand.

### 2.2 Concepts
- Homed in Ch. 0–1: a verdict each, a second and independent one for the VALIDATED; INVALID checked as restated.
- Homed in §8.199–§8.204: listed from the frozen register before the freeze. Concepts cited there are checked for correct use only.

### 2.3 Coverage basis
The six windows' step-1 inventories, one each (`STEP1-INVENTORY-W1.md` in each window folder; the Professor confirms the names in SCOPE.md). Each item is marked COVERED, MISSING, DISTORTED or JUSTIFIABLY EXCLUDED; the integration disposes of every MISSING or DISTORTED row.

### 2.4 Sources
S0755–S0786 in index order, allowed ones only. No reading past S0786. The access rules of C210 hold for every reader: full paths written out literally; no glob, even in a helper command; no `cd`; no path, value or command output held in or built from a shell variable or loop variable; no git history.

## 3. Proposed review design (v1.7 §12)

As at S0724–S0754 (`CONSOLIDATION-S0724-S0754-PROPOSED-COMMISSION.md` §3), unchanged: the rotated chapters split between full readers by size; the span sections read by reader D, then a second reader D2 blind to D on a different model (the dispatch recorded); a concordance of 10–20 high-risk terms; the qualifier check (Part A by the GE, Part B by every reader); the integration review; briefs on `CONSOLIDATION-BRIEF-TEMPLATE.md`, checked by the GE against G1–G8 before any reader starts; settlement in Parts, one verifier per stage-2 Part on Sonnet commissioned by the GE, its string and settled-status checks committed RED first. No reader is the Professor, and none reviewed a window of this span.

[I] With six span sections in place of four, the D and D2 reads are about half again as long; the GE proposes splitting the span sections between two D readers (C205–C207, C208–C210), each with its own blind D2, if the Professor's SCOPE.md shows the size calls for it.

## 4. Planted-gap test [V]

"A planted-gap test at every second consolidation" (v1.7 §12). S0724–S0754 carried one; **by the rule none is due here.** The frozen copy equals the working book, built and verified by the GE file by file.

## 5. X-7 (for the Principal, Q2 and Q3)

**Q2: does X-7 continue or stop?** Decided at settlement, on the measurement sheet, as at S0724–S0754 (decision 2026-12-05T07:39:54Z, item 4). The stop rule was not triggered: V1's claim-row share in part (the rule of `check_measurement_sheet_x7.py`, M2 (b), applied by the GE in a scratch copy) was C205 1/27, C206 8/26, C207 7/30, C208 2/24 (3/25 with the two rows the rule's join misses), C209 6/30, C210 13/28 (46 %; 14/29 if E-08, which the rule classes as a restatement, is counted as a claim row); no row not faithful. C210 is the first window above the 32 % reference; whether it triggers the report depends on which windows are "the first three larger windows" (an open item, §6). The GE reports it and does not rule.

**Q3: the measures, counted as at S0724–S0754 (M1–M6), with the GE's checks written first.**

| # | Measure | As at S0724–S0754 [V] | Here | Not like for like [I] |
|---|---|---|---|---|
| M1 | Tokens per source and per 1,000 lines | Cycle = previous settlement commit to the window's settlement commit; the sessions of that cycle (fresh per window) | Same weights. Since C206 the sessions span windows, so a cycle's tokens are the usage of the messages **timestamped inside the cycle**, in the Professor's and the GE's sessions and their agents | The series break at C206 (decision 20:00:22Z); C205 is comparable with C201–C204, C206–C210 only with each other |
| M2 | V1 rows in part and not faithful: (a) all rows; (b) claim rows | Report summaries; the claim-row rule | Same; the rule's join extended so that a row labelled "E-01 title" or "E-05 (ix)–(xiv)" is counted (C207, C208), tested on those reports first | Window size differs (3–6 sources) |
| M3 | Step-2 findings per 1,000 lines by class | §1's class column | Same | — |
| M4 | Reconstruction-miss codes | The integration's coding table | Same | — |
| M5 | MISSING and DISTORTED coverage rows | The integration's coverage table | Same, six inventories | Counts, not rates |
| M6 | Residual defects in X-7 windows' sections | Confirmed findings after disposition, per 1,000 section lines; plant sites excluded | Same; no plants | — |

The GE delivers one measurement sheet at settlement, with each figure's record and line; a check written first recomputes M1–M6. The Professor's choice of the next span's interval (30–50) follows on that sheet (decision 18:23:43Z item 2).

## 6. Open items and observations (for the Principal, Q4)

Reported by the GE and not ruled, carried for the Principal's decision or for this consolidation's integration:
- **Deviations of the Professors, the verifiers and W1, C205–C210**, each in its settlement's §7 (among them: the `ls` listings at C205; the git case at C206, accepted 20:12:41Z; the glob refused at C207; the stop without a handover at C209, resumed under 2026-12-07T13:31:24Z; values in shell variables and command substitution; loops; the verifiers' `cd`).
- **The GE's own:** the C205 V1 report retyped; a stray token at C206 and at C209; the session-log overwrite of 2026-12-07 (and possibly on 2026-12-05 and 2026-12-06, unseen).
- **Tool observations:** `window_briefs.py` runs `git log` (L149–152), writes a `while read` loop into the step-2 brief, and printed "previous window: None" at C210; `check_settlement_scope.py` reads a cited identifier (I-7) as an index tag and matches "working practice (1)" case-sensitively (C209); `save_handback.py` reports "2 candidates"; `line_ref_check.py` pairing false alarms; the X-7 claim-row join (above).
- **Reading times:** sources recorded as read whole at rates such as 5,840 lines in about 3 minutes (C207) and 5,249 lines in about 2.5 minutes (C210).
- **Open on the substance:** C204 §10 point 1; C209's F12 (whether §8.203 C4 carries "no counterpart in D"); the stop-rule wording "first three larger windows"; how v1.7 §13 records the continuation of X-7.

## 7. Questions for the Principal

1. **Rotation:** Ch. 0 and Ch. 1 in full, as the table gives it?
2. **X-7:** decide at settlement, on the measurement sheet (the GE's recommendation)?
3. **Measures:** authorise M1–M6 as §5 defines them, with M1's cycles by message time from C206 and M2's join extended, each by a check written first?
4. **Open items (§6):** do they stay open and carried, with the integration reporting their state, or are any to be settled inside this consolidation?

## 8. Not in this commission

X-1 (replaced by the session decisions of 2026-12-05T19:59:31Z–20:12:41Z); X-4, X-5, X-6; v1.8 proposals; any reading past S0786.

**Traceability:** Rulebook v1.7 §12, §13; `CONSOLIDATION-S0724-S0754-PROPOSED-COMMISSION.md` (form); the decision addenda of 2026-12-05 (07:39:54Z, 18:17:21Z, 18:22:52Z, 18:23:43Z, 19:59:31Z–20:12:41Z) and 2026-12-07T13:31:24Z; window settlements C205–C210; `CARRY-TO-S0755-ONWARD.md`; `CONSOLIDATION-INTERVAL.tsv`; `BOOK-OUTLINE.md` rotation table.
