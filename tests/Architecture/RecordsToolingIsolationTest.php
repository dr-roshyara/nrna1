<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-455 slice 455-1: the records tooling and the product are isolated, in both directions (plan Rev 4.8 §13.1
 * rows 12 and 12b, §13.4; D-607 (2); D-650; D-651).
 *
 * - AC-19 (tooling → product): the records tooling under `.claude/scripts/` reads no product code and no database.
 * - AC-19b (product → tooling): no tracked product source, configuration, entry point or build manifest references the
 *   records tooling, in four layers (A identifiers anywhere, B PHP string tokens, C composer.json, D package.json).
 *   Layer B is WIDE (D-650 (3), Q-455-17): any `.claude/` path in a non-comment PHP string is refused.
 *
 * Both are STATIC scans, with the limits the plan states (§13.1 row 12, F-11; §13.4 (7), L-1 … L-6): a reference built
 * at run time, an untracked or generated file, a value from `.env`, and runtime behaviour are not seen. The base is
 * expected to pass: it is a control, not a RED; the planted faults of §13.4 (5) and PF-16 are the RED evidence.
 */
final class RecordsToolingIsolationTest extends TestCase
{
    /** The records tooling: the libraries, scripts and wrappers by name (new ones are picked up by these patterns). */
    private const TOOLING_PATTERNS = [
        '.claude/scripts/lib/publicdigit-*',
        '.claude/scripts/publicdigit-*',
        '.claude/scripts/development-status-sync.*',
    ];

    /** Present today; the scan must find all of them, or it scans nothing it should. */
    private const TOOLING_KNOWN = [
        '.claude/scripts/lib/publicdigit-backlog.php',
        '.claude/scripts/publicdigit-todo-sync.php',
        '.claude/scripts/publicdigit-todo-sync.sh',
        '.claude/scripts/development-status-sync.php',
        '.claude/scripts/development-status-sync.sh',
    ];

    /** §13.4 (3) Layer A: the tooling's file names (derived identifiers are added at run time). */
    private const TOOLING_NAMES = [
        '.claude/scripts',
        'publicdigit-backlog',
        'publicdigit-records',
        'publicdigit-todo-sync',
        'publicdigit-story-new',
        'development-status-sync',
    ];

    /** §13.4 (1): the product directories (tracked files only). */
    private const PRODUCT_DIRECTORIES = ['app/', 'routes/', 'database/', 'resources/', 'config/'];

    /** §13.4 (1): bootstrap, manifests, entry points and build configuration; each must exist (C-1 (a)). */
    private const PRODUCT_ROOT_FILES = [
        'bootstrap/app.php',
        'composer.json',
        'package.json',
        'artisan',
        'public/index.php',
        'server.php',
        'vite.config.js',
        'webpack.config.js',
        'webpack.mix.js',
        'tailwind.config.js',
        'tsconfig.json',
    ];

    /** AC-19: PHP functions that read a file's contents (or load it). */
    private const READ_FUNCTIONS = ['file_get_contents', 'file', 'fopen', 'readfile', 'parse_ini_file', 'glob', 'scandir', 'opendir', 'splfileobject', 'highlight_file', 'show_source'];

    /** AC-19: the product's code and data directories, whose contents the tooling must not read. */
    private const PRODUCT_CONTENT = '#(^|/)(app|database|routes|config)/#';

    /** AC-19, RV-20261214-18 F-01: PHP functions that run a process; a literal product path in their command is a read. */
    private const PROCESS_FUNCTIONS = ['shell_exec', 'exec', 'system', 'passthru', 'proc_open', 'popen', 'pcntl_exec'];

    /** AC-19, F-01: a product directory as a word of a command line (`cat app/…`, `HEAD:app/…`, `-- config/`). */
    private const PRODUCT_PATH_IN_COMMAND = '#(^|[\s/\'":=])(app|database|routes|config)/#';

    private string $root;

    protected function setUp(): void
    {
        parent::setUp();
        $this->root = \dirname(__DIR__, 2);
    }

