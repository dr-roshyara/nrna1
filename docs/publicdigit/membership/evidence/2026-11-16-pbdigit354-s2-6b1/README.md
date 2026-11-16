# PBDIGIT-354 S2-6b-1 evidence (2026-11-16)

| File | What | Result |
|---|---|---|
| `01-unit-red-structural.txt` | use-case tests before any production change | RED, **structural**: the port interface missing (35 errors) |
| `02-unit-red-behavioural.txt` | after adding the bare types only (no behaviour) | **RED, behavioural: the 8 new tests error** (the interim `PushedPartNotYetSupported` thrown) |
| `03-unit-green.txt` | use case and parser | **GREEN: 56** |
| `04-postgres-red.txt` | `PostgresPushedPartTest` before the adapter and migrations | RED, structural (the adapter class missing; 12 errors) |
| `05-postgres-defect-found.txt` | first PostgreSQL run after the adapter and migrations | **1 error: a real defect.** `PostgresPushReceiptStore::FINAL` lacked `cancelled`; the in-memory double could not show it |
| `06-postgres-green.txt` | after the fix | **GREEN: 12** |
| `07-cluster-interim-test-superseded.txt` | full isolated cluster | 1 failure: `MembershipPushThroughRelayTest` asserted the S2-6a **interim** deferral of future parts, now replaced by D-246 / D-270. The test was rewritten into two (unidentifiable part still retried; future part held through the relay) |
| `08-cluster-green.txt` | full isolated cluster | **GREEN: 600** |
| `09-database-free.txt` | database-free regression set | **OK: 1222** |
| `10-architecture.txt` | architecture suite | 369, **4 failures = the known Election ones (PBDIGIT-358), unchanged; not passes** |

**Not done in this step:** no mutation run; no concurrency test (the race needs the S2-6b-2 executor: planned there).
