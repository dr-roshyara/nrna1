#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's Stage A decisions, received at or before 2026-12-08T21:38:28Z (the GE's
first `date -u` after receipt, an upper bound), on PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md.
K1 an addendum headed 2026-12-08T21:38:28Z with A1 ACCEPT, A2 ACCEPT, A3 PREPARE, A4 CONDITIONAL and key sentences verbatim
K2 what it decides (GE's reading marked): the GE prepares the trial package (inventory reconciled, frozen copy, criteria, draft
   commissions, comparison and effort method) and stops; the proposal linked
K3 what it does not decide: trial execution, sending commissions, B1-B5, C1-C6, the hold, S0787, Rulebook, the rule text
Usage: python3 -I 03-methodology/checks/check_stage_a_decisions.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:38:28Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("| A1 | **ACCEPT** |", "| A2 | **ACCEPT** |", "| A3 | **PREPARE** |", "| A4 | **CONDITIONAL** |",
                  "Authorise preparation of the proposed §8.196 trial only. This is not authorisation to execute the trial.",
                  "No trial execution may begin until the Principal has explicitly approved the final trial package and separately authorised the commissions to be sent.",
                  "If any A4 condition cannot be met, stop and report the specific obstacle.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md", "frozen", "draft", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "B1", "C6", "S0787", "Rulebook", "rule text") if s not in a]
R = [("K1", k1, "addendum, decisions verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
