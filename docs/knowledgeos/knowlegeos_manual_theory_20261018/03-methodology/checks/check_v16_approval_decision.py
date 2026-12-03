#!/usr/bin/env python3
"""Checks for the Principal's Rulebook v1.6 approval (issued 2026-12-03T11:33:15Z; activation answered, first GE clock reading after it 2026-12-03T11:33:37Z).
Written before the record.
V1 the decision recorded verbatim (points 1-5), under its own addendum
V2 the unfilled activation bracket stated as not deciding, and the Principal's answer recorded verbatim
V3 what it decides: approval; the rule-text changes and record corrections test-first; synchronisation; activation on the
   GE's record of passing checks; S0685 first under v1.6; the freeze
V4 what it does not decide: no reading before activation; P2-P6 and G1-G6 of the strategy proposal not decided
V5 the draft is not yet changed by this record (the rule-text changes are separate, checks first)
Usage: python3 -I 03-methodology/checks/check_v16_approval_decision.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T11:33:15Z.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
P = [
 "1. The S0651 coding test is complete and reported (6cb419b6d); my condition of 2026-12-02T22:19:11Z §2 is met. No further coding or correction round.",
 "aspects PI and EV provisional, the other aspects accepted, all with their figures reported. These judgements are not proof of correctness or completeness, and the limitations stay visible in later research reports.",
 "2. V5-2 B · V5-3 A · V5-4 A · V5-5 A, locus figures provisional until a later span · V5-6 A with C · Owner 1 B · Owner 2 B, a corrections-only record edit, checks first, without verification · MV-0 authorised with synchronisation · V5-7 B as decided 2026-12-03T11:03:49Z.",
 "3. I approve Rulebook v1.6 with these decisions. The GE applies the rule-text changes and the record corrections test-first: each check is committed before its change, fails first, and passes after it.",
 "4. Synchronisation of the 29 changes in RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv is authorised, tests first. Activation [takes effect when the GE records that the synchronisation target checks and the start gates pass / requires my recognition after the GE reports the passing checks].",
 "5. Rulebook v1.6 is frozen at activation. No v1.7 work is opened unless a defect blocks the research or threatens source fidelity or traceability; measurement refinements wait for evidence from at least two spans. After activation the priority is the theory research, not the rulebook.",
]
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("V1", a and all(p in a for p in P), "the decision verbatim, points 1-5")
ck("V2", "unfilled" in a and "decided nothing" in a and "2026-12-03T11:33:37Z" in a and '"On GE record (Recommended)"' in a,
   "the unfilled bracket decided nothing; the answer verbatim with its time")
w = re.search(r"\*\*What this decides:\*\*(.*?)(?=\*\*What this does not decide|\Z)", a, re.S); w = w.group(1) if w else ""
ck("V3", all(k in w for k in ("approved", "test-first", "29", "the GE records", "S0685", "frozen at activation")), "what it decides")
n = re.search(r"\*\*What this does not decide:\*\*(.*)", a, re.S); n = n.group(1) if n else ""
ck("V4", all(k in n for k in ("no reading", "P2", "P6", "G1", "G6")), "what it does not decide")
ck("V5", hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest().startswith("92d0c786"), "the draft unchanged by the record")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
