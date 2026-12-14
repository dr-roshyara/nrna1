# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 4.8**, 2026-12-14: answers **RV-20261214-16** for S2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-16-pbdigit456-tiny-recheck-report.md`, sha256 `1a53907e…d42b`, verified): **R16-03** (the protocol revision this plan follows is Rev 13; the stale routing line; the PBDIGIT-456 reference is Rev 2.1). Verified by PDGE under **D-643 (2)**. Dispositions: §28. Rev 4.7: answers **RV-20261214-15** for S3 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-15-pbdigit456-recheck-report.md`, sha256 `f79e768d…4abd`, verified): R15-03 (b) (stale lines; protocol Rev 12 `e1c385d91` predates Rev 4.6 and §6.5 already matches it) and **D-640 (4) (b)** (455-1's Build Authorisation waits for the Principal's acceptance of PBDIGIT-456). Dispositions: §27. Rev 4.6: answers **RV-20261214-14** for S2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-14-records-recheck-report.md`, sha256 `f8c06243…ab8f`, verified) under **D-636 (3)**: R14-08 (455-1's readiness: risk acceptance, guide 01, and the order PBDIGIT-456 first with the base's reason), R14-07 ("awaiting merge" ends with a T-11 merge; T-11p only for the undetectable cases), R14-05 (b) (stale lines). Dispositions: §26. Rev 4.5: answers **RV-20261214-13** for S2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-13-records-rereview-report.md`, sha256 `e0607787…1372`, verified) under **D-632 (2), (3)** and **D-633**: R13-02 (the baseline's source commit is the draft's; fixture (k′), act then file), R13-08 (before the baseline too, a qualified DONE is never counted as done; fixture (l)), R13-06 (G-18 aligned with protocol **Rev 11** `7eb506faf`: "awaiting merge"), R13-07 (stale lines), and **455-1's build readiness made explicit (§13.0, D-633)**. Dispositions: §25. Rev 4.4: answers **RV-20261214-12** (ACCEPT WITH FINDINGS; `docs/publicdigit/reviews/2026-12-14-RV-20261214-12-records-rereview-report.md`, sha256 `45d23e0f…565c`, verified): R12-01, R12-04, R12-08 (S2 part), R12-09, R12-10, and **D-623 (1)–(4)** (R12-03, R12-02, Q7a, R12-15); dispositions in **§24**. Rev 4.3: Rev 4.2 plus **D-621** (a developer guide per building slice, before acceptance; the `Guide:` field of protocol Rev 8, `4870e78db`, mirrored); §13, §6.3, row 11i, AC-30, §23. Rev 4.2: answers **RV-20261214-10** (ACCEPT WITH FINDINGS; `docs/publicdigit/reviews/2026-12-14-RV-20261214-10-combined-R3-records-rereview-report.md`, sha256 `db95f463…d37b`, verified) and folds in **D-617 (1)–(4)** and **D-618 (1), (2)**. Dispositions in **§22**. Rev 4.1: Rev 4.0 plus the **D-613** rulings (§17, §13); nothing else changes. Rev 4.0: the consolidated revision under **D-611** after RV-20261214-07 (run 2 counts, `…-report-run2.md`, sha256 `5ce68684…37aa6`, verified: **S2 REVISE AND RESUBMIT**; run 1's findings are corrections, `…-report-run1.md`, `9070285f…683a`, verified). Folds in run 2's F-02, F-03, F-04, F-06, F-07, F-10 … F-13; run 1's S2-M1, S2-M2, S2-D1 … S2-D5; D-611 (3), (4); and PD-Architect's AC-19b conditions C-1 … C-4 (`3de91424e`). **Dispositions in §21.** Rev 3.3 (`f790660f0`) specified AC-19b; Rev 3.1 aligned with protocol Rev 4 (D-605).
  - **Planning only** (D-598 (2), D-599 (2), D-602 (2), D-603 (6), D-605 (5)).
  - **No script, hook, CI or workflow change; no new commit permission.**
- **Follows protocol Revision 13** (`docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev13.md`, committed `3c1d537d3`, sha256 `cb840eb6…`). Rev 13 changes Rev 12 only by marking one G-18 sentence as narrowed; Rev 12 (`e1c385d91`) changed Rev 11 only in G-18; §6.5 matches both (§26, §28). Rev 11 (`7eb506faf`, sha256 `57a8e55e…`) corrected S1 to this plan on R13-01, R13-02 and R13-06 and carries D-632 (1)–(3); re-checked for Rev 4.5 (§25). Earlier revisions: Rev 9 `490e3c0e4` (reviewed in RV-20261214-12), Rev 8 `4870e78db`, Rev 5 `8e379cd7e`, Rev 4 `87c68f537`.
- **Routing:** PDGE verifies Rev 4.8 itself under **D-643 (2)**: no further review round before the Principal's PBDIGIT-456 build decision. Re-checks so far: RV-20261214-14, -15 and -16. Earlier: PD-Architect confirmed Revision 3 and both plans (`26b9da6f3`); the combined R3 review ran as RV-20261214-07 and its re-reviews RV-10, RV-12 and RV-13.
- **Supersedes:**
  - Rev 2.1 (`c36cbf0fa`), Rev 2.0 (`b631d30c6`) and Rev 1.0 (`bcdb10bab`), all kept in git history;
  - Rev 3.0 is rewritten as one clean document, because the protocol's model changed in substance (§20 lists the changes).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-455, with criteria AC-1 … AC-10 (the story's) and AC-11 … AC-30 (proposed here, §14).
