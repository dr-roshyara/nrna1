# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 3.0**, 2026-12-14.
  - **Planning only** (D-598 (2), D-599 (2), D-602 (2), D-603 (6)).
  - **No script, hook, CI or workflow change; no new commit permission.**
- **Follows protocol Revision 3:**
  - `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev3.md`;
  - sha256 `a4925189…aeee`, verified;
  - committed in `573d35810`;
  - DRAFT, **not in force**.
- **Routing:** the plan returns to the Principal. PD-Architect then confirms Revision 3 and both Session A plans (protocol §5).
- **Supersedes:**
  - Rev 2.1 (`c36cbf0fa`), Rev 2.0 (`b631d30c6`) and Rev 1.0 (`bcdb10bab`), all kept in git history;
  - Rev 3.0 is rewritten as one clean document, because the protocol's model changed in substance (§20 lists the changes).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-455, with criteria AC-1 … AC-10 (the story's) and AC-11 … AC-24 (proposed here, §14).
- **Separate:** PBDIGIT-456 (plan `aa1a7d7e8`), a dependency only (§16).
- **Base commit:** `573d35810` (`election-flow-updated`).
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

---

## 1 · Objective and limits

The records stay true without hand edits (D-598 (4)):
- story status, slice and blocker lines follow **recorded events**: decision effects, start records and merges;
- the delivery path and `TODO.md` are **regenerated views**;
- every inconsistency is **visible**.

**Automation maintains the truth of the records. It never decides what the project should do (D-600).**

**Settled, and planned to as rules (D-603):**

| Topic | Rule |
|---|---|
| **(1) Ownership** | PD-Implementation-Engineer implements and maintains the records scripts; PDGE holds the records rules; the Principal approves changes to shared hooks and configuration; the harness maintainer is to be confirmed |
| **(2) Applying** | session-end hooks check only, in every session; the apply step EV-11 is run deliberately by the records role (today PDGE); automatic application needs R-4 first |
| **(3) DONE** | means the whole work item |
| **(4) Evidence-backed blockers** | a standing rule |
| **D-604** | `AUTHORISED (plan)` is canonical |

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-598, D-599, D-602, D-603 (planning) |
| Q3 · Dependency it satisfies | trustworthy status on the ordered path and `TODO.md` |
| Q4 · Evidence of completion | the confirmed criteria as tests (RED first), the review by tier, the Principal's acceptance |

## 2 · What exists (assessment; verified)

| # | Component | Fact | Verdict |
|---|---|---|---|
| A-1 | `.claude/scripts/lib/publicdigit-backlog.php` | the one classifier; first status line → open / done / other; 301 stories: open 225, done 74, other 2 | **extend** (ES-005.4) |
| A-2 | `publicdigit-todo-sync.{sh,php}`, Stop hook | builds `TODO.md` from the roadmap and backlog; failures visible; **writes a tracked file from every session** | extend; becomes check-only in hooks |
| A-3 | `development-status-sync.{sh,php}`, Stop hook | rewrites `AUTO-STATUS` only; **the wrapper swallows failures** (`2>/dev/null \|\| true`) | repair (D-303 (1)); check-only in hooks |
| A-4 | `.husky/pre-commit` | lint-staged, `\|\| true`, `exit 0`: never fails | add a read-only check that swallows nothing |
| A-5 | `.husky/post-commit` | writes a tracked file after every commit | **PBDIGIT-456**, not here |
| A-6 | Stop hooks | four, run in **every** lane | the isolation hazard of writes; hence check-only (D-603 (2)) |
| A-7 | the register | prose rows; effect lines exist only from D-598 onward (e.g. D-601, D-604) | grammar §6 |
| A-8 | the backlog | **duplicate ids** PBDIGIT-355 and PBDIGIT-69; only 2 stories carry `Q1` | refuse ambiguous effects (Q-455-9) |
| A-9 | working trees | the main tree is shared by several sessions; 20 worktrees; **work happens on branches**, the records on `election-flow-updated` | shapes the start record (§5) |
| A-10 | tests | hermetic temporary git repositories (`tests/Unit/Tooling/*SyncTest.php`) | house style |
| A-11 | the scripts and the product | **they import no `app/` code, framework or database** (PD-Architect B-3, `0a36f7e0e`) | pinned by a fitness test (AC-19) |

## 3 · Conformance with D-600

