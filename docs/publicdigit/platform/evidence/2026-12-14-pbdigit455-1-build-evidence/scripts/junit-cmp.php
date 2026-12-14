<?php
// name → outcome from a JUnit XML file
function outcomes(string $f): array { $x = simplexml_load_file($f); $o = [];
  foreach ($x->xpath('//testcase') as $t) { $n = (string)$t['class'] . '::' . (string)$t['name'];
    $o[$n] = isset($t->error) ? 'error' : (isset($t->failure) ? 'failure' : (isset($t->skipped) ? 'skipped' : 'pass')); } return $o; }
$a = outcomes($argv[1]); $b = outcomes($argv[2]);
printf("base %d tests, head %d tests\n", count($a), count($b));
foreach ($b as $n => $r) { if (!isset($a[$n])) echo "NEW  $r  $n\n"; elseif ($a[$n] !== $r) echo "DIFF {$a[$n]} -> $r  $n\n"; }
foreach ($a as $n => $r) if (!isset($b[$n])) echo "GONE $r  $n\n";
$cnt = fn($o) => array_count_values($o); echo 'base ', json_encode($cnt($a)), "\nhead ", json_encode($cnt($b)), "\n";
