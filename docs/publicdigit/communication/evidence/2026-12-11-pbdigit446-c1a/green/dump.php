<?php
// prints the scan's violations for every matrix case (evidence of what each case reports)
$w = $argv[1];
require $w . '/vendor/autoload.php';
require $w . '/tests/Architecture/CommunicationBoundaryTest.php';
require $w . '/tests/Architecture/CommunicationDependencyScanTest.php';
use Tests\Architecture\CommunicationDependencyScanTest as M;
use Tests\Architecture\Support\CommunicationDependencyScan as S;
foreach (['negatives', 'positives', 'inventoryPositions', 'tableForms'] as $p) {
  echo "######## $p\n";
  foreach (M::$p() as $name => $c) {
    $v = (new S(null, $p === 'positives' ? ($c[2] ?? []) : ($c[3] ?? [])))->scanSource($c[0], $c[1]);
    echo "== $name\n"; foreach ($v as $x) echo "   $x\n";
  }
}
