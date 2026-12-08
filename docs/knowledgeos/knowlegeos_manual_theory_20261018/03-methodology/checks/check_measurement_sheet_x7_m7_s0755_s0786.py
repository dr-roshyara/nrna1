#!/usr/bin/env python3
"""The Governance Engineer's check of M7 on the X-7 measurement sheet of consolidation S0755-S0786, written before the sheet's M7 section,
for the v1.7 methodology fitness review (hold 2026-12-08T19:52:53Z; spec 20:00:25Z; mapping 20:05:59Z). M1-M6 keep their own check
(check_measurement_sheet_x7_s0755_s0786.py); this one reads only the section from "## M7." to the next "## " heading. Read-only. A pass
is evidence that the figures follow from the records by these rules and that the tables keep the agreed form, never of the quality,
necessity or value they are taken to bear on; those are [I] and the Principal's.

Boundary: commits whose committer time lies in [2026-12-07T15:52:20Z, 2026-12-08T19:53:11Z] (the consolidation's first commit ee01991cc
to the hold's record bfd9c3da7, both included); decision addenda whose heading time lies in it; transcript events timestamped in it. The
batch pass and settlement are excluded: they had not happened.

M7.1 activity [V], never productivity: commits touching the lane or .claude/sessions (a sessions-only commit counts only if a line it adds
     names "GE nrna1-" or "Professor"); each touched path in one category: book (lane 06-theory/ outside manuscript/review/), review
     (06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/), decisions (03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md),
     checks (03-methodology/checks/, 00-access/consolidations/S0755-S0786/), logs (.claude/sessions/), other (any other lane path).
     Names: `m7 commits`; per category c: `m7 c commits`, `m7 c lines added`, `m7 c lines removed` (git numstat). No ratio is stated.
M7.2 time [V], needs --transcripts DIR (never committed; else skipped): roles ge (c865d76e main), professor (8c6c85b1 main), agents
     (c865d76e*/subagents/*.jsonl; the Professor session has none). Per file, user/assistant events in the boundary, by time; each gap
     between consecutive events goes to one kind, fixed here before any data is read: an AskUserQuestion call to its result is
     principal wait; any other tool call to its result is tool; else a gap of 300 s or less is active (directly recorded); else a gap
     ending in a new user input (a string message) is waiting; else unattributed. Names, hours to one decimal: `m7 r active h`,
     `m7 r tool h`, `m7 r waiting h`, `m7 r unattributed h` for r in ge, professor, agents; `m7 principal wait h` (ge only);
     `m7 principal questions` (AskUserQuestion calls by ge in the boundary). No gap over 300 s is called active.
     Night split (decision 2026-12-08T20:13:18Z; added after the check's approval, nothing reclassified): the part of each wait, principal
     wait and waiting, that falls between 22:00 and 06:00 UTC, reported beside its total: `m7 principal wait night h`, `m7 r waiting night h`.
M7.3 decisions: `m7 decisions` = addenda in the boundary; a table "| Decision |" with one row per addendum heading time and no other;
     columns Kind (GE [I]), Kind (verifier [I]), Default rule existed (GE [I]), Default rule existed (verifier [I]); kinds: authority,
     substantive, acceptance, procedural, own-error correction; default: yes, no; verifier cells may also be "not established".
M7.4 rounds: `m7 verifier documents part N` for N 1-6 and `m7 verifier documents part 6 fixes` (VERIFIER-REPORT/-SUPPLEMENT files of the
     review folder); a table "| Round |" whose Record cells cite addendum times; every addendum in the boundary containing "sent back"
     is cited; causes: context capacity, time, tool or access failure, unclear commission or scope, deliberate exclusion, GE error,
     editor error, defect found; verifier cells may also be "not established".
M7.5 controls (Rulebook §0 as written, 20:05:59Z): a table "| Control |"; Origin "RB §x" (a heading of RULEBOOK-v1.7.md) or an addendum
     time of the decision record; Kind "Rulebook requirement" iff origin RB, "Principal-authorised procedural control" iff an addendum;
     Principle (Rulebook) for RB rows: "P<n> (§0: <quote>)" with the quote inside §0's [P<n>] bullet, or "not assigned [U]"; for addendum
     rows "—"; Concern (Rulebook): for RB rows a concern of §0's table whose Sections cell names §x, or "—"; Second principle: "—" or
     "dependency: <named dependency>; <justification>"; GE reading [I] and Verifier [I] cells non-empty; First catches: finding IDs of M7.6.
M7.6 findings cross-reference, existing IDs only: a table "| Finding |"; the ID occurs in its Defined in file (lane path); First and Later
     controls are Control names of M7.5 ("—" allowed for Later); Class: conceptual, wording, formatting, citation, process; Outcome:
     confirmed, false alarm, unresolved, carried, not established; Correction "—" or a commit git knows.
M7.7 open items at the hold: a list of at least one bullet, each citing a record path or an addendum time.
M7.8 limits name: documented control contribution; not established; unattributed; transcripts; the earlier transcript; no book or corpus
     text; 2–3 hours.
M7.9 no book text: no run of 8 words of the M7 section occurs in a book file (06-theory/*.md, 06-theory/manuscript/chapter_*/*.md).
M7.10 tokens by phase (decision 2026-12-08T06:18:44Z item 1, merged into this M7 by 2026-12-08T20:15:30Z) [V], needs --transcripts: weights
     as M1 (input x1, cache writes x1.25, cache reads x0.1, output x5), millions to one decimal; assistant messages deduplicated by message
     id; the lane's sessions, main and subagents: the Professor sessions of check_measurement_sheet_x7_s0755_s0786.py (PROF) and the GE
     session c865d76e; each message goes to the phase in which its timestamp falls, phases starting at the committer time of: review
     e307b3ab1 (C210's settlement), integration 212898fba (dispatch), proposal 940783f25 (integration report), part 1 669e2fc43, part 2
     9a51e4a49, part 3 a38c216d8, part 4 4954766d5, part 5 8a6cfd7bb, part 6 006a98284 (each Part's commission; its fix rounds inside it),
     ending at the hold bfd9c3da7. Phases overlap in the work from Part 4 on; attribution is by time, a limit the sheet states. Names:
     `m7 tokens M <phase>` (review, integration, proposal, part 1 ... part 6) and `m7 tokens M total`.
Correction before the sheet (GE, 2026-12-08, after the merge): M7.2's professor role named only 8c6c85b1; the Professor session 535741d4
     (in PROF) was also active in the boundary. The professor role is now every PROF main file, agents every subagent file of PROF and the
     GE session. Disclosed to the Principal.
Corrections after the first run on the sheet (GE, 2026-12-08, disclosed to the Principal; no rule of a measure changed):
     (a) the figure-name pattern admitted lower case only, so M7.10's own names (`m7 tokens M ...`) could never be read; it now admits
     upper case. (b) M7.9 compared code spans too: the book's change logs cite the same review paths, so a path matched as "book text";
     M7.9 now drops backtick code spans (paths, commits, figure names) before comparing; the prose is compared as before. (c) --final did
     not reach M7.6's verifier column; it now does. (d) After 20:25:35Z the controls table gained two assignment-basis columns
     (explicit, interpretation, unassigned); --final now fails on any "pending" cell of a control row.
M7.11 role by phase (decision 2026-12-08T21:07:01Z) [V, derived], needs --transcripts: M7.2's rule applied per role and phase; active and
     tool hours apart (disjoint by construction: each gap has exactly one kind); agents split by their first message into verifier,
     integration, reader, other; phases as M7.10 (a gap before review's start counts as 'before review'). Names `m7 split <role> <phase>
     <active|tool> h` (two decimals, non-zero only), `m7 split active total h`, `m7 split tool total h`; each role's split must sum to
     its M7.2 figure exactly. Derived from event timestamps, never a time sheet; what a role did inside an interval is not recorded.
--print: print every recomputed figure as `name = value`.
--final: no verifier cell reads "pending" (allowed before the independent verifier has classified).
Usage: python3 -I 03-methodology/checks/check_measurement_sheet_x7_m7_s0755_s0786.py [--transcripts DIR] [--print] [--final]"""
import collections, json, pathlib, re, subprocess, sys
from datetime import datetime, timezone
L = pathlib.Path(__file__).resolve().parents[2]; REPO = L.parents[2]; P = 'docs/knowledgeos/knowlegeos_manual_theory_20261018/'
M = L / '03-methodology'; REV = L / '06-theory/manuscript/review/CONSOLIDATION-S0755-S0786'
SHEET = M / 'MEASUREMENT-SHEET-X7-S0755-S0786-20261208.md'; DREC = M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'; RB = M / 'RULEBOOK-v1.7.md'
T0, T1 = '2026-12-07T15:52:20Z', '2026-12-08T19:53:11Z'
def ts(s): return datetime.fromisoformat(s.replace('Z', '+00:00')).astimezone(timezone.utc)
A, B = ts(T0), ts(T1)
def git(*a): return subprocess.run(['git', *a], cwd=REPO, capture_output=True, text=True).stdout
FINAL = '--final' in sys.argv; R = []
def ck(n, bad, lab): R.append((n, not bad, lab + ('' if not bad else f' ({str(bad)[:300]})')))
sheet = SHEET.read_text(encoding='utf-8') if SHEET.exists() else ''
m = re.search(r'^## M7\..*?(?=^## (?!M7)|\Z)', sheet, re.M | re.S); sec = m.group(0) if m else ''
vals = {k.strip(): v.replace(',', '') for k, v in re.findall(r'`(m7 [A-Za-z0-9 ]+?) = ([0-9][0-9.,]*)`', sec)}
def want(exp, tol=0.0):
    if '--print' in sys.argv:
        for k, v in exp.items(): print(f'`{k} = {v}`')
    bad = []
    for k, v in exp.items():
        if k not in vals: bad.append(f'{k} missing')
        elif abs(float(vals[k]) - v) > tol: bad.append(f'{k} = {vals[k]}, recomputed {v}')
    return bad