| Automation may | Where | Automation may not | Prevented by | Negative tests |
|---|---|---|---|---|
| record | the applied lines cite their event `(D-nnn \| S-record \| merge sha)` | decide scope | it writes only the three record lines of a story, and the generated blocks; never story content | N-3 |
| derive | status = replay of recorded events (§7) | decide order | it copies path positions from effect lines only; never sorts; never edits the roadmap | N-7, G-17 |
| regenerate | the path and `TODO.md` | decide authorisation | **no status from prose or from an ordinary commit** (F-01) | N-1, N-4 |
| check | §9 – §11 | decide acceptance | DONE only by a T-12a/T-12b effect; refused while a slice is unmerged or a blocker is listed (G-16) | N-5 |
| warn | §12 | decide business rules or blocker legitimacy | presence and form checks only; G-9 and G-13 are judgement, and the script stays silent on them | G-9, G-13 |
| — | — | commit | no staging, no commit, no post-commit write | N-8 |

## 4 · Shared-working-tree safety (X-1; D-603 (2))

1. **Hooks check only, in every session, PDGE's included (EV-10).**
   - `TODO.md` and `DEVELOPMENT-STATUS.md` are no longer written by hooks; staleness is reported instead (A-2, A-3).
2. **Writing happens only at EV-11**, `publicdigit-records-sync.php --apply`, run deliberately by the records role.
   - **No session-role guessing.** Apply-at-session-end needs R-4 first: a proven session-role mechanism, an identity and authority model, their independent review and a separate Principal decision.
   - The plan builds **no part** of R-4.
3. **The closed write set:**

   | May be written | Never written |
   |---|---|
   | in a story: the three record lines `**Status:**`, `**Slices:**`, `**Blockers:**` (§6.4) | the register |
   | in DEVELOPMENT-STATUS: the blocks between its `AUTO-*` markers | the roadmap |
   | `TODO.md` | start records |
   | | any other byte |

4. **The reliability guarantees of protocol §3.8 apply to every write** (§8).

## 5 · The start record (Z-2; F-01) — Session A's proposal, for PD-Architect to confirm

**Why a file, not a git trailer or a register row:**

| Alternative | Why not |
|---|---|
| a commit trailer | work is done on **branches** (A-9), so a trailer on a feature branch is invisible from the records branch until a merge. Scanning `--all` would read abandoned branches |
| a register row | the register is PDGE's record of the Principal's decisions; a start is **the working role's** act |
| a line in the story | stories are not hand-edited (D-598 (4)) |

**Proposed form:**
- **One small file per start**, written by the starting role and committed by it, by explicit path, **on the records branch**.
- One file per start means **no shared file for two sessions to contend over** (G-7).

**Location:** `docs/publicdigit/records/starts/`.
- `php scripts/doc-placement.php --scope=product-specific` resolves only the **root** `docs/publicdigit`.
- The sub-folder is **not ruled**, so it is **PENDING PDGE's or PD-Architect's confirmation (Q-455-14)**. No folder is created before then.

**File name:** `S-<yyyymmdd>-PBDIGIT-<n>-<stage>[-slice-<k>].md`.

**Content: fixed fields, one per line, nothing else:**
```
Start: PBDIGIT-455
Stage: build
Slice: 1
Authorised-by: D-6nn
Role: PD-Implementation-Engineer
Branch: pbdigit455/slice-1
Base: <commit named in the Build Authorisation>
```

**Machine checks (presence and form only; G-15):**

| Check | What it verifies |
|---|---|
| fields | every field is present and well-formed |
| `Authorised-by` | the decision exists, and its effect authorised **this story, stage and slice** (T-3, T-6, T-9) |
| `Base` | equals the base commit named in that Build Authorisation (when the `Allowlist:` form exists, Q-455-12) |
| the story | the story's current derived status is `AUTHORISED (<stage>[, slice k])` |

- A start record that fails any check → `[start-mismatch]` (G-15); it is not applied.
- Work recorded with **no** start record (a non-records commit naming the story on a branch) → `[work-without-start]` (G-15, a check only).

**What it proves, and what it does not:** it proves that a role **declared** the start against a named authorisation. It does **not** prove which session or role wrote it. There is no identity model (R-4), so that rests on role discipline and review, and the plan says so.

## 6 · The event and status model (protocol Rev 3 §3.4b – §3.4d), as data

### 6.1 Vocabulary

| Element | Values |
|---|---|
| Statuses | PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED |
| Qualifiers | `design` · `plan` · `build, slice k` · `design accepted` · `plan accepted` · `build accepted, slice k` · `merged, slice k` |

