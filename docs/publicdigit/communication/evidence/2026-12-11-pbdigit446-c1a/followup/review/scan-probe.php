<?php
require $argv[1].'/vendor/autoload.php';
require_once $argv[1].'/tests/Architecture/Support/CommunicationDependencyScan.php';
$scan=new Tests\Architecture\Support\CommunicationDependencyScan($argv[1]);
$p='app/Contexts/Communication/Domain/Newsletter/Probe.php';
foreach([
 'trait parent'=>'trait T { public function init(\Traversable $i, string $c): void { parent::__construct($i, $c); } }',
 'closure parent'=>'final class P { public function f(): \Closure { return function (\Traversable $i, string $c): void { parent::__construct($i, $c); }; } }',
 'trait explicit'=>'trait T { public function init(\Traversable $i, string $c): void { \IteratorIterator::__construct($i, $c); } }',
] as $k=>$b){ $v=$scan->scanSource($p,"<?php\ndeclare(strict_types=1);\nnamespace App\\Contexts\\Communication\\Domain\\Newsletter;\n$b\n"); echo "$k: ",count($v),"\n"; }