    // ---------------------------------------------------------------- AC-19, §13.1 row 12

    public function test_ac19_the_records_tooling_reads_no_product_code_and_no_database(): void
    {
        $files = $this->toolingFiles();
        foreach (self::TOOLING_KNOWN as $known) {
            $this->assertContains($known, $files, "non-vacuity: the tooling file {$known} was not found");
        }

        $violations = [];
        foreach ($files as $file) {
            $content = (string) file_get_contents($this->root . '/' . $file);
            $found = str_ends_with($file, '.sh') ? self::shellToolingViolations($content) : self::phpToolingViolations($content);
            foreach ($found as $v) {
                $violations[] = "{$file}:{$v}";
            }
        }

        fwrite(STDERR, sprintf("\nAC-19: %d tooling files scanned\n", \count($files)));
        $this->assertSame([], $violations, "AC-19: the records tooling reaches into the product or a database:\n" . implode("\n", $violations));
    }

    // ---------------------------------------------------------------- AC-19b, §13.1 row 12b, §13.4

    public function test_ac19b_no_product_file_references_the_records_tooling(): void
    {
        $missing = array_values(array_filter(self::PRODUCT_ROOT_FILES, fn (string $f): bool => $this->git('ls-files -- ' . escapeshellarg($f)) === '' || !is_file($this->root . '/' . $f)));
        $this->assertSame([], $missing, 'non-vacuity (C-1 (a)): a listed product root file is missing, never skipped: ' . implode(', ', $missing));

        $identifiers = self::derivedIdentifiers($this->toolingSources());
        $this->assertNotSame([], $identifiers['functions'], 'non-vacuity: no tooling function was derived');
        $this->assertSame([], $identifiers['generic'], '[generic-tooling-identifier] a tooling function without the publicdigit_ prefix: ' . implode(', ', $identifiers['generic']));
        $needles = array_merge(self::TOOLING_NAMES, $identifiers['functions'], $identifiers['constants'], $identifiers['namespaces']);

        $scanned = $this->productFiles();
        $violations = [];
        $php = 0;
        foreach ($scanned as $file) {
            $content = (string) file_get_contents($this->root . '/' . $file);
            foreach (self::layerA($content, $needles) as $v) {
                $violations[] = "{$file}:{$v}";
            }
            if (str_ends_with($file, '.php') || $file === 'artisan') {
                $php++;
                foreach (self::layerB($content) as $v) {
                    $violations[] = "{$file}:{$v}";
                }
            }
        }
        [$composerViolations, $observations] = self::layerC((string) file_get_contents($this->root . '/composer.json'), $needles);
        foreach ($composerViolations as $v) {
            $violations[] = "composer.json: {$v}";
        }
        foreach (self::layerD((string) file_get_contents($this->root . '/package.json'), $needles) as $v) {
            $violations[] = "package.json: {$v}";
        }

        fwrite(STDERR, sprintf(
            "\nAC-19b: Layer A %d files · Layer B %d PHP files · Layer C 1 file · Layer D 1 file · derived identifiers: %s\n",
            \count($scanned), $php, implode(', ', array_merge($identifiers['functions'], $identifiers['constants'], $identifiers['namespaces'])),
        ));
        foreach ($observations as $o) {
            fwrite(STDERR, "AC-19b observation (not refused; for PD-Architect, §13.4 (3) Layer C): {$o}\n");
        }
        $this->assertGreaterThanOrEqual(1000, $php, 'non-vacuity: Layer B scanned fewer than 1,000 PHP files');
        $this->assertSame([], $violations, "AC-19b: product files reference the records tooling:\n" . implode("\n", $violations));
    }

    // ---------------------------------------------------------------- the scanners on fixed inputs (§13.4 (4), (5))