**DONE never carries a qualifier** (E-10; D-603 (3)). The transitions are **T-1 … T-15** with T-11b, T-12a and T-12b, held as **one data table**. Any other change → `[transition-refused]` (G-12).

### 6.2 Events and their sources

| Event | Source | Transitions |
|---|---|---|
| decision effect | a register row's `Effect:` line, with linked provenance | T-2, T-4, T-5, T-7, T-8, T-10, T-11b, T-12a, T-12b, T-13, T-14, T-15 |
| start record | §5 | T-3, T-6, T-9 |
| merge | git: slice k's branch merged into the target branch (**the only status-relevant git fact**; it sets a qualifier, never DONE) | T-11 |
| story file | the backlog | T-1 |

### 6.3 Effect grammar (exact; anything else naming a story or row → `[malformed-effect]`, G-4)

```
Effect: PBDIGIT-n → AUTHORISED (plan); Stages required: plan, build (slices 1–2)
Effect: PBDIGIT-n → IN PROGRESS (design accepted)
Effect: PBDIGIT-n → AUTHORISED (build, slice 2); Allowlist: <fixed form, Q-455-12>
Effect: PBDIGIT-n → BLOCKED; Blocker: B-1 <reference>; Evidence: <reference>
Effect: PBDIGIT-n blocker B-1 resolved; Evidence: <reference>
Effect: PBDIGIT-n → DONE
Effect: PBDIGIT-n → CLOSED (superseded by PBDIGIT-m)
Effect: path <row> → PBDIGIT-n, after <row>
Effect: path <row> → (<kind>) "<label>", after <row>
```

- **Provenance link (R-3; G-4):** an effect is valid only in a register row whose provenance cell is non-empty, i.e. the row carries both the effect and the Principal's words. **The meaning is never checked (G-13).**
- **Effects in D-598 … D-604, as written today:** **D-601's** `→ AUTHORISED (planning only)` would be refused. D-604 corrects it to `AUTHORISED (plan)`, so the replay uses **D-604** and reports D-601's line once as `[superseded-effect]`, not as an error. That report depends on **D-604 citing D-601**: a correction row that names the row it corrects is recognised as such.

### 6.4 Stages, slices and blockers (F-03, F-04, F-05; D-603 (4))

**`Stages required:`** comes from the authorising effect (T-2).
- It is missing or unparseable → `[stages-unclear]` (G-14); the story stays as it was.
- Nothing is assumed in either direction.

**Slices:**
- each required slice has its own state, replayed from its own events;
- **the story's status follows its least advanced required slice** (an ordering on qualifiers, held as data);
- the story's record lines show both levels, e.g.
  ```
  **Status:** IN PROGRESS (build, slice 2) · <detail> (D-6nn)
  **Slices:** 1 merged (D-6nn; <sha>); 2 IN PROGRESS (build) (S-…); 3 not authorised
  ```

**Blockers:**
- a set keyed by blocker id, each with its evidence reference;
- T-13 adds to the set (a second blocker never "re-blocks"; it joins the list);
- T-14 removes one;
- **while the set is non-empty, the status is BLOCKED (stage)**;
- **when it empties, the status is recomputed** by replaying all non-blocker events, never restored from a saved value;
- the line reads `**Blockers:** B-1 PBDIGIT-452 not accepted (evidence: …; D-6nn); B-2 …`.

**Evidence-backed blockers (D-603 (4)):**
- the script checks **only** that the effect names a blocker id, a reference and an evidence reference;
- **whether the blocker is objectively verifiable, or needs a Principal decision, is judgement** (G-9). The script makes no such call.

**DONE:**

| Kind of work item | DONE requires | Rule |
|---|---|---|
| a code work item | every required slice `merged` and **no blocker listed** | T-12b; otherwise the DONE effect is refused, `[done-refused]` (G-16) |
| a work item whose `Stages required:` ends at design or plan | that stage's acceptance | T-12a |

## 7 · Derivation (pure)

The state of each story and slice = **replay** of its events in a deterministic order:
1. decision effects in **D-number** order;
2. each start record placed **directly after the decision it cites** (`Authorised-by`), several in file-name order;
3. each merge placed after the Build Authorisation of its slice.

**Ordering is by causal reference, never by wall-clock time**, so it is reproducible from any clone.

The replay is a pure function, `(events, transition table) → (state, warnings)`. It is tested entirely with in-memory fakes; git and files sit behind one `RecordsRepository` port, with a real and an in-memory implementation.

