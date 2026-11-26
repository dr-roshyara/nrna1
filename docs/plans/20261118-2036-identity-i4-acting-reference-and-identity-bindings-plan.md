# Identity I-4: the acting reference R-1 and the `IdentityBindings` adapter (EP-01 plan)

| | |
|---|---|
| **Status** | **APPROVED for development and test** (P-3a, 2026-11-21, **D-348**). **Amended 2026-11-26** by the Principal's design decisions (**D-363**; §4a: C-1 … C-3, Decisions 1 and 2). **Implementation GO given 2026-11-26** (**D-364**, "I-4 go"; both recorded on `election-flow-updated`, commit `05e1de3cf`): development and test only, branch `identity/pbdigit-349-i4` in a separate worktree, no push or merge without approval. Not accepted. Production under D-244 (4) and D-327 C-1 … C-3. |
| **Story** | PBDIGIT-349, step I-4 |
| **Precondition** | I-3 accepted for development and test: **D-327** (2026-11-18) |
| **Design** | I-TDD-02 rev 12 (D-200) §7 (R-1), §0 AC/AD, PI-4; plan `20261115-1426-identity-claims-and-bindings-pbdigit-349-plan.md` row I-4 |
| **Scope of authority requested** | development and test only, like I-1 … I-3. Production stays under D-244 (4) with D-327's conditions C-1 … C-3. |

## 1. Objective (business)

Today a signed-in person can bind themselves to an organisation (I-3), but **nothing uses that binding yet.** I-4 makes the binding usable:

1. **Entering an organisation:** Platform asks on every request "is this account bound to this organisation?" Today the answer is always "no" (`NoIdentityBindingsYet`). After I-4, Identity answers it truthfully.
2. **Acting as oneself inside an organisation (R-1):** every organisation context (Membership "my membership", Forum authorship, Newsletter opt-out, resignation by the member, officer acts) gets **the organisation's own reference R for the signed-in person**, and nothing else.
3. **The organisation picker:** the signed-in person sees the organisations they are bound to (D-178 L-10), from Identity's own data.

## 2. Background (verified 2026-11-18)

- `Platform\Application\Ports\IdentityBindings::isBound(string $accountId, TenantId $organisation): bool`, throws `BindingsUnavailable`; bound in production to `NoIdentityBindingsYet`.
- `Identity\Application\ActingContextRef::for(PlatformContext)` serves **platform contexts only** (Reference Geography). It **mints** a context reference on first use (`ContextPersonRefs::refFor`). **R-1 must never mint:** an organisation's R exists only through I-1 issuance and I-3 binding.
- Bindings live in `identity_bindings` (organisation_id, person_ref, person_id, claim_id), unique on (organisation_id, person_id) and on (organisation_id, person_ref); only Identity writes them (single-writer guard); immutable.
- Membership holds `Membership\Domain\Organisational\PersonRef` (opaque string). R is that value: Identity's design names Membership as an R-1 consumer (§7.1, resignation declarant, applicant). **No mapping table is added.**

## 3. Scope

**In:**
- `ActingRef` (Identity application service): `for(TenantId $organisation): ActingRefAnswer` = `Bound(R) | NotBound | Ambiguous | Unavailable`, plus `NotSignedIn` and `AccountNotActive` as refusals of the session itself.
- `IdentityBindingsAdapter` (Identity infrastructure) implementing Platform's `IdentityBindings`; one-line binding change in `PlatformServiceProvider` (a Platform file, a recorded cross-context adapter, as `IdentityContactAccounts`).
- The picker query `MyOrganisations()` → the organisations with a current binding (ids only; names come from Platform).
- Re-run PBDIGIT-345 T-1 and T-15 with the real adapter instead of the test double (story acceptance).

