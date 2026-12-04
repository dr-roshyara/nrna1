#!/usr/bin/env python3
"""GE check of the merged stage-2 Part 2 verifier commission (consolidation S0685-S0723; Rulebook v1.6 §6.5 control 2 as amended by
the Principal's decision 2026-12-04T14:48:21Z: one verifier, on Sonnet), written before it.
V1 VERIFIER-COMMISSION-PART-2.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the marker
   "S0685–S0723 PART 2 VERIFIER REPORT"; it names Sonnet and states that items not accepted go to the Principal (no second verifier)
V2 the State table names every file the working tree shows changed under 06-theory/ (21: 20 book files and STAGE2-PART-2.md, whose
   sha256 begins 8cdb0a4bc691839b), each with the sha256 it has now
V3 the working tree under 06-theory/ holds exactly those 21 changes
V4 the Never list: 00-access/, git history, the reports of A, D, D2, G, H, EXCLUDED-CORPUS.tsv with the 12:26:51Z item 3 exception,
   the span's non-allowed sources, globs
V5 the Task names T39-T49, T50; VERIFY-FIRST; the R3 lines read or disposed by the verifier; §1.5 (the R3 sites, map L141 a committed
   Part 1 line); the three register rows outside §11 (CON-0189, CON-0193, CON-0264); the held items B-16 and C-10 and T13; C-15;
   the routing to Part 4 (E-12) and the carry list; 09.99 L149-L223 verbatim; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part2_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent
L = H.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723'
REPO = L.parents[2]
c = F / 'VERIFIER-COMMISSION-PART-2.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
out = subprocess.run(['git', 'status', '--porcelain', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = sorted({x[3:] for x in out if x.strip()} - {str(c.relative_to(REPO))})
files = [str((REPO / p).relative_to(L)) for p in changed]
rec = F / 'STAGE2-PART-2.md'
res = [('V1 sections, marker, Sonnet, to the Principal', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0685–S0723 PART 2 VERIFIER REPORT' in t and 'Sonnet' in t and 'no second verifier' in t and 'Principal' in sec('Task'))]
st = sec('State')
res.append(('V2 state: all changed files with current sha256', len(files) == 21 and all(f'`{f}`' in st and hashlib.sha256((L / f).read_bytes()).hexdigest() in st for f in files)
            and hashlib.sha256(rec.read_bytes()).hexdigest().startswith('8cdb0a4bc691839b')))
res.append(('V3 exactly 21 changes under 06-theory/', len(files) == 21))
nv = sec('Never')
res.append(('V4 never list', all(k in nv for k in ('00-access/', 'git history', 'REPORT-A', 'REPORT-D2', 'REPORT-H', 'EXCLUDED-CORPUS.tsv', '12:26:51Z', 'S0689', 'S0722', 'No globs'))))
tk = sec('Task')
res.append(('V5 task', all(k in tk for k in ('T39', 'T49', 'T50', 'VERIFY-FIRST', 'R3', '§1.5', 'L141', 'CON-0189', 'CON-0193', 'CON-0264', 'B-16', 'C-10', 'T13', 'C-15',
        'E-12', 'carry', 'L149', 'L223', 'fidelity, never the finding'))))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