def table(head):
    lines = sec.splitlines()
    i = next((k for k, l in enumerate(lines) if l.startswith('| ' + head + ' |')), None)
    if i is None: return None, []
    hdr = [c.strip() for c in lines[i].strip().strip('|').split('|')]; out = []
    for l in lines[i + 2:]:
        if not l.startswith('|'): break
        out.append(dict(zip(hdr, [c.strip() for c in l.strip().strip('|').split('|')])))
    return hdr, out
# M7.1
cats = {k: [0, 0, 0] for k in ('book', 'review', 'decisions', 'checks', 'logs', 'other')}
def cat(p):
    if p.startswith('.claude/sessions/'): return 'logs'
    if not p.startswith(P): return None
    q = p[len(P):]
    if q.startswith('06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/'): return 'review'
    if q.startswith('06-theory/') and not q.startswith('06-theory/manuscript/review/'): return 'book'
    if q == '03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md': return 'decisions'
    if q.startswith(('03-methodology/checks/', '00-access/consolidations/S0755-S0786/')): return 'checks'
    return 'other'
ncom = 0
for blk in git('log', '--format=@@%H %cI', '--numstat', '--since=2026-12-07T15:00:00Z', '--until=2026-12-08T20:30:00Z', '--', P, '.claude/sessions').split('@@')[1:]:
    head, *lines = blk.strip().splitlines(); h, t = head.split()
    if not A <= ts(t) <= B: continue
    rows = [l.split('\t') for l in lines if l.count('\t') == 2]
    cs = {r[2]: cat(r[2]) for r in rows}
    if not any(c and c != 'logs' for c in cs.values()):
        added = ''.join(l[1:] for l in git('show', '--format=', h, '--', '.claude/sessions').splitlines() if l.startswith('+'))
        if not re.search(r'GE nrna1-|Professor', added): continue
    ncom += 1; seen = set()
    for a, d, p in rows:
        c = cs[p]
        if not c: continue
        if c not in seen: cats[c][0] += 1; seen.add(c)
        cats[c][1] += int(a) if a.isdigit() else 0; cats[c][2] += int(d) if d.isdigit() else 0
