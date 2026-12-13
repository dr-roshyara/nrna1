<?php
// The verdicts of a scan copy on every C-1a-g row (rows.php, generated from the test's providers).
// The copy is loaded before the autoloader, so the class under test is the copy (checked below).
// usage: php base-verdicts.php <scan-copy> <worktree> <rows.php>
require $argv[1];
require $argv[2] . '/vendor/autoload.php';
use Tests\Architecture\Support\CommunicationDependencyScan as S;

$d = 'app/Contexts/Communication/Domain/Newsletter/Fixture.php';
$php = fn (string $b) => "<?php\n\ndeclare(strict_types=1);\n\nnamespace App\\Contexts\\Communication\\Domain\\Newsletter;\n\n$b\n";
echo 'scan: ', (new ReflectionClass(S::class))->getFileName() === realpath($argv[1]) ? 'the given copy' : 'NOT the given copy', "\n";
$zero = 0;
foreach (require $argv[3] as $id => $row) {
    $v = (new S())->scanSource($d, $php($row['body']));
    $zero += $v === [] ? 1 : 0;
    echo str_pad(explode(' ', $id)[0], 8), $v === [] ? 'allowed (0)' : 'refused: ' . implode(' | ', array_map(static fn ($x) => substr($x, strlen($d) + 2), $v)), "\n";
}
echo "\nrows with 0 findings: $zero\n";
