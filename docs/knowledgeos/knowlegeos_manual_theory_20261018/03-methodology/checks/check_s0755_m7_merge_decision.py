#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T20:15:30Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: the name clash of M7 (06:18:44Z tokens by phase; 20:00:25Z fitness measure).
K1 an addendum headed 2026-12-08T20:15:30Z quoting the answer verbatim, naming 06:18:44Z, 20:00:25Z and da3cb56b1, and the GE's oversight
K2 what it decides (GE's reading marked): one M7; the tokens by phase become M7.10 of the same check, its boundary ending at the hold;
   phases review, integration, proposal, Parts 1-6 and fix rounds; one check, one section, committed failing before the sheet
K3 what it does not decide: whether v1.7 is retained, amended or reconsidered; the origin analysis and X-7 (06:18:44Z items 2 and 4);
   the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_m7_merge_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:15:30Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Merge into one M7 (Recommended)"', "06:18:44Z", "20:00:25Z", "da3cb56b1", "oversight") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("one M7", "M7.10", "hold", "review, integration, proposal, Parts 1–6", "fix rounds", "failing", "before the sheet",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retained, amended or reconsidered", "origin analysis", "X-7", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
