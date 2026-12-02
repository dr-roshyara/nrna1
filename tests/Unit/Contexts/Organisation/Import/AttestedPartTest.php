<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.1 (PBDIGIT-433; plan Rev 2.3 §C, D-473): `AttestedPart` is Organisation's own value for one
 * attested part as Governance published it — the citation, the six attested fields and the decision / effective dates
 * as Organisation calendar dates. It carries the values unchanged; comparing them is the pre-checks' job (slice 4.2).
 */
final class AttestedPartTest extends TestCase
{
    public function test_it_carries_the_citation_the_six_fields_and_both_dates_unchanged(): void
    {
        $part = AttestedPart::of('res-1', 'p-1', 'pkg-001', 'sha256:' . str_repeat('1', 64), 'snap-001', 'sha256:' . str_repeat('2', 64),
            '2026-11-01', 'v1', CalendarDate::of(2026, 11, 20), CalendarDate::of(2026, 11, 21));

        $this->assertSame(['res-1', 'p-1'], [$part->resolutionRef, $part->partRef]);
        $this->assertSame(['pkg-001', 'sha256:' . str_repeat('1', 64), 'snap-001', 'sha256:' . str_repeat('2', 64), '2026-11-01', 'v1'],
            [$part->package, $part->packageFingerprint, $part->snapshot, $part->snapshotFingerprint, $part->referenceDate, $part->validationVersion]);
        $this->assertTrue($part->decisionDate->equals(CalendarDate::of(2026, 11, 20)));
        $this->assertTrue($part->effectiveDate->equals(CalendarDate::of(2026, 11, 21)));
    }

    public function test_it_normalises_nothing(): void
    {
        $part = AttestedPart::of(' res ', 'P-1', 'PKG', 'SHA256:X', ' snap', 'fp ', '2026-1-1', ' v1 ', CalendarDate::of(1, 1, 1), CalendarDate::of(9999, 12, 31));

        $this->assertSame([' res ', 'P-1', 'PKG', 'SHA256:X', ' snap', 'fp ', '2026-1-1', ' v1 '],
            [$part->resolutionRef, $part->partRef, $part->package, $part->packageFingerprint, $part->snapshot, $part->snapshotFingerprint,
                $part->referenceDate, $part->validationVersion], 'values are carried byte for byte; the pre-checks compare them exactly');
    }
}
