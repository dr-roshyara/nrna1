# M-S1 "My membership": readiness review (read-only)

**Date:** 2026-11-26 · **Author:** Session A, on the Principal's instruction (read-only validation and implementation-readiness review). This is a **self-review**: Session A built I-4 and wrote the M-S1 entries this report corrects. It is not independent, not human, and not a decision. · **Verdict:** **NOT READY — PRINCIPAL DECISION REQUIRED** · **Changes made during the review:** none (no code, tests, plans, backlog, register or status touched; this file is the saved report).

## A. Recommendation

**NOT READY — PRINCIPAL DECISION REQUIRED.**

**First, a correction of Session A's own earlier answer.** Session A had said M-S1 "needs no new decision" and only waited for the Principal's confirmation. **That was wrong.** It relied on roadmap row MEM-12, which says "M-S1 authorised 2026-11-18 (Option C)". That wording is a record error: it first appeared in Session A's register-sync commit `991d878f8` (2026-11-22). The primary records say the opposite (§B).

The technical foundations are in place: R-1 from I-4 (D-365), and Membership's published C2 query keyed by the person's reference. What is missing is an accepted contract and an authorisation, plus one small design piece (§D, G-1).

## B. The existing authorisation: there is none

- **The decision register** has no entry authorising M-S1. Its only mention is in D-327 (4), which lists M-S1 under "**not authorised**".
- **The 2026-11-18 session log, line 338:** "M-S1 stopped before any code … **Decision requested**." The "(Option C)" in that heading concerned how the stop was handled, not an authorisation.
- **The four-area readiness plan of 2026-11-18** (`docs/publicdigit/architecture/reviews/2026-11-18-four-area-integrated-implementation-readiness-plan.md`): row 7, "M-S1 contract design, then implementation: **not authorised**". §4.1 is a contract "**to settle before code**", which makes it a proposal, not an accepted contract.
- **What I-4 changed:** it removed the technical blocker (no R-1). It did not create an authorisation.

## C. User outcome and requirements

