#!/usr/bin/env python3
"""Checks for the Rulebook v1.5 candidate (the Governance Engineer; the Principal's improvement directive, 2026-12-01).
Written before the revision (TDD): it must fail on the change-only draft and pass on the complete candidate.
Run: python3 -I 03-methodology/checks/check_rulebook_v15.py   (from the lane root)."""
import csv, re, sys, pathlib

LANE = pathlib.Path(__file__).resolve().parents[2]
M = LANE / '03-methodology'
V14 = M / 'RULEBOOK-v1.4.md'
V15 = M / ('RULEBOOK-v1.5-DRAFT.md' if '--draft' in sys.argv else 'RULEBOOK-v1.5.md')  # approved text by default (approval 2026-12-01T22:57:21Z)
MATRIX, INDEX, RECORD = M / 'RULEBOOK-v1.5-TRACEABILITY.tsv', M / 'WORKING-INSTRUCTIONS-IN-FORCE.md', M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'
DISPOSITIONS = {'retained', 'consolidated', 'modified', 'retired', 'rejected', 'unresolved', 'new'}
STATUS = {'in force (v1.5)', 'experiment (approved)', 'in force (v1.4)', 'in force (instruction)', 'in force (provisional)', 'decided', 'proposed by v1.5', 'experiment (proposed)', 'direction (not a rule)', 'practice per commission', 'history', 'open'}
CONCERNS = {'source reconstruction', 'coverage', 'integration', 'fidelity', 'derivation', 'verification',
            'research governance', 'operational coordination', 'measurement', 'theory architecture'}
DEP_CLASSES = {'normative', 'procedural', 'tooling', 'template', 'record', 'informational'}
fails = []
def check(name, ok, detail=''):
    print(('PASS ' if ok else 'FAIL ') + name + (f' — {detail}' if detail and not ok else ''))
    if not ok: fails.append(name)

def v14_items():
    ids, sec, n = [], None, {}
    for l in V14.read_text().split('\n'):
        m = re.match(r'^(##+) (\d+[a-d]?)\.', l)
        if m: sec = m.group(2); n[sec] = 0; continue
        if sec and (re.match(r'^(- |\d+\. )', l) or re.match(r'^ {2,3}(- |\d+\. )', l)):
            n[sec] += 1; ids.append(f'v1.4 §{sec}.{n[sec]}')
    return ['v1.4 §1.Q', 'v1.4 §1.T', 'v1.4 §1.W', 'v1.4 §1.P'] + ids

def index_ids():
    return re.findall(r'^\| ([A-Z]+-?[A-Z]?\d*|D-30|E-P|O-2) \|', INDEX.read_text(), re.M)

text = V15.read_text() if V15.exists() else ''
rule_part = text.split('# Part 2')[0]
# T1 self-contained
bad = [p for p in ['as v1.4', 'As v1.4', 'Unchanged from v1.4', 'unchanged from v1.4'] if p in rule_part]
check('T1 rulebook part is self-contained (no "as v1.4" references)', not bad, ', '.join(bad))
# T6 stable numbering
heads = set(re.findall(r'^##+ (\d+[a-d]?)\.', rule_part, re.M))
need = {'0', '1', '2', '3', '4', '5', '6', '7', '10', '12', '12b', '12c', '12d', '13'}
check('T6 v1.4 section numbers kept, plus §0 and §13', need <= heads, str(sorted(need - heads)))
# matrix
rows = []
if MATRIX.exists():
    rows = list(csv.DictReader(MATRIX.open(), delimiter='\t'))
check('T2a traceability matrix exists', bool(rows))
ids = {r['id'] for r in rows}
miss14 = [i for i in v14_items() if i not in ids]
check('T2 every v1.4 rule item has a row', not miss14, f'{len(miss14)} missing, e.g. {miss14[:3]}')
missix = [i for i in index_ids() if i not in ids]
check('T3 every working instruction has a row', not missix, ', '.join(missix))
badd = [r['id'] for r in rows if r.get('disposition') not in DISPOSITIONS]
check('T5 every disposition from the allowed set', not badd, ', '.join(badd[:5]))
bads = [r['id'] for r in rows if r.get('status_in_v15') not in STATUS]
check('T7a every row has a decision status', not bads, ', '.join(bads[:5]))
heads_rec = set(re.findall(r'^## Addendum (\d{4}-\d\d-\d\dT[\d:]+Z)', RECORD.read_text(), re.M))
nobasis, badts = [], []
for r in rows:
    if r.get('disposition') in {'modified', 'consolidated', 'retired', 'rejected', 'new'}:
        b = r.get('basis', '').strip()
        if not b: nobasis.append(r['id'])
        for ts in re.findall(r'20\d\d-\d\d-\d\dT\d\d:\d\d(?::\d\d)?Z', b):
            if ts not in heads_rec: badts.append(f"{r['id']}:{ts}")
