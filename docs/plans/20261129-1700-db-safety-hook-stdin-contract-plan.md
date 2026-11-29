# DB-safety hook stdin contract: plan (EKS-104, EKS-103 Slice 0)

| Field | Value |
|---|---|
| **Status** | **CLOSED (accepted, bounded deliverable).** The Principal accepted it on 2026-11-29 (PD-104-G2.0; see the story). Residual risks R-1 … R-9 stay open in the story. DD-1 and DD-5 (superseded at Gate 1.6) are not marked here: RV-2 is left to R-4.<br>Originally **APPROVED BY COMMISSION** (PD-2, 2026-11-29). This plan restates the authorised scope; it adds nothing. Any deviation means stop and ask. |
| **Story** | `docs/knowledgeos/backlog/EKS-104-db-safety-hook-stdin-contract.md` |
| **Starting commit** | `65bd64f24` |
| **Risk tier** | **R2** (classifier output; see below) |

Risk tier (`npm run engineering-path:classify`):

| Tier | Path |
|---|---|
| R2 | `.claude/settings.json` |
| R1 | `.claude/scripts/db-safety-check.sh` |
| R1 | `.claude/scripts/db_safety_check.py` |
| R1 | `.claude/scripts/tests/test_db_safety_check.py` |

The overall tier is R2.

Engineering briefing: skipped — not a product change (an AI-runtime safety hook; no bounded-context production code)

## Objective
Make the PreToolUse DB-safety hook read its documented input, stdin JSON, so that it blocks destructive database commands again. Add `db:seed` to the deny list.

## Design decisions
- **DD-1: entry point stays `db-safety-check.sh`.** It reads stdin and passes it to `db_safety_check.py`, so existing references stay valid. If python3 is missing or crashes, the shell script scans the raw input with grep: a match blocks (exit 2); no match warns (exit 1).
- **DD-2: input contract.** The input is stdin JSON. The command is `tool_input.command`. Arguments and environment variables are ignored.
- **DD-3: fail-safe rule.**
  - If the input cannot be parsed, or the command field is missing or not a string, the raw stdin text is scanned.
  - A protected pattern in the raw text means exit 2 (block).
  - Otherwise the result is exit 1, a non-blocking warning shown to the user, so the broken contract is visible.
  - Blocking every malformed input was rejected: if the contract drifted, every Bash call would be blocked.
- **DD-4: patterns.**
  - Case-insensitive substring patterns: `migrate:fresh`, `migrate:refresh`, `db:wipe`, `db:seed`.
  - `migrate…--seed` / `--seeder` in the same segment.
  - Symfony-style abbreviated artisan names (for example `migrate:f`, `db:w`), only in segments that mention `artisan`.
  - Matching the whole command string makes the check conservative: quoted text, `echo` and wrappers all match.
- **DD-5: the testing exemption is per segment.**
  - The command is split on `;`, `&&`, `||`, `|` and newlines.
  - A segment that carries a pattern is exempt only if that same segment carries `--env=testing`, `APP_ENV=testing`, or `DB_DATABASE=<value containing "test">`.
  - The old rule matched anywhere in the command, and `DB_DATABASE.*test` matched any later "test" text. Both were false negatives.
- **DD-6: settings.**
  - Remove `"$CLAUDE_TOOL_INPUT"` from the hook command.
  - Add `Bash(php artisan db:seed*)` to `permissions.deny`.
  - Edit with the Edit tool only. Settings take effect after a session restart.

## Task checklist
- [x] T-1 Story and plan.
- [x] T-2 RED tests through the configured hook command; committed RED (`973fda8e2`; 44 failed, 13 passed).
- [x] T-3 Implemented `db_safety_check.py` and the shell entry point; updated `settings.json`. GREEN: 57/57. Live block verified in the session.
- [x] T-4 Developer guide 07 with the administrator note; updated the README, guide 03 and the index.
- [x] T-5 Committed; reported to the Principal.

## Gate 1.6 corrective round (2026-11-29; Principal Commission "EKS-104 Corrective Round", PD-104-1 … PD-104-6)

**Authority.** The Principal pasted the commission with the instruction to follow it "if you agree". The engineering session therefore treats PD-104-1 … PD-104-5 as enacted. PD-104-6 means the testing workflow stays unresolved.

**Risk tier.** Classifier: `.sh`, `.py` and tests are **R1**. `settings.json` does **not** change in this round.

Engineering briefing: skipped — not a product change (AI-runtime tooling)

### Design for this round
- **GD-1, exemption removed (PD-104-1, PD-104-3).**
  - No token unlocks a protected segment: `--env=testing`, `APP_ENV=testing`, `DB_DATABASE=…` or anything else.
  - The block message no longer recommends `--env=testing`. It points to `php artisan test`, the only sanctioned path.
