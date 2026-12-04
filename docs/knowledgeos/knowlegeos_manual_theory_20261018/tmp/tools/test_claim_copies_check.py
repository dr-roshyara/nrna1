#!/usr/bin/env python3
"""Test for claim_copies_check.py (Rulebook v1.7 §4, "One home per claim"; V17-08) on a synthetic book (no real book file is read).
Written before the tool.

Usage: test_claim_copies_check.py <scratch dir>     (writes a tiny book under <scratch dir>, runs the tool on it)

The tool lists, for every claim in scope, each copy and the qualifying words of the home it lacks. The qualifying words are the
closed set of §4 (only · in form · in direction · in part · conditionally · for X after an agreement word; extension: on condition ·
not shown · not adopted · Int step), taken from the claim's header. Copies (§4): the section title, the .1 items, .5 and .6, status and
header lines, the chapter index row, the theory-map line, the change-log row (its "before" column is not a copy), chapter and block
summaries. .2 and .4 are neither home nor copy. A copy that only points (claim ID and §) is not flagged.

Cases:
 (1) every claim form is parsed, not only "**Cn." (the lesson of Part A at S0685-S0723, GE-CHECK-BRIEFS.md correction 954381de0):
     C1, R2, "Result B1", M3, T4 in the synthetic section, each with a qualifier in its header, each listed as a qualified claim;
 (2) a copy lacking the home's qualifier is flagged, at each site: title, .1, .5, .6, status line, index row, theory-map line,
     change-log "now reads" column, summary line;
 (3) a copy carrying the qualifier is not flagged;
 (4) a restatement in .2 or .4 is not flagged (neither home nor copy);
 (5) a change log's "before" column lacking the qualifier is not flagged;
 (6) a pointer ("§8.1 C1") without restating words is not flagged;
 (7) a claim with no qualifier in its header yields no flag, even where a copy restates it;
 (8) "for X" after an agreement word is a key ("agreed for the kernel");
 (9) exit status 1 when any flag is raised, 0 when none; the tool reads nothing outside --root;
 (10) a bold line reference such as "**L179 (as it stood):** … only …" is not a claim (real case: §9.19 L1, found on the frozen copy
      at S0685-S0723); claim IDs carry one or two digits."""
import pathlib, subprocess, sys

if len(sys.argv) != 2 or sys.argv[1] in ('-h', '--help'):
    print(__doc__); sys.exit(0)
R = pathlib.Path(sys.argv[1]) / 'ccc-test-root'
M = R / '06-theory' / 'manuscript'; ch = M / 'chapter_08'; ch.mkdir(parents=True, exist_ok=True)
(M / 'SUMMARIES').mkdir(parents=True, exist_ok=True)
sec = ch / '08.01-sample.md'
sec.write_text('\n'.join([
    '# 8.1 The ledger keeps lineage across sessions',                                   # L1  title: lacks "in form" (C1)
    '',                                                                                 # L2
    'Status: settled; the ledger keeps lineage across sessions.',                       # L3  status: lacks "in form" (C1)
    '',                                                                                 # L4
    '## 8.1.1 In plain language',                                                       # L5
    '- The gatekeeper refuses unsigned writes.',                                        # L6  .1: lacks "conditionally" (R2)
    '- The ledger keeps lineage across sessions in form.',                              # L7  .1: carries "in form" (C1)
    '',                                                                                 # L8
    '## 8.1.2 The source on its own terms',                                             # L9
    '- The ledger keeps lineage across sessions.',                                      # L10 .2: not a copy
    '',                                                                                 # L11
    '## 8.1.3 Claims',                                                                  # L12
    '**C1. The ledger keeps lineage across sessions, in form (Src).**',                 # L13 home C1: in form
    'Body of C1.',                                                                      # L14
    '**R2. The gatekeeper refuses unsigned writes conditionally (Ded).**',              # L15 home R2: conditionally
    'Body of R2.',                                                                      # L16
    '**Result B1, restated: the evaluator weighs grades only (Ded).**',                 # L17 home B1: only
    '**M3. The archive stays readable, agreed for the kernel (Int).**',                 # L18 home M3: for the kernel
    '**T4. The migration preserves identifiers, not shown (Hyp).**',                    # L19 home T4: not shown
    '**C5. The scheduler orders jobs by deadline (Src).**',                             # L20 home C5: no qualifier
    '',                                                                                 # L21
    '## 8.1.4 Open questions',                                                          # L22
    '- Does the gatekeeper refuse unsigned writes?',                                    # L23 .4: not a copy
    '',                                                                                 # L24
    '## 8.1.5 Supporting devices',                                                      # L25
    '- The evaluator weighs grades.',                                                   # L26 .5: lacks "only" (B1)
    '- The scheduler orders jobs by deadline.',                                         # L27 .5: C5 unqualified, no flag
    '',                                                                                 # L28
    '## 8.1.6 What does not hold',                                                      # L29
    '- The archive stays readable everywhere.',                                         # L30 .6: lacks "for the kernel" (M3)
    '- See §8.1 C1.',                                                                   # L31 .6: pointer, no flag
    '**L179 (as it stood): the evaluator weighs grades only.**',                        # L32 not a claim (qualifier inside the bold)
    '']), encoding='utf-8')
