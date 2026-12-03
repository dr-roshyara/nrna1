#!/usr/bin/env python3
"""Check for two records (written before them): the Principal's decision of 2026-12-03T19:04:39Z on C196's two leftovers, and the
two working practices the Principal issued to the Professor between 19:02:27Z and 19:04:20Z (exact time not given).
L1 the answer verbatim with its question; (1) fixed as one row, (2) kept as history; the GE's string check (T7), then the commit
L2 the two practices verbatim, as working practices, not rule text, with the time bounds
Usage: python3 -I 03-methodology/checks/check_c196_leftover_and_practices.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
g = lambda h: (re.search(r"^## Addendum " + re.escape(h) + r":.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
a, b = g("2026-12-03T19:04:39Z"), g("2026-12-03T19:04:20Z")
R = [("L1", '"Fix (1), keep (2) (Recommended)"' in a and "W1-01" in a and "by the observer" in a and "history" in a and "T7" in a, "leftovers"),
     ("L2", "settled status lines are written only in the settlement commit itself" in b and "SETTLEMENT §1 and §3" in b
            and "19:02:27Z" in b and "working practice" in b and "not rule text" in b, "practices")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
