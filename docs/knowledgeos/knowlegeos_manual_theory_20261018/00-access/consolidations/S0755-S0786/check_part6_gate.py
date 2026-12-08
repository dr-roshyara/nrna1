#!/usr/bin/env python3
r"""GE gate of stage-2 Part 6 (consolidation S0755-S0786), written from the Part's commission STAGE2-PART-6.md (006a98284, sha256
2720bd1f...c5d6) before the go, by the Principal's decisions 2026-12-08T12:44:47Z (Q1) and 14:13:24Z ("Part 6, K-C"). The Professor runs
it on the working tree before the Part's commit; the Part is not committed until it passes. A pass is evidence of strings and of tool
runs, never of fidelity (the verifier judges each reading).
G0 the site table parses: 50 rows P6-01-P6-50, 47 with an intended string, 3 non-edits (P6-03, P6-05, P6-50); every intended string is
   parsed from the commission (the GE retyped none)
G1 files: only the commission's §4 files (the files of the edited rows and 05.99, 08.99, 09.99), the record and
   SETTLEMENT-DIFF-PART-6.txt differ from 006a98284 under 06-theory/ (uncommitted); every non-log file keeps its line count
G2 the three change logs keep their lines at 006a98284; any appended row names "S0755–S0786"; at least one row is appended
G3 each edited row's intended string stands on its line; each non-edit line equals 006a98284
G4 mechanical_checks.py on the changed files exits 0; corpus_quote_check.py on the changed section files reports 0 not found
G5 claim_copies_check.py on every changed section: every flag on a changed line (or an appended change-log row) has a record row
   repeating the tool's first three cells and ending with a disposition beginning "false alarm", "Part 6", "batch" or "carried"
G6 STAGE2-PART-6.md L1-L96 unchanged; the appended part names P6-01-P6-50, the five tools (inbound_citations.py, mechanical_checks.py,
   corpus_quote_check.py, register_home_check.py, claim_copies_check.py) and states the gate's pass and the commit
G7 SETTLEMENT-DIFF-PART-6.txt equals `git diff 006a98284` of the §4 files, byte for byte
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_part6_gate.py"""
import collections, pathlib, re, subprocess, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]
B = '006a98284'
R = '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'; REC = R + 'STAGE2-PART-6.md'; DIFF = R + 'SETTLEMENT-DIFF-PART-6.txt'
def git(*a): return subprocess.run(['git', *a], cwd=L, capture_output=True).stdout.decode('utf-8')
pre = git('rev-parse', '--show-prefix').strip()
def base(p): return git('show', f'{B}:./{p}')
def now(p): return (L / p).read_text(encoding='utf-8')
def head(p): return subprocess.run(['git', 'show', f'HEAD:./{p}'], cwd=L, capture_output=True).stdout
M = '06-theory/manuscript/'
def fpath(sec):
    if sec == 'index': return M + 'chapter_08/08.00-index.md'
    n = sec.lstrip('§'); ch, num = n.split('.'); nn = f'{int(ch):02d}.{num}'
    return str(next((L / M / f'chapter_{int(ch):02d}').glob(f'{nn}-*.md')).relative_to(L))
com = base(REC)
rows = []
for line in com.splitlines():
    if not line.startswith('| P6-'): continue
    cells = [c.strip().replace('\\|', '|') for c in re.split(r'(?<!\\)\|', line)[1:-1]]
    rows.append((cells[0], cells[1], int(cells[2].lstrip('L')), cells[4], cells[5]))
EDIT = [r for r in rows if r[4] != 'non-edit']; NON = [r for r in rows if r[4] == 'non-edit']
g0 = [] if len(rows) == 50 and len(EDIT) == 47 and sorted(r[0] for r in NON) == ['P6-03', 'P6-05', 'P6-50'] else [f'parse: {len(rows)} rows, {len(EDIT)} edits']
FILES = sorted({fpath(r[1]) for r in rows if r[4] != 'non-edit'})
CLS = [M + f'chapter_{c}/{c}.99-change-log.md' for c in ('05', '08', '09')]
ALL = FILES + CLS
changed = [p[len(pre):] for p in git('diff', '--name-only', B, '--', '06-theory/').split() if p] + \
          [p for p in git('ls-files', '--others', '--exclude-standard', '06-theory/').split() if p]
g1 = sorted({p for p in changed if p not in ALL + [REC, DIFF] and (L / p).exists() and (L / p).read_bytes() != head(p)})
for p in FILES:
    if len(base(p).splitlines()) != len(now(p).splitlines()): g1.append(f'{p}: line count')
g2 = []
for p in CLS:
    b, n = base(p).splitlines(), now(p).splitlines()
    if n[:len(b)] != b: g2.append(f'{p.split("/")[-1]} lines at base')
    if any('S0755–S0786' not in x for x in n[len(b):]): g2.append(f'{p.split("/")[-1]} row without S0755–S0786')
if all(len(now(p).splitlines()) == len(base(p).splitlines()) for p in CLS): g2.append('no row appended')
g3 = []
for i, sec, ln, intended, reading in EDIT:
    t = now(fpath(sec)).splitlines()
    if ln > len(t) or intended not in t[ln - 1]: g3.append(f'{i} {sec} L{ln}')
for i, sec, ln, _, _ in NON:
    p = fpath(sec)
    if now(p).splitlines()[ln - 1] != base(p).splitlines()[ln - 1]: g3.append(f'{i} non-edit changed')
def run(*a): return subprocess.run([sys.executable, '-I', *a], cwd=L, capture_output=True, text=True)
T = 'tmp/tools/'
chf = [p for p in ALL if p in changed]
m = run(T + 'mechanical_checks.py', '--root', '.', '--files', *chf) if chf else None
g4 = [] if chf and m.returncode == 0 else [f'mechanical_checks exit {m.returncode if m else "not run"}']
secs = [p for p in FILES if p in changed and not p.endswith('00-index.md')]
q = run(T + 'corpus_quote_check.py', *secs).stdout if secs else ''
nf = re.findall(r'(\d+) not found', q)
if not nf or any(x != '0' for x in nf): g4.append('corpus_quote_check: not found ' + (','.join(nf) or 'unparsed'))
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
g5 = [f'{k[0]} {k[1]} {k[2][:12]}' for k, v in flags.items() if disp[k] < v]
g6 = [] if rn[:len(rb)] == rb and len(rb) == 96 and tail else ['record L1-L96 changed or not extended']
tt = '\n'.join(tail)
g6 += [f'P6-{k:02d}' for k in range(1, 51) if f'P6-{k:02d}' not in tt]
g6 += [x for x in ('inbound_citations.py', 'mechanical_checks.py', 'corpus_quote_check.py', 'register_home_check.py', 'claim_copies_check.py') if x not in tt]
if not re.search(r'gate[^\n]*pass', tt, re.I): g6.append('gate pass not stated')
g7 = [] if (L / DIFF).exists() and (L / DIFF).read_bytes() == subprocess.run(['git', 'diff', B, '--', *ALL], cwd=L, capture_output=True).stdout else ['diff file missing or not equal']
RES = [('G0 the site table', g0), ('G1 files and line counts', g1), ('G2 change logs', g2), ('G3 intended strings and non-edits', g3),
       ('G4 mechanical and quote checks', g4), (f'G5 copies-check flags on changed lines disposed ({sum(flags.values())} flags)', g5),
       ('G6 the record', g6), ('G7 the diff file', g7)]
for lab, x in RES: print(('PASS ' if not x else 'FAIL ') + lab + ('' if not x else f' ({len(x)}: {x[:6]})'))
sys.exit(1 if any(x for _, x in RES) else 0)
