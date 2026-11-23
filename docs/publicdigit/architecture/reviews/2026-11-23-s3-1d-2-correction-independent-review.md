# Independent review: the S3-1d-2 correction under D-360 (working tree on `90bc00b43`, before D-361)

> **Record note (Session A, 2026-11-23).** The reviewer was a fresh Claude subagent of the same model family as the implementer (not a human or external review), commissioned under the Principal's correction instruction ("Require a separate independent review of the correction"). It was read-only. **Everything between the two rules is the reviewer's report verbatim**, recovered from the subagent hand-back, unedited; it contains no personal paths. It reviews the D-360 correction **before** the D-361 change (designation fields), which has its own supplementary review. Saved at the Principal's request ("save the report"). Session A's addendum follows the second rule.

---

READY WITH NON-BLOCKING NOTES

Reviewer: I am the same model family as the implementer (Claude). I am not a human or external reviewer. I worked read-only: I changed, staged and committed no repository file.

## What I inspected
- `git diff` of the working tree on these files:
  - FunctionalAct.php
  - FunctionalOfficeAuthorityCheck.php
  - Ports/FunctionalOffices.php
  - Position.php
  - PostgresGovernanceStore.php
  - the unit test and the PostgreSQL authority test
  - guide 18, plan 20261123-0904, PBDIGIT-389, CONTEXT-publicdigit
  - the register, section 11.195 (D-360)
- The untracked files: PBDIGIT-410, the evidence folder 2026-11-23-s3-1d-2-correction, and the earlier review 2026-11-23-s3-1d-2-independent-review.md.
- Supporting code: Part.php, Resolution::part, PositionKind, UnitRef, Day, PartType, Position::create/reconstitute, RootUnitIdentity, BasisResolver, InMemoryGovernanceStore::officesFor, RoutedGovernanceStore, phpunit.membership-pg.xml, deptrac config.

## What I did not inspect
- The full DEVELOPMENT-STATUS diff, and the other modified files unrelated to S3-1d-2 (Membership, PBDIGIT-355/400, stakeholder review).
- I did not run mutation testing, because I may not edit the repository.
- I did not run the full Architecture suite or deptrac.
- I did not independently re-derive the RED run: it was recorded before the change, and I only judged it.

## Facts (commands and results)
- **History unchanged.** HEAD is still 90bc00b43. `git show --stat 90bc00b43` lists the original 40 files. `git diff --cached` is empty. The correction exists only as working-tree changes plus untracked files.
- **Unit test.** `phpunit --no-configuration … FunctionalOfficeAuthorityCheckTest.php`: OK, 16 tests, 41 assertions.
- **Governance unit tests.**
  - Application/Organisational 120 OK, Domain/Organisational 110 OK, Infrastructure/Organisational 24 OK. Total 254, which matches evidence file 04.
  - Running all of tests/Unit/Contexts/Governance without configuration gives 13 errors. All of them are in GeoUnitQueryFilterTest and GovernanceGeoUnitResponseTest: those tests boot Laravel without phpunit.xml and the PBDIGIT-283 safety refusal stops them. They are unrelated to this change.
- **Guards.** Architecture filter `GovernanceOrganisationalPurity|GovernanceReconstitutionGuard`: 13 tests OK (5 PHPUnit deprecations).
- **PostgreSQL.** The isolated harness ran `--testsuite GovernancePostgres`: the isolation guard confirmed the throwaway database, and the result is OK with 64 tests, 323 assertions and 1 deprecation; exit 0. The suite's directory includes PostgresFunctionalOfficeAuthorityTest, which has 6 tests.
- **Checksums.** `sha256sum -c SHA256SUMS` in the correction evidence folder: all 8 entries OK.
- **RED evidence.** 01-unit-red.txt shows 4 of 16 failing: F1 other unit, forum moderator, F2 type, F2 effective date. The first, third and fourth fail because the old code returned Authorised. This is plausible on the old code, because PHP ignores the extra UnitRef argument passed to the old one-argument `sendNewsletter`. File times support RED before GREEN, weakly: the unit test was modified at 13:07:40 and FunctionalAct.php at 13:07:56. The evidence files were all written at 13:15, so their timestamps prove nothing about order.

## Findings

**1. PASS: history is untouched.** 90bc00b43 is unchanged; the correction is uncommitted working-tree change only. This matches D-360(1): original commit unchanged, correction separate.

**2. PASS: no forum-moderator path can return Authorised.**
- FunctionalAct.php has a single factory, `sendNewsletter(series, unit)`; `moderate` is gone. `officeKind()` always returns 'newsletter-editor' (line ~31). `isCoveredBy` requires kind === newsletter-editor (lines 38-41).
- PostgresGovernanceStore::officesFor (around lines 80-85) has no forum branch and filters on `kind->>'kind'` and `seriesRef` only.
- The unit test `test_forum_a_moderator_appointment_never_authorises_newsletter_sending` uses a moderator whose forumRef is 'bulletin' (NotAuthorised) and asserts that `moderate` does not exist.
- `PositionKind::forumModerator` and `PartType::DesignateModerator` remain as generic Domain vocabulary from S3-1a, which is legitimate.

