# 06. S-6a (I-6): the founding registrar's bootstrap claim

**Story:** `PBDIGIT-419` slice S-6a · **Status:** **ACCEPTED for development and test (D-430)**; **merged** into `election-flow-updated` (`98256ccb8`, 2026-11-27).
- **Main-tree verification:** Architecture against the database shows only the 4 known failures; Identity + Platform unit 227 OK and PostgreSQL 219 OK (evidence `23`).
- **Production:** prohibited.
- **Still disclosed:** the partial planted fault F3 is not caught; the provisioning and synthetic-only rules are S-6c's.

The independent review (ACCEPT WITH CHANGES) was followed up: see "Design notes recorded after the independent review". · **Plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §7 (approved, D-429) · **Design:** I-TDD-02 revision 12 (D-200) §4 INV-CLM-2 … -6, §5 (BootstrapSlot, Claim), §6.2 (bootstrap row), §9 · **Decisions:** D-196, D-198, D-199, D-244 (4), D-385, D-427, D-428, D-429.

## Purpose (business)
To found a party or association on PublicDigit, its **founding registrar** must be able to sign in for the first time and be recognised as the person the founding decision named.
- **The bootstrap claim** is the one-time code that lets that registrar bind their login to the registrar's record R in the new organisation O.
- **It is the only claim issued without an officer:** at founding no officer exists yet, so provisioning issues it, acting for O (D-196).

**A bootstrap claim binds identity only. It grants nothing:**
- no office, membership, vote or newsletter right;
- the registrar's authority comes from the **recorded founding decision** (D-148, D-385, D-391), never from this binding.

## What works now and what doesn't
| | Status |
|---|---|
| Issuing, retrying and reissuing a bootstrap claim; redeeming it through the shared redemption; the permanent "already redeemed" marker | **implemented and tested** on PostgreSQL 15 (isolated test databases only) |
| **Production** | **locked:** bootstrap claims are refused in every environment except `local` and `testing`, whatever the configuration says (D-244 (4), D-428 (4)) |
| Who calls it | **nobody yet.** Founding step 6c (S-6c, plan Rev 2) will call it from provisioning |
| Delivering the code to the registrar | **not built** (S-6c, D-428 (8)). The code is returned once to the caller |
| "O is still in `provisioning`" | the **caller's** precondition (S-6c), not Identity's |
| A page to type the code | S-6d |

## Model and files (`app/Contexts/Identity/…`)
| Element | Role |
|---|---|
| `Application/IssueBootstrapClaim` + `IssueBootstrapClaimCommand` (O, R, foundingDecisionRef, bootstrapOpId) | the use case. Order: the production lock, then the store. Window: platform default, 14 days (D-199) |
| `Application/Ports/BootstrapClaimsPermitted` → `Infrastructure/EnvironmentBootstrapClaimsPermitted` | **the production lock** (DD-5 (1)). An allow-list of `local` and `testing`, plus the setting |
| `Application/Ports/BootstrapClaimStore` → `Infrastructure/PostgresClaims` | the bootstrap transaction. **The same class as ordinary claims**, so there is one lock protocol (INV-CLM-6) |
| `Application/ClaimRefusal` | new reasons: `bootstrap-not-permitted`, `bootstrap-redeemed`, `unknown-reference`, `operation-id-reused`. Every refusal still gets **one neutral message** |
| `database/migrations/2026_11_27_640000_identity_bootstrap_claims.php` | `identity_bootstrap_slots` (the permanent marker); `identity_claims` admits `bootstrap`; at most one `issued` bootstrap row per O. **Forward-only** |
| `config/identity.php` → `bootstrap_claims.enabled` | off by default |

## How it works (`PostgresClaims::issueBootstrap`, one transaction, READ COMMITTED)
1. **R must be one of O's references** (INV-REF-1). Otherwise `unknown-reference`, and nothing is locked or created.
2. **Locks, in the global order** (INV-CLM-6):
   1. `BootstrapSlot` (O), inserted if absent;
   2. `ClaimSlot` (O, R);
   3. every bootstrap row of O in state `issued`, active **or expired**, by claim id.
