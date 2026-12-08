#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T14:46:21Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the stage-2 Part 5 verifier report of consolidation S0755-S0786
(VERIFIER-REPORT-PART-5.md, sha256 812f225d..., c33295d8c; supplement VERIFIER-SUPPLEMENT-PART-5.md, 6115411d..., 0757e11a0).
K1 an addendum headed 2026-12-08T14:46:21Z quoting the two answers verbatim, naming the report, the supplement, their sha256 prefixes
   and commits
K2 what it decides (GE's reading marked): the report is sent back once to the same verifier for the listed items it did not read
   whole (the diff after L58, REPORT-A, REPORT-H, VERIFIER-REPORT-PART-1, VERIFIER-REPORT-PART-2, STAGE2-PART-1, §1.13, the register
   rows), ending with "read everything listed"; the fixes wait for that supplement; the cite "entry 52a" is corrected in the fix rounds
   of Part 5 and Part 6 to Rulebook §4 L159 for the "before" text and the hand check for the "after" cells
K3 what it does not decide: the fixes F1-F8 and the placement default; the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part5_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T14:46:21Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Send back once (Recommended)"', '"Correct the cite (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-5.md", "812f225d", "c33295d8c", "VERIFIER-SUPPLEMENT-PART-5.md", "6115411d", "0757e11a0")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("sent back once", "REPORT-A", "REPORT-H", "VERIFIER-REPORT-PART-1", "VERIFIER-REPORT-PART-2", "STAGE2-PART-1", "§1.13",
                  "read everything listed", "entry 52a", "§4 L159", "before", "after", "Part 6", "GE's reading, not the Principal's words")
      if s not in a]
k3 = [s for s in ("does not decide", "F1", "F8", "default", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
