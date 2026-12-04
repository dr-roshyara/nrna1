#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T13:23:44Z: the settlement proposal of the
consolidation S0685-S0723 is written in the Professor's current session (nrna1-e6).
S1 an addendum headed 2026-12-04T13:23:44Z with the Principal's words verbatim
S2 what it decides: the current session nrna1-e6 writes the proposal; X-1's fresh session stays at S0724; the proposal carries the
   Ch. 9 coding deviation with its two options, the four unverified items (report L432-435), CON-0183 and CON-0082/CON-0083
S3 what it does not decide: the settlement itself; the coding option; the concept verdicts; v1.7's activation
Usage: python3 -I 03-methodology/checks/check_settlement_session_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T13:23:44Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
s1 = [s for s in ('"Write the settlement proposal in this session."',) if s not in a] if a else ["addendum not found"]
s2 = [s for s in ("nrna1-e6", "X-1", "S0724", "Ch. 9", "two options", "L432", "CON-0183", "CON-0082", "CON-0083") if s not in a]
s3 = [s for s in ("does not decide", "settlement", "coding option", "concept", "activation") if s not in a]
R = [("S1", s1, "addendum and words verbatim"), ("S2", s2, "what it decides"), ("S3", s3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
