#!/usr/bin/env python3
"""GE string check of the C206 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 928b168f...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes, with V1's labels (its §6): F1-F16, F16b and F20, in §8.200, the index row of §8.200, map line 374 and SETTLEMENT.md.
V1 marks F17, F18 and F19 optional; they are not required and not checked (the settled-status check asks that SETTLEMENT records
whether each was applied). Before writing, the GE confirmed (2026-12-05, on the settlement as handed over, 683e78337) that each old
string occurs exactly once in its file, that no new string is yet present, that each old and new string occurs verbatim in the saved
report, that no old string is contained in its new string, and that no two old strings in one file overlap. K0 checks the report's
own hash. Saved from V1's transcript (the hand-back text, unindented), not retyped.
Usage: python3 -I 03-methodology/checks/check_c206_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C206-S0763-S0767'
S = C8 / '08.200-an-order-of-questions-an-observation-act-an-observation-of-the-knower-proposed-and-zero-a-capability-of-known-boundaries.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'idx': t(C8 / '08.00-index.md'), 'map': t(L / '06-theory/THEORY-MAP.md'), 'st': t(R / 'SETTLEMENT.md')}
F = [
 ('F1 title, quotation', 'sec',
  'against the reply\'s Representation ≠ Referent and "not necessarily inaccurate", a tension within the file [Int]; "Purpose is always necessary" left open',
  'against the reply\'s Representation ≠ Referent, which "does not mean the observation is necessarily inaccurate", a tension within the file [Int]; "Purpose is always necessary" left open'),
 ('F2 C2 header, quotation', 'sec',
  'against the reply\'s Representation ≠ Referent and "not necessarily inaccurate" (L633–643), a tension within the file [Int]; a target that may be',
  'against the reply\'s Representation ≠ Referent, which "does not mean the observation is necessarily inaccurate" (L633–643), a tension within the file [Int]; a target that may be'),
 ('F3 Projection bullet, quotation', 'sec',
  'against the reply\'s Representation ≠ Referent and "not necessarily inaccurate" (L633–643): *a tension within the file* [Int].',
  'against the reply\'s Representation ≠ Referent, which "does not mean the observation is necessarily inaccurate" (L633–643): *a tension within the file* [Int].'),
 ('F4 .1 item 2', 'sec',
  'so the two operations stay apart, as the book keeps them; but its equals sign makes the observation exact on what it selects, against the reply\'s own point that a representation is not its referent.',
  'so, where a state is read as values on dimensions, the two operations stay apart, as the book keeps them; but its equals sign, read as making the observation exact on what it selects, is in tension with the reply\'s own point that a representation is not its referent.'),
 ('F5 .1 item 5', 'sec',
  'This agrees in part with the book\'s gap operator, which detects and never decides but weighs each requirement\'s criticality against a contract. An earlier file in the window has the system call an answer insufficient once Zero has detected a gap, which agrees with the book only where what is material was fixed for the purpose beforehand.',
  'This agrees in part with the book\'s gap operator, which detects and never decides and carries, for each requirement, a criticality that a contract fixes. An earlier file in the window has the system call an answer insufficient once Zero has detected a gap, which is in direction with the book only where what is material was fixed for the purpose beforehand.'),
 ('F6 C1 Knowledge and status', 'sec',
  'Time (L168–181), "Your current hypothesis": one more rival',
  'Time (L168–181), "Your current hypothesis is moving toward" (L166), with "you should define it first" (L183): one more rival'),
 ('F7 C2 header, L1076', 'sec',
  'the observer "**inside the observation**" (S0765 L87; L1076, contribution 1), recorded [Int]',
  'the observer "**inside the observation**" (S0765 L87), and, as the reply\'s first contribution, "inside the observed reality" (L1076), recorded [Int]'),
 ('F8 Roles bullet, L1076', 'sec',
  'and the analysis puts the observer "**inside the observation**" (S0765 L87), the reply\'s first contribution (L1076): recorded [Int].',
  'and the analysis puts the observer "**inside the observation**" (S0765 L87), which the reply takes up as its first contribution, that the observer can be "inside the observed reality" (L1076): recorded [Int].'),
 ('F9 C4 header, L895', 'sec',
  'Zero does not prioritise (L847–895) in part with the gap operator: in direction with',
  'Zero does not prioritise (L847–895), "unless we later explicitly decide otherwise" (L895), in part with the gap operator: in direction with'),
 ('F10 C4 Zero does not rank, L895', 'sec',
  '"Zero does not prioritize" (L891): *in part* with the gap operator.',
  '"Zero does not prioritize" (L891), "unless we later explicitly decide otherwise" (L895): *in part* with the gap operator.'),
 ('F11 title, L895', 'sec',
  'Zero not prioritising in part with the gap operator, in direction with "detects, never decides" for the decision (CON-0080, provisional; §8.190 C4), divergent from its criticality',
  'Zero not prioritising, a default "unless we later explicitly decide otherwise" (S0767 L895), in part with the gap operator, in direction with "detects, never decides" for the decision (CON-0080, provisional; §8.190 C4), divergent from its criticality'),
 ('F12 index row', 'idx',
  'not prioritising in part with the gap operator, in direction with "detects, never decides" (CON-0080, provisional; §8.190 C4), divergent from its criticality and Zero-blocking (§5.4 C2) [Int]; S0766\'s "insufficient", the system\'s after Zero detects, in direction with Zero-blocking only where materiality is fixed for the purpose [Int]',
  'not prioritising, a default "unless we later explicitly decide otherwise", in part with the gap operator, in direction with "detects, never decides" for the decision (CON-0080, provisional; §8.190 C4), divergent from its criticality and Zero-blocking (§5.4 C2) [Int]; S0766\'s "insufficient", the system\'s after Zero detects, in direction with Zero-blocking where materiality is a criticality fixed for the purpose, a divergence where the system itself weighs it, the source not saying which [Int]'),
 ('F13 map line 374', 'map',
  'not prioritising in part with the gap operator, in direction with §8.190 C4 (CON-0080, provisional), divergent from its criticality and Zero-blocking (§5.4 C2) [Int]; S0766\'s "insufficient", the system\'s after Zero detects, in direction with Zero-blocking only where materiality is fixed for the purpose [Int]',
  'not prioritising, a default "unless we later explicitly decide otherwise", in part with the gap operator, in direction with §8.190 C4 for the decision (CON-0080, provisional), divergent from its criticality and Zero-blocking (§5.4 C2) [Int]; S0766\'s "insufficient", the system\'s after Zero detects, in direction with Zero-blocking where materiality is a criticality fixed for the purpose, a divergence where the system itself weighs it, the source not saying which [Int]'),
 ('F14 .4 Challenges', 'sec',
  'falsifier: a line of S0765 changing a relation already in the before-state (none found on the read).',
  'falsifier: a line of S0765 changing a relation already in the before-state (none found on the read beyond the before and after table, S0765 L251, "These are enemies." against "These are teachers, grandfathers, and friends.", which the reply takes as an incomplete representation, L753–761).'),
 ('F15 C2 header, reading of ∩', 'sec',
  'as §8.197 C1 holds for S0737\'s same example [Ded, from the example\'s terms, restated], NewKnowledge',
  'as §8.197 C1 holds for S0737\'s second example [Ded, from the example\'s terms, restated, with ∩ read as a conjunction of memberships], NewKnowledge'),
 ('F16b Restructuring bullet', 'sec',
  'Enemy is kept and relations are added, so the example shows added relations, not the value of an existing dimension changed, as §8.197 C1 holds for S0737\'s same example;',
  'reading ∩ here as a conjunction of memberships (as set intersection it is ill-typed or trivially empty, §8.197 C1, S-18), Enemy is kept and relations are added, so the example shows added relations, not the value of an existing dimension changed, as §8.197 C1 holds for S0737\'s second example, which adds its terms by a sum (S0737 L334–344);'),
 ('F16 SETTLEMENT N-4', 'st',
  'STAGE-EVENTS: rows resume2, before-copies, settle-edits, check-settlement, r3 appended',
  'STAGE-EVENTS: rows check, resume2, before-copies, settle-edits, check-settlement, r3 appended'),
 ('F20 SETTLEMENT §3 W1-02', 'st',
  'keeps W1\'s two cases (Zero-blocking where materiality is fixed for the purpose; a divergence where the system itself weighs it)',
  'keeps W1\'s two cases, as C3\'s header states them (E-24)'),
]
H = '928b168fae3be446c261cbcb593026be62fb7e8772268428986ce5fbcd67d2ee'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