exp = {'m7 commits': ncom}
for c, (n, a, d) in cats.items(): exp.update({f'm7 {c} commits': n, f'm7 {c} lines added': a, f'm7 {c} lines removed': d})
ck('M7.0', [] if sec else ['no M7 section'], 'section present')
ck('M7.1a', want(exp), 'activity figures')
ck('M7.1b', [w for w in ('ratio of', 'productivity =') if w in sec.lower()], 'no productivity ratio')
# M7.2
if '--transcripts' in sys.argv:
    root = pathlib.Path(sys.argv[sys.argv.index('--transcripts') + 1])
    def night(s, e):
        from datetime import timedelta
        h, d = 0.0, s.replace(hour=0, minute=0, second=0, microsecond=0) - timedelta(days=1)
        while d < e:
            lo, hi = d + timedelta(hours=22), d + timedelta(hours=30)
            h += max(0.0, (min(e, hi) - max(s, lo)).total_seconds()) / 3600
            d += timedelta(days=1)
        return h
    def kinds(files):
        k = dict(active=0.0, tool=0.0, waiting=0.0, unattributed=0.0, pw=0.0, q=0, pwn=0.0, wn=0.0)
        for f in files:
            ev, names = [], {}
            for l in open(f, encoding='utf-8'):
                try: j = json.loads(l)
                except Exception: continue
                if j.get('type') not in ('user', 'assistant') or not j.get('timestamp'): continue
                t = ts(j['timestamp'])
                if not A <= t <= B: continue
                c = (j.get('message') or {}).get('content'); uses, res = [], []
                if isinstance(c, list):
                    for x in c:
                        if not isinstance(x, dict): continue
                        if x.get('type') == 'tool_use': uses.append(x.get('id')); names[x.get('id')] = x.get('name')
                        if x.get('type') == 'tool_result': res.append(x.get('tool_use_id'))
                ev.append((t, j['type'], uses, res, isinstance(c, str)))
            ev.sort(key=lambda e: e[0])
            k['q'] += sum(1 for e in ev for u in e[2] if names.get(u) == 'AskUserQuestion')
            for a, b in zip(ev, ev[1:]):
                g = (b[0] - a[0]).total_seconds() / 3600
                hit = [u for u in a[2] if u in b[3]]
                if hit and names.get(hit[0]) == 'AskUserQuestion': k['pw'] += g; k['pwn'] += night(a[0], b[0])
                elif hit: k['tool'] += g
                elif g * 3600 <= 300: k['active'] += g
                elif b[1] == 'user' and b[4]: k['waiting'] += g; k['wn'] += night(a[0], b[0])
                else: k['unattributed'] += g
        return k
    PROF = ['98919b3e', '7a34d6e9', 'fd784931', 'd4cf1f4e', '695245ca', 'dd52a9cb', '535741d4', '8c6c85b1']
    roles = {'ge': sorted(root.glob('c865d76e*.jsonl')), 'professor': sorted(f for s in PROF for f in root.glob(s + '*.jsonl')),
             'agents': sorted(f for s in PROF + ['c865d76e'] for f in root.glob(s + '*/subagents/*.jsonl'))}
    e2 = {}
    for r, fs in roles.items():
        k = kinds(fs)
        for x in ('active', 'tool', 'waiting', 'unattributed'): e2[f'm7 {r} {x} h'] = round(k[x], 1)
        e2[f'm7 {r} waiting night h'] = round(k['wn'], 1)
        if r == 'ge': e2['m7 principal wait h'] = round(k['pw'], 1); e2['m7 principal wait night h'] = round(k['pwn'], 1); qn = k['q']
    bad = want(e2, 0.05) + want({'m7 principal questions': qn})
    ck('M7.2', bad if roles['ge'] and roles['professor'] else ['transcripts not found'], 'time figures')
    PH = [('review', 'e307b3ab1'), ('integration', '212898fba'), ('proposal', '940783f25'), ('part 1', '669e2fc43'), ('part 2', '9a51e4a49'),
          ('part 3', 'a38c216d8'), ('part 4', '4954766d5'), ('part 5', '8a6cfd7bb'), ('part 6', '006a98284'), ('end', 'bfd9c3da7')]
    pt = [(n, ts(git('log', '-1', '--format=%cI', h).strip())) for n, h in PH]
    tok, seen = {n: 0.0 for n, _ in pt[:-1]}, set()
    for f in roles['ge'] + roles['professor'] + roles['agents']:
        for l in open(f, encoding='utf-8'):
            if '"usage"' not in l: continue
            try: j = json.loads(l)
            except Exception: continue
            if j.get('type') != 'assistant' or not j.get('timestamp'): continue
            msg = j.get('message') or {}; u = msg.get('usage') or {}; mid = msg.get('id')
            if not u or mid in seen: continue
            t = ts(j['timestamp'])
            ph = next((pt[i][0] for i in range(len(pt) - 1) if pt[i][1] <= t < pt[i + 1][1]), None)
            if not ph: continue
            seen.add(mid)
            tok[ph] += (u.get('input_tokens', 0) + 1.25 * u.get('cache_creation_input_tokens', 0) + 0.1 * u.get('cache_read_input_tokens', 0)
                        + 5 * u.get('output_tokens', 0)) / 1e6
    e10 = {f'm7 tokens M {n}': round(v, 1) for n, v in tok.items()}; e10['m7 tokens M total'] = round(sum(tok.values()), 1)
    ck('M7.10', want(e10, 0.05), 'tokens by phase')
    # M7.11 (decision 2026-12-08T21:07:01Z): the M7.2 rule, split by role and phase; derived, not a time sheet
    def agentrole(f):
        for l in open(f, encoding='utf-8'):
            try: j = json.loads(l)
            except Exception: continue
            if j.get('type') == 'user':
                cc = (j.get('message') or {}).get('content')
                s = (cc if isinstance(cc, str) else ' '.join(x.get('text', '') for x in cc if isinstance(x, dict)))[:3000].upper()
                if 'VERIFIER' in s or ('VERIFY' in s and 'PART' in s): return 'verifier'
                if 'INTEGRATION' in s: return 'integration'
                if re.search(r'READER [A-Z]|COMMISSION-[A-Z]|REPORT-[A-Z]', s): return 'reader'
                return 'other'
        return 'other'
    split = collections.defaultdict(float); tot = collections.defaultdict(float)
    for r, fs in roles.items():
        for f in fs:
            rr = agentrole(f) if r == 'agents' else r
            ev, names = [], {}
            for l in open(f, encoding='utf-8'):
                try: j = json.loads(l)
                except Exception: continue
                if j.get('type') not in ('user', 'assistant') or not j.get('timestamp'): continue
                t = ts(j['timestamp'])
                if not A <= t <= B: continue
                c = (j.get('message') or {}).get('content'); uses, res = [], []
                if isinstance(c, list):
                    for x in c:
                        if not isinstance(x, dict): continue
                        if x.get('type') == 'tool_use': uses.append(x.get('id')); names[x.get('id')] = x.get('name')
                        if x.get('type') == 'tool_result': res.append(x.get('tool_use_id'))
                ev.append((t, uses, res))
            ev.sort(key=lambda e: e[0])
            for a, b in zip(ev, ev[1:]):
                g = (b[0] - a[0]).total_seconds() / 3600; hit = [u for u in a[1] if u in b[2]]
                ph = next((pt[i][0] for i in range(len(pt) - 1) if pt[i][1] <= a[0] < pt[i + 1][1]), 'before review')
                if hit and names.get(hit[0]) == 'AskUserQuestion': continue
                kk = 'tool' if hit else ('active' if g * 3600 <= 300 else None)
                if kk: split[(rr, ph, kk)] += g; tot[(r, kk)] += g
    e11 = {f'm7 split {rr} {ph} {kk} h': round(v, 2) for (rr, ph, kk), v in split.items() if round(v, 2) > 0}
    e11['m7 split active total h'] = round(sum(v for (_, _, kk), v in split.items() if kk == 'active'), 2)
    e11['m7 split tool total h'] = round(sum(v for (_, _, kk), v in split.items() if kk == 'tool'), 2)
    named = {k for k in vals if k.startswith('m7 split ')}
    b11 = want(e11, 0.005) + [f'{k} not recomputed' for k in named - set(e11)]
    b11 += [f'{r} {kk}: split {tot[(r, kk)]:.4f} != M7.2' for r in roles for kk in ('active', 'tool')
            if abs(tot[(r, kk)] - kinds(roles[r])[kk]) > 1e-6]
    ck('M7.11', b11, 'role-by-phase split (derived), reconciled with M7.2')
