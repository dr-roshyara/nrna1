#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T17:49:32Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on the scope of Part 6's rerun list (STAGE2-PART-6-RERUN-LIST.md,
sha256 660485a4..., 7ae51926d) in consolidation S0755-S0786.
K1 an addendum headed 2026-12-08T17:49:32Z quoting the two answers verbatim, naming the list, its sha256 prefix and commit
K2 what it decides (GE's reading marked): the fix round edits the 96 listed rows P6-51-P6-146 only; a bare "A1" used as a citation
   stays; the verdict-shaped remainder ("with A1", "under A1") goes to the carry list for the batch pass; P6-143-P6-146 included
K3 what it does not decide: the reading at any row (the GE's check and the Part 6 verifier); §1.13 L48 (Ch. 1, carried); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part6_rerun_scope_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T17:49:32Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"List only; rest carried (Recommended)"', '"Include (Recommended)"')
k1 = [s for s in ans + ("STAGE2-PART-6-RERUN-LIST.md", "660485a4", "7ae51926d") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("P6-51", "P6-146", "citation", "with A1", "under A1", "carry list", "batch pass", "P6-143", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "reading at any row", "§1.13 L48", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
