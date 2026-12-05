#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer, received 2026-12-05T16:57:59Z in the GE's channel, to the
Professor's P-1 at stage 2 Part 3 (STAGE2-PART-3.md §8.3; VERIFIER-REPORT-PART-3.md 545efabb4, §5): whether §8.197 L61 (S-26's
reassessment) is added to Part 4.
L1 an addendum headed 2026-12-05T16:57:59Z quoting the answer verbatim, naming P-1, §8.197 L61, S-26 and the report 545efabb4
L2 what it decides: L61 is added to Part 4 as one more site, under Part 4's verifier in the same cycle; the not-supported disposition
   is resolved by the Principal (Rulebook v1.7 §6.5 item 2); the approved Part 4 scope is otherwise unchanged; GE's reading marked
L3 what it does not decide: the wording at L61; the other Part 3 fixes; X-1, X-7 and the resumption (Q3)
Usage: python3 -I 03-methodology/checks/check_s0724_p1_l61_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-05T16:57:59Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
l1 = [s for s in ('"Add to Part 4 (Recommended)"', "P-1", "§8.197 L61", "S-26", "545efabb4") if s not in a] if a else ["addendum not found"]
l2 = [s for s in ("one more site", "Part 4's verifier", "§6.5 item 2", "otherwise unchanged", "GE's reading, not the Principal's words") if s not in a]
l3 = [s for s in ("does not decide", "wording at L61", "Q3", "X-1", "X-7") if s not in a]
R = [("L1", l1, "addendum, answer verbatim"), ("L2", l2, "what it decides"), ("L3", l3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
