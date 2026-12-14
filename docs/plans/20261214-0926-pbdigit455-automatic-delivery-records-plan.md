# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 2.0**, 2026-12-14. **Planning only** (D-598 (2), D-599 (2), D-600).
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
- **Base commit:** `0a36f7e0e` (`election-flow-updated`).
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

**The transition table (§6) and the status vocabulary are governance rules.** This plan **proposes** them; the script implements whatever the Principal approves, as data. **The script does not invent them.**

## 4 · D-599 (2) point 1: cross-session working-tree isolation and safe generated-file handling

**Rules (proposed):**
1. **Check-only by default, everywhere.**
   - Every Stop hook, the pre-commit hook and CI run `--check`: read, compare, warn, **write nothing**.
   - **This also changes A-2 and A-3**, which write tracked files from every session today. They become checks that say "the view is stale; run `<command>`".
2. **Writing happens only in the records-authority session (D-601 (2)).** `publicdigit-records-sync.php --apply` writes. Two triggers:
   - the session-end hook of **the session holding records authority** (today PDGE);
   - an explicit run by that session.

   **Every other session only checks and warns.**

   **How the hook knows which session that is (B-3: a script cannot tell a session's role, and must not guess):**
   - The records-authority session **declares** itself with an explicit command at its start: `--claim-records-authority`.
   - The claim stores that session's `session_id` in `$(git-dir)/publicdigit-records/authority.json`: untracked, per worktree, expiring at that session's end.
   - The Stop hook receives the `session_id` of the ending session on stdin. It runs `--apply` only on an exact match; otherwise `--check`.
   - **No claim, a stale claim or a mismatch → check-only**, and `[no-records-authority]` is reported once.
   - **A claim is a declaration, not a proof** of role. Its correctness rests on the role's discipline and on review, like every other boundary in this repository. A second claim while one is live is refused (`[authority-held]`).
   - **Q-455-2 (revised)** asks the Principal to accept this mechanism.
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
| Run `--apply` (status lines, views) | **the records-authority session only** (D-601 (2)), at session end or explicitly | tests; a dry run on a copy | once the commit permission of Q-455-1a exists |
| Commit the written files | the same session, by explicit path; the staged diff inspected (D-586) | — | same condition |
| Write a story's content | the authoring role (protocol §3.2) | — | unchanged; `--new-story` only fills the template (§9) |
| Own the scripts / own the shared hook configuration (B-3) | scripts: **PD-Implementation-Engineer** builds them under Build Authorisations; the shared `.claude/settings.json` hooks run in **every lane**, so a change to them is **cleared with the Principal** (455-6 is R3 for that reason) | — | Q-455-10 names the configuration owner |

**Consequence:** every slice can be built and tested without any new permission. Until the operational condition holds, the process runs check-only. That already makes staleness visible.

## 6 · Point 3: complete work-item status transitions and their evidence

**Vocabulary:** the six statuses of Stage 3c §4.2 (PROPOSED, AUTHORISED, IN PROGRESS, BLOCKED, DONE, CLOSED). Provisional; it is held in one constant (Q-455-3).

**Stage qualifier (B-2).** AUTHORISED covers several different authorisations, and DONE after a design acceptance would show unbuilt work as finished. **So every effect carries a stage from a fixed list, and the status line shows it:**

| Qualifier | Meaning |
|---|---|
| `planning` | a plan may be written |
| `design` | a design may be written |
| `build` | a Build Authorisation, D-579 |
| `accepted` | accepted, not merged |
| `merged` | merged |

- The grammar becomes `Effect: PBDIGIT-n → <STATUS> [<stage>] (<detail>)`, e.g. `Effect: PBDIGIT-456 → AUTHORISED [planning] (planning only)`.
- **D-601's own effect line** (`Effect: PBDIGIT-456 → AUTHORISED (planning only)`) has no stage yet. Under this grammar it would be **refused visibly** as `[malformed-effect]`. That shows **the grammar must be agreed before PDGE writes more effect lines (Q-455-3)**.
- **This list is a governance proposal**, held as data. **DONE requires stage `accepted` or `merged`.**

**Proposed transition table** (governance rule; **for the Principal's approval**, implemented as data). For each change it gives the evidence, the record that carries it, and who writes that record (B-2):

| From → To | Evidence that triggers it | Record carrying it | Written by | Protocol event |
|---|---|---|---|---|
| *(new)* → PROPOSED | the story file exists, and its template fields are present and well-formed (a form check, B-5) | the story file | the authoring role (§3.2) | EV-2 |
| PROPOSED → AUTHORISED [planning \| design] | a decision authorising planning or design | register row + `Effect:` | PDGE | EV-3 |
| AUTHORISED → IN PROGRESS [build] | **a Build Authorisation decision** (D-579) naming the slice. This is **the event that sets IN PROGRESS** (B-2) | register row + `Effect:` | PDGE | EV-1 / EV-3 |
| AUTHORISED / IN PROGRESS → BLOCKED | a decision or recorded finding citing the blocker | register row + `Effect:` | PDGE | EV-8 |
| BLOCKED → AUTHORISED / IN PROGRESS | a decision lifting the block | register row + `Effect:` | PDGE | EV-8 |
| AUTHORISED [design] → AUTHORISED [planning \| build] | acceptance of the design, and authorisation of the next stage | register row + `Effect:` | PDGE | EV-7 |
| IN PROGRESS → DONE [accepted \| merged] | the Principal's acceptance decision. **The stage is named in the effect**, never chosen by the script | register row + `Effect:` | PDGE | EV-7 |
| DONE [accepted] → DONE [merged] | a recorded merge decision | register row + `Effect:` | PDGE | EV-7 |
| any non-terminal → CLOSED | a decision superseding, withdrawing or marking a duplicate. **This is CLOSED's event** (B-2) | register row + `Effect:` | PDGE | EV-3 |
| DONE → IN PROGRESS (reopen) | a decision reopening it | register row + `Effect:` | PDGE | EV-3 |
| CLOSED → anything | **not allowed**: a new story instead | — | — | — |

**Rules:**
- An effect whose transition is not in the table is **not applied**. Instead: `[transition-refused] PBDIGIT-n: X → Y by D-nnn` (G-5; PDGE asks the Principal).
- A review outcome changes nothing by itself (EV-6). It enters only through a decision's effect.
- **A commit never changes a status** (N-4).
- **Legacy statuses** (e.g. `ACCEPTED`, `FIXED`, lower-case words) stay readable (AC-1). The first effect on such a story starts from its classified state: open → treated as AUTHORISED, done → DONE. **This mapping is itself a proposal** (Q-455-3).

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
| **Session end, any session** (Stop hooks) | `--check` | all consistency checks; one summary line plus warnings; exit 1 on warnings (non-blocking, visible); exit 0 when clean. The existing todo-sync and status-sync become checks (§4 (1)) | **no** |
| **Session end, the records-authority session** (D-601 (2)) | `--apply`, then a report | applies the effects, regenerates the views, then **lists the written files and prompts the session to commit them** by explicit path. **The hook itself never stages or commits** (N-8); the commit is the session's act | yes, the write set of §4 (6) |
| **On demand, the records-authority session** | `--apply` | the same, e.g. right after recording a decision | yes |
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

**DEVELOPMENT-STATUS. B-1 is accepted, and the per-story "path position" (Rev 2.0 draft) is withdrawn.**
- **Who sets the order.** The delivery order is decided only in the register.
  - The path's **row list and order** are **recorded**, in a hand-maintained, PDGE-written order list (e.g. `<!-- PATH-ORDER -->`: one line per row, `1.4 PBDIGIT-n` or `1.2 (not a story) …`).
  - Each change to that list cites a decision.
  - **The generator copies that order and never changes it** (N-7). No story field sets order; whoever writes a story cannot move it.
- **What the generator fills in.** Within `<!-- AUTO-PATH:BEGIN/END -->`, only the columns that come from the stories: status and stage (from the line), the authorising decision (from the latest effect), blockers (Dependencies, plus any `BLOCKED` citation), and the next actor.
- **Rows that are not stories** (1.1, a review; 1.2, rulings) keep their hand-written cells, inside their own markers (B-1).
- **Judgement text** stays outside the markers.
- **Next actor is advisory (B-6):** the column is headed "Recommended next actor (advisory; assigns nothing)".
- **Checks:** a story cited in the order list but missing → `[unknown-story]`; a journey story absent from the list → `[journey-uncovered]`.
- The existing `AUTO-STATUS` block stays.
- **Regression:** nothing outside the markers changes (AC-4).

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
| effects | `malformed-effect`, `unknown-story`, `transition-refused`, `effect-rewritten`, `effect-without-provenance`, `status-disagrees`, `pending-effect` |
| views | `view-stale`, `roadmap-stale`, `journey-uncovered`, `journey-unknown` |
| safety | `foreign-change`, `locked`, `changed-under-us`, `recovered`, `no-records-authority`, `authority-held` |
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
| **455-1** | parse and diagnose; status-sync wrapper made visible | AC-1, AC-9 (wrapper) | `lib/publicdigit-backlog.php` · `development-status-sync.sh` · tests | R1 → light |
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
- **AC-18 D-600:** the negative suite N-1 … N-10 passes.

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
| **The protocol** (DRAFT, D-599) | the event table EV-1 … EV-10 and the stop conditions G-1 … G-11 are the acceptance input here; once issued, this plan is re-checked against the issued text | not in force |
| **A Principal act on apply-and-commit authority** (§5) | operational use only, not building | not yet requested |
| **PD-Architect's boundary review** (D-599 (1)) | B-1 … B-6 | **filed** (`0a36f7e0e`); answered in this revision (§19) |

## 17 · Questions for the Principal

**Rev 1.0's questions, re-stated:**

| # | Question | Recommendation |
|---|---|---|
| Q-455-1 | Who applies and commits? | **answered by D-601 (2)**: the records-authority session (today PDGE); every other session checks and warns |
| Q-455-1a | Is D-601 (2) itself the governance act granting PDGE the commit permission for script-written records (D-599 (6)), or must PDGE's act be amended? | the Principal and PDGE state it; this plan assumes nothing |
| Q-455-2 | Accept the session-claim mechanism (§4 (2)) by which the Stop hook recognises the records-authority session (B-3)? Without it, `--apply` is explicit only | accept |
| Q-455-3 | Approve the vocabulary (six statuses), **the stage qualifiers** and **the effect grammar** (§6, B-2), the transition table, and the legacy mapping? Then align future effect lines; D-601's line lacks a stage | approve, as data; agree the grammar **before** more effect lines are written |
| Q-455-4 | Add **Next actor** (advisory) to the format? **Path position is withdrawn** (B-1: order is recorded from decisions, never set by a story field) | yes, Next actor only |
| Q-455-5 | The work-item-ID check needs the commit message, so it runs in a `commit-msg` hook. Add that hook (R3) or leave it to CI? | CI only in the first phase; fewer hooks |
| Q-455-6 | Path rows that are not stories stay hand-written outside the markers? | yes |
| Q-455-7 | Accept that 299 stories have no journey step, with a visible count? | yes |
| Q-455-8 | Confirm AC-11 … AC-18 as criteria (D-581)? | confirm |

**New in Rev 2.0:**

| # | Question | Recommendation |
|---|---|---|
| Q-455-9 | The duplicate ids PBDIGIT-355 and PBDIGIT-69: renumber one of each (a records act), or keep them and let effects on them be refused? | renumber, by PDGE on instruction, before 455-2 goes operational |
| Q-455-10 | Who owns the shared hook configuration (`.claude/settings.json` Stop hooks run in every lane, B-3), and how is a change cleared with the other lanes? | the Principal names the owner; until then every change to it is cleared with the Principal (455-6, R3) |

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
| **B-3** MODERATE: harness owner; session role | **accepted.** The session-claim mechanism replaces guessing; no claim means check-only. The owner of the shared configuration is put to the Principal | §4 (2), §5; Q-455-2, Q-455-10 |
| **B-4** MODERATE: the effect line is unprotected | **accepted, in the part a machine can do:** `--check` warns `[effect-without-provenance]` when an effect line's register row has an empty provenance (source) cell. **Whether the effect follows from the Principal's words is J:** for PDGE, and for the R3 review to sample. The script never judges it | §5, §12 |
| **B-5** MODERATE: checks worded as judgement | **accepted.** All template and authorisation checks are stated as presence and form checks; adequacy is J | §9 |
| **B-6** MINOR: next actor advisory | **accepted.** The generated column is labelled advisory, and assigns nothing | §11 |

**Revision 2.0, final changes:** D-601 (2) and B-1 … B-6 incorporated; base `0a36f7e0e`.
