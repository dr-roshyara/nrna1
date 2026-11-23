# S3-1d-2: supplementary independent review of D-361 (commit `71e31b1e6`)

**Date:** 2026-11-23 · **Reviewer:** a fresh, read-only AI subagent of the same model family (Claude). It is **not a human or external review.** · **Commissioned by:** Session A, as promised to the Principal. The earlier review, `2026-11-23-s3-1d-2-correction-independent-review.md`, covered the correction before D-361. · **Verdict:** **READY WITH NON-BLOCKING NOTES** · **Acceptance:** not accepted. That is the Principal's decision. A review is evidence, not acceptance.

**Follow-up:** findings 1 and 2 (recording-time checks of the content values) → `PBDIGIT-411`, not authorised. Finding 9 (the wording of guide 18, line 45) was corrected in the guide in the same commit as this report. The other findings are notes and are recorded here only.

The report below is verbatim. It contains no personal paths. "Probe script in the session scratchpad" refers to a temporary file outside the repository.

---

## Supplementary review of D-361 in commit `71e31b1e6` (diff vs `90bc00b43`)

I am a same-model-family AI reviewer (Claude). I am not a human or external reviewer. I edited and committed nothing in the repository. The only file I wrote was a probe script in the session scratchpad, outside the repository.

**Verdict: READY WITH NON-BLOCKING NOTES.** No path I found gives a wrong `Authorised` answer. The code does what D-361 decides: a designate-editor part must name the person, series and unit. This is checked in `Resolution::record` only, then compared with the term's holder and the office's series and unit. A legacy part without the fields gives Unknown. Other part types are unchanged, and there is no general action-type matching.

### Order of checks in `FunctionalOfficeAuthorityCheck::fromBasis` (lines 89–125)
1. A registrar-record basis gives Authorised.
2. No basis, an unknown resolution or an unknown part gives Unknown (`basis-not-established`).
3. A part that is not designate-editor gives NotAuthorised (`part-does-not-designate-an-editor`).
4. A part not yet in effect gives NotAuthorised (`part-not-yet-in-effect`).
5. A part without the designation fields gives Unknown (`basis-not-established`).
6. A part naming another person, series or unit gives NotAuthorised (`part-designates-another-appointment`).
7. A competence gap or contradiction gives NotAuthorised (`competence-not-established`).
8. Otherwise Authorised.

Reasons and verdicts match D-361 and D-357. `Resolution::reconstitute` (lines 85–105) correctly does not run the D-361 check. Only two production code paths call `Resolution::record`: `RecordResolutionHandler.php:68` and the persistence decoder, which calls `reconstitute` (`GovernanceRecordDecoder.php:83`). A Correction cannot change a part's content.

