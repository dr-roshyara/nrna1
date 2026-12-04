#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two decisions of 2026-12-04T07:29:14Z.
F1 question and answer verbatim: fresh session per settled window for the Professor and the GE, handover first; working practice, no rule change
F2 question and answer verbatim: cost levers 2-5 on the S0723 v1.7 agenda; nothing changes before then
F3 what it does not decide
Usage: python3 -I 03-methodology/checks/check_fresh_session_and_cost_agenda_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T07:29:14Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"F1": ['"Yes, per window (Recommended)"', "fresh session per settled window", "handover first", "Working practice", "no rule change"],
     "F2": ['"Yes, all four (Recommended)"', "short rulebook extract", "mechanical checks", "cheaper model", "after a trial",
            "bigger windows", "nothing changes before then"],
     "F3": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
