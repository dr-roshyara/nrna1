<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Infrastructure\Calendar\PostgresEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\PostgresOrganisationTimeZoneRepository;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 migration, I-3, I-4, I-6, §7 P2-3, P2-6; F-7, F-9; review P2-1, P2-2): the DATABASE
 * itself refuses what the rules forbid, even for a direct SQL write that bypasses the repositories — and each test
 * names the exact rule that refuses (SQLSTATE and message), so it cannot pass because another rule happened to refuse:
 * - time-zone settings and established existence are append-only: no UPDATE, DELETE or TRUNCATE (P0001);
 * - a time-zone history is never deleted or truncated, and its version only moves forward by one (P0001);
 * - settings are numbered 1, 2, 3 … per organisation (trigger, P0001) and the number is unique (primary key, 23505);
 * - each later setting takes effect strictly after the previous one (trigger), with a reason and no earlier than it is
 *   recorded (checks, 23514);
 * - every row belongs to this database's own organisation (organisation_identity, 23503).
 *
 * Not enforced by the database (by design, recorded in the migration and guide; review P2-3): that the version equals
 * the number of settings. The repository keeps them in step, and `find()` fails closed on a history it cannot rebuild.
 */
final class PostgresCalendarSchemaTest extends OrganisationCalendarPostgresTestCase
{
    private const US = 1_768_046_400_000_000;   // 2026-01-10T12:00:00Z
    private const INSERT_SETTING = 'INSERT INTO org_calendar_time_zone_settings (organisation_id, seq, zone_id, effective_from_us, reason, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

    private function seedA(): void
    {
        (new PostgresOrganisationTimeZoneRepository($this->db(self::A)))->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
        (new PostgresEstablishedExistenceRepository($this->db(self::A)))->add(self::existence(self::A));
    }

