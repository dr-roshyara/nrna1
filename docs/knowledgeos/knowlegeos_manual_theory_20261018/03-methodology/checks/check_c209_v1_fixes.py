#!/usr/bin/env python3
"""GE string check of the C209 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 bcd1bac2...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Required fixes, with V1's labels (its §6): F1a, F1b, F2-F4, F5, F5b, F5c, F5d, F6 and F12, in §8.203, the index row of §8.203 and
the change-log row of C209. V1 marks F7 (three places), F8-F11 and F13 optional; they are not checked (the settled-status check asks
that SETTLEMENT records whether each was applied). Before writing, the GE confirmed (2026-12-07, on the settlement 95d3a6be7) that
each old string occurs exactly once in its file, that no new string is yet present, that each old and new string occurs verbatim in
the saved report, that no old string is contained in its new string, and that no two old strings in one file overlap. K0 checks
the report's own hash. Saved from V1's transcript (the hand-back text, unindented), not retyped.
Usage: python3 -I 03-methodology/checks/check_c209_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C209-S0779-S0783'
S = C8 / '08.203-proposition-equality-kept-from-assertion-equality-conflict-not-contradiction-update-not-overwrite-and-a-knowledge-state-that-contains-its-own-history.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'idx': t(C8 / '08.00-index.md'), 'cl': t(C8 / '08.99-change-log.md')}
F = [
 ('F1a C2 The invariants, L168', 'sec',
  'The file indexes history by version times: History(A) = {A_{τ_1}, A_{τ_2}, …} (L168),',
  'The file indexes its Assertion History by version times: Assertion History = {A_{τ_1}, A_{τ_2}, A_{τ_3}, …} (L168),'),
 ('F1b C2 The invariants, L401', 'sec',
  'So A_{τ_i} ∈ History(A) (L415) holds by the file\'s own indexing:',
  'So A_{τ_i} ∈ History(A) (L415) holds by the file\'s own indexing, reading History(A) (L401) as that Assertion History, which the file does not state but its Preserve(A) = History(A) (L439) and "complete history of an assertion" (L435) suggest:'),
 ('F2 C1 Zero and conflict', 'sec',
  'Zero\'s report itself, a conflict between two non-rule assertions recorded as such (L283–290), has no counterpart in D: there a conflict between two non-rule items is neither recorded nor reported (§8.189 C4, narrowing §8.35 C4 (i-a)), and items have no recorded state for conflicts between them (§8.151 C1).',
  'Zero\'s report itself, "Potential normative/decision conflict detected." (L288), a conflict between two non-rule assertions reported as such (L283–290), has no counterpart in D: there a conflict between two non-rule items is neither recorded nor reported (§8.189 C4, citing §8.35 C4 (i-a) as narrowed there), and items have no recorded state for conflicts between them (§8.151 C1).'),
 ('F3 .2 tension (x)', 'sec',
  'Identical and Equivalent defined by epistemic state, which S0779 had rejected for comparison (L15–60).',
  'Equivalent told from Identical only by epistemic state, the ground S0779 had rejected for comparison (L15–60).'),
 ('F4 .2 Across', 'sec',
  'the replies reviewing the documents and the documents answering the questions the replies pose;',
  'the replies reviewing the documents, and the last document, S0783, answering the question the replies pose;'),
 ('F5 C4 header', 'sec',
  'candidate propositions, assertions, interpretations and evidence sources (L156–160) no home, input (§8.202 C2) [Int]',
  'candidate propositions (L157) no home, input (§8.202 C2), and candidate assertions, interpretations and evidence sources (L158–160) no home found in the sections cited [Int]'),
 ('F5b C4 Candidates and storage', 'sec',
  'and candidate assertions, interpretations and evidence sources likewise have none here.',
  'and candidate assertions, interpretations and evidence sources have no home in the sections cited.'),
 ('F5c index row', 'idx',
  'the other four kinds no home, input (§8.202 C2) [Int] (C4)',
  'candidate propositions no home, input (§8.202 C2), the other three kinds no home found in the sections cited [Int] (C4)'),
 ('F5d change-log row', 'cl',
  'no home for the other four kinds, §8.202 C2)',
  'no home for candidate propositions, §8.202 C2, none found for the other three kinds)'),
 ('F6 index row', 'idx',
  'Comparison ≠ Challenge a restatement within the line (§8.202 C4);',
  'Comparison ≠ Challenge a restatement within the line, a design candidate, not adopted (§8.202 C4);'),
 ('F12 .6', 'sec',
  'that a conflict between two non-rule assertions, reported or stored, has a counterpart in D (C1, C3, C4).',
  'that a conflict between two non-rule assertions, reported or stored, has a counterpart in D (C1, C3).'),
]
H = 'bcd1bac230754cecbbdf3eea410335871f8f87dc4dc667cb8a69972a9875ca52'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
