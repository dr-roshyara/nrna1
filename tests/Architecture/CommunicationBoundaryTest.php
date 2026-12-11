<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Architecture\Support\CommunicationDependencyScan;

/**
 * PBDIGIT-446 — the Communication boundary guard, the FIRST test of the context (S-7 C-0, plan Rev 2.4.1 Q-5; D-548;
 * ADR_20261210_1200; PBDIGIT-398's Communication half, S6-a of PBDIGIT-406), resolving names since C-1a (plan
 * docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md Rev 2.4.11; D-551; GO-1, D-552).
 *
 * Communication receives standing only through Organisation's published reads (D-210; CR-02:37; M-TDD-01:77), never
 * the login address (D-354, D-179), and is a new build, never the legacy newsletter (D-310, D-312, D-331). Since C-1a the
 * tree test runs Tests\Architecture\Support\CommunicationDependencyScan, which parses every PHP file with php-parser's
 * NameResolver and classifies every resolved name by default deny (Communication, Shared, and — only in Infrastructure —
 * a type in CONSUMER_ALLOWLIST that is also in published-language.json); the prohibited inventory overrides publication;
 * a Domain file may name only Communication Domain, Shared Domain and PHP internals and call only Appendix A's functions.
 * The rules and their matrix live in the scan and in CommunicationDependencyScanTest; this class keeps the tree test,
 * the consumer allowlist, and C-0's 67 planted cases and allowed sources as regression (remapped to the scan's rule names;
 * four C-0 "allowed" assertions inverted on purpose — see the C-1a evidence, assertion-changes.md).
 */
final class CommunicationBoundaryTest extends TestCase
{
    public const ROOT = 'app/Contexts/Communication';

    /**
     * C-1a (plan Rev 2.4.11 §5.3): the other contexts' published contracts Communication explicitly consumes — exact
     * FQCNs, each also listed in published-language.json (L1), each an Application contract (L3). EMPTY in C-1: the
     * eleven Organisation types of ADR §2 item 2 are pending admission in C-2 after their A-3 listing. Admission: the
     * providing context lists the type (A-3); a Communication slice adds it here in the commit of the adapter that needs
     * it, with a planted case; review. Governance types only after G-1 (GOVERNANCE_ADMISSION, L4).
     *
     * @var list<string>
     */
    public const CONSUMER_ALLOWLIST = [];

    /** C-1a (§5.3, L4): G-1's decision ID once it records its published answers; until then no Governance entry. */
    public const GOVERNANCE_ADMISSION = null;

    /** Where C-0's planted snippets are scanned: the most permissive layer (what is flagged here is flagged everywhere). */
    private const PLANTED_PATH = 'app/Contexts/Communication/Infrastructure/Planted.php';

    private const INFRASTRUCTURE_PATH = 'app/Contexts/Communication/Infrastructure/Allowed.php';

    private const APPLICATION_PATH = 'app/Contexts/Communication/Application/Allowed.php';

