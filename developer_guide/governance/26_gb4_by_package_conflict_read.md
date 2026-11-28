# 26. GB-4: the by-package read of register attestations, and C-2's conflict refusal

**Story:** PBDIGIT-425 · **Status:** implemented and tested on branch `governance/gb4-by-package-conflict-read`; independent review **ACCEPT WITH CHANGES** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit425-gb4-independent-implementation-review.md`), findings GB4-1 … GB4-11 followed up test-first (see "Review follow-up"); **accepted for development and test (D-444)**; **merged (`990143a44`) and verified in the main tree**; production not authorised · **Plan:** `docs/plans/20261128-0838-gb4-governance-by-package-conflict-read-tactical-design-plan.md` (Rev 2, accepted **D-443**) · **Decisions:** D-357, D-366, D-397, D-399, D-401, D-403, D-405, D-407, D-408, D-442, D-443.

## Purpose (business)
A party joins with its existing member register, attested by a resolution part (S-2a). Two attestations of the **same package id with different package fingerprints** mean the package's identity is broken: nobody may import from it (D-397). Governance's earlier reads (C-1 lookup, C-2 authority answer) looked at **one cited part only** and could not see such a conflict (D-403). GB-4 lets Governance see every attestation of a package, and makes C-2 itself refuse a conflicted package. It is the prerequisite D-403 set for the import coordinator S-5.

**There are no administrator instructions:** GB-4 is a read; nothing operates it yet (S-5 is its future caller).

## Where it fits (Governance, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Application (published) | `RegisterPackageAttestations::list(TenantId $organisation, string $package): PackageAttestationsAnswer` | the by-package read: closes the knowledge boundary **once**, then lists |
| Application (published language) | `PackageAttestationsAnswer`, `PackageAttestationsOutcome`, `PackageAttestation` | the answer: outcome, reason, `closedThrough`, package, items |
| Application (internal) | `PackageAttestationReader::readWithin(KnowledgeBoundary $closed, TenantId, string $package)` | reads a package's attestations **within an already-closed boundary**; never closes it itself |
| Application (published, changed) | `AttestedMembershipAuthorityCheck` (C-2) | also refuses a conflicted package (`conflicting-attestations`), reading it within its own single close |
| Application (port) | `ResolutionRepository::findResolutionsAttestingPackage(TenantId, string)` | the new read port method |
| Infrastructure | `PostgresGovernanceStore::findResolutionsAttestingPackage`, `RoutedGovernanceStore` | a jsonb containment scan on the routed organisation's own database |
| Domain | — | **unchanged** |

## How it works
**The public read** (`RegisterPackageAttestations::list`):
1. A malformed package id (not 1–128 printable ASCII, D-401) throws `\InvalidArgumentException` before any read.
2. **Close, then read** (D-357, D-366): one `KnowledgeBoundaryQuery::asKnownNow`. Not closed → `unknown` / `boundary-not-closed`, nothing read.
3. `PackageAttestationReader::readWithin` lists every recorded `attest-register-package` part of this organisation naming exactly this package — **as C-1 and C-2 read the package** (a scalar's string form: a JSON number `123` is package `"123"`, `true` is `"1"`; GB4-1). An attestation of the package whose content does not read → `unknown` / `basis-not-established` (fail closed, Q-G3).
4. The outcome:

| Outcome | When |
|---|---|
| `none` | no attestation of the package is recorded |
| `consistent` | ≥ 1 attestation, all with the same package fingerprint — snapshot / reference-date / version differences and identical duplicates are **reported in the items, not classified** (Q-G2) |
| `conflicting` | different package fingerprints for the same package id (D-397) |
| `unknown` | `boundary-not-closed` (transient: retry) or `basis-not-established` (permanent until new evidence) |

**Each item** carries exactly: `resolutionRef`, `partRef`, `package`, `packageFingerprint`, `snapshot`, `snapshotFingerprint`, `referenceDate`, `validationVersion`, `decisionDay`, `effectiveDay` (Governance ordinals) — the D-407 allow-list. **Never** the recorder, recording authority, sitting date, minutes, evidence, competence evaluation or personal data. Items are ordered by decision day (numerically), then resolution id and part id **byte-wise** (`strcmp`; `"10"` before `"9"`; GB4-8).

**C-2 under Option A** (`AttestedMembershipAuthorityCheck::check`):
1. One close, inside `AttestationCitationReader` (unchanged); not closed → `unknown` / `boundary-not-closed` with **no read at all**.
2. The cited part is read and matched (unchanged rules: `no-such-attestation`, `attestation-does-not-match`, `basis-not-established`).
3. **New:** `PackageAttestationReader::readWithin($reading->boundary, …)` — the package's attestations, **within the same closed boundary**. Unreadable → `unknown` / `basis-not-established`; different package fingerprints → `not-authorised` / `conflicting-attestations`.
4. Then the unchanged day and competence rules, and Authorised.

```php
// C-2, after the cited attestation matched
$packageAttestations = (new PackageAttestationReader($this->resolutions))->readWithin($reading->boundary, $organisation, $package);
if ($packageAttestations === null) { return AuthorityAnswer::unknown($through, 'basis-not-established'); }
if (count(array_unique(array_map(static fn ($a): string => $a->packageFingerprint, $packageAttestations))) > 1) {
    return AuthorityAnswer::notAuthorised($through, 'conflicting-attestations');
}
```

## The single-close rule (D-443 §8a)
- **One question, one close (D-366).** C-2 is one question: it closes once and reads the cited part **and** the package within that one boundary; its answer carries that one `closedThrough`.
- **C-2 never calls the public read.** `RegisterPackageAttestations::list` closes its own boundary; calling it from C-2 would combine two knowledge states. The internal reader takes the already-closed boundary instead (and refuses with a `LogicException` if handed one that is not closed).
- **Why reading after the close is sound:** attestations are immutable and never withdrawn (D-397, D-399; the table's trigger forbids update and delete). A read after the close sees everything committed at or before `closedThrough`, plus possibly later attestations — never fewer. A late attestation can only **reveal** a conflict (→ refusal), never hide one. A conflict committed after the reads belongs to the next question (D-357): ask C-2 again at execution.

## Organisation isolation
- The routed store refuses any organisation other than the routed one (`NotTheRoutedOrganisation`), and each organisation's attestations live in its own database.
- **The schema itself refuses another organisation's rows** (tested, GB4-4): `organisation_identity` holds exactly one row, and `gov_organs` / `gov_resolutions` reference it.
- The SQL also filters on `organisation_id` (a third guard). **Disclosed:** removing it (planted fault P2) cannot be observed without disabling those constraints, so P2 was not run; the filter is defence in depth behind the schema.

## Design notes and limits
- **No migration, no index** (Q-G5): an `EXISTS (… jsonb_array_elements(parts) …)` scan of the organisation's resolutions; fine at pilot scale. The SQL **narrows to a superset** (the package as a string, or any number / boolean package); the reader decides part by part (GB4-1). An index is a later, separately approved organisation migration (production readiness).
- **No day parameter** (Q-G6): the read reports **everything recorded through `closedThrough`, and possibly later facts too** (reads follow the close; GB4-7). `none` / `consistent` therefore also hold at the boundary; `conflicting` may rest on a fact recorded after it — the safe direction (§8a). Day rules belong to C-2 (D-406).
- **The package-id rule** (D-401) is repeated in the read service as the same pattern as the Domain's private `RegisterAttestation` identifier rule, because GB-4's approved boundary excludes Domain changes. An architecture test pins the two patterns equal (GB4-9).
- **Published language (D-408):** the new types are **not** listed in `published-language.json` yet; the first consuming context (S-5) lists what it imports.
- **C-2's meaning changed (D-443 Q-G1):** "Authorised" now also means "no package-fingerprint conflict known at this answer's boundary". It is still not a promise about later attestations.
- **Performance:** under Option A, C-2 performs one package scan per question (one per imported row in S-5).

## Limits disclosed by the review
- **Decode-level damage raises, never answers (GB4-5).** A matching resolution that cannot be decoded at all (e.g. an unknown competence kind, a missing `content`) throws out of `list()` and C-2 — never an answer, never Authorised (C-1/C-2 already behave so for a damaged cited row). Since GB-4 it reaches **every** question about that package, including C-2 for a healthy citation: one damaged attestation blocks the package until repaired. Tested on PostgreSQL.
- **Unattributable parts (GB4-6).** Fail-closed (Q-G3) covers parts that name this package. An attest part whose `package` key is missing, or holds an array/object, names no package, so no by-package read sees it. Making the Domain accept only string content is backlog **PBDIGIT-426** (outside GB-4's boundary).
- **The port name (GB4-11).** The plan named the port method `findAttestationsOfPackage(): list<…>`; the implementation is `findResolutionsAttestingPackage(): list<Resolution>` (the reader extracts the parts). A naming deviation only.

## How to use (for S-5, later)
- Before a run: call `RegisterPackageAttestations::list` for the package; refuse the run on `conflicting`; retry on `boundary-not-closed`; refuse on `basis-not-established`; report the items (and decide, in S-5's own plan, what to do with reported snapshot / reference-date differences — Q-G2 left that to S-5).
- Per row: C-2 re-checks the package within its own close (S-4's adapter already passes C-2's reason through unchanged).
- Never call either read inside an open transaction: the boundary close refuses one (`LogicException`).

## Testing
- **Unit** (`tests/Unit/Contexts/Governance/Application/Organisational/RegisterPackageAttestationsTest.php`, 15): consistent with the allow-listed fields only; none; two and three fingerprints conflict; other differences and duplicates reported, not a conflict; every attestation counts whatever its effect day or competence; unreadable fails closed; unclosed boundary reads nothing; exactly one close; another organisation never appears; deterministic order; malformed package ids refused before any read.
- **Unit** (`AttestedMembershipConflictRefusalTest.php`, 8): C-2 refuses a conflicted package; closes exactly once and reads twice within it; an unclosed boundary reads nothing; unreadable package evidence fails closed; other differences do not refuse; C-2 never names the public read.
- **PostgreSQL** (`tests/Feature/Contexts/Governance/Organisational/PostgresPackageAttestationsTest.php`, 11): jsonb matching and order; conflicting fingerprints; isolation both ways; an unreadable stored attestation; a busy boundary; no Governance fact recorded and an open transaction refused; C-2 refuses a conflict; **C-2 sees a conflict committed after its close but before its package read** (a seam between the reads).
  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresPackageAttestationsTest.php
  ```
