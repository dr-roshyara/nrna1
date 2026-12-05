#!/usr/bin/env python3
"""GE string check of the C205 V1 exact fixes (VERIFIER-REPORT-V1.md, sha256 1cb55be6...), written before they are applied.
For each fix: the new wording is present once in its file and the replaced wording is gone. A string check, NOT a fidelity judgement.
Fixes, in V1's order (its section "Restatements", items 1-4): E-36 (§8.199 references, §5.4 C8), E-17 (§8.199 C2, S0743's I*),
.1 item 6 (§8.199, Omega's scope), N-4 (SETTLEMENT.md, the STAGE-EVENTS row). V1's two "observations, not fidelity defects"
(index row 214 and map 373 on C1's tension; C3's L741-752) and its "third reading" observation are not exact fixes and are not
checked here. Before writing, the GE confirmed (2026-12-05, on the settlement as handed over) that each old string occurs exactly
once in its file, that no new string is yet present, that each old and new string occurs verbatim in the saved report, and that
no old string is contained in its new string. K0 checks the V1 report's own hash.
Usage: python3 -I 03-methodology/checks/check_c205_v1_fixes.py"""
import hashlib, pathlib, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent
C8 = L / '06-theory/manuscript/chapter_08'
R = L / '06-theory/manuscript/review/C205-S0755-S0761'
S = C8 / '08.199-a-lens-that-guides-two-knower-positions-an-inventory-of-open-points-and-a-knowledge-structure-over-an-open-dimension-space.md'
def t(p): return p.read_text(encoding='utf-8') if p.exists() else ''
T = {'sec': t(S), 'st': t(R / 'SETTLEMENT.md')}
F = [  # (id, file, old (must be gone), new (must be present once))
 ('E-36 references, §5.4 C8', 'sec',
  'Ch. 5 §5.4 (C4; the Sārathi step)',
  'Ch. 5 §5.4 (C4; C8, the Sārathi step)'),
 ("E-17 C2, S0743's I*", 'sec',
  'with which I* agrees in form only (§8.197 C3)',
  "with which §8.197 C3 holds S0743's I*, the complete characterization of the Knower's ideal and not the Knower's model I_N, to agree in form only"),
 ('.1 item 6, the scope of Omega', 'sec',
  'never defined in these files',
  'never defined in the last two files (S0755 defines it as the set of dimensions)'),
 ('N-4 SETTLEMENT, STAGE-EVENTS row', 'st',
  'STAGE-EVENTS: rows handback2, settle-edits, check-settlement appended',
  "STAGE-EVENTS: rows handback2 (stamped with the save time 19:09:07Z, so after the tool's check rows), settle-edits, check-settlement and settlement appended; the check rows of 19:15:50Z and 19:18:59Z were written by window_checks.py"),
]
H = '1cb55be6062e571e4af6106e221617506c9f3807460129678087ed28f7aa0b54'
rep = R / 'VERIFIER-REPORT-V1.md'
out = [('K0 V1 report sha256', rep.exists() and hashlib.sha256(rep.read_bytes()).hexdigest() == H)]
for i, k, old, new in F:
    out.append((i, old not in T[k] and T[k].count(new) == 1))
for k, ok in out: print(('PASS ' if ok else 'FAIL ') + k)
n = sum(ok for _, ok in out); print(f'\n{n}/{len(out)} pass'); sys.exit(0 if n == len(out) else 1)
