#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-05T20:04:54Z in the GE's channel, restating
the session change of 19:59:31Z and 20:00:22Z with "only".
K1 an addendum headed 2026-12-05T20:04:54Z quoting the message verbatim and citing 19:59:31Z, 20:00:22Z and 07:29:14Z
K2 what it decides (GE's reading marked): fresh GE and Professor sessions only after 100 sources read; none at any other point,
   a settled window or a consolidation included; 07:29:14Z no longer applies to either role
K3 what it does not decide: the rule text; X-7's terms; a session that cannot continue for a technical reason
Usage: python3 -I 03-methodology/checks/check_session_rotation_only_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T20:04:54Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
msg = '"GE and professor should be fresh session only after 100 file reads."'
k1 = [s for s in (msg, "19:59:31Z", "20:00:22Z", "07:29:14Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("only after 100", "consolidation", "no longer applies", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "rule text", "X-7", "technical reason") if s not in a]
R = [("K1", k1, "addendum, message verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
