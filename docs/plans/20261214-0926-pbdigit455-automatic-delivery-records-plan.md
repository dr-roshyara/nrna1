# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 3.3**, 2026-12-14: AC-19b specified in full in **§13.4** (the principal reviewer's finding 1, relayed by PDGE). Rev 3.2 added AC-19b (D-607 (2); PD-Architect's design §5a, `60a82eb66`). Rev 3.1 was: Rev 3.0 aligned with protocol **Revision 4** under **D-605** (C-1 blocker records, C-2 per-slice transitions, C-3 the `--no-ff` merge contract, the records folder), and PD-Architect's notes N-1 and N-2 (`26b9da6f3`).
  - **Planning only** (D-598 (2), D-599 (2), D-602 (2), D-603 (6), D-605 (5)).
  - **No script, hook, CI or workflow change; no new commit permission.**
- **Follows protocol Revision 4:**
  - `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev4.md`;
  - sha256 `7bac9015…08be0c4`, verified;
  - committed in `87c68f537`;
  - DRAFT, **not in force**.
  - Revision 4 differs from Revision 3 (`573d35810`) only where D-605 requires.
- **Routing:** PD-Architect has confirmed Revision 3 and both plans (`26b9da6f3`). After this alignment, PDGE prepares the combined R3 commission for the Principal's approval (D-605 (5)).
- **Supersedes:**
  - Rev 2.1 (`c36cbf0fa`), Rev 2.0 (`b631d30c6`) and Rev 1.0 (`bcdb10bab`), all kept in git history;
  - Rev 3.0 is rewritten as one clean document, because the protocol's model changed in substance (§20 lists the changes).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-455, with criteria AC-1 … AC-10 (the story's) and AC-11 … AC-24 (proposed here, §14).
- **Separate:** PBDIGIT-456 (plan `aa1a7d7e8`), a dependency only (§16).
- **Base commit:** `e3d2c3dfc` (`election-flow-updated`).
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
| **D-605** | (1) evidence-backed blockers are **blocker records**; **the register holds decisions only**. (2) transitions are **per slice**; ordering between slices comes **only from the authorising decision's words**. (3) merges are **visible `--no-ff` merges** of the start record's branch; anything else is G-18, never inferred. (4) the folder is `docs/publicdigit/records/` (`starts/`, `blockers/`) |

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
| A-11 | the scripts and the product | **they import no `app/` code, framework or database** (PD-Architect B-3, `0a36f7e0e`). **And no product file references the tooling** (a search of the §13.1 row 12b scan set, 2026-12-14: no match). Two product files mention `.claude/` **in comments only**: `resources/js/locales/platformPositioning.spec.js:1` (`.claude/MEMORY.md`) and `app/Contexts/Adjudication/Application/ChallengeRoutedReactionHandler.php:46` (`.claude/plans/…`) | pinned in **both directions**: AC-19 (tooling → product) and **AC-19b** (product → tooling, D-607 (2)) |

## 3 · Conformance with D-600

| Automation may | Where | Automation may not | Prevented by | Negative tests |
|---|---|---|---|---|
| record | the applied lines cite their event `(D-nnn \| start-… \| blocker-… \| merge sha)` | decide scope | it writes only the three record lines of a story, and the generated blocks; never story content | N-3 |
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
   | `TODO.md` | start records and blocker records (`docs/publicdigit/records/`): written only by their roles (protocol Rev 4 §3.4b) |
   | | any other byte |

4. **The reliability guarantees of protocol §3.8 apply to every write** (§8).

## 5 · Start records and blocker records (Z-2, F-01; D-605 (1), (4); N-1, N-2)

**The folder is settled (D-605 (4)):** `docs/publicdigit/records/starts/` and `docs/publicdigit/records/blockers/`.
- These are **working records**, not decisions. **The register holds decisions only** (D-605 (1)).
- **Both folders belong to the records set** (N-2; Q-455-11): a start record's own commit names its story and touches only a records path, so it must never be reported as `[work-without-start]`.

