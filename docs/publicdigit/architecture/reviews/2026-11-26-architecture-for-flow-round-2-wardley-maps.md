# Architecture for Flow review, Round 2: Wardley maps (Session C)

| | |
|---|---|
| **Date** | 2026-11-26 |
| **Commission** | Principal instruction "Authorise Architecture for Flow Round 2" (2026-11-26): Map A (as-is), Map B (envisioned), Map C (transition overlay); evolution with reasoning and confidence; needs-anchored dependencies; investment and buy candidates **without changing D-211**; flow constraints **without changing the sequence** |
| **Kind** | Architecture review, research maturity. **Decides nothing; reopens nothing (D-211, D-214, D-266 / D-351 unchanged); creates no backlog item; designs no migration; authorises nothing.** |
| **Builds on** | Round 1: `2026-11-26-architecture-for-flow-round-1-purpose-and-user-value.md` (commit `fa4892033`) |
| **Reviewer** | Claude (Opus 5.5), Session C. Partly a self-review (Round 1 is corrected in §0). |
| **Repository** | branch `election-flow-updated`, HEAD `9f23e6662` (I-4 implemented and tested on `identity/pbdigit-349-i4`, unmerged, not accepted; not touched here) |
| **Labels** | [V] verified in the repository · [R] reported by a record · [I] inferred · [P] proposed · **[EXT]** external market knowledge of the reviewer, **not researched or verified** in this round · **[BOOK]** a principle of *Architecture for Flow* as summarised by the Principal's architect; the book is not in the repository |
| **Evolution stages** | **G** Genesis · **C** Custom-built · **P** Product (incl. rental) · **U** Commodity / utility. Two readings are kept apart: **market** (how evolved the capability is in the world) and **sourcing** (how PublicDigit obtains it). Confidence: **H** high · **M** medium · **L** low |

---

## 0. Disagreements and corrections (written first)

1. **Correction to Round 1 (self-review).** Round 1 said of VS-8 (an existing customer moves to the new model) that "nothing [is] designed" and "no recorded stream at all" (R1-4, VS-8 row). **That was too strong.** A **membership cutover gate C-1 … C-10** exists and is cited by D-160 [V: `docs/publicdigit/reviews/2026-10-09-membership-pbdigit264-plan-ratification-pack-and-cutover-gate.md:147-156`]. It covers, among other things:
   - a per-organisation source-of-truth flag (C-1);
   - a reverse projection from the ledger back to the legacy `members` table, so legacy readers keep working (C-5);
   - a reader inventory that settles Election's eligibility predicate first (C-6);
   - a per-organisation migration with parity criteria (C-7);
   - a write freeze and a rehearsed rollback (C-8);
   - **"Election-Only organisations are never cut over"** (C-9).

   What is still missing is narrower: the gate covers the **membership store** only. It predates one-database-per-organisation (D-222; a later review proposes "extending" it [R: `2026-11-11-integrated-baseline-coherence-review-and-completion.md:295`]). And D-160 later ruled out an interim adapter over the legacy store. **So the bridge is partly designed, for membership, under older assumptions. It is not absent.** Round 1 stays as written (history); this correction governs.
2. **Session C cannot hold the stakeholder conversations.** Approved in principle by the Principal; they need a human. I prepare a short interview guide in §7; **the Principal, or someone the Principal chooses, conducts them.** Until then, every need stays Unvalidated.
3. **Status vocabulary: extend, don't duplicate.** The Principal's architect proposes a seven-stage status (designed … validated). DEVELOPMENT-STATUS §D already uses one: *designed · authorised · implemented · tested · independently reviewed · Principal-accepted · production-ready*. **Recommendation [P]:** add only the two stages that are genuinely new, **user-reachable** and **validated**, to the existing vocabulary, rather than starting a second scale (ES-005.4: never a copy). Not applied here; that edit belongs to the status file's owner, with the Principal's agreement.
4. **"Calendar capability" in the architect's list of blockers:** I found no blocker of that name in the current records. There is a legacy `Calendar` model [V: `app/Models/Calendar.php`], but no open decision. I have not treated it as a blocker; please say what was meant.

---

## 1. Anchors and needs (from Round 1, as approved)

