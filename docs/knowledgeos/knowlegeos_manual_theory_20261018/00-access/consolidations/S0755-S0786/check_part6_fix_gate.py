#!/usr/bin/env python3
r"""GE gate of the stage-2 Part 6 fix round (consolidation S0755-S0786), written before any edit, from the rerun list
STAGE2-PART-6-RERUN-LIST.md (7ae51926d, sha256 660485a4...; rows parsed from it, never retyped), the verifier's report
VERIFIER-REPORT-PART-6.md (2a6f0288e, d56373d8...: F5, F6) and supplement VERIFIER-SUPPLEMENT-PART-6.md (2e3567efe, 050f1df8...: F7),
and the Principal's decisions 2026-12-08T15:04:53Z, 15:09:06Z, 17:48:30Z and 17:49:32Z. Base: 7ae51926d (the book as at 8e9414376).
The GE reran the list's search independently at 7ae51926d: 49 hits on 48 lines, the same lines as the list (3 being Part 6's own
rows). The Professor runs this gate on the working tree before the commit. A pass is evidence of strings and tool runs only.
An in-place annotation "*(consolidation S0755–S0786 … )*" is ignored when an old string is counted.
G0 the list parses: 96 rows P6-51-P6-146, 90 recognized, 1 as-form, 5 non-edit
G1 files: under 06-theory only the row files, the files of F5, F6 and F7, *.99 change logs, STAGE2-PART-6.md and
   SETTLEMENT-DIFF-PART-6-FIXES.txt differ from the base (a non-Part path fails only if its working tree differs from HEAD);
   every book file keeps its line count
G2 change logs: lines at the base unchanged; appended rows each name "S0755–S0786"; 08.99 has at least one appended row
G3 each edit row's intended string stands on its line; a non-edit row's line equals the base unless an edit row or fix targets it
G4 F5 and F6 applied (new string once; old string not outside it and annotations); F7 applied at both sites (new string once, old absent)
G5 no other line changed: every line of a touched book file that differs from the base holds an intended string or a fix's new string
G6 mechanical_checks.py on the changed files exits 0; corpus_quote_check.py reports no quotation not found on a changed line; claim_copies_check.py flags on changed
   lines (or appended change-log rows) each have a record row repeating the tool's first three cells and a disposition beginning
   "false alarm", "Part 6", "batch" or "carried"
G7 STAGE2-PART-6.md: L1-L156 unchanged; the appended part names d56373d8, 050f1df8, 660485a4, 2026-12-08T15:04:53Z, 15:09:06Z,
   17:48:30Z and 17:49:32Z, each P6-51-P6-146, F5, F6 and F7 with "applied", F1-F4 with "not applied", "entry 52a" and "§4 L159",
   the de jure ground ("ought"), the shared-files deviation ("shared"), the five tools and the gate's pass
G8 SETTLEMENT-DIFF-PART-6-FIXES.txt equals `git diff 7ae51926d` of the touched book files and change logs, byte for byte
Correction (GE, after the Professor's first run on the applied edits, before the commit; G6's other tests unchanged): G6 counted every
   quotation not found in a touched section, so a quote missing before this round on an unchanged line (§3.9 L118, [S1052 L836],
   there since 8f0422ffa; the GE reran the tool on §3.9 at 7ae51926d: 25 found, 1 not found) failed the gate. G6 now fails only on a
   quotation not found on a changed line; pre-existing ones stay in the record for the batch pass.
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part6_fix_gate.py"""
import collections, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
B = '7ae51926d'; M = '06-theory/manuscript/'; R = M + 'review/CONSOLIDATION-S0755-S0786/'
REC = R + 'STAGE2-PART-6.md'; DIFF = R + 'SETTLEMENT-DIFF-PART-6-FIXES.txt'; LST = R + 'STAGE2-PART-6-RERUN-LIST.md'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
def gitb(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout
pre = git('rev-parse', '--show-prefix').strip()
def base(p): return git('show', f'{B}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
def fpath(sec):
    if sec in ('index', '§8.0'): return M + 'chapter_08/08.00-index.md'
    if sec == 'summary': return M + 'SUMMARIES/08.SUMMARY.md'
    if sec == 'BOOK-OUTLINE': return M + 'BOOK-OUTLINE.md'
    ch, num = sec.lstrip('§').split('.'); nn = f'{int(ch):02d}.{int(num):02d}'
    return str(next((L / M / f'chapter_{int(ch):02d}').glob(f'{nn}-*.md')).relative_to(L))
ANN = re.compile(r'\*\(consolidation S0755–S0786.*?\)\*')
def strip(t): return ANN.sub('', t)
rows = []
for line in base(LST).splitlines():
    if line.startswith('| P6-'):
        c = [x.strip().replace('\\|', '|') for x in re.split(r'(?<!\\)\|', line)[1:-1]]
        rows.append((c[0], fpath(c[1]), int(c[2].lstrip('L')), c[3], c[4], c[5]))
cnt = collections.Counter(r[5] for r in rows)
g0 = [] if len(rows) == 96 and cnt == {'recognized': 90, 'as-form': 1, 'non-edit': 5} and [r[0] for r in rows] == [f'P6-{i}' for i in range(51, 147)] else [f'parse {len(rows)} {dict(cnt)}']
EDIT = [r for r in rows if r[5] != 'non-edit']; NON = [r for r in rows if r[5] == 'non-edit']
PAT = r"^\s*- \*\*(F\d)[^*]*\*\*\s*`([^`]+)`[^\n]*\n\s*- Old: `(.*)`\n\s*- New: `(.*)`$"
FX = {m.group(1): (m.group(2), m.group(3), m.group(4)) for m in re.finditer(PAT, now(R + 'VERIFIER-REPORT-PART-6.md'), re.M) if m.group(1) in ('F5', 'F6')}
F7 = re.findall(r"^\s*- `([^`]+)` \(L\d+\)\n\s*- Old: `(.*)`\n\s*- New: `(.*)`$", now(R + 'VERIFIER-SUPPLEMENT-PART-6.md'), re.M)
if sorted(FX) != ['F5', 'F6'] or len(F7) != 2: g0.append(f'fix parse {sorted(FX)} F7 {len(F7)}')
BOOK = sorted({r[1] for r in EDIT} | {v[0] for v in FX.values()} | {p for p, _, _ in F7})
changed = [p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/').split() if p] + \
          [p for p in git('ls-files', '--others', '--exclude-standard', '06-theory/').split() if p]
CLS = sorted(p for p in changed if re.search(r'/\d\d\.99-change-log\.md$', p))
g1 = sorted({p for p in changed if p not in BOOK + CLS + [REC, DIFF] and (L / p).exists() and (L / p).read_bytes() != gitb('show', f'HEAD:./{p}')})
g1 += [f'{p}: line count' for p in BOOK if len(base(p).splitlines()) != len(now(p).splitlines())]
g2 = [] if M + 'chapter_08/08.99-change-log.md' in CLS else ['08.99 not appended']
for p in CLS:
    b, n = base(p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b: g2.append(f'{p.split("/")[-1]} lines at base')
    if not n[len(b):] or any('S0755–S0786' not in x for x in n[len(b):]): g2.append(f'{p.split("/")[-1]} rows')
targets = {(r[1], r[2]) for r in EDIT}
for p, o, n in list(FX.values()) + F7:
    targets |= {(p, i) for i, x in enumerate(base(p).splitlines(), 1) if o in x}
g3 = []
for i, p, ln, nw, it, rd in EDIT:
    if it not in now(p).splitlines()[ln - 1]: g3.append(f'{i} L{ln}')
for i, p, ln, nw, it, rd in NON:
    if (p, ln) not in targets and now(p).splitlines()[ln - 1] != base(p).splitlines()[ln - 1]: g3.append(f'{i} non-edit changed')
g4 = []
for f, (p, o, n) in FX.items():
    t = now(p)
    if t.count(n) != 1 or strip(t).replace(n, '').count(o): g4.append(f)
for p, o, n in F7:
    t = now(p)
    if t.count(n) != 1 or o in t: g4.append(f'F7 {p.split("/")[-1][:6]}')
news = collections.defaultdict(list)
for i, p, ln, nw, it, rd in EDIT: news[p].append(it)
for p, o, n in list(FX.values()) + F7: news[p].append(n)
g5 = []
for p in BOOK:
    b, n = base(p).splitlines(), now(p).splitlines()
    if len(b) == len(n):
        g5 += [f'{p.split("/")[-1][:10]} L{k}' for k, (x, y) in enumerate(zip(b, n), 1) if x != y and not any(s in y for s in news[p])]
def run(*a): return subprocess.run([sys.executable, '-I', *a], cwd=L, capture_output=True, text=True)
T = 'tmp/tools/'
chf = [p for p in BOOK + CLS if p in changed]
m = run(T + 'mechanical_checks.py', '--root', '.', '--files', *chf) if chf else None
g6 = [] if chf and m.returncode == 0 else [f'mechanical_checks exit {m.returncode if m else "not run"}']
secs = [p for p in BOOK if p in changed and re.search(r'/chapter_\d\d/\d\d\.\d+-', p)]
q = run(T + 'corpus_quote_check.py', *secs).stdout if secs else ''
if not re.search(r'\d+ found, \d+ not found', q): g6.append('corpus_quote_check unparsed')
QNF = re.findall(r'^(\S+) L(\d+) NOT FOUND', q, re.M)
args = []
for p in secs: args += ['--section', p.split('/')[-1].split('-')[0]]
cc = run(T + 'claim_copies_check.py', '--root', '.', *args).stdout if args else ''
CH = {}
for p in chf:
    b, n = base(p).splitlines(), now(p).splitlines()
    CH.setdefault(p.split('/')[-1], set()).update({k for k, (x, y) in enumerate(zip(b, n), 1) if x != y} | set(range(len(b) + 1, len(n) + 1)))
def key(c): return tuple(x.strip() for x in c[:3])
def onchanged(c):
    mm = re.search(r'L(\d+)$', c[1]); return bool(mm) and int(mm.group(1)) in CH.get(c[2].split('/')[-1], set())
flags = collections.Counter(key(r.split('|')[1:4]) for r in cc.splitlines()
                            if re.match(r'^\| [A-Z]{1,2}\d', r) and onchanged([x.strip() for x in r.split('|')[1:4]]))
rb, rn = base(REC).splitlines(), now(REC).splitlines(); tail = rn[len(rb):]
disp = collections.Counter()
for r in tail:
    c = r.split('|')
    if len(c) >= 6 and re.match(r'^ [A-Z]{1,2}\d', c[1]) and re.match(r'^\s*(false alarm|Part 6|batch|carried)', c[-2]): disp[key(c[1:4])] += 1
g6 += [f'flag {k[0]} {k[1]} {k[2][:12]}' for k, v in flags.items() if disp[k] < v]
g6 += [f'quote not found {f} L{n}' for f, n in QNF if int(n) in CH.get(f, set())]
tt = '\n'.join(tail)
g7 = [] if rn[:len(rb)] == rb and len(rb) == 156 and tail else ['record L1-L156 changed or not extended']
g7 += [x for x in ('d56373d8', '050f1df8', '660485a4', '2026-12-08T15:04:53Z', '2026-12-08T15:09:06Z', '2026-12-08T17:48:30Z', '2026-12-08T17:49:32Z',
                   'entry 52a', '§4 L159', 'ought', 'shared', 'inbound_citations.py', 'mechanical_checks.py', 'corpus_quote_check.py',
                   'register_home_check.py', 'claim_copies_check.py') if x not in tt]
g7 += [f'P6-{k}' for k in range(51, 147) if f'P6-{k}' not in tt]
g7 += [f for f in ('F5', 'F6', 'F7') if not re.search(rf'\b{f}\b[^\n]*\bapplied\b', tt)]
if not re.search(r'F1[^\n]*F4[^\n]*not applied|F1–F4[^\n]*not applied', tt): g7.append('F1-F4 not applied')
if not re.search(r'gate[^\n]*pass', tt, re.I): g7.append('gate pass not stated')
g8 = [] if (L / DIFF).exists() and (L / DIFF).read_bytes() == gitb('diff', B, '--', *(BOOK + CLS)) else ['diff file missing or not equal']
RES = [('G0 the list and the fixes parse', g0), ('G1 files and line counts', g1), ('G2 change logs', g2), ('G3 intended strings and non-edits', g3),
       ('G4 F5, F6, F7', g4), ('G5 no other line changed', g5), (f'G6 tools and flags ({sum(flags.values())} flags on changed lines)', g6),
       ('G7 the record', g7), ('G8 the diff file', g8)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({len(x)}: {x[:6]})'))
sys.exit(1 if any(x for _, x in RES) else 0)
