# 05. I-4: the acting reference R-1 and Platform's bindings check

**Story:** `PBDIGIT-349` step I-4 · **Status:** **implemented and tested** (steps 0 … 9, 2026-11-26); independent review READY WITH NON-BLOCKING NOTES (`docs/publicdigit/architecture/reviews/2026-11-26-pbdigit-349-i4-independent-review.md`; follow-up PBDIGIT-412); **ACCEPTED for development and test (D-365)** and merged into `election-flow-updated` (`b8f9ff667`). Not production (PI-17b open) · **Design:** I-TDD-02 revision 12 (D-200) §7 (R-1), §18 (merges), PI-4 · **Plan:** `docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md` (approved D-348, amended §4a per **D-363**) · **Go:** **D-364** (development and test only).

## Purpose (business)
A person who redeemed their organisation's claim code (I-3) is **bound**: "this organisation's `PersonRef` R is this Person". Until I-4, nothing used that binding. I-4 makes it usable:

1. **Entering the organisation:** Platform asks on every request "is this account bound to this organisation?" Identity now answers truthfully (it used to say "no" to everyone).
2. **Acting as oneself (R-1):** inside an organisation, the signed-in person gets **that organisation's own R**, and nothing else. Later consumers use it: Membership (applicant, member, resignation), Forum (author), Newsletter (editor, opt-out), officer acts.

**A binding grants nothing by itself:** no membership, office, vote, forum or newsletter right. Authority stays with Governance (AuthorityCheck) and the facts with Membership.

## What works now and what doesn't
| | Status |
|---|---|
| The one binding rule; R-1 (`ActingRef`); R-1 answering the I-2 port; the PostgreSQL reader incl. merged Persons; Platform's adapter; production wiring; `MyOrganisations`; the R-1 guard | **implemented and tested** (unit, isolated PostgreSQL, Architecture guards) |
| Entering a registry organisation with a real binding (T-1, T-15) | **tested over HTTP with real bindings** |
| Claim operations with a real R | reach the `manage-claims` evidence check; **no route calls them yet** |
| `MyOrganisations` in a picker | **no consumer yet** (no Platform picker port) |
| Consumers of R-1 (Membership, Forum, Newsletter) | **not wired**: out of I-4's scope |
| Ending a binding (unbinding), merging Persons | not built (later Identity steps) |
| **Production** | **not authorised** (D-244 (4); D-327 C-1 … C-3 open) |

## Where it fits (hexagonal)
```
Identity Application
  Ports/OrganisationBindings     refsOf(PersonId, TenantId): list<OrganisationPersonRef>; organisationsOf(PersonId)
  BindingResolution              forPerson(PersonId, TenantId): BindingAnswer   ← THE rule, used by both paths below
  ActingRef (R-1)                session → active Account → Person → BindingResolution          (step 2)
Identity Infrastructure
  PostgresOrganisationBindings   read only, incl. Persons merged into the Person                (step 4)
  R1SessionActorRefs             answers the I-2 port SessionActorRefs through ActingRef         (step 3)
Platform Infrastructure
  IdentityBindingsAdapter        Platform's IdentityBindings, through AccountDirectory + BindingResolution (step 5)
```

## Step 1: the one rule (`BindingResolution`)
**Files:** `app/Contexts/Identity/Application/Ports/OrganisationBindings.php`, `BindingResolution.php`, `BindingAnswer.php`, `BindingState.php`; test `tests/Unit/Contexts/Identity/BindingResolutionTest.php`.

```php
$answer = (new BindingResolution($bindings))->forPerson($person, $organisation);
// BindingState::Bound       → $answer->ref() is O's R
// BindingState::NotBound    → no binding in O
// BindingState::Ambiguous   → 2 or more of O's references resolve to this Person: REFUSED, never one picked (DD-6, D-363 (2))
// BindingState::Unavailable → the bindings could not be read: REFUSED, no fallback (DD-5)
```
- **Why one rule:** R-1 (the session) and Platform's account check must never disagree about whether a person is bound. Both call `BindingResolution`.
- **Why `Ambiguous` exists although it can't happen today:** the database allows one reference per Person per organisation. Only a future merge of two Persons can produce two (I-TDD-02 §18). Consumers handle it from day one, so merging can come later without changing the contract.
- `ref()` on anything but Bound throws `LogicException`: a refused answer has nothing to read.
- **Design decisions:** D-363 (2), (3); DD-3, DD-5, DD-6.

