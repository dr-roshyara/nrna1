# S2-6 preflight: the Governance → Membership push contract (2026-11-16)

| | |
|---|---|
| **Story** | PBDIGIT-354, step S2-6 (the last Membership lifecycle step) |
| **Author** | Claude (Session A), read-only investigation. **Not an independent review; decides nothing.** |
| **Code state** | `election-flow-updated` at `9442f686c` (S2-1 … S2-5 done) |
| **Verdict** | **Partly sufficient.** What Governance may push, per-part idempotency, group atomicity, routing and provenance are accepted. **Five contract elements are missing or rest only on proposed text:** future-dated parts, out-of-order arrival, the report-back channel, the message schema, and Governance record corrections. **Implementation should not start until the Principal decides Q-10 … Q-13** (Q-14 can be deferred). |

## 1. In plain language

When an organ of the organisation (for example the board) **decides** something about a member (exclusion, annulment of an earlier membership act, renewal by resolution), Governance records the decision. Membership must then **apply** it to the membership record. That is S2-6.

**What is clear today:**
- **Which decisions Membership receives:**
  - an exclusion;
  - an annulment, either by the competent body or by applying a tribunal remedy;
  - renewals decided by resolution, possibly as an all-or-nothing group.
- **Delivery and idempotency:** each decided part is applied once, however often it is delivered. A group applies entirely or not at all.
- **Provenance:** the result records which decision caused it.

**What is not clear**, and must be decided rather than invented:
1. What happens when a decision takes effect **in the future**, since nothing future-dated may enter the membership ledger.
2. What happens when decisions **arrive in the wrong order**, e.g. an annulment before the decision it annuls.
3. **How Membership tells Governance** "applied" or "could not apply, because …".
4. **The exact message** Governance sends.

## 2. Sources inspected

| Source | Status | What it says for S2-6 |
|---|---|---|
| S2 plan §4 row S2-6 (`docs/plans/20261115-0510-…-plan.md:118`) | **approved, D-236** | "Push shapes, Membership's side: apply an exclusion part (K-6); grouped renewals (marker with a unique group key, all or none, size bound); the Annul push. **Proven with a test producer; the real producer is S3**" |
| M-TDD-01 rev 4 §4 K-6, §5.1 (`docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-…md`) | accepted (D-209, D-223 notes) | K-6: "the Resolution part, outbox → inbox, idempotent per part; **applied / inapplicable, reported back**". §5.1: "Apply an exclusion: pushed Resolution part; `End(exclusion)` with the part as authority evidence; open period, else `Inapplicable`". Annul: "push only: a Resolution part (category A) or a tribunal remedy applied by Governance as `RemedyApplied`" |
| Governance completion tactical design rev 5 (`…/2026-11-12-governance-completion-tactical-design.md`) | **accepted with conditions, D-208**; build gates GC-1 … GC-17 **not executed**; **"Starting point: … Proposed: governance model GM §20.1, §33, §40–§41"** | §2.2 `exclude-member` (organ only; subject = member's PersonRef, period ref + **part reference**; evaluated for the decision date); §2.5 the two Annul routes; §3.1 the Part record (part id, type and content, effective date, dependencies, **indivisible group**, competence evaluation); §4 **C-1b** (push; "the part reference with its competence evaluation as authority evidence"; "records the outcome (applied / inapplicable with reason) and **reports it back (GM §33.3)**"); §5 T-1 (a part's effective date may differ from its decision date), **T-3** ("applying parts … separate, per part, keyed by part, with recorded outcome; indivisible groups via GroupApplication"); GC-3, GC-15, GC-17 |
| D-177 Renew / Suspend / Restore design rev 6, §7 and C-3, M-8 (`docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md:121–125, 244–262, 300`) | accepted (D-177) | renewals by resolution: **each member's renewal its own part by default; a declared indivisible group all or none**, in one transaction under the clock lock; **above a measured size bound refused as `Inapplicable(too large)`**; crash → GroupApplication stays Prepared, retry idempotent; **M-8: a group marker with a database-unique key (resolution id, group id), inserted before any append** |
| D-202, D-206, D-208, D-212, D-240 (decision register) | accepted | D-202 per-part records; D-206 Annul by push only; D-212 the tribunal-exclusion route **waits** (needs an Adjudication change request and a Governance addition; not release 1); **D-240: a pushed exclusion on / after a pending scheduled resignation's date is refused "as inapplicable"** |
| ADR-MP Messaging Platform (`docs/adr/ADR-MP-Messaging-Platform.md`) | **accepted 2026-07-07** | outbox → dispatcher → one inbox message per consumer; replay lands on inbox dedupe; **"Cross-message ordering is explicitly NOT owned … any in-order need is a new ADR"**; consumer atomicity; organisation propagated |
| Platform routing design §3.4, ISO-9 (`…/2026-11-12-platform-organisation-routing-isolation-tactical-design.md:92–103`) | accepted (D-233, PBDIGIT-345) | per-organisation relay; consumers run in the same organisation context; **an event naming another organisation is dead-lettered and alerted**; at least once; consumers idempotent |
| Code | — | **No Governance producer, Resolution, Part or DecisionLog exists in Governance's code.** The `inbox_events` table and `Shared\Infrastructure\Inbox\Inbox` are **central only**: no organisation database has an inbox. Membership's kernel already has `decideEnd` (kind `exclusion`), `decideAnnul` (decision provenance required, RA §9), `decideRenew`; `EndMembershipHandler` refuses an exclusion by pull (`ExclusionIsPushOnly`); D-240 / D-245 at the append |

