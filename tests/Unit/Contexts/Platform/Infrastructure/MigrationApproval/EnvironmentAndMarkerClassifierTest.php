<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Infrastructure\MigrationApproval\EnvironmentAndMarkerClassifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-359 (D-253, design §13): protected = environment not local/testing OR the target carries the marker.
 * The database is reached only through the injected probe; the PostgreSQL marker itself is proved on a real
 * database (MigrationApprovalPostgresTest, M-16).
 */
final class EnvironmentAndMarkerClassifierTest extends TestCase
{
    /** @param array<string, array{driver: string, marker?: ?string, database?: string, throws?: bool}> $connections */
    private static function classifier(string $env, array $connections): EnvironmentAndMarkerClassifier
    {
        return new EnvironmentAndMarkerClassifier($env, static function (string $name) use ($connections): array {
            $c = $connections[$name] ?? throw new \InvalidArgumentException("no connection {$name}");
            if ($c['throws'] ?? false) {
                throw new \RuntimeException('cannot connect: password=hunter2');
            }

            return $c;
        });
    }

    /** @return iterable<string, array{string}> */
    public static function protectedEnvironments(): iterable
    {
        yield 'production' => ['production'];
        yield 'staging' => ['staging'];
        yield 'empty (unset)' => [''];
        yield 'anything else' => ['demo'];
        yield 'case differs' => ['Local'];
    }

    #[DataProvider('protectedEnvironments')]
    public function test_every_environment_other_than_local_and_testing_is_protected_without_asking_the_database(string $env): void
    {
        $c = self::classifier($env, ['pgsql' => ['driver' => 'pgsql', 'throws' => true]]);

        self::assertTrue($c->isProtected('pgsql'));
    }

    public function test_local_and_testing_are_unprotected_without_the_marker(): void
    {
        foreach (['local', 'testing'] as $env) {
            $c = self::classifier($env, ['pgsql' => ['driver' => 'pgsql', 'marker' => null], 'lite' => ['driver' => 'sqlite']]);
            self::assertFalse($c->isProtected('pgsql'), $env);
            self::assertFalse($c->isProtected('lite'), $env);
        }
    }

    public function test_m16_the_marker_protects_a_database_reached_from_a_local_environment(): void
    {
        $c = self::classifier('local', ['pgsql' => ['driver' => 'pgsql', 'marker' => 'required']]);

        self::assertTrue($c->isProtected('pgsql'));
    }

    public function test_only_the_exact_marker_value_protects(): void
    {
        self::assertFalse(self::classifier('local', ['pgsql' => ['driver' => 'pgsql', 'marker' => '']])->isProtected('pgsql'));
        self::assertFalse(self::classifier('local', ['pgsql' => ['driver' => 'pgsql', 'marker' => 'off']])->isProtected('pgsql'));
    }

    public function test_a_probe_failure_propagates_so_the_gate_treats_it_as_protected(): void
    {
        $this->expectException(\RuntimeException::class);
        self::classifier('local', ['pgsql' => ['driver' => 'pgsql', 'throws' => true]])->isProtected('pgsql');
    }

    public function test_approval_is_supported_on_postgresql_only(): void
    {
        $c = self::classifier('production', ['pgsql' => ['driver' => 'pgsql'], 'lite' => ['driver' => 'sqlite']]);

        self::assertTrue($c->supportsApproval('pgsql'));
        self::assertFalse($c->supportsApproval('lite'));
    }

    public function test_the_scope_follows_the_organisation_connection_naming_rule(): void
    {
        $c = self::classifier('production', []);

        self::assertSame(MigrationScope::Organisation, $c->scopeOf('org_0b9e7a526c1d4f7e9a3b2d5c8e1f4a60'));
        self::assertSame(MigrationScope::Central, $c->scopeOf('pgsql'));
        self::assertSame(MigrationScope::Central, $c->scopeOf('org_short'));
        self::assertSame(MigrationScope::Central, $c->scopeOf('tenant_install'));
    }

    public function test_describe_names_connection_and_database_never_a_credential(): void
    {
        self::assertSame("connection 'pgsql' (database 'publicdigit')", self::classifier('production', ['pgsql' => ['driver' => 'pgsql', 'database' => 'publicdigit']])->describe('pgsql'));
        $d = self::classifier('production', ['pgsql' => ['driver' => 'pgsql', 'throws' => true]])->describe('pgsql');
        self::assertSame("connection 'pgsql'", $d);
    }
}