## Step 2: R-1, the signed-in person's own reference (`ActingRef`)
**Files:** `app/Contexts/Identity/Application/ActingRef.php`, `ActingRefAnswer.php`, `ActingRefRefusal.php`; test `tests/Unit/Contexts/Identity/ActingRefTest.php`.

```php
$answer = $actingRef->for($organisation);     // the ONLY input: the person comes from the session
if ($answer->refusal !== null) { /* NotSignedIn or AccountNotActive: the session itself is refused */ }
elseif ($answer->isBound())    { $r = $answer->ref(); /* O's own R */ }
else                           { /* $answer->binding: NotBound, Ambiguous or Unavailable: refuse */ }
```
| Situation | Answer |
|---|---|
| nobody signed in | refusal `NotSignedIn`; no binding is read |
| account deleted, or e-mail not verified | refusal `AccountNotActive` (DD-7: the binding stays untouched) |
| one binding in O | `Bound`, with O's R |
| no binding in O | `NotBound` |
| two or more of O's references for the Person (only after a merge) | `Ambiguous`: refused |
| Identity's store unreadable (account directory or bindings) | `Unavailable`: refused, no fallback |

- **Never mints (DD-1):** `ActingRef` has no port that creates references (`ContextPersonRefs`, `IssuedReferences`); the test checks its constructor. **Don't confuse it with `ActingContextRef`**, which serves platform contexts (Reference Geography) and DOES create a context reference on first use.
- **Note N-1:** `AccountDirectory::activePersonOf` creates the Identity Person record the first time an account is used (D-226). That is not an organisation reference and not a binding.
- **Design decisions:** DD-1 … DD-7; D-363.

## Step 3: R-1 answers the I-2 port (`R1SessionActorRefs`)
**Files:** `app/Contexts/Identity/Infrastructure/R1SessionActorRefs.php`; test `tests/Unit/Contexts/Identity/R1SessionActorRefsTest.php`.

I-2 already asked "which R does the signed-in session hold in O?" through the port `SessionActorRefs`. Until now it was answered by `NoActingRefYet`, which refuses everything. **D-363 (1):** R-1 answers that same port; there is one R-1, not two.

| R-1 answer | `SessionActorRefs::actingRef()` | Claim operation |
|---|---|---|
| Bound(R) | R | continues to the `manage-claims` evidence check |
| NotBound, Ambiguous, not signed in, account not active | `null` | refused `NotActing` |
| Unavailable | throws `IdentityUnavailable` | refused (no fallback) |

**A binding never authorises a claim operation.** `IssueClaim`, `ReplaceClaim` and `RevokeClaim` always run `AuthorityEvidenceCheck` for `manage-claims` after R-1: the evidence must be Governance's `authorised` answer, for this organisation and **this** actor (R), dated today and fresh. The test proves, for all three operations, that a bound officer with "not authorised" evidence, or with another actor's evidence, writes nothing.

**Wiring:** `IdentityServiceProvider` still binds `NoActingRefYet` after this step; the switch happens in step 6, together with Platform's adapter, once the PostgreSQL reader (step 4) exists. **No route calls the claim operations today**, so the switch changes no live endpoint.

## Step 4: reading the bindings from PostgreSQL (`PostgresOrganisationBindings`)
**Files:** `app/Contexts/Identity/Infrastructure/PostgresOrganisationBindings.php`; test `tests/Feature/Contexts/Identity/PostgresOrganisationBindingsTest.php` (isolated PostgreSQL harness).

**What "a person's bindings" means (D-363 (2); I-TDD-02 §18):** the bindings of the canonical Person **and of every Person merged into it**. Merging two Person records is not a feature yet (P-I3), but the rule is fixed now so that merging can come later without changing any answer's meaning.