else:
    print('SKIP M7.2 time figures: no --transcripts DIR given')
# M7.3
drec = DREC.read_text(encoding='utf-8')
add = {t: body for t, body in re.findall(r'^## Addendum (\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ)(.*?)(?=^## |\Z)', drec, re.M | re.S) if A <= ts(t) <= B}
KIND = {'authority', 'substantive', 'acceptance', 'procedural', 'own-error correction'}
def vok(v, allowed): return v in allowed or v == 'not established' or (v == 'pending' and not FINAL)
hdr, rows = table('Decision'); b3 = want({'m7 decisions': len(add)})
if hdr is None: b3.append('no Decision table')
else:
    got = [r['Decision'] for r in rows]
    b3 += [f'rows {sorted(set(got) ^ set(add))}'] if sorted(got) != sorted(add) else []
    for r in rows:
        c = list(r.values())
        if len(c) < 5 or c[1] not in KIND or not vok(c[2], KIND) or c[3] not in ('yes', 'no') or not vok(c[4], {'yes', 'no'}): b3.append(r['Decision'])
ck('M7.3', b3, 'decisions table')
# M7.4
vd = lambda pat: len([f for f in REV.glob('VERIFIER-*.md') if re.fullmatch(pat, f.name)])
e4 = {f'm7 verifier documents part {n}': vd(rf'VERIFIER-(REPORT|SUPPLEMENT(-\d)?)-PART-{n}\.md') for n in range(1, 7)}
e4['m7 verifier documents part 6 fixes'] = vd(r'VERIFIER-(REPORT|SUPPLEMENT(-\d)?)-PART-6-FIXES\.md')
CAUSE = {'context capacity', 'time', 'tool or access failure', 'unclear commission or scope', 'deliberate exclusion', 'GE error', 'editor error', 'defect found'}
hdr, rows = table('Round'); b4 = want(e4)
if hdr is None: b4.append('no Round table')
else:
    cited = {t for r in rows for t in re.findall(r'\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ', r.get('Record', ''))}
    b4 += [f'not cited {t}' for t, body in add.items() if 'sent back' in body and t not in cited]
    b4 += [f'cites {t}' for t in cited if t not in add]
    for r in rows:
        c = list(r.values())
        if len(c) < 5 or c[3] not in CAUSE or not vok(c[4], CAUSE): b4.append(r['Round'])
