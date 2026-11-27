# Independent delta review: S-2a-2 (G-4 read side), rev 4 of the discovery report and candidate plan, and register §11.213 (D-403 … D-408)

*Commissioned by Session A on the Principal's instruction (2026-11-27) and carried out by a fresh, read-only agent that wrote none of the reviewed documents. Saved by Session A, unchanged in substance.*

## A. Identity
- **Date:** 2026-11-27.
- **Role:** independent, read-only reviewer (DDD and Hexagonal architecture; Laravel, PHP, PostgreSQL). Did not write the documents under review.
- **Repository:** `election-flow-updated`, HEAD verified as `46d9b21cd`.
- **Commits examined:**
  - `46d9b21cd`, the subject (three files);
  - `b472495ca` (rev 2) as the diff base;
  - `60d6981f8`, the architecture challenge: its §E, §F, §H and §K were checked against rev 3 and rev 4.
- **Documents examined:**
  - `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (rev 4);
  - `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (rev 4);
  - `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`: §11.213, line 2330, D-294, D-356;
  - `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-principal-decision-brief.md` §5 and §11;
  - `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v4.1-candidate.md`.
- **Source examined:**
  - `AuthorityAnswer.php`, `FunctionalOfficeAuthorityCheck.php`, `BasisKind.php`, `Day.php`, `Resolution.php` (`record`, `correct`), `CompetenceEvaluation.php`, `KnowledgeBoundaryQuery.php`, `AuthorityVerdict.php`, `RegisterAttestation.php`;
  - `FunctionalOfficeAuthorityCheckTest.php`, `PostgresFunctionalOfficeAuthorityTest.php`, `PostgresParticipationRuleTest.php`.
- **Tests run:** one existing unit suite, read-only: `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php` → **OK (19 tests, 50 assertions)**. This confirms only that the current baseline is green. **No PostgreSQL or Architecture suite was run.**
- **Reviewer status:** a same-model-family AI reviewer (Claude). Not a human or external review; not acceptance; not a GO.

## B. Verdict
**READY WITH NON-BLOCKING FINDINGS.**

**What holds:**
- **The decisions are faithful.** D-403 … D-408 record PD-1 … PD-6 faithfully. The additions are explanatory only; nothing is weakened. One interpretive qualifier should be made explicit (R4-2).
- **The register diff is clean:** only §11.213 is added and the "Next free" line changed; no existing row was altered.
- **The PQ-2 claim is sound:** S-2a-2 compares ordinals within one ordinal space and echoes the caller's value, and no conversion exists in code.
- **The `basisKind` caller inventory is correct:** exactly two callers (`:91`, `:124`), mapped correctly, with no consumer outside Governance.
- **The S-5 prerequisite** is stated in four places and cannot easily be lost.

**What remains is all fixable in text before or at plan acceptance:**
- stale rev-3 option language in the C-2 algorithm and failure table (R4-1);
- one undisclosed interpretation of "non-null `basisKind`" (R4-2);
- a factory-shape gap introduced by the plan's own compatibility approach (R4-3);
- PD-4 rules 5, 8 and 9 without a test or docblock obligation (R4-4);
- inaccuracies in the header and in §14 (R4-5, R4-6).

**None of these is a BLOCKER.** R4-1 and R4-3 should be corrected before the GO, so that the implementer does not have to resolve them.

