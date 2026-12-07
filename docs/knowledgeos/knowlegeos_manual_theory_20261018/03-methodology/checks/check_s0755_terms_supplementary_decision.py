#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before 2026-12-07T16:29:53Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: how the uses missed through the C3-TERMS.tsv defect (rows T09, T16, T17
with 3 fields, not 4; reader G's G-07) are covered in the consolidation S0755-S0786.
K1 an addendum headed 2026-12-07T16:29:53Z quoting the answer verbatim, naming C3-TERMS.tsv, T09, T16, T17 and G-07
K2 what it decides (GE's reading marked): H finishes unchanged; the Professor repairs the three rows in a separate, recorded commit,
   checked first by the GE; a fresh reader marks every use of the three missed forms only, on the frozen copy, before the
   integration; G's and H's reports stand as they ran
K3 what it does not decide: the judgement of the missed uses (the readers' and the integration's); the GE's missed structure check
   (recorded as the GE's deviation); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_terms_supplementary_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-07T16:29:53Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Supplementary read (Recommended)"', "C3-TERMS.tsv", "T09", "T16", "T17", "G-07") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("separate", "checked first", "fresh reader", "three missed forms", "frozen copy", "before the integration",
                  "stand as they ran", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "GE's deviation", "rule text") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
