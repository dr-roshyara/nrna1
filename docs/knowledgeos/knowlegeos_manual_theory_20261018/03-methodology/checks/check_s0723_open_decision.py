#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T11:11:05Z: the S0723 consolidation opened;
class B decided on the v1.7 draft.
D1 the message verbatim; the consolidation S0685-S0723 is open; v1.7 is drafted by the GE (class A, A6 option B; class B items drafted
   as proposals and marked for the Principal's decision on the draft)
D2 the theory consolidation (reviews, integration, coverage) runs under v1.6 and starts only after the Principal authorises its
   commission; v1.6 stays in force until v1.7 is approved, synchronised and activated; the freeze's point 5 is satisfied by the opening
D3 what it does not decide (Phases B and C; X-1; the planted-gap test; any reading past S0723)
Usage: python3 -I 03-methodology/checks/check_s0723_open_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T11:11:05Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"open the S0723 consolidation, decide class B on the draft"', "S0685–S0723", "is open", "class A", "option B",
            "on the draft"],
     "D2": ["under v1.6", "authorises its commission", "approved, synchronised and activated", "point 5"],
     "D3": ["What this does not decide", "Phases B and C", "X-1", "planted-gap", "S0724"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
