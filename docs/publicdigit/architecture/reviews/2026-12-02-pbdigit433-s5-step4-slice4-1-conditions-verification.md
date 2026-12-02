> Independent, read-only verification of conditions C1–C3 (D-474) by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. It closes and authorises nothing.

## Independent verification: PBDIGIT-433, S-5 Step 4, Slice 4.1, conditions C1 to C3 (D-474)

**Verdict: C1–C3 VERIFIED WITH CONDITIONS.** C1 and C2 are satisfied. C3 is partly satisfied: one stale status sentence remains, and the DEVELOPMENT-STATUS edits sit in another session's commit with nothing in the records saying so. Production code is unchanged.

### 1. Scope and what I inspected
- **Worktree** (branch `organisation/s5-thin-import-coordinator`): HEAD is `cee20ba3e` and the tree was clean at the start.
  - `cee20ba3e`'s parent is `4ebb12341`, which is an ancestor (`merge-base --is-ancestor` succeeded). There is one commit in `4ebb12341..cee20ba3e`, so the original commit was not amended.
- **Range diff:** 6 files.
  - The new ten-value test in `GovernanceAttestationReadsMappingTest.php`.
  - The rename of `OrganisationImportAttestationReadsBoundaryTest.php` to `OrganisationImportBoundaryTest.php`.
  - The new `OrganisationImportCallerTest.php`.
  - Guide 11, evidence 19 and SHA256SUMS.
- **Read in full or in the relevant part:**
  - the adapter `GovernanceAttestationReads.php`, `AttestedPart`, Governance's `PackageAttestation` and `PackageAttestationsAnswer::read`;
  - the PostgreSQL test and its fixture `AttestationReadsPostgresTestCase`;
  - evidence 18 and 19.
- **Main tree:**
  - commit `210d3566d` (8 files): D-474 §11.271, the saved review, plan clarification and Progress, story, roadmap, TODO, CONTEXT and session log;
  - commit `6cfe7b448`, the DEVELOPMENT-STATUS hunks only;
  - parent plan §10, lines 470–474;
  - the current DEVELOPMENT-STATUS, story, roadmap and TODO, checked for leftover contradictions.

### 2. The conditions

**C1 (F41-1): SATISFIED.** I judged the swap by reasoning and did not repeat the planted fault.
- **The test:** `test_gb4_every_one_of_the_ten_item_values_is_carried_to_its_own_field`.
- **Inputs are distinct:**
  - eight strings: `res-F41`, `part-F41`, `pkg-F41`, `sha256:a×64`, `snap-F41`, `sha256:b×64`, `2025-01-02`, `validation-v7`;
  - two days: 2026-03-04 and 2027-05-06, which differ in year, month and day;
  - the test itself asserts `assertCount(8, array_unique(...))` and that the two days differ.
- **Each field is asserted on its own:** 10 separate `assertSame`, one per output field, each against its unique literal.
- **Any pairwise swap turns it RED:**
  - The adapter maps by position (`GovernanceAttestationReads::items`). `AttestedPart::of` does no validation, so values pass through unchanged.
  - A swap of any two string positions puts a wrong unique literal in at least one asserted field.
  - The decision↔effective day swap is caught by the two date assertions.
  - A string↔date swap fails with a TypeError under `strict_types`, which is still RED.
  - The referenceDate↔validationVersion swap fails at the `referenceDate` assertion. That matches evidence 19 §B's reported message (`-'2025-01-02' +'validation-v7'`), and Assertions: 9 in the RED run is consistent with it failing on the 9th assertion.
- **Run:** `--filter ten_item_values` gave `OK (1 test, 12 assertions)`. Whole file: `OK (9 tests, 62 assertions)`.

**C2 (F41-2 to F41-6): SATISFIED.**
- **12 of 14 (F41-2):** checked in the PostgreSQL test.
  - Exactly two tests seed nothing: `test_the_port_is_bound_to_the_governance_adapter` (line 99) and `test_c1_a_malformed_citation_is_refused_by_governance_and_propagates` (line 147).
  - All others seed through `attest()` or `seedAttestation()`. `seedAttestation` calls `confirmThroughC1` (`AttestationReadsPostgresTestCase.php:107`).
