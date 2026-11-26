# Architecture for Flow review, Round 1: purpose and user value (Session C)

| | |
|---|---|
| **Date** | 2026-11-26 |
| **Commission** | Principal architect's proposal "Review PublicDigit through Architecture for Flow", Round 1 (purpose and user value), accepted by the Principal's standing instruction "I accept the recommendations written previously" |
| **Kind** | Architecture review, research maturity. **It decides nothing, reopens no decision, creates no backlog item and authorises nothing.** |
| **Reviewer** | Claude (Opus 5.5), Session C. Partly a **self-review**: it reuses Session C's stakeholder review of 2026-11-22. |
| **Repository** | branch `election-flow-updated`, HEAD `05e1de3cf` (D-363, D-364: I-4 under way in Session A; not touched here) |
| **Labels** | [V] verified in the repository (path or decision) · [R] reported by another record, not verified here · [I] inferred · [P] proposed · **[BOOK]** a principle of Susanne Kaiser's *Architecture for Flow* **as summarised by the Principal's architect**; the book itself is not in the repository, so no chapter reference is verified here |
| **Knowledge classes** | **Established** (accepted decision) · **Inferred** (analysis) · **Unvalidated** (needs real stakeholders) |

---

## 0. Disagreements and corrections (written first)

I agree with the review's purpose and with starting from user value. These six points in the proposal need correcting before Round 2 is built on them.

1. **Subdomains are already classified, by D-211.** The proposal offers a "provisional classification" as a hypothesis. The ratified baseline already classifies them (`publicdigit-strategic-ddd-baseline.md` §2, D-211, D-214) [V]:
   - **Core:** Governance; Voting [DEF]; Contestation and Adjudication [DEF].
   - **Supporting:** Membership, Organisation, Election lifecycle [DEF], Deliberation, Communication.
   - **Generic:** Identity, Platform, Reference Geography, mail delivery (bought).

   The proposal differs on four points:
   - it rates Geography "core / potentially core", where D-211 has Generic;
   - it rates Audit "potentially core", where BDR-09 makes Audit a platform capability, not a context;
   - it puts Membership on the supporting/core boundary, where D-211 has Supporting;
   - it rates Identity supporting/generic, where D-211 has Generic.

   **Round 3 should therefore test D-211 against evidence.** A different classification is a request to reopen D-211, which only the Principal can make.
2. **The delivery order quoted is out of date.** The proposal lists "Identity, Membership, Governance, Organisation, Newsletter, Geography, Forum". The accepted order is D-266, **amended by D-351 (2026-11-23)** [V]:
   1. Governance S3-1d ∥ Identity I-4;
   2. S3-1e and Membership completion;
   3. **Newsletter Release 1**;
   4. Organisation S4;
   5. Newsletter Release 2;
   6. Membership Forum.

   Geography production readiness runs in parallel.

   **D-351 already moved toward value streams.** Newsletter Release 1 now comes before Organisation S4, and D-354 adds a thin Organisation contact capability before S4 to make that possible.
3. **Elections are today's live value, not a later expansion.** The proposed value chain puts elections under "expand governance". That matches the new architecture's release plan, where Election and Voting are [DEF] (baseline §6). It misses the as-is situation:
   - **the only production user value PublicDigit delivers today is the legacy online-voting product** and the legacy membership and fee flows (CLAUDE.md; DEVELOPMENT-STATUS §C "legacy fees live");
   - the legacy newsletter's sending is frozen (D-310, D-312).

   **A Wardley map must show both landscapes**, as-is and envisioned. Moving existing customers across, which D-160 calls a later cutover, is itself a value stream.
4. **Geography is not jurisdiction.** Reference Geography "supports organisations; it does not define them" (D-80, D-147; DEVELOPMENT-STATUS §A wording note) [V]. **Jurisdiction and competence belong to Governance.** Rating "geography and jurisdiction" as one core capability merges two contexts' facts.
5. **I-4 as a flow-enabling capability: agreed, with one precision.** Without I-4, Platform answers "not bound" to everyone (`NoIdentityBindingsYet`, `PlatformServiceProvider.php:97` [V]). So **no registry organisation can be entered over HTTP at all**, and R-1 is missing for every organisation-side act. This is the strongest flow argument in the proposal.
6. **Book principles are reported, not verified.** Every statement attributed to the book is labelled [BOOK]. Findings in this review rest on repository evidence, not on the book.

---

## 1. Purpose (Established)

**What PublicDigit is:** "a digitalisation platform for organisations and political parties, with online voting as one option" (Principal, 2026-11-16; MEMORY; D-100) [V]. **It is not a voting platform, and not a geography-based governance platform** (D-80, D-147).

