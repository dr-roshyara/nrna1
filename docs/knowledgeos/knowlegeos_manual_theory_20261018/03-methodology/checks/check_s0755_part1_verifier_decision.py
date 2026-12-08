#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T06:53:52Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on three points of the stage-2 Part 1 verifier report of consolidation
S0755-S0786 (VERIFIER-REPORT-PART-1.md, sha256 243b301f...4a05, 0bff144c9).
K1 an addendum headed 2026-12-08T06:53:52Z quoting the three answers verbatim, naming the report, its sha256 prefix and 0bff144c9
K2 what it decides (GE's reading marked): B's five concepts (CON-0013, CON-0014, CON-0015, CON-0023, CON-0266) tagged in Part 2 with
   B's findings; CON-0016 stays core with F3's wording; the six lines (§5.01 L27, §8.38 L49, §8.142 L98, §2.8 L33, §9.07 L122,
   §2.8 L276; F6-F8, F10-F12) added to Part 5, each checked against its home first, under Part 5's verifier
K3 what it does not decide: F1, F2 and the optional fixes F4, F5, F9 (the Professor applies the required and records the optional);
   the verifier's and the Professor's deviations; the R3 count difference (911 against 874); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part1_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T06:53:52Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"In Part 2 (Recommended)"', '"Core, with F3\'s wording"', '"Add to Part 5 (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-1.md", "243b301f", "0bff144c9") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("CON-0013", "CON-0014", "CON-0015", "CON-0023", "CON-0266", "Part 2", "CON-0016", "core", "F3", "§5.01 L27", "§8.38 L49",
                  "§8.142 L98", "§2.8 L33", "§9.07 L122", "§2.8 L276", "Part 5", "checked against its home", "GE's reading, not the Principal's words")
      if s not in a]
k3 = [s for s in ("does not decide", "F1", "F2", "F4", "F5", "F9", "911", "874", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
