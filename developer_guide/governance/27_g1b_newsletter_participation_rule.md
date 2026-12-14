# 27. G-1b: the Newsletter participation entry, and K-7's explicit verdict (D-368 F5/F6)

**Story:** PBDIGIT-447, slice G-1b · **Status:** implemented test-first on branch `governance/pbdigit447-g1b` (worktree `../nrna1-pbdigit447-g1b`, base `e7eff1cae`) under the Principal's GO-3 (D-552). Awaiting independent review and the Principal's acceptance; not merged. G-1a (send authority) and G-1c (editor designation) are separate slices, blocked until PBDIGIT-450 is accepted. · **Plan:** `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` Rev 2.8, §4 G-1b, §4a, §8a (rulings D-551). · **Evidence:** `docs/publicdigit/governance/evidence/2026-12-11-pbdigit447-g1b/`.

## Purpose
Newsletter R1 asks Governance, for each send: **which participation rule applies in this organisation on day d?** K-7 (`ParticipationRuleAsAt`, guide 20) already answered that, but:
- its answer had no explicit verdict, and a refusal dropped the day asked (D-368 **F5**);
- the meaning of its standing labels for a consumer was undocumented (D-368 **F6**);
- its published factory took a Domain type, so no consumer could build a test double.

G-1b fixes those and adds the Newsletter entry `NewsletterParticipationRule::forDay(TenantId, int $day)`. Communication's C-2 consumes it later.

