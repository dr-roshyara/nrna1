#!/usr/bin/env python3
"""GE string check of the C208 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 4ceaea5c...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Required fixes, with V1's labels (its §6): F1, F3-F6, F8, F9 (two places), F10, F11, F12 (three), in §8.202, the index row of
§8.202 and SETTLEMENT.md. V1 marks F2, F7, F8b and F13 optional; they are not checked (the settled-status check asks that
SETTLEMENT records whether each was applied). Before writing, the GE confirmed (2026-12-06, on the settlement as corrected,
c9c0b3b6e) that each old string occurs exactly once in its file, that no new string is yet present, that each old and new string
occurs verbatim in the saved report, that no old string is contained in its new string, and that no two old strings in one file
overlap. K0 checks the report's own hash. Saved from V1's transcript (the hand-back text, unindented), not retyped.
Usage: python3 -I 03-methodology/checks/check_c208_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C208-S0774-S0778'
S = C8 / '08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'idx': t(C8 / '08.00-index.md'), 'st': t(R / 'SETTLEMENT.md')}
F = [
 ('F1 .2 (x)', 'sec',
  '(x) S0775\'s "Lord(K) → Candidate Knowledge" (L1658) against S0774\'s "Lord ≠ Fact Generator" (L506), "Produces candidates, not facts." (L416).',
  '(x) S0775\'s Lord that operates on propositions, assertions and knowledge ("Suggest new knowledge", L1640; Lord(K) → Candidate Knowledge, L1658) against S0774\'s Lord as horizon expansion that "Suggests candidate dimensions" (L415) and is "Not a Fact Generator", "Produces candidates, not facts." (L416; "Lord ≠ Fact Generator", L506).'),
 ('F3 .2 (xiii)', 'sec',
  'none for "No Contradictions" (L135, L144)',
  'none for "No Contradictions" (L137, L144)'),
 ('F4 .2 (xiv)', 'sec',
  'and the conversation\'s earlier statuses Confirmed, Rejected and ABSENT (S0775 L124–135) with no place in Σ;',
  'and the conversation\'s earlier statuses Rejected and ABSENT (S0775 L124–135), which S0778 places nowhere in Σ, Confirmed being "evaluation, not acquisition" (S0778 L451) with no Support level of that name;'),
 ('F5 C2 header', 'sec',
  'which the book holds for dimensions (§8.199 C4; §8.201 C2)',
  'which the line records for dimensions (§8.199 C4; §8.201 C2)'),
 ('F6 .4 C1 challenge', 'sec',
  'C1, *the 87%*: rival, that it is computed, not judged, the mean of the five category scores 95, 90, 95, 85 and 70 (L582–586); granted as arithmetic;',
  'C1, *the 87%*: rival (W1\'s), that it is a coverage ratio; the Notes give "Most verified, some unverified." for Invariants (L585) and qualities for the other categories (L582–584, L586), and no count or ratio; a variant, that it is computed, the mean of the five category scores 95, 90, 95, 85 and 70 (L582–586), granted as arithmetic;'),
 ('F8 index row 217', 'idx',
  'the smallest unit not well posed (§8.180 C4; §8.201 C1) [Int]; Truth',
  'the smallest unit not well posed without its criterion (§8.180 C4; §8.201 C1) [Int]; Truth'),
 ('F9a SETTLEMENT §3 E_1 L316', 'st',
  'W1 reads S0776\'s E_1 (L317)',
  'W1 reads S0776\'s E_1 (L316)'),
 ('F9b SETTLEMENT §3 E_1 type L316', 'st',
  'E_1\'s type is "Historical Knowledge" (L317)',
  'E_1\'s type is "Historical Knowledge" (L316)'),
 ('F10 SETTLEMENT §6 count', 'st',
  'Edits: 28 E-tags (E-01–E-27, E-09b, E-22b, E-24b)',
  'Edits: 30 E-tags (E-01–E-27, E-09b, E-22b, E-24b)'),
 ('F11 SETTLEMENT §4 R3 account', 'st',
  'Section-only hits for each claim: map line 376 (M-1) and the change-log row L499 (N-2). No claim citation of §8.202 elsewhere. The index row of §8.202 is updated by hand (I-1). The remaining hits are rows of the concepts the claims cite, not citations of §8.202.',
  'Section-only hits for each claim: map line 376 (M-1), the change-log row L499 (N-2) and the TODO row T8-16, L27 (N-1); for C3 the T8-16 row is also a claim hit (it cites §8.202 C3). R3-SETTLEMENT.txt lists no other hit. The index row of §8.202 is updated by hand (I-1).'),
 ('F12a SETTLEMENT §1 W1-01 tags', 'st',
  'map 376 (E-01, E-03, E-09, E-12, E-26, I-1, M-1)',
  'map 376 (E-01, E-03, E-09b, E-12, E-26, I-1, M-1)'),
 ('F12b SETTLEMENT §1 W1-04 tags', 'st',
  'map 376 (E-01, E-04, E-13, E-16, I-1, M-1)',
  'map 376 (E-01, E-04, E-14, E-16, I-1, M-1)'),
 ('F12c SETTLEMENT §1 W1-10 tags', 'st',
  '"in direction" in the body (E-08, E-09b)',
  '"in direction" in the body (E-08, E-09)'),
]
H = '4ceaea5c89bd2caff46c02215473647aba545a17720a41b46b52ef6c7fff95bb'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
