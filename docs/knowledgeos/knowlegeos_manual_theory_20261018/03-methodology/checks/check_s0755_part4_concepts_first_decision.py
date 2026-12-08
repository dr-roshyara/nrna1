#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T13:33:23Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, confirming "Concepts first" for stage-2 Part 4 of consolidation S0755-S0786,
which the Principal first gave in the Professor's session (relayed by the Professor, about 12:5xZ, not received by the GE).
K1 an addendum headed 2026-12-08T13:33:23Z quoting the three answers verbatim, naming the relay, the commission 4954766d5 and the gate
   9a19235f7
K2 what it decides (GE's reading marked): Part 4 now applies the 28 conceptual rows named by the Professor plus #32 and #41-#43 at
   their claim sites; the other copy and form rows, and the title, index, map and summary sites of #32 and #41-#43, go to one
   script-checked batch pass at the end of the consolidation or are carried; the copies-check flags to dispose now are those on lines
   the Part changes; the gate is rescoped by the GE and the Part commits only when it passes
K3 what it does not decide: the process proposal abde5a3c7 (P1-P4, Q1-Q5), which waits; the batch pass's form; the rule text; and it
   records that the rescoped gate is written after the Professor's working-tree edits (a GE deviation from "before the go")
Usage: python3 -I 03-methodology/checks/check_s0755_part4_concepts_first_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T13:33:23Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Yes, confirmed"', '"Changed lines only (Recommended)"', '"Claim sites now (Recommended)"')
k1 = [s for s in ans + ("relay", "4954766d5", "9a19235f7") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("28 conceptual rows", "#32", "#41", "#43", "claim sites", "batch pass", "carried", "lines the Part changes", "rescoped",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "abde5a3c7", "P1", "waits", "rule text", "after the Professor's working-tree edits") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
