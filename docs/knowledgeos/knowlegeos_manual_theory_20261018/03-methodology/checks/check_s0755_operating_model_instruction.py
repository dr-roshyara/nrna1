#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:15:43Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: three outside-reviewer texts on a scalable operating model, two research
phases and a revision of the register proposal.
K1 an addendum headed 2026-12-08T21:15:43Z quoting key sentences of the three texts verbatim
K2 what it decides (GE's reading marked): a revised, decision-ready proposal (D1-D7) with the operating model and a 50-source pilot design;
   two phases; full coverage kept; no productivity figures before the pilot
K3 what it does not decide: Rulebook change or amendment draft; implementation or migration; canonical theory; the hold; S0787; running
   the trial or the pilot; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_operating_model_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:15:43Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("I want you to propose a scalable operating model for processing 4,200 sources.",
                  "Calculate the expected total effort only after the pilot. Do not invent productivity figures.",
                  "First achieve complete intellectual coverage; then achieve theoretical compression.",
                  "Revise the Research Analysis and Integration Register proposal in response to the Principal Review.",
                  "Do not proceed to implementation without a separate explicit decision.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("D1", "D7", "two phases", "full coverage", "pilot", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "Rulebook", "migration", "canonical theory", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
