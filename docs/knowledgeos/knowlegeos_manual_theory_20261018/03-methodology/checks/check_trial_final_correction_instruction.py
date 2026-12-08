#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T22:00:41Z (the GE's first
`date -u` after receipt, an upper bound): the final pre-approval correction of the trial package (C1-C3).
K1 an addendum headed 2026-12-08T22:00:41Z quoting key sentences verbatim
K2 what it decides (GE's reading marked): AC9 and §10 aligned with the M7 categories; AC3's meaning and limits stated; the mechanical
   integrity check distinguished from inspection; the package only; commit conditional on the check; then stop
K3 what it does not decide: the baseline, the criteria, the package, either commission, the trial, the hold, S0787, the rule text
Usage: python3 -I 03-methodology/checks/check_trial_final_correction_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T22:00:41Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Where the records do not permit reliable classification, report the time as unknown. Do not estimate or invent missing effort.",
                  "The verifier's inventory is an independent assessment, not an infallible ground truth.",
                  "Do not choose Option A or B on the Principal's behalf.",
                  "No further action is authorised by this instruction.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("AC9", "AC3", "integrity", "M7.11", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "baseline", "commission", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
