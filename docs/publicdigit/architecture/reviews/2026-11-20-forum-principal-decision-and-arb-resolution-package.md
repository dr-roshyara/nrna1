# Forum release 1: Principal decision and ARB resolution package

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | resolution package: **ready-to-sign decision forms**. It records no decision; each form becomes a decision only when you (or the ARB) answer it and it is entered in the decision record with the next free number. **The package proposes; the ARB disposes:** the entry recording ARB-1 or ARB-2 must say "accepted as written" or list the ARB's amendments. |
| **Revision** | **2** (2026-11-20): ARB-1 (5) a unit ending while a moderator tenure exists; ARB-2 lifecycle ordering (per-unit sequence, full-state events, no resurrection); P-1 caution; P-2 ∥ ARB-1 in the sequence; Part 5 carries forward X-4, RK-4 and the F1 acceptance criteria. Revision 1 is commit `85968eeec`. |
| **Responds to** | the Principal's assessment of the consolidated review (2026-11-20): corrections A–D, the seven-step sequence, and the offer of "the next Principal Decision and ARB Resolution Package" |
| **Builds on** | consolidated review `…/2026-11-20-geographic-membership-forum-consolidated-delivery-and-fitness-review.md` (§F, §H); decision package `…/2026-11-20-forum-arb-and-principal-decision-package.md` (its Part B is **superseded for decision purposes** by Part 2 below; its Part A analysis stands) |
| **Author** | Claude (Opus 5.5); same author and session as the documents it builds on: **not independent** |
| **Changes nothing** | no code, test, plan, backlog, guide, decision or status record; no slice authorised |
| **Labels** | [V] verified this session · [R] reported · [I] inferred · [P] proposed · [PD] Principal decision |

---

## 0. Agreement and disagreements (written first)

**I agree with all four corrections A–D and with the seven-step sequence.** The disagreements and clarifications:

| # | Point | Position |
|---|---|---|
| **W-1** | "Under your established working rules, a commit requires your explicit authorisation." | Your covering instruction for this step says "Don't forget to commit at end of each step". **I read that as the explicit authorisation, and commit this package only.** Verified before writing [V]: `a9530a2dc` = the consolidated review only; `b7ec8640b` = the decision package only; `2e2d8d2ed` = the first review, guide 03, its index and PBDIGIT-398; nothing staged. If you want commits only on a per-document go, say so once and I will stop committing. |
| **W-2** | Correction A: "the report's final explanation says P-6 can come later". | **Correct, and my fault:** my chat summary said "later", while the report's own register (§H) says "decide before S4 planning". The report was right; the summary was wrong. P-6 is now a gate on the S4 plan (Part 2, P-6). |
| **W-3** | BC-1: the analysis favours "no forum inheritance in release 1" *to avoid expanding the Organisation contract*. | **I agree with the choice, and there is a stronger reason than economy:** D-150 says a forum is covered by a moderator "for it, **or for a containing forum where the rules allow**" [V] decision record :1011. With the organisation's rules silent, D-167 forbids assumed authority [V]. Release 1 cannot record such rules (RuleProvision is out of S3-1, plan §3 [V]). **So "no inheritance" is not a feature cut; it is what the accepted decisions already produce in release 1.** |
| **W-4** | Correction C: support Option C "subject to your approval and an amended plan". | Agreed. The amendment text for C is ready (decision package Part C). **The plan is Session A's open file; the edit waits for your go and for Session A.** |
| **W-5** | "Do not let another session overwrite or reconstruct its status files." | Agreed. **My only action on them:** one short append to my own existing section of `.claude/sessions/2026-11-20.md` (append-only, uncommitted). `CONTEXT-publicdigit.md` is routed for `app/` work; I changed no `app/` file, so it is not mine to update. |

### Revision 2: agreement and disagreements