3. **Idempotency on (O, `bootstrapOpId`):** the same id returns `already-issued` with **no code** (INV-CLM-5). The id of an *ordinary* claim → `operation-id-reused`. It is never answered as a retry.
4. **One `t_check`** = `clock_timestamp()`.
5. **Refusals**, all decided before any **claim row** changes, so a refused reissue never revokes the claim it would replace. The only rows a refusal leaves behind are the data-free slot rows created by the locking. **`BootstrapSlot` is permanent, so a slot can exist without any bootstrap claim** (review S6a-4):
   - `BootstrapSlot.redeemedAt` is set → `bootstrap-redeemed` (INV-CLM-2);
   - R bound → `reference-bound` (INV-ID-6);
   - an active ordinary claim for R → `active-claim-exists` (INV-CLM-1).
6. **Revoke** every locked bootstrap row (a deliberate reissue), then **create** the new claim:
   - `kind = 'bootstrap'`;
   - `authority_request_id = NULL`: no Governance answer is consumed (D-196);
   - `founding_decision_ref` set;
   - the 14-day platform-default window.

**Redemption** is the shared `ClaimStore::redeem` (I-3). For a bootstrap code it:
- takes `BootstrapSlot` (O) **first**, then `ClaimSlot` (O, R), then the claim row;
- refuses if the marker is already set;
- on success writes `redeemed_at` and `redeemed_claim_id` **in the same transaction** as the binding and the `ClaimRedeemed` outbox event.

**The database is the backstop:**
- a trigger refuses clearing or moving the marker, and refuses `DELETE` and `TRUNCATE` of a slot;
- a partial unique index allows only one `issued` bootstrap row per O;
- a CHECK keeps bootstrap and ordinary rows well-formed.

**Replace and Revoke never touch a bootstrap claim.** They find only `kind = 'ordinary'` rows, so a bootstrap claim id is an unknown claim to them.

## How to use it (for S-6c, the provisioning caller)
```php
$outcome = app(IssueBootstrapClaim::class)->issue(new IssueBootstrapClaimCommand(
    $organisation,          // TenantId of O, in provisioning
    $registrarRef,          // OrganisationPersonRef from IssueReference(O, E)
    $foundingDecisionRef,   // the founding decision naming the registrar
    $bootstrapOpId,         // recorded in provisioning's step log BEFORE the call (R8-02)
));
// 'issued'         → $outcome->code: deliver it ONCE (S-6c), never log or store it
// 'already-issued' → a retry: no code. If delivery is uncertain, reissue with a NEW op id (§9.3)
// 'refused'        → $outcome->refusal says why (audit only; users see the neutral message)
```

## Administrator instructions (development and test only)
- **Enable bootstrap claims** on a developer machine or in a test environment by setting `IDENTITY_BOOTSTRAP_CLAIMS_ENABLED=true` in that environment's settings, with `APP_ENV=local` or `testing`.
  - In any other environment, the setting has **no effect**: bootstrap claims stay refused.
  - **Never set it for production.** D-427 and D-428 authorise bootstrap claims only for the synthetic pilot organisation, in development and test.
- **The migration** `2026_11_27_640000_identity_bootstrap_claims` is **development and test only** (D-428 (6)). Production migrations stay separately gated.
  - **It is forward-only:** do not try to roll it back. Rolling back would erase the permanent markers.
- **Test data:** use only synthetic people and `.test` addresses (D-428 (1)–(3)).

## Testing
- **Unit:** `tests/Unit/Contexts/Identity/IssueBootstrapClaimTest.php`. Covers the lock before the store, the window, command validation, and the environment table.
- **Architecture:** `tests/Architecture/IdentityBootstrapProductionLockTest.php`. Checks that only the environment adapter implements the port, the provider binding, that production is always refused, and that the lock is consulted before the store.
- **PostgreSQL** (isolated harness): `tests/Feature/Contexts/Identity/BootstrapClaimsTest.php`. 16 tests at first; **20 after the review follow-up** (three races with another R, using the `$afterLocks` seam; the refused-reissue test). The first 16:
  - issue, retry and reissue, including an expired claim;
  - redemption and the marker, also after claim-row cleanup;
  - the refusals;
  - the schema and trigger backstops;
  - three forked races: a reissue behind a redemption, a redemption behind a reissue, and two concurrent reissues.

  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Identity
  ```
- **Evidence:** `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6a/`. It holds RED, GREEN, two planted faults, the Architecture suite, the risk tier, `SHA256SUMS` and the tested-code hash.

## Design notes recorded after the independent review (2026-11-27)
Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6a-independent-implementation-review.md`, verdict ACCEPT WITH CHANGES. Follow-up done in the worktree.

