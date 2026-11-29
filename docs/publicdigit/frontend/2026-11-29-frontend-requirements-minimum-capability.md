# Frontend requirements for the minimum capability (2026-11-29)

| | |
|---|---|
| **Status** | **PROPOSAL from the frontend (Session B), for the Principal and Session A. It decides nothing and authorises nothing.** Where it asks a question, the answer belongs to the Principal or to the owning context's plan. |
| **Purpose** | State what each screen of the minimum capability must show and let the user do, and what it needs from the backend, **so the backend contracts are designed for real screens** (Principal decision P-14: no screen before its contract). |
| **Scope** | Only D-423's target: **Membership → Newsletter Release 1 → the root-level Forum.** Election, Voting, Geography and general frontend work are out of scope (Principal, 2026-11-29). |
| **Story** | PBDIGIT-431. Supersedes, for the Membership screens, the 2026-11-16 request (`docs/publicdigit/architecture/reviews/2026-11-16-frontend-consumer-requirements-membership-geography.md`, PBDIGIT-365), which predates D-351 … D-451. |
| **Sources** (read for this document) | D-423, D-442 (order), D-445 (Forum R1), D-351 (Newsletter R1 scope), D-360 / D-361 (editor authority), D-58, D-151, D-158, D-161, D-168, D-213, D-150 … D-153, D-357, D-167; the M-S1 contract candidate `docs/publicdigit/membership/architecture/2026-11-26-m-s1-my-membership-read-contract.md` (PROPOSED); epics PBDIGIT-405, PBDIGIT-406; the minimum tracker in `DEVELOPMENT-STATUS.md` |

## 1. Summary for the Principal (business language)

**Agreed order (D-442):** GB-4 ✔ → S-3 ✔ → S-6e → S-5 → MEM-12 standing → S-7 Newsletter R1 → the root Forum (after S-7, D-445).

**The minimum journey needs at most four kinds of screen:**

| # | Screen | Who uses it | In the minimum target? |
|---|---|---|---|
| A | **Newsletter: write and send** | the designated editor | **yes** (S-7) |
| B | **Newsletter: opt out of a series** | a member who received an issue | **yes** (D-351 includes per-series opt-out in R1) |
| C | **Root Forum: read, post, moderate** | members; the designated moderator | **yes** (D-445: posting and the moderation minimum, one slice) |
| D | **"My membership"** | a member | **unclear: not in D-442's order** (question Q-1) |

**Not screens in the minimum journey,** as far as the records show:
- **The register import (S-5):** a "thin coordinator" with no screen defined (question Q-2).
- **Receiving a newsletter:** it is an e-mail, not a page.

**The most important questions are:**
- **Q-1:** does the minimum capability need a member-facing "My membership" page at all?
- **Q-2:** does the registrar import the register through a screen or a command?
- **Q-5:** what content format do forum posts allow?

## 2. Rules every screen follows (frontend side)
1. **Inertia pages, not JSON.**
   - Each screen is an Inertia page whose **props carry the contract's answer**.
   - Actions use Inertia `router.post` / `useForm`, never raw `fetch` (project rule for Inertia pages).
   - **Consequence for M-S1:** its candidate contract proposes a JSON `GET` route (§J, open point P-3). For a screen, an Inertia page route with the same answer as props is needed instead, or in addition.
