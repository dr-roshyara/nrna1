# 14. S3-1c step 5: the outbox, the relay and idempotent receivers (D-333)

**Purpose (business).** When Governance records that a committee was established or an officer appointed, other parts of PublicDigit must hear about it **reliably**: never lost, and never acted on twice. The Audit context, which will keep the permanent audit trail, does not exist yet (PBDIGIT-391). So S3-1c proves delivery up to a **registered receiver** and the exact discipline every future receiver must follow. **It does not claim delivery to Audit.**

## The delivery model (D-333)
| Layer | Guarantee | Where |
|---|---|---|
| Persistence | the event row is written in **the same transaction** as the Governance change: both or neither | `GovernanceEventOutbox::write` inside `PostgresGovernanceStore::write` (step 2) |
| Transport | **at least once.** The relay may deliver an event again, e.g. when it crashed after the receiver processed it but before marking it completed | the existing `ConnectionOutboxProcessor` (claim with lease, dispatch, mark `completed`; retry after 5 min; `failed` after 5 attempts; ISO-9 wrong organisation → `failed`, never dispatched) |
| Acknowledgement | a row is `completed` only after the receiver returned without error | the relay |
| Processing | **idempotent by `eventId`**: a durable processed-event record and the effect, in **one transaction on one connection**, so the effect happens at most once | the receiver (rule below) |
| Exactly-once transport | **not claimed** | — |

## Key files
| File | Role |
|---|---|
| `Application/Organisational/PublishedLanguage/GovernanceFactRecorded.php` | the published event: `eventId`, `organisationId`, `eventType`, `schemaVersion`, `fields` |
| `Infrastructure/Organisational/GovernanceFactRecordedHydrator.php` | one instance per event type; strict payload check (missing field, wrong schema → fails loudly) |
| `Infrastructure/Organisational/GovernanceOrganisationalServiceProvider.php` (`boot`) | registers the nine hydrators in `EventHydratorRegistry` |
| `tests/Architecture/EventRegistryCompletenessTest.php` | the nine types are listed as produced; each must have a hydrator |
| `tests/Feature/Contexts/Governance/Organisational/PostgresGovernanceRelayTest.php` | cases 1–8 through the real relay on a real organisation database |

Event types: `OrganEstablished`, `OrganAttachmentChanged`, `OrganEnded`, `PositionCreated`, `PositionAbolished`, `TenureStarted`, `TenureEnded`, `ResolutionRecorded`, `FoundingRegistrarRecorded`.

## The rule for every receiver (Audit, later; the test receiver now)
```php
Event::listen(GovernanceFactRecorded::class, function (GovernanceFactRecorded $e): void {
    $db = /* the connection where the EFFECT is written */;
    $db->transaction(function () use ($db, $e): void {
        $first = $db->affectingStatement(
            'INSERT INTO <receiver>_receipts (event_id) VALUES (?) ON CONFLICT DO NOTHING', [$e->eventId]) === 1;
        if ($first) {
            // apply the effect HERE, in the same transaction
        }
    });
});
```
- The processed-event record must be **durable**, never an in-memory flag, and **on the same connection** as the effect.
- The shared `Shared\Infrastructure\Inbox\Inbox` does exactly this, but on the **central** connection only. A receiver whose effect lives in an organisation database needs its record there too.

## Evidence (2026-11-19)
- **Hydrator unit test:** RED 10 errors and 4 failures (the class was missing) → GREEN 14.
- **Registry guard:** RED ("OrganEstablished has no registered hydrator") → GREEN.
- **Relay test:** RED 5 failures and 1 error, because every Governance row was set aside as unregistered. Case 7 passed already, since the relay's existing ISO-9 check holds. GREEN 7 tests (cases 1–8).
- **All Governance PostgreSQL tests:** 35 pass.

| Case | Proven by |
|---|---|
| 1 written with the change | `test_case_1_and_2…` (pending after the commit) + step 2 atomicity tests |
| 2 reaches the receiver | `test_case_1_and_2…` |
| 3 same eventId again, no second effect | `test_case_3…` (delivered twice, one effect) |
| 4 failure before processing, safe retry | `test_case_4…` |
| 5 failure after processing, before the ack | `test_case_5…` (redelivered, one effect, completed) |
| 6 relay restart loses nothing | `test_case_6…` (expired lease reclaimed) |
| 7 another organisation, set aside | `test_case_7…` (`failed`, never dispatched) |
| 8 organisation preserved | `test_case_8…` (domain event, IntegrationEvent, effect) |

## Administrator notes
- **Development/test:** nothing to do.
- **Production: not authorised.** The per-organisation relay is already scheduled for Membership (`platform:fan-out outbox.relay`, every minute) and would carry Governance rows too once Governance is deployed. With no receiver yet, rows complete with no effect, which is harmless; that changes when PBDIGIT-391 ships.

**Traceability:** D-333, D-335 · ADR-T3, ADR-T4, ADR-T5 · plan `docs/plans/20261119-0252-…` §4 item 6, §5 task 7 · PBDIGIT-389, PBDIGIT-391.
