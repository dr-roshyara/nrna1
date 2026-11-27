# Independent verification: S-2a-2 (G-4 read side), rev 5 (commit `89485d49a`)

*Commissioned by Session A on the Principal's instruction (2026-11-27) and carried out by a fresh, read-only agent that wrote none of the reviewed documents. Saved by Session A, unchanged in substance.*

## A. Identity
- **Date:** 2026-11-27.
- **Role:** an independent, read-only verifier (DDD and Hexagonal architecture; Laravel, PHP, PostgreSQL). Wrote none of the documents under review.
- **Repository:** `election-flow-updated`, HEAD verified as `89485d49a`.
- **Commits examined:**
  - `89485d49a`, the subject;
  - `fb3b83388`, the delta review;
  - `46d9b21cd` (rev 3 and rev 4, D-403 … D-408), as the diff base.
- **Documents examined (in full):**
  - the discovery report `docs/publicdigit/architecture/reviews/2026-11-26-fwj-s2a-2-g4-read-side-discovery-and-contract.md` (459 lines);
  - the plan `docs/plans/20261126-2255-first-working-journey-s2a-2-g4-read-side-plan.md` (249 lines);
  - the delta review `docs/publicdigit/architecture/reviews/2026-11-27-fwj-s2a-2-rev4-delta-review.md`;
  - the register §11.213 (D-404 and D-406 rows; the "Next free" line).
- **Source examined:**
  - `PublishedLanguage/AuthorityAnswer.php`;
  - `FunctionalOfficeAuthorityCheck.php` (all of it);
  - `Domain/Organisational/BasisKind.php`;
  - `Domain/Organisational/Day.php`;
  - `KnowledgeState.php`;
  - `FunctionalOfficeAuthorityCheckTest.php` (lines 158–166 and 250–258);
  - a grep for `::authorised(` across `app/` and `tests/`.
- **Tests run:** one read-only unit suite, `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php` → **OK (19 tests, 50 assertions)**. This shows only that the baseline is green. **No PostgreSQL or Architecture suite was run.**
- **Reviewer status:** a same-model-family AI reviewer (Claude). Not a human or external review; not acceptance; not a GO.

## B. Verdict
**READY WITH NON-BLOCKING FINDINGS.**

**Every Principal Rev 5 requirement is met in substance, in the live contract and in the plan:**
- **No conflict step in C-2:** an "Authorised" answer is never a no-conflict statement, and the S-5 prerequisite is stated.
- **The R4-2 interpretation** is recorded without touching D-404.
- **Approach A** has a guard, an invariant (I-14) and a test.
- **PD-4 rules 1–9** are each covered: rules 5 and 8 by tests, rules 6 and 9 by docblock obligations.
- **The published types:** `AuthorityBasisKind` is listed unconditionally.
- **S-4** depends on P3 being delivered.
- **The contract states no day origin.**
- **C-2 has its own reason set.**
- **The three basis-kind values are defined.**
- **The source-code facts** the documents rely on are correct.
- **The commit** touched exactly the two files, and the register is byte-identical to `46d9b21cd`.

**What remains is small textual work:**
- stale "rev 4" references in the plan (V5-1);
- an incomplete list of the editor check's reasons in the discovery report (V5-2);
- an invariant (I-15) that says "identically" where its own test, correctly, allows `closedThrough` to differ (V5-3);
- two minor leftovers from the option era (V5-4, V5-5).

None of these changes the design or blocks plan acceptance. **V5-1 and V5-2 are worth fixing before acceptance so that the accepted text is accurate.**

