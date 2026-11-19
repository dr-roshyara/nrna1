# 07. The vote-casting specs: what they protect and how they work (PBDIGIT-393)

**Purpose:** two specs guard how a voter's choice for each position becomes the vote sent to the server. They were rewritten against today's pages in PBDIGIT-393 without dropping any behavioural assertion.

## The business rules
1. **No silent blanks.** A position is either **skipped** (`no_vote: true`, no candidates) or has candidates (`no_vote: false`). **`{ no_vote: false, candidates: [] }` must never be emitted or sent.** That pattern was a real production bug: a blank that the server could not tell apart from an error.
2. **An empty, un-skipped position is rejected,** naming the position. The voter must choose or skip.
3. **Positions are independent;** national and regional are treated alike.
4. **No submission while any position is invalid** (`canSubmit`).
5. **The error message tells the voter what to do:** select a candidate or Skip. **Today the message only names the position** (`No selection for: <post>`). The assertion stays and fails (**known red**, PBDIGIT-396 F-2).

The server stays authoritative (it validates again, `VoteController`). The page only guides the voter and assembles the payload.

## Architecture and data flow
- **Live ballot:** `Pages/Vote/CreateVotingPage.vue`, rendered by `VoteController.php:458`.
  - Per-position state: `selectedCandidates[postId]`, `noVoteSelections[postId]`.
  - Changed by `toggleCandidate(post, candidate)` / `toggleNoVote(post)`, which `PostSection` calls.
  - Checked by `validateAllPosts()` → `[{ postId, msg }]`.
  - Gated by `canSubmit`; the payload is built by `buildVoteData()`.
  - Submitted with Inertia `useForm().post`.
  - The skip control appears only when `election.no_vote_option_enabled` (`PostSection.vue:104`).
- **`Pages/Vote/CreateVotingform.vue`:** an older per-position component that emits `add_selected_candidates`. It is used only by `Pages/Vote/Create.vue`; **no controller rendering it was located**. The demo flow has its own copy (`Pages/Vote/DemoVote/CreateVotingform.vue`, not covered here).

## How the specs work
- **`tests/Frontend/CreateVotingPage.spec.js`:**
  - **Mount:** the real page with props `national_posts`, `regional_posts`, `user_id`, `user_name`, plus an i18n instance and a `route` mock. Stubbed: `ElectionLayout`, `WorkflowStepIndicator`, `VoteSummary`, `PostSection`, `ConfirmationModal`.
  - **Interaction:** through the page's own handlers (helpers `choose(postName, id)`, `skip(postName)`).
  - **Assertions:** on `validateAllPosts()`, `canSubmit` and `buildVoteData()`.
  - **Fixtures use exact counts only:** whether a `maximum` election may submit fewer than N is an open product question (PBDIGIT-396 F-1).
- **`tests/Frontend/CreateVotingform.spec.js`:**
  - **Selectors:** the real checkboxes, `#no_vote_<post_id>` and `#candidate-<candidacy_id>`.
  - **The rule is checked on every emission.** One click emits the same state up to three times (the change handler plus two watchers), so the old exact-count checks were incidental and are replaced by the stronger rule.

## Testing
```bash
npx vitest run --cache=false tests/Frontend/CreateVotingform.spec.js tests/Frontend/CreateVotingPage.spec.js --exclude '.claude/**'
```
**Expected:** 16 passed and 2 failed (the two guidance assertions, PBDIGIT-396 F-2), until the Principal decides F-2.

**Mutation probes used** (temporary; revert and check `git diff resources/js/Pages`):
- the original bug `no_vote: false`;
- candidates not disabled on skip;
- `buildVoteData` sending empty positions;
- validation ignoring skip;
- `canSubmit` ignoring completeness.

**Each made at least one test fail.**

## Pitfalls
- **Do not "fix" a red guidance assertion by loosening it.** The fix is a decision on PBDIGIT-396 F-2, then the message, en/de/np.
- **Do not change voting behaviour from a test story.** F-1 ("up to N" shown, "exactly N" enforced) is a business-rule question; legacy voting is under D-331 (no new features; correctness fixes only with a decision).
- **Mutation probes edit production files.** Always revert, and check the diff is empty before committing.

**Traceability:** PBDIGIT-393 · PBDIGIT-396 · D-330 · D-331.
