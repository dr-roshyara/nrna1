# PBDIGIT-446 C-1 plan Rev 2.3: the Principal's reviewer's review (summary record) and Session A's response

- **Object:** Rev 2.3 (`1a25073d9`). **Verdict: REVISE; no C-1a GO.** Note: Rev 2.3 was never independently reviewed itself; the Rev 2.2 verdict is not its acceptance.
- **Findings:**
  1. A named function declared inside a conditional escapes a namespace-level-only F1.
  2. `call_user_func('define', …)` is a statically detectable bypass of F1; unresolved dynamic invocation in the Domain should fail closed.
  3. F4 must classify unknown-origin user functions (e.g. eval-defined) and must not count them as vendor; use a canonical path test, not a substring.
  4. Q-C1-8: listing `MemberOfScope` publishes the type, not its field's format; a later check needs the format itself published.
  5. Make the Domain's runtime and extension policy deliberate and reproducible.
  6. A focused independent review of the final revision.
  - **A:** §16 and §17 consistency.
  - **B:** is a new ADR required?
- **Rulings:** Q-C1-1 … Q-C1-6 confirmed.
  - **Q-C1-7:** C-1b implements no closing; the semantics are deferred to C-2; the queued-deliveries recommendation is not an approved invariant.
  - **Q-C1-8:** (c) with (b) until then, with the format-publication condition.
- **Session A's response:** full agreement. Probe-verified:
  - nested named `Function_` nodes are visited;
  - closures are distinct node types;
  - dynamic calls are recognisable;
  - extension names are available for functions and constants;
  - an eval-defined function has no real file.
- **Applied in Rev 2.4** (plan §23):
  - F1 at any nesting level, plus any literal `define`;
  - F7 fail-closed in the Domain;
  - F4 with four origins and a canonical-prefix test;
  - F8, an approved-extension list with L5;
  - the rulings recorded;
  - §14.1: no new ADR — the decisions go in the plan and a D-number at approval; Session A's earlier "ADR first" phrase is withdrawn for C-1.
