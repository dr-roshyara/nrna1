<?php
// RED-0 (plan §7 (0), C1P-3): the C-1a matrix sources through the CURRENT C-0 guard logic
// (CommunicationBoundaryTest::forbiddenIn for every file; ::otherContextsIn for .php files outside Infrastructure).
$w = $argv[1];
require $w . '/vendor/autoload.php';
require $w . '/tests/Architecture/CommunicationBoundaryTest.php';
require $w . '/tests/Architecture/Support/CommunicationDependencyScan.php';
require $w . '/tests/Architecture/CommunicationDependencyScanTest.php';
use Tests\Architecture\CommunicationBoundaryTest as C0;
use Tests\Architecture\CommunicationDependencyScanTest as M;
$c0 = static function (string $path, string $source): array {
    $hits = C0::forbiddenIn($source);
    if (str_ends_with($path, '.php') && !str_starts_with($path, C0::ROOT . '/Infrastructure/')) {
        foreach (C0::otherContextsIn($source) as $c) { $hits[] = "other context $c"; }
    }
    return $hits;
};
$extra = [
  '§6 N3 whitespace (context)' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Contexts \\{Membership\\X};\n"],
  '§6 N3 whitespace (models)' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Models \\{User};\n"],
  '§6 N4 comment inside use' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse /* x */ App\\Models;\n\$u = Models\\User::find(1);\n"],
  '§6 N5 lower-case namespace import' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Http\\controllers;\n"],
  '§6 nonexistent namespace import' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\NowhereC1a\\Deeper;\n"],
  '§6 N13 unqualified in App\\Models' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\n\nnamespace App\\Models;\n\n\$u = new User();\n"],
  '§6 N14 App\\Traits' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Traits\\EnsuresVoterMembership;\n"],
  '§6 N14 App\\Observers' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Observers\\UserOrganisationObserver;\n"],
  '§6 N14 App\\Console\\Commands' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nuse App\\Console\\Commands\\ActivateElectionCommand;\n"],
  '§6 N16 unparseable' => ['app/Contexts/Communication/Infrastructure/Fixture.php', "<?php\nnamespace App\\Contexts\\Communication\\Infrastructure;\nfinal class {\n"],
];
$caught = []; $escaped = [];
foreach (['negatives', 'inventoryPositions', 'tableForms'] as $provider) {
    foreach (M::$provider() as $name => $case) {
        $hits = $c0($case[0], $case[1]);
        if ($hits === []) { $escaped[] = $name; } else { $caught[] = "$name  <=  " . implode(' | ', $hits); }
    }
}
foreach ($extra as $name => [$p, $s]) { $hits = $c0($p, $s); if ($hits === []) { $escaped[] = $name; } else { $caught[] = "$name  <=  " . implode(' | ', $hits); } }
$posFlagged = [];
foreach (M::positives() as $name => $case) { $hits = $c0($case[0], $case[1]); if ($hits !== []) { $posFlagged[] = "$name  <=  " . implode(' | ', $hits); } }
echo "C-0 guard logic at base e7eff1cae (CommunicationBoundaryTest::forbiddenIn / ::otherContextsIn)\n";
echo "negative cases: " . (count($caught) + count($escaped)) . "; caught by C-0: " . count($caught) . "; ESCAPE C-0: " . count($escaped) . "\n\n== ESCAPE C-0 ==\n" . implode("\n", $escaped) . "\n\n== caught by C-0 (rule) ==\n" . implode("\n", $caught) . "\n\n== positive cases C-0 would flag ==\n" . implode("\n", $posFlagged) . "\n";