**Out:** any consumer change (M-S1, Forum, Newsletter), R-2 (I-5), bootstrap claims (I-6), claim-first registration (I-7), binding end / unbinding (not in I-TDD-02's I-4; bindings are immutable until a later step), production rollout.

## 4. Design decisions (and their business consequence)

| # | Decision | Consequence |
|---|---|---|
| DD-1 | R-1 **reads only**; never creates a reference or a binding | a person who never redeemed a code is `NotBound`, never silently enrolled |
| DD-2 | Chain: session → active Account → Person → binding (O, Person) → R. **No e-mail, no `users.id` as R, no request parameter** | an officer cannot act as someone else by sending their id; a changed e-mail changes nothing |
| DD-3 | Answers only O's own R (PI-4) | no cross-organisation correlation is possible from a consumer |
| DD-4 | Read at the operation's start as its τ; **no cross-request cache** | a binding change is visible on the next request |
| DD-5 | `Unavailable` refuses (D-195 (3)); no fallback | when Identity is down, people cannot act; nothing wrong is recorded |
| DD-6 | `Ambiguous` when two of O's references point at one Person (only possible after a future merge, §18). Today the unique key makes it unreachable; it is still in the contract and tested with a double | consumers handle it from day one; merge can come later without a contract change |
| DD-7 | Suspended or deleted Account → no valid session; binding untouched (XD-3 §2.7) | reinstatement needs no re-binding |
| DD-8 | Platform's `isBound` = R-1 answered `Bound` for (account, O); `Ambiguous` → `false`; `Unavailable` → `BindingsUnavailable` | entry is refused rather than guessed |
| DD-9 | No audit row per read (reads are not facts); Identity's existing audit and outbox are unchanged | no high-volume logging of who opened which page |

## 4a. Amendment of 2026-11-26 (Principal decisions after the readiness review)

The readiness review (Session A, 2026-11-23, read-only) compared this plan with the code and found three gaps. The Principal decided them on 2026-11-26. DD-1 … DD-9 are unchanged.

| # | Correction | Why (evidence) |
|---|---|---|
| **C-1 / Decision 1 (A)** | R-1 also answers the existing I-2 port `SessionActorRefs::actingRef(TenantId): ?OrganisationPersonRef`; `NoActingRefYet` is replaced. **One** R-1, no second mechanism. Bound → R; NotBound, Ambiguous, NotSignedIn, AccountNotActive → null (the claim operation refuses as `NotActing`); Unavailable → `IdentityUnavailable`. The `manage-claims` evidence check (`AuthorityEvidenceCheck`) stays mandatory and unchanged. | `IdentityServiceProvider.php:50`; `NoActingRefYet.php` ("replace it in I-4"); consumers `IssueClaim`, `ReplaceClaim`, `RevokeClaim` (no route calls them today) |
| **C-2** | Platform's `isBound(string $accountId, TenantId)` is about an **account**, not the session. The adapter resolves the given account (AccountDirectory) and asks the **same** Identity rule (`BindingResolution`) as R-1: one reference → true; none, two or more, unknown or inactive account → false; Identity unavailable or a malformed account id → `BindingsUnavailable` (as `IdentityContactAccounts`). | `Platform/Application/Ports/IdentityBindings.php`; `EnterOrganisation.php:72` |
| **C-3** | The adapter lives in **Platform** Infrastructure (`IdentityBindingsAdapter`), like `IdentityContactAccounts` and `IdentitySignedInAccount`; `PlatformIdentityBoundaryTest` and the ratchet baseline record its Identity imports. | `PlatformIdentityBoundaryTest.php` |
| **Decision 2 (A)** | A person's bindings in O are those of the canonical Person **and of every Person merged into it** (I-TDD-02 §18: "bindings resolve to the survivor"). 0 → NotBound, 1 → Bound(R), 2 or more → Ambiguous, unreadable → Unavailable. Predecessors are found backwards along `identity_persons.merged_into` with the existing 16-hop bound (`PostgresAccountDirectory::MAX_MERGE_HOPS`); deeper or cyclic → Unavailable. No merge feature, no new table, no change to merge rules or binding immutability. | `2026_11_13_100000…` (merged_into: one target, FK, never itself); `PostgresAccountDirectory::survivorOf` |
| **N-1 (note)** | `AccountDirectory::activePersonOf` creates the Person record on an account's first use (D-226). R-1 creates **no reference and no binding**; the guide says so. | `PostgresAccountDirectory.php:48-49` |
| **N-3 (note)** | Effect in development: today nobody can enter a registry organisation (`NoIdentityBindingsYet`); after I-4 an account with a binding can. Nobody who gets in today is refused. | |

**MyOrganisations** is delivered as an Identity query (organisation ids only). Platform has no picker port yet; wiring a picker is a later Platform step, not I-4.

## 5. Task checklist (strict TDD; each RED shown before code)

*As amended (§4a). Each step: RED shown, then GREEN, guide, commit on `identity/pbdigit-349-i4`.*

| # | Step |
|---|---|
| 0 | This amendment (documents only) |
| 1 | `BindingResolution` (0 / 1 / 2+ / unavailable) and port `OrganisationBindings` |
| 2 | `ActingRef::for(TenantId)` (R-1): signed out, inactive, bound, not bound, ambiguous, unavailable; nothing minted; only O |
| 3 | `R1SessionActorRefs` answers `SessionActorRefs`; the claim operations still refuse without valid `manage-claims` evidence |
| 4 | `PostgresOrganisationBindings` (read only; merged predecessors; 16-hop bound) and `organisationsOf` |
| 5 | `IdentityBindingsAdapter` (Platform Infrastructure) |
| 6 | Wiring both providers; T-1 and T-15 with real bindings (`OrganisationEntryRealBindingsTest`) |
| 7 | `MyOrganisations` |
| 8 | Architecture: boundary test, R-1 guard (no e-mail, no `refFor`, no INSERT), ratchet baseline |
| 9 | Regression; guide `05`; PBDIGIT-349, register ID-05, status |

*Original checklist (kept):*

1. RED unit: `ActingRefTest` with doubles: signed-out, inactive account, bound, not bound, ambiguous, Identity unavailable; asserts no minting port is called.
2. GREEN: `ActingRef`, `ActingRefAnswer`, `ActingRefRefusal`, port `OrganisationBindings::currentRefsOf(PersonId, TenantId): list<OrganisationPersonRef>`.
3. RED PostgreSQL (isolated cluster): `PostgresOrganisationBindingsTest`: a binding from a real I-3 redemption is found; another organisation's binding is never returned; none → empty.
4. GREEN: `PostgresOrganisationBindings` (read-only SQL on `identity_bindings`).
5. RED: `IdentityBindingsAdapterTest` (Bound → true, NotBound/Ambiguous → false, Unavailable → `BindingsUnavailable`).
6. GREEN: adapter + provider binding; re-run T-1 and T-15.
7. RED/GREEN: `MyOrganisations` query.
8. Architecture: extend `PlatformIdentityBoundaryTest` (Platform sees only its port); a guard that R-1's code path contains no e-mail and no `ContextPersonRefs::refFor`.
9. Regression: Identity unit + PostgreSQL, Platform suite, Architecture suite.
10. Guide `developer_guide/identity/05_i4_acting_reference_and_identity_bindings.md`; index; PBDIGIT-349; register ID-05; status.
11. Commit on a separate branch, as I-1 … I-3 (merged only by the Principal).

## 6. Acceptance criteria
- PI-4 proven (O's R only; refuses when unavailable; `Ambiguous` refused).
- T-1 and T-15 pass with the real adapter.
- No consumer changed; no migration (read-only over existing tables). **Administrator instructions: none** (no migration, no setting).

## 7. Risks
- Turning on real `isBound` changes organisation entry in development: users without a binding are refused where the double answered otherwise. Mitigation: T-1/T-15 and a note in the guide.
- Account = legacy `users` row (transitional, D-244 (3)).

## 8. Open questions for the Principal
- **Q-I4-1:** run I-4 on its own branch (as I-1 … I-3) or directly on `election-flow-updated`? *Recommended: own branch,* as before.

## 9. Progress
- 2026-11-18: plan written (Session A).
- 2026-11-21: plan approved for development and test (D-348).
- 2026-11-23: readiness review (read-only): C-1 … C-3, N-1 … N-3.
- 2026-11-26: Principal decisions (Decision 1 A, Decision 2 A, separate branch and worktree, production blocked); amendment §4a; **implementation GO**. Q-I4-1 answered: own branch `identity/pbdigit-349-i4`, worktree `../nrna1-identity-i4`.
- 2026-11-26: **steps 0 … 9 implemented and tested**, one commit each (step 0 `97e61771e` … step 8 `8da6c06ed`, step 9 this commit). Final: unit Identity and Platform 215, Identity PostgreSQL 61, Platform PostgreSQL 138 (T-1, T-15 with real bindings), guards 25; full unit tree: nothing fails only in the worktree. **Deviations from §5:** the boundary and ratchet records moved from step 8 into step 5, so no guard was committed red; one I-2 test (`test_production_refuses_until_r1_exists`) was replaced by its real successor, as D-363 (1) intends; T-15 "binding revoked after selection" is not repeated with real bindings (no unbinding exists). **Not run:** the 72 database-backed Architecture tests (no `.env` in the worktree). Evidence `docs/publicdigit/identity/evidence/2026-11-26-pbdigit349-i4/`.

## 10. Next actions
An independent review of the branch; then the Principal's acceptance decision; the Principal merges. Not authorised: production (D-244 (4); D-327 C-1 … C-3).

## Traceability
D-178 (ISO-3, L-10), D-195, D-200, D-244, D-327 · I-TDD-02 rev 12 §7, §18, PI-4 · PBDIGIT-345 T-1, T-15.
