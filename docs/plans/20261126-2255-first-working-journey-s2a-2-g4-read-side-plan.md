# First working journey S-2a-2: G-4 read side (lookup and `record-attested-membership` authority answer), implementation plan

## 1. Status
**COMPLETE: ACCEPTED for development and test, and MERGED (D-410, 2026-11-27).** Plan accepted and implementation go: D-409.
- **Implementation:** commit `7fb201ccb`, test-first, all 24 steps.
- **Independent implementation review:** `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-implementation-independent-review.md` (ACCEPTABLE WITH NON-BLOCKING FINDINGS); IR-1 … IR-6 remediated.
- **Merged** into `election-flow-updated` as `7d029ebaf` (`--no-ff`).
- **Post-merge, in the main tree:**
  - the Architecture suite: 403 tests, only the 4 known PBDIGIT-358 failures;
  - Governance Organisational unit: 398 OK;
  - Governance PostgreSQL: 77 OK.

  Evidence files 39–42.
- **Not done, each needs its own authorisation:** push; deployment; removing the worktree or branch. **This is not production readiness.**

*Status history (ES-004.3): before D-410 this section read "ACCEPTED (rev 6), and IMPLEMENTED for development and test (D-409) … Still to come: commit, merge …".*

*Status history, kept (ES-004.3): until 2026-11-27 this section read "CANDIDATE — DISCOVERY / DESIGN ONLY — NOT AUTHORISED FOR IMPLEMENTATION". The Principal's acceptance and GO were given in conversation on 2026-11-27 and recorded as D-409.*

**Revisions:**
- **Rev 6 (2026-11-27):** a documentation correction for the independent verification of rev 5 (`docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev5-independent-verification.md`, READY WITH NON-BLOCKING FINDINGS): V5-1 … V5-6 addressed (discovery §17). **No decision is changed.**
- **Rev 5 (2026-11-27, `89485d49a`):** the independent delta review `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev4-delta-review.md` (`fb3b83388`) is addressed, under the Principal's Rev 5 instruction:
  - R4-1 … R4-7 fixed; R4-8 … R4-11 documented (discovery §15);
  - **the Principal confirmed R4-2:** `basisKind` is non-null on every `Authorised` answer, and null on `Unknown` and `NotAuthorised`, with no inference and no default;
  - R4-3 safeguard: Approach A.
- **Rev 4 (2026-11-27):** the Principal's decisions on PD-1 … PD-6 are incorporated (PD-1 A′, PD-2 I-b, PD-3 A, PD-4 rules 1–9, PD-5 A, PD-6 B). They are **decided, and since recorded as D-403 … D-408**. PQ-2 is verified. The `basisKind` compatibility adjustment is specified.
- **Rev 3 (2026-11-27):** revised for the independent architecture challenge `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-rev2-principal-architecture-challenge.md` (`60d6981f8`, REVISE BEFORE PRINCIPAL DECISION ROUND; disposition: PLAN REQUIRES DOCUMENT REVISION). Every item is addressed; the discovery report §13 maps them.
- **Rev 2:** the first review (`f3489aff3`, F-1 … F-16).
- **Rev 1:** the initial candidate.

**Author:** Session A.

