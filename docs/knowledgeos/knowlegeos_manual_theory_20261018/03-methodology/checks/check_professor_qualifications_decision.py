#!/usr/bin/env python3
"""Check for the Principal's decision of 2026-12-03T13:58:53Z on the Professor's draft qualifications addendum (edd7399b7). Written before the record.
Q1 the answer verbatim ("C"), with the option it chose
Q2 the one-line pointer recorded exactly, and nothing more: the draft's other content not adopted (no second home; v1.6 frozen)
Q3 the pointer is true: RULEBOOK-v1.6.md L64-L66 name the perspectives incl. machine learning, L102 computation and ML, L379 the research role
Usage: python3 -I 03-methodology/checks/check_professor_qualifications_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T13:58:53Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
P = "The Professor's qualifications and methods are those of Rulebook v1.6 L64–L66, L102 and L379."
rb = (M / "RULEBOOK-v1.6.md").read_text(encoding="utf-8").splitlines()
R = [("Q1", '**Principal (verbatim):** "C"' in a and "edd7399b7" in a, "the answer verbatim"),
     ("Q2", P in a and "not adopted" in a and "v1.7 candidate" in a, "the pointer only; the rest not adopted"),
     ("Q3", "mathematician, statistician" in rb[63] and "machine learning" in rb[65] and "Computation and machine learning" in rb[101]
            and "principal research and theory-development agent" in rb[378], "the pointer's lines say what it claims")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
