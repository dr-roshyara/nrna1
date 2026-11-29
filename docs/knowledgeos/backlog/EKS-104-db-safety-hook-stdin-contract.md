# EKS-104 — DB-safety hook: read the documented stdin contract (EKS-103 Slice 0)

- **Raised:** 2026-11-29.
- **Source:** "Principal Commission — EKS-103 Gate 1 Actions", decision **PD-2** (Slice 0 authorised, narrowly bounded). Finding: EKS-103 RC-7 and review OD-1 (the deny list partly guards the database; the hook layer is inert).
- **Class:** implementation, R2 (`.claude/settings.json` is the AI runtime binding). Plan: `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md`.
- **Status:** **DONE · ACCEPTED (bounded deliverable) by the Principal, 2026-11-29.**
  - Decision **PD-104-G2.0**: see "Principal decision" at the end of this story.
  - **Residual risks R-1 … R-9: acknowledged and recorded; each open until separately disposed of.**
- **Previous status, Gate 1.9: INDEPENDENT VERIFICATION ACCEPT WITH CHANGES.** 0 BLOCKER, 0 MAJOR, 3 MINOR, 4 NIT. G19-2 corrected and focused-verified. Report: `docs/eks/architecture/brainstorming/20261129-2300-eks-104-gate-1-9-independent-verification.md` (sha256 `e024cfa7…09a1`).
- **Status history:** Gate 1.8 bounded corrective implementation complete (see "Gate 1.8 implementation report" below).
- **Previous status, Gate 1.7: INDEPENDENT VERIFICATION ACCEPT WITH CHANGES.** 0 BLOCKER, 2 MAJOR, 5 MINOR, 4 NIT. Report: `docs/eks/architecture/brainstorming/20261129-2100-eks-104-gate-1-7-independent-verification.md` (sha256 `bf07a338…4c57b`; committed unchanged). **Not accepted.** Waiting for the Principal's Gate 1.8 decision.
- **Status history:** Gate 1.6 corrective implementation complete (see "Gate 1.6 implementation report" below).
- **Previous status (Gate 1.5):** **IMPLEMENTED; independent verification ACCEPT WITH CHANGES** (Gate 1.5: `docs/eks/architecture/brainstorming/20261129-1900-eks-104-independent-verification.md`; 1 MAJOR F-1, 6 MINOR, 5 NIT). **Not accepted.** Waiting for the Principal to decide the corrective actions. RED `973fda8e2`, GREEN `9530854c8`. *(Corrected per F-9: the earlier "VERIFIED" was the implementer's own evidence.)*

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

## Gate 1.6 — Principal decisions (2026-11-29, "Principal Commission — EKS-104 Corrective Round")
| Decision | Content |
|---|---|
| PD-104-1 | Remove the textual testing exemption; do not patch individual leaks |
| PD-104-2 | Fail closed when the protection logic is missing or unusable |
| PD-104-3 | Do not infer test-database safety from the command text |
| PD-104-4 | Bounded documentation correction |
| PD-104-5 | Coverage gaps go to a separate backlog item (EKS-106); EKS-104 does not expand |
| PD-104-6 | The testing workflow stays unresolved (EKS-107); no new mechanism |

**Engineering position** (in the plan's Gate 1.6 section):
- Agreed with every decision.
- **Choices made within them:**
  - GD-2: dedicated decision codes 10/11/12, so that interpreter codes can never be read as a decision.
  - GD-3: the grep fallback is removed, not repaired. Under PD-104-2, a mechanism that cannot implement the policy blocks.
  - GD-4: unreadable input with no pattern stays **fail-open**. PD-104 did not decide this; it is open question Q-2.

## Gate 1.6 implementation report (the implementer's evidence; not verification)

| Item | Evidence |
|---|---|
| RED | `4f17bb935`: 29 failed, 68 passed [V] |
| GREEN (code) | `d3219f77d`: 95 of 97. The 2 remaining were documentation checks [V]. |
| GREEN (all) | with the documentation commit: **97 of 97** [V] |
| Live | `echo "php artisan migrate:fresh # --env=testing"` blocked in the EKS session; the message no longer recommends a testing flag [V] |
| Destructive execution | none. Synthetic strings only. |

**Test composition (97).**
- 6 read the configuration.
- **71 run through the configured hook command:**
  - 13 testing-text forms that used to leak;
  - 9 allowed commands;
  - 3 documented over-blocking cases;
  - 6 documented coverage gaps, pinned as *not* blocked.
- 1 invokes the script directly (legacy argument).
- 15 run against script copies for failure modes:
  - python3 absent;
  - script missing, unreadable, crashing, or with a syntax error;
  - invalid codes 0/1/2/3/7/13;
  - a signal;
  - the 10/11/12 mapping.
- 4 check that the documentation matches the code.

**Hook failure behaviour.** Any failure of the decision mechanism blocks (exit 2, "decision mechanism unavailable").

**Fallback.** None. The grep fallback was removed.

**Unreadable input.** A raw pattern blocks; otherwise exit 1 (fail-open).

**Files changed:**
- `.claude/scripts/db-safety-check.sh`, `.claude/scripts/db_safety_check.py`, `.claude/scripts/tests/test_db_safety_check.py`;
- developer guide 07 (rewritten), guide 03 §3 (diagram and note), guide index;
- `.claude/scripts/README.md`;
- this story, the plan, the backlog index;
- the new EKS-106 and EKS-107 items;
- CONTEXT and the session log.

`settings.json` **unchanged**.

**Test limitations.**
- The deny list's matching is not tested.
- The failure-mode tests run copies, not the configured command; breaking the live hook safely is not possible.
- The unreadable-script test is skipped when running as root.
- Coverage-gap tests pin behaviour; they do not protect.

**Unresolved policy issues (for the Principal).**
- Q-2: unreadable input stays fail-open.
- EKS-107: the test-database workflow; CLAUDE.md still recommends a command that both layers refuse.
- EKS-106: the coverage gaps.
- The blind spot of the test-presence observer for `.claude/` tooling: recorded as an observation only.

## Gate 1.7 — independent verification (summary; the report governs)
Commissioned per the Principal's "Principal Commission — EKS-104 Gate 1.7 Independent Verification". The verifier wrote only its report, and the EKS session committed it unchanged.

**Held [V by the verifier]:**
- Commit order: `4f17bb935` → `d3219f77d` → `7f0025b91`. The EKS-104 files at HEAD are identical to `7f0025b91`.
- No protected workstream and no `settings.json` change.
- All 13 Gate 1.5 leak forms plus 11 new ones are blocked (PD-104-1 and PD-104-3 met).
- Every named failure of the decision script blocks.
- RED 29/68 and GREEN 95/97 reproduced; 97/97 at HEAD; the test breakdown is confirmed.

**Findings:**

| ID | Sev | Finding | Kind |
|---|---|---|---|
| F-1 | MAJOR | `INPUT="$(cat)"` is unchecked. If the read fails, Python gets empty input and takes the fail-open warning path, so a protected command is not blocked. This breaks PD-104-2. | in scope; fix required |
| F-2 | MAJOR | Failures at the hook's **entry point** (the shell script missing, unreadable, empty or truncated; `CLAUDE_PROJECT_DIR` unset; the process killed; a timeout) do not block, and no document says so. Guide 07's row "script not run → 2" is wrong for the entry script. | document now (required). Adding `"onFailure": "block"` is a Principal decision (R2, `settings.json`; version support must be checked first). |
| F-3 | MINOR | The block message claims a global lockout when a single input caused the crash | wording |
| F-4 | MINOR | The plan's Risks table still says "The testing exemption still applies" | stale document |
| F-5 | MINOR | The backlog index description for EKS-104 still says "per-segment testing exemption … 57 tests" | stale document |
| F-6 | MINOR | EKS-106 is missing gaps (`mi''grate:fresh`, glob, brace expansion, `printf` construction, non-artisan database clients or raw SQL) | record only |
| F-7 | MINOR | `BASH_ENV` can make a protected command pass; only trust in PATH is documented | document |
| F-8 … F-11 | NIT | the story labels the implementer's evidence [V]; tests use `bash -c` where Claude Code uses `sh -c`; duplicate JSON keys (the last value wins); some pinning tests missing | — |

**The verifier's recommendation for Gate 1.8:**
- Authorise one small corrective slice: F-1, F-2(a) (document), F-4, F-5 and F-6. It would touch only the shell script, its test and the documents; `settings.json` stays unchanged.
- Follow it with a focused re-check.
- **Principal decisions still open:** `onFailure` (F-2b), Q-2, EKS-106, EKS-107, and whether to harden the hook's environment.

## Gate 1.8 implementation report (the implementer's evidence; not independent verification)
1. **Commission.** "Principal Commission — EKS-104 Gate 1.8 Bounded Corrective Implementation". The objective is to close the Gate 1.7 findings F-1, F-2(a), F-3, F-4, F-5 and F-6.
2. **Addressed:**
   - **F-1:** the shell no longer reads stdin; the decider does, so a read error blocks.
   - **F-2(a):** guide 07 now has a three-layer failure table, the row "script not run → 2" is removed, and an administrator note on silent allow is added. Guide 03 and the README are qualified.
   - **F-3:** the message is reworded.
   - **F-4:** the plan's Risks table is corrected.
   - **F-5:** the index description is corrected.
   - **F-6:** EKS-106 G-8 … G-12 recorded.
3. **Not addressed, and why:**
   - Out of scope: F-2(b) `onFailure` (a Principal decision; `settings.json` unchanged), Q-2, EKS-106 implementation, EKS-107.
   - Documented only, not hardened: F-7 (`BASH_ENV`). It is added to guide 07's environment-trust pitfall, as the Principal's review allowed ("documented observation or risk").
   - Not in the commission's list: F-8 (the [V] labels in the Gate 1.6 report), F-9 (`bash -c` vs `sh -c`; documented in guide 07 only), F-10, F-11. Left as they are.
4. **Files changed:**
   - `.claude/scripts/db-safety-check.sh`
   - `.claude/scripts/tests/test_db_safety_check.py`
   - `developer_guide/ai_platform/07_…`, `03_runtime_mechanics.md`
   - `.claude/scripts/README.md`
   - the plan; this story; `docs/knowledgeos/backlog/00_index.md`; EKS-106
   - `.claude/CONTEXT.md`; `.claude/sessions/2026-11-29.md`
   - `db_safety_check.py` and `settings.json` are **unchanged**.
5. **Tests written (4):**
   - `test_stdin_read_error_blocks_through_configured_hook`
   - `test_protected_command_blocks_without_cat_on_path`
   - `test_input_specific_crash_message_does_not_claim_global_lockout`
   - `test_guide_07_documents_entry_point_failures_as_non_blocking`
6. **RED** `3b5245b4d`: 4 failed, 97 passed. Both F-1 tests exited **1** (the fail-open warning) for the protected and unreadable cases. Implementer-run.
7. **GREEN** `44c5a4ba2`: 100 of 101 pass. The remaining one is the guide check, closed by the documentation commit. Implementer-run.
8. **Full regression** after the documentation commit: **101 of 101** pass. Implementer-run.
9. **Entry-point evidence:** both F-1 tests run **the configured hook command** from `settings.json`, with a controlled stdin (a directory file descriptor) or PATH (no `cat`). This session's ordinary Bash calls pass through the live hook (allow path).
10. **Test limitations:**
    - The F-3 test and the failure modes use script copies.
    - The read-error test induces `EISDIR` only; other read errors (EIO) are not induced.
    - Layer 2 and 3 failures (entry script missing, timeout) are documented, not tested. They are non-blocking by Claude Code's design [D, Gate 1.7 V for exit codes].
    - The configured-hook tests use `bash -c`.
11. **Documentation corrections:** see 2. Guide 07 now gives test totals of 6 + 71 + 2 + 1 + 16 + 5 = 101.
12. **EKS-106:** G-8 … G-12 added, recording only.
13. **Commits:** RED `3b5245b4d`; GREEN `44c5a4ba2`; documentation and records: the commit that adds this report.
14. **Working tree:** only other sessions' pre-existing files remain uncommitted.
15. **Excluded scope not changed:** `settings.json`, CLAUDE.md, EKS-100 … 103 and 105 files, PublicDigit, and the Gate 1.7 report are not modified.

### Addendum: mapping to the 20 deliverable items of the reissued Gate 1.8 commission
The Principal's second Gate 1.8 commission text arrived after the slice was already implemented. Engineering did **not** re-implement it. This addendum only supplies the items the report above did not state explicitly.

**Already covered by the report:** items 1–2 (commission and objective), 6–16 (findings addressed and not addressed, RED, GREEN, regression, entry-point evidence, test limitations, documentation, EKS-106, files changed, commits).

**Supplied here:**

| Item | Content |
|---|---|
| 3 | **HEAD before implementation:** `f8d29f952` [V] |
| 4 | **Working-tree baseline:** 35 pre-existing uncommitted files, all from other sessions (manual-theory lane, membership, PublicDigit status, session files, `settings.local.json`, the test-presence stream); none touched [V] |
| 5 | **Authorised files:** `.claude/scripts/db-safety-check.sh`, `.claude/scripts/tests/test_db_safety_check.py`, guide 07, guide 03, `.claude/scripts/README.md`, the plan, this story, the backlog index, EKS-106, the session log, CONTEXT |
| 17 | **Final working tree:** only other sessions' files uncommitted (36 at re-check; HEAD `fd4f49b12`, another session's commit) [V] |
| 18 | **Protected workstreams:** no EKS-100 … 103 or 105 file and no PublicDigit file appears in `3b5245b4d`, `44c5a4ba2` or `e5218ffc6` [V] |
| 19 | **`settings.json`:** no commit since `3b5245b4d^` touches it [V] |
| 20 | **Excluded items not implemented:** `onFailure`, Q-2, EKS-106 and EKS-107 are not implemented. There is no environment hardening, no new exemption and no coverage expansion. F-7 is recorded as a limitation in guide 07, not hardened. |

**Correction outcome [V, implementer]:** F-1 is corrected. A stdin **read error** now blocks, through the configured hook command.

**Technical dependency on Q-2, reported (the commission's "stop and report" clause):**
- With the decider reading stdin directly, a read *error* is distinguishable and blocks.
- An *empty* stdin (EOF with no bytes) cannot be told apart from empty input, so it still takes the Q-2 path: no pattern, warning, **fail-open**.
- The former F-1 trigger (`cat` unavailable) can no longer produce empty input, because the shell no longer reads stdin.
- Whether empty stdin should block is exactly Q-2. It is **not decided by engineering** [P].

## Gate 1.9 — independent verification (summary; the report governs)
**Held [V by the verifier]:**
- **F-1 at the configured entry point,** under both `sh -c` and `bash -c`:
  - read errors block: a directory, a bad descriptor, a closed stdin, a non-blocking pipe with no data;
  - missing `cat` or `dirname` blocks.
- **Empty stdin exits 1** (the Q-2 warning, fail-open): `/dev/null`, a dead writer, a closed pty.
- **No regressions:**
  - 21 testing-text forms, 23 protected, wrapped or abbreviated forms, and PowerShell are all blocked;
  - decision codes map correctly, and every decider failure mode blocks;
  - invalid UTF-8, NUL bytes and deep nesting are handled;
  - no exemption has reappeared;
  - a live block was observed.
- **Tests:** RED 4/97, GREEN 100/101 and final 101/101 reproduced; the breakdown is confirmed.
- **Scope:** clean. The Gate 1.7 report hash matches.
- **`onFailure` [D]:** Claude Code 2.1.332 is installed; the documentation requires 2.1.295 or later; not exercised.

**Findings:**

| ID | Sev | Finding | Required? |
|---|---|---|---|
| G19-1 | MINOR | A payload split across two writes into a non-blocking pipe yields a partial read. A protected command in the second part then exits 1 (induced [V]; realism [H]). Closed by Q-2 or `onFailure`. | Principal decision |
| G19-2 | MINOR | Guide 07 labels "a stdin read error blocks" as [V, Gate 1.7]; Gate 1.7 found the opposite | **required** (label only) |
| G19-3 | MINOR | The read-error test uses a directory, which fails at Python start-up, not in the decider's read; no committed test covers an error raised by the read itself | recommended |
| G19-4 | NIT | Guide 03 still says "97 tests … 15 copies" and quotes the old message text | recommended |
| G19-5 | NIT | Guide 07 line 3 still says "after the Gate 1.6 corrective round"; it also says `onFailure` support "must be checked first" | recommended |
| G19-6 | NIT | The addendum `f1c496fc7` labels implementer evidence [V] (the same pattern as F-8) | recommended |
| G19-7 | NIT | The stdin read-error block message does not name the input as a possible cause | recommended |

**Verifier's note for the Principal.** `onFailure: "block"` would also turn exit 1 (the Q-2 warning) into a block. Adopting it would therefore decide Q-2 as a side effect, so decide the two together.

## G19-2 corrective pass (Principal Commission "EKS-104 G19-2 Bounded Evidence-Provenance Correction")
1. **Objective.** Correct the evidence attribution for "a stdin read error blocks" in guide 07. G19-2 only.
2. **Baseline HEAD:** `ef1427156` (another session's commit).
3. **Baseline working tree:** 34 pre-existing uncommitted entries, all from other sessions. None is in the authorised files.
4. **Correction.** Guide 07, failure-layer table, row "1. Decision script". The evidence cell is split by item.
5. **Before and after:**
   - **Before:** "**yes** [V, Gate 1.7]" for the whole row, including the stdin read error.
   - **After:** everything except the stdin read error stays [V, Gate 1.7]. The stdin read error is now attributed as follows:
     - Gate 1.7 found that it did *not* block (exit 1, F-1);
     - Gate 1.8 implemented the correction (implementer evidence);
     - Gate 1.9 independently verified that it blocks [V, Gate 1.9].
   - This follows the Gate 1.9 report's G19-2 corrective action, and history is not rewritten.
6. **Files changed:** `developer_guide/ai_platform/07_db_safety_hook_stdin_contract.md` (1 line); this story; `.claude/sessions/2026-11-29.md`.
7. **Diff verification:** `git diff --stat` shows 1 insertion and 1 deletion in guide 07. No other guide content changed [V, implementer].
8. **Commit:** the commit that adds this section.
9. **Final working tree:** only other sessions' entries remain uncommitted.
10. **Excluded scope untouched:**
    - unchanged: `settings.json`, CLAUDE.md, `db-safety-check.sh`, `db_safety_check.py`, the tests, EKS-100 … 103 and 105, PublicDigit;
    - not decided: `onFailure`, Q-2, environment hardening, EKS-106, EKS-107;
    - not addressed: G19-1, G19-3, and G19-4 … G19-7. No tests were re-run: documentation only, as commissioned.
11. **Outstanding Gate 1.9 findings:**
    - G19-1: the partial read through a split non-blocking pipe (Q-2 / `onFailure`).
    - G19-3: the read-error test fails at Python start-up.
    - G19-4: guide 03 has stale counts and message text.
    - G19-5: guide 07's opening line and the "`onFailure` support must be checked" wording are stale.
    - G19-6: the addendum's [V] labels.
    - G19-7: the read-error message does not name the input as a possible cause.
12. **EKS-104 remains NOT accepted,** pending the Principal's focused verification of this correction and Gate 2.0.

## G19-2 focused independent verification (summary; the report governs)
- **Report:** `docs/eks/architecture/brainstorming/20261129-2330-eks-104-g19-2-focused-verification.md` (sha256 `88950124…14a1d`, committed unchanged).
- **Verdict:** **VERIFIED WITH OBSERVATIONS — G19-2 RESOLVED.** The evidence supports proceeding to Gate 2.0 as far as G19-2 is concerned. No acceptance decision was made.
- **Verified [V by the verifier]:**
  - `6fed79159` has the single parent `ef1427156`, matching the reported baseline. It changes three files; no later commit touches them.
  - Each attribution in the corrected row is supported by its own record (Gate 1.7 E-7/F-1; Gate 1.8 `44c5a4ba2`, implementer; Gate 1.9 key result 1, E-3/E-4). The other items are still supported by Gate 1.7.
  - Nothing was credited back retrospectively. The Gate 1.7 and 1.9 report hashes match.
  - Scope is clean. The 12 report claims are accurate; items 3 and 9 cannot be reconstructed from history but are consistent with the working tree.
- **Non-blocking observations:**
  - **O-1:** the row says "blocks" without the G19-1 and G19-3 qualifications.
  - **O-2:** guide 07 lines 9 and 171 still say Gate 1.9 is pending (same class as G19-5).
  - **O-3:** the "[V, implementer]" label (same class as G19-6).
  - **O-4:** the baseline count cannot be reconstructed.
- **Status:** **EKS-104 NOT accepted.** Ready for the Principal's Gate 2.0 decision.

## Gate 2.0 acceptance review (independent reviewer's proposal; the report governs; the Principal decides)
- **Who wrote it.** The commission addressed "Claude Code". The EKS session, as the implementer, gave the review to an independent reviewer so that engineering does not assess its own work for acceptance. That reviewer wrote only the report.
- **Report:** `docs/eks/architecture/brainstorming/20261130-0000-eks-104-gate-2-0-acceptance-review.md` (sha256 `bc09c53d…27a7c`, committed unchanged).
- **Recommendation:** **RECOMMEND ACCEPT WITH EXPLICIT RESIDUAL RISKS.**
- **Criteria:** 16 of 19 satisfied and 2 partially satisfied; none fail or are unverified; 1 is the acceptance decision itself.
  - Partial: stdin handled "safely". Empty or partial input with no pattern fails open (Q-2), as the approved OD-16 design specifies.
  - Partial: PD-104-2 fail-closed. It holds for the decision script only; entry-point and runtime failures need `onFailure` (F-2b).
- **Basis [V by the reviewer]:**
  - the report hashes match;
  - the implementation at HEAD equals what Gate 1.9 verified;
  - the deny-list entries are present (matching is documented only);
  - a targeted run passes 101 tests;
  - a live block was observed.
- **Residual risks (not resolved by acceptance):**
  - Q-2 and `onFailure`, decided together. `onFailure` would not cover an empty entry script, which exits 0.
  - G19-1, G19-3 … G19-7, O-1 … O-4.
  - The entry-point and runtime failure layers.
  - Deny-list matching is untested.
  - EKS-106; EKS-107 (CLAUDE.md:432); BASH_ENV/PATH hardening.
- **Reviewer observations, not findings against the implementation:**
  - RV-1: Gate 1.9 §11 misnames the commit that last changed `settings.json` (it was `9530854c8`).
  - RV-2: the plan's DD-1 and DD-5 are not marked as superseded.
  - RV-4: the other PreToolUse hooks still pass `$CLAUDE_TOOL_INPUT`. That belongs to EKS-103, not EKS-104.
- **Follow-up:** seven separate workstreams are proposed in the report's §10. None is a prerequisite, and none is authorised.

## Principal decision PD-104-G2.0 (2026-11-29)

The Principal's act: "i accept eks-104." It adopts, **without amendment**, the wording proposed in `docs/eks/architecture/brainstorming/20261130-0030-eks-104-principal-decision-package.md` §3 (revision 2, commit `afcda8850`), reproduced verbatim:

> **PD-104-G2.0.** The Principal accepts the **bounded engineering deliverable** of EKS-104 (EKS-103 Slice 0: the DB-safety PreToolUse hook reads the documented stdin JSON contract).
>
> **Delivered by these EKS-104 commits only** (D-2). No other session's commit is part of this acceptance.
> - first round: `973fda8e2`, `9530854c8`;
> - Gate 1.6: `4f17bb935`, `d3219f77d`, `7f0025b91`;
> - Gate 1.8: `3b5245b4d`, `44c5a4ba2`, `e5218ffc6`;
> - G19-2: `6fed79159`.
>
> **Evidence (D-3):**
> - **Gate 1.5:** initial independent verification of the first round, superseded by the Gate 1.6 changes.
> - **Gate 1.7:** independent verification of the Gate 1.6 state.
> - **Gate 1.9:** independent verification of the Gate 1.8 state.
> - **G19-2:** focused independent verification of the provenance correction.
> - **Gate 2.0:** independent **acceptance review**, not a verification gate (it made one targeted test run). It recommended acceptance with explicit residual risks.
>
> **Acceptance covers:**
> - the hook reads `tool_input.command` from stdin;
> - the protected command set as implemented, with `db:seed` in the deny list;
> - no textual testing exemption;
> - fail-closed behaviour of the **decision script**, for the failure modes verified at Gate 1.9;
> - the documentation of what was implemented and verified.
>
> **Partially satisfied criteria (D-4).** The Principal notes that Gate 2.0 assessed two criteria as **PARTIALLY SATISFIED**, and they are not reclassified:
> - **A-3, input handled safely.** Empty or partially read input without a visible pattern fails open (R-1, R-2). This follows the approved OD-16 design.
> - **A-13, PD-104-2 fail-closed.** It holds for the decision script only. Failures of the entry script and the runtime do not block (R-6).
> - Gate 2.0 attributes both to reserved policy matters, not to implementation defects.
>
> **Acceptance does not:**
> - assert that the hook or the database is fully protected;
> - resolve, close or authorise any item in §4;
> - authorise `onFailure`, changes to `settings.json`, changes to other hooks, or any expansion of the hook.
>
> **Residual risks (D-1).** Residual risks R-1 … R-9 (§4) are **acknowledged and recorded**.
> - Accepting the engineering deliverable does **not** formally accept, mitigate or close any individual risk.
> - Each risk stays open until the Principal disposes of it separately: formal risk acceptance, mitigation, transfer to a backlog item, or closure.

### Residual-risk register (acknowledged and recorded; none accepted, resolved or downgraded by this decision)

| # | Risk | Status | Decision owner / home |
|---|---|---|---|
| R-1 | **Q-2 and `onFailure`, decided together.** Empty or unreadable input without a pattern warns (fail-open). `onFailure: "block"` would also block that warning, and would close most entry-point failures, but not an empty entry script (exit 0). Supported by the installed version [D]; never exercised. | open | Principal |
| R-2 | **G19-1:** a split write into a non-blocking pipe gives a partial read, which fails open (induced [V]; realism [H]) | open | Principal (closed by R-1 if `onFailure` is adopted) |
| R-3 | **G19-3:** the read-error test fails at interpreter start-up, not in the read itself | open | test-quality slice, if commissioned |
| R-4 | **G19-4 … G19-7:** stale guide 03 counts and message; guide 07 opening line and `onFailure` wording; [V] labels in the addendum; the read-error message does not name the input | open | documentation slice, if commissioned |
| R-5 | **O-1 … O-4:** the layer row lacks the G19-1/G19-3 qualification; guide 07 says "Gate 1.9 pending"; the [V, implementer] label; the baseline count cannot be reconstructed | open | same documentation slice |
| R-6 | **Entry-point and runtime failure layers:** entry script missing, unreadable, empty or truncated; `CLAUDE_PROJECT_DIR` lost; timeout. All non-blocking. | open | Principal (partly R-1) |
| R-7 | **Deny-list matching** is documented, never tested | open | Principal |
| R-8 | **EKS-106** coverage gaps (G-1 … G-12); **EKS-107** testing-database policy (CLAUDE.md:432 recommends a reset that both layers refuse) | open backlog | Principal |
| R-9 | **BASH_ENV and PATH trust** (F-7) | open | Principal |

**Related, but not an EKS-104 risk:** RV-4, the other hooks still pass `$CLAUDE_TOOL_INPUT`. It is proposed as an EKS-103 follow-up item. RV-2 (the plan's DD-1 and DD-5 are not marked as superseded) folds into R-4.

