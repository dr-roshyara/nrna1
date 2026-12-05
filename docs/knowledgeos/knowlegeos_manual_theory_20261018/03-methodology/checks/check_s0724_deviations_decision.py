#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two rulings received 2026-12-05T07:58:58Z in the GE's channel:
the Professor's (nrna1-81) git-history deviation and two minor deviations accepted as recorded; the GE's commit subject 01b4f8a52
accepted as recorded.
V1 an addendum headed 2026-12-05T07:58:58Z quoting both answers verbatim
V2 what it decides: one-case acceptance; the Professor resumes; nothing relies on git; stop list and 18:03:40Z unchanged; the GE's
   subjects neutral from here on; marked as the GE's reading
V3 what it does not decide: any future git-history deviation; any change to the stop list
Usage: python3 -I 03-methodology/checks/check_s0724_deviations_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T07:58:58Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
v1 = [s for s in ("git log -1", "git show --stat HEAD", '"Accept as recorded"', "01b4f8a52") if s not in a] if a else ["addendum not found"]
v2 = [s for s in ("one-case", "resumes", "relies on nothing from git", "18:03:40Z", "unchanged", "neutral", "GE's reading, not the Principal's words") if s not in a]
v3 = [s for s in ("does not decide", "future git-history deviation", "stop list") if s not in a]
R = [("V1", v1, "addendum, answers verbatim"), ("V2", v2, "what it decides"), ("V3", v3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
