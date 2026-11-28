# Plan: GB-4 — Governance's by-package read of register attestations (tactical design)

**ACCEPTED; IMPLEMENTATION AUTHORISED (D-443, 2026-11-28).** *(Originally: CANDIDATE — not authorised for implementation; D-442 Q-N4 authorised the design only.)*
**Rev 2 (2026-11-28):** the Principal approved the **design direction Q-G1 … Q-G6 = (a)** (the Principal DDD Architect's review, adopted by the Principal; recorded here and in PBDIGIT-425 only — no decision number, as directed) and required one clarification before implementation: **knowledge-boundary coherence** between C-2's citation read and the package read. That clarification is §8a below, **resolved from existing decisions** (D-357, D-366, D-399). **Implementation stays unauthorised** until the Principal reviews this revision and authorises it separately (Q-G7).
**Progress (2026-11-28):** implemented test-first (`c90651dfe`); independent review ACCEPT WITH CHANGES; findings GB4-1 … GB4-11 followed up test-first (`7dfaf29f1`, tested-code hash `aecd7db1…`); awaiting the Principal's acceptance. **Recorded deviation (GB4-11):** §6's port `findAttestationsOfPackage(): list<…>` is implemented as `findResolutionsAttestingPackage(): list<Resolution>` (the reader extracts the parts) — naming only, no contract change. Domain string-only content → PBDIGIT-426 (outside this boundary).
**Story:** PBDIGIT-425 · **Gate:** `docs/plans/20261128-0818-next-minimum-path-step-gate-plan.md` (D-442) · **Master plan:** rev 4 GB-4 (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md:70, :81`)

Engineering briefing: 7b0bfc6f5f844620a41ab87df553fa6b (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Governance/Application/Organisational/RegisterAttestationsByPackage.php --task "GB-4")

**How the briefing shapes this plan.** No knowledge package covers Governance, so the briefing was refused. Per the briefing rule, **no architectural answer is invented**: every rule below cites a numbered decision or an S-2a contract document; everything the sources leave open is a numbered question (§15).

## 1. Executive summary
GB-4 adds **one published Governance read**: for one organisation and one package id, *every* recorded attestation of that package, read after closing the organisation's knowledge boundary, with a verdict on the **one conflict the records decide** — the same package id with different package fingerprints (D-397). It needs **no new aggregate, no migration and no write**. It reuses the S-2a-2 reading pattern. The open choice D-403 left — whether C-2 itself refuses on a conflict — is analysed in §8; **I recommend Option A (C-2 refuses too)** because it closes the bypass for every consumer.

## 2. Problem and objective
- **Problem.** C-1 (`RegisterAttestationLookup`) and C-2 (`AttestedMembershipAuthorityCheck`) read exactly the cited part (D-403): "a citation-specific answer cannot establish that no competing attestation of the same package exists; 'Authorised' never means 'no conflict exists'". D-397 obliges every consumer to "refuse conflicting package fingerprints for the same package id" and "never silently choose between attestations". Without a by-package read, no consumer can meet that obligation.
- **Objective.** Give Governance a read that makes D-397's consumer obligation enforceable, so that S-5 may later be authorised (D-403), and decide where the refusal lives (C-2 or the caller).

## 3. Source decisions and evidence (verified at source, 2026-11-28)
| Source | What it fixes for GB-4 |
|---|---|
| **D-397** (register :2458) | attestations are immutable facts; no uniqueness, supersession, selection or conflict interpretation in S-2a-1; a consumer cites exactly one part, **refuses conflicting package fingerprints for the same package id**, never chooses silently; "the meaning of multiple snapshots, differing reference dates and contradictory later attestations" is **downstream, not decided** |
| U-1 brief (`docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-g4-scope-and-contract-decision-brief.md:43-50`) | the basis of D-397: same id + same fingerprint + same snapshot in two resolutions is acceptable "as facts"; different fingerprint = "package identity is broken … a consumer must refuse"; different snapshot / reference date = business questions |
| **D-403** (:2490) | C-1/C-2 are citation-specific; the by-package read is a separate prerequisite of S-5; "whether C-2 itself must also refuse on a conflict is decided when that slice is planned" |
| **D-396, D-357, D-366** | Governance owns the reads; every Governance query uses the one per-organisation `governanceClosedThrough`, **close then read**; a negative answer from an unclosed boundary is forbidden (`KnowledgeBoundary.php:61-62`) |
| **D-398** | fingerprints `sha256:` + 64 lowercase hex; Governance checks format only, never computes |
| **D-399** | no withdrawal, supersession or annulment: every recorded attestation stays live |
| **D-401** | `package` and `snapshot` are 1–128 printable ASCII: exact byte match suffices |
| **D-405** | each answer has its own closed reason set; consumers carry reasons unchanged |
| **D-407** | the lookup exposes only the six attestation fields, organ, decision/effective days, competence kind, rule ref/version/fingerprint, `SittingRef::ref`; never the recorder, recording authority, sitting date, minutes, evidence, other parts, personal data |
| **D-408** | the first consuming context lists the Governance types it imports in `published-language.json` |
| S-2a-2 discovery (`…-fwj-s2a-2-g4-read-side-discovery-and-contract.md` §4.2 :78-86, §5.5 :258-263, §7 rows 12-13, P-5 :49, Option B :355) | conflict detection needs "visibility of every attestation of P in O"; Option B sketched "a new `ResolutionRepository` method over `parts` jsonb; no migration; an index optional" + "a published list answer"; isolation guards; the re-ask race (a conflict recorded after the boundary closed → S-5 re-asks at execution) |
| S-2a-2 plan (`docs/plans/20261126-2255-…-read-side-plan.md:50, :190, :193, :240, :104`) | the by-package slice gets its own plan and go; `closedThrough` may differ between repeat answers |
| Technical contract TC-9 #1 (`…-first-working-journey-technical-contract.md:186-188`, a candidate) | "Organisation → Governance: read the attesting part (P, V) … refuse the run" |

## 4. Current architecture findings
- **Storage:** attestations are parts of type `attest-register-package` inside `gov_resolutions.parts` (jsonb array) of the organisation's own database; rows are immutable (trigger); primary key `(organisation_id, id)`; **no index on `parts`** (no `CREATE INDEX` in Governance organisation migrations).
- **Reads today:** `ResolutionRepository::findResolution(TenantId, ResolutionId)` only; **no query by package or content** exists. C-1 and C-2 share the internal `AttestationCitationReader` (close the boundary → read one resolution → one part; missing/other type → not found; unreadable content → `basis-not-established`).
- **Domain:** `RegisterAttestation::fromPart` reads the six content keys; `attests()` compares package, package fingerprint, snapshot, snapshot fingerprint (not reference date or version). `Resolution::record` refuses duplicate part ids within one resolution; **no rule across resolutions** (D-397: none intended).
- **Encoding:** each part is `{id, type, content, effectiveOn, evaluation{…recorder, recordingAuthority…}}` — the evaluation carries recorder data that D-407 forbids exposing.
- **Guards:** `GovernanceOrganisationalPurityTest`, `GovernanceDomainPurityTest`, `ArchitectureRatchetTest` + `published-language.json` (lists `AttestedMembershipAuthorityCheck`, `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceDays`; not `RegisterAttestationLookup`). No guard specific to the published reads.

## 5. Domain ownership and responsibility
- **Governance owns** the attestations and the by-package read (D-396). It **reports facts**: which attestations of a package exist, and whether their package fingerprints differ. It **does not** interpret snapshots, reference dates or versions (D-397 "downstream"), does not select an authoritative attestation, does not mutate anything.
- **The caller (S-5, Organisation) owns** the decision to run an import, and the D-397 obligations (cite one part; refuse; never choose silently) — unless Q-G1 moves the refusal into C-2 as well.
- **Membership** is unaffected unless Q-G1 = A, in which case S-4's adapter receives one more C-2 refusal reason and carries it unchanged (D-405; S-4 already does).

## 6. Proposed GB-4 contract
**`RegisterPackageAttestations::list(TenantId $organisation, string $package): PackageAttestationsAnswer`** — a published Governance application read (Application/Organisational), next to C-1 and C-2.
- **Input:** the organisation (must be the routed one; another raises `NotTheRoutedOrganisation`, as C-1/C-2) and a package id (D-401 format; malformed input throws `\InvalidArgumentException` before any read, as C-2 rule 1).
- **Steps:** close the knowledge boundary, then read (D-357, D-366); list every `attest-register-package` part of this organisation whose `content.package` equals the input exactly; decode each with `RegisterAttestation::fromPart`.
- **Outcomes** (`PackageAttestationsOutcome`, closed set, D-405):
  - `none` — no attestation of this package is recorded (boundary closed);
  - `consistent` — ≥ 1 attestation, **all with the same package fingerprint**;
  - `conflicting` — ≥ 2 attestations with **different package fingerprints** (D-397);
  - `unknown` with a reason: `boundary-not-closed` (transient: retry), `basis-not-established` (an attestation of this package whose stored content does not read — fail closed: never `none`/`consistent` while one is unreadable).
- **Per attestation item** (only D-407-permitted data): `resolutionRef`, `partRef`, `package`, `packageFingerprint`, `snapshot`, `snapshotFingerprint`, `referenceDate`, `validationVersion`, `decisionDay`, `effectiveDay`. **Never** the evaluation, recorder, recording authority, sitting date, minutes, evidence or personal data.
- **Also returned:** `closedThrough` (as C-1/C-2); items in a deterministic order (decision day, resolution id, part id).
- **Side effects:** none except the boundary close (as C-1/C-2). **Determinism:** for a given organisation, package and closed boundary, the same answer; a later call may see later attestations (D-366; the re-ask race is S-5's, discovery §7 row 13).
- **Query mechanism:** a new `ResolutionRepository::findAttestationsOfPackage(TenantId, string): list<…>` implemented by a jsonb scan in `PostgresGovernanceStore` (`parts @> '[{"type":"attest-register-package","content":{"package":…}}]'` or equivalent), filtered by `organisation_id` (second guard, §5.5). **No migration, no index** (discovery P-5; pilot scale). An index is a later, separately approved organisation migration if needed.

## 7. Conflict semantics
- **Decided (D-397):** same package id, different package fingerprint → `conflicting`.
- **Not decided (D-397 "downstream"; U-1 brief):** same package fingerprint but a different snapshot / snapshot fingerprint, a different reference date, a different validation version; and identical duplicates in two resolutions (the brief calls these acceptable "as facts").
- **Proposal:** GB-4 **reports** these differences (every item carries all six fields), but classifies them as `consistent` — it invents no rule. Whether the caller must also refuse them is Q-G2.

## 8. C-2 decision challenge (D-403's open question)
| | **Option A — C-2 also refuses on a conflict** | **Option B — C-2 unchanged; the caller refuses** |
|---|---|---|
| Domain responsibility | Governance protects package identity at the one point every consumer must pass (the authority answer); D-397's consumer obligation is still met by S-5 for reporting | Literal D-397: the consumer refuses; Governance only reports |
| Safety / correctness | **No consumer can obtain "authorised" for a part whose package is in conflict** — S-4's adapter included | Safe only if every caller remembers to call GB-4 first; S-4 itself has no package view |
| Bypass risk | **Low**: C-2 is the gate S-4 already uses | **Real**: any future caller of S-4 (or of C-2) that skips GB-4 records memberships under a broken package |
| Complexity | C-2 calls the by-package read after reading its part (one more read per row; pilot scale); one new reason `conflicting-attestations` in C-2's closed set (D-405) | None in C-2 |
| Testability | C-2 test: conflict → `not-authorised` / `conflicting-attestations` | Needs a caller-side test in S-5, later |
| Impact on S-5 | S-5 still calls GB-4 upfront to refuse the whole run and report; C-2 is the second line at each row (also closes the re-ask race per row) | S-5 alone carries the obligation, and the race must be handled by re-asking |
| Alignment | Extends D-403's C-2 meaning ("Authorised" would then imply "no package conflict known at the boundary") — an explicit change for the Principal | Keeps D-403's wording as is |

**Recommendation: Option A.** It makes D-397's refusal un-bypassable at the single authority gate, and handles the race per row. It is a deliberate change of C-2's meaning, so it needs the Principal's decision (Q-G1). **Rev 2: the Principal approved Option A as the design direction.**

## 8a. Knowledge-boundary coherence (Rev 2; the Principal's required clarification)
**The question.** Under Option A, C-2 combines its citation read with a package read. If each closed the boundary separately, C-2 would merge answers from two knowledge states. How is that prevented?

**1. How C-2 obtains its answer today.** `AttestedMembershipAuthorityCheck::check` → `AttestationCitationReader::read`: **one** `KnowledgeBoundaryQuery::asKnownNow` (→ `GovernanceKnowledge::closeThenRead`); only if Closed (`closedThrough ≥ requestedAt`), it reads the one cited resolution and part (`AttestationCitationReader.php`; `KnowledgeBoundaryQuery.php`).
**2. How GB-4's public read closes and reads.** The same way: one `asKnownNow`, then (only if Closed) the package scan.
**3. Can two reads carry different `closedThrough` values?** **Yes, if they are two calls.** D-366: "under D-357 each query answers as known at its own moment: identical boundary values across separate calls are not required". So C-2 calling GB-4's *public* read would close twice and hold two values.
**4. May such answers be combined into one C-2 answer?** **No — and they will not be.** D-366 and the code's own contract ("each question closes, then reads, once … asked together at one τ read one boundary", `KnowledgeBoundaryQuery.php` docblock; D-216 G-Q1 (a)) make **one question = one close**. C-2 under Option A remains **one question**: it closes **once**, and performs **both** reads (the cited part, then the package's attestations) **after that single close**. Its answer carries that one `closedThrough`. GB-4's public read, asked separately by S-5, is a **different question** with its own moment (D-357); its answer is never merged into C-2's.
**5. How an inconsistent or under-established state cannot yield Authorised.**
   - **Mechanism (existing, no new abstraction):** the package scan is an internal reading step that takes an **already-closed** `KnowledgeBoundary` (a sibling of `AttestationCitationReader`, which itself already reads after one close). Both C-2 and GB-4's public read call that step; only the public read closes for itself. C-2 never calls the public read.
   - **Why reading after the close is sound (monotonicity):** attestations are immutable and never withdrawn, superseded or annulled (D-397, D-399; the `gov_resolutions` trigger forbids update and delete). A read made after the close sees every attestation committed at or before `closedThrough` (that is what "closed" means, A-01) **plus possibly later ones** — never fewer. A later attestation can therefore only **reveal** a conflict (→ refusal, the safe direction), never hide one. This is the same "close, then read the current state" C-1 and C-2 already rely on (D-357 Q-S3D-2).
   - **Order:** the part is read first, then the package; both after the single close.
   - **The remaining race** (a conflicting attestation committed after C-2's reads finished) is outside any one answer: the answer is "as known at its own moment" (D-357), consumers store the answer they act on (D-357), and C-2 is asked again per row (S-5 re-asks at execution, discovery §7 row 13). Under Option A each row's C-2 answer re-checks the package.
**6. If the boundary cannot be closed or the package evidence cannot be established.** Not closed → C-2 answers `unknown` / `boundary-not-closed` **before any read** (unchanged). An attestation of the package whose content does not read → C-2 answers `unknown` / `basis-not-established` (fail closed, Q-G3; D-357 Q-S3D-4: an unestablished basis never yields Authorised). A package conflict → `not-authorised` / `conflicting-attestations`. Only a Closed boundary + a readable, matching cited part + a package read with no fingerprint conflict + established competence yields Authorised.
**7. Existing mechanism, no new model.** Yes: `KnowledgeBoundaryQuery` (one close per question), D-366 (close then read; separate calls need not agree), D-357 (as known at the query moment; refuse rather than guess), D-399 (immutability → monotone reads). No change to the knowledge-boundary model, no new consistency rule, no snapshot or transaction across reads.

**Verdict:** resolved from existing accepted decisions; no Principal clarification is needed beyond reviewing this section.

## 9. Proposed tactical model
- **No new aggregate, entity or domain event.** Attestations are already modelled (`Resolution`, `RegisterAttestation`); GB-4 is a **read**.
- **New:** one Application read service (`RegisterPackageAttestations`, the published read: closes once, then reads), one **internal** reading step that reads a package's attestations **within an already-closed boundary** (`PackageAttestationReader::readWithin(KnowledgeBoundary $closed, TenantId, string $package)`, not published — a sibling of `AttestationCitationReader`), one published answer + outcome enum (`PackageAttestationsAnswer`, `PackageAttestationsOutcome`), one repository method (port + Postgres adapter). Reuse `KnowledgeBoundaryQuery` and `RegisterAttestation::fromPart`. No change to C-1.
- **Q-G1 = A (approved direction):** C-2 keeps its **single** close (inside `AttestationCitationReader`). After its part is found, valid and matching, it calls `PackageAttestationReader::readWithin` with **the same closed boundary**; `conflicting` → `not-authorised` / `conflicting-attestations`; unreadable package evidence → `unknown` / `basis-not-established` (fail closed). It never calls the public read (§8a). To pass the closed boundary on, `AttestationCitationReading` already carries it (it is constructed with the boundary in every case).

## 10. Proposed implementation boundary
Governance only: `Application/Organisational/{RegisterPackageAttestations, PublishedLanguage/PackageAttestationsAnswer, PublishedLanguage/PackageAttestationsOutcome, Ports/ResolutionRepository}`, `Infrastructure/Organisational/PostgresGovernanceStore` (one method), and — only if Q-G1 = A — `AttestedMembershipAuthorityCheck`. No other context's code; no migration; no write path.

## 11. Dependency and integration considerations
- **S-5** (later): calls GB-4 before a run; refuses the run on `conflicting` (and per Q-G2), retries on `boundary-not-closed`, refuses on `basis-not-established`; reports items. Lists the types it imports in `published-language.json` (D-408) — **not part of GB-4** (no consumer yet).
- **S-4** (done): unaffected under B; under A it receives `conflicting-attestations` through its adapter, already mapped as NotAuthorised with the reason carried (D-441).
- **Performance:** a jsonb scan per call; under A, one per recorded row. Acceptable for the synthetic pilot; an index is a production-readiness item (recorded, not built).

## 12. Test-first verification matrix
**1. Accepted-rule tests** (D-397, D-357/D-366, D-396, D-398, D-401, D-405, D-407):
- one attestation → `consistent`, one item with the six fields and days; no attestation → `none`;
- two attestations, same package id, different package fingerprints → `conflicting`, both items listed;
- three attestations, two fingerprints → `conflicting`;
- boundary not closed → `unknown` / `boundary-not-closed`, never `none`;
- another organisation's attestation of the same package id never appears (PostgreSQL, own database) and a non-routed organisation raises;
- malformed package id → `\InvalidArgumentException`, no read;
- items expose no recorder, recording authority, sitting date, evidence or evaluation (D-407);
- the read records no Governance fact (only the boundary close writes); refuses to run inside an open transaction.

**2. Proposed-rule tests (need the Principal's approval):**
- same fingerprint, different snapshot / reference date / version → `consistent` with the difference visible (Q-G2 (a));
- an unreadable attestation of the package → `unknown` / `basis-not-established` (Q-G3);
- attestations not yet in effect or with a declared competence gap still count (Q-G3);
- under Q-G1 = A: C-2 on a part whose package is conflicting → `not-authorised` / `conflicting-attestations`; C-2 when the by-package read is unknown → `unknown`;
- deterministic item order (Q-G4).

**2a. Boundary coherence (§8a; derived from D-357, D-366, D-399):**
- C-2 closes the knowledge boundary **exactly once** per answer, also under Option A (a counting `GovernanceKnowledge` fake: one `closeThenRead` per `check`); its answer's `closedThrough` is that close's value;
- C-2 never calls the public `RegisterPackageAttestations::list` (an architecture/unit guard on the call path);
- a conflicting attestation committed **after the close but before the package read** is seen and refuses (PostgreSQL, a seam between the reads) — the monotone, safe direction;
- boundary not closed → C-2 `unknown` / `boundary-not-closed` with **no** read at all (no part read, no package read);
- the public read and C-2 asked one after the other may report different `closedThrough` values, and each answer stands alone (no merge).

**3. Technical safeguards:** architecture guards (Governance purity unchanged; the new answer imports only Governance and Shared; no Domain change); planted faults (the conflict comparison removed; the organisation filter removed; the boundary close skipped; a recorder field added to an item; under A, C-2's conflict step removed; **under A, C-2 calling the public read — a second close — instead of the internal step**).

**4. Existing regression:** C-1 and C-2 unit and PostgreSQL tests (`AttestationReadSideTest`, `RegisterAttestationLookupTest`, `AttestedMembershipAuthorityCheckTest`, `PostgresRegisterAttestationReadSideTest`); S-4's adapter tests (D-441); Governance and Membership PostgreSQL suites; the architecture suite (main tree: only the 4 PBDIGIT-358 failures).

## 13. Risk classification
`npm run engineering-path:classify` on the intended paths (§10, the tests, and `tests/Architecture/GovernancePackageAttestationsReadTest.php`): **R2 — EP-01 plan required.** R2 because Governance Application files, the C-2 published answer (under A) and an architecture guard change; not R3 (no production path calls it; no migration; no write). **Principal risks:** a negative answer from an unclosed boundary (mitigated: close then read, tested); a cross-organisation leak (two guards, PostgreSQL test); exposing recorder data (item allow-list, D-407 test); C-2's meaning change under A (explicit decision). **Additional review:** the standard independent review before acceptance.

## 14. Proposed implementation sequence (after approval)
1. RED: unit tests for the read (fakes) and the answer's invariants. 2. GREEN: answer, outcome, read service. 3. RED/GREEN: the repository method on PostgreSQL (isolated harness), incl. isolation and boundary. 4. If Q-G1 = A: RED/GREEN C-2's conflict step; S-4 adapter regression. 5. Architecture guard; planted faults; regression; evidence; guide `developer_guide/governance/<next>_gb4_by_package_conflict_read.md`; commit. 6. Independent review → Principal acceptance → merge.

## 15. Principal decision questions
**Rev 2 status:** Q-G1 … Q-G6 — **design direction approved = (a)** (2026-11-28; recorded in this plan and PBDIGIT-425 only). §8a — the boundary-coherence clarification — **resolved from existing decisions; awaiting the Principal's review**. **Q-G7 — open: implementation is not authorised.** No other question remains.

- **Q-G1 — C-2 and conflicts (D-403).** **(a, recommended) Option A:** C-2 also refuses on a package conflict (`conflicting-attestations`). (b) Option B: C-2 unchanged; S-5 alone refuses. *Blocks: the C-2 part of the implementation.*
- **Q-G2 — the undecided differences.** **(a, recommended)** GB-4 reports snapshot / reference-date / version differences and identical duplicates as `consistent` with the differences visible; whether S-5 refuses them is decided when S-5 is planned. (b) Treat any difference in the six fields as `conflicting` now. *Blocks: the outcome rule.*
- **Q-G3 — which parts count.** **(a, recommended)** every recorded `attest-register-package` part of the package counts, whatever its effect day or competence (package identity is a fact, not an authority question); an unreadable one makes the answer `unknown` / `basis-not-established` (fail closed). (b) Count only parts in effect / with established competence.
- **Q-G4 — exposure and order.** **(a, recommended)** per item exactly the fields of §6 (D-407 subset), deterministic order; `closedThrough` returned. (b) Expose fewer fields (citations and fingerprints only).
- **Q-G5 — query mechanism.** **(a, recommended)** jsonb scan, no migration or index now; an index later as its own approved migration. (b) Add an index now.
- **Q-G6 — a day parameter.** **(a, recommended)** none: the read reports recorded facts at the closed boundary; day-scoping belongs to C-2 (D-406). (b) Add a day parameter.
- **Q-G7 — the go.** Approve this design and authorise GB-4's implementation (development and test, test-first, own worktree), or ask for changes.

## 16. Explicit scope exclusions
S-5 (and its re-ask race handling, published-language listing, reporting), S-3, S-6e, MEM-12, S-7, S-2b; any migration or index; withdrawal, supersession or annulment (D-399); any change to C-1; any change outside Governance (except S-4's adapter regression under A, which needs no code change); PBDIGIT-424; production.

## 17. Recommendation
Approve Q-G1 … Q-G6 = (a) and, if you agree, authorise GB-4's implementation (Q-G7). This delivers the smallest Governance capability that makes D-397's refusal enforceable — at the authority gate itself under Option A — and removes D-403's blocker on S-5, with no migration, no write and no new aggregate.

**Traceability:** D-148, D-357, D-366, D-396 … D-399, D-401, D-403 … D-408, D-423, D-438, D-441, D-442 · U-1 brief :43-50 · S-2a-2 discovery §4.2, §5.5, §7 · S-2a-2 plan :50, :104, :190 · TC-9 #1 · MP:70, :81 · PBDIGIT-425.
