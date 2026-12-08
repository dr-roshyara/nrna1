#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's instruction received at or before 2026-12-08T20:25:35Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel: the M7 verifier's commission, prepared and shown, not sent.
K1 an addendum headed 2026-12-08T20:25:35Z quoting the instruction verbatim (its opening, its seven points' first words and its close)
K2 what it decides (GE's reading marked): the commission and its check written, the check committed failing, both shown before anything is
   sent; the 21 findings reconciled; Rulebook controls assessable as explicit, interpretation or unassigned; no GE interpretive
   conclusion to the verifier; "not established" allowed; the whole assigned scope read or the limit reported; disagreements kept;
   [V]/[I]/[U] kept; process adequacy assessed, the five incomplete-reading rounds and the context round
K3 what it does not decide: retaining, amending or reconsidering v1.7; the batch pass, settlement or resumption; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_m7_verifier_commission_instruction.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T20:25:35Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
k1 = [s for s in ("The M7 sheet and its passing ordinary check are acknowledged.", "1. Reconcile the 21 documented findings.",
                  "2. Make the five Rulebook controls independently assessable.", "3. Preserve the independence conditions",
                  "4. Require the verifier to read the entire assigned scope", "5. Preserve disagreements", "6. Keep the distinction",
                  "7. Include an explicit assessment of verification-process adequacy", "No decision to retain, amend or reconsider v1.7 is implied.")
      if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("shown before", "failing", "reconciled", "explicit", "interpretation", "unassigned", "not established", "limit",
                  "disagreements", "[V]", "[I]", "[U]", "process adequacy", "context", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "retaining, amending or reconsidering", "batch pass", "rule text") if s not in a]
R = [("K1", k1, "addendum, instruction verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
