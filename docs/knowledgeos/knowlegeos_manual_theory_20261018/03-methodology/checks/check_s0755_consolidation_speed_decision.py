#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T12:44:47Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on four questions the GE put after the Principal said the consolidation
must not take so long and the Professor must work correctly the first time (consolidation S0755-S0786, stage 2).
K1 an addendum headed 2026-12-08T12:44:47Z quoting the four answers verbatim, with the figures the questions gave (8-10 minutes;
   Part 1: 3 in part, 12 fixes; Part 2: 6 in part, 17 fixes; Part 3: 1 in part, 7 fixes; 147 flags; 3.5 of about 4 hours; 08:46; 12:07)
K2 what it decides (GE's reading marked): from Part 4, a GE gate check per Part, written from the commission before the go and run by
   the Professor before the Part's commit (every tool the Rulebook and proposal name run, its output and a disposition per flag in the
   record; every copy of an edited claim (title, index, map, summary) carrying the new wording); a standing default: for optional fixes
   and for which Part an item goes to, the recommended option applies at once, recorded by the GE as "applied by default", reversible
   by the Principal; rules, coverage, report acceptance and anything not fidelity still wait; the verifier's commission narrowed to each
   edit's source, home and reader finding, the record, the diff and the Rulebook sections that apply, with the verifier stating that it
   read everything listed or the report is not accepted; the origin analysis stays at settlement (06:18:44Z)
K3 what it does not decide: the Rulebook text, the X-7 outcome, window size, any finding's wording; the gate is evidence of strings,
   never of fidelity; the figures are the GE's, from commit times and the reports
Usage: python3 -I 03-methodology/checks/check_s0755_consolidation_speed_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T12:44:47Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"GE gate per Part (Recommended)"', '"Default for placement (Recommended)"', '"Narrow to the edits (Recommended)"',
       '"At settlement, as decided (Recommended)"')
k1 = [s for s in ans + ("8–10 minutes", "12 fixes", "17 fixes", "7 fixes", "147", "3.5", "08:46", "12:07") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("Part 4", "gate", "before the go", "before the Part's commit", "disposition", "title, index, map, summary",
                  "standing default", "applied by default", "reversible", "still wait", "narrowed", "read everything listed",
                  "not accepted", "06:18:44Z", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "Rulebook text", "X-7 outcome", "window size", "evidence of strings", "commit times") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
