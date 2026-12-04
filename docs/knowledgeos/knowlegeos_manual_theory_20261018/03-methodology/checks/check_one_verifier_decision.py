#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T14:48:21Z: one verifier per settlement, on Sonnet.
O1 an addendum headed 2026-12-04T14:48:21Z with the Principal's words verbatim
O2 what it decides: from now on, every settlement (this consolidation's merged Part 2 and Part 4; windows from S0724) has one
   verifier, run on Sonnet; no second verifier; the consequence under Rulebook v1.6 §6.5 as the GE reads it (an edit not found
   faithful, or a disposition not supported, goes to the Principal); a standing operational decision that departs from §6.5 control 2;
   v1.7's text (the same control) to be brought into line at synchronisation, before S0724
O3 what it does not decide: T13; the rest of §6.5 (change record, read before citing, string check); v1.7's activation
Usage: python3 -I 03-methodology/checks/check_one_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T14:48:21Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
o1 = [s for s in ('"From now on, one verifier per settlement, running on Sonnet"',) if s not in a] if a else ["addendum not found"]
o2 = [s for s in ("one verifier", "Sonnet", "no second verifier", "Part 2", "Part 4", "S0724", "goes to the Principal", "§6.5 control 2",
                  "standing operational decision", "synchronisation") if s not in a]
o3 = [s for s in ("does not decide", "T13", "change record", "string check", "activation") if s not in a]
R = [("O1", o1, "addendum and words verbatim"), ("O2", o2, "what it decides"), ("O3", o3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
