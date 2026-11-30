# 10 — Main-tree verification after the merge (D-454)
- Merge: `555742730` (--no-ff of `e67978498` into election-flow-updated). `git diff e67978498 555742730 -- app tests`: empty — the merged code is the accepted code.
- Code hash at main-tree HEAD (all tracked app/ and tests/ files, which now also include later commits of other sessions if any touched them): 5115b85e72ad095f; the accepted branch hash was 9c4d4140dce6a17f — identical app/ and tests/ at the merge commit (diff above).
- Unit: Organisation OK (162); Governance 809 with the 13 known legacy GeoUnit errors; Identity OK (41); Platform OK (202).
- Architecture (main tree): 481 tests, **only PBDIGIT-358's 4 known failures** (ElectionLifecycleStateConsistencyTest, ElectionStateMachineConsistencyTest, ConstitutionalBoundaryTest, Phase_C25_SovereigntyLeakagePreventionTest).
- PostgreSQL, isolated harness, main tree:
  - 10b `tests/Feature/Contexts/Organisation`: **65 tests OK**, 0 skipped.
  - 10c full default suite: 809 tests, **the same 15 failures as the base commit 8353092e1** (JUnit comparison: identical failing set, no new tests) — pre-existing, PBDIGIT-432.
