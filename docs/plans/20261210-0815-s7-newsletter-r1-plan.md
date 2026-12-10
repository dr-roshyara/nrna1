# S-7 Newsletter R1: the first Communication capability (EP-01 plan, Rev 1)

- **Status:** **PROPOSED, Rev 1 — for independent review, then the Principal.** Planning only (D-547). **No implementation is authorised**; each slice needs its own GO.
- **Authority:** D-547 (the Principal's GO for planning and read-only discovery, 2026-12-10, after D-546 closed PBDIGIT-445).
- **Owner:** Session A. **Story (proposed):** PBDIGIT-446, a child of the epic PBDIGIT-406 ("Newsletter S6", the same work under its older name; the tracker calls it S-7).
- **Baseline:** `election-flow-updated` at `2bf52e659`.

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 1 | 2026-12-10 | First draft from two read-only discovery passes, spot-checked against the files |

## 1. Business capability
**An organisation's designated newsletter editor sends an issue of a root-level newsletter series to the organisation's members in good standing; every recipient is derived from authoritative standing at one moment; every delivery is traced; a failure is never reported as success.** (Master plan A-11, `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`:37; D-351 (3); D-367.)

R1 scope is fixed by **D-351 (3)**: series and issues at the **root unit**; audience = members in good standing (D-161, D-168, D-213 (1)); **opt-out per series** (D-151); sender = the designated editor (D-58); recipient list frozen at sending; delivery records. **R2** (lower units, the D-213 (2) named capacities) is out.

**The proof is against the synthetic pilot; no real sending is authorised** (D-489 (3), (4); D-491; D-353: production sending stays blocked until counsel's answer is recorded and the Principal authorises sending).

## 2. Background: what exists (verified)
**Communication does not exist.** No `app/Contexts/Communication/`; no entry in `docs/knowledge/schema/bounded-contexts.yaml`; `developer_guide/architecture/02_four_context_map_and_build_order.md`:23 "Newsletter (Communication) | none yet". The new Newsletter is a **new build**, never an extension of the legacy one (:39; PBDIGIT-406 :3).

**The legacy newsletter is not reusable and stays frozen:**
- `app/Services/NewsletterService.php`:113–404 reads `members`, `users`, `election_memberships` directly, sends to `users.email` (the login address), keeps opt-out on `members`/`users`, and FK `newsletter_recipients.member_id` → `members`;
- authorisation is the org-admin role, not the editor office (`OrganisationNewsletterController.php`:432–455);
- sending is frozen by default (`config/newsletter.php`:20; D-310, D-312, PBDIGIT-390); feature work frozen (D-331).
All of this contradicts D-210 / CR-02:37 and D-354. **S-7 touches none of it**, and its routes, tables and jobs stay distinct (the `organisations.membership.newsletters.*` route names and `/newsletters` path are taken, `routes/organisations.php`:165–178).

**What S-7 builds on (all development and test only):**
| Need | Published contract | Owner | Status |
|---|---|---|---|
| Who is a member at τ | `Organisation\Application\Published\MembersOfScopeAsAt::membersOf(TenantId, string $unitId, int $tauMicros): MembersOfScopeAnswer` (root only; raw coverage, in-force, suspended; refusals) | Organisation (K-4a; D-543, D-546) | merged |
| Which members may receive newsletters | `Governance\Application\Organisational\ParticipationRuleAsAt::forOrganisation(TenantId, Day $day): ParticipationRuleAnswer` (`toReceiveNewsletters`; default `InForceAndNotSuspended`, "platform default (D-161)"); **takes a `Day`, answers "as known now"** (D-357, D-367) | Governance (K-7; D-347, D-368) | accepted; **D-368's F5 (an explicit refusal verdict) and F6 (the `InForceUnrestricted` vocabulary) are due "before the first consumer"** |
| May this person send this series now | `Governance\…\FunctionalOfficeAuthorityCheck::check(TenantId, PersonRef $actor, FunctionalAct::sendNewsletter($seriesRef, $unit), Day): AuthorityAnswer` (office `newsletter-editor`) | Governance (K-5; D-362) | accepted; no caller |
| Where to send | `Organisation\Application\Published\PersonContactQuery::contactFor(TenantId, string $personRef): ContactAnswer` (`contact` \| `no-contact` \| `unknown-person` \| `unavailable`; address only) | Organisation (S-3; D-354, D-446) | merged; **PBDIGIT-444 open** |
| The organisation's calendar | `OrganisationCalendarQuery::localDateAt` / `today()` | Organisation (PL-13; D-454) | merged |

**None of these types is listed in `tests/Architecture/baselines/published-language.json`** (only `RootUnitIdentity`, `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceDays` are). D-408: the first importing context lists the answer types it uses.

**Guards today:** nothing enforces "Communication never reads Membership": PBDIGIT-398 (the Communication/Deliberation guard) is not built; `MembershipLedgerIsolationTest` does not ban `App\Models\Member` or the legacy `members` table.

## 3. Strategic DDD: the five answers
| Question | Answer |
|---|---|
| Owner of the capability | **Communication** (new context): series, issues, the send snapshot, delivery records, opt-outs (D-57 … D-60, D-151, D-213, M-TDD-01 §7) |
| Other contexts affected | **Organisation** (K-4 audience; contact read), **Governance** (K-5 editor authority; K-7 participation rule), **Membership** — never read (D-210, CR-02:37, M-TDD-01:77) |
| Published-language interaction | **Yes**: Communication consumes the four published reads above; it publishes nothing in R1 |
| Ownership change | **No** |
| Context-map change | **Yes, additive**: Communication enters the code and `bounded-contexts.yaml` (it is already in the ratified map) |

**The conceptual flow (ownership, not new services):** Membership (facts, standing) → C2 → **Organisation K-4** (members and their intervals at τ) → **Communication** (applies K-7 and the series' opt-outs; snapshots; delivers) → outbound mail port → adapter. K-4 is a factual read, **not** an authorisation; K-7 is Governance's rule, **applied** by Communication; Communication keeps **no member list** beyond the issue's frozen snapshot (PBDIGIT-406 :11) and **no master copy of contacts** (D-354).

## 4. Tactical design (proposed)
**Domain (`app/Contexts/Communication/Domain/Newsletter/`), pure PHP:**
- `Series` (root unit, `seriesRef` equal to the Governance designation's series reference, D-361): holds the per-series opt-outs (person reference only).
- `Issue` (series, subject, plain-text body per the frontend proposal Q-3 — **an open decision**, §6 Q-9): states draft → sending → sent; **sent once**.
- `SendSnapshot` (frozen at send): τ, d, the K-4 answer basis (closedThrough), the K-7 answer it acted on (rule source, label, `toReceiveNewsletters`), the editor's `AuthorityAnswer`, and the recipients = `{personRef, inclusion basis}` — **no address**.
- `Delivery` per (issue, personRef): pending → accepted \| excluded(reason) \| failed(retryable); the idempotency key = (issueId, personRef) (M-TDD-01 §7; PBDIGIT-406 S6-d).

**Application (`…/Application/Newsletter/`):**
- `SendIssue` (command, handler): (1) re-check the editor's authority (K-5) at send time; (2) fix **one τ** for the send; (3) K-4 `membersOf(root, τ)`; (4) K-7 `forOrganisation(d)`; (5) apply K-7 to each member's raw intervals at d; (6) minus the series' opt-outs; (7) freeze the snapshot and create one delivery record per recipient — **in one local transaction; no external call inside it**; (8) any refusal from K-4, K-7 or K-5 refuses the send — **never an empty audience**; anything else propagates.
- `DeliverPending` (worker use case): per pending delivery, read the contact **at delivery** (`contactFor`, T-4): `contact` → send through the mail port, record accepted; `no-contact` / `unknown-person` → excluded with the reason; `unavailable` → stays pending (retry later); a late opt-out → excluded (M-TDD-01 :188). **Only non-accepted deliveries are retried.**
- Ports (Communication-owned): `MembershipAudience` (adapter → K-4), `ParticipationRule` (→ K-7), `EditorAuthority` (→ K-5), `DeliveryContact` (→ contact read), `SendClock` (→ the organisation's database clock), `MailDelivery` (outbound), `NewsletterStore` (persistence).

**Infrastructure (`…/Infrastructure/`):** the five adapters over the published contracts (the only files importing other contexts, each listed exactly; the A-3 ratchet enforces the rest); a routed PostgreSQL store in the organisation's own database (migrations added to `config/organisation_routing.php`'s paths); **a development mail adapter that accepts only `.test` addresses and writes to a file or array** (the `RegistrarCodeDelivery` precedent: `app/Contexts/Platform/Application/Ports/RegistrarCodeDelivery.php`), and **a refusing default binding**; a `CommunicationServiceProvider`. **No HTTP route, controller, command, job or scheduler** in R1's code slices (D-455 "no production entry point"; PBDIGIT-444).

## 5. Risk tier (EKS-77)
`npm run engineering-path:classify` on the representative new paths (Domain, Application, ports, the adapter, the migration, the provider, a new guard, `published-language.json`, `bounded-contexts.yaml`, `config/organisation_routing.php`) printed **Risk tier: R2 (plan required)**. **Recommendation:** treat the delivery slice (the mail port and adapter; personal data leaving the system) as **R3-equivalent**: Principal approval before implementation, even though only `.test` addresses are possible — the tier is not lowered for synthetic data.

## 6. Decisions for the Principal (open; alternatives grounded in records)
| # | Question | Grounding | Options | Recommendation |
|---|---|---|---|---|
| **Q-1** | **The send's τ** | D-367 (one τ per send; no shared-τ API); M12R-17 (delegated to S-7); CR-01:30 (τ > closedThrough refused, retry later); `CoverageKnownAt`:27 ("callers wanting 'now' use the returned boundary") | (a) τ = the **organisation database clock** at send (Organisation's `OrganisationClock`, the same clock Membership's ledger closes against), via a Communication `SendClock` port; (b) the application server's clock; (c) τ = the boundary K-4 returns from a first probe call | **(a)**: one clock for τ and for the ledger's closing step; (b) risks skew; (c) needs a second K-4 call. Requires **one new Organisation published "now" read** (an additive R2 change) or an adapter on the Organisation port — **to decide** |
| **Q-2** | **The `Day` for K-5 and K-7** (they take a Governance `Day`, not τ) | D-367; MEM-12 :173 (d is the organisation-local date); K-4 returns d | d = K-4's `localDate()` for this τ, converted to Governance `Day` (`GovernanceDays`, D-438); K-5 and K-7 answer "as known now" (D-367 accepts this while no written rule exists) | **Yes**, and the snapshot stores d and both answers |
| **Q-3** | **Applying K-7 to K-4's intervals** | M-TDD-01 §7 step 3 (`InForceUnrestricted` from `inForce` and `suspended`); D-161; `ParticipationRule` default `InForceAndNotSuspended`; **D-368 F6** (vocabulary due before the first consumer) | (a) recipient iff d ∈ an in-force interval ∧ d ∉ any suspended interval, for the default rule only; refuse any other rule value; (b) first resolve D-368 F5/F6 in Governance (a separate story) | **(a) plus a recorded decision that it is S-7's reading of F6**; F5 (explicit refusal verdict) to be **confirmed resolved or scheduled before slice C-2** |
| **Q-4** | **Contact shape** vs T-4 | D-216 (2) T-4 specifies `ResolveDeliveryContact(contactSlot) → {address, contactRecordRef}`; the implemented contract is `contactFor(org, personRef) → {status, address}`; D-216 (5) open | (a) use the implemented `contactFor` at delivery; the snapshot stores personRef only; record the T-4 deviation (no `contactRecordRef`); (b) first widen the Organisation contract | **(a)**: minimal, already published; the deviation recorded |
| **Q-5** | **The Communication guard** (A-9's consumer clause; PBDIGIT-398's S6-a) | PBDIGIT-398 :16, :23 ("the first test … must be the guard"); PBDIGIT-406 S6-a | (a) S-7's first slice builds the **Communication half** of PBDIGIT-398 (no `App\Contexts\Membership\…`, `App\Models\Member`, `members`, `org_membership_*` in any Communication layer); (b) build all of PBDIGIT-398 first | **(a)**: narrow, testable now; Deliberation's half and the per-symbol allowance stay in PBDIGIT-398 |
| **Q-6** | **Published-language listing** | D-408; A-3 | list exactly the types Communication's adapters import (K-4: `MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MemberOfScope`, `ScopeInterval`, `MembersOfScopeRefusal`, `RootUnitIdentity` (listed); contact: `PersonContactQuery`, `ContactAnswer`, `ContactStatus`; K-7: `ParticipationRuleAsAt`, `ParticipationRuleAnswer` and any value types; K-5: `FunctionalOfficeAuthorityCheck`, `FunctionalAct`, `UnitRef`, `PersonRef` (Governance), `Day`) | **Approve the exact list** in slice C-0, each in an adapter file only |
| **Q-7** | **Series identity and opt-out in R1** | D-351 (3) includes opt-out per series; D-361 (designation = person, series, unit); frontend Q-6 (opt-out without sign-in) open; legacy unsubscribe route not reused | (a) R1 records opt-outs per series by a command (no public link yet); (b) defer opt-out to R2 | **(a)**: D-351 puts it in R1; the public link waits for the frontend decision |
| **Q-8** | **Development mail adapter** | D-427/D-428 (`.test` addresses, synthetic only); D-489 (no real sending); `RegistrarCodeDelivery` precedent | file/array adapter accepting only `.test`; production binding refuses | **Yes** |
| **Q-9** | **Body format** | frontend proposal Q-3 (plain text), not a decision | plain text only in R1 | **Plain text**, no templates, attachments or tracking |
| **Q-10** | **S-6 complete for S-7?** | gate plan :16 "done for the pilot"; tracker :201 and PBDIGIT-419 stale | confirm "done for the pilot" (D-430 … D-437, D-454) | **Confirm**, and correct the stale tracker row in the records slice |
| **Q-11** | **Story** | the epic PBDIGIT-406 is `BLOCKED_BY_DEPENDENCY` | a new story PBDIGIT-446 under the epic, with the epic's blockers re-stated against this plan | **PBDIGIT-446** |

## 7. Dependencies: what blocks what
| Item | Blocks planning | Blocks development and test | Blocks production |
|---|---|---|---|
| PBDIGIT-398 (guards) | no | **its Communication half**: S-7's first test (Q-5) | yes (the per-symbol allowance) |
| PBDIGIT-444 (personal data in exceptions) | no | **no production entry point, logger or exception reporter** may be added; S-7 adds none (no route, job, command) | **yes** |
| PBDIGIT-443 (import report snapshot) | no | no (unrelated) | no direct relation |
| PBDIGIT-432 (15 order-dependent PG failures) | no | the regression baseline only | no |
| D-368 F5/F6 (K-7 before its first consumer) | no | **before slice C-2** (Q-3) | yes |
| Counsel: legal basis, retention (D-158, D-353, D-210 (4); S-3 retention D-446 Q-S3-7b) | no | no (synthetic only) | **yes** |
| The mail provider's idempotency [EXT] (D-210 (4)) | no | no (development adapter) | **yes** |

## 8. Slices (each: its own GO; strict TDD; review; stop)
| Slice | Content | Tier |
|---|---|---|
| **C-0** guard and skeleton | `tests/Architecture/CommunicationBoundaryTest.php` (Q-5) as the **first test**; `bounded-contexts.yaml` entry; the Q-6 listing (empty until adapters exist, or listed with C-2); no production behaviour | R2 |
| **C-1** domain | `Series`, `Issue`, `SendSnapshot`, `Delivery`, opt-outs; the K-7 application of Q-3 as a pure domain function | R2 |
| **C-2** send | ports; `SendIssue`; adapters over K-4, K-7, K-5, the clock; the routed store and migrations; unit tests with doubles, PostgreSQL tests of the store | R2 |
| **C-3** delivery | `DeliverPending`; the contact port and adapter; `MailDelivery` port; the `.test` development adapter; the refusing default | **R2, treated R3-equivalent** (§5) |
| **C-4** opt-out | per-series opt-out and re-subscribe by command; counts-only read for editors (D-151) | R2 |
| **C-5** end to end and close-out | PostgreSQL end to end: S-5 import → K-4 → K-7 → K-5 → send → deliveries to `.test` addresses; the A-9 consumer re-proof; five-context regression; guides; records | R1/R2 |

## 9. Strict TDD and evidence (binding for every code slice)
1. One observable behaviour and its acceptance criterion. 2. The failing test **first**; RED for the intended missing behaviour (not the runner or environment). 3. Minimum GREEN. 4. Refactor with no behaviour change. 5. Regression and contract tests. 6. Evidence with provenance: the commit named in every run's record (the K41R-4/K42R-6 lessons), the exact command, counts, failing names against the baseline. 7. Planted faults for every characterisation or guard test.

**The tests S-7 must contain (minimum):** a K-4 refusal refuses the send (never an empty audience); a K-7 refusal likewise; an unauthorised editor is refused; one τ for the whole send (K-4 asked at one τ; d derived once); K-7 applied to intervals at d (in force ∧ not suspended; lapsed and suspended excluded from **receiving** — unlike K-4 membership); opt-outs excluded; an empty eligible audience is a **complete** send with zero deliveries, distinct from a refused send; contact `no-contact`/`unknown-person` excluded with the reason, `unavailable` stays pending; a duplicate send of the same issue refused; a retry delivers only non-accepted records, exactly once per (issue, person); a mail-adapter failure leaves the delivery pending/failed, never accepted; the development adapter refuses a non-`.test` address; the guard (no Membership reference in Communication); no other context's table named in Communication; no address in the snapshot; no personal data in exception messages or logs (PBDIGIT-444's lesson applied to Communication).

**Doubles** for every port in unit and application tests; **isolated PostgreSQL** (the harness) for the store and the end-to-end test; **never a real recipient**.

## 10. Acceptance criteria and evidence matrix
| # | Criterion | Evidence |
|---|---|---|
| AC-1 | Communication references no Membership type or table (A-9 consumer clause, static half) | the C-0 guard + planted faults |
| AC-2 | Recipients derive only from K-4 at one τ, filtered by K-7, minus opt-outs | C-1/C-2 unit tests; C-5 end to end |
| AC-3 | The editor's authority is re-checked at send and stored | C-2 tests |
| AC-4 | Every refusal is a refusal; no empty audience on failure | C-2 tests |
| AC-5 | The snapshot is frozen and holds no address | C-1/C-2 tests; schema test |
| AC-6 | Delivery is idempotent per (issue, person); only non-accepted retried; failure never reported as success | C-3 tests; PostgreSQL |
| AC-7 | No real sending possible; only `.test`; production binding refuses | C-3 tests |
| AC-8 | No production entry point, logger or exception reporter added | grep evidence + review |
| AC-9 | End to end on the synthetic pilot, A-9's consumer journey re-proved | C-5 PostgreSQL test |
| AC-10 | No new failures beyond the known pre-existing set, five contexts + Communication | C-5 regression |

## 11. Stop conditions
- A published contract or owner is unclear, or a needed answer type cannot be listed without a decision.
- τ or K-7's application cannot be grounded (Q-1, Q-3 undecided).
- Any need for another context's tables, repositories, models or infrastructure.
- Any production entry point, logger, exception reporter, real recipient or real provider.
- PBDIGIT-398, PBDIGIT-444 or D-368 F5/F6 changes the authority model.
- Any change to a ratified decision, or to Membership, K-4 or K-7 code (a separate story).
- Repository integrity, or another session's uncommitted work, at risk.

## 12. Out of scope
Lower units and named capacities (R2); legacy newsletter changes or reuse; HTML, templates, attachments, scheduling, tracking; a public opt-out link and screens (frontend decisions); a real mail provider; production; the root Forum; a generic permission engine; PBDIGIT-443, PBDIGIT-432 work; Deliberation's guard half.

## 13. Independent review checklist
1. Every cited path, symbol and decision exists and says what the plan says. 2. Ownership: no second Membership authority; Communication consumes only published reads. 3. Q-1 … Q-11 are real choices with honest options. 4. Transaction and side-effect boundaries (no external call in a transaction; idempotency). 5. Privacy: no address stored; no personal data logged; PBDIGIT-444 respected. 6. Slices bounded, each testable, TDD sequence feasible. 7. Risk tier and the R3-equivalent recommendation. 8. Nothing claims A-9 satisfied.

## 14. Progress
- [x] D-547: GO for planning (2026-12-10)
- [x] Read-only discovery (two passes), spot-checked
- [x] Rev 1 (this)
- [ ] Independent review
- [ ] The Principal: Q-1 … Q-11; approve, revise or return

## 15. Next actions
1. An independent read-only review of Rev 1. 2. **The Principal:** the decisions Q-1 … Q-11 and the plan's approval, or a revision. 3. Then, only on a separate GO, slice C-0.

## 16. Traceability
D-547 · D-546 · D-489 (3)/(4), D-491, D-536 · D-351 (3), D-367, D-357, D-368, D-347, D-168, D-161, D-213, D-151, D-158, D-353, D-354, D-361, D-362, D-408, D-427, D-428, D-438, D-446, D-455, D-210 (4), D-216 T-4, D-310, D-312, D-331 · M-TDD-01 rev 4 §7 · CR-01, CR-02 · MEM-12 Rev 2.4 (M12R-17) · PBDIGIT-406, PBDIGIT-398, PBDIGIT-444, PBDIGIT-443, PBDIGIT-432 · master plan A-9, A-11.
