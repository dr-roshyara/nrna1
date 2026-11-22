# Forum release 1: Principal decision and ARB resolution package

| | |
|---|---|
| **Date** | 2026-11-20; revision 4 on 2026-11-21 |
| **Kind** | resolution package: **decision forms**. It records no decision in the decision record. **Revision 4 records the Principal's answers given in conversation** (Part 0). They become decisions only when they are entered in the decision record with the next free numbers. That waits until Session A has committed its open edits of that file (D-337 … D-339). **The package proposes; the ARB disposes.** |
| **Revision 5** (2026-11-21) | records the Principal's P-11 answers ([PA]): **no back-dated closing**; **an ended committee records no decisions**; **the closing takes effect only when an authorised person performs the closing act ("clicks the closing button")**, not by the decision alone. ARB-1 (5) adjusted accordingly: candidate (d′). |
| **Revisions** | 1 `85968eeec` · 2 `c93d62ee3` · 3 `e8e10e409` · 4 `3300ee1d3` · **5: this text.** Revision 4 applies the independent review of revision 3 (`docs/publicdigit/architecture/reviews/2026-11-21-forum-resolution-package-revision-3-independent-review.md`, findings **R3-1 … R3-16** and §3) and records the Principal's answers of 2026-11-21. Revision 3 applied the review of revision 2 (`…/2026-11-20-forum-resolution-package-independent-review.md`, IR-1 … IR-15). |
| **Author** | Claude (Opus 5.5), author of revisions 1 … 3. **Not independent.** A further independent review of revision 4 is required before the ARB signs (Part 4). |
| **Changes nothing else** | no code, test, plan, backlog, guide, decision or status record; no slice authorised. **No test suite was run.** |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision · **[PA] Principal's answer, given in conversation, not yet in the decision record** |

