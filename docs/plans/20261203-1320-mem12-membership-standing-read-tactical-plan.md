# MEM-12: the Membership standing read at a point in time, tactical plan (EP-01)

| | |
|---|---|
| **Status** | **Rev 2.4: APPROVED by the Principal (D-491, 2026-12-03).** **No implementation is authorised:** M-1 waits until S-5 Steps 5–9 are completed and accepted (D-442 Q-N1), and then needs its own go. This plan makes no code, test, migration or story change. |
| **Authorisation** | **D-489 (5)** (register §11.286, `212daa2bf`): MEM-12 tactical planning only, in parallel with S-5. It is limited to the Membership standing read needed by Communication and Deliberation: standing at a specified point in time; organisation isolation; one authoritative Membership source; no second Membership authority; evidence and acceptance criteria for A-9. **The Principal's decisions on the Rev 1 review (2026-12-03)** authorise this Rev 2, text only. They are listed in §1.2. **D-490** records them and the decisions on the Rev 2 review, and authorised Rev 2.1. **The Principal (2026-12-03)** authorised Rev 2.2 and Rev 2.3, text only, and then (**D-491**) approved this plan, authorised **Rev 2.4** (M23R-1, M23R-2; no further review), chose **M1-T6 option A**, and accepted **A-9's owner as MEM-12 + K-4** (MP:35). |
| **Builds on** | `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` Rev 3 ("the B0 plan"; D-450, D-451; B0 ACCEPTED D-456). **This is the tactical next step after B0, not a second contract.** |
| **Baseline** | Branch `election-flow-updated` at `fbe0c1c84` (Rev 2: `f10d20624`). |
| **Story** | None yet. PBDIGIT-429 (B0) is DONE and is not reopened. A new story is created when M-1 is authorised (§11). |

