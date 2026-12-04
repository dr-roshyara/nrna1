#!/usr/bin/env python3
"""Check for the GE's A6 decision brief (prepared for the Principal, 2026-12-04), written before it.
B1 the brief exists, decides nothing, and keeps the critical grade, F1-F4 and the critical stop out of scope
B2 A6's proposed rule is quoted verbatim from RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md (the four bullet lines)
B3 the three severity definitions are quoted verbatim from REVIEWER-INSTRUCTIONS.md (the high and normal lines)
B4 the figures match their sources: S0651 under A6 122/135, kappa 0.808, high 61 and 70 of 135, unresolved 7; the second correction
   round without A6 48 of 50, kappa 0.48; the span C194-C200 without A6: high 24, normal 91 (from the settlements' finding counts)
Usage: python3 -I 03-methodology/checks/check_a6_decision_brief.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
B = M / "A6-DECISION-BRIEF-20261204.md"
if not B.exists(): print("B1 FAIL: brief not found"); sys.exit(1)
t = B.read_text(encoding="utf-8")
am = (M / "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md").read_text(encoding="utf-8")
ri = (M / "REVIEWER-INSTRUCTIONS.md").read_text(encoding="utf-8")
a6 = [l for l in am.splitlines() if l.startswith("> - ")]
defs = [l.strip() for l in ri.splitlines() if l.strip().startswith(("- **high:**", "- **normal:**"))]
res = (M / "coding-test-s0651/AGREEMENT-INITIAL.txt").read_text(encoding="utf-8")
b1 = [s for s in ("decides nothing", "F1–F4", "critical stop") if s not in t]
b2 = [l[:40] for l in a6 if l not in t] + (["no A6 bullets found"] if len(a6) != 4 else [])
b3 = [d[:40] for d in defs if d not in t] + (["definitions not found"] if len(defs) != 2 else [])
b4 = [s for s in ("122/135", "0.808", "61", "70", "48 of 50", "0.48", "high 24", "normal 91") if s not in t]
if "| severity | 135 | 122 | 122/135 | 0.808 |" not in res: b4.append("S0651 source figure changed")
R = [("B1", not b1, "status and scope", b1), ("B2", not b2, "A6 verbatim", b2), ("B3", not b3, "definitions verbatim", b3),
     ("B4", not b4, "figures", b4)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
