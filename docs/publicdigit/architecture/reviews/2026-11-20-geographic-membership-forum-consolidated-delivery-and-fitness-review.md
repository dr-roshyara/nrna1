# Geographic Membership Forum: consolidated product delivery and architecture fitness review (A–H)

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | read-only consolidated review. It folds three earlier documents into the one A–H report the Principal's commission asked for. **No code, test, plan, backlog, guide, session log, decision or status record was changed.** |
| **Commission** | "Additional Mandatory Review: Strategic DDD, Context Map and Architecture Fitness" (2026-11-20), and the two reviewer prompts of the Principal's later analyses (independent review of the ARB brief; consolidated A–H review) |
| **Raw material** | (1) review `…/2026-11-20-geographic-membership-forum-delivery-and-architecture-fitness-review.md` ("the review"); (2) blueprint `docs/publicdigit/proposals/2026-11-20-forum-delivery-story-and-architecture-direction.md` ("the blueprint", PROPOSED, uncommitted); (3) `…/2026-11-20-forum-arb-and-principal-decision-package.md` ("the ARB brief") |
| **Repository** | branch `election-flow-updated`, HEAD `b7ec8640b`; Session A's uncommitted S3-1c F-01 work present, untouched |
| **Author** | Claude (Opus 5.5): **the same author, and the same session, as the three documents reviewed.** This is **not an independent review** (§0 Z-3). |
| **Tests and runtime** | **no test suite was run; no runtime was probed; the frontend was not examined.** "Implemented" means code exists [V]; test results are [R] from the cited records. |
| **Labels** | [V] verified in the repository this session (path:line) · [R] reported by a record · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision |

**Plain-language glossary (used throughout).**
- **τ (tau):** the single moment, "as known at", that one operation uses for every fact it combines.
- **C1 / C2:** Membership's two published answers to Organisation. C1 sends news of a change; C2 answers "what did we know about these memberships at τ?".
- **K-4:** Organisation's answer to the Forum and the Newsletter: "who belongs to this unit (and their standing) at τ".
- **K-5:** Governance's "may this person do this act?".
- **K-7:** Governance's "what is the participation rule (who may post or receive)?".
- **K-8:** Identity's "who is signed in, as this organisation's person?".
- **T-1:** Governance's "is any moderator covering this forum?".
- **T-2:** Organisation's "which non-members (workers, guests) belong here?".
- **T-4:** Organisation's "which contact address to use for this delivery".
- **AF-nn:** a finding number. **D-nnn:** an accepted decision in the decision record.

---

## 0. Disagreements and corrections (written first)

| # | Point | Position and evidence | What I did |
|---|---|---|---|
| **Z-1** | Two reviewer prompts were supplied: an independent review of the ARB brief (own file) and a consolidated A–H review (own file, "do not produce three documents"). | The second is the later and wider commission and forbids splitting. | **One report.** The first prompt's required content (Y-1 … Y-5, option (e), AF-12, guard mechanism, readiness, residual risks, process) is §I below. |
| **Z-2** | The analysis says "the build is roughly one-third done". | No measure in the repository supports a fraction; the prompt forbids estimates. | Not used. §G gives per-dimension verdicts instead. |
| **Z-3** | The prompt casts me as "Independent Architecture Fitness Assessor". | I wrote the review, the blueprint and the ARB brief, **in this same session**. That is weaker than QA-11's "same model family". | **Mitigation:** every load-bearing claim was re-checked in code or the record this session (and two of my own errors were found: BC-1 and BC-2, §F). **Not a substitute:** a fresh reviewer (a new subagent without this context, as the repository did for S3-1b and S3-1c, or a human) is required before any of this is accepted, and before Forum milestone F1 is closed. |
| **Z-4** | Commit. Both prompts: "leave uncommitted unless the covering instruction explicitly says to commit reviews". The second prompt's compliance list also says "(it should not)". | The covering instruction for this session says "commit at end of each step". Your earlier analysis recorded the ARB brief's commit under that instruction as compliant. | **This report is committed**, with nothing else. The blueprint stays uncommitted (its own commission). If you read "(it should not)" as binding, the commit is a single docs-only commit you can drop. **I will not amend, reset or revert anything myself.** |
| **Z-5** | The analysis: "three boundary corrections must happen before the next plans are drafted (AF-11, AF-12, AF-05)". | AF-11 must precede the **S3-1d** plan; AF-12 the **S4** plan; AF-05 (PBDIGIT-398) needs only to be **the first RED test of S4** (its rules are already specified, blueprint §8.3). | Sequenced accordingly in §H. |
| **Z-6** | The analysis classifies AF-11 and AF-12 together as "contracts wrong". | **AF-11** concerns existing code (an unvalidated opaque `forumRef`): a boundary defect (outcome 2). **AF-12** is an event the accepted design names but never specifies: a gap in the accepted architecture (outcome 3). | Classified separately (§J). |

