#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's three answers to Q3, received 2026-12-05T18:17:21Z in the GE's channel,
at the settlement of the consolidation S0724-S0754 (SETTLEMENT-PROPOSAL.md §13 Q3; settlement eaad144c9; the GE's measurement sheet
e218ce62a, its check b4e4ed0d7; the commission's decision 2026-12-05T07:39:54Z, item 4).
K1 an addendum headed 2026-12-05T18:17:21Z quoting the three answers verbatim, naming the settlement eaad144c9 and the sheet e218ce62a
K2 what it decides: X-1 continues (a fresh Professor session per window); X-7 continues (larger windows, with its measures and stop
   rule); reading resumes at S0755 under Rulebook v1.7; GE's reading marked
K3 what it does not decide: any change to v1.7's text (X-7's *Runs* clause, §13 listing); the next consolidation's design; the open
   points carried (C204 §10 point 1); the deviations reported (not ruled)
Usage: python3 -I 03-methodology/checks/check_s0724_q3_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T18:17:21Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Continue X-1"', '"Continue X-7"', '"Resume at S0755"', "eaad144c9", "e218ce62a") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("X-1 continues", "X-7 continues", "stop rule", "S0755", "v1.7", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "v1.7's text", "C204 §10 point 1", "deviations") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
