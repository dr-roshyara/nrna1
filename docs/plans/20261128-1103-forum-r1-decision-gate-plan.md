# Plan: the root-Forum Release 1 decision gate (PBDIGIT-428)

**DECIDED (D-445, 2026-11-28): M-1 = (b), M-2 = (a), M-3 = (b).** *(Originally: CANDIDATE — for the Principal's review.)* No design, no code, no implementation authorised.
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

## 3. The three unresolved matters

Every reference below was verified in the repository. Abbreviations:
- **DR** is the decision register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`.
- **D-158 design** is `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md`.

Quotations are verbatim.

### M-1 — A "knowledge-sharing" Forum that, under the accepted rules, nobody can post in
**Records in tension:**
- **D-423** (DR:2608): "a root-level knowledge-sharing Forum".
- **D-150** (DR:1011): "A forum for which no moderator is designated … is read-only … posting opens once a competent committee designates a moderator covering it at a sitting. No unmoderated posting; no assumed moderator."
- **D-357 (Q-S3D-5)** (DR:2255): "forum coverage is direct only (each forum needs its own designated moderator; otherwise read-only, D-150)".
- **D-360 (1)** (DR:2272): forum moderator authority "deferred to the Forum phase".

**Consequence:** until a moderator covers the root Forum and moderator authority exists, the Forum holds **no content at all**. A Forum without posting delivers access and visibility, but it shares no knowledge. D-423's stated target would then not be met within the minimum journey.

| Option | Meaning | Trade-off |
|---|---|---|
| (a) The minimum target is met by a readable Forum | R1 = the root Forum, readable by everyone (D-152); posting is a later release | Smallest. But the "knowledge-sharing" in D-423 is not delivered; this reinterprets D-423's target |
| **(b) Posting belongs to the minimum target** | The minimum journey ends with a root Forum members can post in, under D-150's moderator rule | Delivers D-423's target as written. Needs the moderation minimum (M-2) inside the minimum journey |

**Principal Architect recommendation:** (b). D-423 names a knowledge-sharing Forum; only posting delivers it.

**Decision required:** does the minimum target include posting in the root Forum, (a) or (b)?

### M-2 — D-423 excludes "moderation infrastructure", but accepted rules require moderation once posting opens
**Records in tension:**
- **D-423 (2)** (DR:2608): "Not included unless an accepted rule requires it: unit forums, notifications, challenges, moderation infrastructure, wider deliberation. The accepted Forum rules apply unchanged (D-150 … D-153, D-158, D-161, D-168, D-357, D-360)."
- **D-150** (above): posting needs a designated, covering moderator.
- **D-158 design** :37: "every moderation act can be challenged"; :94: moderation acts are "Hide, restore, lock, link duplicates; each with a reason", never "Deletion of history"; :114: a `ModerationAct` needs "`AuthorityCheck(moderate(forum))` = Authorised at the act's time, stored as basis".
- **D-167** (DR:1124): "a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body".
- **D-71** (DR:646): a challenged moderation decision stays effective meanwhile.

**Consequence:** this matters only if M-1 = (b). Once posting opens, D-423's own "unless an accepted rule requires it" clause brings in exactly what D-150, D-158 and D-167 name. The question is how far that reaches.

| Option | Included when posting opens | Trade-off |
|---|---|---|
| **(a) Exactly what an accepted rule names** | A forum-moderator designation and direct-coverage check (D-150, D-357; T-1 `OfficeCoverageAsAt`, D-216, **not built**). Moderator authority `AuthorityCheck(moderate(forum))` (K-5; deferred by D-360 to this phase). A recorded `ModerationAct` with reason and basis (hide, restore, lock, link duplicates). A challenge **recorded and waiting**, with no reviewing workflow (D-167, D-71) | Faithful to every accepted rule; a larger slice. Explicitly no notifications, no reporting queue, no reviewing body, no unit forums |
| (b) A moderator only, no moderation acts in the minimum | A designated moderator opens posting (D-150); acts come later | Smaller. But a moderator who cannot hide a post makes D-150's "no unmoderated posting" hollow, and it departs from the accepted D-158 design (:114) |

**Principal Architect recommendation:** (a). Each item is named by an accepted rule, and nothing else is added.

**Decision required:** when posting opens, is the moderation minimum (a) or (b)?

### M-3 — D-423 (3): "read-only first" is recommended but not decided
**Record:** **D-423 (3)** (DR:2608): "Sequencing — recommended, not decided here. Read-only first: D-150 allows a forum without a moderator to be read-only. Posting comes later, with moderator coverage (S3-1d-3, deferred by D-360). The Principal decides this when the Forum slice is planned."

**Consequence:** this decides how the Forum's own work is sliced. **It does not move the Forum within D-442's order:** the Forum stays after S-7 (D-423 (1), D-442).

| Option | Meaning | Trade-off |
|---|---|---|
| **(a) Two slices, read-only first** | **R1a:** the root Forum, readable (access, visibility, reading). **R1b:** moderator coverage, posting and the M-2 minimum. Each with its own plan, test-first build, review and acceptance; both inside the minimum target if M-1 = (b) | Small, verifiable steps; exactly D-423 (3)'s recommendation. R1a alone shares no knowledge |
| (b) One slice | Read-only and posting together | Fewer gates; one larger, riskier slice |

**Principal Architect recommendation:** (a).

**Decision required:** confirm D-423 (3)'s sequencing, (a) or (b).

### Noted, not asked now
- **The context name** (the ratified baseline :89 and D-214 say "Deliberation"; the model document §36 calls it provisional, :499 and :515) is settled in the Forum's own tactical design. Recommendation for then: `Deliberation` in the code, "Forum" for members.
- **No change to D-442's order.** The Forum's tactical design is written at its turn, after S-7's plan. S-3 stays the priority.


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
- [x] The Principal answered M-1 = (b), M-2 = (a), M-3 = (b) → **D-445**
- [x] PBDIGIT-347 input appended (`315ec8f6e`); PBDIGIT-424 items 13–17 appended; FWJ-F1 roadmap row updated; PBDIGIT-428 done

## 8. Risks
- **Over-reading D-423 (2):** including moderation work beyond what an accepted rule names. M-2 (a) lists only named items.
- **The review's material being treated as decided.** It is recorded as input to PBDIGIT-347, labelled undecided.

## 9. Open questions
M-1 … M-3 above. Nothing else is invented.

## 10. Next actions
On the Principal's answers: record the D-number, do the §6 records actions, mark PBDIGIT-428 done. The R1 Forum tactical design follows at its turn (after S-7's plan, D-442); this gate authorises no implementation and changes no sequencing.

**Traceability:** D-51, D-52, D-54, D-55, D-71, D-146, D-150 … D-153, D-158, D-161, D-164, D-167, D-168, D-214, D-216, D-349, D-357, D-360, D-423, D-442 · PBDIGIT-347, PBDIGIT-405, PBDIGIT-424, PBDIGIT-428 · roadmap FWJ-F1.
