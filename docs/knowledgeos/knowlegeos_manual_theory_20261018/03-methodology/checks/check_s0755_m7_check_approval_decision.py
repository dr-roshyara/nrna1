#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T20:13:18Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: approval of the M7 check (56747b9cf) with a night split.
K1 an addendum headed 2026-12-08T20:13:18Z quoting the answer verbatim and naming 56747b9cf
K2 what it decides (GE's reading marked): the check approved; one [V] figure added first, committed failing: the part of each wait between
   22:00 and 06:00 UTC beside the total, nothing reclassified; then the sheet
K3 what it does not decide: whether v1.7 is retained, amended or reconsidered; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_m7_check_approval_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:13:18Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Approve + night split (Recommended)"', "56747b9cf") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("approved", "22:00", "06:00", "nothing reclassified", "failing", "then the sheet", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retained, amended or reconsidered", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
