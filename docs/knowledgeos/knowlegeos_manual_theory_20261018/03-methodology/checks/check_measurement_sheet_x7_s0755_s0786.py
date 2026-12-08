#!/usr/bin/env python3
"""The Governance Engineer's check of the X-7 measurement sheet of consolidation S0755-S0786 (measures M1-M6, proposed commission
§5, authorised 2026-12-07T15:32:19Z, Q3; X-7 decided at settlement), written before the sheet, in the form of
check_measurement_sheet_x7.py (S0724-S0754). It recomputes every figure from the records by the rules below; the sheet must state
each as `name = value` (a number, commas allowed). Read-only. A pass is evidence that the figures follow from the records by these
rules, never of the quality they are taken to measure.

Windows: C205-C210. Lines and sources: the rows of tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv whose purpose names the window
("(C2nn)"); gross = the sum of their lines; distinct = gross less the copies the records name (C205: S0758 = S0757 L483-781, settlement
§6; C208: S0777 L430-1099 and S0778 L1-429, read-log notes "apparently a repeat ... to be checked by diff"; C209: S0780 L1-479 and
S0781 L496-1291, read-log notes "(diff)"). Each copy's phrase must stand in its record. C205-C207's gross must equal §6's stated lines.
M1 tokens per source and per 1,000 lines (input x1, cache writes x1.25, cache reads x0.1, output x5). Cycle = previous settlement
   commit to the window's settlement commit, in UTC (C205 from the S0724-S0754 settlement eaad144c9). Since C206 the sessions span
   windows (series break, decision 2026-12-05T20:00:22Z), so every window's tokens are the usage of messages TIMESTAMPED inside its
   cycle; message ids deduplicated across all files (the branched session dd52a9cb repeats 695245ca). Comparison set: the Professor
   sessions and their agents, and the GE's agents whose opening names the settlement verifier; apart: the GE sessions and their other
   agents. Excluded: 6a6962d0 (opens as a Professor of the lane, but in this period another research topic, as at S0724-S0754; its
   in-cycle tokens are printed as `excluded 6a6962d0 M`), 16eedba2 (the S0685-S0723 GE, no message in the cycles), 1bd596a7 (no
   usage), bb20ca64, 790b3451, 80186cf2, 8a16da5b (other work). Series: s1 = C201-C204 (as stated on the S0724-S0754 sheet) with
   C205; s2 = C206-C210, comparable only with each other. Token figures need --transcripts DIR (never committed); without it they
   are reported as skipped and the rest is checked.
M2 V1 rows faithful in part and not faithful. (a) all rows, each report's own summary (phrases below). (b) claim rows, the rule of
   check_measurement_sheet_x7.py, with the join EXTENDED (Q3): a V1 row's tag is the E-nn at the start of its first cell, so "E-01
   title" or "E-05 (ix)-(xiv)" counts; each V1 row is counted once. "faithful" alone is faithful.
M3 step-2 findings per 1,000 lines by class: §1's W1 rows, class column mapped missed home MH; home misapplied, or home misapplied or
   source narrowed, HM; dropped qualifier DQ; overstated lineage OL; any other value (including any beginning "other") OT.
M4 reconstruction-miss codes: rows of INTEGRATION-REPORT §12a (span table) whose rm column is not "—", by code; no exclusion.
M5 coverage rows of §11 (readers D, D2, E, E2) by mark and by disposition; must equal the report's own counts line.
M6 residual defects: the §2a rows (paired span) whose verdict begins "confirmed" or "modified" (the settlement proposal's rejected,
   not-confirmed and carried rows stand in a separate list and are not counted), per 1,000 lines of the §8.199-§8.204 files at the copy
   commit 260917c14; with concordance: plus §2b rows whose site names §8.199-§8.204, index L214-L219 or map L373-L378; the lower
   bound of §13 ("Total >= n").
Usage: python3 -I 03-methodology/checks/check_measurement_sheet_x7_s0755_s0786.py [--transcripts DIR] [--print]"""
import collections, json, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[2]; REPO = L.parents[2]; P = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/'
R = L / '06-theory/manuscript/review'; M = L / '03-methodology'; C = R / 'CONSOLIDATION-S0755-S0786'
SHEET = M / 'MEASUREMENT-SHEET-X7-S0755-S0786-20261208.md'; PREV = M / 'MEASUREMENT-SHEET-X7-S0724-S0754-20261205.md'
def t(p): return pathlib.Path(p).read_text(encoding='utf-8')
def git(*a): return subprocess.run(['git', *a], cwd=REPO, capture_output=True, text=True).stdout
W = ['C205-S0755-S0761', 'C206-S0763-S0767', 'C207-S0768-S0773', 'C208-S0774-S0778', 'C209-S0779-S0783', 'C210-S0784-S0786']
K = [w[:4] for w in W]; S2 = K[1:]
F = {}; fails = []
def put(k, v): F[k] = v
def sec(text, start, end): return re.split(end, re.split(start, text, flags=re.M)[1], flags=re.M)[0]
# ---- lines and sources ----
log = [l.split('\t') for l in t(L / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv').splitlines()[1:]]
COPY = {'C205': [(299, 'S0758 a copy of S0757 L483–781', R / W[0] / 'SETTLEMENT.md')],
        'C208': [(670, 'L430-1099 apparently a repeat of S0776 L496-1165', None), (429, 'L1-429 apparently a repeat of S0777 L1-429', None)],
        'C209': [(479, 'L1-479 = S0778 L430-908 (diff)', None), (796, 'L496-1291 = S0779 L1-796 (diff)', None)]}
logtxt = '\n'.join('\t'.join(r) for r in log)
for k in K:
    rows = [r for r in log if len(r) > 6 and f'({k})' in r[6]]
    put(f'{k} sources', len(rows)); put(f'{k} lines', sum(int(r[4]) for r in rows))
    cp = COPY.get(k, []); put(f'{k} distinct lines', F[f'{k} lines'] - sum(n for n, _, _ in cp))
    for n, ph, src in cp:
        if ph not in (t(src) if src else logtxt): fails.append(f'{k}: copy phrase not in its record: {ph}')
for k, w in zip(K[:3], W[:3]):
    m = re.search(r'Under X-7: \w+ sources, ([\d,]+) lines', t(R / w / 'SETTLEMENT.md'))
    if not m or int(m.group(1).replace(',', '')) != F[f'{k} lines']: fails.append(f'{k}: read-log lines differ from §6')
for s, ks in (('span', K), ('s2', S2)):
    for q in ('sources', 'lines', 'distinct lines'): put(f'{s} {q}', sum(F[f'{k} {q}'] for k in ks))
prev = t(PREV)
def pv(name): return float(re.search(re.escape(f'`{name} = ') + r'([\d,.]+)`', prev).group(1).replace(',', ''))
put('s1 sources', int(pv('v17 sources')) + F['C205 sources']); put('s1 lines', int(pv('v17 lines')) + F['C205 lines'])
# ---- M1 ----
CYC = [('C205', '2026-12-05T17:47:05', '2026-12-05T19:40:49'), ('C206', '2026-12-05T19:40:49', '2026-12-05T21:08:59'),
       ('C207', '2026-12-05T21:08:59', '2026-12-06T05:22:02'), ('C208', '2026-12-06T05:22:02', '2026-12-06T09:52:04'),
       ('C209', '2026-12-06T09:52:04', '2026-12-07T14:09:43'), ('C210', '2026-12-07T14:09:43', '2026-12-07T15:27:57')]
for (k, a, b), c0, c1 in zip(CYC, ['eaad144c9', 'b3f17b04c', 'e542f2603', '62d842285', '699cfb8a5', 'b6cf760dd'],
                             ['b3f17b04c', 'e542f2603', '62d842285', '699cfb8a5', 'b6cf760dd', 'e307b3ab1']):
    u = lambda c: subprocess.run(['git', 'show', '-s', '--format=%cd', '--date=format-local:%Y-%m-%dT%H:%M:%S', c], cwd=REPO,
                                 capture_output=True, text=True, env={'TZ': 'UTC', 'PATH': '/usr/bin:/bin'}).stdout.strip()
    if (u(c0), u(c1)) != (a, b): fails.append(f'{k}: cycle bounds differ from the commit times {c0} {c1}')
PROF = ['98919b3e', '7a34d6e9', 'fd784931', 'd4cf1f4e', '695245ca', 'dd52a9cb', '535741d4', '8c6c85b1']
GE = ['efaf0ae5', 'c865d76e']; VER = r'SETTLEMENT VERIFIER|settlement verifier'
def recs(files):
    out = {}
    for f in files:
        for line in open(f, encoding='utf-8', errors='replace'):
            if '"usage"' not in line: continue
            try: o = json.loads(line)
            except Exception: continue
            m = o.get('message') or {}; u = m.get('usage')
            if u and m.get('id'): out.setdefault(m['id'], (o.get('timestamp', ''), u))
    return out
def wt(rs, a, b, skip=()):
    return sum((u.get('input_tokens') or 0) + 1.25 * (u.get('cache_creation_input_tokens') or 0) + 0.1 * (u.get('cache_read_input_tokens') or 0)
               + 5 * (u.get('output_tokens') or 0) for i, (ts, u) in rs.items() if a <= ts < b and i not in skip) / 1e6
TOK = '--transcripts' in sys.argv
if TOK:
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1]); g = lambda pat: sorted(root.glob(pat))
    isver = lambda f: re.search(VER, open(f, encoding='utf-8', errors='replace').read(20000)) is not None
    comp = recs([f for s in PROF for f in g(s + '*.jsonl') + g(s + '*/subagents/*.jsonl')] + [f for s in GE for f in g(s + '*/subagents/*.jsonl') if isver(f)])
    apart = recs([f for s in GE for f in g(s + '*.jsonl')] + [f for s in GE for f in g(s + '*/subagents/*.jsonl') if not isver(f)])
    exc = recs(g('6a6962d0*.jsonl') + g('6a6962d0*/subagents/*.jsonl'))
    for k, a, b in CYC:
        put(f'{k} tokens M', round(wt(comp, a, b), 1)); put(f'{k} GE apart M', round(wt(apart, a, b, comp), 1))
    put('excluded 6a6962d0 M', round(wt(exc, CYC[0][1], CYC[-1][2], set(comp) | set(apart)), 1))
    for s, ks, extra in (('s1', ['C205'], 'v17'), ('s2', S2, None)):
        tc = sum(F[f'{k} tokens M'] for k in ks) + (pv(f'{extra} tokens M') if extra else 0)
        ta = sum(F[f'{k} GE apart M'] for k in ks) + (pv(f'{extra} GE apart M') if extra else 0)
        tc, ta = round(tc, 1), round(ta, 1); put(f'{s} tokens M', tc); put(f'{s} GE apart M', ta)
        put(f'{s} M per source', round(tc / F[f'{s} sources'], 2)); put(f'{s} M per 1000 lines', round(tc / F[f'{s} lines'] * 1000, 2))
        put(f'{s} M per source with GE', round((tc + ta) / F[f'{s} sources'], 2)); put(f'{s} M per 1000 lines with GE', round((tc + ta) / F[f'{s} lines'] * 1000, 2))
    put('s2 M per 1000 distinct lines', round(F['s2 tokens M'] / F['s2 distinct lines'] * 1000, 2))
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
ALL = {'C205': (49, 3, 0, ['49 rows judged. 46 faithful, 3 faithful in part', '0 not faithful']),
       'C206': (53, 14, 0, ['**Rows judged:** 53', '**Faithful in part:** 14.', '**Not faithful:** 0.']),
       'C207': (48, 9, 0, ['Rows judged: 48', 'Faithful in part: 9', 'Not faithful: 0.']),
       'C208': (34, 5, 0, ['**Rows judged:** 34', '**Faithful in part:** 5', '**Not faithful:** 0.']),
       'C209': (42, 9, 0, ['Rows judged: 42', 'Faithful in part: 9', 'Not faithful: 0.']),
       'C210': (43, 15, 0, ['Rows judged: 43', 'Faithful in part: 15', 'Not faithful: 0.'])}
