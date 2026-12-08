#!/usr/bin/env python3
r"""GE string check of the stage-2 Part 3 verifier fixes (consolidation S0755-S0786; Rulebook v1.7 §6.5 item 1 (c)), written before any
fix is applied, from the verifier's report VERIFIER-REPORT-PART-3.md (sha256 7817a94b...8013, 374c94a52) and its supplement
VERIFIER-SUPPLEMENT-PART-3.md (sha256 af8617e7...ff6d, 1a7ef452f; the old and new strings are parsed from them, never retyped), and the
Principal's decisions 2026-12-08T12:07:09Z and 12:27:49Z. Base: the Part's commit e493ed197. A pass is evidence of strings only, never
of fidelity, and is a precondition of the fix commit, never its acceptance.
W1 the required fixes F1 (§8.200 L24, answering #21) and F7 (the record's §10, L247; the supplement says L246): in each file the new
   string occurs exactly once and the old string no longer stands outside it
W2 F2, F3 (12:07:09Z Q2) and F5, F6 (12:27:49Z Q3, to Part 5) not applied: each old string once, its new string absent
W3 F4 (§8.204 L30) is Part 4's: its file equals e493ed197
W4 no other line changed: every book, index, map, summary and window-notes file of Part 3 keeps its line count, and every line that
   differs from e493ed197 holds an applied new string; SETTLEMENT-DIFF-PART-3.txt equals e493ed197
W5 08.99-change-log.md: its lines at e493ed197 unchanged; rows appended, each naming "S0755–S0786"; the appended rows carry F1's new
   string (table pipes read as "\|" or "|")
W6 STAGE2-PART-3.md: its lines at e493ed197 unchanged except the line that holds F7's new string; an appended section names the
   report's and the supplement's sha256 prefixes 7817a94b and af8617e7, the decisions 2026-12-08T12:07:09Z and 2026-12-08T12:27:49Z,
   each fix F1-F7 with "applied" or "not applied", and claim_copies_check.py with the dispositions of its flags ("disposition")
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part3_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'
B = 'e493ed197'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
def base(p): return git('show', f'{B}:./{p}').decode('utf-8')
def now(p): return (L / p).read_text(encoding='utf-8')
src = now(F + 'VERIFIER-REPORT-PART-3.md').split('## 7. Exact fixes', 1)[1].split('## 8.', 1)[0] + '\n' + \
      now(F + 'VERIFIER-SUPPLEMENT-PART-3.md').split('## 3. New fixes', 1)[1].split('## 4.', 1)[0]
FX = {m.group(1): (m.group(2), m.group(3), m.group(4)) for m in
      re.finditer(r"^\*\*(F\d+)(?: \([^)]*\))?\.\*\* `([^`]+)`[^\n]*\n- Old: `(.*)`\n- New: `(.*)`$", src, re.M)}
fails = [] if sorted(FX) == [f'F{i}' for i in range(1, 8)] else [f'report parse: {sorted(FX)}']
def applied(f):
    p, o, n = FX[f]; t = now(p); return t.count(n) == 1 and t.count(o) == n.count(o)
def untouched(f):
    p, o, n = FX[f]; t = now(p); return t.count(o) == 1 and t.count(n) == 0
w1 = [f for f in ('F1', 'F7') if f in FX and not applied(f)]
w2 = [f for f in ('F2', 'F3', 'F5', 'F6') if f in FX and not untouched(f)]
w3 = [] if 'F4' not in FX or now(FX['F4'][0]) == base(FX['F4'][0]) else ['F4 file changed']
news = {}
for f in ('F1', 'F7'):
    if f in FX: news.setdefault(FX[f][0], []).append(FX[f][2])
CL = '06-theory/manuscript/chapter_08/08.99-change-log.md'; REC = F + 'STAGE2-PART-3.md'
pre = git('rev-parse', '--show-prefix').decode().strip()
PART = [p[len(pre):] for p in git('show', '--name-only', '--format=', B).decode().split()]
w4 = [] if len(PART) == 12 else [f'Part files: {len(PART)}']
for p in PART:
    if p in (CL, REC): continue
    if p.endswith('SETTLEMENT-DIFF-PART-3.txt'):
        if now(p) != base(p): w4.append(p)
        continue
    b, n = base(p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w4.append(f'{p}: line count'); continue
    for i, (x, y) in enumerate(zip(b, n), 1):
        if x != y and not any(s in y for s in news.get(p, [])): w4.append(f'{p} L{i}')
b, n = base(CL).splitlines(), now(CL).splitlines()
w5 = [] if n[:len(b)] == b else ['change-log lines at the base changed']
app = n[len(b):]; apptxt = '\n'.join(app).replace('\\|', '|')
if not app: w5.append('no row appended')
if any('S0755–S0786' not in a for a in app): w5.append('a row without S0755–S0786')
if 'F1' in FX and FX['F1'][2] not in apptxt: w5.append('F1')
b, n = base(REC).splitlines(), now(REC).splitlines()
w6 = [] if len(n) > len(b) else ['record not extended']
f7 = FX.get('F7', ('', '', '\0'))[2]
w6 += [f'L{i}' for i, (x, y) in enumerate(zip(b, n), 1) if x != y and f7 not in y]
tail = '\n'.join(n[len(b):])
w6 += [x for x in ('7817a94b', 'af8617e7', '2026-12-08T12:07:09Z', '2026-12-08T12:27:49Z', 'claim_copies_check.py', 'disposition')
       if x not in tail]
w6 += [f for f in FX if not re.search(rf'\b{f}\b[^\n]*\b(not applied|applied)\b', tail)]
R = [('W1 required F1, F7 applied', w1), ('W2 F2, F3, F5, F6 not applied', w2), ('W3 F4 not applied (Part 4)', w3),
     ('W4 no other line changed', w4), ('W5 08.99 rows', w5), ('W6 the record', w6)]
for lab, x in R: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:8]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in R) else 0)
