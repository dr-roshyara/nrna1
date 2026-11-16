<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Application\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-359 (D-252, design §6): the manifest is validated as a whole before any check; any defect refuses everything
 * (M-04, M-05). Entries are keyed by Laravel's migration name; a duplicate name is a defect, not a "last one wins".
 */
final class ApprovalManifestTest extends TestCase
{
    public const HASH = '3f2a6b1c9d8e7f60a1b2c3d4e5f60718293a4b5c6d7e8f90a1b2c3d4e5f60718';

    /** @param array<string, mixed> $overrides */
    public static function entry(string $migration = '2026_12_01_000000_x', array $overrides = []): array
    {
        return array_replace([
            'migration' => $migration,
            'path' => "database/migrations/{$migration}.php",
            'scope' => 'central',
            'sha256' => self::HASH,
            'approval' => ['ref' => 'PBDIGIT-359', 'by' => 'Human Arb Chief', 'at' => '2026-11-16'],
        ], $overrides);
    }

    /** @param list<array<string, mixed>> $entries */
    public static function json(array $entries, int $format = 1): string
    {
        return json_encode(['format' => $format, 'entries' => $entries], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    }

    public function test_a_valid_manifest_exposes_its_entries_and_the_digest_of_its_exact_bytes(): void
    {
        $bytes = self::json([self::entry('a'), self::entry('b', ['scope' => 'organisation'])]);
        $m = ApprovalManifest::fromJson($bytes);

        self::assertSame(MigrationScope::Central, $m->entry('a')?->scope);
        self::assertSame(MigrationScope::Organisation, $m->entry('b')?->scope);
        self::assertSame(self::HASH, $m->entry('a')?->sha256);
        self::assertSame('PBDIGIT-359', $m->entry('a')?->approvalRef);
        self::assertSame('Human Arb Chief', $m->entry('a')?->approvedBy);
        self::assertSame('2026-11-16', $m->entry('a')?->approvedAt);
        self::assertNull($m->entry('c'));
        self::assertSame(hash('sha256', $bytes), $m->digest());
        self::assertSame(['a', 'b'], $m->migrations());
    }

    public function test_an_empty_entry_list_is_valid(): void
    {
        self::assertSame([], ApprovalManifest::fromJson(self::json([]))->migrations());
    }

    /** @return iterable<string, array{string}> */
    public static function defects(): iterable
    {
        yield 'not JSON' => ['{nope'];
        yield 'not an object' => ['[]'];
        yield 'unknown format' => [self::json([self::entry()], 2)];
        yield 'entries missing' => ['{"format":1}'];
        yield 'entries not a list' => ['{"format":1,"entries":{"a":1}}'];
        yield 'entry not an object' => [self::json(['x'])];
        yield 'migration missing' => [self::json([array_diff_key(self::entry(), ['migration' => 1])])];
        yield 'migration empty' => [self::json([self::entry('')])];
        yield 'scope unknown' => [self::json([self::entry('a', ['scope' => 'landlord'])])];
        yield 'sha256 uppercase' => [self::json([self::entry('a', ['sha256' => strtoupper(self::HASH)])])];
        yield 'sha256 short' => [self::json([self::entry('a', ['sha256' => substr(self::HASH, 1)])])];
        yield 'sha256 not hex' => [self::json([self::entry('a', ['sha256' => str_repeat('g', 64)])])];
        yield 'approval missing' => [self::json([array_diff_key(self::entry(), ['approval' => 1])])];
        yield 'approval ref missing (M-04)' => [self::json([self::entry('a', ['approval' => ['by' => 'Human Arb Chief', 'at' => '2026-11-16']])])];
        yield 'approval ref blank (M-04)' => [self::json([self::entry('a', ['approval' => ['ref' => '  ', 'by' => 'Human Arb Chief', 'at' => '2026-11-16']])])];
        yield 'approval by missing' => [self::json([self::entry('a', ['approval' => ['ref' => 'X', 'at' => '2026-11-16']])])];
        yield 'approval at missing' => [self::json([self::entry('a', ['approval' => ['ref' => 'X', 'by' => 'Y']])])];
        yield 'duplicate migration' => [self::json([self::entry('a'), self::entry('a')])];
    }

    #[DataProvider('defects')]
    public function test_any_defect_makes_the_whole_manifest_invalid(string $bytes): void
    {
        $this->expectException(InvalidApprovalManifest::class);
        ApprovalManifest::fromJson($bytes);
    }

    public function test_the_duplicate_defect_names_the_migration(): void
    {
        try {
            ApprovalManifest::fromJson(self::json([self::entry('a'), self::entry('a')]));
            self::fail('expected a refusal');
        } catch (InvalidApprovalManifest $e) {
            self::assertStringContainsString("duplicate migration 'a'", $e->getMessage());
        }
    }
}
