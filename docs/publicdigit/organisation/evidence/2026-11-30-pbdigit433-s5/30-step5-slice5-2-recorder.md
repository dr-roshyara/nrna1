# 30: Step 5, slice 5.2 — the recorder adapter over Membership's S-4

## Scope and authority
- **D-494** (the Principal, 2026-12-03): **slice 5.2 ONLY** authorised, test-first within plan Rev 1.4.1 §H. §C.4 is read as `fingerprintOf(TenantId, RowIntent)`, because S-4's fingerprint hashes `tenantId`. R51-9 (the form of E) is handled at 5.3 only.
- **D-495** (the Principal, 2026-12-03): a stop condition met during the slice (§D below). The R5 guard `MembershipLedgerIsolationTest` admits exactly the adapter file. This is a disclosed §H extension.
- **Built:** the port `AttestedMembershipRecorder`, its answer `RecorderAnswer`, the adapter `MembershipAttestedMembershipRecorder`, the provider binding, tests and the architecture edits.
- **Not built (not authorised):** the executor and mapping tables (5.3), 5.4–5.6. No merge, push or production use.
- **Baseline:** worktree `organisation/s5-thin-import-coordinator` at `ec1c95e56` (slice 5.1 closed, D-493), clean.
- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19. Synthetic data only.
- **EKS:** briefing `50f4be43178d4d0797ef74b1ef976a4e` REFUSED (`MISSING_PACKAGE`, no package for `organisation`). It is recorded in the plan; no EKS input was used.

