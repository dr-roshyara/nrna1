#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two decisions of 2026-12-04T07:48:44Z.
T1 question and answer verbatim: the instruction to the Professor "start with the tooling and per-stage cost logging" confirmed and recorded; no rule change
T2 question and answer verbatim: tests for the three tools of 6ad35a7fa before any output is used as evidence
T3 what it does not decide
Usage: python3 -I 03-methodology/checks/check_tooling_instruction_and_tool_tests_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T07:48:44Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"T1": ['"Yes, record it (Recommended)"', '"start with the tooling and per-stage cost logging"', "no rule change", "S0723"],
     "T2": ['"Tests now, before use (Recommended)"', "6ad35a7fa", "section_quote_check.py", "restatement_search.py", "stage_cost.py",
            "before any", "untested tool"],
     "T3": ["What this does not decide"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
