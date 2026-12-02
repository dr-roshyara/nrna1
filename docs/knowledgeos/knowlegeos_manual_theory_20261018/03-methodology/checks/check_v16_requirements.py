#!/usr/bin/env python3
"""Structure of the v1.6 requirements and evidence register (the Governance Engineer, 2026-12-02).
Written before the register (TDD). Run from anywhere. The register is not a draft: it carries no rule text,
keeps v1.5 the only operational rulebook, and ties every candidate to evidence, an existing home and the
pending results that could change it."""
import re, sys, pathlib
M = pathlib.Path(__file__).resolve().parents[1]
LANE = M.parent
REG = M / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)

check('R1 register exists', REG.exists())
if not REG.exists():
    print(f'\n{len(fails)} failing'); sys.exit(1)
t = REG.read_text()
v15 = (M / 'RULEBOOK-v1.5.md').read_text()

check('R2 states v1.5 is the only operational rulebook', 'only operational rulebook' in t)
check('R3 states it is not a draft and carries no rule text', 'not a draft' in t and 'no rule text' in t)
check('R4 no rule-text section', not re.search(r'^#+ .*(Rule text|Proposed wording|Draft text)', t, re.M | re.I))

COLS = ['ID', 'Problem', 'Evidence', 'v1.5 home', 'Candidate direction', 'Pending results that could change it', 'Compatibility with v1.5', 'Standing']
hdr = [l for l in t.split('\n') if l.startswith('| ID |')]
check('R5 requirements table has the eight columns', bool(hdr) and [c.strip() for c in hdr[0].strip('|').split('|')] == COLS,
      hdr[0] if hdr else 'no table')
rows = [l for l in t.split('\n') if re.match(r'\| RQ-\d\d \|', l)]
check('R6 at least eight requirements', len(rows) >= 8, f'{len(rows)} rows')
cells = [[c.strip() for c in r.strip('|').split('|')] for r in rows]
check('R7 every row has eight non-empty cells', all(len(c) == 8 and all(c) for c in cells),
      [c[0] for c in cells if len(c) != 8 or not all(c)])
ids = [c[0] for c in cells]
check('R8 IDs unique', len(ids) == len(set(ids)))
STAND = {'confirmed problem', 'direction (Principal)', 'open question', 'test only'}
check('R9 standing from the fixed set', all(c[7] in STAND for c in cells if len(c) == 8),
      [c[7] for c in cells if len(c) == 8 and c[7] not in STAND])
check('R10 evidence labelled [V], [I] or [U]', all(re.search(r'\[(V|I|U)\]', c[2]) for c in cells if len(c) == 8),
      [c[0] for c in cells if len(c) == 8 and not re.search(r'\[(V|I|U)\]', c[2])])
heads = set(re.findall(r'^##+ (\d+[a-d]?)\.', v15, re.M))
bad = []
for c in cells:
    if len(c) != 8: continue
    for s in re.findall(r'§(\d+[a-d]?)', c[3]):
        if s not in heads: bad.append(f'{c[0]} §{s}')
check('R11 every v1.5 § cited as home exists in RULEBOOK-v1.5.md', not bad and all('§' in c[3] for c in cells if len(c) == 8), bad)
paths = set(re.findall(r'`([0-9A-Za-z_./-]+\.(?:md|tsv|py))`', t))
missing = [p for p in paths if not any((b / p).exists() for b in (M, LANE, M / 'checks'))]
check('R12 every file named in backticks exists', not missing, missing)
for sec in ['Preserve', 'Activation criteria', 'Not in this register']:
    check(f'R13 section "{sec}" present', re.search(rf'^## .*{sec}', t, re.M) is not None)
check('R14 adviser-shareable under §7 option (a): no block quotes', not re.search(r'^>', t, re.M))
check('R15 confirmed-problem rows cite this consolidation or a v1.5 record', all(
    re.search(r'S0597|S0621|PLANTED-GAP|RECONCILIATION|SETTLEMENT-PROPOSAL|CORRECTIVE|OQ-|GE-', c[2])
    for c in cells if len(c) == 8 and c[7] == 'confirmed problem'))
check('R16 direction A recorded, with safeguards kept', 'Direction A' in t and 'intelligence-first' in t and 'not freedom from' in t)
check('R17 one capability model: R-INT-01 four layers, adviser three-layer view mapped not adopted',
      'four capability layers' in t and 'three-layer' in t and 'PROPOSAL-R-INT-01-INTELLIGENCE-FIRST-RECONSTRUCTION.md' in t)
check('R18 relationship-discovery test recorded as test only',
      any(len(c) == 8 and 'relationship' in c[1].lower() and c[7] == 'test only' for c in cells))
