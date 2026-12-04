#!/usr/bin/env python3
"""GE string check of the expected wording of Part 1's #54 and #56 (Rulebook v1.6 §6.5 item 1 (c); the Principal's decision
2026-12-04T14:38:05Z), written before the fix. Expected wording: the second verifier's exact fixes (VERIFIER-REPORT-PART-1-V2.md §1,
sha256 b97a9db4...). Evidence of strings, never of fidelity.
F1 §9.8 L22 holds the #54 wording, and no longer the old "the order at ties (F26) and a root fixing" form
F2 §9.9 L22 holds the #56 wording, and no longer the old "correct, and that regress ends" form
F3 09.99 L142's and L144's "Now reads" cells equal the working §9.8 L22 and §9.9 L22 (bars unescaped)
F4 the second verifier's report is unchanged (sha256)
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_part1_fixes_54_56.py"""
import hashlib, pathlib, sys
H = pathlib.Path(__file__).resolve().parent; L = H.parents[2]; C9 = L / '06-theory/manuscript/chapter_09'
R = L / '06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/VERIFIER-REPORT-PART-1-V2.md'
W54 = ("given a defined evaluator (CE* on D, for Θ_f), the order at ties (F26), a root fixing the policy in force (F31), and a cut that "
       "crosses no recorded loss which drops identities *(Lemma D's premises carried at the consolidation S0685–S0723, A-06, Part 1 verifier §3)*")
W56 = ("but only if someone the system accepts says which past outcomes were correct (and that regress ends at a root set by an act), or "
       "the relying party accepts them under its own policy (a premise)")
l8 = (C9 / '09.08-is-history-a-primitive.md').read_text(encoding='utf-8').split('\n')[21]
l9 = (C9 / '09.09-is-trust-a-primitive.md').read_text(encoding='utf-8').split('\n')[21]
cl = (C9 / '09.99-change-log.md').read_text(encoding='utf-8').split('\n')
def now(row):
    cells = [c.strip() for c in row.replace('\\|', '\x00').strip().strip('|').split('|')]
    return cells[3].replace('\x00', '|') if len(cells) >= 4 else ''
res = [('F1 §9.8 L22 holds #54', W54 in l8 and 'the order at ties (F26) and a root fixing' not in l8),
       ('F2 §9.9 L22 holds #56', W56 in l9 and 'were correct, and that regress ends' not in l9),
       ('F3 09.99 L142/L144 now-reads equal the working lines', now(cl[141]) == l8.strip() and now(cl[143]) == l9.strip()),
       ('F4 second verifier report unchanged', hashlib.sha256(R.read_bytes()).hexdigest().startswith('b97a9db463bc6739'))]
for lab, v in res: print(('PASS ' if v else 'FAIL ') + lab)
sys.exit(0 if all(v for _, v in res) else 1)
