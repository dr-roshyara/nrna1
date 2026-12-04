"""Checks window_briefs.py against Rulebook v1.6 and the synchronised REVIEWER-INSTRUCTIONS.md (v1.6 synchronisation,
decision record 2026-12-03T11:33:15Z, changes W-1 to W-4, tests first; first written for v1.5 on the Principal's
2026-12-02 instruction "fix window_briefs.py ... test first"). Each requirement is read from the rulebook or the instructions where they
state it, so a brief that drifts from them fails. Window-specific values are checked against settled windows
(C168: one reviewer named W1, W9 overlap; C156: the older single-reviewer form), none carried over from another.
Cases 4-5 (decision 2026-12-03T17:56:42Z): settlements counted by commit, consolidations included.
v1.7 synchronisation (decision 2026-12-04T16:50:09Z; target S9), changed before the tool: the briefs cite Rulebook v1.7 and its
file, the instructions synchronised with v1.7, and the step-2 form names the v1.7 controls of CHECK-REPORT.md (L, the line check,
line_ref_check.py; CC, the copies check, claim_copies_check.py, advisory); the requirements are read from RULEBOOK-v1.7.md.
Run: python3 -I tmp/tools/test_window_briefs.py <scratch dir>"""
import pathlib, re, shutil, subprocess, sys

W = pathlib.Path(__file__).resolve().parents[2]
TOOL = W / 'tmp/tools/window_briefs.py'
REVIEW = W / '06-theory/manuscript/review'
RB = (W / '03-methodology/RULEBOOK-v1.7.md').read_text()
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
# Step 1 (REVIEWER-INSTRUCTIONS "Step 1"): a ranked list, its length, its categories.
STEP1 = RI.split('## Step 1:')[1].split('\n## ')[0]
S1_CATS = re.findall(r'^- ([^\n]+);?$', STEP1, re.M)
S1_CATS = [c.rstrip(';.') for c in S1_CATS]
assert len(S1_CATS) >= 10 and 'concepts and definitions' in S1_CATS, 'step-1 categories changed; the test needs updating'
assert '**ranked list**' in STEP1 and 'about 10–15 lines per source' in STEP1 and 'at most one short cross-source table' in STEP1
# Step 2 (REVIEWER-INSTRUCTIONS "Step 2"): the marks and the finding types.
STEP2 = RI.split('## Step 2:')[1].split('\n## ')[0]
MARKS = re.findall(r'^- \*\*([A-Z ]+):?\*\*', STEP2, re.M)
assert set(MARKS) >= {'COVERED', 'MISSING', 'DISTORTED', 'CONTRADICTED', 'OPEN', 'JUSTIFIABLY EXCLUDED'}, MARKS
FTYPES = re.findall(r'^- \*\*(theory defect|theory omission|source defect):\*\*', STEP2, re.M)
assert len(FTYPES) == 3, FTYPES
# Report parts (REVIEWER-INSTRUCTIONS "Report").
REPORT = RI.split('## Report')[1].split('\n## ')[0]
PARTS = re.findall(r'^\d\. \*\*([^*]+?)\*\*', REPORT, re.M)
PARTS = [p.rstrip(',.:') for p in PARTS]
assert len(PARTS) == 6, PARTS
VERDICTS = re.findall(r'^- \*\*(VALIDATED|INVALID|PROVISIONAL):\*\*', RI, re.M)
assert len(VERDICTS) == 3
assert 'the step-2 reviewer checks each restatement call against the blind inventory' in RB, '§2 step 3a item 5 changed'
assert 'the falsification and challenge records (§2 step 2)' in RB, '§6.1 changed'
assert '**Refutation adequacy:**' in RI and 'judge **every** candidate R2 lists' in RI and 'A reference to a claim that does not exist' in RI
assert 'Deliver each report once, directly through the hand-back' in RI

# 1. C168, reviewer W1: a window after an overlap (W9), briefed under v1.6.
out = SCR / 'test-window-briefs-C168'
shutil.rmtree(out, ignore_errors=True)
r = run(['--window', 'C168', '--sources', 'S0621', '--section', '08.162', '--reviewer', 'W1',
         '--out-dir', str(out), '--date', '2026-12-02'])
