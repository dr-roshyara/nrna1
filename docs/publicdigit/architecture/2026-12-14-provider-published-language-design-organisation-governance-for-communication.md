# Provider published-language design: what Organisation and Governance publish to Communication (Newsletter R1, C-2)

**Status: DRAFT — design, not reviewed, not accepted.** PD-Architect (AST-024), 2026-12-14, under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`.
- **Requested by** PDGE, on the principal reviewer's coordination instruction: the domain design of the provider work belongs to the Architect, not to the implementer.
- **Builds on** my assessment `8d3cfbfe4` (`docs/publicdigit/reviews/2026-12-14-pd-architect-assessment-q461-1-q462-1-published-language-listing-and-admission.md`, sha256 `0b600764efc4003618b00c0b0b5b6fa6589c55b660f0fab432151aea7aeb79ff`). Its answers are reused here, not repeated, **with one changed recommendation, disclosed in §1c**.
- **For:**
  - D-628 (1) and (2) (register §11.398);
  - Session A's plans PBDIGIT-461 (`86a80482c`) and PBDIGIT-462 (`e597b903f`), which are on hold until this design is accepted.
- **Decides nothing.** The Principal decision points are in §7.
- **Labels:** **[A]** already accepted (cited) · **[P]** proposed by this design.
- **Test first:** the checks in Appendix A failed before this file existed, and pass now.

---

## 0 · In short, for the Principal

- **Organisation publishes twelve things to the newsletter**, in three groups:
  - **who is a member** on a given day (the member list);
  - **what time and date it is** for the organisation (the calendar);
  - **how to reach a member** (contact).
- **Governance publishes four:**
  - the participation rule and its answer and verdict, which together say **who may receive the newsletter**;
  - the date converter that the rule's question needs.
- Every one of these is already designed and accepted elsewhere. This document gathers them in one place, with their owner and meaning. It adds the missing rules for **how such a contract may change, and how it is retired**. It also adds the tests that keep Communication on the right side of the boundary.
- Two new points came up while checking the code:
  1. **Communication's guard blocks Membership's tables but not Organisation's or Governance's.** That is a hole to close before C-2 writes its first adapter.
  2. **Organisation's published queries are built from internal parts.** So a "contract" test must not count their constructors, and the newsletter must never build one itself.

---

## 1 · The exact types, their meaning, and where each is defined

### 1a · Organisation (owner: Organisation)

| Type | Business meaning | Defined by [A] |
|---|---|---|
| `MembersOfScopeAsAt` | **The one authoritative audience:** the organisation's members on the organisation-local date of τ, with their standing as Membership states it (root scope in R1) | PBDIGIT-445 K-4a.2; **D-536** (plan Rev 2.2), **D-542**; M-TDD-01 rev 4 :49, :147, :149, :205; D-354 |
| `MembersOfScopeAnswer` | the audience answer: complete (members, the local date d, the knowledge boundary) or refused. **A refusal is never an empty audience** | D-536, D-542 |
| `MemberOfScope` | one member: the person reference R and Membership's three statements (coverage, in force, suspended), kept apart. **No contact, name or number** | D-542; D-101 |
| `ScopeInterval` | one interval of standing, half-open, in civil dates `'YYYY-MM-DD'` | D-542 |
| `MembersOfScopeRefusal` | the closed list of reasons for no audience | D-536 |
| `OrganisationCalendarQuery` | the organisation's calendar: the local date at an instant, today, now, and the established existence. **Never a default zone** | PL-13 plan v4.1 §6; **D-369, D-371, D-374**; P2 (`today()`); O-1 (`now()`, D-551, D-552, accepted D-554) |
| `OrganisationNowAnswer` | **the organisation's "now"**, one instant from its database's clock, or a refusal. It gives no zone and no date | O-1, PBDIGIT-448; **D-418 (3)** (one reader of "now"); D-554 |
| `LocalDateAnswer` | the organisation-local date of an instant, or a refusal. An answer for a future instant is provisional | PL-13 plan v4.1 §6 |
| `CalendarRefusal` | why the calendar gives no answer (`NotEstablished`, `BeforeCalendar`, `Unavailable`). **There is never a fallback** | PL-13 plan v4.1 §6; P2 (widened by a named change) |
| `PersonContactQuery` | **the contact address for R**, read from Organisation's own person record, at delivery | S-3, PBDIGIT-427; **D-354 (a)**, **D-446** Q-S3-4 |
| `ContactAnswer` | the contact status and, only when there is one, the address. Nothing else; the consumer keeps no master copy | D-354; D-446; D-101 |
| `ContactStatus` | whether a usable contact exists | D-354; D-446 |
| `ExistenceBasis` | the basis of the established-existence date. Only `FoundingEstablished` may be shown as "founded on" | PL-13; **D-371** |
| `EstablishedExistenceAnswer` | the date the organisation is established to have existed, and its basis, or a refusal | PL-13; **D-371**; D-148, D-372 |

(`RootUnitIdentity`, D-280, is already listed. It is unchanged here.)

### 1b · Governance (owner: Governance)

| Type | Business meaning | Defined by [A] |
|---|---|---|
| `NewsletterParticipationRule` | the newsletter's entry to K-7: **which participation rule applies in the organisation on day d**, as known now. Standing only; belonging and scope come from K-4 | PBDIGIT-447 G-1b, plan Rev 2.8 §4; D-551 Q-G1-7 (a); **D-553** (accepted) |
| `ParticipationRuleAnswer` | the K-7 answer, which consumers store as the rule they acted on: answered (source, label, the standing each act requires) or refused (reason, day) | **D-216**; M-TDD-01 rev 4 :64; D-161, D-168; D-368 F5/F6; D-553 |
| `ParticipationVerdict` | `answered` or `refused`, explicit and never inferred | D-368 F5; D-553 |
| `GovernanceDays` | **the one conversion** between a calendar date and Governance's day number | PL-13 P3a; **D-412**, D-415, D-375. Named by the S7 plan Q-2 (citing D-438) as the way d reaches K-7 |

### 1c · The decision on `ExistenceBasis` and `EstablishedExistenceAnswer` (recommendation changed)

**The new evidence:** the accepted precedent for a published contract, `tests/Architecture/ReferenceGeographyPublishedContractTest.php` (G-5a), asserts two things:
- "every contract type is on the published-language allow-list, **and nothing else** of Reference Geography is";
- no public signature names an internal type.

In other words, **the `Published` folder is the contract**, and the list matches it exactly. In `8d3cfbfe4` I recommended leaving the two existence types unlisted. **This changes that recommendation.** The reason:
- both are already published language by D-371;
- they are returned by `OrganisationCalendarQuery::establishedExistence()`, a method of a type that will be listed;
- listing them **closes** the surface. That is the `8d3cfbfe4` observation, now answered.
- It also lets Organisation adopt the same "folder = list" test as Reference Geography.

**Listing is not admission** (§4). No consumer gains anything until a Communication allowlist entry is reviewed.

| | Option | Trade-off |
|---|---|---|
| **A** | **List all 14 unlisted `Published` types** (the twelve and the two). An Organisation contract test asserts "folder = list" | a closed surface, matching the precedent. Two types are listed without a consumer, which is a reading of D-628 (1) beyond the twelve. **Recommended** |
| B | List the twelve; leave the two unlisted (my earlier recommendation) | the literal scope of D-628 (1). The surface stays open, and the folder test must carry two named exceptions |

---

## 2 · Ownership

| Contract | Owner [A] | Basis |
|---|---|---|
| K-4 (the audience), the calendar (PL-13, including `now()`), contact (S-3) | **Organisation** | contract ownership "K-4 → Organisation" (the role mandate's sources; baseline); D-418 (3) (Organisation's clock is the single reader); D-354 and D-101 (Organisation owns person records and contacts) |
| K-7 (participation), `GovernanceDays` | **Governance** | "K-5 and K-7 → Governance"; D-216; D-412 |
| The consumer side (ports, adapters, allowlist, admission) | **Communication** | ADR D-548 §2 item 2: Communication-owned ports; Infrastructure adapters only |

**Membership** owns standing (D-103). Its facts reach Communication **only through K-4**, forwarded raw, never by a Membership read (D-210). **No ownership changes. The context map does not change.**

---

## 3 · The published contract: identifier, versioning and lifecycle [P, except where cited]

**What exists [A]:**
- The list is `tests/Architecture/baselines/published-language.json` (hexagonal baseline §4, A-3).
- The ratchet requires every listed type to exist.
- Changes to published types have so far been recorded as **"named additive changes"** in the providing slice and the type's docblock (P2's `CalendarRefusal`; O-1's `now()`; G-1b's `ParticipationRuleAnswer`).
- **No accepted rule says what is breaking or how a type is withdrawn.** D-257 versions an *event* schema (v1), not a PHP contract. The rules below are therefore proposed.

**Identifier:** the FQCN, as listed. A rename is a withdrawal plus a new type.

**The contract surface:** a type's public methods, public properties and enum cases, and **the meaning and units** of each value (for example epoch µs, `'YYYY-MM-DD'`, the Governance day number).
- **Constructors of published queries are not part of the contract.** `OrganisationCalendarQuery`, `MembersOfScopeAsAt` and `PersonContactQuery` are built from Organisation's internal repositories and ports. Consumers receive them **by injection** and never construct them (rule U-3, §4).

**Change classes:**

| Class | Examples | Process |
|---|---|---|
| **Additive** | a new method; a new factory; a new published type | a **named additive change** in the provider's plan and docblock (the existing practice) |
| **Breaking** (for any consumer on a Communication allowlist or in the ratchet) | removing or renaming a type, method, property or case; changing a signature or a value's type, **unit** or **meaning**; turning a refusal into an answer, or the reverse; **adding a case to a closed enum** (consumers may match exhaustively) | **the Principal's decision before the change.** The consumers are named, from the allowlists and the ratchet, and the change arrives with each consumer's adaptation, or behind a new type |
| **Internal** | a change that breaks only callers inside the provider (as G-1b's factory signatures did) | additive in practice; named in the provider's plan |

*An enum widening that every consumer must treat in the same way* (P2's precedent: "every consumer reacts the same way, undetermined") may be classed additive **only if the type's docblock already says consumers must handle unknown cases**. Otherwise it is breaking.

**Withdrawal:**
1. The provider proposes it in a plan.
2. The type leaves the JSON **in the same commit** as its removal.
3. Any admission entry for it is removed too.
4. **L1 already refuses a withdrawal while a Communication allowlist still names the type.** The guard enforces "no withdrawal under a live consumer".

**Versioning options:**

| | Option | Trade-off |
|---|---|---|
| **V-A** | **No version numbers.** The change classes above, with a Principal decision for breaking changes | matches current practice; the least machinery. **Recommended** |
| V-B | A version per contract in a manifest | visible versions, but nothing reads them today |
| V-C | Parallel versioned types (`…V2`) for every breaking change | no consumer ever breaks, but there are two live types to maintain |

---

## 4 · Admission and consumer-use rules

**Admission [A: D-628 (2); P: mechanism]:** as assessed in `8d3cfbfe4` §2.
- **Option (b), a per-type map `FQCN ⇒ decision`**, is recommended, with two rules:
  - **R-1:** every key is listed and is a Governance type;
  - **R-2:** every value matches a `D-nnn` decision ID.
- (a) does not conform. (c) conforms but is heavier.
- **(b) changes C-1a's accepted guard:** `allowlistProblems`'s second parameter becomes the map, and `test_L4` is rewritten, **keeping its planted refusal of `AuthorityAnswer`**. It narrows L4, so it weakens nothing.

**The admission map at PBDIGIT-462:**
- `NewsletterParticipationRule`, `ParticipationRuleAnswer`, `ParticipationVerdict` ⇒ `D-553`;
- **and `GovernanceDays` ⇒ `D-553`** if Q-462-2 (i) is ruled.
- **At G-1a's acceptance:** `NewsletterSendAuthority`, `AuthorityAnswer` and `AuthorityVerdict` ⇒ G-1a's decision.

**Organisation types** need no admission map. L4 applies to Governance only. Each Organisation type is admitted by its allowlist entry, in the commit of the adapter that needs it, with a planted case (C-1a §5.3, V-2).

**Consumer-use rules (Communication) [A, except U-3 and U-4]:**

| Rule | Text | Source |
|---|---|---|
| U-1 | another context's type is used only in Communication Infrastructure, behind a Communication port | ADR §2 item 2; V-3 |
| U-2 | only a type that is both listed **and** on the allowlist (and, for Governance, admitted) | L1, L3, L4 |
| **U-3** [P] | a published query is **never constructed** by Communication (`new OrganisationCalendarQuery(…)` and similar). It is injected | §3 |
| **U-4** [P] | one d per send: `localDateAt(τ)`, with **K-4's `localDate()` required equal, or the send is refused**. `GovernanceDays::dayOf(d)` forms the K-7 day | D-628 (5) option A; S7 Q-2 |
| U-5 | no Membership type or table, whatever is published | D-210; the prohibited inventory |

---

## 5 · Acceptance criteria [P]

**PBDIGIT-461 (Organisation):**

| ID | Criterion |
|---|---|
| AC-461-1 | `published-language.json` lists exactly the types §1a fixes: under option A, all of Organisation's `Application/Published/` (15, including the already-listed `RootUnitIdentity`); under B, the twelve |
| AC-461-2 | a new **Organisation published-contract test**, mirroring `ReferenceGeographyPublishedContractTest`: (i) no public method (**excluding `__construct`**, §3), return or public property of a contract type names an Organisation Domain or Infrastructure type; (ii) "folder = list" under A, or the list plus two named exceptions under B |
| AC-461-3 | the C-1a fixture switch: test_L1's planted entry and N8 use `App\Contexts\Organisation\Application\Published\NeverListedFixture`. "Listed, not allowlisted" stays covered by the `RootUnitIdentity` cases (`:1126`, `:542`, `:548`). Optionally, assert `class_exists(…NeverListedFixture, false)` is false |
| AC-461-4 | `CommunicationBoundaryTest`'s docblock count is corrected ("eleven" → the ruled number). `CONSUMER_ALLOWLIST` stays `[]` |
| AC-461-5 | the type docblocks carry the change-class rule (§3) for the enums `CalendarRefusal`, `ContactStatus`, `MembersOfScopeRefusal` and `ExistenceBasis`: whether consumers must handle unknown cases |

**PBDIGIT-462 (Governance):**

| ID | Criterion |
|---|---|
| AC-462-1 | the three G-1b types are listed. `GovernanceDays` is already listed |
| AC-462-2 | the admission map is exactly §4's (three entries, or four with Q-462-2 (i)), and R-1 and R-2 hold |
| AC-462-3 | test_L4: `AuthorityAnswer` (listed, not admitted) is flagged; `ParticipationRuleAnswer` is not; an empty map flags every Governance entry |
| AC-462-4 | **no listed Governance FQCN contains `\Domain\`** (D-408: "No Governance Domain type is ever listed") |
| AC-462-5 | G-T5 still passes (D-628 (6)) |

---

## 6 · Architecture-boundary tests (no access to another context's tables or Domain model)

| Boundary | What exists [A] | Gap and proposal [P] |
|---|---|---|
| Another context's **Domain** model, from Communication | the scan's rule 4 flags any other context's Domain type (N7). The ratchet A-3 counts every unlisted cross-context import | none |
| Another context's **Infrastructure** or **Eloquent model**, from Communication | rule 4 (an unlisted, unallowlisted type); the prohibited inventory for the legacy models | none |
| Another context's **tables**, from Communication | `CommunicationDependencyScan::TABLES` lists **only Membership's and the legacy tables** | **GAP:** a raw query on an Organisation or Governance table (for example a person record or the decision log) **is not flagged**. Laravel's query builder is allowed in Infrastructure, so only a table rule would catch it. See Q-PL-4 |
| A Domain type on the provider's **published surface** | Governance: G-T5 (the three G-1b types). Organisation: **no general test** (ContactAnswer has its own) | AC-461-2 for Organisation |
| Publishing a Governance Domain type | D-408 (rule only) | AC-462-4 |
| Communication **constructing** a published query | none | **U-3**, as a scan rule refusing `new` of any allowlisted type whose constructor takes non-published types (Q-PL-5) |

---

## 7 · Questions for the Principal (decide once, with this design)

| ID | Question | Class | Recommendation |
|---|---|---|---|
| Q-461-1 (changed recommendation) | Are the two existence types listed? | optional | **option A: list all 14** ("folder = list", as Reference Geography does) |
| Q-462-1 | How is per-slice admission recorded? | **essential** | **(b) the per-type map, with R-1 and R-2** |
| Q-462-2 | Is `GovernanceDays` admitted with K-7 on D-553? | **essential** | **(i) yes** |
| Q-PL-1 | Are the change classes and the withdrawal rule (§3) adopted for all published language? | **essential** for C-2, which is the first consumer of these contracts | **V-A** |
| Q-PL-2 | Does D-628 (1) replace D-408's "the first importer lists the Governance types in its own slice", for the G-1b types? | optional (record-keeping) | **yes**: D-628 (1) is later and specific. Record it as an amendment to D-408's listing rule for these types; D-408's "no Domain type is ever listed" is unchanged |
| Q-PL-3 | Do U-3 and U-4 become consumer rules? | optional | yes |
| Q-PL-4 | Who closes the table gap (§6), and when? | **essential before C-2's first adapter** | **C-2's first slice extends `TABLES`** with Organisation's and Governance's tables, derived from their migrations. It is Communication's guard. Alternative: a separate Communication item now |
| Q-PL-5 | Is U-3 enforced by the scan, or by review only? | optional | by the scan, in the same slice as Q-PL-4 |

---

## 8 · MEM-07 and order

**This design does not delay MEM-07.**
- MEM-07 part 1 Rev 2.4 (`ed0bb315d`) is waiting for a re-review commission and the Principal's rulings (P-1 … P-5, D-591, Q-R1, R-5). Nothing in it waits on me.
- When the re-review returns, I take MEM-07 first.
- Confirming PBDIGIT-461 and 462 against this design afterwards is a short check.

## 9 · Review requirement

**Artefacts:**
- this file (path and SHA-256 to PDGE);
- `8d3cfbfe4`;
- the two plans;
- `ReferenceGeographyPublishedContractTest.php`;
- `CommunicationDependencyScan.php` (`TABLES`, L1–L4);
- the published types and the Governance types of §1;
- register D-371, D-408, D-536, D-542, D-553, D-628.

**A reviewer should challenge:**
1. Is each type's meaning and defining decision in §1 correct, citing rather than redesigning?
2. Is "folder = list" the right reading of the precedent, and of D-628 (1)?
3. Are the change classes (§3) complete? Is the enum rule right?
4. Is the table gap real? Could anything else in the scan already catch a raw query on an Organisation table?
5. Is the constructor exclusion safe? Could a consumer still reach an internal type through a published query?
6. Is anything here a decision? None is intended.

## What this document is not

Not accepted. Not a ruling. Not a plan. PBDIGIT-461 and 462 stay on hold; once this design is accepted they are revised to it, and I confirm each plan covers it. No file was changed except this one.

## Appendix A · The acceptance checks (written before this design)

```python
"""Acceptance checks for the provider published-language design (written BEFORE it)."""
import re, sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: design does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("8d3cfbfe4" in t and "0b600764" in t, "builds on 8d3cfbfe4")
types=["CalendarRefusal","ContactAnswer","ContactStatus","LocalDateAnswer","MemberOfScope","MembersOfScopeAnswer","MembersOfScopeAsAt","MembersOfScopeRefusal","OrganisationCalendarQuery","OrganisationNowAnswer","PersonContactQuery","ScopeInterval","ExistenceBasis","EstablishedExistenceAnswer","NewsletterParticipationRule","ParticipationRuleAnswer","ParticipationVerdict","GovernanceDays"]
for ty in types:
    need(re.search(rf"\| `{ty}` \|", t), f"type row: {ty}")
for d in ["D-542","D-536","D-354","D-446","D-371","D-418","D-553","D-216","D-412","D-408","D-628"]:
    need(d in t, f"cites {d}")
need("## 2 · Ownership" in t, "ownership section")
need("breaking" in t.lower() and "withdraw" in t.lower(), "versioning and lifecycle")
need("ReferenceGeographyPublishedContractTest" in t, "precedent cited")
need("__construct" in t, "constructor rule")
need("TABLES" in t, "table-access gap")
need("changed recommendation" in t.lower() or "recommendation changes" in t.lower(), "disclosed change of recommendation")
need(re.search(r"AC-4\d1-\d", t) and re.search(r"AC-4\d2-\d", t), "acceptance criteria per item")
need("NeverListedFixture" in t, "fixture switch")
need("MEM-07" in t, "MEM-07 delay answered")
need("essential" in t and "optional" in t, "questions classified")
need("Review requirement" in t, "review requirement")
need("[P]" in t and "[A]" in t, "accepted vs proposed labelled")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
