# EKS-104 Gate 2.0 — Acceptance review (decision proposal for the Principal)

- **Subject:** EKS-104, DB-safety hook stdin contract (EKS-103 Slice 0, authorised by Gate 1 PD-2).
- **Role:** independent acceptance reviewer. I am not the implementer, not a previous verifier of EKS-104, and **not the acceptance authority**. This report is a **proposal**; the Principal decides.
- **Date:** 2026-11-29 (report file stamped 20261130-0000 as commissioned). Repository HEAD at review: `0301be8b9` (another session's commit), branch `election-flow-updated`.
- **Labels:** [V] verified by me in this review · [V, Gate x] verified by the named independent verifier (I checked the record, not the behaviour, unless I say so) · [I] my inference · [H] hypothesis · [D] vendor/repository documentation only · [R] recommendation · [P] Principal decision. Implementer evidence is named as such and is never relabelled as verification.

---

## 1. Executive summary

1. **The authorised deliverable exists and works as authorised.** The hook reads the documented stdin JSON (`tool_input.command`), the original inert behaviour (reading an empty `$1` from the undocumented `$CLAUDE_TOOL_INPUT`) is gone, `db:seed` is in `permissions.deny` next to the four earlier artisan entries, the textual testing exemption is removed (PD-104-1/3), and every failure of the **decision script** blocks (PD-104-2, layer 1). This is supported by three successive independent verifications (Gate 1.7, Gate 1.9, G19-2 focused) and by my own checks: the hook code and tests at HEAD are byte-identical to the state Gate 1.9 verified (`git diff f1c496fc7 HEAD` empty for all hook paths) [V], the suite passes at HEAD (101 passed) [V], and the installed hook blocked one of my own read-only commands live [V].
2. **No open BLOCKER or MAJOR finding.** Gate 1.7's two MAJORs are closed (F-1, by implementation, independently verified at Gate 1.9) or documented as required (F-2(a)); F-2(b) is reserved to the Principal. Gate 1.9's only required correction (G19-2) is resolved and independently verified. What remains is 2 MINOR (G19-1, G19-3), 4 NIT (G19-4 … G19-7), 4 non-blocking observations (O-1 … O-4), and Principal-reserved policy questions.
3. **The deliverable is not a complete safety control, and acceptance must not imply it is.** Fail-closed holds only where the hook's own Python decision runs. Empty or partially-read input without a visible pattern fails open (Q-2; G19-1). Entry-script and runtime failures (missing/truncated entry script, lost `CLAUDE_PROJECT_DIR`, timeout) do not block (Gate 1.7 F-2). Text matching has documented coverage gaps (EKS-106). The hook trusts its process environment (BASH_ENV, PATH). The written testing instructions contradict both guard layers (EKS-107; CLAUDE.md line 432).
4. **Recommendation: RECOMMEND ACCEPT WITH EXPLICIT RESIDUAL RISKS.** No further implementation cycle is needed for the bounded deliverable. Acceptance should name the residual risks in §7 explicitly, and leave each policy residual to its own Principal decision.

## 2. Scope of Gate 2.0

**In scope:** whether EKS-104, as authorised by PD-2 and corrected under PD-104-1 … 6 and the Gate 1.8 and G19-2 commissions, is complete and evidenced enough to be accepted.

**Not in scope (and not done here):** re-implementing or re-verifying the hook end-to-end; deciding Q-2, `onFailure`, G19-1, G19-3 … G19-7, environment hardening, EKS-106 or EKS-107; expanding Slice 0; any change to the hook, tests, `settings.json`, CLAUDE.md or any record; EKS-100 … 103/105 or PublicDigit work; accepting EKS-104.

**Criteria basis:** the story's Scope (PD-2, items 1–7) and Acceptance section, PD-104-1 … 6, and the Gate 1.8 commission scope as recorded in the story and plan. I have not added criteria retrospectively; where I raise something beyond them, it is marked as a reviewer observation, not a criterion.

## 3. Evidence reviewed

### 3.1 Records (read in full or in the relevant sections)

| Record | What I used it for |
|---|---|
| `docs/knowledgeos/backlog/EKS-104-db-safety-hook-stdin-contract.md` (all gate sections) | Scope, Acceptance, PD-104 table, implementer reports, gate summaries |
| `docs/plans/20261129-1700-db-safety-hook-stdin-contract-plan.md` | DD-1 … DD-6, GD-1 … GD-7, Risks, Q-1/Q-2 |
| `docs/eks/architecture/brainstorming/20261129-1300-eks-operational-architecture-diagnosis.md` §1.7, RC-7, §10 Slice 0, §21, §22 C-1 | origin; the original "fail closed if unparsable" proposal |
| `docs/eks/architecture/brainstorming/20261129-1500-eks-103-independent-review.md` OD-1, OD-16, PD-2 recommendation | the authorised framing ("hook layer inert; permission layer partial") and the OD-16 design (fail closed only on a raw pattern) |
| `docs/knowledgeos/backlog/EKS-103-…functionability-diagnosis.md` Gate 1 table | PD-2: "Slice 0 authorised, bounded to the DB-safety hook" |
| Gate 1.5 report `20261129-1900-eks-104-independent-verification.md` | F-1 … F-12 (traceability only) |
| Gate 1.7 report `20261129-2100-…-gate-1-7-independent-verification.md` | F-1 … F-11; failure layers; §2 acceptance condition |
| Gate 1.9 report `20261129-2300-…-gate-1-9-independent-verification.md` | E-1 … E-26; G19-1 … G19-7; `onFailure` interaction |
| G19-2 focused report `20261129-2330-…-g19-2-focused-verification.md` | G19-2 resolution; O-1 … O-4 |
| `.claude/scripts/db-safety-check.sh`, `db_safety_check.py` (read in full) | substantiate contract, decision codes, no exemption, no execution |
| `.claude/settings.json` (read only; deny list and PreToolUse entries extracted) | deny list, configured command |
| `.claude/scripts/tests/test_db_safety_check.py` (run, not re-audited) | criterion "tests pass" |
| `developer_guide/ai_platform/07_…` (full), guide 03 lines 60–92, `.claude/scripts/README.md` line 20 | documentation accuracy |
| `EKS-106-…`, `EKS-107-…` (full); `.claude/CONTEXT.md` lines 33–52; `.claude/sessions/2026-11-29.md` (EKS-104 headings) | residual recording; status consistency |
| `CLAUDE.md` lines 402, 432 (grep only) | EKS-107 contradiction confirmed |

### 3.2 Hash checks [V]

| Report | Expected sha256 | Observed | Result |
|---|---|---|---|
| Gate 1.7 | `bf07a3386d872458101778b837b0b1ed8ed6b02d58b06cfda9cd0a5f48b4c57b` | same | match; single commit `4ad4ef73d` |
| Gate 1.9 | `e024cfa7d6d50a922d007f33490a69d239834bacc9d11104e0339844ea1909a1` | same | match; single commit `4284611c6` |
| G19-2 focused | `88950124cf089a15e680b48b9c8164256a80975ed9a54bc411edbdfcddc14a1d` | same | match; single commit `c418e24e0` |
| Gate 1.5 | (none given) | `43bf7b12994583336c38bb87ef89956f9c56184bbd63ee6c6688726ab868a35d` | recorded only |

None of the four reports has an uncommitted change [V].

Snapshot of the evidence base at HEAD `0301be8b9` (sha256 prefix, for reproducibility) [V]: `db-safety-check.sh` `e4648a8dff1997fc`; `db_safety_check.py` `e641bde6d4a23a98`; `test_db_safety_check.py` `55cdb08acbbfc8cb`; `settings.json` `fb556b272c29f38d`; guide 07 `9de63c7d09c5fc1d`; EKS-104 story `6edb0c8832bae099`; plan `2449066682ef34d1`; EKS-106 `2f218c90b42c6d47`; EKS-107 `dd8ee982330a714f`.

### 3.3 Commits and state [V]

- All ten commissioned commits exist with the stated roles (`git show --stat`): round 1 `973fda8e2` (RED) → `9530854c8` (GREEN, the only commit touching `settings.json`); Gate 1.6 `4f17bb935` → `d3219f77d` → `7f0025b91`; Gate 1.8 `3b5245b4d` → `44c5a4ba2` → `e5218ffc6` → `f1c496fc7`; G19-2 `6fed79159`.
- **The verified state is the current state:** `git diff f1c496fc7 HEAD` over `db-safety-check.sh`, `db_safety_check.py`, the test file, `settings.json` and the README is empty. Since `6fed79159`, the only EKS-104-path change is +15 lines appended to the story (`c418e24e0`, recording the G19-2 focused verification). No hook, test, guide, plan, EKS-106 or EKS-107 path has an uncommitted change.
- Last commit touching `settings.json` is `9530854c8` (round-1 GREEN). See reviewer observation RV-1 on a Gate 1.9 misstatement of this.

### 3.4 What I executed

- Read-only git (`show --stat`, `log`, `diff --stat`, `status`, `rev-parse`), `sha256sum`, `grep`, `sed`, a read-only Python extraction of `permissions.deny` and `hooks.PreToolUse` from `settings.json`.
- **One targeted test run**, reason: Acceptance criterion 1 is stated in the present tense ("the tests … pass"), and Gate 2.0 is decided at HEAD `0301be8b9`, not at Gate 1.9's `f1c496fc7`. Byte-identity already implies the result; the run confirms it directly. `python3 -m pytest .claude/scripts/tests/test_db_safety_check.py -q -p no:cacheprovider` with `PYTHONDONTWRITEBYTECODE=1`, `TMPDIR=/tmp/eks104-g20` → **101 passed** (Python 3.13.2, non-root) [V].
- **Incidental live observation [V]:** one of my read-only `grep` commands contained a protected name as a search string and was refused by the installed hook ("PreToolUse:Bash hook error: [bash "$CLAUDE_PROJECT_DIR"/.claude/scripts/db-safety-check.sh]: BLOCKED … Pattern: migrate:refresh"). This confirms the installed hook is the stdin-reading version with the Gate 1.6 message, and illustrates the accepted over-blocking. I reran the grep without the pattern.

## 4. Acceptance criteria

Evidence label column: what the strongest evidence is. "In scope" = within EKS-104 as authorised.

| # | Criterion (source) | Evidence | Label | Status | Rationale | In scope |
|---|---|---|---|---|---|---|
| A-1 | Read the hook JSON from stdin; extract `tool_input.command` (PD-2 scope 1) | `db_safety_check.py:72-83,128-130`; settings command has no argument; Gate 1.5 V-1, Gate 1.9 E-1, E-20; live blocks at Gates 1.5, 1.7, 1.9 and in this review | [V] me (code, live), [V, Gate 1.9] | **SATISFIED** | Contract implemented and observed live | yes |
| A-2 | Original inert behaviour corrected (RC-7, OD-1) | `$CLAUDE_TOOL_INPUT` removed from the db-safety entry (`9530854c8`); legacy env carrying a protected command with safe stdin → exit 0 (env ignored) | [V, Gate 1.9 E-20]; [V] me (settings) | **SATISFIED** | The hook no longer depends on the undocumented variable | yes |
| A-3 | Missing, malformed, empty or unexpected input handled safely and visibly (PD-2 scope 2) | Malformed/non-documented input with a pattern → block; raised read errors → block (Gate 1.9 E-3 … E-6); empty stdin, truncated-before-pattern and the split non-blocking read → exit 1 warning, **fail-open** (E-7, E-10 … E-13); warning text is user-visible (exit-1 stderr is user-only [D]) | [V, Gate 1.9] | **PARTIALLY SATISFIED** | "Visibly" holds. "Safely" holds for pattern-bearing input and raised errors. For pattern-free empty/partial input the hook allows the tool call; the actual command then runs unchecked by the hook. This follows the authorised OD-16 design (fail closed only on a raw pattern) and is explicitly reserved as Q-2; it is not an implementation defect, but it is a real residual (§7 R-1) | yes (policy reserved) |
| A-4 | No undocumented environment variables (PD-2 scope 3) | `db-safety-check.sh` reads none; `CLAUDE_PROJECT_DIR` (documented) only in the configured command | [V] me (code); [V, Gate 1.9 E-20] | **SATISFIED** | — (other hooks still pass `$CLAUDE_TOOL_INPUT`; out of scope by the Non-goals; RV-4) | yes |
| A-5 | Keep the deny list; add `Bash(php artisan db:seed*)` (PD-2 scope 4; Acceptance bullet 2) | `permissions.deny` holds `migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*`, `db:seed*` | [V] me | **SATISFIED** (presence). Claude Code's deny **matching** is not tested [D] | Presence verified; layer behaviour documented only | yes |
| A-6 | Review prefix, wrapper and compound forms; test them (PD-2 scope 5) | 23 protected/wrapped/abbreviated forms + PowerShell → 2; compounds split on `; && \|\| \| & newline`; gaps pinned and recorded (EKS-106) | [V, Gate 1.9 E-15, E-17] | **SATISFIED** | Reviewed, tested, and limits documented rather than chased (PD-104-5) | yes |
| A-7 | Tests first, against the real hook interface; synthetic inputs only; nothing destructive executed (PD-2 scope 6) | RED precedes GREEN in all three rounds; RED/GREEN reproduced independently at Gates 1.5, 1.7, 1.9; 73 of 101 tests run the configured command, 16 use script copies (justified: the configured command cannot be broken safely); decider contains no subprocess/exec | [V, Gates 1.5/1.7/1.9]; [V] me (code reading) | **SATISFIED** | Copy-based failure tests and `bash -c` vs `sh -c` (F-9; Gate 1.9 probed both shells and they agree) are documented limitations | yes |
| A-8 | Developer guide and administrator note (PD-2 scope 7) | guide 07 (full), README line 20, guide 03 note | [V] me (read); [V, Gate 1.9 §9] | **SATISFIED** | Substantively accurate; stale NITs remain (G19-4, G19-5, O-2) | yes |
| A-9 | The tests pass; they run through the configured hook command (Acceptance 1) | 101 passed at HEAD | [V] me; [V, Gate 1.9 §6] | **SATISFIED** | With the documented composition 6 + 71 + 2 + 1 + 16 + 5 | yes |
| A-10 | Report states demonstrated coverage, limitations, false-positive and false-negative risks (Acceptance 3) | guide 07 "Pitfalls", failure layers, Testing; story Gate 1.6/1.8 test limitations | [V] me (read); [V, Gate 1.9 §9] | **SATISFIED** | Over-blocking, coverage gaps, fail-open cases, environment trust and regex cost are stated | yes |
| A-11 | The Principal accepts; engineering does not accept its own work (Acceptance 4) | All records say "not accepted" | [V] me (read) | **NOT YET** — this is the Gate 2.0 decision | — | yes |
| A-12 | PD-104-1: remove the textual testing exemption; do not patch leaks | No allow branch in `find_violation`/`protected_pattern`; 21 leak forms → 2 | [V] me (code); [V, Gates 1.7, 1.9 E-14, E-22] | **SATISFIED** | — | yes |
| A-13 | PD-104-2: fail closed when the protection logic is missing or unusable | **Layer 1 (decision script):** python3 absent, script missing/unreadable/crashing/syntax error, invalid codes, signal, raised stdin read errors → 2. **Layers 2–3 (entry script, `CLAUDE_PROJECT_DIR`, timeout):** non-blocking | [V, Gate 1.7 E-5/§8; Gate 1.9 E-3 … E-6, E-21]; layers 2–3 exit codes [V, Gate 1.7], semantics [D] | **PARTIALLY SATISFIED** | Everything the hook's own code can control fails closed. Layers 2–3 cannot be closed by the hook; closing them needs `onFailure` in `settings.json` (F-2(b), reserved). Gate 1.7 §2 conditioned acceptance on "closed **or the Principal explicitly accepts them as residual risk**" — so acceptance must name this residual (§7 R-2) | yes; closure reserved |
| A-14 | PD-104-3: do not infer test-database safety from text | As A-12; message no longer recommends a testing flag | [V] me (code); [V, Gate 1.9] | **SATISFIED** | — | yes |
| A-15 | PD-104-4: bounded documentation correction | Gate 1.6 and 1.8 doc commits; Gate 1.7 F-4/F-5 corrected | [V, Gate 1.9 §9] | **SATISFIED** (with NIT residuals G19-4, G19-5, O-2, RV-2) | Remaining staleness does not misstate behaviour materially | yes |
| A-16 | PD-104-5: coverage gaps to EKS-106; EKS-104 does not expand | EKS-106 G-1 … G-12, "OPEN · NOT AUTHORISED"; gaps still exit 0 | [V] me (read); [V, Gate 1.9 E-17] | **SATISFIED** | — | yes |
| A-17 | PD-104-6: testing workflow stays unresolved; no new mechanism | EKS-107 open; no mechanism in code | [V] me (read, code) | **SATISFIED** | Contradiction in CLAUDE.md line 432 confirmed [V], recorded in EKS-107 | yes |
| A-18 | Gate 1.8 commission: close F-1, F-2(a), F-3, F-4, F-5, F-6; exclude `onFailure`, Q-2, EKS-106/107 implementation, hardening; `settings.json` unchanged | F-1 closed for raised read errors; F-2(a), F-3 … F-6 done; exclusions respected | [V, Gate 1.9 §§1, 7, 9, 11]; [V] me (settings untouched since `9530854c8`) | **SATISFIED** (F-1 with the G19-1 non-raised residual) | — | yes |
| A-19 | G19-2 correction (Gate 1.9 required) | `6fed79159`, one-line relabel | [V, G19-2 focused] | **SATISFIED** | §6 | yes |

**Summary:** 16 SATISFIED (including A-19, the verified G19-2 correction), 2 PARTIALLY SATISFIED (A-3, A-13 — both due to Principal-reserved policy residuals, not implementation defects), 0 NOT SATISFIED, 0 NOT VERIFIED, 1 pending (A-11, the acceptance decision itself).

## 5. Gate 1.9 findings disposition

| ID | Sev | Status at Gate 2.0 | Acceptance-relevant? | Disposition proposed |
|---|---|---|---|---|
| G19-1 | MINOR | **Unresolved.** Split payload on a non-blocking stdin → partial read → exit 1 for a protected command [V induced, Gate 1.9 E-7]; realism [H] low | **Yes, as a named residual** (part of A-3/Q-2) — not invalidating | Accept as residual; closed by a Q-2 "block" decision or `onFailure: block`, or by a bounded read-loop change (separate commission) |
| G19-2 | MINOR | **Resolved** [V, G19-2 focused] | — | Closed |
| G19-3 | MINOR | **Unresolved.** No committed test pins an exception raised by `read()` itself; behaviour independently verified by probe only (Gate 1.9 E-4, E-5) | Evidentiary/regression residual; behaviour is verified | Accept as residual; recommend test addition in a separate slice |
| G19-4 | NIT | **Unresolved** (guide 03: "97 tests … 15 copies"; old message text in diagram) — re-confirmed [V] me (guide 03 lines 62, 90) | Documentation residual | Doc cleanup slice |
| G19-5 | NIT | **Unresolved** (guide 07 line 3 "after the Gate 1.6 corrective round"; lines 80–81 "support … must be checked first", omits the Q-2 interaction) — re-confirmed [V] me | Documentation residual; the omitted interaction matters for the Principal and is recorded in Gate 1.9 §10 and §7 below | Doc cleanup slice |
| G19-6 | NIT | **Unresolved** (addendum labels implementer evidence [V]) | Evidentiary residual; the report title already says "implementer's evidence" | Doc cleanup slice; do not rewrite history — annotate |
| G19-7 | NIT | **Unresolved** (read-error message does not name the input as a cause) | Operator-message residual | Optional |

No unresolved finding is reclassified as resolved here.

**Earlier findings still open (trace only):** Gate 1.7 F-2(b) (`onFailure`, reserved), F-7 (environment trust, documented not hardened), F-8 (label pattern; recurred as G19-6/O-3), F-9 (`bash -c`; documented, Gate 1.9 probed `sh -c` too), F-10 (duplicate JSON keys; optional, not reachable through Claude Code's serialisation [I]), F-11 (some pinning tests; partly superseded by G19-3). Gate 1.5 F-10 (regex cost, ~125 KB → 10–15 s; timeout non-blocking) is documented in guide 07, not changed.

## 6. G19-2 verification assessment

- **Adequacy:** the focused verification is sound for its declared scope — provenance of one guide-07 row. It checked parentage, diff size, each attribution against its source record, historical integrity (append-only, report hashes), and scope. I re-checked the report hashes, the commit stat and the current row text; they agree [V].
- **Limit (stated by the verifier):** it is not a technical re-verification. The technical claim behind the corrected row ("a stdin read error blocks") rests on Gate 1.9 [V, Gate 1.9], with the G19-1 and G19-3 qualifications.
- **Observations:**

| ID | Content | Acceptance relevance |
|---|---|---|
| O-1 | Row says "blocks" without the "raised read errors" qualification (G19-1, G19-3) | Documentation precision residual; the residual itself is captured as R-1 |
| O-2 | Guide 07 lines 9 and 171 still say Gate 1.9 pending — re-confirmed [V] me | Documentation residual (with G19-5) |
| O-3 | "[V, implementer]" label in the story | Evidentiary residual (with G19-6) |
| O-4 | Baseline count of the working tree not reconstructable | None (consistent, not contradicted) |

**Conclusion:** G19-2 is resolved; O-1 … O-4 are documentation/evidentiary residuals and do not affect the bounded deliverable.

### Reviewer observations (mine; not criteria, not findings against the implementation)

| ID | Observation | Relevance |
|---|---|---|
| RV-1 | Gate 1.9 §11 states `settings.json` "last change `d3219f77d`". `d3219f77d` touches only the `.sh` and `.py` [V]; the last change is `9530854c8`. The Gate 1.9 conclusion (no Gate 1.8 commit touched it) still holds | Record accuracy only; no effect on the deliverable. The report must not be edited; note it if the Principal wishes |
| RV-2 | The plan's original "Design decisions" DD-1 (grep fallback) and DD-5 (per-segment testing exemption) are not annotated as superseded; the Gate 1.6 section (GD-1, GD-3) supersedes them later in the same file | Documentation residual; a reader of DD-1/DD-5 alone gets the removed behaviour. Annotate, do not rewrite |
| RV-3 | Diagnosis §22 C-1 still reports "57 tests" as the EKS-104 status | Historical corrigendum in an EKS-103 file (protected workstream); note only |
| RV-4 | The other PreToolUse hooks (`Write\|Edit`) still pass `"$CLAUDE_TOOL_INPUT"` | Outside EKS-104 by its Non-goals; same root as diagnosis C-6 (EKS-103), not an EKS-104 residual |
| RV-5 | The test-presence observer does not see `.claude/` tooling (recorded in the story and session log as an observation) | Not an EKS-104 criterion |

## 7. Residual risk register (recorded, not resolved)

| ID | Residual | Evidence | Current state | Decision owner / route |
|---|---|---|---|---|
| **R-1** | **Q-2: unreadable, empty or partially read input without a visible pattern fails open (exit 1).** Includes empty stdin (`/dev/null`, dead writer, closed pty) and truncation before the pattern | [V, Gate 1.9 E-10 … E-13] | Deliberate (OD-16, DD-3, GD-4); open Principal question since Gate 1.6 | **Principal decision Q-2** |
| **R-1a** | **G19-1:** split payload into a non-blocking stdin → partial read swallowed → protected command later in the payload exits 1. Scenario induced in a probe; whether Claude Code ever gives a hook a non-blocking or segmented stdin is unknown | [V induced, Gate 1.9 E-7]; realism [H] low; [I] spawner pipes are normally blocking | Unresolved MINOR | Closed by Q-2=block or `onFailure`; or a bounded read-loop slice |
| **R-2** | **Entry-point and runtime failures do not block** (Gate 1.7 F-2): entry script missing (127), unreadable (126), empty (0), truncated (e.g. 11), shell killed; `CLAUDE_PROJECT_DIR` unset; timeout (600 s default, none configured) | exit codes [V, Gate 1.7]; semantics [D] | Documented (guide 07 failure layers, admin note 5) | **Principal decision F-2(b) `onFailure`** |
| **R-2a** | **Coupling:** `onFailure: "block"` treats any exit other than 0/2 as a failure, so it would **also block the exit-1 Q-2 warning** — adopting it decides Q-2 toward block by side effect; it would close R-1, R-1a and most of R-2 except an empty entry script (exit 0) [I] | [D, Gate 1.9 §10]; installed v2.1.332, required ≥ v2.1.295 [V version, D support]; **not exercised** | Not decided | Decide Q-2 and `onFailure` **together**; R2 `settings.json` change; verify live before relying on it |
| **R-3** | **G19-3:** no committed regression test for an exception raised inside `read()` | [V, Gate 1.9 E-3/E-4] | Behaviour verified by probe only | Test-addition slice |
| **R-4** | **G19-4 … G19-7, O-1 … O-3, RV-2:** stale or imprecise documentation and evidence labels | [V, Gate 1.9]; [V, G19-2]; re-confirmed [V] me for G19-4, G19-5, O-2 | Unresolved NITs | Documentation-only slice |
| **R-5** | **Coverage gaps (EKS-106 G-1 … G-12):** `migrate:reset`, `migrate:rollback`, `test --seed`, `sail art` abbreviations, quoting/splitting, variables/eval/base64/scripts, glob, brace expansion, `$(printf …)`, non-artisan clients and raw SQL, tinker | [V, Gate 1.9 E-17] (not blocked, as documented) | OPEN · NOT AUTHORISED | Principal policy decisions per item; the hook must not become a shell parser (PD-104-5) |
| **R-6** | **EKS-107 testing-database policy, incl. the CLAUDE.md contradiction:** `CLAUDE.md` line 432 recommends `php artisan migrate:refresh --env=testing`, which both the deny list and the hook refuse; plan Q-1 (`test --seed` forbidden in CLAUDE.md but unenforced) | [V] me (CLAUDE.md lines 402, 432); EKS-107 | OPEN · NOT AUTHORISED | Principal policy; a CLAUDE.md change is its own binding change |
| **R-7** | **Environment trust / hardening:** a `python3` on PATH or a `BASH_ENV` function returning 10 allows everything | [V, Gate 1.7; Gate 1.9 E-25] | Documented (guide 07), not hardened | Principal decision (e.g. `env -i`, absolute interpreter path) |
| **R-8** | **Deny-list matching untested:** layer 1 is a Claude Code–internal prefix matcher; presence verified, behaviour [D] | [V] presence; [D] behaviour | Documented | Part of any future layered-defence review |
| **R-9** | **Regex cost:** ~125 KB single-segment text costs 10–15 s; ~780 KB crafted text could reach the non-blocking timeout | [V, Gates 1.5/1.7]; extrapolation [I] | Documented; unrealistic today | Absorbed by R-2 decision |
| **R-10** | **Accepted over-blocking:** any Bash text mentioning a pattern is blocked (observed in this review) | [V] me (live) | Accepted by design; workaround documented | None required |

## 8. Acceptance-boundary statement

1. **Does acceptance mean the authorised deliverable is complete?** Yes, for the **bounded** deliverable: PD-2 Slice 0 as narrowed by PD-104-1 … 6 and the Gate 1.8/G19-2 commissions. Every in-scope criterion is satisfied or, where partial (A-3, A-13), the gap is a policy matter the Principal explicitly reserved, not unfinished authorised work.
2. **What acceptance covers:** the stdin JSON contract; removal of the inert `$1` behaviour; the deny-list addition `db:seed` (presence); the protected pattern set including abbreviations, wrappers and compounds as tested; removal of the textual testing exemption; fail-closed behaviour of the decision-script layer, including raised stdin read errors; the documentation of what fails open and what is not covered; the test suite as a regression pin of that behaviour.
3. **What acceptance does not cover:** complete protection of the development database; closure of fail-open paths R-1, R-1a, R-2; the deny list's matching behaviour; coverage gaps (EKS-106); test-database policy and the CLAUDE.md contradiction (EKS-107); environment hardening; `onFailure`; non-Claude runtimes, non-Bash tools, non-artisan clients; the other hooks that still use `$CLAUDE_TOOL_INPUT`. A passing suite shows the tested inputs behave as pinned, not that the hook is safe against untested inputs. A documented limitation is a disclosed risk, not a resolved one.
4. **Does any finding invalidate the bounded deliverable?** No. No BLOCKER or MAJOR is open. G19-1 is a narrow, induced, low-realism case inside the reserved Q-2 path; G19-3 is a test gap over independently verified behaviour; the rest is documentation.
5. **Residuals that need separate Principal decisions:** (a) Q-2 and `onFailure` — **decide together** (R-1, R-1a, R-2, R-2a); (b) environment hardening (R-7); (c) EKS-106 per-gap policy (R-5); (d) EKS-107 testing-database policy and whether to correct CLAUDE.md line 432 (R-6); (e) optionally, whether to commission the documentation/test cleanup (R-3, R-4).
6. **Follow-up to commission as independent workstreams:** see §10. None is a precondition of acceptance; none is authorised by acceptance.
7. **Is the deliverable evidenced enough to accept without another implementation cycle?** Yes. The current code is byte-identical to the state independently verified at Gate 1.9; the only post-verification change in scope (G19-2) was independently verified; the suite passes at HEAD.
8. **Acceptance is not authority to expand the hook.** Any new pattern, exemption, mechanism, `settings.json` change or CLAUDE.md change requires its own commission (PD-104-5, PD-104-6; R2 for `settings.json`).

## 9. Recommendation

**RECOMMEND ACCEPT WITH EXPLICIT RESIDUAL RISKS.**

Justification:
- All authorised scope is implemented and independently verified across three verifications; the verified state is the current state [V]; tests pass at HEAD [V]; scope discipline held throughout (no `settings.json` change after round 1, no protected workstream touched) [V, Gates 1.7, 1.9, G19-2].
- No open BLOCKER or MAJOR; the one required Gate 1.9 correction is resolved and verified.
- Not "ACCEPT" without qualification, because two criteria (A-3, A-13) are only partially met owing to reserved policy, and Gate 1.7 §2 expressly made acceptance conditional on F-2 being closed **or explicitly accepted as residual**. The Principal's acceptance should therefore name R-1, R-1a, R-2 (with the R-2a coupling), R-5, R-6, R-7 and R-8 as accepted residuals with owners.
- Not "ACCEPT WITH CHANGES", because no remaining item is needed for the bounded deliverable to be correct; the NIT documentation residuals (R-4) and the test gap (R-3) can be handled in a separate optional slice without reopening EKS-104.
- Not "NOT ACCEPT", because no finding invalidates the deliverable.

## 10. Proposed follow-up work (independent workstreams; none authorised by this report)

| WS | Workstream | Content | Kind | Depends on |
|---|---|---|---|---|
| WS-1 | **Hook failure-policy decision** | Decide Q-2 and `onFailure` together; if `onFailure: "block"` is adopted: R2 `settings.json` change, live verification (absent entry script and a decision-12 input must both be refused), doc update | Principal decision, then bounded implementation | — |
| WS-2 | **Read-path robustness (only if WS-1 does not close it)** | G19-1: read loop treating EAGAIN/short non-EOF reads as error (or clear `O_NONBLOCK`), with a test | Bounded engineering | WS-1 outcome |
| WS-3 | **Regression and documentation cleanup** | G19-3 tests (EBADF, closed fd 0 through the configured command); G19-4, G19-5 (incl. the `onFailure`/Q-2 interaction), G19-6, G19-7 (optional), O-1, O-2, O-3; RV-2 supersession annotations in the plan. Append/annotate only; no history rewrite | Documentation + tests only | can follow WS-1 to avoid double edits |
| WS-4 | **Hook environment hardening** | Decide whether to pin interpreter path / sanitise environment (BASH_ENV, PATH) | Principal decision, then implementation | — |
| WS-5 | **EKS-106 coverage policy** | Per-gap decision: protect or accept, and in which layer (deny list or hook); no shell parser | Principal policy, then slices | — |
| WS-6 | **EKS-107 testing-database policy** | Sanctioned test-database path for AI sessions; align CLAUDE.md line 432 and plan Q-1 (`test --seed`) with the guard layers | Principal policy; CLAUDE.md binding change needs its own approval | — |
| WS-7 | **Hook input contract for the other hooks** (RV-4) | Belongs to EKS-103 (RC-7/C-6 root, Slice 2 territory), not EKS-104 | Route to EKS-103 governance | EKS-103 gates |

## 11. Decision authority and independence declaration

**The Principal retains the acceptance decision.** This report recommends; it does not accept EKS-104, does not decide any residual, and authorises no follow-up work.

**Independence.** I did not implement or previously verify EKS-104. I relied on prior verifiers' [V] only as labelled; implementer evidence is cited as implementer evidence.

**Read:** the files listed in §3.1 (sections as stated); `git show --stat` of the ten commissioned commits; `git diff --stat` and `git status` over the EKS-104 paths; `git log` of the three verification reports and of `settings.json`. **Not opened:** `.env*`, keys, `*.pem`, credentials, `storage/**`, the manual-theory tree, P3B-HOLDOUT files.

**Executed:** read-only git commands; `sha256sum`; `grep`/`sed`/`cat`; a read-only Python extraction from `settings.json`; one targeted pytest run of `.claude/scripts/tests/test_db_safety_check.py` (101 passed; reason in §3.4), scratch under `/tmp/eks104-g20/`. One read-only `grep` was blocked by the installed hook (§3.4). **Not executed:** no artisan command, no database access, no destructive command, no state-changing git command.

**Written:** only this file, `docs/eks/architecture/brainstorming/20261130-0000-eks-104-gate-2-0-acceptance-review.md`. Nothing else was modified, staged, committed, pushed or deleted. No hook, test, setting, CLAUDE.md, record or historical report was changed.
