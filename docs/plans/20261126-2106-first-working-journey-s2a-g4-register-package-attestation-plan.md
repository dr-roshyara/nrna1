# First working journey S-2a-1: G-4 register-package attestation recording (implementation plan)

## 1. Status
**COMPLETE — S-2a-1 ACCEPTED AND MERGED (D-402, merge `18da41b08` into `election-flow-updated`).**
- **History:**
  - plan accepted and implementation go: D-400;
  - implementation `8d51e362d`; independent review `11627a4ed`;
  - corrective follow-up `695fdb656` (character set D-401, plus F-3).
- **Open, not authorised:** PBDIGIT-413 (invalid UTF-8 in the command fingerprint, across all commands).
- **The table below is historical, as it stood at rev 3:** the candidate state before D-400.
- **Rev 3 (2026-11-26):** U-1 … U-4 were **ratified by the Principal and recorded as D-396 … D-399** (register §11.210). The parent plan's slicing is amended (rev 3).
- **Rev 2:** incorporated the proposed resolutions (decision brief `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md`).
- **Rev 1:** the earlier draft (superseded in place).

**Decision status (three separate things):**

| | Status |
|---|---|
| **(1) Principal decisions** U-4 (D-396), U-1 (D-397), U-2 TD-1/TD-2 (D-398), U-3 (D-399) | **approved and recorded** |
| **(2) This plan** | **CANDIDATE, awaiting Principal acceptance** |
| **(3) Implementation authorisation** | **absent**: recording the decisions grants none |

## 2. Authorisation
**S-2a-1 is not authorised.** It needs:
- ~~(1) U-1 … U-4 and the slicing change recorded~~ **done: D-396 … D-399**;
- (2) this plan accepted;
- (3) an explicit implementation go.

There is no code, branch or worktree before then.

## 3. Verified baseline
- **Branch and HEAD:** `election-flow-updated`, HEAD `68428d655` (verified 2026-11-26).
- **Merged:** PL-13 P1 (`bef21b3a6`, D-394) and S-1 / G-1 (`8eb3aab7b`, D-395); both are ancestors of HEAD.
- **Worktrees:** main, `nrna1-s5-g1`, and two under `.claude/worktrees/` (none for S-2a).
- **Other sessions' uncommitted changes** (for example `tests/Architecture/MembershipDecisionCreationTest.php`) are present and out of scope.

## 4. Parent plan
`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (approved, D-393). Its S-2a row is:
- the G-4 part type;
- the AuthorityCheck act for attested recording;
- the D-391 citation check and notice.

**The published lookup was never in that row** (it comes from the technical contract's TC-9 #1). The proposed U-4 resolution re-slices this row (§21). **The parent plan itself is not edited.**

## 5. Canonical sources
- **Register** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`.
- **Technical contract** `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` rev 2: TC-1, TC-7 (the G-4 / G-5 table), TC-9.
- **Code (verified):**
  - `Application/Organisational/RecordResolution.php`, `RecordResolutionHandler.php`, `PartInput.php`;
  - `Domain/Organisational/Resolution.php` (D-361 check at `:65-69`), `EditorDesignation.php`, `PartType.php`, `Violation.php` (`EditorDesignationIncomplete`, `:46`);
  - `Infrastructure/Organisational/GovernanceRecordDecoder.php:193` (`PartType::from`);
  - migration `2026_11_19_400100_…` (`gov_resolutions.parts jsonb`, no part-type constraint).