    public function test_layer_b_refuses_any_claude_path_in_a_php_string_but_ignores_comments(): void
    {
        $this->assertSame([], self::layerB("<?php\n// see .claude/sessions/2026-12-14.md\n/* .claude/plans/x.md */\n\$a = 'ok';\n"), 'a comment mention is allowed');
        $this->assertNotSame([], self::layerB("<?php\nrequire '.claude/scripts/lib/publicdigit-backlog.php';\n"), 'PF-23 shape');
        $this->assertNotSame([], self::layerB("<?php\ninclude '.claude/MEMORY.md';\n"), 'a non-tooling .claude/ include is refused too (wide, D-650 (3))');
        $this->assertNotSame([], self::layerB("<?php\nreturn ['records_script' => base_path('.claude/scripts/x.php')];\n"), 'PF-28 shape');
        $this->assertNotSame([], self::layerB("<?php\n\$s = <<<EOT\nrun .claude/scripts/lib/publicdigit-backlog.php now\nEOT;\n"), 'PF-34 shape: a heredoc body');
        $this->assertNotSame([], self::layerB("<?php\n\$s = \"run {\$x} .claude/scripts/a.php\";\n"), 'an interpolated string');
        $this->assertSame([], self::layerB("<p>.claude/scripts/publicdigit-records-sync.php</p>\n"), 'Blade text is T_INLINE_HTML: Layer B cannot see it (Layer A does)');
    }

    public function test_layer_a_refuses_only_tooling_names_never_the_bare_word_or_generic_constants(): void
    {
        $needles = array_merge(self::TOOLING_NAMES, ['publicdigit_backlog_items', 'PUBLICDIGIT_BACKLOG']);

        $this->assertSame([], self::layerA("// .claude/sessions/2026-12-14.md and .claude/MEMORY.md\nconst REGISTER = 1;\n", $needles), 'negative cases (§13.4 (4))');
        $this->assertNotSame([], self::layerA("\$x = publicdigit_backlog_items(base_path());\n", $needles), 'PF-25 shape: a derived identifier, no path');
        $this->assertNotSame([], self::layerA("<p>.claude/scripts/publicdigit-records-sync.php</p>\n", $needles), 'PF-35 shape: Blade text');
        $this->assertNotSame([], self::layerA("import x from '../../.claude/scripts/lib/publicdigit-backlog.php'\n", $needles), 'PF-36 shape: a front-end import');
        $this->assertSame([], self::layerA("\$publicdigit_backlog_items_count = 1;\n", ['publicdigit_backlog_items']), 'identifiers match whole words only');
    }

    public function test_derivation_collects_prefixed_names_and_flags_a_generic_function(): void
    {
        $derived = self::derivedIdentifiers([
            "<?php\nconst PUBLICDIGIT_X = 1;\nconst REGISTER = 2;\nfunction publicdigit_a(): void {}\n\$f = function () {};\nfunction helper(): void {}\n",
        ]);

        $this->assertSame(['publicdigit_a'], $derived['functions']);
        $this->assertSame(['PUBLICDIGIT_X'], $derived['constants'], 'generic constants are not derived');
        $this->assertSame(['helper'], $derived['generic'], '[generic-tooling-identifier]');
    }

    public function test_layers_c_and_d_read_the_manifests_as_json(): void
    {
        $needles = self::TOOLING_NAMES;

        [$c] = self::layerC('{"autoload":{"files":[".claude/scripts/lib/publicdigit-backlog.php"]}}', $needles);
        $this->assertNotSame([], $c, 'PF-26 shape');
        [$c, $obs] = self::layerC('{"autoload":{"psr-4":{"App\\\\":"app/","EngineeringKnowledge\\\\":"scripts/lib/EngineeringKnowledge/"}}}', $needles);
        $this->assertSame([], $c);
        $this->assertNotSame([], $obs, 'the EKS autoload is reported as an observation, not refused');
        $this->assertNotSame([], self::layerD('{"scripts":{"records":"php .claude/scripts/publicdigit-records-sync.php --check"}}', $needles), 'PF-27 shape');
        $this->assertSame([], self::layerD('{"scripts":{"dev":"vite"},"devDependencies":{"x":"1"}}', $needles));
    }

