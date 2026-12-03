#!/usr/bin/env python3
"""Check for the Principal's decision of 2026-12-03T13:40:00Z on C194 E-26 and E-29 (second verifier V2: faithful in part;
Rulebook v1.6 §6.5: withdrawn or put to the Principal, no third verifier). Written before the record.
D1 the decision verbatim (the AskUserQuestion answer, with the question it answered)
D2 option A's exact strings named in the record (the three fixes)
D3 no third verification; the GE confirms the strings only (not a fidelity judgement); the Professor commits after
Usage: python3 -I 03-methodology/checks/check_c194_e26_e29_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T13:40:00Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
ANS = "A: V2's exact fixes (Recommended)"
S = ("supersession is declared by a governed act (§8.14 C3 L43; CON-0214, provisional); the vendor's release does not by itself make 2.69 superseded",
     "in §8.14 C3's sense (CON-0214, provisional)", "CON-0214 (b), provisional", "determine = derive under a reflexive closure")
R = [("D1", ANS in a and "VERIFIER-REPORT-V2.md" in a, "the answer verbatim, with its question's object"),
     ("D2", all(s in a for s in S), "option A's exact strings"),
     ("D3", "no third verif" in a and "not a fidelity judgement" in a and "commits" in a, "no third verifier; string check only; then the commit")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
