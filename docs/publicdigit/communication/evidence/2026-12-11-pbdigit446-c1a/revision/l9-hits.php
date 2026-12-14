<?php
// Computes the L9 hit set (plan §34.8 R2412-3 as amended by §34.9) to pin it in the test. Run: php l9-hits.php <worktree>
$root = $argv[1];
require $root . '/vendor/autoload.php';
require_once $root . '/tests/Architecture/Support/CommunicationDependencyScan.php';
use Tests\Architecture\Support\CommunicationDependencyScan as S;
$hits = [];
foreach (array_merge(get_declared_classes(), get_declared_interfaces()) as $c) {
    $r = new ReflectionClass($c);
    if (!$r->isInternal() || !in_array($r->getExtensionName(), S::APPROVED_EXTENSIONS, true)) {
        continue;
    }
    foreach ($r->getMethods() as $m) {
        foreach ($m->getParameters() as $p) {
            $t = strtolower((string) $p->getType());
            if (str_contains($t, 'callable') || str_contains($t, 'closure')) {
                $hits[$r->getName() . '::' . $m->getName() . ' (i)'] = true;
            }
            if (S::isClassNameParameter($p)) {
                $hits[$r->getName() . '::' . $m->getName() . ' (ii)'] = true;
            }
        }
        if (in_array(strtolower($m->getName()), ['unserialize', '__unserialize', '__wakeup'], true)) {
            $hits[$r->getName() . '::' . $m->getName() . ' (iii)'] = true;
        }
    }
}
$keys = array_keys($hits);
sort($keys);
echo count($keys), "\n";
foreach ($keys as $k) {
    echo $k, "\n";
}
