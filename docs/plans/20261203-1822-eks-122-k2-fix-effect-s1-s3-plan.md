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

## Correction slice after the independent review (authorised 2026-12-03)
Review: `docs/eks/evaluation/20261203-1846-eks-122-s1-s3-independent-review.md` (ACCEPTABLE WITH CONDITIONS). **Principal decision (2026-12-03):** S1–S3 accepted with conditions; F9 rule kept (a single qualified, isolated behavioural failure suffices, even when a sibling witness is inconclusive); correction slice F1, F2, F4, F5, F6, F8 authorised, test-first; F3 goes into the S5 contract; no S4–S6, sandbox, provisioning or policy change. Same paths, so the tier stays R1.

- **F1** one broken checkout must not abort the scan: per-checkout git failures become `UNIDENTIFIED`, reason `uninspectable` (inspected-and-missing stays `missing`).
- **F2** unknown keys rejected at every declaration and policy level, with their paths.
- **F4** requirement is `UNKNOWN` unless the identity is `OK` (a new `Requirement.UNKNOWN`; the verdict table grows from 144 to 192 combinations; the oracle formula is unchanged).
- **F5** inherited `GIT_*` variables are dropped from every adapter git call; the caller's environment is not mutated.
- **F6** identifiers validated with full-string matching (no trailing newline).
- **F8** pytest exit code 2 is `INVALID_RUN` (interrupted or collection error), not an undeclared dependency.
- **F9** kept; the domain docstring and the guide state the condition; a property test pins that nothing failing isolation or environment checks can be a behavioural failure.
- **Progress:** RED `6de65a79e` (23 failed, 291 passed: F1 the scan aborts with a git error; F2 9 unknown-key cases accepted; F4 `NO_REQUIREMENT` shown; F5 `GIT_DIR`/`GIT_INDEX_FILE`/`GIT_COMMON_DIR` redirect or abort, `GIT_WORK_TREE` already harmless (a guard); F6 5 trailing-newline cases accepted; F8 exit 2 labelled undeclared) → GREEN `c1c6732b6`; 774/774 + 148/148; real smoke with `GIT_DIR` set, integrity unchanged. F6 fixed at the five pattern definitions (`\A…\Z`) rather than at ten call sites.
- **F7 (S4/S6 contract; Principal decision 2026-12-03, recorded late; the focused verification found it unrecorded):** `content_facts` uses `git hash-object --path`, which applies the checkout's configured clean filters and can therefore run external programs. Before S4/S6, establish whether that can happen in any checkout and keep it out of the diagnostic boundary. Recording this changes no code.
- **F3 (S5 contract):** S5 must compare the policy's required checkout set with the observed identities and report every required checkout that is missing or unresolved before any aggregate result; a policy uuid held under another checkout id is a conflict.

## Acceptance and follow-up (the Principal, 2026-12-03)
**Decisions:** "accept S1–S3, authorise the follow-up and save it."
- **S1–S3 ACCEPTED**, limited to the implemented and verified S1–S3 behaviour. **Not established:** that any fix is in effect in any of the eight checkouts (none has an identity); carrier-policy compliance; S4, S5, S6; F7; verification by a different model or a human (both reviews were fresh-context agents on the same model).
- **Focused verification saved verbatim:** `docs/eks/evaluation/20261203-2046-eks-122-correction-slice-focused-verification.md` (ACCEPTABLE WITH CONDITIONS).
- **Follow-up (authorised, test-first):** RED `872f686a4` (5 failed, 62 passed: `version: True` and `1.0` accepted in declarations and policy; `{"EKS-2": {}}` and an entry with both lists empty accepted) → GREEN `488cc8240` (67/67; 779/779 `engineering_path`; 148/148 hooks). Guide C1: `requirement_of` listed; "a typo can never drop an obligation" narrowed to keys; checkout ids stated as unpatterned.
- **S4 contract (recorded):**
  - **C2:** `witness_valid` may be set only for a witness that is qualified and whose source `verify_witness_sources` has verified at its pinned commit; S1–S3 establish neither (the F9 guarantee rests on this).
  - **Stage order:** "loaded from outside the copy" and timeout must be decided before "absent required" and "broken required", so that a run which loaded code from elsewhere can never yield a behavioural counterexample. Today's order (guide, "How it works" §1) ranks them after; S4 changes it test-first.
  - **F7:** see the correction-slice section.
- **S5 contract (recorded):** **C3:** an identity record that carries a policy uuid under another checkout id (including `"main\n"`) must not resolve `OK`/`NO_REQUIREMENT`; checkout ids get a format rule; together with F3 (required-but-unobserved checkouts reported before any aggregate).
- **Not authorised:** S4–S6, identity provisioning, carrier policy, sandbox probes.

## Risks
- Witness hermeticity (R-2) is declared, not detected, in S2.
- S1–S3 alone always yield effect UNDETERMINED for required checkouts (no witnesses run until S4): honest, not useful yet.

## Open questions
Principal decisions 1–4 (carrier policy, its location, identity provisioning, sandbox probes) — needed for S4–S6, not for this slice.

## Next actions
After S3: report evidence; S4 waits for the probe permission.
