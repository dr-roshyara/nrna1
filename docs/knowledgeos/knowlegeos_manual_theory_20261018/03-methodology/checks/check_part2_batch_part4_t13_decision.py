#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T15:33:04Z: the three copy-ready lines
(Part 2 batch; Part 4 go; T13 option (c)) sent back as the Principal's decision.
B1 an addendum headed 2026-12-04T15:33:04Z quoting the three lines verbatim, and stating the form (the GE's three items pasted back)
B2 what it decides: Part 2's ten items applied in the verifier's exact wording (VERIFIER-REPORT-PART-2.md, fd5375681), with the GE's
   string check before the commit; the Ch. 10 lines carried; #12 alternative; Part 4 may start on its own files, map and register
   after Part 2 commits; T13 and B-16, C-10 carried; confirms what the Professor reported from its own session
B3 what it does not decide: Part 4's verification, the settlement, v1.7's activation
Usage: python3 -I 03-methodology/checks/check_part2_batch_part4_t13_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T15:33:04Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
L1 = "Part 2: apply all of the verifier's exact fixes (its §8, items 1–10) in one batch; the two Ch. 10 lines are carried; for #12 the Professor may instead cite a supporting passage."
L2 = "Part 4 may start now on its own files; map and register edits wait until Part 2 commits; commits stay in sequence."
L3 = "T13 (Ch. 9 and Part 4), and the held B-16 and C-10: option (c), carried unapplied, with the reason that the moves would shift cited lines."
b1 = [s for s in (L1, L2, L3, "pasted back") if s not in a] if a else ["addendum not found"]
b2 = [s for s in ("exact wording", "fd5375681", "string check", "Ch. 10", "#12", "Part 4", "T13", "B-16", "C-10", "Professor reported") if s not in a]
b3 = [s for s in ("does not decide", "Part 4's verification", "settlement", "activation") if s not in a]
R = [("B1", b1, "addendum, three lines verbatim, form"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
