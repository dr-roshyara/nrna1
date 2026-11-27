# Plan — PBDIGIT-396 F-2: guide the voter on an empty ballot position (EP-01)

| Field | Value |
|---|---|
| **Status** | **APPROVED and IMPLEMENTED.** The Principal approved the EP-01 plan (2026-11-27); this approval is also the D-331 decision for this one correctness fix. Implementation was approved after verification |
| **Story** | `docs/publicdigit/backlog/PBDIGIT-396-live-ballot-selection-rule-and-error-guidance.md`: **finding F-2 only** (F-1 stays open) |
| **Engineering path** | First advisory pilot of the EKS engineering path (EKS-71: `npm run engineering-path:classify`) |

## Objective

A voter who leaves a ballot position neither chosen nor skipped is told **how to continue**, in their language. The message mentions Skip only when the ballot actually offers it.

## Background

- **Today's message** is `No selection for: <post>`. It is hard-coded in English in `validateAllPosts()` (`CreateVotingPage.vue`), while the rest of the page uses `$t('pages.voting.…')`.
- **The original specification** required guidance to select or Skip. `tests/Frontend/CreateVotingPage.spec.js` kept that as two **known-red** assertions.
- **When Skip is offered:** unless the election disables it (`election?.no_vote_option_enabled ?? true`, the condition the post cards use).
- **Its real label** is "Skip this position" / "Diese Position überspringen" / "यो पद छोड्नुहोस्".

## Scope

**Allowed (5 files):**
- `resources/js/Pages/Vote/CreateVotingPage.vue`
- `tests/Frontend/CreateVotingPage.spec.js`
- `resources/js/locales/pages/createvotingpage/{en,de,np}.json`

**Prohibited:**
- F-1 and the "Select exactly N" message or rule;
- the meaning of Skip; ballot structure; `buildVoteData`;
- the backend; eligibility; anonymity; the database;
- other translations; refactoring.

## Design decisions

| # | Decision | Reason |
|---|---|---|
| 1 | The message moves to translation keys `pages.voting.errors.no_selection_or_skip` / `.no_selection`, with `{post}` | The voter reads their own language; the page is otherwise fully translated |
| 2 | The Skip variant is chosen by the **same expression** the post cards use | The message can never offer a control the voter cannot see |
| 3 | The message quotes each language's **real** Skip label | The voter can find the button the message names |
| 4 | The wording avoids "at least one" | The page still enforces "exactly N" (F-1, open); "at least one" would mislead |
| 5 | The spec loads the **real** English page messages | Assertions check the text a voter reads, not bare keys |

**Wording (approved; Nepali pending a native-speaker review):**

| | Skip offered | Skip disabled |
|---|---|---|
| EN | Please select your candidate(s) for {post}, or choose "Skip this position". | Please select your candidate(s) for {post}. |
| DE | Bitte treffen Sie für {post} Ihre Auswahl oder wählen Sie „Diese Position überspringen“. | Bitte treffen Sie für {post} Ihre Auswahl. |
| NP | कृपया {post} का लागि आफ्नो उम्मेदवार छान्नुहोस्, वा "यो पद छोड्नुहोस्" रोज्नुहोस्। | कृपया {post} का लागि आफ्नो उम्मेदवार छान्नुहोस्। |

## Task checklist

- [x] EKS classification: **R2** (the spec, a voting guard); page and locales R1
- [x] Test-setup change alone is behaviour-neutral (still 2 failed / 7 passed)
- [x] RED: 7 failed on assertions (2 known + 5 new: Skip offered, Skip disabled, locale parity ×3)
- [x] GREEN: translations, then the one page line → 14/14
- [x] Deliberate breakages 4/4 caught (default Skip off · never Skip · always Skip · post name dropped); file restored identical
- [x] Regression: 20/20 frontend spec files, 235 passed / 3 skipped (pre-existing); locale specs 2/2; JSON valid
- [x] Scope: only the 5 files; F-1 line unchanged

## Progress

| Date | State |
|---|---|
| 2026-11-27 | Prepared (RED reproduced) → plan approved → implemented and verified → committed with this plan |

## Risks

- **Nepali wording** is not yet reviewed by a native speaker (follow-up; not blocking).
- **F-1** (shown "up to N" vs enforced "exactly N") remains a live correctness question.

## Open questions

None for F-2. F-1 needs a Principal business decision (PBDIGIT-396 options C then A).

## Pilot evidence (EKS advisory pilot #1)

| Question | Answer |
|---|---|
| Classification | R2, from the guarded spec; the page and locales are R1. Proportionate |
| Did EP-01 help? | Yes. Before any code it found the Skip-disabled case, the real Skip label, and the test rendering bare keys |
| Effort | Implementation + verification ≈ 2½ min of agent time. Preparation ran in one earlier session. Human review rounds were the largest cost (not measured) |
| Useful | Risk tier placed the plan exactly at the voter-facing behaviour; quick npm entry point; clear RED/GREEN/mutation evidence |
| Noise | The repeated "change contract not yet available (EKS-60)"; vitest also collecting worktree copies unless run with `--exclude '.claude/**'`; review overhead larger than the change |
| Observations (no rule changed) | The live ballot page is only R1 although it builds the submitted vote (input for EKS-69); test-only edits to voting guards land at R2 (watch for friction) |

## Next actions

1. Native-speaker review of the Nepali wording.
2. A second small pilot, run with minimal review, before any EKS change (Principal, 2026-11-27).
3. F-1 only after a Principal business decision.

**Traceability:** PBDIGIT-396 (F-2) · PBDIGIT-393 · D-331 · EKS-71 (engineering path) · test command `npx vitest run tests/Frontend/CreateVotingPage.spec.js --exclude '.claude/**'`.
