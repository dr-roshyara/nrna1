# First value increment: implementation path reconciliation (candidate)

| | |
|---|---|
| **Status** | **CANDIDATE for the Principal's review.** Planning only: it decides nothing, authorises nothing, and changes no register, status, backlog or decision. |
| **Commission** | Principal, 2026-11-26: reconcile the implementation path for the first complete value increment (two prompts; their deliverables merged into this single document, as the second prompt asks: "do not create multiple competing plans") |
| **Author** | Session A (read-only research). Not independently reviewed. Same model family as the sessions that wrote much of the evidence |
| **Authority** | The decision register, D-351 (order) and the accepted designs win wherever this document differs |

## 1. Executive summary

**The goal:** in development and test, a root-level organisation **establishes members** in the new Membership model and an **authorised editor sends a root-unit newsletter** to them through a new, controlled Communication capability, with evidence.

**Where we stand (verified):**
- the identity and entry foundation is done (I-3, I-4 accepted);
- Governance can answer "is this person the designated editor of series S for the root unit on day d" (S3-1d-2, accepted);
- the Membership kernel and lifecycle exist (S2 accepted with conditions);
- **but nothing reaches the new Membership record, no Organisation capability exists beyond the root unit's identity, and no Communication context exists at all.**

**The smallest path (within D-351):**
1. Principal decisions (§19), and send the U-3 brief.
2. S3-1d-4, the "good standing" rule (plan approved; only the go is missing). **This is the recommended next increment.**
3. In parallel as a document: the **PL-13** minimum organisation calendar plan.
4. S3-1e: Governance's admission authority, designed with the attestation needed for import, **and the missing `manage-claims` act kind**.
5. Membership entry by **attested import** (recommended first route).
6. The two D-354 Organisation capabilities: the **member contact profile** and the **interim root audience**.
7. **Newsletter R1** (a new bounded context).
8. One end-to-end journey test, then milestone acceptance.

**Four findings change the earlier picture:**
1. **Governance has no `manage-claims` act kind in code.** Identity's claim operations need it (D-196), so no officer can be issued a claim code through a real authority answer.
2. **Imported members without a term start lapsed** (D-177 §3, D-342). Lapsed members **do not receive newsletters** (D-161). An import without terms produces an empty newsletter audience.
3. **Members do not need accounts to receive the newsletter.** Delivery goes to the organisation's contact profile (D-354, D-113). Claim codes and binding are needed for the **officers who act**, not for the recipients.
4. **The newsletter's delivery address belongs to Organisation, not Identity** (D-354, D-101, D-102). Identity owns only the login address, and nothing but security notices goes there (D-179). *(This corrects a statement in the commission.)*

## 2. Target milestone (development and test)

A root-unit organisation can:
- (a) establish members through one authorised, traceable entry route;
- (b) hold their contact details in its own person profile;
- (c) determine the root-unit audience under the accepted rule;
- (d) let the designated editor write an issue and send it under D-58;
- (e) deliver and record the outcome, with evidence;

all within organisation isolation and the accepted context boundaries, proven by an integrated test journey. **Production is a separate step (§15).**

## 3. Current verified starting state

| Area | State | Evidence |
|---|---|---|
| Identity | Person, organisation reference (I-1), claims issue/replace/revoke (I-2, `TESTED_AWAITING_REVIEW`), redemption and binding (I-3, accepted D-327), R-1 and Platform's real bindings check (I-4, accepted D-365). **No route calls the claim operations.** **I-6 bootstrap claims not built** | register ID-02 … ID-05, ID-10; `app/Contexts/Identity` |
| Platform | registry, organisation entry with the real bindings check, organisation databases, outbox relay | D-365; guides `platform/06`, `09` |
| Membership | S2 kernel and lifecycle; C2 `CoverageKnownAt` (by membership id or person reference, at τ); `OrganisationCalendar` port unbound; `AuthorityCheckPort` unbound; **no route reaches the ledger**; **no new-model import use case** (the import classes in `Application/Services` are the frozen legacy module, D-331) | MEM-01, MEM-05, MEM-06, MEM-16; PBDIGIT-401 (`AdmitMemberHandler.php:49-62`; `Provenance::attested` has no caller) |
| Governance | organs, offices, terms, resolutions, persistence, knowledge boundary; AuthorityCheck **only for the root-unit newsletter editor** (`FunctionalAct::sendNewsletter`); **no `manage-claims` act kind** (search: only Identity refers to it); **no "admit member" part type** (`PartType`: create-office, appoint, end-term, designate-editor, designate-moderator) | D-359, D-362; `app/Contexts/Governance/.../PartType.php` |
| Organisation | **only** `Application/Published/RootUnitIdentity` (root unit id derived from the organisation id). No calendar, no person profile, no audience | `find app/Contexts/Organisation` |
| Communication | **does not exist.** The legacy newsletter is frozen by default (D-310, D-312) and may not be extended (D-331) | `app/Contexts` listing; `config/newsletter.php` |
| Architecture | ratchet and boundary tests for Identity and Platform; full Architecture suite 399 with 4 known failures (2026-11-26) | DEVELOPMENT-STATUS test table |

