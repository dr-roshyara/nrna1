#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T08:16:45Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on two points of the stage-2 Part 2 verifier report of consolidation
S0755-S0786 (VERIFIER-REPORT-PART-2.md, sha256 e07d385f...f81b, 131e33488).
K1 an addendum headed 2026-12-08T08:16:45Z quoting the two answers verbatim, naming the report, its sha256 prefix and 131e33488
K2 what it decides (GE's reading marked): §1.17 L18 "RC-40a" and L71 "(corrected RC-20a)" removed in Part 2 by F11a-d; Part 5 also
   takes §8.127 L39, §8.131 L70, §8.134 L54, §8.19 L66, §8.32 L116, §8.33 L117, §8.38 L135, §8.146 L1, §8.117 L81 (F17), §3.5 L46
   and CON-0260, each checked against its home first; the §9.15 G3 lines judged there; a title change keeps the filename
K3 what it does not decide: the other fixes (required applied, optional recorded); the revision tags in §2.10 and §2.11 (O3), which
   go to the carry list with the others; the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part2_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T08:16:45Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Remove in Part 2 (Recommended)"', '"Add to Part 5 (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-2.md", "e07d385f", "131e33488") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("RC-40a", "RC-20a", "F11a", "Part 2", "§8.127 L39", "§8.131 L70", "§8.134 L54", "§8.19 L66", "§8.32 L116", "§8.33 L117",
                  "§8.38 L135", "§8.146 L1", "§8.117 L81", "F17", "§3.5 L46", "CON-0260", "Part 5", "checked against its home", "§9.15 G3",
                  "filename", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "§2.10", "§2.11", "carry list", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