---

## 1. Answers in one page

**Q1, product delivery: can we deliver the Geographic Membership Forum today? No.**
- Of the six handovers in the member journey, only "is this person a member, in good standing?" is fully built.
- "Who is signed in?" is half built.
- "Which unit?", "may read", "may post" and "is it moderated?" are not built.
- **"How does anyone enter the register?" has no route at all, so a Forum built today would have no members.**

**Q2, architecture fitness.**
- **The design is fit:** each department owns the right facts, and the rule "the Forum and Newsletter never decide membership or authority" is accepted and, for the new membership ledger, enforced by a test.
- **Where code exists in the new model, it follows the design.** Every dependency that breaks the map is in **legacy** code, frozen and held by a ratchet test.
- **Three real boundary issues remain**, all before the first consumer exists: AF-05 (a guard is too strict for Organisation and too loose for the future Forum), AF-11 (forum identity) and AF-12 (unit events).

**Outcome (your three-way rule):** overwhelmingly **"architecture correct, implementation incomplete: finish, don't redesign"**, plus two boundary corrections and two genuine specification gaps for you or the ARB (§J). **No accepted decision needs reopening.**

---

## A. Strategic DDD assessment

| Context | Accepted responsibility | Code respects it? | Finding | Kind |
|---|---|---|---|---|
| **Identity** | the person, organisation PersonRef, claims; never membership or authority (XD-3a, D-200) | yes, new model (guards `IdentityG0ArchitectureTest`, `IdentityBindingSingleWriterTest`) [R] | **"who is signed in, as this organisation's person" (R-1, I-4) is not built**: plan `docs/plans/20261118-2036-…` "PROPOSED, awaiting Principal approval" [V] | implementation incomplete |
| **Membership** | the membership lifecycle and standing (D-163, D-177, D-287) | yes: C2 returns coverage, in force and suspended intervals (`CoverageKnownAt.php:98-99`) [V] | **no entry route:** `AdmitMemberHandler` admits only by decision, with a required term (`AdmitMemberHandler.php:49-62`) [V], and nothing reaches it from a route [R]; **no import handler exists** ("attested history … never comes through this command", :51) [V] | implementation incomplete + **[PD] P-1** |
| **Reference Geography** | official geography, not organisation units (D-80, D-93) | yes; its published types are listed (`published-language.json`) [V] | **not on release 1's Forum path** (D-147) [V] | conforms |
| **Organisation** | units, hierarchy, belonging, placement; K-4, T-2, T-4 | **not built**: one file `Application/Published/RootUnitIdentity.php` [V] | AF-01 | implementation incomplete |
| **Governance** | organs, offices (incl. moderator, editor), tenures, decisions; authority; no authority by default (D-157, D-167, D-291) | yes, new model: no Membership import under `…/Organisational` [V]; moderator and editor office kinds (`PositionKind.php`) [V] | **K-5, T-1, K-7 not built**; S3-1c correction (D-337) uncommitted, re-review pending [R] | implementation incomplete |
| **Deliberation (Forum)** | forums, posts, moderation state, consuming K-4, K-5, K-7, T-1 | nothing built; **no legacy forum to unlearn** [V] | AF-11, AF-12 must be specified first | — |
| **Communication (Newsletter)** | series, issues, dispatch, per-series opt-out, provider boundary | new: not built; legacy frozen (D-310, D-312) [R] | the legacy one contradicts the design (§D, check 3 and 6) | legacy, frozen |
| **Platform / Tenancy** | routing, isolation (D-193, D-222, D-235) | yes [R] | production baseline unsigned (D-288) [R] | — |
| **Finance** | financial facts; fee rules are Governance's (D-220) | not built | not on the Forum path; one legacy leak (legacy newsletter's fee-overdue audience) [V] | legacy |

**No new bounded context is proposed.** No concept is duplicated in the new model; duplicates exist only in legacy (legacy Geography vs Reference Geography; legacy committee code in Membership vs Governance), all recorded (deviation inventory R-6; D-144) [R].