check('T7b every change has a basis', not nobasis, ', '.join(nobasis[:5]))
check('T4 every cited decision timestamp exists in the record', not badts, ', '.join(badts[:5]))
# decided status must cite a timestamp
und = [r['id'] for r in rows if r.get('status_in_v15') == 'decided' and not re.search(r'T\d\d:\d\d', r.get('basis', ''))]
check('T7c "decided" rows cite a decision-record entry', not und, ', '.join(und[:5]))
badc = [r['id'] for r in rows if r.get('disposition') not in {'retired', 'rejected'} and (r.get('concern') not in CONCERNS or not r.get('responsibility', '').strip())]
check('T8 every live rule has one primary concern and a responsibility', not badc, ', '.join(badc[:5]))
# T9 dependencies
arts = set(re.findall(r'`([A-Za-z0-9_./-]+\.(?:md|py|tsv|txt))`', rule_part))
dep = {}
for m in re.finditer(r'^\| `([^`]+)` \| ([a-z]+) \|', text, re.M):
    dep[m.group(1)] = m.group(2)
nodep = sorted(a for a in arts if a not in dep)
check('T9 every artifact the rules name is classified', not nodep, ', '.join(nodep[:6]))
badcls = sorted(a for a, c in dep.items() if c not in DEP_CLASSES)
check('T9b dependency classes from the allowed set', not badcls, ', '.join(badcls))
# T10 proposed changes are marked in the rule text
props = [r for r in rows if r.get('status_in_v15') == 'proposed by v1.5']
unmarked = [r['id'] for r in props if r.get('v15_location') and '[proposed' not in rule_part]
check('T10 proposed rules are visibly marked [proposed] in the text', not unmarked or '[proposed]' in rule_part, ', '.join(unmarked[:5]))

# T11 retained v1.4 items keep their wording (normalised; history parentheses noted in the matrix may differ)
def v14_texts():
    out, sec, n = {}, None, {}
    for l in V14.read_text().split('\n'):
        m = re.match(r'^(##+) (\d+[a-d]?)\.', l)
        if m: sec = m.group(2); n[sec] = 0; continue
        if sec and (re.match(r'^(- |\d+\. )', l) or re.match(r'^ {2,3}(- |\d+\. )', l)):
            n[sec] += 1; out[f'v1.4 §{sec}.{n[sec]}'] = l
    return out
def norm(t):
    t = re.sub(r'^\s*(- |\d+\. )', '', t)
    t = re.sub(r'\*\(Evidence:.*?\)\*|\(tool extension, tested first on .*?\)', '', t)
    return re.sub(r'\s+', ' ', t).strip()
body = re.sub(r'\s+', ' ', text)
v14t = v14_texts()
lost = []
for r in rows:
    if r['disposition'] == 'retained' and r['id'] in v14t:
        frag = norm(v14t[r['id']])[:120]
        if frag and frag not in body: lost.append(r['id'])
check('T11 retained v1.4 items keep their wording', not lost, ', '.join(lost))

# ---- Corrective round (independent review F-01..F-23); written before the corrections ----
lines = text.split('\n')
MARKS = ('[proposed', '[experiment', '[open', 'in force provisionally', '(direction, not a rule')
def line_of(anchor):
    a = re.sub(r'\s+', ' ', anchor)
    for l in lines:
        if a and a in re.sub(r'\s+', ' ', l): return l
    return None
