<?php
// PBDIGIT-354 S2-6a: copy-load mutation run (unit level). No source file is modified: each mutant is a modified COPY of
// one class, required right after the autoloader so PHP uses it instead of the real file. Runs the S2-6a unit tests
// (use case, parser). Classification: KILLED (assertions) · KILLED+ERRORS (first error printed) · SURVIVED · NOT RUN.
// Usage: php mutation-check-s26a.php <repo root> <scratch dir> [label prefix]
[$_, $root, $scratch] = $argv;
$P = 'app/Contexts/Membership/Application/Organisational/Push';
$G = 'app/Contexts/Membership/Infrastructure/Adapters/Governance';
$uc = "$P/ApplyPushedPart.php";
$mutants = [
    'S01 another organisation accepted' => [$uc, [["        if (\$part->organisationId !== \$tenant->value()) {\n            throw new PushedPartForAnotherOrganisation(\"Part {\$part->partId} names another organisation; it is not applied here.\");", "        if (false) {\n            throw new PushedPartForAnotherOrganisation(\"Part {\$part->partId} names another organisation; it is not applied here.\");"]]],
    'S02 a recorded outcome is ignored' => [$uc, [["        \$recorded = \$this->receipts->outcomeOf(\$tenant, \$part->partId);\n        if (\$recorded !== null) {\n            return \$recorded->contentFingerprint", "        \$recorded = \$this->receipts->outcomeOf(\$tenant, \$part->partId);\n        if (false) {\n            return \$recorded->contentFingerprint"]]],
    'S03 other content returns the old outcome' => [$uc, [['? $recorded->outcome
                : $this->record($tenant, $part, PushOutcome::conflictingDuplicate());', '? $recorded->outcome
                : $recorded->outcome;']]],
    'S04 any evaluation is applicable' => ["$P/PushedCompetence.php", [["return \$this->outcome === 'authorised' && in_array(\$this->kind, [CompetenceKind::WorkedOut, CompetenceKind::Asserted], true);", 'return true;']]],
    'S05 asserted counted as verified' => ["$P/PushedPartAuthority.php", [['$c->kind === CompetenceKind::WorkedOut,', 'true,']]],
    'S06 future parts applied now' => [$uc, [["        if (\$part->isFuture()) {\n            throw", "        if (false) {\n            throw"]]],
    'S07 out-of-order target is final' => ["$P/PushOutcome.php", [["|| (\$this->status === PushOutcomeStatus::Inapplicable && \$this->reason !== self::TARGET_NOT_YET_APPLIED);", "|| \$this->status === PushOutcomeStatus::Inapplicable;"]]],
    'S08 ambiguous fact reference takes the first' => [$uc, [["            if (count(\$holders) > 1) {\n                return PushOutcome::inapplicable('target-ambiguous');", "            if (false) {\n                return PushOutcome::inapplicable('target-ambiguous');"]]],
    'S09 a refused target counts as applied' => [$uc, [['if ($target->outcome->status !== PushOutcomeStatus::Applied || $target->outcome->memberId === null) {', 'if ($target->outcome->memberId === null) {']]],
    'S10 a technical failure recorded as refusal' => [$uc, [["=> throw new TransientPushFailure('The ledger could not take the part: ' . \$command->applicationRefusal()->value . '. The delivery is retried.'),", "=> PushOutcome::inapplicable('technical'),"]]],
    'S11 fingerprint not checked' => ["$G/GovernanceMembershipPartPayload.php", [['if ($given === null || !hash_equals($computed, $given)) {', 'if ($given === null) {']]],
    'S12 version not checked' => ["$G/GovernanceMembershipPartPayload.php", [["if ((\$payload['schema'] ?? null) !== self::SCHEMA || (\$payload['version'] ?? null) !== self::VERSION) {", 'if (false) {']]],
    'S13 fingerprint depends on key order' => ["$G/GovernanceMembershipPartPayload.php", [['        ksort($value, SORT_STRING);', '']]],
    'S14 rejection of another organisation recorded' => [$uc, [["        if (\$part->organisationId !== \$tenant->value()) {\n            throw new PushedPartForAnotherOrganisation(\"Part {\$part->partId} names another organisation; it is not recorded here.\");", "        if (false) {\n            throw new PushedPartForAnotherOrganisation(\"Part {\$part->partId} names another organisation; it is not recorded here.\");"]]],
    'S15 the remedy is not carried' => ["$P/PushedPartAuthority.php", [["            \$evidence[] = 'determination:' . \$this->part->remedy->determinationRef;\n", '']]],
];
$equivalent = ['S09' => 'a FINAL outcome other than applied never names a member (PushOutcome::inapplicable sets none; the table CHECK forbids one), so the removed condition cannot change the answer'];
$tests = 'tests/Unit/Contexts/Membership/Application/Organisational/Push tests/Unit/Contexts/Membership/Infrastructure/Adapters/Governance';
$survivors = 0; $unexpected = 0;
foreach ($mutants as $label => [$file, $edits]) {
    if (($argv[3] ?? '') !== '' && !str_starts_with($label, $argv[3])) { continue; }
    $dir = "$scratch/mutants/" . substr(md5($label), 0, 8); @mkdir($dir, 0777, true);
    $src = file_get_contents("$root/$file");
    foreach ($edits as [$from, $to]) {
        if (substr_count($src, $from) !== 1) { printf("%-50s NOT RUN (site found %d times in %s)\n", $label, substr_count($src, $from), basename($file)); $unexpected++; continue 2; }
        $src = str_replace($from, $to, $src);
    }
    file_put_contents("$dir/mutant.php", $src);
    exec('php -l ' . escapeshellarg("$dir/mutant.php") . ' 2>&1', $lint, $lintCode);
    if ($lintCode !== 0) { printf("%-50s NOT RUN (the mutant does not parse)\n", $label); $unexpected++; continue; }
    file_put_contents("$dir/bootstrap.php", "<?php require '$root/vendor/autoload.php'; require '$dir/mutant.php';\n");
    $out = []; $code = 0;
    exec("cd $root && vendor/bin/phpunit --no-configuration --bootstrap $dir/bootstrap.php --do-not-cache-result $tests > $dir/suite.txt 2>&1", $out, $code);
    $suite = (string) file_get_contents("$dir/suite.txt");
    $failed = trim((string) shell_exec("grep -E '^[0-9]+\\) ' $dir/suite.txt | sed -E 's/.*::test_//' | cut -c1-34 | sort -u | head -3 | tr '\\n' ';'"));
    $n = preg_match('/^Tests: (\d+)|^OK \((\d+) tests/m', $suite, $t) ? ($t[1] ?: $t[2]) : '?';
    $errors = preg_match('/Errors: (\d+)/', $suite, $e) ? (int) $e[1] : 0;
    $firstError = preg_match('/^There (?:was|were) \d+ errors?:\s+1\) [^\n]+\n([^\n]{0,100})/m', $suite, $fe) ? trim($fe[1]) : '';
    if ($n === '?') { printf("%-50s NOT RUN (no test run recorded; exit %d)\n", $label, $code); $unexpected++; continue; }
    $id = explode(' ', $label)[0];
    if ($code === 0) {
        $class = isset($equivalent[$id]) ? 'SURVIVED (equivalent: ' . $equivalent[$id] . ')' : 'SURVIVED';
        $survivors++; $unexpected += isset($equivalent[$id]) ? 0 : 1;
    } else {
        $class = $errors === 0 ? 'KILLED (assertions)' : "KILLED+ERRORS ({$errors}: {$firstError})";
    }
    printf("%-50s tests:%-4s %s  %s\n", $label, $n, $class, $failed);
}
echo "survivors: {$survivors}; unexpected (survived without an argued equivalence, or not run): {$unexpected}\n";
exit($unexpected === 0 ? 0 : 1);
