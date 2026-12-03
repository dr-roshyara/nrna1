#!/usr/bin/env python3
"""Check for the Principal's decisions of 2026-12-03T18:59:12Z on C196 after V2 (X-01, X-10, X-11, X-13 faithful in part;
C194's settlement head committed reading "NOT committed"). Written before the record.
D1 both answers verbatim with their questions; D2 what they decide (V2's exact fixes; K-6 on C194's head status only, citing
171017865); D3 no third verifier; the GE's string check is not a fidelity judgement; then the commit
Usage: python3 -I 03-methodology/checks/check_c196_v2_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T18:59:12Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
R = [("D1", '"A: V2\'s exact fixes (Recommended)"' in a and '"Correct now, inside C196 (Recommended)"' in a and "VERIFIER-REPORT-V2.md" in a, "verbatim"),
     ("D2", all(k in a for k in ("W1-01", "not touched", "171017865", "K-6", "status sentence", "X-13")), "what it decides"),
     ("D3", "no third verif" in a and "not a fidelity judgement" in a and "commits" in a, "no third verifier; string check; commit")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
