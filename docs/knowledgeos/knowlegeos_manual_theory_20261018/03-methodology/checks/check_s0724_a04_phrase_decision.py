#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer, received 2026-12-05T16:11:59Z in the GE's channel, to the
question Part 2's verifier left to the Principal (VERIFIER-REPORT-PART-2.md f20d8f923, §0 "Standard used for the A-04 insertion"):
whether the A-04 insertions of stage 2 Parts 1 and 2 add the home's "derived by the Professor from rule (1)" (§10.3 L320).
A1 an addendum headed 2026-12-05T16:11:59Z quoting the answer verbatim and naming the verifier report f20d8f923
A2 what it decides: the insertions stand as verified; no further edit; the derivation stays at its home §10.3 L320; Part 1 (b0edb3e3b)
   unchanged; marked as the GE's reading
A3 what it does not decide: the other Part 2 fixes, Parts 3-4, X-1, X-7
Usage: python3 -I 03-methodology/checks/check_s0724_a04_phrase_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T16:11:59Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
a1 = [s for s in ('"Leave as is (Recommended)"', "f20d8f923", "derived by the Professor from rule (1)") if s not in a] if a else ["addendum not found"]
a2 = [s for s in ("stand as verified", "no further edit", "§10.3 L320", "b0edb3e3b", "GE's reading, not the Principal's words") if s not in a]
a3 = [s for s in ("does not decide", "Parts 3", "X-1", "X-7") if s not in a]
R = [("A1", a1, "addendum, answer verbatim"), ("A2", a2, "what it decides"), ("A3", a3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
