<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\People;

use App\Contexts\Organisation\Infrastructure\People\PostgresPersonRecordRepository;

/**
 * S-3 (plan Rev 2 §5.5; D-413; S3P-4, S3P-7; GB4-4 pattern): the invariants hold IN THE DATABASE, against direct SQL
 * that bypasses the repository — each refusal asserted by its exact SQLSTATE and the rule that fired.
 */
final class PostgresPersonRecordSchemaTest extends PeoplePostgresTestCase
{
    private const INSERT = "INSERT INTO org_person_records (organisation_id, entry, recording_key, version) VALUES (?, ?, ?, 1)";

    protected function setUp(): void
    {
        parent::setUp();
        $store = new PostgresPersonRecordRepository($this->db(self::A));
        $store->save(self::person(self::A, 'person:1', 'key-1', '007', 'p1@example.test', 'pkg-001', 'row-1'), null);
        $store->save(self::person(self::A, 'person:2', 'key-2'), null);
    }

    /** D-413: a member number belongs to at most one record, for all time — in the database itself. */
    public function test_a_number_is_never_held_by_another_record_d413(): void
    {
        $this->assertRefusedByDatabase($this->db(self::A), "INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, '007', 'person:2')",
            [self::A], '23505', 'org_member_numbers_number_pk');
    }

    public function test_a_number_row_is_never_updated_deleted_or_truncated_d413_s3p7(): void
    {
        $db = $this->db(self::A);
        $this->assertRefusedByDatabase($db, "UPDATE org_member_numbers SET entry = 'person:2' WHERE member_number = '007'", [], 'P0001', 'never changed or removed');
        $this->assertRefusedByDatabase($db, "DELETE FROM org_member_numbers WHERE member_number = '007'", [], 'P0001', 'never changed or removed');
        $this->assertRefusedByDatabase($db, 'TRUNCATE org_member_numbers CASCADE', [], 'P0001', 'never changed or removed');
    }

    /** S3P-4: at most one number per record, and only for a record that exists. */
    public function test_one_number_per_record_and_only_for_an_existing_record_s3p4(): void
    {
        $db = $this->db(self::A);
        $this->assertRefusedByDatabase($db, "INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, '008', 'person:1')",
            [self::A], '23505', 'org_member_numbers_one_per_record');
        $this->assertRefusedByDatabase($db, "INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, '009', 'person:none')",
            [self::A], '23503', 'org_member_numbers_record_fk');
    }

    /** S3P-7: a record is never deleted or truncated; its identity never changes; R is set once. */
    public function test_a_record_is_never_deleted_and_its_identity_and_reference_never_change_s3p7(): void
    {
        $db = $this->db(self::A);
        $this->assertRefusedByDatabase($db, "DELETE FROM org_person_records WHERE entry = 'person:2'", [], 'P0001', 'never deleted');
        $this->assertRefusedByDatabase($db, 'TRUNCATE org_person_records CASCADE', [], 'P0001', 'never deleted');
        $this->assertRefusedByDatabase($db, "UPDATE org_person_records SET entry = 'person:x' WHERE entry = 'person:2'", [], 'P0001', 'identity never changes');
        $this->assertRefusedByDatabase($db, "UPDATE org_person_records SET recording_key = 'other' WHERE entry = 'person:2'", [], 'P0001', 'identity never changes');
        $this->assertRefusedByDatabase($db, "UPDATE org_person_records SET import_row = 'row-9' WHERE entry = 'person:1'", [], 'P0001', 'identity never changes');
        $db->update("UPDATE org_person_records SET person_ref = ?, version = version + 1 WHERE entry = 'person:2'", [str_repeat('a1', 16)]);
        $this->assertRefusedByDatabase($db, "UPDATE org_person_records SET person_ref = ?, version = version + 1 WHERE entry = 'person:2'",
            [str_repeat('b2', 16)], 'P0001', 'set once');
        $this->assertRefusedByDatabase($db, "UPDATE org_person_records SET version = version + 2 WHERE entry = 'person:2'", [], 'P0001', 'version moves forward by exactly one');
    }

    /** S3P-4, Q-S3-11, Q-S3-4: the record's own CHECKs. */
    public function test_the_records_own_checks(): void
    {
        $db = $this->db(self::A);
        $this->assertRefusedByDatabase($db, "INSERT INTO org_person_records (organisation_id, entry, recording_key, import_package, version) VALUES (?, 'person:3', 'key-3', 'pkg-001', 1)",
            [self::A], '23514', 'org_person_records_origin_pair');
        $this->assertRefusedByDatabase($db, "INSERT INTO org_person_records (organisation_id, entry, recording_key, contact_email, contact_set_by, version) VALUES (?, 'founding:registrar', 'k-r', 'r@example.test', 'record-person', 1)",
            [self::A], '23514', 'org_person_records_registrar_no_contact');
        $this->assertRefusedByDatabase($db, "INSERT INTO org_person_records (organisation_id, entry, recording_key, person_ref, version) VALUES (?, 'person:4', 'key-4', 'NOT-HEX', 1)",
            [self::A], '23514', 'org_person_records_person_ref_shape');
        $this->assertRefusedByDatabase($db, "INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, 'a b', 'person:2')",
            [self::A], '23514', 'org_member_numbers_shape');
    }

    /** GB4-4 pattern: this database cannot hold another organisation's person rows at all. */
    public function test_the_schema_refuses_another_organisations_rows(): void
    {
        $this->assertRefusedByDatabase($this->db(self::A), self::INSERT, [self::B, 'person:b', 'key-b'], '23503', 'org_person_records_organisation_fk');
    }
}
