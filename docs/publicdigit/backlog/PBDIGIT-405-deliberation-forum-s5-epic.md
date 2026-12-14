# PBDIGIT-405 (epic): Membership Forum S5 (Deliberation)

**Status:** PROPOSED · the root-level Forum is in the master plan, after Newsletter R1 (D-423, D-596); design not yet instructed; not authorised *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C) · `BLOCKED_BY_DEPENDENCY` · **Context:** Deliberation · **D-266 phase:** S5 · **Not authorised.** Discovery for widening stays PBDIGIT-347.

## Business problem
Members need a forum for each unit they belong to, moderated only by a legitimately appointed moderator. Nothing is built [V: no `app/Contexts/Deliberation`].

## Accepted design (binding)
- D-150 … D-153, D-158, D-161, D-168;
- M-TDD-01 §8 (D-210): read = belonging in the unit or below; post = read ∧ participation rule (K-7) ∧ forum open (T-1); moderation needs K-5; hide, never delete; a challenge is recorded and waits (D-167).

## Proposals (NOT accepted; the Forum resolution package, revision 5; its reviews; the blueprint `docs/publicdigit/proposals/…`)
- ARB-1 (1)–(4), (6), (7): forum identity `unit-forum:{unitRef}`; direct-only coverage; T-1 Governance-only;
- ARB-2: unit events;
- ARB-4: historical belonging query;
- X-4: where a challenge is recorded;
- F1 criteria 1 … 12.

The revision 5 assessment in the gap audit is a **self-review**.

## Stories (outline; each needs an EP-01 plan)

| Story | Outcome | Blocked by |
|---|---|---|
| S5-a guard | Deliberation references no Membership type or table in any layer | PBDIGIT-398 (PC-6 … PC-9) |
| S5-b forum identity and lifecycle | one forum per unit, read-only until moderated | ARB-1, ARB-2, S4-g |
| S5-c reading | members read their unit's forum and those above it; suspended or lapsed members still read | S4-f (K-4), I-4 |
| S5-d posting | members in good standing post in open forums | K-7 and T-1, **both from Governance S3-1d** (P-2 = C, [PA] 2026-11-21) |
| S5-e moderation | only a moderator tenure covering the forum may hide, with a reason | K-5, T-1; P-5 |
| S5-f challenge | **Whether S5-f is in F1 is undecided (P-5).** **Already accepted:**<br>- D-53 (the organisation's rules decide whether and by whom a moderation decision is reviewed; default recusal of moderators in their own matters);<br>- D-167 (a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body);<br>- D-71 (the moderation act stays effective meanwhile).<br>**Follows from PG-1 … PG-4 [PA], 2026-11-22:** reviewing bodies and challengeable categories come from the arrangements recorded at onboarding; the rules at the decision date apply. **D-53 is unchanged and is not overridden by PG-4** (validation report §4.5; PG-15 open). **Recording a challenge is not a determination:** any review or determination capability is outside this story unless the Principal and ARB decide otherwise | P-5; X-4 (where the challenge is recorded); validation report G-01, G-26a/b, G-29, G-33; PG-15.<br>**Also decided 2026-11-23:** G-32 = A (any waiting challenge, including a moderation challenge, proceeds without resubmission once a competent reviewer is available, as D-167 already provides); G-31 = C (where the rules do not define independence and independence is required, it keeps waiting).<br>**Two different challenges, kept apart:**<br>(1) **against a moderation act** (e.g. a hidden post): D-53, D-167, D-71; a later designation of a reviewing body is already accepted by D-167;<br>(2) **against a written forum participation rule itself:** a rule challenge under PG-3; if nobody may hear it, it waits (PG-13 = A, 2026-11-22); a later independent reviewer may hear it, but the rule-making body cannot give itself review power afterwards (G-30 = B, 2026-11-23).<br>Both await D-numbers (PBDIGIT-400). **Documentation only: S5-f is not authorised.** |
| S5-g archive | **DEFERRED: not in the first Forum release** (P-7 = no, [PA] 2026-11-21) | later release; P-9 [PA], ARB-4, PBDIGIT-404 |
| S5-h first end-to-end test | F1 criterion 7: refusals when Organisation or Governance cannot answer | RK-4 (joint τ) written before its RED |

## Exclusions
Widening (Q-D1 … Q-D5), notifications, committee forums, ideas and supports.

## Priority
The **first product milestone**, but blocked by S4, S3-1d/e, I-4 and membership entry (D-266).

## Traceability
Register FOR-01 … FOR-06; audit AG-9; PBDIGIT-347, 398, 404.
