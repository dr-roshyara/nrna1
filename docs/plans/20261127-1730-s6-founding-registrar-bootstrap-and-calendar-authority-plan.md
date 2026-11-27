# Plan: S-6 — the founding registrar's first sign-in (I-6 bootstrap) and the calendar-recording authority (D-416), for the synthetic pilot organisation

**Status:** Rev 1 **APPROVED (D-429, 2026-11-27)**. **S-6a and S-6d are authorised** for dev/test, test-first. GB-1 planning is authorised. S-6c, S-6e and Q-1 return in Rev 2.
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
