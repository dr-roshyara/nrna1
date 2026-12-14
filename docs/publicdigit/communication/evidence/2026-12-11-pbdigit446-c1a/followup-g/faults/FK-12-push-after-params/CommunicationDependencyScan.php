<?php

declare(strict_types=1);

namespace Tests\Architecture\Support;

use PhpParser\Error;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;

/**
 * PBDIGIT-446 C-1a — the name-resolving Communication dependency scan (plan
 * docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md Rev 2.4.11 §5; D-551; GO-1, D-552).
 *
 * Parses every PHP file under app/Contexts/Communication with nikic/php-parser and its NameResolver (Q-C1-1; the
 * MembershipSourceScan precedent, which stays unchanged — Q-C1-3) and classifies every resolved name by default deny:
 * Communication's own names, Shared, and — only in Infrastructure — another context's type that is in the consumer
 * allowlist AND in published-language.json (A-3). The prohibited inventory overrides publication. A Domain file may
 * name only Communication Domain, Shared Domain and PHP internal names from the approved extensions, and may call only
 * the 129 functions of Appendix A (F10 (a)), under the argument conditions of F10 (c), (h), (i), (g).
 *
 * Fails closed: an unparseable file, a PCRE error, an unresolvable name in the Domain and a function of unknown origin
 * are violations. Executes nothing and never autoloads a scanned name (class_exists(…, false); the only class it loads
 * itself are Laravel's Facade and the Collection it returns, for the default aliases — C-1a-f, D-555 (3)). A source-architecture guard,
 * not a runtime security boundary: names built at runtime outside the Domain stay invisible (plan §7, untested by design).
 *
 * Every violation reads "<path>: <rule>: <detail>", the rule first, so a test can assert the rule that fired (PR6-6).
 */
final class CommunicationDependencyScan
{
    public const ROOT = 'app/Contexts/Communication';

    /** The A-3 publication authority (Q-C1-2), read from the repository whatever the scan's root. */
    public const PUBLISHED_LANGUAGE = 'tests/Architecture/baselines/published-language.json';

    /** F8: the extensions whose internal functions, classes and constants a Domain file may use (approved 2026-12-10). */
    public const APPROVED_EXTENSIONS = ['Core', 'standard', 'date', 'pcre', 'json', 'SPL', 'ctype', 'mbstring'];

    /** F10 (i): the sprintf/vsprintf conversions allowed in a Domain file, matched case-sensitively (Q-C1-13 (b), D-551). */
    public const SPRINTF_CONVERSIONS = ['b', 'c', 'd', 'o', 's', 'u', 'x', 'X', 'F', 'h', 'H'];

    /**
     * §5.3 rule 3 — the prohibited inventory, verified against app/ on 2026-12-10 (L2 keeps it so). It overrides
     * publication: a published Membership type is still refused (D-210; CR-02:37).
     */
    public const PROHIBITED_INVENTORY = [
        // the Membership context, whole namespace (D-210)
        'App\\Contexts\\Membership',
        // membership-family and user models
        'App\\Models\\Member', 'App\\Models\\MemberImportJob', 'App\\Models\\MembershipApplication',
        'App\\Models\\MembershipFee', 'App\\Models\\MembershipPayment', 'App\\Models\\MembershipRenewal',
        'App\\Models\\MembershipType', 'App\\Models\\ElectionMembership', 'App\\Models\\CommitteeMemberProjection',
        'App\\Models\\User', 'App\\Models\\OrganisationUser', 'App\\Models\\UserOrganisationRole',
        // the legacy newsletter (15 classes)
        'App\\Models\\OrganisationNewsletter', 'App\\Models\\NewsletterRecipient', 'App\\Models\\NewsletterAuditLog',
        'App\\Models\\NewsletterAttachment', 'App\\Services\\NewsletterService', 'App\\Services\\LegacyNewsletterFreeze',
        'App\\Jobs\\SendNewsletterBatchJob', 'App\\Jobs\\DispatchNewsletterBatchJob', 'App\\Mail\\OrganisationNewsletterMail',
        'App\\Events\\Newsletter\\NewsletterEmailSent', 'App\\Events\\Newsletter\\NewsletterEmailFailed',
        'App\\Listeners\\Newsletter\\UpdateNewsletterCounters', 'App\\Http\\Controllers\\Membership\\OrganisationNewsletterController',
        'App\\Http\\Controllers\\NewsletterUnsubscribeController', 'App\\Exceptions\\InvalidNewsletterStateException',
    ];

    /** F10 (a), Appendix A: the only functions a Domain file may call or reference (129; Q-C1-10 (i), Q-C1-12 (a)). */
    public const DOMAIN_FUNCTIONS = [
        // Core
        'strlen', 'strcmp', 'strncmp', 'strcasecmp', 'strncasecmp', 'get_class', 'is_a',
        // strings (standard)
        'str_contains', 'str_starts_with', 'str_ends_with', 'str_pad', 'str_repeat', 'str_replace', 'str_split', 'strtolower',
        'strtoupper', 'ucfirst', 'lcfirst', 'ucwords', 'trim', 'ltrim', 'rtrim', 'substr', 'substr_count', 'strpos', 'stripos',
        'strrpos', 'strstr', 'strrev', 'strtr', 'sprintf', 'vsprintf', 'number_format', 'implode', 'explode', 'wordwrap',
        'bin2hex', 'hex2bin', 'base64_encode', 'base64_decode', 'md5', 'sha1', 'crc32',
        // arrays (standard)
        'array_map', 'array_filter', 'array_reduce', 'array_values', 'array_keys', 'array_key_exists', 'array_key_first',
        'array_key_last', 'array_merge', 'array_combine', 'array_flip', 'array_slice', 'array_search', 'array_unique',
        'array_diff', 'array_diff_key', 'array_intersect', 'array_intersect_key', 'array_fill', 'array_fill_keys',
        'array_column', 'array_chunk', 'array_pad', 'array_reverse', 'array_sum', 'array_product', 'array_count_values',
        'array_is_list', 'in_array', 'count', 'sort', 'rsort', 'usort', 'uasort', 'uksort', 'ksort', 'krsort', 'asort',
        'arsort', 'range', 'min', 'max',
        // numbers and types (standard)
        'abs', 'intdiv', 'round', 'floor', 'ceil', 'fmod', 'intval', 'floatval', 'strval', 'boolval', 'is_int', 'is_string',
        'is_bool', 'is_array', 'is_float', 'is_numeric', 'is_null', 'is_object', 'is_iterable', 'is_countable', 'gettype',
        'get_debug_type',
        // dates (date), under F10 (c)
        'gmdate', 'gmmktime', 'checkdate',
        // pcre
        'preg_match', 'preg_match_all', 'preg_replace', 'preg_replace_callback', 'preg_split', 'preg_quote',
        'preg_last_error', 'preg_last_error_msg',
        // json
        'json_encode', 'json_decode', 'json_validate',
        // mbstring, under F10 (i)
        'mb_strlen', 'mb_substr', 'mb_strtolower', 'mb_strtoupper', 'mb_str_pad', 'mb_check_encoding', 'mb_str_split', 'mb_strpos',
    ];

    /** The forbidden tables (§5.4), exactly as C-0 listed them from database/migrations and app/Models. */
    public const TABLES = 'members|users|election_memberships|committee_member_projection|member_directories|member_import_jobs'
        . '|membership_(applications|fees|payments|renewals|types)|organisation_users|user_organisation_roles'
        . '|organisation_newsletters|newsletter_(attachments|audit_logs|recipients)|org_membership\\w*';

    /** §5.4: rule => pattern (TABLES spliced in); kept from C-0, now failing closed on PCRE errors (C0b2R-5). */
    private const TABLE_RULES = [
        'ledger table' => '/org_membership/i',
        'table, quoted' => '/([\'"`])(public\\.)?(TABLES)(\\s+as\\s+\\w+)?\\1/i',
        'table, in SQL' => '/\\b(from|join|into|update|table)\\s+[\'"`]?(public[\'"`]?\\.[\'"`]?)?(TABLES)\\b/i',
    ];

    /** §5.2: a qualified `app\…` name inside a string or a text file (single or doubled backslashes). */
    private const APP_NAME = '/(?<!\\w)app((?:\\\\{1,2}[A-Za-z_]\\w*)+)/i';

    private const CALL_USER_FUNCS = ['call_user_func', 'call_user_func_array', 'forward_static_call', 'forward_static_call_array'];

    /** F10 (b): no date class at all in a Domain file (Q-C1-11 (a)), and no date construction by function. */
    private const DATE_CLASSES = ['datetime', 'datetimeimmutable', 'datetimeinterface', 'dateinterval', 'dateperiod', 'datetimezone'];
    private const DATE_CONSTRUCTORS = ['date_create', 'date_create_immutable', 'date_create_from_format', 'date_create_immutable_from_format'];

    /** F10 (c): the time-zone-dependent date functions (refused by absence; reported under (c)). */
    private const TIME_ZONE_FUNCTIONS = ['date', 'mktime', 'strtotime', 'getdate', 'localtime', 'idate'];

