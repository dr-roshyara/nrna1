<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Architecture\Support\CommunicationDependencyScan;

/**
 * PBDIGIT-446 C-1a — the matrix of the name-resolving Communication guard (plan
 * docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md Rev 2.4.11, §5, §6, §7; D-551; GO-1, D-552).
 *
 * Every snippet is scanned under a VIRTUAL path, because the layer decides the verdict (§7 (3)). Every negative case
 * asserts the REPORTED RULE (PR6-6), so a parser or fixture error cannot pass as a detection. Positive cases assert that
 * nothing at all is reported. Fixture functions and constants have unique fixture-only names guarded by
 * function_exists / defined; fixture files live in the system temporary directory, never in the repository (C1P24-4).
 */
final class CommunicationDependencyScanTest extends TestCase
{
    private const D = 'app/Contexts/Communication/Domain/Newsletter/Fixture.php';
    private const A = 'app/Contexts/Communication/Application/Fixture.php';
    private const I = 'app/Contexts/Communication/Infrastructure/Fixture.php';

    private const ROOT_UNIT = 'App\\Contexts\\Organisation\\Application\\Published\\RootUnitIdentity';
    private const MEMBERS_OF_SCOPE = 'App\\Contexts\\Organisation\\Application\\Published\\MembersOfScopeAsAt';
    private const COVERAGE = 'App\\Contexts\\Membership\\Application\\Organisational\\CoverageKnownAt';

    /** The 27 inventory classes of §5.3 rule 3 (12 models, 15 legacy-newsletter classes). */
    private const INVENTORY_CLASSES = [
        'App\\Models\\Member', 'App\\Models\\MemberImportJob', 'App\\Models\\MembershipApplication',
        'App\\Models\\MembershipFee', 'App\\Models\\MembershipPayment', 'App\\Models\\MembershipRenewal',
        'App\\Models\\MembershipType', 'App\\Models\\ElectionMembership', 'App\\Models\\CommitteeMemberProjection',
        'App\\Models\\User', 'App\\Models\\OrganisationUser', 'App\\Models\\UserOrganisationRole',
        'App\\Models\\OrganisationNewsletter', 'App\\Models\\NewsletterRecipient', 'App\\Models\\NewsletterAuditLog',
        'App\\Models\\NewsletterAttachment', 'App\\Services\\NewsletterService', 'App\\Services\\LegacyNewsletterFreeze',
        'App\\Jobs\\SendNewsletterBatchJob', 'App\\Jobs\\DispatchNewsletterBatchJob', 'App\\Mail\\OrganisationNewsletterMail',
        'App\\Events\\Newsletter\\NewsletterEmailSent', 'App\\Events\\Newsletter\\NewsletterEmailFailed',
        'App\\Listeners\\Newsletter\\UpdateNewsletterCounters', 'App\\Http\\Controllers\\Membership\\OrganisationNewsletterController',
        'App\\Http\\Controllers\\NewsletterUnsubscribeController', 'App\\Exceptions\\InvalidNewsletterStateException',
    ];

    /** The forbidden tables of §5.4 (one concrete name for the org_membership* family). */
    private const TABLE_NAMES = [
        'members', 'users', 'election_memberships', 'committee_member_projection', 'member_directories', 'member_import_jobs',
        'membership_applications', 'membership_fees', 'membership_payments', 'membership_renewals', 'membership_types',
        'organisation_users', 'user_organisation_roles', 'organisation_newsletters', 'newsletter_attachments',
        'newsletter_audit_logs', 'newsletter_recipients', 'org_memberships',
    ];

    /** Appendix B: function => [extension, first PHP version] (129 rows; plan Rev 2.4.11). */
    private const APPENDIX_B = [
        'strlen' => ['Core', '7.4'], 'strcmp' => ['Core', '7.4'], 'strncmp' => ['Core', '7.4'], 'strcasecmp' => ['Core', '7.4'],
        'strncasecmp' => ['Core', '7.4'], 'get_class' => ['Core', '7.4'], 'is_a' => ['Core', '7.4'],
        'str_contains' => ['standard', '8.0'], 'str_starts_with' => ['standard', '8.0'], 'str_ends_with' => ['standard', '8.0'],
        'str_pad' => ['standard', '7.4'], 'str_repeat' => ['standard', '7.4'], 'str_replace' => ['standard', '7.4'],
        'str_split' => ['standard', '7.4'], 'strtolower' => ['standard', '7.4'], 'strtoupper' => ['standard', '7.4'],
        'ucfirst' => ['standard', '7.4'], 'lcfirst' => ['standard', '7.4'], 'ucwords' => ['standard', '7.4'],
        'trim' => ['standard', '7.4'], 'ltrim' => ['standard', '7.4'], 'rtrim' => ['standard', '7.4'],
        'substr' => ['standard', '7.4'], 'substr_count' => ['standard', '7.4'], 'strpos' => ['standard', '7.4'],
        'stripos' => ['standard', '7.4'], 'strrpos' => ['standard', '7.4'], 'strstr' => ['standard', '7.4'],
        'strrev' => ['standard', '7.4'], 'strtr' => ['standard', '7.4'], 'sprintf' => ['standard', '7.4'],
        'vsprintf' => ['standard', '7.4'], 'number_format' => ['standard', '7.4'], 'implode' => ['standard', '7.4'],
        'explode' => ['standard', '7.4'], 'wordwrap' => ['standard', '7.4'], 'bin2hex' => ['standard', '7.4'],
        'hex2bin' => ['standard', '7.4'], 'base64_encode' => ['standard', '7.4'], 'base64_decode' => ['standard', '7.4'],
        'md5' => ['standard', '7.4'], 'sha1' => ['standard', '7.4'], 'crc32' => ['standard', '7.4'],
        'array_map' => ['standard', '7.4'], 'array_filter' => ['standard', '7.4'], 'array_reduce' => ['standard', '7.4'],
        'array_values' => ['standard', '7.4'], 'array_keys' => ['standard', '7.4'], 'array_key_exists' => ['standard', '7.4'],
        'array_key_first' => ['standard', '7.4'], 'array_key_last' => ['standard', '7.4'], 'array_merge' => ['standard', '7.4'],
        'array_combine' => ['standard', '7.4'], 'array_flip' => ['standard', '7.4'], 'array_slice' => ['standard', '7.4'],
        'array_search' => ['standard', '7.4'], 'array_unique' => ['standard', '7.4'], 'array_diff' => ['standard', '7.4'],
        'array_diff_key' => ['standard', '7.4'], 'array_intersect' => ['standard', '7.4'], 'array_intersect_key' => ['standard', '7.4'],
        'array_fill' => ['standard', '7.4'], 'array_fill_keys' => ['standard', '7.4'], 'array_column' => ['standard', '7.4'],
        'array_chunk' => ['standard', '7.4'], 'array_pad' => ['standard', '7.4'], 'array_reverse' => ['standard', '7.4'],
        'array_sum' => ['standard', '7.4'], 'array_product' => ['standard', '7.4'], 'array_count_values' => ['standard', '7.4'],
        'array_is_list' => ['standard', '8.1'], 'in_array' => ['standard', '7.4'], 'count' => ['standard', '7.4'],
        'sort' => ['standard', '7.4'], 'rsort' => ['standard', '7.4'], 'usort' => ['standard', '7.4'],
        'uasort' => ['standard', '7.4'], 'uksort' => ['standard', '7.4'], 'ksort' => ['standard', '7.4'],
        'krsort' => ['standard', '7.4'], 'asort' => ['standard', '7.4'], 'arsort' => ['standard', '7.4'],
        'range' => ['standard', '7.4'], 'min' => ['standard', '7.4'], 'max' => ['standard', '7.4'],
        'abs' => ['standard', '7.4'], 'intdiv' => ['standard', '7.4'], 'round' => ['standard', '7.4'],
        'floor' => ['standard', '7.4'], 'ceil' => ['standard', '7.4'], 'fmod' => ['standard', '7.4'],
        'intval' => ['standard', '7.4'], 'floatval' => ['standard', '7.4'], 'strval' => ['standard', '7.4'],
        'boolval' => ['standard', '7.4'], 'is_int' => ['standard', '7.4'], 'is_string' => ['standard', '7.4'],
        'is_bool' => ['standard', '7.4'], 'is_array' => ['standard', '7.4'], 'is_float' => ['standard', '7.4'],
        'is_numeric' => ['standard', '7.4'], 'is_null' => ['standard', '7.4'], 'is_object' => ['standard', '7.4'],
        'is_iterable' => ['standard', '7.4'], 'is_countable' => ['standard', '7.4'], 'gettype' => ['standard', '7.4'],
        'get_debug_type' => ['standard', '8.0'],
        'gmdate' => ['date', '7.4'], 'gmmktime' => ['date', '7.4'], 'checkdate' => ['date', '7.4'],
        'preg_match' => ['pcre', '7.4'], 'preg_match_all' => ['pcre', '7.4'], 'preg_replace' => ['pcre', '7.4'],
        'preg_replace_callback' => ['pcre', '7.4'], 'preg_split' => ['pcre', '7.4'], 'preg_quote' => ['pcre', '7.4'],
        'preg_last_error' => ['pcre', '7.4'], 'preg_last_error_msg' => ['pcre', '8.0'],
        'json_encode' => ['json', '7.4'], 'json_decode' => ['json', '7.4'], 'json_validate' => ['json', '8.3'],
        'mb_strlen' => ['mbstring', '7.4'], 'mb_substr' => ['mbstring', '7.4'], 'mb_strtolower' => ['mbstring', '7.4'],
        'mb_strtoupper' => ['mbstring', '7.4'], 'mb_str_pad' => ['mbstring', '8.3'], 'mb_check_encoding' => ['mbstring', '7.4'],
        'mb_str_split' => ['mbstring', '7.4'], 'mb_strpos' => ['mbstring', '7.4'],
    ];

    /** F10 (i) stubs: the position of the `encoding` parameter of each allowlisted mb_* function (L7). */
    private const MB_ENCODING_POSITIONS = [
        'mb_strlen' => 1, 'mb_substr' => 3, 'mb_strtolower' => 1, 'mb_strtoupper' => 1,
        'mb_str_pad' => 4, 'mb_check_encoding' => 1, 'mb_str_split' => 2, 'mb_strpos' => 3,
    ];

    // ------------------------------------------------------------------ helpers

    /** A PHP source whose namespace matches the virtual path (PSR-4), so rule 0 is satisfied. */
    private static function php(string $path, string $body): string
    {
        $namespace = 'App' . str_replace('/', '\\', substr(dirname($path), strlen('app')));

        return "<?php\n\ndeclare(strict_types=1);\n\nnamespace $namespace;\n\n$body\n";
    }

    /**
     * @param list<string> $allowlist
     * @return list<string>
     */
    private static function scan(string $path, string $source, array $allowlist = [], ?string $root = null): array
    {
        return (new CommunicationDependencyScan($root, $allowlist))->scanSource($path, $source);
    }

