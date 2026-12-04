#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T16:50:09Z: the go for v1.7's
synchronisation (the second part, the shared documents, after the consolidation S0685-S0723 settled, 20f32a948).
B1 an addendum headed 2026-12-04T16:50:09Z quoting the message verbatim (as received, with its trailing quotation mark)
B2 what it decides: the second part of synchronisation per the approval 12:26:51Z item 4 (REVIEWER-INSTRUCTIONS.md with A6, the
   brief and window templates, O4's wording, the stop-list pointer), §6.5 brought into line with 14:48:21Z, the remaining tools and
   RULEBOOK-v1.7-TRACEABILITY.tsv, each test-first; settled at 20f32a948
B3 what it does not decide: activation, the A6 test's result, X-6, X-7's start, L-23
Note (corrected after the record): B2 first looked for "stop list"; the record writes "the stop-list pointer". The record was
committed (61a3e5951) while B2 failed, because the GE's command piped the check through tail, which hid its exit status. The check
key is corrected; the record is not rewritten. Disclosed in the session log.
Usage: python3 -I 03-methodology/checks/check_v17_sync_go_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T16:50:09Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
b1 = [s for s in ('The GE may synchronise v1.7 now."', "trailing quotation mark") if s not in a] if a else ["addendum not found"]
b2 = [s for s in ("12:26:51Z", "REVIEWER-INSTRUCTIONS.md", "A6", "template", "O4", "stop-list", "§6.5", "14:48:21Z", "TRACEABILITY", "test-first", "20f32a948") if s not in a]
b3 = [s for s in ("does not decide", "activation", "A6 test", "X-6", "X-7", "L-23") if s not in a]
R = [("B1", b1, "addendum, message verbatim"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
