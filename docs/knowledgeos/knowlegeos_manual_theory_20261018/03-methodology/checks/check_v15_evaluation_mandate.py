#!/usr/bin/env python3
"""Structure of the v1.5 methodology-evaluation mandate plan (the Governance Engineer, 2026-12-02).
Written before the plan (TDD, RED first). The plan evaluates v1.5; it changes no rule, drafts no v1.6
text, does not start R-INT-01 and does not touch the running span. It reuses existing evidence and
keeps one capability model and one gap register."""
import re, sys, pathlib
M = pathlib.Path(__file__).resolve().parents[1]
PLAN = M / 'V15-METHODOLOGY-EVALUATION-PLAN.md'
DEC = M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'
REG = M / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md'
RINT = M / 'PROPOSAL-R-INT-01-INTELLIGENCE-FIRST-RECONSTRUCTION.md'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)

INSTR = ('"Work as Senior DDD architect and eks engineer. analyse what chatgpt wrote and follow prompt '
         'instructions and suggestions if you agree.I follow the writing. implementation is always tdd first '
         'approach.  if you dont agree,  then write your disagreements"')
d = DEC.read_text()
check('M1 decision addendum with the instruction verbatim',
      'v1.5 methodology-evaluation mandate' in d and INSTR in d.split('v1.5 methodology-evaluation mandate', 1)[-1])

check('M2 plan exists', PLAN.exists())
if not PLAN.exists():
    print(f'\n{len(fails)} failing'); sys.exit(1)
t = PLAN.read_text()

for n, phrase in [('no change to v1.5', 'v1.5 unchanged'), ('no v1.6 text', 'no v1.6 rule text'),
                  ('R-INT-01 not started', 'R-INT-01 not started'), ('running span untouched', 'running span untouched')]:
    check(f'M3 constraint stated: {n}', phrase in t)

for x in 'ABCDEFG':
    check(f'M4 deliverable {x} has a row with phase and inputs', bool(re.search(rf'^\| {x} \|[^\n]*\| P[123] \|', t, re.M)))

check('M5 disagreements section before the work', '## 1. Disagreements' in t and t.index('## 1. Disagreements') < t.index('## 4.'))
check('M6 one capability model: mapped to R-INT-01 §1b', 'R-INT-01 §1b' in t and all(
      k in t for k in ['Discovery', 'Understanding', 'Connection', 'Analysis and derivation', 'Integration', 'Self-correction']))
