#!/usr/bin/env python3
"""Checks that the S0651 coders' sheets are saved as handed back and that the initial agreement is reproducible.
A1 both sheets and reports match their recorded sha256 (SHA256-C1.txt, SHA256-C2.txt); A2 each sheet has 1,080 rows, 135
items x 8 fields, a reason in every row, items 1, 39, 95 absent; A3 ITEMS.tsv unchanged; A4 AGREEMENT-INITIAL.txt equals
what coding_agreement.py prints now on the two sheets (computed before reconciliation; the GE changed no code).
Usage: python3 -I 03-methodology/checks/check_s0651_initial_agreement.py"""
import csv, collections, hashlib, pathlib, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; CT = M / "coding-test-s0651"; L = M.parent
def sha(p): return hashlib.sha256(p.read_bytes()).hexdigest()
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ok = True
for c in ("C1", "C2"):
    for line in (CT / f"SHA256-{c}.txt").read_text(encoding="utf-8").strip().split("\n"):
        h, n = line.split()
        ok &= sha(CT / n) == h
ck("A1", ok, "sheets and reports match their recorded sha256")
ok = True
for c in ("C1", "C2"):
    r = list(csv.DictReader(open(CT / f"CODING-{c}.tsv", encoding="utf-8"), delimiter="\t"))
    per = collections.Counter(x["item"] for x in r)
    ok &= len(r) == 1080 and len(per) == 135 and set(per.values()) == {8} and all(x["reason"].strip() for x in r) and not ({"1", "39", "95"} & set(per))
ck("A2", ok, "1,080 rows each, 135 items x 8 fields, reasons, exclusions absent")
ck("A3", sha(CT / "ITEMS.tsv") == (CT / "SHA256-ITEMS.txt").read_text(encoding="utf-8").split()[0], "ITEMS.tsv unchanged")
now = subprocess.run([sys.executable, "-I", str(L / "tmp/tools/coding_agreement.py"), str(CT / "CODING-C1.tsv"), str(CT / "CODING-C2.tsv")],
                     capture_output=True, text=True).stdout
ck("A4", (CT / "AGREEMENT-INITIAL.txt").read_text(encoding="utf-8") == now, "initial agreement reproducible from the saved sheets")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
