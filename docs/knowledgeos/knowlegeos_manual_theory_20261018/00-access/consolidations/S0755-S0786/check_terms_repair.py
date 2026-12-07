#!/usr/bin/env python3
"""GE check of the repair of C3-TERMS.tsv (decision 2026-12-07T16:29:53Z), written before the repair.
T1 rows T09, T16 and T17 have 4 tab-separated fields (case-insensitive match on the IDs; the GE's lesson from R3)
T2 in each, the forms field ends with the alternative that was joined to the definition, and the definition field is the text that
   followed it; together they equal the old joined field with one tab inserted (nothing else changed in those rows)
T3 every other line of the file is byte-identical to the file at ee01991cc
T4 the frozen copy still passes check_frozen_copy.py (the term list is not in the copy)
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_terms_repair.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
P = "06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/C3-TERMS.tsv"
pre = subprocess.run(["git", "rev-parse", "--show-prefix"], cwd=L, capture_output=True, text=True).stdout.strip()
old = subprocess.run(["git", "show", f"ee01991cc:{pre}{P}"], cwd=L, capture_output=True, text=True).stdout.split("\n")
new = (L / P).read_text(encoding="utf-8").split("\n")
T = {"T09": r"\bpreserved history\b", "T16": r"\ba projection of\b", "T17": r"\bnothing but an act confers\b"}
row = lambda ls, t: next((i for i, l in enumerate(ls) if re.match(rf"{t}\t", l, re.I)), None)
t1 = t2 = True; idx = set()
for t, alt in T.items():
    i, j = row(old, t), row(new, t)
    if i is None or j is None: t1 = t2 = False; continue
    idx.add(i); f = new[j].split("\t")
    t1 &= len(f) == 4
    t2 &= len(f) == 4 and f[2].endswith(alt) and new[j] == old[i].replace(alt, alt + "\t", 1) and old[i].count(alt) == 1
t3 = len(old) == len(new) and all(old[k] == new[k] for k in range(len(old)) if k not in idx)
t4 = subprocess.run(["python3", "-I", str(H / "check_frozen_copy.py")], capture_output=True).returncode == 0
R = [("T1 three rows have 4 fields", t1), ("T2 one tab inserted after the joined alternative, nothing else", t2),
     ("T3 every other line unchanged since ee01991cc", t3), ("T4 frozen copy still verified", t4)]
for lab, v in R: print(("PASS " if v else "FAIL ") + lab)
sys.exit(0 if all(v for _, v in R) else 1)
