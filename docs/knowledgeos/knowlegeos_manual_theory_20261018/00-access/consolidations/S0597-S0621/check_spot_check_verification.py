#!/usr/bin/env python3
"""GE verification of the spot-check cases (the Principal's option 2, addendum 2026-12-02T11:38:52Z).
Written before the verification (RED first). Tests structure and custody, not the truth of the verdicts."""
import hashlib, pathlib, re, sys
HERE = pathlib.Path(__file__).resolve().parent
S = HERE / 'SPOT-CHECK'
LANE = HERE.parents[2]
DEC = (LANE / '03-methodology' / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8')
EVAL = (LANE / '03-methodology' / 'V15-METHODOLOGY-EVALUATION.md').read_text(encoding='utf-8')
V = (S / 'GE-VERIFICATION.md').read_text(encoding='utf-8') if (S / 'GE-VERIFICATION.md').exists() else ''
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
INSTR = ('"Work as Senior DDD architect and eks engineer. analyse what chatgpt wrote and follow prompt '
         'instructions and suggestions if you agree.I follow the writing. implementation is always tdd first '
         'approach.  if you dont agree,  then write your disagreements"')
H = 'spot-check: verify first, deliver later'
check('V1 decision addendum, instruction and the option verbatim', H in DEC and INSTR in DEC.split(H, 1)[-1]
      and '"I select **option 2: verify first, deliver later**."' in DEC.split(H, 1)[-1])
check('V2 the report is untouched', hashlib.sha256((S / 'STAGE2-REPORT.md').read_bytes()).hexdigest()
      == '8fedc4d28fdf8b052a0620cb18f3080ed615828461fb27214b19de07568a6a7d')
check('V3 verification is a separate dated GE assessment', V.startswith('# ') and '2026-12-02' in V[:600])
check('V4 the GE\'s model limitation stated', 'Opus 5.5' in V and 'same model' in V)
SRC = ['B1','B2','B3','B4','B5','B6','B7','B8','B9','B10','B11','B12','B13','B14','B15','C1','C4','C5','E1']
OUT = ['handled', 'identified, not adequately resolved', 'missed', 'introduced or mischaracterised by the reviewer', 'ambiguous']
rows = {m.group(1): m.group(0) for m in re.finditer(r'^\| ([BCE]\d+) \|[^\n]*', V, re.M)}
check('V5 a row for each of the 19 Src cases', all(k in rows for k in SRC), [k for k in SRC if k not in rows])
check('V6 each row: one outcome from the fixed set', all(sum(o in rows.get(k, '') for o in OUT) >= 1 for k in SRC),
      [k for k in SRC if not any(o in rows.get(k, '') for o in OUT)])
check('V7 each row cites the source lines and the review or settlement record',
      all(re.search(r'L\d', rows.get(k, '')) and re.search(r'review|settlement|SETTLEMENT|REVIEW', rows.get(k, '')) for k in SRC))
I = V.split('## 3.')[1].split('## 4.')[0] if '## 3.' in V and '## 4.' in V else ''
check('V8 the four [I] cases in their own section, each reasonable / unsupported / unresolved',
      all(re.search(rf'^\| {k} \|[^\n]*(reasonable|unsupported|unresolved)', I, re.M) for k in ['B16','C2','C3','D1']))
check('V9 D2 left unresolved with the evidence it would need', re.search(r'D2[^\n]*unresolved', V) is not None and 'would need' in V)
check('V10 reviewer labels kept: "low" stays as reported', '"low"' in V and 'not converted' in V)
check('V11 nothing to the Professor; communication is a separate decision', 'not sent to the Professor' in V)
C1 = EVAL.split('### C1.')[1].split('### C2.')[0] if '### C1.' in EVAL else ''
check('V12 C1 carries the verification status of each Src case', 'GE-VERIFICATION.md' in C1 and 'Verification' in C1)
check('V13 B12 left open between cause 1 and cause 2', re.search(r'\| B12 \|[^\n]*cause 1 or 2', C1) is not None)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
