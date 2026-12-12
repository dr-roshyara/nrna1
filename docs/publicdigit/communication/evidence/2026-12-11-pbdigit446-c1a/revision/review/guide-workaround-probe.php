<?php
require $argv[1] . '/vendor/autoload.php';
require $argv[1] . '/tests/Architecture/Support/CommunicationDependencyScan.php';
$path = 'app/Contexts/Communication/Domain/Newsletter/Probe.php';
$wrap = fn (string $body) => "<?php\n\ndeclare(strict_types=1);\n\nnamespace App\\Contexts\\Communication\\Domain\\Newsletter;\n\nfinal class Probe\n{\n    private string \$first = 'a';\n    public function m(array \$more, int \$n, object \$o): string\n    {\n$body\n    }\n}\n";
$cases = [
  'I1 inline (expected refused)' => "        return implode(' ', [\$this->first, 'von Neumann']);",
  'I1 local variable (expected allowed)' => "        \$parts = [\$this->first, 'von Neumann'];\n        return implode(' ', \$parts);",
  'I2 inline (expected refused)' => "        \$o->run(['Draft', ...\$more]);\n        return '';",
  'I2 local variable (expected allowed)' => "        \$xs = ['Draft', ...\$more];\n        \$o->run(\$xs);\n        return '';",
];
$cls = new ReflectionClass(Tests\Architecture\Support\CommunicationDependencyScan::class);
foreach ($cases as $name => $body) {
    $scan = $cls->newInstance();
    $v = $scan->scanSource($path, $wrap($body));
    echo str_pad($name, 40), ' => ', $v === [] ? 'ALLOWED' : 'REFUSED: ' . substr(implode(' | ', $v), 0, 120), "\n";
}