    /** C-1a: the scan's rule for each C-0 planted case (remapped; the C-0 rule name stays in planted() for traceability). */
    private const C1A_RULE = [
        'Membership import' => 'rule 3: prohibited: `app\\contexts\\membership\\domain\\organisational\\member`',
        'Membership FQCN in a string' => 'rule 3: prohibited: `app\\contexts\\membership\\application\\organisational\\coverageknownat`',
        'legacy Member model' => 'rule 3: prohibited: `app\\models\\member`',
        'User model (login address)' => 'rule 3: prohibited: `app\\models\\user`',
        'legacy newsletter model' => 'rule 3: prohibited: `app\\models\\organisationnewsletter`',
        'legacy newsletter service' => 'rule 3: prohibited: `app\\services\\newsletterservice`',
        'ledger table' => '§5.4: ledger table',
        'members table, query builder' => '§5.4: table, quoted',
        'users table, query builder' => '§5.4: table, quoted',
        'legacy recipients table' => '§5.4: table, quoted',
        'members table, raw SQL' => '§5.4: table, in SQL',
        'users table, raw SQL join' => '§5.4: table, in SQL',
        'grouped Membership import (C0R-1)' => 'rule 3: prohibited: `app\\contexts\\membership\\domain\\x`',
        'grouped import of any context (C0R-1)' => 'rule 4: another context: `app\\contexts\\organisation\\application\\published\\membersofscopeasat`',
        'namespace alias of the contexts root (C0R-1)' => 'rule 4: another context: `app\\contexts\\governance\\x`',
        'namespace import of a context (C0R-1)' => 'rule 4: another context: `app\\contexts\\organisation`',
        'namespace alias of a context (C0R-1)' => 'rule 4: another context: `app\\contexts\\organisation`',
        'another context\'s Domain (C0R-6)' => 'rule 4: another context: `app\\contexts\\organisation\\domain\\person\\personrecord`',
        'another context\'s Infrastructure (C0R-6)' => 'rule 4: another context: `app\\contexts\\governance\\infrastructure\\x`',
        'legacy freeze class (C0R-9)' => 'rule 3: prohibited: `app\\services\\legacynewsletterfreeze`',
        'legacy job (C0R-2)' => 'rule 3: prohibited: `app\\jobs\\sendnewsletterbatchjob`',
        'legacy dispatch job (C0R-2)' => 'rule 3: prohibited: `app\\jobs\\dispatchnewsletterbatchjob`',
        'legacy mailable (C0R-2)' => 'rule 3: prohibited: `app\\mail\\organisationnewslettermail`',
        'legacy event (C0R-2)' => 'rule 3: prohibited: `app\\events\\newsletter\\newsletteremailsent`',
        'legacy listener (C0R-2)' => 'rule 3: prohibited: `app\\listeners\\newsletter\\updatenewslettercounters`',
        'legacy controller (C0R-2)' => 'rule 3: prohibited: `app\\http\\controllers\\membership\\organisationnewslettercontroller`',
        'legacy unsubscribe controller (C0R-2)' => 'rule 3: prohibited: `app\\http\\controllers\\newsletterunsubscribecontroller`',
        'legacy exception (C0R-2)' => 'rule 3: prohibited: `app\\exceptions\\invalidnewsletterstateexception`',
        'legacy recipient model (C0R-2)' => 'rule 3: prohibited: `app\\models\\newsletterrecipient`',
        'ElectionMembership model (C0R-4)' => 'rule 3: prohibited: `app\\models\\electionmembership`',
        'MembershipFee model (C0R-4)' => 'rule 3: prohibited: `app\\models\\membershipfee`',
        'MemberImportJob model (C0R-4)' => 'rule 3: prohibited: `app\\models\\memberimportjob`',
        'CommitteeMemberProjection model (C0R-4)' => 'rule 3: prohibited: `app\\models\\committeememberprojection`',
        'OrganisationUser model (C0R-4)' => 'rule 3: prohibited: `app\\models\\organisationuser`',
        'UserOrganisationRole model (C0R-4)' => 'rule 3: prohibited: `app\\models\\userorganisationrole`',
        'User ::class (C0R-1)' => 'rule 3: prohibited: `app\\models\\user`',
        'users with an alias (C0R-3)' => '§5.4: table, quoted',
        'schema-qualified users in SQL (C0R-3)' => '§5.4: table, in SQL',
        'schema-qualified members, quoted (C0R-3)' => '§5.4: table, quoted',
        'Eloquent $table = members (C0R-1)' => '§5.4: table, quoted',
        'Schema::table members (C0R-1)' => '§5.4: table, quoted',
        'election_memberships (C0R-9)' => '§5.4: table, quoted',
        'backtick-quoted users (C0R-9)' => '§5.4: table, quoted',
        'INTO members (C0R-9)' => '§5.4: table, in SQL',
        'UPDATE users (C0R-9)' => '§5.4: table, in SQL',
        'TABLE organisation_newsletters (C0R-9)' => '§5.4: table, in SQL',
        'membership_fees table (C0R-4)' => '§5.4: table, quoted',
        'member_directories table (C0R-4)' => '§5.4: table, in SQL',
        'organisation_users table (C0R-4)' => '§5.4: table, quoted',
        'user_organisation_roles table (C0R-4)' => '§5.4: table, quoted',
        'committee_member_projection table (C0R-4)' => '§5.4: table, quoted',
        'newsletter_audit_logs table (C0R-4)' => '§5.4: table, quoted',
        'prose that reads like SQL fails closed (C0R-5)' => '§5.4: table, in SQL',
        'grouped model import (C0bR-1)' => 'rule 3: prohibited: `app\\models\\user`',
        'grouped model import, leading slash (C0bR-1)' => 'rule 3: prohibited: `app\\models\\user`',
        'aliased models namespace (C0bR-1)' => 'rule 3: prohibited: `app\\models\\user`',
        'models namespace import (C0bR-1)' => 'rule 3: prohibited: `app\\models\\user`',
        'grouped legacy job import (C0bR-1)' => 'rule 3: prohibited: `app\\jobs\\sendnewsletterbatchjob`',
        'grouped legacy service import (C0bR-1)' => 'rule 3: prohibited: `app\\services\\newsletterservice`',
        'deeper namespace import (C0bR-1)' => 'rule 3: prohibited: `app\\http\\controllers\\newsletterunsubscribecontroller`',
        'aliased deeper namespace (C0bR-1)' => 'rule 5: default deny: `app\\http\\controllers`',
        'nested grouped import below a context (C0bR-2)' => 'rule 4: another context: `app\\contexts\\organisation\\domain\\person\\personrecord`',
        'lower-case Membership (C0bR-3)' => 'rule 3: prohibited: `app\\contexts\\membership\\application\\x`',
        'lower-case Domain layer (C0bR-3)' => 'rule 4: another context: `app\\contexts\\organisation\\domain\\x`',
        'lower-case models (C0bR-3)' => 'rule 3: prohibited: `app\\models\\user`',
        'lower-case root (C0bR-3)' => 'rule 3: prohibited: `app\\contexts\\membership\\x`',
        'lower-case legacy job (C0bR-3)' => 'rule 3: prohibited: `app\\jobs\\sendnewsletterbatchjob`',
    ];

