#!/usr/bin/env python3
"""Structural and semantic checks of RULEBOOK-v1.6-DRAFT.md, its traceability matrix and its open-issues report.
Written before the draft (RED first), on the Principal's decision of 2026-12-02T20:35:44Z (drafting authorised;
not approval, synchronisation or activation). Run from anywhere. Exit 0 = all pass.
The checks test what the decision requires the draft to contain; they do not judge the draft's merit — that is
the independent review's task."""
import csv, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parents[1]
LANE = M.parent
REPO = LANE.parents[2]
D = M / 'RULEBOOK-v1.6-DRAFT.md'
TR = M / 'RULEBOOK-v1.6-TRACEABILITY.tsv'
OI = M / 'RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md'
V15 = M / 'RULEBOOK-v1.5.md'
DEC = '2026-12-02T20:35:44Z'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)

t = D.read_text(encoding='utf-8') if D.exists() else ''
v15 = V15.read_text(encoding='utf-8')
check('V1 draft, matrix and open-issues report exist', D.exists() and TR.exists() and OI.exists(),
      [p.name for p in (D, TR, OI) if not p.exists()])

# --- the boundary: a draft, v1.5 in force and untouched -------------------------------------------------------
status = next((l for l in t.splitlines() if l.startswith('| Status |')), '')
check('V2 status: DRAFT, not in force; v1.5 in force; drafting authorised by the decision; not approved or active',
      'DRAFT' in status and 'not in force' in status and 'RULEBOOK-v1.5.md' in status and DEC in status
      and 'not approved' in status and 'not activated' in status)
r = subprocess.run(['git', 'diff', '--quiet', 'HEAD', '--', str(V15)], cwd=M)
check('V3 RULEBOOK-v1.5.md unchanged (no diff against HEAD)', r.returncode == 0)
check('V4 applies only from a clean span boundary after approval and a separate activation; never mid-span',
      re.search(r'^\| Applies \|.*span boundary.*activation.*mid-span', t, re.M) is not None)

# --- every v1.5 line kept unless the matrix declares it changed (safeguards preserved) -------------------------
rows = list(csv.DictReader(open(TR, encoding='utf-8'), delimiter='\t')) if TR.exists() else []
declared = set()
for row in rows:
    for n in filter(None, (row.get('v15_lines') or '').split(';')):
        a, _, b = n.partition('-')
        declared.update(range(int(a), int(b or a) + 1))
draft_lines = set(t.splitlines())
lost = [i for i, l in enumerate(v15.splitlines(), 1) if l.strip() and l not in draft_lines and i not in declared]
check('V5 every non-empty v1.5 line is in the draft verbatim, or the matrix declares it changed with its RQ',
      t != '' and not lost, f'{len(lost)} undeclared: lines {lost[:12]}')
kept = [i for i in sorted(declared) if v15.splitlines()[i - 1] in draft_lines and v15.splitlines()[i - 1].strip()]
check('V6 a line declared changed is in fact changed (no false declarations)', not kept, kept[:12])

# --- accepted requirements present, at their homes ---------------------------------------------------------------
def section(head_re):
    m = re.search(head_re, t, re.M)
    if not m: return ''
    nxt = re.search(r'^#{2,3} ', t[m.end():], re.M)
    return t[m.start(): m.end() + (nxt.start() if nxt else len(t))]
HOME = {'RQ-01': [r'^## 6\. ', r'^## 13\. '], 'RQ-02': [r'^## 12\. '], 'RQ-04': [r'^## 2\. ', r'^## 12\. '],
        'RQ-05': [r'^### 12b\. ', r'^## 3\. '], 'RQ-06': [r'^## 4\. '], 'RQ-07': [r'^## 14\. '],
        'RQ-09': [r'^## 10\. '], 'RQ-10': [r'^## 2\. ', r'^## 6\. '], 'RQ-13': [r'^## 10\. ']}
miss = [f'{k} at {h}' for k, hs in HOME.items() for h in hs if f'(v1.6: {k})' not in section(h)]
check('V7 every accepted binding requirement is marked "(v1.6: RQ-nn)" at each of its v1.5 homes', t != '' and not miss, miss)