---

## B. Context Map assessment

Patterns named only where the accepted record names them (Strategic DDD Baseline v1.1 §5, D-214 [V]).

| # | Upstream → downstream | Business purpose | Published Language | Fact owner | Direction correct? | Implemented | Evidence | Risk if bypassed or failing |
|---|---|---|---|---|---|---|---|---|
| 1 | Identity → all | know the actor | K-8 `PersonRef` via R-1 (**conformist**) | Identity | yes | **partly** (I-1 … I-3; no R-1) | plan I-4 §2 [V] | guessing identity (e-mail) → wrong person acts |
| 2 | Platform → all | which organisation's database | routing (**open host**) | Platform | yes | yes | D-235 [R] | cross-organisation leak |
| 3 | Membership → Organisation | standing | C2 query + C1 events (**published language**) | Membership | yes | producer yes; **no consumer** | `CoverageKnownAt.php`; no reference outside Membership (grep) [V] | a downstream deciding "member" itself |
| 4 | Membership → Organisation | admission names a unit | admission-act message (D-210 §6) | Membership (act); Organisation (belonging) | yes | **no; schema unwritten (G-1, G-2)** | Revision 1.3 §20.0.1 [V] | members never placed; root default holds |
| 5 | Reference Geography → Organisation | official labels | `resolve(ref, p)` (**published language**) | Reference Geography | yes | producer yes; consumer later | D-147 [V] | — (release 1 unaffected) |
| 6 | Organisation → Governance | which units exist | `UnitsAsAt` (**customer–supplier**, consumer-declared port) | Organisation | yes | **interim, root only**; flat set, no hierarchy | `UnitsAsAt.php`, `ActiveUnits::asAt(…, UnitRef ...)` [V] | committees on non-existent units |
| 7 | Organisation → Deliberation, Communication | who belongs, with standing | K-4 (**customer–supplier**) | belonging: Organisation; standing: Membership | yes | **no** | — | the whole Forum and audience |
| 8 | Organisation → Deliberation, Communication | non-member capacities | T-2 (customer–supplier) | Organisation | yes | no | — | guests or workers wrongly read or receive |
| 9 | Organisation → Communication | contact address | T-4 (customer–supplier) | the organisation's person record (D-101) | yes | no | — | login address misused |
| 10 | Organisation → Deliberation, Communication | units begin and end | **none specified** (AF-12) | Organisation | — | no | blueprint D-215 §9 names `UnitEstablished` only [V] | forums never created or never archived |
| 11 | Governance → all | may this actor act | K-5 (customer–supplier) | Governance | yes | **no** | S3-1 plan :71 [V] | admin buttons granting authority |
| 12 | Governance → Deliberation | is the forum covered | T-1 (customer–supplier) | Governance | yes | **no**; key is an opaque `forumRef` (AF-11) | `PositionKind.php`; D-216 T-1 signature [V] | moderators for forums that do not exist |
| 13 | Governance → Deliberation, Communication | participation rule | K-7 (customer–supplier) | Governance | yes | **no; scheduling inconsistent** (plan :47 vs :71) [V] | — | nobody can post |
| 14 | Deliberation → Contestation | review of a moderation act | **none** (D-167: recorded, waits) | — | — | no | decision record D-167 [V] | challenges with nowhere to go |
| 15 | Communication → mail provider | delivery | provider interface (**anti-corruption layer**) | Communication | yes | no (new) | M-TDD-01 §7 [V] | provider semantics leak in |

**Not applicable here:** shared kernel and shared persistence (explicitly excluded, D-214 §5); separate ways (no pair on this journey is unrelated).

**Map defects:** none in the accepted relationships. **Map gaps:** rows 10 (AF-12) and 14 (X-4). **Contract-shape gap:** row 6 has no hierarchy, which matters for T-1's "containing forum" (BC-1).

---

## C. Business fact ownership matrix ("implemented" re-checked in code)

