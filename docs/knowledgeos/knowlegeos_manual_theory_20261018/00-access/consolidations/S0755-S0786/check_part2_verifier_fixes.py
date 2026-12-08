#!/usr/bin/env python3
r"""GE string check of the stage-2 Part 2 verifier fixes (consolidation S0755-S0786; Rulebook v1.7 §6.5 item 1 (c)), written before any
fix is applied, from the verifier's report VERIFIER-REPORT-PART-2.md (sha256 e07d385f...f81b, 131e33488; the old and new strings are
parsed from it, never retyped) and the Principal's decision 2026-12-08T08:16:45Z. Base: the Part's commit e31201323. A pass is
evidence of strings only, never of fidelity, and is a precondition of the fix commit, never its acceptance.
W1 the fixes that answer findings, F1-F6, F8-F10 and F11a-F11d (F11a-d by the decision's Q1): in each file the new string occurs
   exactly once and the old string no longer stands outside it
W2 the optional fixes inside Part 2's files, F7, F12, F13, F14, F15 and F16: each either applied as W1 or untouched (old string once)
W3 F17 (§8.117 L81) is not applied here: it is Part 5's (the decision's Q2); its file equals e31201323
W4 no other line changed: every book, map, outline, TODO and register file of Part 2 keeps its line count, and every line that differs
   from e31201323 holds the new string of an applied fix
W5 01.99-change-log.md: L1-L71 unchanged; L72-L75 differ only where F6 and F11c-d apply; rows appended after L75, each naming
   "S0755–S0786"; the appended rows carry F1's and F4's new strings (table pipes read as "\|" or "|")
W6 STAGE2-PART-2.md: its lines at e31201323 (292) unchanged; an appended section names the report's sha256 prefix e07d385f, the decision
   2026-12-08T08:16:45Z, and each fix F1-F10, F11a-F11d and F12-F17 with "applied" or "not applied"
Correction (GE, after the Professor's first run on the applied fixes; W6's test otherwise unchanged): W6 encoded the record's length as 291,
   a figure the GE took from the Professor's message instead of deriving it; the record at e31201323 has 292 lines (its sha256
   fb514a19... covers all 292). W6 now takes the length from e31201323 itself.
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part2_verifier_fixes.py"""
import pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
F = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
def base(p): return git('show', f'e31201323:./{p}').decode('utf-8')
def now(p): return (L / p).read_text(encoding='utf-8')
rep = now(F + 'VERIFIER-REPORT-PART-2.md').split('## 7. Exact fixes', 1)[1].split('## 8.', 1)[0]
FX, last = {}, None
for m in re.finditer(r"^\s*(?:\*\*(F\d+)(?: \(optional[^)]*\))?\.\*\*|- (F\d+[a-d]),)\s*(`([^`]+)`|the same file)[^\n]*\n\s*- Old: `(.*)`\n\s*- New: `(.*)`$",
                     rep, re.M):
    fid = m.group(1) or m.group(2); path = m.group(4) or last; last = path
    FX[fid] = (path, m.group(5), m.group(6))
WANT = [f'F{i}' for i in range(1, 11) if i != 7] + ['F11a', 'F11b', 'F11c', 'F11d']
OPT = ['F7', 'F12', 'F13', 'F14', 'F15', 'F16']
fails = [] if sorted(FX) == sorted(WANT + OPT + ['F17']) else [f'report parse: {sorted(FX)}']
def applied(f):
    p, o, n = FX[f]; t = now(p); return t.count(n) == 1 and t.count(o) == n.count(o)
def untouched(f):
    p, o, n = FX[f]; t = now(p); return t.count(o) == 1 and t.count(n) == 0
w1 = [f for f in WANT if f in FX and not applied(f)]
w2 = [f for f in OPT if f in FX and not (applied(f) or untouched(f))]
w3 = [] if 'F17' not in FX or now(FX['F17'][0]) == base(FX['F17'][0]) else ['F17 file changed']
news = {}
for f, (p, o, n) in FX.items():
    if f in WANT or (f in OPT and applied(f)): news.setdefault(p, []).append(n)
CL = '06-theory/manuscript/chapter_01/01.99-change-log.md'; REC = F + 'STAGE2-PART-2.md'
pre = git('rev-parse', '--show-prefix').decode().strip()
PART = [p[len(pre):] for p in git('show', '--name-only', '--format=', 'e31201323').decode().split()]
w4 = []
for p in PART:
    if p in (CL, REC): continue
    if p.endswith('SETTLEMENT-DIFF-PART-2.txt'):
        if now(p) != base(p): w4.append(p)
        continue
    b, n = base(p).splitlines(), now(p).splitlines()
    if len(b) != len(n): w4.append(f'{p}: line count'); continue
    for i, (x, y) in enumerate(zip(b, n), 1):
        if x != y and not any(s in y for s in news.get(p, [])): w4.append(f'{p} L{i}')
b, n = base(CL).splitlines(), now(CL).splitlines()
w5 = [] if len(b) == 75 and n[:71] == b[:71] else ['L1-L71 changed or base not 75 lines']
for i in range(71, min(75, len(n))):
    if n[i] != b[i] and not any(s in n[i] for s in news.get(CL, [])): w5.append(f'L{i + 1} changed without a fix')
app = n[75:]; apptxt = '\n'.join(app).replace('\\|', '|')
if not app: w5.append('no row appended')
if any('S0755–S0786' not in a for a in app): w5.append('a row without S0755–S0786')
w5 += [f for f in ('F1', 'F4') if f in FX and FX[f][2] not in apptxt]
b, n = base(REC).splitlines(), now(REC).splitlines()
w6 = [] if len(b) == 292 and n[:len(b)] == b and len(n) > len(b) else [f'record L1-L{len(b)} changed or not extended']
tail = '\n'.join(n[len(b):])
w6 += [x for x in ('e07d385f', '2026-12-08T08:16:45Z') if x not in tail]
w6 += [f for f in FX if not re.search(rf'\b{f}\b[^\n]*\b(not applied|applied)\b', tail)]
R = [('W1 fixes answering findings applied', w1), ('W2 optional fixes applied or untouched', w2), ('W3 F17 not applied', w3),
     ('W4 no other line changed', w4), ('W5 01.99 rows', w5), ('W6 the record', w6)]
for lab, x in R: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({x[:8]})'))
for x in fails: print('FAIL ' + x)
sys.exit(1 if fails or any(x for _, x in R) else 0)
