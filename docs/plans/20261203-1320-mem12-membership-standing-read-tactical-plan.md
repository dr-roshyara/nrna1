# MEM-12: the Membership standing read at a point in time — tactical plan (EP-01)

| | |
|---|---|
| **Status** | **CANDIDATE Rev 1 — plan only, awaiting independent review and Principal approval; no implementation authorised.** No code, test, migration, decision row, story or record change is made by this plan. |
| **Authorisation** | The Principal, 2026-12-03, stated by the commission as **D-489 part (5)**: *"MEM-12 tactical planning in parallel with S-5, provided it does not modify S-5 files or interfere with the Step 5 review. Scope is limited to the Membership standing read needed by Communication and Deliberation: standing at a specified point in time; organisation isolation; one authoritative Membership source; no second Membership authority; evidence and acceptance criteria for A-9. No MEM-12 implementation is authorised."* **Record status:** D-489 was recorded in the decision register while this plan was being drafted (`212daa2bf`, §11.286, part (5)). The wording above was taken from the commission and matches the register. (Correction by the commissioning session, 2026-12-03.) |
| **Builds on** | `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` Rev 3 ("the B0 plan"; D-450, D-451; B0 ACCEPTED D-456). **This is the tactical next step after B0, not a second contract.** |
| **Baseline** | Branch `election-flow-updated` at `44179f926`. |
| **Author** | A drafting session working read-only. **Not an independent review.** |
| **Story** | None yet. PBDIGIT-429 (B0) is DONE; PBDIGIT-365 is M-S1, not this work (PBDIGIT-429:5). See PQ-7. |

## 1. Objective

Define, test-first and proportionately, **what Membership must still supply** so that its standing can be read **at a specified point in time**, **per organisation**, from **one authoritative source**, by the consumers that need it (Newsletter R1 audience; root-Forum posting eligibility) — and state the **acceptance criteria for A-9** (MP:35: *"Membership results and standing can be observed through an authorised read side (no second Membership authority)"*).

The plan does **not** build the consumer side (Organisation K-4), Newsletter (S-7) or the Forum, and it decides no business question. Every open business question is in §14.

## 2. Background (verified in the repository)

### 2.1 What the B0 plan already defines — reused unchanged

| Reused from the B0 plan | Where |
|---|---|
| The read **is** C2 `CoverageKnownAt`; no new Membership read model or store (DD-1) | B0 plan :171–173 |
| "In standing at τ" is applied by the **consumer**, at the organisation-local date of τ (DD-2) | B0 plan :174; `app/Contexts/Governance/Domain/Organisational/StandingRequirement.php`:8–9 |
| "Identical facts" closed by S-4 itself (DD-3; D-440 (1)) | B0 plan :175 |
| The direction rule **Membership → Organisation → Communication/Deliberation** | B0 plan §2.2 :56–77 |
| Evidence T-1 … T-7 (attested facts, "as known at τ", termless = lapsed, two-org isolation, SOURCE_NOT_LEDGER, no second authority, read-only) — ACCEPTED (D-456) | B0 plan §6 :150–158; `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php` |
| The future items F-2 (K-4 + `MembershipCoveragePort`), F-3 (enumeration key = CR), F-8 (listing C2) | B0 plan §10 :209–215 |
| Risk R-2: the isolation guard will block an Organisation consumer of C2 | B0 plan :249 |

**What this plan adds:** (a) the precise point-in-time semantics (two times, not one) and how they meet D-367's single τ; (b) how the **in-force set** is obtained without a second authority (key source, paging at one τ); (c) the consumer-scoped boundary (published-language listing and guard shape) that F-2/F-8 left for later; (d) the A-9 acceptance criteria split into a Membership half and a consumer half; (e) the Principal questions those steps raise.

### 2.2 Accepted direction rule (unchanged; governs this plan)