    /** F10 (d): classes refused although their extension is admitted — and, by ancestry, their subclasses (C1aR-2). */
    private const REFUSED_CLASSES = [
        'splfileobject', 'splfileinfo', 'spltempfileobject', 'directoryiterator', 'filesystemiterator',
        'recursivedirectoryiterator', 'globiterator', 'directory', 'callbackfilteriterator',
        'recursivecallbackfilteriterator', 'arrayobject', 'arrayiterator',
        // C1aR-2 (Q-C1-14 (a), D-554): runs a callable it was given
        'fiber',
        // R2412-1 (Q-C1-18 (a), D-554): legacy unserialize() autoloads a class named in data and runs its __wakeup
        'spldoublylinkedlist', 'splobjectstorage',
    ];

    /**
     * F10 (b), (d), (f), (j): method names refused in any call — instance, nullsafe or static, whatever the receiver — and
     * in any callable reference. F10 (j) (C1aR-2, Q-C1-14 (a), D-554) refuses calling a method by these names even when it
     * is the Domain's own method: an intentional restriction of the guard, not a PHP requirement. Declaring one is allowed.
     */
    private const REFUSED_METHODS = [
        'createfromformat' => 'F10 (b)', 'fromcallable' => 'F10 (d)',
        '__invoke' => 'F10 (j)', 'call' => 'F10 (j)', 'bind' => 'F10 (j)', 'bindto' => 'F10 (j)', 'uasort' => 'F10 (j)',
        'uksort' => 'F10 (j)',
        // R2412-1 (Q-C1-18 (a), D-554): serialisation entry points
        'unserialize' => 'F10 (j)', '__unserialize' => 'F10 (j)', '__wakeup' => 'F10 (j)',
    ];

    /** F10 (f): allowlisted functions whose permission depends on their arguments — never callables (FC1-1). */
    private const ARGUMENT_DEPENDENT = [
        'gmdate', 'gmmktime', 'is_a', 'get_class', 'mb_strlen', 'mb_substr', 'mb_strtolower', 'mb_strtoupper', 'mb_str_pad',
        'mb_check_encoding', 'mb_str_split', 'mb_strpos', 'sprintf', 'vsprintf', 'sort', 'rsort', 'asort', 'arsort',
        'ksort', 'krsort', 'array_unique',
    ];

    /** F10 (i): the sort functions whose `flags` argument is restricted, and the flags they may use. */
    private const SORT_FUNCTIONS = ['sort', 'rsort', 'asort', 'arsort', 'ksort', 'krsort', 'array_unique'];
    private const SORT_FLAGS = ['SORT_REGULAR', 'SORT_NUMERIC', 'SORT_STRING', 'SORT_NATURAL', 'SORT_FLAG_CASE'];

    private const SUPERGLOBALS = ['GLOBALS', '_SERVER', '_ENV', '_GET', '_POST', '_COOKIE', '_FILES', '_REQUEST', '_SESSION'];

    private const DOMAIN = 'Domain';
    private const APPLICATION = 'Application';
    private const INFRASTRUCTURE = 'Infrastructure';
    private const UNLAYERED = 'none';

    private readonly string $root;

    /** @var array<string, true> lower-cased consumer allowlist */
    private array $allowlist = [];

    /** @var array<string, true> lower-cased published-language.json */
    private array $published = [];

    private readonly ?string $vendorDir;

    private readonly ?string $appDir;

    // per-file state
    private string $layer = self::UNLAYERED;

    /** @var list<string> */
    private array $found = [];

    /** @var array<int, true> Name nodes already classified by their parent */
    private array $handled = [];

    /** @var list<array{?string, ?string, bool}> enclosing [class, parent, is a trait] */
    private array $classes = [];

    /**
     * F10 (k″) (plan §35.14.2; D-557, D-558): the function-like stack, interleaved with the class-like stack — a Closure,
     * ArrowFunction, ClassMethod, PropertyHook or Function_ pushes its runtime-bound position (null when not runtime-bound),
     * a class-like pushes null (its body has no enclosing function-like). Pushed on enter, so parameters, defaults and
     * attributes lie inside. The nearest entry is the last.
     *
     * @var list<?string>
     */
    private array $functionLikes = [];

    /** @var list<?string> declared namespaces */
    private array $namespaces = [];

    /** @var array<string, string>|null constant name => get_defined_constants group, refreshed per source */
    private ?array $constantGroups = null;

    /**
     * @param string|null       $root              the repository root: the tree to scan and F4's `app/` and `vendor/` (F-N17)
     * @param list<string>      $consumerAllowlist exact FQCNs Communication explicitly consumes (§5.3)
     * @param list<string>|null $publishedLanguage defaults to published-language.json (A-3)
     */
    public function __construct(?string $root = null, array $consumerAllowlist = [], ?array $publishedLanguage = null)
    {
        $this->root = $root ?? self::repositoryRoot();
        $publishedLanguage ??= json_decode((string) file_get_contents(self::repositoryRoot() . '/' . self::PUBLISHED_LANGUAGE), true, 512, JSON_THROW_ON_ERROR);
        foreach ($consumerAllowlist as $class) {
            $this->allowlist[self::lower($class)] = true;
        }
        foreach ($publishedLanguage as $class) {
            $this->published[self::lower($class)] = true;
        }
        $this->vendorDir = self::canonicalDirectory($this->root . '/vendor');
        $this->appDir = self::canonicalDirectory($this->root . '/app');
    }

    public static function repositoryRoot(): string
    {
        return '<worktree>';   // HARNESS: the scratch copy lives outside the repository
    }

