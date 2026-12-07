# Consolidation S0755–S0786: dispatch record (the Professor nrna1-67; Professor-only)

*Dispatched 2026-12-07, about 15:58Z (scratch folders created 15:57:44Z, the eight dispatches immediately after, in one batch), after the GE's G1–G8 pass on `ee01991cc` and its frozen copy and Part A (`260917c14`), and after REVIEWER-NOTE item 13 was completed (`a29175777`) on the GE's recommendation. This is a record of what was requested, not a verification of what ran (carry item 1).*

| Reader | Commission | Agent type | Model requested | Scratch folder |
|---|---|---|---|---|
| A | `COMMISSION-A.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-A/` |
| B | `COMMISSION-B.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `…/reader-B/` |
| D | `COMMISSION-D.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `…/reader-D/` |
| D2 | `COMMISSION-D2.md` | kos-lane-reviewer | **Sonnet** (override, `model: sonnet`) | `…/reader-D2/` |
| E | `COMMISSION-E.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `…/reader-E/` |
| E2 | `COMMISSION-E2.md` | kos-lane-reviewer | **Sonnet** (override, `model: sonnet`) | `…/reader-E2/` |
| G | `COMMISSION-G.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `…/reader-G/` |
| H | `COMMISSION-H.md` | kos-lane-reviewer | session default (Opus 5.5; no override) | `…/reader-H/` |

**Dispatch prompts** each named the lane root, the commission, the reviewer note, the frozen copy and the scratch folder by full path. Each repeated the access rules (literal full paths; no glob and no Glob tool; no `cd`; no shell or loop variables; no loops; filenames by `grep -F`; no git) and the rules on editing, outside services and persons. A and B were also told that Part A parsed none of the Ch. 0–1 files, so their Part B is the only qualifier check there (the GE's request). G and H were told to run the copy's own concordance tool. No reader was given another reader's report or any file in `00-access/`.

The integration reviewer is dispatched after all eight reports are saved, each with its sha256.

## Supplementary read (reader S)

*Dispatched 2026-12-07, after the Principal's decision on G-07 ("Supplementary read", addendum 2026-12-07T16:29:53Z), the term-list repair `6b3816d61` (confirmed by the GE) and the GE's G1/G2/G4 pass on `COMMISSION-S.md` (`72e654d47`). This records what was requested, not a verification of what ran.*

| Reader | Commission | Agent type | Model requested | Scratch folder |
|---|---|---|---|---|
| S | `COMMISSION-S.md` | kos-lane-reviewer (a new agent; it read no window of this span) | session default (Opus 5.5; no override) | `/tmp/claude-1891886374/s/367339677447/scratchpad/reader-S/` |

The dispatch prompt names the lane root, the commission, the reviewer note, the frozen copy and the scratch folder by full path, and repeats the access rules. S is not given G's or H's report or any file in `00-access/`.

## Integration reviewer

*Dispatched 2026-12-07, after the GE's check of REPORT-S (`0ba63669c`) and of the integration commission's inputs (`7d0fec27e`). This records what was requested, not a verification of what ran.*

| Reviewer | Commission | Agent type | Model requested | Scratch folder |
|---|---|---|---|---|
| integration | `INTEGRATION-COMMISSION.md` | kos-lane-reviewer (a new agent) | session default (Opus 5.5; no override) | `/tmp/claude-1891886374/s/367339677447/scratchpad/integration/` |

The dispatch prompt names the lane root, the commission, the reviewer note, the frozen copy and the scratch folder by full path, and repeats the access rules. The reviewer gets nothing in `00-access/`.
