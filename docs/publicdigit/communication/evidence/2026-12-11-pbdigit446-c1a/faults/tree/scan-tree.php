<?php
require $argv[1] . '/vendor/autoload.php';
foreach ((new Tests\Architecture\Support\CommunicationDependencyScan())->scanTree() as $v) { echo $v, "\n"; }
