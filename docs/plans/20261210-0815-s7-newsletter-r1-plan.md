# S-7 Newsletter R1: the first Communication capability (EP-01 plan, Rev 2.2)

- **Status:** **PROPOSED, Rev 2.2 — for the Principal's decisions** (Rev 2.1 re-check: ACCEPT WITH CONDITIONS, text-only conditions applied here; no further re-review required by the reviewer). Planning only (D-547). **No implementation is authorised**; each slice needs its own GO.
- **Authority:** D-547 (GO for planning and read-only discovery, 2026-12-10). Rev 1 (`ad19350e1`) was reviewed: **REVISE** (`docs/publicdigit/architecture/reviews/2026-12-10-s7-newsletter-r1-plan-rev1-review.md`); the Principal chose "Rev 2, then short re-check".
- **Owner:** Session A. **Story (proposed):** PBDIGIT-446 (Q-11), a child of the epic PBDIGIT-406 ("Newsletter S6" = the tracker's S-7).
- **Baseline:** `election-flow-updated` at `ad19350e1`.

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 2.2 | 2026-12-10 | Answers the Rev 2.1 re-check (ACCEPT WITH CONDITIONS, S7R21-1 … S7R21-9; `docs/publicdigit/architecture/reviews/2026-12-10-s7-newsletter-r1-plan-rev21-recheck.md`), text only: **Q-15** (the retry tightening as an ARB-level decision); §7/§8 prerequisite rows (Q-4 before C-3; O-1 before C-2); Q-1 D-418 (3) quoted, (d) as an additive `now()`; Q-13 (c) the send act for create/draft/close; the crash window both sides; per-answer boundaries and D-367's K-7 clause; housekeeping; the A-9 note (§17c) |
| 2.1 | 2026-12-10 | Answers the Rev 2 re-check (VERIFIED WITH OBSERVATIONS, S7R2-1 … S7R2-6; `docs/publicdigit/architecture/reviews/2026-12-10-s7-newsletter-r1-plan-rev2-recheck.md`) and the Principal's reviewer's points on Rev 1 that Rev 2 did not yet cover (§17b): the three kinds of work (§4.1); layer rules (§4.2); snapshot vs delivery and late opt-out as a recorded suppression (§4.3); **no exactly-once claim**, worker claiming, transaction boundaries and the crash window (§4.4); privacy as architecture (§4.5); K-5's send-time meaning; Q-1 (d) a published Organisation "now" as an alternative; Q-13 lifecycle and withdrawal, and option (b); M-TDD-01 delivery states verbatim; the K-7 predicate moved to C-2 |
| 2 | 2026-12-10 | Answers S7P-1 … S7P-16 (§17): **Q-12** (K-5/K-7 cannot be called with Governance Domain types, D-408 → a Governance prerequisite story, with D-368 F5/F6, before C-2); **Q-13** (how a series exists in R1); Q-1 recommends a Communication-owned database-clock adapter (D-418, D-209); the send steps re-ordered; M-TDD-01's delivery states adopted; Q-4 framed as an ARB-level decision; operational prerequisites; tenant-isolation tests; a wider guard; **Q-14** (S-7's own no-entry-point constraint); the repeat-send meaning; citation fixes; full-path reclassification |
| 1 | 2026-12-10 | First draft (`ad19350e1`). Review: **REVISE** (1 blocker, 4 major; text only) |

## 1. Business capability
**An organisation's designated newsletter editor sends an issue of a root-level newsletter series to the organisation's members in good standing; every recipient is derived from authoritative standing at one moment; every delivery is traced; a failure is never reported as success** (master plan A-11, `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`:37; D-351 (3); D-367).

**R1 scope (D-351 (3)):** series and issues at the **root unit**; audience = members in good standing (D-161, D-168, D-213 (1)); **opt-out per series** (D-151); sender = the designated editor (D-58); recipient list frozen at sending; delivery records. **R2** (lower units; the D-213 (2) named capacities) is out.

