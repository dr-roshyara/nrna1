#!/usr/bin/env python3
"""The Governance Engineer's check of the stage-2 Part 4 verifier commission of consolidation S0755-S0786, written before the
commission, in the form of this consolidation's check_part3_verifier_commission.py, under the Principal's decisions 2026-12-08T12:44:47Z
(Q3, the list narrowed to each edit's source, home and finding) and 13:33:23Z / 13:36:40Z (concepts first; P3, the verifier judges K-C
rows only). The Part was committed before its verifier (c4e15b53a), after the GE's gate passed.
V1 the State table lists every file of the Part's commit (10), each with the sha256 it has at c4e15b53a and in the working tree
V2 every lane path the commission names exists
V3 the never-list bars 00-access, git, the reports of readers A, B and D2, the commissions and briefs, QUALIFIER-PART-A, HANDOVER
   files, globs/loops/shell variables, and every source of SCOPE.md §2.4's never-list
V4 the task names each K-C row judged (#1-#9, #12, #13, #18, #19, #30-#34, #38, #39, #41-#43, #45, #46, #48, #50, #54, #56,
   #59-#61), the two highs (E2-01, E-01), VERIFY-FIRST, the record's §6.3 deviations, the §6.6 flag dispositions, the claim-site
   rule for #32 and #41-#43, the batch rows as not judged, the window records, R3, the gate, and the "read everything listed" duty
V5 the report form: the opening line, the tables, exact fixes as F1, F2, ... with old and new strings, the reading statement, the files and commands
Correction (GE, after the first run on the draft commission): V2 inherited Part 3's "more than 30 lane paths"; the list is narrowed by
   the decision 12:44:47Z Q3, so V2 requires more than 20. No other test changed.
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part4_verifier_commission.py"""
import hashlib, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]; F = L / '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786'
C = F / 'VERIFIER-COMMISSION-PART-4.md'; c = C.read_text(encoding='utf-8') if C.exists() else ''
R = []
def ck(n, ok, lab): R.append((n, bool(ok), lab))
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').decode().strip()
files = [p[len(pre):] for p in git('show', '--name-only', '--format=', 'c4e15b53a').decode().split()]
tab = dict(re.findall(r'^\| `([^`]+)` \| `([0-9a-f]{64})` \|', c, re.M))
bad = [f for f in files if tab.get(f) != hashlib.sha256(git('show', f'c4e15b53a:./{f}')).hexdigest()
       or tab.get(f) != hashlib.sha256((L / f).read_bytes()).hexdigest()]
ck('V1', c and len(files) == 10 and not bad and len(tab) == 10, f'State table: {len(tab)} rows for {len(files)} files (bad {bad[:4]})')
paths = sorted({p for p in re.findall(r'`((?:03-methodology|06-theory|tmp/tools)/[^`\s]+)`', c)})
miss = [p for p in paths if not (L / p).exists()]
ck('V2', c and len(paths) > 20 and not miss, f'{len(paths)} lane paths named (missing {miss})')
nev = c.split('## Never', 1)[1].split('\n## ', 1)[0] if '## Never' in c else ''
need = ['00-access/', 'no `git`', 'REPORT-A.md', 'REPORT-B.md', 'REPORT-D2.md', 'COMMISSION-', 'INTEGRATION-COMMISSION.md', 'SCOPE.md', 'REVIEWER-NOTE.md', 'C3-TERMS.tsv', 'QUALIFIER-PART-A.txt',
        'HANDOVER-', 'EXCLUDED-CORPUS.tsv', 'glob', 'loop', 'shell variable', 'grep -F', 'S0756', 'S0762', 'S0732', 'S0742', 'S2444']
scope = (F / 'SCOPE.md').read_text(encoding='utf-8').split('**Never:**', 1)[1].split('S2444', 1)[0]
srcs = set(re.findall(r'S\d{4}(?:–S\d{4})?', scope))
lack = [n for n in need if n not in nev] + sorted(s for s in srcs if s not in nev)
ck('V3', nev and not lack, f'never-list lacks {lack}')
task = c.split('## Task', 1)[1].split('\n## Report', 1)[0] if '## Task' in c else ''
KC = [1, 2, 3, 4, 5, 6, 7, 8, 9, 12, 13, 18, 19, 30, 31, 32, 33, 34, 38, 39, 41, 42, 43, 45, 46, 48, 50, 54, 56, 59, 60, 61]
t4 = [f'#{i}' for i in KC if not re.search(rf'#{i}\b', task)]
t4 += [x for x in ('E2-01', 'E-01', 'VERIFY-FIRST', '§6.3', '§6.6', 'false alarm', 'claim sites', 'batch', 'not judged', 'WINDOW-NOTES',
                     'T8-17', 'T8-18', 'R3', 'gate', 'read everything listed', '08.99', 'commit')
       if x not in task]
ck('V4', task and not t4, f'task lacks {t4}')
rep = c.split('## Report', 1)[1] if '## Report' in c else ''
t5 = [x for x in ('S0755–S0786 PART 4 VERIFIER REPORT', 'Edits table', 'VERIFY-FIRST table', 'Restatements', 'Dispositions table', 'R3', 'Reading statement',
                  'F1, F2', 'old string', 'new string', 'Summary', 'every file you opened') if x not in rep]
ck('V5', rep and not t5, f'report form lacks {t5}')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