    public function test_ac19_rules_on_fixed_inputs(): void
    {
        $this->assertSame([], self::phpToolingViolations("<?php\nconst ROOTS = ['app/', 'config/'];\n\$out = shell_exec('git status --porcelain -- app/ config/');\n"), 'path names in git queries are allowed');
        $this->assertNotSame([], self::phpToolingViolations("<?php\n\$x = file_get_contents(\$root . '/app/Models/User.php');\n"), 'PF-16 shape: a planted read');
        $this->assertNotSame([], self::phpToolingViolations("<?php\n\$p = new PDO('pgsql:host=x');\n"));
        $this->assertNotSame([], self::phpToolingViolations("<?php\nuse Illuminate\\Support\\Facades\\DB;\n"));
        $this->assertNotSame([], self::phpToolingViolations("<?php\n\$r = DB::select('x');\n"));
        $this->assertNotSame([], self::phpToolingViolations("<?php\nrequire __DIR__ . '/../../vendor/autoload.php';\n"));
        $this->assertNotSame([], self::phpToolingViolations("<?php\n\$e = file('.env');\n"));
        $this->assertSame([], self::phpToolingViolations("<?php\n// reads app/ never; mentions PDO and .env in a comment\n"), 'comments are ignored');
        $this->assertNotSame([], self::shellToolingViolations("php artisan list\n"));
        $this->assertNotSame([], self::shellToolingViolations("cat app/Models/User.php\n"));
        $this->assertSame([], self::shellToolingViolations("# php artisan is never run here\nphp .claude/scripts/x.php 2>&1\n"));
    }

    /**
     * RV-20261214-18 F-01, D-656 (1): a process that reads a literal product path is a read of product content.
     *
     * @return array<string, array{0: string}>
     */
    public static function processReads(): array
    {
        return [
            'shell_exec cat' => ["<?php\n\$x = shell_exec('cat app/Models/User.php');\n"],
            'exec head' => ["<?php\nexec('head -5 config/app.php', \$out);\n"],
            'system grep' => ["<?php\nsystem('grep -rn Vote routes/');\n"],
            'passthru tail' => ["<?php\npassthru('tail database/seeders/DatabaseSeeder.php');\n"],
            'proc_open cat' => ["<?php\n\$p = proc_open('cat app/Models/User.php', [], \$pipes);\n"],
            'popen cat' => ["<?php\n\$h = popen('cat app/Models/User.php', 'r');\n"],
            'backticks cat' => ["<?php\n\$x = `cat app/Models/User.php`;\n"],
            'literals joined' => ["<?php\n\$x = shell_exec('cat ' . 'app/Models/User.php');\n"],
            'git show' => ["<?php\n\$x = shell_exec('git show HEAD:app/Models/User.php');\n"],
            'git show through a wrapper' => ["<?php\n\$x = \$git('show HEAD:app/Models/User.php');\n"],
            'git grep' => ["<?php\n\$x = shell_exec('git grep -n Vote -- app/');\n"],
            'git log -p' => ["<?php\n\$x = shell_exec('git log -p -- config/');\n"],
            'git diff with content' => ["<?php\n\$x = shell_exec('git diff HEAD -- app/');\n"],
        ];
    }

    #[DataProvider('processReads')]
    public function test_ac19_refuses_a_process_that_reads_a_literal_product_path(string $php): void
    {
        $this->assertNotSame([], self::phpToolingViolations($php));
    }

    /**
     * Git queries that return path names, never content, stay allowed (the tooling relies on them).
     *
     * @return array<string, array{0: string}>
     */
    public static function pathNameQueries(): array
    {
        return [
            'git status' => ["<?php\n\$x = shell_exec('git status --porcelain -- app/ config/');\n"],
            'git log names' => ["<?php\n\$x = shell_exec('git log --since=midnight --name-only --format= -- app/ routes/');\n"],
            'git ls-files' => ["<?php\n\$x = shell_exec('git ls-files -- database/');\n"],
            'git diff names' => ["<?php\n\$x = shell_exec('git diff --name-only HEAD -- app/');\n"],
            'git -C root status' => ["<?php\n\$x = shell_exec('git -C ' . escapeshellarg(\$root) . ' status --porcelain -- app/');\n"],
            'roots as data' => ["<?php\nconst ROOTS = ['app/', 'routes/', 'config/'];\n"],
            'a message' => ["<?php\necho 'show the change in app/ to the reviewer';\n"],
        ];
    }

