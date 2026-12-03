# EKS-122 — K-2: is an accepted EKS fix in effect in the checkouts that must carry it?

- **Raised:** 2026-12-03.
- **Source:** the EKS gap-review session's architecture diagnosis (K-2), refined over five review rounds with the Principal Reviewer (ChatGPT, relayed by the Principal), 2026-12-03.
- **Owner:** EKS (the `engineering_path` tool). Carrier policy: the Principal.
- **Class:** EKS tooling (R1, EP-01-Light; `scripts/**`).
- **Status (2026-12-03, latest):** **Correction slice IMPLEMENTED** (RED `6de65a79e`: 23 failed, 291 passed; GREEN `c1c6732b6`); 774/774 `engineering_path`, 148/148 hook tests; real-repository smoke with `GIT_DIR` set: 8 checkouts inspected, integrity unchanged. **Awaiting verification of the corrections and the Principal's final acceptance of S1–S3.** F3 in the S5 contract; S4–S6 NOT authorised.
  *Superseded:* S1–S3 ACCEPTED WITH CONDITIONS by the Principal; correction slice F1, F2, F4, F5, F6, F8 AUTHORISED (test-first); F9 rule kept; F3 in the S5 contract (plan, section "Correction slice").
  *Superseded:* **S1–S3 IMPLEMENTED; independent review ACCEPTABLE WITH CONDITIONS** (`docs/eks/evaluation/20261203-1846-eks-122-s1-s3-independent-review.md`: required corrections F1 broken checkout aborts the scan, F2 unknown policy/declaration keys ignored; before S5: F3 required-but-unobserved checkouts, F4, F5, F6; F8 for S4); **awaiting the Principal's decision** on acceptance and on a correction slice. S4–S6 NOT authorised.
  *Superseded:* S1–S3 IMPLEMENTED, awaiting independent review and Principal acceptance.
  - RED → GREEN per stage: S1 `46caa89bd` → `cd6e33b75`; S2 `268ec7d36` → `3e58a4d50`; S3 `c434a48ab` → `7ef436339`; refactor `c33385cc6`. 700/700 `engineering_path` tests (409 before), 148/148 hook tests.
  - Real-repository smoke (read-only): 8 checkouts listed, all `UNIDENTIFIED` (none provisioned); index bytes and mtimes, staged entries, HEADs and refs unchanged.
  - Guide: `developer_guide/engineering_path/06_fix_effect_model.md`.
  *Superseded:* S1–S3 AUTHORISED by the Principal ("Authorise S1–S3").
- **Plan:** `docs/plans/20261203-1822-eks-122-k2-fix-effect-s1-s3-plan.md`.

## Problem
An accepted EKS fix is verified only in the checkout where it was made. Nothing establishes whether it is in effect in any other checkout, and no record states which checkouts must carry it (evidence: RC-A/C/H closed in main only; EKS-119 reached the worktrees by copy commits; EKS-120 "not propagated … needs a separate act"). File hashes and commit ancestry both give wrong answers on real cases (EKS-119's post-fix content differs from main's because EKS-120 changed the file later).

## Design baseline (accepted direction)
- **Effect** (an observation): qualified, versioned behavioural witnesses (the fix's own accepted tests, pinned to the acceptance commit and the file's sha256), static witnesses only for untested text; `IN_EFFECT` / `NOT_IN_EFFECT` / `UNDETERMINED` / `NOT_EVALUATED`.
- **Provenance** (identity of the content): `ACCEPTED_IMPLEMENTATION` / `UNCOMMITTED_IMPLEMENTATION` / `UNKNOWN_PROVENANCE`.
- **Compliance** (a judgement against the Principal's carrier policy): `COMPLIANT` / `VIOLATION` / `UNKNOWN` / `NO_REQUIREMENT` / `EXCLUDED`; identity problems first; unknown evidence never compliant.
- **Checkout identity:** a provisioned `eks-checkout-id` file in each checkout's own git directory (`--git-path`), read only by the diagnostic.
- **Dependency semantics:** environment → presence → load → witness exit code; never error-message matching.
- Read-only; witnesses only in a verified sandbox (S4); no propagation, no deployment platform, no second outcome observer.

## Stages
| Stage | Contents | Authorised |
|---|---|---|
| S1 | pure domain functions; exhaustive truth-table tests with an independent oracle | yes |
| S2 | declaration validation (fixes, witnesses, versions, qualification, replacement chains, dependencies, carrier policy shape) | yes |
| S3 | read-only checkout listing, identity reading, provenance evidence, integrity fingerprint | yes |
| S4 | sandbox runner and qualification | **no** (needs the probe permission) |
| S5 | `eks_path.py fix-effect` command | no |
| S6 | regression against the 8 real checkouts | no |

## Out of scope
Propagation; identity provisioning; the real carrier policy and the real fix declarations (they need the Principal's decision and S4 qualification evidence); the KnowledgeOS doctor; the outcome observer.