    /** @param list<string> $violations */
    private static function assertFlagged(array $violations, string $rule, string $case = ''): void
    {
        foreach ($violations as $violation) {
            if (str_contains($violation, ': ' . $rule)) {
                self::assertTrue(true);

                return;
            }
        }
        self::fail("not detected: expected `$rule`" . ($case === '' ? '' : " for $case") . '; reported: '
            . json_encode($violations, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /** @param list<string> $violations */
    private static function assertNotFlagged(array $violations, string $rule): void
    {
        foreach ($violations as $violation) {
            self::assertStringNotContainsString(': ' . $rule, $violation);
        }
    }

    private static function tempRoot(string $tag): string
    {
        $dir = sys_get_temp_dir() . '/c1a-' . $tag . '-' . bin2hex(random_bytes(6));
        mkdir($dir, 0700, true);

        return $dir;
    }

    private static function removeTree(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
        rmdir($dir);
    }

    // ------------------------------------------------------------------ the matrix (negative cases)

    /** @return iterable<string, array{0: string, 1: string, 2: string, 3?: list<string>}> case => [path, source, rule, allowlist] */
    public static function negatives(): iterable
    {
        $d = self::D;
        $a = self::A;
        $i = self::I;

        yield 'N1 Membership import in Domain' => [$d, self::php($d, 'use App\\Contexts\\Membership\\Domain\\X;'), 'rule 3: prohibited: `app\\contexts\\membership\\domain\\x`'];
        yield 'N2 grouped Membership import' => [$d, self::php($d, 'use App\\Contexts\\{Membership\\X};'), 'rule 3: prohibited: `app\\contexts\\membership\\x`'];
        yield 'N6 alias of the contexts root, unpublished Application' => [$i, self::php($i, "use App\\Contexts as C;\n\$x = new C\\Governance\\Application\\X();"), 'rule 4: another context: `app\\contexts\\governance\\application\\x`'];
        yield 'N7 another context\'s Domain in Infrastructure' => [$i, self::php($i, 'use App\\Contexts\\Organisation\\Domain\\Person\\PersonRecord;'), 'rule 4: another context: `app\\contexts\\organisation\\domain\\person\\personrecord`'];
        yield 'N8 unlisted, not allowlisted Organisation type in Infrastructure' => [$i, self::php($i, 'use ' . self::MEMBERS_OF_SCOPE . ';'), 'rule 4: another context: `' . strtolower(self::MEMBERS_OF_SCOPE) . '`'];
        yield 'N9 allowlisted Organisation type in Domain' => [$d, self::php($d, 'use ' . self::MEMBERS_OF_SCOPE . ';'), '§5.1: layer', [self::MEMBERS_OF_SCOPE]];
        yield 'N10 published Membership type, allowlisted (inventory overrides)' => [$i, self::php($i, 'use ' . self::COVERAGE . ';'), 'rule 3: prohibited: `' . strtolower(self::COVERAGE) . '`', [self::COVERAGE]];
        yield 'N12 class_alias string' => [$i, self::php($i, "class_alias('App\\\\Models\\\\User', 'U');"), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N15 use function Membership' => [$i, self::php($i, 'use function App\\Contexts\\Membership\\f;'), 'rule 3: prohibited: `app\\contexts\\membership\\f`'];
        yield 'N15 use const Membership' => [$d, self::php($d, 'use const App\\Contexts\\Membership\\C;'), 'rule 3: prohibited: `app\\contexts\\membership\\c`'];
        yield 'N19 qualified Membership function call (Infrastructure)' => [$i, self::php($i, '\\App\\Contexts\\Membership\\f();'), 'rule 3: prohibited: `app\\contexts\\membership\\f`'];
        yield 'N19 qualified Membership function call (Domain)' => [$d, self::php($d, '\\App\\Contexts\\Membership\\f();'), 'rule 3: prohibited: `app\\contexts\\membership\\f`'];
        yield 'N20 inline class constant' => [$i, self::php($i, '$a = \\App\\Models\\User::FOO;'), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N20 inline static property' => [$i, self::php($i, '$b = \\App\\Models\\User::$p;'), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N21 interpolated string' => [$i, self::php($i, '$s = "App\\\\Models\\\\User {$x}";'), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N21 heredoc' => [$i, self::php($i, "\$s = <<<EOT\nApp\\Models\\User \$x\nEOT;"), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N21 nowdoc' => [$i, self::php($i, "\$s = <<<'EOT'\nApp\\Models\\User\nEOT;"), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'N22 TraitUse' => [$i, self::php($i, "final class Fixture\n{\n    use \\App\\Models\\SomeTrait;\n}"), 'rule 5: default deny: `app\\models\\sometrait`'];
        yield 'N23 Carbon in Domain' => [$d, self::php($d, '$c = new \\Carbon\\Carbon();'), '§5.1: Domain purity: `carbon\\carbon`'];
        yield 'N24 Shared Infrastructure in Domain' => [$d, self::php($d, 'use App\\Contexts\\Shared\\Infrastructure\\Outbox\\OutboxEventProcessor;'), '§5.1: layer'];
        yield 'N25 Domain names Communication Application' => [$d, self::php($d, 'use App\\Contexts\\Communication\\Application\\Port;'), '§5.1: layer'];
        yield 'N25 Application names Communication Infrastructure' => [$a, self::php($a, 'use App\\Contexts\\Communication\\Infrastructure\\Adapter;'), '§5.1: layer'];
        yield 'N26 namespace App\\Models under Communication' => [$d, "<?php\n\nnamespace App\\Models;\n\nfinal class Fixture\n{\n}\n", 'rule 0: namespace'];
        yield 'N26 namespace not matching its path' => [$d, "<?php\n\nnamespace App\\Contexts\\Communication\\Domain\\Other;\n\nfinal class Fixture\n{\n}\n", 'rule 0: namespace'];
        yield 'N27 malformed use' => [$i, self::php($i, 'use App\\Models\\;'), 'rule 0: unparseable'];
        yield 'N28 namespace alias of a published namespace' => [$i, self::php($i, "use App\\Contexts\\Organisation\\Application\\Published as P;\n\$x = new P\\RootUnitIdentity();"), 'rule 4: another context: `app\\contexts\\organisation\\application\\published`', [self::ROOT_UNIT]];
        yield 'N29 SharedX is not Shared' => [$i, self::php($i, '$x = new \\App\\Contexts\\SharedX\\Y();'), 'rule 4: another context: `app\\contexts\\sharedx\\y`'];
        yield 'N30 upper-case Membership' => [$i, self::php($i, 'use APP\\CONTEXTS\\MEMBERSHIP\\X;'), 'rule 3: prohibited: `app\\contexts\\membership\\x`'];
        yield 'N31a blade template with PHP' => ['app/Contexts/Communication/Infrastructure/Mail/x.blade.php', "<?php echo 1; ?>\n<p>x</p>\n", 'rule 0: template under Communication'];
        yield 'N31a blade template without any PHP' => ['app/Contexts/Communication/Infrastructure/Mail/x.blade.php', "<p>Hello</p>\n", 'rule 0: template under Communication'];
        yield 'N31b .inc with PHP' => ['app/Contexts/Communication/Infrastructure/x.inc', "<?php\n\$a = 1;\n", 'rule 0: PHP outside a .php file'];
        yield 'N31b .PHP (upper case) with PHP' => ['app/Contexts/Communication/Infrastructure/X.PHP', "<?php\n\$a = 1;\n", 'rule 0: PHP outside a .php file'];
        yield 'N31b .phtml with PHP' => ['app/Contexts/Communication/Infrastructure/x.phtml', "<?php\n\$a = 1;\n", 'rule 0: PHP outside a .php file'];
        yield 'N31b README.md with <?php' => ['app/Contexts/Communication/README.md', "# Notes\n\n```\n<?php \$a = 1;\n```\n", 'rule 0: PHP outside a .php file'];
        yield 'N31b README.md with <?=' => ['app/Contexts/Communication/README.md', "# Notes\n\n<?= \$a ?>\n", 'rule 0: PHP outside a .php file'];
        yield 'N32 class that exists nowhere, in Domain' => [$d, self::php($d, '$x = new \\Nope\\Missing();'), '§5.1: Domain purity: `nope\\missing` is unresolvable'];
        yield 'N33 \\Illuminate\\Support\\collect() in Domain (no such function: unresolvable)' => [$d, self::php($d, '\\Illuminate\\Support\\collect([]);'), 'F4'];
        yield 'N33 a real namespaced vendor function in Domain' => [$d, self::php($d, '\\Illuminate\\Support\\php_binary();'), 'F4 (2)'];

        // §5.1a — functions and constants
        yield 'F-N1 unqualified collect() in Domain' => [$d, self::php($d, '$c = collect([]);'), 'F4 (2)'];
        foreach ([$d => 'Domain', $i => 'Infrastructure'] as $path => $layer) {
            yield "F-N3 namespace-level function ($layer)" => [$path, self::php($path, 'function helper() {}'), 'F1 (i)'];
            yield "F-N3 namespace-level const ($layer)" => [$path, self::php($path, 'const LIMIT = 3;'), 'F1 (ii)'];
            yield "F-N3 define ($layer)" => [$path, self::php($path, "define('X', 1);"), 'F1 (iii)'];
            yield "F-N3 DEFINE ($layer)" => [$path, self::php($path, "DEFINE('X', 1);"), 'F1 (iii)'];
            yield "F-N3 \\define ($layer)" => [$path, self::php($path, "\\define('X', 1);"), 'F1 (iii)'];
            yield "F-N3 aliased define ($layer)" => [$path, self::php($path, "use function define as d;\nd('X', 1);"), 'F1 (iii)'];
            yield "F-N3 define first-class callable ($layer)" => [$path, self::php($path, '$d = define(...);'), 'F1 (iii)'];
            yield "F-N11 function inside if ($layer)" => [$path, self::php($path, "if (true) {\n    function helper() {}\n}"), 'F1 (i)'];
            yield "F-N11 function inside a method ($layer)" => [$path, self::php($path, "final class Fixture\n{\n    public function m(): void\n    {\n        function inner() {}\n    }\n}"), 'F1 (i)'];
            yield "F-N12 call_user_func define ($layer)" => [$path, self::php($path, "call_user_func('define', 'X', 1);"), 'F1 (iv)'];
            yield "F-N12 call_user_func_array \\define ($layer)" => [$path, self::php($path, "call_user_func_array('\\\\define', ['X', 1]);"), 'F1 (iv)'];
            yield "F-N12 array_map DEFINE ($layer)" => [$path, self::php($path, "array_map('DEFINE', \$xs);"), 'F1 (iv)'];
        }
        foreach ([$d => 'Domain', $a => 'Application', $i => 'Infrastructure'] as $path => $layer) {
            yield "F-N20 eval ($layer)" => [$path, self::php($path, "eval('1;');"), 'F1 (v)'];
            yield "F-N20 include ($layer)" => [$path, self::php($path, "include 'x.php';"), 'F1 (v)'];
            yield "F-N20 require_once ($layer)" => [$path, self::php($path, "require_once __DIR__ . '/y.php';"), 'F1 (v)'];
        }
        yield 'F-N13 $fn()' => [$d, self::php($d, '$fn();'), 'F7'];
        yield 'F-N13 call_user_func($name)' => [$d, self::php($d, 'call_user_func($name);'), 'F7'];
        yield 'F-N13 new $class()' => [$d, self::php($d, '$o = new $class();'), 'F7'];
        yield 'F-N13 $obj->$method()' => [$d, self::php($d, '$obj->$method();'), 'F7'];
        yield 'F-N13 $class::$method()' => [$d, self::php($d, '$class::$method();'), 'F7'];
        yield 'F-N16 curl_init (non-approved extension)' => [$d, self::php($d, "curl_init('x');"), 'F8'];
        yield 'F-N16 iconv (non-approved extension)' => [$d, self::php($d, "iconv('a', 'b', 'c');"), 'F8'];
        yield 'F-N18 string literal invoked' => [$d, self::php($d, "'curl_init'('x');"), 'F7'];
        yield 'F-N18 property invoked' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): void\n    {\n        (\$this->h)();\n    }\n}"), 'F7'];
        yield 'F-N18 array element invoked' => [$d, self::php($d, "\$arr['k']();"), 'F7'];
        yield 'F-N18 array callable invoked' => [$d, self::php($d, "[\$o, 'm']();"), 'F7'];
        yield 'F-N18 immediately invoked arrow function' => [$d, self::php($d, '(fn () => 1)();'), 'F7'];
        yield 'F-N18 computed method name' => [$d, self::php($d, '$o->{$m}();'), 'F7'];
        yield 'F-N18 expression class constant' => [$d, self::php($d, '$c = $class::CONST;'), 'F7'];
        yield 'F-N18 aliased call_user_func' => [$d, self::php($d, "use function call_user_func as c;\nc('strlen', 'x');"), 'F7'];
        yield 'F-N19 string callable curl_init' => [$d, self::php($d, "array_map('curl_init', \$xs);"), 'F8'];
        yield 'F-N19 string callable app helper' => [$d, self::php($d, "usort(\$a, 'current_organisation_id');"), 'F4 (3)'];
        yield 'F-N19 string callable random_int' => [$d, self::php($d, "array_filter(\$xs, 'random_int');"), 'F8'];
        yield 'F-N21 new \\PDO' => [$d, self::php($d, "\$p = new \\PDO('x');"), 'F8'];
        yield 'F-N21 \\ReflectionFunction' => [$d, self::php($d, "\$r = new \\ReflectionFunction('strlen');"), 'F8'];
        yield 'F-N21 \\CurlHandle as a type' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\CurlHandle \$h): void\n    {\n    }\n}"), 'F8'];
        foreach (["time()", "usleep(1)", "getenv('X')", "exec('ls')", "file_get_contents('x')", "mail('a', 'b', 'c')"] as $call) {
            yield "F-N22 $call" => [$d, self::php($d, "\$r = $call;"), 'F10 (a)'];
        }
        yield 'F-N22 new \\SplFileObject' => [$d, self::php($d, "\$f = new \\SplFileObject('x');"), 'F10 (d)'];
        foreach (['new \\DateTimeImmutable()', "new \\DateTimeImmutable('now')", 'new \\DateTimeImmutable($s)', "date_create_immutable('+1 day')", "\\DateTimeImmutable::createFromFormat('Y-m-d', \$s)"] as $expr) {
            yield "F-N23 $expr" => [$d, self::php($d, "\$x = $expr;"), 'F10 (b)'];
        }
        foreach (["gmdate('Y')", "gmdate('Y', null)", "gmdate(format: 'Y', timestamp: \$t)", 'gmdate(...$a)', 'gmmktime(0, 0, 0)'] as $call) {
            yield "F-N24 $call" => [$d, self::php($d, "\$x = $call;"), 'F10 (c)'];
        }
        yield 'F-N25 string callable time' => [$d, self::php($d, "array_map('time', \$xs);"), 'F10 (f)'];
        yield 'F-N25 callable array with \\PDO' => [$d, self::php($d, "array_map([\\PDO::class, 'quote'], \$xs);"), 'F8'];
        yield 'F-N25 callable string of the User model' => [$d, self::php($d, "usort(\$xs, 'App\\\\Models\\\\User::compare');"), 'F11 (4)'];
        yield 'F-N25 callable string of the User model (inventory)' => [$d, self::php($d, "usort(\$xs, 'App\\\\Models\\\\User::compare');"), 'rule 3: prohibited: `app\\models\\user`'];
        yield 'F-N25 callable array not loaded vendor class' => [$d, self::php($d, "array_map(['Vendor\\\\Pkg\\\\NotLoadedC1aHelper', 'h'], \$xs);"), 'F11 (3)'];
        yield 'F-N25 [$this, $name]' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs, string \$name): void\n    {\n        array_map([\$this, \$name], \$xs);\n    }\n}"), 'F7'];
        foreach (["fputs(\$h, 'x')", "stat('x')", "syslog(1, 'x')", "printf('x')", 'getmypid()', "date_default_timezone_set('UTC')", "strftime('%Y')", 'shuffle($a)'] as $call) {
            yield "F-N26 $call" => [$d, self::php($d, "\$r = $call;"), 'F10 (a)'];
        }
        yield 'F-N27 backtick' => [$d, self::php($d, '$o = `ls`;'), 'F10 (e)'];
        yield 'F-N27 exit' => [$d, self::php($d, 'exit(1);'), 'F10 (e)'];
        yield 'F-N27 echo' => [$d, self::php($d, "echo 'x';"), 'F10 (e)'];
        yield 'F-N27 print' => [$d, self::php($d, "print 'x';"), 'F10 (e)'];
        yield 'F-N27 inline HTML' => [$d, "<?php\n\nnamespace App\\Contexts\\Communication\\Domain\\Newsletter;\n\n?>\n<b>x</b>\n", 'F10 (e)'];
        yield 'F-N27 global' => [$d, self::php($d, 'global $x;'), 'F10 (e)'];
        yield 'F-N27 $_SERVER' => [$d, self::php($d, "\$t = \$_SERVER['REQUEST_TIME'];"), 'F10 (e)'];
        yield 'F-N27 $GLOBALS' => [$d, self::php($d, "\$g = \$GLOBALS['a'];"), 'F10 (e)'];
        yield 'F-N28 string callable date' => [$d, self::php($d, "array_map('date', ['Y']);"), 'F10 (f)'];
        yield 'F-N28 date(...)' => [$d, self::php($d, "array_map(date(...), ['Y']);"), 'F10 (f)'];
        yield 'F-N28 gmdate(...)' => [$d, self::php($d, 'array_map(gmdate(...), $xs);'), 'F10 (f)'];
        yield 'F-N28 callable array createFromFormat' => [$d, self::php($d, "array_map([\\DateTimeImmutable::class, 'createFromFormat'], \$xs);"), 'F10 (f)'];
        yield 'F-N28 callable string createFromFormat' => [$d, self::php($d, "array_map('DateTimeImmutable::createFromFormat', \$xs);"), 'F10 (f)'];
        yield 'F-N28 [$at, createFromFormat]' => [$d, self::php($d, "array_map([\$at, 'createFromFormat'], \$xs);"), 'F10 (f)'];
        // C1aR-1 (independent review): a keyed 2-element array literal is the same callable to PHP (F11 (3))
        yield 'C1aR-1 keyed callable array, reversed keys' => [$d, self::php($d, "array_map([1 => 'createFromFormat', 0 => 'DateTimeImmutable'], \$xs);"), 'F10 (f)'];
        yield 'C1aR-1 keyed callable array, ordered keys' => [$d, self::php($d, "array_map([0 => 'DateTimeImmutable', 1 => 'createFromFormat'], \$xs);"), 'F10 (f)'];
        yield 'C1aR-1 keyed callable array, string keys' => [$d, self::php($d, "array_map(['1' => 'createFromFormat', '0' => 'DateTimeImmutable'], \$xs);"), 'F10 (f)'];
        yield 'C1aR-1 keyed callable array of a vendor class' => [$d, self::php($d, "usort(\$xs, [0 => 'Carbon\\\\Carbon', 1 => 'now']);"), 'F11 (3)'];
        yield 'C1aR-1 keyed callable array with a computed key' => [$d, self::php($d, "array_map([\$k => 'DateTimeImmutable', 1 => 'createFromFormat'], \$xs);"), 'F7'];
        // C1aR-5: a refused method name is refused whatever the class part looks like (F10 (f))
        yield 'C1aR-5 callable string with a data-like class part' => [$d, self::php($d, "array_map('Date::createFromFormat', \$xs);"), 'F10 (f)'];
        yield 'C1aR-5 callable array with a data-like class part' => [$d, self::php($d, "array_map(['Foo', 'fromCallable'], \$xs);"), 'F10 (f)'];
        // C1aR-4: a PHP file outside Domain, Application and Infrastructure fails closed (rule 0)
        yield 'C1aR-4 PHP file in another folder' => ['app/Contexts/Communication/Support/H.php', self::php('app/Contexts/Communication/Support/H.php', 'final class H {}'), 'rule 0: PHP file outside Domain, Application and Infrastructure'];
        yield 'C1aR-4 PHP file at the context root' => ['app/Contexts/Communication/H.php', self::php('app/Contexts/Communication/H.php', 'final class H {}'), 'rule 0: PHP file outside Domain, Application and Infrastructure'];
        yield 'F-N29 date_create_from_format' => [$d, self::php($d, "\$x = date_create_from_format('Y', 'x');"), 'F10 (b)'];
        yield 'F-N29 ->createFromFormat' => [$d, self::php($d, "\$x = \$at->createFromFormat('Y', 'x');"), 'F10 (b)'];
        yield 'F-N29 extends \\DateTimeImmutable' => [$d, self::php($d, 'final class Instant extends \\DateTimeImmutable {}'), 'F10 (b)'];
        yield 'F-N29 date()' => [$d, self::php($d, "\$x = date('Y', \$t);"), 'F10 (c)'];
        yield 'F-N29 mktime()' => [$d, self::php($d, '$x = mktime(0, 0, 0, 1, 1, 2026);'), 'F10 (c)'];
        yield 'F-N30 \\DateTimeImmutable parameter' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\DateTimeImmutable \$at): void\n    {\n    }\n}"), 'F10 (b)'];
        // ->modify() on an untyped receiver is invisible (stated limit, Q-C1-11 (a)); here the date type names it
        yield 'F-N30 $at->modify() (via its type)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\DateTimeImmutable \$at): mixed\n    {\n        return \$at->modify('+1 day');\n    }\n}"), 'F10 (b)'];
        yield 'F-N30 $at->add(new \\DateInterval)' => [$d, self::php($d, "\$x = \$at->add(new \\DateInterval('P1D'));"), 'F10 (b)'];
        yield 'F-N30 instanceof \\DateTimeInterface' => [$d, self::php($d, '$b = $x instanceof \\DateTimeInterface;'), 'F10 (b)'];
        yield 'F-N30 \\DateTimeZone' => [$d, self::php($d, "\$z = new \\DateTimeZone('UTC');"), 'F10 (b)'];
        yield 'F-N4 imported vendor function as alias (no such function)' => [$d, self::php($d, "use function Illuminate\\Support\\collect as c;\nc();"), 'F4'];
        yield 'F-N4 imported real vendor function as alias' => [$d, self::php($d, "use function Illuminate\\Support\\php_binary as c;\nc();"), 'F4 (2)'];
        yield 'F-N5 undefined function' => [$d, self::php($d, 'undefined_fn_c1a_fixture();'), 'F4: unresolvable'];
        foreach ([$d => 'Domain', $a => 'Application', $i => 'Infrastructure'] as $path => $layer) {
            yield "F-N6 app/Helpers function ($layer)" => [$path, self::php($path, '$o = current_organisation_id();'), 'F4 (3)'];
        }
        yield 'F-N7 use const App\\Models\\FOO' => [$d, self::php($d, "use const App\\Models\\FOO;\n\$x = FOO;"), 'F6'];
        yield 'F-N7 undefined constant' => [$d, self::php($d, '$x = UNDEFINED_C;'), 'F6'];
        yield 'F-N9 own-namespace function import' => [$d, self::php($d, "use function App\\Contexts\\Communication\\Domain\\Newsletter\\helper;\nhelper();"), 'F4: unresolvable'];
        yield 'F-N10 qualified app helper in Infrastructure' => [$i, self::php($i, '$o = \\current_organisation_id();'), 'F4 (3)'];