- **Range ends (F41-3):** unit-only, stated in evidence 19 §C.2 as an accepted deviation with "PostgreSQL range-end verification is not claimed". It matches the unit test `test_governance_days_become_the_same_calendar_dates_including_the_range_ends`.
- **G6 techniques (F41-4):** `damagedCopyOf` (raw INSERT, lines 84–86) and `whileTheBoundaryIsBusy` (line 67) are disclosed as test-only.
- **Architecture test path (F41-5) and caller test (F41-6):** recorded in evidence 19 §D.
- **Restoration statement:** evidence 19 §C.4 corrects evidence 18 §D (line 58) and §G (line 86, "all 14").
- **Evidence 18 not rewritten:** its only commit is `4ebb12341`, and it is not in the range diff.
- **Checksums:** `sha256sum -c SHA256SUMS` is OK for evidence 15–19.

**C3 (F41-7): PARTLY SATISFIED.**
- **What is done:**
  - The story status line and checklist are corrected (Step 4 approved by D-473; 4.1 accepted with conditions by D-474; 4.2 not authorised).
  - The roadmap FWJ-S5 row and the TODO row are updated.
  - The plan clarification and Progress are added, with the Rev 2.3 text unchanged.
  - The DEVELOPMENT-STATUS lines 83 (Next column), 144 and 199 are updated, though in `6cfe7b448` (see section 4).
- **What remains:** finding N-1 below, plus the attribution gap N-2.

### 3. The D-474 dispositions
- **Boundary file move:** confirmed. The rename diff changes only the docblock and the class name; the five checks are unchanged.
  - The old file is gone. The old name appears only in evidence 18 (historical) and evidence 19.
  - Run: `OK (5 tests, 12 assertions)`.
- **Caller test:** present, and named as in parent plan §10 (line ~472). It stays narrow:
  - it excludes `app/Contexts/Organisation/`;
  - it only looks for Organisation's `Domain|Application|Infrastructure\Import`;
  - the 12-sample self-test is sound (7 flagged, 5 not), and `Importer` is correctly excluded by `\b`.
  - Run: `OK (13 tests, 13 assertions)`.
  - Planted caller K is taken from evidence 19; I did not reproduce it.
- **No production change:** `git diff 4ebb12341 cee20ba3e -- app config routes database` is empty (0 lines).

### 4. Attribution check on `6cfe7b448`
- `6cfe7b448` is "docs(knowledgeos): C176 draft, §8.170 (S0635) (no story applies)". Its DEVELOPMENT-STATUS diff has exactly 3 one-line hunks, at lines 83, 144 and 199. All three are S-5 content.
- No §0 / AUTO-STATUS hunk is in it. That block is still uncommitted in the working tree; the hook updated its HEAD and counts and Next free D-475.
- The content of the three hunks matches D-473 and D-474. It also fixes the stale "Step 3.3 in progress" on line 199.
- **The claim holds:** the edits were swept into the other session's commit, and the §0 block was not included.

### 5. New findings
- **N-1 (MINOR, records):** `docs/publicdigit/DEVELOPMENT-STATUS.md:83`. The "Where it stands" cell still says "Step 3 ACCEPTED … S-5 is not yet a working import: attestation reads and execution are still to come." The Next cell of the same row, and lines 144 and 199, say slice 4.1 (the attestation reads) is implemented and accepted with conditions. "Not a working import" is still true; "attestation reads … still to come" is stale.
- **N-2 (MINOR, traceability):**
  - The S-5 status edits live in a KnowledgeOS commit labelled "no story applies". That is the false traceability the commit-ID rule warns against.
  - `210d3566d`'s subject says DEVELOPMENT-STATUS was corrected, but that commit does not contain the file.
  - Nothing in the repository records this: neither the session log, nor evidence 19 §E (which says "only these three edits are committed", true of content but silent on which commit), nor CONTEXT. The only places `6cfe7b448` is mentioned are the KnowledgeOS STAGE-EVENTS files. It cannot be fixed without rewriting history, but a dated note can record it.
