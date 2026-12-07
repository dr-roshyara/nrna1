#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received 2026-12-07T13:31:24Z (the GE's first `date -u` after
receipt, an upper bound) in the GE's channel: how C209 goes on after the Professor's session (nrna1-12) stopped with S0779-S0783
read and §8.203 drafted but not committed, no handover and no window notes (the session not listed at 2026-12-07T13:24Z).
K1 an addendum headed 2026-12-07T13:31:24Z quoting the answer verbatim, naming nrna1-12, C209, §8.203, and citing 20:12:41Z
K2 what it decides (GE's reading marked): the same session resumed, one case; the break recorded as a deviation in SETTLEMENT §7;
   the draft committed by that session (c9c407401) after the resumption; the work goes on to W1; no fresh Professor
K3 what it does not decide: a later stop without a handover (comes to the Principal); the rule text; the session-change rule of
   100 sources
Usage: python3 -I 03-methodology/checks/check_c209_professor_resume_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-07T13:31:24Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Resume nrna1-12 (Recommended)"', "nrna1-12", "C209", "§8.203", "20:12:41Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("one case", "SETTLEMENT §7", "c9c407401", "W1", "no fresh Professor", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "later stop without a handover", "rule text", "100 sources") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
