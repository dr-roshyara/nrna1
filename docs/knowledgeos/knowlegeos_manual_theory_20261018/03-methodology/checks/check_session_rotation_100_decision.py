#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-05T19:59:31Z in the GE's channel, on how
long the GE and Professor sessions run (after 07:29:14Z of 2026-12-04, X-1 continued 18:17:21Z, and 19:45:52Z).
K1 an addendum headed 2026-12-05T19:59:31Z quoting the message verbatim and citing 07:29:14Z, 18:17:21Z and 19:45:52Z
K2 what it decides (GE's reading marked): the GE and the Professor each keep one session across windows; sessions are changed
   after every 100 file reads; this replaces the fresh session per window (X-1) and 19:45:52Z's "Fresh Professor (as now)"
K3 what it does not decide: what counts as a file read; whether X-7 continues and the series break at C206; the rule text;
   the handover at each change
Usage: python3 -I 03-methodology/checks/check_session_rotation_100_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T19:59:31Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
msg = '"from now on GE and professor should work on same sesson. we can change them after every 100 file reads ."'
k1 = [s for s in (msg, "07:29:14Z", "18:17:21Z", "19:45:52Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("one session across windows", "100 file reads", "X-1", "Fresh Professor (as now)", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "counts as a file read", "X-7", "C206", "rule text", "handover") if s not in a]
R = [("K1", k1, "addendum, message verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
