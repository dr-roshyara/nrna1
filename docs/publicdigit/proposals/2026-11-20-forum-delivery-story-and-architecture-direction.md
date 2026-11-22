# Geographic Membership Forum, release 1: business stories, architecture direction and development direction

| | |
|---|---|
| **Status** | **PROPOSED, advisory only.** Nothing in this document is accepted, authorised or a canonical backlog item. Draft story IDs (`DRAFT-…`) are not PBDIGIT items. |
| **Date** | 2026-11-20 |
| **Commissioned by** | the Principal: "Principal Decision-Ready Forum Delivery Blueprint" (2026-11-20) |
| **Author** | Claude (Opus 5.5), as Senior DDD architect, requirements engineer and development planner. Same model family as the authors of the reviewed designs, so **not independent in the QA-11 sense**. |
| **Repository state** | branch `election-flow-updated`, HEAD `2e2d8d2ed`; Session A's uncommitted S3-1c F-01 work present and untouched (§1) |
| **Not authorised by this document** | any code, test, migration, backlog, roadmap, guide or decision change; S3-1d, I-4, PBDIGIT-398, S4, S5, S6; any commit |
| **Supersedes** | nothing. It builds on the review `docs/publicdigit/architecture/reviews/2026-11-20-geographic-membership-forum-delivery-and-architecture-fitness-review.md` and corrects it where marked. |

**Evidence labels used throughout:**
- **[V] verified:** read in the repository during this session (path given);
- **[R] reported:** stated by a record, a session log or the earlier review, not re-checked by running anything;
- **[I] inferred:** concluded from verified sources;
- **[P] proposed:** this document's suggestion;
- **[U] unverified:** not checked;
- **[PD] requires a Principal decision.**

---

## 0. Disagreements and corrections (written first)

| # | Point | Evidence | What I did |
|---|---|---|---|
| **X-1** | **The covering instruction and the commission conflict.** The covering text says "commit at end of each step … write developer guide … mark stories done"; the commission allows exactly one uncommitted file. | §2.2, §12 of the commission | **The commission wins.** You recorded my earlier override (commit `2e2d8d2ed`) as a process-control failure. I accept that. **This time:** one file, not committed; no guide, session log, backlog or status change. The End-of-Commission checklist items "session log" and "commit" are therefore **deliberately left undone**, and I say so here. |
| **X-2** | **The path `docs/publicdigit/proposals/` is a new folder.** The placement rule says placement is derived, never chosen, and "invent no folder" (`.claude/CLAUDE.md`, `doc-placement.php`). | `ls docs/publicdigit/proposals`: did not exist [V] | Created at the path you named, because you named it exactly. **Placement is for you to confirm** (or to move it into `docs/publicdigit/architecture/reviews/`, where earlier proposals live). |
| **X-3** | Commission §3.4 calls **D-336** "the accepted interim Geography/Organisation sequencing rule". | D-336 defers the **pre-registration-date refusal** of the interim `UnitsAsAt` until S4 supplies the organisation calendar (PL-13). It has nothing to do with Geography. [V] decision record :2160 | Used with its real meaning. |
| **X-4** | Commission §6.1 lists "**Deliberation → Contestation through the accepted review relationship**". | **D-167 amended D-53:** "a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body". The tribunal default was removed. **No contract for this relationship is named anywhere** [V] decision record :1124; M-TDD-01 §8 row "moderation" | Shown as **unresolved [U-REL]**, not as an accepted relationship. |
| **X-5** | AF-05 rule 1: "Organisation may consume **only** the C1/C2 contract". | **A second accepted Membership → Organisation flow exists:** the **admission-act message** (D-210 §6; M-TDD-01 §6 "admission → placement (correction D-8)": Membership's outbox → Organisation's inbox, idempotent on the admission fact id). Its schema is **not written** (Revision 1.3 G-1, G-2) [V] | The guard direction (§8.3) allows exactly **C1, C2 and the admission-act message once specified**. Q-207 bears on it. |
| **X-6** | AF-09 is framed as a choice between "minimum K-7 before S5" and "wait for S3-2". | **K-7's semantics are already accepted:** M-TDD-01 §4 K-7 row; D-216 gates **GQ-2** (K-7 refused beyond `governanceClosedThrough`, never "no rule") and **GQ-3** (T-1, AuthorityCheck and K-7 read one boundary) [V]. **The approved S3-1 plan is internally inconsistent:** it puts K-7 **out of scope** ("K-7 participation rule (S3-2, proposed next)", plan `20261117-1544-…` line 47), yet its S3-1d checklist requires **GQ-1 … GQ-3** (line 71), which **cannot be proven without K-7** [V] | A third option is presented in §13 P-2: **K-7 as part of S3-1d**, which its own gates already demand. You decide. |
| **X-7** | Personas such as "membership registrar" or "organisation official". | **PublicDigit grants no power to a standing role** (D-167, D-291). Every power is *the holder of competence for an act kind* (K-5 act kinds, M-TDD-01 §4), established by rules or a designation; else the act waits. | Personas are defined by **act kind**, not job title (§6). |
| **X-8** | The earlier review's verdict wording. | Your correction (A) is right: no suite was run, no runtime was probed, the frontend was not examined, and the review was not independent. | Restated here: **"the inspected new-model architecture appears consistent with the accepted Context Map; full architecture fitness and runtime conformance remain to be demonstrated."** |

**Two new tactical gaps** found while building this blueprint (not in the earlier review):
- **AF-11 (Moderate): forum identity has no owner-side contract.** Governance's moderator office names an opaque `forumRef` string (`PositionKind::forumModerator(string $forumRef)`, [V] `app/Contexts/Governance/Domain/Organisational/PositionKind.php`). Deliberation owns the Forum (design `2026-11-10-newsletter-and-forum-design-minimum-package.md` §3.3). **Nothing says how a `forumRef` is minted, or how Governance knows it is a real forum.** The same holds for the editor office's `seriesRef`, where the Series "exists only by a recorded committee decision" (§2.2), so the order of creation is circular.
- **AF-12 (Moderate): `UnitEstablished` has no contract.** The accepted blueprint §9 says Deliberation runs "CreateForum (on `UnitEstablished`)"; the forum design says a forum is "archived when its unit ends" (§3.4). **Neither event is in the contract list** (K-1 … K-9, T-1, T-2, T-4) or the Context Map (D-214 §5) [V]. Forums cannot come into existence without it.

---

## 1. Repository state verified before writing (commission §2)

| Check | Result |
|---|---|
| Branch, HEAD | `election-flow-updated`, `2e2d8d2ed` [V] |
| Commit `2e2d8d2ed` | exactly four files: `developer_guide/architecture/00_index.md` (M), `…/03_forum_journey_contract_chain.md` (A), the review (A), `PBDIGIT-398-…` (A) [V] |
| Session A work in that commit | **none** [V] |
| Uncommitted changes that are **mine** (from the previous step, not repaired as instructed) | one change-log line in `DEVELOPMENT-STATUS.md` §I; register row **QA-12** in `implementation-roadmap.md`; one appended section in `.claude/sessions/2026-11-20.md` [V] |
| A change to my committed review **not made by me** | `git diff` shows only line 2 changed from empty to two spaces (whitespace) [V]. Harmless; reported, not reverted. |
| Session A's uncommitted work | Governance S3-1c F-01 (D-337) code, tests, guides 12 and 16, evidence, plan, PBDIGIT-389, the decision record (D-337) and others [V] `git status` |
| Anything staged by me | nothing [V] |

---

## 2. Executive summary (plain language)

**What the Principal wants:** a member enters the forum of their own unit (ward, district, root), takes part according to the membership and participation rules, and is moderated only by someone a legitimate body appointed.

**What exists:**
- **Membership can say who is a member, and whether they are in force or suspended**, as of any moment, completely or not at all. This is the strongest part.
- **Governance can record committees, offices (including "moderator") and terms**, safely under concurrency once S3-1c is accepted. **It cannot yet answer the Forum's three questions:** is this forum open? may this person moderate? who may post?
- **Identity can bind a person to an organisation, but the application cannot yet ask "who is signed in, as which member?"** (I-4).
- **Organisation (units, who belongs where) does not exist**, apart from the root unit's identity.
- **No Forum and no new Newsletter exist.**

**What has to happen, in business order:**
1. finish Governance's foundation (S3-1c);
2. let Governance answer authority questions (S3-1d), and let Identity say who is signed in (I-4);
3. decide **how members get in**: an import of an existing register, an online application, or both;
4. build Organisation: units, placement, and the one contract the Forum reads (K-4);
5. give the Forum the participation rule (K-7);
6. build the Forum;
7. later, the Newsletter.

