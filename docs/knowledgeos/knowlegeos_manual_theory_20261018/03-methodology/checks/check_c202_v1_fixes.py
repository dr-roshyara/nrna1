#!/usr/bin/env python3
"""GE string check of the C202 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 c0558a97...), written before they are applied.
For each fix: the new wording is present in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes (V1 §3): F-1 (four sites, §8.117 C2), F-2, F-2b, F-3, F-4 (C1 header, *Lifecycle*), F-5, F-6, F-7, F-8 (§8.196);
F-9 (index row 211); F-10 (change-log row C202); (e) (§8.196 References). Before writing, the GE confirmed that each old
string occurs exactly once in its file (2026-12-04, on the draft as handed over).
Usage: python3 -I 03-methodology/checks/check_c202_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C202-S0731-S0736'
S = next(C8.glob('08.196-*.md'))
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
sec, idx, cl = t(S), t(C8 / '08.00-index.md'), t(C8 / '08.99-change-log.md')
A = ' and through attribution D cannot check (§8.117 C2)'
F = [  # (id, text, old (must be gone), new (must be present))
 ('F-1 title', sec, 'designated outside it (§8.117 C2) and "AI proposes; authorized actors approve" (§8.23 C9); a Knower',
  'designated outside it' + A + ' and "AI proposes; authorized actors approve" (§8.23 C9); a Knower'),
 ('F-1 C2 Legitimacy', sec, 'designated outside it (§8.117 C2).', 'designated outside it' + A + '.'),
 ('F-1 C3 header', sec, 'designated outside it (§8.117 C2) and with "AI proposes; authorized actors approve" (§8.23 C9), "The **human remains',
  'designated outside it' + A + ' and with "AI proposes; authorized actors approve" (§8.23 C9), "The **human remains'),
 ('F-1 C3 body', sec, 'designated outside it (§8.117 C2), and with "AI proposes; authorized actors approve" (§8.23 C9). The definition',
  'designated outside it' + A + ', and with "AI proposes; authorized actors approve" (§8.23 C9). The definition'),
 ('F-2', sec, 'the earlier reply itself already keeps the recording system apart from the Knower, so the deduction restates',
  'the earlier reply itself already keeps the recording system apart from the philosophical Knower, so the deduction restates'),
 ('F-2b', sec, 'S0733 itself keeps its architectural observer from the Knower (S0733 L927–951).',
  'S0733 itself keeps its architectural observer from the philosophical Knower (S0733 L927–951), while its tuples still write "N = Knower/Observer" (S0733 L76).'),
 ('F-3', sec, "observation with observer, context, time and purpose in direction with the entry's producer, time and content (§9.18 L111) and a variant within the line of S0724's Fact (§8.195 C1), ",
  "observation with observer, context, time and purpose, and Fact = Proposition + Observation + Context + Time + Provenance, \"**Candidate domain definition — not yet final.**\" (S0733 L381), in direction with the entry's producer, time and content (§9.18 L111) and a variant within the line of S0724's Fact (§8.195 C1), "),
 ('F-4 C1 header', sec, 'an undocumented dependency found later, in direction with "historically valid" well founded on the evidence, a change of evidence, not CON-0156\'s case (§8.190 C3), and with "previously unknown ≠ previously absent" (§8.194 C1)',
  'an undocumented dependency found later, S0733 not saying whether it existed on Monday, in direction, if it did, with "historically valid" well founded on the evidence, a change of evidence, not CON-0156\'s case (§8.190 C3), and with "previously unknown ≠ previously absent" (§8.194 C1)'),
 ('F-4 Lifecycle', sec, '(L1074–1088), the world unchanged, so *in direction* with "historically valid"',
  '(L1074–1088), S0733 not saying whether it existed on Monday, so, if it did, *in direction* with "historically valid"'),
 ('F-5', sec, 'and does not derive [Ded]; S0733 likewise motivates it', 'and does not derive [Int]; S0733 likewise motivates it'),
 ('F-6', sec, "a design candidate with no counterpart in D, not adopted. S0731's understanding",
  "a design candidate, in part in direction with S0723's Observer ≠ Observation ≠ KnowledgeState and the producer kept apart from its entry (§8.194 C3; §9.18 L111), the other separations with no counterpart in D, not adopted. S0731's understanding"),
 ('F-7', sec, 'The "Semantic Proposition", the smallest unit "that can carry an independently meaningful claim about an observation" (L537–549):',
  'The "Semantic Proposition", "the likely missing concept" for the smallest unit "that can carry an independently meaningful claim about an observation", "we haven\'t formally defined it" (L537–551):'),
 ('F-8', sec, 'asks what S0733 proposes as separate bounded concepts (C1, *Other items*):',
  'asks of Field, Observation, Knowledge and Decision what S0733 proposes for Observation, KnowledgeState, Evidence, Reasoning, Determination, Decision and Observer as separate bounded concepts (S0733 L998–1020; C1, *Other items*):'),
 ('F-9', idx, 'Statement ≠ Dimension a restatement within the line of §8.191 C3 and §8.192 C2; Zero-3',
  'Statement ≠ Dimension a restatement within the line of §8.191 C3 and §8.192 C2, motivated by an example, not derived; Zero-3'),
 ('F-10', cl, "W1-04 (S0733's supersession case a change of evidence",
  "W1-04 (S0733's supersession case, if the dependency existed on Monday, a change of evidence"),
 ('(e)', sec, 'Ch. 8 §8.10, §8.14, §8.15,', 'Ch. 8 §8.14, §8.15,'),
]
R_ = []
rep = hashlib.sha256((R / 'VERIFIER-REPORT-V1.md').read_bytes()).hexdigest()
R_.append(('V0', rep.startswith('c0558a97'), 'V1 report unchanged since saved'))
for i, txt, old, new in F:
    R_.append((i, txt.count(new) == 1 and old not in txt, 'new present once, old gone'))
R_.append(('F-1 all', 'designated outside it (§8.117 C2)' not in sec, 'no truncated §8.117 C2 restatement left in §8.196'))
for c, ok, lab in R_: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
f = [c for c, ok, _ in R_ if not ok]; print('\nall checks pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
