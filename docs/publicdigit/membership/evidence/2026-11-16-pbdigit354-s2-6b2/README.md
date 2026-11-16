# PBDIGIT-354 S2-6b-2 evidence (2026-11-16)

| File | What | Result |
|---|---|---|
| `01-domain-red.txt` | `HeldExclusionTest` (then `HeldGovernanceExclusionTest`) before the kernel method | RED: 5 errors + 1 failure (method missing); the ordinary-End D-205 regression test passes before and after |
| `02-domain-green-ledger-303.txt` | the ledger domain folder | **GREEN: 303** |
| `03-domain-whole-folder-legacy-errors.txt` | the whole Membership domain folder | 27 errors, **all in legacy Committee / Fee / Member tests** (tenant-id type and format), untouched by this change; **pre-existing by inspection, no baseline run** |
| `04-execution-red-behavioural.txt` | `PostgresHeldExclusionExecutionTest` with a do-nothing executor | **RED, behavioural: 5 failures**; the cancellation test passes (correctly) |
| `05-execution-green.txt` | after the executor | **GREEN: 6** |
| `06-race-green.txt` | `PostgresHeldExclusionRaceTest` (real forked processes) | **GREEN: 5.** Written after the executor: **no RED run**; see 07 |
| `07-mutant-m1-killed.txt` | mutant M1: the executor ignores a lost claim | **killed by 2 race tests** (cancellation in flight; released together) |
| `08-guard-g3-red.txt` / `09-guard-g3-green.txt` | guard G3 extended to the new executor and composite | RED 1 → GREEN 3 |
| `10-architecture-vocabulary-findings.txt` | architecture suite after the first implementation | 6 failures: the 4 known Election ones **+ 2 real findings** ("Governance" vocabulary in the kernel and the adapter folder) |
| `11-architecture-after-rename.txt` | after renaming (`decideHeldExclusionEnd`, `HeldExclusionExecutor`; one message) | 369, **4 failures = the known Election ones (PBDIGIT-358); not passes** |
| `12-database-free.txt` | database-free set | **OK: 1229** |
| `13-cluster.txt` | full isolated cluster | **OK: 611** |
| `14-held-postgres-24.txt` | `PostgresHeldExclusion*` + `PostgresPushedPartTest`, including the crash/retry test | **OK: 24** (the crash/retry test is a characterisation test of existing transaction behaviour: no RED run) |

**Corrected during the step:** a planned test expected D-240 to refuse an exclusion before a pending LATER resignation. D-240 refuses only an End on or after the resignation's date, so the test now asserts the real rule (the exclusion takes effect; the declaration is superseded).