ck('M7.4', b4, 'rounds')
# M7.5
rb = RB.read_text(encoding='utf-8'); heads = set(re.findall(r'^#{2,3} (\d+[a-z]?)\.', rb, re.M))
p0 = {n: t for n, t in re.findall(r'^- \*\*\[P(\d)\] (.*)$', rb, re.M)}
conc = [(c.strip(), s) for c, _, s in re.findall(r'^\| ([A-Z][a-z]+(?: [a-z]+)?) \| ([^|]+) \| ([^|]+) \|$', rb, re.M) if '§' in s]
alltimes = set(re.findall(r'^## Addendum (\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ)', drec, re.M))
hdr, rows = table('Control'); b5 = []; controls = set()
if hdr is None: b5.append('no Control table')
else:
    for r in rows:
        c = list(r.values()); n = c[0]; controls.add(n)
        if len(c) < 10: b5.append(f'{n}: columns'); continue
        o, kind, pr, cn, sp, gi, vi = c[1:8]
        mo = re.fullmatch(r'RB §(\d+[a-z]?)(?:[.\d a-z()]*)', o); ta = o if o in alltimes else None
        if mo:
            if mo.group(1) not in heads: b5.append(f'{n}: no heading §{mo.group(1)}')
            if kind != 'Rulebook requirement': b5.append(f'{n}: kind')
            q = re.fullmatch(r'P(\d) \(§0: (.+)\)', pr)
            if not (pr == 'not assigned [U]' or (q and q.group(2) in p0.get(q.group(1), ''))): b5.append(f'{n}: principle')
            sec_ok = [cc for cc, s in conc if re.search(rf'§{mo.group(1)}(?![\d.])', s)]
            if not (cn == '—' or cn in sec_ok): b5.append(f'{n}: concern')
        elif ta:
            if kind != 'Principal-authorised procedural control': b5.append(f'{n}: kind')
            if pr != '—' or cn != '—': b5.append(f'{n}: principle/concern on a decision control')
        else: b5.append(f'{n}: origin')
        if not (sp == '—' or re.match(r'dependency: .+; .+', sp)): b5.append(f'{n}: second principle')
        if not gi or not vi or (FINAL and 'pending' in c): b5.append(f'{n}: readings')