**Basis:** discovery report `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (**rev 6**), which holds the facts, the contract, the decided PD-1 … PD-6 (§9.1), the rev 5 self-challenge (**§16**) and the rev 6 finding map (**§17**). §14 is the historical rev 4 self-challenge.

**Needed before any GO:**
- plan acceptance;
- an explicit implementation go.

**Reviews already done:**
- the delta review of rev 4 (`fb3b83388`);
- the independent verification of rev 5 (READY WITH NON-BLOCKING FINDINGS; corrected in rev 6).

**Decided by the Principal (2026-11-27) and recorded as D-403 … D-408:** PD-1 **A′** (D-403), PD-2 **I-b** (D-404), PD-3 **A** (D-405), PD-4 **rules 1–9** (D-406), PD-5 **A** (D-407), PD-6 **B** (D-408). See discovery §9.1. **There are no open design decisions in this slice.**

## 2. Objective
Governance answers two published, read-only questions about a recorded register-package attestation, for its own organisation only, as known now:
1. **C-1, the lookup (descriptive, not authority):** what does attest part (r, p) attest?
2. **C-2, the authority answer:** does attest part (r, p) authorise recording attested memberships for exactly (P, fP, V, fV) on day d?

**The prerequisite this plan creates under PD-1 A′:** before S-5 can execute, a separate Governance slice must provide the by-package read that D-397's conflict refusal needs. This plan records that requirement; it does not build it.

## 3. Background
- **What exists:** S-2a-1 (D-400 … D-402) records the part.
- **The split:** D-396 assigns the read side to S-2a-2.
- **Patterns reused:**
  - the editor AuthorityCheck and the knowledge boundary (S3-1d-1, S3-1d-2);
  - D-355 and D-300 (authority from the part's own evaluation);
  - the pull adapter precedent `InterimRoleAuthority` (for S-4's later mapping).

## 4. Scope (when authorised)
| Layer | Item |
|---|---|
| **Domain** | `RegisterAttestation::attests(string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint): bool`: exact equality, pure |
| **Application (internal)** | one unpublished reading step (boundary → `findResolution` → part → `fromPart`) used by both classes, so "not found" cannot diverge |
| **Application** | `RegisterAttestationLookup::find(TenantId, string $resolutionRef, string $partRef): RegisterAttestationAnswer` |
| **Application** | `AttestedMembershipAuthorityCheck::check(TenantId, string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint, int $day): AuthorityAnswer` |
| **Application, published** | `PublishedLanguage\RegisterAttestationAnswer` (Found / NotFound / Unknown; the fields of discovery §5.2; a docblock stating "Found is not authority") |
| **Application, published** | **new enum `PublishedLanguage\AuthorityBasisKind`** (`tenure`, `registrar-record`, `organ-part`) |
| **Application, published** | `AuthorityAnswer`:<br>• **new `basisKind`, non-null on every `Authorised` answer, null on `Unknown` and `NotAuthorised`** (D-404 as confirmed, R4-2);<br>• new nullable `organRef`, `ruleRef`, `policyVersion`, `ruleDocumentFingerprint`, `sittingRef`, `day`, `decisionDay`, `effectiveDay`;<br>• the factory `authorisedByPart(...)`: **the only way to build an `organ-part` answer**; it sets the kind itself;<br>• **`authorised(...)` gains a required `AuthorityBasisKind` argument** (no default: PD-2 forbids inference), **and refuses `OrganPart` with `\InvalidArgumentException`** (R4-3, Approach A), so a tenure-shaped answer can never be labelled `organ-part`;<br>• the docblock says that `Authorised` is not a no-conflict statement (D-403).<br>**The ordinal fields are documented as "Governance `Day` ordinal (D-294); conversion only via PL-13 (D-356)"**, with **no origin stated** until PQ-2 is recorded (R4-9).<br>**`unknown()` and `notAuthorised()` take no basis kind** |
| **Application (compatibility adjustment, PD-2)** | `FunctionalOfficeAuthorityCheck.php:91` passes `AuthorityBasisKind::RegistrarRecord`, and `:124` passes `AuthorityBasisKind::Tenure`. **No other change to S3-1d-2. All existing assertions and values are unchanged; `basisKind` assertions are added (step 18)** |
| **Tests** | unit (Domain; Application with in-memory doubles and the existing test store); PostgreSQL in the isolated harness; existing guards |
| **Documentation** | guide `developer_guide/governance/23_fwj_s2a_2_g4_read_side.md`; index row; evidence folder. **Administrator instructions: none** (no runtime path) |

- **No migration, port, adapter, new binding, provider, route or baseline change.** Both classes resolve through the existing port bindings.
- **No other context is touched.**
- **One test helper is added:** `GovernancePostgresTestCase` gains a helper to seed an **asserted** part. The existing `seedResolution` seeds worked-out parts only.

## 5. Out of scope
- **Other slices:**
  - S-2b, S-3, S-5, G-2;
  - **S-4**, including the `MembershipAct` case, the `AuthorityRequest` extension, the adapter, and the upper bound on d;
  - **the by-package read** (under PD-1 A′, its own Governance slice before S-5).
- **Not built:** withdrawal or supersession; fingerprint canonicalisation or recomputation; an HTTP API.
- **Separate defect:** PBDIGIT-413.
- **Unrelated work:** newsletter, forum, Membership and Geography work.

## 6. Business invariants (each has named tests in §9)
| ID | Invariant | Source |
|---|---|---|
| **I-1** | One citation in, one part read. **Neither class can search:** both constructors depend only on `KnowledgeBoundaryQuery` and `ResolutionRepository` | D-397 (citation); PD-1 A′ |
| **I-2** | Only O's own records are read. Another organisation's (r, p) is indistinguishable from none. A non-routed organisation raises an exception | D-396; P-6 |
| **I-3** | Boundary not closed: only Unknown (never Found, Authorised or NotAuthorised) | D-357, D-366, D-216 (1) |
| **I-4** | Attestation content that does not read is never Authorised: Unknown `basis-not-established` | D-357 |
| **I-5** | Authorised only when P, fP, V and fV equal the part's exactly | D-397 |
| **I-6** | No fingerprint computation; no reference-date comparison | D-398 |
| **I-7** | Worked out or asserted gives Authorised; a gap gives Unknown `competence-undetermined`; a contradiction gives NotAuthorised | D-300, D-181, D-202 (2), **PD-3 A (decided)** |
| **I-8** | d ≥ `effectiveOn` **and** d ≥ the decision day; otherwise NotAuthorised (`part-not-yet-in-effect`, `before-decision`) | D-12, D-360 (3) by extension, **PD-4 rules 3 and 4 (decided)** |
| **I-9** | Neither answer contains: the recorder, the recording authority, procedure evidence, the sitting's date or minutes `evidenceRef`, or other parts | PD-5 (a) |
| **I-10** | A read records no Governance fact. The only write is the boundary close (the head row) | D-202 (6)/(7), D-216 (1) |
| **I-11** | An organ-part Authorised answer carries `basisKind` = `organ-part` and every §5.4 field, including **`day` = d** | D-202, D-355, D-357, PD-2, PD-4 (1) |
| **I-12** | A malformed request (an empty id or a negative day) throws `InvalidArgumentException` before any read; it is never answered "not found" | F-D |
| **I-13** | C-1 and C-2 classify the same citation identically (found, not found, malformed content) | PAF-7 |
| **I-14** | **An `organ-part` answer can only come from `authorisedByPart()`.** `authorised()` refuses `OrganPart`, so no tenure-shaped answer is ever labelled `organ-part` | D-404, R4-3 |
| **I-15** | **No Governance upper bound, and repeats allowed:** a far-future d still authorises when the part otherwise qualifies. **An identical repeated qualifying question answers `Authorised` again, with the same fields apart from `closedThrough`**, which may differ because the knowledge boundary is read afresh on each question | D-406 (5), (8) |

## 7. Contract
As in discovery §5.

**C-2's own closed reason set** (R4-10; documented in the `AttestedMembershipAuthorityCheck` docblock, **not** as a universal set on the shared `AuthorityAnswer`): `boundary-not-closed`, `basis-not-established`, `competence-undetermined`, `no-such-attestation`, `attestation-does-not-match`, `part-not-yet-in-effect`, `before-decision`, `competence-not-established`.
- **Transient and permanent are marked** as in the discovery §5.3 table.
- **The editor check's reasons are not changed.**

**Contract obligations stated in the docblocks:**
- both questions throw inside an open transaction;
- `Found` is not authority;
- **`Authorised` is not a no-conflict statement:** C-2 evaluates the cited part only (D-403);
- consumers pass recomputed fingerprints;
- **the consuming context must impose its own upper bound on d** (D-406 (6));
- **Governance does not enforce, and does not claim to enforce, any downstream temporal rule** (D-406 (9)).

## 8. TDD sequence (one behaviour at a time; RED shown and kept before each GREEN)
| # | Level | Given / When / Then (summary) | Invariant |
|---|---|---|---|
| 1 | Domain | *Given* an attestation. *When* `attests` is asked with equal values, then with each one of the four changed (and a case change). *Then* true only for exact equality | I-5 |
| 2 | Application | *When* either class is reflected. *Then* each constructor takes exactly `KnowledgeBoundaryQuery` and `ResolutionRepository` | I-1, I-10 |
| 3 | Application | *Given* an empty `resolutionRef`, an empty `partRef` or `day` = -1. *When* either question is asked. *Then* `InvalidArgumentException`, and no boundary is closed (spy) | I-12 |
| 4 | Lookup | *Given* the boundary is not closed. *Then* Unknown `boundary-not-closed`, and no resolution is read | I-3 |
| 5 | Lookup | *Given* r unknown, p not in r, or p another type. *Then* NotFound `no-such-attestation` | I-2 |
| 6 | Lookup | *Given* a complete asserted part, and separately a worked-out part. *Then* Found with the six fields, the organ, `sittingRef` = `SittingRef::ref`, the days, the kind and rule; `ruleDocumentFingerprint` = the citation's (asserted) or null (worked out) | I-9, I-11 (lookup) |
| 7 | Lookup | *Then* no property **value** equals the recorder, the recording authority, a procedure-evidence entry, the sitting's `evidenceRef` or its date; the property names are guarded by reflection | I-9 |
| 8 | Lookup | *Given* incomplete attestation content (built through `reconstitute`). *Then* Unknown `basis-not-established` | I-4 |
| 9 | Authority | *Given* the boundary is not closed. *Then* Unknown | I-3 |
| 10 | Authority | every not-found cause gives NotAuthorised `no-such-attestation` | I-1, I-2 |
| 11 | Authority | a mismatch in each of P, fP, V and fV gives NotAuthorised `attestation-does-not-match` | I-5 |
| 12 | Authority | *Given* decision day 40 and effective day 41. *Then* d = 40 gives `part-not-yet-in-effect`, d = 41 is Authorised. *Given* decision day 45 and a retroactive effective day 41. *Then* d = 43 gives `before-decision`, d = 45 is Authorised.<br>**Added in rev 5 (R4-4):**<br>• *Given* the same qualifying part, *When* asked for d = 1 000 000, *Then* Authorised (rule 5: no Governance upper bound);<br>• *When* the identical qualifying question is asked twice, *Then* both answers are Authorised with equal fields, apart from `closedThrough`, which is read afresh each time (rule 8: no lifecycle state) | I-8, I-15 |
| 13 | Authority | a reference date later than d, and one earlier, both stay Authorised; a well-formed fingerprint string that hashes nothing still matches when equal | I-6 |
| 14 | Authority | worked out gives Authorised (`ruleDocumentFingerprint` null); asserted gives Authorised (the fingerprint set); a gap gives Unknown `competence-undetermined`; a contradiction gives NotAuthorised `competence-not-established` | I-7 |
| 15 | Authority | Authorised carries `basisKind` `organ-part`, `organRef`, `ruleRef`, `policyVersion`, `sittingRef`, **`day` = d**, `decisionDay`, `effectiveDay`, r, p, `closedThrough`, and `citation` = `ruleRef (policyVersion)`; `tenureRef` and `positionRef` are null. **A value guard as in step 7** | I-11, I-9 |
| 16 | Authority | malformed stored content gives Unknown `basis-not-established` | I-4 |
| 17 | Application | the same set of citations through C-1 and C-2: Found ⇔ not `no-such-attestation`; malformed content ⇔ `basis-not-established` in both | I-13 |
| 18 | Regression | *Given* the existing editor-check scenarios. *When* they run after the two call sites pass their kind. *Then*:<br>• the resolution-part term gives `basisKind` `tenure`;<br>• the registrar-record term gives `registrar-record`;<br>• every existing asserted value is unchanged (`competenceKind`, `citation`, `resolutionRef`, …);<br>• the new nullable properties are null;<br>• `unknown()` and `notAuthorised()` answers have `basisKind` null.<br>**Added in rev 5 (R4-3):** *When* `AuthorityAnswer::authorised(…, AuthorityBasisKind::OrganPart)` is called, *Then* `\InvalidArgumentException`.<br>**The genuine RED of this step (V5-6)**, written before the `authorised()` change:<br>• the `basisKind` assertions on the **existing** editor answers (`tenure`, `registrar-record`);<br>• the **`OrganPart` refusal** test.<br>Both fail until `authorised()` takes and guards the kind.<br>**A re-check, not a RED:** "`authorisedByPart(...)` gives `basisKind` = `organ-part`" is already green from step 15. It is repeated here only to pin I-14 next to the refusal | PD-2 compatibility, I-14 |
| 19 | PostgreSQL | (a) a worked-out part Found and Authorised in A; (b) **an asserted part round trip** (new seed helper): `ruleDocumentFingerprint` survives jsonb | I-11 |
| 20 | PostgreSQL | (a) **routed to B** (`$this->contexts[self::B]`), asking with B's id for A's (r, p): `no-such-attestation`; (b) asking with O = B while A is routed: `NotTheRoutedOrganisation` (as `PostgresFunctionalOfficeAuthorityTest::test_another_organisation_is_refused`) | I-2 |
| 21 | PostgreSQL | a held head (the existing technique): Unknown | I-3 |
| 22 | PostgreSQL | **the whole `counts()` map is unchanged** around both questions; the `gov_decision_log_heads` row may be created or updated (documented) | I-10 |
| 23 | PostgreSQL | asked inside an open transaction: `LogicException` (the contract) | contract |
| 24 | Planted fault | disable the match; the I-5 tests fail; revert | I-5 |

## 9. Test matrix
| Invariant | Steps |
|---|---|
| I-1 | 2, 10 |
| I-2 | 5, 10, 20 |
| I-3 | 4, 9, 21 |
| I-4 | 8, 16 |
| I-5 | 1, 11, 24 |
| I-6 | 13 |
| I-7 | 14 |
| I-8 | 12 |
| I-9 | 6, 7, 15 |
| I-10 | 2, 22 |
| I-11 | 6, 15, 19 |
| I-12 | 3 |
| I-13 | 17 |
| I-14 | 18 |
| I-15 | 12 |
| Additive regression | 18; the Governance Organisational unit suites; `PostgresFunctionalOfficeAuthorityTest` |
| Architecture | `ArchitectureRatchetTest`, `GovernanceOrganisationalPurityTest`, `GovernanceReconstitutionGuardTest` (the new classes call `findResolution` only) |

**Published-language constraint:** no test changes the baseline (PD-6 (b)). The ratchet run shows no new A-3 row.

## 10. Integration approach
- **No new binding:** the classes resolve through the existing port bindings.
- **One branch and one worktree.**
- **Commits:** one implementation commit, plus evidence and the guide.
- **Then:** an independent implementation review; a merge only on the Principal's authorisation; the post-merge gate.

## 11. Downstream constraints recorded (not built)
- **S-4:**
  - extend `AuthorityRequest` for `record-attested-membership` with (r, p) and P, fP, V, fV, relaxing the pushed-only `partRef` invariant for this act;
  - pass **recomputed** fingerprints;
  - map `evaluatedFor` = `day`, `checkedAt` = the consumer's clock, evidence = [`sittingRef`, `ruleDocumentFingerprint` if present, `decisionDay`, `closedThrough`], the reason unchanged;
  - **bound d by the recording time (D-205 (1); D-406 (6))**;
  - ask outside a transaction;
  - mind the throughput (one boundary write per row);
  - **requires PL-13 P3 to be *delivered*** (the calendar-date → Governance `Day` conversion, D-356), not merely PQ-2 recorded (R4-8);
  - list the Governance published types it imports, **including `PublishedLanguage\AuthorityBasisKind`** (D-408).
- **S-5:**
  - recompute fingerprints;
  - **refuse across conflicting attestations, using the by-package Governance read that D-403 makes a prerequisite of S-5**. S-5 cannot be authorised for execution before it exists;
  - re-ask C-2 at execution (a race after the boundary closed);
  - decide who may run an import.
- **The by-package Governance slice (under PD-1 A′):** its own plan and go; whether C-2 also refuses on a conflict is decided there.

## 12. Architecture gates
- A-1 … A-3 with no new rows; purity; the reconstitution guard.
- **After the merge, the full Architecture suite in the main tree:** only the known PBDIGIT-358 failures.

## 13. Evidence
`docs/publicdigit/governance/evidence/<date>-fwj-s2a-2/`:
- RED and GREEN per step group; the planted fault;
- the PostgreSQL harness run (image digest, commit); the unit regression; the guards;
- the tested-diff hash;
- SHA256SUMS; personal paths redacted.

## 14. Acceptance criteria
- I-1 … I-15 are each shown by the named steps (§9). The C-2 docblock obligations of §7 are present.
- The existing tests are green; the additive regression passes (step 18).
- The diff touches only §4 files.
- The guide and evidence are complete.
- The independent implementation review is ACCEPTABLE.
- The post-merge Architecture suite equals the baseline.

## 15. STOP conditions
**Stop and report, without changing direction, if:**
- a new port, rule, migration or binding becomes necessary;
- the Principal's decisions (§1) cannot be implemented as stated;
- **PQ-2 is recorded other than as approved (option A of the PL-13 brief §5), in particular in a way that permits negative ordinals, or PL-13 is recorded with day semantics that differ from the ordinals used here.** S-2a-2 only compares and echoes ordinals and never converts (D-356);
- an existing published value or test would change, beyond `basisKind` and the two named call sites of `authorised()`;
- **`authorised()` has a caller other than `FunctionalOfficeAuthorityCheck.php:91` and `:124`;**
- any S-4, S-5 or by-package work is needed to make a test pass.

## 16. Risks
| Risk | Mitigation |
|---|---|
| PD-1 A′ leaves S-5 blocked until the by-package slice exists | a recorded prerequisite; it keeps D-397 intact; the plan states it |
| A required `basisKind` argument changes `authorised()`'s signature | **no consumer exists outside Governance** (discovery P-17a); two named call sites; step 18 proves the existing values unchanged; STOP if another caller appears |
| PD-3 A diverges from the editor check | an observation; S3-1d-2 unchanged except for the two call sites |
| A consumer misreads `Unknown` | the published reason set marks transient and permanent; the guide |
| Corrections are persisted later | a constraint in the guide (stored answers remain as historic evidence) |
| The ordinal origin is unrecorded (PQ-2) | **It does not affect S-2a-2** (comparison only); the STOP condition (§15).<br>**Recording PQ-2 is a prerequisite of P3. S-4 requires P3 to be *delivered*;** recording PQ-2 alone does not satisfy S-4's dependency |
| The S-5 prerequisite (D-403) is lost before S-5 is planned | **Done:** recorded in the register as D-403. This plan (§11, §17) and the discovery report (§6, §9.1) also state it |

## 17. Open decisions
**None in this slice** (PD-1 … PD-6 decided, discovery §9.1).

**Still pending, outside the slice:**
- recording PQ-2 (before P3);
- **delivering PL-13 P3 (before S-4;** R4-8);
- the by-package Governance slice, including whether C-2 should refuse on a conflict (before S-5; D-403).

## 18. Review gates and sequencing (no time estimates)
1. ~~The Principal's decisions PD-1 … PD-6~~ (done, 2026-11-27).
2. ~~Recording them in the register~~ (done: D-403 … D-408).
3. ~~A fresh delta review of rev 4~~ (done, `fb3b83388`) → rev 5.
4. ~~An independent verification of rev 5~~ (done; corrected in rev 6, `7413de5f7`).
5. ~~Plan acceptance; a separate, explicit implementation GO~~ (done: D-409).
6. ~~Steps 1–18 (unit)~~ (done).
7. ~~Steps 19–23 (PostgreSQL)~~ (done).
8. ~~Step 24 (planted fault)~~ (done).
9. ~~Guide and evidence~~ (done: guide 23; evidence `docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/`).
10. ~~Independent implementation review~~ (done: ACCEPTABLE WITH NON-BLOCKING FINDINGS) → remediation IR-1 … IR-6 (done).
11. ~~Commit, merge and the post-merge database-backed Architecture run~~ (done: `7fb201ccb`, `7d029ebaf`; accepted as D-410).
12. **Next (outside this plan):** a separate worktree-cleanup gate; then discovery of the next first-journey slice. The candidates are the by-package conflict-detection read (a prerequisite of S-5, D-403) and PQ-2 / PL-13 P3 (prerequisites of S-4). None is authorised.

## 19. Progress
- [x] Discovery (rev 1)
- [x] First independent review (`f3489aff3`) → rev 2
- [x] Architecture challenge (`60d6981f8`) → rev 3
- [x] PD-1 … PD-6 decided by the Principal (2026-11-27) → rev 4
- [x] PD-1 … PD-6 recorded in the register (D-403 … D-408)
- [x] Delta review of rev 4 (`fb3b83388`) → rev 5 (R4-1 … R4-11)
- [x] Independent verification of rev 5 → rev 6 (`7413de5f7`)
- [x] Plan accepted (D-409)
- [x] Implementation GO (D-409), S-2a-2 only
- [x] Implemented test-first, steps 1–24 (evidence `2026-11-27-fwj-s2a-2/`)
- [x] Independent implementation review → IR-1 … IR-6 remediated
- [x] Commit `7fb201ccb` (authorised)
- [x] Merge `7d029ebaf` and the post-merge Architecture run: only the 4 known failures (authorised)
- [x] Accepted for development and test (D-410)

**Traceability:** D-12, D-181, D-202, D-205, D-216, D-300, D-355, D-357, D-360, D-366, D-396 … D-402 · PQ-2 (approved, unrecorded) · D-403 … D-408 (PD-1 … PD-6, 2026-11-27) · **D-409 (plan accepted; implementation go)** · the implementation review `2026-11-27-fwj-s2a-2-implementation-independent-review.md` · U-1 brief · TC-9 · discovery report **rev 6** · reviews `f3489aff3`, `60d6981f8`, **`fb3b83388`** and the rev 5 verification (`2026-11-27-fwj-s2a-2-rev5-independent-verification.md`) · revisions `46d9b21cd` (rev 3 and rev 4; D-403 … D-408), **`89485d49a` (rev 5)** · parent plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`.
