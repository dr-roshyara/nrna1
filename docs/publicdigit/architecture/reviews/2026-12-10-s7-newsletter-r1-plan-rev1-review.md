# S-7 Newsletter R1 plan Rev 1: independent review

- **Commissioned by:** Session A, 2026-12-10 (mandatory before implementation; D-547).
- **Reviewer:** an independent, read-only subagent that did not write the plan; it ran only the read-only risk classifier.
- **Object:** `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 1 at `ad19350e1`.
- **Report:** saved below in substance; Session A added this header and the "Rev 2" column. **The Principal chose "Rev 2, then short re-check".**

## Verdict: REVISE (1 blocker, 4 major; text only; the shape is sound)

| Id | Sev | Finding | Rev 2 |
|---|---|---|---|
| S7P-1 | BLOCKER | Q-6 would list Governance **Domain** types (`Day`, `UnitRef`, `PersonRef`); D-408: "No Governance Domain type is ever listed"; K-5/K-7 cannot be called without them | Q-12: a Governance prerequisite story (primitive published entries, cf. `AttestedMembershipAuthorityCheck`) or amend D-408; blocks C-2 |
| S7P-2 | MAJOR | No plan for how a series comes into existence or an issue is drafted (blueprint §5.1 step 1; PBDIGIT-406 S6-b) | Q-13; `CreateSeries`, `DraftIssue` |
| S7P-3 | MAJOR | D-368 (2): F5/F6 must be resolved **before the first consumer**, by Governance; a consumer cannot settle them by its own reading | Q-3 / Q-12: resolved and done before C-2 |
| S7P-4 | MAJOR | Q-1's "adapter on the Organisation port" imports an unpublished port (A-3); the legitimate option (a Communication-owned routed database-clock adapter; D-418, D-209 precedents) was missing | Q-1 (a) |
| S7P-5 | MEDIUM | `SendIssue` order impossible (K-5 needs d before K-4 returns it) | τ → d → K-5 → K-4 → K-7 |
| S7P-6 | MEDIUM | Delivery states omit `handed-to-provider` and `rejected` (M-TDD-01 :185–187) | adopted |
| S7P-7 | MEDIUM | Q-4 (a) amends an ARB-accepted design (D-216 (2), T4-4) | framed as an amendment |
| S7P-8 | MEDIUM | Operational prerequisites missing: routed operations; migration set test, production lock, number range; provider registration; config flag; a later worker as `OrganisationJob` | §4, C-2, C-3 |
| S7P-9 | MEDIUM | No tenant-isolation tests (CLAUDE.md Rule 9) | §9, AC-9 |
| S7P-10 | MEDIUM | Guard too narrow (also `App\Models\User`, `users`, legacy newsletter tables and service) | Q-5 widened |
| S7P-11 | LOW | D-455 and PBDIGIT-444's gate are scoped to S-5/S-3 | Q-14 |
| S7P-12 | LOW | Citation slips (D-454 vs PL-13; gate-plan path; controller path; `in-force-and-not-suspended`) | fixed |
| S7P-13 | LOW | Repeat-send meaning ambiguous in M-TDD-01 row 2 | stated |
| S7P-14 | LOW | Classifier: context-local migration R1 vs `database/migrations` R2; provider/config paths unclassified | observation; migration treated R2; reclassified |
| S7P-15 | LOW | Q-7: who may opt someone out | only the member |
| S7P-16 | LOW | A-10/A-11 proven only in process | stated |

**On Q-1 … Q-11 (reviewer's opinion):** Q-1 database clock via a Communication-owned routed adapter; Q-2 sound once the order is fixed, blocked on S7P-1; Q-3 predicate right, F5/F6 by Governance first; Q-4 acceptable as an ARB-level decision; Q-5 right, widened; Q-6 rejected as written (Domain types); Q-7 right (D-351); Q-8 yes; Q-9 plain text; Q-10 confirm; Q-11 PBDIGIT-446 free — reserve it.

**Verified as correct:** the cited decisions (except S7P-11/12 slips); K-4, contact and calendar signatures; no current consumer of K-5, K-7, the contact read or K-4; the published-language and `bounded-contexts.yaml` facts; the legacy newsletter facts; the ownership model; no external call in a transaction; nothing claims A-9 satisfied or implies an entry point; slices bounded and TDD-feasible once S7P-1, S7P-3, S7P-5 are resolved.