- **GD-2, a decision protocol that cannot collide with interpreter codes (PD-104-2; F-2, F-12).**
  - The Python decision script exits with dedicated codes: **10 = allow, 11 = block, 12 = warn** (unreadable input with no pattern).
  - The shell maps 10 → 0, 11 → 2, 12 → 1.
  - **Every other outcome is treated as "decision mechanism failed" and blocks (exit 2):**
    - python3 absent;
    - decision script missing or unreadable (checked before invocation);
    - interpreter exit 0, 1 or 2, a crash, or a signal.
  - Python's own codes (1 for an exception, 2 for "can't open file") and a PATH shim exiting 0 can therefore never be read as a decision.
- **GD-3, grep fallback removed (F-3).**
  - It could not implement the policy: no abbreviations, and it fails open without grep.
  - Under PD-104-2 the unavailable mechanism blocks, so no fallback is represented as equivalent protection.
  - **Consequence [R]:** if python3 or the decision script breaks, every Bash call is blocked until it is repaired. The message says how to repair it.
- **GD-4, unreadable input.**
  - Unchanged policy: if the raw text holds a pattern, block; otherwise warn (exit 1, **fail-open**). It is named fail-open in the docs.
  - **Not decided by PD-104; it remains a Principal question (Q-2).**
  - Stdin is read as bytes and decoded with replacement, so invalid UTF-8 no longer raises (F-11).
- **GD-5, no pattern changes.**
  - The protected set stays as in the first round.
  - The new gaps (F-4, F-6) and the observed over-blocking from `migrate … --seed` spanning a segment are **pinned by tests and documented**, and go to the backlog (PD-104-5).

### Task checklist (Gate 1.6)
- [x] G-1 Tests rewritten; RED `4f17bb935` (29 failed, 68 passed).
- [x] G-2 GD-1 … GD-4 implemented; GREEN `d3219f77d` (95 of 97; the 2 documentation checks pass after G-3).
- [x] G-3 Documentation and backlog (EKS-106, EKS-107); implementation report in the story; 97 of 97 pass.
- [ ] G-4 Gate 1.7 independent verification: the Principal commissions it. Engineering does not.

**Open question Q-2 (Principal):** should unreadable hook input without a pattern stay fail-open (a warning), or block?

## Gate 1.8 corrective slice (2026-11-29; "Principal Commission — EKS-104 Gate 1.8 Bounded Corrective Implementation")
- **Scope:** Gate 1.7 F-1, F-2(a), F-3, F-4, F-5, F-6. `settings.json` unchanged.
- **Excluded:** F-2(b) `onFailure`, Q-2, EKS-106 implementation, EKS-107, environment hardening.
- **Risk tier:** R1 (`.sh` and tests). Engineering briefing: skipped — not a product change (AI-runtime tooling).
- **Starting HEAD:** `f8d29f952`. 35 pre-existing uncommitted files from other sessions, untouched.

### Design
- **GD-6, F-1.** The shell no longer reads stdin. The decider inherits the hook's stdin and reads it itself. A read error raises inside Python, exits 1 (not a decision), and the shell blocks.
  - This was preferred over checking `$(cat)`, because it removes the intermediate read altogether, as the commission prefers.
  - The decision protocol (10/11/12) is unchanged.
- **GD-7, F-3.** The fail-closed message says "this call is blocked" and explains that only a persistent cause blocks every call.
  - It keeps the phrase "decision mechanism", which the existing failure tests check.

### Task checklist
- [x] H-1 RED `3b5245b4d`: 4 failed, 97 passed.
- [x] H-2 GREEN `44c5a4ba2`: 100 of 101.
- [x] H-3 Documentation and EKS-106 recording; 101 of 101.
- [ ] H-4 Gate 1.9 independent verification: commissioned by the Principal, not by engineering.

## Risks
| Risk | Mitigation |
|---|---|
| False positives (`echo`, grep, docs text containing a pattern) | Accepted as the conservative choice. The block message names the pattern. **There is no testing exemption** (removed at Gate 1.6, PD-104-1); text that only mentions a pattern goes through a file. |
| Entry-point and runtime failures (entry script missing, unreadable or truncated; `CLAUDE_PROJECT_DIR` lost; timeout) are non-blocking (Gate 1.7 F-2) | Documented in guide 07 (failure layers). Closing it needs `onFailure` in `settings.json`: Principal decision F-2(b), not taken. |
| False negatives (obfuscation: `mi''grate:fresh`, variables built from pieces, base64, scripts) | Stated as a limitation. The hook is a guard rail, not a sandbox. |
| A settings edit during a session | Claude Code reads hooks at session start. The new script also works with the old command line, because it ignores `$1` and reads stdin. |

## Open questions
- **Q-1:** CLAUDE.md lists `php artisan test --seed` as forbidden; it is not in the deny list or the hook. Out of PD-2 scope. A Principal decision is needed.

## Traceability
EKS-103 RC-7; review OD-1; Gate 1 PD-2; EKS-104.
