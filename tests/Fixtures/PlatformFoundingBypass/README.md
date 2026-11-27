# Planted bypasses of the founding step 6 production lock (PBDIGIT-419 S-6c-1)

`*.php.fixture` files are **never loaded or autoloaded**. They are deliberate violations that
`tests/Architecture/PlatformFoundingStep6LockTest.php` must detect: a second binding and construction of the
development code delivery and of the synthetic-pilot gate, and permissive implementations of both ports.
