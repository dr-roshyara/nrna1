<?php
spl_autoload_register(function ($n) { echo "AUTOLOAD asked for: $n\n"; });
abstract class B { public function __construct() {} }
final class D extends B { public function f(): \Closure { return fn (\Traversable $i, string $c) => parent::__construct($i, $c); } }
class O2 extends \IteratorIterator { public function __construct(\Traversable $i, string $c) { (\Closure::bind((new D)->f(), $this, static::class))($i, $c); } }
try { new O2(new ArrayObject([]), 'Arrow\Runtime\Name'); } catch (\Throwable $e) { echo get_class($e), "\n"; }
