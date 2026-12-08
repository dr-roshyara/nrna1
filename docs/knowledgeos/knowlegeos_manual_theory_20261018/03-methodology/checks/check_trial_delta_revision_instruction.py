#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's instruction on TRIAL-8196 delta-plan revision, pasted by the Principal, received at or before 2026-12-08T23:30:01Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_preparation_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T23:30:01Z: TRIAL-8196 delta-verification plan revision.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Do not authorise the proposed commission exactly as written yet.", "Return for one consolidated revision",
                  "Correct the commission so every change is either explicitly verified or explicitly excluded with a reason.",
                  "Include R-040, R-041 and R-047.", "No item may silently disappear from the verification matrix.",
                  "All changes to the plan must be traceable. Preserve the prior plan version.",
                  "No execution without a separate, explicit Principal authorisation.")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md", "GE's reading, not the Principal's words", "preparation only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