## A. Files (full SHA-256)
| File | Kind | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/Ports/AttestedMembershipRecorder.php` | new (§H) | `e576ae03c7b36f0c754cf40ee39a1c26c89775dc816c5b713d78681e1e3da996` |
| `app/Contexts/Organisation/Application/Import/Ports/RecorderAnswer.php` | new (§H) | `8766ae49b55237489336785a8c8d345e53c30d5c163330b23158690eda384067` |
| `app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php` | new (§H) | `d30ab61ac2d613c678198d566c255b3df3431cd7afa367b799acd5bec0eae1d1` |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | edited (§H): + binding, docblock line | `5a06f9354b891aebffe3f4505a367c81cad1e3e01d552123a6f6be1482e21696` |
| `tests/Unit/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderTest.php` | new (§H; 12 tests) | `21e1ce99ef828f0ecb2e9a01332fd6e6021f7bd5b396a0eb9215600fcd957565` |
| `tests/Feature/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderPostgresTest.php` | new (§H; 6 tests) | `78245ac753a83542fd0458acfaf48ab1544db0e0f1949f756838b91768d5a3b1` |
| `tests/Architecture/baselines/published-language.json` | edited (§H; S5G-1): +5 Membership types | `0ff6e20bd3f65c3b9cfd5748bd52ca9c97b627bc7dd0f341df8f0bc9b95bb9cd` |
| `tests/Architecture/MembershipAttestedRecordingCallerTest.php` | edited (§H): admits the adapter | `ce4be2f293f16b58d25dda3ec310977d8726bfeaa7bae45522ae4af945db0780` |
| `tests/Architecture/MembershipLedgerIsolationTest.php` | edited (**D-495**, §H extension): admits the adapter file | `1eeece87a52e20c1e377678410f12b53bb9117f172c03053234cbec554268197` |
| `developer_guide/organisation/12_…md`, `00_index.md` | the slice 5.2 section and status | — |

**No Membership, Governance or Identity production file.** The five published types are an entry in a test baseline, not a Membership change.

## B. Design as built (plan §C.4; D-494)
- **The port** (Application): `fingerprintOf(TenantId, RowIntent): string` and `record(TenantId, RowIntent): RecorderAnswer`.
- **`RecorderAnswer`** (Organisation-owned): appended, a domain refusal (S-4's `RefusalReason->value`), or an application refusal (`ApplicationRefusal->value`) with the authority's own reason unchanged. Strings are refused when blank or padded. It decides nothing; the mapping tables are slice 5.3's.
- **The adapter** (Infrastructure), over published language only:
  - `command()` builds `RecordAttestedMembership` byte for byte from the intent. `initialTermUnlimited()` is always false and `note()` always null.
  - Days are converted as `GovernanceDays::dayOf(date) − GovernanceDays::dayOf(1970, 1, 1)` (D-412; no literal offset, so `GovernanceDayConversionGuardTest` passes). The reference date goes through `IsoDate` first.
  - `fingerprintOf` is S-4's own `fingerprint()` of that command for the given organisation.
  - `record` resolves the S-4 handler **from the container at each call**: the routed ledger, and Governance's real C-2 via Membership's own contextual binding. The call is never wrapped in a transaction and **nothing is caught**.
  - `answerFrom` translates the outcome: appended → appended; domain → domain string; application → application string plus authority reason. Neither case → `LogicException` (fail closed; not constructible today).
- **Fingerprint parity:** S-4 excludes the idempotency key from its fingerprint, so the adapter's fingerprint does too. This is pinned in the tests.

## C. RED → GREEN
- **Unit RED:** 12 tests. 11 failed only with "Class … not found". The 12th failed on my own wrong pin of `RefusalReason`'s count (50; the real count is 49, my earlier grep had included comment lines). That was a test defect, corrected to 49 before GREEN, and is not counted as RED.
- **Unit GREEN:** `OK (12 tests, 180 assertions)`. `RefusalReason` 49 cases and `ApplicationRefusal` 9 cases are pinned, each string carried unchanged.
- **PostgreSQL RED** (`pg-red`): `Tests: 6, Errors: 5, Failures: 1`, every one for the right reason: `AttestedMembershipRecorder` not instantiable. The fixture (organ through Governance's command, seeded part confirmed through C-1) ran.
- **PostgreSQL GREEN at the first run:** `Tests: 6, Assertions: 29`. **The S5G-4 stop condition did not occur:** the harness holds the routed Membership ledger with the real C-2. The six cases:
  1. the port resolves to the adapter;
  2. appended; the identical resend returns the original append (S5R-12); the same facts under another key → `membership_already_recorded`;
  3. the same key with another command → `idempotency_key_conflict` (S-4 compares the adapter's fingerprint);
  4. a recording date before the part is in effect → `not_authorised` + `part-not-yet-in-effect`;
  5. another organisation than the routed one → `NotTheRoutedOrganisation` propagates;
  6. a call inside a transaction → Governance's `LogicException` propagates.

## D. The stop condition met (D-495)
- **First Architecture run after the §H edits:** 2 failures.
  - `MembershipAttestedRecordingCallerTest`: my edit had not been applied, because the file had not been read first (a tool slip). It was applied afterwards.
  - **`MembershipLedgerIsolationTest`** (R5, PBDIGIT-271): it forbids any code outside Membership from naming `Membership\Application\Organisational` or `Membership\Domain\Organisational`, where S-4's published types live. The test is not on §H. **Work stopped; the Principal decided D-495 (option A):** one exact file is admitted (the guard's convention), with its reason and the PBDIGIT-398 replacement condition written beside the entry.
- **After:** Architecture `Tests: 487, Assertions: 2902, Errors: 72, Skipped: 1`, **0 failures**. The 72 errors are all SQLSTATE 08006 (no connection): **not run, never "passed"**.

## E. Planted faults (each reverted; afterwards `sha256sum -c` of all 9 slice files OK)
| # | Fault (exact change to the adapter) | File hash with the fault | Caught by |
|---|---|---|---|
| F1 | `return RecorderAnswer::refused($application->value, $outcome->authorityReason());` → `return RecorderAnswer::refusedByDomain($application->value);` | `88e655b93e3118811fe5907ee75cbc7542e836e636b1ef0bfea99a8a93ac3f23` | unit `test_every_application_refusal_is_carried_with_the_authoritys_reason_unchanged` |
| F2 | `- GovernanceDays::dayOf(1970, 1, 1);` → `- GovernanceDays::dayOf(1970, 1, 2);` (off by one day) | `4e6f18d0a1ad4e44bbd8308d3046f1fe8d005662335435f59793e3ff34e5d10c` | 6 unit tests (the command, all 4 day cases, fingerprint parity) |
| F3 | `$this->command($organisation, $intent)->fingerprint()` → `$this->command(TenantId::fromString('00000000-0000-4000-8000-000000000000'), $intent)->fingerprint()` (the organisation left out, the D-494 gap) | `ba2f893c10f599fa062752196a5c7d2452f3c11f60f412dbe54c40e43da5ed23` | 2 unit tests (S-4 parity; changes with the organisation) |
| F4 | `record` body wrapped in `try { … } catch (\Throwable) { return RecorderAnswer::refused('not_authorised', null); }` (swallowing) | `c0be0b52a23604a77fad0253af850edbcb2aaf49f0930d197b1c0cad94562cf1` | PostgreSQL: `…another_organisation…propagates` and `…inside_a_transaction…` (`Tests: 6, Failures: 2`) |

## F. Regression
- **Organisation PostgreSQL directory:** `Tests: 229, Assertions: 926, Deprecations: 1` (223 + 6; the known `config/database.php:66` deprecation).
- **Organisation unit suite:** `OK (617 tests, 1454 assertions)`.
- **Architecture suite:** 0 failures, 72 × 08006 not run (§D).
- **`bootstrap/cache/services.php`:** regenerated by the runs and restored with `git checkout` after each; not committed.

## G. Carried forward and not done
- **For slice 5.3:**
  - the executor asserts `fingerprintOf(O, intent)` equals the frozen `recorderFingerprint` before each send (§C.2 c);
  - the mapping tables over `RecorderAnswer`'s strings, an unlisted one failing the run;
  - R51-5, R51-6, R51-9.
- **Optional, later:** V51-3 (narrow the recorder CHECK).
- **D-495 (2):** PBDIGIT-398's per-symbol allowance replaces the file-level exemption.
- **Not done:** slices 5.3–5.6. No production file outside §H plus D-495, no merge, push or production use. **Slice 5.2 stops here for its independent review.**
