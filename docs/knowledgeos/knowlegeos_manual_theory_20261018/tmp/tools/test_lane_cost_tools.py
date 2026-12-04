#!/usr/bin/env python3
"""Tests for section_quote_check.py, restatement_search.py and stage_cost.py (the Principal's decision
2026-12-04T07:48:44Z, recorded 8b3e0ec58, item (2): fixtures, refusal cases, C199's before-V1 copy for the restatement
search; tests before any tool's output is used as evidence). Fixture trees in a scratch directory; the real book,
corpus and transcripts are not read, except the committed fixture fixtures/restatement_search/08.193-c199-before-v1.md
(§8.193 as V1 verified it: sha256 9811ee42a870…, VERIFIER-REPORT-V1.md §6).

section_quote_check.py
  Q1 plain, markup and curly-quote matches count as matched; one invented quote is the only unmatched string
  Q2 refusals (exit 2): sources without a comma; an unknown source id; a section without its leading zero; no such section
restatement_search.py
  S1 a replaced phrase is listed with its line; exit 1
  S2 a carry rule flags a segment lacking its qualifier, and passes one carrying it (either of two alternatives)
  S3 a ';' inside (…) does not split a segment
  S4 the index row, map line and change-log row of the section are searched; other rows are not
  S5 clean text: exit 0, "total flags: 0"
  S6 refusals (exit 2): no --section; a section without its leading zero; a --carry without '='; an unknown option
  S7 C199's before-V1 §8.193: V1's dropped qualifiers are flagged ("ratio of counts" twice, the central hypothesis
     once) and the replaced ordering wording three times. A qualifier must be specific: in this segment "the Principal's"
     alone also occurs in the roles list ("the Principal's two messages"), which would hide the flag
stage_cost.py
  C1 an API message logged twice (same id) is counted once; usage falls in the stage whose stamp closes its interval
  C2 usage before the first stamp is not attributed, and its call count is stated
  C3 a subagent transcript (<session>/subagents/*.jsonl) is included
  C4 refusals (exit 2): no --transcript; an unknown option
Usage: python3 -I tmp/tools/test_lane_cost_tools.py <scratch dir>"""
import json, pathlib, subprocess, sys

HERE = pathlib.Path(__file__).resolve().parent
QT, RS, SC = HERE / 'section_quote_check.py', HERE / 'restatement_search.py', HERE / 'stage_cost.py'
FIX = HERE / 'fixtures/restatement_search/08.193-c199-before-v1.md'
base = pathlib.Path(sys.argv[1]).resolve() / 'lane-cost-fixture' / 'a' / 'b'   # the tools read parents[2] of the lane root
res = []


def run(tool, *args):
    p = subprocess.run([sys.executable, '-I', str(tool), *args], capture_output=True, text=True)
    return p.returncode, p.stdout + p.stderr


def check(name, ok):
    res.append((name, bool(ok)))


# ---- section_quote_check.py -------------------------------------------------------------------------------
lane = base / 'lane-q'; c8 = lane / '06-theory/manuscript/chapter_08'; c8.mkdir(parents=True, exist_ok=True)
src = lane / 'src.md'
src.write_text('Line one says **the boundary of what is represented** here.\nIt’s a lens, not an identity.\n', encoding='utf-8')
(lane / '02-FILES.jsonl').write_text(json.dumps({'source_id': 'S0001', 'path': str(src)}) + '\n', encoding='utf-8')
(c8 / '08.900-fixture.md').write_text(
    'It reads "the boundary of what is represented" and "It’s a lens, not an identity." and "an invented sentence here".\n',
    encoding='utf-8')
rc, out = run(QT, '--root', str(lane), '--section', '08.900', '--sources', 'S0001')
check('Q1 matches and one unmatched', rc == 0 and '3 quoted strings; 1 distinct not matched' in out and 'an invented sentence here' in out)
for name, args in (('Q2 no comma', ['--sources', 'S0001S0002']), ('Q2 unknown source', ['--sources', 'S0001,S0002']),
                   ('Q2 no leading zero', ['--section', '8.900']), ('Q2 no such section', ['--section', '08.901'])):
    a = ['--root', str(lane), '--section', '08.900', '--sources', 'S0001']
    for k in range(0, len(args), 2): a[a.index(args[k]) + 1] = args[k + 1]
    rc, out = run(QT, *a); check(name, rc == 2)

# ---- restatement_search.py --------------------------------------------------------------------------------
lane = base / 'lane-r'; th = lane / '06-theory'; c8 = th / 'manuscript/chapter_08'; c8.mkdir(parents=True, exist_ok=True)
(c8 / '08.900-fixture.md').write_text(
    '# 8.900\n'
    'a coverage percentage with a value only for a finite relevant set; old wording here\n'
    'a coverage percentage, as a ratio of counts, with a value only for a finite set (§8.189 C1; a note) and more\n'
    'E10\'s licence (CON-0083; within §5.4 C4\'s limits) holds\n', encoding='utf-8')
