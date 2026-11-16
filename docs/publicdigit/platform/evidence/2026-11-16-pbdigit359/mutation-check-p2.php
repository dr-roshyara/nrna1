<?php
// PBDIGIT-359 (P2-a, P2-b): copy-load mutation run for the migration-approval control. No source file is modified:
// each mutant is a modified COPY of one class, required right after the autoloader so PHP uses it instead of the
// real file. Modes: "unit" (the MigrationApproval unit tests), "wiring" (MigrationApprovalWiringTest under
// phpunit.xml), "pg" (MigrationApprovalPostgresTest on the isolated cluster).
// Classification per mutant: KILLED (assertions) · KILLED+ERRORS (first error printed) · SURVIVED · NOT RUN.
// Usage: php mutation-check-p2.php <repo root> <scratch dir> <pinned image> [label prefix]
[$_, $root, $scratch, $image] = $argv;
$A = 'app/Contexts/Platform/Application/MigrationApproval';
$I = 'app/Contexts/Platform/Infrastructure/MigrationApproval';
$am = "$I/ApprovedMigrator.php";
$mutants = [
    'P01 runPending approves nothing' => ['pg', $am, [['$this->decision = $this->approve($migrations);', '$this->decision = \App\Contexts\Platform\Application\MigrationApproval\GateDecision::unprotected();']]],
    'P02 the command skips the early check' => ['pg', "$I/GuardedMigrateCommand.php", [['$migrator->assertApprovedFor($this->getMigrationPaths());', '']]],
    'P03 pretend may create the history on a protected database' => ['pg', $am, [['if (!$this->repositoryExists() && $this->gate()->isProtected($this->target())) {', 'if (false) {']]],
    'P04 rollback unguarded' => ['pg', $am, [["\$this->gate()->assertMayRunDestructive(\$this->target(), 'migrate:rollback');", '']]],
    'P05 reset unguarded' => ['pg', $am, [["\$this->gate()->assertMayRunDestructive(\$this->target(), 'migrate:reset');", '']]],
    'P06 db:wipe unguarded' => ['pg', "$I/GuardedWipeCommand.php", [['if (!$this->isProhibited()) {', 'if (false) {']]],
    'P07 schema dump unguarded at the command' => ['pg', "$I/GuardedMigrateCommand.php", [["if (is_file(\$this->schemaPath(\$connection)) || \$this->option('schema-path')) {", 'if (false) {']]],
    'P08 no evidence precondition' => ['pg', $am, [['if (!in_array(self::CENTRAL_EVIDENCE, $names, true) && !in_array(self::ORGANISATION_EVIDENCE, $names, true)) {', 'if (false) {']]],
    'P09 records never written' => ['pg', $am, [['if ($this->records === [] || !$this->evidenceTableExists()) {', 'if (true) {']]],
    'P10 provisioning skips the early check' => ['pg', 'app/Contexts/Platform/Infrastructure/OrganisationMigrations.php', [['$this->migrator->assertApprovedFor($this->paths);', '']]],
    'P11 hash not compared' => ['unit', "$A/MigrationApprovalPolicy.php", [['if (!hash_equals($entry->sha256, $p->sha256)) {', 'if (false) {']]],
    'P12 scope not compared' => ['unit', "$A/MigrationApprovalPolicy.php", [['if ($entry->scope !== $scope) {', 'if (false) {']]],
    'P13 classifier error counts as unprotected' => ['unit', "$A/MigrationApprovalGate.php", [["        } catch (Throwable) {\n            return true;", "        } catch (Throwable) {\n            return false;"]]],
    'P14 environment ignored' => ['unit', "$I/EnvironmentAndMarkerClassifier.php", [['if (!in_array($this->environment, self::UNPROTECTED_ENVIRONMENTS, true)) {', 'if (false) {']]],
    'P15 any marker value protects' => ['unit', "$I/EnvironmentAndMarkerClassifier.php", [["return (\$facts['marker'] ?? null) === self::MARKER_VALUE;", "return (\$facts['marker'] ?? null) !== null;"]]],
    'P16 signature not verified' => ['unit', "$I/SignedJsonManifestSource.php", [['if (!ManifestSigner::verify($bytes, $signature, (string) $this->publicKey)) {', 'if (false) {']]],
    'P17 duplicate entries accepted' => ['unit', "$A/ApprovalManifest.php", [['if (isset($entries[$entry->migration])) {', 'if (false) {']]],
    'P18 an unreadable file passes' => ['unit', "$A/MigrationApprovalPolicy.php", [["            if (\$p->sha256 === null) {\n", "            if (false) {\n"]]],
    'P19 Migrator::class not aliased' => ['wiring', "$I/MigrationApprovalServiceProvider.php", [["\$this->app->alias('migrator', Migrator::class);", '']]],
    'P20 db:wipe command not replaced' => ['wiring', "$I/MigrationApprovalServiceProvider.php", [['$this->app->extend(WipeCommand::class, static fn (WipeCommand $command): WipeCommand => $command instanceof GuardedWipeCommand ? $command : new GuardedWipeCommand());', '']]],
];
$equivalent = [];
$unit = 'tests/Unit/Contexts/Platform/Application/MigrationApproval tests/Unit/Contexts/Platform/Infrastructure/MigrationApproval';
$survivors = 0; $unexpected = 0;
foreach ($mutants as $label => [$mode, $file, $edits]) {
    if (($argv[4] ?? '') !== '' && !str_starts_with($label, $argv[4])) { continue; }
    $dir = "$scratch/mutants/" . substr(md5($label), 0, 8); @mkdir($dir, 0777, true);
    file_put_contents("$dir/label.txt", $label);
    $src = file_get_contents("$root/$file");
    foreach ($edits as [$from, $to]) {
        if (substr_count($src, $from) !== 1) { printf("%-62s NOT RUN (site found %d times in %s)\n", $label, substr_count($src, $from), basename($file)); $unexpected++; continue 2; }
        $src = str_replace($from, $to, $src);
    }
    file_put_contents("$dir/mutant.php", $src);
    exec('php -l ' . escapeshellarg("$dir/mutant.php") . ' 2>&1', $lint, $lintCode);
    if ($lintCode !== 0) { printf("%-62s NOT RUN (the mutant does not parse)\n", $label); $unexpected++; continue; }
    @unlink("$dir/suite.txt");
    $out = []; $code = 0;
    if ($mode === 'unit') {
        file_put_contents("$dir/bootstrap.php", "<?php require '$root/vendor/autoload.php'; require '$dir/mutant.php';\n");
        exec("cd $root && vendor/bin/phpunit --no-configuration --bootstrap $dir/bootstrap.php --do-not-cache-result $unit > $dir/suite.txt 2>&1", $out, $code);
    } elseif ($mode === 'wiring') {
        file_put_contents("$dir/bootstrap.php", "<?php require '$root/tests/bootstrap-test-database.php'; require '$dir/mutant.php';\n");
        exec("cd $root && php -d memory_limit=-1 vendor/bin/phpunit -c phpunit.xml --bootstrap $dir/bootstrap.php --do-not-cache-result tests/Feature/Platform/MigrationApprovalWiringTest.php > $dir/suite.txt 2>&1", $out, $code);
    } else {
        file_put_contents("$dir/bootstrap.php", "<?php require '$root/tests/bootstrap-membership-pg.php'; require '$dir/mutant.php';\n");
        exec("cd $root && MEMBERSHIP_PG_EVIDENCE_DIR=$dir/cluster MEMBERSHIP_PG_IMAGE=$image bash scripts/testing/membership-pg.sh --bootstrap $dir/bootstrap.php --testsuite PlatformPostgres --filter MigrationApprovalPostgresTest >/dev/null 2>&1", $out, $code);
        @copy("$dir/cluster/suite.txt", "$dir/suite.txt");
    }
    $suite = (string) @file_get_contents("$dir/suite.txt");
    $failed = trim((string) shell_exec("grep -E '^[0-9]+\\) ' $dir/suite.txt | sed -E 's/.*::test_//' | cut -c1-34 | sort -u | tr '\\n' ';'"));
    $tests = preg_match('/^Tests: (\d+)|^OK \((\d+) tests/m', $suite, $t) ? ($t[1] ?: $t[2]) : '?';
    $errors = preg_match('/Errors: (\d+)/', $suite, $e) ? (int) $e[1] : 0;
    $firstError = preg_match('/^There (?:was|were) \d+ errors?:\s+1\) [^\n]+\n([^\n]{0,110})/m', $suite, $fe) ? trim($fe[1]) : '';
    if ($tests === '?') { printf("%-62s NOT RUN (no test run recorded; exit %d)\n", $label, $code); $unexpected++; continue; }
    $id = explode(' ', $label)[0];
    if ($code === 0) {
        $class = isset($equivalent[$id]) ? 'SURVIVED (equivalent: ' . $equivalent[$id] . ')' : 'SURVIVED';
        $survivors++; $unexpected += isset($equivalent[$id]) ? 0 : 1;
    } else {
        $class = $errors === 0 ? 'KILLED (assertions)' : "KILLED+ERRORS ({$errors}: {$firstError})";
    }
    printf("%-62s tests:%-4s %s  %s\n", $label, $tests, $class, $failed);
}
echo "survivors: {$survivors}; unexpected (survived without an argued equivalence, or not run): {$unexpected}\n";
exit($unexpected === 0 ? 0 : 1);
