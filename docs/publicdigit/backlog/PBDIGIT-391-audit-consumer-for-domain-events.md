# PBDIGIT-391: an Audit consumer for domain events

**Status:** PROPOSED · not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-19) · **Context:** Audit (does not exist yet) · **Kind:** missing capability · **Not authorised.**
**Found by:** the Governance S3-1c plan (Q-C2); split out by **D-333**.

## Why
Relayed domain events (Membership C1, Identity's outbox, and from S3-1c Governance) are dispatched with **no listener**: rows complete and nothing keeps a permanent audit record. There is no Audit bounded context in `app/Contexts`. Until one exists, no context may claim that its events are "delivered to Audit" (D-333 (5)).

## Scope (to be designed; nothing decided)
- Strategic placement of Audit (bounded context, ownership, published language).
- A consumer per organisation, idempotent by `event_id`, on the per-organisation relay (`ConnectionOutboxProcessor`).
- Permanent, tamper-evident audit records; retention; who may read them.
- Vote anonymity (ADR-T11): no voter↔vote linkage in any audit record.

## Dependencies
- Strategic DDD first (Business → DDD → Architecture → Tests). Principal decisions on retention and read access.

## Traceability
D-333 · S3-1c plan `docs/plans/20261119-0252-…` · `developer_guide/membership/21_c1_hydrator_and_relay.md` ("no consumer exists yet").
