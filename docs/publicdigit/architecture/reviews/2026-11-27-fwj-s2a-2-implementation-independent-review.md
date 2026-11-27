# Independent implementation review: S-2a-2 (G-4 read side)

*Commissioned by Session A on the Principal's instruction (2026-11-27). Carried out by a fresh, read-only agent that wrote none of the code or documents. Saved by Session A, unchanged in substance.*

## A. Identity
- **Date:** 2026-11-27.
- **Role:** independent, read-only implementation reviewer. **A same-model-family AI reviewer (Claude): not a human or external review, not acceptance, not merge authorisation.**
- **Worktree, branch and base:** `nrna1-gov-s2a2`, `governance/fwj-s2a-2-g4-read-side`, base `7413de5f7`. The work is uncommitted.
- **Files reviewed:**
  - all application and test files of the change set;
  - guide 23 and its index row;
  - the evidence folder (README and every RED/GREEN, planted-fault and harness file);
  - plan rev 6 (§1–§19), discovery rev 6 (§5–§9.1), register D-403 … D-408;
  - supporting code: `KnowledgeBoundary(Query)`, `KnowledgeState`, `Day`, `Resolution`, `CompetenceEvaluation`, `CompetenceKind`, the `PostgresGovernanceKnowledge` transaction guard, `GovernanceOrganisationalServiceProvider`, and the `services.php` cache diff.
- **Commands run by the reviewer:**

  | Command | Result |
  |---|---|
  | `tests/Unit/Contexts/Governance/Application/Organisational/` | OK, 163 tests / 1072 assertions |
  | `tests/Unit/Contexts/Governance/Domain/Organisational/` | OK, 190 / 484 |
  | guide §11 command 1 | OK, 120 / 658 |
  | guide §11 regression | OK, 396 / 1648, matching the evidence |
  | all of `tests/Unit/Contexts/Governance` | 719 tests; 13 errors, all in the legacy `GeoUnitQueryFilterTest` and `GovernanceGeoUnitResponseTest` (outside the slice), as stated |
  | the four architecture guards | OK, 35 / 1304 |
  | `sha256sum -c SHA256SUMS` (evidence) | every file OK |
  | the tested-diff hash recomputation | not reproduced (IR-4) |
  | read-only greps | for the callers, imports, residue and personal paths |

## B. Verdict
**ACCEPTABLE WITH NON-BLOCKING FINDINGS.**

**The code matches the contract:**
- C-1 and C-2 implement discovery §5.2, §5.3, §5.4 and §7 exactly: the classification order, the closed reason sets, the verdicts, the temporal rules, the `day` echo, the organ-part fields and minimisation.
- D-403 … D-408 are honoured.

**Compatibility and architecture hold:**
- the compatibility change is exactly the two call sites; the existing editor assertions are untouched, and only `basisKind` assertions were added;
- domain purity and the dependency direction hold;
- no new binding; the baseline is unchanged;
- all unit tests and guards pass in the reviewer's own runs.

**The findings:**
- a docblock inaccuracy on a published type (IR-1);
- a gap in the I-9 test fixture (IR-2);
- evidence traceability and reproducibility gaps (IR-3, IR-4);
- observations.

**None changes behaviour or breaks the contract.**

