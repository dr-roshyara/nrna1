# PBDIGIT-455: the automatic delivery-records process — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, Rev 1.0, 2026-12-14. **Planning only (D-598 (2)).**
  - **No code, no hook, no CI change.**
  - **Overall tier R3.** Under D-585 that means a full independent review of this plan, the Principal's approval and explicit risk acceptance, then a Build Authorisation (D-579) **per slice**.
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-455 (`docs/publicdigit/backlog/PBDIGIT-455-roadmap-staleness-warning.md`), with its **ten acceptance criteria (AC-1 … AC-10)**.
- **Base commit:** `17759f82a` (`election-flow-updated`).
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

---

## 1 · Objective

Delivery records must stay true without anyone editing stories by hand (D-598 (4)):

| Record | What keeps it true |
|---|---|
| Story status lines | follow recorded decision effects |
| The ordered path and `TODO.md` | regenerated from the stories |
| Every inconsistency | produces a visible warning, at session end, at commit, and in CI |

**Scripts apply only recorded effects. They never infer authorisation (AC-10).**

**D-593 start rule:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work. It keeps the progress records of all three steps true |
| Q2 · Authorising decision | D-598 (planning) |
| Q3 · Dependency it satisfies | trustworthy status for the ordered path and `TODO.md` |
| Q4 · Evidence of completion | AC-1 … AC-10 as tests (RED first); the review by tier; the Principal's acceptance |

## 2 · Baseline (verified 2026-12-14 at `17759f82a`)

| Fact | Evidence |
|---|---|
| One shared classifier `publicdigit_backlog_items()` reads a status only from a line starting with `**Status` / `| **Status`, or an inline `· **Status:**`. It classifies into open / done / other | `.claude/scripts/lib/publicdigit-backlog.php:15-38` |
| The 301 stories, by first status form: table cell 168 · canonical `**Status:** UPPER` 78 · other bold line 52 · inline 1 · **none 2** (PBDIGIT-31, PBDIGIT-63) | survey of `docs/publicdigit/backlog/` |
| The classifier's current result: open 225 · done 74 · other 2 | same classifier, run read-only |
| **Only 2 of 301 stories carry a `Q1` (journey step) field.** Under §8 of the proposal, older stories are not migrated in bulk | survey |
| `TODO.md` is generated from the **roadmap** and the backlog (Stop hook). It never checks freshness | `.claude/scripts/publicdigit-todo-sync.php:9-14`; `.claude/settings.json:115` |
| `development-status-sync` rewrites only `<!-- AUTO-STATUS:BEGIN/END -->`. **Its hook wrapper swallows every failure** (`2>/dev/null \|\| true`), contrary to D-303 (1) | `.claude/scripts/development-status-sync.sh:7`; `DEVELOPMENT-STATUS.md:47-60` |
| The ordered path (`DEVELOPMENT-STATUS.md:205 ff.`) is **hand-written** by PDGE and has **no generated markers**. Several of its rows are **not stories** (e.g. 1.1, a re-review; 1.2, rulings) | file |
| The register holds **no `Effect: PBDIGIT-n → …` line yet**. The one `**Effect:**` (line 2532) is free text naming no story | grep |
| Git hooks are owned by husky (`core.hooksPath = .husky/_`). The `pre-commit` (lint-staged) and `post-commit` (observations) hooks are advisory | `.husky/` |
| Existing tests are hermetic: a temporary git repository per test; 15 + 10 tests | `tests/Unit/Tooling/PublicDigitTodoSyncTest.php`, `DevelopmentStatusSyncTest.php` |

## 3 · Dependency on the canonical story format (RV-20261214-04)

**The canonical story format is proposed, not in force.** It is §4 of the Stage 3c Revision 2 proposal (`a327c3092`); the review RV-20261214-04 is running on it. This plan depends on that outcome **field by field**, and is sliced so that the independent part can proceed first.