**The design does not need changing.** Three places do need your decision before plans can be finalised: the entry route (P-1), where K-7 is built (P-2) and the placement rules (P-6). Two tactical contracts are missing and need architecture work, not business decisions: forum identity (AF-11) and unit events (AF-12).

---

## 3. Current capability and gap summary

| Capability | State | Evidence |
|---|---|---|
| canonical person, organisation PersonRef, claims, redemption | implemented, dev/test (D-327) | [R] register ID-01 … ID-04 |
| session → organisation PersonRef (R-1 `ActingRef`) | **planned, not authorised** | [V] plan `20261118-2036-…` status line |
| membership ledger after admission; C1, C2 with `inForce` / `suspended` | implemented, accepted with conditions (D-287) | [V] `CoverageKnownAt.php`; [R] tests |
| **way into the ledger** | **none**: admission journey undesigned; import not analysed; kernel supports `Provenance::attested(...)` | [V] `Provenance.php:42`; register MEM-07, MEM-16 |
| organs, offices, moderator and editor office kinds, tenures, resolutions | implemented (S3-1a, b accepted; S3-1c F-01 correction uncommitted, re-review pending) | [V] `PositionKind.php`; [R] session log 2026-11-20 |
| AuthorityCheck (K-5), T-1, K-7 | **not built** | [V] no such classes; plan line 71 |
| units below root; placement; history; K-4, T-2, T-4 | **not built** | [V] `app/Contexts/Organisation/` holds one file |
| Forum (Deliberation) | **not built**; no legacy | [V] no `Deliberation` folder; no forum code |
| Newsletter (Communication) | **not built**; legacy frozen | [V] `NewsletterService.php`; D-310, D-312 |
| Reference Geography | implemented; no data; **not on the release-1 path** | [R] GEO-01 … 03; D-147 |

---

## 4. Accepted Context Map and relationship table (Forum journey)

Sources: Strategic DDD Baseline v1.1 §5 (D-214), M-TDD-01 §4 (D-210), blueprint (D-215, D-216), C1/C2 spec §6–§7. **"Implemented" means code exists [V]; a named design is not an implementation.**

| Upstream → downstream | Contract | Fact carried | Time semantics | Failure semantics | Implemented | Tests required (accepted IDs) |
|---|---|---|---|---|---|---|
| Identity → all | **K-8** R-1 `ActingRef` → `Bound(R) / NotBound / Ambiguous / Unavailable` (+ `NotSignedIn`, `AccountNotActive`) | the actor's organisation PersonRef | per request | refused; never minted; never e-mail matching | **no** (I-4) | plan I-4 §5 (incl. `IdentityBindingsAdapterTest`), PI-4 |
| Platform → all | routing, served-organisation registry | which organisation database | per request | refused | yes (D-235) | ISO-1 … ISO-11 |
| Membership → Organisation | **K-1 = C2** `CoverageKnownAt.byMembershipIds / byPersonRefs(org, keys, τ)` | coverage, `inForce`, `suspended` intervals, `seq`, `closedThrough` | as known at τ | `BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER`, `CROSS_ORGANISATION`; **never partial; a refusal is never "not a member"** | **yes** (producer) | A1–A3, KC1-1/2, MI-4 |
| Membership → Organisation | **K-2 = C1** `MembershipCoverageResolved` events (outbox) | full state per membership | current views only | equal `seq`, different content → integrity error | **yes** (producer) | C1 consumer rules, rebuild = projection |
| Membership → Organisation | **admission-act message** (D-210 §6) | admission fact id, PersonRef, named unit, `place-member` outcome (**schema open, G-1, G-2**) | at the admission | idempotent on admission fact id; until applied, root default | **no** | MI-5; to be specified |
| Reference Geography → Organisation | **K-9** `resolve(ref, p)` | official references | positions | refused beyond complete copy | producer yes | **not in release 1** (D-147) |
| Organisation → Governance | `UnitsAsAt` | active units on a day | per day | refused (pre-registration refusal owed by S4, D-336) | **interim root only** | `UnitsAsAtContractTestCase` + D-336 case |
| Organisation → Deliberation, Communication | **K-4** `MembersOfScopeAsAt(unit, τ)`, `BelongingWithAncestorsAsAt(person, τ)` | belonging + **standing passed through from C2 at the same τ**; Organisation decides no right | one τ | read/post denied, send refused | **no** | MI-5, T2-5 |
| Organisation → Deliberation, Communication | **T-2** `CapacityBelongingAsAt`, `CapacityBelongingOfPersonAsAt` | non-member capacities (worker, guest); `Member` refused | same τ as K-4 | empty ≠ "not a member" | **no** | T2-1 … T2-5 |
| Organisation → Communication | **T-4** `ResolveDeliveryContact` | the current contact slot `(personRef, email)` | at each delivery | `NoContact` excluded with reason; `Unavailable` stays queued | **no** | T4-1 … T4-5 |
| Organisation → Deliberation, Communication | **`UnitEstablished` / unit ended** | a unit came into being / ended | — | — | **no; and no contract (AF-12)** | to be specified |
| Governance → all | **K-5** AuthorityCheck: `Authorised(tenureRef, competence, citation, decisionRef) / NotAuthorised / Unknown` | may this actor do act kind X | at d, as known at τ | `Unknown` beyond the boundary, never `NotAuthorised`; **Undetermined ≠ No** | **no** (S3-1d) | GQ-1, GQ-3 |
| Governance → Deliberation | **T-1** `OfficeCoverageAsAt(forum, τ)` | is any moderator tenure covering forum F (no holder identity) | as known at τ | `Refused` beyond the boundary, never `NotCovered` | **no** (S3-1d) | T1-1 … T1-7 |
| Governance → Deliberation, Communication | **K-7** `ParticipationRuleAsAt` | the written rule, else "platform default (D-161)" (D-168) | as known at τ | refused beyond the boundary; **never "no rule"** | **no** (scheduling open, X-6) | GQ-2, GQ-3 |
| Deliberation → Contestation | **none named** | a moderation challenge | — | recorded and waits for the body the rules name (D-167) | no | — **[U-REL]** |
| Deliberation → Communication | notification port (D-158 §4) | eligible readers of a post | — | — | no | later (N-1, N-2) |
| Communication → mail provider | provider interface (ACL) | messages | — | idempotency key (issueId, recipient) | no | T4-5; [EXT] provider dedupe |

**Direction rules [V] (D-210 §4):** Membership never reads Organisation; Deliberation and Communication never read Membership; Governance never reads the map; no shared kernel, no shared persistence.

---

## 5. Business fact ownership matrix

| Fact | Owner | Authoritative source in code or design | Consumers |
|---|---|---|---|
| canonical person | Identity | `identity_bindings`, Person (G-0) [R] | via K-8 |
| organisation PersonRef of the signed-in person | Identity | R-1 (planned) | every organisation context |
| membership lifecycle, `inForce`, `suspended` | Membership | ledger; C1/C2 [V] | Organisation only |
| application (pending) | Membership (outside the Member aggregate, D-2) | not built | Governance (authority per step) |
| units, hierarchy, unit lifecycle | Organisation | not built (root id derived, D-280) | Governance (`UnitsAsAt`); Deliberation, Communication (K-4; unit events AF-12) |
| belonging / placement and history | Organisation | not built | K-4, T-2 |
| organisation-local person profile, contacts | the organisation's own record (D-101), served by Organisation (T-4) | not built | Communication |
| organs, offices (moderator, editor), tenures | Governance | `…/Governance/…/Organisational` [V] | T-1, K-5 |
| legitimate authority for an act | Governance | K-5 (not built) | all |
| participation rule | Governance (written rule, else D-161 default) | K-7 (not built) | Deliberation, Communication |
| forum identity, state (read-only / open / archived), threads, posts, moderation acts | Deliberation | not built; **open/read-only is derived from T-1, never stored as authority** | — |
| series, issue, dispatch snapshot, delivery records, per-series opt-out | Communication | not built | editors see counts only |
| official geography | Reference Geography | built | Organisation, later |

---

## 6. Personas (by act kind, X-7)