| Finding | What was done |
|---|---|
| **S6a-1** (major): the production lock could be bypassed by calling the store directly or binding the lock twice | **Fixed (guard).** `IdentityBootstrapProductionLockTest` now scans `app/`, `config/`, `routes/` and `bootstrap/` (not `cache/`):<br>• `->issueBootstrap(` appears only in `IssueBootstrapClaim`;<br>• `BootstrapClaimsPermitted::class`, `BootstrapClaimStore::class` and `new EnvironmentBootstrapClaimsPermitted(` appear exactly once each, in `IdentityServiceProvider`.<br>Planted bypasses in `tests/Fixtures/IdentityBootstrapBypass/` prove each rule bites |
| **S6a-2** (major): the races used the same R, so `BootstrapSlot` was not isolated | **Fixed (tests and a seam).**<br>• Three races with R2 ≠ R1 were added, and race 3 now asserts that it waited.<br>• A second test seam, `$afterLocks`, pauses a bootstrap issuance or a redemption once it holds all its locks, before any decision.<br>• **Planted faults:**<br>– F3b: issuance without `BootstrapSlot` lets a reissue for R2 create a second claim (INV-CLM-2), and 3 tests fail;<br>– F4: redemption without `BootstrapSlot` gives a lock-order deadlock (`40P01`), and the new seam test fails.<br>• **Learned:** an `INSERT … ON CONFLICT DO NOTHING` waits for an in-flight UPDATE of the conflicting row, so a half-removed lock (F3: insert kept, lock removed) is still serialised in some interleavings. Only the full removal (F3b) exposes the hole |
| **S6a-3:** two refusals beyond §6.2's bootstrap row | **Recorded here as design additions** (no behaviour change):<br>• `unknown-reference`: INV-REF-1, checked before any lock; references are immutable;<br>• `active-claim-exists`: an active **ordinary** claim of R; INV-CLM-1 |
| **S6a-4:** "nothing changes before a refusal" was overstated | **Wording corrected** in the code and in this guide (step 5 above) |
| **S6a-5:** no test that a refused reissue leaves the issued bootstrap row alone | **Test added** (expired-but-issued bootstrap row, an active ordinary claim, a refused reissue, the row still `issued`) |
| **S6a-6:** "O is in `provisioning`" and "synthetic organisation only" are not enforced in Identity | **Ownership recorded:** they are the provisioning caller's. They are an **acceptance criterion of S-6c**, with a test that issuance is refused outside `provisioning` and for any non-synthetic organisation (plan, S-6c row) |
| **S6a-7:** the Architecture suite never ran against a database in the worktree | **Deferred to the main-tree verification after the merge**, as for P2 |
| **S6a-8:** organisation closure will need the trigger changed | **Noted in the migration header** as a known follow-up |
| **S6a-9:** `window_days = 14` not pinned | **Fixed:** the schema CHECK now pins 14 days; the schema test covers a different length, a capped window and `replaces_claim_id` |
| **S6a-10** (nit): Replace or Revoke of a bootstrap claim is audited as `unknown-claim` with no claim id | **Accepted as is:** a bootstrap claim id is deliberately invisible to the ordinary operations |
| **S6a-11** (nit): a retry with the same op id but a different R or decision gets `already-issued`; a concurrent ordinary issuance with the same id gives `IdentityUnavailable` | **Accepted as is.** It matches the ordinary-claim behaviour. Provisioning's op ids are its own and never shared with ordinary issuance ids |
| **S6a-12** (nit): the plan's `BootstrapAlreadyRedeemed` is `BootstrapRedeemed` in code; plan items 1–5 are PostgreSQL tests rather than unit tests with fakes | **Recorded as a deviation from the approved test list.** Coverage is equivalent or stronger; listed for the EP-02 completion record |

## Pitfalls
- **Never log or store the code.** Only its hash is stored (INV-ID-7). A retry deliberately returns no code.
- **A new `bootstrapOpId` is a deliberate reissue:** it revokes the earlier code. Reuse the op id for a retry.
- **Do not add a second implementation of `BootstrapClaimsPermitted`.** The architecture guard fails on purpose.
- **Never redeem a bootstrap claim on any path other than `ClaimStore::redeem`:** it takes `BootstrapSlot` first.

**Traceability:** PBDIGIT-419 · D-196, D-199, D-244 (4), D-385, D-427, D-428, D-429 · I-TDD-02 rev 12 §4, §5, §6.2, §9, §14 · plan `20261127-1730-s6-…-plan.md` §7.
