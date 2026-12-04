#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two decisions of 2026-12-04T07:15:22Z.
L1 question and answer verbatim: direct line GE <-> Professor for routine items only; decisions still to the Principal; each message recorded
L2 question and answer verbatim: V2 standing default; its conditions; GE string check still; working practice, not rule text
L3 what it does not decide
Usage: python3 -I 03-methodology/checks/check_direct_line_and_v2_default_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T07:15:22Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"L1": ['"Yes, direct line (Recommended)"', "routine items only", "Decisions still come to you", "records each message"],
     "L2": ['"Yes, standing default (Recommended)"', "nothing 'not faithful'", "exact wording for every 'in part' row",
            "the Professor accepts", "confirms the strings", "working practice", "not rule text"],
     "L3": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
