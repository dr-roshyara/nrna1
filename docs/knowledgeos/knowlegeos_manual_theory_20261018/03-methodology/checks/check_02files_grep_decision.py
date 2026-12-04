#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T10:33:02Z on the Professor's grep on 02-FILES.jsonl.
D1 question and answer verbatim; minor by analogy with Rulebook v1.6 §6 item 6; C200 settles without a stop; the gap to the v1.7 register
D2 what it does not decide   D3 the register carries V17-18 citing this decision
Usage: python3 -I 03-methodology/checks/check_02files_grep_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T10:33:02Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
row = next((l for l in (M / "RULEBOOK-v1.7-CANDIDATES.md").read_text(encoding="utf-8").splitlines() if l.startswith("| V17-18 |")), "")
k = {"D1": ['"Minor, by analogy (Recommended)"', "02-FILES.jsonl", "§6 item 6", "without a stop", "V17-18"],
     "D2": ["What this does not decide"], "D3": ["2026-12-04T10:33:02Z"]}
R = [(c, [s for s in ss if s not in (row if c == "D3" else a)]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
