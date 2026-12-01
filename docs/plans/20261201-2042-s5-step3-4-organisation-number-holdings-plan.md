# S-5 Step 3.4: Organisation member-number holdings, implementation plan

**APPROVED as written (D-465, 2026-12-01).** Class in the Application layer. Implementation test-first authorised; Step 3.5 and plan Steps 4–9 not authorised.

**Story:** PBDIGIT-433 · **Authority:** D-464 (Step 3.4 authorised, plan first) · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §5.1 rules 6–7, Q-S5-9 (b) · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, at `1b8601344`).

Engineering briefing: 5ddae63eec8d4e34af8223a0e085ad9b (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/PersonRecordNumberHoldings.php --task "S-5 Step 3.4: Organisation member-number holdings from Organisation's own person records")

**EKS contribution record (copied unedited, EKS-117):**
> - **Contribution:** refusal `5ddae63eec8d4e34af8223a0e085ad9b` at repository commit `0ff6578c0e4036cff38fb71b726a8716c241c06b`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**How it shapes this plan:** nothing was supplied, so nothing is invented. Every rule below cites the parent plan, a decision or the existing code.

**Risk tier: R2** (`npm run engineering-path:classify`, 2026-12-01).
- **R2:** `app/Contexts/Organisation/Application/Import/PersonRecordNumberHoldings.php` and `…/Application/Import/Ports/ImportLock.php` (domain or application layer).
- **R1:** `…/Infrastructure/Import/PostgresSessionImportLock.php` and `…/Infrastructure/OrganisationServiceProvider.php`.