```
identity_persons:  P3 ──merged_into──▶ P2 ──merged_into──▶ P1 (canonical: merged_into IS NULL)
identity_bindings: (O, R1, P1) (O, R2, P2) (O, R3, P3)
refsOf(P1, O) = [R1, R2, R3]  →  BindingResolution: Ambiguous (refused until the organisation resolves it)
```
| Case | Answer | Governed by |
|---|---|---|
| a predecessor's binding | belongs to the survivor | I-TDD-02 §18 |
| survivor and predecessors bound in O | all their references: 2 or more → Ambiguous | DD-6 |
| a predecessor more than 15 hops away | `IdentityUnavailable` (fail closed, never a partial list) | the existing 16-hop bound of `PostgresAccountDirectory`; the test proves both walks agree (15 hops resolve, 16 don't) |
| the Person passed is itself merged, or unknown | `IdentityUnavailable` | the port takes the canonical Person, which `AccountDirectory::activePersonOf` always returns |
| a missing predecessor record, several survivors | impossible | `merged_into` is a foreign key, one per Person, never itself |

- **Read only:** two `SELECT`s (a recursive walk over `identity_persons`, then `identity_bindings`); the test checks that bindings, references and Persons are unchanged after a read (DD-1).
- **Only O's references** (PI-4): the test binds one account in two organisations and asks each.
- **No de-duplication is needed:** a reference is bound in O to one Person only (primary key `(organisation_id, person_ref)`).
- `organisationsOf(PersonId)` lists the organisation ids with at least one binding (used by `MyOrganisations`, step 7).

## Step 5: Platform's bindings check (`IdentityBindingsAdapter`, Platform Infrastructure)
**Files:** `app/Contexts/Platform/Infrastructure/IdentityBindingsAdapter.php`; test `tests/Unit/Contexts/Platform/Infrastructure/IdentityBindingsAdapterTest.php`; guards `tests/Architecture/PlatformIdentityBoundaryTest.php`, `tests/Architecture/ArchitectureRatchetTest.php` (ceilings), `tests/Architecture/baselines/architecture-ratchet.json`, `docs/publicdigit/architecture/publicdigit-architecture-deviation-inventory.md` (generated).

Platform asks `isBound(string $accountId, TenantId $organisation)` for a **given account** (`EnterOrganisation.php`), not for the session. So the adapter does not call R-1; it takes the same steps R-1 takes from the account onwards, and uses **the same rule**:

| Identity | `isBound` |
|---|---|
| exactly one reference in O | `true` |
| no reference; two or more (Ambiguous); unknown or inactive account | `false` |
| Identity unavailable (directory or bindings) | throws `BindingsUnavailable` (the request is refused, D-178 §13.6) |
| a malformed account id | throws `BindingsUnavailable` (as `IdentityContactAccounts`; either way entry is refused) |

**Why in Platform Infrastructure (D-363 (4), C-3):** Platform owns the port and adapts Identity to it, as it already does with `IdentityContactAccounts` and `IdentitySignedInAccount`. Identity imports nothing from Platform, and Platform reads no Identity table.

**Architecture records (an architecture change, made visibly):**
- `PlatformIdentityBoundaryTest` lists the adapter's five Identity imports (`BindingResolution`, `BindingState`, `IdentityUnavailable`, `Ports\AccountDirectory`, `Domain\AccountId`). Before this, the guard was RED on exactly those five.
- The ratchet baseline records them (decision D-363), and its ceilings move 201 → 206 entries and 268 → 273 occurrences, with a history line, as for the two earlier adapters (+3, +1). The deviation inventory is regenerated with the command the test prints.

## Step 6: production wiring, and T-1 / T-15 with real bindings
**Files:** `app/Contexts/Identity/Infrastructure/Providers/IdentityServiceProvider.php`, `app/Contexts/Platform/Infrastructure/Providers/PlatformServiceProvider.php`; test `tests/Feature/Contexts/Platform/OrganisationEntryRealBindingsTest.php`; changed test `tests/Feature/Contexts/Identity/OrdinaryClaimsTest.php`.

```php
// IdentityServiceProvider
$this->app->bind(SessionActorRefs::class, R1SessionActorRefs::class);                 // was NoActingRefYet
$this->app->bind(OrganisationBindings::class, static fn (): PostgresOrganisationBindings => new PostgresOrganisationBindings(DB::connection()));
// PlatformServiceProvider
$this->app->bind(IdentityBindings::class, IdentityBindingsAdapter::class);           // was NoIdentityBindingsYet
```
`ActingRef`, `BindingResolution` and the adapter are autowired. Bindings are central data, so the reader uses the default (central) connection, like every Identity store (D-222).

**T-1 and T-15 with real bindings (PBDIGIT-345):** `OrganisationEntryRealBindingsTest` has no fake for `IdentityBindings`. The account is a real active `users` row, bound to organisations A and B only through the real I-3 redemption. It proves:
- each request sees only the selected organisation, and switching the id is refused (T-1);
- an account bound nowhere, or not bound to the selected organisation, is refused (T-15);
- another account presenting the same session, and a forged session value, are refused (T-15);
- production wiring resolves the real adapters.

**Not repeated with real bindings:** T-15 "a binding revoked after selection". Bindings are immutable and Identity has no unbinding yet (out of I-4's scope), so that case stays covered by the fake in `OrganisationEntryHttpTest`.

**One I-2 test changed on purpose (D-363 (1)):** `OrdinaryClaimsTest::test_production_refuses_until_r1_exists` expected the placeholder to throw. Its successor, `test_production_refuses_a_session_holding_no_r_in_the_organisation`, expects the real behaviour: a session holding no R is refused `NotActing`, and nothing is issued.

**What changes in development (N-3):** before I-4, nobody could enter a registry organisation (`NoIdentityBindingsYet` said "no" to everyone). Now an account with a binding can; everyone else is still refused. The claim operations now get the real R, and still need `manage-claims` evidence.

**`NoActingRefYet` and `NoIdentityBindingsYet` stay in the code base**, unbound (and `NoIdentityBindingsYet` keeps its own unit test). Removing them is a separate clean-up, not part of I-4.

## Step 7: the organisations I can pick (`MyOrganisations`)
**Files:** `app/Contexts/Identity/Application/MyOrganisations.php`; test `tests/Unit/Contexts/Identity/MyOrganisationsTest.php` (the PostgreSQL side, `organisationsOf` with merged Persons, is in step 4's test).

```php
$ids = $myOrganisations->forSession();   // list<TenantId>: ids only; Platform shows the names
```
- **Only where the one rule answers Bound:** an organisation where the person's references are Ambiguous is **not offered**, because entering it would be refused. The list and the entry check never disagree.
- Not signed in, or an inactive account → `[]`. Bindings unreadable → `IdentityUnavailable` (never an empty list that looks like "bound nowhere").
- **The only input is the session:** nobody can ask for another person's organisations (checked by the test).
- **No consumer yet:** Platform has no organisation-picker port. Wiring one is a later Platform step, not I-4.

## Step 8: the R-1 guard (`IdentityActingRefGuardTest`)
**File:** `tests/Architecture/IdentityActingRefGuardTest.php`. It checks **properties** of every class I-4 added (the source, comments stripped), so a later edit cannot quietly break them:

| Property | Check |
|---|---|
| no e-mail as an identity key (DD-2) | no `email` / `e-mail` in the code |
| never mints (DD-1) | no `ContextPersonRefs`, `refFor`, `IssuedReferences`, `ActingContextRef` |
| read only, no cache (DD-1, DD-4, DD-9) | no `INSERT`/`UPDATE`/`DELETE`/…, no `->insert(`…, no `Cache` |
| Application layer framework-free | no `Illuminate\` in the Application files |

**Does it bite?** The guard was written after the code it guards, so there is no RED to show. Instead two deliberate faults were planted by hand and both were caught: an `$emailFallback` variable in `ActingRef` (the e-mail check), and a `Cache` facade import in `BindingResolution` (the cache and framework checks). They were reverted by hand, and the checksums match the committed files.

When you add a class to the R-1 path, **add it to `PATH`** in the guard.

## Testing
```bash
# unit (database-free)
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity tests/Unit/Contexts/Platform
# PostgreSQL, isolated harness (throwaway container; never the development database)
export MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Identity
bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Platform
# architecture guards
php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture --filter 'PlatformIdentityBoundary|ArchitectureRatchet|IdentityActingRefGuard'
```
**Results (2026-11-26; evidence `docs/publicdigit/identity/evidence/2026-11-26-pbdigit349-i4/`):**
- unit Identity and Platform: 215 OK;
- Identity PostgreSQL: 61 OK; Platform PostgreSQL: 138 OK (1 known deprecation);
- guards: 25 OK.

**Full database-free unit tree:** no test fails in the worktree that passes in the shared tree. **Full Architecture suite in the worktree:** 315 pass; the 72 database-backed tests could not connect (no `.env` in the worktree, by design), so they were not run. They include the four known failures.

**Pitfalls**
- Don't use `ActingContextRef` for an organisation: it creates platform-context references; R-1 never creates anything.
- Don't treat `Ambiguous` as "bound to the first one": it is refused.
- Don't cache R-1 answers across requests (DD-4); bindings are read at the start of each operation.
- Don't read `identity_bindings` from another context: Platform goes through `IdentityBindingsAdapter`; later consumers go through `ActingRef`.
- A test that needs a merged Person sets `identity_persons.merged_into` directly; there is no merge feature.

## Administrator instructions
**None.** No migration, no setting, no deployment (development and test only).

**Traceability:** PBDIGIT-349 I-4 · D-200, D-244, D-327, D-348, D-363, D-364 · I-TDD-02 §7, §18, PI-4 · plan §4a, §5.
