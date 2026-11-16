# PBDIGIT-354 S2-6a evidence: applying pushed Governance parts (2026-11-16)

**Status: implemented and tested in development. Not Principal-accepted, not production-authorised.** No producer exists before Governance S3. The migrations need PBDIGIT-359's signed approval.

| File | What | Result |
|---|---|---|
| `01-full-cluster-583.txt` | full isolated cluster (pinned `postgres:15@sha256:7da5d534…`) on the final code | **OK, 583** (571 + 8 + 4) |
| `02-postgres-pushed-part-8.txt` | `PostgresPushedPartTest`: the use case on real storage | **OK, 8** |
| `03-relay-end-to-end-4.txt` | `MembershipPushThroughRelayTest`: organisation outbox → relay job → worker → listener | **OK, 4** (a first run failed on a test defect: the outbox helper counted C1 rows; fixed in the test) |
| `04-mutation-run.txt`, `mutation-check-s26a.php` | 15 copy-load mutants over the use case and parser | **14 killed; S09 argued equivalent** |

## Not in files (from the session)

**Unit tests and RED runs:**
- **Use-case unit tests:** RED observed first (18 errors), then GREEN.
  - The ambiguity test (Q-18): RED observed (fatal: the double no longer matched the port).
  - **`reject()` tests: written first, but no RED run recorded.**
  - The S02 test (a final refusal stands after the ledger changed) was **added because mutant S02 survived**; it now kills it.
- **Parser:** RED observed (19 errors), then GREEN.

**PostgreSQL and wiring:**
- **`PostgresPushedPartTest`:** written before the adapters, **but no RED run recorded.**
- **Relay wiring** (provider, hydrator, listener): **written before its end-to-end test ran**; that test confirms, it was not RED first.

**Regression suites:**
- **Database-free set:** **1206 OK.**
- **Architecture suite:** 369 tests, **4 failures: the known Election ones (PBDIGIT-358), unchanged; not passes.**
  - **Guard findings fixed in code, not in guards:**
    - `use RuntimeException` in the application layer (now `\RuntimeException` inline);
    - `now (` in a message;
    - the key prefix `governance-part:` → `pushed-part:`;
    - Governance vocabulary in the ledger adapter folder, so the translation code moved to `Infrastructure/Adapters/Governance/`.
  - **Guard lists extended by convention:**
    - `MembershipLedgerIsolationTest` allowlists the new central migration (as every central Membership migration);
    - `OrganisationMigrationsTest` parity now covers `org_membership_push_receipts`;
    - `AuthorityContractTest` and `InterimRoleAuthorityTest` know the two D-208 acts.

## Mutation classification

- **S04: KILLED+ERRORS.** With any evaluation applicable, the kernel's own `AuthorityBasis` invariant ("An authorisation names how the competence was established") refuses. A real guard firing, plus assertion failures in the dedicated tests.
- **S09: SURVIVED, equivalent.** A final outcome other than `applied` never names a member (`PushOutcome::inapplicable` sets none; the table CHECK forbids one).