        // combined enforcement (C1-4)
        yield 'CE-1 aliased exec' => [$d, self::php($d, "use function exec as run;\nrun('x');"), 'F10 (a)'];
        yield 'CE-2 exec(...)' => [$d, self::php($d, 'array_map(exec(...), $xs);'), 'F10 (f)'];
        yield 'CE-3 closure body' => [$d, self::php($d, 'array_map(fn ($x) => exec($x), $xs);'), 'F10 (a)'];
        yield 'CE-4 callback body' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        usort(\$xs, [self::class, 'cmp']);\n    }\n\n    public static function cmp(int \$a, int \$b): int\n    {\n        return time() <=> \$a;\n    }\n}"), 'F10 (a): function `time`'];
        yield 'CE-5 EXEC' => [$d, self::php($d, "array_map('EXEC', \$xs);"), 'F10 (a)'];
        yield 'CE-5 \\exec' => [$d, self::php($d, "array_map('\\\\exec', \$xs);"), 'F10 (a)'];
        yield 'CE-7 $f = strlen; $f()' => [$d, self::php($d, "\$f = 'strlen';\n\$f('x');"), 'F7'];
        yield 'CE-8 alias named strlen' => [$d, self::php($d, "use function App\\Contexts\\Communication\\Domain\\Newsletter\\x as strlen;\nstrlen();"), 'F4: unresolvable'];
        yield 'CE-9 str_rot13' => [$d, self::php($d, "\$x = str_rot13('x');"), 'F10 (a)'];
        yield 'CE-9 levenshtein' => [$d, self::php($d, "\$x = levenshtein('a', 'b');"), 'F10 (a)'];
        foreach ([
            ['iterator_to_array($it)', 'F10 (a)'], ['ctype_digit($s)', 'F10 (a)'],
            ['mb_strlen($s)', 'F10 (i): encoding'], ['mb_strtolower($s, $enc)', 'F10 (i): encoding'],
            ["sprintf('%.2f', \$x)", 'F10 (i): conversion `f`'], ['sprintf($fmt, $x)', 'F10 (i): format'],
            ['sort($xs, SORT_LOCALE_STRING)', 'F10 (i): sort flags'],
            ['array_map(mb_strtolower(...), $xs)', 'F10 (f)'], ["array_map('mb_strlen', \$xs)", 'F10 (f)'],
            ['array_map(sprintf(...), $f, $v)', 'F10 (f)'], ["array_map('vsprintf', \$f, \$v)", 'F10 (f)'],
            ["array_map('array_unique', \$a, \$fl)", 'F10 (f)'], ["array_map('is_a', \$o, \$c, \$t)", 'F10 (f)'],
            ['sort($xs, 5)', 'F10 (i): sort flags'], ['sort($xs, $f)', 'F10 (i): sort flags'], ['sort(...$a)', 'F10 (i): sort flags'],
            ["sprintf('%1\$f', \$x)", 'F10 (i): conversion `f`'], ["sprintf(\"%'*10.2f\", \$x)", 'F10 (i): conversion `f`'],
            ["sprintf('%G', \$x)", 'F10 (i): conversion `G`'], ["sprintf('a' . \$f, \$x)", 'F10 (i): format'],
            ['mb_strlen($s, null)', 'F10 (i): encoding'], ["mb_strlen(\$s, 'auto')", 'F10 (i): encoding'], ['mb_strlen(...$a)', 'F10 (i): encoding'],
            ["sprintf('%D', \$x)", 'F10 (i): conversion `D`'], ["sprintf('%i', \$x)", 'F10 (i): conversion `i`'],
            ["sprintf('%g', \$x)", 'F10 (i): conversion `g`'], ["vsprintf('%.2G', \$a)", 'F10 (i): conversion `G`'],
            ["sprintf('%.2e', \$x)", 'F10 (i): conversion `e`'], ["sprintf('%E', \$x)", 'F10 (i): conversion `E`'],
            ["vsprintf('%e', \$a)", 'F10 (i): conversion `e`'], ["sprintf('%ld', \$x)", 'F10 (i): conversion `l`'],
        ] as [$expr, $rule]) {
            yield "CE-12 $expr" => [$d, self::php($d, "\$r = $expr;"), $rule];
        }
        foreach (['array_map(array_map(...), $names, $args)', "array_map('array_map', \$n, \$a)", 'array_reduce($xs, array_map(...), $init)', "usort(\$xs, 'usort')"] as $expr) {
            yield "CE-11 $expr" => [$d, self::php($d, "\$r = $expr;"), 'F10 (f′)'];
        }
        yield 'CE-11 array_map(...$args)' => [$d, self::php($d, '$r = array_map(...$args);'), 'F10 (g)'];
        yield 'CE-11 array_filter(...$a)' => [$d, self::php($d, '$r = array_filter(...$a);'), 'F10 (g)'];
        yield 'CE-10 variable callable' => [$d, self::php($d, "\$f = 'exec';\narray_map(\$f, \$xs);"), 'F10 (g)'];
        yield 'CE-10 property callable' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        array_filter(\$xs, \$this->cb);\n    }\n}"), 'F10 (g)'];
        yield 'CE-10 named callable argument' => [$d, self::php($d, 'usort($xs, callback: $c);'), 'F10 (g)'];
        yield 'CE-10 Closure::fromCallable' => [$d, self::php($d, '$c = \\Closure::fromCallable($n);'), 'F10 (d)'];
        yield 'CE-10 CallbackFilterIterator' => [$d, self::php($d, '$i = new \\CallbackFilterIterator($it, $cb);'), 'F10 (d)'];
        yield 'CE-10 ArrayObject' => [$d, self::php($d, '$o = new \\ArrayObject($a);'), 'F10 (d)'];
        yield 'CE-10 is_a with allow_string' => [$d, self::php($d, '$b = is_a($x, $cls, true);'), 'F10 (h)'];
        yield 'CE-10 get_class()' => [$d, self::php($d, '$c = get_class();'), 'F10 (h)'];

        // C-1a-r (D-554; plan §34.2, §34.8, §34.9) — one behaviour at a time, in the order of §34.8 R2412-8
        // (1) F10 (d) by ancestry: a class whose ancestor or interface is refused is refused (CE-13)
        yield 'CE-13 RecursiveArrayIterator (ancestor ArrayIterator), uasort' => [$d, self::php($d, '(new \\RecursiveArrayIterator($a))->uasort($f);'), 'F10 (d): class `recursivearrayiterator`'];
        yield 'CE-13 RecursiveArrayIterator as a type' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\RecursiveArrayIterator \$it): void\n    {\n    }\n}"), 'F10 (d): class `recursivearrayiterator`'];
        yield 'CE-13 RecursiveArrayIterator::class' => [$d, self::php($d, '$c = \\RecursiveArrayIterator::class;'), 'F10 (d): class `recursivearrayiterator`'];
        // (2) Fiber in F10 (d)
        yield 'CE-13 new \\Fiber($f)' => [$d, self::php($d, '$fb = new \\Fiber($f);'), 'F10 (d): class `fiber`'];
        yield 'CE-13 a received \\Fiber, started' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\Fiber \$fb): void\n    {\n        \$fb->start();\n    }\n}"), 'F10 (d): class `fiber`'];
        // (3) F10 (j): calls named __invoke, call, bind, bindTo, uasort, uksort — whatever the receiver — and callable references
        yield 'CE-13 RecursiveArrayIterator uasort (by name)' => [$d, self::php($d, '(new \\RecursiveArrayIterator($a))->uasort($f);'), 'F10 (j): a call named `uasort`'];
        yield 'CE-13 $it->uksort($f), untyped' => [$d, self::php($d, '$it->uksort($f);'), 'F10 (j): a call named `uksort`'];
        yield 'CE-13 $x?->uasort($f), nullsafe' => [$d, self::php($d, '$x?->uasort($f);'), 'F10 (j): a call named `uasort`'];
        yield 'CE-13 $f->__invoke(1)' => [$d, self::php($d, '$r = $f->__invoke(1);'), 'F10 (j): a call named `__invoke`'];
        yield 'CE-13 $f->call($this)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\Closure \$f): mixed\n    {\n        return \$f->call(\$this);\n    }\n}"), 'F10 (j): a call named `call`'];
        yield 'CE-13 \\Closure::bind($f, null)' => [$d, self::php($d, '$g = \\Closure::bind($f, null);'), 'F10 (j): a call named `bind`'];
        yield 'CE-13 $f->bindTo($o)' => [$d, self::php($d, '$g = $f->bindTo($o);'), 'F10 (j): a call named `bindTo`'];
        yield 'CE-13 $f->BINDTO($o), any case' => [$d, self::php($d, '$g = $f->BINDTO($o);'), 'F10 (j): a call named `BINDTO`'];
        yield 'CE-13 $f->call(...), first-class callable' => [$d, self::php($d, '$g = $f->call(...);'), 'F10 (j): a call named `call`'];
        yield 'CE-13 own method named call' => [$d, self::php($d, "final class Fixture\n{\n    public function call(): int\n    {\n        return 1;\n    }\n\n    public function m(): int\n    {\n        return \$this->call();\n    }\n}"), 'F10 (j): a call named `call`'];
        yield 'CE-13 [$f, \'__invoke\'] in a callable position' => [$d, self::php($d, "array_map([\$f, '__invoke'], \$xs);"), 'F10 (j): callable reference to the method `__invoke`'];
        yield 'CE-13 \'Closure::bind\' in a callable position' => [$d, self::php($d, "array_map('Closure::bind', \$xs);"), 'F10 (j): callable reference to the method `bind`'];
        yield 'CE-13 [self::class, \'uasort\'] in a callable position' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        usort(\$xs, [self::class, 'uasort']);\n    }\n}"), 'F10 (j): callable reference to the method `uasort`'];
        yield 'CE-13 [$f, \'call\'] as a plain argument' => [$d, self::php($d, "\$o->run([\$f, 'call']);"), 'F10 (j): callable reference to the method `call`'];
        yield 'CE-13 \'Closure::bind\' as a plain argument' => [$d, self::php($d, "\$o->run('Closure::bind');"), 'F10 (j): callable reference to the method `bind`'];
        // (4) C1aR-3 (§34.3, R2412-4): in a callable position the class part is $this, self/static/parent::class, an allowed
        // X::class or a string the namespace classification allows; every other shape is refused (CE-14)
        $c1ar3 = 'C1aR-3: the class part';
        yield 'CE-14 [$c, \'find\'] with $c concatenated' => [$d, self::php($d, "\$c = 'App\\\\Contexts\\\\X' . \$y;\narray_map([\$c, 'find'], \$xs);"), $c1ar3];
        yield 'CE-14 \'Date::now\' (alias-like)' => [$d, self::php($d, "array_map('Date::now', \$xs);"), $c1ar3];
        yield 'CE-14 [\'DB\', \'select\'] (alias-like)' => [$d, self::php($d, "array_map(['DB', 'select'], \$xs);"), $c1ar3];
        yield 'CE-14 usort \'Str::upper\' (alias-like)' => [$d, self::php($d, "usort(\$xs, 'Str::upper');"), $c1ar3];
        yield 'CE-14 [$obj, \'m\']' => [$d, self::php($d, "array_map([\$obj, 'm'], \$xs);"), $c1ar3];
        yield 'CE-14 [$obj, \'m\'] as a named callable argument' => [$d, self::php($d, "usort(\$xs, callback: [\$obj, 'm']);"), $c1ar3];
        yield 'CE-14 [$this->repo, \'find\'] (property fetch)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        array_map([\$this->repo, 'find'], \$xs);\n    }\n}"), $c1ar3];
        yield 'CE-14 [new Issue(), \'find\'] (new expression)' => [$d, self::php($d, "array_map([new Issue(), 'find'], \$xs);"), $c1ar3];
        yield 'CE-14 [$this->repo(), \'find\'] (method-call result)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        array_map([\$this->repo(), 'find'], \$xs);\n    }\n}"), $c1ar3];
        yield 'CE-14 [Issue::make(), \'find\'] (static-call result)' => [$d, self::php($d, "array_map([Issue::make(), 'find'], \$xs);"), $c1ar3];
        yield 'CE-14 unresolvable class string in a callable array' => [$d, self::php($d, "array_map(['Nope\\\\MissingC1aR', 'm'], \$xs);"), $c1ar3];
        // R2412-4 (d): the refused names apply to the method part of every first-element shape, in plain arguments too
        yield 'CE-14 $o->run([$this->c, \'__invoke\'])' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): void\n    {\n        \$this->o->run([\$this->c, '__invoke']);\n    }\n}"), 'F10 (j): callable reference to the method `__invoke`'];
        yield 'CE-14 $o->run([new Issue(), \'createFromFormat\'])' => [$d, self::php($d, "\$o->run([new Issue(), 'createFromFormat']);"), 'F10 (f): callable reference to the method `createFromFormat`'];
        yield 'CE-14 $o->run([$this->f(), \'bind\'])' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): void\n    {\n        \$this->o->run([\$this->f(), 'bind']);\n    }\n}"), 'F10 (j): callable reference to the method `bind`'];
        // R2412-4 (e): the method part is a plain identifier
        yield 'CE-14 [$this, \'parent::m\'] in a callable position' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        array_map([\$this, 'parent::m'], \$xs);\n    }\n}"), 'C1aR-3: the method part `parent::m`'];
        yield 'CE-14 [$this, \'parent::m\'] as a plain argument' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): void\n    {\n        \$this->o->run([\$this, 'parent::m']);\n    }\n}"), 'C1aR-3: the method part `parent::m`'];
        yield 'CE-14 [self::class, \'a b\'] in a callable position' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs): void\n    {\n        usort(\$xs, [self::class, 'a b']);\n    }\n}"), 'C1aR-3: the method part `a b`'];
        // (5) C1aR2-1 (§34.4, R2412-5, R2413-2): a call-argument array with a class-like string item and a duplicate key
        // (after PHP's key normalisation), a spread item, or an interpolated or concatenated string item (CE-15)
        $dup = 'C1aR2-1: a call-argument array with a class-like string item and a duplicate key';
        yield 'CE-15 overwritten key 0' => [$d, self::php($d, "\$o->run([0 => 'x', 0 => 'DateTimeImmutable', 1 => 'createFromFormat']);"), $dup];
        yield 'CE-15 overwritten key 0, alias-like DB' => [$d, self::php($d, "\$o->run([0 => 'x', 0 => 'DB', 1 => 'select']);"), $dup];
        yield 'CE-15 false and 0 are the same key' => [$d, self::php($d, "\$o->run([false => 'x', 0 => 'DB', 1 => 'select']);"), $dup];
        yield 'CE-15 \'1\' and 1 are the same key' => [$d, self::php($d, "\$o->run([1 => 'x', '1' => 'Carbon\\\\Carbon', 0 => 'now']);"), $dup];
        yield 'CE-15 0.9 and 0 are the same key' => [$d, self::php($d, "\$o->run([0.9 => 'x', 0 => 'DB', 1 => 'select']);"), $dup];
        yield 'CE-15 null and \'\' are the same key' => [$d, self::php($d, "\$o->run([null => 'x', '' => 'DB', 1 => 'select']);"), $dup];
        yield 'CE-15 implicit key 0 overwritten' => [$d, self::php($d, "\$o->run(['x', 0 => 'DateTimeImmutable', 1 => 'createFromFormat']);"), $dup];
        yield 'CE-15 spread item' => [$d, self::php($d, "\$o->run([...['DateTimeImmutable'], 'createFromFormat']);"), 'C1aR2-1: a call-argument array with a class-like string item and a spread item'];
        yield 'CE-15 interpolated item' => [$d, self::php($d, "\$o->run(['DateTimeImmutable', \"create{\$y}\"]);"), 'C1aR2-1: a call-argument array with a class-like string item and an interpolated or concatenated string item'];
        yield 'CE-15 concatenated item' => [$d, self::php($d, "\$o->run(['DateTimeImmutable', 'create' . \$y]);"), 'C1aR2-1: a call-argument array with a class-like string item and an interpolated or concatenated string item'];
        // CE-18 (R2413-2): bool and float keys are normalised and classified by F11 (3); constant-expression keys stay F7
        yield 'CE-18 [false => …, true => …]' => [$d, self::php($d, "array_map([false => 'DateTimeImmutable', true => 'createFromFormat'], \$xs);"), 'F10 (f)'];
        yield 'CE-18 [0.0 => …, 1.0 => …]' => [$d, self::php($d, "array_map([0.0 => 'DateTimeImmutable', 1.0 => 'createFromFormat'], \$xs);"), 'F10 (f)'];
        yield 'CE-18 [FALSE => vendor class, TRUE => …]' => [$d, self::php($d, "usort(\$xs, [FALSE => 'Carbon\\\\Carbon', TRUE => 'now']);"), 'F11 (3)'];
        yield 'CE-18 [self::K => …, 1 => …] stays F7' => [$d, self::php($d, "array_map([self::K => 'DateTimeImmutable', 1 => 'createFromFormat'], \$xs);"), 'F7'];
        yield 'CE-18 [\\PHP_INT_SIZE - 8 => …, 1 => …] stays F7' => [$d, self::php($d, "array_map([\\PHP_INT_SIZE - 8 => 'DateTimeImmutable', 1 => 'createFromFormat'], \$xs);"), 'F7'];
        // (6) R2412-1 (Q-C1-18 (a)): SPL unserialize — SplDoublyLinkedList, SplObjectStorage (and by ancestry SplQueue,
        // SplStack) in F10 (d); unserialize, __unserialize, __wakeup in F10 (j) (CE-16)
        yield 'CE-16 new \\SplDoublyLinkedList()' => [$d, self::php($d, '$l = new \\SplDoublyLinkedList();'), 'F10 (d): class `spldoublylinkedlist`'];
        yield 'CE-16 new \\SplObjectStorage()' => [$d, self::php($d, '$s = new \\SplObjectStorage();'), 'F10 (d): class `splobjectstorage`'];
        yield 'CE-16 new \\SplQueue() (ancestor SplDoublyLinkedList)' => [$d, self::php($d, '$q = new \\SplQueue();'), 'F10 (d): class `splqueue`'];
        yield 'CE-16 \\SplStack::class (ancestor SplDoublyLinkedList)' => [$d, self::php($d, '$c = \\SplStack::class;'), 'F10 (d): class `splstack`'];
        yield 'CE-16 $x->unserialize($d), untyped' => [$d, self::php($d, '$x->unserialize($d);'), 'F10 (j): a call named `unserialize`'];
        yield 'CE-16 $x->__wakeup()' => [$d, self::php($d, '$x->__wakeup();'), 'F10 (j): a call named `__wakeup`'];
        yield 'CE-16 $x->__unserialize($a)' => [$d, self::php($d, '$x->__unserialize($a);'), 'F10 (j): a call named `__unserialize`'];
        yield 'CE-16 the reviewer\'s probe p7 (unserialize on a SplDoublyLinkedList)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(string \$data): int\n    {\n        \$l = new \\SplDoublyLinkedList();\n        \$l->unserialize(\$data);\n\n        return \\count(\$l);\n    }\n}"), 'F10 (j): a call named `unserialize`'];
        yield 'CE-16 [$x, \'unserialize\'] in a callable position' => [$d, self::php($d, "array_map([\$x, 'unserialize'], \$xs);"), 'F10 (j): callable reference to the method `unserialize`'];
        yield 'CE-16 \'SplObjectStorage::unserialize\' as a plain argument' => [$d, self::php($d, "\$o->run('SplObjectStorage::unserialize');"), 'F10 (j): callable reference to the method `unserialize`'];
        // (7) R2412-2 F10 (h′): the class-name argument of an internal constructor (IteratorIterator) is absent or X::class (CE-17)
        $hPrime = 'F10 (h′): the class-name argument `$class` of `IteratorIterator::__construct`';
        yield 'CE-17 new \\IteratorIterator($this, \'X\\Y\')' => [$d, self::php($d, "final class Fixture implements \\IteratorAggregate\n{\n    public function getIterator(): \\Iterator\n    {\n        return new \\IteratorIterator(\$this, 'X\\\\Y');\n    }\n}"), $hPrime];
        yield 'CE-17 new \\IteratorIterator($this, $c)' => [$d, self::php($d, "final class Fixture implements \\IteratorAggregate\n{\n    public function __construct(private string \$c)\n    {\n    }\n\n    public function getIterator(): \\Iterator\n    {\n        return new \\IteratorIterator(\$this, \$this->c);\n    }\n}"), $hPrime];
        yield 'CE-17 new \\IteratorIterator(...$a)' => [$d, self::php($d, '$i = new \\IteratorIterator(...$a);'), $hPrime];
        yield 'CE-17 new \\IteratorIterator($it, class: Issue::class) (named)' => [$d, self::php($d, '$i = new \\IteratorIterator($it, class: Issue::class);'), $hPrime];

        // C-1a-f (plan §35, §35.12; D-555, D-556). B1 — F10 (k): a Domain class (named or anonymous) whose resolved,
        // lower-cased `extends` is in S_k (IteratorIterator and its scan-allowed internal descendants) is refused
        $k = 'F10 (k): class `app\\contexts\\communication\\domain\\newsletter\\p` extends ';
        yield 'K-1 final class P extends \\IteratorIterator {}' => [$d, self::php($d, "final class P extends \\IteratorIterator\n{\n}"), $k . '`iteratoriterator`'];
        yield 'K-2 extends \\IteratorIterator with parent::__construct($i, $c)' => [$d, self::php($d, "final class P extends \\IteratorIterator\n{\n    public function __construct(\\Iterator \$i, string \$c)\n    {\n        parent::__construct(\$i, \$c);\n    }\n}"), $k . '`iteratoriterator`'];
        yield 'K-3 new class($i, $c) extends \\IteratorIterator {}' => [$d, self::php($d, "final class Fixture\n{\n    public function m(\\Iterator \$i, string \$c): \\Iterator\n    {\n        return new class (\$i, \$c) extends \\IteratorIterator {\n        };\n    }\n}"), 'F10 (k): class `class@anonymous` extends `iteratoriterator`'];
        yield 'K-4 extends \\FilterIterator calling \\IteratorIterator::__construct($i, $c)' => [$d, self::php($d, "final class P extends \\FilterIterator\n{\n    public function __construct(\\Iterator \$i, string \$c)\n    {\n        \\IteratorIterator::__construct(\$i, \$c);\n    }\n\n    public function accept(): bool\n    {\n        return true;\n    }\n}"), $k . '`filteriterator`'];
        yield 'K-5 use IteratorIterator as It; extends It' => [$d, self::php($d, "use IteratorIterator as It;\n\nfinal class P extends It\n{\n}"), $k . '`iteratoriterator`'];
        yield 'K-6 final class P extends \\LimitIterator {}' => [$d, self::php($d, "final class P extends \\LimitIterator\n{\n}"), $k . '`limititerator`'];
        yield 'K-9 final class P extends \\iteratoriterator {} (lower case)' => [$d, self::php($d, "final class P extends \\iteratoriterator\n{\n}"), $k . '`iteratoriterator`'];
        // B1b — F10 (k′) (Q-C1-19 (a), D-556): a static call X::__construct(…) whose X resolves to a member of S_k
        $kPrime = 'F10 (k′): a static call `iteratoriterator::__construct(…)`';
        yield 'K-7 \\IteratorIterator::__construct($i, $c) in a trait' => [$d, self::php($d, "trait T\n{\n    public function init(\\Iterator \$i, string \$c): void\n    {\n        \\IteratorIterator::__construct(\$i, \$c);\n    }\n}"), $kPrime];
        yield 'K-8 \\IteratorIterator::__construct($i, $c) in a closure' => [$d, self::php($d, "\$f = function (\\Iterator \$i, string \$c): void {\n    \\IteratorIterator::__construct(\$i, \$c);\n};"), $kPrime];
        // B2 — I1 narrowed (D-555 (2), R2415-7): outside callable positions the method part is refused only when it
        // contains `::`, for every first element; callable positions stay strict (plain identifier)
        yield 'I1-3 $o->run([$this, \'parent::m\'])' => [$d, self::php($d, "\$o->run([\$this, 'parent::m']);"), 'C1aR-3: the method part `parent::m`'];
        yield 'I1-4 $o->run([$this, \'Other\\X::m\'])' => [$d, self::php($d, "\$o->run([\$this, 'Other\\\\X::m']);"), 'C1aR-3: the method part `Other\\X::m`'];
        yield 'I1-5 $o->run([1 => \'parent::m\', 0 => $this])' => [$d, self::php($d, "\$o->run([1 => 'parent::m', 0 => \$this]);"), 'C1aR-3: the method part `parent::m`'];
        yield 'I1-6 array_map([$this, \'von Neumann\'], $xs) (callable position)' => [$d, self::php($d, "\$r = array_map([\$this, 'von Neumann'], \$xs);"), 'C1aR-3: the method part `von Neumann`'];
        yield 'I1-7 $o->run([$this, \'call\'])' => [$d, self::php($d, "\$o->run([\$this, 'call']);"), 'F10 (j): callable reference to the method `call`'];
        yield 'I1-8 $o->run([\'DB\', \'Other::m\'])' => [$d, self::php($d, "\$o->run(['DB', 'Other::m']);"), 'C1aR-3: the method part `Other::m`'];
        // B3 — I2 narrowed (D-555 (3), R2415-3/5/6): in C1aR2-1 a string is class-like only if it can resolve to a class
        $spread = 'C1aR2-1: a call-argument array with a class-like string item and a spread item';
        $built = 'C1aR2-1: a call-argument array with a class-like string item and an interpolated or concatenated string item';
        yield 'I2-3 $o->run([\'DB\', ...$more])' => [$d, self::php($d, "\$o->run(['DB', ...\$more]);"), $spread];
        yield 'I2-4 $o->run([\'DB\', "{$n}"])' => [$d, self::php($d, "\$o->run(['DB', \"{\$n}\"]);"), $built];
        yield 'I2-5 $o->run([\'Excel\', ...$m]) (installed.json alias)' => [$d, self::php($d, "\$o->run(['Excel', ...\$m]);"), $spread];
        yield 'I2-7 $o->run([\'db\', ...$m]) (lower-case alias)' => [$d, self::php($d, "\$o->run(['db', ...\$m]);"), $spread];
        yield 'I2-9 $o->run([0 => \'x\', 0 => \'DB\', 1 => \'select\'])' => [$d, self::php($d, "\$o->run([0 => 'x', 0 => 'DB', 1 => 'select']);"), $dup];
        yield 'I2-10 $o->run([\'GeoLocation\', ...$m]) (config/app.php alias only)' => [$d, self::php($d, "\$o->run(['GeoLocation', ...\$m]);"), $spread];
        yield 'I2-11 $o->run([\'Vite\', ...$m]) (defaultAliases() only)' => [$d, self::php($d, "\$o->run(['Vite', ...\$m]);"), $spread];
    }

    /** @return iterable<string, array{string, string, string}> N11: every inventory class in every position */
    public static function inventoryPositions(): iterable
    {
        $i = self::I;
        foreach (self::INVENTORY_CLASSES as $class) {
            $rule = 'rule 3: prohibited: `' . strtolower($class) . '`';
            yield "N11 use $class" => [$i, self::php($i, "use $class;"), $rule];
            yield "N11 new $class" => [$i, self::php($i, "\$x = new \\$class();"), $rule];
            yield "N11 ::class $class" => [$i, self::php($i, "\$c = \\$class::class;"), $rule];
            yield "N11 type $class" => [$i, self::php($i, "final class Fixture\n{\n    public function m(\\$class \$x): void\n    {\n    }\n}"), $rule];
            yield "N11 catch $class" => [$i, self::php($i, "try {\n} catch (\\$class \$e) {\n}"), $rule];
            yield "N11 attribute $class" => [$i, self::php($i, "#[\\$class]\nfinal class Fixture\n{\n}"), $rule];
        }
    }

    /** @return iterable<string, array{string, string, string}> N18: every forbidden table in every form */
    public static function tableForms(): iterable
    {
        $i = self::I;
        foreach (self::TABLE_NAMES as $t) {
            foreach ([
                "'$t'" => 'quoted', "\"$t\"" => 'quoted', "'x `$t` y'" => 'quoted', "'public.$t'" => 'quoted', "'$t as x'" => 'quoted',
                "'select 1 from $t'" => 'in SQL', "'select 1 from x join $t on 1 = 1'" => 'in SQL', "'insert into $t (a) values (1)'" => 'in SQL',
                "'update $t set a = 1'" => 'in SQL', "'truncate table $t'" => 'in SQL', "'select 1 from public.$t'" => 'in SQL',
            ] as $literal => $form) {
                $rule = str_starts_with($t, 'org_membership') ? '§5.4: ledger table' : "§5.4: table, $form";
                yield "N18 $t $literal" => [$i, self::php($i, "\$q = $literal;"), $rule];
            }
        }
    }

    /** @param list<string> $allowlist */
    #[DataProvider('negatives')]
    #[DataProvider('inventoryPositions')]
    #[DataProvider('tableForms')]
    public function test_negative_case_is_flagged_with_its_rule(string $path, string $source, string $rule, array $allowlist = []): void
    {
        self::assertFlagged(self::scan($path, $source, $allowlist), $rule);
    }

    // ------------------------------------------------------------------ the matrix (positive cases)

    /** @return iterable<string, array{0: string, 1: string, 2?: list<string>}> case => [path, source, allowlist] */
    public static function positives(): iterable
    {
        $d = self::D;
        $a = self::A;
        $i = self::I;

        yield 'P1 own classes, grouped and aliased' => [$d, self::php($d, "use App\\Contexts\\Communication\\Domain\\Newsletter\\{Issue, Series as S};\nuse App\\Contexts\\Communication\\Domain\\Newsletter\\Delivery as Dl;\n\$x = new Issue();\n\$y = S::class;\n\$z = new Dl();")];
        yield 'P1 own layers from Infrastructure' => [$i, self::php($i, "use App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\nuse App\\Contexts\\Communication\\Application\\Port;\nuse App\\Contexts\\Communication\\Infrastructure\\Other\\Adapter;")];
        yield 'P1 own Domain and Application from Application' => [$a, self::php($a, "use App\\Contexts\\Communication\\Domain\\Newsletter\\Issue;\nuse App\\Contexts\\Communication\\Application\\Port\\SendPort;")];
        yield 'P2 TenantId, plain and aliased' => [$d, self::php($d, "use App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;\nuse App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId as T;\n\$a = TenantId::class;\n\$b = T::class;")];
        yield 'P3 \\DateTimeImmutable in Infrastructure' => [$i, self::php($i, "\$d = new \\DateTimeImmutable('now');")];
        foreach ([$d => 'Domain', $a => 'Application', $i => 'Infrastructure'] as $path => $layer) {
            yield "P3 InvalidArgumentException and an enum ($layer)" => [$path, self::php($path, "enum State: string\n{\n    case Draft = 'draft';\n}\n\nthrow new \\InvalidArgumentException('x');")];
        }
        yield 'P4 allowlisted and listed published class, plain and aliased' => [$i, self::php($i, 'use ' . self::ROOT_UNIT . ";\nuse " . self::ROOT_UNIT . " as R;\n\$a = RootUnitIdentity::class;\n\$b = R::class;"), [self::ROOT_UNIT]];
        yield 'P5 own column and class' => [$d, self::php($d, "final class NewsletterIssue\n{\n    private string \$c = 'newsletter_series_id';\n}")];
        yield 'P5 own table' => [$i, self::php($i, "\$t = 'communication_newsletter_deliveries';\n\$sql = 'select * from communication_newsletter_deliveries';")];
        foreach ([$d => 'Domain', $i => 'Infrastructure'] as $path => $layer) {
            yield "P6 sendNewsletter as a string and a method name ($layer)" => [$path, self::php($path, "\$m = 'FunctionalAct::sendNewsletter';\n\$x->send('FunctionalAct::sendNewsletter');\n\$a->sendNewsletter(\$s);")];
        }
        yield 'P7 allowlist entry in another case' => [$i, self::php($i, 'use ' . self::ROOT_UNIT . ';'), [strtolower(self::ROOT_UNIT)]];
        yield 'P8 enum, JsonSerializable, InvalidArgumentException in Domain' => [$d, self::php($d, "enum State: string\n{\n    case Draft = 'draft';\n}\n\nfinal class Fixture implements \\JsonSerializable\n{\n    public function jsonSerialize(): mixed\n    {\n        throw new \\InvalidArgumentException('x');\n    }\n}")];
        yield 'P9 qualified internals in Domain' => [$d, self::php($d, "use function sprintf;\n\$a = \\sprintf('%s', \$x);\n\$b = \\count(\$xs);\n\$c = \\PHP_EOL;\n\$e = \\PHP_INT_MAX;")];
        yield 'F-P1 unqualified internals in Domain' => [$d, self::php($d, "\$a = sprintf('%d', 1);\n\$b = count(\$xs);\n\$c = strlen(\$s);")];
        yield 'F-P2 constants and literals in Domain' => [$d, self::php($d, "\$a = PHP_EOL;\n\$b = PHP_INT_MAX;\n\$c = true;\n\$e = NULL;\n\$f = \\true;\n\$g = \\FALSE;\n\$h = \\null;")];
        yield 'F-P3 unqualified vendor helper in Infrastructure' => [$i, self::php($i, '$c = collect([]);')];
        yield 'F-P4 closures created and passed' => [$d, self::php($d, "\$a = array_map(fn (\$x) => \$x, \$xs);\nusort(\$xs, function (\$a, \$b) {\n    return \$a <=> \$b;\n});")];
        yield 'F-P5 approved extensions' => [$d, self::php($d, "preg_match('/^a\$/', \$s);\n\$j = json_encode(\$x);\n\$l = mb_strlen(\$s, 'UTF-8');\n\$f = PREG_SPLIT_NO_EMPTY;\n\$g = JSON_THROW_ON_ERROR;")];
        yield 'F-P6 string callable, throw, implements' => [$d, self::php($d, "\$a = array_filter(\$xs, 'is_string');\n\nfinal class Fixture implements \\JsonSerializable\n{\n    public function jsonSerialize(): mixed\n    {\n        throw new \\InvalidArgumentException('x');\n    }\n}")];
        yield 'F-P7 time formatting with explicit input' => [$d, self::php($d, "\$a = gmdate('c', \$t);\n\$b = gmmktime(0, 0, 0, 1, 1, 2026);\n\$c = checkdate(2, 29, 2028);")];
        yield 'F-P8 statically identifiable callbacks' => [$d, self::php($d, "final class Fixture\n{\n    public function m(array \$xs, string \$x): void\n    {\n        array_map(fn (\$x) => \$x->id(), \$xs);\n        usort(\$xs, [self::class, 'compare']);\n        array_map([\$this, 'normalise'], \$xs);\n        array_map(strlen(...), \$xs);\n        usort(\$xs, 'App\\\\Contexts\\\\Communication\\\\Domain\\\\Newsletter\\\\Issue::compare');\n        in_array(\$x, ['a', 'b']);\n    }\n}")];
        yield 'F-P9 data' => [$d, self::php($d, "final class Fixture\n{\n    public const STATES = ['queued', 'failed'];\n\n    public function m(string \$state): bool\n    {\n        \$formats = ['Y-m-d', 'H:i'];\n\n        return in_array(\$state, ['draft', 'sent']);\n    }\n}")];
        yield 'F-P10 Appendix A sample' => [$d, self::php($d, "\$a = strlen(\$s);\n\$b = sprintf('%s', \$s);\n\$c = array_map(fn (\$x) => \$x, \$xs);\n\$e = preg_match('/a/', \$s);\n\$f = json_encode(\$x);\n\$g = mb_strlen(\$s, 'UTF-8');\n\$h = intdiv(4, 2);")];
        yield 'CE-11 array_map(null, ...) zip idiom' => [$d, self::php($d, '$r = array_map(null, $a, $b);')];
        yield 'CE-12 mb_strlen with UTF-8' => [$d, self::php($d, "\$r = mb_strlen(\$s, 'UTF-8');")];
        yield 'CE-12 mb_strlen with utf-8 by name' => [$d, self::php($d, "\$r = mb_strlen(\$s, encoding: 'utf-8');")];
        yield 'CE-12 sprintf d s .2F' => [$d, self::php($d, "\$r = sprintf('%d %s %.2F', \$a, \$b, \$c);")];
        yield 'CE-12 sprintf admitted conversions' => [$d, self::php($d, "\$r = sprintf('%.2F|%h|%H|%b|%o|%c|%u|%x|%X|%%|%05d|%-10s|%+d|%\\'*8s|%1\$s', \$a, \$b, \$c, \$e, \$f, \$g, \$h, \$i, \$j, \$k, \$l, \$m, \$n);")];
        yield 'F10 (i) sort with named flags' => [$d, self::php($d, "sort(\$xs);\nsort(\$xs, SORT_STRING | SORT_FLAG_CASE);\n\$u = array_unique(\$xs, \\SORT_REGULAR);")];
        yield 'F10 (h) is_a and get_class allowed forms' => [$d, self::php($d, "\$a = is_a(\$x, Issue::class);\n\$b = is_a(\$x, Issue::class, false);\n\$c = get_class(\$x);")];
        yield 'N31c README.md without PHP' => ['app/Contexts/Communication/README.md', "# Communication\n\nOwns newsletter series and issues.\n"];

        // C-1a-r controls
        yield 'C1aR-2 (1) control: internal classes without a refused ancestor' => [$d, self::php($d, "\$e = new \\LogicException('x');\n\$r = \\RecursiveIteratorIterator::class;")];
        yield 'C1aR-2 (3) control: declaring (not calling) methods named __invoke and call' => [$d, self::php($d, "final class Fixture\n{\n    public function __invoke(): int\n    {\n        return 1;\n    }\n\n    public function call(): int\n    {\n        return 2;\n    }\n}")];
        yield 'C1aR-2 (3) control: array_map with an arrow function' => [$d, self::php($d, '$r = array_map(fn ($x) => $x, $xs);')];
        yield 'C1aR-3 (c) control: [parent::class, \'cmp\'] and [static::class, \'cmp\']' => [$d, self::php($d, "final class Fixture extends Base\n{\n    public function m(array \$xs): void\n    {\n        usort(\$xs, [parent::class, 'cmp']);\n        usort(\$xs, [static::class, 'cmp']);\n    }\n}")];
        yield 'C1aR-3 control: plain-argument data keeps F11 (6)' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): void\n    {\n        \$this->o->label(['Date', 'now']);\n        \$this->o->run([\$this->repo, 'find']);\n        \$this->o->send('Str::upper');\n    }\n}")];
        yield 'C1aR2-1 control: spreads and data without a class-like item' => [$d, self::php($d, "\$o->run([...\$a, ...\$b]);\n\$r = in_array(\$x, ['a', 'b']);\n\$o->run([0 => 'a', 0 => 'b']);\n\$o->run(['draft', ...\$more]);\n\$o->run(['state', \"draft{\$n}\"]);")];
        yield 'F10 (h′) control: new \\IteratorIterator($it) and with an allowed X::class' => [$d, self::php($d, "\$i = new \\IteratorIterator(\$it);\n\$j = new \\IteratorIterator(\$it, Issue::class);")];

        // C-1a-f controls (plan §35.4, §35.12)
        yield 'KC-1 new \\IteratorIterator($it)' => [$d, self::php($d, '$i = new \\IteratorIterator($it);')];
        yield 'KC-2 new \\LimitIterator($it, 0, 5)' => [$d, self::php($d, '$l = new \\LimitIterator($it, 0, 5);')];
        yield 'KC-3 final class P extends Base {} (own Domain class)' => [$d, self::php($d, "final class P extends Base\n{\n}")];
        yield 'KC-4 final class P implements \\IteratorAggregate' => [$d, self::php($d, "final class P implements \\IteratorAggregate\n{\n    public function getIterator(): \\Iterator\n    {\n        return new \\EmptyIterator();\n    }\n}")];
        // F10 (k′) stays narrow (D-556 (1)): other __construct calls, parent::__construct to a non-S_k parent, new of S_k
        yield 'K′C-1 parent::__construct($m) to a non-S_k internal parent' => [$d, self::php($d, "final class E extends \\InvalidArgumentException\n{\n    public function __construct(string \$m)\n    {\n        parent::__construct(\$m);\n    }\n}")];
        yield 'K′C-2 Base::__construct() and parent::__construct() of an own Domain class' => [$d, self::php($d, "final class P extends Base\n{\n    public function __construct()\n    {\n        parent::__construct();\n        Base::__construct();\n    }\n}")];
        yield 'K′C-3 \\Exception::__construct($m) in a trait' => [$d, self::php($d, "trait T\n{\n    public function init(string \$m): void\n    {\n        \\Exception::__construct(\$m);\n    }\n}")];
        yield 'K′C-4 new of S_k members in a closure' => [$d, self::php($d, "\$f = function (\\Iterator \$i): \\Iterator {\n    return new \\LimitIterator(new \\IteratorIterator(\$i), 0, 5);\n};")];
        yield 'I1-1 implode(\' \', [$this->first, \'von Neumann\'])' => [$d, self::php($d, "final class Fixture\n{\n    public function m(): string\n    {\n        return implode(' ', [\$this->first, 'von Neumann']);\n    }\n}")];
        yield 'I1-2 in_array($x, [$a, \'n/a\'], true)' => [$d, self::php($d, "\$r = in_array(\$x, [\$a, 'n/a'], true);")];
        yield 'I2-1 $o->run([\'Draft\', ...$more])' => [$d, self::php($d, "\$o->run(['Draft', ...\$more]);")];
        yield 'I2-2 $o->run([\'Issue\', "sent {$n}"])' => [$d, self::php($d, "\$o->run(['Issue', \"sent {\$n}\"]);")];
        yield 'I2-8 $o->run([0 => \'x\', 0 => \'Draft\', 1 => \'select\'])' => [$d, self::php($d, "\$o->run([0 => 'x', 0 => 'Draft', 1 => 'select']);")];
    }

    /** @param list<string> $allowlist */
    #[DataProvider('positives')]
    public function test_positive_case_is_allowed(string $path, string $source, array $allowlist = []): void
    {
        $this->assertSame([], self::scan($path, $source, $allowlist));
    }

    // ------------------------------------------------------------------ C-1a-g: F10 (k″) (plan §35.13 – §35.16; D-557 … D-560)

    /** The exact F10 (k″) message (plan §35.16.2): `{form}` lower-cased, `{where}` the runtime-bound position or `in the Domain`. */
    private static function kDoublePrimeMessage(string $form, string $where): string
    {
        return "F10 (k″): $form $where — the class it names is bound at runtime (a runtime class name could be autoloaded)";
    }

    /**
     * F10 (k″) rows K-10 … K-36: F1 `parent|self|static::__construct(…)` and F3 `new parent|self|static(…)` in a
     * runtime-bound position (the nearest enclosing function-like is a closure, an arrow function, or a method or property
     * hook of a trait); F2 `->__construct(…)` and F4 `[…, '__construct']` in every Domain position (D-559).
     *
     * @return iterable<string, array{string, string}> case => [Domain body, the one expected message]
     */
    public static function kDoublePrimeRows(): iterable
    {
        $m = self::kDoublePrimeMessage(...);
        $trait = 'inside a trait method';
        $hook = 'inside a trait property hook';
        $closure = 'inside a closure';
        $arrow = 'inside an arrow function';
        $domain = 'in the Domain';

        // B4a — the positions and F1
        yield 'K-10 trait method: parent::__construct($i, $c)' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    parent::__construct($i, $c);
                }
            }
            PHP, $m('parent::__construct(…)', $trait)];
        yield 'K-11 trait method: self::__construct($i, $c)' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    self::__construct($i, $c);
                }
            }
            PHP, $m('self::__construct(…)', $trait)];
        yield 'K-12 trait method: static::__construct($i, $c)' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    static::__construct($i, $c);
                }
            }
            PHP, $m('static::__construct(…)', $trait)];
        yield 'K-13 closure in a parentless class: parent::__construct($i, $c)' => [<<<'PHP'
            final class P
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return function () use ($i, $c): void {
                        parent::__construct($i, $c);
                    };
                }
            }
            PHP, $m('parent::__construct(…)', $closure)];
        yield 'K-14 arrow function in a class extending its own Domain Base: parent::__construct($i, $c)' => [<<<'PHP'
            final class P extends Base
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return fn () => parent::__construct($i, $c);
                }
            }
            PHP, $m('parent::__construct(…)', $arrow)];
        yield 'K-15 closure: self::__construct($i, $c)' => [<<<'PHP'
            final class P
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return function () use ($i, $c): void {
                        self::__construct($i, $c);
                    };
                }
            }
            PHP, $m('self::__construct(…)', $closure)];
        yield 'K-16 closure: $f = parent::__construct(...) (first-class callable)' => [<<<'PHP'
            final class P extends Base
            {
                public function m(): \Closure
                {
                    return function (): \Closure {
                        $f = parent::__construct(...);

                        return $f;
                    };
                }
            }
            PHP, $m('parent::__construct(…)', $closure)];
        yield 'K-17 static closure: parent::__construct($i, $c) (fail closed)' => [<<<'PHP'
            final class P extends Base
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return static function () use ($i, $c): void {
                        parent::__construct($i, $c);
                    };
                }
            }
            PHP, $m('parent::__construct(…)', $closure)];
        yield 'K-18 trait method: PARENT::__CONSTRUCT($i, $c) (case)' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    PARENT::__CONSTRUCT($i, $c);
                }
            }
            PHP, $m('parent::__construct(…)', $trait)];
        yield 'K-19 trait property hook: parent::__construct($this->i, $v)' => [<<<'PHP'
            trait T
            {
                public string $h {
                    set(string $v) {
                        parent::__construct($this->i, $v);
                    }
                }
            }
            PHP, $m('parent::__construct(…)', $hook)];
        yield 'K-28 trait promoted-parameter set hook: parent::__construct(new \EmptyIterator(), $v)' => [<<<'PHP'
            trait T { public function __construct(public string $h { set(string $v) { parent::__construct(new \EmptyIterator(), $v); } }) {} }
            PHP, $m('parent::__construct(…)', $hook)];

        // B4b — F2, everywhere
        yield 'K-20 trait method: $this->__construct($i, $c)' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    $this->__construct($i, $c);
                }
            }
            PHP, $m('->__construct(…)', $trait)];
        yield 'K-21 closure: $this?->__construct($i, $c)' => [<<<'PHP'
            final class P
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return function () use ($i, $c): void {
                        $this?->__construct($i, $c);
                    };
                }
            }
            PHP, $m('->__construct(…)', $closure)];
        yield 'K-27 trait method: $f = $this->__construct(...)' => [<<<'PHP'
            trait T
            {
                public function init(): \Closure
                {
                    $f = $this->__construct(...);

                    return $f;
                }
            }
            PHP, $m('->__construct(…)', $trait)];
        yield 'K-29 class method: $it->__construct($a, $c) (object $it)' => [<<<'PHP'
            final class P
            {
                public function m(object $it, \Iterator $a, string $c): void
                {
                    $it->__construct($a, $c);
                }
            }
            PHP, $m('->__construct(…)', $domain)];
        yield 'K-30 class method: $it->__construct($a, $c) (\IteratorIterator $it)' => [<<<'PHP'
            final class P
            {
                public function m(\IteratorIterator $it, \Iterator $a, string $c): void
                {
                    $it->__construct($a, $c);
                }
            }
            PHP, $m('->__construct(…)', $domain)];
        yield 'K-32 class method: $f = $it->__construct(...)' => [<<<'PHP'
            final class P
            {
                public function m(object $it): \Closure
                {
                    $f = $it->__construct(...);

                    return $f;
                }
            }
            PHP, $m('->__construct(…)', $domain)];

        // B4c — F3
        yield 'K-22 trait method: return new parent($i, $c)' => [<<<'PHP'
            trait T
            {
                public function make(\Iterator $i, string $c): object
                {
                    return new parent($i, $c);
                }
            }
            PHP, $m('new parent(…)', $trait)];
        yield 'K-23 arrow function: fn () => new self($i, $c)' => [<<<'PHP'
            final class P
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return fn () => new self($i, $c);
                }
            }
            PHP, $m('new self(…)', $arrow)];
        yield 'K-24 static closure: return new static($i, $c) (the proven route)' => [<<<'PHP'
            final class P
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return static function () use ($i, $c): object {
                        return new static($i, $c);
                    };
                }
            }
            PHP, $m('new static(…)', $closure)];
        yield 'K-35 trait method parameter default: new parent(new Agg(), \'X\')' => [<<<'PHP'
            trait T
            {
                public function init(object $o = new parent(new Agg(), 'X')): void
                {
                }
            }
            PHP, $m('new parent(…)', $trait)];

        // B4d — F4, everywhere
        yield 'K-25 trait method: array_map([$this, \'__construct\'], [$i], [$c])' => [<<<'PHP'
            trait T
            {
                public function init(\Iterator $i, string $c): void
                {
                    array_map([$this, '__construct'], [$i], [$c]);
                }
            }
            PHP, $m("[…, '__construct']", $trait)];
        yield 'K-26 closure: array_map([parent::class, \'__construct\'], [$i], [$c])' => [<<<'PHP'
            final class P extends Base
            {
                public function m(\Iterator $i, string $c): \Closure
                {
                    return function () use ($i, $c): void {
                        array_map([parent::class, '__construct'], [$i], [$c]);
                    };
                }
            }
            PHP, $m("[…, '__construct']", $closure)];
        yield 'K-31 class method: return [$it, \'__construct\']' => [<<<'PHP'
            final class P
            {
                public function m(object $it): array
                {
                    return [$it, '__construct'];
                }
            }
            PHP, $m("[…, '__construct']", $domain)];
        yield 'K-33 class method: array_map([1 => \'__construct\', 0 => $this], $xs) (reversed keys)' => [<<<'PHP'
            final class P
            {
                public function m(array $xs): array
                {
                    return array_map([1 => '__construct', 0 => $this], $xs);
                }
            }
            PHP, $m("[…, '__construct']", $domain)];
        yield 'K-34 class method: return [$it, \'__CONSTRUCT\'] (case)' => [<<<'PHP'
            final class P
            {
                public function m(object $it): array
                {
                    return [$it, '__CONSTRUCT'];
                }
            }
            PHP, $m("[…, '__construct']", $domain)];
        yield 'K-36 class method: return [$k => $it, 1 => \'__construct\'] (computed key; fail closed)' => [<<<'PHP'
            final class P
            {
                public function m(int $k, object $it): array
                {
                    return [$k => $it, 1 => '__construct'];
                }
            }
            PHP, $m("[…, '__construct']", $domain)];
    }

    /** Every K-row reports exactly its one F10 (k″) message and nothing else (plan §35.16.2). */
    #[DataProvider('kDoublePrimeRows')]
    public function test_F10_k_double_prime_refuses_with_its_exact_message(string $body, string $message): void
    {
        $d = self::D;
        $this->assertSame(["$d: $message"], self::scan($d, self::php($d, $body)));
    }

    /**
     * F10 (k″) controls K″C-1 … K″C-12, K″C-14 (K″C-13 dropped, §35.16.7): class-owned positions keep F10 (k)/(k′); named
     * construction, named factories and other callables stay allowed.
     *
     * @return iterable<string, array{string}>
     */
    public static function kDoublePrimeControls(): iterable
    {
        yield 'K″C-1 class constructor: parent::__construct($m) (extends \InvalidArgumentException)' => [<<<'PHP'
            final class E extends \InvalidArgumentException
            {
                public function __construct(string $m)
                {
                    parent::__construct($m);
                }
            }
            PHP];
        yield 'K″C-2 closure containing an anonymous class whose constructor calls parent::__construct($x)' => [<<<'PHP'
            final class Fixture
            {
                public function m(): \Closure
                {
                    return function (string $x): object {
                        return new class ($x) extends Base {
                            public function __construct(string $x)
                            {
                                parent::__construct($x);
                            }
                        };
                    };
                }
            }
            PHP];
        yield 'K″C-3 trait method: \Exception::__construct($m) (named, not S_k)' => [<<<'PHP'
            trait T
            {
                public function init(string $m): void
                {
                    \Exception::__construct($m);
                }
            }
            PHP];
        yield 'K″C-4 trait method: parent::describe() (not a constructor)' => [<<<'PHP'
            trait T
            {
                public function d(): string
                {
                    return parent::describe();
                }
            }
            PHP];
        yield 'K″C-5 closure: new \LimitIterator($it, 0, 5) and $this->m($it)' => [<<<'PHP'
            final class Fixture
            {
                public function m(\Iterator $it): \Closure
                {
                    return function () use ($it): \Iterator {
                        $this->m($it);

                        return new \LimitIterator($it, 0, 5);
                    };
                }
            }
            PHP];
        yield 'K″C-6 final class static factory: return new self($v)' => [<<<'PHP'
            final class Code
            {
                private function __construct(private string $v)
                {
                }

                public static function of(string $v): self
                {
                    return new self($v);
                }
            }
            PHP];
        yield 'K″C-7 final class property hook: $this->v = is_string($v) ? new Code($v) : $v' => [<<<'PHP'
            final class Fixture
            {
                public Code $v {
                    set (Code|string $v) {
                        $this->v = is_string($v) ? new Code($v) : $v;
                    }
                }
            }
            PHP];
        yield 'K″C-8 trait method containing an anonymous class whose constructor calls parent::__construct($x)' => [<<<'PHP'
            trait T
            {
                public function make(string $x): object
                {
                    return new class ($x) extends Base {
                        public function __construct(string $x)
                        {
                            parent::__construct($x);
                        }
                    };
                }
            }
            PHP];
        yield 'K″C-9 closure: array_map(fn ($r) => new Recipient($r), $rows) (named class)' => [<<<'PHP'
            final class Fixture
            {
                public function m(array $rows): \Closure
                {
                    return function () use ($rows): array {
                        return array_map(fn ($r) => new Recipient($r), $rows);
                    };
                }
            }
            PHP];
        yield 'K″C-10 closure: array_map([$this, \'apply\'], $xs)' => [<<<'PHP'
            final class Fixture
            {
                public function m(array $xs): \Closure
                {
                    return function () use ($xs): array {
                        return array_map([$this, 'apply'], $xs);
                    };
                }

                private function apply(string $x): string
                {
                    return $x;
                }
            }
            PHP];
        yield 'K″C-11 arrow function in a static factory: array_map(fn ($v) => self::of($v), $vs) (the workaround)' => [<<<'PHP'
            final class Code
            {
                private function __construct(private string $v)
                {
                }

                public static function of(string $v): self
                {
                    return new self($v);
                }

                public static function all(array $vs): array
                {
                    return array_map(fn ($v) => self::of($v), $vs);
                }
            }
            PHP];
        yield 'K″C-12 static factory: array_map(self::of(...), $vs)' => [<<<'PHP'
            final class Code
            {
                private function __construct(private string $v)
                {
                }

                public static function of(string $v): self
                {
                    return new self($v);
                }

                public static function all(array $vs): array
                {
                    return array_map(self::of(...), $vs);
                }
            }
            PHP];
        yield 'K″C-14 property hook of an anonymous class inside a trait method: parent::__construct($v)' => [<<<'PHP'
            trait T
            {
                public function make(): object
                {
                    return new class extends Base {
                        public string $h {
                            set(string $v) {
                                parent::__construct($v);
                            }
                        }
                    };
                }
            }
            PHP];
    }

    #[DataProvider('kDoublePrimeControls')]
    public function test_F10_k_double_prime_control_is_allowed(string $body): void
    {
        $d = self::D;
        $this->assertSame([], self::scan($d, self::php($d, $body)));
    }

    // ------------------------------------------------------------------ §6: the named closure tests (C0b2R-1 … C0b2R-6)

    public function test_whitespace_around_group_separator_is_resolved(): void
    {
        $i = self::I;
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\Contexts \\{Membership\\X};')), 'rule 3: prohibited: `app\\contexts\\membership\\x`', 'N3 context');
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\Models \\{User};')), 'rule 3: prohibited: `app\\models\\user`', 'N3 models');
    }

    public function test_comment_inside_use(): void
    {
        $i = self::I;
        $v = self::scan($i, self::php($i, "use /* x */ App\\Models;\n\$u = Models\\User::find(1);"));
        self::assertFlagged($v, 'rule 3: prohibited: `app\\models\\user`', 'N4');
        self::assertFlagged($v, 'rule 5: default deny: `app\\models`', 'N4 namespace import');
    }

    public function test_lower_case_namespace_import(): void
    {
        $i = self::I;
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\Http\\controllers;')), 'rule 5: default deny: `app\\http\\controllers`', 'N5');
    }

    public function test_namespace_import_detected_without_filesystem(): void
    {
        $i = self::I;
        // a namespace that exists as a folder and one that exists nowhere are refused alike: no file-system check
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\Http\\Controllers;')), 'rule 5: default deny: `app\\http\\controllers`');
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\NowhereC1a\\Deeper;')), 'rule 5: default deny: `app\\nowherec1a\\deeper`');
        self::assertFlagged(self::scan($i, self::php($i, 'use App\\Contexts\\Organisation;')), 'rule 4: another context: `app\\contexts\\organisation`');
    }

    public function test_alias_of_allowlisted_published_class_is_allowed(): void
    {
        $i = self::I;
        $this->assertSame([], self::scan($i, self::php($i, 'use ' . self::ROOT_UNIT . " as Root;\n\$r = Root::class;"), [self::ROOT_UNIT]));
        // the same alias without the allowlist entry is refused (the allowlist, not the alias, decides)
        self::assertFlagged(self::scan($i, self::php($i, 'use ' . self::ROOT_UNIT . " as Root;\n\$r = Root::class;")), 'rule 4: another context');
    }

    public function test_shared_alias_allowed(): void
    {
        foreach ([self::D, self::A, self::I] as $path) {
            $this->assertSame([], self::scan($path, self::php($path, "use App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId as T;\nuse App\\Contexts\\Shared\\Domain\\{ValueObjects\\TenantId as T2};\n\$t = T::class;")), $path);
        }
    }

    public function test_pcre_error_fails_closed(): void
    {
        $jit = ini_get('pcre.jit');
        $limit = ini_get('pcre.backtrack_limit');
        try {
            ini_set('pcre.jit', '0');
            ini_set('pcre.backtrack_limit', '1');
            $subject = str_repeat("'x ", 2000) . "\n";
            $violations = self::scan('app/Contexts/Communication/notes.md', $subject);
        } finally {
            ini_set('pcre.jit', (string) $jit);
            ini_set('pcre.backtrack_limit', (string) $limit);
        }
        self::assertFlagged($violations, '§5.4: PCRE error', 'N17');
    }

    public function test_unparseable_file_fails_closed(): void
    {
        $i = self::I;
        self::assertFlagged(self::scan($i, "<?php\n\nnamespace App\\Contexts\\Communication\\Infrastructure;\n\nfinal class {\n"), 'rule 0: unparseable', 'N16');
    }

    public function test_unqualified_name_in_legacy_namespace(): void
    {
        $v = self::scan(self::I, "<?php\n\nnamespace App\\Models;\n\n\$u = new User();\n");
        self::assertFlagged($v, 'rule 3: prohibited: `app\\models\\user`', 'N13');
        self::assertFlagged($v, 'rule 0: namespace', 'N13 namespace');
    }

    public function test_other_legacy_roots_denied(): void
    {
        $i = self::I;
        foreach (['App\\Traits\\EnsuresVoterMembership', 'App\\Observers\\UserOrganisationObserver', 'App\\Console\\Commands\\ActivateElectionCommand'] as $class) {
            self::assertFlagged(self::scan($i, self::php($i, "use $class;")), 'rule 5: default deny: `' . strtolower($class) . '`', "N14 $class");
        }
    }

    // ------------------------------------------------------------------ fixture-dependent cases

    public function test_F_N2_user_function_shadowing_an_internal_function(): void
    {
        if (!function_exists('App\\Contexts\\Communication\\Domain\\FixtureShadow\\sprintf')) {
            eval('namespace App\\Contexts\\Communication\\Domain\\FixtureShadow; function sprintf(...$a): string { return ""; }');
        }
        $path = 'app/Contexts/Communication/Domain/FixtureShadow/Fixture.php';
        self::assertFlagged(self::scan($path, self::php($path, "\$s = sprintf('%d', 1);")), 'F2', 'F-N2');
    }

    public function test_CE_6_shadowed_strlen(): void
    {
        if (!function_exists('App\\Contexts\\Communication\\Domain\\FixtureShadowStrlen\\strlen')) {
            eval('namespace App\\Contexts\\Communication\\Domain\\FixtureShadowStrlen; function strlen(string $s): int { return 0; }');
        }
        $path = 'app/Contexts/Communication/Domain/FixtureShadowStrlen/Fixture.php';
        self::assertFlagged(self::scan($path, self::php($path, "\$n = strlen('x');")), 'F2', 'CE-6');
    }

    public function test_F_N14_function_defined_by_eval_is_of_unknown_origin(): void
    {
        if (!function_exists('Tests\\Fixture\\C1a\\Fn14\\evald')) {
            eval('namespace Tests\\Fixture\\C1a\\Fn14; function evald(): int { return 1; }');
        }
        self::assertFlagged(self::scan(self::I, self::php(self::I, '\\Tests\\Fixture\\C1a\\Fn14\\evald();')), 'F4 (4)', 'F-N14');
    }

    public function test_F_N15_function_from_a_temporary_file_is_of_unknown_origin(): void
    {
        $dir = self::tempRoot('fn15');
        try {
            if (!function_exists('Tests\\Fixture\\C1a\\Fn15\\fromTemp')) {
                file_put_contents("$dir/fn15.php", "<?php\nnamespace Tests\\Fixture\\C1a\\Fn15;\nfunction fromTemp(): int { return 1; }\n");
                require_once "$dir/fn15.php";
            }
            self::assertFlagged(self::scan(self::I, self::php(self::I, '\\Tests\\Fixture\\C1a\\Fn15\\fromTemp();')), 'F4 (4)', 'F-N15');
        } finally {
            self::removeTree($dir);
        }
    }

    public function test_F_N17_application_directory_is_not_app(): void
    {
        $root = self::tempRoot('fn17');
        try {
            mkdir("$root/app");
            mkdir("$root/application");
            if (!function_exists('Tests\\Fixture\\C1a\\Fn17\\inApplication')) {
                file_put_contents("$root/application/x.php", "<?php\nnamespace Tests\\Fixture\\C1a\\Fn17;\nfunction inApplication(): int { return 1; }\n");
                require_once "$root/application/x.php";
            }
            if (!function_exists('Tests\\Fixture\\C1a\\Fn17\\inApp')) {
                file_put_contents("$root/app/y.php", "<?php\nnamespace Tests\\Fixture\\C1a\\Fn17;\nfunction inApp(): int { return 1; }\n");
                require_once "$root/app/y.php";
            }
            $real = realpath($root) ?: $root;
            $outside = self::scan(self::I, self::php(self::I, '\\Tests\\Fixture\\C1a\\Fn17\\inApplication();'), [], $real);
            self::assertFlagged($outside, 'F4 (4)', 'F-N17 application/');
            self::assertNotFlagged($outside, 'F4 (3)');
            // control: the same root's app/ IS the application layer (3)
            self::assertFlagged(self::scan(self::I, self::php(self::I, '\\Tests\\Fixture\\C1a\\Fn17\\inApp();'), [], $real), 'F4 (3)', 'F-N17 app/');
        } finally {
            self::removeTree($root);
        }
    }

    public function test_F_N8_user_constant_in_domain(): void
    {
        if (!defined('C1A_FIXTURE_FN8_CONSTANT')) {
            define('C1A_FIXTURE_FN8_CONSTANT', 1);
        }
        self::assertFlagged(self::scan(self::D, self::php(self::D, '$x = C1A_FIXTURE_FN8_CONSTANT;')), 'F6', 'F-N8');
        // outside the Domain a user constant is allowed (stated limit, C1P22-6)
        $this->assertSame([], self::scan(self::I, self::php(self::I, '$x = C1A_FIXTURE_FN8_CONSTANT;')));
    }

    public function test_F_N25_loaded_vendor_class_in_a_callable_array(): void
    {
        $this->assertTrue(class_exists(\Illuminate\Support\Str::class), 'the fixture loads the vendor class before the scan');
        self::assertFlagged(self::scan(self::D, self::php(self::D, "array_map(['Illuminate\\\\Support\\\\Str', 'lower'], \$xs);")), 'F11 (3)', 'F-N25 loaded');
    }

    /**
     * C1aR-1 with R2412-5 / R2413-2: the scan reads a 2-element array literal as a callable exactly when PHP's own array is
     * the list [class, method] — PHP's key normalisation (bool → 0/1, float → truncated int, decimal-integer string → int,
     * null → ""), overwritten keys and implicit keys included. Each literal is evaluated by PHP and compared with the scan.
     */
    public function test_C1aR2_1_key_normalisation_follows_php_array_semantics(): void
    {
        $c = "'DateTimeImmutable'";
        $m = "'createFromFormat'";
        $literals = [
            "[false => $c, true => $m]", "[true => $m, false => $c]", "[0.0 => $c, 1.0 => $m]", "[1.0 => $m, 0 => $c]",
            "['0' => $c, '1' => $m]", "[1 => $m, 0 => $c]", "[$c, $m]", "[0 => $c, $m]", "[FALSE => $c, \\true => $m]",
            "['00' => $c, 1 => $m]", "['1.0' => $m, 0 => $c]", "[false => $c, 0 => $m]",
            "[true => $c, 1 => $m]", "[1 => $c, 2 => $m]", "['' => $c, 1 => $m]",
        ];
        foreach ($literals as $literal) {
            $array = eval("return $literal;");
            $phpCallable = count($array) === 2 && ($array[0] ?? null) === 'DateTimeImmutable' && ($array[1] ?? null) === 'createFromFormat';
            $violations = self::scan(self::D, self::php(self::D, "\$o->run($literal);"));
            $scanCallable = (bool) array_filter($violations, static fn (string $v): bool => str_contains($v, ': F10 (f): callable reference to the method `createFromFormat`'));
            $this->assertSame($phpCallable, $scanCallable, ($phpCallable ? 'not detected: PHP calls ' : 'PHP does not call ') . "$literal; reported: " . json_encode($violations, JSON_UNESCAPED_SLASHES));
        }
    }

    /**
     * I2-6 / I2-6P (plan §35.12 R2415-1, R2415-6): a name that a registered Composer loader locates is resolvable. A
     * test-local ClassLoader with a non-null vendor directory (so getRegisteredLoaders() lists it) maps `probe_global`
     * and `ProbeGlobal` to files that do not exist; nothing is ever loaded; it is unregistered in `finally`.
     */
    private function withProbeLoader(callable $check): void
    {
        $root = self::tempRoot('i2-6');
        $vendor = $root . '/vendor';
        $loader = new \Composer\Autoload\ClassLoader($vendor);
        $loader->addClassMap(['probe_global' => "$vendor/never/probe_global.php", 'ProbeGlobal' => "$vendor/never/ProbeGlobal.php"]);
        $loader->register();
        try {
            $this->assertArrayHasKey($vendor, \Composer\Autoload\ClassLoader::getRegisteredLoaders(), 'the test-local loader is registered');
            $check();
            $this->assertFalse(class_exists('probe_global', false) || class_exists('ProbeGlobal', false), 'the classmap entries are never loaded');
        } finally {
            $loader->unregister();
            self::removeTree($root);
        }
        $this->assertArrayNotHasKey($vendor, \Composer\Autoload\ClassLoader::getRegisteredLoaders(), 'the test-local loader is unregistered');
    }

    public function test_I2_6_a_composer_classmap_key_is_resolvable(): void
    {
        $this->withProbeLoader(static function (): void {
            self::assertFlagged(self::scan(self::D, self::php(self::D, "\$o->run(['probe_global', ...\$m]);")), 'C1aR2-1: a call-argument array with a class-like string item and a spread item', 'I2-6');
        });
    }

    public function test_I2_6P_a_capitalised_composer_classmap_key_stays_refused(): void
    {
        $this->withProbeLoader(static function (): void {
            self::assertFlagged(self::scan(self::D, self::php(self::D, "\$o->run(['ProbeGlobal', ...\$m]);")), 'C1aR2-1: a call-argument array with a class-like string item and a spread item', 'I2-6P');
        });
    }

    /** I2-12 (plan §35.12 R2415-3): a non-literal `aliases` in the scan root's config/app.php fails closed (never executed). */
    public function test_I2_12_non_literal_config_aliases_fail_closed(): void
    {
        $root = self::tempRoot('i2-12');
        try {
            mkdir("$root/config");
            file_put_contents("$root/config/app.php", "<?php\n\nuse Illuminate\\Support\\Facades\\Facade;\n\nreturn [\n    'aliases' => Facade::defaultAliases()->merge([\n        'Probe' => \\stdClass::class,\n    ])->toArray(),\n];\n");
            self::assertFlagged(self::scan(self::D, self::php(self::D, "\$o->run(['Draft', ...\$m]);"), [], $root), 'I2: config/app.php aliases is not a literal array', 'I2-12');
        } finally {
            self::removeTree($root);
        }
    }

    /** F10 (k), plan §35.3: S_k pinned on PHP 8.5.11 (a ratchet, like L9; re-pin only in a reviewed change). */
    private const S_K_PINNED = [
        'appenditerator', 'cachingiterator', 'filteriterator', 'infiniteiterator', 'iteratoriterator', 'limititerator',
        'norewinditerator', 'parentiterator', 'recursivecachingiterator', 'recursivefilteriterator', 'recursiveregexiterator',
        'regexiterator',
    ];

    /**
     * K-P (plan §35.12 R2415-2): S_k is computed here by Reflection — the internal classes the scan allows (`\X::class`
     * scans clean) that are, or descend from, an internal class whose OWN constructor has a parameter satisfying
     * isClassNameParameter — and compared with the pinned list; then every member is planted as `extends` and must be
     * refused by F10 (k). Calls no scan accessor beyond scanSource.
     */
    public function test_K_P_s_k_is_pinned_and_every_member_is_refused_as_a_parent(): void
    {
        $d = self::D;
        $roots = [];
        foreach (get_declared_classes() as $name) {
            $class = new \ReflectionClass($name);
            $constructor = $class->getConstructor();
            if ($class->isInternal() && $constructor !== null && $constructor->getDeclaringClass()->getName() === $class->getName()) {
                foreach ($constructor->getParameters() as $p) {
                    if (CommunicationDependencyScan::isClassNameParameter($p)) {
                        $roots[strtolower($name)] = true;
                    }
                }
            }
        }
        $computed = [];
        foreach (get_declared_classes() as $name) {
            if (!(new \ReflectionClass($name))->isInternal()) {
                continue;
            }
            $chain = array_map('strtolower', [$name, ...(class_parents($name, false) ?: [])]);
            if (array_filter($chain, static fn (string $c): bool => isset($roots[$c])) === []) {
                continue;
            }
            if (self::scan($d, self::php($d, "\$r = \\$name::class;")) === []) {
                $computed[] = strtolower($name);
            }
        }
        sort($computed);
        $new = array_values(array_diff($computed, self::S_K_PINNED));
        $missing = array_values(array_diff(self::S_K_PINNED, $computed));
        $this->assertSame([], $new, 'S_k members not in the pinned list (cover and pin them): ' . implode(', ', $new));
        $this->assertSame([], $missing, 'pinned S_k members no longer computed in this PHP: ' . implode(', ', $missing));

        $notRefused = [];
        foreach ($computed as $member) {
            $violations = self::scan($d, self::php($d, "final class P extends \\$member\n{\n}"));
            if (!self::reported($violations, "F10 (k): class `app\\contexts\\communication\\domain\\newsletter\\p` extends `$member`")) {
                $notRefused[] = $member;
            }
        }
        $this->assertSame([], $notRefused, 'not detected: F10 (k) does not refuse extending: ' . implode(', ', $notRefused));
    }

    // ------------------------------------------------------------------ L1 … L8

    public function test_L1_every_consumer_allowlist_entry_is_published(): void
    {
        $published = self::published();
        $this->assertSame([], CommunicationDependencyScan::allowlistProblems(CommunicationBoundaryTest::CONSUMER_ALLOWLIST, CommunicationBoundaryTest::GOVERNANCE_ADMISSION, $published));
        self::assertFlagged(CommunicationDependencyScan::allowlistProblems([self::MEMBERS_OF_SCOPE], null, $published), 'L1', 'planted unpublished entry');
    }

    public function test_L2_every_inventory_class_exists_in_app(): void
    {
        $this->assertCount(28, CommunicationDependencyScan::PROHIBITED_INVENTORY, 'the Membership namespace and the 27 classes');
        foreach (self::INVENTORY_CLASSES as $class) {
            $this->assertContains($class, CommunicationDependencyScan::PROHIBITED_INVENTORY);
        }
        $this->assertSame([], CommunicationDependencyScan::inventoryProblems(CommunicationDependencyScan::repositoryRoot()));
        $empty = self::tempRoot('l2');
        try {
            self::assertFlagged(CommunicationDependencyScan::inventoryProblems($empty), 'L2', 'planted root without app/');
        } finally {
            self::removeTree($empty);
        }
    }

    public function test_L3_every_consumer_allowlist_entry_is_an_application_contract(): void
    {
        self::assertFlagged(CommunicationDependencyScan::allowlistProblems(['App\\Contexts\\Platform\\Infrastructure\\Published\\RoutedOrganisationConnection'], null, self::published()), 'L3', 'planted Platform Infrastructure entry');
    }

    public function test_L4_no_governance_entry_before_g1(): void
    {
        $this->assertNull(CommunicationBoundaryTest::GOVERNANCE_ADMISSION);
        $entry = 'App\\Contexts\\Governance\\Application\\Organisational\\PublishedLanguage\\AuthorityAnswer';
        self::assertFlagged(CommunicationDependencyScan::allowlistProblems([$entry], null, self::published()), 'L4', 'planted AuthorityAnswer entry');
        $this->assertSame([], CommunicationDependencyScan::allowlistProblems([$entry], 'D-000-fixture', self::published()), 'admitted once G-1 records its decision');
    }

    public function test_L5_every_approved_extension_is_loaded(): void
    {
        $this->assertSame(['Core', 'standard', 'date', 'pcre', 'json', 'SPL', 'ctype', 'mbstring'], CommunicationDependencyScan::APPROVED_EXTENSIONS);
        foreach (CommunicationDependencyScan::APPROVED_EXTENSIONS as $extension) {
            $this->assertTrue(extension_loaded($extension), "the F8-approved extension `$extension` is not loaded in this PHP");
        }
    }

    public function test_L6_appendix_a_matches_appendix_b_and_the_php_floor(): void
    {
        $functions = CommunicationDependencyScan::DOMAIN_FUNCTIONS;
        $this->assertCount(129, $functions);
        $this->assertSame(count($functions), count(array_unique($functions)), 'no duplicates');
        $expected = array_keys(self::APPENDIX_B);
        sort($expected);
        $actual = $functions;
        sort($actual);
        $this->assertSame($expected, $actual, 'Appendix A = Appendix B');

        $composer = json_decode((string) file_get_contents(CommunicationDependencyScan::repositoryRoot() . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('^8.3', $composer['require']['php'], 'the guard\'s PHP floor is the project\'s');
        foreach (self::APPENDIX_B as $function => [$extension, $since]) {
            $this->assertTrue(function_exists($function), "`$function` does not exist in this PHP");
            $reflection = new \ReflectionFunction($function);
            $this->assertTrue($reflection->isInternal(), "`$function` is not internal");
            $this->assertSame($extension, $reflection->getExtensionName(), "`$function`'s extension");
            $this->assertContains($extension, CommunicationDependencyScan::APPROVED_EXTENSIONS, "`$function`'s extension is approved");
            $this->assertTrue(version_compare($since, '8.3', '<='), "`$function` is newer than the PHP floor 8.3");
        }
    }

    public function test_L7_every_allowlisted_mb_function_has_an_encoding_parameter(): void
    {
        $mb = array_values(array_filter(CommunicationDependencyScan::DOMAIN_FUNCTIONS, static fn (string $f): bool => str_starts_with($f, 'mb_')));
        sort($mb);
        $expected = array_keys(self::MB_ENCODING_POSITIONS);
        sort($expected);
        $this->assertSame($expected, $mb);
        foreach (self::MB_ENCODING_POSITIONS as $function => $position) {
            $this->assertSame($position, CommunicationDependencyScan::parameterPosition($function, 'encoding'), "`$function` has `encoding` at #$position");
        }
    }

    public function test_L8_admitted_floating_conversions_are_locale_free_at_run_time(): void
    {
        $floating = array_values(array_intersect(CommunicationDependencyScan::SPRINTF_CONVERSIONS, ['e', 'E', 'f', 'F', 'g', 'G', 'h', 'H']));
        $this->assertSame(['F', 'h', 'H'], $floating, 'e and E stay refused (Q-C1-13 (b), D-551)');
        $this->assertSame(['b', 'c', 'd', 'o', 's', 'u', 'x', 'X', 'F', 'h', 'H'], CommunicationDependencyScan::SPRINTF_CONVERSIONS);

        $original = setlocale(LC_NUMERIC, '0');
        $before = sprintf('%.2f', 1234.5);   // C1aR-6: compared with itself after the restore, whatever the starting locale
        try {
            $reference = [];
            foreach (['C', 'de_DE.UTF-8', 'de_DE.ISO-8859-1'] as $locale) {
                $this->assertNotFalse(setlocale(LC_NUMERIC, $locale), "the locale `$locale` is missing on this machine (see `locale -a`)");
                foreach ($floating as $conversion) {
                    $s = sprintf("%.2$conversion", 1234.5);
                    $v = vsprintf("%.2$conversion", [1234.5]);
                    $this->assertSame($s, $v);
                    $this->assertStringNotContainsString(',', $s, "%$conversion under $locale");
                    $reference[$conversion] ??= $s;
                    $this->assertSame($reference[$conversion], $s, "%$conversion is byte-identical under $locale");
                }
                if ($locale !== 'C') {
                    $this->assertSame('1234,50', sprintf('%.2f', 1234.5), "the positive control: %f follows $locale");
                }
            }
        } finally {
            setlocale(LC_NUMERIC, $original === false ? 'C' : $original);
        }
        $this->assertSame($before, sprintf('%.2f', 1234.5), 'the original locale is restored');
    }

    /**
     * L9 (plan §34.2, §34.8 R2412-3 as amended by §34.9 R2413-1, R2413-3): the pinned hit set — every method (inherited
     * included) of a class or interface of the F8-approved extensions with (i) a parameter typed `callable` or `Closure`,
     * (ii) a parameter named `class` or ending in `Class` whose type admits string, (iii) the name `unserialize`,
     * `__unserialize` or `__wakeup`. Generated by Reflection on PHP 8.5.11 (every Exception/Error class declares
     * `__wakeup`: accepted, R2413-3). A new PHP version that adds a hit fails L9, naming it.
     */
    private const L9_PINNED_HITS = [
        'ArgumentCountError::__wakeup (iii)', 'ArithmeticError::__wakeup (iii)', 'ArrayIterator::__unserialize (iii)',
        'ArrayIterator::uasort (i)', 'ArrayIterator::uksort (i)', 'ArrayIterator::unserialize (iii)',
        'ArrayObject::__construct (ii)', 'ArrayObject::__unserialize (iii)', 'ArrayObject::setIteratorClass (ii)',
        'ArrayObject::uasort (i)', 'ArrayObject::uksort (i)', 'ArrayObject::unserialize (iii)',
        'AssertionError::__wakeup (iii)', 'BadFunctionCallException::__wakeup (iii)', 'BadMethodCallException::__wakeup (iii)',
        'CallbackFilterIterator::__construct (i)', 'ClosedGeneratorException::__wakeup (iii)', 'Closure::bind (i)',
        'Closure::fromCallable (i)', 'CompileError::__wakeup (iii)', 'DateError::__wakeup (iii)',
        'DateException::__wakeup (iii)', 'DateInterval::__unserialize (iii)', 'DateInterval::__wakeup (iii)',
        'DateInvalidOperationException::__wakeup (iii)', 'DateInvalidTimeZoneException::__wakeup (iii)', 'DateMalformedIntervalStringException::__wakeup (iii)',
        'DateMalformedPeriodStringException::__wakeup (iii)', 'DateMalformedStringException::__wakeup (iii)', 'DateObjectError::__wakeup (iii)',
        'DatePeriod::__unserialize (iii)', 'DatePeriod::__wakeup (iii)', 'DateRangeError::__wakeup (iii)',
        'DateTime::__unserialize (iii)', 'DateTime::__wakeup (iii)', 'DateTimeImmutable::__unserialize (iii)',
        'DateTimeImmutable::__wakeup (iii)', 'DateTimeInterface::__unserialize (iii)', 'DateTimeInterface::__wakeup (iii)',
        'DateTimeZone::__unserialize (iii)', 'DateTimeZone::__wakeup (iii)', 'DirectoryIterator::getFileInfo (ii)',
        'DirectoryIterator::getPathInfo (ii)', 'DirectoryIterator::setFileClass (ii)', 'DirectoryIterator::setInfoClass (ii)',
        'DivisionByZeroError::__wakeup (iii)', 'DomainException::__wakeup (iii)', 'Error::__wakeup (iii)',
        'ErrorException::__wakeup (iii)', 'Exception::__wakeup (iii)', 'Fiber::__construct (i)',
        'FiberError::__wakeup (iii)', 'FilesystemIterator::getFileInfo (ii)', 'FilesystemIterator::getPathInfo (ii)',
        'FilesystemIterator::setFileClass (ii)', 'FilesystemIterator::setInfoClass (ii)', 'GlobIterator::getFileInfo (ii)',
        'GlobIterator::getPathInfo (ii)', 'GlobIterator::setFileClass (ii)', 'GlobIterator::setInfoClass (ii)',
        'InvalidArgumentException::__wakeup (iii)', 'IteratorIterator::__construct (ii)', 'JsonException::__wakeup (iii)',
        'LengthException::__wakeup (iii)', 'LogicException::__wakeup (iii)', 'OutOfBoundsException::__wakeup (iii)',
        'OutOfRangeException::__wakeup (iii)', 'OverflowException::__wakeup (iii)', 'ParseError::__wakeup (iii)',
        'RangeException::__wakeup (iii)', 'RecursiveArrayIterator::__unserialize (iii)', 'RecursiveArrayIterator::uasort (i)',
        'RecursiveArrayIterator::uksort (i)', 'RecursiveArrayIterator::unserialize (iii)', 'RecursiveCallbackFilterIterator::__construct (i)',
        'RecursiveDirectoryIterator::getFileInfo (ii)', 'RecursiveDirectoryIterator::getPathInfo (ii)', 'RecursiveDirectoryIterator::setFileClass (ii)',
        'RecursiveDirectoryIterator::setInfoClass (ii)', 'RequestParseBodyException::__wakeup (iii)', 'RuntimeException::__wakeup (iii)',
        'Serializable::unserialize (iii)', 'SplDoublyLinkedList::__unserialize (iii)', 'SplDoublyLinkedList::unserialize (iii)',
        'SplFileInfo::getFileInfo (ii)', 'SplFileInfo::getPathInfo (ii)', 'SplFileInfo::setFileClass (ii)',
        'SplFileInfo::setInfoClass (ii)', 'SplFileObject::getFileInfo (ii)', 'SplFileObject::getPathInfo (ii)',
        'SplFileObject::setFileClass (ii)', 'SplFileObject::setInfoClass (ii)', 'SplFixedArray::__unserialize (iii)',
        'SplFixedArray::__wakeup (iii)', 'SplHeap::__unserialize (iii)', 'SplMaxHeap::__unserialize (iii)',
        'SplMinHeap::__unserialize (iii)', 'SplObjectStorage::__unserialize (iii)', 'SplObjectStorage::unserialize (iii)',
        'SplPriorityQueue::__unserialize (iii)', 'SplQueue::__unserialize (iii)', 'SplQueue::unserialize (iii)',
        'SplStack::__unserialize (iii)', 'SplStack::unserialize (iii)', 'SplTempFileObject::getFileInfo (ii)',
        'SplTempFileObject::getPathInfo (ii)', 'SplTempFileObject::setFileClass (ii)', 'SplTempFileObject::setInfoClass (ii)',
        'TypeError::__wakeup (iii)', 'UnderflowException::__wakeup (iii)', 'UnexpectedValueException::__wakeup (iii)',
        'UnhandledMatchError::__wakeup (iii)', 'ValueError::__wakeup (iii)',
    ];

    /**
     * L9: the inventory of internal routes to a callable or a runtime class name cannot drift. Hits are computed by
     * Reflection and compared with the pinned set; each hit must be COVERED — computed by running the scan itself on a
     * probe, so a removed coverage entry fails naming the method: the class (or an ancestor/interface) is refused by
     * F10 (d), or a call by the method's name is refused (F10 (j), or F10 (b)/(d)'s refused names), or it is the
     * F10 (h′) constructor. Stated limit: untyped callbacks and class names are not seen by Reflection.
     */
    public function test_L9_internal_callable_and_class_name_routes_are_covered(): void
    {
        $hits = [];
        foreach (array_merge(get_declared_classes(), get_declared_interfaces()) as $name) {
            $class = new \ReflectionClass($name);
            if (!$class->isInternal() || !in_array($class->getExtensionName(), CommunicationDependencyScan::APPROVED_EXTENSIONS, true)) {
                continue;
            }
            foreach ($class->getMethods() as $method) {
                foreach ($method->getParameters() as $p) {
                    $type = strtolower((string) $p->getType());
                    if (str_contains($type, 'callable') || str_contains($type, 'closure')) {
                        $hits[$class->getName() . '::' . $method->getName() . ' (i)'] = [$class, $method, $p];
                    }
                    if (CommunicationDependencyScan::isClassNameParameter($p)) {
                        $hits[$class->getName() . '::' . $method->getName() . ' (ii)'] = [$class, $method, $p];
                    }
                }
                if (in_array(strtolower($method->getName()), ['unserialize', '__unserialize', '__wakeup'], true)) {
                    $hits[$class->getName() . '::' . $method->getName() . ' (iii)'] = [$class, $method, null];
                }
            }
        }
        $computed = array_keys($hits);
        $new = array_values(array_diff($computed, self::L9_PINNED_HITS));
        $gone = array_values(array_diff(self::L9_PINNED_HITS, $computed));
        $this->assertSame([], $new, 'not detected: L9 hits not in the pinned set (a new route; cover it and pin it): ' . implode(', ', $new));
        $this->assertSame([], $gone, 'L9 pinned hits no longer present in this PHP: ' . implode(', ', $gone));

        $uncovered = [];
        foreach ($hits as $hit => [$class, $method, $parameter]) {
            if (!$this->l9Covered($class, $method, $parameter, str_ends_with($hit, ' (ii)'))) {
                $uncovered[] = $hit;
            }
        }
        $this->assertSame([], $uncovered, 'not detected: L9 hits not covered by F10 (d), (j)/(f) or (h′): ' . implode(', ', $uncovered));
    }

    private function l9Covered(\ReflectionClass $class, \ReflectionMethod $method, ?\ReflectionParameter $parameter, bool $classNameHit): bool
    {
        $d = self::D;
        $l = strtolower($class->getName());
        if (self::reported(self::scan($d, self::php($d, "\$r = \\{$class->getName()}::class;")), "F10 (d): class `$l`")) {
            return true;
        }
        $name = $method->getName();
        if (self::reportedPattern(self::scan($d, self::php($d, "\$r = \$x->$name();")), '/: F10 \([bdj]\): a call named `' . preg_quote($name, '/') . '`/')) {
            return true;
        }
        if ($classNameHit && $name === '__construct' && $parameter !== null) {
            $args = implode(', ', array_merge(array_fill(0, $parameter->getPosition(), '$a'), ["'X\\\\Y'"]));
            if (self::reported(self::scan($d, self::php($d, "\$r = new \\{$class->getName()}($args);")), 'F10 (h′)')) {
                return true;
            }
        }

        return false;
    }

    /** @param list<string> $violations */
    private static function reported(array $violations, string $rule): bool
    {
        return array_filter($violations, static fn (string $v): bool => str_contains($v, ': ' . $rule)) !== [];
    }

    /** @param list<string> $violations */
    private static function reportedPattern(array $violations, string $pattern): bool
    {
        return array_filter($violations, static fn (string $v): bool => preg_match($pattern, $v) === 1) !== [];
    }

    /** @return list<string> */
    private static function published(): array
    {
        return json_decode((string) file_get_contents(CommunicationDependencyScan::repositoryRoot() . '/' . CommunicationDependencyScan::PUBLISHED_LANGUAGE), true, 512, JSON_THROW_ON_ERROR);
    }
}