**Not inspected:** CI configuration (whether these guards run in CI was not verified).

## 4. Accepted sequence (D-351) and how the milestone sits in it

D-351:
1. S3-1d ∥ I-4;
2. S3-1e + Membership completion;
3. Newsletter R1 (root unit);
4. Organisation S4;
5. Newsletter R2;
6. Forum.

D-356 puts PL-13 **before** S3-1e and R1. D-354 puts its small Organisation capability **before S4**, as a prerequisite of R1.

**The milestone is steps 1–3 of D-351**, with PL-13 and D-354 inserted where those decisions place them. Organisation S4, R2 and Forum are outside it. Nothing here reorders D-351.

## 5. Discrepancies between the register and the decisions

| Row | Problem | Proposed correction (§20) |
|---|---|---|
| COM-01 | depends on ORG-06 (S4) and says "blocked (S3, S4)": that is R2's dependency, not R1's | split R1 (root unit) from R2 (lower units and named capacities) |
| COM-02 | opt-out (D-151) is part of R1, but the row hangs on COM-01 as a whole | depend on the R1 row |
| — | **no row** for D-354's two Organisation capabilities | add two ORG rows |
| — | **no row** for Governance's `manage-claims` act kind (D-196), on which ID-03 depends | add a GOV row |
| PL-13 | correct (D-356), but not marked as the early dependency it is | annotate consumers |
| MEM-05 | depends on "GOV-01 … GOV-04"; S3-1e (GOV-05) and PL-13 are missing | add GOV-05, PL-13 |
| MEM-16 (import) | the attester's authority and the contact-detail hand-over are not dependencies | add GOV-05 (attestation, if DM-2 = A) and the ORG contact row |
| MEM-07 (application) | sits on the path implicitly | mark outside milestone 1 (if DM-1 = import) |
| ID-10 | I-6 bootstrap claims are a **production** prerequisite for real officers | annotate as a production gate |
| §2 of the register | the milestone is not represented | add the milestone and its path (§20) |

## 6. Identity: what the milestone needs

| Capability | Needed for the milestone? | Why |
|---|---|---|
| R-1 and Platform's bindings check | **yes, done** (D-365) | the admitting officer and the editor act as themselves |
| Claim issuance (I-2) with a real authority answer | **yes, for officers** | an officer becomes bound only by redeeming a code; issuing one needs Governance `manage-claims` (D-196), **not implemented** |
| Redemption and binding (I-3) | **yes, for officers; done** (D-327) | — |
| Binding for **members** | **no** | the newsletter goes to the organisation's contact profile (D-354, D-113) |
| Bootstrap claims (I-6) | **production only** | the first officer of a real organisation; in development and test, an officer's binding can be made through I-2/I-3 with the registrar-recorded authority (decision DM-6) |

## 7. PL-13: the minimum organisation calendar

- **Accepted (D-356):** the mapping between Governance's `Day` and the organisation's calendar date, and "today" for the organisation; a small Organisation capability, before S3-1e and R1; **no informal date conversion**; its exact contract needs its own EP-01 plan. D-336's refusal of days before registration comes with it.
- **Consumers in the milestone:**
  - S3-1e (the admission day);
  - the editor check (`AuthorityCheck` takes a `Day`);
  - Membership admissions and the scheduled steps (`OrganisationCalendar`, unbound);
  - the audience's τ and day for R1.
