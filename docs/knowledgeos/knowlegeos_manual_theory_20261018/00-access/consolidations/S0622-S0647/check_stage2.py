#!/usr/bin/env python3
"""The GE's check of stage 2 of consolidation S0622-S0647 against the approved proposal (0567d6547) and the
Principal's answers Q1-Q9 (decision record, addendum of the approval). Written before inspecting the edits'
content. Tests that the approved items are present and that nothing outside the approved areas changed;
it does not re-judge the corrections. Exit 0 = all pass."""
import pathlib, re, subprocess, sys

HERE = pathlib.Path(__file__).resolve().parent
LANE = HERE.parents[2]
PROP, END = '0567d6547', 'e50ba910a'
STAGE2 = ['c2885029c', '3f86bb2e8', '6f6f604ba', 'c212f0fca', 'e50ba910a']
MS = LANE / '06-theory/manuscript'
CONS = MS / 'review/CONSOLIDATION-S0622-S0647'
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
def git(*a): return subprocess.run(['git', *a], cwd=LANE, capture_output=True, text=True, check=True).stdout
def read(p): return (LANE / p).read_text(encoding='utf-8')
def one(glob): return next((MS).glob(glob)).read_text(encoding='utf-8')

pre = git('rev-parse', '--show-prefix').strip()
changed = set()
for c in STAGE2:
    changed |= {p for p in git('show', '--name-only', '--format=', c).splitlines() if p}
lane = sorted(p[len(pre):] for p in changed if p.startswith(pre))
outside = sorted(p for p in changed if not p.startswith(pre))
allowed_re = re.compile(r'^06-theory/(CONCEPT-REGISTER\.tsv|THEORY-MAP\.md|HANDOVER-S0651\.md|manuscript/('
                        r'BOOK-OUTLINE\.md|SUMMARIES/0[458]\.SUMMARY\.md|chapter_0[1458]/[^/]+|'
                        r'review/(CONSOLIDATION-S0622-S0647/(SETTLEMENT\.md|STAGE2-PART-[123]\.md)|'
                        r'C1(7[5-9]|8[0-5])-[^/]+/[^/]+|CARRY-TO-S0651-ONWARD\.md)))$')
check('S1 the stage-2 commits change only approved areas of the lane',
      not [p for p in lane if not allowed_re.match(p)], [p for p in lane if not allowed_re.match(p)][:5])
check('S2 outside the lane only the CONTEXT entry', outside == ['.claude/CONTEXT.md'], outside)
check('S3 no rule, method, tool, copy or proposal file changed',
      not [p for p in lane if p.startswith(('03-methodology/', 'tmp/', '00-access/')) or 'BOOK-UNDER-REVIEW' in p
           or p.endswith(('SETTLEMENT-PROPOSAL.md', 'TRACEABILITY.tsv'))])
check('S4 the proposal itself unchanged since approval', git('diff', '--name-only', PROP, END, '--',
      str(CONS / 'SETTLEMENT-PROPOSAL.md'), str(CONS / 'TRACEABILITY.tsv')).strip() == '')

s159, s161, s156 = one('chapter_08/08.159-*'), one('chapter_08/08.161-*'), one('chapter_08/08.156-*')
check('S5 B5: the four deferrals with their own conditions; "Speculative"', 'Speculative' in s159 and 'L165–170' in s159)
check('S6 B7: the source\'s reconciliation "waiting" recorded', re.search(r"waiting", s159) is not None and 'L272' in s159)
check('S7 C1: "Partially" at L22 and L19 (three partials)', s159.count('Partially') >= 2)
check('S8 C4: "silently become universal" restored', 'silently become universal' in s161)
check('S9 B4: the phrase W-05 named is gone from §8.156', 'the book removed it only by separating two senses' not in s156)
s176 = one('chapter_08/08.176-*')
check('S10 S0916 anchor corrected at §8.176', '[S0916 L85]' in s176 and '"knowledge time" [S0916 L87]' not in s176)
st = read('06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/SETTLEMENT.md')
check('S11 settlement record: SCOPE §2.4 correction (the exclusion is the listed files only)',
      'EXCLUDED-CORPUS.tsv' in st and re.search(r'not (the )?(an? )?(range|exclusion)', st) is not None)
check('S12 settlement record names the three highs', all(k in st for k in ['I48', 'B-01', 'B-02']))
check('S13 Q3: BOOK-OUTLINE wording "dispatch record; not verified"', 'dispatch record; not verified' in read('06-theory/manuscript/BOOK-OUTLINE.md'))
check('S14 Q7: a Ch. 4 TODO row for map L488, L501, L503', all(k in one('chapter_04/TODO.md') for k in ['L488', 'L501', 'L503']))
cr = read('06-theory/manuscript/review/CARRY-TO-S0651-ONWARD.md')
check('S15 Q5: finding 10 carried to the consolidation holding §8.104–§8.105', '§8.104' in cr and '§8.105' in cr)
check('S16 Q1 and Q6 carried', 'A-23' in cr and re.search(r'one reviewer', cr + st) is not None)
ho = read('06-theory/HANDOVER-S0651.md')
check('S17 Q9: handover: next S0651, fresh session, the Principal\'s approval quoted', 'next S0651' in ho and 'fresh' in ho and 'Q9' in ho)
pos = subprocess.run([sys.executable, '-I', str(LANE / 'tmp/tools/close_source.py'), '--position'], cwd=LANE,
                     capture_output=True, text=True).stdout
check('S18 the gate reset: 0 of 25 since S0647; next S0651', '0 of 25' in pos and 'next in order: S0651' in pos, pos[:160])
check('S19 X-2 rows kept at this settlement (Q8)', 'X-2' in st)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
