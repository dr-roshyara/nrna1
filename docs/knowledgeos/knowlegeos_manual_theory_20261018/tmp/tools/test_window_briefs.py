"""Checks window_briefs.py against Rulebook v1.5 and the amended REVIEWER-INSTRUCTIONS.md (the Principal,
2026-12-02: "fix window_briefs.py to produce v1.5-compliant briefs, test first, verified against RULEBOOK-v1.5.md and
the amended REVIEWER-INSTRUCTIONS.md"). Each requirement is read from the rulebook or the instructions where they
state it, so a brief that drifts from them fails. Window-specific values are checked against settled windows
(C168: one reviewer named W1, W9 overlap; C156: the older single-reviewer form), none carried over from another.
Run: python3 -I tmp/tools/test_window_briefs.py <scratch dir>"""
import pathlib, re, shutil, subprocess, sys

W = pathlib.Path(__file__).resolve().parents[2]
TOOL = W / 'tmp/tools/window_briefs.py'
REVIEW = W / '06-theory/manuscript/review'
RB = (W / '03-methodology/RULEBOOK-v1.5.md').read_text()
RI = (W / '03-methodology/REVIEWER-INSTRUCTIONS.md').read_text()
SCR = pathlib.Path(sys.argv[1])
fails = []


def check(cond, msg):
    if not cond:
        fails.append(msg)


def run(args):
    return subprocess.run([sys.executable, '-I', str(TOOL)] + args, capture_output=True, text=True)


def need(pattern, text, name):
    m = re.search(pattern, text)
    if not m:
        sys.exit(f'test_window_briefs: cannot read {name} from the rulebook or instructions; the test needs updating')
    return m.group(1)


# Requirements, as the rulebook and the instructions state them.
SKIM = need(r'purely operational\*\* \(([^)]*)\)', RB, 'the skim list (§3)')
CHECKLIST = need(r'\*\*the checklist of recurring defects:\*\* (.*)', RB, 'the checklist (§6.4)')
CHECK_ITEMS = ['an existing settled home missed or its qualification dropped', 'home misapplied or source narrowed',
               'lineage stated beyond its evidence', 'an extraction item of §2 step 1a missing from the reconstruction',
               'unhomed']
for it in CHECK_ITEMS:
    assert it in CHECKLIST or it in RI, f'the rulebook no longer states {it!r}; the test needs updating'
CLASSES = need(r'findings also by class \(([^)]*)\)', RB, 'the finding classes (§10)')
CLASS_LIST = [c.strip() for c in CLASSES.split(',')]
assert '**before**' in RB and '**before**' in RI, 'Part B order no longer stated'
assert 'hand-found drops' in RB, 'Part B record no longer stated'
assert re.search(r'every review brief lists them as changed theory, \*\*in full\*\*', RB), '§2 step 9 changed'
assert 'the next brief only after the current window settles' in RB, 'W9 changed'

# 1. C168, reviewer W1: a v1.5 window after an overlap (W9).
out = SCR / 'test-window-briefs-C168'
shutil.rmtree(out, ignore_errors=True)
r = run(['--window', 'C168', '--sources', 'S0621', '--section', '08.162', '--reviewer', 'W1',
         '--out-dir', str(out), '--date', '2026-12-02'])
assert r.returncode == 0, r.stderr
s1 = (out / 'BRIEF-W1-STEP1.md').read_text()
s2 = (out / 'BRIEF-W1-STEP2.md').read_text()
for name, s in (('step 1', s1), ('step 2', s2)):
    check('Rulebook v1.5' in s and '03-methodology/RULEBOOK-v1.5.md' in s, f'{name}: does not cite Rulebook v1.5 and its file')
    check('v1.4' not in s, f'{name}: still names v1.4')
    check('WORKING-INSTRUCTIONS-IN-FORCE' not in s, f'{name}: still cites the superseded working-instructions index')
    check('amended with v1.5' in s, f'{name}: does not say REVIEWER-INSTRUCTIONS.md is the amended version')
    check('efficiency-pilot' not in s, f'{name}: still describes the efficiency pilot form')
# step 1
check('C168 W1 STEP 1: BLIND INVENTORY' in s1, 'step 1: hand-back header not derived from window and reviewer')
check('| S0621 |' in s1 and '| 80 |' in s1, 'step 1: source row or its line count missing')
check(f'Rulebook v1.5 §3, skim only a purely operational source: {SKIM}' in s1, 'step 1: skim rule not as §3 states it')
check('§2 step 1a' in s1, 'step 1: the extraction list (§2 step 1a) is not named as the reference')
check('c168-w1-' in s1, 'step 1: scratch prefix not derived')
# step 2: object and changed theory
check('C168 W1 REVIEW REPORT' in s2, 'step 2: report header not derived')
check('STEP1-INVENTORY-W1.md' in s2 and 'SHA256-STEP1-W1.txt' in s2, 'step 2: reviewer-named inventory files missing')
for w in ('C164-S0603-S0612', 'C165-S0613', 'C166-S0614-S0619', 'C167-S0620'):
    check(f'review/{w}/SETTLEMENT.md' in s2, f'step 2: changed theory (§2 step 9) omits the settlement of {w}')
