#!/usr/bin/env python3
"""GE check of the v1.7 Operational Cost and Waiver Assessment (decision 2026-12-08T20:29:54Z), written before it. Form only; a pass says
nothing of whether a recommendation is right, which is the Principal's to decide.
A1 sections: sources of effort; necessary against avoidable; controls; recommendations; narrow review; limits
A2 the recommendations table: each row has Activity, Origin, Observed cost, Observed benefit, Recommendation, Risk, Replacement, Label;
   Origin one of "Rulebook v1.7 §n", "Principal decision <time>", "GE or Professor procedure", "redundant"; Recommendation one of retain,
   waive, automate, combine, delegate, redesign; Label one of [V], [I], [U]; a Principal-decision origin cites an addendum that exists
A3 every [V] figure quoted as `m7 ... = n` equals the sheet's
A4 the closing line says no waiver or amendment is made
Usage: python3 -I 03-methodology/checks/check_v17_waiver_assessment_s0755_s0786.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
F = M / 'V17-OPERATIONAL-COST-AND-WAIVER-ASSESSMENT-S0755-S0786.md'; t = F.read_text(encoding='utf-8') if F.exists() else ''
sheet = (M / 'MEASUREMENT-SHEET-X7-S0755-S0786-20261208.md').read_text(encoding='utf-8')
times = set(re.findall(r'^## Addendum (\S+Z)', (M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8'), re.M))
R = []
def ck(n, bad, lab): R.append((n, not bad, lab + ('' if not bad else f' ({str(bad)[:300]})')))
ck('A1', [s for s in ('## 1. Where the effort went', '## 2. Necessary work and avoidable overhead', '## 3. Which controls found research defects',
                      '## 4. Recommendations', '## 5. A narrow independent review', '## 6. Limits') if s not in t], 'sections')
rows = [[x.strip() for x in l.strip().strip('|').split('|')] for l in t.splitlines() if re.match(r'^\| W\d+ \|', l)]
b2 = [] if rows else ['no rows']
for r in rows:
    if len(r) != 9: b2.append(f'{r[0]}: columns'); continue
    o = r[2]
    if not (re.fullmatch(r'Rulebook v1\.7 §\d+[a-z]?(?:\.\d+)?', o) or o in ('GE or Professor procedure', 'redundant')
            or (o.startswith('Principal decision ') and o.split()[-1] in times)): b2.append(f'{r[0]}: origin {o}')
    if r[5] not in ('retain', 'waive', 'automate', 'combine', 'delegate', 'redesign'): b2.append(f'{r[0]}: recommendation')
    if r[8] not in ('[V]', '[I]', '[U]'): b2.append(f'{r[0]}: label')
ck('A2', b2, 'recommendations table')
sv = dict(re.findall(r'`(m7 [A-Za-z0-9 ]+?) = ([0-9.,]+)`', sheet))
ck('A3', [f'{k} = {v}' for k, v in re.findall(r'`(m7 [A-Za-z0-9 ]+?) = ([0-9.,]+)`', t) if sv.get(k) != v], 'figures equal the sheet')
ck('A4', [] if 'No waiver and no Rulebook amendment is made by this assessment.' in t else ['closing line'], 'no waiver made')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing'); sys.exit(1 if f else 0)