# --- RQ-01: two separate controls ----------------------------------------------------------------------------------
s6 = section(r'^## 6\. ')
check('V8 RQ-01: a change record (what, where, why, by whom) and, separately, independent fidelity verification by '
      'someone other than the editor; neither record nor self-assessment is proof',
      all(k in s6 for k in ['**Change record**', '**Independent fidelity verification**', 'other than the editor',
                            'what changed', 'where', 'why', 'by whom'])
      and re.search(r'never (treated as )?proof of semantic correctness', s6) is not None
      and all(k in s6 for k in ['qualifications', 'conditions', 'relationships', 'meaning']))

# --- experiments RQ-03 and RQ-08 -----------------------------------------------------------------------------------
s13 = section(r'^## 13\. ')
def exp(x):
    m = re.search(rf'^- \*\*{x}[ ,].*$', s13, re.M)
    return m.group(0) if m else ''
x4, x5 = exp('X-4'), exp('X-5')
for name, b, rq in (('X-4', x4, 'RQ-03'), ('X-5', x5, 'RQ-08')):
    check(f'V9 {rq} drafted as bounded experiment {name}: [experiment], design, evaluation criteria, stop conditions, '
          'limitations, runs only by its approval line',
          b != '' and '[experiment]' in b and f'(v1.6: {rq}, experiment)' in b
          and all(k in b for k in ['*Design:*', '*Evaluation criteria:*', '*Stop conditions:*', '*Limitations:*', '*Runs:*'])
          and 'approval line' in b)
check('V10 RQ-03: no completeness claim; five result categories reported separately; uncertainty kept',
      all(k in x4 for k in ['newly discovered knowledge', 'missed relationships', 'missed conditions and qualifiers',
                            'false positives', 'unresolved differences', 'separately'])
      and re.search(r'(does not|cannot) (claim|show|prove)[^.]*complete', x4) is not None
      and 'beyond the evidence' in x4)
check('V11 RQ-08: the five integration criteria', all(k in x5 for k in [
    'where new knowledge belongs', 'differences', 'contradictions', 'unsupported generalisation', 'justif']))
bad = [l[:60] for l in t.splitlines() if re.search(r'\(v1\.6: RQ-0[38]\b', l) and 'experiment' not in l and 'X-4' not in l and 'X-5' not in l]
check('V12 every mark of RQ-03 or RQ-08 outside §13 is an experiment or points to X-4/X-5 (no binding rule)', not bad, bad)

# --- refinements RQ-05, RQ-10, RQ-13 -------------------------------------------------------------------------------
s12b = section(r'^### 12b\. ')
check('V13 RQ-05: cross-disciplinary where justified; no authority to expand the research scope; chains, stop rules, '
      'research governance and Principal authority remain',
      all(k in s12b for k in ['intellectually justified', 'no authority to expand the research scope', 'chain',
                              'stop', 'research governance', 'Principal']))
s2, s6b = section(r'^## 2\. '), section(r'^## 6\. ')
check('V14 RQ-10: tool advisory until performance demonstrated; reviewer judgement independent of the tool authoritative; a clean '
      'automated result removes no obligation', 'advisory' in s2 and 'authoritative' in (s2 + s6b)
      and re.search(r'clean (automated )?result', s2 + s6b) is not None and 'demonstrated' in s2)
s10 = section(r'^## 10\. ')
check('V15 RQ-13: the six reporting items; no duplicate reporting framework or new mandatory record',
      all(k in s10 for k in ['knowledge reconstructed', 'relationships discovered', 'reasoning and derivations',
                             'understanding changed or refined', 'contradictions and unresolved questions',
                             'limitations']) and re.search(r'no (separate|duplicate|new)', s10) is not None)

# --- deferred stay deferred ---------------------------------------------------------------------------------------
ln = [l for l in t.splitlines() if re.search(r'RQ-1[124]\b', l)]
check('V16 RQ-11, RQ-12, RQ-14 appear only on the one line that lists them as deferred, not rules',
      len(ln) == 1 and 'deferred' in ln[0].lower() and 'not rules' in ln[0], ln)

# --- the matrix ----------------------------------------------------------------------------------------------------
COLS = ['id', 'kind', 'rq', 'v16_location', 'v15_ids', 'v15_lines', 'change', 'evidence', 'provenance', 'purpose',
        'safeguard_preserved', 'overlaps']   # overlaps restored in the correction round (review L-15)
