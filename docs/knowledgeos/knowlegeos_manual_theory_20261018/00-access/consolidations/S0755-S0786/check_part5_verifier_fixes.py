#!/usr/bin/env python3
r"""GE string check of the stage-2 Part 5 verifier fixes (consolidation S0755-S0786), written before any fix is applied, from the
verifier's report VERIFIER-REPORT-PART-5.md (sha256 812f225d..., c33295d8c), its supplements (6115411d..., 0757e11a0, no new fix;
9c67f5a8..., ec41f559f: F2 withdrawn, F8 replaced, F10 new; the old and new strings parsed from them, never retyped) and the Principal's
decisions 2026-12-08T13:53:16Z (Q2, the add-on), 14:46:21Z (the cite) and 15:04:53Z (acceptance; placement). Book base: e6c9253f1
(Part 6's commit; the book is unchanged since); record base: cb8a42f5b. Part 5's fix round is applied and committed BEFORE Part 6's,
since both edit 08.00-index.md. A pass is evidence of strings only. An in-place annotation "*(consolidation S0755–S0786 … was "…")*"
is ignored when the old string is counted.
W1 the fixes F1, F3, F4, F5a, F5b, F6, F7, F8 (as replaced) and F10: in each file the new string occurs exactly once and the old string
   no longer stands outside it (annotations ignored); F2 (withdrawn) untouched: its old string once, its new string absent
W2 the add-on and the same-shape copies, each with Part 4's intended wording (#1: "[Ded, from the file's own terms, with an Int step]";
   #57: "the contested class for conflicting evidence on one item (§9.18 L67)"):
   (a) the inclusion segment "not of items [Ded, from the file's own terms, with an Int step]" at index L217, map L376, summary L432;
   (b) "the contested class for conflicting evidence on one item (§9.18 L67)" at index L218, map L377 and the §8.204 title L1;
   each old segment no longer standing on its line outside an annotation. (The 13:53:16Z add-on also named "the summary" for (b);
   the summary carries no §8.203 contested-class copy, so no summary site is checked for (b): a GE finding, reported.)
W3 no other line changed: every book file the fixes touch keeps its line count, and every line differing from e6c9253f1 holds an
   applied new string or a W2 string
W4 change logs: 08.99-change-log.md and any other *.99-change-log.md changed keep their lines at e6c9253f1; appended rows each name
   "S0755–S0786"; 08.99 has at least one appended row
W5 STAGE2-PART-5.md: its lines at cb8a42f5b unchanged; an appended section names 812f225d, 6115411d, 9c67f5a8, 2026-12-08T13:53:16Z,
   2026-12-08T14:46:21Z and 2026-12-08T15:04:53Z; each of F1, F3-F8 and F10 with "applied", F2 with "withdrawn"; the cite
   correction names "entry 52a" and "§4 L159"
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part5_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'; B = 'e6c9253f1'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
def at(c, p): return git('show', f'{c}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
PAT = r"^\*\*(F\d+[ab]?)[^*]*\*\*\s*`([^`]+)`[^\n]*\n\s*- Old: `(.*)`\n\s*- New: `(.*)`$"
def parse(t): return {m.group(1): (m.group(2), m.group(3), m.group(4)) for m in re.finditer(PAT, t, re.M)}
FX = parse(now(R + 'VERIFIER-REPORT-PART-5.md').split('**Exact fixes**', 1)[1].split('**Summary**', 1)[0])
S2 = parse(now(R + 'VERIFIER-SUPPLEMENT-2-PART-5.md'))
fails = [] if sorted(FX) == ['F1', 'F2', 'F3', 'F4', 'F5a', 'F5b', 'F6', 'F7', 'F8'] and sorted(S2) == ['F10', 'F8'] else [f'parse: {sorted(FX)} {sorted(S2)}']
FX.update(S2)
WANT = ['F1', 'F3', 'F4', 'F5a', 'F5b', 'F6', 'F7', 'F8', 'F10']
ANN = re.compile(r'\*\(consolidation S0755–S0786.*?\)\*')
def strip(t): return ANN.sub('', t)
def applied(p, o, n):
    t = now(p); return t.count(n) == 1 and strip(t).replace(n, '').count(o) == 0
w1 = [f for f in WANT if f in FX and not applied(*FX[f])]
if 'F2' in FX:
    p, o, n = FX['F2']
    if not (now(p).count(o) == 1 and n not in now(p)): w1.append('F2 touched')
I = '06-theory/manuscript/chapter_08/08.00-index.md'; M = '06-theory/THEORY-MAP.md'; S = '06-theory/manuscript/SUMMARIES/08.SUMMARY.md'
T204 = str(next((L / '06-theory/manuscript/chapter_08').glob('08.204-*.md')).relative_to(L))
A1n, A1o = "not of items [Ded, from the file's own terms, with an Int step]", "not of items [Ded, from the file's own terms]"
B57n, B57o = 'the contested class for conflicting evidence on one item (§9.18 L67)', 'the contested class (§9.18 L67)'
SITES = [(I, 217, A1n, A1o), (M, 376, A1n, A1o), (S, 432, A1n, A1o), (I, 218, B57n, B57o), (M, 377, B57n, B57o), (T204, 1, B57n, B57o)]
w2 = []
for p, ln, n, o in SITES:
    x = now(p).splitlines()[ln - 1]; y = strip(x).replace(n, '')
    if n not in x or o in y: w2.append(f'{p.split("/")[-1][:12]} L{ln}')
news = {}
for f in WANT:
    if f in FX: news.setdefault(FX[f][0], []).append(FX[f][2])
for p, ln, n, o in SITES: news.setdefault(p, []).append(n)
w3 = []
for p in news:
    b, n = at(B, p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w3.append(f'{p.split("/")[-1][:12]}: line count'); continue
    w3 += [f'{p.split("/")[-1][:12]} L{i}' for i, (x, y) in enumerate(zip(b, n), 1) if x != y and not any(s in y for s in news[p])]
pre = git('rev-parse', '--show-prefix').strip()
cls = sorted({p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/manuscript/').split() if p.endswith('.99-change-log.md')})
w4 = [] if '06-theory/manuscript/chapter_08/08.99-change-log.md' in cls else ['08.99 not appended']
for p in cls:
    b, n = at(B, p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b: w4.append(f'{p.split("/")[-1]} lines changed')
    if not n[len(b):] or any('S0755–S0786' not in x for x in n[len(b):]): w4.append(f'{p.split("/")[-1]} rows')
REC = R + 'STAGE2-PART-5.md'
b, n = at('cb8a42f5b', REC).splitlines(), now(REC).splitlines(); tail = '\n'.join(n[len(b):])
w5 = [] if n[:len(b)] == b and tail else ['record lines changed or not extended']
w5 += [x for x in ('812f225d', '6115411d', '9c67f5a8', '2026-12-08T13:53:16Z', '2026-12-08T14:46:21Z', '2026-12-08T15:04:53Z', 'entry 52a', '§4 L159') if x not in tail]
w5 += [f for f in WANT if not re.search(rf'\b{f}\b[^\n]*\bapplied\b', tail)]
if not re.search(r'\bF2\b[^\n]*\bwithdrawn\b', tail): w5.append('F2 withdrawn')
RES = [('W1 the report\'s fixes applied, F2 untouched', w1), ('W2 the add-on and same-shape copies', w2), ('W3 no other line changed', w3),
       ('W4 change logs', w4), ('W5 the record', w5)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:8]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in RES) else 0)
