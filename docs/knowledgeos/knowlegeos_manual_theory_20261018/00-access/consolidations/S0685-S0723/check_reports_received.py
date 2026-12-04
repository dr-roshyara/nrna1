#!/usr/bin/env python3
"""GE check of the eight reader reports of the consolidation S0685-S0723 (commit 1c2386280), and of the GE's own record of
Part A's coverage. Written before the record it tests (GE-CHECK-BRIEFS.md, section "Reports received").
R1 each REPORT-X.md matches its SHA256-REPORT-X.txt and opens with its marker line;
R2 the frozen copy is still verified (check_frozen_copy.py exits 0);
R3 GE-CHECK-BRIEFS.md has a "Reports received" section that names Part A's coverage limit: the sections that hold a qualified
   claim, as counted from QUALIFIER-PART-A.txt itself, and that Ch. 9's R-, B-, T- and Q-numbered results were not parsed;
R4 that section records the access deviations and that it decides no finding (findings go to the integration);
R5 (added after R1-R4 passed, before the correction it tests) a correction note, appended without rewriting R3's text: the tool
   parses only "**Cn." headers; in Ch. 9 that form holds §9.01-§9.05's claims (a qualified header only in §9.03); the other 18 of
   the 23 sections hold their results in other forms (M, O, Q, R, G, E, N, T prefixes, "Result B1", headings or tables)."""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723'
res = []
ok = True
for x in 'A B C D D2 E G H'.split():
    r = F / f'REPORT-{x}.md'; s = (F / f'SHA256-REPORT-{x}.txt').read_text().split()[0]
    ok &= hashlib.sha256(r.read_bytes()).hexdigest() == s and r.read_text(encoding='utf-8').startswith(f'CONSOLIDATION S0685–S0723: REPORT {x}\n')
res.append(('R1 eight reports match their sha256 and open with their marker', ok))
res.append(('R2 frozen copy still verified', subprocess.run(['python3', '-I', str(H / 'check_frozen_copy.py')], capture_output=True).returncode == 0))
pa = (F / 'QUALIFIER-PART-A.txt').read_text(encoding='utf-8')
secs = re.findall(r'^## (§\d+\.\d+)', pa, re.M); ch9 = [s for s in secs if s.startswith('§9.')]
g = (H / 'GE-CHECK-BRIEFS.md').read_text(encoding='utf-8')
sec = (re.search(r'^## Reports received.*', g, re.M | re.S) or [''])[0]
res.append(('R3 coverage limit named from Part A itself', bool(sec) and f'{len(secs)} of the 30' in sec and f'{len(ch9)} of the 23' in sec
            and all(k in sec for k in ('R-', 'B-', 'T-', 'Q-')) and 'C-numbered' in sec))
res.append(('R4 access deviations recorded; no finding decided', 'access deviation' in sec.lower() and 'integration' in sec and 'decides no finding' in sec))
cor = (re.search(r'^### Correction.*', sec, re.M | re.S) or [''])[0]
res.append(('R5 correction note on the claim forms of Ch. 9', bool(cor) and all(k in cor for k in ('**Cn.', '§9.01–§9.05', '§9.03', '18 of the 23', 'Result B1')) and 'not rewritten' in cor))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
