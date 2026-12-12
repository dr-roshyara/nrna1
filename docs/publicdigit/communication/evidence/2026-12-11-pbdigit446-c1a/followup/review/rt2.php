<?php
spl_autoload_register(function ($n) { echo "AUTOLOAD asked for: $n\n"; });
echo "start\n";
try { new \IteratorIterator(new ArrayIterator([]), 'Direct\Name'); echo "direct ok\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { new \IteratorIterator(new ArrayObject([]), 'Direct\Name2'); echo "agg ok\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
trait T { public function init(\Traversable $i, string $c): void { parent::__construct($i, $c); } }
class O extends \IteratorIterator { use T; public function __construct(\Traversable $i, string $c) { $this->init($i, $c); } }
try { new O(new ArrayObject([]), 'Trait\Runtime\Name'); echo "trait ok\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
final class D { public function f(): \Closure { return function (\Traversable $i, string $c): void { parent::__construct($i, $c); }; } }
class O2 extends \IteratorIterator { public function __construct(\Traversable $i, string $c) { (\Closure::bind((new D)->f(), $this, static::class))($i, $c); } }
try { new O2(new ArrayObject([]), 'Closure\Runtime\Name'); echo "closure ok\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
echo "end\n";