- **Proposed minimum scope:**
  - **owner:** Organisation;
  - **calendar:** one time zone per organisation;
  - **operations:** `today(O)` and `dayOf(O, instant)`;
  - **contract:** a published query consumed through each consumer's own port (Membership already has `OrganisationCalendar`);
  - **refusals:** unknown organisation, and a day before registration.
- **Not in scope:** holidays, working days, schedules, recurring events.
- **Open for the plan, possibly a Principal decision (DM-7):** where the organisation's time zone comes from (recorded at founding? by whom?). Not invented here.

## 8. S3-1d-4: the "good standing" rule

- **Accepted:** the rule is D-161 as an overridable platform default (D-168): members in force and not suspended may receive newsletters. Written organisation rules can override it only once S3-2 can record them. D-347 builds the K-7 query `ParticipationRuleAsAt` in Governance S3-1d, on the same `governanceClosedThrough`.
- **Communication** applies it as the audience filter (D-213 (1), D-347). It never redefines it.
- **State:** the plan is approved (S3-1d plan item 4); not started; **only the go is missing.** No rule decision is open for release 1.
- **Its time dependency:** the τ and day of the send, which is why PL-13 matters for R1.

## 9. S3-1e and D-355: admission authority

- **Accepted (D-355):** in release 1 an admission is decided by a competent organ's recorded resolution. Each admission is a part, AuthorityCheck answers from that part's competence evaluation, and delegation comes later (S3-2). **S3-1e needs an "admit member" part type in Governance** (not designed).
- **Proposed S3-1e scope for the milestone:**
  1. the "admit member" part type, naming the person reference, admission date and term (design; mirrors D-361's designate-editor fields);
  2. AuthorityCheck answering Membership's `AuthorityCheckPort` from that part (the Membership-side wiring, MEM-05);
  3. **the `manage-claims` act kind (D-196)**, so officers' claim codes can be issued on a real authority answer;
  4. **if DM-2 = A:** the same mechanism authorises an **attested import** (an organ's resolution attests the register).
- **Depends on** PL-13 (the day) and S3-1d (the knowledge boundary, done).
- **Transactions and audit:** as the existing Governance and Membership patterns (one transaction per command; decision log; ledger). No new aggregate is proposed in Membership.

## 10. First entry route: import or application

| Criterion | **A: attested import (PBDIGIT-401, MEM-16)** | B: application and admission (PBDIGIT-402, MEM-07) |
|---|---|---|
| Real onboarding | **fits:** the first customers already have member lists ([PA] 2026-11-21) | new members only |
| Decisions already taken | Option A (D-341), D-342 … D-346 | almost none (A-1, B-1, B-2, C-2, Q-207 open) |
| Decisions still open | who attests and with what evidence; duplicates; bad rows (OQ-401-1, 2, 4 do not affect a root-only milestone) | five procedure decisions, then design |
| Applicant identity | not needed (members need no account) | the applicant must sign in (I-4) or apply on paper (B-3 open) |
| Governance | attestation authority (DM-2) | S3-1e per admission |
| Size | medium | large (procedure, steps, screens) |
| Reaches the newsletter | yes, **if rows carry a term or a rules basis** (D-346); otherwise members start lapsed and are excluded (D-161) | yes |

**Recommendation: import first (DM-1 = A); application after the milestone.** The import must record each member's contact details for the newsletter; that is a hand-over to Organisation's person profile (DM-5), not a Membership field.

## 11. "Membership completion" for this milestone

- **In:** the new-model attested-import use case with attested provenance; the authority answer (MEM-05 through S3-1e); the hand-over of contact details to Organisation; the C1/C2 facts the audience reads.
- **Out:**
  - the application journey;
  - M-S1 (contract candidate exists, off the path);
  - the resignation acts;
  - scheduled-resignation executors (MEM-06: affect correctness of later audiences, not the first send; revisit after PL-13);
  - the membership card, history and administration screens;
  - PBDIGIT-410, 411, 412.

## 12. D-354: two Organisation capabilities

D-354 confirms both:

**(a) Member contact profile**
- **Owner:** Organisation (D-101).
- **Data:** name and contact e-mail as the organisation holds them.
- **Write:** from the import hand-over (DM-5), later from the application.
- **Read:** a published query by person reference, for Communication's delivery only.
- **Privacy:** never leaves the organisation; Communication stores only what a delivery record needs.

**(b) Interim root audience** (D-114, D-344: everyone belongs to the root unit until a placement act)
- An Organisation query in the shape of K-4 `MembersOfScopeAsAt(root, τ)`, built on Membership's published C1/C2 (coverage, `inForce`, `suspended` at τ).
- Communication applies K-7 (§8) and opt-outs.
- **Communication never reads Membership** (M-TDD-01 rev 4: "Communication and Deliberation never read Membership").
- S4 replaces or extends it; lower units are R2.

**Gap:** no backlog item and no register row exists for either (§21).

## 13. Newsletter R1: a new bounded context

**Scope:** root unit only; audience = D-213 (1) members filtered by K-7. Named capacities (D-213 (2)) and lower units are R2.

| Aspect | R1 minimum | Source |
|---|---|---|
| Series | identified by the `seriesRef` used in Governance's designate-editor part; root-unit scope | D-57, D-58, D-361 |
| Issue | content, author (R-1), state (draft → sent); one send per issue (idempotent) | D-158 design |
| Editor authority | `FunctionalOfficeAuthorityCheck::check(O, R, sendNewsletter(series, root), today)` at send; **no extra approval step** | D-58, D-352, D-362 |
| Audience | frozen at one moment from Organisation (§12 b) plus K-7, minus per-series opt-outs | M-TDD-01 rev 4 (Newsletter row); D-151, D-213 |
| Opt-out | per series, re-subscribe; editors see counts only | D-151 |
| Delivery address | Organisation's contact profile (§12 a) | D-354 |
| Delivery | a port in Communication, with an adapter over the application's mailer; recipient validation; outcome per recipient; retries; no duplicate sends | — (no provider chosen; the existing mail configuration is reused through the adapter) |
| Evidence | per issue: the authority answer (citation), audience size and τ, per-recipient outcome; no other person's data to editors | D-202 pattern (S3-1d-2) |
| Persistence | the organisation's own database; dev/test migrations under the approval control (PL-05) | D-222, D-288 |
| Legacy | not touched; frozen (D-310, D-331) | — |

**Architecture:**
- Domain: Series, Issue, OptOut, Dispatch.
- Application: write, send, opt out.
- Ports: editor authority, audience, contact, delivery, calendar.
- Adapters in Communication Infrastructure over the published contracts.
- Guards: the same kind as Identity and Platform (no reads of other contexts' tables; recorded imports).
- **Size: large.** It should be delivered in slices: (1) series and issue with the editor check; (2) audience and opt-out; (3) delivery and evidence.

## 14. U-3: legal dependency

- **State:** D-353 decided that counsel's review is to be commissioned now. The brief `docs/publicdigit/reviews/2026-11-23-u3-newsletter-legal-review-brief.md` is prepared but **not sent** (COM-03). Recording D-353 is not evidence that counsel was contacted.
- **Development and test do not wait** (D-353). **Production sending stays blocked** until counsel's answer is recorded and the Principal authorises sending.
- **Recommendation:** the Principal sends the brief now. It has the longest lead time.

## 15. Production gates (not development prerequisites)

- the signed migration baseline (D-288, PL-06);
- Identity C-1 … C-3 and PI-17b (D-327);
- I-6 bootstrap claims for a real organisation's first officers;
- U-3 counsel answer and sending authorisation (D-353, D-310);
- production approval of each slice;
- operational readiness (PBDIGIT-351, QA-09).

## 16. Dependency graph

```
DECISIONS (DM-1 … DM-8) ─────────────────────────────┐
U-3 brief sent ─────────────────────────────── (production only)
S3-1d-4 K-7 ───────────────────────────────────────────────┐
PL-13 plan → PL-13 build ──┬──────────────┐                 │
                           ▼              ▼                 │
              S3-1e (admit part, manage-claims, attestation)│
                           ▼                                │
              Import (MEM-16) ──► D-354(a) contact profile  │
                           ▼                                │
                      D-354(b) interim root audience ◄──────┘
                           ▼
              Newsletter R1 (slices 1→2→3) ◄── S3-1d-2 (done), PL-13
                           ▼
              End-to-end journey test → independent review → acceptance
```

## 17. Critical path

DM-1/2/5/6 → PL-13 (plan, build) → S3-1e → import plus contact hand-over → D-354(b) → R1 slice 1 → slice 2 → slice 3 → journey test.

S3-1d-4 must be done before R1 slice 2.

## 18. Parallel work (kept small for a solo developer)

| Parallel item | Why it is safe |
|---|---|
| S3-1d-4 implementation ∥ PL-13 EP-01 plan | one is code, the other a document |
| S3-1e design ∥ PL-13 build | design document versus code |
| U-3 with counsel | external, throughout |

**Everything else is sequential: one implementation slice at a time.**

## 19. Principal decision matrix (only genuine decisions)

| # | Question | Options | Recommendation | Blocks dev? | Blocks prod? |
|---|---|---|---|---|---|
| DM-1 | First entry route | A import · B application | **A import** (real onboarding; most decisions taken) | yes | — |
| DM-2 | Who attests an imported register | A a competent organ's resolution part (same mechanism as D-355) · B the founding registrar from evidence (extends D-148) | **A**: one Governance mechanism for admission and attestation; no assumed authority (D-167) | yes | — |
| DM-3 | Import duplicates and bad rows | duplicates: refuse and report / hold; bad row: stops itself / whole import | **refuse and report; a bad row stops only itself** | yes | — |
| DM-4 | Imported members without a term start lapsed and receive no newsletter | accept / require terms or a rules basis (D-346) for the pilot register | **accept D-342/D-346 as they are**; the onboarding guide tells organisations to supply terms or file their open-ended rule | no (clarity) | — |
| DM-5 | How contact details reach Organisation | explicit Membership → Organisation hand-over contract (like D-343) / Organisation imports them itself | **explicit hand-over contract** | yes | — |
| DM-6 | How officers get bound in dev/test | real `manage-claims` in S3-1e plus I-2/I-3 / test fixtures only | **real `manage-claims` in S3-1e**; I-6 stays a production gate | yes | I-6 yes |
| DM-7 | Source of an organisation's time zone (PL-13) | recorded at founding / set later by an authorised act / platform default | decide in the PL-13 plan; **no recommendation without the plan's analysis** | yes | — |
| DM-8 | R1 scope | D-213 (1) only, opt-out included, no approval step | **yes as stated** (R2 and capacities later; D-58 has no approval step) | yes | — |
| — | Send the U-3 brief | action, not a decision | **send now** | no | yes |

## 20. Proposed register reconciliation (Stage 2, not done here)

1. **COM-01:** retitle to "Newsletter R1: root-unit series, issues, editor check, frozen audience, delivery, evidence". Dependencies: PL-13, GOV-04 (S3-1d-2 done, S3-1d-4), ORG-10, ORG-11. Status `NEEDS_TACTICAL_DESIGN`.
2. **New COM-07:** "Newsletter R2: lower-unit scopes and named capacities (D-213 (2))". Dependencies: ORG-06 (S4), COM-01.
3. **COM-02:** depend on COM-01 (R1).
4. **New ORG-10:** member contact profile (D-354 a). **New ORG-11:** interim root audience (D-354 b, K-4 shape).
5. **New GOV-13:** the `manage-claims` act kind (D-196). ID-03 depends on it.
6. **GOV-05:** add the attestation part type if DM-2 = A (dependencies PL-13 and D-355 already recorded).
7. **MEM-05:** add GOV-05 and PL-13.
8. **MEM-16:** add GOV-05 (or the DM-2 outcome) and ORG-10; note the DM-4 consequence.
9. **MEM-07:** "outside milestone 1 (DM-1)".
10. **PL-13:** list its consumers (S3-1e, AuthorityCheck day, MEM-06, COM-01).
11. **ID-10:** I-6 marked as a production gate for real officers.
12. **§2 and DEVELOPMENT-STATUS §E:** the milestone and the critical path of §17.

No row is deleted, nothing is marked accepted or authorised.

## 21. Backlog gaps (recommended items; not created)

| Proposed item | Context | Outcome | Size | Critical path |
|---|---|---|---|---|
| PL-13 minimum organisation calendar | Organisation | today and day mapping per organisation | medium | yes |
| Governance `manage-claims` act kind | Governance | real authority for claim codes | small–medium | yes |
| S3-1e admission and attestation part types | Governance + Membership | AuthorityCheckPort answered | medium | yes |
| Member contact profile (D-354 a) | Organisation | contact query for delivery | medium | yes |
| Interim root audience (D-354 b) | Organisation | K-4-shaped audience at τ | medium | yes |
| Import contact hand-over contract | Membership → Organisation | contact details reach the profile | small | yes |
| Newsletter R1 (replaces the stale epic PBDIGIT-406 for R1) | Communication | three slices (§13) | large | yes |
| Milestone journey test | cross-context | end-to-end evidence | medium | yes |
| PBDIGIT-401 revision | Membership | new-model import use case per DM-1 … DM-5 | medium | yes |

## 22. Test strategy

- **Per slice, test-first:**
  - unit tests (domain, application);
  - contract tests for every published query;
  - PostgreSQL tests on the isolated harness;
  - HTTP tests where a route exists;
  - architecture tests (boundary and ratchet, no cross-context table reads).
- **Milestone journey test** on the isolated harness:
  1. found an organisation;
  2. record its organ and the editor designation;
  3. bind the officers through I-2/I-3 with the real `manage-claims` answer;
  4. import a register (with terms) through an organ's attestation;
  5. read the root audience;
  6. write and send an issue;
  7. assert the delivery records and the evidence;
  8. assert that a second organisation sees nothing.
- **CI:** to be verified and, if needed, decided separately (not inspected here).

## 23. Milestone acceptance criteria

The fifteen points of the commission, each proven by an executed test with kept evidence. In particular:
- an organ's resolution establishes members (attested import), with provenance;
- members with a term are in force; lapsed ones are not in the audience;
- the designated editor's send succeeds; anyone else's is refused (no software role, D-352);
- the audience comes from Organisation, filtered by K-7 and opt-outs, frozen at one τ;
- each recipient has a delivery outcome; the issue cannot be sent twice;
- organisation isolation holds;
- no context reads another's tables (guards green);
- the full Architecture suite has no new failure.

## 24. Recommended next increment

**Implementation: S3-1d-4 (K-7 `ParticipationRuleAsAt`).**
- The plan is approved and the rule is decided (D-161, D-168, D-347). Only the go is missing.
- It is small, on the critical path, and independently testable.

**In parallel, documents only:**
- the **PL-13 EP-01 plan** (it needs DM-7);
- the Principal's answers to **DM-1 … DM-6, DM-8**;
- **sending the U-3 brief**.

## 25. Evidence limitations

- No tests were run for this document; test results are the recorded ones from 2026-11-26.
- Read in part only:
  - M-TDD-01 rev 4 (the Communication rules quoted were verified);
  - the D-158 newsletter design (not re-read);
  - PBDIGIT-406 (not re-read);
  - PBDIGIT-401 and 402 (headers and open decisions).
- CI was not inspected.
- The D-210 (4) wording was not located verbatim. The rule that Communication never reads Membership is quoted from M-TDD-01 rev 4.

## 26. Scope and authorisation boundaries

This document authorises nothing. It does not change:
- the register, the status document or the backlog;
- the decision register;
- code, tests, guards, CI or migrations.

It was not staged or committed.

*(Pre-existing uncommitted files from the previous authorised step, the M-S1 contract and the MEM-12 correction, are unchanged.)*

**Traceability:** D-57, D-58, D-101, D-102, D-113, D-114, D-148, D-151, D-158, D-160, D-161, D-167, D-168, D-177, D-179, D-196, D-210, D-213, D-222, D-244, D-288, D-310, D-312, D-327, D-331, D-336, D-341 … D-347, D-351 … D-356, D-359, D-361, D-362, D-365 · M-TDD-01 rev 4 · PBDIGIT-349, 365, 389, 401, 402, 406 · register rows cited in §5 and §20.
