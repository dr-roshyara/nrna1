#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T17:10:54Z: rulebook_extract.py and
window_status.py carried; the start gate built.
B1 an addendum headed 2026-12-04T17:10:54Z quoting the message verbatim (as received, with its trailing quotation mark)
B2 what it decides: the two tools carried (GE tool items, carry item 9's owner), not synchronisation targets for activation; why they
   are unused in the next window (extracts only after X-6; window_status "where it exists"); the start gate built test-first;
   target S12 of check_v17_sync_targets.py narrowed accordingly
B3 what it does not decide: activation, the A6 test, X-6
Usage: python3 -I 03-methodology/checks/check_v17_tools_carry_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T17:10:54Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
b1 = [s for s in ('Carry rulebook_extract.py and window_status.py; build the start gate."', "trailing quotation mark") if s not in a] if a else ["addendum not found"]
b2 = [s for s in ("rulebook_extract.py", "window_status.py", "carry item 9", "X-6", "where it exists", "start gate", "test-first", "S12") if s not in a]
b3 = [s for s in ("does not decide", "activation", "A6 test") if s not in a]
R = [("B1", b1, "addendum, message verbatim"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