**Plain-language key (first use).**
- **D-nnn:** an accepted decision in the decision record (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`). D-1 … D-24 are working decisions, not ratified (:472).
- **D-337 … D-339** exist only in Session A's uncommitted edit of that record. They are cited here as **uncommitted**.
- **τ (tau):** the one "as known at" moment an operation uses for every fact it combines.
- **The questions each department answers:**
  - **T-1:** Governance's "is a moderator covering this forum?";
  - **K-4:** Organisation's "who belongs where, with standing";
  - **K-3:** Organisation's internal "members of a unit on a business date, as known at τ";
  - **K-5:** Governance's "may this person act?";
  - **K-7:** Governance's "who may post";
  - **K-2:** Membership's event pattern (full state, a sequence per membership, "same sequence, different content = integrity error").
- **IR-nn / R3-nn:** findings of the two independent reviews.
- **F1:** the first end-to-end Forum milestone (development and test only).

---

## Part 0: the Principal's answers (2026-11-21) and how they map to the forms

| The Principal said | Form | Recorded as [PA] | Fits the accepted record? |
|---|---|---|---|
| "My customers will be organisations and parties who already have members and geographical committees." | **P-1** | ☑ **Staged: import of the existing register first; online application for new members** | yes; D-160's cutover gates apply to existing organisations |
| "The organisation's geographical units have different names." | — | confirms that units belong to each organisation, with its own names and levels | yes (D-80, D-147); official geography is not needed in release 1 |
| "The organisation's authorised person / committee / administrator first creates infrastructure … all existing geographical units." | **P-1** (attester); structure | the existing units are created first, by a person or body **the organisation has authorised** | yes, provided the authorisation is recorded (D-148 founding evidence, or D-154 (1) designation). **An administrator role alone grants no authority (D-167, D-291).** [I] the same authorised person attests the register (P-1 open line below) |
| "Then the import list contains where the member belongs to." | **P-1**, **P-6** | ☑ **imported members' units come from the register**, recorded as the organisation's own attested record | yes: placement by the organisation's record, never by address (D-79, D-80) |
| "For a new member, he has to select the working unit. The working unit may differ from his real address." **And:** "admission names the unit." | **P-6 C-2**, **G-3** | ☑ **C-2:** MBR-044 is read as limited by D-172; the unit the applicant selected is **named in the admission**. ☑ **G-3 [I]:** the selected unit is kept with the application until admission (see P-6) | yes (D-172, D-210 §6, D-80) |
| "A closed ward … we should create a new one and the old is archived for always." | **P-8** | ☑ **not in release 1, nor later as reinstatement:** a reopened ward is a **new unit with a new forum**; the old forum stays archived forever. **Replaces working decision D-14** (not ratified) | yes; D-14 is a working decision |
| "Only the members who belong to the closed ward can read the forum." **And:** "those who belonged on the day it closed." | **P-9** | ☑ **only those who belonged to the ward on the day it closed** | yes; needs a contract extension (ARB-4) |

| "Can a closing date ever be in the past? **No, it can be today or now.**" | **P-11 (1)** | ☑ **a closing takes effect on the day the closing act is performed; never back-dated** | yes; avoids D-304 refusals from back-dating |
| "**A closed committee can not record decisions.**" | **P-11 (2)** | ☑ **after its end is recorded, a committee records no resolutions, offices or terms** | extends D-337 (offices and terms) to resolutions: a new business rule, recorded here as [PA] |
| "**Closing decision alone is not enough; someone must click on the closing button.**" | **P-11 (3)** | ☑ **the closing takes effect only through a separate closing act performed by a person**; the decision is its basis | yes; consistent with D-148 ("recording is not deciding"). ARB-1 (5) becomes (d′) |

**Answered 2026-11-21 ([PA]): P-2 = C (K-7 inside S3-1d); P-3a = approve the I-4 plan for development and test (implementation needs a separate go; production under D-244); P-7 = no ward closing in the first Forum release.** **Still open from you:** P-10, the P-1 open lines, Q-207 (P-12), P-5; who may perform the closing act (P-11 (4)); and the counsel commission P-4. **New from your answers:** whether existing committees and office holders are imported too (P-13).

---

## Part 1: ARB resolution forms

### ARB-1: forum identity and moderator coverage

**Constraints [V]:**
- D-145, kept by D-167 (:982, :1124);
- thin slice scenario 10 (:167);
- **the approved S3-1 plan already scopes "Organ … ended (D-145 on unit end)"** (plan :33);
- **the domain already implements it:** `Organ::unitEnded(UnitRef, Day)` detaches with `Basis::ruleEffect('D-145')` and **refuses a joint organ** (`JointOrganUnitEndUndecided`) (`Organ.php:217-226`, `Violation.php:18`); it has no caller (R3-1);
- D-296 and D-301 (joint committees: a resolution decides; otherwise the matter waits);
- D-304 (an end dated before a recorded fact is refused; `Organ.php:189-192, :242-249`; `Position.php:231-247`);
- D-337 (2) (order of recording decides; no automatic correction; uncommitted);
- D-339 (no cross-context I/O inside the decision lock; uncommitted);
- every Governance recording needs a recorder and a recording-authority check (`Recording.php:17-21`, `RecordingAuthorityPort.php:11-14`; D-148 "recording is not deciding");
- T-1: validity "Governance alone"; incomplete knowledge → `Refused`, never `NotCovered`; `Refused` → posting denied, reading unaffected (blueprint :117-123);
- D-295 (`PositionKind::forumModerator(string)`);
- `UnitsAsAt` is flat, with no τ and no boundary.

**Proposed resolution [P]:**

1. **Identity:** `forumRef = "unit-forum:" + <unit UUID, lower-case>` (as `UnitRef::of` produces, `UnitRef.php:25`). It is a closed set of kinds; an unknown prefix is refused; committee forums (D-56) are a later kind. Deliberation keys unit forums by `(organisationId, unitRef)`.
2. **Parsing (R3-10):**
   - `ForumRef` is an **input-only value object**, parsed in `PositionKindInput::forumModerator` (`PositionKindInput.php:29`).
   - Domain `PositionKind` **keeps the plain string** (D-295).
   - `GovernanceRecordDecoder` rehydrates stored strings unchanged (:154) [V by review].
   - The organisation is **derived from the command's tenant** (`PositionKindInput.php:34-37`) and **checked** against the organ (`Position.php:49-50`).
   - **Active-unit check (R3-9, restored):** `CreatePosition(forumModerator)` is refused unless the named unit is active on the position's start day. The `UnitsAsAt` read happens **outside** the decision lock (D-339). Interim: only the root forum.
   - **This changes accepted S3-1b behaviour; it is an S3-1d item** with its own RED test.
3. **Coverage in release 1: direct only (R3-8 wording).**
   - D-150's "where the rules allow" means written rules, which release 1 cannot record (plan §3 "Out"). Recording rules is PBDIGIT-395 / D-338, uncommitted.
   - **Coverage arises only from a tenure in a moderator office whose `forumRef` names that forum.**
   - **A D-291 (b) designation** may make a higher committee **competent to create or fill** such an office for the lower unit (otherwise `Undetermined`). **It never creates coverage itself.**
   - T-1 results: `Covered{via: direct}` · `NotCovered` · `Refused{BOUNDARY_NOT_CLOSED | SCOPE_UNRESOLVED | UNAVAILABLE}` (blueprint :82). Never `via: containingForum`.
   - Test T1-7(r1): a moderator of the District 2 forum does not cover the Ward 4 forum.
4. **No change to `UnitsAsAt` for containment.** Parents can be added later, when rules can be recorded (PBDIGIT-395).
5. **When a unit ends (R3-1 … R3-4, R3-7).** The question is not a new trigger, but **which application path calls the existing `Organ::unitEnded`, under which recorder.** Candidates:

   | Candidate | Assessment |
   |---|---|
   | ~~(d) with the closing resolution~~ **superseded by (d′) after P-11 (3) [PA]** | the Principal requires a separate closing act; a resolution alone does not close |
   | **(d′) recommended [P], following P-11 [PA]: with the closing act.** Closing a unit is decided by the designated body (D-154 (1)) in a resolution. **The closing takes effect only when an authorised person performs the closing act** (P-11 (3)) citing that resolution. **The closing act is recorded in one Governance transaction that also:** <br>- records `Organ::unitEnded` for each attached organ, effective **on the day of the closing act** (P-11 (1): never earlier), unless the resolution disposes of the committee otherwise (D-145);<br>- writes Organisation's unit end through the outbox (ARB-2), with the resolution as `basisRef`. **Open for the ARB:** whether this is one Governance transaction feeding Organisation, or an Organisation command consuming Governance's closing record. Each context writes only its own tables (no shared persistence). | **The recorder is the person who performs the closing act**; their recording authority is checked (R3-3). **No window**, because the end is recorded at the act, dated the same day (R3-2). **A joint organ** is refused unless the resolution disposes of it (D-296). **D-304 still bites** for a fact already recorded with a **future** date (e.g. a term starting next month): the closing act is then refused and reported, never partially applied. |
   | (a) Governance consumes `UnitEnded` | **Not proposed:** no recorder (R3-3); D-304 refuses it if anything later was recorded in the window (R3-2); the event carries no disposition (R3-4) |
   | (b) reconciliation read before each command | **Not proposed:** same recorder and D-304 problems; reading `UnitsAsAt` inside the lock breaks D-339; queries (T-1, K-5) are not commands, so the window stays open for them |
   | (c) a recorded act by a named body, separate from the closing act | **[PD] P-11** (it changes when D-145 takes effect) |

   - **Removed (R3-7):** revision 3's T1-U4. After the end is recorded, D-337's refusal already covers offices and terms (`Organ::requireNoRecordedEnd`, uncommitted). Under (d) there is no window before it.
   - **Resolutions too (P-11 (2) [PA]):** once a committee's end is recorded, **resolutions are refused** as well as offices and terms. Today `RecordResolutionHandler` has no organ-state check and D-337 covers offices and terms only [V by review], so this is **new behaviour**: an S3-1d RED test ("a resolution in an ended organ is refused; nothing recorded").
   - **Removed (R3-5):** the T-1 "safety net" from `UnitsAsAt`. A moderator of an archived forum whose office belongs to another committee keeps T-1 coverage until their own tenure ends. **Moderation in an archived forum is refused by Deliberation from its own forum state (ARB-2 (7)), not by T-1.**
   - **Tests (when unit ending is in scope, P-7):**
     - T1-U0: a closing resolution alone closes nothing; the unit and its committee stay active until the closing act (P-11 (3));
     - T1-U1: the closing act with silent disposition → the ward's organ is detached by D-145 in the same transaction; its tenures end on the day of the act;
     - T1-U1a: a closing act dated before today → refused (P-11 (1));
     - T1-U1b: a joint organ with no disposition → the closing act is refused, nothing recorded;
     - T1-U2: a future-dated fact already recorded in the committee (D-304) → the closing act is refused as a whole and reported, nothing recorded;
     - T1-U3: K-5 `moderate` after the recorded end → `NotAuthorised` within the boundary; `Unknown` beyond it;
     - FOR-U1: moderation in an archived forum → refused by Deliberation, nothing recorded.
6. **"As known at τ" (R3-5, R3-6):** **(a)** T-1 stays Governance-only and reflects a unit's end only through the recorded D-145 consequence. The safety-net clause is removed. The other options ((b) `UnitsAsAt` with τ and a boundary; (c) never back-date) are no longer needed for T-1. **The back-dating question is still asked**, because D-304 makes it matter for (5): P-11 (1).
7. **ARB-1-Q1** (hiding unlawful content) is for the Principal and counsel: P-4 question 5.

**The ARB act would state:** "ARB-1 accepted (1)–(7) [or amended]; D-145 is applied with the closing act (5)(d′), dated the day of the act, per the Principal's P-11; T-1 is Governance-only (6)(a); no accepted decision reopened."

### ARB-2: unit lifecycle events

**Constraints [V]:**
- D-215 blueprint §9 ("CreateForum (on `UnitEstablished`)");
- forum design §3.4 (current text, Q-158 open);
- D-276;
- **D-333, a Governance decision, extended here by analogy to Organisation**;
- K-2 (M-TDD-01 :59);
- working decision **D-22** (change sets, tree version) :488;
- D-209 (2) and D-215 (2) (refuse on clock regression and retry; never adjust).

**Proposed resolution [P]:**
1. Organisation publishes `UnitEstablished` and `UnitEnded` through its outbox, in the same transaction as the unit change. Delivery is **at least once, not exactly once** (D-333); receivers **deduplicate by `eventId`** and by `unitSeq` (6).
2. **Schema v1:**
   - `eventId`, `schemaVersion`;
   - `organisationId`, `unitRef`, `unitSeq`, `state` (`established | ended`);
   - **`effectiveFrom` / `effectiveTo`: organisation business dates** (PL-13 calendar); `effectiveTo` is null while established (restored, IR-7);
   - **`basisRef`:** the Governance resolution that established or closed the unit (ARB-1 (5)(d));
   - `changeSetRef`, **labelled as resting on working decision D-22**;
   - `recordedAt`: when Organisation recorded the change, taken under **D-209 (2) and D-215 (2)**, refuse on clock regression and retry, never adjust (R3-14).
   - **Dropped:** `parentUnitRef` (Deliberation keeps no hierarchy) and **`treeVersion`** (no consumer use; it would expose an internal mechanism).
3. Re-parenting is never End + Establish; **whether it is in release 1 is P-10.**
4. **Governance does not consume these events.** D-145 is recorded with the closing act (ARB-1 (5)(d)); **Governance does not refuse acts on ended units from `UnitsAsAt`** (IR-2).
5. Producer test (S4): the unit change and its event commit together or not at all. Consumer tests (S5): a repeated event creates one forum; `UnitEnded` archives it.
6. **Ordering:**
   - `unitSeq` strictly increases per unit, under the unit's row lock;
   - events carry the full state;
   - the consumer applies only a higher `unitSeq` and ignores a lower or equal one;
   - same `unitSeq` with different content → integrity error (K-2).
   - **Addition to K-2, labelled as such:** an `established` with a higher `unitSeq` after `ended` → integrity error. **Effect:** that unit's stream is quarantined and reported; nothing is applied.
   - **Following P-8 [PA], no unit is ever reinstated:** a reopened ward is a new `UnitRef`; S4 refuses re-establishing an ended `UnitRef` (EV-5). Tests EV-1 … EV-5.
7. **Current view versus τ (R3-6):**
   - a forum's **archived** state is **Deliberation's own fact**, set when it applies `UnitEnded`;
   - an act on an archived forum is refused **from Deliberation's own state**;
   - **all other read, post and moderation decisions rest on the answers at τ** (K-4, T-1, K-5, K-7), never on another context's event projection.

**The ARB act would state:** "ARB-2 accepted (1)–(7); `UnitEstablished` / `UnitEnded` v1 are Organisation published language; added to the Context Map (Organisation → Deliberation, Communication)."

### ARB-3: the boundary guard

No ARB act is needed while the S4 plan adds a per-consumer check to A-3. A-3 is one global list today (`ArchitectureRatchetTest.php:155-156`); changing its meaning would need an act.

### ARB-4 (new, from P-9 [PA]): K-4 belonging on a past business date

**Question:** P-9 says only those who belonged to the ward **on the day it closed** may read its archived forum. **K-4 answers only "as known at τ" with no business date** (`BelongingWithAncestorsAsAt(person, τ)`, M-TDD-01 :61) [V]. Organisation's internal K-3 does take a date (`EffectiveMembersAsAt(scopeUnit, asOf, τ)`, :60) [V].

**Proposed [P]:**
- Add an `asOf` business date to `BelongingWithAncestorsAsAt` for this one use: "did this person belong to unit U on date d, as known at τ?";
- Deliberation asks it with d = the archived forum's end date. **It keeps no member list** (M-TDD-01 §12).
- Refused beyond the boundary, never partial.
- An additive Context Map change to K-4; tests in S4.

**Blocks:** archived-forum reading (only if P-7 brings unit ending into F1).

### Not ARB items now

| Item | Where it is settled |
|---|---|
| RK-4 (joint τ when Organisation and Governance have different boundaries) | before the RED of F1 item 7, in the S5 design |
| G-1, G-2 (admission message content) | S4 design; it carries the selected unit named in the admission (P-6 [PA]) |
| **X-4** (where a challenge to a moderation act is recorded) | **an ARB question before the S5 plan** (§3.4 of the revision 3 review). D-53 routes reviews through Contestation and Adjudication; D-167 removed only the default tribunal. Moving intake to Deliberation would be a context-ownership change. No proposal is made here |

---

## Part 2: Principal forms

### P-1: how members first enter the register: ☑ **[PA] staged (import first; application for new members)**

**Still to answer:**
- ☐ **Who attests the imported register?** [I] The person or body the organisation authorised to create its structure (Part 0). Confirm: ☐ yes · ☐ another: ________.
- ☐ **Evidence** required for the import: ________.
- ☐ **Duplicates** (two rows for one person, or a person already a member): ☐ refuse the row and report it · ☐ hold it for the attester to resolve.
- ☐ **A bad row:** ☐ stops only itself · ☐ stops the whole import.
- **Terms:** ☐ a row with no end date may be recorded as **open-ended** · ☐ it is recorded as "no term" and **starts lapsed** (can read, cannot post or receive newsletters).
- **Linking people to accounts:** by Identity's claim codes (issue, then redeem), never by matching e-mail (ID-06). **No choice needed.**
- **Cutover:** existing organisations join after gates C-1 … C-10 (D-160). **No choice needed.**
- **A new import use case is needed** (BC-2: `AdmitMemberHandler` only records decisions).

### P-2: where the "who may post" rule is built

- ☐ A: a separate small step before the Forum.
- ☐ B: wait for the full S3-2 package.
- ☑ **C: inside S3-1d.** **[PA] Principal, 2026-11-21: "P-2: Option C"**; awaiting formal D-number (PBDIGIT-400).
  - **Scope of the decision:** *where* the already-established rule is built. The rule itself (D-161, D-168) is unchanged: a member in good standing posts; suspended or lapsed members read only; organisation-specific posting rules are later scope (S3-2).
  - K-7 is answered with T-1 and AuthorityCheck on one `governanceClosedThrough` (GQ-2, GQ-3).

**In practice (IR-11):** release 1 cannot record an organisation's own posting rule, so posting follows the default (members in good standing).

*Separate from P-2, and not a consequence of it:* a forum with no covering moderator is read-only (**D-150**). That **each** ward forum needs **its own** moderator holds only if the ARB accepts direct-only coverage (**ARB-1 (3), still a proposal**).

### P-3a: approve the I-4 plan (sign-in → member)

The plan exists (`docs/plans/20261118-2036-…`, PROPOSED); I-3 was accepted (D-327).
- ☑ **Yes** · ☐ **With changes:** ________ · ☐ **No.** **[PA] Principal, 2026-11-21: "P-3a: Option 1"**; awaiting formal D-number (PBDIGIT-400).
  - **Boundaries:** the plan is approved **for development and test only**. I-4 reads an already-established account-to-membership link; it never creates one; no e-mail matching; the claim-code process is respected.
  - **Production stays under D-244.**
  - **Approving the plan is not the go to implement:** a separate explicit authorisation is needed.

### P-3b: prepare the S3-1d plan

Waits for the ARB to accept ARB-1 (corrected here) and for P-2.
- ☐ **Yes, after ARB-1** · ☐ **Not now.**

### P-6: placement rules (gate on the S4 plan)

| Item | State |
|---|---|
| **C-2 (Revision 1.3's open contradiction: "MBR-044 limited by D-172 accepted?", :140, :1106, :1188)** | ☑ **[PA] confirmed:** the admission names the unit; the admitting body places only where its designation includes placement (D-172). **Optional:** ☐ offer a designation template "the admitting body also places" ([PRO], Revision 1.3 :496) · ☐ do not offer it |
| **G-3:** keep the applicant's selected unit while placement is undetermined | ☑ **[PA] in substance:** the selected working unit is carried to the admission. **Formally needs Q-207 (P-12)** |
| **A-4:** who owns a transfer request | ☐ Organisation [PRO] · ☐ Membership |
| **A-8:** future-dated transfers | ☐ held request [PRO] · ☐ same-date only |
| **Closure fallback** (where members of a closed ward belong afterwards) | the tactical model's invariant **C-2 of §51.4** (:1429; a different "C-2", corrected R3-11): no effective belonging in the closed unit; nearest active higher unit (working decisions D-17, D-18, D-19; derived "as at", D-13); "awaiting placement" flag (D-121, accepted). ☐ confirm for release 1 · ☐ the root unit instead. **Gates S4 only if P-7 = yes.** |

### P-7: is closing a unit in F1?

The "deferrable" label comes from the **PROPOSED blueprint** (`docs/publicdigit/proposals/…:631`), not from the accepted release-1 blueprint (R3-13).
- ☐ **Yes** (then ARB-1 (5), ARB-4, P-9 and the closure fallback are needed before the S4 plan) · ☑ **No.** **[PA] Principal, 2026-11-21: "P-7: Option 1"**; awaiting formal D-number (PBDIGIT-400).
  - **Consequence:** the first Forum release creates and uses wards but **never closes one**. ARB-1 (5), ARB-4, the archived-forum mechanics (P-9) and the closure fallback leave F1 and become **later-release scope**. F1 criterion 8 does not apply.
  - **Kept for later, not reversed:** no back-dated closing; a separate authorised closing act; an archive readable by members on the closing day; a closed committee records no decisions; Organisation–Governance coordination (P-8, P-9, P-11 [PA]). Their open details (P-11 (4)–(5), R5-1 … R5-4, R5-19) stay open.

### P-8: reopening a closed unit: ☑ **[PA] never reinstated; a new unit and a new forum; the old forum stays archived forever.** Replaces working decision D-14.

### P-9: who reads an archived forum: ☑ **[PA] only those who belonged to the ward on the day it closed.** Needs ARB-4.

### P-10: is "moving a unit under a different parent unit" (re-parenting) in release 1?

- ☐ **Not in release 1** · ☐ **In release 1** (its own event; never End + Establish).

### P-11: closing a unit and its committee: ☑ **[PA] answered 2026-11-21**

1. **Back-dating:** ☑ **[PA] no.** A closing takes effect today, at the moment the closing act is performed; never in the past.
2. **Decisions after the end:** ☑ **[PA] a closed committee records no decisions** (no resolutions, offices or terms).
3. **Trigger:** ☑ **[PA] the decision alone is not enough; a person must perform the closing act ("click the closing button").**
   - *Note:* a committee covering several units (joint committee) never ends automatically; the closing decision must say what happens to it (D-296).
4. **Still open:** **who may perform the closing act?**
   - ☐ the registrar of the body that decided the closing;
   - ☐ another authorised person named by that body: ________.
   - *An administrator role alone is not enough (D-167).*
5. **Still open:** **may a closing be scheduled for a future date?** Your answer said "today or now".
   - ☐ **No:** only today;
   - ☐ **Yes:** a future date set in the closing act.

### P-12 (new, R3-12): Q-207

**Plain question:** your rule D-207 says applications create no new link from Membership to Organisation. Does that apply only to the applicant clarification it was written for, or to every new link? Your answer on G-3 (carrying the selected unit to the admission) needs this.
- ☐ **Only to the applicant clarification:** G-3 may carry the selected unit (inside the accepted admission message, D-210 §6).
- ☐ **To every new link:** the selected unit must travel only inside the admission act itself.

### P-13 (new, from your answers): existing committees and office holders

Your customers "already have geographical committees".
- ☐ **Import them with evidence**: committees, offices (including moderators) and terms are recorded from the organisation's evidence, challengeable (as D-148 does for the founding registrar).
- ☐ **Create them fresh** in PublicDigit by their own decisions after onboarding.

### P-5: moderation records

- ☐ F1 records the accepted minimum (reason, actor, basis, time).
- **FOR-06** (a challenge is recorded and waits): ☐ in F1 · ☐ not in F1. **Where it is recorded:** ARB question X-4.
- ☐ Clarify Q-BR5 before S5.

### P-4: counsel (commission now; blocks launch, not development)

1. Special-category status of party membership and posts; legal basis.
2. Who may see member lists, placement and posts.
3. Retention.
4. The lawful basis for importing a register.
5. Hiding or removing unlawful content: in archived forums; in forums without a moderator; operator legal-notice takedowns. Who decides, with what record.
6. Erasure requests vs "history never deleted".
7. **(updated by P-9)** Is limiting an archived forum to those who belonged on the closing day lawful and sufficient?

---

## Part 3: the sequence

| # | Step | Gate | Owner |
|---|---|---|---|
| 1 | S3-1c: F-01 correction; **a further re-review is authorised (D-339, uncommitted)**; acceptance; commit | — | Session A; you |
| 2 | ARB-1 (corrected), ARB-2, **ARB-4** (only if P-7 = yes) | an independent review of revision 4 | ARB |
| 3 | P-2, P-3a; P-3b after ARB-1; P-11 (4)–(5) (P-11 (1)–(3) answered) | — | you |
| 4 | P-1 open lines, **P-12, P-13** | before the membership-entry plan | you |
| 5 | P-6 (A-4, A-8, closure fallback), P-7, P-10 | before the S4 plan | you |
| 6 | **S3-1d** plan → implementation | S3-1c accepted; ARB-1; P-2 | — |
| 7 | **S3-1e** (Membership asks Governance "may act"; critical path) | S3-1d accepted | — |
| 8 | **I-4** implementation | P-3a; your go | — |
| 9 | **membership entry: import first**, then application | P-1, P-12, P-13; S3-1e; I-4 for linking accounts | — |
| 10 | **S4**: ARB-3 guard first (RED); root unit from S4 and the **D-336** pre-registration refusal (restored); units created by the authorised body; placement (import, admission); K-4; ARB-2 events; **ARB-1 (5) closing path and ARB-4 if P-7 = yes** | ARB-2; P-6, P-7, P-10; S3-1d | — |
| 11 | **S5 Forum** | I-4; membership entry; S4 accepted; RK-4 before F1 item 7's RED; P-5; **X-4 (ARB)**; P-9 / ARB-4 if P-7 = yes | — |
| ∥ | Reference Geography prerequisites | off the Forum path (D-147) | — |

**Slice steps with first RED tests** (an order; **not a plan, not authorised**):

| Slice | Steps |
|---|---|
| **S3-1d** | 1. T1-5 boundary refusal and GQ-1. 2. `ForumRef` input parsing and the active-unit check (ARB-1 (2)). 3. T1-3, T1-4, T1-6, T1-7(r1). 4. GQ-3; GQ-2 and K-7 if P-2 = C. *(T1-U tests belong to S4's closing path, not S3-1d: only the root unit exists before S4.)* |
| **S3-1e** | contract test against D-238; `Undetermined` waits |
| **I-4** | the plan's order: **task 1 `ActingRefTest` first**; `IdentityBindingsAdapterTest` is task 5; design decisions DD-1 … DD-9 (R3-15) |
| **Import** | 1. refused without the attester's authority. 2. duplicates per P-1. 3. term rule per P-1. 4. the unit from the register, refused if that unit does not exist. 5. account linking by claims only |
| **Application** | 1. a submitted application creates no membership or belonging (D-2, D-207). 2. the selected unit is kept and named in the admission. 3. no designated body → waits (D-149) |

---

## Part 4: process statement

- **Committed:** revision 4 of this file only.
- **Session A's files:** untouched, including the decision record, which is why your answers are recorded here as [PA] and not yet as D-numbers.
- **The two independent-review files** stay uncommitted as saved.
- **Not changed:** the blueprint, plans, guides, session logs, backlog, status files.
- **No developer guide or administrator instructions:** no code or deployable change. **No story marked done.**
- **QA-11:** same author as revisions 1 … 3. **An independent review of revision 4 is required before the ARB signs.**

---

## Part 5: carried forward and F1

**Do not drop next round:**
- the closing path (ARB-1 (5)(d), P-11);
- ARB-4 / P-9;
- RK-4 timing;
- X-4 as an ARB question;
- Q-207 (P-12);
- P-13;
- D-160 gates;
- S3-1e;
- D-336 in S4;
- BC-2 (import needs a new use case);
- entering every [PA] into the decision record once Session A has committed it.

**F1 acceptance criteria** (development and test, on a routed organisation database; proposed):
1. an imported or admitted member (P-1 [PA]), signed in and bound (I-4), is in force;
2. they belong to Ward 4 under District 2, as K-4 answers at τ. Ward 4 comes from the register (import) or is named in the admission (P-6 [PA]). **[U]** how a competent placing or admitting body exists in release 1 (D-148, D-149, D-167, D-172);
3. a competent committee has appointed a moderator for the Ward 4 forum (direct coverage). **[U]** how that committee exists in release 1 (P-13);
4. they read Ward 4, District 2 and the root forum, and not Ward 5's (D-152);
5. they post in Ward 4. A suspended member's post is refused and leaves nothing; **a suspended or lapsed member can still read** (D-161);
6. the moderator hides a post with a reason. An administrator without a tenure cannot. **A moderator of the District 2 forum cannot moderate in the Ward 4 forum** (T1-7(r1));
7. **first end-to-end test** (RK-4 before its RED):
   - Organisation cannot answer for τ → reading and posting are denied;
   - **T-1 `Refused` or K-7 refused → posting is denied, reading is unaffected** (blueprint :123);
   - **AuthorityCheck `Unknown` → moderation is refused**;
8. **only if P-7 = yes:** a closing resolution alone closes nothing. When an authorised person performs the closing act (dated today), Ward 4's committee ends in the same step (ARB-1 (5)(d′)) and can record no further decisions (P-11 [PA]). Its forum is archived. Only those who belonged on the closing day can read it (P-9 [PA], ARB-4). Moderation there is refused (subject to P-4 question 5). A reopened ward is a new unit with a new forum (P-8 [PA]);
9. all architecture guards pass, including ARCH-01 and ARCH-02 (PBDIGIT-398); **one end-to-end test proves every criterion in F1's scope**;
10. guides and evidence exist; an independent review and your acceptance close it. **F1 is not production;**
11. a ward forum with no direct moderator, while only the district has one, is read-only (D-150);
12. **only if P-5 puts FOR-06 in F1:** a challenge to a moderation act is recorded and the act stands (D-167, D-71).
