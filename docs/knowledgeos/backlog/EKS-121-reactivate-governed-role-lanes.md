# EKS-121 — Reactivate the governed role lanes (the five research-lane roles)

- **Raised:** 2026-12-01.
- **Source:** the Principal's decision "Q1 yes · (a)" (2026-12-01).
  - **Q1** (from `docs/eks/architecture/brainstorming/20261127-1425-eks-operating-architecture-and-role-model-investigation.md`): the five roles meant are the research-lane mandates: Governance Engineer, Professor, Lead DDD Architect, Verification Auditor, Implementation Engineer.
  - **(a):** reactivate the lane mechanism, with a check first.
- **Owner:** Governance (lane registration is a governance act; the mechanism is AST-015 `workflow-state.php` and AST-017 `session-bootstrap.php`).
- **Class:** operational reactivation. **No code change, no redesign.**
- **Status (2026-12-01):** **GE-1 LANE CLOSED** (Principal: "close GE-1"; COMPLETE recorded at seq 4 by the EKS session as Governance; bootstrap now gives `operable: false`, state COMPLETED). The resulting EKS self-engineering commission is ACCEPTED (D-SE-1…4): `docs/eks/architecture/brainstorming/20261201-2340-eks-self-engineering-commission-draft.md`; decisions in `docs/eks/evaluation/20261201-eks-self-engineering-commission-principal-decisions.md`. Open: GE-1 Q2–Q4; the other four roles are **not** to be registered by default (lanes optional, D-SE-4).
  *Superseded:* **GE-1 RAN; REVIEW DELIVERED** (`docs/eks/evaluation/20261201-2306-eks-self-engineering-ge1-governance-review.md`); Q1–Q5 and lane closure await the Principal.
  *Superseded:* **GE LANE REGISTERED** (`EKS-SELF-ENG-001`, label `GE-1`, scope `read-only review`; act recorded in `088c88484`). Verified: GE-1 → `RESOLVED`, attribution MATCH, `authorized_to_act: true`; another label → `UNRESOLVED`; scope `implementation` → not authorised. Awaiting: the first GE-1 session start; the other four roles.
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

## GE-1 first run (2026-12-01)
- **Result:** a fresh session in the main checkout declared `GE-1`; bootstrap `RESOLVED`, attribution MATCH, `authorized_to_act: true`. It delivered the review `docs/eks/evaluation/20261201-2306-eks-self-engineering-ge1-governance-review.md` (sha256 `9b81dcfb…a229`, saved verbatim by the EKS session), written on the Principal's in-run instruction "you can write report at proper place". The lane record was unchanged (3 transitions, 1 grant). **The reactivated lane worked in a real session.**
- An earlier attempt to run GE-1 as a subagent of the EKS session was blocked by the Claude Code permission check ("Unauthorized Access"); not retried.
- **Re-checked by the EKS session [V]:** V-2 — without `--scope` the bootstrap gives `authorized_to_act: true` (`session-bootstrap.php:393`).
- **Correction accepted (GE-1 §1, V-8):** "the role machinery has been dormant for two months" conflated two mechanisms. The August lane records belong to the six-role model; the five mandates (approved 2026-10-29) operated in October through skills and commits, without lanes. Lane silence is not role silence.
- **Lane S-GE-1:** still ACTIVE; closure awaits the Principal (GE-1 Q5).

## Exclusions
- changing `workflow-state.php`, `session-bootstrap.php`, their tests or the role skills;
- tracking `.claude/runtime/` in git (a separate decision, if wanted);
- the six-role model, CAP-01, EKS-118, O-1;
- any self-engineering investigation beyond this check.

## Brainstorm (the Principal, 2026-12-04): role-to-role communication by session messages — NOT AUTHORISED, pilot candidate
- **Idea:** let the EKS roles (Governance Engineer, Architect, Implementation Engineer, Reviewer/Evaluator) talk directly, using Claude Code's session-to-session messages, instead of the Principal relaying each handover by paste.
- **Existing parts (consume, do not duplicate):** transport = Claude Code messages between named sessions, already used by the KnowledgeOS lane since 2026-12-04 07:15Z (Professor ↔ GE; the Principal's conditions: routine items only, every decision to the Principal, each message logged with its time in the session log); identity and authority = the role lanes above (work item + scope + cited Principal act); the harness treats another session's message as a report, never as user approval.
- **Rules proposed:** (1) a message carries information, never authority ("report saved", "check passed"; never "approved", "merge"); (2) every decision goes to the Principal; (3) independence: reviewers and evaluators receive only their commission verbatim and message only back to the commissioner; the reviewed party sends them no conclusions (the E-6 anchoring lesson); (4) every message is logged in the day's session log; (5) labels are self-declared, so scope, not name, is the protection.
- **Evidence:** one lane, one day. On 2026-12-04 the Principal relayed about eight routine handovers by paste (D-499, D-502, O-430 and Session A reports). Not promoted (ES-006.1).
