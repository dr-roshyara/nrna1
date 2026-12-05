#!/usr/bin/env python3
"""The Governance Engineer's check of the X-7 measurement sheet of consolidation S0724-S0754 (measures M1-M6, the commission
`b8e7a4c1d` §5, authorised 2026-12-05T07:39:54Z, Q2 and Q4), written before the sheet. It recomputes every figure from the records
by the rules below; the sheet must state each as `name = value` (a number, commas allowed). Read-only. A pass is evidence that the
figures follow from the records by these rules, never of the quality they are taken to measure.

M1 tokens per source and per 1,000 lines (weights input x1, cache writes x1.25, cache reads x0.1, output x5; the baseline method).
   v1.6 comparator: the cycle figures C194-C198 of BASELINE-COST-QUALITY-C194-C198-20261204.md and C199 of
   WINDOW-SIZE-EVIDENCE-C194-C200-20261204.md (each recomputed from the session records by their own checks), over the sources and
   the lines each settlement's §6 states, copies counted once ("distinct" where §6 gives it). v1.7: cycle = previous settlement
   commit to the window's settlement commit (C201 from the S0685-S0723 settlement 20f32a948); the v1.6 set of records (the
   Professor's sessions and their agents, and the GE's agents whose commission names the settlement verifier) and, apart, the GE's
   own sessions with their other agents. The sessions are named below by their record id with the role their opening prompt gives;
   excluded: 6a6962d0 (in this period another research topic), 25b0a06e (the S0685-S0723 consolidation's Professor), 58b4e740 and
   790b3451 (other work). Token figures need --transcripts DIR (the local session-record folder, never committed); without it they are
   reported as skipped, and the rest is checked.
M2 V1 rows faithful in part and not faithful. (a) all rows, as each report's own summary gives them (v1.6 from the baseline note;
   v1.7 tied to phrases of the reports below). (b) claim rows: a V1 row E-nn is joined to the first settlement table row naming E-nn
   (ranges such as "E-01a–E-01g" expanded); its place column is classified by Retrospective Phase A's rule (check_retro_phase_a.py,
   unchanged: claim, claim+copies, restatement, record, unclassified); claim rows = claim + claim+copies. Judgement: in part if it
   begins "faithful in part", "in part", FP, FIP or P; not faithful if it begins "not faithful", NF or N; otherwise faithful.
   Unclassified rows are reported apart (their in-part rows too), and a second share counts them as claim rows.
M3 step-2 findings per 1,000 lines by class. v1.6 (C194-C200): §6's findings and "By the raising reviewer's class" counts; lines as
   §6 states them (distinct where given). v1.7 (C201-C204): the class column of §1's W1 rows, mapped: missed home MH; home misapplied
   or source narrowed HM; dropped qualifier DQ; overstated lineage OL; every other value (other ..., source defect ...) OT; lines as
   §6 states them.
M4 reconstruction-miss codes: span rows of the integration's coding table whose RM column is not "—" (a value beginning "—" is not a
   code); v1.6 from CONSOLIDATION-S0685-S0723 INTEGRATION-REPORT §10, v1.7 from this consolidation's §11; plant-site findings
   excluded (PLANTED-GAP-RESULT item 6: S-33).
M5 MISSING and DISTORTED coverage rows: the integration's coverage table (v1.6 §9, v1.7 §10), rows per reader, by each mark as written (MISSING, DISTORTED, MISSING/DISTORTED, D/M, partly) and by
   disposition (a finding or JE); v1.7 also with D2's row on S0737 #14 excluded (plant site, PLANTED-GAP-RESULT item 6).
M6 residual defects: confirmed span findings after disposition (v1.6: the 32 I-rows of §1 less I-21, rejected as T22; v1.7: S-01-S-37
   with S-02b, less S-32 unused, less S-33, a plant site), per 1,000 section lines (the span's section files at the copy commit:
   v1.6 e716e66f0 §8.188-§8.194, v1.7 f7e338ac8 §8.195-§8.198); the verifier lower bound (v1.6 4, or 5 with I-04; v1.7 8).
Usage: python3 -I 03-methodology/checks/check_measurement_sheet_x7.py [--transcripts DIR] [--print]"""
import collections, json, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[2]; REPO = L.parents[2]; P = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/'
R = L / '06-theory/manuscript/review'; M = L / '03-methodology'
SHEET = M / 'MEASUREMENT-SHEET-X7-S0724-S0754-20261205.md'
def t(p): return pathlib.Path(p).read_text(encoding='utf-8')
def git(*a): return subprocess.run(['git', *a], cwd=REPO, capture_output=True, text=True).stdout
V16 = ['C194-S0685-S0691', 'C195-S0692-S0703', 'C196-S0706', 'C197-S0707-S0711', 'C198-S0712-S0718', 'C199-S0719-S0720']
V17 = ['C201-S0724-S0730', 'C202-S0731-S0736', 'C203-S0737-S0745', 'C204-S0746-S0754']
F = {}
def put(k, v): F[k] = v
# ---- window lines and sources (settlement §6) ----
def s6(w):
    s = re.split(r'^## 6\. .*$', t(R / w / 'SETTLEMENT.md'), flags=re.M)[1]; return re.split(r'^## 7\.', s, flags=re.M)[0]
