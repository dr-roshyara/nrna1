<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** STEP 0 SCAFFOLD (declaration only; no read, no condition) — replaced in GREEN. */
final readonly class NewsletterParticipationRule
{
    public function __construct(private ParticipationRuleAsAt $rules)
    {
    }

    public function forDay(TenantId $organisation, int $day): ParticipationRuleAnswer
    {
        return ParticipationRuleAnswer::refused(null, 'skeleton');
    }
}
