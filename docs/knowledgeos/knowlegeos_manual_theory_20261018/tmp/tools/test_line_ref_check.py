#!/usr/bin/env python3
"""Test for line_ref_check.py (Rulebook v1.7 §2 step 8 and §6.5 (a), V17-10, V17-13) on synthetic sources and a synthetic book
(no corpus, no real book file is read). Written before the tool.

Usage: test_line_ref_check.py <scratch dir>     (writes a tiny repository under <scratch dir>, runs the tool on it)

Cases, each the shape of a real miss:
 (1) C198 (V1 report 9d84c8bae, E-12d): a quotation cited at a line one above the line that holds it: QUOTE flag, with the line
     that holds it named ("found at L5");
 (2) C200 (V2 report 719f6c046, X-26): references to a blank line, to a "$$" line and to a "\\boxed{" line: BLANK and MARKUP flags;
     a span whose every line is blank or markup is flagged; a span with one content line is not;
 (3) a correct reference with its quotation: no flag;
 (4) a line beyond the end of the file: RANGE flag;
 (5) a source not on the allowed list: NOT-ALLOWED flag (the file is never opened);
 (6) a book line reference "§8.1 L4" with a quotation, checked against the section file under --root;
 (7) comma lists "S0002 L1, L3" and en-dash spans "L2–3" are each read;
 (8) exit status 1 when any flag is raised, 0 when none;
 (9) a quotation that occurs twice: the occurrence nearest the cited line is named (in the real C198 case the first occurrence
     is S0716 L320, the nearest L342)."""
import pathlib, subprocess, sys

if len(sys.argv) != 2 or sys.argv[1] in ('-h', '--help'):
    print(__doc__); sys.exit(0)
R = pathlib.Path(sys.argv[1]) / 'lrc-test-root'
src = R / 'corpus'; src.mkdir(parents=True, exist_ok=True)
(src / 's1.md').write_text('\n'.join([
    '### The Kernel Must Preserve',                                  # L1
    '',                                                              # L2
    '1. **What is represented**: the state',                         # L3
    'filler',                                                        # L4
    '2. **What is not represented**: the boundary',                  # L5
    'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h',                          # L6-L13
    'What is not represented, again',                                # L14
    '']), encoding='utf-8')
(src / 's2.md').write_text('\n'.join([
    'The purpose is to prevent an invalid inference:',               # L1
    '',                                                              # L2
    '$$',                                                            # L3
    '\\text{Not represented} \\Rightarrow \\text{Does not exist}',   # L4
    '$$',                                                            # L5
    '\\boxed{',                                                      # L6
    '}',                                                             # L7
    '']), encoding='utf-8')
(src / 'secret.md').write_text('never to be opened\n', encoding='utf-8')
allowed = R / 'ALLOWED.tsv'
allowed.write_text('date\tsource_id\tpath\tsha256\tdisk\n1\tS0001\tcorpus/s1.md\tx\tmatch\n1\tS0002\tcorpus/s2.md\tx\tmatch\n', encoding='utf-8')
book = R / 'book'; ch = book / '06-theory' / 'manuscript' / 'chapter_08'; ch.mkdir(parents=True, exist_ok=True)
(ch / '08.01-sample.md').write_text('# 8.1 Sample\n\n## 8.1.3 Claims\n\n**C1. A kept distinction (Src).**\n', encoding='utf-8')
txt = R / 'under-check.md'
txt.write_text('\n'.join([
    '- case1: "What is not represented" (S0001 L4)',                 # L1: quote one line above its line (L5)
    '- case2a: the coverage point (S0002 L2)',                       # L2: blank
    '- case2b: the formula (S0002 L3)',                              # L3: markup $$
    '- case2c: the box (S0002 L6)',                                  # L4: markup \\boxed{
    '- case2d: the span (S0002 L5–7)',                               # L5: all markup
    '- case2e: the span with content (S0002 L3–5)',                  # L6: one content line, no flag
    '- case3: "What is not represented" (S0001 L5)',                 # L7: correct
    '- case4: beyond the end (S0001 L99)',                           # L8: range
    '- case5: a source not allowed (S0003 L1)',                      # L9: not allowed
    '- case6: "A kept distinction" (§8.1 L5)',                       # L10: book line, correct
    '- case6b: "A missing phrase" (§8.1 L5)',                        # L11: book line, quote absent
    '- case7: a list (S0001 L1, L3)',                                # L12: both content, no flag
    '- case9: "What is not represented" (S0001 L13)',                # L13: two occurrences (L5, L14); the nearest, L14, named
    '']), encoding='utf-8')
tool = pathlib.Path(__file__).resolve().parent / 'line_ref_check.py'
def run(*extra):
    return subprocess.run(['python3', '-I', str(tool), '--repo', str(R), '--allowed', str(allowed), '--root', str(book), *extra],
                          capture_output=True, text=True)
p = run(str(txt)); out = p.stdout
rows = [l for l in out.split('\n') if l.startswith('| ') and not l.startswith('| Kind') and not l.startswith('|---')]
def flag(kind, at, extra=''):
    return any(r.startswith(f'| {kind} ') and f'under-check.md:{at} ' in r and extra in r for r in rows)
def clean(at):
    return not any(f'under-check.md:{at} ' in r for r in rows)
checks = [
    ('(1) C198 shape: QUOTE flag at L1, the line that holds it named', flag('QUOTE', 1, 'found at L5')),
    ('(2a) blank line flagged', flag('BLANK', 2)),
    ('(2b) "$$" line flagged as markup', flag('MARKUP', 3)),
    ('(2c) "\\boxed{" line flagged as markup', flag('MARKUP', 4)),
    ('(2d) a span of markup only flagged', flag('MARKUP', 5)),
    ('(2e) a span with a content line not flagged', clean(6)),
    ('(3) a correct reference with its quotation not flagged', clean(7)),
    ('(4) a line beyond the end flagged', flag('RANGE', 8)),
    ('(5) a source not on the allowed list flagged', flag('NOT-ALLOWED', 9)),
    ('(6) a correct book line reference not flagged', clean(10)),
    ('(6b) a book line reference whose quotation is absent flagged', flag('QUOTE', 11)),
    ('(7) a comma list of content lines not flagged', clean(12)),
    ('(9) with two occurrences, the one nearest the cited line is named (real C198: L342, not L320)', flag('QUOTE', 13, 'found at L14')),
    ('(8) exit status 1 when flags are raised', p.returncode == 1),
    ('(5b) the file not on the list was never named in the output', 'secret.md' not in out),
]
txt2 = R / 'clean.md'; txt2.write_text('- fine: "What is not represented" (S0001 L5)\n', encoding='utf-8')
checks.append(('(8b) exit status 0 when no flag', run(str(txt2)).returncode == 0))
for lab, ok in checks: print(('PASS ' if ok else 'FAIL ') + lab)
if not all(ok for _, ok in checks):
    print('\n--- tool output ---\n' + out + p.stderr); sys.exit(1)
print('\nall checks pass')