assert r.returncode == 0, r.stderr
s1 = (out / 'BRIEF-W1-STEP1.md').read_text()
s2 = (out / 'BRIEF-W1-STEP2.md').read_text()
for name, s in (('step 1', s1), ('step 2', s2)):
    check('Rulebook v1.7' in s and '03-methodology/RULEBOOK-v1.7.md' in s, f'{name}: does not cite Rulebook v1.7 and its file')
    check('RULEBOOK-v1.6.md' not in s, f'{name}: still cites RULEBOOK-v1.6.md')
    check('v1.5' not in s, f'{name}: still names v1.5')
    check('v1.4' not in s, f'{name}: still names v1.4')
    check('WORKING-INSTRUCTIONS-IN-FORCE' not in s, f'{name}: still cites the superseded working-instructions index')
    check('synchronised with v1.7' in s, f'{name}: does not say REVIEWER-INSTRUCTIONS.md is the synchronised version')
    check('efficiency-pilot' not in s, f'{name}: still describes the efficiency pilot form')
# step 1
check('C168 W1 STEP 1: BLIND INVENTORY' in s1, 'step 1: hand-back header not derived from window and reviewer')
check('| S0621 |' in s1 and '| 80 |' in s1, 'step 1: source row or its line count missing')
check(f'Rulebook v1.7 §3, skim only a purely operational source: {SKIM}' in s1, 'step 1: skim rule not as §3 states it')  # v1.7 (corrected after the tool change: missed when the test was updated first)
check('§2 step 1a' in s1, 'step 1: the extraction list (§2 step 1a) is not named as the reference')
check('c168-w1-' in s1, 'step 1: scratch prefix not derived')
check('ranked' in s1 and 'most important first' in s1, 'step 1: the inventory is not asked for as a ranked list')
check('about 10–15 lines per source' in s1, 'step 1: the length (about 10–15 lines per source) missing')
check('at most one short cross-source table' in s1, 'step 1: the cross-source table limit missing')
for c in S1_CATS:
    check(c in s1, f'step 1: inventory category missing: {c!r}')
check('[I]' in s1, 'step 1: [I] for own judgements missing')
# step 2: object and changed theory
check('C168 W1 REVIEW REPORT' in s2, 'step 2: report header not derived')
check('STEP1-INVENTORY-W1.md' in s2 and 'SHA256-STEP1-W1.txt' in s2, 'step 2: reviewer-named inventory files missing')
for w in ('C164-S0603-S0612', 'C165-S0613', 'C166-S0614-S0619', 'C167-S0620'):
    check(f'review/{w}/SETTLEMENT.md' in s2, f'step 2: changed theory (§2 step 9) omits the settlement of {w}')
check('review/C163-S0602/SETTLEMENT.md' not in s2, 'step 2: lists a settlement made before the draft')
check('in full' in s2 and '§2 step 9' in s2, 'step 2: changed theory not stated in full (§2 step 9)')
check('X-2' not in s2, 'step 2: still sets the X-2 task (ended at v1.6; the settlement verifier replaces it, §6.5)')
check('Changed theory since the draft' in s2, 'step 2: the changed-theory listing (§2 step 9) was dropped with X-2')
check('chapter-summary and block-summary lines' in s2, 'step 2: the Part B hand review of summary lines (§6.4) missing')
check('perspective claim' in s2, 'step 2: perspective claims (§6.4 checklist) missing')
check('found under' in s2 and 'class' in s2 and 'Rulebook §10 class codes' in s2, 'step 2: the findings table lacks found under and class (§10)')
access = s2.split('## Access (binding)')[1]
for w in ('C164-S0603-S0612', 'C167-S0620'):
    check(f'{w}/SETTLEMENT.md' in access, f'step 2: {w} settlement not on the allowed list')
check('RULEBOOK-v1.7.md' in access, 'step 2: rulebook not on the allowed list')
check('line_ref_check.py' in s2 and 'claim_copies_check.py' in s2, 'step 2: the v1.7 controls L and CC of CHECK-REPORT.md not named')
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
# step 2: the REVIEWER-INSTRUCTIONS duties, each named in the brief
for m in MARKS:
    check(f'**{m}**' in s2, f'step 2: completeness mark missing: {m}')
for t in FTYPES:
    check(t in s2, f'step 2: finding type missing: {t!r}')
check('restatement call' in s2 and 'inventory' in s2 and '§2 step 3a' in s2,
      'step 2: restatement calls not checked against the inventory (§2 step 3a item 5)')
