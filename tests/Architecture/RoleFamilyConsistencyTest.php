<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * Role-family consistency — F1…F6.
 *
 * The per-role suites each check one asset in isolation. This one checks the
 * family against itself, because the class of defect they cannot catch is
 * **drift between roles**: a guarantee described in different words, a field
 * convention applied to three entries and forgotten in a fourth, a decision
 * cited in one and not another.
 *
 * A8 on PD-Architect was exactly this, and was found by accident. This makes it
 * deliberate.
 */
final class RoleFamilyConsistencyTest extends TestCase
{
    /** The PublicDigit assets, by id, and whether each has a skill file. */
    private const R = '.claude/platform/registry.yaml';

    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = \dirname(__DIR__, 2);
    }

    private function registry(): array
    {
        $raw = (string) file_get_contents($this->root . '/' . self::R);

        return ['raw' => $raw];
    }

    /** The PublicDigit lane's assets, by id. Enumerated, not inferred from a path. */
    private const LANE = ['AST-020', 'AST-021', 'AST-022', 'AST-023', 'AST-024'];

    private function publicDigitEntries(string $raw): array
    {
        \preg_match_all('/  - id: (AST-\d+)\n(.*?)(?=\n  - id: |\z)/s', $raw, $m, PREG_SET_ORDER);
        $out = [];
        foreach ($m as $e) {
            if (\in_array($e[1], self::LANE, true)) {
                $out[$e[1]] = $e[2];
            }
        }

        return $out;
    }

    // ── F1 · state lives in fields, never in prose ─────────────────────────
    public function test_f1_no_state_claims_in_publicdigit_notes(): void
    {
        $entries = $this->publicDigitEntries($this->registry()['raw']);
        $this->assertNotEmpty($entries, 'no PublicDigit entries found');

        $stateWords = ['activated', 'not activated', 'admitted', 'installed', 'approved by the arb', 'file does not exist'];
        foreach ($entries as $id => $body) {
            \preg_match('/    notes: "(.*)"/', $body, $n);
            $notes = \strtolower($n[1] ?? '');
            foreach ($stateWords as $word) {
                $this->assertStringNotContainsString($word, $notes, "{$id}: state claim '{$word}' found in notes — state belongs in adoption:/entry_approved: or a dated act");
            }
        }
    }

    // ── F2 · every PublicDigit entry carries the same trace fields ─────────
    public function test_f2_every_entry_carries_the_five_question_trace(): void
    {
        foreach ($this->publicDigitEntries($this->registry()['raw']) as $id => $body) {
            foreach (['component:', 'capability:', 'context:', 'principle:', 'decision:', 'adr:'] as $field) {
                $this->assertStringContainsString($field, $body, "{$id} is missing trace field {$field}");
            }
        }
    }

    // ── F3 · the family describes its guarantees in one vocabulary ─────────
    public function test_f3_every_role_file_declares_its_guarantee_in_the_same_terms(): void
    {
        $files = [
            '.claude/skills/role-pdge/SKILL.md'                => false,
            '.claude/agents/pdge.md'                           => true,
            '.claude/skills/role-pd-reviewer/SKILL.md'         => false,
            '.claude/agents/pd-reviewer.md'                    => true,
            '.claude/skills/role-pd-architect/SKILL.md'        => false,
        ];
        foreach ($files as $file => $structural) {
            $body = \strtolower((string) file_get_contents($this->root . '/' . $file));
            if ($structural) {
                // an agent's guarantee IS structural — that is the whole reason it is an agent
                $this->assertMatchesRegularExpression('/structural/', $body, "{$file} claims a guarantee but does not call it structural");
                $this->assertMatchesRegularExpression('/no shell|no write tools/', $body, "{$file} claims structural read-only but does not state what is missing");
            } else {
                // a skill inherits the host tools; it must say so in the family's word
                $this->assertMatchesRegularExpression('/behavioural/', $body, "{$file} does not use the family's term 'behavioural' for its weaker guarantee");
            }
        }
    }

    // ── F4 · one decision and one ADR across the lane ──────────────────────
    public function test_f4_the_lane_cites_one_decision_and_one_adr(): void
    {
        foreach ($this->publicDigitEntries($this->registry()['raw']) as $id => $body) {
            $this->assertMatchesRegularExpression('/decision: KOS-OPERATING-MODEL-001/', $body, "{$id} cites a different decision");
            $this->assertMatchesRegularExpression('/adr: ADR-AIP-01/', $body, "{$id} cites a different ADR");
        }
    }

    // ── F5 · every PublicDigit skill is user-invoked ───────────────────────
    public function test_f5_every_role_skill_is_user_invoked_only(): void
    {
        foreach (\glob($this->root . '/.claude/skills/role-pd*/SKILL.md') ?: [] as $file) {
            $body = (string) file_get_contents($file);
            $this->assertMatchesRegularExpression('/disable-model-invocation:\s*true/i', $body, \basename(\dirname($file)) . ' can be invoked by a model');
        }
    }

    // ── F6 · no role skill collides with another ───────────────────────────
    public function test_f6_no_role_skill_name_collides(): void
    {
        $names = [];
        foreach (\glob($this->root . '/.claude/skills/*/SKILL.md') ?: [] as $file) {
            \preg_match('/^name:\s*(.+)$/m', (string) file_get_contents($file), $m);
            $name = \trim($m[1] ?? '');
            $this->assertNotSame('', $name, "no name in {$file}");
            // check first, then build the message: interpolating $names[$name] eagerly
            // raises an undefined-key warning in the normal (passing) case.
            if (isset($names[$name])) {
                $this->fail("duplicate skill name {$name}: {$file} and {$names[$name]}");
            }
            $names[$name] = $file;
        }
    }
}
