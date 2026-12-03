#!/usr/bin/env python3
"""Checks for the corrections-only edit of the record errors V5-1, V5-8, V5-9 and V5-10 (decision 2026-12-03T09:39:13Z,
item 1). Written before the edit. No rule text changes; no verification follows."""
import csv, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
DC = "2026-12-03T09:39:13Z"
rd = lambda n: (M / n).read_text(encoding="utf-8")
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
c5, c4, oi = rd("checks/check_rulebook_v16_correction5.py"), rd("checks/check_rulebook_v16_correction4.py"), rd("RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md")
ck("Z1", re.search(r'"\[consistent\] V4-1: a detector', c5) and not re.search(r'"\[exact\] V4-1: a detector', c5), "V5-1: R3 printed [consistent], as the matrix rates it")
# Z2 reads P10's label on its own line only (check defect: the first version's re.S matched later checks' labels).
ck("Z2", "kept as verified" not in c4 and "V5-8" in c4 and "every named owner is a defined role" not in c4
   and not re.search(r'ck\("P10".*"\[exact\]', c4) and re.search(r'f"\[consistent\] all \{len\(allmarks\)\}', c4),
   "V5-8: the round-4 docstring states verification 4's finding; P3 and P10 labelled for what they test")
h1 = next(l for l in oi.split("\n") if l.startswith("## 1."))
ck("Z3", "follow-up review" not in h1 and "fifth-round verification" in h1, f"V5-9: open-issues §1 heading current ({h1[:70]})")
rows = {r["id"]: r for r in csv.DictReader(open(M / "RULEBOOK-v1.6-TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t")}
ch = rows["v1.4 §10.1"]["change"]
ck("Z4", "R16, not V4-7" in ch and DC in rows["v1.4 §10.1"]["provenance"] and "correction report 5 §3" in oi and "is false" in oi,
   "V5-10: the row's change note states what the change answered; open issues record that correction report 5 §3's sentence is false")
d = subprocess.run(["git", "diff", "--quiet", "63d260581", "--", "RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md",
                    "RULEBOOK-v1.6-CORRECTION-REPORT-5.md", "RULEBOOK-v1.6-VERIFICATION-5.md"], cwd=M)
ck("Z5", d.returncode == 0, "no rule text changed: draft and amendments as verified; correction report 5 and verification 5 unchanged")
ck("Z6", "V5-7" in oi and "S0651 test only" in oi and "approval decision" in oi, "V5-7 carried to the approval decision with the Principal's answer")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
