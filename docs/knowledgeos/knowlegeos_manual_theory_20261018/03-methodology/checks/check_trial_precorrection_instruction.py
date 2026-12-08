#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:46:43Z (the GE's first
`date -u` after receipt, an upper bound): pre-execution corrections to the §8.196 trial package.
K1 an addendum headed 2026-12-08T21:46:43Z quoting key sentences verbatim
K2 what it decides (GE's reading marked): both baselines prepared and compared (the current copy kept); AC1-AC9 refined (dispositions,
   disagreement kept open, provisional signals, full-reading evidence, correction history); access audit; revised package; stop
K3 what it does not decide: the baseline, the criteria, package approval, sending commissions, the hold, S0787, the rule text
Usage: python3 -I 03-methodology/checks/check_trial_precorrection_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:46:43Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Do not silently replace the existing baseline. Do not delete the current copy or its manifest.",
                  "Do not require every intellectual question to be resolved.",
                  "Do not force agreement between Professor and verifier.",
                  "Do not claim that absence of a recorded access proves that no access occurred.",
                  "Complete the pre-execution corrections and return the revised package to the Principal. Then stop and await explicit approval.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("both baselines", "AC1-AC9", "access audit", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "baseline", "commissions", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