## 1. Revision history and the Principal's decisions
### 1.1 History
- **Rev 1** (`30d287712`): drafted by a planning agent for Session A under D-489 (5).
- **Independent review of Rev 1:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-independent-review.md` (`0a314a15f`): **REVISE**. MAJOR M12R-1 … M12R-5; MINOR M12R-6 … M12R-15; observations M12R-16, M12R-17.
- **Rev 2** (`f10d20624`): rewritten by Session A to answer M12R-1 … M12R-17 and the Principal's decisions; traced in §16.
- **Independent review of Rev 2:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-rev2-independent-review.md`: **ACCEPT WITH CONDITIONS**; MAJOR M2R-1, M2R-2; MINOR M2R-3 … M2R-5; observations M2R-6 … M2R-11.
- **D-490:** INV-K owned by Organisation for establishment and preservation; a routed planted-fault read-only check added to M-1; M1-T1 dropped; B0 T-4/T-5 reused with planted faults; M1-T6 routed only; a pointer in PBDIGIT-398; the PQ-1/4/5/6/7 decisions preserved. Rev 2.1 authorised, text only.
- **Rev 2.1** (`1f088a8d1`): answers M2R-1 … M2R-11 (§21).
- **Focused review of Rev 2.1:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-rev2-1-focused-review.md` (`ea0672ba3`): **ACCEPT WITH CONDITIONS**; MAJOR M21R-1, M21R-2; MINOR M21R-3 … M21R-6; observations M21R-7, M21R-8.
- **Rev 2.2** (`cb71061bd`): answers M21R-1 … M21R-8 (§22).
- **Short check of Rev 2.2:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-rev2-2-short-check.md`: **ACCEPT WITH CORRECTIONS**; MAJOR M22R-1; MINOR M22R-2 (a Principal choice), M22R-3; observations M22R-4, M22R-5.
- **Rev 2.3** (`e21120fcf`): answers M22R-1 … M22R-5 (§23).
- **Short check of Rev 2.3:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-rev2-3-short-check.md` (`b1a96b0e0`): **ACCEPT WITH CORRECTIONS**; MAJOR M23R-1; MINOR M23R-2.
- **D-491** (2026-12-03): Rev 2.4 authorised with no further review; M1-T6 option A; MP:35 accepted; the plan approved.
- **Rev 2.4** (this): answers M23R-1, M23R-2 and applies option A (§24). Text only.
- **Withdrawn from Rev 1 (by Rev 2):**
    - the claim that the (asOf, τ) semantics were new;
    - the C1 completeness route;
    - the DD-M3 guard design;
    - tests M1-T2 and M1-T3;
    - slices M-2 and M-3 from the minimum;
    - "M-1 does not wait for S-5".

### 1.2 The Principal's decisions on the Rev 1 review (2026-12-03)

| Item | Decision |
|---|---|
| M12R-1 completeness | C1 event intake is **not** proof of completeness. Rev 2 states the person-record completeness invariant and its proof obligation. **No implementation option is selected until that is established.** |
| M12R-2 two times | Reuse the ratified CR-01 asOf/τ semantics and the existing evidence; remove duplicate tests and novelty claims. |
| M12R-3 guards | **PBDIGIT-398 is the canonical guard proposal**; no competing DD-M3 design. **Least privilege:** Organisation's exception is narrowed to the **specific authorised adapter path**, not all of `app/Contexts/Organisation/**`. Communication and Deliberation stay prohibited from depending on Membership internals. This plan documents the scope; it does not implement guards. |
| M12R-4 isolation | Retarget the tests to the actually unproven isolation properties; require planted-fault evidence. |
| M12R-5 sequencing | **M-1 implementation waits until S-5 has completed** (D-442 Q-N1). Planning may proceed in parallel. |
| M12R-9 scope | M-2 and M-3 are **outside** the current MEM-12 minimum unless separately approved; deferred. |
| M12R-12 A-9 | A-9 requires an **authorised, testable read-side contract**, **not** a human-facing screen as part of MEM-12. *(Plan's note, not part of the decision (M2R-9): screens are delivered separately, PBDIGIT-431.)* |
| M12R-14 legacy | Neither the legacy `members` table, `App\Models\Member`, nor an Organisation member number or capacity is authoritative Membership standing. |
| M12R-17 send time | The Newsletter send-time τ is deferred to the S-7 plan; it must respect C2's boundary and D-367. |
| PQ-1 | Communication and Deliberation receive standing only through Organisation's K-4. *(PQ-1, PQ-4, PQ-5, PQ-6 and PQ-7 are the Principal's directions in section 4.F of the 2026-12-03 instruction, "Principal directions on remaining questions"; preserved, not reopened, by D-490. The Rev 2 reviewer was given only part of that instruction (M2R-1).)* |
| PQ-2 | No option is selected until the completeness invariant and its proof obligation are explicit (§7). |
| PQ-3 | Deferred to K-4's plan; no premature Membership Published Language change. |
| PQ-4 | A confirmation of the accepted organisation-local date rule (B0 DD-2, D-450, D-390), not a new rule. |
| PQ-5 | Option (c): A-6 and S-2b stay with D-442 Q-N3. |
| PQ-6 | Guard design is coordinated through PBDIGIT-398. |
| PQ-7 | PBDIGIT-429 is not reopened. |
| PQ-8 | A-9 is a shared responsibility of MEM-12 and K-4; S-7 re-proves the end-to-end consumer journey. |
| Further directions | M1-T4 retargeted to `CoverageKnownAtAnswer::items()` throwing on refusal; M1-T2 and M1-T3 dropped; M1-T1 retargeted to genuine two-organisation paging and isolation, if retained; the consumer's date from Organisation's S-6e "today", never Membership's `OrganisationCalendar` port. |

## 2. Objective
State, test-first and proportionately, what Membership must still **evidence** so that its standing can be read:
- at a specified point in time;
- per organisation;
- from one authoritative source;
- by Organisation's K-4, the only consumer Communication and Deliberation may use (CR-02:37, D-210).

Also state the **Membership half of A-9** (MP:35: "Membership results and standing can be observed through an authorised read side (no second Membership authority)").

## 3. Scope (M12R-15)
**In scope:**
- the C2 standing read (`CoverageKnownAt`) as the authorised read side;
- the point-in-time semantics as ratified (CR-01 §2, §7);
- the completeness invariant for an organisation's member key set, with its owner and proof obligation (§7);
- the guard scope as an input to PBDIGIT-398 (§8);
- the tests that close B0's unproven isolation properties (§9);
- the Membership-half acceptance criteria for A-9 (§10).

**Not in scope:**
- any production change to Membership;
- a new C2 query or key;
- a Membership projection;
- the M-2 helper and the M-3 listing and guard (deferred, §11);
- the guard implementation (PBDIGIT-398);
- Organisation K-4 and its adapter;
- Communication (S-7), Deliberation and screens;
- A-6 and S-2b (D-442 Q-N3);
- the Newsletter send-time τ (S-7);
- the application journey (PBDIGIT-402);
- anything outside the minimum capability (D-411, D-423).

## 4. Background (verified in the repository)
### 4.1 Reused from the B0 plan, unchanged

| Reused | Where |
|---|---|
| The read **is** C2 `CoverageKnownAt`; no new Membership read model or store (DD-1) | B0 plan :173 |
| "In standing at τ" is applied by the **consumer**, at the organisation-local date of τ (DD-2, approved under D-450) | B0 plan :174 |
| "Identical facts" are closed by S-4 itself (DD-3; D-440 (1)) | B0 plan :175 |
| The direction rule Membership → Organisation → Communication/Deliberation | B0 plan §2.2 |
| Evidence T-1 … T-7, ACCEPTED (D-456). **Locations (M12R-16):** T-1, T-2, T-3 and T-7 in `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php` (its docblock :32); **T-4 and T-5 in `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php`:642 and :672**; T-6 is the existing `tests/Architecture/MembershipLedgerIsolationTest.php`, run unchanged (B0 plan :157) | B0 plan §6; guide 46 |
| The future items F-2 (K-4 and `MembershipCoveragePort`), F-3 (an enumeration key needs a CR), F-8 (list C2 with its first consumer) | B0 plan §10 |

### 4.2 Already ratified and already evidenced (M12R-2)
- **The two times are CR-01's** (`docs/publicdigit/reviews/2026-11-09-membership-change-request-cr-01-organisation-consumer-and-as-known-at-queries.md` §2, ratified by D-73):
  - **`asOf`** is the business date;
  - **`τ`** is the knowledge boundary, `recordedAt ≤ τ`;
  - "`asOf` and `τ` are never interchangeable";
  - `KnownAt(φ, asOf, τ)`.
  - **This plan adds no semantics.** In this plan's words, the consumer's date d is CR-01's `asOf`.
- **The retroactive case is CR-01 §7** (a fact recorded after the boundary but effective before it). It is **already evidenced**:
  - `tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtTest.php`:117–133;
  - `tests/Feature/Contexts/Membership/Organisational/PostgresCoverageKnownAtTest.php`:90–106 and :113–144 (a suspension absent at τ = 200 and present at τ = 1 000).
- **An accepted Organisation query** already carries both times: M-TDD-01 K-3 `EffectiveMembersAsAt(scopeUnit, asOf, τ)` (`docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`:60).

### 4.3 What B0 left unproven (M12R-4; `developer_guide/membership/46_mem12_b0_c2_over_attested_memberships.md`:70–75)

| B0 claim | Limitation recorded in guide 46 |
|---|---|
| T-4: each organisation reads only its own database | **no planted fault** (a repository bound to one connection was never shown to fail the test) |
| T-4: another organisation is refused `CROSS_ORGANISATION` | **not demonstrated with the second layer absent**: the planted fault F-T4 was still refused, by `SOURCE_NOT_LEDGER` |
| T-3: a refused row changes nothing C2 states | the C2-equality assertion was **never shown to fail** |
| T-5: an unreadable registry raises | **no planted fault** |
| **T-7: C2 is read-only** | **verified only around non-routed C2 calls** on the default connection; **the routed C2 path with the production bindings was not verified** (guide 46, deviation F-2, :77–84; M2R-2) |

None of these is settled evidence for A-9 until a planted fault shows the test can fail (§9, §10).

### 4.4 The accepted direction rule
- **CR-02** (`docs/publicdigit/reviews/2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md`:37, ARB, D-161): "Consumers remain Organisation (C1, C2). Communication and Deliberation receive standing through Organisation, never from Membership directly."
- **M-TDD-01** :76–77 (D-210): "Membership never reads Organisation"; "Communication and Deliberation never read Membership".
- **M-TDD-01 §7 step 5:** "Contact = the organisation's person profile (D-101)".

### 4.5 Code facts (observed 2026-12-03)

| Element | Where | Fact |
|---|---|---|
| C2 | `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` | `byMembershipIds`, `byPersonRefs`; `MAX_KEYS = 1_000` (callers page at the same τ); refusal order `CROSS_ORGANISATION` → `SOURCE_NOT_LEDGER` → `BOUNDARY_NOT_CLOSED` (:68–77); complete or refused, never partial (:80); each key resolved independently at τ (:83–100); an unknown person gives an empty item, `seq` 0 (:58) |
| No enumeration | `…/Ports/MemberRepositoryPort.php`:28–30 | `load(id)` and `findByHolder(personRef)` only; **no τ** in the port: τ is applied in `CoverageKnownAt::item` |
| Refusal is never "not a member" | `…/PublishedLanguage/CoverageKnownAtAnswer.php`:34–40 | `items()` throws a `LogicException` on a refused answer ("a refusal is never 'not a member'"). **No test asserting it was found** (grep; M12R-6) |
| C1 has no completeness meaning | CR-01 §3 (:29); specification :100 | "a consumer can never infer from events that it has 'everything up to τ'. Completeness is obtained only through the queries C2 to C4." |
| Holder-creating paths | `AdmitMemberHandler.php`, `RecordAttestedMembershipHandler.php` | `AdmitMemberHandler` has **no caller anywhere in `app/` or `routes/`** (M2R-11; the application journey, PBDIGIT-402, is not built). The only callers of `MemberRepositoryPort::create` are `AdmitMemberHandler.php`:74 and `RecordAttestedMembershipHandler.php`:79; the only `INSERT INTO org_memberships` is `PostgresMemberRepository.php`:121. Attested recording is called by S-5 (Step 5, not yet implemented), which passes `personRef = R` from Organisation's own person record |
| Organisation person records | `app/Contexts/Organisation/Domain/People/PersonRecord.php`:36, :148 | the issued reference R is **optional** on a record |
| Guard | `tests/Architecture/MembershipLedgerIsolationTest.php`; `tests/Architecture/Support/MembershipSourceScan.php`:65–70 | file-level allowlist (`in_array`, :65), **literal substring** matching (`str_contains`, :70; M2R-7); `violations()` is used only by `MembershipLedgerIsolationTest`, while `GovernanceReconstitutionGuardTest` and `MembershipDecisionCreationTest` use `sources()` and `creationViolations()` |
| Membership's calendar port | `…/Ports/OrganisationCalendar.php`:16–25 | a **Membership** port for its own closing step; **not** for consumers (M12R-11) |

## 5. Business capability and the rule protected
- **Capability:** who is a member, and in what standing, in organisation O, at a stated point in time, according to Membership alone.
- **Rule protected:**
  - D-161 (only members in force and not suspended may write in forums and receive newsletters; lapsed and suspended members can still read);
  - D-168 (an overridable default; K-7);
  - **D-103** (one source of membership truth);
  - D-111/D-164 (per-organisation data);
  - D-384 ("no empty audience");
  - D-390 (a missing term never by itself means open-ended).
- **Not standing (M12R-14, the Principal):**
  - the legacy `members` table and `App\Models\Member` are **not** an authoritative Membership source (`app/Services/NewsletterService.php:139-169` reads them today, frozen under D-310, D-312);
  - **Organisation's member number and its "Member" capacity are not standing** (D-103: a reflection only).
  - No consumer may derive standing from any of these.

## 6. Strategic DDD: the five answers

| Question | Answer |
|---|---|
| Which context owns the capability? | **Membership** (D-103; CR-01, D-73) |
| Is another context affected, and how? | **Organisation** consumes C2 (and C1 for current views) through one adapter and composes K-4. **Communication and Deliberation** consume K-4 and K-7 only, never Membership (CR-02:37, D-210). **Governance** supplies K-7. Contacts come from Organisation's person records (D-101) |
| Published Language? | **Yes:** C2's existing types; **no new type** (PQ-3 deferred to K-4) |
| Does ownership change? | **No** |
| Does the context map change? | **No** (PQ-1 confirmed) |

## 7. The read contract and the completeness invariant
### 7.1 Query and answer (unchanged C2)
- **Per person or per set:** `byPersonRefs(O, R₁…Rₙ, τ)` (or `byMembershipIds`), paged at ≤ 1 000 keys, **every page with the same τ**.
- **The answer** is complete (`closedThrough` plus one item per key) or refused. **A refusal is never "not a member"** (K-5). An unknown person gives the empty item, "not a member as known at τ".

### 7.2 Time (CR-01; PQ-4 confirmed)
- τ is the knowledge boundary (an `Instant`, D-209). The consumer's date d is CR-01's `asOf`, evaluated by the consumer against C2's `[from, to)` intervals (B0 DD-2; specification K-6).
- **For a consumer, d is Organisation's S-6e "today"** (the organisation's own calendar, D-454; D-390 "own dates (PL-13 calendar)"), **never Membership's `OrganisationCalendar` port** (M12R-11).
- **The Newsletter send-time τ is chosen by the S-7 plan** (M12R-17), within C2's boundary (`τ ≤ closedThrough`; "callers wanting 'now' use the returned boundary as τ", `CoverageKnownAt.php`:27) and D-367's one τ per send. No shared-τ API is designed here.

### 7.3 The in-force set: the completeness invariant (M12R-1; PQ-2)
C2 answers only for the keys it is given, so a consumer listing "all members of O at τ" must supply **every** holder's key.

- **C1 cannot prove that** (CR-01 §3: "a consumer can never infer from events that it has 'everything up to τ'"). Rev 1's route through C1 intake, and its `seq`-versus-`closedThrough` comparison, are **withdrawn**: `seq` is per membership stream and `closedThrough` is a ledger instant.
- **The invariant (INV-K)** that would make option (a) complete:
  > For every organisation O and every Membership holder H of O, there is an Organisation person record of O that carries H's person reference R.
- **Owner: Organisation (D-490)**, for both **establishment** and **preservation**. K-4 relies on INV-K, and Organisation holds the records.
- **Establishment obligation:** INV-K must be shown **by construction, per holder-creating path**, because no enumeration exists to verify it afterwards (an enumeration would be option (b)). **Inventory method, repeatable by K-4's plan (M2R-5; M21R-6):** in `app/`, `database/`, `routes/` and `scripts/`, list (1) the callers of `MemberRepositoryPort::create`, and (2) **every write naming `org_memberships`**, whatever its form: raw SQL `INSERT`, `UPDATE`, `DELETE`, query-builder `table('org_memberships')->insert/update/delete/upsert`, seeders and factories. For example: `grep -rnE "org_memberships\b" app database routes scripts` and `grep -rn "MemberRepositoryPort\|->create(" app/Contexts/Membership`, each hit classified as read or write. Today the holder-creating paths are the two below (§4.5):
  - **Attested recording (S-5 → S-4):** S-5 creates the person record and obtains R (steps a, b) before it sends S-4 with `personRef = R` (step c). INV-K is **expected to hold by construction** on this path; it is evidenced only by S-5's tests and K-4's inventory, not by this plan (M21R-6).
  - **`AdmitMemberHandler` (the application journey, PBDIGIT-402):** no caller exists today, so no holder is created by it. **When that journey is designed, it must state how it upholds INV-K.** Until then INV-K is unproven for it.
  - **Any other holder-creating path** found later must do the same; a path that cannot is a stop condition for K-4.
- **Preservation obligation (M2R-5, D-490):** **no later Organisation action may silently remove, erase, merge or detach a holder's person reference R**, or the person record carrying it. Today R is set once and never replaced (`PersonRecord.php`:95–106; D-446 Q-S3-4), and no delete or merge function on Organisation person records was found by the Rev 2 and Rev 2.1 reviewers' searches. **Preservation inventory, repeatable by K-4's plan (M21R-6):** in `app/`, `database/`, `routes/` and `scripts/`, search for operations that delete, erase, merge, detach or anonymise person records or a person reference: writes naming `org_person_records` (`DELETE`, `UPDATE … person_ref`, query-builder `delete`/`update`), methods named like `delete`, `erase`, `forget`, `merge`, `detach`, `anonymi[sz]e` or `remove` on `PersonRecord` and its repository, and any change to `PersonRecord::attachPersonRef`. Each hit is classified, and the Organisation-owned paths are listed. Operational or platform tooling outside Organisation is noted separately, since D-490 binds "Organisation action". **Any future erasure, merge or detach path** (e.g. one required by erasure law) must state how it preserves INV-K, or how the holder's Membership is handled first; until it does, it is a stop condition for K-4. This plan claims **neither** obligation has been proven.
- **Status:** INV-K is **stated, not established**. **No option is selected (the Principal, PQ-2).**
  - **(a)** keys from Organisation's person records carrying R: complete **iff** INV-K is established.
  - **(b)** a new C2 key "all memberships of O": the formal alternative if INV-K cannot be established. It is a **Change Request** to the ratified C2 under D-25 (D-73) and **is not made silently**.
  - **(c)** a Membership projection: not recommended (specification §7; D-210).
- **Who decides when:** K-4's plan inventories the holder-creating paths at that time and asks the Principal to select (a) or (b).

## 8. Guard scope: through PBDIGIT-398 (M12R-3, M12R-10, M12R-14)
- **Canonical proposal:** `docs/publicdigit/backlog/PBDIGIT-398-forum-journey-boundary-guards.md` (NEW, not authorised). Rev 1's DD-M3 is withdrawn; no competing design.
- **The Principal's least-privilege decision (2026-12-03), recorded here for PBDIGIT-398's own plan:**
  - Organisation's exception covers **only the specific authorised adapter path** that implements Organisation's `MembershipCoveragePort` (named when K-4 is planned), **not** `app/Contexts/Organisation/**` as PBDIGIT-398's S4-entry text currently proposes. That text needs updating when PBDIGIT-398 is planned; this plan does not edit the backlog item.
  - The exception covers only C2's published types and the `CoverageKnownAt` service (the exact entries listed in `published-language.json` when K-4 lists them; that timing is Rev 1's PQ-6 recommendation (a), not stated in D-490's PQ-6, M21R-8). Within the adapter, a reference to `org_membership_*` or another `Membership\…\Organisational` type must still fail.
  - `app/Contexts/Communication/**` and `app/Contexts/Deliberation/**` reference **no** `App\Contexts\Membership\…` type, **no** `App\Models\Member`, and **no** `members` or `org_membership_*` table name, in any layer (PBDIGIT-398's S5/S6 entry, unchanged).
- **Mechanism (for PBDIGIT-398's plan; not implemented here):** `MembershipSourceScan` exempts whole files (`in_array`, :65) and matches by **literal substring** (`str_contains`, :70; M2R-7), so it cannot express "this file, these symbols only". A **per-file, per-symbol allowance in `violations()`** is needed in `tests/Architecture/Support/MembershipSourceScan.php` (R2). `violations()` is used only by `MembershipLedgerIsolationTest`; the other two consumers call `sources()` and `creationViolations()` and are affected only if `sources()` changes.
- **PBDIGIT-398 pointer (D-490):** a one-line note in `docs/publicdigit/backlog/PBDIGIT-398-forum-journey-boundary-guards.md` points to this least-privilege decision (M2R-8). Its scope text is otherwise unchanged until PBDIGIT-398 is planned.

## 9. Tests (M-1; test-first; after S-5 completes)
Harness:
- Unit for pure logic.
- PostgreSQL only through `scripts/testing/membership-pg.sh` (pinned digest, positive isolation gate), **never** the development database.
- The routed harness is **`MembershipThroughRoutingTest.php` and its existing two-organisation fixture** (setUp :85–116, `routedTo` :142–152); the test class extends `MembershipPostgresTestCase`, which alone has no routing support (M22R-5).
- **No test here claims to have been run.**

| # | Level | Property (unproven today) | Arrange → assert | Planted fault | File temporarily touched | RED must occur at |
|---|---|---|---|---|---|---|
| **M1-T4** (M12R-6) | Unit, **new** | a refused answer never yields "no members" | `CoverageKnownAtAnswer` refused (each refusal) → `items()` throws `LogicException` | `items()` returns `[]` on a refused answer | `app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtAnswer.php` (:36–38) | the `expectException` assertion of the new test |
| **B0 T-4, reused** (M2R-3; M21R-2; M22R-1) | PG, routed, **existing test unchanged** | per-database isolation of the **read** | `MembershipThroughRoutingTest.php` T-4 (:642): setup writes each organisation's own row through the production binding; the reads then assert own term and foreign holder empty (:648–656) | **in `RoutedMemberRepository::findByHolder` only** (:43–46). **Not in `on()`**, which also serves the setup's writes (`create`, `append`): a fault there would break setup on A's `org_memberships_organisation_identity_fk` and fail for the wrong reason (M21R-2). **Mechanism (M22R-1):** while the test is routed to B, A's routed connection cannot be obtained: `RoutedOrganisationConnection::connectionFor(A)` throws `NotTheRoutedOrganisation`, and A's context was released when its routing ended. So the fault **opens A's database itself only when the routed organisation is not A** (M23R-1). **Guard:** `if ($tenant->value() === <A>) { return $this->on($tenant)->findByHolder($tenant, $holder); }`. Without it, the fault's `establish`/`release` for A would use the same connection name as the test's routed A connection (names derive from the organisation id alone, `OrganisationConnectionFactory` :27–30, :46), purge it, and break A's own setup at `:644` with an `InvalidArgumentException`. **Otherwise** the fault opens A's database exactly as the fixture's `routedTo` does (:143): `$ctx = app(OrganisationConnectionFactory::class)->establish(new ResolvedOrganisation(<A>, <registry>->find(<A>)->locator()))`; then `return (new PostgresMemberRepository($ctx->connection, $this->clock))->findByHolder($tenant, $holder);`; and `release($ctx)` in a `finally` (`OrganisationConnectionFactory::establish` :38, `release` :94; `PostgresMemberRepository::__construct(Connection, LedgerClockReader)` :58). `<A>` is the test's organisation A id, fixed in the temporary fault. **The setup's own `findByHolder` call** (`RecordAttestedMembershipHandler` :65, through `DecideAndAppend`) **passes through the fault too**: for A it takes the guarded routed path; for B it reads A's database, finds nothing, and the setup goes on to `create` on B's own connection, so setup succeeds. **A temporary fault, never committed** | `app/Contexts/Membership/Infrastructure/Organisational/RoutedMemberRepository.php` (`findByHolder`) | **`MembershipThroughRoutingTest.php`:653, in the B iteration only.** The A iteration passes (A reads its own database). In the B iteration the boundary closes on B's own connection (:651 passes), `findByHolder(B, PB)` on A's database finds nothing (`PostgresMemberRepository.php`:108 filters `organisation_id`), and `assertSame(1, 0)` fails at :653; :654 is not reached. A failure at connection setup, fixture setup or any other exception does not evidence the property (S-6) |
| **B0 T-5, reused** (M2R-3) | PG, routed, **existing test unchanged** | an unreadable registry raises, never a refusal or "not a member" | `MembershipThroughRoutingTest.php` T-5 (:672; asserts the `QueryException`, :690–697) | `isLedger` catches the registry error and returns `false` | `app/Contexts/Membership/Infrastructure/Organisational/RegistryRoutedLedgerSource.php` (`isLedger`, :23–26) | **:692** (`$this->fail(...)` reached because the call returned `SOURCE_NOT_LEDGER`) |
| **M1-T6 → planted fault against B0 T-4 (option A, D-491)** (M2R-3; M21R-4; M22R-2) | PG, routed, **existing test unchanged; no new M1-T6 test** | **the real `RoutedWorkingOrganisation` supplies the organisation identity that C2's first check compares**, with all four production bindings real | B0 T-4's existing cross-organisation call (:659): routed to `$own`, ask for `$other` → `CrossOrganisation` | the organisation check in `CoverageKnownAt::answer` removed; with the real source the call then returns `SOURCE_NOT_LEDGER` (`ContainerRoutedOrganisation::isRegistryRouted` returns `false` for a non-current organisation, :37–38) | `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` (`answer`, :68–71); restored afterwards, full SHA-256 before = after | **`MembershipThroughRoutingTest.php`:660** (the `CrossOrganisation` assertion) |
| **M1-T8** (M2R-2; M21R-1, M21R-3) | PG, routed, new, in `MembershipThroughRoutingTest` | **C2 on the routed path with the production bindings changes no Membership fact, membership, command or C1 event; it only advances `closed_through`** | see "M1-T8 specification" below | an `UPDATE` of one `org_membership_facts` row planted inside `RoutedMemberRepository::findByHolder` (no append-only trigger on that table in the per-organisation set) | `app/Contexts/Membership/Infrastructure/Organisational/RoutedMemberRepository.php` (`findByHolder`) | the unchanged-digest assertion for `org_membership_facts` (the digest, not only the count, must differ) |

**M1-T6: decided, option A (D-491; a new Principal decision that changes D-490's M1-T6 direction; M22R-2):**
- **No separate M1-T6 test.** The existing B0 T-4 already makes the routed cross-organisation call with all production bindings and asserts `CrossOrganisation` at `:660`; its comment at `:658` anticipates this fault.
- **The evidence is the planted fault** "organisation check removed" against B0 T-4 unchanged, all production bindings real and no double, with **RED required at `:660`**. A failure elsewhere does not count (S-6).
- The premise of Rev 2.2 (that a substitution was needed) was wrong and is withdrawn: the real source returns `false` and does not throw. Options (B) and (C) are not taken.

**M1-T8 specification (M21R-1, M21R-3):**
- **Bindings:** C2 resolved through the container with all four routed production bindings (`MembershipServiceProvider.php`:115–122):
  - `RoutedWorkingOrganisation`;
  - `RegistryRoutedLedgerSource`;
  - `RoutedLedgerBoundary` (the one that writes `closed_through`);
  - `RoutedMemberRepository`.
- **Unchanged-table set: Membership's per-organisation tables plus `outbox_events`** (M22R-4), not every table of the per-organisation database. The Platform (`organisation_identity`, `platform_migration_executions`), Governance (`gov_*`) and Organisation (`org_calendar_*`, `org_member_numbers`, `org_person_records`) tables are **out of scope** of this property. The set:
  - `org_memberships`, `org_membership_facts`, `org_membership_commands`;
  - `org_membership_scheduled_resignations`, `org_membership_declaration_commands`;
  - `org_membership_push_receipts`, `org_membership_push_groups`, `org_membership_push_receipt_facts`;
  - `org_membership_held_parts`;
  - `outbox_events` (C1).
  - **`org_membership_ledger_clocks` is excluded from this set** and asserted separately.
- **Where it is read:** every count and digest on **each organisation's own routed connection** (the connection `routedTo` provides, `MembershipThroughRoutingTest.php`:147), never the default connection.
- **Non-vacuity, before the calls:** each organisation has ≥ 1 row in `org_membership_facts` and ≥ 1 C1 row in `outbox_events` (as B0 T-7 asserted `[1, 1]`).
- **Digest:** per table, the row count and `md5(string_agg(t::text, ',' ORDER BY <primary key>))` over all columns, taken before and after.
- **τ relative to the fixture's scripted clock (M22R-3):** the fixture's clock answers only scripted readings, and an unexpected reading throws (`MembershipThroughRoutingTest.php`:113). For each call, the test scripts exactly one reading R_call (each close reads the clock once, `LedgerClockCloser.php`:62). **R_call must exceed both `last_recorded_at` (the facts' recording reading, 100 in `recordAttested`, :618–627) and the organisation's `closed_through` before the call** (the closer does not advance if the reading is below `last_recorded_at`, :65). **The three readings are strictly increasing** (M23R-2). It then asks at **τ = R_call** ("now") and at **τ = an instant below the facts' recording reading** ("before the facts", e.g. 50), plus an unknown holder at τ = R_call.
- **Calls:** routed C2 calls for each organisation: τ now, τ before the facts, and an unknown holder.
- **Assertions:**
  1. every table in the set: count and digest unchanged;
  2. **the permitted change, asserted exactly (M22R-3):** after each call, `org_membership_ledger_clocks.closed_through` **equals that call's scripted reading R_call** and its value before the call **was NULL or less than R_call** (the column is nullable and `LedgerClockRow` inserts only `organisation_id`, so it is NULL before the first close; M23R-2; `LedgerClockCloser` writes `max(closed, reading)`, :75–78). **The stored `timestamptz(6)` is compared through its microsecond representation** (the `InstantMicros` select expression), never as a raw timestamp. No other column of that table changes;
  3. **positive GREEN evidence that the routed path was reached (M22R-3):**
     - every call's answer **is complete** (`isComplete()`), and **`closedThroughMicros()`** equals R_call (M23R-2): this proves the routed `RoutedLedgerBoundary` closed on the organisation's own database;
     - for τ = R_call, the known holder's item has **`seq = 1` and the term recorded in that organisation's database**; for τ before the facts, the same holder has `seq = 0`; the unknown holder has the empty item: this proves `RoutedMemberRepository` read that organisation's facts;
     - the item contents differ between the two organisations, as in B0 T-4.
- **Out of scope, stated:** the central registry (`platform_central`), which C2 reads through `isLedger`, is outside the digest.
- **Validity condition (R-7):** the property holds only while the closer uses `NoDueScheduledResignations`.

- **Test files:**
  - `tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php` (new; M1-T4);
  - `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` (edited; **M1-T8** added, reusing its routed fixture; M21R-5). **No M1-T6 test is added** (option A, D-491).
  - B0's T-4 and T-5 are **not duplicated**: their faults are planted against the existing tests unchanged.
- **RED and GREEN for every row:**
  - GREEN: the test passes on the real code.
  - RED: under its planted fault, the test fails **at the assertion named in the last column**. A failure anywhere else (setup, an unexpected exception) does **not** evidence the property and is a stop (S-6).
- **Dropped:**
  - M1-T1 (D-490; its fault was not exercised by unknown keys, M2R-4);
  - M1-T2 (already evidenced, §4.2);
  - M1-T3 (no d-evaluation exists in Membership; B0 T-1 already asserts `inForce = [[e, u)]`);
  - Rev 2's M1-T5 and M1-T7 (replaced by planted faults against B0 T-4 and T-5).
- **Carried, not added:** B0's T-3 equality limitation (§4.3) is not an A-9 isolation property; it stays a recorded limitation.
- **Planted faults are temporary (M2R-6):**
  - each is applied by a deliberate edit, run RED, then restored with `git checkout -- <file>`;
  - the full SHA-256 of each touched file is recorded before the fault and after the restore, and must match;
  - **a planted fault is never committed**;
  - the files above are R2 (`CoverageKnownAt.php`, `CoverageKnownAtAnswer.php`) and R1 (the two Infrastructure files) by the classifier, but they are **not changed** by M-1;
  - stop condition S-1 concerns committed production changes, not planted faults.
- **Evidence per property:**
  - RED by the planted fault;
  - GREEN on the real code;
  - the harness output;
  - the Architecture suite with no new failure beyond the known PBDIGIT-358 set.

## 10. A-9: shared acceptance (PQ-8; M12R-12)
A-9 is satisfied only when **both halves** hold. **S-7 independently re-proves** the consumer journey end to end (D-489 (3)). A-9 needs an **authorised, testable read-side contract, not a human-facing screen**; screens are a separate deliverable (PBDIGIT-431).

**Membership half (MEM-12):**
1. C2 answers per person and per set at one τ, complete or refused, and a refusal never yields "no members". Evidence: B0 T-1, T-2; M1-T4.
2. The (asOf, τ) semantics, including retroactive facts. Evidence: the **existing** tests of §4.2, cited, not repeated.
3. **Isolation, with planted-fault evidence:** B0 T-4 and T-5 **each shown to fail at their named assertion** under their planted faults, including the organisation-check-removed fault at `:660` (M1-T6, option A). B0 T-4 and T-5 GREEN alone do **not** satisfy this criterion (§4.3).
4. **No Membership write by a read, and no second authority:** **M1-T8** on the routed path with all four production bindings: no fact, membership, command or C1 change; only `closed_through` advances; shown to fail at its named assertion under its planted fault (M2R-2, M21R-1). Valid while the closer uses `NoDueScheduledResignations` (R-7); B0 T-7 counts only for the non-routed path; B0 T-6 and the guard as PBDIGIT-398 delivers it.
5. A developer guide, an independent review and the Principal's acceptance.

**Consumer half (K-4's plan; not MEM-12):**
- Organisation's adapter calls C2 in-process at the caller's τ.
- `MembersOfScopeAsAt(root, τ)` returns, per person, belonging and in-force/suspended at that τ.
- A refusal propagates.
- Communication and Deliberation consume K-4 only.
- **INV-K, or option (b), is established (§7.3).**

**Record follow-up (for the Principal):** MP:35 names MEM-12 as A-9's owner. The shared responsibility means the master plan's attribution would read "MEM-12 + K-4". Session A does not edit the master plan without a go.

## 11. Slices

| Slice | Content | Tier | Precondition |
|---|---|---|---|
| **M-0** | this plan → a fresh independent review → the Principal's approval | — | D-489 (5) (done) |
| **M-1** | tests only (M1-T4, M1-T8; planted faults against B0 T-4, including M1-T6's, and T-5) and guide `developer_guide/membership/48_mem12_standing_read_at_a_point_in_time.md` | **R0** | **S-5 completed** (Steps 5–9 accepted; D-442 Q-N1, M12R-5); this plan approved; a new story; its own go |
| ~~M-2~~ | a date-evaluation helper in Membership's Published Language | — | **deferred, outside the minimum** (PQ-3 to K-4's plan) |
| ~~M-3~~ | the Published Language listing and guard | — | **deferred**; the guard belongs to PBDIGIT-398 (PQ-6, D-490) and the listing to K-4 (Rev 1's PQ-6 recommendation (a); M21R-8) |

Planning may proceed in parallel with S-5; **M-1 does not start before S-5 completes.** The D-451 exception (B0 before S-5) applied only to PBDIGIT-429 and is not reused.

## 12. Risk tier (EKS-77)
`npm run --silent engineering-path:classify` (2026-12-03) on M-1's paths printed **Risk tier: R0 (routine; no plan required)**:
- `tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php` (new);
- `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` (**edited**: M1-T8 is added to it, reusing its existing routed two-organisation fixture; M21R-5; no M1-T6 test, option A). No new support file and no new test case class.
- `developer_guide/membership/48_mem12_standing_read_at_a_point_in_time.md` and `00_index.md`.

The R2 paths of Rev 1 (`MembershipLedgerIsolationTest.php`, `published-language.json`, a Published Language helper) and `tests/Architecture/Support/MembershipSourceScan.php` (R2) are **not MEM-12 paths**: they belong to PBDIGIT-398 and K-4.

## 13. Stop conditions
- **S-1:** any M-1 test needs a production change → stop; return to the Principal.
- **S-2:** a test shows a termless row in force → stop; D-390/D-346 to the Principal (B0 R-1).
- **S-3:** any MEM-12 step would edit an S-5 file, `published-language.json` or a guard file → stop.
- **S-4:** any design needs a Communication/Deliberation → Membership edge → stop; it would need a CR (D-25).
- **S-5:** any need for an enumeration key or a projection → stop (§7.3, option (b) is a CR).
- **S-6:** a planted fault does not make its test fail **at the named assertion** (§9) → stop; the property is not evidenced (M21R-2).

## 14. Principal questions still open
**None.** Decided by D-491: MP:35 (A-9's owner is MEM-12 + K-4, recorded in the master plan) and G-M1T6 (option A).

Decided by D-490 and no longer open: INV-K's owner (Organisation, establishment and preservation); M1-T1 (dropped); the read-only evidence (M1-T8); the PBDIGIT-398 pointer. Everything else in §1.2 is decided.

## 15. Risks
- **R-1:** a termless row in force at test time (S-2).
- **R-2:** INV-K cannot be established for a future holder-creating path. Then option (b) (a CR) is needed before K-4 can produce a complete audience. Owned by K-4's plan.
- **R-3:** the guard change disturbs another guard. Narrowed (M2R-7): a per-symbol allowance in `violations()` reaches only `MembershipLedgerIsolationTest`; the other two are affected only if `sources()` changes. Owned by PBDIGIT-398's plan.
- **R-4:** M-1 waits for S-5. Its schedule depends on S-5's slices; accepted by the Principal (M12R-5).
- **R-5:** M1-T6 and M1-T8 run inside `MembershipThroughRoutingTest`, which extends `MembershipPostgresTestCase` and owns the routed fixture (setUp :85–116, `routedTo` :142–152); `MembershipPostgresTestCase` alone has no routing support (M21R-5). Runtime cost unknown.
- **R-6:** M1-T8's unchanged-table set is Membership's per-organisation tables plus `outbox_events`, named in §9 (`config/organisation_routing.php`:21–26 lists the migration paths; M22R-4). A table added later to that set must be added to the set; the ledger-clock table is deliberately excluded and tested separately (M21R-1, M21R-3).
- **R-7:** M1-T8's property holds only while the closer uses `NoDueScheduledResignations` (`LedgerClockCloser.php`:40; `MembershipServiceProvider.php`:126–129). The authorised switch to `ScheduledResignationExecutor` makes C2 append facts by design (`ScheduledResignationExecutor.php`:64); that change must re-examine A-9 criterion 4 and M1-T8 (M21R-1).

## 16. Traceability of the review findings (M12R-1 … M12R-17)

| Id | Class | Finding (short) | Disposition (Principal 2026-12-03 unless noted) | Where in the plan | Status |
|---|---|---|---|---|---|
| M12R-1 | MAJOR | C1 cannot prove completeness | INV-K stated; owner Organisation (D-490); establishment and preservation obligations; no option selected | §4.5, §7.3 | **closed in the plan**; INV-K open (K-4) |
| M12R-2 | MAJOR | two times not new; duplicate test | CR-01 §2/§7 cited; M1-T2 dropped; PQ-4 a confirmation | §4.2, §7.2, §9 | **closed** |
| M12R-3 | MAJOR | DD-M3 duplicates PBDIGIT-398 | PBDIGIT-398 canonical; least-privilege adapter scope recorded | §8 | **closed** in the plan; PBDIGIT-398 text update pending its plan |
| M12R-4 | MAJOR | B0 isolation evidence overstated | limits stated; planted faults against B0 T-4/T-5 and M1-T6 (Rev 2.1); A-9 criterion 3 requires them | §4.3, §9, §10 | **condition**, met at M-1 |
| M12R-5 | MAJOR | "M-1 does not wait for S-5" | M-1 waits for S-5 (D-442 Q-N1) | §11 | **closed** |
| M12R-6 | MINOR | M1-T4 tested a test double | retargeted to `items()` throwing | §4.5, §9 | **condition**, met at M-1 |
| M12R-7 | MINOR | M1-T3 duplicates | dropped | §9 | **closed** |
| M12R-8 | MINOR | M1-T1 scale and fault location | M1-T1 dropped by D-490 (M2R-4) | §9 | **closed** |
| M12R-9 | MINOR | M-2, M-3 beyond the minimum | deferred | §3, §11 | **closed** |
| M12R-10 | MINOR | scanner mechanism | per-file, per-symbol allowance; `MembershipSourceScan.php` named, for PBDIGIT-398 | §8, §12 | **closed** in the plan |
| M12R-11 | MINOR | wrong calendar port | Organisation S-6e "today" | §4.5, §7.2 | **closed** |
| M12R-12 | MINOR | human-observable read? | a testable read-side contract, not a screen; shared A-9; MP:35 follow-up | §10, §14 Q1 | **closed** in the plan; record follow-up open |
| M12R-13 | MINOR | stale S-5 citations | the S-5 line citations removed; the coupling is stated by file (`published-language.json`, guards) in S-3 | §13 | **closed** |
| M12R-14 | MINOR | legacy and Organisation-local representations | excluded as standing; covered by PBDIGIT-398's S5/S6 guard | §5, §8 | **closed** in the plan |
| M12R-15 | MINOR | no Scope section | §3 added | §3 | **closed** |
| M12R-16 | OBS | T-4/T-5 location; EKS gaps; guide name; D-489 wording | corrected; the gaps listed in §17; guide name single; D-489 (5) cited from the register | §4.1, §11, §17, header | **closed** |
| M12R-17 | OBS | send-time τ | deferred to S-7 within C2's boundary and D-367 | §7.2 | **closed** (S-7) |

## 17. Engineering briefing (EKS-85)
Engineering briefing: 4ee8c47d9f974749b90f30b3ae0b80e2 (delivered; 16 critical items; package NOT authoritative; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php --path app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItem.php --task "MEM-12 standing read tactical plan Rev 2")

- **Re-runs:** the briefing was re-run for Rev 2 at `a6e2a754b` (the first re-run printed id `925ceb6e95a04ed58c0e9a1c5e37a35a`; the second, recorded here, `4ee8c47d…`, to capture the full text). Rev 1's briefing was `ebe895b2afe042e4982eb862c53bdc9d` at `44179f926`.
- **How it shapes the plan:** the critical items relied on (D-25, D-101, D-103, D-111, D-162, D-164, D-210) were each read at their source in the register. **No rule here rests on the briefing alone.** D-73, D-161, D-367, D-384, D-390 and D-442 were found by direct search, not by the briefing (gap G-7).
- **Conflict K-1** (the record's authority is not stated uniformly): unresolved; each row's authority is as its source states.
- **Gaps (M12R-16), as printed:**
  - **G-1:** Membership has one knowledge card (draft);
  - **G-2:** decisions have no structured status or supersession;
  - **G-4:** conflict detection between decisions is not modelled;
  - **G-5:** legacy Membership code (`App\Models\Member`, legacy screens and routes) lies outside the code path. It is relevant to §5 and §8;
  - **G-6:** the execution status of the D-162/D-177/D-210 build gates is not recorded as data;
  - **G-7:** the decision list is a selection, not an exhaustive scan.
- **EKS hook reminders received:** none.

**EKS contribution record (copied unedited):**

- **Contribution:** briefing `4ee8c47d9f974749b90f30b3ae0b80e2` at repository commit `a6e2a754b9b973237692b8f8df681dfa7cf9c5e1`
- **Delivery status:** briefing (prepared and printed)
- **Scope:** context `membership`; app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php -> membership (code_path app/Contexts/Membership); app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItem.php -> membership (code_path app/Contexts/Membership)
- **Supplied:** 16 critical item(s): D-25, D-75, D-101, D-103, D-111, D-143, D-160, D-162, D-164, D-177, D-210, D-219, D-284, D-289, D-331, D-413; 0 by reference: none; 10 verification reference(s)
- **Sources and authority:** package `membership-governing-knowledge` (PKG-MEMBERSHIP-GOVERNING-PILOT), status: draft-validation-instance (NOT authoritative). Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- **Limitations:** 1 conflict(s) and 6 gap(s) (listed above). Absent from the extract does not mean inapplicable.

This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

## 18. Progress
- [x] Rev 1 (`30d287712`); independent review REVISE (`0a314a15f`)
- [x] The Principal's decisions on the review (2026-12-03)
- [x] Rev 2 (`f10d20624`); independent review ACCEPT WITH CONDITIONS
- [x] D-490: the decisions on the Rev 2 review
- [x] Rev 2.1: M2R-1 … M2R-11 answered (§21) (`1f088a8d1`)
- [x] Focused review of Rev 2.1: ACCEPT WITH CONDITIONS (`ea0672ba3`)
- [x] Rev 2.2: M21R-1 … M21R-8 answered (§22) (`cb71061bd`)
- [x] Short check of Rev 2.2: ACCEPT WITH CORRECTIONS
- [x] Rev 2.3: M22R-1 … M22R-5 answered (§23) (`e21120fcf`)
- [x] Short check of Rev 2.3: ACCEPT WITH CORRECTIONS (`b1a96b0e0`)
- [x] D-491: Rev 2.4 authorised; option A; MP:35 accepted; the plan approved
- [x] Rev 2.4 (this): M23R-1, M23R-2, option A (§24)
- [x] The Principal: G-M1T6 (A), MP:35 and approval (D-491)
- [ ] The Principal: §14 and approval
- [x] M-1: S-5 completed (D-531, D-532); story PBDIGIT-445 (D-536); **the Principal's GO (2026-12-09)**; implemented test-first on branch `membership/pbdigit445-m1-tests`: M1-T4, M1-T8, and the planted faults against B0 T-4 (`:653`), M1-T6 (`:660`), B0 T-5 (`:692`) and M1-T8 (`:786`), each RED at its named assertion and restored with equal SHA-256; evidence `docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`; guide 48. Review ACCEPT WITH CONDITIONS; docs fix-up M-1b; **M-1 ACCEPTED for development and test with named limits (D-537); merged locally into `election-flow-updated` (D-538, fast-forward to `78418c0c0`)**

## 19. Next actions
1. **No further review of Rev 2.4** (D-491). M-1 starts only after S-5 Steps 5–9 are completed and accepted, under a new story and its own go; its RED run verifies the planted-fault mechanics (S-6); the report is saved, not committed. **Superseded by events (2026-12-09, review M1R-9):** M-1 ran under PBDIGIT-445 and the Principal's GO; its RED/GREEN outputs were committed as evidence (`docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`), as the agreed M-1 manifest required. **M-1 accepted for development and test with named limits (D-537).**
2. **The Principal:** decides §14 and approves, or returns the plan.

## 20. Traceability
D-25, D-73, D-101, D-103, D-111, D-161, D-162, D-164, D-168, D-209, D-210, D-367, D-384, D-390, D-411, D-423, D-442, D-450, D-451, D-454, D-456, D-489 · CR-01 §2, §3, §7 · CR-02:37 · M-TDD-01 :60, :76–77, §7 · B0 plan Rev 3 · guide 46 · PBDIGIT-398, PBDIGIT-402, PBDIGIT-429, PBDIGIT-431 · review `0a314a15f`. **Supersedes:** nothing; extends the B0 plan. Rev 1 is in history (`30d287712`).

## 21. Traceability of the Rev 2 review findings (M2R-1 … M2R-11)

| Id | Class | Finding (short) | Disposition (D-490) | Where in Rev 2.1 | Status |
|---|---|---|---|---|---|
| M2R-1 | MAJOR | PQ-1/4/5/6/7 attribution | the directions are the Principal's (instruction §4.F), preserved by D-490; the reviewer's brief was partial | §1.2 | **closed** |
| M2R-2 | MAJOR | T-7 routed read-only limit not carried | the limit stated; **M1-T8** routed read-only with a planted fault; criterion 4 requires it | §4.3, §9, §10 | **condition**, met at M-1 |
| M2R-3 | MINOR | M1-T5/T7 duplicate T-4/T-5; M1-T6 Unit duplicates | faults planted against B0 T-4/T-5 unchanged; M1-T6 routed only; fault files named | §9, §10 | **condition**, met at M-1 |
| M2R-4 | MINOR | M1-T1's fault not exercised | M1-T1 dropped | §9 | **closed** |
| M2R-5 | MINOR | INV-K preservation; inventory method | Organisation owns establishment and preservation; preservation obligation; inventory method stated | §7.3 | **closed in the plan**; proofs open (K-4) |
| M2R-6 | OBS | fault files and S-1 | fault files listed; temporary, never committed, SHA-256 before/after; S-1 clarified | §9 | **closed** |
| M2R-7 | OBS | substring, not prefix; scanner consumers | corrected; R-3 narrowed | §4.5, §8, §15 | **closed** |
| M2R-8 | OBS | PBDIGIT-398 still says Organisation-wide | a one-line pointer added (D-490) | §8; PBDIGIT-398 | **closed** |
| M2R-9 | OBS | "screens separate" presented as decision | labelled as the plan's note | §1.2 | **closed** |
| M2R-10 | OBS | briefing ids not in a ledger; Phases 5–6 | noted; no change required | §17 | **closed** (no action) |
| M2R-11 | OBS | `AdmitMemberHandler` has no caller anywhere | the stronger fact stated | §4.5 | **closed** |

"Closed" means closed in the plan text. Conditions stay open until M-1's evidence and its independent review show them met.

## 22. Traceability of the Rev 2.1 review findings (M21R-1 … M21R-8)

| Id | Class | Finding (short) | Disposition | Where in Rev 2.2 | Status |
|---|---|---|---|---|---|
| M21R-1 | MAJOR | "read-only" is false: C2 advances `closed_through`; `RoutedLedgerBoundary` omitted; closer switch | property restated (no fact/membership/command/C1 change; only `closed_through` advances, asserted); four bindings named; validity tied to `NoDueScheduledResignations` | §9 M1-T8, §10 crit. 4, §15 R-6, R-7 | **condition**, met at M-1 |
| M21R-2 | MAJOR | the T-4 fault in `on()` fails at setup | the fault in `findByHolder` only; RED required at :653/:654; S-6 extended | §9, §13 S-6 | **condition**, met at M-1 |
| M21R-3 | MINOR | digest tables, connection, non-vacuity | tables named; per-organisation routed connection; non-empty before; all-column digest; registry out of scope | §9 M1-T8 | **closed** in the plan |
| M21R-4 | MINOR | M1-T6 inconsistent | the increment stated (the real `RoutedWorkingOrganisation`); real vs substituted bindings and why; RED at the assertion | §9 M1-T6 | **closed** in the plan (disclosed arrangement) |
| M21R-5 | MINOR | routed fixture | M1-T6 and M1-T8 added to `MembershipThroughRoutingTest`; no support file | §9, §12, R-5 | **closed** |
| M21R-6 | MINOR | inventory methods | establishment and preservation searches stated, repeatable; "expected to hold" | §7.3 | **closed** in the plan; proofs open (K-4) |
| M21R-7 | OBS | stale cross-references and "(this)" | corrected | §1.1, §16 | **closed** |
| M21R-8 | OBS | the listing timing attributed to D-490's PQ-6 | attributed to Rev 1's PQ-6 recommendation (a) | §8, §11 | **closed** |

"Closed" means closed in the plan text. No test named here has been run.

## 23. Traceability of the Rev 2.2 short check (M22R-1 … M22R-5)

| Id | Class | Finding (short) | Disposition | Where in Rev 2.3 | Status |
|---|---|---|---|---|---|
| M22R-1 | MAJOR | the T-4 fault could not obtain A's routed connection while routed to B | the fault opens A's database itself (`establish` with A's locator, a `PostgresMemberRepository` on it, `release` in `finally`); RED at :653 in the B iteration; other failures do not count (S-6) | §9 B0 T-4 row | **condition**, met at M-1 |
| M22R-2 | MINOR (Principal) | M1-T6's premise wrong; duplicates B0 T-4 :659–660 | premise corrected; substitution withdrawn; **decision gate G-M1T6** with option (A) recommended; (B) stands until decided | §9 M1-T6, §14 Q2; D-491 draft P-5′ | **open: Principal decision** |
| M22R-3 | MINOR | GREEN did not show the path was reached; `≥` too weak | `closed_through` equals the scripted reading and strictly greater; complete answers with `closedThrough` = R_call; known-holder `seq`/term per organisation; τ defined from scripted readings | §9 M1-T8 | **condition**, met at M-1 |
| M22R-4 | OBS | table set wording | "Membership's per-organisation tables plus `outbox_events`"; other contexts' tables out of scope | §9, R-6 | **closed** |
| M22R-5 | OBS | harness sentence | points to `MembershipThroughRoutingTest`'s fixture | §9 | **closed** |

No test named here has been run.

## 24. Traceability of the Rev 2.3 short check (M23R-1, M23R-2) and D-491

| Id | Class | Finding / decision | Disposition | Where in Rev 2.4 | Status |
|---|---|---|---|---|---|
| M23R-1 | MAJOR | the T-4 fault purged the routed A connection in A's setup | guard: the routed path when the organisation is A; the explicit connection to A only otherwise; the setup's `findByHolder` stated to pass through the fault | §9 B0 T-4 row | **condition**, met at M-1's RED (S-6) |
| M23R-2 | MINOR | M1-T8 clock precision | NULL-or-less-than before; R_call > `last_recorded_at` and `closed_through`; strictly increasing readings; `closedThroughMicros()`; microsecond comparison | §9 M1-T8 | **closed** in the plan; tested at M-1 |
| G-M1T6 | decision | M1-T6 option | **A (D-491):** no new test; the fault against B0 T-4, RED at `:660`; all production bindings real | §9 | **closed** |
| MP:35 | decision | A-9's owner | **MEM-12 + K-4 (D-491)**; recorded in the master plan | §10, §14 | **closed** |

No test named here has been run. No further review of this revision (D-491).