CL = ('claim', 'claim+copies'); UN = ('unclassified', 'unmatched')
for w, k in zip(W, K):
    n, p, nf, ph = ALL[k]; rep = t(R / w / 'VERIFIER-REPORT-V1.md')
    if not all(x in rep for x in ph): fails.append(f'M2 {k}: report summary phrases missing')
    put(f'{k} V1 rows', n); put(f'{k} V1 in part', p); put(f'{k} V1 not faithful', nf)
    place = {}
    for l in t(R / w / 'SETTLEMENT.md').split('\n'):
        m = re.match(r'^\| (E-[^|]+?)\s*\|', l)
        if m and len(l.split('|')) > 4:
            for i in ids(m.group(1)): place.setdefault(i, cls(l.split('|')[3]))
    col = None; c = collections.Counter()
    for l in rep.split('\n'):
        cells = [x.strip() for x in l.split('|')]
        if l.startswith('|') and ('Judgement' in cells or 'J' in cells):
            col = cells.index('Judgement') if 'Judgement' in cells else cells.index('J'); continue
        m = re.match(r'^\| (E-\d+[a-z]?\d*)\b[^|]*\|', l)          # extended join: the tag at the start of the cell
        if m and col and len(cells) > col: c[(place.get(m.group(1), 'unmatched'), jud(cells[col]))] += 1
    sel = lambda ps, j=None: sum(v for (q, jj), v in c.items() if q in ps and (j is None or jj == j))
    put(f'{k} E rows', sum(c.values())); put(f'{k} claim rows', sel(CL)); put(f'{k} claim in part', sel(CL, 'part'))
    put(f'{k} claim not faithful', sel(CL, 'not')); put(f'{k} unclassified rows', sel(UN)); put(f'{k} unclassified in part', sel(UN, 'part'))
    put(f'{k} claim share in part %', round(100 * F[f'{k} claim in part'] / F[f'{k} claim rows'], 1))
