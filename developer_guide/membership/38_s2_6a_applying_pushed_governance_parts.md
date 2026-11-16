# 38: S2-6a, applying pushed Governance parts (exclusion, annulment) (D-257 … D-259), PBDIGIT-354

**Status:** implemented and tested 2026-11-16, development and test only. **Not Principal-accepted, not production-authorised:** there is no producer before Governance S3, and the migration needs PBDIGIT-359's signed approval.
**Contract:** `docs/publicdigit/membership/reviews/2026-11-16-s2-6-push-message-contract-proposal.md` (§3; §9 approval and checks; §10 implementation record). Reading guide: 37.

## What it does, in business terms

When the board **excludes** a member, or **annuls** an earlier membership act, Governance records the decision. It then sends one message per decided part into the organisation's own outbox. Membership:
- **applies** the part to the member's record, under Membership's own rules;
- **records** the outcome in the same organisation's database:
  - `applied`;
  - `inapplicable` with a reason;
  - a `conflicting-duplicate` note.

**Membership never decides whether the organ was competent.** It stores Governance's evaluation as evidence.

## Where things are

| Layer | Path | Role |
|---|---|---|
| Application (pure) | `app/Contexts/Membership/Application/Organisational/Push/` | `ApplyPushedPart` (the use case); `PushedPart`, `PushedCompetence`, `PushedRemedy`, `RejectedPart` (Membership's own view of a part); `PushOutcome`, `PushReceipt`, `PushOutcomeStatus`; `PushedPartAuthority` (the authority answer = the part's evaluation) |
| Ports | `…/Organisational/Ports/PushReceiptStorePort.php`, `MemberOfFactPort.php` | receipts; who holds a fact |
| Ledger adapters | `…/Infrastructure/Organisational/PostgresPushReceiptStore.php`, `PostgresMemberOfFact.php`, `Routed*` | the organisation's own database (D-233) |
| Anti-corruption layer | `…/Infrastructure/Adapters/Governance/` | `GovernanceMembershipPartPayload` (JSON → `PushedPart`, fingerprint check); `GovernanceMembershipPartHydrator` + `…Delivered` (relay event); `ApplyDeliveredGovernancePart` (the listener) |
| Tables | `database/migrations/2026_11_16_390000_…`, `…/OrganisationMigrations/2026_11_16_300900_…` | `org_membership_push_receipts`: append-only, one final outcome per part |
| Wiring | `MembershipServiceProvider` | routed ports bound; hydrator registered (**interim, until Governance S3**); listener |

## How a part is applied

1. **The relay** delivers the outbox row in the organisation's context. **The listener** parses it:
   - **unidentifiable** (no organisation, part id or known kind): throws; the relay retries, then marks it `failed`;
   - **unreadable** (version, fingerprint, fields): `reject()`, recorded `inapplicable(unsupported-version | malformed)`.
2. **`apply()`** runs these checks in order:
   1. another organisation → throws, nothing recorded;
   2. a final outcome already recorded → same content: that outcome; other content: `conflicting-duplicate`;
   3. an evaluation that isn't `authorised` with `worked-out` / `asserted` → `inapplicable(authority-not-established)`;
   4. **S2-6a interim:** renewals (S2-6c) and future parts (`effectiveDate > decisionDate`, S2-6b) throw. Nothing is recorded; the relay retries.
3. **Decide through `DecideAndAppend`,** the same loop as every act.
   - The command key `pushed-part:<partId>` and the fact `gov:<partId>` commit together, so "applied" is atomic.
   - A receipt lost in a crash is rebuilt from the key on redelivery.
4. **Exclusion:** `End(exclusion)`. D-240 / D-245 apply as for every End (`pending-scheduled-resignation`).
5. **Annulment:**
   - **by part:** the target's recorded `applied` outcome names the member and fact. Absent → `target-not-yet-applied` (**D-247, the one non-final outcome:** a redelivery decides again);
   - **by fact:** every holder is found. **More than one → `target-ambiguous`** (Q-18, open).
6. **Business refusals are outcomes; technical failures throw** (`TransientPushFailure`).

## Extending it (S2-6b, S2-6c)

- **S2-6b, held parts (D-246) and Q-16 (D-259):**
  - replace the interim throw with a held store (the scheduled-resignation pattern) and apply held parts in the confirming step;
  - an annulment of a held part cancels it.
- **S2-6c, renewals:**
  - parse `subject.items`; for a group, one transaction plus the marker `(resolutionId, groupId)` and a size bound;
  - decide Q-17 first.
- **Keep:**
  - no Governance class in Membership;
  - no `governance` vocabulary in the kernel, the application layer or the ledger adapter (architecture guards);
  - receipts append-only.

## Testing

```bash
# unit (use case, parser): 42 tests
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Application/Organisational/Push tests/Unit/Contexts/Membership/Infrastructure/Adapters/Governance
# PostgreSQL: the use case on real storage (8), and end to end through the relay and a worker (4)
MEMBERSHIP_PG_IMAGE=… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh --testsuite MembershipPostgres --filter PostgresPushedPartTest
MEMBERSHIP_PG_IMAGE=… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh --testsuite PlatformPostgres --filter MembershipPushThroughRelayTest
```

`tests/Support/Membership/TestGovernancePartProducer.php` writes a v1 event into an organisation's outbox (**tests only**).

## Decisions recorded after S2-6a (D-260 … D-262)

- **D-260:** `target-not-yet-applied` is the one non-final outcome (confirmed).
- **D-261:** the content fingerprint's exact canonical form is the contract §11. `GovernanceMembershipPartPayload::fingerprint()` is the reference implementation; change it only with the contract.
- **D-262: IMPLEMENTED 2026-11-16.** An annulment by fact may name `{personRef, factRef}`.
  - `GovernanceMembershipPartPayload` reads it; `PushedPart::annulment(…, targetPersonRef:)` refuses a person reference without a fact reference, or with a part.
  - `ApplyPushedPart` resolves the member by `findByHolder` (unique per organisation); the kernel refuses a fact that record doesn't hold (`target-not-found`).
  - **A bare `factRef` (legacy shape) keeps failing closed:** `target-ambiguous` when several members hold it.
  - Tests: `test_d262_*` in `ApplyPushedPartTest`, `GovernanceMembershipPartPayloadTest` and `PostgresPushedPartTest` (organisation-scoped).

## Pitfalls

- **A redelivery is answered, not re-decided** (except `target-not-yet-applied`). Don't "retry" a refused part by redelivering it; Governance sends a new part.
- **Fact ids are unique per member only.** Never resolve a bare fact reference to "the first" holder (Q-18).
- **The hydrator's ownership is interim.** Move it to Governance with S3.

## For administrators

- **Two migrations,** always together: `database/migrations/2026_11_16_390000_create_org_membership_push_receipts.php` (central) and the organisation set's `2026_11_16_300900_…`.
  - **Development and test only.** They are covered by the migration-approval control (PBDIGIT-359): not in production before the Principal signs the approval list.
- **Existing test organisation databases** get it by re-provisioning, or with `platform:operate <organisation> migration-repair`.
- **Nothing to configure.**
- **Operators:** `membership.push.outcome` log lines name the organisation, part and outcome. A pushed-part outbox row stuck in `failed` means unidentifiable or deferred. Inspect it; never edit the receipts table, which is append-only.

**Traceability:** PBDIGIT-354 S2-6a · D-246 … D-250, D-257 … D-259 · D-206, D-208 §2.2 / §2.5 · D-240 / D-245 · ADR-MP · platform guide 09.