    #[DataProvider('pathNameQueries')]
    public function test_ac19_allows_git_path_name_queries(string $php): void
    {
        $this->assertSame([], self::phpToolingViolations($php));
    }

    public function test_ac19_refuses_a_shell_line_that_reads_a_literal_product_path(): void
    {
        foreach (["git show HEAD:app/Models/User.php\n", "grep -rn Vote app/\n", "x=\$(sed -n 1p config/app.php)\n", "git log -p -- routes/\n"] as $line) {
            $this->assertNotSame([], self::shellToolingViolations($line), $line);
        }
        foreach (["git status --porcelain -- app/ config/\n", "git log --name-only --format= -- app/\n"] as $line) {
            $this->assertSame([], self::shellToolingViolations($line), $line);
        }
    }

    // ---------------------------------------------------------------- scanners (pure: content in, findings out)

    /** @return list<string> "line: reason" */
    private static function phpToolingViolations(string $content): array
    {
        $out = [];
        $tokens = self::codeTokens($content);
        $n = \count($tokens);
        for ($i = 0; $i < $n; $i++) {
            [$id, $text, $line] = $tokens[$i];
            $bare = ltrim($text, '\\');
            if (\in_array($id, [T_STRING, T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED], true)) {
                if (preg_match('/^(PDO|pg_\w+|mysqli\w*)$/i', $bare) === 1) {
                    $out[] = "{$line}: database access ({$bare})";
                }
                if (preg_match('/^(Illuminate|App)\\\\/', $bare) === 1) {
                    $out[] = "{$line}: framework or product class ({$bare})";
                }
                if ($bare === 'DB' && ($tokens[$i + 1][0] ?? null) === T_DOUBLE_COLON) {
                    $out[] = "{$line}: database facade (DB::)";
                }
            }
            if (self::isStringToken($id)) {
                if (preg_match('#\bartisan\b|\bpsql\b#', $text) === 1) {
                    $out[] = "{$line}: runs artisan or psql";
                }
                if (preg_match('#vendor/autoload\.php|bootstrap/app\.php#', $text) === 1) {
                    $out[] = "{$line}: loads the framework";
                }
                if (preg_match('#(^|[\'"/\s])\.env(\b|[\'"])#', $text) === 1) {
                    $out[] = "{$line}: names .env";
                }
            }
            if (\in_array($id, [T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE], true)
                || (\in_array($id, [T_STRING, T_NAME_FULLY_QUALIFIED], true) && \in_array(strtolower($bare), self::READ_FUNCTIONS, true))) {
                foreach (self::operandStrings($tokens, $i) as $s) {
                    if (preg_match(self::PRODUCT_CONTENT, trim($s, '\'"')) === 1) {
                        $out[] = "{$line}: reads product content ({$bare} {$s})";
                    }
                }
            }
            // F-01: a process call, a git wrapper (`$git('show …')`) or backticks, with a literal product path.
            $isCall = ($tokens[$i + 1][0] ?? null) === '(';
            $command = null;
            if ($isCall && \in_array($id, [T_STRING, T_NAME_FULLY_QUALIFIED], true) && \in_array(strtolower($bare), self::PROCESS_FUNCTIONS, true)) {
                $command = self::literalCommand(self::operandStrings($tokens, $i));
            } elseif ($isCall && \in_array($id, [T_VARIABLE, T_STRING], true) && preg_match('/^\$?\w*git\w*$/i', $bare) === 1
                && ($tokens[$i - 1][0] ?? null) !== T_FUNCTION) {
                $command = 'git ' . self::literalCommand(self::operandStrings($tokens, $i));
            } elseif ($id === '`') {
                $parts = [];
                for ($j = $i + 1; $j < $n && $tokens[$j][0] !== '`'; $j++) {
                    $parts[] = self::isStringToken($tokens[$j][0]) ? $tokens[$j][1] : ' ';
                }
                $command = self::literalCommand($parts);
                $i = $j;
            }
            if ($command !== null && self::commandReadsProduct($command)) {
                $out[] = "{$line}: a process reads product content ({$command})";
            }
        }

        return array_values(array_unique($out));
    }

