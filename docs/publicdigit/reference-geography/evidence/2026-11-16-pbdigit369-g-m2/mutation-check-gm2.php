<?php
// PBDIGIT-369 G-M2: copy-load mutation run on the isolated cluster (ReferenceGeographyPostgres: the read-model and HTTP tests).
// No source file is modified: each mutant is a modified COPY of one class, required after the harness bootstrap.
// Usage: php mutation-check-gm2.php <repo root> <scratch dir> <pinned image> [label prefix]
[$_, $root, $scratch, $image] = $argv;
$src = 'app/Contexts/ReferenceGeography/Infrastructure/PostgresGeographyReadSource.php';
$pg = 'app/Http/Controllers/ReferenceGeography/ExplorerPageData.php';
$ctl = 'app/Http/Controllers/ReferenceGeography/GeographyExplorerController.php';
$uc = 'app/Contexts/ReferenceGeography/Application/PublishedGeography.php';
$mutants = [
    'G01 any claim naming the unit counts' => [$src, [['if (!isset($positions[$position]) && SlotKey::decode($row->slot_key)->subject()?->equals($unit) === true) {', 'if (!isset($positions[$position])) {']]],
    'G02 oldest first' => [$src, [["ORDER BY p.position DESC, c.slot_key', [\$needle, \$upTo]", "ORDER BY p.position ASC, c.slot_key', [\$needle, \$upTo]"]]],
    'G03 the knowledge bound dropped' => [$src, [["WHERE c.slot_key LIKE ? AND p.position <= ? ORDER BY p.position DESC", "WHERE c.slot_key LIKE ? AND p.position <= ? + 1000000 ORDER BY p.position DESC"]]],
    'G04 the limit ignored' => [$src, [["                if (count(\$positions) >= \$limit) {\n                    break;\n                }\n", '']]],
    'G05 nextAfter always null' => [$ctl, [["'nextAfter' => count(\$entries) === \$limit ? \$entries[\$limit - 1]['position'] : null,", "'nextAfter' => null,"]]],
    'G06 detail of another publication accepted' => [$pg, [['if ($found === [] || $found[0]->position !== $position) {', 'if ($found === []) {']]],
    'G07 more always false' => [$pg, [['return [$list, count($found) > $limit];', 'return [$list, false];']]],
    'G08 approval status not looked up' => [$pg, [["'approvalStatus' => \$e->kind === 'revision' ? \$this->geography->approvalStatus(\$e->position, \$this->knowledge)?->status : null,", "'approvalStatus' => null,"]]],
    'G09 search links at another position' => [$pg, [["return route('geography.place', ['position' => \$this->knowledge->position, 'unitId' => \$unitId, 'date' => \$this->validDate], false);", "return route('geography.place', ['position' => 0, 'unitId' => \$unitId, 'date' => \$this->validDate], false);"]]],
    'G10 the place limit not checked' => [$uc, [["        if (\$limit < 1 || \$limit > 100) {\n            throw new \\InvalidArgumentException(\"A place's publication limit is 1 to 100, not {\$limit}.\");\n        }\n", '']]],
];
$equivalent = ['G06' => 'positions are gap-free up to the knowledge (G-4a) and the controller 404s a publication after {position}, so publicationsSince(n - 1, k, 1) can only return position n'];
$survivors = 0; $unexpected = 0;
foreach ($mutants as $label => [$file, $edits]) {
    if (($argv[4] ?? '') !== '' && !str_starts_with($label, $argv[4])) { continue; }
    $dir = "$scratch/mutants/" . substr(md5($label), 0, 8); @mkdir($dir, 0777, true);
    $code = file_get_contents("$root/$file");
    foreach ($edits as [$from, $to]) {
        if (substr_count($code, $from) !== 1) { printf("%-46s NOT RUN (site found %d times in %s)\n", $label, substr_count($code, $from), basename($file)); $unexpected++; continue 2; }
        $code = str_replace($from, $to, $code);
    }
    file_put_contents("$dir/mutant.php", $code);
    exec('php -l ' . escapeshellarg("$dir/mutant.php") . ' 2>&1', $lint, $lintCode);
    if ($lintCode !== 0) { printf("%-46s NOT RUN (the mutant does not parse)\n", $label); $unexpected++; continue; }
    $mode = str_starts_with($label, 'G10') ? 'unit' : 'pg';
    @unlink("$dir/suite.txt");
    if ($mode === 'unit') {
        file_put_contents("$dir/bootstrap.php", "<?php require '$root/vendor/autoload.php'; require '$dir/mutant.php';\n");
        exec("cd $root && vendor/bin/phpunit --no-configuration --bootstrap $dir/bootstrap.php --do-not-cache-result tests/Unit/Contexts/ReferenceGeography/Application/PublishedGeographyTest.php > $dir/suite.txt 2>&1", $o, $rc);
    } else {
        file_put_contents("$dir/bootstrap.php", "<?php require '$root/tests/bootstrap-membership-pg.php'; require '$dir/mutant.php';\n");
        exec("cd $root && MEMBERSHIP_PG_EVIDENCE_DIR=$dir/cluster MEMBERSHIP_PG_IMAGE=$image bash scripts/testing/membership-pg.sh --bootstrap $dir/bootstrap.php --testsuite ReferenceGeographyPostgres --filter 'GeographyPublicationsHttpTest|test_the_publications_concerning_a_place_on_postgresql' >/dev/null 2>&1", $o, $rc);
        @copy("$dir/cluster/suite.txt", "$dir/suite.txt");
    }
    $suite = (string) @file_get_contents("$dir/suite.txt");
    $failed = trim((string) shell_exec("grep -E '^[0-9]+\\) ' $dir/suite.txt | sed -E 's/.*::test_//' | cut -c1-34 | sort -u | head -3 | tr '\\n' ';'"));
    $n = preg_match('/^Tests: (\d+)|^OK \((\d+) tests/m', $suite, $t) ? ($t[1] ?: $t[2]) : '?';
    $errors = preg_match('/Errors: (\d+)/', $suite, $e) ? (int) $e[1] : 0;
    $firstError = preg_match('/^There (?:was|were) \d+ errors?:\s+1\) [^\n]+\n([^\n]{0,100})/m', $suite, $fe) ? trim($fe[1]) : '';
    if ($n === '?') { printf("%-46s NOT RUN (no test run recorded; exit %d)\n", $label, $rc); $unexpected++; continue; }
    $id = explode(' ', $label)[0];
    if ($rc === 0) {
        $class = isset($equivalent[$id]) ? 'SURVIVED (equivalent: ' . $equivalent[$id] . ')' : 'SURVIVED';
        $survivors++; $unexpected += isset($equivalent[$id]) ? 0 : 1;
    } else {
        $class = $errors === 0 ? 'KILLED (assertions)' : "KILLED+ERRORS ({$errors}: {$firstError})";
    }
    printf("%-46s tests:%-4s %s  %s\n", $label, $n, $class, $failed);
}
echo "survivors: {$survivors}; unexpected (survived without an argued equivalence, or not run): {$unexpected}\n";
exit($unexpected === 0 ? 0 : 1);
