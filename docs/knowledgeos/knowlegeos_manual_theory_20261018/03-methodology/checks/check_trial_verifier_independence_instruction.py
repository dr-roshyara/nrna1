#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:53:45Z (the GE's first
`date -u` after receipt, an upper bound): the verifier's Stage 1 independence and final package integrity.
K1 an addendum headed 2026-12-08T21:53:45Z quoting key sentences verbatim
K2 what it decides (GE's reading marked): Stage 1 reads only the five sources; the frozen copy only in Stage 2; the integrity check run
   without exposing contents; both baselines kept; AC1-AC9 kept; final integrity with the commit conditional on the check; then stop
K3 what it does not decide: the baseline, the criteria, the package, either commission, the trial, the hold, S0787, the rule text
Usage: python3 -I 03-methodology/checks/check_trial_verifier_independence_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:53:45Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("The verifier must therefore not inspect the frozen book's theoretical contents before its inventory is frozen.",
                  "Do not make the baseline decision on the Principal's behalf.",
                  "Ensure the commit is conditional on the check passing.",
                  "Do not claim that a successful mechanical check proves methodological validity.",
                  "Correct the verifier-independence procedure, validate the exact final package and return it for Principal approval. Do not execute any part of the trial.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("only the five sources", "Stage 2", "integrity check", "AC1-AC9", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "baseline", "commission", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
