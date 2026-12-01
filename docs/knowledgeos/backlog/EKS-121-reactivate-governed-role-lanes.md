# EKS-121 — Reactivate the governed role lanes (the five research-lane roles)

- **Raised:** 2026-12-01.
- **Source:** the Principal's decision "Q1 yes · (a)" (2026-12-01).
  - **Q1** (from `docs/eks/architecture/brainstorming/20261127-1425-eks-operating-architecture-and-role-model-investigation.md`): the five roles meant are the research-lane mandates: Governance Engineer, Professor, Lead DDD Architect, Verification Auditor, Implementation Engineer.
  - **(a):** reactivate the lane mechanism, with a check first.
- **Owner:** Governance (lane registration is a governance act; the mechanism is AST-015 `workflow-state.php` and AST-017 `session-bootstrap.php`).
- **Class:** operational reactivation. **No code change, no redesign.**
- **Status (2026-12-01):** **GE LANE REGISTERED** (`EKS-SELF-ENG-001`, label `GE-1`, scope `read-only review`; act recorded in `088c88484`). Verified: GE-1 → `RESOLVED`, attribution MATCH, `authorized_to_act: true`; another label → `UNRESOLVED`; scope `implementation` → not authorised. Awaiting: the first GE-1 session start; the other four roles.
  *Superseded:* CHECK DONE; REGISTRATION ACT PREPARED, awaiting the Principal.

## Problem (evidence [V], 2026-12-01)
- A session asked to act as Governance Engineer ran `session-bootstrap.php` and got `UNRESOLVED`, `operable: false`: no lane is registered for it. It correctly stayed read-only.
- Lane records in `.claude/runtime/workflow/`: 21 in August, 1 on 2026-09-27, **none since**. The role machinery has been dormant for two months; EKS self-engineering continued informally (Principal, ChatGPT letters, one session, fresh reviewers).

## Check: does the mechanism still work? (done 2026-12-01, read-only for the live records)
- **Contract tests:** `vendor/bin/phpunit tests/Unit/Platform/WorkflowEngine` → **152 tests, 1,709 assertions, OK** (one PHPUnit deprecation notice). Database-free.
- **End-to-end dry run** in a scratch directory (`--dir`), never the live `.claude/runtime/workflow/`:
  `init` (roles governance, architecture, implementation, verification) → `REGISTER` (role `governance`, `executionContext: claude-code-session:<label>`) → `HANDOFF` → `START` (with a `humanAct`) → `grant` (status AUTHORIZED, authority PO, a human-act reference, a scope).
  `session-bootstrap.php --process-label=<label> --work-item=<id> --scope=<scope>` → **`RESOLVED`, operable, role `governance`, state `ACTIVE`, `authorized_to_act: true`.**
- **Conclusion [V]:** registration and resolution work. Nothing is broken; the lanes are simply not registered.

## Gaps the reactivation must settle (found by the check)
1. **Role names.** The mechanism's tested vocabulary is the six-role set (`governance`, `architecture`, `implementation`, `verification`). The five research-lane roles include **Professor** and **Lead DDD Architect**. `init --roles=` accepts a declared list, so names such as `professor` can be declared per work item, but that path is **not covered by the contract tests**. Decide the role names before registering.
2. **Records are local only.** `.claude/runtime/` is in `.gitignore` (lines 26, 33): lane records live on this machine, outside git history, and are not visible in worktrees or on other machines.
3. **A lane needs a work item and a scope.** A session resolves only with `--work-item` and is authorised only inside a granted scope. "Be the Governance Engineer" in general is not registrable; "Governance Engineer for work item X, scope Y" is.
4. **Who records.** `recordedBy: governance` and the `START` `humanAct` are recorded facts, not checked identities. The legitimacy comes from the Principal's act, which must be cited (`humanActRef`).

## Proposed registration act (for the Principal; not performed)
For each role to reactivate, the Principal states:
- **work item** (e.g. `EKS-SELF-ENG-001`, "EKS self-engineering");
- **role** (one of the five; name as decided in gap 1);
- **process label** of the session that will take it (the name the session is started with);
- **scope** of authority (e.g. "read-only review of EKS mechanisms" or "implementation of an approved EKS plan");
- the **human act reference** (this decision's record).

An EKS session then records `init` / `REGISTER` / `HANDOFF` / `START` / `grant` in the live directory with exactly those values, and the target session confirms `RESOLVED` with its own bootstrap run.

## Registration act 2026-12-01 (Principal, verbatim)
> register GE: EKS-SELF-ENG-001 · read-only review · label GE-1

Recorded values (the first lane only, to prove the reactivation before the other four roles):

| Field | Value |
|---|---|
| work item | `EKS-SELF-ENG-001` (EKS self-engineering) |
| workflow | `governance-review` |
| declared roles | `governance, architecture, implementation, verification` (the tested vocabulary) |
| lane (session) | `S-GE-1`, role `governance` |
| process label | `GE-1` (`executionContext: claude-code-session:GE-1`) |
| grant | `G-EKS-SELF-ENG-001-GE`, status AUTHORIZED, authority Principal (PO) |
| scope (exact string) | `read-only review` — read-only review of EKS mechanisms, with findings and proposals returned to the Principal. No writes to code, configuration, rules or other sessions' files; documents only when the Principal commissions them |
| recorded by | the EKS session, on the Principal's act above |

**How the GE-1 session starts:** start a session named `GE-1` and have it run
`php .claude/scripts/session-bootstrap.php --process-label=GE-1 --work-item=EKS-SELF-ENG-001 --scope="read-only review"`.
Expected: `RESOLVED`, operable, role `governance`, `authorized_to_act: true`.

## Correction (2026-12-01): what the identity check proves
- The negative test showed that a session with a **different** label is refused. It does **not** show that a session cannot claim `GE-1`: the process label is **self-declared** (as the August records also note), so any session declaring `GE-1` resolves.
- The protection is therefore the **narrow scope** (`read-only review`; a wider scope is refused) and the cited Principal act, not identity verification. The earlier statement "no session can take the role by claiming it" (EKS session, in chat) overstated this.

## Exclusions
- changing `workflow-state.php`, `session-bootstrap.php`, their tests or the role skills;
- tracking `.claude/runtime/` in git (a separate decision, if wanted);
- the six-role model, CAP-01, EKS-118, O-1;
- any self-engineering investigation beyond this check.
