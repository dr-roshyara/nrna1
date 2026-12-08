#!/usr/bin/env python3
"""The Governance Engineer's check of the stage-2 Part 5 verifier commission of consolidation S0755-S0786, written before the
commission, in the form of check_part4_verifier_commission.py, under the Principal's decisions 2026-12-08T12:44:47Z (Q3), 13:36:40Z (P1-P3,
K-C items only) and 13:53:16Z (Q2, the add-on to Part 5's fix round). The Part was committed (cb8a42f5b) after the GE's gate passed;
Part 4's fixes (8f9ba5d0f) then changed 08.203, 08.204 and 08.99, so the State is taken at 8f9ba5d0f.
V1 the State table lists every file of the Part's commit cb8a42f5b (44), each with the sha256 it has at 8f9ba5d0f and in the working tree
V2 every lane path the commission names exists (more than 20)
V3 the never-list bars 00-access, git, the reports of readers B, D and D2, the commissions and briefs, QUALIFIER-PART-A, HANDOVER files,
   globs/loops/shell variables, and every source of SCOPE.md §2.4's never-list
V4 the task names each item P5-01-P5-44, P5-01's change of verdict, the readings (A1-recognized, A1-as-form, A1-de-jure; §1.6, §9.12
   L59), the items applied by default, the record's §6.3 deviations, the §6.5 found sites (not judged; Part 6), the §6.6 flag
   dispositions, the batch rows as not judged, Part 4's later fixes, R3, the gate, and the "read everything listed" duty
V5 the report form: the opening line, the tables, exact fixes as F1, F2, ... with old and new strings, the reading statement, the files and commands
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part5_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]; F = L / '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786'
C = F / 'VERIFIER-COMMISSION-PART-5.md'; c = C.read_text(encoding='utf-8') if C.exists() else ''
R = []
def ck(n, ok, lab): R.append((n, bool(ok), lab))
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()
files = [p[len(pre):] for p in git('show', '--name-only', '--format=', 'cb8a42f5b').decode().split()]
tab = dict(re.findall(r'^\| `([^`]+)` \| `([0-9a-f]{64})` \|', c, re.M))
bad = [f for f in files if tab.get(f) != hashlib.sha256(git('show', f'8f9ba5d0f:./{f}')).hexdigest()
       or tab.get(f) != hashlib.sha256((L / f).read_bytes()).hexdigest()]
ck('V1', c and len(files) == 44 and not bad and len(tab) == 44, f'State table: {len(tab)} rows for {len(files)} files (bad {bad[:4]})')
paths = sorted({p for p in re.findall(r'`((?:03-methodology|06-theory|tmp/tools)/[^`\s]+)`', c)})
miss = [p for p in paths if not (L / p).exists()]
ck('V2', c and len(paths) > 20 and not miss, f'{len(paths)} lane paths named (missing {miss})')
nev = c.split('## Never', 1)[1].split('\n## ', 1)[0] if '## Never' in c else ''
need = ['00-access/', 'no `git`', 'REPORT-B.md', 'REPORT-D.md', 'REPORT-D2.md', 'COMMISSION-', 'INTEGRATION-COMMISSION.md', 'SCOPE.md', 'REVIEWER-NOTE.md', 'C3-TERMS.tsv', 'QUALIFIER-PART-A.txt',
        'HANDOVER-', 'EXCLUDED-CORPUS.tsv', 'glob', 'loop', 'shell variable', 'grep -F', 'S0756', 'S0762', 'S0732', 'S0742', 'S2444']
scope = (F / 'SCOPE.md').read_text(encoding='utf-8').split('**Never:**', 1)[1].split('S2444', 1)[0]
srcs = set(re.findall(r'S\d{4}(?:–S\d{4})?', scope))
lack = [n for n in need if n not in nev] + sorted(s for s in srcs if s not in nev)
ck('V3', nev and not lack, f'never-list lacks {lack}')
task = c.split('## Task', 1)[1].split('\n## Report', 1)[0] if '## Task' in c else ''
t4 = [f'P5-{i:02d}' for i in range(1, 45) if f'P5-{i:02d}' not in task]
t4 += [x for x in ('verdict', 'A1-recognized', 'A1-as-form', 'A1-de-jure', '§1.6', '§9.12 L59', 'applied by default', '§6.3', '§6.5',
                     'Part 6', '§6.6', 'batch', 'not judged', '8f9ba5d0f', 'R3', 'gate', 'read everything listed', 'commit')
       if x not in task]
ck('V4', task and not t4, f'task lacks {t4}')
rep = c.split('## Report', 1)[1] if '## Report' in c else ''
t5 = [x for x in ('S0755–S0786 PART 5 VERIFIER REPORT', 'Edits table', 'VERIFY-FIRST table', 'Restatements', 'Dispositions table', 'R3', 'Reading statement',
                  'F1, F2', 'old string', 'new string', 'Summary', 'every file you opened') if x not in rep]
ck('V5', rep and not t5, f'report form lacks {t5}')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
