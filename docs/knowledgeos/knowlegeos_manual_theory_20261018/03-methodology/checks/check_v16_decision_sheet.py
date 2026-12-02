#!/usr/bin/env python3
"""Check of the v1.6 requirement decision sheet (register §3 item 2; decision addendum 2026-12-02T20:27:58Z).
Written before the sheet (RED first). Tests structure and the evidence rule, not the recommendations' merit.
Exit 0 = all pass."""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parents[1]
F = M / 'RULEBOOK-v1.6-REQUIREMENT-DECISION-SHEET.md'
T = F.read_text(encoding='utf-8') if F.exists() else ''
REG = (M / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md').read_text(encoding='utf-8')
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
stand = {m.group(1): m.group(2).strip() for m in re.finditer(r'^\| (RQ-\d\d) \|.*\| ([^|]+) \|\s*$', REG, re.M)}
rows = {m.group(1): [c.strip() for c in m.group(0).strip('|').split('|')] for m in re.finditer(r'^\| (RQ-\d\d) \|[^\n]*', T, re.M)}
IDS = [f'RQ-{i:02d}' for i in range(1, 15)]
check('D1 status: decided by the Principal (addendum 2026-12-02T20:35:44Z); the sheet itself is not the decision',
      'Decided' in T.split('\n## 1.')[0] and '2026-12-02T20:35:44Z' in T.split('\n## 1.')[0])
check('D2 one row for each of RQ-01–RQ-14', sorted(rows) == IDS, sorted(set(IDS) - set(rows)))
REC = {'ACCEPT', 'ACCEPT (experiment)', 'DEFER', 'REJECT'}
check('D3 every row has a recommendation from the fixed set, and a reason',
      all(len(r) >= 6 and r[3] in REC and len(r[4]) > 20 for r in rows.values()),
      [k for k, r in rows.items() if not (len(r) >= 6 and r[3] in REC)])
bad = [k for k, r in rows.items() if r[3] == 'ACCEPT' and stand.get(k) not in ('confirmed problem', 'direction (Principal)')]
check('D4 a binding rule (ACCEPT) only for a confirmed problem or the Principal\'s direction; test-only and open '
      'questions at most as an experiment', not bad, bad)
check('D5 each row states the register standing as it is', all(r[2] == stand.get(k) for k, r in rows.items()),
      [k for k, r in rows.items() if r[2] != stand.get(k)])
check('D6 new evidence from consolidation S0622–S0647 cited with its record',
      'CONSOLIDATION-S0622-S0647/SETTLEMENT-PROPOSAL.md' in T)
check('D7 copy-ready decision text for the Principal', re.search(r'^> .*RQ-01', T, re.M) is not None)
check('D8 the results proceeded without are named', all(k in T for k in ['phase B', 'X-3', 'X-4', 'R-INT-01']))
check('D9 the L152 evidence does not call the 17 findings errors caused by X-2 edits; correction dated',
      'were found only at the consolidation' not in T.split('## 1.')[1].split('## 2.')[0] and 'cause is not classified' in T and 'Correction' in T)
print(f'\n{len(fails)} failing' if fails else '\nall passed'); sys.exit(1 if fails else 0)
