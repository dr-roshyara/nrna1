<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Application\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalPolicy;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Application\MigrationApproval\PendingMigration;
use App\Contexts\Platform\Application\MigrationApproval\Violation;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-359 (design §6, §7, §9): the rule over the WHOLE pending set. Every violation is reported, not the first
 * (the operator fixes them in one pass); one violation refuses the set (M-09 at the policy level).
 */
final class MigrationApprovalPolicyTest extends TestCase
{
    private const H = ApprovalManifestTest::HASH;
    private const OTHER = '9c41000000000000000000000000000000000000000000000000000000000000';

    private static function manifest(array ...$entries): ApprovalManifest
    {
        return ApprovalManifest::fromJson(ApprovalManifestTest::json($entries));
    }

    /** @return list<string> */
    private static function codes(array $violations): array
    {
        return array_map(static fn (Violation $v): string => "{$v->code}:{$v->migration}", $violations);
    }

    public function test_an_approved_set_passes(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('a'), ApprovalManifestTest::entry('b'));
        $v = (new MigrationApprovalPolicy())->verdict([new PendingMigration('a', self::H), new PendingMigration('b', self::H)], $m, MigrationScope::Central);

        self::assertTrue($v->isApproved());
        self::assertSame([], $v->violations());
    }

    public function test_an_empty_pending_set_passes(): void
    {
        self::assertTrue((new MigrationApprovalPolicy())->verdict([], self::manifest(), MigrationScope::Central)->isApproved());
    }

    public function test_m01_an_unlisted_migration_is_refused(): void
    {
        $v = (new MigrationApprovalPolicy())->verdict([new PendingMigration('a', self::H)], self::manifest(), MigrationScope::Central);

        self::assertFalse($v->isApproved());
        self::assertSame(['MA-UNLISTED:a'], self::codes($v->violations()));
    }

    public function test_m02_a_changed_migration_is_refused_and_both_hashes_are_named(): void
    {
        $v = (new MigrationApprovalPolicy())->verdict([new PendingMigration('a', self::OTHER)], self::manifest(ApprovalManifestTest::entry('a')), MigrationScope::Central);

        self::assertSame(['MA-CHANGED:a'], self::codes($v->violations()));
        self::assertStringContainsString(substr(self::H, 0, 12), $v->violations()[0]->message);
        self::assertStringContainsString(substr(self::OTHER, 0, 12), $v->violations()[0]->message);
    }

    public function test_m07_a_renamed_migration_is_a_new_identity_and_is_refused(): void
    {
        $v = (new MigrationApprovalPolicy())->verdict([new PendingMigration('2026_12_02_000000_x', self::H)], self::manifest(ApprovalManifestTest::entry('2026_12_01_000000_x')), MigrationScope::Central);

        self::assertSame(['MA-UNLISTED:2026_12_02_000000_x'], self::codes($v->violations()));
    }

    public function test_an_unreadable_file_is_refused(): void
    {
        $v = (new MigrationApprovalPolicy())->verdict([new PendingMigration('a', null)], self::manifest(ApprovalManifestTest::entry('a')), MigrationScope::Central);

        self::assertSame(['MA-FILE:a'], self::codes($v->violations()));
    }

    public function test_the_scope_must_match_the_target(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('c'), ApprovalManifestTest::entry('o', ['scope' => 'organisation']));
        $p = new MigrationApprovalPolicy();

        self::assertSame(['MA-SCOPE:o'], self::codes($p->verdict([new PendingMigration('c', self::H), new PendingMigration('o', self::H)], $m, MigrationScope::Central)->violations()));
        self::assertSame(['MA-SCOPE:c'], self::codes($p->verdict([new PendingMigration('c', self::H), new PendingMigration('o', self::H)], $m, MigrationScope::Organisation)->violations()));
    }

    public function test_m09_one_bad_migration_among_good_ones_refuses_the_set_and_every_violation_is_reported(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('a'), ApprovalManifestTest::entry('b'), ApprovalManifestTest::entry('d'));
        $v = (new MigrationApprovalPolicy())->verdict([
            new PendingMigration('a', self::H),
            new PendingMigration('b', self::H),
            new PendingMigration('c', self::H),
            new PendingMigration('d', self::OTHER),
        ], $m, MigrationScope::Central);

        self::assertFalse($v->isApproved());
        self::assertSame(['MA-UNLISTED:c', 'MA-CHANGED:d'], self::codes($v->violations()));
    }

    public function test_entries_for_files_that_are_not_pending_are_ignored(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('a'), ApprovalManifestTest::entry('gone', ['sha256' => self::OTHER]));

        self::assertTrue((new MigrationApprovalPolicy())->verdict([new PendingMigration('a', self::H)], $m, MigrationScope::Central)->isApproved());
    }
}