| Anchor | Map | Needs used to anchor the chain |
|---|---|---|
| **The adopting organisation, its competent bodies and officers** (A + F) | A, B | N1 run a trustworthy election (as-is) · N2 manage members and fees (as-is) · N3 act legitimately under its own rules and prove it · N4 get started and bring existing members · N5 communicate with members · N6 structure itself and let members discuss |
| **Members** (B) | B (and A as voters, D) | N7 vote anonymously · N8 know their own standing and act as themselves · N9 receive authorised communication · N10 challenge a decision |
| Supporting: service providers (C), independent reviewers (E) | B | N11 operate the platform without overreach · N12 receive only cases within competence |

**All needs remain Unvalidated with real organisations** (Round 1 R1-6).

---

## 2. Map A: the as-is landscape (what users depend on today)

### 2.1 Evidence about the live product [V unless marked]

- **Positioning in the existing business case** (`docs/publicdigit/business_case/COMPETITIVE_ANALYSIS.md`, `EXECUTIVE_SUMMARY.md`, last changed 2026-10-19): a **diaspora-focused, affordable online-voting platform**, compared against paper elections, generic tools and specialised voting platforms. Its claims (pricing, "full mobile support", "GDPR compliant") are **unverified [R]**. **Its positioning predates and conflicts with the Principal's 2026-11-16 positioning** ("not a voting platform").
- **Election flow**: the five-step two-code voting flow, demo mode, regional and national posts, per-voter audit logs (CLAUDE.md); models `Election`, `Vote`, `Result`, `VoterSlug`, `Code`, `Demo*`, `ElectionAuditLog`, `ElectionOfficer` (`app/Models`). Results publication 30 %, admin dashboard 40 % (CLAUDE.md status table [R]).
- **Legacy membership and fees**: `Member`, `MembershipApplication`, `MembershipFee`, `MembershipPayment`, `MembershipRenewal`, `MemberImportJob`. Payments go through `ManualPaymentGateway`: **an administrator records payments by hand**; Stripe and PayPal are "Phase 5" (`app/Contracts/PaymentGateway.php:9-11`).
- **Legacy newsletter**: `OrganisationNewsletter`, `NewsletterRecipient`; **sending frozen** (D-310, D-312).
- **Legacy committees and geography, in several places**: `app/Contexts/Membership/Domain/Committee` (≈ 9,000 lines), `app/Contexts/Governance/Domain/Committee`, `app/Contexts/Committee`, `app/Contexts/Geography` (legacy) beside `ReferenceGeography` (new), and `app/Contexts/Election` beside `app/Contexts/Elections`.
- **Platform stack**: Laravel 12, Inertia 2, Vue 3, Sanctum, Socialite (social sign-in removal is register ID-07), Spatie permission, maatwebsite/excel import (`composer.json`); SMTP mail (`config/mail.php:16`). **Production hosting, mail provider and backups are not evidenced in the repository (NE).**

### 2.2 Map A

```
Visibility
(user)   Election committee / org admin (A)            Voter (D)
  │        │  N1 run an election   N2 members & fees     │ N7 vote
  │        ▼                                             ▼
  │   [Election setup & officers]──[Voter list / import]──[Two-code voting flow]
  │          │                        │                    │
  │   [Results publication]   [Legacy members]──[Manual fee recording]
  │          │                        │                    │
  │   [Per-voter audit logs]  [Legacy committees ×3]  [Anonymous vote store (no user_id)]
  │          │                        │                    │
  │   [Legacy newsletter: FROZEN]  [Legacy geography]  [Demo mode]
  │          │                        │                    │
  │   [Laravel auth + Socialite]──[users table]──[org_id scoping / tenancy]
  │          │                                             │
  ▼   [SMTP mail]────────────[Database]────────────[Hosting: NE]
(infra)
        Genesis        Custom-built            Product               Commodity
```

### 2.3 Evolution assessment, Map A

