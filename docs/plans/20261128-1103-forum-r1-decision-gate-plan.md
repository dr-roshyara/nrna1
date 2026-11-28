# Plan: the root-Forum Release 1 decision gate (PBDIGIT-428)

**CANDIDATE — for the Principal's review. Decisions only; no design, no code, no implementation authorised.**
**Story:** PBDIGIT-428 (re-scoped 2026-11-28 by the Principal: "R1 decision gate (Recommended)") · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-28-pbdigit428-forum-canonical-discovery-inventory.md` · **Origin:** the Principal DDD Architect's Forum review and operating-protocol response (2026-11-28), adopted by the Principal · **Runs in parallel with:** S-3 (PBDIGIT-427; the Principal: "Both in parallel").

Engineering briefing: skipped — not a product change (a decision gate; no production path is changed), and no knowledge package covers the Deliberation context.

**Risk tier:** not classified — no product file is changed. The Forum's own tactical-design plan will classify its paths when they can be named.

## 1. Objective
Answer the questions that block a root-Forum Release 1 tactical design, **using only the accepted decisions**. D-423 (3) says: "The Principal decides this when the Forum slice is planned." This gate is that moment. It does not plan the Forum slice itself.

## 2. Background: what the inventory established
- **The Forum's strategy is largely decided.** Deliberation is a supporting context that owns forums, posts, moderation acts, forum-access decisions and motions before submission. It never owns belonging, authority or membership (ratified baseline :89).
- **Already decided:**
  - read and post rights: D-152, D-153, D-161, D-168, K-7;
  - supports are counted, not named: D-52;
  - pseudonyms are set per forum: D-55;
  - Governance owns a motion from submission: D-51;
  - no duty to respond to a popular idea: D-54;
  - no default authority: D-167;
  - forum data lives in the organisation's database: D-164.
- **No Deliberation code exists.** Governance already has `PositionKind::forumModerator` and K-7 `ParticipationRule`.
- **PBDIGIT-347** is the existing discovery story for the wider hybrid forum (Q-D1 … Q-D5 open). The review's idea → proposal → agenda material is added there as input (§6); it is not R1.
- **Two conflicts block an R1 design** (inventory §F 1–2), as set out in §3.

## 3. The two conflicts, stated from the decisions

**C-A — a "knowledge-sharing" Forum that nobody can post in.**
- D-423 defines the target as "a root-level knowledge-sharing Forum".
- D-150: a forum without a designated moderator is read-only. "No unmoderated posting; no assumed moderator."
- D-357 (Q-S3D-5): coverage is direct only, so each forum needs its own moderator.
- D-360 (1): forum moderator authority was deferred "to the Forum phase".
- D-423 (3) recommends "read-only first", but has not decided it.

A read-only root Forum without a moderator **holds no content at all**. It would deliver access and visibility, but no knowledge sharing.

**C-B — D-423 (2) excludes "moderation infrastructure … unless an accepted rule requires it", and accepted rules require it once posting opens.**
- D-150: posting opens only once a competent committee designates a moderator covering the forum at a sitting.
- D-158's accepted design (`docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md`):
  - every moderation act can be challenged (:37);
  - a `ModerationAct` requires `AuthorityCheck(moderate(forum))` = Authorised at the act's time (:114).
- D-167: a challenge "is recorded and waits" until a reviewing body is named (design :185).

So the exclusion bites only while R1 stays read-only.

## 4. Questions for the Principal (each with options and a recommendation)

### Q-F1 — What does root-Forum R1 deliver?
| Option | Meaning | Consequence |
|---|---|---|
| (a) Read-only only | The root Forum exists and is readable by everyone (D-152); no posting in R1 | Smallest; no moderation work; **but no knowledge is shared**, so D-423's goal is not met; posting becomes a later release |
| (b) Posting in one slice | R1 includes moderator coverage, posting and the minimal moderation rules (Q-F2) | Meets the goal; one larger slice |
| **(c) Two slices, both in the minimum target** | **R1a:** the root Forum, read-only (access, visibility, reading). **R1b:** moderator coverage and posting (Q-F2). Each slice has its own plan, test-first build, review and acceptance | Meets the goal in small, verifiable steps (D-423 (3)'s "read-only first", then posting) |

**Recommendation: (c).** It keeps D-423 (3)'s order, and each step delivers something verifiable. It also meets the "knowledge-sharing" target at the end of the minimum journey, not in a later release.

### Q-F2 — When posting opens (R1b, or (b)), which moderation rules are "required by an accepted rule" (D-423 (2))?
| Option | Included |
|---|---|
| **(a) The minimum each accepted rule requires** | A forum-moderator designation and **direct coverage** check (D-150, D-357; T-1 `OfficeCoverageAsAt`, D-216, not built yet). Moderator **authority** `AuthorityCheck(moderate(forum))` (K-5; D-360 deferred it to this phase). A recorded **`ModerationAct`** with reason and basis (hide, restore, lock, link duplicates; never deletion of history; D-158 design :94, :114). A **challenge recorded and waiting**, with no reviewing workflow (D-167, D-71) |
| (b) Moderator only, no moderation acts in R1 | A designated moderator opens posting (D-150), but cannot act on posts yet | Smaller, but a moderator who cannot hide a post makes D-150's "no unmoderated posting" hollow, and it departs from D-158 §3.3 |

**Recommendation: (a).** Each item is named by an accepted rule. Nothing else is added: no notifications, no reporting queue, no reviewing body, no unit forums.

### Q-F3 — Which context name do the code and records use?
- The ratified baseline and D-214 say **"Deliberation"**.
- The model document §36 calls the name provisional, pending the Principal's choice (:499, :515).
- D-146 says "Membership Forum"; the register at :2186 says "Forum".

**Recommendation:** confirm **Deliberation** as the bounded-context name (`app/Contexts/Deliberation`), with "Forum" as the product name the member sees.

### Q-F4 — When is the R1 Forum tactical design written?
- (a) Now, in parallel with S-3.
- **(b) After this gate, but after S-7's plan (Newsletter R1), following D-442's order. The Forum stays last.**

**Recommendation: (b).** The Forum follows Newsletter R1 (D-423 (1)). The gate's answers are recorded now, so nothing blocks the Forum when its turn comes.

## 5. What this gate does not decide (left as is)
- The wider hybrid forum (Q-D1 … Q-D5, PBDIGIT-347): topics, Q&A, ideas, supports, following, public reading.
- The idea → proposal → agenda lifecycle. D-51 already sets the ownership split (Deliberation before submission, Governance from submission). **Agenda pathways and thresholds are Governance's constitutional rules**, to be discovered there, not in the Forum.
- The pilot organisation (DB-4), unit and committee forums, notifications, archive and closing (D-349), analytics.

## 6. Records actions included in this gate (documentation only)
- **PBDIGIT-347:** append the Principal DDD Architect's Forum review of 2026-11-28 as additional input:
  - the six democratic functions;
  - the idea lifecycle;
  - the distinction between interest, support, maturity, eligibility and authority;
  - the safeguards;
  - Paths A–D, marked as questions for Governance.

  It decides nothing.
- **To PBDIGIT-424 (records correction), not fixed here:**
  - the brief and the model document still state D-53's tribunal default (superseded by D-167);
  - some documents cite the PROPOSED baseline rev3 instead of the ratified rev 4;
  - FWJ-F1 and PBDIGIT-405 / FOR-01 state conflicting dependencies;
  - legacy `MemberStatus::canParticipateInForums()` contradicts D-161 / D-168 (a code observation, recorded only).

## 7. Task checklist
- [x] Canonical-discovery inventory saved and committed (`efa39dc81`)
- [x] This gate plan
- [ ] The Principal answers Q-F1 … Q-F4 → recorded as one D-number (next free: D-445)
- [ ] PBDIGIT-347 input appended; PBDIGIT-424 items appended; FWJ-F1 roadmap row updated; PBDIGIT-428 marked done

## 8. Risks
- **Over-reading D-423 (2):** including moderation work beyond what an accepted rule names. Q-F2 (a) lists only named items.
- **The review's material being treated as decided.** It is recorded as input to PBDIGIT-347, labelled undecided.

## 9. Open questions
Q-F1 … Q-F4 above. Nothing else is invented.

## 10. Next actions
On the Principal's answers: record the D-number, do the §6 records actions, mark PBDIGIT-428 done. The R1 Forum tactical design follows at its turn (Q-F4).

**Traceability:** D-51, D-52, D-54, D-55, D-71, D-146, D-150 … D-153, D-158, D-161, D-164, D-167, D-168, D-214, D-216, D-349, D-357, D-360, D-423, D-442 · PBDIGIT-347, PBDIGIT-405, PBDIGIT-424, PBDIGIT-428 · roadmap FWJ-F1.
