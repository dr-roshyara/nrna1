> **Record note (the launching session, 2026-11-21).**
> - The reviewer, a fresh Claude subagent with no access to the authoring conversation, returned this report as a message; it wrote no file.
> - Saved here at the Principal's request ("review revision 5"). **The text below the line is reproduced unchanged.**
> - The launching session spot-checked two findings; both hold:
>   - **R5-6:** `Resolution::record` refuses an organ not active on the decision date (`Resolution.php:56-58`);
>   - **R5-7:** D-148 says the registrar records "current committees and office holders from evidence" (record :1002).
> - R5-5's D-215 (1) wording ("K-4 unchanged and gains no parameter") was read earlier in the same session.
> - **Not committed.**

---

# Forum resolution package (revision 5): independent review

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Kind** | Read-only independent review of revision 5 of `docs/publicdigit/architecture/reviews/2026-11-20-forum-principal-decision-and-arb-resolution-package.md` (commit `5dd2f0032`; revision 4 = `3300ee1d3`; revision 3 = `e8e10e409`). I reviewed the forms and how they record the Principal's answers. No ARB act exists, and no [PA] has been entered in the decision record. |
| **Reviewer** | Claude (Opus 5.5), started as a fresh subagent. I wrote none of the package revisions and neither earlier review, and I had no access to the authoring conversation. The QA-11 caveat is in §6. |
| **Repository** | branch `election-flow-updated`, HEAD `5dd2f0032`. Session A's uncommitted work is present and I did not touch it. |
| **Tests** | **None run.** Every finding comes from reading code and records, plus read-only `git show`, `diff`, `log` and `status`. |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision · [PA] the Principal's answer as recorded by the package |

**Plain-language key (first use).**
- **The record** is `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`. D-1 … D-24 in it are working decisions and none is ratified (:473) [V].
- **Decisions this review relies on:**
  - **D-12:** a decision's competence is checked on its decision date. Its content must be applicable on its effective date; otherwise it is recorded as inapplicable (:430).
  - **D-14** (working): a unit brought back as the same unit (:480).
  - **D-21** (working): only the Highest Committee makes structural changes (:487).
  - **D-145:** a committee ends with its unit unless the deciding act or the rules say otherwise. Affected committees appear in the closure impact report (:982).
  - **D-148:** at joining, a registrar records the organisation's current committees and office holders from evidence (:1002).
  - **D-154 (1):** when the rules are silent, nobody may decide structural changes until a body is designated at a sitting (:1034).
  - **D-160:** release 1 serves ledger organisations only. New organisations start on the ledger "(no data migration)"; existing ones join after cutover (:1068).
  - **D-167:** no authority is ever assumed (:1124).
  - **D-172:** the admitting body places a member only if its designation includes placement; otherwise the member goes to the top unit (:1143).
  - **D-207:** an application creates no belonging, and there is "no new Membership → Organisation contract" (:1409).
  - **D-210:** M-TDD-01 accepted (:1433).
  - **D-215:** an ARB act. Its point (1) accepts T-2 with "**K-4 unchanged and gains no parameter**" (:1472).
  - **D-276:** Governance owns no unit (:1830).
  - **D-296 / D-301:** a joint committee's fate is set by the constitution or a resolution, otherwise it waits; detaching one needs a resolution part (:1949, :1963).
  - **D-304:** a committee end or office abolition is refused if dated before a fact already recorded (:1975).
- **Uncommitted (Session A):**
  - **D-337:** once a committee's end is recorded, no new office or term (:2168);
  - **D-338:** rule-making competence is the fifth rule type (:2176);
  - **D-339:** the interim `UnitsAsAt` no longer reads Platform's registry inside the Governance decision lock (:2184).
- **τ (tau):** the single "as known at" moment one operation uses for all the facts it combines.

---

## 1. Disagreements and corrections (written first)

No finding reopens an accepted decision. Where the package does so silently, I name the decision.