## C. Requirement by requirement
| Req | Requirement | Met? | Evidence | Note |
|---|---|---|---|---|
| R4-1 | Citation-specific only; no PD-1 B or PD-4 (b) conditionals in the live contract; never "Authorised = no conflict"; S-5 prerequisite | **Yes** (residue noted) | discovery :147–170 (no conflict step; "never means that no conflicting attestation exists"); :272 (Infrastructure: "D-403: no by-package repository method"); :305–306; :319; plan :33, :65, :99, :173 | **A grep of both files** finds "PD-1 B", "under B", "unless PD-1", "PD-4 (b)" and "(3)(b)" only in the historical §9.2, §13 and §14, and in the §15/§16 meta-text.<br>**Residue:** the §6 diagram's `[+ by-package read: PD-1]` (:263) and "A race under any option" (:307); see V5-4 |
| R4-2 | `basisKind` non-null on every Authorised answer, null otherwise; no inference; no default; D-404 not modified; no field discarded | **Yes** | discovery :199, :213–217, :328–332; plan :9, :52; step 18 (`unknown()` / `notAuthorised()` → null) | **D-404 is unchanged:** the register diff is empty, and register :2491 still says "set on every Authorised answer" |
| R4-3 | A structural safeguard; its justification; a test; a test-first order; the compatibility scope; no unrelated consumer change | **Yes** | discovery :229–238; plan :52–53, I-14 (:86), step 18 (:124), matrix (:148), STOP (:203) | **The callers, verified by grep:** `AuthorityAnswer::authorised` only at `FunctionalOfficeAuthorityCheck.php:91` and `:124`. The other `::authorised(` hits are `RecordingAnswer`, a different type.<br>**The constructor is private** (`AuthorityAnswer.php:20`), so the factories really are the only way in.<br>**Approach A is soundly justified over B:** the same guarantee, with fewer call-site changes.<br>See V5-6 on the test order |
| R4-4 | PD-4 rules 1–9 represented; rules 5 and 8 tested; rules 6 and 9 in docblocks; no Governance upper bound | **Yes** (a wording issue) | discovery :156–176, :312, :314; plan I-15 (:87), step 12 (:118), §7 (:101–102) | **The repeated-call test is well specified:** it expects equal fields except `closedThrough`, "read afresh". **I-15's "answers identically" contradicts that** (V5-3). Rules 1–4 and 7 are preserved (steps 12, 13, 15) |
| R4-5 | Baseline and revision information correct | **Partly** | discovery :10, :13–17 (correct: `fb3b83388`, D-409, `46d9b21cd`; the historical heads labelled) | **The plan still reads "rev 4" in places:**<br>• :18 "discovery report … (rev 4) … self-challenge (§14)";<br>• :24 "Optional first: a fresh delta review of rev 4";<br>• :249, the traceability line, says "discovery report rev 4" and omits `fb3b83388`.<br>See V5-1. The discovery header's "rev 5 is uncommitted" (:10) was correct at authoring, and is now superseded by `89485d49a` |
| R4-6 | The self-challenge reflects rev 5 and is accurate | **Yes** (one caveat) | discovery §14 (:408–413, labelled historical, with its two errors stated); §16 (:445–457); §5.4 (:235) | **The §16 claims hold** on my grep. That includes the search claim: hits only in §9.2, §13 and §14, plus the meta-text in §15 and §16 themselves. "No tests run", "not independent" and "the register is not changed in rev 5" are all true.<br>**Caveat:** the search terms did not cover the §6 diagram wording (V5-4) |
| R4-7 | `AuthorityBasisKind` listed unconditionally; D-408 preserved | **Yes** | discovery :122–130; plan :170 | "No baseline change in S-2a-2", "the first importing context lists", "no Domain type is ever listed" and "A-3 enforces" are all present |
| R4-8 | S-4 requires the **delivery** of PL-13 P3; D-406 unaltered; P3 not implemented | **Yes** | discovery :284, :367; plan :169, :222 | **No conversion is in scope** (plan §4). Discovery §10 (:356) and plan risk :214 still say only "recorded before … S-4": weaker, but not contradictory |
| R4-9 | No day origin stated as a contract or in a docblock | **Yes** | discovery :106, :111, :240–242; plan :52 | **"1 January of year 1" and "719 162" appear only in the VERIFIED fact P-17** (:61), framed as an "approved, unrecorded" decision-record fact. STOP :201 cites "option A of the PL-13 brief §5" without stating a date. **Acceptable** |
| R4-10 | C-2 has its own closed reason set (transient/permanent); no universal set; the editor reasons unchanged | **Partly** | discovery :178–192; plan :92–94 | **The design is correct, but the cited list of editor reasons is incomplete:** it omits `part-not-yet-in-effect`, which the editor check returns at `FunctionalOfficeAuthorityCheck.php:108` (V5-2) |
| R4-11 | Precise definitions of the three values in domain terms; `registrar-record` = a D-148 record; D-404 unmodified | **Yes** | discovery :219–227, :243 | **Verified:**<br>• `:91` passes `$term->id->value()` as `tenureRef`, so a registrar answer carries a tenureRef;<br>• `:124` is the resolution-part path;<br>• `BasisKind` is `resolution-part` / `rule-effect` / `registrar-record`;<br>• RuleEffect falls to `basis-not-established` at `:93–94` → Unknown |