for s, ks in (('span', K), ('s2', S2)):
    for q in ('V1 rows', 'V1 in part', 'V1 not faithful', 'E rows', 'claim rows', 'claim in part', 'claim not faithful', 'unclassified rows', 'unclassified in part'):
        put(f'{s} {q}', sum(F[f'{k} {q}'] for k in ks))
    put(f'{s} V1 share in part %', round(100 * F[f'{s} V1 in part'] / F[f'{s} V1 rows'], 1))
    put(f'{s} claim share in part %', round(100 * F[f'{s} claim in part'] / F[f'{s} claim rows'], 1))
    put(f'{s} claim share in part with unclassified %', round(100 * (F[f'{s} claim in part'] + F[f'{s} unclassified in part']) / (F[f'{s} claim rows'] + F[f'{s} unclassified rows']), 1))
# ---- M3 ----
CLS = ('MH', 'HM', 'DQ', 'OL', 'OT')
NAMES = {'missed home': 'MH', 'home misapplied': 'HM', 'home misapplied or source narrowed': 'HM', 'dropped qualifier': 'DQ', 'overstated lineage': 'OL'}
for w, k in zip(W, K):
    cc = collections.Counter()
    for l in t(R / w / 'SETTLEMENT.md').split('\n'):
        if re.match(r'^\| W1-\d+ \|', l): cc[NAMES.get(l.split('|')[3].strip(), 'OT')] += 1
    put(f'{k} findings', sum(cc.values())); [put(f'{k} {a}', cc[a]) for a in CLS]
