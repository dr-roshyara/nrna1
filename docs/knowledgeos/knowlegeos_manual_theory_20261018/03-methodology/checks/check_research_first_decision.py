#!/usr/bin/env python3
"""Check for the Principal's decisions R-1 to R-3 of 2026-12-03T18:13:42Z (answers to the GE's questions). Written before the record.
F1 the three answers verbatim with their questions
F2 R-1: existing labels, no new status vocabulary; theory turns under §12b; Ch. 9 extended, no second model; no rule change (v1.6 frozen)
F3 R-2/R-3: the GE prepares now; the turn opens at the S0723 consolidation's development agenda; question: the derivation chain, §9.22
Usage: python3 -I 03-methodology/checks/check_research_first_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T18:13:42Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
R = [("F1", all(a.count(f'"{x}"') == 1 for x in ("Issued (Recommended)", "At S0723 (Recommended)", "Derivation chain §9.22 (Recommended)"))
            and all(q in a for q in ("R-1: Should the research-first", "R-2: When should the next theory turn", "R-3: Which question")), "verbatim"),
     ("F2", all(k in a for k in ("no new status vocabulary", "§12b", "Ch. 9", "no second", "changes no rule")), "R-1"),
     ("F3", all(k in a for k in ("prepares", "S0723", "development agenda", "derivation chain", "§9.22")), "R-2, R-3")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
