# 04 — Agent integration at L1: the briefing in the plan, and the plan-time reminder (EKS-85, S3.4)

> **Status: BUILT AND TESTED, NOT ACTIVE.** The plan-line convention and the `briefing-reminder` hook command exist and are tested. **Neither the `.claude/CLAUDE.md` instruction nor the hook registration in `.claude/settings.json` is in force.** Both are proposals awaiting the Principal's approval (D-S3-5; EKS-85 clarification 2). They are reproduced at the end of this guide, marked **PROPOSAL**.

## Purpose
The engineering agent obtains an Engineering Briefing for the scope it is about to change **before** it plans, and its plan says so. That means one of:
- which briefing it used;
- that the briefing refused, and why;
- that it skipped the briefing, and why.

This is **L1: an instruction, not enforcement.** Nothing here can prove that an agent read or applied a briefing. The observation log keeps `agent_use: "not observed"`.

## Where it fits

```
PKS knowledge package ──► npm run eks:briefing ──► briefing_id + observation "prepared"
                                                        │
agent plan:  "Engineering briefing: <briefing_id> (…)"  ◄┘   (or "skipped — <reason>")
                                                        │
plan submitted (ExitPlanMode / Write docs/plans/*-plan.md)
        └─► PreToolUse hook: eks_path.py briefing-reminder  ──► reminder or silence; ALWAYS exit 0
```

The modules follow the hexagonal layering, and `tests/test_architecture.py` guards them:

| Layer | File | Role |
|---|---|---|
| domain | `domain/plan_briefing.py` | `read_plan_briefing(text)` → `REFERENCED` (ids), `SKIPPED` (reason), `INCOMPLETE`, `MISSING`. Pure; regex only |
| application | `application/plan_briefing.py` | `plan_briefing_reminders(text, recorded)` → `MISSING`, `INCOMPLETE`, `UNKNOWN_ID`, `REFUSAL_RECORDED`, or none |
| adapter | `adapters/briefing_reminder.py` | hook payload in (stdin), hook JSON out (stdout); reads the observation log; `EKS_BRIEFING_HOOK=off` |
| adapter | `adapters/cli.py` | registers `briefing-reminder`; **maps this command's argument errors to exit 0** |

**Product-independent.** Nothing names a product. The product supplies:
- the observation log (`--observations`);
- the repository root;
- the plan-file globs (`--plan-glob`).

The briefing's own domain and application (EKS-82, EKS-83) are **unchanged**.

## Design decisions
- **The plan line is the contract** (EKS-85, decision "plan line convention"):
  ```
  Engineering briefing: <briefing_id> (<outcome>; scope: <the scope requested>)
  Engineering briefing: skipped — <reason>
  ```
  - List markers (`- `) and bold labels (`**Engineering briefing:**`) are tolerated.
  - A briefing id is the CLI's 32-hex `briefing_id`; anything else does not count as an id.
  - A line with neither an id nor a skip reason is `INCOMPLETE`.
- **A real check, not a nudge** (clarification 1). The reminder is silent when the plan is in order. It speaks only on:
  - a missing line;
  - an incomplete line;
  - an id the log never recorded as `prepared` (`UNKNOWN_ID`: possibly invented);
  - a referenced refusal (the plan must report it and invent no architecture).
- **Never blocks.** Claude Code treats exit 2 from a PreToolUse hook as a block. So the command:
  - always exits 0: for garbage input, a missing log, internal errors, and also its **own argument errors**;
  - never emits a permission decision.

  Other CLI commands keep exit 2 for usage errors; this is tested.
- **Read-only.** The hook reads the observation log and never writes it; this is tested.
- **No consumption claim.** Every reminder ends with: "A recorded reference shows that a briefing was prepared, not that it was read or applied (L1: an instruction, not enforcement)."
- **EKS-84 waived for sequencing.** Nothing here touches risk tiers or the classifier.

## How to use it (developer)
1. **Obtain a briefing for the files you will change:**
   ```bash
   npm run eks:briefing -- --package <knowledge package file> --path <repository path> [--path …] --task "<task>"
   # or --context <bounded-context key>, or --ref <D-nn>; add --format markdown to read it
   ```
   - **Today the only package is the Membership pilot.** It is a **non-authoritative validation fixture**, not authority (D-S3-3): `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`.
   - Other contexts are **refused** (for example `UNRESOLVED_PATH` or `MISSING_PACKAGE`). That is truthful: no package covers them yet.
2. **Put the line in the plan**, then say how the briefing's decisions, gaps and conflicts shape the plan.
3. **On a refusal:** write the refusal and its reason; do not invent the architecture for that scope.
4. **If you skip it:** `Engineering briefing: skipped — <reason>`.

