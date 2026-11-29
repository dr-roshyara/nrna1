# EKS-104 — DB-safety hook: read the documented stdin contract (EKS-103 Slice 0)

- **Raised:** 2026-11-29.
- **Source:** "Principal Commission — EKS-103 Gate 1 Actions", decision **PD-2** (Slice 0 authorised, narrowly bounded). Finding: EKS-103 RC-7 and review OD-1 (the deny list partly guards the database; the hook layer is inert).
- **Class:** implementation, R2 (`.claude/settings.json` is the AI runtime binding). Plan: `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
- **Status:** **IMPLEMENTED; independent verification ACCEPT WITH CHANGES** (Gate 1.5: `docs/eks/architecture/brainstorming/20261129-1900-eks-104-independent-verification.md`; 1 MAJOR F-1, 6 MINOR, 5 NIT). **Not accepted.** Waiting for the Principal to decide the corrective actions. RED `973fda8e2`, GREEN `9530854c8`. *(Corrected per F-9: the earlier "VERIFIED" was the implementer's own evidence.)*

## Principal review of the execution (2026-11-29, "Principal review: Claude Developer + EKS Engineer execution")
The Principal rated the execution disciplined, but not yet acceptable as a security control. The review raised four concerns:

| # | Concern | Engineering response |
|---|---|---|
| 1 | Fallback and exit-code behaviour, including `set -e` | Agreed as a verification target. Factual correction: the committed script uses `set -u` only. Verified at V-2. |
| 2 | Fail-safe is not fail-closed | Agreed. The precise wording: unreadable input with no pattern **fails open** (warning, exit 1). It fails closed only on a raw pattern match. Missing decision script means lockout (F-2). |
| 3 | The deny list, the hook exemption and CLAUDE.md are inconsistent | Agreed. This is a policy question for the Principal (F-5, F-6, Q-1). |
| 4 | Test presence is blind to `.claude/` tooling | Agreed. Recorded as an observation, not part of EKS-104. |

The Principal also flagged duplicate EKS-103 rows in the backlog index. Factual correction: there are none; the index has one EKS-103 row and one EKS-104 row.

## Gate 1.5 — corrective actions proposed by the verifier (each needs Principal authorisation)

| # | Action | Kind |
|---|---|---|
| CA-1 | Add tests that pin the exemption leaks (F-1), and document them | engineering. **Narrowing the exemption is a policy decision.** |
| CA-2 | Correct guide 07's exit-code table and fail-safe statements (F-2, F-3); decide the behaviour when the decision script is missing; fix the "python3 unavailable" wording | engineering. Choosing the missing-script behaviour is a decision. |
| CA-3 | The conflict between the deny list and the `--env=testing` remediation (F-5) | Principal question |
| CA-4 | Stale text in guide 03 §3 and the README preamble; "57 through the configured command" should be 49 (F-7, F-8) | documentation |
| CA-5 | Add F-4 and F-6 to the pitfalls list. Raise backlog items for `migrate:reset`/`rollback`, `sail art` and `test --seed`. | documentation, plus new backlog items |

## Problem
`.claude/scripts/db-safety-check.sh` reads the command from `$1`, which `settings.json` fills from `$CLAUDE_TOOL_INPUT`. That variable is not in the documented hook contract; Claude Code delivers the tool call as **JSON on stdin** (`tool_input.command`). Reproduced locally: the documented stdin JSON with an empty `$1` exits 0, so the hook allows everything. Only `permissions.deny` guards the database, and it has no `db:seed` entry.

## Scope (from PD-2, not extended)
1. Read the hook JSON from stdin; extract `tool_input.command`.
2. Missing, malformed, empty or unexpected input is handled safely and visibly.
3. No undocumented environment variables.
4. Keep the deny list; add `Bash(php artisan db:seed*)`.
5. Review prefix, wrapper and compound forms; test them.
6. Tests first, against the real hook interface (the command configured in `settings.json`, fed stdin JSON). Synthetic inputs only; nothing destructive is executed.
7. Developer guide and administrator note.

## Non-goals
No other hook, no hook redesign, no change to the testing-environment exemption policy beyond making it per-segment, no Slice 1 work.

## Acceptance
- The tests in `.claude/scripts/tests/test_db_safety_check.py` pass. They run through the configured hook command.
- The deny list holds the four earlier artisan entries plus `db:seed`.
- The report states the coverage that the tests demonstrate, the limitations, and the false-positive and false-negative risks.
- The Principal accepts. Engineering does not accept its own work.
