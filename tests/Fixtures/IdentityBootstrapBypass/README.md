# Planted bypasses of the bootstrap production lock (PBDIGIT-419 S-6a, review finding S6a-1)

These `*.php.fixture` files are **never loaded or autoloaded**. They are deliberate violations that
`tests/Architecture/IdentityBootstrapProductionLockTest.php` must detect, so the guard is proven to bite:

- `app/Services/RogueBootstrapIssuer.php.fixture`: calls the bootstrap store directly, skipping the lock (B1);
- `app/Providers/RogueBootstrapProvider.php.fixture`: binds the lock port a second time to a permissive lock (B2, B3), and binds the store a second time (B4).
