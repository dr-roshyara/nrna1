> **Record note (the launching session, 2026-11-21).**
> - The reviewer, a fresh Claude subagent with no access to the authoring conversation, returned this report as a message; it wrote no file.
> - Saved here at the Principal's request ("review revision 3"). **The text below the line is reproduced unchanged.**
> - The launching session spot-checked R3-1 and R3-11; both hold:
>   - `Organ::unitEnded` exists at `Organ.php:217-226`, with `JointOrganUnitEndUndecided` at `Violation.php:18`, and nothing calls it;
>   - S3-1 plan :33 puts "ended (D-145 on unit end)" in scope;
>   - Revision 1.3 :140 lists C-2 as an open contradiction for the Principal;
>   - tactical model :1429 is the §51.4 invariant C-2.
> - **Not committed.**

---

# Forum resolution package (revision 3): independent review

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Kind** | Read-only independent review of revision 3 of `docs/publicdigit/architecture/reviews/2026-11-20-forum-principal-decision-and-arb-resolution-package.md` (commit `e8e10e409`; revision 2 = `c93d62ee3`). I reviewed the forms only. No Principal or ARB answer exists. |
| **Reviewer** | Claude (Opus 5.5), started as a fresh subagent. I wrote neither the package nor the review of revision 2, and I had no access to the conversation that produced them. QA-11 caveat in §5. |
| **Repository** | branch `election-flow-updated`, HEAD `6902be2ba`. Session A's uncommitted work is present and untouched. |
| **Tests** | **None run.** All findings come from reading code and records, plus read-only `git show`, `diff`, `log` and `status`. |
| **Labels** | [V] verified this session (path:line) · [R] reported · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision |

