# C-1b — the Communication domain foundation for Newsletter Release 1: domain and architecture design

**Status: DRAFT — not reviewed, not approved.** PD-Architect, 2026-12-14, under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md` (scope: analysis, specification, design).
**Authority to prepare it:** **D-588 (1)** (committed `eec93d919`), under **D-576 (1)–(2)**. MEM-07 part 1 Revision 2.2 is done (`2820a79c2`) and under review (RV-20261214-01). **If that review returns findings, this design pauses and MEM-07 is revised first** (D-588 (1)).
**What this document is (D-581 (1)):** the domain and architecture design of C-1b. **It is not the slice plan.** File and test allowlists, the TDD sequence and planted faults are PD-Implementation-Engineer's (D-581 (2)). After that plan is written, PD-Architect confirms it covers this design without changing its meaning (D-581 (3)).
**Story:** PBDIGIT-446 (epic PBDIGIT-406). **Not authorised for implementation.** A fresh independent review, a slice plan and a Build Authorisation (D-579) are all still required.
**Risk tier:** **R2** (EP-01 plan required). Assessed with `npm run engineering-path:classify` on `app/Contexts/Communication/Domain/Newsletter/Series.php` and `…/Delivery.php`, 2026-12-14 (`app/Contexts/*/Domain/**`).
Engineering briefing: 877093ae305b4584a2d68b312f272fcf (refusal MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Communication/Domain/Newsletter/Series.php --task "C-1b Communication domain foundation design")

> **EKS contribution record (unedited):**
> - **Contribution:** refusal `877093ae305b4584a2d68b312f272fcf` at repository commit `eec93d9191164df2a68c41d381272d325196f729`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

The refusal is expected: the only knowledge package is the non-authoritative Membership pilot. **No architectural answer is taken from EKS.** Every answer below is from the record cited at its point of use.

**Labels:** **[A]** accepted (a decision record, or a ruled question of an approved plan) · **[P]** proposed by this design · **[U]** unresolved (referred).

---

## 0 · Canonical discovery: this design consumes, it does not create a second

C-1b was **already specified at plan level** in the C-1 plan (`docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md`, Rev 2.4.20) §8.1–§8.4: rules **§8.3 D-1 … D-20** and `AnswerEvidence`. Revisions of that plan were reviewed many times, and its C-1b rulings (Q-C1-7, Q-C1-8, Q-C1-11 (a)) were made by the Principal.

**This design consumes §8 as its source.** It re-expresses §8 in domain and architecture terms, as D-581 (1) requires. It **adds only what §8 leaves open** (§9 of this document, Q-C1b-1 … Q-C1b-5), each marked [P] or [U].

**Stale banner, disregarded as instructed:** the plan header says "C-1a not accepted". **D-561 (2) accepted C-1a** for development and test. **D-561 (3)** let C-1b be planned, and **D-576 (1)** moved that work to PD-Architect.

**ID notice:** the C-1 plan's rule IDs "D-1 … D-20" are **not** register decisions. This document cites them as **§8.3 D-n**. Its own design rules use **CB-n** (invariants) and **AC-n** (acceptance criteria).

---

## 1 · Business capability and scope

**Capability [A]:** the **minimum root-level Newsletter Release 1 journey**, the second step of PublicDigit's first working capability: **Membership → Newsletter → root-level Forum** (D-423). R1 scope comes from **D-351 (3)**: series and issues at the **root unit** scope (D-114).

**What C-1b contributes [A]:** the **Communication-owned domain model only** — `Series`, `Issue`, `SendSnapshot`, `Delivery` with their invariants, in pure PHP. No journey step is complete because of C-1b alone (C-1 plan §14.0a). The journey's other parts are other slices:

| Need | Owner | Slice |
|---|---|---|
| who may send, establish, draft | Governance (K-5, the series answers) | G-1, PBDIGIT-450 |
| who the audience is | Organisation (K-4) filtered by Governance's participation rule (K-7) | O-1, G-1b; C-2 consumes |
| the time of a send | Organisation's published `now()` (O-1) | C-2 consumes |
| the contact address at delivery | Organisation's `PersonContactQuery` (D-354) | C-2/C-3 consume |
| orchestration, ports, adapters | Communication Application/Infrastructure | C-2, C-3 |
| persistence, concurrency, the claim race | Communication Infrastructure (PostgreSQL) | C-3, C-4 |

**The business rules C-1b protects:**
- **D-151:** opt-out per series, re-subscribe later; editors see counts, never who.
- **D-213 (1) / D-161 / D-168:** the audience is members of the scope filtered by the participation rule. **C-1b records** that audience; it does not compute it.
- **D-354:** no address in the snapshot; the contact is read at delivery.
- **D-58:** nobody sends without designated authority. C-1b holds the **evidence** of the authority, never the authority logic.

---

## 2 · Ubiquitous language

| Term | Meaning in Communication | Source |
|---|---|---|
| **Series** | Communication's **local operational record** of a newsletter series named in Governance's designation: its organisation, its reference, and the per-series opt-outs. **Not a designation, not an establishment** | ADR §2.1; D-548; §8.1; S-7 §4 |
| **SeriesRef** | the series as Governance names it (D-361); opaque to Communication | S-7 §4; Q-13 (b) |
| **Issue** | one newsletter of a series: subject and plain-text body; drafted, then **sent once** | S-7 §4; Q-9 |
| **Send** | the act that freezes an issue's audience and the answers it relied on into a **SendSnapshot**, and creates one **Delivery** per recipient | S-7 §4.3–§4.4 |
| **SendSnapshot** | the immutable record of **who was eligible, when (τ, d), and on which answers** (K-4, K-5, K-7). **Holds no address** | ADR §2.6; D-354; §8.3 D-5 |
| **Recipient** | a person in a snapshot: `PersonRef` plus **inclusion basis** | §8.1; S-7 §4.3 |
| **PersonRef** | Communication's **own** opaque, non-empty reference to an organisation's person. Never Membership's or Organisation's type | §8.1; Q-C1-8; §8.3 D-19 |
| **AnswerEvidence** | Communication's record of an answer another context gave: source, label, rule, `closedThrough` and its unit. **Evidence, not the other context's type** | §8.4; C1P-6 |
| **Delivery** | the record of getting one issue to one recipient, with a truthful state | M-TDD-01 rev 4 :185; ADR §2.7; Q-15 |
| **Attempt** | an open try at delivery, recorded **on the delivery itself** (token, start, count). Not a state | S-7 §4; S7R23-1 |
| **Opt-out** | a person's choice not to receive a series; reversible (re-subscribe) | D-151; S-7 Q-7 |
| **Exclusion** | a delivery not made, for a stated reason: opted-out, no-contact, unknown-person | S-7 §4; T-4 |
| **Outcome-unknown** | the provider's result is uncertain. **Never success, never retried automatically** | ADR §2.7; Q-15 |
| **τ / d** | the send's instant (**`int` epoch µs**) and local day (**`Y-m-d` string**) | ADR §2.4; D-551 Q-C1-11 (a) |

---

## 3 · Domain model: aggregates, entities and value objects

### 3.1 Aggregates and their boundaries [A: §8.1, §8.3; boundary reasoning P]

| Aggregate | Root | Holds | Why it is its own consistency boundary |
|---|---|---|---|
| **Series** | `Series` | `TenantId`, `SeriesRef`, the set of opted-out `PersonRef`s | opt-outs change per person and per series, independently of any issue (D-151) |
| **Issue** | `Issue` | `TenantId`, `IssueId`, `SeriesRef`, subject, plain-text body, state (draft / sent), the `SendCommandKey` and the `SendSnapshot` once sent | "sent once" and the repeat semantics (§8.3 D-3, D-4) must be decided atomically with the snapshot |
| **Delivery** | `Delivery` | `DeliveryKey` (issueId, personRef), `DeliveryState`, `ExclusionReason?`, the attempt (`AttemptToken?`, start, `attempts`) | **each delivery is claimed, attempted and resolved independently** (§4.4 of S-7); one per (issue, recipient) |

**Cross-aggregate rules, and where they live:**
- **An opt-out suppresses a pending delivery** (S-7 §4.3). The Domain expresses the **effect** (§8.3 D-9: at claim, an opted-out recipient → `excluded(opted-out)`). **The linearisation of the opt-out with the claim is C-4's** (a PostgreSQL advisory lock). C-1b does not claim to provide it.
- **One delivery per (issue, recipient)** follows from the snapshot's unique recipients (§8.3 D-5). Uniqueness in storage is C-3's.

### 3.2 Value objects and enums [A: §8.1]

`SeriesRef` · `IssueId` · `SendCommandKey` (the send command's idempotency key, S7P-13) · `DeliveryKey` (issueId, personRef — the key passed to the mail port) · `Recipient` · `PersonRef` · `AnswerEvidence` · `AttemptToken` · enums `DeliveryState`, `ExclusionReason`, `ProviderOutcome` (`NotReceived`, `Accepted`, `Rejected`, `Pending`, `Indeterminate`) · exceptions `InvalidNewsletterValue`, `NewsletterTransitionRefused` · `TenantId` (from Shared).

**One addition proposed:** `InclusionBasis`, an enum for `Recipient` (Q-C1b-1, §9). It needs a reviewed amendment of §8.1's file set.

### 3.3 `AnswerEvidence` [A: §8.4]

`AnswerEvidence(source, label, ?rule, ?closedThrough, closedThroughUnit)`.
- `rule` carries K-7's rule.
- `closedThrough` is **nullable**, because Governance's answers carry `?int` and K-4's carries `int`. Its unit is named by the providing answer.
- **The K-5 and K-7 slots are provisional until C-2 maps G-1's published answers** (§8.4).

**Fit check [P], for information only:** G-1b's accepted K-7 answer (`ParticipationRuleAnswer::answered(closedThrough, day, source, label, toReceiveNewsletters, toPost, toRead)`, branch commit `49d6ca4d1`, accepted by D-553 (1), **not merged**) maps onto `AnswerEvidence`:
- `toReceiveNewsletters` → `rule`;
- `closedThrough` → `closedThrough`.

Its `day` (`int`) is not part of `AnswerEvidence`; the snapshot's d is a `Y-m-d` string. **Mapping is C-2's.** See Q-C1b-4.

---

## 4 · Invariants

Each CB-n restates an accepted rule (§8.3) in domain terms. **No meaning is changed.** Where this design adds something, it is marked [P].

| ID | Invariant | Source |
|---|---|---|
| **CB-1** | A `Series` belongs to exactly one organisation (`TenantId`). **It has no open/closed state and no `close()` operation, and no `Delivery` takes series state as input.** Closing is undefined in the approved sources and **deferred to C-2** | §8.3 D-1; Q-C1-7 (ruled 2026-12-10) |
| **CB-2** | Opt-out is per series, by `PersonRef`. Re-subscribe is allowed. Both are **idempotent** | §8.3 D-2; D-151; S-7 Q-7 |
| **CB-2a** [P] | **The Series exposes whether one given person is opted out, and how many are; it exposes no list of who.** Opt-outs enter at reconstitution as a typed variadic (`PersonRef ...$optedOut`) | D-151 ("editors see how many opted out, never who"); S-7 Q-7; D-20. See Q-C1b-2 |
| **CB-3** | An `Issue` has a **non-empty subject** and a **plain-text body**; it is editable **only as a draft**; it is **sent once** | §8.3 D-3; Q-9 |
| **CB-4** | Repeat semantics: a send with the **same** `SendCommandKey` returns the existing send; a **different** send of a sent issue is refused | §8.3 D-4; S7P-13 |
| **CB-5** | A `SendSnapshot` is **immutable** and holds: τ (`int` epoch µs); d (`Y-m-d`, validated with `checkdate`); recipients `{PersonRef, inclusion basis}`, **unique per person**; and `AnswerEvidence` for K-4, K-5 and K-7. **It has no address field** | §8.3 D-5; ADR §2.6; D-354; D-551 Q-C1-11 (a) |
| **CB-6** | An **empty** recipient set is a **complete** snapshot with zero deliveries, never a failure. (An **audience refusal** is never turned into an empty audience; refusal is decided in C-2 before any snapshot exists) | §8.3 D-6; ADR §2.6 |
| **CB-7** | A `Delivery` exists per (issue, recipient). Its states: `queued`, `handed-to-provider`, `accepted`, `rejected`, `failed`, `excluded(reason)`, `outcome-unknown` | §8.3 D-7; M-TDD-01 :185; Q-15 |
| **CB-8** | A claim is allowed only from `queued`, or from `failed` below the retry bound, with **no open attempt**. A second claim is refused | §8.3 D-8; S7R23-1, S7R23-5 |
| **CB-9** | At claim, an opted-out recipient → `excluded(opted-out)`, and the attempt is cleared | §8.3 D-9 |
| **CB-10** | A result applies only with the **matching `AttemptToken`** (compare-and-set). A stale token changes nothing | §8.3 D-10; S7R24-4 |
| **CB-11** | Outcome mapping: `NotReceived` → `failed` (attempts + 1) · `Accepted` → `accepted` · `Rejected` → `rejected` · `Pending` → `handed-to-provider` · `Indeterminate` → `outcome-unknown`, **never `failed`** | §8.3 D-11; S7R23-2 |
| **CB-12** | `handed-to-provider` is never recorded without a provider outcome | §8.3 D-12 |
| **CB-13** | Sweep: an open attempt older than the lease → `outcome-unknown` (token kept). `outcome-unknown` is never claimable. A late outcome with the matching token supersedes it: `Accepted` → `accepted`, `Rejected` → `rejected`, `NotReceived` → `failed` (retryable), `Pending` → `handed-to-provider`, `Indeterminate` → stays `outcome-unknown` | §8.3 D-13; S7R23-3 |
| **CB-14** | Tokens are cleared for `failed`, `accepted`, `rejected` and `handed-to-provider`, and kept only for `outcome-unknown` | §8.3 D-14; S7R24-3 |
| **CB-15** | `accepted` and `rejected` are terminal. A failure is never `accepted`. `handed-to-provider` is terminal in R1 | §8.3 D-15; S7R24-5 |
| **CB-16** | **Tenant isolation:** an issue of organisation A cannot be added to a series of B, and a delivery of A's issue cannot be built for B | §8.3 D-16; CLAUDE.md Rule 9 |
| **CB-17** | Domain exceptions carry **no personal data**: no `PersonRef` value in any message | §8.3 D-17; S-7 §9 |
| **CB-18** | Contact outcomes, with the matching token: `no-contact` → `excluded(no-contact)`; `unknown-person` → `excluded(unknown-person)`; `unavailable` → attempt cleared, state unchanged. A stale token writes nothing | §8.3 D-18; S7R24-3/4 |
| **CB-19** | `PersonRef` is opaque and non-empty: empty or whitespace-only is refused; any other string is accepted unchanged and compared exactly; no format is checked or inferred | §8.3 D-19; Q-C1-8 |
| **CB-20** | **Typing (D-20):** every public parameter, return and property type is in the allowlist (`int`, `string`, `bool`, `float`, `null`, `void`, `never`, `self`, `static`, a Communication Domain class or enum, `TenantId`). **`array` is allowed only as a return type.** **No `mixed`, `object`, `iterable`, `callable`, `\Closure` or foreign class**; no date class. **Every Domain class except enums is `final`.** Collections enter as **typed variadics** | §8.3 D-20; D-551 Q-C1-11 (a) |
| **CB-21** | **The Domain never reads a clock.** Time and tokens enter as arguments (`now`, `startedAt`, `lease`, `bound`, `AttemptToken`). The retry bound and the lease are **constructor parameters**; their values are C-3's | §8.1; C1P-11; §14.1 assumptions |
| **CB-22** | **The Domain holds no authority logic.** It records that a send was authorised **by evidence supplied by the Application layer**; it never decides, checks or changes a designation, an establishment or a series status | C-1 plan §4; ADR §2.5; Q-13 (b); D-58 |

---

## 5 · State transitions

### 5.1 Series [A]

**One state only, `open`.** Operations: `optOut(PersonRef)`, `resubscribe(PersonRef)`, both idempotent. **No closing** (CB-1).

### 5.2 Issue [A]

```
Draft ──edit (subject, body)──▶ Draft
Draft ──send(SendCommandKey, SendSnapshot)──▶ Sent ■
Sent  ──send(same key)──▶ Sent (returns the existing send; no change)
Sent  ──send(different key)──▶ refused (NewsletterTransitionRefused)
Sent  ──edit──▶ refused
```

### 5.3 Delivery [A]

| From | Event | Guard | To | Attempt |
|---|---|---|---|---|
| `queued` | claim | no open attempt | (same state, attempt open) | set token, start |
| `failed` | claim | attempts < bound; no open attempt | (same state, attempt open) | set token, start |
| claimed | opted out at claim | — | `excluded(opted-out)` | cleared |
| claimed | contact `no-contact` / `unknown-person` | matching token | `excluded(no-contact)` / `excluded(unknown-person)` | cleared |
| claimed | contact `unavailable` | matching token | unchanged | cleared |
| claimed | `NotReceived` | matching token | `failed` (attempts + 1) | cleared |
| claimed | `Accepted` | matching token | `accepted` ■ | cleared |
| claimed | `Rejected` | matching token | `rejected` ■ | cleared |
| claimed | `Pending` | matching token | `handed-to-provider` ■ (R1) | cleared |
| claimed | `Indeterminate` | matching token | `outcome-unknown` | **kept** |
| claimed | sweep: attempt older than the lease | — | `outcome-unknown` | **kept** |
| `outcome-unknown` | a late outcome | matching token | per CB-13 | per CB-14 |
| any | an outcome with a stale token | — | unchanged | unchanged |

■ = terminal. `excluded(…)` is terminal. `outcome-unknown` is not claimable, and leaves only by a late outcome with the matching token.

---

## 6 · Published-contract dependencies (none imported by C-1b)

**C-1b imports no other context** (CB-22; the C-1a guard, accepted by D-561 (2)). The table names the contracts **later slices** consume. The Domain sees each only as `AnswerEvidence` or as primitive arguments.

| Contract | Owner | Consumed in | Enters the Domain as |
|---|---|---|---|
| **K-4** `MembersOfScopeAsAt` — the audience at τ | **Organisation** | C-2 adapter | `Recipient`s + K-4 `AnswerEvidence` |
| **K-5** `sendNewsletter` — authority to send | **Governance** | C-2 adapter | K-5 `AnswerEvidence` (provisional slot) |
| **K-7** participation rule (G-1b `ParticipationRuleAnswer`) | **Governance** | C-2 adapter | K-7 `AnswerEvidence` (provisional slot) |
| series establishment and status (PBDIGIT-450; G-1a/G-1c) | **Governance** | C-2 | **nothing in C-1b** (CB-22; Q-C1b-5) |
| `now()` and `localDateAt` (O-1) | **Organisation** | C-2 adapter | τ (`int` µs), d (`Y-m-d`) |
| `PersonContactQuery::contactFor` | **Organisation** | C-3 adapter | contact outcome only; **the address never enters the Domain** (D-354) |

**Never consumed by Communication [A]:** Membership in any form (D-210; CR-02:37; ADR §2.3) · the login address (D-179, D-354) · the legacy newsletter · any Governance Domain type (D-408). **Standing and audience arrive through K-4; participation is K-7's** (baseline :166).

**Decided, not reopened:** Q-450-1 … Q-450-7 (D-552 (2)). C-1b neither depends on them nor alters them.

---

## 7 · Hexagonal layering and explicit exclusions

| Layer | C-1b content | Rule |
|---|---|---|
| **Domain** `app/Contexts/Communication/Domain/Newsletter/` | everything in §3–§5 | pure PHP; no Laravel, no database, no other context; the C-1a guard's F1–F11 and the 129-function allowlist apply (D-551 Q-C1-10 (i), D-561 (2)) |
| Application | **none in C-1b** | C-2 |
| Ports | **none in C-1b** | C-2 (Communication-owned, S-7 §4) |
| Infrastructure | **none in C-1b** | C-3 |

**Explicit exclusions [A unless marked]:**
- **Closing a series** — what it does is not invented here (Q-C1-7; C-2).
- Designation, establishment and series status — Governance's (CB-22).
- Audience acquisition, authority checks, the calendar — C-2.
- Contact lookup, the mail provider, persistence, SQL compare-and-set — C-3.
- Advisory lock and the claim race — C-4.
- **Any address** in the snapshot or the Domain (D-354; ADR §2.6).
- Named capacities and lower-unit scopes — Release 2 (D-351 (5); D-213 (2); Q-450-2/3).
- Templates, attachments, scheduling, tracking — Q-9.
- A public unsubscribe link — S-7 Q-7.
- Formal notices — not newsletters (D-151).
- Routes, controllers, commands, jobs, loggers — Q-14.

---

## 8 · Acceptance criteria (design level)

Each criterion must be satisfied by any implementation. **Turning them into tests is the slice plan's work (D-581 (2)).**

| ID | Criterion | Invariants |
|---|---|---|
| **AC-1** | A series of organisation A rejects an issue of organisation B, and a delivery cannot be built across organisations (two `TenantId`s) | CB-1, CB-16 |
| **AC-2** | Opting out twice, or re-subscribing twice, leaves the same result; opt-out then re-subscribe restores receipt | CB-2 |
| **AC-3** | The Series answers "is P opted out?" and "how many?" and offers **no** way to list who | CB-2a |
| **AC-4** | An issue with an empty subject is refused. A sent issue cannot be edited. A second send with the same key returns the first; with a different key it is refused | CB-3, CB-4 |
| **AC-5** | A snapshot cannot be changed after construction; duplicate recipients are refused; d = `2026-02-30` is refused; **the snapshot type has no address field** | CB-5 |
| **AC-6** | A send with zero recipients produces a complete snapshot and zero deliveries | CB-6 |
| **AC-7** | Every row of §5.3 holds, including a stale token changing nothing and `Indeterminate` never becoming `failed` | CB-7 … CB-15, CB-18 |
| **AC-8** | No exception message contains a `PersonRef` value | CB-17 |
| **AC-9** | An empty or whitespace `PersonRef` is refused; any other string is kept exactly | CB-19 |
| **AC-10** | Every public signature passes the D-20 type allowlist; every non-enum Domain class is `final`; no public `array` input | CB-20 |
| **AC-11** | No Domain class reads a clock or imports another context; the C-1a guard passes on the C-1b Domain | CB-21, CB-22 |

---

## 9 · Open questions

All the questions below are **optional**: none changes the correctness of the accepted rules. **Essential questions: none found.** If the Principal or the reviewer classifies one as essential, the gate outcome is **BLOCKED** on it.

| ID | Question | Exact source | Class | Options and recommendation |
|---|---|---|---|---|
| **Q-C1b-1** | How is a recipient's **inclusion basis** represented? | §8.1 names `Recipient {PersonRef, inclusion basis}` but no type; S-7 §4.3; D-213 (1)–(2); D-351 (5) | optional (a §8.1 file-set amendment) | **(A)** an enum `InclusionBasis` with one R1 case, *member in scope* (D-213 (1)); the Release 2 capacity case is added later (D-213 (2)) — **recommended**: typed, D-20-compliant, and it makes the R1 boundary visible. (B) an opaque string — weaker, invites drift. |
| **Q-C1b-2** | How are opt-outs exposed without breaching D-151 "never who"? | D-151; S-7 Q-7; §8.3 D-5 note (collection amendment) | optional (affects C-3's store design) | **(A)** CB-2a: no enumerating getter; reconstitution by `PersonRef ...$optedOut`; each `optOut`/`resubscribe` reports whether it changed anything, so C-3 persists the single change — **recommended**: it enforces D-151 structurally and needs no collection value object. (B) an enumerating getter "for persistence only" — relies on discipline. (C) an owned collection value object (the §8.1 amendment the C-1 plan foresaw). |
| **Q-C1b-3** | Does `Series` carry its unit scope? | S-7 §4 "Series (root unit; …)"; §8.1 (no scope field); D-351 (3); Q-450-3 (c) | optional | **(A)** no scope field in R1: every R1 series is root-scoped, and Governance already refuses non-root establishments (Q-450-3 (c)); Release 2 adds it — **recommended**. (B) a scope field now — it models Release 2 early. |
| **Q-C1b-4** | Fix the K-5/K-7 `AnswerEvidence` slots now, given G-1b's accepted K-7 answer? | §8.4 ("provisional until C-2"); D-553 (1); branch commit `49d6ca4d1` | optional | **(A)** keep them provisional as §8.4 says; C-2 maps — **recommended**: G-1b is not merged, and K-5's published shape for newsletters is not yet consumed. (B) fix the K-7 slot now from `ParticipationRuleAnswer`. |
| **Q-C1b-5** | Does `Series` record the Governance answer under which it was established? | ADR §2.5; S-7 §4 `EstablishSeries`; Q-450-1 (a) (answer-time composition); §8.1 | optional | **(A)** no: a Series is a local operational record; establishment and status are Governance's, read at answer time; **each send's snapshot records the K-5 evidence it relied on** — **recommended**. (B) record establishment evidence on the Series — it duplicates Governance's fact and goes stale. |

**Not questions:**
- What closing does — **deferred to C-2** by the Principal (Q-C1-7). **Not reopened.**
- Q-450-1 … 7 — decided (D-552).
- Counsel's legal basis (D-151 [LQ], D-158) — a **production** gate, not a design question.

**Gate outcome:**
- The C-1b design is **ready for an independent review.**
- It is **not accepted and not ready for implementation.** A slice plan (D-581 (2)), its review by tier (D-585) and a Build Authorisation (D-579) are required.

---

## 10 · Review requirement (for a commission under the RB-17 procedure; depth by risk tier, D-585 — R2)

**Artefacts:**
- this document, **committed, with its SHA-256 stated in the commission**;
- the C-1 plan Rev 2.4.20 §2–§4, §8.1–§8.4, §14.0–§14.1 and the Q-C1-7/Q-C1-8 rulings (§14 table);
- S-7 plan Rev 2.4.1 §4–§4.4 and the Q table;
- the Communication ADR (`ADR_20261210_1200`);
- the ratified baseline (D-214) :104–105, :166, :175;
- register D-58, D-151, D-158, D-161, D-168, D-213, D-351, D-354, D-423, D-548, D-551, D-552, D-553, D-561, D-576, D-581, D-585, D-588 — **operative text**;
- G-1b's `ParticipationRuleAnswer` at `49d6ca4d1` (read only).

**A reviewer should challenge:**
1. **Consumption, not invention:** does every CB-n restate §8.3 without changing its meaning? Is every addition (CB-2a, `InclusionBasis`, §3.1's boundary reasoning) marked [P] and justified?
2. **Ownership:**
   - Does anything in the Domain decide authority, establishment, series status or audience (CB-22)?
   - Does anything read or name Membership?
   - Does standing arrive only through K-4, and participation through K-7?
3. **Closing:** is any closing behaviour implied anywhere, for example by a state, a guard or a delivery input (CB-1)?
4. **No address:** can an address enter the snapshot or any Domain type (CB-5, §6)?
5. **D-151:** does CB-2a enforce "never who" without blocking what C-3 needs (Q-C1b-2)?
6. **Typing:** do CB-20 and the variadic reconstitution satisfy D-20, with no `mixed`, `object` or `iterable` input and τ/d typed as ruled?
7. **The delivery state table (§5.3):** complete and consistent with CB-7 … CB-15 and CB-18? Any state that could report success falsely?
8. **Tenant isolation:** is CB-16 sufficient at Domain level?
9. **Aggregate boundaries (§3.1):** are Series, Issue and Delivery the right consistency boundaries? Is the opt-out/claim linearisation correctly left to C-4?
10. **Design vs slice plan (D-581):** does anything here stray into file lists, test sequences or planted faults?
11. **Open questions:** are Q-C1b-1 … 5 correctly classified as optional? Is any already answered by the record?
12. **Anything presented as settled that the record does not settle**, or the reverse.

---

## What this document is not

Not reviewed. Not approved. Not a slice plan. Not an implementation authorisation. It does not reopen Q-C1-7, Q-C1-8, Q-C1-11 or Q-450-1 … 7. **It pauses if RV-20261214-01 returns MEM-07 findings** (D-588 (1)).

## Traceability

D-588 (1) (`eec93d919`) · D-576 · D-581 · D-585 · D-579 · D-561 · D-551 (Q-C1-10 (i), Q-C1-11 (a)) · D-552 (Q-450-1 … 7) · D-553 (1) (G-1b) · D-548 (S-7, ADR) · D-423 · D-351 (3), (5) · D-58 · D-151 · D-158 · D-161 · D-168 · D-213 · D-354 · D-210 · D-408 · D-179 · baseline D-214 :104–105, :166 · C-1 plan Rev 2.4.20 §8.1–§8.4 (rules D-1 … D-20, `AnswerEvidence`), §14 (Q-C1-7, Q-C1-8) · S-7 plan Rev 2.4.1 §4, Q-7, Q-9, Q-13, Q-14, Q-15 · ADR_20261210_1200 §2 · G-1b `ParticipationRuleAnswer` (`49d6ca4d1`) · PBDIGIT-446, PBDIGIT-406.