**The business problem it solves** (baseline §1, D-211) [V]:
- a self-governing, membership-based organisation (political party, association, union, federation) must run its people, structure, membership, decisions and member communication **under its own written rules**;
- it must be able to **prove later** who was authorised, under which rule, on what evidence, and when that became known.

**Its three differentiators (D-211)** [V]:
1. legitimacy under the organisation's own rules (no authority by default, D-1a, D-167);
2. trustworthy anonymous voting [DEF];
3. independent correction of decisions (Contestation, Adjudication) [DEF].

**Purpose statement for this review [P]:** *an organisation can act, admit, communicate and decide legitimately under its own rules, and prove it afterwards, without the platform ever holding authority over it.*

---

## 2. Users and their needs

**Evidence caveat:** no stakeholder research exists (stakeholder review Part X, "S-4") [V]. Every need below is anchored in an accepted decision (Established) or inferred from one (Inferred). **None is validated with a real organisation (Unvalidated).** The personas are those already used in the 2026-11-22 reviews; none is invented here, except row F, which is marked.

| # | User | Needs (jobs to be done) | Outcome they value | Basis | Class |
|---|---|---|---|---|---|
| **A** | **The organisation's competent bodies and officers** (executive, registrar, newsletter editor, election committee, review body) | record its structure, offices and decisions; admit and manage members; send authorised communication; run elections; be able to prove legitimacy later | "what we decided is valid under our statutes and provable" | D-1a, D-157, D-167, D-58, D-352, D-23 | Established |
| **B** | **Members**, across their lifecycle (applicant, member in good standing, suspended, lapsed, former), incl. **people the organisation recorded who have never registered** (D-113) | apply and be admitted; see their own standing; act as themselves (resign, post, opt out); receive authorised newsletters; vote; challenge a decision | "I know where I stand, and nobody can act in my name or exclude me arbitrarily" | D-113, D-194, D-151, D-212, PG-1 … PG-4, G-30 … G-34 | Established (needs); Unvalidated (priorities) |
| **C** | **Service-provider roles** (Owner, Administrator, PublicDigit Governance Engineer, Geography steward) | onboard organisations; operate, monitor, restore; steward the official map; **never** decide for an organisation | "the platform runs, and staff cannot overreach" | D-166, D-311, D-313 … D-326, D-267 | Established |
| **D** | **Voters in elections** (today on the legacy path) | vote anonymously and verifiably | "my vote counts and cannot be linked to me" | CLAUDE.md (live product); D-211 differentiator 2 | Established (live); new model [DEF] |
| **E** | **Independent reviewers** (tribunals, arbitration panels) | receive challenges they are competent for; issue determinations | "cases reach us only when we are competent, with complete facts" | D-212, PG-3, G-30 … G-34 | Established (policy); not built |
| **F** | **The buying organisation** (whoever decides to adopt PublicDigit) *[I, not in any record as a persona]* | get started quickly; bring existing members and structure; keep running elections during the transition | "we can switch without disrupting our members" | inferred from D-160 (cutover), PG-14, P-14, import D-341 … D-346 | **Unvalidated** |

**External constraints, not users:** counsel and data-protection law (newsletter legal basis U-3, D-353; retention and erasure L-3, L-4); party law (e.g. arbitration bodies, external knowledge, not verified here).

---

## 3. Value chains: envisioned and as-is

### 3.1 Envisioned chain (new architecture) [P, built on accepted decisions]

```
User need: the organisation functions and governs legitimately under its own rules
  │
  ├─ 1 Organisation exists and can be entered ─── Platform (registry, onboarding), Identity (account, binding: I-4)
  ├─ 2 Legitimate authority is established ────── Governance (rules, organs, offices, AuthorityCheck)
  ├─ 3 Members join ───────────────────────────── Membership (application, admission) ← Governance authority
  │                                                 or import of existing members (D-341 … D-346)
  ├─ 4 Members are maintained and can see it ──── Membership (ledger, S2) + read contracts (MEM-12) + Identity R-1
  ├─ 5 Authorised communication ───────────────── Communication (Newsletter R1) ← editor office (S3-1d-2),
  │                                                 audience (standing), contact address (Organisation, D-354)
  ├─ 6 Structure and participation ────────────── Organisation S4 (units, belonging), Deliberation (forums)
  ├─ 7 Decisions can be corrected ─────────────── Contestation, Adjudication [DEF]
  └─ 8 Elections and votes ────────────────────── Election, Voting [DEF]
Underneath: Reference Geography (shared map, generic), mail delivery (bought), audit (platform capability)
```

This chain is a review instrument, not an approved business model.

### 3.2 As-is chain (what users actually get today) [V]