    /** F-01: the literal parts of a command, joined; a part built at run time is not seen (F-11). @param list<string> $parts */
    private static function literalCommand(array $parts): string
    {
        return trim(implode(' ', array_map(static fn (string $s): string => trim($s, '\'"'), $parts)));
    }

    /**
     * F-01: does a command line read the contents of a product path? A git query that returns path names only
     * (status, ls-files, rev-list, rev-parse, log without a patch, diff --name-only/--name-status/--stat) does not;
     * any other command naming a product path does.
     */
    private static function commandReadsProduct(string $command): bool
    {
        if (preg_match(self::PRODUCT_PATH_IN_COMMAND, $command) !== 1) {
            return false;
        }
        if (preg_match('/^git\b/', $command) !== 1
            || preg_match('/\s(status|ls-files|rev-list|rev-parse|log|diff|show|cat-file|grep|blame|archive)\b/', $command, $m) !== 1) {
            return true;
        }

        return match ($m[1]) {
            'status', 'ls-files', 'rev-list', 'rev-parse' => false,
            'log' => preg_match('/\s(-p|-u|--patch|-L\S*)(\s|$)/', $command) === 1,
            'diff' => preg_match('/\s--(name-only|name-status|stat|numstat|shortstat)\b/', $command) !== 1,
            default => true,
        };
    }

    /** @return list<string> */
    private static function shellToolingViolations(string $content): array
    {
        $out = [];
        foreach (preg_split('/\R/', $content) ?: [] as $i => $line) {
            $code = ltrim($line);
            if ($code === '' || str_starts_with($code, '#')) {
                continue;
            }
            $code = (string) preg_replace('/\s#.*$/', '', $code);
            if (preg_match('/\b(artisan|psql)\b/', $code) === 1) {
                $out[] = ($i + 1) . ': runs artisan or psql';
            }
            if (preg_match('#\.env\b|vendor/autoload\.php|bootstrap/app\.php#', $code) === 1) {
                $out[] = ($i + 1) . ': names .env or loads the framework';
            }
            if (preg_match('#\b(cat|head|tail|less|more|source)\s+[^|;&]*\b(app|database|routes|config)/#', $code) === 1) {
                $out[] = ($i + 1) . ': reads product content';
            }
            // F-01: every command of the line (split at pipes, lists and substitutions), git path-name queries allowed.
            foreach (preg_split('/\|\||&&|[|;&`]|\$\(/', $code) ?: [] as $segment) {
                $segment = trim((string) preg_replace('/^\s*\w+=/', '', $segment), " \t)");
                if (self::commandReadsProduct($segment)) {
                    $out[] = ($i + 1) . ": a command reads product content ({$segment})";
                }
            }
        }

        return $out;
    }

    /** Layer A: tooling identifiers anywhere in the text, comments included. @param list<string> $needles @return list<string> */
    private static function layerA(string $content, array $needles): array
    {
        $out = [];
        foreach ($needles as $needle) {
            $pattern = preg_match('/^\w+$/', $needle) === 1 ? '/\b' . preg_quote($needle, '/') . '\b/' : '/' . preg_quote($needle, '/') . '/';
            if (preg_match_all($pattern, $content, $m, PREG_OFFSET_CAPTURE) > 0) {
                foreach ($m[0] as [, $offset]) {
                    $out[] = (substr_count(substr($content, 0, $offset), "\n") + 1) . ": Layer A, names the tooling ({$needle})";
                }
            }
        }

        return $out;
    }

