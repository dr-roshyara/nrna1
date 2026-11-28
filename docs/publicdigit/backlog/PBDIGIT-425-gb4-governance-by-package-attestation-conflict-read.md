# PBDIGIT-425: GB-4 — Governance's by-package read of register attestations (conflict detection)

**Status:** NEW (created 2026-11-28 by Session A) · **Tactical design authorised (D-442 Q-N4)** · **Design direction approved** (2026-11-28, the Principal: Q-G1 … Q-G6 = (a) — C-2 also refuses on a package conflict; other differences reported, not classified; every recorded attestation counts, unreadable fails closed; D-407 field allow-list and deterministic order; jsonb scan, no migration or index; no day parameter) · **Design clarification:** knowledge-boundary coherence (C-2 closes once and reads both the part and the package within that one boundary) — **written in plan §8a, resolved from D-357 / D-366 / D-399, awaiting the Principal's review** · **Rev 2 accepted and implementation AUTHORISED (D-443)** · **Context:** Governance (owner) · **Consumer:** Organisation's import coordinator S-5 (not built) · **Minimum journey:** Membership → Newsletter → root Forum (D-423), step 1 of D-442's order.

## Why
A party joins with its existing register, attested by a resolution part (S-2a). Governance's existing reads (C-1 lookup, C-2 authority answer) read **exactly one cited part**; they "neither discover a package's attestations nor detect conflicts" (D-403). D-397 requires every consumer to **refuse conflicting package fingerprints for the same package id** and never choose silently between attestations. D-403 makes a Governance read **by package** a prerequisite of S-5: "S-5 must not be authorised for execution before that capability exists."

## What (to be designed; plan `docs/plans/20261128-0838-gb4-governance-by-package-conflict-read-tactical-design-plan.md`)
A published Governance read: for one organisation and one package id, every recorded attestation of that package, closed against the organisation's knowledge boundary (D-357, D-366), with a verdict on the one decided conflict (different package fingerprints). Plus the decision D-403 left open: whether C-2 itself refuses on a conflict.

## Progress
- [x] Tactical design (D-442) → Rev 2 accepted, implementation authorised (D-443)
- [x] **Implemented test-first** on branch `governance/gb4-by-package-conflict-read` (`c90651dfe`; tested-code hash `8f0154a8…` = committed): `RegisterPackageAttestations::list` (one close), `PackageAttestationReader::readWithin` (internal), the answer types, the port method and its jsonb adapter; C-2 refuses `conflicting-attestations` within its single close. Unit 18, PostgreSQL 8, architecture 3; planted faults P1, P3–P6 caught (P2 not observable, disclosed); regression clean apart from known baselines. Guide `developer_guide/governance/26_gb4_by_package_conflict_read.md`; evidence `docs/publicdigit/governance/evidence/2026-11-28-pbdigit425-gb4/`.
- [x] **Independent review: ACCEPT WITH CHANGES** (2026-11-28, `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit425-gb4-independent-implementation-review.md`): §8a single close and the contract confirmed sound; GB4-1 major latent fail-open (a non-string `package` escapes the type-strict match), GB4-2 … GB4-5 minor, GB4-6 … GB4-11 observations / nits. Disposition of the findings awaits the Principal.
- [ ] Findings disposition → the Principal's acceptance → merge → main-tree verification

## Acceptance (when implemented, after approval)
Test-first; PostgreSQL tests on the isolated harness incl. organisation isolation; architecture guards; an independent review; the Principal's acceptance; guide `developer_guide/governance/<next>_gb4_by_package_conflict_read.md`.

## Not in scope
S-5, S-3, S-6e, MEM-12, S-7, S-2b; any migration or index; withdrawal / supersession (D-399); production.

**Traceability:** D-357, D-366, D-396 … D-399, D-401, D-403, D-405, D-407, D-408, D-438, D-442 · master plan rev 4 GB-4 (MP:70, :81).
