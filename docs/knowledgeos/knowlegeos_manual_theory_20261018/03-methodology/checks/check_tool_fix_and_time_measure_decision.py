#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two decisions of 2026-12-04T06:17:30Z.
M1 question and answer verbatim: inbound_citations.py refuses input it cannot read, tests first; no rule change, v1.6 frozen
M2 question and answer verbatim: the GE measures time per stage for C194–C199 before S0723; changes no rule
M3 what it does not decide
Usage: python3 -I 03-methodology/checks/check_tool_fix_and_time_measure_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T06:17:30Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"M1": ['"Yes, tests first (Recommended)"', "inbound_citations.py", "refuses input it cannot read", "v1.6 stays frozen"],
     "M2": ['"Yes, before S0723 (Recommended)"', "C194–C199", "changes no rule", "evidence note"],
     "M3": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
