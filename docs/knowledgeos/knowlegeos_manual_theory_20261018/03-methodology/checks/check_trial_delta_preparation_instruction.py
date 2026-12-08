#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's instruction on TRIAL-8196 post-response evidence closure, pasted by the Principal, received at or before 2026-12-08T23:18:07Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_preparation_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T23:18:07Z: TRIAL-8196 post-response evidence closure.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Accept the trial as completed and informative.", "Do not yet declare it a successful validation of the register design.",
                  "Prepare a narrowly scoped post-response verification package for the Principal's decision.",
                  "Produce one authoritative list of all changes made after the verifier's report that have not been independently re-verified.",
                  "Do not instruct the verifier to find an error or defend the Professor.",
                  "Do not retroactively claim compliance with instructions that were not read.",
                  "Use a separate working directory for the new verifier.",
                  "This instruction authorises preparation only.", "Return the prepared package to the Principal and stop.")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN.md", "GE's reading, not the Principal's words", "preparation only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
