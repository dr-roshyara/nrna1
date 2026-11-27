# 23. First working journey S-2a-2: the G-4 read side (attestation lookup and `record-attested-membership` authority)

> **Status:** accepted for development and test, and merged (D-410).
> - **Merge:** `7d029ebaf` into `election-flow-updated`; implementation commit `7fb201ccb`.
> - **Post-merge:** the Architecture suite shows only the 4 known PBDIGIT-358 failures; Governance Organisational unit 398 OK; PostgreSQL 77 OK (evidence files 39–42).
> - **Not production readiness.**

## 1. Purpose
An organisation joining PublicDigit brings its existing member register. Its competent organ attests one exact package (G-4; recorded by S-2a-1, guide 22).

**S-2a-2 lets other code ask Governance two read-only questions** about one cited attestation, in one organisation, as known now:
- **C-1, the lookup:** *what does the attest part (r, p) attest?* This is descriptive only.
- **C-2, the authority answer:** *does that part authorise recording attested memberships for exactly (P, fP, V, fV) on day d?*

The authority is the organ's part itself (D-355). It does not come from a person or an office, and **the importer gains none** (D-387).

## 2. What it does and does not do
**Delivered:**
- C-1 and C-2;
- the published answer types;
- the `AuthorityAnswer` basis kind;
- the temporal contract;
- organisation isolation;
- read-only behaviour.

**Not delivered, and must not be assumed:**
- **conflict detection across attestations of a package** (D-403; a separate Governance slice, a prerequisite of S-5);
- **calendar-date → `Day` conversion** (PL-13 P3);
- **Membership consumption** (S-4) and **import execution** (S-5);
- withdrawal or supersession (D-399);
- any binding, route, migration or published-language baseline change (D-408).

## 3. Files
| Status | Path |
|---|---|
| new | `app/Contexts/Governance/Application/Organisational/RegisterAttestationLookup.php` (C-1) |
| new | `app/Contexts/Governance/Application/Organisational/AttestedMembershipAuthorityCheck.php` (C-2) |
| new (internal, not published) | `AttestationCitationReader.php`, `AttestationCitationReading.php` (the one shared reading step, PAF-7) |
| new (published) | `PublishedLanguage/RegisterAttestationAnswer.php`, `PublishedLanguage/RegisterAttestationOutcome.php`, `PublishedLanguage/AuthorityBasisKind.php` |
| modified (published) | `PublishedLanguage/AuthorityAnswer.php`:<br>• `basisKind` and the organ-part fields;<br>• `authorisedByPart()`;<br>• `authorised()` takes a required `AuthorityBasisKind` and refuses `OrganPart` |
| modified (compatibility, D-404) | `FunctionalOfficeAuthorityCheck.php`: its two calls to `authorised()` pass `RegistrarRecord` and `Tenure`. **Nothing else changed** |
| modified (domain) | `Domain/Organisational/RegisterAttestation.php`: `attests(...)` (pure, exact equality) |
| tests | `tests/Unit/Contexts/Governance/Application/Organisational/{AttestationReadSideTestCase,AttestationReadSideTest,RegisterAttestationLookupTest,AttestedMembershipAuthorityCheckTest,AuthorityAnswerBasisKindTest}.php`<br>`FunctionalOfficeAuthorityCheckTest.php`: `basisKind` assertions added<br>`tests/Unit/Contexts/Governance/Domain/Organisational/RegisterAttestationTest.php`: `attests` cases added<br>`tests/Feature/Contexts/Governance/Organisational/PostgresRegisterAttestationReadSideTest.php`<br>`GovernancePostgresTestCase.php`: the `seedAttestation()` helper, which can seed an asserted part |

## 4. Domain model and invariants
- **`RegisterAttestation::attests(P, fP, V, fV)`:**
  - exact string equality of the four values;
  - **nothing is computed or normalised** (D-398 TD-1);
  - **the reference date is not compared** (TD-2).
- **Domain purity:** the domain stays free of any framework (guarded by `GovernanceOrganisationalPurityTest`).
- **Invariants I-1 … I-15:** see the plan §6. In short:
  - one citation in, one part read (no search);
  - organisation isolation;
  - an unclosed boundary always gives Unknown;
  - unreadable content is never Authorised;
  - exact match only;
  - d ≥ the effective day and d ≥ the decision day;
  - nothing withheld is exposed;
  - a read records no fact;
  - an organ-part answer comes only from `authorisedByPart()`;
  - no Governance upper bound, and repeated questions are allowed.

