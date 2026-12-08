#!/usr/bin/env python3
r"""GE string check of the fixes from the Part 6 fix-round verifier (consolidation S0755-S0786), written before any fix is applied, from
VERIFIER-REPORT-PART-6-FIXES.md (sha256 f2e59ccd..., 7e563cfbf; old and new strings parsed from it, never retyped; paths under
06-theory/manuscript/chapter_08/), its supplement (17c50cc2..., 920a7853d; no new fix) and the Principal's decisions 2026-12-08T18:23:12Z
(P6-61 takes F1) and 18:26:35Z (accepted with limits; F2-F11 by default). Book base: 4034ed62c (the book is unchanged since); record
base: 4034ed62c. A pass is evidence of strings only.
W1 F1-F11: in each file the new string occurs exactly once and the old string no longer occurs
W2 no other line changed: each touched file keeps its line count, and every line differing from 4034ed62c holds an applied new string
W3 change logs: any *.99-change-log.md changed keeps its lines at 4034ed62c; appended rows each name "S0755–S0786"; 08.99 has at least one
W4 STAGE2-PART-6.md: its 232 lines at 4034ed62c unchanged; an appended section names f2e59ccd, 17c50cc2, 2026-12-08T18:23:12Z,
   2026-12-08T18:26:35Z and the gate correction dbf11c926, and each of F1-F11 with "applied"
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part6_fixround_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'; B = '4034ed62c'; C8 = '06-theory/manuscript/chapter_08/'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
def at(c, p): return git('show', f'{c}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
rep = now(R + 'VERIFIER-REPORT-PART-6-FIXES.md').split('## Exact fixes', 1)[1].split('## The gate', 1)[0]
FX, last = {}, None
for m in re.finditer(r"^\*\*(F\d+)[^*]*\*\*\s*(?:`([^`]+)`|same file as F\d+)[^\n]*\n- Old: `(.*)`\n- New: `(.*)`$", rep, re.M):
    p = C8 + m.group(2) if m.group(2) else last; last = p
    FX[m.group(1)] = (p, m.group(3), m.group(4))
WANT = [f'F{i}' for i in range(1, 12)]
fails = [] if sorted(FX, key=lambda x: int(x[1:])) == WANT else [f'parse: {sorted(FX)}']
w1 = [f for f in WANT if f in FX and not (now(FX[f][0]).count(FX[f][2]) == 1 and FX[f][1] not in now(FX[f][0]))]
news = {}
for f, (p, o, n) in FX.items(): news.setdefault(p, []).append(n)
w2 = []
for p in news:
    b, n = at(B, p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w2.append(f'{p.split("/")[-1][:8]}: line count'); continue
    w2 += [f'{p.split("/")[-1][:8]} L{i}' for i, (x, y) in enumerate(zip(b, n), 1) if x != y and not any(s in y for s in news[p])]
pre = git('rev-parse', '--show-prefix').strip()
cls = sorted({p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/manuscript/').split() if p.endswith('.99-change-log.md')})
w3 = [] if C8 + '08.99-change-log.md' in cls else ['08.99 not appended']
for p in cls:
    b, n = at(B, p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b: w3.append(f'{p.split("/")[-1]} lines changed')
    if not n[len(b):] or any('S0755–S0786' not in x for x in n[len(b):]): w3.append(f'{p.split("/")[-1]} rows')
REC = R + 'STAGE2-PART-6.md'
b, n = at(B, REC).splitlines(), now(REC).splitlines(); tail = '\n'.join(n[len(b):])
w4 = [] if len(b) == 232 and n[:len(b)] == b and tail else ['record L1-L232 changed or not extended']
w4 += [x for x in ('f2e59ccd', '17c50cc2', '2026-12-08T18:23:12Z', '2026-12-08T18:26:35Z', 'dbf11c926') if x not in tail]
w4 += [f for f in WANT if not re.search(rf'\b{f}\b[^\n]*\bapplied\b', tail)]
RES = [('W1 F1-F11 applied', w1), ('W2 no other line changed', w2), ('W3 change logs', w3), ('W4 the record', w4)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:8]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in RES) else 0)
