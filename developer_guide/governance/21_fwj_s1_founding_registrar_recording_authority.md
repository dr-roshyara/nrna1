# 21. First working journey S-1: the founding registrar's recording authority (G-1)

**Purpose (business).** A newly joined party or association first has to get its existing committees, offices and decisions into PublicDigit. The **founding registrar** does that: the person the organisation's competent body named in its founding decision (D-148).
- **The question:** "may this person record this Governance act today?"
- **Until now:** nothing answered it outside tests, so no Governance act could be recorded for real.
- **G-1 answers it from Governance's own records only.**

**Where it fits.** `app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php` implements the existing `Application/Organisational/Ports/RecordingAuthorityPort`. `RecordingPipeline` asks that port for every recording command (`EstablishOrgan`, `StartTenure`, `RecordResolution`, …).

## How it works
```php
$authority = new FoundingRegistrarRecordingAuthority($foundingRegistrarRepository, $filedDocuments);
$answer = $authority->check(new RecordingRequest($org, $recorder, $recordingOffice, Day::of(120), RecordingAct::RecordResolution, $key));
// AnswerKind::Authorised | Refused | Undetermined, with $answer->detail (evidence or reason)
```

| Situation | Answer | Pipeline result |
|---|---|---|
| no founding registrar recorded for the organisation | **Undetermined** | the command **waits** |
| the recorder is not the registrar | **Refused** | refused (`RecordingNotAuthorised`) |
| the office is not the registrar's office | **Refused** | refused |
| the day is before the registrar's commencement day | **Refused** | refused |
| the statutes or the naming decision are not filed **for this organisation** | **Undetermined** | waits |
| otherwise | **Authorised**: the evidence names the office, holder, day and both documents | recorded, with the evidence |

## Design decisions
- **Recording is not deciding (D-148).** An Authorised answer lets the registrar record an act the competent body adopted; it creates no authority.
- **The bootstrap is never consulted (D-391 (5)).** The adapter imports only Governance and the shared kernel, and an architecture test enforces this.
- **Fail closed (D-167):** anything that cannot be established waits; a mismatch is refused.
- **Organisation isolation:** only the request's organisation is asked about, and documents filed for another organisation do not count.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php \
  tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php \
  tests/Unit/Contexts/Governance/Application/Organisational/RecordingPipelineTest.php
php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php
```
Evidence: `docs/publicdigit/governance/evidence/2026-11-26-fwj-s1/`.

## Limitations (S-1)
- **Not bound in any provider.** `FiledDocuments` has no adapter yet, and D-393 authorises no wiring. Recording outside tests therefore still fails closed.
  - **Wiring needs a later go,** together with a `FiledDocuments` adapter.
- **Every `RecordingAct` follows the same registrar rule.** No accepted decision yet limits the founding registrar's recording acts or period (observation for the Principal).
- **No resolution part types** (G-2 … G-5), **no notice of recorded designations** (D-391 (4)), and nothing in other contexts.
- **Days are supplied by the caller.** Real "today" comes with PL-13 P3.

**Administrator instructions:** none (no runtime path).

**Traceability:** D-148, D-167, D-391, D-393 · technical contract TC-7 · plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` S-1.
