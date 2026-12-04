#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T16:17:56Z: Part 4's verifier items as
one batch, item 8 by option (b), item 10 record-only.
B1 an addendum headed 2026-12-04T16:17:56Z quoting the line verbatim; it notes the Professor's earlier relay was not recorded
B2 what it decides: items 1-9 in the verifier's exact wording (VERIFIER-REPORT-PART-4.md, d010b8089); item 8 option (b), §8.189 L27
   "(CON-0098, provisional)" (the Professor's wording, not the verifier's) with the record's reason corrected; item 10 record-only;
   the GE's string check before the commit; no second verifier; the disclosed directory listing
B3 what it does not decide: the settlement, v1.7's synchronisation or activation
Usage: python3 -I 03-methodology/checks/check_part4_batch_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-04T16:17:56Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
L1 = "Part 4: apply the verifier's exact fixes, items 1–9, in one batch; item 8 by option (b); item 10 record-only."
b1 = [s for s in (L1, "relay") if s not in a] if a else ["addendum not found"]
b2 = [s for s in ("exact wording", "d010b8089", "(CON-0098, provisional)", "basis", "item 10", "string check", "no second verifier", "directory listing") if s not in a]
b3 = [s for s in ("does not decide", "settlement", "activation") if s not in a]
R = [("B1", b1, "addendum, line verbatim, relay not recorded"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
