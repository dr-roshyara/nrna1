# PBDIGIT-428 canonical-discovery inventory: what is already decided about the Forum / Deliberation

**Date:** 2026-11-28 · **By:** a read-only subagent commissioned by Session A (evidence, not a decision; it decides nothing) · **For:** PBDIGIT-428 (Forum DDD discovery) and the Principal DDD Architect's Forum review of 2026-11-28 · Saved verbatim below the line.

> **Consequence recorded by Session A:** most of F-01 … F-12 is already COVERED or PARTIAL by existing decisions, and an earlier discovery story exists (PBDIGIT-347, brief `docs/publicdigit/architecture/reviews/2026-11-13-deliberation-discovery-brief.md`, Q-D1 … Q-D5 open). Under canonical discovery (consume or extend, never re-create), PBDIGIT-428's scope must be re-set by the Principal before any plan is written.

---

# Forum / Deliberation: what has already been decided or discovered

This was a read-only pass. I did not edit anything.

Abbreviation: **DR** = `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`.

**Status of the decisions.** The DR header for D-33…D-64 marks them as "PROPOSED discovery evidence. Working decisions only" (DR:578). D-50…D-56 were later consumed by the accepted D-158 design and by the ratified baseline (D-214). The ratified baseline is `publicdigit-strategic-ddd-baseline.md` rev 4, with its status note at :356-358. **`-rev3.md` is not the latest baseline**: it is the PROPOSED rev 3. Revision 1.3 says Revision 1 "wrongly cited …-baseline-rev3.md" (rev1.3:12).

## A. Decisions

| ID | Content | Status |
|---|---|---|
| D-50 | Member deliberation is part of PublicDigit now (DR:601) | working decision; in ratified baseline |
| D-51 | Governance owns a motion from submission. Before that, Deliberation owns drafting, discussion and co-signatures (DR:602) | same |
| D-52 | Whether supports are named is set per forum; default is counted only. Co-signatures are always named (DR:603) | same; a platform default under D-167 |
| D-53 | Whether and by whom a moderation decision is reviewed is set by the organisation's rules; tribunal default (DR:604) | **tribunal default superseded by D-167** |
| D-54 | An organ must respond to a highly supported idea only where the rules set a duty; default is no duty (DR:605) | working decision |
| D-55 | Real names or pseudonyms set per forum; default real names (DR:606) | same |
| D-56 | Read: own unit and the units above. Writing stays within the forum's scope. Committee forums are confidential (DR:607) | same |
| D-71 | A challenged moderation decision stays effective meanwhile (DR:646) | decided |
| D-125 | Electoral divisions grant no forum (DR:922) | decided |
| D-145 | A unit's committee ends when the unit ends (DR:982) | amended by D-167 |
| D-146 | Minimum package = Membership, Newsletter, Membership Forum; Deliberation is the forum's context (DR:988) | decided |
| D-147 | Release 1 uses units with placement by act; no Geography (DR:994) | decided |
| D-150 | A forum with no moderator is read-only; posting opens once a committee designates one (DR:1011) | decided |
| D-152 | A unit's forum is open to members of that unit or any unit below it; the top forum is for everyone (DR:1020) | decided |
| D-153 | When the rules are silent, members with coverage write; applicants, workers and guests read only (DR:1026) | decided; its suspension clause amended by D-161 |
| D-158 | Accepts the Newsletter and Forum design (DR:1052) | decided (re-accepted in D-169, DR:1133) |
| D-161 | Only members in good standing post; lapsed and suspended members still read (DR:1076) | decided (ARB act) |
| D-164 | Forum data lives in the organisation's own database (DR:1102) | decided (ARB) |
| D-167 | PublicDigit never assigns authority by default; a moderation challenge is recorded and waits (DR:1124) | decided |
| D-168 | D-161 is an overridable platform default (DR:1125) | decided |
| D-171 | Platform default: moderator office is non-exclusive (DR:1135) | decided |
| D-204 | Until a scheduled resignation takes effect, forum access is unchanged (DR:1383) | decided |
| D-207 | An applicant reads forums only if placed as Guest (DR:1409) | decided |
| D-210 | M-TDD-01 rev 4 (including forum integration, §8) accepted with conditions (DR:1433) | decided |
| D-211/D-217/D-220 | Deliberation is a supporting context. "Participatory motion-making" is a core capability, delivered by Deliberation before submission and Governance after (DR:1447, 1494, 1518) | ratified (D-220) |
| D-213 | Newsletter audience; "no change to D-161's forum rules" (DR:1456) | decided |
| D-216 | T-1 `OfficeCoverageAsAt(moderator, forum)` (DR:1480) | decided (ARB) |
| D-224, D-266, D-269, D-287, D-364 | Delivery order; none of these authorises Forum work (DR:1555, 1793, 1805, 1877, 2297) | decided (order is amended, see below) |
| D-347 | K-7 `ParticipationRuleAsAt` is built in Governance S3-1d; no new rule (DR:2215) | decided |
| D-349 | No ward closing in the first Forum release; archive deferred (DR:2217) | decided |
| D-351 | Membership Forum moves to last (step 6) (DR:2235) | decided; amended by D-423 |
| D-357 (Q-S3D-5) | Forum coverage is direct only: each forum needs its own moderator (DR:2255) | decided |
| D-360 | Forum moderator authority is moved out of S3-1d-2 and deferred to the Forum phase (DR:2272) | decided |
| D-423 | Minimum target = Membership → Newsletter → root-level knowledge-sharing Forum (DR:2608) | decided; authorises no implementation |
| D-425/D-426 | Forum posting takes its "today" through `GovernanceDays::dayOf(OrganisationCalendarQuery::today())`, inside its own slice (DR:2635, 2649) | decided |
| D-436 | Next is the minimum journey Membership → Newsletter → Forum (DR:2710) | decided |
| P-8, P-9, P-11 | Reopening, archived-forum reading, closing | **[PA] answers only, not D-numbers.** D-349 keeps them for a later release (DR:2217) |
| Q-D1…Q-D5 | Hybrid forum widening | **open** (PBDIGIT-347) |