### 5.1 The start record (form confirmed by PD-Architect, `26b9da6f3`; identity per N-1)

**Why a file:**

| Alternative | Why not |
|---|---|
| a commit trailer | branch work is invisible from the records branch until merged |
| a register row | the register holds decisions only |
| a line in the story | stories are not hand-edited |

**The record:**
- one file per start, written and committed by the starting role, by explicit path, **on the records branch**;
- **identity = file name** (N-1), with a `start-` prefix (`S-` is taken by journey steps) and a **sequence number** for restarts:
  ```
  docs/publicdigit/records/starts/start-<yyyymmdd>-PBDIGIT-<n>-<stage>[-slice-<k>]-<seq>.md     e.g. start-20261215-PBDIGIT-455-build-slice-1-01.md
  ```
- **A restart** (e.g. after a `[start-mismatch]`) takes the next `<seq>`. The earlier record is never edited or deleted. The **latest valid** record for a stage and slice counts; an invalid one is reported once and otherwise ignored.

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

**Checks (presence and form only; G-15):**
- every field is present and well-formed;
- `Authorised-by` exists, and its effect authorised **this story, stage and slice**;
- `Base` equals the Build Authorisation's base (when the `Allowlist:` form exists, Q-455-12);
- the slice's derived status is `AUTHORISED (<stage>[, slice k])`;
- **the `Branch` field is required for build slices**, because it is what the merge contract reads (§6.5).

Results: `[start-mismatch]` (not applied); `[work-without-start]` (check only); `[start-duplicate-seq]` (two files with one identity).

**Proves a declaration, not an identity:** there is no identity model yet (R-4).

### 5.2 The blocker record (D-605 (1); its shape mirrors the start record)

**The record:**
- one file per blocker, written and committed by **PDGE**, by explicit path:
  ```
  docs/publicdigit/records/blockers/blocker-<yyyymmdd>-PBDIGIT-<n>-B<k>-<seq>.md
  ```
- **Content, fixed fields:**
  ```
  Blocker: PBDIGIT-454
  Id: B-1
  Stage: build
  Slice: 2                      (omitted when the blocker holds the whole story)
  Reason: PBDIGIT-452 not accepted
  Evidence: <reference: a commit, a filed review, a register row, a story status>
  Basis: D-603 (4)              (or: D-nnn, the Principal's decision, where D-603 (4) requires one)
  Recorded-by: PDGE
  Resolved-evidence:            (empty while the blocker holds)
  ```
- **Resolution (T-14):** PDGE fills `Resolved-evidence:`, one line, in the same file. **This is the only permitted change to a blocker record**, and the check enforces it (`[blocker-record-rewritten]` when any other field changes in git history).

**Checks (presence and form only):**
- every field is present;
- `Basis` is `D-603 (4)`, or an existing `D-nnn`;
- `Evidence` is non-empty.

Results: `[blocker-malformed]`, `[unknown-decision]`, `[blocker-record-rewritten]`.

**Whether the blocker qualifies under D-603 (4), or needs a Principal decision, is judgement (G-9).** The script makes no such call.

## 6 · The event and status model (protocol Rev 4 §3.4b – §3.4d), as data

### 6.1 Vocabulary

| Element | Values |
|---|---|
| Statuses | PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED |
| Qualifiers | `design` · `plan` · `build, slice k` · `design accepted` · `plan accepted` · `build accepted, slice k` · `merged, slice k` |

**DONE never carries a qualifier** (E-10; D-603 (3)). The transitions are **T-1 … T-15** with T-11b, T-12a and T-12b, held as **one data table**. Any other change → `[transition-refused]` (G-12).

### 6.2 Events and their sources