## C. Findings
| ID | Severity | File:line | Issue | Evidence | Recommendation |
|---|---|---|---|---|---|
| IR-1 | MINOR | `PublishedLanguage/AuthorityAnswer.php:13-15` | **The editor-check reasons are now documented nowhere.**<br>• The published docblock now says the editor check "lists theirs", but the `FunctionalOfficeAuthorityCheck` docblock (`:22-39`) lists no reason strings.<br>• The diff also **removed** the previously published editor reason list from the shared type.<br>• Discovery §5.3 says "the editor set is not changed or re-documented by S-2a-2" | the `git diff` of `AuthorityAnswer.php`; the `FunctionalOfficeAuthorityCheck` docblock | **Either** keep the original editor list on `AuthorityAnswer`, labelled as the editor check's (docblock only), **or** reword that line. **Do not touch `FunctionalOfficeAuthorityCheck` beyond the two call sites** (plan §15) |
| IR-2 | MINOR | `AttestationReadSideTestCase.php:126-129, 172-188` | **The I-9 / D-407 value guard omits the sitting's date**, although the docblock and plan step 7 name it.<br>• The fixture always gives the sitting a date equal to the decision day, and `Resolution::record` does not require them to be equal.<br>• So a regression that returned `sitting()->date` as `decisionDay` would leak a withheld value and pass every unit and PostgreSQL test.<br>• **The code is correct today** (`decisionDate()` is used at `RegisterAttestationLookup.php:54` and `AttestedMembershipAuthorityCheck.php:102`) | `Resolution.php:44-78` (no equality constraint); the fixture `SittingRef::of('sitting-1', Day::of($decisionDay), …)`; `seedAttestation` likewise | In one C-1 and one C-2 test, **use a sitting date different from the decision day**, and assert that `decisionDay` is the decision day and not the sitting date |
| IR-3 | MINOR | plan §1, §19; evidence `README.md:3` | **The GO cannot be traced to the repository.**<br>• The README says the Principal accepted the rev 6 plan and gave the GO.<br>• But the plan still reads "CANDIDATE — … NOT AUTHORISED FOR IMPLEMENTATION", with "Plan accepted" and "Implementation GO" unchecked.<br>• No register row records them (none after D-408), and the guide index row says "awaiting the Principal's review" | plan `:3-4`, `:241-252`; a register grep | **Record the acceptance and GO in the register** (a new D-number), and update the plan's status and §19 (ES-004.3) in the slice commit or a paired docs commit |
| IR-4 | MINOR | evidence `README.md` ("28-tested-code-diff.sha256" row); `28-tested-code-diff.sha256` | **The tested-diff hash cannot be reproduced.**<br>• The method is too vague to reproduce.<br>• 12 variants were tried (cat or `git diff --no-index` concatenation, locale or C sorting, filename headers, per-file sums); none gives `b4120b6e…`.<br>• The file times show no drift (the latest code file is 08:27:34; the hash file 08:28) | the reviewer's recomputation attempts | **Record the exact command line, or use a deterministic method** (for example `git add -N` in a throwaway index, or `git diff --no-index` per file in `LC_ALL=C` order) |
| IR-5 | OBSERVATION | evidence `04,05,06,08,09,10,11,12,16-*-red.txt` | **9 REDs come from a placeholder `LogicException('… not yet specified (plan step N)')`**, not from a failed behavioural assertion.<br>• Such a RED shows that the test reaches the path, not that its assertions tell right from wrong.<br>• **Assertion-driven REDs:** steps 1–3 (missing symbols), 14, 15 and 18.<br>• **The README labels only step 4 as "the step marker".**<br>• No residue remains in `app/` | the evidence files | Label every stub-driven RED as such in the README: honest disclosure, not rework. The planted fault backs I-5 independently |
| IR-6 | OBSERVATION | `FunctionalOfficeAuthorityCheckTest.php:261-263` | **The "new nullable properties are null" check of step 18** is asserted for the `tenure` editor answer, but not for the `registrar-record` answer | the diff | optionally add the same assertion |
| IR-7 | OBSERVATION | `AttestedMembershipAuthorityCheckTest.php:119-121` | **The "no hash computation" half of step 13 is close to a tautology.** The real I-6 protection is the exact-equality domain test (step 1), plus the absence of `hash(`, `strtolower` and `trim(` in the classes | the test; a grep | acceptable as it is |
| IR-8 | OBSERVATION | `bootstrap/cache/services.php` | **A regenerated cache, outside plan §4.**<br>• Its diff shows that the **base** cache lacks `GovernanceOrganisationalServiceProvider`.<br>• That staleness is pre-existing | the `git diff` | exclude it from the slice commit; a backlog item if the staleness matters |
| IR-9 | OBSERVATION | `PostgresRegisterAttestationReadSideTest.php:192` | **Step 23 catches `\LogicException`,** which also matches subclasses such as `\InvalidArgumentException`, so an unrelated logic error would satisfy it | the code | optionally assert the message, or the exact class |
| IR-10 | OBSERVATION | `AttestationCitationReading.php:26-34` | **`unknown()` and `notFound()` build identical objects;** they are told apart only by `boundary->isClosed()`, and callers must check `isUnreadable()` before `isFound()`.<br>• Both callers do so.<br>• It is internal and correct, but fragile if reused | the code | none required; an explicit state enum if it is ever extended |