| Value | Path | State |
|---|---|---|
| Online elections and anonymous voting | **legacy** (`users`, legacy organisation tables, demo and live modes) | **live in production** |
| Legacy membership and fees | legacy | live ("legacy fees live", DEVELOPMENT-STATUS §C) |
| Legacy newsletter | legacy | **sending frozen** (D-310, D-312) |
| Reference Geography explorer | **new** (`routes/reference-geography.php`, read-only, signed-in) | the **only** new-architecture capability a user can reach; production: no (P-1, P-3 open) |
| Everything else in the new architecture (Identity bindings, Membership ledger, Governance S3, Platform registry entry) | new | **no route reaches it** (no route or controller references the Membership organisational ledger; Platform entry answers "not bound" to everyone); **production: no** for every context (DEVELOPMENT-STATUS §C) |

**D-160:** the two paths never share an organisation [V]. Legacy-store organisations move across only "after cutover", which is not yet designed (baseline §6, "Later").

---

## 4. Candidate value streams (input for Rounds 5 and 8)

These are the complete user outcomes the architecture should be judged against. In the last column, "first blocker" means the earliest missing item on that stream's path, by evidence.

| # | Value stream (user outcome) | Users | Contexts touched | What exists [V] | First blocker |
|---|---|---|---|---|---|
| **VS-1** | **An organisation can begin**: registered, onboarded, an officer signs in and enters it | F, A, C | Platform, Identity, Governance (founding) | registry and routing accepted (D-235); I-3 bindings (D-327) | **I-4** (under way, D-364); the Owner (O-1); founding application / onboarding block (PG-1, G-27, PBDIGIT-345 / PL-08) |
| **VS-2** | **An organisation can admit a member** | A, B | Membership, Governance, Identity | ledger S2 (D-287); AuthorityCheck S3-1d (D-359, D-362) | **the admission journey is not designed (MEM-07, PBDIGIT-402)**; S3-1e authority answer |
| **VS-3** | **An organisation can bring its existing members** | F, A | Membership, Organisation, Identity | import rules decided (D-341 … D-346) | import implementation (PBDIGIT-401); open import policies; P-14 (who records the ward tree) |
| **VS-4** | **A member can see and act on their own membership** | B | Membership, Identity | ledger | **read contracts and screens (MEM-12)**; I-4 R-1 |
| **VS-5** | **An organisation can communicate with its members** (Newsletter R1) | A, B | Communication, Governance, Membership, Organisation | editor AuthorityCheck (S3-1d-2, D-362); legacy sending frozen | Communication context not built; Organisation contact capability before S4 (D-354); **production sending: counsel (D-353)** |
| **VS-6** | **An organisation can structure itself and discuss** (units, belonging, forums) | A, B | Organisation, Deliberation, Governance | design accepted | S4 not started; forum widening questions Q-D1 … Q-D5, N-1, N-2 |
| **VS-7** | **A member can challenge a decision** | B, E | Contestation, Adjudication, Governance | election challenge path only | ARB items (G-26b, U-1, U-6, ARB Q4, PBDIGIT-181) |
| **VS-8** | **An existing (legacy) customer moves to the new model without losing its elections** *[I]* | F, D | all, plus legacy | nothing designed | **no recorded stream at all**: cutover (D-160), PG-14 |
| **VS-9** | **An organisation can run an election in the new model** | A, D | Election, Voting, Membership | legacy only | [DEF] (baseline §6) |

---

## 5. Round 1 findings

| # | Finding | Evidence | Class | Why it matters for flow |
|---|---|---|---|---|
| **R1-1** | **The new architecture has accepted work but no user-reachable value yet.** Many slices are accepted for development and test (S2, S3-1a … S3-1d-2, I-1 … I-3, Platform routing), yet only the read-only Geography explorer is reachable, and nothing is in production | §3.2 | Established | [BOOK] value counts when it reaches users. Accepted but unreachable work is inventory: it ages, and its assumptions go untested by users |
| **R1-2** | **The shortest path to a first user-visible outcome is VS-1 followed by VS-4.** An officer enters an organisation; a member sees their own standing. Both meet at **I-4**, and then at **how members get into the ledger** (VS-2 admission or VS-3 import). **Both of those wait on business decisions, not on architecture** | §4; DEVELOPMENT-STATUS §D (Membership: admission journey open, A-1, B-1, B-2, C-2, A-3 / Q-207) | Inferred | the constraint on flow after I-4 is **decision throughput**, not code |
| **R1-3** | **D-351 and D-354 already apply value-stream thinking.** Newsletter Release 1 was moved before Organisation S4, and a thin Organisation capability is cut out before S4 to serve it. The proposal's critique ("sequenced by context") is **partly already addressed** | D-351, D-354 | Established | Round 8 should evaluate D-351, not D-266 |
| **R1-4** | **Live value and envisioned value sit on two separate paths with no bridge.** Voting is a D-211 core differentiator and today's live product, yet in the new model it is [DEF], and the cutover of legacy customers (VS-8) has no design, owner or position in D-351 | baseline §2, §6; D-160; CLAUDE.md | Established (facts); Inferred (risk) | two products evolve in parallel, and the existing customers' path to the new value is undefined |
| **R1-5** | **The buying organisation (F) is not a recorded persona,** although onboarding, import and cutover all serve it | §2 | Inferred | a Wardley map anchored only on members and officers would omit the adoption need |
| **R1-6** | **No user need is validated with a real organisation.** The design rests on decisions, statutes and analysis | stakeholder review Part X (S-4) | Established (gap) | [BOOK] mapping starts from users and their needs; the map's anchors will be hypotheses until validated |
| **R1-7** | **Signs of high cognitive load, to be measured in Round 7:** 364 decisions recorded (register "Next free: D-365"); 257 backlog items (165 open); several concurrent AI sessions and worktrees | register; DEVELOPMENT-STATUS §0; `git worktree list` | Established (counts) | for a solo developer and product owner, decision volume may be the binding constraint (links to R1-2) |

