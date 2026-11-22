# Identity I-4: the acting reference R-1 and the `IdentityBindings` adapter (EP-01 plan)

| | |
|---|---|
| **Status** | **APPROVED for development and test** (P-3a, 2026-11-21, **D-348**); **implementation not yet authorised** (a separate explicit Principal go is required); production under D-244. Technical scope unchanged. |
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

## 5. Task checklist (strict TDD; each RED shown before code)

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
- 2026-11-18: plan written (Session A). Awaiting approval.

## 10. Next actions
Principal approves (or amends) this plan and authorises I-4 for development and test.

## Traceability
D-178 (ISO-3, L-10), D-195, D-200, D-244, D-327 · I-TDD-02 rev 12 §7, §18, PI-4 · PBDIGIT-345 T-1, T-15.
