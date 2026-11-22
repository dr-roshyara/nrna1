> **Record note (the launching session, 2026-11-20).**
> - The reviewer, a fresh Claude subagent with no access to the authoring conversation, returned this report as a message; it wrote no file.
> - The launching session saved it here at the Principal's request ("use a fresh subagent to review"). **The text below the line is reproduced unchanged.**
> - The launching session spot-checked IR-1 (thin slice :167; forum design :124), IR-2 (only `EstablishOrganHandler` and `AttachUnitHandler` reference `UnitsAsAt`) and IR-4 (record :480, D-14): all three hold as reported.
> - **Not committed** (the review's own §9).

---

# Forum resolution package (revision 2): independent review

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | Read-only independent review of the resolution package `docs/publicdigit/architecture/reviews/2026-11-20-forum-principal-decision-and-arb-resolution-package.md`, revision 2 (commit `c93d62ee3`; revision 1 is `85968eeec`) |
| **What is reviewed** | **The forms only. The answers are not reviewed.** No Principal or ARB answer to ARB-1 … ARB-3 or P-1 … P-6 was supplied in this session, and none is in the decision record: the working tree ends at D-337, "Next free: D-338" (record :2170) [V]. Question (c) of the commission ("are the answers consistent?") therefore cannot be answered yet. §1 and §3–§8 list what the answers will have to be consistent with. |
| **Reviewer** | Claude (Opus 5.5), started as a fresh subagent. I did not write any document in this chain and had no access to the conversation that produced it. **Same model family as the author**, so the QA-11 caveat applies (§9). |
| **Repository** | branch `election-flow-updated`, HEAD `74082f127`. Session A's uncommitted work is present and was not touched. |
| **Tests** | **No test suite was run.** Everything here comes from reading code and records, plus `git log` / `git show` / `git diff` / `git status` (read-only). |
| **Labels** | [V] verified this session (path:line) · [R] reported by a record · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision |

**Plain-language key (first use).**
- **D-nnn** is an accepted decision in the decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` ("the record"). **D-1 … D-24** are earlier *working* decisions in the same file (§9 status: "Working decisions only; none is ratified", :472) [V].
- **The decisions this review leans on:**
  - **D-145:** a committee ends with its unit when nothing else is said.
  - **D-150:** a forum without a covering moderator is read-only.
  - **D-152:** a unit's forum is for members of that unit or any unit below it.
  - **D-157:** the Governance thin slice (accepted).
  - **D-158:** the newsletter and forum design (accepted).
  - **D-167:** PublicDigit never assigns authority by default.
  - **D-210 §4:** contract direction rules, e.g. "Governance never reads the map".
  - **D-216:** the ARB act accepting T-1, plus its gates **T1-1 … T1-7** and **GQ-1 … GQ-3**.
  - **D-276:** Organisation owns units; until S4, Governance sees only the root unit.
  - **D-280:** the root unit's id is derived from the organisation id.
  - **D-295:** S3-1a accepted, including `PositionKind::forumModerator(string $forumRef)`.
  - **D-333:** events go to an outbox in the same transaction, are delivered at least once, and receivers are idempotent.
  - **D-336:** the pre-registration date refusal is deferred to S4.
  - **D-337:** once a committee's end is recorded, no later office or term may be recorded in it.
- **The questions each department answers:**
  - **T-1:** Governance's "is a moderator covering this forum on day d, as known at τ?"
  - **K-4:** Organisation's "who belongs here, with standing".
  - **K-5:** Governance's "may this person do this act?"
  - **K-7:** "who may post".
  - **K-2:** Membership's C1 event pattern: full state per membership, a sequence number per membership, and "equal sequence with different content = integrity error".
- **τ (tau)** is the single "as known at" moment that one operation uses for every fact it combines.
- **AF-11** is the open question "what identifies a forum". **AF-12** is "how others learn that a unit began or ended".

---

## 1. Disagreements and corrections (written first)

**IR-1 … IR-5 are blocking for the ARB forms.** IR-6 … IR-15 should be fixed before signing. None of them reopens an accepted decision: each one asks the package to conform to a decision that already exists.

| # | The package claims | What the accepted record or the code says | What I did |
|---|---|---|---|
| **IR-1 (blocking)** | ARB-1 (5): when a unit ends, the moderator tenure is "**not** ended, corrected or hidden … Ending it, or the committee (D-145), stays a recorded act". ARB-2 (4): D-145 is "never an automatic reaction to an event … (consistent with D-337 (2))". | **D-145** (record :982): when a unit ends and nothing else is said, "the committee **ends on the unit's end date**: its terms of office … end". D-167 removes only the "Highest Committee stays competent" sentence; "the rest of D-145 stands" (:1124). **D-157** thin slice, scenario 10: "District D2 dissolved; act silent → D-145: its committee and its editor and **moderator offices end**" (`…governance-thin-slice-minimum-package.md:167`), and "a functional office belongs to an organ and ends with it (D-145)" (:113). **D-158** forum design §3.4: "Unit ends → Forum archived … **moderator office ends (D-145)**" (`…newsletter-and-forum-design-minimum-package.md:124`). **D-337 (2)** is about refusing offices recorded *after* a committee's end has been recorded, and it says "**D-145 … unchanged**" (:2168). It does not say a unit's end leaves its committee's tenures running. | Verified that the code applies D-145 only when someone *records* `EndOrgan` or `DetachUnit` (`OrganEndEffect.php:13`, `DetachUnitHandler.php:23`), and that a caller cannot claim it (`EndTenure.php:15`, `ApplicationRefusal.php:19`) [V]. **Nothing in the design says what triggers that recording when Organisation ends a unit.** ARB-1 (5) and ARB-2 (4) must state the trigger. The candidates are: Governance consumes `UnitEnded`; a reconciliation read; or a recorded act by a named body. The last one needs a Principal decision, because D-145 applies "when nothing else is said", not when someone acts. T-1's `NotCovered` can stay as a safety net for moderators who belong to *another* committee. It cannot replace D-145. |
| **IR-2 (blocking)** | ARB-2 (4): "Governance … already refuses acts on inactive units through `UnitsAsAt` (G-I7) [R]." | Only `EstablishOrganHandler` and `AttachUnitHandler` (and `Organ::establish` / `attach`) consult `UnitsAsAt` [V] (grep). `CreatePositionHandler` (:33-56), `StartTenure` and `RecordResolution` do not. The G-I7 invariant (every attachment is to a unit active *on the date it is made*, `Organ.php:14`) is checked only when an attachment is made. | **The premise is false** [V]. After a unit ends, and until someone records the D-145 consequence, Governance will keep accepting positions, tenures and resolutions in that unit's committee. That is exactly the late-recording window D-337 was written to close. IR-1 and IR-2 must be resolved together. |
| **IR-3 (blocking)** | ARB-1 (5): T-1 answers `NotCovered`, and K-5 answers `NotAuthorised`, "for any day d on which the forum's unit is not active (`UnitsAsAt`)"; "beyond `governanceClosedThrough` … `Unknown`". | `UnitsAsAt::asAt(TenantId, Day): ActiveUnits` has **no τ and no Organisation completeness boundary** (`UnitsAsAt.php:19`) [V]. The accepted T-1 is `OfficeCoverageAsAt(…, at d, asKnownAt τ)`, and its validity is decided by "**Governance alone** … The consumer never re-checks" (release-1 blueprint :78, :119) [V]. G-Q1 (d): "never a negative business answer from incomplete knowledge" (:107) [V]. M-TDD-01 §10 T-2: "one τ per cross-context operation; complete or refused". T-4: "earlier τ answers never change". §6: "one knowledge boundary for structure … refused beyond it" [V]. | ARB-1 (5) puts a second producer's answer, without τ and without a boundary, inside T-1 and K-5, and produces *negative* answers from it. If S4 ever records a back-dated unit end, earlier T-1 answers would change after the fact. **This is the joint-τ rule RK-4 arriving in S3-1d, not in S5.** The ARB must choose one of: (a) keep T-1 Governance-only and let Deliberation apply "unit ended at τ" from Organisation; (b) give `UnitsAsAt` a τ and a boundary, so T-1 answers `Refused` beyond it (an S4 obligation and a port change); or (c) obtain a Principal rule that unit ends are never back-dated. ARB-1 (3) should also restate T-1's third result, **`Refused{BOUNDARY_NOT_CLOSED \| SCOPE_UNRESOLVED \| UNAVAILABLE}`** (blueprint :82), which it leaves out. |
| **IR-4 (blocking)** | ARB-2 (6): "only `established → ended`"; "S4 must refuse reusing an ended `UnitRef`" (EV-5); a re-created unit is "a **new** unit". | Working decision **D-14**: "When a dissolved unit is **brought back as the same unit**, the decision bringing it back states whether former members … return" (record :480) [V]. The PROPOSED Governance tactical model has a row "**Correct a wrongly recorded closure**" (`…strategic-context-map-and-governance-tactical-model.md:1446`) [V]. | "**No resurrection by delayed delivery**" follows from the K-2 pattern: a stale sequence number is ignored. That part is sound. "**No reinstatement or correction, ever**" is a **new business rule**. It contradicts D-14 and removes forum continuity, because the forum's identity is the unit's identity. It needs a Principal decision or an explicit "not in release 1" decision. The schema must also leave room for a later transition with a higher sequence number. The consumer's response to a higher-sequence `established` that arrives after `ended` is also unspecified: apply it, or raise an integrity error? |
| **IR-5 (blocking for F1 item 8 and ARB-1-Q1)** | W-7: "an archived forum stays readable (design §3.4)"; F1 item 8: "archived, read-only". | D-152: a ward forum is readable by the members belonging to that unit or a unit below it (:1020) [V]. **Once the unit has ended, nobody belongs to it,** so under D-152 nobody can read its archived forum [I]. Design §3.4 says "read-only, history kept" but not **who** may read. | **Who may read an archived forum** (former members as at the end date, the parent unit's members, or nobody) is an open **business** question. No form asks it. Its answer also sets the size of ARB-1-Q1's legal exposure. New Principal item required. |
| **IR-6** | ARB-2 (2): `parentUnitRef` is "informational only". | "Deliberation keeps no member status and **no hierarchy**" (M-TDD-01 §8) [V]; "Deliberation stores no standing, no hierarchy" (blueprint :210) [V]. | Drop `parentUnitRef` from the v1 events, or add a guard that Deliberation and Communication never store or use it. Hierarchy reaches them through K-4 `BelongingWithAncestorsAsAt`. |
| **IR-7** | ARB-2 (2): "`recordedAt` (see (6))". | Item (6) does not define `recordedAt` [V]. The refuse-and-retry clock contract (D-215 (2), M-TDD-01 §5.5, PO-8) is not stated for Organisation's events. | Define it. |
| **IR-8** | ARB-1 (1)–(2): "Governance parses it into a value object `ForumRef`"; `CreatePosition(forumModerator)` is refused unless the unit is active. | D-295 accepted `forumModerator(string $forumRef)` (`PositionKind.php:32`) [V]. The decoder rehydrates any stored string (`GovernanceRecordDecoder.php:154`) [V]. `CreatePositionHandler` has no `UnitsAsAt` dependency today [V]. | The form should say: (i) parse at application input (`PositionKindInput`), never during reconstitution, so stored history stays readable; (ii) this **changes accepted S3-1b behaviour** and is an S3-1d slice item; (iii) "canonical UUID" means **lower-case** (as `UnitRef.php:14, :25`); (iv) the `UnitRef`'s organisation is taken from the organ (as `Position.php:50`). |
| **IR-9** | ARB-2 (3): "Re-parenting is out of release 1 (blueprint ORG-04 is deferred)". | The blueprint is PROPOSED and uncommitted, and says "**deferred unless you want it in F1**" (:457) [V]. The accepted D-158 §3.4 includes a re-parent row (:123) [V]. D-122 (2) foresees inserting a new top unit above the root (:912) [V]. | The **constraint** "never End + Establish" is correct. The **scope** "out of release 1" is a Principal call, not an ARB one. Add it to a Principal form. |
| **IR-10** | W-3: "no inheritance" is "what the accepted decisions already produce". | Correct, and supported more strongly than the package says: D-157 scenario 8 "Province committee designates B moderator of the province forum; **lower forums only if the rules say so**" (thin slice :165) [V]. **But D-291 (b)** lets a competent body *formally designate* a higher committee for a lower unit (:1917) [V]. A designation *can* be recorded in release 1 (Resolution parts). | The ARB act should state explicitly that D-150's "where the rules allow" means written rules only, and that a D-291 (b)-style designation does not create containing-forum coverage. Otherwise "none can be recorded" is not fully shown. |
| **IR-11** | P-2 option C and ARB-1 (3) are presented separately. | Both have the **same business consequence**: in release 1 an organisation cannot record its own rules. So every unit forum needs its own moderator appointment, or it stays read-only (D-150). And the posting rule is always the platform default D-161. | Not a feature cut. It is a consequence the Principal should **acknowledge in plain words** on P-2 and P-3b. |
| **IR-12** | ARB-1-Q1 belongs to "the ARB; counsel". | Whether unlawful content may be hidden, and by whom, is a business, legal and authority question (D-167), not a technical one. The exposure is also wider than archived forums: **any forum without a covering moderator** (D-150) has the same gap [I]. A platform operator's legal takedown is not a Governance moderation act at all [I]. | The owners are the Principal and counsel. The ARB designs the mechanism only after the answer. Widen counsel question 5 (§6, P-4). |
| **IR-13** | ARB-2 cites "forum design §3.4" as a verified constraint. | Current file SHA-256 `22929c16…` [V]. D-158 accepted `8b2be45d…` (:1052) [V]. **Q-158 is open** (Revision 1.3 :1093). | Cite §3.4 as "current text, Q-158 open". |
| **IR-14** | D-337 is cited as accepted. | D-337 exists only in **Session A's uncommitted edit** of the record. Committed HEAD reads "Next free: D-337" (`git diff` of the record) [V]. | No correction to the content. The next entry should cite D-337 as uncommitted until Session A commits it. |
| **IR-15** | Part 5: the F1 criteria are "proposed, unchanged". | The restatement silently changes blueprint §15 (§8 below), and item 8 extends F1 to unit ending, which blueprint §13 lists as **deferrable** ("ORG-03 (end unit; unless needed)", :631) [V]. | That scope change is a Principal decision (§8). |

---

## 2. Verification of BC-1 and BC-2

| Finding | Code | Holds? |
|---|---|---|
| **BC-1:** `UnitsAsAt` returns a flat set with no parent | `UnitsAsAt.php:17-20`: `asAt(TenantId, Day): ActiveUnits` [V]. `ActiveUnits.php:16-40`: a private `list<UnitRef>`, with `units()` and `contains()` only [V]. `UnitRef.php:16`: organisation UUID + unit UUID, no parent [V]. `InterimRootUnitsAsAt.php:40`: returns the root unit only [V]. No `parent` anywhere in Governance's domain or ports (grep) [V]. | **Holds.** Also: the port has **no τ and no boundary**, which IR-3 relies on. |
| **BC-2:** no handler records attested provenance; `AdmitMemberHandler` always records a decision and refuses a missing term | `AdmitMemberHandler.php:41-43`: the term is computed; `:52-53` returns `AdmissionTermRequired` when it is null; `:62` always passes `Provenance::decision(...)` [V]. `Provenance::attested` is used only by `Provenance.php:44` and the persistence decoder `ProvenanceJson.php:103`; no application handler calls it (grep over `app/`) [V]. The kernel accepts attested provenance (`Member.php:180-198`) [V]. | **Holds.** One nuance: "refuses a missing term" is true unless `initialTermUnlimited` is set (open-ended), as D-163 allows (:1090). |

**Effect:** neither finding fails, so ARB-1's and P-1's reasoning *from* BC-1 and BC-2 stands. ARB-1 nevertheless needs IR-1 … IR-3, for reasons independent of BC-1.

---

## 3. ARB-1: forum identity and coverage

| Test | Assessment |
|---|---|
| **D-150** (a containing forum covers only "where the rules allow") | Direct-only coverage in release 1 is **correctly derived, not a feature cut** (IR-10: D-157 scenario 8 supports it). Two conditions: the ARB states the D-291 (b) reading (IR-10), and the Principal acknowledges the consequence (IR-11). |
| **D-167** (no assumed authority) | Satisfied by (3). (5) is **not** satisfied as written: leaving the tenure "running" contradicts D-145, which D-167 left standing (IR-1). |
| **D-210 §4** (Governance never reads the map) | Satisfied. "The map" here is the official geography, not Organisation's units; Governance reads only `UnitsAsAt` [V M-TDD-01 §4]. |
| **D-216 T-1 / T1-7** | Reading T1-7 for release 1 as "`containingForum` is never produced" is a legitimate ARB reading. (3) must still list `Refused` (IR-3). (5) breaks "validity (Governance alone)" and "as known at τ" (IR-3). |
| **D-295** (`forumModerator(string)`) | Compatible, provided `ForumRef` is parsed at application input and never during reconstitution (IR-8). |
| **BC-1** | Consistent: (4) needs no parent in `UnitsAsAt`. |
| **ARB-1 (5) against D-337** | **Not correctly reasoned.** D-337 (2) concerns late recording after a recorded committee end. It does not justify leaving D-145's effect unrecorded, and it says D-145 is unchanged. "No automatic *correction*" (D-337) is not the same as "no rule *effect*" (D-145). Keep T1-U2 ("the tenure record is unchanged") only for tenures of *other* committees. |
| **The string format** `"unit-forum:" + UUID` | **Parseable and extensible** if `ForumRef` is a closed set of kinds (unknown prefix → refused) and the UUID is lower-case (IR-8). Committee forums (D-56: committee forums stay confidential to office holders) can be added later as a new kind, e.g. `committee-forum:{organId}` (consolidated review §I.1). The string carries no organisation id. That is acceptable only because a position is always read within its organ's organisation [I]. |
| **ARB-1-Q1** | Correctly left **open**. Wrong owner (IR-12) and wrong scope (IR-5, IR-12). Refusing in F1 is acceptable for development only. Launch must wait for counsel's answer (P-4 already blocks launch). |

---

## 4. ARB-2: unit lifecycle events

| Test | Assessment |
|---|---|
| **D-333** (outbox in the same transaction; at least once; idempotent receiver) | Correctly applied by analogy. D-333 is a Governance S3-1c decision, so extending it to Organisation should be stated as such in the ARB act. |
| **D-215 blueprint §9** ("CreateForum (on `UnitEstablished`)") | Consistent; adding `UnitEnded` fills AF-12. |
| **Forum design §3.4** | Partly followed. Its "moderator office ends (D-145)" row is missing (IR-1), and its re-parent row is scoped out without a Principal call (IR-9). Q-158 is open (IR-13). |
| **D-276** (S4 owns units) | Consistent: Organisation is the producer. |
| **The K-2 pattern** (full state; per-entity sequence; equal sequence with different content = integrity error) | **The per-unit `unitSeq` conforms and conflicts with no accepted pattern** [V M-TDD-01 §4 K-2]. Two additions are needed: (i) K-2's own limit, "C1 serves current views only; historical answers use C2", should be stated for unit events too, so that the forum's *archived state* is a current-view projection and every read or post at τ still rests on the answers at τ (M-TDD-01 §8) [I]; (ii) one closure or division change set touches several units (working decision D-22, tree version). Order across units is "not claimed", so the ARB should decide whether to carry the change-set or tree version in the event [I]. |
| **No resurrection** | **Delivery-level: follows from K-2.** "No reinstatement ever" and EV-5: **a new decision** that conflicts with D-14. It needs the Principal or an explicit release-1 exclusion (IR-4). |
| **Re-parent: never End + Establish** | **The right constraint**, and consistent with ARB-1 (1) (the forum's identity is the unit's identity). The scope is a Principal call (IR-9). |
| **(4) Governance does not consume** | **Not sound** (IR-1, IR-2). |

---

## 5. ARB-3 and "not ARB items now"

- **ARB-3: correct that no ARB act is needed** as long as the per-consumer check is *added* to A-3. A-3 is the guard that keeps contexts from importing each other's internals. It is one global list today: `ArchitectureRatchetTest.php:156` loads the single `baselines/published-language.json` [V]. Changing that list's meaning would need an ARB act, as the package says.
- **RK-4 (one τ across two producers): misplaced in time.** IR-3 brings it into S3-1d through ARB-1 (5). Even within S5, "before S5 GREEN" is too late. The standing rule is decision → RED → GREEN, so the rule must exist **before the RED test** of F1 item 7, the first end-to-end test.
- **G-1 / G-2 (admission message schema): correctly placed** in S4 tactical design (Revision 1.3 :1095) [V].
- **X-4 (review of a moderation act):** the behaviour is decided by D-167 ("recorded and waits") [V :1124]. Treating it as "scope confirmation only" is acceptable. But the consolidated review §H said it "may come back to you". **Where the waiting challenge is recorded** (Deliberation or Contestation) is an architecture point that nobody has stated. It should be named in the S5 design.

---

## 6. Principal forms P-1 … P-6

| Form | Genuinely a Principal decision? | Complete and answerable? | What is missing |
|---|---|---|---|
| **P-1** (how members first enter the register) | Yes. The framing "who are your first organisations" is right. The practice notes are correctly labelled non-evidence (caution, revision 2). | Answerable, but **items have been dropped since the earlier package (B.3)**. | Restore: **duplicate handling**; **C-2 and Q-207** for the application route. Q-207 asks whether D-207 forbids any new Membership → Organisation contract (Revision 1.3 :1094). Add: **D-160** (release 1 serves only organisations already on the ledger; existing organisations join after cutover gates C-1 … C-10, :1068); how imported rows are **bound to persons** without e-mail matching (ID-06; Identity claims). Turn the term question into a **decision line** instead of a practice note: may an import record "open-ended" terms (D-163 "open-ended allowed", D-177 §3)? |
| **P-2** (where the "who may post" rule is built) | Yes: it changes the content of an approved plan. | Answerable. The recommendation is labelled analysis. | Add the IR-11 consequence: no organisation-specific posting rule in release 1. |
| **P-3a** (I-4 plan) | Yes (D-244 (2)). | The precondition is met: D-327 accepted I-3 (:2111) [V]. | Ask directly "approve the I-4 plan for development and test: yes / with changes / no" rather than "prepare for approval". The plan already exists (status PROPOSED, `20261118-2036-…`:5) [V]. |
| **P-3b** (S3-1d plan) | Yes. | Answerable once ARB-1 is **amended** (IR-1 … IR-3). | — |
| **P-6** (placement rules; gate on the S4 plan) | **Mixed.** | **Not fully answerable.** | **C-2:** option 1 is already D-172 (:1143), not a choice; option 2 (a template) is recorded as "[PRO] a Governance design choice" (Revision 1.3 :496) [V]. **G-3:** "may need a decision under Q-207" (:1095) [V]. **It cannot be answered until Q-207 is clarified**, and the form omits Q-207. **Closure fallback:** working decisions D-17 / D-18 (division → nearest active higher unit), D-19 (a fallback may skip a level) and D-13 (fallbacks are derived, never written) are not shown [V :476-486]. **Label clash:** "C-2" means MBR-044 in Revision 1.3 but the closure rule in the tactical model (:1445). **Gating:** C-2, G-3, A-4 and A-8 correctly gate the S4 plan. Closure fallback gates S4 only if unit ending is in S4 / F1 scope (IR-15). |
| **P-5** (moderation records) | Yes (accountability scope). | Answerable. | State whether FOR-06 "challenge recorded" is in F1. It is not in the ten criteria. |
| **P-4** (counsel; a commission, not a decision now) | A commission, correctly. | **The form itself still says "the four questions"** (:187). Question 5 sits only at the end of Part 5. | Put Q5 **into** the form. Widen it (IR-12) to any forum without a covering moderator, and to the operator's own legal-notice takedown. Add: **erasure requests vs "history never deleted"** (design §3.3); **who may read archived forums** (IR-5). |
| **Missing forms** | — | — | (i) **F1 scope**: is unit ending in F1? (IR-15); (ii) **unit reinstatement or closure correction** in release 1 (IR-4); (iii) **who reads an archived forum** (IR-5); (iv) **re-parenting** in release 1 (IR-9); (v) **how D-145's unit-end consequence is triggered**, if the ARB's answer to IR-1 is "a recorded act". |

The recommendations are labelled as analysis throughout. None of the Principal forms is an architecture question in disguise, apart from C-2's template option.

---

## 7. Carry-forward check (Part 5)

| Item | Carried? | Correctly located? |
|---|---|---|
| X-4 | Yes | Behaviour yes. Where the challenge is recorded is unstated (§5). |
| RK-4 | Yes | **No:** it bites in S3-1d (IR-3), and it is needed before RED, not before GREEN. |
| ARB-1-Q1 | Yes | Owner wrong (IR-12). **Not inside the P-4 form**, so it is likely to be lost. |
| BC-2 | Yes, to P-1 | Yes; verified (§2). |
| F1 criteria | Yes | Not unchanged (§8). |
| **Dropped since the earlier package or the blueprint** | — | **S3-1e** (wiring Membership's `AuthorityCheckPort`; "on the critical path", blueprint §12 stage 1B; earlier package Part D) is **absent from the Part 3 sequence**. Also gone: **duplicates** and **Q-207** (P-1); **D-160 cutover gates**. Part 3 also has no implementation steps for S3-1d, I-4 or membership entry (it plans only). |
| **Likely to drop next round** | — | Q5 outside P-4; D-145 trigger (IR-1); archived-forum readership (IR-5); the joint-τ timing (IR-3). |

Revisions 1 and 2 each contain **only the package file** (`git show --stat 85968eeec`, `c93d62ee3`) [V]. The diff between them removes nothing substantive [V].

---

## 8. F1 acceptance criteria

F1 is the first end-to-end Forum milestone. It is reached in development and test only.

| # | Criterion | Assessment |
|---|---|---|
| 1 | a bound person is a member, in force | Testable. **Silently dropped "(entry route per P-1)"**: it depends on P-1. |
| 2 | Ward 4 under District 2, as K-4 answers at τ | Testable. Dropped "(by an act or a default)". Dropping it is correct, because the default is the root unit (D-114), but the change should be noted. Depends on P-6. |
| 3 | a competent committee has appointed the Ward 4 moderator | Faithful to D-150. **[U] How the competent committee exists in release 1** (D-148, D-149, D-167) is not shown by any form. Verify it before acceptance. |
| 4 | reads Ward 4, District 2 and root, not Ward 5 | Faithful to D-152. |
| 5 | posts; a suspended member is refused and leaves nothing | Faithful to D-161 and D-168. Add: **the suspended or lapsed member can still read** (D-161). |
| 6 | the moderator hides with a reason; an admin cannot; **a district moderator cannot moderate in Ward 4** | The addition is faithful to D-157 scenario 8 and ARB-1 (3). |
| 7 | when Governance or Organisation cannot answer for τ, everything is denied (first end-to-end test) | Faithful to M-TDD-01 §8. Needs **RK-4 before RED**. Should distinguish T-1 `Refused` (posting denied, reading unaffected, blueprint :121) from Organisation refusing (reading denied). As written, "every read" is denied even when only Governance cannot answer, **which contradicts :121** [V]. |
| 8 | after Ward 4 ends: archived, read-only, moderation refused | **Needs Principal decisions first:** F1 scope (IR-15), archived readership (IR-5). Needs the ARB fixes first: D-145 trigger (IR-1, IR-2), τ (IR-3). **Not acceptable yet.** |
| 9 | guards pass; one end-to-end test proves 1 … 8 | Dropped "incl. ARCH-01, ARCH-02". Name the guards. |
| 10 | guides, evidence, independent review, Principal acceptance | Sound. The "F1 is not production" note was dropped; restore it. |

**Missing criterion:** a ward forum with **no** direct moderator, while only the district has one, is **read-only** (D-150). This is the main practical consequence of direct-only coverage.

---

## 9. Process compliance

- **Committed:** nothing. The covering instruction did not authorise this session to commit, so **this review is to be saved uncommitted.**
- **Session A's files:** untouched. Only read-only commands were used: `git status`, `diff`, `show`, `log`, plus `grep`, `sed` and `cat` for reading.
- **Changed:** no package, blueprint, plan, guide, session log, backlog, decision record or code. This session wrote no file. The launching session saves this text.
- **QA-11 applies.** QA-11 is the roadmap item for independent review of self-authored work (`implementation-roadmap.md:223`). I am the same model family (Claude Opus 5.5) as the author, though in a fresh context with no access to the authoring conversation.
  - **Mitigation:** every load-bearing claim was re-checked in code or the record this session. Several of the author's [V] / [R] claims were **found false or incomplete** (IR-1, IR-2, IR-4, IR-15; dropped items in §7).
  - **Not a substitute:** a human, or another model family, should review before the ARB signs ARB-1 / ARB-2 and before F1 is accepted.

---

## Verdict

**The package needs the corrections in §1 (IR-1 … IR-5 blocking; IR-6 … IR-15 before signing) before the forms are signed.**

The core is sound:
- The forum identity `unit-forum:{uuid}`, direct-only coverage in release 1, a per-unit sequence with full-state events, and "never End + Establish" are all well-founded.
- BC-1 and BC-2 hold.
- ARB-3 needs no act.

But ARB-1 (5) and ARB-2 (4) as written conflict with D-145 as kept by D-167, with D-157 scenario 10 and with D-158 §3.4. ARB-2 (4) also rests on a false premise about the code: Governance does not refuse acts on ended units. ARB-1 (5) draws a negative answer from Organisation without τ. And the "no reinstatement" rule silently decides a business question that D-14 left open.

On the Principal side:
- P-6 G-3 cannot be answered until Q-207 is clarified.
- P-4 still asks four questions.
- F1 item 8 expands scope without a decision.
- Four business questions have no form (§6, "missing forms").

Once these are fixed, the forms will be answerable and will correctly separate business from technical decisions.

**Traceability:** D-14, D-17, D-18, D-19, D-22, D-56, D-114, D-122, D-145, D-148, D-150, D-152, D-157, D-158, D-160, D-161, D-163, D-167, D-168, D-172, D-177, D-207 / Q-207, D-210, D-215, D-216, D-244, D-276, D-280, D-291, D-295, D-297, D-327, D-333, D-336, D-337 · M-TDD-01 §4, §6, §8, §10 · release-1 blueprint :71-125, :198-212, :262-320 · code: `UnitsAsAt.php`, `ActiveUnits.php`, `UnitRef.php`, `InterimRootUnitsAsAt.php`, `PositionKind.php`, `CreatePositionHandler.php`, `Organ.php`, `OrganEndEffect.php`, `DetachUnitHandler.php`, `GovernanceRecordDecoder.php`, `AdmitMemberHandler.php`, `Member.php`, `Provenance.php`, `ArchitectureRatchetTest.php`.
