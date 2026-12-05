#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two answers received 2026-12-05T19:45:52Z in the GE's channel, on
whether the GE session and the Professor session continue past the settled window C205 (the standing decision 2026-12-04T07:29:14Z;
X-1, continued 2026-12-05T18:17:21Z).
K1 an addendum headed 2026-12-05T19:45:52Z quoting both answers verbatim and citing 07:29:14Z and 18:17:21Z
K2 what it decides (GE's reading marked): the GE session nrna1-ba continues past C205, an exception to 07:29:14Z for the GE only;
   the handover GE-HANDOVER-20261205-C205.md stays on file; X-1 unchanged, a fresh Professor session for the window from S0763
K3 what it does not decide: how many windows the GE session continues; any change to X-1 or X-7; the open items carried
Usage: python3 -I 03-methodology/checks/check_ge_session_continuation_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T19:45:52Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"GE continues here"', '"Fresh Professor (as now)"', "07:29:14Z", "18:17:21Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("nrna1-ba", "C205", "GE only", "GE-HANDOVER-20261205-C205.md", "X-1", "S0763", "fresh Professor session", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "how many windows", "X-7", "open items") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
