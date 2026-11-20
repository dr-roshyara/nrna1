# Geographic Membership Forum: product delivery review and architecture fitness assessment

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | read-only review (product delivery + strategic DDD + architecture fitness). **No code, migration, decision or backlog status was changed by it.** |
| **Commissioned by** | the Principal, 2026-11-20 ("Additional Mandatory Review — Strategic DDD, Context Map and Architecture Fitness", with the instruction to focus on Newsletter, Membership Forum, Membership and Geography) |
| **Reviewer** | Claude (Opus 5.5), acting as Senior DDD architect and reviewer. **Not independent of the platform's earlier self-authored designs in the sense of QA-11**: same model family as their authors. It is independent of Session A's current S3-1c work (it did not touch it). |
| **Authority** | **none.** It recommends. The decision record (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`), the Strategic DDD Baseline v1.1 (D-214) and the release-1 blueprint (D-215, D-216) win where they differ. |
| **Repository state reviewed** | branch `election-flow-updated`, HEAD `d89c16416`, plus Session A's **uncommitted** S3-1c F-01 correction (D-337) as described in `.claude/sessions/2026-11-20.md` (read, not run) |
| **Story** | none applies to the review itself; the one piece of discovered work is filed as **PBDIGIT-398** |

---

## 0. Reviewer's disagreements and clarifications (written first, as instructed)

I agree with the commission's intent and with its three-way interpretation (§4 of the commission: *implementation incomplete* vs *contract wrong* vs *architecture gap*). I disagree with, or must clarify, six points. None reopens an accepted decision.

| # | The commission says | The accepted record says | Effect on this review |
|---|---|---|---|
| X-1 | Read-only: "no documentation change … commit" (§12); the Principal's covering instruction says implement test-first and commit each step | **EP-01** (`.claude/CLAUDE.md`): implementation needs an approved plan; `DEVELOPMENT-STATUS.md` §F: "no Governance S3-1c … S3-1e, no Organisation S4 … without your explicit go" | **I treat the review as Step 1** and commit *only* this report, its guide and one backlog item (the covering instruction overrides §12 for documentation). **No implementation slice is started**: none of the slices the Forum needs is authorised, and "accept the recommendations written previously" does not name one. §9 gives the plan-ready sequence for your go. |
| X-2 | "Forum / Communication" as one department | Forum is **Deliberation**; Newsletter and notifications are **Communication** (D-214 §3; D-158 §4) | Kept as two contexts throughout. |
| X-3 | "Governance consumes the accepted Organisation-published **geographic identity** contract" | **"Governance never reads the map"** (D-210 §4). Governance consumes Organisation's **units** (`UnitsAsAt`, D-276), not geography | Assessed against the accepted rule. |
| X-4 | "Geographic Membership Forum" | **Release 1 forums are per organisational unit** (ward, district, root unit), with every member in the root unit by default (D-114, D-147, D-152). **Reference Geography is not a dependency of Forum or Newsletter in release 1** (D-147; guide `architecture/02` rule 5) | "Geographic" here means *the organisation's own territorial units*. Official geography only labels those units later (P-5). This matters for planning: **Reference Geography data is not on the Forum's critical path.** |
| X-5 | "Organisation owns … its relevant published membership facts" | Organisation owns **belonging**; **standing stays Membership's**, passed through K-4 at the same τ (D-214 §5 row 4, D-161, D-210) | The commission's later text (§4) says the same; I use the accepted wording. |
| X-6 | "use the original review prompt together with this addendum" | The original Product Delivery Review prompt is **not in the repository** (searched `docs/`, `.claude/`) | The product-delivery questions are answered from the addendum's own wording (§1, §8) and the register. If the original prompt asked for more, those items are not covered. |

---

## 1. Scope, method and limits

**Inspected:** `DEVELOPMENT-STATUS.md`; the register `implementation-roadmap.md` (all rows); Strategic DDD Baseline v1.1 §3–§5; decision rows D-53, D-79, D-101, D-114, D-142, D-147, D-150 … D-153, D-158, D-160, D-161, D-168, D-172, D-210, D-213, D-215, D-216; guides `architecture/01`, `architecture/02`; the S3-1c independent review; session logs 2026-11-18 … 2026-11-20; backlog PBDIGIT-350, 397.

**Code evidence collected by static scan** (commands reproducible; no database, no test run):
- every `use App\Contexts\X` inside `app/Contexts/Y` (cross-context import map, §4.1);
- `tests/Architecture/baselines/architecture-ratchet.json` (A-3 baselined violations) and `published-language.json`;
- `tests/Architecture/MembershipLedgerIsolationTest.php`, `GovernanceOrganisationalPurityTest.php`;
- `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` and its `PublishedLanguage/` types;
- `app/Contexts/Organisation/` (one file), `app/Contexts/ReferenceGeography/Application/`;
- `app/Services/NewsletterService.php` (legacy audience queries).

**Not done:** no test suite was run (the last verified results are in `DEVELOPMENT-STATUS.md` §D and the 2026-11-20 session log); no runtime probing; no review of the frontend; no legal analysis. Every "implemented" below means *code exists and the cited suite reported green on the cited date*, not *accepted* or *production-ready*.

---

## 2. Executive verdict (plain language)

**Can PublicDigit deliver the Geographic Membership Forum today? No.** Not because the design is wrong, but because four of the six links in the chain are not built yet.

Think of the journey as six handovers between departments:

```
Person ──► Member ──► placed in a unit ──► may read the unit forum ──► may post ──► a legitimate moderator
Identity   Membership   Organisation         Organisation (K-4)          Governance (K-7)   Governance (T-1, K-5)
 partly ✓    ✓ ledger,    ✗ not built         ✗ not built                 ✗ not built         ◐ offices modelled;
 (no sign-in  no way in                                                                          check not built
  link: I-4)  (MEM-07/16)
```

- **The architecture is fit for the product.** Each department owns the right fact, the contracts between them are named and accepted, and the rule that matters most (*the Forum and the Newsletter never decide membership or authority themselves*) is written down, and for the new membership ledger it is **already enforced by a test**.
- **The outcome is the first of your three cases: architecture correct, implementation incomplete.** We should finish the missing parts in the accepted order, not redesign.
- **Two things are not engineering work and need you:** how people get *into* the new membership ledger (online application MEM-07, or an attested import of an existing register MEM-16), and the privacy rules for who may see whom (ORG-07 / B-5, with counsel).

---

## 3. A. Strategic DDD assessment

| Context | Responsibility (accepted) | Does the code respect it? | Finding |
|---|---|---|---|
| **Identity** | the person, account, organisation PersonRef, claims; never membership or authority (XD-3a, D-200) | yes for the new model (`IdentityG0ArchitectureTest`, `IdentityBindingSingleWriterTest`) | the missing link is **I-4** (signed-in session → organisation PersonRef); plan `docs/plans/20261118-2036-identity-i4-…-plan.md`, not authorised (AF-03) |
| **Membership** | the membership lifecycle ledger and standing (D-163, D-177, D-287) | yes for `…/Organisational`: published language C1 (`MembershipCoverageResolved`) and C2 (`CoverageKnownAt`), with `inForce` and `suspended` intervals as D-161 requires (`CoverageKnownAt.php:98-99`) | the ledger has **no entry path** (AF-04) |
| **Reference Geography** | official geography; not organisation units (D-80, D-93, D-226) | yes: a named published language (`GeographyReadModel`, `Place`, `Resolution` … in `published-language.json`); `ReferenceGeographyNoBypassTest` | not on the release-1 Forum path (X-4) |
| **Organisation** | units, hierarchy, belonging, placement; K-4, T-2, T-4 (D-73, D-142, D-172, D-215, D-216) | **not built**: one file, `Application/Published/RootUnitIdentity.php` | AF-01 |
| **Governance** | organs, offices (incl. **moderator** and **editor**), tenures, decisions, AuthorityCheck; no authority by default (D-157, D-167, D-291) | yes for `…/Organisational`: pure domain (`GovernanceOrganisationalPurityTest`), no import of Membership; moderator and editor are office kinds (`PositionKind.php`). **AuthorityCheck, T-1 and K-7 are not built** | AF-02 |
| **Deliberation (Forum)** | forums, posts, moderation state; consumes K-4, K-5, K-7, T-1 (D-150 … D-153, D-158) | **nothing built, and nothing legacy to unlearn** (no forum code in `app/`) | clean start; guard obligation AF-05 |
| **Communication (Newsletter)** | series, issues, dispatch, opt-outs, provider ACL (D-151, D-158, D-213, D-216 T-4) | new context **not built**; the legacy newsletter is frozen (D-310, D-312) and is a different model (AF-07) | new build, not an extension |
| **Platform / Tenancy** | routing, isolation, served-organisation registry (D-193, D-222, D-235) | yes (accepted D-235) | not production-ready (baseline unsigned, D-288) |
| **Finance** | financial facts; Governance owns fee rules (D-220) | new context not built | **not on the Forum path.** One legacy leak: the legacy newsletter's `members_overdue` audience reads fee status directly (AF-07) |

**Concepts duplicated across contexts:** only in legacy code, and all of it is already recorded: legacy `app/Contexts/Geography` vs Reference Geography (R-6, deviation inventory), legacy committee code inside Membership vs Governance (D-144 freeze; A-3 baseline). **No new-model duplication found.**

**Missing capabilities or boundaries:** none at the strategic level. The tactical gaps are named contracts that are simply not built (§4).

---

## 4. B. Context Map assessment

### 4.1 Evidenced dependencies (code), 2026-11-20

Count of `use App\Contexts\X` lines inside each context (static scan; Shared omitted):

| From → to | Lines | Where | Assessment |
|---|---|---|---|
| Governance → Membership | 50 | **legacy** Governance only (`Domain/Committee`, `Domain/Authority`, `Domain/Approval`, `API/V1`, …); **zero in `…/Organisational`** | legacy; baselined (A-3: 47 entries); frozen |
| Governance → Organisation | 1 | `InterimRootUnitsAsAt` → `Organisation\Application\Published\RootUnitIdentity` | **correct**: the accepted Organisation → Governance `UnitsAsAt` direction, via a published type listed in `published-language.json` |
| Membership → Geography (legacy) | 15 | legacy registration, CSV import, committee jurisdiction | legacy (R-6); baselined |
| Geography (legacy) → Membership | 2 | implements Membership's `GeographyLookupInterface` | legacy; together with the row above **a dependency cycle**, baselined |
| Membership ↔ Committee | 4 / 5 | legacy committee dashboard read model | legacy **cycle**, baselined |
| Membership → Platform | 11 | routing, served-organisation registry | correct (open host) |
| Platform → Identity, ReferenceGeography → Identity | 4, 2 | PersonRef | correct (conformist to K-8) |

**Conclusion:** every cycle and every downstream-reads-upstream-internals case is in **legacy** code and is **already held by the A-3 ratchet** (87 baselined entries; new ones fail). **The new-model code has no circular dependency and no wrong-direction dependency.**

### 4.2 Accepted relationships on the Forum journey, with implementation status

| Upstream → downstream | Contract | Pattern | Owner of the fact | Implemented? | Evidence | Risk if bypassed |
|---|---|---|---|---|---|---|
| Identity → all | `PersonRef` (K-8) | conformist | Identity | **partly**: I-1 … I-3 dev/test (D-327); **session → PersonRef (I-4) missing** | migrations `610000 … 630000`; Identity PostgreSQL 53 OK (2026-11-18) | without I-4 a screen must guess who the member is, e.g. by e-mail, which ID-06 forbids |
| Platform → all | routing | open host | Platform | yes | D-235 | cross-organisation leakage |
| Membership → Organisation | C1 events; C2 `CoverageKnownAt` | published language | Membership | **yes** (upstream half) | `CoverageKnownAt.php`; `MembershipCoverageResolvedOutbox.php`; Membership PostgreSQL 629 OK | a forum deciding "member" itself = a second Membership |
| Reference Geography → Organisation | `resolve(ref, p)` (K-9) | published language | Reference Geography | upstream yes; consumer later (P-5) | 317 / 186 / 20 OK | Organisation inventing official names |
| Organisation → Governance | `UnitsAsAt` | customer–supplier | Organisation | **interim root unit only** (S3-1c); the pre-registration refusal deferred to S4 (D-336) | `InterimRootUnitsAsAt.php` | an organ attached to a unit that does not exist |
| Organisation → Deliberation, Communication | **K-4** `MembersOfScopeAsAt`, `BelongingWithAncestorsAsAt`; **T-2** capacities; **T-4** contact | customer–supplier | belonging: Organisation; standing: Membership | **no** | — | the whole Forum and Newsletter audience |
| Governance → Deliberation, Communication | **K-5** AuthorityCheck (`moderate(forum)`, `send-newsletter(series)`); **T-1** `OfficeCoverageAsAt`; **K-7** `ParticipationRuleAsAt` | customer–supplier | Governance | **no** (S3-1d, S3-2); offices, tenures and the store exist; S3-1c F-01 corrected **uncommitted**, re-review pending (D-337) | guides `governance/01 … 16` | moderators appointed by an admin button instead of a body |
| Communication → mail provider | provider interface | ACL | Communication | no (new) | — | provider semantics leak into the domain |

**Patterns are applied where they fit and not forced:** no shared kernel and no shared persistence (D-214 §5), which the code respects for the new model. Separate Ways and Open Host are used only where stated above.

---

## 5. C. Business fact ownership matrix

| Business fact | Owner | Consumers (contract) |
|---|---|---|
| who this person is (canonical) | Identity | all (K-8) |
| this person's reference *in this organisation* | Identity (binding) | Membership, Organisation, Governance, Deliberation, Communication (K-8) |
| the organisation-local person profile (name, contact, address as supplied) | the organisation's own record (D-101); used for delivery through T-4 | Communication (T-4, read at each delivery; never the login address) |
| membership lifecycle; in force; suspended | **Membership** | Organisation (C1, C2) → Deliberation, Communication only **through K-4** |
| official geographic units and names | Reference Geography | Organisation (K-9), later release |
| organisation units and hierarchy | Organisation | Governance (`UnitsAsAt`), Deliberation, Communication (K-4) |
| a person's belonging / placement in a unit, and its history | Organisation | Deliberation, Communication (K-4, T-2); Governance never |
| organs, offices (moderator, editor), tenures, resolutions | Governance | Deliberation, Communication (T-1, K-5) |
| whether an actor may act (admit, place, moderate, send) | Governance | Membership, Organisation, Deliberation, Communication (K-5) |
| the participation rule (who may post / receive) | Governance (organisation's written rule, else the D-161 platform default, D-168) | Deliberation, Communication (K-7) |
| forum open or read-only | **derived by Deliberation** from T-1 (D-150) | — |
| posts, threads, hidden state, moderation record | Deliberation | Contestation (review, D-53), Communication (notifications, later) |
| series, issues, per-series opt-out, dispatch record | Communication | — (editors see counts only, D-151) |
| fee facts | Finance (rules: Governance, D-220) | **not the Forum or Newsletter** |

No fact has two owners in the accepted model. **In code, two facts are still owned twice in legacy:** newsletter opt-out on the legacy `members` row (`members.newsletter_unsubscribed_at`), and fee standing read by the legacy newsletter. Both are frozen (AF-07).

---

## 6. D. Architecture-to-implementation conformance

| Accepted rule | Executable today? | Evidence |
|---|---|---|
| Domain is pure; Application has no facades or Eloquent | yes, all contexts (A-1, A-2 ratchet) | `ArchitectureRatchetTest` |
| No context imports another's internals, except published types | yes (A-3 ratchet + `published-language.json`) | baseline 87 legacy entries |
| **Nobody outside Membership touches the new ledger** | **yes, and strictly**: classes under `Membership\…\Organisational` and the `org_membership_*` tables are forbidden everywhere outside Membership | `MembershipLedgerIsolationTest` (planted cases include a raw `DB::table('org_membership_facts')`) |
| Deliberation and Communication never read Membership (D-210 §4) | **for the new ledger: yes**, by the test above. **For the legacy `members` table and `App\Models\Member`: no** (A-1/A-2 cover only Domain and Application; an Infrastructure adapter could read `members`, as the legacy newsletter does) | AF-05 |
| Organisation consumes C1/C2 | **not yet expressible**: the isolation test above would fail Organisation's import of `CoverageKnownAt`, which is not under a `PublishedLanguage` namespace nor in `published-language.json` | AF-05 (S4 entry criterion) |
| One transaction per Governance command; no write skew | corrected in the working tree (D-337), re-review pending | `.claude/sessions/2026-11-20.md` |
| No feature screen before its read contract (P-14) | process rule; no Forum or Newsletter screen exists | — |

---

## 7. E. Requirements traceability (first Forum journey)

Status values: **Done** (implemented and tested, not necessarily accepted) · **Partial** · **Missing** · **Decision** (a Principal decision is missing).

| # | Requirement | Rule / decision | Owner | Contract | Implementation | Tests | Status |
|---|---|---|---|---|---|---|---|
| 1 | a person has a canonical identity | XD-3a, D-200, D-225 | Identity | K-8 `PersonRef` | G-0, I-1 … I-3 (dev/test, D-327) | Identity unit 17, PostgreSQL 53 | **Partial**: I-4 (session → PersonRef) missing |
| 2 | a person can become a member | D-149, D-160, D-177; *A-1, B-1, B-2, C-2, A-3 / Q-207* | Membership (steps) + Governance (authority) | admission command in the ledger kernel | kernel only; **no route reaches the ledger**; admission journey not designed (MEM-07); attested import not analysed (MEM-16) | kernel tests | **Decision** |
| 3 | membership status can be determined | D-161, D-177, D-287 | Membership | C1, C2 (`inForce`, `suspended`) | yes | Membership PostgreSQL 629, unit 643 | **Done** (accepted with conditions, D-287) |
| 4 | official geographic units can be identified | D-93, D-226, D-267 | Reference Geography | `GeographyReadModel`, `resolve` | G-0 … G-8, G-M2; **no data loaded** (P-1, P-3) | 317 / 186 / 20 | **Done** in code; **not needed in release 1** (D-147) |
| 5 | an organisation establishes its unit structure | D-114, D-276, D-280, D-336 | Organisation (acts by Governance) | `UnitsAsAt` | interim root unit only | S3-1c contract test | **Missing** (S4) |
| 6 | a member is placed in a unit | D-79, D-142, D-172, D-210 §6; *C-2, G-1 … G-3* | Organisation | placement act + K-4 | none | — | **Missing** + **Decision** |
| 7 | placement status and history | D-142; *A-4, A-8* | Organisation | K-4 as at τ | none | — | **Missing** + **Decision** (ORG-05) |
| 8 | forum read access from organisational facts | D-152, D-153, D-161, D-207 | Deliberation decides, Organisation supplies | K-4 `BelongingWithAncestorsAsAt` | none | — | **Missing** |
| 9 | posting restricted to eligible members | D-153, D-161, D-168 | Deliberation decides; Governance (K-7), standing via K-4 | K-7 + K-4 | none (K-7 is GOV-07, `PLANNED_NOT_AUTHORISED`) | — | **Missing** (AF-09) |
| 10 | moderation authority from legitimate Governance acts | D-150, D-157, D-216 T-1 | Governance | T-1 `OfficeCoverageAsAt`, K-5 `moderate(forum)` | moderator office and tenures modelled and persisted (S3-1a … c); T-1, K-5 not built | Governance unit 224, PostgreSQL 42 (2026-11-20, uncommitted) | **Partial** |
| 11 | moderation authorised and audited | D-53 as amended by D-167; *Q-BR5* | Deliberation (+ Governance K-5; Contestation for review) | K-5; audit scope open | none | — | **Missing** + **Decision** (Q-BR5) |
| 12 | Forum never queries Membership | D-210 §4 | architecture | — | enforced for the new ledger; not for legacy `members` | `MembershipLedgerIsolationTest`; A-3 | **Partial** (AF-05, PBDIGIT-398) |
| 13 | upstream changes reach consumers | D-209, D-216 (`governanceClosedThrough`), D-333 | each upstream publishes | C1 outbox events; Governance relay (at least once, idempotent) | upstream halves yes; consumers do not exist | Membership outbox, S3-1c relay cases 1–8 | **Partial**; delay up to 1 minute (PBDIGIT-350) |
| 14 | personal data only to authorised viewers | D-101; *B-5*, [LQ] L-1 | Organisation (directory) + Governance (authority) | ORG-07 directory projection; MEM-12 read contracts | none | — | **Decision** + counsel |

**Requirement quality.** All 14 are documented and owned. **None is contradictory**: D-153 vs D-161 is a recorded amendment, not a conflict. **Two planning inconsistencies** (AF-09). **Ambiguous for release 1:** requirement 9 when the organisation has no written rule; D-168 says the platform default applies, but the contract that *says* "no rule, use the default" (K-7) is scheduled after S5's stated start condition.

---

## 8. F. Architecture findings

| ID | Severity | Finding | Kind (commission §4) | Evidence | Blocks Forum M1? |
|---|---|---|---|---|---|
| **AF-01** | **Major** | Organisation (S4) is not built: units below the root, belonging, placement, K-4, T-2, T-4, the full `UnitsAsAt`. Every Forum and Newsletter rule depends on it. | implementation incomplete | `app/Contexts/Organisation/` has one file; register ORG-01 … ORG-06 | **yes** |
| **AF-02** | **Major** | Governance's answers to the Forum are not built: T-1 (is the forum open?), K-5 (may this person moderate?), K-7 (who may post?). The S3-1c persistence underneath failed its independent review (F-01: an office could be created in an ended committee, i.e. a moderator without a legitimate body); a correction exists **uncommitted** under D-337 and awaits re-review. Guide `governance/16` already names an authority-check race for S3-1d to handle. | implementation incomplete | S3-1c review 2026-11-19; session log 2026-11-20 | **yes** |
| **AF-03** | **Major** | No trusted link from the signed-in user to the organisation PersonRef (Identity I-4). Without it, no member screen can know which member is looking, short of e-mail matching (ID-06 forbids). | implementation incomplete (authorisation pending, D-244) | plan `20261118-2036-…`; register ID-05, MEM-12 | **yes** |
| **AF-04** | **Major** | Nobody can enter the new membership ledger: the admission journey is undesigned (MEM-07) and the attested import is not analysed (MEM-16). D-160 serves release 1 only to ledger organisations. **A Forum built today would have no members.** | missing business decision | register MEM-07, MEM-16; D-160 | **yes** |
| **AF-05** | **Moderate** | The ledger isolation test is **stricter than the accepted map**: it forbids Organisation's accepted C2 consumption, and `CoverageKnownAt` is not a listed published type, so S4 will fail A-3 and the isolation test on its first import. Conversely, nothing forbids a future Deliberation or Communication **Infrastructure** adapter from reading the **legacy** `members` table or `App\Models\Member`, exactly what the legacy newsletter does. | contract/guard mismatch at a boundary (not yet a defect: no consumer exists) | `MembershipLedgerIsolationTest.php`; `published-language.json`; `NewsletterService.php:139-169` | no, but **must be fixed as the first RED of S4 and of S5/S6** → **PBDIGIT-398** |
| AF-06 | Minor | Legacy dependency cycles (Membership ↔ legacy Geography; Membership ↔ Committee) and legacy Governance → Membership committee internals (47). | known legacy | A-3 baseline; R-6; D-144; D-331 | no, provided new code never consumes them (guide `architecture/02`, pitfalls) |
| AF-07 | Observation | The legacy newsletter contradicts the accepted Newsletter rules: login e-mail (`users.email`) instead of T-4; reads `members` with `withoutGlobalScopes()`; one global unsubscribe instead of per series (D-151); a fee-overdue audience. | legacy, frozen (D-310, D-312) | `NewsletterService.php:139-169` | no; confirms "new build, never extend" |
| AF-08 | Minor | Central outbox relay may defer an event by up to one minute. | known defect | PBDIGIT-350 | no |
| AF-09 | Minor | Planning inconsistency: `DEVELOPMENT-STATUS.md` §E starts S5 "after ORG-06 and S3-1d", but register FOR-01 also depends on **GOV-07 (K-7)**, and COM-01 (newsletter audience, D-213 needs the participation rule) omits GOV-07. K-7 sits in S3-2, which is not scheduled before S5/S6. | record inconsistency | register rows FOR-01, COM-01, GOV-07; status §E | **yes, if not resolved**: either a minimal K-7 ("no written rule → platform default", D-168) comes with S3-1d/S4, or S5 waits for S3-2 |
| AF-10 | Observation | Political-party membership is likely **special-category data** (it reveals political opinion); forum participation and newsletter lists of a party inherit that. Already flagged in earlier briefs (e.g. `2026-11-13-deliberation-discovery-brief.md`) but not yet attached to ORG-07, COM-03 or FOR-01 as a launch condition. | legal [LQ] | grep "special categor" in `docs/publicdigit` | launch, not development |

**No Critical finding**: no accepted invariant is violated by code that runs, and the one security-relevant defect (F-01) is in dev/test-only code and is being corrected.

---

## 9. How to implement Newsletter, Forum, Membership and Geography correctly

This is the sequence I recommend; **each numbered slice needs its own EP-01 plan and your go** (D-266). It follows the accepted order; it only makes AF-09 explicit.

| # | Slice | Context | Why now | First RED tests (from the accepted gates) | Needs from you |
|---|---|---|---|---|---|
| 0 | **Close S3-1c** (F-01 re-review, acceptance, commit) | Governance | underneath every authority answer | already written by Session A (BR-A1 … A6, races T1 … T5) | re-review result; acceptance; commit go |
| 1 | **S3-1d**: AuthorityCheck (K-5) + `OfficeCoverageAsAt` (T-1) + `governanceClosedThrough` consumers | Governance | moderators and editors | T1-1 … T1-7, GQ-1 … GQ-3 (D-216); the S3-1d race from guide 16 | go |
| 1′ | **I-4** in parallel: `ActingRef(session, O) → R / NotBound / Ambiguous / Unavailable`, read-only | Identity | every member screen | the plan's I-4 tests | go (D-244 (2)) |
| 2 | **Membership entry path**: either **MEM-16 attested import** (an existing party's register, with evidence) or **MEM-07** online application | Membership | without it the Forum is empty | per the chosen design | **the choice**, then A-1, B-1, B-2, C-2, A-3 / Q-207 for MEM-07 |
| 3 | **S4a Organisation**: units and hierarchy by Governance act; full `UnitsAsAt` incl. the D-336 pre-registration refusal and the PL-13 calendar; placement by individual act (D-79, D-172); **K-4** at one τ over C2; T-2; T-4 | Organisation | the core of the Forum and the Newsletter | **PBDIGIT-398 guard first**; MI-1 … MI-14, T2-1 … T2-5, T4-1 … T4-5, KC1-1/2 | go; C-2, G-1 … G-3; T-4 open point (several current contacts) |
| 4 | **Minimal K-7**: "the organisation's written rule, else the D-161 platform default", answered as at τ | Governance | resolves AF-09 without waiting for all of S3-2 | K-7 refused beyond `governanceClosedThrough` (D-216 (1)) | **decide AF-09** (K-7 before S5, or S5 waits for S3-2) |
| 5 | **S5 Forum** (new `app/Contexts/Deliberation`) | Deliberation | the product | guard: no import of Membership, no legacy `members`; read = K-4 belonging in the unit or below; post = read ∧ open (T-1) ∧ K-7 ∧ standing; moderate = K-5; hide, never delete (D-53, D-167); refused, never partial | Q-BR5 for the audit of moderation; Q-D1 … Q-D5 only for widening |
| 6 | **S6 Newsletter** (new `app/Contexts/Communication`) | Communication | the product | series created by a Governance decision naming the editor office and extra capacities (D-213); dispatch snapshot at τ = K-4 ∩ K-7 ∪ T-2, minus per-series opt-outs; contact per delivery via T-4, never the login address; provider behind an ACL | **COM-03 / U-3 counsel before launch** (not before building) |
| ∥ | **Reference Geography production readiness** (P-1, P-3, data, signed baseline) | Reference Geography | later labelling of units (P-5) | — | P-1 Owner (O-1), P-3 permissions |

**Domain advice from party and association practice** (recommendations, not decisions):
- **Existing parties arrive with a member register.** In practice the first production route into the ledger is an *attested import* with provenance, not online application. I recommend you weigh MEM-16 before MEM-07 for the first customers.
- **Local branch forums are where conflict happens.** The accepted rule "read-only until a competent committee designates a moderator" (D-150) is exactly right for parties: it stops a branch chair from appointing themselves moderator through an admin button. Keep it in S5's first RED.
- **Lapsed and suspended members keep reading** (D-161). That matches party statutes, which usually suspend rights, not visibility. A dispute about posting should go to the tribunal route (D-53), never to the platform operator.

**Administrator instructions:** **none for this step.** Nothing deployable changed. The standing instruction for the legacy newsletter freeze is unchanged: after deploying PBDIGIT-390, run `php artisan config:cache` and `php artisan queue:restart` (guide `newsletter/11`).

---

## 10. G. Architecture fitness verdict

| Dimension | Verdict |
|---|---|
| 1. Strategic DDD model | **Conforms based on inspected evidence.** |
| 2. Context Map | **Conforms based on inspected evidence** (accepted map; the new-model code follows it; legacy deviations are baselined and frozen). |
| 3. Published Language and integration contracts | **Partially conforms; named gaps remain:** K-4, T-2, T-4, T-1, K-5, K-7 are not implemented; C2 is not yet a listed published type (AF-05). |
| 4. Tactical DDD implementation | **Partially conforms; named gaps remain:** the new Membership, Governance and Reference Geography models conform under executable guards; S3-1c's correction awaits re-review; legacy code is baselined. |
| 5. Requirements completeness and traceability | **Partially conforms; named gaps remain:** all requirements are documented and owned; open decisions MEM-07 / MEM-16, ORG-05, ORG-07 / B-5, Q-BR5, COM-03; inconsistency AF-09. |
| 6. Fitness for the Geographic Membership Forum | **Partially conforms; named gaps remain.** The architecture can deliver it without bypassing any boundary; the implementation cannot yet (AF-01 … AF-04). |

---

## 11. H. Principal decision register (only what genuinely needs you)

| # | Decision | Why it is yours | Unblocks |
|---|---|---|---|
| P-1 | **How members enter the new ledger first:** attested import (MEM-16), online application (MEM-07), or both in order | business and constitutional choice | requirement 2; the Forum having members |
| P-2 | **AF-09:** a minimal K-7 (written rule else D-161 default) before S5/S6, or S5/S6 wait for S3-2 | changes the accepted order's content, not its sequence | S5, S6 start condition |
| P-3 | Whether to authorise **S3-1d** and **I-4** (in parallel) once S3-1c is accepted | EP-01 authority | AF-02, AF-03 |
| P-4 | Directory and visibility rules (**B-5**), with counsel's L-1 and the special-category question (AF-10) | privacy is a legal and business matter | requirement 14; launch |
| P-5 | Audit scope for moderation (**Q-BR5**) | business accountability | requirement 11 |
| P-6 | Placement-change rules (**A-4, A-8**) and initial placement (**C-2, G-1 … G-3, Q-207**) | organisational rules | requirements 6, 7 |

Technical recommendations (PBDIGIT-398, the slice order, the RED lists) are **not** decisions and are not listed here.

---

## 12. Session completion report

```yaml
session_completion:
  status: review delivered; no slice authorised or started
  completed_work:
    - this review (read-only; no code, migration, decision or backlog status changed)
    - developer guide developer_guide/architecture/03_forum_journey_contract_chain.md
    - backlog item PBDIGIT-398 (AF-05)
  evidence: static scans listed in §1; register and decision rows cited per finding
  open_items: [P-1 … P-6, PBDIGIT-398, AF-09 register correction]

next_actor:
  recommended_role: Principal
  reason: every next slice needs EP-01 approval (D-266); P-1 and P-2 are business choices
  blocking_condition: S3-1c re-review and acceptance (Session A) precede S3-1d

authorization:
  current_session_can_continue: yes (capability only)
  authorized_to_act: no implementation slice
  requires_human_decision: [P-1, P-2, P-3]
```
