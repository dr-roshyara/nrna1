#!/usr/bin/env python3
"""The Governance Engineer's check of the stage-2 Part 6 verifier commission of consolidation S0755-S0786, written before the
commission, in the form of check_part5_verifier_commission.py, under the Principal's decisions 2026-12-08T12:44:47Z (Q3), 13:36:40Z
(P1-P3, K-C items only), 14:13:24Z ("Part 6, K-C") and 14:46:21Z (Q2: the cite "entry 52a" checked against Rulebook §4 L159 and by a
hand check of the "after" cells). The Part was committed at e6c9253f1 after the GE's gate (5e2c2709a) passed.
V1 the State table lists every file of the Part's commit e6c9253f1 (39), each with the sha256 it has at e6c9253f1 and in the working tree
V2 every lane path the commission names exists (more than 15)
V3 the never-list bars 00-access, git, the reports of readers B, D and D2, the commissions and briefs, QUALIFIER-PART-A, HANDOVER files,
   globs/loops/shell variables, Part 5's verifier report and supplement, and every source of SCOPE.md §2.4's never-list
V4 the task names each row P6-01-P6-50, the readings (A1-recognized, A1-as-form, A1-de-jure; §1.6, §9.12 L59), A-07, the non-edits, the
   two choices (the de jure verbs "ought to"; P6-03/P6-05 against P6-07), the record's §6.3 deviations (P6-47), the §6.5 flag
   dispositions with "entry 52a", Rulebook §4 L159 and the "after" cells, R3, the gate, and the "read everything listed" duty
V5 the report form: the opening line, the tables, exact fixes as F1, F2, ... with old and new strings, the reading statement, the files and commands
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part6_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]; F = L / '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786'
C = F / 'VERIFIER-COMMISSION-PART-6.md'; c = C.read_text(encoding='utf-8') if C.exists() else ''
R = []
def ck(n, ok, lab): R.append((n, bool(ok), lab))
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()
files = [p[len(pre):] for p in git('show', '--name-only', '--format=', 'e6c9253f1').decode().split()]
tab = dict(re.findall(r'^\| `([^`]+)` \| `([0-9a-f]{64})` \|', c, re.M))
bad = [f for f in files if tab.get(f) != hashlib.sha256(git('show', f'e6c9253f1:./{f}')).hexdigest()
       or tab.get(f) != hashlib.sha256((L / f).read_bytes()).hexdigest()]
ck('V1', c and len(files) == 39 and not bad and len(tab) == 39, f'State table: {len(tab)} rows for {len(files)} files (bad {bad[:4]})')
paths = sorted({p for p in re.findall(r'`((?:03-methodology|06-theory|tmp/tools)/[^`\s]+)`', c)})
miss = [p for p in paths if not (L / p).exists()]
ck('V2', c and len(paths) > 15 and not miss, f'{len(paths)} lane paths named (missing {miss})')
nev = c.split('## Never', 1)[1].split('\n## ', 1)[0] if '## Never' in c else ''
need = ['00-access/', 'no `git`', 'REPORT-B.md', 'REPORT-D.md', 'REPORT-D2.md', 'COMMISSION-', 'INTEGRATION-COMMISSION.md', 'SCOPE.md', 'REVIEWER-NOTE.md', 'C3-TERMS.tsv', 'QUALIFIER-PART-A.txt',
        'HANDOVER-', 'EXCLUDED-CORPUS.tsv', 'glob', 'loop', 'shell variable', 'grep -F', 'VERIFIER-REPORT-PART-5.md', 'VERIFIER-SUPPLEMENT-PART-5.md',
        'S0756', 'S0762', 'S0732', 'S0742', 'S2444']
scope = (F / 'SCOPE.md').read_text(encoding='utf-8').split('**Never:**', 1)[1].split('S2444', 1)[0]
srcs = set(re.findall(r'S\d{4}(?:–S\d{4})?', scope))
lack = [n for n in need if n not in nev] + sorted(s for s in srcs if s not in nev)
ck('V3', nev and not lack, f'never-list lacks {lack}')
task = c.split('## Task', 1)[1].split('\n## Report', 1)[0] if '## Task' in c else ''
t4 = [f'P6-{i:02d}' for i in range(1, 51) if f'P6-{i:02d}' not in task]
t4 += [x for x in ('A1-recognized', 'A1-as-form', 'A1-de-jure', '§1.6', '§9.12 L59', 'A-07', 'non-edit', 'ought to', 'P6-07', '§6.3',
                     'P6-47', '§6.5', 'entry 52a', '§4 L159', '"after"', 'R3', 'gate', 'read everything listed', 'commit')
       if x not in task]
ck('V4', task and not t4, f'task lacks {t4}')
rep = c.split('## Report', 1)[1] if '## Report' in c else ''
t5 = [x for x in ('S0755–S0786 PART 6 VERIFIER REPORT', 'Sites table', 'Dispositions table', 'R3', 'Reading statement',
                  'F1, F2', 'old string', 'new string', 'Summary', 'every file you opened') if x not in rep]
ck('V5', rep and not t5, f'report form lacks {t5}')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
