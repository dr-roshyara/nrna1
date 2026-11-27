# Plan: S-6 — the founding registrar's first sign-in (I-6 bootstrap) and the calendar-recording authority (D-416), for the synthetic pilot organisation

**Status:**
- **Rev 1 APPROVED (D-429, 2026-11-27).** S-6a accepted and merged (D-430); GB-1 accepted and merged (D-432); S-6d authorised, not started.
- **Rev 2 (2026-11-27, §14 below): APPROVED (D-433)** with Q-1 = A and Q-4 … Q-8 = (a). **S-6c-1 is authorised** (development and test, test-first); S-6c-2, S-6e-1 and S-6e-2 each need their own go.
**Story:** PBDIGIT-419 · **Master plan:** rev 4 (D-411) slice S-6, amended by D-423 (minimum target), D-427 and D-428 (DB-4 resolved) · **Register row:** FWJ-S6

## 1. Objective
Make the first working journey's founding step work in development and test, for the synthetic pilot organisation (D-427):
1. **The founding registrar's first sign-in.** Provisioning issues a one-time bootstrap claim; the code reaches the tester through a development-only path; the registrar redeems it, and Identity binds their account to the registrar's person reference.
2. **The organisation's calendar.** The founding registrar records the organisation's time zone and established existence. From then on `OrganisationCalendarQuery::today()` (P2) returns a date, which the newsletter (S-7) and the forum need.

## 2. Background: what discovery found (read-only, 2026-11-27, at `f1da2ec3c`)
| Area | Found | Missing |
|---|---|---|
| **Identity** (I-1 … I-4) | references, ordinary claims (issue, replace, revoke), redemption and binding, outbox, session actor references (I-4, D-365) | **all bootstrap code.** `ClaimStore.php:21` says "Bootstrap claims are not handled here (I-6)", and the migration's `kind` is restricted to `'ordinary'`. There is no `BootstrapSlot` and no `IssueBootstrapClaim` |
| **Code delivery** | `ClaimOutcome` returns the code to the caller only; I-TDD-02 §6.2 says delivery is the organisation's own | **any delivery port**, in every context |
| **Platform founding** (`FoundOrganisation`) | `register`, `verifyCounterparty`, `recordServiceOperationGrant`, `startProvisioning`, `provision`, `markOperational`; tests only | **D-193 F-02 step 6** (founding records, local entries, reference, bootstrap claim, delivery); **no console or HTTP entry point** |
| **Governance founding registrar** | `FoundingRegistrar`, `BootstrapFoundingRegistrar` (refuses unfiled documents); the S-1 `RecordingAuthorityPort` adapter, **not bound** | the `FiledDocuments` adapter (**gate GB-1, not authorised**); **no published query** "is this actor the founding registrar?" |
| **Organisation calendar** | `CalendarAuthority::mayRecord(TenantId, ActorId, CalendarAct)`; the `EstablishTimeZone` and `RecordEstablishedExistence` handlers; the P2 store | **no implementation**, by design: guarded by `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` (D-376, D-416) |
| **Redemption entry point** | the `RedeemClaim` application service (I-3) | **no route, controller or page** |
| **Synthetic organisation fixture** | the test pattern in `tests/Feature/Contexts/Platform/OrganisationProvisioningTest.php:105-136` | **any seeder or command** |

**The consequence:** S-6 is not one slice. Founding step 6b writes the founding documents into the organisation's database, which needs `FiledDocuments`, i.e. gate **GB-1**. The calendar authority needs the recorded founding registrar plus a Governance answer that D-416 says needs its own approval.

## 3. Scope
**In scope:** the slices of §6 for the synthetic pilot, in development and test only.

**Not in scope:**
- a real pilot, production, B-T1 / B-T2, PI-16 / PI-17b;
- I-7;
- the D-179 notices to initial contacts (Platform D-7);
- P3b (PBDIGIT-418);
- S-2b … S-5 and S-7.

## 4. Risk tier
`npm run engineering-path:classify` on the intended paths gives **R2 (EP-01 plan required)**. The paths assessed:
- **R2:** `app/Contexts/Identity/{Domain,Application}/…` (bootstrap slot, `IssueBootstrapClaim`); `app/Contexts/Platform/{Domain,Application}/…` (`FoundOrganisation`, `FoundingApplication`, a delivery port); `database/migrations/…_identity_bootstrap_claims.php`; `config/identity.php`; `routes/web.php`; `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php`.
- **R1:** `PostgresClaims.php`; the Organisation calendar authority adapter; `OrganisationServiceProvider.php`; the Platform delivery adapter; a redemption controller and `RedeemClaim.vue`; a console command; `database/seeders/…`.

**Reclassify** when a slice's paths change materially. No R3 path (policies, `config/auth.php`, `.env*`) is intended. If one becomes necessary, the slice stops and asks for Principal approval.

## 5. Design decisions
### Derived from accepted decisions (no new decision needed)
- **DD-1 (I-6 model, I-TDD-02 rev 12 §9, D-198 … D-200):**
  - `IssueBootstrapClaim(O, R, foundingDecisionRef, bootstrapOpId)`;
  - a permanent `BootstrapSlot.redeemedAt` (INV-CLM-2); at most one `issued` claim (INV-CLM-4); idempotent on `bootstrapOpId`, so a retry gets `AlreadyIssued` with no code (INV-CLM-5); lock order `BootstrapSlot` → `ClaimSlot` → claim rows (INV-CLM-6);
  - a deliberate reissue under a new op id expires every earlier `issued` bootstrap claim;
  - Replace and Revoke refuse bootstrap claims;
  - a 14-day window (D-199);
  - not checked with `manage-claims` (D-196).
- **DD-2 (authority):** the bootstrap binding confers no constitutional authority. The registrar's authority comes from the recorded founding decision (D-148, D-196, D-385, D-391).
- **DD-3 (data):** the platform keeps no address, code or document (§9.3 "Platform retains"; D-166, D-191).
- **DD-4 (calendar):** the organisation database's clock (D-418); no UTC fallback (D-239); `CalendarAuthority` is Organisation-owned and takes the Shared `ActorId` (D-376).