live = [r for r in rows if r.get('v15_location', '—') not in ('—', '')]
noanchor = [r['id'] for r in live if not r.get('anchor', '').strip()]
check('T12a every live row names an anchor phrase', not noanchor, ', '.join(noanchor[:6]))
missing = [r['id'] for r in live for a in r.get('anchor', '').split(' || ') if a.strip() and line_of(a) is None]
check('T12 every live row corresponds to text (anchor found)', not missing, ', '.join(missing[:6]))
unmarked = [r['id'] for r in live if r.get('status_in_v15') in ('proposed by v1.5', 'experiment (proposed)', 'experiment (approved)', 'open', 'in force (provisional)')
            and r.get('anchor') and line_of(r['anchor'].split(' || ')[0]) and not any(m in line_of(r['anchor'].split(' || ')[0]) for m in MARKS)]
check('T14 proposed / experimental / open / provisional rows are marked on their line', not unmarked, ', '.join(unmarked[:6]))
anchors = [re.sub(r'\s+', ' ', a) for r in rows if r.get('anchor') for a in r['anchor'].split(' || ') if a.strip()]
untraced = [l.strip()[:60] for l in lines if any(m in l for m in MARKS[:3]) and not any(a in re.sub(r'\s+', ' ', l) for a in anchors)]
check('T13 every status-marked line is traced by a matrix row', not untraced, ' | '.join(untraced[:4]))
REQUIRED = {'W6': 'waiting', 'W9': 'rework', 'K10': 'project-rule', 'K11': 'per finding', 'K3': 'block summar',
            'K1': 'before reviewers start', 'W1': 'tool failure', 'X1': 'fixed taxonomy'}
byid = {r['id']: r for r in rows}
lost = [k for k, w in REQUIRED.items() if w.lower() not in text.lower() and w.lower() not in byid.get(k, {}).get('dropped', '').lower()]
check('T15 instruction details kept in the text or dispositioned in the matrix', not lost, ', '.join(lost))
badret = [r['id'] for r in rows if r.get('disposition') == 'retired' and not re.search(r'proposed retirement|retired by decision \d{4}-', r.get('basis', ''))]
check('T16 every retirement is a proposed retirement or cites a retiring decision', not badret, ', '.join(badret))
check('T17 D-30 is a direction, not a rule', byid.get('D-30', {}).get('status_in_v15') == 'direction (not a rule)')
s13 = text.split('## 13.')[1].split('## 14.')[0] if '## 13.' in text else ''
expnot = [r['id'] for r in rows if r.get('status_in_v15') in ('experiment (proposed)', 'experiment (approved)') and r['id'] not in s13]
check('T18 every proposed experiment is listed in §13', not expnot, ', '.join(expnot))
check('T19 no unrecorded G1–G8 precondition', 'before the Principal authorises the start' not in text)

# ---- Final round (re-review N-1..N-8, semantic review S-01..S-20); written before the corrections ----
INFORCE = {'in force (v1.5)', 'in force (v1.4)', 'in force (instruction)', 'decided', 'practice per commission'}
NONFORCE = {'proposed by v1.5', 'experiment (proposed)', 'open'}
def segment(anchor):
    l = line_of(anchor)
    if l is None: return None
    a = re.sub(r'\s+', ' ', anchor); L = re.sub(r'\s+', ' ', l)
    i = L.find(a)
    starts = [m.end() for m in re.finditer(r'(?<!\d)\. |; ', L[:i])]
    st = starts[-1] if starts else 0
    m = re.search(r'(?<!\d)\. |; ', L[i + len(a):])
    en = i + len(a) + (m.start() if m else len(L) - i - len(a))
    return L[st:en]
mis = []
for r in live:
    seg = segment(r['anchor'].split(' || ')[0]) if r.get('anchor') else None
    if seg is None: continue
    marked = any(m in seg for m in MARKS[:3])
    if r['status_in_v15'] in INFORCE and any(m in seg for m in ('[proposed', '[open')): mis.append(r['id'] + ':in-force row, marked text')
    if r['status_in_v15'] in NONFORCE and not marked and not any(m in line_of(r['anchor'].split(' || ')[0]) for m in MARKS[:3]): mis.append(r['id'] + ':proposed row, unmarked text')
