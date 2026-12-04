#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T08:16:57Z on the direct line.
D1 question and answer verbatim; the direct line standing for every span and fresh session of this lane; a v1.7
   candidate (V17-17) so v1.7 states it once
D2 what it does not decide (other lanes and sessions; the operating model; ES-006.1)
D3 the register carries V17-17 citing this decision
Usage: python3 -I 03-methodology/checks/check_direct_line_standing_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T08:16:57Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
reg = (M / "RULEBOOK-v1.7-CANDIDATES.md").read_text(encoding="utf-8")
row = next((l for l in reg.splitlines() if l.startswith("| V17-17 |")), "")
k = {"D1": ['"This lane, standing (Recommended)"', "07:15:22Z", "every span", "fresh session", "V17-17"],
     "D2": ["What this does not decide", "ES-006.1"],
     "D3": ["2026-12-04T08:16:57Z"]}
R = [(c, [s for s in ss if s not in (row if c == "D3" else a)]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
