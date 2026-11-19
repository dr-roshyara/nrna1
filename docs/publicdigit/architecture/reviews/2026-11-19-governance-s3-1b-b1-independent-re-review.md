# Governance S3-1b: independent re-review of correction B-1

| Field | Value |
|---|---|
| Date | 2026-11-19 |
| Scope | Correction B-1 only, as found in `2026-11-19-governance-s3-1b-independent-review.md` §3.8, against the Principal's narrow authorisation ("Option A") |
| Code reviewed | Uncommitted working tree on branch `election-flow-updated` (HEAD `6b4ce8781`) |
| **Verdict** | **`B-1_CLOSED_WITH_NON_BLOCKING_NOTES`** |
| Authority | This review gives evidence and a recommendation. It accepts nothing. Acceptance stays with the Principal. |

## 1. Reviewer identity and independence

- A fresh Claude subagent (Claude Code agent). It had no access to the author's conversation or the first reviewer's conversation.
- It is from the same model family as the author and the first reviewer. It is not a human reviewer and not an external one. Independence is therefore limited to a separate context and to evidence reproduced here. It does not include a different viewpoint or a different model.
- It worked read-only on the repository. It created one file, this report. Probes, the pre-fix copy of `Organ` and the mutation run were kept in the session scratchpad (`…/scratchpad/b1-rereview/`).

## 2. Materials

- `git diff` of `app/Contexts/Governance/Domain/Organisational/Organ.php` (+17/−1) and `Violation.php` (+3). These are the only changes under `app/` (`git diff HEAD --stat -- app/`).
- `git diff` of `tests/Unit/Contexts/Governance/Domain/Organisational/OrganTest.php` (5 new `test_b1*` tests).
- New `tests/Unit/Contexts/Governance/Application/Organisational/OverlappingAttachmentsTest.php` (4 tests).
- New `developer_guide/governance/09_s3_1b_fix_one_attachment_period_per_unit.md` and the `00_index.md` row.
- `UnitRef.php`, `ActiveUnits.php`, `EstablishOrganHandler.php:49` (read, unchanged).
- The first review (§3.8 B-1, §9, §10 Q-1 to Q-4), the first reviewer's probe file `work/ReviewerProbeTest.php` and mutation log `work/infection.json`, and the author's mutation output `b1/mut2/infection.json` and `summary.txt`.

## 3. Checks

How periods are stored: `attachments[] = {unit, from, until}`, which means the period `[from, until)`; `until = null` means open. `attachmentsAt(d)` includes `from ≤ d < until`. `attach` always opens a new period `[on, open)`. Two periods overlap if each starts before the other ends. For a new open period `[on, ∞)` and a recorded `[f, u)`, they overlap exactly when `u = null` or `on < u`. That is the condition at `Organ.php:110`. The `AlreadyAttached` check (`Organ.php:105`) still runs first, so the new check only ever sees periods that start after `on`, or periods that ended on or before `on`.

