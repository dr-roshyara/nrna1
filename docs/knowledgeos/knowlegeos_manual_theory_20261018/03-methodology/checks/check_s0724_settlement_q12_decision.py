#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers to the S0724-S0754 settlement proposal (1e542b339) Q1 and Q2,
received in the GE's channel.
S1 an addendum naming the proposal 1e542b339 and quoting both answers verbatim
S2 what it decides: dispositions approved; four Parts in sequence, one Sonnet verifier per Part commissioned by the GE, GE checks RED
   first; S-09 and S-10 corrections of record (new change-log rows, old rows kept); C204 §10 point 1's substance stays open
S3 what it does not decide: Q3 (X-1, X-7, resumption at S0755), at settlement on the measurement sheet
Usage: python3 -I 03-methodology/checks/check_s0724_settlement_q12_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T\d\d:\d\d:\d\dZ: the consolidation S0724–S0754 settlement proposal.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
s1 = [s for s in ("1e542b339", '"Approve as proposed (Recommended)"', '"(i) Corrections of record (Recommended)"') if s not in a] if a else ["addendum not found"]
s2 = [s for s in ("four Parts", "Sonnet", "RED", "S-09", "S-10", "change-log", "point 1", "stays open") if s not in a]
s3 = [s for s in ("does not decide", "Q3", "X-1", "X-7", "S0755", "measurement sheet") if s not in a]
R = [("S1", s1, "addendum, answers verbatim"), ("S2", s2, "what it decides"), ("S3", s3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
