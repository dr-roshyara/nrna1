# D-S3-4: canonical LCOM4 implementation decision: plan (EKS-101)

| Field | Value |
|---|---|
| **Status** | **CANDIDATE: awaiting the Principal's review** |
| **Story** | `docs/knowledgeos/backlog/EKS-101-d-s3-4-canonical-lcom4-decision.md` |
| **Authority** | Principal Review — EKS-100, Q-4 (2026-11-28): a bounded decision commission; the one exception to the freeze |
| **Risk tier** | documentation and read-only measurement → R0 (nothing under `app/` or `scripts/` changes) |
| **Baseline** | HEAD `072fdbdf4` |

Engineering briefing: skipped — not a product change (an EKS decision proposal; no `app/` path changes)

## 1. Objective
Give the Principal what is needed to decide **which LCOM4 implementation is canonical**, so that EKS-86 is no longer blocked by the missing decision. EKS-86 is still separately blocked by EKS-84, and neither is authorised.

## 2. What is already known (to be verified, not assumed)
- **The contract exists and is approved:** KOS-LCOM4-CONTRACT-001 (PO/ARB D-1 … D-4, 2026-08-16). The fixtures and `expected.json` are the **specification**.
- **The three "implementations" are not three copies.** They have different roles:
  - **PHP reference collector:** PHP source → method graph → LCOM4, using an AST parser.
  - **Python independent collector:** the same, from the written contract, using its own scanner.
  - **PHP domain `Lcom4`:** the graph algorithm only.

  "Duplicate implementations" (SC-2) may therefore partly be a **mis-framing**. That is the first thing to check.
- **The Principal's constraints:** new EKS development is Python; EKS must be usable by any project. LCOM4 over PHP code is language-specific by nature.

## 3. Questions the decision must answer
1. **Roles:** for each implementation, which callers, tests and observation streams use it, and which purpose does it serve?
2. **Conformance:** does each collector pass the approved fixtures? (The graph-only `Lcom4.php` is checked on the fixture graphs.)
3. **Agreement on real code:** do the PHP and Python collectors give the same values on PublicDigit classes, for example all of `app/Contexts/Membership/Domain`? List every disagreement with its cause.
4. **Architecture fit:** what does "canonical" mean in a Python, product-independent, hexagonal EKS? Candidate options:
   - **O-1:** the PHP reference is canonical; EKS invokes it through an adapter.
   - **O-2:** the Python collector is canonical (no AST: a scanner risk).
   - **O-3:** **the contract plus conformance suite is canonical.** EKS owns the language-neutral metric (component counting over a supplied graph) in its domain; the **product supplies a language-specific extractor** (for PublicDigit, PHP) that must pass the conformance suite; other implementations become test oracles.
   - Any other option the evidence supports.
5. **What happens to the others:** kept as evidence, kept as a conformance oracle, or retired *later*. Nothing changes now.
6. **What is still undecided afterwards:** thresholds, EKS-84, EKS-86, EKS-74 persistence.

## 4. Method (read-only)
- Read the contract records, `expected.json`, the fixtures, the three implementations, their tests and callers (`git grep`).
- **Run, read-only, in a scratch directory** (no repository writes):
  - the Python collector on the fixtures and on the chosen real-code set;
  - the PHP collector on the same, through `scripts/observations/lcom4-observer.php` (prints observations; writes no stream unless told to; **verified before running**);
  - the PHP unit conformance tests `tests/Unit/Lcom4CollectorTest.php` and `tests/Unit/Lcom4VerificationSuiteTest.php` (pure unit tests, no database; checked before running).
- **Not run:** `php artisan`, anything touching a database, the observation runtime's write path.
- Compare outputs; classify each disagreement (contract ambiguity / scanner limitation / parser difference / bug).

## 5. Deliverables
1. **Discovery report and decision proposal:** `docs/eks/architecture/brainstorming/20261128-HHMM-eks-d-s3-4-canonical-lcom4-decision-proposal.md`, with evidence labels. Placement is the EKS proposal convention; `doc-placement` gives exit 2.
2. **An independent read-only review**, recorded verbatim.
3. **Updates:** the story, CONTEXT, the session log; a commit per step.
4. **Stop** at the Principal's decision. **No implementation follows** without separate authority.

## 6. Task checklist (after approval)
- [ ] T-1 Discovery: roles, callers, tests (sourced).
- [ ] T-2 Measurements: fixtures and real code, both collectors; graph-only check.
- [ ] T-3 Options, recommendation and exact decision text; commit.
- [ ] T-4 Independent review; record it verbatim; commit; stop.

## 7. Risks
| Risk | Mitigation |
|---|---|
| Running a script writes a stream | each runner is read before running; only stdout is used; `git status` is checked after |
| Scope creep into EKS-86 | non-goals; no code |
| Recommending by preference | options judged against the approved contract, measured agreement and the Principal's constraints (Python, product-independent) |
| The PHP tests need the database | checked before running; not run if so |

## 8. Open questions (Principal)
- **Q-1:** approve the method, including the read-only runs of the two collectors and the two PHP unit tests?
- **Q-2:** which real-code set for the agreement check? Proposed: `app/Contexts/Membership/Domain` (the pilot's context) plus the classes named in `lcom4.jsonl`.

## 9. Next actions
The Principal reviews this plan. On approval: T-1 … T-4.

## Traceability
- EKS-101.
- KOS-LCOM4-CONTRACT-001; KOS-CONTRACT-NEUTRALITY-001.
- EKS-74, EKS-86, EKS-84.
- The S3 commission draft (P-5; SC-2); DEC-1 §11.
- Principal Review — EKS-100, Q-4.