check('R19 baseline is v1.5, not v1.4', 'v1.4' not in t or 'not v1.4' in t)
check('R20 three-layer view identified as R-INT-01 View 1, not called unadopted', 'View 1' in t and 'not adopted as a second model' not in t)
rq = {c[0]: c for c in cells if len(c) == 8}
r08 = rq.get('RQ-08', [''] * 8)[4].lower()
check('R21 RQ-08 names the five integration-quality criteria',
      all(k in r08 for k in ['belongs', 'differences', 'contradiction', 'generalisation', 'justif']), r08[:120])
check('R22 RQ-01 pending names the failure-mechanism classification', 'failure mechanism' in rq.get('RQ-01', [''] * 8)[5])
ri = (M / 'PROPOSAL-R-INT-01-INTELLIGENCE-FIRST-RECONSTRUCTION.md').read_text()
check('R23 R-INT-01 evaluates direction A on four dimensions',
      all(k in ri for k in ['**Discovery', '**Understanding', '**Connection', '**Integration']))
check('R24 R-INT-01 has an evidence assessment of the existing tests and the demonstrated-capability principle',
      'evidence assessment' in ri and 'demonstrated' in ri)
check('R25 R-INT-01 consumes, not repeats, the X-2 failure-mechanism analysis', 'X-2 case analysis' in ri)
check('R26 R-INT-01 separated from the running lane',
      all(k in ri for k in ['never the working book', 'separate session', 'does not change the running method']))
check('R27 R-INT-01 grades each capability by its evidence (four grades)',
      all(k in ri for k in ['demonstrated experimentally', 'supported by existing evidence', 'hypothesis', 'failed or unreliable']))
check('R28 only demonstrated or supported capabilities may become mandatory v1.6 rules', 'mandatory' in ri and 'only' in ri)
check('R29 R-INT-01 has stopping criteria', '**Stopping criteria' in ri)
check('R30 R-INT-01 start needs the Principal\'s explicit authorisation', 'explicit authorisation' in ri)
check('R31 register keeps three kinds of change apart and names the current operating basis',
      all(k in t for k in ['**rulebook change**', '**operational clarification**', '**experimental hypothesis**',
                           'v1.5 + reviewer instructions (A1–A5) + the Principal\'s clarification']))
status = next((l for l in t.splitlines() if l.startswith('| Status |')), '')
check('R32 register binds no one: a row is mandatory only in a rulebook the Principal approves; '
      'status not limited to one consolidation (decision addendum 2026-12-02T14:51:19Z)',
      'binds no one' in status and 'explicitly approves' in status
      and 'changes the consolidation S0597–S0621' not in status
      and '2026-12-02T14:51:19Z' in t.split('## Revisions', 1)[-1])
act = t.split('## 3. Activation criteria', 1)[-1].split('\n## 4.', 1)[0]
items = re.findall(r'^(\d+)\. ', act, re.M)
check('R33 v1.6 is the target, not active; §3 carries the drafting decision (each RQ accepted, rejected or deferred, '
      'with its reason), a review that challenges the draft, and the separate authorisation of the first span '
      '(decision addendum 2026-12-02T15:00:00Z)',
      '| Target |' in t and 'not active' in next((l for l in t.splitlines() if l.startswith('| Target |')), '')
      and 'accepted, rejected or deferred' in act and 'challenges the draft' in act
      and 'first span under v1.6' in act and items == [str(i) for i in range(1, len(items) + 1)]
      and '2026-12-02T15:00:00Z' in t.split('## Revisions', 1)[-1])
act34 = t.split('## 3. Activation criteria', 1)[-1].split('\n## 4.', 1)[0]
check('R34 fast route recorded: §3 item 1 met by proceeding without the named pending results; target boundary '
      '(decision addendum 2026-12-02T20:27:58Z)',
      '2026-12-02T20:27:58Z' in act34 and 'proceeds without' in act34
      and all(k in act34 for k in ['phase B', 'X-3 evaluation', 'X-4', 'R-INT-01', 'E–H'])
      and 'S0651' in act34 and '2026-12-02T20:27:58Z' in t.split('## Revisions', 1)[-1])
act35 = t.split('## 3. Activation criteria', 1)[-1].split('\n## 4.', 1)[0]
check('R35 drafting decision recorded under §3 item 2: accepted, experiments, deferred, none rejected; refinements '
      'named; drafting authorised, not approval or activation (decision addendum 2026-12-02T20:35:44Z)',
      '2026-12-02T20:35:44Z' in act35
      and 'RQ-01, RQ-02, RQ-04, RQ-05, RQ-06, RQ-07, RQ-09, RQ-10 and RQ-13' in act35
      and 'RQ-03 and RQ-08' in act35 and 'RQ-11, RQ-12 and RQ-14' in act35 and 'none rejected' in act35
      and 'drafting only' in act35 and '2026-12-02T20:35:44Z' in t.split('## Revisions', 1)[-1])
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
