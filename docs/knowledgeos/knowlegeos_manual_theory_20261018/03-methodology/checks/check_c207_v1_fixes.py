#!/usr/bin/env python3
"""GE string check of the C207 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 7518ac9a...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Required fixes, with V1's labels (its §6): F1 (two places), F2 (two), F3-F5, F6 (two), F7-F10, in §8.201, SETTLEMENT.md,
WINDOW-NOTES.md and STAGE-EVENTS.tsv. F9 also asks SETTLEMENT §7 item 3 "to say the same" without an exact string: not checked here.
V1 marks F11-F16, F14b and F14c optional; they are not checked (the settled-status check asks that SETTLEMENT records whether each
was applied). Before writing, the GE confirmed (2026-12-06, on the settlement as handed over, 70d1d0b6e and 06b22dc35) that each old
string occurs exactly once in its file, that no new string is yet present, that each old and new string occurs verbatim in the saved
report, that no old string is contained in its new string, and that no two old strings in one file overlap. K0 checks the report's
own hash. Saved from V1's transcript (the hand-back text, unindented), not retyped.
Usage: python3 -I 03-methodology/checks/check_c207_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C207-S0768-S0773'
S = C8 / '08.201-a-dimension-a-semantic-axis-dimensions-reconstructed-from-intent-parsing-not-knowledge-and-semantic-reconstruction-owned-with-replaceable-parsers.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'st': t(R / 'SETTLEMENT.md'), 'wn': t(R / 'WINDOW-NOTES.md'), 'se': t(R / 'STAGE-EVENTS.tsv')}
F = [
 ('F1a C1 Relationship, L419', 'sec',
  '"but can itself **be expressed by statements**" (L418): expressible',
  '"but can itself **be expressed by statements**" (L419): expressible'),
 ('F1b .4 challenge, L419', 'sec',
  '"but can itself **be expressed by statements**" (L418); granted',
  '"but can itself **be expressed by statements**" (L419); granted'),
 ('F2a SETTLEMENT E-11 row, L419', 'st',
  '(L418): expressible, not reducible [Int]" (was',
  '(L419): expressible, not reducible [Int]" (was'),
 ('F2b SETTLEMENT §1, L419', 'st',
  '(L418 "but can itself **be expressed by statements**")',
  '(L419 "but can itself **be expressed by statements**")'),
 ('F3 .1 item 1', 'sec',
  'from earlier files of the same conversation, where it is stated, not derived.',
  'from earlier files of the same conversation; for one of them, S0713, it is consistent with a composition and not derived from it, under the reading §8.192 C2 states.'),
 ('F4 C1 header', 'sec',
  'asserted, not derived, as §8.192 C2 holds for S0713 ("consistent with the composition, not derived from it"), correcting again',
  'asserted, not derived, as §8.192 C2 holds for S0713, under its stated reading ("consistent with the composition, not derived from it"), correcting again'),
 ('F5 C1 Dimension, value, statement', 'sec',
  'as there, the distinction is asserted, not derived (§8.192 C2: "consistent with the composition, not derived from it").',
  'as there, the distinction is asserted, not derived, where §8.192 C2 holds it so for S0713 under its stated reading ("consistent with the composition, not derived from it"; the reply motivates it by the contradiction case and does not derive it).'),
 ('F6a C2 header', 'sec',
  'the book mapping dimension discovery as a pipeline, parsing a proposal (§8.191 C3) [Int]',
  'the book mapping the semantic parser, extraction pipeline and dimension resolver, parsing a proposal under §8.56 C1\'s reading (a) (§8.191 C3) [Int]'),
 ('F6b C2 A capability; the Sārathi', 'sec',
  'the book maps dimension discovery as a pipeline, parsing a proposal (§8.191 C3).',
  'the book maps the semantic parser, extraction pipeline and dimension resolver (§8.191 C3), under §8.56 C1\'s reading (a) of "→ Knowledge Identity" parsing a proposal.'),
 ('F7 .4 challenge C2', 'sec',
  'granted: the file states it, and the known dimensions are the adopted ones, drawn from the candidates (L954–958); the tension',
  'granted: the file states it, and the known dimensions, if they are the adopted ones, are drawn from the candidates (L954–958); the tension'),
 ('F8 WINDOW-NOTES Unhomed', 'wn',
  '- **Unhomed:** none added. No development candidate flagged.',
  '- **Unhomed:** none added to TODO; dimension hierarchies (W1-10) recorded as an open question in §8.201.4, with no home in the book. No development candidate flagged.'),
 ('F9 STAGE-EVENTS settle-edits bounds', 'se',
  'before the first settlement check run 23:05:21Z; recording time of this row below]',
  'before the first settlement check run 23:05:21Z for every file but the change log, whose row was appended at 23:05:57Z (its modification time in SETTLEMENT-DIFF.txt); recording time of this row below]'),
 ('F10 SETTLEMENT §3 S0768 #14', 'st',
  'the second restates S0763\'s order (§8.200 C1)',
  'the second is the order S0768 sets out for Question 2 (L729–745); §8.200 C1 does not state S0763\'s sequence, so whether it restates it is not checked here'),
]
H = '7518ac9a2e3cba8d4fe8ed8ec69f45bdab57e470d112a15dd29f5b19650484a4'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
