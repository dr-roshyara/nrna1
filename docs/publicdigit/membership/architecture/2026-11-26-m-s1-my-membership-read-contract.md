# M-S1 "My membership": read contract (candidate)

| | |
|---|---|
| **Status** | **PROPOSED, a candidate for the Principal's review. Not accepted. No implementation is authorised.** |
| **Basis** | the Principal's directions of 2026-11-26 on the M-S1 readiness review (`docs/publicdigit/architecture/reviews/2026-11-26-m-s1-my-membership-readiness-review.md`): (1) read-only; (2) acts deferred to S3-1e; (3) dated periods, no "today" judgement before PL-13; (4) a Membership-owned port with an adapter over Identity's `ActingRef`, approved in concept; (5) this draft; (6) record correction. **These directions have no decision number yet;** they should be recorded with the acceptance of this contract. |
| **Starting point** | §4.1 of `docs/publicdigit/architecture/reviews/2026-11-18-four-area-integrated-implementation-readiness-plan.md` (a proposal) and the consumer requirements `2026-11-16-frontend-consumer-requirements-membership-geography.md` §M-S1 |
| **Story** | PBDIGIT-365 (the Membership part); register row MEM-12 |
| **Author** | Session A. Not independently reviewed |

## A. User and purpose

A **signed-in person**, inside the organisation they have entered (Platform's entry check), sees **what Membership has recorded about their own membership in that organisation**:
- the dated periods of their membership (coverage), when it was in force, and when it was suspended;
- whether a resignation they declared is waiting to take effect, and from which date.

Nobody can use M-S1 to see another person's membership. It answers one question only: *"What has this organisation recorded about my membership?"*

## B. Who does what (bounded contexts)

| Context | Responsibility in M-S1 | Through |
|---|---|---|
| **Platform** | establishes the organisation O for the request; refuses anyone not bound to O | the `organisation.entry` middleware (`OrganisationContext`), which since I-4 uses Identity's real bindings (D-365) |
| **Identity** | gives the signed-in person's own reference R in O | `Identity\Application\ActingRef::for(TenantId)` (R-1, I-4, D-365): reads only, never mints, no e-mail, only O's R |
| **Membership** | owns the facts, the query and what the answer means | its own application query over C2 `CoverageKnownAt` and its own stores |

**The new adapter (approved in concept, not implemented):**
- **Port, owned by Membership** (proposed name `ActingPersonPort`, in `Membership\Application\Organisational\Ports`): `actingPersonIn(TenantId $o): ActingPerson`. The answer is one of:
  - `Person(PersonRef)`;
  - `NotSignedIn`;
  - `NotLinked`;
  - `CannotBeEstablished(reason)`, where the reason is `ambiguous`, `unavailable` or `account-not-active`.
- **Adapter, in Membership Infrastructure** (proposed `IdentityActingPerson`): calls `ActingRef::for($o)` and maps the answer. Identity's `OrganisationPersonRef` value becomes Membership's `PersonRef` unchanged. Both are opaque; Identity's is 32 lower-case hex characters, and Membership's accepts any non-empty string.
- **Recorded as an architecture change:** the adapter's Identity imports go into the architecture-ratchet baseline, with a boundary test like `PlatformIdentityBoundaryTest`. That needs the Principal's acceptance of this contract (§K).

**Never:**
- Membership reads no Identity table;
- no e-mail matching;
- no legacy `users` or `user_organisation_roles` lookup;
- no reference is created;
- no cross-organisation read.

## C. The query (read only)

```
MyMembership::forSession(): MyMembershipAnswer
```
- **No caller-supplied identity:** the person comes from the session (through the port), the organisation from the request context (Membership's existing `WorkingOrganisationPort`).
- **No `validOn` parameter in this first increment.** No day is evaluated, so no "today" judgement is made (direction 3). This is a narrowing of §4.1's `MyMembership(validOn, asKnownAt)`.
- **`asKnownAt` is not a parameter either; it is reported back.** The query reads at the ledger's knowledge boundary: it closes the boundary (`LedgerBoundaryPort`), then asks C2 for that same instant. This is C2's own rule: "callers wanting 'now' use the returned boundary as τ". Past points in time are not offered in this increment (see §F).

## D. Time

- Periods are **calendar-date intervals `[from, to)`**, `'YYYY-MM-DD'`, with `to = null` meaning open-ended. This is C2's published `CoverageInterval`, unchanged.
- **The answer never says** "you are a member today", "currently suspended", "your current period ends on …", or "not currently a member". **It never uses the server's date** as the organisation's date. These judgements need the organisation calendar (PL-13, D-356) and come later.
- The answer reports `asKnownAt`: the ledger boundary the facts were read at. "As known at" (when the facts were recorded) and the dates the periods cover are always kept apart.
- What the page may honestly say: "Recorded as in force from 1 March 2026, open-ended. As recorded up to <asKnownAt>."

## E. Outcomes (the answer)

| Outcome | When | What the person may be told | Source vocabulary |
|---|---|---|---|
| `Shown` | C2 answered completely, and Membership holds a membership for R | the periods (§F) and the pending declarations (§G) | C2 `complete` |
| `NoMembershipRecorded` | C2 answered completely, and Membership holds **no** membership for R (C2: empty item, `seq` 0) | "no membership is recorded for you in this organisation" | C2 spec §3 |
| `NotLinked` | R-1 `NotBound` | "your account is not linked to this organisation" | I-TDD-02 §7 |
| `NotSignedIn` | no session | sign in | R-1 refusal |
| `CannotBeShown(reason)` | R-1 `Ambiguous`, `Unavailable` or account not active; C2 refused `BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER` or `CROSS_ORGANISATION` | **"your membership cannot be shown at the moment"**, never "not a member" (K-5) | `ActingRefAnswer`, `CoverageKnownAtRefusal` (existing values, passed through as the reason code) |

**Notes:**
- **`NoMembershipRecorded` only after an authoritative answer.** Every inability to read is `CannotBeShown`.
- **A membership with records but no periods** (for example, an annulled admission) is `Shown` with empty period lists, not `NoMembershipRecorded`. A record exists, and the person is not told something false.
- **Through the HTTP entry,** `NotSignedIn` and `NotLinked` are normally answered earlier by Platform (`organisation.entry` refuses them). The query still handles them, because it must be correct on its own.

## F. `Shown`: what is included

| Field | Meaning | Source |
|---|---|---|
| `asKnownAt` | the ledger boundary read at | `CoverageKnownAtAnswer::closedThroughMicros()` |
| `coverage` | the periods the membership covers | C2 `coverage` |
| `inForce` | the periods it was in force | C2 `inForce` |
| `suspended` | the periods it was suspended | C2 `suspended` |
| `pendingResignations` | §G | the scheduled-resignation store |

**Not included in this increment:**
- **The end kind** (resignation, exclusion, death, legacy). It is recorded on each End fact, but **no published read gives it**: C2 does not carry it, and `Resolution` deliberately ignores it (`EndKind`: "Resolution never reads it", contract §18). Deriving "the kind of the end that applies to this period, as known at τ" across annulments, voids and corrections is a design question, **open point P-1**. A period's end date is visible in the intervals.
- The membership id, the person reference, provenance, who decided, and decision times: internal or unnecessary for this outcome.
- Anything about other people, the organisation's units, or standing.

## G. Pending resignations

- **Included:** the person's declarations whose state is `scheduled`. For each:
  - its declaration id (opaque);
  - its declaration date;
  - its effective date.
- **Source:** `MemberRepositoryPort::findByHolder(O, R)` gives the membership id (C2 keyed by person does not return it), then `ScheduledResignationStorePort::forMember(O, MemberId)`.
- **Limitation, stated:** declarations are held **outside the ledger** (MI-4), and the store keeps only each declaration's current state, without recording-time history for its transitions. So they **cannot be reconstructed "as known at" a past instant**, and they are read just after C2, so they may be very slightly newer than `asKnownAt`. **This increment therefore labels them "current declarations"**, not part of the `asKnownAt` picture.
  - That is why no past `asKnownAt` is offered at all (§C): offering one would show periods from the past next to declarations from now.
  - Whether historical reconstruction is ever needed is **open point P-2**.
- **Not included:** "can still be withdrawn". Whether a declaration can be withdrawn is decided at ledger time with the organisation's date (`ScheduledResignationStorePort::withdraw`, D-239), which needs PL-13, and withdrawing is an act (excluded, §I).

## H. Privacy and security

- The only person whose data can be returned is R, obtained from the session through R-1. The query has no parameter that names a person or a membership.
- The only organisation is the request's (`WorkingOrganisationPort`); C2 refuses a mismatch (`CROSS_ORGANISATION`).
- No internal ids beyond the opaque declaration id; no provenance; no other member's data.
- Read only: no Membership fact, declaration or Identity record is written. One existing side effect stays as it is and is out of M-S1's control: Identity may create the Person record on an account's first use (D-226, I-4 note N-1).
- Nothing new in security architecture: entry, binding and isolation are Platform's and Identity's existing guarantees.

## I. Excluded

- Resigning now, scheduling a resignation, withdrawing one: they need `AuthorityCheckPort`, which is unbound in production until S3-1e.
- Admission, the application journey; any new status, standing, eligibility or authority rule.
- PL-13 (the calendar) and any "today" judgement; S3-1e; S3-1d-4.
- Newsletter, Forum, Organisation S4, Reference Geography.
- PBDIGIT-412; any Identity change.
- The screen (Session B, after this contract is accepted, P-14).
- Migrations (none are needed); production.

## J. Proposed delivery and verification (for the later implementation plan; not authorised)

- **Delivery:** one authenticated `GET` route behind `organisation.entry`, returning the answer as JSON with an explicit `outcome` field. The exact route name and HTTP status codes are to be fixed in the implementation plan (**open point P-3**).
- **Tests, test-first:**
  - **unit:** each outcome of §E; no "today" field ever present; no other person reachable; declarations shown only in state `scheduled`;
  - **PostgreSQL** (isolated harness): a real I-3 binding plus a real S2 admission gives `Shown` with the person's own periods; another organisation's member is never returned; nothing is written;
  - **HTTP:** entry required; another account sees only its own answer;
  - **architecture:** the new adapter recorded in the ratchet and a boundary test (§B);
  - **contract fixtures** for Session B.
- **Developer guide** under `developer_guide/membership/`. **No administrator action** (no migration, no setting).

## K. Open points (for the Principal)

| # | Point | Proposed for this increment |
|---|---|---|
| P-1 | The end kind is not available through any published read; deriving the applicable End across annul, void and correct needs design | **exclude** it from this increment; design it separately if the member page needs it |
| P-2 | Pending resignations cannot be reconstructed as known at a past instant | show them as "current declarations"; offer no past `asKnownAt` |
| P-3 | Route name and HTTP status mapping | fix in the implementation plan |
| P-4 | The Membership→Identity adapter is a new cross-context dependency | accept it with this contract; recorded in the ratchet and a boundary test at implementation |

**Acceptance of this contract would mean:** these semantics are fixed for the first M-S1 increment, the open points P-1 … P-4 are answered, and the directions of 2026-11-26 are recorded as a decision. **It would not authorise implementation:** that needs a separate go.

**Traceability:** readiness review `2026-11-26-m-s1-my-membership-readiness-review.md` · plan `2026-11-18-four-area-…` §4.1 · consumer requirements §M-S1 · D-160, D-194, D-210 (C2), D-219, D-226, D-239, D-287, D-351, D-356, D-363, D-365 · K-5 · P-14 · MI-4 · I-TDD-02 §7 · code: `CoverageKnownAt.php`, `PublishedLanguage/CoverageKnownAt*.php`, `CoverageInterval.php`, `Ports/{ScheduledResignationStorePort,MemberRepositoryPort,WorkingOrganisationPort,LedgerBoundaryPort}.php`, `Domain/Organisational/{EndKind,ScheduledResignation,ResolvedPeriod}.php`, `Identity/Application/ActingRef.php`.