## 8 · Reliability guarantees (protocol §3.8, F-06 / F-07): specification and RED-first tests

| # | Guarantee | Specification | RED test (fails on the stub, then on the planted fault) |
|---|---|---|---|
| R1 | **Exclusive control** | an exclusive `flock` on `$(git-dir)/publicdigit-records/lock`. A second `--apply` waits at most 10 s, then refuses with `[locked]`, writing nothing. **No interleaving** | two concurrent `--apply` processes on a fixture: exactly one writes, the other reports `[locked]`, and the result equals a single run (PF-14: no lock → lost update detected) |
| R2 | **Stale state rejected** | the run records `HEAD` and each target's hash at read time. Before **each** write, under the lock, it re-checks: HEAD unchanged; the target hash unchanged; **no foreign uncommitted change** (the target differs from both HEAD's version and the script's last output, recorded in the journal) → otherwise `[stale-state]` / `[foreign-change]` (G-7); that file is not written, and the run ends without the remaining writes | (a) HEAD moved between read and write; (b) a target edited between read and write; (c) a target carrying another session's uncommitted change. Each is refused, nothing is overwritten (PF-13) |
| R3 | **Atomic writes** | write to a temporary file in the same directory, `fsync`, `rename`. Never in place | a fault injected between write and rename: the target keeps its old content byte-for-byte (PF-15) |
| R4 | **Effect identity and idempotency** | identity = `(D-number, position in row)` for effects; the file name for start records; the commit for merges. The replay is a function of the events, so a second run changes nothing. The same effect text appearing in two rows → `[duplicate-effect]` | `--apply` twice → the second run makes no diff; a duplicated effect row → reported, applied once |
| R5 | **Ordering** | §7; a later event wins only where the table allows it, otherwise `[transition-refused]` / `[effect-conflict]` (G-5, G-12) | effects supplied out of file order → the same result as in D-order (PF-3); a conflicting pair in one row → reported, neither applied |
| R6 | **Journal and partial-failure recovery** | before writing, the run writes `$(git-dir)/publicdigit-records/journal/<run-id>.json`: run id, the HEAD read, and per target {path, before-hash, after-hash, before-content, state: pending \| written}; it is marked `complete` at the end. At start, an **incomplete** journal is resolved first: **HEAD unchanged and every target at its before- or after-hash → complete** the pending writes; **otherwise revert** the written ones to before-content. Report `[recovered: completed]` or `[recovered: reverted]`. A target matching neither hash → `[foreign-change]`; stop and report without touching it | kill the run after the first of three writes (fault injection): the rerun completes it; repeated with HEAD moved: the rerun reverts it; repeated with a target edited: the rerun stops and reports |
| R7 | **Audit** | every applied line cites its event (§6.4 examples). Each run writes, **untracked**, `$(git-dir)/publicdigit-records/last-run.txt`: the run id, time, HEAD, and per change its event and file. **This text is offered as the body of the role's commit message** (`git commit -F`), so the audit becomes durable in git **without the script writing a tracked file or committing** | after `--apply`, every changed line cites an event; `last-run.txt` lists exactly the changed files and their events |
| R8 | **No post-commit write; no staging; no commit** | the script calls no `git add` or `git commit` and runs from no post-commit hook | `git diff --cached` is empty after `--apply` (PF-7); a static test that no hook calls `--apply` (N-8) |

**Generator failure:** any exception in derivation or generation → `CHECK FAILED: <reason>` on stderr, exit 3, **no write**. Under `--apply`, the journal makes the failure recoverable (R6).

## 9 · Validation and detection (presence and form only, B-5)

**Template validation (G-3):**
- the stories **added or changed after the template is issued** are checked;
- legacy stories are exempt (no bulk migration);
- result: `[template] <file>: missing <field>`.

**Detection:**

| Code | Condition |
|---|---|
| `[unknown-story]` / `[unknown-row]` / `[unknown-decision]` | a reference to something that does not exist |
| `[duplicate-id]` | two files with one id (PBDIGIT-355 and PBDIGIT-69 today); effects on them are **not applied** |
| `[unreadable-status]` | no readable status line (PBDIGIT-31, PBDIGIT-63) |

**New stories (protocol X-3):** `--new-story <entry>` fills the template from the author's entry, takes the next free id, writes **one new file** as PROPOSED and commits nothing.

## 10 · Freshness, journey coverage, drift