hdr = open(TR, encoding='utf-8').readline().rstrip('\n').split('\t') if TR.exists() else []
check('V17 matrix columns', hdr == COLS, hdr)
v15ids = [r['id'] for r in csv.DictReader(open(M / 'RULEBOOK-v1.5-TRACEABILITY.tsv', encoding='utf-8'), delimiter='\t')]
carried = {r['id'] for r in rows if r.get('kind') in ('carried', 'modified', 'extended')}
check('V18 complete: every v1.5 matrix row carried (as carried or modified)', set(v15ids) <= carried,
      sorted(set(v15ids) - carried)[:10])
KINDS = {'carried', 'modified', 'extended', 'binding', 'experiment', 'deferred', 'header'}   # extended: v1.5 text verbatim, adjacent text added (L-13, T-26)
check('V19 every row has a kind from the fixed set and non-empty purpose and safeguard',
      rows != [] and all(r['kind'] in KINDS and r['purpose'] and r['safeguard_preserved'] for r in rows),
      [r['id'] for r in rows if not (r['kind'] in KINDS and r['purpose'] and r['safeguard_preserved'])][:10])
marks = set(re.findall(r'\(v1\.6: (RQ-\d\d)', t))
by_rq = {}
for r in rows:
    if r['kind'] in ('binding', 'experiment', 'modified', 'extended'):
        for q in re.findall(r'RQ-\d\d', r['rq']): by_rq.setdefault(q, []).append(r)
ACC = ['RQ-01', 'RQ-02', 'RQ-04', 'RQ-05', 'RQ-06', 'RQ-07', 'RQ-09', 'RQ-10', 'RQ-13']
check('V20 every accepted RQ (binding and experiment) has matrix rows, and every RQ marked in the draft is in the matrix',
      all(q in by_rq for q in ACC + ['RQ-03', 'RQ-08']) and marks <= set(by_rq), sorted(set(ACC + ['RQ-03', 'RQ-08']) - set(by_rq)))
noev = [r['id'] for q in ACC + ['RQ-03', 'RQ-08'] for r in by_rq.get(q, []) if r['kind'] not in ('modified', 'extended')
        and not (re.search(r'\[(V|I|U)\]', r['evidence']) and r['provenance'])]
check('V21 every new rule row carries labelled evidence and its provenance', rows != [] and not noev, noev)
exp_kind = {q: {r['kind'] for r in by_rq.get(q, [])} - {'modified', 'extended'} for q in ('RQ-03', 'RQ-08')}
check('V22 RQ-03 and RQ-08 rows are of kind experiment only', all(v == {'experiment'} for v in exp_kind.values()), exp_kind)
dfr = {r['rq'] for r in rows if r['kind'] == 'deferred'}
check('V23 RQ-11, RQ-12, RQ-14 each have one deferred row and no other', dfr == {'RQ-11', 'RQ-12', 'RQ-14'}
      and not any(re.search(r'RQ-1[124]', r['rq']) for r in rows if r['kind'] != 'deferred'), dfr)
files = set()
for r in rows: files.update(re.findall(r'`([0-9A-Za-z_./-]+\.(?:md|tsv|py))`', r['evidence']))
nofile = [p for p in files if not any((b / p).exists() for b in (M, LANE, REPO, LANE / '06-theory/manuscript/review'))]
check('V24 every file named in the evidence exists', not nofile, nofile)

# --- references inside the draft resolve --------------------------------------------------------------------------
heads = set(re.findall(r'^#{2,3} (\d+[a-d]?)\.', t, re.M))
v15_dang = {s for s in re.findall(r'§(\d+[a-d]?)\b', v15) if s not in set(re.findall(r'^#{2,3} (\d+[a-d]?)\.', v15, re.M))}
dang = sorted({s for s in re.findall(r'§(\d+[a-d]?)\b', t) if s not in heads} - v15_dang)   # v1.5's own outside refs (e.g. efficiency proposal §15) kept verbatim
check('V25 every § the draft adds resolves to a section of the draft', t != '' and not dang, dang)

# --- open issues -------------------------------------------------------------------------------------------------
o = OI.read_text(encoding='utf-8') if OI.exists() else ''
check('V26 open-issues report: unresolved questions, assumptions, drafting limitations; the superseded evidence-first '
      'item; P5 one-change-at-a-time tension; ten responsibilities not found; for independent review, not approval',
      all(re.search(rf'^## .*{k}', o, re.M | re.I) for k in ['Unresolved questions', 'Assumptions', 'Drafting limitations'])
      and 'item 9' in o and '[P5]' in o and 'ten responsibilities' in o and 'independent review' in o)
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
