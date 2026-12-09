#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's R3 instruction on TRIAL-8196 delta plan R2, pasted by the Principal, received at or before 2026-12-09T04:51:32Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_r3_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-09T04:51:32Z: TRIAL-8196 delta plan R2 returned for R3.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("**Decision: R2 is returned for one final, narrowly scoped correction. Do not execute the trial yet.**",
                  "R2's AC7 closure rule is not accepted.", "The current delta verifier must not declare AC7 satisfied.",
                  "Do not execute that audit.", "Do not claim that a text-only commission commit preserves attachments that were not included in that record.",
                  "Do not infer active time from elapsed duration.", "The previous session-log commit incident must not recur.",
                  "Do not circulate further unredacted corpus or register excerpts externally.",
                  "**Stop after preparing R3. Do not interpret this instruction as authorisation to execute the delta verification.**")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md", "GE's reading, not the Principal's words", "preparation of R3 only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