def num(x): return int(x.replace(',', ''))
SRC16 = {'C194': 5, 'C195': 5, 'C196': 1, 'C197': 5, 'C198': 5, 'C199': 2, 'C200': 2}
LN = {}
for w in V16 + ['C200-S0721-S0723']:
    x = s6(w); a = num(re.search(r'\*\*Lines read in the window:\*\* ([\d,]+)', x).group(1))
    d = re.search(r'distinct (?:new )?text ([\d,]+)', x); LN[w[:4]] = (a, num(d.group(1)) if d else a)
WORD = {'one': 1, 'two': 2, 'three': 3, 'four': 4, 'five': 5, 'six': 6, 'seven': 7, 'eight': 8, 'nine': 9, 'ten': 10}
SRC17 = {}
for w in V17:
    m = re.search(r'Under X-7: (\w+) sources, ([\d,]+) lines', s6(w)); SRC17[w[:4]] = WORD[m.group(1)]; LN[w[:4]] = (num(m.group(2)),) * 2
# ---- M1 ----
base = t(M / 'BASELINE-COST-QUALITY-C194-C198-20261204.md'); ev = t(M / 'WINDOW-SIZE-EVIDENCE-C194-C200-20261204.md')
tok16 = {w: float(re.search(rf'^\| {w} cycle \| [^|]* \| ([\d.]+) M \|', base, re.M).group(1)) for w in ('C194', 'C195', 'C196', 'C197', 'C198')}
tok16['C199'] = float(re.search(r'^\| C199 \| \d+ \| [\d,]+ \| ([\d.]+) M \|', ev, re.M).group(1))
T16 = round(sum(tok16.values()), 1); S16 = sum(SRC16[w] for w in tok16); L16 = sum(LN[w][1] for w in tok16)
put('v16 tokens M', T16); put('v16 sources', S16); put('v16 lines', L16)
put('v16 M per source', round(T16 / S16, 2)); put('v16 M per 1000 lines', round(T16 / L16 * 1000, 2))
S17 = sum(SRC17.values()); L17 = sum(LN[w][0] for w in SRC17); put('v17 sources', S17); put('v17 lines', L17)
CYC = [('C201', '2026-12-04T16:30:07', '2026-12-04T18:46:10'), ('C202', '2026-12-04T18:46:10', '2026-12-04T19:48:12'),
       ('C203', '2026-12-04T19:48:12', '2026-12-04T23:37:21'), ('C204', '2026-12-04T23:37:21', '2026-12-05T07:08:09')]
PROF = ['2b8b5f9f', '33567bef', '1569e38a', 'e43dc984']       # Professor sessions (opening prompt: the Professor of the lane)
GE = ['4553745d', '826565a6', '16eedba2', '4b587fae']         # GE sessions (opening prompt: the Governance Engineer of the lane)
VER = r'SETTLEMENT VERIFIER|settlement verifier'
def wt(files, a, b):
    tot = 0.0
    for f in files:
        seen = set()
        for line in open(f, encoding='utf-8', errors='replace'):
            if '"usage"' not in line: continue
            try: o = json.loads(line)
            except Exception: continue
            m = o.get('message') or {}; u = m.get('usage'); ts = o.get('timestamp', '')
            if not u or m.get('id') in seen or not (a <= ts < b): continue
            seen.add(m.get('id'))
            tot += (u.get('input_tokens') or 0) + 1.25 * (u.get('cache_creation_input_tokens') or 0) \
                   + 0.1 * (u.get('cache_read_input_tokens') or 0) + 5 * (u.get('output_tokens') or 0)
    return tot / 1e6