    /** Layer B: any `.claude/` path in a non-comment PHP string token (wide, D-650 (3)). @return list<string> */
    private static function layerB(string $content): array
    {
        $out = [];
        $tokens = self::codeTokens($content);
        foreach ($tokens as $i => [$id, $text, $line]) {
            if (\in_array($id, [T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE], true)) {
                foreach (self::operandStrings($tokens, $i) as $s) {
                    if (str_contains($s, '.claude/')) {
                        $out[] = "{$line}: Layer B, includes a .claude/ file";
                    }
                }
            } elseif (self::isStringToken($id) && str_contains($text, '.claude/')) {
                $out[] = "{$line}: Layer B, a .claude/ path in a string";
            }
        }

        return array_values(array_unique($out));
    }

    /**
     * Layer C: composer.json autoload, scripts and Laravel providers/aliases.
     *
     * @param list<string> $needles
     * @return array{0: list<string>, 1: list<string>} violations, observations
     */
    private static function layerC(string $json, array $needles): array
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $violations = [];
        $observations = [];
        foreach (['autoload', 'autoload-dev'] as $section) {
            foreach (['psr-4', 'psr-0', 'classmap', 'files', 'exclude-from-classmap'] as $kind) {
                $entries = $data[$section][$kind] ?? [];
                foreach (self::strings($entries, true) as $value) {
                    if (self::namesTooling($value, $needles)) {
                        $violations[] = "{$section}.{$kind} → {$value}";
                    }
                }
                if ($kind === 'psr-4') {
                    foreach ($entries as $namespace => $paths) {
                        foreach ((array) $paths as $path) {
                            if (str_starts_with((string) $path, 'scripts/')) {
                                $observations[] = "{$section}.psr-4 maps {$namespace} → {$path} (engineering tooling, not the records tooling)";
                            }
                        }
                    }
                }
            }
        }
        foreach ([$data['scripts'] ?? [], $data['extra']['laravel']['providers'] ?? [], $data['extra']['laravel']['aliases'] ?? []] as $part) {
            foreach (self::strings($part, true) as $value) {
                if (self::namesTooling($value, $needles)) {
                    $violations[] = "scripts or extra.laravel → {$value}";
                }
            }
        }

