#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T13:49:20Z on Q1-Q5 of the settlement proposal of
the consolidation S0685-S0723 (SETTLEMENT-PROPOSAL.md, b56a144ce, sha256 10d74e2d...).
Q1 an addendum headed 2026-12-04T13:49:20Z with the Principal's words verbatim
Q2 what it decides, item by item: dispositions, nine highs, D2-12 rejected, four Parts; option (ii); CON-0183 and CON-0270 PROVISIONAL
   with A's verdicts recorded; CON-0082 and CON-0083 [Int], PROVISIONAL; X-1 continues, S0724 under v1.7 once synchronised and
   activated; stage 2 Part by Part with one GE-commissioned verifier per Part (§6.5)
Q3 what it does not decide: v1.7's activation itself; A6 in force before its S0651 test; X-6; any edit outside the proposal's Parts
Usage: python3 -I 03-methodology/checks/check_settlement_q1_q5_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T13:49:20Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
v = '"Q1 yes. Q2 option (ii). Q3 keep PROVISIONAL for CON-0183 and CON-0270, recording A\'s verdicts. Q4 mark [Int], keep PROVISIONAL. Q5 X-1 continues; reading resumes at S0724 under v1.7, once it is synchronised and activated."'
q1 = [s for s in (v, "b56a144ce") if s not in a] if a else ["addendum not found"]
q2 = [s for s in ("nine highs", "D2-12", "four Parts", "option (ii)", "CON-0183", "CON-0270", "CON-0082", "CON-0083", "[Int]",
                  "X-1", "S0724", "one verifier per Part", "§6.5") if s not in a]
q3 = [s for s in ("does not decide", "activation", "A6", "S0651", "X-6") if s not in a]
R = [("Q1", q1, "addendum and words verbatim"), ("Q2", q2, "what it decides"), ("Q3", q3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
