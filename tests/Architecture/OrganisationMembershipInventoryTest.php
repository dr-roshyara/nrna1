<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-445 K-4a.2 — the INV-K evidence (plan Rev 2.2 §5 "INV-K evidence" (i)–(vii); MEM-12 §7.3 :183, :187;
 * D-490: Organisation owns INV-K, establishing and preserving it; D-536 Q-1 (a)).
 *
 * INV-K: for every organisation O and every Membership holder H of O, an Organisation person record of O carries H's
 * person reference R. K-4a's audience lists Organisation's R (`referencesCarried`) and asks Membership about them, so
 * the audience is complete only while INV-K holds. No enumeration exists to verify it afterwards, so it is shown BY
 * CONSTRUCTION: every path that creates a holder, and every path that could remove R, is pinned to today's exact set.
 * **A change to any set fails this test and is a stop condition for K-4 (§9): it is re-examined, never re-pinned
 * silently.** Detection rules are static and textual (stated per rule).
 *
 * Known limits (stated, not tested): a handler named only in a string; operational SQL outside the repository; a
 * migration that drops or bypasses the triggers; a non-routed binding; files outside the scanned roots (`app/`,
 * `database/`, `routes/`, `scripts/` — not `config/`, `bootstrap/`, `bin/`, `resources/` or the repository root;
 * none names either table today; K-4a.2b, K42R-8). "R first" (S-5 obtains R before it records the
 * membership) is not provable by inventory: it rests on S-5's tests (ImportRowExecutorTest, ImportRecoveryPostgresTest).
 */
final class OrganisationMembershipInventoryTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    /** @param list<string> $dirs @return array<string, string> relative path => contents */
    private static function files(array $dirs, ?string $extension = '.php'): array
    {
        $out = [];
        foreach ($dirs as $dir) {
            $base = self::root() . '/' . $dir;
            if (!is_dir($base)) {
                continue;
            }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS)) as $f) {
                if ($f->isFile() && ($extension === null || str_ends_with($f->getFilename(), $extension))) {
                    $out[substr($f->getPathname(), strlen(self::root()) + 1)] = (string) file_get_contents($f->getPathname());
                }
            }
        }
        ksort($out);

        return $out;
    }

    /** @param array<string, string> $files @return list<string> */
    private static function matching(array $files, \Closure $rule): array
    {
        return array_values(array_keys(array_filter($files, $rule, ARRAY_FILTER_USE_BOTH)));   // the rule gets (contents, path)
    }

    /** (i) Creation: files in app/ that name MemberRepositoryPort AND contain "->create(". */
    public function test_inv_k_i_the_only_paths_that_create_a_holder(): void
    {
        $this->assertSame([
            'app/Contexts/Membership/Application/Organisational/AdmitMemberHandler.php',              // no caller (PBDIGIT-402 must state INV-K)
            'app/Contexts/Membership/Application/Organisational/RecordAttestedMembershipHandler.php', // S-4, called only by S-5 (R first)
            'app/Contexts/Membership/Infrastructure/Organisational/RoutedMemberRepository.php',       // delegates
        ], self::matching(self::files(['app']), static fn (string $c): bool => str_contains($c, 'MemberRepositoryPort') && str_contains($c, '->create(')));
    }

    /** (ii) Callers: files in app/ that name either holder-creating handler, other than the handlers themselves. */
    public function test_inv_k_ii_the_only_callers_of_the_holder_creating_handlers(): void
    {
        $this->assertSame([
            'app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php',            // a binding
            'app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php',  // S-5's recorder: R first
        ], self::matching(self::files(['app']), static fn (string $c, string $f): bool => preg_match('/\b(RecordAttestedMembershipHandler|AdmitMemberHandler)\b/', $c) === 1
            && !str_ends_with($f, '/RecordAttestedMembershipHandler.php') && !str_ends_with($f, '/AdmitMemberHandler.php')));
    }

    /** (iii) Every file naming the holder table, in app/, database/, routes/ and scripts/ (any extension): "names", not "writes". */
    public function test_inv_k_iii_every_file_naming_the_holder_table(): void
    {
        $this->assertSame([
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_14_300100_create_org_membership_ledger.php',
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_14_300300_create_ledger_readiness_function.php',
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_15_300700_create_org_membership_scheduled_resignations.php',
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_16_300900_create_org_membership_push_receipts.php',
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_16_301000_hold_future_governance_parts.php',
            'app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/2026_11_17_301100_add_grouped_renewal_receipts.php',
            'app/Contexts/Membership/Infrastructure/Organisational/PostgresMemberRepository.php',
            'app/Contexts/Membership/Infrastructure/Organisational/PostgresScheduledResignationStore.php',
            'database/migrations/2026_10_09_100000_create_org_membership_tables.php',
            'database/migrations/2026_11_15_360000_create_org_membership_scheduled_resignations.php',
            'database/migrations/2026_11_16_390000_create_org_membership_push_receipts.php',
            'database/migrations/2026_11_16_410000_hold_future_governance_parts.php',
            'database/migrations/2026_11_17_420000_add_grouped_renewal_receipts.php',
        ], self::matching(self::files(['app', 'database', 'routes', 'scripts'], null), static fn (string $c): bool => preg_match('/\borg_memberships\b/', $c) === 1));
    }

    /** (iv) Preservation: the files naming the person-record table, in app/, database/, routes/ and scripts/. */
    public function test_inv_k_iv_only_the_migration_and_the_store_name_the_person_record_table(): void
    {
        $this->assertSame([
            'app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php',
            'app/Contexts/Organisation/Infrastructure/People/PostgresPersonRecordRepository.php',
        ], self::matching(self::files(['app', 'database', 'routes', 'scripts'], null), static fn (string $c): bool => preg_match('/\borg_person_records\b/', $c) === 1));
    }

    /** (v) Preservation: no method removes, erases, merges or detaches a record or its R. */
    public function test_inv_k_v_no_method_can_remove_a_record_or_its_reference(): void
    {
        $names = static function (string $class): array {
            $m = array_map(static fn (\ReflectionMethod $x): string => $x->getName(), (new \ReflectionClass($class))->getMethods());
            sort($m);

            return $m;
        };

        $this->assertSame(['__construct', 'adoptFoundingRegistrar', 'assignMemberNumber', 'attachPersonRef', 'contactEmail', 'contactSource', 'entry',
            'importOrigin', 'memberNumber', 'name', 'organisation', 'personRef', 'reconstitute', 'record', 'recordingKey', 'setContactEmail'], $names(PersonRecord::class));
        $this->assertSame(['find', 'findByImportOrigin', 'findByMemberNumber', 'findByRecordingKey', 'findByReference', 'referencesCarried', 'save'],
            $names(PersonRecordRepository::class));
        foreach ([...$names(PersonRecord::class), ...$names(PersonRecordRepository::class)] as $method) {
            $this->assertDoesNotMatchRegularExpression('/delete|erase|forget|merge|detach|anonymi[sz]e|remove/i', $method);
        }
    }

    /** (vi) Preservation, in the database: R unique, no delete, no truncate, R set once. */
    public function test_inv_k_vi_the_database_keeps_every_record_and_its_reference(): void
    {
        $migration = (string) file_get_contents(self::root() . '/app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php');

        foreach ([
            'CONSTRAINT org_person_records_ref_unique UNIQUE (organisation_id, person_ref)' => 'R unique',
            'CREATE TRIGGER org_person_records_no_delete BEFORE DELETE ON org_person_records' => 'no delete',
            'CREATE TRIGGER org_person_records_no_truncate BEFORE TRUNCATE ON org_person_records' => 'no truncate',
            'CREATE TRIGGER org_person_records_update BEFORE UPDATE ON org_person_records' => 'the update rule',
            'IF OLD.person_ref IS NOT NULL AND (NEW.person_ref IS NULL OR NEW.person_ref <> OLD.person_ref) THEN' => 'R set once',
        ] as $needle => $rule) {
            $this->assertStringContainsString($needle, $migration, "INV-K preservation: $rule");
        }
    }

    /** (vii) Preservation, in the domain: attachPersonRef sets R once — asserted by the existing domain test (cited). */
    public function test_inv_k_vii_set_once_is_asserted_by_the_domain_test(): void
    {
        $test = (string) file_get_contents(self::root() . '/tests/Unit/Contexts/Organisation/People/Domain/PersonRecordTest.php');

        $this->assertStringContainsString('function test_the_issued_reference_is_set_once_q_s3_4', $test);
    }
}
