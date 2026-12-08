#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T15:09:06Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the stage-2 Part 6 verifier report of consolidation S0755-S0786
(VERIFIER-REPORT-PART-6.md, sha256 d56373d8..., 2a6f0288e).
K1 an addendum headed 2026-12-08T15:09:06Z quoting the three answers verbatim, naming the report, its sha256 prefix and commit
K2 what it decides (GE's reading marked): the report sent back once (row claim bodies whole, §9.13.2, the homes read in part; "read
   everything listed"), the fix round waiting; "breaks A1" lines keep A1-recognized, F1-F4 not applied, A1-de-jure kept for lines that
   weigh A1 as a norm against another norm or say what ought to be (P6-01, P6-02), Part 5's P5-05 and P5-07 unchanged; P6-03 and P6-05
   take A1-as-form by F5 and F6, as P6-07
K3 what it does not decide: F7, F8 and the promotion candidates (standing default; the 15:04:53Z rerun); the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part6_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T15:09:06Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Send back once (Recommended)"', '"Keep recognized (Recommended)"', '"As-form for all three (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-6.md", "d56373d8", "2a6f0288e") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("sent back once", "§9.13.2", "read everything listed", "A1-recognized", "F1–F4 not applied", "A1-de-jure", "P6-01", "P6-02",
                  "P5-05", "P5-07", "P6-03", "P6-05", "A1-as-form", "F5", "F6", "P6-07", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "F7", "F8", "promotion candidates", "15:04:53Z", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
