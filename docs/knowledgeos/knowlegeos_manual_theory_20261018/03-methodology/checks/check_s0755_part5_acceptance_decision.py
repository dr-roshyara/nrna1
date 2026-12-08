#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T15:04:53Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: acceptance of the stage-2 Part 5 verifier report with its two supplements
(VERIFIER-SUPPLEMENT-2-PART-5.md, sha256 9c67f5a8..., ec41f559f), and the place of the A1 lines Part 6's search did not catch.
K1 an addendum headed 2026-12-08T15:04:53Z quoting the two answers verbatim, naming the second supplement, its sha256 prefix and commit
K2 what it decides (GE's reading marked): the report and both supplements accepted with the deviations on record; Part 5's fix round
   under the standing default (F1, F4, F5a, F5b; F3, F6, F7, F8, F10 by default; F2 withdrawn; the 13:53:16Z add-on; THEORY-MAP L377,
   index L218 and the §8.204 title L1; the cite corrected); the missed A1 lines (§8.146 L37, §8.06 L81, §8.37 L42, §8.42 L50, index
   L160, summary L282, §1.13 L48) go to Part 6's fix round, by a rerun search with added patterns, checked and gated by the GE and
   judged by the Part 6 verifier
K3 what it does not decide: the reading at any new site; the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part5_acceptance_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T15:04:53Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Accept with limits (Recommended)"', '"Part 6 fix round (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-SUPPLEMENT-2-PART-5.md", "9c67f5a8", "ec41f559f") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("accepted", "F1", "F4", "F5a", "F5b", "F10", "F2 withdrawn", "13:53:16Z", "THEORY-MAP L377", "index L218", "§8.204 title L1",
                  "§8.146 L37", "§8.06 L81", "§8.37 L42", "§8.42 L50", "index L160", "summary L282", "§1.13 L48", "Part 6's fix round",
                  "patterns", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "reading at any new site", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