## D. Findings
| ID | Severity | Where | Issue | Evidence | Recommendation |
|---|---|---|---|---|---|
| V5-1 | MINOR | plan §1 :18, :24; §16 :215; traceability :249 | **The plan's revision metadata was not carried to rev 5:**<br>• "Basis: discovery report … (rev 4) … self-challenge (§14)" should be rev 5, with the self-challenge in §16;<br>• "Optional first: a fresh delta review of rev 4" is done (`fb3b83388`), and contradicted by §18 step 3 and §19;<br>• the traceability says "discovery report rev 4" and lists only the reviews `f3489aff3` and `60d6981f8`, not `fb3b83388`;<br>• the risk mitigation "record it in the register with PD-1 … PD-6" is done (D-403) | the plan lines cited; discovery :9 says the plan is rev 5 | update the four lines: rev 5 and §16; remove or mark "done"; add `fb3b83388` and D-403 |
| V5-2 | MINOR | discovery §5.3 :179 | **The editor check's reason list is presented as complete, but omits `part-not-yet-in-effect`.**<br>• It also omits `history-not-kept`, which is in the `AuthorityAnswer` docblock but unreachable through `asKnownNow` (P-3).<br>• This blurs the R4-10 point: **the editor check and C-2 share the string `part-not-yet-in-effect`** | `FunctionalOfficeAuthorityCheck.php:108` (`return 'part-not-yet-in-effect'`); `AuthorityAnswer.php:13–14`; `KnowledgeState.php:18` | **Add** `part-not-yet-in-effect`. **Note** `history-not-kept` as in the docblock but unreachable via `asKnownNow`. **Optionally** note that a reason string's meaning is scoped to the question that produced it |
| V5-3 | MINOR | plan I-15 (:87) vs step 12 (:118) | **The invariant claims more than its test proves.** I-15 says "an identical repeated question answers identically", but step 12 correctly expects equal fields **except `closedThrough`** (read afresh) | plan :87, :118 | reword I-15: "… answers Authorised again with the same fields, apart from `closedThrough`" |
| V5-4 | OBSERVATION | discovery §6 :263; §7 row 13 :307 | **Option-era residue outside the self-challenge's search terms:**<br>• the dependency diagram reads `published C-1 [+ by-package read: PD-1]`, which can be read as part of the S-2a-2 interface;<br>• "A race under any option" refers to the old options | the discovery lines cited | label the bracket "(a separate Governance slice before S-5, D-403)"; say "a race regardless of conflict detection" |
| V5-5 | OBSERVATION | discovery §10 :356; plan §16 :214 | **An uneven statement of the S-4 dependency.** "PQ-2 … must be recorded before P3 and S-4" is the weaker form; §6 item 6, §11(a) and plan §11 / §17 correctly say that S-4 needs P3 **delivered**. No contradiction | the lines cited | optionally add "and P3 delivered before S-4" |
| V5-6 | OBSERVATION | plan step 18 :124 vs step 15 :121 | **Not every step-18 assertion is a RED.**<br>• Step 15, an earlier GREEN, already needs `authorisedByPart` and `basisKind` = `organ-part`.<br>• So step 18's "`authorisedByPart` gives `organ-part`" is already green when step 18 starts.<br>• **Step 18's genuine RED items** are the `basisKind` assertions on the existing tests and the `OrganPart` refusal.<br>• The plan's discipline, "RED shown before each GREEN", could therefore be misreported | plan :104, :121, :124 | state that step 18's RED consists of the `basisKind` assertions on the editor answers and the refusal test; the `authorisedByPart` assertion re-checks step 15 |