**Plain-language key (first use).**
- **The record:** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`. D-1 … D-24 in it are working decisions and are not ratified (:472) [V].
- **The decisions this review relies on:**
  - **D-14** (working): a unit brought back as the same unit; the decision bringing it back says who returns.
  - **D-22** (working): Organisation keeps its tree consistent with change sets and a tree version.
  - **D-145:** a committee ends with its unit when neither the deciding act nor the written rules say otherwise (:982).
  - **D-150:** a forum with no covering moderator is read-only.
  - **D-152:** a unit's forum is for members of that unit or of units below it.
  - **D-167:** no authority is ever assumed.
  - **D-172:** the admitting body places a member only if its designation includes placement.
  - **D-216:** the ARB act accepting T-1, the "is this forum covered by a moderator" query.
  - **D-291:** a higher committee may act for a lower unit only under a written rule or a formal designation.
  - **D-296:** when one unit of a joint committee ends, the constitution or a resolution decides; otherwise the matter waits (:1949).
  - **D-301:** a joint committee is detached or ended only by a resolution.
  - **D-304:** a committee end is refused if it is dated before a fact already recorded (:1975).
- **Uncommitted decisions (Session A's edits of the record):**
  - **D-337:** once a committee's end is recorded, no later office or term may be recorded in it; no automatic correction.
  - **D-338:** rule-making competence is the fifth rule type (2026-11-21).
  - **D-339:** no read of Platform's registry inside the Governance decision lock (2026-11-21).
  - All three exist only in Session A's uncommitted edit (:2168, :2176, :2184, "Next free: D-340" :2188). Committed HEAD reads "Next free: D-337" [V].
- **τ (tau):** the single "as known at" moment one operation uses for every fact it combines.

---

## 1. Disagreements and corrections (written first)

No finding below reopens an accepted decision. Each one asks the package to conform to a decision or to code that already exists.

| # | Revision 3 claims | Evidence | Consequence | Severity |
|---|---|---|---|---|
| **R3-1** | ARB-1 (5): "D-145's effect is applied only when someone records `EndOrgan` or `DetachUnit` … The trigger must be decided." The three candidates are presented as if nothing exists yet. | **The approved S3-1 plan already has "Organ … ended (D-145 on unit end)" in scope** (`docs/plans/20261117-1544-…-plan.md:33`) [V]. **The domain already implements it:** `Organ::unitEnded(UnitRef, Day)` detaches the unit with `Basis::ruleEffect('D-145')` and **fails closed for a joint organ** (`JointOrganUnitEndUndecided`) (`Organ.php:213-227`, `Violation.php:18`) [V]. It has no caller (grep) [V]. | Canonical discovery was missed. The question is not "invent a trigger" but "which application path calls the existing `Organ::unitEnded`, under which recorder". The joint-organ case (D-296, D-301) is absent from the package. | **Blocking** (ARB-1 (5)) |
| **R3-2** | Candidates (a) and (b) record the D-145 consequence "late … with its effective date = the unit's end". | **D-304** (:1975) refuses a committee end dated before any relevant fact already recorded. The code enforces it: `Organ::detach` → `requireNoLaterFact` (`Organ.php:189-192, :242-249`) and `Position::organEnded` → `LaterFactRecorded` / `requireNoLaterTenureFact` (`Position.php:231-247, :265-272`) [V]. | Suppose that, in the window between the unit's end and the Governance record, any office, term or attachment dated on or after the end is recorded (or the unit end is back-dated by S4). **Then the D-145 record is refused, and D-145 can never take effect** without a correction process that D-304 and D-337 (2) defer. The package does not see this. It makes the **back-dating question a precondition for (a) and (b)**, not only for option (6)(c). | **Blocking** |
| **R3-3** | Candidate (a): Governance "records the D-145 consequence as a rule-based record". Candidate (b): it is recorded "before any Governance command". | Every Governance recording passes `RecordingPipeline` with a **recorder (person and office) and a recording-authority check** (`Recording.php:17-21`, `RecordingAuthorityPort.php:11-14`). `RecordingAct` has no unit-end act (`RecordingAct.php:8-18`) [V]. D-148: "recording is not deciding" (:1002) [V]. | Neither candidate says **who the registrar of an automatic record is**. Under (a) there is none. Under (b) the registrar of an unrelated command would silently record a D-145 consequence. The ARB cannot choose between (a) and (b) without this. | **Blocking** |
| **R3-4** | Candidate (a): the record "must wait for, or be correctable by, that act". | D-145: "the deciding act or the written rules may provide otherwise" (:982). D-337 (2): "no automatic correction … a historical-correction procedure … is a separate decision" (:2168). D-304: "later facts are never voided or rewritten" [V]. The proposed `UnitEnded` v1 schema (ARB-2 (2)) has **no reference to the deciding act and no committee disposition**. | "Correctable" is not available under D-304 and D-337. "Wait for" has no end condition, because the event cannot tell Governance whether the act said otherwise. **A candidate is missing:** record the D-145 consequence **with the deciding act itself**. The PROPOSED tactical model puts unit closure under "Governance decides; Organisation applies" (`…strategic-context-map-and-governance-tactical-model.md:1445`; relationship S-2 in the record, :220), and D-145 puts the affected committees in "the closure impact report" [V]. If that model holds, Governance holds the deciding act and the D-145 consequence can be recorded with it, with no event and no window [I]. | **Blocking** |
| **R3-5** | ARB-1 (5) "T-1 safety net": for another committee's moderator of an ended unit's forum, "T-1 answers `NotCovered` from day 10" (T1-U2). ARB-1 (6) recommends **(a)**: "T-1 … reflects the unit's end only through the recorded D-145 consequence". | Under (a), T-1 validity is "Governance alone … the consumer never re-checks" (blueprint `2026-11-12-release-1-…blueprint.md:119`) [V]. For another committee's moderator no D-145 consequence is recorded: T1-U2 itself says "the tenure record is unchanged". | **Internal contradiction.** With (a), T-1 has no Governance fact from which to answer `NotCovered`. The safety net can only come from `UnitsAsAt`, which has no τ and no boundary. That brings back exactly the IR-3 defect (see IR-3 in §2). Either drop the safety net under (a), so that Deliberation's archive refuses moderation, or keep it only under (b). | **Blocking** |
| **R3-6** | ARB-1 (6)(a): "Deliberation applies 'unit ended at τ' from Organisation's own answer". ARB-2 (7): every act at τ "rests on the answers at τ (K-4, T-1, K-5), never on the event projection". | No Organisation query answers whether a unit was active at τ. K-4 is `MembersOfScopeAsAt` / `BelongingWithAncestorsAsAt`, belonging only (M-TDD-01 `…m-tdd-01-rev2-….md:61`) [V]. | FOR-U1 ("a moderation act in an archived forum is refused") has **no permitted source at τ**. Moderation does not rest on K-4. Option (a) therefore needs either a new Organisation published query (a Context Map change) or an explicit exception to ARB-2 (7). Neither is named. | **Blocking** (ARB-1 (6), ARB-2 (7)) |
| **R3-7** | ARB-1 (5): "Whichever is chosen: Governance refuses new positions, tenures and resolutions in an organ whose unit has ended" (T1-U4). | (i) After the D-145 consequence is recorded, D-337's refusal (`Organ::requireNoRecordedEnd`, **uncommitted** `Organ.php:117-122`; callers `Position.php:53`, `StartTenureHandler.php:62`) already refuses offices and terms. (ii) Before it is recorded, the only source is `UnitsAsAt`: no τ (`UnitsAsAt.php:17-20`) [V], and, in S4, an I/O read inside the decision lock, which the uncommitted `GovernanceUnitOfWork::decide` contract forbids ("No call to another context that does I/O may happen inside `$work`", D-339) [V, uncommitted]. (iii) **`RecordResolutionHandler` has no organ-state check at all**, and D-337 covers offices and terms only [V]. (iv) For a joint organ whose other unit is active, D-296 says the matter waits; it does not say the committee is blocked. | T1-U4 is either redundant (after the record) or a **new business rule**: refusing based on another producer's answer without τ, and refusing resolutions, which no decision covers. It is unspecified as to which date it checks, and it is wrong for joint organs. It needs a precise statement or removal. | **Blocking** |
| **R3-8** | V-1: "D-291 (1)(b) … Such a designation **names the lower forum itself**. If it creates a moderator tenure, the coverage is `via: direct`". | D-291 (1)(b): a competent body "designates **it** [a higher committee] **for that unit and act kind**" (:1917) [V]. It designates an **organ's competence** and names a unit. It does not name a forum, and **it creates no tenure.** T-1 coverage comes only from "valid moderator tenures" (blueprint :73, :117) [V]. D-291 also leaves the `ActingResponsibility` model [PRO] (:1917). | V-1 conflates *competence to act* with *coverage*. Read literally, a district committee designated for Ward 4 might be taken to make its district-forum moderator cover Ward 4: that is containment through the back door. **Correct statement:** "coverage arises only from a tenure in a moderator office whose `forumRef` names that forum (direct). A D-291 (b) designation may make a higher committee competent to create or fill such an office for the lower unit (otherwise `Undetermined`); it never creates coverage itself." | **Blocking (wording of ARB-1 (3))** |
| **R3-9** | ARB-1 (2) is presented as applying IR-8. | Revision 2's item "`CreatePosition(forumModerator)` is refused unless the named unit is active on the day (`UnitsAsAt`). Interim: only the root forum" (`git show c93d62ee3`, ARB-1 (2)) is **silently dropped**. It is not in the change table. | It is now undecided whether a moderator office may name the forum of a unit that does not exist yet or has ended. State it either way. | Non-blocking |
| **R3-10** | ARB-1 (2): the forum's `UnitRef` "takes its organisation **from the organ**, as `Position::create` already does (`Position.php:50`)". | `Position.php:49-50` **checks** that a unit scope's organisation equals the organ's (`OtherOrganisation`). The organisation is **derived** from the command's tenant in `PositionKindInput::toDomain` (`PositionKindInput.php:34-37`) [V]. Domain `PositionKind::forumModerator` keeps a plain string (D-295). | Imprecise. The ARB should also state that `PositionKind` keeps the string and that `ForumRef` is an input-only value object. Otherwise "never parsed on reconstitution" and "a domain `ForumRef`" conflict. | Non-blocking |
| **R3-11** | P-6: C-2 is "already decided by D-172 … **Not a choice**". "Label clash resolved: … the tactical model's closure row cites a different 'C-2' (**a contradiction number in that document**)." | **Reversed.** In Revision 1.3, C-2 **is** a contradiction number (§26.1): "three stay open for the Principal: C-2, C-3, C-6" (`…revision-1.3.md:140`), "C-2 … open" (:1106), and checklist "C-2: MBR-044 limited by D-172 accepted?" (:1188) [V]. In the tactical model, the closure row's C-2 is **invariant C-2 of §51.4** ("After closure, no effective belonging is the closed unit … nearest active higher unit (D-17) … 'awaiting placement' (D-121)", :1429) [V]. | P-6 drops the open Principal item, **confirming that MBR-044 is read as limited by D-172**, and keeps only the template option. The label explanation is wrong in both directions. Incidentally, the tactical-model C-2 is the closure-fallback rule P-6 asks about, so it supports that row. | **Blocking for P-6** |
| **R3-12** | P-6 G-3: "Precondition: answer Q-207 first". | Q-207 is a "clarify" item for the Principal (`…revision-1.3.md:1095`) [V]. **No form asks it.** | G-3 remains unanswerable in this package. Add a Q-207 form. | **Blocking for P-6 G-3** |
| **R3-13** | P-7 cites "the blueprint … §13 'ORG-03 (end unit; unless needed)' [V]". | That text is in `docs/publicdigit/proposals/2026-11-20-forum-delivery-story-and-architecture-direction.md:631`. That file is **untracked and "PROPOSED, advisory only"** (:5) [V]. The accepted D-215/D-216 blueprint (361 lines) has no ORG-03 [V]. | "The blueprint" means two different documents in one package, one accepted and one a proposal. The Principal should know that the "deferrable" label is itself only a proposal. | Non-blocking |
| **R3-14** | ARB-2 (2): `recordedAt` is taken under the refuse-and-retry rule (D-215 (2); **M-TDD-01 §5.5**). | M-TDD-01 §5.5 contains the **superseded adjustment formula** `max(appClock, last + 1 µs, …)` (:137), declared historical by D-209 (:342) [V]. | Cite D-209 (2) and D-215 (2), not §5.5. | Non-blocking |
| **R3-15** | Part 3, I-4 row: "DD-1 … DD-8: `IdentityBindingsAdapterTest` first (plan task 5)". | The plan has DD-1 … DD-9 (`…identity-i4-…-plan.md:40-48`). Its first RED is task 1, `ActingRefTest` (:52); `IdentityBindingsAdapterTest` is task 5 (:56) [V]. | Factual error. | Non-blocking |
| **R3-16** | F1 criterion 7 cites "blueprint :121". | :121 is "incomplete knowledge → Refused". The posting-and-reading effect is :123 [V]. | Line reference only. The substance is right. | Non-blocking |

---

## 2. IR-1 … IR-15: is each one applied?

| IR | Applied? | Evidence and remaining gap |
|---|---|---|
| **IR-1** (D-145 must be honoured) | **Partly** | The tenure is no longer left running and three candidates are listed (pkg :112-123). **But** the candidates are incomplete and partly unworkable: R3-1 (existing `Organ::unitEnded`, joint organs), R3-2 (D-304), R3-3 (no recorder), R3-4 (missing "with the deciding act" candidate). |
| **IR-2** (false premise about refusals) | **Fully, as a fact; partly as a remedy** | The premise is corrected (pkg :116, :164) [V: only `EstablishOrganHandler` and `AttachUnitHandler` use `UnitsAsAt`]. The new T1-U4 is under-specified (R3-7). |
| **IR-3** (no negative answer from `UnitsAsAt`) | **Partly** | Options (a), (b) and (c) are given and `Refused{…}` is restated (pkg :108, :133-138). The (5) safety net still draws `NotCovered` from the unit's end, which re-imports the defect under recommendation (a) (R3-5). Option (a) also lacks an Organisation source at τ (R3-6). |
| **IR-4** (no reinstatement contradicts D-14) | **Mostly** | P-8 is added and "no resurrection" is separated from "no reinstatement" (pkg :174-177). Two overstatements remain: "the schema leaves room" (§3.3) and the integrity error on a higher sequence presented as if it were K-2 (§3.3). |
| **IR-5** (who reads an archived forum) | **Fully** | P-9 and P-4 question 7 are added. P-9's "[I] nobody belongs" can now be [V]: tactical-model invariant C-2 (:1429). |
| **IR-6** (drop `parentUnitRef`) | **Fully** | pkg :159. |
| **IR-7** (define `recordedAt`) | **Mostly** | Defined (pkg :160), with a wrong citation (R3-14). Revision 2's definition of `effectiveFrom` / `effectiveTo` ("organisation business date, PL-13") was **dropped**, although revision 3 claims the schema is "completed" (`git diff c93d62ee3 e8e10e409`) [V]. |
| **IR-8** (how `ForumRef` is parsed) | **Mostly** | Items (i) to (iv) are present (pkg :93-101). There is an imprecision (R3-10) and a silent drop of the active-unit check (R3-9). |
| **IR-9** (re-parenting is a Principal call) | **Fully** | P-10. |
| **IR-10** (read "where the rules allow" as written rules only) | **Partly** | "Written rules only" is stated (pkg :103). The V-1 precision is itself inexact (R3-8). |
| **IR-11** (state the business consequence) | **Fully** | P-2 :220 and P-3b :235. |
| **IR-12** (unlawful content goes to Principal and counsel) | **Fully** | P-4 question 5 is widened (pkg :317-322). |
| **IR-13** (cite the forum design as current text) | **Fully** | pkg :149, :293. |
| **IR-14** (D-337 is uncommitted) | **Fully** | pkg :28. D-338 and D-339 now exist (also uncommitted), and D-339 bears on candidate (b) and T1-U4 (R3-7). |
| **IR-15** (F1 scope widened silently) | **Mostly** | P-7 is added and the criteria are corrected. Remaining criterion issues are in §3.6. |
| *(review §6, §7)* P-1 items, P-3a wording, P-4 question 5 inside the form, P-5 FOR-06, S3-1e, steps per slice | **Applied** | Verified in pkg :239-253, :222-230, :312-324, :304-308, :338, :345-353. |

---

## 3. New issues introduced by revision 3

### 3.1 ARB-1 (5): the D-145 trigger
- **Candidate (a)** (Governance consumes `UnitEnded`):
  - it ignores the recorder requirement (R3-3), D-304 refusals (R3-2) and joint organs (R3-1);
  - it does not respect D-145's "the deciding act … may provide otherwise", because the event carries no disposition (R3-4);
  - "correctable" contradicts D-337 (2) and D-304.
- **Candidate (b)** (reconciliation read before each command):
  - the same D-304 and recorder problems;
  - it reads `UnitsAsAt` either inside the decision lock (contrary to the uncommitted `decide` contract and D-339) or outside it (racy);
  - it leaves the window open for reads (T-1 and K-5 are queries, not commands).
- **Candidate (c)** [PD]: correctly routed to the Principal.
- **D-337's "the order of recording decides"** favours recording the D-145 consequence in the same transaction as the act that decides the closure. That is the missing candidate in R3-4 [I].
- **T1-U4** is not consistent with the existing D-337 refusal, which already covers the post-record case, nor with `UnitsAsAt` having no τ (R3-7).
- **Sequencing:** with only the interim root-unit adapter (D-276; `InterimRootUnitsAsAt`), no unit can end in S3-1d. So T1-U1 … T1-U4 placed in "S3-1d step 4" can be tested only with test doubles. Under candidate (a) they depend on S4's `UnitEnded`, which Part 3 places after S3-1d (§3.7).

### 3.2 ARB-1 (6): the τ options
- **(a) is coherent with T-1 by itself.** Validity stays "Governance alone" (blueprint :119). A `Covered` answer given in the window before D-145 is recorded is a positive answer from complete Governance knowledge, not a negative answer from incomplete knowledge (G-Q1 (d), blueprint :107). Later records do not change earlier answers "as known at τ".
- **(a) is not coherent with the package as written:**
  - the safety net contradicts it (R3-5);
  - Deliberation has no Organisation answer at τ to apply (R3-6).
- **Recommendation (a) stands only if** the T1-U2 `NotCovered` clause is removed **and** an Organisation "unit lifecycle as at τ" query (or an explicit use of the event projection) is decided.
- **The back-dating question in option (c) is needed for ARB-1 (5) anyway** (R3-2), so P-11 should ask it in every case.

### 3.3 ARB-2
- **Dropping `parentUnitRef`** is correct (M-TDD-01 §8: "no hierarchy" [V :210-211]).
- **`changeSetRef`** is justified by D-22, which is a *working* decision; label it so.
- **`treeVersion`** has no stated consumer use, since "order across units is still not claimed". It would expose an internal consistency mechanism in published language. Drop it, or name what a consumer may do with it [I].
- **The EV-5 and P-8 handling** ("a higher-sequence `established` after `ended` raises an integrity error"):
  - it is defensible as fail-closed while S4 refuses reinstatement;
  - but it is **an addition to K-2**, whose integrity error covers only an equal sequence with different content (M-TDD-01 :59) [V]; it should be labelled as an addition;
  - its operational effect must be stated: quarantine that unit's stream and report.
- **"The schema leaves room" is overstated.**
  - A reinstated unit has two periods, but full-state v1 carries one `effectiveFrom` / `effectiveTo`.
  - Reinstatement under D-14 ("nobody returns" by default) and "closure correction" (earlier answers unchanged) are different transitions that v1 cannot tell apart.
  - Either would need `schemaVersion` 2.
  - This is consistent with D-14, provided P-8 = "not in release 1".
- **Revision 2's "receivers deduplicate by `eventId`" and "not exactly-once (D-333)"** were dropped without mention. They are minor, because `unitSeq` covers them.

### 3.4 X-4 (Deliberation records the waiting challenge)
- D-53 routes the review of moderation through **Contestation and Adjudication** (:604) [V]. D-167 removes only the default tribunal (:1124) [V]. D-217 and D-220 name Contestation as a capability owner (:1494, :1518) [V].
- Moving challenge intake to Deliberation is therefore a **bounded-context ownership change**: a Context Map question for the ARB, not an "S5 design" detail.
- The stated reason ("Contestation's intake needs a named reviewing body") is **[U]**: no evidence is given. Today's `Contestation\Domain\Challenge` is election-scoped (`ElectionId`) [V], which is a different reason.
- **Non-blocking** for these forms, because X-4 sits under "Not ARB items". It should become an ARB question before the S5 plan.

### 3.5 The new Principal forms P-7 … P-11
| Form | Business decision? | Wording | Options or gaps |
|---|---|---|---|
| **P-7** (unit ending in F1?) | Yes (scope) | Plain | Complete. Note that "the blueprint" here is a PROPOSED file (R3-13). |
| **P-8** (reinstatement or correction) | Yes | Plain | Complete. Add: "correction only" requires the historical-correction procedure that D-304 and D-337 (2) defer, so choosing it also commissions that design. |
| **P-9** (who reads an archived forum) | Yes | Plain | Complete. "Former members as at the end date" requires K-4 to answer for a day before the end, not only at τ [I]. Say so. |
| **P-10** (re-parenting in release 1) | Yes | Explain "re-parenting" in plain words: "moving a unit under a different parent unit" | Complete. |
| **P-11** (how D-145 is triggered) | Yes (it changes when D-145 takes effect) | **Too technical** ("ARB-1 (5) candidate (c) … (6) option (c)"). It is also circular: the ARB may choose (c) only with P-11, and P-11 is asked only if the ARB proposes (c). | **The back-dating question must be asked unconditionally** (R3-2). Add: "for a committee covering several units (joint committee), D-296 already says the matter waits." |
| **Still missing** | — | — | **Q-207** (R3-12); **confirm C-2** (MBR-044 limited by D-172) (R3-11). |

### 3.6 Part 5: F1 criteria (12)
- **Criterion 2, note "Ward 4 requires an act per P-6":** partly misleading.
  - The act is a placement act on a basis under D-79 / D-114, by a body made competent under D-172 (designation); D-167 means nobody may do it until designated.
  - P-6 does not decide that.
  - Add a **[U]** like criterion 3's: how a competent placing body exists in release 1.
- **Criterion 6, "A district moderator cannot moderate in Ward 4":** this conflicts with ARB-1 (5)'s own example of a ward forum "moderated by the district committee through a direct designation". Reword it as "a moderator of the District 2 forum", as in T1-7(r1).
- **Criterion 7:** the split between Organisation refusing (reading and posting denied) and T-1 `Refused` (posting denied, reading unaffected) is faithful (blueprint :123; M-TDD-01 §8 "any answer unavailable → deny") [V]. For completeness, add K-7 refused → posting denied, and AuthorityCheck `Unknown` → moderation refused (G-Q1 (c)).
- **Criterion 9, "one end-to-end test proves 1 … 8":**
  - it excludes the new criteria 11 and 12;
  - item 8 is conditional on P-7.
  - Reword it as "proves every criterion in F1's scope".
- **Criterion 3:** the [U] is correct and still open.

### 3.7 Part 3: sequence and slice steps
- **Wrong dependency:** S3-1d step 4 (T1-U1 … T1-U4) depends on the trigger choice and, under candidate (a), on S4's `UnitEnded` (step 10). Before S4 there is only the root unit, which never ends. If P-7 = No, the T1-U tests are not needed for F1 at all.
- **Missing gates in step 11 (S5):**
  - I-4 and membership entry (F1 criterion 1 needs a bound member);
  - P-9 when P-7 = Yes;
  - the Context Map act for any new Organisation query at τ (R3-6);
  - the X-4 ownership decision (§3.4).
- **Over-gating:** P-9 is listed as a gate on the S4 plan (step 5 and the "Order" line), but it is a Deliberation (S5) matter.
- **Lost carry-forward:** revision 2's S4 step ("ARB-3 guard first (RED), root unit from S4 + D-336") was dropped. D-336, the pre-registration date refusal deferred to S4, no longer appears anywhere in the package [V grep].
- **Step 1:** S3-1c has moved on since 20 November. D-339 (uncommitted) authorises a further re-review, so "acceptance" is still further off than the package suggests.
- **Rule catalogue:** ARB-1 (4)'s "parents later, when a rules capability is designed" should point to PBDIGIT-395 and to D-338, which is uncommitted: that is where "where the rules allow" will eventually be recordable.

---

## 4. Readiness per form

| Form | Readiness | Reason |
|---|---|---|
| **ARB-1** | **Needs correction** | (5): R3-1 … R3-4 and R3-7. (5)/(6): R3-5 and R3-6. (3): R3-8. (2): R3-9 and R3-10 (non-blocking). |
| **ARB-2** | **Ready to sign together with a corrected ARB-1, subject to the non-blocking notes** | Notes: R3-14; the dropped date definition; the `treeVersion` purpose; the integrity error labelled as a K-2 addition; "schema leaves room" weakened. (4) and its Context Map line ("Governance per ARB-1 (5)") depend on ARB-1. (7) needs R3-6 resolved. |
| **ARB-3** | **Ready** (no act needed) | `ArchitectureRatchetTest.php:155` loads the single `baselines/published-language.json` [V]. |
| **P-1** | **Form ready; not answerable until the first organisations are known** | BC-2 holds (`AdmitMemberHandler.php:41-62`; `Provenance::attested` is used only in `ProvenanceJson.php:103`) [V]. Minor: its "C-2 … also applies" sits badly with P-6's "not a choice" (R3-11). |
| **P-2** | **Ready** | The contradiction is verified: plan :47 (K-7 in S3-2) against :71 (S3-1d), where GQ-2 and GQ-3 require K-7 (blueprint :312-313) [V]. |
| **P-3a** | **Ready** | Plan PROPOSED (:5) [V]; I-3 accepted by D-327 (:2111) [V]. |
| **P-3b** | **Not answerable yet** | It waits for the corrected ARB-1. |
| **P-4** | **Ready to commission** | All seven questions are inside the form. |
| **P-5** | **Ready** (at the S5 plan) | — |
| **P-6** | **Needs correction** | C-2 row and label explanation (R3-11). G-3 needs a Q-207 form (R3-12). |
| **P-7** | **Ready** | Note R3-13. |
| **P-8** | **Ready**, with the note in §3.5 | — |
| **P-9** | **Ready** (only needed if P-7 = Yes) | — |
| **P-10** | **Ready**, after a plain-word gloss | — |
| **P-11** | **Needs correction** | Ask the back-dating question unconditionally (R3-2); plain wording; joint-committee note. |

---

## 5. Process

- **Commit `e8e10e409`** contains only the package file: `git show --stat`, 1 file, +293/−155 [V]. (The range `c93d62ee3..e8e10e409` also shows the F-01 re-review file, but that belongs to the intervening commit `74082f127`, not to this one [V].)
- The package file is unchanged since the commit (`git diff --quiet HEAD`) [V].
- **Other files:**
  - The many modified and untracked files in `git status` match Session A's S3-1c F-01 work and the later rule-catalogue commits (`bc97e04df`, `6902be2ba`).
  - The independent review file is untracked, as the package says.
  - `.claude/sessions/2026-11-20.md` was last written at 17:04 on 20 November, after the 16:51 commit. Its package line (:41) describes revision 1 only. Who wrote the later change cannot be established from git: **[U]**, but nothing in it concerns revision 3.
  - I found no evidence that the author changed any other file for revision 3 [I].
- **The End-of-Commission checklist** (session log) was not run for revision 3. The package explains why (Session A's files) [R]. That remains a recorded process gap, not a defect of the forms.
- **QA-11.** QA-11 is the roadmap item requiring independent review of self-authored work.
  - I am the same model family as the author (Claude Opus 5.5), in a fresh context with no access to the authoring conversation.
  - **Mitigation:** every load-bearing claim above was re-checked in code or records this session. Several of revision 3's verified-labelled claims are false or incomplete: R3-1, R3-11, R3-13, R3-14, R3-15. Its [R] claim about `GovernanceRecordDecoder.php:154` is in fact true [V].
  - **Not a substitute:** a human or a different model family should review ARB-1 and ARB-2 before the ARB signs them.

---

## Verdict

**Revision 3 needs the corrections in §1 before the forms are signed.** The blocking items are R3-1 … R3-8, R3-11 and R3-12.

In plain words:
- **What is fixed:** the package now correctly says that a committee must end with its unit (D-145). It also asks you most of the business questions it used to decide silently (P-7 … P-10). Most Principal forms can be signed: P-2, P-3a, P-4, P-5, P-7 … P-10, and P-1 once you know your first organisations.
- **Why the ending rule still does not work:** the proposed ways of making a committee end with its unit do not work with rules already decided and already built.
  - The system already has the "end with the unit" step, unused, and it deliberately waits for a joint committee (D-296).
  - Every Governance record needs a named registrar.
  - A late end is refused whenever anything later was already recorded (D-304).
  - "Fix it afterwards" is not allowed (D-337).
  - The likely right answer, recording the committee's end together with the act that closes the unit, is not offered.
- **Two other parts of ARB-1 are inconsistent:** its recommended "as known at" rule contradicts its own safety net, and the "district designation" clarification (V-1) could be read as letting a district moderator cover a ward.
- **On your side:** P-6 misstates what is still open for you on automatic placement (C-2). It also asks you to answer Q-207 first without giving you a form for it. P-11 must ask, whatever the ARB chooses, whether a unit's end may ever be back-dated.

Once these are corrected, ARB-1 and ARB-2 can be signed together, followed by P-3b and P-6.

**Traceability:** D-14, D-22, D-53, D-71, D-114, D-145, D-148, D-150, D-152, D-160, D-161, D-163, D-167, D-172, D-177, D-207/Q-207, D-209, D-215, D-216, D-217, D-220, D-276, D-291, D-295, D-296, D-297, D-301, D-304, D-327, D-333, D-336, D-337/D-338/D-339 (uncommitted).
- **Code:** `Organ.php`, `Position.php`, `OrganEndEffect.php`, `DetachUnitHandler.php`, `StartTenureHandler.php`, `RecordResolutionHandler.php`, `CreatePositionHandler.php`, `PositionKindInput.php`, `PositionKind.php`, `UnitRef.php`, `UnitsAsAt.php`, `GovernanceUnitOfWork.php` (uncommitted), `Recording.php`, `RecordingAuthorityPort.php`, `RecordingAct.php`, `EndTenure.php`, `ApplicationRefusal.php`, `GovernanceRecordDecoder.php`, `AdmitMemberHandler.php`, `Member.php`, `ArchitectureRatchetTest.php`.
- **Documents:** S3-1 plan :27-50, :71; I-4 plan :40-56; blueprint :71-125, :278, :311-313; M-TDD-01 :59-61, :135-139, :197-213, :342; tactical model :44-50, :1429, :1445-1446; Revision 1.3 :140, :496, :1085-1096, :1106, :1188; thin slice :113, :165-167; forum design :118-124; proposals `2026-11-20-forum-delivery-story-and-architecture-direction.md` :5, :631.
