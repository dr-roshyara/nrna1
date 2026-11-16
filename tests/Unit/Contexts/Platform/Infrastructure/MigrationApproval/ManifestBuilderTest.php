<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestBuilder;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-359 (D-254): the DRAFT manifest the Human Arb Chief reviews and signs. The builder only prepares; it never
 * signs. A file whose bytes and scope are unchanged keeps the approval it had; a new or changed file needs the
 * approval given for this draft (no default approver is invented). Output is deterministic (sorted, stable JSON).
 */
final class ManifestBuilderTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir() . '/pbd-mb-' . bin2hex(random_bytes(6));
        mkdir("{$this->root}/database/migrations/organisation", 0700, true);
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->root));
    }

    private function file(string $relative, string $content = "<?php // x\n"): string
    {
        file_put_contents("{$this->root}/{$relative}", $content);

        return "{$this->root}/{$relative}";
    }

    private const APPROVAL = ['ref' => 'D-254 baseline', 'by' => 'Human Arb Chief', 'at' => '2026-11-20'];

    public function test_a_first_draft_lists_every_file_with_its_scope_hash_and_the_given_approval_sorted_by_name(): void
    {
        $b = $this->file('database/migrations/2026_01_02_000000_b.php');
        $a = $this->file('database/migrations/2026_01_01_000000_a.php', "<?php // a\n");
        $o = $this->file('database/migrations/organisation/2026_01_03_000000_o.php');

        $draft = (new ManifestBuilder())->build([$b => MigrationScope::Central, $a => MigrationScope::Central, $o => MigrationScope::Organisation], $this->root, null, self::APPROVAL);
        $m = ApprovalManifest::fromJson($draft->bytes);

        $this->assertSame(['2026_01_01_000000_a', '2026_01_02_000000_b', '2026_01_03_000000_o'], $m->migrations());
        $this->assertSame(hash_file('sha256', $a), $m->entry('2026_01_01_000000_a')?->sha256);
        $this->assertSame(MigrationScope::Organisation, $m->entry('2026_01_03_000000_o')?->scope);
        $this->assertSame('database/migrations/organisation/2026_01_03_000000_o.php', $m->entry('2026_01_03_000000_o')?->path);
        $this->assertSame('D-254 baseline', $m->entry('2026_01_02_000000_b')?->approvalRef);
        $this->assertSame(['2026_01_01_000000_a', '2026_01_02_000000_b', '2026_01_03_000000_o'], $draft->newOrChanged);
        $this->assertStringEndsWith("\n", $draft->bytes);
        $this->assertSame($draft->bytes, (new ManifestBuilder())->build([$a => MigrationScope::Central, $o => MigrationScope::Organisation, $b => MigrationScope::Central], $this->root, null, self::APPROVAL)->bytes, 'deterministic');
    }

    public function test_unchanged_files_keep_their_approval_and_only_new_or_changed_ones_take_the_new_one(): void
    {
        $a = $this->file('database/migrations/2026_01_01_000000_a.php');
        $b = $this->file('database/migrations/2026_01_02_000000_b.php');
        $first = ApprovalManifest::fromJson((new ManifestBuilder())->build([$a => MigrationScope::Central, $b => MigrationScope::Central], $this->root, null, self::APPROVAL)->bytes);
        file_put_contents($b, "<?php // changed\n");
        $c = $this->file('database/migrations/2026_01_03_000000_c.php');

        $draft = (new ManifestBuilder())->build([$a => MigrationScope::Central, $b => MigrationScope::Central, $c => MigrationScope::Central], $this->root, $first, ['ref' => 'PBDIGIT-900', 'by' => 'Human Arb Chief', 'at' => '2026-12-01']);
        $m = ApprovalManifest::fromJson($draft->bytes);

        $this->assertSame('D-254 baseline', $m->entry('2026_01_01_000000_a')?->approvalRef);
        $this->assertSame('PBDIGIT-900', $m->entry('2026_01_02_000000_b')?->approvalRef);
        $this->assertSame('PBDIGIT-900', $m->entry('2026_01_03_000000_c')?->approvalRef);
        $this->assertSame(['2026_01_02_000000_b', '2026_01_03_000000_c'], $draft->newOrChanged);
    }

    public function test_a_scope_change_counts_as_a_change(): void
    {
        $a = $this->file('database/migrations/2026_01_01_000000_a.php');
        $first = ApprovalManifest::fromJson((new ManifestBuilder())->build([$a => MigrationScope::Central], $this->root, null, self::APPROVAL)->bytes);

        $draft = (new ManifestBuilder())->build([$a => MigrationScope::Organisation], $this->root, $first, ['ref' => 'X', 'by' => 'Human Arb Chief', 'at' => '2026-12-01']);

        $this->assertSame(['2026_01_01_000000_a'], $draft->newOrChanged);
    }

    public function test_new_or_changed_files_without_an_approval_are_refused_and_named(): void
    {
        $a = $this->file('database/migrations/2026_01_01_000000_a.php');

        try {
            (new ManifestBuilder())->build([$a => MigrationScope::Central], $this->root, null, null);
            $this->fail('expected a refusal');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('2026_01_01_000000_a', $e->getMessage());
            $this->assertStringContainsString('--ref', $e->getMessage());
        }
    }

    public function test_an_incomplete_approval_is_refused(): void
    {
        $a = $this->file('database/migrations/2026_01_01_000000_a.php');

        $this->expectException(InvalidArgumentException::class);
        (new ManifestBuilder())->build([$a => MigrationScope::Central], $this->root, null, ['ref' => 'X', 'by' => ' ', 'at' => '2026-12-01']);
    }

    public function test_two_files_with_one_migration_name_are_refused(): void
    {
        $a = $this->file('database/migrations/2026_01_01_000000_a.php');
        $o = $this->file('database/migrations/organisation/2026_01_01_000000_a.php');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("migration name '2026_01_01_000000_a' appears twice");
        (new ManifestBuilder())->build([$a => MigrationScope::Central, $o => MigrationScope::Organisation], $this->root, null, self::APPROVAL);
    }
}