| Event | Source | Transitions |
|---|---|---|
| decision effect | a register row's `Effect:` line, with linked provenance. **Decisions only** | T-2, T-4, T-5, T-7, T-8 (per slice), T-10, T-12a, T-12b, T-15; T-13 / T-14 only where a blocker **is** a Principal decision, and then through the blocker record that cites it |
| start record | §5.1 | T-3, T-6, T-9 |
| blocker record | §5.2 | T-13 (open), T-14 (resolved) |
| merge | git: a **visible `--no-ff` merge** of the slice's start-record branch (§6.5); **the only status-relevant git fact**; it sets a qualifier, never DONE | T-11 |
| (derived) | the story is recomputed as its least advanced required slice | **T-11b** (protocol Rev 4: a derived recomputation, nothing written by any role) |
| story file | the backlog | T-1 |

### 6.3 Effect grammar (exact; anything else naming a story or row → `[malformed-effect]`, G-4)

```
Effect: PBDIGIT-n → AUTHORISED (plan); Stages required: plan, build (slices 1–2)
Effect: PBDIGIT-n → IN PROGRESS (design accepted)
Effect: PBDIGIT-n → AUTHORISED (build, slice 2); Allowlist: <fixed form, Q-455-12>
Effect: PBDIGIT-n → IN PROGRESS (build accepted, slice 2)
Effect: PBDIGIT-n → DONE
Effect: PBDIGIT-n → CLOSED (superseded by PBDIGIT-m)
Effect: path <row> → PBDIGIT-n, after <row>
Effect: path <row> → (<kind>) "<label>", after <row>
```

- **Rev 3.0's blocker effect lines are withdrawn.** Blockers are records (§5.2). An `Effect: … → BLOCKED` in the register → `[malformed-effect]`, because the register holds decisions only.
- **Provenance link (G-4):** an effect is valid only in a register row whose provenance cell is non-empty. **The meaning is never checked (G-13).**
- **D-601 / D-604:** D-601's `→ AUTHORISED (planning only)` is reported once as `[superseded-effect]`, because D-604 cites it as the row it corrects. The replay uses D-604.

### 6.4 Stages and slices (F-03, F-04; D-605 (2))

**`Stages required:`** comes from the authorising effect (T-2). Missing or unclear → `[stages-unclear]` (G-14). Nothing is assumed.

**Per slice (D-605 (2)):**
- each slice moves on its **own** evidence: T-8 (its Build Authorisation) → T-9 (its start record) → T-10 (its acceptance) → T-11 (its merge);
- **the table imposes no ordering between slices.** Any ordering lives only in the authorising decision's **words**:
  - the script does not parse or enforce it;
  - a slice authorised while an earlier slice is unmerged is **not refused**;
  - whether that matches the decision is the decision-maker's and the reviewer's matter (J).

**The story** is recomputed (T-11b) as its **least advanced required slice** (an ordering on qualifiers, held as data). The record lines show both levels:
```
**Status:** IN PROGRESS (build, slice 1) · <detail> (D-6nn)
**Slices:** 1 IN PROGRESS (build) (start-…-01); 2 merged (D-6nn; <merge sha>); 3 not authorised
```

**Blockers (from blocker records, §5.2):**
- the open records for the story (or one of its slices) form a set keyed by `Id`;
- while the set is non-empty, the status is BLOCKED (stage);
- **resolving one never unblocks while another remains**;
- when the set empties, the status is **recomputed** by replay, never restored;
- the line reads `**Blockers:** B-1 PBDIGIT-452 not accepted (blocker-…-01; D-603 (4)); B-2 …`.

**DONE:**

| Kind of work item | DONE requires | Rule |
|---|---|---|
| a code work item | every required slice `merged` under §6.5, **and no open blocker record** | T-12b; otherwise the DONE effect is refused, `[done-refused]` (G-16) |
| a work item whose `Stages required:` ends at design or plan | that stage's acceptance | T-12a |

### 6.5 The merge contract (D-605 (3); C-3; G-18)

**Detected merge (T-11):**
- a commit on the **target branch's first-parent history**;
- with **two parents**;
- whose second parent is the tip of, or reachable from, **the branch named in the slice's start record**;
- it is matched by the branch ref when the branch still exists, otherwise by git's standard merge subject `Merge branch '<branch>'`;
- **it must come after the slice's acceptance effect** (T-10).

