<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Membership\Application\Organisational\Appended;
use App\Contexts\Membership\Application\Organisational\ApplicationRefusal;
use App\Contexts\Membership\Application\Organisational\CommandOutcome;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembership;
use App\Contexts\Membership\Domain\Organisational\AttestedCitation;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Organisation\Application\Import\Ports\RecorderAnswer;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Infrastructure\Import\MembershipAttestedMembershipRecorder;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Container\Container;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 5, slice 5.2 (PBDIGIT-433; plan Rev 1.4.1 §C.4, §G "Adapter"; D-494): the Organisation recorder adapter
 * over Membership's S-4 — the command it builds, the day conversion, the fingerprint (with the organisation, D-494 (1))
 * and the exhaustive translation of S-4's `CommandOutcome` into Organisation's own `RecorderAnswer`.
 * The call to S-4 itself (append, identical resend, authority refusal) is proven on PostgreSQL
 * (MembershipAttestedMembershipRecorderPostgresTest). Synthetic data only.
 */
final class MembershipAttestedMembershipRecorderTest extends TestCase
{
    private const ORG = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const OTHER_ORG = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const RECORDER = 'record-attested:3333333333333333333333333333333333333333333333333333333333333333';

    /** The test's own oracle for a Membership day (days since 1970-01-01): the offset is written out here on purpose. */
    private static function membershipDay(int $y, int $m, int $d): int
    {
        return GovernanceDays::dayOf($y, $m, $d) - 719162;
    }

    private static function recorder(): MembershipAttestedMembershipRecorder
    {
        return new MembershipAttestedMembershipRecorder(new Container());
    }

    /** @param array<string, mixed> $overrides */
    private static function intent(array $overrides = []): RowIntent
    {
        $fields = array_replace([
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
        ], $overrides);

        return RowIntent::of(...array_values($fields));
    }

    // ---- the command ------------------------------------------------------------------------------------------------

    public function test_the_command_carries_the_intent_byte_for_byte_with_membership_days(): void
    {
        $command = self::recorder()->command(TenantId::fromString(self::ORG), self::intent());

        self::assertSame(self::ORG, $command->tenantId);
        self::assertSame(['0123456789abcdef0123456789abcdef', '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01', '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12'],
            [$command->personRef, $command->memberIdIfNew, $command->factId]);
        self::assertSame([self::membershipDay(2020, 1, 15), self::membershipDay(2026, 12, 3), self::membershipDay(2027, 1, 14)],
            [$command->effectiveAt, $command->recordingDate, $command->initialTermUntil]);
        self::assertFalse($command->initialTermUnlimited);
        self::assertNull($command->note);
        self::assertSame(['importer-1', 's5:8c2f5e4a-0f63-5d9c-9e5a-4f3d6b8c0a23'], [$command->importer, $command->idempotencyKey]);
        self::assertEquals(AttestedCitation::of('res-a', 'p-att', 'synthetic-pilot-2026-11', self::FP_P, 'snap-001', self::FP_V,
            self::membershipDay(2026, 11, 1)), $command->citation);
    }

    public function test_no_term_recorded_stays_null(): void
    {
        self::assertNull(self::recorder()->command(TenantId::fromString(self::ORG), self::intent(['initialTermUntil' => null]))->initialTermUntil);
    }

    /** @return iterable<string, array{int, int, int}> */
    public static function days(): iterable
    {
        yield '1969-12-31' => [1969, 12, 31];
        yield '1970-01-01' => [1970, 1, 1];
        yield '2000-02-29' => [2000, 2, 29];
        yield '2026-11-30' => [2026, 11, 30];
    }

    #[DataProvider('days')]
    public function test_every_date_converts_to_the_membership_day_and_back(int $y, int $m, int $d): void
    {
        $date = CalendarDate::of($y, $m, $d);
        $iso = sprintf('%04d-%02d-%02d', $y, $m, $d);
        $command = self::recorder()->command(TenantId::fromString(self::ORG), self::intent([
            'effectiveAt' => $date, 'initialTermUntil' => $date, 'recordingDate' => $date, 'referenceDate' => $iso]));

        $expected = self::membershipDay($y, $m, $d);
        self::assertSame([$expected, $expected, $expected, $expected],
            [$command->effectiveAt, $command->initialTermUntil, $command->recordingDate, $command->citation->registerReferenceDate]);
        self::assertSame([$y, $m, $d], GovernanceDays::dateOf($expected + 719162), 'the round trip');
    }

