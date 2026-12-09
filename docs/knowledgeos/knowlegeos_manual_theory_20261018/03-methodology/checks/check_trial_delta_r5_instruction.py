#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal Reviewer's R5 instruction on TRIAL-8196 delta plan R4, pasted by the Principal, received at or before 2026-12-09T05:16:28Z.
K1 an addendum with key sentences verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_delta_r5_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-09T05:16:28Z: TRIAL-8196 delta plan R4 returned for R5.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("**Do not send the verifier commission, create the verifier working directory, start the verifier, run the delta verification, or run the AC7 audit.**",
                  "do not use the special session-log procedure for new commits;",
                  "If a session-log entry cannot be added without a demonstrably safe, race-resistant operation, stop and report that the log entry was not committed. Do not improvise a workaround.",
                  "the rule that any different input commit or checksum requires a new audit specification and explicit authorisation.",
                  "ensure no test is changed after its final run without rerunning the complete test;",
                  "do not claim independent redaction validation.",
                  "**Do not send or run anything. Do not ask the verifier to begin. Do not create the AC7 audit package. Do not push or publish.**")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("TRIAL-8196-DELTA-VERIFICATION-PLAN-R5.md", "GE's reading, not the Principal's words", "preparation of R5 only") if s not in a]
k3 = [s for s in ("does not decide", "AC5", "Rulebook", "S0787", "rule text") if s not in a]
R = [("K1", k1, "instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
