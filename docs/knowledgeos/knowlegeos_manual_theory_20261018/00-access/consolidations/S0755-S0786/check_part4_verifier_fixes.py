#!/usr/bin/env python3
r"""GE string check of the stage-2 Part 4 verifier fixes (consolidation S0755-S0786), written before any fix is applied, from the
verifier's report VERIFIER-REPORT-PART-4.md (sha256 f14740fa..., c70ea8051; the old and new strings parsed from it, never retyped), its
supplement (5a60d8f4..., b3048d676; no new fix) and the Principal's decisions 2026-12-08T13:53:16Z and 14:14:11Z. Book base: cb8a42f5b
(Part 5's commit, the files' state when the fixes are applied); record base: c4e15b53a. A pass is evidence of strings only.
W1 F1 (required, #32, §8.203 L29), and F2 (§8.203 L34) and F3 (§8.204 L38), applied by default: in each file the new string occurs
   exactly once and the old string no longer stands outside it
W2 no other line changed: 08.203 and 08.204 keep their line counts, and every line differing from cb8a42f5b holds an applied new string
W3 08.99-change-log.md: its lines at cb8a42f5b unchanged; rows appended, each naming "S0755–S0786"; F1's new string among them
W4 STAGE2-PART-4.md: its lines at c4e15b53a unchanged outside §6.5; §6.5 no longer reads "Not committed"; an appended section names
   f14740fa, 5a60d8f4, 2026-12-08T13:53:16Z, 2026-12-08T14:14:11Z, c4e15b53a, and F1, F2 and F3 each with "applied"
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part4_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
def at(c, p): return git('show', f'{c}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
rep = now(R + 'VERIFIER-REPORT-PART-4.md').split('## Exact fixes', 1)[1].split('## Summary', 1)[0]
FX, last = {}, None
for m in re.finditer(r"^\*\*(F\d)[^*]*\*\*\s*(?:`([^`]+)`|Same file)[^\n]*\n- Old: `(.*)`\n- New: `(.*)`$", rep, re.M):
    p = m.group(2) or last; last = p
    FX[m.group(1)] = (str(pathlib.Path(p).resolve().relative_to(L.resolve())) if p.startswith('/') else p, m.group(3), m.group(4))
fails = [] if sorted(FX) == ['F1', 'F2', 'F3'] else [f'report parse: {sorted(FX)}']
def applied(f):
    p, o, n = FX[f]; t = now(p); return t.count(n) == 1 and t.count(o) == n.count(o)
w1 = [f for f in FX if not applied(f)]
w2 = []
news = {}
for f, (p, o, n) in FX.items(): news.setdefault(p, []).append(n)
for p in news:
    b, n = at('cb8a42f5b', p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w2.append(f'{p}: line count'); continue
    w2 += [f'{p.split("/")[-1][:6]} L{i}' for i, (x, y) in enumerate(zip(b, n), 1) if x != y and not any(s in y for s in news[p])]
CL = '06-theory/manuscript/chapter_08/08.99-change-log.md'
b, n = at('cb8a42f5b', CL).splitlines(), now(CL).splitlines(); app = '\n'.join(n[len(b):]).replace('\\|', '|')
w3 = [] if n[:len(b)] == b else ['change-log lines changed']
if not n[len(b):] or any('S0755–S0786' not in x for x in n[len(b):]): w3.append('rows')
if 'F1' in FX and FX['F1'][2] not in app: w3.append('F1 string')
REC = R + 'STAGE2-PART-4.md'
b, n = at('c4e15b53a', REC).splitlines(), now(REC).splitlines()
s = next((i for i, x in enumerate(b) if x.startswith('### 6.5')), None); e = next((i for i, x in enumerate(b) if s is not None and i > s and x.startswith('### ')), len(b))
w4 = [] if s is not None else ['§6.5 not found at base']
if s is not None:
    head_ok = n[:s + 1] == b[:s + 1]
    tail_b = b[e:]; idx = next((i for i in range(s + 1, len(n)) if n[i:i + len(tail_b)] == tail_b), None)
    if not head_ok or idx is None: w4.append('lines outside §6.5 changed')
    else:
        sec = '\n'.join(n[s:idx])
        if 'Not committed' in sec: w4.append('§6.5 still "Not committed"')
        tail = '\n'.join(n[idx + len(tail_b):])
        w4 += [x for x in ('f14740fa', '5a60d8f4', '2026-12-08T13:53:16Z', '2026-12-08T14:14:11Z', 'c4e15b53a') if x not in tail]
        w4 += [f for f in FX if not re.search(rf'\b{f}\b[^\n]*\bapplied\b', tail)]
RES = [('W1 F1-F3 applied', w1), ('W2 no other line changed', w2), ('W3 08.99 rows', w3), ('W4 the record', w4)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:6]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in RES) else 0)
