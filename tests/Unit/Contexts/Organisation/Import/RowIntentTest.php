<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.3; D-491): the write-ahead intent — the full S-4 command in
 * Organisation's language, frozen once. It carries values byte for byte and checks their FORM only (as S-4's
 * `AttestedCitation` does); it decides no business rule. `initialTermUnlimited` is always false (S-4 refuses it, T-5).
 */
final class RowIntentTest extends TestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const RECORDER = 'record-attested:3333333333333333333333333333333333333333333333333333333333333333';

    /** @return array<string, mixed> */
    private static function fields(): array
    {
        return [
            'personRef' => '0123456789abcdef0123456789abcdef',
            'memberIdIfNew' => '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01',
            'factId' => '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12',
            'effectiveAt' => CalendarDate::of(2020, 1, 15),
            'initialTermUntil' => CalendarDate::of(2027, 1, 14),
            'recordingDate' => CalendarDate::of(2026, 12, 3),
            'resolutionRef' => 'res-a',
            'partRef' => 'p-att',
            'package' => 'synthetic-pilot-2026-11',
            'packageFingerprint' => self::FP_P,
            'snapshot' => 'snap-001',
            'snapshotFingerprint' => self::FP_V,
            'referenceDate' => '2026-11-01',
            'importer' => 'importer-1',
            'idempotencyKey' => 's5:8c2f5e4a-0f63-5d9c-9e5a-4f3d6b8c0a23',
            'recorderFingerprint' => self::RECORDER,
        ];
    }

    /** @param array<string, mixed> $overrides */
    private static function intent(array $overrides = []): RowIntent
    {
        return RowIntent::of(...array_values(array_replace(self::fields(), $overrides)));
    }

    public function test_it_carries_every_field_byte_for_byte(): void
    {
        $i = self::intent();

        self::assertSame(['0123456789abcdef0123456789abcdef', '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01', '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12'],
            [$i->personRef, $i->memberIdIfNew, $i->factId]);
        self::assertTrue($i->effectiveAt->equals(CalendarDate::of(2020, 1, 15)));
        self::assertTrue($i->initialTermUntil?->equals(CalendarDate::of(2027, 1, 14)) ?? false);
        self::assertTrue($i->recordingDate->equals(CalendarDate::of(2026, 12, 3)));
        self::assertSame(['res-a', 'p-att', 'synthetic-pilot-2026-11', self::FP_P, 'snap-001', self::FP_V, '2026-11-01'],
            [$i->resolutionRef, $i->partRef, $i->package, $i->packageFingerprint, $i->snapshot, $i->snapshotFingerprint, $i->referenceDate]);
        self::assertSame(['importer-1', 's5:8c2f5e4a-0f63-5d9c-9e5a-4f3d6b8c0a23', self::RECORDER],
            [$i->importer, $i->idempotencyKey, $i->recorderFingerprint]);
        self::assertFalse($i->initialTermUnlimited());
        self::assertNull($i->note());
    }

    public function test_no_term_recorded_is_a_null_term_end(): void
    {
        self::assertNull(self::intent(['initialTermUntil' => null])->initialTermUntil);
    }

    /** @return array<string, array{string, string}> */
    public static function blankOrPadded(): array
    {
        $cases = [];
        foreach (['personRef', 'memberIdIfNew', 'factId', 'resolutionRef', 'partRef', 'package', 'snapshot', 'importer', 'idempotencyKey'] as $field) {
            $cases["{$field} empty"] = [$field, ''];
            $cases["{$field} padded"] = [$field, ' x '];
        }

        return $cases;
    }

    #[DataProvider('blankOrPadded')]
    public function test_a_blank_or_padded_reference_is_refused(string $field, string $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::intent([$field => $value]);
    }

    /** @return array<string, array{string, string}> */
    public static function badFingerprints(): array
    {
        return [
            'package, no prefix' => ['packageFingerprint', str_repeat('1', 64)],
            'package, upper hex' => ['packageFingerprint', 'sha256:' . str_repeat('A', 64)],
            'package, short' => ['packageFingerprint', 'sha256:' . str_repeat('1', 63)],
            'snapshot, trailing newline' => ['snapshotFingerprint', self::FP_V . "\n"],
            'recorder, sha256 prefix' => ['recorderFingerprint', self::FP_P],
            'recorder, no hex' => ['recorderFingerprint', 'record-attested:'],
            'recorder, upper label' => ['recorderFingerprint', 'Record-Attested:' . str_repeat('3', 64)],
        ];
    }

    #[DataProvider('badFingerprints')]
    public function test_a_malformed_fingerprint_is_refused(string $field, string $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::intent([$field => $value]);
    }

    /** @return array<string, array{string}> */
    public static function badReferenceDates(): array
    {
        return ['not a date' => ['yesterday'], 'impossible day' => ['2026-02-30'], 'not ISO' => ['01.11.2026'], 'empty' => ['']];
    }

    #[DataProvider('badReferenceDates')]
    public function test_a_reference_date_that_is_not_an_iso_calendar_date_is_refused(string $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::intent(['referenceDate' => $value]);
    }
}