check('M7 one gap register: E and F act on the v1.6 register', 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md' in t and 'not a second register' in t)
check('M8 reuse map names the existing evidence', all(k in t for k in
      ['X-2 case analysis', 'X-3 evaluation', 'MEASUREMENT-PLAN-S0597-S0621.md', 'EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md', 'SPOT-CHECK']))
check('M9 classification vocabulary of the mandate §7', all(k in t for k in
      ['methodology weakness', 'missing intellectual capability', 'verification weakness', 'review weakness',
       'tool limitation', 'infrastructure limitation', 'measurement limitation', 'governance or coordination']))
check('M10 evidence grades', all(k in t for k in ['demonstrated', 'probable', 'hypothetical']))
check('M11 the C169 figure corrected (clock time, not extraction)', 'C169' in t and 'not extraction time' in t)
check('M12 labels used', all(re.search(rf'\[{l}\]', t) for l in 'VIUP'))
check('M13 progress table', '## 6. Progress' in t)
check('M14 no rule-text section', not re.search(r'^#+ .*(Rule text|Proposed wording|Draft text)', t, re.M | re.I))

check('M15 register revision line points to the plan', 'V15-METHODOLOGY-EVALUATION-PLAN.md' in REG.read_text())
check('M16 R-INT-01 records that it consumes the mandate\'s assessments', 'V15-METHODOLOGY-EVALUATION-PLAN.md' in RINT.read_text())

# Administrative efficiency (the Principal's addition, addendum 2026-12-02T10:48:50Z)
check('M17 decision addendum for the efficiency addition, instruction verbatim',
      'administrative efficiency added to the v1.5 evaluation' in d
      and INSTR in d.split('administrative efficiency added to the v1.5 evaluation', 1)[-1])
check('M18 deliverable H, administrative efficiency, with phase', bool(re.search(r'^\| H \|[^\n]*\| P[123] \|', t, re.M)))
check('M19 the five value classes', all(k in t for k in
      ['essential control', 'useful administration', 'redundant administration', 'automatable administration', 'unnecessary overhead']))
check('M20 the eight fields per simplification', all(k in t for k in
      ['existing requirement', 'current cost', 'purpose and protection', 'proposed simplification',
       'expected benefit', 'risk introduced', 'safeguards retained', 'route']))
check('M21 performer axis kept apart from the capability model', 'performer axis' in t and 'AI intellectual work' in t
      and 'machine work' in t and 'human governance' in t)
check('M22 reuses the measurement plan classes and the traceability origins',
      'MEASUREMENT-PLAN-S0597-S0621.md' in t and 'RULEBOOK-v1.5-TRACEABILITY.tsv' in t)
check('M23 tool reliability stated for every automation proposal', 'measured error rate' in t)
check('M24 the GE\'s own records are in scope', 'governance records' in t and 'GE' in t)
check('M25 measured and estimated kept apart', 'measured' in t and 'estimated' in t)
check('M26 no simplification of the running method', 'no simplification of the running method' in t)
reg = REG.read_text()
check('M27 register: efficiency attached to RQ-11, not a new row', 'RQ-11' in reg and 'performer axis' in reg
      and not re.search(r'\| RQ-1[5-9] \|', reg))

# Plan accepted with clarifications (addendum 2026-12-02T10:54:46Z)
check('M28 decision addendum for the plan acceptance, instruction verbatim',
      'evaluation plan accepted; cause attribution and system cost' in d
      and INSTR in d.split('evaluation plan accepted; cause attribution and system cost', 1)[-1])
check('M29 four causes of a failure', '## 5b.' in t and all(k in t for k in
      ['method does not support', 'model did not execute', 'tool or infrastructure prevented', 'evidence is insufficient']))
check('M30 causes mapped to the extraction plan §3 gap kinds, not a second taxonomy',
      'normative gap' in t and 'execution gap' in t and 'verification gap' in t)
check('M31 one case is not a general deficiency', 'one case does not establish' in t.lower())
check('M32 phase 1 findings marked documentary and provisional', 'documentary, provisional' in t)
check('M33 system level: every role and record in scope', all(k in t for k in
      ['Professor', 'Principal\'s coordination', 'session context', 'cost displacement']))
check('M34 net benefit conceptual, with quality reported apart and no single scalar',
      'net benefit' in t and 'not a measured metric' in t and 'no single figure' in t)
check('M35 administrative efficiency has one home (H); A points to it', 'A points to H' in t)

# Phase 1 report (structure only; correctness needs substantive review)
REP = M / 'V15-METHODOLOGY-EVALUATION.md'
check('M36 phase 1 report exists', REP.exists())
if REP.exists():
    r = REP.read_text()
    check('M37 every deliverable has its section', all(f'## {x}.' in r for x in 'ABCDEFGH'))
    check('M38 report says it is documentary and provisional, and structure-checked only',
          'documentary, provisional' in r and 'structure, not correctness' in r)
    A13 = ['Source reading', 'Knowledge extraction', 'Categories of knowledge', 'Provenance and evidence',
           'Qualifications and uncertainty', 'Reconstruction of reasoning', 'Relationships and dependencies',
           'Contradictions', 'Source-to-theory mapping', 'Theory development and integration',
           'Review and verification', 'Correction and self-correction', 'Settlement and consolidation']
    check('M39 A covers the thirteen areas of mandate §3A', all(f'| {a} |' in r for a in A13),
          [a for a in A13 if f'| {a} |' not in r])
    a_rows = [l for l in r.split('## B.')[0].split('\n') if any(l.startswith(f'| {a} |') for a in A13)]
    check('M40 every A row cites a v1.5 section', all(re.search(r'§\d', l) for l in a_rows))
    B11 = ['central problem', 'argument, not isolated statements', 'assumptions and implicit knowledge',
           'concept dependencies', 'unformulated distinctions', 'claim, evidence, interpretation, speculation',
           'relations among parts', 'contradictions and tensions', 'consequences', 'placement',
           'reconsidering existing theory']
    check('M41 A covers the eleven implicit capabilities of mandate §3B', all(b in r.lower() for b in B11),
          [b for b in B11 if b not in r.lower()])
    LEVELS = {'explicit rule', 'enabled, not structured', 'absent'}
    VER = {'verified', 'partly verified', 'unverified'}
    b_rows = [l for l in r.split('## B.')[1].split('## C.')[0].split('\n') if l.startswith('| ') and any(
        l.startswith(f'| {k}') for k in ['Discovery', 'Understanding', 'Connection', 'Analysis and derivation',
                                          'Integration', 'Self-correction'])]
    check('M42 B has the six dimensions, each with support and verification from the fixed sets',
          len(b_rows) == 6 and all(any(f'| {s} |' in l for s in LEVELS) and any(f'| {v} |' in l for v in VER) for l in b_rows))
    VAL = ['essential control', 'useful administration', 'redundant administration', 'automatable administration',
           'unnecessary overhead', 'pending evidence']
    h_rows = [l for l in r.split('## H.')[1].split('\n') if re.match(r'\| H-\d\d \|', l)] if '## H.' in r else []
    check('M43 H inventory: at least 15 requirements, each with a value class and a performer',
          len(h_rows) >= 15 and all(any(v in l for v in VAL) and re.search(r'AI|machine|human', l) for l in h_rows),
          f'{len(h_rows)} rows')
    check('M44 H includes the governance records', any('decision record' in l for l in h_rows) and any('CONTEXT' in l for l in h_rows))
    check('M45 E to G marked pending, no conclusions (D has phase A, check W12)', all(re.search(rf'## {x}\.[^\n]*\n+\*?\*?Pending', r) for x in 'EFG'))

    # Deliverable C, first evidence: the spot-check (execution step 6, addendum 2026-12-02T11:01:36Z)
    C = r.split('## C.')[1].split('## D.')[0] if '## C.' in r and '## D.' in r else ''
    check('M46 C: spot-check entered as a diagnostic sample, other inputs still pending',
          'diagnostic sample' in C and 'SPOT-CHECK/STAGE2-REPORT.md' in C and 'Pending' in C)
    check('M47 C: one reviewer\'s cases, verified by the GE on the author\'s model (limit stated)',
          'verified by the Governance Engineer' in C and 'Opus 5.5' in C and 'GE-VERIFICATION.md' in C)
    c_rows = [l for l in C.split('\n') if re.match(r'\| [BCDE]\d+ \|', l)]
    check('M48 C: every non-correct case (24) has a row with a §5b cause', len(c_rows) == 24 and all(
          re.search(r'cause [1-4]', l) for l in c_rows), f'{len(c_rows)} rows')
    check('M54 C: every Src case carries its verification outcome', all(any(o in l for o in [
          'handled', 'not adequately resolved', 'missed', 'mischaracterised', 'ambiguous'])
          for l in c_rows if '| Src |' in l) and sum('| Src |' in l for l in c_rows) == 19)
    check('M49 C: the reviewer\'s own [I] judgements kept apart (B16, C2, C3, D1)',
          all(any(l.startswith(f'| {k} |') and '[I]' in l for l in c_rows) for k in ['B16', 'C2', 'C3', 'D1']))
    check('M50 C: one case does not establish a general deficiency; no generalisation beyond three sources',
          'one case does not establish' in C.lower() and 'three sources' in C)
    check('M51 C: no source or book wording quoted beyond case ids and line numbers',
          not re.search(r'"[^"]{60,}"', C))
    check('M52 C: the step that would move cases off cause 4 is named', 'window review' in C and 'settlement' in C)
    check('M53 B evidence column still pending (one sample does not fill it)', 'Evidence column:* pending' in r)

print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