| Code | Condition |
|---|---|
| `[roadmap-stale]` | the roadmap's last commit is older than the last decision row, or the newest journey-tagged story |
| `[journey-uncovered]` | a story whose `Q1` names a journey step and which no path effect has placed |
| `[journey-unknown]` | the number of stories with no `Q1` (299 today) |
| **`[roadmap-path-drift]`** (G-17) | the order of the roadmap rows differs from the path order replayed from effects. **Reported, never fixed** |

## 11 · Development Status and TODO

**The path (§3.4a; R-1):**
- **Every row, whether a story or not, is positioned only by a path effect line** (`Effect: path <row> → …, after <row>`). PDGE places nothing by hand.
- The generator replays the path effects in D-order and writes, inside `<!-- AUTO-PATH:BEGIN/END -->`:
  - for story rows: status and qualifier, slices, blockers, the authorising decision, and the ***recommended next actor: a recommendation, not an assignment*** (B-6);
  - for non-story rows: the label from their effect.
- **A story that no effect has placed** → listed under "not placed on the path".
- **The baseline:** the current path's order is recorded once, by a baseline decision (Q-455-13, drafted by PDGE, awaiting the Principal). **Until it exists, the generator writes no path block**, and reports `[no-baseline-order]` instead.
- **Judgement text** stays outside the markers.
- **Regression:** nothing outside the markers changes, and `development-status-sync` touches only `AUTO-STATUS`.

**`TODO.md`:**
- fully generated, per journey step: authorised, proposed, blocked (with the blockers), and the recommended next actor;
- unreadable stories are listed under "needs attention", never dropped;
- no wall-clock time is written.

## 12 · Visible failures; warning-only first

**One format:** `PBDIGIT-455 WARNING [<code>] <subject>: <what> — <what to do>`.

**Exit codes:**

| Exit | Meaning |
|---|---|
| 0 | clean |
| 1 | warnings, or a refused write |
| 3 | `CHECK FAILED` |

**Exit 2 is never used by a hook.**

**Policy, first phase: warning-only everywhere** (D-599).

| Trigger | Behaviour |
|---|---|
| Stop hooks | print, exit 1 (non-blocking) |
| pre-commit | prints a banner, exits 0, never swallows its own crash |
| CI | a non-required reporting job |

**Making anything blocking is a separate Principal decision.**

## 13 · Strict TDD slices

**Every slice:**
- RED first, on the named assertion;
- a behavioural stub where the script does not yet exist, so the RED is not a false one (a missing class is not a RED);
- GREEN, then regression (`tests/Unit/Tooling/` in full; the Architecture suite by name against baseline, **in a worktree only**), then planted faults;
- an evidence pack and a developer guide (the path resolved at build time).

**Classifier, 2026-12-14:** scripts R1; tests R0; the fitness test R2; `.claude/settings.json` R2; `.husky/*` and workflows R3. **Overall R3.**

| Slice | Content | Criteria | Files (allowlist) | Tier → review (D-585) |
|---|---|---|---|---|
| **455-1** | parse and diagnose; the status-sync wrapper made visible; **records-tooling isolation fitness test** | AC-1, AC-9 (wrapper), AC-19 | `lib/publicdigit-backlog.php` · `development-status-sync.sh` · `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` · `tests/Architecture/RecordsToolingIsolationTest.php` | **R2 → full** |
| **455-2** | the event model: grammar, start records, T-1 … T-15, stages, slices, blockers, replay, `--check` (pure, with fakes) | AC-2, AC-3, AC-10, AC-13, AC-20 … AC-23 | new `lib/publicdigit-records.php` · new `publicdigit-records-sync.php` (check mode) · tests | R1 → light |
| **455-3** | the apply engine: guarantees R1 – R8, journal, recovery, audit | AC-11, AC-12, AC-14, AC-24 | the same files · tests | R1 → light |
| **455-4** | checks: template, missing and duplicate ids, freshness, journey, drift | AC-6, AC-7, AC-15 | the same files · tests | R1 → light |
| **455-5** | views: path and `TODO.md`; todo-sync and status-sync check-only | AC-4, AC-5 | the same files · `publicdigit-todo-sync.{sh,php}` · `development-status-sync.php` · `DEVELOPMENT-STATUS.md` (markers only) · tests | R1 → light |
| **455-6** | `--new-story` template filling | AC-16 | new `publicdigit-story-new.php` · tests | R1 → light |
| **455-7** | triggers: Stop hooks check-only, a pre-commit check, a CI reporting job | AC-8, AC-9 | `.claude/settings.json` · `.husky/pre-commit` · new `.github/workflows/publicdigit-records-check.yml` · new `publicdigit-records-sync.sh` · tests | **R3 → full + Principal approval of the shared-hook change (D-603 (1)) + risk acceptance** |

