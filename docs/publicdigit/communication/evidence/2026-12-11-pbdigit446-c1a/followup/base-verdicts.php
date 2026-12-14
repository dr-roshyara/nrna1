<?php
// The verdicts of the base scan (git show 163d1779b:tests/Architecture/Support/CommunicationDependencyScan.php, loaded
// before the autoloader, repositoryRoot() pointed at the worktree) on every C-1a-f row that a plain scanSource can show.
// usage: php base-verdicts.php <base-scan-copy> <worktree> <rows.php>
require $argv[1];
require $argv[2] . '/vendor/autoload.php';
use Tests\Architecture\Support\CommunicationDependencyScan as S;

$d = 'app/Contexts/Communication/Domain/Newsletter/Fixture.php';
$php = fn (string $b) => "<?php\n\ndeclare(strict_types=1);\n\nnamespace App\\Contexts\\Communication\\Domain\\Newsletter;\n\n$b\n";
echo "scan: ", (new ReflectionClass(S::class))->getFileName() === $argv[1] ? 'the base copy' : 'NOT the base copy', "\n";
foreach (require $argv[3] as $id => $b) {
    $v = (new S())->scanSource($d, $php($b));
    echo str_pad($id, 34), $v === [] ? 'allowed (0)' : 'refused: ' . implode(' | ', array_map(static fn ($x) => substr($x, strlen($d) + 2), $v)), "\n";
}
