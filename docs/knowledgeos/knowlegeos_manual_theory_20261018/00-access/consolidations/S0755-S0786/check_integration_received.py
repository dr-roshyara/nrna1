#!/usr/bin/env python3
"""GE check of the integration report of the consolidation S0755-S0786, written before it arrives.
I1 INTEGRATION-REPORT.md exists, matches SHA256-INTEGRATION-REPORT.txt and begins "CONSOLIDATION S0755–S0786: INTEGRATION REPORT"
I2 the frozen copy is still verified (check_frozen_copy.py, exit 0); the nine reader reports still match their sha256
I3 the dispatch record names the integration reviewer with a requested model
I4 the report names every reader report it integrates (A, B, D, D2, E, E2, G, H, S) and refers to E's and E2's findings with
   the report named (e.g. "E2 E-01"), as its commission asks; it states coding (class codes) and the coverage dispositions
   (MISSING / DISTORTED)
I5 no report text is in 00-access/ and the reviewers' folder holds no key, manifest or plant file
A string check of form, not a judgement of the integration's content.
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_integration_received.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0755-S0786"
r, s = F / "INTEGRATION-REPORT.md", F / "SHA256-INTEGRATION-REPORT.txt"
t = r.read_text(encoding="utf-8") if r.exists() else ""
i1 = bool(t) and s.exists() and hashlib.sha256(r.read_bytes()).hexdigest() == s.read_text().split()[0] \
    and t.startswith("CONSOLIDATION S0755–S0786: INTEGRATION REPORT")
rep = lambda x: (F / f"REPORT-{x}.md", F / f"SHA256-REPORT-{x}.txt")
i2 = subprocess.run(["python3", "-I", str(H / "check_frozen_copy.py")], capture_output=True).returncode == 0 and all(
    a.exists() and b.exists() and hashlib.sha256(a.read_bytes()).hexdigest() == b.read_text().split()[0] for a, b in map(rep, "A B D D2 E E2 G H S".split()))
d = (H / "DISPATCH-RECORD-PROFESSOR.md").read_text(encoding="utf-8")
i3 = bool(re.search(r"integration[^\n]*(Opus|Sonnet|session default)", d, re.I))
i4 = bool(t) and all(re.search(rf"\b(REPORT-)?{x}\b", t) for x in "A B D D2 E E2 G H S".split()) \
    and bool(re.search(r"\bE2 E-\d", t)) and bool(re.search(r"\bE E-\d", t)) and "MISSING" in t and "DISTORTED" in t and re.search(r"class", t, re.I)
bad = [f.name for f in F.iterdir() if f.is_file() and re.search(r"KEY|MANIFEST|PLANT", f.name, re.I)] + [f.name for f in H.iterdir() if f.name.startswith(("REPORT-", "INTEGRATION-REPORT"))]
R = [("I1 report matches its sha256 and begins with its marker", i1), ("I2 copy and nine reader reports still verified", i2),
     ("I3 dispatch record names the integration with a model", i3), ("I4 every report named; E/E2 IDs named with their report; coding and coverage", i4),
     ("I5 no report in 00-access; no key, manifest or plant file in the folder", not bad)]
for lab, v in R: print(("PASS " if v else "FAIL ") + lab)
sys.exit(0 if all(v for _, v in R) else 1)