## 5. Application services and ports
- **Ports used:** both classes take exactly `KnowledgeBoundaryQuery` and `ResolutionRepository` (the existing read ports; I-1, I-10).
- **Shared reading:** both use `AttestationCitationReader`:
  1. close, then read the boundary (D-357, D-366);
  2. only when it is closed, read the ONE cited resolution of THIS organisation and its ONE cited part;
  3. classify it as unknown, not found (including another part type), unreadable, or found.
- **Malformed requests:** an empty or blank id, or a negative day, throws `\InvalidArgumentException` **before any read** (I-12).

**C-2 reasons** (its own closed set; a reason means something only within its question):

| Reason | Verdict | Transient? |
|---|---|---|
| `boundary-not-closed` | Unknown | yes |
| `basis-not-established` | Unknown | no |
| `competence-undetermined` (a declared gap, D-405) | Unknown | no |
| `no-such-attestation` | NotAuthorised | no |
| `attestation-does-not-match` | NotAuthorised | no |
| `part-not-yet-in-effect` | NotAuthorised | no for this d |
| `before-decision` | NotAuthorised | no for this d |
| `competence-not-established` (contradiction) | NotAuthorised | no |

## 6. Dependency wiring
- **No new binding.** The existing `GovernanceOrganisationalServiceProvider` binds `ResolutionRepository` to the scoped `RoutedGovernanceStore` and `GovernanceKnowledge` to `RoutedGovernanceKnowledge`.
- So the container builds both classes directly:
  ```php
  $answer = app(AttestedMembershipAuthorityCheck::class)
      ->check($organisation, 'res-att', 'p-att', $package, $recomputedPackageFp, $snapshot, $recomputedSnapshotFp, $day);
  ```
- **No other context imports them yet.** The first importer (S-4 or S-5) lists, in its own slice (D-408):
  - `RegisterAttestationLookup`, `AttestedMembershipAuthorityCheck`;
  - `PublishedLanguage\{RegisterAttestationAnswer, RegisterAttestationOutcome, AuthorityAnswer, AuthorityVerdict, AuthorityBasisKind}`.

  The A-3 ratchet enforces it.