### Recommended here (the Principal approves or changes them with the plan)
- **DD-5 (production lock, D-244 (4) and D-428 (4), (8)): bootstrap issuance and code delivery fail closed in production, in two independent places.**
  1. **In Identity:** an Application port `BootstrapClaimsPermitted`. Its adapter answers "no" whenever the environment is `production`, whatever the configuration says. `IssueBootstrapClaim` refuses with a named reason.
  2. **The delivery port** `RegistrarCodeDelivery` is Platform-owned: provisioning delivers, acting for the organisation (§9.2 6d). Its default binding in every environment is a **refusing** adapter. The development adapter is bound only when the environment is `local` or `testing` **and** a development flag is set.
     - **Its constructor throws in `production`.**
     - **It refuses any address outside the reserved `.test` domain** (enforcing D-427 (1)).
     - **It writes the code to a dedicated file under `storage/`, never to the shared application log**, so the secret does not spread into log aggregation.

  **Architecture tests** prove that the production binding refuses and that no code path can bind the development adapter in production.
- **DD-6 (entry points):**
  - **An administrator console command** creates the synthetic pilot in development and test. It runs `FoundOrganisation` through step 6, using labelled synthetic data (D-428 (1)–(3)). It refuses in production.
  - **A small sign-in page,** "Redeem your invitation code", reached after ordinary account sign-in. It calls the existing `RedeemClaim` and is built on Inertia 2 and the design system.
- **DD-7 (`FoundingApplication.registrarAccount`):** it stays as accepted: it names the platform contact's account (D-193 R-B). The registrar's name and delivery address arrive separately at 6a through the counterparty acting as messenger (D-198 B2). **The two are not merged.**

### NOT decided: needs the Principal (see §9)
- **Q-1: what CalendarAuthority checks, and where its adapter lives.**
- **Q-3: whether GB-1 gets its own plan now.**

## 6. Slices and order
| Slice | What | Contexts | Depends on | Authorised by this plan's approval? |
|---|---|---|---|---|
| **S-6a** | **I-6 in Identity:**<br>• migration: `kind` admits `'bootstrap'`; a `identity_bootstrap_slots` table with a permanent `redeemed_at`;<br>• `IssueBootstrapClaim` plus reissue;<br>• Replace and Revoke refuse bootstrap claims;<br>• `RedeemClaim` sets the slot on a bootstrap redemption;<br>• `BootstrapClaimsPermitted` (DD-5 (1)) | Identity | none | **yes (proposed)** |
| **S-6d** | **The redemption entry point:** route, controller and `RedeemClaim.vue` over the existing I-3 `RedeemClaim`; works for ordinary and bootstrap claims | Identity (HTTP) | none (I-3 merged) | **yes (proposed)** |
| GB-1 | the `FiledDocuments` adapter and a dev/test binding (master plan §4) | Governance | S-1 | **no:** its own plan or go (Q-3) |
| **S-6c** | **Founding step 6 (6a–6d) for the synthetic pilot:**<br>• category A and B submission through the messenger; fingerprints checked;<br>• documents filed;<br>• `BootstrapFoundingRegistrar`;<br>• local entry → `IssueReference` → `IssueBootstrapClaim`;<br>• `RegistrarCodeDelivery` (DD-5 (2));<br>• the console command (DD-6);<br>• administrator instructions.<br>**Acceptance criterion from the S-6a review (S6a-6):** provisioning refuses to issue a bootstrap claim when O is not in `provisioning`, or when O is not the synthetic pilot (D-427). Each gets its own test. Identity cannot check either rule; they belong to the caller | Platform, Governance, Identity | S-6a, GB-1 | **no:** a Rev 2 of this plan after GB-1 |
| **S-6e** | **D-416, `CalendarAuthority`:** its adapter and binding; the absence guard replaced by a "bound only to the decided adapter" guard | Organisation (+ the Q-1 answer) | S-6c, Q-1 | **no:** Rev 2 after the Q-1 decision |

**Order:** S-6a and S-6d first (independent of each other and of GB-1). Then GB-1, S-6c and S-6e.

**When the minimum journey's A-2 ("the registrar can sign in") is met:** after S-6c and S-6d.

**When an organisation has a "today":** after S-6e.

## 7. Slice S-6a in detail (proposed for approval)
**RED first, in a worktree.**

*Unit tests (Identity Domain and Application, fakes):*
1. A first issue returns `issued` with a code.
2. The same op id returns `AlreadyIssued` with no code.
3. A reissue under a new op id expires the earlier claim and issues a new one.
4. Issue after a bootstrap redemption is refused (`BootstrapAlreadyRedeemed`).
5. Replace and Revoke refuse a bootstrap claim.
6. Issuance is refused when `BootstrapClaimsPermitted` says no.
7. The window is 14 days.

*PostgreSQL tests (the isolated harness):*

8. **The migration and its constraints:**
   - the `kind` CHECK admits only `ordinary` and `bootstrap`;
   - there is one bootstrap slot per organisation;
   - `redeemed_at`, once set, cannot be cleared or changed (a trigger), so it is permanent.
9. **Concurrency and lock order:** two concurrent issues with different op ids leave exactly one `issued` claim, and the lock order follows INV-CLM-6.
10. **Redemption** of a bootstrap claim sets `redeemed_at` and binds the account. A second bootstrap claim can never be issued afterwards (INV-CLM-2).
11. **The outbox** reports the redemption.

*Architecture test:*

12. `BootstrapClaimsPermitted`'s production answer is "no", **with a planted fault** to prove the test bites.

**GREEN:** the minimum code. **Guide:** `developer_guide/identity/<next>_i6_bootstrap_claim.md`. **Evidence:** numbered files with `SHA256SUMS`, as in P2.

**Acceptance:**
- unit and PostgreSQL green;
- Architecture shows only the 4 known PBDIGIT-358 failures;
- an independent review;
- the Principal's acceptance (a D-number); then the merge and main-tree verification.

## 8. Slice S-6d in brief (proposed for approval)
- **The flow:** an authenticated route `GET/POST /identity/claims/redeem` → a controller → the existing `RedeemClaim` (with throttling, `RedemptionThrottle`) → `Inertia::render('Identity/RedeemClaim')`.
- **The frontend:** `router.post` with `onSuccess` / `onError` (Inertia 2). Canonical design-system components and `npm run design-check`.
- **Messages** say what failed in plain words (wrong code, expired, already used) **without revealing whether a code exists for someone else**.
- **Tests:** a feature test (PostgreSQL harness) for redemption; the throttle refusal; a guest is redirected to sign-in; the CSRF route stays in the web group.
- **Guide:** an Identity guide, plus a short administrator note on what the registrar sees.