## E. Verified with no finding
- **Commit scope:** `89485d49a` touches exactly the two named files (+66 and +176 lines). `git diff 46d9b21cd 89485d49a` on the register is empty, and "Next free: D-409" (register :2497) is unchanged.
- **D-404 and D-406** match the register text (:2491, :2493). The documents restate rules (1)–(9) faithfully (discovery :338; plan :101–102).
- **Path hygiene:** no `/home/`, `/tmp/` or e-mail domain appears in the file contents; the author's e-mail is in the commit metadata only.
- **`AuthorityAnswer` facts are accurate:**
  - nine properties and a private constructor;
  - the signature `authorised(?int, string $tenureRef, string $positionRef, …)` (`AuthorityAnswer.php:33`);
  - `unknown()` and `notAuthorised()` take only a reason.
- **The cited test lines are accurate:** `FunctionalOfficeAuthorityCheckTest.php:158–165` (the resolution-part values) and `:252–255` (`recorded-from-evidence`, null `resolutionRef`) assert values, not the type's shape. The suite is green.
- **`Day.php`:** no origin is stated (docblock :7), and negative ordinals are refused (:12–13). Consistent with P-17 and I-12.
- **The boundary reason strings** `boundary-not-closed` and `history-not-kept` exist (`KnowledgeState.php:17–18`).
- **The plan's structure is consistent:**
  - I-1 … I-15 each map to steps in §9;
  - acceptance criterion §14 cites I-1 … I-15;
  - steps 1–24 are sequenced in §18 (1–18 unit, 19–23 PostgreSQL, 24 planted fault);
  - the STOP conditions cover another `authorised()` caller and any S-4, S-5 or by-package need.
- **No scope is smuggled in:**
  - no port, migration, binding or baseline change;
  - the conversion (P3) and conflict detection are excluded;
  - the only new test helper is the asserted-part seed, justified in rev 3.
- **Nothing authorises implementation:**
  - the plan is marked "CANDIDATE … NOT AUTHORISED" (:4);
  - §18 and §19 leave verification, acceptance and the GO unchecked;
  - the discovery's "READY FOR PRINCIPAL PLAN ACCEPTANCE" is explicitly a readiness verdict (:361).
- **The C-2 docblock obligations** include the no-conflict statement (D-403), rule 6 and rule 9, and acceptance criterion :190 checks for them.

## F. Could not verify
- **The Principal's Rev 5 instruction and the R4-2 confirmation** (conversation, not in the repository). They were taken from the commission text and the documents' own statements.
- **PostgreSQL behaviour and the Architecture guards:** the boundary-close writes, the `counts()` exclusions and the open-transaction `LogicException`. No PostgreSQL or Architecture suite was run.
- **The PL-13 brief §5 wording and plan v4.1 line numbers** cited in P-17. They were not re-read this round: the delta review verified them at `fb3b83388`, and the documents have not changed since.

## G. Repository safety
- **Changes:** none. No file was created, modified, staged or committed, and no git write command was run.
- **Data:** no database was touched, and `.env` was not read.
- **Commands used:** `git rev-parse`, `git show`, `git diff`, `git log`, `grep`, `sed`, `cat`, `wc`, and one read-only PHPUnit unit run (no configuration, no database).
- **Other sessions' uncommitted files** were left untouched.

*A same-model-family AI reviewer (Claude). Not a human or external review; not acceptance; not a GO.*