| Fact | Owner | Consumers | Contract | Implemented [V] |
|---|---|---|---|---|
| canonical person | Identity | all | K-8 | yes (G-0) [R] |
| organisation PersonRef of the signed-in person | Identity | all organisation contexts | R-1 | **no** |
| membership lifecycle, in force, suspended | Membership | Organisation only | C1, C2 | **yes** (`CoverageKnownAt.php`) |
| pending application | Membership (outside the Member, D-2) | Governance (authority per step) | — | **no** |
| units, hierarchy, unit lifecycle | Organisation | Governance; Deliberation; Communication | `UnitsAsAt`; K-4; AF-12 | **root identity only** |
| belonging, placement, history | Organisation | Deliberation, Communication | K-4, T-2 | no |
| organisation-local contact | the organisation's own record (D-101) | Communication | T-4 | no |
| offices, tenures (moderator, editor) | Governance | Deliberation, Communication | T-1, K-5 | **yes** (`PositionKind.php`; S3-1a/b accepted [R]) |
| authority for an act | Governance | all | K-5 | no |
| participation rule | Governance | Deliberation, Communication | K-7 | no |
| forum state, posts, moderation acts | Deliberation | — | — | no |
| series, issues, dispatch, per-series opt-out | Communication | — | — | no (new); **legacy stores opt-out on Membership's `members` row** |
| official geography | Reference Geography | Organisation (later) | K-9 | yes |

---

## D. Architecture-to-implementation conformance

### D.1 Accepted rule vs. executable guard

| Accepted rule | Executable? | Evidence |
|---|---|---|
| Domain pure; Application without facades or Eloquent | yes (A-1, A-2) | `ArchitectureRatchetTest.php` [V] |
| No context imports another's internals, except listed published types | yes (A-3, **one global list**) | `ArchitectureRatchetTest.php:156` [V] |
| Nobody outside Membership touches the new ledger | yes, **for everyone, Organisation included** | `MembershipLedgerIsolationTest.php` (purpose: Election-Only boundary) [V] |
| Organisation consumes C2 through its own port and an ACL adapter; no Organisation reference to Membership tables or domain classes | **not expressible yet** | C1/C2 spec §7, §9 [V]; `published-language.json` lists none of C2's types [V] |
| Forum and Newsletter never read Membership | for the new ledger yes; **for legacy `members` / `App\Models\Member`, no** | A-1/A-2 cover only Domain/Application [V]; `NewsletterService.php:139-169` reads `members` [V] |

### D.2 AF-05 and the guard mechanism (blueprint §8.3, ARB brief §A.4)
- **Intent already accepted:** C1/C2 spec §7, §9; D-210 §4. **Only the mechanism is open.**
- **Recommended mechanism [P]:** an exact per-consumer map, checked **in addition to** A-3, with rules O-1 … O-3 (Organisation), D-1/C-1 (Forum, Newsletter) and planted cases PC-1 … PC-11.
- **Is it an ARB act?** **No, as long as A-3's meaning is unchanged.** An additional, stricter check needs no ARB. **If** the S4 plan instead changes how A-3's list works (e.g. makes the global list consumer-specific), that changes a ratified guard's meaning and **needs an ARB decision**.

---

## E. Requirements traceability (the commission's fourteen)

| # | Requirement | Decision(s) | Owner | Contract | Implementation [V] | Tests | Status |
|---|---|---|---|---|---|---|---|
| 1 | canonical identity | XD-3a, D-200, D-225 | Identity | K-8 | G-0, I-1 … I-3; **no R-1** | [R] Identity unit 17, PostgreSQL 53 | **Partial** |
| 2 | become a member | D-149, D-160, D-177 | Membership + Governance | admission; import | kernel and decision-only handler; **no route, no import handler** | kernel tests [R] | **Decision (P-1)** |
| 3 | status determinable | D-161, D-287 | Membership | C1, C2 | yes | [R] PostgreSQL 629 | **Done** (accepted with conditions) |
| 4 | official units identifiable | D-93, D-267 | Reference Geography | `resolve` | yes; no data | [R] 317/186/20 | **Done** in code; not needed in release 1 |
| 5 | organisation establishes its units | D-114, D-154 (1), D-276, D-336 | Organisation | `UnitsAsAt`; AF-12 | root only | contract test [R] | **Missing** |
| 6 | member placed in a unit | D-79, D-172, D-210 §6 | Organisation | admission message; K-4 | none | — | **Missing + Decision (P-6)** |
| 7 | placement status and history | D-142; A-4, A-8 | Organisation | K-4 | none | — | **Missing + Decision (P-6)** |
| 8 | forum access from organisational facts | D-152, D-161, D-207 | Deliberation (from Organisation) | K-4 | none | — | **Missing** |
| 9 | posting restricted to eligible | D-153, D-161, D-168 | Deliberation (Governance K-7) | K-7 + K-4 | none | — | **Missing + Decision (P-2)** |
| 10 | moderation authority from Governance | D-150, D-157, D-216 | Governance | T-1, K-5 | offices and tenures only | [R] Governance unit 224 | **Partial** |
| 11 | moderation authorised and audited | D-53 as D-167; Q-BR5 | Deliberation | K-5; [U-REL] | none | — | **Missing + Decision (P-5)** |
| 12 | Forum never queries Membership | D-210 §4 | architecture | — | partly enforced | isolation test, A-3 | **Partial** (PBDIGIT-398) |
| 13 | upstream changes reach consumers | D-209, D-216, D-333 | each producer | C1 outbox; Governance relay | producers yes; no consumers | [R] S3-1c relay cases | **Partial** |
| 14 | personal data only to authorised viewers | D-101, D-151, D-166; L-1 [LQ] | Organisation, Deliberation, Communication | — | none | — | **Decision (P-4) + counsel** |