ck('M7.5', b5 or ([] if rows else ['empty']), 'controls (Rulebook §0 as written)')
# M7.6
hdr, frows = table('Finding'); b6 = []; fids = set()
CLS = {'conceptual', 'wording', 'formatting', 'citation', 'process'}; OUT = {'confirmed', 'false alarm', 'unresolved', 'carried', 'not established'}
if hdr is None: b6.append('no Finding table')
else:
    for r in frows:
        c = list(r.values()); fid = c[0]; fids.add(fid)
        if len(c) < 7: b6.append(f'{fid}: columns'); continue
        path = L / c[1].strip('`')
        if not path.is_file() or fid not in path.read_text(encoding='utf-8'): b6.append(f'{fid}: not in {c[1]}')
        if c[2] not in controls: b6.append(f'{fid}: first control')
        if c[3] != '—' and any(x.strip() not in controls for x in c[3].split(';')): b6.append(f'{fid}: later controls')
        if c[4] not in CLS or c[5] not in OUT: b6.append(f'{fid}: class/outcome')
        if c[6] != '—' and not git('cat-file', '-t', c[6]).strip() == 'commit': b6.append(f'{fid}: correction')
        if FINAL and (len(c) < 8 or c[7] in ('', 'pending')): b6.append(f'{fid}: verifier reading')
