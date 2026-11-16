<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Application\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\GateDecision;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalRefused;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Application\MigrationApproval\PendingMigration;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ApprovalManifestSource;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ProtectedDatabaseClassifier;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * PBDIGIT-359 (design §9, §13, §14): the gate decides for ONE target connection.
 * - unprotected (D-253: local / testing and no marker): no manifest is read; everything may run;
 * - protected: the manifest must load and verify (D-252), the connection must support approval, the policy must pass;
 * - FAIL CLOSED (M-12): a classifier error counts as protected; any manifest-source error refuses; nothing leaks a key.
 */
final class MigrationApprovalGateTest extends TestCase
{
    private const H = ApprovalManifestTest::HASH;

    private static function classifier(bool|RuntimeException $protected, bool $supported = true, MigrationScope $scope = MigrationScope::Central): ProtectedDatabaseClassifier
    {
        return new class ($protected, $supported, $scope) implements ProtectedDatabaseClassifier {
            public function __construct(private bool|RuntimeException $p, private bool $s, private MigrationScope $scope)
            {
            }

            public function isProtected(string $connection): bool
            {
                if ($this->p instanceof RuntimeException) {
                    throw $this->p;
                }

                return $this->p;
            }

            public function supportsApproval(string $connection): bool
            {
                return $this->s;
            }

            public function scopeOf(string $connection): MigrationScope
            {
                return $this->scope;
            }

            public function describe(string $connection): string
            {
                return "connection '{$connection}' (database 'db_{$connection}')";
            }
        };
    }

    private static function source(ApprovalManifest|\Throwable $m, ?\Closure $onLoad = null): ApprovalManifestSource
    {
        return new class ($m, $onLoad) implements ApprovalManifestSource {
            public function __construct(private ApprovalManifest|\Throwable $m, private ?\Closure $onLoad)
            {
            }

            public function load(): ApprovalManifest
            {
                if ($this->onLoad !== null) {
                    ($this->onLoad)();
                }
                if ($this->m instanceof \Throwable) {
                    throw $this->m;
                }

                return $this->m;
            }
        };
    }

    private static function manifest(array ...$entries): ApprovalManifest
    {
        return ApprovalManifest::fromJson(ApprovalManifestTest::json($entries));
    }

    private static function refusal(\Closure $f): MigrationApprovalRefused
    {
        try {
            $f();
        } catch (MigrationApprovalRefused $e) {
            return $e;
        }
        self::fail('expected MigrationApprovalRefused');
    }

    public function test_m08_an_unprotected_target_never_reads_the_manifest(): void
    {
        $read = false;
        $gate = new MigrationApprovalGate(self::source(new RuntimeException('must not be read'), static function () use (&$read): void { $read = true; }), self::classifier(false));

        $d = $gate->check('pgsql', [new PendingMigration('anything', null)]);

        self::assertFalse($d->protected);
        self::assertFalse($read);
    }

    public function test_m03_a_protected_target_with_an_approved_set_passes_and_carries_the_evidence(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('a'));
        $d = (new MigrationApprovalGate(self::source($m), self::classifier(true)))->check('pgsql', [new PendingMigration('a', self::H)]);

        self::assertTrue($d->protected);
        self::assertSame($m->digest(), $d->manifestDigest);
        self::assertSame('PBDIGIT-359', $d->approvalRefOf('a'));
        self::assertInstanceOf(GateDecision::class, $d);
    }

    public function test_m01_a_protected_target_refuses_an_unlisted_migration_with_an_operator_message(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(self::manifest()), self::classifier(true)))->check('pgsql', [new PendingMigration('a', self::H)]));

        self::assertSame(['MA-UNLISTED'], array_map(static fn ($v) => $v->code, $e->violations));
        self::assertStringContainsString("connection 'pgsql' (database 'db_pgsql')", $e->getMessage());
        self::assertStringContainsString('[MA-UNLISTED] a', $e->getMessage());
        self::assertStringContainsString('Nothing was run', $e->getMessage());
    }

    public function test_m12_a_classifier_error_counts_as_protected(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(self::manifest()), self::classifier(new RuntimeException('marker query failed'))))->check('pgsql', [new PendingMigration('a', self::H)]));

        self::assertSame('MA-UNLISTED', $e->violations[0]->code);
    }

    public function test_m05_an_invalid_manifest_refuses_everything(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(new InvalidApprovalManifest("duplicate migration 'a'")), self::classifier(true)))->check('pgsql', []));

        self::assertSame('MA-MANIFEST', $e->violations[0]->code);
        self::assertStringContainsString("duplicate migration 'a'", $e->getMessage());
    }

    public function test_m12_any_other_manifest_source_error_refuses_without_its_message(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(new RuntimeException('secret=abc')), self::classifier(true)))->check('pgsql', []));

        self::assertSame('MA-GUARD', $e->violations[0]->code);
        self::assertStringNotContainsString('secret=abc', $e->getMessage());
        self::assertStringContainsString('RuntimeException', $e->getMessage());
    }

    public function test_a_protected_target_on_an_unsupported_connection_is_refused(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(self::manifest(ApprovalManifestTest::entry('a'))), self::classifier(true, false)))->check('sqlite', [new PendingMigration('a', self::H)]));

        self::assertSame('MA-CONNECTION', $e->violations[0]->code);
    }

    public function test_the_target_scope_comes_from_the_classifier(): void
    {
        $m = self::manifest(ApprovalManifestTest::entry('a'));
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source($m), self::classifier(true, true, MigrationScope::Organisation)))->check('org_x', [new PendingMigration('a', self::H)]));

        self::assertSame('MA-SCOPE', $e->violations[0]->code);
    }

    public function test_destructive_operations_are_refused_on_a_protected_target_and_allowed_otherwise(): void
    {
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(self::manifest()), self::classifier(true)))->assertMayRunDestructive('pgsql', 'migrate:rollback'));
        self::assertSame('MA-DESTRUCTIVE', $e->violations[0]->code);

        (new MigrationApprovalGate(self::source(new RuntimeException('not read')), self::classifier(false)))->assertMayRunDestructive('pgsql', 'migrate:rollback');
        $e = self::refusal(static fn () => (new MigrationApprovalGate(self::source(self::manifest()), self::classifier(new RuntimeException('x'))))->assertMayRunDestructive('pgsql', 'db:wipe'));
        self::assertSame('MA-DESTRUCTIVE', $e->violations[0]->code);
    }
}
