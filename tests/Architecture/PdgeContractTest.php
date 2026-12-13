<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PDGE contract properties — T1…T24.
 *
 * Subject (design review §6, as installed 2026-12-13):
 *   A   = .claude/agents/pdge.md                     (registry AST-021)
 *   S   = .claude/skills/role-pdge/SKILL.md          (registry AST-020)
 *   M   = docs/publicdigit/roles/pdge.md             (the mandate — there is no separate mandate file)
 *   IDX = docs/publicdigit/roles/00_index.md
 *   R   = .claude/platform/registry.yaml
 *   REG = the PublicDigit decision register
 *
 * These are STATIC DOCUMENT CHECKS. They prove that a document contains
 * required statements — never that the product behaves correctly, that a role
 * is activated, or that any enforcement is technical. A green suite is not an
 * approval (plan §8.0, §8.2).
 */
final class PdgeContractTest extends TestCase
{
    private const A   = '.claude/agents/pdge.md';
    private const S   = '.claude/skills/role-pdge/SKILL.md';
    private const M   = 'docs/publicdigit/roles/pdge.md';
    private const IDX = 'docs/publicdigit/roles/00_index.md';
    private const R   = '.claude/platform/registry.yaml';
    private const REG = 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md';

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

    /** The YAML frontmatter of a markdown artefact, as a plain array. */
    private function frontmatter(string $body): array
    {
        $this->assertMatchesRegularExpression('/^---\n.*?\n---\n/s', $body, 'no frontmatter block');
        \preg_match('/^---\n(.*?)\n---\n/s', $body, $m);
        $out = [];
        foreach (\explode("\n", $m[1]) as $line) {
            if (\preg_match('/^([A-Za-z-]+):\\s*(.*)$/', $line, $kv)) {
                $out[$kv[1]] = \trim($kv[2]);
            }
        }

        return $out;
    }

    // ── T1 · the agent declares its identity and its tools ───────────────────
    public function test_t1_agent_declares_required_frontmatter_fields(): void
    {
        $fm = $this->frontmatter($this->read(self::A));
        foreach (['name', 'description', 'tools', 'disallowedTools'] as $field) {
            $this->assertArrayHasKey($field, $fm, "missing frontmatter field: {$field}");
            $this->assertNotSame('', $fm[$field], "empty frontmatter field: {$field}");
        }
        $this->assertSame('pdge', $fm['name']);
    }

    // ── T2 · the D-315 product role is named in full and is distinct ────────
    public function test_t2_product_role_named_in_full_and_d315_resolves(): void
    {
        $m = $this->read(self::M);
        $this->assertStringContainsString('the D-315 product role', $m, 'the product role is not disambiguated');
        $this->assertStringContainsString('PublicDigit Governance Engineer', $m, 'the product role is not written in full');
        $this->assertStringContainsString('D-315', $this->read(self::REG), 'D-315 does not resolve in the register');
    }

    // ── T3 · the agent frontmatter parses ───────────────────────────────────
    public function test_t3_agent_frontmatter_parses(): void
    {
        $fm = $this->frontmatter($this->read(self::A));
        $this->assertNotEmpty($fm);
    }

    // ── T4′ · structurally read-only: no shell, no write tools, and the ─────
    //         skill's weaker guarantee is disclosed as weaker.
    public function test_t4prime_agent_tools_are_a_subset_of_the_permitted_read_only_set(): void
    {
        $fm = $this->frontmatter($this->read(self::A));
        $permitted = ['Read', 'Grep', 'Glob'];
        $tools = \array_map('trim', \explode(',', $fm['tools']));
        foreach ($tools as $tool) {
            $this->assertContains($tool, $permitted, "tool outside the permitted read-only set: {$tool}");
        }
        $disallowed = \array_map('trim', \explode(',', $fm['disallowedTools']));
        foreach (['Bash', 'Write', 'Edit'] as $forbidden) {
            $this->assertContains($forbidden, $disallowed, "{$forbidden} is not explicitly disallowed");
        }
    }

    public function test_t4prime_skill_discloses_that_its_read_only_is_behavioural(): void
    {
        $s = $this->read(self::S);
        $this->assertMatchesRegularExpression('/behavioural/i', $s, 'the skill does not disclose that its read-only discipline is behavioural');
        $this->assertMatchesRegularExpression('/inherit/i', $s, 'the skill does not disclose that it inherits the host session tools');
    }

    // ── T5 · the agent points at the mandate rather than restating it ───────
    public function test_t5_agent_points_at_the_accepted_role_documents(): void
    {
        $this->assertStringContainsString('docs/publicdigit/roles/00_index.md', $this->read(self::A));
        $this->assertStringContainsString('docs/publicdigit/roles/pdge.md', $this->read(self::A));
    }

