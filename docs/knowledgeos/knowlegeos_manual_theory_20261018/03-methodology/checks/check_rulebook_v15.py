#!/usr/bin/env python3
"""Checks for the Rulebook v1.5 candidate (the Governance Engineer; the Principal's improvement directive, 2026-12-01).
Written before the revision (TDD): it must fail on the change-only draft and pass on the complete candidate.
Run: python3 -I 03-methodology/checks/check_rulebook_v15.py   (from the lane root)."""
import csv, re, sys, pathlib

LANE = pathlib.Path(__file__).resolve().parents[2]
M = LANE / '03-methodology'
V14, V15 = M / 'RULEBOOK-v1.4.md', M / 'RULEBOOK-v1.5-DRAFT.md'
MATRIX, INDEX, RECORD = M / 'RULEBOOK-v1.5-TRACEABILITY.tsv', M / 'WORKING-INSTRUCTIONS-IN-FORCE.md', M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'
DISPOSITIONS = {'retained', 'consolidated', 'modified', 'retired', 'rejected', 'unresolved', 'new'}
STATUS = {'in force (v1.4)', 'in force (instruction)', 'in force (provisional)', 'decided', 'proposed by v1.5', 'experiment (proposed)', 'direction (not a rule)', 'practice per commission', 'history', 'open'}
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

text = V15.read_text()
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
unmarked = [r['id'] for r in props if r.get('v15_location') and '[proposed]' not in rule_part]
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
missing = [r['id'] for r in live if r.get('anchor', '').strip() and line_of(r['anchor']) is None]
check('T12 every live row corresponds to text (anchor found)', not missing, ', '.join(missing[:6]))
unmarked = [r['id'] for r in live if r.get('status_in_v15') in ('proposed by v1.5', 'experiment (proposed)', 'open', 'in force (provisional)')
            and r.get('anchor') and line_of(r['anchor']) and not any(m in line_of(r['anchor']) for m in MARKS)]
check('T14 proposed / experimental / open / provisional rows are marked on their line', not unmarked, ', '.join(unmarked[:6]))
anchors = [re.sub(r'\s+', ' ', r['anchor']) for r in rows if r.get('anchor')]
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
expnot = [r['id'] for r in rows if r.get('status_in_v15') == 'experiment (proposed)' and r['id'] not in s13]
check('T18 every proposed experiment is listed in §13', not expnot, ', '.join(expnot))
check('T19 no unrecorded G1–G8 precondition', 'before the Principal authorises the start' not in text)
print(f'\n{len(fails)} failing' if fails else '\nall checks pass')
sys.exit(1 if fails else 0)
