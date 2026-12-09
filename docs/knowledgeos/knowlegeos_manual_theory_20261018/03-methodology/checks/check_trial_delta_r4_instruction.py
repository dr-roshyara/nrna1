#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's R4 instruction on TRIAL-8196 delta plan R3, pasted by the Principal, received at or before 2026-12-09T05:04:35Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_r4_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-09T05:04:35Z: TRIAL-8196 delta plan R3 returned for R4.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("My recommendation is **prepare R4 as a final correction, not start the verifier on R3**.",
                  "The current instruction to run `git reset -q -- <path>` unconditionally is not accepted.",
                  "Do not use the word \"authorises\" as a synonym for \"records\" or \"traces\".",
                  "The fresh verifier must independently assess the complete line classification and reconciliation, not only exceptions.",
                  "A six-word overlap check is a mechanical indicator only.", "Do not make a finding of breach or non-breach.",
                  "Do not broaden the permitted-file list.", "The Principal Reviewer must review R4 before any execution decision.")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN-R4.md", "GE's reading, not the Principal's words", "preparation of R4 only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
