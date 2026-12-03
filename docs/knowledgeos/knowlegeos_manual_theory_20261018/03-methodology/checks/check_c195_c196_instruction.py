#!/usr/bin/env python3
"""Check for the Principal's instruction of 2026-12-03T15:09:14Z (C195 completion, C196 continuation; the method frozen, theory
development continuing). Written before the record.
I1 verbatim; I2 what it settles (the consolidated instruction executed; the freeze is on the method, not on theory development);
I3 what it does not decide (access to S0689, S0690, S0701, S0702, S0705; neutral draft subjects; A6)
Usage: python3 -I 03-methodology/checks/check_c195_c196_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T15:09:14Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
V = ("I agree with the consolidated instruction. Please execute it exactly under Rulebook v1.6.",
     "Maintain the distinction between methodological freeze and continued theory development: no methodology changes; theoretical development continues through the existing review and settlement process.",
     "Stop at each prescribed handover and report the evidence, commit identifier and next responsible role.")
nd = a.split("**What this does not decide:**")[-1] if "**What this does not decide:**" in a else ""
R = [("I1", all(v in a for v in V), "verbatim"),
     ("I2", "the method" in a and "not on the theory" in a, "what it settles"),
     ("I3", all(k in nd for k in ("S0689", "S0705", "draft commit subjects", "A6")), "what it does not decide")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
