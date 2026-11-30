# 04 — Agent integration at L1: the briefing in the plan, and the plan-time reminder (EKS-85, S3.4)

> **Status: ACTIVE AT L1 (2026-11-27).** The Principal approved PROPOSAL A′ (the independent review's text, which fixes NF85-1) and PROPOSAL B, with `.claude/plans/*.md` coverage (activation commission, choice (b)). Both are now in `.claude/CLAUDE.md` and `.claude/settings.json`.
> - **Live-verified route:** plan mode saves the plan with **`Write` → `.claude/plans/<generated>.md`**. A real hook received it, and the reminder reached the model without blocking (Claude Code 2.1.332; two disposable sessions; EKS-85 story, "Stage 1").
> - **Not live-verified:** `ExitPlanMode` (it does not exist in non-interactive sessions). It stays registered as **best effort**: silent if its payload differs, and never blocking (R-85a).
> - **Still L1:** an instruction plus a reminder, not enforcement. Nothing observes whether a briefing was read or applied.
> - **The evidence, by kind** (*corrected by EKS-97, AF-4*). Each kind proves only its own row:
>
> | Evidence | What it shows |
> |---|---|
> | Disposable live sessions (scratch directory, Stage 1) | Plan mode's `Write` to `.claude/plans/*.md` reaches a hook of this exact command; the reminder reaches the model; nothing is blocked |
> | Command-level tests (the activated command extracted from `settings.json` and run with `bash -c`) | Reminders and silences as designed; always exit 0; the log is never written |
> | Unit, subprocess and mutation tests; architecture guards | Parser, rules and adapter behaviour; hexagonal layering |
> | **The registered hook inside a live session of this repository** | **It has not been executed in a live session as part of the verification.** The command-level tests run the identical command outside Claude Code |
> | `ExitPlanMode` payload | Unverified (see above) |
>
> **Accepted by the Principal (2026-11-27)** with this qualification: acceptance is not a claim of complete operational validation.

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
plan saved (Write `.claude/plans/*.md`: live-verified route · Write `docs/plans/*-plan.md` · ExitPlanMode: best effort)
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
These steps explain the **active** instruction in `.claude/CLAUDE.md` ("Engineering Briefing before planning (EKS-85 …)"). **That instruction is authoritative**; if this guide ever differs from it, the instruction wins (*aligned by EKS-97, AF-1*). Every plan carries one plain-text line `Engineering briefing: …` on its own line (not in a heading or numbered list).

1. **For a product change, obtain a briefing for the production-code paths of one bounded context** among the files your plan names:
   ```bash
   npm run eks:briefing -- --package <knowledge package file> --path <app path> [--path …] --task "<task>" --format markdown
   # or: --context <bounded-context key> instead of --path
   ```
   - **Only paths under that context's `code_path`** (in `docs/knowledge/schema/bounded-contexts.yaml`). **Leave tests, docs and scripts out:** they lie under no context and are refused (`UNRESOLVED_PATH`). Never use them to pick a context.
   - **One context per briefing.** Paths of several contexts are refused (`CONFLICTING_SCOPE`); brief each context separately, or use `--context <key>`.
   - **`--package` is required:** there is no default. Without it, even Membership is refused (`MISSING_PACKAGE`).
   - **Today the only package is the Membership pilot,** a **non-authoritative validation fixture**, not authority (D-S3-3): `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`. Other contexts are refused (`MISSING_PACKAGE`); that is expected and truthful.
2. **Record it in the plan:** `Engineering briefing: <briefing_id> (<outcome>; scope: <arguments used>)`. Then state how its decisions, gaps and conflicts shape the plan.
   - An item's authority is what its source states; *critical* is not authority.
   - **Read the governing source of every critical item you rely on.** An extract is a selection, not the whole decision.
   - **Show the human what EKS supplied (EKS-117).** The Markdown briefing, and a refusal, ends with an **EKS contribution record**:
     - identity (briefing id and repository commit);
     - delivery status (briefing, or refusal and its reason);
     - scope;
     - what was supplied (critical ids, by-reference ids, the count of verification references);
     - sources and authority (the package's own status, verbatim, and the existing notice);
     - limitations (conflict and gap counts);
     - a boundary sentence.

     **A refusal's record** shows the refusal reason, "nothing was supplied", the number of candidate contexts named and the package files. It makes **no** claim about whether the scope was resolved: several refusals, such as `MISSING_PACKAGE`, come after resolution.

     **Copy that record unedited into the plan and into the handover report**, and report any EKS hook reminder you received.

     **Known limitations** (plan §5a):
     - a briefing obtained outside a plan has only the handover as its destination;
     - for hook reminders the id, outcome and authority are not required.

     The instruction is **active**. Its **use** by agents and its **effectiveness** are not yet evidenced. The record is built only from fields the result already holds. It never contains the task text. It records what EKS **prepared and printed**, not that anything was read, followed or effective (the measurement boundary; `agent_use` stays "not observed").
3. **Exit 1 is a refusal:** record its id, report the reason, and **do not invent architectural answers** for that scope; ask, or consult the governing record. **Exit 2 or 3 is an error, not a briefing:** record a skip that names the error.
4. **Otherwise** (no briefing obtained, or not a product change): `Engineering briefing: skipped — <reason>`.

**Production code outside every context's `code_path`** (*EKS-97, AF-3*):
- **What is refused today:**
  - `app/Http/…` (e.g. `app/Http/Controllers/Membership`);
  - `app/Models/…` (e.g. `app/Models/Member.php`);
  - `resources/js`, `routes` and `database`;
  - folders that have no entry in the product's context map. The product supplies and maintains that map, and its own context-map completeness check keeps the map consistent with its code structure. EKS only consumes the map (`--schema`) and does not list the product's contexts.
- **These refusals are intentional:** the scope cannot be resolved safely, so the briefing fails closed.
- **What to do:** never invent a context (or a tier) to make the briefing succeed. Either:
  - **narrow** the briefing to the paths that do lie under one context's `code_path`, and say in the plan which named files it does not cover;
  - **use `--context <key>`** when the governing record (not your guess) assigns the work to that context;
  - **or record the refusal** and ask for the governing decision.
- **This guide changes no mapping.** Widening `code_path`, adding contexts or changing the classifier is a schema or PKS decision, not authorised here.

**Running the reminder by hand** (what the hook would run):

```bash
echo '{"tool_name":"ExitPlanMode","tool_input":{"plan":"# Plan\n"}}' | \
  python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing-reminder \
    --observations engineering/verification/observations/briefing.jsonl --repo-root "$PWD" \
    --plan-glob 'docs/plans/*-plan.md' --plan-glob '.claude/plans/*.md'
```

**Quote the glob.** An unquoted `docs/plans/*-plan.md` is expanded by the shell. (In the dry run this produced an argument error; the command still exited 0, as designed, but checked nothing.)

## Testing
```bash
cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q -p no:cacheprovider
# 334 passed: 43 in tests/test_briefing_reminder.py (domain 15, application 7, hook via real subprocesses 15,
#   2 property/regression, 4 guide-04 doc guards from EKS-97 — these check wording, not behaviour)
```
- **Mutation** (EKS-85 story): 10/10 killed against a 237-test control.
- **Dry run** (EKS-85 story): real briefings on the pilot, and the hook on five plan variants.

## Pitfalls
- **An `Edit` to a plan file is not checked**, because an Edit carries only a fragment. Only `ExitPlanMode` and a whole-file `Write` are checked.
- **A referenced refusal is reminded every time**, even when the plan already reports it. This is redundant, not wrong.
- **A recorded id proves only that a briefing was prepared in this repository's log.** It does not prove the briefing fits the plan's scope, or that anyone read it.
- **ExitPlanMode payload shape (unverified live):** the plan text is read from `tool_input.plan`. If a Claude Code version carries it elsewhere, the hook stays **silent** and never blocks (R-85a). The live-verified route is `Write` to `.claude/plans/*.md`.
- **The check is easy to satisfy** (review NF85-5):
  - any recorded id silences it, whatever the plan's scope;
  - ids are visible to anyone with the log;
  - anyone can append a "prepared" line;
  - any skip reason is accepted.

  It catches a forgotten line or an invented id, nothing more. EKS-96 (precision fixes) is **deferred**.
- **Markdown forms:** the line must be plain text on its own line. Numbered-list, heading, quote and table forms are not recognised (R-85g).
- **The hook fires on every `Write`.** It starts Python once, about 90 ms, and stays silent unless the path matches a plan glob.

## Administrator instructions (active since 2026-11-27)
- **What is registered:**
  - In `.claude/settings.json` → `hooks.PreToolUse`, one entry with matcher `ExitPlanMode|Write`:
    ```
    python3 "$CLAUDE_PROJECT_DIR"/scripts/knowledgeos/governance/engineering_path/eks_path.py briefing-reminder \
      --observations "$CLAUDE_PROJECT_DIR"/engineering/verification/observations/briefing.jsonl \
      --repo-root "$CLAUDE_PROJECT_DIR" --plan-glob 'docs/plans/*-plan.md' --plan-glob '.claude/plans/*.md' || true
    ```
  - The existing hooks are unchanged.
  - The instruction is in `.claude/CLAUDE.md`, EP-01 section, directly after the EKS-77 risk-tier paragraph.
- **Disable for a session or shell:** `export EKS_BRIEFING_HOOK=off`. The hook prints nothing and exits 0.
- **Disable permanently / roll back: by hand, never by a blanket revert** (*corrected by EKS-97, AF-2*). Git treats an **ignored** file as expendable. A `git revert` of the activation commit `a589db3f8`, or a checkout of any commit from `70767cec1` to `a589db3f8^` (the commits that still tracked the log), **silently overwrites or deletes the local `briefing.jsonl`**. A merge from a branch that still tracks it does the same. So:
  1. **Back up the local log first:**
     ```bash
     cp -p engineering/verification/observations/briefing.jsonl \
           "$HOME/eks-briefing-log-backup-$(date +%Y%m%d-%H%M).jsonl"
     ```
  2. **Remove the two bindings deliberately, by editing:**
     - in `.claude/settings.json`, the PreToolUse entry whose command runs `briefing-reminder` (leave every other hook as it is), then check the JSON (`python3 -c "import json; json.load(open('.claude/settings.json'))"`);
     - in `.claude/CLAUDE.md`, the paragraph "Engineering Briefing before planning (EKS-85 …)".
  3. **Commit** that change with its own message, and **check** that the local log is still there (`wc -l` against the backup).
  4. **If a `git revert` or such a checkout is unavoidable,** take the backup first, then afterwards copy it back over whatever git left.
  - **Do not delete, truncate or rewrite the log.** Do not widen the `.gitignore` rule.
  - **Two kinds of evidence.** The **historical** dry-run records (2) are committed in history (`70767cec1`) and survive anything. The **local operational** records (everything appended since, on this machine and in this worktree) exist **only** in the local file and its backups.
- **To switch it off without a rollback:** `export EKS_BRIEFING_HOOK=off` (per shell or session). Nothing is lost.
- **Failure signals:**
  - The hook never blocks: it always exits 0, and if Python or the project directory is missing, `|| true` keeps it 0.
  - No reminder ever appearing for a plan without the line means one of:
    - the hook is not registered;
    - it is switched off;
    - the plan file lies outside the globs;
    - the payload shape changed.
- **Observation log:**
  - `engineering/verification/observations/briefing.jsonl` is **local operational evidence, ignored by git** (Principal decision C; `.gitignore`).
  - It was untracked with `git rm --cached` on 2026-11-27. The two dry-run records remain in history (commit `70767cec1`) and in the local file.
  - It is written only by `npm run eks:briefing` (guide 02); the hook only reads it.
  - **Each clone or worktree has its own log.** A briefing obtained in another worktree is unknown to this one, so the hook would report its id as unknown (R-85f).
- **Packages:** the only package is the **non-authoritative** Membership pilot. Other contexts are refused (`MISSING_PACKAGE`) until real packages exist (Q1; R-85e).

## ACTIVE TEXT A′ — `.claude/CLAUDE.md` (approved 2026-11-27)
The exact text is in `.claude/CLAUDE.md` ("Engineering Briefing before planning (EKS-85 …)"). It was reproduced from the independent review (`docs/eks/architecture/brainstorming/20261128-0800-eks-85-independent-review.md`) with the date filled in. **Amended 2026-11-30 by EKS-117:** item 2 gained one sentence (copy the EKS contribution record into the plan and handover; report hook reminders), under a Principal methodology-freeze exception. **The superseded PROPOSAL A was not activated** (NF85-1: it produced refusals for real Membership work).

## Traceability
- **Story:** EKS-85 (S3.4); amended by EKS-117 (contribution record; plan `docs/plans/20261130-2300-eks-117-eks-contribution-record-plan.md`).
- **Commissions:** "Principal DDD Architect Commission — AUTHORISE EKS-85" (EKS-84 waived for sequencing); "EKS-85 Activation" (Stage 1); "EKS-85 Stage 2 Activation" (choice (b)), 2026-11-27.
- **Decisions:** DEC-1 §10 (L1); D-S3-3 (pilot non-authoritative); D-S3-5 (CLAUDE.md gate).
- **Commits:** RED `c816ed2f0`; GREEN `70767cec1`; Stage 1 evidence `4c0cf48ba`; activation, see the EKS-85 story.
