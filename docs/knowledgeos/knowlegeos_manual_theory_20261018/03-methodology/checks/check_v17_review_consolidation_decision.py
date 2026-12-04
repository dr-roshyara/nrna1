#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision of 2026-12-04T11:30:19Z: the v1.7 review commissioned; the
consolidation S0685-S0723's rotation as proposed, a planted-gap test, X-1 continued.
D1 the message verbatim; the v1.7 candidate's independent review by two reviewers (lane L, theory T), blind to each other, review only
D2 rotation as the GE proposes from BOOK-OUTLINE.md's order; a planted-gap test at this consolidation under §12 (protocol, scope and
   safeguards to the Principal before anything is commissioned, K1); X-1 continues (the next span in a fresh Professor session)
D3 what it does not decide (v1.7 approval; the consolidation commission's authorisation; plant contents; X-6, X-7)
Usage: python3 -I 03-methodology/checks/check_v17_review_consolidation_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T11:30:19Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k = {"D1": ['"yes to the review; rotation as proposed; planted-gap yes; X-1 continues"', "reviewer L", "reviewer T", "blind", "review only"],
     "D2": ["BOOK-OUTLINE.md", "planted-gap test", "before anything is commissioned", "K1", "X-1 continues", "fresh Professor session"],
     "D3": ["What this does not decide", "approval", "authorisation", "plant", "X-6", "X-7"]}
R = [(c, [s for s in ss if s not in a]) for c, ss in k.items()]
for c, miss in R: print(("PASS " if not miss else "FAIL ") + c + ("" if not miss else f" (missing: {miss})"))
f = [c for c, miss in R if miss]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
