#!/usr/bin/env python3
"""GE string check of the C201 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 83f5ec1c...), written before they are applied.
For each fix: the new wording is present in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes: E-07, E-08, E-37, N-2 (W10), R-1..R-5 (§8.195), R-6..R-8 and §3 Q21 (SETTLEMENT).
Usage: python3 -I 03-methodology/checks/check_c201_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
R = L / '06-theory/manuscript/review/C201-S0724-S0730'
S = next((L / '06-theory/manuscript/chapter_08').glob('08.195-*.md'))
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
sec, st, w10 = t(S), t(R / 'SETTLEMENT.md'), t(R / 'W10-DEPENDENCY.md')
F = [  # (id, text, old (must be gone, None if not checked), new (must be present))
 ('E-07', sec, 'the window\'s definition says only that a dimension can be a relationship', 'the window\'s lists of what a dimension can be say only that a dimension can be a relationship'),
 ('E-08', sec, 'its last sentence and the summary of it favour the second', 'its closing sentence on the Zero Lens and the summary of it favour the second'),
 ('E-37', sec, 'and showing it needs D* known, which S0730 doubts ("We generally cannot.", L513)', 'and showing it would show D_t = D*, which S0730 says we cannot generally know ("We generally cannot.", L513)'),
 ('N-2', w10, None, 'F16 and T9-14 were not listed. T5-08 (C3), listed above as "may be reached", was reached. They are inputs, not decided here.'),
 ('R-1', sec, 'recursive dimensions an unbounded D* only on a never-ending refinement, and then countable [Ded, under the stated reading]', 'recursive dimensions an unbounded D* only on a never-ending refinement or infinitely many roots, and then a countable node set [Ded, under the stated reading]'),
 ('R-2', sec, 'an unbounded D* only on a refinement that never ends, and then a countable node set, D* read as the set of nodes', 'an unbounded D* only on a refinement that never ends or infinitely many roots, and then a countable node set, D* read as the set of nodes'),
 ('R-3', sec, 'and then a countable one (C2)', 'and then a countable node set, D* read as the set of nodes (C2)'),
 ('R-4', sec, 'from the existential licence (E10)', 'from the existential statement with E10\'s licence'),
 ('R-5', sec, 'so the dimension is then named in the sense of (1), a known gap; whether every such description denotes is open', 'so the dimension is then named in the sense of (1), a known gap only where its membership in D* ∖ D_t is established, a hypothesis where it is uncertain; whether every such description denotes is open'),
 ('R-7', st, 'Section-only: index 210, map 369. Both updated (I-1, M-1).', 'index 210 is not listed by the tool. Index 210 and map 369 updated (I-1, M-1).'),
 ('R-8', st, 'Edits E 42,', 'Edits E 44 (the numbers E-01 to E-42, with E-15b and the pair E-32a, E-32b)'),
 ('Q21', st, 'a source error, not relied on; recorded here only', 'a source inconsistency; the book quotes L485 as what Q21 records (.2, Across) and draws no result from either status; recorded here only.'),
]
R_ = []
rep = hashlib.sha256((R / 'VERIFIER-REPORT-V1.md').read_bytes()).hexdigest()
R_.append(('V0', rep.startswith('83f5ec1c'), 'V1 report unchanged since saved'))
for i, txt, old, new in F:
    R_.append((i, new in txt and (old is None or old not in txt), 'new present' + ('' if old is None else ', old gone')))
w2 = next((l for l in st.splitlines() if l.startswith('| W1-02 ')), '')
R_.append(('R-6', w2 and 'E-20' not in w2, 'SETTLEMENT §1 W1-02 row no longer lists E-20'))
for c, ok, lab in R_: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
f = [c for c, ok, _ in R_ if not ok]; print('\nall checks pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
