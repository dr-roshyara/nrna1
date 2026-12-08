#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-08T14:14:11Z (the GE's first
`date -u` after receipt) in the GE's channel, on accepting the stage-2 Part 4 verifier report and supplement, consolidation S0755-S0786
(VERIFIER-SUPPLEMENT-PART-4.md, sha256 5a60d8f4..., b3048d676; report c70ea8051).
K1 an addendum headed 2026-12-08T14:14:11Z quoting the answer verbatim, naming the supplement, 5a60d8f4, b3048d676 and c70ea8051
K2 what it decides (GE's reading marked): report and supplement accepted with the in-part items on record (§8.129 C1, §8.201 C2 and C3,
   §9.18, §8.204 .2 and .3); Part 4's fix round proceeds: F1 required; F2 and F3 applied by default (12:44:47Z Q2); the record's stale
   §6.5 corrected in the same round
K3 what it does not decide: the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part4_supplement_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T14:14:11Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Accept with limits (Recommended)"', "VERIFIER-SUPPLEMENT-PART-4.md", "5a60d8f4", "b3048d676", "c70ea8051") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("accepted", "§8.129 C1", "§8.201 C2", "§9.18", "§8.204 .2", "F1", "required", "F2", "F3", "applied by default", "§6.5",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
