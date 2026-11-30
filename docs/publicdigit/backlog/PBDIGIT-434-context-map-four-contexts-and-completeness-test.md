# PBDIGIT-434: the product context map gets Identity, Organisation, Platform and ReferenceGeography, with a completeness test

**Status:** `✅ ACCEPTED BY THE PRINCIPAL (2026-11-30) — closed; not pushed or merged` · *superseded:* IMPLEMENTED, awaiting acceptance · AUTHORISED (plan, schema and implementation approved 2026-11-30) · created 2026-11-30 by the EKS session · **reclassified from EKS-112** (Principal, 2026-11-30: EKS/PKS boundary assessment accepted, "COMPLIANT WITH BOUNDED CORRECTIONS") · **Owner:** PublicDigit (PKS: `docs/knowledge`, a PKS location named by R-101) · **Consumer:** EKS (the briefing reads the map, supplied by the product's `eks:briefing` npm script)

## Why
The product context map `docs/knowledge/schema/bounded-contexts.yaml` is PublicDigit's controlled vocabulary of bounded contexts. It has been unchanged since 2026-06-27. Four ratified contexts are missing from it, so:
- knowledge-lint cannot accept them as `bounded_context` values;
- the EKS briefing refuses their paths as "under no context" (`UNRESOLVED_PATH`).

This story corrects the product's own registry and adds a product architecture test so the registry cannot silently drift from `app/Contexts/*` again.

**Value, stated honestly:** routing only. A routed Organisation path still gets no knowledge until a knowledge package exists (`MISSING_PACKAGE`).

## What
**Technical plan:** `docs/plans/20261130-2000-eks-112-context-map-four-contexts-plan.md`. It is reused, not duplicated. The plan's technical content stands.
- Four schema entries (`identity`, `organisation`, `platform`, `reference-geography`), as EKS-102 proposal rev 3.1 §2.1 specifies. No format change.
- `docs/knowledge/_meta/OWNERS`: four rows, owner "(to assign)".
- `tests/Architecture/BoundedContextMapCompletenessTest.php`, written RED first. Every `app/Contexts/*` folder is mapped or PENDING with its open decision (today: `Election`, ARB §3.7). PENDING grants no status.
- A product developer guide step (placement resolved with `php scripts/doc-placement.php` at implementation).
- **EKS-100 method change point MC-1** in the EKS evaluation record (plan D-5). This story is itself an EKS-100 cohort task once a decision row authorises it, and MC-1 must say so.

## Not in scope
- Election and Voting (ARB §3.7, not routed).
- Geography's baseline row (Q-3; Geography is already mapped).
- `app/Domain/*` coverage (Q-8).
- Knowledge packages.
- EKS code.
- Hooks and settings.
- Push, merge.

## Gates (separate; none collapsed)
1. The Principal approves the R2 plan (EP-01).
2. The **Knowledge Manager** approves the schema edit (`OWNERS`: "Edit `schema/*.yaml` → Knowledge Manager").
3. Implementation is authorised. *(Amended 2026-11-30, review F-2, option (b): this gate originally read "(a decision row)".*
   - *The authorisation is evidenced by the Principal's act recorded in the plan's Status row, not by a decision-record row.*
   - *No governing rule found requires a decision-record row for implementation authorisation. Searched: `docs/implementation/Implementation_Process_v1.1_Draft.md`, both `CLAUDE.md` files, `engineering/governance/`, `docs/publicdigit/implementation-roadmap.md`, `.claude/MEMORY.md`.*
   - *PublicDigit often records authorisations as decision-record rows (e.g. D-457). That is a convention, not a rule.*
   - *Consequence: PBDIGIT-434 is not an EKS-100 cohort entry (MC-1).)*
4. Tests first.
5. An independent read-only review.
6. Principal acceptance.

## Implementation and review (2026-11-30)
- **Commits:** RED `3ce4f248b` · GREEN `563a79dd3` · guide and MC-1 `fd934b632`.
- **Independent review: ACCEPT WITH CONDITIONS** (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit434-independent-implementation-review.md`).
- **Records correction (authorised by the Principal):**
  - F-1: MC-1 corrected additively.
  - F-2: option (b), gate 3 amended above.
  - F-4: plan §5a deviations.
  - F-6: guide wording.
  - F-3: TODO row, own row only.
  - F-8: session log and CONTEXT.
- **Deferred:** F-5 → **PBDIGIT-435**.
- **F-7, unresolved traceability note:**
  - The Knowledge Manager approval (act 2) is recorded as "the user's answer of 2026-11-30".
  - `OWNERS` names the Knowledge Manager as `nab.raj.sharma`.
  - The record does not establish, and this session does not infer, that the answering user is that role holder. The approval is therefore attributed to the act, not to a named person.
  - The Principal may confirm the attribution.
- **Records correction 2** (authorised with acceptance; no further review): MC-1 row 1 qualified (unmapped paths); V-1/V-2 qualified; plan status. Review of correction 1: `448f724ff`.
- **Status: ACCEPTED by the Principal, 2026-11-30.** Not covered by the acceptance: PBDIGIT-435, Election/Voting (ARB §3.7), `app/Domain/*`, EKS code, deployment.

## Traceability
- **EKS-102** proposal `docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md`, rev 3.1 (§2 accepted as a decision basis).
- **Readiness note:** `docs/eks/architecture/brainstorming/20261130-1900-eks-improvement-b-context-map-readiness.md`.
- **Original story:** `docs/knowledgeos/backlog/EKS-112-context-map-four-contexts-and-completeness-check.md` (now RECLASSIFIED).
- **EKS/PKS boundary assessment:** read-only, 2026-11-30. Accepted by the Principal as the decision basis. Its findings are recorded in EKS-112's reclassification note.
- **R-101** (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md:87`).
- **EKS-71** boundary tests.
- **OWNERS** approval table.