check('review/C163-S0602/SETTLEMENT.md' not in s2, 'step 2: lists a settlement made before the draft')
check('in full' in s2 and '§2 step 9' in s2, 'step 2: changed theory not stated in full (§2 step 9)')
check('X-2' in s2 and 'settlement-edit row' in s2, 'step 2: X-2 rows of the previous settlements not to be checked')
access = s2.split('## Access (binding)')[1]
for w in ('C164-S0603-S0612', 'C167-S0620'):
    check(f'{w}/SETTLEMENT.md' in access, f'step 2: {w} settlement not on the allowed list')
check('RULEBOOK-v1.5.md' in access, 'step 2: rulebook not on the allowed list')
# step 2: the form and the duties
check('§2 step 1a' in s2 and 'Across' in s2, 'step 2: reconstruction (§2 step 1a) and Across not asked for')
check('§2 step 1b' in s2 and 'TODO.md' in s2, 'step 2: unhomed entries (§2 step 1b) not asked for')
check('draft event' in s2, 'step 2: the draft event before step 1 (§3) not named')
for it in CHECK_ITEMS:
    check(it in s2, f'step 2: checklist item missing: {it!r}')
for c in CLASS_LIST:
    check(c in s2, f'step 2: finding class missing: {c!r}')
check(re.search(r'by hand \*\*before\*\* reading', s2) is not None, 'step 2: Part B order (by hand before the flags) missing')
check('hand-found drops the tool also found' in s2, 'step 2: Part B record of hand-found drops missing')
check('§6.4' in s2, 'step 2: Part B and the checklist not tied to §6.4')
check('(C1–C2; §8.162.3 by source)' in s2, 'step 2: claim range not derived')
# copy list: fresh from the current book
cl = (out / 'COPY-LIST-STEP2.txt').read_text().splitlines()
sec = next((W / '06-theory/manuscript/chapter_08').glob('08.162-*.md')).relative_to(W.parents[2]).as_posix()
check(sec in cl, 'copy list: lacks the section under review')
for f in sorted((W / '06-theory/manuscript/chapter_08').iterdir()):
    if f.is_file():
        check(f.relative_to(W.parents[2]).as_posix() in cl, f'copy list: lacks {f.name}')
check(not any('/review/' in l for l in cl), 'copy list: holds a review folder file')
check(not any('/tmp/tools/' in l and '-run-' in l for l in cl), 'copy list: holds a tool run output')

# 2. W9: no step-2 brief while the previous window is in review.
fake = SCR / 'test-window-briefs-w9'
shutil.rmtree(fake, ignore_errors=True)
(fake / 'C167-S0620').mkdir(parents=True)
(fake / 'C167-S0620' / 'STAGE-EVENTS.tsv').write_text('stage\tevent\tutc\n')
r = run(['--window', 'C168', '--sources', 'S0621', '--section', '08.162', '--reviewer', 'W1', '--step', '2',
         '--review-dir', str(fake), '--out-dir', str(fake / 'out'), '--date', '2026-12-02'])
check(r.returncode != 0 and 'W9' in (r.stderr + r.stdout), 'W9: a step-2 brief was written while C167 is unsettled')
r = run(['--window', 'C168', '--sources', 'S0621', '--reviewer', 'W1', '--step', '1',
         '--review-dir', str(fake), '--out-dir', str(fake / 'out'), '--date', '2026-12-02'])
check(r.returncode == 0, 'W9: step 1 refused, but step 1 needs no settlement')

# 3. C156: window-specific values derived, none carried over (the earlier test's checks).
out = SCR / 'test-window-briefs-C156'
shutil.rmtree(out, ignore_errors=True)
r = run(['--window', 'C156', '--sources', 'S0568,S0569,S0570', '--section', '08.150', '--out-dir', str(out),
         '--date', '2026-11-30'])
assert r.returncode == 0, r.stderr
s2 = (out / 'BRIEF-W-STEP2.md').read_text()
for want in ['C156 REVIEW REPORT', '(C1–C2; §8.150.3 by source)', 'C156-S0568-S0570/COPY-LIST-STEP2.txt',
             'c156-w-*.txt', 'S0568, S0569 and S0570', 'C155-S0565-S0567/SETTLEMENT.md', '5. C2:']:
    check(want in s2, f'C156 step 2 lacks {want!r}')
for stale in ['C155 REVIEW', 'c155-w', '§8.149.3', 'C1–C3', '§08.']:
    check(stale not in s2, f'C156 step 2 carries {stale!r}')

if fails:
    print('test_window_briefs: FAILED')
    for f in fails:
        print('  -', f)
    sys.exit(1)
print('test_window_briefs: all checks passed')
