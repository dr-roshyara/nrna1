# PBDIGIT-394: The Election architecture guard flags `StateMachinePanel.vue` (lifecycle constant combined with `&&`)

**Status:** **DEFERRED: OUT OF SCOPE (Principal, 2026-11-29: "election is out of scope")**, consistent with D-146 (Election and Voting are outside the minimum package). No work until Election returns to scope; the proposal below (one `canVote` field, then the frontend change) is kept for that time. The guard's one known failure remains and is **not** to be fixed by weakening the guard. *Previously:* BLOCKED (2026-11-19): the needed server-supplied data does not exist; stopped per the Principal's option B condition. No code changed · **Context:** frontend architecture guard, Election · **Kind:** guard finding

## Investigation (2026-11-19, option B conditionally authorised: "use an existing server-supplied flag; otherwise stop and report")

**1. What the page receives today:**
- **`stateMachine`:** built by `ElectionManagementController.php:1366-1385`. It contains `currentState`, `stateInfo`, `completedStates`, `projectionAvailable`, counts and `capabilities` (+ metadata).
  - `currentState` comes from `ElectionLifecycle::of($election)->snapshot()`.
  - In that engine (`ElectionLifecycleEngineImpl.php:98-112`), `voting_active` **already means:** voting explicitly opened (`voting_locked`) **and** the window open now (server clock) **and** approved candidates exist.
- **`election`:** the serialised model, with `voting_starts_at` and `voting_ends_at`. The model has no `$appends` and no voting-window accessor.

**2. What is missing:** a server fact the page can use **without comparing to a lifecycle constant**: "votes may be cast now". The backend computes exactly that (`ElectionLifecycleSnapshot::$canVote`, `ElectionLifecycle::canVote()`), but **it is not in the Management payload.**

**3. Why the frontend cannot derive it safely:**
- Recognising "the current phase is the voting phase" in Vue needs `=== ElectionLifecycleStates.VOTING_ACTIVE`, the pattern the guard forbids.
- A static "shows countdown" marker on the phase list would be a frontend-derived substitute that only dodges the guard's regex.
- **The current condition is also inconsistent with the server.** `isPhaseActive` (`StateMachinePanel.vue:589-598`) uses the **browser clock** against `voting_starts_at` / `voting_ends_at` and ignores the server's state. So "Voting ends in …" shows whenever the browser time is inside the window, **even when the server says voting has not been opened** (`voting_locked` false → `ready_for_voting`), or when no candidate is approved.

**4. The smallest backend contract change (proposed; Session A's lane; NOT done):**
- **Backend:** add one field to the existing `stateMachine` payload in `ElectionManagementController::buildStateMachine` (around `:1366`): `'canVote' => $lifecycle->canVote`. There `$lifecycle` already **is** the `ElectionLifecycleSnapshot` (`…::of($election)->snapshot()`); `canVote` is its public readonly property.
- **Frontend:** then `v-if="phase.state === stateMachine.currentState && stateMachine.canVote"` (no lifecycle constant; the server clock decides), plus a type entry in `StateMachineWithCapabilities` and tests.
- **The guard stays unchanged** and keeps detecting real authority fragmentation.

**5. Business and architectural implications:**
- **Business:** officers see the countdown only when votes can really be cast. This removes a misleading timer before voting is opened.
- **Architecture:** it is an additive field in an existing read payload, owned by the Election backend, with no authority meaning (it is a display fact, not a capability check).
- **Order:** it needs a Principal decision and Session A, because the frontend must not add backend fields.

**Decision needed (Principal):**
- **(a)** authorise the one-field addition (Session A), then the frontend change (Session B, test-first, guard unchanged) — **recommended**; or
- **(b)** choose option A instead (refine the guard with a narrow, reviewed display-only exception); or
- **(c)** leave it open.

---
*Original finding (2026-11-19, kept for history):*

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
