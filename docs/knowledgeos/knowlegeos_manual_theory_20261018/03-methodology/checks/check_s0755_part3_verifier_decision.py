#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T12:07:09Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on three points of the stage-2 Part 3 verifier report of consolidation
S0755-S0786 (VERIFIER-REPORT-PART-3.md, sha256 7817a94b...8013, 374c94a52).
K1 an addendum headed 2026-12-08T12:07:09Z quoting the three answers verbatim, naming the report, its sha256 prefix and 374c94a52
K2 what it decides (GE's reading marked): the same verifier session (not a second verifier) is sent the items its commission listed and
   it did not read (the Rulebook whole, REPORT-D and REPORT-D2 whole, the integration report's sections, the settlement proposal's
   sections, the C205-C207 SETTLEMENT.md, §8.189 C2, §8.192 C2, the record's §7 checks), its supplement saved verbatim beside the
   report, and the fixes wait for it; F2 and F3 not applied (the record's §6.4 non-edit kept); TODO T8-15 row to Part 5
K3 what it does not decide: F1 (required, answering #21) and F4 (Part 4's); the verifier's and the Professor's deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part3_verifier_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T12:07:09Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Send back (Recommended)"', '"Keep non-edit (Recommended)"', '"Add to Part 5 (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-REPORT-PART-3.md", "7817a94b", "374c94a52") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("same verifier session", "not a second verifier", "Rulebook", "REPORT-D", "INTEGRATION-REPORT", "SETTLEMENT-PROPOSAL",
                  "SETTLEMENT.md", "§8.189 C2", "§8.192 C2", "§7", "supplement", "verbatim", "fixes wait", "F2", "F3", "not applied",
                  "§6.4", "T8-15", "Part 5", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "F1", "#21", "F4", "Part 4", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
