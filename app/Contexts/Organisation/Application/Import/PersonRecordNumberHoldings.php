<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.4 (PBDIGIT-433; D-465; parent plan Rev 2.1 §5.1 rules 6–7, Q-S5-9 (b); D-392, D-413): who holds each of
 * a package's member numbers TODAY, read from ORGANISATION's OWN person records through its S-3 port (routed to the
 * organisation's own database in production). Pure composition: no SQL, no framework, no Membership or Identity.
 *
 * - Only DISTINCT VALID numbers are looked up, once each, by the RAW submitted string (validation keys its holdings the
 *   same way; `MemberNumber` does not normalise: "0042" and "42" are two numbers). Invalid or empty numbers are held by
 *   validation's rule 2 and are never looked up.
 * - **OwnRecord** = the record whose import origin is THIS package and a row of it that carries that number (a
 *   re-validation after an earlier run). **OtherRecord** = any other holder: another package, another row, no origin.
 *   **Absent** = nobody holds the number.
 * - **Fail closed:** a store failure (`PersonStoreUnavailable`) or a routing refusal (`NotTheRoutedOrganisation`)
 *   propagates — never "held by nobody". A record returned for a number it does not carry is a
 *   `PersonRecordIntegrityFailure`, never a holding.
 */
final readonly class PersonRecordNumberHoldings implements NumberHoldings
{
    public function __construct(private PersonRecordRepository $records)
    {
    }

    public function of(TenantId $organisation, RegisterPackage $package): array
    {
        /** @var array<string, list<string>> $rowsByNumber "\0"-prefixed raw number → the package rows carrying it */
        $rowsByNumber = [];
        foreach ($package->rows() as $row) {
            if (self::validNumber($row->memberNumber) !== null) {
                $rowsByNumber["\0" . $row->memberNumber][] = $row->row;   // the prefix keeps numeric-looking keys strings
            }
        }

        $holdings = [];
        foreach ($rowsByNumber as $key => $rows) {
            $raw = substr($key, 1);
            $number = MemberNumber::fromString($raw);
            $held = $this->records->findByMemberNumber($organisation, $number);
            if ($held === null) {
                continue;   // held by nobody
            }
            $carried = $held->record->memberNumber();
            if ($carried === null || !$carried->equals($number)) {
                throw new PersonRecordIntegrityFailure("The person store returned, for member number '{$raw}', a record that does not carry it (fail closed).");
            }
            $origin = $held->record->importOrigin();
            $holdings[$raw] = $origin !== null && $origin->package === $package->id && in_array($origin->row, $rows, true)
                ? NumberHolding::OwnRecord
                : NumberHolding::OtherRecord;
        }

        return $holdings;
    }

    private static function validNumber(?string $raw): ?MemberNumber
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        try {
            return MemberNumber::fromString($raw);
        } catch (InvalidPersonValue) {
            return null;
        }
    }
}
