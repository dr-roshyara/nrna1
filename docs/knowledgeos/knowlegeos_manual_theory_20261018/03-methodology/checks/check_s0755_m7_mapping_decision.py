#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T20:05:59Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: M7's principle mapping follows Rulebook v1.7 §0 as written.
K1 an addendum headed 2026-12-08T20:05:59Z quoting the two messages verbatim
K2 what it decides (GE's reading marked): each rule to its one principle; a second only by a named dependency with its justification;
   controls from Principal decisions name their decision record; no free multi-principle mapping; Rulebook requirements and
   Principal-authorised procedural controls kept apart; the check committed failing and shown before the sheet; the hold and no S0787
K3 what it does not decide: whether v1.7 is retained, amended or reconsidered (reserved to the Principal); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_m7_mapping_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:05:59Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ('"go ahead with the Rulebook mapping"', "Apply §0 as written", "Do not introduce free multi-principle mapping",
                  "That decision remains reserved for me.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("one principle", "named dependency", "decision record", "free multi-principle", "Principal-authorised", "failing",
                  "before the sheet", "S0787", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retained, amended or reconsidered", "rule text") if s not in a]
R = [("K1", k1, "addendum, messages verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