2. **The server decides; the page explains.**
   - Every "may this person do X" comes from the server as an outcome with a **stable reason code**: Authorised, NotAuthorised or **Undetermined**, never collapsed into No.
   - The page only shows it.
   - A disabled button is an explanation, not a security control (D-330's pattern).
3. **A refusal is never shown as a negative fact.** "Cannot be shown at the moment" is not "not a member" (K-5, D-73).
4. **No "today" judgement in the browser.** Dates are shown as recorded. Anything like "you are a member today" or "currently suspended" comes from the server only (PL-13, D-356; M-S1 §D).
5. **Texts in en / de / np.** The server sends codes; the page owns the wording. No server prose in `v-html`.
6. **Privacy:**
   - a person sees only what the contract gives them;
   - editors see counts, never who opted out (D-151);
   - no internal ids except opaque references the page needs to act.
7. **Shared components and accessibility:** design-system components (`Button`, `Card`, `Modal`, `Dropdown`, `EmptyState`, `StatusBadge`), the `PublicDigitLayout` shell, keyboard operation, mobile 375 px first.
8. **Contract fixtures:** each contract comes with example answers (one per outcome) that the frontend tests use (as M-S1 §J already proposes).

## 3. Screen A: Newsletter Release 1, write and send (editor)

**Business rule (accepted):**
- Only the **designated editor** for the series and unit may send (D-58, D-360, D-361; AuthorityCheck `sendNewsletter(series, unit)`).
- R1 is **root-unit scope** only (D-351).
- **Audience:** members **in good standing** at the send's τ (D-161, D-168, D-213 (1)), minus per-series opt-outs (D-151).
- The recipient list is **frozen at sending**, with **delivery records**; a failure is **never reported as success** (master plan A-11).
- **Addresses** come from Organisation's person profile (S-3, D-354), never the login address (D-216 T-4).
- **Communication keeps no member list** (M-TDD-01 §7).

**User journey:**
1. The editor opens "Newsletters" and sees the series they may send.
2. They write an issue (subject, body), preview it, and save a draft.
3. They press **Send**. They see a confirmation: the series, the scope (whole organisation), and **how many will receive it**.
4. They confirm. The issue is sent, and the page shows the result.
5. Later they open the issue and see the delivery status counts.

**What the screen shows and needs:**

| Need | Shown as | From the backend (proposed shape; Session A decides) |
|---|---|---|
| the series this person may send | list (empty state if none) | per series: id, name, scope label; **plus the authority outcome** for the current person (Authorised / NotAuthorised / **Undetermined** with reason code) |
| the issue editor | subject, body, preview | the allowed body format (**Q-3**); length limits |
| "how many will receive it" before sending | number | a **preview count** at a stated τ (included count; excluded counts **by reason**: not in good standing, opted out, no contact address). **Counts only.** Is a preview allowed before the frozen snapshot? (**Q-4**) |
| the send result | success / refused / failed | outcome codes: `sent`, `refused(reason)` (no authority, not designated, Undetermined…), `failed(reason)`; never success on failure |
| the issue's delivery status | counts per state | per issue: snapshot size; delivered / pending / failed counts; when frozen |
| drafts and sent issues | list | per issue: subject, state (draft / sent), sent at |

**Not in R1 (do not build):**
- lower-unit scopes and the named extra capacities (D-213 (2), Release 2);
- outside subscribers (D-57);
- campaigns, templates, scheduling, analytics, open or click tracking;
- the legacy newsletter screens (frozen, D-310, D-312, D-331).

## 4. Screen B: Newsletter opt-out (member)

**Business rule (accepted):** a member may opt out **per series** and re-subscribe later; formal notices are unaffected; editors see counts only (D-151). [LQ] counsel on the legal basis (D-151, COM-03).

**Journey:**
1. The e-mail contains an "unsubscribe from <series>" link.
2. The link opens a page that confirms the opt-out for that series and offers re-subscribing.

**Needs:**
- **an opt-out link that works without signing in** (common practice and often legally expected), or a decision that sign-in is required (**Q-6**);
- the series name for the confirmation;
- outcome codes: `opted_out`, `already_opted_out`, `resubscribed`, `link_invalid_or_expired`.

The legacy `/newsletter/unsubscribe` route belongs to the frozen legacy newsletter and **is not reused** (D-331).

## 5. Screen C: the root Forum, Release 1 (members; moderator)

**Business rules (accepted; D-445 makes posting and moderation one slice; no read-only release):**
- **Read:** belonging in the root unit, so every member; lapsed or suspended members **read**; workers and guests read where placed; applicants only as Guest (D-152, D-153, D-161, D-207).
- **Post:** read ∧ the participation rule (K-7; default: in force and not suspended, D-161, D-168) ∧ the forum **open**.
  - **Open** means a moderator designation directly covers the forum (D-150, D-357, T-1).
  - Without a moderator the forum is **read-only**.
- **Moderation minimum** (D-445 M-2):
  - authority `moderate(forum)` checked at each act;
  - recorded `ModerationAct` with reason: hide, restore, lock, link duplicates;
  - **nothing deleted**;
  - a challenge is **recorded and waits**, and the act stays in effect.
- **Content model:** threads and posts (D-158). Topics are still open (Q-D4).

**Journeys:**
- **Member:** opens "Forum"; sees threads (newest activity first); opens a thread; reads posts; **posts a reply or starts a thread if allowed**, otherwise sees **why not**.
- **Moderator:** on a post or thread, chooses hide / restore / lock / link duplicate; gives a reason; confirms. The act appears in the history.
- **Author whose post was hidden:** sees that it was hidden and why. They can **record a challenge**; the page says it is recorded and waiting.

**Needs:**

| Need | Shown as | From the backend (proposed shape) |
|---|---|---|
| may I read? | the forum, or a reasoned refusal | outcome + reason code (not a member of the root unit; cannot be established) |
| is the forum open? | banner "read-only: no moderator designated yet" | `open: true/false` with reason (D-150) |
| may **I** post? | post box, or disabled with the reason | outcome + reason code: `not_in_good_standing`, `forum_closed`, `rule_says_no`, `undetermined` |
| threads | list with paging | per thread: id, title, author display name, created at, last activity, post count, locked, hidden, duplicate-of |
| posts | list with paging | per post: id, author display name, created at, body (format **Q-5**), hidden (+ reason, if the viewer may see it), edited? (**Q-7**) |
| may I moderate this? | moderation controls, or none | per forum: the moderator outcome (`moderate(forum)` at this moment); never inferred from a role name |
| moderation history | entries on the thread or post | per act: kind, reason, when, by (office or person? **Q-8**) |
| my challenge | "recorded, waiting" | outcome `challenge_recorded`; the challenge state |
| author name shown | text | D-55 (real names) as the platform default; confirm for R1 |

**Not in R1:** notifications (D-445; ME-002 / N-1 / N-2 stay undecided), unit or committee forums, reporting queues, review workflows, ideas or supports, archive (S5-g deferred), search (**Q-9**).

## 6. Screen D: "My membership" (only if Q-1 says yes)
- **The contract candidate:** M-S1 (PROPOSED). The person sees what Membership recorded about **their own** membership: dated periods (covered, in force, suspended), pending resignations, "as recorded up to <time>".
- **Outcomes to display:** `Shown`, `NoMembershipRecorded`, `NotLinked`, `NotSignedIn`, `CannotBeShown(reason)`; the last never as "not a member".
- **Frontend needs beyond the candidate:**
  - an **Inertia page route** (§2.1);
  - the **organisation's display name** in the props;
  - for `Shown` with an ended period, **why it ended** is not available (M-S1 P-1). The page will show the dates only, unless P-1 is designed;
  - "As recorded up to <time>" needs a human wording rule (time zone: the organisation's, after S-6e).
- **Acts** (resign, withdraw a resignation) are **excluded** until S3-1e (M-S1 §I).

## 7. What the frontend will not do
- **Decide** who may send, read, post or moderate, or who is in good standing. It only displays server outcomes.
- **Show screens before their contract is accepted** (Principal decision P-14), or use mock data as if it were real.
- **Extend the legacy newsletter or membership screens** (D-331).
- **Add** notifications, analytics, campaigns, unit forums or anything outside D-423 / D-445.

## 8. Questions (for the Principal and Session A)

| # | Question | Why it matters | Frontend's suggestion |
|---|---|---|---|
| **Q-1** | Is a member-facing **"My membership"** page part of the minimum capability? It is not in D-442's order | if no, the minimum journey needs only Newsletter and Forum screens; M-S1 waits | **no, for the minimum**: members see their membership through newsletter receipt and forum access; M-S1 later |
| **Q-2** | Does the registrar **import the register through a screen**, or by a command for the synthetic pilot (S-5 "thin")? | an import screen is a large screen: upload, validation report, held rows | **command for the pilot**; a screen later |
| Q-3 | Newsletter **body format**: plain text, or limited formatting (e.g. Markdown rendered and sanitised **on the server**)? | security (no `v-html` of user content) and e-mail rendering | plain text with paragraphs for R1 |
| Q-4 | May the editor see a **recipient preview count** before the frozen snapshot? | avoids surprises; counts only | yes, labelled "approximate until sent" |
| **Q-5** | Forum **post format**: plain text, or limited formatting? | the same security question as Q-3 | plain text with links for R1 |
| Q-6 | Opt-out **without signing in** (a signed link)? | usability and legal expectations | yes, a signed per-series link |
| Q-7 | May authors **edit or delete** their own posts in R1? | D-445 says history is never deleted; editing needs a rule | no editing in R1; "hide own post" only if a rule allows |
| Q-8 | Moderation history: show the **moderator's name or office**? | transparency vs privacy | the office, with the name to authorised users |
| Q-9 | Is **search** needed in the root Forum R1? | scope | no |

## 9. What happens next (proposal)
1. The Principal answers Q-1 and Q-2; the others can wait for each slice's plan.
2. Session A takes §3–§5 into the **S-7** and **Forum** tactical designs as consumer input. Each contract states its outcome and reason codes, and ships fixtures.
3. Session B builds each screen **after** its contract is accepted: test-first, with a developer guide and responsive and keyboard checks.

**Traceability:** D-423 · D-442 · D-445 · D-351 · D-360 / D-361 · D-151 · D-150 … D-153 · D-161 / D-168 · D-213 · D-331 · Principal decision P-14 · M-S1 candidate · PBDIGIT-365, 405, 406, 431.