| # | Check | Result | Evidence |
|---|---|---|---|
| 1 | Duplicate unit ids refused at establishment, whatever the letter case | **CONFIRMED** | `Organ.php:49-56` compares each unit with every earlier one through `UnitRef::equals`. `UnitRef::of` lowercases both ids (`UnitRef.php:25`), and `EstablishOrganHandler.php:49` builds refs through `UnitRef::of`, so a case variant is caught. Own probe: `[ROOT,ROOT]`, `[ROOT,W,ROOT]` and `[ROOT, upper(ROOT)]` give `duplicate_unit`; `[ROOT,W]` is accepted. Tests `test_b1a_*` (both), `OverlappingAttachmentsTest::test_a_committee_listing_one_unit_twice…`. |
| 2 | Overlapping periods of the same unit refused; interval logic correct | **CONFIRMED** | Own boundary matrix (`RereviewProbeTest`). Recorded `[20,30)`: attach on 5 or 19 → `attachment_period_overlaps`; on 20, 25 or 29 → `already_attached` (unchanged); on 30 or 31 → recorded. Recorded open `[20,–)`: attach on 5 or 19 → `attachment_period_overlaps`; on 20 or 25 → `already_attached`. Two recorded periods `[10,20)` and `[30,40)`: attach on 5, 20 or 25 → `attachment_period_overlaps`; on 15 or 35 → `already_attached`; on 40 or 45 → recorded. An upper-case `UnitRef` on 15 is also refused. Each answer matches the half-open interval rule. |
| 3 | P1a, P1b and P4 no longer reproduce | **CONFIRMED** | I re-ran the first reviewer's `ReviewerProbeTest.php`. P1 now fails at its first setup assertion with `refused: duplicate_unit`, so the `[ROOT,ROOT]` committee can no longer be established. This is the expected change. P4 now gives `refused; units at 25=2; units at 40=1` (before the fix: `recorded`, 3 and 2). P5 and P6 are unchanged (`recorded`); they are Q-2 and Q-3. |
| 4 | Detaching the last unit ends the committee (round 7) | **CONFIRMED** | `detach` is unchanged (`Organ.php:119-133`). Own probe: detaching the only unit gives `endedOn=5`. `OverlappingAttachmentsTest::test_detaching_the_only_unit_ends…` gives `endedOn=50` and no units on day 60. |
| 5 | D-145 still ends its offices | **CONFIRMED** | Same application test: the chair has no holders on day 60. Own probe: `unitEnded` for a one-unit committee gives `endedOn=5`; for a joint committee it still gives `joint_organ_unit_end_undecided`. |
| 6 | Non-overlapping periods still work | **CONFIRMED** | Attaching again on the detachment day (30) is recorded, and the unit is counted once on day 30 (own probe; `test_b1b_a_new_period_after…`). Attaching after a gap (35, or 40 and 45 in the matrix) is recorded (`OverlappingAttachmentsTest::test_a_new_period_after…`). |
| 7 | Refused acts change nothing | **CONFIRMED** | Both checks throw before any write. In `establish` the attachments are appended only after the validation loop. In `attach` the check comes before the append and the event. Own matrix: `events=0` for every refusal, and the counts on day 25 and day 40 are unchanged. Application tests: `store->commits` is unchanged and `findOrgan(...)` returns `null` after a refused establishment. |
| 8 | No Q-1 to Q-4 or kind-rule answer implemented | **CONFIRMED** | Backdating a *different* unit with no recorded period is still recorded (own probe: X on 15 while W has later facts → `ok`; `test_b1b_an_earlier_dated_attachment_of_a_unit_with_no_recorded_period_is_unchanged`). `detach`, `end`, `unitEnded`, `requireNoLaterFact` and `requireOpenOn` are byte-identical to HEAD. D-304 refusals still apply (`later_fact_recorded` for detach and end on 10 before an attach on 20). P5 (Q-2) and P6 (Q-3) are still `recorded`. The joint `unitEnded` result (Q-4) is unchanged. There is no kind-related code in the diff. See note N-2 for the one same-unit consequence. |
| 9 | No unrelated behaviour changed | **CONFIRMED** | The `app/` diff is limited to the two hunks in `Organ.php` (plus docblock) and the two enum cases. No `match` over `Violation` exists elsewhere in `app/`, `tests/`, `resources/` or `routes/` (grep), so the new cases break no exhaustive mapping. All suites pass (§4). The mutation survivor set is unchanged (§4). |

**Are the tests meaningful?** Yes. I ran the new tests against the HEAD version of `Organ.php`, loaded ahead of the autoloader through a scratch bootstrap, with the new `Violation` cases present. **5 of the 9 new tests fail:** `test_b1a_*` (2), `test_b1b_an_attachment_overlapping…` (1), and the application tests for the duplicate and for P4 (2). The other 4 pass on the old code by design, because they guard behaviour that must not change. This matches the guide's "RED 2: 5 failed, 4 passed".

**Is the guide accurate?** Yes. The snippets match `Organ.php:49-56` and `:108-113` exactly. The ordering statement ("`AlreadyAttached` runs first"), the situation table, the "open-ended consequence" paragraph, the test counts and the mutation figures all match what I reproduced. One wording point: the guide's table row "one-unit committee, only unit detached → ends" is protected by a guard test that also passes without the fix. That is correct, but it is not RED evidence.

**New defect introduced?** None found.

## 4. Tests reproduced

