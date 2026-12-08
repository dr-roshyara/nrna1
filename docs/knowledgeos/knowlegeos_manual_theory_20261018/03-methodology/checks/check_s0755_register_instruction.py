#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T21:09:49Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: the Professor's intellectual responsibility and a Research Analysis and
Integration Register, to be proposed, not implemented.
K1 an addendum headed 2026-12-08T21:09:49Z quoting the instruction's key sentences verbatim
K2 what it decides (GE's reading marked): a proposal of the register's structure, one illustrative entry from an actual source and the
   changed responsibilities of the Professor; nothing binding; the Rulebook unchanged
K3 what it does not decide: a Rulebook change; a binding process; the hold (stands); S0787 (closed); the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_register_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T21:09:49Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("The Professor must act primarily as a researcher, mathematician, theoretical analyst and architect.",
                  "The Professor must maintain a central Research Analysis and Integration Register.",
                  "Do not change Rulebook v1.7 or implement this as a binding new process yet.") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("structure", "illustrative entry", "responsibilities", "proposal", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "Rulebook change", "binding", "S0787", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