- **O-1 (OBSERVATION):** the caller test's pattern can be evaded in ways its docblock does not list:
  - a parent-namespace alias, e.g. `use App\Contexts\Organisation;` then `Organisation\Application\Import\X`, or `use …\Organisation\Application as A;` then `A\Import\X`;
  - a group alias such as `{Import as I}`;
  - a different-case spelling, since PHP namespaces are case-insensitive;
  - files under `database/`, `bootstrap/` and `resources/`, which are not scanned.

  None of these exists today. This is not a condition.
- **O-2 (OBSERVATION, cosmetic):** the TODO row shows "( 4ebb12341 )" because the sync script strips backticks. It is generated output, and the same thing happens elsewhere in the file.

### 6. Commands run and results (all in the worktree)
| Run | Result | Coverage |
|---|---|---|
| unit, `--filter ten_item_values` | `OK (1 test, 12 assertions)`: passed | behavioural |
| unit, `GovernanceAttestationReadsMappingTest.php` | `OK (9 tests, 62 assertions)`: passed | behavioural |
| unit, `tests/Unit/Contexts/Organisation` | `OK (440 tests, 929 assertions)`: passed | behavioural |
| `OrganisationImportBoundaryTest` | `OK (5, 12)`: passed | structural |
| `OrganisationImportCallerTest` | `OK (13, 13)`: passed | structural |
| `ArchitectureRatchetTest` | `OK (20, 1370)`: passed | structural |
| `GovernanceDayConversionGuardTest` | `OK (10, 36)`: passed | structural |
| Architecture suite | exit 2, `Tests: 487, Assertions: 2895, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`; 0 failures | see below |
| PostgreSQL harness, `GovernanceAttestationReadsPostgresTest.php` | exit 0, `OK, but there were issues! Tests: 14, Assertions: 76, Deprecations: 1`, server 15.19: passed | behavioural, real PostgreSQL |

- In the Architecture suite, all 72 error blocks carry SQLSTATE[08006]. Those tests **could not execute**; they did not pass.
- The PostgreSQL harness used the pinned image `postgres:15@sha256:7da5d534…a822`. Its evidence went to a scratchpad directory (`verify41/pg1`).
- **Not run:** Organisation PostgreSQL as a whole (158), the full default suite, and any planted fault.

### 7. Limitations
- **The C1 swap:** I judged it by reasoning only and did not plant it again. I don't need to replant it to reach the verdict, so I am not asking for permission to do so.
- **Taken from the author's evidence, not reproduced:** planted caller K, and the restoration (`cmp`, git) after C1-S.
- **Not checked:** that the saved review is verbatim (I read only its opening); the Organisation PostgreSQL suite of 158; the full default suite.

### 8. Verdict
**C1–C3 VERIFIED WITH CONDITIONS.** Both conditions are verifiable:
- **V1:** correct the "Where it stands" cell of `DEVELOPMENT-STATUS.md:83` so it no longer says attestation reads are still to come. Verify by grep.
- **V2:** record in a dated note (for example the session log or an evidence 19 addendum) that the three S-5 DEVELOPMENT-STATUS edits were committed in `6cfe7b448`, not in `210d3566d`. Verify by grepping for `6cfe7b448` in the PublicDigit records.

The Principal may waive either condition as MINOR.

This report closes nothing and authorises nothing.

**Decisions left to the Principal:**
- closure of slice 4.1;
- accepting or waiving V1 and V2;
- whether O-1 needs any action;
- any decision on slice 4.2 and later.

**EKS:** no EKS instruction or hook input reached me.

**Git status, before and after:**
- **Worktree before:** clean.
- **Worktree after:** ` M bootstrap/cache/services.php` (+18 / −14). The test runs generated this change; I left it untouched for you to decide.
- **Main tree:** ` M bootstrap/cache/services.php` before and after. That change was already in the initial snapshot; I ran no tests in the main tree.
- I made no other changes in either tree. Temporary files are only in the scratchpad `verify41` directory.
