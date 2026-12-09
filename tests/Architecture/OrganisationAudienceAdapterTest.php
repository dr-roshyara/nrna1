<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §6 Q-A option (b); D-536; MEM-12 :198, the least-privilege decision):
 * `MembershipLedgerIsolationTest` allowlists Organisation's coverage adapter as a WHOLE file, so its table-name ban no
 * longer reaches that file. This test restores the least-privilege half: the adapter names no `org_membership*` table
 * (any case, any suffix). The other half (no Membership type outside the published language) is the A-3 ratchet.
 * Replaced by PBDIGIT-398's per-file, per-symbol allowance when that is built.
 */
final class OrganisationAudienceAdapterTest extends TestCase
{
    public const ADAPTER = 'app/Contexts/Organisation/Infrastructure/Audience/MembershipCoverageAdapter.php';

    /** The ban, as one rule shared by the test of the tree and the test of the scanner. */
    public static function namesAMembershipTable(string $source): bool
    {
        return preg_match('/org_membership/i', $source) === 1;
    }

    public function test_the_allowlisted_adapter_exists_so_the_ban_is_never_vacuous(): void
    {
        $this->assertFileExists(dirname(__DIR__, 2) . '/' . self::ADAPTER);
    }

    public function test_the_coverage_adapter_names_no_membership_table(): void
    {
        $source = (string) file_get_contents(dirname(__DIR__, 2) . '/' . self::ADAPTER);

        $this->assertNotSame('', $source, 'the adapter was read');
        $this->assertFalse(self::namesAMembershipTable($source), self::ADAPTER . ' names an org_membership* table: Organisation reads Membership only through C2 (D-210)');
    }

    public function test_the_ban_detects_planted_table_names_in_code_strings_and_comments(): void
    {
        foreach ([
            "DB::table('org_memberships')->get();",
            '$sql = "SELECT * FROM org_membership_facts";',
            '// reads ORG_MEMBERSHIP_LEDGER_CLOCKS',
            "\$t = 'org_membership_scheduled_resignations';",
        ] as $planted) {
            $this->assertTrue(self::namesAMembershipTable("<?php\n$planted\n"), "not detected: $planted");
        }
        $this->assertFalse(self::namesAMembershipTable("<?php\nuse App\\Contexts\\Membership\\Application\\Organisational\\CoverageKnownAt;\n"), 'the published C2 service is not a table');
    }
}
