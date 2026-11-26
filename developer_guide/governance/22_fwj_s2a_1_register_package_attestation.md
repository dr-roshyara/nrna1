# 22. First working journey S-2a-1: recording a register-package attestation (G-4)

**Purpose (business).** Before an existing member register can be brought into PublicDigit, the organisation's competent organ (for example its board) formally vouches for it: *"this exact package, validated as this snapshot, is our register as of this date"* (D-387).
- **S-2a-1 lets Governance record that statement** as a part of the organ's resolution, recorded by the founding registrar from evidence (D-148).
- **It records the statement only:**
  - it imports no members;
  - it reads no rows;
  - it checks no content;
  - it does not let another context look the statement up (that is S-2a-2).

**Where it fits.**
- **Governance Domain:** `RegisterAttestation` (a value object), the `PartType::AttestRegisterPackage` case and the recording-time check in `Resolution::record`.
- **Application:** unchanged. The existing `RecordResolutionHandler` and `RecordingPipeline` record it, with the recording authority answered by G-1 (guide 21) or the test stub.
- **Infrastructure:** unchanged. The part is stored in `gov_resolutions.parts` (`jsonb`), with **no migration**.

## Files
| Status | Path |
|---|---|
| new | `app/Contexts/Governance/Domain/Organisational/RegisterAttestation.php` |
| modified | `app/Contexts/Governance/Domain/Organisational/PartType.php` (one case), `Violation.php` (`RegisterAttestationIncomplete`), `Resolution.php` (one check next to D-361's) |
| modified | `app/Contexts/Governance/Application/Organisational/PartInput.php` (docblock only) |
| new and modified tests | `tests/Unit/Contexts/Governance/Domain/Organisational/RegisterAttestationTest.php` (new), `ResolutionTest.php`, `tests/Unit/Contexts/Governance/Application/Organisational/RecordResolutionTest.php`, `tests/Feature/Contexts/Governance/Organisational/PostgresGovernanceStoreTest.php` |

## The part's content: exactly six fields (D-398)
```php
new PartInput('p-att', 'attest-register-package', [
    'package'             => 'pkg-001',                                  // Organisation's id; 1–128 printable ASCII (0x21–0x7E)
    'packageFingerprint'  => 'sha256:' . $sixtyFourLowercaseHex,         // computed by Organisation (TD-1)
    'referenceDate'       => '2026-11-01',                               // ISO civil date, a real date (TD-2)
    'snapshot'            => 'snap-001',                                 // Organisation's validation-snapshot id
    'snapshotFingerprint' => 'sha256:' . $sixtyFourLowercaseHex,
    'validationVersion'   => 'v1',                                       // non-empty printable ASCII, no maximum length
], $effectiveOn, $evaluation);

$attestation = RegisterAttestation::fromPart($part);   // null for another part type or any missing or malformed field
```
- **A missing or malformed field refuses the whole resolution:** `Violation::RegisterAttestationIncomplete`. Nothing is recorded.
- **Reconstitution of stored records does not re-check** (the D-361 rule).
- **No trailing newline** is accepted in any field (the patterns use PHP's `D` modifier).
- **Character set (F-1, Principal decision 2026-11-26):**
  - **The rule:** `package`, `snapshot` and `validationVersion` are **printable ASCII 0x21–0x7E only**.
  - **What it refuses:** spaces, Unicode whitespace (NBSP, EM SPACE, NEL), control characters, NUL, DEL, non-ASCII letters and invalid UTF-8.
  - **Why:** they are opaque cross-context references, not names. This also stops NUL and invalid text from failing later in `json_encode` or `jsonb` (F-2).
  - **Length:** characters and bytes are the same here, so 128 means 128 bytes.

**Pitfall: invalid UTF-8 through a command (PBDIGIT-413, pre-existing).**
- **What happens:** `Recording::fingerprint()` JSON-encodes the whole command before the pipeline runs. A command carrying invalid UTF-8 in **any** field therefore throws `JsonException` before this rule is reached.
- **Effect:** nothing is recorded, but the caller gets an exception, not a refusal.
- **Status:** that is a cross-command defect, not part of S-2a-1; the Principal decides its fix. NUL is valid UTF-8, so it does reach the rule and is refused.

## Design decisions
- **Governance checks the shape only** (D-398):
  - it never recomputes a fingerprint and holds **no rows, contacts or member numbers** (D-389, D-392);
  - Organisation defines the canonical serialisation;
  - S-5 recomputes and verifies.
- **Immutable fact, no multiplicity rule** (D-397): the same package may be attested more than once. **Any future consumer must cite one exact part** (resolution id and part id) and never choose silently.
- **The reference date is a civil date:** no time zone, no PL-13 conversion, no comparison with the decision date (D-398).
- **U-3 boundary (D-399):** S-2a-1 records the attestation as an immutable resolution part. It does not implement withdrawal, supersession or challenge, and does not remove them: challenge stays available through the organisation's processes (D-148).
- **Persistence:** `jsonb` stores object keys in its own order, as for every part. Field values are unchanged; read by key, never by position.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Domain/Organisational/RegisterAttestationTest.php \
  tests/Unit/Contexts/Governance/Domain/Organisational/ResolutionTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/RecordResolutionTest.php
# Governance Organisational unit suites (regression)
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Application/Organisational tests/Unit/Contexts/Governance/Domain/Organisational tests/Unit/Contexts/Governance/Infrastructure/Organisational
# PostgreSQL round trip, isolated harness (Docker or Podman; never a development database)
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational
# guards
php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php \
  tests/Architecture/GovernanceOrganisationalPurityTest.php tests/Architecture/GovernanceReconstitutionGuardTest.php
```
Evidence: `docs/publicdigit/governance/evidence/2026-11-26-fwj-s2a-1/`.

## Limitations and next slices
**No runtime wiring:** G-1 stays unbound, and no route, provider or job was added.

**Not here, each needs its own go:**
- **S-2a-2:** the published lookup and the `record-attested-membership` answer;
- **G-2:** the D-391 notice;
- **S-2b:** G-5;
- **S-4:** Membership;
- **S-5:** execution, canonical serialisation and fingerprint verification.

**Administrator instructions:** none (no runtime path).

**Traceability:** D-148, D-361, D-387, D-396 … D-400 · plan `docs/plans/20261126-2106-first-working-journey-s2a-g4-register-package-attestation-plan.md`.
