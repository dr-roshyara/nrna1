#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's three answers received 2026-12-05T18:23:43Z in the GE's channel, on how
the consolidation interval of the decision 2026-12-05T18:22:52Z (30-50 sources read, chosen by the Professor) takes effect.
K1 an addendum headed 2026-12-05T18:23:43Z quoting the three answers verbatim and citing 18:22:52Z
K2 what it decides (GE's reading marked): the GE changes close_source.py test first (no gate below 30, refusal at 50, the chosen
   figure recorded per span) before S0755; the Professor chooses on the GE's measures and records why, concerns to the Principal;
   the addendum stands as a recorded exception to v1.7 §5 from S0755, the next revision writes the range
K3 what it does not decide: thresholds for "not good" or "capacity"; any change to X-7 or X-1
Usage: python3 -I 03-methodology/checks/check_consolidation_interval_followup_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T18:23:43Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Yes, change it (Recommended)"', '"Professor, on GE measures (Recommended)"', '"Recorded exception (Recommended)"', "18:22:52Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("close_source.py", "test first", "below 30", "at 50", "S0755", "records why", "recorded exception", "v1.7 §5", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "thresholds", "X-7", "X-1") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