**Synthetic pilot only; no real sending** (D-489 (3), (4); D-491; D-353: production sending stays blocked until counsel's answer is recorded and the Principal authorises it).

## 2. Background: what exists (verified)
**Communication does not exist.** No `app/Contexts/Communication/`; not in `docs/knowledge/schema/bounded-contexts.yaml` (`BoundedContextMapCompletenessTest` will require the entry in the same slice as the folder); `developer_guide/architecture/02_four_context_map_and_build_order.md`:23 "Newsletter (Communication) | none yet"; the new Newsletter is a **new build** (:39; PBDIGIT-406 :3).

**The legacy newsletter is not reused and stays frozen:** `app/Services/NewsletterService.php`:113–404 reads `members`, `users`, `election_memberships`, sends to `users.email` (the login address) and keeps opt-out on `members`/`users`; `app/Http/Controllers/Membership/OrganisationNewsletterController.php`:432–455 authorises by the admin role; sending frozen by default (`config/newsletter.php`:20; D-310, D-312, PBDIGIT-390); feature work frozen (D-331). S-7 touches none of it; its routes and tables stay distinct (`routes/organisations.php`:165–178 names are taken).

**The published reads S-7 needs:**
| Need | Contract (verified) | Owner | Callable by Communication today? |
|---|---|---|---|
| Members at τ | `Organisation\Application\Published\MembersOfScopeAsAt::membersOf(TenantId, string $unitId, int $tauMicros): MembersOfScopeAnswer` | Organisation (K-4a; D-543, D-546) | **yes, once listed (Q-6)** — Application `Published` types |
| The organisation-local date of τ | `OrganisationCalendarQuery::localDateAt(TenantId, int $epochMicros): LocalDateAnswer` (D-369, D-371, D-374; "now" is the database clock, D-418) | Organisation (PL-13) | **yes, once listed (Q-6)** |
| Where to send | `PersonContactQuery::contactFor(TenantId, string $personRef): ContactAnswer` (`contact`\|`no-contact`\|`unknown-person`\|`unavailable`) | Organisation (S-3; D-354, D-446) | **yes, once listed (Q-6)**; PBDIGIT-444 open on the S-3 store |
| Who may receive newsletters | `Governance\…\ParticipationRuleAsAt::forOrganisation(TenantId, Day $day)`; default `toReceiveNewsletters` = `in-force-and-not-suspended` (D-161) | Governance (K-7; D-347, D-368) | **no**: `Day` is a Governance **Domain** type (S7P-1); **D-368 F5/F6** due before the first consumer |
| May this editor send this series | `FunctionalOfficeAuthorityCheck::check(TenantId, PersonRef, FunctionalAct::sendNewsletter(string, UnitRef), Day)` | Governance (K-5; D-362) | **no**: `PersonRef`, `UnitRef`, `Day` are Governance Domain types (S7P-1) |

**D-408: "No Governance Domain type is ever listed"** in `published-language.json`. Precedent for the way out: `AttestedMembershipAuthorityCheck::check(TenantId, string …, int $day)` — a Governance Application entry taking primitives (`app/Contexts/Governance/Application/Organisational/AttestedMembershipAuthorityCheck.php`:58).

**Guards today:** nothing enforces "Communication never reads Membership": PBDIGIT-398 is unbuilt; `MembershipLedgerIsolationTest` does not ban `App\Models\Member` or `members`.

## 3. Strategic DDD: the five answers
| Question | Answer |
|---|---|
| Owner | **Communication** (new): series, issues, the send snapshot, delivery records, opt-outs (D-57 … D-60, D-151, D-213; M-TDD-01 §7) |
| Other contexts | **Organisation** (K-4, the calendar, the contact read); **Governance** (K-5, K-7; plus the prerequisite story, Q-12); **Membership** — never read (D-210, CR-02:37, M-TDD-01:77) |
| Published language | **Yes**: Communication consumes published reads; publishes nothing in R1 |
| Ownership change | **No** |
| Context map | **Additive**: Communication enters the code and `bounded-contexts.yaml` |

**Flow (ownership, not services):** Membership → C2 → **Organisation K-4** (members and intervals at τ) → **Communication** (applies Governance's K-7 rule and the series' opt-outs; snapshots; delivers) → outbound mail port → adapter. K-4 is a factual read, not an authorisation. Communication keeps **no member list** beyond an issue's frozen snapshot (PBDIGIT-406 :11) and **no master copy of contacts** (D-354).

## 4. Tactical design (proposed)
**Domain (`app/Contexts/Communication/Domain/Newsletter/`), pure PHP:**
- `Series` (root unit; `seriesRef` = the series named in the editor's Governance designation, D-361; Q-13); holds per-series opt-outs (personRef only).
- `Issue` (series; subject; **plain-text** body, Q-9): draft → sent; **sent once**. **Repeat semantics (S7P-13):** a repeated send *command* with the same idempotency key returns the existing send; a different send of an already sent issue is refused.
- `SendSnapshot` (frozen at send): τ, d, K-4's basis (closedThrough), the K-7 answer acted on (source, label, rule), the editor's authority answer, recipients `{personRef, inclusion basis}` — **no address**.
- `Delivery` per (issue, personRef) with **M-TDD-01's states verbatim** (rev 4 :185; blueprint :192): `queued` → `handed-to-provider` → `accepted` \| `rejected` \| `failed`; plus T-4's `excluded(reason)` (D-216 (2): no current contact; and the late opt-out, §4.3). The idempotency key (issueId, personRef) is passed to the mail port (S7P-6, S7R2-1).

**Application (`…/Application/Newsletter/`):**
- `CreateSeries`, `DraftIssue` (Q-13): authorised by K-5 for the series and root unit.
- `SendIssue`, in this order (S7P-5): (1) fix **one τ** from the organisation database clock (Q-1); (2) d = `localDateAt(τ)` (a calendar refusal refuses the send); (3) **K-5** re-check of the editor for (series, root, d) — before any personal data is read. **D-367's "re-checked at send time" is the call itself, made inside the send; d only states which day the designation must cover** (K-5 answers as known at the call, D-357). **K-5 and K-7 each close and read Governance's boundary at their own call, later than τ; the snapshot records each answer's own `closedThrough`; blueprint GQ-3 (one shared `governanceClosedThrough`) is not met by design in R1, because D-367 forbids a shared-τ mechanism; D-367 also states that "K-7's answer as known now is its answer at any τ"** while no written rule exists (S7R21-7); (4) **K-4** `membersOf(root, τ)`, asserting `localDate() = d`; (5) **K-7** for d; (6) apply K-7 to each member's raw intervals at d (Q-3); (7) minus the series' opt-outs; (8) freeze the snapshot and create one `queued` delivery per recipient — **one local transaction; no external call inside it**. Any refusal (calendar, K-5, K-4, K-7) refuses the send — **never an empty audience**; anything else propagates. An empty eligible audience is a **complete** send with zero deliveries.
- `DeliverPending`: per `queued` delivery (claimed as in §4.4): a late opt-out → `excluded(opted-out)`; read the contact **at delivery** (T-4; Q-4): `contact` → mark `handed-to-provider`, call the mail port with the key, then `accepted` (the provider accepted it — **not** proof of receipt), `rejected` (the provider refused it; not retried) or `failed` (retryable → back to `queued` up to a bound; when the bound runs out the record stays `failed` and is counted for the editor — Q-15); `no-contact` / `unknown-person` → `excluded(reason)`; `unavailable` → stays `queued`.
- Ports (Communication-owned): `SendClock`, `OrganisationCalendar` (local date), `MembershipAudience` (K-4), `ParticipationRule` (K-7), `EditorAuthority` (K-5), `DeliveryContact`, `MailDelivery`, `NewsletterStore`.

**Infrastructure:** adapters over the published reads — **the only files importing other contexts**, each with an exact list (A-3); `RoutedSendClock`: `clock_timestamp()` on the routed connection through Platform's listed `RoutedOrganisationConnection` (the D-418 / D-209 precedent: `OrganisationDatabaseClock`, `PostgresLedgerClockReader`, `GovernanceDecisionLogCloser`); a routed PostgreSQL store in the organisation's own database; a development mail adapter (**`.test` addresses only**, file or array; gated by a config flag, the `RegistrarCodeDelivery` precedent, `app/Contexts/Platform/Application/Ports/RegistrarCodeDelivery.php`, `PlatformServiceProvider.php`:131) and a **refusing default**; `CommunicationServiceProvider` registered in `config/app.php`.

**Operational prerequisites (S7P-8):**
- every Communication use case runs **inside a routed operation** (the four published reads require it: `PersonContactQuery`'s docblock, `OrganisationDatabaseClock` throws `NotTheRoutedOrganisation`, C2 checks the working organisation);
- the organisation migration joins `config/organisation_routing.php`'s paths, passes `OrganisationMigrationSetTest` (T-10), takes its own number range (`2026_12_…_7001xx`), and gets a **production-lock proof** like `GovernanceFiledDocumentsProductionLockTest` (D-288, PBDIGIT-359);
- **no HTTP route, controller, command, job, scheduler, logger or exception reporter** in R1 (Q-14; S7R2-5); a later worker would be an `OrganisationJob` started by `platform:fan-out` (`developer_guide/platform/07_organisation_queue.md`).

### 4.1 Three kinds of work (kept apart)
| Kind | What | Owner and authority |
|---|---|---|
| **S-7 (Communication)** | C-0 … C-5: Communication's domain, application, ports, adapters, store, tests | Session A; S-7 GOs |
| **Prerequisites in other contexts** | **G-1** (Governance): primitive published K-5/K-7 entries; D-368 F5/F6; optionally the designation query (Q-13 (b)). **O-1** (Organisation), only if Q-1 (d) is chosen: a published "now" read | each its own story, plan, review and GO — never inside an S-7 slice |
| **Integration** | C-2 … C-5 consume the prerequisites once they are accepted and merged | S-7 GOs, after the prerequisites |

### 4.2 Layer rules (enforced, not only described)
| Layer | Allowed | Never |
|---|---|---|
| Domain | invariants, lifecycle, value objects; pure PHP | Laravel, the database, HTTP, mail, any other context |
| Application | orchestrate use cases through Communication-owned ports | another context's types, repositories or tables; facades; Eloquent |
| Ports | Communication-owned contracts in Communication's own vocabulary | another context's types in a signature |
| Infrastructure adapters | translate published answers into Communication's types; persistence; the mail adapter | business decisions; the only files importing other contexts (each listed, A-3) |
| Mail adapter | hand a message to a provider (development: `.test` only) | decide eligibility; report a failure as acceptance |
Enforced by: the A-1…A-4 ratchet (existing), the C-0 guard (Q-5), `MembershipLedgerIsolationTest`, and an adapter-only import rule checked in C-0.

### 4.3 Snapshot, delivery and late opt-out
- **At send:** the snapshot freezes **who was eligible** (personRef + inclusion basis: K-4 membership, K-7 rule, not opted out) and the answers it acted on. It never holds an address.
- **At delivery:** the contact is read then (T-4). A **later opt-out is a suppression**, not a snapshot change: the delivery becomes `excluded(opted-out)` with the time; the snapshot stays as frozen (M-TDD-01 :188).
- **A withdrawn designation after the send** does not recall the issue: the send was authorised when made (D-367); pending deliveries continue (Q-13 states this as a decision).

### 4.4 Delivery semantics, transactions, concurrency — no exactly-once claim
- **Transactions:** (T1) the send: snapshot + one `queued` delivery per recipient, in one local transaction; no external call. (T2) per delivery: claim and mark `handed-to-provider` in a short transaction; **the provider call happens outside any transaction**; (T3) record the result in a short transaction.
- **Claiming:** a worker claims `queued` rows with a row lock that skips rows already locked (`FOR UPDATE SKIP LOCKED`), so two workers never process the same delivery.
- **The crash window, both sides (S7R21-6):** a crash **after T2 and before the provider call** leaves `handed-to-provider` with **no e-mail sent** (a lost delivery); a crash **after the provider accepted and before T3** leaves `handed-to-provider` with the e-mail sent. Locally the two are indistinguishable, so under Q-15 (a) `handed-to-provider` is **not retried automatically** (no duplicates; a lost delivery is possible) and is shown by an **in-process count query** for the editor and the test (no logger, reporter or entry point, Q-14). The late opt-out check and the contact read happen **before T2**, outside the claim lock. Automatic retry of that state needs the provider's idempotency [EXT] (D-210 (4)).
- **This tightens an accepted design (S7R21-1):** M-TDD-01 rev 4 :186–187, blueprint :192 and T4-5 :319 (ARB-accepted, D-216) retry **every non-accepted record**, relying on the provider key. Rev 2.2 retries only `failed`, never `rejected` or `handed-to-provider`, because R1 has no provider idempotency. **The Principal decides it at ARB level (Q-15).**
- **Honest claims:** local idempotency = at most one delivery record per (issue, person) and at most one `accepted` per record. **Not claimed:** exactly-once delivery by a provider; receipt by the recipient (`accepted` = the provider took it).

### 4.5 Privacy as architecture
No address in the snapshot or in delivery records; no personal data in exception messages (PBDIGIT-444's lesson) or logs; no logger, exception reporter or entry point (Q-14); synthetic `.test` data only (D-427/D-428); delivery records keep `(personRef, state, reason, times)` only; editors see counts, never names or addresses (D-151).

## 5. Risk tier (EKS-77)
`npm run engineering-path:classify` on the full representative list (Domain, Application, ports, an adapter, the clock adapter, the migration, the provider, `config/app.php`, `config/communication.php`, `config/organisation_routing.php`, the new guard, `published-language.json`, `bounded-contexts.yaml`, a Governance published entry) printed **R2**. **Classifier observation (S7P-14):** a context-local migration classifies R1 while `database/migrations/**` classifies R2; **this plan treats the migration as R2.** **Recommendation:** the delivery slice C-3 (personal data leaving the system) as **R3-equivalent** — Principal approval before implementation; the tier is not lowered for synthetic data.

## 6. Decisions for the Principal
| # | Question | Grounding | Options | Recommendation |
|---|---|---|---|---|
| **Q-1** | The send's τ | D-367; M12R-17; D-418 ("now" = the organisation database clock); D-209; CR-01:30 | (a) a **Communication-owned `RoutedSendClock`** (`clock_timestamp()` on the routed connection via the listed `RoutedOrganisationConnection`; the access-path precedent is `OrganisationDatabaseClock`; a second reader of the same physical clock, deliberately — S7R2-4); (b) the application server's clock — **contradicts D-418**; (c) τ = the boundary K-4 returns from a probe call; (d) **a new published Organisation "now" read** (an Organisation prerequisite story O-1, §4.1), as the Principal's reviewer prefers | **(a)**: it reads the organisation database's clock (shared by all contexts), touches no Organisation table or class, and reads the same clock as D-418 and D-209 — **but D-418 (3) names Organisation's `OrganisationClock` adapter as the reader of an organisation's "now"**, so (a) adds a second reader of that clock (S7R21-3). **(d)** = an additive `now()` on the **already-published** `OrganisationCalendarQuery` (which already reads that clock for `today()`), a small O-1 story — the alternative if the Principal wants D-418's single reader kept |
| **Q-2** | The `Day` for K-5/K-7 | D-367; MEM-12 :173; D-438 (`GovernanceDays`) | d = `localDateAt(τ)`, passed as an **integer day** to the primitive Governance entry (Q-12); K-4's `localDate()` asserted equal | **Yes**, once Q-12 provides the entry |
| **Q-3** | Applying K-7 to K-4's intervals | M-TDD-01 §7 step 3 (:167–168); D-161; D-536 Q-8 (raw intervals); **D-368 (2): F5 and F6 resolved before the first consumer** | Communication applies `in-force-and-not-suspended` = d ∈ an in-force interval ∧ d ∉ any suspended interval; **fail closed** on any other rule value; F5/F6 resolved **by Governance** (Q-12) and **done** before C-2 | **Yes** (S7P-3: a consumer cannot settle a supplier's finding) |
| **Q-4** | Contact shape vs T-4 — **an amendment of an ARB-accepted design** (D-216 (2); blueprint :156–169, T4-4 :319) | the implemented `contactFor(org, personRef) → {status, address}` has no `contactRecordRef`; S-3 keeps one contact per record and replaces it in place (D-446 Q-S3-7a) | (a) adopt `contactFor` at delivery; the delivery record keeps `(personRef, outcome, reason, attempt time)`, no address and no `contactRecordRef`; **the Principal (ARB level) amends D-216 (2), blueprint T4-4 and M-TDD-01 rev 4 delivery-protocol rows 3 and 9 (the snapshot's "contact reference") for R1** (S7R2-6); (b) first widen Organisation's contract with a `contactRecordRef` | **(a)**, decided explicitly as an amendment |
| **Q-5** | The Communication guard (PBDIGIT-398's S6-a half) | PBDIGIT-398 :16, :23; D-354, D-179 (never the login address) | ban in **every** Communication layer: `App\Contexts\Membership\…`, `App\Models\Member`, `members`, `org_membership_*`; **also** `App\Models\User`, `users`, the legacy `newsletter*` tables, `organisation_newsletters`, `App\Services\NewsletterService` (S7P-10); a planted case per pattern | **Yes**, as C-0's first test |
| **Q-6** | Published-language listing | D-408; A-3 | **only Application `Published` / `PublishedLanguage` types**: `RootUnitIdentity` (already listed; names the root), `AuthorityAnswer`/`AuthorityVerdict` (already listed); K-4 (`MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MemberOfScope`, `ScopeInterval`, `MembersOfScopeRefusal`), the calendar (`OrganisationCalendarQuery`, `LocalDateAnswer`, `CalendarRefusal`), the contact read (`PersonContactQuery`, `ContactAnswer`, `ContactStatus`), and Q-12's new Governance entries and answers; **never a Domain type** | **Approve this rule**; the exact list fixed in each slice |
| **Q-7** | Opt-out in R1 | D-351 (3); D-151 | per series, by command; **only the member, by personRef**; re-subscribe allowed; editors see counts only; no public link yet (frontend Q-6) | **Yes** |
| **Q-8** | Development mail adapter | D-427/D-428 (`.test`); D-489; `RegistrarCodeDelivery` | `.test`-only file/array adapter behind a config flag; refusing default | **Yes** |
| **Q-9** | Body format | frontend proposal Q-3 (not a decision) | plain text; no templates, attachments, scheduling or tracking | **Yes** |
| **Q-10** | S-6 complete for S-7 | `docs/plans/20261128-0818-next-minimum-path-step-gate-plan.md`:16 ("done for the pilot"); D-430 … D-437, D-454; tracker :201 and PBDIGIT-419 stale | confirm | **Confirm**; A-10's "sign in" is not exercised by S-7 (S7P-16) |
| **Q-11** | Story | epic PBDIGIT-406 `BLOCKED_BY_DEPENDENCY` | PBDIGIT-446 (free at `ad19350e1`) | **Reserve PBDIGIT-446** |
| **Q-12** | **Calling K-5 and K-7 without Governance Domain types** (S7P-1; BLOCKER of Rev 1) | D-408; the `AttestedMembershipAuthorityCheck` precedent; D-368 F5/F6 | (a) **a separate Governance story** (proposed PBDIGIT-447, Governance-owned, R2): Application-layer published entries taking primitives — the newsletter editor check `(TenantId, string $actorRef, string $seriesRef, int $day)` for the root unit, and the participation rule `(TenantId, int $day)` — answering published types; **plus F5 and F6 resolved**; **done before C-2**; (b) the Principal amends D-408 to list `Day`, `UnitRef`, `PersonRef` | **(a)**: keeps D-408; Governance stays the owner |
| **Q-13** | **How a series exists in R1** (S7P-2; blueprint §5.1 step 1; PBDIGIT-406 S6-b) | D-361 (the designation names person, series, unit); D-60; no Governance series or designation query exists | (a) a series is a **Communication record** created by `CreateSeries`, authorised by **K-5 for that seriesRef and the root unit** — the committee's designation naming the series is the "decision" that makes it exist (R1's reading of step 1); the designation is consumed as an **external fact through K-5's published answer**, at creation, draft and every send; (b) a **Governance published designation query** (series → editor office, unit) added to G-1, which Communication reads to create and validate series. **Lifecycle (both options):** Communication owns `active` → `closed` (closed by the editor; no new issues); **a withdrawn designation** refuses every later draft and send (K-5 refuses) but does not recall sent issues or their pending deliveries (§4.3); Communication never designates, never duplicates Governance's authority (c) **whichever of (a)/(b): K-5's only act is `FunctionalAct::sendNewsletter(seriesRef, UnitRef)`** (D-300 option B undecided); R1 uses that act to authorise **create, draft, send and close** (the editor closes a series by the same check) — the Principal confirms this use of the act (S7R21-4) | **(a)** for R1 (no new contract), **with (c) confirmed**; **(b)** if the Principal wants the series list to come from Governance |
| **Q-14** | **S-7's own no-entry-point constraint** (S7P-11: D-455 is scoped to S-5; PBDIGIT-444's gate to S-3/S-5) | D-455 Q-S5-2; PBDIGIT-444 :44; D-489 | adopt for S-7: **no HTTP route, controller, command, job, scheduler, logger or exception reporter** until PBDIGIT-444 is resolved and the Principal authorises an entry point | **Adopt** |
| **Q-15** | **The retry rule — a tightening of an ARB-accepted design** (S7R21-1) | M-TDD-01 rev 4 :186–187; blueprint :192, T4-5 :319; D-216; D-210 (4) (provider idempotency [EXT]) | (a) R1 retries only `failed` (bounded); `rejected` and `handed-to-provider` are never retried automatically (no duplicates; a lost delivery possible and counted); revisit when the provider's idempotency exists; (b) follow the accepted text: retry every non-accepted record (needs a provider idempotency key honoured by the adapter; risk of duplicates with a provider without it) | **(a)**, decided by the Principal at ARB level as an R1 amendment |

## 7. Dependencies
| Item | Blocks planning | Blocks development and test | Blocks production |
|---|---|---|---|
| **Q-12's Governance story (+ D-368 F5/F6)** | no | **C-2 and later** | yes |
| **O-1** (only if Q-1 (d)): `OrganisationCalendarQuery::now()` | no | **C-2 and later** | yes |
| **Q-4 amendment** (D-216 (2), T4-4, M-TDD-01 rows 3, 9) decided | no | **C-3** | yes |
| **Q-15 amendment** (retry rule) decided | no | **C-3** | yes |
| PBDIGIT-398 (guards) | no | its Communication half = C-0 (Q-5) | yes (per-symbol allowance) |
| PBDIGIT-444 | no | Q-14 (no entry point, logger, reporter) | **yes** |
| PBDIGIT-443, PBDIGIT-432 | no | no (PBDIGIT-432: the regression baseline only) | no |
| Counsel (D-158, D-353, D-210 (4); retention D-446 Q-S3-7b) | no | no | **yes** |
| The mail provider's idempotency [EXT] (D-210 (4)) | no | no | **yes** |

## 8. Slices (each its own GO; strict TDD; review; stop)
| Slice | Content | Tier |
|---|---|---|
| **C-0** guard and skeleton | `tests/Architecture/CommunicationBoundaryTest.php` (Q-5) **first**; the `bounded-contexts.yaml` entry; the empty context folder | R2 |
| **C-1** domain | `Series` (lifecycle), `Issue`, `SendSnapshot`, `Delivery` (M-TDD-01 states verbatim), opt-outs and suppression; **no K-7 predicate yet** (S7R2-2: its vocabulary waits for F6) | R2 |
| **(G-1)** Governance prerequisite | **not S-7**: Q-12's story (primitive published entries; F5/F6; Q-13 (b) if chosen) — its own plan and GO | R2 |
| **(O-1)** Organisation prerequisite | **not S-7, only if Q-1 (d)**: an additive published `now()` — its own plan and GO; before C-2 | R2 |
| **C-2** series, draft, send | `CreateSeries`, `DraftIssue`, `SendIssue`; **the K-7 predicate, in G-1's settled vocabulary**; ports and adapters (clock, calendar, K-4, K-5, K-7); the routed store, migration, set test and production-lock proof; the listing (Q-6). **After G-1** | R2 |
| **C-3** delivery (**after Q-4 and Q-15 are decided**) | `DeliverPending`; contact port and adapter; `MailDelivery`; the `.test` adapter behind its flag; the refusing default | **R2, treated R3-equivalent** |
| **C-4** opt-out | by the member, per series; re-subscribe; counts-only read | R2 |
| **C-5** end to end and close-out | PostgreSQL: S-5 import → τ → K-5 → K-4 → K-7 → send → deliveries to `.test`; **two organisations**; A-9's consumer re-proof; five contexts + Communication regression; guides; records. A-10/A-11 proven **in process only**, with no entry point (S7P-16) | R1/R2 |

## 9. Strict TDD and evidence (binding for every code slice)
1. One observable behaviour and its acceptance criterion. 2. The failing test **first**; RED for the intended missing behaviour. 3. Minimum GREEN. 4. Refactor. 5. Regression and contract tests. 6. Evidence with provenance: the commit named in every run's record, the exact command, counts, failing names against the baseline. 7. Planted faults for every characterisation or guard test.

**Minimum tests:** calendar, K-5, K-4 and K-7 refusals each refuse the send (never an empty audience); the editor is checked before the audience is read; one τ and one d for the whole send (K-4's `localDate()` = d); K-7 at d: in force ∧ not suspended (lapsed and suspended **not** recipients, unlike K-4 membership); any other rule value fails closed; opt-outs excluded; an empty eligible audience = a complete send with zero deliveries; the repeat-send semantics (S7P-13); contact `no-contact`/`unknown-person` → excluded with reason; `unavailable` → stays `queued`; the delivery states verbatim (`queued`, `handed-to-provider`, `accepted`, `rejected`, `failed`, `excluded`); `failed` retried up to a bound; `rejected` never retried; **`handed-to-provider` never retried automatically** (the crash window); at most one record and one acceptance per (issue, person); **two workers never claim the same delivery** (PostgreSQL concurrency test); **a late opt-out is recorded as a suppression** while the snapshot stays frozen; a withdrawn designation refuses the next send but not pending deliveries; a mail-adapter failure never `accepted`; the `.test` adapter refuses other addresses; the default binding refuses; **tenant isolation (CLAUDE.md Rule 9; S7P-9): two organisations; a send in A reads and writes nothing of B; a cross-organisation call refuses**; the guard with planted cases; no other context's table named in Communication; no address in the snapshot; no personal data in exception messages.

**Doubles** for every port in unit and application tests; the **isolated PostgreSQL harness** for the store and end to end; **never a real recipient**.

## 10. Acceptance criteria and evidence matrix
| # | Criterion | Evidence |
|---|---|---|
| AC-1 | Communication references no Membership type or table, no login-address source, no legacy newsletter | C-0 guard + planted faults |
| AC-2 | Recipients derive only from K-4 at one τ, filtered by K-7 at d, minus opt-outs | C-1/C-2 tests; C-5 |
| AC-3 | The editor's authority is checked at series creation, draft and send, and stored with the send | C-2 tests |
| AC-4 | Every refusal is a refusal; no empty audience on failure | C-2 tests |
| AC-5 | The snapshot is frozen and holds no address | C-1/C-2 tests; schema test |
| AC-6 | Delivery idempotent per (issue, person); M-TDD-01 states; failure never success | C-3 tests; PostgreSQL |
| AC-7 | No real sending possible; `.test` only; default refuses | C-3 tests |
| AC-8 | No entry point, logger or exception reporter added (Q-14) | grep evidence + review |
| AC-9 | Tenant isolation | C-2/C-5 tests |
| AC-10 | End to end on the synthetic pilot; A-9's consumer journey re-proved; A-10/A-11 in process only; **A-9 remains partly open after S-7** (the Membership half of PBDIGIT-398; D-546's correction note) | C-5 |
| AC-11 | No new failures beyond the known pre-existing set | C-5 regression |

## 11. Stop conditions
A published contract or owner unclear, or a needed type not listable under D-408; τ or K-7's application not grounded; any need for another context's tables, repositories, models or infrastructure; any entry point, logger, reporter, real recipient or real provider; PBDIGIT-398, PBDIGIT-444 or Q-12's story changing the authority model; any change to a ratified decision not decided by the Principal (Q-4 is presented as one); any change to Membership, K-4 or Governance code inside S-7 (Governance changes belong to Q-12's story); repository integrity or another session's work at risk.

## 12. Out of scope
R2 (lower units, named capacities); the legacy newsletter; HTML, templates, attachments, scheduling, tracking; a public opt-out link and screens; a real provider; production; the root Forum; a generic permission engine; PBDIGIT-443, PBDIGIT-432; Deliberation's guard half; Governance changes (Q-12's own story).

## 13. Review checklists (history)
Rev 2: S7P-1 … S7P-16 answered (§17); Rev 2.1: S7R2-1 … 6 and the Principal's reviewer's points (§17b); Rev 2.2: S7R21-1 … 9 (§17c). Original Rev 2 checklist: Q-12 and Q-13 honest; Q-1 legitimate under A-3 and D-418; the step order feasible; the delivery states match M-TDD-01; Q-4 framed as an amendment; operational prerequisites complete; nothing claims A-9 satisfied.

## 14. Progress
- [x] D-547: GO for planning
- [x] Discovery (two passes), spot-checked
- [x] Rev 1 (`ad19350e1`); review **REVISE**
- [x] Rev 2 (`1ce39cca0`)
- [x] Short re-check of Rev 2: VERIFIED WITH OBSERVATIONS
- [x] Rev 2.1 (`e0e7ead45`); re-check **ACCEPT WITH CONDITIONS** (text-only)
- [x] Rev 2.2 (this): the conditions applied
- [ ] The Principal: Q-1 … Q-14; approve, revise or return

## 15. Next actions
1. **The Principal:** Q-1 … Q-15 and the plan's approval (or a revision). 3. Then, on separate GOs: C-0; C-1; **the Governance prerequisite story (Q-12)**; C-2 …

## 16. Traceability
D-547 · D-546 · D-489 (3)/(4), D-491, D-536 · D-351 (3), D-367, D-357, D-368, D-347, D-168, D-161, D-213, D-151, D-158, D-353, D-354, D-361, D-362, D-369, D-371, D-374, D-408, D-418, D-209, D-427, D-428, D-438, D-446, D-455, D-210 (4), D-216 T-4, D-288, D-310, D-312, D-331, D-60, D-58, D-179 · M-TDD-01 rev 4 §7 · blueprint §5.1 · CR-01, CR-02 · MEM-12 Rev 2.4 (M12R-17) · PBDIGIT-406, PBDIGIT-398, PBDIGIT-444, PBDIGIT-443, PBDIGIT-432, PBDIGIT-359 · master plan A-9, A-10, A-11.

## 17. Traceability of the Rev 1 review (S7P-1 … S7P-16)
| Id | Disposition in Rev 2 |
|---|---|
| S7P-1 (BLOCKER) | Q-12 (Governance prerequisite story, or amend D-408); Q-6 restricted to Application published types; §7, §8 (G-1 before C-2) |
| S7P-2 | Q-13; `CreateSeries`, `DraftIssue` authorised by K-5 |
| S7P-3 | Q-3: F5/F6 resolved by Governance and **done** before C-2 (in Q-12's story) |
| S7P-4 | Q-1: the port-adapter variant dropped; option (a) = Communication's `RoutedSendClock` (D-418, D-209) |
| S7P-5 | §4 `SendIssue` order: τ → d → K-5 → K-4 (assert d) → K-7 |
| S7P-6 | §4 `Delivery`: M-TDD-01 states; the key passed to the port |
| S7P-7 | Q-4 framed as an ARB-level amendment; the delivery record's content stated |
| S7P-8 | §4 operational prerequisites; C-2, C-3 |
| S7P-9 | §9, AC-9, C-5: two organisations |
| S7P-10 | Q-5 widened |
| S7P-11 | Q-14 (S-7's own constraint) |
| S7P-12 | citations fixed (PL-13 = D-369/D-371/D-374, D-418; the gate-plan path; the controller path; `in-force-and-not-suspended`) |
| S7P-13 | §4 repeat semantics |
| S7P-14 | §5 classifier observation; migration treated R2; full-list reclassification |
| S7P-15 | Q-7: only the member, by personRef |
| S7P-16 | Q-10, C-5, AC-10: in process only |

## 17b. Traceability of the Rev 2 re-check (S7R2-1 … S7R2-6) and of the Principal's reviewer's Rev 1 review
| Source | Point | Rev 2.1 |
|---|---|---|
| S7R2-1 | delivery states not verbatim | §4: `queued`, `handed-to-provider`, `accepted`, `rejected`, `failed` + T-4's `excluded` |
| S7R2-2 | K-7 predicate in C-1 before F6 | moved to C-2 (after G-1) |
| S7R2-3 | "callable today" overstated; `RootUnitIdentity` missing | §2 "once listed"; Q-6 |
| S7R2-4 | clock precedent | Q-1: `OrganisationDatabaseClock` named; a second reader stated as deliberate |
| S7R2-5 | §4 vs Q-14 | §4 aligned |
| S7R2-6 | Q-4 also amends M-TDD-01 rows 3, 9 | Q-4 |
| Reviewer | three kinds of work | §4.1 |
| Reviewer | layer rules enforced | §4.2 |
| Reviewer | snapshot vs delivery; late opt-out | §4.3 |
| Reviewer | no exactly-once; acceptance ≠ receipt; transactions; concurrency; crash window | §4.4; §9 |
| Reviewer | privacy as architecture | §4.5 |
| Reviewer | K-5 "at send time" vs a `Day` | §4 `SendIssue` step 3 |
| Reviewer | series designation owner and lifecycle | Q-13 (a)/(b), lifecycle, withdrawal |
| Reviewer | τ through a published Organisation contract | **Disagreement recorded:** Q-1 (a) reads the organisation database's clock through Platform's published connection, touching no Organisation table or class (D-418, D-209); the reviewer's preference is offered as Q-1 (d) (O-1) for the Principal |

## 17c. Traceability of the Rev 2.1 re-check (S7R21-1 … S7R21-9)
| Id | Rev 2.2 |
|---|---|
| S7R21-1 | §4.4 states the tightening; **Q-15** (ARB-level); the `failed` bound's end stated |
| S7R21-2 | §7 rows (O-1, Q-4, Q-15); §8 (O-1 row; C-3 after Q-4 and Q-15) |
| S7R21-3 | Q-1: D-418 (3) quoted; (d) = additive `now()` on `OrganisationCalendarQuery`; disagreement kept |
| S7R21-4 | Q-13 (c): the send act for create, draft, send and close, for the Principal to confirm |
| S7R21-5 | `pending` → `queued` |
| S7R21-6 | §4.4: both sides of the crash window; in-process count, no logger; opt-out and contact before T2 |
| S7R21-7 | §4 `SendIssue` step 3: per-answer `closedThrough`; GQ-3 not met by design (D-367); D-367's K-7 clause |
| S7R21-8 | §0 order (2.2, 2.1, 2, 1), §13, §14, §15 |
| S7R21-9 | AC-10: A-9 remains partly open |

