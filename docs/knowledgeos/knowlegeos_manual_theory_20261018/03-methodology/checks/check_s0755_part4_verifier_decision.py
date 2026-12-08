#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T13:53:16Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on two points of the stage-2 Part 4 verifier report of consolidation
S0755-S0786 (VERIFIER-REPORT-PART-4.md, sha256 f14740fa...; c70ea8051).
K1 an addendum headed 2026-12-08T13:53:16Z quoting both answers verbatim, naming the report, f14740fa and c70ea8051
K2 what it decides (GE's reading marked): the same verifier session (not a second) reads the items it marked "in part" or "not read",
   its supplement saved verbatim beside the report, the fixes waiting; the two new K-C copy sites (index L217, map L376, summary L432
   with #1's label; index L218 and the summary with #57's scope) added to Part 5 after its commit, the GE extending Part 5's gate,
   applied in Part 5's fix round and judged by Part 5's verifier
K3 what it does not decide: F1 (required) and the optional F2 and F3 (under the standing default, recorded by the GE); the record's
   stale §6.5 ("Not committed"), which the verifier found not supported and the GE's gate did not catch (a GE gap); the deviations;
   the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part4_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T13:53:16Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Send back once (Recommended)"', '"Part 5 add-on (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-4.md", "f14740fa", "c70ea8051") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("same verifier session", "not a second", "in part", "not read", "supplement", "verbatim", "fixes wait", "index L217", "map L376",
                  "summary L432", "index L218", "#1", "#57", "after its commit", "Part 5's gate", "fix round", "Part 5's verifier",
                  "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "F1", "F2", "F3", "standing default", "§6.5", "Not committed", "GE gap", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
