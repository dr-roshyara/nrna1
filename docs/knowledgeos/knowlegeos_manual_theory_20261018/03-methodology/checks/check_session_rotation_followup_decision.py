#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's three answers received 2026-12-05T20:00:22Z in the GE's channel, on how
the session change of the decision 2026-12-05T19:59:31Z (one session across windows, changed after every 100 file reads) takes effect.
K1 an addendum headed 2026-12-05T20:00:22Z quoting the three answers verbatim and citing 19:59:31Z
K2 what it decides (GE's reading marked): a file read = a source closed full or skim in index order, as close_source.py counts it;
   X-7 continues with a series break recorded at C206; the GE and the Professor change together, at the first settled window
   after 100, each with a handover
K3 what it does not decide: from which source the count starts; the rule text; X-7's window size
Usage: python3 -I 03-methodology/checks/check_session_rotation_followup_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T20:00:22Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Sources read (Recommended)"', '"Continue, break recorded"', '"Together"', "19:59:31Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("close_source.py", "index order", "series break", "C206", "together", "handover", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "count starts", "rule text", "window size") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
