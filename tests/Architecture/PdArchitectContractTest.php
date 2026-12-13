<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PD-Architect contract properties — A1…A9.
 *
 * Subject: .claude/skills/role-pd-architect/SKILL.md (AST-024).
 * Static document checks. They prove the file CONTAINS the required statements —
 * never that the role behaves, that a design is sound, or that anything is activated.
 */
final class PdArchitectContractTest extends TestCase
{
    private const SKILL = '.claude/skills/role-pd-architect/SKILL.md';
    private const ROLE  = 'docs/publicdigit/roles/pd-architect.md';
    private const R     = '.claude/platform/registry.yaml';

    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = \dirname(__DIR__, 2);
    }

    private function read(string $rel): string
    {
        $path = $this->root . '/' . $rel;
        $this->assertFileExists($path, "subject missing: {$rel}");

        return (string) file_get_contents($path);
    }

    private function frontmatter(string $body): array
    {
        \preg_match('/^---\n(.*?)\n---\n/s', $body, $m);
        $this->assertNotEmpty($m, 'no frontmatter block');
        $out = [];
        foreach (\explode("\n", $m[1]) as $line) {
            if (\preg_match('/^([A-Za-z-]+):\s*(.*)$/', $line, $kv)) {
                $out[$kv[1]] = \trim($kv[2]);
            }
        }

        return $out;
    }

    // ── A1 · user-invoked, and no name collision with another role skill ────
    public function test_a1_skill_is_user_invoked_and_distinctly_named(): void
    {
        $fm = $this->frontmatter($this->read(self::SKILL));
        $this->assertSame('role-pd-architect', $fm['name']);
        foreach (['role-governance-engineer', 'role-pdge', 'role-pd-reviewer', 'role-implementation-engineer'] as $other) {
            $this->assertNotSame($other, $fm['name'], "collides with {$other}");
        }
        $this->assertSame('true', \strtolower($fm['disable-model-invocation'] ?? ''), 'the skill can be invoked by a model');
    }

    // ── A2 · it may not approve its own design ─────────────────────────────
    public function test_a2_no_self_approval(): void
    {
        $this->assertMatchesRegularExpression('/approve or accept your own design|self-approv/i', $this->read(self::SKILL), 'no self-approval bar');
    }

    // ── A3 · options, never decisions ──────────────────────────────────────
    public function test_a3_hands_options_and_never_decides(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/options, never decisions/i', $body, 'the options-not-decisions rule is absent');
        $this->assertMatchesRegularExpression('/two or more options/i', $body, 'the role is not required to offer alternatives');
    }

    // ── A4 · the 13 contexts, and D-214 over the stale header ──────────────
    public function test_a4_baseline_is_named_and_the_decision_record_governs(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringContainsString('13 canonical contexts', $body, 'the context count is not named');
        $this->assertStringContainsString('D-214', $body, 'D-214 is not named');
        $this->assertMatchesRegularExpression('/header still says .?PROPOSED.?|D-214 governs/i', $body, 'the header/decision-record conflict is not resolved in the skill');
    }

    // ── A5 · contract ownership, correctly ────────────────────────────────
    public function test_a5_contract_ownership_is_correct(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringNotContainsString("Organisation's K-4/K-5/K-7", $body, 'the RF-01 grouping error');
        $this->assertMatchesRegularExpression('/K-4\s*→\s*Organisation|K-4 → Organisation/', $body, 'K-4 is not attributed to Organisation');
        $this->assertMatchesRegularExpression('/K-5 and K-7 → Governance|K-5, K-7 → Governance/', $body, 'K-5/K-7 are not attributed to Governance');
        $this->assertMatchesRegularExpression('/never read Membership directly/i', $body, 'the no-direct-Membership-read rule is absent');
    }

    // ── A6 · the delivery order, and journey ≠ sequence ────────────────────
    public function test_a6_delivery_order_named_and_distinguished(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringContainsString('D-351', $body);
        $this->assertMatchesRegularExpression('/not\*{0,2} an implementation sequence/i', $body, 'the journey/sequence distinction is absent');
    }

    // ── A7 · essential vs optional, and only essential blocks ─────────────
    public function test_a7_requirement_checklist_is_two_class(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/\*\*essential\*\*/i', $body, 'no essential class');
        $this->assertMatchesRegularExpression('/\*\*optional\*\*/i', $body, 'no optional class');
        $this->assertMatchesRegularExpression('/does not block/i', $body, 'optional items are not stated as non-blocking');
    }

    // ── A8 · no structural guarantee, disclosed — and no imported stage model ──
    //
    // Corrected 2026-12-13. The original A8 asserted "Stage 1 read and report and
    // write nothing", which encoded an import of PDGE's stage model into a role
    // whose document defines no stages — and which would have forbidden the
    // Architect from designing. The requirement was wrong, so the check changed.
    public function test_a8_the_absence_of_a_structural_guarantee_is_disclosed(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/behavioural/i', $body, 'the skill does not use the family\'s term for the weaker guarantee');
        $this->assertMatchesRegularExpression('/not a limit the harness imposes|no structural/i', $body, 'the skill does not disclose that no structural guarantee exists');
        $this->assertMatchesRegularExpression('/investigate · analyse · specify · design/i', $body, 'the role-document authority is not stated');
        $this->assertDoesNotMatchRegularExpression('/Stage 1 is the default/i', $body, 'PDGE\'s stage model has been imported into a role that defines no stages');
    }

    // ── A9 · the registry maps the asset to CMP-007 / CAP-12 ──────────────
    public function test_a9_registry_entry_names_cmp007_and_cap12(): void
    {
        $r = $this->read(self::R);
        $this->assertStringContainsString('AST-024', $r);
        $this->assertMatchesRegularExpression('/id: AST-024.*?component: CMP-007.*?capability: CAP-12/s', $r);
        $this->assertFileExists($this->root . '/' . self::ROLE);
    }
}