**Not detected, and never inferred (G-18):**
- a squash, rebase or cherry-pick;
- a merge whose branch is neither present nor named in the subject;
- a start record without a `Branch`.

When a slice is `build accepted` and its start-record branch **no longer exists unmerged**, or commits naming the slice appear on the target with no detected merge → `[merge-undetectable] PBDIGIT-n slice k`. **The slice stays `build accepted` until the Principal decides.** The script **never** compares patches or guesses.

## 7 · Derivation (pure)

The state of each story and slice = **replay** of its events in a deterministic order:
1. decision effects in **D-number** order;
2. each start record placed **directly after the decision it cites** (`Authorised-by`), several in `<seq>` order;
3. each blocker record placed after the event its `Evidence` cites, or after its `Basis` decision, whichever is later; its resolution placed after its `Resolved-evidence`;
4. each merge placed after its slice's acceptance (§6.5).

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
| `[blocker-malformed]` / `[start-duplicate-seq]` | §5 |

**The records set** (Q-455-11; held as **one data list**): the register, `docs/publicdigit/backlog/`, **`docs/publicdigit/records/`** (N-2), `DEVELOPMENT-STATUS.md`, `TODO.md`, the roadmap, `docs/publicdigit/governance/`, `docs/publicdigit/reviews/`, `.claude/sessions/` and the `CONTEXT` files. A commit touching only these paths is never `[work-without-start]`.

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
| **455-1** | parse and diagnose; the status-sync wrapper made visible; **records-tooling isolation fitness test, both directions** | AC-1, AC-9 (wrapper), AC-19, **AC-19b** | `lib/publicdigit-backlog.php` · `development-status-sync.sh` · `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` · `tests/Architecture/RecordsToolingIsolationTest.php` | **R2 → full** |
| **455-2** | the event model: grammar, start and blocker records, T-1 … T-15 per slice, stages, slices, blockers, the merge contract, replay, `--check` (pure, with fakes and fixture git repositories) | AC-2, AC-3, AC-10, AC-13, AC-20 … AC-23, AC-25, AC-26 | new `lib/publicdigit-records.php` · new `publicdigit-records-sync.php` (check mode) · tests | R1 → light |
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
| 9 | multiple blockers | blocker records B-1 and B-2; resolve B-1 → **still BLOCKED**; resolve B-2 → the status **recomputed** (a fixture where a later decision changed `Stages required:`, so restoring would be wrong); a `→ BLOCKED` effect in the register → refused (the register holds decisions only) | 455-2 |
| 10 | unmerged work reported as DONE | a DONE effect while slice 2 is `build accepted` but unmerged → `[done-refused]` (G-16); also while a blocker is listed | 455-2 |
| 11 | multiple slices | slice 1 merged, slice 2 in progress → the story shows `IN PROGRESS (build, slice 2)`, never DONE; `**Slices:**` shows both. **Parallel slices (C-2):** slice 2 authorised while slice 1 is unmerged → **not refused**; both progress independently; the story shows the less advanced | 455-2 |
| 11a | merge contract (C-3) | fixture repositories: a `--no-ff` merge of the start-record branch → `merged, slice k`; **squash**, **rebase**, **cherry-pick**, a deleted branch with a custom merge subject, and a start record without `Branch` → each `[merge-undetectable]` (G-18); the slice stays `build accepted`; **no patch comparison** | 455-2 |
| 11b | start-record identity (N-1) | a restart `…-02` after an invalid `…-01` → `…-02` counts, `…-01` reported once; two files with one identity → `[start-duplicate-seq]`; a start record's own records-only commit → **not** `[work-without-start]` (N-2) | 455-2 |
| 11c | blocker records (C-1) | a malformed record; a `Basis` naming no decision; a record whose fields other than `Resolved-evidence` changed in history → the matching codes | 455-4 |
| 12 | access to product code or databases | `RecordsToolingIsolationTest`: refuses DB access (`PDO`, `pg_connect`, `mysqli`, `DB::`, `artisan`, `psql`), framework or product classes (`Illuminate\\`, `App\\`, `vendor/autoload.php`, `bootstrap/app.php`), `.env`, and reading file contents under `app/`, `database/`, `routes/` or `config/`. **Path names in git queries are allowed** (`publicdigit-todo-sync.php:33`). RED via the planted read PF-16; **base passes, recorded honestly as a control** | 455-1 |
| 12b | **reverse direction: the product does not reference the tooling** (D-607 (2); design §5a, `60a82eb66`) | specified in full in **§13.4** (the principal reviewer's finding 1) | 455-1 (R2) |

### 13.4 AC-19b, the reverse isolation test, specified (D-607 (2); design §5a; the principal reviewer's finding 1, relayed by PDGE)

**Home:** a second test method in `tests/Architecture/RecordsToolingIsolationTest.php`, beside AC-19 (R2, slice 455-1).

**The rule (§5a):** no product code, configuration or build file references the records tooling. The product must run unchanged without `.claude/scripts/`.

**1 · Scanned: tracked files only** (`git ls-files`, so untracked local files cannot make the result differ between machines).

| Group | Paths | Source |
|---|---|---|
| product source | `app/`, `routes/`, `database/`, `resources/` | §5a |
| configuration and bootstrap | `config/`, `bootstrap/app.php` | §5a |
| build and dependency manifests | `composer.json`, `package.json` | §5a |
| **entry points and build configuration** | `artisan`, `public/index.php`, `server.php`, `vite.config.js`, `webpack.config.js`, `webpack.mix.js`, `tailwind.config.js`, `tsconfig.json` | **proposed addition** to §5a: they are product runtime or build inputs as much as `composer.json`. **For PD-Architect to confirm** |

Today these are 4,152 tracked files under the §5a directories, plus the root files.

**2 · Deliberately excluded, and why:**

| Excluded | Why |
|---|---|
| `bootstrap/cache/` | generated and environment-local (`services.php`, `packages.php`), so it is not a source |
| `vendor/`, `node_modules/` | third-party; a dependency referencing the tooling is impossible, because the tooling is not a package |
| `public/build/` | compiled output of `resources/`, which is scanned |
| `storage/` | runtime data; **reading it is refused by policy** |
| `.env*` | secrets, not tracked, **refused by policy**. Limitation L-3 below |
| `tests/` | **tests may reference the tooling by design** (the tooling tests); they are not product |
| `scripts/`, `.claude/` | the engineering tooling itself, the other side of the boundary |
| `docs/`, `developer_guide/`, root `*.md`, logs, `*.sql` backups and other stray root files | documentation and debris, not product runtime or build inputs |

**3 · How references are detected: four layers, not one word.**

| Layer | What | How |
|---|---|---|
| **A · identifiers anywhere** | every scanned file, any type, including comments | refused on any occurrence (§5a): `.claude/scripts`; the tooling's file names (`publicdigit-backlog`, `publicdigit-records`, `publicdigit-todo-sync`, `publicdigit-story-new`, `development-status-sync`); and the **identifiers derived from the tooling itself**. The test reads the tooling files with `token_get_all` and collects every declared function name (today `publicdigit_backlog_items`, `publicdigit_backlog_class`, `publicdigit_backlog_status_text`) and every constant prefixed `PUBLICDIGIT_`. **New functions are covered automatically.** Generic constants (`REGISTER`, `GROUPS`, `FINISHED`) are not derived, because they would match unrelated product code (§4) |
| **B · PHP code tokens** | every scanned `.php` file and `artisan` | `token_get_all`. Refused: an `include`, `include_once`, `require` or `require_once` whose operand contains a string token with any `.claude/` path; and any **non-comment** string token containing `.claude/`. This catches `base_path('.claude/…')`, `Process::run('php .claude/…')` and config values. **Comment tokens are ignored by this layer**, which is what allows the existing comment mentions |
| **C · `composer.json` (parsed as JSON)** | `autoload` and `autoload-dev` (`psr-4`, `psr-0`, `classmap`, `files`, `exclude-from-classmap`); `scripts`; `extra.laravel.providers` and `extra.laravel.aliases` | refused: any entry pointing under `.claude/`, or naming a Layer-A identifier. *Observed, not refused:* `autoload.psr-4` maps `EngineeringKnowledge\` → `scripts/lib/EngineeringKnowledge/`. That is the EKS tooling, **not the records tooling**, so it is outside AC-19b. It is reported to PD-Architect as an observation for the boundary check (§13.4 (7)) |
| **D · `package.json` (parsed as JSON)** | `scripts`, `main`, `bin`, `exports`, `workspaces` | refused: any value pointing under `.claude/`, or naming a Layer-A identifier. **Today none of the 30 npm scripts references `.claude/`** (verified 2026-12-14) |

**Service providers and container wiring:**
- `config/app.php` providers, `bootstrap/app.php` `withProviders` / `withCommands`, and any class reference are PHP code, so they are covered by Layers A and B. The tooling declares **no namespace or class** today.
- If it ever declares one, Layer A derives the namespace from the tooling's `namespace` token and refuses it.

**4 · How false positives are avoided:**
- Layer B ignores comment tokens.
- Layer A refuses only the **tooling's** paths and names, **never** the bare word `.claude`.
- Generic constant names are not derived.
- **Negative cases that must pass:**
  - the two **real** comment mentions (`resources/js/locales/platformPositioning.spec.js:1`, `.claude/MEMORY.md`; `app/Contexts/Adjudication/Application/ChallengeRoutedReactionHandler.php:46`, `.claude/plans/…`);
  - a planted comment naming `.claude/sessions/2026-12-14.md`;
  - a planted product constant named `REGISTER`.
- **Not exempt:** an `include` of a non-tooling `.claude/` file (e.g. `.claude/MEMORY.md`) is still **refused** by Layer B. The product must not depend on anything under `.claude/`.

**5 · RED (in a scratch worktree, never the main tree). One planted fault per layer:**

| Fault | Planted in a product file | Layer | Expected |
|---|---|---|---|
| PF-23 | `require '.claude/scripts/lib/publicdigit-backlog.php';` in an `app/` file | B (and A) | RED, naming file and line |
| PF-25 | a call `publicdigit_backlog_items(base_path())` in an `app/` file, no path at all | A, via the **derived** identifier | RED |
| PF-26 | `"files": [".claude/scripts/lib/publicdigit-backlog.php"]` in `composer.json` autoload | C | RED |
| PF-27 | `"records": "php .claude/scripts/publicdigit-records-sync.php --check"` in `package.json` scripts | D | RED |
| PF-28 | a `config/` value `'records_script' => base_path('.claude/scripts/x.php')` | B | RED |
| PF-24 | the scan widened to the bare word `.claude` | — | caught by the negative cases (§4) failing |

**The base is the control:** expected to pass, recorded as a control and **not presented as RED** (§5a).

**6 · GREEN evidence required:**
- the test output on the base;
- **non-vacuity counts printed by the test and asserted:** the files scanned per layer (Layer B ≥ 1,000 PHP files; Layers C and D exactly one file each); the derived identifier list, **non-empty** (the test fails if the tooling files cannot be found, rather than passing on nothing);
- each planted fault's RED output, with the fault reverted afterwards;
- the negative cases passing;
- **one runtime evidence run (evidence pack only, not a permanent test):** in a scratch worktree with `.claude/scripts/` moved aside (never deleted), with no `.env` copied, the application boots (`php artisan list` exits 0) and the GreenfieldCore and Architecture suites run by name. Their results are compared with the baseline by test name. This is the only direct evidence for "the product runs unchanged without `.claude/scripts/`", and it covers the exercised paths only.

**7 · What it proves, and what it does not:**

| It proves | It does not prove |
|---|---|
| no **tracked** product source, configuration, entry point or build manifest **statically** references the records tooling: by path, by the tooling's derived identifiers, by include or require, by composer autoload, scripts or providers, or by npm scripts | **L-1:** references built at run time by string construction (e.g. `'.cla'.'ude/scripts'`). No static test can see them |
| — | **L-2:** references inside untracked or generated files |
| — | **L-3:** values supplied through `.env` (not read, by policy). Only `config/` defaults are checked |
| — | **L-4:** that the product **behaves** identically without the tooling. Only the one-off runtime run of (6) gives evidence, and only for the exercised paths |
| — | **L-5:** anything about the **EKS** tooling (`scripts/lib/EngineeringKnowledge/`, autoloaded by the product). That is a separate boundary question for PD-Architect (the Layer-C observation) |
| — | **the Hexagonal layering inside the product.** That is Deptrac's and the other Architecture tests' job |

**8 · Confirmation:** **PD-Architect confirms** this scope against the dependency rule and the Hexagonal boundary, in particular the proposed root additions (§1), the exclusions (§2) and the EKS observation (L-5). Until then, §13.4 is the implementer's proposal.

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
| G-18 | §13.1 row 11a |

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
| PF-20 | refuse a slice's authorisation while an earlier slice is unmerged → caught by the parallel-slices test (row 11) |
| PF-21 | infer a merge from a matching patch or commit subject → caught by row 11a |
| PF-22 | let the script write a blocker record → caught by AC-17 / N-7 |
| PF-23 | a product file requires `.claude/scripts/lib/publicdigit-backlog.php` → caught by row 12b |
| PF-24 | widen the reverse scan to the bare word `.claude` → caught by §13.4 (4)'s negative cases |
| PF-25 … PF-28 | §13.4 (5): a derived-identifier call, a composer autoload entry, an npm script, a config value |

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
- **AC-17** Register, roadmap, start records and blocker records read-only for the script.
- **AC-18** N-1 … N-10 and G-1 … G-17 pass.
- **AC-19** No product code or database access.
- **AC-19b** No product code, configuration or build file references the records tooling (the reverse direction of AC-19; D-607 (2)). *Wording from PD-Architect's design §5a; adopted by the Principal's ruling, to be confirmed as a criterion with the others.*
- **AC-20** E-10 holds; a qualified DONE is refused.
- **AC-21** Start records (§5) are the only route into IN PROGRESS.
- **AC-22** Least-advanced-slice status; DONE needs every required slice merged (T-12b) or the declared final stage (T-12a).
- **AC-23** Blockers by reference: never unblocked while one remains; recomputed, not restored.
- **AC-24** Audit (R7).
- **AC-25** Merge contract: only visible `--no-ff` merges of the start-record branch set `merged`; everything else → G-18, never inferred.
- **AC-26** Records: start and blocker records are read, never written, by the script; their checks are presence and form only; the register is read as decisions only.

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
| Merges made another way (squash, rebase) leave slices `build accepted` | intended (D-605 (3)): reported by G-18; the Principal decides; the merge practice is stated in each Build Authorisation |
| PDGE's blocker-record edits drift beyond the resolution line | `[blocker-record-rewritten]` |

## 16 · Dependencies

| Dependency | Status |
|---|---|
| Protocol Rev 3 (DRAFT) | the model of this plan; re-checked when issued |
| **PBDIGIT-456** (the post-commit write, plan `aa1a7d7e8`) | separate; AC-12's repository-wide statement can be proven only after it |
| The canonical story format | replaced by the protocol after RV-20261214-04 (D-599 (4)); slices 455-4 and 455-6 use the issued field names |
| Q-455-1a, Q-455-13 | operational use, not building |
| Q-455-12 | G-2 and the `Base` check of start records |
| ~~Q-455-14~~ | settled by D-605 (4) |
| The shared-harness maintainer (protocol §6 question 3) | 455-7 |

## 17 · Questions still with the Principal

| # | Question | Recommendation |
|---|---|---|
| Q-455-1a | Is D-601 (2), as settled by D-603 (2), the commit permission D-599 (6) requires, or is an act amending PDGE's governance act needed? | the Principal and PDGE state it |
| Q-455-9 | Renumber one of each duplicate id (PBDIGIT-355, PBDIGIT-69)? | yes, before operational use |
| Q-455-11 | Accept the records set as listed in §9, now including `docs/publicdigit/records/` (N-2)? It matters only for `[work-without-start]` (G-15) | accept |
| Q-455-12 | The fixed `Allowlist:` form in Build Authorisation effects | accept |
| Q-455-13 | The baseline order decision (drafted by PDGE) | confirm its text |

*(Settled and removed: owners, the apply step, DONE's meaning (D-603); D-604's wording; Q-455-2 and Q-455-10; **Q-455-14: the folder, by D-605 (4); the start-record form, by PD-Architect's confirmation `26b9da6f3`, with N-1 applied**.)*

## 18 · Next actions

1. ~~PD-Architect confirms protocol Rev 3, this plan and the PBDIGIT-456 plan~~: **done** (`26b9da6f3`), with C-1 … C-3 settled by D-605.
2. PDGE prepares the combined R3 commission (two work items, separate authorisations) **for the Principal's approval** (D-605 (5)).
3. PD-Reviewer reviews; **the Principal** decides and authorises slices one by one, starting with **455-1** (R2) and **455-2**.

**Traceability:**
- **Decisions:** D-303 (1), D-423, D-579, D-581, D-585, D-586, D-593, D-598 … D-605, D-607.
- **Design:** the responsibility map and reverse test, `docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md` §5a (`60a82eb66`).
- **Protocol:** Rev 1 `3959f2f29`, Rev 2 `d0e91eab9`, Rev 3 `573d35810`, **Rev 4 `87c68f537`**.
- **PD-Architect's confirmation:** `26b9da6f3` (C-1 … C-3, N-1 … N-4).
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
| **C-1** blocker records | **settled, D-605 (1):** blocker records in `docs/publicdigit/records/blockers/`, written by PDGE; the register holds decisions only | §5.2, §6.2 |
| **C-2** per slice | **settled, D-605 (2):** per-slice T-8 … T-11; no inter-slice ordering in the table; parallel slices not refused | §6.4 |
| **C-3** merges | **settled, D-605 (3):** the `--no-ff` contract; G-18 | §6.5 |
| **N-1** identity | `start-` prefix and a `<seq>` | §5.1 |
| **N-2** records set | `docs/publicdigit/records/` included | §9 |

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

**Revision 3.1, changes against Rev 3.0 (D-605):**

| Rev 3.0 | Rev 3.1 |
|---|---|
| blockers recorded as register effects | **blocker records** (§5.2); the register holds decisions only |
| slice ordering implied by T-11b chaining | **per-slice** T-8 … T-11; T-11b a derived recomputation; parallel slices not refused (§6.4) |
| merges taken from git without a contract | the **`--no-ff` contract** and G-18 (§6.5) |
| start records named `S-…`, folder pending | named `start-…-<seq>` (N-1), in the **settled** folder (D-605 (4)); records folder in the records set (N-2) |

**Also new:** tests 11, 11a – 11c; PF-20 … PF-22; AC-25, AC-26; Q-455-14 closed.

**Revision 3.2 (D-607 (2)):**
- adds AC-19b, the reverse isolation test (§13.1 row 12b), to slice 455-1, beside AC-19, with tier R2;
- adds PF-23 and PF-24;
- records the A-11 evidence: no product reference to the tooling; two real comment mentions of `.claude/`, kept allowed;
- base `e3d2c3dfc`;
- nothing else changes.

**Revision 3.3 (the principal reviewer's finding 1, relayed by PDGE):**
- AC-19b is specified in full in §13.4: what is scanned (with proposed root additions); what is excluded and why; four detection layers, including identifiers derived from the tooling, PHP tokens, the composer and npm manifests, and providers; false-positive control; RED faults PF-23 … PF-28; the GREEN evidence, with non-vacuity counts and one runtime run; and what the test proves and does not prove (L-1 … L-5);
- **an observation for PD-Architect:** the product autoloads the EKS tooling namespace (`EngineeringKnowledge\` → `scripts/lib/`);
- nothing else changes.