| Persona | Defined as | Act kinds (M-TDD-01 §4) | Evidence status |
|---|---|---|---|
| **Member** | a person with a membership in the ledger, acting as themselves through R-1 | `ownAct` (resignation), read, post, opt out | [V] accepted |
| **Applicant** | a person with a pending application; no belonging from it (D-207) | submit (application step) | [V] accepted; steps open (A-1, B-1, B-2) |
| **Admitting body** | the holder of competence for `admit-member` / `decide-application` (D-149: nobody until designated) | `admit-member`, `place-member(unit)` | [V] |
| **Membership recorder** | the holder of competence for recording acts | `renew`, `suspend`, `restore`, `record-resignation`, `record-death`, `correct`, `void` | [V] |
| **Importer / attester** | whoever records `Provenance::attested(source, importer, note)` | **no act kind is named for an import** | **[PD] P-1**: who may attest is undecided |
| **Structural body** | the holder of competence for structural changes below the root (D-154 (1): nobody until designated) | create, change, move or end units | [V] |
| **Placement body** | the holder of competence for `place-member` / `place-person` / transfer (D-154 (2), D-172) | `place-member`, `place-person` | [V]; details open (A-4, A-8, C-2) |
| **Competent committee** | an organ recording resolutions that designate offices (D-150, D-58) | establish organ, appoint, end term | [V] S3-1b commands |
| **Moderator** | the holder of a valid moderator tenure covering the forum (D-150) | `moderate(forum)` | [V] |
| **Editor** | the holder of the series' editor office (D-58) | `send-newsletter(series)` | [V]; later milestone |
| **Worker / Guest** | a non-member capacity placed by `place-person` (D-207) | read where placed | [V]; T-2 |
| **Platform operator** | Owner, Administrator, Governance Engineer (D-311, D-313 … D-326) | **no Forum, membership or moderation power**; staff access only by case grant (D-166) | [V]; the design says "Admin role ≠ editor or moderator" |

---

## 7. Requirements traceability matrix

| # | Requirement | Decisions | Owner | Contract | Draft stories | Status |
|---|---|---|---|---|---|---|
| R-01 | resolve the signed-in person to this organisation's PersonRef | D-200, D-244, D-327 | Identity | K-8 | ID-01, ID-02 | planned, not authorised |
| R-02 | a person can enter the ledger | D-149, D-160, D-177 §3 | Membership (+ Governance) | admission / attested import | MEM-A01 … A03 **or** MEM-I01 … I03 | **[PD] P-1** |
| R-03 | membership standing determinable as at τ | D-161, D-287 | Membership | C1, C2 | — (exists) | implemented [V] |
| R-04 | units below the root established only by a designated body | D-154 (1), D-167 | Organisation (+ Governance K-5) | `UnitsAsAt`; unit events | ORG-01 … ORG-04 | not built |
| R-05 | every member belongs to a unit; root by default | D-114, D-172 | Organisation | K-4 | ORG-05 | not built |
| R-06 | placement at admission or by a designated body; history kept | D-79, D-154 (2), D-172, D-210 §6 | Organisation | admission-act message; K-4 | ORG-06, ORG-07 | not built; **G-1 … G-3, C-2, A-4, A-8 open** |
| R-07 | forum per unit; read-only until moderated; archived when the unit ends | D-150, D-152, design §3.3–3.4 | Deliberation | unit events (AF-12), T-1 | FOR-01 | not built; **AF-11, AF-12** |
| R-08 | read: belonging in the unit or below; lapsed and suspended still read | D-152, D-161, D-207 | Deliberation | K-4 (+ T-2 for guests) | FOR-02, FOR-03 | not built |
| R-09 | post: read ∧ open ∧ participation rule | D-153, D-161, D-168 | Deliberation | K-4, K-7, T-1 | FOR-04, GOV-K7 | not built; **[PD] P-2** |
| R-10 | moderate only with a valid moderator tenure | D-150, D-157, D-167 | Governance → Deliberation | K-5, T-1 | GOV-01, GOV-02, GOV-03, FOR-05 | partly (offices exist) |
| R-11 | moderation hides, never deletes; challengeable; challenge waits for the named body | D-53 as D-167, D-71 | Deliberation | **[U-REL]** | FOR-05, FOR-06 | **[PD] P-5** (audit scope) |
| R-12 | Forum and Newsletter never read Membership | D-210 §4 | architecture | — | ARCH-01, ARCH-02 | partly enforced [V] |
| R-13 | one τ per cross-context operation; complete or refused | D-73, D-216 | all | all | every story | design accepted |
| R-14 | personal data only to authorised viewers | D-101, D-151, D-166; L-1 … L-4 [LQ] | Organisation, Deliberation, Communication | — | ORG-08 (directory, deferred), every story's privacy row | **[PD] P-4** + counsel |
| R-15 | the newsletter reaches the scope's members by rule, minus per-series opt-outs, via the profile contact | D-58, D-151, D-213, D-216 T-4 | Communication | K-4, K-7, T-2, T-4, K-5 | COM-01 … COM-06 | later milestone |

---

## 8. Architecture direction

### 8.1 Context-specific authority (plain language)

- **Organisation decides where you belong. Membership decides whether you are a member in good standing. Governance decides who may act and what the participation rule is. The Forum only combines those answers.**
- **The Forum never stores** "this person is a member" or "this person is a moderator". It asks at every read, post and moderation act (design §3.2 "derived, never stored as a list").

### 8.2 Temporal consistency (why one τ matters)

**Example of the failure that one τ prevents:** at 10:00 a member is suspended; at 10:01 they are moved from Ward 4 to Ward 5. If the Forum checked standing "now" but belonging "as of 09:59", it could let a suspended person post in Ward 4. Combining facts from different moments produces an answer that was **never true** at any moment.

**The accepted rule (D-73; M-TDD-01 §10 T-2):** each cross-context operation picks **one τ**. Every answer is "as known at τ".
- **K-4 carries belonging and standing for the same τ**: Organisation reads C2 at τ itself and forwards the intervals, so the consumer cannot mix them [V] M-TDD-01 K-4 row.
- **Governance answers T-1, K-5 and K-7 against one `governanceClosedThrough`** (GQ-3).
- **Beyond a closed boundary the answer is a refusal, never a guess:** C2 `BOUNDARY_NOT_CLOSED`; T-1 `Refused` (never `NotCovered`); K-5 `Unknown` (never `NotAuthorised`); K-7 refused (never "no rule, apply the default") [V] D-216, gates T1-5, GQ-1, GQ-2.
- **For the Forum this means:** a read or post at τ is allowed only if Organisation (incl. Membership) **and** Governance can both answer for τ; otherwise it is denied (M-TDD-01 §8 "any answer unavailable → deny").
- **Open point [I]:** how a consumer chooses τ when Organisation's and Governance's boundaries differ ("now" = the earlier of the two closed boundaries?). The accepted texts say "callers wanting now use the returned boundary as τ" for C2 [V] `CoverageKnownAt.php` doc comment. **The joint rule across two producers is not written.** It belongs in the S5 tactical design (no new semantics invented here).

### 8.3 AF-05 / PBDIGIT-398: the boundary direction (answers commission §4 AF-05)