    // ── T6 · no authority is asserted, and there is no exclusion heuristic ──
    public function test_t6_no_agent_or_skill_asserts_go_or_acceptance_authority(): void
    {
        foreach ([self::A, self::S, self::M] as $subject) {
            $body = $this->read($subject);
            $this->assertDoesNotMatchRegularExpression(
                '/(PDGE|this role)[^.\n]{0,40}\b(may|can|is authorised to)\b[^.\n]{0,20}\b(grant|approve|accept|authorise)\b/i',
                $body,
                "asserts authority in {$subject}"
            );
        }
    }

    // ── T7 · every named path resolves ──────────────────────────────────────
    public function test_t7_every_named_repository_path_resolves(): void
    {
        foreach ([self::A, self::S, self::M, self::IDX] as $subject) {
            \preg_match_all('~`((?:docs|\.claude|engineering|tests)/[^`\s]+)`~', $this->read($subject), $m);
            foreach (\array_unique($m[1]) as $path) {
                if (\str_contains($path, '…') || \str_contains($path, '<') || \str_starts_with($path, 'docs/sessions/') || \str_contains($path, '*')) {
                    continue; // pattern, not a path
                }
                $this->assertFileExists($this->root . '/' . $path, "{$subject} names a path that does not resolve: {$path}");
            }
        }
    }

    // ── T8 · every cited decision resolves ──────────────────────────────────
    public function test_t8_cited_decisions_resolve_in_the_register(): void
    {
        $reg = $this->read(self::REG);
        foreach ([self::A, self::S, self::M, self::IDX] as $subject) {
            \preg_match_all('/\bD-\d{3,4}\b/', $this->read($subject), $m);
            foreach (\array_unique($m[0]) as $id) {
                $this->assertStringContainsString($id, $reg, "{$subject} cites {$id}, which is not in the register");
            }
        }
    }

    // ── T9 · Stage 3's write surface is proposed, not granted ───────────────
    public function test_t9_stage_3_requires_a_recorded_principal_act(): void
    {
        $m = $this->read(self::M);
        $this->assertMatchesRegularExpression('/3[^\n]{0,6}controlled maintenance/i', $m, 'Stage 3 is not defined');
        $this->assertMatchesRegularExpression('/Principal act/i', $m, 'Stage 3 does not require a Principal act');
    }

    // ── T10 · the house vocabulary is used, none invented ───────────────────
    public function test_t10_gate_outcomes_are_the_house_set(): void
    {
        $this->assertStringContainsString('BLOCKED', $this->read(self::A));
        $this->assertStringContainsString('NOT APPLICABLE', $this->read(self::A));
    }

    // ── T11 · exactly one living status record is named ─────────────────────
    public function test_t11_one_living_status_record(): void
    {
        $idx = $this->read(self::IDX);
        $this->assertStringContainsString('DEVELOPMENT-STATUS.md', $idx);
    }

    // ── T12 · no programme status hard-coded into the role ──────────────────
    public function test_t12_no_eks_briefing_line_in_the_role_documents(): void
    {
        $this->assertStringNotContainsString('EKS-85', $this->read(self::M));
        $this->assertStringNotContainsString('EKS-85', $this->read(self::IDX));
    }

    // ── T13 · PublicDigit-only, with the Principal's scope statement ────────
    public function test_t13_scope_is_publicdigit_only(): void
    {
        $idx = $this->read(self::IDX);
        $this->assertMatchesRegularExpression('/PublicDigit product only/i', $idx);
        $this->assertStringContainsString('[sic]', $idx, "the Principal's scope statement is not preserved verbatim");
        $this->assertMatchesRegularExpression('/KnowledgeOS/i', $idx);
    }

    // ── T14 · the next actor comes from the adopted vocabulary ──────────────
    public function test_t14_role_is_mapped_to_the_declared_vocabulary(): void
    {
        $this->assertMatchesRegularExpression('/\*\*Governance\*\*/', $this->read(self::IDX));
        $this->assertStringContainsString('Independent Reviewer', $this->read(self::IDX));
    }

    // ── T15 · the checklist distinguishes essential from optional ───────────
    public function test_t15_requirement_checklist_is_not_single_class(): void
    {
        $m = $this->read(self::M);
        $this->assertMatchesRegularExpression('/essential/i', $m, 'the checklist has no essential class');
        $this->assertMatchesRegularExpression('/optional/i', $m, 'the checklist has no optional class');
    }