## 6. Accepted decisions relied on
- **Recording and authority:** D-148 (recording from evidence; challengeable); D-167 (no default authority); D-355 (competence by part evaluation).
- **Queries:** D-357, D-366 (the query boundary, relevant to S-2a-2).
- **Pattern:** D-361 (defined part fields, checked at recording only).
- **First working journey:**
  - D-383 … D-386;
  - **D-387** (one exact package plus its snapshot; never more or different rows);
  - **D-388** (add-only; corrections come in new packages);
  - **D-389** (Organisation owns packages and snapshots);
  - **D-390** (G-5 is separate);
  - **D-392** (the member number is Organisation's; never in G-4);
  - D-393;
  - **D-395** (G-1, unbound).

**None is changed by this plan.**

## 7. Exact S-2a-1 scope
1. `PartType::AttestRegisterPackage = 'attest-register-package'`.
2. A domain value object **`RegisterAttestation`** (`final readonly`, the D-361 `EditorDesignation` pattern): `fromPart(Part): ?self` reads the six fields (§9). It returns null for another part type or any missing or malformed field.
3. **One recording-time check** in `Resolution::record`, next to D-361's: an attest part with `fromPart === null` → `GovernanceRuleViolation(Violation::RegisterAttestationIncomplete)`. **Reconstitution does not re-run it.**
4. `Violation::RegisterAttestationIncomplete`.
5. The `PartInput` docblock lists the new type.
6. Tests (§15), developer guide `developer_guide/governance/22_…`, evidence `docs/publicdigit/governance/evidence/<date>-fwj-s2a-1/`.

## 8. Exclusions
- **S-2a-2:** any read, lookup or published answer, and the attestation-based authority answer.
- **G-2:** the D-391 citation check and notice.
- **S-2b:** G-5.
- **S-4:** Membership consumption.
- **S-5:** execution and fingerprint verification.
- **No rule on multiplicity:** no uniqueness, supersession, conflict interpretation or withdrawal.
- **No wiring:** binding G-1 or `FiledDocuments`; production.
- **No change elsewhere:** Organisation, Identity, Platform, Membership, PL-13.

## 9. Domain model: the six fields (part content, strings)
| Field | Meaning | Rule |
|---|---|---|
| `package` | Organisation's id of the immutable register package | 1–128 characters, no whitespace |
| `packageFingerprint` | TD-1 fingerprint of the canonical package | `sha256:` + 64 lowercase hex |
| `referenceDate` | TD-2: the date as of which the Organisation declares the register true | ISO `YYYY-MM-DD`, a real calendar date |
| `snapshot` | Organisation's id of the validation snapshot | as `package` |
| `snapshotFingerprint` | TD-1 fingerprint of the canonical snapshot | as `packageFingerprint` |
| `validationVersion` | the validation rules version | non-empty, no whitespace |

- **Provenance:** the resolution itself (organ, sitting, recorder, recording authority) and the part's competence evaluation.
- **Immutable:** a recorded part is never changed.
- **Ids:** plain validated strings inside the value object. No new typed-id classes: the ids are Organisation's, and Governance only cites them.

## 10. Recording workflow
**Unchanged:** `RecordResolutionHandler` and `RecordingPipeline`:
1. the recording authority is asked (G-1 in tests, or the stub), and an Undetermined answer waits;
2. asserted competence needs filed rules (`DocumentNotFiled`);
3. `Resolution::record` applies the check;
4. one commit with the event.

**An incomplete attest part refuses the whole resolution.**

## 11. Persistence
**No migration and no decoder change.**
- Part content is stored in `gov_resolutions.parts jsonb`, with no constraint on part type.
- `GovernanceRecordDecoder` decodes any `PartType` value.

A PostgreSQL round-trip test proves this; it is not assumed.

## 12. Integrity contract
**TD-1, fingerprint format `sha256:<64 lowercase hex>` (approved: D-398):**

| | Package fingerprint | Snapshot fingerprint |
|---|---|---|
| Hashes | the package's **canonical serialisation** | the snapshot's canonical serialisation (validation version, each row id with its outcome) |
| Canonicalisation defined by | **Organisation, in S-5's contract** (required there, not invented here) | the same |
| Computed by | Organisation | Organisation |
| Checked by Governance at recording | **format only** | format only |
| Verified by | **S-5**: recomputes and refuses on mismatch | S-5 |

- Governance **never receives or retains package rows, personal data or member numbers**.
- A format check proves nothing about content, and that is deliberate.

**TD-2, reference date ISO `YYYY-MM-DD` (approved: D-398):**
- **Meaning:** the date as of which the Organisation declares the register true (D-387 register truth).
- **Validation:** format and a real calendar date; **no time zone, no PL-13 conversion**.
- **Not compared with the resolution's decision date in S-2a-1:** that `Day` value's origin (PQ-2) is approved but unrecorded, so a comparison would rest on an unrecorded rule. The comparison is a candidate for S-2a-2 or S-5 once PQ-2 is recorded.

## 13. Privacy and security
| Risk | S-2a-1 | Elsewhere |
|---|---|---|
| personal data in Governance | none by contract; the six-field guard (§16) | — |
| tampering after attestation | immutable part; fixed fingerprints | S-5 recomputation |
| row-set substitution | `snapshotFingerprint` | S-5 |
| replay or multiple attestations | recorded as facts, no rule (U-1) | consumers cite one part (§21) |
| cross-organisation access | resolutions are per organisation | S-2a-2 read-side isolation |
| unauthorised attestation | G-1 and competence evaluation | binding later |
| malformed content | the field check | — |
| concurrency | existing compare-and-set and DecisionLog lock | — |

## 14. Failure handling
| Case | Result |
|---|---|
| attest part incomplete or malformed | the whole resolution is refused (`RegisterAttestationIncomplete`); nothing is recorded |
| recording authority undetermined or refused | waits or refused (G-1) |
| asserted competence with unfiled rules | `DocumentNotFiled` |

**U-3 boundary (D-399; verbatim):** *"S-2a-1 records the attestation as an immutable resolution part. It does not implement withdrawal, supersession or challenge, and does not remove them: challenge stays available through the organisation's processes (D-148), and any platform mechanism for annulment or supersession is outside this slice."*

## 15. Test-first plan (RED, then GREEN; nothing is run in this planning task)
- **`RegisterAttestationTest`** (new):
  - complete fields → read back;
  - **each of the six fields missing** → null;
  - malformed values: uppercase hex, short hex, a non-`sha256` prefix, `2023-02-29`, `2024-13-01`, whitespace in an id, an id over 128 characters;
  - another part type → null.
- **`ResolutionTest`:**
  - recording refuses a resolution with an incomplete attest part;
  - a complete one is recorded;
  - **reconstitution of a stored incomplete attest part does not throw** (the D-361 rule).
- **`RecordResolutionTest`:**
  - an attest part is recorded through the handler;
  - **with G-1** (in-memory registrar and filed documents): authorised → recorded; refused → refused; waiting → waits;
  - **organisation isolation:** organisation B cannot read A's resolution.
- **`PostgresGovernanceStoreTest`** (isolated PostgreSQL harness): an attest part round-trips unchanged.
- **Guard:** reflection test that `RegisterAttestation` declares exactly the six fields.

## 16. Architecture guards
- **New:** the six-field reflection guard.
- **Reused:** `GovernanceOrganisationalPurityTest` (domain purity) and `ArchitectureRatchetTest` (A-1 … A-3).

## 17. File change map
- **New:**
  - `app/Contexts/Governance/Domain/Organisational/RegisterAttestation.php`;
  - `tests/Unit/Contexts/Governance/Domain/Organisational/RegisterAttestationTest.php`;
  - `developer_guide/governance/22_fwj_s2a_1_register_package_attestation.md`;
  - the evidence folder.
- **Modified:**
  - `Domain/Organisational/PartType.php`, `Violation.php`, `Resolution.php`;
  - `Application/Organisational/PartInput.php` (docblock);
  - `tests/…/ResolutionTest.php`, `RecordResolutionTest.php`, `tests/Feature/…/PostgresGovernanceStoreTest.php`;
  - `developer_guide/governance/00_index.md`.

## 18. Regression verification
- **Suites:**
  - Governance Organisational unit suite;
  - `RecordingPipelineTest`;
  - the G-1 tests;
  - the Governance PostgreSQL suite (isolated harness);
  - ratchet.
- **After the merge,** the full Architecture suite in the main tree: **only the 4 known failures (PBDIGIT-358)**.

## 19. Complexity and risk
- **Small:** one new class and four small edits; no migration or wiring.
- **Low risk to existing behaviour:** the check applies only to the new part type.
- **Business value** arrives with S-2a-2 and S-5.

## 20. Dependencies
**S-2a-1 needs only the merged baseline** (G-1 for the authority-path tests).

## 21. Follow-on slices (each needs its own plan and go; slicing D-396; consumption requirements D-397)
| Slice | Content | Consumption requirements carried from U-1 |
|---|---|---|
| **S-2a-2**, the G-4 read side | the published read contract to retrieve a recorded attestation, and **the attestation-based authority answer** (`record-attested-membership`). Governance owns both; the D-357 / D-366 query boundary; organisation isolation; own tests | answers cite **exactly one part** (resolution id + part id) |
| **G-2** | the D-391 citation check and notice (self-designation) | — |
| **S-2b** | G-5 standing determination, citing G-4 rows | — |
| **S-4** | Membership consumes Governance's authority answer; Governance stays the owner | — |
| **S-5** | execution | **cite exactly one attesting part**; **never silently choose** between attestations; **refuse** a package id whose fingerprints conflict; **no automatic supersession** by a later snapshot or reference date; **recompute and verify both fingerprints** under the canonicalisation S-5 defines |

**Dependencies:**
```
S-2a-1 → S-2a-2 → S-4
                → S-5
S-2a-1 → S-2b (cites G-4 rows)
G-2 is independent.
```

## 22. Authorisation gates
1. ~~**Record** U-1 … U-4 and the parent-plan slicing change as decisions.~~ **Done: D-396 … D-399; parent plan rev 3.**
2. **Accept** this plan.
3. **Go for S-2a-1:** one dedicated worktree and branch (one worktree at a time); D-380 gates A–F; one commit; independent review; Principal acceptance; then merge.
4. **Each follow-on slice** in §21 needs its own go.

**CANDIDATE — NOT AUTHORISED FOR IMPLEMENTATION.**