**Findings:**
1. **Is C2 an accepted published contract? Yes.** It is K-1 in M-TDD-01 §4 and "**C2 `CoverageKnownAt` query service (Published Language DTOs)**" in the C1/C2 implementation spec §4 row 4 [V].
2. **Its public surface is exactly:** the query service `Membership\Application\Organisational\CoverageKnownAt` (two methods) and the five types under `…\Organisational\PublishedLanguage\`: `CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageInterval`, `CoverageKnownAtRefusal`, `MembershipCoverageResolved` [V]. **Must stay internal:** `Member`, `MemberId`, `PersonRef`, `Instant`, the ports, everything under `Domain\Organisational` and `Infrastructure\Organisational` [I].
   - *Caveat [V]:* `CoverageKnownAt` throws `UnknownMembershipId` and `\InvalidArgumentException` (MAX_KEYS); the first is in `Application\Organisational` too, so it is part of the surface in practice [I].
3. **The consumer shape is already decided:** "`MembershipCoveragePort` (Organisation application) with an adapter in Organisation infrastructure that calls Membership's C2 service in-process, translating the Published Language into Organisation's own value objects" (spec §7); "architecture test: no Organisation code references Membership tables or domain classes" (spec §9) [V]. **So no class needs moving.**
4. **The Published Language catalogue is incomplete for it:** `published-language.json` lists none of these types [V].
5. **The catalogue cannot express "only Organisation":** it is one global allow-list applied by A-3 to every context [V] `ArchitectureRatchetTest.php:156`. Listing C2 there alone would also let Deliberation import it. **So A-3 needs a consumer-specific rule, or the isolation test does** [I].
6. **The existing isolation test's purpose is the Election-Only boundary** ("Election-Only eligibility can never consult it", R5) [V]. Giving Organisation a narrow exception does not weaken that purpose [I].

**Direction [P]** (a proposal for the S4 plan, not a decision):
- **Rule O-1:** only `app/Contexts/Organisation/Infrastructure/**` may reference `CoverageKnownAt`, `UnknownMembershipId` and the five `PublishedLanguage` types; `Organisation\Domain` and `Organisation\Application` reference none of them (they use Organisation's own `MembershipCoveragePort` and value objects).
- **Rule O-2:** Organisation references nothing else under `Membership\…` and no `org_membership_*` or `members` table, in any layer.
- **Rule O-3 (later, after G-1):** the admission-act message type, once specified, is added by exact name (X-5).
- **Rule D-1 / C-1:** `app/Contexts/Deliberation/**` and `app/Contexts/Communication/**` reference no `App\Contexts\Membership\…`, no `App\Models\Member`, no `members` / `org_membership_*` table name, no `CoverageKnownAt`, **in any layer**.
- **Rule L-1:** the 87 baselined legacy A-3 entries stay baselined; no new-model folder may appear in the baseline (a new entry fails the ratchet as today).
- **How:** prefer an **exact, per-consumer allow-list** (a small map `consumer path prefix → allowed FQCNs`) over widening the global list. The two existing mechanisms (A-3, isolation test) may host it; which one is a technical choice for the S4 plan.

**Planted cases** (to be RED first, then GREEN):

| # | Planted source | Expected |
|---|---|---|
| PC-1 | `Organisation/Infrastructure/X.php` imports `…\Organisational\CoverageKnownAt` | **allowed** |
| PC-2 | `Organisation/Infrastructure/X.php` imports `…\PublishedLanguage\CoverageKnownAtItem` | **allowed** |
| PC-3 | `Organisation/Application/X.php` imports `CoverageKnownAt` | **forbidden** (O-1) |
| PC-4 | `Organisation/Infrastructure/X.php` imports `…\Domain\Organisational\Member` | **forbidden** (O-2) |
| PC-5 | `Organisation/Infrastructure/X.php` contains `DB::table('org_membership_facts')` | **forbidden** |
| PC-6 | `Deliberation/Infrastructure/X.php` imports `CoverageKnownAt` | **forbidden** (D-1) |
| PC-7 | `Deliberation/Infrastructure/X.php` imports `App\Models\Member` | **forbidden** |
| PC-8 | `Communication/Infrastructure/X.php` contains the string `'members'` as a table in a query | **forbidden** |
| PC-9 | `Communication/Application/X.php` names `App\Contexts\Membership\…` in a string (class-name string, as the existing planted case `PlantedString`) | **forbidden** |
| PC-10 | the existing Election-Only planted cases | **unchanged, still forbidden** |
| PC-11 | an alias or fully qualified inline reference to any of the above | same verdict as the import |

### 8.4 AF-11 forum identity and AF-12 unit events: options (architecture, not business)

| Gap | Option | Consequence |
|---|---|---|
| AF-11 `forumRef` | **(a)** forum identity **derived from the unit**, as D-280 derives the root unit (e.g. UUID v5 of the unit id); Governance can name a forum before Deliberation creates it | no cross-context call; works only while "one forum per unit" holds; committee forums (deferred, D-56) need another rule |
| | **(b)** Deliberation mints forum ids and **publishes** them (event or query); Governance validates `forumRef` against it at `CreatePosition` | a new Deliberation → Governance contract; Governance would read a downstream context, which inverts today's direction |
| | **(c)** the moderator office is scoped by **unit** (`UnitRef`), and T-1 maps forum → unit inside Deliberation | changes the S3-1a `PositionKind` shape (accepted, D-295) and needs an amendment |
| AF-11 `seriesRef` | same three options; the circularity (decision before series) suggests the **decision reference** (Governance-owned) is the series' origin key | to be designed in S6 |
| AF-12 unit events | **(a)** Organisation publishes `UnitEstablished` / `UnitEnded` (outbox, at least once, idempotent receiver, as D-333) | Deliberation creates and archives forums from events |
| | **(b)** Deliberation resolves forums lazily from a unit query at each access | no stored forum before first use; simpler, but archive state and settings need a home |

**Recommendation [P]:** (a) for both, because they follow the patterns you already accepted (D-280 derived identity; D-333 delivery). **This is for ARB or you to accept;** it is not assumed in the stories below. Both are marked [AF-11] / [AF-12] where they matter.

> **Superseded for AF-11 (2026-11-20, decision package `docs/publicdigit/architecture/reviews/2026-11-20-forum-arb-and-principal-decision-package.md` §A.1):** option (a) overlooked that the accepted T-1 returns `via: containingForum` (T1-7), so Governance must compute forum containment from units. **The recommendation is now (e), a natural key `unit-forum:{unitRef}`.** AF-12 stays (a).

---

## 9. Tactical DDD direction (per story group)

Only what the accepted designs define. **[ACC]** = in an accepted text; [P] = proposed here.

| Group | Aggregates / entities | Value objects | Application use cases | Ports (consumer-declared) | Adapters | Published Language | Events |
|---|---|---|---|---|---|---|---|
| A Identity | — (read-only) | `ActingRefAnswer` [ACC plan] | `ActingRef::for(org)` | `IdentityBindings` (Platform) | `IdentityBindingsAdapter` | `PersonRef` | — |
| B Membership entry | **Application** aggregate, outside Member (D-2) [ACC]; Member (exists) | `Provenance` (exists), term | Submit, Decide (MEM-07); ImportAttested (MEM-16) [P] | `AuthorityCheckPort` (exists, D-238) | Governance adapter (S3-1e) | admission-act message (G-1) | `Admit` → C1; admission-act message |
| C Structure | **Unit** (Organisation) [ACC: units owned by Organisation, D-142] | `UnitRef` (root derived, D-280), validity period | EstablishUnit, EndUnit, (Move: later) | `AuthorityCheckPort`, calendar (PL-13) | Postgres store, routed | `UnitsAsAt` (exists as port), unit events [AF-12] | `UnitEstablished`, `UnitEnded` [P] |
| D Placement | **Belonging** (per person) [ACC M-TDD-01 §6] | capacity, basis (act ref), period | Place, Transfer, EndBelonging | `MembershipCoveragePort` [ACC spec §7], `AuthorityCheckPort`, C1 inbox | C2 adapter (ACL), inbox | K-4, T-2, T-4 | — |
| E–G Forum | **Forum**, **Thread** (posts), **ModerationAct** [ACC design §3.3]; Idea (deferred) | forum state, post version, rules version, reason | CreateForum (on unit event), ReadForum, Post, Moderate, Challenge | `BelongingPort` (K-4), `ParticipationRulePort` (K-7), `ForumCoveragePort` (T-1), `AuthorityPort` (K-5) | in-process adapters to Organisation and Governance | — | forum notifications (later) |
| GOV enablers | (exists) Organ, Position, Tenure | `Day`, `UnitRef` | `AuthorityCheck`, `OfficeCoverageAsAt`, `ParticipationRuleAsAt` | `UnitsAsAt` | Postgres store (S3-1c) | K-5, T-1, K-7 answer types | — |
| H Newsletter | **Series**, **Issue**, **Dispatch**, **Preference** [ACC design §2.2] | inclusion basis, contact slot ref | CreateSeries, SendIssue, OptOut, Resubscribe | K-4, K-7, T-2, T-4, K-5, mail provider | provider ACL | — | delivery outbox |

**Not proposed:** a shared kernel, shared tables, a Forum member list, a stored "is moderator" flag, a Forum-side authority model.

---

## 10. Story map

```
                Identity        Membership entry         Organisation              Governance             Forum
Milestone F1:   ID-01, ID-02    (P-1 chooses)            ORG-01..ORG-07            GOV-01..GOV-03,        FOR-01..FOR-06
                                MEM-A01..A03 | MEM-I01..I03                        GOV-K7
Enablers:       —               —                        ARCH-01 (guard; BEFORE    S3-1c close, S3-1e     ARCH-02 (guard), AF-11
                                                         ORG-08), AF-12            (wiring), AF-11
Order:          ID-02 (Platform adapter) then ID-01 consumers; S3-1d → S3-1e → MEM-A02; ARCH-01 → ORG-08 (K-4)
Later (F2/N1):  —               —                        ORG-08 directory, T-2/T-4 —                      COM-01..COM-06 (Newsletter)
```

---

## 11. Draft user stories

Each story keeps the commission's fields; "—" means not applicable. Acceptance criteria use Given/When/Then.

### Group A: trusted identity

#### DRAFT-ID-01: know who is signed in, as this organisation's person
- **Backlog:** PBDIGIT-349 (I-4); register ID-05.
- **Outcome:** every member-facing act knows the acting member without guessing.
- **Story:** *As a member, I want the platform to recognise me as myself in my organisation, so that what I read, post or declare is attributed to me and nobody else.*
- **Rules:** D-200 (I-TDD-02 §7), D-244, D-327; plan DD-1 … DD-8.
- **Acceptance:**
  - Given an account bound to organisation O with reference R, when an O-context asks `ActingRef::for(O)`, then the answer is `Bound(R)`.
  - Given an account with no binding in O, then `NotBound`, and **no reference or binding is created** (DD-1).
  - Given Identity cannot answer, then `Unavailable` and the act is refused (DD-5).
  - Given two of O's references point at one Person, then `Ambiguous` and refused (DD-6).
  - Given a binding in organisation P, when O asks, then `NotBound` (isolation).
- **Data ownership:** Identity (bindings).
- **Contract:** K-8 R-1.
- **Security and privacy:** never e-mail matching (ID-06); returns only O's R; no other organisation's data.
- **Dependencies:** D-327 (met); I-4 authorisation (**P-3**).
- **Failure and refusal cases:** `NotSignedIn`, `AccountNotActive`, `NotBound`, `Ambiguous`, `Unavailable` → refused.
- **Audit:** — (read-only).
- **Tests:** application unit tests for each answer; PostgreSQL against `identity_bindings`; architecture (single writer, no minting).
- **Exit:** plan I-4 §6 acceptance criteria with evidence; independent review.
- **Open decisions:** P-3 only.
- **Out of scope:** the organisation picker UI (P-14); production use (D-244 (4)).

#### DRAFT-ID-02: enter an organisation only when bound
*Boundary with ID-01 (2026-11-20):* ID-02 is the **Platform-side adapter** (`IdentityBindings::isBound`); ID-01 is the **organisation-context `ActingRef`**. Same Identity answer, two consumers; both are in one I-4 plan, with ID-02's RED first (plan task 5).
- **Backlog:** PBDIGIT-349 (I-4 `IdentityBindingsAdapter`).
- **Outcome:** Platform's "is this account bound here?" stops always answering "no".
- **Story:** *As a member, I want to enter my organisation's workspace once I have redeemed my claim, so that I can reach my forums.*
- **Rules:** plan DD-8; D-235.
- **Acceptance:**
  - `Bound` → `isBound` true;
  - `NotBound` or `Ambiguous` → false;
  - `Unavailable` → `BindingsUnavailable` (refused, not "false").
- **Tests:** `IdentityBindingsAdapterTest` (plan task 5).
- **Exit:** as the plan.
- **Dependencies:** as ID-01.
- **Other fields:** as ID-01.

### Group B: membership entry (two alternatives; **P-1 chooses**; neither is selected here)

#### Alternative B-1: online application (MEM-07)

**DRAFT-MEM-A01: submit an application**
- **Backlog:** MEM-07, MEM-08.
- **Outcome:** a person can ask to join.
- **Story:** *As an applicant, I want to submit a membership application to the organisation, so that a competent body can decide on it.*
- **Rules:** D-2 (application outside the Member); D-207 (no belonging from an application); Revision 1.3 §10.1 (states Draft → Submitted …).
- **Acceptance:**
  - Given a signed-in, bound person (ID-01), when they submit, then an application is recorded as pending and **no membership and no belonging exist**.
  - Given they are not bound, then refused.
- **Data ownership:** Membership.
- **Contract:** —.
- **Security and privacy:** the application reveals political affiliation (**L-1**); visible only to the applicant and to holders of the step competences.
- **Dependencies:** ID-01; **A-1** (procedure ownership), **B-1** (return, amend, withdraw), **B-2** (may steps be "not required").
- **Failure and refusal cases:** unbound, cross-organisation, duplicate pending application (rule open, **[PD]**).
- **Audit:** submission recorded with time and declarant R.
- **Tests:** domain (application states), application (refusals), PostgreSQL, isolation.
- **Exit:** A-1, B-1, B-2 decided; acceptance criteria proven.
- **Open decisions:** A-1, B-1, B-2.
- **Out of scope:** payment, card (MEM-10), notifications.

**DRAFT-MEM-A02: decide an application by a designated body**
- **Backlog:** MEM-07, MEM-09.
- **Outcome:** admission is legitimate.
- **Story:** *As the admitting body, I want to admit or reject an application, naming a unit where I am competent, so that the person becomes a member with a recorded basis.*
- **Rules:** D-149 (nobody until designated); D-163 (explicit term); D-172 (placement only where the designation includes it); D-210 §6 (`admit-member` + `place-member(unit)`, one logical request).
- **Acceptance:**
  - Given no designated admitting body, when anyone tries to admit, then K-5 is `Undetermined` and **the application stays pending** (nothing recorded).
  - Given a designated body and a term, when it admits, then `Admit` is recorded, a C1 event is emitted, and the admission-act message is sent.
  - Given `place-member` is not authorised, then the member belongs to the root unit (D-114, D-172).
- **Data ownership:** Membership (Admit); Organisation (belonging).
- **Contracts:** K-5; C1; admission-act message (**G-1, G-2**).
- **Privacy:** the decision record is visible to the decider and the applicant; others per P-4.
- **Dependencies:** S3-1d (K-5), S3-1e (wiring), S4 (receiver).
- **Failure and refusal cases:** `Unknown` → waits; no term → refused (release 1).
- **Audit:** the decision provenance (actor, six fields, declaration ref) [ACC].
- **Tests:** existing kernel tests plus application tests with a K-5 double; contract test for the message once specified.
- **Exit:** proven; reviewed.
- **Open decisions:** **C-2**, **G-3** (keep the requested unit when placement is `Undetermined`?), **Q-207**.
- **Out of scope:** procedure versioning (MEM-08) beyond what A-1 decides.

**DRAFT-MEM-A03: see my own application's status**
- **Backlog:** MEM-12.
- **Story:** *As an applicant, I want to see where my application stands, so that I know what happens next.*
- **Rules:** P-14 (read contract before screen).
- **Acceptance:** only the applicant (via R-1) and step-competent holders can read it.
- **Dependencies:** ID-01, A01.
- **Exit:** read contract accepted; then screen.
- **Other fields:** as A01.

#### Alternative B-2: attested import of an existing register (MEM-16)

**DRAFT-MEM-I01: record an attested register entry**
- **Backlog:** MEM-16; P-O-1 row 5c.
- **Outcome:** an existing organisation's members are in the ledger with honest provenance.
- **Story:** *As the attester designated by the organisation, I want to import each member of our existing register with its source, so that our members are recognised without re-applying.*
- **Rules:** D-177 §3 (an attested import **without a term** is allowed and **starts lapsed**); D-160 (existing organisations join after cutover, gates C-1 … C-10); `Provenance::attested(source, importer, note)` [V].
- **Business consequence of the existing rule [I]:** **an entry imported without a term is lapsed, so under the D-161 default its member can read forums but not post or receive newsletters.** A useful import must carry each member's term, or a later Renew is needed.
- **Acceptance:**
  - Given an attested entry with a term, when imported, then a membership with attested provenance exists and C1 is emitted.
  - Given an entry without a term, then it is recorded as "no term recorded", lapsed.
  - Given the same source row imported twice, then nothing duplicates (idempotency key **[PD]**).
- **Data ownership:** Membership.
- **Contracts:** C1.
- **Security and privacy:** a register is special-category data for parties (**L-1**); lawful basis for transfer into PublicDigit **[LQ]**.
- **Dependencies:** **who may attest** (no act kind exists, **[PD] P-1**); cutover gates C-1 … C-10 (D-160).
- **Failure and refusal cases:** malformed row → refused with reason; organisation not on the ledger → refused.
- **Audit:** source, importer, note, time [ACC Provenance].
- **Tests:** kernel (exists); application (idempotency, refusal); PostgreSQL batch.
- **Exit:** proven.
- **Open decisions:** attester authority; evidence required; per-row vs whole-batch atomicity; idempotency key.
- **Out of scope:** importing fee history (Finance), importing placements (see I03).

**DRAFT-MEM-I02: link an imported member to their own person**
- **Backlog:** PBDIGIT-349 (I-2 claims), ID-06.
- **Story:** *As an imported member, I want to claim my membership with a code, so that my account is linked to my membership without anyone matching my e-mail.*
- **Rules:** I-2 claims are issued under Governance `manage-claims` (D-196); I-3 redemption; **never e-mail matching** (ID-06).
- **Acceptance:**
  - Given an imported membership holding reference R, when a claim for R is issued and redeemed, then the account is bound to R.
  - Given two register rows for the same person, then **[PD]** (merge is an Identity matter, §18 of I-TDD-02).
- **Dependencies:** S3-1d (`manage-claims` authority), I-4.
- **Open decisions:** duplicate and ambiguous identities; who issues claims; how codes reach people (contact data **[LQ]**).

**DRAFT-MEM-I03: import outcome report**
- **Story:** *As the attester, I want a report of accepted, refused and ambiguous rows, so that nothing is silently lost.*
- **Rules:** none accepted yet **[PD]**.
- **Acceptance:** every row has exactly one outcome with a reason.
- **Privacy:** the report contains personal data; access per P-4.

#### Staged combination (for consideration only)
Import first (existing organisations, D-160 cutover), application later (new joiners). **This is an alternative, not a recommendation of a business choice.** Its cost: two entry designs; its benefit: existing organisations are not blocked by the open A-1, B-1 and B-2. Comparison in §13 P-1.

### Group C: organisation structure

**DRAFT-ORG-01: the root unit is real**
- **Backlog:** ORG-02, ORG-03.
- **Story:** *As a member, I want my organisation to have its top unit from the day it registered, so that I always belong somewhere.*
- **Rules:** D-114, D-276, D-280 (root id = UUID v5 of the organisation id), D-336 (pre-registration days refused, PL-13).
- **Acceptance:**
  - Given organisation O, when S4's store is created, then the root unit id equals the interim adapter's id (one contract test, D-280).
  - Given a day before O's registration, then `UnitsAsAt` refuses (D-336 (3)).
  - The interim adapter is retired in the same commit (D-276).
- **Dependencies:** PL-13 calendar.
- **Tests:** `UnitsAsAtContractTestCase` + the D-336 case, against both adapters.

**DRAFT-ORG-02: establish a unit below the root**
- **Backlog:** ORG-02.
- **Story:** *As the designated structural body, I want to establish Ward 4 under District 2, so that its members get a ward forum.*
- **Rules:** D-154 (1) (nobody until designated), D-167.
- **Acceptance:**
  - Given no designated structural body, then K-5 `Undetermined` and nothing is created.
  - Given a designated body, then the unit exists from its effective date, `UnitsAsAt` includes it, and a unit-established fact is published [AF-12].
- **Data ownership:** Organisation.
- **Contracts:** K-5, `UnitsAsAt`, unit event [AF-12].
- **Failure and refusal cases:** parent not active on the date → refused; `Unknown` → waits.
- **Audit:** the act's basis (K-5 answer stored, G4).
- **Tests:** domain (hierarchy, periods), application (authority), PostgreSQL, the contract test.
- **Open decisions:** none beyond AF-12 (architecture).
- **Out of scope:** area rules (§51), Reference Geography coverage (P-5).

**DRAFT-ORG-03: end a unit** (history kept; forum archived; offices end per D-145)
- **Rules:** D-145, design §3.4.
- **Acceptance:** the unit stops in `UnitsAsAt` after the end; existing belongings **[PD]** (what happens to members of an ended unit is not stated in the inspected texts; verify before planning).

**DRAFT-ORG-04: move a unit** (re-parent): **deferred** unless you want it in F1. Readers change from the effective date (design §3.4).

### Group D: member placement

**DRAFT-ORG-05: everyone belongs somewhere (root default)**
- **Rules:** D-114, D-172.
- **Acceptance:** given a member in force with no placement act, `BelongingWithAncestorsAsAt` returns the root unit, labelled "platform default (D-114)" (D-167 labelling).

**DRAFT-ORG-06: placement at admission**
- **Rules:** D-210 §6; M-TDD-01 §6.
- **Acceptance:**
  - Given an admission-act message naming Ward 4 with `place-member` authorised, then a belonging in Ward 4 exists with that act as basis, idempotent on the admission fact id.
  - Until applied, the root default holds.
- **Open decisions:** **G-1, G-2** (schema, how the answer travels), **G-3** (requested unit retention), **C-2**.

**DRAFT-ORG-07: transfer by a designated body**
- **Backlog:** ORG-05.
- **Rules:** D-79, D-154 (2); M-TDD-01 §6 (end one belonging and start another, same date, one write; membership identity unchanged).
- **Acceptance:**
  - Given a designated body, when it transfers a member from Ward 4 to Ward 5 on date d, then exactly one belonging is effective on every date, and history keeps both.
  - The member's forum access changes from d (design §3.2).
- **Open decisions:** **A-4** (who owns the transfer request: Organisation or Membership), **A-8** (future-dated transfers), whether a member may hold several belongings (D-118 says one geographic belonging per date by default).

**DRAFT-ORG-08: K-4 answers** (enabler for the Forum)
- **Rules:** M-TDD-01 K-4; spec §7.
- **Acceptance:**
  - `BelongingWithAncestorsAsAt(p, τ)` returns belonging + ancestors + `inForce` / `suspended` from **C2 at the same τ**;
  - C2 refusal → K-4 refusal, **never "not a member"**;
  - a membership ended → belonging stops counting after the coverage end; history kept (MI-5);
  - suspension → belonging unchanged.
- **Tests:** MI-5, T2-5, contract tests with C2 doubles that refuse; PostgreSQL; **ARCH-01 first**.

**DRAFT-ORG-09: T-2 non-member capacities** (guests, workers). **Enabling for F1 only if guests must read forums;** essential for S6 (D-213). **[PD]** whether F1 includes guests.

**DRAFT-ORG-10: T-4 delivery contact**: S6 only.

**DRAFT-ORG-11: member directory**: **deferred** (ORG-07; **B-5**, L-1).

### Group E: Forum access and reading

**DRAFT-FOR-01: a forum for every unit**
- **Rules:** D-150, D-152; design §3.3, §3.4.
- **Acceptance:**
  - Given a unit established, then exactly one forum exists for it, **read-only**.
  - Given the unit ends, then the forum is archived (read-only, kept).
- **Dependencies:** **AF-11, AF-12**.
- **Tests:** domain (states); application (idempotent creation on a repeated event, D-333 pattern).

**DRAFT-FOR-02: read my unit's forum and those above it**
- **Story:** *As a member of Ward 4, I want to read the Ward 4, District 2 and organisation forums, so that I follow discussions that concern me.*
- **Rules:** D-152, D-161 (lapsed and suspended still read), D-207 (applicants only if placed as Guest).
- **Acceptance:**
  - Given belonging in Ward 4 at τ, then Ward 4, District 2 and root forums are readable; Ward 5's is not.
  - Given the member is suspended, then reading still works.
  - Given the membership ended before τ, then nothing is readable.
- **Contracts:** K-4 (+ T-2 if ORG-09).
- **Privacy:** forum content is visible only to eligible readers; pseudonyms per rules, default real names (D-55).
- **Failure and refusal cases:** K-4 refused or unavailable → **deny** (never "allow").
- **Tests:** application with K-4 doubles (allow, refuse, unavailable); ARCH-02.

**DRAFT-FOR-03: safe denial when upstream cannot answer**
- **Acceptance:** every combination of K-4, T-1, K-7 or K-5 being refused or unavailable produces a denial, and the read or post leaves no trace.
- **Tests:** an exhaustive matrix (application layer).

### Group F: posting

**DRAFT-GOV-K7: Governance supplies the participation rule** (enabler)
- **Backlog:** GOV-07 (scheduling, **P-2**).
- **Rules:** D-168; M-TDD-01 K-7 row; GQ-2, GQ-3 [ACC].
- **Acceptance:**
  - Given no written rule recorded, then K-7 answers "platform default (D-161)", labelled.
  - Given τ beyond `governanceClosedThrough`, then refused, **never the default**.
  - T-1, K-5 and K-7 at one τ read one boundary.
- **Out of scope:** recording written participation rules (RuleProvision, plan §3 "Out"), unless P-2 says otherwise.

**DRAFT-FOR-04: post in an open forum**
- **Story:** *As a member in good standing, I want to post in my unit's open forum, so that I take part in its discussion.*
- **Rules:** D-150, D-153, D-161, D-168.
- **Acceptance:**
  - Given read ∧ forum open (T-1 covered) ∧ K-7 allows (default: in force and not suspended), then the post is recorded with the rules version and author R.
  - Given suspended, lapsed, a guest, or an applicant (default rule), then refused.
  - Given the forum is not covered, then refused ("read-only").
  - **A refused post records nothing** (no partial acceptance).
- **Contracts:** K-4, K-7, T-1.
- **Audit:** the post with its basis (the answers used).
- **Tests:** application matrix; PostgreSQL; idempotency of a repeated submit.

### Group G: moderation

**DRAFT-GOV-01: is this forum covered by a moderator?** (T-1 enabler)
- **Tests:** T1-1 … T1-7. **Note:** T-1 returns no holder identity (T1-7).

**DRAFT-GOV-02: may this person moderate this forum?** (K-5 `moderate(forum)` enabler)
- **Tests:** GQ-1, GQ-3; the S3-1d race noted in guide `governance/16` [R].

**DRAFT-GOV-03: a committee designates a moderator**
- **Story:** *As a competent committee, I want to appoint a moderator for the Ward 4 forum at a sitting, so that the forum opens under legitimate moderation.*
- **Rules:** D-150, D-157, D-167, D-337 (no office after a recorded committee end).
- **Existing:** `CreatePosition(forumModerator(forumRef))`, `StartTenure` [V S3-1b].
- **Acceptance:**
  - Given a valid tenure from d, then T-1 is covered from d, and the forum is open from d.
  - Given the tenure ends, then read-only from the end.
  - **An administrator without a tenure cannot open a forum** (design §4 "Admin role ≠ moderator").
- **Dependency:** **AF-11** (a valid `forumRef`).

**DRAFT-FOR-05: hide a contribution, with a reason**
- **Rules:** D-53 as D-167; design §3.3 (hide, restore, lock; history never deleted).
- **Acceptance:**
  - Given K-5 `Authorised` at the act time, then the post is hidden, the act stores reason and basis, and the original stays in history.
  - Given `NotAuthorised` or `Unknown`, then refused.
- **Audit:** reason, actor R, basis, time. **Scope beyond that: Q-BR5 / P-5.**

**DRAFT-FOR-06: challenge a moderation act**
- **Rules:** D-167 (recorded and waits for the body the rules name); D-71 (a pending challenge changes nothing).
- **Acceptance:** the challenge is recorded; the act stands; no reviewer is assumed.
- **Contract:** **[U-REL]**. **Deferrable** from F1 if you accept "recorded only".

### Group H: Newsletter (later milestone; high level only)

| Draft | Story (short) | Key rules | Contracts |
|---|---|---|---|
| COM-01 | a committee creates a series for a scope, naming its editor office and any extra capacities | D-58, D-213, design §2.2 | K-5, AF-11 (seriesRef) |
| COM-02 | the editor drafts an issue with a purpose declaration | D-59 | — |
| COM-03 | the editor sends: one τ snapshot = K-4 scope ∩ K-7, plus T-2 named capacities without the standing filter, minus per-series opt-outs | D-151, D-161, D-213, M-TDD-01 §7 | K-4, K-7, T-2, K-5 |
| COM-04 | delivery resolves the contact at each attempt, never the login address | D-216 T-4 | T-4 |
| COM-05 | a member opts out of one series and re-subscribes; editors see counts only | D-151 | — |
| COM-06 | provider failures retry only non-accepted records; nothing accepted is resent | M-TDD-01 §7 table | provider ACL |

**Launch condition:** COM-03 / U-3 counsel (legal basis), retention [LQ]. **The legacy newsletter stays frozen** (D-310, D-312) and is not extended. **None of this may delay F1.**

### Enablers (architecture, not business stories)

- **DRAFT-ARCH-01 = PBDIGIT-398, S4 part:** rules O-1 … O-3, planted cases PC-1 … PC-5, PC-10, PC-11 (§8.3).
- **DRAFT-ARCH-02 = PBDIGIT-398, S5/S6 part:** rules D-1 / C-1, PC-6 … PC-9, PC-11.
- **DRAFT-ARCH-03:** specify AF-11 and AF-12 contracts (§8.4) before S4 and S5 plans.
- **DRAFT-ARCH-04:** the joint-τ rule for consumers of two producers (§8.2 open point) in the S5 design.

---

## 12. Development direction and first RED tests

| Stage | Content | State | First RED | Gate to start |
|---|---|---|---|---|
| **0** | S3-1c F-01 correction | **authorised, in progress (Session A)**; re-review pending | written (BR-A1 … A6, races) [R] | — (not touched here) |
| **1** | **S3-1d**: K-5, T-1 (**and K-7 if P-2 = option C**), boundary consumers | needs **P-3** | T1-5 (boundary refusal) and GQ-1 first; then T1-3, T1-4, T1-6, T1-7, GQ-3 | S3-1c accepted |
| **1A** | **I-4** (parallel) | needs **P-3** | plan I-4 task order (each RED shown) | D-327 (met) |
| **1B** | **S3-1e** wiring Membership's `AuthorityCheckPort` (**on the critical path:** MEM-A02 admission and every Membership act need it) | plan exists in S3-1 | contract test against D-238 | S3-1d |
| **2** | membership entry (A or I) | needs **P-1** + its open decisions | per chosen group | P-1 |
| **3a** | **ARCH-01 guard** | proposal | PC-1 … PC-5 | S4 go |
| **3b** | root unit from S4 store + D-336 refusal + PL-13 | proposal | contract test D-280 against S4; pre-registration case | S4 go |
| **3c** | units below root (ORG-02, ORG-03) + unit events (AF-12) | proposal | "no designated body → nothing created" | ARCH-03 |
| **3d** | belonging, root default, admission placement, transfer (ORG-05 … ORG-07) | proposal | MI-5; "one effective belonging per date" | G-1 … G-3, A-4, A-8, C-2 |
| **3e** | **K-4** (ORG-08) via `MembershipCoveragePort` (ACL) | proposal | "C2 refusal → K-4 refusal, never not-a-member"; T2-5 | 3a, 3d |
| **4** | **K-7** | **P-2** | GQ-2 | per P-2 |
| **5a** | **ARCH-02 guard** | proposal | PC-6 … PC-9 | S5 go |
| **5b** | Forum identity and lifecycle (FOR-01) | proposal | "unit established → one read-only forum" | AF-11, AF-12 |
| **5c** | reading (FOR-02, FOR-03) | proposal | denial matrix | 3e |
| **5d** | posting (FOR-04) | proposal | "suspended → refused, nothing recorded" | 4, 1 |
| **5e** | moderation (GOV-03 usage, FOR-05) | proposal | "admin without tenure → refused" | 1, AF-11 |
| **5f** | challenge (FOR-06) | proposal or deferred | "challenge recorded; act stands" | P-5 |
| **5g** | read contracts, then screens (P-14) | proposal | contract tests | 5c … 5e |
| **6** | Newsletter S6 | later | ARCH-02 for Communication; MI-6; T4-1 … T4-5 | S4 T-2/T-4, K-7, counsel |
| **∥** | Reference Geography P-1, P-3, data, signed baseline | independent | — | **not on F1's path** (D-147) |

**Test levels:** domain (pure PHP) → application (with port doubles that also refuse and are unavailable) → port contract tests run against both the double and the real adapter → PostgreSQL (routed, isolated cluster) → concurrency where an accepted gate demands it (T1-5, D-337 style) → architecture guards → **one end-to-end journey** test once F1 is complete (§15). **No accepted test or guard is weakened.** No test was run for this document.

---

## 13. Essential, enabling, deferrable

| Class | Items |
|---|---|
| **Essential for F1** | ID-01, ID-02; one entry route (A or I); ORG-01, ORG-02, ORG-05 … ORG-08; GOV-01 … GOV-03, GOV-K7; FOR-01, FOR-02, FOR-03, FOR-04, FOR-05 |
| **Enabling** | S3-1c close; S3-1e; ARCH-01 … ARCH-04; PL-13 calendar |
| **Deferrable** | ORG-03 (end unit; unless needed), ORG-04 (move), ORG-09 (guests; **[PD]**), ORG-11 directory, FOR-06 (if "recorded only"), ideas and supports, committee forums (D-56), notifications, widening Q-D1 … Q-D5, all of Group H, Reference Geography integration (P-5) |

---

## 14. Principal decision register

### P-1: how members enter the ledger first
- **Significance:** without it the Forum has no members (AF-04).
- **Constraints:** D-149, D-160 (existing organisations after cutover C-1 … C-10), D-163 (release-1 admission needs an explicit term), D-177 §3 (attested history without a term is lapsed), ID-06 (no e-mail matching).

| Option | Source | Consequences | Blocks until decided |
|---|---|---|---|
| A: online application first | MEM-07; Revision 1.3 §10 | needs A-1, B-1, B-2, C-2, Q-207 first; suits new organisations; existing ones wait | Group B-1 |
| I: attested import first | MEM-16; D-177 §3; `Provenance::attested` | needs an attester authority (no act kind exists), evidence rules, duplicate handling, cutover gates, lawful-basis advice; **without terms, imported members are lapsed (read-only)** | Group B-2 |
| A + I staged (alternative) | — (not in records) | both designs; existing organisations unblocked earlier | both |

- **Recommendation (analysis, not a decision):** the choice depends on the first customers. If they are existing parties with registers, I is on their critical path; if they are new organisations, A is. **The records do not say who the first customers are.**

### P-2: where K-7 is built
- **Significance:** without it, nobody can post (AF-09).
- **Constraints:** D-168 (default accepted), GQ-2, GQ-3 (semantics accepted), S3-1 plan line 47 (K-7 out of S3-1) vs line 71 (S3-1d must prove GQ-2, GQ-3).

| Option | Consequences |
|---|---|
| A: a bounded K-7 before S5 (its own small slice) | S5 not delayed; written-rule recording stays in S3-2 |
| B: S5 waits for the full S3-2 | longer path; K-7 arrives with mandate events and delegation |
| **C (new, X-6): K-7 query inside S3-1d** | resolves the plan's own inconsistency; S3-1d's scope grows by one query; needs a plan amendment |

- **Recommendation:** C or A are technically equivalent for the Forum; C also repairs the plan. **Your choice.**
- **Affects:** GOV-K7, FOR-04, COM-03.

### P-3: authorise S3-1d and I-4 (after S3-1c acceptance)
- **Constraints:** D-244 (2) for I-4; D-337 (3) excludes S3-1d today.
- **Options:** authorise both, one, or neither.
- **Consequences:** they are independent of each other; both are on F1's path.
- **Blocks:** Groups A, F, G.

### P-4: visibility and the directory (B-5), with counsel (L-1 … L-4)
- **Constraints:** D-101, D-151 (editors see counts only), D-166 (staff only by case grant), D-55 (pseudonyms per rules).
- **Options from records:** B-5 "directory fields; opt-in listing" (Revision 1.3); otherwise none written.
- **Questions for counsel before launch:**
  1. Is party membership, and are forum posts, special-category data here, and on what basis is it processed?
  2. Who may see member lists, placement and posts?
  3. Retention for posts, moderation acts and dispatch records.
  4. The transfer basis for importing an existing register (P-1 I).
- **Blocks:** launch; ORG-11; MEM-A03 visibility detail. **Not development of F1** if F1 shows no directory.

### P-5: moderation audit scope (Q-BR5)
- **Constraints:** D-53 as D-167, D-71; Revision 1.3 CH-35 interim reading (Q-BR5 should not block an explicit request contract).
- **Options from records:** clarify whether BR-5 binds Deliberation; whether moderation acts go to the Audit capability.
- **Minimum regardless:** the act's own record (reason, actor, basis, time) [ACC design §3.3].
- **Blocks:** FOR-05's audit row beyond the minimum; FOR-06.

### P-6: placement rules
- **Items:** C-2 (MBR-044 automatic placement vs D-172); G-1 … G-3 (admission-act message; G-3 may need a decision under Q-207); A-4 (Organisation [PRO] or Membership owns transfer requests); A-8 (held future-dated requests [PRO] or same-date only); several belongings (D-118 default one per date).
- **Source:** Revision 1.3 §20.0.1, :1082 … :1106.
- **Blocks:** ORG-06, ORG-07.

---

## 15. First end-to-end Forum milestone (F1), definition

**F1 is reached when, in development and test, on a routed organisation database:**
1. a person signed in and bound (ID-01) is a member (entry route per P-1), in force;
2. they belong to Ward 4 under District 2 (by an act or a default), as K-4 answers at τ;
3. a competent committee has appointed a moderator for the Ward 4 forum (GOV-03), so T-1 says covered;
4. the member reads Ward 4, District 2 and root forums, and not Ward 5's;
5. the member posts in Ward 4; a suspended member's post is refused and leaves nothing;
6. the moderator hides a post with a reason; an administrator without a tenure cannot;
7. when Governance or Organisation cannot answer for τ, every read and post is denied (**the first end-to-end test to write**);
8. all architecture guards pass (incl. ARCH-01, ARCH-02); one end-to-end test proves 1 … 7;
9. guides and evidence exist; **an independent review and your acceptance** close it.

**F1 is not production.** Production additionally needs Milestone 2 items (`DEVELOPMENT-STATUS.md` §E) and counsel (P-4).

---

## 16. Explicitly out of scope

- public or anonymous forum reading, guest posting, topics, feeds, following (Q-D1 … Q-D5, PBDIGIT-347);
- committee forums (D-56; deferred release-scope boundary);
- ideas and supports (unless you add them to F1);
- forum notifications (N-1, N-2, A-5, Q-158);
- membership card (MEM-10), fees (Finance), directory (ORG-11);
- area rules (§51) and Reference Geography coverage (P-5, K-9);
- any extension of the legacy newsletter or legacy committee code;
- outside newsletter subscribers (D-57);
- any automatic content policing (D-59).

---

## 17. Risks, assumptions, unresolved matters

| # | Item | Kind |
|---|---|---|
| RK-1 | AF-11 and AF-12 left unspecified → S4 and S5 plans stall or invent contracts | architecture gap |
| RK-2 | the S3-1 plan's K-7 inconsistency (X-6) left standing → S3-1d cannot meet its own gates | plan defect [V] |
| RK-3 | attested import **rows without a term** → those members are lapsed and cannot post (D-177 §3 + D-161). **Verified 2026-11-20:** `Member::decideAdmit` accepts attested provenance **with** a finite term or `TimePoint::infinity()`, so rows with a term import in force. A register data-quality requirement, not a route decider | [V] (handler-level enforcement [U]) |
| RK-4 | the joint-τ rule across two producers is not written (§8.2) | tactical gap |
| RK-5 | **Verified:** D-118 = one geographic member belonging per date by default; wing belongings and non-member capacities are additional; written rules may allow more. Whether wings exist in release 1 is [U] | [V] |
| RK-6 | **Partly verified:** D-121 (accepted) defines "awaiting placement"; the fallback "nearest active higher unit" is in the PROPOSED Governance tactical model (:1445). Confirm for release 1 (package §B.4) | [V] / [PD] |
| RK-7 | self-authored review chain (QA-11): this blueprint and its sources share a model family | process |
| RK-8 | Membership ledger-clock PO-8 non-conformance (M-TDD-01 §5.5): whether D-209 closed it was not re-verified here | [U] |
| A-1 | assumption: the first Forum customers can be served in development and test before production gates close | assumption |

---

## 18. Sources

- Decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`: D-53, D-57, D-58, D-79, D-101, D-114, D-142, D-147, D-149 … D-154, D-158, D-160, D-161, D-167, D-168, D-172, D-177, D-207, D-210, D-213, D-215, D-216, D-266, D-276, D-280, D-336, D-337.
- `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` §5 (D-214).
- `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` §4, §6 … §14 (D-210).
- `docs/publicdigit/architecture/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md` §9, §10 gates (D-215, D-216).
- `docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md` §4, §6, §7, §9.
- `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` §2, §3, §4 (D-158).
- `docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md` §3 (D-177).
- `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.3.md` §10, §11, §20.0.1, :1058 … :1106 (working reference, D-290).
- `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` lines 36 … 72.
- `docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md` §1 … §6.
- Code [V]: `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php`, `…/PublishedLanguage/*`, `app/Contexts/Membership/Domain/Organisational/Provenance.php`, `app/Contexts/Governance/Domain/Organisational/PositionKind.php`, `app/Contexts/Organisation/Application/Published/RootUnitIdentity.php`, `tests/Architecture/MembershipLedgerIsolationTest.php`, `tests/Architecture/ArchitectureRatchetTest.php`, `tests/Architecture/baselines/published-language.json`.
- The 2026-11-20 review, PBDIGIT-398, guide `developer_guide/architecture/03`.