| Command (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php …`) | Result | Author's figure |
|---|---|---|
| `tests/Unit/Contexts/Governance/Domain/Organisational` | **OK (75 tests, 257 assertions)** | 75, no difference |
| `tests/Unit/Contexts/Governance/Application/Organisational` | **OK (84 tests, 375 assertions)** | 84, no difference |
| `tests/Architecture/GovernanceOrganisationalPurityTest.php` | **OK (5 tests, 6 assertions)** | OK, no difference |
| `tests/Architecture/GovernanceDomainPurityTest.php` | **OK (27 tests, 57 assertions)** | OK, no difference |
| First reviewer's `ReviewerProbeTest.php` | 4 tests; P1 fails at establishment with `duplicate_unit` (expected); P4 `refused` | — |
| Own `RereviewProbeTest.php` (boundary matrix, §3) | OK; outputs as in §3 | — |
| New tests against HEAD `Organ.php` | OrganTest: 22 tests, 3 failures; OverlappingAttachmentsTest: 4 tests, 2 failures | "5 failed" (RED 2), no difference |

**Mutation (own run).** Infection with PCOV, using the author's PHPUnit config copied to the scratchpad and the same source directories (Governance `Domain/Organisational` and `Application/Organisational`). Result: **676 mutants, 650 killed, 15 escaped, 11 not covered, 0 errors, 0 timeouts; MSI 96 %.** This is identical to the author's figures.
- The survivor set is **identical to the author's**, including line numbers.
- Against the first review's run (659 mutants, 633 killed, 15 escaped, 11 not covered), it is **identical apart from line numbers**. The only Organ survivor is `MethodCallRemoval` at `Organ.php:149` (`requireOpenOn` in `unitEnded`), which is the first review's H-11 shifted from line 134.
- All 17 new mutants are killed: 8 on lines 49-53 and 11 on lines 109-111.

## 5. New findings

**Blocking:** none.

**Non-blocking:**
- **N-1 (test coverage, `OrganTest.php:246-285`).** No committed test covers attaching *before an open* recorded period of the same unit (e.g. recorded `[20, open)`, attach on 15). That is the `until === null` branch at `Organ.php:110`. The behaviour is correct (own probe: `attachment_period_overlaps`) and the mutants on that line are killed. Even so, an explicit test would document the case. The same applies to a refusal between two recorded periods (`[10,20)` and `[30,40)`, attach on 25). The author may add these in a later authorised slice. They are not needed to close B-1.
- **N-2 (visibility, not a decision).** Every attachment is open-ended, so a *same-unit* attachment dated before, or in the gap before, any recorded period of that unit is now always refused. For example, with recorded `[10,20)` and `[30,40)`, attaching on 20 or 25 is refused, although the gap 20–30 is free. This follows directly from the authorised overlap invariant, and the guide states it (`09_…md:49`). It does not decide Q-1: backdating a unit with no recorded period is unchanged. It is recorded so that the Principal sees the full reach of the authorised rule.
- **N-3 (refusal precedence, cosmetic).** In `establish`, `requireAttachable` runs for each unit before its duplicate check. So `[ROOT, INACTIVE, ROOT]` is refused as `unit_not_active`, not `duplicate_unit`. Both refuse, so this has no effect on integrity.
- **N-4 (commit hygiene, outside B-1).** The working tree also holds unrelated uncommitted changes (Membership guide and test, `scripts/component-audit.sh`, `docs/publicdigit/*`, session files). The B-1 story commit should contain only the B-1 files. During this review, `.claude/sessions/2026-11-19.md` also appeared as modified. That change was not made by this reviewer; see §7.

**Requires Principal decision:** none new. Q-1 to Q-4 and the committee "kind" rule are still open and were not decided here or by the correction.

## 6. Verdict on B-1

**`B-1_CLOSED_WITH_NON_BLOCKING_NOTES`**

The two authorised refusals are in place in the domain (`Organ.php:49-56`, `:108-113`). Their interval logic is correct for every boundary case tested. P1a, P1b and P4 no longer reproduce. Round 7 and D-145 hold. Refused acts change nothing. Nothing outside the authorisation changed. The tests fail without the fix, and the mutation results confirm the author's figures exactly. The blocking finding B-1 can be closed. N-1 to N-4 do not block.

## 7. Limitations

- Same model family as the author; no human or external reviewer.
- Only unit-level tests with in-memory doubles (`CommandTestCase`). No persistence exists yet (S3-1c is not authorised), so nothing was checked about how periods are stored or rebuilt. A future rebuild path must apply the same invariant or validate against it.
- To run the RED check without editing the repository, the HEAD version of `Organ.php` was loaded through a scratch bootstrap.
- `git status --short`: compared with the snapshot taken at the start of this review, the only addition from this reviewer is this file. Another session made other changes while this review was running, and this reviewer touched none of them:
  - `.claude/sessions/2026-11-19.md` became modified;
  - `scripts/component-audit.sh` and `tests/js/Tooling/componentAudit.spec.js` left the list, because they were committed as `46e5bc803` (PBDIGIT-381), followed by `97298dbca`.
- The B-1 files are still uncommitted and were not part of those commits.
