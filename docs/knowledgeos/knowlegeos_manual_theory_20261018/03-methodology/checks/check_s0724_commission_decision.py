#!/usr/bin/env python3
"""Check for the record (written before it) of two Principal messages received 2026-12-05 in the GE's channel (GE nrna1-bf):
07:39:33Z the GE's duty to ask the Principal and to authorise the Professor; 07:39:54Z the consolidation S0724-S0754 commission
answered (Q1 Ch. 10; Q3 planted-gap test runs; Q2/Q4/Q5 as proposed; Q6 open items stay open).
D1 an addendum headed 2026-12-05T07:39:33Z quoting the message verbatim, as received
D2 what it decides: the GE asks the Principal for the decisions the work needs and conveys each authorisation to the Professor by
   the direct line; the decision stays the Principal's; marked as the GE's reading; whether it is standing (v1.7 §13) left open
E1 an addendum headed 2026-12-05T07:39:54Z quoting the four answers verbatim
E2 what it decides: Ch. 10 rotated; planted-gap test runs (protocol to the Principal before anything is commissioned, K1; plant
   sites subtracted from residual defects); M1-M6 authorised with the comparators recounted first; X-7 and X-1 at settlement;
   open items stay open; the proposal b8e7a4c1d named
E3 what it does not decide: X-7 continue or stop; X-1; the open items themselves; the plants
Usage: python3 -I 03-methodology/checks/check_s0724_commission_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
def add(t): return (re.search(r"^## Addendum " + re.escape(t) + r".*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
a, b = add("2026-12-05T07:39:33Z"), add("2026-12-05T07:39:54Z")
d1 = [s for s in ('"as GE its your duty to ask me and authorize prof for his job : can you udpate your duty ?"',) if s not in a] if a else ["addendum not found"]
d2 = [s for s in ("direct line", "stays the Principal's", "GE's reading, not the Principal's words", "§13", "nrna1-81") if s not in a]
e1 = [s for s in ('"Ch. 10 in full (Recommended)"', '"Run it (Recommended)"', '"As proposed (Recommended)"', '"Stay open (Recommended)"') if s not in b] if b else ["addendum not found"]
e2 = [s for s in ("Ch. 10", "K1", "residual", "M1", "M6", "recount", "at settlement", "stay open", "b8e7a4c1d") if s not in b]
e3 = [s for s in ("does not decide", "continue or stop", "X-1", "plants") if s not in b]
R = [("D1", d1, "duty addendum, message verbatim"), ("D2", d2, "duty: what it decides"),
     ("E1", e1, "commission addendum, answers verbatim"), ("E2", e2, "commission: what it decides"), ("E3", e3, "commission: what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
