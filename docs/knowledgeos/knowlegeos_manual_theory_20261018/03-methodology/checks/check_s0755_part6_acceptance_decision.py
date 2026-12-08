#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T17:48:30Z (the GE's first
`date -u` after receipt, an upper bound; loose, taken after other work) in the GE's channel: acceptance of the stage-2 Part 6 verifier
report with its supplement (VERIFIER-SUPPLEMENT-PART-6.md, sha256 050f1df8..., 2e3567efe).
K1 an addendum headed 2026-12-08T17:48:30Z quoting the answer verbatim, naming the supplement, its sha256 prefix and commit
K2 what it decides (GE's reading marked): report and supplement accepted; Part 6's fix round with F5, F6 and F8, F7 applied by default,
   the narrower de jure ground stated, the deviations recorded; the new candidate lines join the rerun list, checked and gated by the
   GE before any edit and judged by the Part 6 verifier
K3 what it does not decide: the rerun list's scope and the Professor's added rows; the reading at any new site; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part6_acceptance_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T17:48:30Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Accept (Recommended)"', "VERIFIER-SUPPLEMENT-PART-6.md", "050f1df8", "2e3567efe", "loose") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("accepted", "F5", "F6", "F8", "F7", "by default", "de jure", "deviations", "rerun list", "gate", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "scope", "added rows", "reading at any new site", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
