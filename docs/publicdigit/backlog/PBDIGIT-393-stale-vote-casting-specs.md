# PBDIGIT-393: Two vote-casting specs are stale against their pages (18 tests)

**Status:** IN PROGRESS · implementation complete 2026-11-19; Principal acceptance pending (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** **IMPLEMENTATION COMPLETE (2026-11-19); Principal acceptance pending** · authorised by the Principal (option A) · **Context:** frontend tests, vote casting (legacy election flow) · **Kind:** stale tests · **Production code changed: none**

## Resolution (2026-11-19): assertions preserved

**Spec 1:** `tests/Frontend/CreateVotingform.spec.js` (component `Pages/Vote/CreateVotingform.vue`). **9/9 pass.**

| Original test behaviour | Current implementation | New test approach | Preserved? |
|---|---|---|---|
| skip → `{no_vote:true, candidates:[]}`; un-skip without a choice → still `no_vote:true` (the bug fix) | `handleNoVoteChange` + watchers → `informSelectedCandidates` (`no_vote: hasNoCandidatesSelected`) | `#no_vote_2021_01` checkbox; latest emission | **yes** |
| "exactly 1 emission, then 2" | one action now emits the same state up to 3× (change handler + two watchers) | **adapted:** the count was incidental. Replaced by the stronger rule checked on **every** emission ("never `{no_vote:false, []}`") plus "the change was reported" | **yes, strengthened** (count dropped; documented) |
| post fields kept (`post_id`, `post_name`, `required_number`) | unchanged | same assertions | yes |
| select candidate → `no_vote:false`, 1 candidate (100) | unchanged | `#candidate-100` | yes |
| deselect all → `no_vote:true`, `[]` | unchanged | same | yes |
| un-skip then select → `no_vote:false` | unchanged | same + every-emission rule | yes |
| skip disables candidates / un-skip re-enables | `:disabled="candidate.disabled \|\| noVoteSelected"` | `input[id^="candidate-"]`, `element.disabled` (and the count, 2) | yes |
| production bug pattern never final | unchanged | same + every emission | **yes, strengthened** |
| rapid toggling → consistent final state | unchanged | same | yes |

**Spec 2:** `tests/Frontend/CreateVotingPage.spec.js` (the **live** ballot page). **7/9 pass; 2 known red.**

| Original test behaviour | Current implementation | New test approach | Preserved? |
|---|---|---|---|
| empty, un-skipped position rejected (`isValid` false) | `validateAllPosts()` | `issues().length > 0` + payload never has the bug pattern | **yes** (+ payload check) |
| …message says "select at least one candidate" and "Skip" | message `No selection for: <post>` | `/\bselect\b/i`, `/skip/i` | **yes: FAILS → PBDIGIT-396 F-2** |
| two empty positions → 2 issues, each named | same | same | yes |
| skip with no candidates accepted | `toggleNoVote` → no issue; payload `no_vote:true, []` | page handler, `buildVoteData()` | yes (+ payload) |
| selected candidates accepted | `toggleCandidate` | same; payload `[100]` | yes (+ payload) |
| regional empty position rejected, named | regional posts in `allPosts` | `regional_posts` prop | yes |
| submit disabled while invalid (`canSubmit` false; `validationSummary.hasIssues`) | `canSubmit` (agreement + all posts complete); `validationSummary` no longer exists | `canSubmit` false; `issues().length > 0`; **plus a control:** becomes true once valid | yes (+ control) |
| positions validated independently (1 issue: VP) | same | same | yes |
| helpful message names the post + "select" + "Skip" | see above | same | **name yes; guidance FAILS → F-2** |
| production pattern (`National Deligate`, req 3, empty) caught | same | issues; `canSubmit` false; never in payload | **yes, strengthened** |

**What the spec rewrites needed:**
- **The page API:** the spec used `form.national_selected_candidates`, `validateVoteData()` and `validationSummary`, none of which exist any more. It now uses the page's own `toggleCandidate` / `toggleNoVote` / `validateAllPosts` / `buildVoteData` / `canSubmit`.
- **Stubs:** the obsolete stub names were replaced by `ElectionLayout`, `WorkflowStepIndicator`, `VoteSummary`, `PostSection`, `ConfirmationModal`.
- **Fixtures:** exact counts only, so no assertion depends on PBDIGIT-396 F-1.

**Mutation probes** (temporary production edits, all reverted; `git diff resources/js/Pages` empty):

| Probe | Change | Tests that failed |
|---|---|---|
| M1 | `CreateVotingform.vue`: `no_vote: false` (the original production bug) | 5 |
| M2 | `CreateVotingform.vue`: candidates never disabled | 1 |
| P1 | `CreateVotingPage.vue`: `buildVoteData` sends empty un-skipped positions | 2 more than the known red |
| P2 | `CreateVotingPage.vue`: validation ignores skip | 2 more ("skip accepted", "independent") |
| P3 | `CreateVotingPage.vue`: `canSubmit` ignores completeness | 2 more |

**Product findings** (reported, not fixed): **PBDIGIT-396**:
- **F-1:** the displayed rule is "up to N", but "exactly N" is enforced, while the server accepts up to N.
- **F-2:** the error message gives no guidance.
- One suspected finding was withdrawn after checking (the skip control does respect the election's setting).

**Guide:** `developer_guide/frontend/07_vote_casting_specs.md`.

## Acceptance criteria
- [x] both files load;
- [x] every original behavioural assertion accounted for (tables above);
- [x] tests reflect the current page contract;
- [x] no assertion weakened or removed (one incidental count replaced by a stronger rule, documented);
- [x] mutation evidence;
- [x] real product findings reported separately (PBDIGIT-396);
- [x] affected and full-suite results recorded (PBDIGIT-393 commit message and report);
- [ ] Principal acceptance.

---
*Original finding (2026-11-19, kept for history):*

## Finding (verified)
Both files never loaded in Vitest before PBDIGIT-392. Now they load, and every test fails because the specs describe an older version of the pages:
- **`tests/Frontend/CreateVotingform.spec.js` (9 tests):** they look for `input[name="no_vote_option"]`.
  - The attribute was removed on 2026-02-06 (`7399090f6`, "translation voting system").
  - The skip checkbox is now `id="no_vote_<post_id>"`.
  - Result: "Cannot call setValue on an empty DOMWrapper".
- **`tests/Frontend/CreateVotingPage.spec.js` (9 tests):** "Cannot read properties of undefined (reading 'user')". The page now needs data the old props do not supply.

## Why not fixed in PBDIGIT-392
Making them pass means **rewriting what they assert about casting a vote** (the "skip this position" choice; per-position validation; when submission is allowed). That can surface real voting-behaviour questions. It needs its own story, with the owner of the voting flow, test-first against today's pages, without weakening any assertion.

## Options (for the Principal)
- **A.** Rewrite both specs against the current pages (selectors and props), keeping every behavioural assertion. Any assertion that then fails is reported as a possible real defect, not "fixed".
- **B.** Retire the two specs if the legacy vote-casting pages are scheduled for replacement by the new Voting context (Voting is deferred, D-146).

**Recommendation:** A. They guard the "no-vote" rule, which matters for ballot integrity while the legacy flow is live.

**Traceability:** PBDIGIT-392 · `7399090f6`.
