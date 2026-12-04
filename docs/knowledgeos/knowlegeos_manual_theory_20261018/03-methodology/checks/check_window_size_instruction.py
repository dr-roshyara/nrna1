#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction of 2026-12-04T08:10:52Z on the window size.
D1 the instruction verbatim; evidence note now; a larger window in the next span through v1.7 (V17-15), v1.6 unchanged
D2 what it does not decide
Usage: python3 -I 03-methodology/checks/check_window_size_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T08:10:52Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"yes prepare the evidence note now and if possible encrease in next span."', "V17-15", "v1.7",
            "v1.6", "evidence note"],
     "D2": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