## D. Invariants
| Invariant | Test(s) | Adequate? | Note |
|---|---|---|---|
| I-1 | `AttestationReadSideTest::…depends_only_on_the_knowledge_boundary_and_the_resolution_read` (both classes); `…CheckTest::…every_not_found_cause…` | Yes | the exact constructor types, final, readonly |
| I-2 | `LookupTest` and `CheckTest` `…every_not_found_cause…` (another organisation's id); PostgreSQL 20a (routed to B, B's id) and 20b (`NotTheRoutedOrganisation`) | Yes | — |
| I-3 | `LookupTest` and `CheckTest` `…unclosed_boundary…` (0 resolution reads); PostgreSQL 21 (a held head) | Yes | — |
| I-4 | `LookupTest` and `CheckTest` `…unreadable…` (via `reconstitute`) | Yes | — |
| I-5 | `RegisterAttestationTest::…attests_exactly…` plus 6 single-difference cases (including a case change); `CheckTest::…mismatch…` (4 cases); the planted fault (4 failures) | Yes | — |
| I-6 | `CheckTest::…neither_the_reference_date_nor_any_hash…` | **Partly** | the reference-date half is solid; the hashing half is weak (IR-7) but backed by I-5 and inspection |
| I-7 | `CheckTest::…competence_decides_the_verdict` | Yes | — |
| I-8 | `CheckTest::…on_or_after_the_effective_day_and_the_decision_day` (40/41 and a retroactive 45/41; both inclusive) | Yes | **A day before both bounds is untested.** In code order it gives `part-not-yet-in-effect`, which follows the contract order |
| I-9 | `LookupTest::…exposes_nothing_withheld` (exact property set plus a value guard); `CheckTest::…organ_part_fields…`; the step 6 field tests | **Mostly** | the sitting date is not guarded (IR-2) |
| I-10 | step 2 (the constructors); PostgreSQL 22 (`counts()` unchanged around `find`, `check` and a far-future `check`) | Yes | `counts()` excludes `gov_decision_log_heads`, per plan step 22 |
| I-11 | `CheckTest::…organ_part_fields_and_echoes_the_day` (`day` 52 ≠ 41; all §5.4 fields; tenure and position null; the citation derived); PostgreSQL 19a and 19b (the jsonb round trip of the rules-document fingerprint) | Yes | — |
| I-12 | `AttestationReadSideTest::…malformed_request_is_refused_before_any_read` (spies: 0 closes, 0 reads) | Yes | the spies increment by reference: genuine |
| I-13 | `AttestationReadSideTest::…classify_the_same_citation_identically` (4 stores × 3 citations) | Yes | — |
| I-14 | `AuthorityAnswerBasisKindTest`; the private constructor (checked) | Yes | exactly 2 production callers of `authorised()` |
| I-15 | `CheckTest::…no_upper_bound_and_repeated_questions…` (d = 1 000 000; field equality apart from `closedThrough`; 3 boundary reads) | Yes | — |

