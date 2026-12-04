#!/usr/bin/env python3
"""Check for the GE's preparation handover for the consolidation S0685-S0723 (authorised 2026-12-04T11:43:59Z), written before it.
H1 authority (11:43:59Z, the authorised commission af310729b); no planted-gap test; v1.6 governs; X-1 (a fresh Professor session)
H2 the Professor's preparation tasks, from the S0651-S0684 practice (4f9c33c4a): SCOPE.md, REVIEWER-NOTE.md, reader commissions,
   INTEGRATION-COMMISSION.md, the concordance term list, 08.SUMMARY row and block 15, the BOOK-OUTLINE rotation row, the THEORY-MAP
   counts line; nothing dispatched before the GE's G1-G8 check and frozen copy
H3 the GE's tasks: G1-G8, the frozen copy equal to the working book built and verified file by file, the token measurement, the
   settlement verifiers
H4 the GE's correction of its disagreement of 11:43:59Z stated; the reader split for Ch. 9 (5,159 lines) within "one full reader per part"
Usage: python3 -I 03-methodology/checks/check_consolidation_s0685_preparation.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = L / "06-theory/manuscript/review/CONSOLIDATION-S0685-S0723-PREPARATION-HANDOVER.md"
if not P.exists():
    print("H1 FAIL: handover not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
k = {"H1": ["2026-12-04T11:43:59Z", "af310729b", "no planted-gap test", "Rulebook v1.6", "fresh Professor session"],
     "H2": ["4f9c33c4a", "SCOPE.md", "REVIEWER-NOTE.md", "INTEGRATION-COMMISSION.md", "concordance", "08.SUMMARY", "block 15",
            "rotation row", "counts line", "nothing is dispatched"],
     "H3": ["G1–G8", "frozen copy", "file by file", "token measurement", "verifier"],
     "H4": ["correction", "my disagreement", "5,159", "one full reader"]}
R = [(c, [s for s in ss if s not in t]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