| # | Point | Position |
|---|---|---|
| **W-6** | The planning prompt in the first analysis ("You are NOT … the author of … the prior documents. If you have, say so and stop.") | **I am the author of every document in this chain, so by that prompt's own rule I stop and produce no plan.** Its preconditions are also unmet: no form of this package has been answered. That prompt belongs to a fresh session, after your and the ARB's answers. |
| **W-7** | The second analysis: "T-1 must not continue to provide effective moderation coverage for an archived Forum … moderation must be refused." | **Agreed for coverage**, added as ARB-1 (5). **One caution on refusing *all* moderation in an archived forum:** an archived forum stays readable (design §3.4), so content found unlawful or defamatory later would stay visible with nobody able to hide it. For a party platform that is a real legal exposure. The accepted texts say "archived: read-only, history kept" and do not say whether hiding is still possible. **I do not decide it:** it is open question **ARB-1-Q1**, also put to counsel (P-4 question 5). F1 refuses, as proposed. |
| **W-8** | ARB-2 ordering: "a per-unit monotonic sequence or equivalent should be evaluated". | **Agreed, and an accepted precedent exists:** C1 (`MembershipCoverageResolved`) is a **full-state event with a per-membership `seq`**, and "equal `seq` with different content → integrity error" (M-TDD-01 §4 K-2) [V]. ARB-2 (6) reuses that pattern rather than inventing one. |
| **W-9** | "Your instruction can authorise that step's commit, but not unrelated changes." | Agreed. This revision commits **this one file only**, with the file list verified. This time I did **not** append to today's session log: it carries Session A's uncommitted work, and this step was scoped to the package. |

---

## Part 1: ARB resolution forms (technical; not for the Principal unless marked)

### ARB-1: forum identity and moderator coverage (AF-11 with BC-1)

**Question:** how is a forum identified across Governance and Deliberation, and does a moderator cover lower forums in release 1?

**Constraints [V]:**
- D-150 (containing forum only "where the rules allow");
- D-167 (no assumed authority);
- D-210 §4 (Governance never reads the map);
- D-216 T-1 (`forumId`, `via: direct | containingForum`, T1-7);
- D-295 (`PositionKind::forumModerator(string $forumRef)`);
- `UnitsAsAt` returns a flat set (consolidated review BC-1).

**Proposed resolution [P]:**
1. **Identity:** a release-1 unit forum is identified by the unit it serves: `forumRef = "unit-forum:" + <canonical UUID of the UnitRef>`.
   - Governance parses it into a value object `ForumRef` and refuses any other form.
   - Deliberation keys unit forums by `(organisationId, unitRef)`.
   - Committee forums (D-56, deferred) will need their own explicit kind when they are designed.
2. **Validation:** `CreatePosition(forumModerator)` is refused unless the named unit is active on the day (`UnitsAsAt`). Interim: only the root forum.
3. **Coverage in release 1:** **direct only.** T-1 answers `Covered{via: direct}` or `NotCovered`; **`via: containingForum` is never produced while no written rule allowing it can be recorded** (D-150 + D-167).
   - T1-7 is met in its release-1 reading: containment applies "only where the rules allow", and none can be recorded.
   - Test: T1-7(r1) "a moderator of the district forum does not cover a ward forum".
4. **No change to `UnitsAsAt`** in S3-1d or S4 for this purpose. Adding parents later is an additive change, made **when** a rules capability that allows containment is designed.
5. **A unit ends while a moderator tenure for its forum still runs** (revision 2):
   - **T-1:** for any day d on which the forum's unit is not active (`UnitsAsAt`), T-1 answers **`NotCovered`** for that forum, whatever tenures are recorded. The tenure is **not** ended, corrected or hidden by this (D-337 (2): recording order decides; no automatic correction). Ending it, or the committee (D-145), stays a recorded act.
   - **K-5 `moderate(forum)`** for that forum on such a day: **`NotAuthorised`**. The act's scope does not exist on that day, which is a known fact, not `Unknown`. Beyond `governanceClosedThrough` the answer stays `Unknown` (GQ-1).
   - **Deliberation:** the forum is archived on `UnitEnded` (ARB-2). It is read-only, and **every moderation act is refused in F1**.
   - **Tests:**
     - T1-U1: a tenure valid from day 1, the unit ended on day 10 → `Covered` on day 9, `NotCovered` on day 10 and later;
     - T1-U2: the tenure record is unchanged after T1-U1 (no write);
     - T1-U3: K-5 `moderate` on day 10 → `NotAuthorised`; beyond the boundary → `Unknown`;
     - FOR-U1: a moderation act in an archived forum is refused and records nothing.
   - **ARB-1-Q1 (open, also for counsel):** may unlawful content in an archived forum still be hidden, and by whom (W-7)? Until answered, F1 refuses.

