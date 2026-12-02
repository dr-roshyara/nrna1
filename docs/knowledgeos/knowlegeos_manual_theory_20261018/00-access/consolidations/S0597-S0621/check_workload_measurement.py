#!/usr/bin/env python3
"""Workload and X-1 measurement, phase A (timestamps and usage fields only), under the fixed
MEASUREMENT-PLAN-S0597-S0621.md. Written before the measurement (RED first). Tests structure, labels
and the plan's limits; not the correctness of the figures."""
import pathlib, re, sys
HERE = pathlib.Path(__file__).resolve().parent
LANE = HERE.parents[2]
EVAL = (LANE / '03-methodology' / 'V15-METHODOLOGY-EVALUATION.md').read_text(encoding='utf-8')
SCR = HERE / 'measure_workload.py'
REP = (HERE / 'WORKLOAD-MEASUREMENT.md').read_text(encoding='utf-8') if (HERE / 'WORKLOAD-MEASUREMENT.md').exists() else ''
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
s = SCR.read_text() if SCR.exists() else ''
check('W1 the script reads timestamps and usage only (no message content, no tool input)',
      bool(s) and 'usage' in s and 'timestamp' in s and not re.search(r"\[['\"](content|input|text)['\"]\]|\.get\(['\"](content|input|text)['\"]", s))
# W1 note (2026-12-02T12:53:50Z): the first run failed on the script's own output key k['input'], not on a read
# from the records; the key was renamed to 'uncached input'. The check itself is unchanged.
check('W2 sessions identified with evidence; an unidentified overlapping session listed',
      'Identification' in REP and 'b0d250d8' in REP and '71a8c7a9' in REP and 'c3186289' in REP and 'unidentified' in REP)
WIN = [f'C{n}' for n in range(157, 169)]
rv = {w: re.search(rf'^\| {w} \|[^\n]*', REP, re.M) for w in WIN}
check('W3 a reviewer row for every window C157–C168, each labelled', all(rv[w] and re.search(r'measured|unavailable|estimated', rv[w].group(0)) for w in WIN),
      [w for w in WIN if not rv[w]])
CL = ['Intellectual: reconstruction and reasoning', 'Verification', 'Procedural: documenting and administering']
check('W4 the plan\'s three classes, each with a label', all(re.search(rf'^\| {re.escape(c)}[^\n]*(measured|estimated|unavailable)', REP, re.M) for c in CL))
check('W5 the overlap of windows in time stated', 'windows overlap' in REP)
check('W6 token kinds kept apart', all(k in REP for k in ['input', 'cache creation', 'cache read', 'output']))
check('W7 per-source and per-1,000-line figures marked as indications', 'per 1,000 lines' in REP and 'indication' in REP)
check('W8 no causal claim for v1.5', 'not attributed to v1.5' in REP)
check('W9 the classification used unchanged', 'MEASUREMENT-PLAN-S0597-S0621.md' in REP and 'classification unchanged' in REP)
check('W10 the source widening put to the Principal as a proposal, not made', 'tool names and file paths' in REP and 'proposal' in REP.lower() and 'not made' in REP)
check('W11 reproducible: the script\'s sha256 and the command', re.search(r'measure_workload\.py[^\n]*[0-9a-f]{64}|[0-9a-f]{64}[^\n]*measure_workload\.py', REP) is not None)
D = EVAL.split('## D.')[1].split('## E.')[0] if '## D.' in EVAL else ''
check('W12 evaluation D: summary and pointer, phase A marked', 'WORKLOAD-MEASUREMENT.md' in D and 'phase A' in D)
check('W13 X-1 note: what this span can and cannot say about fresh sessions', 'X-1' in REP and 'compaction' in REP)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
