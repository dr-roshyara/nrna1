# Rulebook v1.7: the A6 test on the five S0651 disagreements

*Governance Engineer, 2026-12-04. The test is a condition of A6's activation (the Principal's decision 2026-12-04T11:43:59Z, Q1). It reports evidence only: it accepts nothing and activates nothing. Paths are relative to `03-methodology/`.*

## Set-up

- **Items:** the five S0651 items on which the earlier coders split on severity: 22, 46, 69, 105 and 136. They are copied byte for byte from `coding-test-s0651/ITEMS.tsv` into `a6-test-s0651/ITEMS-A6.tsv`.
- **Commission:** `a6-test-s0651/COMMISSION-A6.md` (`139b26ef8`), checked first (`checks/check_a6_test_commission.py`, red at `d336b473b`, then 5/5).
  - Fields: `location` and `severity`, each with a reason.
  - Rule: A6 as synchronised in `REVIEWER-INSTRUCTIONS.md` (`084ad53b2`), applied as if in force.
- **Coders:** two fresh, blind coders. Neither opened the earlier codes, the A6 brief, the decision record or git history.
  - coder 1 (C1) on opus: 71,770 tokens, 96 s.
  - coder 2 (C2) on sonnet: 70,996 tokens, 50 s.
- **Saved:** both sheets and reports, with sha256 at receipt (`a6-test-s0651/SHA256-C1.txt`, `SHA256-C2.txt`).

## Result

| Item | Location, C1 | Location, C2 | Severity, C1 | Severity, C2 | Earlier severity (C1 / C2) |
|---|---|---|---|---|---|
| 22 | tail | tail | normal | normal | normal / high |
| 46 | reconstruction or coverage | reconstruction or coverage | **high** | **normal** | normal / high |
| 69 | reconstruction or coverage | reconstruction or coverage | **high** | **normal** | normal / high |
| 105 | reconstruction or coverage | reconstruction or coverage | normal | normal | normal / high |
| 136 | tail | tail | normal | normal | normal / high |

- **Severity agreement: 3 of 5** (22, 105, 136; all three normal), against **0 of 5** in the earlier coding. The earlier S0651 coders applied the earlier, proposed A6 text: `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` §A6 (`coding-test-s0651/CODER-COMMISSION.md` §3 source 3; `RESULTS-REPORT.md`: "Severity was coded with A6"). Its reconciliation round changed no severity code (`RESULTS-REPORT.md`: "severity 0/6"). The earlier codes in the table are the initial ones (`CODING-C1.tsv`, `CODING-C2.tsv`).
- **Location agreement: 5 of 5.** No code was "unavailable", and neither coder gave critical.
- **Where both grades seemed to fit,** each coder gave a reason for each and chose one, as A6 requires: C1 on all five items, C2 on all five.
- **The two that still split (46, 69) are of one kind.** Each is an omitted tension or contradiction between sources, recorded in the reconstruction (.2). The split turns on A6's third sub-bullet: whether an omitted tension in .2 is a *material omission*.
  - C1: yes. On 46, C1 adds that settling it changed D-11's standing ("(A) not shown independent").
  - C2: no. Its reason is that no verdict, scope, status or home changed.
- **An observation, not a finding:** A6's third sub-bullet lists *verdict, scope, status or home*; standing is not in the list. C1's second reason on 46 rests on a change of standing. Whether standing belongs there is a question for the Principal; the GE proposes no wording.
- **Swap in direction.** The earlier coders split C1 normal / C2 high. Here the two splits run C1 high / C2 normal, on different coder runs of the same models. With five items this says nothing about model bias.

## Limits

- **Five items.** Agreement on five items is not a reliable rate (no kappa is computed).
- **What the coders could infer:** the severity rules they were allowed to read say A6 is tested "on the five S0651 disagreements". So both coders knew the items had been contested, but not which way the earlier codes went.
- **C1's reads went past the allowed sections.** Its reads of the two allowed sections printed a few lines beyond them, including the other "Codes for findings" bullets of §10. C1 reports it did not use them. That text holds no earlier codes.
- **No reconciliation round** was run; the commission did not provide one.

## What the Principal decides

Whether this result satisfies A6's activation condition. The result is three of five agreeing, against none of five before, with two residual splits on omitted tensions in .2. If it does, v1.7 can be activated at S0724.
