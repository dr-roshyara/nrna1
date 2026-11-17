# PBDIGIT-354 S2-6c-1 evidence: grouped renewals (2026-11-17)

| File | What | Result |
|---|---|---|
| `01-baseline-27-legacy-errors-at-parent.txt` | the Membership domain folder at `292947c0e~1`, run in a temporary worktree (removed afterwards) | **27 errors, identical list** to S2-6b-2's run: **proven pre-existing** (legacy Committee / Fee / Member tests) |
| `02-parser-red.txt` / `03-parser-green.txt` | anti-corruption layer reading items and group | **behavioural RED 10** → GREEN 66 |
| `04-application-red-behavioural.txt` / `05-application-green.txt` | use case (bare types present, renewal still unsupported) | **behavioural RED 9** → GREEN 74 |
| `06-postgres-red-structural.txt` | `PostgresGroupedRenewalTest` before the adapter | RED, **structural** (adapter missing) |
| `07-postgres-green.txt` | grouped renewal + pushed-part + held-exclusion PostgreSQL tests | **GREEN 31** (after one return-type fix of my own) |
| `08-size-500-measured.txt` / `09-size-200-measured.txt` | size-bound measurement | 500 items **3.88 s** (bound rejected); **200 items 0.98 s** (chosen; 2 s budget) |
| `10-race-green.txt` | `PostgresGroupedRenewalRaceTest` (forked processes) | GREEN 3 × 4 rounds. **Written after the implementation: no RED run**; see 11, 12 |
| `11-mutant-no-marker-killed.txt` | mutant: no group marker | **killed by 4 tests** (including the two-parts race) |
| `12-mutant-skip-failed-member-killed.txt` | mutant: a failed member is skipped and the rest commits | **killed by 2 tests** (including the single-vs-group race) |
| `13-cluster.txt` | full isolated cluster | **OK 623** |
| `14-database-free.txt` | database-free set | **OK 1247** |
| `15-architecture.txt` | architecture suite | 369, **4 failures = the known Election ones (PBDIGIT-358); not passes** |
