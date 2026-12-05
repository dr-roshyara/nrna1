#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's approval received 2026-12-05T08:11:34Z in the GE's channel (S0724-S0754).
K1 an ACCESS-RECORD entry headed 2026-12-05T08:11:34Z quoting the answer verbatim and the four classes P1-P4 with their tracks
K2 custody, blinding, D-T2, scoring, two-stage settlement, M6 subtraction stated; base adf6db10f named
K3 the decision record carries a pointer addendum headed 2026-12-05T08:11:34Z naming the access-record entry and NO class or site word
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_protocol_decision.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[3]
acc = (L / "00-access/ACCESS-RECORD.md").read_text(encoding="utf-8")
dec = (L / "03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Entry 2026-12-05T08:11:34Z.*?(?=^## |\Z)", acc, re.M | re.S) or [""])[0]
p = (re.search(r"^## Addendum 2026-12-05T08:11:34Z.*?(?=^## |\Z)", dec, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Approve as proposed"', "P1", "P2", "P3", "P4", "stale section pointer", "concordance", "qualifier", "reconstruction") if s not in a] if a else ["entry not found"]
k2 = [s for s in ("custody", "neutral", "D-T2", "scored", "two stages", "M6", "adf6db10f") if s not in a]
bad = [w for w in ("pointer", "concordance", "qualifier", "reconstruction", "omission", "P1", "P3", "Ch. 10", "§8.19") if w in p]
k3 = (["addendum not found"] if not p else []) + ([] if "ACCESS-RECORD" in p else ["no pointer"]) + bad
R = [("K1", k1, "access entry, answer verbatim, classes"), ("K2", k2, "safeguards and base"), ("K3", k3, "neutral pointer in the decision record")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
