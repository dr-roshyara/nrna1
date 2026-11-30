# PBDIGIT-439: S-5: refuse NUL characters in register package rows at the Domain boundary

**Status:** `OPEN — recorded only, not authorised` · created 2026-11-30 by Session A · **Context:** Organisation (S-5 import, PBDIGIT-433) · **Found by:** S-5 Step 3.2, first GREEN run (evidence 10) · **Decided as a deferred follow-up:** D-460 F2.

## Observation (verified on the isolated harness)
- **What happened:** a row value containing a NUL character (for example `"Ada\0Example"`) is valid UTF-8, so `PackageRow` accepts it, and `RegisterPackage` accepts it too.
- **Why it matters:** PostgreSQL `text` cannot hold NUL. Before Step 3.2's guard, saving such a value **succeeded**, because libpq passes text parameters NUL-terminated.
- **Today:** `PostgresImportStore` refuses the value before writing, as an `ImportStoreIntegrityFailure` ("cannot be stored faithfully"). The submitter therefore gets an exception, not a submission refusal.

## Next step (when authorised)
Test-first, in the Domain:
- `PackageRow` refuses a NUL in any field, so the submission answers `package-refused`.
- The fingerprint and row-validation contract stays unchanged.
- The store's guard stays as defence in depth.

**Traceability:** D-460 F2 · PBDIGIT-433 · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/10-step3-2-organisation-import-store.md`.