### 13.1 The principal reviewer's test list (protocol §4), each RED first

| # | Required test | Test(s) | Slice |
|---|---|---|---|
| 1 | unauthorised transitions | `CLOSED → AUTHORISED (plan)`; `PROPOSED → IN PROGRESS (build, slice 1)`; a start record without its authorisation → `[transition-refused]` / `[start-mismatch]`, nothing applied | 455-2 |
| 2 | conflicting effects | two effects in one row setting different statuses → `[effect-conflict]`, neither applied; a status line disagreeing with the replay → `[status-disagrees]` | 455-2 |
| 3 | duplicate application | `--apply` twice → no second diff; one effect text in two rows → `[duplicate-effect]`, applied once | 455-3 |
| 4 | malformed or missing provenance | a malformed effect; an effect in a row with an empty provenance cell; a qualified DONE → G-4 codes, nothing applied | 455-2 |
| 5 | two concurrent updates | R1's two-process test | 455-3 |
| 6 | another session's changes in the tree | R2 (c); the R6 foreign-target case | 455-3 |
| 7 | partial failure and recovery | R6: complete, revert and stop cases | 455-3 |
| 8 | generator failure | a fault-injected generator → `CHECK FAILED`, exit 3, no write; under apply, recoverable from the journal | 455-3 / 455-5 |
| 9 | multiple blockers | add B-1, add B-2, resolve B-1 → **still BLOCKED**; resolve B-2 → the status **recomputed** (a fixture where a later decision changed `Stages required:`, so restoring would be wrong and recomputing is right) | 455-2 |
| 10 | unmerged work reported as DONE | a DONE effect while slice 2 is `build accepted` but unmerged → `[done-refused]` (G-16); also while a blocker is listed | 455-2 |
| 11 | multiple slices | slice 1 merged, slice 2 in progress → the story shows `IN PROGRESS (build, slice 2)`, never DONE; `**Slices:**` shows both | 455-2 |
| 12 | access to product code or databases | `RecordsToolingIsolationTest`: refuses DB access (`PDO`, `pg_connect`, `mysqli`, `DB::`, `artisan`, `psql`), framework or product classes (`Illuminate\\`, `App\\`, `vendor/autoload.php`, `bootstrap/app.php`), `.env`, and reading file contents under `app/`, `database/`, `routes/` or `config/`. **Path names in git queries are allowed** (`publicdigit-todo-sync.php:33`). RED via the planted read PF-16; **base passes, recorded honestly as a control** | 455-1 |

### 13.2 One negative test per stop condition (G-1 … G-17)

- **M conditions:** plant the condition; expect its code; **nothing written**.
- **J conditions (G-9, G-11, G-13):** prove the script **emits no classification and changes nothing**.

| G | Fixture → expected |
|---|---|
| G-1 | a start record while the story is only PROPOSED → `[start-mismatch]` |
| G-2 | a staged path outside the Build Authorisation's `Allowlist:` → `[outside-allowlist]` (check only); with no readable allowlist → `[allowlist-unreadable]` |
| G-3 | a new story missing Q2; one citing an absent D → `[template]`, `[unknown-decision]` |
| G-4 | §13.1 row 4 |
| G-5 | §13.1 row 2 |
| G-6 | a story with two status lines; a path effect that would alter a row's label → `[refused-beyond-record-lines]` |
| G-7 | §13.1 row 6 |
| G-8 | a filed review whose recorded fingerprint mismatches → `[report-hash-mismatch]`; with no recorded fingerprint → nothing (only what is recorded is checked) |
| G-9 | prose "the order changes", no effect → **silence, no change** |
| G-10 | a crashing check at commit → visible `CHECK FAILED`; **the commit proceeds** (warning-only) |
| G-11 | a commit with no allowlist anywhere → **no permission judgement** |
| G-12 | §13.1 row 1 |
| G-13 | an effect whose provenance does not mention the story → **applied if well-formed**: the script makes no meaning call |
| G-14 | an authorising effect without `Stages required:` → `[stages-unclear]`, not applied |
| G-15 | a start record with the wrong slice, or base; a non-records commit on a branch naming the story with no start record → `[start-mismatch]`, `[work-without-start]` |
| G-16 | §13.1 row 10 |
| G-17 | a roadmap order differing from the replayed path → `[roadmap-path-drift]`; the roadmap is untouched |