## 9. Open questions for the Principal
- **Q-1 (S-6e; D-416 requires your approval): what the calendar authority checks.** It must answer "is this actor the organisation's recorded founding registrar?" without an Organisation → Governance dependency (D-376).

  **My recommendation:** a Governance published query, `FoundingRegistrarQuery::isFoundingRegistrar(TenantId, PersonRef)`, which reads `FoundingRegistrarRepository`, plus a thin adapter **outside Organisation's Domain and Application**. The adapter maps the `ActorId` to the bound `PersonRef` (Identity binding) and asks Governance.

  **Not decided:** whether that adapter sits in Organisation Infrastructure or in a composition-root integration layer. It needs a short discovery against D-376 and the published-language baseline. I propose to bring Q-1 back as Rev 2 with that discovery, not to decide it now.
- **Q-2: approve this plan with S-6a and S-6d authorised** (development and test, a worktree each, test-first), and S-6c and S-6e planned in Rev 2?
- **Q-3: GB-1.** Should I prepare GB-1's plan (the `FiledDocuments` adapter and a dev/test binding) next, in parallel with S-6a? S-6c cannot start without it.

## 10. Task checklist
- [x] EP-03 discovery (§2); risk tier R2 (§4)
- [x] Plan approved (D-429): Q-2 = S-6a and S-6d authorised; Q-3 = plan GB-1 next; Q-1 deferred to Rev 2
- [x] S-6a RED → GREEN (`2417ce763`) → independent review: ACCEPT WITH CHANGES → follow-up (`8bda23ab8`)
- [ ] S-6a acceptance → merge → main-tree verification (incl. Architecture against a database, S6a-7)
- **Deviation recorded (S6a-12):** §7 items 1–5 were written as PostgreSQL tests rather than unit tests with fakes, which is equivalent or stronger. The refusal is named `BootstrapRedeemed`, not `BootstrapAlreadyRedeemed`. A second test seam (`$afterLocks`) was added to prove the lock order (S6a-2)
- [ ] S-6d RED → GREEN → review → acceptance → merge
- [ ] GB-1 plan (if Q-3 = yes)
- [ ] Rev 2: S-6c and S-6e in detail
- [ ] S-6c, S-6e implementation (after Rev 2 is approved)
- [ ] PBDIGIT-419 closed

## 11. Progress
- 2026-11-27: Rev 1 written after the discovery; awaiting approval.

## 12. Risks
- **R-1: a secret leaks through the development delivery path.** Mitigated by DD-5 (2): `.test` only, a dedicated file, refused in production, architecture-tested.
- **R-2: bootstrap reaches production by configuration.** Mitigated by the two independent locks in DD-5.
- **R-3: S-6c's scope grows** (document streaming, PI-16). **For the synthetic pilot,** documents are synthetic fixtures submitted in-process. The real upload path (PI-16) stays out of scope and is recorded as such.
- **R-4: replacing the CalendarAuthority absence guard** could open the port to any adapter. S-6e replaces the guard with "exactly the decided adapter", **never deleting it** without a replacement.
- **R-5: concurrency** in bootstrap issuance. Covered by PostgreSQL test 9.

## 13. Next actions
1. **The Principal decides Q-1 … Q-3 and approves or revises this plan.**
2. On approval: an S-6a worktree, RED first.

