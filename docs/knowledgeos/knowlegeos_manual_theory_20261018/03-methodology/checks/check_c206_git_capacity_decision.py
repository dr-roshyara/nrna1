#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two answers received 2026-12-05T20:12:41Z in the GE's channel: C206's
git-history deviation (the Professor's `git log -1 --format=%h` on its draft 46549bb9e) and who decides an earlier session change.
K1 an addendum headed 2026-12-05T20:12:41Z quoting both answers verbatim and citing 18:03:40Z, 07:58:58Z and 20:05:41Z
K2 what it decides (GE's reading marked): the deviation accepted as recorded, a one-case acceptance; the Professor resumes and
   dispatches W1 step 2; W1 confirms §8.200 relies on nothing from git; the stop list unchanged; the Professor decides an earlier
   change of its own session at a clean point, with a handover, reported through the GE; the GE stays
K3 what it does not decide: any future git-history deviation (stops the work and comes to the Principal); an earlier change of the
   GE; the rule text
Usage: python3 -I 03-methodology/checks/check_c206_git_capacity_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T20:12:41Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Accept as recorded"', '"Professor decides"', "18:03:40Z", "07:58:58Z", "20:05:41Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("46549bb9e", "one-case", "step 2", "relies on nothing from git", "stop list", "clean point", "handover", "GE stays", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "future git-history deviation", "earlier change of the GE", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
