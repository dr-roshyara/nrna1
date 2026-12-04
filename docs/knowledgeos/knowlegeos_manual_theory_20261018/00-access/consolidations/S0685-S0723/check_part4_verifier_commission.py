#!/usr/bin/env python3
"""GE check of the stage-2 Part 4 verifier commission (consolidation S0685-S0723; Rulebook v1.6 §6.5 control 2 as amended by the
Principal's decision 2026-12-04T14:48:21Z: one verifier, on Sonnet), written before it.
V1 VERIFIER-COMMISSION-PART-4.md exists with its sections: Independence, State, Files you may open, Never, Task, Report; the marker
   "S0685–S0723 PART 4 VERIFIER REPORT"; it names Sonnet and "no second verifier", and items not accepted go to the Principal
V2 the State table names every file the working tree shows changed under 06-theory/ (26: 25 book and record files and
   STAGE2-PART-4.md, whose sha256 begins 19ac02560681bd71), each with the sha256 it has now; Part 2 committed as 4f1223e6b
V3 the working tree under 06-theory/ holds exactly those 26 changes
V4 the Never list: 00-access/, git history, the reports of A, B, C, E, the verifier reports of Parts 1 and 2, EXCLUDED-CORPUS.tsv
   with the 12:26:51Z item 3 exception, the span's non-allowed sources, globs
V5 the Task names T01-T33; VERIFY-FIRST with I-17; E-12; the R3 lines (1,560) read or disposed by the verifier; §4b; the sites no
   reader named (§8.189 L23, §8.193 L56, §8.194 L63, index L206); CON-0082, CON-0083 and Q4; the WINDOW-NOTES annotations; 08.99
   L324-L390 and 05.99 L35-L41 verbatim; 08.99 L318; T13 option (c); the carry candidates (C43, 05.04 L199); the hand check of
   quotations (D F16); line counts; fidelity, never the finding
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part4_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent
L = H.parents[2]
F = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723'
REPO = L.parents[2]
c = F / 'VERIFIER-COMMISSION-PART-4.md'; t = c.read_text(encoding='utf-8') if c.exists() else ''
def sec(name): return (re.search(rf'^## {name}.*?(?=^## |\Z)', t, re.M | re.S) or [''])[0]
out = subprocess.run(['git', 'status', '--porcelain', '--', '06-theory'], cwd=L, capture_output=True, text=True).stdout.split('\n')
changed = sorted({x[3:] for x in out if x.strip()} - {str(c.relative_to(REPO))})
files = [str((REPO / p).relative_to(L)) for p in changed]
rec = F / 'STAGE2-PART-4.md'
res = [('V1 sections, marker, Sonnet, to the Principal', bool(t) and all(sec(s) for s in ('Independence', 'State', 'Files you may open', 'Never', 'Task', 'Report'))
        and 'S0685–S0723 PART 4 VERIFIER REPORT' in t and 'Sonnet' in t and 'no second verifier' in t and 'Principal' in sec('Task'))]
st = sec('State')
res.append(('V2 state: all changed files with current sha256', len(files) == 26 and all(f'`{f}`' in st and hashlib.sha256((L / f).read_bytes()).hexdigest() in st for f in files)
            and hashlib.sha256(rec.read_bytes()).hexdigest().startswith('19ac02560681bd71') and '4f1223e6b' in st))
res.append(('V3 exactly 26 changes under 06-theory/', len(files) == 26))
nv = sec('Never')
res.append(('V4 never list', all(k in nv for k in ('00-access/', 'git history', 'REPORT-A', 'REPORT-B', 'REPORT-C', 'REPORT-E', 'VERIFIER-REPORT',
        'EXCLUDED-CORPUS.tsv', '12:26:51Z', 'S0689', 'S0722', 'No globs'))))
tk = sec('Task')
res.append(('V5 task', all(k in tk for k in ('T01', 'T33', 'VERIFY-FIRST', 'I-17', 'E-12', '1,560', '§4b', '§8.189 L23', '§8.193 L56', '§8.194 L63',
        'index L206', 'CON-0082', 'CON-0083', 'Q4', 'WINDOW-NOTES', 'L324', 'L390', '05.99 L35', 'L318', 'T13', 'C43', '05.04 L199', 'D F16',
        'line', 'fidelity, never the finding'))))
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