**3. PASS: unit scope is enforced end to end.**
- **The match.** `isCoveredBy` requires `unitScope !== null && unitScope->equals($this->unit)` (FunctionalAct.php:41). `UnitRef::equals` compares both the organisation UUID and the unit UUID (UnitRef.php:38-41).
- **No null unit scope.** `PositionKind::newsletterEditor` requires a non-null UnitRef (PositionKind.php:27-30). The decoder always builds one for newsletter-editor (GovernanceRecordDecoder.php:167). The null guard is defence in depth.
- **No cross-organisation authority.**
  - Position::create and reconstitute refuse a unitScope from another organisation (Position.php:49, 72).
  - officesFor filters by `organisation_id`, and RoutedGovernanceStore routes per organisation.
  - So an act naming another organisation's unit can never equal the unit scope of a loaded office: the answer is NotAuthorised(no-valid-term). No test asserts this specific case.
- **Who checks the unit, and what tests it.**
  - The store pre-selects by series only. The Application re-checks with `isCoveredBy` (FunctionalOfficeAuthorityCheck.php:58).
  - The PostgreSQL test `test_f1_a_district_editor_of_the_same_series_cannot_send_for_the_root_unit` is the one that exercises this Application re-check: the PostgreSQL store returns the district office, and the check must reject it.
  - The in-memory double already filters with `isCoveredBy` (InMemoryGovernanceStore.php:36). So the unit test proves the `isCoveredBy` rule, but not the re-check at line 58. The PostgreSQL test covers that gap.
- **Root unit.** Release 1's root-unit question is left to the caller. The guide example derives it through Organisation's published `RootUnitIdentity::rootUnitId(TenantId)` (RootUnitIdentity.php:22), whose signature matches.

**4. PASS, with honest disclosure: the F2 checks.**
- **Type check.** `$part->type !== PartType::DesignateEditor` gives 'part-does-not-designate-an-editor' (FunctionalOfficeAuthorityCheck.php:102-104).
- **Effective date.** `$day->isBefore($part->effectiveOn)` gives 'part-not-yet-in-effect' (lines 105-107). This makes the effective day inclusive, the same semantics as a tenure's `from` (`!day.isBefore(from)`, Position.php termHeldBy and holdersAt). The test asserts NotAuthorised on day 29 and Authorised on day 30.
- **Verdicts.** Both reasons fall into the NotAuthorised branch (lines 73-77).
- **Missing parts and resolutions.** A missing part (GovernanceRuleViolation PartNotFound) or a missing resolution still gives Unknown('basis-not-established'), lines 93-101. A new test covers the missing part.
- **D-300.** gap/contradiction → NotAuthorised and the competence check is intact (lines 108-111). The docblock (lines 34-36) and guide 18 state that this is not general action-type matching.
- **D-357.** Unknown still takes precedence over NotAuthorised (line 80), and no basis or a rule effect still gives Unknown.
- **The open question is stated, not assumed.** Whether the part names this person, series and unit is stated as unchecked in the class docblock, in guide 18 ("Not checked (open, returned to the Principal, D-360)"), in D-360 and in PBDIGIT-410. The test fixture puts `['series' => 'bulletin']` in the part content, but the code does not read it. Nothing is invented.

**5. PASS: Position::termHeldBy refactor.**
- The new loop over `$this->tenures` uses `self::effectiveEnd($t)` (Position.php ~164-173). The removed inline expression was textually identical to effectiveEnd's logic (Position.php:308-315).
- Iteration order and StoredTenure construction match `storedTenures()`, so the behaviour is identical. PositionTest termHeldBy cases (PositionTest.php:311-317) pass within the Domain 110.
- The `holdersAt` docblock is restored above `holdersAt`. This closes the docblock and duplication items of the earlier review's F8.

**6. PASS: layering.**
- The FunctionalAct, FunctionalOfficeAuthorityCheck and FunctionalOffices diffs add only imports of Governance Domain types (UnitRef, PartType). No framework import was added.
- The SQL change touches only `gov_positions`, a Governance table.
- The purity and reconstitution guards pass (13 OK).

**7. MINOR: test coverage gaps and the PostgreSQL RED.**
- The evidence README honestly says the new PostgreSQL district-editor test was written after the code change, so it has no RED of its own.
- No mutation run backs the new conditions. By inspection:
  - dropping the unit clause in `isCoveredBy` would be caught by both F1 tests;
  - dropping the line-58 re-check would be caught only by the PostgreSQL test;
  - dropping either F2 condition would be caught by the two F2 unit tests.