check('challenge record' in s2 and '§2 step 2' in s2, 'step 2: falsification and challenge records (§6.1) not asked for')
check('refutation adequacy' in s2.lower() and 'proof-step table' in s2, 'step 2: refutation adequacy not asked for')
check('every candidate' in s2 and 'R2' in s2, 'step 2: R2 not judged candidate by candidate')
check('claim that does not exist' in s2, 'step 2: references to missing claims not asked for')
check('new topic or fork' in s2, 'step 2: new topics and forks not asked for')
for v in VERDICTS:
    check(v in s2, f'step 2: concept verdict missing: {v}')
check('critical' in s2, 'step 2: severity scale lacks critical')
for p in PARTS:
    check(p.lower() in s2.lower(), f'step 2: report part missing: {p!r}')
check('1,200 words' in s2, 'step 2: report length missing')
check('once' in s2 and 'hand-back' in s2, 'step 2: delivery once through the hand-back missing')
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

# 4. The changed-theory list counts settlements by their commit (decision record 2026-12-03T17:56:42Z: every settlement,
#    window or consolidation, committed since the previous brief, the W9 case included). Settled cases, real records:
#    C196's draft (14:47:42Z) preceded C195's settlement commit (399f9de77, 17:46:35Z), so the brief must ask for the W9
#    recheck (C196 STAGE-EVENTS brief2: done by hand); C194's brief needed the consolidation S0651-S0684 (27ac035ba, by
#    hand) and C193 (1d47e11ff), both committed after C193's brief (22:32:22Z); C192 (22:29:48Z) before it.
for win, srcs, secn, want, notwant in (
        ('C196', 'S0706', '08.190', ['C195-S0692-S0703'], ['C194-S0685-S0691']),
        ('C194', 'S0685,S0686,S0687,S0688,S0691', '08.188', ['CONSOLIDATION-S0651-S0684', 'C193-S0683-S0684'],
         ['C192-S0678-S0682'])):
    out = SCR / f'test-window-briefs-{win}-settled'
    shutil.rmtree(out, ignore_errors=True)
    r = run(['--window', win, '--sources', srcs, '--section', secn, '--reviewer', 'W1', '--step', '2',
             '--out-dir', str(out), '--date', '2026-12-03'])
    if r.returncode != 0:
        check(False, f'{win}: step-2 brief refused: {(r.stderr or r.stdout).strip()[-200:]}')
        continue
    s2 = (out / 'BRIEF-W1-STEP2.md').read_text()
    changed = s2.split('Changed theory since the draft')[1].split('\n')[0]
    access = s2.split('## Access (binding)')[1]
    for w in want:
        check(f'review/{w}/SETTLEMENT.md' in changed, f'{win}: changed theory omits the settlement of {w}')
        check(f'{w}/SETTLEMENT.md' in access, f'{win}: {w} settlement not on the allowed list')
    for w in notwant:
        check(f'review/{w}/SETTLEMENT.md' not in changed, f'{win}: lists {w}, committed before the previous brief')
    if win == 'C196':   # §8.190 drafted 14:47:42Z, C195 committed 17:46:35Z: the draft predates the settlement (W9)
        check('drafted before these settled (W9)' in changed or 'drafted before this settled (W9)' in changed,
              'C196: the W9 recheck of the draft against C195\'s settled text is not asked for')

# 5. W9 counts the commit: a SETTLEMENT.md on disk but not committed is a window still in review.
fake = SCR / 'test-window-briefs-uncommitted'
shutil.rmtree(fake, ignore_errors=True)
(fake / 'C167-S0620').mkdir(parents=True)
(fake / 'C167-S0620' / 'STAGE-EVENTS.tsv').write_text('stage\tevent\tutc\nsettle\tedits applied\t2026-12-02T10:00:00Z\n')
(fake / 'C167-S0620' / 'SETTLEMENT.md').write_text('# C167 settlement, not committed\n')
r = run(['--window', 'C168', '--sources', 'S0621', '--section', '08.162', '--reviewer', 'W1', '--step', '2',
         '--review-dir', str(fake), '--out-dir', str(fake / 'out'), '--date', '2026-12-02'])
check(r.returncode != 0 and 'W9' in (r.stderr + r.stdout), 'W9: a step-2 brief was written while C167\'s settlement is uncommitted')

if fails:
    print('test_window_briefs: FAILED')
    for f in fails:
        print('  -', f)
    sys.exit(1)
print('test_window_briefs: all checks passed')
