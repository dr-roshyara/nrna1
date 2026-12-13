<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PD-Implementation-Engineer contract properties — I1…I9.
 *
 * Subject: .claude/skills/role-pd-implementation/SKILL.md (AST-025).
 *
 * I2 deliberately INVERTS the reviewer's R1 and the architect's A8: the
 * implementer must HAVE Bash/Write/Edit, where the reviewer must not and the
 * architect must not claim a guarantee it lacks. A suite asserting the same
 * tools for all three would be wrong in at least one of them.
 */
final class PdImplementationContractTest extends TestCase
{
    private const SKILL = '.claude/skills/role-pd-implementation/SKILL.md';
    private const ROLE  = 'docs/publicdigit/roles/pd-implementation-engineer.md';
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

    // ── I1 · user-invoked, distinctly named ────────────────────────────────
    public function test_i1_skill_is_user_invoked_and_distinctly_named(): void
    {
        $fm = $this->frontmatter($this->read(self::SKILL));
        $this->assertSame('role-pd-implementation', $fm['name']);
        $this->assertSame('true', \strtolower($fm['disable-model-invocation'] ?? ''), 'the skill can be invoked by a model');
    }

    // ── I2 · full tools — the INVERSE of the reviewer's R1 ────────────────
    public function test_i2_the_role_holds_full_tools_and_says_so(): void
    {
        $body = $this->read(self::SKILL);
        foreach (['Bash', 'Write', 'Edit'] as $tool) {
            $this->assertStringContainsString($tool, $body, "{$tool} is not named as available — the role could not implement");
        }
        $this->assertMatchesRegularExpression('/no structural guarantee/i', $body, 'the skill does not disclose that it has no structural guarantee');
    }

    // ── I3 · plan ≠ GO ≠ Build Authorisation ──────────────────────────────
    public function test_i3_scope_is_not_authorisation(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringContainsString('Build Authorisation', $body);
        $this->assertMatchesRegularExpression('/three different things/i', $body, 'the three-way distinction is not stated');
        $this->assertMatchesRegularExpression('/Enough to code\?/i', $body, 'the table making the distinction operational is absent');
    }

    // ── I4 · no ambiguity resolution; the confirmer is named ──────────────
    public function test_i4_ambiguity_is_not_resolved_by_the_implementer(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/resolve an ambiguity by choosing/i', $body, 'the ambiguity bar is absent');
        $this->assertMatchesRegularExpression('/PD-Architect or the Principal CONFIRMS/i', $body, 'the confirming authority is not named');
    }

    // ── I5 · a false RED is not a RED ─────────────────────────────────────
    public function test_i5_genuine_red_rule_with_the_false_red_examples(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/A false RED is not a RED/i', $body);
        foreach (['import', 'fixture', 'environment', 'syntax'] as $example) {
            $this->assertStringContainsString($example, $body, "the false-RED example '{$example}' is missing");
        }
        $this->assertMatchesRegularExpression('/for the intended reason/i', $body, 'the intended-reason requirement is absent');
    }

    // ── I6 · database discipline ──────────────────────────────────────────
    public function test_i6_database_discipline_is_absolute(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringContainsString('RefreshDatabase', $body);
        foreach (['migrate:fresh', 'migrate:refresh', 'db:wipe'] as $destructive) {
            $this->assertStringContainsString($destructive, $body, "{$destructive} is not named as forbidden");
        }
        $this->assertMatchesRegularExpression('/never worked around|never routed around/i', $body, 'the denial is not stated as absolute');
    }

    // ── I7 · contract ownership and the no-direct-read rule ───────────────
    public function test_i7_context_boundaries_are_correct(): void
    {
        $body = $this->read(self::SKILL);
        $this->assertStringNotContainsString("Organisation's K-4/K-5/K-7", $body, 'the RF-01 grouping error');
        $this->assertMatchesRegularExpression("/Organisation's K-4/", $body, 'K-4 is not attributed to Organisation');
        $this->assertMatchesRegularExpression("/Governance's K-7/", $body, 'K-7 is not attributed to Governance');
        $this->assertMatchesRegularExpression('/never read Membership directly/i', $body);
    }

    // ── I8 · no self-review ───────────────────────────────────────────────
    public function test_i8_the_role_may_not_review_its_own_work(): void
    {
        $this->assertMatchesRegularExpression('/review your own work|do not accept your own/i', $this->read(self::SKILL), 'no self-review bar');
    }

    // ── I9 · the registry maps the asset to CMP-004 / CAP-05 ─────────────
    public function test_i9_registry_entry_names_cmp004_and_cap05(): void
    {
        $r = $this->read(self::R);
        $this->assertStringContainsString('AST-025', $r);
        $this->assertMatchesRegularExpression('/id: AST-025.*?component: CMP-004.*?capability: CAP-05/s', $r);
        $this->assertFileExists($this->root . '/' . self::ROLE);
    }
}
