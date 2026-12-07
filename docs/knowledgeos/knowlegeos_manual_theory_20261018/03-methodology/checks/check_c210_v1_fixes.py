#!/usr/bin/env python3
"""GE string check of the C210 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 8b31efb6...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Required fixes, with V1's labels (its §6 and §7): F1-F12 (without F9b), F18, F19 and F21, in §8.204, THEORY-MAP line 378 and
SETTLEMENT §4. V1 marks F9b, F13-F17, F20 and F22-F24 optional; they are not checked (the settled-status check asks that SETTLEMENT
records whether each was applied). Before writing, the GE confirmed (2026-12-07, on the settlement c4e7244ea) that each old string
occurs exactly once in its file, that no new string is yet present, that each old and new string occurs verbatim in the saved
report, and that no required old string is contained in its new string; optional F14's old string is contained in its new one, and
optional F9b's old string overlaps F7's by "; whether"; applied in either order, all fixes compose and each new string occurs once.
K0 checks the report's own hash. Strings taken from the saved report by a parser, not retyped.
Usage: python3 -I 03-methodology/checks/check_c210_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C210-S0784-S0786'
S = C8 / '08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'map': t(L / '06-theory/THEORY-MAP.md'), 'st': t(R / 'SETTLEMENT.md')}
F = [
 ('F1 C1 header, E-12', 'sec',
  "and with yesterday's knowledge less complete, not false (§8.199 C3) [Int]; Sārathi ≠ Decision Maker (L700, L960)",
  "and with yesterday's knowledge less complete and not necessarily false (§8.199 C3) [Int]; Sārathi ≠ Decision Maker (L700, L960)"),
 ('F2 C1 *Invariants*, E-15', 'sec',
  "and with yesterday's knowledge less complete, not false (§8.199 C3). Sārathi ≠ Decision Maker (L700) and KnowledgeOS ≠ Decision Maker (L960)",
  "and with yesterday's knowledge less complete and not necessarily false (§8.199 C3). Sārathi ≠ Decision Maker (L700) and KnowledgeOS ≠ Decision Maker (L960)"),
 ('F3 C2 *Operations, not components*, E-20', 'sec',
  'The reply would allow a persisted Zero output "as a **materialized derived view**, but I would not make it part of the foundational definition" (L1254)',
  'The reply says a persisted Zero output "may eventually be legitimate as a **materialized derived view**, but I would not make it part of the foundational definition" (L1254)'),
 ('F4 C2 header, E-18', 'sec',
  'Knowledge State ≠ Conflict Free State (L1624) in direction with the contested class (§9.18 L67), and coherence as mutual interpretability',
  'Knowledge State ≠ Conflict Free State (L1624) in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4), and coherence as mutual interpretability'),
 ('F5 C2 *Scope and coherence*, E-22', 'sec',
  'the conflict held in the state in direction with the contested class (§9.18 L67); the normative conflict is derived',
  'the conflict held in the state in direction with the contested class for conflicting evidence on one item (§9.18 L67, through §8.189 C4); the normative conflict is derived'),
 ('F6 C5 *Contradiction*, E-30', 'sec',
  "S0786 names neither of S0779's kinds, logical contradiction or semantic incompatibility. Its Contradictory (L200–209)",
  "S0786 does not set S0779's two kinds, logical contradiction and semantic incompatibility, against each other: it never uses the phrase semantic incompatibility, and logical contradiction occurs once, in a negation about Bhīṣma (L738). Its Contradictory (L200–209)"),
 ('F7 C5 header, E-27', 'sec',
  "whether S0786 merges the kinds not stated, the file naming neither of S0779's kinds [Int]",
  "whether S0786 merges the kinds not stated, the file not setting S0779's two kinds against each other [Int]"),
 ('F8 .4 challenge, C5, E-35', 'sec',
  'granted: the file names neither kind, and its four conflicts (L728–733) have one logical form and no semantic one; the claim is restated',
  'granted: the file does not set the two kinds against each other, and its four conflicts (L728–733) have one logical form and no semantic one; the claim is restated'),
 ('F9 C5 *Contradiction*, E-30', 'sec',
  "which is in direction with §8.203 C1's [Ded] that S0779's example (Version 3.69 against 3.70 when only one version can exist) is of the semantic kind.",
  'which is in direction with §8.203 C1\'s [Ded, with an Int step] that S0779\'s example (Version 3.69 against 3.70 "when the model says only one current version can exist", S0779 L177) is of the semantic kind, the Int step reading "the model says" as a dimension definition.'),
 ('F10 .1 item 3', 'sec',
  'does not fit a state written as a tuple.',
  'does not fit a state written as a tuple unless that state is read as the members of its components.'),
 ('F11 .1 item 3', 'sec',
  'while letting its truth assessment be false.',
  'while letting its T_A, read here as a truth assessment, be false.'),
 ('F12 .4 kinds of gap, E-33', 'sec',
  "- **Kinds of gap** (S0784's reply, L2062–2075): Unknown ≠ MissingDimension ≠ MissingEvidence ≠ Undefined ≠ Unresolved ≠ NotApplicable ≠ False, in direction with the kinds of empty answer (§8.200 C4) and with typed absences (§8.129 C1) (C2). Input.",
  '- **Kinds of gap** (S0784\'s reply, L2058–2075): posed as Question 10, "What is a gap?", for which "we need to formally distinguish" Unknown ≠ MissingDimension ≠ MissingEvidence ≠ Undefined ≠ Unresolved ≠ NotApplicable ≠ False (L2060–2075), so a question, not a result; in part with the kinds of empty answer, Undefined having no kind there (§8.200 C4), and in direction, per input, with typed absences, UNKNOWN a homonym (§8.129 C1) (C2). Input.'),
 ('F18 THEORY-MAP L378, M-1', 'map',
  'its predicates with §8.137 C1 [Int]',
  'its predicates with §8.137 C1 ("not truth" agreed; structural admissibility in form; well-typed relationships in their domain reading a divergence) [Int]'),
 ('F19 THEORY-MAP L378, M-1', 'map',
  'a persisted derived view a cache (§9.20 Th3) [Int]',
  'a persisted derived view a cache, in form with no stored derived values (§9.20 Th3) [Int]'),
 ('F21 SETTLEMENT §4', 'st',
  "- Section-only: map line 378 for each claim, restated in this settlement. The index row is in §8.204's own index and is restated (I-1).",
  "- Section-only: map line 378 for each claim, restated in this settlement, and, from a rerun after the change-log row was written, change-log line 501 (N-1), the settlement's own row, which restates no claim. The index row is in §8.204's own index and is restated (I-1).")
]
H = '8b31efb6c51032992cef3c2ae3e6f1ad01b500a9705e8c84441aa9a8b426e3a8'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
