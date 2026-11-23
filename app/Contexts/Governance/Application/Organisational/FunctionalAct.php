<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\UnitRef;

/**
 * S3-1d-2 (thin slice §6.2; corrected by D-360): the act a newsletter editor office authorises:
 * `send-newsletter(series, unit)` needs an editor term for that series AND that unit (D-58, D-60, D-352; F1: the series
 * name never identifies its unit). Release 1 asks about the organisation's root unit (D-114, D-351). Forum moderation
 * is NOT an act of this contract (deferred to the Forum phase, D-360). Membership acts are not here (D-355; S3-1e).
 */
final readonly class FunctionalAct
{
    private function __construct(public string $kind, public string $scopeRef, public UnitRef $unit)
    {
        if (trim($scopeRef) === '') {
            throw new \InvalidArgumentException('A newsletter act names its series.');
        }
    }

    public static function sendNewsletter(string $seriesRef, UnitRef $unit): self
    {
        return new self('send-newsletter', $seriesRef, $unit);
    }

    /** The office kind (PositionKind::$kind) whose term authorises this act. */
    public function officeKind(): string
    {
        return 'newsletter-editor';
    }

    /** Whether this office is exactly the one for this act: an editor office of the same series and the same unit. */
    public function isCoveredBy(PositionKind $office): bool
    {
        return $office->kind === $this->officeKind()
            && $office->seriesRef === $this->scopeRef
            && $office->unitScope !== null && $office->unitScope->equals($this->unit);
    }
}