| Component | Market | Sourcing | Conf. | Reasoning |
|---|---|---|---|---|
| Online voting for organisations | **P** [EXT] | **C** (in-house) | M | commercial online-voting products exist (the business case names some); PublicDigit builds its own because anonymity and verifiability are its differentiator (D-211 core) |
| Two-code anonymous flow, anonymous vote store | C | C | M | specific design (no `user_id` in votes) |
| Results publication, admin dashboard | P [EXT] | C (partly built) | L | — |
| Legacy membership and fee records | **P** [EXT] (association software) | C | M | widely available as products; here custom |
| Fee payment | **U** [EXT] (payment providers) | **manual** | H | a commodity not yet bought; administrators do it by hand |
| Newsletter delivery | **U** [EXT] | C (frozen) | H | — |
| Legacy committees, legacy geography | C | C (duplicated) | H (duplication) | three committee implementations and two geography implementations exist side by side |
| Authentication, sessions | U | P (framework) | H | — |
| Mail transport, database, hosting | U | U / NE | H / L | hosting not evidenced |

**As-is reading:**
- the live value is **N1 + N7 (elections)** and, partly, **N2**;
- its differentiating component (anonymous voting) is custom-built, which is consistent with D-211;
- its weakest points are commodity work done by hand (fee payments) and duplicated legacy models (committees, geography).

---

## 3. Map B: the envisioned landscape (D-211 classes as given)

```
Visibility
(user)  Adopting organisation & officers (A+F)                      Members (B)
  │      N3 legitimate acts · N4 start/bring members · N5 · N6       N7 · N8 · N9 · N10
  │         │                                                           │
  │  [Organisation entry]──[Admission / import]──[My membership]──[Newsletter R1]──[Forums]──[Challenge]
  │         │                 │                      │                │              │          │
  │  [Legitimacy & authority: rules, organs, offices, AuthorityCheck, DecisionLog]  (CORE)      │
  │         │                 │                      │                │              │   [Contestation]──[Adjudication] (CORE, DEF)
  │  [Membership ledger] (SUP)│              [Read contracts]  [Audience · editor · opt-out] (SUP)
  │         │                 │                      │                │              │
  │  [Organisation: units, belonging, contact profiles] (SUP)  [Deliberation] (SUP)  │
  │         │                                                                        │
  │  [Election lifecycle] (SUP, DEF)──[Anonymous voting] (CORE, DEF)                 │
  │         │                                                                        │
  │  [Identity: account, PersonRef, claims, bindings, R-1] (GEN)   [Audit & evidence] (platform capability)
  │         │                                                                        │
  │  [Platform: registry, routing, per-org DB, migration control, operator roles] (GEN)
  │         │                                                                        │
  │  [Reference Geography] (GEN)                                                     │
  ▼  [Mail delivery] (GEN, bought)──[PostgreSQL]──[Hosting]──[Payments, later] (U)
(infra)
        Genesis        Custom-built            Product               Commodity
```

### 3.1 Evolution and investment, Map B

**Investment proxy** = lines of PHP in the **new-model** folders, counted at HEAD [V]. It is a weak proxy: it ignores tests, design and decision effort.

| Component | D-211 | Market | Sourcing | Conf. | New-model size | Assessment [P] |
|---|---|---|---|---|---|---|
| **Legitimacy and authority** (Governance S3) | Core | **G / C** [EXT]: no known product evaluates competence deterministically from an organisation's own rules | C | L (market not researched) | ≈ 4,900 lines (`Governance/*/Organisational`) | **strategic investment priority**: the differentiator, and the smallest of the big four |
| Contestation and Adjudication | Core [DEF] | G | C | M | ≈ 6,000 (election-scoped only) | priority after the ARB items; nothing to buy |
| Anonymous voting | Core [DEF] | P [EXT] | C (legacy); new [DEF] | M | legacy only | differentiator; **live only on the legacy path** |
| Membership ledger | Supporting | **P** [EXT] | C | M | ≈ 9,500 (`Membership/*/Organisational`) | justified as custom **because** standing feeds legitimacy (D-211 note: "supporting ≠ low integrity"); **largest investment of all contexts** |
| Organisation (units, belonging, profiles) | Supporting | P [EXT] | C (not started) | M | ≈ 0 | keep thin; D-354 already cuts a minimal capability |
| Communication: audience and authority | Supporting | C | C | M | 0 | build: authority and audience are domain-specific |
| Communication: **delivery** | Generic | **U** | **buy** | H | — | **buy candidate**; already "mail delivery (bought)" in D-211 |
| Deliberation (forums) | Supporting | **U / P** [EXT] (forum software is commodity) | C (planned) | M | 0 | **investment-risk candidate for Round 3**: only standing-gated access and moderation authority are domain-specific; the forum mechanics themselves are commodity |
| Election lifecycle | Supporting [DEF] | P [EXT] | C | M | ≈ 4,500 (`Election`, partly legacy) | — |
| Identity (accounts, claims, bindings, R-1) | **Generic** | **U** for authentication; **C** for organisation-issued references and claims (D-113, D-225) | C | M | ≈ 2,100 (+ I-4 on a branch) | generic **in authentication**, custom **in privacy-preserving references**: Round 3 should test whether "Generic" still describes the reference and claim part |
| Platform (tenancy, routing, migrations, roles) | Generic | U (infrastructure), C (per-organisation routing) | C | M | ≈ 4,500 | proportionate |
| **Reference Geography** | **Generic** | **P / U** [EXT] (official gazetteers, statistical unit codes, open map data) | **C** | M | **≈ 9,100**, about the same as Governance S3 and the Membership ledger | **largest gap between class and investment**: a generic subdomain built to core-like size, with its own stewardship roles and approvals (D-267). Possible reasons (official provenance, versioned revisions) are domain-specific; **Round 3 must test them, not assume them** |
| Audit and evidence | platform capability (BDR-09) | P | C (per context) | L | spread | scope open (Q-BR5) |
| Payments | Generic [DEF] | U | **manual today** | H | — | buy when Finance is in scope |
| Mail, database, hosting | Generic | U | U / bought | H | — | — |

