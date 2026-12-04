#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decisions of 2026-12-04T11:43:59Z (the adviser's decision text,
adopted by the Principal): Q1 option b; Q2 yes; Q3 S0724; planted-gap withdrawn; consolidation commission authorised.
D1 adopted text quoted verbatim for each item; the amended A6 line verbatim; the five S0651 disagreements an activation condition
D2 the four standing practices named; X-7 to start at S0724 with the combination as a limitation (its approval line); X-6 not authorised
   for live use
D3 planted-gap withdrawn (frozen copy = working book); the consolidation commission authorised; v1.7 gates unchanged (verification,
   approval, synchronisation, activation); v1.6 in force; the GE's disagreement on the Professor recorded
Usage: python3 -I 03-methodology/checks/check_v17_q123_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T11:43:59Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
line = "Among findings not critical, and subject to Rulebook §6.5's F4 rule, a finding in the reconstruction (.2), in the tail (§10: .4–.6) or in a record (§10 location records) is normal unless it is a material omission or a wrong concept status, or settling it changes a claim's verdict, scope, status or home."
k = {"D1": ['"**Q1: Option B.**', line, "five S0651 disagreements", "activation condition"],
     "D2": ["10:33:02Z", "07:15:22Z", "07:29:14Z", "07:36:55Z", "X-7", "S0724", "approval line", "X-6 is not authorised for live use"],
     "D3": ["Withdrawn", "frozen copy equals the working book", "Authorised", "independent verification", "approval", "synchronisation",
            "activation", "v1.6 remains in force", "Disagreement"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {[m[:50] for m in miss]})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