## 1. The contract (already fixed; nothing new is decided)
| Source | What it fixes |
|---|---|
| Port `Application/Import/Ports/NumberHoldings::of(TenantId, RegisterPackage): array<string, NumberHolding>` (Step 3.1) | number → `OwnRecord` \| `OtherRecord`; **absent = held by nobody**; **a failure propagates, never "held by nobody"** |
| `Domain/Import/NumberHolding` | `OwnRecord` = the person record **created from THIS (package, row)**, i.e. its S-3 import origin |
| Parent plan §5.1 rule 6 / Q-S5-9 (b) | held by a record **not** created from this (P, row) → Held `number-already-held` |
| Parent plan §5.1 rule 7 | held by the record created from this (P, row) → Importable (own record, a re-validation after an earlier run) |
| D-392, D-413, S-3 | member numbers are Organisation's; **one record per number for all time**; source = Organisation's own `PersonRecordRepository::findByMemberNumber` (routed, organisation's own database) |
| `RegisterValidation` | keys are the **raw member-number string as submitted**, used only when `MemberNumber::fromString` accepts it (no normalisation; `MemberNumber` does not normalise) |

## 2. Design
- **One class, `Application/Import/PersonRecordNumberHoldings implements NumberHoldings`.** It composes Organisation's own S-3 port `PersonRecordRepository`, both inside Organisation.
  - It is pure PHP: no framework, no SQL, no new persistence.
  - It lives in Application because it is composition only. Infrastructure would add an adapter that merely delegates to another port.
  - **This file is not in parent-plan §10's list; it is disclosed here as an addition.**
- **For each DISTINCT valid number in the package:**
  - `findByMemberNumber(O, MemberNumber::fromString(raw))`;
  - null → absent (held by nobody);
  - the record's `importOrigin()` equals `(P, r)` for a row `r` of P that carries that number → `OwnRecord`;
  - anything else (another package, another row of P, no origin) → `OtherRecord`.
- **Invalid or empty numbers are not looked up.** Validation holds them under rule 2, so they never reach rule 6.
- **Fail closed:**
  - `PersonStoreUnavailable` (unreachable store, or a stored record S-3 cannot read) **propagates**;
  - `NotTheRoutedOrganisation` propagates;
  - S-3 returning a record that does **not** carry the queried number raises **`PersonRecordIntegrityFailure`** (S-3's existing exception; plan §6.2 lists it as run-failing). It is never mapped to a holding.
- **Binding:** `NumberHoldings → PersonRecordNumberHoldings` in `OrganisationServiceProvider`. Bindings only; no production caller (D-455).
- **No access to Membership or Identity persistence.** The only dependency is Organisation's own `PersonRecordRepository` port. An architecture-style unit test pins the class's imports.

## 3. Test matrix (RED first)
| # | Test | Level |
|---|---|---|
| T1 | no valid numbers in the package → `[]`, no lookup | unit (fake S-3 port) |
| T2 | number held by nobody → absent | unit |
| T3 | held by the record created from (P, the same row) → `OwnRecord` | unit + PostgreSQL |
| T4 | held by a record from (P, another row) → `OtherRecord` | unit |
| T5 | held by a record from another package → `OtherRecord` | unit + PostgreSQL |
| T6 | held by a record with no import origin → `OtherRecord` | unit |
| T7 | invalid or empty numbers are never looked up | unit |
| T8 | a duplicated number is looked up once | unit |
| T9 | `PersonStoreUnavailable` propagates (never "held by nobody") | unit + PostgreSQL (unreachable store) |
| T10 | S-3 returns a record not carrying the number → `PersonRecordIntegrityFailure` | unit |
| T11 | keys are the raw submitted strings, including a numeric-looking number such as `"0042"` | unit |
| T12 | organisation isolation: B's record holding the same number is invisible to A; calling for B while routed to A → `NotTheRoutedOrganisation` | PostgreSQL |
| T13 | end to end: `SubmitRegisterPackageHandler` with the real routed holdings: number held by another record → Held `number-already-held`; own record → Importable | PostgreSQL |
| T14 | the class imports only Organisation types and the shared `TenantId` (no Membership, Identity or Illuminate) | unit (source scan) |

**Planted faults (each reverted):**
- H1: own-record recognition ignores the row;
- H2: a store failure is swallowed as "nobody";
- H3: the integrity check is removed;
- H4: invalid numbers are looked up;
- H5: the origin's package is ignored.

## 4. Step 3.3 carry-over (D-464), as a SEPARATE commit labelled as the 3.3 carry-over
- **S5S3G-1:** the `ImportLock` port and `PostgresSessionImportLock` docblocks state the rule: a protected operation leaves only its own proven transaction open and never manages transactions; only the proven transaction is committed.
- **S5S3G-2:** the guide 09 snippet shows the capture (`pid`, `txid_current()` with the proof) and the pre-COMMIT identity check.
- **S5S3G-3:** a PostgreSQL test: an operation that writes and then commits by itself is refused (`LogicException`), **and its committed row stays committed** (the documented limit). The reconnect test also asserts `transactionLevel() === 0` after the refusal. These pin existing behaviour, so they are expected GREEN at once (disclosed; no fabricated RED).

## 5. Verification
- Focused unit and PostgreSQL tests.
- The Import and Organisation PostgreSQL directories.
- Organisation unit tests.
- Architecture (with the 08006 errors classified).
- One full default PostgreSQL run, with failures compared by name to evidence 12 §8, and S5S3-13 recorded if it occurs.

**Evidence 14, guide 10.**

## 6. Out of scope (stop conditions apply)
- Step 3.5, attestation reads (C-1, GB-4), pre-checks, intents, execution, the report.
- Any change to the validation rules, the package or snapshot contract, or S-3.
- Membership and Identity persistence.
- A production entry point; merge; push.

## 7. Open questions for the Principal
**None blocking.** The contract is fully fixed by the parent plan, D-392, D-413 and the existing ports.

**One choice to confirm:** the class lives in **Application** (pure composition of Organisation's own ports), not Infrastructure.

## Progress
- [x] Phase A, the Step 3.3 carry-over: `53a666a8c`
- [x] Phase B, the holdings: `e9757402b`
  - RED first; T1–T14 green; faults H1–H5 caught
  - regression: Organisation unit 424; Organisation PostgreSQL 144; Architecture 0 failures; full suite 815 with the 15 baseline names, 0 errors
  - evidence 14, guide 10
- [x] Independent review ACCEPT WITH CONDITIONS (`99973100d`); accepted with C1 (D-466)
- [x] C1 fixed `3a8d6aa11` (integer-key docs, end-to-end test, fault K1; evidence 15)
- [x] The Principal confirmed C1; Step 3.4 closed (D-467); Step 3 accepted as a whole (D-469)
