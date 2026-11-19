# PBDIGIT-393: Two vote-casting specs are stale against their pages (18 tests)

**Status:** OPEN (found 2026-11-19 by Session B in PBDIGIT-392) · **Context:** frontend tests, Voting / vote casting (legacy election flow) · **Kind:** stale tests · **Not authorised**: rewriting them is test redesign in a vote-casting area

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
