# 05. I-4: the acting reference R-1 and Platform's bindings check

**Story:** `PBDIGIT-349` step I-4 · **Status:** in progress on branch `identity/pbdigit-349-i4` (separate worktree): **implemented and tested step by step; not reviewed, not accepted, not merged** · **Design:** I-TDD-02 revision 12 (D-200) §7 (R-1), §18 (merges), PI-4 · **Plan:** `docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md` (approved D-348, amended §4a per **D-363**) · **Go:** **D-364** (development and test only).

## Purpose (business)
A person who redeemed their organisation's claim code (I-3) is **bound**: "this organisation's `PersonRef` R is this Person". Until I-4, nothing used that binding. I-4 makes it usable:

1. **Entering the organisation:** Platform asks on every request "is this account bound to this organisation?" Identity now answers truthfully (it used to say "no" to everyone).
2. **Acting as oneself (R-1):** inside an organisation, the signed-in person gets **that organisation's own R**, and nothing else. Later consumers use it: Membership (applicant, member, resignation), Forum (author), Newsletter (editor, opt-out), officer acts.

**A binding grants nothing by itself:** no membership, office, vote, forum or newsletter right. Authority stays with Governance (AuthorityCheck) and the facts with Membership.

## What works now and what doesn't
| | Status |
|---|---|
| Step 1: the one binding rule (`BindingResolution`) | **implemented and tested** (unit) |
| Steps 2 … 9 | see the sections below as they land |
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

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity
```

## Administrator instructions
**None.** No migration, no setting, no deployment (development and test only).

**Traceability:** PBDIGIT-349 I-4 · D-200, D-244, D-327, D-348, D-363, D-364 · I-TDD-02 §7, §18, PI-4 · plan §4a, §5.
