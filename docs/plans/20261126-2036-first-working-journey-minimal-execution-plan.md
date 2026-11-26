# First working journey: minimal execution plan (CANDIDATE)

| | |
|---|---|
| **Status** | **APPROVED (D-393, 2026-11-26).** **S-1 authorised** (development and test; one commit on a dedicated branch). **Every other slice still needs its own go** |
| **Author** | Session A |
| **Contract** | `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` (TC-1 … TC-10, F-1 … F-16) |
| **Decisions** | D-383 … D-392; order D-351 (step 2 → step 3), D-356 |
| **Rev 2 (2026-11-26)** | PDR-1 decided as **D-392**; S-2 split into **S-2a (G-4 attestation)** and **S-2b (G-5 determination)**; the member-number policy added as a gate before S-3 and S-5 |
| **Rev 3 (2026-11-26)** | **D-396:** the S-2a row is split into **S-2a-1** (recording), **S-2a-2** (read side and authority answer) and **G-2** (D-391 citation and notice). D-397 … D-399 give the G-4 contract. No other slice or sequence changes. **S-1 merged (D-395); S-2a-1 not authorised** |

## Objective
The smallest path to the first legitimate Newsletter R1 send at the root unit:
1. a founded organisation;
2. a bound registrar;
3. an attested register imported add-only;
4. in-force members with contacts;
5. a designated, bound editor.

## Slices
| Slice | Purpose | Context | Depends on | Blocked by a decision? |
|---|---|---|---|---|
| **S-1** | **G-1: `RecordingAuthorityPort` adapter** (the founding registrar may record) | Governance | none (unit/PG tests with caller-supplied days) | no |
| ~~S-2a~~ | *(rev 3: split by D-396 into the three rows below; original text: G-4 part type; the AuthorityCheck act for attested recording; the D-391 citation check and notice event)* | — | — | — |
| **S-2a-1** | **G-4 "attest register package" recording only** (D-387, D-397 … D-399); plan `docs/plans/20261126-2106-…` (candidate) | Governance | S-1 | no |
| **S-2a-2** | **G-4 read side:** the published attestation lookup and the attestation-based authority answer (`record-attested-membership`). Governance owns both; D-357 / D-366 query boundary; organisation isolation; answers cite exactly one part (D-397) | Governance | S-2a-1 | no |
| **G-2** | the D-391 citation and notice safeguard (self-designation) | Governance | S-1 | no |
| S-2b | **G-5 "standing determination"** part type (D-390): a **separate part** with its own evidence (filed statutes fingerprint and clause), cohort and lifecycle (TC-7) | Governance | S-1; cites G-4 rows | no |
| S-3 | Organisation person record (with the D-392 organisation-local member number) and contacts (TC-8), `IssueReference` integration; Organisation persistence | Organisation (+ Identity call) | **PL-13 P1 accepted** (shared migration path with P2) | **the member-number uniqueness/reuse policy and the held-row resolver** (D-392 "not decided"; business rules where they are) |
| S-4 | Membership `RecordAttestedMembership` (add-only; refuse when a Member exists; attested provenance with a basis reference), **consuming** the Governance-owned `record-attested-membership` answer (D-396; built in S-2a-2) | Membership | none for the unit level; S-2a-2 for the real answer | no |
| S-5 | Organisation import coordinator: package, snapshot, execution, resumption, report; correspondence per D-392 (TC-2 table), held rows and the audited human resolution; **cites exactly one attesting part and verifies both fingerprints under its canonical serialisation (D-397, D-398)** | Organisation | S-2a-2 (S-2b where termless rows exist), S-3, S-4; Membership read contract (MEM-12) for "identical" and the projection | **as S-3** |
| S-6 | I-6 + Platform founding step 6 | Identity, Platform | **C-1** (pilot, risk), an I-6 go | **C-1** |
| S-7 | Newsletter R1 (its own EP-01 plan; D-367) | Communication (new) | S-5, S-6, PL-13 P3, `sendNewsletter` | — |
| (cond.) | G-2/G-3: claims officer and `manage-claims` | Governance | S-1 | only if other officers must sign in |
| (prereq.) | PL-13 P2, P3 | Organisation, Governance | P1 accepted | goes not given |

## The first implementation candidate: S-1 (G-1 adapter)
- **Why S-1:**
  - it is the bottleneck (nothing can be recorded outside tests without it, F-11);
  - it is **Governance-internal** (no new cross-context dependency);
  - it needs **no open decision**;
  - it reuses existing types (`RecordingRequest`, `FoundingRegistrar`, `FiledDocuments`).
- **Scope:** an Infrastructure adapter implementing `RecordingAuthorityPort`, answering from the `FoundingRegistrar` record and `isFiled` (TC-7). Provider binding for **development and test only**; no migration expected (it reads existing Governance stores).
- **Tests (RED first):**
  - authorised for the registrar's own office, holder and day;
  - refused for another person, another office, a day before `from`, unfiled documents, another organisation;
  - the evidence is recorded;
  - the bootstrap is never consulted (architecture guard: the adapter imports no Identity claim types);
  - the existing `RecordingPipeline` tests stay green.
- **Acceptance:**
  - gate A–F as D-380;
  - no new Architecture failures beyond the 4 known ones (PBDIGIT-358);
  - developer guide `developer_guide/governance/<nn>`.
- **Not in S-1:** G-2 … G-5, any Membership or Organisation change, production.
- **D-351 fit:** step 2 (S3-1e and Membership completion).

## Risks
- **The PL-13 P1 acceptance delay** blocks S-3 and S-5 (Organisation persistence).
- **The Membership read contract (MEM-12)** is not built: until it is, "identical facts" and the projection are unavailable, and such rows are Held (TC-3).
- **The Newsletter context does not exist:** S-7 is a full EP-01.

## Next actions
1. ~~The Principal decides PDR-1.~~ **Decided: D-392.**
2. ~~The Principal decides PL-13 P1 acceptance.~~ **Accepted and merged (D-394).**
3. ~~Approval of this plan, then a go for **S-1**.~~ **Approved and authorised (D-393); S-1 accepted and merged (D-395).**
4. Before S-3 or S-5: the member-number uniqueness and reuse policy, and who resolves held rows (D-392 "not decided").
5. **S-2a-1:** U-1 … U-4 recorded (D-396 … D-399). **Next: acceptance of the S-2a-1 plan, then a separate go.** S-2a-2, G-2, S-2b, S-4 and S-5 each need their own go.

**Traceability:** contract TC-1 … TC-10 · D-351, D-356, D-380, D-383 … D-399.