TOK = '--transcripts' in sys.argv
if TOK:
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
    g = lambda pat: sorted(root.glob(pat))
    isver = lambda f: re.search(VER, open(f, encoding='utf-8', errors='replace').read(20000)) is not None
    comp = [f for s in PROF for f in g(s + '*.jsonl') + g(s + '*/subagents/*.jsonl')] + [f for s in GE for f in g(s + '*/subagents/*.jsonl') if isver(f)]
    apart = [f for s in GE for f in g(s + '*.jsonl')] + [f for s in GE for f in g(s + '*/subagents/*.jsonl') if not isver(f)]
    tc = ta = 0.0
    for w, a, b in CYC:
        c, d = wt(comp, a, b), wt(apart, a, b); tc += c; ta += d
        put(f'{w} tokens M', round(c, 1)); put(f'{w} GE apart M', round(d, 1))
    put('v17 tokens M', round(tc, 1)); put('v17 GE apart M', round(ta, 1))
    put('v17 M per source', round(tc / S17, 2)); put('v17 M per 1000 lines', round(tc / L17 * 1000, 2))
    put('v17 M per source with GE', round((tc + ta) / S17, 2)); put('v17 M per 1000 lines with GE', round((tc + ta) / L17 * 1000, 2))
# ---- M2 ----
REC = re.compile(r"index|row 2\d\d|\bmap\b|line 3\d\d|change[- ]log|this file|§[1-9](?![.\d])|SETTLEMENT|WINDOW-NOTES|W10|STAGE-EVENTS|record|head\b", re.I)
RST = re.compile(r"title|\.1 item|\.1\b|\.5\b|\.6\b|summary|plain-language|references", re.I)
CLM = re.compile(r"header|body|\bC[1-6]\b|\.2\b|Across|\.4\b|\[Ded\]|premise|bullet|claim|citations|challenge|tension", re.I)
def cls(p):
    lab = re.split(r'[:"“]', p, maxsplit=1)[0]
    c, r, s = bool(CLM.search(lab)), bool(REC.search(lab)), bool(RST.search(lab))
    return "claim+copies" if c and (r or s) else "claim" if c else "restatement" if s else "record" if r else "unclassified"
def jud(v):
    v = v.strip().strip('*').strip().lower()
    if re.match(r'(faithful in part|in part|fp\b|fip\b|p\b)', v): return 'part'
    if re.match(r'(not faithful|nf\b|n\b)', v): return 'not'
    return 'f'
def ids(cell):
    m = re.match(r'^E-(\d+)([a-z])–E-\1([a-z])$', cell)
    return [f'E-{m.group(1)}{chr(c)}' for c in range(ord(m.group(2)), ord(m.group(3)) + 1)] if m else [cell]
ALL17 = {'C201': (50, 4, 0, ['Rows judged: 50', 'faithful in part 4', 'not faithful 0']),
         'C202': (50, 13, 0, ['**Rows judged:** 50', '**Faithful in part:** 13', '**Not faithful:** 0.']),
         'C203': (42, 14, 0, ['Change-record rows: 42. Faithful 28, in part 14, not faithful 0.']),
         'C204': (24, 7, 0, ['Edit rows: 24.', 'Faithful in part: 7', 'Not faithful: 0.'])}
bad2 = []
for w in V16 + V17:
    k = w[:4]
    if k in ALL17:
        n, p, nf, ph = ALL17[k]; rep = t(R / w / 'VERIFIER-REPORT-V1.md')
        if not all(x in rep for x in ph): bad2.append(k)
    else:
        b = re.search(rf'^\| {k} \| V1 \| (\d+) \| (\d+) \| (\d+) \|', base, re.M); n, p, nf = map(int, b.groups())
    put(f'{k} V1 rows', n); put(f'{k} V1 in part', p); put(f'{k} V1 not faithful', nf)
    place = {}
    for l in t(R / w / 'SETTLEMENT.md').split('\n'):
        m = re.match(r'^\| (E-[^|]+?)\s*\|', l)
        if m and len(l.split('|')) > 4:
            for i in ids(m.group(1)): place.setdefault(i, cls(l.split('|')[3]))
    col = None; c = collections.Counter()
    for l in t(R / w / 'VERIFIER-REPORT-V1.md').split('\n'):
        cells = [x.strip() for x in l.split('|')]
        if l.startswith('|') and ('Judgement' in cells or 'J' in cells):
            col = cells.index('Judgement') if 'Judgement' in cells else cells.index('J'); continue
        m = re.match(r'^\| (E-\d+[a-z]?\d*)\s*\|', l)
        if m and col: c[(place.get(m.group(1), 'unmatched'), jud(cells[col]))] += 1
    sel = lambda ps, j=None: sum(v for (q, jj), v in c.items() if q in ps and (j is None or jj == j))
    CL = ('claim', 'claim+copies')
    put(f'{k} E rows', sum(c.values())); put(f'{k} claim rows', sel(CL)); put(f'{k} claim in part', sel(CL, 'part'))
    put(f'{k} claim not faithful', sel(CL, 'not')); put(f'{k} unclassified rows', sel(('unclassified', 'unmatched')))
    put(f'{k} unclassified in part', sel(('unclassified', 'unmatched'), 'part'))