### 3.2 Dependencies anchored in needs (Map B)

| Need | Depends on (in order) | Still missing [V] |
|---|---|---|
| N4 get started | Platform registry → Identity binding (I-4) → founding authority (Governance) | I-4 acceptance and merge; the Owner (O-1); onboarding block (PG-1, G-27) |
| N3 legitimate acts | Governance S3-1a … S3-1d → S3-1e (Membership's authority answer) | S3-1e |
| N8 my membership | Identity R-1 → Membership ledger → read contracts (MEM-12) → screen | MEM-12; a way members enter the ledger (admission MEM-07 or import PBDIGIT-401) |
| N5 / N9 newsletter | editor office (S3-1d-2, done) → standing (ledger) → contact profile (Organisation, D-354) → delivery (bought) | the Communication context; the contact capability; counsel (D-353) for production |
| N6 forums | Organisation S4 (units, belonging) → standing → Deliberation | S4; Q-D1 … Q-D5 |
| N10 challenge | Governance competence answer → Contestation → Adjudication | ARB items (G-26b, U-1, U-6, ARB Q4, PBDIGIT-181) |
| N7 vote (new model) | Membership standing → Election lifecycle → Voting | [DEF] |

**Shared bottleneck nodes** (on three or more needs): **Identity R-1 (I-4)** and **"how members enter the ledger"** (admission or import). Both were seen in Round 1 (R1-2). The map confirms them.

---

## 4. Map C: transition overlay (as-is → envisioned)

**It describes what has to cross and where it could stall. It does not design a migration.**

### 4.1 What crosses, and what already exists for it

| Element | As-is (Map A) | Envisioned (Map B) | Bridge that exists [V] | Gap |
|---|---|---|---|---|
| **People and logins** | `users` rows | Identity Account and Person | **D-226 Q-G-2:** a legacy `users` row *is* the Account, and the Person is created lazily (transitional; not proof of one human per account) | account recovery (ID-08); social sign-in removal (ID-07) |
| **Membership** | legacy `members` | ledger | **cutover gate C-1 … C-10** (2026-10-09), incl. reverse projection (C-5) and rollback (C-8); historical import rules (D-341 … D-346) | gate written before one database per organisation (D-222); "no interim adapter" (D-160); import implementation (PBDIGIT-401) |
| **Elections and voting** | legacy, live | Election and Voting [DEF] | **C-9: Election-Only organisations are never cut over**; C-6: Election's eligibility predicate is settled first | **no new-model election exists; an organisation that runs elections and also wants the new membership has no stated path** beyond the C-5 reverse projection, whose fit with one database per organisation is unassessed |
| **Fees** | manual, legacy | Finance [DEF]; fee rules in Governance (D-220) | C-2 classifies fee columns as Finance-owned | Finance not designed beyond its narrow scope |
| **Committees** | three legacy implementations | Governance organs and offices (S3) | none found | mapping of legacy committees to organs; ownership of `Membership/Domain/Committee` |
| **Geography** | legacy `Geography` | Reference Geography + Organisation units | none found | whether legacy regions map to reference units or to organisation units (D-80: they are different things) |
| **Newsletter** | legacy, frozen | Communication R1 | freeze (D-310, D-312) | the new context |
| **Positioning** | business case: diaspora voting platform | D-100, MEMORY: digitalisation platform with voting as an option | none | the external story and the product do not yet agree |

### 4.2 Candidate transition streams (research only)

- **T-1, new organisations on the new model:** no migration (D-160). Blocked by VS-1 (I-4, O-1, onboarding) and VS-2 / VS-4. **The cheapest first stream**, but it produces no value for existing customers.
- **T-2, existing membership-only organisations:** the cutover gate applies; needs its fit with D-222 re-checked and the import built.
- **T-3, existing election-running organisations:** **the hardest.** C-9 keeps them on the legacy path. The new model offers them nothing until Election and Voting exist, or until the Principal states how the two coexist. **This is where the strategic risk of Round 1 (R1-4) sits.**
- **T-4, consolidation of legacy duplicates** (committees, geography, election namespaces): not a customer stream, but cognitive load (Round 7).

### 4.3 Flow constraints identified (no sequence change proposed)

| # | Constraint | Where | Kind | Evidence |
|---|---|---|---|---|
| **FC-1** | Every new-model value stream waits on **I-4**, now implemented and tested on a branch, awaiting review, acceptance and merge | VS-1, VS-4, N4, N8 | review / acceptance throughput | HEAD `9f23e6662` (ID-05 TESTED_AWAITING_REVIEW) |
| **FC-2** | **How members enter the ledger** waits on business decisions (admission A-1, B-1, B-2, C-2, A-3 / Q-207; import policies) | VS-2, VS-3, VS-4, N8, N9 | **decision throughput** | DEVELOPMENT-STATUS §D |
| **FC-3** | Production sending of any newsletter waits on **counsel** (external) | VS-5 | external dependency | D-353 |
| **FC-4** | **Production of anything** waits on O-1, the signed baseline (D-288), restore drills (PBDIGIT-351), monitoring (QA-09) | all | operational readiness | DEVELOPMENT-STATUS §E Milestone 2 |
| **FC-5** | Existing election-running customers have **no stream to the new model** | T-3 | strategic, unowned | §4.1 |
| **FC-6** | Investment in two Generic subdomains (Reference Geography; part of Identity) is of core-like size, while the core Governance S3 is the smallest of the four large new-model contexts | Map B | allocation question, for Round 3 | §3.1 |

**[BOOK] reading:** improving a component that is not the constraint does not improve the whole. On the evidence, the constraints are **FC-1** (review), **FC-2** (decisions), **FC-4** (operations) and **FC-5** (strategy). None of them is more code in the core.

---

## 5. Strategic investment and buy candidates (without changing D-211)

| Category | Components | Rationale |
|---|---|---|
| **Invest (differentiator)** | legitimacy and authority (Governance S3-1e onwards); later Contestation / Adjudication; anonymous voting in the new model | D-211 core; no market product found [EXT, L] |
| **Build thin (supporting, domain-coupled)** | membership read contracts and admission; Organisation contact capability (D-354); newsletter audience and authority | each is needed by a value stream; keep to what the stream needs |
| **Buy or reuse (commodity)** | mail delivery (already decided); payments (when Finance comes); hosting, backup and monitoring tooling; possibly forum mechanics behind a standing-gated authority layer (Round 3) | commodity market [EXT]; buying reduces cognitive load |
| **Test before investing more** | Reference Geography beyond what an organisation needs; Identity's custom reference layer | generic class with custom-sized investment (FC-6) |

**None of these changes D-211, D-214 or D-351.**

---

## 6. Assumptions and unvalidated evidence

| # | Assumption | Status | How to validate |
|---|---|---|---|
| AS-1 | organisations want membership, newsletter and forum first (D-146, the minimum package) | **decided by the Principal; Unvalidated with customers** | stakeholder conversations (§7) |
| AS-2 | existing customers value elections most | Inferred from the business case and the live product | conversations; usage data, if any |
| AS-3 | no product evaluates organisational competence from the organisation's own rules | [EXT], Low | short market scan (not done) |
| AS-4 | forum and geography mechanics are commodity | [EXT], Medium | Round 3 |
| AS-5 | the business-case claims (pricing, mobile, GDPR) | [R], unverified | out of scope |

---

## 7. Stakeholder conversation guide (for the Principal; not conducted)

For two or three organisations with real membership, governance and election experience. About 45 minutes each. **Opinions are evidence of need, never decisions; they do not reopen accepted decisions.**

1. How do you admit members today, who approves it, and how would you prove that authority later?
2. How do you keep track of active, suspended and former members? What goes wrong?
3. How do you run elections today? What would make you trust, or distrust, an online election?
4. How do you communicate with members, and who is allowed to send in the organisation's name?
5. What happens when your statutes change? How do you know which version applied to an old decision?
6. How are disputes or challenges handled, and by whom?
7. **Adoption:** what would you need to move to a new system, and what must keep running during the move (especially elections)?
8. What is your single biggest operational problem?

Record per conversation: the organisation type (party, association, union), its size, the answers, **the needs confirmed or contradicted (AS-1 … AS-4)**, and nothing personal beyond what the person agrees to.

---

## 8. Findings summary (Round 2)

| # | Finding | Class |
|---|---|---|
| **R2-1** | The as-is product is an **online-voting product**, and its own business case still positions it that way. The envisioned product is a governance platform whose minimum package (D-146) **excludes** elections. The two maps have different anchors' needs at their centre | Established (facts); Inferred (gap) |
| **R2-2** | A membership cutover bridge **exists** (C-1 … C-10) but predates D-222 and D-160's no-adapter rule. **Existing election-running customers have no stream** (FC-5, T-3) | Established |
| **R2-3** | The current constraints are **review, decisions, operations and strategy** (FC-1 … FC-5), not core code | Inferred |
| **R2-4** | Investment does not follow D-211 in two places: **Reference Geography** (generic, ≈ the size of core Governance S3) and part of **Identity** (FC-6). This is an allocation question for Round 3, not a reclassification | Established (sizes); Inferred (meaning) |
| **R2-5** | Several commodity capabilities are done by hand or not yet bought (fee payments, hosting, monitoring evidence) | Established (payments); NE (hosting) |
| **R2-6** | Legacy duplicates (three committee implementations, two geography, two election namespaces) add cognitive load and transition work | Established |
| **R2-7** | Round 1 overstated the absence of a transition design (§0, item 1) | Established (self-correction) |

---

## 9. Questions for the Principal (only those that shape Round 3)

1. **T-3, existing election-running customers:** is it acceptable, for now, that they stay on the legacy path (C-9) until Election and Voting exist in the new model? Or should Round 3 treat "an election-running customer can use the new membership" as a required stream? *Recommendation [P]:* treat it as required in the analysis only. It is where the existing revenue is, and it needs your explicit position before any design. **No design or decision is requested now.**
2. **Business case:** should the business case's voting-platform positioning be marked as superseded by your 2026-11-16 positioning? *Recommendation [P]:* yes, as a note only, by its owner. It is not a Session C file.
3. **Calendar:** which "calendar capability" did the architect's review mean (§0 item 4)?

---

## 10. Cost, scope and what was not done

- **Cost:** documentation only; one session.
- **Not done:**
  - no market research (all [EXT] marks are unverified);
  - no stakeholder conversation;
  - the cutover gate was read only at its summary table, and its fit with D-222 is **not assessed**;
  - no code changed, no test run;
  - I-4 was not touched.
- **No decision, no backlog item, no change** to D-146, D-160, D-211, D-214, D-222, D-266, D-351 or any other record.
- Developer guide and administrator instructions: **not applicable** (no implementation).

## Traceability
D-80, D-100, D-113, D-146, D-147, D-160, D-164, D-211, D-214, D-220, D-222, D-225, D-226, D-266, D-267, D-288, D-310, D-312, D-341 … D-346, D-351 … D-354, D-362 … D-364 · Round 1 (`fa4892033`) · cutover gate `2026-10-09-membership-pbdigit264-plan-ratification-pack-and-cutover-gate.md` §4 · `docs/publicdigit/business_case/` · `app/Contracts/PaymentGateway.php` · `composer.json` · DEVELOPMENT-STATUS §C, §D, §E.
