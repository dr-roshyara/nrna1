# PBDIGIT-446 C-1 plan Rev 2.1: the Principal's reviewer's review (summary record) and Session A's response

- **Object:** `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` Rev 2.1 (`072c68cd9`). **Verdict: REVISE before approval; no implementation GO.**
- **Accepted by the reviewer:** authority, scope and DDD boundaries; the C-1a/C-1b split; php-parser and `NameResolver` (with conditions); explicit rule order; default deny; the empty consumer allowlist; `AnswerEvidence`; the delivery state machine's design; the TDD sequence; R2; the file allowlist and stop conditions.
- **Required (all applied in Rev 2.2, plan §21):**
  - **PR-A:** model PHP's real function and constant fallback; test unqualified internal vs vendor functions, namespace-declared functions, imported functions, internal vs namespace or vendor constants; no autoloading, no execution, fail closed.
  - **PR-B:** define `.blade.php` handling exactly.
  - **PR-C1:** closing a series and already queued deliveries — cite the source or defer explicitly.
  - **PR-C2:** `PersonRef`'s authoritative format — cite it, or stop.
  - **PR-D:** no production code before a recorded failing behavioural test.
- **Rulings recorded (design directions, not approval):**
  - Q-C1-1: php-parser + `NameResolver`.
  - Q-C1-2: A-3 is the authority; the allowlist starts empty.
  - Q-C1-3: a new `CommunicationDependencyScan`.
  - Q-C1-4: correct the guide in the C-1a commit.
  - Q-C1-5: `AnswerEvidence`, no K-7 predicate.
  - Q-C1-6: deferred until before C-2; nothing admitted in C-1.
- **Session A's response:** full agreement.
  - **PR-A:** verified by a probe. `NameResolver` leaves unqualified functions and constants unresolved, with a `namespacedName` candidate. The rule F1–F7 is specified on that basis.
  - **PR-C1:** the approved sources define no closing effects, so C-1b implements no closing (Q-C1-7, deferred to C-2).
  - **PR-C2:** no approved published source defines the format; "32 lower-case hex" exists only in Organisation's unpublished `IssuedPersonRef` and Identity's generator. Returned to the Principal (Q-C1-8, recommendation (a)).
  - **On "write the ADR and start the implementation":** not applicable yet. The review withholds plan approval and any GO; the ADR follows the plan's approval.

## Independent review of Rev 2.2 (`7ec42a719`): ACCEPT WITH CONDITIONS (text-only), applied in Rev 2.3
- **Probe claims verified** (PHP 8.5.11, php-parser 5.9.0).
- **PR-B, PR-C1, PR-D and the rulings:** answered.
- **PR-A partly:**
  - C1P22-2: say which rule decides function and constant names.
  - C1P22-3: F-N2's shadow function leaks into other tests in the same process.
  - C1P22-4/5: `\true` and `define` detection.
  - C1P22-6/7: limits for `user` constants and polyfills.
- **PR-C2 partly** (C1P22-1, medium): Session A's Q-C1-8 evidence was incomplete, and wrong that the format "exists only in code". The approved S-3 design (D-446) states "R is 32 lower-case hex"; Identity's published-port type enforces it; Membership's published `PersonRef` and D-225 weigh the other way. **Corrected in Rev 2.3.** The recommendation changed to (c) "validate when `MemberOfScope` is A-3-listed", with (b) "opaque, non-empty" until then.
- **Minor:** C1P22-8 §4 versus D-1; C1P22-9 counts.
