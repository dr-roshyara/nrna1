# EKS-85 — Independent Review

- **Reviewer:** a fresh-context subagent, read-only. It is the same model family as the author, not a human reviewer.
- **Range:** `c816ed2f0` (RED), `70767cec1` (GREEN), `4d15c71c1` (records).
- **Probes:** under `/tmp/eks85-review/`. The repository's briefing log was used read-only; its sha256 was unchanged at the end.
- **Verdict:** **ACCEPT WITH CHANGES.** The code slice is accepted as "built and tested, not active". **NF85-1 is MAJOR, and it concerns PROPOSAL A** (the `.claude/CLAUDE.md` text, which is not in force).
- **Commission §9 stop rule:** **stopped and reported.** No corrective slice was started. The proposal text was **not** revised by the author; the reviewer's recommended text is reproduced below for the Principal to decide on.

## Findings

| ID | Severity | Finding | Disposition |
|---|---|---|---|
| **NF85-1** | **MAJOR** (PROPOSAL A) | Step 1 says to brief "that scope" after naming the files to change. EKS-77 plans also name tests and docs, and those paths lie under no context. **Reproduced by the author:** `--path app/Contexts/Membership/Domain --path tests/Feature/Membership` gives exit 1, `UNRESOLVED_PATH` ("path 'tests/Feature/Membership' lies under no context's code_path"). Two contexts give `CONFLICTING_SCOPE`. Followed as written, the instruction produces refusals for **real** Membership work. | **Principal decision:** adopt the reviewer's text (below), amend it, or keep PROPOSAL A. Activation waits |
| NF85-2 | MINOR (PROPOSAL A) | Missing CLI facts: `--package` has no default (without it, Membership gives `MISSING_PACKAGE`); exit 1 means a refusal with an id, while exit 2 or 3 means no briefing (record a skip); `--format markdown` is ~21 KB, against ~65 KB for JSON. | Included in the reviewer's text |
| NF85-3 | MINOR (hook wording) | The `UNKNOWN_ID` message, "not produced by the briefing command here", also appears when the log is missing or unreadable, or lives in another worktree. That over-claims. | Recorded risk R-85f → EKS-96, NOT authorised |
| NF85-4 | MINOR (parser) | `1. Engineering briefing: …`, `## …`, `> …` and table cells are not recognised; they read as "names no Engineering Briefing". | Recorded risk R-85g → EKS-96. The reviewer's text asks for a plain line |
| NF85-5 | MINOR (honesty) | The hook is trivially satisfiable. Any recorded id silences it, whatever the scope; the log is committed, so ids are public; anyone can append a "prepared" line; `skipped - x` is silent; a skip that mentions a known id counts as REFERENCED. R-85d disclosed the scope part only. | Recorded risk R-85d widened. Disclosure → EKS-96 |
| NF85-6 | MINOR (PROPOSAL B) | This repository's plan-mode files live in `.claude/plans/` (`plansDirectory`) under random names. PROPOSAL B globs only `docs/plans/*-plan.md`, so plan-mode coverage relies entirely on `ExitPlanMode.tool_input.plan` (R-85a, **unverified live**). Also, fnmatch's `*` crosses `/`. | **Principal decision** before activation: verify R-85a in a disposable live session; decide whether `.claude/plans/*.md` is in scope |
| NF85-7 | MINOR | The hook fires on every ExitPlanMode, while PROPOSAL A covers only product changes. Governance and docs plans would get a visible reminder each time. | Included in the reviewer's text: every plan carries the line; non-product plans write a skip |
| NF85-8 | MINOR (operational) | Every `npm run eks:briefing` appends to the **tracked** `briefing.jsonl`. That leaves a dirty tree, which conflicts with "working tree clean" and "one story, one commit", and it invites append conflicts across branches and worktrees. | **Principal decision** before activation: commit the log with each story, or ignore it in git |
| NF85-9 | MINOR (governance) | The methodology is frozen. EKS-77's CLAUDE.md insertion carried an explicit "Principal exception to the methodology freeze"; PROPOSAL A should carry the same. | Included in the reviewer's text |
| NF85-10 | NIT | The argv guard matches only `argv[0] == "briefing-reminder"`, so `--bogus briefing-reminder` exits 2 (not reachable with PROPOSAL B). `--help` prints to stdout with exit 0. | Recorded |
| NF85-11 | NIT (records) | The records date this work 2026-11-28, but the commits and observations are 2026-11-27 (+0100 / Z). **Author's note:** the session's date is 2026-11-27. The "2026-11-28" dating goes back further in this series (the 2026-11-28 session log and stories EKS-88 … EKS-95). | Recorded as an observation. History is not rewritten; later records use the actual date |

