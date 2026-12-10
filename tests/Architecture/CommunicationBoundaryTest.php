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

    /**
     * The forbidden tables (C-0b, C0R-4: the membership family, the user-linked tables and the whole legacy newsletter),
     * listed exactly as in database/migrations and app/Models on 2026-12-10 — no wildcard, so Communication's own
     * columns such as `newsletter_series_id` stay free (C0bR-4).
     */
    private const TABLES = 'members|users|election_memberships|committee_member_projection|member_directories|member_import_jobs'
        . '|membership_(applications|fees|payments|renewals|types)|organisation_users|user_organisation_roles'
        . '|organisation_newsletters|newsletter_(attachments|audit_logs|recipients)|org_membership\\w*';

    /** The legacy application namespaces whose subtrees hold banned classes (C0R-2, C0bR-1). */
    private const LEGACY = 'Models|Services|Jobs|Mail|Events|Listeners|Http|Exceptions|Notifications|Policies';

    /**
     * @var array<string, string> rule name => regular expression (TABLES and LEGACY are spliced in by forbiddenIn).
     * Namespace rules are case-insensitive because PHP class names are (C0bR-3).
     */
    private const FORBIDDEN = [
        'a Membership type' => '/App\\\\{1,2}Contexts\\\\{1,2}Membership\\b/i',
        // C0R-1, C0bR-1, C0bR-2: grouping, aliasing or importing a namespace hides the target from the rules below.
        // Grouped anywhere below another context or a legacy namespace; an alias of a context or legacy namespace;
        // an import of the contexts root, of one context, or of a legacy root. (Deeper namespace imports: forbiddenIn.)
        'a grouped or aliased import' => '/App\\\\{1,2}(?:Contexts\\\\{1,2}+(?!(?:Shared|Communication)\\\\)|(?:LEGACY)\\\\{1,2})[\\w\\\\]*\\{'
            . '|\\buse\\s+\\\\?App\\\\{1,2}(?:Contexts(?!\\\\{1,2}(?:Shared|Communication)\\\\)|(?:LEGACY)\\b)[\\w\\\\]*\\s+as\\b'
            . '|\\buse\\s+\\\\?App\\\\{1,2}(?:Contexts(?:\\\\{1,2}\\w+)?|(?:LEGACY))\\s*;/i',
        // C0R-6: only another context's Application (published) contracts may be named, even by adapters (D-408)
        'another context\'s Domain or Infrastructure' => '/App\\\\{1,2}Contexts\\\\{1,2}(?!Shared\\b|Communication\\b)\\w+\\\\{1,2}(Domain|Infrastructure)\\b/i',
        // C0R-4: the membership family and the login-address / user-linked models
        'a membership or login-address model' => '/App\\\\{1,2}Models\\\\{1,2}(Member\\w*|ElectionMembership|CommitteeMemberProjection|User|OrganisationUser|UserOrganisationRole)\\b/i',
        // C0R-2: the whole legacy newsletter subsystem (not App\Contexts: Governance's K-5 act `sendNewsletter` stays allowed)
        'a legacy newsletter class' => '/App\\\\{1,2}(LEGACY)\\\\{1,2}[\\w\\\\]*Newsletter/i',
        'a membership ledger table' => '/org_membership/i',
        // C0R-3: an optional schema prefix and an optional alias
        'a forbidden table, quoted' => '/([\'"`])(public\\.)?(TABLES)(\\s+as\\s+\\w+)?\\1/i',
        'a forbidden table, in SQL' => '/\\b(from|join|into|update|table)\\s+[\'"`]?(public[\'"`]?\\.[\'"`]?)?(TABLES)\\b/i',
    ];

    /** The rule shared by the test of the tree and the test of the scanner. @return list<string> the rules a source breaks */
    public static function forbiddenIn(string $source): array
    {
        $broken = [];
        foreach (self::FORBIDDEN as $name => $pattern) {
            if (preg_match(str_replace(['TABLES', 'LEGACY'], [self::TABLES, self::LEGACY], $pattern), $source) === 1) {
                $broken[] = $name;
            }
        }
        // C0bR-1: a deeper namespace import (`use App\Http\Controllers;`) is recognised by the folder it names; import
        // classes, never namespaces
        if (!in_array('a grouped or aliased import', $broken, true)
            && preg_match_all('/\\buse\\s+\\\\?App((?:\\\\\\w+)+)\\s*;/i', $source, $m) > 0) {
            foreach ($m[1] as $sub) {
                if (is_dir(dirname(__DIR__, 2) . '/app' . str_replace('\\', '/', $sub))) {
                    $broken[] = 'a grouped or aliased import';
                    break;
                }
            }
        }

        return $broken;
    }

    /** @return list<string> the other contexts a non-Infrastructure PHP source imports or names (Shared and Communication are allowed) */
    public static function otherContextsIn(string $source): array
    {
        // C0R-1: no trailing separator; strings with double backslashes. C0bR-3: case-insensitive, like PHP class names
        preg_match_all('/App\\\\{1,2}Contexts\\\\{1,2}(\\w+)/i', $source, $m);

        return array_values(array_unique(array_filter(
            $m[1],
            static fn (string $context): bool => !in_array(strtolower($context), ['communication', 'shared'], true),
        )));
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
        yield 'legacy Member model' => ["<?php\nuse App\\Models\\Member;\n", 'a membership or login-address model'];
        yield 'User model (login address)' => ["<?php\n\$u = \\App\\Models\\User::find(1);\n", 'a membership or login-address model'];
        yield 'legacy newsletter model' => ["<?php\nuse App\\Models\\OrganisationNewsletter;\n", 'a legacy newsletter class'];
        yield 'legacy newsletter service' => ["<?php\nuse App\\Services\\NewsletterService;\n", 'a legacy newsletter class'];
        yield 'ledger table' => ["<?php\n\$db->select('SELECT 1 FROM org_memberships');\n", 'a membership ledger table'];
        yield 'members table, query builder' => ["<?php\nDB::table('members')->get();\n", 'a forbidden table, quoted'];
        yield 'users table, query builder' => ["<?php\nDB::table(\"users\")->pluck('email');\n", 'a forbidden table, quoted'];
        yield 'legacy recipients table' => ["<?php\nDB::table('newsletter_recipients');\n", 'a forbidden table, quoted'];
        yield 'members table, raw SQL' => ["<?php\n\$db->select('SELECT email FROM members WHERE id = ?');\n", 'a forbidden table, in SQL'];
        yield 'users table, raw SQL join' => ["<?php\n\$sql = \"select * from x join users on users.id = x.user_id\";\n", 'a forbidden table, in SQL'];
        // C-0b (C0R-1): grouped and aliased imports
        yield 'grouped Membership import (C0R-1)' => ["<?php\nuse App\\Contexts\\{Membership\\Domain\\X};\n", 'a grouped or aliased import'];
        yield 'grouped import of any context (C0R-1)' => ["<?php\nuse App\\Contexts\\{Organisation\\Application\\Published\\MembersOfScopeAsAt};\n", 'a grouped or aliased import'];
        yield 'namespace alias of the contexts root (C0R-1)' => ["<?php\nuse App\\Contexts as C;\n\$x = new C\\Governance\\X();\n", 'a grouped or aliased import'];
        yield 'namespace import of a context (C0R-1)' => ["<?php\nuse App\\Contexts\\Organisation;\n", 'a grouped or aliased import'];
        yield 'namespace alias of a context (C0R-1)' => ["<?php\nuse App\\Contexts\\Organisation as O;\n", 'a grouped or aliased import'];
        // C-0b (C0R-6): another context's inner layers, even in Infrastructure
        yield 'another context\'s Domain (C0R-6)' => ["<?php\nuse App\\Contexts\\Organisation\\Domain\\Person\\PersonRecord;\n", 'another context\'s Domain or Infrastructure'];
        yield 'another context\'s Infrastructure (C0R-6)' => ["<?php\n\$c = 'App\\\\Contexts\\\\Governance\\\\Infrastructure\\\\X';\n", 'another context\'s Domain or Infrastructure'];
        // C-0b (C0R-2): the whole legacy newsletter subsystem
        yield 'legacy freeze class (C0R-9)' => ["<?php\nuse App\\Services\\LegacyNewsletterFreeze;\n", 'a legacy newsletter class'];
        yield 'legacy job (C0R-2)' => ["<?php\nuse App\\Jobs\\SendNewsletterBatchJob;\n", 'a legacy newsletter class'];
        yield 'legacy dispatch job (C0R-2)' => ["<?php\nuse App\\Jobs\\DispatchNewsletterBatchJob;\n", 'a legacy newsletter class'];
        yield 'legacy mailable (C0R-2)' => ["<?php\nuse App\\Mail\\OrganisationNewsletterMail;\n", 'a legacy newsletter class'];
        yield 'legacy event (C0R-2)' => ["<?php\nuse App\\Events\\Newsletter\\NewsletterEmailSent;\n", 'a legacy newsletter class'];
        yield 'legacy listener (C0R-2)' => ["<?php\nuse App\\Listeners\\Newsletter\\UpdateNewsletterCounters;\n", 'a legacy newsletter class'];
        yield 'legacy controller (C0R-2)' => ["<?php\nuse App\\Http\\Controllers\\Membership\\OrganisationNewsletterController;\n", 'a legacy newsletter class'];
        yield 'legacy unsubscribe controller (C0R-2)' => ["<?php\nuse App\\Http\\Controllers\\NewsletterUnsubscribeController;\n", 'a legacy newsletter class'];
        yield 'legacy exception (C0R-2)' => ["<?php\nuse App\\Exceptions\\InvalidNewsletterStateException;\n", 'a legacy newsletter class'];
        yield 'legacy recipient model (C0R-2)' => ["<?php\nuse App\\Models\\NewsletterRecipient;\n", 'a legacy newsletter class'];
        // C-0b (C0R-4): the membership family and the user-linked models
        yield 'ElectionMembership model (C0R-4)' => ["<?php\nuse App\\Models\\ElectionMembership;\n", 'a membership or login-address model'];
        yield 'MembershipFee model (C0R-4)' => ["<?php\nuse App\\Models\\MembershipFee;\n", 'a membership or login-address model'];
        yield 'MemberImportJob model (C0R-4)' => ["<?php\nuse App\\Models\\MemberImportJob;\n", 'a membership or login-address model'];
        yield 'CommitteeMemberProjection model (C0R-4)' => ["<?php\nuse App\\Models\\CommitteeMemberProjection;\n", 'a membership or login-address model'];
        yield 'OrganisationUser model (C0R-4)' => ["<?php\nuse App\\Models\\OrganisationUser;\n", 'a membership or login-address model'];
        yield 'UserOrganisationRole model (C0R-4)' => ["<?php\nuse App\\Models\\UserOrganisationRole;\n", 'a membership or login-address model'];
        yield 'User ::class (C0R-1)' => ["<?php\n\$c = \\App\\Models\\User::class;\n", 'a membership or login-address model'];
        // C-0b (C0R-3, C0R-4, C0R-9): table forms
        yield 'users with an alias (C0R-3)' => ["<?php\nDB::table('users as u')->get();\n", 'a forbidden table, quoted'];
        yield 'schema-qualified users in SQL (C0R-3)' => ["<?php\n\$db->select('select * from public.users');\n", 'a forbidden table, in SQL'];
        yield 'schema-qualified members, quoted (C0R-3)' => ["<?php\nDB::table('public.members');\n", 'a forbidden table, quoted'];
        yield 'Eloquent $table = members (C0R-1)' => ["<?php\nprotected \$table = 'members';\n", 'a forbidden table, quoted'];
        yield 'Schema::table members (C0R-1)' => ["<?php\nSchema::table('members', fn () => null);\n", 'a forbidden table, quoted'];
        yield 'election_memberships (C0R-9)' => ["<?php\nDB::table('election_memberships');\n", 'a forbidden table, quoted'];
        yield 'backtick-quoted users (C0R-9)' => ["<?php\n\$sql = 'select 1 from x where `users`.id = 1';\n", 'a forbidden table, quoted'];
        yield 'INTO members (C0R-9)' => ["<?php\n\$sql = 'insert into members (id) values (1)';\n", 'a forbidden table, in SQL'];
        yield 'UPDATE users (C0R-9)' => ["<?php\n\$sql = 'update users set name = 1';\n", 'a forbidden table, in SQL'];
        yield 'TABLE organisation_newsletters (C0R-9)' => ["<?php\n\$sql = 'truncate table organisation_newsletters';\n", 'a forbidden table, in SQL'];
        yield 'membership_fees table (C0R-4)' => ["<?php\nDB::table('membership_fees');\n", 'a forbidden table, quoted'];
        yield 'member_directories table (C0R-4)' => ["<?php\n\$db->select('select * from member_directories');\n", 'a forbidden table, in SQL'];
        yield 'organisation_users table (C0R-4)' => ["<?php\nDB::table('organisation_users');\n", 'a forbidden table, quoted'];
        yield 'user_organisation_roles table (C0R-4)' => ["<?php\nDB::table('user_organisation_roles');\n", 'a forbidden table, quoted'];
        yield 'committee_member_projection table (C0R-4)' => ["<?php\nDB::table('committee_member_projection');\n", 'a forbidden table, quoted'];
        yield 'newsletter_audit_logs table (C0R-4)' => ["<?php\nDB::table('newsletter_audit_logs');\n", 'a forbidden table, quoted'];
        // C-0b (C0R-5): the SQL rule fails closed on prose that reads like SQL — documented, intended
        yield 'prose that reads like SQL fails closed (C0R-5)' => ["<?php\n// read from members of the scope\n", 'a forbidden table, in SQL'];
        // C-0b re-check (C0bR-1): grouping, aliasing and namespace imports of the legacy application namespaces
        yield 'grouped model import (C0bR-1)' => ["<?php\nuse App\\Models\\{User, Member};\n", 'a grouped or aliased import'];
        yield 'grouped model import, leading slash (C0bR-1)' => ["<?php\nuse \\App\\Models\\{User};\n", 'a grouped or aliased import'];
        yield 'aliased models namespace (C0bR-1)' => ["<?php\nuse App\\Models as M;\n\$u = M\\User::find(1);\n", 'a grouped or aliased import'];
        yield 'models namespace import (C0bR-1)' => ["<?php\nuse App\\Models;\n\$u = Models\\User::find(1);\n", 'a grouped or aliased import'];
        yield 'grouped legacy job import (C0bR-1)' => ["<?php\nuse App\\Jobs\\{SendNewsletterBatchJob};\n", 'a grouped or aliased import'];
        yield 'grouped legacy service import (C0bR-1)' => ["<?php\nuse App\\Services\\{NewsletterService};\n", 'a grouped or aliased import'];
        yield 'deeper namespace import (C0bR-1)' => ["<?php\nuse App\\Http\\Controllers;\n\$c = Controllers\\NewsletterUnsubscribeController::class;\n", 'a grouped or aliased import'];
        yield 'aliased deeper namespace (C0bR-1)' => ["<?php\nuse App\\Http\\Controllers as C;\n", 'a grouped or aliased import'];
        // C0bR-2: a grouped import nested below another context
        yield 'nested grouped import below a context (C0bR-2)' => ["<?php\nuse App\\Contexts\\Organisation\\{Domain\\Person\\PersonRecord};\n", 'a grouped or aliased import'];
        // C0bR-3: PHP class names are case-insensitive
        yield 'lower-case Membership (C0bR-3)' => ["<?php\nuse App\\Contexts\\membership\\Application\\X;\n", 'a Membership type'];
        yield 'lower-case Domain layer (C0bR-3)' => ["<?php\nuse App\\Contexts\\Organisation\\domain\\X;\n", 'another context\'s Domain or Infrastructure'];
        yield 'lower-case models (C0bR-3)' => ["<?php\nuse App\\models\\User;\n", 'a membership or login-address model'];
        yield 'lower-case root (C0bR-3)' => ["<?php\nuse app\\contexts\\Membership\\X;\n", 'a Membership type'];
        yield 'lower-case legacy job (C0bR-3)' => ["<?php\nuse App\\jobs\\SendNewsletterBatchJob;\n", 'a legacy newsletter class'];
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
        // C-0b (C0R-1): no trailing separator needed; double backslashes in strings
        $this->assertSame(['Organisation'], self::otherContextsIn("<?php\nuse App\\Contexts\\Organisation;\n"));
        $this->assertSame(['Organisation'], self::otherContextsIn("<?php\n\$c = 'App\\\\Contexts\\\\Organisation\\\\Application\\\\Published\\\\X';\n"));
    }

    public function test_allowed_context_references_are_not_flagged_by_the_layer_or_import_rules(): void
    {
        foreach ([
            "<?php\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;\n",                       // Shared's Domain is allowed (A-6)
            "<?php\nuse App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\n",                     // its own layers
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\PersonContactQuery;\n",     // a published read (adapter-only rule applies separately)
            "<?php\n\$t = 'communication_newsletter_deliveries';\n\$sql = 'select * from communication_newsletter_deliveries';\n", // its own tables
            "<?php\nuse App\\Contexts\\Governance\\Application\\Organisational\\FunctionalAct;\n\$a = FunctionalAct::sendNewsletter('s', \$u);\n", // K-5's act name is not legacy
            "<?php\n\$table->foreignId('newsletter_series_id');\n\$table->string('newsletter_issue_title');\n", // C0bR-4: Communication's own columns
            "<?php\nuse App\\Contexts\\Communication\\Domain\\{Issue, Series};\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId as T;\n", // own and Shared groupings/aliases
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n\$x = \$q->membersOf(\$t, \$u, 1);\n", // `members` as an identifier
        ] as $source) {
            $this->assertSame([], self::forbiddenIn($source), $source);
        }
    }
}
