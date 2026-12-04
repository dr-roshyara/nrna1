#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T07:39:38Z on S0722.
D1 question and answer verbatim; S0722 an exact duplicate of S0721, counted once, not read again   D2 what it does not decide
Usage: python3 -I 03-methodology/checks/check_access_s0722_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T07:39:38Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"Yes, counted once (Recommended)"', "S0722", "S0721", "not read again"], "D2": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
