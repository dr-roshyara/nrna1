# 02: The four product contexts: where each stands and in which order to build (2026-11-16)

**For:** a developer about to start on Geography, Membership, the Membership Forum or the Newsletter.
**Status:** a reading guide over ratified designs; **no code in this step.** Source: `docs/publicdigit/architecture/reviews/2026-11-16-four-context-status-baseline.md` (PBDIGIT-373).

## Read these first (they win over any guide)

| Topic | Document |
|---|---|
| who owns what; relationships | `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` (D-214), §3–§5 |
| release-1 contracts (T-1, T-2, T-4) and slices | `docs/publicdigit/architecture/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md` (D-216) |
| Newsletter and Forum design | `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` (D-158) |
| Geography | `developer_guide/reference_geography/37_architecture_map_and_reading_order.md` |
| Membership | `developer_guide/membership/00_index.md` |

## Where code lives

| Context | New model | Legacy (do not extend) |
|---|---|---|
| Reference Geography | `app/Contexts/ReferenceGeography` | `app/Contexts/Geography` (superseded; deviation inventory) |
| Membership | `app/Contexts/Membership/{Domain,Application,Infrastructure}/Organisational` | legacy `members` models; committee code (frozen, D-144) |
| Membership Forum (Deliberation) | **none yet** | none |
| Newsletter (Communication) | **none yet** | `OrganisationNewsletterController`, `SendNewsletterBatchJob`, `NewsletterRecipient` (legacy-store organisations only) |

## The rules that decide your design

1. **Forum and Newsletter never read Membership.** Standing reaches them through Organisation's K-4, at one τ (D-210 §4). An architecture test is planned for it (blueprint §9).
2. **No admin role is an editor or a moderator.** Both are Governance office holders, checked by AuthorityCheck at the act (D-58, D-60, D-150).
3. **Never the login address for delivery.** Contacts come from the organisation's person profile through T-4 (D-101; proof T4-1).
4. **Refused, never partial.** If Organisation or Governance cannot answer for the τ, the send or the act is refused (D-73).
5. **A map change never changes who reads or receives** (D-106 §6). Geography is not a dependency of Forum or Newsletter.

## Build order (APPROVED: D-266, 2026-11-16)

S0 routing → S1 ledger clock → S2 Membership (built up to S2-6a, D-262; **S2-6b waits on Q-19 … Q-21, S2-6c on Q-17**) → **S3 Governance thin slice + T-1** → **S4 Organisation + K-4, T-2, T-4** → S5 Forum → S6 Newsletter. **Do not start S5 or S6 with stubbed Governance or Organisation answers in production code:** that would reintroduce the legacy shortcuts the accepted design removed.

## Pitfalls

- **Don't extend the legacy newsletter to meet the new rules.** It is a different model (admin-role sender, global unsubscribe, account e-mail); the new Newsletter is a new build.
- **Don't import `app/Contexts/Geography` into new code;** use `GeographyReadModel` (Reference Geography's published language), and only in a later release (D-147).
- **Don't treat a recommendation in a review as a decision.** Decisions live in the register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (next free D-266).

## For administrators

Nothing to configure for this step.

- **Geography's design is closed (D-267).** Work there is production readiness only; don't add read methods for child changes (D-268).

**Traceability:** PBDIGIT-373 · D-266, D-267, D-268 · D-58, D-60, D-73, D-101, D-106, D-147, D-150, D-158, D-210, D-214, D-216.
