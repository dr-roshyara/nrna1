# Forum release 1: Principal decision and ARB resolution package

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | resolution package: **ready-to-sign decision forms**. It records no decision. Each form becomes a decision only when you (or the ARB) answer it and it is entered in the decision record with the next free number. **The package proposes; the ARB disposes:** the entry recording ARB-1 or ARB-2 must say "accepted as written" or list the ARB's amendments. |
| **Revision 1** | commit `85968eeec`: ARB-1 … ARB-3 and forms P-1 … P-6 |
| **Revision 2** | commit `c93d62ee3`: ARB-1 (5) unit ending; ARB-2 ordering; P-1 caution; parallelism; Part 5 carry-forwards |
| **Revision 3** | this text. **Applies every finding IR-1 … IR-15** of the independent review `docs/publicdigit/architecture/reviews/2026-11-20-forum-resolution-package-independent-review.md`. Changes: <br>- ARB-1 (5) rewritten to respect D-145 and the "as known at τ" rule;<br>- ARB-2 (4) corrected (Governance does not refuse acts on ended units today);<br>- "no resurrection" separated from "no reinstatement";<br>- event schema completed;<br>- P-1, P-4, P-6 completed;<br>- **five new Principal forms (P-7 … P-11)**;<br>- S3-1e restored;<br>- F1 criteria corrected. |
| **Builds on** | consolidated review `…/2026-11-20-geographic-membership-forum-consolidated-delivery-and-fitness-review.md`; decision package `…/2026-11-20-forum-arb-and-principal-decision-package.md` (its Part A analysis stands; its Part B is superseded by Part 2 here) |
| **Author** | Claude (Opus 5.5), the author of revisions 1 and 2. **Not independent.** A further independent review of revision 3 is required before signing (Part 4). |
| **Changes nothing** | no code, test, plan, backlog, guide, decision or status record; no slice authorised. **No test suite was run.** |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision |

**Plain-language key (first use).**
- **D-nnn:** an accepted decision in the decision record (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`).
- **D-1 … D-24:** working decisions in the same file, not ratified (:472).
- **IR-nn:** a finding of the independent review.
- **τ (tau):** the one "as known at" moment an operation uses for every fact it combines.
- **The questions each department answers:**
  - **T-1:** Governance's "is a moderator covering this forum on day d, as known at τ?";
  - **K-4:** Organisation's "who belongs to this unit, with their standing";
  - **K-5:** Governance's "may this person do this act?";
  - **K-7:** Governance's "who may post";
  - **K-2:** Membership's event pattern: full state, one sequence number per membership, and "same number, different content = integrity error".
- **AF-11:** "what identifies a forum". **AF-12:** "how others learn that a unit began or ended".
- **F1:** the first end-to-end Forum milestone, development and test only.
- **D-337** (no office recorded after a committee's recorded end) **exists only in Session A's uncommitted edit of the record** [V] (IR-14). It is cited here as **uncommitted**.

---

## 0. Agreement and disagreements

### Revisions 1 and 2 (kept, shortened)
- **W-1:** the covering instruction "commit at end of each step" is read as authorising that step's commit, of that step's file only.
- **W-2:** P-6 gates the S4 plan.
- **W-3:** direct-only coverage follows from D-150 + D-167.
- **W-4:** the plan amendment for P-2 waits for your go and for Session A.
- **W-5:** Session A's files are not touched.
- **W-6:** a planning prompt addressed to a non-author was not run.
- **W-7:** archived-forum moderation risk raised; now reassigned (IR-12).
- **W-8:** event ordering reuses the K-2 pattern.
- **W-9:** one file per commit.

### Revision 3: disagreements (written first)

I agree with all fifteen findings and apply them as instructed. Two clarifications:

| # | Point | Position |
|---|---|---|
| **V-1** | IR-10: "a D-291 (b)-style designation does not create containing-forum coverage". | **Agreed, with a precision that keeps it consistent with D-291.** D-291 (1)(b): a higher committee may act for a lower unit when "a competent body formally designates it **for that unit and act kind**" [V] record :1917. Such a designation **names the lower forum itself**. If it creates a moderator tenure, the coverage is **`via: direct`**, never `via: containingForum`. So the statement is: *"a D-291 (b) designation never creates containment; where it designates moderation of a named forum, that is direct coverage of that forum."* Stating that a D-291 (b) designation cannot authorise moderation at all would contradict D-291; this package does not say that. |
| **V-2** | The prompt asks for "implementation steps for S3-1d, I-4 and membership entry" in Part 3. | Given as an **ordered list of slice steps with their first RED tests**, explicitly **not a plan** and not authorised. A plan for each still needs EP-01 (`.claude/CLAUDE.md`). |

### Revision 3: response to the independent review, finding by finding

| IR | Finding (plain words) | What changed | Left open |
|---|---|---|---|
| **IR-1** | D-145 ends a committee's offices with its unit; revision 2 said the tenure keeps running | ARB-1 (5) rewritten: D-145's effect must be **recorded**, with three trigger candidates (§ARB-1 (5)); T-1 `NotCovered` kept only as a safety net for **other** committees' moderators; T1-U2 narrowed to them | trigger choice (ARB); candidate (c) **[PD] P-11** |
| **IR-2** | revision 2 said Governance already refuses acts on ended units; false | ARB-2 (4) corrected: only `EstablishOrganHandler` and `AttachUnitHandler` read `UnitsAsAt` [V]; the gap is named and tied to the IR-1 trigger | same as IR-1 |
| **IR-3** | revision 2 drew a negative T-1 answer from `UnitsAsAt`, which has no τ or boundary | three options in ARB-1 (6); T-1's `Refused{…}` result restated in ARB-1 (3) | ARB choice; option (c) **[PD]** within P-11 |
| **IR-4** | "no reinstatement, ever" contradicts D-14 | delivery-level "no resurrection" kept; reinstatement or closure correction moved to **[PD] P-8**; schema leaves room for a later transition | P-8 |
| **IR-5** | once a unit ends, nobody belongs to it, so nobody can read its archived forum under D-152 | new **[PD] P-9** (who reads an archived forum); added to counsel (P-4) | P-9 |
| **IR-6** | `parentUnitRef` in events conflicts with "Deliberation keeps no hierarchy" | **dropped from v1 events** (ARB-2 (2)) | — |
| **IR-7** | `recordedAt` undefined | defined in ARB-2 (2), refuse-and-retry clock | — |
| **IR-8** | how `ForumRef` is parsed, and that it changes S3-1b | ARB-1 (1)–(2): parsed at input (`PositionKindInput`), never on reconstitution; S3-1d item; lower-case UUID; organisation from the organ | — |
| **IR-9** | "re-parent out of release 1" is a scope call | **[PD] P-10**; the "never End + Establish" constraint stays in ARB-2 | P-10 |
| **IR-10** | state that "where the rules allow" means written rules only | ARB-1 (3), with V-1's precision | — |
| **IR-11** | P-2 C and direct-only coverage share a consequence | stated in plain words on P-2 and P-3b | — |
| **IR-12** | ARB-1-Q1 (hiding unlawful content) belongs to you and counsel, and is wider | owner changed; widened; **inside P-4** as question 5 | counsel |
| **IR-13** | forum design §3.4 is cited as if fixed | cited as "current text, Q-158 open" | Q-158 |
| **IR-14** | D-337 cited as accepted while uncommitted | cited as uncommitted (key above) | Session A commits it |
| **IR-15** | F1 item 8 widened scope silently | marked **[PD] P-7**; F1 criteria corrected (Part 5) | P-7 |

---

## Part 1: ARB resolution forms (technical; not for the Principal unless marked)

### ARB-1: forum identity and moderator coverage (AF-11 with BC-1)

**Question:** how is a forum identified across Governance and Deliberation, which moderators cover it in release 1, and what happens when its unit ends?

**Constraints [V]:**
- D-145, kept by D-167 ("the rest of D-145 stands", :1124): a committee ends with its unit when nothing else is said, and its offices end with it;
- thin slice scenario 10: "District D2 dissolved; act silent → D-145: its committee and its editor and moderator offices end" (`docs/publicdigit/reviews/2026-11-10-governance-thin-slice-minimum-package.md:167`);
- D-150 (containing forum "where the rules allow"); D-167 (no assumed authority); D-291 (designations);
- D-210 §4 (Governance never reads the map);
- D-216 T-1 (`forumId`; validity "Governance alone … the consumer never re-checks"; incomplete knowledge → `Refused`, never `NotCovered`; `Refused` → posting denied, reading unaffected) (blueprint :117-123);
- D-295 (`PositionKind::forumModerator(string $forumRef)`);
- `UnitsAsAt::asAt(TenantId, Day): ActiveUnits`: a flat set, **no τ, no boundary** (`UnitsAsAt.php:17-20`, `ActiveUnits.php:16-40`).

**Proposed resolution [P]:**

1. **Identity:** a release-1 unit forum is identified by its unit: `forumRef = "unit-forum:" + <unit UUID, lower-case>`.
   - **Lower-case** is what `UnitRef::of` produces (`UnitRef.php:14, :25`) [V].
   - `ForumRef` is a closed set of kinds; an unknown prefix is refused. Committee forums (D-56) are a later kind.
   - Deliberation keys unit forums by `(organisationId, unitRef)`.
2. **Where it is parsed (IR-8):**
   - `ForumRef` is parsed **at application input** (`PositionKindInput::forumModerator`, `PositionKindInput.php:29`) [V];
   - it is **never parsed during reconstitution**: `GovernanceRecordDecoder` keeps rehydrating the stored string (:154) [R], so stored history stays readable;
   - the forum's `UnitRef` takes its organisation **from the organ**, as `Position::create` already does for unit scopes (`Position.php:50`) [V].
   - **This changes accepted S3-1b behaviour** (today any non-empty string is accepted; `CreatePositionHandler` has no `UnitsAsAt` dependency) [V]. **It is an S3-1d slice item,** with its own RED test.
3. **Coverage in release 1: direct only (IR-10, V-1).**
   - D-150's "where the rules allow" means **the organisation's written rules**, which release 1 cannot record (RuleProvision is out of S3-1, plan §3) [V].
   - **A D-291 (b) designation never creates containment.** Where it designates moderation of a named forum, that is direct coverage of that forum (V-1).
   - T-1 results in release 1:
     - `Covered{via: direct}`;
     - `NotCovered`;
     - **`Refused{BOUNDARY_NOT_CLOSED | SCOPE_UNRESOLVED | UNAVAILABLE}`** (blueprint :82; **restated, IR-3**).
     - `via: containingForum` is never produced.
   - Test: T1-7(r1) "a moderator of the district forum does not cover a ward forum".
4. **No change to `UnitsAsAt` for containment.** Parents can be added later, additively, when a rules capability is designed.
5. **When a unit ends (IR-1, IR-2): D-145's effect must be recorded, not left running and not assumed.**
   - **Today's code [V]:**
     - D-145's effect is applied only when someone records `EndOrgan` or `DetachUnit` (`OrganEndEffect.php:13`, `DetachUnitHandler.php:23`);
     - a caller cannot claim it directly (`EndTenure.php:15`, `ApplicationRefusal.php:19`) [R];
     - and only `EstablishOrganHandler` and `AttachUnitHandler` read `UnitsAsAt`. **After a unit ends, Governance would still accept positions, tenures and resolutions in its committee** until the end is recorded.
   - **The trigger must be decided.** Three candidates:

     | Candidate | How | Consequence |
     |---|---|---|
     | **(a)** Governance consumes `UnitEnded` (ARB-2) and records the D-145 consequence as a rule-based record | Organisation → Governance event, inside the accepted direction (Organisation is upstream, D-276) | automatic, as D-145 intends "when nothing else is said". **But** the deciding act may "say otherwise" (successor committee, D-145), so the record must wait for, or be correctable by, that act |
     | **(b)** a reconciliation read: before any Governance command on an organ, check its units are still active (`UnitsAsAt`) and record the D-145 consequence first | no new event consumer; closes IR-2's window at the next command | the consequence is recorded late, at the next command, with its effective date = the unit's end |
     | **(c)** a recorded act by a named body | **[PD] P-11** | D-145 applies "when nothing else is said", so requiring an act changes when D-145 takes effect; only you can decide that |

   - **Whichever is chosen:** Governance refuses new positions, tenures and resolutions in an organ whose unit has ended (closing IR-2), with a RED test.
   - **T-1 safety net:** for a forum whose unit has ended, T-1 answers `NotCovered` for **moderators belonging to other committees** (e.g. a ward forum moderated by the district committee through a direct designation). **This does not replace D-145.**
   - **Tests:**
     - T1-U1: a unit ends on day 10 → its own committee's moderator tenure is ended by the chosen trigger, effective day 10;
     - T1-U2 (narrowed): **for another committee's moderator**, the tenure record is unchanged; T-1 answers `NotCovered` from day 10;
     - T1-U3: K-5 `moderate` on day 10 → `NotAuthorised` once the end is known within the boundary; beyond it → `Unknown`;
     - T1-U4 (IR-2): `CreatePosition` / `StartTenure` / `RecordResolution` in an organ whose unit has ended → refused, nothing recorded;
     - FOR-U1: a moderation act in an archived forum is refused and records nothing (subject to P-4 question 5).
6. **"As known at τ" for the unit's end (IR-3).** `UnitsAsAt` has no τ, so a negative answer drawn from it could change after a back-dated unit end. The ARB chooses:
   - **(a)** **T-1 stays Governance-only**: it reflects the unit's end only through the recorded D-145 consequence (5), and Deliberation applies "unit ended at τ" from Organisation's own answer;
   - **(b)** `UnitsAsAt` gains τ and a completeness boundary (an S4 obligation and a port change), and T-1 answers `Refused` beyond it;
   - **(c)** **[PD] within P-11:** you rule that a unit's end is never back-dated.

   **My recommendation [P]: (a).** It keeps T-1's validity "Governance alone" (blueprint :119) and puts the joint-τ question where RK-4 already belongs (Part 1, "Not ARB items").
7. **ARB-1-Q1 is no longer an ARB item (IR-12).** Hiding unlawful content is for **you and counsel**: P-4 question 5. The ARB designs the mechanism only after counsel's answer.

**What the ARB act would state:** "ARB-1 accepted (1)–(7) [or amended as follows …]; D-216 T-1 and T1-7 are read for release 1 as direct coverage only; the D-145 trigger is candidate (…); the τ rule is option (…); no accepted decision reopened."

**Blocks:** the S3-1d plan, S5, DRAFT-GOV-03.

### ARB-2: unit lifecycle events (AF-12)

**Constraints [V]:**
- D-215 blueprint §9 ("CreateForum (on `UnitEstablished`)");
- forum design §3.4 (**current text, Q-158 open**, IR-13; accepted fingerprint differs, D-158 :1052);
- D-276 (S4 owns units);
- D-333 (a Governance S3-1c decision: outbox in the same transaction, at least once, idempotent receiver), **extended here to Organisation by analogy**, and stated as such;
- the K-2 pattern (M-TDD-01 §4);
- working decision D-22 (Organisation keeps tree consistency by change sets and a tree version) [V] :488.

**Proposed resolution [P]:**
1. **Organisation publishes `UnitEstablished` and `UnitEnded`** through its outbox, in the same transaction as the unit change. Delivery is at least once.
2. **Schema v1:**
   - `eventId`, `schemaVersion`, `organisationId`, `unitRef`, `unitSeq`, `state` (`established | ended`), `effectiveFrom`, `effectiveTo` (null while established), `changeSetRef`, `treeVersion`, `recordedAt`.
   - **`parentUnitRef` is dropped (IR-6):** Deliberation and Communication keep no hierarchy (M-TDD-01 §8); hierarchy reaches them through K-4 `BelongingWithAncestorsAsAt`.
   - **`recordedAt` (IR-7):** the time Organisation recorded the change. It is taken under the same refuse-and-retry clock rule as the other ledgers: refuse on clock regression and retry; never adjust (D-215 (2); M-TDD-01 §5.5).
   - **`changeSetRef` and `treeVersion` (D-22):** carried so that a consumer can tell that several unit events belong to one closure or division. **Order across units is still not claimed.**
3. **Re-parenting:** **never modelled as End + Establish**, because that would change the unit's identity and with it the forum's (ARB-1 (1)). **Whether re-parenting is in release 1 is [PD] P-10** (IR-9).
4. **Governance and unit ends (IR-1, IR-2 corrected):**
   - Governance **does not** refuse acts on ended units today (ARB-1 (5)).
   - Whether Governance **consumes** `UnitEnded` depends on the D-145 trigger (ARB-1 (5) candidate (a)).
   - Ending a committee with its unit is D-145's rule effect, to be recorded by the chosen trigger.
5. **Producer and consumer tests:**
   - producer (S4): a unit change and its event commit together or not at all;
   - consumers (S5): a repeated event creates one forum; `UnitEnded` archives it, history kept.
6. **Ordering:**
   - `unitSeq` strictly increases per `(organisationId, unitRef)`, assigned under the unit's row lock.
   - Events carry the full state.
   - The consumer applies only a higher `unitSeq`, ignores a lower or equal one, and raises an **integrity error** on the same `unitSeq` with different content (as K-2).
   - **Delivery-level "no resurrection" (IR-4, sound):** a delayed, lower-sequence `established` never re-opens an archived forum.
   - **"No reinstatement or correction, ever" is not proposed.** It would contradict D-14 ("a dissolved unit brought back as the same unit", :480). **Whether release 1 supports reinstatement or closure correction is [PD] P-8.**
   - **The schema leaves room:** if P-8 allows it, reinstatement is a **later transition with a higher `unitSeq`** (`ended → established`), which the consumer applies.
   - **Until P-8 is answered,** S4 refuses reinstatement (EV-5 kept as "refused in release 1 unless P-8 allows it"). A consumer receiving a higher-sequence `established` after `ended` raises an integrity error.
   - **Tests EV-1 … EV-4 unchanged:**
     - EV-1: `unitSeq` strictly increases per unit; a concurrent second change waits on the row lock;
     - EV-2: delivery order `Ended(2)` then `Established(1)` → one archived forum, never open;
     - EV-3: a duplicate `Established(1)` → no-op;
     - EV-4: two different events with the same `unitSeq` → integrity error, forum unchanged.
   - **EV-5 per P-8.**
7. **K-2's limit, stated for unit events:**
   - unit events serve **current views only** (the forum's current state: created, archived);
   - every read, post or moderation act at τ still rests on the answers at τ (K-4, T-1, K-5), never on the event projection (M-TDD-01 §4 K-2, §8).

**What the ARB act would state:** "ARB-2 accepted (1)–(7) [or amended]; `UnitEstablished` and `UnitEnded` v1 are Organisation published language; added to the Context Map (Organisation → Deliberation, Communication; Governance per ARB-1 (5))."

**Blocks:** the S4 plan, S5.

### ARB-3: the boundary guard (AF-05, PBDIGIT-398)

**No ARB act is needed** while the S4 plan **adds** a per-consumer check to A-3 (rules O-1 … O-3, D-1, C-1; planted cases PC-1 … PC-11; blueprint §8.3).
- **A-3 is one global list today:** `ArchitectureRatchetTest.php:156` loads the single `baselines/published-language.json` [V].
- **Changing that list's meaning would need an ARB act.**

### Not ARB items now (placement corrected)

| Item | Where it is settled |
|---|---|
| **RK-4:** choosing one τ when Organisation and Governance have different closed boundaries | **before the RED test of F1 item 7** (the first end-to-end test), in the S5 tactical design; **and** ARB-1 (6) option (a) depends on it, so the S3-1d plan must reference it |
| **G-1, G-2:** the admission message's content | S4 tactical design; G-3 needs Q-207 first (P-6) |
| **X-4:** review of a moderation act | behaviour decided by D-167 (recorded, waits) [V] :1124. **Where the waiting challenge is recorded is unstated** (Deliberation, or Contestation's intake). Proposed [P]: **Deliberation records it** with the act, because Contestation's intake needs a named reviewing body, which D-167 says may not exist. To be named in the S5 design; FOR-06 scope per P-5 |

---

## Part 2: Principal decision forms (business)

**Order:** P-2, P-3a, ARB-1 and ARB-2 can be signed together. P-3b follows ARB-1. P-1 waits until you know your first organisations. P-6 to P-10 come before the S4 plan. P-11 only if ARB-1 (5) or (6) needs it. P-5 at the S5 plan. P-4 goes to counsel in parallel.

### P-2: where the "who may post" rule (K-7) is built

The rule is decided (D-168: the organisation's written rule, else members in force and not suspended). The approved S3-1 plan contradicts itself about where it is built (plan :47 vs :71 [V]).

- ☐ **A:** a separate small step before the Forum.
- ☐ **B:** wait for the full S3-2 package.
- ☐ **C (recommended):** build the K-7 query inside S3-1d; recording written rules stays in S3-2.

**What this means in practice (IR-11):** in release 1 an organisation **cannot record its own posting rule**, so posting always follows the platform default (members in good standing). Likewise, **every unit forum needs its own moderator appointment**, or it stays read-only (ARB-1 (3)).

### P-3a: approve the Identity I-4 plan

The plan exists (`docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md`, status PROPOSED :5) [V]. Its precondition is met: I-3 was accepted by D-327 [V] :2111.

- ☐ **Yes:** approve the I-4 plan for development and test.
- ☐ **With changes:** ________.
- ☐ **No.**

Implementation then needs your separate go (D-244 (2)).

### P-3b: prepare the Governance S3-1d plan

- **Preconditions:** ARB-1 accepted (with its (5) and (6) choices) and P-2 answered. Implementation also waits for S3-1c's acceptance.
- **Consequence:** as for P-2 (IR-11).
- ☐ **Yes, after ARB-1.**
- ☐ **Not now.**

### P-1: how members first enter the register

**What decides it:** whether the first organisations are existing parties with registers, or new organisations.
- **D-160:** release 1 serves only organisations whose membership store is the new ledger. Existing organisations join **after the cutover gates C-1 … C-10** [V] :1068.

| Route | What you must also answer |
|---|---|
| ☐ **Import first** (existing registers) | A **new** import use case is needed: today `AdmitMemberHandler` only records decisions (BC-2, verified twice). You must answer:<br>- **who may attest** a register (no such authority exists in the records);<br>- **what evidence** is required;<br>- **duplicates:** two rows for the same person, or a person already a member;<br>- whether **a bad row** stops the whole import or only itself;<br>- **how each imported person is linked to their account** without matching e-mail addresses (forbidden, ID-06). The accepted route is Identity's claim codes (issue, then redeem; I-2, I-3);<br>- the **cutover gates** C-1 … C-10 (D-160);<br>- counsel on transferring the register (P-4). |
| ☐ **Application first** (new organisations) | A-1, B-1, B-2 (the procedure). Admission waits until the organisation designates an admitting body (D-149). **C-2** (automatic placement at admission) and **Q-207** (whether D-207 forbids any new Membership → Organisation contract) also apply. |
| ☐ **Staged** | both lists, import first |

**Decision line on terms (for the import route):**
- ☐ an imported row **may** be recorded as **"open-ended"** when the register gives no end date (D-163 allows open-ended terms; D-177 §3 keeps "no term" for attested history);
- ☐ an imported row **must** carry a finite term or be recorded as "no term" (and then starts lapsed: can read, cannot post or receive newsletters).

**Practice notes** (general observations, **not decisions and not evidence about your organisations**): branch secretaries hold the lists, and a higher body usually certifies them. Members expect not to re-apply. Registers often lack a per-member end date.

### P-6: placement rules (gate on the S4 plan)

| Sub-decision | State in the record [V] | Your choice |
|---|---|---|
| **C-2 (Revision 1.3 meaning: MBR-044, automatic placement at admission)** | **Already decided by D-172** (:1143): the admitting body places only where its designation includes placement; otherwise the root unit. **Not a choice.** A **designation template** "admitting body also places" is recorded as a Governance design option [PRO] (Revision 1.3 :496) | ☐ offer the template · ☐ do not offer it |
| **G-3:** keep the requested unit when placement is undetermined | "may need a decision under **Q-207**" (Revision 1.3 :1095) | **Precondition: answer Q-207 first** (does D-207 forbid any new Membership → Organisation contract?). Then ☐ keep · ☐ do not keep |
| **A-4:** who owns a transfer request | Organisation [PRO] or Membership (Revision 1.3 :1085) | ☐ Organisation · ☐ Membership |
| **A-8:** future-dated transfers | held request [PRO] or same-date only (:1089) | ☐ held request · ☐ same-date only |
| **Closure fallback** (where members of an ended unit belong) | D-121 accepted (the "awaiting placement" flag) :906. **Working decisions, not ratified:** D-17 (a member of a divided unit falls back to the nearest active higher unit), D-18 (unallocated child units fall back likewise), D-19 (a fallback may skip a level), D-13 (fallbacks are worked out "as at", never written into records) [V] :476-486. The tactical model's closure row (:1445, PROPOSED) agrees | ☐ confirm D-13, D-17 … D-19 for release 1 · ☐ the root unit instead |

**Label clash resolved:** "C-2" above is Revision 1.3's MBR-044 item. The tactical model's closure row cites a different "C-2" (a contradiction number in that document). This package uses "C-2" only for MBR-044.

**Gating:** C-2, G-3, A-4 and A-8 gate the S4 plan. **The closure fallback gates S4 only if unit ending is in S4 / F1 scope (P-7).**

### P-7 (new, IR-15): is unit ending in F1?

The blueprint listed ending a unit as **deferrable** (blueprint §13, "ORG-03 (end unit; unless needed)") [V]. Revision 2 added it to F1 without asking you.
- ☐ **Yes:** unit ending, forum archiving and the D-145 trigger are in F1 (then P-9, P-11 and the closure fallback are needed before the S4 plan).
- ☐ **No:** F1 has no unit ending; S4 builds unit ending later.

### P-8 (new, IR-4): reinstatement or closure correction in release 1

D-14 (working decision): "When a dissolved unit is brought back as the same unit, the decision bringing it back states whether former members … return. If it says nothing, nobody returns." The tactical model also has "correct a wrongly recorded closure" (:1446, PROPOSED).
- ☐ **Not in release 1:** S4 refuses reinstatement and correction.
- ☐ **Reinstatement in release 1** (as D-14).
- ☐ **Correction only** (a wrongly recorded closure is corrected; earlier answers stay as they were known).

### P-9 (new, IR-5): who may read an archived forum?

Under D-152, a forum is read by the unit's members and those of units below it. Once the unit has ended, nobody belongs to it [I].
- ☐ **Former members** as at the end date.
- ☐ **The members of the parent unit.**
- ☐ **Nobody** (kept for the record only).
- ☐ **Decide after counsel** (P-4).

### P-10 (new, IR-9): is re-parenting a unit in release 1?

The accepted forum design §3.4 has a re-parent row (current text, Q-158 open). D-122 (2) foresees inserting a new top unit above the root [V] :912.
- ☐ **Not in release 1.**
- ☐ **In release 1** (its own event; never End + Establish).

### P-11 (new, IR-1; IR-3 option (c)): how D-145's unit-end consequence is triggered, if not automatic

Needed **only if** the ARB proposes ARB-1 (5) candidate (c), or ARB-1 (6) option (c).
- ☐ **D-145 stays automatic** ("when nothing else is said"): the ARB picks (a) or (b).
- ☐ **A recorded act by a named body** is required. This changes when D-145 takes effect; name the body: ________.
- **And, if ARB-1 (6) (c) is proposed:** ☐ unit ends are **never back-dated** · ☐ they may be back-dated.

### P-5: moderation records

- ☐ **F1 records the accepted minimum** (reason, actor, basis, time).
- **And FOR-06 ("a challenge is recorded and waits", D-167):** ☐ **in F1** (add to the criteria) · ☐ **not in F1**.
- ☐ **Clarify Q-BR5** (does the audit rule bind the Forum?) **before S5.**

### P-4: counsel (a commission, not a decision now; blocks launch, not development)

☐ Commission counsel on these questions:
1. Is party membership, and are forum posts, special-category data here; on what legal basis?
2. Who may see member lists, placement and posts?
3. Retention for posts, moderation acts and dispatch records.
4. The lawful basis for transferring an existing register into PublicDigit (P-1).
5. **(IR-12, widened):** may, or must, unlawful content be hidden or removed:
   - in an **archived forum**;
   - in **any forum without a covering moderator** (read-only under D-150);
   - and by an **operator legal-notice takedown**, which is not a Governance moderation act.

   Who may decide, and with what record?
6. **Erasure requests** vs the design's "history never deleted" (design §3.3).
7. **Who may read archived forums** (P-9).

---

## Part 3: the sequence (gates and owners)

| # | Step | Gate | Owner |
|---|---|---|---|
| 1 | finish S3-1c (F-01); its re-review is saved (`74082f127`); acceptance; commit | — | Session A; you |
| 2 | **ARB-1** (with (5) trigger and (6) τ choices) and **ARB-2** | — | ARB |
| 3 | **P-2, P-3a**; **P-3b** after ARB-1; **P-11** only if needed | 2 for P-3b | you |
| 4 | **P-1** | when the first organisations are known | you |
| 5 | **P-6 … P-10** | before the S4 plan | you |
| 6 | **S3-1d** plan → implementation | S3-1c accepted; ARB-1; P-2 | planning session; you |
| 7 | **S3-1e**: wire Membership's `AuthorityCheckPort` to Governance (**critical path:** every Membership act, incl. admission, needs it) | S3-1d accepted | planning session; you |
| 8 | **I-4** implementation | P-3a and your go | — |
| 9 | **membership entry** (route per P-1) | P-1; S3-1e; I-4 for binding | — |
| 10 | **S4** plan → implementation | ARB-2; P-6 … P-10; S3-1d | — |
| 11 | **S5** Forum | its upstream contracts accepted; RK-4 before F1 item 7's RED; P-5 | — |
| ∥ | Reference Geography prerequisites | off the Forum path (D-147) | — |

**Slice steps with first RED tests** (V-2: an order, **not a plan, not authorised**):

| Slice | Steps (each RED before GREEN) |
|---|---|
| **S3-1d** | 1. T1-5 boundary refusal and GQ-1. 2. `ForumRef` parsing at input (ARB-1 (2)). 3. T1-3, T1-4, T1-6, T1-7(r1). 4. T1-U1 … T1-U4 (ARB-1 (5)). 5. GQ-3; GQ-2 and the K-7 query if P-2 = C |
| **S3-1e** | 1. contract test against D-238. 2. Membership acts receive Governance's answer; `Undetermined` waits |
| **I-4** | the plan's own order (DD-1 … DD-8): `IdentityBindingsAdapterTest` first (plan task 5) |
| **Membership entry (import)** | 1. the import use case refuses without attester authority. 2. duplicates per P-1. 3. term rule per the P-1 decision line. 4. binding via claims (no e-mail matching) |
| **Membership entry (application)** | 1. a submitted application creates no membership and no belonging (D-2, D-207). 2. no designated body → waits (D-149) |

---

## Part 4: process statement

- **Committed:** revision 3 of this file only, under the covering instruction (W-1). The file list is verified after the commit.
- **Session A's files:** untouched.
- **Not changed:** the independent review, the consolidated review, the blueprint, plans, guides, session logs, backlog, decision records, status files.
- **The independent review file** stays uncommitted, as it was saved.
- **This package is a proposal, not a decision.** The ARB and you must still sign the forms.
- **No developer guide or administrator instructions** (no code or deployable change). **No story marked done.**
- **QA-11 applies:** same author as revisions 1 and 2. **A further independent review of revision 3 is required before signing.**

---

## Part 5: carried forward, so nothing is lost

| Item | State | Where |
|---|---|---|
| X-4 | behaviour decided (D-167); where it is recorded: proposed Deliberation | S5 design; P-5 |
| RK-4 (joint τ) | open; **before F1 item 7's RED**; referenced by ARB-1 (6) | S5 design; S3-1d plan |
| BC-2 (no import handler) | verified | P-1 |
| ARB-1-Q1 (hiding unlawful content) | now P-4 question 5 | counsel |
| **Not to drop next round** | **the D-145 trigger** (ARB-1 (5), P-11); **archived-forum readership** (P-9); **joint-τ timing** (ARB-1 (6), RK-4); **Q-207** (P-1, P-6); **D-160 cutover gates** (P-1); **S3-1e** (Part 3 step 7) | — |

**F1 acceptance criteria** (development and test, on a routed organisation database; proposed, not accepted):
1. a signed-in, bound person is a member, in force (**entry route per P-1**);
2. they belong to Ward 4 under District 2, as K-4 answers at τ (*revision 2 dropped "by an act or a default"; the default is the root unit, D-114, so Ward 4 requires an act per P-6*);
3. a competent committee has appointed a moderator for the Ward 4 forum (direct coverage, ARB-1 (3)). **[U] Verify before acceptance how a competent committee exists in release 1** (D-148 founding registrar, D-149, D-167);
4. they read Ward 4, District 2 and the root forum, and not Ward 5's (D-152);
5. they post in Ward 4. A suspended member's post is refused and leaves nothing. **A suspended or lapsed member can still read** (D-161);
6. the moderator hides a post with a reason. An administrator without a tenure cannot. A district moderator cannot moderate in Ward 4 (ARB-1 (3));
7. **when Organisation cannot answer for τ, reading and posting are denied; when only Governance cannot answer (T-1 `Refused`), posting is denied and reading is unaffected** (blueprint :121). This is the **first end-to-end test**; RK-4 comes before its RED;
8. **[PD] P-7:** only if unit ending is in F1: after Ward 4 ends, its forum is archived. Moderation there is refused (subject to P-4 question 5). Readership per P-9. The committee's offices end per the D-145 trigger;
9. all architecture guards pass, **including ARCH-01 and ARCH-02** (PBDIGIT-398); one end-to-end test proves 1 … 8;
10. guides and evidence exist; an **independent** review and your acceptance close it. **F1 is not production.**
11. **(new)** a ward forum with **no direct moderator**, while only the district has one, is **read-only** (D-150): the main practical consequence of direct-only coverage;
12. **(new, only if P-5 puts FOR-06 in F1)** a challenge to a moderation act is recorded and the act stands (D-167, D-71).
