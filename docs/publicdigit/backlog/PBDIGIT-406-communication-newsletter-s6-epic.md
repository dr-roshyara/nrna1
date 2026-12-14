# PBDIGIT-406 (epic): Newsletter S6 (Communication), the new context

**Status:** IN PROGRESS · Newsletter R1 (D-351 (3)): C-0 merged (D-550); C-1a (D-561), G-1b (D-553), O-1 (D-554) accepted, not merged; C-1b design committed (`7de483131`); see PBDIGIT-446 *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C) · `BLOCKED_BY_DEPENDENCY` · **Context:** Communication · **D-266 phase:** S6 · **Not authorised.** The legacy newsletter stays frozen (D-310, D-312, PBDIGIT-390) and is **not extended**.

## Business problem
An organisation must send official newsletters only by a legitimate editor, only to the members and named capacities entitled to them, minus per-series opt-outs, to the organisation's contact address and never the login address. Nothing new is built.

## Accepted design (binding)
- D-57, D-58, D-151, D-158, D-161, D-168, D-213;
- D-216 T-4;
- M-TDD-01 §7: one τ per send; a snapshot with an inclusion basis; delivery records; retry only non-accepted records; editors see counts only; **Communication keeps no member list.**

## Stories (outline)

| Story | Outcome | Blocked by |
|---|---|---|
| S6-a guard | Communication references no Membership type or table | PBDIGIT-398 |
| S6-b series | a series exists only by a committee decision naming the editor office and any extra capacities | K-5 (S3-1d); series identity (decision package A.2) |
| S6-c issue and send | the editor's send is authorised by K-5 at send time; one τ snapshot = K-4 ∩ K-7 ∪ T-2 named capacities, minus opt-outs | S4-f; K-7 from Governance S3-1d (P-2 = C, [PA] 2026-11-21). *Communication's use of K-7 is accepted design, not new:* M-TDD-01 §4 K-7 row ("Governance → Communication, Deliberation") and §7 step 3 (D-210); D-213. P-2 changes only where K-7 is built |
| S6-d delivery | the contact is read at each delivery (T-4); provider behind an ACL; idempotency key (issue, recipient) | S4-f (T-4) |
| S6-e opt-out | per series; re-subscribe; editors see counts only | — |

## Prerequisites outside engineering
- **Counsel:** legal basis, retention, special-category data (COM-03, U-3, P-4).
- **The mail provider's idempotency** [EXT].

## Exclusions
Outside subscribers (D-57), official notices and convocations, notifications for Forum posts.

## Priority
After S5 (D-266).

## Traceability
Register COM-01 … COM-06; PBDIGIT-390, 398.
