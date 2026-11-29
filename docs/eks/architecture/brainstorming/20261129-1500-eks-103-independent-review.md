# EKS-103 diagnosis revision 2: independent review (verbatim)

- **Recorded by:** the author, verbatim from the reviewer's returned text. The reviewer was read-only.
- **Reviewer:** a fresh-context `kos-theory-reviewer` subagent; the same model family as the author; not human; no transcript access.
- **Subject:** `20261129-1300-eks-operational-architecture-diagnosis.md`, revision 2, commit `29b3f9c2a`.
- **Verdict:** **ACCEPT WITH CHANGES.** 10 MAJOR (OD-1 … OD-10), 6 MINOR, 2 NIT, no BLOCKER.
  - PD-1 is ready once the evidence is corrected.
  - PD-2 (Slice 0) is ready to decide, with a corrected risk statement.
  - **Slice 1 (§17–§19) is not ready for implementation.**
- **Author's spot-checks** (confirmed):
  - **OD-1:** `.claude/settings.json` `permissions.deny` lists `Bash(php artisan migrate:fresh*)`, `migrate:refresh*`, `db:wipe*` and `migrate --seed*`. The report's "unguarded" overstated the risk.
  - **OD-2:** `git worktree list` shows nrna1-gb4, nrna1-s3, nrna1-s5-g1 and a `.claude/worktrees` checkout. Each holds a test-presence stream of **58 rows** (unchanged since its creation); the main checkout holds 697. Test presence does not observe product commits made in worktrees.
- **The author's disagreements:** none.
- **Commission rule:** findings are reported, not enacted. A revision 3 needs the Principal's go.

---

I reviewed EKS-103 revision 2 (`29b3f9c2a`) without changing anything. My verdict is **ACCEPT WITH CHANGES**. The core diagnosis holds and one new finding makes it stronger. Delivery and task context are the gap, and the independent review gets no EKS input. Ten MAJOR findings need fixing first, and there is no BLOCKER.

# Independent review: EKS-103 revision 2 (`docs/eks/architecture/brainstorming/20261129-1300-eks-operational-architecture-diagnosis.md`, commit `29b3f9c2a`)

## Verdict and readiness for Gate 1
Most of the changes are text corrections. They need no new research, except OD-4, which needs the Principal's review recorded.
- **Ready for Gate 1:** PD-1 (accept the diagnosis), once the RC-8 evidence is corrected (OD-2, OD-3).
- **Ready to decide now:** PD-2 (Slice 0), but its framing is wrong. The document never mentions the `permissions.deny` list (OD-1), so "the database is unguarded" overstates the risk.
- **Not ready for implementation (Gate 2):** the Slice 1 design (§17–§19). Its motivating example would not have triggered the conflict signal at review time (OD-5). Its consumption measure becomes meaningless once Slice 3 makes citation mandatory (OD-6). Its citation extraction misses ranges and clause references (OD-7).

## Evidence verification