## Where it fits
- **Context and layer:** Governance, Application (`App\Contexts\Governance\Application\Organisational\`), plus two published-language types.
- **Owner:** Governance owns the *rule* (which standing each act requires). The facts have two owners: **Membership** owns in force and suspension; **Organisation** owns belonging (T-2). Both travel through Organisation's K-4, which does not merge them (CH-32); the consumer applies them. Governance computes no standing.
- **Not here:** send authority, editor designation, the root-unit port, any K-5 change (later slices).

## Key files
| File | Change |
|---|---|
| `Application/Organisational/NewsletterParticipationRule.php` | new: the entry; input contract; delegates to K-7 |
| `Application/Organisational/PublishedLanguage/ParticipationVerdict.php` | new enum: `answered` \| `refused` |
| `Application/Organisational/PublishedLanguage/ParticipationRuleAnswer.php` | `verdict`; `day` always set; primitive-only factories; F6/F7 documentation |
| `Application/Organisational/ParticipationRuleAsAt.php` | maps the Domain rule to the answer's primitives; passes the day into a refusal |
| `tests/Unit/…/NewsletterParticipationRuleTest.php` | new: G-T2, G-T3, G-T4, G-T6 and the factory contract |
| `tests/Architecture/GovernanceNewsletterPublishedTypesTest.php` | new: G-T5, the G-1b entry, answer and verdict |
| `tests/Feature/…/PostgresParticipationRuleTest.php` | three end-to-end cases; F2/F3 wording corrected |

## Design decisions
- **The verdict is explicit (F5).** `ParticipationRuleAnswer::$verdict` is `Answered` or `Refused`; `isAnswered()` reads it, never the nulls. A refusal keeps the `day` asked, so a consumer storing the answer can tell what it was refused for.
- **Primitive-only factories (X-2, RC-8).** `answered(int $closedThrough, int $day, string $source, string $label, string $toReceiveNewsletters, string $toPost, string $toRead)` and `refused(?int $closedThrough, int $day, string $reason)`. Parameter names match the properties. Each standing is validated against `StandingRequirement`'s values inside the class; an unknown value throws (a programming error). PHP has no package visibility, so a Domain-typed factory could not stay internal: `ParticipationRuleAsAt` now maps the Domain `ParticipationRule` itself.
- **The labels and the facts they name (F6; D-551 Q-G1-2 (a)).** The labels stay D-161's:
  - `in-force-and-not-suspended` = the consumer-computed `InForceUnrestricted`, from Membership's C1/C2 in-force and suspension intervals, forwarded unchanged by K-4 (`docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.3.md`, the membership-eligibility row);
  - `belonging` = the person belongs to the unit on the day — **Organisation's** belonging fact (K-4/T-2), which counts only while a membership covers them (I-6), including lapsed and suspended members (D-161). Corrected after the independent review (G1bR-1): belonging is not a Membership fact (revision 1.3 §18.1, CH-32).

  **The rule carries standing only; for newsletters, belonging and scope are applied by the consumer through K-4's scope.**
- **F7:** `history-not-kept` is no longer listed as a refusal reason: `asKnownNow` cannot produce it.
- **The input contract (Q-G1-7 (a)).** `$day` is a Governance day ordinal (D-412), 0 … 3 652 058. Outside that range the entry throws `\InvalidArgumentException` **before any read**, with a value-free message. A well-formed question whose boundary is not closed is a *refusal*, never an exception. An infrastructure failure (`NotTheRoutedOrganisation`, the store) propagates, as for K-7.
- **Publication (D-551 Q-G1-6 (b)):** nothing is listed in `published-language.json` here; C-2, the first importer, lists what it imports (D-408).

## How it works
```php
public function forDay(TenantId $organisation, int $day): ParticipationRuleAnswer
{
    if ($day < 0 || $day > self::LAST_DAY) {
        throw new \InvalidArgumentException('The day is outside the Governance day range.');
    }

    return $this->rules->forOrganisation($organisation, Day::of($day));
}
```
K-7 itself, after G-1b:
```php
$boundary = $this->knowledge->asKnownNow($organisation);
if (!$boundary->isClosed()) {
    return ParticipationRuleAnswer::refused($boundary->closedThrough, $day->ordinal(), $boundary->state->value);
}
$rule = ParticipationRule::platformDefault();

return ParticipationRuleAnswer::answered((int) $boundary->closedThrough, $day->ordinal(), $rule->source, $rule->label,
    $rule->toReceiveNewsletters->value, $rule->toPost->value, $rule->toRead->value);
```

## How to use it (a consumer such as C-2)
```php
$rule = $participation->forDay($organisation, $day);       // $day from GovernanceDays, for the organisation-local date
if ($rule->verdict === ParticipationVerdict::Refused) {
    // refuse the send, storing $rule->reason, $rule->closedThrough and $rule->day — never assume the default
}
// apply $rule->toReceiveNewsletters to each candidate's standing (K-4 facts) — and scope through K-4, not here
```
Store the answer you acted on (D-357), including `closedThrough`.

## Testing
- **Unit** (in-memory `GovernanceKnowledge` doubles; database-free): verdict and day in both cases; malformed days thrown before any read; days 0 and 3 652 058 accepted; per-tenant answers and refusals; the documentation statements (F6, F7); the factory signatures and standing validation.
- **Architecture** (G-T5): no public method, parameter, return type or property of the entry, answer or verdict names a context's Domain type. The shared kernel's `TenantId` is exempt: it is the organisation argument of every published entry.
- **PostgreSQL** (isolated harness only): the entry through the production wiring; a held decision-log head → refused with the verdict and the day; another organisation → `NotTheRoutedOrganisation`.

## Pitfalls
- **Never infer "answered" from `reason === null`.** Read `verdict`.
- **Never treat a refusal as the default rule** (GQ-2).
- **Never use this answer for scope or belonging**: it carries standing requirements only.
- A refusal's `day` is now an `int`, not null: consumer code written against the old shape must not test it for null.

**Traceability:** D-161 · D-168 · D-357 · D-366 · D-368 (F2, F3, F5, F6, F7) · D-408 · D-412 · D-551 (Q-G1-2, Q-G1-5, Q-G1-6, Q-G1-7) · D-552 (GO-3) · guide 20 (K-7).