**Quality:** all fourteen documented and owned; none contradictory (D-153 is amended by D-161, a recorded amendment). Not silently resolved: P-1, P-2, P-4, P-5, P-6 (§H).

---

## F. Architecture findings

**Blocking corrections to my own earlier documents (found by this re-check):**

| ID | Finding | Evidence | Effect |
|---|---|---|---|
| **BC-1** | **The ARB brief (§A.1) says option (e) lets Governance compute "containing forum" from `UnitsAsAt`. Today it cannot:** `UnitsAsAt::asAt(TenantId, Day): ActiveUnits` returns a flat set of `UnitRef`s, with no parent. | `app/Contexts/Governance/Application/Organisational/Ports/UnitsAsAt.php`; `ActiveUnits.php:16-31` [V] | **(e) still avoids a reverse dependency, but it satisfies T1-7 only if either:** (i) Governance's consumer-declared `UnitsAsAt` gains the unit's parent (an additive change Organisation S4 must supply and the shared contract test must cover); **or** (ii) the ARB answers its question 3 as "no containment in release 1" (T1-7 allows containment "only where the rules allow", and recording such rules is out of S3-1, plan §3). **The ARB must choose (i) or (ii) together with (e).** |
| **BC-2** | **The blueprint (§11 MEM-I01) and the ARB brief (B.3) imply that an import route partly exists in code.** It does not: no application handler records attested provenance; `AdmitMemberHandler` always records `Provenance::decision` and refuses a missing term. | `AdmitMemberHandler.php:49-62` [V] | MEM-16 needs a **new** application use case, with its own term rule. The kernel's "no term = lapsed" applies only if that use case allows it: **a design choice, not existing behaviour.** |

**Findings carried forward and re-checked:**

| ID | Severity | Finding (plain language) | Evidence | Outcome (§J) |
|---|---|---|---|---|
| AF-01 | Major | the department that knows "who belongs where" (Organisation) is not built | one file [V] | 1 |
| AF-02 | Major | Governance cannot yet answer "may act", "is covered", "who may post" | plan :71 [V] | 1 |
| AF-03 | Major | the platform cannot yet say "the person at the keyboard is member X" | I-4 plan status [V] | 1 |
| AF-04 | Major | no way into the membership register (application or import) | §A, BC-2 [V] | 1 + P-1 |
| AF-05 | Moderate | the membership guard blocks Organisation's accepted use and does not block legacy-table reads by future Forum code | §D.1 [V] | 2 |
| AF-06 | Minor | legacy dependency cycles, held by the ratchet | §I.3 check 1 [V] | 1 (legacy; no action) |
| AF-07 | Observation | the legacy newsletter contradicts the new rules; frozen | `NewsletterService.php:139-169` [V] | 1 (new build) |
| AF-08 | Minor | outbox delay up to one minute | PBDIGIT-350 [R] | 1 |
| AF-09 | Minor → plan defect | K-7 out of S3-1 (plan :47) yet required by S3-1d's gates (plan :71) | [V] | 2 + P-2 |
| AF-10 | Observation (launch) | party membership as special-category data | Revision 1.3 L-1 [V] | P-4 |
| AF-11 | Moderate | moderator office names an opaque `forumRef` nobody mints or validates | `PositionKind.php` [V] | 2 |
| AF-12 | Moderate | unit begin and end events named but not specified | blueprint D-215 §9 [V] | 3 |
| **AF-13 (new)** | **Minor** | **legacy unsubscribe writes into Membership's `members` row** (Communication data in a Membership table) | `NewsletterUnsubscribeController.php:17` [V] | 1 (legacy, frozen; the new Communication owns opt-outs, D-151) |
| **AF-14 (new)** | **Minor** | **legacy Governance reads Membership's Eloquent `CommitteeModel` with `withoutGlobalScopes()`** (cross-context persistence read, tenant scope off) | `CommitteeGovernanceProjector.php:39, :79` [V] | 1 (legacy; baselined A-3; D-144) |
| X-4 | Moderate | no contract for reviewing a moderation act (D-167: recorded, waits) | [V] | 3 |
| X-5 | Moderate | the admission-act message's content is unwritten | G-1, G-2 [V] | 1 (specification within an accepted mechanism) |
| RK-4 | Moderate | no written rule for choosing one τ across two producers | blueprint §8.2 | 1 (S5 design) |