        return [$violations, $observations];
    }

    /** Layer D: package.json scripts, main, bin, exports, workspaces. @param list<string> $needles @return list<string> */
    private static function layerD(string $json, array $needles): array
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $out = [];
        foreach (['scripts', 'main', 'bin', 'exports', 'workspaces'] as $key) {
            foreach (self::strings($data[$key] ?? [], true) as $value) {
                if (self::namesTooling($value, $needles)) {
                    $out[] = "{$key} → {$value}";
                }
            }
        }

        return $out;
    }

    /**
     * The tooling's own identifiers (§13.4 (3), Layer A): declared functions, `PUBLICDIGIT_` constants, namespaces.
     *
     * @param list<string> $sources
     * @return array{functions: list<string>, constants: list<string>, namespaces: list<string>, generic: list<string>}
     */
    private static function derivedIdentifiers(array $sources): array
    {
        $functions = $constants = $namespaces = $generic = [];
        foreach ($sources as $source) {
            $tokens = self::codeTokens($source);
            foreach ($tokens as $i => [$id]) {
                $next = $tokens[$i + 1] ?? [null, ''];
                if ($id === T_FUNCTION && $next[0] === T_STRING) {
                    if (str_starts_with($next[1], 'publicdigit_')) {
                        $functions[] = $next[1];
                    } else {
                        $generic[] = $next[1];
                    }
                }
                if ($id === T_CONST && $next[0] === T_STRING && str_starts_with($next[1], 'PUBLICDIGIT_')) {
                    $constants[] = $next[1];
                }
                if ($id === T_NAMESPACE && \in_array($next[0], [T_STRING, T_NAME_QUALIFIED], true)) {
                    $namespaces[] = $next[1];
                }
            }
        }
        $clean = static fn (array $a): array => array_values(array_unique($a));

        return ['functions' => $clean($functions), 'constants' => $clean($constants), 'namespaces' => $clean($namespaces), 'generic' => $clean($generic)];
    }

    // ---------------------------------------------------------------- helpers

    /** @return list<array{0: int|string, 1: string, 2: int}> the tokens without whitespace and comments */
    private static function codeTokens(string $content): array
    {
        $out = [];
        $line = 1;
        foreach (token_get_all($content) as $token) {
            if (\is_array($token)) {
                $line = $token[2];
                if (\in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                    continue;
                }
                $out[] = [$token[0], $token[1], $token[2]];
            } else {
                $out[] = [$token, $token, $line];
            }
        }

        return $out;
    }

    private static function isStringToken(int|string $id): bool
    {
        return $id === T_CONSTANT_ENCAPSED_STRING || $id === T_ENCAPSED_AND_WHITESPACE;
    }

    /**
     * The string tokens of a call's or an include's operand: from the token after $i to the matching close or the ";".
     *
     * @param list<array{0: int|string, 1: string, 2: int}> $tokens
     * @return list<string>
     */
    private static function operandStrings(array $tokens, int $i): array
    {
        $out = [];
        $depth = 0;
        for ($j = $i + 1, $n = \count($tokens); $j < $n; $j++) {
            $t = $tokens[$j][0];
            if ($t === '(') {
                $depth++;
            } elseif ($t === ')') {
                $depth--;
                if ($depth <= 0) {
                    break;
                }
            } elseif (($t === ';' || $t === ',') && $depth <= 0) {
                break;
            } elseif (self::isStringToken($t)) {
                $out[] = $tokens[$j][1];
            }
            if ($depth === 0 && $j > $i + 1 && $tokens[$i + 1][0] === '(') {
                break;
            }
        }

        return $out;
    }

    /** @return list<string> every string in a JSON value; keys too when $keys */
    private static function strings(mixed $value, bool $keys): array
    {
        if (\is_string($value)) {
            return [$value];
        }
        $out = [];
        if (\is_array($value)) {
            foreach ($value as $k => $v) {
                if ($keys && \is_string($k)) {
                    $out[] = $k;
                }
                array_push($out, ...self::strings($v, $keys));
            }
        }

        return $out;
    }

    /** @param list<string> $needles */
    private static function namesTooling(string $value, array $needles): bool
    {
        return str_contains($value, '.claude/') || self::layerA($value, $needles) !== [];
    }

    /** @return list<string> */
    private function toolingFiles(): array
    {
        $out = $this->git('ls-files -- ' . implode(' ', array_map('escapeshellarg', self::TOOLING_PATTERNS)));

        return array_values(array_filter(explode("\n", $out), fn (string $f): bool => $f !== '' && is_file($this->root . '/' . $f)));
    }

    /** @return list<string> */
    private function toolingSources(): array
    {
        $php = array_filter($this->toolingFiles(), static fn (string $f): bool => str_ends_with($f, '.php'));

        return array_values(array_map(fn (string $f): string => (string) file_get_contents($this->root . '/' . $f), $php));
    }

    /** @return list<string> tracked product files (§13.4 (1)): the directories, the root files, the tracked bootstrap cache */
    private function productFiles(): array
    {
        $paths = array_merge(self::PRODUCT_DIRECTORIES, self::PRODUCT_ROOT_FILES, ['bootstrap/cache/*.php']);
        $out = $this->git('ls-files -- ' . implode(' ', array_map('escapeshellarg', $paths)));

        return array_values(array_filter(explode("\n", $out), fn (string $f): bool => $f !== '' && is_file($this->root . '/' . $f)));
    }

    private function git(string $args): string
    {
        return trim((string) shell_exec('git -C ' . escapeshellarg($this->root) . ' ' . $args . ' 2>/dev/null'));
    }
}
