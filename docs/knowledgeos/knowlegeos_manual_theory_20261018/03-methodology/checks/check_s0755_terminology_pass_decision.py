#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:07:01Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: the role-by-phase figure and book-wide terminology passes.
K1 an addendum headed 2026-12-08T21:07:01Z quoting the instruction's key sentences verbatim
K2 what it decides (GE's reading marked): the role-by-phase split committed as a checked, derived figure (active and tool apart, overlap
   stated, totals reconciled, unknowns kept); the redesign of book-wide terminology passes approved as a recommendation (mapping approved,
   script for deterministic cases, ambiguous cases to manual review, exhaustive mechanical checks, independent check of the logic and of
   representative semantic cases, own change record); the recommendations updated; W9 kept separate
K3 what it does not decide: a Rulebook amendment or any waiver of a binding requirement; retaining, amending or reconsidering v1.7; the
   hold (stands); S0787 (closed); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_terminology_pass_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:07:01Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("Approved, subject to reconciliation and validation.", "I approve the proposed redesign.",
                  "A terminology-only change must not automatically trigger a full conceptual verification cycle across every affected file.",
                  "This does not waive conceptual verification where wording changes meaning.",
                  "Keep W9 (canonical claim source and generated restatements) as a separate architectural improvement.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("derived", "active and tool", "overlap", "reconciled", "unknown", "mapping", "script", "ambiguous", "exhaustive",
                  "representative", "change record", "W9", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "Rulebook amendment", "retaining, amending or reconsidering", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