**No Critical finding** in inspected scope. **That is not proof that none exists outside it** (frontend, runtime, production configuration not inspected).

---

## G. Architecture fitness verdict (six separate verdicts)

| Dimension | Verdict |
|---|---|
| 1. Strategic DDD model | **Conforms based on inspected evidence.** |
| 2. Context Map | **Partially conforms; named gaps remain:** rows 10 (AF-12) and 14 (X-4) have no contract. |
| 3. Published Language and integration contracts | **Partially conforms; named gaps remain:** K-4, T-1, T-2, T-4, K-5, K-7, R-1 not implemented; C2 not catalogued per consumer (AF-05); `UnitsAsAt` carries no hierarchy (BC-1); forum identity unspecified (AF-11). |
| 4. Tactical DDD implementation | **Partially conforms; named gaps remain:** the new Membership, Governance and Reference Geography code conforms under its guards; legacy violations are baselined (AF-06, AF-13, AF-14); S3-1c correction awaits re-review. |
| 5. Requirements completeness and traceability | **Partially conforms; named gaps remain:** all fourteen documented and owned; P-1, P-2, P-4, P-5, P-6 open. |
| 6. Fitness for the Geographic Membership Forum | **Partially conforms; named gaps remain.** The design can deliver it without bypassing a boundary; the implementation cannot yet. |

---

## H. Principal decision register (only yours; architecture items go to the ARB)

| # | Decision (plain language) | Why yours | Options and consequences | Blocks | Recommendation (analysis only) |
|---|---|---|---|---|---|
| **P-1** | how members first enter the register | business and constitutional | **application** (needs A-1, B-1, B-2; nobody decides until designated, D-149); **import** (needs a new use case, BC-2; who may attest; evidence; duplicates; counsel on transfer); **staged** | requirement 2; F1 has members | depends on **who your first organisations are**: existing parties with registers → import; new ones → application. Only you know. |
| **P-2** | where "who may post" (K-7) is built | changes slice content of an approved plan | **A** small step before the Forum; **B** wait for S3-2; **C** inside S3-1d | all posting; the plan's consistency | **C**: the smallest change that makes the approved plan true |
| **P-3** | authorise preparing the S3-1d and I-4 plans; implementation after S3-1c acceptance | EP-01 authority | yes / one / no | handovers 1 and 5 | prepare both; S3-1d's plan after the ARB settles AF-11 with BC-1 |
| **P-4** | who may see which member data; with counsel | legal and business | counsel's four questions (blueprint §14 P-4) | launch only | commission counsel in parallel |
| **P-5** | what moderation records beyond the accepted minimum | accountability | clarify Q-BR5 | extended audit; challenge story | defer until S5 planning |
| **P-6** | placement rules (C-2, G-3, A-4, A-8; fallback after unit closure) | organisational rules | ARB brief B.4 | the S4 plan | decide before S4 planning |

