# Four-context status baseline: Reference Geography, Membership, Membership Forum, Newsletter (2026-11-16)

| | |
|---|---|
| **Commission** | Principal instruction, Session A, 2026-11-16: "Four-Context Architecture Baseline and Geography Context Discovery & Tactical Design" |
| **Author** | Claude (Session A). **A status view over the ratified architecture, not a new context map.** It decides nothing. |
| **Story** | PBDIGIT-373 |
| **Verified at** | branch `election-flow-updated`, HEAD `d67b2dfe6` (Session B's latest commit) |
| **Canonical sources (they win over this file)** | context map and ownership: `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` v1.1 (**D-214**); release-1 contracts and slices: `…/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md` (**D-216**); Newsletter and Forum design: `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` (**D-158**); Geography: v3.11 (**D-93**), tactical completion (**D-226**), consolidation `…/reviews/2026-11-16-reference-geography-strategic-and-tactical-consolidation.md` |

## 0. Disagreements with the commission (stated first)

1. **A new context map would compete with a ratified one.** The four contexts, their ownership, their relationships and their patterns are already ratified (strategic baseline v1.1, D-214, §3–§5). This document therefore **reports status against that map** (what is built, what is missing, what blocks) and adds only findings. Where it summarises the map, the baseline wins.
2. **A fourth Geography discovery would duplicate three.** Geography's design is ratified (D-93) and its tactical completion accepted (D-226). The consolidation of 2026-11-16 (§§1–10) already answers every point of the commission's §6–§7 with labels. **What was genuinely missing is added there as §11:** G-M2 checked against the ratified model.
3. **A correction to the commission's text:** D-91 is not "tier representation". It rules that **admitting a country-or-area entry is a structural change** (two persons, D-84). Tiers and positions come from **D-81 and D-83** (guide `reference_geography/07`).
4. **The commission's order (Geography → Membership → Forum → Newsletter) skips two prerequisites.** Forum and Newsletter **cannot be built correctly** before Governance S3 and Organisation S4 (§3). The approved slice order already says so (blueprint §10: S3 Governance, S4 Organisation, **then** S5 Forum, S6 Newsletter). This is the most important finding of this document.

## 1. Deliverable A: current state (verified 2026-11-16)

### 1.1 Repository

| Item | State |
|---|---|
| branch / HEAD | `election-flow-updated` / `d67b2dfe6`; **64 commits ahead of `origin`; nothing pushed** |
| working tree | `readme-session-id.md` modified (another session's); `.claude/plans/flickering-dazzling-pike.md` untracked (not Session A's). **Both left untouched** |
| commits confirmed in history | `52b80c089` (PBDIGIT-371), `f06308575` (D-262), `a6919e07e` (S2-6b preflight); G-M2: `2756ad84c` (D-263 … D-265 recorded), `333dc509f` (`publicationsConcerning`), `2ca91c381` (read routes); Session B's G-M2 screens `99d70312a`, `d1f7f6778`, `1825a7c94` |

### 1.2 Status per context (code, not documents)

| Context | Design | Built (new model) | Legacy code still live | Production |
|---|---|---|---|---|
| **Reference Geography** (central) | **ratified** (D-93), tactical completion **accepted** (D-226) | **G-0 … G-8, M1 explorer, G-M2 read routes**: `app/Contexts/ReferenceGeography` (Domain 80+ classes, Application, Postgres adapters), guides 01–38 | `app/Contexts/Geography` (71 files: `geo_administrative_units`, `DailyGeographySync`); used by legacy committee and organisation-geography controllers. **Recorded as superseded** (deviation inventory rows 22–27); cutover deferred (D-147) | **blocked:** P-1 (PBDIGIT-360, your decision), P-2 (PBDIGIT-359, implemented, awaiting your acceptance), P-3 (sources) |
| **Membership** (per organisation) | **ratified** (RA 2026-10-08) + D-161 … D-262 | ledger, clock, C1/C2 (PBDIGIT-343, accepted); lifecycle S2-1 … S2-5 and S2-6a, D-262 (PBDIGIT-354, open) | legacy `members` tables, legacy committee code (frozen behavioural reference, D-144) | not authorised; migrations need PBDIGIT-359's signed approval |
| **Membership Forum** (Deliberation, per organisation) | **accepted** (D-158; T-1 contract in D-216); **widening open** (PBDIGIT-347, Q-D1 … Q-D5) | **nothing.** No Deliberation code exists | none | — |
| **Newsletter** (Communication, per organisation) | **accepted** (D-158, D-213; T-4 in D-216) | **nothing in the new model.** No Communication context exists | **yes:** `OrganisationNewsletterController`, `SendNewsletterBatchJob`, `NewsletterRecipient`, unsubscribe route. Kept "for legacy-store organisations only" (blueprint §9) | legacy only; **launch also needs counsel's legal basis** (D-151 [LQ], D-158, U-3) |

### 1.3 Prerequisite contracts for Forum and Newsletter (searched in `app/`)

| Contract | Owner | Needed by | Occurrences in `app/` |
|---|---|---|---|
| `governanceClosedThrough` (Governance clock boundary) | Governance | AuthorityCheck, K-7, T-1 | **0** |
| T-1 office coverage ("is forum F covered by a moderator tenure at τ") | Governance | Forum open / read-only (D-150) | **0** |
| K-7 participation rule as at τ | Governance | who may post, who receives (D-161, D-168) | **0** |
| K-4 `MembersOfScopeAsAt`, `BelongingWithAncestorsAsAt` | Organisation | forum readers, newsletter audience | **0** |
| T-2 non-member capacities | Organisation | D-207, D-213 | **0** |
| T-4 contact for delivery | Organisation | newsletter delivery (never the login address) | **0** |
| AuthorityCheck (consumer port) | Governance → consumers | every act | **Membership's own port only** (`AuthorityCheckPort`); no tenure-based Governance provider |

**Meaning:** Membership has advanced far ahead of the two contexts Forum and Newsletter actually depend on.

### 1.4 Open security findings

| Item | State |
|---|---|
| PBDIGIT-371 S-1, S-2 | **fixed** (`52b80c089`); **not independently reviewed** |
| PBDIGIT-368 S-3 … S-8 | **OPEN**, not fixed |
| PBDIGIT-75 | legacy newsletter authorisation omits an election-tenancy check: **OPEN, not authorised** |

### 1.5 Known test failures and risks

| Item | State |
|---|---|
| architecture suite | 369 tests, **4 known Election failures** (PBDIGIT-358); not passes |
| `test_expired_invitation_cannot_be_accepted` | fails (expects 404, gets 302); observed before PBDIGIT-371's change |
| 12 organisation feature tests | fail; **cause not proven** (no clean baseline run; they do not reach PBDIGIT-371's code, by inspection) |
| `CommitteeMembershipApplicationTest` (old) | broken before any change (stale constructor arguments) |
| proof suites (U-4) | Geography PO-1 … PO-8, Platform, ISO, GC, LC, MI suites: **NOT EXECUTED** as acceptance proofs |

## 2. Deliverable B: the four contexts (summary; the ratified baseline is the source)

### 2.1 Profiles

| | Reference Geography | Membership | Membership Forum (Deliberation) | Newsletter (Communication) |
|---|---|---|---|---|
| **Purpose** | the shared official map with its evidence and history | formal membership over time | member discussion, ideas, motions before submission | official newsletters of an organisation to its members |
| **Never owns** | belonging, membership, authority, organisation units, addresses | belonging, rights, authority, units | belonging, membership, authority, the motion after submission | audience facts, standing, authority, contact data |
| **Subdomain** (D-217, D-220) | supporting (CLDR names generic) | supporting, ratified rigour | supporting (serves the core capability "participatory motion-making") | supporting |
| **Store** (D-164) | **central** | organisation | organisation | organisation |
| **Aggregates** | Revision, StewardRoster, Candidate, Objection, FindingLifecycle; publication ledger | Member (the ledger), scheduled resignation declaration, application (outside Member) | Forum, Thread, Idea, ModerationAct | Series, Issue, Dispatch, Preference |
| **Key invariants** | insert-only claims; identity minted once, never reused; structural change needs two persons; reads pinned to a knowledge position, never partial | no overlap per person and organisation (BD-I5); effective date not after decision (D-205, one exception); every fact carries its authority basis | open only while a moderator tenure covers it (D-150); rules in force at posting stay with the post; history never deleted; one support per person (DL-1) | a series exists only by a committee decision (D-58); send only when AuthorityCheck says Authorised; content immutable once sent; one snapshot per issue; refused, never partial (D-73) |
| **Commands** | propose / assess / approve / publish revision; candidates; objections; confirm a D-90 finding | Admit, Renew, Suspend, Restore, End, Annul, Void, Correct, Declare/Withdraw resignation; apply pushed Governance parts | CreateForum (on `UnitEstablished`), Post, Support, Moderate | CreateSeries, SendIssue, OptOut, Resubscribe |
| **Queries it provides** | `GeographyReadModel` (K-9 `resolve`, lookup, feed, `publicationsConcerning`, approval status) | C1 events, C2 `CoverageKnownAt` | — | — |
| **Ports it consumes** | Identity person reference (D-225), PlatformOwnerAuthority (P-1) | AuthorityCheck, Governance push (K-6), Organisation calendar (D-239) | K-4, K-7, T-1, T-2, AuthorityCheck | K-4, K-7, T-2, T-4, AuthorityCheck, mail provider (ACL) |
| **Temporal** | valid time t and knowledge time τ (position); corrections vs real-world endings (D-228) | decision date, effective date, recording time; clock and boundary | rules version per post; access derived at the time of each act | one τ for the whole audience; delivery outcomes append-only |
| **Isolation** | central, but never holds organisation data | organisation database; ISO tests | organisation database | organisation database |
| **Audit** | publication ledger, approvals, notices | ledger with provenance; push receipts (D-248) | moderation acts with reason and basis | snapshot with the basis of each inclusion; delivery records |
| **Built** | yes (§1.2) | largely | **no** | **no** (legacy only) |

### 2.2 Context map for these four (with their direct prerequisites)

```mermaid
flowchart LR
  ID[Identity]:::up
  GOV[Governance]:::gap
  ORG[Organisation]:::gap
  GEO[Reference Geography]:::built
  MEM[Membership]:::built
  FOR[Membership Forum]:::none
  NEW[Newsletter]:::none
  MAIL[(mail provider)]

  ID -->|PersonRef, conformist| MEM & FOR & NEW & GEO
  GOV -->|AuthorityCheck K-5, sync at the act| MEM & FOR & NEW
  GOV -->|parts K-6, async outbox to inbox, PL + ACL| MEM
  GOV -->|participation rule K-7; office coverage T-1| FOR
  GOV -->|participation rule K-7| NEW
  MEM -->|C1 events async; C2 sync; PL| ORG
  ORG -->|K-4 belonging with standing; T-2| FOR & NEW
  ORG -->|T-4 contact for delivery| NEW
  GEO -.->|K-9 resolve, PL; later release D-147| ORG
  FOR -.->|notifications| NEW
  NEW -->|ACL| MAIL

  classDef built fill:#d6f5d6,stroke:#2b7a2b
  classDef gap fill:#fff1c2,stroke:#a67c00
  classDef none fill:#f9d6d6,stroke:#a33
  classDef up fill:#e6e6e6,stroke:#555
```

Green: built · yellow: the needed contracts are not built · red: nothing built · dashed: later release.

### 2.3 Relationships (from the ratified baseline §5; the kind of each made explicit)

| Upstream → downstream | Why, in business terms | Kind |
|---|---|---|
| Governance → Membership, Forum, Newsletter (AuthorityCheck) | only an organ, or an office holder it designated, may admit, moderate or send | **upstream business authority**; synchronous query at the act |
| Governance → Membership (parts) | an exclusion or annulment decided by an organ must be recorded in the member's record | **published language**, asynchronous (outbox → inbox), consumed through Membership's **anti-corruption layer** |
| Governance → Forum (T-1), Forum and Newsletter (K-7) | a forum is open only while a moderator serves; the organisation's rule decides who posts and receives | upstream authority; synchronous query, **pinned to one τ** |
| Membership → Organisation (C1, C2) | standing (in force, suspended) decides who posts and receives | **published language**; C1 asynchronous, C2 synchronous and complete or refused |
| Organisation → Forum, Newsletter (K-4, T-2, T-4) | who belongs where, in which capacity, and how to reach them | **downstream information consumers** (customer–supplier); **Forum and Newsletter never read Membership directly** (D-210 §4) |
| Reference Geography → Organisation (K-9) | units may say which official area they serve | **published language**; **deferred** (D-147). **A map change never changes who reads or receives** |
| Newsletter → mail provider | delivery | **anti-corruption layer** |
| Forum → Newsletter | notifications for members who opted in | asynchronous; not designed in detail |

**No distributed transactions** anywhere: every cross-context step is either a query pinned to one τ (refused, never partial) or an idempotent outbox message. **No event sourcing** is introduced: Membership's ledger is an append-only record because its business needs one (corrections, voids, audit), not as a pattern choice.

## 3. Critical-path finding: how Forum and Newsletter can be built correctly

**The problem in plain language:** a forum needs to know "is there a moderator?", "does this person belong here?" and "may members in their standing post?". A newsletter needs "may this editor send?", "who belongs to this unit today?", "how do I reach them without using their login e-mail?". **None of those answers exists yet in the new model.** Building Forum or Newsletter now would mean faking those answers (for example with the legacy admin role), which is exactly what D-58, D-60, D-150 and T-4-1 forbid.

**What the legacy newsletter does differently from the accepted design** (from `OrganisationNewsletterController`):

| Accepted rule | Legacy behaviour |
|---|---|
| an editor designated by a committee at a sitting (D-58, D-60) | the organisation's `admin` / `owner` role, plus election officers for election audiences |
| per-series opt-out (D-151) | one unsubscribe route, not per series |
| delivery to the organisation's contact record, never the login address (T-4-1) | recipients carry the account e-mail |
| audience by belonging and standing at one τ (D-161, D-213) | audiences from legacy membership and election tables |

**This is not a defect to fix in the legacy code;** the blueprint keeps it for legacy-store organisations only. It means **the new Newsletter is a new build on S3 and S4**, not a refactoring of the legacy one.

**Correct order (already approved, blueprint §10):** S3 Governance thin slice + T-1 → S4 Organisation + K-4, T-2, T-4 → S5 Forum → S6 Newsletter. S0 … S2 are built.

## 4. Decisions for the Principal (only what is genuinely open)

| # | Question | Recommendation | Blocks |
|---|---|---|---|
| **Q-G-A** (open since the consolidation §8) | **the working order of domains.** This commission orders Geography → Membership → Forum → Newsletter; the approved slice order puts Governance S3 and Organisation S4 before Forum and Newsletter | **record as a decision:** finish Membership S2 (S2-6b after Q-19 … Q-21, S2-6c after Q-17), then **S3 Governance thin slice**, **S4 Organisation**, **S5 Forum** (after Q-D1 … Q-D5), **S6 Newsletter**. Geography continues in parallel only on its production gates | every next slice |
| **Q-22** (new) | **Geography design gate:** is it closed? | **yes:** record that Geography design is complete (D-93, D-226, G-M2 D-263 … D-265) and that remaining Geography work is production readiness (P-1, P-2 acceptance, P-3), not design | the commission's own gate |
| **Q-23** (new, minor product) | **should a place's publication list also show changes to its children** (e.g. "a new ward was added under this district")? Today "concerns" means the place is the **subject** (D-264; a containment concerns the child) | **A: no change now.** The children list at any date already shows them; revisit when Organisation's coverage review (§49.6) needs it. B: add a separate, labelled "changes below this place" list (a new read-contract method, needs approval) | nothing now |
| Q-19, Q-20, Q-21 | S2-6b held future-dated Governance parts | as the preflight | S2-6b |
| Q-17 | annulling a grouped renewal part | — | S2-6c |
| Q-D1 … Q-D5 | Forum widening (PBDIGIT-347; Q-D1 public reading has a data-protection [LQ]) | — | S5 beyond D-158 |
| P-1 | Platform Owner (PBDIGIT-360) | B: an append-only Platform record | Geography production |
| PBDIGIT-359 | acceptance of the migration-approval control | — | every production migration |
| P-3 | Geography sources | CLDR 47 first; send the requests | Geography production data |
| U-3 [LQ] | counsel: legal basis for newsletters, retention | — | Newsletter launch |

## 5. Deliverable F: roadmap (ordered; each slice its own approval)

| # | Slice | Business outcome | Depends on |
|---|---|---|---|
| 1 | **Membership S2-6b** held future-dated parts | an organ's "excluded from 1 April" takes effect on 1 April, or is cancelled by annulment | Q-19 … Q-21 |
| 2 | **Membership S2-6c** grouped renewals | a renewal decided for many members at once | Q-17 |
| 3 | **Membership acceptance package** | Membership offered as accepted | 1, 2 |
| 4 | **S3 Governance thin slice** (organ, functional offices, appointments, terms; AuthorityCheck by tenure; K-7; T-1; `governanceClosedThrough`) | committees can designate editors and moderators; every act is checked against real office holders | Q-G-A; design accepted (D-157, D-216) |
| 5 | **S4 Organisation** (units, placement by act, capacities; K-4, T-2, T-4; contact records) | "who belongs where" and "how to reach them" become answerable | 4 (unit served by an organ); design accepted (D-156, D-216) |
| 6 | **S5 Forum** (unit forums: Forum, Thread, Idea, ModerationAct) | members discuss in their unit's forum; moderated forums open | 4, 5; Q-D1 … Q-D5 for anything beyond D-158 |
| 7 | **S6 Newsletter** (Series, Issue, Dispatch, Preference; mail ACL) | an editor designated by the committee sends an official newsletter to the members of a unit, with per-series opt-out | 4, 5; U-3 before launch |
| parallel | Geography production gates | the official map can be published in production | P-1, PBDIGIT-359 acceptance, P-3 |

**Every slice:** strict TDD (RED, GREEN, regression, architecture guards, PostgreSQL isolation, concurrency where races exist), a developer guide, administrator notes where something must be configured, its own commit.

**Traceability:** D-50 … D-61, D-93, D-146, D-147, D-150 … D-153, D-158, D-161, D-164, D-168, D-207, D-210, D-213, D-214, D-216, D-217, D-220, D-224 … D-230, D-263 … D-265; PBDIGIT-343, 345, 346, 347, 354, 358, 359, 360, 368, 369, 371, 373.

## 6. Status note (2026-11-16, after the Principal's decisions; history above unchanged)

- **Q-G-A → D-266** (Option A): the order in §5 is now the approved working order.
- **Q-22 → D-267:** the Geography design gate is **closed**; P-1 … P-5 remain production gates.
- **Q-23 → D-268:** no change to G-M2.
- **P-2 reconciled:** the migration-approval control is **implemented and tested** (PBDIGIT-359) and **not yet Principal-accepted**; it authorises no production migration until accepted. Earlier rows saying "not built" are history (Geography consolidation §11 GM-3).
- **Still OPEN:** Q-17, Q-19, Q-20, Q-21. Under D-266, Membership S2 cannot complete, so **no next slice is authorised** until they are answered or the Principal authorises Governance S3 separately.
