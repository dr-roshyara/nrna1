#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T05:58:31Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the questions of the settlement proposal of the consolidation
S0755-S0786 (SETTLEMENT-PROPOSAL.md, eb3797250, sha256 05aed843...).
K1 an addendum headed 2026-12-08T05:58:31Z quoting the four answers verbatim, naming the proposal and eb3797250
K2 what it decides (GE's reading marked): the dispositions and five Parts approved; stage 2 starts with Part 1; D F12 (ii), stays
   carried, no role marks in the summary; the R3 copies of A-01, A-03, A-07 fixed in Part 5, each checked against its home;
   E-01 applied, C209's F12 open and carried; Q4 already decided (15:32:19Z), not asked again
K3 what it does not decide: any finding's wording (the verifier's and the Principal's); C209 F12; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_settlement_proposal_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T05:58:31Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Approve (Recommended)"', '"(ii) No, stays carried"', '"(i) Fix in Part 5 (Recommended)"', '"Yes, apply E-01 (Recommended)"')
k1 = [s for s in ans + ("SETTLEMENT-PROPOSAL.md", "eb3797250") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("five Parts", "Part 1", "D F12", "carried", "Part 5", "A-01", "A-03", "A-07", "E-01", "C209", "F12", "15:32:19Z",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