**For the ARB, not for you:** AF-11 with BC-1 (natural key plus hierarchy, or no containment in release 1); AF-12 (unit events and schema); the guard mechanism (only if A-3's meaning changes); the joint-τ rule (S5 design); X-4 (whether "recorded only" suffices, or whether a review contract is needed: **this one may come back to you** if it needs a new business rule).

---

## I. Additionally required sections

### I.1 Independent-review items for the ARB brief (first prompt)

| Item | Verdict | Evidence |
|---|---|---|
| **Y-1** P-2 before the amendment | **correct** | the amendment's text differs per option (ARB brief Part C) [V] |
| **Y-2** AF-11 blocks S3-1d | **correct** | T-1 keyed by `forumId`, `via: containingForum`; T1-7 (blueprint D-216 :78) [V] |
| **Y-3** guard mechanism not an ARB act | **correct, with the condition in §D.2** | C1/C2 spec §7, §9 [V] |
| **Y-4** import with a term is in force | **correct for the kernel; incomplete for the application:** no import handler exists; the decision handler requires a term (BC-2) | `Member.php:180-198`, `AdmitMemberHandler.php:49-62`, `TimePoint.php:24` [V] |
| **Y-5** D-121 accepted; fallback only in a PROPOSED text | **correct** | decision record :906 [V]; model status line "PROPOSED. Working baseline, not ratified." [V] |
| **Option (e)** natural key | **best option; does not yet satisfy T1-7 alone** (BC-1). Satisfies D-210 §4 (Governance reads only Organisation's units, never the map), D-216 (keeps `forumId`), D-295 (`forumRef` stays a string). Like D-280, its identity follows the organisation's structure; committee forums (D-56) later as `committee-forum:{organId}` | §F BC-1 |
| **Exact format [P]** | `unit-forum:` followed by the canonical UUID of the `UnitRef`; a Governance value object `ForumRef` (parse, refuse anything else; future kinds added explicitly); Deliberation keys unit forums by `(organisationId, unitRef)` | — |
| **AF-12 option (a)** | **sound:** same delivery as D-333 (at least once, idempotent receiver by `eventId`). **D-145:** `UnitsAsAt` suffices for Governance to refuse acts on ended units (G-I7 active units every date [R]); **ending a committee with its unit should be a recorded act, not an automatic consequence of an event** [I]: D-337 (2) makes the order of recording decide and refuses automatic correction [V]. Applying that reasoning to D-145 is my inference; the ARB should confirm it. **Re-parent:** recommend a separate `UnitReparented` with an effective date, because End + Establish would change the unit's identity and with it the forum's natural key (option (e)) [I]. Schema as proposed, plus `parentUnitRef` on re-parent | ARB brief §A.3; D-337 [V] |
| **Readiness of P-1, P-2, P-3, P-6** | **ready**; each in plain language with options, blockers and an analysis-only recommendation. **None is architecture in disguise.** AF-11, AF-12 and the guard are correctly *not* put to you | ARB brief Part B [V] |
| **Residual risks** | RK-1 (AF-11, AF-12) **open, now with BC-1**; RK-2 (plan inconsistency) **open until P-2**; RK-3 **reclassified** (data quality, and BC-2: no handler yet); RK-4 **open**; RK-5 **resolved** (D-118); RK-6 **partly** (D-121; fallback [PD]); RK-7 **stronger than stated** (Z-3); RK-8 (ledger-clock PO-8) **unverified** | — |
| **New risk introduced by the ARB brief** | BC-1 (overstated T1-7 satisfaction) | §F |

### I.2 The eight transitions of the journey

| # | Transition | Decides | Supplies facts | Contract | When facts change | Producer unavailable | Consistency | Tests that prove it | User-facing failure |
|---|---|---|---|---|---|---|---|---|---|
| 1 | sign-in → organisation person | Identity | Identity | R-1 (K-8) | a revoked binding → `NotBound` | refused | read at each request | I-4 plan tests (none yet) | "you are not a member of this organisation here" |
| 2 | person → member | Membership (+ Governance authority) | Membership | admission / import | — | Governance `Undetermined` → application waits | append order: authority → clock → version (T-6) | kernel tests [R] | application pending |
| 3 | membership change → Organisation | Membership | Membership | C1 (current), C2 (as at τ) | C1 event; C2 for history | `BOUNDARY_NOT_CLOSED` → Organisation refuses | `closedThrough` boundary | A1–A3 [R]; consumer: none | Forum denies until known |
| 4 | member → unit | Organisation (+ K-5) | Organisation; admission message | K-4 | transfer = one write, same date | refused; root default holds | one boundary for structure and belonging (M-TDD-01 §6) | MI-5 (not built) | member sees root-unit forum only |
| 5 | unit lifecycle → forum exists | Deliberation | Organisation | **AF-12** | forum created or archived | events retried (D-333) | idempotent receiver | not specified | forum missing until delivered |
| 6 | belonging → may read | Deliberation | Organisation (K-4) | K-4 | moves change access from the date | **deny** | one τ for belonging and standing | not built | "you cannot read this forum" |
| 7 | read → may post | Deliberation | K-4, K-7, T-1 | K-4, K-7, T-1 | suspension → reading stays, posting stops | **deny; nothing recorded** | T-1, K-7, K-5 on one Governance boundary (GQ-3) | not built | "posting is not open to you" |
| 8 | post → moderation | Deliberation | Governance (K-5, T-1) | K-5 | a tenure ends → forum read-only | **refused** | the K-5 answer is stored as the act's basis | not built; T1-1 … T1-7 planned | "you are not a moderator of this forum" |

### I.3 The ten dependency-integrity checks

| # | Check | Finding | Evidence |
|---|---|---|---|
| 1 | circular dependencies | **legacy only:** Membership ↔ legacy Geography; Membership ↔ Committee. **New model: none** | import scan; A-3 baseline (87 entries) [V] |
| 2 | direct database access across boundaries | **legacy:** Governance projector reads Membership's `CommitteeModel` (AF-14); legacy newsletter queries `members` (AF-07). **New model: none found; the ledger tables are guarded** | [V] |
| 3 | downstream writing upstream-owned data | **legacy:** unsubscribe writes `members.newsletter_unsubscribed_at` (AF-13); legacy Geography copies geography into the tenant connection (`GeographyMirrorService.php:192` insert), recorded as a breach in the hexagonal baseline :66 | [V] |
| 4 | shared models causing coupling | **legacy:** Governance uses Membership's committee value objects and Eloquent model (47 baselined entries). **New:** only listed published types (`RootUnitIdentity`) | [V] |
| 5 | domain logic in controllers or infrastructure | **not systematically checked.** One legacy sample: `NewsletterService` (an `app/Services` class) decides audience by membership status and fee status | [V] sample; rest [U] |
| 6 | application services deciding for another context | **legacy:** `NewsletterService` decides "active member" and "overdue fees" (Membership's and Finance's facts). **New:** none | `NewsletterService.php:119-169` [V] |
| 7 | published contracts not used | **C2 and C1 have no consumer yet** (awaiting S4; expected, not a defect). Reference Geography's published language is used by its own HTTP layer only | grep [V] |
| 8 | events or projections duplicating authoritative facts | `MembershipCoverageResolved` carries full state "for current views only; every as-known-at answer uses C2" (its own doc comment): **accepted by design**, no consumer yet. Legacy `CommitteeGovernanceProjector` projects Membership's committee data into Governance: legacy duplication | [V] |
| 9 | missing anti-corruption layers | **planned correctly** for Organisation → C2 (spec §7) and Communication → provider; **missing in legacy** (Membership calls legacy Geography services directly) | [V] |
| 10 | interim adapters mistaken for permanent | **no:** `InterimRootUnitsAsAt` is labelled interim, names its limits and D-336, and must pass the shared contract test; S4 must retire it in the same commit (D-276) | `InterimRootUnitsAsAt.php:17-24` [V] |

---

## J. Three-way outcome classification

| Outcome | Findings |
|---|---|
| **1. Architecture correct, implementation incomplete: finish, do not redesign** | AF-01, AF-02, AF-03, AF-04 (plus P-1), AF-06, AF-07, AF-08, AF-13, AF-14 (legacy; no action beyond the freeze), X-5, RK-4, BC-2 |
| **2. Architecture correct, contracts or integrations wrong: correct the boundary, with your approval** | AF-05 (PBDIGIT-398), AF-09 (plan inconsistency, via P-2), AF-11 (with BC-1) |
| **3. Accepted architecture has a demonstrated gap: evidence to you or the ARB first** | AF-12 (unit events named, never specified), X-4 (no review contract for moderation acts) |

**No accepted decision is proposed for reopening.**

---

## K. Process compliance

- **Committed:** this report only (Z-4). Nothing else was staged.
- **Blueprint:** remains **uncommitted**.
- **Not changed:** plans, backlog, guides, session logs, decision records, status files, the blueprint, the ARB brief. **No developer guide** (no code changed; no contract fixed). **No administrator instructions** (nothing deployable).
- **Earlier uncommitted edits of mine**, still present and untouched: one status change-log line, register row QA-12, one session-log section (from the first review step).
- **Independence:** not independent (Z-3). A fresh reviewer is required before acceptance and before F1 is closed.
- **Stories marked done:** none; no backlog story was completed.