## B. Bounded-context position

- **Owner:** Deliberation, a supporting context. The ratified baseline says it owns "forums, posts, moderation acts, forum access decisions, motions before submission" and never owns "belonging, authority, membership". Its data is in the organisation's database. Release 1 = unit forums; committee forums are deferred (baseline:89, :189).
- **Organisation → Deliberation:** K-4 `MembersOfScopeAsAt` / `BelongingWithAncestorsAsAt`, with Membership's standing passed through. Customer–supplier (baseline:153).
- **Membership:** no direct relationship. "Communication and Deliberation never read Membership" (baseline:166; D-210 §4). Deliberation works out `InForceUnrestricted` itself (integrated design:59).
- **Governance → Deliberation:** all customer–supplier.
  - AuthorityCheck K-5 `moderate(forum)` (baseline:154).
  - K-7 `ParticipationRuleAsAt` (baseline:156; D-347).
  - Moderator tenures and T-1 `OfficeCoverageAsAt` (baseline:157; D-216 closes U-5).
- **Deliberation → Communication:** forum notifications go Deliberation → Communication (D-158 design:135). The request shape and records are still open (A-5; rev1.3:750-753).
- **Identity:** none directly; forums never check user accounts (model doc §36, `2026-11-08-strategic-context-map-and-governance-tactical-model.md:509`).
- **Geography:** none. A map change never changes who reads (D-158 design:137).
- **Published-language items that already exist:** K-4, K-5, K-7, T-1, `ParticipationRuleAnswer`, and `PositionKind::forumModerator(forumRef)`.
- **Proposed only:**
  - `forumRef = "unit-forum:"+unitUUID` (ARB-1, forum package:53-80);
  - the hand-over events `ProposalSubmitted` and `SupportThresholdReached` (model doc:356).

## C. Release 1 / root Forum scope