### 13.3 Further negative tests and planted faults

**N-1 … N-10 (Rev 2.x) are carried:**

| # | The automation must not … |
|---|---|
| N-1 | change a status from prose |
| N-2 | apply an ambiguous id |
| N-3 | write outside the record lines |
| N-4 | **change a status from an ordinary commit** (F-01: a commit naming the story, with no start record, never sets IN PROGRESS) |
| N-5 | set DONE without its conditions |
| N-6 | classify business meaning |
| N-7 | write the roadmap or register, or reorder |
| N-8 | stage, commit or write after a commit |
| N-9 | overwrite foreign changes |
| N-10 | lose an update under concurrency or interruption |

**The E-10 regression:**
- the real classifier on the protocol's eight lines;
- `DONE (design)` is pinned as **done**, which is why a qualified DONE is refused.

**Planted faults:**

| Faults | Source |
|---|---|
| PF-1 … PF-7 | Rev 1.0 – 2.0 |
| PF-13 … PF-16 | above |
| PF-17 | restore the status after the blockers clear (instead of recomputing) → caught by §13.1 row 9 |
| PF-18 | derive IN PROGRESS from a commit subject → caught by N-4 |
| PF-19 | let the "least advanced slice" rule pick the most advanced → caught by §13.1 row 11 |

**Operational dry run** before any switch-on: `--apply` on a **copy** of the repository. It reports every file that would change and the warning counts by code; the Principal sees the volume first.

## 14 · Review and the Principal's acceptance criteria

| Stage | Review | The Principal |
|---|---|---|
| this plan + protocol Rev 3 + the PBDIGIT-456 plan | PD-Architect confirmation, then **one combined full R3 review** (RV-20261214-07, revised), covering the two work items **separately** (D-603 (6)), and including R-4 and **effect-line sampling against provenance** | approves with explicit risk acceptance; rules the open questions; confirms the criteria below |
| each slice | a Build Authorisation (D-579): plan revision, base, allowlist, tier, tests, permitted operations; the review by tier | accepts each slice on evidence (EP-02); **the implementer never accepts its own work** |
| operational use of `--apply` | — | the commit permission (Q-455-1a) and the baseline order (Q-455-13) in place |

**Criteria proposed by the implementer, for PDGE or the Principal to confirm (D-581):**
- **AC-11** Isolation: hooks and CI never write.
- **AC-12** No staging, no commit, no post-commit write.
- **AC-13** Only table transitions.
- **AC-14** Guarantees R1 – R6.
- **AC-15** Validation and detection.
- **AC-16** Template filling only.
- **AC-17** Register and roadmap read-only.
- **AC-18** N-1 … N-10 and G-1 … G-17 pass.
- **AC-19** No product code or database access.
- **AC-20** E-10 holds; a qualified DONE is refused.
- **AC-21** Start records (§5) are the only route into IN PROGRESS.
- **AC-22** Least-advanced-slice status; DONE needs every required slice merged (T-12b) or the declared final stage (T-12a).
- **AC-23** Blockers by reference: never unblocked while one remains; recomputed, not restored.
- **AC-24** Audit (R7).

**Per-slice evidence:**
- RED failing for the intended reason;
- GREEN;
- regression by name;
- the planted-fault table;
- the dry run (from 455-3 on);
- what was not run;
- the commit refs.

## 15 · Risks

| Risk | Mitigation |
|---|---|
| A start record is a declaration, not an identity proof | stated (§5); R-4 is the future guard; the reviews sample it |
| The baseline order is not yet recorded | no path block is generated until it exists (`[no-baseline-order]`) |
| Warning volume | stable codes, a summary line, the legacy exemption, the dry run first |
| A wrong transition table refuses real decisions | refusals are visible; the table is data, changed by one reviewed edit |
| `--no-verify` | CI is the backstop |
| Branch work vs records on the records branch | start records and merges are read on the records branch only; a slice's start is recorded there by the role (§5) |

## 16 · Dependencies

| Dependency | Status |
|---|---|
| Protocol Rev 3 (DRAFT) | the model of this plan; re-checked when issued |
| **PBDIGIT-456** (the post-commit write, plan `aa1a7d7e8`) | separate; AC-12's repository-wide statement can be proven only after it |
| The canonical story format | replaced by the protocol after RV-20261214-04 (D-599 (4)); slices 455-4 and 455-6 use the issued field names |
| Q-455-1a, Q-455-13 | operational use, not building |
| Q-455-12 | G-2 and the `Base` check of start records |
| Q-455-14 | where the start records live |
| The shared-harness maintainer (protocol §6 question 3) | 455-7 |