if hdr is not None:
    _, crows = table('Control')
    for r in crows:
        fc = list(r.values())[8] if len(r) > 8 else ''
        b6 += [f'{r["Control"]}: {x}' for x in re.split(r';\s*', fc) if x and x != '—' and x not in fids]
ck('M7.6', b6 or ([] if frows else ['empty']), 'findings cross-reference')
# M7.7
m7 = re.search(r'^### M7\.7.*?(?=^### |\Z)', sec, re.M | re.S); bl = re.findall(r'^- (.+)$', m7.group(0) if m7 else '', re.M)
ck('M7.7', [b for b in bl if not re.search(r'`[^`]+\.(md|txt|tsv|py)`|\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ', b)] or ([] if bl else ['no item']), 'open items cite records')
# M7.8
m8 = re.search(r'^### M7\.8.*?(?=^### |\Z)', sec, re.M | re.S); t8 = m8.group(0) if m8 else ''
ck('M7.8', [p for p in ('documented control contribution', 'not established', 'unattributed', 'transcripts', 'earlier transcript',
                         'no book or corpus text', '2–3 hours') if p not in t8], 'limits')
# M7.9
def sh(t):
    w = re.findall(r'\w+', t.lower()); return {' '.join(w[i:i + 8]) for i in range(len(w) - 7)}
book = set()
for f in list((L / '06-theory').glob('*.md')) + list((L / '06-theory/manuscript').glob('chapter_*/*.md')): book |= sh(f.read_text(encoding='utf-8'))
ck('M7.9', sorted(sh(re.sub(r'`[^`]*`', ' ', sec)) & book)[:5] if sec else ['no section'], 'no book text')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
