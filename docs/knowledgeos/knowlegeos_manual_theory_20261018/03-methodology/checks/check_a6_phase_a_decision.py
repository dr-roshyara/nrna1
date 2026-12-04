#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decisions of 2026-12-04T10:55:30Z: A6 option B; Phase A of the v1.6 retrospective.
D1 the message verbatim; A6 adopted for v1.7 with the added line, verbatim; critical, F1-F4 and the critical stop unchanged; v1.6 severity
   until activation; the first v1.7 span reports under both   D2 Phase A authorised, analysis only, within the freeze
D3 what it does not decide
Usage: python3 -I 03-methodology/checks/check_a6_phase_a_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T10:55:30Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"A6 option B, and yes run Phase A"', '"A finding in the reconstruction (.2), in the tail or in a record is normal unless settling it changes a claim\'s verdict, scope, status or home."',
            "F1–F4", "critical stop", "Until v1.7 is activated", "beside the v1.6 figures"],
     "D2": ["Phase A", "analysis only", "freeze"], "D3": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