## 3. Contract inventory

| # | Element | Classification | Evidence / note |
|---|---|---|---|
| 1 | **Decision types** | **accepted and documented.** Implemented: no (no producer; Membership's kernel decisions exist) | exclusion part (C-1b, K-6); Annul route 1 (`annul-membership-act` part); Annul route 2 (`RemedyApplied`); renewals by resolution, single parts or an indivisible group (D-177 C-3). **Out of scope:** tribunal exclusion (D-212, waits) |
| 2 | **Decision identity** | **documented in concept; concrete form missing** | "idempotent per part" (C-1b, T-3); group key = (resolution id, group id) (M-8). **The concrete identifiers (format, scope per organisation) are not defined:** Governance is not built (→ Q-13) |
| 3 | **Duplicate delivery** | **accepted and documented** | ADR-MP inbox dedupe; per-part keying (T-3); M-8 group marker. Membership can key its append on the part id (its existing command keys) |
| 4 | **Ordering, late, out of order** | **missing / ambiguous** | ADR-MP: ordering not owned. **Not specified:** an Annul arriving before its target fact; a part arriving after a newer decision about the same member (→ **Q-11**) |
| 5 | **Replay** | **accepted and documented** | redelivery lands on dedupe (ADR-MP); "retry is idempotent on the group key" (D-177 C-3) |
| 6 | **Reversal and supersession** | **partly documented** | a reversal is a **new decision** (Annul route 1) or a **remedy** (route 2) (D-206, GD-1). **Not specified:** whether a Governance *record correction* (§3.3, e.g. a mistyped effective date) is pushed to Membership as a Correct (→ **Q-14**) |
| 7 | **Authority** | **accepted and documented** | Membership **does not ask** (C-1b); the part's competence evaluation is the authority evidence; maps onto Membership's `AuthorityEvidence` / `AuthorityBasis` (outcome authorised, `competenceKind` worked-out / asserted, `decisionRef` = the part). For route 2, the `RemedyApplied` fact is the decision provenance (GC-17) |
| 8 | **Routing** | **accepted and documented (mechanism)**; the subject shape is documented | per-organisation relay, ISO-9; subject = (member's PersonRef, period ref) + part ref (§2.2) |
| 9 | **Transaction boundaries** | **accepted and documented** | Governance: one Resolution in one transaction (T-3). Membership: each part applied in its own transaction with its outcome (T-3, ADR-MP consumer atomicity); **a group in one transaction under the clock lock, all or none** (D-177 C-3) |
| 10 | **Failure handling** | **partly documented** | applied / inapplicable (with reason) recorded (C-1b); group Prepared → Completed / Inapplicable; crash → retry (C-3); size bound → `Inapplicable(too large)`; handler failures park / dead-letter (ADR-MP). **Not specified:** which Membership refusals are *inapplicable* (final) and which are *retry* (e.g. the ledger clock did not advance); future-dated parts (→ **Q-10**) |
| 11 | **Audit and provenance** | **accepted and documented** | the part (route 1) or `RemedyApplied` (route 2) as decision provenance (RA §9, GC-17); D-212 likewise for tribunal exclusion |
| 12 | **Security and isolation** | **accepted and documented** | ISO-9; `organisation_identity` foreign keys; dedupe against replay. **Note:** with no organisation-database inbox, the per-part key in Membership's own idempotency table is the dedupe (no generic inbox needed) |
| — | **Report-back channel** ("reported back") | **missing (rests on proposed text only)** | C-1b cites **GM §33.3, which is "Proposed"**. No accepted Membership → Governance message, store or query (→ **Q-12**) |
| — | **Message schema** (Published Language of the push) | **missing** | §3.1 lists the Part's record fields; no accepted message schema, version or field set for the Governance → Membership push (→ **Q-13**) |
| — | **Inapplicable outcome storage** | **technical, derivable; needs a migration** | an applied part leaves a fact; an inapplicable one leaves nothing in today's schema. Recording outcomes needs a small append-only table in the organisation database (central / organisation parity). No Principal decision; an architecture note at design time |

## 4. Ownership (unchanged; confirmed by the sources)

- **Governance** decides: organ, competence, Resolution, parts, groups, remedies. It owns the decision record (D-202, GD-1) and **GroupApplication's lifecycle**.
- **Membership** applies an accepted part to **its own ledger** under **its own rules**, and records the outcome. It never decides, re-evaluates competence, or creates a Governance record (C-1b; D-217 classification).
- **Adjudication** (frozen) never writes Governance or Membership facts; its remedies reach Membership only through Governance's `RemedyApplied` (D-206 route 2, D-212).
- **Platform** owns routing, the relay and ISO-9; it carries no business meaning.

## 5. Hexagonal DDD assessment (proposed, if the gaps are closed)

- **Domain:** **no new aggregate.**
  - `Member` already decides `End(exclusion)`, `Annul` and `Renew`;
  - D-240 / D-245 are already enforced at the append for every End.
  - A pushed part is **not** a new fact kind: it is the **provenance** of an existing one.
- **Application (inbound ports / use cases):**
  - `ApplyExclusionPart`, `ApplyAnnulPart` (route 1), `ApplyRemedyAnnul` (route 2), `ApplyRenewalParts` (single or indivisible group);
  - each takes a **Membership-owned DTO** of the pushed part (the consumer-side view of the Published Language; never a Governance class).
  - Each records exactly one outcome per part (or per group).
- **Outbound ports:**
  - the existing `MemberRepositoryPort` (keyed by the part id);
  - a new `PushOutcomeStore` (append-only; the applied / inapplicable record);
  - a group marker (M-8) inside the group transaction.
- **Inbound adapter:** a consumer of the per-organisation relay, running in the organisation context (ISO-9 checked first). **No generic event framework; no direct read of Governance tables** (there are none yet).
- **Test producer** (plan): a test-only adapter emitting the accepted schema; it must not become a substitute Governance.

## 6. Risks

| Risk | Why it matters | Mitigation |
|---|---|---|
| inventing the message schema in the test producer | the real producer (S3) would then have to fit an unaccepted contract | **Q-13**: accept a consumer-side schema first |
| a future-dated exclusion or renewal | D-205 (1): nothing is future-dated in the ledger; recording it would break C1 / C2's knowledge rule | **Q-10** |
| an Annul arriving before its target | ADR-MP gives no ordering; refusing it could lose a valid reversal; holding it needs a waiting state | **Q-11** |
| "reported back" with no accepted channel | Governance's GroupApplication cannot complete without the outcome | **Q-12** |
| a group holding the organisation's writes | the clock lock blocks other appends during a large group | D-177's measured size bound (technical, measured at implementation) |

## 7. Decisions for the Principal

**Q-10. A decision part that takes effect in the future.**
- **The situation:** the board decides on 1 March: "Member X is excluded from 1 April", or "these members are renewed from 1 January next year". Membership's ledger may not contain future-dated facts (D-205 (1)).
- **A (recommended): hold it, like a scheduled resignation.** Membership keeps the received part as a **pending application** outside the ledger and applies it on its effective date in the confirming step (the D-209 / D-239 mechanism).
  - Reuses an accepted pattern (D-204).
  - Production then also needs the Organisation calendar (D-239), as scheduled resignations already do.
- **B: refuse it as inapplicable ("effective date in the future"),** reported back. Governance (or the organ) re-sends on the date. Simple, but it pushes the scheduling burden to Governance S3.
- **C: accept only parts effective on or before their delivery.** The same as B, stated as a contract precondition.

**Q-11. Decisions arriving out of order.**
- **The situation:** an annulment of an exclusion reaches Membership before the exclusion itself (no ordering is guaranteed, ADR-MP).
- **A (recommended): refuse as inapplicable ("target not yet applied") and report back;** Governance re-sends after the target's outcome is "applied".
  - Membership needs no waiting state.
  - Governance owns the sequence of its own decisions (it knows the order).
- **B: Membership holds it until the target arrives** (bounded wait, then inapplicable). Needs a waiting store and a timeout rule.
- **C: a new ordering ADR** (per member, in order). The largest change.

**Q-12. How Membership "reports back".**
- **A (recommended): record now, publish later.** In S2-6 Membership records every outcome (applied / inapplicable + reason) in its own organisation database and exposes it through a Membership query port.
  - The Governance-facing report (event or query) is **designed and built with its consumer in S3**: no contract without an accepted consumer, as Q-1 / D-236 did for standing.
- **B: publish a Membership outcome event now.** A new Published-Language contract without an accepted consumer; needs its own design and acceptance.

**Q-13. The message schema.**
- **A (recommended): Session A drafts a consumer-side schema for acceptance before S2-6 code.**
  - Fields from accepted texts only: part id, resolution id, organisation id, kind, subject (PersonRef, period ref), decision date, effective date, organ and sitting refs, competence evaluation (kind, provision, version, fingerprint), group (resolution id, group id, size), schema version.
  - The test producer emits it; S3's producer conforms or proposes a revision.
- **B: wait for Governance S3** to define the schema; S2-6 waits too.

**Q-14 (may be deferred to S3). A correction of a Governance record that changes a pushed part's date.** §3.3 lets Governance correct its record (e.g. a mistyped effective date), not the decision. Whether and how that reaches Membership (a pushed Correct, or a new decision) is not specified. **Recommended: defer to S3**; S2-6 handles decisions only.

## 8. Recommended next step (conditional on the Principal)

1. **The Principal decides Q-10 … Q-13** (Q-14 deferred). Each decision is recorded from D-246 on.
2. **Session A drafts the push schema (Q-13 A) and the S2-6 tactical design;** the Principal authorises implementation.
3. **Implement in two TDD steps,** each with PostgreSQL, routing / isolation, duplicate / replay / out-of-order tests, mutants, a guide and evidence:
   - **S2-6a:** single parts (exclusion, Annul routes 1 and 2) with the outcome store;
   - **S2-6b:** renewals by resolution with the M-8 group marker and the size bound.
4. **Then:** the Membership lifecycle acceptance package, including the post-Membership roadmap conflict (two directives, two orders) for the Principal.

**No S2-6 code was written.** S2-6 stays open; PBDIGIT-354 stays open.
