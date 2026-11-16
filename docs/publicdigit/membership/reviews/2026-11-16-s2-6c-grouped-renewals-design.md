# S2-6c design: grouped renewals and atomic annulment (PBDIGIT-354), 2026-11-16

**Status:** design from accepted texts. **§6 DECIDED 2026-11-16:** Q-25 A → **D-274** (refuse future-dated renewals); Q-26 A → **D-275** (no group event now). *(History: two questions for the Principal.)* Code state: `72d66cc30`.
**Sources:**
- contract `2026-11-16-s2-6-push-message-contract-proposal.md` (D-249, D-257): §3 `group`, §4 renewal items, §5 fact ids, §8 one transaction, §9 marker;
- D-177 C-3, H-2, M-2, M-8, L-3, L-4;
- D-237, D-248, D-262, D-273.

## 1. Business meaning (plain language)

A committee may renew many members in one resolution.
- The resolution says whether the renewals stand **together** (an indivisible group) or **each on its own**.
- **A group is applied to every member or to none.** If one member cannot be renewed (for example no longer a member), nobody in the group is, and the reason is reported. The organisation re-decides; Membership never splits a group (L-3).
- **If the committee later annuls the grouped renewal, every renewal of the group is set aside together, or none is** (D-273).

## 2. What the contract already fixes (nothing invented)

| Question | Answer | Source |
|---|---|---|
| what identifies a group | `(resolutionId, groupId)` | contract §3, M-8 |
| how it travels | **one part, one message**, `group: {groupId, size}`, with **all** its items | contract §4 ("an indivisible group travels as ONE message") |
| an ungrouped renewal | `group: null` and **exactly one** item | contract §4 |
| fact identity | derived from `partId` and the item index: `gov:<partId>#<n>` (n from 1) | contract §5 |
| idempotency | the part (`partId`, fingerprint), **plus** the database-unique group marker, inserted before any append | contract §8, M-8 |
| outcome | `applied` names every fact (all items); otherwise `inapplicable` with the reason | contract §6, D-248 |
| too large | `inapplicable(group-too-large)` above a **measured** bound; never split | D-177 C-3, L-3 |
| partial receipt | impossible by construction: the group is one message | contract §4 |
| annulment target | by `partId` (D-258), which sets aside **all** the part's facts, all or none (D-273); one member's renewal can still be annulled alone by `{personRef, factRef}` (D-262) | D-273, D-262 |

**Read strictly, and fail closed:**
- items count ≠ `size` → `malformed`;
- an item names a period that is not the one the renewal would extend → `inapplicable(item-<n>:period-mismatch)`. Membership never renews a period the organ did not name.

## 3. Tactical design (Hexagonal)

**Domain: no new aggregate.**
- A group is a **unit of work across Member aggregates**, not an aggregate. Its atomicity is a transaction rule (C-3), so it lives in the application layer and persistence, not in the kernel.
- Each member decides its own `Renew` (`decideRenew`, D-237) or `Annul` (`decideAnnul`). The kernel is unchanged.

**Application (`Push/`):**
- **Value objects:**
  - `PushedRenewalItem(personRef, periodRef, until)`;
  - `PushedGroup(groupId, size)`;
  - `PushedPart::renewal(…, items, group)` (parsed by the anti-corruption layer).
- **The `ApplyPushedPart` renewal branch:**
  1. size bound;
  2. per item: holder, period check, `decideRenew` with the part's evidence (`PushedPartAuthority::evidenceOf`). Any refusal makes the whole part `inapplicable(item-<n>:<reason>)` and nothing is written;
  3. all accepted → **one atomic multi-member append.**
- **D-273 in `annul()`:**
  - the target's outcome names several `(member, fact)` pairs;
  - each member decides an `Annul` (fact id `gov:<annulPartId>`, unique per member);
  - any refusal → `inapplicable`, nothing written;
  - else **one atomic multi-member append.**
- **Retries:** a concurrency conflict retries the whole group, bounded, as `DecideAndAppend`; exhaustion → a transient failure, and the relay retries.

