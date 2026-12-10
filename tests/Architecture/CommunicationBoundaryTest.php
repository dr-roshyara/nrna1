<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-446 S-7 C-0 — the Communication boundary guard, the FIRST test of the context (plan Rev 2.4.1 Q-5; D-548;
 * ADR_20261210_1200; PBDIGIT-398's Communication half, S6-a of PBDIGIT-406).
 *
 * Communication receives standing only through Organisation's published reads (D-210; CR-02:37; M-TDD-01:77), never
 * the login address (D-354, D-179), and is a new build, never the legacy newsletter (D-310, D-312, D-331). In EVERY
 * file under app/Contexts/Communication (any layer, any extension) this guard forbids:
 *  - any Membership type (App\Contexts\Membership\…), App\Models\Member and the membership tables;
 *  - the login-address source: App\Models\User and the `users` table;
 *  - the legacy newsletter: its models, services and tables;
 * and, outside Communication's Infrastructure layer, any import of another context (only adapters may; plan §4.2).
 * Shared is allowed everywhere (A-6 keeps it a closed technical list). Every rule is proven by planted cases.
 * Deliberation's half and the per-symbol allowance stay in PBDIGIT-398.
 */
final class CommunicationBoundaryTest extends TestCase
{
    public const ROOT = 'app/Contexts/Communication';

    /** @var array<string, string> rule name => regular expression */
    private const FORBIDDEN = [
        'a Membership type' => '/App\\\\{1,2}Contexts\\\\{1,2}Membership\\b/',
        'a membership or login-address or legacy-newsletter model' => '/App\\\\{1,2}Models\\\\{1,2}(Member|User|OrganisationNewsletter|NewsletterRecipient|NewsletterAuditLog|NewsletterAttachment)\\b/',
        'the legacy newsletter service' => '/App\\\\{1,2}Services\\\\{1,2}(NewsletterService|LegacyNewsletterFreeze)\\b/',
        'a membership ledger table' => '/org_membership/i',
        'a forbidden table, quoted' => '/([\'"`])(members|users|organisation_newsletters|newsletter_recipients|newsletter_audit_logs|newsletter_attachments|election_memberships)\\1/i',
        'a forbidden table, in SQL' => '/\\b(from|join|into|update|table)\\s+[\'"`]?(members|users|organisation_newsletters|newsletter_recipients|newsletter_audit_logs|newsletter_attachments|election_memberships)\\b/i',
    ];

    /** The rule shared by the test of the tree and the test of the scanner. @return list<string> the rules a source breaks */
    public static function forbiddenIn(string $source): array
    {
        $broken = [];
        foreach (self::FORBIDDEN as $name => $pattern) {
            if (preg_match($pattern, $source) === 1) {
                $broken[] = $name;
            }
        }

        return $broken;
    }

    /** @return list<string> the other contexts a non-Infrastructure PHP source imports or names (Shared and Communication are allowed) */
    public static function otherContextsIn(string $source): array
    {
        preg_match_all('/\\\\?App\\\\Contexts\\\\(\\w+)\\\\/', $source, $m);

        return array_values(array_unique(array_diff($m[1], ['Communication', 'Shared'])));
    }

    /** @return array<string, string> path relative to the repository => contents, every file under ROOT */
    private static function files(): array
    {
        $root = dirname(__DIR__, 2);
        $out = [];
        if (!is_dir($root . '/' . self::ROOT)) {
            return $out;
        }
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/' . self::ROOT, \FilesystemIterator::SKIP_DOTS)) as $f) {
            if ($f->isFile()) {
                $out[substr($f->getPathname(), strlen($root) + 1)] = (string) file_get_contents($f->getPathname());
            }
        }
        ksort($out);

        return $out;
    }

    public function test_the_communication_context_exists_so_the_guard_is_never_vacuous(): void
    {
        $this->assertDirectoryExists(dirname(__DIR__, 2) . '/' . self::ROOT);
        $this->assertNotSame([], self::files(), 'the context has at least one file to scan');
    }

    public function test_no_communication_file_references_membership_the_login_address_or_the_legacy_newsletter(): void
    {
        $violations = [];
        foreach (self::files() as $path => $source) {
            foreach (self::forbiddenIn($source) as $rule) {
                $violations[] = "$path: $rule";
            }
        }

        $this->assertSame([], $violations, 'Communication receives standing only through Organisation (D-210), never the login address (D-354) and never the legacy newsletter (D-331)');
    }

    public function test_only_communication_infrastructure_imports_another_context(): void
    {
        $violations = [];
        foreach (self::files() as $path => $source) {
            if (str_ends_with($path, '.php') && !str_starts_with($path, self::ROOT . '/Infrastructure/')) {
                foreach (self::otherContextsIn($source) as $context) {
                    $violations[] = "$path: $context";
                }
            }
        }

        $this->assertSame([], $violations, 'only Communication Infrastructure adapters may import another context\'s published contract (plan §4.2)');
    }

    /** @return iterable<string, array{string, string}> planted source => the rule it must break */
    public static function planted(): iterable
    {
        yield 'Membership import' => ["<?php\nuse App\\Contexts\\Membership\\Domain\\Organisational\\Member;\n", 'a Membership type'];
        yield 'Membership FQCN in a string' => ["<?php\n\$c = 'App\\\\Contexts\\\\Membership\\\\Application\\\\Organisational\\\\CoverageKnownAt';\n", 'a Membership type'];
        yield 'legacy Member model' => ["<?php\nuse App\\Models\\Member;\n", 'a membership or login-address or legacy-newsletter model'];
        yield 'User model (login address)' => ["<?php\n\$u = \\App\\Models\\User::find(1);\n", 'a membership or login-address or legacy-newsletter model'];
        yield 'legacy newsletter model' => ["<?php\nuse App\\Models\\OrganisationNewsletter;\n", 'a membership or login-address or legacy-newsletter model'];
        yield 'legacy newsletter service' => ["<?php\nuse App\\Services\\NewsletterService;\n", 'the legacy newsletter service'];
        yield 'ledger table' => ["<?php\n\$db->select('SELECT 1 FROM org_memberships');\n", 'a membership ledger table'];
        yield 'members table, query builder' => ["<?php\nDB::table('members')->get();\n", 'a forbidden table, quoted'];
        yield 'users table, query builder' => ["<?php\nDB::table(\"users\")->pluck('email');\n", 'a forbidden table, quoted'];
        yield 'legacy recipients table' => ["<?php\nDB::table('newsletter_recipients');\n", 'a forbidden table, quoted'];
        yield 'members table, raw SQL' => ["<?php\n\$db->select('SELECT email FROM members WHERE id = ?');\n", 'a forbidden table, in SQL'];
        yield 'users table, raw SQL join' => ["<?php\n\$sql = \"select * from x join users on users.id = x.user_id\";\n", 'a forbidden table, in SQL'];
    }

    #[DataProvider('planted')]
    public function test_each_rule_detects_its_planted_case(string $source, string $rule): void
    {
        $this->assertContains($rule, self::forbiddenIn($source));
    }

    public function test_allowed_sources_are_not_flagged(): void
    {
        foreach ([
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n",   // a published read (the adapter-only rule applies separately)
            "<?php\n// members of the scope are read through Organisation's published query\n",          // prose, not a table
            "<?php\n\$t = 'communication_newsletter_deliveries';\n",                                     // Communication's own table
        ] as $source) {
            $this->assertSame([], self::forbiddenIn($source), $source);
        }
    }

    public function test_the_adapter_only_rule_detects_another_context_and_allows_shared(): void
    {
        $this->assertSame(['Organisation'], self::otherContextsIn("<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n"));
        $this->assertSame(['Governance'], self::otherContextsIn("<?php\n\$x = new \\App\\Contexts\\Governance\\Application\\Organisational\\X();\n"));
        $this->assertSame([], self::otherContextsIn("<?php\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;\nuse App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\n"));
    }
}