| Plan element | Needs from the format | Dependency |
|---|---|---|
| AC-1: reading the **status line** (canonical and legacy) | none: the legacy forms exist regardless, and the canonical `**Status:** STATUS · detail` already parses (the proposal's E-1) | **independent** |
| AC-2 / AC-3: the **status vocabulary** an effect may set | §4.2: PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED | **partial.** D-598's own example (`AUTHORISED`) is in §4.2. See Q-455-3 |
| AC-6 / AC-7: freshness and journey coverage need each story's **journey step** | §4.1 field `Q1 · Minimum-capability step` | **dependent.** Only 2 stories have it, so AC-7 is inert for the other 299 until they are migrated (Q-455-7) |
| AC-4 / AC-5: generating the path and next to-dos needs a **path position, blockers and next actor** per story | D-598 (1) names these fields, but **§4.1 defines no "path position" and no "next actor"** (only Q1 … Q4 and Dependencies) | **blocked:** the format must define them (Q-455-4) |
| Who writes the status line | §5 of the proposal: "PDGE **maintains** the story status line". D-598 (4): stories are **not** updated by hand; scripts apply effects | **conflict to reconcile** when the proposal is issued: PDGE writes effect lines, the script writes status lines (Q-455-1) |
| Diagnostics for missing **mandatory fields** (§7.2 of the proposal; not in the backlog's ten criteria) | §4.1 mandatory field list | dependent; **not planned** unless the Principal adds it as a criterion |

**Consequence:** slices 455-1 and 455-2 can be authorised now. 455-3 and 455-4 wait for the RV-20261214-04 outcome and the Principal's issue of the format. 455-5 (triggers) can follow 455-2.

## 4 · Design (the implementer's proposal; nothing here is a business rule)

1. **One library, extended, never copied (ES-005.4).**
   - The parser stays `lib/publicdigit-backlog.php`.
   - A new script, `.claude/scripts/publicdigit-records-sync.php`, has two modes:
     - `--apply`: write effects and regenerate;
     - `--check`: report only, exit 1 when stale.

     The modes mirror the existing sync scripts.
2. **Effect grammar.** The effect sits **inside** the decision's register row. One per line or separated by `;`:
   ```
   Effect: PBDIGIT-<n> → <STATUS> (<detail>)
   ```
   - It is matched exactly.
   - A cell containing `Effect:` and a `PBDIGIT-` id but **not** the grammar → a warning ("malformed effect in D-nnn").
   - Free-text `Effect:` naming no story (legacy line 2532) → ignored.
   - The ASCII arrow `->` is accepted as well as `→`.
3. **Application (AC-2).**
   - Only the story's **status line** is replaced, by `**Status:** <STATUS> · <detail> (D-nnn)`.
   - If the story has no status line, the line is inserted under the title. This is the one structural edit; reviewers should note it.
   - Every other byte is unchanged: proved by a diff test.
   - Effects are applied in ascending D-number, so the latest decision wins.
   - Idempotent: a second run changes nothing.
   - Writes are atomic (temp file + rename), because several sessions share one working tree.
4. **No judgement (AC-10).** The script never creates a decision, never derives a status from anything but an effect line, never edits a story's other text, and never stages or commits. Committing what it wrote is a human or role act (Q-455-1).
5. **Warnings (AC-9).** One format, `PBDIGIT-455 WARNING [<code>] <file or D-nnn>: <message> — <what to do>`, on stderr. Hooks exit 1 (non-blocking, visible). Exit 2, which would block, is never used. The existing swallowing wrapper is corrected.
6. **Freshness (AC-6).** Last commit time of the roadmap compared with the last commit that added a `D-nnn` row, and with the newest journey-tagged story. Deterministic, from git; no wall clock in any generated file.
7. **Generation (AC-4 / AC-5).**
   - New markers `<!-- AUTO-PATH:BEGIN/END -->` in DEVELOPMENT-STATUS. Text outside them is never touched.
   - `TODO.md` is regenerated per journey step, showing the next actionable rows and their next actor.
   - **Subject to Q-455-4 / Q-455-5.**

## 5 · Slices, files, tiers and review depth

**Classifier run:** `npm run engineering-path:classify -- <paths>`, on 2026-12-14.

| Slice | Criteria | Files (allowlist) | Tier → review (D-585) | Depends on |
|---|---|---|---|---|
| **455-1** parse and diagnose | AC-1; AC-9 (the swallowing wrapper) | `.claude/scripts/lib/publicdigit-backlog.php` · `.claude/scripts/development-status-sync.sh` · new `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` · test additions in `DevelopmentStatusSyncTest.php` | **R1 → light independent review** (scripts R1, tests R0) | nothing |
| **455-2** effects and consistency | AC-2, AC-3, AC-10 | new `.claude/scripts/publicdigit-records-sync.php` · new `tests/Unit/Tooling/PublicDigitRecordsSyncTest.php` | **R1 → light** | 455-1; Q-455-3 |
| **455-3** freshness and journey coverage | AC-6, AC-7 | `publicdigit-records-sync.php` · its test | **R1 → light** | 455-2; the format's `Q1` (RV-20261214-04 outcome) |
| **455-4** generation | AC-4, AC-5 | `publicdigit-records-sync.php` · `publicdigit-todo-sync.php` · `DEVELOPMENT-STATUS.md` (markers only) · their tests | **R1 → light** (status doc R0) | 455-3; Q-455-4, Q-455-5 |
| **455-5** triggers and CI | AC-8, AC-9 | `.claude/settings.json` (Stop hook, **R2**) · `.husky/pre-commit` (**R3**) · new `.github/workflows/publicdigit-records-check.yml` (**R3**) · a wrapper `.claude/scripts/publicdigit-records-sync.sh` (R1) · tests | **R3 → full review + Principal approval of the slice plan + explicit risk acceptance** | 455-2; Q-455-1, Q-455-2, Q-455-6 |

**Overall: R3.** Each slice still gets its own Build Authorisation naming the plan revision, its base commit and the allowlist above. **Developer guide:** `developer_guide/` path resolved with `php scripts/doc-placement.php` at build time, one file per slice (Definition of Done).

## 6 · Test-first plan (RED → GREEN), per criterion

All tests are hermetic: a temporary git repository with fixture stories, register and roadmap, as in today's tooling tests. **A RED must fail on the assertion named, not on a missing file or class.** Where a script does not yet exist, the first RED is taken after a stub that exits 0 and writes nothing, so the failure is behavioural.

| AC | RED test(s) (fail on base) | GREEN when |
|---|---|---|
| **AC-1** | fixtures for each form found in §2: canonical line; bold non-upper (`**Status:** proposed …`); bulleted `- **Status:**`; table cell `\| **Status** \| … \|`; inline; lower-case words. **Today the bulleted and lower-case forms classify `other`** (E-1 in the proposal). A story with no status → a named diagnostic `[unreadable-status] <file>`, and it still appears in the output | every form classified; the 2 unreadable stories named, never dropped |
| **AC-2** | a register row with `Effect: PBDIGIT-9 → AUTHORISED (design)` leaves the fixture story unchanged | the status line becomes `**Status:** AUTHORISED · design (D-nnn)`; `diff` shows exactly one changed line; a second run gives no diff; an effect naming PBDIGIT-404 (absent) → `[unknown-story]` |
| **AC-3** | a story's status line says `PROPOSED` while its latest effect (D-12) says `AUTHORISED` → no warning today | `[status-disagrees] PBDIGIT-9: line PROPOSED, D-12 says AUTHORISED` (names both); `--check` exits 1 |
| **AC-4** | markers present with stale content → unchanged. Bytes outside the markers hashed before and after; **regression:** `development-status-sync` byte-identical outside `AUTO-STATUS` | the block regenerated from story fields; outside hash identical |
| **AC-5** | `TODO.md` has no per-journey-step section | per step, the next actionable rows with their next actor |
| **AC-6** | roadmap committed before a newer `D-nnn` commit → no warning | `[roadmap-stale]`; a roadmap committed after both → no warning (control) |
| **AC-7** | a story with `Q1 · … Newsletter` cited by no roadmap row → no warning | `[journey-uncovered] PBDIGIT-n`; a `none: supporting work` story → no warning (noise control) |
| **AC-8** | the Stop hook / pre-commit / workflow do not call the records script (file assertions) | each calls it; the workflow runs `--check` |
| **AC-9** | the `development-status-sync.sh` wrapper with the status file deleted exits 0 and prints nothing | exit 1 and `development-status-sync FAILED (exit 2)` on stderr; the script's reason visible (mirrors the existing todo-sync test) |
| **AC-10** | a register row with no effect but the words "authorised"/"GO", and a story whose text says "accepted" → **today nothing happens; must stay so** (a control that must still pass after GREEN) | no status changed, no decision created, nothing staged (`git diff --cached` empty) |

**Planted faults** (scratch copies, in the evidence):

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | the parser drops unreadable stories | AC-1 |
| PF-2 | application rewrites the whole story | AC-2 byte test |
| PF-3 | effects applied in file order, not D-order | AC-3 |
| PF-4 | the generator writes outside the markers | AC-4 hash test |
| PF-5 | a wrapper ends in `\|\| true` | AC-9 |
| PF-6 | the script infers a status from the words "GO" or "authorised" | AC-10 |
| PF-7 | the script runs `git add` | AC-10 |

**Regression per slice:**
- `tests/Unit/Tooling/` in full;
- the Architecture suite by name against baseline, in a worktree, never the main tree;
- `php -l` on every changed script;
- **an `--apply` dry run on a copy of the real repository**, reporting how many stories and which warnings result. The Principal sees the effect before any real run.

## 7 · Risks

| Risk | Mitigation |
|---|---|
| **The script writes into shared files from a Stop hook in every session**, and another session's commit sweeps those writes in (the D-586 slip of `7de483131` shows the hazard) | the script never stages; the pre-commit check warns when generated changes are pending; Q-455-1 assigns who commits them |
| **Applying at commit** conflicts with D-586: a pre-commit write would enter someone else's commit, and a post-commit write leaves the tree dirty | Q-455-2: recommend **check-only at commit**, apply at session end and on PDGE's recording |
| Warning noise: AC-6 fires after almost every decision | a stable warning code, one line per finding, and a count summary. The Principal sees the dry-run volume before 455-5 |
| Generated path replaces PDGE's hand-written rows, including rows that are not stories | 455-4 is blocked until Q-455-5 is ruled |
| Story text corrupted by a regex | the byte-identity test (AC-2) and PF-2; atomic writes |
| CI made blocking without a decision | AC-9: reporting only unless the Principal rules otherwise (Q-455-6) |

## 8 · Questions (who answers)

| # | Question | Who | Recommendation |
|---|---|---|---|
| Q-455-1 | Who commits what the script writes (story status lines, path block, `TODO.md`)? | **the Principal** (D-586 owner) | PDGE, in the same records commit as the decision whose effect was applied; the script never stages |
| Q-455-2 | D-598 says "at every commit". May "at commit" be **check-and-warn only**, with application at session end and when PDGE records? | **the Principal** | yes: it avoids writing into another session's commit |
| Q-455-3 | May 455-2 use §4.2's six statuses as a provisional, one-constant vocabulary before RV-20261214-04 concludes? | **the Principal** | yes: D-598's own example uses one; the constant changes in one place if §4.2 changes |
| Q-455-4 | The format lacks **path position** and **next actor**, which D-598 (1) requires. Who adds them? | PDGE (proposal author), the Principal issues | add them to §4.1 in the next revision; 455-4 waits |
| Q-455-5 | Path rows that are not stories (reviews, rulings): should each become a story, or stay hand-written **outside** the generated block? | **the Principal** | keep them outside the markers; the generated block lists stories only |
| Q-455-6 | The CI check: report or block? | **the Principal** (AC-9) | report |
| Q-455-7 | 299 stories lack `Q1`, so AC-7 sees only migrated stories. Accept that, with a visible count of "journey step unknown" stories, or authorise a migration? | **the Principal** | accept, with the visible count; migrate journey stories only as their status changes (§8 of the proposal) |
| Q-455-8 | Acceptance-criteria owner: the ten criteria are PDGE's (D-598). Under D-581 (3) the design coverage is confirmed by PD-Architect; here the domain check is only the effect vocabulary ("on request") | **the Principal** / PDGE | treat the PD-Architect confirmation as not required except for the vocabulary |

## 9 · Next actions

1. PDGE records this plan and its questions.
2. **The Principal** answers Q-455-1 … Q-455-8 and commissions a **full independent review** of this plan (R3).
3. After the review, **the Principal** approves the plan with explicit risk acceptance, and issues a **Build Authorisation for slice 455-1** (and 455-2 when Q-455-3 is answered). Later slices each need their own.
4. When RV-20261214-04 concludes and the format is issued, this plan is revised for 455-3 / 455-4.

**Traceability:**
- **Decisions:** D-303 (1), D-423, D-577, D-579, D-581, D-585, D-586, D-593, D-598.
- **Story:** PBDIGIT-455.
- **Proposal:** Stage 3c Rev 2 (`a327c3092`), §3–§8; review RV-20261214-04.
- **Files:** `.claude/scripts/{publicdigit-todo-sync,development-status-sync}.{sh,php}`, `.claude/scripts/lib/publicdigit-backlog.php`, `.claude/settings.json:85-115`, `.husky/`.
