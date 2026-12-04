#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T14:38:05Z on Part 1's #54 and #56 (the second
verifier's two faithful-in-part edits, VERIFIER-REPORT-PART-1-V2.md, 0c4fb54a5).
P1 an addendum headed 2026-12-04T14:38:05Z with the Principal's words verbatim
P2 what it decides: both fixes applied in the second verifier's exact wording; no third verifier (Rulebook v1.6 §6.5); the GE's
   string check (check_part1_fixes_54_56.py) written before the fix and passing before Part 1 commits; 09.99 L142 and L144 carry them
P3 what it does not decide: the merged Part 2, Part 4, the settlement, v1.7's activation
Usage: python3 -I 03-methodology/checks/check_part1_54_56_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T14:38:05Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
p1 = [s for s in ('"#54 and #56: apply the second verifier\'s exact fixes"', "0c4fb54a5") if s not in a] if a else ["addendum not found"]
p2 = [s for s in ("exact wording", "no third verifier", "check_part1_fixes_54_56.py", "L142", "L144", "commits") if s not in a]
p3 = [s for s in ("does not decide", "Part 2", "Part 4", "settlement", "activation") if s not in a]
R = [("P1", p1, "addendum and words verbatim"), ("P2", p2, "what it decides"), ("P3", p3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
