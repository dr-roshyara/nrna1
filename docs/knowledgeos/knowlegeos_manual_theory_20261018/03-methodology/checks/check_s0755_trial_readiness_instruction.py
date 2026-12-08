#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:24:27Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: final design corrections and a trial-readiness package.
K1 an addendum headed 2026-12-08T21:24:27Z quoting key sentences verbatim
K2 what it decides (GE's reading marked): corrections to the proposal (extraction completeness, outcomes, Phase 1 challenge, phase
   boundary, authority), a reproducible corpus inventory, a trial-readiness plan, a staged decision register, a change and integrity report;
   then stop and await the Principal
K3 what it does not decide: the trial, the pilot, the Rulebook, migration, authority, canonical theory, the hold, S0787, the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_trial_readiness_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:24:27Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Do not restart the design from the beginning. Do not create another competing operating model.",
                  "Do not claim that a line-count check proves intellectual completeness.",
                  "Do not introduce concept-by-concept Phase 2 work during Phase 1 as a routine shortcut.",
                  "Submit the completed package for Principal Review. Stop after submission and await the Principal's decision.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("extraction completeness", "outcomes", "inventory", "trial-readiness", "staged", "integrity", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "trial", "pilot", "Rulebook", "migration", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
