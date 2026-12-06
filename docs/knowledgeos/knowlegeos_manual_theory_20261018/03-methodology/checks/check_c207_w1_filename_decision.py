#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received 2026-12-06T05:00:02Z in the GE's channel: the name of
C207's W1 step-2 report (saved as REVIEW-W1.md, not REVIEW-REPORT-W1.md; the Professor's rename refused by its harness).
K1 an addendum headed 2026-12-06T05:00:02Z quoting the answer verbatim and naming REVIEW-W1.md and REVIEW-REPORT-W1.md
K2 what it decides (GE's reading marked): the name stays, one case; content and sha256 4b894841 unchanged; recorded in SETTLEMENT §7;
   the GE's commission names REVIEW-W1.md and the scope check's S5 is read with that name; no git operation
K3 what it does not decide: the name in later windows (REVIEW-REPORT-W1.md as before); any change to save_handback.py or the checks
Usage: python3 -I 03-methodology/checks/check_c207_w1_filename_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-06T05:00:02Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Keep the name (Recommended)"', "REVIEW-W1.md", "REVIEW-REPORT-W1.md") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("one case", "4b894841", "SETTLEMENT §7", "S5", "no git operation", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "later windows", "save_handback.py") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