(ch / '08.00-index.md').write_text('| § | File | Summary |\n|---|---|---|\n'
    '| 8.1 | `08.01-sample.md` | the migration preserves identifiers |\n', encoding='utf-8')   # index row: lacks "not shown" (T4)
(ch / '08.99-change-log.md').write_text('| Date | Section | Note removed from the prose (verbatim) | Now reads |\n|---|---|---|---|\n'
    '| 2026-12-01 | §8.1 | the gatekeeper refuses unsigned writes | the gatekeeper refuses unsigned writes conditionally |\n'  # before lacks; now carries
    '| 2026-12-02 | §8.1 | the evaluator weighs grades only | the evaluator weighs grades |\n', encoding='utf-8')          # now lacks "only" (B1)
(R / '06-theory' / 'THEORY-MAP.md').write_text('- **§8.1** the ledger keeps lineage across sessions; the archive stays readable, agreed for the kernel.\n',
    encoding='utf-8')                                                                    # map: lacks "in form" (C1); carries M3's
(M / 'SUMMARIES' / '08.SUMMARY.md').write_text('- **§8.1.** The migration preserves identifiers; the scheduler orders jobs by deadline.\n',
    encoding='utf-8')                                                                    # summary: lacks "not shown" (T4)
(R / 'outside.md').write_text('never read\n', encoding='utf-8')

tool = pathlib.Path(__file__).resolve().parent / 'claim_copies_check.py'
def run(*extra):
    return subprocess.run(['python3', '-I', str(tool), '--root', str(R), *extra], capture_output=True, text=True)
p = run('--section', '08.01'); out = p.stdout
rows = [l for l in out.split('\n') if l.startswith('| ') and not l.startswith('| Claim') and not l.startswith('|---')]
def flag(claim, site, key):
    return any(r.startswith(f'| {claim} ') and f'| {site} ' in r and key in r for r in rows)
def none_at(site, claim=None):
    return not any(f'| {site} ' in r and (claim is None or r.startswith(f'| {claim} ')) for r in rows)
checks = [
    ('(1) every claim form listed as qualified: C1 R2 B1 M3 T4', all(f'{c}' in out.split('Qualified claims:')[-1].split('\n')[0]
                                                                       for c in ('C1', 'R2', 'B1', 'M3', 'T4')) if 'Qualified claims:' in out else False),
    ('(2a) title lacks "in form" (C1)', flag('C1', 'title L1', 'in form')),
    ('(2b) status line lacks "in form" (C1)', flag('C1', 'status L3', 'in form')),
    ('(2c) .1 item lacks "conditionally" (R2)', flag('R2', '.1 L6', 'conditionally')),
    ('(2d) .5 item lacks "only" (B1)', flag('B1', '.5 L26', 'only')),
    ('(2e) .6 item lacks "for the kernel" (M3)', flag('M3', '.6 L30', 'for the kernel')),
    ('(2f) index row lacks "not shown" (T4)', flag('T4', 'index', 'not shown')),
    ('(2g) theory-map line lacks "in form" (C1)', flag('C1', 'map', 'in form')),
    ('(2h) change-log "now reads" lacks "only" (B1)', flag('B1', 'change-log', 'only')),
    ('(2i) summary line lacks "not shown" (T4)', flag('T4', 'summary', 'not shown')),
    ('(3) .1 L7 carries "in form": not flagged', none_at('.1 L7')),
    ('(3b) map line carries M3\'s "for the kernel": no M3 flag at map', not flag('M3', 'map', 'for the kernel')),
    ('(4) .2 and .4 restatements not flagged', all(f'L{n} ' not in r for r in rows for n in (10, 23))),
    ('(5) change-log "before" column not flagged for R2', not flag('R2', 'change-log', 'conditionally')),
    ('(6) pointer "§8.1 C1" not flagged', none_at('.6 L31')),
    ('(7) unqualified C5 never flagged', not any(r.startswith('| C5 ') for r in rows)),
    ('(9) exit status 1 when flags raised', p.returncode == 1),
    ('(10) "**L179 (as it stood):**" not a claim', 'L179' not in out),
    ('(9b) nothing outside --root named', 'outside.md' not in out),
]
sec.write_text('# 8.1 Clean\n\n## 8.1.3 Claims\n**C1. The ledger keeps lineage, in form (Src).**\n', encoding='utf-8')
for f in ('08.00-index.md', '08.99-change-log.md'): (ch / f).write_text('', encoding='utf-8')
(R / '06-theory' / 'THEORY-MAP.md').write_text('', encoding='utf-8'); (M / 'SUMMARIES' / '08.SUMMARY.md').write_text('', encoding='utf-8')
checks.append(('(9c) exit status 0 when no flag', run('--section', '08.01').returncode == 0))
for lab, ok in checks: print(('PASS ' if ok else 'FAIL ') + lab)
if not all(ok for _, ok in checks):
    print('\n--- tool output ---\n' + out + p.stderr); sys.exit(1)
print('\nall checks pass')
