#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's decision 2026-12-04T12:16:03Z on the third verification's six minor
defects (RULEBOOK-v1.7-VERIFICATION-3.md, d7945c558).
E1 an addendum headed 2026-12-04T12:16:03Z; the question and the chosen answer quoted verbatim
E2 what it decides: NV-1..NV-6 applied in the verifier's exact wording, each with a string check written first; no fourth verifier;
   minor-only counts as passing for 11:43:59Z; then the approval package
E3 what it does not decide: approval itself; synchronisation; activation; the S0651 A6 test; observation 3 (verifier access to an
   excluded-list source)
Usage: python3 -I 03-methodology/checks/check_v17_minor_defects_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T12:16:03Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
e1 = [s for s in ("How should the 6 minor defects be handled?", "\"Apply exactly, then approve (Recommended)\"",
                  "GE applies the checker's exact wording for all 6") if s not in a] if a else ["addendum not found"]
e2 = [s for s in ("NV-1", "NV-6", "exact wording", "string check", "no fourth verifier", "passing", "approval package") if s not in a]
e3 = [s for s in ("does not decide", "approval", "synchronisation", "activation", "S0651", "observation 3") if s not in a]
R = [("E1", e1, "addendum, question and answer verbatim"), ("E2", e2, "what it decides"), ("E3", e3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
