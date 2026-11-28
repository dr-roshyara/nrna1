<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application\Doubles;

use App\Contexts\Organisation\Application\People\PersonReferenceUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 test double for Identity's IssueReference behind Organisation's own port: idempotent on (O, E) — the same entry
 * always gets the same R (as Identity's issuance is). `onCall` lets a test observe the moment R is requested (after
 * the commit) — and `fixed` lets a test force a given R (a collision).
 */
final class FakePersonReferences implements PersonReferences
{
    public bool $unavailable = false;

    /** @var list<string> */
    public array $calls = [];

    /** @var (\Closure(TenantId, PersonEntry): void)|null */
    public ?\Closure $onCall = null;

    public ?string $fixed = null;

    public function referenceFor(TenantId $organisation, PersonEntry $entry): IssuedPersonRef
    {
        $this->calls[] = $entry->value();
        if ($this->onCall !== null) {
            ($this->onCall)($organisation, $entry);
        }
        if ($this->unavailable) {
            throw new PersonReferenceUnavailable('Identity cannot issue the reference now (test double)');
        }

        return IssuedPersonRef::fromString($this->fixed ?? self::for($organisation, $entry));
    }

    public static function for(TenantId $organisation, PersonEntry $entry): string
    {
        return md5($organisation->value() . '|' . $entry->value());
    }
}
