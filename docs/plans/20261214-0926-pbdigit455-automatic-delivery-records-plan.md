# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 2.1**, 2026-12-14: Rev 2.0 aligned to protocol **Revision 2** (D-602; `d0e91eab9`, sha256 `b9586682…075c`; DRAFT, not in force). The mapping is in §20. **Planning only** (D-598 (2), D-599 (2), D-600).
  - **No script, hook, CI or workflow modification. No new commit permissions** (D-599 (6)).
  - It returns to the Principal. PDGE then revises RV-20261214-07, so that **one full R3 independent review** covers the protocol and this plan together (D-599 (5)).
- **Supersedes:** Rev 1.0 (`bcdb10bab`), kept in git history.
  - Rev 2.0 answers the ten points of D-599 (2) and shows conformance with D-600.
  - It takes the protocol draft as input (`docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT.md`, `3959f2f29`; DRAFT, **not in force**).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-455 (ten criteria AC-1 … AC-10; this plan **proposes** AC-11 … AC-18 for confirmation, §13).
- **Also takes in:**
  - **D-601 (2):** only the session holding authority over the records (today PDGE) applies and commits the session-end record updates; every other session only checks and warns. This answers Q-455-1 and Q-455-2;
  - **PD-Architect's boundary review** B-1 … B-6 (`0a36f7e0e`). Each is answered where it applies, and indexed in §19.
- **Base commit:** `d0e91eab9` (`election-flow-updated`).
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

**How to read this plan:**

| § | Content |
|---|---|
| §2 | the assessment of what exists |
| §3 | the D-600 conformance |
| §4 – §12 | D-599 (2) points 1 – 8 |
| §13 – §15 | points 9 – 10 |
| §16 | the dependencies |
| §17 | the questions |

---

## 1 · Objective, and what this plan is not

Project records must stay true without anyone editing stories by hand (D-598 (4)):
- story status lines follow **recorded decision effects**;
- the ordered path and `TODO.md` are **regenerated views**;
- every inconsistency is **visible**.

**The automation keeps the records true. It never decides what the project should do (D-600).**

**Not in this plan:**
- **the post-commit tracked-file write:** PBDIGIT-456 (D-599 (3)), named as a dependency in §16;
- any change to the roadmap's order or scope, or to business scope and priorities (D-599 (6)).

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-598, D-599 (planning) |
| Q3 · Dependency it satisfies | trustworthy status on every row of the ordered path and of `TODO.md` |
| Q4 · Evidence of completion | the confirmed criteria as tests (RED first), the review by tier, the Principal's acceptance |

## 2 · Assessment of the existing scripts, generators and hooks (verified at `3959f2f29`)

| # | Component | What it does | Verdict for this plan |
|---|---|---|---|
| A-1 | `.claude/scripts/lib/publicdigit-backlog.php` | the one classifier. It reads the first status line of each `PBDIGIT-*.md` → open / done / other. Today: open 225 · done 74 · other 2 | **extend** (ES-005.4). It misses legacy forms and drops nothing visibly (AC-1) |
| A-2 | `publicdigit-todo-sync.{sh,php}`, Stop hook | rebuilds `docs/publicdigit/TODO.md` from the **roadmap** and the backlog, only when PublicDigit work happened today. The wrapper reports failure (exit 1) | **extend**; failure visibility already conforms (E-2). **It writes a tracked file at session end in every session** (A-6) |
| A-3 | `development-status-sync.{sh,php}`, Stop hook | rewrites only `<!-- AUTO-STATUS -->` in DEVELOPMENT-STATUS (facts: branch, HEAD, counts). **The wrapper swallows every failure** (`2>/dev/null \|\| true; exit 0`) | **repair** (D-303 (1)); same tracked-file write (A-6) |
| A-4 | `.husky/pre-commit` | lint-staged design check, `… 2>/dev/null \|\| true`, `exit 0`: **never fails**; `--no-verify` documented | **add a read-only check, swallowing nothing.** The existing lint-staged swallowing is not 455's (protocol E-4, G-10) |
| A-5 | `.husky/post-commit` → observations | appends to a **tracked** `.jsonl` after every commit; swept into other commits (E-5, E-6) | **out of scope: PBDIGIT-456** |
| A-6 | the Stop hooks generally (four, `.claude/settings.json`) | run in **every** session: PDGE, PD-Architect, PD-Reviewer, Session A, the KnowledgeOS lanes (E-7). A-2 and A-3 write `TODO.md` and `DEVELOPMENT-STATUS.md` (tracked) from any session | **the main isolation hazard.** `TODO.md` appears in 39 commits and DEVELOPMENT-STATUS in 97 since 2026-12-01, including commits about other subjects (e.g. `e766cf4bc`, `1e440e75f`) |
| A-7 | the register | prose rows. **No `Effect: PBDIGIT-n → …` line exists yet**; one free-text `**Effect:**` (line 2532) names no story | the effect grammar is new (§7) |
| A-8 | the backlog | 301 files. **Two IDs are duplicated** (PBDIGIT-355 and PBDIGIT-69, two files each). Six `PBDIGIT-EPIC-0n` files. Only 2 stories carry `Q1` | an effect naming a duplicated ID is **ambiguous** and must stop (§9) |
| A-9 | the working trees | the main tree is shared by several sessions; 20 worktrees exist | writes must be safe against concurrent sessions in the same tree (§4, §7) |
| A-10 | tests | hermetic, using temporary git repositories: `tests/Unit/Tooling/PublicDigitTodoSyncTest.php` (15), `DevelopmentStatusSyncTest.php` (10) | the house style for every new test |