for s, ks in (('span', K), ('s2', S2)):
    put(f'{s} findings', sum(F[f'{k} findings'] for k in ks)); put(f'{s} findings per 1000 lines', round(1000 * F[f'{s} findings'] / F[f'{s} lines'], 2))
    put(f'{s} findings per 1000 distinct lines', round(1000 * F[f'{s} findings'] / F[f'{s} distinct lines'], 2))
    for a in CLS: put(f'{s} {a}', sum(F[f'{k} {a}'] for k in ks)); put(f'{s} {a} per 1000 lines', round(1000 * F[f'{s} {a}'] / F[f'{s} lines'], 2))
for k, n in zip(K, (17, 13, 15, 12, 19, 17)):                    # §6's stated findings
    if F[f'{k} findings'] != n: fails.append(f'M3 {k}: {F[f"{k} findings"]} W1 rows, §6 states {n}')
# ---- M4 ----
I = t(C / 'INTEGRATION-REPORT.md'); rm = collections.Counter()
for l in sec(I, r'^### 12a\. .*$', r'^### 12b\.').split('\n'):
    cells = [x.strip() for x in l.split('|')]
    if l.startswith('| ') and len(cells) > 3 and cells[1] not in ('ID', '---') and not set(cells[1]) <= set('-'):
        if not cells[3].startswith('—'): rm[cells[3].split()[0]] += 1
