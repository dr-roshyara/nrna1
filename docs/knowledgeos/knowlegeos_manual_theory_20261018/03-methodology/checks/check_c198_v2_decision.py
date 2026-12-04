#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T06:30:44Z on C198 after its second verifier.
D1 question and answer verbatim: "A: V2's exact fixes (Recommended)"; the places; no further verification; the GE's string check
D2 V2's report cited with its sha256; what it does not decide
Usage: python3 -I 03-methodology/checks/check_c198_v2_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T06:30:44Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"A: V2\'s exact fixes (Recommended)"', "X-07", "X-29", "§8.107", "references row", "no further verification", "check_c198_v2_strings.py"],
     "D2": ["e3658883ba19", "VERIFIER-REPORT-V2.md", "What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
