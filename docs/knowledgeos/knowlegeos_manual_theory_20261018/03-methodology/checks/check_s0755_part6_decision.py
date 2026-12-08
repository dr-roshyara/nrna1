#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T14:13:24Z (the GE's first
`date -u` after receipt, an upper bound; the GE's `date -u` was delayed by other work) in the GE's channel, on the 50 A1 sites found by
Part 5's §3 search (STAGE2-PART-5.md §6.5), consolidation S0755-S0786.
K1 an addendum headed 2026-12-08T14:13:24Z quoting the answer verbatim and naming STAGE2-PART-5.md §6.5 and 50 sites
K2 what it decides (GE's reading marked): a Part 6 after Part 5, K-C, limited to these sites, with commission, before-copies, a GE
   gate and a verifier judging whether each chosen reading (recognized, as-form, de jure) fits its line
K3 what it does not decide: the reading at any site; the list itself (the Professor's search, checked by the GE before the go); the
   rule text; and it records that the GE's receipt time is late
Usage: python3 -I 03-methodology/checks/check_s0755_part6_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T14:13:24Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Part 6, K-C (Recommended)"', "STAGE2-PART-5.md", "§6.5", "50") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("Part 6", "after Part 5", "K-C", "commission", "gate", "verifier", "recognized", "as-form", "de jure",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "reading at any site", "checked by the GE", "rule text", "late") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
