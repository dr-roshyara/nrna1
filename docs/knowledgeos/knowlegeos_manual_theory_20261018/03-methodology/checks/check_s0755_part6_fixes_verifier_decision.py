#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T18:23:12Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the Part 6 fix-round verifier report of consolidation S0755-S0786
(VERIFIER-REPORT-PART-6-FIXES.md, sha256 f2e59ccd..., 7e563cfbf).
K1 an addendum headed 2026-12-08T18:23:12Z quoting the two answers verbatim, naming the report, its sha256 prefix and commit
K2 what it decides (GE's reading marked): sent back once to read each row's claim body whole and state "read everything listed"; the
   fixes wait for the supplement and the GE's fix check; P6-61 takes F1 (the old words with "A1-recognized, §9.12 L59")
K3 what it does not decide: the layout fixes F2-F11 and the promotion candidates (standing default; carry list); the record's silence
   on the gate correction dbf11c926; the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part6_fixes_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T18:23:12Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Send back once (Recommended)"', '"F1: recognized (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-6-FIXES.md", "f2e59ccd", "7e563cfbf") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("sent back once", "claim body", "read everything listed", "P6-61", "F1", "A1-recognized", "§9.12 L59", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "F2", "F11", "promotion candidates", "carry list", "dbf11c926", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