## 7. Infrastructure reused
`RoutedGovernanceStore` (`findResolution`: the organisation's own database, plus an `organisation_id` filter) and `RoutedGovernanceKnowledge` (`closeThenRead`). **Nothing new.**

## 8. Organisation isolation
- **Another organisation's database never answers for this citation:** routed to its own database, organisation B asking for A's citation gets `no-such-attestation`, which is indistinguishable from "missing".
- **A non-routed organisation is an error, not an answer:** naming one raises `NotTheRoutedOrganisation`.
- **Proof:** both cases are proved on PostgreSQL (step 20).

## 9. Temporal contract (D-406)
- **The day d** is the evaluation day (Membership's `evaluatedFor`) and is **echoed** as `day`.
- **Lower bounds:**
  - d < the part's effective day → `part-not-yet-in-effect`;
  - d < the organ's decision day → `before-decision`, so a retroactive part cannot authorise before the decision.
- **No Governance upper bound:** the consumer must bound d (for Membership, D-205 (1)). **Governance does not claim to enforce any downstream temporal rule.**
- **Repeats:** a repeated qualifying question is Authorised again; only `closedThrough` may differ.
- **Day origin:** `day`, `decisionDay` and `effectiveDay` are Governance `Day` ordinals (D-294). **Their origin is not stated; PQ-2 is approved but unrecorded.** Conversion happens only via PL-13 (D-356).

## 10. Published-language types
- **`RegisterAttestationAnswer`:**
  - outcome: Found / NotFound / Unknown;
  - the six fields, `organRef`, `sittingRef` (the reference only), `decisionDay`, `effectiveDay`, `competenceKind`, `ruleRef`, `policyVersion`, `ruleDocumentFingerprint` (asserted only);
  - **never** the recorder, the recording authority, procedure evidence, the sitting's date or the minutes (D-407);
  - **Found is not authority.**
- **`AuthorityAnswer` `basisKind`:**
  - non-null on every Authorised answer; null otherwise; never inferred; no default (D-404 as confirmed);
  - **`tenure`:** a term whose basis is a resolution part;
  - **`registrar-record`:** a term recorded from evidence (D-148); it also carries a `tenureRef`;
  - **`organ-part`:** no term, only from `authorisedByPart()`;
  - `authorised(…, OrganPart)` throws.
- **Authorised is never a statement that no conflicting attestation exists** (D-403).

## 11. Unit tests
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Domain/Organisational/RegisterAttestationTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/AttestationReadSideTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/RegisterAttestationLookupTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/AttestedMembershipAuthorityCheckTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/AuthorityAnswerBasisKindTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php
# regression
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Application/Organisational tests/Unit/Contexts/Governance/Domain/Organisational tests/Unit/Contexts/Governance/Infrastructure/Organisational
```

## 12. Isolated PostgreSQL tests (Docker or Podman; never a development database)
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational
```

## 13. Architecture tests
```bash
php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php \
  tests/Architecture/GovernanceOrganisationalPurityTest.php tests/Architecture/GovernanceReconstitutionGuardTest.php \
  tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture   # main tree, after an authorised merge
```

## 14. Reproducing the planted fault safely
1. In a scratch worktree, never on a shared branch, prefix the condition `!$reading->attestation->attests(...)` in `AttestedMembershipAuthorityCheck::check` with `false &&`.
2. Run `AttestedMembershipAuthorityCheckTest`. **Expect 4 failures:** the I-5 mismatch cases.
3. Remove the prefix by hand. Confirm the file hash equals the hash taken before, and that the test is green.

## 14a. After the independent review: the remediation (IR-1 … IR-6)
- **The sitting date is never exposed (IR-2).** The fixture can make a sitting's date differ from the decision day:
  ```php
  $this->record(decisionDay: 40, effectiveOn: 41, sittingDay: 38);   // AttestationReadSideTestCase
  ```
  - **The tests:** `RegisterAttestationLookupTest::test_s2a2_the_lookup_reports_the_decision_day_never_the_sitting_date` and `AttestedMembershipAuthorityCheckTest::test_s2a2_the_authority_answer_reports_the_decision_day_never_the_sitting_date`.
  - **Pitfall:** never build `decisionDay` from `$resolution->sitting()->date`. These two tests fail if you do; the older tests did not.
- **Editor-check reasons (IR-1):** they are documented on `AuthorityAnswer`, labelled as the editor check's. C-2's reasons are on `AttestedMembershipAuthorityCheck`. A reason string means something only within its own question.
- **Reproducing a tested-code hash (IR-4):** run `bash docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/tested-diff-hash.sh en_US.UTF-8` from the worktree root, while the slice is uncommitted.
- **The acceptance and GO (IR-3):** recorded as **D-409**.

## 15. Test results (evidence `docs/publicdigit/governance/evidence/2026-11-27-fwj-s2a-2/`)
**After the remediation:**
- Governance Organisational unit tests: **398 OK**.
- The slice and editor tests: 122 OK.
- Guards: 35 OK.
- **The IR-2 planted regression is caught by the 2 new tests.**

**First pass:**
- Governance Organisational unit tests: 396 OK.
- PostgreSQL harness: 77 OK.
- Guards: 35 OK.
- Full Architecture suite in the worktree: 0 assertion failures, 72 database-connection errors (environmental).
- Planted fault: caught by 4 tests.

## 16. Known limitations
- **No runtime caller:** nothing calls these classes yet (S-4, S-5).
- **No conversion:** callers pass Governance day ordinals, and there is no conversion until PL-13 P3.
- **A race:** a conflicting attestation recorded after the boundary closed is not seen. That is a race regardless of conflict detection, so S-5 must re-ask at execution.
- **Corrections:** once corrections are persisted, both questions must read the corrected citation.
- **An observation, not a defect:** the editor check's `competenceKind` still carries `recorded-from-evidence` on the registrar path.

## 17. Excluded future work (each needs its own plan and go)
The by-package conflict-detection slice (before S-5); PL-13 P3 (before S-4); S-2b; S-3; S-4; S-5; G-2; PBDIGIT-413.

## 18. Obligations of the future consumers
- **S-4 (Membership):**
  - extend `AuthorityRequest` for `record-attested-membership`, with (r, p) and P, fP, V, fV, relaxing the "only pushed acts name a part" invariant for this act;
  - pass **recomputed** fingerprints;
  - map `evaluatedFor` = `day` and `checkedAt` = the consumer's clock;
  - record as evidence `sittingRef`, `ruleDocumentFingerprint` (if present), `decisionDay` and `closedThrough`;
  - carry the reason unchanged;
  - bound d by the recording time (D-205 (1));
  - ask outside a transaction;
  - **requires PL-13 P3 to be delivered.**
- **S-5 (Organisation):**
  - recompute both fingerprints;
  - **refuse across conflicting attestations, using the by-package read (D-403)**;
  - re-ask at execution;
  - decide who may run an import.

**Administrator instructions:** none. There is no new runtime requirement, configuration, route, job or migration.

**Traceability:** D-148, D-181, D-202, D-205, D-216, D-294, D-300, D-355, D-356, D-357, D-366, D-396 … D-409 · implementation review `2026-11-27-fwj-s2a-2-implementation-independent-review.md` · plan rev 6 · discovery report rev 6 · reviews `f3489aff3`, `60d6981f8`, `fb3b83388`, and the rev 5 verification.
