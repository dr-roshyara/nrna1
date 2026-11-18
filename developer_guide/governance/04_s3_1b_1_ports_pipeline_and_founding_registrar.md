# 04. S3-1b-1: ports, the recording pipeline and the founding registrar

**Purpose (business).** When a party or association joins PublicDigit, it files its statutes and the decision of its competent body naming a **registrar**. The registrar then records the organisation's existing committees and office holders **from evidence**, for example the last congress minutes. Everything recorded this way can be challenged. **Recording is not deciding** (G-6), and the platform creates no authority (D-1a).

This step gives every later Governance command one safe path, and records the founding registrar.

**Where it fits.** Application layer, `app/Contexts/Governance/Application/Organisational/` (D-277, D-297). Pure PHP; the purity guard (`tests/Architecture/GovernanceOrganisationalPurityTest.php`) allows imports only of the application layer itself, the new Governance domain and `TenantId`. **No adapters exist yet:** storage is S3-1c, and the registrar's authority to record is answered by AuthorityCheck in S3-1d.

## Key files

| File | Role |
|---|---|
| `RecordingPipeline.php` | idempotency → recording authority → domain → one commit |
| `GovernanceOutcome.php`, `OutcomeKind.php`, `ApplicationRefusal.php`, `IdempotencyKey.php` | results: `Recorded`, `Replayed`, `Refused` (by a domain `Violation` or an application reason), `Waiting` |
| `BootstrapFoundingRegistrar.php`, `…Handler.php` | records the founding registrar |
| `Ports/UnitsAsAt.php` | Organisation's answer: active units of an organisation on a day (D-276, D-280) |
| `Ports/OrganRepository`, `PositionRepository`, `ResolutionRepository`, `FoundingRegistrarRepository` | reads, always for ONE organisation |
| `Ports/GovernanceUnitOfWork.php`, `Ports/Changes.php` | the one write path: everything a command changed, atomically, with its key and the authority evidence |
| `Ports/RecordingAuthorityPort.php`, `RecordingRequest`, `RecordingAnswer`, `RecordingAct`, `AnswerKind` | **asks** whether the registrar may record this act on this day |
| `Ports/FiledDocuments.php` | "is this document filed for this organisation?" |
| `Domain/Organisational/FoundingRegistrar.php`, `FoundingRegistrarRecorded.php` | the founding registrar record and its event |

## Design decisions

| Decision | Why | Source |
|---|---|---|
| **The registrar's authority to record is asked, never decided here.** `Refused` → refused; `Undetermined` → `Waiting`, nothing recorded | AuthorityCheck answers it (S3-1d). No role, hierarchy or ownership is authority | GTS §5; D-167, D-291 |
| **Two-layer basis:** the authority answer's evidence is committed alongside each fact; the fact keeps its own basis (e.g. "recorded from evidence of the minutes") | recording authority ≠ authority of the original act | D-148, D-159 |
| **The founding registrar is a separate record, not an office:** an office needs an organ, and no organ exists before the registrar records one | the bootstrap comes first | D-148; GTS §7 #1 |
| **The bootstrap is not checked with the recording act kind;** the platform only checks that both documents are filed | the platform verifies documents, not legitimacy | GTS §5; D-148, D-178, D-195 |
| **Once per organisation;** a later change of registrar is the organisation's own decision | — | D-148 |
| **`UnitsAsAt` is declared where it is consumed**, but **the answer is Organisation's**; implementations are Organisation's adapters | the Organisation context does not exist in code yet (S4) | D-276, D-280 |
| **Idempotency:** a known key with the same fingerprint is a replay, with no new question and no effect; with another fingerprint it is refused; refusals are not remembered | the Membership pattern | IDEM-1 … 4 |

## How it works

```php
$outcome = (new BootstrapFoundingRegistrarHandler($registrars, $filedDocuments, $unitOfWork))->handle(
    new BootstrapFoundingRegistrar($organisationId, 'registrar', $personRef, $fromDay, 'doc:statutes-v3', 'doc:minutes-congress-2026', $key));
// Recorded: FoundingRegistrarRecorded, carrying both evidence references (so it can be challenged)
// Refused:  DocumentNotFiled (detail = the missing document) | FoundingRegistrarAlreadyRecorded | IdempotencyKeyReused
```

Later commands call `RecordingPipeline::run($organisation, $key, $fingerprint, RecordingRequest, fn () => Changes|ApplicationRefusal|GovernanceOutcome)`.

## How to add an adapter (S3-1c and S4)

Implement the port and pass the contract:

```php
final class InterimRootUnitsAsAtContractTest extends UnitsAsAtContractTestCase { /* subject(), twoOrganisations(), anActiveDay() */ }
```

The contract checks:
- the answer is for the asked organisation and day;
- a known organisation has an active unit;
- every unit belongs to the asked organisation;
- two organisations never share a unit;
- the answer is stable.

D-280's "the interim adapter and S4 agree on the root id" is a test between two real adapters, written in S4.

## Testing

- **RED** 24 errors → **GREEN**.
- Domain and application together: 79 tests, 251 assertions. Guard: 5. Architecture suite: 375, with the 4 known Election failures (PBDIGIT-358).
- **Mutation** (domain and application): 450 of 467 killed. **No escapes in the new code;** the 4 escapes are the known equivalent domain ones.
- The test doubles are in `tests/Unit/Contexts/Governance/Application/Organisational/Doubles/`. Every read returns a copy, so a refused command leaves nothing half-changed.

## Pitfalls

- Never "fix" a refused recording by passing a null `RecordingRequest`. Only the bootstrap runs without one.
- Without a `RecordingAuthorityPort` adapter, nothing can be recorded. That is intended (fail closed) until S3-1d.
- How a challenge is decided is the organisation's own process (I-TDD-02); this step keeps the evidence and does not model the challenge.

**Administrator instructions:** none. There is no migration, no configuration, and no route.

**Traceability:** D-148 · D-159 · D-167 · D-276 · D-277 · D-280 · D-291 · D-297 · GTS §5, §6.3 · PBDIGIT-389.
