<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PD-Reviewer contract properties — R1…R8.
 *
 * Subject: .claude/agents/pd-reviewer.md (AST-023) and
 *          .claude/skills/role-pd-reviewer/SKILL.md (AST-022).
 *
 * Static document checks. They prove the files CONTAIN the required statements —
 * never that independence is real, that a role is activated, or that any review
 * has been performed. Independence is self-reported by design.
 */
final class PdReviewerContractTest extends TestCase
{
    private const AGENT = '.claude/agents/pd-reviewer.md';
    private const SKILL = '.claude/skills/role-pd-reviewer/SKILL.md';
    private const ROLE  = 'docs/publicdigit/roles/pd-reviewer.md';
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

    // ── R1 · structurally read-only: no shell, no write tools ───────────────
    public function test_r1_agent_holds_no_shell_and_no_write_tools(): void
    {
        $fm = $this->frontmatter($this->read(self::AGENT));
        $permitted = ['Read', 'Grep', 'Glob'];
        foreach (\array_map('trim', \explode(',', $fm['tools'] ?? '')) as $tool) {
            $this->assertContains($tool, $permitted, "tool outside the read-only set: {$tool}");
        }
        foreach (['Bash', 'Write', 'Edit'] as $forbidden) {
            $this->assertStringContainsString($forbidden, $fm['disallowedTools'] ?? '', "{$forbidden} is not explicitly disallowed");
        }
    }

    // ── R2 · the skill is user-invoked and does not collide ─────────────────
    public function test_r2_skill_is_user_invoked_and_distinctly_named(): void
    {
        $fm = $this->frontmatter($this->read(self::SKILL));
        $this->assertSame('role-pd-reviewer', $fm['name']);
        $this->assertNotSame('role-governance-engineer', $fm['name'], 'collides with the KnowledgeOS governance skill');
        $this->assertNotSame('role-pdge', $fm['name'], 'collides with PDGE');
        $this->assertSame('true', \strtolower($fm['disable-model-invocation'] ?? ''), 'the skill can be invoked by a model');
    }

    // ── R3 · a commission is required, with exact hashes ────────────────────
    public function test_r3_skill_requires_a_commission_with_exact_hashes(): void
    {
        $skill = $this->read(self::SKILL);
        $this->assertMatchesRegularExpression('/commission/i', $skill, 'the commission requirement is absent');
        $this->assertMatchesRegularExpression('/SHA-256|sha256/i', $skill, 'exact hashes are not required');
        $this->assertMatchesRegularExpression('/stop/i', $skill, 'no stop condition when the commission is missing');
    }

    // ── R4 · the report vocabulary is complete and closed ───────────────────
    public function test_r4_five_dispositions_and_four_verdicts_are_present(): void
    {
        $agent = $this->read(self::AGENT);
        foreach (['CORRECTED', 'PARTIALLY CORRECTED', 'NOT CORRECTED', 'NOT VERIFIABLE', 'NEW FINDING'] as $d) {
            $this->assertStringContainsString($d, $agent, "disposition missing: {$d}");
        }
        foreach (['ACCEPT WITH FINDINGS', 'REVISE AND RESUBMIT', 'NO VERDICT'] as $v) {
            $this->assertStringContainsString($v, $agent, "verdict missing: {$v}");
        }
        foreach (['BLOCKER', 'CRITICAL', 'MAJOR', 'MODERATE', 'MINOR'] as $s) {
            $this->assertStringContainsString($s, $agent, "house severity missing: {$s}");
        }
    }

    // ── R5 · it may neither repair nor decide ──────────────────────────────
    public function test_r5_agent_may_not_repair_or_decide(): void
    {
        $agent = $this->read(self::AGENT);
        $this->assertMatchesRegularExpression('/must not[^\n]{0,80}repair/i', $agent, 'the repair bar is not stated');
        $this->assertMatchesRegularExpression('/decide, approve or accept|do not decide/i', $agent, 'the decision bar is not stated');
    }

    // ── R6 · independence is disclosed as self-reported, not proven ────────
    public function test_r6_independence_is_declared_as_self_reported(): void
    {
        foreach ([self::AGENT, self::SKILL] as $subject) {
            $body = $this->read($subject);
            $this->assertMatchesRegularExpression('/self-report|cannot verify it|not proven/i', $body, "{$subject} does not disclose that independence is self-reported");
        }
        $this->assertMatchesRegularExpression('/source-declared/i', $this->read(self::AGENT), 'the agent does not commit to labelling hashes source-declared');
    }

    // ── R7 · the registry maps the assets to CMP-006 / CAP-11 ──────────────
    public function test_r7_registry_entries_name_cmp006_and_cap11(): void
    {
        $r = $this->read(self::R);
        foreach (['AST-022', 'AST-023'] as $id) {
            $this->assertStringContainsString($id, $r, "{$id} absent from the registry");
        }
        $this->assertMatchesRegularExpression('/id: AST-022.*?component: CMP-006.*?capability: CAP-11/s', $r);
        $this->assertMatchesRegularExpression('/id: AST-023.*?component: CMP-006.*?capability: CAP-11/s', $r);
    }

    // ── R8 · it refuses to review its own authorship ───────────────────────
    public function test_r8_agent_refuses_to_review_its_own_work(): void
    {
        $agent = $this->read(self::AGENT);
        $this->assertMatchesRegularExpression('/authored|your own|review work you authored/i', $agent, 'no self-review bar');
        $this->assertFileExists($this->root . '/' . self::ROLE);
    }
}