**What is in:**
- **D-423 (2):** a root-level knowledge-sharing Forum, after Newsletter R1.
  - Excluded "unless an accepted rule requires it": unit forums, notifications, challenges, moderation infrastructure, wider deliberation.
  - The accepted rules D-150…D-153, D-158, D-161, D-168, D-357 and D-360 apply unchanged.
- **D-423 (3):** "read-only first" is **recommended, not decided**. Posting waits for moderator coverage (S3-1d-3).
- Master plan, amended by D-423: unit forums, notifications, challenges and wider deliberation stay excluded; the Forum needs its own plan and go (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md:105-106`). DB-4 (pilot organisation) is still open (:4).
- Roadmap row FWJ-F1 is `NEEDS_TACTICAL_DESIGN` (implementation-roadmap.md:262).

**The rules that already apply:**
- **Moderator:** a functional office designated at a sitting (D-150, D-171). Coverage is direct only (D-357). Moderator authority is deferred (D-360).
- **Visibility:** read by belonging, the unit or below (D-152). Pseudonyms per D-55. Supports counted only (D-52).
- **Participation policy:** K-7, otherwise the platform default from D-161/D-168: members in force and not suspended post.
- **Suspension:** suspended and lapsed members read but do not post (D-161). Code: `ParticipationRule::platformDefault()` (ParticipationRule.php:7-30).
- **Endorsement:** called "support", once per person and withdrawable. It is not a vote and a ranking decides nothing (D-158 design:91, :112). Co-signatures are named (D-52).
- **Governance handoff:** at submission (D-51). Motions to Governance are "Later" (integrated design:203).
- **"Popularity is not approval":** this is the Principal's direction of 2026-11-13, written in the brief (`2026-11-13-deliberation-discovery-brief.md:23`), not a D-number. It rests on DL-2 inside accepted D-158 (brief:31) and on D-54.
- **Out of the S5 epic:** ideas and supports, notifications, committee forums and widening (PBDIGIT-405:38).

## D. Coverage of F-01…F-12

| Area | Mark | Evidence |
|---|---|---|
| F-01 purpose & boundaries | COVERED, with one gap | baseline:89; D-50/D-51; model doc §35 (:482-485, "two contexts"). Gap: "knowledge-sharing" (D-423) is defined nowhere |
| F-02 member participation | COVERED | D-152, D-153, D-161, D-168, D-207, D-347; baseline:174-175 |
| F-03 topic & discussion model | PARTIAL | Forum, Thread/Post and ModerationAct in D-158 design:85-114. Topics and contribution types are open (brief:54-55, Q-D4) |
| F-04 idea emergence | PARTIAL | Idea and support (D-158 design:91, :112); DL-1, DL-2, DL-10 (model doc:488); D-52; D-54. Excluded from S5 and the minimum. The full DL-1…DL-17 rules appear only as a summary (model doc:356) |
| F-05 collaborative refinement | PARTIAL (ownership only) | D-51 assigns drafting and co-signatures to Deliberation. No design exists |
| F-06 proposal lifecycle | PARTIAL | D-51; proposed events (model doc:356); "how an idea becomes a proposal and then a draft motion" is open (brief:55) |
| F-07 democratic legitimacy | COVERED | DL-2; D-158 design:91; brief:23, §4.1-4.3; D-54; D-220(1) |
| F-08 agenda pathway | PARTIAL | only D-54 (no duty to respond by default). Nothing on how a motion reaches an organ's agenda |
| F-09 governance handoff | PARTIAL | D-51, D-52, D-220(1); proposed events. No contract; "motions to Governance" is Later (integrated design:203) |
| F-10 moderation & accountability | COVERED for R1, with open items | D-150, D-167, D-71, D-171, D-357, D-360, D-216; ModerationAct (D-158 design:113); rev1.3:698. Open: FOR-06/X-4, P-5, content reporting (brief:58), T-1 not built |
| F-11 knowledge preservation | PARTIAL | history never deleted and posts carry the rules version (D-158 design:111). Archive deferred (D-349). Erasure versus history is a counsel question (forum package P-4.6). Official answer is open (Q-D5) |
| F-12 minimum R1 scope | COVERED, with open choices | D-423 (2). Open: (3) read-only first is not decided; DB-4 open |

## E. Code

- **There is no Deliberation context.** `app/Contexts/Deliberation` does not exist, and there are no forum routes or `resources/js/Pages` entries.
- **Forum-related code that does exist, in Governance:**
  - `PositionKind::forumModerator` (PositionKind.php:32);
  - `PositionKindInput::forumModerator` (:29);
  - `ParticipationRule` (K-7 platform default);
  - `ParticipationRuleAsAt.php:22`;
  - `ParticipationRuleAnswer`.
- `FunctionalAct.php:13-14` and `FunctionalOfficeAuthorityCheck.php:24` say moderation is **not** in their contract (D-360).
- T-1 `OfficeCoverageAsAt` is only named in a comment (`GovernanceKnowledge.php:14`); there is no class.
- Legacy `MemberStatus::canParticipateInForums()` (Membership/Domain/ValueObjects/MemberStatus.php:216).

## F. Contradictions and tensions

1. **D-423's "knowledge-sharing" Forum against D-150 and D-360.** With moderator authority deferred, the root forum can only be read-only, so nobody can share anything. D-423 (3) leaves this to the Principal.
2. **D-423 excludes "moderation infrastructure / challenges unless an accepted rule requires it", but accepted rules do require them** for posting: D-150 (moderator), D-158 §3.3 (ModerationAct with AuthorityCheck), D-167 (a challenge is recorded and waits).
3. **The brief and model doc still state the tribunal default (D-53)** at brief:34 and model doc:488, although D-167 replaced it on 2026-11-11.
4. **The brief cites baseline rev3**, which is the PROPOSED version (brief:8). The ratified baseline is rev 4. The commission you gave me has the same error.
5. **Context name.** Model doc §36/§37 say "Deliberation" is provisional pending the Principal's choice (:499, :515). D-214 uses Deliberation; DR:2186 says "Forum"; D-146 says "Membership Forum".
6. **Dependencies.** PBDIGIT-405 and roadmap FOR-01 block on S4 (K-4) (:194). FWJ-F1 lists different dependencies and places the Forum before S4. The gate plan already reports conflicting Newsletter/Forum dependency statements (`20261127-2247-…-gate-plan.md:27`, PBDIGIT-424).
7. **Scope in release 1.** The integrated design puts "Unit forums, moderation, supports" and an Idea aggregate in R1 (integrated design:176, :203). PBDIGIT-405 excludes ideas and supports; D-423 keeps only the root forum. The baseline Release column says "unit forums".
8. **Legacy code against the direction rule.** `MemberStatus::canParticipateInForums` puts the forum-eligibility decision in Membership, against D-161/D-168 (K-7) and D-210 §4.
9. **Open closing answers.** P-8/P-9/P-11 [PA] are cited as Principal answers but are deliberately not formalised (DR:2211, :2217).
10. **Directory against forum visibility.** Rev1.3 notes the forum rule shows ward members the names of district and central posters, while their directory is limited to the ward (B-6, rev1.3:566).

**Other sources that cover this ground** (a new discovery should consume these, not re-create them):
- model doc §23 and §35-§36 (`docs/publicdigit/reviews/2026-11-08-strategic-context-map-and-governance-tactical-model.md:354-356, 480-515`), which says Deliberation's strategic design is "complete as a working design… no new strategic round is needed" (:482);
- the discovery brief and PBDIGIT-347 (Q-D1…Q-D5 open);
- the Forum resolution package rev 5 (`docs/publicdigit/architecture/reviews/2026-11-20-forum-principal-decision-and-arb-resolution-package.md`), with ARB-1 and F1 criteria proposed;
- the advisory forum delivery proposal (`docs/publicdigit/proposals/2026-11-20-forum-delivery-story-and-architecture-direction.md`, PROPOSED);
- PBDIGIT-398 (guards) and PBDIGIT-405 (S5 epic).