**What the ARB act would state:** "ARB-1 accepted as proposed (1)–(5); no accepted decision reopened; D-216 T-1 and T1-7 are read for release 1 as direct coverage only, because no written containment rule can be recorded; ARB-1-Q1 open."

**Blocks:** the S3-1d plan (T-1), S5, DRAFT-GOV-03.

### ARB-2: unit lifecycle events (AF-12)

**Question:** how do Deliberation and Communication learn that a unit begins or ends?

**Constraints [V]:**
- D-215 blueprint §9 ("CreateForum (on `UnitEstablished`)");
- forum design §3.4 (archive when the unit ends);
- D-333 (at least once; idempotent receiver);
- D-276 (S4 owns units).

**Proposed resolution [P]:**
1. **Organisation publishes `UnitEstablished` and `UnitEnded`** through its outbox, in the same transaction as the unit change.
   - Delivery is at least once; receivers deduplicate by `eventId`.
2. **Schema (version 1):** `eventId`, `schemaVersion`, `organisationId`, `unitRef`, **`unitSeq`**, **`state`**, `parentUnitRef` (null for the root; informational only, see ARB-1 (4)), `effectiveFrom` and `effectiveTo` (organisation business date, PL-13; `effectiveTo` null while established), `recordedAt` (see (6)).
3. **Re-parenting is out of release 1** (blueprint ORG-04 is deferred). Its event is designed with it. **A re-parent must never be modelled as End + Establish**, because that would change the unit's identity and with it the forum's (ARB-1 (1)).
4. **Governance does not consume these events.** It already refuses acts on inactive units through `UnitsAsAt` (G-I7) [R]. Ending a committee with its unit (D-145) stays a recorded act, never an automatic reaction to an event [I] (consistent with D-337 (2), recording order decides).
5. **Producer contract test** (in S4): a unit change and its event commit together or not at all. **Consumer tests** (in S5): a repeated event creates one forum; `UnitEnded` archives it, read-only, history kept.
6. **Ordering and no resurrection** (revision 2; follows the accepted C1 pattern, W-8):
   - **Per-unit sequence:** every lifecycle event carries `unitSeq`, strictly increasing per `(organisationId, unitRef)`. The producer assigns it under the unit's row lock, in the same transaction as the change.
   - **Full-state events:** each event carries the unit's **whole lifecycle state** (`state: established | ended`, `effectiveFrom`, `effectiveTo` or null, `parentUnitRef`), not only the change. A `UnitEnded` alone is therefore enough to create the forum **directly in the archived state**.
   - **Consumer rule:** store the last applied `unitSeq` per unit. Apply an event only if its `unitSeq` is greater; ignore one that is lower or equal (a stale or duplicate event); **equal `unitSeq` with different content → integrity error**, reported, nothing applied (as K-2).
   - **Transitions:** only `established → ended`. An `established` state arriving after `ended` has a lower `unitSeq` and is ignored. **An ended unit cannot be resurrected by delayed delivery.** A unit that is genuinely re-created is a **new** unit with a new `UnitRef` (S4 must refuse reusing an ended `UnitRef`).
   - **Tests:**
     - EV-1 (producer): `unitSeq` strictly increases per unit; a concurrent second change waits on the row lock;
     - EV-2 (consumer): delivery order `Ended(2)`, then `Established(1)` → one archived forum, never open;
     - EV-3 (consumer): a duplicate `Established(1)` → no-op;
     - EV-4 (consumer): two different events with the same `unitSeq` → integrity error, forum unchanged;
     - EV-5 (S4): re-establishing an ended `UnitRef` is refused.
   - **Not claimed:** ordering *across* units, or exactly-once delivery (D-333).

**What the ARB act would state:** "ARB-2 accepted (1)–(6); `UnitEstablished` and `UnitEnded` v1 are Organisation published language (full-state, per-unit `unitSeq`); added to the Context Map (Organisation → Deliberation, Communication)."

**Blocks:** the S4 plan (producer) and S5.

### ARB-3: the boundary guard (AF-05, PBDIGIT-398)

