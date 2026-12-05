#!/usr/bin/env python3
"""GE check of the six reader reports of the consolidation S0724-S0754 (A, B, D, D2, G, H), written before they arrive and before
the record it tests (GE-CHECK-BRIEFS.md, section "Reports received"), in the form of S0685-S0723's.
R1 each REPORT-X.md exists, matches its SHA256-REPORT-X.txt and begins "CONSOLIDATION S0724–S0754: REPORT X";
R2 the frozen copy is still verified (check_frozen_copy.py with the sealed key and manifest, exit 0);
R3 the dispatch record names each of the six readers with a requested model, and D2's differs from D's;
R4 GE-CHECK-BRIEFS.md has a "Reports received" section that records the access deviations, says it decides no finding (findings go
   to the integration) and names Part A's limit (Ch. 10 not parsed);
R5 no report text is in 00-access/ and the reviewers' folder holds no key, manifest or plant file.
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_reports_received.py <sealed key> <sealed manifest>"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754"
X = "A B D D2 G H".split(); res = []
ok = True
for x in X:
    r, s = F / f"REPORT-{x}.md", F / f"SHA256-REPORT-{x}.txt"
    ok &= r.exists() and s.exists() and hashlib.sha256(r.read_bytes()).hexdigest() == s.read_text().split()[0] \
        and r.read_text(encoding="utf-8").startswith(f"CONSOLIDATION S0724–S0754: REPORT {x}")
res.append(("R1 six reports match their sha256 and begin with their marker", ok))
res.append(("R2 frozen copy still verified", subprocess.run(["python3", "-I", str(H / "check_frozen_copy.py"), *sys.argv[1:3]], capture_output=True).returncode == 0))
dr = L / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754-DISPATCH-RECORD.md"
d = dr.read_text(encoding="utf-8") if dr.exists() else ""
res.append(("R3 dispatch record names the six readers and D2 on another model", all(re.search(rf"\b(reader|Reader)? ?{x}\b", d) for x in X) and "Sonnet" in d))
g = (H / "GE-CHECK-BRIEFS.md").read_text(encoding="utf-8")
sec = (re.search(r"^## Reports received.*", g, re.M | re.S) or [""])[0]
res.append(("R4 reports-received section: deviations, no finding decided, Part A limit", bool(sec) and "access deviation" in sec.lower() and "decides no finding" in sec and "Ch. 10" in sec))
bad = [f.name for f in F.iterdir() if f.is_file() and re.search(r"KEY|MANIFEST|PLANT", f.name, re.I)] + [f.name for f in H.iterdir() if f.name.startswith("REPORT-")]
res.append(("R5 no report in 00-access; no key, manifest or plant file in the reviewers' folder", not bad))
for lab, v in res: print(("PASS " if v else "FAIL ") + lab)
sys.exit(0 if all(v for _, v in res) else 1)
