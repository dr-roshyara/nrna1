#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received 2026-12-07T15:32:19Z (the GE's first `date -u` after
receipt, an upper bound) in the GE's channel, on the four questions of the proposed commission for the consolidation S0755-S0786
(06-theory/manuscript/review/CONSOLIDATION-S0755-S0786-PROPOSED-COMMISSION.md, at 0d8d15e4c).
K1 an addendum headed 2026-12-07T15:32:19Z quoting the four answers verbatim, naming the commission and 0d8d15e4c
K2 what it decides (GE's reading marked): Ch. 0 and Ch. 1 in full; X-7 decided at settlement on the measurement sheet, with C210's
   13/28 (46 %) recorded; M1-M6 authorised with M1 by message time from C206 and M2's join extended, each by a check written first;
   the open items of §6 stay open and carried, the integration reporting their state
K3 what it does not decide: the start of the consolidation's readers (the G1-G8 brief check first); the X-7 stop-rule wording
   ("first three larger windows"); any ruling on a deviation; the rule text
Usage: python3 -I 03-methodology/checks/check_consolidation_s0755_s0786_decisions.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-07T15:32:19Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Ch. 0 and Ch. 1 (Recommended)"', '"Decide at settlement (Recommended)"', '"Authorise as proposed (Recommended)"',
       '"Stay open, carried (Recommended)"')
k1 = [s for s in ans + ("CONSOLIDATION-S0755-S0786-PROPOSED-COMMISSION.md", "0d8d15e4c") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("Ch. 0 and Ch. 1", "measurement sheet", "13/28", "M1", "M6", "message time", "C206", "join", "written first",
                  "carried", "integration", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "G1–G8", "first three larger windows", "deviation", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
