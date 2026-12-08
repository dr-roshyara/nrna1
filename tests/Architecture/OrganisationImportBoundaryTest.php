<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.1 (PBDIGIT-433; plan Rev 2.3 §G "Architecture"; D-473 G1, G6; D-376): Organisation reads
 * Governance's attestations ONLY through Governance's published C-1 and GB-4, in ONE Infrastructure adapter.
 * - Organisation's Domain and Application import nothing of Governance (D-376); the import port speaks Organisation
 *   language only.
 * - No file under app/Contexts/Organisation imports a Governance Domain or Infrastructure type (production code never
 *   touches Governance persistence; the G6 fixture lives in tests/ only).
 * - Only `GovernanceAttestationReads` imports the C-1 / GB-4 types, and the provider binds the port to it.
 *
 * Verifies: `use` statements and fully-qualified names in app/Contexts/Organisation (comments stripped), and the
 * provider's binding line. Does NOT verify: names built in strings, **group `use` statements** (`use App\Contexts\{…}`;
 * review observation O1), raw SQL on Governance tables, or behaviour (unit and PostgreSQL tests do). The ratchet (A-3)
 * separately pins the seven published-language entries.
 *
 * File name: the one parent plan §10 lists (`OrganisationImportBoundaryTest.php`). Slice 4.1 first added these checks
 * under a name outside §10; moved here by review finding F41-5 (D-474), checks unchanged.
 */
final class OrganisationImportBoundaryTest extends TestCase
{
    private const ADAPTER = 'app/Contexts/Organisation/Infrastructure/Import/GovernanceAttestationReads.php';
    private const PROVIDER = 'app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php';
    private const C1_GB4 = '/\\\\?App\\\\Contexts\\\\Governance\\\\Application\\\\Organisational\\\\(RegisterAttestationLookup|RegisterPackageAttestations|PublishedLanguage\\\\(RegisterAttestationAnswer|RegisterAttestationOutcome|PackageAttestationsAnswer|PackageAttestationsOutcome|PackageAttestation))\b/';

    /** @return array<string, string> path → code without comments */
    private static function organisationCode(): array
    {
        $root = dirname(__DIR__, 2);
        $out = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            $out[substr($file->getPathname(), strlen($root) + 1)] = $code;
        }

