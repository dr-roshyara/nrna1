#!/usr/bin/env python3
"""X-2 case analysis, consolidation S0597-S0621 (Deliverable C2; decision addendum 2026-12-02T11:55:11Z).
Written before the analysis (RED first). Tests structure and completeness, not the truth of the verdicts.
The expected 90 rows are derived from the stage-2 records themselves, not typed in."""
import pathlib, re, sys
HERE = pathlib.Path(__file__).resolve().parent
LANE = HERE.parents[2]
DEC = (LANE / '03-methodology' / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8')
EVAL = (LANE / '03-methodology' / 'V15-METHODOLOGY-EVALUATION.md').read_text(encoding='utf-8')
X = (HERE / 'X2-CASE-ANALYSIS.md').read_text(encoding='utf-8') if (HERE / 'X2-CASE-ANALYSIS.md').exists() else ''
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
INSTR = ('"Work as Senior DDD architect and eks engineer. analyse what chatgpt wrote and follow prompt '
         'instructions and suggestions if you agree.I follow the writing. implementation is always tdd first '
         'approach.  if you dont agree,  then write your disagreements"')
H = 'X-2 case analysis, GO (Deliverable C2)'
check('X1 decision addendum with the instruction verbatim', H in DEC and INSTR in DEC.split(H, 1)[-1])

# expected rows from the stage-2 records
secs = {1: ('STAGE2-PART-1.md', '## 5. X-2', '## 6.'), 2: ('STAGE2-PART-2.md', '## 4. X-2', '## 5.'), 3: ('STAGE2-PART-3.md', '## 5. X-2', '## 6.')}
expected = {}
for part, (f, a, b) in secs.items():
    t = (HERE / f).read_text(encoding='utf-8'); s = t[t.index(a):t.index(b, t.index(a))]
    rows = [l for l in s.split('\n') if l.startswith('| ') and not l.startswith('| Item') and not l.startswith('|---')]
    for i, r in enumerate(rows, 1):
        expected[f'P{part}-{i:02d}'] = r.split('|')[1].strip()
check('X2 the stage-2 records still hold 90 rows', len(expected) == 90, len(expected))

got = {m.group(1): m.group(0) for m in re.finditer(r'^\| (P[123]-\d\d) \|[^\n]*', X, re.M)}
check('X3 all 90 rows accounted for, each once', set(got) == set(expected) and len(re.findall(r'^\| P[123]-\d\d \|', X, re.M)) == 90,
      f'missing {sorted(set(expected) - set(got))[:6]} extra {sorted(set(got) - set(expected))[:6]}')
check('X4 each row names the item the stage-2 record gives', all(expected[k] in got.get(k, '') for k in expected),
      [k for k in expected if expected[k] not in got.get(k, '')][:6])
OUT = ['legitimate change, no failure established', 'corrected an identified failure', 'attempted correction, defect left',
       'introduced a new defect', 'cannot be judged']
check('X5 each row: exactly one outcome from the Principal\'s list', all(sum(o in got.get(k, '') for o in OUT) == 1 for k in expected),
      [k for k in expected if sum(o in got.get(k, '') for o in OUT) != 1][:6])
REC = ['record accurate', 'record partly accurate', 'record inaccurate', 'record cannot be judged']
check('X6 each row: record accuracy stated', all(sum(r in got.get(k, '') for r in REC) == 1 for k in expected),
      [k for k in expected if sum(r in got.get(k, '') for r in REC) != 1][:6])
# X7 widened after the first run (2026-12-02T12:05Z): the record's own verdict for D-16 (P3-24) is "accepted on reviewer
# evidence" (CONSOLIDATION SETTLEMENT §6); the row copies it faithfully, so the check, not the row, was too narrow.
check('X7 each row keeps X-2\'s own verdict (consistent / not / ruling / accepted on reviewer evidence)',
      all(re.search(r'consistent|ruling|not consistent|accepted on reviewer evidence', got.get(k, '')) for k in expected))
NEED = OUT[1:4]
bad = [k for k, r in got.items() if any(o in r for o in NEED) and not re.search(r'cause [1-4][^|]*(established|probable|candidate|unresolved)', r)]
check('X8 every failure-related row has a §5b cause with its grade', not bad, bad[:6])
check('X9 no cause forced where no failure is established',
      not [k for k, r in got.items() if OUT[0] in r and re.search(r'cause [1-4]', r)])
check('X10 each row cites evidence (a line or a record)', all(re.search(r'L\d|SETTLEMENT|REVIEW|REPORT|STAGE2', got.get(k, '')) for k in expected))
DEF = ['F1', 'F8', '§8.157 L38', 'F5', 'C2-26', 'D-01', 'D2-01', 'D-13']
D = X.split('## C2.4')[1].split('## C2.5')[0] if '## C2.4' in X and '## C2.5' in X else ''
check('X11 the eight defects, each traced individually', all(re.search(rf'^\| {re.escape(d)} \|', D, re.M) for d in DEF),
      [d for d in DEF if not re.search(rf'^\| {re.escape(d)} \|', D, re.M)])
check('X12 each defect: its relation to X-2 stated', all(re.search(r'X-2 (miss|coverage gap|not an X-2 failure|failure)|other process failure|tool limitation|unresolved',
      (re.search(rf'^\| {re.escape(d)} \|[^\n]*', D, re.M) or re.match('', '')).group(0)) for d in DEF))
CAND = ['C2-02', 'F6', 'F7', 'C2-05', 'C2-09', 'C2-12', 'D-02', 'D2-14', 'D2-08', 'D-03', 'D-17']
check('X13 the 11 further candidates of RQ-01 traced', all(re.search(rf'^\| {re.escape(c)} \|', D, re.M) for c in CAND),
      [c for c in CAND if not re.search(rf'^\| {re.escape(c)} \|', D, re.M)])
S5 = X.split('## C2.5')[1].split('## C2.6')[0] if '## C2.5' in X and '## C2.6' in X else ''
check('X14 spot-check cross-references by relationship type, not deciding the verdict',
      all(s in S5 for s in ['B4', 'C1', 'C4']) and re.search(r'same change|documents the correction|not carried through|additional evidence|thematic', S5)
      and 'does not decide' in S5)
check('X15 sections C2.1-C2.7 in the analysis', all(f'## C2.{i}' in X for i in range(1, 8)))
check('X16 two populations stated: 90 consolidation rows, 133 window rows', '90' in X and '133' in X)
check('X17 verifier limit stated', 'Opus 5.5' in X and 'second check' in X)
check('X18 facts and GE interpretation kept apart', '[V]' in X and '[I]' in X)
C2 = EVAL.split('### C2.')[1].split('### C3.')[0] if '### C2.' in EVAL and '### C3.' in EVAL else ''
check('X19 evaluation C2: summary and pointer, no row-level copy', 'X2-CASE-ANALYSIS.md' in C2
      and not re.search(r'^\| P[123]-\d\d \|', C2, re.M) and 'X-2' in C2)
check('X20 evaluation C1 unchanged in substance (spot-check table still 24 rows)',
      len(re.findall(r'^\| [BCDE]\d+ \|', EVAL.split('### C1.')[1].split('### C2.')[0], re.M)) == 24)
check('X21 no single headline success rate', not re.search(r'success rate|\d+ ?% (success|effective)', X + C2, re.I))
REG = (LANE / '03-methodology' / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md').read_text(encoding='utf-8')
rq01 = next((l for l in REG.split('\n') if l.startswith('| RQ-01 |')), '')
check('X22 RQ-01 points to the X-2 analysis and its lower bound of 19 (evidence only; no new row)',
      'X2-CASE-ANALYSIS.md' in rq01 and '19' in rq01 and not __import__('re').search(r'\| RQ-1[5-9] \|', REG))
# The Principal's acceptance (addendum 2026-12-02T12:43:35Z)
H2 = 'C2 accepted as an interim evaluation finding'
check('X23 acceptance recorded, instruction verbatim', H2 in DEC and INSTR in DEC.split(H2, 1)[-1])
check('X24 evaluation C2 and the row-level home carry the status, limits retained',
      'interim evaluation finding' in C2 and 'interim evaluation finding' in X and 'not model-independent' in X)
check('X25 X-2 continues by default in the running span; decision deferred, recorded', 'continues unchanged' in X and 'deferred' in X)
check('X26 citation-only count: not computed, stated (no invented figure)', 'citation-only count is not computed' in X)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
