#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's final-corrections instruction on TRIAL-8196 delta plan R1, pasted by the Principal, received at or before 2026-12-08T23:40:04Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_final_corrections_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T23:40:04Z: TRIAL-8196 delta plan R1 final corrections.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Status: FINAL PLAN CORRECTIONS AUTHORISED — EXECUTION NOT AUTHORISED",
                  "Add a separate protocol for concept tags.", "Do not silently remove M-54 from the commission.",
                  "Do not silently convert the exclusion into a verified fact.",
                  "The verifier must not claim universal academic originality from this limited delta check.",
                  "Retain Opus as the proposed verifier model.", "No execution without explicit Principal authorisation.")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md", "GE's reading, not the Principal's words", "plan correction only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