## C. Findings
| ID | Severity | Where | Issue | Evidence | Recommendation |
|---|---|---|---|---|---|
| R4-1 | MINOR | discovery §5.3 step 4 and step 6, the reason table, §6, §7 rows 12 and 17, §8 | **Rev-3 option language survives in the contract after the decisions:**<br>• §5.3 step 4 still says "**PD-4 (b), proposed:** … `before-decision`";<br>• §5.3 step 6 says "**Conflict refusal:** under PD-1 B, or the PD-1 sub-question → see §9". **That keeps a conditional conflict-refusal step inside C-2's algorithm, although D-403 says C-2 does no conflict detection in S-2a-2**;<br>• the reason table, §7 row 17, §7 row 12 ("detectable under B"), §6 ("one repository method under B") and §8 ("unless PD-1 B") use the same stale labels;<br>• §7 row 11 labels an Authorised answer "(no conflict)", which reads like the no-conflict claim D-403 forbids | discovery lines 149–150, 155, 168, 229, 261, 266, 274; D-403 (register :2490) | **Rewrite:**<br>• §5.3 step 4 as "PD-4 rules (3) and (4), decided (D-406)";<br>• "PD-4 (b)" as "D-406 (4)" throughout;<br>• §7 row 11 as "Authorised (cited part only; no conflict check)".<br>**Delete** step 6, or replace it with "no conflict detection (D-403)".<br>**Reduce** the A / B conditionals in §6, §7 and §8 to the A′ outcome |
| R4-2 | MINOR | discovery §9.1 PD-2, §5.4; plan §4; D-404 | **"Non-null `basisKind`" is narrowed without saying so.**<br>• §9.1 records PD-2 as an "explicit, **non-empty** `basisKind`", and §9.2 option i-b said "a **non-null** `basisKind`", both unqualified.<br>• §5.4 and plan §4 make it **null on `Unknown` and `NotAuthorised`**; D-404 says "set on every Authorised answer".<br>**A reasonable, probably necessary reading** (no value fits `boundary-not-closed`), **but it narrows the literal text, and neither D-404 nor §9.1 discloses it as an interpretation.** It also discards a known basis on, for example, C-2's `attestation-does-not-match` and `part-not-yet-in-effect`, where the organ part was read | discovery :176, :285, :295; plan :48; register :2491 | **State in §9.1 and plan §1** that "non-null" means non-null on every Authorised answer and null otherwise. **Have the Principal confirm this at plan acceptance**, as a note to D-404 or in the acceptance decision |
| R4-3 | MINOR | plan §4 (`AuthorityAnswer` and compatibility rows); discovery §5.4 compatibility paragraph | **`authorised(...)` gains a required `AuthorityBasisKind` argument, but nothing stops a caller passing `OrganPart`.**<br>• That would produce a tenure-shaped answer (`tenureRef` and `positionRef` set, organ fields null) labelled `organ-part`.<br>• Option i-b's own text says "each factory fixing which fields are set"; a free kind parameter does not.<br>• No test covers it | `AuthorityAnswer.php:34-37` (the current factory); discovery :191-195, :295 | Keep the explicit kind (PD-2: no inference), **and either:**<br>• have `authorised()` refuse `OrganPart` with `\InvalidArgumentException`;<br>• or replace the parameter with two explicit factories, `authorisedByTenure` and `authorisedByRegistrarRecord`.<br>Add one test to step 18 |
| R4-4 | MINOR | plan §7 (docblock obligations), §8, §9; discovery §5.3, §7 rows 18 and 20 | **PD-4 rules 5, 8 and 9 have no test or docblock obligation.**<br>• **Tested:** rules 1, 2, 3, 4 and 7 (step 12, including `before-decision`; steps 13 and 15).<br>• **In the §7 table only, untested:** rule 5 (no upper bound in Governance) and rule 8 (repeated answers allowed).<br>• **Nowhere:** rule 9 ("Governance never claims to enforce downstream temporal rules") is in no docblock obligation (plan §7 lists three) and no test | plan :84-89, :105, :119-134; discovery :267-269 | **Add to step 12:** a far-future d (for example 10⁶) that is still Authorised, and an identical second call that is Authorised again.<br>**Add to the C-2 docblock obligations in plan §7:** rule 9, and rule 6 ("the consumer must bound d above") |
| R4-5 | MINOR | discovery header "Baseline"; §1 | **Stale state:**<br>• the header and §1 still say "head `60d6981f8`" and "Next free numbers: decision D-403";<br>• the header says "Rev 3 of both documents is uncommitted".<br>**After `46d9b21cd`:** the next free number is D-409, and both revisions are committed | discovery :10, :14, :17; register :2497 | update to "next free D-409; rev 3 and rev 4 committed in `46d9b21cd`", or label the block "state at rev-3 authoring" |
| R4-6 | MINOR | discovery §14, rows "No production implementation" and "every PD reflected consistently" | **Inaccurate self-challenge claims:**<br>• **"Only the two S-2a-2 documents changed"** is untrue for the commit: the register also changed, legitimately (D-403 … D-408);<br>• **"Every PD is reflected consistently"** missed R4-1 (the stale PD-1 B and PD-4 (b) text) and R4-2;<br>• **a wording conflict:** §5.4 says "the existing tests stay as they are", but plan step 18 adds `basisKind` assertions to them. The intended meaning is "existing assertions unchanged" | discovery :196, :352, :362; plan :111; `git show --stat 46d9b21cd` | **Correct** the two §14 rows. **Reword** §5.4 as "existing assertions unchanged; `basisKind` assertions added (step 18)" |
| R4-7 | MINOR | discovery §5.1, "Publication" paragraph | **A stale condition:** "plus the basis-kind enum **if PD-2 adopts one**". PD-2 is decided, and plan §4 introduces `PublishedLanguage\AuthorityBasisKind`. The future obligation under D-408 should name it unconditionally | discovery :122; plan :47 | list `PublishedLanguage\AuthorityBasisKind` unconditionally |
| R4-8 | OBSERVATION | D-406 (PQ-2 bullets); plan §11, §17 | **The S-4 dependency is stated only indirectly.**<br>• D-406 records "recording PQ-2 is a prerequisite of PL-13 P3 **and S-4**". PL-13 plan v4.1 names P3 only; the S-4 part is the author's derivation. **It is correct:** S-4 must turn Membership's `at` (1970 epoch) into a Governance ordinal.<br>• **S-4 actually depends on P3 being *delivered*** (the conversion, D-356), not merely on PQ-2 being recorded. Plan §11's S-4 list does not say so; discovery §6 item 4 only implies it | register :2493; PL-13 plan v4.1 :24, :243 ("PQ-2 … needed before P3"); discovery :110-112, :239 | add "S-4 requires PL-13 P3 (the conversion)" to plan §11 and §17. The register needs no change |
| R4-9 | OBSERVATION | plan §4 (`day`, `decisionDay`, `effectiveDay`) | **The meaning of the published ordinals depends on PQ-2.**<br>• S-2a-2's comparisons do not depend on the origin, but publishing three int ordinals means their meaning to a consumer does.<br>• **No current risk:** there is no consumer until S-4, which needs P3 anyway.<br>• **The risk is a docblock that states an origin** (for example "days since 0001-01-01"), which would informally record PQ-2 | discovery :106; challenge PAF-6; `Day.php:7` (no origin stated) | the docblock should say "Governance `Day` ordinal (D-294); conversion only via PL-13", and assert **no origin** until PQ-2 is recorded |
| R4-10 | OBSERVATION | plan §4 (`AuthorityAnswer` docblock), §7 | **"The closed reason set" is ambiguous in the shared type.** `AuthorityAnswer` is shared with the editor check, whose reasons differ: `no-valid-term`, `part-does-not-designate-an-editor`, `part-designates-another-appointment`, and `history-not-kept` in the docblock. The existing docblock is already incomplete | `AuthorityAnswer.php:11-14`; `FunctionalOfficeAuthorityCheck.php:94-121` | document the closed set **per question**: C-2's set in the C-2 docblock. The editor set is out of scope |
| R4-11 | OBSERVATION | D-404 / the plan §4 enum | **The enum names are lopsided:** `tenure` names only "a term whose basis is a resolution part", yet `registrar-record` answers are also tenures (`tenureRef` set at `:91`). **The values are decided (PD-2)**, so this is no fidelity issue, only a reading risk | `FunctionalOfficeAuthorityCheck.php:91`, `:124` | the guide states each value's meaning precisely. No change to the decision |