check('T20 matrix status agrees with the text mark, both directions (sentence level)', not mis, ', '.join(mis[:6]))
FILES = {f.name for d in [M, LANE / '06-theory/manuscript/review', LANE / '06-theory'] for f in d.rglob('*.md')}
weak = []
for r in rows:
    if r.get('disposition') in ('new', 'modified', 'consolidated', 'retired') or r.get('status_in_v15') in NONFORCE:
        b = r.get('basis', '')
        ok = re.search(r'\d{4}-\d\d-\d\dT\d\d:\d\d', b) or any(f in b for f in FILES) or re.search(r'\b(F|S|N|L|C|D|W|INT)-\d+\b', b) or re.search(r'\b(W|A|K)\d+\b', b) or 'as practised' in b or 'v1.4' in b
        if not ok or re.search(r'directive 2026-\d\d-\d\d(?!T)', b): weak.append(r['id'])
check('T21 every change cites a checkable basis (record entry, file, finding or instruction)', not weak, ', '.join(weak[:8]))
body_lines = [l for l in lines if l.strip() and not l.lstrip().startswith(('|', '#', '>', '---')) and not re.match(r'^\s*\*\(', l)]
untr = [l.strip()[:50] for l in body_lines if not any(a in re.sub(r'\s+', ' ', l) for a in anchors)]
check('T22 every rule-bearing line is traced by a matrix anchor', not untr, ' | '.join(untr[:4]))
check('T23 no homonyms: the open question is not called R1; no "condition R3"', 'R1, reconstruction' not in text and 'condition R3' not in text)
check('T24 X-1 has no unexecutable threshold', 'variation seen so far' not in text)
tool = (LANE / 'tmp/tools/qualifier_check.py').read_text()
ext = ['on condition', 'not shown', 'not adopted', 'Int step']
seg4 = text.split('Qualifiers travel with the claim')[1].split('\n')[0] if 'Qualifiers travel with the claim' in text else ''
check('T25 qualifier set: decided K12 members plus the tool\'s extras marked as a proposed extension',
      all(q in seg4 for q in ['only', 'in form', 'in direction', 'in part', 'conditionally']) and all(e in tool for e in ext)
      and all(e in seg4 for e in ext) and 'extension' in seg4 and 'closed' not in seg4.split('extension')[0])
RIA = M / 'REVIEWER-INSTRUCTIONS-v1.5-AMENDMENTS.md'
ria = RIA.read_text() if RIA.exists() else ''
need = ['Part B', 'unhomed', 'checklist', 'X-3', 'home misapplied', 'carry', 'extraction']
check('T26 reviewer duties have a prepared home in the reviewer-instruction amendments', all(k in ria for k in need), ', '.join(k for k in need if k not in ria))
defs = ['**Settled**', '**Across**', '**Integrated**']
check('T27 key terms defined (settled, Across, integrated)', all(d in text for d in defs), ', '.join(d for d in defs if d not in text))
s6 = text.split('## 6.')[1].split('## 7.')[0] if '## 6.' in text else ''
s10 = text.split('## 10.')[1].split('## 12.')[0] if '## 10.' in text else ''
check('T28 "home misapplied" is a defect class in §6 and §10', 'home misapplied' in s6 and 'home misapplied' in s10)
check('T29 no false claims: §6 item shift stated; the matrix is not said to name principles', '§6 items shift' in text and 'the matrix names which' not in text)
check('T30 excluded items absent: no hard cap, no oversized-source window', 'the cap becomes hard' not in text and 'a single source above the cap is a window of its own' not in text)
check('T31 integration completeness is an open question', 'integration completeness' in text.lower())

# ---- Approved text (Gate 1, 2026-12-01T22:57:21Z); written before the approved text was produced ----
if '--draft' not in sys.argv:
    check('T33 approved text exists and is marked APPROVED', bool(re.search(r'\| Status \| \*\*APPROVED\*\*', text)))
    still = [r for r in rows if r.get('status_in_v15') == 'proposed by v1.5']
    check('T34 only the elements the approval left proposed are still proposed', {r['id'] for r in still} <= {'N-20', 'N-21'}, ', '.join(r['id'] for r in still))
    marked = [l for l in lines if '[proposed' in l]
    ok = all(any(a in re.sub(r'\s+', ' ', l) for r in still for a in r['anchor'].split(' || ')) for l in marked)
    check('T35 a [proposed] mark remains only on still-proposed elements', ok, ' | '.join(l.strip()[:50] for l in marked[:3]))
    check('T36 no draft legend left', 'CANDIDATE' not in text and 'becomes binding only when the Principal approves' not in text)
print(f'\n{len(fails)} failing' if fails else '\nall checks pass')
sys.exit(1 if fails else 0)