        return $out;
    }

    public function test_organisation_domain_and_application_import_nothing_of_governance(): void
    {
        $offenders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match('#^app/Contexts/Organisation/(Domain|Application)/#', $path) === 1 && preg_match('/App\\\\Contexts\\\\Governance\\\\/', $code) === 1) {
                $offenders[] = $path;
            }
        }
        $this->assertSame([], $offenders, 'D-376: Organisation Domain/Application never import Governance');
    }

    public function test_no_organisation_file_imports_a_governance_domain_or_infrastructure_type(): void
    {
        $offenders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match('/App\\\\Contexts\\\\Governance\\\\(Domain|Infrastructure)\\\\/', $code) === 1) {
                $offenders[] = $path;
            }
        }
        $this->assertSame([], $offenders, 'only Governance published language may be used (G6: persistence stays in tests/)');
    }

    public function test_only_the_attestation_adapter_uses_c1_and_gb4(): void
    {
        $users = [];
        foreach (self::organisationCode() as $path => $code) {
            if (preg_match(self::C1_GB4, $code) === 1) {
                $users[] = $path;
            }
        }
        $this->assertSame([self::ADAPTER], $users);
    }

    public function test_the_provider_binds_the_port_to_the_adapter(): void
    {
        $code = (string) file_get_contents(dirname(__DIR__, 2) . '/' . self::PROVIDER);
        $this->assertMatchesRegularExpression('/->bind\(\s*AttestationReads::class\s*,\s*GovernanceAttestationReads::class\s*\)/', $code);
    }

    public function test_the_pattern_recognises_the_c1_and_gb4_names(): void
    {
        foreach (['RegisterAttestationLookup', 'RegisterPackageAttestations', 'PublishedLanguage\RegisterAttestationAnswer',
            'PublishedLanguage\RegisterAttestationOutcome', 'PublishedLanguage\PackageAttestationsAnswer', 'PublishedLanguage\PackageAttestationsOutcome',
            'PublishedLanguage\PackageAttestation'] as $type) {
            $this->assertMatchesRegularExpression(self::C1_GB4, 'use App\Contexts\Governance\Application\Organisational\\' . $type . ';', $type);
        }
        $this->assertDoesNotMatchRegularExpression(self::C1_GB4, 'use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;');
    }

    /**
     * S-5 Step 5, slice 5.3 (D-500; plan Rev 1.4.1 §H): the executor reaches Identity ONLY through S-3
     * (`IssuePersonReference`); it names no Identity type, nor any Membership or Governance type (the recorder port and the
     * attestation answers are Organisation's own language).
     */
    public function test_the_executor_names_no_identity_membership_or_governance_type(): void
    {
        $code = self::organisationCode()['app/Contexts/Organisation/Application/Import/ImportRowExecutor.php'] ?? null;

        $this->assertNotNull($code, 'the executor exists');
        $this->assertDoesNotMatchRegularExpression('/App\\\\Contexts\\\\(Identity|Membership|Governance)\\\\/', $code);
    }

    // ---- S-5 Steps 6–8 plan Rev 2.1 §C.1 items 2–4 (D-513, D-514; parent §6.6) --------------------------------------

    /** The only `App\` types outside Organisation that Organisation Domain and Application may name (G-CTX). */
    private const SHARED_ALLOWED = ['App\Contexts\Shared\Domain\ValueObjects\TenantId', 'App\Contexts\Shared\Domain\ValueObjects\ActorId'];

    /**
     * Every `App\…` name a PHP source references, fully resolved: qualified and fully-qualified names, and group `use`
     * (`use App\Contexts\{Membership\X, Y}` gives `App\Contexts\Membership\X` and `App\Contexts\Y`), including a single-
     * segment prefix (`use App\{Contexts\…}`, slice 6.3). Names are compared case-insensitively (`app\…` is `App\…`).
     * Comments are ignored. Not seen: names built in strings, and relative names (`namespace\X`, which stay in Organisation).
     *
     * @return list<string>
     */
    private static function appNames(string $source): array
    {
        $tokens = array_values(array_filter(token_get_all($source), static fn ($t): bool => !is_array($t) || !in_array($t[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)));
        $names = [];
        for ($i = 0, $n = count($tokens); $i < $n; $i++) {
            $t = $tokens[$i];
            $groupPrefix = ($tokens[$i + 1][0] ?? null) === T_NS_SEPARATOR && ($tokens[$i + 2] ?? null) === '{';
            // a qualified name; or (slice 6.3, R6-1) a single-segment group prefix, `use App\{…}`, which PHP gives as T_STRING
            if (!is_array($t) || !(in_array($t[0], [T_NAME_QUALIFIED, T_NAME_FULLY_QUALIFIED], true) || ($t[0] === T_STRING && $groupPrefix))) {
                continue;
            }
            $prefix = ltrim($t[1], '\\');
            if ($groupPrefix) {   // group use
                for ($j = $i + 3; $j < $n && $tokens[$j] !== '}'; $j++) {
                    if (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_STRING, T_NAME_QUALIFIED], true)
                        && !(is_array($tokens[$j - 1]) && $tokens[$j - 1][0] === T_AS)) {
                        $names[] = $prefix . '\\' . $tokens[$j][1];
                    }
                }
                $i = $j;
                continue;
            }
            $names[] = $prefix;
        }

        // PHP class names are case-insensitive (slice 6.3, R6-1): `app\…` is `App\…`
        return array_values(array_filter($names, static fn (string $name): bool => str_starts_with(strtolower($name), 'app\\')));
    }

    /** @return list<string> the names in $source that G-CTX forbids (compared case-insensitively) */
    private static function foreignNames(string $source): array
    {
        $allowed = array_map('strtolower', self::SHARED_ALLOWED);

        return array_values(array_filter(self::appNames($source), static fn (string $name): bool =>
            !str_starts_with(strtolower($name), 'app\contexts\organisation\\') && strtolower($name) !== 'app\contexts\organisation'
            && !in_array(strtolower($name), $allowed, true)));
    }

    /** @return list<array{string, list<string>}> */
    public static function foreignSamples(): array
    {
        return [
            ["<?php use App\\Contexts\\Membership\\Domain\\Organisational\\MemberId;", ['App\Contexts\Membership\Domain\Organisational\MemberId']],
            ["<?php use App\\Contexts\\{Membership\\Domain\\X, Identity\\Y};", ['App\Contexts\Membership\Domain\X', 'App\Contexts\Identity\Y']],
            ["<?php use App\\Contexts\\Organisation\\{Domain\\A, Application\\B};", []],
            ["<?php \$u = \\App\\Models\\User::find(1);", ['App\Models\User']],
            ["<?php use App\\Contexts\\Shared\\Domain\\ValueObjects\\{TenantId, ActorId};", []],
            ["<?php use App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId;", []],
            ["<?php use App\\Contexts\\Shared\\Other\\Thing;", ['App\Contexts\Shared\Other\Thing']],
            ["<?php namespace App\\Contexts\\Organisation\\Domain\\Import; use Ramsey\\Uuid\\Uuid;", []],
            ["<?php // use App\\Contexts\\Membership\\X;\n", []],
            // slice 6.3 (D-516, R6-1): a single-segment group prefix, and case-insensitive names
            ["<?php use App\\{Contexts\\Membership\\Domain\\Organisational\\MemberId};", ['App\Contexts\Membership\Domain\Organisational\MemberId']],
            ["<?php use \\App\\{Contexts\\Identity\\Y};", ['App\Contexts\Identity\Y']],
            ["<?php use app\\Contexts\\Membership\\Domain\\Organisational\\MemberId;", ['app\Contexts\Membership\Domain\Organisational\MemberId']],
            ["<?php use APP\\CONTEXTS\\ORGANISATION\\Domain\\A; use app\\contexts\\shared\\domain\\valueobjects\\TENANTID;", []],
            ["<?php use App\\{Contexts\\Organisation\\Domain\\A, Contexts\\Shared\\Domain\\ValueObjects\\ActorId};", []],
        ];
    }

    /** @param list<string> $expected */
    #[\PHPUnit\Framework\Attributes\DataProvider('foreignSamples')]
    public function test_the_foreign_name_scanner_finds_what_it_must_and_nothing_else(string $source, array $expected): void
    {
        $this->assertSame($expected, self::foreignNames($source));
    }

    /**
     * G-CTX (parent §6.6: "Organisation Domain and Application import no other context"): every Organisation Domain and
     * Application file names no `App\` type outside Organisation, except `TenantId` and `ActorId`. Group `use` is resolved.
     * Vendor names (`Ramsey\Uuid`) are not `App\` and are allowed. Does NOT verify names built in strings or reflection.
     */
    public function test_organisation_domain_and_application_name_no_other_context(): void
    {
        $root = dirname(__DIR__, 2);
        $offenders = [];
        foreach (['Domain', 'Application'] as $layer) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation/$layer", \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                foreach (self::foreignNames((string) file_get_contents($file->getPathname())) as $name) {
                    $offenders[] = substr($file->getPathname(), strlen($root) + 1) . ' → ' . $name;
                }
            }
        }

        $this->assertSame([], $offenders, 'Organisation Domain and Application speak Organisation language only');
    }

    /** G-PR (parent §6.6 tripwire 3): the executor reaches Identity only through S-3; it never names the `PersonReferences` port. */
    public function test_the_executor_never_names_person_references(): void
    {
        $code = self::organisationCode()['app/Contexts/Organisation/Application/Import/ImportRowExecutor.php'] ?? null;

        $this->assertNotNull($code, 'the executor exists');
        $this->assertDoesNotMatchRegularExpression('/\bPersonReferences\b/', $code);
    }

    /** System catalogs the import's lock adapter may read (G-SQL). */
    private const SQL_CATALOGS = ['pg_locks', 'pg_database'];
    /** Upper-case words that follow a table keyword in SQL without being a table (`DO UPDATE SET`, `FOR UPDATE NOWAIT`). */
    private const SQL_NOT_TABLES = ['SET', 'NOWAIT', 'SKIP', 'OF', 'ONLY', 'LATERAL'];

    /**
     * The relations a PHP source's SQL names: from string literals only (single- and double-quoted, heredoc, nowdoc;
     * comments and code are not SQL), after FROM, JOIN, INTO, UPDATE, TABLE, TRUNCATE and USING in any case (a keyword not in
     * upper case counts only before a name with `_` or `.`, so lower-case prose is not SQL), with comma-separated lists after
     * FROM and USING; plus the argument of `->table('…')` / `::table('…')`. CTE names (`WITH x AS (`, `, y AS (`; only names
     * without `_` or `.`) declared anywhere in the file are returned separately.
     *
     * @return array{relations: list<string>, ctes: list<string>}
     */
    private static function sqlRelations(string $source): array
    {
        $literals = [];
        $code = '';
        foreach (token_get_all($source) as $t) {
            if (!is_array($t)) {
                $code .= $t;
                continue;
            }
            if (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            if ($t[0] === T_CONSTANT_ENCAPSED_STRING) {
                $literals[] = substr($t[1], 1, -1);
            } elseif ($t[0] === T_ENCAPSED_AND_WHITESPACE) {
                $literals[] = $t[1];
            }
            $code .= $t[1];
        }
        $relations = [];
        $ctes = [];
        $ident = '"?([A-Za-z_][A-Za-z0-9_.]*)"?';                          // a (possibly quoted) relation name
        // an optional alias, never an SQL keyword (otherwise `FROM t JOIN x` would read JOIN as t's alias and miss x)
        $alias = '(?:\s+(?:AS\s+)?(?!(?:JOIN|LEFT|RIGHT|INNER|OUTER|CROSS|FULL|NATURAL|WHERE|ON|USING|GROUP|ORDER|LIMIT|OFFSET|HAVING|SET|FOR|RETURNING|UNION|WINDOW)\b)[A-Za-z_]\w*)?';
        foreach ($literals as $sql) {
            // slice 6.3 (R6-2): USING; any case. An UPPER-CASE keyword takes any name; a lower- or mixed-case one only a
            // name with `_` or `.` (a table), so prose such as "from the store" is not read as SQL.
            preg_match_all('/\b(FROM|JOIN|INTO|UPDATE|TABLE|TRUNCATE|USING)\s+(?:ONLY\s+)?' . $ident . '(' . $alias
                . '(?:\s*,\s*' . $ident . $alias . ')*)/i', $sql, $m, PREG_SET_ORDER);
            foreach ($m as $hit) {
                $names = [$hit[2]];
                if (in_array(strtoupper($hit[1]), ['FROM', 'USING'], true)) {          // R6-2: a comma-separated FROM list
                    preg_match_all('/,\s*' . $ident . '/', $hit[3], $more);
                    array_push($names, ...$more[1]);
                }
                $upper = $hit[1] === strtoupper($hit[1]);
                foreach ($names as $name) {
                    if (in_array(strtoupper($name), self::SQL_NOT_TABLES, true)) {
                        continue;
                    }
                    if ($upper || preg_match('/[_.]/', $name) === 1) {
                        $relations[] = $name;
                    }
                }
            }
            // R6-3: a CTE name never looks like a table (no `_` or `.`), so it cannot shadow one
            preg_match_all('/(?:\bWITH\s+(?:RECURSIVE\s+)?|,\s*)([a-z][a-z0-9]*)\s+AS\s*\(/i', $sql, $c);
            array_push($ctes, ...$c[1]);
        }
        preg_match_all('/(?:->|::)table\(\s*[\'"]([^\'"]+)[\'"]/', $code, $q);
        array_push($relations, ...$q[1]);

        return ['relations' => $relations, 'ctes' => array_values(array_unique($ctes))];
    }

    /** @return list<string> the relations G-SQL forbids in $source */
    private static function foreignRelations(string $source): array
    {
        ['relations' => $relations, 'ctes' => $ctes] = self::sqlRelations($source);

        return array_values(array_unique(array_filter($relations, static fn (string $r): bool =>
            !str_starts_with($r, 'org_import_') && !in_array($r, self::SQL_CATALOGS, true) && !in_array($r, $ctes, true))));
    }

    /** @return list<array{string, list<string>}> */
    public static function sqlSamples(): array
    {
        return [
            ["<?php \$db->select('SELECT run_id FROM org_import_runs WHERE organisation_id = ?');", []],
            ["<?php \$db->select('SELECT * FROM org_memberships');", ['org_memberships']],
            ["<?php \$db->insert('INSERT INTO org_person_records (a) VALUES (?)');", ['org_person_records']],
            ["<?php \$db->select('SELECT 1 FROM org_import_runs r JOIN gov_decision_log_heads h ON true');", ['gov_decision_log_heads']],
            ["<?php const K = 'WITH k AS (SELECT 1)'; \$db->select('SELECT 1 FROM k JOIN pg_locks l ON true');", []],
            ["<?php \$db->update('UPDATE org_import_row_intents SET released_at = now()');", []],
            ["<?php \$db->insert('INSERT INTO org_import_row_intents (a) VALUES (?) ON CONFLICT DO UPDATE SET a = 1');", []],
            ["<?php \$db->table('members')->get();", ['members']],
            ["<?php throw new \\RuntimeException('The run history cannot be read from the store.');", []],
            ["<?php // SELECT * FROM org_memberships\n", []],
            // slice 6.3 (D-516, R6-2, R6-3)
            ["<?php \$db->select('SELECT 1 FROM org_import_runs r, org_memberships m');", ['org_memberships']],
            ["<?php \$db->select('SELECT 1 FROM org_import_runs AS r, org_import_row_results AS s, gov_decision_log_heads h');", ['gov_decision_log_heads']],
            ["<?php \$db->delete('DELETE FROM org_import_runs r USING org_memberships m WHERE true');", ['org_memberships']],
            ["<?php \$db->select('select count(*) from org_memberships');", ['org_memberships']],
            ["<?php \$db->select('Select 1 From org_import_runs Join org_person_records p ON true');", ['org_person_records']],
            ["<?php \$db->select('SELECT 1 FROM \"org_memberships\"');", ['org_memberships']],
            ["<?php const A = 'WITH org_memberships AS (SELECT 1) SELECT 1'; \$db->select('SELECT count(*) FROM org_memberships');", ['org_memberships']],
            ["<?php \$db->select('SELECT a, org_memberships AS (SELECT 1) FROM org_memberships');", ['org_memberships']],
            ["<?php throw new \\LogicException('a run moved from running into failed and from the store');", []],
            ["<?php \$db->select('SELECT 1 FROM org_import_runs WHERE state IN (?, ?) ORDER BY run_id');", []],
            ["<?php \$db->select('SELECT 1 FROM org_import_runs JOIN org_memberships ON true');", ['org_memberships']],
            ["<?php \$db->select('SELECT 1 FROM org_import_runs, org_memberships WHERE true');", ['org_memberships']],
            // D-517: heredoc and interpolated strings are read (pins T_ENCAPSED_AND_WHITESPACE, the verification's V1)
            ["<?php \$q = <<<SQL\n    SELECT count(*) FROM org_memberships\n    SQL;\n", ['org_memberships']],
            ["<?php \$q = \"SELECT 1 FROM {\$t} r JOIN org_memberships m ON true\";", ['org_memberships']],
        ];
    }

    /** @param list<string> $expected */
    #[\PHPUnit\Framework\Attributes\DataProvider('sqlSamples')]
    public function test_the_sql_relation_scanner_finds_what_it_must_and_nothing_else(string $source, array $expected): void
    {
        $this->assertSame($expected, self::foreignRelations($source));
    }

    /**
     * G-SQL (parent §6.6: "no SQL on other contexts' tables"): the import's Infrastructure names in its SQL only its own
     * `org_import_*` tables, the lock adapter's system catalogs and the CTEs it declares. Every other relation, e.g.
     * Membership's `org_memberships*` or S-3's `org_person_records`, is reached through its owner's port.
     *
     * Reads (slice 6.3, D-516): FROM / JOIN / INTO / UPDATE / TABLE / TRUNCATE / USING in any case (a lower-case keyword
     * only before a name with `_` or `.`), comma-separated FROM/USING lists, quoted names, heredoc and interpolated
     * strings, `->table('…')`. A CTE name with `_` or `.` is never a CTE, so no `org_*` / `gov_*` table can be shadowed.
     *
     * This is a text heuristic, not an SQL parser (slice 6.3 verification; D-517). Does NOT verify:
     * - a CTE named like a table WITHOUT `_` (`WITH users AS …` shadows `FROM users` in the same file);
     * - lower-case SQL on a table without `_` (`select * from users`);
     * - `TRUNCATE a, b` lists, and lower-case `truncate table x`;
     * - a comma item after `JOIN … ON …`, or after a `LATERAL (…)` item;
     * - escaped quotes in a double-quoted PHP string (`\"t\"`), an escape just before a keyword (`"…\nFROM t"`), and
     *   quoted schema-qualified names (`"public"."t"`);
     * - SQL built at run time, or split across a concatenation or a constant (`'… FROM ' . self::T`);
     * - query-builder `->from()` / `->join()`, `COPY`, the inner relations of `FROM (…)`;
     * - Eloquent models of other contexts, or SQL in other directories.
     * None of these forms is in the import's Infrastructure today (the per-file test pins its relations exactly).
     */
    public function test_the_import_infrastructure_names_only_its_own_tables_in_sql(): void
    {
        $root = dirname(__DIR__, 2);
        $offenders = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation/Infrastructure/Import", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            foreach (self::foreignRelations((string) file_get_contents($file->getPathname())) as $relation) {
                $offenders[] = substr($file->getPathname(), strlen($root) + 1) . ' → ' . $relation;
            }
        }

        $this->assertSame([], $offenders, 'the import touches only its own tables');
    }

    /** G-SQL is not vacuous: the scanner finds the import's own tables in the real files. */
    public function test_the_sql_scanner_sees_the_import_tables_in_the_real_files(): void
    {
        $root = dirname(__DIR__, 2);
        $seen = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation/Infrastructure/Import", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() === 'php') {
                array_push($seen, ...self::sqlRelations((string) file_get_contents($file->getPathname()))['relations']);
            }
        }

        foreach (['org_import_runs', 'org_import_row_intents', 'org_import_row_results'] as $table) {
            $this->assertContains($table, $seen);
        }
    }

    /**
     * Slice 6.3 (D-516, R6-5): non-vacuity PER FILE. Each SQL-bearing import file is read here, and the scanner sees exactly
     * the relations it really names: a single-quoted-literal reading that stopped fails here. Heredoc / interpolated
     * reading is pinned by `sqlSamples` (these files have none). This test reads its files itself; it does not prove that
     * the G-SQL guard's own directory walk reaches them (that walk is the guard's).
     */
    public function test_the_sql_scanner_sees_each_import_files_relations(): void
    {
        $root = dirname(__DIR__, 2) . '/app/Contexts/Organisation/Infrastructure/Import/';
        $expected = [
            'PostgresImportStore.php' => ['org_import_package_rows', 'org_import_packages'],
            'PostgresImportRowStore.php' => ['org_import_row_intents', 'org_import_row_results'],
            'PostgresImportRunStore.php' => ['org_import_runs'],
            'PostgresSessionImportLock.php' => ['k', 'pg_database', 'pg_locks'],
        ];
        foreach ($expected as $file => $relations) {
            ['relations' => $seen, 'ctes' => $ctes] = self::sqlRelations((string) file_get_contents($root . $file));
            $seen = array_values(array_unique($seen));
            sort($seen);
            $this->assertSame($relations, $seen, $file);
        }
        $this->assertSame(['k'], self::sqlRelations((string) file_get_contents($root . 'PostgresSessionImportLock.php'))['ctes'], 'the lock adapter declares the CTE k');
    }
}
