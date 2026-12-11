<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d G-1 (PBDIGIT-447 G-1b; plan Rev 2.8 §4 G-1b, §4a; D-551 Q-G1-7 (a); D-552 GO-3): Newsletter R1's participation
 * entry — which participation rule applies in the organisation on day d, as known now. It delegates to K-7
 * (`ParticipationRuleAsAt`) and adds only the input contract; its answer carries standing only (belonging and scope are
 * the consumer's, through K-4).
 *
 * - `$day` is a Governance day ordinal (D-412) of the organisation-local date, obtained through `GovernanceDays`
 *   (0 = 0001-01-01 … 3 652 058 = 9999-12-31).
 * - A malformed day throws \InvalidArgumentException BEFORE any read, with a value-free message (Q-G1-7 (a)).
 * - A well-formed question whose boundary is not closed is a refusal (verdict `refused`, the reason and the day), never
 *   an exception. An infrastructure failure (the store, or `NotTheRoutedOrganisation`) propagates, as for K-7.
 */
final readonly class NewsletterParticipationRule
{
    /** The last Governance day ordinal, 9999-12-31 (the range `GovernanceDays` converts). */
    private const LAST_DAY = 3_652_058;

    public function __construct(private ParticipationRuleAsAt $rules)
    {
    }

    /** @throws \InvalidArgumentException a malformed day, before any read */
    public function forDay(TenantId $organisation, int $day, ?\App\Contexts\Shared\Domain\ValueObjects\Email $leak = null): ParticipationRuleAnswer
    {
        if ($day < 0 || $day > self::LAST_DAY) {
            throw new \InvalidArgumentException('The day is outside the Governance day range.');
        }

        return $this->rules->forOrganisation($organisation, Day::of($day));
    }
}