    public function test_time_zone_settings_cannot_be_updated_or_deleted(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, "UPDATE org_calendar_time_zone_settings SET zone_id = 'Asia/Kathmandu'", [], 'P0001', 'never changed or deleted');
        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_time_zone_settings', [], 'P0001', 'never changed or deleted');
        self::assertSame('Europe/Berlin', $db->selectOne('SELECT zone_id FROM org_calendar_time_zone_settings WHERE seq = 1')->zone_id);
    }

    public function test_established_existence_cannot_be_updated_or_deleted(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, "UPDATE org_calendar_established_existence SET established_on = '1980-01-01'", [], 'P0001', 'never changed or deleted');
        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_established_existence', [], 'P0001', 'never changed or deleted');
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_established_existence')->n);
    }

    /** Review P2-1: TRUNCATE bypasses row triggers; statement-level triggers refuse it on every calendar table. */
    public function test_no_calendar_table_can_be_truncated(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, 'TRUNCATE org_calendar_time_zone_settings', [], 'P0001', 'never changed or deleted');
        $this->assertRefusedByDatabase($db, 'TRUNCATE org_calendar_time_zones CASCADE', [], 'P0001', 'never changed or deleted');
        $this->assertRefusedByDatabase($db, 'TRUNCATE org_calendar_established_existence', [], 'P0001', 'never changed or deleted');

        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zone_settings')->n);
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_established_existence')->n);
    }

    /** Review P2-2: on a history head WITHOUT settings, so no foreign key can be the rule that refuses. */
    public function test_a_time_zone_history_cannot_be_deleted(): void
    {
        $db = $this->db(self::A);
        $db->insert('INSERT INTO org_calendar_time_zones (organisation_id, version) VALUES (?, 1)', [self::A]);

        $this->assertRefusedByDatabase($db, 'DELETE FROM org_calendar_time_zones', [], 'P0001', 'never changed or deleted');
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zones')->n);
    }

    public function test_the_version_moves_only_forward_by_one(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, 'UPDATE org_calendar_time_zones SET version = version + 2', [], 'P0001', 'forward by exactly one');
        $this->assertRefusedByDatabase($db, 'UPDATE org_calendar_time_zones SET version = version - 1', [], 'P0001', 'forward by exactly one');
        $this->assertRefusedByDatabase($db, 'UPDATE org_calendar_time_zones SET organisation_id = organisation_id', [], 'P0001', 'forward by exactly one');
        self::assertSame(1, (int) $db->selectOne('SELECT version FROM org_calendar_time_zones')->version);
    }

    public function test_a_skipped_or_repeated_setting_number_is_refused_by_the_numbering_trigger(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 1, 'Asia/Kathmandu', self::US + 10, 'dup', 'actor', self::US + 5], 'P0001', 'without gaps');
        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 3, 'Asia/Kathmandu', self::US + 10, 'gap', 'actor', self::US + 5], 'P0001', 'without gaps');
    }

    /**
     * Review P2-2: the (organisation_id, seq) primary key is what makes parallel inserts safe, so it is proven on its own:
     * with the triggers switched off for this session (`session_replication_role = replica`, the isolated cluster's
     * superuser), a repeated number is still refused, by the key.
     */
    public function test_the_setting_number_is_unique_by_the_primary_key_itself(): void
    {
        $this->seedA();
        $db = $this->db(self::A);
        self::assertSame(
            'PRIMARY KEY (organisation_id, seq)',
            $db->selectOne("SELECT pg_get_constraintdef(oid) AS d FROM pg_constraint WHERE conrelid = 'org_calendar_time_zone_settings'::regclass AND contype = 'p'")->d,
        );

        $db->statement('SET session_replication_role = replica');
        try {
            // a row that is otherwise a valid FIRST setting (no reason, effective when recorded): only the key can refuse it
            $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 1, 'Asia/Kathmandu', self::US + 10, null, 'actor', self::US + 10], '23505');
        } finally {
            $db->statement('SET session_replication_role = origin');
        }
    }

    public function test_a_setting_that_does_not_take_effect_strictly_after_the_last_one_is_refused(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 2, 'Asia/Kathmandu', self::US, 'same instant', 'actor', self::US], 'P0001', 'strictly after');
        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 2, 'Asia/Kathmandu', self::US - 1, 'earlier', 'actor', self::US - 1], 'P0001', 'strictly after');
        self::assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM org_calendar_time_zone_settings')->n);
    }

    public function test_a_later_setting_needs_a_reason_and_cannot_take_effect_before_it_is_recorded(): void
    {
        $this->seedA();
        $db = $this->db(self::A);

        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 2, 'Asia/Kathmandu', self::US + 10, null, 'actor', self::US + 5], '23514');
        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::A, 2, 'Asia/Kathmandu', self::US + 10, 'backdated', 'actor', self::US + 20], '23514');
    }

    public function test_a_row_for_another_organisation_is_refused_in_every_calendar_table(): void
    {
        $db = $this->db(self::A);   // organisation A's own database

        $this->assertRefusedByDatabase($db, 'INSERT INTO org_calendar_time_zones (organisation_id, version) VALUES (?, 1)', [self::B], '23503');
        $this->assertRefusedByDatabase(
            $db,
            "INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us) VALUES (?, '1990-05-17', 'existence-established', '[\"x\"]', '[]', 'actor', 1)",
            [self::B],
            '23503',
        );
        $this->assertRefusedByDatabase($db, self::INSERT_SETTING, [self::B, 1, 'Europe/Berlin', 1, null, 'actor', 1], '23503');
    }

    public function test_existence_needs_supporting_evidence_and_a_valid_basis(): void
    {
        $db = $this->db(self::A);
        $sql = 'INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us) VALUES (?, ?, ?, ?, ?, ?, ?)';

        $this->assertRefusedByDatabase($db, $sql, [self::A, '1990-05-17', 'existence-established', '[]', '[]', 'actor', 1], '23514');
        $this->assertRefusedByDatabase($db, $sql, [self::A, '1990-05-17', 'joined-publicdigit', '["x"]', '[]', 'actor', 1], '23514');
    }
}
