# PBDIGIT-394: The Election architecture guard flags `StateMachinePanel.vue` (lifecycle constant combined with `&&`)

**Status:** OPEN (found 2026-11-19 by Session B in PBDIGIT-392) · **Context:** frontend architecture guard, Election · **Kind:** guard finding needing a decision · **Not authorised**

## Finding (verified)
- **The guard:** `tests/js/Architecture/ElectionFrontendArchitectureTest.spec.ts`, rule "Constitutional authority fragmentation — no lifecycle+role combinations".
- **The rule:** it scans every page for `ElectionLifecycleStates.<X>` combined with `&&`, and reports exactly one file.
- **The match:** `resources/js/Pages/Election/Partials/StateMachinePanel.vue:150`:
  ```vue
  <div v-if="phase.state === ElectionLifecycleStates.VOTING_ACTIVE && isPhaseActive(phase.state)" class="countdown-timer">
  ```
  (introduced in `11710f39a`, 2026-05-24).
- **History:** this is one of the "4 known Election failures". It was **not** caused by the path defect fixed in PBDIGIT-392 (this rule uses `glob`, not that path).

## Assessment
The condition **shows the voting countdown timer**. It decides **no** permission. The rule's purpose is that no page derives *authority* (what an officer may do) from the lifecycle plus a role, because authority comes from the server's capabilities. The match is literal, not a breach of that purpose.

## Options (for the Principal / Election owner)
- **A. Refine the guard:** limit it to capability or authority decisions, or add a reviewed allowlist entry for display-only conditions. The rule stays strict for authority.
- **B. Change the panel:** show the countdown from a server-supplied flag (e.g. the phase's own "active with deadline" data), so no lifecycle constant appears in the condition.
- **C. Leave it failing** as a known item. Not recommended: a permanently red guard teaches people to ignore it.

**Recommendation:** B if the server already supplies the deadline per phase (smallest, no guard change); otherwise A with a single reviewed allowlist entry. **Neither weakens the rule for authority.**

**Traceability:** PBDIGIT-392 · `11710f39a` · PBDIGIT-358 (the 4 known Election failures).