**Running the reminder by hand** (what the hook would run):

```bash
echo '{"tool_name":"ExitPlanMode","tool_input":{"plan":"# Plan\n"}}' | \
  python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing-reminder \
    --observations engineering/verification/observations/briefing.jsonl --repo-root "$PWD" \
    --plan-glob 'docs/plans/*-plan.md'
```

**Quote the glob.** An unquoted `docs/plans/*-plan.md` is expanded by the shell. (In the dry run this produced an argument error; the command still exited 0, as designed, but checked nothing.)

## Testing
```bash
cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q -p no:cacheprovider
# 330 passed: 39 in tests/test_briefing_reminder.py (domain 15, application 7, hook via real subprocesses 15, 2 property/regression)
```
- **Mutation** (EKS-85 story): 10/10 killed against a 237-test control.
- **Dry run** (EKS-85 story): real briefings on the pilot, and the hook on five plan variants.

## Pitfalls
- **An `Edit` to a plan file is not checked**, because an Edit carries only a fragment. Only `ExitPlanMode` and a whole-file `Write` are checked.
- **A referenced refusal is reminded every time**, even when the plan already reports it. This is redundant, not wrong.
- **A recorded id proves only that a briefing was prepared in this repository's log.** It does not prove the briefing fits the plan's scope, or that anyone read it.
- **ExitPlanMode payload shape:** the plan text is read from `tool_input.plan`. If a Claude Code version carries it elsewhere, the hook stays **silent** and never blocks. Recorded as residual R-85a.

## Administrator instructions
These take effect **only after the Principal approves the proposals below**.

- **Enable:**
  1. Add the PreToolUse entry (proposal B) to `.claude/settings.json`.
  2. Add the instruction (proposal A) to `.claude/CLAUDE.md`.
  3. Commit both together.
- **Disable for a session or shell:** `export EKS_BRIEFING_HOOK=off`. The hook then prints nothing and exits 0.
- **Disable permanently / roll back:** remove the PreToolUse entry, and revert the instruction commit.
- **Failure signals:**
  - The hook never blocks. If Python is missing, the `|| true` keeps it non-blocking.
  - No reminder ever appearing for plans without the line means the hook is not registered, is switched off, or the payload shape changed (R-85a).
- **Log:** `engineering/verification/observations/briefing.jsonl` is written by `npm run eks:briefing` only (guide 02).

## PROPOSAL A — `.claude/CLAUDE.md` text (NOT ACTIVE; awaiting Principal approval, D-S3-5)
To be inserted in the EP-01 section, directly after "Risk tier before planning (EKS-77 …)":

> **Engineering Briefing before planning (EKS-85; L1 instruction, not enforcement).** When you plan a product change, after naming the files you intend to change:
> 1. Obtain a briefing for that scope: `npm run eks:briefing -- --package <knowledge package> --path <path> [--path …] --task "<task>"` (or `--context` / `--ref`). The only package today is the **non-authoritative** Membership pilot (`docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`). Other scopes are refused; that is expected.
> 2. Record it in the plan on its own line, `Engineering briefing: <briefing_id> (<outcome>; scope: <arguments used>)`, and state how its decisions, gaps and conflicts shape the plan. An item's authority is what its source states; *critical* is not authority. Read the source of every critical item you rely on.
> 3. On a refusal, report it with its reason and **do not invent architectural answers** for that scope; ask, or consult the governing record.
> 4. If you do not obtain one, write `Engineering briefing: skipped — <reason>`.
>
> A recorded briefing shows that it was prepared, not that it was read. How-to: `developer_guide/eks_briefing/04_agent_integration.md`.

## PROPOSAL B — `.claude/settings.json` hook registration (NOT ACTIVE; same approval gate)
Add to `hooks.PreToolUse`:
```json
{
  "matcher": "ExitPlanMode|Write",
  "hooks": [{
    "type": "command",
    "command": "python3 \"$CLAUDE_PROJECT_DIR\"/scripts/knowledgeos/governance/engineering_path/eks_path.py briefing-reminder --observations \"$CLAUDE_PROJECT_DIR\"/engineering/verification/observations/briefing.jsonl --repo-root \"$CLAUDE_PROJECT_DIR\" --plan-glob 'docs/plans/*-plan.md' || true"
  }]
}
```

## Traceability
- **Story:** EKS-85 (S3.4).
- **Commission:** "Principal DDD Architect Commission — AUTHORISE EKS-85" (2026-11-28); EKS-84 waived for sequencing.
- **Decisions:** DEC-1 §10 (L1); D-S3-3 (pilot non-authoritative); D-S3-5 (CLAUDE.md gate).
- **Commits:** RED `c816ed2f0`; GREEN, see the EKS-85 story.
