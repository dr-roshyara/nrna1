<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Infrastructure\Import\MembershipAttestedMembershipRecorder;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;

/**
 * S-5 Step 5, slice 5.2 (PBDIGIT-433; plan Rev 1.4.1 §G "Adapter against the real S-4 and Governance (5.2)"; D-494) on
 * the throwaway cluster only: the recorder port resolved through the container, S-4 resolved through the container on
 * the ROUTED organisation's ledger, C-2 by Governance's REAL check against an attestation seeded by the G6 fixture
 * (S5G-4 (a′): the organ through Governance's own command; a worked-out competence evaluation; confirmed through C-1).
 * - appended; an identical resend returns the ORIGINAL append (S5R-12); the same facts under another key are refused
 *   `membership_already_recorded`; the same key with another command is `idempotency_key_conflict` (S-4 checks the
 *   fingerprint the adapter computes);
 * - an authority refusal: `not_authorised` with Governance's own reason;
 * - nothing is caught: another organisation than the routed one, and a call inside a transaction, propagate.
 * Synthetic data only.
 */
final class MembershipAttestedMembershipRecorderPostgresTest extends AttestationReadsPostgresTestCase
{
    private const PACKAGE = 'synthetic-pilot-2026-11';
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';

    protected function setUp(): void
    {
        parent::setUp();
        $this->establishOrgan(self::A);
        // the attested part res-a/p-att: decided 2026-11-20, in effect from 2026-11-21
        $this->seedAttestation(self::A, 'res-a', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            self::content(self::PACKAGE, self::FP_P));
        $this->route(self::A);
    }

    private static function intent(string $key = 's5:8c2f5e4a-0f63-5d9c-9e5a-4f3d6b8c0a23', ?CalendarDate $recording = null,
        string $importer = 'importer-1'): RowIntent
    {
        return RowIntent::of('0123456789abcdef0123456789abcdef', '6a0f3c2e-8d41-5b7a-9c3e-2f1d4b6a8e01', '7b1e4d3f-9e52-5c8b-8d4f-3e2c5a7b9f12',
            CalendarDate::of(2020, 1, 15), CalendarDate::of(2027, 1, 14), $recording ?? CalendarDate::of(2026, 12, 3), 'res-a', 'p-att',
            self::PACKAGE, self::FP_P, 'snap-001', self::FP_V, '2026-11-01', $importer, $key,
            'record-attested:3333333333333333333333333333333333333333333333333333333333333333');
    }

    private function recorder(): AttestedMembershipRecorder
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(AttestedMembershipRecorder::class);
    }

    public function test_the_port_is_bound_to_the_membership_adapter(): void
    {
        self::assertInstanceOf(MembershipAttestedMembershipRecorder::class, $this->recorder());
    }

    public function test_an_attested_row_in_effect_is_appended_and_an_identical_resend_returns_the_original_append(): void
    {
        $first = $this->recorder()->record(self::org(self::A), self::intent());
        self::assertTrue($first->isAppended(), 'refused: ' . ($first->domainRefusal() ?? $first->applicationRefusal() . '/' . $first->authorityReason()));

        $resend = $this->recorder()->record(self::org(self::A), self::intent());
        self::assertTrue($resend->isAppended(), 'S5R-12: the identical resend returns the original Appended');

        $sameFactsOtherKey = $this->recorder()->record(self::org(self::A), self::intent('s5:another-key'));
        self::assertSame('membership_already_recorded', $sameFactsOtherKey->domainRefusal(), 'the fact exists exactly once');
    }

    public function test_the_same_key_with_another_command_is_an_idempotency_conflict(): void
    {
        self::assertTrue($this->recorder()->record(self::org(self::A), self::intent())->isAppended());

        $changed = $this->recorder()->record(self::org(self::A), self::intent(importer: 'importer-2'));

        self::assertSame('idempotency_key_conflict', $changed->applicationRefusal(), 'S-4 compares the fingerprint of the command the adapter built');
        self::assertNotSame($this->recorder()->fingerprintOf(self::org(self::A), self::intent()),
            $this->recorder()->fingerprintOf(self::org(self::A), self::intent(importer: 'importer-2')));
    }

    public function test_a_recording_date_before_the_part_is_in_effect_is_an_authority_refusal_with_governances_reason(): void
    {
        $answer = $this->recorder()->record(self::org(self::A), self::intent(recording: CalendarDate::of(2026, 11, 20)));

        self::assertFalse($answer->isAppended());
        self::assertSame(['not_authorised', 'part-not-yet-in-effect'], [$answer->applicationRefusal(), $answer->authorityReason()]);
    }

    public function test_another_organisation_than_the_routed_one_propagates(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);

        $this->recorder()->record(self::org(self::B), self::intent());
    }

    public function test_a_call_inside_a_transaction_propagates_governances_refusal(): void
    {
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $this->recorder()->record(self::org(self::A), self::intent());
            self::fail('S-4 must not run inside a transaction');
        } catch (\LogicException $e) {
            self::assertStringContainsString('transaction', $e->getMessage());
        } finally {
            $db->rollBack();
        }
    }
}
