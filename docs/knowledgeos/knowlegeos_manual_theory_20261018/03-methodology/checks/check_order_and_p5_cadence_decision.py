#!/usr/bin/env python3
"""Check for the Principal's decisions of 2026-12-03T12:20:59Z (order, P5 cadence, MEM-RESEARCH-001, A6, the test fix). Written before the record.
O1 verbatim; O2 A6's unfilled bracket decides nothing; O3 what it decides (S0685 first, P5 paused and its cadence,
MEM-RESEARCH-001 not sent, the test fix authorised). Usage: python3 -I 03-methodology/checks/check_order_and_p5_cadence_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T12:20:59Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
V = "Decisions of 2026-12-03: S0685 first under v1.6, in index order; P5 paused after unit 01, unit 02 (Part III) after the consolidation that settles S0685 onward, then one unit per settled consolidation; MEM-RESEARCH-001 not sent; A6 [adopted / not adopted]; test_allowed_order.py fixed by the GE test-first."
w = a.split("**What this decides:**")[-1] if "**What this decides:**" in a else ""
R = [("O1", V in a, "verbatim"), ("O2", "A6" in a and "unfilled" in a and "decides nothing" in a, "A6 not decided"),
     ("O3", all(k in w for k in ("S0685", "P5", "unit 02", "MEM-RESEARCH-001", "test_allowed_order.py")), "what it decides")]
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
