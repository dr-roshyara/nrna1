#!/usr/bin/env python3
"""Check for the Principal's decision of 2026-12-03T17:35:52Z on C195 after V2 (X-01, X-02, X-04, X-06 faithful in part;
status lines S-1..S-4 false as written). Written before the record.
D1 the answer verbatim with its question; D2 what it decides (V2's fixes in §1 W1-06, W1-08, W1-09 (b), W1-12; status lines
made true; the head line); D3 no third verifier, the GE's string check is not a fidelity judgement, then the commit
Usage: python3 -I 03-methodology/checks/check_c195_v2_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T17:35:52Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
R = [("D1", "A: V2's exact fixes (Recommended)" in a and "VERIFIER-REPORT-V2.md" in a, "verbatim"),
     ("D2", all(k in a for k in ("W1-06", "W1-08", "W1-09 (b)", "W1-12", "S-1", "S-4", "head line")), "what it decides"),
     ("D3", "no third verif" in a and "not a fidelity judgement" in a and "commits" in a, "no third verifier; string check; commit")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
