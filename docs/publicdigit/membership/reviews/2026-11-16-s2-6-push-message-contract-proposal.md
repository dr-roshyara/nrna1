# S2-6: the Governance → Membership push contract (message format) — PROPOSAL for approval (D-249), 2026-11-16

| | |
|---|---|
| **Story** | PBDIGIT-354, step S2-6 |
| **Status** | **PROPOSED.** Nothing implemented. Implementation waits for the Principal's approval of this contract and the answers to Q-15 and Q-16. |
| **Author** | Claude (Session A). Not an independent review. |
| **Builds on** | the preflight `2026-11-16-s2-6-governance-membership-contract-preflight.md`; **D-246** (hold future parts), **D-247** (out of order = inapplicable), **D-248** (record outcomes locally, query port), **D-249** (this proposal), **D-250** (Governance record corrections deferred); D-177 C-3 / M-8 (groups); D-206 / GC-15 / GC-17 (Annul by push only, two routes); D-208 §2.2 / §3.1 / §4 C-1b (part fields, subject, authority); D-240 / D-245; ADR-MP; platform routing §3.4 (organisation outbox relay, ISO-9) |
| **Code state** | `election-flow-updated` at `ecd20f649` |

## 1. In plain language

When the board (or another organ) **adopts** a decision about members, Governance records it as **parts** of a resolution. Each part that concerns membership is **sent to Membership** inside the same organisation. Membership:
- **applies** it to the member's record, under Membership's own rules;
- **notes the outcome:** applied, held until its date, or "could not apply, because …".

This document fixes **what that message says**, so Governance S3 can later produce exactly this, and so S2-6 can be built and tested now with a test producer.

**Three kinds of decision travel:**
1. **an exclusion** of a member;
2. **an annulment** of an earlier membership act: by the competent body (route 1), or by applying a tribunal's remedy (route 2);
3. **renewals** by resolution: one member per part, or an **all-or-nothing group**.

## 2. Strategic placement (unchanged ownership)