## Verified correct (by the reviewer)
- **Tests:** 330 passed with exit 0; architecture guards 11; 39 reminder tests.
- **RED first:** at `c816ed2f0`, 37 xfail, all on `ModuleNotFoundError` or a missing subcommand (exit 2).
- **Mutants M3 and M6:** reproduced with the story's kill counts. Extra mutants (a `permissionDecision: deny`; a re-raised log `OSError`) were also killed.
- **The hook exits 0 with no traceback for:**
  - `/dev/null` or closed stdin, binary input, 200k-deep JSON, a 60 MB plan (0.55 s), a 10 MB regex-stress input;
  - a missing log, a log that is a directory, a binary log;
  - no arguments, an unknown flag, `--help`, closed stdout, `EKS_BRIEFING_HOOK=OFF`.

  It never emits a permission decision, and the log stays unchanged.
- **PROPOSAL B works as written:** the quoting is right and `|| true` holds. It adds about 90 ms per Write and stays silent for non-plan files.
- **Parser:** upper-case ids are accepted; ids inside longer hex strings are not taken; CRLF works; prose mentions are ignored.
- **Layering and scope:**
  - the layering is pure and product-independent;
  - no existing domain or application file, nor the classifier, `pks/` or the pilot, was touched;
  - `.claude/CLAUDE.md` and `.claude/settings.json` are unchanged;
  - EKS-84 is not implemented.
- **Dry-run records:** truthful (16 critical items, 6 gaps, 1 conflict; `UNRESOLVED_PATH` reproduced). They contain no personal data.
- **CLI behaviour checked against PROPOSAL A:**
  - Membership `--path`, `--context` and `--ref` give a briefing;
  - other contexts give `MISSING_PACKAGE`;
  - mixed contexts give `CONFLICTING_SCOPE`;
  - no scope gives `NOTHING_SUPPLIED`;
  - Membership without `--package` gives `MISSING_PACKAGE`.
- **The hook is a real check, not window dressing:** four conditions, each mutation-tested. **Its practical usefulness is not yet demonstrated:** it only matters once PROPOSAL A is active, and NF85-5 limits its assurance to a forgotten line or an invented id.
- **Gating the registration behind R2 together with the CLAUDE.md text is sound.**

## The reviewer's recommended PROPOSAL A′ (for the Principal; NOT adopted, NOT in force)

> **Engineering Briefing before planning (EKS-85; L1 instruction, not enforcement; Principal exception to the methodology freeze, <date>).** Every plan carries one plain-text line `Engineering briefing: …` on its own line (not in a heading or numbered list).
> 1. For a product change, obtain a briefing for the **production-code paths of one bounded context** among the files you named (tests, docs and scripts lie under no context and are refused; several contexts are refused; brief each context separately, or use `--context <key>`): `npm run eks:briefing -- --package <knowledge package> --path <app path> [--path …] --task "<task>" --format markdown`. **`--package` is required (there is no default).** The only package today is the **non-authoritative** Membership pilot (`docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`); other contexts are refused (`MISSING_PACKAGE`) — expected.
> 2. Record `Engineering briefing: <briefing_id> (<outcome>; scope: <arguments used>)` and state how its decisions, gaps and conflicts shape the plan. An item's authority is what its source states; *critical* is not authority. Read the source of every critical item you rely on.
> 3. Exit 1 is a refusal: record its id, report the reason, and **do not invent architectural answers** for that scope; ask, or consult the governing record. Exit 2/3 is an error, not a briefing: record a skip with the error.
> 4. Otherwise (no briefing obtained, or not a product change): `Engineering briefing: skipped — <reason>`.
>
> A recorded briefing shows that it was prepared, not that it was read or applied. How-to: `developer_guide/eks_briefing/04_agent_integration.md`.

**Author's assessment:** I agree with A′. It fixes NF85-1, NF85-2, NF85-7 and NF85-9 without overclaiming.

## Residual risks
- **L1 cannot observe** reading or application of a briefing.
- **R-85a** (payload shape) is unverified live.
- **R-85e:** every context outside Membership is refused until real packages exist (Q1 and K-1 unresolved).
- **An unreadable log** (permissions) was not tested.