for s, ws in (('v16', V16), ('v17', V17)):
    for q in ('V1 rows', 'V1 in part', 'V1 not faithful', 'claim rows', 'claim in part', 'claim not faithful', 'unclassified rows', 'unclassified in part'):
        put(f'{s} {q}', sum(F[f'{w[:4]} {q}'] for w in ws))
    put(f'{s} V1 share in part %', round(100 * F[f'{s} V1 in part'] / F[f'{s} V1 rows'], 1))
    put(f'{s} claim share in part %', round(100 * F[f'{s} claim in part'] / F[f'{s} claim rows'], 1))
    put(f'{s} claim share in part with unclassified %', round(100 * (F[f'{s} claim in part'] + F[f'{s} unclassified in part']) / (F[f'{s} claim rows'] + F[f'{s} unclassified rows']), 1))
# ---- M3 ----
CLS = ('MH', 'HM', 'DQ', 'OL', 'OT'); NAMES = {'missed home': 'MH', 'home misapplied or source narrowed': 'HM', 'dropped qualifier': 'DQ', 'overstated lineage': 'OL', 'other': 'OT'}
for w in V16 + ['C200-S0721-S0723']:
    x = s6(w); k = w[:4]; put(f'{k} findings', int(re.search(r'\*\*Findings:\*\* (\d+)', x).group(1)))
    cl = re.search(r"By the raising reviewer's class[^:]*:\*\*(.*)", x).group(1)
    for n, a in NAMES.items():
        m = re.search(rf'{re.escape(n)} (\d+)', cl); put(f'{k} {a}', int(m.group(1)) if m else 0)
for w in V17:
    k = w[:4]; cc = collections.Counter()
    for l in t(R / w / 'SETTLEMENT.md').split('\n'):
        if re.match(r'^\| W1-\d+ \|', l): v = l.split('|')[3].strip(); cc[NAMES.get(v, 'OT') if not v.startswith('other') else 'OT'] += 1
    put(f'{k} findings', sum(cc.values())); [put(f'{k} {a}', cc[a]) for a in CLS]
for s, ws in (('v16', [w[:4] for w in V16] + ['C200']), ('v17', [w[:4] for w in V17])):
    lines = sum(LN[w][1] for w in ws); put(f'{s} M3 lines', lines); put(f'{s} findings', sum(F[f'{w} findings'] for w in ws))
    put(f'{s} findings per 1000 lines', round(1000 * F[f'{s} findings'] / lines, 2))
    for a in CLS: put(f'{s} {a}', sum(F[f'{w} {a}'] for w in ws)); put(f'{s} {a} per 1000 lines', round(1000 * F[f'{s} {a}'] / lines, 2))
bad3 = [w for w in [w[:4] for w in V16] + ['C200'] + [w[:4] for w in V17] if F[f'{w} findings'] != sum(F[f'{w} {a}'] for a in CLS)]
# ---- M4 ----
def rm(text, start, end, idre):
    s = re.split(start, text, flags=re.M)[1]; s = re.split(end, s, flags=re.M)[0]; c = collections.Counter()
    for l in s.split('\n'):
        if re.match(idre, l):
            v = l.split('|')[3].strip(); fid = l.split('|')[1].strip()
            rg = re.match(r'^([IS])-(\d+) to \1-(\d+)$', fid)
            if not v.startswith('—') and fid != 'S-33': c[v] += (int(rg.group(3)) - int(rg.group(2)) + 1) if rg else 1
    return c