**Strengths confirmed:**
- the purpose is explicit and differentiating (D-211);
- the legitimacy model (D-167, D-291) is implemented and accepted for development and test;
- ownership boundaries are explicit and guarded (architecture ratchet, PBDIGIT-348);
- recent ordering decisions (D-351, D-354) are already outcome-driven.

---

## 6. Inputs prepared for Round 2 (Wardley map)

**Anchors (users):** A, B, F (and D for the as-is map).

**Components to place**, each with its D-211 class (given, not re-judged here). Evolution stages are left for Round 2.

| Component | Serves | D-211 class |
|---|---|---|
| legitimacy and authority (rules, organs, offices, AuthorityCheck, DecisionLog) | VS-1 … VS-7 | Core (Governance) |
| anonymous voting | VS-9, as-is | Core [DEF] |
| decision correction | VS-7 | Core [DEF] |
| membership ledger, admission, import, read contracts | VS-2 … VS-4 | Supporting |
| units, belonging, contact profiles | VS-5, VS-6 | Supporting (Organisation) |
| newsletter (series, audience, delivery records) | VS-5 | Supporting (Communication) |
| forums and moderation | VS-6 | Supporting (Deliberation) |
| election lifecycle | VS-9 | Supporting [DEF] |
| account, login, binding (I-4) | VS-1, VS-4 | Generic (Identity) |
| tenancy, routing, migrations, operator roles | VS-1 | Generic (Platform) |
| official map | VS-6 (later) | Generic (Reference Geography) |
| mail delivery | VS-5 | Generic (bought) |
| audit and evidence | all | platform capability (BDR-09; scope Q-BR5 open) |
| legacy voting, membership, fees | as-is, VS-8 | not classified (legacy path) |

---

## 7. Questions for the Principal (only those that shape Round 2)

1. **Anchor user:** should the map be anchored on the **organisation (its officers and its adoption decision, A + F)**, with members (B) as a second anchor? *Recommendation [P]: yes, both*, because adoption (VS-1, VS-3, VS-8) is where the product is won or lost.
2. **As-is map:** should the legacy voting product be mapped as the as-is landscape, with the cutover (VS-8) as an explicit stream? *Recommendation [P]: yes.* Without it, the map shows only an envisioned system with no users.
3. **Stakeholder evidence:** is there any real organisation (a party or association) whose statutes, current tools or pain points we may use as evidence, even informally? *Recommendation [P]: two or three short conversations before Round 3.* Cost: your time; benefit: the core/supporting judgement stops resting on analysis alone.

None of these blocks I-4, S3-1e or Newsletter Release 1.

---

## 8. Cost of this round and what was not done

- **Cost:** documentation only; about one session.
- **Not done:** no Wardley map (Round 2); no code inspected beyond routes and the entry adapter; no test run; no stakeholder contacted.
- **No decision, no backlog item, no change to D-211, D-214, D-266, D-351 or any other record.** Developer guide and administrator instructions: **not applicable** (no implementation).

## Traceability
D-1a, D-23, D-58, D-80, D-100, D-113, D-147, D-157, D-160, D-164, D-166, D-167, D-194, D-211, D-212, D-214, D-266, D-267, D-287, D-291, D-310, D-311, D-312, D-341 … D-346, D-351 … D-354, D-359, D-362 … D-364 · baseline v1.1 §1, §2, §6 · DEVELOPMENT-STATUS §A, §C, §D, §E · stakeholder review 2026-11-22 Part I, Part X · `routes/reference-geography.php` · `app/Contexts/Platform/Infrastructure/Providers/PlatformServiceProvider.php:97`.