    /** @return list<string> every violation in every file under ROOT, sorted by path */
    public function scanTree(): array
    {
        $base = $this->root . '/' . self::ROOT;
        if (!is_dir($base)) {
            return [];
        }
        $files = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->isFile()) {
                $files[substr($file->getPathname(), strlen($this->root) + 1)] = (string) file_get_contents($file->getPathname());
            }
        }
        ksort($files);
        $violations = [];
        foreach ($files as $path => $source) {
            array_push($violations, ...$this->scanSource($path, $source));
        }

        return $violations;
    }

    /**
     * @param string $path repository-relative path; it decides the file predicate (§5.2), the layer and rule 0
     * @return list<string> "<path>: <rule>: <detail>"
     */
    public function scanSource(string $path, string $source): array
    {
        $this->layer = self::layerOf($path);
        $this->found = [];
        $this->constantGroups = null;

        // §5.2 file predicate (PR-B), in this order
        $blade = $this->match('/\\.blade\\.php$/i', $path, 'the template predicate');
        if ($blade === 1) {
            $this->found[] = 'rule 0: template under Communication (Communication has no views; Q-14)';
        } elseif (str_ends_with($path, '.php')) {
            if ($this->layer === self::UNLAYERED) {
                $this->found[] = 'rule 0: PHP file outside Domain, Application and Infrastructure (fail closed; C1aR-4)';
            }
            $this->scanPhp($path, $source);
        } elseif (stripos($source, '<?php') !== false || stripos($source, '<?=') !== false) {
            $this->found[] = 'rule 0: PHP outside a .php file (PHP examples belong in developer_guide/)';
        }
        if ($blade !== 0 || !str_ends_with($path, '.php')) {
            $this->textNames($source);
        }
        $this->textTables($source);

        return array_values(array_map(static fn (string $v): string => "$path: $v", array_unique($this->found)));
    }

    /**
     * L1, L3, L4: problems of a consumer allowlist.
     *
     * @param list<string> $allowlist
     * @param list<string> $published
     * @return list<string>
     */
    public static function allowlistProblems(array $allowlist, ?string $governanceAdmission, array $published): array
    {
        $listed = array_fill_keys(array_map(self::lower(...), $published), true);
        $problems = [];
        foreach ($allowlist as $entry) {
            $l = self::lower($entry);
            if (!isset($listed[$l])) {
                $problems[] = "consumer allowlist: L1: `$entry` is not listed in published-language.json (A-3)";
            }
            if (preg_match('/^app\\\\contexts\\\\\\w+\\\\application\\\\/', $l) !== 1) {
                $problems[] = "consumer allowlist: L3: `$entry` is not another context's Application contract (Q-C1-6)";
            }
            if (str_starts_with($l, 'app\\contexts\\governance\\') && $governanceAdmission === null) {
                $problems[] = "consumer allowlist: L4: `$entry` is a Governance type and GOVERNANCE_ADMISSION is null (G-1)";
            }
        }

        return $problems;
    }

    /** L2: every inventory entry exists under <root>/app (PSR-4: App\ => app/). @return list<string> */
    public static function inventoryProblems(string $root): array
    {
        $problems = [];
        foreach (self::PROHIBITED_INVENTORY as $entry) {
            $relative = 'app/' . str_replace('\\', '/', substr($entry, strlen('App\\')));
            $exists = $entry === 'App\\Contexts\\Membership' ? is_dir("$root/$relative") : is_file("$root/$relative.php");
            if (!$exists) {
                $problems[] = "inventory: L2: `$entry` does not exist in app/";
            }
        }

        return $problems;
    }

    /** F10 (g), (i), L7: the position of a named parameter of an internal function, by Reflection. */
    public static function parameterPosition(string $function, string $parameter): ?int
    {
        if (!function_exists($function)) {
            return null;
        }
        foreach ((new \ReflectionFunction($function))->getParameters() as $p) {
            if ($p->getName() === $parameter) {
                return $p->getPosition();
            }
        }

        return null;
    }

    // ============================================================== PHP files

    private function scanPhp(string $path, string $source): void
    {
        try {
            $ast = (new ParserFactory())->createForNewestSupportedVersion()->parse($source) ?? [];
        } catch (Error $e) {
            $this->found[] = 'rule 0: unparseable: ' . $e->getMessage();

            return;
        }
        $this->handled = [];
        $this->classes = [];
        $this->functionLikes = [];
        $this->namespaces = [];
        $enter = fn (Node $node) => $this->enter($node);
        $leave = fn (Node $node) => $this->leave($node);
        $visitor = new class ($enter, $leave) extends NodeVisitorAbstract {
            public function __construct(private readonly \Closure $enter, private readonly \Closure $leave)
            {
            }

            public function enterNode(Node $node)
            {
                ($this->enter)($node);

                return null;
            }

            public function leaveNode(Node $node)
            {
                ($this->leave)($node);

                return null;
            }
        };
        $ast = (new NodeTraverser(new NameResolver()))->traverse($ast);
        (new NodeTraverser($visitor))->traverse($ast);

        // rule 0: the namespace lies under App\Contexts\Communication and matches the path (PSR-4)
        $expected = 'App' . str_replace('/', '\\', substr(dirname($path), strlen('app')));
        if ($this->namespaces === []) {
            $this->found[] = "rule 0: namespace: none declared (expected `$expected`)";
        }
        foreach ($this->namespaces as $namespace) {
            if ($namespace !== $expected) {
                $this->found[] = 'rule 0: namespace: `' . ($namespace ?? '(global)') . "` does not match the path (expected `$expected`)";
            }
        }
    }

    private function enter(Node $node): void
    {
        $domain = $this->layer === self::DOMAIN;

        if (self::isFunctionLike($node)) {
            $params = $node->getParams();
            if ($params === []) {
                $this->functionLikes[] = $this->runtimeBoundPosition($node);
            } else {
                $this->deferredPush[spl_object_id(end($params))] = $this->runtimeBoundPosition($node);
            }
        }

        if ($node instanceof Stmt\Namespace_) {
            $this->namespaces[] = $node->name?->toString();
            $this->mark($node->name);
        } elseif ($node instanceof Stmt\ClassLike) {
            $parent = $node instanceof Stmt\Class_ && $node->extends !== null ? $node->extends->toString() : null;
            $this->classes[] = [$node->namespacedName?->toString(), $parent, $node instanceof Stmt\Trait_];
            $this->functionLikes[] = null;
        } elseif ($node instanceof Stmt\Use_) {
            foreach ($node->uses as $use) {
                $this->useItem($use->type !== Stmt\Use_::TYPE_UNKNOWN ? $use->type : $node->type, $use->name->toString());
                $this->mark($use->name);
            }
        } elseif ($node instanceof Stmt\GroupUse) {
            $this->mark($node->prefix);
            foreach ($node->uses as $use) {
                $this->useItem($use->type !== Stmt\Use_::TYPE_UNKNOWN ? $use->type : $node->type, $node->prefix->toString() . '\\' . $use->name->toString());
                $this->mark($use->name);
            }
        } elseif ($node instanceof Expr\FuncCall) {
            $this->funcCall($node);
        } elseif ($node instanceof Expr\ConstFetch) {
            $this->mark($node->name);
            $this->constantReference($node->name);
        } elseif ($node instanceof Stmt\Function_) {
            $this->found[] = "F1 (i): named function declaration `{$node->name->toString()}` (Communication declares classes only)";
        } elseif ($node instanceof Stmt\Const_) {
            $this->found[] = 'F1 (ii): namespace-level const statement (Communication declares classes only)';
        } elseif ($node instanceof Expr\Eval_ || $node instanceof Expr\Include_) {
            $this->found[] = 'F1 (v): ' . ($node instanceof Expr\Eval_ ? 'eval' : 'include/require') . ' (could declare what the scan cannot see)';
        } elseif ($node instanceof Scalar\String_) {
            $literal = str_starts_with($node->value, '\\') ? substr($node->value, 1) : $node->value;
            if (strcasecmp($literal, 'define') === 0) {
                $this->found[] = 'F1 (iv): the string `' . $node->value . '` (a literal callable of define)';
            }
            $this->stringNames($node->value);
        } elseif ($node instanceof Node\InterpolatedStringPart) {
            $this->stringNames($node->value);
        } elseif ($node instanceof Name && !isset($this->handled[spl_object_id($node)])) {
            $this->className($node);
        }

        if (!$domain) {
            return;
        }

        // ---- Domain only: F7, F10 (b) (d) (e), F9/F11 on call arguments
        if ($node instanceof Expr\New_ && !$node->class instanceof Name && !$node->class instanceof Stmt\Class_) {
            $this->found[] = 'F7: dynamic invocation (new with a computed class)';
        } elseif (($node instanceof Expr\StaticCall || $node instanceof Expr\StaticPropertyFetch || $node instanceof Expr\ClassConstFetch) && !$node->class instanceof Name) {
            $this->found[] = 'F7: dynamic invocation (a computed class)';
        }
        if (($node instanceof Expr\MethodCall || $node instanceof Expr\NullsafeMethodCall || $node instanceof Expr\StaticCall
                || $node instanceof Expr\PropertyFetch || $node instanceof Expr\NullsafePropertyFetch || $node instanceof Expr\ClassConstFetch)
            && !$node->name instanceof Node\Identifier) {
            $this->found[] = 'F7: dynamic invocation (a computed member name)';
        }
        if ($node instanceof Expr\StaticPropertyFetch && !$node->name instanceof Node\VarLikeIdentifier) {
            $this->found[] = 'F7: dynamic invocation (a computed member name)';
        }
        if (($node instanceof Expr\MethodCall || $node instanceof Expr\NullsafeMethodCall || $node instanceof Expr\StaticCall)
            && $node->name instanceof Node\Identifier && isset(self::REFUSED_METHODS[$node->name->toLowerString()])) {
            $this->found[] = self::REFUSED_METHODS[$node->name->toLowerString()] . ": a call named `{$node->name->toString()}`";
        }
        if ($node instanceof Expr\ShellExec || $node instanceof Expr\Exit_ || $node instanceof Stmt\Echo_ || $node instanceof Expr\Print_
            || $node instanceof Stmt\InlineHTML || $node instanceof Stmt\Global_) {
            $this->found[] = 'F10 (e): refused construct ' . $node->getType();
        }
        if ($node instanceof Expr\Variable && is_string($node->name) && in_array($node->name, self::SUPERGLOBALS, true)) {
            $this->found[] = "F10 (e): superglobal \${$node->name}";
        }
        if (($node instanceof Expr\MethodCall || $node instanceof Expr\NullsafeMethodCall || $node instanceof Expr\StaticCall || $node instanceof Expr\New_)
            && !$node->isFirstClassCallable()) {
            $this->callArguments($node->getArgs());
        }
        if ($node instanceof Expr\New_ && $node->class instanceof Name && !$node->class->isSpecialClassName()) {
            $this->classNameArguments($node->class->toString(), $node->getArgs());
        }
        if ($node instanceof Stmt\Class_ && $node->extends !== null && $this->inClassNameConstructorFamily(self::lower($node->extends->toString()))) {
            $declared = $node->namespacedName === null ? 'class@anonymous' : self::lower($node->namespacedName->toString());
            $this->found[] = "F10 (k): class `$declared` extends `" . self::lower($node->extends->toString())
                . '`, an internal class whose constructor takes a class name (a runtime class name would be autoloaded)';
        }
        if ($node instanceof Expr\StaticCall && $node->class instanceof Name && $node->name instanceof Node\Identifier
            && $node->name->toLowerString() === '__construct') {
            $target = $this->resolvedClass($node->class);
            if ($target !== null && $this->inClassNameConstructorFamily($target)) {
                $this->found[] = "F10 (k′): a static call `$target::__construct(…)` to an internal class whose constructor takes a class name (a runtime class name would be autoloaded; a trait or closure reaches it from a subclass outside the Domain)";
            }
        }
        // F10 (k″) (plan §35.16; D-557 … D-559): in a runtime-bound position the class `parent`/`self`/`static` names is not
        // known to the scan, so F1 fails closed whatever the target
        $bound = end($this->functionLikes) ?: null;
        if ($bound !== null && $node instanceof Expr\StaticCall && $node->class instanceof Name && $node->class->isSpecialClassName()
            && $node->name instanceof Node\Identifier && $node->name->toLowerString() === '__construct') {
            $this->kDoublePrime($node->class->toLowerString() . '::__construct(…)', $bound);
        }
        // F3 in a runtime-bound position: `new parent|self|static(…)`
        if ($bound !== null && $node instanceof Expr\New_ && $node->class instanceof Name && $node->class->isSpecialClassName()) {
            $this->kDoublePrime('new ' . $node->class->toLowerString() . '(…)', $bound);
        }
        // F2 in every Domain position (D-559): an explicit instance `__construct` call, first-class callable included
        if (($node instanceof Expr\MethodCall || $node instanceof Expr\NullsafeMethodCall)
            && $node->name instanceof Node\Identifier && $node->name->toLowerString() === '__construct') {
            $this->kDoublePrime('->__construct(…)', $bound ?? 'in the Domain');
        }
        // F4 in every Domain position (D-559; §35.16.1): a callable-shaped array literal whose method part is the literal
        // '__construct' (case-insensitive, after callableItems()' key normalisation); fail closed when a computed key
        // hides the order and any item is that literal (limit L-e: a non-literal method part is not seen)
        if ($node instanceof Expr\Array_) {
            $items = self::callableItems($node);
            $construct = is_array($items)
                ? self::isConstructLiteral($items[1])
                : $items === false && array_filter($node->items, static fn (?Node\ArrayItem $i): bool => $i !== null && self::isConstructLiteral($i->value)) !== [];
            if ($construct) {
                $this->kDoublePrime("[…, '__construct']", $bound ?? 'in the Domain');
            }
        }
    }

    /** F10 (k″) F4: the literal string `'__construct'`, in any case. */
    private static function isConstructLiteral(Expr $e): bool
    {
        return $e instanceof Scalar\String_ && strcasecmp($e->value, '__construct') === 0;
    }

    /** F10 (k″): the node types of the function-like stack (php-parser 5.9's FunctionLike set; plan §35.14.2). */
    private static function isFunctionLike(Node $node): bool
    {
        return $node instanceof Expr\Closure || $node instanceof Expr\ArrowFunction || $node instanceof Stmt\ClassMethod
            || $node instanceof Node\PropertyHook || $node instanceof Stmt\Function_;
    }

    /**
     * F10 (k″): the runtime-bound position a function-like opens, or null — a closure or arrow function (static or not),
     * or a method or property hook whose owning class-like (the nearest on the class-like stack) is a trait.
     */
    private function runtimeBoundPosition(Node $node): ?string
    {
        if ($node instanceof Expr\Closure) {
            return 'inside a closure';
        }
        if ($node instanceof Expr\ArrowFunction) {
            return 'inside an arrow function';
        }
        $owner = end($this->classes) ?: [null, null, false];
        if ($owner[2] && $node instanceof Stmt\ClassMethod) {
            return 'inside a trait method';
        }
        if ($owner[2] && $node instanceof Node\PropertyHook) {
            return 'inside a trait property hook';
        }

        return null;
    }

    /** F10 (k″) message grammar (plan §35.16.2). */
    private function kDoublePrime(string $form, string $where): void
    {
        $this->found[] = "F10 (k″): $form $where — the class it names is bound at runtime (a runtime class name could be autoloaded)";
    }

    /** The lower-cased class a written name stands for; self/static/parent through the enclosing class (null if unknown). */
    private function resolvedClass(Name $name): ?string
    {
        if (!$name->isSpecialClassName()) {
            return self::lower($name->toString());
        }
        $enclosing = end($this->classes) ?: [null, null];
        $class = $name->toLowerString() === 'parent' ? $enclosing[1] : $enclosing[0];

        return $class === null ? null : self::lower($class);
    }

    /**
     * F10 (k) (C1arR-1; D-555 (1)): S_k membership — a class the Domain may name (an allowed internal class) that is, or
     * descends from, an internal class whose OWN constructor has a parameter satisfying isClassNameParameter (today
     * IteratorIterator and its twelve allowed descendants; pinned by K-P). By Reflection on loaded classes only.
     */
    private function inClassNameConstructorFamily(string $l): bool
    {
        if (!self::classLikeLoaded($l) || $this->domainExternalClass($l) !== null) {
            return false;
        }
        foreach ([$l, ...(class_parents($l, false) ?: [])] as $class) {
            $reflection = new \ReflectionClass($class);
            $constructor = $reflection->getConstructor();
            if ($reflection->isInternal() && $constructor !== null && $constructor->getDeclaringClass()->getName() === $reflection->getName()
                && array_filter($constructor->getParameters(), self::isClassNameParameter(...)) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * F10 (h′) (R2412-2; Q-C1-18 (a), D-554): the argument of an internal constructor's parameter named `class` or ending in
     * `Class` whose type admits string (found by Reflection; today `IteratorIterator::__construct`'s `?string $class`
     * outside already-refused classes) is allowed only when absent or an allowed `X::class` — a runtime class name would be
     * autoloaded. A string, a variable, a named or a spread argument there is a violation.
     *
     * @param array<Node\Arg> $args
     */
    private function classNameArguments(string $class, array $args): void
    {
        if (!self::classLikeLoaded($class)) {
            return;
        }
        $reflection = new \ReflectionClass($class);
        $constructor = $reflection->getConstructor();
        if (!$reflection->isInternal() || $constructor === null) {
            return;
        }
        foreach ($constructor->getParameters() as $p) {
            if (!self::isClassNameParameter($p)) {
                continue;
            }
            $named = array_filter($args, static fn (Node\Arg $a): bool => $a->name !== null && $a->name->toString() === $p->getName());
            [$state, $value] = self::argument($args, $p->getPosition(), "\0positional only");
            if ($named !== [] || $state === 'spread' || $state === 'value' && !($value instanceof Expr && self::isClassConstant($value))) {
                $this->found[] = "F10 (h′): the class-name argument `\${$p->getName()}` of `{$reflection->getName()}::__construct` must be absent or an allowed X::class (a runtime class name is autoloaded)";
            }
        }
    }

    /** F10 (h′), L9 (ii): a parameter named `class` or ending in `Class` whose type admits string (plain, nullable or union). */
    public static function isClassNameParameter(\ReflectionParameter $p): bool
    {
        if ($p->getName() !== 'class' && !str_ends_with($p->getName(), 'Class')) {
            return false;
        }
        $type = $p->getType();
        $types = $type instanceof \ReflectionUnionType ? $type->getTypes() : ($type === null ? [] : [$type]);
        foreach ($types as $t) {
            if ($t instanceof \ReflectionNamedType && in_array($t->getName(), ['string', 'mixed'], true)) {
                return true;
            }
        }

        return $type === null;   // untyped admits a string
    }

    private array $deferredPush = [];

    private function leave(Node $node): void
    {
        if ($node instanceof Node\Param && array_key_exists(spl_object_id($node), $this->deferredPush)) {
            $this->functionLikes[] = $this->deferredPush[spl_object_id($node)];
            unset($this->deferredPush[spl_object_id($node)]);
        }
        if ($node instanceof Stmt\ClassLike) {
            array_pop($this->classes);
        }
        if ($node instanceof Stmt\ClassLike || self::isFunctionLike($node)) {
            array_pop($this->functionLikes);
        }
    }

    private function mark(?Node $name): void
    {
        if ($name !== null) {
            $this->handled[spl_object_id($name)] = true;
        }
    }

    private function useItem(int $type, string $name): void
    {
        if ($type === Stmt\Use_::TYPE_FUNCTION) {
            $this->functionReference($name, null, 'import');
        } elseif ($type === Stmt\Use_::TYPE_CONSTANT) {
            $this->constantReference(new Name\FullyQualified($name));
        } else {
            $this->classify(self::lower($name));
        }
    }

    // ============================================================== class-like names (§5.3)

    private function className(Name $name): void
    {
        $class = $name->toString();
        if ($name->isSpecialClassName()) {
            $enclosing = end($this->classes) ?: [null, null];
            $class = $name->toLowerString() === 'parent' ? $enclosing[1] : $enclosing[0];
            if ($class === null) {
                return;   // self/static of an anonymous class, or parent without extends
            }
        }
        $this->classify(self::lower($class));
    }

    private function classify(string $l): void
    {
        $verdict = $this->classVerdict($l);
        if ($verdict !== null) {
            $this->found[] = $verdict;
        }
    }

    /** Order (C1P2-2): rule 3 → layer direction and Domain purity → rules 1, 2, 4, 5, 6. */
    private function classVerdict(string $l): ?string
    {
        if (self::prohibited($l)) {
            return "rule 3: prohibited: `$l` (the inventory overrides publication; D-210, D-354, D-331)";
        }
        if ($this->layer === self::DOMAIN) {
            if (self::under($l, 'app\\contexts\\communication\\domain') && $l !== 'app\\contexts\\communication\\domain'
                || self::under($l, 'app\\contexts\\shared\\domain') && $l !== 'app\\contexts\\shared\\domain') {
                return null;
            }
            if (self::under($l, 'app')) {
                return "§5.1: layer: a Domain file may name only Communication Domain, Shared Domain and PHP internal names, not `$l`";
            }

            return $this->domainExternalClass($l);
        }
        if (self::under($l, 'app\\contexts\\communication')) {
            $layer = explode('\\', $l)[3] ?? '';
            if ($layer === 'infrastructure' && $this->layer !== self::INFRASTRUCTURE) {
                return "§5.1: layer: only Communication Infrastructure may name Communication Infrastructure (`$l`)";
            }

            return null;   // rule 1
        }
        if (self::under($l, 'app\\contexts\\shared')) {
            return null;   // rule 2 (A-6 governs Shared's contents)
        }
        if (self::under($l, 'app\\contexts') && $l !== 'app\\contexts') {
            if ($this->layer === self::INFRASTRUCTURE && isset($this->allowlist[$l], $this->published[$l])) {
                return null;   // rule 4
            }
            $why = $this->layer !== self::INFRASTRUCTURE ? 'outside Communication Infrastructure'
                : (isset($this->allowlist[$l]) ? 'not listed in published-language.json' : 'not in Communication\'s consumer allowlist');

            return "rule 4: another context: `$l` ($why)";
        }
        if (self::under($l, 'app')) {
            return "rule 5: default deny: `$l` (the legacy application layer; only Communication, Shared and allowlisted published contracts)";
        }

        return null;   // rule 6, outside the Domain
    }

    /** §5.1, F8, F10 (b), (d): a non-`app` class-like name in a Domain file — decided without autoloading. */
    private function domainExternalClass(string $l): ?string
    {
        if (!self::classLikeLoaded($l)) {
            return "§5.1: Domain purity: `$l` is unresolvable (no PHP internal class, interface, trait or enum of that name; nothing is autoloaded)";
        }
        $class = new \ReflectionClass($l);
        if (!$class->isInternal()) {
            return "§5.1: Domain purity: `$l` is a user (vendor or application) class, not a PHP internal one";
        }
        $extension = (string) $class->getExtensionName();
        if (!in_array($extension, self::APPROVED_EXTENSIONS, true)) {
            return "F8: class `$l` belongs to the extension `$extension`, not approved for the Domain";
        }
        if (in_array($l, self::DATE_CLASSES, true)) {
            return "F10 (b): date class `$l` (no date class in the Domain; Q-C1-11 (a))";
        }
        $refused = self::refusedAncestor($l);
        if ($refused !== null) {
            return "F10 (d): class `$l` is refused in the Domain" . ($refused === $l ? '' : " (its ancestor or interface `$refused`; C1aR-2)");
        }

        return null;
    }

    /**
     * F10 (d) by ancestry (C1aR-2, D-554): the class itself, or the first of its ancestors and interfaces, that is refused.
     * Only for an already-loaded class; class_parents/class_implements never autoload here.
     */
    private static function refusedAncestor(string $l): ?string
    {
        $chain = [$l];
        if (self::classLikeLoaded($l)) {
            foreach ([...(class_parents($l, false) ?: []), ...(class_implements($l, false) ?: [])] as $ancestor) {
                $chain[] = strtolower($ancestor);
            }
        }
        foreach ($chain as $class) {
            if (in_array($class, self::REFUSED_CLASSES, true)) {
                return $class;
            }
        }

        return null;
    }

    // ============================================================== functions (§5.1a F1–F10)

    private function funcCall(Expr\FuncCall $call): void
    {
        $domain = $this->layer === self::DOMAIN;
        if (!$call->name instanceof Name) {
            if ($domain) {
                $this->found[] = 'F7: dynamic invocation (an expression is called)';
                if (!$call->isFirstClassCallable()) {
                    $this->callArguments($call->getArgs());
                }
            }

            return;
        }
        $name = $call->name;
        $this->mark($name);
        $lower = $name->toLowerString();
        if ($lower === 'define') {
            $this->found[] = 'F1 (iii): a call to define (Communication declares no constants)';
        }
        if ($domain && in_array($lower, self::CALL_USER_FUNCS, true)) {
            $this->found[] = "F7: dynamic invocation ($lower)";
        }
        $candidate = $name instanceof Name\FullyQualified ? null : $name->getAttribute('namespacedName')?->toString();
        $this->functionReference($name->toString(), $candidate, $call->isFirstClassCallable() ? 'first-class callable' : 'call', $call);
        if ($domain && !$call->isFirstClassCallable()) {
            $this->callArguments($call->getArgs());
        }
    }

    /**
     * F2–F6, F8, F10 for one function name.
     *
     * @param string      $written   the resolved name, or the unqualified name as written
     * @param string|null $candidate the namespaced candidate N\f of an unqualified name (F2)
     * @param string      $kind      call | first-class callable | string callable | import
     */
    private function functionReference(string $written, ?string $candidate, string $kind, ?Expr\FuncCall $call = null): void
    {
        $domain = $this->layer === self::DOMAIN;
        foreach (array_filter([$candidate === null ? $written : $candidate]) as $qualified) {
            if (self::prohibited(self::lower($qualified))) {
                $this->found[] = 'rule 3: prohibited: `' . self::lower($qualified) . '` (function or constant of the inventory)';

                return;
            }
        }
        if ($candidate !== null && function_exists($candidate)) {
            $this->found[] = "F2: unqualified `$written` resolves to the user function `$candidate` (shadowing)";

            return;
        }
        $g = strtolower(ltrim($written, '\\'));
        if (!function_exists($g)) {
            $this->found[] = "F4: unresolvable function `$g` (defined nowhere at scan time)";

            return;
        }
        $function = new \ReflectionFunction($g);
        if (!$function->isInternal()) {
            $file = $function->getFileName();
            $real = $file === false ? false : realpath($file);
            if ($real !== false && $this->vendorDir !== null && str_starts_with($real, $this->vendorDir)) {
                if ($domain) {
                    $polyfill = in_array($g, self::DOMAIN_FUNCTIONS, true) ? ' — an allowlisted function polyfilled because its extension is missing' : '';
                    $this->found[] = "F4 (2): `$g` is a vendor user function (" . self::relative($real, $this->vendorDir, 'vendor') . ")$polyfill";
                }

                return;
            }
            if ($real !== false && $this->appDir !== null && str_starts_with($real, $this->appDir)) {
                $this->found[] = "F4 (3): `$g` is an application function (" . self::relative($real, $this->appDir, 'app') . '; the legacy application layer)';

                return;
            }
            $this->found[] = "F4 (4): `$g` is of unknown origin (" . ($file === false ? 'no file' : $file) . '; default deny)';

            return;
        }
        if (!$domain) {
            return;   // internal, outside the Domain
        }
        $extension = (string) $function->getExtensionName();
        if (!in_array($extension, self::APPROVED_EXTENSIONS, true)) {
            $this->found[] = "F8: `$g` belongs to the extension `$extension`, not approved for the Domain";

            return;
        }
        $reference = $kind === 'first-class callable' || $kind === 'string callable';
        if (in_array($g, self::DATE_CONSTRUCTORS, true)) {
            $this->found[] = "F10 (b): date construction `$g`";
        } elseif (in_array($g, self::TIME_ZONE_FUNCTIONS, true)) {
            $this->found[] = "F10 (c): time-zone-dependent `$g` is not on the Domain allowlist";
        } elseif (!in_array($g, self::DOMAIN_FUNCTIONS, true)) {
            $this->found[] = "F10 (a): function `$g` is not on the Domain allowlist (Appendix A)";
        } else {
            if ($reference && in_array($g, self::ARGUMENT_DEPENDENT, true)) {
                $this->found[] = "F10 (f): $kind reference to `$g`, whose permission depends on its arguments";
            } elseif ($reference && in_array($g, self::higherOrder(), true)) {
                $this->found[] = "F10 (f′): $kind reference to the higher-order `$g`";
            } elseif ($kind === 'call' && $call !== null) {
                $this->argumentConditions($g, $call->getArgs());
            }

            return;
        }
        if ($reference) {
            $this->found[] = "F10 (f): $kind reference to `$g`, not on the Domain allowlist";
        }
    }

    /**
     * F10 (c), (h), (i), (g): the argument conditions of the allowlisted functions.
     *
     * @param array<Node\Arg> $args
     */
    private function argumentConditions(string $g, array $args): void
    {
        $plain = array_filter($args, static fn (Node\Arg $a): bool => $a->name === null && !$a->unpack);
        $special = count($plain) !== count($args);
        if ($g === 'gmdate') {
            $second = $args[1]->value ?? null;
            if ($special || count($args) !== 2 || ($second instanceof Expr\ConstFetch && $second->name->toLowerString() === 'null')) {
                $this->found[] = 'F10 (c): `gmdate` needs two positional arguments, the timestamp not a literal null';
            }
        } elseif ($g === 'gmmktime') {
            if ($special || count($args) !== 6) {
                $this->found[] = 'F10 (c): `gmmktime` needs all six positional arguments';
            }
        } elseif ($g === 'is_a') {
            [$state, $value] = self::argument($args, 2, 'allow_string');
            if ($state === 'spread' || $state === 'value' && !($value instanceof Expr\ConstFetch && $value->name->toLowerString() === 'false')) {
                $this->found[] = 'F10 (h): `is_a` only with its third argument absent or the literal false';
            }
        } elseif ($g === 'get_class') {
            if (self::argument($args, 0, 'object')[0] !== 'value') {
                $this->found[] = 'F10 (h): `get_class` only with an argument';
            }
        } elseif (str_starts_with($g, 'mb_')) {
            [$state, $value] = self::argument($args, (int) self::parameterPosition($g, 'encoding'), 'encoding');
            if ($state !== 'value' || !$value instanceof Scalar\String_ || strcasecmp($value->value, 'UTF-8') !== 0) {
                $this->found[] = "F10 (i): encoding of `$g` must be the literal 'UTF-8'";
            }
        } elseif ($g === 'sprintf' || $g === 'vsprintf') {
            [$state, $value] = self::argument($args, 0, 'format');
            if ($state !== 'value' || !$value instanceof Scalar\String_) {
                $this->found[] = "F10 (i): format of `$g` must be a single literal string";
            } else {
                foreach (self::formatProblems($value->value) as $conversion) {
                    $this->found[] = $conversion === ''
                        ? "F10 (i): conversion missing at the end of the format of `$g`"
                        : "F10 (i): conversion `$conversion` in the format of `$g`";
                }
            }
        }
        if (in_array($g, self::SORT_FUNCTIONS, true)) {
            [$state, $value] = self::argument($args, (int) self::parameterPosition($g, 'flags'), 'flags');
            if ($state === 'spread' || $state === 'value' && !self::sortFlags($value)) {
                $this->found[] = "F10 (i): sort flags of `$g` must be absent or built only from " . implode(', ', self::SORT_FLAGS);
            }
        }
        foreach (self::callablePositions($g) as $position => $parameter) {
            [$state, $value] = self::argument($args, $position, $parameter);
            if ($state === 'spread') {
                $this->found[] = "F10 (g): a spread at or before the callable position #$position of `$g`";
            } elseif ($state === 'value' && !$this->staticCallable($value)) {
                $this->found[] = "F10 (g): the callable argument #$position of `$g` must be a closure, an arrow function, a first-class callable or a literal";
            } elseif ($state === 'value') {
                $this->callablePositionClassPart($value, $position, $g);
            }
        }
    }

    /**
     * C1aR-3 (§34.3, R2412-4 (a)–(c); Q-C1-15 (a), D-554): in a callable position the class part of a callable array or
     * `'X::m'` string must be `$this`, `self::class`, `static::class`, `parent::class`, an allowed `X::class` (X itself is
     * classified like any name) or a string the namespace classification allows (classVerdict, not class existence).
     * Every other shape — another variable, a property fetch, a `new`, a call result, an alias-like or unresolvable
     * string — is refused. The method part of a callable array must be a plain identifier when the first element is an
     * object or class expression or a class-like string (R2412-4 (e); outside callable positions only `::` is refused).
     */
    private function callablePositionClassPart(Expr $value, int $position, string $g): void
    {
        $must = "in the callable position #$position of `$g` must be \$this, self::class, static::class, parent::class, an allowed X::class or a string naming an allowed class";
        if ($value instanceof Scalar\String_ && self::isCallableString($value->value)) {
            $verdict = $this->classVerdict(self::lower(explode('::', ltrim($value->value, '\\'), 2)[0]));
            if ($verdict !== null) {
                $this->found[] = "C1aR-3: the class part of the callable `{$value->value}` $must — $verdict";
            }

            return;
        }
        if (!$value instanceof Expr\Array_) {
            return;
        }
        $items = self::callableItems($value);
        if (!is_array($items)) {
            return;
        }
        $first = $items[0];
        if ($items[1] instanceof Scalar\String_ && self::objectOrClass($first) && !self::isIdentifier($items[1]->value)) {
            $this->found[] = "C1aR-3: the method part `{$items[1]->value}` of a callable array must be a plain identifier (R2412-4 (e))";
        }
        if ($first instanceof Expr\Variable && $first->name === 'this' || self::isClassConstant($first)) {
            return;
        }
        if ($first instanceof Scalar\String_) {
            $verdict = $this->classVerdict(self::lower($first->value));
            if ($verdict !== null) {
                $this->found[] = "C1aR-3: the class part of the callable array ['{$first->value}', …] $must — $verdict";
            }

            return;
        }
        $this->found[] = 'C1aR-3: the class part of the callable array [' . self::shape($first) . ", …] $must";
    }

    /** `X::class`, `self::class`, `static::class`, `parent::class` with a written class name. */
    private static function isClassConstant(Expr $e): bool
    {
        return $e instanceof Expr\ClassConstFetch && $e->class instanceof Name
            && $e->name instanceof Node\Identifier && $e->name->toLowerString() === 'class';
    }

    private static function shape(Expr $e): string
    {
        return $e instanceof Expr\Variable && is_string($e->name) ? '$' . $e->name : $e->getType();
    }

    /** R2412-4 (e): the method part of a callable literal is a plain identifier. */
    private static function isIdentifier(string $s): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $s) === 1;
    }

    /** F10 (g): what may stand in a callable position. */
    private function staticCallable(Expr $value): bool
    {
        if ($value instanceof Expr\Closure || $value instanceof Expr\ArrowFunction) {
            return true;
        }
        if ($value instanceof Expr\CallLike && $value->isFirstClassCallable()) {
            return true;
        }
        if ($value instanceof Expr\ConstFetch) {
            return $value->name->toLowerString() === 'null';   // the array_map(null, …) zip idiom (RC-5)
        }
        if ($value instanceof Scalar\String_) {
            $literal = ltrim($value->value, '\\');

            return self::isCallableString($value->value) || (self::isFunctionName($literal) && function_exists($literal));
        }
        if ($value instanceof Expr\Array_) {
            $items = self::callableItems($value);

            return is_array($items) && $items[1] instanceof Scalar\String_;
        }

        return false;
    }

    /**
     * F9, F11 (Domain): string and array arguments of every call form.
     *
     * @param array<Node\Arg> $args
     */
    private function callArguments(array $args): void
    {
        foreach ($args as $arg) {
            $value = $arg->value;
            if ($value instanceof Scalar\String_) {
                $literal = str_starts_with($value->value, '\\') ? substr($value->value, 1) : $value->value;
                if (self::isCallableString($value->value)) {
                    [$class, $method] = explode('::', ltrim($value->value, '\\'), 2);
                    $this->callableClassPart($class, $method, 'F11 (4)', $value->value);
                } elseif (self::isFunctionName($literal) && function_exists($literal)) {
                    $this->functionReference($literal, null, 'string callable');
                }
            } elseif ($value instanceof Expr\Array_) {
                $this->callableShapedData($value);
                $items = self::callableItems($value);
                if ($items === false) {
                    $this->found[] = 'F7: dynamic invocation (a callable-shaped array with a computed key)';
                } elseif ($items !== null) {
                    $this->callableArray($items[0], $items[1]);
                }
            }
        }
    }

    /**
     * C1aR-1: the items of a 2-element array literal in PHP's index order — PHP calls `[1 => 'm', 0 => 'X']` as `X::m`,
     * so keys 0 and 1 (implicit, integer or decimal-string literals) are read in any order. Null: not callable-shaped
     * (plain data). False: a computed key next to a string item — the guard cannot know the order, so it fails closed.
     *
     * @return array{Expr, Expr}|false|null
     */
    private static function callableItems(Expr\Array_ $array): array|false|null
    {
        if (count($array->items) !== 2) {
            return null;
        }
        $byIndex = [];
        $next = 0;
        $computed = false;
        $hasString = false;
        foreach ($array->items as $item) {
            if ($item === null || $item->unpack || $item->byRef) {
                return null;
            }
            $hasString = $hasString || $item->value instanceof Scalar\String_;
            $key = $item->key === null ? $next : self::normalisedKey($item->key);
            if ($key === false) {
                $computed = true;   // a constant expression or any other computed key (F7; R2413-2)
                continue;
            }
            if (is_string($key)) {
                return null;   // a non-integer string key: PHP does not call it; data
            }
            $index = $key;
            $byIndex[$index] = $item->value;
            $next = max($next, $index + 1);
        }
        if ($computed) {
            return $hasString ? false : null;
        }

        return isset($byIndex[0], $byIndex[1]) ? [$byIndex[0], $byIndex[1]] : null;
    }

    /**
     * PHP's normalisation of a literal array key (R2412-5, R2413-2): int literals; decimal-integer strings → int;
     * `true`/`false` → 1/0; float literals → truncated int; `null` → "". False: a computed key (a constant expression, a
     * variable, any other expression) — not normalised; it stays F7 where it matters.
     */
    private static function normalisedKey(Expr $key): int|string|false
    {
        if ($key instanceof Scalar\Int_) {
            return $key->value;
        }
        if ($key instanceof Scalar\String_) {
            $v = $key->value;
            if (preg_match('/^(0|-?[1-9][0-9]*)$/', $v) === 1 && (string) (int) $v === $v) {
                return (int) $v;
            }

            return $v;
        }
        if ($key instanceof Scalar\Float_) {
            return is_finite($key->value) ? (int) $key->value : false;
        }
        if ($key instanceof Expr\ConstFetch) {
            return match (strtolower(ltrim($key->name->toString(), '\\'))) {
                'true' => 1,
                'false' => 0,
                'null' => '',
                default => false,
            };
        }

        return false;
    }

    /**
     * C1aR2-1 (§34.4, R2412-5; Q-C1-16 (a), D-554): a call-argument array literal containing a class-like string item —
     * contains `\`, names a loaded class-like, starts with `App\`, or is resolvable (C-1a-f, D-555 (3): a registered
     * alias or a name a Composer loader locates; capitalisation alone is no evidence) — and a duplicate key after
     * PHP's normalisation, a spread item, or an interpolated or
     * concatenated string item. Defence in depth: PHP can still call such an array, and the scan cannot read it as a
     * 2-element literal. Stated limit: only array literals written as call arguments are seen.
     */
    private function callableShapedData(Expr\Array_ $array): void
    {
        $classLike = false;
        $spread = false;
        $built = false;
        $duplicate = null;
        $keys = [];
        $next = 0;
        $seenInt = false;
        $known = true;   // implicit keys are known until a computed key or a spread
        $pending = [$array];
        $top = true;
        while ($pending !== []) {
            $current = array_shift($pending);
            foreach ($current->items as $item) {
                if ($item === null) {
                    continue;
                }
                $value = $item->value;
                if ($value instanceof Scalar\String_ && (self::classLike($value->value) || $this->resolvable($value->value))) {
                    $classLike = true;
                }
                if (!$top) {
                    continue;   // a spread array literal contributes its class-like items only
                }
                if ($item->unpack) {
                    $spread = true;
                    $known = false;
                    if ($value instanceof Expr\Array_) {
                        $pending[] = $value;
                    }
                    continue;
                }
                if ($value instanceof Scalar\InterpolatedString || $value instanceof Expr\BinaryOp\Concat) {
                    $built = true;
                }
                if ($item->key === null) {
                    if (!$known) {
                        continue;
                    }
                    $key = $next;
                } else {
                    $key = self::normalisedKey($item->key);
                    if ($key === false) {
                        $known = false;
                        continue;
                    }
                }
                if (isset($keys[$key]) && $duplicate === null) {
                    $duplicate = (string) $key;
                }
                $keys[$key] = true;
                if (is_int($key)) {
                    $next = $seenInt ? max($next, $key + 1) : $key + 1;   // PHP >= 8.3, also for negative keys
                    $seenInt = true;
                }
            }
            $top = false;
        }
        if (!$classLike) {
            return;
        }
        $what = 'C1aR2-1: a call-argument array with a class-like string item and';
        if ($duplicate !== null) {
            $this->found[] = "$what a duplicate key `$duplicate` (after PHP's key normalisation; PHP may still call it)";
        }
        if ($spread) {
            $this->found[] = "$what a spread item";
        }
        if ($built) {
            $this->found[] = "$what an interpolated or concatenated string item";
        }
    }

    /**
     * F11 (3): a 2-element array literal in a call-argument position. The refused names (F10 (f), (j)) are checked for
     * every first-element shape, in plain arguments as in callable positions (R2412-4 (d)). A scope-qualified method
     * part (`::`) is refused for every first element (I1 narrowed, D-555 (2), R2415-7); the stricter plain-identifier
     * rule (R2412-4 (e)) applies in callable positions only (callablePositionClassPart).
     */
    private function callableArray(Expr $first, Expr $second): void
    {
        $method = $second instanceof Scalar\String_ ? $second->value : null;
        $classRef = self::isClassConstant($first);
        $this_ = $first instanceof Expr\Variable && $first->name === 'this';
        if ($method === null) {
            if ($classRef || $this_) {
                $this->found[] = 'F7: dynamic invocation (a callable array with a computed method name)';
            }

            return;
        }
        if ($first instanceof Scalar\String_) {
            $this->callableClassPart($first->value, $method, 'F11 (3)', "['{$first->value}', '$method']");
        } else {
            // the class part X::class is classified as a name like any other; $this, self, static, parent are allowed
            $this->refusedMethodReference($method);
        }
        // I1 narrowed (D-555 (2), R2415-7): outside callable positions only a scope-qualified method part, whatever the
        // first element; callable positions keep the plain-identifier rule (callablePositionClassPart)
        if (str_contains($method, '::')) {
            $this->found[] = "C1aR-3: the method part `$method` of a callable array must not be scope-qualified (`::`; D-555 (2))";
        }
    }

    /** R2412-4 (e): the first elements for which a callable position requires a plain-identifier method part. */
    private static function objectOrClass(Expr $first): bool
    {
        if ($first instanceof Scalar\String_) {
            return self::classLike($first->value);
        }

        return !$first instanceof Scalar && !$first instanceof Expr\Array_ && !$first instanceof Expr\ConstFetch;
    }

    /**
     * I2 narrowed (D-555 (3); plan §35.3, R2415-3/5/6): for C1aR2-1 only — classLike() (F11 (6)) is unchanged — a name
     * is resolvable when it is, case-insensitively, a registered alias (Laravel's default aliases, a literal `aliases`
     * key of the scan root's config/app.php, an `extra.laravel.aliases` key of its vendor/composer/installed.json), or
     * when a registered Composer loader's findFile() locates it (case-sensitive, as Composer; nothing is included or
     * autoloaded; findFile may record a miss in the loader). An alias source the scan cannot read fails closed.
     */
    private function resolvable(string $s): bool
    {
        if (preg_match('/^\\\\?[A-Za-z_]\\w*(\\\\[A-Za-z_]\\w*)*$/', $s) !== 1) {
            return false;
        }
        $name = ltrim($s, '\\');
        $aliases = self::aliases($this->root);
        if (is_string($aliases)) {
            $this->found[] = $aliases;

            return true;   // fail closed
        }
        if (isset($aliases[strtolower($name)])) {
            return true;
        }
        foreach (\Composer\Autoload\ClassLoader::getRegisteredLoaders() as $loader) {
            if ($loader->findFile($name) !== false) {
                return true;
            }
        }

        return false;
    }

    /** @return array<string, true>|string the lower-cased alias names of a scan root, or the violation if a source is unreadable */
    private static function aliases(string $root): array|string
    {
        static $cache = [];
        if (isset($cache[$root])) {
            return $cache[$root];
        }
        $names = [];
        // (i) Laravel's default aliases
        foreach (array_keys(\Illuminate\Support\Facades\Facade::defaultAliases()->all()) as $alias) {
            $names[strtolower($alias)] = true;
        }
        // (ii) the literal keys of config/app.php `aliases`, parsed and never executed
        $config = self::configAliases("$root/config/app.php");
        if (is_string($config)) {
            return $cache[$root] = $config;
        }
        $names += $config;
        // (iii) the extra.laravel.aliases of the installed packages
        $installed = self::packageAliases("$root/vendor/composer/installed.json");
        if (is_string($installed)) {
            return $cache[$root] = $installed;
        }
        $names += $installed;

        return $cache[$root] = $names;
    }

    /** @return array<string, true>|string */
    private static function configAliases(string $file): array|string
    {
        if (!is_file($file)) {
            return [];
        }
        $problem = 'I2: config/app.php aliases is not a literal array (fail closed; R2415-3)';
        try {
            $ast = (new ParserFactory())->createForNewestSupportedVersion()->parse((string) file_get_contents($file)) ?? [];
        } catch (Error) {
            return $problem;
        }
        $return = null;
        foreach ($ast as $stmt) {
            if ($stmt instanceof Stmt\Return_) {
                $return = $stmt->expr;
            }
        }
        if (!$return instanceof Expr\Array_) {
            return $problem;
        }
        foreach ($return->items as $item) {
            if (!$item?->key instanceof Scalar\String_ || $item->key->value !== 'aliases') {
                continue;
            }
            if (!$item->value instanceof Expr\Array_) {
                return $problem;
            }
            $names = [];
            foreach ($item->value->items as $alias) {
                if ($alias === null || $alias->unpack || !$alias->key instanceof Scalar\String_) {
                    return $problem;
                }
                $names[strtolower($alias->key->value)] = true;
            }

            return $names;
        }

        return [];
    }

    /** @return array<string, true>|string */
    private static function packageAliases(string $file): array|string
    {
        if (!is_file($file)) {
            return [];
        }
        $json = json_decode((string) file_get_contents($file), true);
        if (!is_array($json)) {
            return 'I2: vendor/composer/installed.json is not readable JSON (fail closed)';
        }
        $names = [];
        foreach ($json['packages'] ?? $json as $package) {
            foreach (array_keys($package['extra']['laravel']['aliases'] ?? []) as $alias) {
                $names[strtolower((string) $alias)] = true;
            }
        }

        return $names;
    }

    /** F11 (6): a string looks like a class when it contains `\`, names a loaded class-like, or starts with `App\` (unchanged by C-1a-f). */
    private static function classLike(string $s): bool
    {
        $l = self::lower($s);

        return str_contains($l, '\\') || self::classLikeLoaded($l) || str_starts_with($l, 'app\\');
    }

    /** F11 (3), (4): the class part of a callable literal, when it looks like a class. */
    private function callableClassPart(string $class, string $method, string $rule, string $shown): void
    {
        $this->refusedMethodReference($method);   // F10 (f), whatever the class part looks like (C1aR-5)
        $l = self::lower($class);
        if (!self::classLike($class)) {
            return;   // F11 (6): plain data
        }
        $verdict = $this->classVerdict($l);
        if ($verdict !== null) {
            $this->found[] = "$rule: the class part of the callable `$shown` — $verdict";
        }
    }

    private function refusedMethodReference(string $method): void
    {
        $rule = self::REFUSED_METHODS[strtolower($method)] ?? null;
        if ($rule === 'F10 (j)') {
            $this->found[] = "F10 (j): callable reference to the method `$method`";
        } elseif ($rule !== null) {
            $this->found[] = "F10 (f): callable reference to the method `$method` ($rule)";
        }
    }

    // ============================================================== constants (F5, F6, F8)

    private function constantReference(Name $name): void
    {
        $written = $name->toString();
        if (in_array(strtolower($written), ['true', 'false', 'null'], true)) {
            return;   // F5: the literals, any case, with or without a leading backslash
        }
        $candidate = $name instanceof Name\FullyQualified ? null : $name->getAttribute('namespacedName')?->toString();
        if (self::prohibited(self::lower($candidate ?? $written))) {
            $this->found[] = 'rule 3: prohibited: `' . self::lower($candidate ?? $written) . '` (function or constant of the inventory)';

            return;
        }
        if ($candidate !== null && defined($candidate)) {
            $this->found[] = "F5: unqualified `$written` resolves to the user constant `$candidate` (shadowing)";

            return;
        }
        $this->constantGroups ??= self::constantGroups();
        $group = $this->constantGroups[ltrim($written, '\\')] ?? null;
        if ($group === null) {
            $this->found[] = "F6: undefined constant `$written`";
        } elseif ($group === 'user') {
            if ($this->layer === self::DOMAIN) {
                $this->found[] = "F6: user constant `$written` in the Domain";
            }
        } elseif ($this->layer === self::DOMAIN && !in_array($group, self::APPROVED_EXTENSIONS, true)) {
            $this->found[] = "F8: constant `$written` belongs to the extension `$group`, not approved for the Domain";
        }
    }

    // ============================================================== text (§5.2 strings, §5.4)

    private function stringNames(string $text): void
    {
        foreach ($this->appNames($text) as $l) {
            $this->classify($l);
        }
    }

    /** §5.4: non-PHP files keep the text scan for the inventory. */
    private function textNames(string $text): void
    {
        foreach ($this->appNames($text) as $l) {
            if (self::prohibited($l)) {
                $this->found[] = "§5.4: inventory name in text: `$l`";
            }
        }
    }

    /** @return list<string> lower-cased `app\…` names found in a text, doubled backslashes normalised */
    private function appNames(string $text): array
    {
        $count = @preg_match_all(self::APP_NAME, $text, $m);
        if ($count === false || preg_last_error() !== PREG_NO_ERROR) {
            $this->found[] = '§5.4: PCRE error: ' . preg_last_error_msg() . ' (qualified names in text)';

            return [];
        }

        return array_map(static fn (string $s): string => 'app' . strtolower(str_replace('\\\\', '\\', $s)), $m[1]);
    }

    private function textTables(string $text): void
    {
        foreach (self::TABLE_RULES as $rule => $pattern) {
            if ($this->match(str_replace('TABLES', self::TABLES, $pattern), $text, $rule) === 1) {
                $this->found[] = "§5.4: $rule";
            }
        }
    }

    /** preg_match that fails closed (C0b2R-5): a PCRE error is a violation, never "no match". */
    private function match(string $pattern, string $subject, string $what): int
    {
        $result = @preg_match($pattern, $subject);
        if ($result === false || preg_last_error() !== PREG_NO_ERROR) {
            $this->found[] = '§5.4: PCRE error: ' . preg_last_error_msg() . " ($what)";

            return -1;
        }

        return $result;
    }

    // ============================================================== helpers

    private static function lower(string $name): string
    {
        return strtolower(ltrim($name, '\\'));
    }

    /** A namespace prefix matches only up to a separator (C1P-9 (c)). */
    private static function under(string $l, string $prefix): bool
    {
        return $l === $prefix || str_starts_with($l, $prefix . '\\');
    }

    private static function prohibited(string $l): bool
    {
        foreach (self::PROHIBITED_INVENTORY as $entry) {
            if (self::under($l, strtolower($entry))) {
                return true;
            }
        }

        return false;
    }

    private static function layerOf(string $path): string
    {
        $relative = str_starts_with($path, self::ROOT . '/') ? substr($path, strlen(self::ROOT) + 1) : '';
        $segments = explode('/', $relative);
        if (count($segments) < 2) {
            return self::UNLAYERED;
        }

        return match (strtolower($segments[0])) {
            'domain' => self::DOMAIN,
            'application' => self::APPLICATION,
            'infrastructure' => self::INFRASTRUCTURE,
            default => self::UNLAYERED,
        };
    }

    /** Internal names are always loaded; nothing is autoloaded (§5.1, C1P2-1). */
    private static function classLikeLoaded(string $name): bool
    {
        return class_exists($name, false) || interface_exists($name, false) || trait_exists($name, false) || enum_exists($name, false);
    }

    private static function isFunctionName(string $s): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_\\\\]*$/', $s) === 1;
    }

    private static function isCallableString(string $s): bool
    {
        return preg_match('/^\\\\?[A-Za-z_][\\w\\\\]*::[A-Za-z_]\\w*$/', $s) === 1;
    }

    private static function canonicalDirectory(string $dir): ?string
    {
        $real = realpath($dir);

        return $real === false ? null : $real . DIRECTORY_SEPARATOR;
    }

    private static function relative(string $file, string $dir, string $label): string
    {
        return $label . '/' . substr($file, strlen($dir));
    }

    /**
     * The argument bound to a parameter: by position (until a spread) or by name.
     *
     * @param array<Node\Arg> $args
     * @return array{0: 'absent'|'value'|'spread', 1: ?Expr}
     */
    private static function argument(array $args, int $position, string $name): array
    {
        $index = 0;
        foreach ($args as $arg) {
            if ($arg->unpack) {
                return ['spread', null];
            }
            if ($arg->name !== null) {
                if ($arg->name->toString() === $name) {
                    return ['value', $arg->value];
                }
                continue;
            }
            if ($index === $position) {
                return ['value', $arg->value];
            }
            $index++;
        }

        return ['absent', null];
    }

    /** F10 (i): absent, or a constant expression built only from the named sort flags with `|`. */
    private static function sortFlags(?Expr $e): bool
    {
        if ($e instanceof Expr\ConstFetch) {
            return in_array(ltrim($e->name->toString(), '\\'), self::SORT_FLAGS, true);
        }
        if ($e instanceof Expr\BinaryOp\BitwiseOr) {
            return self::sortFlags($e->left) && self::sortFlags($e->right);
        }

        return false;
    }

    /**
     * F10 (i): `%[argnum$][flags][width|*][.precision|.*]spec` — no length field (`%ld` reads `l` as the conversion and
     * refuses it, RV6-10); `%%` consumed; the conversion matched case-sensitively against SPRINTF_CONVERSIONS.
     *
     * @return list<string> the refused conversions ('' for a conversion missing at the end)
     */
    private static function formatProblems(string $format): array
    {
        $problems = [];
        $n = strlen($format);
        $i = 0;
        while (($p = strpos($format, '%', $i)) !== false) {
            $j = $p + 1;
            if ($j < $n && $format[$j] === '%') {
                $i = $j + 1;
                continue;
            }
            $k = $j;
            while ($k < $n && $format[$k] >= '0' && $format[$k] <= '9') {
                $k++;
            }
            if ($k > $j && $k < $n && $format[$k] === '$') {
                $j = $k + 1;   // argnum
            }
            while ($j < $n) {   // flags
                if (in_array($format[$j], ['-', '+', ' ', '0'], true)) {
                    $j++;
                } elseif ($format[$j] === "'") {
                    $j += 2;   // custom padding character
                } else {
                    break;
                }
            }
            if ($j < $n && $format[$j] === '*') {
                $j++;
            } else {
                while ($j < $n && $format[$j] >= '0' && $format[$j] <= '9') {
                    $j++;
                }
            }
            if ($j < $n && $format[$j] === '.') {
                $j++;
                if ($j < $n && $format[$j] === '*') {
                    $j++;
                } else {
                    while ($j < $n && $format[$j] >= '0' && $format[$j] <= '9') {
                        $j++;
                    }
                }
            }
            if ($j >= $n) {
                $problems[] = '';
                break;
            }
            if (!in_array($format[$j], self::SPRINTF_CONVERSIONS, true)) {
                $problems[] = $format[$j];
            }
            $i = $j + 1;
        }

        return $problems;
    }

    /** @return array<int, string> position => name of every `callable` parameter of an internal function (F10 (g)) */
    private static function callablePositions(string $function): array
    {
        $positions = [];
        foreach ((new \ReflectionFunction($function))->getParameters() as $p) {
            if (str_contains((string) $p->getType(), 'callable')) {
                $positions[$p->getPosition()] = $p->getName();
            }
        }

        return $positions;
    }

    /** F10 (f′): the allowlisted functions that take a callable (RC-1). @return list<string> */
    private static function higherOrder(): array
    {
        static $higher = null;

        return $higher ??= array_values(array_filter(self::DOMAIN_FUNCTIONS, static fn (string $f): bool => self::callablePositions($f) !== []));
    }

    /** @return array<string, string> constant name => its get_defined_constants group (the extension name, or `user`) */
    private static function constantGroups(): array
    {
        $groups = [];
        foreach (get_defined_constants(true) as $group => $constants) {
            foreach (array_keys($constants) as $constant) {
                $groups[$constant] = $group;
            }
        }

        return $groups;
    }
}