## 17 · Questions still with the Principal

| # | Question | Recommendation |
|---|---|---|
| Q-455-1a | Is D-601 (2), as settled by D-603 (2), the commit permission D-599 (6) requires, or is an act amending PDGE's governance act needed? | the Principal and PDGE state it |
| Q-455-9 | Renumber one of each duplicate id (PBDIGIT-355, PBDIGIT-69)? | yes, before operational use |
| Q-455-11 | *(narrowed)* Under F-01, git now supplies only the **merge** fact; the "records set" exclusion is no longer needed for status. It remains only for `[work-without-start]` (G-15), so that a records commit naming a story is not reported as unstarted work. Accept the records set for that check? | accept; or close the question if G-15's check is dropped |
| Q-455-12 | The fixed `Allowlist:` form in Build Authorisation effects | accept |
| Q-455-13 | The baseline order decision (drafted by PDGE) | confirm its text |
| Q-455-14 | **New:** the start-record form (§5) and its folder `docs/publicdigit/records/starts/` (unruled sub-folder) | PD-Architect confirms the form; PDGE or the Principal rules the folder |

*(Settled and removed: owners, the apply step, DONE's meaning (D-603); D-604's wording; Q-455-2 and Q-455-10.)*

## 18 · Next actions

1. PD-Architect confirms protocol Rev 3, this plan (including the start record, Q-455-14) and the PBDIGIT-456 plan (protocol §5; Z-1).
2. PDGE prepares the combined R3 commission (two work items, separate authorisations).
3. PD-Reviewer reviews; **the Principal** decides and authorises slices one by one, starting with **455-1** (R2) and **455-2**.

**Traceability:**
- **Decisions:** D-303 (1), D-423, D-579, D-581, D-585, D-586, D-593, D-598 … D-604.
- **Protocol:** Rev 1 `3959f2f29`, Rev 2 `d0e91eab9`, Rev 3 `573d35810`.
- **Reviews:** the boundary review `0a36f7e0e`; the confirmation `bff6486af`.
- **Stories:** PBDIGIT-455; PBDIGIT-456 (`aa1a7d7e8`).

## 19 · PD-Architect's findings, current disposition

| Finding | Disposition in Rev 3.0 | § |
|---|---|---|
| B-1 order | the register is the sole authority; **every** path row is positioned by an effect line; `[roadmap-path-drift]` | §11, §10 |
| B-2 transitions | **corrected (R-3):** protocol Rev 3's T-1 … T-15 (with T-11b, T-12a, T-12b), its qualifiers (`design`, `plan`, `build, slice k`, `… accepted`, `merged, slice k`), **DONE unqualified**, and start records for every IN PROGRESS. *(Rev 2.0's own list `planning / design / build / accepted / merged`, and its "DONE requires accepted or merged", are withdrawn)* | §5, §6 |
| B-3 owner; session role | settled by D-603 (1)–(2); hooks check only; EV-11 is deliberate; R-4 is the future guard | §1, §4 |
| B-4 effect integrity | provenance linked in the same row (G-4); meaning is J (G-13), sampled by the R3 review | §6.3 |
| B-5 judgement wording | every check is presence and form | §5, §9 |
| B-6 next actor | advisory label | §11 |
| R-1 … R-3 | R-1 §11; R-2 §6.4 (D-603 (4)); **R-3 this table** | — |
| R-4 | carried; nothing built toward it | §4 |

## 20 · Revision 3.0, changes against Rev 2.1

| Rev 2.1 | Rev 3.0 |
|---|---|
| git commits could derive IN PROGRESS | **start records** (§5) |
| one slice per story | `Stages required:`, slices and least-advanced status, two DONE paths (§6.4) |
| blockers restored | blockers by reference, with recomputation (§6.4) |
| non-story path rows hand-kept | every row by effect (§11), plus G-17 |
| robustness sketched | guarantees R1 – R8, with the journal and recovery specified and tested (§8) |

**Also new:**
- the reviewer's twelve tests mapped (§13.1);
- G-14 … G-17;
- AC-21 … AC-24;
- Q-455-14;
- the settled items moved from questions to rules;
- the §19 B-2 row corrected (R-3).