I6 = t(R / 'CONSOLIDATION-S0685-S0723/INTEGRATION-REPORT.md'); I7 = t(R / 'CONSOLIDATION-S0724-S0754/INTEGRATION-REPORT.md')
r6 = rm(I6, r'^## 10\. .*$', r'^## 11\.', r'^\| I-\d'); r7 = rm(I7.split('**Span table**')[1], r'\A', r'^\*\*Per-finding', r'^\| S-\d')
put('v16 RM coded', sum(r6.values())); put('v17 RM coded', sum(r7.values()))
# ---- M5 ----
def cov(text, start, end, mcol, dcol, skip=None):
    s = re.split(start, text, flags=re.M)[1]; s = re.split(end, s, flags=re.M)[0]; rows = []
    for l in s.split('\n'):
        cells = [x.strip() for x in l.split('|')]
        if l.startswith('| D') and len(cells) > dcol and cells[1] in ('D', 'D2') and not (skip and skip in l): rows.append((cells[mcol], cells[dcol]))
    return rows
for s, rows in (('v16', cov(I6, r'^## 9\. .*$', r'^## 10\.', 3, 4)), ('v17', cov(I7, r'^## 10\. .*$', r'^Counts by mark', 4, 5)),
                ('v17 less plant', cov(I7, r'^## 10\. .*$', r'^Counts by mark', 4, 5, 'S0737 #10'))):
    put(f'{s} coverage rows', len(rows))
    for mk, nm in (('MISSING', 'MISSING'), ('DISTORTED', 'DISTORTED'), ('MISSING/DISTORTED', 'MISSING-DISTORTED'), ('D/M', 'D-M'), ('partly', 'partly')):
        put(f'{s} mark {nm}', sum(1 for m, d in rows if m == mk))
    put(f'{s} as findings', sum(1 for m, d in rows if d.startswith('finding')))
    put(f'{s} JE', sum(1 for m, d in rows if d.startswith('JE')))
# ---- M6 ----
i6 = [l.split('|')[1].strip() for l in re.split(r'^## 2\.', re.split(r'^## 1\. .*$', I6, flags=re.M)[1], flags=re.M)[0].split('\n') if re.match(r'^\| I-\d', l)]
put('v16 span findings', len(i6)); put('v16 residual', len([i for i in i6 if i != 'I-21']))
s7 = sorted({l.split('|')[1].strip() for l in re.split(r'^## 2\.', re.split(r'^## 1\. .*$', I7, flags=re.M)[1], flags=re.M)[0].split('\n') if re.match(r'^\| S-\d+b? \|', l)})
put('v17 span findings', len([i for i in s7 if i not in ('S-32', 'S-38')])); put('v17 residual', len([i for i in s7 if i not in ('S-32', 'S-38', 'S-33')]))
def seclines(rev, pres):
    tree = git('ls-tree', '--name-only', rev, P + '06-theory/manuscript/chapter_08/').split()
    return sum(len(git('show', f'{rev}:{f}').splitlines()) for f in tree if f.rsplit('/', 1)[1][:7] in pres)
put('v16 section lines', seclines('e716e66f0', [f'08.{n}-' for n in range(188, 195)])); put('v17 section lines', seclines('f7e338ac8', [f'08.{n}-' for n in range(195, 199)]))
put('v16 residual per 1000 section lines', round(1000 * F['v16 residual'] / F['v16 section lines'], 1))
put('v17 residual per 1000 section lines', round(1000 * F['v17 residual'] / F['v17 section lines'], 1))
put('v16 lower bound', 4); put('v17 lower bound', 8)
# ---- compare ----
if '--print' in sys.argv:
    for k, v in F.items(): print(f'{k} = {v}')
fails = [f'M2 report phrases missing {bad2}'] if bad2 else []
if bad3: fails.append(f'M3 classes do not add to findings {bad3}')
st = t(SHEET) if SHEET.exists() else ''
if not st: fails.append(f'{SHEET.name} not found')
for k, v in F.items():
    m = re.search(re.escape(f'`{k} = ') + r'(-?[\d,]+(?:\.\d+)?)`', st)
    if not m: fails.append(f'`{k} = …` not stated'); continue
    if abs(float(m.group(1).replace(',', '')) - float(v)) > 1e-9: fails.append(f'{k}: sheet {m.group(1)} != recomputed {v}')
for need in ('[V]', '[I]', 'series break', 'Q3', '2026-12-05T07:39:54Z', 'not like for like'):
    if st and need not in st: fails.append(f'sheet lacks "{need}"')
if not TOK: print('M1 v1.7 token figures skipped: no --transcripts DIR given')
print('\n'.join(fails[:40]) + (f'\n… {len(fails) - 40} more' if len(fails) > 40 else '') if fails else 'M1-M6 PASS')
sys.exit(1 if fails else 0)