- Not covered:
  - an act naming another organisation's unit (structurally safe; see finding 3);
  - the effective date and part type through PostgreSQL;
  - the `asserted` competence kind;
  - abolition specifically;
  - several terms of one actor (F3, documented as fail-safe).
- **Recommendation:** optional. Add a cross-organisation-unit unit test and record a mutant run for the line-58 re-check in a later slice.

**8. MINOR: the plan body is partly stale versus D-360** (docs/plans/20261123-0904-…, §3 item 2, §4 S6, §5).
- §3 item 2 still says "Act kinds `send-newsletter(series)` and `moderate(forum)`".
- §5's checked S3-1d-2 item still lists "moderator likewise" and "GREEN: domain service".
- §4 S6 still says `send-newsletter(series)`.
- Only the §9 progress line (line 137) records the correction and the F4/F5 dispositions.
- **Impact:** a reader of §3 and §5 gets the pre-correction scope. The plan is a living document.
- **Recommendation:** annotate §3 item 2 and the §5 item with "superseded by D-360", leaving the history text intact.

**9. MINOR: a claim slightly stronger than D-360 supports.**
- Plan line 137 says "S3-1d-3 (forum coverage) is deferred to the Forum phase by D-360".
- D-360 (register §11.195) defers only forum moderator authority out of S3-1d-2. It does not mention S3-1d-3 (OfficeCoverageAsAt T-1 for moderators), which is a separate slice that still needs its own go.
- The implication is plausible but is not recorded as a decision.
- **Recommendation:** either have the Principal confirm S3-1d-3's status explicitly, or reword to "S3-1d-3 not authorised; its relation to the Forum deferral is for the Principal".

**10. MINOR: guide 18's testing section drops some history.**
- The rewritten Testing section no longer lists the 3 domain tests (PositionTest basis and termHeldBy) or the three original mutants M1-M3 from 90bc00b43. Those tests and that evidence still exist.
- **Recommendation:** restore a one-line mention.
- Otherwise guide 18 matches the code:
  - the act signature, the pre-selection by series, and the decision tree are correct, including that a missing part gives Unknown and that the F2 reasons give NotAuthorised;
  - the F3 administrator note is corrected ("End the old term, then record a new one");
  - F4 (Application service, not a Domain service) and F6 (closedThrough is not a strict upper bound) are documented;
  - F5 says correctly that deptrac does not analyse Governance; no deptrac file mentions Governance;
  - no claim says deptrac covers Governance.

**11. PASS: the records.**
- D-360 (register §11.195) is accurate and complete. The next free number is updated to D-361.
- PBDIGIT-389 says "D-360 correction … implemented and tested, not reviewed, not accepted".
- CONTEXT-publicdigit says "uncommitted, not reviewed, not accepted", the open question, and PBDIGIT-410.
- PBDIGIT-410 states the write-path gap correctly: BasisResolver.php:26-42 still accepts any authorising part. It does not assume the rule for other office kinds, and it marks its dependency on the open question.
- The F3 to F6 dispositions are accurate: F3 is fixed in the guide note, F4 recorded in plan and guide, F5 in the evidence README, plan and guide, F6 in the guide. F7 needed no action.
- The earlier review file is untracked. It still carries only the pre-decision addendum, so nothing in it records how the findings were disposed of.

## Conclusions
- **Facts.** The correction is confined to the working tree. Unit, guard and GovernancePostgres runs pass (16, 254, 13, 64). The evidence checksums verify. A plausible RED (4 of 16) predates GREEN for the unit test.
- **Assessment.**
  - F1 (unit scope) and F2 (part type and inclusive effective date) are implemented as D-360 specifies.
  - The forum moderator path is removed from S3-1d-2.
  - The layering is intact.
  - The open part-content question is disclosed, not silently decided.
  - The remaining items are documentation drift (findings 8-10) and optional test hardening (finding 7). None of them can produce a wrong Authorised.
- **Recommendations (not decisions):**
  - Annotate plan §3 and §5 as superseded by D-360.
  - Settle or reword the S3-1d-3 deferral claim.
  - Restore the domain-test and mutant lines in guide 18.
  - Optionally add a cross-organisation-unit test.
- Acceptance is the Principal's.

---

## Addendum (Session A, not the reviewer), 2026-11-23
- **Since this review:** the Principal decided the open question (**D-361**, option A: a designate-editor part names its person, series and unit); implemented in the same correction with its own supplementary review.
- **Findings 8–10** are applied to the plan and guide 18 in the same change. **Finding 9:** the S3-1d-3 wording is corrected to "not authorised; its relation to the Forum deferral is for the Principal".
- **Finding 7** (optional tests): a cross-organisation-unit test is added with the D-361 change; the line-58 mutant is recorded there.