| Question | Answer | Source |
|---|---|---|
| **Who owns the fact being communicated?** | **Governance** owns the decision (resolution, part, organ, competence) | D-202, D-208 |
| **Who owns its effect?** | **Membership** owns the membership record and decides *whether and how* the part applies to it | C-1b; D-217 |
| **Who may issue it?** | only Governance, for a part it adopted with a competence evaluation | C-1b; GC-15 |
| **How is authority established?** | **Governance** evaluates competence **once**; the message carries that evaluation as **evidence**. Membership records it and **never re-evaluates it** (no second authority model) | C-1b; `AuthorityBasis` ("Membership never re-evaluates it") |
| **Recipient's responsibility** | apply or refuse **under Membership's invariants** (open period, D-240 / D-245, liveness, …), and record the outcome | D-248 |
| **Transport** | Governance writes the event to **the organisation's own outbox, in the same transaction as its resolution**. The per-organisation relay delivers it **only in that organisation's context** (ISO-9: another organisation's event is never dispatched). **At least once** | platform guide 09; ADR-MP |
| **Published Language** | this message. Membership consumes it through **its own DTO**; no Governance class enters Membership | ADR-MP; AIP-14 |

## 3. The message (version 1)

**Event type:** `governance.membership-part`. **Payload** (JSON; dates `YYYY-MM-DD`, instants RFC 3339 UTC):

```json
{
  "schema": "publicdigit.governance.membership-part",
  "version": 1,
  "organisationId": "7c1e…-uuid",
  "partId": "b0a4…-uuid",
  "resolutionId": "5d93…-uuid",
  "kind": "exclusion",
  "decisionDate": "2026-12-01",
  "effectiveDate": "2026-12-01",
  "adoptedAt": "2026-12-01T19:42:10Z",
  "organ": { "organRef": "board", "sittingRef": "sitting-2026-12-01" },
  "competence": {
    "outcome": "authorised",
    "kind": "worked-out",
    "provision": "statute §12(3)",
    "provisionVersion": "2026-03",
    "evaluatedFor": "2026-12-01",
    "evaluatedAt": "2026-12-01T19:41:55Z",
    "fingerprint": "sha256:9f2c…"
  },
  "subject": { "personRef": "…", "periodRef": "…" },
  "group": null,
  "remedy": null,
  "contentFingerprint": "sha256:41ab…"
}
```

| Field | Required | Meaning / rule | From |
|---|---|---|---|
| `schema`, `version` | yes | the contract and its version. **Membership accepts known versions only;** an unknown one is recorded as `inapplicable(unsupported-version)` | D-249 |
| `organisationId` | yes | must equal the consuming organisation; the relay already refuses a mismatch (ISO-9). Membership checks it again | ISO-9 |
| `partId` | yes | **the business identity:** Governance's part id, unique within the organisation, never reused. **The idempotency key** | T-3; C-1b |
| `resolutionId` | yes | the resolution the part belongs to | §3.1 |
| `kind` | yes | `exclusion` · `annulment` · `renewal` | §2.2, §2.5; D-177 |
| `decisionDate` | yes | the date the organ decided; the authority is evaluated for it (D-12) | D-208 §2.2 |
| `effectiveDate` | yes | when it takes effect. **After the ledger's current time → held (D-246);** otherwise applied now | T-1; D-246 |
| `adoptedAt` | yes | when Governance adopted the part (its knowledge time) | §3.1 |
| `organ` | yes | the organ and sitting: the decision's provenance | RA §9 |
| `competence` | yes | Governance's evaluation, carried as evidence. **Only `outcome: authorised` with `kind` `worked-out` or `asserted` is applicable;** anything else is `inapplicable(authority-not-established)` | C-1b; D-238 |
| `subject` | yes | per kind, §3.1 | §2.2, §2.5 |
| `group` | renewals only | `null`, or `{ "groupId", "size" }` for an **indivisible group** | D-177 C-3, M-8 |
| `remedy` | annulment route 2 only | `{ "determinationRef", "remedyPartRef" }`: the tribunal determination and the remedy applied (`RemedyApplied`) | D-206; GC-17 |
| `contentFingerprint` | yes | SHA-256 over the canonical payload without this field. Lets Membership recognise a **conflicting duplicate**: the same `partId` with different content | fail-closed |

### 3.1 `subject` by kind

| Kind | `subject` | Membership act |
|---|---|---|
| `exclusion` | `{ "personRef", "periodRef" }` | `End` with kind `exclusion` (`decideEnd`; the pull route stays refused: `ExclusionIsPushOnly`) |
| `annulment` | `{ "target": { "partId": "…" } }` **or** `{ "target": { "factRef": "…" } }` (**Q-15**) | `Annul` (`decideAnnul`: decision provenance; target live and of decision provenance) |
| `renewal` | `{ "items": [ { "personRef", "periodRef", "until": "YYYY-MM-DD" \| null } ] }` (`null` = open-ended). One item without `group`; 1 … size items with `group` | `Renew` per item (`decideRenew`; D-237 rules) |

**An indivisible group travels as ONE message with all its items.** Membership then holds no waiting store (the same reasoning as D-247), and all-or-nothing is one transaction (D-177 C-3).

**Size bound:** above a measured bound the group is `inapplicable(group-too-large)` (D-177). The bound is measured at implementation and recorded in evidence.

### 3.2 Examples (abridged)

```json
{ "kind": "annulment", "partId": "e71…", "subject": { "target": { "partId": "b0a4…" } }, "remedy": null, … }
{ "kind": "annulment", "partId": "f02…", "subject": { "target": { "factRef": "c9d…" } },
  "remedy": { "determinationRef": "adj-det-2027-004", "remedyPartRef": "rem-1" }, … }
{ "kind": "renewal", "partId": "a11…", "group": { "groupId": "g-2027", "size": 2 },
  "subject": { "items": [ { "personRef": "p1", "periodRef": "per1", "until": "2027-12-31" },
                          { "personRef": "p2", "periodRef": "per2", "until": null } ] }, … }
```

## 4. How Membership applies it

**Authority mapping** (no new authority model):
- **`Provenance::decision`:**
  - `actor` = the organ ref;
  - `AuthorityEvidence::of(…)`:
    - `capacity` = `organ:<organRef>`;
    - `ruleRef` = the provision; `policyVersion` = the provision version;
    - `result` = true; `checkedAt` = `evaluatedAt`;
    - `competenceVerified` = (kind is `worked-out`);
    - `AuthorityBasis(Authorised, evaluatedFor, competenceKind, decisionRef = partId, evidence = [fingerprint, sittingRef, determinationRef?])`.
- **The fact id is derived from `partId`** (and the item index for renewals). A redelivery then also meets the kernel's `DuplicateFactId`: two layers of idempotency.

### 4.1 Outcomes (D-248), recorded per part in the organisation's own database

| Outcome | When |
|---|---|
| `applied` (with the fact ids) | the kernel accepted it (all items, for a group) |
| `held` (until `effectiveDate`) | `effectiveDate` is after the ledger's time (D-246). The confirming step applies it on the date, then `applied` or `inapplicable` |
| `inapplicable(<reason>)` | refused; **nothing changed in the ledger** |
| `cancelled` | only if **Q-16 A**: a held part annulled before its date |

**Inapplicable reasons:**

| Reason | Source |
|---|---|
| `no-open-period` · `subject-mismatch` | kernel |
| `pending-scheduled-resignation` | D-240 / D-245 |
| `target-not-yet-applied` | D-247 |
| `target-not-live` · `target-not-decision` | kernel |
| `authority-not-established` | §3 |
| `unsupported-version` · `malformed` · `conflicting-duplicate` | contract |
| `group-too-large` | D-177 |
| `refused:<RefusalReason>` | any other kernel refusal, named |

### 4.2 Duplicates, retries, ordering, failure

- **Same `partId`, same fingerprint:**
  - **already decided (applied, inapplicable or cancelled):** nothing changes; the recorded outcome stands;
  - **already held:** stays held.
- **Same `partId`, different fingerprint:** `conflicting-duplicate` is recorded beside the first outcome, which stays, and is logged for operators. **Never overwrites.**
- **Ordering:** none assumed (ADR-MP).
  - An annulment whose part-referenced target has no `applied` outcome is `inapplicable(target-not-yet-applied)`. **Governance resends** (D-247).
- **Transient failure** (database unavailable, a lock timeout): **no outcome is recorded** and the relay retries (at least once; 5 attempts, then `failed` for operators). Only **business** refusals become `inapplicable`.
- **One transaction per part** (or per group): ledger append, outcome row and the hold row commit together, or nothing does.

## 5. Tactical design (proposed)

**Domain:** no new aggregate. `Member` already decides End (exclusion), Annul and Renew.

**New value objects:**
- `PushedPart` (validated; Membership-owned);
- `PushOutcome` (status, reason, fact ids);
- `PartRef`.

**Application:**
- **use case `ApplyPushedPart`:** validate → idempotency check → decide (exclusion / annulment / renewal group) → append → record the outcome;
- **use case `ApplyHeldParts`:** run in the ledger-clock confirming step, like `ScheduledResignationExecutor`;
- **query port `PushOutcomes`** (D-248).

**Ports and adapters:**
- **`PushOutcomeStore`**, PostgreSQL adapter: `org_membership_push_outcomes`; the part id is unique; status transitions only held → applied / inapplicable / cancelled.
- **`HeldPartStore`**, PostgreSQL adapter: `org_membership_held_parts`; CAS like the scheduled-resignation store.
- **The group marker (M-8):** a unique key `(resolutionId, groupId)`, inserted before any append in the group's transaction.
- **Inbound adapter:** a listener on the hydrated `governance.membership-part` event in the organisation context. It maps JSON to the DTO and calls `ApplyPushedPart`.
- **Test producer** (tests only): writes the version-1 event to the organisation outbox. **Not a substitute Governance.**

**Migrations:** two tables, organisation set plus central parity (the Membership convention). **They pass through the PBDIGIT-359 approval process.**

**Production:**
- `RoutedHeldPartStore` is **unbuildable without the Organisation calendar** (as D-239). No real producer exists before Governance S3.

## 6. Test strategy (when authorised; RED first)

- **Unit:**
  - the payload parser: every required field, versions, fingerprints;
  - the authority mapping;
  - each outcome per kind;
  - the deterministic fact ids.
- **PostgreSQL (isolated harness):**
  - exclusion applied, with the outcome;
  - D-240 refusal → `inapplicable(pending-scheduled-resignation)`;
  - annulment by part and by fact;
  - `target-not-yet-applied`;
  - duplicate (same content);
  - conflicting duplicate;
  - redelivery after a crash, via the relay;
  - future part held, then applied by the confirming step;
  - a group: all or none, a crash mid-group (nothing left), size bound, group marker uniqueness;
  - ISO-9 (another organisation's part never applied).
- **Concurrency:** a pushed exclusion racing a scheduled resignation's confirming step.
- **Mutation:** each guard (idempotency, fingerprint, authority, D-247, group atomicity).

## 7. Decisions for the Principal

**Approve the contract (§3).** Besides that, two genuine choices:

**Q-15. How an annulment names what it sets aside.**
- **The situation:** Governance must say *which* membership act is annulled. Membership's fact ids are internal.
- **A (recommended): by part when the target came from a push; by Membership fact reference otherwise.**
  - `{ "partId" }` for a pushed decision: Membership resolves it through its own outcome record.
  - `{ "factRef" }` for an act recorded in Membership by an officer, e.g. an admission. That fact reference becomes Published Language, through Membership's record query (D-248's query port).
- **B: by fact reference only.** Governance must always learn Membership's fact ids first, even for its own decisions.
- **C: by part only.** Acts recorded directly in Membership could never be annulled by a resolution, which GC-17 route 1 requires.

**Q-16. An annulment arriving while its target is still held (D-246).**
- **The situation:** the board excludes from 1 April; on 15 March it annuls that exclusion.
- **A (recommended): cancel the held application.** Nothing ever enters the ledger, and both outcomes are recorded (`cancelled`, `applied`). Same as withdrawing a scheduled resignation.
- **B: refuse as `target-not-yet-applied` (D-247 literally).** The exclusion would take effect on 1 April and be annulled afterwards: the member is shown excluded for a time, which is wrong.

**Not decided here; no decision number assigned.** Decisions are recorded from D-257 once the Principal answers.

## 8. Implementation plan (after approval; each step RED → GREEN → guide → evidence → commit)

| Step | Scope |
|---|---|
| **S2-6a** | parser, DTO, authority mapping, outcome store, idempotency; **exclusion and annulment** (routes 1 and 2), applied now; test producer via the organisation outbox |
| **S2-6b** | held parts (D-246) and the confirming step; Q-16 |
| **S2-6c** | grouped renewals (M-8 marker, all or none, size bound) |

**Then:** the Membership lifecycle acceptance package.

## 9. Approval and implementation checks (2026-11-16)

**Approved:** D-257 (contract v1), D-258 (Q-15 A), D-259 (Q-16 A).

**The review's checks, against this contract and the code** (no change to the contract):

| Check | Finding |
|---|---|
| identity and versioning | `partId` is the business identity. The idempotency key `governance-part:<partId>` and fingerprint `contentFingerprint` use the existing command-key table, which commits with the fact. `schema` + `version` are checked first. **Unambiguous** |
| organisation and subject isolation | the relay dead-letters another organisation's event (ISO-9); the use case checks `organisationId` = tenant again. The subject resolves only through the tenant's own repository (`findByHolder`). **Unambiguous** |
| authority as evidence | an `AuthorityCheckPort` adapter answers **from the part's own evaluation**. `DecideAndAppend` is reused unchanged; Membership re-evaluates nothing. **Unambiguous** |
| future-dated behaviour | D-205 (3): a fact may not take effect after its decision date. So **a part is "future" exactly when `effectiveDate > decisionDate`**: deterministic, no clock needed. Held in S2-6b (D-246) |
| annulment behaviour | by part (D-258): the target part's recorded `applied` outcome names its member and fact. Absent → `target-not-yet-applied` (D-247); held → cancel (D-259, S2-6b). By fact: the fact's own member |
| groups | one message, one transaction, marker `(resolutionId, groupId)`, measured size bound. S2-6c |
| duplicates / conflicts / order | tested separately in S2-6a (§6) |

**One new ambiguity, outside S2-6a, so it does not block it:**
- **Q-17:** what does an annulment by `partId` set aside when the target part produced **several** facts (a renewal group)?
- **Until decided:** such an annulment is `inapplicable(target-has-several-facts)` (fail closed). To be decided before S2-6c.

**S2-6a interim rule for future parts:** until S2-6b exists, a future part is **not decided**. It gets no outcome and the relay retries it (a technical deferral, not a refusal, so D-246 is not breached). No producer exists before Governance S3, and S2-6b lands first.

## 10. Implementation record S2-6a (2026-11-16)

**Implemented test-first** (guide 38): exclusion; annulment by part and by fact (routes 1 and 2); outcomes and idempotency; the anti-corruption layer; end to end through the organisation relay.

**Choices within the approved contract** (no change of meaning; for the Principal to confirm):
- **The canonical form of `contentFingerprint`** (§3 says "canonical payload" without defining it):
  - JSON with object keys sorted recursively, lists in order, compact, slashes and Unicode unescaped;
  - SHA-256, written `sha256:<64 lowercase hex>`.
  - Governance S3 must produce exactly this.
- **D-247 reading:** `inapplicable(target-not-yet-applied)` is the one **non-final** outcome. Governance "re-sends", which with idempotency by `partId` is only meaningful if a redelivery decides again. Every other outcome is final.
- **`AuthorityRequest`** gains the D-208 §2.2 / §2.5 shapes, additively: `partRef` for the two pushed acts; an annulment names its fact. `MembershipAct` gains `exclude-member` and `annul-membership-act`; the interim role adapter never grants them.
- **Placement:** the translation code is in `Infrastructure/Adapters/Governance/` (the existing home for adapters to other contexts), not in the ledger adapter, whose architecture guard bans other contexts' vocabulary.
- **Hydrator ownership is interim:** Membership registers it until Governance S3, the producer, exists (the convention is that the producer registers it).

**New finding, for the Principal: Q-18. How does Membership's published fact reference name ONE fact?**
- **The problem:** fact ids are unique **per member only** (the ledger's unique index), so a bare `factRef` (§3.1, D-258) can name facts of several members.
- **Interim:** several holders → `inapplicable(target-ambiguous)`; nothing is applied (fail closed).
- **Options:**
  - **A (recommended): the target becomes `{ "factRef": { "membershipId", "factId" } }`.** Membership publishes both, and the contract is still unproduced, so changing it costs nothing;
  - **B:** fact ids unique per organisation from now on (a new constraint; older data may already collide);
  - **C:** keep a string and define a Membership-owned encoding `<membershipId>/<factId>`.

## 11. The content fingerprint, exactly (D-261), and the amended annulment target (D-262)

**Content fingerprint.** Governance and Membership compute it identically.
1. **Input:** the payload object as sent, **without its top-level `contentFingerprint` member**. Nested members of that name are not removed; v1 has none.
2. **Objects:**
   - members sorted by key, comparing keys as **UTF-8 byte strings** (so `B` < `a` < `b` < `ä`), at every depth;
   - an object must not repeat a key.
3. **Lists:** order kept as sent.
4. **Serialisation:**
   - JSON with **no whitespace** between tokens;
   - strings as UTF-8 characters **as sent**: no Unicode normalisation, no `\u` escaping of non-ASCII, `/` not escaped;
   - `"` and `\` escaped as `\"` and `\\`;
   - control characters U+0000 … U+001F as JSON short escapes where JSON has one (`\b \f \n \r \t`), otherwise `\u00xx` with **lowercase** hex.
5. **Numbers:** v1 carries **integers only** (`version`, `group.size`): base 10, no `+`, no leading zeros, no fraction, no exponent. **Floats are not allowed in v1.**
6. **Literals:** `true`, `false`, `null`.
7. **Null ≠ missing.** A v1 producer **always sends every top-level member**: `schema`, `version`, `organisationId`, `partId`, `resolutionId`, `kind`, `decisionDate`, `effectiveDate`, `adoptedAt`, `organ`, `competence`, `subject`, `group`, `remedy`, `contentFingerprint`. It sends `null` for `group` / `remedy` when not applicable, so a re-send is byte-identical.
8. **No empty objects** in v1. Membership's decoder would read `{}` as `[]`, so a producer must not send one.
9. **Result:** `sha256:` followed by the 64 **lowercase** hex digits of SHA-256 over the UTF-8 bytes of 4.

*Reference implementation:* `GovernanceMembershipPartPayload::fingerprint()`. Tests: key-order independence, mismatch → `malformed`.

**Amended annulment target (D-262, Q-18 C).** §3.1 `annulment` by Membership fact:
- **from** `{ "target": { "factRef": "…" } }`;
- **to** `{ "target": { "personRef": "…", "factRef": "…" } }`.

`{ "target": { "partId": "…" } }` is unchanged. Unique by the schema: one record per person per organisation, fact ids unique within a record. **Not yet implemented** (next authorised Membership step). Until then a bare `factRef` held by several members is `target-ambiguous`.