- CR-02 `docs/publicdigit/reviews/2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md`:37 (ACCEPTED, ARB, D-161): *"Consumers remain Organisation (C1, C2). Communication and Deliberation receive standing through Organisation, never from Membership directly."*
- M-TDD-01 rev 4 `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`:76–77 (D-210): *"Membership never reads Organisation"*; *"Communication and Deliberation never read Membership"*. The contract table :58–64 names K-1 (C2, Membership → Organisation), K-2 (C1), K-4 `MembersOfScopeAsAt(unit, τ)` / `BelongingWithAncestorsAsAt(person, τ)` (Organisation → Communication, Deliberation), K-7 `ParticipationRuleAsAt` (Governance).
- Newsletter send, M-TDD-01 §7 :163–172: audience = K-4 at the send's τ, filtered by K-7, minus opt-outs; contact = the organisation's person profile; any source incomplete → no send.
- **Consequence:** "the Membership standing read needed by Communication and Deliberation" is, under accepted architecture, **C2 consumed by Organisation's K-4**, which Communication and Deliberation then consume. The commission's phrase "Organisation for contacts — NOT through MEM-12" is read here as: *contacts come from Organisation's person records (D-101), not from Membership*. It is **not** read as permitting Communication or Deliberation to call Membership directly; that would breach CR-02:37 and need a Change Request under D-25 (register :491). **PQ-1 asks the Principal to confirm this reading.**

### 2.3 What exists in code (OBSERVED, 2026-12-03)

