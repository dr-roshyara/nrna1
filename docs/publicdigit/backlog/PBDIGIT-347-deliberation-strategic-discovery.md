# PBDIGIT-347: Deliberation (Membership Forum): strategic discovery of the hybrid forum

**Status:** OPEN (brief written 2026-11-13; discovery session not started) · **Context:** Deliberation · **Kind:** discovery (no code)

## Why

The Principal set a product direction on 2026-11-13:
- a hybrid forum (structured Q&A plus community discussion and proposal development);
- topics;
- a community feed;
- following;
- Option C: an organisation forum with configurable visibility, where audience, participation and moderation are separate policies.

Parts of it extend or widen the accepted forum design for the minimum package (D-158) and decisions D-52 to D-56 and D-150 to D-153.

## Brief

`docs/publicdigit/architecture/reviews/2026-11-13-deliberation-discovery-brief.md`:
- what the direction confirms;
- what is new but consistent;
- Session A's review (corrections kept and withdrawn);
- **questions Q-D1 to Q-D5** where the direction widens accepted decisions. Q-D1 is public reading, with a data-protection [LQ].

## Acceptance

- Q-D1 to Q-D5 answered by the Principal and recorded as decisions.
- The tactical design that extends D-158 §3 is written, and names the U-5 contract.
- **No implementation in this item.**

## Sequencing

**Discovery:** after the G-4 acceptance (PBDIGIT-346), alongside G-5.
**Implementation slices:** after Platform per-organisation routing (PBDIGIT-345).

## Supplementary discovery input (added 2026-11-28; UNDECIDED — input only, it decides nothing)

**Source:** the Principal DDD Architect's review "PublicDigit Forum — DDD Discovery, Democratic Deliberation & Idea-to-Agenda" (2026-11-28). The Principal moved its idea, proposal and agenda material here as input for the later Forum phase ("R1 decision gate"; PBDIGIT-428). Nothing below changes an accepted decision. Where it touches one, the decision is cited and governs. The canonical-discovery inventory (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit428-forum-canonical-discovery-inventory.md`) maps each item to existing coverage.

**1. Proposed purpose: six democratic functions.** Learn · discuss · create (ideas emerge and evolve) · deliberate (evidence, arguments, alternatives, consequences) · build collective support (agreement, disagreement, open questions) · prepare decisions (developed ideas proposed for formal agenda consideration). The Forum is **not** the decision-making authority. This is consistent with the ratified baseline :89 and with D-51.

**2. Proposed idea lifecycle (illustrative, not a ratified workflow).**
1. Idea emerges.
2. Discussion.
3. Collaborative refinement.
4. Structured proposal: objective, rationale, suggested action, supporting discussion.
5. Proposal consideration by the legitimate process.
6. Agenda candidate, subject to the competent body's rules.
7. Formal meeting: the authorised body discusses, amends, accepts, rejects or defers.
8. The decision is recorded by the authority and fed back to the Forum.

Already decided: Deliberation owns drafting, discussion and co-signatures before submission, and Governance owns a motion from submission (**D-51**).

**3. Proposed refinement tools.**
- Problem statement, objective, a collaborative draft with revision history.
- Arguments for and against, alternatives, evidence and references.
- Open questions, related ideas (duplicate linking), contributors, a summary.

Open: who may edit, versioning, amendment after submission (proposal: never silently changed after formal submission without traceability).

**4. Five concepts that must not collapse into one score:** interest · support · deliberative maturity · agenda eligibility · formal authority. Already decided:
- supports are counted, not named, by default (**D-52**);
- co-signatures are named (**D-52**);
- no duty for an organ to respond to a highly supported idea unless the rules set one (**D-54**);
- support is not a vote and ranking decides nothing (D-158 design :91, :112);
- "popularity is not approval" is the Principal's direction of 2026-11-13 (brief :23).

**5. Proposed agenda pathways — QUESTIONS FOR GOVERNANCE, not Forum decisions.**
- **A:** a member-submitted proposal.
- **B:** a collective-supported proposal reaching a threshold, where constitutionally valid.
- **C:** a Forum-developed proposal made ready for submission.
- **D:** a referral by an authorised body.

Who may place a matter on a congress or committee agenda, and on what threshold, are **constitutional rules owned by Governance**. Under D-167, PublicDigit assigns no authority by default.

**6. Proposed safeguards.**
- No popularity score read as legitimacy.
- Minority arguments stay visible.
- Moderators gain no decision authority through moderation.
- Authors cannot claim organisational endorsement from Forum activity.
- Agenda transitions follow legitimate rules.
- Decisions stay with the competent body.
- Moderation and procedural restrictions stay accountable (D-71, D-167).
- Members can see why a proposal advanced, was deferred or was rejected.
- No monopolisation by a few highly active members.
- Submitted proposals are never silently changed.

**7. Open questions listed by the review** (to be answered in this story's discovery, not assumed):
- Idea versus Discussion versus Proposal.
- Whether an idea is its own aggregate.
- Collaborative editing rights.
- Versioning and amendment.
- Endorsement visibility (partly D-52).
- Whether support thresholds exist.
- Procedural conditions for a congress agenda.
- Who accepts, defers or rejects an agenda submission.
- Whether the Forum can initiate a Governance process.
- Amendment during a meeting.
- How a decision links back to its originating idea.
- Preserving minority views.
- Knowledge retention after a discussion closes (archive deferred, D-349).
- Relations to Newsletter, Membership and Governance without crossing context boundaries.

**8. Proposed UX concept (illustrative, not a UI decision).** A structured deliberation workspace, not a single feed: Discussions · Questions · Ideas · Knowledge · Proposals · My participation.

**Not R1:** this material is outside root-Forum Release 1 (D-423 (2); PBDIGIT-428).
