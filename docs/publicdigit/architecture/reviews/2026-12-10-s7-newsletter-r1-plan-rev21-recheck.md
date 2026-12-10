# S-7 Newsletter R1 plan Rev 2.1: independent re-check

- **Commissioned by:** Session A, 2026-12-10, after Rev 2.1 (the Principal's reviewer's instruction: complete the revision and obtain an independent re-check).
- **Reviewer:** an independent, read-only subagent; no edits, no tests.
- **Object:** `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.1 at `e0e7ead45`.
- **Report:** saved in substance; Session A added this header and the "Rev 2.2" column.

## Verdict: ACCEPT WITH CONDITIONS
No blocker or major. The conditions are text-only (Rev 2.2); no re-review needed if text-only.

**On the Q-1 disagreement:** defensible and mostly honestly framed — the per-organisation database's clock is read directly by several contexts through the routed connection (Governance, Membership, Platform); `RoutedOrganisationConnection` is listed; (a) touches no Organisation table or class, so it is not "Organisation internals". But D-418 (3) names `OrganisationClock` as the reader of an organisation's "now", and `OrganisationCalendarQuery::today()` already reads that clock, so (d) is a small additive method, not a new contract.

**On the delivery protocol:** state names now verbatim; the retry rule ("rejected / handed-to-provider never retried") tightens the ARB-accepted "only non-accepted records are retried" (M-TDD-01 :186–187; blueprint :192, T4-5) — defensible without provider idempotency, but unflagged. `FOR UPDATE SKIP LOCKED` conflicts with nothing.

| Id | Sev | Finding | Rev 2.2 |
|---|---|---|---|
| S7R21-1 | MEDIUM | Retry rule departs from accepted text, unflagged; `failed` bound end unstated | Q-15; bound end stated |
| S7R21-2 | MEDIUM | §7/§8 omit Q-4 (before C-3) and O-1 (before C-2, if Q-1 (d)) | rows added |
| S7R21-3 | LOW–MED | Q-1 omits D-418 (3); (d) not framed as additive `now()` | fixed |
| S7R21-4 | LOW–MED | Q-13 uses the only K-5 act (send) for create/draft; close check unnamed | Q-13 (c) |
| S7R21-5 | LOW | "pending" residue | `queued` |
| S7R21-6 | LOW | Crash window one-sided; reconciliation mechanism; contact read vs T2 | stated |
| S7R21-7 | LOW | Per-answer Governance boundaries; GQ-3; D-367's K-7 clause | stated |
| S7R21-8 | LOW | Housekeeping (§0 order, §13–§15) | fixed |
| S7R21-9 | OBS | A-9 remains partly open after S-7 | AC-10 |

Per finding: S7P-1 … S7P-16 answered; S7R2-1 partly (→ S7R21-1, -5), S7R2-2 … -6 answered. The Principal's reviewer's requirements: answered, except series lifecycle (S7R21-4), τ/day completeness (S7R21-7), prerequisite order (S7R21-2), crash window (S7R21-6) — all partly, fixed in Rev 2.2.
