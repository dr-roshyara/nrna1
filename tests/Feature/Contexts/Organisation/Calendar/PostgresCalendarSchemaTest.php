<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Infrastructure\Calendar\PostgresEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresOrganisationTimeZoneRepository;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 migration, I-3, I-4, I-6, §7 P2-3, P2-6; F-7, F-9): the DATABASE itself refuses what the
 * rules forbid, even for a direct SQL write that bypasses the repositories:
 * - time-zone settings and established existence are append-only (no UPDATE, no DELETE);
 * - settings are numbered 1, 2, 3 … per organisation with strictly increasing effective_from;
 * - the version moves only forward, by exactly one, and a history is never deleted;
 * - every row belongs to this database's own organisation (organisation_identity).
 */
final class PostgresCalendarSchemaTest extends OrganisationCalendarPostgresTestCase
{
    private const US = 1_768_046_400_000_000;   // 2026-01-10T12:00:00Z

    private function seedA(): void
    {
        (new PostgresOrganisationTimeZoneRepository($this->db(self::A)))->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
        (new PostgresEstablishedExistenceRepository($this->db(self::A)))->add(self::existence(self::A));
    }

    public function test_time_zone_settings_cannot_be_updated_or_deleted(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, "UPDATE org_calendar_time_zone_settings SET zone_id = 'Asia/Kathmandu'");
        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_time_zone_settings');
        self::assertSame('Europe/Berlin', $db->selectOne('SELECT zone_id FROM org_calendar_time_zone_settings WHERE seq = 1')->zone_id);
    }

    public function test_established_existence_cannot_be_updated_or_deleted(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, "UPDATE org_calendar_established_existence SET established_on = '1980-01-01'");
        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_established_existence');
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_established_existence')->n);
    }

    public function test_a_time_zone_history_cannot_be_deleted_and_its_version_moves_only_forward_by_one(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_time_zones');
        $this->assertRefusedByDatabase($db, 'UPDATE org_calendar_time_zones SET version = version + 2');
        $this->assertRefusedByDatabase($db, 'UPDATE org_calendar_time_zones SET version = version - 1');
        self::assertSame(1, (int) $db->selectOne('SELECT version FROM org_calendar_time_zones')->version);
    }

    public function test_a_duplicate_or_skipped_setting_number_is_refused(): void
    {
        $this->seedA();
        $db = $this->db(self::A);
        $insert = 'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->assertRefusedByDatabase($db, $insert, [self::A, 1, 'Asia/Kathmandu', self::US + 10, 'dup', 'actor', self::US + 5]);
        $this->assertRefusedByDatabase($db, $insert, [self::A, 3, 'Asia/Kathmandu', self::US + 10, 'gap', 'actor', self::US + 5]);
    }

    public function test_a_setting_that_does_not_take_effect_strictly_after_the_last_one_is_refused(): void
    {
        $this->seedA();
        $db = $this->db(self::A);
        $insert = 'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->assertRefusedByDatabase($db, $insert, [self::A, 2, 'Asia/Kathmandu', self::US, 'same instant', 'actor', self::US]);
        $this->assertRefusedByDatabase($db, $insert, [self::A, 2, 'Asia/Kathmandu', self::US - 1, 'earlier', 'actor', self::US - 1]);
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zone_settings')->n);
    }

    public function test_a_later_setting_needs_a_reason_and_cannot_take_effect_before_it_is_recorded(): void
    {
        $this->seedA();
        $db = $this->db(self::A);
        $insert = 'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->assertRefusedByDatabase($db, $insert, [self::A, 2, 'Asia/Kathmandu', self::US + 10, null, 'actor', self::US + 5]);
        $this->assertRefusedByDatabase($db, $insert, [self::A, 2, 'Asia/Kathmandu', self::US + 10, 'backdated', 'actor', self::US + 20]);
    }

    public function test_a_row_for_another_organisation_is_refused_in_every_calendar_table(): void
    {
        $db = $this->db(self::A);   // organisation A's own database

        $this->assertRefusedByDatabase($db, 'INSERT INTO org_calendar_time_zones (organisation_id, version) VALUES (?, 1)', [self::B]);
        $this->assertRefusedByDatabase(
            $db,
            "INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us) VALUES (?, '1990-05-17', 'existence-established', '[\"x\"]', '[]', 'actor', 1)",
            [self::B],
        );
        $this->assertRefusedByDatabase(
            $db,
            'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, 1, ?, 1, NULL, ?, 1)',
            [self::B, 'Europe/Berlin', 'actor'],
        );
    }

    public function test_existence_needs_supporting_evidence_and_a_valid_basis(): void
    {
        $db = $this->db(self::A);
        $sql = 'INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->assertRefusedByDatabase($db, $sql, [self::A, '1990-05-17', 'existence-established', '[]', '[]', 'actor', 1]);
        $this->assertRefusedByDatabase($db, $sql, [self::A, '1990-05-17', 'joined-publicdigit', '["x"]', '[]', 'actor', 1]);
    }
}
