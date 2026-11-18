# Identity I-3 (claim redemption and binding): Principal acceptance review package

| | |
|---|---|
| **Date** | 2026-11-18 |
| **Prepared by** | Session A, at the Principal's direction ("prepare the I-3 review package"). Session A did not write I-3; Session B did. This is a repository review by an AI session, **not an external or human security review**. |
| **Subject** | PBDIGIT-349 step **I-3**: commits `fcaba62ca` (implementation) and `d78090e6f` (review corrections), merged into `election-flow-updated` (ancestor of HEAD `f73c58232`) |
| **Authority** | D-244 (1): I-1 … I-3 authorised **for development and test only**. D-244 (2): I-4 needs a separate decision **after** I-3 is accepted. |
| **Finding** | **`READY_FOR_PRINCIPAL_ACCEPTANCE`**, for the development-and-test scope of D-244 (1), with the conditions in §5. |
| **Outcome** | **Accepted by the Principal for development and test, 2026-11-18: D-327.** C-1 … C-3 remain open for the production decision. |

## 1. What I-3 does, in business terms

An organisation gives a person a one-time code (I-2, under Governance's `manage-claims` authority). The person, signed in, enters the code. Identity then links ("binds") that person to **the organisation's own reference for them** (an organisation-specific `PersonRef`, called R). The organisation learns only R, never the person's platform identity. Nothing about membership, office or authority is granted: a binding says *who*, never *what they may do* (I-TDD-02 finding AC).

## 2. Evidence re-checked today (2026-11-18)

| Check | Result |
|---|---|
| Evidence folder `docs/publicdigit/identity/evidence/2026-11-15-pbdigit349-i3-corrections/` | `SHA256SUMS`: **29 of 29 files OK**, none changed |
| Identity unit tests (`tests/Unit/Contexts/Identity`) | **17 tests, 54 assertions, OK** |
| Identity PostgreSQL tests (`tests/Feature/Contexts/Identity`), isolated throwaway cluster (`scripts/testing/membership-pg.sh`, image pinned by digest) | **53 tests, 164 assertions, OK** (1 pre-existing deprecation). Matches the 2026-11-15 GREEN (`02-…`) |
| Single-writer guard `IdentityBindingSingleWriterTest` | **2 tests, 8 assertions, OK** |
| E-mail matching in the redemption path (`RedeemClaim`, `PostgresClaims`) | **none** (no reference to e-mail) |
| Lock order (INV-CLM-6: slot before claim) by inspection of `PostgresClaims` | `issue`, `replace`, `revoke` and `redeemOnce` all take `ClaimSlot (O, R)` before the claim row. Redemption first reads the claim by code hash **without a lock, deciding nothing on it**, then locks slot, then claim. **Consistent.** |

The development database, `.env` and production were not touched.

## 3. Business rules: requirement → implementation → test

| Rule (approved design) | Where | Test (`RedeemClaimTest` unless stated) | Status |
|---|---|---|---|
| Only an issued, unexpired, unrevoked, unreplaced code binds | `PostgresClaims::redeemOnce` (`isActive`, one `clock_timestamp()` after the locks) | `expired_revoked_unknown_and_malformed_codes_fail_with_one_neutral_message`; `a_redemption_that_waits_across_expiry_is_refused` | proven |
| The binding is to the code's organisation and R; the organisation learns only R | `redeemOnce`, outbox `ClaimRedeemed` | `redemption_binds_r_to_the_person_and_reports_only_r_to_the_organisation` | proven |
| Single use; a repeat by the same person is idempotent | `redeemOnce` (binding lookup by (O, R)) | `a_redeemed_code_never_binds_twice_and_the_same_person_gets_an_idempotent_answer` | proven |
| Only a signed-in, active Account may redeem | `RedeemClaim` | `redemption_needs_a_signed_in_active_account` | proven |
| One person holds at most one R per organisation (INV-BND-2), including under races | unique key `identity_bindings_organisation_id_person_id_key`; retry once on exactly that constraint (R-1) | `a_person_already_bound_in_the_organisation_is_refused_and_the_organisation_told`; `one_person_redeeming_two_references_at_once_gets_a_reported_refusal` | proven |
| Concurrent redemption of one code gives one binding | locks | `two_concurrent_redemptions_of_one_code_give_exactly_one_binding` | proven (forked race) |
| Replace / revoke / issue racing a redemption | lock order | `pi15_replace_first_…`, `pi15_redeem_first_…`, `a_revocation_waiting_behind_a_redemption_finds_nothing_to_revoke`, `an_issuance_waiting_behind_a_redemption_sees_r_bound`, `pi29_…` | proven **for the orders tested** |
| Guessing is throttled per client and per code; the claim is never disabled by others' failures | `PostgresRedemptionThrottle` (HMAC-SHA-256 client keys under a server secret) | `failed_attempts_are_throttled_…`, `already_bound_attempts_count_towards_throttling`, `client_keys_are_always_keyed_hashes_…`, `expired_throttle_windows_are_purged_…` | proven |
| Fail closed without the throttle secret | `IdentityServiceProvider`, `config/identity.php` | `without_a_throttle_secret_redemption_is_refused_as_unavailable` | proven |
| No partial state on failure | one transaction per attempt; whole rollback before the R-1 retry | race tests above; `01d` RED | proven |
| Binding history kept (bindings immutable; only Identity writes them) | migration `2026_11_15_630000` (forward-only, R-3); single-writer guard | `the_redemption_migration_is_forward_only_…`; `the_three_claim_foreign_keys_are_absent_…`; guard | proven (guard is a source scan with stated limits) |
| Audit and events | Identity's own outbox (`ClaimRedeemed`, `BindingRefused`) and audit rows | event-registry guard (`06-…`) | proven **inside Identity**; relay to organisations **not built** (needs S4's consumer) |

