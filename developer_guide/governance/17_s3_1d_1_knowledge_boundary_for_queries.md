# 17. S3-1d-1: the knowledge boundary every Governance query reads

**Purpose (business).** Before Governance answers "may this person send this newsletter?", "is this forum covered by a moderator?" or "which participation rule applies?", it must be sure it knows everything recorded up to the moment of the question. If it isn't sure, it must not say "no". It says "I can't answer yet" (D-167: no authority by default, and no false refusals either). This slice builds that one shared rule. The three queries themselves follow in S3-1d-2 … 4.

## Where it fits
| Layer | File | Role |
|---|---|---|
| Application (port) | `app/Contexts/Governance/Application/Organisational/Ports/GovernanceKnowledge.php` | `closeThenRead(TenantId): BoundaryReading` |
| Application | `…/Organisational/BoundaryReading.php` | the facts of one close: `requestedAt`, `closedThrough` (epoch µs, the organisation database's clock) |
| Application | `…/Organisational/KnowledgeState.php` | `Closed` · `NotClosed` · `HistoryNotKept` |
| Application | `…/Organisational/KnowledgeBoundary.php` | the answer: state plus the boundary read |
| Application (service) | `…/Organisational/KnowledgeBoundaryQuery.php` | the rules: `asKnownNow`, `asKnownAt` |
| Infrastructure | `app/Contexts/Governance/Infrastructure/Organisational/PostgresGovernanceKnowledge.php` | reads the clock, then closes through `GovernanceDecisionLogCloser` (S3-1c) |
| Infrastructure | `…/RoutedGovernanceKnowledge.php` | production: the routed organisation's database only |
| Wiring | `…/GovernanceOrganisationalServiceProvider.php` | `GovernanceKnowledge` → `RoutedGovernanceKnowledge` |

No Domain change, no migration, no Laravel in the Application layer.

## Design decisions
| Rule | Why | Source |
|---|---|---|
| **Close, then read**, once per question; nothing cached | all three queries asked at one τ read one boundary (GQ-3) | D-216 A-01, G-Q1 (a), (b) |
| **The clock is read before closing**; closed only if the boundary ≥ that moment | a busy head (NOWAIT) or a clock regression gives **no advance**; the answer is closed only if the stored boundary still reaches the request moment (a boundary set ahead of the clock still does, and is sound under A-01). Answering from an older boundary would be a guess | G-Q1 (d); T1-5 (i), (ii) |
| An earlier knowledge state is **refused** (`HistoryNotKept`) | Governance stores current state only (no per-fact "known since") | **D-357** (Q-S3D-2 = A) |
| Never inside an open transaction | a close must commit on its own (S3-1c closer convention) | S3-1c; F-R2 |
| Every state reports the boundary read | consumers can store it as evidence (D-202) | D-202 |

## How it works
```php
// KnowledgeBoundaryQuery
public function asKnownNow(TenantId $organisation): KnowledgeBoundary
{
    $reading = $this->knowledge->closeThenRead($organisation);
    return self::covers($reading, $reading->requestedAt)
        ? KnowledgeBoundary::closed((int) $reading->closedThrough)
        : KnowledgeBoundary::notClosed($reading->closedThrough);
}
// asKnownAt($organisation, $tau): tau < requestedAt → historyNotKept; else closed only if closedThrough ≥ tau
```
Why "boundary ≥ request moment" is enough: every recording holds the decision-log head lock and is refused at or before `closed_through` (S3-1c). After a close at t, nothing can still be recorded at or before t. So the current state **contains all knowledge up to the request moment** (and possibly recordings committed after the close). That is never a negative answer from incomplete knowledge (D-357).

## How the later slices use it (S3-1d-2 … 4)
| Query | `Closed` | `NotClosed` / `HistoryNotKept` |
|---|---|---|
| AuthorityCheck | evaluate the actor's term | `Unknown(reason)`: the consumer waits, records no "not authorised" |
| OfficeCoverageAsAt (T-1) | Covered / NotCovered | `Refused(reason)` |
| ParticipationRuleAsAt (K-7) | the rule (platform default, D-161) | refused |

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/KnowledgeBoundaryQueryTest.php
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresGovernanceKnowledgeTest.php
```
- **Unit (8):** closed, equal, older boundary, never closed, earlier τ refused, τ between the request moment and the boundary, τ beyond, one close per question.
- **PostgreSQL (7):**
  - the boundary covers earlier recordings and not later ones;
  - a new organisation is closed by the question;
  - **T1-5 (i)** busy head: no wait, NotClosed;
  - **T1-5 (ii)** clock regression: no advance, NotClosed;
  - an earlier τ is refused;
  - an open transaction is refused;
  - production wiring answers for the routed organisation only.
- **Evidence:** `docs/publicdigit/governance/evidence/2026-11-23-s3-1d-1/`. RED (classes missing), GREEN, and a mutant (dropping "≥ request moment") caught by 2 unit tests and the busy-head test.

## Pitfalls
- **Use `asKnownNow` in the queries** (S3-1d-2 … 4). `asKnownAt` refuses any τ before the request moment, and a caller cannot know that moment in advance; a τ computed by the caller is almost always refused (review F4, 2026-11-23).
- Don't compute "now" in PHP and compare it with the boundary: use the database clock (`requestedAt`), as the closer does.
- Don't call it inside the decision transaction (`decide()`): it refuses. Queries are separate from recordings.
- Don't treat `NotClosed` as "no". Each query has its own indeterminate answer (table above).

**Administrator instructions:** none (no migration, no setting).

**Traceability:** plan `docs/plans/20261123-0904-governance-s3-1d-authority-check-office-coverage-participation-rule-plan.md` §3 item 1 · D-216 A-01 / G-Q1 · D-357 · S3-1c closer (guide `13`) · PBDIGIT-389.
