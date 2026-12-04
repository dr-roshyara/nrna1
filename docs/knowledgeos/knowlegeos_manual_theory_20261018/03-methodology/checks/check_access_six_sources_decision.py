#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's access decisions of 2026-12-04 (answers 07:36:55Z; message 07:36:06Z).
A1 question and answer verbatim: S0689, S0690, S0701, S0702, S0714 allowed, counted once as exact duplicates, not read again
A2 question and answer verbatim: S0705 excluded from reading; cite by reference, short quotations only
A3 the Principal's message verbatim: excluded lists are not banned; the Professor may check them for important facts
A4 what it does not decide
Usage: python3 -I 03-methodology/checks/check_access_six_sources_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T07:36:55Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"A1": ['"Allowed, counted once (Recommended)"', "S0689", "S0690", "S0701", "S0702", "S0714", "not read again"],
     "A2": ['"Excluded from reading (Recommended)"', "S0705", "by reference", "short quotations only"],
     "A3": ['"all excluded lists are not banned but just not necessary in my thinkng. but if professor finds important facts inside it can check."',
            "may check"],
     "A4": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
