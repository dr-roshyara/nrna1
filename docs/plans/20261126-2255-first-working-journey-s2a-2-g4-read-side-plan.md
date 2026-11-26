# First working journey S-2a-2: G-4 read side (lookup and `record-attested-membership` authority answer), implementation plan

## 1. Status
**CANDIDATE — DISCOVERY / DESIGN ONLY — NOT AUTHORISED FOR IMPLEMENTATION.**
- **Rev 2 (2026-11-26):** revised for the independent review `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-plan-independent-review.md` (`f3489aff3`, READY WITH NON-BLOCKING FINDINGS). F-1 … F-16 are addressed (the discovery report §12 maps each one).
- **Rev 1:** the initial candidate (superseded in place).
- **Basis:** the discovery report `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (rev 2), which carries the facts, the contract and PD-1 … PD-6.
- **Needed before any GO:** the Principal's answers to PD-1 … PD-6, plan acceptance, and an explicit implementation go.
- **This plan assumes the recommended options:** PD-1 A, PD-2 (i), PD-3 (a), PD-4 (1)–(5) confirmed, PD-5 (a), PD-6 (b). **Any other answer revises it.** Under PD-1 B, the plan gains a repository query, its tests, and possibly a migration.

## 2. Objective
Governance answers two published, read-only questions about a recorded register-package attestation, for its own organisation only, as known now:
1. **C-1, the lookup:** what does attest part (r, p) attest?
2. **C-2, the authority answer:** does attest part (r, p) authorise recording attested memberships for exactly (P, fP, V, fV) on recording day d?

## 3. Background
- **What exists:** S-2a-1 (D-400 … D-402) records the part.
- **The split:** D-396 assigns the read side to S-2a-2.
- **Consumers:** S-4 (Membership) and S-5 (Organisation) consume it later.
- **Patterns reused:**
  - `FunctionalOfficeAuthorityCheck` and the knowledge boundary (S3-1d-1, S3-1d-2);
  - D-355 and D-300: the authority comes from the part's own worked-out or asserted evaluation;
  - `PushedPartAuthority::evidenceOf`: the shape Membership needs.

## 4. Scope (when authorised)
| Layer | Item |
|---|---|
| **Domain** | `RegisterAttestation::attests(string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint): bool`: exact equality, pure |
| **Application** | `RegisterAttestationLookup::find(TenantId, string $resolutionRef, string $partRef): RegisterAttestationAnswer` (final readonly; ports `KnowledgeBoundaryQuery`, `ResolutionRepository`) |
| **Application** | `AttestedMembershipAuthorityCheck::check(TenantId, string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint, int $dayOrdinal): AuthorityAnswer` (the same ports) |
| **Application, published** | `PublishedLanguage\RegisterAttestationAnswer` (outcomes Found, NotFound, Unknown; the fields of discovery §5.2) |
| **Application, published** | `AuthorityAnswer`: **seven new nullable properties** (`organRef`, `ruleRef`, `policyVersion`, `ruleFingerprint`, `sittingRef`, `decisionDay`, `effectiveDay`) and the factory `authorisedByPart(...)`. **`authorised()`, `notAuthorised()`, `unknown()` and all existing values unchanged** |
| **Tests** | unit (Domain; Application with in-memory doubles); PostgreSQL in the isolated harness; existing guards |
| **Documentation** | guide `developer_guide/governance/23_fwj_s2a_2_g4_read_side.md`; index row; evidence folder. **Administrator instructions: none** (no runtime path) |

- **No migration, port, adapter, new binding, provider, route, or published-language baseline change** (PD-6 (b)).
- **Both classes resolve through the existing port bindings**, as `FunctionalOfficeAuthorityCheck` does.
- **No other context is touched.**

## 5. Out of scope
- **Other slices:** S-2b, S-3, S-5, G-2 (independent, D-396 / D-400 (1)).
- **S-4**, including the `MembershipAct` case and **the `AuthorityRequest` extension** (it currently refuses `partRef` for non-pushed acts; handed on, discovery §6).
- **Not built:** search by package (PD-1 B); withdrawal or supersession; fingerprint canonicalisation or recomputation; an HTTP API.
- **Separate defect:** PBDIGIT-413.
- **Unrelated work:** newsletter, forum, Membership and Geography work.

## 6. Business invariants (each has a named test in §8)
| ID | Invariant | Source |
|---|---|---|
| **I-1** | One citation in, one part read. No search, no selection | D-397 (as read under PD-1 A) |
| **I-2** | Only O's own records are read. Another organisation's resolution is indistinguishable from none | D-396; P-6 |
| **I-3** | Boundary not closed: never Found, never Authorised, never NotAuthorised, only Unknown | D-357, D-366, D-216 (1) |
| **I-4** | A part that cannot be read as an attestation is never Authorised | D-357 (fail-closed) |
| **I-5** | Authorised only when P, fP, V and fV equal the part's exactly | D-397 |
| **I-6** | Governance never computes a fingerprint and never compares the reference date with d | D-398 (TD-1, TD-2) |
| **I-7** | Authorised only for worked-out or asserted competence: a gap gives Unknown, a contradiction NotAuthorised | D-300, D-181, D-202 (2), PD-3 |
| **I-8** | d before `effectiveOn` gives NotAuthorised; d on or after it may authorise | PD-4 (2) |
| **I-9** | No personal data or document evidence: no recorder, recording authority, procedure evidence, sitting date or minutes `evidenceRef` | PD-5 (a) |
| **I-10** | A read records no Governance fact. The only write is the existing boundary close | D-202 (6)/(7), D-216 (1) |
| **I-11** | An `Authorised` answer carries the §5.4 fields, enough for S-4 to build Membership evidence without parsing strings | D-202, D-355, PD-2 |

## 7. Contract
As in discovery §5. **Reason vocabulary (fixed):**
- `no-such-attestation` (every not-found cause, in both answers);
- `basis-not-established`;
- `boundary-not-closed`;
- `attestation-does-not-match`;
- `part-not-yet-in-effect`;
- `competence-not-established` (contradiction);
- `competence-undetermined` (gap, PD-3 (a)).

`history-not-kept` cannot occur: no τ is taken.

## 8. TDD sequence (one behaviour at a time; RED is shown and kept as evidence before each GREEN)
1. **Domain** (I-5): `attests` is true for exact equality, and false when any single one of the four values differs. Four cases, plus case sensitivity.
2. **Lookup** (I-3): boundary not closed gives Unknown(`boundary-not-closed`), and no resolution is read (a spy port).
3. **Lookup** (I-2): r absent, p not in r, a malformed id, or another part type gives NotFound(`no-such-attestation`). **The same (r, p) recorded only in organisation A, asked by organisation B, also gives NotFound.**
4. **Lookup** (I-9, I-11): a complete part gives Found with the six fields, `organRef`, `sittingRef` = `SittingRef::ref`, the days, `competenceKind`, `ruleRef`, `policyVersion` and `ruleFingerprint`.
   - **Asserted:** the citation fingerprint. **Worked out:** null.
   - **The guard:** a reflection guard on the answer's property names, **plus value checks** that no property equals the recorder, the recording authority, a procedure-evidence entry, the sitting's `evidenceRef` or its date.
5. **Lookup** (I-4): an incomplete stored attest part (built through `Resolution::reconstitute`, which never re-checks, as `FunctionalOfficeAuthorityCheckTest` already does) gives Unknown(`basis-not-established`).
6. **Authority** (I-3): boundary not closed gives Unknown.
7. **Authority** (I-1, I-2): every not-found cause, including another organisation's (r, p), gives NotAuthorised(`no-such-attestation`).
8. **Authority** (I-5): a mismatch in each of P, fP, V and fV gives NotAuthorised(`attestation-does-not-match`).
9. **Authority** (I-8): d = `effectiveOn` − 1 gives NotAuthorised(`part-not-yet-in-effect`); d = `effectiveOn` is Authorised (inclusive).
10. **Authority** (I-6):
    - a reference date **later** than d, and one **earlier** than d, both stay Authorised: no comparison;
    - a supplied fingerprint that is well formed but not the "sha256" of anything still matches if it equals the stored string: no computation.
11. **Authority** (I-7):
    - worked out gives Authorised, `ruleFingerprint` null;
    - asserted gives Authorised, `ruleFingerprint` = the citation's;
    - gap gives Unknown(`competence-undetermined`);
    - contradiction gives NotAuthorised(`competence-not-established`).
12. **Authority** (I-11): Authorised carries every field of discovery §5.4. `tenureRef` and `positionRef` are null; `resolutionRef` and `partRef` are set; `citation` equals `ruleRef (policyVersion)`.
13. **Authority** (I-4): a malformed stored part gives Unknown(`basis-not-established`).
14. **Additive check:** `AuthorityAnswer::authorised()` and the existing S3-1d-2 tests are unchanged and green, and the new properties are null on every existing path.
15. **No fact recorded** (I-10): around each question, a counting double of the store records no write call other than the knowledge close. In PostgreSQL (step 16), the `gov_resolutions` and outbox row counts are unchanged.
16. **PostgreSQL**, in the isolated harness (`GovernancePostgresTestCase`):
    - **(a)** Found and Authorised round-trip in A;
    - **(b)** routed to B (`$this->contexts[self::B]`), asking with B's own id for A's (r, p) gives NotFound or `no-such-attestation` (row 6);
    - **(c)** asking with O = B while A is routed raises `NotTheRoutedOrganisation` (row 7, as in `PostgresFunctionalOfficeAuthorityTest::test_another_organisation_is_refused`);
    - **(d)** a held head gives Unknown (the existing technique);
    - **(e)** row counts unchanged (I-10).
17. **Planted fault:** disable the match check; the I-5 tests must fail. Revert.

## 9. Test matrix
| Invariant | Steps |
|---|---|
| I-1 | 3, 7 |
| I-2 | 3, 7, 16b, 16c |
| I-3 | 2, 6, 16d |
| I-4 | 5, 13 |
| I-5 | 1, 8, 17 |
| I-6 | 10 |
| I-7 | 11 |
| I-8 | 9 |
| I-9 | 4 |
| I-10 | 15, 16e |
| I-11 | 4, 12 |
| Regression | 14; the Governance Organisational unit suites; `PostgresFunctionalOfficeAuthorityTest` |
| Architecture | `ArchitectureRatchetTest`, `GovernanceOrganisationalPurityTest`, `GovernanceReconstitutionGuardTest` (the new classes call `findResolution` only) |

**Given/When/Then (representative):**
- **Authorised.** *Given* organisation A recorded resolution r by organ "board" at sitting "s-7", with attest part p for (pkg-001, fP, snap-001, fV), asserted competence citing provision "art. 9" version "v3" with fingerprint fR, effective from day 41, and the boundary is closed. *When* C-2 is asked (A, r, p, pkg-001, fP, snap-001, fV, 41). *Then*:
  - the answer is Authorised, with `organRef` "board", `sittingRef` "s-7", `ruleRef` "art. 9", `policyVersion` "v3", `ruleFingerprint` fR;
  - the decision and effective days are set, as are r, p and `closedThrough`;
  - `tenureRef` and `positionRef` are null, and no person's identity is returned.
- **Mismatch.** *When* asked with fP′ ≠ fP. *Then* NotAuthorised `attestation-does-not-match`.
- **Another organisation.** *Given* the part exists only in A. *When* B, routed to its own database, asks for (r, p). *Then* `no-such-attestation`, exactly as for a missing part.
- **Boundary not closed.** *Given* the head is held. *When* either question is asked. *Then* Unknown `boundary-not-closed`.
- **Not yet in effect.** *When* asked for day 40. *Then* NotAuthorised `part-not-yet-in-effect`.
- **No date comparison.** *Given* reference date 2027-01-01. *When* asked for day 41. *Then* Authorised.
- **Declared gap.** *Given* the part's competence is a declared gap. *When* C-2 is asked. *Then* Unknown `competence-undetermined`; never Authorised.

## 10. Integration approach
- **No new binding.** Both classes resolve through the existing port bindings. The consumers (S-4 adapter, S-5 coordinator) use them later.
- **One branch and one worktree**, for example `governance/fwj-s2a-2-g4-read-side`.
- **Commits:** one implementation commit, plus evidence and the guide.
- **Then:** an independent review; a merge only on the Principal's authorisation; the post-merge gate.

## 11. Architecture gates
- A-1 … A-3 with no new rows; Governance Organisational purity; the reconstitution guard.
- **After the merge, the full Architecture suite in the main tree:** only the known PBDIGIT-358 failures.

## 12. Evidence
`docs/publicdigit/governance/evidence/<date>-fwj-s2a-2/`:
- RED and GREEN per step group; the planted fault;
- the PostgreSQL harness run (image digest, commit); the unit regression; the guards;
- the tested-diff hash (F-7 practice from S-2a-1);
- SHA256SUMS; personal paths redacted.

## 13. Acceptance criteria
- I-1 … I-11 are each shown by the named steps in §9.
- The existing tests are unchanged and green.
- No out-of-scope file is touched (the diff is checked).
- The guide and evidence are complete.
- The independent implementation review is ACCEPTABLE.
- The post-merge Architecture suite matches the baseline.

## 14. Risks
| Risk | Mitigation |
|---|---|
| PD-1 A narrows D-397 (cross-attestation conflicts undetectable) | an explicit Principal confirmation (PD-1); S-5 recomputes against its own immutable package; B remains available |
| PD-2 (i) grows the published `AuthorityAnswer` shape | nullable additions only; existing factories and values unchanged (step 14); docblock states the two shapes |
| PD-3 (a) diverges from the editor check | recorded as an observation; S3-1d-2 is not changed here |
| A consumer misreads `Unknown` as a refusal | published docblock and guide: proceed no further, record no refusal (D-181) |
| Corrections are persisted later (P-9) | a constraint stated in the guide |
| Scope creep (search, S-4) | §5; stop and ask if a new port, rule or migration becomes necessary |

## 15. Unresolved Principal decisions
PD-1 … PD-6 (discovery report §9). *(Rev 1's PD-7 is withdrawn: decided by D-396 and D-400 (1).)*

## 16. Sequencing (no time estimates)
1. Principal decisions PD-1 … PD-6.
2. Plan revision if needed, then acceptance and GO.
3. Steps 1–15 (unit).
4. Step 16 (PostgreSQL).
5. Step 17 (planted fault).
6. Guide and evidence.
7. Independent implementation review.
8. Acceptance, merge, post-merge gate.

## 17. Progress
- [x] Discovery and design (rev 1)
- [x] Independent plan review (`f3489aff3`: READY WITH NON-BLOCKING FINDINGS)
- [x] Rev 2 addressing F-1 … F-16
- [ ] PD-1 … PD-6 decided
- [ ] Plan accepted; GO

## 18. Next actions
The Principal answers PD-1 … PD-6. **No implementation until a GO.**

**Traceability:** D-181, D-202, D-216, D-300, D-355, D-357, D-366, D-396 … D-402 · discovery report rev 2 · independent review `f3489aff3` · parent plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` · S-2a-1 plan §21.