    /** @return list<string> */
    private static function scan(string $path, string $source): array
    {
        return (new CommunicationDependencyScan(null, self::CONSUMER_ALLOWLIST))->scanSource($path, $source);
    }

    /** An allowed snippet placed in a layer: one `namespace` line after `<?php`, so rule 0 holds (qualified names unchanged). */
    private static function inLayer(string $path, string $source): string
    {
        $namespace = 'App' . str_replace('/', '\\', substr(dirname($path), strlen('app')));

        return preg_replace('/^<\?php\n/', "<?php\nnamespace $namespace;\n", $source, 1);
    }

    /** @param list<string> $violations */
    private static function assertFlagged(array $violations, string $rule, string $case): void
    {
        foreach ($violations as $violation) {
            if (str_contains($violation, ': ' . $rule)) {
                self::assertTrue(true);

                return;
            }
        }
        self::fail("not detected: expected `$rule` for $case; reported: " . json_encode($violations, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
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
        $this->assertSame(
            [],
            (new CommunicationDependencyScan(null, self::CONSUMER_ALLOWLIST))->scanTree(),
            'Communication receives standing only through Organisation (D-210), never the login address (D-354) and never the legacy newsletter (D-331); default deny (C-1a)',
        );
    }

    public function test_only_communication_infrastructure_imports_another_context(): void
    {
        $violations = array_values(array_filter(
            (new CommunicationDependencyScan(null, self::CONSUMER_ALLOWLIST))->scanTree(),
            static fn (string $v): bool => str_contains($v, ': rule 4: ') || str_contains($v, ': §5.1: layer'),
        ));

        $this->assertSame([], $violations, 'only Communication Infrastructure adapters may name another context\'s published, allowlisted contract (plan §4.2; C-1a §5.3 rule 4)');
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
    public function test_each_rule_detects_its_planted_case(string $source, string $c0Rule): void
    {
        $case = (string) $this->dataName();
        $this->assertArrayHasKey($case, self::C1A_RULE, 'every C-0 planted case is mapped to a C-1a rule');
        self::assertFlagged(self::scan(self::PLANTED_PATH, $source), self::C1A_RULE[$case], "$case (C-0: $c0Rule)");
    }

    public function test_allowed_sources_are_not_flagged(): void
    {
        // INVERTED by C-1a (C1P2-4): a not-allowlisted, unlisted Organisation type is a violation even in Infrastructure
        $published = "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n";
        $this->assertSame(
            [self::INFRASTRUCTURE_PATH . ': rule 4: another context: `app\\contexts\\organisation\\application\\published\\membersofscopeasat` (not in Communication\'s consumer allowlist)'],
            self::scan(self::INFRASTRUCTURE_PATH, self::inLayer(self::INFRASTRUCTURE_PATH, $published)),
        );
        foreach ([
            "<?php\n// members of the scope are read through Organisation's published query\n",          // prose, not a table
            "<?php\n\$t = 'communication_newsletter_deliveries';\n",                                     // Communication's own table
        ] as $source) {
            $this->assertSame([], self::scan(self::INFRASTRUCTURE_PATH, self::inLayer(self::INFRASTRUCTURE_PATH, $source)), $source);
        }
    }

    public function test_the_adapter_only_rule_detects_another_context_and_allows_shared(): void
    {
        $a = self::APPLICATION_PATH;
        foreach ([
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n" => 'app\\contexts\\organisation\\application\\published\\membersofscopeasat',
            "<?php\n\$x = new \\App\\Contexts\\Governance\\Application\\Organisational\\X();\n" => 'app\\contexts\\governance\\application\\organisational\\x',
            // C-0b (C0R-1): no trailing separator needed; double backslashes in strings
            "<?php\nuse App\\Contexts\\Organisation;\n" => 'app\\contexts\\organisation',
            "<?php\n\$c = 'App\\\\Contexts\\\\Organisation\\\\Application\\\\Published\\\\X';\n" => 'app\\contexts\\organisation\\application\\published\\x',
        ] as $source => $name) {
            self::assertFlagged(self::scan($a, self::inLayer($a, $source)), "rule 4: another context: `$name` (outside Communication Infrastructure)", $source);
        }
        $this->assertSame([], self::scan($a, self::inLayer($a, "<?php\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;\nuse App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\n")));
    }

    public function test_allowed_context_references_are_not_flagged_by_the_layer_or_import_rules(): void
    {
        $i = self::INFRASTRUCTURE_PATH;
        foreach ([
            "<?php\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;\n",                       // Shared's Domain is allowed (A-6)
            "<?php\nuse App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\n",                     // its own layers
            "<?php\n\$t = 'communication_newsletter_deliveries';\n\$sql = 'select * from communication_newsletter_deliveries';\n", // its own tables
            "<?php\n\$table->foreignId('newsletter_series_id');\n\$table->string('newsletter_issue_title');\n", // C0bR-4: Communication's own columns
            "<?php\nuse App\\Contexts\\Communication\\Domain\\{Issue, Series};\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId as T;\n", // own and Shared groupings/aliases
        ] as $source) {
            $this->assertSame([], self::scan($i, self::inLayer($i, $source)), $source);
        }
        // INVERTED by C-1a (C1P2-4): none of these types is allowlisted or listed in published-language.json; each is the only violation
        foreach ([
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\PersonContactQuery;\n" => 'app\\contexts\\organisation\\application\\published\\personcontactquery',
            "<?php\nuse App\\Contexts\\Governance\\Application\\Organisational\\FunctionalAct;\n\$a = FunctionalAct::sendNewsletter('s', \$u);\n" => 'app\\contexts\\governance\\application\\organisational\\functionalact', // K-5's act name is still not legacy
            "<?php\nuse App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt;\n\$x = \$q->membersOf(\$t, \$u, 1);\n" => 'app\\contexts\\organisation\\application\\published\\membersofscopeasat', // `members` as an identifier
        ] as $source => $name) {
            $this->assertSame(["$i: rule 4: another context: `$name` (not in Communication's consumer allowlist)"], self::scan($i, self::inLayer($i, $source)), $source);
        }
    }
}