## D. Decision fidelity
| Decision | As stated by the Principal | As recorded | Faithful? | Note |
|---|---|---|---|---|
| D-403 (PD-1 A′) | citation-specific; D-397 and TC-9 unchanged; a Governance by-package read is a prerequisite of S-5; C-2 does no conflict detection | the same, plus:<br>• the consequence ("Authorised" never means "no conflict exists");<br>• "S-5 must not be authorised for execution before that capability exists";<br>• the sub-question deferred to that slice | **Yes** | the additions restate the consequence and sub-question from the option text (§9.2). Nothing is narrowed |
| D-404 (PD-2 I-b) | extend `AuthorityAnswer` with an explicit, non-empty `basisKind` (tenure / registrar attestation / organ part); no parallel type; no overloading | `tenure` / `registrar-record` / `organ-part`; "set on every Authorised answer"; no inference; no overloading; compatibility at the two call sites | **Yes, with a qualifier** | **The renaming is disclosed and preserves the meaning** (domain `BasisKind::RegistrarRecord`, D-148). **"On every Authorised answer" narrows "non-null" without saying so** (R4-2). "Existing values unchanged" is an addition consistent with the plan |
| D-405 (PD-3 A) | gap → Unknown / `competence-undetermined`; the reason preserved; transient and permanent marked | the same, plus:<br>• contradiction → NotAuthorised;<br>• a closed reason set;<br>• S-4 carries the reason unchanged; fail-closed;<br>• "the S3-1d-2 editor check's mapping is not changed" | **Yes** | **The last sentence is an added non-change statement**, consistent with the "observation" disposition in §9.2.<br>**The transient/permanent split matches the model:** a correction keeps the evaluation's kind (`CompetenceEvaluation::withCorrectedCitation` keeps `$this->kind`), so a recorded gap stays a gap; the boundary state is transient |
| D-406 (PD-4 rules 1–9) | d = `evaluatedFor`, echoed; d ≥ the effective day; d ≥ the decision day; no Governance upper bound; the consumer imposes its own; no reference-date comparison; repeats allowed; never claim downstream enforcement; the PQ-2 origin to be verified, not invented | rules (1)–(9) in order, plus the PQ-2 note: approved, unrecorded, not converted; a prerequisite of P3 and S-4 | **Yes** | **Explanatory additions:** rule (6)'s "for Membership, D-205 (1)" and rule (8)'s "duplicates prevented by consumer add-only rules".<br>**The "S-4" prerequisite is the author's derivation** (R4-8).<br>**The origin is not invented:** option A is cited only as approved and unrecorded |
| D-407 (PD-5 A) | the sitting reference only | `SittingRef::ref` only, with explicit exposed and not-exposed lists | **Yes** | the lists match the §5.2 option (a) text |
| D-408 (PD-6 B) | no published-language baseline change in S-2a-2 | the same; the first importing slice lists the types; A-3 enforces it; no Domain type is ever listed | **Yes** | — |