    // ---- the fingerprint (D-494 (1): with the organisation) ------------------------------------------------------------

    public function test_the_fingerprint_is_s4s_own_fingerprint_of_the_command(): void
    {
        $organisation = TenantId::fromString(self::ORG);
        $independent = new RecordAttestedMembership(self::ORG, '0123456789abcdef0123456789abcdef', '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01',
            '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12', self::membershipDay(2020, 1, 15), self::membershipDay(2026, 12, 3),
            self::membershipDay(2027, 1, 14), false,
            AttestedCitation::of('res-a', 'p-att', 'synthetic-pilot-2026-11', self::FP_P, 'snap-001', self::FP_V, self::membershipDay(2026, 11, 1)),
            'importer-1', null, 'any-key');

        $fingerprint = self::recorder()->fingerprintOf($organisation, self::intent());

        self::assertSame($independent->fingerprint(), $fingerprint);
        self::assertMatchesRegularExpression('/^record-attested:[0-9a-f]{64}$/D', $fingerprint);
    }

    public function test_the_fingerprint_is_stable_and_changes_with_the_recording_date_the_importer_and_the_organisation(): void
    {
        $r = self::recorder();
        $org = TenantId::fromString(self::ORG);
        $base = $r->fingerprintOf($org, self::intent());

        self::assertSame($base, $r->fingerprintOf($org, self::intent()), 'identical intent, identical fingerprint');
        self::assertSame($base, $r->fingerprintOf($org, self::intent(['idempotencyKey' => 's5:other'])), 'S-4 excludes the key');
        self::assertNotSame($base, $r->fingerprintOf($org, self::intent(['recordingDate' => CalendarDate::of(2026, 12, 4)])));
        self::assertNotSame($base, $r->fingerprintOf($org, self::intent(['importer' => 'importer-2'])));
        self::assertNotSame($base, $r->fingerprintOf(TenantId::fromString(self::OTHER_ORG), self::intent()));
    }

    // ---- the translation, exhaustive ---------------------------------------------------------------------------------

    public function test_an_appended_outcome_is_an_appended_answer(): void
    {
        $answer = MembershipAttestedMembershipRecorder::answerFrom(CommandOutcome::ofAppended(new Appended(
            MemberId::fromString('6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01'), FactId::fromString('7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12'), 1, Instant::of(1))));

        self::assertTrue($answer->isAppended());
        self::assertSame([null, null, null], [$answer->domainRefusal(), $answer->applicationRefusal(), $answer->authorityReason()]);
    }

    public function test_every_domain_refusal_is_carried_as_its_own_string(): void
    {
        self::assertCount(49, RefusalReason::cases(), 'S-4\'s domain refusals: a new case must be looked at here');
        foreach (RefusalReason::cases() as $reason) {
            $answer = MembershipAttestedMembershipRecorder::answerFrom(CommandOutcome::refusedByDomain($reason));
            self::assertFalse($answer->isAppended());
            self::assertSame([$reason->value, null, null], [$answer->domainRefusal(), $answer->applicationRefusal(), $answer->authorityReason()], $reason->name);
        }
    }

    public function test_every_application_refusal_is_carried_with_the_authoritys_reason_unchanged(): void
    {
        self::assertCount(9, ApplicationRefusal::cases(), 'S-4\'s application refusals: a new case must be looked at here');
        foreach (ApplicationRefusal::cases() as $reason) {
            foreach ([null, 'boundary-not-closed', 'part-not-yet-in-effect'] as $authority) {
                $answer = MembershipAttestedMembershipRecorder::answerFrom(CommandOutcome::refused($reason, $authority));
                self::assertFalse($answer->isAppended());
                self::assertSame([null, $reason->value, $authority],
                    [$answer->domainRefusal(), $answer->applicationRefusal(), $answer->authorityReason()], $reason->name);
            }
        }
    }

    // ---- RecorderAnswer --------------------------------------------------------------------------------------------

    public function test_a_recorder_answer_names_its_refusal_without_blanks(): void
    {
        foreach ([static fn () => RecorderAnswer::refusedByDomain(''), static fn () => RecorderAnswer::refused(' ', null),
            static fn () => RecorderAnswer::refused('not_authorised', '')] as $make) {
            try {
                $make();
                self::fail('a blank refusal string must be refused');
            } catch (\InvalidArgumentException) {
            }
        }
        self::assertTrue(RecorderAnswer::appended()->isAppended());
    }
}