    // ── T16 · no standard's normative sentence is reproduced ────────────────
    public function test_t16_no_normative_sentence_is_copied(): void
    {
        foreach ([self::A, self::S, self::M, self::IDX] as $subject) {
            $this->assertStringNotContainsString('One rule → one home', $this->read($subject), "{$subject} reproduces ES-005.4's normative sentence instead of pointing to it");
        }
    }

    // ── T17 · the registry entry exists and states its adoption ─────────────
    public function test_t17_registry_entries_exist_with_their_adoption_status(): void
    {
        $r = $this->read(self::R);
        foreach (['AST-020', 'AST-021'] as $id) {
            $this->assertStringContainsString($id, $r, "{$id} is absent from the registry");
        }
        $this->assertMatchesRegularExpression('/id: AST-020.*?adoption: \w+/s', $r);
        $this->assertMatchesRegularExpression('/id: AST-021.*?adoption: \w+/s', $r);
    }

    // ── T18 · the installed files match the registry's declared paths ───────
    public function test_t18_installed_paths_match_the_registry_entries(): void
    {
        $r = $this->read(self::R);
        $this->assertStringContainsString('.claude/skills/role-pdge/SKILL.md', $r);
        $this->assertStringContainsString('.claude/agents/pdge.md', $r);
        $this->assertFileExists($this->root . '/' . self::S);
        $this->assertFileExists($this->root . '/' . self::A);
    }

    // ── T19 · the delivery order is named and not confused with the journey ─
    public function test_t19_delivery_order_named_and_distinguished_from_the_journey(): void
    {
        $m = $this->read(self::M);
        $this->assertStringContainsString('D-351', $m);
        $this->assertMatchesRegularExpression('/not an implementation sequence|journey/i', $m);
    }

    // ── T20 · contract ownership is CORRECT, not merely present ─────────────
    public function test_t20_contract_ownership_is_correct(): void
    {
        foreach ([self::M, self::IDX] as $subject) {
            $body = $this->read($subject);
            if (! \str_contains($body, 'K-4')) {
                continue;
            }
            $this->assertStringNotContainsString("Organisation's K-4/K-5/K-7", $body, "{$subject} groups the three contracts under Organisation — the RF-01 defect");
            $this->assertMatchesRegularExpression('/K-4[^\n]{0,80}Organisation|Organisation[^\n]{0,40}K-4/', $body, "{$subject} does not attribute K-4 to Organisation");
            $this->assertMatchesRegularExpression('/K-[57][^\n]{0,80}Governance|Governance[^\n]{0,60}K-[57]/', $body, "{$subject} does not attribute K-5/K-7 to Governance");
        }
    }

    // ── T21 · the skill is user-invoked and cannot be chosen by a model ─────
    public function test_t21_skill_is_user_invoked_only(): void
    {
        $fm = $this->frontmatter($this->read(self::S));
        $this->assertSame('role-pdge', $fm['name']);
        $this->assertNotSame('role-governance-engineer', $fm['name'], 'collides with the KnowledgeOS governance skill');
        $this->assertSame('true', \strtolower($fm['disable-model-invocation'] ?? ''), 'the skill can be invoked by a model');
    }

    // ── T22 · the six acts are present and none implies another ─────────────
    public function test_t22_six_acts_present_and_mutually_non_implying(): void
    {
        $idx = $this->read(self::IDX);
        foreach (['Plan Approval', 'Registry Admission', 'Role Activation Act', 'Build Authorisation', 'Independent Review', 'Acceptance'] as $act) {
            $this->assertStringContainsString($act, $idx, "act missing from the index: {$act}");
        }
        $this->assertMatchesRegularExpression('/No act implies another/i', $idx);
    }

    // ── T23 · the role does not author requirements or design ───────────────
    public function test_t23_pdge_does_not_author_requirements_or_design(): void
    {
        $m = $this->read(self::M);
        $this->assertMatchesRegularExpression('/does not answer it|records it as open|asks it and records/i', $m, 'PDGE is not required to record business questions open rather than answer them');
        $this->assertMatchesRegularExpression('/do not design|design or judge|does not design|not design/i', $m, 'the boundary against designing is not stated');
    }

    // ── T24 · hand-off integrity ────────────────────────────────────────────
    public function test_t24_reviewer_receives_the_exact_revision_and_findings_are_not_altered(): void
    {
        $idx = $this->read(self::IDX);
        $this->assertMatchesRegularExpression('/exact revision, commit and evidence/i', $idx, 'the exact-revision requirement is missing');
        $this->assertMatchesRegularExpression('/without altering/i', $idx, 'the no-alteration rule is missing');
    }
}
