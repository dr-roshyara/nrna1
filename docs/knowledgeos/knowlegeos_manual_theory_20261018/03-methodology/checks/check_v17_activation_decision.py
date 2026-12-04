#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T17:23:59Z: v1.7 activated; reading
resumes at S0724 under v1.7.
B1 an addendum headed 2026-12-04T17:23:59Z naming v1.7's activation and S0724, quoting the message verbatim
B2 what it decides: v1.7 in force from 2026-12-04T17:23:59Z; v1.6 superseded; A6 in force with it (its condition, the test, reported
   in RULEBOOK-v1.7-A6-TEST.md, 7f0650abe); the Status rows of v1.7 and v1.6 changed; the start gate (G1-G7) run until OPEN
B3 what it does not decide: L-23, the standing question on A6's list (RULEBOOK-v1.7-A6-TEST.md), the S0155 anomaly
Usage: python3 -I 03-methodology/checks/check_v17_activation_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-04T17:23:59Z(.*?)$(.*?)(?=^## |\Z)", d, re.M | re.S)
h, a = (m.group(1), m.group(0)) if m else ("", "")
b1 = [s for s in ("v1.7", "activat", "S0724") if s not in h] + [s for s in ('"v1.7 is activated; reading resumes at S0724 under v1.7."',) if s not in a] if m else ["addendum not found"]
b2 = [s for s in ("in force", "17:23:59Z", "superseded", "A6", "RULEBOOK-v1.7-A6-TEST.md", "7f0650abe", "Status", "start gate") if s not in a]
b3 = [s for s in ("does not decide", "L-23", "standing", "S0155") if s not in a]
R = [("B1", b1, "addendum, heading, message verbatim"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
