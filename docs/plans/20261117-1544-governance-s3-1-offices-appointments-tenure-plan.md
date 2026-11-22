# Governance S3-1: organs, offices, appointments, tenure and AuthorityCheck by the actual office holder (plan, PROPOSED)

**Status:** **APPROVED 2026-11-17 (D-278)**, with Q-27 → **D-276** (root unit only) and Q-28 → **D-277** (`…/Organisational/`). *(History: PROPOSED, awaiting the Principal's approval (EP-01).)* No code before approval. Authorisation to build exists in principle (D-269); **this plan and its two questions (§7) need approval first.**
**Author:** Claude (Session A), 2026-11-17.
**Accepted design (consumed, not redesigned):**
- **D-157:** Governance thin slice, `docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md` §4, §6.
- **D-208:** Governance completion.
- **D-216:** release-1 blueprint T-1, `governanceClosedThrough`, GQ-1 … GQ-3.
- **Rules:** D-144, D-145, D-148, D-149, D-150, D-167; ownership from D-214.

## 1. Objective (business)

A committee can be recorded (from the organisation's evidence, D-148) with its offices, including the functional offices **newsletter editor** and **forum moderator**. People are appointed to those offices for a term. **Every later act is then checked against the person who actually holds the competent office on that date**, never against an admin or owner role (D-167).

This is the prerequisite of every "who may act" answer: Membership admissions (D-149), forum moderation (D-150), newsletter sending (D-58).

## 2. Background and findings (verified 2026-11-17)

- **`app/Contexts/Governance` already contains a legacy model:**
  - `Domain/Committee/Committee` (members with **roles**), used only by `Api\Governance\CommitteeMemberController`, which is **PBDIGIT-368 S-4**, any member assigning any role;
  - `Domain/Authority/AuthorityAssignment` (delegation, **deferred** by D-157 §4);
  - `Domain/Approval`.
  - **None models Organ / Position / Tenure / Resolution / AuthorityCheck as accepted.** Extending the role-based `Committee` would make roles the authority model, against D-167.
- **Membership already consumes `AuthorityCheckPort`** (`app/Contexts/Membership/Application/Organisational/Ports/AuthorityCheckPort.php`); today it is answered by interim adapters. S3-1 provides the real answer.
- **No S3-1 code, story or plan existed** before this document.

## 3. Scope

**In (S3-1, from D-157 §4 "required" and the S3-1 list of D-269):**

| Element | From |
|---|---|
| **Organ** (committee): established, attached to units, ended (D-145 on unit end) | D-157 §6.1 |
| **Position** with **tenures**: ordinary offices and **functional offices** (editor: series + unit scope; moderator: forum scope); one holder per exclusive office (G-I1); a tenure only with a Basis | D-157 §6.1 |
| **Resolution** (minimal): appoint, end term, create office, designate editor / moderator, with competence evaluation per part; minimal Sitting evidence | D-157 §4, §6.3 |
| **Registrar bootstrap**: entries "recorded from evidence", challengeable | D-148 |
| **DecisionLog** with `governanceClosedThrough` (refuse recordings at or before the boundary; NOWAIT close) | D-216 (1) |
| **AuthorityCheck** query: `Authorised(tenureRef, competence, citation, decisionRef)` / `NotAuthorised` / `Unknown` at d as known at τ; `Unknown` beyond the boundary | D-157 §6.2, GQ-1 |
| **T-1 `OfficeCoverageAsAt`** (is forum F covered by a moderator tenure at τ), no holder identity returned | D-216 T-1, T1-3 … T1-7 |

**Out:**
- RuleProvision structured grants (document level only, if needed for citations);
- delegation (D-76, D-78);
- RemedyApplication;
- precedence and area rules (D-147);
- motions from Deliberation;
- **recording written participation rules** (S3-2). **K-7 `ParticipationRuleAsAt` is in S3-1d (P-2, D-347)**;
- mandate events to Authorization (S3-2);
- any HTTP / frontend contract (Session B waits for an accepted read contract, P-14);
- **any change to the legacy committee code** (that is PBDIGIT-368's fix-or-retire decision).

## 4. Design decisions (derived; proposed where marked)

| # | Decision | Basis |
|---|---|---|
| G1 | **New model beside the legacy one:** `app/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational/`, as Membership did; the legacy `Committee` stays frozen and is never read as authority | precedent (Membership `Organisational`); D-144, D-167 · **[Q-28]** |
| G2 | Per-organisation database, routed (D-164, D-233); a Governance ledger clock / DecisionLog head like Membership's | D-164, D-216 |
| G3 | Corrections are new records; nothing edited | D-157 §6.4 |
| G4 | The consumer stores the answer as its act's basis | D-157 §6.2 |
| G5 | Units are referenced, not owned: the Organ's attachments need **active units on every date** (G-I7), which Organisation owns (S4, later) | D-142, D-157 · **[Q-27]** |

## 5. Task checklist (strict TDD; each its own commit, guide and evidence)

- [x] **S3-1a:** domain (pure PHP), **done 2026-11-18** (D-294; PBDIGIT-389; guides `developer_guide/governance/01` … `03`):
  - Organ, Position / Tenure (G-I1, Basis, functional-office scope), Resolution parts with competence;
  - invariants and proofs GC-1 … (the relevant GC rows), G-I1, G-I4, G-I7 (per Q-27).
- [x] **S3-1b:** application, **done 2026-11-18** (D-297; guides `04` … `06`; awaiting Principal review):
  - commands `EstablishOrgan`, `CreatePosition`, `StartTenure`, `EndTenure`, `RecordResolution` (registrar, D-148);
  - the recording authority (registrar ≠ decider).
- [x] **S3-1c:** persistence: parity migrations (PBDIGIT-359 gate), DecisionLog, `governanceClosedThrough`, routed adapters, organisation isolation (ISO). **Accepted for development and test 2026-11-21 (D-340;** plan `docs/plans/20261119-0252-…`; commit `cad0a001c`**);** not production readiness.
- [ ] **S3-1d:** `AuthorityCheck` and `OfficeCoverageAsAt`, with **GQ-1 … GQ-3, T1-3 … T1-7** on PostgreSQL, including real concurrency for the boundary (T1-5); and `ParticipationRuleAsAt` (K-7), answering "platform default (D-161)" when no written rule is recorded (D-168), refused beyond `governanceClosedThrough` (GQ-2) (**P-2, D-347**). **Not authorised.**
- [ ] **S3-1e:** wire Membership's `AuthorityCheckPort` to the Governance answer (Published Language; no Governance class in Membership), behind the existing D-238 contract.

## 6. Risks

- **Units before Organisation S4 (Q-27):** the largest; it decides how G-I7 is enforced in S3-1.
- **Two Governance models in one folder** confuse readers. Mitigation: G1 naming, guides, and an architecture guard that the new model never imports the legacy `Committee` / `AuthorityAssignment`.
- **Scope pull** towards fixing PBDIGIT-368 S-4 through the new model: kept out (Principal decision).

## 7. Open questions (for the Principal; recommendations, not decisions)

**Q-27. An Organ must be attached to active units (G-I7), but units belong to Organisation S4, built after S3.**

| Option | Meaning |
|---|---|
| **A (recommended)** | S3-1 consumes a **`UnitsAsAt` port** (Published Language, owned by Organisation). Until S4 exists it is answered by an interim adapter over today's organisation units, **read-only**. G-I7 is enforced through the port; S4 replaces the adapter. |
| B | Build S4's unit registry first, so S4's core comes before S3-1. Reorders D-266. |
| C | Attach organs to opaque unit references with no validity check until S4. Breaks G-I7 for a while. |

**Q-28. Where the new model lives.**

| Option | Meaning |
|---|---|
| **A (recommended)** | `…/Governance/*/Organisational/`, beside the frozen legacy code, with a guard against cross-imports. |
| B | A new top-level context folder. Clearer, but splits Governance across two folders. |

**Addendum (2026-11-17, later):** **no organisation-unit data exists** in the repository, so Q-27's Option A is restated as **A′: the interim adapter knows only the organisation's root unit** (D-114). See `docs/publicdigit/architecture/reviews/2026-11-17-session-a-decision-package-s3-1-security-s2-geography.md` §1–§2.

## 7a. Root-unit identity (D-280)

- **The reference:** `rootUnitId = UUID v5(fixed PublicDigit namespace, organisation id)`.
  - The namespace is a constant **owned by Organisation's Published Language**.
  - Governance stores and compares a `UnitRef` (that UUID, with its organisation).
- **Interim adapter:** answers `{rootUnitId(org)}` for dates on or after the organisation's registration; refuses earlier dates and other organisations. *(2026-11-19, D-336: the refusal of earlier dates is **deferred to Organisation S4**, which supplies the calendar mapping (PL-13) and must implement and verify it; the requirement stands.)*
- **S4:** creates its root unit with exactly `rootUnitId(org)`. One **contract test** runs against the interim adapter now and against S4's later.
- **Isolation:** `rootUnitId(A) ≠ rootUnitId(B)`; the port answers only for the organisation asked about.

## 8. Progress

- 2026-11-17: plan written (no code).
- 2026-11-17:
  - APPROVED (D-278), with D-276, D-277 and D-280.
  - **Security gate before S3-1a, satisfied on the backend:**
    - PBDIGIT-368 S-3 / S-4 / S-5 retired (`f64613ecb`);
    - S-8 / S-9 (`db8bc1472`, `00bcc5081`);
    - PBDIGIT-383 S-10 / S-11 (`2132c1d65`).
  - **Frontend retirement pending with Session B.** S3-1a is next.
- 2026-11-18:
  - **S3-1a authorised (D-294);** story PBDIGIT-389.
  - **S3-1a-1 done:** value objects and Organ, test-first; guide `developer_guide/governance/01`.
  - Open question: what happens to a joint committee when one of its units ends (fails closed meanwhile).
  - **S3-1a-2 done:** Position and Tenure; guide `02`.
  - **S3-1a-3 done:** Resolution, Part, CompetenceEvaluation, Correction; guide `03`. **S3-1a complete.** S3-1b needs the Principal's go.

## 9. Next actions

1. **Principal:** approve this plan; answer Q-27 and Q-28.
2. **Then:** S3-1a test-first.

**Traceability:** D-144, D-145, D-148, D-149, D-150, D-157, D-164, D-167, D-208, D-214, D-216, D-233, D-266, D-269 · PBDIGIT-368 (S-4) · Membership `AuthorityCheckPort` (D-238).