| # | Revision 5 claims | Evidence | Consequence | Severity |
|---|---|---|---|---|
| **R5-1** | ARB-1 (5)(d′): the closing act "is recorded in one Governance transaction that also … writes Organisation's unit end through the outbox … Each context writes only its own tables". It also says "**No window**". | (i) Governance can write only its own outbox (D-333: events go to *the organisation's outbox in the same transaction as the Governance changes*, :2138). Organisation's unit end is therefore a **separate, later transaction** in S4 [I]. (ii) Organisation can **refuse** a closure: tactical-model invariant **C-1**, "closing a unit with active children is inapplicable unless the same change set moves, ends or re-parents each child" (`…strategic-context-map-and-governance-tactical-model.md:1428`). Organisation also "applies and produces the closure impact report" (:1446) [V, PROPOSED model]. (iii) Once Governance has committed the committee's end, it cannot be undone: there is no automatic correction (D-337 (2)) and later facts are never rewritten (D-304). (iv) Until Organisation applies the end, the unit is still active in `UnitsAsAt`, so `EstablishOrgan` and `AttachUnit` would accept a **new** committee for it (`AttachUnitHandler.php:47`) [V]. (v) A Governance → Organisation message is new published language, but ARB-2's act adds only "Organisation → Deliberation, Communication" (pkg :146) [V]. | The sentence is self-contradictory: one transaction cannot include another context's write without shared persistence. "No window" is true for Governance only. The failure case "the committee has ended but Organisation refuses to end the unit" is not addressed. The "Open for the ARB" sentence names the two orderings but not what the ARB must weigh: **who owns the closing act** (D-276, tactical model :1446: "Governance decides; Organisation applies"), **which side validates first**, **what happens when the second side refuses**, and **the new contract**. | **Blocking** (ARB-1 (5); ARB-2 act text) |
| **R5-2** | "The recorder is the person who performs the closing act; their recording authority is checked … consistent with D-148 ('recording is not deciding')." | After P-11 (3), the closing act **makes the closure take effect**. It is an executive act, not a record of something decided elsewhere. Recording authority is the registrar's authority to record (`RecordingAuthorityPort.php:8-13`). There is no closing act in `RecordingAct` (`RecordingAct.php:8-18`). `OrganRepository` has no "organs of a unit" lookup (`OrganRepository.php:12-15`) [V]. | The **actor** and the **recorder** are conflated. A constitutive act needs act authority (an AuthorityCheck act kind, e.g. `close-unit`, under D-167 and D-291) as well as recording. P-11 (4) ("who may perform the closing act") cannot be answered until the ARB decides who owns the act (R5-1). The new act kind, command and lookup are unstated. | **Blocking** (ARB-1 (5); P-11 (4)) |
| **R5-3** | "D-304 still bites for a fact already recorded with a **future** date (e.g. a term starting next month): the closing act is then refused and reported." | The code refuses more than that. `Position::requireNoLaterTenureFact` refuses when any term starts **on or after** the end day (`!from->isBefore(on)`), or when a term's **recorded end is later** (`Position.php:265-272`). An office **created** after the end day is refused (:241-243). A later attachment is refused (`Organ.php:242-249`) [V]. **Nothing can remove a term that has not started:** `endTenure` refuses an end not after the start (`EmptyTenure`, `Position.php:206-208`), and abolition has the same D-304 check (:224) [V]. | So: **a term starting today** blocks closing today; an already-recorded **resignation effective next month** blocks closing until next month. With back-dating forbidden (P-11 (1)), the closing button can stay blocked for weeks. This is a **business outcome**, now hidden in test T1-U2. The Principal should choose: wait, or commission a way to withdraw a term that has not started (the correction process that D-304 and D-337 (2) defer). | **Blocking for ARB-1 (5) and P-11 if P-7 = Yes** |
| **R5-4** | P-11 (1) [PA]: "a closing takes effect today, at the moment the closing act is performed". ARB-4: "d = the archived forum's end date". | Governance works in whole days with an exclusive end: `isActiveAt` is false on `endedOn` (`Organ.php:150-153`) [V]. Tactical-model invariant C-2: "after closure, no effective belonging is the closed unit" (:1429) [V]. | An end dated today means the unit is inactive for **all of today**: from the start of the day, not "now" [I]. That causes the same-day blocking in R5-3. **In ARB-4, belonging asked on the end date returns nobody.** The day must be the **last day the unit was active** (end − 1), and that must be shown to the Principal as [I]. | **Blocking for ARB-4**; non-blocking for P-11 (state it) |
| **R5-5** | ARB-4: "Add an `asOf` business date to `BelongingWithAncestorsAsAt` … An additive Context Map change to K-4". | **D-215 (1)**, an accepted ARB act: "**K-4 unchanged and gains no parameter**" (record :1472) [V]. The package does not mention D-215. ARB-4 also cites "It keeps no member list (M-TDD-01 §12)", but M-TDD-01 says Deliberation keeps "no member status and no hierarchy" (:211, :259). "No member list" is said of Communication (:24, :193) [V]. | ARB-4 reopens D-215 (1) without naming it. The T-2 precedent points to a **separate Organisation query**, e.g. `BelongedToUnitOn(organisationId, person, unit, lastActiveDay, τ)` → yes / no / refused, never partial [P]. K-4 stays unchanged. It also leaves out the business lines P-9 needs (§3). | **Blocking for ARB-4** |
| **R5-6** | P-11 (2): "Today `RecordResolutionHandler` has no organ-state check … [V by review], so this is **new behaviour**". | `Resolution::record` already refuses when the committee is not active on the **decision date** (`Resolution.php:56-58`) [V]. The R3-7 statement was true of the handler but not of the domain. The package repeated it without verifying. | A closed committee already **cannot decide** after its end, by date. The new part is only the **recording-order** rule, as in D-337: minutes of a sitting **before** the closing, recorded **after** the click, would be refused and lost. The Principal's words ("can not record decisions") support that reading. Show the Principal the consequence: "record the last minutes before you click". The S3-1d slice table (pkg :294) also leaves out this RED test, which pkg :95 assigns to S3-1d. | Non-blocking (correct the claim, add the consequence) |
| **R5-7** | P-13: "☐ Import them with evidence … (as D-148 does for the founding registrar) · ☐ Create them fresh". | **D-148** already decides that "the registrar records the organisation's current **committees and office holders** from evidence … challengeable" (:1002) [V]. The basis kind exists in code: `BasisKind::RegistrarRecord` (`BasisKind.php:12`) [V]. | P-13's option 2 would reopen D-148, unnamed, and "as D-148 does for the founding registrar" understates it. The real open point is **scope**: does release 1 or F1 use the D-148 path for ward committees and moderators, and when? F1 criterion 3's [U] is partly answered by D-148. | **Blocking for P-13** |
| **R5-8** | Part 0: the authorised person "first creates … all existing geographical units". "Fits: yes, provided the authorisation is recorded (D-148 founding evidence, or D-154 (1) designation)." | D-148 covers committees and office holders, **not units**. D-154 (1) covers **deciding** structural changes, after a designation at a sitting, not recording an existing tree. D-21 (working) gives structural changes to the Highest Committee (:487) [V]. | **No decision covers recording an organisation's existing unit tree from evidence.** Part 3 step 10 ("units created by the authorised body") and the import step 4 ("refused if that unit does not exist") rest on it. A form is needed (proposed **P-14**, §5). | **Blocking for the S4 plan** (not for the ARB forms) |
| **R5-9** | P-6 C-2: "☑ **[PA] confirmed:** the admission names the unit; the admitting body places only where its designation includes placement (D-172)". | The Principal said "admission names the unit". C-2 asks whether MBR-044 ("placement on approval", Revision 1.3 :493, :496) is limited by D-172 (:1188) [V]. | The D-172 limitation is attributed to the Principal, but it is an [I]. Read literally, the answer leans towards MBR-044 **unlimited**, which would conflict with accepted D-172 whenever the admitting body cannot place. There is a reading that fits both: offer the **"admitting body also places" designation template**, which P-6 lists only as optional. Ask the question explicitly. | **Blocking for P-6 C-2** |
| **R5-10** | P-6 G-3: "☑ [PA] in substance: the selected working unit is carried to the admission". P-12 option 1: "G-3 may carry the selected unit (inside the accepted admission message, D-210 §6)". | G-3 is "retention of the requested unit **when placement is `Undetermined`**" (Revision 1.3 :1095) [V]. Revision 1.3 :970: "Any **further** Membership → Organisation contract (e.g. **G-3** retaining the requested unit) should be raised for an explicit decision" [V]. | The Principal's answer does not cover the `Undetermined` case, so "in substance" overstates it. P-12 option 1 puts G-3 *inside* D-210 §6, which is the opposite of Revision 1.3, and the two options then look alike. Rewrite them: (1) a further contract is allowed: the selection is kept until a designated body places the member; (2) it is not: without placement competence the member goes to the top unit and the selection survives only as text in the admission act. | **Blocking for P-6 G-3 and P-12** |
| **R5-11** | P-1: "**Cutover:** existing organisations join after gates C-1 … C-10 (D-160). **No choice needed.**" Part 0: "D-160's cutover gates apply to existing organisations". | Gates C-1 … C-10 are the **legacy-store → ledger cutover** (C1/C2 spec :16, :47, :145) [V]. The Principal's customers are new to PublicDigit. Under D-160 they "start on the ledger from joining (**no data migration**)" (:1068) [V]. | The gates probably do not apply [I]. Whether importing a register counts as "data migration" under D-160 is a real question: **a choice may be needed**. "Recorded as the organisation's own **attested** record" is also a package addition, not the Principal's word. Label it [I]. | **Needs correction (P-1)** |
| **R5-12** | P-11 (1) records "takes effect today". P-11 (5) still asks "may a closing be scheduled for a future date?". | Internal inconsistency in the package. Also **D-12** (:430): if a closing resolution names an effective date and the act comes later, its content is "inapplicable … a new decision follows" [V]. | Either (1) says only "never in the past" and (5) stays open, or (5) becomes a confirmation of "today only". Add: "May the closing act be performed on a later day than the date in the resolution, or does the resolution then need renewing (D-12)?" | Non-blocking |
| **R5-13** | P-8 [PA]: never reinstated; the old forum stays archived forever. | The tactical model has a separate row, "**Correct a wrongly recorded closure**" (Organisation; :1447) [V]. D-304 and D-337 (2) defer correction. | With one click, no reinstatement and no correction, a ward **closed by mistake** is lost for good. The Principal should say whether correcting a mistaken closure (not reopening a ward) must be possible. | Non-blocking (add an open line to P-8) |
| **R5-14** | ARB-1 (2): the organisation is "derived from the command's tenant (`PositionKindInput.php:34-37`) and **checked** against the organ (`Position.php:49-50`)". The `UnitsAsAt` read is "outside the decision lock (D-339)". | For a forum moderator, `PositionKind::forumModerator` sets **no `unitScope`** (`PositionKind.php:32-35`), so the :49-50 check is never reached. `toDomain` ignores the tenant for that kind (`PositionKindInput.php:36`) [V]. D-339 removes only the *registry* read (record :2184). The general "no I/O inside `$work`" rule is the uncommitted docblock at `GovernanceUnitOfWork.php:29-31` [V]. Today's `AttachUnit` and `EstablishOrgan` read `UnitsAsAt` **inside** the lock (`AttachUnitHandler.php:47`, run in `RecordingPipeline.php:53-59`) [V]. | Isolation for `ForumRef` is **new work**, which the active-unit check can supply. The D-339 citation is overstated. Reading outside the lock departs from the existing pattern, and S4 must settle it for all three handlers. | Non-blocking |
| **R5-15** | ARB-2 (2): "`basisRef`: the Governance resolution that established or closed the unit (ARB-1 (5)(d))". | The root unit is active from registration with no resolution (D-276, :1830). Imported units (Part 0, R5-8) have none either. Under (d′) the end's basis is the **closing act**. | `basisRef` must be typed and may be absent. Its use by consumers should be justified, the same test that removed `treeVersion`. The reference to (d) is stale. | Non-blocking |
| **R5-16** | ARB-2 (7): the archived state is Deliberation's own fact, and acts on an archived forum are refused from it. | M-TDD-01 §8, accepted by D-210: posting = read ∧ K-7 ∧ "forum open" (T-1 only). Reading follows `BelongingWithAncestorsAsAt` (:199-211) [V]. | "Not archived" is a **new posting condition**, and ARB-4 **replaces the read rule** for archived forums. Both amend an accepted text. The ARB act should name them as amendments to M-TDD-01 §8. | Non-blocking |
| **R5-17** | Header and Part 4. | Date row "revision 4" (:5). Author row "author of revisions 1 … 3" and "independent review of revision 4 required" (:9; also :278, :309). Part 4 "Committed: revision 4" (:304). Superseded (d) still cited (:94, :127, :132, :316). Candidate (c) still "[PD] P-11" (:92). "The back-dating question is still asked" (:105), although it has been answered. **A blank line at :40 splits the Part 0 table**, so the three P-11 rows (:41-43) do not render as table rows [V]. | Misleading for signatories. These are editorial fixes. | Non-blocking |
| **R5-18** | Line references `Organ.php:217-226`, `:189-192`, `:242-249`. | These are **working-tree** lines, after Session A's uncommitted D-337 edit (+14 lines). At HEAD, `unitEnded` is at :203 (`git show HEAD:…Organ.php`) [V]. | Say "working tree". | Non-blocking |
| **R5-19** | (d′): "records `Organ::unitEnded` for each attached organ … unless the resolution disposes of the committee otherwise (D-145)". "Closing a unit is decided by the designated body (D-154 (1))." | D-145 also requires "pending matters pass to a named successor committee, otherwise lapse" and the **closure impact report**. D-301 requires the joint-committee disposition to be a resolution part whose competence satisfies D-300. D-154 (1) applies only when the rules are silent [V]. | The closing body may not be competent for a joint committee. The successor or lapse of pending matters and the impact report have no home in (d′). Say "the body the rules or a designation make competent". | Non-blocking |

---

## 2. R3-1 … R3-16 and the revision-3 review's §3: are they applied?

| Item | Applied? | Evidence and remaining gap |
|---|---|---|
| **R3-1** (existing `Organ::unitEnded`, joint organs) | **Fully** | pkg :56-57. No production caller; only `OrganTest.php:168-213` calls it [V]. Line numbers are working-tree ones (R5-18). |
| **R3-2** (D-304 makes late recording fail) | **Mostly** | Back-dating is excluded by P-11 (1), and (d′) records at the act. The D-304 note is incomplete (R5-3), and "no window" holds for Governance only (R5-1). |
| **R3-3** (no recorder) | **Partly** | A recorder is named, but the actor and recorder are conflated, and there is no act kind or command (R5-2). |
| **R3-4** (missing "with the deciding act" candidate) | **Fully, then superseded** | (d) added; (d′) after P-11 (3). Its cross-context mechanics are R5-1. |
| **R3-5** (safety net contradicts (6)(a)) | **Fully** | pkg :96. |
| **R3-6** (no Organisation source at τ for FOR-U1) | **Fully, as an explicit exception** | ARB-2 (7) makes the archived state Deliberation's own, event-set fact. That is an exception to "never on another context's event projection" and an amendment to M-TDD-01 §8 (R5-16). |
| **R3-7** (T1-U4) | **Partly** | T1-U4 removed (:94). The resolution refusal comes back via P-11 (2) with a false code premise (R5-6). |
| **R3-8** (V-1 wording) | **Fully** | pkg :79-80. |
| **R3-9** (active-unit check dropped) | **Fully** | pkg :75. Notes in R5-14. |
| **R3-10** (`ForumRef` input-only) | **Mostly** | pkg :71-74. The "checked at `Position.php:49-50`" claim is false for moderators (R5-14). |
| **R3-11** (C-2 labels) | **Labels: fully. Substance: partly** | Labels corrected (:210, :214). The C-2 row now carries an interpretation as [PA] (R5-9). |
| **R3-12** (Q-207 form) | **Partly** | P-12 added (:243-247). The options are misdescribed (R5-10). |
| **R3-13** (PROPOSED blueprint) | **Fully** | pkg :218. |
| **R3-14** (`recordedAt` citation) | **Fully** | pkg :129. |
| **R3-15** (I-4 order) | **Fully** | pkg :296. Plan :40-56 shows DD-1 … DD-9, task 1 `ActingRefTest`, task 5 `IdentityBindingsAdapterTest` [V]. |
| **R3-16** (blueprint line) | **Fully** | pkg :337 cites :123 (blueprint :123 is the posting and reading effect) [V]. |
| §3.3 `treeVersion`, D-22 label, K-2 addition plus quarantine, `eventId` dedupe, D-333, "schema leaves room" | **Fully** | pkg :122-140. "Leaves room" is gone [V grep]. |
| §3.4 X-4 as an ARB question | **Fully** | pkg :170. |
| §3.5 P-8 correction note, P-9 note, P-10 gloss, P-11 plain wording and joint note | **Mostly** | All present. The P-8 "correction" concern returns as R5-13. |
| §3.6 F1 criteria 2, 6, 7, 9 | **Fully** | pkg :330, :334, :336-338, :340. |
| §3.7 sequence (T1-U out of S3-1d, S5 gates, P-9 not gating S4, D-336, D-339 re-review, PBDIGIT-395 pointer) | **Fully** | pkg :277, :286-287, :294, :78, :83. |

---

## 3. Fidelity of the [PA] answers

| Principal's words | Package records | Faithful? | Hidden or understated conflict |
|---|---|---|---|
| Customers "already have members and geographical committees" | P-1: staged (import first, then application) | **Yes** | D-160 misapplied (R5-11). The committees half is already decided by D-148 (R5-7). |
| "geographical units have different names" | Units belong to each organisation, with its own names | **Yes** | — |
| "authorized person/committee/administrator first creates … all existing geographical units" | Units created first by a person or body the organisation authorised. [I] the same person attests the register | **Yes**, and the [I] is labelled | No decision covers recording an existing unit tree (R5-8). Neither D-148 nor D-154 (1) fits. "An administrator role alone grants nothing" is correctly the package's own (D-167) remark. |
| "the import list contains where the member belong to" | Units come from the register, "recorded as the organisation's own **attested** record" | **Mostly** | "Attested" is an unlabelled [I] (R5-11). |
| New member "has to select the working unit … may differ from his real address"; "admission names the unit" | C-2 "[PA] confirmed … only where its designation includes placement (D-172)"; G-3 "[PA] in substance" | **No: stronger than the words** | The D-172 limb is the package's [I] (R5-9). G-3's `Undetermined` case was not answered (R5-10). Address ≠ unit matches D-79 and D-80 [V]. |
| "a closed ward can be opened but we should create a new one and old is archived for always" | P-8: never reinstated; new unit, new forum; replaces D-14 | **Yes** | D-14 is a working decision, so the Principal may replace it. Enter it as a new D-number that supersedes D-14 and answers the record's [OQ] on restored-unit identity (:221). Correction of a mistaken closure is unasked (R5-13). |
| "only the members who belong to the closed ward can read"; "those who belonged on the day it closed" | P-9 as stated | **Yes**, word for word | **Hidden:** D-215 (1) (R5-5) and the "day it closed" day boundary (R5-4). **Unlabelled interpretation gaps:** does "belonged" include people who later left or were expelled? Lapsed or suspended members on that day? Members of units below the ward (D-152)? Workers or guests (D-207)? These are open lines, not [PA]. |
| "Can a closing date ever be in the past? no it can be today or now." | P-11 (1): takes effect today, never back-dated | **Words: yes. "Takes effect today, at the moment …" goes further** | It is consistent with D-304, because it removes back-dating refusals. But it conflicts internally with P-11 (5) (R5-12). The day model makes "today" mean the start of today (R5-4). |
| "A closed committee can not record decisions." | P-11 (2): no resolutions, offices or terms after the end is recorded; "extends D-337" | **Faithful to the words**, and the extension is correctly labelled a new business rule | D-337 (2) covers offices and terms only, so the extension to resolutions is real. But the package wrongly says nothing checks resolutions today (R5-6). The consequence for late minutes is not shown. |
| "closing decision alone is not enough someone must click on the closing button" | P-11 (3): closing takes effect only through a separate act by a person | **Yes** | "Consistent with D-148 (recording is not deciding)" is an [I] and arguably wrong: the click is constitutive (R5-2). |

---

## 4. New issues introduced by revisions 4–5

- **ARB-1 (5)(d′).** R5-1, R5-2, R5-3 and R5-19. D-339 itself is not breached, provided that:
  - the unit-active read stays outside the lock;
  - the "organs of a unit" lookup is Governance-local (a new port method);
  - the outbox is Governance's own.

  **Context ownership is the real issue.** D-276 says Governance owns no unit, and the PROPOSED tactical model makes "Organisation applies" the closing step. The package moves the applying act into Governance without arguing for it. The "open for the ARB" alternative should be restated as:
  - **(α) Organisation owns the closing act** (S4). It cites the Governance resolution as its basis and is gated by AuthorityCheck `close-unit`. Governance then records the D-145 consequence from a published closing fact that carries the actor and the resolution. This brings back R3-3, unless the recorder is defined for rule-effect records.
  - **(β) Governance owns the act.** Organisation's closure conditions (C-1 children, C-2 fallback, impact report) are checked first, outside the lock, and the ARB defines what happens when Organisation then refuses. Under D-337, Governance cannot undo the committee's end.

  Each option needs a named new published contract [P].
- **The D-304 note.** The package is correct that a future-dated fact refuses the act. It is incomplete (same-day term starts, recorded future term ends, later offices) and hides that **nothing can remove a term that has not started** (R5-3). This is a Principal question, not only a test.
- **ARB-1 (6)(a) without the safety net** is coherent with the blueprint's T-1 rules: validity is "Governance alone; its organ has not ended" (blueprint :117) [V]. Remaining notes:
  - an office of another committee that moderates an archived forum lives on with nothing to moderate;
  - `StartTenure` in such an office is not checked against the unit (the active-unit check is only at `CreatePosition`);
  - between Organisation's end and Deliberation applying `UnitEnded`, K-4 already denies reading (C-2), so the gap fails closed [I].
- **ARB-2 (7)** is coherent, as an explicit, labelled amendment of M-TDD-01 §8 (R5-16).
- **The ARB-2 schema:**
  - dropping `treeVersion` and `parentUnitRef` is right (M-TDD-01 :211);
  - `effectiveFrom` / `effectiveTo` are restored correctly;
  - `basisRef` needs typing (R5-15);
  - the integrity error after `ended` and the quarantine are correctly labelled a K-2 addition, but say **who clears a quarantined stream** and by what act. Today there is no process [I].
- **ARB-4** is needed only if P-7 = Yes, and is then necessary. It is coherent with "Deliberation keeps no member status" only as a **query** answered per person at τ, not a stored list. It conflicts with D-215 (1) as drafted, and it has the day-boundary error (R5-4, R5-5). Alternatives:
  - **(i)** a separate Organisation query [P, preferred];
  - **(ii)** a frozen reader list taken when the forum is archived. This breaks "no context copies another's truth" (M-TDD-01 :259);
  - **(iii)** the archived forum is readable by nobody except under P-4. This contradicts P-9.
- **P-12:** see R5-10.
- **P-13:** see R5-7.
- **P-11 open lines:**
  - (4) depends on R5-1 and R5-2, and its option "the registrar of the body that decided the closing" assumes Governance ownership;
  - (5) conflicts with (1) (R5-12).
- **Part 3:**
  - step 3 lists P-11 (4) beside the ARB, but it must follow the ARB-1 (5) ownership choice;
  - step 9 gates the import on P-12, but P-12 concerns applications only;
  - step 10 relies on the uncovered unit-tree recording (R5-8);
  - the S3-1d slice table leaves out the P-11 (2) RED test (R5-6);
  - **recommendation:** ask P-7 first. If the answer is No, ARB-1 (5), ARB-4, P-9's mechanics, P-11 (4)–(5) and R5-1 … R5-4 all leave F1.
- **Part 5:**
  - criterion 8 ("ends in the same step") holds for Governance only; the archive follows asynchronously (R5-1);
  - criterion 3's [U] is partly answered by D-148 (R5-7);
  - criterion 2's [U] for imported placement depends on P-14 (R5-8);
  - criterion 8 has no D-304 refusal case.

---

## 5. Readiness per form

| Form | Readiness | Reason |
|---|---|---|
| **ARB-1** | **Needs correction** | (5): R5-1, R5-2, R5-3, R5-19. (2): R5-14 (non-blocking). (1), (3), (4), (6) and (7) could be signed separately from (5). |
| **ARB-2** | **(1)–(3) and (5)–(7) ready, subject to R5-15 and R5-16; (4) and the act text wait for ARB-1 (5)** | The Context Map line lacks the Governance → Organisation contract (R5-1). |
| **ARB-3** | **Ready** (no act needed) | Unchanged. |
| **ARB-4** | **Needs correction** | D-215 (1) conflict and day boundary (R5-4, R5-5). |
| **P-1** | **Needs correction; the open lines are answerable** | D-160 (R5-11). |
| **P-2** | **Ready** | — |
| **P-3a** | **Ready** | — |
| **P-3b** | **Ready if the ARB signs ARB-1 without (5)**; otherwise not answerable yet | S3-1d does not need (5). |
| **P-4** | **Ready to commission** | Add to Q7: former members who later left or were expelled. |
| **P-5** | **Ready** (at the S5 plan) | — |
| **P-6** | **Needs correction** | C-2 (R5-9), G-3 (R5-10). A-4, A-8 and the closure fallback are ready. |
| **P-7** | **Ready. Answer it first** | It decides whether most of the open work is needed for F1. |
| **P-8** | **Answered; add one line** | Correcting a mistaken closure (R5-13). |
| **P-9** | **Answered; needs its open lines** | Which day; who counts as having belonged (§3). |
| **P-10** | **Ready** | — |
| **P-11** | **(1)–(3) answered, with fidelity notes; (4) not answerable yet; (5) needs rewording; a D-304 question must be added** | R5-2, R5-3, R5-12. |
| **P-12** | **Needs correction** | R5-10. |
| **P-13** | **Needs correction** | Reframe around D-148 (R5-7). |
| **P-14** *(proposed new)* | **To be added** | "Are an organisation's existing units recorded from evidence by its founding registrar, as D-148 does for committees, or created by a designated body's decision (D-154 (1))?" (R5-8). |

---

## 6. Process

- **Commits:**
  - `3300ee1d3` and `5dd2f0032` each change **only the package file**: `git show --stat`, 1 file each, +245/−303 and +29/−19 [V];
  - the package is unchanged since `5dd2f0032` (`git diff --quiet HEAD`) [V];
  - the range `e8e10e409..5dd2f0032` also contains `bc97e04df` and `6902be2ba` (the rule catalogue and the PBDIGIT-395 note), which are separate commits [V].
- **Other files:**
  - The uncommitted change to the rule-catalogue proposal matches Session A's log of 2026-11-21 ("Recorded in the catalogue proposal as a design requirement") [V].
  - Both independent-review files are untracked, as the package says [V].
  - `.claude/sessions/2026-11-21.md` is **Session A's** log, last written at 12:00:32, before revision 4 (12:20). It does not mention the package [V]. **The author wrote no session log for revisions 4–5.** That is an End-of-Commission gap, explained by Session A's open files [R], not a defect of the forms.
  - I found no other file changed by the author [I].
- **The [PA] answers** are not yet in the decision record, which still ends at "Next free: D-340" (:2188, uncommitted) [V]. The carry-forward "enter every [PA]" (pkg :326) is correct and must not be dropped.
- **QA-11** is the roadmap item requiring independent review of self-authored work.
  - I am the same model family as the author (Claude Opus 5.5), in a fresh context.
  - **Mitigation:** every load-bearing claim was re-checked in code or records this session. Several of the package's verified or "[V by review]" claims are false or incomplete: R5-3, R5-5, R5-6, R5-14, and the D-148 scope in R5-7.
  - **Not a substitute:** a human or a different model family should review ARB-1 (5) and ARB-4 before the ARB signs them.

---

## Verdict

**Revision 5 needs the corrections in §1 before the forms are signed.** The blocking items are R5-1, R5-2, R5-3 (if P-7 = Yes), R5-4 and R5-5 (ARB-4), R5-7, R5-9, R5-10 and R5-11. R5-8 must be answered before the S4 plan.

In plain words:
- **What is good:** the package records most of your answers accurately, and it fixed nearly everything the last review found. You can sign P-2, P-3a, P-4, P-5, P-7 and P-10 now. **Please answer P-7 first** ("is closing a unit part of the first Forum milestone?"). If the answer is No, most of the difficult points below drop out of the milestone.
- **Closing a ward does not yet work as described:**
  - the committee's end and the ward's end live in two departments, and the package writes them as if they were one step;
  - if the ward cannot be closed (for example, because it still has sub-units), the committee would already be gone, with no way back;
  - the "closing button" is an act that needs its own authority, not only a registrar;
  - if a term of office was already recorded to start today or later, the button is refused, and nothing in the system can remove that term. You should decide what happens then.
- **Several of your answers were recorded slightly more strongly than you said them:**
  - "admission names the unit" was turned into "only if the admitting body may place". Please say whether that limit applies, or whether every admitting body should also place;
  - keeping the applicant's chosen unit while nobody may place them is a separate question, and the Q-207 form describes it wrongly;
  - "who belonged on the day it closed" needs two clarifications: the last day the ward existed, and whether people who later left still read.
- **Two forms ask you things you already decided or have not yet been asked:**
  - P-13 asks whether to import existing committees, but your decision D-148 already says the registrar records them from evidence;
  - nobody has yet asked you who records the existing ward structure itself (proposed P-14).
- **One ARB form conflicts with an accepted ARB act:** ARB-4 would change the "who belongs where" question, which the accepted act D-215 says must not gain a parameter. A separate question would do the same job without changing it.

**Traceability:**
- **Decisions:** D-12, D-14, D-21, D-22, D-53, D-79, D-80, D-114, D-145, D-148, D-150, D-152, D-154, D-160, D-167, D-172, D-207/Q-207, D-209, D-210, D-215, D-276, D-291, D-295, D-296, D-300, D-301, D-304, D-333, D-336, D-337/D-338/D-339 (uncommitted).
- **Code:** `Organ.php` (working tree :117-122, :150-153, :189-249), `Position.php` (:44-58, :199-272), `PositionKind.php` (:13-35), `PositionKindInput.php` (:29-39), `Resolution.php` (:44-69), `RecordResolutionHandler.php`, `AttachUnitHandler.php` (:36-50), `DetachUnitHandler.php`, `OrganEndEffect.php`, `RecordingPipeline.php` (:33-73), `RecordingAct.php`, `RecordingAuthorityPort.php`, `OrganRepository.php`, `GovernanceUnitOfWork.php` (uncommitted), `UnitsAsAt.php`, `BasisKind.php`, `Violation.php:18`, `GovernanceRecordDecoder.php:150-156`, `OrganTest.php:168-213`.
- **Documents:**
  - the record :221, :430, :473, :480-488, :604, :694, :700, :982, :1002, :1010, :1034, :1068, :1124, :1143, :1409, :1472, :1830, :1949-1975, :2138, :2160-2188;
  - M-TDD-01 :24, :55-61, :141-160, :193-211, :259;
  - blueprint :70-123, :278;
  - tactical model :1425-1450;
  - Revision 1.3 :140, :493-496, :965-970, :1094-1095, :1106, :1188;
  - C1/C2 spec :16, :47, :145;
  - S3-1 plan :33;
  - I-4 plan :40-56;
  - review of revision 3 (whole);
  - `.claude/sessions/2026-11-21.md`.
