<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;
use Tests\Architecture\Support\MembershipSourceScan;

/**
 * R5 (PBDIGIT-271, Slice 2a step 7): the Election-Only boundary. No code outside the Membership context may
 * depend on the new Membership ledger, so Election-Only eligibility can never consult it. Static scan: no
 * Laravel boot, no database. The only allowlisted file is the migration that creates the ledger tables.
 */
final class MembershipLedgerIsolationTest extends TestCase
{
    private const SCANNED = ['app', 'routes', 'config', 'database'];
    private const EXCLUDED = ['app/Contexts/Membership/'];
    /**
     * The ledger's own migrations: creation (Slice 1b), the F-4b normalisation (PBDIGIT-264, 2026-11-02) and the
     * correction fact kinds (COR-4, PBDIGIT-329, 2026-11-03) and the per-organisation ledger clock (D-209,
     * PBDIGIT-343, 2026-11-12), and the `renew` (S2-1) and `suspend` / `restore` (S2-2) fact kinds (PBDIGIT-354,
     * 2026-11-15; the central half of the parity rule, developer_guide/membership/23). One exact file per ledger
     * change; never a pattern.
     */
    private const ALLOWLIST = [
        'database/migrations/2026_10_09_100000_create_org_membership_tables.php',
        'database/migrations/2026_11_02_180000_normalise_org_membership_commands.php',
        'database/migrations/2026_11_03_120000_extend_org_membership_facts_for_corrections.php',
        'database/migrations/2026_11_12_130000_create_org_membership_ledger_clocks_table.php',
        'database/migrations/2026_11_15_340000_add_renew_to_org_membership_facts.php',
        'database/migrations/2026_11_15_350000_add_suspend_restore_to_org_membership_facts.php',
        'database/migrations/2026_11_15_360000_create_org_membership_scheduled_resignations.php',
        'database/migrations/2026_11_16_370000_add_correct_value_unlimited_to_org_membership_facts.php',
        'database/migrations/2026_11_16_390000_create_org_membership_push_receipts.php',   // PBDIGIT-354 S2-6a (D-248)
        'database/migrations/2026_11_16_410000_hold_future_governance_parts.php',   // PBDIGIT-354 S2-6b-1 (D-246, D-272)
        'database/migrations/2026_11_17_420000_add_grouped_renewal_receipts.php',   // PBDIGIT-354 S2-6c-1 (D-177 C-3, M-8)
        // S-5 slice 5.2 (D-495): Organisation's recorder adapter, the Organisation → Membership WRITE path through S-4's
        // published types (S5G-1), not Election eligibility; A-3 still limits it to the published language. Replaced by
        // PBDIGIT-398's per-file, per-symbol allowance when that is built.
        'app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php',
        // PBDIGIT-445 K-4a.1 (D-536 Q-A (b), D-539): Organisation's coverage adapter, the Organisation → Membership READ
        // path through C2's published types (Q-3). The whole file is exempt here; OrganisationAudienceAdapterTest still
        // bans any org_membership* table in it, and A-3 limits it to the published language (MEM-12 :198). Replaced by
        // PBDIGIT-398's per-file, per-symbol allowance when that is built.
        'app/Contexts/Organisation/Infrastructure/Audience/MembershipCoverageAdapter.php',
    ];
    private const FORBIDDEN = [
        'App\\Contexts\\Membership\\Domain\\Organisational',
        'App\\Contexts\\Membership\\Application\\Organisational',
        'App\\Contexts\\Membership\\Infrastructure\\Organisational',
        'org_memberships',
        'org_membership_facts',
        'org_membership_commands',
        'org_membership_ledger_clocks',
        'org_membership_scheduled_resignations',
        'org_membership_declaration_commands',
    ];

    public function test_the_scanner_detects_a_planted_dependency_and_respects_the_allowlist(): void
    {
        $sources = [
            'app/Domain/Election/PlantedVoterSource.php' => "<?php\nuse App\\Contexts\\Membership\\Domain\\Organisational\\Member;\n",
            'app/Services/PlantedQuery.php' => "<?php\nDB::table('org_membership_facts')->get();\n",
            'app/Services/PlantedString.php' => "<?php\n\$c = 'App\\\\Contexts\\\\Membership\\\\Application\\\\Organisational\\\\AdmitMember';\n",
            self::ALLOWLIST[0] => "<?php\nSchema::create('org_memberships', fn () => null);\n",
            'app/Services/Clean.php' => "<?php\nuse App\\Contexts\\Membership\\Domain\\Member\\MemberStatus;\n",
        ];

        $violations = MembershipSourceScan::violations($sources, self::FORBIDDEN, self::ALLOWLIST);

        $this->assertSame([
            'app/Domain/Election/PlantedVoterSource.php: App\\Contexts\\Membership\\Domain\\Organisational',
            'app/Services/PlantedQuery.php: org_membership_facts',
            'app/Services/PlantedString.php: App\\Contexts\\Membership\\Application\\Organisational',
        ], $violations);
    }

    public function test_no_code_outside_membership_depends_on_the_new_ledger(): void
    {
        $sources = MembershipSourceScan::sources(dirname(__DIR__, 2), self::SCANNED, self::EXCLUDED);

        $this->assertNotEmpty($sources, 'the scan found no files');
        $this->assertSame([], MembershipSourceScan::violations($sources, self::FORBIDDEN, self::ALLOWLIST));
    }
}
