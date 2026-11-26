# 20. S3-1d-4: ParticipationRuleAsAt (K-7), which participation rule applies

**Status:** implemented and tested 2026-11-26 (commit `3659a0785`); independently reviewed (`docs/publicdigit/architecture/reviews/2026-11-26-s3-1d-4-independent-review.md`); **ACCEPTED for development and test (D-368)**, the go recorded in D-368 (1); GQ-3 read under **D-366** (its T-1 part open); the Newsletter R1 temporal contract is **D-367**. Before the first consumer: F5 (an explicit refusal verdict) and F6 (standing versus belonging). Not production · **Plan:** `docs/plans/20261123-0904-governance-s3-1d-authority-check-office-coverage-participation-rule-plan.md` §3 item 4, §5 · **Decisions:** D-161, D-168, D-347, D-357; K-7 as specified in M-TDD-01 rev 4 (:64); GQ-2, GQ-3 (IR-R1C-01-R2).

## Purpose (business)
Before a newsletter goes out, and whenever a member wants to post in a forum, someone must know **which rule decides who may take part**. Governance answers that question; it does not decide who is a member (Membership) or where they belong (Organisation).

While an organisation cannot yet record its own written participation rule (that comes with S3-2), the rule is the **platform default (D-161)**, always labelled as such (D-168):

| Act | Required standing |
|---|---|
| receive newsletters | in force **and** not suspended ("in good standing") |
| post in forums | in force **and** not suspended |
| read forums | belonging (lapsed and suspended members can still read where they belong) |

## Where it fits
| Layer | File | Role |
|---|---|---|
| Domain | `Domain/Organisational/ParticipationRule.php`, `StandingRequirement.php` | the rule (pure PHP): `ParticipationRule::platformDefault()` |
| Application | `Application/Organisational/ParticipationRuleAsAt.php` | the query: close, then read the knowledge boundary (S3-1d-1); refused if not closed; else the platform default |
| Published Language | `Application/Organisational/PublishedLanguage/ParticipationRuleAnswer.php` | what consumers receive and store |
| Wiring | none needed | autowired, like `FunctionalOfficeAuthorityCheck`; reads through the bound `GovernanceKnowledge` |

## Using it
```php
$answer = $app->make(ParticipationRuleAsAt::class)->forOrganisation($organisation, Day::of($today));
if (!$answer->isAnswered()) {
    // $answer->reason: 'boundary-not-closed' or 'history-not-kept' → do NOT send, do NOT assume the default (GQ-2)
}
// $answer->label === 'platform default (D-161)'; $answer->toReceiveNewsletters === 'in-force-and-not-suspended'
// store $answer (source, label, closedThrough, day) as the rule the send or post acted on
```
- **The day comes from the caller.** Governance has no calendar. A real caller (Newsletter R1) needs the organisation's "today" from PL-13 (not built yet).
- **Time:** "as known now" only (D-357). Each question closes the boundary to its own moment. There is no τ parameter.
- **The consumer applies the rule** to Membership's standing (C1/C2 `inForce`, `suspended`, read through Organisation for Communication). Governance never reads Membership.

## GQ-3: what is and is not proven
GQ-3 says AuthorityCheck, T-1 and K-7 "use the same per-organisation `governanceClosedThrough` at a given τ". Under D-357 every query answers "as known now":
- **Proven:**
  - both AuthorityCheck and K-7 read **one** per-organisation head: holding that head makes both fail closed;
  - questions asked in order see boundaries that never go backwards.
- **Not provable now:** answering several questions at **one shared τ**. Two questions asked a moment apart report two boundary values. The first PostgreSQL run of the GQ-3 test asserted equal values and failed; that is how this was found.
- **Consequence for Newsletter R1:** if the editor check and the audience must refer to exactly one τ (M-TDD-01 rev 4: "one send, one τ"), a shared-boundary API is needed. This is a design question for R1, reported to the Principal, not decided here.
- **T-1** (S3-1d-3) is not built, so GQ-3's T-1 part is open.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/ParticipationRuleAsAtTest.php
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresParticipationRuleTest.php
```
- **Unit (5):**
  - the rule is D-161 unchanged;
  - within the boundary, the labelled default for the day;
  - GQ-2: beyond the boundary refused, with no rule at all;
  - a never-closed boundary refused;
  - the only inputs are the organisation and the day.
- **PostgreSQL (4, production wiring):**
  - the labelled default at a closed boundary;
  - GQ-2 with a busy head;
  - GQ-3 as above;
  - another organisation refused.
- **Mutant M1** (the GQ-2 refusal removed) was caught by 2 unit tests and reverted (checksum verified).

## Pitfalls
- Never treat a refused answer as "no rule, so the default" (GQ-2).
- Don't add an organisation rule here before S3-2 can record one: the default is the only rule that exists.
- Don't compute "today" in Governance; take the day from the caller.

## Administrator instructions
**None.** No migration, no setting. Development and test only; production is not authorised.

**Traceability:** PBDIGIT-389 · D-161, D-168, D-210, D-347, D-351, D-357 · M-TDD-01 rev 4 :64 · IR-R1C-01-R2 GQ-1 … GQ-3 · plan §3 item 4.