| Element | Where | Observation |
|---|---|---|
| C2 service | `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` | `byMembershipIds`, `byPersonRefs` (:42, :52); `MAX_KEYS = 1_000` (:31; "page with the same τ", :66); refusal order CROSS_ORGANISATION → SOURCE_NOT_LEDGER → BOUNDARY_NOT_CLOSED (:68–77); complete or refused, never partial (:80); unknown person → empty item, seq 0 (:58); "Callers wanting 'now' use the returned boundary as τ" (:27). |
| No enumeration | `app/Contexts/Membership/Application/Organisational/Ports/MemberRepositoryPort.php`:28–30 | Only `load(id)` and `findByHolder(personRef)`; **no "list all members"** anywhere in the C2 path. |
| Answer shape | `…/PublishedLanguage/CoverageKnownAtItem.php`; `CoverageInterval.php` | Item: `membershipId | personRef`, `seq`, `coverage`, `inForce`, `suspended`; intervals are `[from, to)` `YYYY-MM-DD`, `to = null` open-ended; "consumers compare their business dates against it without interpreting Membership time" (CoverageInterval docblock). |
| τ type | `Domain/Organisational/Instant.php` (used at `CoverageKnownAt.php`:42) | τ is a ledger-clock **instant** (D-209), not a date. |
| Organisation-local date | `…/Ports/OrganisationCalendar.php` | `localDateAt(TenantId, Instant): TimePoint` — consumer-owned port; production answer belongs to Organisation (S-6e, D-454). |
| C1 event | `…/PublishedLanguage/MembershipCoverageResolved.php`:24–34; written at `Infrastructure/Organisational/PostgresMemberRepository.php`:380–381 | Carries `organisationId`, `membershipId`, **`personRef`**, `seq`, intervals; "for current views only" (:11). **No consumer in `app/`** (B0 plan :87). |
| Organisation person records | `app/Contexts/Organisation/Domain/People/PersonRecord.php`:36, :95, :148; `IssuedPersonRef.php` | Each record may carry the Identity-issued reference R; S-5 passes `personRef = R` to S-4 (`docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`:213). |
| No-second-authority guard | `tests/Architecture/MembershipLedgerIsolationTest.php`:17–18, :39–49, :51, :70 | Scans `app`, `routes`, `config`, `database` excluding Membership; **forbids** all three `Organisational` namespaces (C2's PublishedLanguage included) and `org_membership*` tables; planted-fault self-test. |
| Published-language baseline | `tests/Architecture/baselines/published-language.json` | Only Membership entry: `Membership\Domain\Member\MemberId`. S-5 Step 5 plans +5 Membership entries (`docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`:356, :390). |
| Existing C2 evidence | `tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtTest.php` (:228–230, MAX_KEYS); `tests/Feature/Contexts/Membership/Organisational/PostgresCoverageKnownAtTest.php` (:109–124 suspension as known at τ); B0 test T-1/T-2/T-3/T-7 (:113, :130, :142, :157) | Suspension, termless, isolation, read-only already evidenced. **Not evidenced:** paging a set larger than `MAX_KEYS` at one τ while appends continue; a fact recorded after τ with an effective date before d staying invisible at τ. |
| Communication, Deliberation, K-4 | `app/Contexts/` | **Do not exist.** |

### 2.4 What the consumers need (from their records)

- **Newsletter:** audience = members in good standing at the send's τ (D-161, D-168, D-213 (1)), minus opt-outs (`docs/publicdigit/frontend/2026-11-29-frontend-requirements-minimum-capability.md`:57); preview counts with exclusions **by reason** ("not in good standing, opted out, no contact address", :75); one τ snapshot = K-4 ∩ K-7 … (PBDIGIT-406:19); D-367 (register :2314): audience and rule apply **at the send's one τ**; no shared-τ API is designed or authorised.
- **Forum:** read = belonging (coverage) incl. lapsed and suspended; post = read ∧ K-7 (default in force and not suspended) (frontend :104–105; PBDIGIT-405:27–28; D-445 M-1 = b posting in the minimum target, register :2764).
- **Frontend:** no "today" judgement in the browser (frontend :43).

## 3. Business capability and the rule protected

- **Capability:** *"Who is a member, and in what standing, in organisation O, at a stated point in time — according to Membership alone."*
- **Rule protected (product):** D-161 (register :1076): only members **in force and not suspended** may write in forums and receive newsletters; **lapsed and suspended members can still read** the forums they belong to. D-168 (:1125): this is an overridable platform default; the organisation's written rule (K-7) may differ.
- **Rule protected (constitutional):** D-103 (:843) one source of membership truth — Membership alone states whether and since when a person is a member; D-111/D-164 per-organisation data.
- **Risk named by the records:** D-384 (:2383) "empty audience" — members who start lapsed receive no newsletter; D-390 (:2410) a missing term never by itself means open-ended.
- **Vocabulary (facts, not rights):** *belongs at d* ⇔ d ∈ `coverage`; *in force at d* ⇔ d ∈ `inForce`; *suspended at d* ⇔ d ∈ `suspended`; *lapsed at d* ⇔ belongs ∧ ¬in force (`ResolvedMember.php`:99, :110, per B0 plan :85). *In good standing* is the **K-7 default** applied to these facts, not a Membership verdict.

## 4. Strategic DDD — the five answers

| Question | Answer | Source |
|---|---|---|
| Which context owns the capability? | **Membership** (facts and their resolution as known at τ). | D-103; CR-01/D-73 |
| Is another context affected, and how? | **Organisation** consumes C2 (and C1) and composes K-4 (belonging + standing per person at one τ); **Communication** and **Deliberation** consume K-4 and K-7, never Membership; **Governance** supplies K-7 (the rule). Contacts come from Organisation person records (D-101), never from MEM-12. | CR-02:37; M-TDD-01 :58–64, :76–77, :163–172 |
| Published-Language interaction? | **Yes** — C2's existing types (`CoverageKnownAtAnswer`, `…Item`, `…Refusal`, `CoverageInterval`). No new PL type is required unless PQ-3 (b) or PQ-5 (b) is chosen. | D-73, D-77 |
| Does ownership change? | **No.** | — |
| Does the context map change? | **No** (under PQ-1 = confirm). A direct Communication/Deliberation → Membership edge would change it and needs a CR (D-25). | CR-02:37 |

## 5. The read contract (tactical; inside the ratified C2)

### 5.1 Query shape

- **Per person:** `byPersonRefs(O, [R], τ)` → one item. **Per set:** `byPersonRefs(O, R₁…Rₙ, τ)` (or `byMembershipIds`), paged at ≤ 1 000 keys, **every page with the same τ** (`CoverageKnownAt.php`:66; spec §6 :113).
- **No new query is proposed.** An "in-force set" query that enumerates without keys does not exist and would change the ratified C2 (B0 plan F-3; D-73) — see §5.5 and PQ-2.

### 5.2 Answer types

- Complete: `closedThrough` + one item per key (facts as intervals). Refused: CROSS_ORGANISATION, SOURCE_NOT_LEDGER, BOUNDARY_NOT_CLOSED. **A refusal is never "not a member"** (spec §11 K-5; M-TDD-01 :58).
- An unknown person yields the empty item with `seq` 0 — "not a member as known at τ", distinct from a refusal.

### 5.3 Point-in-time semantics — two times, one τ

- **τ (knowledge time)** is a ledger-clock **instant**: the answer reflects every fact with `recordedAt ≤ τ` (`CoverageKnownAt.php`:87, :91). τ must be ≤ `closedThrough`, which C2 closes before reading (A3; :75).
- **d (valid date)** is a **Membership day** (`YYYY-MM-DD`, organisation-local). The consumer evaluates d against the intervals; C2 has no `asOf` (spec :115).
- **"Standing at a specified point in time"** therefore means the pair **(τ, d)**. For a newsletter send, the records imply **d = the organisation's local date at τ** (`OrganisationCalendar::localDateAt(O, τ)`; S-6e "today"), and D-367 requires the same τ for K-4 and K-7 within the send. *This pairing is an interpretation from D-367, M-TDD-01 §7 and the PL-13/S-6e calendar; it is not stated as a rule anywhere — PQ-4.*
- **Retroactive facts:** a fact recorded after τ (e.g. a suspension effective before d) is invisible at τ and visible at a later τ'. This is the intended "as known at τ" behaviour (D-73), and must be evidenced (§9 M1-T2).

### 5.4 Organisation isolation

- Every call names one `TenantId`; C2 refuses unless the routed working organisation equals it (:68–71); facts come from the organisation's own routed database (D-164; `RoutedMemberRepository`); non-ledger organisations are refused (D-160, D-219; `RegistryRoutedLedgerSource`). Already evidenced by B0 T-4/T-5 (D-456). MEM-12 adds a two-organisation **paging** case (§9 M1-T1).

### 5.5 The in-force set without a second authority

C2 answers only for keys it is given. The set of keys comes from the consumer. Options (Membership-side view; the choice binds K-4's plan, so it is PQ-2):

| Option | Key source | Contract change | Assessment |
|---|---|---|---|
| **(a)** | Organisation keeps the keys it legitimately holds: C1 events (each carries `membershipId` + `personRef`, :27–28; spec §7 "Rebuild: C2 at τ = closedThrough for all known memberships") and its person records' R (`PersonRecord.php`:148), falling back to the `personRefs` key (D-77) | **None** | Accepted design; completeness depends on Organisation's C1 intake being caught up to `closedThrough` — Organisation-side risk (R-3). |
| (b) | A new C2 key "all memberships of O" (B0 plan F-3, "B1") | **Yes** — CR under D-25 to the ratified C2 (D-73) | Removes the completeness dependency; widens a ratified contract. |
| (c) | A Membership-owned materialised audience projection ("B2") | — | **Not recommended:** conflicts with spec §7 (audience is Organisation's, D-162) and D-210; B0 plan §13 item 2. |

**Recommendation: (a).** Consumers never derive standing from anything but C2's answer; Membership's part is unchanged.

### 5.6 "Consumers never derive standing themselves" — precise meaning

Consumers never compute membership facts (coverage, term, suspension) and never read `org_membership*` (spec :120; guard :39–49). They **do** evaluate a date d against intervals C2 states — that is the accepted design (StandingRequirement.php:8–9; spec K-6). To keep that evaluation identical everywhere, PQ-3 offers a pure helper in Membership's Published Language.

## 6. Query over the ledger, not a projection

- **Decision proposed (DD-M1):** MEM-12 remains a **query over the ledger** (C2). Justification: C2 already resolves facts as known at τ from the append-only log (`CoverageKnownAt.php`:83–100); C1 is explicitly "current views only" (:11; spec :126–127); a projection would need staleness rules and a second store of standing, which D-103/D-162 avoid.
- **Staleness:** not applicable to C2 (τ ≤ `closedThrough` guarantees no fact can later appear with `recordedAt ≤ τ`; A1–A3, D-209). Any C1-fed projection in Organisation is used only for keys and current views, never for an "as at τ" answer (spec :126–127).

## 7. "No term recorded" rows

- **Facts:** a termless attested row resolves with `coverage = [[e, null)]`, `inForce = []` — lapsed (`Admit.php`:10–11; B0 T-2 :130). D-390: without an applicable statute determination, "no term recorded" and lapsed. D-442 Q-N3 (register :2746): S-2b deferred; the synthetic pilot's register states terms; termless rows stay outside the audience until S-2b.
- **MEM-12 does not decide A-6 or S-2b** and changes nothing about termless rows.
- **Open question (PQ-5):** the frontend asks for exclusion counts **by reason** (frontend :75). C2 can state "lapsed" but **cannot distinguish "lapsed because no term recorded" from "lapsed because the term ended"** — both are `inForce` not containing d. Whether that distinction must be visible (A-6, D-384 "no empty audience" diagnosis) is the Principal's; options in §14.

## 8. Published language and architecture tripwires

- **Listing (PQ-6):** C2's four PL types and the `CoverageKnownAt` service are listed in `tests/Architecture/baselines/published-language.json` **in the slice that introduces their first consumer** (K-4) — B0 plan F-8 (an interpretation by analogy with D-408, not a rule). MEM-12 prepares the list; it does not add it ahead of a consumer.
- **Guard shape (proposed, DD-M3):** when K-4 is authorised, `MembershipLedgerIsolationTest` is amended **by a consumer-scoped allowlist**: C2's PL types and the service may be named **only** from Organisation's adapter path (spec §7: "an adapter in Organisation infrastructure"); every other namespace (incl. future `app/Contexts/Communication/`, `app/Contexts/Deliberation/`) stays forbidden. This makes the D-210 direction rule executable without a new test file. The self-test gains planted faults: a Communication file naming C2 → caught; the Organisation adapter naming `org_membership_facts` → caught.
- **Coordination with S-5:** S-5 Step 5 edits `published-language.json` and `MembershipAttestedRecordingCallerTest` (Step 5 plan :356, :390, :449). **MEM-12 touches neither file until S-5 Step 5 has landed**, and then extends whatever form the Principal approved there — never a second mechanism (§13 stop condition S-3).

## 9. Tests (test-first; RED shown by planted faults where code already exists)

Harness: Unit for pure logic; PostgreSQL only through the isolated harness `scripts/testing/membership-pg.sh` (pinned digest, positive isolation gate; script :1–25). **Never against the development database.** Reuse B0's set-up (`AttestedMembershipStandingThroughC2Test.php`; routing harness `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php`). **Do not repeat** what B0 and `PostgresCoverageKnownAtTest` already prove (§2.3); each candidate below is re-checked against existing tests at RED and dropped if already covered.

| # | Level | Arrange → act → assert | Property | Planted fault |
|---|---|---|---|---|
| **M1-T1** | PG | Two routed orgs; O_A with 1 001+ members. Page `byPersonRefs` in ≤ 1 000-key pages at one τ; **between pages append a new admission and a suspension**. Union of pages = the answer of a single logical read at τ; the new facts are absent; O_B's members never appear; O_B's τ boundary independent | paging at one τ; isolation; no partial | a repository that ignores τ for the second page |
| **M1-T2** | PG | Member in force; at τ₁ read; then record a suspension **effective before d** at τ₂ > τ₁. At τ₁: `suspended = []`; at τ₂: suspension present; d unchanged | (τ, d) are distinct; as known at τ | resolver using the latest log instead of `recordedAt ≤ τ` |
| **M1-T3** | PG | Term `[e, u)`; evaluate d = u − 1 and d = u at the same τ | term end ⇒ lapsed at u; `[from, to)` | off-by-one inclusive `to` |
| **M1-T4** | Unit | Boundary not closed ⇒ refusal; consumer stub mapping refusal → "not a member" is rejected by the test double's contract | K-5: refusal ≠ not a member | stub that returns empty items on refusal |
| **M2-T1…T4** | Unit (only if PQ-3 = b) | `standingOn(d)` on `CoverageKnownAtItem`: belongs / in force / suspended / lapsed for d at interval edges, open `to`, multiple intervals | one evaluation everywhere | inclusive `to`; ignoring `suspended` |
| **M3-T1** | Architecture (only with K-4) | Guard self-test: planted Communication → C2 reference caught; Organisation adapter allowed; Organisation domain naming C2 caught | D-210 executable; no second authority | allowlist by prefix instead of exact path |

Evidence per slice: suite output from the isolated harness, planted-fault log (reverted before commit), Architecture suite shows no new failures beyond the known PBDIGIT-358 set (B0 plan :163).

## 10. Acceptance criteria for A-9

A-9 (MP:35) is satisfied only when **both halves** hold; this plan delivers the first.

**Membership half (MEM-12):**
1. C2 answers per person and for a paged set at one τ, complete or refused (B0 T-1…T-5 + M1-T1, M1-T4).
2. (τ, d) semantics evidenced, incl. retroactive facts and term end (M1-T2, M1-T3).
3. Two-organisation isolation, incl. paging (B0 T-4 + M1-T1).
4. Read-only and no second authority (B0 T-6, T-7; guard unchanged or consumer-scoped per §8).
5. Developer guide; independent review; the Principal's acceptance.

**Consumer half (not MEM-12; K-4's plan):** Organisation's `MembershipCoveragePort` adapter calls C2 in-process at the caller's τ; `MembersOfScopeAsAt(root, τ)` returns per person belonging and inForce/suspended at that τ; refusal propagates; Communication/Deliberation consume K-4 only. **PQ-8 asks where A-9 is declared satisfied.**

## 11. Slices

| Slice | Content | Tier | Precondition |
|---|---|---|---|
| **M-0** | This plan → independent review → Principal approval | — | D-489 (5) recorded (done, `212daa2bf`) |
| **M-1** | Tests only (M1-T1…T4) + guide `developer_guide/membership/48_mem12_standing_read_at_a_point_in_time.md` | R0 | Approval; a story id (PQ-7); does not wait for S-5 (touches no S-5 file) |
| **M-2** | Only if PQ-3 = (b): pure `standingOn(d)` in Membership PL + unit tests | R2 | PQ-3 decided (and a CR act if the Principal rules it one) |
| **M-3** | Only with K-4's authorised plan: PL listing + consumer-scoped guard (M3-T1) | R2 | S-5 Step 5 landed; K-4 plan approved |

## 12. Risk tier (EKS-77)

`npm run --silent engineering-path:classify` run 2026-12-03 on the intended paths:

| Path | Tier |
|---|---|
| `app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItem.php` (M-2) | R2 |
| `app/Contexts/Membership/Application/Organisational/PublishedLanguage/StandingOn.php` (M-2, new, if needed) | R2 |
| `tests/Architecture/MembershipLedgerIsolationTest.php` (M-3) | R2 |
| `tests/Architecture/baselines/published-language.json` (M-3) | R2 |
| `tests/Feature/Contexts/Membership/Organisational/StandingReadAtPointInTimeTest.php` (M-1, new) | R0 |
| `tests/Unit/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItemStandingOnTest.php` (M-2) | R0 |
| `developer_guide/membership/48_mem12_standing_read.md`, `developer_guide/membership/00_index.md` | R0 |

**Printed tier for the set: R2 (plan required, EP-01).** M-1 alone is R0. Reclassify if any path changes (e.g. the guide filename finalised as `48_mem12_standing_read_at_a_point_in_time.md`, still under `developer_guide/**`, R0).

## 13. Design decisions (proposed) and stop conditions

- **DD-M1** query over the ledger (§6). **DD-M2** no new C2 query; keys from the consumer (§5.5, subject to PQ-2). **DD-M3** consumer-scoped guard, no new architecture file (§8). **DD-M4** (τ, d) as two times; d evaluated by the consumer (or by the PL helper, PQ-3).
- **Stop conditions:** **S-1** any test needs a production change outside an approved M-2/M-3 → stop, revise. **S-2** a test shows a termless row in force → stop; D-390/D-346 conflict to the Principal (B0 R-1). **S-3** any MEM-12 step would edit an S-5 file (`published-language.json`, S-5 tripwires, Organisation Import paths) before S-5 Step 5 lands → stop. **S-4** any design needing Communication/Deliberation → Membership → stop; CR (PQ-1). **S-5** any need for an enumeration key or a projection → stop; PQ-2.

## 14. Principal questions (none decided here)

| # | Question | Options | Recommendation |
|---|---|---|---|
| **PQ-1** | Confirm that "the Membership standing read needed by Communication and Deliberation" reaches them **only through Organisation K-4** (CR-02:37, D-210), and that "Organisation for contacts — NOT through MEM-12" means contacts are Organisation's, not Membership's | (a) confirm; (b) authorise a CR for a direct edge (D-25) | **(a)** |
| **PQ-2** | How does K-4 obtain the full key set for an organisation's in-force set? | (a) C1 intake + person-record R + `personRefs` key, no contract change; (b) CR for an enumeration key; (c) Membership projection | **(a)**; (b) only if K-4's plan shows (a) cannot be complete |
| **PQ-3** | Should Membership publish a pure date-evaluation helper (`standingOn(d)`) so every consumer evaluates `[from, to)` identically? | (a) no — consumers evaluate (spec K-6); (b) yes, additive PL method — and decide whether it is a CR-01 amendment under D-25 (as D-77 was) | **(b)**, recorded as an additive CR act, because it removes divergent interval arithmetic without changing meaning |
| **PQ-4** | For a newsletter send, is d = the organisation's local date at the send's τ? | (a) yes (S-6e calendar, D-367); (b) a separately chosen business date | **(a)**; belongs to S-7's plan, recorded now so MEM-12 tests use it |
| **PQ-5** | Must the audience preview distinguish "no term recorded" from "term ended"? | (a) no — both "not in good standing"; (b) yes — needs a new PL fact (CR, D-25) or an S-2b-owned marker; (c) defer to S-2b | **(c)**; MEM-12 changes nothing; A-6/S-2b stay with D-442 Q-N3 |
| **PQ-6** | When are C2's types listed in `published-language.json`? | (a) with K-4 (first consumer); (b) now, ahead of a consumer | **(a)** (B0 plan F-8) |
| **PQ-7** | Story id for M-1 | (a) a new PBDIGIT story for MEM-12 standing read; (b) reuse PBDIGIT-429 (DONE) | **(a)**; this plan creates none |
| **PQ-8** | Where is A-9 declared satisfied? | (a) after MEM-12 M-1 + K-4 consumer evidence; (b) only at S-7 end to end | **(a)**, with S-7 re-proving it end to end |

## 15. Task checklist

- [ ] Independent review of this Rev 1
- [ ] Principal: PQ-1 … PQ-8 and approval (or revision)
- [ ] Story created by the commissioning session (PQ-7)
- [ ] M-1: RED (planted faults) → GREEN → evidence → guide 48 → review → acceptance
- [ ] M-2 / M-3 only when their preconditions hold

## 16. Progress

- 2026-12-03: canonical discovery done (§2); classifier run (§12); briefing obtained (§17); Rev 1 drafted. Nothing implemented.

## 17. Engineering briefing (EKS-85)

Engineering briefing: ebe895b2afe042e4982eb862c53bdc9d (delivered, exit 0; 16 critical items; package NOT authoritative; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php --path app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItem.php --task "MEM-12 standing read tactical plan")

- **How it shapes the plan:** the critical items relied on here are D-25 (CR approval → PQ-1, PQ-2 (b), PQ-3, PQ-5 (b)), D-103 (one source), D-160/D-219 (ledger only), D-164/D-111 (per-organisation data), D-210 (direction rule). Each was read at its source in the register (:491, :843, :1068, :1102, :866, :1433) and via M-TDD-01 :76–77. **No rule here rests on the briefing alone.** Conflict K-1 (authority of the register's rows) is unresolved; each row's authority is as its source states. Gap G-7 (the package is not exhaustive) applies: D-161, D-168, D-367, D-384, D-390, D-442 were found by direct search, not by the briefing.
- **EKS hook reminders received:** none.

**EKS contribution record (copied unedited):**

- **Contribution:** briefing `ebe895b2afe042e4982eb862c53bdc9d` at repository commit `44179f926a9556a0ba50b255cc6c42e86e831630`
- **Delivery status:** briefing (prepared and printed)
- **Scope:** context `membership`; app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php -> membership (code_path app/Contexts/Membership); app/Contexts/Membership/Application/Organisational/PublishedLanguage/CoverageKnownAtItem.php -> membership (code_path app/Contexts/Membership)
- **Supplied:** 16 critical item(s): D-25, D-75, D-101, D-103, D-111, D-143, D-160, D-162, D-164, D-177, D-210, D-219, D-284, D-289, D-331, D-413; 0 by reference: none; 10 verification reference(s)
- **Sources and authority:** package `membership-governing-knowledge` (PKG-MEMBERSHIP-GOVERNING-PILOT), status: draft-validation-instance (NOT authoritative). Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- **Limitations:** 1 conflict(s) and 6 gap(s) (listed above). Absent from the extract does not mean inapplicable.

This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

## 18. Risks

- **R-1** A termless row in force at test time (stop S-2). **R-2** The guard collides with K-4 (B0 R-2) — addressed by DD-M3, not yet decided. **R-3** Option (a)'s completeness depends on Organisation's C1 intake reaching `closedThrough`; a missed key silently drops a member from the audience — K-4's plan must prove completeness (e.g. compare C1 intake `seq` high-water with `closedThrough`). **R-4** M1-T1 needs > 1 000 members in the isolated harness; runtime cost unknown (U). **R-5** The commission's wording (PQ-1) could be read as a direct edge; acting on that reading would breach CR-02:37. **R-6** S-5 Step 5 is under review concurrently; any shared-file edit risks interference (stop S-3).

## 19. Open questions

All business questions are §14 PQ-1 … PQ-8. Technical unknowns: R-4; whether M1-T2/T3 are already covered by an existing test (checked at RED).

## 20. Next actions

1. D-489 (5) is recorded (`212daa2bf`). The Principal commissions an independent review of this Rev 1.
2. The Principal decides PQ-1 … PQ-8 and approves or returns the plan.
3. No implementation until then.

## 21. Traceability

Classes: **AD** accepted decision · **DF** documented fact · **I** interpretation · **P** proposal · **U** unknown.

| Claim | Source | Class |
|---|---|---|
| Planning authorised, implementation not | D-489 (5), register §11.286 (`212daa2bf`) | AD |
| Communication/Deliberation receive standing only through Organisation | CR-02:37 (D-161); M-TDD-01 :76–77 (D-210) | AD |
| K-4 shape; Newsletter one τ | M-TDD-01 :61, :163–172; D-367 (:2314) | AD |
| C2 shape, refusals, paging at one τ | `CoverageKnownAt.php`:27, :31, :58, :66–80; spec §6 :110–115 | DF / AD (D-162) |
| No enumeration in C2 | `MemberRepositoryPort.php`:28–30 | DF |
| C1 carries personRef; current views only | `MembershipCoverageResolved.php`:11, :24–34 | DF |
| Organisation holds R on person records; S-5 passes R to S-4 | `PersonRecord.php`:148; S-5 plan :213 | DF / P (plan) |
| Standing applied by consumer | `StandingRequirement.php`:8–9; spec K-6 | DF / AD |
| D-161 / D-168 standing rule | register :1076, :1125 | AD |
| Termless = lapsed; S-2b deferred | `Admit.php`:10–11; D-390 (:2410); D-442 Q-N3 (:2746); B0 T-2 | DF / AD |
| B0 accepted, A-9 not satisfied | D-456 (:2830) | AD |
| A-9 wording | MP:35 (D-411) | AD |
| (τ, d) pairing for a send | D-367; M-TDD-01 §7; `OrganisationCalendar.php` | I (PQ-4) |
| Key source (a) is sufficient | spec §7 :117–129; C1 fields | I (PQ-2; R-3) |
| Consumer-scoped guard | spec §7 adapter; guard :39–49 | P (DD-M3) |
| S-5 Step 5 edits the PL baseline | Step 5 plan :356, :390, :449 | DF (plan) |
| Supersedes | nothing; extends `20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` Rev 3 | — |
