# 03: The Forum journey, contract by contract (2026-11-20)

**For:** a developer about to start Organisation S4, the Membership Forum (S5) or the Newsletter (S6).
**Status:** a reading guide over accepted designs and existing code; **no code in this step.** Source: the review `docs/publicdigit/architecture/reviews/2026-11-20-geographic-membership-forum-delivery-and-architecture-fitness-review.md`. Read guide `02` first: it gives the build order and the five rules.

## Purpose

Show, for each handover in *Person → Member → placed in a unit → reads the forum → posts → is moderated*, **which context decides, which contract carries the fact, and what already exists in code**, so that nobody reaches past a boundary because the contract they need is not built yet.

## The chain

| Handover | Decides | Contract | Exists in code? |
|---|---|---|---|
| who is signed in, as which organisation person | Identity | K-8 `PersonRef`; session → PersonRef is **I-4** | `PersonRef` yes; I-4 **no** |
| is this person a member, in force, suspended? | Membership | C2 `App\Contexts\Membership\Application\Organisational\CoverageKnownAt`; C1 event `…\PublishedLanguage\MembershipCoverageResolved` | **yes** |
| which units exist? | Organisation | `UnitsAsAt` | interim root unit only (`App\Contexts\Governance\Infrastructure\Organisational\InterimRootUnitsAsAt` over `App\Contexts\Organisation\Application\Published\RootUnitIdentity`) |
| where does the member belong, as at τ? | Organisation | K-4 `MembersOfScopeAsAt`, `BelongingWithAncestorsAsAt` (standing passed through from C2 at the same τ) | **no** (S4) |
| may they post? | Deliberation, from Governance's K-7 + standing via K-4 | K-7 `ParticipationRuleAsAt` | **no** |
| is the forum open? | Deliberation, from Governance's T-1 | T-1 `OfficeCoverageAsAt` (moderator) | **no** (S3-1d); the moderator office kind exists (`App\Contexts\Governance\Domain\Organisational\PositionKind`) |
| may this person moderate or send? | Governance | K-5 AuthorityCheck `moderate(forum)`, `send-newsletter(series)` | **no** (S3-1d) |

## How C2 answers (the only Membership contract a downstream ever sees, through Organisation)

```php
// app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php (excerpt)
public function byPersonRefs(TenantId $organisation, array $people, Instant $tau): CoverageKnownAtAnswer
// Order: working organisation (else CROSS_ORGANISATION) → ledger organisation (else SOURCE_NOT_LEDGER)
// → close the boundary → τ after the boundary? BOUNDARY_NOT_CLOSED → only then read.
// Complete or refused, never partial. At most 1,000 keys per call; page with the same τ.
```

Each item carries `coverage`, `inForce` and `suspended` intervals (D-161). **Organisation forwards them in K-4; it never re-decides them.** Deliberation and Communication read standing only from K-4.

## Design decisions to honour

- D-210 §4: Membership never reads Organisation; Deliberation and Communication never read Membership; Governance never reads the map.
- D-147: release-1 forums are per **organisational unit**; Reference Geography is **not** a dependency of Forum or Newsletter.
- D-150: no moderator tenure covering the forum → read-only. D-161 / D-168: default posting = in force and not suspended, unless the organisation's written rule says otherwise.
- D-216 T-4: delivery contact read at each delivery from the organisation's person record, never the login address.
- D-73 / D-216: refused, never partial; beyond `governanceClosedThrough` the answer is refused or `Unknown`, never a guess.

## How to start a slice

1. **First RED = the boundary guard** (PBDIGIT-398). Today, `tests/Architecture/MembershipLedgerIsolationTest.php` forbids *everyone* outside Membership from touching the new ledger, Organisation included. S4 must add a narrow, listed exception for Organisation's C1/C2 consumption; S5 and S6 must add a guard that their contexts reference neither Membership nor the legacy `members` table, in any layer.
2. Then the accepted gate tests of the slice (MI-1 … MI-14, T2-1 … T2-5, T4-1 … T4-5 for S4; T1-1 … T1-7, GQ-1 … GQ-3 for S3-1d).
3. Then GREEN, the guide, and the register row.

## Testing

No test belongs to this step. The guards named above are the tests that enforce this guide; run them with `php artisan test tests/Architecture`.

## Pitfalls

- **Stubbing K-4 or K-7 inside Deliberation "until Organisation exists".** That is the legacy shortcut the design removed (guide `02`). Wait, or build the upstream slice.
- **Reading the legacy `members` table for an audience.** The legacy newsletter does this (`app/Services/NewsletterService.php`); it is frozen (D-310, D-312) and is not a model to copy.
- **Treating `InterimRootUnitsAsAt` as permanent.** It is interim (S3-1c); S4 replaces it and owes the pre-registration refusal (D-336).
- **Calling the forum "geographic" in code** in a way that ties it to Reference Geography. Units are the organisation's own; official geography only labels them later (P-5).

## Traceability

Review 2026-11-20 (AF-01 … AF-10) · PBDIGIT-398 · D-147, D-150, D-161, D-168, D-210, D-214, D-215, D-216, D-336 · guide `architecture/02`.
