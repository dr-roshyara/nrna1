#!/usr/bin/env python3
"""GE string check of the C204 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 c4475394...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes, in V1's order and with V1's targets (V1 gave no labels; the ids below are the GE's, naming V1's rows and sections):
E-05, E-06, E-08 (a), E-08 (b), E-09 (§8.198); M-2, M-3 fix A (THEORY-MAP line 372); N-3 (change-log row C204);
restatement 1 (§8.198 title), restatement 2 (map line 372, the homonym); and four SETTLEMENT.md fixes from V1's dispositions
table (the W1-03 map-line call in its fix-A form, the W1 Limits range, the git-reliance sentence, §7(b)(3)).
For M-3, V1 gave fix A as its exact fix and named an alternative B without exact wording; only fix A is checked. V1's §3
item 6 ("If the GE wants the fix") is not a required fix and is not checked. Before writing, the GE confirmed (2026-12-05,
on the settlement as handed over) that each old string occurs exactly once in its file, that each old and new string occurs
verbatim in the saved report, and that no two old strings overlap. K0 checks the V1 report's own hash.
Usage: python3 -I 03-methodology/checks/check_c204_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C204-S0746-S0754'
S = C8 / '08.198-krishna-and-the-saarathi-role-the-frame-kept-with-the-knower-relevance-kept-from-knowledge-and-zero-applied-to-the-model.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'map': t(L / '06-theory/THEORY-MAP.md'), 'log': t(C8 / '08.99-change-log.md'), 'st': t(R / 'SETTLEMENT.md')}
F = [  # (id, file, old (must be gone), new (must be present once))
 ('E-05 C1 header', 'sec',
  '§8.195 C1 [Ded]), so it is not the incompleteness K_t ≠ K*; with Ω read as K*, a restatement',
  '§8.195 C1 [Ded, under the stated reading]), so it is not the incompleteness K_t ≠ K*; with Ω read as K*, a restatement'),
 ('E-06 functions', 'sec',
  '§8.195 C1 [Ded]), so it is not the incompleteness K_t ≠ K*; with Ω read as K*, it is a restatement',
  '§8.195 C1 [Ded, under the stated reading]), so it is not the incompleteness K_t ≠ K*; with Ω read as K*, it is a restatement'),
 ('E-08 (a)', 'sec',
  'grades a rise as "**epistemic progress**, not failure" (S0749 L109)',
  'grades a rise from discovered, previously invisible dimensions as "**epistemic progress**, not failure" (S0749 L107–109)'),
 ('E-08 (b)', 'sec',
  "overlapping S0746's nine functions (C1) in part (inquiry, reinterpretation).",
  "overlapping S0746's nine functions (C1) in part (inquiry, S0746 L154 and S0748 L104; reinterpretation, S0746 L186–190 and S0748 L108; relevant uncertainty reduced, S0746 L250–256 and S0748 L120; the decision left with the Knower, S0746 L359 and S0748 L142)."),
 ('E-09 lineage', 'sec',
  "its ten functions overlap S0746's nine in part (inquiry, reinterpretation);",
  "its ten functions overlap S0746's nine in part (inquiry, reinterpretation, relevant uncertainty reduced, the decision left with the Knower);"),
 ('M-2 map', 'map',
  'its remaining uncertainty "known" in part with E10\'s licence (CON-0083, provisional)',
  'its remaining uncertainty "known and explicit" in part with E10\'s licence, "explicit" in direction and "known" beyond it (CON-0083, provisional)'),
 ('M-3 map (fix A)', 'map',
  'under the order by dimensions (and the product order), not under the order by determined values',
  'under the order by dimensions, not under the order by determined values'),
 ('N-3 change log', 'log',
  'K_t ⊆ Ω only; compared with Ω',
  'K_t ⊆ Ω (§8.193 C1); compared with Ω'),
 ('Restatement 1 title', 'sec',
  "a normative reference changed only by the Knower's later act (§8.188 C1)",
  "a normative reference changed by a later act, the Knower's (§8.188 C1; §8.197 C3)"),
 ('Restatement 2 map homonym', 'map',
  'three cases of the unknown in direction with §8.188 C3 (CON-0083, provisional); who assesses',
  'three cases of the unknown in direction with §8.188 C3 (CON-0083, provisional), "Unknown dimension" a homonym; who assesses'),
 ('§3 W1-03 call (with fix A)', 'st',
  "the map now names the product order beside the order by dimensions (M-3). The §8.198 body already cites §8.190 C2's two orders; no further edit.",
  'the map now reads "under the order by dimensions, not under the order by determined values", as §8.198 C3 does (M-3); under the product of §8.190 C2\'s two orders the increase also holds (D_t ⊂ D_{t+1}, Det unchanged), a clause §8.198 does not state; no further edit.'),
 ('§3 W1 Limits range', 'st',
  'homes checked by extract (§8.184, §8.188–§8.196, §8.147, §8.151, §1.14.3 L297–320',
  'homes checked by extract (§8.184, §8.188, §8.189, §8.190, §8.193–§8.196, §8.147, §8.151, §1.14.3 L297–320'),
 ('Git reliance sentence', 'st',
  'The settlement edits add no git reference to §8.198.',
  'The settlement edits add no hash, commit subject or historical version to §8.198; its status line (L5, E-01) says "not committed", a statement of state, not a citation.'),
 ('§7(b)(3)', 'st',
  '(3) Settlements C196–C202 read by grep and disposition table, not whole, against the brief; all settled before the draft.',
  '(3) Settlements C196–C202 read by grep and disposition table, not whole, against the brief, and C203 and the consolidation S0685–S0723 read with their lines truncated (at 700 and 330 characters); all settled before the draft.'),
]
H = 'c44753946c667b6bd0ec9153e13cdd05de9e782d26e4af29570b019f98e93c8e'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
out.append(('K-generic: no "K_t ⊆ Ω only" in the change log; no "(and the product order)" in the map',
            'K_t ⊆ Ω only' not in T['log'] and '(and the product order)' not in T['map']))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