**Conclusion of the assessment:**
- The parts exist and are extended, **not replaced by a new coordinator** (protocol X-4).
- The X-4 properties are met by **one library plus one entry-point script with modes**:
  - one entry point;
  - idempotent;
  - auditable;
  - recoverable;
  - testable with fakes, because the git and file access sits behind a small interface (§7).
- **The present hazard is not missing automation. It is automation that writes tracked files from every session (A-6).** The revised plan therefore makes **check-only the default everywhere**.

## 3 · Conformance with D-600

> *"Automation may maintain the truth of the project records, but it must never become the authority that decides what the project should do."*

| Automation **may** (D-600) | Where in this plan | Automation **may not** | How it is prevented | Negative test |
|---|---|---|---|---|
| record | the applied effect cites its decision `(D-nnn)` on the status line | decide **scope** | it never edits a story's text beyond the status line; it never creates a story's content (X-3 fills a template from the author's entry) | N-3, N-9 |
| derive | the desired status is a pure function of register + stories (§7) | decide **priority / order** | it never writes the roadmap; the path is **ordered by the roadmap and decisions**, never by the script | N-7 |
| regenerate | `TODO.md` and the generated blocks (§11) | decide **authorisation** | a status changes **only** from an `Effect:` line. Words like "GO", "authorised" or "accepted" in prose are ignored | N-1, N-2 |
| check | consistency, freshness, coverage, template (§9, §10) | decide **acceptance** | `DONE` is set only by an effect; a commit, a green test or a review report never sets a status | N-4, N-5 |
| warn | the warning catalogue (§12) | decide **business rules** | the M/J split (protocol X-2): the script detects only M conditions; it never classifies business meaning | N-6 |
| — | — | **commit** its own decisions | it never stages or commits; it never writes after a commit | N-8 |

**The transition table, the qualifiers and the vocabulary are governance rules.** They are protocol Rev 2 §3.4b's, pending the Principal's act. The script implements them **as data**, and **invents none of them**.

## 4 · D-599 (2) point 1: cross-session working-tree isolation and safe generated-file handling

**Rules (proposed):**
1. **Check-only by default, everywhere.**
   - Every Stop hook, the pre-commit hook and CI run `--check`: read, compare, warn, **write nothing**.
   - **This also changes A-2 and A-3**, which write tracked files from every session today. They become checks that say "the view is stale; run `<command>`".
2. **Writing happens only in the explicit apply step of the records role (protocol Rev 2, EV-10 and EV-11; D-601 (2)).**
   - **EV-10:** every session-end hook, **in every session, PDGE's included**, runs `--check`: it reports and writes nothing.
   - **EV-11:** the records role (today PDGE) runs `publicdigit-records-sync.php --apply` **deliberately**. The computation is automatic; the trigger is the role's act (protocol Y-2).
   - **Why not a hook in PDGE's session:** a script cannot prove which role a session holds (B-3). Rev 2.0's session-claim mechanism is therefore **withdrawn**: a claim would be a declaration that any session could make. It returns only if the Principal later wants it and a proof of role exists.
   - **Dependency:** protocol §6 question 2 (the Principal confirms this reading of D-601 (2)). The plan follows the protocol's recommendation.
3. **No foreign changes overwritten (G-7).**
   - Before writing a file, `--apply` refuses if the file has uncommitted changes that it did not produce itself.
   - Its own last-written content hash is kept **outside the tracked tree**, in `$(git rev-parse --git-dir)/publicdigit-records/state.json`. It is per worktree, never committed, and can never be swept into a commit.
   - On refusal: `[foreign-change]`, naming the file. Nothing is written.
4. **Atomic writes:** a temporary file in the same directory, then `rename`.
5. **The precondition is re-read under a lock** (§7).
6. **Write set, closed and enumerated:**
   - the status line of a named story;
   - the blocks between `AUTO-PATH` / `AUTO-STATUS` markers;
   - `TODO.md`.

   **Nothing else, ever.** The roadmap and the register are **read-only** to the automation.
7. **Worktrees:** the script uses `--root` (the current worktree) and its own git directory, so worktrees never share state or a lock.

## 5 · Point 2: who may generate, update and commit project records

**D-601 (2) decides the principle:** the session holding authority over the records, today PDGE, applies and commits; every other session checks and warns.

**D-599 (6) still requires** that any **new commit permission** be granted by a separate Principal governance act. PDGE's current act covers only its own surface (protocol E-9). **Whether D-601 (2) is that act, or one is still needed to amend PDGE's act, is for the Principal and PDGE to state (Q-455-1a).** This plan assumes nothing.

| Act | Who | Building and testing (needs no permission) | In operation |
|---|---|---|---|
| Write an `Effect:` line in the register | PDGE (the only manual step, D-598 (1)), **in the row holding the Principal's verbatim provenance** (B-4) | — | as today |
| Run `--check` | every session; every hook; CI | yes | yes: reads only |
| Run `--apply` (status lines, views) | **the records role only** (D-601 (2)), by the deliberate apply step EV-11, never by a hook | tests; a dry run on a copy | once the commit permission of Q-455-1a exists |
| Commit the written files | the same session, by explicit path; the staged diff inspected (D-586) | — | same condition |
| Write a story's content | the authoring role (protocol §3.2) | — | unchanged; `--new-story` only fills the template (§9) |
| Own the scripts / own the shared hook configuration (B-3) | **protocol §3.7, proposed, not ruled** (its §6 question 1): the scripts' code → PD-Implementation-Engineer, their rules → PDGE; the shared hook configuration (`.claude/settings.json`, `.husky/*`, CI) → the Principal, with changes cleared before planning and the other lanes informed | — | **dependency:** 455-6 is not planned in detail until question 1 is ruled |

**Consequence:** every slice can be built and tested without any new permission. Until the operational condition holds, the process runs check-only. That already makes staleness visible.

## 6 · Point 3: complete work-item status transitions and their evidence (protocol Rev 2 §3.4b)

**The model is the protocol's, not this plan's.** The plan implements protocol Rev 2 §3.4b **as data**: one constant table of T-1 … T-15, one vocabulary, one qualifier list. If the protocol changes, one reviewed edit changes the data. **Rev 2.0's own qualifier list and table are withdrawn.**

| Element | From the protocol | How the script uses it |
|---|---|---|
| Statuses | PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED | the only values an effect may set (G-4) |
| Qualifiers | `design` · `plan` · `build` · `design accepted` · `plan accepted` · `build accepted` · `merged`, in parentheses after AUTHORISED, IN PROGRESS or BLOCKED | the status line becomes `**Status:** IN PROGRESS (design accepted) · <detail> (D-nnn)` |
| **DONE carries no qualifier** (E-10, Y-3) | `DONE (design)` would classify as done and hide unbuilt work | an effect `→ DONE (…)` is **refused** (`[malformed-effect]`, G-4). A story line reading `DONE (…)` is reported (`[qualified-done]`); **E-10 becomes a regression test** (§13) |
| Effect grammar | `Effect: PBDIGIT-n → STATUS (qualifier)` for stories; `Effect: path <row> → PBDIGIT-n, after <row>` for the path (§3.4a) | parsed exactly; anything else naming a story or row → G-4 |
| Recorded transitions | T-1, T-2, T-4, T-5, T-7, T-8, T-10, T-12 … T-15: from a register row with an effect line | applied at EV-11 only along the table; anything else → `[transition-refused]` (**G-12**) |
| **Derived transitions** | T-3, T-6, T-9 (the first commit naming the story after the stage's authorisation) and T-11 (the merge), **computed from git** | computed at EV-11 and at check time. **Nothing is written after a commit** (X-1). See the two rules below |

**Rule for derived transitions (the implementer's proposal; the protocol does not fix it):** "a commit naming the story" means a commit whose subject carries `(PBDIGIT-n)` **and** which changes at least one path outside the **records set**.
- **The records set:** the register, `docs/publicdigit/backlog/`, `DEVELOPMENT-STATUS.md`, `TODO.md`, the roadmap, `docs/publicdigit/governance/`, `docs/publicdigit/reviews/`, `.claude/sessions/` and the `CONTEXT` files.
- **Why:** records commits carry story ids too. All of today's commits naming PBDIGIT-455 are documentation; PDGE's records commits among them would otherwise set IN PROGRESS by accident.
- **Plans and design documents are work, not records.** **(Q-455-11.)**

**T-9 "inside the allowlist":**
- A Build Authorisation's allowlist is prose today (B-5).
- So T-9 is derived only when the allowlist is given in a fixed form in the authorising row: a fenced list of paths after `Allowlist:`.
- Otherwise the transition is **not derived** and `[allowlist-unreadable] D-nnn` is reported. The script never guesses scope. **(Q-455-12.)**

**Legacy statuses** (e.g. `ACCEPTED`, lower-case words) stay readable (AC-1). An effect on such a story is checked against the table **from the story's classified state**: open → treated as AUTHORISED with no qualifier; done → DONE. Anything that does not fit is refused (G-12), never forced. **(Q-455-3, unchanged.)**

## 7 · Point 4: event identity, idempotency, concurrency and recovery

| Property | Design |
|---|---|
| **Event identity** | an effect is identified by `(D-number, story id, ordinal within the row)` plus a hash of its normalised text. The applied status line carries `(D-nnn)`, so every applied state is auditable back to its decision |
| **Derivation, not a ledger** | the desired status of each story = the latest effect, by D-number, that passes the transition table. `--apply` writes only differences. **No event log is needed for correctness**; the state file (§4) only records hashes for the foreign-change check |
| **Idempotency** | a second run produces no change and no diff (AC-2) |
| **Ordering** | by D-number, never by file position (planted fault PF-3) |
| **Rewritten history** | an effect whose text in an **existing** D-row differs from the previous commit → `[effect-rewritten] D-nnn` (the register is append-only); nothing is applied for that row until PDGE resolves it |
| **Concurrency** | an exclusive `flock` on `$(git-dir)/publicdigit-records/lock`. A second `--apply` waits up to N seconds, then exits with `[locked]`, without writing. Under the lock the file hash is re-read and compared with the hash read during derivation; a mismatch aborts that file (`[changed-under-us]`) |
| **Recovery** | atomic rename: a crash leaves either the old or the new file. Stray temporary files of an earlier crash are removed on the next run and reported (`[recovered]`). Re-running is always safe, because it is idempotent |
| **Testable with fakes** | a small `RecordsRepository` (read file, write atomically, git last-commit time, git status of a path) with a real and an in-memory implementation; the decision logic is pure functions |

## 8 · Point 5: commit and session-end processing

| Trigger | Mode | What it does | Writes? |
|---|---|---|---|
| **Pre-commit** (`.husky/pre-commit`, R3) | `--check --staged` | warns on: a missing work-item ID (read from the message only in `commit-msg`; see Q-455-5); a staged story failing template validation; a staged register row with a malformed effect; pending (unapplied) effects for staged stories. **Never blocks** in the first phase (exit 0 with visible stderr; the hook cannot "exit 1 non-blocking", so it prints a WARNING banner). **It does not swallow its own failure:** a crash prints `CHECK FAILED` | **no** |
| **Post-commit** | none from 455 | **nothing.** Writing after a commit is forbidden (protocol X-1); the existing writer is PBDIGIT-456 | no |
| **Session end, every session, PDGE's included** (EV-10; Stop hooks) | `--check` | all consistency checks; one summary line plus warnings; exit 1 on warnings (non-blocking, visible); exit 0 when clean. The existing todo-sync and status-sync become checks (§4 (1)) | **no** |
| **The apply step** (EV-11), run deliberately by the records role | `--apply`, then a report | applies the effects, derives T-3 / T-6 / T-9 / T-11, and regenerates the path and TODO. It **lists the written files**; the role inspects them and commits by explicit path. **The script never stages or commits** (N-8) | yes, the write set of §4 (6) |
| **CI** (R3) | `--check` | the same checks; reports | no |

## 9 · Point 6: story-template validation and missing-story detection

**Template validation:**
- **Which stories are checked:** a story file **added or changed after the template is in force** (the date the Principal issues the format), against the required fields. Stories that are unchanged since are exempt (Stage 3c §8: no bulk migration). This avoids 299 legacy warnings.
- **The checks — presence and form only (B-5):** the title form; one status line from the vocabulary; the fields Owner, Business objective, Q1 – Q4, Dependencies, Acceptance criteria and Implementation conditions; and, if the format adds it (Q-455-4), Next actor.
  - Form checks include: a cited `D-nnn` exists in the register; a cited `PBDIGIT-n` exists.
  - **Whether an answer is true or adequate is judgement (J)**, for PDGE and the reviewer. The script never claims it.
- **The result:** `[template] <file>: missing <field>` (G-3).

**New stories (protocol X-3):**
- `--new-story <entry.yaml>` fills the template from the author's structured entry, takes the next free ID, validates it, and writes **one new file** with status PROPOSED.
- It writes no substance of its own.
- It never commits.

**Missing and ambiguous story detection (all M conditions):**

| Code | Condition |
|---|---|
| `[unknown-story]` | an effect, a roadmap row or an ordered-path row cites a PBDIGIT id with no file |
| `[duplicate-id]` | two files share an id: **PBDIGIT-355 and PBDIGIT-69 today**. An effect naming such an id is **not applied** |
| `[unreadable-status]` | a story without a readable status line: PBDIGIT-31 and PBDIGIT-63 today |
| `[orphan-commit-id]` | (check only) a commit subject cites an id with no file |

## 10 · Freshness and journey coverage (AC-6, AC-7; unchanged in substance)

- **Freshness:** the roadmap's last commit time is compared with the last commit that added a `D-nnn` row, and with the newest journey-tagged story → `[roadmap-stale]`.
- **Journey coverage:** a story whose `Q1` names Membership, Newsletter or Forum but which no roadmap row cites → `[journey-uncovered]`.
- **Stories without `Q1`** are counted visibly (`[journey-unknown] 299 stories`), never silently ignored (Q-455-7).
- **The roadmap is never written** (X-6); a stale roadmap is only reported.

## 11 · Point 7: Development Status and TODO generation

**DEVELOPMENT-STATUS: the path follows protocol Rev 2 §3.4a. B-1 is accepted.**
- **Order is a copy of recorded effects.** Each path row's position changes only through a decision's effect line naming that row, e.g. `Effect: path 1.7 → PBDIGIT-454, after 1.6`.
  - The generator replays those effects in D-order to obtain the row list.
  - It **never sorts, ranks or reorders** (N-7).
  - **Story authors never set a path position**; the story template has no such field.
- **To start,** the current path's order is taken once from DEVELOPMENT-STATUS as it stands. That needs **one baseline decision whose effect lines record today's order**, written by PDGE from the Principal's words (§3.3a). **The script does not infer a baseline (Q-455-13).**
- **Story rows** sit inside `<!-- AUTO-PATH:BEGIN/END -->`, with status and qualifier, the authorising decision, blockers, and the ***recommended next actor: a recommendation, not an assignment*** (B-6).
- **Rows that are not stories** (re-reviews, rulings) sit inside `<!-- AUTO-PATH-STEPS:BEGIN/END -->`. They are hand-maintained by PDGE from recorded events. The generator **only copies them into position** and never edits their cells.
- **A story no decision has placed** is listed under "not placed on the path". It is never given a position by default.
- **Judgement text** stays outside the markers.
- **Checks:**
  - a path effect naming a missing story or row → `[unknown-story]` / `[unknown-row]` (G-4);
  - a journey story not placed → `[journey-uncovered]`.

**`TODO.md`:**
- Fully generated, per journey step: authorised, proposed (awaiting a decision), blocked (with the dependency), and the next step and actor (AC-5).
- Every unreadable story is listed under "needs attention", never dropped.
- No wall-clock time is written, so the file changes only when a source changes.

**Who writes them** in operation: §5 (`--apply` by the authorised role). Hooks only report staleness.

## 12 · Point 8: visible failures and the initial warning-only policy

**One warning format** (stderr):
```
PBDIGIT-455 WARNING [<code>] <file | D-nnn | PBDIGIT-n>: <what> — <what to do>
```

**Codes:**

| Group | Codes |
|---|---|
| parsing | `unreadable-status`, `duplicate-id`, `template` |
| effects | `malformed-effect`, `unknown-story`, `unknown-row`, `unknown-decision`, `effect-conflict`, `qualified-done`, `refused-beyond-status-line`, `not-authorised-for-stage`, `outside-allowlist`, `allowlist-unreadable`, `report-hash-mismatch`, `transition-refused`, `effect-rewritten`, `effect-without-provenance`, `status-disagrees`, `pending-effect` |
| views | `view-stale`, `roadmap-stale`, `journey-uncovered`, `journey-unknown` |
| safety | `foreign-change`, `locked`, `changed-under-us`, `recovered` |
| commit | `orphan-commit-id` |
| errors | `CHECK FAILED` (the script itself failed) |

**Exit codes:**

| Exit | Meaning |
|---|---|
| 0 | clean |
| 1 | warnings, or a refused write |
| 3 | the script itself failed (an internal error) |

**Exit 2 is never used by a hook**, because it would block stopping.

**Policy, first phase: warning-only everywhere.**
- The Stop hooks print and exit 1 (non-blocking).
- Pre-commit prints a banner and exits 0.
- CI reports through a **non-required** job, or `continue-on-error`.
- **No failure is swallowed** (D-303 (1)); a crash is reported as `CHECK FAILED` with its reason.
- **Making any check blocking is a separate Principal decision** (G-10, AC-9).

## 13 · Point 9: strict TDD slices, including negative tests

**Every slice:**
- RED first, failing on the named assertion. A stub that exits 0 and writes nothing is used where the script does not yet exist, so the RED is behavioural.
- Then GREEN, then regression (`tests/Unit/Tooling/` in full; the Architecture suite by name against baseline, in a worktree), then planted faults.
- An evidence pack.
- **Tests run only in a worktree, never in the main tree.**

| Slice | Content | Criteria | Files (allowlist) | Tier → review |
|---|---|---|---|---|
| **455-1** | parse and diagnose; status-sync wrapper made visible; **records-tooling isolation fitness test** | AC-1, AC-9 (wrapper), AC-19 | `lib/publicdigit-backlog.php` · `development-status-sync.sh` · tests · `tests/Architecture/RecordsToolingIsolationTest.php` | **R2 → full** (the fitness test is R2) |
| **455-2** | effect engine: grammar, transitions, derivation, `--apply` with foreign-change guard, lock, atomic write, recovery; `--check` | AC-2, AC-3, AC-10, AC-11 … AC-14 | new `lib/publicdigit-records.php` · new `publicdigit-records-sync.php` · tests | R1 → light |
| **455-3** | checks: freshness, journey coverage, template validation, missing / duplicate ids | AC-6, AC-7, AC-15 | the same files · tests | R1 → light |
| **455-4** | views: `AUTO-PATH`, `TODO.md` per step; todo-sync and status-sync become check-only in hooks | AC-4, AC-5, AC-11 | the same · `publicdigit-todo-sync.{sh,php}` · `development-status-sync.php` · `DEVELOPMENT-STATUS.md` (markers only) · tests | R1 → light |
| **455-5** | `--new-story` template filling (X-3) | AC-16 | new `publicdigit-story-new.php` · tests | R1 → light |
| **455-6** | triggers: Stop hooks (settings.json, R2), pre-commit check (R3), CI report job (R3) | AC-8, AC-9, AC-12 | `.claude/settings.json` · `.husky/pre-commit` · new `.github/workflows/publicdigit-records-check.yml` · new `publicdigit-records-sync.sh` · tests | **R3 → full review + Principal approval + risk acceptance** |

**Overall tier: R3.** Classifier run on all paths above, 2026-12-14.

**Proposed new criteria** (the implementer proposes; **PDGE or the Principal confirms**, D-581):
- **AC-11 Isolation:** hooks and CI never write; `--apply` refuses a file with foreign uncommitted changes.
- **AC-12 No commit act:** the automation never stages or commits, and writes nothing after a commit.
- **AC-13 Transitions:** only approved transitions are applied; others are refused visibly.
- **AC-14 Robustness:** idempotent; serialised by a lock; atomic; recoverable after an interrupted write.
- **AC-15 Validation:** new or changed stories are validated against the issued template; unknown and duplicate ids are detected.
- **AC-16 New stories:** the template is filled from the author's entry only; nothing is invented; the result is PROPOSED.
- **AC-17 Read-only sources:** the register and the roadmap are never written.
- **AC-18 D-600:** the negative suite N-1 … N-10 and the G-1 … G-13 suite pass.
- **AC-19 Isolation from the product:** the fitness test proves the records tooling reads no product code and no product database.
- **AC-20 E-10:** the E-10 regression holds, and a qualified DONE is refused.

**Negative tests** (each must stay green, and each has a planted fault proving it can fail):

| # | The automation must **not** … | Planted fault |
|---|---|---|
| N-1 | change a status from prose ("GO", "authorised", "accepted") without an `Effect:` line | PF-6: infer from words |
| N-2 | apply a malformed effect, or an effect naming a duplicated id (PBDIGIT-355) | PF-8: first-match on a duplicate |
| N-3 | change any byte of a story outside its status line | PF-2: rewrite the whole file |
| N-4 | change a status because of a commit, a test result or a review file | PF-9: commit-subject trigger |
| N-5 | set DONE without an acceptance effect, or apply a refused transition (CLOSED → AUTHORISED) | PF-10: skip the table |
| N-6 | classify business meaning (no keyword-based "scope change" detection exists) | code review plus a test that the J conditions produce no output |
| N-7 | write the roadmap or the register | PF-11: "fix" the roadmap order |
| N-8 | run `git add` / `git commit`, or write in a hook, check mode or after a commit | PF-7: `git add`; PF-12: hook in apply mode |
| N-9 | overwrite a file with another session's uncommitted change | PF-13: skip the hash check |
| N-10 | lose an update under two concurrent `--apply` runs, or leave a half-written file after an interruption | PF-14: no lock; PF-15: write in place |

Plus the faults carried over from Rev 1.0: PF-1 (silent drop), PF-3 (file-order application), PF-4 (writes outside the markers), PF-5 (`|| true` wrapper).

**One negative test per stop condition (D-602 (2); protocol §3.6).**
- Every **M** condition has a test that **plants it and expects the named warning, with nothing written**.
- Every **J** condition has a test that the automation **stays silent and decides nothing**: it emits no classification and changes no record.

| G | M/J | Planted situation (fixture) | Expected | Slice |
|---|---|---|---|---|
| G-1 | M | a commit naming PBDIGIT-n while the story is PROPOSED | `[not-authorised-for-stage]`; no status change | 455-2 |
| G-2 | M | a commit touching a path outside the machine-readable allowlist of the story's Build Authorisation | `[outside-allowlist]` (check only) | 455-6 (`--staged`) and 455-2 (derived T-9 refused) |
| G-3 | M | a new story without Q2, and one citing a non-existent D-number | `[template]` naming the field; `[unknown-decision]` | 455-3 |
| G-4 | M | a malformed effect; an effect naming a missing story; one naming a missing path row; `→ DONE (design)`; an unknown qualifier; an effect in a row **without verbatim provenance** | the matching G-4 code; nothing applied | 455-2 |
| G-5 | M | two effects of the same D-row conflicting on one story; a status line disagreeing with its latest effect | `[effect-conflict]`; `[status-disagrees]` | 455-2 |
| G-6 | M | an effect that would need a change outside the status line, e.g. a story with two status lines; a path effect altering a row's cells | `[refused-beyond-status-line]`; nothing written | 455-2 / 455-4 |
| G-7 | M | the target story modified by "another session" (uncommitted, not by the script) | `[foreign-change]`; that file untouched | 455-2 |
| G-8 | M | a review report under `docs/publicdigit/reviews/` whose recorded hash does not match | `[report-hash-mismatch]` (only where a hash is recorded; presence and form) | 455-3 |
| G-9 | **J** | a register row whose prose says "the order changes" or "new rule", with **no** effect line | **no output and no change**: the automation does not detect business meaning | 455-2 |
| G-10 | M | a check that fails (a fault-injected parser) | `CHECK FAILED`, visible; exit 3; the commit or session **not blocked** (warning-only) | 455-6 |
| G-11 | **J** | a commit by any role touching any path, with no allowlist | **no judgement** about role permissions; at most G-2 when an allowlist exists | 455-6 |
| G-12 | M | an effect `CLOSED → AUTHORISED (plan)`; an effect `PROPOSED → IN PROGRESS (build)` | `[transition-refused]`; nothing applied | 455-2 |
| G-13 | **J** | an effect whose provenance text does not mention the story | **applied if well-formed**: the script **never** compares meaning. Whether the effect follows from the words is PDGE's and the review's (§3.3a (4)); the test proves the script makes no such call | 455-2 |

**Regression E-10.** A fixed test running the **real** classifier on the protocol's eight E-10 lines:
- `AUTHORISED (design)`, `AUTHORISED (build)`, `IN PROGRESS (design accepted)`, `IN PROGRESS (build accepted, not merged)` and `BLOCKED (plan)` must stay **open**;
- `DONE · accepted` and `CLOSED · superseded` must stay **done**;
- `DONE (design)` is pinned as **done**, which is the reason DONE may carry no qualifier, together with the G-4 refusal of a qualified DONE.

If a later change makes `DONE (design)` open, the test fails and the rule is re-examined in review. **It is not silently relaxed.**

**Architecture fitness: the records tooling never reads product code or product databases** (D-602 (2); B-3's finding of today's state).
- **File:** `tests/Architecture/RecordsToolingIsolationTest.php` (**R2**; added to slice 455-1, which raises 455-1 to **R2 → full independent review**).
- **Scope:** a static scan of `.claude/scripts/lib/publicdigit-*.php`, `.claude/scripts/publicdigit-*.{php,sh}` and `.claude/scripts/development-status-sync.{php,sh}`.
- **Refused:**
  - a database connection (`PDO`, `pg_connect`, `mysqli`, `DB::`, `artisan`, `psql`);
  - framework or product code (`Illuminate\`, `App\`, `vendor/autoload.php`, `bootstrap/app.php`);
  - environment secrets (`.env`);
  - **reading file contents under `app/`, `database/`, `routes/` or `config/`** (`file_get_contents`, `file(`, `fopen` or `glob(` with such a path).
- **Allowed:** path **names** in git queries. Today's `PUBLICDIGIT_ROOTS` in `publicdigit-todo-sync.php:33` lists `app/` only to read `git status` names, which is allowed and named in the test as such.
- **RED:** shown with a planted read (PF-16, `file_get_contents('app/…')` in a scratch copy). Base itself is expected to pass, as a control; **a passing base is recorded honestly, not presented as RED.**


**Operational dry run** (before any switch-on):
- `--apply` on a **copy** of the repository at the then-current HEAD;
- the evidence lists every file that would change, and every warning by code and count;
- the Principal sees the volume before 455-6 is authorised.

## 14 · Point 10: independent review and the Principal's acceptance criteria

| Stage | Review (D-585) | The Principal |
|---|---|---|
| This plan, together with the protocol | **one full R3 independent review** (RV-20261214-07, revised by PDGE; read-only; reports to the Principal) | approves the plan with explicit risk acceptance; answers Q-455-1 … Q-455-9; confirms AC-11 … AC-18 |
| Each slice | a Build Authorisation (D-579) naming plan revision, base commit, allowlist, tier, tests and permitted operations; the slice review by its tier (455-1 … 455-5 light; 455-6 full) | accepts each slice on evidence (EP-02). **The implementer never accepts its own work** |
| **Operational switch-on** (any `--apply` in the real tree; any hook going live) | — | **a separate Principal act**, naming the role permitted to apply and commit (§5). **Without it the process runs check-only** |

**Acceptance evidence per slice, for the Principal:**
- RED output failing for the intended reason;
- GREEN output;
- regression by name;
- the planted-fault table, each fault caught;
- the dry-run report (from 455-2 on);
- a statement of what was not run;
- the commit refs.

## 15 · Risks

| Risk | Mitigation |
|---|---|
| Check-only by default feels "less automatic" than D-598 asked | the derivation and writing are fully automatic; only the **trigger** of a write is a deliberate act of the authorised role, because nobody may commit the result otherwise (§5; D-599 (6)). Staleness is visible from the first slice |
| Hooks that write today (A-2, A-3) are turned into checks, so views go stale until someone applies | the warning names the command; PDGE applies when recording. The Principal may later permit apply-at-session-end for PDGE (Q-455-2) |
| Warning volume (freshness after nearly every decision; legacy stories) | stable codes, one summary line, legacy exemption from template checks, the dry-run volume shown first |
| A transition table that is wrong blocks real decisions | refusal is a warning, never a silent drop; the table is data, changed by one reviewed edit |
| The format is not issued, or changes after RV-04 | slices 455-1 and 455-2 are format-independent; the field names sit in one constant |
| `--no-verify` skips the pre-commit check | CI is the backstop (protocol X-5) |

## 16 · Dependencies

| Dependency | Affects | Status |
|---|---|---|
| **PBDIGIT-456**, the post-commit tracked-file write (D-599 (3)) | 455-6. Its pre-commit and hook tests assume that **no** hook writes tracked files after a commit; until 456 lands, the repository-wide statement of AC-12 cannot be proven, only 455's own part | proposed; separate authorisation |
| **The canonical story format** (Stage 3c Rev 2 §4, under RV-20261214-04; to be replaced by the protocol, D-599 (4)) | 455-3 (template fields, `Q1`), 455-4 (next actor), 455-5 (the template) | **455-1 and 455-2 are independent of it** |
| **The protocol, Revision 2** (DRAFT, D-602; `d0e91eab9`) | the transitions T-1 … T-15, the qualifiers, §3.3a, §3.4a, EV-1 … EV-11 and G-1 … G-13 are this plan's acceptance input (§20); once issued, the plan is re-checked against the issued text | not in force |
| **Protocol §6 question 1:** the owners | 455-6 (shared hooks, CI) | open with the Principal; the plan follows the recommendation |
| **Protocol §6 question 2:** the deliberate apply step | §4 (2), §8 | open; the plan follows the recommendation (check-only hooks; EV-11) |
| **Protocol §6 question 3:** DONE means the whole story | §6, the E-10 regression, G-4 | open; the plan follows the recommendation |
| **A Principal act on apply-and-commit authority** (§5) | operational use only, not building | not yet requested |
| **PD-Architect's boundary review** (D-599 (1)) | B-1 … B-6 | **filed** (`0a36f7e0e`); answered in this revision (§19) |

## 17 · Questions for the Principal

**Rev 1.0's questions, re-stated:**

| # | Question | Recommendation |
|---|---|---|
| Q-455-1 | Who applies and commits? | **answered by D-601 (2)**: the records-authority session (today PDGE); every other session checks and warns |
| Q-455-1a | Is D-601 (2) itself the governance act granting PDGE the commit permission for script-written records (D-599 (6)), or must PDGE's act be amended? | the Principal and PDGE state it; this plan assumes nothing |
| Q-455-2 | *(withdrawn in Rev 2.1: the session-claim mechanism is dropped; protocol §6 question 2 asks the same)* | — |
| Q-455-3 | Approve **the effect grammar** of §6 (story and path effects) and **the legacy mapping**; the vocabulary, qualifiers and T-1 … T-15 are the protocol's. Note: D-601's line `→ AUTHORISED (planning only)` uses a qualifier not on the protocol's list (`plan`), so it would be refused (G-4) | approve; PDGE writes future effects in the grammar; earlier lines are corrected by new rows (§3.3a (5)), never rewritten |
| Q-455-4 | Add **Next actor** (advisory) to the format? **Path position is withdrawn** (B-1: order is recorded from decisions, never set by a story field) | yes, Next actor only |
| Q-455-5 | The work-item-ID check needs the commit message, so it runs in a `commit-msg` hook. Add that hook (R3) or leave it to CI? | CI only in the first phase; fewer hooks |
| Q-455-6 | Path rows that are not stories stay hand-written outside the markers? | yes |
| Q-455-7 | Accept that 299 stories have no journey step, with a visible count? | yes |
| Q-455-8 | Confirm AC-11 … AC-18 as criteria (D-581)? | confirm |

**New in Rev 2.0:**

| # | Question | Recommendation |
|---|---|---|
| Q-455-9 | The duplicate ids PBDIGIT-355 and PBDIGIT-69: renumber one of each (a records act), or keep them and let effects on them be refused? | renumber, by PDGE on instruction, before 455-2 goes operational |
| Q-455-10 | *(moved to protocol §6 question 1)* | — |
| Q-455-11 | Derived transitions count only commits that change a path **outside the records set** (§6). Accept the records set as listed? | accept |
| Q-455-12 | A Build Authorisation's allowlist in a fixed `Allowlist:` form, so that T-9 and G-2 can be derived; otherwise they are not derived, only reported | accept; PDGE writes future Build Authorisations in that form |
| Q-455-13 | A one-time **baseline decision** whose path effects record today's order, so the generator has a recorded order to copy (§11) | accept; PDGE drafts it from the current path, and the Principal confirms it |

## 18 · Next actions

1. PDGE records Rev 2.0 and revises RV-20261214-07 to cover the protocol and this plan together (D-599 (5)), after PD-Architect's findings.
2. **The Principal:**
   - commissions the full R3 review;
   - then rules on Q-455-1 … Q-455-9 and AC-11 … AC-18;
   - approves with risk acceptance;
   - issues a Build Authorisation for **455-1** (and **455-2** once Q-455-3 is ruled).
3. Session A builds each authorised slice test-first and hands it to review. **No hook goes live before the separate operational act** (§14).

**Traceability:**
- **Decisions:** D-303 (1), D-423, D-579, D-581, D-585, D-586, D-593, D-598, D-599, D-600.
- **Stories:** PBDIGIT-455; PBDIGIT-456 (dependency).
- **Protocol:** DRAFT `3959f2f29` (§3.5, §3.6, §4 (a)–(d), X-1 … X-6, E-1 … E-9). Stage 3c Rev 2 (`a327c3092`); RV-20261214-04; RV-20261214-07 (draft).

**Revision history:**
- **Rev 1.0** (`bcdb10bab`): five slices against AC-1 … AC-10.
- **Rev 2.0:**
  - the assessment (§2);
  - D-600 conformance (§3);
  - the ten points of D-599 (2);
  - check-only by default;
  - the transition table;
  - identity, concurrency and recovery;
  - template filling (X-3);
  - six slices;
  - the negative suite;
  - proposed AC-11 … AC-18;
  - Q-455-9.

## 19 · PD-Architect's findings and where they are answered (`0a36f7e0e`)

| Finding | Answer | § |
|---|---|---|
| **B-1** MAJOR: three sources of order | **accepted.** The per-story path position is withdrawn. Order is recorded in a hand-maintained, decision-cited list that the generator copies; non-story rows sit in their own markers | §11; Q-455-4 |
| **B-2** MAJOR: incomplete transitions | **accepted.** The table now gives evidence, record and writer per change, plus stage qualifiers (`planning`, `design`, `build`, `accepted`, `merged`). The events setting IN PROGRESS (the Build Authorisation) and CLOSED are named; anything else is refused (M) | §6; Q-455-3 |
| **B-3** MODERATE: harness owner; session role | **accepted.** Rev 2.1: no hook applies in any session; the apply step is EV-11, run deliberately by the records role (the session-claim mechanism of Rev 2.0 is withdrawn). The owners follow protocol §3.7, open as its §6 question 1 | §4 (2), §5, §16 |
| **B-4** MODERATE: the effect line is unprotected | **accepted, in the part a machine can do:** `--check` warns `[effect-without-provenance]` when an effect line's register row has an empty provenance (source) cell. **Whether the effect follows from the Principal's words is J:** for PDGE, and for the R3 review to sample. The script never judges it | §5, §12 |
| **B-5** MODERATE: checks worded as judgement | **accepted.** All template and authorisation checks are stated as presence and form checks; adequacy is J | §9 |
| **B-6** MINOR: next actor advisory | **accepted.** The generated column is labelled advisory, and assigns nothing | §11 |

**Revision 2.0, final changes:** D-601 (2) and B-1 … B-6 incorporated; base `0a36f7e0e`.

## 20 · Conformance with protocol Revision 2 (D-602 (2))

| D-602 (2) asks for | Protocol Rev 2 | This plan |
|---|---|---|
| The event and status model | §3.4b T-1 … T-15; the qualifiers; **DONE never qualified** (E-10, Y-3); §3.5 EV-1 … EV-11 | §6 (data, not invention); the derivation rules for T-3 / T-6 / T-9 / T-11 (Q-455-11, Q-455-12); the E-10 regression and the qualified-DONE refusal (§13, AC-20) |
| Effect-line provenance | §3.3a; G-12, G-13 | effects only in rows with a verbatim provenance cell (G-4, `[effect-without-provenance]`); corrections are new rows; `[effect-rewritten]` (§7); G-12 refusal; **G-13 left to judgement**, tested as "the script makes no call" (§13) |
| Shared-working-tree safety | X-1; EV-10 check-only everywhere; EV-11 the explicit apply step | nothing after a commit; check-only hooks in every session; `--apply` only at EV-11; foreign-change guard, lock and atomic writes (§4, §7, §8). **PBDIGIT-456** removes the existing post-commit write (§16; plan `aa1a7d7e8`) |
| Ownership | §3.7, proposed; §6 question 1 open | §5; a dependency in §16; 455-6 waits for it |
| Test requirements | a negative test per G; E-10 as a regression; the architecture fitness check | §13: the G-1 … G-13 table, the E-10 test, `RecordsToolingIsolationTest` (AC-19) |
| Path order | §3.4a: a copy of recorded effects; authors never set a position | §11; the baseline decision (Q-455-13); N-7 |

**Open with the Principal, and planned to the protocol's recommendation:** protocol §6 questions 1 (owners), 2 (the deliberate apply step) and 3 (DONE means the whole story). They are listed as dependencies in §16.

**Revision 2.1:**
- base `d0e91eab9`;
- the session-claim mechanism withdrawn;
- Rev 2.0's own qualifier table replaced by the protocol's T-1 … T-15;
- the path order made a copy of recorded effects;
- the G-1 … G-13 negative suite, the E-10 regression and the fitness test added;
- Q-455-11 … Q-455-13 added.
