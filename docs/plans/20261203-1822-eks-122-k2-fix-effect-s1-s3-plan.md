# EKS-122 K-2 fix-effect check — S1–S3 plan (EP-01-Light)

## Objective
Implement, test-first, the pure decision model (S1), declaration validation (S2) and read-only checkout facts (S3) of the K-2 fix-effect check. Backlog: `docs/knowledgeos/backlog/EKS-122-k2-fix-effect-check.md`.

## Background
The design was settled in conversation on 2026-12-03 over five review rounds (Principal Reviewer relayed by the Principal). Authorisation: the Principal, 2026-12-03, "Authorise S1–S3".

## Scope
In: `scripts/knowledgeos/governance/engineering_path/` — `domain/fix_effect.py`, `application/fix_effect_declarations.py`, `application/fix_effect.py`, `adapters/checkout_facts.py`, and tests `tests/test_fix_effect_domain.py`, `tests/test_fix_effect_declarations.py`, `tests/test_fix_effect_checkouts.py`; guide `developer_guide/engineering_path/06_fix_effect_model.md` and its index row.
Out: sandbox, witness execution, CLI, identity provisioning, real policy and declaration files, the 8 real checkouts (read-only listing smoke check only).

## Risk tier
`npm run engineering-path:classify` on the intended `scripts/knowledgeos/governance/engineering_path/**` paths: **R1 (EP-01-Light)**, rule `scripts/**` "local production or tooling change".

Engineering briefing: skipped — not a product change (EKS tooling under `scripts/`, outside every bounded context).

## Design decisions
- D1 Verdict precedence: identity not OK → UNKNOWN; EXCLUDED; NO_REQUIREMENT; NOT_IN_EFFECT → VIOLATION; IN_EFFECT ∧ ACCEPTED → COMPLIANT; otherwise UNKNOWN.
- D2 Identity states OK / UNIDENTIFIED (missing, malformed, unreadable, stale) / CONFLICT (duplicate id or uuid, uuid ≠ policy) / DRIFT (recorded git-dir or worktree path ≠ observed). Branch and HEAD are metadata only.
- D3 Witness outcome order: isolation → environment → presence → load → loaded-outside-copy → exit code. Isolation failure anywhere makes the effect UNDETERMINED.
- D4 Provenance over required components: any uncommitted → UNCOMMITTED; any committed content outside the accepted set → UNKNOWN; else ACCEPTED.
- D5 Hashing and git stay in adapters (architecture test: domain imports only the allowed standard modules; no `open`).
- D6 Declarations are rejected with every problem listed; never repaired.

## Task checklist
- [x] S1 RED (`46caa89bd`): 84 failed (all assertions), 135 passed incl. 18 guards
- [x] S1 GREEN (`cd6e33b75`): 219/219
- [x] S2 RED (`268ec7d36`): 46 failed (40 did-not-raise, 3 assertions, 3 StopIteration from the empty stub parse), 1 guard passed; GREEN (`3e58a4d50`)
- [x] S3 RED (`c434a48ab`): 15 failed (empty stub results), 7 guards passed; GREEN (`7ef436339`)
- [x] Refactor (`c33385cc6`): one UUID pattern
- [x] Regression: 700/700 `engineering_path`, 148/148 hook tests; real-repository smoke read-only (index bytes and mtimes, staged entries, HEADs, refs before = after; 8 checkouts `UNIDENTIFIED`)
- [x] Guide 06 + index; backlog status; session log

## Progress
S1–S3 complete (2026-12-03). **Deviation (stated):** declaration parsing sits in `domain/fix_declarations.py`, not `application/fix_effect_declarations.py`, following the existing precedent (`domain/classification.parse_rules`); source verification and the policy cross-check sit in `application/fix_effect.py`.

## Risks
- Witness hermeticity (R-2) is declared, not detected, in S2.
- S1–S3 alone always yield effect UNDETERMINED for required checkouts (no witnesses run until S4): honest, not useful yet.

## Open questions
Principal decisions 1–4 (carrier policy, its location, identity provisioning, sandbox probes) — needed for S4–S6, not for this slice.

## Next actions
After S3: report evidence; S4 waits for the probe permission.
