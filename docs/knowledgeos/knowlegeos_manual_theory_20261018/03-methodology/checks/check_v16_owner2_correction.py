#!/usr/bin/env python3
"""Checks for the Owner 2 record correction (decision 2026-12-03T11:33:15Z point 2: "Owner 2 B, a corrections-only record
edit, checks first, without verification"). Written before the edit. No rule text changes.
O1 N6-02's overlaps entry for §12 reads option B
O2 the unverified owner claim "§12 integration, stage 2 (owner: the integration review)" is gone from the TSV
O3 N6-02's provenance cites the decision and Owner 2 B
O4 nothing else changed: every other row, and N6-02's other columns, as at 4a7dc6e0b
Usage: python3 -I 03-methodology/checks/check_v16_owner2_correction.py"""
import csv, io, pathlib, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
T = "RULEBOOK-v1.6-TRACEABILITY.tsv"
rows = lambda t: {r["id"]: r for r in csv.DictReader(io.StringIO(t), delimiter="\t")}
now = rows((M / T).read_text(encoding="utf-8"))
old = rows(subprocess.run(["git", "show", f"4a7dc6e0b:./{T}"], cwd=M, capture_output=True, text=True).stdout)
n = now.get("N6-02", {})
B = ("§12 integration review, report verification and R3 dispositions (owner: the integration review); §12 stage 2 "
     "(owner: the Professor; verification: the stage-2 settlement verifiers, §6.5)")
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("O1", B in n.get("overlaps", ""), "N6-02 overlaps: option B")
ck("O2", "§12 integration, stage 2 (owner: the integration review)" not in (M / T).read_text(encoding="utf-8"), "the unverified claim gone")
ck("O3", "2026-12-03T11:33:15Z" in n.get("provenance", "") and "Owner 2 B" in n.get("provenance", ""), "provenance cites the decision")
ck("O4", old and set(old) == set(now) and all(old[k] == now[k] for k in old if k != "N6-02")
   and all(old["N6-02"][c] == n[c] for c in old["N6-02"] if c not in ("overlaps", "provenance")), "nothing else changed")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