**No ARB act is needed** if the S4 plan adds a per-consumer check **in addition to** A-3 (rules O-1 … O-3, D-1, C-1; planted cases PC-1 … PC-11; blueprint §8.3). **An ARB act is needed only if** A-3's own meaning is changed. Recorded here so it is not mistaken for an open ARB item.

### Not ARB items now

| Item | Where it is settled |
|---|---|
| the joint-τ rule across two producers (RK-4) | S5 tactical design |
| the admission-act message schema (G-1, G-2) | S4 tactical design (after P-6 G-3) |
| review of a moderation act (X-4) | **already decided by D-167:** recorded, waits for the body the rules name. **Only a scope confirmation** is needed (Part 2, P-5) |

---

## Part 2: Principal decision forms (business)

**Order:** P-2 and P-3a now; P-3b after ARB-1; P-1 when you know your first organisations; P-6 before the S4 plan; P-5 at the S5 plan. P-4 is a commission to counsel, in parallel.

### P-2: where the "who may post" rule is built

The rule is already decided (D-168: the organisation's written rule, else members in force and not suspended). The approved S3-1 plan contradicts itself about where it is built (plan :47 vs :71 [V]).

- ☐ **A:** a separate small step before the Forum.
- ☐ **B:** wait for the full S3-2 package.
- ☐ **C (recommended by me and by your analysis):** build the K-7 query inside S3-1d; recording *written* rules stays in S3-2.

**Consequence of C:** the plan is amended with the prepared text (decision package Part C), by Session A, after your go.

### P-3a: prepare the Identity I-4 plan for approval

The plan exists and is independent of Governance (`docs/plans/20261118-2036-…`, PROPOSED).

- ☐ **Yes:** I-4 is presented for your approval as written (or with your changes). Implementation needs a separate go (D-244 (2)).
- ☐ **Not now.**

### P-3b: prepare the Governance S3-1d plan

- **Precondition:** ARB-1 accepted (and P-2).
- **Implementation precondition:** S3-1c accepted after re-review.
- ☐ **Yes, after ARB-1.**
- ☐ **Not now.**

### P-1: how members first enter the register

**What decides it:** whether the first organisations are existing parties with registers, or new organisations.

- ☐ **Import first** (existing registers). Needs a **new** import use case (BC-2) and your answers on:
  - who may attest a register (no such authority exists in the records);
  - what evidence is required;
  - whether a bad row stops the whole import or only itself;
  - counsel on transferring the register.
- ☐ **Application first** (new organisations). Needs A-1, B-1, B-2. Admission waits until the organisation designates an admitting body (D-149).
- ☐ **Staged:** import for existing organisations, application for new joiners.

**From party practice (not a decision):** branch secretaries hold the current lists, and a higher body usually certifies them. Members expect not to re-apply. Registers often lack a clean "valid until" for each member, so import rows need a term or "open-ended" (decision package Y-4) to be in good standing.

**Caution (revision 2):** these practice notes are general observations, **not PublicDigit decisions and not evidence about your first organisations.** They may inform your choice; they must not decide it.

### P-6: placement rules (**gate on the S4 plan**, correction A)

| Sub-decision | Options in the record [V] (Revision 1.3 :1082 … :1106) | From practice (not a decision) |
|---|---|---|
| **C-2** automatic placement at admission | ☐ only where the admitting body's designation includes placement (D-172), else the root unit · ☐ offer "admitting body also places" as a designation template | admitting branches usually place into their own branch |
| **G-3** keep the requested unit when placement is undetermined | ☐ keep it for a later designated body · ☐ do not keep it (root default only) | keeping it avoids asking the member twice |
| **A-4** who owns a transfer request | ☐ Organisation [PRO] · ☐ Membership | the receiving unit usually confirms |
| **A-8** future-dated transfers | ☐ held request with a future date [PRO] · ☐ same-date only | moves often take effect from the 1st of a month |
| **Closure fallback** (D-121 defines the flag) | ☐ nearest active higher unit (proposed text :1445) · ☐ the root unit | nearest higher keeps members in their district |

### P-5: moderation records (at the S5 plan)

- ☐ **F1 records the accepted minimum** (reason, actor, basis, time); a challenge is **recorded and waits** (D-167); Q-BR5 clarified later.
- ☐ **Clarify Q-BR5 before S5.**

### P-4: counsel (a commission, not a decision now)

☐ Commission counsel on the four questions:
1. Special-category status and its legal basis.
2. Who may see member lists, placement and posts.
3. Retention.
4. The transfer basis for imports.

This blocks **launch**, not development.

---

## Part 3: the sequence (your seven steps, with the gates made explicit)

| # | Step | Gate | Owner |
|---|---|---|---|
| 1 | finish S3-1c (F-01), independent re-review, acceptance | — | Session A; you |
| 2 | **ARB-1** forum identity and direct-only coverage | — | ARB |
| 3 | **ARB-2** unit events | — | ARB |
| 4 | **P-2, P-3a**; **P-3b** after ARB-1; **P-1** | 2 for P-3b | you |
| 5 | **P-6** | before the S4 plan | you |
| 6 | S4 plan: ARB-3 guard first (RED), root unit from S4 + D-336, units + ARB-2 events, placement per P-6, K-4, T-2 / T-4 as release scope requires | 3, 5, S3-1d accepted | planning session; you approve |
| 7 | S5 Forum, after its upstream contracts are implemented and accepted | 6; P-5 | — |
| ∥ | Reference Geography prerequisites | off the Forum path (D-147) | — |

**Parallelism (revision 2):**
- **P-2, P-3a and ARB-1 are independent of each other and can be signed at the same time.** ARB-2 is independent of all three.
- Only P-3b waits for ARB-1, and the S4 plan waits for ARB-2 and P-6.
- Steps 2 … 4 may therefore run at once; the numbering is not a dependency.

---

## Part 4: process statement

- **Committed:** this package only (W-1). Revision 2 is again this one file only (W-9).
- **Uncommitted, untouched:** the blueprint; Session A's files.
- **Not changed:** plans, backlog, guides, decision records, status files.
- **Appended (not committed):** one short note in my existing section of today's session log (W-5), in revision 1 only; nothing appended in revision 2.
- **No developer guide and no administrator instructions:** no code or deployable change.
- **No story completed or marked done.**
- **Independence:** none (same author and session). The fresh-reviewer requirement before acceptance stands.

---

## Part 5: carried forward, so nothing is lost between rounds (revision 2)

**For the decision-record entry that records the outcome of this package:**

| Item | State | Where it lands |
|---|---|---|
| **X-4:** review of a moderation act | **decided by D-167:** recorded, waits for the body the rules name; no review contract in release 1 | P-5 scope confirmation; FOR-06 "recorded only" |
| **RK-4:** choosing one τ when two producers (Organisation and Governance) have different closed boundaries | open; **not** a Principal or ARB item now | the S5 tactical design; must be written before S5 GREEN |
| **ARB-1-Q1:** hiding unlawful content in an archived forum | open | the ARB; counsel (P-4, added as **question 5**) |
| **BC-2:** import needs a new use case | finding | P-1 |
| **F1 acceptance criteria** (blueprint §15) | proposed, unchanged; **item 7** ("when Governance or Organisation cannot answer for τ, every read and post is denied") is the **first end-to-end test** | the S5 plan |

**F1 acceptance criteria, restated** (development and test, on a routed organisation database; proposed, not accepted):
1. a signed-in, bound person is a member, in force;
2. they belong to Ward 4 under District 2, as K-4 answers at τ;
3. a competent committee has appointed a moderator for the Ward 4 forum (direct coverage, ARB-1);
4. they read Ward 4, District 2 and the root forum, and not Ward 5's;
5. they post in Ward 4; a suspended member's post is refused and leaves nothing;
6. the moderator hides a post with a reason; an administrator without a tenure cannot; **a district moderator cannot moderate in Ward 4** (ARB-1 (3));
7. when Governance or Organisation cannot answer for τ, every read and post is denied (**first end-to-end test**);
8. **after Ward 4 ends, its forum is archived, read-only, and moderation there is refused** (ARB-1 (5), ARB-2 (6));
9. all architecture guards pass; one end-to-end test proves 1 … 8;
10. guides and evidence exist; an **independent** review and your acceptance close it.

**P-4, counsel question 5 (added):** may, or must, the platform remove or hide unlawful content in an archived forum, and who may decide it?