(c8 / '08.00-index.md').write_text('| 8.899 | x | old wording here |\n| 8.900 | x | old wording here; value only for a set |\n', encoding='utf-8')
(th / 'THEORY-MAP.md').write_text('- other (§8.899, draft): old wording here\n- **Window** (§8.900, draft): clean line\n', encoding='utf-8')
(c8 / '08.99-change-log.md').write_text('| d | **§8.899** old wording here |\n| d | **§8.900** old wording here |\n', encoding='utf-8')
R = ['--root', str(lane), '--section', '08.900']
rc, out = run(RS, *R, '--phrase', 'old wording here')
check('S1 phrase listed, exit 1', rc == 1 and 'PHRASE "old wording here" ×1 at L2' in out)
rc, out = run(RS, *R, '--carry', 'value only for=ratio of counts|weighted')
check('S2 carry flags the bare segment only', rc == 1 and 'at L2' in out and 'at L3' not in out.split('## index')[0])
check('S3 a ";" inside parentheses does not split', 'at L3' not in out.split('## index')[0])
rc, out = run(RS, *R, '--phrase', 'old wording here')
check('S4 index, map, change-log rows of the section only',
      '## index (08.00-index.md; 1 line(s) in scope): 1 flag(s)' in out and '## map (THEORY-MAP.md; 1 line(s) in scope): 0 flag(s)' in out
      and '## change-log (08.99-change-log.md; 1 line(s) in scope): 1 flag(s)' in out)
rc, out = run(RS, *R, '--carry', "E10's licence=within §5.4 C4")
check('S5 clean text exits 0', rc == 0 and 'total flags: 0' in out)
for name, args in (('S6 no section', ['--root', str(lane)]), ('S6 no leading zero', ['--root', str(lane), '--section', '8.900']),
                   ('S6 carry without =', R + ['--carry', 'no equals sign']), ('S6 unknown option', R + ['--bogus', 'x'])):
    rc, out = run(RS, *args); check(name, rc == 2)
lane = base / 'lane-c199'; c8 = lane / '06-theory/manuscript/chapter_08'; c8.mkdir(parents=True, exist_ok=True)
(c8 / '08.193-c199-before-v1.md').write_text(FIX.read_text(encoding='utf-8'), encoding='utf-8')
for f in ('08.00-index.md', '08.99-change-log.md'): (c8 / f).write_text('', encoding='utf-8')
(lane / '06-theory/THEORY-MAP.md').write_text('', encoding='utf-8')
rc, out = run(RS, '--root', str(lane), '--section', '08.193', '--phrase', 'a candidate ordering, not completeness',
              '--carry', 'value only for=ratio of counts', '--carry', "central hypothesis an application=the Principal's, as the reply formulates it")
sec = out.split('## index')[0]
check('S7 C199 before V1: V1 patterns flagged', rc == 1
      and sec.count('PHRASE "a candidate ordering, not completeness"') == 3
      and sec.count('CARRY  "value only for" without "ratio of counts"') == 2
      and sec.count('CARRY  "central hypothesis an application"') == 1)

# ---- stage_cost.py ----------------------------------------------------------------------------------------
d = base / 'cost'; (d / 'sess/subagents').mkdir(parents=True, exist_ok=True)
ev = d / 'STAGE-EVENTS.tsv'
ev.write_text('w10\topen\t2026-12-04T10:00:00Z\nread\tread\t2026-12-04T10:10:00Z\nreview\treview\t2026-12-04T10:20:00Z\n', encoding='utf-8')


def msg(mid, t, inp, out):
    return json.dumps({'type': 'assistant', 'timestamp': t, 'message': {'id': mid, 'usage': {
        'input_tokens': inp, 'cache_creation_input_tokens': 0, 'cache_read_input_tokens': 0, 'output_tokens': out}}})


(d / 'sess.jsonl').write_text('\n'.join([msg('m0', '2026-12-04T09:00:00Z', 5, 5), msg('m1', '2026-12-04T10:05:00Z', 10, 1),
                                         msg('m1', '2026-12-04T10:05:01Z', 10, 1), msg('m2', '2026-12-04T10:15:00Z', 20, 2)]) + '\n',
                              encoding='utf-8')
(d / 'sess/subagents/a.jsonl').write_text(msg('s1', '2026-12-04T10:16:00Z', 100, 3) + '\n', encoding='utf-8')
rc, out = run(SC, '--events', str(ev), '--transcript', str(d / 'sess.jsonl'))
check('C1 duplicate id once; stage intervals', rc == 0 and '| read | 1 | 10 | 0 | 0 | 1 |' in out)
check('C2 before the first stamp not attributed', 'the 1 API call(s) at or before it are not attributed' in out)
check('C3 subagent included', '| review | 2 | 120 | 0 | 0 | 5 |' in out and '+1 subagent file(s)' in out)
rc, out = run(SC, '--events', str(ev)); check('C4 no transcript', rc == 2)
rc, out = run(SC, '--events', str(ev), '--transcript', str(d / 'sess.jsonl'), '--bogus', 'x'); check('C4 unknown option', rc == 2)

for n, ok in res: print(('PASS ' if ok else 'FAIL ') + n)
f = [n for n, ok in res if not ok]
print('\nall tests pass' if not f else f'\n{len(f)} failing'); sys.exit(1 if f else 0)