- **Review follow-up** (2026-11-28): unit +5 (numeric and boolean packages for the public read and C-2, byte order, two questions → two boundaries), PostgreSQL +3 (number/boolean packages, an undecodable resolution raises, the schema refuses foreign rows), architecture +2 (the answer's five fields; the package-id rule equals the Domain's). RED for GB4-1 and GB4-8 only (C-2 answered Authorised before the fix); the others pinned behaviour that already held. Planted faults F1 … F6 caught; **F2 (the SQL superset removed) and F3 (C-2 reads the package before the cited part) are caught only by the PostgreSQL suite** (GB4-3). Evidence 08 … 12.
- **Architecture** (`tests/Architecture/GovernancePackageAttestationsReadTest.php`, 5): the item exposes exactly the D-407 allow-list; the answer exactly its five fields; the package-id rule equals the Domain's; the internal reader never closes the boundary; C-2 reads the package within its own close and never through the public read.
- **Planted faults, each caught and restored:** P1 the fingerprint comparison removed; P3 the public read skips its boundary-closed check; P4 a recorder field added to the item; P5 C-2's conflict check removed; P6 C-2 calls the public read (a second close). **P2 (the SQL `organisation_id` filter removed) was not run:** the schema refuses another organisation's rows in this database (tested), so it cannot be observed without disabling those constraints.
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-28-pbdigit425-gb4/`.

## Pitfalls
- **Never call `RegisterPackageAttestations::list` from another Governance read that has already closed the boundary;** use `PackageAttestationReader::readWithin` with that boundary.
- **Never treat `consistent` as "no conflict will ever exist"** (D-357).
- **Never add a field to `PackageAttestation`** without checking D-407 (the architecture guard pins the list).

**Traceability:** PBDIGIT-425 · D-357, D-366, D-397, D-399, D-401, D-403, D-405 … D-408, D-442, D-443 · plan §6, §8, §8a.
