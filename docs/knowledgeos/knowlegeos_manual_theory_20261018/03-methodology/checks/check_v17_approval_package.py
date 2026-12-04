#!/usr/bin/env python3
"""Check for the GE's Rulebook v1.7 approval package, written before it (decisions 2026-12-04T11:43:59Z and 12:16:03Z).
P1 status: the GE's package, decides nothing; the candidate named by commit bef609a95 and its sha256; v1.6 in force
P2 the trail: reviews L and T and the three verification reports, each with its sha256; the six checks named
P3 departures for the Principal to confirm: C-05 block 1, the corrected blocks, L-14/T-18, L-23
P4 open items: O4 (proposed A7), verifier access to an excluded-list source (observation 3), the stop list, the approval record
P5 conditions after approval: synchronisation of shared documents only after the consolidation settles; tools test-first; the S0651 test
   before A6 is in force; activation at S0724; X-7 at S0724; X-6 by its own approval line
P6 limitations; copy-ready decision text that does not authorise synchronisation of shared documents during the consolidation, nor activate
Usage: python3 -I 03-methodology/checks/check_v17_approval_package.py"""
import hashlib, pathlib, sys
M = pathlib.Path(__file__).resolve().parent.parent; P = M / "RULEBOOK-v1.7-APPROVAL-PACKAGE.md"
if not P.exists():
    print("P1 FAIL: package not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
p1 = [s for s in ("decides nothing", "bef609a95", "02d1e2f2f62feb26fd65edd5fc6231dd397aee74616d53fe1ff919e8cd53c941", "`RULEBOOK-v1.6.md` stays in force") if s not in t]
p2 = [s for s in ("1f939d2bb7509996", "c5d20dee2de230d4", "6b3c39d105fd876c", "59a0231ba3069704", "e4f9c8e99706a153",
                  "check_rulebook_v17_correction1.py", "check_rulebook_v17_correction4.py", "check_rulebook_v17_text.py", "check_rulebook_v17_draft.py") if s not in t]
p3 = [s for s in ("C-05 block 1", "corrected blocks", "L-14/T-18", "L-23") if s not in t]
p4 = [s for s in ("O4", "proposed A7", "observation 3", "stop list", "approval record") if s not in t]
p5 = [s for s in ("after the consolidation settles", "test-first", "S0651", "S0724", "X-7", "X-6") if s not in t]
p6 = [s for s in ("## 6. Limitations", "## 7. Copy-ready decision text", "does not authorise", "activate") if s not in t]
R = [("P1", p1, "status"), ("P2", p2, "trail"), ("P3", p3, "departures"), ("P4", p4, "open items"), ("P5", p5, "conditions"), ("P6", p6, "limits and text")]
for c, d, l in R: print(("PASS " if not d else "FAIL ") + c + " " + l + ("" if not d else f" ({d})"))
f = [c for c, d, _ in R if d]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
