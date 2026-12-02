<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.1 (plan Rev 2.3 §C "Port AttestationReads", D-473): the two answers of Organisation's own port, in
 * Organisation language. Only the two listed reasons exist (`boundary-not-closed`, `basis-not-established`); any other
 * reason is the adapter's `AttestationAnswerUnexpected`, never an answer (S4P-7).
 */
final class AttestationReadsAnswersTest extends TestCase
{
    private static function part(string $resolution = 'res-1'): AttestedPart
    {
        return AttestedPart::of($resolution, 'p-1', 'pkg-001', 'sha256:a', 'snap-001', 'sha256:b', '2026-11-01', 'v1',
            CalendarDate::of(2026, 11, 20), CalendarDate::of(2026, 11, 21));
    }

    public function test_a_cited_part_is_found_not_found_or_unknown_with_a_listed_reason(): void
    {
        $part = self::part();
        $found = CitedPartAnswer::found($part);
        $this->assertSame([true, false, false, $part, null], [$found->isFound(), $found->isNotFound(), $found->isUnknown(), $found->part, $found->reason]);

        $notFound = CitedPartAnswer::notFound();
        $this->assertSame([false, true, false, null, null], [$notFound->isFound(), $notFound->isNotFound(), $notFound->isUnknown(), $notFound->part, $notFound->reason]);

        foreach (['boundary-not-closed', 'basis-not-established'] as $reason) {
            $unknown = CitedPartAnswer::unknown($reason);
            $this->assertSame([false, false, true, null, $reason], [$unknown->isFound(), $unknown->isNotFound(), $unknown->isUnknown(), $unknown->part, $unknown->reason]);
        }
    }

    public function test_a_cited_part_answer_refuses_an_unlisted_reason(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CitedPartAnswer::unknown('history-not-kept');
    }

    public function test_a_package_list_is_none_consistent_conflicting_or_unknown(): void
    {
        $none = PackageAttestationsList::none();
        $this->assertSame([true, false, false, false, [], null], [$none->isNone(), $none->isConsistent(), $none->isConflicting(), $none->isUnknown(), $none->attestations, $none->reason]);

        $items = [self::part('res-1'), self::part('res-2')];
        $consistent = PackageAttestationsList::consistent($items);
        $this->assertSame([false, true, false, false, $items], [$consistent->isNone(), $consistent->isConsistent(), $consistent->isConflicting(), $consistent->isUnknown(), $consistent->attestations]);

        $conflicting = PackageAttestationsList::conflicting($items);
        $this->assertSame([false, false, true, false, $items], [$conflicting->isNone(), $conflicting->isConsistent(), $conflicting->isConflicting(), $conflicting->isUnknown(), $conflicting->attestations]);

        $unknown = PackageAttestationsList::unknown('boundary-not-closed');
        $this->assertSame([false, false, false, true, [], 'boundary-not-closed'], [$unknown->isNone(), $unknown->isConsistent(), $unknown->isConflicting(), $unknown->isUnknown(), $unknown->attestations, $unknown->reason]);
    }

    public function test_a_package_list_refuses_an_unlisted_reason_an_empty_read_list_and_a_foreign_item(): void
    {
        foreach ([
            'unlisted reason' => static fn () => PackageAttestationsList::unknown('no-such-attestation'),
            'consistent without items' => static fn () => PackageAttestationsList::consistent([]),
            'conflicting without items' => static fn () => PackageAttestationsList::conflicting([]),
            'an item that is not an AttestedPart' => static fn () => PackageAttestationsList::consistent(['res-1']),
        ] as $case => $make) {
            try {
                $make();
                $this->fail("accepted: {$case}");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
