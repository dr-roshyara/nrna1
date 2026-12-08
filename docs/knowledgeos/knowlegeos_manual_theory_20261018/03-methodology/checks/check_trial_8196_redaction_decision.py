#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer on the D1 leak, received at or before the addendum's time.
K1 an addendum "D1 redacted extract" with the answer verbatim; K2 what it decides (GE's reading marked); K3 what it does not decide.
Usage: python3 -I 03-methodology/checks/check_trial_8196_redaction_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T2\d:\d\d:\d\dZ: the trial Professor's schema extract.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Redacted extract (Recommended)",) if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("two sentences", "SCHEMA-D1-D2.md", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "rule text") if s not in a]
R = [("K1", k1, "answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
