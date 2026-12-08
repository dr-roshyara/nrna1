#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T20:29:54Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: back to the original question; a concise Operational Cost and Waiver
Assessment from the existing M7 evidence; the broad verifier commission paused; a narrow independent review proposed.
K1 an addendum headed 2026-12-08T20:29:54Z quoting the instruction's key sentences verbatim
K2 what it decides (GE's reading marked): the assessment; its four origin categories; waivers only as recommendations; the broad commission
   (check 2de3e5123, commission unwritten) paused; a narrow review proposed; the hold and no S0787
K3 what it does not decide: any waiver, any Rulebook amendment, retaining, amending or reconsidering v1.7; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_waiver_assessment_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:29:54Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Please prepare a concise Operational Cost and Waiver Assessment using the existing M7 evidence.",
                  "For now, pause expansion of the broad independent-verifier commission.",
                  "Do not amend the Rulebook or waive any binding requirement at this stage.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("Operational Cost and Waiver Assessment", "Rulebook v1.7", "Principal's decisions", "GE or the Professor", "redundant",
                  "recommendations", "paused", "2de3e5123", "narrow", "S0787", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "waiver", "amendment", "retaining, amending or reconsidering", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
