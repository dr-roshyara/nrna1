#!/usr/bin/env python3
"""Checks for the S0651 coding-test results report. Written before it.
R1 the eight parts of readiness §5 in order; R2 every one-code field's initial raw agreement and kappa (or note) as the saved
AGREEMENT-INITIAL.txt gives it; R3 every one-code field's reconciled and unresolved counts as AGREEMENT-RECONCILED.txt gives
them; R4 no verdict word (acceptable, adequate, good agreement, poor agreement, passes, fails) and no threshold; R5 the
disclosures: the permission refusal for C2, the locus codes taken from the draft, the §4 qualifier set not granted,
template reasons, C1's deviations, responsibility outside the round, aspects initial only; R6 the change files' hashes and the
sheets' hashes; R7 the agreement files reproducible from the saved files; R8 says that the Principal judges sufficiency.
Usage: python3 -I 03-methodology/checks/check_s0651_results_report.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; CT = M / "coding-test-s0651"; L = M.parent
T = (CT / "RESULTS-REPORT.md").read_text(encoding="utf-8") if (CT / "RESULTS-REPORT.md").exists() else ""
I = (CT / "AGREEMENT-INITIAL.txt").read_text(encoding="utf-8"); RC = (CT / "AGREEMENT-RECONCILED.txt").read_text(encoding="utf-8")
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
heads = re.findall(r"^## (\d)\. ", T, re.M)
ck("R1", heads == [str(i) for i in range(1, 9)], "eight parts in order")
bad = []
for m in re.finditer(r"^\| ([^|]+) \| \d+ \| \d+ \| (\d+/\d+) \| ([^|]+) \|", I, re.M):
    f, raw, k = m.group(1).strip(), m.group(2), m.group(3).strip()
    if f == "Field": continue
    if not re.search(rf"\| {re.escape(f)} \|[^\n]*{re.escape(raw)}[^\n]*{re.escape(k)}", T): bad.append(f)
ck("R2", T and not bad, "initial figures as saved", f"{bad}")
bad = [m.group(1) for m in re.finditer(r"^(.+?): reconciled (\d+), unresolved (\d+)", RC, re.M)
       if not re.search(rf"\| {re.escape(m.group(1))} \|[^\n]*\| {m.group(2)} \|[^\n]*\| {m.group(3)} \|", T)]
ck("R3", T and not bad, "reconciled and unresolved counts as saved", f"{bad}")
ck("R4", T and not re.search(r"\b(acceptable|adequate|good agreement|poor agreement|passes|fails|threshold of)\b", T, re.I), "no verdict words, no threshold")
ck("R5", all(k in T for k in ("permission", "fifth-round draft", "§4", "templates", "C1's deviations", "responsibility", "aspects")), "the disclosures")
hs = [l.split()[0] for f in ("SHA256-C1.txt", "SHA256-C2.txt", "SHA256-RECON-C1.txt", "SHA256-RECON-C2.txt") for l in (CT / f).read_text().strip().split("\n")]
ck("R6", all(h[:12] in T for h in hs), "hashes of sheets, reports and change files")
a = subprocess.run([sys.executable, "-I", str(L / "tmp/tools/coding_agreement.py")] + [str(CT / f) for f in ("CODING-C1.tsv", "CODING-C2.tsv")], capture_output=True, text=True).stdout
b = subprocess.run([sys.executable, "-I", str(L / "tmp/tools/coding_agreement.py")] + [str(CT / f) for f in ("CODING-C1.tsv", "CODING-C2.tsv", "RECON-C1.tsv", "RECON-C2.tsv")], capture_output=True, text=True).stdout
ck("R7", a == I and b == RC, "agreement files reproducible")
ck("R8", "Principal judges" in T, "the Principal judges sufficiency")
for c, ok, l, d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
