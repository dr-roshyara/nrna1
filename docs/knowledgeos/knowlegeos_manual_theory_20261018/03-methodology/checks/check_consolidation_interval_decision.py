#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision received 2026-12-05T18:22:52Z in the GE's channel, on the
consolidation interval (Rulebook v1.7 §5: "A consolidation every 25 sources read in index order", enforced by close_source.py).
K1 an addendum headed 2026-12-05T18:22:52Z quoting the Principal verbatim, naming v1.7 §5, the figure 25 and close_source.py
K2 what it decides (GE's reading marked): the Professor chooses the interval between 30 and 50 sources read; 30 is kept if the
   result is not good; up to 50 if there is capacity
K3 what it does not decide: the rule text (amendment or recorded exception); the tool change (close_source.py still refuses at 25);
   the criteria for "not good" and "capacity", and who judges them; when it starts (S0755)
Usage: python3 -I 03-methodology/checks/check_consolidation_interval_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T18:22:52Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
Q = '"yes professor can decide with ai intelligence between 30 to 50. If the result is not good, then it keeps only 30 if it has capacity it can go upt 50."'
k1 = [s for s in (Q, "v1.7 §5", "25", "close_source.py") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("between 30 and 50", "30 is kept", "up to 50", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "rule text", "refuses at 25", "not good", "capacity", "S0755") if s not in a]
R = [("K1", k1, "addendum, words verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
