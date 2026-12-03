#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's two decisions of 2026-12-03T19:13:52Z.
K1 Decision 1 verbatim with its question: carry-over of verifier-judged wording into a missed restatement, with every condition
   (true restatement; no qualifier, modal, scope, premise, condition or attribution change; source and target recorded; GE checks
   wording and scope; anything new or uncertain to a verifier or the Principal); history not rewritten; a working practice, not rule text
K2 Decision 2 verbatim with its question: the canonical-claim candidate on S0723's agenda as a v1.7 candidate; v1.6 unchanged
K3 the three correction types named (substantive, propagation, historical)
Usage: python3 -I 03-methodology/checks/check_carryover_and_v17_agenda_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-03T19:13:52Z:.*?(?=^## Addendum|\Z)", d, re.M | re.S) or [""])[0]
k1 = ['"Yes, with those conditions (Recommended)"', "true restatement", "qualifier, modal, scope, premise, condition or attribution",
      "source and target", "GE checks the exact wording and scope", "verifier or to you", "never rewritten", "working practice", "not rule text"]
k2 = ['"Yes, on S0723\'s agenda (Recommended)"', "v1.7 candidate", "one authoritative home per claim", "Rulebook v1.6 is unchanged"]
k3 = ["substantive", "propagation", "historical"]
R = [("K1", all(s in a for s in k1), "carry-over", [s for s in k1 if s not in a]),
     ("K2", all(s in a for s in k2), "S0723 agenda", [s for s in k2 if s not in a]),
     ("K3", all(s in a for s in k3), "three correction types", [s for s in k3 if s not in a])]
for c, ok, l, miss in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" (missing: {miss})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
