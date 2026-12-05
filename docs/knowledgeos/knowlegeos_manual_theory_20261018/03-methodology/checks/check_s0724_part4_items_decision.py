#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two answers, received 2026-12-05T17:32:21Z in the GE's channel, on
stage 2 Part 4 of the consolidation S0724-S0754 (STAGE2-PART-4.md §8.3; VERIFIER-REPORT-PART-4.md eb62c7c08).
K1 an addendum headed 2026-12-05T17:32:21Z quoting both answers verbatim, naming the report eb62c7c08, E20, L475, R-d, R-e, R-f, R-g
K2 what it decides: E20's second segment is recorded as a new row and as W7, with L475 and §1 E20 kept as history; R-d to R-g are
   adopted in the verifier's wording (W2, W3, W6, W10), each under the GE's string check; wording unverified for fidelity; GE's
   reading marked
K3 what it does not decide: the other Part 4 fixes; settlement; Q3 (X-1, X-7, the resumption)
Usage: python3 -I 03-methodology/checks/check_s0724_part4_items_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T17:32:21Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"New row, keep history (Recommended)"', '"Adopt them (Recommended)"', "eb62c7c08", "E20", "L475", "R-d", "R-e", "R-f", "R-g") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("new row", "W7", "as history", "W2", "W3", "W6", "W10", "string check", "unverified for fidelity", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "settlement", "Q3", "X-1", "X-7") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
