#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decisions of 2026-12-03T22:11:42Z on C197 after its second verifier.
D1 question and answer verbatim: "A: V2's exact fixes (Recommended)"; the places listed; no further verification; GE string check
D2 question and answer verbatim: "Both now, V2's wording (Recommended)"; the misgrade (§8.145 C1 "agreed … for standing") and the C3 "in form"
D3 what it does not decide; V2's report cited with its sha256
Usage: python3 -I 03-methodology/checks/check_c197_v2_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-03T22:11:42Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"A: V2\'s exact fixes (Recommended)"', "X-04", "X-09", "X-15d", "X-21", "X-22", "X-20", "no further verification", "check_c197_v2_strings.py"],
     "D2": ['"Both now, V2\'s wording (Recommended)"', "§8.145 C1", "agreed", "for standing", "in form", "minimality question"],
     "D3": ["What this does not decide", "af263655c526", "VERIFIER-REPORT-V2.md"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
