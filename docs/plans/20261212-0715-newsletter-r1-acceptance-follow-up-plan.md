# Newsletter R1 — acceptance follow-up (D-553): O-1 evidence and the C-1 plan revision — plan

**Status:** IN PROGRESS (2026-12-12). **Owner:** Session A. **Stories:** PBDIGIT-446, PBDIGIT-447, PBDIGIT-448.
**Authority:** D-553, the Principal's decisions of 2026-12-12 given in Session A on the reviewer's recommendation:
- G-1b accepted, with its limitations recorded;
- O-1 acceptance pending per-test RED evidence;
- C-1a not accepted yet; a revised plan goes to independent review.

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## Objective
1. Record D-553.
2. Give the Principal evidence for O-1's TDD deviation:
   - that each behavioural test went RED genuinely on its own;
   - that the batch hid nothing;
   - that Step 0 added no behaviour.
3. Prepare C-1 plan Rev 2.4.12. It covers C1aR-2, C1aR-3 and C1aR2-1, the `\sprintf()` contradiction (P9 / F-P1 against F10 (i)) and the non-existent `Illuminate\Support\collect` (N33 / F-N4). It goes to independent review, and then to the Principal for a GO on C-1a's revision.

## Scope
- **Changes:** documentation and evidence only. Production code is not changed (D-553: "do not change production code merely to eliminate the deviation"). The C-1a guard is not changed until the Principal grants a GO on the reviewed revision.
- **Branches:** every branch, commit and review record is preserved. Nothing is merged, pushed or cleaned up.

## Risk tier
Docs and evidence only (`docs/plans/`, `docs/publicdigit/**`, the evidence folders, `.claude/`): no product path. **R0.** The C-1a guard change that the revision prepares is R2 (`tests/Architecture/**`), as in the C-1 plan §9.

## Design decisions
- **O-1 evidence.** Re-run each of the 11 O-1 unit tests on its own (`--filter`) against the recorded Step 0 copies, which are loaded before the autoloader. Diff the Step 0 copies against the base commit. All runs happen in the O-1 worktree and leave its files unchanged. No production code is touched.
- **The C-1 revision**, as proposed for review; the decisions belong to the Principal:
  - **C1aR-2:** add `Fiber`, `RecursiveArrayIterator` (and any subclass of an F10 (d) class, checked by Reflection) to F10 (d). Refuse method calls named `__invoke`, `call` or `bind` (and `bindTo`) in the Domain. Add an L9 test that lists every internal class of the approved extensions with a `callable` or `Closure` parameter and requires each to be refused or explicitly admitted.
  - **C1aR-3:** in a Domain callable position, the class part of a callable must be `$this`, `self`, `static`, `X::class`, or a string literal that resolves to an allowed class. A variable class part, an unresolvable string, or a facade alias is a violation.
  - **C1aR2-1:** in a Domain call argument, refuse an array literal with a duplicate literal key, a spread item, or a non-literal string item next to a class-like string.
  - **The `\sprintf()` contradiction:** P9 and F-P1 use a literal format (`\sprintf('%d', 1)`). F10 (i) stands.
  - **The `collect` reference:** N33 and F-N4 name a real namespaced vendor function (`Illuminate\Support\php_binary`). The non-existent `collect` case stays as an "unresolvable" case.

## Task checklist
- [x] D-553 recorded (register §11.350, `7e82d9894`); CONTEXT; session log
- [x] O-1 per-test RED evidence plus the Step 0 diff — `c0ed33a18` on `organisation/pbdigit448-o1` (README §7): 11/11 RED alone, 0 errors, reasons identical to the batch; Step 0 = one constant-bodied `now()` + the declared API, no test passes on it
- [x] C-1 plan Rev 2.4.12 (§34; corrected rows N33, F-N4, P9, F-P1) — `3a6f2a742`
- [x] Independent review of Rev 2.4.12 (REVISE, R2412-1 … 8) → Rev 2.4.13 (`a7d2a9b89`) → focused re-check ACCEPT WITH CONDITIONS (R2413-1 … 4) → Rev 2.4.14 (`2e1da014d`), editorial
- [x] Report to the Principal: the O-1 evidence (for acceptance) and the reviewed revision (for a GO) — D-554
- [x] C-1a-r implemented and reviewed (`330fe0499`, `6c568ffaf`, `163d1779b`)
- [x] D-555 recorded (register §11.352); C-1 plan Rev 2.4.15 (§35, follow-up slice C-1a-f)
- [x] Independent review of Rev 2.4.15: ACCEPT WITH CONDITIONS (R2415-1 … 9) → Rev 2.4.16 (§35.12)
- [x] The Principal: Q-C1-19 (a) and the GO for C-1a-f (D-556)
- [x] C-1a-f implemented test-first (`34ab47b24`, `17760b5f6`); fresh review ACCEPT WITH CONDITIONS; claims corrected (`825ad2dba`)
- [ ] The Principal: C1afR-1 (close the trait/closure `parent::` variant, or limit) and C-1a acceptance

## Progress
- 2026-12-12: plan written; D-553 recorded; O-1 evidence committed; Rev 2.4.12 written; reviewed twice; Rev 2.4.14 ready for the Principal's rulings Q-C1-14 … Q-C1-18.

## Risks
- **O-1:** the Step 0 copies differ from the Step 0 state that was actually run. Mitigation: compare them with the RED record and with `red/step0.diff`, if present.
- **C-1:** Rev 2.4.12 widens the refusals, which may refuse legitimate C-1b code. Mitigation: each new refusal states its effect on legitimate code, as F1 (iv) already does.

## Open questions
None. The decisions in Rev 2.4.12 are put to the Principal after its review.

## Next actions
Record D-553 → O-1 evidence → Rev 2.4.12 → review.

## Traceability
D-551 · D-552 · D-553 · the C-1a reviews (C1aR-1 … 7, C1aR2-1) · the O-1 review (O1R-1 … 7) · `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` · `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md`.
