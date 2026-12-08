#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T19:52:53Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, after a pasted review recommending a v1.7 methodology fitness review with
consolidation S0755-S0786 as its case study.
K1 an addendum headed 2026-12-08T19:52:53Z quoting the two answers verbatim, naming 8143f0ba5 and the batch-pass decision 19:13:43Z
K2 what it decides (GE's reading marked): all held, the Professor's go for the batch commission withdrawn; the book stays at 8143f0ba5,
   Parts 1-6 closed; the batch pass and settlement wait for the review; no reading of S0787; the GE assembles measured evidence as an
   extension of X-7's measurement sheet, checks first; the judgement on v1.7 stays the Principal's; nothing to an outside service
K3 what it does not decide: whether v1.7 is retained, amended or reconsidered; the 19:13:43Z decision's fate; the pasted text's
   authorship; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_fitness_review_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T19:52:53Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Hold all, review first (Recommended)"', '"GE evidence, X-7 extended (Recommended)"')
k1 = [s for s in ans + ("8143f0ba5", "19:13:43Z") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("withdrawn", "Parts 1–6", "batch pass", "settlement", "S0787", "measured evidence", "X-7", "checks", "Principal's",
                  "outside service", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retained, amended or reconsidered", "authorship", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
