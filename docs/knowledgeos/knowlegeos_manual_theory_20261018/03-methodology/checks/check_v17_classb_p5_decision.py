#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T11:25:57Z on the v1.7 draft: class B as the GE
recommended; [P5] as proposed.
D1 the message verbatim; each of B-01..B-05 with its outcome (B-01 no separate text, absorbed by C-01; B-02 enters v1.7; B-03 tooling
   only; B-04 enters v1.7; B-05 waits)
D2 [P5]: findings-based series broken at the v1.7 boundary; the first v1.7 consolidation the new baseline; X-6 on settled windows only
D3 class A (C-01..C-07) proceed to the integrated text; what it does not decide (approval, activation, X-1, planted-gap test, rotation)
Usage: python3 -I 03-methodology/checks/check_v17_classb_p5_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T11:25:57Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"B as recommended, [P5] as proposed"', "B-01", "absorbed by C-01", "B-02", "B-03", "tooling only", "B-04", "B-05", "waits"],
     "D2": ["broken", "v1.7 boundary", "new baseline", "settled windows only"],
     "D3": ["C-01", "C-07", "integrated", "What this does not decide", "approval", "activation", "X-1", "planted-gap", "rotation"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
