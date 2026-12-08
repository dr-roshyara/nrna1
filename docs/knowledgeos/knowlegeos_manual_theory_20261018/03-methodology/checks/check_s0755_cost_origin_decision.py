#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T06:18:44Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on three questions the GE put after the Principal asked whether the
reading is working (consolidation cost; origin of defects; when X-7 is decided), consolidation S0755-S0786.
K1 an addendum headed 2026-12-08T06:18:44Z quoting the three answers verbatim, with the figures the questions gave (37.3 M, 68.4 M,
   72 defects, 105 per 1,000, 78.6, at least 11, 46 %, 32 %)
K2 what it decides (GE's reading marked): M7 added (the consolidation's tokens from e307b3ab1 to the settlement's last commit, by phase),
   its check written by the GE before the sheet; an origin analysis by the Professor with SETTLEMENT.md, from §12a's responsibility
   column, checked by the GE against §12a, input to X-7; the Parts are not paused; X-7 at settlement as decided at 15:32:19Z
K3 what it does not decide: the X-7 outcome, the stop-rule wording, window size, any finding's wording; the token figures are the GE's,
   from local session records, not yet checked
Usage: python3 -I 03-methodology/checks/check_s0755_cost_origin_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T06:18:44Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Add M7 (Recommended)"', '"Analyse at settlement (Recommended)"', '"At settlement (Recommended)"')
k1 = [s for s in ans + ("37.3 M", "68.4 M", "72", "105 per 1,000", "78.6", "at least 11", "46 %", "32 %") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("M7", "e307b3ab1", "by phase", "check", "before the sheet", "origin analysis", "SETTLEMENT.md", "§12a", "not paused",
                  "15:32:19Z", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "stop-rule wording", "window size", "local session records") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