**Port (new): `GroupAppendPort::appendAll(tenant, ?groupKey, partId, list<member append>)`**
- **One transaction, in the H-2 order:**
  1. the organisation's clock row;
  2. the group marker insert (when grouped), so a concurrent duplicate fails on the constraint and reads the recorded outcome (M-8);
  3. per member: version compare-and-set, D-240 check, append, outbox.
- **Anything refused → the whole transaction rolls back.**
- **Adapter:** `PostgresMemberRepository`, the same code path as `append()`, looped inside one transaction; routed per organisation.

**Persistence (organisation database, parity migrations, PBDIGIT-359 gate):**

| Table | Purpose |
|---|---|
| `org_membership_push_groups` | M-8 marker: `(organisation_id, resolution_id, group_id)` unique, `part_id`; insert-only |
| `org_membership_push_receipt_facts` | the `(membership_id, fact_id)` pairs of a **multi-member** `applied` outcome, foreign-keyed to the memberships, written in the same transaction as the facts |

A multi-member `applied` receipt carries `membership_id = NULL` (`kind = 'renewal'` or `'annulment'` only) and its pairs in the child table. **The single-member shape is unchanged.**

## 4. Invariants and how they are proven

| Invariant | Mechanism | Proof (strict TDD) |
|---|---|---|
| all or none (apply) | one transaction; any refusal rolls back | unit (refusal at item n → nothing); PostgreSQL (a refusal at the last item leaves nothing) |
| no double application | marker unique + `partId` receipt + fact ids | PostgreSQL redelivery; **race:** two concurrent deliveries |
| all or none (annul, D-273) | the same port | unit, PostgreSQL; **race:** group annulment vs an individual annulment of one fact, both orders |
| no interleaving | clock row first (H-2) | **race:** a single append waits for the group |
| crash leaves nothing; retry once | transaction | PostgreSQL crash injection, then retry |
| organisation isolation | routed connection; marker and pairs scoped | PostgreSQL |
| size bound | measured in evidence; above it `group-too-large` | measurement run + test |

Race tests use forked processes with their own connections. Targeted mutants: drop the marker; commit per member; skip one annul.

## 5. Slices

| Slice | Scope |
|---|---|
| **S2-6c-1** | parse items and group; renewal application (single and grouped); `GroupAppendPort`; marker; receipt pairs; size bound; tests |
| **S2-6c-2** | D-273 annulment of a multi-fact part; race tests; mutants |

## 6. Questions for the Principal

**Q-25. A renewal decided now that starts later** (e.g. decided in December, "renewed from 1 January").

**The conflict:**
- D-246 says Membership holds future parts.
- D-205 (3) forbids a `Renew` that takes effect after its decision, and D-270 names **exactly two** exceptions. Renewals are not among them.
- Today even a manual renewal cannot be future-dated.

| Option | Meaning |
|---|---|
| **A (recommended)** | Refuse: `inapplicable(renewal-has-no-future-date)`, final, as D-271 for annulments. The committee's decision is sent on its effective date (Governance can hold it). Smallest; keeps D-270's "exactly two". |
| B | Make it a **third** exception: held like an exclusion (D-246) and executed on its date by the close, as a whole group. Amends D-270. More machinery: held groups, group execution in the close. |
| C | Hold it, but execute it as a renewal decided on the execution date. Misstates when the committee decided (the reason Q-19 B was rejected). |

**Q-26. Does the group need an outbox event?** D-177 M-2 (2026-11-11) foresaw an outbox event `RenewalGroupApplied` beside the marker. **D-248** (2026-11-16, later) decided that push outcomes are recorded locally and **queried** per part.

| Option | Meaning |
|---|---|
| **A (recommended)** | D-248 governs: the group's outcome is the part's recorded outcome, readable through the existing query. No event now; add one when Governance S3 names a consumer. |
| B | Also emit `RenewalGroupApplied` now, with no consumer yet. |

**Nothing else needs a decision:** the rest follows from the contract and D-177, D-262 and D-273.