### Findings
1. **Non-blocking: the unit is not checked when a resolution is recorded.** `EditorDesignation.php:31-37` only requires a non-empty string after trimming. A part with `unit: "x"`, an uppercase UUID, or another organisation's unit id is accepted. The docblock (`EditorDesignation.php:9-10`) and guide line 45 say "a unit id of the (resolution's) organisation", which overstates what is checked. The query side stays safe:
   - `designates()` compares the part's unit with the office's `UnitRef::unitId()` using `===`, and `UnitRef::of` lowercases its ids.
   - An uppercase UUID therefore never matches, so the answer is NotAuthorised (`part-designates-another-appointment`). My probe confirmed this: `upperUnit: designates=false`.
   - The result is a false negative with a misleading reason. It is never a wrong Authorised.
   - Only the unit id is compared, not the organisation id. That is safe because the office is loaded within the queried organisation.

   Fix: either check the unit as a UUID (or a `UnitRef` of the resolution's organisation) when recording, or soften the docblock and guide wording. Needs a Principal call on scope.
2. **Non-blocking: non-string content values are not rejected as a domain violation.** `Part` declares its content as `array<string,string>` in the docblock only, and `fromPart` casts each value with `(string)`.
   - An int or a bool is turned into text: `0` becomes `"0"`, `true` becomes `"1"`.
   - An array becomes `"Array"` with an "Array to string conversion" warning. Under Laravel's error handler that warning becomes an ErrorException (a 500), both when recording and when checking a stored row. It is not reported as `EditorDesignationIncomplete` or as Unknown.
   - An object without `__toString` throws an Error.
   - None of these can produce Authorised, because the office's `seriesRef` and the holder are compared with `===`. Probe: `int0`, `bool` and `array` all gave `designates=false`.
   - Recommendation: refuse values that are not strings when recording.
3. **Note: only the part side is trimmed.** `fromPart` trims, but `PositionKind`, `PersonRef` and `UnitRef` do not normalise. A part with `' P-asha '` / `' bulletin '` / `' <uuid> '` authorises Asha for "bulletin" (probe: `padded: designates=true`). This is harmless: the trimmed value must still match exactly. It is undocumented, though, and inconsistent with the uppercase case in finding 1.
4. **Note: the order of checks hides D-300's NotAuthorised in some cases.**
   - A legacy part (no fields) that also has a competence gap or contradiction answers Unknown, not NotAuthorised.
   - A part naming another appointment reports that reason before any competence problem.
   - Both outcomes are fail-closed, and D-361 does not fix the order, so this is just worth recording.
5. **Note: the `kind === 'newsletter-editor'` comparison in `EditorDesignation.php:45` is redundant.** A forum-moderator kind has a null `seriesRef`, so it fails anyway, which makes a mutant that drops this comparison equivalent. The same literal also appears in `FunctionalAct::officeKind()`.
6. **Note: in the class docblock of `FunctionalOfficeAuthorityCheck.php` (lines 35–37), the D-361 bullet sits under item 4 ("No valid term"), not item 3 (the basis).** The code order is correct; only the doc is out of place.
7. **Tests pin each D-361 behaviour.**
   - `FunctionalOfficeAuthorityCheckTest::test_d361_a_part_designating_another_person_series_or_unit_does_not_authorise` changes exactly one field per case against a ROOT-scoped office. Dropping any single comparison (person, series or unit) in `designates()` would turn that case into Authorised and fail the test. `ResolutionTest` checks the same thing directly on `designates()`.
   - The legacy-to-Unknown case and refusal at recording (missing field, whitespace-only unit) are covered. A mutant that drops the record check or the `trim` would be caught.
   - The saved mutant evidence (`16-d361-mutant-a.txt`, `17-d361-mutant-b-pg.txt`) covers only "drop the designation comparison" and "drop the Application's unit re-check". Per-field mutants are not recorded; I judged from the tests that they would be caught but did not run them.
   - Gaps: no test for non-string content (finding 2), uppercase or non-UUID units (finding 1), or a legacy part read back through the PostgreSQL decoder (the legacy case is tested in memory only).
8. **Domain purity is fine.** `EditorDesignation` is a `final readonly` class in `Domain/Organisational`, plain PHP with no framework imports, depending only on `Part`, `PartType`, `PersonRef` and `PositionKind`. `Violation::EditorDesignationIncomplete` was added correctly.
9. **Guide and backlog are accurate apart from finding 1.**
   - Guide 18 (`developer_guide/governance/18_s3_1d_2_authority_check_for_functional_offices.md`) correctly describes the flow (lines 35–43), the recording rule and the Unknown answer for legacy parts. It also correctly says the recording path for terms does not yet apply the checks (line 97). Line 45, "a unit id of the organisation", overstates what is enforced.
   - `PBDIGIT-410` accurately says the remaining write-path checks on StartTenure are not enforced and that no wrong Authorised is possible.

### Commands run
- `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational/FunctionalOfficeAuthorityCheckTest.php tests/Unit/Contexts/Governance/Domain/Organisational/ResolutionTest.php`: **OK (39 tests, 149 assertions)**.
- A probe script in the session scratchpad that calls `EditorDesignation::fromPart(...)->designates(...)` with padded, uppercase-UUID, int, bool, non-UUID and array values (results quoted in findings 1–3).
- `git show` / `git diff 90bc00b43 71e31b1e6` on the listed files, plus grep for the callers of `Resolution::record` and `reconstitute`.

I did not run the PostgreSQL feature tests (they need the isolated PostgreSQL configuration). I relied on the committed evidence for them.
