#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T13:00:26Z: the integration review of the
consolidation S0685-S0723 may be dispatched.
I1 an addendum headed 2026-12-04T13:00:26Z with the Principal's words verbatim
I2 what it decides: the Professor dispatches INTEGRATION-COMMISSION.md as committed (00b11f64f), on the eight reports of 1c2386280,
   under Rulebook v1.6; the GE's record of Part A's coverage limit (4c227874d) is an input the integration should know
I3 what it does not decide: the settlement; any edit to the book; v1.7's activation; the findings
Usage: python3 -I 03-methodology/checks/check_integration_dispatch_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T13:00:26Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
i1 = [s for s in ('"The integration review may be dispatched now."',) if s not in a] if a else ["addendum not found"]
i2 = [s for s in ("INTEGRATION-COMMISSION.md", "00b11f64f", "1c2386280", "v1.6", "4c227874d") if s not in a]
i3 = [s for s in ("does not decide", "settlement", "edit", "activation", "findings") if s not in a]
R = [("I1", i1, "addendum and words verbatim"), ("I2", i2, "what it decides"), ("I3", i3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