- **Separate:** PBDIGIT-456 (plan Rev 2.1, `f9fead4c6`), a dependency (§16). **D-633:** the main merge follows the acceptance of PBDIGIT-456 and slice 455-1; 455-2 … 455-7 do not gate it. **D-636 (3):** PBDIGIT-456 is built and accepted **first**, then 455-1 is built; **D-640 (4) (b):** 455-1's Build Authorisation waits for the Principal's acceptance of PBDIGIT-456 (§13.0).
- **Base commit:** `6015b84bf` (`election-flow-updated`).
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
| **D-623** | (1) **in flight** = a cited register row authorised the story and no later recorded effect ended it; the status line is evidence only, never rewritten; PBDIGIT-456 included; (2) every `unmapped` story in a **needs attention** section of both views, a standing `--check` warning, never counted as done; a stated stage only with cited evidence, shown as Principal-stated, never inferred; (3) PD-Reviewer judges every slice's guide at every review depth; (4) the baseline act records its source commit and the SHA-256 of the approved content |
| **D-621** | (a) every PBDIGIT-455 building slice delivers its **developer guide**, written by PD-Implementation-Engineer; (b) under the records protocol, **no slice of any story is accepted (T-10) without its guide**; the guide exists **per step, before acceptance** |
| **D-617 / D-618** | D-617 (1) the baseline carries in-flight state; (2) a Principal-only merge effect resolves G-18; (3) code that shared hooks run **indirectly** needs the Principal's explicit approval, at commit **and** session end; (4) every records-process review commission samples blocker records and effect lines, with PDGE's monthly fallback. D-618 (1) re-authorisation only from `authorised` / `in progress`, naming what it supersedes; (2) `[merged-beyond-acceptance]` is a G-18 stop |
| **D-611** | (1) RV-20261214-07 run 2's verdicts count; run 1's findings are corrections. (3) **a one-time status baseline**, approved by the Principal in a separate act at commissioning; a legacy story without later effects keeps its baseline status (§6.6). (4) **checked at every commit; applied only by the deliberate EV-11 step** (amends D-598 (1)'s "at every commit") |
| **D-605** | (1) evidence-backed blockers are **blocker records**; **the register holds decisions only**. (2) transitions are **per slice**; ordering between slices comes **only from the authorising decision's words**. (3) merges are **visible `--no-ff` merges** of the start record's branch; anything else is G-18, never inferred. (4) the folder is `docs/publicdigit/records/` (`starts/`, `blockers/`) |

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-598, D-599, D-602, D-603, D-605, D-607, D-611 (planning) |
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
2. **Writing happens only at EV-11**, `publicdigit-records-sync.php --apply`, run deliberately by the records role. **D-611 (4):** the records are **checked at every commit** (pre-commit, warning-only) and at session end; they are **applied only by this deliberate step**. The story's AC-8 ("applied automatically at every commit and session end") is read as amended by D-611 (4); the story file's wording is PDGE's to amend.
   - **Not enforced, disclosed (F-12):** any session *can* run `--apply`; "records role only" is procedure until R-4. The tool prints a banner naming the role rule on every `--apply`.
   - **Residual (run 1 S2-D3 (1)):** until slice 455-5 makes the Stop-hook scripts check-only, they keep writing `TODO.md` and `DEVELOPMENT-STATUS.md`. **455-5 is proposed as an operational prerequisite** of `--apply`; the order is the Principal's.
   - **Residual (Q9):** `--apply` output is left uncommitted in the shared tree until the records role commits it; another session's broad `git add` (allowed by `settings.json`) could sweep it. Mitigation is procedural: `--apply` prints the exact path list for an explicit-path commit, to be made at once.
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
- **Identity (F-10):** the tuple **(story, stage, slice, seq)**. The date in the file name is for reading only and is **not** part of the identity. `[start-duplicate-seq]` = two files with the same tuple, whatever their dates.
- **A restart** (e.g. after a `[start-mismatch]`) takes the next `<seq>`. The earlier record is never edited or deleted. **"Latest" = the highest `<seq>`** for that story, stage and slice (never the date); the highest valid one counts; an invalid one is reported once and otherwise ignored.

**Content: fixed fields, one per line, nothing else:**
```
Start: PBDIGIT-455
Stage: build
Slice: 1
Authorised-by: D-6nn
Role: PD-Implementation-Engineer
Branch: pbdigit455/slice-1
Target: election-flow-updated
Base: <commit named in the Build Authorisation>
```
- **`Target` (new, F-02 (5)):** the branch the slice is to be merged into; required for build slices, read by the merge contract (§6.5). It must equal the target named in the Build Authorisation when that names one.

**Checks (presence and form only; G-15):**
- every field is present and well-formed;
- `Authorised-by` exists, and its effect authorised **this story, stage and slice** — **or**, for a decision from before the baseline, the **baseline entry** records it as that slice's authorising decision (§6.6; N-01);
- `Base` equals the Build Authorisation's base (when the `Allowlist:` form exists, Q-455-12);
- the slice's derived status is `AUTHORISED (<stage>[, slice k])`;
- **the `Branch` and `Target` fields are required for build slices**, because the merge contract reads them (§6.5).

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

Results: `[blocker-malformed]`, `[unknown-decision]`, `[blocker-record-rewritten]`, **`[blocker-record-deleted]`** (run 1 S1-D3: a blocker record present in history and absent at HEAD; deletion never unblocks; the blocker stays open in the replay until a `Resolved-evidence` line exists).

**Whether the blocker qualifies under D-603 (4), or needs a Principal decision, is judgement (G-9).** The script makes no such call. **Sampling (D-617 (4); same text as protocol S1):** every commission reviewing the records process carries a **required clause to sample recent blocker records and effect lines**; if none has been issued for a month, **PDGE drafts a sampling-review commission for the Principal's approval**. The script itself samples nothing (G-9).

## 6 · The event and status model (protocol Rev 4 §3.4b – §3.4d), as data

### 6.1 Vocabulary

| Element | Values |
|---|---|
| Statuses | PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED |
| Qualifiers | `design` · `plan` · `build, slice k` · `design accepted` · `plan accepted` · `build accepted, slice k` · `merged, slice k` |

**Slice states (F-04, new; held as data, in this order):** `not authorised` (initial) < `authorised` < `in progress` < `build accepted` < `merged`. A slice exists only as a member of the required-slice set (§6.4).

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
Effect: PBDIGIT-n → AUTHORISED (build, slice 2); Supersedes: D-nnn; Allowlist: <fixed form>
Effect: PBDIGIT-n → IN PROGRESS (build accepted, slice 2); Accepted: <full commit sha>; Guide: <repo path>
Effect: PBDIGIT-n → IN PROGRESS (merged, slice 2); Merge: <full commit sha>
Effect: PBDIGIT-n → DONE
Effect: PBDIGIT-n → CLOSED (superseded by PBDIGIT-m)
Effect: path <row> → PBDIGIT-n, after <row>
Effect: path <row> → (<kind>) "<label>", after <row>
```

- **Rev 3.0's blocker effect lines are withdrawn.** Blockers are records (§5.2). An `Effect: … → BLOCKED` in the register → `[malformed-effect]`, because the register holds decisions only.
- **Provenance link (G-4):** an effect is valid only in a register row whose provenance cell is non-empty. **The meaning is never checked (G-13).**
- **Machine forms (N-02).**
  - **Effect lines:** only a line that **begins with `Effect: `** (plain text, at the start of a line inside a register row) is parsed. **The register's italic prose `*Effect:* …` text stays prose and is ignored** — PDGE's proposal, **confirmed** by Session A. A prose effect therefore moves nothing; a decision that should move a status needs an `Effect:` line.
  - **Provenance (mirrors protocol S1's G-4):** a row carrying an `Effect:` line is valid only if its provenance satisfies one of: **(Q)** at least two double-quoted strings, the question and the chosen answer, in the row's question and answer cells; or **(P)** a line `Provenance: <repo path>#<heading>` or `Provenance: D-nnn (k)` that **resolves** to an existing file heading or register row. Otherwise `[provenance-incomplete]` (form missing) or `[provenance-unresolved]` (pointer dangling), G-4, not applied. Rows before D-608 carry no effect lines that are replayed (§6.6), so "wording not kept" (D-611 (2)) needs no machine form. A "(not a question)" row (e.g. D-608 (5)) may carry an effect only with a (P) pointer.
  - **The meaning is still never checked** (G-13).
- **`Accepted:` (F-02 (1)):** a slice acceptance effect must name the accepted commit (40 hex). **Missing or malformed → `[malformed-effect]`, G-4 only** (N-09; protocol S1 classifies it the same way). It is no longer also a G-18 case.
- **`Guide:` (D-621; protocol Rev 9 T-10, mirrored):** every slice acceptance effect names that slice's developer guide, a repository path under `developer_guide/`. **The machine checks only that the path names a file at the accepted commit: `git cat-file -t <Accepted>:<path>` must print `blob`** (R12-04). Missing field, a path outside `developer_guide/`, a path absent at that commit, or a path that is a **directory (a `tree`)** or anything other than a blob → `[malformed-effect]` / `[guide-missing]`, **G-4**, the slice is **not accepted**. *(`git cat-file -e` alone is not enough: it succeeds for a directory.)* **Adequacy is never machine-judged:** **PD-Reviewer judges every slice's guide, at every review depth (light, full or R3), and the Principal decides acceptance** (D-623 (3)). The field applies to **build-slice acceptances (T-10)** only; design- and plan-stage acceptances (T-12a and the story-level effects) carry none.
- **`Merge:` (D-617 (2); N-06):** **Principal-only.** Valid only if the row's provenance is a Principal answer (form (Q) or a (P) pointer to one); the sha must exist in the repository (`[unknown-commit]` otherwise). It moves the slice from `build accepted` to `merged` (T-11p, below). **It is the only way a merge into a branch other than the records branch (e.g. `main`, `postgressql`) counts**, and the only way out of any G-18 stop.
- **`Supersedes:` (D-618 (1); N-03):** a re-authorisation of a slice names the decision whose authorisation it replaces (§6.4). *Protocol Rev 9 carries it in T-8 and T-8r; the rule is ruled (D-618 (1)); the grammar stays open with Q-455-16.*
- **Effects before the baseline (F-03; run 1 S2-M1):** decisions recorded before the baseline act (§6.6) are **not replayed**; the baseline carries their outcome. That disposes of D-598 (no effect line), D-601 (superseded) and D-604 (no `Stages required:`) without editing past rows. `[superseded-effect]` is withdrawn.
- **T-11p, its conditions as S2 intends them (R12-09; PDGE aligns S1 in protocol Rev 10):**
  1. **start state:** the slice is `build accepted`. *That is the same as S1's "held at G-18": a `build accepted` slice whose merge the contract had detected would already be `merged`; one not detected is always under a G-18 code (`[merge-undetectable]`, `[merge-needs-decision]`, `[merged-beyond-acceptance]`, `[merge-before-acceptance]`).* From any other state (`not authorised`, `authorised`, `in progress`, `merged`) → `[transition-refused]`, G-12;
  2. **Principal provenance:** form (Q), or a (P) pointer to a Principal answer; otherwise `[provenance-incomplete]` / `[provenance-unresolved]`, G-4;
  3. **the sha exists** in the repository; otherwise `[unknown-commit]`, G-4;
  4. **not checked, disclosed:** whether the sha really merges the accepted work. That is the Principal's judgement, and the machine records it as such.
- **Transitions added (mirrored in protocol S1 by PDGE):** **T-8r** re-authorisation (§6.4); **T-11p** `build accepted → merged` by a `Merge:` effect, conditions above; **T-2u** `unmapped → AUTHORISED (stage)` by a T-2-form effect (§6.6).
- **Duplicate effects (Q9):** the occurrence in the **lowest D-number** row is applied; the others are reported `[duplicate-effect]`.

### 6.4 Stages and slices (F-03, F-04; D-605 (2))

**`Stages required:`** comes from the authorising effect (T-2). Missing or unclear → `[stages-unclear]` (G-14). Nothing is assumed.

**Per slice (D-605 (2)):**
- each slice moves on its **own** evidence: T-8 (its Build Authorisation) → T-9 (its start record) → T-10 (its acceptance) → T-11 (its merge);
- **the table imposes no ordering between slices.** Any ordering lives only in the authorising decision's **words**:
  - the script does not parse or enforce it;
  - a slice authorised while an earlier slice is unmerged is **not refused**;
  - whether that matches the decision is the decision-maker's and the reviewer's matter (J).

**The required-slice set (run 1 S2-D2):** from `Stages required: … build (slices 1–n)`; every listed slice starts `not authorised`.

**When the slice-based status applies (N-08):** only **from `plan accepted` onward**. Before that, the story's status comes from its story-level transitions (design and plan), even though its required slices already exist from T-2; recomputation at T-14 follows the same rule.

**Re-authorisation, T-8r (D-618 (1); N-03):** a slice in `authorised` or `in progress` may receive a new Build Authorisation effect **with `Supersedes: D-nnn`**, naming the decision that currently authorises that slice. The slice returns to **`authorised`**; start records citing the superseded decision no longer count, so the work restarts with a new start record (next `<seq>`). **Refused (G-12, `[transition-refused]`):** a re-authorisation without `Supersedes:`, or naming a decision that does not currently authorise the slice; and any re-authorisation of a `build accepted` or `merged` slice.

**The story** is recomputed (T-11b) from its **least advanced required slice** (slice-state order in §6.1). **Ties:** the lowest slice number. **Mapping to the story status:**

| Least advanced slice state | Story status |
|---|---|
| `not authorised` | `IN PROGRESS (plan accepted)` (the build is not complete while a required slice awaits authorisation) |
| `authorised` | `AUTHORISED (build, slice k)` |
| `in progress` | `IN PROGRESS (build, slice k)` |
| `build accepted` | `IN PROGRESS (build accepted, slice k)` |
| `merged` (all) | `IN PROGRESS (merged, slice n)`; DONE only by a T-12b effect |

```
**Status:** IN PROGRESS (plan accepted) · slice 3 awaits authorisation (D-6nn)
**Slices:** 1 in progress (start-…-01); 2 merged (D-6nn; <merge sha>); 3 not authorised
```
*(Corrects the Rev 3.x example, which showed `IN PROGRESS (build, slice 1)` while slice 3 was not authorised.)*

**Allowed stage combinations (F-04; G-14):** `Stages required:` is an ordered subsequence of design → plan → build, **and build requires plan** (EP-01: every slice has a plan). Allowed: {design}, {plan}, {design, plan}, {plan, build}, {design, plan, build}. **Build-only** → `[stages-unsupported]` (G-14), not applied.

**Blockers (from blocker records, §5.2):**
- the open records for the story (or one of its slices) form a set keyed by `Id`;
- **BLOCKED is an overlay (F-04):** blockers never change slice states. While the set is non-empty, the **story's displayed status** is `BLOCKED (stage[, slice k])` — a blocker on one slice blocks the story's single status line, and `**Slices:**` still shows every slice;
- **a slice event that arrives while BLOCKED** (a start record, an acceptance, a merge) is still applied to that slice's state, because it is a recorded fact, and is reported `[event-while-blocked]`;
- **resolving one never unblocks while another remains**;
- when the set empties, the status is **recomputed** by replay, never restored;
- the line reads `**Blockers:** B-1 PBDIGIT-452 not accepted (blocker-…-01; D-603 (4)); B-2 …`.

**DONE:**

| Kind of work item | DONE requires | Rule |
|---|---|---|
| a code work item | every required slice `merged` under §6.5, **and no open blocker record** | T-12b; otherwise the DONE effect is refused, `[done-refused]` (G-16) |
| a work item whose `Stages required:` ends at design or plan | that stage's acceptance | T-12a |

### 6.5 The merge contract (D-605 (3); C-3; G-18; rewritten for F-02 / run 1 S2-M2)

**Inputs:** the acceptance effect's `Accepted: A` (§6.3); the start record's `Target: T` and `Branch: B` (§5.1); the register commit **R** that recorded the acceptance effect.

**A merge M counts (T-11) only if all hold:**
1. M is on **T's first-parent history**, with **two parents**;
2. **A is an ancestor of M's second parent and not of M's first parent** — M is the merge that brought the accepted commit into T (a fast-forward, squash, rebase or cherry-pick never satisfies this);
3. **ordering (F-02 (4)):** R is an ancestor of M. A merge made **before** the acceptance was recorded → `[merge-before-acceptance]` (G-18). *Ordering is by ancestry only, never by dates.*
4. **T is the records branch.** **A merge into any other branch is not detected at all** → `[merge-needs-decision]` (G-18); it counts **only** through a Principal `Merge:` effect (D-617 (2)).

**What else is reported (never changes the slice):**
- **`[branch-commits-unmerged]`** (F-02 (3)): when B still exists, every commit reachable from B and not from M — including commits added **after** acceptance;
- **`[merged-beyond-acceptance]` — now a G-18 stop (D-618 (2); N-10):** commits M brings in (reachable from its second parent, not from its first parent) that are **not** ancestors of A. **The slice stays `build accepted`**, and M does not count, until the Principal resolves it with a `Merge:` effect (D-617 (2));
- **`[branch-unavailable]`**: B no longer exists, so unmerged branch commits cannot be listed; stated, not inferred.

**Removed (F-02 (6)):** the fallback to the merge subject `Merge branch '<branch>'`. Detection rests on A's ancestry, so a deleted branch does not stop detection, and a forged subject proves nothing.

**The merger's authority (F-02 (6); protocol T-11 "the Principal or on the Principal's authority"): NOT checked, and disclosed.** Git cannot prove who authorised a merge (author and committer are editable). The slice line records M's sha only; the Principal's authority rests on the Build Authorisation and the merge practice it states. The `**Slices:**` line marks every `merged` slice `(merge authority unchecked)`.

**Anything else (G-18):** a start record without `Branch` or `Target`; no merge satisfying 1–4 → `[merge-undetectable] PBDIGIT-n slice k`. *(An acceptance without `Accepted:` is G-4, §6.3; N-09.)* **How a G-18 state ends (R14-07):** **"awaiting merge" ends with a T-11 merge that satisfies the contract (1–4)**: the slice becomes `merged` by detection, with no decision. **A Principal `Merge: <sha>` effect (T-11p, D-617 (2)) is the way out only for the cases the contract cannot resolve**: a start record without `Branch`/`Target`, `[merge-needs-decision]`, `[merged-beyond-acceptance]`, `[merge-before-acceptance]`, and a merge made in a form the contract cannot detect (squash, rebase, cherry-pick, a merge into another branch). Until one of the two happens the slice stays `build accepted`. **No patch comparison, no subject matching, no guessing.** **Protocol Rev 11 (R13-06) adopts this trigger as it stands:** `[merge-undetectable]` fires whenever no merge satisfies 1–4, **including before any merge has been made**; there it is shown as **"awaiting merge"**, a standing state and not an error. *So `build accepted` = "held at G-18" holds by construction. T-11p can still be applied to a slice never merged, stays Principal-only, and its condition 4 (whether the sha merges the accepted work) is disclosed as unchecked.*

### 6.6 The status baseline (F-03; run 1 S2-M1; D-611 (3); **D-617 (1)**, N-01)

- **What:** a one-time **status snapshot** of every story, **approved by the Principal in one separate act at commissioning** (D-611 (3)). It is drafted by `publicdigit-records-sync.php --baseline-draft`, which writes **nothing tracked**: it prints the draft for PDGE to complete and file as `docs/publicdigit/records/baseline/status-baseline-<yyyymmdd>.md` once the act exists.
- **Content per story:** id; the first status line **verbatim, as evidence only** (it is never rewritten, D-623 (1)); the **baseline state** (rules below).
- **Integrity of the act (D-623 (4); R12-15; corrected by D-632 (2), R13-02):** the act records the baseline's **source commit**, which is **the commit the draft was taken from** (`--baseline-draft` prints `HEAD` with the draft), and the **SHA-256 of the approved baseline content**. Every run checks: **(i)** the source commit **exists** in the repository; **(ii)** the **filed** baseline file in the tree hashes to the recorded SHA-256. The file is **not** required to exist at the source commit: PDGE files it **after** the act (act, then file), so it never does. Otherwise → **`[baseline-mismatch]`**, and the run behaves as if no baseline existed (`[no-baseline]`: no story record line is written). *Fail closed: an edited baseline never silently becomes the initial state.* *(Rev 4.4 checked "the committed file at that commit"; that could never pass in the stated order.)*
- **In flight (D-623 (1); R12-03):** a story is in flight when **a cited register row authorised it** (for a stage or a slice) **and no later recorded effect ended it** (DONE, CLOSED, superseded). **The hand-written status line does not decide it**; it is evidence only. *Example:* PBDIGIT-456's line still reads `PROPOSED … not authorised`, but D-601 and D-604 authorised its planning, so **PBDIGIT-456 is in flight** and its entry carries the state those rows give; its status line stays as it is. The register's effects before the baseline are prose (§6.3), so the draft cannot find these rows by machine: **PDGE names them** for each story, the machine checks that each cited row resolves (G-4 otherwise), and the Principal approves them in the act.
- **In-flight stories carry more (D-617 (1)).** Each in-flight entry also records, **each with a cited register row** (`D-nnn` or `D-nnn (k)`):
  - **`Stages required:`**;
  - the **slice states** (from §6.1's vocabulary);
  - the **open blockers** (by blocker record, or by the decision naming them);
  - the **authorising decision(s)**, per stage and slice.

  The draft fills what it can read and marks the rest `to be stated`. **PDGE completes it from the cited rows; the Principal approves the completed baseline in the one act.** A `to be stated` field left in the approved baseline makes that story `unmapped`.
- **For a story not in flight,** the state comes from the mapping rules below.
- **Mapping rules:**

  | First status line | Mapped state |
  |---|---|
  | a vocabulary status with a vocabulary qualifier, e.g. `AUTHORISED (plan)` | that state |
  | `PROPOSED`, `DONE` or `CLOSED` with no qualifier (or CLOSED's `(superseded by …)`) | that state |
  | **a vocabulary status with no bracketed qualifier**, e.g. `AUTHORISED · planning only (D-598): …` (PBDIGIT-455 itself) | `unmapped`, unless the act records a **Principal-stated stage** for it (below). *The automation never infers the qualifier* |
  | **a qualified DONE**, e.g. `DONE (design)` (E-10: the classifier counts it as done) | **`unmapped`**, reason `qualified-done`. DONE means the whole item (D-603 (3)); **never counted as done** (D-623 (2)) |
  | anything else, a duplicate id or an unreadable line | `unmapped`, with its reason |

- **In the replay:** the baseline is the **initial state** of each listed story (event T-0), placed after the act's decision, with the in-flight fields as that state. Only effects **after** that decision are replayed (§6.3). A start record citing a pre-baseline decision is valid when the baseline records that decision as the slice's authoriser (§5.1), and it is placed directly after T-0 (§7).
- **A legacy story without later effects keeps its baseline status. `--apply` never rewrites its record lines** — byte-for-byte unchanged, and no `[status-disagrees]` for it.
- **`unmapped` stories are never hidden (D-623 (2); R12-02):**
  - **both views** (the path view and `TODO.md`) carry a **needs attention** section listing every `unmapped` story with its reason;
  - every **`--check`** run warns **`[baseline-unmapped-story] PBDIGIT-n (<reason>)`** for each, for as long as it stays `unmapped` (a standing warning, not a one-off);
  - an `unmapped` story is **never counted as done** in any count or view, whatever its status line says (e.g. `DONE (design)`).
- **A Principal-stated stage (D-623 (2)):** the act may record a stage for an otherwise `unmapped` story **only with cited evidence** (a register row or a repository path). The views show it as **`<state> (Principal-stated, D-nnn)`**. **The automation never infers a stage**: not from the status line, not from a qualifier, not from the files.
- **An `unmapped` story** accepts **only a T-2-form effect** (`→ AUTHORISED (<stage>); Stages required: …`) from a decision after the baseline, **T-2u**. Any other effect → `[baseline-unmapped]`, not applied.
- **Before the act exists:** `--apply` writes no story record lines and reports `[no-baseline]`. **`TODO.md` and the `AUTO-*` blocks (N-12)** are still generated, from the **existing classifier reading the hand-kept first status lines** (A-1), as today; every such row is marked `pre-baseline (hand-kept)`. No story file is written. **D-632 (3) (R13-08): before the baseline too, a qualified DONE is never counted as done.** The pre-baseline views take the classifier's reading **except** that a status line `DONE (<qualifier>)` is counted as **not done** and listed in a **needs attention** section with reason `qualified-done`; the classifier itself is unchanged (E-10 stays pinned: it reads `DONE (design)` as done, which is why the views override it). *This lands with the views, slice 455-5 (fixture (l)).*
- **Closure fixtures (N-01; R12-01), row 11d (f), (g):** a baselined `AUTHORISED (plan)` story, and an `unmapped` story, each reach **`build, slice 1`** through **recorded effects and start records** only, with no past row edited and **no transition outside the table**:
  - **(f)** the baseline gives `AUTHORISED (plan)` with `Stages required: plan, build (slices 1–2)` (cited row). Then **a T-6 plan-stage start record** (→ `IN PROGRESS (plan)`), then a T-7 effect `→ IN PROGRESS (plan accepted)`, then a T-8 effect `→ AUTHORISED (build, slice 1)`, then a T-9 build start record. Result: `IN PROGRESS (build, slice 1)`.
  - **(g)** an `unmapped` story. Then a T-2u effect `→ AUTHORISED (plan); Stages required: plan, build (slice 1)`, then the same four steps as (f), the T-6 start record first.
  - **Negative, (f′):** the (f) story without the T-6 start record: the effect `AUTHORISED (plan) → IN PROGRESS (plan accepted)` is **refused** (`[transition-refused]`, G-12). *The table is not widened to make (f) pass.*

## 7 · Derivation (pure)

The state of each story and slice = **replay** of its events in a deterministic order:
0. the **status baseline** (§6.6), as each listed story's initial state, with its in-flight fields, at the position of its approving decision; start records citing pre-baseline decisions recorded in it come directly after it;
1. decision effects **after the baseline decision**, in **D-number** order;
2. each start record placed **directly after the decision it cites** (`Authorised-by`), several in `<seq>` order;
3. each blocker record placed after the event its `Evidence` cites, or after its `Basis` decision, whichever is later; its resolution placed after its `Resolved-evidence`;
4. each merge placed after its slice's acceptance, counted only under §6.5's ancestry rules.

**Ordering is by causal reference, never by wall-clock time**, so it is reproducible from any clone.

The replay is a pure function, `(events, transition table) → (state, warnings)`. It is tested entirely with in-memory fakes; git and files sit behind one `RecordsRepository` port, with a real and an in-memory implementation. **The replay does not import or call `RecordsRepository`; an application service reads through the port and passes the records in** (PD-Architect C-4). **The replay unit is one file (N-16): `.claude/scripts/lib/publicdigit-records-replay.php`**, holding only the replay function and the transition-table data; the application service and the port adapters live in `lib/publicdigit-records.php`. **AC-19c** scans that one file (§13.1 row 12c).

## 8 · Reliability guarantees (protocol §3.8, F-06 / F-07): specification and RED-first tests

| # | Guarantee | Specification | RED test (fails on the stub, then on the planted fault) |
|---|---|---|---|
| R1 | **Exclusive control** | an exclusive `flock` on **`$(git rev-parse --git-common-dir)/publicdigit-records/lock`** — shared by **all worktrees** of the repository (F-06; Rev 3.x used the per-worktree git dir). A second `--apply`, `--new-story` or `--baseline-draft` waits at most a configurable timeout (default 10 s; tests inject 0.2 s), then refuses with `[locked]`, writing nothing. **No interleaving among the tool's own runs** | two concurrent `--apply` processes on a fixture: exactly one writes, the other reports `[locked]`, and the result equals a single run (PF-14: no lock → lost update detected) |
| R2 | **Stale state rejected** | the run records `HEAD` and each target's hash at read time. Before **each** write, under the lock, it re-checks: HEAD unchanged; the target hash unchanged; **no foreign uncommitted change** (the target differs from both HEAD's version and the script's last output, recorded in the journal) → otherwise `[stale-state]` / `[foreign-change]` (G-7); that file is not written, and the run ends without the remaining writes. **Residual window, disclosed (F-06; run 1 S2-D3 (2)):** an editor that takes no lock can change a target between the last re-check and the `rename`. POSIX offers no compare-and-swap on files, so the window is **narrowed** (the re-check runs immediately before the rename) **but not closed**. After the run, a post-write verification re-reads each target and reports `[post-write-mismatch]` if it no longer equals the after-content. Protocol §3.8 (1)–(2) are to be worded to match (PDGE, Rev 5) | (a) HEAD moved between read and write; (b) a target edited between read and write; (c) a target carrying another session's uncommitted change. Each is refused, nothing is overwritten (PF-13) |
| R3 | **Atomic writes** | write to a temporary file in the same directory, `fsync`, `rename`. Never in place | a fault injected between write and rename: the target keeps its old content byte-for-byte (PF-15) |
| R4 | **Effect identity and idempotency** | identity = `(D-number, position in row)` for effects; the file name for start records; the commit for merges. The replay is a function of the events, so a second run changes nothing. The same effect text appearing in two rows → `[duplicate-effect]` | `--apply` twice → the second run makes no diff; a duplicated effect row → reported, applied once (the lowest D-number) (PF-31: identity keyed on effect text instead of `(D-number, position)` → the duplicate is applied twice → caught) |
| R5 | **Ordering** | §7; a later event wins only where the table allows it, otherwise `[transition-refused]` / `[effect-conflict]` (G-5, G-12) | effects supplied out of file order → the same result as in D-order (PF-3); a conflicting pair in one row → reported, neither applied |
| R6 | **Journal and partial-failure recovery** | before writing, the run writes `$(git-dir)/publicdigit-records/journal/<run-id>.json`: run id, the HEAD read, and per target {path, before-hash, after-hash, before-content, state: pending \| written}; it is marked `complete` at the end. At start, an **incomplete** journal is resolved first, **per target, against both the working tree and HEAD's content** (F-06; run 1 S2-D3 (3)):
   - working tree at **after-hash** and **HEAD's version also at after-hash** → the write was **committed**: treat as complete, **never revert**;
   - HEAD unchanged since the journal, and every target at its before- or after-hash → **complete** the pending writes;
   - HEAD moved, target at after-hash, **HEAD's version at before-hash** (own uncommitted write) → **revert** it to before-content;
   - **any other combination** (target or HEAD's version matching neither hash) → `[foreign-change]`; stop, report, touch nothing.

   Report `[recovered: completed]`, `[recovered: reverted]` or `[recovered: committed]` | kill the run after the first of three writes (fault injection): the rerun completes it; repeated with HEAD moved: the rerun reverts it; repeated with a target edited: the rerun stops and reports; **new (F-06): the partly written file committed, then the rerun → `[recovered: committed]`, the committed content untouched** (PF-29: revert regardless of HEAD's content → caught) |
| R7 | **Audit** | every applied line cites its event (§6.4 examples). Each run writes, **untracked**, `$(git-common-dir)/publicdigit-records/runs/<run-id>.txt` (**one file per run, never overwritten**; run 1 S2-D4): the run id, time (from the injected clock), HEAD, and per change its event and file. **This text is offered as the body of the role's commit message** (`git commit -F`). **Disclosed:** the audit becomes durable in git **only if the role uses it**; the script writes no tracked file and commits nothing. `--check` reports `[audit-not-committed]` when the last records commit touching record lines does not carry a run id | after `--apply`, every changed line cites an event; the run file lists exactly the changed files and their events; a second run leaves the first run's file intact (PF-30: one changed file omitted from the run file → caught) |
| R8 | **No post-commit write; no staging; no commit** | the script calls no `git add` or `git commit` and runs from no post-commit hook | `git diff --cached` is empty after `--apply` (PF-7); a static test that no hook calls `--apply` (N-8) |

**Clock and timing isolation (F-11; run 1 S2-D4):** every time source sits behind an injected clock (the R7 timestamp, the `yyyymmdd` of drafted records); fixture repositories set `GIT_AUTHOR_DATE` and `GIT_COMMITTER_DATE` to fixed values; the R1 timeout is injected; the two-process test synchronises on a barrier file, never on `sleep`. No test depends on wall-clock time.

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
| `[status-sync-failed]` | the `development-status-sync` Stop-hook wrapper's script exited non-zero (exit 2: status file or markers missing; 255: an uncaught exception). A §12 visible failure, printed by the wrapper with exit 1. Slice 455-1 (AC-9); registered by D-656 (2), RV-20261214-18 F-06 |

**The records set** (Q-455-11; held as **one data list**): the register, `docs/publicdigit/backlog/`, **`docs/publicdigit/records/`** (N-2), `DEVELOPMENT-STATUS.md`, `TODO.md`, the roadmap, `docs/publicdigit/governance/`, `docs/publicdigit/reviews/`, `.claude/sessions/` and the `CONTEXT` files. A commit touching only these paths is never `[work-without-start]`.

**New stories (protocol X-3):** `--new-story <entry>` fills the template from the author's entry, takes the next free id **under the R1 lock** (run 1 S2-D3 (4): no duplicate id from concurrent runs), writes **one new file** as PROPOSED and commits nothing. *Residual:* a story created by hand at the same moment is outside the lock; `[duplicate-id]` reports it.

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
- an evidence pack;
- **the slice's developer guide (D-621; standing Definition of Done), written by PD-Implementation-Engineer and committed with the slice, before its acceptance**; its path is named in the acceptance effect's `Guide:` field.

**Guide area: `developer_guide/project_status/`**, which already documents these scripts (`01_development_status_automation.md`, `03_generated_todo_list.md`, and the shared classifier). It is **extended, not duplicated** (ES-005.4). Its `00_index.md` gains one row per slice guide. Placement confirmed with `php scripts/doc-placement.php` at build time; if it rules otherwise, the plan follows it and says so.

| Slice | Guide (new file) | Covers |
|---|---|---|
| 455-1 | `04_records_parser_and_isolation.md` | the parser and diagnoses; the status-sync wrapper made visible; AC-19, AC-19b and their limits |
| 455-2 | `05_records_event_model_and_replay.md` | the grammar and machine forms, start and blocker records, the baseline, per-slice states, the merge contract, the pure replay and AC-19c |
| 455-3 | `06_records_apply_engine.md` | `--apply`, R1 – R8, the journal and recovery, the audit run files, the residual window |
| 455-4 | `07_records_checks.md` | template, id, freshness, journey and drift checks; every warning code |
| 455-5 | `08_records_views_path_and_todo.md` | the path and `TODO.md` views; todo-sync and status-sync made check-only; pre-baseline rows |
| 455-6 | `09_records_new_story.md` | `--new-story` and its lock |
| 455-7 | `10_records_triggers.md` | the Stop hooks, the pre-commit check and the CI reporting job; warning-only policy; what needs the Principal's approval |

Each guide follows the house form: purpose · where it fits · key files · design decisions (with D-refs) · how it works (code from the committed slice) · how to use and extend · testing · pitfalls · traceability. Existing guides 01 and 03 are updated where a slice changes what they describe (455-1, 455-5).

**Classifier, 2026-12-14:** scripts R1; tests R0; the fitness test R2; `.claude/settings.json` R2; `.husky/*` and workflows R3. **Overall R3.**

| Slice | Content | Criteria | Files (allowlist) | Tier → review (D-585) |
|---|---|---|---|---|
| **455-1** | parse and diagnose; the status-sync wrapper made visible; **records-tooling isolation fitness test, both directions** | AC-1, AC-9 (wrapper), AC-19, **AC-19b** | `lib/publicdigit-backlog.php` (**required by `development-status-sync.php:27` and `publicdigit-todo-sync.php:29`, both run by Stop hooks: the Principal's explicit approval, D-617 (3)**) · `development-status-sync.sh` · `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` · `tests/Architecture/RecordsToolingIsolationTest.php` | **R2 → full**; **plus, for the `development-status-sync.sh` change (a Stop-hook body that runs in every session): routed to the Principal as shared configuration: **explicit approval under D-603 (1), ruled D-613 (1); extended to code run indirectly by D-617 (3)** |
| **455-2** | the event model: grammar, start and blocker records, T-1 … T-15 per slice, stages, slices, blockers, the merge contract, replay, `--check` (pure, with fakes and fixture git repositories) | AC-2, AC-3, AC-10, AC-13, AC-19c, AC-20 … AC-23, AC-25 … AC-27 | new `lib/publicdigit-records.php` · **new `lib/publicdigit-records-replay.php` (the replay unit, N-16)** · new `publicdigit-records-sync.php` (check mode, `--baseline-draft`) · tests | R1 → **full (D-613 (4))** |
| **455-3** | the apply engine: guarantees R1 – R8, journal, recovery, audit | AC-11, AC-12, AC-14, AC-24 | the same files · tests | R1 → **full (D-613 (4))** |
| **455-4** | checks: template, missing and duplicate ids, freshness, journey, drift | AC-6, AC-7, AC-15 | the same files · tests | R1 → light |
| **455-5** | views: path and `TODO.md`; todo-sync and status-sync check-only | AC-4, AC-5 | the same files · `publicdigit-todo-sync.{sh,php}` · `development-status-sync.php` · `DEVELOPMENT-STATUS.md` (markers only) · tests | R1 → light; **plus **the Principal's explicit approval as shared configuration (D-603 (1), ruled D-613 (1))**: it stops all Stop-hook writes in every session. No hook behaviour changes outside that route** |
| **455-6** | `--new-story` template filling | AC-16 | new `publicdigit-story-new.php` · tests | R1 → light |
| **455-7** | triggers: Stop hooks check-only, a pre-commit check, a CI reporting job | AC-8, AC-9 | `.claude/settings.json` · `.husky/pre-commit` · new `.github/workflows/publicdigit-records-check.yml` · new `publicdigit-records-sync.sh` · tests | **R3 → full + Principal approval of the shared-hook change (D-603 (1)) + risk acceptance.** *From this slice on, the records scripts are run by hooks, so every later change to them (or to the libraries they load) needs the Principal's explicit approval (D-617 (3))* |

### 13.0 Slice 455-1: build readiness (D-633; D-636 (3); RV-20261214-13 Q6, RV-20261214-14 R14-08)

**Why now:** D-633 puts the main merge after the acceptance of PBDIGIT-456 and **slice 455-1**; 455-2 … 455-7 do not gate it. **D-636 (3) fixes the order: PBDIGIT-456 is built and accepted first; then 455-1 is built.**

**455-1 needs, before its Build Authorisation:**
1. **the plan's approval for this slice, with explicit risk acceptance:** the Principal's approval of this plan and **explicit risk acceptance** (the plan's overall tier is R3, §14, §18), and confirmation (D-581) of the criteria 455-1 carries: AC-1, AC-9 (wrapper), AC-19, AC-19b;
2. **the Principal's explicit approval of the two shared-configuration changes:** `development-status-sync.sh` (a Stop-hook body, D-603 (1), ruled D-613 (1)) and `lib/publicdigit-backlog.php` (run indirectly by two Stop hooks, D-617 (3));
3. **a ruling on Q-455-17** (Layer B's width in AC-19, any `.claude/` path or the records tooling only); this plan recommends keeping it wide;
4. **PBDIGIT-456 built, and the Principal's acceptance of PBDIGIT-456 recorded, before 455-1's Build Authorisation is issued** (D-636 (3) orders the builds; **D-640 (4) (b)** confirms this reading, RV-15 O-4), and a **base that contains its accepted move (C2)**. *Why the base (R14-08 (c)):* a 455-1 build worktree on a base that still tracks the old log path would collect old-path log lines with every build commit until it merged C2. That breaks PBDIGIT-456's premise that no other worktree holds old-path lines (its F-5), so its merge into that worktree would be refused and need the T12 move-then-merge procedure. On a base containing C2, the build worktree writes only its own ignored local stream;
5. **a D-579 Build Authorisation** naming: this plan revision, that base (recorded at the build), the allowlist of the §13 slice table (row 455-1), tier **R2 → full review**, the tests (rows 1, 9, 12, 12b and §13.4), and the guides;
6. **the guides (D-621):** **new guide 04**, `developer_guide/project_status/04_records_parser_and_isolation.md`, and **guide 01 updated**, `developer_guide/project_status/01_development_status_automation.md` (455-1 changes the status-sync wrapper it describes, §13), both committed with the slice before acceptance.

**455-1 does not need:** R13-01, R13-02 or R13-06 (they concern the protocol's mapping and baseline rules and the merge contract, used from 455-2 on); **the baseline act** (D-611 (3)) or any baseline file; protocol adoption; the Q-455-16 grammar (`Accepted:`, `Merge:`, `Supersedes:`, `Guide:`, read from 455-2 on); Q-455-1a, -9, -11, -12, -13 (operational `--apply` and later slices); any CI, workflow or `.husky` change (455-7). *(Rev 4.5's statements about PBDIGIT-456 in this list are withdrawn: D-636 (3) and R14-08 (c), item 4 above.)*

**What 455-1 is, in one line:** the parser and its diagnoses, the status-sync wrapper made visible, and the records-tooling isolation fitness test in both directions; it writes no record line and changes no story.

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
| 11a | merge contract (§6.5; F-02; **N-09, N-10**) | fixture repositories: a `--no-ff` merge containing `Accepted: A` via its second parent, after the acceptance commit → `merged, slice k (merge authority unchecked)`. **Each of these → G-18, the slice stays `build accepted`:** **partial merge** (an older branch commit merged, A not contained) → `[merge-undetectable]`; **effect recorded after the merge** → `[merge-before-acceptance]`; **forged subject** (`Merge branch '<B>'` on a commit not containing A) → `[merge-undetectable]`; squash, rebase, cherry-pick, fast-forward; a start record without `Branch` or `Target`; **a merge carrying unaccepted commits → `[merged-beyond-acceptance]`, now a G-18 stop (D-618 (2))**; **a merge into `main` → `[merge-needs-decision]`**. *(An acceptance without `Accepted:` → `[malformed-effect]`, G-4 only, N-09.)* **Reported alongside, slice unchanged:** **commits added after acceptance** → `[branch-commits-unmerged]`; a deleted branch → `[branch-unavailable]` (detection still works by A). **No patch comparison, no subject matching** | 455-2 |
| 11b | start-record identity (N-1) | a restart `…-02` after an invalid `…-01` → `…-02` counts, `…-01` reported once; two files with one identity → `[start-duplicate-seq]`; a start record's own records-only commit → **not** `[work-without-start]` (N-2) | 455-2 |
| 11c | blocker records (C-1) | a malformed record; a `Basis` naming no decision; a record whose fields other than `Resolved-evidence` changed in history; **a record deleted from HEAD → `[blocker-record-deleted]`, still blocking** → the matching codes | 455-4 |
| 11d | **the status baseline (§6.6; F-03, D-611 (3))** | (a) a legacy story with a hand status line and no later effect → `--apply` leaves it **byte-for-byte unchanged**, no `[status-disagrees]`; (b) a legacy story with a later effect → the transition starts from its baseline state; (c) an `unmapped` baseline story with a later effect → `[baseline-unmapped]`, not applied; (d) pre-baseline effects (D-601/D-604 shapes) → not replayed; (e) no baseline act → `[no-baseline]`, no record line written, `TODO.md` still generated with `pre-baseline (hand-kept)` rows (N-12); **(f) a baselined `AUTHORISED (plan)` story and (g) an `unmapped` story each reach `build, slice 1` through recorded effects and start records only: T-6 plan start record, T-7, T-8, T-9 (N-01, R12-01, §6.6); (f′) without the T-6 start record, `AUTHORISED (plan) → IN PROGRESS (plan accepted)` is refused (G-12)**; (h) `DONE (design)` and an unqualified `AUTHORISED · …` line map as §6.6's table says; **(i) D-623 (1), a PBDIGIT-456-shaped story: status line `PROPOSED … not authorised`, cited rows authorising its plan stage, no later ending effect → in flight, baseline state from the rows, its status line byte-for-byte unchanged; a story whose authorising row is followed by a cited CLOSED row → not in flight; a cited row that does not resolve → G-4**; **(j) D-623 (2): an `unmapped` story appears in the needs attention section of both views; each `--check` run warns `[baseline-unmapped-story]`; a `DONE (design)` story is not in the done count; a Principal-stated stage with a cited row shows as `(Principal-stated, D-nnn)`; one without cited evidence → rejected, story stays `unmapped`**; **(k) D-623 (4): the baseline file changed by one byte after the act, or a source commit that does not exist → `[baseline-mismatch]`, no record line written**; **(k′) D-632 (2), the real order, act, then file:** a fixture repository draws the draft at commit S, the act records S and the content's SHA-256, and PDGE files the file in a **later** commit F (absent at S) → the baseline is **valid** and T-0 is applied; the same with the file filed byte-identical but S replaced by a non-existent sha → `[baseline-mismatch]`; **(l) D-632 (3), pre-baseline:** no act exists; a story with `DONE (design)` → in `TODO.md` and the `AUTO-*` blocks it is **not counted as done** and appears under needs attention with `qualified-done`; an unqualified `DONE` story is counted as done (PF-32: `--apply` replays a legacy story without later effects → caught by (a)) | 455-2 / 455-3 |
| 11f | **re-authorisation, T-8r (D-618 (1); N-03)** | a slice `in progress` re-authorised with `Supersedes:` naming its authoriser → back to `authorised`, its old start record no longer counts, a new `…-02` start moves it on; **without `Supersedes:`** → `[transition-refused]`; `Supersedes:` naming another decision → refused; re-authorising a `build accepted` or `merged` slice → refused | 455-2 |
| 11g | **G-18 way out, T-11p (D-617 (2); N-06)** | a slice stuck at `[merge-needs-decision]` (merge into `main`) and one at `[merged-beyond-acceptance]` → a Principal `→ IN PROGRESS (merged, slice k); Merge: <sha>` (**R12-09:** the same effect on an `in progress` slice and on an already `merged` slice → `[transition-refused]`, G-12) with (Q) provenance → `merged`; the same effect with label-only provenance → `[provenance-incomplete]`; with an unknown sha → `[unknown-commit]`; the story then reaches DONE by T-12b | 455-2 |
| 11h | **machine forms (N-02)** | a row with a prose `*Effect:*` only → nothing applied, no warning; an `Effect:` line with (Q) provenance → applied; with an answer label only → `[provenance-incomplete]`; with a `Provenance:` pointer to a missing heading → `[provenance-unresolved]` | 455-2 |
| 11i | **the guide field (D-621; protocol Rev 9; R12-04)** | an acceptance effect **without `Guide:`** → G-4, not accepted; **with a path absent at the `Accepted:` commit** (present only in a later commit) → `[guide-missing]`, G-4, not accepted; with a path outside `developer_guide/` → G-4; **with a file (a blob) present at that commit → accepted**; **with a directory path, e.g. `developer_guide/project_status/`, which exists at that commit as a `tree` → `[guide-missing]`, G-4, not accepted** (unconditional) | 455-2 |
| 11e | **per-slice semantics (F-04)** | the required set from `Stages required:`; slice 3 `not authorised` → story `IN PROGRESS (plan accepted)`; a tie → the lowest slice; a blocker on slice 2 → story `BLOCKED (build, slice 2)`; **a story still in `AUTHORISED (plan)` with slices `not authorised` shows its plan-stage status, not `IN PROGRESS (plan accepted)` (N-08)**; story with `**Slices:**` intact; a start record for slice 1 while blocked → slice 1 `in progress` and `[event-while-blocked]`; `Stages required: build` alone → `[stages-unsupported]` | 455-2 |
| 12 | access to product code or databases (**limits, F-11:** static token scan of the tooling only; it cannot see paths built at run time, nor product access through a shell-out whose command is assembled from variables; it does not prove the tooling's runtime behaviour) | `RecordsToolingIsolationTest`: refuses DB access (`PDO`, `pg_connect`, `mysqli`, `DB::`, `artisan`, `psql`), framework or product classes (`Illuminate\\`, `App\\`, `vendor/autoload.php`, `bootstrap/app.php`), `.env`, and reading file contents under `app/`, `database/`, `routes/` or `config/`. **Path names in git queries are allowed** (`publicdigit-todo-sync.php:33`). RED via the planted read PF-16; **base passes, recorded honestly as a control** | 455-1 |
| 12b | **reverse direction: the product does not reference the tooling** (D-607 (2); design §5a, `60a82eb66`) | specified in full in **§13.4** (the principal reviewer's finding 1; PD-Architect C-1 … C-3; run 2 F-13) | 455-1 (R2) |
| 12c | **replay purity, AC-19c** (PD-Architect C-4, `3de91424e`; the Hexagonal boundary inside the tooling) | a token scan of **the replay unit, the file `lib/publicdigit-records-replay.php` (N-16)**: no reference to `RecordsRepository`; no filesystem, process, git or clock function (`fopen`, `file_*`, `exec`, `proc_open`, `shell_exec`, `` ` ``, `time`, `date`, `microtime`, `hrtime`, `DateTime*`); its tests pass plain values only. **PF-33:** a `RecordsRepository` call planted inside the replay → RED | 455-2 |

### 13.4 AC-19b, the reverse isolation test, specified (D-607 (2); design §5a; the principal reviewer's finding 1, relayed by PDGE)

**Home:** a second test method in `tests/Architecture/RecordsToolingIsolationTest.php`, beside AC-19 (R2, slice 455-1).

**The rule (§5a):** no product code, configuration or build file references the records tooling. The product must run unchanged without `.claude/scripts/`.

**1 · Scanned: tracked files only** (`git ls-files`, so untracked local files cannot make the result differ between machines).

| Group | Paths | Source |
|---|---|---|
| product source | `app/`, `routes/`, `database/`, `resources/` | §5a |
| configuration and bootstrap | `config/`, `bootstrap/app.php` | §5a |
| build and dependency manifests | `composer.json`, `package.json` | §5a |
| **entry points and build configuration** | `artisan`, `public/index.php`, `server.php`, `vite.config.js`, `webpack.config.js`, `webpack.mix.js`, `tailwind.config.js`, `tsconfig.json` | addition to §5a, **confirmed by PD-Architect** (`3de91424e`). **C-1 (a): a listed root file missing at test time is reported and fails non-vacuity; never skipped** |
| **generated bootstrap cache** (run 2 F-13 (3)) | `bootstrap/cache/*.php` that are **tracked** | it is tracked and loaded at run time, so it is scanned (Layers A and B), not excluded |

Today these are 4,152 tracked files under the §5a directories, plus the root files.

**2 · Deliberately excluded, and why:**

| Excluded | Why |
|---|---|
| `.github/workflows/` (PD-Architect C-1 (b)) | CI is an adapter **around** the product and may legitimately invoke the tooling (the responsibility map) |
| `phpunit.xml` and other test configuration (C-1 (b)) | test configuration, like `tests/` |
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
| **A · identifiers anywhere** | every scanned file, any type, including comments | refused on any occurrence (§5a): `.claude/scripts`; the tooling's file names (`publicdigit-backlog`, `publicdigit-records`, `publicdigit-todo-sync`, `publicdigit-story-new`, `development-status-sync`); and the **identifiers derived from the tooling itself**. The test reads the tooling files with `token_get_all` and collects every declared function name. **Generic-name guard (F-13 (5)):** every derived function name must start with `publicdigit_`; a tooling function without that prefix fails the test at derivation (`[generic-tooling-identifier]`), so a generic name can never become a product-wide false positive (today `publicdigit_backlog_items`, `publicdigit_backlog_class`, `publicdigit_backlog_status_text`) and every constant prefixed `PUBLICDIGIT_`. **New functions are covered automatically.** Generic constants (`REGISTER`, `GROUPS`, `FINISHED`) are not derived, because they would match unrelated product code (§4) |
| **B · PHP code tokens** | every scanned `.php` file and `artisan` | `token_get_all`. **String-token kinds checked (C-2): `T_CONSTANT_ENCAPSED_STRING` and `T_ENCAPSED_AND_WHITESPACE`** (interpolated strings, heredoc and nowdoc bodies). Blade text outside PHP tags is `T_INLINE_HTML`, not checked by Layer B; Layer A covers it. Refused: an `include`, `include_once`, `require` or `require_once` whose operand contains a string token with any `.claude/` path; and any **non-comment** string token containing `.claude/`. This catches `base_path('.claude/…')`, `Process::run('php .claude/…')` and config values. **Comment tokens are ignored by this layer**, which is what allows the existing comment mentions |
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
- **Wider than D-607 (2), stated (F-13 (2)):** Layer B refuses **any** `.claude/` path in a PHP string, not only the records tooling's. Kept deliberately (the product must not depend on anything under `.claude/`); **for the Principal or PD-Architect to confirm**, or to narrow Layer B to the records tooling.

**5 · RED (in a scratch worktree, never the main tree). One planted fault per layer:**

| Fault | Planted in a product file | Layer | Expected |
|---|---|---|---|
| PF-23 | `require '.claude/scripts/lib/publicdigit-backlog.php';` in an `app/` file | B (and A) | RED, naming file and line |
| PF-25 | a call `publicdigit_backlog_items(base_path())` in an `app/` file, no path at all | A, via the **derived** identifier | RED |
| PF-26 | `"files": [".claude/scripts/lib/publicdigit-backlog.php"]` in `composer.json` autoload | C | RED |
| PF-27 | `"records": "php .claude/scripts/publicdigit-records-sync.php --check"` in `package.json` scripts | D | RED |
| PF-28 | a `config/` value `'records_script' => base_path('.claude/scripts/x.php')` | B | RED |
| PF-24 | the scan widened to the bare word `.claude` | — | caught by the negative cases (§4) failing |
| PF-34 (C-2) | a heredoc `<<<EOT … .claude/scripts/lib/publicdigit-backlog.php … EOT` in an `app/` file | B (`T_ENCAPSED_AND_WHITESPACE`) | RED |
| PF-35 (F-13 (4)) | plain Blade text (outside PHP tags, so `T_INLINE_HTML`) naming `.claude/scripts/publicdigit-records-sync.php` in a `resources/views/` file | A (Layer B cannot see it) | RED |
| PF-36 (F-13 (4)) | `import x from '../../.claude/scripts/lib/publicdigit-backlog.php'` in a `.vue` file | A | RED |
| PF-37 (C-1 (a)) | one listed root file (`server.php`) removed in the scratch worktree | non-vacuity | RED: reported as missing, never skipped |

**The base is the control:** expected to pass, recorded as a control and **not presented as RED** (§5a).

**6 · GREEN evidence required:**
- the test output on the base;
- **non-vacuity counts printed by the test and asserted:** the files scanned per layer (Layer B ≥ 1,000 PHP files; Layers C and D exactly one file each); the derived identifier list, **non-empty** (the test fails if the tooling files cannot be found, rather than passing on nothing);
- each planted fault's RED output, with the fault reverted afterwards;
- the negative cases passing;
- **one runtime evidence run (evidence pack only, not a permanent test):** in a scratch worktree with `.claude/scripts/` moved aside (never deleted), with no `.env` copied, the application boots (`php artisan list` exits 0) and the GreenfieldCore and Architecture suites run by name. Their results are compared with the baseline by test name. **Expected differences, listed in advance (F-13 (1)):** the AC-19 / AC-19b test itself (it cannot derive identifiers without the tooling) and every `tests/Unit/Tooling/` test fail by design; they are excluded from the comparison **by name**, and every other difference is a finding. This is the only direct evidence for "the product runs unchanged without `.claude/scripts/`", and it covers the exercised paths only.

**7 · What it proves, and what it does not:**

| It proves | It does not prove |
|---|---|
| no **tracked** product source, configuration, entry point or build manifest **statically** references the records tooling: by path, by the tooling's derived identifiers, by include or require, by composer autoload, scripts or providers, or by npm scripts | **L-1:** references built at run time by string construction (e.g. `'.cla'.'ude/scripts'`). No static test can see them |
| — | **L-2:** references inside untracked or generated files |
| — | **L-3:** values supplied through `.env` (not read, by policy). Only `config/` defaults are checked |
| — | **L-4:** that the product **behaves** identically without the tooling. Only the one-off runtime run of (6) gives evidence, and only for the exercised paths |
| — | **L-5:** anything about the **EKS** tooling (`scripts/lib/EngineeringKnowledge/`, autoloaded by the product). That is a separate boundary question for PD-Architect (the Layer-C observation) |
| — | **L-6 (PD-Architect C-3):** front-end files (JS, TS, Vue) are covered by **Layer A only**: an import of a **non-tooling** `.claude/` file from front-end code is not refused, whereas PHP refuses it (Layer B). Stated, not tested, because the records tooling is PHP and shell |
| — | **the Hexagonal layering inside the product.** That is Deptrac's and the other Architecture tests' job. **Inside the tooling**, it is AC-19c (row 12c) |

**8 · Confirmation:** **PD-Architect confirmed** the dependency rule with conditions C-1 … C-3, and the Hexagonal boundary subject to C-4 (`3de91424e`). **All four are folded in Rev 4.0** (C-1 above; C-2 Layer B and PF-34; C-3 as L-6; C-4 as AC-19c, row 12c). Open: F-13 (2), the Layer-B width.

### 13.2 One negative test per stop condition (G-1 … G-18)

- **M conditions:** plant the condition; expect its code; **nothing written**.
- **J conditions (G-9, G-11, G-13):** prove the script **emits no classification and changes nothing**.

| G | Fixture → expected |
|---|---|
| G-1 | a start record while the story is only PROPOSED → `[start-mismatch]` |
| G-2 | a staged path outside the Build Authorisation's `Allowlist:` → `[outside-allowlist]` (check only); with no readable allowlist → `[allowlist-unreadable]` |
| G-3 | a new story missing Q2; one citing an absent D → `[template]`, `[unknown-decision]` |
| G-4 | §13.1 rows 4 and **11h** (provenance forms, N-02); an acceptance without `Accepted:` |
| G-5 | §13.1 row 2 |
| G-6 | a story with two status lines; a path effect that would alter a row's label → `[refused-beyond-record-lines]` |
| G-7 | §13.1 row 6 |
| G-8 | a filed review whose recorded fingerprint mismatches → `[report-hash-mismatch]`; with no recorded fingerprint → nothing (only what is recorded is checked) |
| G-9 | prose "the order changes", no effect → **silence, no change** |
| G-10 | a crashing check at commit → visible `CHECK FAILED`; **the commit proceeds** (warning-only) |
| G-11 | a commit with no allowlist anywhere → **no permission judgement** |
| G-12 | §13.1 rows 1 and **11f** (re-authorisation without or with a wrong `Supersedes:`) |
| G-13 | an effect whose provenance does not mention the story → **applied if well-formed**: the script makes no meaning call |
| G-14 | an authorising effect without `Stages required:` → `[stages-unclear]`, not applied |
| G-15 | a start record with the wrong slice, or base; a non-records commit on a branch naming the story with no start record → `[start-mismatch]`, `[work-without-start]` |
| G-16 | §13.1 row 10 |
| G-17 | a roadmap order differing from the replayed path → `[roadmap-path-drift]`; the roadmap is untouched |
| G-18 | §13.1 row 11a (partial merge, merge before acceptance, forged subject, merge into another branch, merged beyond acceptance); its way out, row **11g** |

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
| PF-29 | R6 reverts regardless of HEAD's content → caught by the committed-partial-write test (§8) |
| PF-30 | R7 omits a changed file from the run file → caught (§8) |
| PF-31 | R4 identity keyed on effect text → a duplicate applied twice → caught (§8) |
| PF-32 | `--apply` rewrites a legacy story without later effects → caught by row 11d (a) |
| PF-33 | the replay calls `RecordsRepository` → caught by AC-19c (row 12c) |
| PF-34 … PF-37 | §13.4 (5): heredoc, Blade, Vue, missing root file |
| PF-38 | the merge contract accepts a subject match → caught by row 11a's forged-subject fixture |
| PF-39 | the `Guide:` check reads the path in the **working tree** instead of at the `Accepted:` commit → caught by row 11i (path added only after acceptance) |
| PF-40 | the `Guide:` check uses `git cat-file -e` (existence) instead of the object type → caught by row 11i's directory case (R12-04) |
| PF-41 | the draft or the replay takes the in-flight decision (or a stage) from the **status line** → caught by row 11d (i) (PBDIGIT-456 shape) and (j) (D-623 (1), (2)) |
| PF-43 | the integrity check requires the baseline file at the source commit (Rev 4.4's wording) → caught by row 11d (k′): a correctly filed baseline is refused (D-632 (2)) |
| PF-44 | the pre-baseline views count the classifier's done, including `DONE (design)` → caught by row 11d (l) (D-632 (3)) |
| PF-42 | the baseline hash is checked only when the file is first read, or not at all → caught by row 11d (k) (D-623 (4)) |

**Operational dry run** before any switch-on: `--apply` on a **copy** of the repository. It reports every file that would change and the warning counts by code; the Principal sees the volume first.

## 14 · Review and the Principal's acceptance criteria

| Stage | Review | The Principal |
|---|---|---|
| this plan + protocol **Rev 13** (`3c1d537d3`; Rev 12 `e1c385d91` and Rev 11 `7eb506faf` re-checked in RV-20261214-15 and -16; earlier revisions reviewed: Rev 9 `490e3c0e4` in RV-20261214-12, Rev 10 `fce976f9c` in RV-20261214-13) + the PBDIGIT-456 plan | PD-Architect confirmation, then **one combined full R3 review** (RV-20261214-07, re-reviewed as RV-10, RV-12, RV-13 and re-checked as RV-14, RV-15 and RV-20261214-16; Rev 4.8 verified by PDGE, D-643 (2)), covering the two work items **separately** (D-603 (6)), and including R-4 and **effect-line sampling against provenance** | approves with explicit risk acceptance; rules the open questions; confirms the criteria below |
| each slice | a Build Authorisation (D-579): plan revision, base, allowlist, tier, tests, permitted operations; the review by tier | accepts each slice on evidence (EP-02); **the implementer never accepts its own work** |
| operational use of `--apply` | — | the commit permission (Q-455-1a), the baseline order (Q-455-13), **the status baseline act (§6.6, D-611 (3))**, and slice **455-5** in place (proposed prerequisite) |

**Criteria proposed by the implementer, for PDGE or the Principal to confirm (D-581):**
- **AC-11** Isolation: hooks and CI never write. *(Story AC-8 read as amended by D-611 (4): checked at every commit; applied only at EV-11.)*
- **AC-12** No staging, no commit, no post-commit write.
- **AC-13** Only table transitions.
- **AC-14** Guarantees R1 – R6.
- **AC-15** Validation and detection.
- **AC-16** Template filling only.
- **AC-17** Register, roadmap, start records and blocker records read-only for the script.
- **AC-18** N-1 … N-10 and G-1 … G-18 pass.
- **AC-19** No product code or database access.
- **AC-19c** The replay is pure: it references no `RecordsRepository` and calls no filesystem, process, git or clock function (PD-Architect C-4).
- **AC-19b** No product code, configuration or build file references the records tooling (the reverse direction of AC-19; D-607 (2)). *Wording from PD-Architect's design §5a; adopted by the Principal's ruling, to be confirmed as a criterion with the others.*
- **AC-20** E-10 holds; a qualified DONE is refused.
- **AC-21** Start records (§5) are the only route into IN PROGRESS.
- **AC-22** Least-advanced-slice status; DONE needs every required slice merged (T-12b) or the declared final stage (T-12a).
- **AC-23** Blockers by reference: never unblocked while one remains; recomputed, not restored.
- **AC-24** Audit (R7).
- **AC-25** Merge contract (§6.5): `merged` only for a two-parent merge on the declared target's first-parent history that brings in the **accepted commit** through its second parent, **after** the acceptance was recorded (by ancestry); unmerged branch commits and unaccepted merged commits are reported; the merger's authority is disclosed as unchecked; everything else → G-18, never inferred.
- **AC-26** Records: start and blocker records are read, never written, by the script; their checks are presence and form only; the register is read as decisions only.
- **AC-27** The status baseline (§6.6): **its integrity check names the draft's source commit and the filed file's SHA-256 and passes in the real order, act then file (D-632 (2)); before the act, a qualified DONE is never counted as done in any view (D-632 (3));** **in flight is decided by cited rows, never by the status line, and PBDIGIT-456 is in flight (D-623 (1))**; `unmapped` stories appear in a needs attention section of both views with a standing `--check` warning and are never counted as done, and a stated stage is only Principal-stated with cited evidence (D-623 (2)); the act's source commit and SHA-256 are checked on every run (D-623 (4)); in-flight stories carry stages, slice states, blockers and authorising decisions from cited rows; legacy stories without later effects are never rewritten; only post-baseline effects are replayed; `unmapped` stories accept only a T-2u effect; a baselined and an `unmapped` story both reach `build, slice 1` through effects and start records only, within the transition table (R12-01).
- **AC-28** Machine forms (N-02): only `Effect:` lines are parsed; prose `*Effect:*` is ignored; provenance (Q) or (P) is checked (G-4).
- **AC-29** Re-authorisation (T-8r) and the Principal `Merge:` effect (T-11p) behave as §6.3 – §6.5 state; `[merged-beyond-acceptance]` and `[merge-needs-decision]` are G-18 stops.
- **AC-30** No slice acceptance without its developer guide: the `Guide:` path is a **file (a blob)** at the accepted commit; a missing path or a **directory** (a tree) is G-4; **PD-Reviewer judges its adequacy at every review depth, the Principal decides acceptance** (D-621, D-623 (3)).

**Per-slice evidence:**
- RED failing for the intended reason;
- GREEN;
- regression by name;
- the planted-fault table;
- the dry run (from 455-3 on);
- **the slice's developer guide, committed before acceptance, and the updated `00_index.md`** (D-621);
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
| PDGE's blocker-record edits drift beyond the resolution line | `[blocker-record-rewritten]`, `[blocker-record-deleted]` |
| **The merger's authority is unchecked** (F-02) | disclosed on every `merged` slice; the Build Authorisation states the merge practice |
| **R2 residual window** with editors that take no lock (F-06) | narrowed, disclosed, `[post-write-mismatch]` afterwards |
| **`--apply` by any session** (F-12) | procedural only until R-4; banner on every run |
| **Uncommitted `--apply` output swept by a broad `git add`** (Q9) | explicit path list; immediate commit by the role |
| **Audit durability depends on the role** (R7) | disclosed; `[audit-not-committed]` |
| **The baseline freezes hand-kept errors** (D-611 (3)) | accepted by the Principal's act; later effects correct them, visibly |

## 16 · Dependencies

| Dependency | Status |
|---|---|
| Protocol **Rev 13** (DRAFT, `3c1d537d3`; Rev 12 `e1c385d91` and Rev 11 `7eb506faf` unchanged outside G-18; Rev 10 `fce976f9c` reviewed in RV-20261214-13; Rev 9 `490e3c0e4` in RV-20261214-12) | the model of this plan; it mirrors §6.3 (machine forms, `Merge:`, `Supersedes:`, `Guide:`), §6.5, §6.6; **re-checked for Rev 4.5, 4.6, 4.7 and 4.8** (§25, §26, §28) |
| **The status baseline act** (D-611 (3)) | at commissioning; blocks operational `--apply` and every record-line write |
| **PBDIGIT-456** (the post-commit write, plan Rev 2.1 `f9fead4c6`) | separate; AC-12's repository-wide statement can be proven only after it; **with 455-1, it gates the main merge (D-633)**; **built and accepted before 455-1 is built (D-636 (3), §13.0)** |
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
| ~~Q-455-15~~ | hook-body scripts as shared configuration | **ruled, D-613 (1): yes**; 455-1 and 455-5 each need the Principal's explicit approval |
| Q-455-16 | The `Accepted:`, `Merge:`, `Supersedes:` and `Guide:` fields of effect lines and the §6.5 merge contract (grammar; F-02, R12-08) | accept, mirrored in protocol Rev 11 (since Rev 9, with `Merge:`, `Supersedes:` and `Guide:`; D-617 (2), D-618 (1), D-621) |
| Q-455-17 | Layer B's width: any `.claude/` path, or the records tooling only (F-13 (2)) | keep it wide |
| ~~Q-455-18~~ | review depth for 455-2 and 455-3 | **ruled, D-613 (4): full** |

*(Settled by D-611: F-05 application at commit (D-611 (4)); adopting the existing estate, by the baseline rule (D-611 (3)). Settled and removed earlier: owners, the apply step, DONE's meaning (D-603); D-604's wording; Q-455-2 and Q-455-10; **Q-455-14: the folder, by D-605 (4); the start-record form, by PD-Architect's confirmation `26b9da6f3`, with N-1 applied**.)*

## 18 · Next actions

1. PDGE verifies Rev 4.8 against R16-03 (D-643 (2)); no further review round. Protocol Rev 13 (`3c1d537d3`) is current and §6.5 matches it (checked 2026-12-14).
2. The Principal rules the open questions (§17: Q-455-1a, -9, -11, -12, -13, -16, -17; Q-455-15 and -18 are ruled, D-613), confirms AC-11 … AC-30 (D-581), approves with risk acceptance, and authorises slices one by one, starting with **455-1** (R2), whose readiness is §13.0. **D-633, D-636 (3):** PBDIGIT-456 (first) and 455-1 are on the critical path to the main merge.

**Traceability:**
- **Decisions:** D-303 (1), D-423, D-579, D-581, D-585, D-586, D-593, D-598 … D-605, D-607, **D-611**, **D-613**, **D-617**, **D-618**, **D-621**, **D-623**, **D-624 (4)**, **D-632 (2), (3)**, **D-633**, **D-636 (3)**, **D-640 (4) (b)**, **D-643 (2)**.
- **Reviews:** **RV-20261214-16** (`1a53907e…d42b`, tiny re-check); **RV-20261214-15** (`f79e768d…4abd`, re-check); **RV-20261214-14** (`f8c06243…ab8f`, re-check); RV-20261214-13 (`e0607787…1372`); RV-20261214-12 (`45d23e0f…565c`); RV-20261214-10 (`db95f463…d37b`); RV-20261214-07 run 2 (counts; `5ce68684…37aa6`) and run 1 (corrections; `9070285f…683a`); the boundary review `0a36f7e0e`; the confirmation `bff6486af`.
- **Protocol:** **Rev 13 `3c1d537d3`** (current; marks one G-18 sentence as narrowed); Rev 12 `e1c385d91` (G-18 only); Rev 11 `7eb506faf`; Rev 10 `fce976f9c` (reviewed in RV-20261214-13); Rev 9 `490e3c0e4` (reviewed in RV-20261214-12); Rev 8 `4870e78db`; Rev 5 `8e379cd7e`; **Rev 4 `87c68f537`**; Rev 3 `573d35810`; Rev 2 `d0e91eab9`; Rev 1 `3959f2f29`.
- **PD-Architect's AC-19b confirmation:** `3de91424e` (C-1 … C-4).
- **Design:** the responsibility map and reverse test, `docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md` §5a, **Rev 1.1** (re-pinned; `3de91424e`, diagrams `86cd51bfa`). Rev 1.0 was `60a82eb66` (N-11).
- **PD-Architect's confirmation:** `26b9da6f3` (C-1 … C-3, N-1 … N-4).
- **Stories:** PBDIGIT-455; PBDIGIT-456 (plan Rev 2.1, `f9fead4c6`).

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

## 21 · Revision 4.0 (D-611; RV-20261214-07 run 2 and run 1; PD-Architect `3de91424e`)

### 21.1 Disagreement first
**None in substance.** Two clarifications:
- **F-02 (4), ordering:** a total order between a register commit and a merge on another branch cannot be derived from git without dates. The plan therefore defines ordering **by ancestry only** and reports the undeterminable case as G-18 (`[merge-order-undetermined]`), rather than inventing an order. If the Principal wants merges into a branch other than the records branch to count, that needs a rule (e.g. the records commit merged into the target first); not assumed here.
- **F-02 (6), merger authority:** git cannot prove it; the plan **discloses** it as unchecked rather than pretending to check it.

### 21.2 Dispositions

| Finding | Disposition | Where |
|---|---|---|
| F-02 / S2-M2 (MAJOR) | `Accepted:` commit; containment through the second parent; ancestry ordering; `Target` field; unmerged and beyond-acceptance commits reported; authority disclosed unchecked; subject fallback removed; fixtures: partial merge, commits after acceptance, effect after merge, forged subject | §5.1, §6.3, §6.5, §13.1 11a, AC-25, PF-38 |
| F-03 / S2-M1 (MAJOR) + D-611 (3) | the status baseline: one-time snapshot, Principal's act; legacy stories without later effects never rewritten; pre-baseline effects not replayed; `unmapped`; fixtures | §6.3, §6.6, §7, §13.1 11d, AC-27, PF-32 |
| D-611 (4) | checked at every commit, applied only at EV-11; story AC-8 read as amended (story text is PDGE's) | §4, AC-11 |
| F-04 | slice-state vocabulary with an initial state; order; ties; story mapping; BLOCKED as overlay; `[event-while-blocked]`; allowed stage combinations; build-only refused | §6.1, §6.4, §13.1 11e |
| F-06 / S2-D3 (2), (3) | journal resolved against HEAD's content (`[recovered: committed]`); residual window disclosed with post-write verification; lock in the common git dir | §8, PF-29 |
| F-07 / S2-D1 | 455-1 and 455-5 hook-body changes routed to the Principal under D-603 (1), pending Q-455-15; no hook behaviour changed outside that route | §13, §17 |
| F-10 | Rev 3 references updated; G-1 … G-18; start-record identity without the date; "latest" = highest seq | §5.1, §13.2, §14, §16 |
| F-11 / S2-D4 | planted faults for R4 (PF-31) and R7 (PF-30); clock and timing isolation; AC-19 forward limits | §8, §13.1 row 12 |
| F-12 | blocker qualification unsampled and `--apply` by any session: both disclosed | §4, §5.2, §15 |
| F-13 | (1) expected runtime-run failures listed; (2) Layer B width stated, Q-455-17; (3) tracked `bootstrap/cache` scanned; (4) Blade and Vue faults; (5) generic-name guard | §13.4 |
| C-1 … C-4 (PD-Architect) | missing root file fails; `.github/workflows/` and `phpunit.xml` excluded with reasons; token kinds and heredoc fault; L-6; AC-19c with PF-33 and the §7 sentence | §7, §13.1 12c, §13.4, AC-19c |
| S2-D2 | required-slice set; corrected example | §6.4 |
| S2-D3 (1), (4) | 455-5 proposed as operational prerequisite; `--new-story` under the lock | §4, §9, §14 |
| S2-D5 | full review proposed for 455-2 and 455-3 (Q-455-18) | §13 |
| S1-D3 (deleted blocker) | `[blocker-record-deleted]` | §5.2, row 11c |
| Q9 residuals | duplicate effect: lowest D-number applied; broad `git add` sweep disclosed | §4, §6.3 |

**Not in this plan (PDGE's):** F-01 (provenance standard, D-611 (2)), the protocol text of Rev 5, the story file's AC-8 wording, the `session-changes-logger.sh` observation (a backlog item, run 2).

**Revision 4.1 (D-613):** Q-455-15 ruled (hook-invoked scripts are shared configuration; 455-1 and 455-5 need the Principal's explicit approval); Q-455-18 ruled (full review for 455-2 and 455-3). Still open: Q-455-16 (`Accepted:` grammar, via protocol Rev 5) and Q-455-17 (Layer B's width).

## 22 · Revision 4.2 (RV-20261214-10; D-617, D-618)

**Disagreement first: none.** **N-02's proposal is confirmed:** prose `*Effect:*` text stays prose and is ignored; only lines beginning `Effect: ` are parsed. *Consequence, stated:* D-608 … D-618 carry only prose effects, so none of them moves a status. Decisions that should move a status after the baseline need an `Effect:` line.

| Finding | Disposition | Where |
|---|---|---|
| **N-01 (MAJOR) / D-617 (1)** | baseline carries stages, slice states, blockers and authorising decisions from cited rows; mapping table (no qualifier; qualified DONE); T-2u for `unmapped`; start records citing pre-baseline decisions; fixtures (f), (g) | §5.1, §6.6, §7, row 11d, AC-27 |
| **N-06 / D-617 (2)** | Principal-only `Merge:` effect (T-11p); merges into other branches count only that way (`[merge-needs-decision]`) | §6.3, §6.5, row 11g, AC-29 |
| **N-10 / D-618 (2)** | `[merged-beyond-acceptance]` is a G-18 stop | §6.5, row 11a |
| **N-03 / D-618 (1)** | `Supersedes:` grammar; T-8r from `authorised` / `in progress` only; G-12 otherwise; back to `authorised` | §6.3, §6.4, row 11f |
| **N-04 / D-617 (3)** | `lib/publicdigit-backlog.php` routed in 455-1; from 455-7 on, all hook-run records code | §13 |
| **N-05 / D-617 (4)** | sampling clause and monthly fallback, the same text as S1 | §5.2 |
| **N-02** | machine forms for effects and provenance (Q)/(P); G-4 mirrored; prose ignored (confirmed) | §6.3, row 11h, AC-28 |
| N-08 | slice-based status only from `plan accepted` | §6.4, row 11e |
| N-09 | missing `Accepted:` → G-4 only | §6.3, §6.5, row 11a |
| N-11 | header to Rev 5/6; §14, §16, §18 updated; design Rev 1.1 cited; AC order fixed | header, §14, §16, §18 |
| N-12 | pre-baseline `TODO.md` and `AUTO-*` from the classifier, marked `pre-baseline (hand-kept)` | §6.6, row 11d (e) |
| N-16 | the replay unit is the file `lib/publicdigit-records-replay.php` | §7, §13, row 12c |
| N-07, N-15 | PDGE's (register rows; story text) | — |

## 23 · Revision 4.3 (D-621)

**Disagreement first: none.** One proposal: the `Guide:` path must be a file, not a directory (§6.3), so the machine check cannot be met by naming an area folder. That is PDGE's to adopt or refuse.

| Item | Where |
|---|---|
| a guide per slice 455-1 … 455-7, area `developer_guide/project_status/` (extended), with its index | §13 |
| `Guide: <repo path>` mirrored from protocol Rev 8 (path exists at the accepted commit; G-4 otherwise; adequacy by review) | §6.3 |
| test row: no `Guide:` / path absent at the accepted commit → G-4, not accepted; present → accepted | §13.1 row 11i |
| planted fault | PF-39 |
| criterion | AC-30 |

## 24 · Revision 4.4 (RV-20261214-12)

**Disagreement first: none.** R12-02 and R12-03 were held until the Principal ruled; **D-623** rules them and is folded in here, so this is one revision. *Checked test-first, twice:* the RV-12 plan check (RED: 14 failures on Rev 4.3 for this plan, each for the intended reason; then GREEN), and a D-623 plan check (RED: 14 failures; then GREEN).

| Finding | Disposition | Where |
|---|---|---|
| R12-01 | (f) and (g) take a T-6 plan-stage start record before T-7; the wording is "effects and start records"; a negative case (f′) shows the shortcut is refused. **The transition table is unchanged** | §6.6, row 11d, AC-27 |
| R12-04 | the `Guide:` rule is unconditional: `git cat-file -t` must print `blob`; a directory (`tree`) is G-4; the directory case is unconditional in row 11i and in AC-30; PF-40 | §6.3, row 11i, AC-30, §13.2 |
| R12-08 (S2 part) | the stale "Protocol Rev 5 … T-10" note corrected; Q-455-16 lists `Guide:` | §6.3, §21 |
| R12-09 | T-11p's conditions stated as S2 intends them (start state `build accepted`, equal to "held at G-18"; Principal provenance; `[unknown-commit]`; no merge-content check, disclosed); negative cases in row 11g | §6.3, row 11g |
| R12-10 | header now follows protocol Rev 9; §14, §16, §18 and the traceability updated; the PBDIGIT-456 revision corrected | header, §14, §16, §18, traceability |
| **R12-03 / D-623 (1)** | in flight = a cited row authorised it and no later recorded effect ended it; the status line is evidence only, never rewritten; PBDIGIT-456 is in flight (named example; fixture (i)); cited rows are named by PDGE and checked to resolve | §6.6, row 11d (i), AC-27, PF-41 |
| **R12-02 / D-623 (2)** | needs attention section in both views; standing `[baseline-unmapped-story]` warning; never counted as done; Principal-stated stage only with cited evidence, labelled; never inferred (the old "qualifier taken from the stated stage" row removed) | §6.6, row 11d (j), AC-27, PF-41 |
| **Q7a / D-623 (3)** | PD-Reviewer judges every slice's guide at every review depth; the Principal decides acceptance | §6.3, AC-30 |
| **R12-15 / D-623 (4)** | the act records the source commit and SHA-256; checked every run; mismatch → `[baseline-mismatch]`, treated as no baseline (fail closed) | §6.6, row 11d (k), AC-27, PF-42 |

**Effect on PBDIGIT-456:** its plan does not change. PBDIGIT-456 appears here only as the in-flight example and as the shape of fixture (i); its own plan (Rev 1.5) carries no baseline logic.

## 25 · Revision 4.5 (RV-20261214-13; D-632 (2), (3); D-633)

| Finding | Disposition | Where |
|---|---|---|
| R13-02 / D-632 (2) | the source commit is the commit the draft was taken from; the run checks that it exists and that the **filed** file hashes to the recorded SHA-256; the file is not required at the source commit. Fixture (k′) runs the real order (act, then file), with a negative; PF-43 is Rev 4.4's wording | §6.6, row 11d (k′), AC-27, PF-43 |
| R13-08 / D-632 (3) | before the act, the views count a `DONE (<qualifier>)` as not done and list it under needs attention (`qualified-done`); the classifier is unchanged (E-10). Lands in 455-5; fixture (l); PF-44 | §6.6, row 11d (l), AC-27, PF-44 |
| R13-06 | **confirmed: the intended trigger is S2's**, "no merge satisfying 1–4", including before any merge. Protocol Rev 11 adopts it and shows it as "awaiting merge", a standing state. No change to the trigger; the consequence is stated in §6.5 | §6.5 |
| R13-07 | AC range (AC-11 … AC-30); the PBDIGIT-456 plan reference (Rev 1.8 `de007d78a`); the notes that protocol Rev 10 was still pending, and the old routing wording for RV-20261214-07, removed; §18 no longer asks for ruled questions; decisions add D-621, D-623, D-624 (4), D-632, D-633; the two protocol lines merged into one; protocol Rev 11 cited | header, §14, §16, §18 |
| D-633 | 455-1's build readiness: what it needs and what it does not | §13.0 |

*Re-checked against protocol Rev 11 (`7eb506faf`): §3.4e (R13-02 wording, D-632 (3)) and G-18 ("awaiting merge") match §6.5 and §6.6. Planning only: no script, hook, CI or workflow change.*

## 26 · Revision 4.6 (RV-20261214-14; D-636 (3))

| Finding | Disposition | Where |
|---|---|---|
| R14-08 (a) | explicit risk acceptance added to item 1 | §13.0 |
| R14-08 (b) | guide 01 (`01_development_status_automation.md`, updated) added beside guide 04 | §13.0 |
| R14-08 (c) / D-636 (3) | the order is stated: PBDIGIT-456 built and accepted first, then 455-1; the base must contain 456's C2, with the reason (a build worktree on an older base would collect old-path lines and need T12); "independent" and "does not need 456's acceptance" withdrawn | §13.0, header, §16, §18 |
| R14-07 | "awaiting merge" ends with a T-11 merge satisfying the contract; T-11p only for the cases the contract cannot resolve (listed). PDGE corrects S1 the same way in protocol Rev 12 | §6.5 |
| R14-05 (b) | the Rev 9 wordings (§14, §16), Q-455-16 (Rev 11), protocol Rev 10 `fce976f9c` added, the "Reviews:" lines merged into one | §14, §16, §17, §18 |

*Planning only: no script, hook, CI or workflow change. **Corrected in Rev 4.7 (R15-03 (b)):** protocol Rev 12 (`e1c385d91`, sha256 `989abd5d…`) is an ancestor of this plan's Rev 4.6 commit, so it already existed; Rev 4.6 should have cited it. Re-checked: Rev 12 changes only G-18, and §6.5 matches it (one wording difference, no substance: S2 names the undetectable forms; Rev 12 says "a merge the contract cannot see").*

## 27 · Revision 4.7 (RV-20261214-15; D-640 (4) (b))

| Finding | Disposition | Where |
|---|---|---|
| R15-03 (b) | §18 item 1 names Rev 4.7 and RV-16; §26's statement that protocol Rev 12 was not issued is corrected (it predates Rev 4.6), with the re-check result; Rev 12 cited in traceability | §18, §26 |
| D-640 (4) (b) (RV-15 O-4) | §13.0 item 4: 455-1's Build Authorisation waits for the Principal's acceptance of PBDIGIT-456, not only its build | §13.0, header |

*Planning only: no script, hook, CI or workflow change.*

## 28 · Revision 4.8 (RV-20261214-16; D-643 (2))

| Finding | Disposition | Where |
|---|---|---|
| R16-03 (S2) | the header follows protocol **Rev 13** (`3c1d537d3`; it predates Rev 4.7's commit); the routing line names PDGE's verification under D-643 (2) instead of "Rev 4.5"; §14 and §16 name Rev 13 as the model; §18 names Rev 13 as current; the PBDIGIT-456 reference is plan Rev 2.1 (`f9fead4c6`). The new check's stale-line assertions are scoped to the whole file, as R16-03 suggested | header, §14, §16, §18 |

*Re-checked against protocol Rev 13: it marks only Rev 5's G-18 sentence as narrowed; §6.5 is unaffected. Planning only: no script, hook, CI or workflow change.*

## 29 · Build progress, slice 455-1 (D-650, D-651; progress lines only, as D-645 (2))

- **Authorised** by D-650 (4): plan Rev 4.8 approved for 455-1 with the §15 risks accepted (D-650 (1)); the two shared scripts approved (D-650 (2)); Q-455-17 ruled **wide** (D-650 (3)). **D-651 (2)** corrects §13.0 item 5 and D-650 (4): the tests are AC-1 and the AC-9 wrapper tests, row 12 and row 12b with §13.4; **rows 1 and 9 stay with 455-2**.
- **Built** on `platform/pbdigit455-1`, base **`f2a1bb7c0`** (the branch head at start; contains C2 `a7e806b40` and the merge `faf2b9443`). The commits, in order:
  - `78252ab88`: the isolation fitness test. The base passes as a **control**, and 11 planted faults (PF-16, PF-23 … PF-28, PF-34 … PF-37, PF-24) are each caught, by the layer §13.4 (5) names;
  - `73d1ff8d9`: **RED**, the parser and wrapper tests against a stub. 9 tests fail on behaviour; 5 pass as controls;
  - `56d9c0e11`: **GREEN**, 21/21;
  - `ad1cafd42`: guides 04 (new) and 01.

  The slice changes **exactly the six allowlisted files**.
- **Verified:**
  - `tests/Unit/Tooling/`: 70/70.
  - The Architecture suite compared by test name, base against head: **no difference except the 7 new passing tests** (the 72 errors are pre-existing, identical by name).
  - Runtime run with `.claude/scripts/` moved aside and no `.env`: `php artisan list` exits 0. GreenfieldCore gives the same outcome for each of its 417 tests in both runs: 284 passing, 132 errors and 1 failure, all pre-existing. So only the 284 passing tests exercise the product (corrected by D-656 (2), RV-20261214-18 F-02). In the Architecture suite only the AC-19/AC-19b tests fail, by design (§13.4 (6), F-13 (1)).
  - Real backlog: the classification and status line are **identical for all 309 stories**. The diagnostics name exactly PBDIGIT-355 and PBDIGIT-69 (`[duplicate-id]`) and PBDIGIT-31 and PBDIGIT-63 (`[unreadable-status]`).
- **Evidence:** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-1-build-evidence/`.
- **Not done here, disclosed:**
  - `developer_guide/project_status/00_index.md` (§13 "gains one row per slice guide") is **not in the six-file allowlist**, so guide 04 has no index row yet;
  - `php scripts/doc-placement.php --scope=product-specific --domain=publicdigit` returns `docs/publicdigit` (scope only; no rule for developer guides). The guide paths stay as D-650 (4) fixes them.
- **Dated lines refreshed here, as PDGE asked:** the header's and §16's "PBDIGIT-456 (plan Rev 2.1, `f9fead4c6`)" now reads: PBDIGIT-456 is **accepted** (D-649 (3)), C2 `a7e806b40`, merged locally with its build branch (`faf2b9443`, D-651 (1)); the branch is kept (D-652).
- **Next:** the independent build review (R2 → full), then the Principal's acceptance (`Guide:` `developer_guide/project_status/04_records_parser_and_isolation.md`). Then, by D-633, the main-merge questions; by D-652, the local merge into `election-flow-updated` after acceptance and the Principal's go, keeping the branch.

## 30 · Build progress, slice 455-1: RV-20261214-18 findings (D-656; progress lines only)

- **Review:** RV-20261214-18 (`ec35c0727`), ACCEPT WITH FINDINGS. The Principal ruled D-656.
- **Index row:** D-653 (2), commit `c43855783`.
- **F-01 (D-656 (1)), fixed test-first** on `platform/pbdigit455-1`, within D-650 (4)'s allowlist:
  - `4d3411eb7` **RED**: 13 process cases and one shell case fail on behaviour (`shell_exec`, `exec`, `system`, `passthru`, `proc_open`, `popen`, backticks, joined literals, `git show`, a `$git(...)` wrapper, `git grep`, `git log -p`, a plain `git diff`); the 7 git path-name queries pass as controls.
  - `7dd25bcd6` **GREEN**: 42/42 with the parser test.
  - **Planted faults** in the real tooling files, run **in a scratch worktree** (not the build worktree; F-04 not repeated): an unplanted control passes, and each of 8 plants is caught.
  - **Regression:** `tests/Unit/Tooling/` 70/70. The Architecture suite by name against `56d9c0e11` differs only in the 21 new passing tests.
- **F-02, F-03, F-05** are corrected in guide 04 and guide 01 (`dcbf00e27`), and F-02 also in §29 above.
- **F-06:** `[status-sync-failed]` is registered in §9's code table.
- **F-04** is accepted as a recorded deviation (D-656 (2)).
- **D-656 (3):**
  - R-1 is accepted as a residual;
  - F-07 → PBDIGIT-464, not fixed here;
  - R-2 stays PENDING for governance.
- **Evidence:** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit455-1-build-evidence/rv18-fixes/`.
- **Next:** PDGE verifies; then the Principal's acceptance and, by D-652, the local merge into `election-flow-updated` (the branch is kept).
