# PBDIGIT-429 (B0) — main-tree verification after the merge (D-456)
- Merge `9229c4afd` (--no-ff of `b86e8bdd8`, built in a temporary detached worktree WITHOUT the guide-46 row in `developer_guide/membership/00_index.md`, then fast-forwarded; the other session's uncommitted guide-44 row there untouched). The three B0 files are identical to the accepted head (`git diff b86e8bdd8 HEAD -- <files>` empty).
- `tests/Architecture/MembershipLedgerIsolationTest.php` (T-6), main tree: OK (2 tests).
- Full isolated PostgreSQL suite (`args.txt`, `run.txt`, `suite.txt`): 815 tests (809 + B0's 6), 15 failures — **identical to the run before the merge** (`comparison.txt`); all six B0 tests pass; no test skipped among them.
- Membership-side contribution to A-9 only; A-9 is not satisfied (B-2, D-456 (1)).
