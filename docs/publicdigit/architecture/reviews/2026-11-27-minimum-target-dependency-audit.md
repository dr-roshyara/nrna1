# Minimum target dependency audit: Membership → Newsletter → knowledge-sharing Forum (root level), with a review of the calendar (PL-13) workstream

| | |
|---|---|
| **Status** | **READ-ONLY INVESTIGATION. It decides nothing, accepts nothing and authorises nothing.** No product code, migration, manifest, backlog status or branch was changed |
| **Commissioned** | the Principal, 2026-11-27: "Minimum Target Dependency Audit (read-only)" and "review Calendar as an existing workstream" |
| **Target** | the Principal's minimum: Membership → Newsletter → **knowledge-sharing forum at root level** (the Principal's words, 2026-11-27: "membership->newsletter->knoweledge sharing forum at root level") |
| **Method** | three independent read-only investigations (Membership; Newsletter and Forum; calendar and DB-4), each told to establish facts from code first. Session A then spot-checked the key claims in code and records. **[V]** = verified in code or decision text; **[I]** = inference |
| **Repository** | `election-flow-updated` (HEAD `4259d7038` when saved; P3a merged at `3ef8b165b`); the P2 worktree `organisation/pl13-p2-calendar-store` at `28fd4624e` |

---

## 1. Executive summary
- **The journey is mostly not built yet.** The existing work is the foundation, not the journey:
  - **Membership:** the new member register (the kernel, PostgreSQL store, standing read side) exists, tested. But **no route reaches it**, and **no real member can enter it** yet.
  - **Newsletter and Forum:** the new Communication and Deliberation contexts **do not exist**. Only their Governance prerequisites exist (the editor's authority, the participation rule).
- **Membership's dependency chain is the longest part.** The decided way the first members enter is an **attested import** (D-384, D-387 … D-392, D-413, D-414), not admission. That chain is the master plan's S-2b … S-5 with gates GB-1, GB-4 and GB-5, and none of it is authorised.
- **The calendar is genuinely needed, but only partly:**
  - **P2 and Governance's "today" are needed** for the newsletter's send-time checks (D-367), Membership's date bound (D-205 (1)) and the forum's posting rule (K-7).
  - **The existence boundary in `UnitsAsAt` (P3b-2, D-420) is NOT needed** for the minimum journey and can be deferred.
- **DB-4 is the root blocker of every runtime journey, not the calendar.** Nobody can sign in to act for an organisation until the pilot organisation is named and its registrar-address risk accepted. So nobody can:
  - record the calendar facts (D-416);
  - attest the member register (S-2a, S-4, S-5);
  - designate the editor or a moderator.
- **The Forum is outside the accepted Phase 1 plan.** D-411 §8 excludes "the Membership Forum"; D-351 orders it last. Including it is a scope change the Principal must record.
- **Shortest valid path, in one line:** record the new scope → DB-4 → finish the needed calendar (P2, P3b-1 "today", and the recording authority with S-6) → the member chain (GB-1, S-3, S-4, GB-4, GB-5, S-5, S-2b as needed) → Newsletter R1 (a new Communication context) → a root-level knowledge-sharing forum (a new Deliberation context).
  - **Some of these run in parallel:** the calendar code, S-3 and the Communication design do not wait on DB-4.

## 2. Existing capability (verified)
| Area | What exists | Reachable at runtime? |
|---|---|---|
| **Membership (new model)** | the `Member` aggregate with the full lifecycle (admit, end, renew, suspend, restore, scheduled resignation, held exclusion, annul, void, correct), `TimePoint`, `Provenance` (decision / rule / attested), the read side `CoverageKnownAt` (C2) and event `MembershipCoverageResolved` (C1), routed PostgreSQL adapters bound, organisation migrations `300100`–`301100` | **No.** No route, controller, job or command reaches it. `AuthorityCheckPort` and `OrganisationCalendar` are unbound [V]. The only live wiring is a push listener with no producer |
| **Governance (new model)** | organs, offices, terms, resolutions; recording pipeline; DecisionLog; AuthorityCheck for the **newsletter editor** (`FunctionalOfficeAuthorityCheck`, D-362); K-7 `ParticipationRuleAsAt` (D-368); `PositionKind::forumModerator`; S-1 registrar authority adapter (D-395); S-2a-1/2 attestation and its authority answer (D-402, D-410) | development and test only; GB-1 (`FiledDocuments`) unbound, so **no real recording** |
| **Organisation** | calendar P1 (D-394) and the published `OrganisationCalendarQuery`; `RootUnitIdentity`; **P2 in a worktree only** | the query is unbound on the main branch |
| **Calendar conversion** | `GovernanceDays` (P3a, D-422, merged) | no consumer yet |
| **Identity** | I-3 redemption and I-4 acting reference (D-327, D-365); ordinary claims (I-2) | **no bootstrap claim** (I-6): "Bootstrap claims are not handled here (I-6)" (`app/Contexts/Identity/Application/Ports/ClaimStore.php:21`) [V] |
| **Platform** | routing and isolation; founding steps (the code documents steps 1 and 2 centrally) | **founding step 6, the registrar's first sign-in, is absent** [V] |
| **Newsletter** | no Communication context [V]. The legacy newsletter exists and its sending is **frozen in code**, failing closed (`config/newsletter.php:20`, `app/Services/LegacyNewsletterFreeze.php:18`) [V] | legacy only, frozen |
| **Forum** | no Deliberation context [V] | — |

## 3. Missing capability (what the minimum journey genuinely needs)
**Membership** (to have real members in good standing):
- **GB-1:** the `FiledDocuments` binding, so the registrar can record for real.
- **S-3:** the Organisation person record and contacts (D-392, D-413). It is also the source of newsletter addresses (D-354).
- **S-4:** `RecordAttestedMembership` (D-406). The kernel gaps it must close:
  - an attested provenance that carries the G-4 citation and the basis reference;
  - an architecture allowlist (R8) extension;
  - a new act or port;
  - the 1970-day ↔ Governance-day bridge, through `GovernanceDays`.
- **GB-4:** the by-package read (D-403).
- **GB-5 / MEM-12:** a Membership read contract (M-S1 is only PROPOSED).
- **S-5:** the import coordinator, with held rows (D-414).
- **S-2b:** the standing determination, if the pilot register has rows without a term (D-384, D-390).

**Newsletter R1** (a new Communication context):
- series, issue, send;
- at send time, the editor's authority on the send's day (D-367, D-362) and the audience (K-4 ∩ K-7 at one τ, minus opt-outs, D-151);
- addresses from Organisation (D-354, after S-3);
- delivery records;
- reuse only Laravel mail and queue behind an adapter (PBDIGIT-406).

**Also needed for the newsletter:**
- **an audience-by-scope query:** today K-4 doesn't exist, and C2 looks up only given keys (at most 1000) [V];
- **D-368's F5 and F6,** before the first consumer of K-7.

**Knowledge-sharing forum, root level** (a new Deliberation context):
- **The minimum is a read-only root forum,** which D-150 allows: a forum without a moderator is read-only.
- **Posting** additionally needs K-7 (exists) and moderator coverage (S3-1d-3, deferred by D-360).

**People (the human chain):**
- **S-6:** I-6 plus founding step 6. **Blocked by DB-4.**
- **Further sign-ins:** editors and moderators need ordinary claims, which need a `manage-claims` holder (G-3, not authorised).
- **The alternative:** the registrar designates themselves (D-391, with G-2), which avoids G-3 but not DB-4.

## 4. Dependency map (only what the minimum journey needs)
```
DB-4 (name the pilot, accept its risk) ──▶ I-6 go ──▶ S-6 registrar first sign-in
                                                     │
              ┌──────────────────────────────────────┼─────────────────────────────┐
              ▼                                      ▼                             ▼
  D-416 calendar-recording authority        GB-1 real recordings          designate editor / moderator
  (needs P2 merged)                         (FiledDocuments)              (S3-1d-2 done; G-2 if self; G-3 for claims)
              │                                      │
              ▼                                      ▼
  organisation has a time zone & existence   S-2a attestation (done) ─▶ S-4 RecordAttestedMembership ◀─ P3a (done) + P2 "today" (D-205 (1))
              │                                      ▲                  │
              ▼                                      │                  ▼
  P2 today() ─▶ P3b-1 Governance "today"     S-3 person record     GB-4 + GB-5 ─▶ S-5 import ─▶ members in good standing
              │        (Day for checks)         & contacts ─────────────────────────────────────┐
              ▼                                                                                   ▼
  Newsletter R1 (Communication): editor authority at send day (D-367) + audience K-4∩K-7 + addresses (D-354)
              │
              ▼
  Root knowledge-sharing forum (Deliberation): read = belonging (K-4); post = K-7 on "today" + moderator (S3-1d-3)
```
**Not on the path:**
- P3b-2 (`UnitsAsAt` existence boundary, D-420);
- MEM-06 executors;
- Organisation S4 units;
- placement;
- Geography;
- fees;
- Newsletter R2.

## 5. Minimum target gap analysis
| Capability | Built | Gap | Blocked by |
|---|---|---|---|
| **Membership** | the kernel, store and read side | entry path (S-3, S-4, S-5, S-2b), a read contract (GB-5), authority wiring (GB-1) | authorisation of each slice; P2 for S-4's date bound; **DB-4** for any real recording |
| **Newsletter** | Governance's editor authority and K-7 | the whole Communication context; K-4 audience; D-354 contacts; send-time "today" | S-3, S-5, P2 + P3b-1, S-6/**DB-4**; production also needs counsel (D-353, COM-03 brief **not yet sent**) |
| **Forum (root, knowledge sharing)** | `forumModerator` position kind, K-7 | the whole Deliberation context; forum identity (ARB-1, proposal only); moderator coverage (S3-1d-3) for posting | **the scope decision** (D-411 §8, D-351); S-6/**DB-4**; members (S-5) |

## 6. Calendar (PL-13) workstream review
**Inventory, status verified in git:**

| Piece | Status | Quality evidence |
|---|---|---|
| P1 (domain, application, published query) | merged (`bef21b3a6`), accepted (D-394) | reviewed; follow-ups R-2 and R-3 still open |
| P3a `GovernanceDays` | merged (`3ef8b165b`), accepted (D-422) | all 3 652 059 days checked against PHP, 0 mismatches; the follow-up was self-verified |
| P2 (PostgreSQL store, IANA rules, database clock, `today()`, provider) | **worktree only** (`28fd4624e`); review done, all 10 findings fixed; **not accepted, not merged** | review ACCEPT WITH CHANGES (P2-1 major, fixed); 40 PostgreSQL tests; regressions green; the follow-up `f9fbe620f` is self-verified, not re-reviewed |
| P3b (Governance `OrganisationDays`, two-phase `UnitsAsAt`, D-420) | not authorised | plan accepted (D-421) |
| `CalendarAuthority` (D-376, D-416) | port only; no implementation anywhere | planned with S-6 |

**Who uses the calendar at runtime today:** **nobody** [V]. `GovernanceDays` and `OrganisationCalendarQuery` are referenced only by their own files and tests. `InterimRootUnitsAsAt` still does **not** refuse days before registration (`InterimRootUnitsAsAt.php:26`); D-336 says this is deferred.

**Necessity for the minimum journey:**

| Piece | Needed? | Reason (decision) |
|---|---|---|
| P1, P3a | yes (done) | one legitimate conversion; no informal date (D-356) |
| **P2** | **yes** | the newsletter's authority and audience are checked on the organisation's "today" at send time (D-367, D-356); S-4's effective date cannot be later than the recording date (D-205 (1), D-406); the forum's posting rule K-7 takes a day [I] |
| **P3b-1: Governance `OrganisationDays.today`** | **yes** | the Governance checks (`FunctionalOfficeAuthorityCheck::check(…, Day)`, `ParticipationRuleAsAt`) need a `Day` from the organisation's today; no UTC or server date (D-239, D-356) |
| **P3b-2: two-phase `UnitsAsAt` existence boundary (D-420)** | **no, deferrable** | it protects Governance unit acts (`EstablishOrgan`, `AttachUnit`), which are not steps of sending or posting. **Building it before D-416 makes those acts refuse everywhere** (plan R-6). D-336 (2) allows the deferral "until" the calendar; D-356 couples the two, so **deferring P3b-2 is a recordable choice, not a violation** [I] |
| **`CalendarAuthority` (D-416)** | **yes, at runtime** | without it "no calendar fact can be recorded outside tests, so no organisation has a 'today'" (D-416). It is built with S-6, so it needs **DB-4** |

**If P2 and P3b were deferred altogether:**
- S-4 and S-7 stay blocked under D-411.
- Shipping the newsletter without them would conflict with D-356 and D-367.
- So **P2 and P3b-1 are not optional for this target.** Only P3b-2 is.

**Open calendar quality risks:**
1. The P2 follow-up is not independently re-reviewed.
2. Migration `500100` is not in the approval manifest (PBDIGIT-414), so it cannot run on protected databases.
3. The P2 follow-up was classified R1. That is arguably low for a schema added to every organisation's database, and the Principal may raise it.
4. The authoritative Architecture run happens only at merge.

## 7. DB-4 analysis
- **The requirement.** D-200 (4): a bootstrap claim (the registrar's first sign-in) may be issued "only if that risk is explicitly accepted for the organisation being set up, or setup waits".
- **The status.** D-385 accepts I-6 only "in principle". D-244 (4) still prohibits bootstrap claims. No pilot organisation is named.
- **What it blocks:** S-6, and through it **every human act of the journey**:
  - recording the calendar facts (D-416);
  - real recordings (GB-1);
  - the attestation behind the import (S-4, S-5);
  - designating the editor or a moderator;
  - sending;
  - moderating.
- **What it does not block:** building the code for the calendar, S-3, S-4, S-5, the Communication context and the Deliberation context, all for development and test.
- **Approved alternatives:**
  - **D-391** lets the registrar designate themselves (with G-2), which avoids G-3, **not DB-4**.
  - **Brief option B** (decide B-T1/B-T2 after Platform D-7) waits on D-7.
  - **No approved path avoids DB-4** [V]. Session A invents none.
- **The decision required (plain language):** "Which organisation is our first pilot, and do you accept, for development and test only, the risk that its registrar's address on file is wrong when we send the first sign-in link?" Then a separate I-6 go and an S-6 plan, which includes D-416.

## 8. Deferred work (not in the minimum target)
**Calendar and Membership extras:**
- P3b-2 (`UnitsAsAt` existence boundary);
- MEM-06 executors (scheduled resignation, held exclusion);
- Membership lifecycle extras: renew, suspend, restore, correct, void, death, pushed exclusions.

**Other contexts and capabilities:**
- placement (MEM-09);
- the digital card (MEM-10);
- the admission journey (MEM-07/08);
- fees;
- Organisation S4 units and hierarchy;
- Newsletter R2 (lower units, capacities);
- forum widening (Q-D1 … Q-D5);
- forum notifications (N-1, N-2);
- forum challenges (FOR-06);
- Geography features;
- PBDIGIT-415 (legacy member repair);
- EKS / KnowledgeOS work.

## 9. Risk analysis
- **Security and anonymity:** the journey touches no voting. Opt-out lists must not reveal names to editors (D-151).
- **Tenancy:** every new context must read and write only the routed organisation's database, as Membership, Governance and P2 do (D-233, D-339).
- **Privacy:** newsletter addresses come only from Organisation's contact profile (D-354), never the login address. The legal basis for sending (D-210 (4), COM-03) is open, and **the counsel brief is not yet sent**, which is a production blocker.
- **Architecture:** two newsletter dependency statements disagree (roadmap COM-01 versus FWJ-S7); the backlog items PBDIGIT-405 and 406 carry the superseded D-266 order. Membership's own `OrganisationCalendar` port (1970 days) and Organisation's query (Y/M/D) do not fit together; that only matters for MEM-06, which is deferred.
- **Persistence:** new organisation migrations (P2, S-3, Communication, Deliberation) all need manifest entries and the Human Arb Chief's signature before any protected run (PBDIGIT-414).
- **Delivery:** the critical path runs through **DB-4**. Everything else can progress in development and test.

## 10. Recommended execution sequence (each slice its own go)
| # | Slice | Business outcome | Depends on | Acceptance (summary) | Excludes |
|---|---|---|---|---|---|
| 0 | **Record the scope decision** (D-423) | the target is official: Membership → Newsletter → root knowledge-sharing forum; D-411 §8 and D-351 amended | the Principal | register entry; plan annotation | any implementation |
| 1 | **Accept and merge P2** (D-424 + merge go) | organisations can hold a calendar (once recorded) | P2 evidence; optional re-check of the fixes | main-tree Architecture: only the 4 known failures | P3b, `CalendarAuthority` |
| 2 | **P3b-1: Governance `OrganisationDays` (`today`, `existenceStart`)**, read-only port and adapter, **without** the `UnitsAsAt` change (plan amendment splitting P3b) | Governance checks can take the organisation's real today | 1 | contract tests; no other-context I/O inside the lock; planted fault | P3b-2 / D-420's `UnitsAsAt` change |
| 3 | **DB-4 → I-6 go → S-6 + D-416** (registrar first sign-in and calendar-recording authority) | a real person can act for the pilot organisation and record its calendar | DB-4 decision | sign-in end to end (development and test); time zone and existence recordable | production |
| 4 | **GB-1, S-3** | real recordings; person records and contacts | 3 (for real use), code can start earlier | per master plan | — |
| 5 | **S-4, GB-4, GB-5, S-5 (+ S-2b if needed)** | the first real members in good standing | 2, 4 | A-criteria of D-411 | admission journey |
| 6 | **Newsletter R1** (a new Communication context) | the editor sends to members in good standing | 2, 4, 5 | D-367 at send time; D-151; D-354 | R2; production (counsel) |
| 7 | **Root knowledge-sharing forum** (a new Deliberation context): read-only first (D-150), then posting with moderator coverage (S3-1d-3) | members share knowledge at root level | 0, 5 (+ S3-1d-3 for posting) | belonging-based read; K-7 posting | widening, notifications, challenges |

## 11. Decision gates for the Human Arb Chief
1. **Scope (D-423).** Add the root knowledge-sharing forum to the minimum target, amending D-411 §8 and D-351's order. Options:
   - (a) forum read-only first, posting later (recommended: D-150 allows it, and posting needs S3-1d-3);
   - (b) forum with posting from the start;
   - (c) keep the forum outside Phase 1.
2. **DB-4.** Name the pilot organisation and accept its D-200 (4) risk for development and test. **Nothing human in the journey can run without it.**
3. **P2.** Accept now, or after a short independent re-check of the fixes in `f9fbe620f`.
4. **P3b split.** Amend the accepted plan (D-421) to split P3b into P3b-1 (today, needed) and P3b-2 (the existence boundary in `UnitsAsAt`, deferred). Session A recommends the split. Deferring P3b-2 keeps D-336's restriction unenforced, which D-336 (2) permits only "until" the calendar. The split makes that deferral explicit and recorded rather than silent.

## 12. Recommended next GO (one slice; not authorised by this report)
**PL-13 P2 acceptance and merge** (gates 3 and 1 of §10).
- **Why first:** it is built, reviewed and fixed. It is the smallest step that converts existing investment into the main branch, and every later calendar step (P3b-1, D-416) builds on it.
- **Strictly the next implementation slice after it:** P3b-1, which needs the plan split in gate 4.

## 13. Contradictions found (documents versus code), reported, not reconciled
1. **The main-tree status files still say "Next: a P2 go".** P2's progress exists only in the unmerged worktree (`.claude/CONTEXT-publicdigit.md:18`, `DEVELOPMENT-STATUS.md:151`).
2. **The master plan rev 4 lists GB-3 as "NOT AUTHORISED".** The roadmap says `READY_FOR_AUTHORISATION` and P3a is merged, so the master plan is stale.
3. **Two dependency statements for the newsletter disagree:** COM-01 versus FWJ-S7.
4. **PBDIGIT-405 and 406 carry the superseded D-266 order.** PBDIGIT-406 still lists "K-5 (S3-1d)" as a blocker although D-362 delivered it.
5. **PBDIGIT-401 / MEM-16 and D-384 still list questions as open** that D-387 … D-390, D-413 and D-414 have since answered.
6. **Membership guides say "fail-closed until Governance S3".** In code the handlers are unresolvable (an unbound interface), which is fail-closed in effect but not by design.
7. **The master plan lists `sendNewsletter` as an S-7 dependency,** but it already exists in Governance.
8. **"No route reaches the new ledger" is true for HTTP.** A push listener is wired, but dormant with no producer.
9. **A minor point from the calendar investigation:** it described Platform founding as steps 1–5. The code documents steps 1 and 2 centrally. Either way, step 6 is absent.

## 14. Developer guide note (where this fits)
- **This report** is the read-only baseline for planning the minimum journey. It complements:
  - the master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (D-411);
  - the PL-13 plan `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` (D-421).
- **It changes neither.** Implementation guides stay per slice: `developer_guide/governance/24` (P3a), `developer_guide/organisation/03` (P2, in its worktree).
- **No runtime, migration or operational requirement** is introduced. No administrator action.

**Traceability:** D-58, D-114, D-150 … D-153, D-158, D-161, D-168, D-200, D-205, D-210, D-213, D-233, D-239, D-244, D-336, D-339, D-351, D-353, D-354, D-356, D-357, D-360, D-362, D-367, D-368, D-371, D-376, D-383 … D-395, D-402 … D-422 · master plan rev 4 (S-1 … S-7, GB-1 … GB-5, A-1 …) · PBDIGIT-398, 401, 405, 406, 414, 416.
