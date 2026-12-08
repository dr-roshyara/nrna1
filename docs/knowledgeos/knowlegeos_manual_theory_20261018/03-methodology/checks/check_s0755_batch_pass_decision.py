#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T19:13:43Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the batch pass of consolidation S0755-S0786 after Part 6's closure
(8143f0ba5).
K1 an addendum headed 2026-12-08T19:13:43Z quoting the three answers verbatim and naming 8143f0ba5
K2 what it decides (GE's reading marked): the batch pass (K-P, K-F, carried flags) now, before settlement, P2 not awaited: the Professor's
   commission re-reading each item's current text, the GE's check and string gate, edits with "was" notes, no verifier; the verdict-shaped
   bare "A1" remainder an open item in SETTLEMENT.md for X-7, taken up as its own verified Part after settlement; #36 re-triaged in the
   commission with its reason, checked by the GE, promoted to K-C if it reads stronger than its claim
K3 what it does not decide: the batch items' wording; settlement; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_batch_pass_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T19:13:43Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Now, before settlement (Recommended)"', '"Open item for X-7 (Recommended)"', '"Re-triage in commission (Recommended)"')
k1 = [s for s in ans + ("8143f0ba5",) if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("K-P", "K-F", "before settlement", "P2", "re-read", "string gate", "no verifier", "SETTLEMENT.md", "X-7", "verified Part",
                  "#36", "K-C", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "wording", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
