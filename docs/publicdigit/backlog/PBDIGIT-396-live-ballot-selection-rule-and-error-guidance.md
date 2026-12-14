# PBDIGIT-396: Live ballot findings: the "up to N" rule is shown but "exactly N" is enforced; the error does not say "select or Skip"

**Status:** PROPOSED · F-1 deferred, out of scope; F-2 done (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** **F-1 DEFERRED: OUT OF SCOPE (Principal, 2026-11-29: "election is out of scope"; consistent with D-146)**. The finding is kept as evidence; no decision or work until Election and Voting return to scope · **F-2 DONE** (2026-11-27; see F-2 below) · found 2026-11-19 by Session B while rewriting the vote specs (PBDIGIT-393) · **Context:** legacy vote casting (`resources/js/Pages/Vote/CreateVotingPage.vue`, the live ballot rendered by `VoteController.php:458`) · **Kind:** product findings in a vote-casting area · **NOT authorised:** no voting behaviour was changed; a Principal decision is needed

## F-1: the displayed and the enforced selection rule differ (business impact: high)
- **What the voter is told:** for an election whose `selection_constraint_type` is `maximum` (the default from `Election::getSelectionConstraintType()`), the page says "Select up to {max} candidate(s) per post" (`CreateVotingPage.vue:101-102`).
- **What the page enforces:** **exactly** `required_number` for every post not skipped:
  - `validateAllPosts()`: `else if (n !== req) … "Select exactly …"` (`:585-595`);
  - `votingProgress`: a post counts as complete only when `length === required_number`, and `canSubmit` requires every post complete (`:436-457`).
- **What the server accepts:** `VoteController.php:1224-1231`:
  - for an election, `$isSelectAllRequired` is `false`;
  - validation uses the per-election constraint (`selection_constraint_type`, `_min`, `_max`).
- **Consequence:** in a `maximum` election, a voter who wants to vote for fewer than N candidates cannot submit, although the page says they may and the server would accept it. They must pick N or skip the whole position. **This can change how people vote.**
- **Not verified:** behaviour in the running app; which constraint each real election uses; whether `exact` / `minimum` / `range` elections are affected the other way.

## F-2: the error does not guide the voter (business impact: low to medium)
- **Today's message:** for a position neither chosen nor skipped, the message is `No selection for: <post>`.
- **The original specification** required it to tell the voter to **select at least one candidate or Skip**.
- **The test:** `tests/Frontend/CreateVotingPage.spec.js` keeps that assertion (two tests, **known red**).
- **Message source:** the page builds it in code (`validateAllPosts`), not from translations.
- **✅ DONE 2026-11-27** (Principal-approved EP-01; this approval was the D-331 decision for this one fix). Plan: `docs/plans/20261127-1243-pbdigit-396-f2-ballot-empty-position-guidance-plan.md`.
  - **Behaviour:** the message now comes from translations (`pages.voting.errors.no_selection_or_skip` / `.no_selection`, en/de/np). It tells the voter to select their candidate(s) for the position or choose the real Skip control ("Skip this position"), and mentions Skip **only when the ballot offers it**.
  - **Tests:** the two known-red assertions now pass unchanged; 5 new tests; 14/14 green.
  - **Follow-up:** a native-speaker review of the Nepali wording.
  - **F-1 is unchanged and still open.**

## Withdrawn while checking (not a defect)
**F-x "skip offered although abstaining is disabled": NOT A DEFECT.** `components/PostSection.vue:104` shows the skip control only `v-if="noVoteEnabled"`, and the page passes `election?.no_vote_option_enabled` (`CreateVotingPage.vue:137, :177`).

## Related observation (no defect claimed)
- **Possibly unused:** `resources/js/Pages/Vote/CreateVotingform.vue` is used only by `Pages/Vote/Create.vue`, and no controller rendering `Vote/Create` was located (`grep` of `app/`, `routes/`).
- **The demo flow** uses its own copy, `Pages/Vote/DemoVote/CreateVotingform.vue`.
- **Its spec still passes and guards the rule**, but it may protect code that no user reaches.

## Options (Principal)
- **F-1:**
  - **A.** Make the page's validation and progress follow the election's constraint as the server does (the server stays authoritative; the page only mirrors it for guidance).
  - **B.** Keep "exactly N" and change the displayed text and the server rule to match (a business-rule change for `maximum` elections).
  - **C.** Investigate real elections' constraints first.
  - **Recommendation:** C, then A. Legacy voting is frozen for new features (D-331), but this is a potential correctness defect, which D-331 allows fixing.
- **F-2:** improve the message (via translations, en/de/np), or accept today's wording and change the assertion by a recorded decision.

**Traceability:** PBDIGIT-393 · D-330 · D-331.