- **Who:** a signed-in person, inside the organisation they have entered (Platform's entry check), looking at **their own** membership.
- **Business questions** (consumer requirements, `2026-11-16-frontend-consumer-requirements-membership-geography.md` §M-S1):
  - Am I a member, and since when?
  - Until when does my current period run?
  - Am I suspended, and for which period?
  - Has my membership ended, and why?
  - Do I have a resignation pending, from which date?
- **Rules already accepted that the read must keep:**
  - "cannot be shown" is never presented as "not a member" (K-5);
  - only the person's own data;
  - "no membership recorded" only when an authoritative source answered and found none (§4.1).
- **Two questions not yet decided:**
  - **U-1, the acts.** The requirements also list resign now, schedule a resignation and withdraw one. `ResignMembershipHandler`, `ScheduleResignationHandler` and `WithdrawScheduledResignationHandler` all require `AuthorityCheckPort`, and **nothing provides it in production**; that is S3-1e. So the acts cannot be part of M-S1 now without S3-1e.
  - **U-2, "today".** "Until when does my *current* period run?" needs the organisation's own date. That is PL-13, which does not exist yet. It is undecided whether M-S1 shows only dated periods and "as known at" (no "today" judgement), or waits for PL-13.

## D. Bounded-context boundaries

- **Identity** gives the signed-in person's reference in O through `ActingRef::for(TenantId)` (I-4). It reads only and never matches by e-mail.
- **Platform** establishes O through the `organisation.entry` middleware (`OrganisationContext`), which now uses the real bindings check.
- **Membership** owns the facts:
  - `CoverageKnownAt::byPersonRefs(TenantId, list<PersonRef>, Instant)` exists, with refusals `BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER` and `CROSS_ORGANISATION`;
  - the end kind (`EndKind`);
  - pending resignations (`ScheduledResignationStorePort::forMember(TenantId, MemberId)`, keyed by membership id, which the C2 answer supplies);
  - the production source gate (`RegistryRoutedLedgerSource`) accepts registry-routed organisations.
- **Gap G-1, the small design piece:** Membership has **no way to obtain R-1** (no Membership code references `ActingRef`). The pattern that fits is the one approved for Platform under D-363: a Membership-owned port, with an adapter in Membership Infrastructure over Identity's `ActingRef`. It would be recorded in the boundary guard and the ratchet baseline. This adds a new cross-context adapter, which is an architecture act, so it needs approval rather than being slipped into implementation.
- **The values match:** Identity's reference is 32 lower-case hex characters, and Membership's `PersonRef` accepts any non-empty string.
- **No other risk found:** no legacy fallback, no Identity table access, no new status or standing rule.

## E. The read contract

§4.1 proposes `MyMembership(validOn, asKnownAt)`:

| Situation | What the person sees |
|---|---|
| R-1 answers NotBound | "not linked to this organisation" |
| R-1 answers Ambiguous or Unavailable, or C2 refuses | "cannot be shown" |
| an authoritative source answered and found nothing | "no membership recorded" |

The C2 periods come back with the end kind and pending resignations; `validOn` and `asKnownAt` stay separate; no new aggregate is needed.

**Status: PROPOSAL, not accepted.** It still fits the current code, with three points to settle:
- G-1 (how Membership obtains R-1);
- U-2 (what `validOn` means before PL-13);
- §4.1's own open point: whether pending resignations can be reconstructed "as known at" a past point in time.

## F. The smallest complete slice (proposal)

**In scope:**
- the read only;
- the Membership port and Identity adapter for R-1 (G-1);
- a `MyMembership` application query over C2, the end kind and pending resignations;
- one authenticated route behind `organisation.entry`, returning JSON;
- contract tests for Session B;
- the developer guide.

**Out of scope:**
- the three acts (they need S3-1e);
- the screen (Session B, only after the contract is accepted, P-14);
- PL-13, S3-1e, S3-1d-4, admission, the application journey;
- Newsletter, Forum, Organisation S4;
- PBDIGIT-412;
- production.

## G. Test plan (all proposed; none of these exist yet)

- **Unit, with fakes:**
  - a bound member gets their periods;
  - NotBound, Ambiguous and Unavailable each give the right answer;
  - each C2 refusal gives "cannot be shown", never "not a member";
  - "no membership recorded" appears only after an authoritative answer;
  - `validOn` and `asKnownAt` stay separate;
  - no other person's data is reachable;
  - pending resignations are included.
- **PostgreSQL** (isolated harness): a real I-3 binding plus a real S2 admission gives the member's own periods; organisation B's data is never returned.
- **HTTP:** the route needs entry into the organisation; another account sees nothing; an unbound account is refused.
- **Architecture:** the new adapter recorded in the boundary test and ratchet; a property guard for the M-S1 path (no e-mail, no legacy tables, no writes).
- **Contract fixtures** for Session B.

## H. Traceability

| Requirement | Accepted source | Implemented | Verified | Gap |
|---|---|---|---|---|
| R from R-1 only | I-TDD-02 §7; D-365 | yes (Identity) | tested | G-1: Membership has no port yet |
| Own data only | consumer requirements; PI-4 | partly (R-1 is O-only) | not for M-S1 | M-S1 test |
| C2 refusal is never "not a member" | K-5 | C2 refusals exist | C2 tested | M-S1 mapping |
| C2 by person reference | D-210 C2 | yes | tested | — |
| Pending resignations | S2 (D-240, D-287) | port exists | tested | "as known at" reconstruction: UNRESOLVED |
| "Current" period, "today" | — | — | — | U-2: UNRESOLVED (PL-13) |
| Member acts | D-194 | handlers exist | tested with fakes | U-1: production authority unbound (S3-1e) |
| Contract accepted | P-14 | — | — | PROPOSAL only |

## I. Risks

- **A record error, on Session A's part:** roadmap MEM-12, `DEVELOPMENT-STATUS.md` and Session A's last two answers present M-S1 as authorised. The review prompt did not allow editing records, so they were left; correcting them needs the Principal's go (K, decision 5).
- **Scope creep:** the acts look small but pull in S3-1e.

## J. Implementation recommendation (no go issued)

1. **Accept the M-S1 read contract**: §4.1, with G-1, U-1 and U-2 settled as in K below. Session A can write it up as a short contract document for acceptance.
2. **Then authorise** that read-only slice for development and test, on its own branch in its own worktree, test-first, the same way as I-4.

## K. Decisions for the Principal

1. **Scope (U-1):** M-S1 as **read-only**, with the acts deferred until S3-1e? *Recommended: yes.*
2. **"Today" (U-2):** M-S1 shows dated periods plus "as known at" and makes no "current" judgement until PL-13? *Recommended: yes.* The member sees "in force from 1 March 2026, open-ended", and the page does not claim "you are a member today".
3. **G-1:** a Membership-owned port with an adapter over Identity's `ActingRef`, following the D-363 pattern and recorded in the guards? *Recommended: yes.*
4. **Contract:** may Session A write the M-S1 read contract (§4.1 plus answers 1–3) for acceptance? Documentation only.
5. **Record correction:** may Session A correct MEM-12 and the status document, which wrongly say "M-S1 authorised"? Documentation only.

**Evidence inspected:** the decision register (D-327 (4)); `.claude/sessions/2026-11-18.md` line 338; the four-area readiness plan (row 7, §4.1); the consumer requirements §M-S1; `git log -S` for the "authorised" wording (`991d878f8`); `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` and `PublishedLanguage/CoverageKnownAt*`; `Ports/ScheduledResignationStorePort.php`; `Domain/Organisational/{PersonRef,EndKind}.php`; `Infrastructure/Organisational/RegistryRoutedLedgerSource.php`; the three resignation handlers (`AuthorityCheckPort`); a search showing no Membership reference to `ActingRef` and no route reaching C2.

**Traceability:** PBDIGIT-365 (MEM-12) · D-194, D-210, D-240, D-287, D-327, D-351, D-363, D-365 · K-5 · P-14 · I-TDD-02 §7.
