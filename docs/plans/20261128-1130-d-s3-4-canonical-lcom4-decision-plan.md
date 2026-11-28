# D-S3-4: canonical LCOM4 implementation decision: plan (EKS-101)

| Field | Value |
|---|---|
| **Status** | **APPROVED** (Principal DDD Architect Commission — EKS-101 Canonical LCOM4 Decision (D-S3-4), 2026-11-28; Q-1 and Q-2 approved with conditions, §11). *Superseded:* CANDIDATE |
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

## 10. Handover after EKS-102 (2026-11-28; prepared under "EKS-102 Final Closure and EKS-101 Handover", not executed)

| Item | State |
|---|---|
| **Decision to be made** | **D-S3-4:** the canonical LCOM4 implementation (SC-2; DEC-1 §11), so that EKS-86's decision dependency is removed. EKS-86 also depends on EKS-84 (NOT AUTHORISED) |
| **Authorisation** | Principal Review — EKS-100, Q-4 (2026-11-28): "a separate, narrowly scoped commission to resolve the canonical LCOM4 implementation decision … the one bounded exception to the EKS expansion freeze … must not authorise EKS-84, EKS-86, implementation, methodology changes or unrelated EKS expansion." Order: after EKS-102 (Principal Review — EKS-102 Revision 2) |
| **Plan status** | **This plan is CANDIDATE: not yet reviewed or approved.** Open questions Q-1 (method, including read-only runs of the two collectors and two PHP unit tests) and Q-2 (the real-code set) need the Principal's answer before T-1 |
| **Scope** | discovery of roles, callers and tests; conformance against KOS-LCOM4-CONTRACT-001 fixtures and `expected.json`; agreement of the PHP and Python collectors on real code; options O-1 … O-3 (or others the evidence supports); decision text; independent review |
| **Evidence already identified** | contract KOS-LCOM4-CONTRACT-001 (PO/ARB D-1 … D-4, 2026-08-16); `scripts/observations/examples/lcom4/` (fixtures and `expected.json`); `Lcom4Collector.php` (PHP AST reference); `lcom4_collector.py` (independent Python, its own scanner; KOS-CONTRACT-NEUTRALITY-001); `Capabilities/Cohesion/Domain/Lcom4.php` (graph algorithm only); `tests/Unit/Lcom4CollectorTest.php`, `Lcom4VerificationSuiteTest.php`; `lcom4.jsonl` (2 rows); EKS-74 (DEFERRED: availability, persistence); EKS-86 |
| **Preconditions** | EKS-102 formally closed by the Principal; this plan approved (Q-1, Q-2) |
| **Forbidden** | any change, migration, retirement or consolidation of an LCOM4 implementation; EKS-84, EKS-86, EKS-74; thresholds; CLAUDE.md, hooks, npm scripts, settings; EKS-100 changes; database-touching runs; push |
| **Principal decision points** | approve the plan; choose the real-code set; then decide D-S3-4 on the proposal and review |
| **Deliverables** | the discovery and decision proposal (`docs/eks/architecture/brainstorming/…-eks-d-s3-4-canonical-lcom4-decision-proposal.md`); a verbatim independent review; story, CONTEXT and session log |
| **Verification** | `git status` after every probe (no stream or file written); conformance outputs kept in scratch; every claim sourced; [V]/[I]/[P]/[R] labels |

## 11. Principal decision on Q-1 and Q-2 (2026-11-28)
- **Q-1 (method): approved with preconditions.**
  - Read-only execution of the PHP reference collector, the Python independent collector and the two PHP unit tests, **only after** inspecting each one's execution path for writes (database, filesystem, caches, fixtures, external services).
  - **What is not demonstrably read-only is not executed;** it is inspected and reported.
  - Nothing is altered to make execution possible.
- **Q-2 (candidate universe): approved.**
  - `app/Contexts/Membership/Domain` plus the classes recorded in `lcom4.jsonl`, reconciled first: enumerate, find overlap and duplicates, record exclusions with reasons.
  - No silent expansion. The registry is **not** treated as authoritative where it conflicts with the source.
- **Scope:** a decision study only. No implementation, collector, test, fixture, hook, MCP/API, CLAUDE.md/A′ or EKS-100 change; no push.
