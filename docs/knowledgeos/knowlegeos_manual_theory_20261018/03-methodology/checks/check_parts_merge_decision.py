#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T14:35:17Z: stage-2 Parts 2 and 3 of the
consolidation S0685-S0723 merged into one Part with one verifier; Part 4 separate.
M1 an addendum headed 2026-12-04T14:35:17Z with the Principal's words verbatim
M2 what it decides: the merged Part covers proposal §11's Part 2 and Part 3 scopes (§9.10-§9.23, TODO9, their index, summary, map and
   register lines; §9.11 L27, L43 routed from Part 1; the A-12 TODO half and §9.20 L24 deferred from Part 1); one §6.5 verifier;
   Part 4 separate; it amends Q1 of 13:49:20Z in that respect only
M3 what it does not decide: Part 1's #54 and #56; the settlement; v1.7's activation
Usage: python3 -I 03-methodology/checks/check_parts_merge_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T14:35:17Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
m1 = [s for s in ('"Parts 2 and 3 are merged into one Part with one verifier; Part 4 stays separate."',) if s not in a] if a else ["addendum not found"]
m2 = [s for s in ("§9.10", "§9.23", "TODO", "§9.11 L27", "A-12", "§9.20 L24", "one verifier", "Part 4", "13:49:20Z", "Q1") if s not in a]
m3 = [s for s in ("does not decide", "#54", "#56", "settlement", "activation") if s not in a]
R = [("M1", m1, "addendum and words verbatim"), ("M2", m2, "what it decides"), ("M3", m3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