put('span RM coded', sum(rm.values())); [put(f'span RM {c}', rm[c]) for c in ('cm', 'rm', 'hm', 'lo')]
# ---- M5 ----
rows = []
for l in sec(I, r'^## 11\. .*$', r'^\*\*Counts by mark').split('\n'):
    cells = [x.strip() for x in l.split('|')]
    if len(cells) > 5 and cells[1] in ('D', 'D2', 'E', 'E2'): rows.append((cells[1], cells[4], cells[5]))
put('span coverage rows', len(rows))
for mk in ('MISSING', 'DISTORTED'):
    put(f'span mark {mk}', sum(1 for _, m, _ in rows if m == mk))
    for rd in ('D', 'D2', 'E', 'E2'): put(f'span mark {mk} {rd}', sum(1 for r, m, _ in rows if m == mk and r == rd))
put('span other marks', len(rows) - F['span mark MISSING'] - F['span mark DISTORTED'])
put('span as findings', sum(1 for *_, d in rows if d.startswith('finding'))); put('span JE', sum(1 for *_, d in rows if d.startswith('JE')))
own = re.search(r'\*\*Counts by mark:\*\* MISSING (\d+) .*?DISTORTED (\d+) .*?total (\d+)', I)
own2 = re.search(r'\*\*Counts by disposition:\*\* finding (\d+) .*?JE (\d+)', I)
if not own or not own2 or (F['span mark MISSING'], F['span mark DISTORTED'], F['span coverage rows'], F['span as findings'], F['span JE']) != \
        tuple(map(int, own.groups() + own2.groups())): fails.append('M5: table differs from the report\'s own counts')
# ---- M6 ----
a2 = [[x.strip() for x in l.split('|')] for l in sec(I, r'^### 2a\. .*$', r'^\*\*Rejected or not confirmed').split('\n')]
a2 = [c for c in a2 if len(c) > 3 and c[1] not in ('ID(s)', 'ID') and not set(c[1]) <= set('-')]
conf = [c[1] for c in a2 if re.match(r'\**(confirmed|modified)', c[2])]
put('span 2a rows', len(a2)); put('span residual', len(conf))
b2 = [[x.strip() for x in l.split('|')] for l in sec(I, r'^### 2b\. .*$', r'^### 2c\.').split('\n')]
b2 = [c for c in b2 if len(c) > 4 and c[1] not in ('ID(s)', 'ID') and not set(c[1]) <= set('-') and re.match(r'\**(confirmed|modified)', c[2])]
SITE = re.compile(r'§8\.(199|20[0-4])\b|\bL21[4-9]\b|map L37[3-8]\b')
put('span concordance at span sites', sum(1 for c in b2 if SITE.search(c[4])))
put('span residual with concordance', F['span residual'] + F['span concordance at span sites'])
tree = git('ls-tree', '--name-only', '260917c14', P + '06-theory/manuscript/chapter_08/').split()
put('span section lines', sum(len(git('show', f'260917c14:{f}').splitlines()) for f in tree if re.match(r'08\.(199|20[0-4])-', f.rsplit('/', 1)[1])))
put('span residual per 1000 section lines', round(1000 * F['span residual'] / F['span section lines'], 1))
put('span residual with concordance per 1000 section lines', round(1000 * F['span residual with concordance'] / F['span section lines'], 1))
lb = re.search(r'\*\*Total ≥ (\d+)\.\*\*', I); put('span lower bound', int(lb.group(1)) if lb else -1)
# ---- compare ----
if '--print' in sys.argv:
    for k, v in F.items(): print(f'{k} = {v}')
st = t(SHEET) if SHEET.exists() else ''
if not st: fails.append(f'{SHEET.name} not found')
else:
    for k, v in F.items():
        m = re.search(re.escape(f'`{k} = ') + r'(-?[\d,]+(?:\.\d+)?)`', st)
        if not m: fails.append(f'`{k} = …` not stated'); continue
        if abs(float(m.group(1).replace(',', '')) - float(v)) > 1e-9: fails.append(f'{k}: sheet {m.group(1)} != recomputed {v}')
    for need in ('[V]', '[I]', 'series break', 'Q3', '2026-12-07T15:32:19Z', 'not like for like'):
        if need not in st: fails.append(f'sheet lacks "{need}"')
if not TOK: print('M1 token figures skipped: no --transcripts DIR given')
print('\n'.join(fails[:40]) + (f'\n… {len(fails) - 40} more' if len(fails) > 40 else '') if fails else 'M1-M6 PASS')
sys.exit(1 if fails else 0)