**Traceability:** D-148, D-166, D-191, D-193, D-196, D-198 … D-200, D-239, D-244, D-365, D-376, D-385, D-391, D-411, D-416, D-418, D-423, D-427, D-428 · I-TDD-02 rev 12 §6.2, §9 · story PBDIGIT-419 · master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` §S-6, GB-1.

---

## 14. Rev 2 (2026-11-27, Session A): S-6c (founding step 6) and S-6e (the calendar-recording authority), CANDIDATE

### 14.1 Where we stand
- **Done:** S-6a (D-430, merged `98256ccb8`) and GB-1 (D-432, merged `ff7adc131`). Authorised and not started: S-6d (the redemption page).
- **Still missing for the registrar's first sign-in (A-2) and the organisation's first "today":**
  - founding step 6 (S-6c), which is not implemented: `FoundOrganisation` has no hook between `provision` and `markOperational`;
  - the calendar-recording authority (S-6e), which has no implementation, by design (D-376, D-416).

### 14.2 Discovery (read-only, 2026-11-27, at `0e22de394`)
| # | Fact | Source |
|---|---|---|
| F1 | Founding steps today:<br>• `register` (pending); 2a `verifyCounterparty`; 2b grant; 2c `startProvisioning`;<br>• **3 `provision`**: a dedicated child process, `platform:prepare-organisation-database`, inside `DedicatedProvisioningProcess`; it establishes an `OrganisationContext`, migrates, writes `organisation_identity`, and releases the context;<br>• **5 `markOperational`**: needs a current schema, the probe, and an active initial-contact account.<br>**No step 6 and no hook.** | `Platform/Application/FoundOrganisation.php`, `OrganisationDatabasePreparer.php` |
| F2 | The design says step 6 writes the founding records **before `operational`**: documents (6a, 6b), the local entries E of the registrar and initial contacts, `IssueReference(O, E)` → R and `IssueBootstrapClaim` (6c), the code sent once (6d). `bootstrapOpId` is recorded in **provisioning's own step log before the call** (§9.3); no address is kept or read back | Platform design F-02, F-03; I-TDD-02 §9.2–9.4 |
| F3 | **Routing starts only at `operational`**, so before it `RoutedOrganisationConnection` refuses. GB-1's and the Governance store's routed adapters therefore do not work during step 6, unless the dedicated process is made a routed operation for its one organisation (the tests do this by binding the `OrganisationContext` instance) | `ResolutionService.php:35-36`; `RoutedGovernanceStoreTest` |
| F4 | **No organisation-local person or entry table exists** (S-3 is not built). `LocalEntryRef` is opaque, 1–128 non-space characters. `IssueReference` has no production caller | Identity `LocalEntryRef`, `IssueReference` |
| F5 | Governance `PersonRef` and `PositionId` are opaque non-empty strings; Identity's R is 32 hex. **No decision maps Governance's `PersonRef` to Identity's R.** `BootstrapFoundingRegistrar` needs no existing position | Governance Domain; register (D-113, D-244 (3)) |
| F6 | No code-delivery port exists. The `EnvironmentBootstrapClaimsPermitted` lock is the precedent. DD-5 (2) (approved, D-429) specifies `RegistrarCodeDelivery` | Identity; plan §5 |
| F7 | `CalendarAuthority::mayRecord(TenantId, ActorId, CalendarAct)` takes the Shared `ActorId`, any non-empty string. **There is no Governance published query "is X the founding registrar?"**, and no Governance type in `published-language.json` (A-3). Cross-context adapters follow one pattern: a consumer-owned port, with the adapter in the consumer's Infrastructure importing the provider's Application, baselined (Platform → Identity ×5) | D-376, D-381, D-416; `ArchitectureRatchet` |
| F8 | **Nothing turns a session into an `ActorId`;** Identity gives the session's R via `SessionActorRefs`. **No command or page invokes the calendar commands** | Identity I-4; Organisation |
| F9 | Nothing runs `FoundOrganisation` outside tests. The provisioning test shows what a run needs: a cluster, `env:` login, the child-process environment, and stubs for the legacy register and contact accounts | `OrganisationProvisioningTest.php` |

### 14.3 Risk tier
`npm run engineering-path:classify` gives **R2** (EP-01 plan required); **no R3 path is intended**. Paths assessed:
- **Platform Application and Domain:** `FoundOrganisation`, ports `FoundingRecords`, `RegistrarCodeDelivery`, `FoundingStepLog`, `Domain/FoundingSubmission`;
- **Governance:** `PublishedLanguage/FoundingRegistrarQuery`;
- **Shared and configuration:** a central migration (the step log), `config/platform.php` (new), `routes/web.php`, `tests/Architecture/baselines/published-language.json`, `OrganisationCalendarAuthorityAbsenceTest`;
- **Infrastructure (R1):** Platform `GovernanceFoundingRecords`, `DevelopmentFileRegistrarCodeDelivery`, `RefusingRegistrarCodeDelivery`, `Console/FoundSyntheticPilotCommand`; Organisation `Calendar/GovernanceFoundingRegistrarCalendarAuthority` and `OrganisationServiceProvider`.

### 14.4 Decisions needed (the Principal; each with my recommendation)
- **Q-4: how step 6 writes into the organisation before `operational`.**
  - **(a, recommended)** The dedicated provisioning process (F1), after migrating, **binds its own `OrganisationContext`** so that it is a routed operation for exactly that organisation and no other. Governance, Identity and GB-1 run unchanged through their normal ports.
    - Platform calls them through a Platform-owned port `FoundingRecords`, whose adapter sits in Platform Infrastructure: the existing Platform → Identity pattern, baselined.
    - Routing for every other process stays as it is: only at `operational`.
  - (b) Governance exposes a "provisioning-scope" factory over a raw connection. Rejected: it duplicates the routing rule inside Governance.
- **Q-5: the registrar's local entry E** (S-3 is not built).
  - **(a, recommended)** A fixed, opaque entry reference **`founding:registrar`** per organisation. `IssueReference(O, E)` is idempotent on (O, E), so a retry gets the same R. S-3, when built, adopts this entry rather than creating a second one.
  - **Category-A data (name, address):** in this slice the registrar's name is not stored anywhere (no S-3 table exists). The `.test` address is used only to deliver the code and is never stored (D-166, B2).
  - (b) Build a minimal S-3 person record first. Rejected for the minimum journey: it pulls S-3's member-number decisions (D-392, D-413) forward.
- **Q-6: the registrar's Governance `PersonRef`.**
  - **(a, recommended)** The founding registrar's Governance `PersonRef` **is Identity's R** (its 32-hex value). D-113 says Identity issues the organisation's opaque `PersonRef`; this records that, for this path, they are one value.
  - This is what lets S-6e recognise a signed-in registrar.
- **Q-7: the initial contacts' local entries and `PersonRef`s** (F-02 step 6).
  - **(a, recommended)** **Deferred.** They are not needed for the registrar's sign-in or the calendar; their D-179 notices wait for Platform D-7 anyway. `markOperational`'s existing contact-account check is unchanged.
- **Q-8: "synthetic pilot only" (D-427, D-430 (2)).**
  - **(a, recommended)** Step 6 refuses unless:
    - the environment is `local` or `testing`;
    - the organisation's id is in a configuration allow-list `platform.synthetic_pilots` (empty by default);
    - the organisation is in `provisioning`.
  - These are three independent checks, each tested. The Identity bootstrap lock (S-6a) remains the fourth.
- **Q-1 (from Rev 1): what the calendar authority checks, and where it sits** (D-416 requires this decision).
  - **(A, recommended)** **A new Governance published query** `FoundingRegistrarQuery::isFoundingRegistrar(TenantId, string $personRef, int $day): bool`:
    - "a founding registrar is recorded; this is its holder; the day is not before its start; its documents are filed" (the same rule as `FoundingRegistrarRecordingAuthority`);
    - its implementation reuses that rule;
    - the query type is added to `published-language.json`.

    **The Organisation adapter** `GovernanceFoundingRegistrarCalendarAuthority` sits in Organisation Infrastructure and calls it. Organisation's Domain and Application import nothing new (D-376 holds). **The `ActorId`** carries the registrar's `PersonRef` (= R, Q-6), produced at the HTTP edge from `SessionActorRefs`. **The bootstrap binding is never cited as authority** (D-391 (5)): R comes from the binding, but the authority comes from Governance's founding-registrar record.
  - (B) The same adapter importing Governance Application directly, as a baselined exception. Workable, but it widens the baseline ceilings.
  - (C) Governance implements Organisation's port. Rejected: it reverses the dependency and needs Organisation's port published.

### 14.5 Slices (each: own worktree, RED → GREEN, independent review, the Principal's acceptance, merge, main-tree verification)
| Slice | What | Depends on |
|---|---|---|
| **S-6c-1** | **Founding step 6 in Platform:**<br>• `FoundOrganisation::recordFoundingRecords(TenantId, FoundingSubmission)`, allowed only in `provisioning`;<br>• `FoundingSubmission` (documents with their expected fingerprints, the registrar's `.test` address, the founding-decision reference) is **in memory only**;<br>• `FoundingStepLog`: a central table holding `bootstrapOpId`s and step outcomes, **no address or code** (§9.3);<br>• `FoundingRecords` port + adapter, run inside the dedicated process routed to its organisation (Q-4): file both documents (GB-1) → `IssueReference(O, 'founding:registrar')` (Q-5) → `BootstrapFoundingRegistrar` with person = R (Q-6) → log the op id → `IssueBootstrapClaim` → deliver the code once;<br>• **retry:** `AlreadyIssued` leads to a deliberate reissue under a new op id;<br>• `RegistrarCodeDelivery` with a **refusing default** and a **development adapter** (DD-5 (2): constructor throws in production, `.test` only, a dedicated file under `storage/`);<br>• the Q-8 gates | Q-4 … Q-8 |
| **S-6c-2** | **Administrator command** `platform:found-synthetic-pilot`. In development and test only, it walks `register` → `verifyCounterparty` → grant → `startProvisioning` → `provision` → step 6 → `markOperational` for one allow-listed synthetic organisation:<br>• **inputs:** existing synthetic accounts (registrar and contact, made with `.test` e-mails through ordinary registration) and fixture documents;<br>• **administrator instructions:** how to set up the cluster, the allow-list and the flags, and where the code appears | S-6c-1 |
| **S-6d** | (authorised by D-429) the "Redeem your invitation code" page over the existing `RedeemClaim` | — |
| **S-6e-1** | **Q-1 (A):**<br>• the Governance `FoundingRegistrarQuery` (published);<br>• the Organisation adapter;<br>• binding `CalendarAuthority`;<br>• **`OrganisationCalendarAuthorityAbsenceTest` replaced** by a guard that requires **exactly this one** implementation (R-4: never deleted without replacement) | Q-1, Q-6 |
| **S-6e-2** | **A minimal signed-in page** where the founding registrar establishes the time zone and records the established existence:<br>• session → `SessionActorRefs` → `ActorId(R)` → the calendar commands;<br>• built on Inertia 2 and the design system;<br>• **after it, `OrganisationCalendarQuery::today()` answers** | S-6e-1, S-6d (sign-in) |

**Order:**
1. S-6c-1 → S-6c-2. S-6d alongside or right after; it is needed for A-2.
2. S-6e-1 → S-6e-2.

**Milestone:** the synthetic registrar signs in, redeems the code, and records the calendar. The organisation then has a "today". That is the founding journey the newsletter (S-7) and the root forum build on.

### 14.6 Risks
- **R-6:** "routed during provisioning" must not leak to other processes. Mitigation: bind it only inside `DedicatedProvisioningProcess` for its own organisation, with an architecture test.
- **R-7:** the code reaches a log. Mitigation: DD-5 (2) and the GB1-1 lesson (no bindings in exceptions); a test that the code appears only in the dedicated file.
- **R-8:** Q-5's fixed entry later conflicts with S-3. Mitigation: S-3's plan must adopt `founding:registrar`; recorded as an S-3 dependency.
- **R-9:** the published query widens Governance's published language. Mitigation: one query and one answer, named in the baseline, with a test.

### 14.6a Progress (Rev 2)
- [x] D-433: Rev 2 approved; S-6c-1 authorised.
- [x] **S-6c-1 implemented test-first** on branch `platform/s6c1-founding-step-6` (base `7cacda7e2`):
  - **commits:** `6e0522d9d`, `7bb568f24`, `c984e6774`, `e81743258`, `64dcb8e03`; evidence `9b64e6a57`;
  - **tests:** end-to-end 4, regression 323 PostgreSQL, unit 630; worktree Architecture: no failures; planted faults F1 … F7 caught;
  - **tested-code hash:** `bfe48b8c…`.
- **Recorded design detail (within Q-4, not a new decision):**
  - the submission reaches the dedicated process on its **standard input** only;
  - founding step 6 is a **mode of the existing** `platform:prepare-organisation-database` command, so the "only this command is the dedicated process" guard stays intact;
  - the Governance and Identity adapters are **one class each** (two in all), to keep the import exceptions to 11.
- [x] S-6c-1 independent review: ACCEPT WITH CHANGES, no blocker (`docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6c1-independent-implementation-review.md`).
- [x] **S-6c-1 review findings fixed** on the same branch (the Principal's go: "fix S-6c-1"), commit `b304d778d`; evidence 26–35; tested-code hash `cbd946f8…` = committed:
  - S6c1-1: a per-organisation session advisory lock on the central connection around the whole step; a second run is refused at once;
  - S6c1-2: Identity's `bootstrap-redeemed` / `reference-bound` answered "already redeemed", and the step settles;
  - S6c1-3, -4, -6 … -9, -11, -12 fixed; S6c1-10 partly (year ≥ 1; no structured error line); S6c1-13 → PBDIGIT-422;
  - tests: end-to-end 8 + Identity adapter 4; PostgreSQL regression 330; planted faults P1 … P3 caught.
- **Differences from the approved S-6c-1 row, recorded for the Principal (review S6c1-5; no code change asked, the Principal decides at acceptance):**
  1. the row names `FoundOrganisation::recordFoundingRecords(TenantId, FoundingSubmission)`; a **separate application service `RecordFoundingRecords`** was built instead (the administrator's side), keeping `FoundOrganisation`'s steps 1–3 and 7 unchanged;
  2. D-433 Q-4 names **one `FoundingRecords` port**; the implementation has **six consumer-owned ports** (`FounderDocuments`, `FoundingRegistrars`, `RegistrarReferences`, `BootstrapClaims`, `FoundingStepLog`, `RegistrarCodeDelivery`; plus `SyntheticPilots` and `FoundingRecordsProvisioner`), each answered by one of the two adapters or by provisioning's own infrastructure;
  3. §14.3 places `FoundingSubmission` in **Domain**; it sits in **Application** (it is a transport of the request, holding bytes and an address that never persist; no invariant of the organisation lives in it).
- [x] **S-6c-1 ACCEPTED (D-434)** with the three differences above accepted as the design; merged `b93c5fe7e` (`--no-ff`); main-tree verified (evidence 36): unit 243 OK; Architecture only the 4 known PBDIGIT-358 failures; PostgreSQL Platform + Identity + Governance 331 OK.
- [ ] S-6c-2, S-6e-1, S-6e-2: each needs its own go.

### 14.7 Next actions
1. ~~The Principal decides Q-1 and Q-4 … Q-8~~ (done: D-433).
2. ~~S-6c-1 in its own worktree, RED first~~ (done; reviewed; findings fixed, `b304d778d`).
3. ~~The Principal accepts S-6c-1 (D-434)~~ (done; merged `b93c5fe7e`, verified).
4. **A separate decision gate for S-6c-2** (the administrator command for the synthetic pilot). Not started; needs its own go.

**Traceability (Rev 2):** D-113, D-148, D-166, D-175, D-176, D-179, D-233, D-244, D-288, D-363, D-376, D-381, D-391, D-392, D-413, D-416, D-427 … D-432 · I-TDD-02 §9.2–9.4 · Platform design F-02, F-03 · story PBDIGIT-419.

## 15. S-6d in detail (2026-11-27, Session A; within the scope authorised by D-429; started on the Principal's "Start S-6d (Recommended)")

### 15.1 Objective (business)
The founding registrar of a new party or association has received a one-time code (S-6c-1). **S-6d gives them the page where they type it, while signed in**, so their account becomes "R of O" (the I-3 binding) and the minimum journey's A-2 ("the registrar can sign in") is met. The same page serves every claim code (ordinary and bootstrap). **The binding grants nothing by itself** (I-3; D-148): authority comes from the recorded founding decision.

### 15.2 Strategic DDD
- **Owner:** Identity (claims, redemption, binding). S-6d is Identity's **HTTP adapter** over its existing application service `RedeemClaim` (I-3, accepted D-327). No other context is touched; no published language changes; no ownership or context-map change.
- **Canonical discovery:** `RedeemClaim`, `RedemptionOutcome`, `RedemptionRefusal::publicMessage()` (PI-8), `CurrentAccount` → `LaravelCurrentAccount`, `RedemptionThrottle` → `PostgresRedemptionThrottle` (bound, config `identity.redemption_throttle.*`), the canonical components `Button`, `Card`, `Input`, `PublicDigitLayout`. Nothing new is modelled: no aggregate, value object or port in Domain/Application.

### 15.3 Disagreement recorded (§8 wording vs. PI-8) and the resolution taken
§8 says messages name what failed ("wrong code, expired, already used") *without revealing whether a code exists for someone else*. The two halves conflict: "expired" or "already used" can only be said of an existing code. **I-3's accepted design (PI-8) gives one neutral message for every refusal; S-6d keeps it.** The page shows one plain-words message that names no case. Conditions about the person's **own** account are handled before any code is looked at: not signed in → sign-in (`auth`); e-mail not verified → the verification notice (`verified`). **The Principal may override this at acceptance.**

### 15.4 Design (Infrastructure only)
- `app/Contexts/Identity/Infrastructure/Http/routes.php`, loaded by `IdentityServiceProvider::boot` via `loadRoutesFrom` (route:cache compatible, as Platform's): `GET /identity/claims/redeem` → the page; `POST /identity/claims/redeem` → redeem. Middleware `web`, `auth`, `verified`; names `identity.claims.redeem` / `identity.claims.redeem.store`.
- `RedeemClaimController` (Infrastructure/Http): builds `RedeemClaimCommand(typed code, client key = request IP)`, calls `RedeemClaim`, and
  - `bound` / `already-bound` → redirect back with a flash success (no organisation name or id shown: the outcome's id is not rendered);
  - `refused` → redirect back with one validation error on `code` = `RedemptionRefusal::publicMessage()` — identical for every reason, `Throttled` included;
  - `IdentityUnavailable` → redirect back with a neutral "try again later" error (fail closed, never a guess).
  - Validation: `code` required string, max 64; a malformed code goes to `RedeemClaim` (which counts it against the throttle), never answered differently.
  - The typed code is never logged, flashed back or put in the session (`dontFlash`).
- **Production lock (D-244, D-327: I-3 is development and test only):** `RedemptionEntryPermitted` in Identity Infrastructure: open only when the environment is `local`/`testing` **and** `identity.redemption_entry.enabled` is true; otherwise both routes answer **404**. An architecture test proves the production answer is "no" (with a planted fault).
- `resources/js/Pages/Identity/RedeemClaim.vue`: `PublicDigitLayout`, `Card`, `Input`, `Button`; Inertia 2 `useForm` + `form.post(route(...), { preserveScroll, onSuccess, onError, onFinish })`; semantic tokens only; the error in `role="alert"`; `aria-busy` while posting; `autocomplete="one-time-code"`; locales `en`, `de`, `np` under `resources/js/locales/pages/identity-redeem/`.

### 15.5 Tests (RED first)
- **Feature, PostgreSQL harness** (`tests/Feature/Contexts/Identity/RedeemClaimHttpTest.php`): a guest is redirected to sign-in; the page renders `Identity/RedeemClaim`; a valid bootstrap code binds R (slot marker set) and redirects with success; a valid ordinary code binds; a wrong, a malformed, an expired and an already-used code each give the **same** error text; after the throttle limit the error text is still the same and no binding happens; the code is not in the session or flash; the route is in the `web` group (CSRF); with the lock closed both routes answer 404.
- **Architecture** (`tests/Architecture/IdentityRedeemEntryTest.php`): the lock's production answer is "no" whatever the flag; the controller calls only `RedeemClaim` (no Identity table, no `DB::`); planted faults.
- **Vue unit** (`RedeemClaim.spec.js`): one `h1`; label bound to the input; submit posts through Inertia's form to the named route; the server's error is shown in `role="alert"`; the success flash is shown; busy state; the three locales have the same keys.
- **`npm run design-check`**: no new violations.

### 15.6 Risk tier
`npm run engineering-path:classify` on the intended paths: **R2** (plan required) — the new `tests/Architecture` guard; the rest R1/R0. Covered by D-429 and this section.

### 15.7 Acceptance
Unit, Vue and PostgreSQL green; Architecture only the 4 PBDIGIT-358 failures (main tree); design-check clean; an independent review; the Principal's acceptance (a D-number); merge; main-tree verification. **Guide:** `developer_guide/identity/<next>_s6d_redeem_claim_page.md` with administrator instructions (how to switch the page on in development, what the registrar sees).

### 15.8 Not in S-6d
S-6c-2 (the administrator command), S-6e, PBDIGIT-422, production, any message distinguishing refusal reasons.

### 15.9 Progress
- [x] Implemented test-first on branch `identity/s6d-redeem-claim-page` (base `f4abb8171`), commit `91463fe1c`; evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/` 01–09; tested-code hash `57db6d53…` equal to the committed code.
- Tests: feature 10 (PostgreSQL), architecture 2, Vue 8; regression unit 243, PostgreSQL Identity + Platform 247, Vitest 508 (1 pre-existing failure, also on the base); design-check 91 = main tree. Planted faults Q1 … Q3 caught.
- Design detail recorded (within §15.4): the lock is a route middleware placed **before** `auth`, so a closed page is a 404 for guests too; the "unavailable" notice uses `Card variant="danger"` (the theme defines only `danger-500/600`).
- [x] Independent review: ACCEPT WITH CHANGES, no blocker (`docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6d-independent-implementation-review.md`); the reviewer agrees with §15.3.
- [x] **Review findings fixed** (the Principal's go), branch commit `36d06d484`, evidence 10–15 (fix-delta hash `76d3f320…` = committed): body-only code read, content-free outage report, guest lock order tested, bound person checked, keep-guard widened, no nested `main`, focus on success, wording corrected; planted faults R1 … R4 caught; PostgreSQL Identity + Platform 252 OK. S6d-14 and S6d-15 moved to PBDIGIT-423.
- **Deviations from §15.4, recorded for the Principal (review S6d-6):**
  1. §15.4 says "`code` required string, max 64". Instead there is **no validation**: a typed string is cut to 128 characters and handed to `RedeemClaim`, which counts a malformed code against the throttle. `$request->validate()` would flash the typed code back into the session.
  2. §15.4 names **`dontFlash`** for `code`. It was **not added**: no S-6d path flashes input (guarded by the architecture test), and the global `dontFlash` would also change other forms (for example voting codes).
  3. §15.4 lists **`onSuccess` / `onError`**; the page uses **`onFinish` only**. The state comes from props (`success`) and `form.errors`, which Inertia keeps across the redirect.
- [x] **S-6d ACCEPTED (D-435)**, including §15.3 and the three deviations above; merged `58a0aee18` (`--no-ff`); main-tree verified (evidence 16): unit 243 OK; Architecture only the 4 known PBDIGIT-358 failures; Vitest (page + ThemeTokens) 14 OK; PostgreSQL Identity + Platform 252 OK.

## 16. Rev 3 (2026-11-27, Session A): S-6c-2, the synthetic-pilot founding command — DECISION GATE (CANDIDATE, not approved)

### 16.1 Objective (business)
A development or test administrator can **found the synthetic pilot party end to end with one command**: register it, verify the counterparty, record the service-operation grant, provision its own database, write its founding records and deliver the registrar's one-time code (step 6), and mark it `operational`. The founding registrar then redeems the code on the S-6d page. This is the first time `FoundOrganisation` runs outside tests (plan §14.2 F9), and it gives the **end-to-end evidence for A-2** that S-6c-1 and S-6d each lack (D-435 (3)).

### 16.2 Strategic DDD
- **Owner:** Platform (the founding journey, `FoundOrganisation`, D-193 F-02). The command is Platform's administrator entry point (DD-6).
- **Other contexts:** Identity and Governance are reached only as S-6c-1 already does (D-433 Q-4, D-434): no new port, no new import exception. Accounts are read through the existing `ContactAccounts` port (`IdentityContactAccounts`).
- No published language, ownership or context-map change.

### 16.3 Canonical discovery (read-only)
- `FoundOrganisation` has `register`, `verifyCounterparty`, `recordServiceOperationGrant`, `startProvisioning`, `provision`, `markOperational`; `RecordFoundingRecords` is step 6 (D-434). All are bound in `PlatformServiceProvider` with real adapters (`PostgresLegacyOrganisationRegister`, `ProcessOrganisationProvisioner`, `PostgresOrganisationReadinessProbe`, `IdentityContactAccounts`).
- `provision` needs a `DatabaseLocator(cluster, database, login ref)`; step 3 **prepares** an existing, empty database in its dedicated process; it never creates one.
- `markOperational` requires at least one initial contact with an **active account** (D-193 F-07).
- `FoundingApplication` needs an evidence reference, the registrar's account id and ≥ 1 initial-contact account ids; `ServiceOperationGrant` needs a terms version, a time, the accepting person and the founding documents' fingerprints.
- Step 6 refuses unless the organisation is on `platform.synthetic_pilots` (Q-8) — so the id must be known **before** the run.
- Existing console commands: `platform:prepare-organisation-database`, `OperateOnOrganisationCommand`, `FanOutCommand`. No founding command exists.

### 16.4 Proposed design
- **Application:** `FoundSyntheticPilot` (Platform Application; orchestration stays in Application, as D-434 accepted for `RecordFoundingRecords`) walks the steps in order and **resumes**: each step is skipped when the registry already shows it done, so a rerun after a refusal continues where it stopped. It takes a `SyntheticPilotRequest` DTO (no arrays across the boundary).
- **Infrastructure:** `platform:found-synthetic-pilot` (`FoundSyntheticPilotCommand`) parses the options into the DTO, prints one line per step, and prints **where** the code file is — never the code, never the address.
- **Locks (unchanged, reused):** refuses outside `local`/`testing` and for an organisation not on `platform.synthetic_pilots` **before any step**; the four step-6 locks of S-6c-1 still apply inside.
- **Synthetic data (D-428 (1)–(3)):** every generated value is labelled synthetic (the documents' text, the evidence and agreement references, the terms version).

### 16.5 Decisions needed (the Principal; each with my recommendation)
- **Q-9 — the organisation id.** **(a, recommended)** The administrator chooses a UUID, puts it on `PLATFORM_SYNTHETIC_PILOTS` first, and passes it with `--organisation`; the command refuses an id not on the list. (b) The command generates one and stops, asking the administrator to allow-list it. *(a) keeps the allow-list the single, deliberate act of opening founding for an id.*
- **Q-10 — the organisation's database.** **(a, recommended)** The administrator creates an **empty** database beforehand and passes `--cluster`, `--database` and `--login` (an `env:` reference); the command never creates databases (creating one is an infrastructure act, outside provisioning's step 3). (b) The command creates it. *(b) would need database-creation privileges in the application.*
- **Q-11 — the founding documents.** **(a, recommended)** The command generates two small, clearly labelled synthetic documents (statutes; naming decision) in memory and computes their fingerprints. (b) The administrator passes files. *(a) can never pick up a real party's document by mistake (D-428).*
- **Q-12 — the accounts.** **(a, recommended)** The registrar's and the initial contact's accounts must **already exist** (ordinary registration with `.test` e-mails, verified) and are passed by e-mail; the command looks up their ids and refuses an unknown or inactive account. It never creates accounts (Identity's and registration's job). (b) The command creates them.
- **Q-13 — the registrar's delivery address.** **(a, recommended)** `--registrar-address`, a `.test` address (the development delivery refuses anything else); it is used for delivery only and never stored (D-433 Q-5).
- **Q-14 — the end-to-end evidence.** **(a, recommended)** A PostgreSQL end-to-end test runs the command for a synthetic pilot and then **redeems the delivered code through the S-6d page** (A-2 evidence), plus refusal and resume cases.

### 16.6 Tests (RED first)
- **Unit (`FoundSyntheticPilotTest`, fakes):** the order of the steps; resume after each possible stop (each done step skipped, nothing repeated); refusal before any step outside `local`/`testing` and for an id not on the allow-list; refusal for an unknown or inactive account; the generated documents are labelled synthetic and their fingerprints match; no address or code in any output or exception.
- **PostgreSQL end to end (`FoundSyntheticPilotEndToEndTest`):** the command founds a synthetic pilot to `operational` (registry, organisation database, founding records, step log, code file); the founding registrar redeems the code on `/identity/claims/redeem` and R of O is bound to their Person; a rerun after success changes nothing; a rerun after a stop resumes; an id not allow-listed is refused before any registry row exists.
- **Architecture:** the command and `FoundSyntheticPilot` are guarded by `PlatformFoundingStep6LockTest` (refused outside `local`/`testing`), with a planted fault; the command never prints a code.
- **Planted faults** for the allow-list check, the environment check and the resume rule.

### 16.7 Risk tier
`npm run engineering-path:classify` on the intended paths (`app/Contexts/Platform/Application/{FoundSyntheticPilot,SyntheticPilotRequest}.php`, `app/Contexts/Platform/Infrastructure/Console/FoundSyntheticPilotCommand.php`, `PlatformServiceProvider.php`, the three test files, `developer_guide/platform/17_…`): **R2** (plan required) — Application files and the architecture guard.

### 16.8 Acceptance
Unit and PostgreSQL green; Architecture only the 4 PBDIGIT-358 failures (main tree); an independent review; the Principal's acceptance (a D-number); merge; main-tree verification. **Guide:** `developer_guide/platform/17_found_synthetic_pilot_command.md` with **administrator instructions** (cluster, empty database, allow-list, flags, accounts, running, resuming, where the code appears, cleaning up a synthetic pilot in development).

### 16.9 Not in S-6c-2
Production; real parties or documents; a real code delivery; the initial contacts' references (deferred, D-433 Q-7); S-6e; PBDIGIT-422 (reissue after expiry); creating accounts or databases.

### 16.10 Status
**DECIDED (D-436): split.** **S-6c-2a (evidence-only end-to-end test) authorised**; S-6c-2b (the command) deferred with Q-9 … Q-13 on record; next, the minimum Membership capability gate. *(Originally: CANDIDATE awaiting Q-9 … Q-14.)*

### 16.11 The Principal DDD Architect's six gate questions (review of 2026-11-27), answered
1. **Is S-6c-2 genuinely necessary for the integrated evidence?** **Not for the evidence alone.** A-2's missing proof is one chain: step 6 delivers the code → the registrar redeems it on the S-6d page → R of O is bound to their Person. That chain can be proven by **one end-to-end test** that reuses S-6c-1's harness (founding steps 1–6 through `FoundOrganisation` and `RecordFoundingRecords`, as `FoundingStep6EndToEndTest` already does) and then posts the delivered code to `/identity/claims/redeem`. **No production code is needed for that.** The command adds something different: an **operator capability**, a way for a developer or tester to create a live synthetic pilot by hand, for example to work on Membership against a real organisation. That is useful, but it is not evidence.
2. **Can it stay a narrow administrator command?** Yes, as §16.4 designs it: one command, one synthetic organisation, calling the existing steps in order; no provisioning framework, no new port, no general "run any step" interface.
3. **Does it use existing application capabilities?** Yes: `FoundOrganisation` (steps 1–5, 7) and `RecordFoundingRecords` (step 6, D-434). It bypasses no context: Identity and Governance are reached only through the S-6c-1 adapters; accounts only through `ContactAccounts`.
4. **Is the synthetic-only restriction enforced technically?** Yes: `EnvironmentSyntheticPilots` (environment `local`/`testing` AND the id on `platform.synthetic_pilots`) is checked **before any step**, and the four step-6 locks still apply inside (D-434 (4)); an architecture guard with a planted fault is planned.
5. **Can the full founding path be demonstrated without touching production?** Yes: everything runs on the isolated PostgreSQL harness, and every lock refuses production.
6. **The smallest test-first implementation that proves the registrar can receive and redeem the claim:** **S-6c-2a, evidence only** — extend the S-6c-1 end-to-end test (or add one beside it) so that after step 6 the synthetic registrar redeems the delivered code through the S-6d HTTP route and the binding to their Person is asserted. **Test code only; no new production code.** One known technical point: in that harness the central database is `platform_central`, while the HTTP redemption uses the default connection; the test must point the default connection at `platform_central` for the request (test configuration, not a product change).

**Recommendation (Session A), in line with the review's direction:** split the gate.
- **S-6c-2a now:** the evidence-only end-to-end test above (smallest slice; closes A-2 with integrated evidence).
- **S-6c-2b (the command) deferred** until Membership work actually needs a live synthetic pilot by hand; Q-9 … Q-13 stay recorded here for that moment. Q-14 is satisfied by S-6c-2a.
- **Then move to the minimum Membership capability**, as the review directs.
