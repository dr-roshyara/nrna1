#!/usr/bin/env python3
"""The Governance Engineer's check of the stage-2 Part 3 verifier commission of consolidation S0755-S0786, written before the
commission, in the form of this consolidation's check_part1_verifier_commission.py. The Part was committed before its verifier (e493ed197),
at the GE's instruction, which differs from the approved proposal §11 item 6 (reported to the Principal, not ruled).
V1 the State table lists every file of the Part's commit (12), each with the sha256 it has at e493ed197 and in the working tree
V2 every lane path the commission names exists
V3 the never-list bars 00-access, git, the other readers' reports, the commissions and briefs, QUALIFIER-PART-A, HANDOVER files,
   globs/loops/shell variables, and every source of SCOPE.md §2.4's never-list
V4 the task names each row #1-#33 of the record §1/§6.1, D F1 (high) and its single verdict, D F7, VERIFY-FIRST (§6.2), the moved
   administration (§6.3, rows 6 and 25), each §6.4 disposition (D2-02, D2-06, block 17, L90), §8.204 L28/L30 to Part 4, R3 (§8),
   the window records (WINDOW-NOTES C205-C207), and the commit order
V5 the report form: the opening line, the tables, exact fixes as F1, F2, ... with old and new strings, the files and commands
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part3_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]; F = L / '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786'
C = F / 'VERIFIER-COMMISSION-PART-3.md'; c = C.read_text(encoding='utf-8') if C.exists() else ''
R = []
def ck(n, ok, lab): R.append((n, bool(ok), lab))
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()
files = [p[len(pre):] for p in git('show', '--name-only', '--format=', 'e493ed197').decode().split()]
tab = dict(re.findall(r'^\| `([^`]+)` \| `([0-9a-f]{64})` \|', c, re.M))
bad = [f for f in files if tab.get(f) != hashlib.sha256(git('show', f'e493ed197:./{f}')).hexdigest()
       or tab.get(f) != hashlib.sha256((L / f).read_bytes()).hexdigest()]
ck('V1', c and len(files) == 12 and not bad and len(tab) == 12, f'State table: {len(tab)} rows for {len(files)} files (bad {bad[:4]})')
paths = sorted({p for p in re.findall(r'`((?:03-methodology|06-theory|tmp/tools)/[^`\s]+)`', c)})
miss = [p for p in paths if not (L / p).exists()]
ck('V2', c and len(paths) > 30 and not miss, f'{len(paths)} lane paths named (missing {miss})')
nev = c.split('## Never', 1)[1].split('\n## ', 1)[0] if '## Never' in c else ''
need = ['00-access/', 'no `git`', 'REPORT-A.md', 'REPORT-B.md', 'REPORT-E.md', 'REPORT-E2.md', 'REPORT-G.md', 'REPORT-H.md',
        'REPORT-S.md', 'COMMISSION-', 'INTEGRATION-COMMISSION.md', 'SCOPE.md', 'REVIEWER-NOTE.md', 'C3-TERMS.tsv', 'QUALIFIER-PART-A.txt',
        'HANDOVER-', 'EXCLUDED-CORPUS.tsv', 'glob', 'loop', 'shell variable', 'grep -F', 'S0756', 'S0762', 'S0732', 'S0742', 'S2444']
scope = (F / 'SCOPE.md').read_text(encoding='utf-8').split('**Never:**', 1)[1].split('S2444', 1)[0]
srcs = set(re.findall(r'S\d{4}(?:–S\d{4})?', scope))
lack = [n for n in need if n not in nev] + sorted(s for s in srcs if s not in nev)
ck('V3', nev and not lack, f'never-list lacks {lack}')
task = c.split('## Task', 1)[1].split('\n## Report', 1)[0] if '## Task' in c else ''
t4 = [f'#{i}' for i in range(1, 34) if not re.search(rf'#{i}\b', task)]
t4 += [x for x in ('D F1', 'in direction', 'D F7', 'VERIFY-FIRST', '§6.3', '§6.4', 'D2-02', 'D2-06', 'block 17', 'L90', '§8.204 L28', 'Part 4',
                     'R3', '152', 'WINDOW-NOTES', 'commit', 'Part 5', '08.99', 'L154')
       if x not in task]
ck('V4', task and not t4, f'task lacks {t4}')
rep = c.split('## Report', 1)[1] if '## Report' in c else ''
t5 = [x for x in ('S0755–S0786 PART 3 VERIFIER REPORT', 'Edits table', 'VERIFY-FIRST table', 'Restatements', 'Dispositions table', 'R3',
                  'F1, F2', 'old string', 'new string', 'Summary', 'every file you opened') if x not in rep]
ck('V5', rep and not t5, f'report form lacks {t5}')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
