#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answer received at or before the time in the addendum's heading (the GE's
first `date -u` after receipt) in the GE's channel, on the form of new body text in stage-2 Part 4 of consolidation S0755-S0786
(commission STAGE2-PART-4.md, 4954766d5, §1 L55).
K1 an addendum headed 2026-12-08T1x:xx:xxZ "the form of new body text" quoting the answer verbatim and naming 4954766d5 and L55
K2 what it decides (GE's reading marked): E-06's body sentences, E2-05's candidate-proposition bullet and E-14's Lineage readings are
   appended to the end of the claim's last body bullet as italic-labelled groups, no new line; the gate 9a19235f7 keeps the line counts;
   the verifier judges whether each group reads as a body sentence
K3 what it does not decide: the wording of any group; the proposal's text; the rule text; and it records the GE's own misstatement in
   the 12:44:47Z question ("at least 11 of them high"; the 11 are defects in text window verifiers judged faithful, INTEGRATION-REPORT
   L607; the high findings are 6, three in the span and three in the rotated chapters)
Usage: python3 -I 03-methodology/checks/check_s0755_part4_body_form_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T1\d:\d\d:\d\dZ: the form of new body text.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"Append, no new lines (Recommended)"', "4954766d5", "L55") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("E-06", "E2-05", "E-14", "last body bullet", "italic-labelled", "no new line", "9a19235f7", "line counts", "verifier",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "wording", "rule text", "at least 11 of them high", "L607", "6") if s not in a]
R = [("K1", k1, "addendum, answer verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
