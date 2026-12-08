#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T18:26:35Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: acceptance of the Part 6 fix-round verifier report with its supplement
(VERIFIER-SUPPLEMENT-PART-6-FIXES.md, sha256 17c50cc2..., 920a7853d), consolidation S0755-S0786.
K1 an addendum headed 2026-12-08T18:26:35Z quoting the answer verbatim, naming the supplement, its sha256 prefix and commit
K2 what it decides (GE's reading marked): accepted with limits (the claims and rows not read whole recorded); the fix round: F1
   (P6-61), F2-F11 by default, the record noting the gate correction dbf11c926; the new candidates to the carry list
K3 what it does not decide: the batch pass; the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part6_fixes_acceptance_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T18:26:35Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Accept with limits (Recommended)"', "VERIFIER-SUPPLEMENT-PART-6-FIXES.md", "17c50cc2", "920a7853d") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("accepted with limits", "not read whole", "F1", "P6-61", "F2–F11", "by default", "dbf11c926", "carry list", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "batch pass", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
