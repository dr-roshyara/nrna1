#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-05T20:05:41Z in the GE's channel, qualifying
20:04:54Z ("fresh session only after 100 file reads").
K1 an addendum headed 2026-12-05T20:05:41Z quoting the message verbatim and citing 20:04:54Z and 19:59:31Z
K2 what it decides (GE's reading marked): a fresh session earlier than 100 sources is not forbidden; 100 is the latest point; the
   work must not stop: a change, earlier or at 100, comes with a handover and the next session carries on without a pause
K3 what it does not decide: who decides an earlier change and on what ground; whether the two roles still change together then;
   the rule text
Usage: python3 -I 03-methodology/checks/check_session_rotation_earlier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T20:05:41Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
msg = '"its not forbidden to start a fresh session erlier but the program should not stop"'
k1 = [s for s in (msg, "20:04:54Z", "19:59:31Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("not forbidden", "latest point", "must not stop", "handover", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "who decides", "together", "rule text") if s not in a]
R = [("K1", k1, "addendum, message verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
