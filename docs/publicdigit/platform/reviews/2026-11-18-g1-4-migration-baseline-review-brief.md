# G1-4: what you are signing when you sign the migration baseline (review brief, 2026-11-18)

**Outcome (2026-11-18): the Human Arb Chief chose Option B (D-288).** The control is accepted; the baseline is **not signed**. The migration-by-migration review is `2026-11-18-g1-4-new-model-migration-readiness-review.md`; its classification is superseded by `2026-11-18-g1-4-architecture-based-migration-readiness-review.md` (architecture-based, all 267 entries).

**For:** the Human Arb Chief. **By:** Claude (Session A). **This brief decides nothing.** Only you can sign (D-251, D-252). Session A has never held, generated or seen a secret key.
**Control:** PBDIGIT-359; design D-251 … D-256; developer guide `developer_guide/platform/14_…`; administrator notes `developer_guide/platform/90_administrator_notes.md` §PBDIGIT-359.

## 1. In plain language

PublicDigit now has a lock on production database changes.
- On a production database, a migration runs only if it is listed in a manifest that **you** have signed.
- Its file content must also match the checksum you signed.

Today nothing is signed, so production is locked for every migration.

**Signing the baseline means:** "every migration file that exists today may be run on production databases."

**Signing does not run anything.** Running is a separate, later deployment act.

## 2. Fresh verification (2026-11-18)

| Suite | Result | Evidence |
|---|---|---|
| unit (policy, manifest, signatures, classifier, builder) | **OK, 65 tests** | `docs/publicdigit/platform/evidence/2026-11-18-pbdigit359-reverify/` |
| wiring and operator commands | **OK, 9 tests** | same |
| PostgreSQL proofs (central and organisation paths; refusals change nothing) | **OK, 17 tests** | same |

The 20-mutant run was not repeated; its evidence is from 2026-11-16.

## 3. The draft

`database/migration-approvals/manifest.json` was written by `php artisan platform:migrations:manifest --ref="D-254 baseline" --by="Human Arb Chief" --at=2026-11-18`.
- It is **unsigned**.
- File SHA-256: `a50a49247da2774171b099d64be35d8bd6c2d45b8f83dc56f1e5ff784151b44f`.
- `platform:migrations:check` correctly refuses it today: `[MA-SIGNATURE] no valid public verification key is deployed`.

| | Entries |
|---|---|
| **Total** | **267** (central 254, organisation databases 13) |
| Legacy, before November 2026 | 225 |
| **New model, November 2026** | **42** |

The 42 new-model migrations are:
- Reference Geography `refgeo_*`;
- Membership ledger S1 and S2;
- Identity minimal persons, references and claims;
- Organisation identity;
- Platform operations and execution records.

**32 of them** name the approval control, or "until the Principal approves", as their release gate in a comment.

**The `at` field says 2026-11-18.** If you sign on another day, redraft with that date first (the command keeps the entries otherwise).

## 4. What you should check before signing

1. **You accept all 42 new-model migrations for production.** They were each reviewed and tested in their own stories, and the Membership ones are covered by D-287. But **signing is a separate approval**: e.g. Identity 610000 … 630000 and the Organisation identity migrations have no production acceptance of their own that I located.
2. **Legacy migrations.** Signing them recognises the schema that already exists. **I did not verify which of them are already applied on any production database**: I have no production access, by design.
3. **No migration file will change before you sign.** If one does, its hash changes and the draft must be redone.

## 5. Your options

| Option | Meaning | Consequence |
|---|---|---|
| **A: sign all 267 and accept PBDIGIT-359** | the baseline as drafted | production migrations become *possible*; each deployment is still your act |
| **B: accept the control, but sign later** | after you have reviewed section 4 item 1 | production stays locked; nothing breaks |
| **C: ask for changes first** | name the migrations you do not want approved | the design requires every file to be covered (`check`), so **excluding a migration means removing or postponing the file**, a code decision of its own |

**Recommendation (not a decision): B now, A after you confirm item 1.** The control itself is proven. The real question is whether all 42 new-model migrations should be production-approved together.

## 6. How to sign (your machine only)

1. `php artisan platform:migrations:keygen --out=<absolute path outside the repository>`. Keep the secret key offline.
2. Put the printed `MIGRATION_APPROVAL_PUBLIC_KEY=…` into each server's environment, not into Git.
3. Review `database/migration-approvals/manifest.json`.
4. `php artisan platform:migrations:sign --key=<secret key file>`. This writes `manifest.json.sig`.
5. Commit `manifest.json` and `manifest.json.sig`.
6. With the public key set: `php artisan platform:migrations:check`.
7. Mark the protected databases (administrator notes §3).

**Never** paste the secret key into a chat, a ticket or the repository.

**Traceability:** G1-4 (decision brief R1) · PBDIGIT-359 · D-251 … D-256 · Principal Decision Pack R1 §3 D.
