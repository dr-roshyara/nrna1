# PBDIGIT-358: the four baseline architecture-suite failures (Election context)

**Status:** Open (created 2026-11-16 by Session A, on the Principal directive's §5 item 1: "investigate the four known architecture-test failures and establish their baseline"). **Not authorised** for implementation; not in Session A's roadmap order (Membership → Governance → Organisation → Forum → Newsletter → Geography).
**Context:** Election (legacy election workflow), not Membership, Platform, Identity or Geography.

## The four failures (identical at `b34b3e888`, after the Identity I-3 merge)

| Test | What it asserts | What happens |
|---|---|---|
| `Election\ElectionLifecycleStateConsistencyTest::test_lifecycle_engine_computes_voting_active_state_when_voting_window_is_open` | the lifecycle engine computes `voting_active` while the voting window is open | another state is returned |
| `ElectionStateMachineConsistencyTest::test_engine_uses_election_clock_service_for_voting_window` | the engine uses `ElectionClockService` and derives `VotingActive` | `ReadyForVoting` is returned instead of `VotingActive` |
| `GovernanceRuntime\ConstitutionalBoundaryTest::test_code_creation_is_preparatory_allowed_during_setup` | creating voting codes during setup is preparatory and does not redirect | it redirects (302) |
| `Phase_C25_SovereigntyLeakagePreventionTest::no_new_denial_reason_hardcoding` | every denial reason comes from `ElectionCapabilityResolver` | `app/Http/Controllers/ElectionController.php` hard-codes `'not eligible'` (the string arrived with `8dd88cd27`, 2026-10-26, voting security) |

## Baseline

- **Earliest recorded:** `docs/publicdigit/architecture/evidence/2026-11-13-architecture-ratchet/06-architecture-suite-full.failures` (PBDIGIT-348, 2026-11-13): "the same 4 baseline failures as before". The same four appear in:
  - every Membership evidence folder since;
  - the PBDIGIT-345 task-13 baseline (`docs/publicdigit/platform/evidence/2026-11-15-pbdigit345-task13/06-architecture/architecture-full.failures`);
  - the S2-4 / S2-5 evidence.
- **So:** they all predate Membership S2 (D-236, 2026-11-15). No Session A or Session B change since has added a fifth or removed one. **They are failures, not passes**, and every report must say so.

## What is needed (model first, when authorised)

1. Decide, per test, whether the **test** states the accepted rule (fix the code) or is **stale** against an accepted change (fix or retire the test, with the decision recorded). The election-clock and lifecycle pair look like one cause.
2. The hard-coded denial reason: route it through `ElectionCapabilityResolver` (Phase C-25 rule), or record why the controller is exempt.
3. Then the architecture suite can be green, and the "4 known failures" caveat disappears from every report.

**Traceability:** PBDIGIT-348 (ratchet) · PBDIGIT-345 task 13 · Principal directive 2026-11-16 §5.