| Claim | Check | Result |
|---|---|---|
| `db-safety-check.sh` reads only `$1`, and settings pass `"$CLAUDE_TOOL_INPUT"` | Read the script (`COMMAND="$1"`) and `settings.json` at `29b3f9c2a` | **Confirmed** |
| Run with JSON on stdin and an empty argument, it lets `migrate:fresh` through | Ran both permitted commands | Empty argument plus stdin JSON exited **0**. Command as argument exited **2**. **Reproduced** |
| No other protection exists ("the database is unguarded", §1.7 and §21) | `settings.json` `permissions.deny` contains `php artisan migrate:fresh*`, `migrate:refresh*`, `db:wipe*` and `migrate --seed*` | **Contradicted / overstated** (OD-1) |
| The sibling hooks read the same variable | discipline, DDD, context-route, placement and project-knowledge scripts all read stdin first (`input="$(cat)"`) | db-safety is the only one that doesn't. This supports RC-7 and the document does not mention it |
| The placement guard exits 1 with output on stderr | Lines 78–85 and 120–131: stderr, `exit 1` | **Confirmed** |
| `claude-code-trigger.sh` prints plain stdout | `echo` / `printf` with no JSON | **Confirmed** |
| The Stop reminders use `systemMessage` | `session-log-reminder.sh:46`, `dev-guide-reminder.sh:81` | **Confirmed** |
| Session injection is about 983 KB | MEMORY 236,389 + CONTEXT 625,997 + CONTEXT-publicdigit 121,231 bytes = 983,617, plus the plan and session log | **Confirmed** (bytes, not characters) |
| Four `role-*` skills and three `kos-*` agents | Directory listing | **Confirmed** |
| 22 workflow records, all KOS, none after 2026-09-27; role counts 32/29/11/3 | `ls` count, latest date, role counts | **Confirmed exactly** |
| Observation streams | test-presence: 697 rows in the working tree, last 2026-11-29, but **58 in the committed copy** (the file has uncommitted changes). `briefing.jsonl`: 6 rows, **gitignored**. assessments/outcomes: 1 row each (2026-08-04). recommendations: 10. lcom4: 2 | Counts match. "Evidence pinned to HEAD" is not accurate (OD-10, OD-15) |
| AGENTS.md mentions only session-bootstrap | grep | **Confirmed** |
| No EKS job in CI; knowledge-lint runs only on certain paths | grep over the 8 workflow files | **Confirmed** |
| S-3 plan line 7 | Cites the real refusal `4a871d5c…` (UNRESOLVED_PATH) for a path that does not yet exist | The row is real. The words "probe" and "ritual" are interpretation, not something I could check (OD-14) |
| Decision record rows look like `\| D-n \|`; header says "PROPOSED … Not accepted, not ratified" | grep | **Confirmed.** 453 rows. Table layouts differ between sections ("Capacity / date" vs "Provenance") |
| The S-4 plan cites 28 distinct decision ids | Regex with a boundary | **28 confirmed** |
| §20 counts: discipline reminder 4, DDD reminder 3, context-route 0 | `.claude/runtime` flag files: discipline fired on 11-20/22/23/26, DDD on 11-20/23/26. The context-route flag for session `1956815c` dates from **2026-11-12**, before the analysed window | **Consistent, but the low counts are explained by the once-per-day design** (OD-3) |
| Worktrees exist | `git worktree list`: nrna1-s3, nrna1-gb4, nrna1-s5-g1 outside the project folder, plus one under `.claude/worktrees` | **Confirmed** |
| **New:** test presence covers product commits | Last 40 main-branch commits of any kind: **40/40** observed. Last 40 commits touching `app/` or `tests/`: **3/40**. All 37 missed commits are side-branch commits, and all 3 observed are main-line | **Contradicts "test presence works / is current"** and gives direct evidence for RC-8 (OD-2) |
| Hooks reference claims (10,000-character cap with 2,000-character preview; PostToolUse stdout and exit-1 stderr not reaching the model; `systemMessage` user-facing; `CLAUDE_TOOL_INPUT` undocumented) | Documentation only; not tested live | Item 1 is backed by the transcript observation in §20. Items 2–4 and `CLAUDE_TOOL_INPUT` are documentation-only but labelled [V] in §1 (OD-9). §14 discloses this, and the "very probably inert" wording for RC-7 is suitably cautious |

**Scope check.** Between `e8dd82b35` and `29b3f9c2a`, the two EKS-103 commits (`d9d247f2f`, `29b3f9c2a`) changed only the report, the EKS-103 story, the backlog index, `.claude/CONTEXT.md` and `.claude/sessions/2026-11-29.md`. Nothing changed in `.claude/settings.json`, `.claude/scripts/`, `CLAUDE.md`, `scripts/`, `app/`, `tests/` or `docs/eks/evaluation/`. The range also contains three other-process commits labelled "no story applies" (`5907c3996`, `ff4fc26ea`, `cf10fa953`), all in the manual-theory lane. I did not read them. The uncommitted working-tree changes (`session-write-guard.py` dated 11-28, a test file) predate this work and are not attributable to EKS-103.

## Assessment of §15–§21
- **§15 (lane comparison):** sound. The counts I checked are exact, and "neither lane is more mature" is a fair inference.
- **§16 (element classification):** mostly evidenced. Three problems:
  - "Decision evidence retrieval: missing and **demonstrated** to be necessary" overclaims (OD-8). The review caught S4-1 and S4-2 without EKS, and the existing alternative was never evaluated: a brief line naming the record and asking for verbatim rows via `grep`/`git show`.
  - "Delivery to the reviewer: missing" contradicts its own remedy (reuse the brief). It should read "exists (the brief), not connected".
  - Test presence should move out of "works" (OD-2).
- **§17 (Slice 1):** the "records, never decides" boundary holds for verbatim rows. However:
  - CONFLICT_SIGNAL is a named interpretation and would not have fired on its own motivating case (OD-5).
  - The id grammar and the "first cell" convention are PublicDigit conventions built into EKS (OD-13).
  - The review brief is a real channel. Passing only an artifact *path* still needs a read step; pasting the content is stronger.
  - The record path as an input does preserve product independence.
- **§18 (observation model):** delivery ≠ consumption is handled honestly. But:
  - the classes overlap and have no precedence order (OD-12);
  - O-5 has no defined check;
  - O-1/O-2/O-3/O-6 depend on run rows that today's streams keep gitignored or uncommitted (OD-10);
  - citation as a proxy collapses under Slice 3 (OD-6).