**General:**
- **Numbering:** D-403 … D-408 are contiguous, and "Next free: D-409" is correct.
- **Authorisation:** the section preamble states "None of these accepts the S-2a-2 plan or authorises its implementation". It is not repeated in each row, but it covers all six.
- **The register diff** shows exactly one removed line: the old "Next free: D-403."

## E. Verified with no finding
- **The commit:** exactly three files. No `/home/`, `/tmp/` or e-mail domain appears in the file contents; the author's e-mail is in the commit metadata only.
- **`authorised()` callers:** exactly `FunctionalOfficeAuthorityCheck.php:91` (the registrar record, `recorded-from-evidence`, null r and p) and `:124` (the designate-editor resolution part → `tenure`).
- **No consumer outside Governance:** imports of `AuthorityAnswer` are limited to Governance code and Governance tests.
- **Rule-effect terms:** `BasisKind::RuleEffect` falls to `basis-not-established` → Unknown (`:93-94`). The §14 claim is true.
- **The domain `BasisKind`** is `resolution-part`, `rule-effect`, `registrar-record`, as P-17a states.
- **The existing test assertions** (`FunctionalOfficeAuthorityCheckTest.php:160-165, :253-256`; `PostgresFunctionalOfficeAuthorityTest.php:111-113, :123`) do not reflect on the shape of `AuthorityAnswer`. **Step 18 is a genuine RED:** a `basisKind` assertion fails until the factory change.
- **P-17 (PQ-2) is accurate:**
  - `Day.php` states no origin and refuses negative ordinals;
  - the brief's §5 gives option A, "1 January of year 1" (719 162 days to 1970);
  - register :2330 says "not recorded here";
  - plan v4.1 says "APPROVED, UNRECORDED … needed before P3";
  - D-356 says "no informal or temporary date conversion";
  - no `CalendarDate` → `Day` code exists (grep: `CalendarDate` appears only in the Organisation calendar, and in `RegisterAttestation`'s format check).
- **The claim "compares and echoes only, so PQ-2 does not block S-2a-2" is sound:**
  - the stored decision day and `effectiveOn` are `Day` ordinals (`Resolution.php:32`, `Part`);
  - the caller's d is in the same space;
  - the only origin-linked assumption, non-negativity, is guarded by STOP §15.
- **The S-5 prerequisite** is stated in D-403, plan §2, §5, §11, §16 and §17, and discovery §4.3, §6 and §9.1.
- **The challenge's §K items are addressed in rev 3 and rev 4:**
  - PD-1 as A / A′ / B, with the U-1 brief quoted and TC-9 #1 unchanged;
  - the d echo, the `evaluatedFor` mapping, `ruleDocumentFingerprint`, the discriminator;
  - the decision-day lower bound, with the upper bound handed to S-4;
  - F-D, F-E, F-G (`KnowledgeBoundaryQuery` :26 and :36 verified; 52 lines), F-H, F-I;
  - the §H tests: constructor dependencies, C-1/C-2 consistency, a C-2 value guard, the asserted PostgreSQL round trip, `before-decision` in step 12, a negative day in step 3, `counts()`;
  - the additional STOP condition.
- **No smuggled scope:** the asserted-part seed helper and the `AuthorityBasisKind` enum are required by challenge §H and by D-404 respectively.
- **The plan is coherent:**
  - steps 1–24 are numbered consistently;
  - §18 sequences steps 1–18 as unit tests, 19–23 as PostgreSQL tests and 24 as the planted fault;
  - every invariant I-1 … I-13 has a step in §9.
- **No passage in rev 4 authorises implementation.** Plan §1 and §16–§19 require plan acceptance and an explicit GO.

## F. Could not verify
- **The Principal's exact PD-1 … PD-6 wording of 2026-11-27** (conversation, not in the repository). Fidelity was judged against the decisions as stated in the commission and in discovery §9.1 and §9.2.
- **PostgreSQL behaviour:** the head-row write, the `counts()` exclusions, the open-transaction `LogicException`. No PostgreSQL or Architecture suite was run.
- **The TC-9 and U-1 brief wording:** taken from the discovery's §2 quotations; the source documents were not re-read.

## G. Repository safety
- **Changes:** none. No file was created, modified, staged or committed, and no git write command was run.
- **Data:** no database was touched, and `.env` was not read.
- **Commands used:** `git rev-parse`, `git show`, `git diff`, `grep`, `sed`, `cat`, `find`, `wc`, `ls`, and one read-only PHPUnit unit run (no configuration, no database).
- **Other sessions' uncommitted files** were left untouched.

*A same-model-family AI reviewer (Claude). Not a human or external review; not acceptance; not a GO.*
