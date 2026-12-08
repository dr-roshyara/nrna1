#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's answers received at or before 2026-12-08T12:27:49Z (the GE's first
`date -u` after receipt, an upper bound) in the GE's channel, on four points of the stage-2 Part 3 verifier supplement of consolidation
S0755-S0786 (VERIFIER-SUPPLEMENT-PART-3.md, sha256 af8617e7...ff6d, 1a7ef452f).
K1 an addendum headed 2026-12-08T12:27:49Z quoting the four answers verbatim, naming the supplement, its sha256 prefix and 1a7ef452f
K2 what it decides (GE's reading marked): the report and supplement accepted with their limits on record, the fixes proceed; F7 applied
   and claim_copies_check.py run by the Professor, each flag given a disposition in the record's §12 before the fix commit, any flag on
   Part 3's claims needing an edit to Part 5; F5 and F6 not applied, the three copies (index L214, map L373, summary L429) to Part 5
   with C2's "not adopted" flag; the "application" tags of rows #8, #18, #27, #32 kept, the tension with the Rulebook's Known gap
   (§4 L167) noted as an observation for X-7 and the rule review, no rule text changed
K3 what it does not decide: F1 (required) and F4 (Part 4's); the annotation form ("was …" quoting the old wording, the verifier's
   observation on L155); the deviations; the rule text
Usage: python3 -I 03-methodology/checks/check_s0755_part3_supplement_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
a = (re.search(r"^## Addendum 2026-12-08T12:27:49Z.*?(?=^## |\Z)", d, re.M | re.S) or [""])[0]
ans = ('"Accept with limits (Recommended)"', '"Dispose in fix round (Recommended)"', '"Part 5 with index (Recommended)"',
       '"Keep, note for X-7 (Recommended)"')
k1 = [s for s in ans + ("VERIFIER-SUPPLEMENT-PART-3.md", "af8617e7", "1a7ef452f") if s not in a] if a else ["addendum not found"]
k2 = [s for s in ("accepted", "limits", "F7", "claim_copies_check.py", "disposition", "§12", "before the fix commit", "Part 5", "F5", "F6",
                  "index L214", "map L373", "summary L429", "not adopted", "#8", "#18", "#27", "#32", "application", "Known gap", "§4 L167",
                  "X-7", "observation", "GE's reading, not the Principal's words") if s not in a]
k3 = [s for s in ("does not decide", "F1", "F4", "Part 4", "annotation", "L155", "deviations", "rule text") if s not in a]
R = [("K1", k1, "addendum, answers verbatim"), ("K2", k2, "what it decides"), ("K3", k3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