## 4. The 2026-11-15 corrections, reviewed

R-1 (race → reported refusal), R-2 (keyed client hashes, fail closed), R-3 (forward-only migration), R-4 (single-writer guard), R-6 (already-bound counts as a failure, Principal ruling), R-7/R-8 (wording; `BindingRefused` aggregate), F-3 (`pg_constraint` proof), PI-29 (race test): **each has a test and, except R-4 and R-8, a recorded RED.** Mutants R1, R2a, R2b, R3, R4, R6, N1, N3 were each applied alone and killed (`03-mutant-*`).

**Recorded TDD deviations (not hidden, not strict test-first):** R-4's guard was green on its first run (its ability to fail shown afterwards by mutant M-R4); R-8's code change preceded its test (RED reproduced by restoring the old argument). Neither changes the behaviour proven; both are process deviations for the Principal to note.

## 5. Gaps and residual risks (none blocks dev/test acceptance; each is named)

| # | Item | Why it does not block dev/test | When it must be closed |
|---|---|---|---|
| C-1 | **Throttle values 5 / 10 / 900 s are not ratified** | dev/test only | **a Principal decision** before any production use (can be a condition of acceptance) |
| C-2 | **PI-36 (no deadlock under load)** and **PI-34**: lock order verified by inspection and one forked interleaving; **no load test** | the design marks this as technical uncertainty, not a design gap | before production (I-8 release evidence) |
| C-3 | **PI-17b security assessment** not done | the plan assigns it to I-8 | before release (D-244 (4) production decision) |
| C-4 | PI-15 proven only for the orders tested | the remaining interleavings follow the same lock order | load evidence with C-2 |
| C-5 | PI-48 for ordinary claims only | bootstrap claims are I-6, not authorised | with I-6 |
| C-6 | Outbox not relayed to organisations | the consumer belongs to Organisation S4 | S4 |
| C-7 | R-5: check and count are separate statements, so a burst can overshoot a limit by its own size | ≈100 bits per code makes guessing infeasible | note only |
| C-8 | R-1 constraint recognised from the exception message, not the driver's error code | a driver message change would turn the refusal into `IdentityUnavailable` (fails closed) | note only, or a small hardening slice |
| C-9 | `BindingRefused` aggregate is the claim, while the design names the Binding for INV-BND-2 | a modelling choice; no behaviour depends on it | Principal notes it, or asks for a design note |

## 6. Recommendation

**Accept I-3 for development and test (D-244 (1)), with conditions C-1 … C-3 carried to the production decision (D-244 (4)).** No correction is required for the authorised scope. Accepting I-3 is what D-244 (2) needs before the separate I-4 decision (Identity's `IdentityBindings` adapter and the acting-reference adapter R-1, which M-S1 needs).

**What acceptance does not do:** it does not authorise I-4, R-1, M-S1, production rollout or real claim issuance; and real members still need Governance's `manage-claims` authority (S3-1d) before any organisation can issue a code.

## Traceability
D-200, D-244, D-196 · I-TDD-02 rev 12 (§6.2, §7, §12, §20) · plan `docs/plans/20261115-1426-identity-claims-and-bindings-pbdigit-349-plan.md` · evidence folder above · guide `developer_guide/identity/04_i3_redemption_and_binding.md` · register row ID-04.