- **§19 (tests):** five failure distinctions are covered: missing, unavailable, ambiguous, conflicting, successful. Missing are ranges, clause references, code spans vs prefix collisions, multiple decision namespaces, stale commit or worktree branch, and heterogeneous table layouts (OD-7). The Principal's "ten failure cases" are not in the repository, so I could not check coverage against them (OD-4).
- **§20 (transcripts):** plausible and internally consistent with the flag files. Limitations are stated. Denominators are mixed: 30 reviewers, 47 briefs, 55 files (OD-17). It contradicts the header and §14 "no transcripts" (OD-4).
- **§21 (disagreement on Slice 0):** well-founded and correctly kept out of EKS-103's implementation scope (a separate Principal decision). Its urgency premise overlooks the deny list (OD-1).

## Findings register

**OD-1 · MAJOR · Evidence / safety framing.**
- The claim: §1.7, §21 and PD-2 say the database is "unguarded" and that the only interim protection is behavioural.
- The evidence: `settings.json` `permissions.deny` blocks `php artisan migrate:fresh*`, `migrate:refresh*`, `db:wipe*` and `migrate --seed*`.
- The real residual gap:
  - `db:seed` (in the hook's patterns, not in the deny list);
  - env-prefixed, wrapped or sail forms;
  - compound commands (how the deny list matches them is unverified);
  - non-Claude runtimes.
- The fix: restate RC-7 as "hook layer inert; permission layer partial". Slice 0 stays justified.

**OD-2 · MAJOR · Contradicted claim, and the strongest RC-8 evidence.**
- Test presence observed only 3 of the last 40 product-code commits. All 37 misses were side-branch commits, while 40/40 recent main-branch commits were observed.
- The worktree copies of the stream are unchanged at 58 rows.
- The "691 entries, current" figure is fed mainly by docs and KnowledgeOS commits.
- RC-8 therefore reaches **git-level** capabilities (test presence; `observe.php` post-commit), not only edit-time hooks. That part can be labelled [V]; the worktree cause is a strong inference.

**OD-3 · MAJOR · Wrong denominator.**
- "10 deliveries vs 1,757 writes" compares rate-limited reminders with total writes. The discipline and DDD reminders fire at most once per calendar day, shared across *all* sessions. Context-route fires once per session, and `1956815c`'s flag is from 11-12, so its 0 is by design.
- The fair measure is days fired vs days with eligible writes.
- The mechanism can be shown from code. The scripts `cd` to the main checkout and strip `getcwd()`, so absolute worktree paths never match `^app/` (the same applies to `claude-code-trigger.sh`). Upgrade the mechanism to [V]; keep the magnitude [I].

**OD-4 · MAJOR · Traceability / authority.**
- Header line 16 says "No session transcripts (not granted)". §14 says "No transcripts". PD-8 still asks for transcript access. Yet §20 analyses 16 transcripts.
- The Principal's review of the plan, the transcript grant and the "ten failure cases" are not in the repository. The commissioning commit `e8dd82b35` says transcripts were not granted.
- The fix: record or cite the Principal's review; fix the header, §14 and PD-8.

**OD-5 · MAJOR · Slice 1 design.**
- D-440, the only row linking D-439 T-4 to D-388, was committed at `6c8ed76ea` (2026-11-28 06:54). That is after the S-4 review (`43c35a7dc`, 2026-11-27 23:29).
- D-440's wording is "refine". That word is not in §17 step 4's list (amend, supersede, replace, withdraw, revoke, defer), yet the T-4 and T-5 fixtures use "refines".
- So neither LATER_REFERENCES nor CONFLICT_SIGNAL would have fired before the review. For the motivating case, the value comes from RESOLVED verbatim rows.
- The fix: rename CONFLICT_SIGNAL to something non-evaluative (for example, "co-cited with an amendment link"), keep it [H] or drop it from the minimal version, and reconcile the word list with the tests.

**OD-6 · MAJOR · Measurement validity.**
- Slice 3 makes citing the evidence id mandatory. Once it is required, citation measures compliance, not consumption, so O-7 and "success" are met trivially.
- §20's "classifier consumed" is the same artefact: CLAUDE.md mandates the tier line.
- The fix: use a stronger proxy, such as row-level `file:line` citations used in findings. Declare id citation to be a compliance measure.

**OD-7 · MAJOR · Extraction gaps and missing tests.**
- 48 range citations of the form "D-383 … D-414" appear in recent plans.
- Clause citations appear: "D-216 (1)", "D-439 T-4".
- T-12 mixes up code spans with prefix collisions (`PD-1`, `TDD-3`). Real ids inside backticks must still be extracted.
- Missing tests:
  - other decision namespaces (`D-S3-4`; other records' `D-n` resolving to a false RESOLVED when only one record is designated);
  - stale commit / worktree: the plan is on the main branch while the code is on a worktree branch, so "HEAD by default" is ambiguous;
  - heterogeneous table layouts.

**OD-8 · MAJOR · Overclaim.** "Demonstrated necessary" (§16) and the benefit "less discovery effort" have no baseline. The reuse-first alternative (brief template plus existing tools) was not compared. State necessity as a hypothesis and argue for the command on determinism, a run record and provenance.

**OD-9 · MAJOR · Labelling.** §1 items 2–4 (and RC-1) are labelled [V] but rest on vendor documentation, while the Principal asked for evidence rather than documentation. Add a "documented" label, or downgrade them. Make a harmless live channel probe the first RED step of Slice 2.

**OD-10 · MAJOR · Observation reproducibility.** `briefing.jsonl` is gitignored and test-presence is uncommitted and per-checkout. §18's run-row classes cannot be "counted from the repository" across worktrees. Slice 1 must decide where its stream lives and whether it is committed.

**OD-11 · MINOR · Root-cause structure.**
- RC-1, RC-7 and RC-8 share one root: hook and git adapters were never tested against the runtime's real input, output and working-directory behaviour.
- "Never checked" overstates it. The exit-2 semantics were fixed on 2026-07-12, and the sibling hooks read stdin.
- §2 omits `project-knowledge-guard.sh` (exit 2, which reaches the model) and the `session-id-log` hooks.

**OD-12 · MINOR.** The §18 classes are not mutually exclusive (O-1/O-6, O-2/O-3) and have no precedence order. O-5's "check" is not defined.

**OD-13 · MINOR.** In the §17 outcomes, RESOLVED and LATER_REFERENCES can both apply to the same id, and CONFLICT_SIGNAL describes a pair of ids, not one. The `D-<n>[a-z]?` grammar and the first-cell rule are product conventions; they should be inputs supplied by the product side, otherwise T-11 passes without testing anything.

**OD-14 · MINOR.** §5 calls the S-3 plan line a "ritual" under a [V] heading. The cited refusal is genuine, and the plan explains how it shaped the plan. This is [I].

**OD-15 · MINOR · Staleness.**
- The EKS-103 story status still says RC-1…RC-7.
- The header's evidence commit `e8dd82b35` is stale for revision 2.
- The "691" figure comes from the uncommitted working tree.

**OD-16 · MINOR · Slice 0 design.**
- "Fail closed if unparsable" would block every Bash command whenever parsing fails. Fail closed only when the raw input matches a dangerous pattern.
- Matching the whole command string will block harmless commands such as commit messages, `echo` or heredocs that mention migrate:fresh. This also gives a safe live test: `echo "php artisan migrate:fresh"` must be blocked, without touching any database.

**OD-17 · NIT.** §20/§3 mix units (30 reviewers, 47 briefs, 55 review files) without explanation. The evidence id omits the tool version.

**OD-18 · NIT (outside scope).** Other-process "access record" commits to the manual-theory lane landed seconds before each EKS-103 commit. This is not an EKS-103 defect.

## Recommended Principal decisions
1. **PD-1:** accept the diagnosis after the corrections in OD-2, OD-3, OD-9 and OD-11. RC-8's git-level part can be stated as verified, and the test-presence "works" claim withdrawn.
2. **PD-2:** decide Slice 0 now as a separate, non-EKS safety fix, with the corrected risk statement (OD-1) and the OD-16 design notes. Consider adding `db:seed` to the deny list as a separate binding change.
3. **PD-3:** commission Slice 1 only after a revision 3 of §17–§19 that addresses OD-5, OD-6, OD-7, OD-10, OD-12 and OD-13. Decide whether CONFLICT_SIGNAL stays in scope.
4. Record the Principal's plan review, the transcript grant and the ten failure cases in the repository (OD-4).
5. Treat worktree-bound capability (RC-8) as a first-class finding for any further EKS work. Test presence, the LCOM4 post-commit run and the edit-time hooks all miss product work today.

## Independence declaration
- I am Claude, the same model family as the author, not a human, and not independent in lineage.
- I stayed read-only: no repository writes, no state-changing git commands, and I did not use /tmp/eks103-review/.
- **Commands run:** `git log`, `show`, `diff --stat`, `status`, `worktree list`, `rev-list`, `check-ignore`; `cat`, `sed`, `grep`, `wc`, `ls` on settings, scripts, plans, the decision record, AGENTS.md, workflows and observation streams; one small read-only `python3` parse of `briefing.jsonl`; line counts of test-presence in the three sibling worktrees; and the two permitted `db-safety-check.sh` runs.
- **Not read:** session transcripts; `.env*`, keys, credentials and `storage/`; `settings.local.json`; the manual-theory lane, including the interleaved commits' content; KnowledgeOS sealed, hold-out and quarantine folders; the role mandates in the excluded lane.
- **Not verified:** the "55 review files" count; EKS-76's "2 invocations in 39 sessions"; the 144 grants; the "19 plan mentions" of doc-placement; any live hook behaviour.
