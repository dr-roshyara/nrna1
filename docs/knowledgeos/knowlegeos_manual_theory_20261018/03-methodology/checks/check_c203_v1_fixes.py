#!/usr/bin/env python3
"""GE string check of the C203 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 39930da9...), written before they are applied.
For each fix: the new wording is present in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes (V1 "Exact fixes" and the §7(c) fix): F1 (title); F2 (title, C3 header, *The two ideals*, .4 T8-12, index row 212,
map line 371); F3 (.1 item 5, title); F4 (title, C1 header, .1 item 5); F5; F6a, F6b, F6c; F7; F8 (§8.197); §7(c)
(SETTLEMENT.md). Before writing, the GE confirmed that each old string occurs exactly once in its file and that no two old
strings overlap (2026-12-04, on the draft as handed over). K0 also checks the V1 report's own hash.
Usage: python3 -I 03-methodology/checks/check_c203_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C203-S0737-S0745'
S = C8 / '08.197-chapter-one-as-an-observation-an-intermediary-and-two-layers-an-ideal-revised-by-the-knower-and-possibility-tests-called-validation.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
sec, idx, mp, st = t(S), t(C8 / '08.00-index.md'), t(L / '06-theory/THEORY-MAP.md'), t(R / 'SETTLEMENT.md')
Q = 'will not only validate the model but will likely force us to refine and deepen our understanding of the lenses'
F = [  # (id, text, old (must be gone), new (must be present))
 ('F1 title', sec, 'which may lie beyond what the Knower can represent (S0743 L30–36)',
  'which may lie beyond what the Knower can currently represent (S0743 L30–36)'),
 ('F2 title', sec, "within §8.188 C1 a normative reference incomplete in its dimensions, in form only with S0730's descriptive S*",
  "within §8.188 C1 a normative reference possibly incomplete in its dimensions, in form only with S0730's descriptive S*"),
 ('F2 C3 header', sec, "stopped in D by recorded acts, a normative reference incomplete in its dimensions, in form only with S0730's S*",
  "stopped in D by recorded acts, a normative reference possibly incomplete in its dimensions, in form only with S0730's S*"),
 ('F2 two ideals', sec, "by recorded acts, I_N and I* are a normative reference incomplete in its dimensions. I* is *in form only* with S0730's S*",
  "by recorded acts, I_N is a normative reference that may be incomplete in its dimensions, as S0740's Lord asks, and I* is its complete characterization. I* is *in form only* with S0730's S*"),
 ('F2 .4 T8-12', sec, 'a normative reference incomplete in its dimensions (a further reading',
  'a normative reference possibly incomplete in its dimensions (a further reading'),
 ('F2 index 212', idx, 'a normative reference incomplete in its dimensions, in form only with the descriptive S*',
  'a normative reference possibly incomplete in its dimensions, in form only with the descriptive S*'),
 ('F2 map 371', mp, 'a normative reference incomplete in its dimensions, in form only with the descriptive S*',
  'a normative reference possibly incomplete in its dimensions, in form only with the descriptive S*'),
 ('F3 .1 item 5', sec, "The guiding lens of the last three files asks what knowledge is needed next, as a lens in the book's sense asks questions; it also supplies that knowledge and sets its priority for the human, which goes beyond such a lens.",
  "The guiding lens of the last three files is put as the question what knowledge is needed next by the first two of them, as a lens in the book's sense asks questions; all three also have it supply that knowledge, and the second of those two has it set the priority for the human, which goes beyond such a lens."),
 ('F3 title', sec, 'its question form in direction, its supplying and prioritising knowledge for the Knower a divergence, "lens" in part a homonym there; S0745\'s six tests',
  'its question form (S0743, S0744) in direction, its supplying and prioritising knowledge for the Knower a divergence, "lens" in part a homonym there; S0745\'s six tests'),
 ('F4 title', sec, 'its first (L266–293) putting the new roles under an arrow from Enemy',
  'its first (L266–293) putting the new dimensions under an arrow from Enemy'),
 ('F4 C1 header', sec, 'its first example (L266–293) putting the new roles under an arrow from Enemy',
  'its first example (L266–293) putting the new dimensions under an arrow from Enemy'),
 ('F4 .1 item 5', sec, 'its first draws the new roles under an arrow from the old one',
  'its first draws the new dimensions under an arrow from the old one'),
 ('F5', sec, 'stands beside S0744\'s "not just a three-layer model" (L9).',
  'stands beside S0744\'s "not just a three-layer model" (L9), though S0744 also says it is not a separate layer (L24).'),
 ('F6a', sec, 'and Chapter 2 "will not only validate the model" (L102), the expectation of validation stated before the reading.',
  'and Chapter 2 "' + Q + '" (L102), an expectation of validation with refinement, stated before the reading.'),
 ('F6b', sec, 'S0741 expects Chapter 2 to "validate the model" (S0741 L102) before it is read, taken up in C4.',
  'S0741 writes that Chapter 2 "' + Q + '" (S0741 L102) before it is read, an expectation of validation with refinement, taken up in C4.'),
 ('F6c', sec, 'S0741 had expected Chapter 2 to "validate the model" (S0741 L102) before the reading began, where the escalation of the status words begins (C3, *Status words*).',
  'S0741 had written that Chapter 2 "' + Q + '" (S0741 L102) before the reading began, an expectation of validation with refinement; the status words that follow are C3\'s (*Status words*).'),
 ('F7', sec, 'S0744\'s understanding "resolves" Decision_Uncertainty (L41), against S0743\'s Test 5',
  'S0744\'s understanding "resolves" Decision_Uncertainty (L41), where S0744 elsewhere has the Krishna lens "reduce" it (L42, L74), against S0743\'s Test 5'),
 ('F8', sec, 'on the state, the ideal and the understanding (S0743 L214); recorded, with no counterpart in D.',
  'on the state, the ideal and the understanding (S0743 L214), while S0744 itself sets Zero across S and A (S0744 L27, L103); recorded, with no counterpart in D.'),
 ('§7(c) SETTLEMENT', st, "C196–C201 and the consolidation's settlements grepped for status lines, for context; all settled before the draft.",
  "C202's settlement read in full, and the status lines and selected rows (I-01, I-10, I-19) of C196–C201 and the consolidation's settlements taken by grep and extract, none read whole, for context; all settled before the draft."),
]
H = '39930da95ea9332da39b40c52b745310febd0cdeb6b3f9a9682931876328f993'
rep = R / 'VERIFIER-REPORT-V1.md'
k0 = rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H
out = [('K0 V1 report sha256', k0)]
for i, txt, old, new in F:
    out.append((i, old not in txt and txt.count(new) == 1))
out.append(('K-generic: no unmodalised "a normative reference incomplete" in §8.197', 'a normative reference incomplete in its dimensions' not in sec))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