## E. Conformance to the contract and decisions
- **C-2 order and reasons:**
  1. the boundary;
  2. unreadable content (`basis-not-established`, Unknown);
  3. not found, another part type included (`no-such-attestation`, NotAuthorised);
  4. the exact match (`attestation-does-not-match`);
  5. d < `effectiveOn` (`part-not-yet-in-effect`);
  6. d < the decision day (`before-decision`);
  7. a declared gap (Unknown `competence-undetermined`);
  8. a non-authorising competence (`competence-not-established`);
  9. `authorisedByPart`.

  **This is exactly discovery §5.3 and §7.** There is no upper bound, no reference-date comparison, and d is echoed as `day`. **A malformed request throws before any read.**
- **C-1:** Found, NotFound and Unknown with the §5.2 fields. `sittingRef` is `SittingRef::ref` only; `ruleDocumentFingerprint` is `citation?->fingerprint`. The exact property set is asserted.
- **D-403:** no search, no by-package read, no conflict logic. The docblocks say that "Found is not authority" and that "Authorised is not a no-conflict statement".
- **D-404:**
  - the `AuthorityBasisKind` enum;
  - `authorised()` requires the kind and refuses `OrganPart`;
  - `authorisedByPart()` is the only organ-part path;
  - Unknown and NotAuthorised answers have a null kind;
  - nothing is defaulted or inferred.
- **D-405:** a gap is Unknown `competence-undetermined`; a contradiction is NotAuthorised. The C-2 docblock table marks transient and permanent reasons. The editor mapping is unchanged.
- **D-406:** rules 1–9 are implemented and documented in the C-2 docblock, including the consumer's upper bound and "does not claim to enforce".
- **D-407:** no recorder, recording authority, procedure evidence, minutes, sitting date or other parts are exposed. The guard has the gap described in IR-2.
- **D-408:** `published-language.json` is unchanged, and the ratchet passes.
- **The day origin:** stated nowhere.

## F. Verified with no finding
- **`FunctionalOfficeAuthorityCheck`** changes only at its two calls (`RegistrarRecord` at `:92-93`, `Tenure` at `:126-128`) plus one import. The existing test assertions are unchanged; `basisKind` assertions were added.
- **`RegisterAttestation::attests`** is pure, with exact `===` on the four values.
- **The new Application classes:**
  - are final and readonly;
  - use no facades, Eloquent or Illuminate, and import nothing from another context;
  - depend only on `KnowledgeBoundaryQuery` and `ResolutionRepository`;
  - add no new port, binding, provider, migration or route.
- **The `(int) $through` cast** is safe (`KnowledgeBoundary::closed()` is never null).
- **PostgreSQL scenarios 19–23** match the plan. `seedAttestation` is the only helper added.
- **The step-18 RED:** exactly 3 failures, as V5-6 requires; the re-checks are labelled.
- **The disclosures are consistent with their files:** the step-12 test correction and the PostgreSQL typo.
- **The planted fault:** 4 I-5 failures; the restoration hash is identical.
- **Hygiene:**
  - no residue (`not yet specified`, `PLANTED`, `false &&`) in the slice files;
  - no personal paths or e-mail domains in new or changed files or in the evidence.
- **Guide 23** matches the code: the file list, commands, reason table, wiring claims, "Administrator instructions: none", and the index row.
- **No reach into later work:** nothing in S-4, S-5, the by-package read, P3, PQ-2, G-2 or PBDIGIT-413.

## G. Could not verify
- **The PostgreSQL runs** (steps 19–23, the 77-test suite): not run, as instructed. The evidence files, whose checksums match, were relied on.
- **The main-tree Architecture suite after a merge:** the merge has not yet happened.
- **The tested-diff hash:** not reproducible (IR-4).
- **The Principal's acceptance and GO:** not recorded in the repository (IR-3).
- **"The same 13 errors on the base tree":** confirmed in the worktree only; checking the base would need a checkout, which was not permitted.

## H. Repository safety
- **No changes:** nothing was created, modified, staged, committed or deleted; no git write, migration, database or PostgreSQL harness; `.env` was not read.
- **Commands used:** reads, greps, `sha256sum`, the unit-test runs and the four architecture guards.

*A same-model-family AI reviewer (Claude). Not a human or external review; not acceptance; not merge authorisation.*
